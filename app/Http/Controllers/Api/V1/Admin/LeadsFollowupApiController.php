<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\CustomClass\CustomFunctions;
use App\Http\Controllers\Controller;
use App\Models\AssignManager;
use App\Models\HrEmployee;
use App\Models\Lead;
use App\Models\LeadFollowup;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class LeadsFollowupApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            if ($request->has('lead_id')) {
                $lead_followups = LeadFollowup::where('link_to', 'Lead')->where('lead_id', $request->lead_id)->latest()->get();
            } else {
                $user_data = Auth::user();
                $org_id = $user_data->hr_employee->org_id;
                $emp_id = $user_data->hr_employee->id;
                $roles = $user_data->hr_employee->emprole_name;

                if (in_array('HR', $roles->toArray())) {
                    $users = HrEmployee::where('org_id', $org_id)->pluck('id');
                    $lead_followups = LeadFollowup::with('lead_details')->whereIn('created_by', $users)->latest()->get();
                } else {
                    if (in_array('Manager', $roles->toArray())) {
                        $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
                        $empids->push($emp_id);
                        $lead_followups = LeadFollowup::with('lead_details')->whereIn('created_by', $empids)->latest()->get();
                    } else {
                        $lead_followups = LeadFollowup::with('lead_details')->where('created_by', $emp_id)->latest()->get();
                    }
                }
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'lead_followups' => $lead_followups]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $data = $request->all();
            $data['created_by'] = $user->hr_employee->id;
            $data['updated_by'] = $user->hr_employee->id;
            $leadfollowup = LeadFollowup::create($data);
            if ($request->lead_id) {
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'create_followup');
            }
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.leadfollowupsuccess')]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $followup_details = LeadFollowup::findOrFail($id);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'followup_details' => $followup_details]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $data = $request->all();
            $data['updated_by'] = $user->hr_employee->id;
            $lead = LeadFollowup::findOrFail($id);
            $lead->update($data);
            if ($request->lead_id) {
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'followup_update');
            }
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            Log::info($e);
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $followup = LeadFollowup::where('id', $id)->first();
            LeadFollowup::destroy($id);
            if ($followup->lead_id != null) {
                CustomFunctions::leadTimelineUpdate($followup->lead_id, $user->hr_employee->id, 'followup_delete');
            }
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.followup_deleted')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error' => $e->getMessage()]);
        }
    }

    public function updateFollowupStatus(Request $request)
    {
        try {
            $followup = LeadFollowup::where('id', $request->id)->first();
            if ($followup->status == 1) {
                LeadFollowup::where('id', $request->id)->update(['status' => 0]);
            } else {
                LeadFollowup::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchUpcomingFollowup(Request $request)
    {
        try {
            $user = Auth::user();
            $org_id = $user->hr_employee->org_id;
            $emp_id = $user->hr_employee->id;
            $roles = $user->hr_employee->emprole_name;

            if (in_array('HR', $roles->toArray())) {
                $users = HrEmployee::where('org_id', $org_id)->pluck('id');
                $leads = Lead::whereIn('created_by', $users)->pluck('id');
            } else {
                if (in_array('Manager', $roles)) {
                    $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
                    $empids->push($emp_id);
                    $leads = Lead::whereIn('created_by', $empids)->pluck('id');
                } else {
                    $leads = Lead::where('created_by', Auth::user()->emp_id)->pluck('id');
                }
            }
            $followup_array = LeadFollowup::where('followup_date', '>=', Carbon::now()->format('Y-m-d'))->with('lead_details', 'user_details')->whereIn('lead_id', $leads)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'followup_array' => $followup_array]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function markFollowupComplete(Request $request)
    {
        try {
            LeadFollowup::where('id', $request->followup_id)->update(
                ['completion_status' => 'completed',
                'completion_comment' => $request->completion_comment]
            );
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

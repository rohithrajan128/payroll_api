<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\CustomClass\CustomFunctions;
use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\Lead;
use App\Models\LeadMeeting;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Log;

class LeadsMeetingApiController extends Controller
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
                $meetings = LeadMeeting::where('lead_id', $request->lead_id)->latest()->get();
            } else {
                $user_data = Auth::user();
                $org_id = $user_data->hr_employee->org_id;
                $emp_id = $user_data->hr_employee->id;
                $roles = $user_data->hr_employee->emprole_name;

                if (in_array('HR', $roles->toArray())) {
                    $users = HrEmployee::where('org_id', $org_id)->pluck('id');
                    $meetings = LeadMeeting::with('lead_details')->whereIn('created_by', $users)->latest()->get();
                } else {
                    if (in_array('Manager', $roles->toArray())) {
                        $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
                        $empids->push($emp_id);
                        $meetings = LeadMeeting::with('lead_details')->whereIn('created_by', $empids)->latest()->get();
                    } else {
                        $meetings = LeadMeeting::with('lead_details')->where('created_by', $emp_id)->latest()->get();
                    }
                }

            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'meetings' => $meetings]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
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
            $exists = LeadMeeting::where('title', $request->title)->first();
            if ($exists) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.title_exists')]);
            }
            $data = $request->all();
            $data['created_by'] = $user->hr_employee->id;
            $data['updated_by'] = $user->hr_employee->id;
            $meeting = LeadMeeting::create($data);
            if ($request->lead_id != null) {
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'create_meeting', $request->title);
            }
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.meeting_schedule_success')]);
        } catch (\Exception $e) {
            Log::info($e);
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
            $meeting = LeadMeeting::findOrFail($id);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'meeting' => $meeting]);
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
            $data['updated_by'] = Auth::user()->emp_id;
            $meeting = LeadMeeting::findOrFail($id);
            $meeting->update($data);
            if ($request->lead_id) {
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'update_meeting', $request->title);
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
            $meeting = LeadMeeting::where('id', $id)->first();
            LeadMeeting::destroy($id);
            if ($meeting->lead_id != null) {
                CustomFunctions::leadTimelineUpdate($meeting->lead_id, $user->hr_employee->id, 'delete_meeting', $meeting->title);
            }
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.meeting_deleted')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error' => $e->getMessage()]);
        }
    }

    public function upcomingLeadMeetings(Request $request)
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
            $meeting_array = LeadMeeting::where('start_date', '>=', Carbon::now()->format('Y-m-d'))->with('lead_details', 'user_details')->whereIn('lead_id', $leads)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'meeting_array' => $meeting_array]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function markMeetingComplete(Request $request)
    {
        try {
            LeadMeeting::where('id', $request->meeting_id)->update(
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

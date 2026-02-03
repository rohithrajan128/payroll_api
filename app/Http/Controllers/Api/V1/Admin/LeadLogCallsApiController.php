<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\CustomClass\CustomFunctions;
use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\Lead;
use App\Models\LeadFollowup;
use App\Models\LeadLogCall;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class LeadLogCallsApiController extends Controller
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
                $scheduled_call_logs = LeadLogCall::where('lead_id', $request->lead_id)->where('status', 'schedule_call')->latest()->get();
                $completed_call_logs = LeadLogCall::where('lead_id', $request->lead_id)->where('status', 'completed_call')->latest()->get();
            } else {
                $user_data = Auth::user();
                $org_id = $user_data->hr_employee->org_id;
                $emp_id = $user_data->hr_employee->id;
                $roles = $user_data->hr_employee->emprole_name;
                if (in_array('HR', $roles->toArray())) {
                    $users = HrEmployee::where('org_id', $org_id)->pluck('id');
                    $scheduled_call_logs = LeadLogCall::with('lead_details')->whereIn('created_by', $users)->where('status', 'schedule_call')->latest()->get();
                    $completed_call_logs = LeadLogCall::with('lead_details')->whereIn('created_by', $users)->where('status', 'completed_call')->latest()->get();
                } else {
                    if (in_array('Manager', $roles->toArray())) {
                        $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
                        $empids->push($emp_id);
                        $scheduled_call_logs = LeadLogCall::with('lead_details')->whereIn('created_by', $empids)->where('status', 'schedule_call')->latest()->get();
                        $completed_call_logs = LeadLogCall::with('lead_details')->whereIn('created_by', $empids)->where('status', 'completed_call')->latest()->get();
                    } else {
                        $scheduled_call_logs = LeadLogCall::with('lead_details')->where('created_by', $emp_id)->where('status', 'schedule_call')->latest()->get();
                        $completed_call_logs = LeadLogCall::with('lead_details')->where('created_by', $emp_id)->where('status', 'completed_call')->latest()->get();
                    }
                }
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'scheduled_call_logs' => $scheduled_call_logs, 'completed_call_logs' => $completed_call_logs]);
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
            $data = $request->all();
            $data['created_by'] = $user->hr_employee->id;
            $data['updated_by'] = $user->hr_employee->id;
            $logs = LeadLogCall::create($data);
            if ($request->followup_call == 1) {
                $followup_data['lead_id'] = $request->lead_id;
                $followup_data['log_call_id'] = $logs['id'];
                $followup_data['followup_date'] = $request->followup_date;
                $followup_data['followup_time'] = $request->followup_time;
                $followup_data['created_by'] = $user->hr_employee->id;
                $followup_data['updated_by'] = $user->hr_employee->id;
                LeadFollowup::create($followup_data);
            }
            if ($request->lead_id) {
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'create_call_log');
            }
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.call_log_success')]);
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
            $call_log = LeadLogCall::findOrFail($id)->setAppends([]);
            if ($call_log['followup']) {
                $call_log['followup_date'] = $call_log['followup']['followup_date'];
                $call_log['followup_time'] = $call_log['followup']['followup_time'];
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'call_log' => $call_log]);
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
            $call_log = LeadLogCall::findOrFail($id);
            $call_log->update($data);

            if ($call_log['followup_call'] == 1) {
                $followup_data['followup_date'] = $request->followup_date;
                $followup_data['followup_time'] = $request->followup_time;
                $followup_data['updated_by'] = $user->hr_employee->id;
                LeadFollowup::where('log_call_id', $call_log['id'])->update($followup_data);
            }
            if ($request->lead_id) {
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'update_call_log');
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
            $logs = LeadLogCall::where('id', $id)->first();
            LeadLogCall::destroy($id);
            if ($logs->lead_id) {
                CustomFunctions::leadTimelineUpdate($logs->lead_id, $user->hr_employee->id, 'delete_call_log');
            }
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.call_log_deleted')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error' => $e->getMessage()]);
        }
    }

    public function upcomingCallLogs(Request $request)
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
            $logs_array = LeadLogCall::where('status', 'schedule_call')->where('schedule_date', '>=', Carbon::now()->format('Y-m-d'))->whereIn('lead_id', $leads)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'logs_array' => $logs_array]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

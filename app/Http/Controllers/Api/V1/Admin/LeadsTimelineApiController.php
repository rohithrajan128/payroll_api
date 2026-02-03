<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssignManager;
use App\Models\HrEmployee;
use App\Models\Lead;
use App\Models\LeadFollowup;
use App\Models\LeadLogCall;
use App\Models\LeadMeeting;
use App\Models\LeadsTimeline;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class LeadsTimelineApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function fetchTimeline(Request $request)
    {
        try {
            $timeline = LeadsTimeline::where('lead_id', $request->lead_id)->latest()->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'timeline' => $timeline]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchUpcomingTasks(Request $request)
    {
        try {
            $current_time = Carbon::now(config('values.TIME_ZONE'));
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
            $merged_array = [];
            $followup_array = LeadFollowup::where('followup_date', '>=', Carbon::now()->format('Y-m-d'))->get(['id','link_to', 'candidate_id','connect_id', 'lead_id', 'followup_date as date', 'followup_time as time', 'created_by'])->toArray();
            $logs_array = LeadLogCall::where('status', 'schedule_call')->where('schedule_date', '>=', Carbon::now()->format('Y-m-d'))->get(['id','link_to','candidate_id','connect_id', 'lead_id', 'schedule_date as date', 'schedule_time as time', 'created_by', 'assigned_to'])->makeHidden(['lead', 'followup'])->toArray();

            $meeting_array = LeadMeeting::where('start_date', '>=', Carbon::now()->format('Y-m-d'))->get(['id','link_to','candidate_id','connect_id', 'lead_id', 'start_date as date', 'start_time as time', 'created_by', 'assigned_to'])->toArray();

            $merged_array = array_merge($followup_array, $logs_array, $meeting_array);

            $filtered_array = array_filter($merged_array, function ($item) use ($current_time) {
                $combinedDateTime = $item['date'] . ' ' . $item['time'];
                if ($combinedDateTime >= $current_time) {
                    return $item;
                }
            });

            $task_array = collect($filtered_array)->sortBy(function ($item) {
                if (isset($item['date']) && isset($item['time'])) {
                    $combinedDateTime = $item['date'] . ' ' . $item['time'];
                    $carbonInstance = Carbon::createFromFormat('Y-m-d H:i:s', $combinedDateTime);
                    return [
                        'date' => $carbonInstance->timestamp,
                        'time' => $carbonInstance->format('H:i:s'),
                    ];
                } else {
                    return [
                        'date' => 0,
                        'time' => '00:00:00',
                    ];
                }
            })->values()->all();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'task_array' => $task_array]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

}

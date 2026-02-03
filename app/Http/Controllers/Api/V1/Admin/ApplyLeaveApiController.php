<?php
namespace App\Http\Controllers\Api\V1\Admin;

use App\CustomClass\CustomFunctions;
use App\Http\Controllers\Controller;
use App\Jobs\EmpleaveApproval;
use App\Models\ApplyLeave;
use App\Models\AssignManager;
use App\Models\EmailTemplate;
use App\Models\EmployeeDailyLeaveBalance;
use App\Models\FinancialYear;
use App\Models\FndUserRole;
use App\Models\HrEmployee;
use App\Models\HrHolidayList;
use App\Models\LeaveApprovalMatrix;
use App\Models\LeaveApprovalTimeline;
use App\Models\LeaveBalanceHistory;
use App\Models\LeaveMaster;
use App\Models\LeaveTransactions;
use App\Models\LookUp;
use App\Models\Notification;
use App\Models\PmoProject;
use App\Models\ProjectResourceAllocation;
use App\Models\Role;
use App\Models\SystemParameters;
use App\Models\TimeSheets;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Log;

class ApplyLeaveApiController extends Controller
{
    public function fetchLeaveTypes($empID)
    {
        $userDetails = HrEmployee::where('id', $empID)->with('martialstatuslookupdetails')->first();
        try {
            $martialstatuslooupparentId = LookUp::where('slug', 'leavemaritalstatus')->first();
            $lookupmaritaldetails = LookUp::where('shortname', $userDetails->martialstatuslookupdetails->shortname)->
                where('parent_id', $martialstatuslooupparentId->id)->first();
            $lookupmaritalAll = LookUp::where('shortname', 'All')->where('parent_id', $martialstatuslooupparentId->id)->first();

            //    $emp_type_name= $userDetails->employee_type->employee_type;
            // if($emp_type_name=='Apprentice'){
            //     $leavemasterdata = LeaveMaster::join('hr_leave_calc_setup','hr_leave_calc_setup.leave_id','=','hr_leave_master.id')->whereIn('hr_leave_master.applicable_gender', [$userDetails->gender, 'All'])->where('hr_leave_master.date_confirmation','!=','Date of Conformation')
            //     ->whereIn('hr_leave_master.applicable_marital_status', [$lookupmaritaldetails->id, $lookupmaritalAll->id])->where('hr_leave_master.leave_name','!=','Loss of Pay')
            //     ->where('hr_leave_master.status', 1)->select('hr_leave_master.*','hr_leave_calc_setup.effective_year')
            //     ->get();
            // }
            // else{
            $leavemasterdata = LeaveMaster::join('hr_leave_calc_setup', 'hr_leave_calc_setup.leave_id', '=', 'hr_leave_master.id')->whereIn('hr_leave_master.applicable_gender', [$userDetails->gender, 'All'])
                ->whereIn('hr_leave_master.applicable_marital_status', [$lookupmaritaldetails->id, $lookupmaritalAll->id])->where('hr_leave_master.leave_name', '!=', 'Loss of Pay')
                ->where('hr_leave_master.status', 1)->select('hr_leave_master.*', 'hr_leave_calc_setup.effective_year', 'hr_leave_calc_setup.effective_date', 'hr_leave_calc_setup.effective_end_date')
                ->get();
            // }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $leavemasterdata]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
    public function applyLeave(Request $request)
    {
        try {
            $employeeWorkingdays = HrEmployee::where('id', $request->employee_id)->first();
            $week_offdates = json_decode($employeeWorkingdays->working_days);
            $alldays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
            $week_offs = [];
            if ($week_offdates) {
                $checkday = 'false';
                foreach ($alldays as $day) {
                    $checkday = 'false';
                    foreach ($week_offdates as $date) {
                        if ($date == $day) {
                            $checkday = 'true';
                        }
                    }
                    if ($checkday == 'false') {
                        array_push($week_offs, $day);
                    }
                }
            }

            $EmpHolidays = HrHolidayList::where('org_site', $employeeWorkingdays->org_id)->where('site_id', $employeeWorkingdays->site_id)->pluck('from_date');
            $holidayInsideLeave = 0;
            foreach ($EmpHolidays as $hldy) {
                $weekend_inside_holiday = 0;
                foreach ($week_offs as $wkends) {
                    if (Carbon::parse($hldy)->format('l') == $wkends) {
                        $weekend_inside_holiday = $weekend_inside_holiday + 1;
                    }
                }
                if ($weekend_inside_holiday < 1) {
                    $check = Carbon::parse($hldy)->between($request->start_date, $request->end_date);
                    if ($check) {
                        $holidayInsideLeave = $holidayInsideLeave + 1;
                    }
                }
            }
            $WeekendsInsideLeave = 0;
            $Leaveperiod = CarbonPeriod::create($request->start_date, $request->end_date);
            foreach ($Leaveperiod as $leaveDays) {
                $itsWeekend = 0;
                foreach ($week_offs as $wkends) {
                    if (Carbon::parse($leaveDays)->format('l') == $wkends) {
                        $itsWeekend = $itsWeekend + 1;
                    }
                }
                if ($itsWeekend >= 1) {
                    $WeekendsInsideLeave = $WeekendsInsideLeave + 1;
                }
            }
            $diff = strtotime($request->start_date) - strtotime($request->end_date);
            $extraCount = 0;
            if (($request->start_date_day_type == 'Full Day' && $request->end_date_day_type == 'First Half') || ($request->start_date_day_type == 'Second Half' && $request->end_date_day_type == 'Full Day') || ($request->start_date_day_type == 'First Half')) {
                $extraCount = -0.5;
            };
            $no_of_leaves = (abs(round($diff / 86400)) + 1 + $extraCount);
            $TotalLeaves = $no_of_leaves - $WeekendsInsideLeave - $holidayInsideLeave;

            $leavestatuslookup = LookUp::where('slug', 'leave_status')->first();
            $leavestatuslookuppendingId = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Pending')->first();
            $leavestatuslookupcancelledId = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Cancelled')->first();
            $empApplystartDate = $request->start_date;
            $empApplyendDate = $request->end_date;
            $checkstartdayleavesappliedBetween = ApplyLeave::whereBetween('start_date', [$empApplystartDate, $empApplyendDate])->where('emp_id', $request->employee_id)->where('status', '!=', $leavestatuslookupcancelledId->longname)->first();
            $checkenddayleavesappliedBetween = ApplyLeave::whereBetween('end_date', [$empApplystartDate, $empApplyendDate])->where('emp_id', $request->employee_id)->where('status', '!=', $leavestatuslookupcancelledId->longname)->first();
            $checkempallappliedLeaves = ApplyLeave::where('start_date', '<=', $empApplystartDate)->where('end_date', '>=', $empApplystartDate)->where('status', '!=', $leavestatuslookupcancelledId->longname)->where('emp_id', $request->employee_id)->first();
            if (isset($checkstartdayleavesappliedBetween) || isset($checkenddayleavesappliedBetween) || isset($checkempallappliedLeaves)) {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.leavealreadyappliedonthisdate')]);
            } else {
                DB::beginTransaction();
                $leaveapplication = ApplyLeave::create([
                    'emp_id' => $request->employee_id,
                    'org_id' => $request->org_id,
                    'no_of_leaves' => $TotalLeaves,
                    'relation_type' => $request->relation_type,
                    'document' => $request->document,
                    'status' => $leavestatuslookuppendingId->shortname,
                    'details' => $request->details,
                    'end_date_day_type' => $request->end_date_day_type,
                    'start_date_day_type' => $request->start_date_day_type,
                    'end_date' => $request->end_date,
                    'start_date' => $request->start_date,
                    'alt_phone_no' => $request->alt_phone_no,
                    'leave_type' => $request->leave_type,
                    'special_leave' => $request->special_leave,
                ]);
                $approveStatus = 'Pending';
                // $approveType = 'Manager';

                $primaryProjectManager = AssignManager::where('emp_id', $request->employee_id)->where('is_primary', 1)->first();
                if ($primaryProjectManager->manager_id) {
                    DB::beginTransaction();
                    $LeaveApprovalMatrixIds = LeaveApprovalMatrix::create([
                        'LEAVE_ID' => $leaveapplication->id,
                        'APPROVE_ID' => $primaryProjectManager->manager_id,
                        'APPROVE_STATUS' => $approveStatus,
                        // 'APPROVE_TYPE' => $approveType,
                        'CREATED_BY' => $request->employee_id,
                    ]);
                    $unique_timeline_id = Str::uuid();
                    $LeaveApprovalMatrixIdsfortimeline = LeaveApprovalTimeline::create([
                        'leave_id' => $leaveapplication->id,
                        'approve_id' => $primaryProjectManager->manager_id,
                        'approve_status' => $approveStatus,
                        // 'APPROVE_TYPE' => $approveType,
                        'created_by' => $request->employee_id,
                    ]);
                    DB::commit();
                } else {
                    $leavestatuslookupForupdate = LookUp::where('slug', 'leave_status')->first();
                    $approved_status_id = LookUp::where('parent_id', $leavestatuslookupForupdate->id)->where('shortname', 'Approved')->first();
                    $APPROVE_TYPE_SELF = 'Self';
                    DB::beginTransaction();
                    $unique_timeline_id = Str::uuid();

                    $LeaveApprovalMatrixIds = LeaveApprovalMatrix::create([
                        'LEAVE_ID' => $leaveapplication->id,
                        'APPROVE_ID' => $leaveapplication->emp_id,
                        'APPROVE_STATUS' => $approveStatus,
                        'APPROVE_TYPE' => $APPROVE_TYPE_SELF,
                        'APPROVE_STATUS' => $approved_status_id->shortname,
                        'CREATED_BY' => $request->employee_id,
                    ]);

                    $LeaveApprovalMatrixIdsfortimeline = LeaveApprovalTimeline::create([
                        'leave_id' => $leaveapplication->id,
                        'approve_id' => $leaveapplication->emp_id,
                        'approve_status' => $approveStatus,
                        'approve_type' => $APPROVE_TYPE_SELF,
                        'approve_status' => $approved_status_id->shortname,
                        'created_by' => $request->employee_id,
                    ]);
                    $updateLeaveapproval = ApplyLeave::where('id', $leaveapplication->id)->update([
                        'status' => $approved_status_id->shortname,
                    ]);
                    DB::commit();
                }

                //fire email to all project managers
                $todayDate = Carbon::now()->format('Y-m-d');
                $userDetails = HrEmployee::where('id', $request->employee_id)->first();
                $PrimaryProjectmanagerID = AssignManager::where('emp_id', $request->employee_id)->where('is_primary', 1)->with('empnamefetch')->first();
                if ($PrimaryProjectmanagerID->manager_id) {
                    $emailTemplate = EmailTemplate::where('template_name', 'Leave Approval')->first();
                    $actionText = null;
                    $actionUrl = null;
                    $userdata1 = ['manager_name' => $PrimaryProjectmanagerID->empnamefetch->firstname, 'candidate_name' => $userDetails->firstname, 'start_date' => Carbon::parse($request->start_date)->format('d-m-Y'), 'end_date' => Carbon::parse($request->end_date)->format('d-m-Y')];
                    $parsedSubject = CustomFunctions::EmailContentParser($emailTemplate->template_subject, $userdata1);
                    $parsedBody = CustomFunctions::EmailContentParser($emailTemplate->template_body, $userdata1);
                    $parsedSignature = CustomFunctions::EmailContentParser($emailTemplate->template_signature, $userdata1);
                    // Mail::to($PrimaryProjectmanagerID->empnamefetch->user_email)->send(new EmpleaveApprovalMail($parsedSubject, $parsedContent, $parsedSignature, $actionText, $actionUrl));
                    $email = $PrimaryProjectmanagerID->empnamefetch->user_email;
                    $email_template1 = ['action_text' => $actionText, 'actionUrl' => $actionUrl, 'parsedSubject' => $parsedSubject, 'parsedSignature' => $parsedSignature];
                    dispatch(new EmpleaveApproval($email, $parsedSubject, $parsedBody, $parsedSignature, $actionText, $actionUrl, ));
                }

                $employeeActiveProjectsIDs = ProjectResourceAllocation::where('emp_id', $request->employee_id)->distinct()->pluck('project_id');

                if ($employeeActiveProjectsIDs) {

                    $projectManagerIDs = PmoProject::whereIn('id', $employeeActiveProjectsIDs)->where('active_flag', 1)->distinct()->pluck('project_manager_id');
                    $hremployeedetails = HrEmployee::whereIn('id', $projectManagerIDs)->get();

                    foreach ($hremployeedetails as $user) {
                        if ($user->id != $PrimaryProjectmanagerID->manager_id) {
                            $emailTemplate = EmailTemplate::where('template_name', 'Leave Approval')->first();
                            $actionText = null;
                            $actionUrl = null;
                            $userdata = ['manager_name' => $user->firstname, 'candidate_name' => $userDetails->firstname, 'start_date' => Carbon::parse($request->start_date)->format('d-m-Y'), 'end_date' => Carbon::parse($request->end_date)->format('d-m-Y')];
                            $parsedSubject = CustomFunctions::EmailContentParser($emailTemplate->template_subject, $userdata);
                            $parsedBody = CustomFunctions::EmailContentParser($emailTemplate->template_body, $userdata);
                            $parsedSignature = CustomFunctions::EmailContentParser($emailTemplate->template_signature, $userdata);
                            // Mail::to($user->user_email)->send(new EmpleaveApprovalMail($parsedSubject, $parsedContent, $parsedSignature, $actionText, $actionUrl));
                            $email = $user->user_email;
                            $email_template = ['action_text' => $actionText, 'actionUrl' => $actionUrl, 'parsedSubject' => $parsedSubject, 'parsedSignature' => $parsedSignature];
                            dispatch(new EmpleaveApproval($email, $parsedSubject, $parsedBody, $parsedSignature, $actionText, $actionUrl, ));
                        }
                    }
                    $manager_id = collect();
                    // $manager_id = PmoProject::whereIn('id', $employeeActiveProjectsIDs)->where('active_flag', 1)->distinct()->pluck('project_manager_id');
                    $hremployeedetails = HrEmployee::whereIn('id', $manager_id)->get();
                    $all_manager_id = $manager_id->push($PrimaryProjectmanagerID->manager_id);
                    $firebaseToken = HrEmployee::whereNotNull('device_token')->whereIn('id', $all_manager_id)->get();
                    $user_device_token = HrEmployee::whereNotNull('device_token')->whereIn('id', $all_manager_id)->pluck('device_token')->all();
                    if (sizeof($firebaseToken) > 0) {
                        foreach ($firebaseToken as $userdata) {
                            $this->sendNotification($user_device_token, $userDetails->Full_Code, $request->start_date, $request->org_id, $userdata->site_id, $userdata->id, $request->employee_id);

                        }

                    }
                }
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.leaveappliedsuccess'), 'leaveapplication' => $leaveapplication]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededucreating'), 'errordata' => $e->getmessage()]);
        }
    }
    public function sendNotification($firebaseToken, $username, $date, $org_id, $site_id, $manager_id, $emp_id)
    {
        try {
            $SERVER_API_KEY = config('values.MIX_FIREBASE_API');
            $data = [
                "registration_ids" => $firebaseToken,
                "notification" => [
                    "title" => 'Applied Leave Notification',
                    "body" => $username . ' ' . 'has applied leave on' . ' ' . Carbon::parse($date)->format('d-m-y'),
                ],
            ];

            $dataString = json_encode($data);

            $headers = [
                'Authorization: key=' . $SERVER_API_KEY,
                'Content-Type: application/json',

            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
            $response = curl_exec($ch);
            // Log::info($ch);
            if ($response === false) {
                die(curl_error($ch));
            } else {
                $notifications = Notification::create([
                    'org_id' => $org_id,
                    'site_id' => $site_id,
                    'manager_id' => $manager_id,
                    'emp_id' => $emp_id,
                    'title' => 'Applied Leave Notification',
                    'body' => $username . ' ' . 'has applied leave on' . ' ' . Carbon::parse($date)->format('d-m-Y'),
                    'is_new' => 1,

                ]);

            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);

        }

    }
    public function EmpPendingLeaves($emp_id)
    {
        $leavestatuslookup = LookUp::where('slug', 'leave_status')->first();
        // $leavestatuslookuppendingId = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Pending')->first();
        try {
            $todayDate = Carbon::now()->format('Y-m-d');
            $pendingleaves = ApplyLeave::where('emp_id', $emp_id)->with('leavemasterdetails')
            // ->orderBy('created_at', 'desc')->where('start_date', '>=', $todayDate)->get();

                ->where(function ($q) use ($todayDate) {
                    $q->where('status', 'Pending')->orWhere('start_date', '>', $todayDate);
                })->orderBy('created_at', 'desc')->get();
            $pendingleaves->map(function ($item, $key) {
                $statusColor = 'primary';
                if ($item->status == 'Pending') {
                    $statusColor = 'primary';
                }
                if ($item->status == 'Cancelled') {
                    $statusColor = 'warning';
                }
                if ($item->status == 'Waiting') {
                    $statusColor = 'warning';
                }
                if ($item->status == 'Approved') {
                    $statusColor = 'success';
                }
                if ($item->status == 'Rejected') {
                    $statusColor = 'error';
                }
                if ($item->status == 'LOP') {
                    $statusColor = 'secondary';
                }
                $diff1 = strtotime($item->start_date) - strtotime($item->created_at);
                $period = abs(round($diff1 / 86400));
                $item['advance_leave_period'] = $period;
                $item['status_color'] = $statusColor;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'pendingleaves' => $pendingleaves]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }
    public function EmpLeaveHistory($emp_id)
    {
        try {
            $todayDate = Carbon::now()->format('Y-m-d');
            $pendingleaves = ApplyLeave::where('emp_id', $emp_id)->with('leavemasterdetails', 'empnamefetch', 'fetchmatrixdetails', 'fetchmatrixdetails.fetchhremployee')->where('status', '!=', 'Pending')
                ->orderBy('created_at', 'ASC')->where('start_date', '<=', $todayDate)->get();
            $pendingleaves->map(function ($item, $key) {
                $statusColor = 'primary';
                if ($item->status == 'Pending') {
                    $statusColor = 'primary';
                }
                if ($item->status == 'Cancelled') {
                    $statusColor = 'warning';
                }
                if ($item->status == 'Waiting') {
                    $statusColor = 'warning';
                }
                if ($item->status == 'Approved') {
                    $statusColor = 'success';
                }
                if ($item->status == 'Rejected') {
                    $statusColor = 'error';
                }
                if ($item->status == 'LOP') {
                    $statusColor = 'secondary';
                }
                $diff1 = strtotime($item->start_date) - strtotime($item->created_at);
                $period = abs(round($diff1 / 86400));
                $item['advance_leave_period'] = $period;
                $item['status_color'] = $statusColor;
            });
            $whoisprimarymanager = AssignManager::where('emp_id', $emp_id)->where('is_primary', 1)->with('empnamefetch')->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'pendingleaves' => $pendingleaves, 'primarymanager' => $whoisprimarymanager]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }

    public function EmpLeaveDetails(Request $request)
    {
        try {
            Log::info($request);
            $financial_year_start_date = FinancialYear::where('id', $request->financial_year)->where('current_fiscal', 1)->first();
            if ($financial_year_start_date) {
                $fin_start_date = $financial_year_start_date['start_date'];
                $fin_end_date = $financial_year_start_date['end_date'];
            }

            $all_employee_leaves = ApplyLeave::where('emp_id', $request->user_id);

            if ($request->leave_type) {
                $all_employee_leaves->where('leave_type', $request->leave_type);
            }

            if ($financial_year_start_date) {
                $all_employee_leaves->whereBetween('created_at', [$fin_start_date, $fin_end_date]);
            }

            $filtered_employee_leaves = $all_employee_leaves->get();
            $leave_data['applied'] = 0;
            $leave_data['approved'] = 0;
            $leave_data['cancelled'] = 0;
            $leave_data['escalated'] = 0;
            $leave_data['lop'] = 0;
            $leave_data['pending'] = 0;
            $leave_data['rejected'] = 0;
            $leave_data['waiting'] = 0;

            foreach ($filtered_employee_leaves as $leave) {
                switch ($leave->status) {
                    case 'Applied':
                        $leave_data['applied']++;
                        break;
                    case 'Approved':
                        $leave_data['approved']++;
                        break;
                    case 'Cancelled':
                        $leave_data['cancelled']++;
                        break;
                    case 'Escalated':
                        $leave_data['escalated']++;
                        break;
                    case 'Loss of Pay':
                        $leave_data['lop']++;
                        break;
                    case 'Pending':
                        $leave_data['pending']++;
                        break;
                    case 'Rejected':
                        $leave_data['rejected']++;
                        break;
                    case 'Waiting':
                        $leave_data['waiting']++;
                        break;
                    default:
                        break;
                }
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'leave_data' => $leave_data]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }

    public function FetchEmpLeaveByID($id)
    {
        try {
            $isbereavementleave = false;
            $empData = ApplyLeave::where('id', $id)->with('leavemasterdetails')->first();
            if ($empData->leavemasterdetails->leave_name == 'Bereavement Leave') {
                $isbereavementleave = true;
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'emp_data' => $empData, 'leave' => $isbereavementleave]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }
    public function empCancelLeave(Request $request)
    {

        $leavestatuslookup = LookUp::where('slug', 'leave_status')->first();
        $leavestatuslookuppendingId = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Cancelled')->first();
        try {
            DB::beginTransaction();
            $updateLeavecancel = ApplyLeave::where('id', $request->id)->update([
                'status' => $leavestatuslookuppendingId->shortname,
                'cancel_reason' => $request->cancel_reason,
            ]);
            LeaveApprovalMatrix::where('leave_id', $request->id)->update([
                'APPROVE_STATUS' => $leavestatuslookuppendingId->longname,
                // 'APPROVE_STATUS' => $leavestatuslookuppendingId->longname,
            ]);
            DB::commit();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.leavecancelled'), 'updateLeavecancel' => $updateLeavecancel]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }

    public function CountEmpAppliedLeavesByEmpID(Request $request)
    {
        try {
            $leave_details = LeaveMaster::where('id', $request->leave_id)->first();
            $user_org = HrEmployee::where('id', $request->emp_id)->value('org_id');
            if ($request->year_type == 'Financial Year') {
                $org_year = FinancialYear::where('current_fiscal', 1)->value('financial_year');

            } else {
                $org_year = Carbon::now()->format('Y');

            }

            if (isset($leave_details) && $leave_details->leave_name == 'Comp Off') {

                $systemparameters = SystemParameters::where('parameter_name', 'COMPOFF_validity')->where('status', 1)->first();
                $currentDate = Carbon::now();
                $daysToAdd = $systemparameters->parameter_value;
                // $int = (int)$daysToAdd;
                $valid_date = $currentDate->subDays($daysToAdd);

                $total_compoffs = TimeSheets::where('adjust_comoff_leave', 'Adjust leave')
                    ->where('submitted_date', '>', $valid_date)
                    ->where('emp_id', $request->emp_id)
                    ->where('timesheet_status', 'Approved')
                    ->get();

                $allotted_leaves = 0;
                $applied_leaves = 0;
                $balance_leave = 0;
                $availed_leave = 0;
                foreach ($total_compoffs as $compoff) {
                    $allotted_leaves = $allotted_leaves + $compoff->compoff_credit;
                    $balance_leave = $balance_leave + $compoff->compoff_total;
                    $applied_leaves = $applied_leaves + $compoff->compoff_debit;
                    $applied_leaves = ApplyLeave::where('emp_id', $request->emp_id)->where('leave_type', $request->leave_id)->sum('no_of_leaves');
                    $availed_leave = $availed_leave + $compoff->compoff_debit;
                }

            } else if ($request->leave_id >= 1) {

                $allotted_leaves = LeaveMaster::where('org_id', $user_org)
                    ->where('id', $request->leave_id)->value('no_of_leaves_allowed');

                $total_leaves = LeaveBalanceHistory::where('emp_id', $request->emp_id)
                    ->where('leave_type_id', $request->leave_id)
                    ->where('months', Carbon::now()->format('M'))
                    ->where('org_working_years', $org_year)
                    ->value('leave_total');
                $taken_leaves = LeaveBalanceHistory::where('emp_id', $request->emp_id)
                    ->where('leave_type_id', $request->leave_id)
                    ->where('org_working_years', $org_year)
                    ->value('leave_taken');

                $allotted_leaves = $total_leaves + $taken_leaves;

                $applied_leaves = ApplyLeave::where('emp_id', $request->emp_id)->where('leave_type', $request->leave_id)->where('status', '!=', 'Cancelled')->sum('no_of_leaves');
                $balance_leave = LeaveBalanceHistory::where('emp_id', $request->emp_id)->where('leave_type_id', $request->leave_id)->where('months', Carbon::now()->format('M'))
                    ->where('org_working_years', $org_year)->value('leave_total');

                $availed_leave = LeaveTransactions::where('emp_id', $request->emp_id)->where('updated_flag', 'Y')
                    ->where('reduction_leave_type_id', $request->leave_id)->sum('no_of_leaves');
            } else {
                $total_leaves = LeaveBalanceHistory::where('emp_id', $request->emp_id)
                    ->where('months', Carbon::now()->format('M'))->where('org_working_years', $org_year)
                    ->sum('leave_total');
                $taken_leaves = LeaveBalanceHistory::where('emp_id', $request->emp_id)
                    ->where('org_working_years', $org_year)
                    ->sum('leave_taken');
                $allotted_leaves = $total_leaves + $taken_leaves;
                $applied_leaves = ApplyLeave::where('emp_id', $request->emp_id)->where('status', '!=', 'Cancelled')->sum('no_of_leaves');
                $balance_leave = LeaveBalanceHistory::where('emp_id', $request->emp_id)->where('months', Carbon::now()->format('M'))->where('org_working_years', $org_year)->sum('leave_total');
                $availed_leave = LeaveTransactions::where('emp_id', $request->emp_id)->where('updated_flag', 'Y')->sum('no_of_leaves');
            }

            if ($availed_leave == null) {
                $availed_leave = 0;
            } else {
                $availed_leave = floor($availed_leave * 2) / 2;
            }

            if ($balance_leave == null) {
                $balance_leave = 0;
            } else {
                $balance_leave = floor($balance_leave * 2) / 2;
            }

            if ($allotted_leaves == null) {
                $allotted_leaves = 0;
            } else {
                $allotted_leaves = floor($allotted_leaves * 2) / 2;
            }

            if ($applied_leaves == null) {
                $applied_leaves = 0;
            } else {
                $applied_leaves = floor($applied_leaves * 2) / 2;
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'applied_leaves' => $applied_leaves,
                'availed_leave' => $availed_leave, 'balance_leave' => $balance_leave, 'allotted_leaves' => $allotted_leaves]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }

    public function FetchApprovalLeaves($emp_id)
    {

        try {
            $userRoles = '';
            $leaveAppliedby = HrEmployee::where('id', $emp_id)->first();
            foreach ($leaveAppliedby->emprole_name as $roles) {
                if ($roles == 'HR') {
                    $userRoles = 'HR';
                }
            }

            if ($userRoles == 'HR') {
                // $LeavesApplied = ApplyLeave::with('leavemasterdetails', 'empnamefetch')->where('org_id',$leaveAppliedby->org_id)->orderBy('created_at', 'ASC')->get();
                $LeavesApplied = ApplyLeave::join('hr_employee', 'hr_employee.id', 'apply_leave.emp_id')->with('leavemasterdetails', 'empnamefetch')->where('apply_leave.org_id', $leaveAppliedby->org_id)->where('hr_employee.site_id', $leaveAppliedby->site_id)->orderBy('apply_leave.created_at', 'desc')->select('apply_leave.*')->get();

                $LeavesApplied->map(function ($item, $key) {

                    $statusColor = 'primary';
                    if ($item->status == 'Pending') {
                        $statusColor = 'primary';
                    }
                    if ($item->status == 'Cancelled') {
                        $statusColor = 'warning';
                    }
                    if ($item->status == 'Waiting') {
                        $statusColor = 'warning';
                    }
                    if ($item->status == 'Approved') {
                        $statusColor = 'success';
                    }
                    if ($item->status == 'Rejected') {
                        $statusColor = 'error';
                    }
                    if ($item->status == 'LOP') {
                        $statusColor = 'secondary';
                    }
                    $diff1 = strtotime($item->start_date) - strtotime($item->created_at);
                    $period = abs(round($diff1 / 86400));
                    $item['advance_leave_period'] = $period;
                    $item['status_color'] = $statusColor;
                });
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'LeavesApplied' => $LeavesApplied]);
            } else {

                $leavesMatrixdetailsIDs = LeaveApprovalMatrix::orderBy('LEAVE_ID', 'ASC')->where('APPROVE_ID', $emp_id)->pluck('LEAVE_ID');
                $LeavesApplied = ApplyLeave::with('leavemasterdetails', 'empnamefetch')
                    ->whereIn('id', $leavesMatrixdetailsIDs)->where('status', '!=', 'Waiting')->orderBy('created_at', 'desc')->get();
                $LeavesApplied->map(function ($item, $key) {

                    $statusColor = 'primary';
                    if ($item->status == 'Pending') {
                        $statusColor = 'primary';
                    }
                    if ($item->status == 'Cancelled') {
                        $statusColor = 'warning';
                    }
                    if ($item->status == 'Waiting') {
                        $statusColor = 'warning';
                    }
                    if ($item->status == 'Approved') {
                        $statusColor = 'success';
                    }
                    if ($item->status == 'Rejected') {
                        $statusColor = 'error';
                    }
                    if ($item->status == 'LOP') {
                        $statusColor = 'secondary';
                    }
                    $diff1 = strtotime($item->start_date) - strtotime($item->created_at);
                    $period = abs(round($diff1 / 86400));
                    $item['advance_leave_period'] = $period;
                    $item['status_color'] = $statusColor;
                });
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'LeavesApplied' => $LeavesApplied]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }
    public function FetchEmpLeaveForApproval($id)
    {
        try {

            $isbereavementleave = false;
            $empData = ApplyLeave::where('id', $id)->with('leavemasterdetails', 'empnamefetch')->first();
            if ($empData->leavemasterdetails->leave_name == 'Bereavement Leave') {
                $isbereavementleave = true;
            }
            $extraCount = 0;
            $diff = strtotime($empData->end_date) - strtotime($empData->start_date);
            if (($empData->start_date_day_type == 'Full Day' && $empData->end_date_day_type == 'First Half') || ($empData->start_date_day_type == 'Second Half' && $empData->end_date_day_type == 'Full Day') || ($empData->start_date_day_type == 'First Half')) {
                $extraCount = -0.5;
            };
            $no_of_leaves = (abs(round($diff / 86400)) + 1 + $extraCount);
            $empData['no_of_leaves'] = $no_of_leaves;
            $empData['applied_at'] = Carbon::parse($empData->created_at)->format('d-M-Y');

            $matrixdetails = LeaveApprovalMatrix::where('LEAVE_ID', $empData->id)->where('UNIQUE_TIMELINE_ID', null)
                ->with('fetchhremployee')->get();

            $empData['matrixDetails'] = $matrixdetails;
            // $leave_approval_matrix = LeaveApprovalMatrix::where('LEAVE_ID', $empData->id)->where('UNIQUE_TIMELINE_ID', '!=', null)->latest('created_at')->first();
            $leave_approval_matrix = LeaveApprovalMatrix::where('LEAVE_ID', $empData->id)->latest('created_at')->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'emp_data' => $empData, 'leave' => $isbereavementleave, 'leave_approval_matrix' => $leave_approval_matrix]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }
    public function ApprovingRejectingStatus(Request $request)
    {
        try {
            $CurrentDate = Carbon::now()->format('Y-m-d');
            $leave_details = LeaveMaster::where('id', $request->leave_type)->first();

            $apply_leave_details = ApplyLeave::where('id', $request->leave_id)->first();
            if (isset($leave_details) && $leave_details->leave_name == 'Comp Off') {

                $systemparameters = SystemParameters::where('parameter_name', 'COMPOFF_validity')->where('status', 1)->first();
                $daysToAdd = $systemparameters->parameter_value;

                //applied date taken
                // $int = (int)$daysToAdd;
                $valid_date = $apply_leave_details->created_at->subDays($daysToAdd);

                $total_compoffs = TimeSheets::where('adjust_comoff_leave', 'Adjust leave')
                    ->where('submitted_date', '>', $valid_date)
                    ->where('emp_id', $apply_leave_details->emp_id)
                    ->where('timesheet_status', 'Approved')
                    ->get();

                $leaves_applied = $apply_leave_details->no_of_leaves;

                foreach ($total_compoffs as $compoff) {

                    // $updatetimesheetstatus = TimeSheets::where('id', $compoff->id)->update([
                    //     'timesheet_status' => $request->status,
                    //     'approver_comment' => $request->comment,
                    // ]);
                    if ($compoff->day_type == 'Full Day' && $leaves_applied >= 1) {
                        $leaves_total = 0;
                        $leaves_debit = 1;
                        $updatetimesheetstatus = TimeSheets::where('id', $compoff->id)->update([
                            'compoff_total' => $leaves_total,
                            'compoff_debit' => $leaves_debit,
                            'is_availed' => 1,
                        ]);

                        $leaves_applied = $leaves_applied - $leaves_debit;

                    } else if ($leaves_applied > 0) {
                        $leaves_total = 0;
                        $leaves_debit = 0.5;
                        $updatetimesheetstatus = TimeSheets::where('id', $compoff->id)->update([
                            'compoff_total' => $leaves_total,
                            'compoff_debit' => $leaves_debit,
                            'is_availed' => 1,
                        ]);
                        $leaves_applied = $leaves_applied - $leaves_debit;
                    }
                }
            }
            $checkEmpRole = false;
            $loggedempRoleId = FndUserRole::where('user_id', $request->logged_user_id)->pluck('role_id');
            $loggedempRoleName = Role::whereIn('id', $loggedempRoleId)->pluck('rolename');
            foreach ($loggedempRoleName as $roleName) {
                if ($roleName == 'HR') {
                    $checkEmpRole = true;
                }
            }
            $leavestatuslookupForupdate = LookUp::where('slug', 'leave_status')->first();
            if ($request->status == 'APPROVE') {
                $leavestatuslookup_Id = LookUp::where('parent_id', $leavestatuslookupForupdate->id)->where('shortname', 'Approved')->first();
            }
            if ($request->status == 'LOP') {
                $leavestatuslookup_Id = LookUp::where('parent_id', $leavestatuslookupForupdate->id)->where('shortname', 'LOP')->first();
                $todayCurrentDate = Carbon::now()->format('Y-m-d');
                $leaveDetailsfromID = ApplyLeave::where('id', $request->leave_id)->first();
                $leavemasteryear = LeaveMaster::where('id', $request->leave_type)->value('leave_calculation_year');
                if ($leavemasteryear == 'Financial Year') {
                    $fin_year = FinancialYear::where('current_fiscal', 1)->value('financial_year');
                } else {
                    $fin_year = Carbon::now()->year;
                }
                $CreateLeaveTransactions = LeaveTransactions::create([
                    'emp_id' => $leaveDetailsfromID->emp_id,
                    'leave_application_id' => $request->leave_id,
                    'leave_deduction_date' => $todayCurrentDate,
                    'no_of_leaves' => $leaveDetailsfromID->no_of_leaves,
                    'reduction_leave_type_id' => $request->leave_type,
                    'updated_flag' => 'L',
                    'org_workig_years' => $fin_year,
                ]);
                $CreateLeaveTransactions = EmployeeDailyLeaveBalance::whereDate('created_at', $apply_leave_details->start_date)->where('leave_type_id', $request->leave_type)->where('emp_id', $apply_leave_details->emp_id)->update([
                    'lop_days_count' => $leaveDetailsfromID->no_of_leaves,
                    'lop_status' => 'Reject & Mark as LOP',
                ]);
            }
            if ($request->status == 'REJECT') {
                $leavestatuslookup_Id = LookUp::where('parent_id', $leavestatuslookupForupdate->id)->where('shortname', 'Rejected')->first();
            }
            if ($request->status == 'CANCEL') {
                $leavestatuslookup_Id = LookUp::where('parent_id', $leavestatuslookupForupdate->id)->where('shortname', 'CANCELLED')->first();
            }
            if ($checkEmpRole) {
                $leave_cancelled_status = 0;
                $check_if_previous = ApplyLeave::where('id', $request->leave_id)->value('start_date') <= $CurrentDate;

                if ($check_if_previous) {
                    $leave_cancelled_status = 1;
                }

                $hrApproveType = 'HR';
                $checkHRisinmatrix = LeaveApprovalMatrix::where('LEAVE_ID', $request->leave_id)->where('APPROVE_TYPE', 'HR')->first();
                if ($checkHRisinmatrix) {
                    DB::beginTransaction();
                    $LeaveApprovalMatrix = LeaveApprovalMatrix::where('id', $checkHRisinmatrix->id)->update([
                        'LEAVE_ID' => $request->leave_id,
                        'APPROVE_ID' => $request->logged_user_id,
                        'APPROVE_STATUS' => $leavestatuslookup_Id->shortname,
                        'APPROVE_TYPE' => $hrApproveType,
                        'APPROVER_COMMENTS' => $request->approve_comments,
                        'approve_comments_reject_leave' => $request->approve_comments_reject_leave,
                        'UPDATED_BY' => $request->logged_user_id,
                    ]);
                    // die();
                    //for timeline
                    $unique_timeline_id = Str::uuid();
                    $LeaveApprovalMatrixfortimeline = LeaveApprovalTimeline::create([
                        'leave_id' => $request->leave_id,
                        'approve_id' => $request->logged_user_id,
                        'approve_status' => $leavestatuslookup_Id->shortname,
                        'approve_type' => $hrApproveType,
                        'updated_by' => $request->logged_user_id,
                    ]);

                    $updateStatusMainLeave = ApplyLeave::where('id', $request->leave_id)->update([
                        'status' => $leavestatuslookup_Id->shortname,
                        'leave_cancelled_status' => $leave_cancelled_status,
                    ]);
                    DB::commit();
                } else {
                    DB::beginTransaction();
                    $LeaveApprovalMatrix = LeaveApprovalMatrix::create([
                        'LEAVE_ID' => $request->leave_id,
                        'APPROVE_ID' => $request->logged_user_id,
                        'APPROVE_STATUS' => $leavestatuslookup_Id->shortname,
                        'APPROVE_TYPE' => $hrApproveType,
                        'APPROVER_COMMENTS' => $request->approve_comments,
                        'approve_comments_reject_leave' => $request->approve_comments_reject_leave,
                        'CREATED_BY' => $request->logged_user_id,
                    ]);
                    //for timeline
                    $unique_timeline_id = Str::uuid();
                    $LeaveApprovalMatrixfortimeline = LeaveApprovalTimeline::create([
                        'leave_id' => $request->leave_id,
                        'approve_id' => $request->logged_user_id,
                        'approve_status' => $leavestatuslookup_Id->shortname,
                        'approve_type' => $hrApproveType,
                        'approver_comments' => $request->approve_comments,
                        'apdated-by' => $request->logged_user_id,
                    ]);
                    $updateStatusMainLeave = ApplyLeave::where('id', $request->leave_id)->update([
                        'status' => $leavestatuslookup_Id->shortname,
                        'leave_cancelled_status' => $leave_cancelled_status,
                    ]);
                    DB::commit();
                }

            } else {

                $checkHRchangedstatus = LeaveApprovalMatrix::where('LEAVE_ID', $request->leave_id)->where('APPROVE_TYPE', 'HR')->first();
                if ($checkHRchangedstatus) {
                    $hrstatusfinal = $checkHRchangedstatus->APPROVE_STATUS;
                    return response()->json(['status' => 'CHANGED', 'message' => trans('returnmessage.hralreadychanged') . " " . $hrstatusfinal]);
                } else {
                    DB::beginTransaction();
                    $approveType = 'Manager';
                    $updateStatuschildLeave = LeaveApprovalMatrix::where('LEAVE_ID', $request->leave_id)->
                        where('APPROVE_ID', $request->logged_user_id)->where('UNIQUE_TIMELINE_ID', null)->update([
                        'APPROVE_STATUS' => $leavestatuslookup_Id->shortname,
                        'APPROVER_COMMENTS' => $request->approve_comments,
                        'APPROVE_TYPE' => $approveType,
                    ]);

                    //for timeline
                    $unique_timeline_id = Str::uuid();
                    $LeaveApprovalMatrixfortimeline = LeaveApprovalTimeline::create([
                        'leave_id' => $request->leave_id,
                        'approve_id' => $request->logged_user_id,
                        'approve_status' => $leavestatuslookup_Id->shortname,
                        'approve_type' => $approveType,
                        'approver_comments' => $request->approve_comments,
                        'updated_by' => $request->logged_user_id,
                    ]);
                    $updateStatusMainLeave = ApplyLeave::where('id', $request->leave_id)->update([
                        'status' => $leavestatuslookup_Id->shortname,
                    ]);
                    DB::commit();
                }
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.statusupdatedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }
    public function empCancelLeaveAfterStartDate(Request $request)
    {
        try {

            $leavestatuslookup = LookUp::where('slug', 'leave_status')->first();
            $leavestatuslookuppendingIdcancel = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Cancelled')->first();
            $leavestatuslookuppendingIdwaiting = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Waiting')->first();

            $checkstartdate = ApplyLeave::where('id', $request->id)->first();
            $todayDate = Carbon::now()->format('Y-m-d');
            if ($todayDate < $checkstartdate->start_date) {
                $updateLeavecancel = ApplyLeave::where('id', $request->id)->update([
                    'status' => $leavestatuslookuppendingIdcancel->shortname,
                    'cancel_reason' => $request->cancel_reason,
                ]);
            } else {
                $updateLeavecancel = ApplyLeave::where('id', $request->id)->update([
                    'status' => $leavestatuslookuppendingIdwaiting->shortname,
                    'cancel_reason' => $request->cancel_reason,
                    'hr_comments_leave_approval' => 1,
                ]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.leavecancelled'), 'updateLeavecancel' => $updateLeavecancel]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchAllEmployeeLeaveAppliedDetails()
    {
        try {
            $applied_leave_details = ApplyLeave::with('fetchmatrixdetails')->with(['empnamefetch' => function ($query) {
                $query->select('id', 'firstname');
            }])->whereMonth('created_at', Carbon::now()->month)->get();
            $applied_leave_details = $applied_leave_details->map(function ($item, $key) use ($applied_leave_details) {
                $applied_leave_details[$key]['leave_status'] = collect();
                foreach ($item->fetchmatrixdetails as $approve_details) {
                    $applied_leave_details[$key]['leave_status'] = $applied_leave_details[$key]['leave_status']->push($approve_details->APPROVE_STATUS);

                }
                return $item;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'employee_applied_leave' => $applied_leave_details]);
        } catch (Exception $e) {
            return resposne(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchLeaveDashboard($emp_id)
    {
        try {
            $leave_details = collect();
            $leavestatuslookup = LookUp::where('slug', 'leave_status')->first();
            $leavestatus_approved = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Approved')->first();
            $leavestatus_cancelled = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Cancelled')->first();
            $leavestatus_waiting = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Waiting')->first();
            $leavestatus_pending = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Pending')->first();
            $leavestatus_rejected = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Rejected')->first();
            $leavestatus_lop = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'LOP')->first();
            $leavestatus_escalated = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Escalated')->first();
            $total_applied_leave = ApplyLeave::where('emp_id', $emp_id)->count();
            $total_cancellel_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $leavestatus_cancelled->shortname)->count();
            $total_waiting_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $leavestatus_waiting->shortname)->count();
            $total_pending_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $leavestatus_pending->shortname)->count();
            $total_rejected_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $leavestatus_rejected->shortname)->count();
            $total_lop_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $leavestatus_lop->shortname)->count();
            $total_escalated_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $leavestatus_escalated->shortname)->count();
            $total_straight_approved_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $leavestatus_approved->shortname)->count();
            $total_approved_leave = $total_straight_approved_leave + $total_lop_leave;
            $leave_details = $leave_details->push((array) [
                'total_applied_leaves' => $total_applied_leave,
                'approved_leaves' => $total_approved_leave,
                'escalated_leaves' => $total_escalated_leave,
                'lop_leaves' => $total_lop_leave,
                'rejected_leaves' => $total_rejected_leave,
                'pending_leaves' => $total_pending_leave,
                'waiting_leaves' => $total_waiting_leave,
                'cancelled_leaves' => $total_cancellel_leave,
            ]);

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leavedashboarddetails' => $leave_details]);
        } catch (Exception $e) {
            return resposne(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchLeaveBalane($emp_id)
    {

        try {
            $leave_balance_details = collect();

            $casulleaveId = LeaveMaster::where('leave_name', 'Casual Leave')->value('id');
            $earnedleaveId = LeaveMaster::where('leave_name', 'Earned Leave')->value('id');
            $sickleaveid = LeaveMaster::where('leave_name', 'Sick Leave')->value('id');

            $casualleavebalance = LeaveBalanceHistory::where('emp_id', $emp_id)->where('leave_type_id', $casulleaveId)->value('leave_total');
            $earnedleavebalance = LeaveBalanceHistory::where('emp_id', $emp_id)->where('leave_type_id', $earnedleaveId)->value('leave_total');
            $sickleavebalance = LeaveBalanceHistory::where('emp_id', $emp_id)->where('leave_type_id', $sickleaveid)->value('leave_total');

            $leave_balance_details = $leave_balance_details->push((array) [
                'total_casual_leaves' => $casualleavebalance,
                'total_earned_leaves' => $earnedleavebalance,
                'total_sick_leaves' => $sickleavebalance,
            ]);

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leavebalancedetails' => $leave_balance_details]);
        } catch (Exception $e) {
            return resposne(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchAllLeaveBalaneCount($emp_id)
    {

        try {
            $all_leavemaster = LeaveMaster::where('is_special_leave', 0)->where('status', 1)->get();
            $all_leavemaster->map(function ($item, $key) use ($emp_id) {
                $leave_types = LeaveMaster::where('leave_name', $item->leave_name)->value('id');
                $leavebalance = LeaveBalanceHistory::where('emp_id', $emp_id)->where('leave_type_id', $leave_types)->value('leave_total');
                if ($leavebalance) {
                    $total_leave_balance = $leavebalance;
                } else {
                    $total_leave_balance = 0;
                }
                $applied_leave = ApplyLeave::where('leave_type', $leave_types)->where('emp_id', $emp_id)->get();

                if ($applied_leave) {
                    $total_no_of_leave = 0;
                    foreach ($applied_leave as $item1) {
                        $no_of_leaves = $item1->no_of_leaves;
                        $total_no_of_leave = $total_no_of_leave + $no_of_leaves;
                    };
                } else {
                    $total_no_of_leave = 0;
                }
                $item['no_of_leaves'] = floor($total_no_of_leave * 2) / 2;
                $item['leave_balance'] = floor($total_leave_balance * 2) / 2;
            });

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leavebalancedetails' => $all_leavemaster]);
        } catch (Exception $e) {
            return resposne(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchLeaveBreakup(Request $request)
    {
        try {
            $leave_breakup_details = LeaveTransactions::where('leave_application_id', $request->leave_application_id)
                ->with('leave_type')
                ->with(['available_leaves' => function ($query) use ($request) {
                    $query->where('emp_id', $request->user_id)
                        ->whereDate('created_at', $request->start_date);
                }])
                ->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leave_breakup_details' => $leave_breakup_details]);

        } catch (Exception $e) {
            return resposne(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchLeaveHistory($leave_application_id)
    {
        try {

            // $leavehistorydetails = LeaveApprovalMatrix::where('LEAVE_ID', $leave_application_id)->with('fetchapplication.employeeDetails', 'fetchapprover')->where('UNIQUE_TIMELINE_ID', "!=", null)->orderBy('created_at', 'desc')->get();
            $leavehistorydetails = LeaveApprovalTimeline::where('leave_id', $leave_application_id)->with('fetchapplication.employeeDetails', 'fetchapprover')->orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leavehistorydetails' => $leavehistorydetails]);
        } catch (Exception $e) {
            return resposne(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchLeavesandFinancialyear()
    {
        try {
            $financial_year = FinancialYear::orderBy('financial_year', 'DESC')->get();
            $default_year = FinancialYear::orderBy('financial_year', 'DESC')->value('id');
            $leave_type = LeaveMaster::get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'financial_year' => $financial_year, 'leave_type' => $leave_type, 'default_year' => $default_year]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchEmpApplieLeavesDetails(Request $request)
    {
        try {
            // $current_month_emp_applied_leave = ApplyLeave::with('leavemasterdetails', 'employeeDetails')->where("emp_id", $request->emp_id)->whereMonth('start_date', Carbon::now()->month)->whereYear('start_date', Carbon::now()->year)->get();
            $leavesMatrixdetailsIDs = LeaveApprovalMatrix::orderBy('LEAVE_ID', 'ASC')->where('APPROVE_ID', $request->emp_id)->pluck('LEAVE_ID');
            $current_month_emp_applied_leave = ApplyLeave::with('leavemasterdetails', 'employeeDetails')->whereMonth('start_date', Carbon::now()->month)
                ->whereYear('start_date', Carbon::now()->year)
                ->where('status', 'Approved')
                ->whereIn('id', $leavesMatrixdetailsIDs)
                ->get();
            $current_month_emp_applied_leave->map(function ($item, $key) {
                $statusColor = 'primary';
                if ($item->status == 'Pending') {
                    $statusColor = 'primary';
                }
                if ($item->status == 'Cancelled') {
                    $statusColor = 'warning';
                }
                if ($item->status == 'Waiting') {
                    $statusColor = 'warning';
                }
                if ($item->status == 'Approved') {
                    $statusColor = 'success';
                }
                if ($item->status == 'Rejected') {
                    $statusColor = 'error';
                }
                if ($item->status == 'LOP') {
                    $statusColor = 'secondary';
                }
                $item['color'] = $statusColor;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'current_month_emp_applie_leave' => $current_month_emp_applied_leave]);

        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

}

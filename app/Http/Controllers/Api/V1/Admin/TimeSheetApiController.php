<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\HrHolidayList;
use App\Models\SystemParameters;
use App\Models\LookUp;
use App\Models\PmoProject;
use App\Models\ProjectResourceAllocation;
use App\Models\TimeSheets;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimeSheetApiController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 23 Jan, 2023
     *
     * @updated-on:N/A
     */

    public function getTimesheet(Request $request)
    {
        try {
            $TimesheetSubmit = 0;
            $timesheet = TimeSheets::where('submitted_date', $request->submittedDate)->where('emp_id', $request->empID)->orderBy('timesheet_status', 'DESC')->get();
            $timesheet->map(function ($item, $key) {
                $project_slug = PmoProject::where('id', $item->project_id)->value('slug');
                if ($item->timesheet_status == 'Rejected' || $item->timesheet_status == 'Approved') {
                    $status_update = true;
                } else {
                    $status_update = false;
                }
                $project_manager_id = PmoProject::where('id', $item->project_id)->value('project_manager_id');
                $project_manager = HrEmployee::where('id', $project_manager_id)->first();
                $item['project_slug'] = $project_slug;
                $item['status_update'] = $status_update;
                $item['project_manager'] = $project_manager;
                $item['noOfHourerrorMessage'] = "";
                $item['noOfHourerror'] = false;
            });
            foreach ($timesheet as $activity) {
                if ($activity->submit_for_approval != 1) {
                    $TimesheetSubmit = $TimesheetSubmit + 1;
                }
            }
            $timesheetAllprojects = TimeSheets::where('submitted_date', $request->submittedDate)->where('emp_id', $request->empID)->get();
            $max_work_hours_row = SystemParameters::where('slug','maximum_working_hours')->first();
            if($max_work_hours_row){
                $remainingWorking_hours = ($max_work_hours_row->parameter_value - $timesheetAllprojects->sum('no_of_hrs'));
                $maximumworkinghour = $max_work_hours_row->parameter_value ;
            }
            else{
                $remainingWorking_hours = (8 - $timesheetAllprojects->sum('no_of_hrs'));
                $maximumworkinghour = 8;
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'timesheet' => $timesheet, 'remaining_hours' => $remainingWorking_hours, 'all_activity_approved' => $TimesheetSubmit , 'maximumworkinghour'=>$maximumworkinghour]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedget'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     *  @author: Sowmya J
     *
     * @created-on: 23 Jan, 2023
     *
     * @updated-on:N/A
     */
    public function createTimesheet(Request $request)
    {

        try {
         
            $checkExistprojectorNot = TimeSheets::where('submitted_date', $request->submittedDate)->where('emp_id', $request->empID)->first();
            $timesheetProjects = TimeSheets::where('submitted_date', $request->submittedDate)->where('emp_id', $request->empID)->get();
            $remainingWorking_hours_otherProjects = $timesheetProjects->sum('no_of_hrs');
            $todays_working_hours = 0;
            $currenttime = date('Y-m-d h:i:s');
            foreach ($request->activities as $working_hours) {
                $todays_working_hours = $working_hours['no_of_hrs'] + $todays_working_hours;
            }
            $totalWorkhoursAllproject = $todays_working_hours;
            $is_holiday = 'false';
            $is_weekoff = 'true';
            $checkdaynameofdateapplied = Carbon::parse($request->submittedDate)->dayName;
            $checkemployeeworkingdays = HrEmployee::where('id', $request->empID)->value('working_days');
            $checkgeneralholidays = HrHolidayList::where('holiday_type', 'General')->pluck('from_date');
            if ($request->adjust_compoff_leave == '') {
                $is_holiday = 'false';
                $is_weekoff = 'false';
            } else {
                foreach ($checkgeneralholidays as $gen_holidays) {
                    if ($gen_holidays == $request->submittedDate) {
                        $is_holiday = 'true';
                    }
                }
                foreach (json_decode($checkemployeeworkingdays) as $workingdays) {
                    if ($checkdaynameofdateapplied == $workingdays) {
                        $is_weekoff = 'false';
                    }
                }
            }

            $approvalstatuslookup = LookUp::where('slug', 'leave_status')->first();
            $approvalstatuslookuppending = LookUp::where('parent_id', $approvalstatuslookup->id)->where('shortname', 'Pending')->first();
            if ($totalWorkhoursAllproject <= $request->maxWorkhours) {
                foreach ($request->activities as $taskadded) {
                    if ($taskadded['id'] == 0) {
                        $project_id = PmoProject::select('id')->where('slug', $taskadded['project_slug'])->first();
                        $unique_id_compoff = ($request->empID . "-" . $request->submittedDate . "-" . $project_id->id);
                        if ($is_weekoff == 'true' || $is_holiday == 'true') {
                       

                            $timesheet = TimeSheets::create([
                                'project_id' => $project_id->id,
                                'submitted_date' => $taskadded['submitted_date'],
                                'task_name' => $taskadded['task_name'],
                                'task_desc' => $taskadded['task_desc'],
                                'no_of_hrs' => $taskadded['no_of_hrs'],
                                'task_status' => $taskadded['task_status'],
                                'timesheet_status' => $taskadded['timesheet_status'],
                                'emp_comment' => $taskadded['emp_comment'],
                                'eta_given' => $taskadded['eta_given'],
                                'emp_id' => $taskadded['emp_id'],
                                'org_id' => $taskadded['org_id'],
                                'comp_off_approval' => $approvalstatuslookuppending->shortname,
                                'comp_off_flag' => 1,
                                'unique_id_compoff' => $unique_id_compoff,
                                'adjust_comoff_leave' => $request->adjust_compoff_leave,
                                'day_type' => $request->day_type,
                                'compoff_type' => $request->compoff_type,
                                'created_by' => Auth::user()->emp_id,
                                'created_at' => $currenttime,
                                'updated_at' => $currenttime,
                            ]);
                        } else {
                        
                            $timesheet = TimeSheets::create([
                                'project_id' => $project_id->id,
                                'submitted_date' => $taskadded['submitted_date'],
                                'task_name' => $taskadded['task_name'],
                                'activity_name' => $taskadded['activity_name'],
                                'task_desc' => $taskadded['task_desc'],
                                'task_status' => $taskadded['task_status'],
                                'no_of_hrs' => $taskadded['no_of_hrs'],
                                'timesheet_status' => $taskadded['timesheet_status'],
                                'emp_comment' => $taskadded['emp_comment'],
                                'approver_comment' => $taskadded['approver_comment'],
                                'dependency_comment' => $taskadded['dependency_comment'],
                                'eta_given' => $taskadded['eta_given'],
                                'eta_taken' => $taskadded['eta_taken'],
                                'emp_id' => $taskadded['emp_id'],
                                'org_id' => $taskadded['org_id'],
                                'unique_id_compoff' => $unique_id_compoff,
                                'created_by' => Auth::user()->emp_id,
                                'created_at' => $currenttime,

                            ]);
                        }
                    } else {
                        $project_id = PmoProject::select('id')->where('slug', $taskadded['project_slug'])->first();
                        if ($request->adjust_compoff_leave) {
                            $comp_off_flag = 1;
                            $comp_off_approval = $approvalstatuslookuppending->shortname;
                        } else {
                            $comp_off_flag = 0;
                            $comp_off_approval = null;
                        }
                        $unique_id_compoff = ($request->empID . "-" . $request->submittedDate . "-" . $project_id->id);
                        $timesheetupdate = TimeSheets::where('id', $taskadded['id'])->update([
                            'project_id' => $project_id->id,
                            'submitted_date' => $taskadded['submitted_date'],
                            'task_name' => $taskadded['task_name'],
                            'activity_name' => $taskadded['activity_name'],
                            'task_desc' => $taskadded['task_desc'],
                            'task_status' => $taskadded['task_status'],
                            'no_of_hrs' => $taskadded['no_of_hrs'],
                            'timesheet_status' => $taskadded['timesheet_status'],
                            'emp_comment' => $taskadded['emp_comment'],
                            'unique_id_compoff' => $unique_id_compoff,
                            'approver_comment' => $taskadded['approver_comment'],
                            'eta_given' => $taskadded['eta_given'],
                            'eta_taken' => $taskadded['eta_taken'],
                            'emp_id' => $taskadded['emp_id'],
                            'org_id' => $taskadded['org_id'],
                            'active' => $taskadded['active'],
                            'dependency' => $taskadded['dependency'],
                            'dependency_comment' => $taskadded['dependency_comment'],
                            'adjust_comoff_leave' => $request->adjust_compoff_leave,
                            'comp_off_flag' => $comp_off_flag,
                            'comp_off_approval' => $comp_off_approval,
                            'day_type' => $request->day_type,
                            'compoff_type' => $request->compoff_type,
                            'updated_at' => $currenttime,
                            'updated_by' => Auth::user()->emp_id,
                        ]);

                        $rejectCheck = TimeSheets::where('id', $taskadded['id'])->value('timesheet_status');
                        if ($rejectCheck == 'Rejected') {
                            TimeSheets::where('id', $taskadded['id'])->update([
                                'timesheet_status' => null,
                                'submit_for_approval' => null,
                            ]);
                        }
                    }

                }

                if ($checkExistprojectorNot) {
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.timesheetupdatedsuccesfully')]);
                } else {
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.timesheetcreatedsuccesfully')]);
                }
            } else {
                return response()->json(['status' => 'NO_HOURS', 'message' => trans('returnmessage.maximum_working_hours_per_day_is')]);
            }

        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: Sowmya J
     *
     * @created-on: 23 Jan, 2023
     *
     * @updated-on:N/A
     */
    public function deleteTimesheet(Request $request)
    {
        try {
            foreach ($request->delete_ids as $ids) {
                $deleted_timesheet = TimeSheets::where('id', $ids)->delete();
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_timesheet' => $deleted_timesheet]);
        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
/**
 * Remove the specified resource from storage.
 *
 * @param  int  $id
 * @return \Illuminate\Http\Response
 *  @author: Sowmya J
 *
 * @created-on: 24 Jan, 2023
 *
 * @updated-on:N/A
 */
    public function fetchEmpAllTimesheet($emp_id)
    {
        try {
            $timesheet = TimeSheets::where('emp_id', $emp_id)->with('project_details')->get();
            $timesheet->map(function ($item, $key) {
                $statusColor = 'primary';
                if ($item->submit_for_approval == 1) {
                    if ($item->timesheet_status == 'Rejected') {
                        $statusColor = 'red';
                    }
                    if ($item->timesheet_status == 'Approved') {
                        $statusColor = 'success';
                    }
                    if ($item->timesheet_status == null) {
                        $statusColor = 'primary';
                    }
                } else {
                    $statusColor = '#ffcc00';
                }

                $item['status_color'] = $statusColor;
            });

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'timesheet' => $timesheet]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedget'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * displaying resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: Sowmya J
     *
     * @created-on:1 Feb, 2023
     *
     * @updated-on:N/A
     */
    public function getspecificTimesheet($slug)
    {
        $userid = User::with('hr_employee')->where('id', Auth::user()->id)->first();
        $project_id = PmoProject::select('id')->where('slug', $slug)->first();
        try {
            $timesheet = TimeSheets::with('project_details')->where('project_id', $project_id->id)->where('emp_id', $userid->emp_id)->get();
            $timesheet->map(function ($item, $key) {
                $statusColor = 'primary';
                if ($item->submit_for_approval == 1) {
                    if ($item->timesheet_status == 'Rejected') {
                        $statusColor = 'red';
                    }
                    if ($item->timesheet_status == 'Approved') {
                        $statusColor = 'success';
                    }
                    if ($item->timesheet_status == null) {
                        $statusColor = 'primary';
                    }
                } else {
                    $statusColor = '#ffcc00';
                }

                $item['status_color'] = $statusColor;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'timesheet' => $timesheet]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchAssignedProjectById($id)
    {
        try {
            $formatted_current_date = Carbon::now()->format('Y-m-d');
            $expired_project = ProjectResourceAllocation::where('end_date', '>=', $formatted_current_date)
                ->orWhere('end_date', null)->pluck('id');
            $resources = ProjectResourceAllocation::where('emp_id', $id)
                ->whereIn('id', $expired_project)
                ->where('start_date', '<=', $formatted_current_date)->pluck('project_id');
            $ActiveProjects = PmoProject::whereIn('id', $resources)->orWhere('project_manager_id', $id)->where('active_flag', 1)->get();
            $sluglength = count($ActiveProjects);
       
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'),
                'assigned_project' => $ActiveProjects, 'sluglength' => $sluglength]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchAssignedAllProjectById($id)
    {
        try {
            $current_date = Carbon::now()->format('Y-m-d');
            $resources = ProjectResourceAllocation::where('emp_id', $id)->pluck('project_id');
            $ActiveProjects = PmoProject::
            where(function($q) use($resources,$id) {
                $q->whereIn('id', $resources)
                ->orWhere('project_manager_id', $id);
             })
             ->where('start_date','<=',$current_date)
            ->where('active_flag', 1)
            ->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'),
                'assigned_project' => $ActiveProjects]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function CheckTimeAvailability(Request $request)
    {
        try {

            $timesheetAllprojects = TimeSheets::where('submitted_date', $request->Date)->where('emp_id', $request->userID)->get();
            $remainingWorking_hours = $timesheetAllprojects->sum('no_of_hrs');
            if ($remainingWorking_hours >= $request->maxworkHours) {
                return response()->json(['message' => trans('returnmessage.You_have_worked') . " " . $request->maxworkHours . " " . trans('returnmessage._hours_in_other_project')]);
            } else {
                $timesheetAllprojects = TimeSheets::where('submitted_date', $request->Date)->where('emp_id', $request->userID)->get();

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'),
                    'timesheet_all_projects' => $timesheetAllprojects]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function checkTimesheetExist(Request $request)
    {
        try {
            $timesheetAllprojects = TimeSheets::where('submitted_date', $request->Date)->where('emp_id', $request->userID)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'),
                'time_sheet_exist' => $timesheetAllprojects]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function DownloadTimesheet(Request $request)
    {
 
        $dateArray = date_parse_from_format('Y-m', $request->monthSelected);
        $totalDaysinMonth = Carbon::now()->month($dateArray['month'])->daysInMonth;
        $TDIM = $totalDaysinMonth;
        $totalWeekends = '0';
        $timesheetDownloadEmp ="";
        $dummyday = '1';
        while ($TDIM > 0) {
            $gotDate = $dateArray['year'] . "-" . $dateArray['month'] . "-" . $dummyday;
            $gotDateName = Carbon::parse($gotDate)->dayName;
            if ($gotDateName == "Saturday" || $gotDateName == "Sunday") {
                $totalWeekends++;
            }
            $dummyday++;
            $TDIM--;
        }
        $totalWorkingdaysInaMonth = $totalDaysinMonth - $totalWeekends;

        try {

            if ($request->selectedOption == 'project_monthly') {
if($request->projectResourse==0){
    $countworkdays='';
    $nameemp=ProjectResourceAllocation::join('hr_employee','emp_id','=','hr_employee.id')->where('project_id',$request->projectSelected)->pluck('hr_employee.id');

    $timesheetDownloadEmp = TimeSheets::whereIn('emp_id', $nameemp)
    ->whereMonth('submitted_date', $dateArray['month'])
    ->whereYear('submitted_date', $dateArray['year'])->with('employee_details', 'project_details')->where('submit_for_approval',1)->get();
}else{
    $nameemp = HrEmployee::where('id', $request->projectResourse)->first();
    $projectIDArray = PmoProject::where('id', $request->projectSelected)->pluck('id');
    $quotes = ['[', ']'];
    $project_id = str_replace($quotes, '', $projectIDArray);
    $timesheetDownloadEmp = TimeSheets::where('project_id', $project_id)->where('emp_id', $request->projectResourse)
        ->whereMonth('submitted_date', $dateArray['month'])
        ->whereYear('submitted_date', $dateArray['year'])->with('employee_details', 'project_details')->where('submit_for_approval',1)->get();
    $countworkdays = TimeSheets::where('emp_id', $request->projectResourse)->where('project_id', $project_id)
        ->whereMonth('submitted_date', $dateArray['month'])
        ->whereYear('submitted_date', $dateArray['year'])->where('submit_for_approval',1)->distinct()->count(['submitted_date']);
}
               

            }
            if ($request->selectedOption == 'employee') {
                $nameemp = HrEmployee::where('id', $request->EmployeeID)->first();
                if ($request->projectID != '0') {
                    $timesheetDownloadEmp = TimeSheets::where('project_id', $request->projectID)->where('emp_id', $request->EmployeeID)
                        ->whereMonth('submitted_date', $dateArray['month'])
                        ->whereYear('submitted_date', $dateArray['year'])->with('employee_details', 'project_details')->where('submit_for_approval',1)->get();
                    $countworkdays = TimeSheets::where('emp_id', $request->EmployeeID)->where('project_id', $request->projectID)
                        ->whereMonth('submitted_date', $dateArray['month'])
                        ->whereYear('submitted_date', $dateArray['year'])->where('submit_for_approval',1)->distinct()->count(['submitted_date']);
                } else {
                    $timesheetDownloadEmp = TimeSheets::where('emp_id', $request->EmployeeID)
                        ->whereMonth('submitted_date', $dateArray['month'])
                        ->whereYear('submitted_date', $dateArray['year'])->with('employee_details', 'project_details')->where('submit_for_approval',1)->get();
                    $countworkdays = TimeSheets::where('emp_id', $request->EmployeeID)
                        ->whereMonth('submitted_date', $dateArray['month'])
                        ->whereYear('submitted_date', $dateArray['year'])->where('submit_for_approval',1)->distinct()->count(['submitted_date']);
                }

            }

            if ($request->selectedOption == 'project') {

                $nameemp = HrEmployee::where('id', $request->projectResourse)->first();
                $projectIDArray = PmoProject::where('slug', $request->projectSelected)->pluck('id');
                $quotes = ['[', ']'];
                $project_id = str_replace($quotes, '', $projectIDArray);
                $timesheetDownloadEmp = TimeSheets::where('project_id', $project_id)->where('emp_id', $request->projectResourse)
                    ->whereMonth('submitted_date', $dateArray['month'])
                    ->whereYear('submitted_date', $dateArray['year'])->with('employee_details', 'project_details')->where('submit_for_approval',1)->get();
                $countworkdays = TimeSheets::where('emp_id', $request->projectResourse)->where('project_id', $project_id)
                    ->whereMonth('submitted_date', $dateArray['month'])
                    ->whereYear('submitted_date', $dateArray['year'])->where('submit_for_approval',1)->distinct()->count(['submitted_date']);

            }

            if ($request->selectedOption == 'monthly') {
                $nameemp = '';
                $countworkdays = '';
                $checkOrgemp = HrEmployee::where('org_id', $request->orgSelected)->pluck('id');
                $timesheetDownloadEmp = TimeSheets::whereIn('emp_id', $checkOrgemp)
                    ->whereMonth('submitted_date', $dateArray['month'])
                    ->whereYear('submitted_date', $dateArray['year'])->with('employee_details', 'project_details')->where('submit_for_approval',1)->get();
            }

            if (sizeof($timesheetDownloadEmp) == '0') {
                return response()->json(['status' => 'ERR', 'message' => trans('returnmessage.nodatafound')]);
            } else {
                $timesheetDownloadEmp->map(function ($item, $key) {
                    return $item['sl_no'] = $key + 1;
                });
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'),
                    'empTimesheet' => $timesheetDownloadEmp, 'empname' => $nameemp, 'totalWorkdays' => $totalWorkingdaysInaMonth, 'countworkdays' => $countworkdays]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function DownloadEmployeeTimesheet(Request $request)
    {
        try {
            $hremployeename = HrEmployee::where('id', $request->emp_id)->first();
            $monthselected = Carbon::parse($request->start_date)->format('F-Y');
            if ($request->project_slug == 'all_projects') {
                $emptimesheetdetails = TimeSheets::whereBetween('submitted_date', [$request->start_date, $request->end_date])
                    ->where('emp_id', $request->emp_id)->get();

                $totalDays = TimeSheets::whereBetween('submitted_date', [$request->start_date, $request->end_date])
                    ->where('emp_id', $request->emp_id)->distinct('submitted_date')->count();

                $totalHours = TimeSheets::whereBetween('submitted_date', [$request->start_date, $request->end_date])
                    ->where('emp_id', $request->emp_id)->sum('no_of_hrs');
            } else {
                $findprojectidfromslug = PmoProject::where('slug', $request->project_slug)->value('id');
                $emptimesheetdetails = TimeSheets::whereBetween('submitted_date', [$request->start_date, $request->end_date])
                    ->where('emp_id', $request->emp_id)->where('project_id', $findprojectidfromslug)->get();

                $totalDays = TimeSheets::whereBetween('submitted_date', [$request->start_date, $request->end_date])
                    ->where('emp_id', $request->emp_id)->where('project_id', $findprojectidfromslug)->distinct('submitted_date')->count();

                $totalHours = TimeSheets::whereBetween('submitted_date', [$request->start_date, $request->end_date])
                    ->where('emp_id', $request->emp_id)->where('project_id', $findprojectidfromslug)->sum('no_of_hrs');
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'timesheetdownload' => $emptimesheetdetails, 'employeedetails' => $hremployeename,
                'monthselected' => $monthselected, 'totalDays' => $totalDays, 'totalHours' => $totalHours]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchManagerProjects($user_id)
    {
        try {
            $project = PmoProject::where('project_manager_id', $user_id)->where('active_flag', 1)->get();
            $project_inactive = PmoProject::where('project_manager_id', $user_id)->where('active_flag', 0)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'projects' => $project,'project_inactive' => $project_inactive]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchProjectsResources($project_id)
    {
        try {
            $resources = ProjectResourceAllocation::where('project_id', $project_id)->with('hr_emp_id')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'resources' => $resources]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchTimesheetApproval(Request $request)
    {
        try {
       
            $dateformatArray = date_parse_from_format('Y-m', $request->month);
            if ($request->resource == '0') {
                $timesheet = TimeSheets::where('project_id', $request->project)->
                    whereYear('submitted_date', $dateformatArray['year'])->whereMonth('submitted_date', $dateformatArray['month'])->
                    with('project_details', 'employee_details')->where('submit_for_approval', 1)->orderBy('emp_id', 'ASC')->
                    orderBy('submitted_date', 'DESC')->get();
              
            } else {
                $timesheet = TimeSheets::where('emp_id', $request->resource)->
                    where('project_id', $request->project)->
                    whereYear('submitted_date', $dateformatArray['year'])
                    ->whereMonth('submitted_date', $dateformatArray['month'])->
                    with('project_details', 'employee_details')->where('submit_for_approval', 1)
                    ->orderBy('emp_id', 'ASC')->
                    orderBy('submitted_date', 'DESC')->get();
            }

//             $timesheet->map(function ($item, $key) {
            //                 $tot_no_of_hrs = TimeSheets::where('unique_id_compoff', $item->unique_id_compoff)->sum('no_of_hrs');
            //                 $tot_eta_taken = TimeSheets::where('unique_id_compoff', $item->unique_id_compoff)->sum('eta_taken');
            //                 $tot_eta_given = TimeSheets::where('unique_id_compoff', $item->unique_id_compoff)->sum('eta_given');
            // ;
            //                 $item['approvercommenterrormessage'] = null;
            //                 $item['approvercommenterror'] = false;
            //                 $item['tot_no_of_hrs'] = $tot_no_of_hrs;
            //                 $item['tot_eta_taken'] = $tot_eta_taken;
            //                 $item['tot_eta_given'] = $tot_eta_given;
            //             });
          
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $timesheet]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function UpdateTimesheetStatus(Request $request)
    {
        try {

            $updatetimesheetstatus = TimeSheets::where('id', $request->id)->update([
                'timesheet_status' => $request->status,
                'approver_comment' => $request->comment,
            ]);

            $is_it_compoff = TimeSheets::where('unique_id_compoff', $request->unique_id)->where('adjust_comoff_leave', 'Adjust Leave')->first();
            if (isset($is_it_compoff)) {
            
                $credited_leave = 0;
                if ($is_it_compoff->day_type == 'Full Day') {
                    $credited_leave = 1;

                } else if ($is_it_compoff->day_type != null) {
                    $credited_leave = 0.5;

                }
                $updatetimesheetstatus = TimeSheets::where('unique_id_compoff', $request->unique_id)->update([
                    'compoff_credit' => $credited_leave,
                    'compoff_total' => $credited_leave,
                ]);
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.timesheetupdatedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function UpdateTimesheetGroupStatus(Request $request)
    {
        try {
            foreach ($request->unique_ids as $ids) {
                $updatetimesheet = TimeSheets::where('id', $ids['id'])->update([
                    'timesheet_status' => $request->status,
                    'approver_comment' => $ids['comment'],
                ]);

                $is_it_compoff = TimeSheets::where('unique_id_compoff', $ids['unique_id'])->where('adjust_comoff_leave', 'Adjust Leave')->first();
                $credited_leave = 0;

                if (isset($is_it_compoff)) {
                    if ($is_it_compoff->day_type == 'Full Day') {
                        $credited_leave = 1;
                    } else if ($is_it_compoff->day_type == 'First Half' || $is_it_compoff->day_type == 'Second Half') {
                        $credited_leave = 0.5;
                    }

                    $updatetimesheetstatus = TimeSheets::where('unique_id_compoff', $ids['unique_id'])
                        ->update([
                            'compoff_credit' => $credited_leave,
                            'compoff_total' => $credited_leave,
                            'comp_off_approval' => 'Completed',

                        ]);
                }

            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.timesheetupdatedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function GetTimesheetUniqueId($unique_id)
    {
        try {
            $gettimesheet = TimeSheets::where('unique_id_compoff', $unique_id)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.timesheetupdatedsuccessfully'), 'gettimesheet' => $gettimesheet]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function submitApprovalTimesheet(Request $request)
    {
        try {
            $comp_off_flag = 0;
            $comp_off_flag = null;
            $adjust_comp_off = null;
            $day_type = null;
            $comp_off_approval = null;
            $approvalstatuslookup = LookUp::where('slug', 'leave_status')->first();
            $approvalstatuslookuppending = LookUp::where('parent_id', $approvalstatuslookup->id)->where('shortname', 'Pending')->first();
            if ($request->adjust_compoff_leave) {
                $comp_off_flag = 1;
                $adjust_comp_off = $request->adjust_compoff_leave;
                $day_type = $request->day_type;
                $comp_off_approval = $approvalstatuslookuppending->shortname;
            }
            //else {
            //     $comp_off_flag = NULL;
            //     $adjust_comp_off = NULL;
            //     $day_type = NULL;
            //     $comp_off_approval = NULL;
            // }
            TimeSheets::where('emp_id', $request->emp_id)->where('submitted_date', $request->submited_date)->update([
                'submit_for_approval' => 1,
                'adjust_comoff_leave' => $adjust_comp_off,
                'compoff_type' => $day_type,
                'comp_off_flag' => $comp_off_flag,
                'comp_off_approval' => $comp_off_approval,
            ]);

          
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.timesheet_submitted')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchProjectManagername($slug)
    {
        try {
            $project_manager = PmoProject::where('slug', $slug)->with('manager_details')->first();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'project_manager' => $project_manager]);

        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

}

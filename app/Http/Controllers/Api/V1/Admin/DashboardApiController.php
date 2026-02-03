<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectResourceAllocation;
use App\Models\PmoProject;
use App\Models\LeaveApprovalMatrix;
use App\Models\ApplyLeave;
use App\Models\HrEmployee;
use App\Models\HrHolidayList;
use App\Models\Announcements;
use App\Models\TimeSheets;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveBalanceHistory;
use Carbon\Carbon;

class DashboardApiController extends Controller
{
    //

    public function fetchTeamApplieLeavesDetails(Request $request)
    {
        try {
            $emp_project_working = PmoProject::where('project_manager_id', $request->emp_id)->pluck('id');
            $project_working_emp = ProjectResourceAllocation::where('emp_id', '!=', $request->emp_id)->whereIn('project_id', $emp_project_working)->pluck('emp_id');
            $current_month_team_applied_leave = ApplyLeave::with(['employeeDetails'=> function ($query) {
                $query->select('id','firstname', 'lastname')->get();
            }])->whereIn("emp_id", $project_working_emp)->whereMonth('start_date', Carbon::now()->month)->whereYear('start_date', Carbon::now()->year)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'team_applied_leave' => $current_month_team_applied_leave]);
        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function fetchEmpPendingTimesheet(Request $request)
    {
        try {
            // $emp_timesheet_pending = PmoProject::withCount('emp_timesheet_status')->where('project_manager_id', $request->manager_id)->where('active_flag', 1)->get();


            $emp_timesheet_pending = PmoProject::
            withCount(['emp_timesheet_status_details' => function ($query) {
                $query->select(DB::raw('COUNT(DISTINCT emp_id)'))
                    ->where('timesheet_status', null)
                    ->where('submit_for_approval', 1);
            }])
            ->where('project_manager_id', $request->manager_id)->where('active_flag', 1)->get();
            // $emp_timesheet_pending = TimeSheets::join('pmo_project', 'ess_emp_timesheet.project_id', '=', 'pmo_project.id')->where('pmo_project.project_manager_id', $request->manager_id)->where('ess_emp_timesheet.timesheet_status',null)->distinct('ess_emp_timesheet.emp_id','ess_emp_timesheet.project_id')->select('pmo_project.*')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_timesheet_pending' => $emp_timesheet_pending]);

        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function fetchEmpPendingAppliedLeave(Request $request)
    {
        try {
            // $emp_pending_leave_pending=LeaveApprovalMatrix::with('fetchapplication.employeeDetails')->where('APPROVE_ID',$request->manager_id)->where('APPROVE_STATUS','Pending')->where('UNIQUE_TIMELINE_ID',NULL)->get();
            $leavesMatrixdetailsIDs = LeaveApprovalMatrix::orderBy('LEAVE_ID', 'ASC')->where('APPROVE_ID', $request->manager_id)->pluck('LEAVE_ID');

            $emp_pending_leave_pending=ApplyLeave::with(['employeeDetails'=> function ($query) {
            $query->select('id','firstname', 'lastname','profile_pic','empno');}])->whereIn('id', $leavesMatrixdetailsIDs)->where('status','Pending')->get();
         
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_pending_leave_pending' => $emp_pending_leave_pending]);
        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function fetchUpcomingHoliday(Request $request)
    {
        try {
            $current_year = Carbon::now()->format('Y');
            $upcoming_holidays = HrHolidayList::with('fetchHolidaytype')->where('site_id', $request->site_id)
                ->where('org_site', $request->org_id)->whereYear('from_date', $current_year)->orderBy('from_date','desc')->get();
        
            $formatted_current_date = Carbon::now()->format('Y-m-d');
        
            $upcoming_holidays->map(function ($item, $key) use($formatted_current_date){
            if($item->from_date < $formatted_current_date){
                $color = 'secondary';
            }
            else{
                if ($item->day == 'Monday') {
                    $color = 'primary';
                }
                if ($item->day == 'Tuesday') {
                    $color = 'warning';
                }
                if ($item->day == 'Wednesday') {
                    $color = 'success';
                }
                if ($item->day == 'Thursday') {
                    $color = 'info';
                }
                if ($item->day == 'Friday') {
                    $color = 'warning';
                }
                if ($item->day == 'Saturday') {
                    $color = 'success';
                }
                if ($item->day == 'Sunday') {
                    $color = 'primary';
                }
            }
                $item['color'] = $color;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'upcoming_holidays' => $upcoming_holidays]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);

        }
    }


    public function fetchCurrentDayAnnouncememt( Request $request)
    {
        try {
            $todayDate = Carbon::now()->format('Y-m-d');
            $announcement_details = Announcements::where('status',1)->where('org_id',$request->org_id)->where('site_id',$request->site_id)->orderBy('created_at','desc')->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'announcement_details' => $announcement_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchEmpCurrentMonthBirthday(Request $request)
    {
       
        try {   

            $currentMonth = Carbon::now()->month;
            $nextMonth = ($currentMonth % 12) + 1;
           $current_month_birthday= HrEmployee::where('site_id', $request->site_id)->where('org_id', $request->org_id)->where(function ($query) use ($currentMonth, $nextMonth) {
            $query->whereMonth('dob', '=', $currentMonth)
                  ->orWhereMonth('dob', '=', $nextMonth);
        })->orderByRaw('MONTH(dob), DAY(dob)')
        ->get();
           return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'current_month_birthday' => $current_month_birthday]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchEmpLeaveDetails(){
        try{
            $logged_in_employee = Auth::user();
            $fin_cal_year="";
  
                  if($logged_in_employee->hr_employee->userOrg->leave_calculation_year=='Calender Year'){
                  $fin_cal_year= Carbon::now()->year;
                  }else{
                  $fin_cal_year= Carbon::now()->year . '-' . Carbon::now()->addYears(1)->year;
                  }
            $emp_leave_balance=LeaveBalanceHistory::join('hr_leave_master','leave_type_id','hr_leave_master.id')->where('leave_balance_history.emp_id',$logged_in_employee->hr_employee->id)->where('org_working_years',$fin_cal_year)->select('leave_balance_history.leave_type_id','leave_balance_history.leave_taken','leave_balance_history.leave_total','hr_leave_master.leave_name')->get();


            $emp_leave_balance= $emp_leave_balance->map(function($item,$key) use ($logged_in_employee){
                $applied_leave_count=ApplyLeave::where('emp_id',$logged_in_employee->hr_employee->id)->where('leave_type',$item->leave_type_id)->count('id');
                $item['employee_applied_leave_count'] = $applied_leave_count;
                $item['color'] =  '#' . str_pad(dechex(random_int(0x000000, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);;
                 return $item;
            });

            
            return response()->json(['status' => 'S', 'emp_leave_balance' => $emp_leave_balance]);
        }catch(Exception $e){
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
}

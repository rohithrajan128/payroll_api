<?php

namespace App\Console\Commands;

use App\Models\ApplyLeave;
use App\Models\EmployeeDailyLeaveBalance;
use App\Models\FinancialYear;
use App\Models\HrHolidayList;
use App\Models\LeaveBalanceHistory;
use App\Models\LeaveMaster;
use App\Models\LeaveTransactions;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class EmployeeAppliedLeaveCalculation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employee:appliedleavecalculation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {

            $current_date = Carbon::now()->format('Y-m-d');
            // Carbon::now()->format('Y-m-d')
            //where('apply_leave.start_date', $current_date)
            $loss_of_pay = LeaveMaster::where('leave_name', 'Loss of Pay')->select('id')->first();
            $applied_leave_details = ApplyLeave::with(['leavemasterdetails' => function ($query) {
                $query->select('id', 'leave_name', 'org_id', 'is_holidays_counted', 'leave_calculation_year');
            }])->join('hr_employee', 'apply_leave.emp_id', '=', 'hr_employee.id')->select('apply_leave.*', 'hr_employee.working_days')->where('apply_leave.status', 'Approved')->where('apply_leave.leave_deduct_status', 0)->where('start_date', '<=', $current_date)->get();
            if ($applied_leave_details->count() > 0) {
                foreach ($applied_leave_details as $leave_details) {
                    $leave_applied_total = 0;
                    $employee_leave_balance = "";
                    $half_day_leave_count = 0;
                    $emp_total_leave_days_deduct = 0;
                    $is_holiday_deduct = 2;
                    $check_holiday_counted_leave_applied = 0;
                    $employee_leave_deducted = 0;
                    $remainder_leave_balance = 0;
                    $org_fin_cal_years = "";
                    if ($leave_details->leavemasterdetails->leave_calculation_year == 'Financial Year') {
                        $org_fin_cal_years = FinancialYear::where('current_fiscal', 1)->value('financial_year');
                    } else {
                        $org_fin_cal_years = Carbon::now()->year;

                    }
                    $employee_leave_balance = LeaveBalanceHistory::with(['leavemasterdetails' => function ($query) {
                        $query->select('id', 'leave_name', 'auto_detect_excess_leave', 'leave_in_advance');
                    }])->where('emp_id', $leave_details->emp_id)->where('leave_type_id', $leave_details->leave_type)->where('months', Carbon::now()->format('M'))->first();

                    if (($leave_details->start_date_day_type == 'Full Day' && $leave_details->end_date_day_type == 'First Half') || ($leave_details->start_date_day_type == 'Second Half' && $leave_details->end_date_day_type == 'Full Day') || ($leave_details->start_date_day_type == 'First Half')) {
                        $half_day_leave_count = -0.5;
                    };
                    $startDate = Carbon::parse($leave_details->start_date);
                    $endDate = Carbon::parse($leave_details->end_date);
                    $json_emp_working_days = json_decode($leave_details->working_days);
                    $get_holiday_date = HrHolidayList::whereBetween('from_date', [$startDate, $endDate])->get(['from_date']);
                    $holiday_working = [];
                    $holiday_working = $json_emp_working_days;
                    if ($get_holiday_date->count() > 0) {

                        foreach ($get_holiday_date as $holiday_date) {
                            $days_holiday = Carbon::parse($holiday_date->from_date)->format('l');
                            if (in_array($days_holiday, $json_emp_working_days)) {
                                $holiday_working = array_diff($json_emp_working_days, array($days_holiday));

                            }
                        }
                    }
                    // $half_day_leave_count
                    $emp_days_deduct = $startDate->diffInDaysFiltered(
                        function (Carbon $date) use ($json_emp_working_days, $endDate) {

                            return in_array($date->format('l'), $json_emp_working_days);

                        }, $endDate);

                    $end_date_count = 0;
                    if (in_array($endDate->format('l'), $json_emp_working_days) && $half_day_leave_count == -0.5) {
                        $end_date_count = 0.5;

                    } else if (in_array($endDate->format('l'), $json_emp_working_days) && $half_day_leave_count != -0.5) {
                        $end_date_count = 1;
                    } else {
                        $end_date_count = 0;
                    }

                    $emp_days_deduct = $emp_days_deduct + $end_date_count;

                    if ($leave_details->leavemasterdetails->is_holidays_counted == 0 || $leave_details->leavemasterdetails->is_holidays_counted == null) {
                        $emp_total_leave_days_deduct = $emp_days_deduct;

                    } else {
                        $previous_date = date("Y-m-d", strtotime('-1 day', strtotime($leave_details->start_date)));
                        $next_date = date("Y-m-d", strtotime('+2 day', strtotime($leave_details->start_date)));

                        $previous_holiday_exist = HrHolidayList::where('from_date', $previous_date)->first();
                        $next_holiday_exist = HrHolidayList::where('from_date', $next_date)->first();
                        $start_date_check_weekend = date('Y-m-d', strtotime("+1 days", strtotime($leave_details->start_date)));
                        $end_date_check_weekend = date('Y-m-d', strtotime("-1 days", strtotime($leave_details->end_date)));

                        $employee_working_days = json_decode($leave_details->employeeDetails->working_days);
                        // $subtracted_day =Carbon::parse($subtract_dates_holiday_counted)->format('l');
                        // Log::info($leave_details->end_date);
                        $start_date_format_weekend = Carbon::parse($start_date_check_weekend)->format('l');
                        $end_date_format_weekend = Carbon::parse($end_date_check_weekend)->format('l');

                        if (!in_array($start_date_format_weekend, $employee_working_days) && !in_array($end_date_check_weekend, $employee_working_days)) {

                            // $get_dates_hoilday_counted_leaves_check = date('Y-m-d', strtotime("-3 days", strtotime($leave_details->start_date)));
                            // $employee_applied_leave = ApplyLeave::where('start_date', $get_dates_hoilday_counted_leaves_check)->exists();
                            // if ($employee_applied_leave) {
                            $check_holiday_counted_leave_applied = 1;
                            // } else {
                            //     $check_holiday_counted_leave_applied = 0;
                            // }

                        } else {
                            $check_holiday_counted_leave_applied = 0;
                        }
                        if ($previous_holiday_exist && $next_holiday_exist || $check_holiday_counted_leave_applied == 1) {
                            $emp_total_leave_days_deduct = $emp_days_deduct + $is_holiday_deduct;
                        } else {
                            $emp_total_leave_days_deduct = $emp_days_deduct;
                        }
                    }

                    if ($emp_total_leave_days_deduct <= $employee_leave_balance->leave_total && $employee_leave_balance->leave_total >= 0.5) {
                        DB::beginTransaction();
                        $emp_leave_balance_leave_total = 0;
                        // $rounded_value = $employee_leave_balance->leave_total * 2 / 2;

                        $employee_leave_deducted = round($employee_leave_balance->leave_total) - $emp_total_leave_days_deduct;
                        $emp_leave_balance_leave_total = $employee_leave_balance->leave_total - $emp_total_leave_days_deduct;
                        $leave_transaction = LeaveTransactions::create([
                            'emp_id' => $employee_leave_balance->emp_id,
                            'leave_application_id' => $leave_details->id,
                            'leave_deduction_date' => $current_date,
                            'no_of_leaves' => $emp_total_leave_days_deduct,
                            'reduction_leave_type_id' => $employee_leave_balance->leavemasterdetails->id,
                            'org_workig_years' => $org_fin_cal_years,
                            // 'calender_year' => $org_fin_cal_years,
                        ]);

                        $emp_total_leave_days_deduct = $emp_total_leave_days_deduct + $employee_leave_balance->leave_taken;
                        LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->where('months', Carbon::now()->format('M'))->update([
                            'leave_total' => $emp_leave_balance_leave_total,
                            'leave_taken' => $emp_total_leave_days_deduct,
                        ]);
                        EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                            'leave_total' => $emp_leave_balance_leave_total,
                            'leave_taken' => $emp_total_leave_days_deduct,
                        ]);
                        $apply_leave_update_status = ApplyLeave::where('id', $leave_details->id)->update([
                            'leave_deduct_status' => 1,
                        ]);
                        DB::commit();
                    } else if (($employee_leave_balance->leavemasterdetails->auto_detect_excess_leave == null || $employee_leave_balance->leavemasterdetails->auto_detect_excess_leave == $loss_of_pay->id) && $employee_leave_balance->leave_total >= 0.5) {
                        $employee_floored_leave_value = floor($employee_leave_balance->leave_total * 2) / 2;
                        $required_leave_balance = $emp_total_leave_days_deduct - $employee_floored_leave_value;
                        $emp_total_leave_days_deduct = $employee_floored_leave_value + $employee_leave_balance->leave_taken;

                        DB::beginTransaction();
                        LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->where('months', Carbon::now()->format('M'))->update([
                            'leave_total' => $employee_leave_balance->leave_total - $employee_floored_leave_value,
                            'leave_taken' => $emp_total_leave_days_deduct,
                        ]);

                        EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                            'leave_total' => $employee_floored_leave_value,
                            'leave_taken' => $emp_total_leave_days_deduct,
                        ]);
                        if ($employee_leave_balance->leave_total > 0.5) {
                            // $rounded_value = $employee_leave_balance->leave_total * 2 / 2;

                            $leave_transaction = LeaveTransactions::create([
                                'emp_id' => $employee_leave_balance->emp_id,
                                'leave_application_id' => $leave_details->id,
                                'leave_deduction_date' => $current_date,
                                'no_of_leaves' => $employee_floored_leave_value,
                                'reduction_leave_type_id' => $employee_leave_balance->leavemasterdetails->id,
                                'org_workig_years' => $org_fin_cal_years,
                                // 'calender_year' => $org_fin_cal_years,
                            ]);
                        }

                        $leave_transaction = LeaveTransactions::create([
                            'emp_id' => $employee_leave_balance->emp_id,
                            'leave_application_id' => $leave_details->id,
                            'leave_deduction_date' => $current_date,
                            'no_of_leaves' => $required_leave_balance,
                            'reduction_leave_type_id' => $loss_of_pay->id,
                            'org_workig_years' => $org_fin_cal_years,
                            // 'calender_year' => $org_fin_cal_years,
                            'updated_flag' => 'Loss of Pay',
                        ]);
                        EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                            'lop_days_count' => $required_leave_balance,
                            'lop_status' => 'Loss of Pay',
                        ]);
                        $apply_leave_update_status = ApplyLeave::where('id', $leave_details->id)->update(['leave_deduct_status' => 1]);
                        DB::commit();

                        //To check which scenario for below else

                        // else {
                        //     DB::beginTransaction();
                        //     // if ($employee_leave_balance->leave_taken != null) {
                        //     //     $emp_total_leave_days_deduct = $emp_total_leave_days_deduct + $employee_leave_balance->leave_taken;

                        //     // }
                        //     LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->where('months', Carbon::now()->format('M'))->update([
                        //         'leave_total' => 0,
                        //         'leave_taken' => $emp_total_leave_days_deduct,
                        //     ]);
                        //     $leave_transaction = LeaveTransactions::create([
                        //         'emp_id' => $employee_leave_balance->emp_id,
                        //         'leave_application_id' => $leave_details->id,
                        //         'leave_deduction_date' => $current_date,
                        //         'no_of_leaves' => $emp_total_leave_days_deduct,
                        //         'reduction_leave_type_id' => $employee_leave_balance->leavemasterdetails->id,
                        //         'org_workig_years' => $org_fin_cal_years,
                        //         // 'calender_year' => $org_fin_cal_years,

                        //     ]);
                        //     $apply_leave_update_status = ApplyLeave::where('id', $leave_details->id)->update(['leave_deduct_status' => 1]);
                        //     DB::commit();

                        // }
                    } else if ($employee_leave_balance->leavemasterdetails->auto_detect_excess_leave) {

                        $employee_auto_detect_leave = LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leavemasterdetails->auto_detect_excess_leave)->select('id', 'emp_id', 'leave_total', 'leave_taken')->where('months', Carbon::now()->format('M'))->first();
                        $employee_leave_floored_value = floor($employee_leave_balance->leave_total * 2) / 2;
                        $required_balance_leave = $emp_total_leave_days_deduct - $employee_leave_floored_value;
                        if ($employee_auto_detect_leave->leave_total >= $required_balance_leave && $employee_auto_detect_leave->leave_total >= 0.5) {

                            $store_deducted_leave = $employee_auto_detect_leave->leave_total - $required_balance_leave;
                            DB::beginTransaction();
                            if ($employee_leave_floored_value >= 0.5) {
                                $leave_transaction = LeaveTransactions::create([
                                    'emp_id' => $employee_auto_detect_leave->emp_id,
                                    'leave_application_id' => $leave_details->id,
                                    'leave_deduction_date' => $current_date,
                                    'no_of_leaves' => $employee_leave_floored_value,
                                    'reduction_leave_type_id' => $employee_leave_balance->leave_type_id,
                                    'org_workig_years' => $org_fin_cal_years,
                                    // 'calender_year' => $org_fin_cal_years,
                                ]);
                            }
                            $leave_transaction_auto_detect_leave = LeaveTransactions::create([
                                'emp_id' => $employee_auto_detect_leave->emp_id,
                                'leave_application_id' => $leave_details->id,
                                'leave_deduction_date' => $current_date,
                                'no_of_leaves' => $required_balance_leave,
                                'reduction_leave_type_id' => $employee_leave_balance->leavemasterdetails->auto_detect_excess_leave,
                                'org_workig_years' => $org_fin_cal_years,
                                // 'calender_year' => $org_fin_cal_years,
                            ]);
                            if ($employee_leave_floored_value >= 0.5) {

                                LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->where('months', Carbon::now()->format('M'))->update([
                                    'leave_total' => $employee_leave_balance->leave_total - $employee_leave_floored_value,
                                    'leave_taken' => $employee_leave_balance->leave_taken + $employee_leave_floored_value,
                                ]);
                                EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                                    'leave_total' => $employee_leave_floored_value,
                                    'leave_taken' => $emp_total_leave_days_deduct,
                                ]);
                            }
                            LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leavemasterdetails->auto_detect_excess_leave)->where('months', Carbon::now()->format('M'))->update([
                                'leave_total' => $store_deducted_leave,
                                'leave_taken' => $employee_auto_detect_leave->leave_taken + $required_balance_leave,
                            ]);
                            EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leavemasterdetails->auto_detect_excess_leave)->whereDate('created_at', $leave_details->start_date)->update([
                                'leave_total' => $store_deducted_leave,
                                'leave_taken' => $required_balance_leave,
                            ]);
                            $apply_leave_update_status = ApplyLeave::where('id', $leave_details->id)->update(['leave_deduct_status' => 1]);
                            DB::commit();
                        } else if ($employee_auto_detect_leave->leave_total < $required_balance_leave && $employee_auto_detect_leave->leave_total >= 0.5) {

                            $flored_value_auto_detect_leave = floor($employee_auto_detect_leave->leave_total * 2) / 2;

                            // $loss_of_pay_leave = $required_balance_leave - $flored_value_auto_detect_leave;
                            DB::beginTransaction();
                            $employee_leave_balance_flored_value = 0;
                            $loss_of_pay_leave = 0;
                            $employee_leave_balance_flored_value = floor($employee_leave_balance->leave_total * 2) / 2;
                            if ($employee_leave_balance_flored_value >= 0.5) {
                                $employee_leave_balance_total = $employee_leave_balance->leave_taken + $employee_leave_balance_flored_value;
                                $leave_transaction = LeaveTransactions::create([
                                    'emp_id' => $employee_leave_balance->emp_id,
                                    'leave_application_id' => $leave_details->id,
                                    'leave_deduction_date' => $current_date,
                                    'no_of_leaves' => $employee_leave_balance_flored_value,
                                    'reduction_leave_type_id' => $employee_leave_balance->leave_type_id,
                                    'org_workig_years' => $org_fin_cal_years,
                                    // 'calender_year' => $org_fin_cal_years,
                                ]);
                                LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->where('months', Carbon::now()->format('M'))->update([
                                    'leave_total' => $employee_leave_balance->leave_total - $employee_leave_balance_flored_value,
                                    'leave_taken' => $employee_leave_balance_total,

                                ]);
                                EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                                    'leave_total' => $employee_leave_balance->leave_total - $employee_leave_balance_flored_value,
                                    'leave_taken' => $employee_leave_balance_total,
                                ]);
                            }
                            // if ($employee_leave_balance_flored_value == 0) {
                            //     Log::info("4th if");

                            // } else {
                            //     Log::info("4th else");

                            //     Log::info( $required_balance_leave);
                            //     $loss_of_pay_leave = $required_balance_leave - $employee_leave_balance_flored_value;
                            // }
                            $loss_of_pay_leave = $required_balance_leave - $flored_value_auto_detect_leave;
                            EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                                'lop_days_count' => $loss_of_pay_leave,
                                'lop_status' => 'Loss of Pay',
                            ]);
                            $employee_auto_detect_leave_balance = $employee_auto_detect_leave->leave_taken + $flored_value_auto_detect_leave;
                            LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leavemasterdetails->auto_detect_excess_leave)->where('months', Carbon::now()->format('M'))->update([
                                'leave_total' => $employee_auto_detect_leave->leave_total - $flored_value_auto_detect_leave,
                                'leave_taken' => $employee_auto_detect_leave_balance,

                            ]);
                            EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leavemasterdetails->auto_detect_excess_leave)->whereDate('created_at', $leave_details->start_date)->update([
                                'leave_total' => $employee_auto_detect_leave->leave_total - $flored_value_auto_detect_leave,
                                'leave_taken' => $employee_auto_detect_leave_balance,
                            ]);
                            $leave_transaction = LeaveTransactions::create([
                                'emp_id' => $employee_auto_detect_leave->emp_id,
                                'leave_application_id' => $leave_details->id,
                                'leave_deduction_date' => $current_date,
                                'no_of_leaves' => $flored_value_auto_detect_leave,
                                'reduction_leave_type_id' => $employee_leave_balance->leavemasterdetails->auto_detect_excess_leave,
                                'org_workig_years' => $org_fin_cal_years,
                                // 'calender_year' => $org_fin_cal_years,
                            ]);
                            $leave_transaction = LeaveTransactions::create([
                                'emp_id' => $employee_auto_detect_leave->emp_id,
                                'leave_application_id' => $leave_details->id,
                                'leave_deduction_date' => $current_date,
                                'no_of_leaves' => $loss_of_pay_leave,
                                'reduction_leave_type_id' => $loss_of_pay->id,
                                'org_workig_years' => $org_fin_cal_years,
                                // 'calender_year' => $org_fin_cal_years,
                                'updated_flag' => 'Loss of Pay',

                            ]);
                            $apply_leave_update_status = ApplyLeave::where('id', $leave_details->id)->update(['leave_deduct_status' => 1]);
                            DB::commit();
                        } else if ($employee_auto_detect_leave->leave_total < 0.5 && $employee_leave_balance->leave_total > 0.5) {
                            DB::beginTransaction();
                            $employee_flored_leave_total = floor($employee_leave_balance->leave_total * 2) / 2;
                            // $rounded_value = $employee_leave_balance->leave_total * 2 / 2;
                            $employee_leave_deducted = $emp_total_leave_days_deduct - $employee_flored_leave_total;

                            $leave_transaction = LeaveTransactions::create([
                                'emp_id' => $employee_leave_balance->emp_id,
                                'leave_application_id' => $leave_details->id,
                                'leave_deduction_date' => $current_date,
                                'no_of_leaves' => $employee_flored_leave_total,
                                'reduction_leave_type_id' => $employee_leave_balance->leave_type_id,
                                'org_workig_years' => $org_fin_cal_years,
                                // 'calender_year' => $org_fin_cal_years,
                            ]);
                            // $rounded_value = $employee_leave_balance->leave_total * 2 / 2;

                            $emp_total_leave_days_deduct = $employee_flored_leave_total + $employee_leave_balance->leave_taken;
                            $updated_employee_leave = $employee_leave_balance->leave_total - $employee_flored_leave_total;
                            LeaveBalanceHistory::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->where('months', Carbon::now()->format('M'))->update([
                                'leave_total' => $updated_employee_leave,
                                'leave_taken' => $emp_total_leave_days_deduct,
                            ]);
                            EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                                'leave_total' => $updated_employee_leave,
                                'leave_taken' => $emp_total_leave_days_deduct,
                            ]);
                            $leave_transaction = LeaveTransactions::create([
                                'emp_id' => $employee_auto_detect_leave->emp_id,
                                'leave_application_id' => $leave_details->id,
                                'leave_deduction_date' => $current_date,
                                'no_of_leaves' => $employee_leave_deducted,
                                'reduction_leave_type_id' => $loss_of_pay->id,
                                'org_workig_years' => $org_fin_cal_years,
                                // 'calender_year' => $org_fin_cal_years,
                                'updated_flag' => 'Loss of Pay',

                            ]);
                            EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                                'lop_days_count' => $employee_leave_deducted,
                                'lop_status' => 'Loss of Pay',
                            ]);
                            $apply_leave_update_status = ApplyLeave::where('id', $leave_details->id)->update(['leave_deduct_status' => 1]);
                            DB::commit();

                        } else {
                            $leave_transaction = LeaveTransactions::create([
                                'emp_id' => $leave_details->emp_id,
                                'leave_application_id' => $leave_details->id,
                                'leave_deduction_date' => $current_date,
                                'no_of_leaves' => $emp_total_leave_days_deduct,
                                'reduction_leave_type_id' => $loss_of_pay->id,
                                'org_workig_years' => $org_fin_cal_years,
                                // 'calender_year' => $org_fin_cal_years,
                                'updated_flag' => 'Loss of Pay',

                            ]);
                            EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                                'lop_days_count' => $emp_total_leave_days_deduct,
                                'lop_status' => 'Loss of Pay',
                            ]);
                            $apply_leave_update_status = ApplyLeave::where('id', $leave_details->id)->update(['leave_deduct_status' => 1]);
                        }
                    } else {

                        $leave_transaction = LeaveTransactions::create([
                            'emp_id' => $leave_details->emp_id,
                            'leave_application_id' => $leave_details->id,
                            'leave_deduction_date' => $current_date,
                            'no_of_leaves' => $emp_total_leave_days_deduct,
                            'reduction_leave_type_id' => $loss_of_pay->id,
                            'org_workig_years' => $org_fin_cal_years,
                            // 'calender_year' => $org_fin_cal_years,
                            'updated_flag' => 'Loss of Pay',

                        ]);
                        EmployeeDailyLeaveBalance::where('emp_id', $employee_leave_balance->emp_id)->where('leave_type_id', $employee_leave_balance->leave_type_id)->whereDate('created_at', $leave_details->start_date)->update([
                            'lop_days_count' => $emp_total_leave_days_deduct,
                            'lop_status' => 'Loss of Pay',
                        ]);
                        $apply_leave_update_status = ApplyLeave::where('id', $leave_details->id)->update(['leave_deduct_status' => 1]);
                    }
                }
            }
        } catch (Exception $e) {
            DB::rollback();
        }
    }
}

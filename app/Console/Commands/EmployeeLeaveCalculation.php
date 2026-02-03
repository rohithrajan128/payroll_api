<?php

namespace App\Console\Commands;

use App\Models\EmpDesignation;
use App\Models\EmployeeDailyLeaveBalance;
use App\Models\FinancialYear;
use App\Models\HrEmployee;
use App\Models\LeaveBalanceHistory;
use App\Models\LeaveCalculation;
use App\Models\LeaveMaster;
use App\Models\LookUp;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Console\Command;

class EmployeeLeaveCalculation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employee:leaveCalculation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Caluculate Leaves for all the employees';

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

            $leave_master_details = LeaveMaster::where('hr_leave_master.status', 1)->join('hr_leave_calc_setup', 'hr_leave_master.id', '=', 'hr_leave_calc_setup.leave_id')->select('hr_leave_master.*', 'hr_leave_calc_setup.current_calculation_type_id', 'hr_leave_calc_setup.effective_date', 'hr_leave_calc_setup.effective_end_date', 'hr_leave_calc_setup.effective_year', 'hr_leave_calc_setup.next_calculation_type_id')->get();

            $total_quarter_year = 4;
            $total_leave_monthly = 0;
            $all_employee_leave_earned = collect();
            // $current_date = Carbon::now();
            $formatted_current_date = Carbon::now()->format('Y-m-d');
            $current_year_days = Carbon::now()->isLeapYear() ? 366 : 365;
            //Get currentQuarter Date
            $quarter_start_date = Carbon::now()->firstOfQuarter()->format('Y-m-d');
            $start_day_year = Carbon::now()->startOfYear()->format('Y-m-d');

            //start date of the month
            $start_day_month = Carbon::now()->firstOfMonth()->format('Y-m-d');

            //Accessing All Employee id
            $allEmployees = HrEmployee::where('status', 1)->get();
            $month_format = "";

            if ($formatted_current_date == $start_day_month) {
                $month_format = Carbon::now()->subMonth()->format('M');
            } else {
                $month_format = Carbon::now()->format('M');

            }

            foreach ($allEmployees as $employee_id) {
                foreach ($leave_master_details as $leave_details) {
                    $marital_status_lookup_value = "";
                    $designation_json_data = [];
                    $json_site_id = [];
                    $json_emp_type = [];
                    $json_emp_id = [];
                    $emp_designation_array = [];
                    $effective_leave_emp_count = "";
                    $employee_rules_check = false;
                    $present_calender_year = null;
                    $previous_leave_balance = 0;
                    //fetching financial year
                    $present_financial_year = FinancialYear::where('current_fiscal', 1)->value('financial_year');
                    //Fetch employee if exist

                    $employee_exist = LeaveBalanceHistory::where('emp_id', $employee_id->id)->where('leave_type_id', $leave_details->id)->where('months', $month_format)->first();
                    $calculation_type = LookUp::where('id', $leave_details->current_calculation_type_id)->value('shortname');
                    $emp_designation_array = EmpDesignation::where('id', $employee_id->designation_id)->value('designation');
                    $marital_status_lookup_value = Lookup::where('id', $leave_details->applicable_marital_status)->value('shortname');
                    //Converting Josn data to an normal array
                    $designation_json_data = json_decode($leave_details->designation);
                    $json_site_id = json_decode($leave_details->site_id);
                    $json_emp_type = json_decode($leave_details->emp_type);
                    $json_emp_id = json_decode($leave_details->emp_id);
                    $role_json_data = json_decode($leave_details->role);
                    $employee_role_json_data = json_decode($employee_id->emprole_name);
                    // Log::info($leave_details->effective_date);
                    // && (($formatted_current_date >= $leave_details->effective_date) && ($leave_details->effective_end_date != null && $leave_details->effective_end_date >= $formatted_current_date || $leave_details->effective_end_date == null))

                    //condition to check if Employe eligible to credit leave
                    if (($leave_details->applicable_marital_status == $employee_id->maritalstatus_id || $marital_status_lookup_value == 'All' || $leave_details->applicable_marital_status == null) && ($leave_details->applicable_gender == $employee_id->gender || $leave_details->applicable_gender == 'All' || $leave_details->applicable_gender == null)
                        && (sizeof($designation_json_data) > 0 && in_array($emp_designation_array, $designation_json_data) || sizeof($designation_json_data) == 0) && (sizeof($json_site_id) > 0 && in_array($employee_id->site_id, $json_site_id) && (sizeof($json_emp_type) > 0 && in_array($employee_id->employee_type, $json_emp_type) || sizeof($json_emp_type) == 0)) && ((sizeof($json_emp_id) > 0 && in_array($employee_id->id, $json_emp_id) || sizeof($json_emp_id) == 0) && (sizeof($role_json_data) > 0 && array_intersect($employee_role_json_data, $role_json_data) || sizeof($role_json_data) == 0) && Carbon::now()->format('Y-m-d') >= $leave_details->effective_date)
                    ) {
                        $employee_rules_check = true;
                    } else {
                        $employee_rules_check = false;
                    }

                    //Check if it is financial year or calender  year
                    $org_financial_calender_year = "";
                    // $present_calender_year = null;
                    if ($leave_details->leave_calculation_year == 'Financial Year') {
                        $org_financial_calender_year = $present_financial_year;
                    } else {
                        $org_financial_calender_year = Carbon::now()->year;
                    }

                    if ($leave_details->date_confirmation == 'Date of Joining' && $employee_rules_check == true) {
                        $effective_leave_emp_count = $employee_id->Joining_date;
                    } else if ($leave_details->effective_year == 'Date of Confirmation' && $employee_rules_check == true) {
                        $effective_leave_emp_count = $employee_id->date_of_confirmation;

                    }
                    if ($leave_details->min_service_year > 0) {
                        $intervals = $leave_details->min_service_year . ' ' . $leave_details->effective_year;
                        $leave_enable_date = Carbon::parse($effective_leave_emp_count)->add($intervals);

                    } else {
                        $leave_enable_date = Carbon::parse($effective_leave_emp_count)->format('Y-m-d');
                    }
                    $leave_calculation = LeaveCalculation::where('leave_id', $leave_details->id)->first();
                    if ($employee_exist) {

                        $previous_leave_balance = LeaveBalanceHistory::where('emp_id', $employee_exist->emp_id)->where('leave_type_id', $leave_details->id)->where('months', $month_format)->value('leave_total');
                    }
                    //Start of Daily credited Leave

                    if ($leave_calculation->current_type_value == 'Daily' && Carbon::now()->format('Y-m-d') >= $leave_enable_date && $employee_rules_check == true) {
                        $total_leave_daily_creadited_per_day = 0;
                        $total_leave_daily_credited = 0;

                        if ($leave_calculation->current_type_value == $leave_calculation->next_type_value && !$employee_exist) {
                            $total_leave_daily = $leave_details->no_of_leaves_allowed;
                            $total_leave_daily_credited = $total_leave_daily / $current_year_days;
                            $total_leave_daily_creadited_per_day = $total_leave_daily_credited;
                        } else {
                            if ($employee_exist) {
                                $total_leave_daily = $leave_details->no_of_leaves_allowed;
                                $total_leave_daily_creadited_per_day = $total_leave_daily / $current_year_days;
                                if ($leave_calculation->current_type_value == $leave_calculation->next_type_value) {
                                    {
                                        $total_leave_daily_credited = $total_leave_daily_creadited_per_day + $previous_leave_balance;
                                    }
                                } else if ($leave_calculation->current_type_value != $leave_calculation->next_type_value && $formatted_current_date < $leave_calculation->effective_date) {
                                    // $total_leave_daily_creadited_per_day = $total_leave_daily / $current_year_days;
                                    $total_leave_daily_credited = $total_leave_daily_creadited_per_day + $previous_leave_balance;
                                } else if ($leave_calculation->current_type_value != $leave_calculation->next_type_value && $formatted_current_date = $leave_calculation->effective_date) {
                                    $update_leave_calculation = LeaveCalculation::where('id', $leave_calculation->id)->update(['current_calculation_type_id' => $leave_calculation->next_calculation_type_id,
                                    ]);
                                }
                            }
                        }
                        if ($total_leave_daily_credited == 0 && $employee_exist) {
                            $total_leave_daily_credited = $previous_leave_balance;
                            $total_leave_daily_creadited_per_day = $total_leave_daily / $current_year_days;
                        }
                        $all_employee_leave_earned = $all_employee_leave_earned->push((object) ['emp_id' => $employee_id->id, 'org_working_years' => $org_financial_calender_year, 'leave_type_id' => $leave_details->id, 'leave_credit' => $total_leave_daily_creadited_per_day, 'leave_total' => $total_leave_daily_credited, 'is_carry_forward' => $leave_details->is_carry_forward, 'max_accumulation_count' => $leave_details->max_accumulation_count, 'leave_calculcation_year' => $leave_details->leave_calculation_year]);
                        $emp_daiy_leave_status = EmployeeDailyLeaveBalance::Create([
                            'emp_id' => $employee_id->id,
                            'leave_type_id' => $leave_details->id,
                            'org_working_years' => $org_financial_calender_year,
                            'leave_credit' => $total_leave_daily_creadited_per_day,
                            'leave_total' => $total_leave_daily_credited,
                            'months' => Carbon::now()->format('M'),
                            'years' => Carbon::now()->format('Y'),
                        ]);

                    }
                    //End of Daily credited Leave

                    //Start of Quarterly credited Leave
                    if ($leave_calculation->current_type_value == 'Quarterly' && Carbon::now()->format('Y-m-d') >= $leave_enable_date && $employee_rules_check == true) {
                        $quarterly_leave_per_day = 0;
                        $quarterly_leave_earned = 0;
                        $quarterly_leave = $leave_details->no_of_leaves_allowed;
                        if ($leave_calculation->current_type_value == $leave_calculation->next_type_value && !$employee_exist) {
                            $quarterly_leave_earned = $quarterly_leave / $total_quarter_year;
                            $quarterly_leave_per_day = $quarterly_leave_earned;

                        } else {
                            if ($employee_exist) {

                                if ($leave_calculation->current_type_value == $leave_calculation->next_type_value) {
                                    if ($quarter_start_date == $formatted_current_date) {
                                        $quarterly_leave_per_day = $quarterly_leave / $total_quarter_year;
                                        $quarterly_leave_earned = $quarterly_leave_per_day + $previous_leave_balance;
                                    }

                                } else if ($leave_calculation->current_type_value != $leave_calculation->next_type_value && $formatted_current_date < $leave_calculation->effective_date && $quarter_start_date == $formatted_current_date) {
                                    $quarterly_leave_per_day = $quarterly_leave / $total_quarter_year;
                                    $quarterly_leave_earned = $quarterly_leave_per_day + $previous_leave_balance;
                                } else if ($leave_calculation->current_type_value != $leave_calculation->next_type_value && $formatted_current_date == $leave_calculation->effective_date) {
                                    $update_leave_calculation = LeaveCalculation::where('id', $leave_calculation->id)->update(['current_calculation_type_id' => $leave_calculation->next_calculation_type_id,
                                    ]);
                                }

                            }
                        }
                        if ($quarterly_leave_earned == 0 && $employee_exist) {
                            $quarterly_leave_earned = $previous_leave_balance;
                            $quarterly_leave_per_day = $quarterly_leave / $total_quarter_year;
                        }
                        $all_employee_leave_earned = $all_employee_leave_earned->push((object) ['emp_id' => $employee_id->id, 'org_working_years' => $org_financial_calender_year, 'leave_type_id' => $leave_details->id, 'leave_credit' => $quarterly_leave_per_day, 'leave_total' => $quarterly_leave_earned, 'is_carry_forward' => $leave_details->is_carry_forward, 'max_accumulation_count' => $leave_details->max_accumulation_count, 'leave_calculcation_year' => $leave_details->leave_calculation_year]);
                        $emp_daiy_leave_status = EmployeeDailyLeaveBalance::Create([
                            'emp_id' => $employee_id->id,
                            'leave_type_id' => $leave_details->id,
                            'org_working_years' => $org_financial_calender_year,
                            'leave_credit' => $quarterly_leave_per_day,
                            'leave_total' => $quarterly_leave_earned,
                            'months' => Carbon::now()->format('M'),
                            'years' => Carbon::now()->format('Y'),
                        ]);
                    }
                    //End of Quarterly  leave

                    //Start of Month credited Leave
                    if ($leave_calculation->current_type_value == 'Monthly' && Carbon::now()->format('Y-m-d') >= $leave_enable_date && $employee_rules_check == true) {
                        $monthly_leave_per_day = 0;
                        $total_leave_monthly = $leave_details->no_of_leaves_allowed;
                        $monthly_leave_earned = 0;
                        if ($leave_calculation->current_type_value == $leave_calculation->next_type_value && !$employee_exist) {
                            // $total_leave_monthly = $leave_details->no_of_leaves_allowed;
                            $monthly_leave_earned = $total_leave_monthly / 12;
                            $monthly_leave_per_day = $monthly_leave_earned;
                        } else
                        if ($employee_exist) {
                            // $monthly_leave = $total_leave_monthly / $total_quarter_year;
                            $monthly_leave_per_day = $total_leave_monthly / 12;
                            if ($leave_calculation->current_type_value == $leave_calculation->next_type_value && $start_day_month == $formatted_current_date) {
                                $monthly_leave_earned = $monthly_leave_per_day + $previous_leave_balance;

                            } else if ($leave_calculation->current_type_value != $leave_calculation->next_type_value && $employee_exist && $formatted_current_date < $start_day_month) {
                                // $monthly_leave = $total_leave_quarterly / $total_quarter_year;
                                $monthly_leave_earned = $monthly_leave_per_day + $previous_leave_balance;
                            } else if ($leave_calculation->current_type_value != $leave_calculation->next_type_value && $formatted_current_date == $leave_calculation->effective_date) {
                                $update_leave_calculation = LeaveCalculation::where('id', $leave_calculation->id)->update(['current_calculation_type_id' => $leave_calculation->next_calculation_type_id,
                                ]);
                            }
                        }
                        if ($monthly_leave_earned == 0 && $employee_exist) {
                            $monthly_leave_earned = $previous_leave_balance;
                            $monthly_leave_per_day = $total_leave_monthly / 12;
                        }
                        $all_employee_leave_earned = $all_employee_leave_earned->push((object) ['emp_id' => $employee_id->id, 'org_working_years' => $org_financial_calender_year, 'leave_type_id' => $leave_details->id, 'leave_credit' => $monthly_leave_per_day, 'leave_total' => $monthly_leave_earned, 'is_carry_forward' => $leave_details->is_carry_forward, 'max_accumulation_count' => $leave_details->max_accumulation_count, 'leave_calculcation_year' => $leave_details->leave_calculation_year]);
                        $emp_daiy_leave_status = EmployeeDailyLeaveBalance::Create([
                            'emp_id' => $employee_id->id,
                            'leave_type_id' => $leave_details->id,
                            'org_working_years' => $org_financial_calender_year,
                            'leave_credit' => $monthly_leave_per_day,
                            'leave_total' => $monthly_leave_earned,
                            'months' => Carbon::now()->format('M'),
                            'years' => Carbon::now()->format('Y'),
                        ]);

                    }
                    //End of Month Leave

                    //Start of Yearly credited Leave
                    if ($leave_calculation->current_type_value == 'Yearly' && Carbon::now()->format('Y-m-d') >= $leave_enable_date && $employee_rules_check == true) {
                        $total_leave_yearly = $leave_details->no_of_leaves_allowed;
                        $yearly_leave_earned = 0;
                        if ($leave_calculation->current_type_value == $leave_calculation->next_type_value && !$employee_exist) {
                            $yearly_leave_earned = $total_leave_yearly;

                        } else {
                            if ($employee_exist) {
                                if ($leave_calculation->current_type_value == $leave_calculation->next_type_value && $start_day_year == $formatted_current_date) {
                                    // $yearly_leave = $leave_details->no_of_leaves_allowed;
                                    $yearly_leave_earned = $total_leave_yearly;

                                } else if ($leave_calculation->current_type_value != $leave_calculation->next_type_value && $employee_exist && $start_day_year < $formatted_current_date) {
                                    //  $yearly_leave = $leave_details->no_of_leaves_allowed;
                                    $yearly_leave_earned = $total_leave_yearly;
                                } else if ($leave_calculation->current_type_value != $leave_calculation->next_type_value && $formatted_current_date == $leave_calculation->effective_date) {
                                    $update_leave_calculation = LeaveCalculation::where('id', $leave_calculation->id)->update(['current_calculation_type_id' => $leave_calculation->next_calculation_type_id,
                                    ]);
                                }
                            }
                        }
                        if ($yearly_leave_earned == 0 && $employee_exist) {
                            $yearly_leave_earned = $previous_leave_balance;
                            $total_leave_yearly = $total_leave_yearly;
                        }
                        $all_employee_leave_earned = $all_employee_leave_earned->push((object) ['emp_id' => $employee_id->id, 'org_working_years' => $org_financial_calender_year, 'leave_type_id' => $leave_details->id, 'leave_credit' => $total_leave_yearly, 'leave_total' => $yearly_leave_earned, 'is_carry_forward' => $leave_details->is_carry_forward, 'max_accumulation_count' => $leave_details->max_accumulation_count, 'leave_calculcation_year' => $leave_details->leave_calculation_year]);
                        $emp_daiy_leave_status = EmployeeDailyLeaveBalance::Create([
                            'emp_id' => $employee_id->id,
                            'leave_type_id' => $leave_details->id,
                            'org_working_years' => $org_financial_calender_year,
                            'leave_credit' => $total_leave_yearly,
                            'leave_total' => $yearly_leave_earned,
                            'months' => Carbon::now()->format('M'),
                            'years' => Carbon::now()->format('Y'),
                        ]);

                    }
                }
            }

            // create Leave Balance

            foreach ($all_employee_leave_earned as $employee_leave) {
                // $org_present_working_year="";

                // if ($employee_leave->leave_calculcation_year == 'Calender Year') {
                //     $org_present_working_year=Carbon::now()->year;
                // } else {
                //     $org_present_working_year = FinancialYear::where('current_fiscal', 1)->valaue('financial_year');
                // }
                $employee_exist = LeaveBalanceHistory::where('emp_id', $employee_leave->emp_id)->where('leave_type_id', $employee_leave->leave_type_id)->where('months', $month_format)->first();

                if (!$employee_exist) {
                    LeaveBalanceHistory::create([
                        'emp_id' => $employee_leave->emp_id,
                        'org_working_years' => $employee_leave->org_working_years,
                        'leave_type_id' => $employee_leave->leave_type_id,
                        'leave_credit' => $employee_leave->leave_credit,
                        'leave_total' => $employee_leave->leave_total,
                        'months' => Carbon::now()->format('M'),
                        'years' => Carbon::now()->format('Y'),
                    ]);
                } else if ($employee_exist->months == Carbon::now()->format('M')) {
                    LeaveBalanceHistory::where('emp_id', $employee_exist->emp_id)->where('leave_type_id', $employee_leave->leave_type_id)->where('months', Carbon::now()->format('M'))->update([
                        'emp_id' => $employee_leave->emp_id,
                        'org_working_years' => $employee_leave->org_working_years,
                        'leave_type_id' => $employee_leave->leave_type_id,
                        'leave_credit' => $employee_leave->leave_credit,
                        'leave_total' => $employee_leave->leave_total,
                        'months' => Carbon::now()->format('M'),
                        'years' => Carbon::now()->format('Y'),
                    ]);
                } else {
                    // if ($employee_leave->is_carry_forward == 1 && $employee_leave->leave_calculcation_year == 'Calender Year' && $employee_leave->leave_total <= $employee_leave->$max_accumulation_count && Carbon::now()->format('Y-m-d') == $start_day_year) {

                    //     $employee_leave->leave_total = $employee_leave->leave_total;
                    // } else if ($employee_leave->is_carry_forward == 1 && $employee_leave->leave_calculcation_year == 'Financial Year' && $employee_leave->leave_total <= $employee_leave->$max_accumulation_count && $current_fincncial_year->start_date == Carbon::now()->format('Y-m-d')) {
                    //     $employee_leave->leave_total = $employee_leave->leave_total;
                    // } else {
                    //     $employee_leave->leave_total = 0;
                    // }

                    LeaveBalanceHistory::create([
                        'emp_id' => $employee_leave->emp_id,
                        'org_working_years' => $employee_leave->org_working_years,
                        'leave_type_id' => $employee_leave->leave_type_id,
                        'leave_credit' => $employee_leave->leave_credit,
                        'leave_total' => $employee_leave->leave_total,
                        'months' => Carbon::now()->format('M'),
                        'years' => Carbon::now()->format('Y'),
                    ]);

                }
            }
        } catch (Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

}

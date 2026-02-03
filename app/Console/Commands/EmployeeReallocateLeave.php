<?php

namespace App\Console\Commands;

use App\Models\ApplyLeave;
use App\Models\EmployeeDailyLeaveBalance;
use App\Models\LeaveBalanceHistory;
use App\Models\LeaveTransactions;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class EmployeeReallocateLeave extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reallocate:leave';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reallocates leave for Employe when employee cancelled leave after start date';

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

            $formatted_current_date = Carbon::now()->format('Y-m-d');
            $cancelled_leave_emp = ApplyLeave::where('status', 'Cancelled')->where('hr_comments_leave_approval', 1)->where('leave_cancelled_status', 1)->get();
            if ($cancelled_leave_emp->count() > 0) {
                foreach ($cancelled_leave_emp as $cancelled_leave) {
                    $emp_leave_transaction_date = LeaveTransactions::where('leave_application_id', $cancelled_leave->id)->get();
                    foreach ($emp_leave_transaction_date as $leave_deduction_date) {
                        $emp_previous_leave_balance = LeaveBalanceHistory::where('leave_type_id', $leave_deduction_date->reduction_leave_type_id)->where('emp_id', $leave_deduction_date->emp_id)->where('months', Carbon::now()->format('M'))->first();
                        if ($emp_previous_leave_balance) {
                            $emp_leave_type_leave_balance = $emp_previous_leave_balance->leave_taken - $leave_deduction_date->no_of_leaves;
                            $emp_new_leave_balnce = $emp_previous_leave_balance->leave_total + $leave_deduction_date->no_of_leaves;
                            DB::beginTransaction();
                            LeaveBalanceHistory::where('leave_type_id', $leave_deduction_date->reduction_leave_type_id)->where('emp_id', $leave_deduction_date->emp_id)->update([
                                'leave_total' => $emp_new_leave_balnce,
                                'leave_taken' => $emp_leave_type_leave_balance,
                            ]);
                            EmployeeDailyLeaveBalance::where('leave_type_id', $leave_deduction_date->reduction_leave_type_id)->where('emp_id', $leave_deduction_date->emp_id)->update([
                                'leave_total' => $emp_new_leave_balnce,
                                'leave_taken' => $emp_leave_type_leave_balance,
                                'lop_status' => 'Cancelled LOP',
                            ]);

                            $applied_leave_status = ApplyLeave::where('id', $cancelled_leave->id)->update([
                                'leave_cancelled_status' => 0,
                            ]);
                            DB::commit();

                        }
                    }
                }
            }
        } catch (Exception $e) {
            DB::rollback();
        }

    }
}

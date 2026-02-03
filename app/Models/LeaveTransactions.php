<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveTransactions extends Model
{
    use HasFactory;

    public $table = 'ess_leave_transaction';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'emp_id'
        , 'leave_application_id'
        , 'leave_deduction_date'
        , 'no_of_leaves'
        , 'reduction_leave_type_id'
        , 'updated_flag'
        , 'ess_leave_transaction'
        , 'org_workig_years'
        , 'created_at'
        , 'updated_at',
    ];

    public function leave_type()
    {
        return $this->hasOne('App\Models\LeaveMaster', 'id', 'reduction_leave_type_id');
    }
    public function available_leaves()
    {
        return $this->hasOne('App\Models\EmployeeDailyLeaveBalance', 'leave_type_id', 'reduction_leave_type_id');
    }
}

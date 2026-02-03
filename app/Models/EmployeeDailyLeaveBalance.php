<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDailyLeaveBalance extends Model
{
    use HasFactory;
    public $table = 'employee_daily_leave_balance';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'emp_id',
        'leave_type_id',
        'org_working_years',
        'leave_credit',
        'leave_taken',
        'leave_total',
        'lop_days_count',
        'lop_status',
        'months',
        'years',
        'created_by',
        'updated_by'
    ];
}

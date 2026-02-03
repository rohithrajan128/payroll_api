<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplyLeave extends Model  
{
    use HasFactory;
    public $table = 'apply_leave';
    protected $fillable = [
        'id',
        'emp_id',
        'org_id',
        'no_of_leaves',
        'relation_type',
        'document',
        'status',
        'details',
        'cancel_reason',
        'end_date_day_type',
        'start_date_day_type',
        'end_date',
        'start_date',
        'alt_phone_no',
        'leave_type',
        'leave_deduct_status',
        'special_leave',
        'hr_comments_leave_approval',
        'created_by',
        'leave_cancelled_status',
        'updated_by',
    ];

    public function leavemasterdetails()
    {
        return $this->hasOne('App\Models\LeaveMaster', 'id', 'leave_type');
    }
    public function employeeDetails()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'emp_id');
    }
    public function leavestatusdetails()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'status');
    }
    public function empnamefetch()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'emp_id');
    }
    public function fetchmatrixdetails()
    {
        // return $this->hasMany('App\Models\LeaveApprovalMatrix', 'LEAVE_ID', 'id')->where('UNIQUE_TIMELINE_ID','!=',null)->orderBy('id', 'desc');
        return $this->hasMany('App\Models\LeaveApprovalTimeline', 'leave_id', 'id')->orderBy('id', 'desc');
    }
}

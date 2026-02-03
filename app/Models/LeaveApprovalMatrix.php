<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApprovalMatrix extends Model
{
    use HasFactory;
    public $table = 'ess_leave_approval_matrix';
    protected $fillable = [
        'id',
        'LEAVE_ID',
        'APPROVE_ID',
        'APPROVE_STATUS',
        'APPROVE_TYPE',
        'UNIQUE_TIMELINE_ID',
        'APPROVER_COMMENTS',
        'hr_comments_leave_approval',
        'approve_comments_reject_leave',
        'CREATED_BY',
        'UPDATED_BY',
    ];

    // public function fetchapproverdetails()
    // {
    //     return $this->hasOne('App\Models\ProjectResourceAllocation','id','APPROVE_ID');
    // }
    // public function leavestatusdetails()
    // {
    //     return $this->hasOne('App\Models\LookUp','id','status');
    // }
    
    public function fetchhremployee()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'APPROVE_ID');
    }
    public function fetchapprover()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'APPROVE_ID');
    }
    public function fetchapplication()
    {
        return $this->hasOne('App\Models\ApplyLeave', 'id', 'LEAVE_ID');
    }
}

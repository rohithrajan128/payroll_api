<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApprovalTimeline extends Model
{
    use HasFactory;

    
    public $table = 'leave_approval_timeline';

    protected $fillable = [
        'id',
        'leave_id',
        'approve_id',
        'approve_status',
        'approve_type',
        'approver_comments',
        'created_by',
        'updated_by',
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
        return $this->hasOne('App\Models\HrEmployee', 'id', 'approve_id');
    }
    public function fetchapprover()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'approve_id');
    }
    public function fetchapplication()
    {
        return $this->hasOne('App\Models\ApplyLeave', 'id', 'leave_id');
    }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Log;

class TimeSheets extends Model
{
    use HasFactory, Sluggable;
    public $table = 'ess_emp_timesheet';
    protected $fillable = [
        'id',
        'project_id',
        'submitted_date',
        'task_name',
        'activity_name',
        'task_desc',
        'task_status',
        'no_of_hrs',
        'timesheet_status',
        'emp_comment',
        'approver_comment',
        'approver_id',
        'eta_given',
        'eta_taken',
        'emp_id',
        'org_id',
        'active',
        'dependency',
        'dependency_comment',
        'bug_id',
        'parent_id',
        'bug_details',
        'slug',
        'mail_sent',
        'submit_for_approval',
        'comp_off_flag',
        'comp_off_approval',
        'unique_id_compoff',
        'adjust_comoff_leave',
        'day_type',
        'compoff_type',
        'created_by',
        'updated_by',
    ];
    protected $appends = ['employee_name','approval_status','comp_off_status'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['project_id'],
            ],
        ];
    }
    public function getEmployeeNameAttribute()
    {
        $emp_data = HrEmployee::where('id', $this->emp_id)->first();
        if ($emp_data) {
            $full_name = $emp_data->salutation." ".$emp_data->firstname." ".$emp_data->lastname;
            return $full_name;
        } else {
            return '';
        }
    }
    public function getApprovalStatusAttribute()
    {
     
        $time_sheet_status_exist = TimeSheets::where('submitted_date', $this->submitted_date)->where('emp_id', $this->emp_id)->first();
        if ($time_sheet_status_exist) {
            $time_sheet_status = $time_sheet_status_exist->timesheet_status;
            return $time_sheet_status;
        } else {
            return '';
        }
    }
    public function getCompOffStatusAttribute()
    {
       
        $comp_off_status_exist = TimeSheets::where('submitted_date', $this->submitted_date)->where('emp_id', $this->emp_id)->first();
        if ($comp_off_status_exist) {
            $comp_off_status = $comp_off_status_exist->comp_off_approval;
            return $comp_off_status;
        } else {
            return '';
        }
    }
    public function project_details()
    {
        return $this->hasOne('App\Models\PmoProject', 'id', 'project_id');
    }

    public function employee_details()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'emp_id');
    }

    public function approver_details()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'approver_id');
    }

    public function fetchtaskName()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'task_name');
    }

    public function fetchtimesheetStatus()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'timesheet_status');
        //Red  Rejected by manager.
        // Green  Approved by manager.
        // Yellow  Not yet submitted by you.
        // Blue  Not yet seen by manager.
    }

    public function fetchtaskStatus()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'task_status'); //completed, in progress,on hold
    }

}

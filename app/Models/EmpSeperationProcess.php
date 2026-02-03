<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpSeperationProcess extends Model
{
    use HasFactory;
    public $table = 'employee_seperation_process';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'emp_id',
        'org_id',
        'site_id',
        'reason_for_relieving',
        'remark',
        'relieving_date',
        'submit_emp_questions',
        'submit_hr_questions',
        'last_save',
        'tentative_last_working_day',
        'resignation_submitted_on',
        'upload_resignation_letter',
        'enable_noc_by_manager',
        'noc_comments',
        'not_enable_emp_reason',
        'exit_interview_for_emp_enable',
        'enable_noc_by_system_admin',
        'system_admin_no_noc_comment',
        'submit_system_admin_questions',
        'system_admin_id',
        'primary_manager_id',
        'approved_behalf_id',
        'approver_id',
        'status',
        'created_by',
        'updated_by',
    ];


    public function emp_details()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'emp_id');
    }

    public function primaryManager()
    {
        return $this->hasOne('App\Models\HrEmployee','id','primary_manager_id');
    }
    public function approveBehalf()
    {
        return $this->hasOne('App\Models\HrEmployee','id','approved_behalf_id');
    }
    public function systemAdmin()
    {
        return $this->hasOne('App\Models\HrEmployee','id','system_admin_id');
    }

   
}

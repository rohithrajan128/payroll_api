<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobHistory extends Model
{
    use HasFactory;
    public $table = 'hr_emp_job_history';
    protected $fillable = [
        'emp_id',
        'type_id',
        'employer_name',
        'emp_status',
        'start_date',
        'end_date',
        'doct_type',
        'designation',
        'reason_for_leaving',
        'last_reporting_manager',
        'comments',
        'employer_email',
        'employer_website',
        'employer_phone',
        'employer_contact',
        'modifiable',
        'deleted',
        'source',
        'attribute1',
        'attribute2',
        'attribute3',
        'attribute4',
        'attribute5',
        'ctc',
        'designation_time_of_join',
        'key_skills',
        'job_status',
        'job_status_id',
        'status',
        'previous_emp_id',
        'job_location',
        'reporting_manager_designation',
        'last_manager_email',
        'exit_formality_status',
        'reason_exit_pending',
        'notice_period_status',
        'reason_for_pending_notice',
        'hr_name',
        'hr_email',
        'hr_contact',
        'created_by',
        'updated_by',
    ];
    public function jobHistoryEmployeeType()
    {
        return $this->hasOne('App\Models\EmployeeNumber', 'id', 'type_id');
    }
    public function jobHistoryEmployeeStatusType()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'emp_status');
    }
    // public function addmorereferences()
    // {
    //     return $this->hasMany('App\Models\HrEmployeeReferences', 'job_history_id', 'id');
    // }
    public function managerdetails()
    {
        return $this->hasMany('App\Models\AssignManager', 'emp_id', 'emp_id');
    }
}

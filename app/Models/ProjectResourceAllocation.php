<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectResourceAllocation extends Model
{
    use HasFactory;
    public $table = 'pmo_project_allocation';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'emp_id',
        'project_id',
        'start_date',
        'end_date',
        'created_by',
        'updated_by',
    ];

    public function hr_emp_id()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'emp_id');
    }
    public function user_id()
    {
        return $this->hasOne('App\Models\User', 'emp_id', 'emp_id');
    }

    public function pmo_projectid()
    {
        return $this->hasOne('App\Models\PmoProject', 'id', 'project_id');
    }
    //user for timesheet
    public function assignedProjectforUser()
    {
        return $this->hasMany('App\Models\PmoProject', 'id', 'project_id');
    }
   

}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToDo extends Model
{
    use HasFactory;
    public $table = 'employee_todo';
    protected $fillable = [
        'id',
        'favourite',
        'task_name',
        'assign_to',
        'remind_me_time',
        'remind_me_date',
        'due_date',
        'file_name',
        'add_note',
        'status',
        'created_by',
        'updated_by',
    ];
    
    public function assigned_emp_details()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'assign_to');
    }
    public function createdby_details()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'created_by');
    }
}

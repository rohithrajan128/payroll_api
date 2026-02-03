<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSkills extends Model
{
    use HasFactory;
    public $table = 'hr_emp_skill';
    protected $fillable = [
        'emp_id',
        'skills',
        'proficiency',
        'description',
        'experience',
        'rating_no',
        'rating',
        'last_worked_on',
        'created_by',
        'updated_by',
    ];
    public function employeeSkillsType()
    {
        return $this->hasOne('App\Models\LookUp','id','skill_header_id');    
    }
    public function skill_header_id()
    {
        return $this->hasOne('App\Models\LookUp','id','skill_header_id');    
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class EducationDetails extends Model
{
    use HasFactory;
    public $table = 'hr_employee_edu_details';
    protected $fillable = [
        'emp_id',
        'type_id',
        'institute_name',
        'university_name',
        'doct_type',
        'program',
        'subject_major',
        'enrolment_no',
        'start_date',
        'end_date',
        'year_of_enrolment',
        'year_of_passing',
        'class_obtained',
        'grade',
        'comments',
        'modifiable',
        'deleted',
        'source',
        'attribute1',
        'attribute2',
        'attribute3',
        'attribute4',
        'attribute5',
        'status',
        'created_by',
        'updated_by',
    ];

    public function Educationcoursetype()
    {
        return $this->hasOne('App\Models\LookUp','id','type_id');       
    }
    public function Educationprogramtype()
    {
        return $this->hasOne('App\Models\LookUp','id','program');       
    }
    public function Educationclass()
    {
        return $this->hasOne('App\Models\LookUp','id','class_obtained');       
    }
    public function Downloaddocument()
    {
        return $this->hasOne('App\Models\EmpProofDetails','check_proof_type_id','id')->where('check_proof_type','education');       
    }
}


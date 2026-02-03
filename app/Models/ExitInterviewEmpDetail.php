<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExitInterviewEmpDetail extends Model
{
    use HasFactory, Sluggable;
    public $table = 'ess_exit_interview_emp_details';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'emp_id',
        'empno',
        'date_of_exit_interview',
        'edit_flag',
        'edit_status',
        'new_join_org_name',
        'new_join_org_position',
        'new_org_join_date',
        'new_email_id',
        'new_address',
        'new_contact_no',
        'slug',
        'created_by',
        'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['empno'],
            ],
        ];
    }

    public function exitEmpDetails()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'emp_id');
    }
}



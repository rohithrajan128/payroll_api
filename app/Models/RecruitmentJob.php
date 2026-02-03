<?php

namespace App\Models;


use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitmentJob extends Model
{
    use HasFactory,Sluggable;
    
    public $table = 'recruitment_jobs';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'job_title',
        'description',
        'no_of_vacancies',
        'org_id',
        'site_id',
        'status',
        'client',
        'salary_range',
        'work_location',
        'experience_years',
        'job_type',
        'work_mode',
        'hiring_manager_id',
        'recruiter_id',
        'job_start_date',
        'job_status',
        'job_end_date',
        'slug',
        'created_by',
        'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['job_title'],
            ],
        ];
    }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleInterview extends Model
{
    use HasFactory, Sluggable;
    
    public $table = 'candiate_schedule_interview';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'job_id',
        'candidate_id',
        'site_id',
        'org_id',
        'interview_date',
        'interview_time',
        'interview_type',
        'interviewer_id',
        'refered_by',
        'comments',
        'interview_status',
        'interview_duration',
        'interview_format',
        'slug',
        'created_by',
        'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['job_id'],
            ],
        ];
    }

    public function fetchJobDetails()
    {
        return $this->hasOne('App\Models\RecruitmentJob', 'id', 'job_id');
    }
    public function fetchInterviewtype()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'interview_type');
    }
    public function fetchCandidateName()
    {
        return $this->hasOne('App\Models\RecruitmentCandidates', 'id', 'candidate_id');
    }
    public function fetchInterviewName()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'interviewer_id');
    }
    public function fetchCandidateInterviewComments()
    {
        return $this->hasMany('App\Models\CandidateInterviewComments', 'candidate_id', 'candidate_id');
    }
    public function fetchCandidateComments()
    {
        return $this->hasMany('App\Models\CandidateInterviewComments', 'job_id', 'job_id');
    }
}

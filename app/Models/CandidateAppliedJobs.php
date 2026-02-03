<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Log;

class CandidateAppliedJobs extends Model
{
    use HasFactory;
    public $table = 'candidate_applied_jobs';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'candidate_id',
        'position_applied_for',
        'job_status',
        'reject_hired_comments',
        'created_by',
        'updated_by',
    ];
    public function fetchJobDetails()
    {
        return $this->hasOne('App\Models\RecruitmentJob', 'id', 'position_applied_for');
    }
    public function fetchCandidateDetails()
    {
        return $this->hasOne('App\Models\RecruitmentCandidates', 'id', 'candidate_id');
    }
    public function fetchCandidateInterview()
    {
    return $this->hasMany('App\Models\CandidateInterviewComments', 'candidate_id', 'candidate_id');
    }
}

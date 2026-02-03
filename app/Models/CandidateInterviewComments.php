<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateInterviewComments extends Model
{
    use HasFactory;
    public $table = 'candidate_interview_status';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'candidate_id',
        'job_id',
        'interview_status',
        'interview_status_comments',
        'created_by',
        'updated_by',
    ];

}

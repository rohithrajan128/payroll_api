<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitmentAudits extends Model
{
    use HasFactory;

    public $table = 'recruitment_audit';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'candidate_id',
        'candidate_recruitment_status',
        'created_by',
        'updated_by',
    ];
    public function fetch_schedule_interview_details()
    {
    return $this->hasOne('App\Models\ScheduleInterview', 'candidate_id', 'candidate_id');
    }
    public function fetch_created_by_details()
    {
    return $this->hasOne('App\Models\HrEmployee', 'id', 'created_by');
    }
    
}

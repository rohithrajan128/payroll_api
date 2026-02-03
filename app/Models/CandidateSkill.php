<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateSkill extends Model
{
    use HasFactory;

    public $table = 'candidate_recruitment_skills';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'candidate_id',
        'skills',
        'proficiency',
        'total_experience',
        'last_worked_on',
        'status',
        'created_by',
        'updated_by',
    ];

}

<?php

namespace App\Models;

use Carbon\Carbon;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitmentCandidates extends Model
{
    use HasFactory, Sluggable;

    public $table = 'recruitment_candidates';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'salutation',
        'name',
        'email',
        'mobile',
        'position_applied_for',
        'candidate_skills',
        'current_company',
        'current_location',
        'total_experience',
        'relevant_experience',
        'relevant_experience_months',
        'notice_period',
        'current_ctc',
        'expected_ctc',
        'willing_to_travel',
        'passport_expiry',
        'candidate_queries',
        'candidate_visa',
        'candidate_travel_history',
        'marital_status',
        'courses',
        'candidate_qualification',
        'youtube',
        'twitter',
        'facebook',
        'instagram',
        'linkedin',
        'website',
        'country_code',
        'total_experience_months',
        'total_experience_year',
        'jobs',
        'preffered_location',
        'date_of_birth',
        'nationality',
        'notice_period',
        'candidate_gender',
        'current_designation',
        'lastworking_days',
        'emp_type_looking',
        'source_data',
        'source_type',
        'slug',
        'created_by',
        'updated_by',
    ];
    protected $appends = ['full_name', 'certificates', 'skills'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['name'],
            ],
        ];
    }
    public function getFullNameAttribute()
    {
        if ($this->name) {
            return $this->name . "  " . "-" . " " . $this->email . " (" . $this->mobile . ")";
        } else {
            return '';
        }
    }
    public function getCertificatesAttribute()
    {
        $certificates = CandidateCertificate::where('candidate_id', $this->id)->get();
        $certificates->map(function ($item, $key) {
            if ($item['obtained_date'] != '') {
                $formattedDate1 = Carbon::parse($item['obtained_date'])->format('M Y');
            } else {
                $formattedDate1 = '';
            }
            $item['formattedDate1'] = $formattedDate1;
            $item['menu1'] = false;
        });
        return $certificates;
    }
    public function getSkillsAttribute()
    {
        $skills = CandidateSkill::where('candidate_id', $this->id)->get();
        $skills->map(function ($item, $key) {
            if($item['last_worked_on'] != '') {
                $formattedDate2 = Carbon::parse($item['last_worked_on'])->format('M Y');
            } else {
                $formattedDate2 = '';
            }
            $item['formattedDate2'] = $formattedDate2;
            $item['menu2'] = false;
        });
        return $skills;
    }
    public function fetchInterviewDetails()
    {
        return $this->hasMany
            ('App\Models\ScheduleInterview', 'candidate_id', 'id');
    }
    public function fetchJobDetails()
    {
        return $this->hasOne('App\Models\RecruitmentJob', 'id', 'position_applied_for');
    }
    public function fetchUploadedDocument()
    {
        return $this->hasOne('App\Models\CandidateDocuments', 'candidate_id', 'id');
    }
    public function fetchNotes()
    {
        return $this->hasMany('App\Models\Notes', 'candidate_id', 'id')->orderBy('created_at', 'desc');
    }
    public function fetchCandidateReminder()
    {
        return $this->hasOne('App\Models\CandidateReminder', 'candidate_id', 'id');
    }
    public function fetchCandidateAppliedJobs()
    {
        return $this->hasMany('App\Models\CandidateAppliedJobs', 'candidate_id', 'id');
    }
    public function fetchCandidateSkills()
    {
        return $this->hasMany('App\Models\CanidateSkills', 'candidate_id', 'id');
    }
    public function fetchCandidateCertificates()
    {
        return $this->hasMany('App\Models\CanidateCertificates', 'candidate_id', 'id');
    }


}

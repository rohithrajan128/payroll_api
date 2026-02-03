<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadFollowup extends Model
{
    use HasFactory, Sluggable;
    public $table = 'lead_followup';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'lead_id',
        'candidate_id',
        'connect_id',
        'log_call_id',
        'followup_date',
        'followup_time',
        'comments',
        'followup_type',
        'status',
        'completion_status',
        'completion_comment',
        'link_to',
        'created_by',
        'updated_by',

    ];

    protected $appends = ['lead_name', 'scheduled_by', 'task_type', 'candidate_data', 'connect_data'];

    public function getCandidateDataAttribute()
    {
        $data = RecruitmentCandidates::where('id', $this->candidate_id)->first();
        if ($data) {
            return $data;
        } else {
            return null;
        }

    }
    public function getConnectDataAttribute()
    {
        $data = Connect::where('id', $this->connect_id)->first();
        if ($data) {
            return $data;
        } else {
            return null;
        }

    }

    public function getLeadNameAttribute()
    {
        $lead_data = Lead::where('id', $this->lead_id)->value('name');
        if ($lead_data) {
            return $lead_data;
        } else {
            return null;
        }

    }
    public function getScheduledByAttribute()
    {
        $user = HrEmployee::where('id', $this->created_by)->first();
        if ($user) {
            return $user['firstname'] . ' ' . $user['lastname'] . ' (' . $user['empno'] . ')';
        } else {
            return null;
        }
    }

    public function getTaskTypeAttribute()
    {
        return 'followup';

    }

    public function contact_details()
    {
        return $this->hasOne('App\Models\LeadContact', 'id', 'contact_id');
    }
    public function lead_details()
    {
        return $this->hasOne('App\Models\Lead', 'id', 'lead_id');
    }
    public function user_details()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'created_by');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['followup_date'],
            ],
        ];
    }

}

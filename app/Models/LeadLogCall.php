<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadLogCall extends Model
{
    use HasFactory;

    public $table = 'lead_log_calls';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'status',
        'type',
        'mode',
        'purpose',
        'link_to',
        'lead_id',
        'candidate_id',
        'connect_id',
        'completed_date',
        'completed_time',
        'schedule_date',
        'schedule_time',
        'duration',
        'outcome',
        'discussion',
        'reason',
        'assigned_to',
        'followup_call',
        'remind_me',
        'custom_date',
        'custom_time',
        'created_by',
        'updated_by',
    ];

    protected $appends = ['followup', 'lead', 'assigned_to_data', 'lead_name', 'scheduled_by', 'task_type', 'candidate_data', 'connect_data'];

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

    public function getFollowupAttribute()
    {
        $data = LeadFollowup::where('log_call_id', $this->id)->first();
        if ($data) {
            return $data;
        } else {
            return null;
        }

    }
    public function getTaskTypeAttribute()
    {
        return 'call_log';

    }
    public function getLeadAttribute()
    {
        $data = Lead::where('id', $this->lead_id)->first(['id', 'name']);
        if ($data) {
            return $data;
        } else {
            return null;
        }
    }

    public function getAssignedToDataAttribute()
    {
        $user = HrEmployee::where('id', $this->assigned_to)->first()->setAppends([]);
        $data['id'] = $user['id'];
        $data['full_name'] = $user['firstname'] . ' ' . $user['lastname'] . ' (' . $user['empno'] . ')';
        if ($data) {
            return $data;
        } else {
            return null;
        }
    }
    public function lead_details()
    {
        return $this->hasOne('App\Models\Lead', 'id', 'lead_id');
    }

}

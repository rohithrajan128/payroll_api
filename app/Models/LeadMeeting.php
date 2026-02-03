<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadMeeting extends Model
{
    use HasFactory;

    public $table = 'lead_meetings';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'participants' => 'array',
    ];

    protected $fillable = [
        'id',
        'title',
        'start_date',
        'start_time',
        'duration',
        'is_all_day',
        'assigned_to',
        'participants',
        'lead_id',
        'candidate_id',
        'connect_id',
        'location',
        'comment',
        'remind_me',
        'custom_date',
        'custom_time',
        'completion_status',
        'completion_comment',
        'link_to',
        'created_by',
        'updated_by',
    ];

    protected $appends = ['lead_name', 'scheduled_by', 'task_type', 'assigned_to_data', 'candidate_data', 'connect_data'];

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
        return 'meeting';

    }

    public function lead_details()
    {
        return $this->hasOne('App\Models\Lead', 'id', 'lead_id');
    }
    public function user_details()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'created_by');
    }
}

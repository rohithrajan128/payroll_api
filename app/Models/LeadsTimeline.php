<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadsTimeline extends Model
{
    use HasFactory;

    public $table = 'leads_timeline';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'lead_id',
        'description',
        'type',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $appends = ['full_code', 'lead_data'];

    public function getFullCodeAttribute()
    {
        $hrempno = HrEmployee::where('id', $this->created_by)->first();
        if ($hrempno) {
            return $hrempno['firstname'] . " " . $hrempno['lastname'] . " (" . $hrempno['empno'] . ")";

        } else {
            return '';
        }
    }

    public function getLeadDataAttribute()
    {
        $lead = Lead::where('id', $this->lead_id)->first(['id','name']);
        if ($lead) {
            return $lead;
        } else {
            return null;
        }
    }
}

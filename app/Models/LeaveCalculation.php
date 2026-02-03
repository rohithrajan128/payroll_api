<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\LookUp;

class LeaveCalculation extends Model
{
    use HasFactory, Sluggable;
    public $table = 'hr_leave_calc_setup';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $appends = ['current_type_value','next_type_value'];
    protected $fillable = [
        'org_id',
        'leave_id',
        'current_calculation_type_id',
        'next_calculation_type_id',
        'effective_date',
        'updation_date',
        'effective_year',
        'effective_end_date',
        'status',
        'slug',
        'created_by',
        'updated_by',
    ];
    public function organisationData()
    {
        return $this->hasOne('App\Models\FndOrg', 'id', 'org_id');
    }
    public function leaveData()
    {
        return $this->hasOne('App\Models\LeaveMaster', 'id', 'leave_id');
    }
    public function currentCalculationTypeLookup()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'current_calculation_type_id');
    }
    public function nextCalculationTypeLookup()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'next_calculation_type_id');
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['leave_id', 'org_id'],
            ],
        ];
    }
    public function getCurrentTypeValueAttribute()
    {
        $current_lookup = LookUp::where('id', $this->current_calculation_type_id)->first();
        if ($current_lookup) {
            return $current_lookup->shortname;
        } else {
            return '';
        }
    }
    public function getNextTypeValueAttribute()
    {
        $next_lookup = LookUp::where('id', $this->next_calculation_type_id)->first();
        if ($next_lookup) {
            return $next_lookup->shortname;
        } else {
            return '';
        }
    }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveMaster extends Model
{
    use HasFactory, Sluggable;
    public $table = 'hr_leave_master';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'leave_name',
        'shortname',
        'leave_description',
        'org_id',
        'applicable_gender',
        'applicable_marital_status',
        'min_service_year',
        'emp_type',
        'designation',
        'no_of_leaves_allowed',
        'max_consecutive_days',
        'leave_in_advance',
        'is_holidays_counted',
        'is_special_leave',
        'is_proof_required',
        'is_paid_leave',
        'is_file_upload',
        'auto_detect_excess_leave',
        'is_carry_forward',
        'is_leave_encash',
        'min_leave_required_encash',
        'max_accumulation_count',
        'leave_calculation_year',
        'date_confirmation',
        'emp_id',
        'department',
        'site_id',
        'role',
        'slug',
        'created_by',
        'updated_by',
    ];

    public function maritalStatusLookupValues()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'applicable_marital_status');
    }
    public function maritalStatusShortname()
    {
        return $this->hasMany('App\Models\LookUp', 'id', 'applicable_marital_status');
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['leave_name'],
            ],
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class LeaveBalanceHistory extends Model
{
    use HasFactory,Sluggable;
    public $table = 'leave_balance_history';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'emp_id',
        'leave_type_id',
        'leave_credit',
        'leave_taken',
        'leave_total',
        'months',
        'years',
        // 'financial_year',
        // 'calender_year',
        'slug',
        'org_working_years',
        'created_by',
        'updated_by',
    ];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['financial_year'],
            ],
        ];
    }
    public function leavemasterdetails()
    {
        return $this->hasOne('App\Models\LeaveMaster','id','leave_type_id');       
    }
    public function applyLeaveCount()
    {
        return $this->hasOne('App\Models\ApplyLeave','leave_type','leave_type_id');       
    }
}



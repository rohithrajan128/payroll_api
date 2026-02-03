<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpDesignation extends Model
{
    use HasFactory,Sluggable;
    public $table = 'hr_emp_designation';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'designation',
        'designation_description',
        'org_id',
        'site_id',
        'status',
        'level_id',
        'slug',
        'created_at',
        'updated_at',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['designation'],
            ],
        ];
    }
    public function level_details()
    {
        return $this->hasOne('App\Models\EmployeeLevel', 'id', 'level_id');
    }
    // public function designation_array()
    // {
    //     return $this->hasMany('App\Models\EmpDesignation', 'parent_id', 'id');
    // }
    // public function designation_item()
    // {
    //     return $this->hasMany('App\Models\EmpDesignation', 'parent_id', 'id');
    // }
}

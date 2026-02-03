<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLevel extends Model
{
    use HasFactory,Sluggable;
    public $table = 'hr_employee_level';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'level',
        'level_description',
        'org_id',
        'site_id',
        'status',
        'slug',
        'created_at',
        'updated_at',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['level'],
            ],
        ];
    }
    public function designationArray()
    {
        return $this->hasMany('App\Models\EmpDesignation', 'level_id', 'id');
    }
}

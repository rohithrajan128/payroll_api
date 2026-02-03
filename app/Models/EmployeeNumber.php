<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeNumber extends Model
{
    use HasFactory, Sluggable;
    public $table = 'employee_number';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'employee_type',
        'employee_auto_gen_name',
        'employee_no_limit',
        'org_id',
        'site_id',
        'slug',
        'status',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['employee_type'],
            ],
        ];
    }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory, Sluggable;
    public $table = 'roles';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    //protected $appends = ['parent_name'];

    protected $fillable = [
        'id',
        'rolename',
        'role_display_name',
        'roledescription',
        'slug',
        'status',
        'created_by',
        'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['rolename'],
            ],
        ];
    }

    public function userrole()
    {
        return $this->belongsTo('App\Models\FndUserRoles', 'role_id', 'id');
    }
}

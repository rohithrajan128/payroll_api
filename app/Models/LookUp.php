<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LookUp extends Model
{
    use HasFactory, Sluggable;

    public $table = 'lookups';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'moduleid'
        , 'shortname'
        ,'org_id'
        ,'site_id'
        , 'longname'
        , 'status'
        , 'slug'
        , 'seq'
        , 'parent_id'
        , 'description'
        , 'icon'
        , 'created_at'
        , 'updated_at',
    ];

    public function childlookup()
    {
        return $this->hasMany('App\Models\LookUp', 'parent_id', 'id');
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['shortname'],
            ],
        ];
    }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class States extends Model
{
    use HasFactory, Sluggable;

    public $table = 'states';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'name'
        , 'status'
        , 'slug'
        , 'country_id'
        , 'created_by'
        , 'updated_by',
    ];

    public function cities()
    {
        return $this->hasMany('App\Models\Cities', 'state_id', 'id');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['name'],
            ],
        ];
    }
}

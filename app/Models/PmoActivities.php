<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class PmoActivities extends Model
{
    use HasFactory,Sluggable;
    public $table = 'pmo_activities';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'activity_name',
        'category_id',
        'description',
        'slug',
        'created_by',
        'updated_by',
    ];

    public function category_id()
    {
        return $this->hasOne('App\Models\PmoActivityCategories', 'id', 'category_id');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['activity_name'],
            ],
        ];
    }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Metric extends Model
{
    use HasFactory, Sluggable;
    public $table = 'metrics';
    protected $fillable = [

        'short_name',
        'long_name',
        'parent_id',
        'metric_value',
        'slug',
        'created_by',
        'updated_by',
    ];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['short_name'],
            ],
        ];
    }
    public function metricValue_relation()
    {
        return $this->hasMany('App\Models\Metric','parent_id','id');       
    }

}

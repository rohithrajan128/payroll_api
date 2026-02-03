<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetCategories extends Model
{
    use HasFactory, Sluggable;
    public $table = 'asset_categories';
    protected $fillable = [
        'short_name',
        'asset_type',
        'asset_tag_id',
        'asset_tag',
        'serialised_item',
        'parent_id',
        'metric',
        'parent_metric',
        'child_metric',
        'alert_value',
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

    public function assetStatusFetch()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'asset_type');
    }
    public function serialisedItemFetch()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'serialised_item');
    }
    public function getParentId()
    {
        return $this->hasOne('App\Models\AssetCategories', 'id', 'parent_id');
    }
    public function metricFetch()
    {
        return $this->hasOne('App\Models\Metric', 'id', 'parent_metric');
    }
    public function metricValueFetch()
    {
        return $this->hasOne('App\Models\Metric', 'id', 'child_metric');
    }

}

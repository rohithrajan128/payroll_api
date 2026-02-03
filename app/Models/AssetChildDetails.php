<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetChildDetails extends Model
{
    use HasFactory, Sluggable;

    public $table = 'asset_child_details';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'parent_category',
        'child_category',
        'asset_tag_id',
        'metric',
        'metric_value',
        'quantity',
        'unit_cost',
        'tax_rate',
        'total_cost',
        'location',
        'brand',
        'model',
        'asset_details_id',
        'asset_type',
        'asset_categorytype',
        'status',
        'slug',
        'depreciation',
        'contracts',
        'Insurance',
        'maintenance',
        'warranties',
        'documents',
        'photos_asset',
        'serial_no',
        'created_by',
        'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['model'],
            ],
        ];
    }

    // public function asset_full_info()
    // {
    //     return $this->hasOne('App\Models\AssetDetails', 'id', 'asset_details_id');
    // }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetDetails extends Model
{
    use HasFactory, Sluggable;
    public $table = 'asset_header';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'purchased_date',
        'purchased_from',
        'invoice_no',
        'site',
        'department',
        'description',
        'assettype',
        'asset_categorytype',
        'slug',
        'status',
        'invoice_attached',
        'created_by',
        'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['purchased_from'],
            ],
        ];
    }

    public function departmentlookupdetails()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'department');
    }

    public function sitename()
    {
        return $this->hasOne('App\Models\FndSite', 'id', 'site');
    }

    public function vendorslist()
    {
        return $this->hasOne('App\Models\VendorDetails', 'id', 'purchased_from');
    }

    public function assetslist()
    {
        return $this->hasMany('App\Models\AssetChildDetails', 'asset_details_id', 'id');
    }
}

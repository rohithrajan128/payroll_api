<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorDetails extends Model
{
    use HasFactory, Sluggable;
    public $table = 'vendor_details';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'shortname',
        'registered_name',
        'contact_name',
        'email_id',
        'address',
        'mobile',
        'gst_no',
        'slug',
        'active_status',
        'icon_image',
        'created_by',
        'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['shortname'],
            ],
        ];
    }

}

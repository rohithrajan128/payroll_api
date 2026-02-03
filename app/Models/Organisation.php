<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    use HasFactory,Sluggable;
    public $table = 'organisation';
    protected $fillable = [
        'org_name',
        'org_email',
        'mobile',
        'description',
        'country',
        'state',
        'city',
        'address',
        'image_url',
        'postcode',
        'website',
        'facebook',
        'twitter',
        'youtube',
        'instagram',
        'linkedin',
        'status',
        'slug',
        'created_by',
        'updated_by',
    ];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['org_name'],
            ],
        ];
    }

}

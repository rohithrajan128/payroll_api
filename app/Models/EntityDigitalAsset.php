<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntityDigitalAsset extends Model
{
    public $table = 'entity_digital_assets';
    protected $appends = ['uploaded_at'];

    protected $fillable = [
        'type',
        'alt_text',
        'description',
        'photo_year',
        'media_url',
        'uploaded_by',
        'seq',
        'is_primary',
        'coordinates',
        'status',
        'category',
        'tags',
        'filetype',
        'filesize',
        'parent_id',
        'owner',
        'on_timeline',
        'user_uploaded',
        'latitude',
        'longitude',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'uploaded_by');
    }

    public function getUploadedAtAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadContact extends Model
{
    use HasFactory, Sluggable;
    public $table = 'lead_contacts';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'lead_id',
        'salutation',
        'contact_name',
        'phone_code',
        'contact_phone',
        'contact_email',
        'is_primary',
        'status',
        'created_by',
        'updated_by',

    ];
    protected $appends = ['merged_name'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['contact_name'],
            ],
        ];
    }

    public function getMergedNameAttribute()
    {
        return $this->contact_name . ' (' . $this->contact_email . ')';
    }

    

}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory, Sluggable;
    public $table = 'leads';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'favourite',
        'lead_type',
        'lead_owner',
        'lead_status',
        'name',
        'email',
        'phone_code',
        'phone',
        'requirement',
        'address',
        'city',
        'state',
        'country',
        'description',
        'comments',
        'region',
        'company_size',
        'industry_type',
        'service_type',
        'currency',
        'currency_type',
        'deal_size',
        'status',
        'logo',
        'linkedin',
        'skype',
        'facebook',
        'twitter',
        'lead_source',
        'created_by',
        'updated_by',

    ];
    protected $appends = ['primary_contact'];

    public function getPrimaryContactAttribute()
    {
        $data = LeadContact::where('lead_id',$this->id)->where('is_primary',1)->first();
        return $data;
    }

    public function fetchcurrency()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'currency_type');
    }

    public function fetchcity()
    {
        return $this->hasOne('App\Models\Cities','id','city');
    }

    public function fetchstate()
    {
        return $this->hasOne('App\Models\States', 'id', 'state');
    }

    public function fetchcountry()
    {
        return $this->hasOne('App\Models\Countries', 'id', 'country');
    }
    

    public function fetchleadowner()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'lead_owner');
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

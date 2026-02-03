<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connect extends Model
{
    use HasFactory;
    public $table = 'recruitment_connect';
    protected $fillable = [
        'id',
        'salutation',
        'contact_name',
        'contact_number_code',
        'contact_number',
        'contact_email',
        'connect_type',
        'business_name',
        'business_alias',
        'contact_no_code',
        'contact_no',
        'email',
        'country',
        'state',
        'city',
        'company_profile',
        'post_code',
        'address',
        'service_offered',
        'business_gstin',
        'CRN',
        'VAT_GST_NO',
        'business_pan',
        'linkedin',
        'skype',
        'facebook',
        'twitter',
        'website',
        'status',
        'created_by',
        'updated_by',
    ];
    protected $appends = ['company_alias_name', 'full_name'];
    public function fetchcity()
    {
        return $this->hasOne('App\Models\Cities', 'id', 'city');
    }
    public function fetchstate()
    {
        return $this->hasOne('App\Models\States', 'id', 'state');
    }
    public function fetchcountry()
    {
        return $this->hasOne('App\Models\Countries', 'id', 'country');
    }
    public function getCompanyAliasNameAttribute()
    {
        if ($this->business_alias) {

            return $this->business_name . "(" . $this->business_alias . ")";
        } else {
            return $this->business_name;
        }
    }
    public function getFullNameAttribute()
    {
        return $this->business_name . ' (' . $this->contact_email . ')';
    }

}

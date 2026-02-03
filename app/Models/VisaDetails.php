<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaDetails extends Model
{
    use HasFactory;
    public $table = 'visa_details';
    protected $fillable = [
        'user_id',
        'passport_id',
        'visa_no',
        'type_visa_issued',
        'visa_issuing_authority',
        'date_of_issue',
        'date_of_expiry',
        'created_by',
        'updated_by',
    ];
    protected $appends = ['visa_issued'];
    public function fetchpassportdetails()
    {
        return $this->hasOne('App\Models\PassportDetails', 'id', 'passport_id');
    }

    public function getVisaIssuedAttribute()
    {

        if ($this->visa_no) {

            return $this->visa_no . "-" . $this->visa_issuing_authority;
        } else {
            return '';
        }
    }
}

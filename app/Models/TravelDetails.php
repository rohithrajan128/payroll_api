<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelDetails extends Model
{
    use HasFactory;
    public $table = 'travel_history_details';
    protected $casts = [
        'regions_visited' => 'array',
    ];

    protected $fillable = [
        'user_id',
        'visa_no',
        'passport_no_or_issuing_auth',
        'visa_auth',
        'purpose_of_visit',
        'regions_visited',
        'dept_date',
        'date_of_arrival',
        'created_by',
        'updated_by',
    ];
    public function fetchvisadetails()
    {
        return $this->hasOne('App\Models\VisaDetails', 'id', 'visa_no');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PassportDetails extends Model
{
    use HasFactory;
    public $table = 'passport_details';
    protected $fillable = [
        'user_id',
        'passport_no',
        'issuing_authority',
        'date_of_issue',
        'date_of_expiry',
        'place_of_issue',
        'document_status',
        'created_by',
        'updated_by',
    ];
}

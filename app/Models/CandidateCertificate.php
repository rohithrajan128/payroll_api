<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateCertificate extends Model
{
    use HasFactory;

    public $table = 'candidate_certificates';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'candidate_id',
        'certification_title',
        'obtained_date',
        'status',
        'created_by',
        'updated_by'
    ];
}

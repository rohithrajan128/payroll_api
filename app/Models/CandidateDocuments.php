<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateDocuments extends Model
{
    use HasFactory;

    public $table = 'candidate_docs';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'candidate_id',
        'interview_id',
        'filetype',
        'filename',
        'file_url',
        'is_creation_upload',
        'mimetype',
        'status',
        'created_by',
        'updated_by',
    ];
}

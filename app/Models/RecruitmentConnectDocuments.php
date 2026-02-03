<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitmentConnectDocuments extends Model
{
    use HasFactory, Sluggable;

    public $table = 'recruitment_connect_documents';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'document_name',
        'filetype',
        'fileurl',
        'connect_id',
        'status',
        'created_by',
        'updated_by',

    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['document_name'],
            ],
        ];
    }
}

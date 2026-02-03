<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadDocument extends Model
{
    use HasFactory, Sluggable;
    public $table = 'lead_documents';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'lead_id',
        'document_name',
        'fileurl',
        'filetype',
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

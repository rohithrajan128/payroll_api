<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notes extends Model
{
    use HasFactory, Sluggable;
    protected $table = 'notes';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
          'notes_by'
        , 'candidate_id'
        , 'job_id'
        , 'description'
        , 'status'
        , 'slug'
        , 'created_by'
        , 'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['description'],
            ],
        ];
    }

    public function notesCreatedBy()
    {
        return $this->hasOne('App\Models\User', 'id', 'notes_by');
    }
}

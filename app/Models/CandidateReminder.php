<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class CandidateReminder extends Model
{
    use HasFactory,Sluggable;
    
    public $table = 'candidate_reminder';  

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    
    protected $fillable = [
        'candidate_id',
        'title',
        'description',
        'remainder_date',
        'remainder_time',
        'slug',
        'status',
        'created_by',
        'updated_by',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['title'],
            ],
        ];
    }

}

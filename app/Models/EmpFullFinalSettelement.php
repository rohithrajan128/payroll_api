<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpFullFinalSettelement extends Model
{
    use HasFactory, Sluggable;
    public $table = 'emp_full_final_settlement';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'emp_id',
        'date_of_full_and_final_settlement',
        'amount_transferred',
        'mode_of_transfer',
        'transfer_reference',
        'releaving_documents_url',
        'slug',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['date_of_full_and_final_settlement'],
            ],
        ];
    }

 
}



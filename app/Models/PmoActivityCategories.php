<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class PmoActivityCategories extends Model
{
    use HasFactory,Sluggable;
    public $table = 'pmo_activity_categories';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'category_name',
        'description',
        'slug',
        'created_by',
        'updated_by',
    ];
     public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['category_name'],
            ],
        ];
    }
}

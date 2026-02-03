<?php

namespace App\Models;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assets extends Model
{
    use HasFactory,Sluggable;
    public $table = 'categories';
    protected $fillable = [
        'shortname',
        'longname',
        'icon_name',
        'status',
        'slug',
        'created_by',
        'updated_by',

    ];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['longname'],
            ],
        ];
    }
}

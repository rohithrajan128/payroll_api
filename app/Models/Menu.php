<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'menus';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'org_id',
        'site_id',
        'is_header',
        'title',
        'icon',
        'href',
        'parent_id',
        'seq',
        'status',
        'slug',
        'updated_at',
        'created_at',
        'created_by',
        'updated_by',
    ];

    protected $appends = ['parent_name'];

    public function child()
    {
        return $this->hasMany('App\Models\Menu', 'parent_id', 'id')->orderBy('seq', 'asc');
    }

    public function children()
    {
        return $this->hasMany('App\Models\Menu', 'parent_id', 'id')->select(array('id', 'title as name', 'parent_id'))->orderBy('seq', 'asc')->with('children');
    }

    public function getParentNameAttribute()
    {
        return Menu::where('id', $this->parent_id)->pluck('title')->first();
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['title'],
            ],
        ];
    }

}

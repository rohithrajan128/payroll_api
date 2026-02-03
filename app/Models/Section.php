<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;
    public $table = 'question_sections';
    protected $fillable = [
        'parent_menu',
        'description',
        'section',
        'section_name',
        'visible_to',
        'org_id',
        'site_id',
        'status',
        'created_by',
        'updated_by',
    ];

    public function fetchRoleName()
    {
        return $this->hasOne('App\Models\Role', 'id', 'visible_to');
    }
    public function fetchHeaderName()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'parent_menu');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    use HasFactory;
    public $table = 'questions';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'org_id',
        'site_id',
        'section_id',
        'questions',
        'role_type_id',
        'lookup_parent_name',
        'field_type',
        'sequence',
        'is_field_required',
        'status',
        'created_by',
        'updated_by',
    ];

    public function fetchRoleName()
    {
        return $this->hasOne('App\Models\Role', 'id', 'role_type_id');
    }
    public function fetchsection()
    {
        return $this->hasOne('App\Models\Section', 'id', 'section_id');
    }
    public function fetchsectionorder()
    {
        return $this->hasOne('App\Models\Section', 'id', 'section_id')->orderBy('section' , 'ASC');
    }

}

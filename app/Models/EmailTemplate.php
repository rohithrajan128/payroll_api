<?php

namespace App\Models;

use App\Models\LookUp;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory, Sluggable;

    public $table = 'email_templates';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $appends = ['templatetypename'];

    protected $fillable = [
        'org_id',
        'site_id',
        'template_name',
        'template_subject',
        'template_body',
        'template_signature',
        'can_override',
        'template_type_id',
        'status',
        'slug',
        'createdby',
        'lastupdatedby',
        'created_at', 'updated_at',
        'is_standard',
    ];

    public function getTemplateTypeNameAttribute()
    {
        //Your model relation here
        return LookUp::where('id', $this->template_type_id)->pluck('shortname')->first();
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['template_name'],
            ],
        ];
    }
}

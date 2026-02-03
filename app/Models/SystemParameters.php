<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemParameters extends Model
{
    use HasFactory, Sluggable;

    public $table = 'system_parameter';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'parameter_name'
        , 'parameter_value'
        , 'description'
        ,'org_id'
        ,'site_id'
        , 'is_file_upload'
        , 'slug'
        , 'status'
        , 'created_by'
        , 'updated_by',
    ];

    protected $appends = ['image_full_url'];

    public function getImageFullUrlAttribute()
    {
        $systemparameters = SystemParameters::where('parameter_name', 'APP_LOGO')->where('status', 1)->first();
        if ($systemparameters && $systemparameters->parameter_value == '') {
            return '';
        } else {
            $local_url = config('values.LOCAL_STORAGE_URL');
            if ($local_url) {
                return $local_url . $this->parameter_value;
            } else {
                return '';
            }
        }
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['parameter_name'],
            ],
        ];
    }
}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrHolidayList extends Model
{
    use HasFactory, Sluggable;
    public $table = 'hr_holiday_list';

    protected $fillable = [
        'master_id',
        'site_id',
        'slug',
        'list_name',
        'remarks',
        'description',
        'year',
         'day',
         'company',
         'unique_id_holiday',
        'org_site',
        'holiday_type',
        'from_date',
        'to_date',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',

    ];


    public function fetchHolidayType()
    {

        return $this->hasOne('App\Models\LookUp', 'id', 'master_id');
    }
    public function fetchSiteDetails()
    {
        return $this->hasOne('App\Models\FndSite', 'id', 'site_id');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['site_id'],
            ],
        ];
    }

}

<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FndSite extends Model
{
    use HasFactory, Sluggable;
    public $table = 'fnd_site';
    protected $fillable = [
        'shortname',
        'slug',
        'description',
        'location_id',
        'address',
        'state',
        'city',
        'country',
        'postcode',
        'phone',
        'email',
        'website',
        'latitude',
        'logitude',
        'status',
        'modifiable',
        'deleted',
        'attribute1',
        'attribute2',
        'attribute3',
        'attribute4',
        'attribute5',
        'addr_location',
        'sdo_geometry',
        'created_by',
        'updated_by',
    ];
  protected  $appends=['unique_location'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['shortname'],
            ],
        ];
    }
    public function getUniqueLocationAttribute()
    {

        if ($this->shortname) {

            return $this->shortname ." ". "[" . $this->location_id."]";
        } else {
            return '';
        }
    }

    public function getCountryName()
    {
        return $this->hasOne('App\Models\Countries', 'id', 'country');
    }

    public function getStateName()
    {
        return $this->hasOne('App\Models\States', 'id', 'state');
    }
    public function getCityName()
    {
        return $this->hasOne('App\Models\Cities', 'id', 'city');
    }


}

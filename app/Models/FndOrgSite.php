<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FndOrgSite extends Model
{
    use HasFactory;
    public $table = 'fnd_org_site';
    protected $fillable = [
        'org_id',
        'site_id',
        'status',
        'modifiable',
        'deleted',
        'attribute1',
        'attribute2',
        'attribute3',
        'attribute4',
        'attribute5',
        'column1',
        'primary_flag',
        'created_by',
        'updated_by',
    ];

    public function fnd_org()
    {
        return $this->hasOne('App\Models\FndOrg', 'id', 'org_id');
    }

    public function fnd_site()
    {
        return $this->hasOne('App\Models\FndSite', 'id', 'site_id');
    }

}

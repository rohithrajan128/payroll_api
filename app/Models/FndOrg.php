<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\FndOrgSite;


class FndOrg extends Model
{
    use HasFactory, Sluggable;
    public $table = 'fnd_org';
    protected $fillable = [
        'id',
        'shortname',
        'description',
        'status',
        'modifiable',
        'working_days',
        'establishment_type',
        'cov_under_graduity',
        'leave_calculation_year',
        'esic_reg_no',
        'epfo_reg_no',
        'pt_reg_no',
        'pan_no',
        'tan_no',
        'established_date',
        'website',
        'deleted',
        'attribute1',
        'attribute2',
        'attribute3',
        'attribute4',
        'attribute5',
        'fnd_org_type_id',
        'currency_id',
        'franchisee',
        'parent_id',
        'logo',
        'slug',
        'mime_type',
        'file_name',
        'tax_number',
        'tax_type',
        'created_by',
        'updated_by',

    ];
    protected $appends = ['site_id'];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['shortname'],
            ],
        ];
    }

    public function fnd_org_site()
    {
        return $this->hasMany('App\Models\FndOrgSite','org_id', 'id');
    }

    
    public function getSiteIdAttribute()
    {
        return FndOrgSite::where('org_id', $this->id)->pluck('site_id')->toArray();
    }
}

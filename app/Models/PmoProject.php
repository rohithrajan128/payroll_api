<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Laravel\Passport\HasApiTokens;
use App\Models\ProjectResourceAllocation;

class PmoProject extends Model
{
    use HasFactory, Sluggable;
    public $table = 'pmo_project';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'project_name',
        'client_name',
        'start_date',
        'end_date',
        'org_id',
        'site_id',
        'description',
        'project_manager_id',
        'active_flag',
        'created_by',
        'updated_by',
    ];
    protected $appends = ['resource_allocation_count'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['project_name'],
            ],
        ];
    }

    public function manager_details()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'project_manager_id');
    }
    public function emp_timesheet_status()
    {
        return $this->hasOne('App\Models\TimeSheets', 'project_id', 'id')->where('timesheet_status','Pending');
    }
    public function emp_timesheet_status_details()
    {
        return $this->hasOne('App\Models\TimeSheets', 'project_id', 'id')->where('timesheet_status',null)->where('submit_for_approval',1);
    }

    public function getResourceAllocationCountAttribute()
    {
        $resource_allocatio = ProjectResourceAllocation::where('project_id', $this->id)->get();
        if ($resource_allocatio) {
            return count($resource_allocatio);
        } else {
            return '';
        }
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PmoProjectActivities extends Model
{
    use HasFactory;
    public $table = 'pmo_projecty_activities';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'activity_id',
        'project_id',
    ];

    public function activity_id()
    {
        return $this->hasOne('App\Models\PmoActivities', 'id', 'activity_id');
    }

    public function project_id()
    {
        return $this->hasOne('App\Models\PmoProject', 'id', 'project_id');
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignManager extends Model
{
    use HasFactory;
    public $table = 'assign_manager_employee';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'emp_id'
        , 'manager_id'
        , 'start_date'
        , 'end_date'
        , 'is_primary'
        , 'status'
        , 'created_by'
        , 'updated_by',
    ];
    public function empnamefetch()
    {
        return $this->hasOne('App\Models\HrEmployee','id','manager_id');       
    }

        public function manager_details()
    {
        return $this->hasOne('App\Models\HrEmployee','id','manager_id');       
    }
        public function emp_details()
    {
        return $this->hasOne('App\Models\HrEmployee','id','emp_id');       
    }
}

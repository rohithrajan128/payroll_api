<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Log;

class FndUserRoles extends Model
{
    use HasFactory;

    public $table = 'fnd_user_role';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    
    protected $fillable = [
        'id',
        'user_id',
        'role_id',
        'status',
        'modifiable',
        'deleted',
        'attribute1',
        'attribute2',
        'attribute3',
        'attribute4',
        'attribute5',
        'created_by',
        'updated_by',
        
    ];
    public function roleDetails()
    {
        return $this->hasOne('App\Models\Role', 'id', 'role_id');
    }

    public function managerdetails()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'user_id');
    }


}

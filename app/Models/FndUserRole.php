<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FndUserRole extends Model
{
    use HasFactory;
    public $table = "fnd_user_role";
    protected $fillable = [
        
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

   
    public function managerdetails()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'user_id');
    }




}

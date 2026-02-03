<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    public $table = 'notification';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'manager_id',
        'emp_id',
        'title',
        'body',
        'is_new',
        'slug',
        'status',

    ];

    public function emp_details()
    {
        return $this->hasOne('App\Models\HrEmployee','id','emp_id');   
    }  
}

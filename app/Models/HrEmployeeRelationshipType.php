<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
class HrEmployeeRelationshipType extends Model
{
    use HasFactory;
    use HasApiTokens, HasFactory, Notifiable;

    public $table = 'hr_emp_relationship_types';
    protected $fillable = [
        'id',
        'emp_id',
        'type_id',
        'first_name',
        'last_name',
        'occupation',
        'qualification',
        'lang_known',
        'age',
        'dob',
        'phone',
        'is_emergency'
    ];

    public function relationship()
    {
        return $this->hasone('App\Models\LookUp', 'id', 'type_id');
    } 

}

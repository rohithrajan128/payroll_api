<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeContact extends Model
{
    use HasFactory;
    public $table = 'hr_emp_contacts';
    protected $fillable = [
        'emp_id',
        'type_id',
        'contact_id',
        'primary',
        'status',
        'is_initial_contact',
        'modifiable',
        'deleted',
        'source',
        'attribute1',
        'attribute2',
        'attribute3',
        'attribute4',
        'attribute5',
        'created_by',
        'updated_by',
    ];

    public function EmployeeContactType()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'type_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrEmployeeReferences extends Model
{
    use HasFactory;

    public $table = 'hr_emp_references';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'ref_emp_id',
        'user_emp_id',
        'job_history_id',
        'name',
        'email',
        'position',
        'organisation',
        'address',
        'contact_no',
        'pincode',
        'city',
        'state',
        'created_by',
        'updated_by',
    ];

}

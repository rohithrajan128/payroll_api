<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrEmployeeLanguages extends Model
{
    use HasFactory;
    public $table = 'hr_emp_languages';
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'id',
        'language',
        'emp_id',
        'read',
        'write',
        'speak',
        'created_by',
        'updated_by',
    ];
}

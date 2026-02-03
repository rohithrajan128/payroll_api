<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CancelResignation extends Model
{
    use HasFactory;
    public $table = 'cancel_employee_resignation';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'emp_id',
        'no_of_times_cancelled',
        'remark',
        'resigned_date',
        'created_by',
        'updated_by',
    ];

   

}

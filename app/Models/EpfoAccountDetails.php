<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EpfoAccountDetails extends Model
{
    use HasFactory;

    public $table = 'hr_epfo_account_details';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'emp_id',
        'epfo_number',
        'uan',
        'epfo_joining_date',
        'epfo_end_date',
        'created_by',
        'updated_by',

    ];

}

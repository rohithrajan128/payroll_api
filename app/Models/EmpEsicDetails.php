<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpEsicDetails extends Model
{
    use HasFactory;

    public $table = 'emp_esic_details';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'emp_id'
        , 'esic_no'
        , 'date_of_reg_no'
        , 'status'
        ,"site_id"
        ,"org_id"
        , 'created_by'
        , 'updated_by',
    ];

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// FinancialYear

class FinancialYear extends Model
{
    use HasFactory;

    public $table = 'fnd_financial_year_master';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'financial_year',
        'start_date',
        'end_date',
        'status',
        'current_fiscal',
        'created_by',
        'updated_by',

    ];
}

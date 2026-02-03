<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeCategories extends Model
{
    use HasFactory;

    public $table = 'catgories_view_employee';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'emp_id',
        'categories_id',
        'org_id',
        'site_id',
        'is_default_cat_view',      
        'created_at',
        'updated_at',
    ];
}

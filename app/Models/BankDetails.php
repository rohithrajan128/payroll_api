<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankDetails extends Model
{
    use HasFactory, Sluggable;
    public $table = 'hr_emp_bank_details';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'emp_id'
        , 'account_type_id'
        , 'bank_name'
        , 'ifsc_code'
        , 'branch_name'
        , 'account_no'
        , 'name_as_per_bank_records'
        , 'status'
        , 'bank_address'
        , 'slug'
        , 'created_by'
        , 'updated_by',
    ];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['bank_name'],
            ],
        ];
    }

    public function accountTypeDetails()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'account_type_id');
    }

}

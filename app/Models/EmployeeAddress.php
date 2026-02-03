<?php

namespace App\Models;
use App\Models\States;
use App\Models\Countries;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAddress extends Model
{
    use HasFactory;
    public $table = 'hr_emp_address';
    protected $fillable = [
        'emp_id',
        'address_type',
        'address',
        // 'address_line1',
        // 'address_line2',
        // 'address_line3',
        'country',
        'state',
        'county',
        'postcode',
        'status',
        'modifiable',
        'deleted',
        'created_by',
        'updated_by',
    ];
    
    public function countryName()
    {
        return $this->hasOne('App\Models\Countries', 'id', 'country');
    }

    public function stateName()
    {
        return $this->hasOne('App\Models\States', 'id', 'state');
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpProofDetails extends Model
{
    use HasFactory;
    public $table = 'hr_emp_proof';

    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'emp_id',
        'id_type',
        'proof_id',
        'proof_data',
        'status',
        'doct_type',
        'issue_date',
        'expiry_date',
        'description',
        'check_proof_type',
        'check_proof_type_id',
        'slug',
        'created_by',
        'updated_by'
    ];
    public function proofIdDetails()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'proof_id');
    }
}

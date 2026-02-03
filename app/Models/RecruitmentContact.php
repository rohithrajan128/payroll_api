<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitmentContact extends Model
{
    use HasFactory;
    public $table = 'recruitment_contacts';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'parent_id',
        'contact_no_code',
        'contact_no',
        'salutation',
        'name',
        'email',
        'primary',
        'created_by',
        'updated_by',
    ];

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'emp_id',
        'email',
        'password',
        'auto_gen_emp_id',
        'otp_valid_until',
        'is_otp_validated',
        'otp',
        'status',
        'remember_token',
        'email_verified_at',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $appends = ['rolename'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function role()
    {
        return $this->belongsTo('App\Models\Role', 'role_id', 'id');
    }

    public function hr_employee()
    {
        return $this->hasOne('App\Models\HrEmployee', 'id', 'emp_id');
    }
    public function employee_role()
    {
        return $this->hasMany('App\Models\FndUserRoles', 'user_id', 'emp_id');
    }

    public function getRoleNameAttribute()
    {
        $roledata = Role::where('id', $this->role_id)->first();
        if ($roledata) {
            return $roledata->rolename;
        } else {
            return '';
        }
    }

    

}

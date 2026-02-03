<?php

namespace App\Models;

use App\Models\FndOrg;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
// use Laravel\Passport\HasApiTokens;

class HrEmployee extends Model
{
    use  HasFactory, Notifiable, Sluggable;

    public $table = 'hr_employee';
    protected $fillable = [
        'id',
        'salutation',
        'firstname',
        'middlename',
        'lastname',
        'gender',
        'dob',
        'profile_pic',
        'mimetype',
        'filename',
        'empno',
        'title',
        'father_name',
        'org_id',
        'working_days',
        'designation_id',
        'department_id',
        'nationality_id',
        'religion_id',
        'caste',
        'caste_id',
        'region',
        'maritalstatus_id',
        'blood_group',
        'height',
        'weight',
        'identity_mark',
        'disability',
        'passport_status',
        'driver_status',
        'travel_status',
        'office_ref_num',
        'modifiable',
        'deleted',
        'attribute1',
        'attribute2',
        'attribute3',
        'attribute4',
        'attribute5',
        'source',
        'emp_type',
        'status_date',
        'Joining_date',
        'relieving_date',
        'emp_no_gen_type',
        'division_id',
        'effective_date',
        'emp_status',
        'social_id',
        'role_id',
        'user_level',
        'personal_email',
        'professional_summary',
        'end_of_probation',
        'level_id',
        'new_user_flag',
        'leave_calc_year_flag',
        'date_of_resignation',
        'date_of_exit_interview',
        'date_of_exit_int_flag',
        'exit_int_remarks',
        'date_of_settlement',
        'mode_of_transfer',
        'transfer_reference',
        'settlement_amount',
        'settlement_doc',
        'settlement_mimetype',
        'settlement_filename',
        'resigning_reason',
        'enable_exit_interview_flag',
        'relieve_earned_leave_no',
        'site_id',
        'unique_account_no',
        'provident_fund',
        'enable_exit_button',
        'esic',
        'update_empno',
        'old_empno',
        'noc_comments',
        'phone',
        'slug',
        'api_token',
        'status',
        'device_token',
        'created_by',
        'updated_by',
    ];

    protected $appends = ['emprole_name','Full_Code', 'full_name', 'fulllocation', 'fulladdress','org_name', 'full_details',"min_education","employee_type","employee_status","designation","user_email","department"];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function role()
    {
        return $this->belongsTo('App\Models\Role', 'role_id', 'id');
    }

    public function userdetails()
    {
        return $this->hasOne('App\Models\User', 'emp_id', 'id');
    }
    public function employeeRoles()
    {
        return $this->hasMany('App\Models\FndUserRoles', 'user_id', 'id');
    }
    public function username()
    {
        return $this->belongsTo('App\Models\FndUserRoles', 'user_id', 'id');
    }

    public function addressdetails()
    {
        return $this->hasOne('App\Models\EmployeeAddress', 'emp_id', 'id');
    }
    public function levelidname()
    {
        return $this->hasOne('App\Models\EmployeeLevel', 'id', 'level_id');
    }
    public function contactdetails()
    {
        return $this->hasOne('App\Models\EmployeeContact', 'emp_id', 'id')->where('primary',1);
    }
    public function skypedetails()
    {
        return $this->hasMany('App\Models\EmployeeContact', 'emp_id', 'id');
    }

    public function martialstatuslookupdetails()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'maritalstatus_id');
    }
    public function sitedetails()
    {
        return $this->hasOne('App\Models\FndSite', 'id', 'site_id');
    }


    public function bloodgrouplookupdetails()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'blood_group');
    }
    public function religionlookupdetails()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'religion_id');
    }
    public function emptypefromempnumber()
    {
        return $this->hasOne('App\Models\EmployeeNumber', 'id', 'emp_type');
    }
    public function nationalitylookupdetails()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'nationality_id');
    }
    public function stateName()
    {
        return $this->hasOne('App\Models\LookUp', 'id', 'nationality_id');
    }
    public function designationdetails()
    {
        return $this->hasOne('App\Models\EmpDesignation', 'id', 'designation_id');
    }
    public function getUserEmailAttribute()
    {
        $userdata = User::where('emp_id', $this->id)->first();
        if ($userdata) {
            return $userdata->email;
        } else {
            return '';
        }
    }
    public function empEducationDetails()
    {
        return $this->hasMany('App\Models\EducationDetails','emp_id','id');   
    }  
    public function reportingTo()
    {
        return $this->hasOne('App\Models\AssignManager','emp_id','id')->where('is_primary',1);   
    }  
    public function empJobHistory()
    {
        return $this->hasMany('App\Models\JobHistory','emp_id','id');   
    }  
    public function familyDetails()
    {
        return $this->hasMany('App\Models\HrEmployeeRelationshipType','emp_id','id');   
    }  
    public function empSkillDetails()
    {
        return $this->hasMany('App\Models\EmployeeSkills','emp_id','id');   
    }  
    public function userOrg()
    {
        return $this->hasOne(FndOrg::class, 'id', 'org_id');

    }
    public function AssignManger()
    {
        return $this->hasOne('App\Models\AssignManager', 'emp_id', 'id');

    }
    public function resignationDetails()
    {
        return $this->hasOne('App\Models\EmpSeperationProcess', 'emp_id', 'id');

    }
    public function getOrgNameAttribute()
    {
        $orgdata = FndOrg::where('id', $this->org_id)->first();
        if ($orgdata) {
            return $orgdata->org_name;
        } else {
            return '';
        }
    }

  

    public function getEmproleNameAttribute()
    {
        $fndRoleId = FndUserRole::where('user_id', $this->id)->get();
    
        $fndUserID=$fndRoleId->pluck('role_id');  
         
        $roledata = Role::whereIn('id', $fndUserID)->get();
        $employeerolename=$roledata->pluck('rolename'); 
        
           
            return $employeerolename;      
           
    }

    public function getFullNameAttribute()
    {

        if ($this->firstname) {

            return $this->firstname . " " . $this->middlename . " " . $this->lastname;
        } else {
            return '';
        }
    }

    public function getFulldetailsAttribute()
    {
        // $empdata = HrEmployee::orderBy('created_at', 'desc')->first();
        $userdata = User::where('emp_id', $this->id)->first();
        if ($userdata) {
            return $this->firstname . " " . $this->middlename . " " . $this->lastname . " (" . $userdata->email . ")";

        } else {
            return '';
        }
    }

      public function getfulladdressAttribute()
    {
        $permanentParentLookup = LookUp::where('slug','employeestatus')->where('longname','EMPLOYEE_STATUS')->value('id');
        $permanentLookup = LookUp::where('parent_id',$permanentParentLookup)->where('longname','Permanent')->value('shortname');

        $useraddress = EmployeeAddress::where('emp_id', $this->id)->where('address_type',$permanentLookup)
        ->where('status',1)->with('countryName','stateName')->first();
        if ($useraddress) {
            return $useraddress->address . " , " . $useraddress->county .  "-" . $useraddress->postcode;
        } else {
            return '';
        }
    }

      public function getfulllocationAttribute()
    {
        $permanentParentLookup = LookUp::where('slug','employeestatus')->where('longname','EMPLOYEE_STATUS')->value('id');
        $permanentLookup = LookUp::where('parent_id',$permanentParentLookup)->where('longname','Permanent')->value('shortname');

        $useraddress = EmployeeAddress::where('emp_id', $this->id)->where('address_type',$permanentLookup)
        ->where('status',1)->with('countryName','stateName')->first();
        if ($useraddress) {
            return $useraddress;
        } else {
            return '';
        }
    }
    public function getFullCodeAttribute()
    {
        $userempno = User::where('emp_id', $this->id)->first();
        if ($userempno) {
            return $this->firstname . " " . $this->middlename . " " . $this->lastname . " (" . $this->empno . ")";

        } else {
            return '';
        }
    }
    public function getMinEducationAttribute()
    {
        $min_education = EducationDetails::where('emp_id', $this->id)->first();
        if ($min_education) {
            return $min_education;
        } else {
            return '';
        }
    }
    public function getEmployeeTypeAttribute()
    {
        $employee_type = EmployeeNumber::where('id', $this->emp_type)->value('employee_type');
 
        if ($employee_type) {
            return $employee_type;
        } else {
            return '';
        }
    }
    public function getDesignationAttribute()
    {
        $employee_designation = EmpDesignation::where('id', $this->designation_id)->first(['designation']);
 
        if ($employee_designation) {
            return $employee_designation;
        } else {
            return '';
        }
    }
    public function getDepartmentAttribute()
    {
        $employee_department= LookUp::where('id', $this->department_id)->value('longname');
        if ($employee_department) {
            return $employee_department;
        } else {
            return '';
        }
    }
    public function getEmployeeStatusAttribute()
    {
        $employee_status = LookUp::where('id', $this->emp_status)->first(['longname']);
 
        if ($employee_status) {
            return $employee_status;
        } else {
            return '';
        }
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['firstname', 'lastname'],
            ],
        ];
    }
}

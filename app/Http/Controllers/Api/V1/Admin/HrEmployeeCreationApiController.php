<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\CustomClass\CustomFunctions;
use App\Http\Controllers\Controller;
use App\Mail\UserRegistrationMail;
use App\Models\AssignManager;
use App\Models\EducationDetails;
use App\Models\EmailTemplate;
use App\Models\EmpDesignation;
use App\Models\EmployeeContact;
use App\Models\FndOrg;
use App\Models\FndUserRoles;
use App\Models\HrEmployee;
use App\Models\JobHistory;
use App\Models\LookUp;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Mail;

class HrEmployeeCreationApiController extends Controller
{
    public function generateEmployeeNo(Request $request)
    {
        try {

            $ag_max_id = User::where('auto_gen_emp_id', 'REGEXP', $request->employee_code)->latest('id')->first('auto_gen_emp_id');

            if (!$ag_max_id) {
                $ag_max_id = +1;
                $padding_number = str_pad($ag_max_id, $request->employee_no_limit, '0', STR_PAD_LEFT);
            } else {
                $ag_max_id = preg_split('/^([A-Za-z]+)/', $ag_max_id->auto_gen_emp_id);
                $ag_max_id = $ag_max_id[1] + 1;

                $padding_number = str_pad($ag_max_id, $request->employee_no_limit, '0', STR_PAD_LEFT);

            }
            if ($request->employee_code) {
                $prefix = $request->employee_code;
            } else {
                $prefix = '';
            }
            $employee_auto_gen_no = $prefix . $padding_number;
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'autogen_emp_id' => $employee_auto_gen_no]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function saveEmployeeDetails(Request $request)
    {
        $current_date = Carbon::now()->format('y-m-d');
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'lastname' => 'required',
            'email' => 'required',
        ]);
        try {

            $currenttime = date('Y-m-d h:i:s');
            if ($request->id > 0) {
                if ($request->empno) {

                    $empnoexists = HrEmployee::where('empno', $request->empno)->where('id', '!=', $request->id)->first();

                    if ($empnoexists) {

                        return response()->json(['status' => 'E', 'message' => trans('returnmessage.empno_already_exists')]);
                    }
                }
                $emp_no = $request->empno;
                $old_emp_no = null;
                $employee_detail = HrEmployee::where('id', $request->id)->first();
                $emp_no = $employee_detail->empno;
                DB::beginTransaction();
                $employee = HrEmployee::where('id', $request->id)->update([
                    'salutation' => $request->salutation,
                    'firstname' => Str::ucfirst($request->firstname),
                    'middlename' => Str::ucfirst($request->middlename),
                    'lastname' => Str::ucfirst($request->lastname),
                    'org_id' => $request->org_id,
                    'working_days' => $request->working_days,
                    'gender' => $request->gender,
                    'emp_type' => $request->emp_type,
                    'caste' => $request->caste,
                    'empno' => $request->empno,
                    'profile_pic' => $request->profile_pic,
                    'emp_status' => $request->emp_status,
                    'level_id' => $request->level_id,
                    'personal_email' => $request->personal_email,
                    'phone' => $request->phone,
                    'Joining_date' => $request->Joining_date,
                    'site_id' => $request->site_id,
                    'dob' => $request->dob,
                    'designation_id' => $request->designation_id,
                    'department_id' => $request->department_id,
                    'height' => $request->height,
                    'weight' => $request->weight,
                    'caste_id' => $request->caste_id,
                    'social_id' => $request->social_id,
                    'religion_id' => $request->religion_id,
                    'identity_mark' => $request->identity_mark,
                    'disability' => $request->disability,
                    'nationality_id' => $request->nationality_id,
                    'caste_id' => $request->caste_id,
                    'blood_group' => $request->blood_group,
                    'old_empno' => $old_emp_no,
                    'maritalstatus_id' => $request->maritalstatus_id,
                    //  'updated_at' => $currenttime,

                ]);

                $parent_id = LookUp::where('shortname', 'EMPLOYEE_CONTACT')->value('id');
                $lookup_id = LookUp::where('shortname', 'Email')->where('parent_id', $parent_id)->value('id');
                $lookup_id_mobile = LookUp::where('shortname', 'Mobile Number')->where('parent_id', $parent_id)->value('id');

                $contactdata = EmployeeContact::where('primary', 1)->where('type_id', $lookup_id)->where('emp_id', $request->id)->update([
                    'contact_id' => $request->personal_email,
                    'updated_by' => Auth::user()->id,
                ]);

                $contactdata = EmployeeContact::where('primary', 1)->where('type_id', $lookup_id_mobile)->where('emp_id', $request->id)->update([
                    'contact_id' => $request->phone,
                    'updated_by' => Auth::user()->id,
                ]);

                $update_hr_employee = HrEmployee::where('id', $request->id)->first();

                $education_exists = EducationDetails::where('type_id', $request->type_id)->where('emp_id', $update_hr_employee->id)->first();
                if ($request->type_id && !$education_exists) {
                    $emp_education = EducationDetails::create([
                        'emp_id' => $update_hr_employee->id,
                        'type_id' => $request->type_id,
                        'year_of_passing' => $request->year_of_passing,
                        'class_obtained' => $request->class_obtained,
                    ]);
                }
                if ($request->official_email) {
                    $userexists = User::where('email', $request->official_email)->where('emp_id', '!=', $update_hr_employee->id)->first();

                    if ($userexists) {
                        return response()->json(['status' => 'E', 'message' => trans('returnmessage.email_already_exists')]);
                    }
                    $update_user_data = User::where('emp_id', $update_hr_employee->id)->first();
                    if ($update_user_data) {
                        User::where('emp_id', $request->id)->update([
                            'email' => $request->official_email,
                            'auto_gen_emp_id' => $request->empno,
                        ]);

                    } else {
                        $generated_password = rand(100000, 999999);
                        $password = Hash::make($generated_password);
                        $pwd_time = strtotime($currenttime . ' + 24 hours');
                        $pwd_time = date('Y-m-d h:i:s', $pwd_time);
                        $otphash = \Hash::make($generated_password);
                        $store_user_details = User::create([
                            'emp_id' => $update_hr_employee->id,
                            'email' => $request->official_email,
                            'auto_gen_emp_id' => $request->empno,
                            'password' => $password,
                            'otp' => $otphash,
                            'otp_valid_until' => $pwd_time,
                            'is_otp_validated' => 0,
                            'status' => 1,
                        ]);

                        $employee_default_type = 'Employee';
                        $employee_default_role = Role::where('rolename', $employee_default_type)->first();
                        $store_user_roles = FndUserRoles::create([
                            'user_id' => $update_hr_employee->id,
                            'role_id' => $employee_default_role->id,
                        ]);

                        $emailTemplate = EmailTemplate::where('template_name', 'Send Credentials')->first();
                        if (isset($emailTemplate)) {
                            $actionText = null;
                            $actionUrl = null;
                            $userdata = ['firstname' => $request->firstname, 'password' => $generated_password];
                            $parsedSubject = CustomFunctions::EmailContentParser($emailTemplate->template_subject, $userdata);
                            $parsedContent = CustomFunctions::EmailContentParser($emailTemplate->template_body, $userdata);
                            $paresedSignature = CustomFunctions::EmailContentParser($emailTemplate->template_signature, $userdata);
                            Mail::to($request->official_email)->send(new UserRegistrationMail($parsedSubject, $parsedContent, $paresedSignature, $actionText, $actionUrl));
                        }
                    }
                    $assigned_user_exist = AssignManager::where('emp_id', $update_hr_employee->id)->first();
                    if (!$assigned_user_exist) {
                        $manager_id = null;
                        if ($request->manager_id == 0) {
                            $manager_id = null;
                        } else {
                            $manager_id = $request->manager_id;
                        }
                        $assign_manager = AssignManager::create(['emp_id' => $update_hr_employee->id,
                            'manager_id' => $manager_id,
                            'start_date' => $current_date,
                            // 'is_primary' => $request->is_primary,
                        ]);
                    }
                }

                if ($emp_no == null && $request->designation_id) {
                    $job_status = 1;
                    $fndOrg = FndOrg::where('id', $request->org_id)->first();
                    $designation_details = EmpDesignation::where('id', $request->designation_id)->first();
                    if ($manager_id == 0) {
                        $manager_id = $update_hr_employee->id;
                    } else {
                        $manager_id = $manager_id;
                    }
                    $manager_name = HrEmployee::where('id', $manager_id)->first();
                    $JobHistory = JobHistory::create([
                        'emp_id' => $update_hr_employee->id,
                        'type_id' => $request->emp_type,
                        'emp_status' => $request->emp_status,
                        'employer_name' => $fndOrg->shortname, //company name from org
                        'start_date' => $request->Joining_date,
                        'job_status' => $job_status,
                        'last_reporting_manager' => $manager_name->Full_Code,
                        'designation' => $designation_details->designation,
                        'created_by' => Auth::user()->id,
                    ]);
                }

                $employee_status = LookUp::where('id', $request->emp_status)->first();
                if ($request->emp_status && $employee_status->shortname != 'Probation' && $request->is_permanent == 0) {
                    $is_permanent = 1;

                    $employee = HrEmployee::where('id', $request->id)->update([
                        'emp_status' => $request->emp_status,
                        'is_permanent' => $is_permanent,
                        'date_of_confirmation' => $currenttime,
                        //  'updated_at' => $currenttime,
                    ]);
                }

                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'employee_data' => $update_hr_employee, 'emp_status' => $employee_status]);
            } else {

                DB::beginTransaction();
                $store_employee = HrEmployee::create([
                    'salutation' => $request->salutation,
                    'firstname' => Str::ucfirst($request->firstname),
                    'middlename' => Str::ucfirst($request->middlename),
                    'lastname' => Str::ucfirst($request->lastname),
                    'gender' => $request->gender,
                    'phone' => $request->phone,
                    'dob' => $request->dob,
                    'org_id' => $request->org_id,
                    'site_id' => $request->site_id,
                    'emp_type' => $request->emp_type,
                    'caste' => $request->caste,
                    'empno' => $request->empno,
                    'profile_pic' => $request->profile_pic,
                    'personal_email' => $request->personal_email,
                    'maritalstatus_id' => $request->maritalstatus_id,
                    'updated_at' => $currenttime,
                ]);

                $is_primary = 1;
                $is_initial_conatct = 1;
                $parent_id = LookUp::where('shortname', 'EMPLOYEE_CONTACT')->value('id');
                $lookup_id = LookUp::where('shortname', 'Email')->where('parent_id', $parent_id)->value('id');
                $lookup_id_mobile = LookUp::where('shortname', 'Phone')->where('parent_id', $parent_id)->value('id');

                $contactdata = EmployeeContact::create([
                    'emp_id' => $store_employee->id,
                    'type_id' => $lookup_id,
                    'contact_id' => $request->personal_email,
                    'primary' => $is_primary,
                    'is_initial_conatct' => $is_initial_conatct,
                    'created_by' => Auth::user()->id,
                ]);

                $contactdata = EmployeeContact::create([
                    'emp_id' => $store_employee->id,
                    'type_id' => $lookup_id_mobile,
                    'contact_id' => $request->phone,
                    'primary' => $is_primary,
                    'is_initial_conatct' => $is_initial_conatct,
                    'created_by' => Auth::user()->id,
                ]);

                DB::commit();
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'employee_data' => $store_employee]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchEmployeeBySlug(Request $request)
    {
        try {
            $employee_details = HrEmployee::with('userdetails', 'employeeRoles.roleDetails', 'designationdetails')
                ->with(['AssignManger' => function ($query) {
                    $query->where('is_primary', 1)->select('*');
                }])
                ->where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'employee_details' => $employee_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function checkEmail(Request $request)
    {
        try {
            $userexists = HrEmployee::where('personal_email', $request->personal_email)->where('id', '!=', $request->id)->first();
            if ($userexists) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.email_already_exists')]);
            } else {
                return response()->json(['status' => 'S']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchEmployeeRolesByUserID($id)
    {
        try {
            $employee_details = HrEmployee::with('employeeRoles.roleDetails')->where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'employee_role_details' => $employee_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function updateUserRoles(Request $request)
    {
        try {
            $delete_user_roles = FndUserRoles::where('user_id', $request->employee_id)->delete();
            foreach ($request->employee_roles as $role_data) {
                $store_user_roles = FndUserRoles::create([
                    'user_id' => $request->employee_id,
                    'role_id' => $role_data,
                ]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'employee_data' => $store_user_roles]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchEmployeeDetails(Request $request)
    {
        try {
            $employee_details = HrEmployee::with('nationalitylookupdetails', 'designationlookupdetails', 'addressdetails', 'martialstatuslookupdetails', 'bloodgrouplookupdetails', 'contactdetails', 'empEducationDetails', 'empEducationDetails.Educationprogramtype', 'empJobHistory', 'familyDetails', 'empSkillDetails', )->where('id', $request->id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'employee_data' => $employee_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAllEmployee($org_id)
    {
        try {
            $all_employee_details = HrEmployee::where('status', 1)->where('org_id', $org_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_employee_details' => $all_employee_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAllEmployeeSiteBased(Request $request)
    {
        try {
            $all_employee_details = HrEmployee::where('status', 1)->whereIn('site_id', $request->site_id)->whereNotNull('empno')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_employee_details' => $all_employee_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAllEmployeeDetails(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            $all_employee_details = HrEmployee::where('status', 1)->where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->whereNotNull('empno')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_employee_details' => $all_employee_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function createManageremployee(Request $request)
    {
        try {
            $all_employee_details = HrEmployee::where('status', 1)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_employee_details' => $all_employee_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function updateDesignation(Request $request)
    {
        try {

            $end_date = Carbon::parse($request->update_designation['start_date'])->subDays(1);
            $getpreviousjob = JobHistory::where('emp_id', $request->official_details['id'])->where('end_date', null)->where('job_status', 1)->update([
                'end_date' => $end_date,
            ]);
            DB::beginTransaction();
            $employee = HrEmployee::where('id', $request->official_details['id'])->update([
                'emp_type' => $request->official_details['emp_type'],
                'empno' => $request->official_details['empno'],
                'emp_status' => $request->official_details['emp_status'],
                'level_id' => $request->official_details['level_id'],
                'site_id' => $request->official_details['site_id'],
                'designation_id' => $request->official_details['designation_id'],
                //  'updated_at' => $currenttime,
            ]);
            $job_status = 1;
            $fndOrg = FndOrg::where('id', $request->official_details['org_id'])->first();

            $designation = EmpDesignation::where('id', $request->official_details['designation_id'])->first();
            $manager_name = HrEmployee::where('id', $request->official_details['manager_id'])->first();
            $JobHistory = JobHistory::create([
                'emp_id' => $request->official_details['id'],
                'type_id' => $request->official_details['emp_type'],
                'emp_status' => $request->official_details['emp_status'],
                'employer_name' => $fndOrg->shortname, //company name from org
                'last_reporting_manager' => $manager_name->Full_Code,
                'start_date' => $request->update_designation['start_date'],
                'job_status' => $job_status,
                'designation' => $designation->designation,
                'created_by' => Auth::user()->id,
            ]);

            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function updateEmpStatus(Request $request)
    {
        try {
            $currenttime = date('Y-m-d h:i:s');
            DB::beginTransaction();
            if ($request->official_details['is_permanent'] == 0) {
                $is_permanent = 1;
                $employee = HrEmployee::where('id', $request->official_details['id'])->update([
                    'emp_status' => $request->official_details['emp_status'],
                    'is_permanent' => $is_permanent,
                    'date_of_confirmation' => $currenttime,
                    //  'updated_at' => $currenttime,
                ]);
            }
            $employee_status = LookUp::where('id', $request->official_details['emp_status'])->first();
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'emp_status' => $employee_status]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
    public function deleteDraftUser($id)
    {
        try {

            $hr_employee = HrEmployee::where('id', $id)->delete();
            // $contact_details= EmployeeContact::where()->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deviceToken(Request $request)
    {
        try {
            $emp_device_token_exist = HrEmployee::where('id', $request->emp_id)->first();
            if ($emp_device_token_exist->device_token != $request->device_token) {

                $emp_device_token = HrEmployee::where('id', $request->emp_id)->update([
                    'device_token' => $request->device_token,
                ]);
            }
            return response()->json(['status' => 'S', 'emp_device_token' => $emp_device_token_exist]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }
    public function updateEmployeeProfilePic(Request $request)
    {
        try {
          HrEmployee::where('id', $request->id)->update([
                "profile_pic" => $request->profile_pic,
            ]);
           $employee_profile_pic= HrEmployee::where('id', $request->id)->value('profile_pic');
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'employee_profile_pic' => $employee_profile_pic]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
}

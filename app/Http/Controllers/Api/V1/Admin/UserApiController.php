<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\CustomClass\CustomFunctions;
use App\Http\Controllers\Controller;
use App\Mail\UserRegistrationMail;
use App\Models\AssignManager;
use App\Models\EmailTemplate;
use App\Models\FndOrg;
use App\Models\HrEmployee;
use App\Models\JobHistory;
use App\Models\LookUp;
use App\Models\Organisation;
use App\Models\PmoProject;
use App\Models\ProjectResourceAllocation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Mail;

class UserApiController extends Controller
{
    /**
     * @function: to fetch user details.
     *
     * @author: Santhosha G
     *
     * @created-on: 3 Dec, 2022
     *
     * @author:Sowmya J
     *
     * @updated-on:20 Dec,2022
     */
    public function fetchUser()
    {
        try {
            $usersdata = HrEmployee::with('userOrg')->orderByRaw('-empno ASC')->orderBy('id', 'desc')->with('userdetails', 'employeeRoles.roleDetails')->get();
            // $user_roleid = Auth::user()->role_id;
            // $user_id = Auth::user()->emp_id;
            // $user_role = HrEmployee::where('id',$user_id)->first('role_id');
            // $user_roleid = $user_role->role_id;

            // if ($user_roleid > 1) {
            //     $creater_id = Auth::User()->id;
            //     $organisation = Auth::User()->org_id;
            //     $usersdata = HrEmployee::with('userOrg')->where('role_id', '>=', $user_roleid)->where('created_by', $creater_id)->orWhere('org_id', '=', $organisation)->orderBy('id', 'desc')->get();
            // } else {
            //     $usersdata = HrEmployee::with('userOrg')->where('role_id', '>=', $user_roleid)->orderBy('id', 'desc')->get();
            // }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'usersdata' => $usersdata]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchActiveUser(Request $request)
    {
        try {
            $activeusersdata = HrEmployee::
                with('userOrg')

                ->with('userdetails', 'emptypefromempnumber', 'designationdetails', 'levelidname')
                ->where('status', 1)
                ->where('org_id', $request->org_id)->where('site_id', $request->site_id)
            // ->orderBy('empno')
                ->orderByRaw('-empno ASC')
                ->orderBy('id', 'DESC')

                ->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'usersdata' => $activeusersdata]);
        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchInActiveUser(Request $request)
    {
        try {
            $inactiveuserid = User::select('emp_id')->where('status', 0)->get(); //variable not in use
            $inactiveuserids = $inactiveuserid->pluck('emp_id'); //variable not in use
            $inactiveusersdata = HrEmployee::with('userOrg')->orderBy('id', 'desc')->with('userdetails', 'emptypefromempnumber', 'designationdetails', 'levelidname')->where('status', 0)->where('org_id', $request->org_id)->where('site_id', $request->site_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'usersdata' => $inactiveusersdata]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    /**
     * @function: to save user details.
     *
     * @author: Santhosha G
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function saveUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required',
        ]);
        try {
            $currenttime = date('Y-m-d h:i:s');

            if ($validator->fails()) {
                return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);
            } else {
                $userexists = User::where('email', $request->email)->where('id', '!=', $request->id)->first();
                if ($userexists) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.email_already_exists')]);
                }

                if ($request->password == null) {
                    $generated_password = rand(100000, 999999);
                    $password = Hash::make($generated_password);
                } else {
                    $password = Hash::make($request->password);
                }

                if ($request->id > 0) {
                    DB::beginTransaction();
                    $users = HrEmployee::where('id', $request->id)
                        ->update([
                            $users->salutation => $request->salutation,
                            $users->firstname => Str::ucfirst($request->firstname),
                            $users->middlename => Str::ucfirst($request->middlename),
                            $users->lastname => Str::ucfirst($request->lastname),
                            $users->gender => $request->gender,
                            $users->dob => $request->dob,
                            $users->email => $request->email,
                            $users->role_id => $request->role_id,
                            $users->org_id => $request->org_id,
                            $users->status => $request->status,
                            $users->profile_pic => $request->profile_pic,
                            $users->updated_at => $currenttime,
                            $users->updated_by => $request->created_by,
                        ]);

                    $users = HrEmployee::with('role')->where('id', $request->id)->first();
                    DB::commit();

                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'userdata' => $users]);
                } else {
                    DB::beginTransaction();
                    $users = HrEmployee::create([
                        'salutation' => $request->salutation,
                        'firstname' => Str::ucfirst($request->firstname),
                        'middlename' => Str::ucfirst($request->middlename),
                        'lastname' => Str::ucfirst($request->lastname),

                        'gender' => $request->gender,
                        'dob' => $request->dob,

                        'status' => $request->status,
                        'role_id' => $request->role_id,
                        'org_id' => $request->org_id,
                        'profile_pic' => $request->profile_pic,
                        'created_by' => $request->created_by,
                        'created_at' => $currenttime,
                        'updated_at' => $currenttime,
                    ]);

                    $users = User::create([
                        'emp_id' => $users->id,
                        'email' => $request->email,
                        'password' => $password,
                        'status' => $request->status,
                        'created_by' => $request->created_by,
                        'created_at' => $currenttime,
                        'updated_at' => $currenttime]);

                    DB::commit();

                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'userdata' => $users]);
                }
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to update user details.
     *
     * @author: Santhosha G
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function updateUserStatus(request $request)
    {
        try {
            $user = User::where('emp_id', $request->id)->first();
            if ($user->status == 1) {
                $status = User::where('emp_id', $request->id)->update(['status' => 0]);
                $status = HrEmployee::where('id', $request->id)->update(['status' => 0]);
            } else {
                $status = User::where('emp_id', $request->id)->update(['status' => 1]);
                $status = HrEmployee::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch user details using Slug.
     *
     * @author: Santhosha G
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function fetchUserBySlug(Request $request)
    {
        try {
            // emptypelookupdetails ---removed throwing error...
            $current_date = Carbon::now()->format('Y-m-d');
            $type_id = LookUp::where('shortname', 'Skype ID')->first();
            $user = HrEmployee::where('slug', $request->slug)->with('userdetails', 'addressdetails', 'contactdetails', 'martialstatuslookupdetails', 'bloodgrouplookupdetails', 'employeeRoles.roleDetails',
                'userOrg', 'religionlookupdetails', 'nationalitylookupdetails', 'designationdetails', 'levelidname', 'AssignManger.empnamefetch', 'sitedetails', 'reportingTo.empnamefetch', 'resignationDetails')
                ->with(['skypedetails' => function ($query) use ($type_id) {
                    $query->where('type_id', $type_id->id)->select('*');
                }])
                ->first();

            $job_history = JobHistory::where('emp_id', $user->id)->get();
            $exp_count = 0;
            foreach ($job_history as $history_detail) {
                if ($history_detail->job_status == null) {
                    $start_date = Carbon::parse($history_detail->start_date);
                    $end_date = Carbon::parse($history_detail->end_date);
                    $diff = $start_date->diffInDays($end_date);
                    $exp_count = $exp_count + $diff;

                }
            }

            $start_date = Carbon::parse($user->Joining_date);
            $end_date = Carbon::parse($current_date);
            $diff = $start_date->diffInDays($end_date);
            $exp_count = $exp_count + $diff;

            $years = floor($exp_count / 365);
            $month = ($exp_count % 365) / 30.5; // I choose 30.5 for Month (30,31) ;)
            $month = floor($month); // Remove all decimals

            // $days = ($exp_count % 365) % 30.5; // the rest of days

            $total_exp = $years . ' Year, ' . $month . ' Month';

            $user_status = User::where('emp_id', $user->id)->value('status');
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'user' => $user, 'user_status' => $user_status, 'total_exp' => $total_exp]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to send credentials to mail.
     *
     * @author: Santhosha G
     *
     * @created-on: 3 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function sendCredentials(Request $request)
    {
        try {
            $generated_password = rand(100000, 999999);
            $password = Hash::make($generated_password);
            $user = User::where('email', $request->email)
                ->update([
                    'password' => $password,
                    'otp' => null,
                    'otp_valid_until' => null,
                    'is_otp_validated' => 1,
                ]);
            $emailTemplate = EmailTemplate::where('template_name', 'Send Credentials')->first();
            if (isset($emailTemplate)) {
                $actionText = null;
                $actionUrl = null;
                $userdata = ['firstname' => $request->firstname, 'password' => $generated_password];
                $parsedSubject = CustomFunctions::EmailContentParser($emailTemplate->template_subject, $userdata);
                $parsedContent = CustomFunctions::EmailContentParser($emailTemplate->template_body, $userdata);
                $paresedSignature = CustomFunctions::EmailContentParser($emailTemplate->template_signature, $userdata);
                Mail::to($request->email)->send(new UserRegistrationMail($parsedSubject, $parsedContent, $paresedSignature, $actionText, $actionUrl));
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.credentials_sent')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing')]);
        }
    }
    /**
     * @function: to fetch Organization details.
     *
     * @author: Sowmya J
     *
     * @created-on: 19 Dec, 2022
     *
     * @updated-on:26 Dec,2022
     */
    public function fetch_org_name()
    {
        try
        {
            // $org_name = Organisation::where('status', '=', 1)->orderBy('created_at', 'desc')->get();
            // $user_roleid = Auth::user()->role_id;
            $user_id = Auth::user()->emp_id;
            $user_role = HrEmployee::where('id', $user_id)->first('role_id');
            $user_roleid = $user_role->role_id;
            if ($user_roleid > 1) {
                $creater_id = Auth::User()->id;
                $organisation = Auth::User()->org_id;
                $org_name = Organisation::where('id', '=', $organisation)->orderBy('created_at', 'desc')->get();
            } else {
                $org_name = Organisation::where('status', '=', 1)->orderBy('created_at', 'desc')->get();

            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'organization' => $org_name]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function getOrganisationOfHr($orgid)
    {

        try
        {
            $organisation_details = FndOrg::where('id', $orgid)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'org' => $organisation_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
    public function FetchUserallManagers($emp_id)
    {
        try
        {
            $todayDate = Carbon::now()->format('Y-m-d');
            $current_manager = AssignManager::where('emp_id', $emp_id)->where('is_primary', 1)->first();
            if ($current_manager->manager_id > 0) {
                $manager_details = HrEmployee::where('id', $current_manager->manager_id)->first();
                $current_manager['manager_name'] = $manager_details->Full_Code;
                $current_manager['manager_email'] = $manager_details->user_email;
                $current_manager['manager_id'] = $manager_details->id;
            } else {
                $manager_details = HrEmployee::where('id', $emp_id)->first();
                $current_manager['manager_name'] = $manager_details->Full_Code;
                $current_manager['manager_email'] = $manager_details->user_email;
                $current_manager['manager_id'] = $manager_details->id;
            }
            $inactive_manager = AssignManager::where('emp_id', $emp_id)->where('is_primary', 0)->get();
            $inactive_manager->map(function ($item, $key) use ($emp_id) {
                if ($item->manager_id > 0) {
                    $manager_details = HrEmployee::where('id', $item->manager_id)->first();
                    $item['manager_name'] = $manager_details->Full_Code;
                    $item['manager_email'] = $manager_details->user_email;
                    $item['manager_id'] = $manager_details->id;
                } else {
                    $manager_details = HrEmployee::where('id', $emp_id)->first();
                    $item['manager_name'] = $manager_details->Full_Code;
                    $item['manager_email'] = $manager_details->user_email;
                    $item['manager_id'] = $manager_details->id;
                }
            });
            $Active_Projects_ID = ProjectResourceAllocation::where('emp_id', $emp_id)
                ->where('start_date', '<=', $todayDate)
                ->where('end_date', '>=', $todayDate)
                ->orWhere('end_date', null)
                ->where('emp_id', $emp_id)
                ->where('start_date', '<=', $todayDate)
                ->pluck('project_id');
            $Active_Projects_list_id = PmoProject::whereIn('id', $Active_Projects_ID)
                ->where('start_date', '<=', $todayDate)
                ->where('end_date', '>=', $todayDate)
                ->orWhere('end_date', null)
                ->where('start_date', '<=', $todayDate)
                ->whereIn('id', $Active_Projects_ID)
                ->pluck('id');
            $Active_Projects = PmoProject::whereIn('id', $Active_Projects_ID)
                ->where('start_date', '<=', $todayDate)
                ->where('end_date', '>=', $todayDate)
                ->orWhere('end_date', null)
                ->where('start_date', '<=', $todayDate)
                ->whereIn('id', $Active_Projects_ID)->with('manager_details')
                ->get();
            $InActive_Projects_ID = ProjectResourceAllocation::where('emp_id', $emp_id)
                ->pluck('project_id');
            $InActive_Projects = PmoProject::whereNotIn('id', $Active_Projects_list_id)
                ->whereIn('id', $InActive_Projects_ID)->with('manager_details')
                ->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'),
                'current_manager' => $current_manager,
                'inactive_manager' => $inactive_manager,
                'Active_Projects' => $Active_Projects,
                'InActive_Projects' => $InActive_Projects,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchManagersFromOrganisation($emp_id)
    {
        try
        {
            $primary_manager_id = AssignManager::where('emp_id', $emp_id)->where('is_primary', 1)->value('manager_id');
            if ($primary_manager_id > 0) {
                $p_id = $primary_manager_id;
            } else {
                $p_id = $emp_id;
            }
            $checkwhichOrganisation = HrEmployee::where('id', $emp_id)->value('org_id');
            $checkwhichSite = HrEmployee::where('id', $emp_id)->value('site_id');
            $getallemployees = HrEmployee::where('org_id', $checkwhichOrganisation)
                ->where('site_id', $checkwhichSite)->where('id', '!=', $p_id)
                ->where('status', 1)->where('empno', "!=", null)->get();

            $getprimaryemployees = HrEmployee::where('org_id', $checkwhichOrganisation)
                ->where('site_id', $checkwhichSite)
                ->where('status', 1)->where('empno', "!=", null)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'allmanagers' => $getallemployees,
                'primary_managers' => $getprimaryemployees,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
    // public function createReportingManager(Request $request)
    // {
    //     try
    //     {
    //         $todayDate = Carbon::now()->format('Y-m-d');

    //         $checkmanagerid = AssignManager::where('emp_id', $request->emp_id)->where('is_primary' , 1)->first();
    //         if($checkmanagerid->manager_id == $request->manager_id){
    //             return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
    //         }
    //         else{
    //             DB::beginTransaction();
    //             $updateoldmanager = AssignManager::where('emp_id', $request->emp_id)->where('is_primary' , 1)->update([
    //                 'is_primary' => 0,
    //                 'end_date' =>$todayDate
    //             ]);
    //             $createnewmanager = AssignManager::create([
    //                 'emp_id' => $request->emp_id,
    //                 'end_date' => $request->end_date,
    //                 'start_date' => $todayDate,
    //                 'is_primary' => 1,
    //                 'manager_id' => $request->manager_id
    //             ]);
    //             DB::commit();
    //             return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived')]);
    //         }

    //     } catch (\Exception $e) {
    //         return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
    //     }
    // }
    public function createReportingManager(Request $request)
    {
        try
        {

            if ($request->manager_id == 0) {
                $check_it_is_a_manager = HrEmployee::where('id', $request->emp_id)->first();
                $Ismanager = 'false';
                foreach ($check_it_is_a_manager->emprole_name as $role) {
                    if ($role == 'Manager') {
                        $Ismanager = 'true';
                    }
                }
            } else {
                $check_it_is_a_manager = HrEmployee::where('id', $request->manager_id)->first();
                $Ismanager = 'false';
                foreach ($check_it_is_a_manager->emprole_name as $role) {
                    if ($role == 'Manager') {
                        $Ismanager = 'true';
                    }
                }
            }

            if ($Ismanager == 'true') {
                $todayDate = Carbon::now()->format('Y-m-d');
                $manager_id = $request['manager_id'];
                $checkmanagerid = AssignManager::where('emp_id', $request->emp_id)->where('is_primary', 1)->first();

                if ($request->manager_id == 0) {
                    $manager_id = null;
                } else {
                    $manager_id = $request['manager_id'];
                }

                if ($checkmanagerid->manager_id == $manager_id && $checkmanagerid->manager_id != null) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                } else {
                    DB::beginTransaction();
                    $updateoldmanager = AssignManager::where('emp_id', $request->emp_id)->where('is_primary', 1)->update([
                        'is_primary' => 0,
                        'end_date' => $request->end_date,
                    ]);
                    $daysToAdd = 1;
                    $date = Carbon::parse($request->end_date)->addDays($daysToAdd);

                    $createnewmanager = AssignManager::create([
                        'emp_id' => $request->emp_id,
                        // 'end_date' => $request->end_date,
                        'start_date' => $date,
                        'is_primary' => 1,
                        'manager_id' => $manager_id,
                    ]);

                    $manager_name = HrEmployee::where('id', $createnewmanager->manager_id)->first();
                    $JobHistory = JobHistory::where('job_status', 1)->where('emp_id', $request->emp_id)->where('end_date', null)->update([
                        'last_reporting_manager' => $manager_name->Full_Code,
                    ]);

                    DB::commit();
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived')]);

                }
            } else {
                if ($request->manager_id == 0) {
                    return response()->json(['status' => 'NotaManager', 'message' =>
                        ('You are trying to assign yourself as a Manager . Please ensure you are a Manager')]);
                } else {
                    return response()->json(['status' => 'NotaManager', 'message' =>
                        ('You are trying to assign' . " " . $check_it_is_a_manager->salutation . " " .
                            $check_it_is_a_manager->firstname . "" . '(' . "" . $check_it_is_a_manager->empno . "" . ')' . " " .
                            'as a Manager . Please ensure you assign Manager Role to' . " " .
                            $check_it_is_a_manager->salutation . " " . $check_it_is_a_manager->firstname . "" . '(' . "" . $check_it_is_a_manager->empno . "" . ')')]);
                }

            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchUserbyIdinEmpexit($id)
    {
        try {

            $user = HrEmployee::where('id', $id)->with('userdetails', 'addressdetails', 'contactdetails', 'martialstatuslookupdetails', 'bloodgrouplookupdetails', 'employeeRoles.roleDetails',
                'userOrg', 'religionlookupdetails', 'nationalitylookupdetails', 'designationdetails', 'levelidname', 'AssignManger.empnamefetch', 'sitedetails', 'reportingTo.empnamefetch', 'resignationDetails')->first();
            $user_status = User::where('emp_id', $id)->value('status');
            $resource_allocations = ProjectResourceAllocation::where('emp_id', $id)->distinct()->pluck('project_id');
            $last_project_worked = PmoProject::whereIn('id', $resource_allocations)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'user' => $user, 'user_status' => $user_status, 'last_project_worked' => $last_project_worked]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAllActiveUser()
    {
        try {
            $logged_in_employee = Auth::user();

            $usersdata = HrEmployee::with('userOrg')->orderByRaw('-empno ASC')->orderBy('id', 'desc')->with('userdetails', 'employeeRoles.roleDetails')->where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'usersdata' => $usersdata]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

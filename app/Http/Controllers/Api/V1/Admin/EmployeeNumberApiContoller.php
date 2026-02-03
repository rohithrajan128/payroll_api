<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeNumber;
use App\Models\HrEmployee;
use Illuminate\Http\Request;
use Auth;
use Log;

class EmployeeNumberApiContoller extends Controller
{
    //
    public function index()
    {
        try {
            $logged_in_employee = Auth::user();

            $all_employee_number_details = EmployeeNumber::where('org_id', $logged_in_employee->hr_employee->org_id)->orWhere('org_id',null)->where('site_id',  $logged_in_employee->hr_employee->site_id)->orWhere('site_id',null)->where('status',1)->orderBy('created_at','desc')->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_employee_number_details' => $all_employee_number_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function allEmployeeNumber()
    {
        try {
            $user_id=Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id',$user_id)->value('site_id');
            $all_employee_number_details = EmployeeNumber::where('org_id',$org_id)->orWhere('org_id',null)->where('site_id',$site_id)->orWhere('site_id',null)->orderBy('created_at','desc')->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_employee_number_details' => $all_employee_number_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createEmployeeNumber(Request $request)
    {
        try {
            $user_id=Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id',$user_id)->value('site_id');
            if ($request->id > 0) {
            if (EmployeeNumber::where('employee_type', $request->employee_type)->where('id', '!=', $request->id)->where('org_id',$org_id)->where('site_id',$site_id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                EmployeeNumber::where('id', $request->id)->update([
                    'employee_type' => $request->employee_type,
                    'employee_auto_gen_name' => $request->employee_auto_gen_name,
                    'employee_no_limit' => $request->employee_no_limit,
                    'org_id'=>$org_id,
                    'site_id'=>$site_id,
                    'status' => $request->status]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                if (EmployeeNumber::where('employee_type', $request->employee_type)->where('org_id',$org_id)->where('site_id',$site_id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $emplyee_number = EmployeeNumber::create([
                    'employee_type' => $request->employee_type,
                    'org_id'=>$org_id,
                    'site_id'=>$site_id,
                    'employee_auto_gen_name' => $request->employee_auto_gen_name,
                    'employee_no_limit' => $request->employee_no_limit,
                ]);

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'emplyee_number' => $emplyee_number]);
            }
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function editEmployeeNumber(Request $request)
    {
        try {
            $employee_number = EmployeeNumber::where('slug',$request->slug)->first();
            return response(['status' => 'S', 'employee_number' => $employee_number]);
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deleteEmployeeNumber($id)
    {
        try {
            $deleted_employee_no = EmployeeNumber::where('id', $id)->delete();
            return response(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_employee_no' => $deleted_employee_no]);
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function updateEmployeeNumberStatus(Request $request){
        {
            try {
                $employee_number = EmployeeNumber::where('id', $request->id)->first();
                if ($employee_number->status == 1) {
                    $status = EmployeeNumber::where('id', $request->id)->update(['status' => 0]);
                } else {
                    $status = EmployeeNumber::where('id', $request->id)->update(['status' => 1]);
                }
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
            } catch (\Exception $e) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
            }
        }
    }
}

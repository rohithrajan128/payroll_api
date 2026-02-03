<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplyLeave;
use App\Models\LeaveMaster;
use App\Models\LeaveCalculation;
use App\Models\HrEmployee;
use Illuminate\Http\Request;
use Auth;
use DB;
use Log;

class LeaveMasterApiController extends Controller
{
    public function index()
    {
        try {
            $user_id=Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id',$user_id)->value('site_id');
            $leave_rules_data = LeaveMaster::with('maritalStatusLookupValues')
            ->where('org_id',$org_id)
            ->whereJsonContains('site_id',[$site_id])
            ->orWhereNull('org_id','site_id')
            ->orderBy('id', 'DESC')
            ->get();
            
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leave_rules_data' => $leave_rules_data]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
    public function storeLeaveRules(Request $request)
    {
        try {
            $currenttime = date('Y-m-d h:i:s');
        
            if ($request->id > 0) {
                Db::beginTransaction();
                if (LeaveMaster::where('leave_name', $request->leave_name)->where('id', '!=', $request->id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                if ($request->is_leave_encash == 1) {
                    $encashable = $request->min_leave_required_encash;
                } else {
                    $encashable = null;
                }
                if ($request->is_carry_forward == 1) {
                    $accumulation_count = $request->max_accumulation_count;
                } else {
                    $accumulation_count = null;
                }
        
                $update_leave_master_rules = LeaveMaster::where('id', $request->id)->update([
                    'leave_name' => $request->leave_name,
                    'shortname' => $request->shortname,
                    'leave_description' => $request->leave_description,
                    'org_id' => $request->org_id,
                    'applicable_gender' => $request->applicable_gender,
                    'applicable_marital_status' => $request->applicable_marital_status,
                    'min_service_year' => $request->min_service_year,
                    'emp_type' => json_encode($request->emp_type),
                    'designation' => json_encode($request->designation),
                    'no_of_leaves_allowed' => $request->no_of_leaves_allowed,
                    'date_confirmation' => $request->date_confirmation,
                    'max_consecutive_days' => $request->max_consecutive_days,
                    'leave_in_advance' => $request->leave_in_advance,
                    'is_holidays_counted' => $request->is_holidays_counted,
                    'is_special_leave' => $request->is_special_leave,
                    'emp_id' => json_encode($request->emp_id),
                    'department' => json_encode($request->department),
                    'is_proof_required' => $request->is_proof_required,
                    'is_paid_leave' => $request->is_paid_leave,
                    'is_file_upload' => $request->is_file_upload,
                    'leave_calculation_year' => $request->leave_calculation_year,
                    'auto_detect_excess_leave' => $request->auto_detect_excess_leave,
                    'is_carry_forward' => $request->is_carry_forward,
                    'is_leave_encash' => $request->is_leave_encash,
                    'site_id' => json_encode($request->site_id),
                    'max_accumulation_count' => $accumulation_count,
                    'role' => json_encode($request->role),
                    'min_leave_required_encash' => $encashable,
                ]);
                 $leave_master_data = LeaveMaster::where('id', $request->id)->first();
                 
                 if (LeaveCalculation::where('leave_id', $leave_master_data->id)->where('leave_id', '!=', $leave_master_data->id)->count() > 0) {
                     return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                    }
                    $cal_type_exist = LeaveCalculation::where('leave_id', $leave_master_data->id)->first();
                
                if ($cal_type_exist->current_calculation_type_id != $leave_master_data->calculation_type_id) {
                    $cal_type_id = $cal_type_exist->current_calculation_type_id;

                } else {
                    $cal_type_id = $request->current_calculation_type_id;

                }
                $update_leave_calc_setup = LeaveCalculation::where('leave_id', $leave_master_data->id)->update([
                    'org_id' => $request->org_id,
                    'leave_id' => $leave_master_data->id,
                    'current_calculation_type_id' => $cal_type_id,
                    'next_calculation_type_id' => $request->current_calculation_type_id,
                    'effective_year' => $request->effective_year,
                    'effective_date' => $request->effective_date,
                    'effective_end_date' => $request->effective_end_date,
                    'updation_date' => $request->updation_date,
                    'status' => $request->status,
                ]);
                $update_leave_calc_setup = LeaveCalculation::where('id', $request->id)->first();
                DB::Commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'update_leave_master_rules' => $leave_master_data]);
            } else {
                DB::beginTransaction();
             
                if (LeaveMaster::where('leave_name', $request->leave_name)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $store_leave_rules = LeaveMaster::create([
                    'leave_name' => $request->leave_name,
                    'shortname' => $request->shortname,
                    'leave_description' => $request->leave_description,
                    'org_id' => $request->org_id,
                    'applicable_gender' => $request->applicable_gender,
                    'applicable_marital_status' => $request->applicable_marital_status,
                    'min_service_year' => $request->min_service_year,
                    'emp_type' => json_encode($request->emp_type),
                    'designation' => json_encode($request->designation),
                    'no_of_leaves_allowed' => $request->no_of_leaves_allowed,
                    'max_consecutive_days' => $request->max_consecutive_days,
                    'leave_in_advance' => $request->leave_in_advance,
                    'is_holidays_counted' => $request->is_holidays_counted,
                    'is_special_leave' => $request->is_special_leave,
                    'is_proof_required' => $request->is_proof_required,
                    'is_paid_leave' => $request->is_paid_leave,
                    'is_file_upload' => $request->is_file_upload,
                    'auto_detect_excess_leave' => $request->auto_detect_excess_leave,
                    'is_carry_forward' => $request->is_carry_forward,
                    'is_leave_encash' => $request->is_leave_encash,
                    'min_leave_required_encash' => $request->min_leave_required_encash,
                    'max_accumulation_count' => $request->max_accumulation_count,
                    'leave_calculation_year' => $request->leave_calculation_year,
                    'date_confirmation' => $request->date_confirmation,
                    'department' => json_encode($request->department),
                    'emp_id' => json_encode($request->emp_id),
                    'site_id' => json_encode($request->site_id),
                    'role' => json_encode($request->role),
                    'currenttime' => $currenttime,
                ]);


                if (LeaveCalculation::where('leave_id', $request->leave_id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $store_leave_calculation = LeaveCalculation::create([
                    'org_id' => $request->org_id,
                    'leave_id' =>$store_leave_rules->id,
                    'current_calculation_type_id' => $request->current_calculation_type_id,
                    'next_calculation_type_id' => $request->current_calculation_type_id,
                    'effective_year' => $request->effective_year,
                    'effective_date' => $request->effective_date,
                    'effective_end_date' => $request->effective_end_date,
                    'updation_date' => $request->updation_date,
                    'currenttime' => $currenttime,
                ]);
                DB::Commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'leave_rules' => $store_leave_rules]);
            }
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

    public function editLeaveRules(Request $request)
    {
        try {
            $leave_rules_data =LeaveMaster::join('hr_leave_calc_setup','hr_leave_calc_setup.leave_id','=','hr_leave_master.id')->select('hr_leave_master.*','hr_leave_calc_setup.current_calculation_type_id','hr_leave_calc_setup.effective_date','hr_leave_calc_setup.effective_end_date','hr_leave_calc_setup.effective_year')->where('hr_leave_master.slug',$request->slug)->first();
            $all_leave_cal_data = LeaveCalculation::where('leave_id',$leave_rules_data->id)->orderBy('id', 'DESC')->first();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leave_rules_data' => $leave_rules_data,'leave_calculation_data'=>$all_leave_cal_data]);
        } catch (Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deleteLeaveRule($id)
    {
        try {
            $deletes_leave_rule = LeaveMaster::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deletes_leave_rule' => $deletes_leave_rule]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function updateLeaveMasterStatus(Request $request)
    {
        {
       
            try {
                $currenttime = date('Y-m-d h:i:s');
                $leav_master_details = LeaveMaster::where('id', $request->id)->first();
                $apply_leave = ApplyLeave::where('leave_type', $leav_master_details->id)->where('start_date', '>', $currenttime)->first();
                if (isset($apply_leave)) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_availed')]);
                }
                if ($leav_master_details->status == 1) {
                    $status = LeaveMaster::where('id', $request->id)->update(['status' => 0]);
                } else {
                    $status = LeaveMaster::where('id', $request->id)->update(['status' => 1]);
                }
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
            } catch (\Exception $e) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
            }
        }
    }

    public function leaveTypesCalculation()
    {
        try {
            $leave_rules_data = LeaveMaster::whereIn('leave_name', ['Sick Leave', 'Casual Leave', 'Earned Leave'])->orderBy('id', 'DESC')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leave_rules_data' => $leave_rules_data]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
}

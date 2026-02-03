<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialYear;
use App\Models\LeaveCalculation;
use Illuminate\Http\Request;

class LeaveCalculationApiController extends Controller
{
    public function index()
    {
        try {
            $all_leave_cal_data = LeaveCalculation::with('organisationData', 'leaveData', 'currentCalculationTypeLookup', 'nextCalculationTypeLookup')->orderBy('id', 'DESC')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_leave_cal_data' => $all_leave_cal_data]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function storeLeaveRules(Request $request)
    {
        try {
            $currenttime = date('Y-m-d h:i:s');

            if ($request->id > 0) {
                if (LeaveCalculation::where('leave_id', $request->leave_id)->where('id', '!=', $request->id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $cal_type_exist = LeaveCalculation::where('id', $request->id)->first();
                if ($cal_type_exist->current_calculation_type_id != $request->calculation_type_id) {
                    $cal_type_id = $cal_type_exist->current_calculation_type_id;

                } else {
                    $cal_type_id = $request->current_calculation_type_id;

                }
                $update_leave_calc_setup = LeaveCalculation::where('id', $request->id)->update([
                    'org_id' => $request->org_id,
                    'leave_id' => $request->leave_id,
                    'current_calculation_type_id' => $cal_type_id,
                    'next_calculation_type_id' => $request->current_calculation_type_id,
                    'effective_date' => $request->effective_date,
                    'updation_date' => $request->updation_date,
                    'status' => $request->status,
                ]);
                $update_leave_calc_setup = LeaveCalculation::where('id', $request->id)->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'update_leave_calc_setup' => $update_leave_calc_setup]);
            } else {
                if (LeaveCalculation::where('leave_id', $request->leave_id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $store_leave_rules = LeaveCalculation::create([
                    'org_id' => $request->org_id,
                    'leave_id' => $request->leave_id,
                    'current_calculation_type_id' => $request->current_calculation_type_id,
                    'next_calculation_type_id' => $request->current_calculation_type_id,
                    'effective_date' => $request->effective_date,
                    'updation_date' => $request->updation_date,
                    'currenttime' => $currenttime,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'leave_rules' => $store_leave_rules]);
            }
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

    public function editLeaveCalculation(Request $request)
    {
        try {
            $leave_calc_data = LeaveCalculation::where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leave_calc_data' => $leave_calc_data]);
        } catch (Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deleteLeaveCalculation($id)
    {
        try {
            $deletes_leave_calculation = LeaveCalculation::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deletes_leave_calculation' => $deletes_leave_calculation]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function updateLeaveCalculationStatus($id)
    {
        {
            try {
                $leav_master_details = LeaveCalculation::where('id', $id)->first();
                if ($leav_master_details->status == 1) {
                    $status = LeaveCalculation::where('id', $id)->update(['status' => 0]);
                } else {
                    $status = LeaveCalculation::where('id', $id)->update(['status' => 1]);
                }
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
            } catch (\Exception $e) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
            }
        }
    }

    public function fetchFinacialYear()
    {
        try {
            $active_financial_year = FinancialYear::where('current_fiscal', 1)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'active_financial_year' => $active_financial_year]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

}

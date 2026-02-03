<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EpfoAccountDetails;
use Illuminate\Http\Request;

class EmployeeEpfoAccountApiController extends Controller
{
    public function createEpfoAccountDetails(Request $request)
    {
        try {

            $epfo_exist = EpfoAccountDetails::where('epfo_number', $request->epfo_number)->where('id', '!=', $request->id)->where('emp_id', $request->emp_id)->first();
            $uan_exist = EpfoAccountDetails::where('uan', $request->uan)->where('id', '!=', $request->id)->where('emp_id', $request->emp_id)->first();

            if ($uan_exist || $epfo_exist) {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.pf_details_exist')]);
            } else {
                if ($request->id >= 1) {
                    EpfoAccountDetails::where('id', $request->id)->update([
                        'epfo_number' => $request->epfo_number,
                        'uan' => $request->uan,
                        'epfo_joining_date' => $request->epfo_joining_date,
                        'epfo_end_date' => $request->epfo_end_date,
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
                } else {
                    $account_details = EpfoAccountDetails::create([
                        'emp_id' => $request->emp_id,
                        'epfo_number' => $request->epfo_number,
                        'uan' => $request->uan,
                        'epfo_joining_date' => $request->epfo_joining_date,
                        'epfo_end_date' => $request->epfo_end_date,
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'account_details' => $account_details]);
                }
            }

        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function fetchAllEmpEpfoDetails(Request $request)
    {
        try
        {
            $emp_epfo_account_details = EpfoAccountDetails::where('emp_id', $request->user_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_epfo_account_details' => $emp_epfo_account_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function fetchEmpEpfoDetailsById(Request $request)
    {
        try
        {
            $emp_epfo_details_by_id = EpfoAccountDetails::where('id', $request->id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_epfo_details_by_id' => $emp_epfo_details_by_id]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function deleteEpfoAcoountDetails($id)
    {
        try {
            $emp_epfo_details = EpfoAccountDetails::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'emp_epfo_details' => $emp_epfo_details]);

        } catch (Excepption $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
}

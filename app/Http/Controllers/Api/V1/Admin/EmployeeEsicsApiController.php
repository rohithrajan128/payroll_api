<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmpEsicDetails;
use Illuminate\Http\Request;
use Auth;
use Log;

class EmployeeEsicsApiController extends Controller
{
    public function createEmpEsicDetails(Request $request)
    {
        try {
          
            $esic_exist = EmpEsicDetails::where('esic_no', $request->esic_no)->where('id', '!=', $request->id)->first();
            if ($esic_exist) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.pf_details_exist')]);

            } else {

                if ($request->id > 0) {
                    EmpEsicDetails::where('id', $request->id)->update([
                        'esic_no' => $request->esic_no,
                        'date_of_reg_no' => $request->date_of_reg_no,
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
                } else {
                    $emp_esic_details = EmpEsicDetails::create([
                        'emp_id' => $request->emp_id,
                        'esic_no' => $request->esic_no,
                        'date_of_reg_no' => $request->date_of_reg_no,
                        'org_id'=> $request->org_id,
                        'site_id'=> $request->site_id,
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'emp_esic_details' => $emp_esic_details]);
                }
            }
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }

    public function fetchEmpEsicDetailsById(Request $request)
    {
        try
        {
            $emp_esic_details_by_id = EmpEsicDetails::where('id', $request->id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_esic_details_by_id' => $emp_esic_details_by_id]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function deleteEmpEsicDetails($id)
    {
        try {
            $emp_esic_details = EmpEsicDetails::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'emp_esic_details' => $emp_esic_details]);

        } catch (Excepption $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function fetchEmpEsicDetails(Request $request)
    {
        try
        {
         
            $emp_esic_details = EmpEsicDetails::where('emp_id', $request->user_id)->where('org_id',$request->org_id)->where('site_id',$request->site_id)->get();
         
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_esic_data' => $emp_esic_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }

}

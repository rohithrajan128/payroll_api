<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmpProofDetails;
use App\Models\PassportDetails;
use App\Models\EducationDetails;
use App\Models\JobHistory;
use App\Models\VisaDetails;
use Illuminate\Http\Request;
use Log;

class EmployeeProofApiController extends Controller
{
    public function createEmployeeProofDetails(Request $request)
    {
        try
        {


            if ($request->id >= 1) {
          
                $proof_details = EmpProofDetails::where('id', $request->id)->update([
                    'proof_id' => $request->proof_id,
                    'proof_data' => $request->proof_data,
                    'doct_type' => $request->doct_type,
                    'id_type' => $request->id_type,
                    'issue_date' => $request->issue_date,
                    'expiry_date' => $request->expiry_date,
                    'description' => $request->description,
                ]);
                if ($request->check_proof_type == 'passport') {
                    PassportDetails::where('id', $request->check_proof_type_id)->update([
                        'passport_no' => $request->proof_data,
                        // 'doct_type' => $request->doct_type,
                        'date_of_issue' => $request->issue_date,
                        'date_of_expiry' => $request->expiry_date,
                        'issue_date' => $request->date_of_issue,
                        'expiry_date' => $request->date_of_expiry,
                    ]);
                } else if ($request->check_proof_type=='education') {
                    EducationDetails::where('id', $request->check_proof_type_id)->update([
                        // 'doct_type' => $request->doct_type,
                        'enrolment_no' => $request->proof_data,
                    ]);
                }else if($request->check_proof_type == 'Visa'){
                    VisaDetails::where('id', $request->check_proof_type_id)->update([
                        'visa_no' => $request->proof_data,
                        // 'doct_type' => $request->doct_type,
                        'date_of_issue' => $request->issue_date,
                        'date_of_expiry' => $request->expiry_date,
                    ]);
                }else if($request->check_proof_type == 'jobhistory'){
                    JobHistory::where('id', $request->check_proof_type_id)->update([
                
                        // 'doct_type' => $request->doct_type,
                        'proof_data' =>  $request->proof_data,
                        'proof_id' =>$request->proof_id,
                    ]);
                }
                $update_employee_proof_details = EmpProofDetails::where('id', $request->id)->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'update_employee_proof_details' => $update_employee_proof_details]);
            } else {
                $proof_details = EmpProofDetails::create([
                    'emp_id' => $request->emp_id,
                    'proof_id' => $request->proof_id,
                    'proof_data' => $request->proof_data,
                    'doct_type' => $request->doct_type,
                    'id_type' => $request->id_type,
                    'issue_date' => $request->issue_date,
                    'expiry_date' => $request->expiry_date,
                    'description' => $request->description,
                ]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'proof_details' => $proof_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchEmpProofDetailsById(Request $request)
    {
        try
        {
            $emp_proof_details = EmpProofDetails::where('id', $request->id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_proof_details' => $emp_proof_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }

    public function deleteProofDetails($id)
    {
        try
        {
            $emp_proof_details = EmpProofDetails::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function fetchEmpProofDetails(Request $request)
    {
        try
        {
            $emp_proof_details = EmpProofDetails::with('proofIdDetails')->where('emp_id', $request->user_id)->orderBy('created_at','desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_proof_details' => $emp_proof_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }

}

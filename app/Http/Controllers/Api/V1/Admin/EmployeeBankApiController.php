<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankDetails;
use Illuminate\Http\Request;
use Log;
class EmployeeBankApiController extends Controller
{
    public function index(Request $request)
    {
        try
        {
            $bank_details = BankDetails::orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'bank_details' => $bank_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createBankDetails(Request $request)
    {
        try
        {
            $Acc_Exist = BankDetails::where('account_no',$request->account_no)->where('id','!=',$request->id)->first();
        if($Acc_Exist){
            return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.acc_no_exist')]);
        }
        else{
            if ($request->id >= 1) {
                $bank_detail = BankDetails::where('id', $request->id)->update([
                    'account_type_id' => $request->account_type_id,
                    'bank_name' => $request->bank_name,
                    'ifsc_code' => $request->ifsc_code,
                    'name_as_per_bank_records' => $request->name_as_per_bank_records,
                    'account_no' => $request->account_no,
                    'branch_name' => $request->branch_name,
                ]);
                $update_employee_bank_details = BankDetails::where('id', $request->id)->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'updated_emp_bank_details' => $update_employee_bank_details]);
            } 
            else {
                $bank_detail = BankDetails::create([
                    'emp_id' => $request->emp_id,
                    'account_type_id' => $request->account_type_id,
                    'bank_name' => $request->bank_name,
                    'ifsc_code' => $request->ifsc_code,
                    'name_as_per_bank_records' => $request->name_as_per_bank_records,
                    'account_no' => $request->account_no,
                    'branch_name' => $request->branch_name,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'bank_detail' => $bank_detail]);
            }
        }
           
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchBankDetails(Request $request)
    {
        try
        {
            $emp_bank_details = BankDetails::with('accountTypeDetails')->where('emp_id', $request->user_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_bank_details' => $emp_bank_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function fetchEmpBankDetailsById(Request $request)
    {
        try
        {
            $emp_bank_details = BankDetails::where('id', $request->id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_bank_details' => $emp_bank_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function deleteBankDetails($id)
    {
        try
        {
            $emp_bank_details = BankDetails::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
}

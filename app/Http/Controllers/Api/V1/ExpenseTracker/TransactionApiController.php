<?php

namespace App\Http\Controllers\Api\V1\ExpenseTracker;

use App\Http\Controllers\Controller;
use App\Models\ExpenseTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Log;

class TransactionApiController extends Controller
{
    public function createTransaction(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            if ($request->id > 0) {
                $transaction_details = ExpenseTransaction::where('id', $request->id)->update([
                    'categories_id' => $request->categories_id,
                    'amount' => $request->amount,
                    'transaction_date' => $request->transaction_date,
                    'transactions_description' => $request->transactions_description,
                    'transactions_image' => $request->transactions_image,
                    'json_image' => json_encode($request->json_image)

                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);

            } else {

                $transaction_details = ExpenseTransaction::create([
                    'emp_id' => $logged_in_employee->hr_employee->id,
                    'org_id' => $logged_in_employee->hr_employee->org_id,
                    'site_id' => $logged_in_employee->hr_employee->site_id,
                    'categories_id' => $request->categories_id,
                    'amount' => $request->amount,
                    'transaction_date' => $request->transaction_date,
                    'transactions_description' => $request->transactions_description,
                    'transactions_image' => $request->transactions_image,
                    'json_image' => json_encode($request->json_image)


                ]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'transaction_details' => $transaction_details]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);

        }
    }
    public function fetchTransactionData()
    {
        try {
            $logged_in_employee = Auth::user();

            $transaction_details = ExpenseTransaction::with('categories_datails')->where('emp_id', $logged_in_employee->hr_employee->id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'transaction_details' => $transaction_details]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);

        }
    }

    public function fetchTransactionBySlug(Request $request)
    {
        try {
            $transaction_details = ExpenseTransaction::where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'transaction_details' => $transaction_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);

        }
    }
    public function deleteTransaction(Request $request)
    {
        try {
            Log::info("delete for transaction details eill ");
            Log::info($request);
           $transaction_delete_data= ExpenseTransaction::where('id', $request->id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), '$transaction_delete_data' => $transaction_delete_data]);
            Log::info("delete for transaction details eill ");
            Log::info($transaction_delete_data);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }

    }
    public function transactionExcelData(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
           $transaction_excel_date= ExpenseTransaction::join('categories','categories_id','categories.id')->whereBetween('transaction_date', [carbon::parse($request->start_date),carbon::parse($request->end_date)])->where('expense_transaction.emp_id',$logged_in_employee->hr_employee->id)->select('expense_transaction.*','categories.longname')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.download_successfully'), 'transaction_excel_data' => $transaction_excel_date]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }

    }
}

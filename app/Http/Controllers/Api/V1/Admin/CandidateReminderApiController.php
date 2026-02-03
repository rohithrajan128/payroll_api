<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateReminderApiController extends Controller
{
    //
    public function index()
    {
        try {
            $candidate_remainder_details = CandidateReminder::orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candidate_remainder_details' => $candidate_remainder_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }
    public function storeReminderDetails(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            if ($request->id > 0) {
                CandidateReminder::where('id', $request->id)->update([
                    'title' => $request->title,
                    'description' => $request->description,
                    'remainder_date' => $request->remainder_date,
                    'remainder_time' => $request->remainder_time,
                    'status' => $request->status,
                    'created_by' => $logged_in_employee->hr_employee->id,
                    'updated_by' => $logged_in_employee->hr_employee->id,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                $create_remainder = CandidateReminder::create([
                    'candidate_id' => $request->candidate_id,
                    'title' => $request->title,
                    'description' => $request->description,
                    'remainder_date' => $request->remainder_date,
                    'remainder_time' => $request->remainder_time,
                    'created_by' => $logged_in_employee->hr_employee->id,
                    'updated_by' => $logged_in_employee->hr_employee->id,
                ]);
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'create_remainder' => $create_remainder]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function fetchReminderBySlug(Request $request)
    {
        try {
            $remainder_data = CandidateReminder::where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'remainder_data' => $remainder_data]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

}

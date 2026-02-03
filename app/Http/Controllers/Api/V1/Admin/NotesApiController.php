<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Log;

class NotesApiController extends Controller
{
    public function index()
    {
        try {
            $notes_details = Notes::orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'notes' => $notes_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function createNotes(Request $request)
    {

        try {
            $logged_in_employee = Auth::user();
            $validator = Validator::make($request->all(), [
                'description' => 'required',
            ]);
            if ($request->id > 0) {
                $update_notes = Notes::where('id', $request->id)
                ->update([
                    'description' => $request->description,
                    'updated_by' => $logged_in_employee->hr_employee->id,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'update_notes' => $update_notes]);
            } else {
                $job_id=null;
                if ($request->job_id) {
                    $job_id = $request->job_id;
                }
                $add_notes = Notes::create([
                    'notes_by' => $logged_in_employee->hr_employee->id,
                    'candidate_id' => $request->candidate_id,
                    'description' => $request->description,
                    'job_id' => $job_id,
                    'created_by' => $logged_in_employee->hr_employee->id,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'add_notes' => $add_notes]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function deleteNotes(Request $request)
    {
        try
        {
            $id = $request->id;
            $delete_notes = Notes::where('id', $id)->first()->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'notes' => $delete_notes]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchSavedNotes(Request $request)
    {
        try {
            if ($request->linked_user_id == '0') {
                $caniddate_id = null;
            } else {
                $caniddate_id = $request->linked_user_id;
            }
            $savednotes = Notes::where('notes_by', $request->notes_by)->where('linked_user_id', $caniddate_id)->where('job_id', null)->orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'savednotes' => $savednotes]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchNotessByJobId(Request $request)
    {
        try {
            $savednotes = Notes::where('notes_by', $request->notes_by)->where('linked_user_id', $request->linked_user_id)->where('job_id', $request->job_id)->orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'savednotes' => $savednotes]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchNotesCandidateId(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            $job_id = null;
            if ($request->job_id) {
                $job_id = $request->job_id;
            }
            $savednotes = Notes::join('hr_employee','notes_by','=','hr_employee.id')->where('notes_by', $logged_in_employee->hr_employee->id)->where('candidate_id', $request->candidate_id)->where('job_id', $job_id)->orderBy('updated_at', 'desc')->select('notes.*','hr_employee.firstname','hr_employee.lastname')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'savednotes' => $savednotes]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

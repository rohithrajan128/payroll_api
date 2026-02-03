<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationDetails;
use App\Models\EmpProofDetails;
use App\Models\LookUp;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class EducationDetailsApiController extends Controller
{
    /**
     * @function: to edit menu details.
     *
     * @author: Rohith R
     *
     * @created-on: 19 Dec, 2022
     *z
     * @updated-on: N/A
     */
    public function createEducationDetails(Request $request)
    {
        try {
            if ($request->id == '0') {
                DB::beginTransaction();
                $EducationDetails = EducationDetails::create([
                    'emp_id' => $request->emp_id,
                    'type_id' => $request->type_id,
                    'program' => $request->program,
                    'institute_name' => $request->institute_name,
                    'university_name' => $request->university_name,
                    'subject_major' => $request->subject_major,
                    'enrolment_no' => $request->enrolment_no,
                    'created_by' => Auth::user()->id,
                    'year_of_enrolment' => $request->year_of_enrolment,
                    'year_of_passing' => $request->year_of_passing,
                    'comments' => $request->comments,
                    'class_obtained' => $request->class_obtained,
                    // 'doct_type' => $request->doct_type,
                ]);
                if ($request->doct_type) {

                    $lookup = LookUp::where('id', $request->type_id)->value('shortname');
                    $document_upload = EmpProofDetails::create([
                        'emp_id' => $request->emp_id,
                        'proof_id' => $lookup,
                        'proof_data' => $request->enrolment_no,
                        'doct_type' => $request->doct_type,
                        'check_proof_type_id' => $EducationDetails->id,
                        'check_proof_type' => 'education',

                    ]);
                }
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.eduregsuccess'), 'EducationDetails' => $EducationDetails]);
            } else {
                DB::beginTransaction();
                $EducationDetails = EducationDetails::find($request->id);
             
                // $EducationDetails->emp_id = $request->emp_id;
                // $EducationDetails->type_id = $request->type_id;
                $EducationDetails->program = $request->program;
                $EducationDetails->institute_name = $request->institute_name;
                $EducationDetails->university_name = $request->university_name;
                $EducationDetails->subject_major = $request->subject_major;
                $EducationDetails->enrolment_no = $request->enrolment_no;
                $EducationDetails->year_of_enrolment = $request->year_of_enrolment;
                $EducationDetails->year_of_passing = $request->year_of_passing;
                $EducationDetails->comments = $request->comments;
                $EducationDetails->updated_by = Auth::user()->id;
                $EducationDetails->class_obtained = $request->class_obtained;
                $EducationDetails->start_date = $request->start_date;
                $EducationDetails->end_date = $request->end_date;
                $EducationDetails->grade = $request->grade;
                $EducationDetails->modifiable = $request->modifiable;
                $EducationDetails->deleted = $request->deleted;
                $EducationDetails->source = $request->source;
                // $EducationDetails->doct_type = $request->doct_type;
                $EducationDetails->attribute1 = $request->attribute1;
                $EducationDetails->attribute2 = $request->attribute2;
                $EducationDetails->attribute3 = $request->attribute3;
                $EducationDetails->attribute4 = $request->attribute4;
                $EducationDetails->attribute5 = $request->attribute5;
                $EducationDetails->status = $request->status;
                $EducationDetails->save();
                if ($request->doct_type) {
                    $lookup = LookUp::where('id', $request->type_id)->value('shortname');
                    if (EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id', $lookup)->exists()) {
                   $document_upload = EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id', $lookup)->update([
                            'proof_id' => $lookup,
                            'proof_data' => $request->enrolment_no,
                            'doct_type' => $request->doct_type,
                        ]);
                    } else {
                        $lookup = LookUp::where('id', $request->type_id)->value('shortname');
                        $document_upload = EmpProofDetails::create([
                            'emp_id' => $request->emp_id,
                            'proof_id' => $lookup,
                            'proof_data' => $request->enrolment_no,
                            'doct_type' => $request->doct_type,
                            'check_proof_type_id' => $EducationDetails->id,
                            'check_proof_type' => 'education',

                        ]);
                    }
                }
                DB::commit();

                return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'updated_data' => $EducationDetails]);
            }
        } catch (\Exception $e) {
            DB::Rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function deleteEducationDetails($id)
    {
        try {
            $data = EducationDetails::where('id', $id)->delete();
            $document_delte = EmpProofDetails::where('check_proof_type_id', $id)->where('check_proof_type','education')->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchEducation($id)
    {
        try {
            $EducationDetails = EducationDetails::where('emp_id', $id)->with('Educationcoursetype', 'Educationprogramtype', 'Educationclass','Downloaddocument')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getedu'), 'data' => $EducationDetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchEditEducation(Request $request)
    {

        try {
            if (EmpProofDetails::where('check_proof_type_id', $request->id)->where('check_proof_type','education')->exists()) {

                $EducationDetails = EducationDetails::join('hr_emp_proof', 'hr_employee_edu_details.emp_id', '=', 'hr_emp_proof.emp_id')->where('hr_emp_proof.check_proof_type_id', '=', $request->id)->where('hr_employee_edu_details.id', $request->id)->where('check_proof_type', 'education')->select('hr_employee_edu_details.*', 'hr_emp_proof.doct_type')->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.getedu'), 'data' => $EducationDetails]);
            } else {
                $EducationDetails = EducationDetails::where('id', $request->id)->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.getedu'), 'data' => $EducationDetails]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function courseExistenceCheck(Request $request)
    {
        $emp_id = $request->empid;
        $type_id = $request->typeid;
        try {
            $courseCheck = EducationDetails::where('emp_id', $emp_id)->where('type_id', $type_id)->with('Educationcoursetype')->first();
            $course = $courseCheck->Educationcoursetype->longname;
            if (($course == 'Higher Secondary') || ($course == 'High School')) {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.courseexistalready')]);
            } else {
                return response()->json(['status' => 'S']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }

}

<?php
namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssignManager;
use App\Models\EmpProofDetails;
use App\Models\HrEmployee;
use App\Models\JobHistory;
use App\Models\LookUp;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class JobHistoryApiController extends Controller
{
    /**
     * @function: to edit menu details.
     *
     * @author: Rohith R
     *
     * @created-on: 19 Dec, 2022type
     *
     * @updated-on: N/A
     */
    public function createJobHistory(Request $request)
    {
        try {

            $lookup_type_name = LookUp::where('id', $request->type_id)->value('shortname');
            $check_date_ovarlap = JobHistory::where('emp_id', $request->emp_id)->whereDate('end_date', '>', $request->start_date)->first();
            if ($check_date_ovarlap && $lookup_type_name == 'Full Time') {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.date_overlapping')]);
            } else {
                if ($request->id == '0') {
                    DB::beginTransaction();
                    $JobHistory = JobHistory::create([
                        'emp_id' => $request->emp_id,
                        'type_id' => $request->type_id,
                        'emp_status' => $request->emp_status,
                        'employer_name' => $request->employer_name,
                        'start_date' => $request->start_date,
                        'end_date' => $request->end_date,
                        'designation' => $request->designation,
                        'ctc' => $request->ctc,
                        'reason_for_leaving' => $request->reason_for_leaving,
                        'last_reporting_manager' => $request->last_reporting_manager,
                        'previous_emp_id' => $request->previous_emp_id,
                        'job_location' => $request->job_location,
                        'reporting_manager_designation' => $request->reporting_manager_designation,
                        'last_manager_email' => $request->last_manager_email,
                        'exit_formality_status' => $request->exit_formality_status,
                        'reason_exit_pending' => $request->reason_exit_pending,
                        'notice_period_status' => $request->notice_period_status,
                        'reason_for_pending_notice' => $request->reason_for_pending_notice,
                        'hr_name' => $request->hr_name,
                        'hr_email' => $request->hr_email,
                        'hr_contact' => $request->hr_contact,
                        'employer_email' => $request->employer_email,
                        'employer_website' => $request->employer_website,
                        'employer_phone' => $request->employer_phone,
                        'comments' => $request->comments,
                        'created_by' => Auth::user()->id,
                    ]);

                    // foreach ($request['addmorereferences'] as $reference_item) {
                    //     $ref_name = HrEmployeeReferences::create([
                    //         'user_emp_id' => $request->emp_id,
                    //         'job_history_id' => $JobHistory->id,
                    //         'name' => $reference_item['name'],
                    //         'position' => $reference_item['position'],
                    //         'organisation' => $request->employer_name,
                    //         'contact_no' => $reference_item['contact_no'],
                    //         'email' => $reference_item['email'],
                    //         'created_by' => Auth::user()->id,
                    //     ]);
                    // }

                    if ($request->doct_type) {
                        $document_upload = EmpProofDetails::create([
                            'emp_id' => $request->emp_id,
                            'proof_id' => $request->employer_name,
                            'proof_data' => $request->designation,
                            'doct_type' => $request->doct_type,
                            'check_proof_type_id' => $JobHistory->id,
                            'check_proof_type' => 'jobhistory',

                        ]);

                    }
                    DB::commit();

                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'JobHistory' => $JobHistory]);
                } else {
                    DB::beginTransaction();
                    $JobHistory = JobHistory::find($request->id);
                    $JobHistory->emp_id = $request->emp_id;
                    $JobHistory->type_id = $request->type_id;
                    $JobHistory->emp_status = $request->emp_status;
                    $JobHistory->employer_name = $request->employer_name;
                    $JobHistory->start_date = $request->start_date;
                    $JobHistory->end_date = $request->end_date;
                    $JobHistory->designation = $request->designation;
                    $JobHistory->reason_for_leaving = $request->reason_for_leaving;
                    $JobHistory->last_reporting_manager = $request->last_reporting_manager;
                    $JobHistory->ctc = $request->ctc;
                    $JobHistory->previous_emp_id = $request->previous_emp_id;
                    $JobHistory->job_location = $request->job_location;
                    $JobHistory->reporting_manager_designation = $request->reporting_manager_designation;
                    $JobHistory->last_manager_email = $request->last_manager_email;
                    $JobHistory->exit_formality_status = $request->exit_formality_status;
                    $JobHistory->reason_exit_pending = $request->reason_exit_pending;
                    $JobHistory->notice_period_status = $request->notice_period_status;
                    $JobHistory->reason_for_pending_notice = $request->reason_for_pending_notice;
                    $JobHistory->hr_name = $request->hr_name;
                    $JobHistory->hr_email = $request->hr_email;
                    $JobHistory->hr_contact = $request->hr_contact;

                    $JobHistory->employer_email = $request->employer_email;
                    $JobHistory->employer_website = $request->employer_website;
                    $JobHistory->employer_phone = $request->employer_phone;
                    $JobHistory->comments = $request->comments;
                    $JobHistory->updated_by == Auth::user()->id;
                    $JobHistory->save();
                    $required_ids = [];
                    $n = 0;
                    // foreach ($request['addmorereferences'] as $reference_item) {
                    //     // if (EmpDesignation::where('designation', $designation_item['designation'])->count() > 0 && $designation_item) {
                    //     //     return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                    //     // }
                    //     if ($reference_item['id'] > 0) {
                    //         //update

                    //         $update_level = HrEmployeeReferences::where('id', $reference_item['id'])
                    //             ->update([
                    //                 'user_emp_id' => $request->emp_id,
                    //                 'name' => $reference_item['name'],
                    //                 'position' => $reference_item['position'],
                    //                 'organisation' => $request->employer_name,
                    //                 'contact_no' => $reference_item['contact_no'],
                    //                 'email' => $reference_item['email'],
                    //                 'created_by' => Auth::user()->id,
                    //             ]);
                    //         $required_ids[$n] = $reference_item['id'];
                    //         $n++;

                    //     } elseif ($reference_item['id'] == 0) {
                    //         //create

                    //         $ref_detail = HrEmployeeReferences::create([
                    //             'user_emp_id' => $request->emp_id,
                    //             'job_history_id' => $JobHistory->id,
                    //             'name' => $reference_item['name'],
                    //             'position' => $reference_item['position'],
                    //             'organisation' => $request->employer_name,
                    //             'contact_no' => $reference_item['contact_no'],
                    //             'email' => $reference_item['email'],
                    //             'created_by' => Auth::user()->id,
                    //         ]);
                    //         $required_ids[$n] = $ref_detail->id;
                    //         $n++;
                    //     }
                    // }

                    if ($request->doct_type) {
                        if (EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id', $request->employer_name)->where('check_proof_type', 'jobhistory')->where('check_proof_type_id', $request->id)->exists()) {
                            $document_upload = EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id', $request->employer_name)->where('check_proof_type', 'jobhistory')->update([
                                'emp_id' => $request->emp_id,
                                'proof_id' => $request->employer_name,
                                'proof_data' => $request->designation,
                                'doct_type' => $request->doct_type,

                            ]);
                        } else {
                            $document_upload = EmpProofDetails::create([
                                'emp_id' => $request->emp_id,
                                'proof_id' => $request->employer_name,
                                'proof_data' => $request->designation,
                                'doct_type' => $request->doct_type,
                                'check_proof_type_id' => $JobHistory->id,
                                'check_proof_type' => 'jobhistory',

                            ]);

                        }
                    }
                }

                // $child_items = HrEmployeeReferences::where('job_history_id', $JobHistory->id)->whereNotIn('id', $required_ids)->delete();

                DB::commit();

                return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'JobHistory' => $JobHistory]);
            }

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreatejob'), 'errordata' => $e->getmessage()]);
        }
    }

    public function deleteJobHistory($id)
    {
        try {
            $data = JobHistory::where('id', $id)->delete();
            $document_delte = EmpProofDetails::where('check_proof_type_id', $id)->where('check_proof_type', 'jobhistory')->delete();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeljob'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchJobHistory($id)
    {
        try {
            $JobHistory = JobHistory::where('emp_id', $id)->where('job_status', null)->with('jobHistoryEmployeeType', 'jobHistoryEmployeeStatusType')->orderBy('created_at', 'ASC')->get(); //previous

            $current_job = JobHistory::where('emp_id', $id)->where('job_status', 1)->with('jobHistoryEmployeeType', 'jobHistoryEmployeeStatusType')
                ->with('managerdetails.empnamefetch')
                ->orderBy('created_at', 'desc')->get();

            $current_job_details = JobHistory::where('emp_id', $id)->where('job_status', 1)->with('jobHistoryEmployeeType', 'jobHistoryEmployeeStatusType')->orderBy('created_at', 'desc')->get();

            $manager_details = AssignManager::where('emp_id', $id)->with(['manager_details' => function ($query) {
                $query->select('id', 'firstname', 'middlename', 'lastname', 'empno','Joining_date');
            }])->select('manager_id', 'start_date', 'end_date', 'is_primary')->get();
            $manager_details = $manager_details->map(function ($item, $key) use ($id) {
                if ($item->manager_id == null) {
                    $employee_details = HrEmployee::where('id', $id)->select('id', 'firstname', 'middlename', 'lastname', 'empno','Joining_date')->first();
                    $item['manager_data'] = $employee_details;
                    // Log::info($manager_data);
                    // $item->manager_details = $manager_data;
                    $startDate = Carbon::parse($item->manager_data->Joining_date);
                    $endDate = Carbon::now();
                    
                    $diffInYears = $startDate->diffInYears($endDate);
                    $diffInMonths = $startDate->diffInMonths($endDate) % 12;
                    $total_experience=$diffInYears.  " ". "Years".  " ".$diffInMonths." Months" ;
                    $item["total_experience"] = $total_experience;
                    Log::info($diffInYears.  " ". "Years".  " ".$diffInMonths." Months" );

                    // echo "Years: " . $diffInYears . ", Months: " . $diffInMonths;
                }
                else{
                    $startDate = Carbon::parse($item->manager_details->Joining_date);
                    $endDate = Carbon::now();
                    
                    $diffInYears = $startDate->diffInYears($endDate);
                    $diffInMonths = $startDate->diffInMonths($endDate) % 12;
                    $total_experience=$diffInYears.  " ". "Years".  " ".$diffInMonths." Months" ;
                    $item["total_experience"] = $total_experience;
                    Log::info($item);
                }
                return $item;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getjob'), 'data' => $JobHistory, 'current_job' => $current_job, 'manager_details' => $manager_details, 'current_job_details' => $current_job_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failgetjob'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchEditJobHistory(Request $request)
    {
        try {

            if (EmpProofDetails::where('check_proof_type_id', $request->id)->where('check_proof_type', 'jobhistory')->exists()) {
                $JobHistory = JobHistory::join('hr_emp_proof', 'hr_emp_job_history.emp_id', 'hr_emp_proof.emp_id')->where('hr_emp_proof.check_proof_type_id', '=', $request->id)->where('check_proof_type', 'jobhistory')->where('hr_emp_job_history.id', $request->id)->Select('hr_emp_job_history.*', 'hr_emp_proof.doct_type')->first();

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.getjob'), 'data' => $JobHistory]);
            } else {
                $JobHistory = JobHistory::where('id', $request->id)->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.getjob'), 'data' => $JobHistory]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failgetjob'), 'errordata' => $e->getmessage()]);
        }
    }
    public function previousJobHistory($emp_id)
    {
        try {
            $JobHistory = JobHistory::where('emp_id', $emp_id)->where('job_status', 1)->where('end_date', null)->first();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getjob'), 'JobHistory' => $JobHistory]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failgetjob'), 'errordata' => $e->getmessage()]);
        }
    }
}

<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateAppliedJobs;
use App\Models\CandidateDocuments;
use App\Models\CandidateInterviewComments;
use App\Models\RecruitmentAudits;
use App\Models\RecruitmentJob;
use App\Models\ScheduleInterview;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class ScheduleInterviewApiController extends Controller
{
    //
    public function index(Request $request)
    {
        try {
            // 'fetchCandidateName','fetchInterviewtype','fetchJobDetails'
            $logged_in_employee = Auth::user();
            if ($request->interview_status != 'Others') {
                Log::info($request);
                $candiate_interview_details = ScheduleInterview::with('fetchCandidateComments')->where('interview_status', $request->interview_status)->leftJoin('candidate_docs', 'candiate_schedule_interview.id', '=', 'candidate_docs.interview_id')->with(['fetchInterviewName' => function ($query) {
                    $query->select('id', 'empno', 'firstname', 'lastname');
                }])->with(['fetchCandidateName' => function ($query) {
                    $query->select('id', 'name', 'email', 'current_ctc', 'expected_ctc', 'notice_period', 'total_experience', 'total_experience_months', 'slug');
                }])->with(['fetchJobDetails' => function ($query) {
                    $query->select('id', 'job_title');

                }])->where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->orderBy('updated_at', 'desc')->select('candiate_schedule_interview.*', 'candidate_docs.file_url')->get();
            } else {
                Log::info($request);
                $candiate_interview_details = ScheduleInterview::whereNotIn('interview_status', ['Interview Scheduled', 'Shortlist', 'Schedule Next Round', 'On Hold', 'Hired', 'Rejected'])->leftJoin('candidate_docs', 'candiate_schedule_interview.id', '=', 'candidate_docs.interview_id')->with(['fetchInterviewName' => function ($query) {
                    $query->select('id', 'empno', 'firstname', 'lastname');
                }])->with(['fetchCandidateName' => function ($query) {
                    $query->select('id', 'name', 'email', 'current_ctc', 'current_ctc', 'notice_period', 'total_experience', 'total_experience_months', 'slug');
                }])->with(['fetchJobDetails' => function ($query) {
                    $query->select('id', 'job_title');

                }])->where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->orderBy('updated_at', 'desc')->select('candiate_schedule_interview.*', 'candidate_docs.file_url')->get();
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candiate_interview_details' => $candiate_interview_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createScheduleInterview(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            if ($request->is_client_interview == false) {
                $request['is_client_interview'] = 0;
                $request['client_name'] = null;
            } else if ($request->is_client_interview == true) {
                $request['is_client_interview'] = 1;
                // $request['interviewer_id'] = null;
            }
            if ($request->id > 0) {
                ScheduleInterview::where('id', $request->id)->update([
                    'job_id' => $request->job_id,
                    'candidate_id' => $request->candidate_id,
                    'org_id' => $logged_in_employee->hr_employee->org_id,
                    'site_id' => $logged_in_employee->hr_employee->site_id,
                    'interview_date' => $request->interview_date,
                    'interview_time' => $request->interview_time,
                    'interview_type' => $request->interview_type,
                    'interview_format' => $request->interview_format,
                    'interview_duration' => $request->interview_duration,
                    'interviewer_id' => $request->interviewer_id,
                    'is_client_interview' => $request->is_client_interview,
                    'client_name' => $request->client_name,
                    'interview_status' => $request->interview_status,
                    'refered_by' => $request->refered_by,
                    'comments' => $request->comments,
                    'created_by' => $logged_in_employee->hr_employee->id,
                    'updated_by' => $logged_in_employee->hr_employee->id,
                ]);

                if (CandidateDocuments::where('interview_id', $request->id)->exists()) {
                    CandidateDocuments::where('interview_id', $request->id)->update([
                        'filename' => $request->filename,
                        'file_url' => $request->file_url,
                        'mimetype' => $request->mimetype,
                        'created_by' => $logged_in_employee->hr_employee->id,
                        'updated_by' => $logged_in_employee->hr_employee->id,
                    ]);
                } else {
                    CandidateDocuments::create([
                        'interview_id' => $request->id,
                        'filename' => $request->filename,
                        'file_url' => $request->file_url,
                        'mimetype' => $request->mimetype,
                        'created_by' => $logged_in_employee->hr_employee->id,
                        'updated_by' => $logged_in_employee->hr_employee->id,
                    ]);
                }

                RecruitmentAudits::create([
                    'candidate_id' => $request->candidate_id,
                    'candidate_recruitment_status' => $request->interview_status,
                    'created_by' => $logged_in_employee->hr_employee->id,
                    'updated_by' => $logged_in_employee->hr_employee->id,

                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);

            } else {
                DB::beginTransaction();
                if (ScheduleInterview::where('candidate_id', $request->candidate_id)->where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->where('interview_date', $request->interview_date)->where('interview_time', $request->interview_time)->where('interview_status', 'Rejected')->exists()) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.candidate_scheduled_error')]);

                }
                if (CandidateAppliedJobs::where('candidate_id', $request->candidate_id)->where('position_applied_for', $request->job_id)->where('job_status', 'Rejected')->exists()) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.rejected_error')]);
                }
                $interview_details = ScheduleInterview::create([
                    'job_id' => $request->job_id,
                    'candidate_id' => $request->candidate_id,
                    'org_id' => $logged_in_employee->hr_employee->org_id,
                    'site_id' => $logged_in_employee->hr_employee->site_id,
                    'interview_date' => $request->interview_date,
                    'interview_time' => $request->interview_time,
                    'interview_type' => $request->interview_type,
                    'interviewer_id' => $request->interviewer_id,
                    'is_client_interview' => $request->is_client_interview,
                    'refered_by' => $request->refered_by,
                    'client_name' => $request->client_name,
                    'interview_format' => $request->interview_format,
                    'interview_duration' => $request->interview_duration,
                    'interview_status' => 'Interview Scheduled',
                    'comments' => $request->comments,
                    'created_by' => $logged_in_employee->hr_employee->id,
                    // 'updated_by' => $logged_in_employee->hr_employee->id,
                ]);

                if (!CandidateAppliedJobs::where('candidate_id', $request->candidate_id)->where('position_applied_for', $request->job_id)->exists()) {

                    CandidateAppliedJobs::Create([
                        'candidate_id' => $request->candidate_id,
                        'position_applied_for' => $request->job_id,
                        'job_status' => 'Interview Scheduled',

                    ]);
                } else {

                    CandidateAppliedJobs::where('candidate_id', $request->candidate_id)->where('position_applied_for', $request->job_id)->Update([

                        'job_status' => 'Interview Scheduled',

                    ]);
                }
                if ($request->file_url) {
                    CandidateDocuments::create([
                        'candidate_id' => $recruite_candidate_details->id,
                        'filename' => $request->filename,
                        'file_url' => $request->file_url,
                        'mimetype' => $request->mimetype,
                        'created_by' => $logged_in_employee->hr_employee->id,
                        'updated_by' => $logged_in_employee->hr_employee->id,
                    ]);
                }

                RecruitmentAudits::create([
                    'candidate_id' => $request->candidate_id,
                    'candidate_recruitment_status' => $request->interview_status,
                    'created_by' => $logged_in_employee->hr_employee->id,
                    'updated_by' => $logged_in_employee->hr_employee->id,

                ]);
                DB::commit();

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'interview_details' => $interview_details]);

            }
        } catch (Exception $e) {
            DB::rollback();

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }
    public function fetchIntervieslug(Request $request)
    {
        try {
            $candiate_interview_details = ScheduleInterview::leftJoin('candidate_docs', 'candiate_schedule_interview.id', '=', 'candidate_docs.interview_id')->select('candiate_schedule_interview.*', 'candidate_docs.file_url')->where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candiate_interview_details' => $candiate_interview_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    // public function updateInterviewStatus(Request $request)
    // {
    //     try {
    //         Log::info($request);
    //         $logged_in_employee = Auth::user();
    //         $candidate_id=null;
    //         if (ScheduleInterview::where('id', $request->interview_id)->where('candidate_id', $request->interview_id)->exists()) {
    //             $section_update = ScheduleInterview::where('id', $request->interview_id)->first();
    //             DB::beginTransaction();
    //             $status_change = ScheduleInterview::where('id', $request->interview_id)->update(['interview_status' => $request->interview_status]);
    //             CandidateAppliedJobs::where('candidate_id', $section_update->candidate_id)->where('position_applied_for', $section_update->job_id)->Update([
    //                 'job_status' => $request->interview_status,
    //             ]
    //             );
    //             $candidate_id = $section_update->candidate_id;
    //         }else{
    //             $candidate_id
    //         }

    //         CandidateInterviewComments::Create([
    //             'candidate_id' => $candidate_id,
    //             'job_id' => $request->job_id,
    //             'interview_status' => $request->interview_status,
    //             'interview_status_comments' => $request->reject_hired_comments,
    //             'created_by' => $logged_in_employee->hr_employee->id,
    //             'updated_by' => $logged_in_employee->hr_employee->id,
    //         ]);
    //         DB::Commit();
    //         return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
    //     } catch (\Exception $e) {
    //         DB::rollback();

    //         return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
    //     }
    // }

    public function UpdateCandidateJobStatus(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            Log::info($request);
            if (ScheduleInterview::where('candidate_id', $request->candidate_id)->where('job_id', $request->job_id)->exists()) {
      
                DB::beginTransaction();
                ScheduleInterview::where('candidate_id', $request->candidate_id)->where('job_id', $request->job_id)->Update([
                    'interview_status' => $request->interview_status,
                    'updated_by' => $logged_in_employee->hr_employee->id,
                ]);
                CandidateAppliedJobs::where('candidate_id', $request->candidate_id)->where('position_applied_for', $request->job_id)->Update([
                    'job_status' => $request->interview_status,
                ]
                );

                CandidateInterviewComments::Create([
                    'candidate_id' => $request->candidate_id,
                    'job_id' => $request->job_id,
                    'interview_status' => $request->interview_status,
                    'interview_status_comments' => $request->reject_hired_comments,
                ]);

                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);

            } else {
                CandidateAppliedJobs::where('candidate_id', $request->candidate_id)->where('position_applied_for', $request->job_id)->Update([
                    'job_status' => $request->interview_status,
                ]
                );
                CandidateInterviewComments::Create([
                    'candidate_id' => $request->candidate_id,
                    'job_id' => $request->job_id,
                    'interview_status' => $request->interview_status,
                    'interview_status_comments' => $request->reject_hired_comments,
                ]);

            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);

        } catch (Exception $e) {
            DB::rollback();

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }
    public function fetchCandidateAppliedjob(Request $request)
    {
        try {
            $all_jobs = RecruitmentJob::where('job_status', '=', 'Active')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_jobs' => $all_jobs]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
    public function deleteScheduleInterview($id)
    {
        try {
            $interviews = ScheduleInterview::where('id', $id)->delete();
            return response(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'interviews' => $interviews]);
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

}

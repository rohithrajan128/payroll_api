<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateAppliedJobs;
use App\Models\RecruitmentCandidates;
use App\Models\RecruitmentJob;
use App\Models\ScheduleInterview;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecruitmentJobsApiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            // $job_status = "Active";
            // if ($request->job_status) {

            // if ($request->job_status == 'Active') {
            //     $job_status = $request->job_status;
            // } else if ($request->job_status == 'InActive') {

            //     $job_status = $request->job_status;
            // } else {
            //     $job_status = $request->job_status;
            // }
            // }
            $jobs_details = RecruitmentJob::where('job_status', $request->job_status)->
                where('org_id', $logged_in_employee->hr_employee->org_id)->orWhere('org_id', null)->where('site_id', $logged_in_employee->hr_employee->site_id)->orWhere('site_id', null)->orderBy('updated_at', 'desc')->get();
            $jobs_details = $jobs_details->map(function ($item, $key) {
                if ($item->job_end_date && $item->job_end_date <= Carbon::now()->format('Y-m-d')) {
                    RecruitmentJob::where('id', $item->id)->update(['job_status' => 'InActive']);
                }
                $active_candidates = CandidateAppliedJobs::where('position_applied_for', $item->id)->where('job_status', '=', 'New')->count();
                $item['active_candidates'] = $active_candidates;
                $hired_candidates = ScheduleInterview::where('job_id', $item->id)->where('interview_status', 'Hired')->count();
                $item['hired_candidates'] = $hired_candidates;
                $total_candidates = RecruitmentCandidates::count();

                $item['total_candidates'] = $total_candidates;
                $item['contacting_list'] = CandidateAppliedJobs::where('position_applied_for', $item->id)->where('job_status', 'Shortlist')->count();
                // Log::info($total_candidates);
                return $item;
            });
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'jobs_details' => $jobs_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function activeJobs()
    {
        try {
            $logged_in_employee = Auth::user();
            $all_employee_number_details = RecruitmentJob::
                where('org_id', $logged_in_employee->hr_employee->org_id)->orWhere('org_id', null)->where('site_id', $logged_in_employee->hr_employee->site_id)->orWhere('site_id', null)->where('status', 1)
                ->orderBy('created_at', 'desc')->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_employee_number_details' => $all_employee_number_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createRecruitmentJobs(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            if ($request->id > 0) {
                if (RecruitmentJob::where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->where('job_title', $request->job_title)->where('id', '!=', $request->id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $recruitment_jobs = RecruitmentJob::where('id', $request->id)->update([
                    'job_title' => $request->job_title,
                    'description' => $request->description,
                    'client' => $request->client,
                    'salary_range' => $request->salary_range,
                    'work_location' => $request->work_location,
                    'experience_years' => $request->experience_years,
                    'job_type' => $request->job_type,
                    'work_mode' => $request->work_mode,
                    'hiring_manager_id' => $request->hiring_manager_id,
                    'recruiter_id' => $request->recruiter_id,
                    'job_start_date' => $request->job_start_date,
                    'job_status' => $request->job_status,
                    'job_end_date' => $request->job_end_date,
                    'no_of_vacancies' => $request->no_of_vacancies,
                    'org_id' => $logged_in_employee->hr_employee->org_id,
                    'site_id' => $logged_in_employee->hr_employee->site_id,
                    'updated_by' => $logged_in_employee->hr_employee->id,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                $job_exists_count = RecruitmentJob::where('job_title', $request->job_title)->where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->count();
                if ($job_exists_count > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $recruitment_jobs = RecruitmentJob::create([
                    'job_title' => $request->job_title,
                    'description' => $request->description,
                    'no_of_vacancies' => $request->no_of_vacancies,
                    'client' => $request->client,
                    'salary_range' => $request->salary_range,
                    'work_location' => $request->work_location,
                    'experience_years' => $request->experience_years,
                    'job_type' => $request->job_type,
                    'work_mode' => $request->work_mode,
                    'hiring_manager_id' => $request->hiring_manager_id,
                    'recruiter_id' => $request->recruiter_id,
                    'job_start_date' => $request->job_start_date,
                    'job_end_date' => $request->job_end_date,
                    'job_status' => $request->job_status,
                    'org_id' => $logged_in_employee->hr_employee->org_id,
                    'site_id' => $logged_in_employee->hr_employee->site_id,
                    'created_by' => $logged_in_employee->hr_employee->id,
                ]);

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'recruitment_jobs' => $recruitment_jobs]);
            }
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function editRecruitmentJobs(Request $request)
    {
        try {
            $jobs_details = RecruitmentJob::where('slug', $request->slug)->first();
            return response(['status' => 'S', 'jobs_details' => $jobs_details]);
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deleteRecruitmentJobs($slug)
    {
        try {
            $deleted_employee_no = RecruitmentJob::where('slug', $slug)->delete();
            return response(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_employee_no' => $deleted_employee_no]);
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function updateRecruitmentJobs(Request $request)
    {
        {
            try {
                $status = RecruitmentJob::where('id', $request->id)->update(['job_status' => $request->job_status]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
            } catch (\Exception $e) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
            }
        }
    }

    public function fetchCandidateJobDetails(Request $request)
    {
        try {
            // with(['fetchCandidateNotes' => function ($query) {
            //     $query->select('id', 'description', 'job_id');
            // }])->
            $job_details = RecruitmentJob::where('slug', $request->slug)->select('id', 'job_title', 'job_status', 'slug')->first();
            if ($request->candiadte_job_status && $request->candiadte_job_status == 'On Hold' || $request->candiadte_job_status == 'Hired' || $request->candiadte_job_status == 'Rejected' || $request->candiadte_job_status == 'New') {
                $candidate_jobapplied = CandidateAppliedJobs::with('fetchCandidateInterview')->leftJoin('recruitment_candidates', 'candidate_applied_jobs.candidate_id', '=', 'recruitment_candidates.id')->where('candidate_applied_jobs.position_applied_for', $job_details->id)->where('candidate_applied_jobs.job_status', $request->candiadte_job_status)->select('recruitment_candidates.*', 'candidate_applied_jobs.candidate_id', 'candidate_applied_jobs.job_status')->orderBy('recruitment_candidates.updated_at', 'desc')->get();
            } else if ($request->candiadte_job_status && $request->candiadte_job_status == 'All') {
                $candidate_jobapplied = CandidateAppliedJobs::leftJoin('recruitment_candidates', 'candidate_applied_jobs.candidate_id', '=', 'recruitment_candidates.id')->with('fetchCandidateInterview')->where('candidate_applied_jobs.position_applied_for', $job_details->id)->select('recruitment_candidates.*', 'candidate_applied_jobs.candidate_id', 'candidate_applied_jobs.job_status')->orderBy('recruitment_candidates.updated_at', 'desc')->get();
            } else if ($request->candiadte_job_status && $request->candiadte_job_status == 'Interview Scheduled' || $request->candiadte_job_status == 'Schedule Next Round') {
                $candidate_jobapplied = ScheduleInterview::with('fetchCandidateComments')->with(['fetchInterviewName' => function ($query) {
                    $query->select('id', 'firstname', 'empno');
                }])->with(['fetchCandidateName' => function ($query) {
                    $query->select('id', 'name', );
                }])->leftJoin('recruitment_candidates', 'candiate_schedule_interview.candidate_id', '=', 'recruitment_candidates.id')->where('candiate_schedule_interview.job_id', $job_details->id)->where('interview_status', 'Interview Scheduled')->Orwhere('interview_status', 'Schedule Next Round')->select('candiate_schedule_interview.*', 'recruitment_candidates.*', 'candiate_schedule_interview.interview_status', 'candiate_schedule_interview.id')->orderBy('recruitment_candidates.updated_at', 'desc')->get()->makeHidden(['skills']);
            } else if ($request->candiadte_job_status && $request->candiadte_job_status == 'Shortlist') {
                
                $candidate_jobapplied = ScheduleInterview::with('fetchCandidateComments')->with(['fetchInterviewName' => function ($query) {
                    $query->select('id', 'firstname', 'empno');
                }])->with(['fetchCandidateName' => function ($query) {
                    $query->select('id', 'name', );
                }])->leftJoin('recruitment_candidates', 'candiate_schedule_interview.candidate_id', '=', 'recruitment_candidates.id')->where('candiate_schedule_interview.job_id', $job_details->id)->where('interview_status', $request->candiadte_job_status)->select('candiate_schedule_interview.*', 'recruitment_candidates.*', 'candiate_schedule_interview.interview_status', 'candiate_schedule_interview.id')->orderBy('recruitment_candidates.updated_at', 'desc')->get()->makeHidden(['fetchCandidateName.skills']);
            } else if ($request->candiadte_job_status && $request->candiadte_job_status == 'Active') {
                $candidate_jobapplied = CandidateAppliedJobs::leftJoin('recruitment_candidates', 'candidate_applied_jobs.candidate_id', '=', 'recruitment_candidates.id')->where('candidate_applied_jobs.position_applied_for', $job_details->id)->with('fetchCandidateInterview')->where('candidate_applied_jobs.job_status', '=', 'New')->select('recruitment_candidates.*', 'candidate_applied_jobs.candidate_id', 'candidate_applied_jobs.job_status', )->orderBy('recruitment_candidates.updated_at', 'desc')->get();
            } else if ($request->candiadte_job_status && $request->candiadte_job_status == 'Contacting') {
                $scheduled_interview = ScheduleInterview::where('job_id', $job_details->id)->pluck('candidate_id');
                $candidate_jobapplied = CandidateAppliedJobs::leftJoin('recruitment_candidates', 'candidate_applied_jobs.candidate_id', '=', 'recruitment_candidates.id')->with('fetchCandidateInterview')->whereNotIn('candidate_id', $scheduled_interview)->where('candidate_applied_jobs.position_applied_for', $job_details->id)->where('candidate_applied_jobs.job_status', 'Shortlist')->select('recruitment_candidates.*', 'candidate_applied_jobs.candidate_id', 'candidate_applied_jobs.job_status', )->orderBy('recruitment_candidates.updated_at', 'desc')->get();
            } else {

                // $job_details = RecruitmentJob::where('slug', $request->slug)->select('id', 'job_title', 'job_status')->first();
                $candidate_jobapplied = CandidateAppliedJobs::leftJoin('recruitment_candidates', 'candidate_applied_jobs.candidate_id', '=', 'recruitment_candidates.id')->with('fetchCandidateInterview')->where('candidate_applied_jobs.position_applied_for', $job_details->id)->where('candidate_applied_jobs.job_status', '!=', null)->select('recruitment_candidates.*', 'candidate_applied_jobs.candidate_id', )->orderBy('recruitment_candidates.updated_at', 'desc')->get();
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'candidate_jobapplied' => $candidate_jobapplied, 'job_details' => $job_details]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

    public function fetchCandidateActivity()
    {
        try {
            $logged_in_employee = Auth::user();

            $all_jobs = RecruitmentJob::
                where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->get();
            $active_jobs = $all_jobs->filter(function ($all_jobs) {
                return $all_jobs->job_status == 'Active';
            });
            $inactive_jobs = $all_jobs->filter(function ($all_jobs) {
                return $all_jobs->job_status == 'InActive';
            });
            $active_job_count = count($active_jobs);
            $inactive_job_count = count($inactive_jobs);
            $all_candidate_count = RecruitmentCandidates::count();

            $all_candidate = CandidateAppliedJobs::with(['fetchJobDetails' => function ($query) {
                $query->select('id', 'job_title', 'job_status', 'slug');
            }])->with(['fetchCandidateDetails' => function ($query) {
                $query->select('id', 'name', 'slug');
            }])->orderBy('updated_at', 'desc')->get();
            $candidate_applied_job = $all_candidate->take(5);

            $candiate_offered_count = $all_candidate->filter(function ($all_candidate) {
                return $all_candidate->job_status == 'Offered';

            });
            $active_candidate_count = $all_candidate->filter(function ($all_candidate) {
                return $all_candidate->job_status == 'New';

            });
            $offered_count = count($candiate_offered_count);
            $active_candidate = count($active_candidate_count);
            $active_jobs = RecruitmentJob::
                where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->where('job_status', 'Active')->latest()->take(5)->get();

            $all_active_job = $active_jobs->map(function ($item, $key) {

                $active_candidates_count = CandidateAppliedJobs::where('position_applied_for', $item->id)->get();
                $actvie_candidate_count = $active_candidates_count->filter(function ($active_candidates_count) {

                    return $active_candidates_count->job_status == 'New';

                });
                $contacting_candidate_count = $active_candidates_count->filter(function ($active_candidates_count) {

                    return $active_candidates_count->job_status == 'Shortlist';

                });
                $rejected_candidates = $active_candidates_count->filter(function ($active_candidates_count) {

                    return $active_candidates_count->job_status == 'Rejected';

                });
                $hired_candidates = $active_candidates_count->filter(function ($active_candidates_count) {

                    return $active_candidates_count->job_status == 'Hired';

                });
                $schedule_interview = ScheduleInterview::where('job_id', $item->id)->count();
                $item['active_candidate_count'] = count($actvie_candidate_count);
                $item['contacting_candidate_count'] = count($contacting_candidate_count);
                $item['rejected_candidates'] = count($rejected_candidates);
                $item['schedule_interview_count'] = $schedule_interview;
                $item['hired_candidates'] = count($hired_candidates);
                return $item;

            });
            $upcoming_interview = ScheduleInterview::with(['fetchInterviewName' => function ($query) {
                $query->select('id', 'firstname', 'lastname');
            }])->with(['fetchJobDetails' => function ($query) {
                $query->select('id', 'job_title');
            }])->with(['fetchCandidateName' => function ($query) {
                $query->select('id', 'name');
            }])->where('org_id', $logged_in_employee->hr_employee->org_id)->where('site_id', $logged_in_employee->hr_employee->site_id)->where('interview_date', '>=', Carbon::now()->format('Y-m-d'))->orderBy('interview_date')->get();
            $upcoming_interview_count = count($upcoming_interview);

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'active_job_count' => $active_job_count, 'inactive_job_count' => $inactive_job_count, 'all_active_job' => $all_active_job, 'upcoming_interview' => $upcoming_interview, 'upcoming_interview_count' => $upcoming_interview_count, 'all_candidate_count' => $all_candidate_count, 'active_candidate' => $active_candidate, 'offered_count' => $offered_count, 'candidate_applied_job' => $candidate_applied_job]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
}

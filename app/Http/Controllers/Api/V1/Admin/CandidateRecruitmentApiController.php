<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateAppliedJobs;
use App\Models\CandidateCertificate;
use App\Models\CandidateDocuments;
use App\Models\CandidateSkill;
use App\Models\Connect;
use App\Models\LookUp;
use App\Models\RecruitmentAudits;
use App\Models\RecruitmentCandidates;
use App\Models\RecruitmentConnectDocuments;
use App\Models\RecruitmentConnectNotes;
use App\Models\RecruitmentContact;
use App\Models\ScheduleInterview;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class CandidateRecruitmentApiController extends Controller
{
    //
    public function index(Request $request)
    {
        try {
            if ($request->canidate_job_id) {
                $candidate_id = ScheduleInterview::where('job_id', $request->canidate_job_id)->pluck('candidate_id');
                $candidate_details = RecruitmentCandidates::whereNotIn('id', $candidate_id)->with(['fetchJobDetails' => function ($query) {
                    $query->select('id', 'job_title');
                }])->with('fetchNotes')->with(['fetchNotes' => function ($query) {
                    $query->latest()->limit(2);
                }])->with(['fetchCandidateReminder' => function ($query) {
                    $query->select('id', 'candidate_id', 'title', 'description', 'remainder_date', 'remainder_time', 'status');
                }])
                    ->orderBy('recruitment_candidates.updated_at', 'desc')->get();
            } else {

                $candidate_details = RecruitmentCandidates::with(['fetchJobDetails' => function ($query) {
                    $query->select('id', 'job_title');
                }])->with('fetchNotes')->with(['fetchNotes' => function ($query) {
                    $query->latest()->limit(2);
                }])->with(['fetchCandidateReminder' => function ($query) {
                    $query->select('id', 'candidate_id', 'title', 'description', 'remainder_date', 'remainder_time', 'status');
                }])
                    ->orderBy('recruitment_candidates.updated_at', 'desc')->get();
            }
            $candidate_details->map(function ($item, $key) {
                if ($item->total_experience_year > 0) {
                    $candidate_type = 'Experienced';
                } else {
                    $candidate_type = 'Fresher';
                }
                $item['candidate_type'] = $candidate_type;
                $candidate_job_details = CandidateAppliedJobs::leftJoin('recruitment_jobs', 'position_applied_for', '=', 'recruitment_jobs.id')->where('candidate_applied_jobs.candidate_id', $item->id)->select('recruitment_jobs.id', 'recruitment_jobs.job_title')->get();
                $candidate_applied_details = null;
                $check_skills_exist = CandidateSkill::where('candidate_id', $item->id)->first();
                if (!$check_skills_exist) {
                    if ($item->candidate_skills) {
                        foreach (json_decode($item->candidate_skills) as $exist_skills) {
                            CandidateSkill::create([
                                'candidate_id' => $item->id,
                                'skills' => $exist_skills,
                            ]);
                            $lookup_parent_id_skills = LookUp::where('parent_id', 0)->where('shortname', 'TECHNICAL_SKILLS_HEADER')->value('id');
                            $lookup_exist = LookUp::where('parent_id', 0)->where('shortname', $exist_skills)->first();
                            if (!$lookup_exist) {
                                LookUp::create([
                                    'shortname' => $exist_skills,
                                    'longname' => $exist_skills,
                                    'parent_id' => $lookup_parent_id_skills,
                                    'status' => 1,
                                ]);
                            }
                        }
                    }
                }
                $item['candidate_applied_details'] = $candidate_job_details;
                $item['skillexpand'] = false;
            });

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candidate_details' => $candidate_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createRecruitmentCandidates(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();
            if (RecruitmentCandidates::where('email', $request->recruitment['email'])->where('id', '!=', $request->recruitment['id'])
                ->exists()) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.email_already_exists')]);
            }
            if ($request->recruitment['id'] > 0) {
                DB::beginTransaction();
                $recruite_candidate_details = RecruitmentCandidates::where('id', $request->recruitment['id'])->update([
                    'salutation' => $request->recruitment['salutation'],
                    'name' => $request->recruitment['name'],
                    'email' => $request->recruitment['email'],
                    'mobile' => $request->recruitment['mobile'],
                    'preffered_location' => json_encode($request->recruitment['preffered_location']),
                    'date_of_birth' => $request->recruitment['date_of_birth'],
                    'nationality' => $request->recruitment['nationality'],
                    'current_company' => $request->recruitment['current_company'],
                    'current_location' => $request->recruitment['current_location'],
                    'relevant_experience' => $request->recruitment['relevant_experience'],
                    'relevant_experience_months' => $request->recruitment['relevant_experience_months'],
                    'current_designation' => $request->recruitment['current_designation'],
                    'candidate_gender' => $request->recruitment['candidate_gender'],
                    'current_ctc' => $request->recruitment['current_ctc'],
                    'expected_ctc' => $request->recruitment['expected_ctc'],
                    'notice_period' => $request->recruitment['notice_period'],
                    'willing_to_travel' => $request->recruitment['willing_to_travel'],
                    'passport_expiry' => $request->recruitment['passport_expiry'],
                    'candidate_queries' => $request->recruitment['candidate_queries'],
                    // 'jobs' => json_encode($request->recruitment['jobs']),
                    'candidate_visa' => $request->recruitment['candidate_visa'],
                    'candidate_travel_history' => $request->recruitment['candidate_travel_history'],
                    'marital_status' => $request->recruitment['marital_status'],
                    'courses' => $request->recruitment['courses'],
                    'candidate_qualification' => $request->recruitment['candidate_qualification'],
                    'youtube' => $request->recruitment['youtube'],
                    'twitter' => $request->recruitment['twitter'],
                    'facebook' => $request->recruitment['facebook'],
                    'instagram' => $request->recruitment['instagram'],
                    'linkedin' => $request->recruitment['linkedin'],
                    'website' => $request->recruitment['website'],
                    'country_code' => $request->recruitment['country_code'],
                    'total_experience_months' => $request->recruitment['total_experience_months'],
                    'total_experience_year' => $request->recruitment['total_experience_year'],
                    'lastworking_days' => $request->recruitment['lastworking_days'],
                    'emp_type_looking' => json_encode($request->recruitment['emp_type_looking']),
                    'source_data' => $request->recruitment['source_data'],
                    'source_type' => $request->recruitment['source_type'],
                    'status' => $request->recruitment['status'],
                    'created_by' => $logged_in_employee->hr_employee->id,
                    'updated_by' => $logged_in_employee->hr_employee->id,
                ]);
                if (sizeOf($request->recruitment['position_applied_for']) > 0) {
                    CandidateAppliedJobs::where('candidate_id', $request->recruitment['id'])->delete();
                    foreach ($request->recruitment['position_applied_for'] as $position_id) {
                        CandidateAppliedJobs::create([
                            'candidate_id' => $request->recruitment['id'],
                            'position_applied_for' => $position_id,
                            'job_status' => 'New',
                        ]);
                    }
                }
                if (CandidateDocuments::where('candidate_id', $request->recruitment['id'])->where('is_creation_upload', 1)->exists()) {
                    CandidateDocuments::where('candidate_id', $request->recruitment['id'])->update([
                        // 'filename' => $request->recruitment['filename'],
                        'file_url' => $request->recruitment['file_url'],
                        // 'mimetype' => $request->recruitment['mimetype'],
                        'created_by' => $logged_in_employee->hr_employee->id,
                        'updated_by' => $logged_in_employee->hr_employee->id,
                    ]);
                } else {
                    CandidateDocuments::create([
                        'candidate_id' => $request->recruitment['id'],
                        'filename' => $request->recruitment['name'] . "-" . 'Document',
                        'file_url' => $request->recruitment['file_url'],
                        // 'mimetype' => $request->recruitment['mimetype'],
                        'is_creation_upload' => 1,
                        'created_by' => $logged_in_employee->hr_employee->id,
                        'updated_by' => $logged_in_employee->hr_employee->id,
                    ]);
                }
                // RecruitmentAudits::where('candidate_id', $request->id)->update([
                //     'candidate_recruitment_status' => $request->status,
                //     'created_by' => $logged_in_employee->hr_employee->id,
                //     'updated_by' => $logged_in_employee->hr_employee->id,
                // ]);
                $existskills = CandidateSkill::where('candidate_id', $request->recruitment['id'])->delete();
                foreach ($request->skills as $skills) {
                    CandidateSkill::create([
                        'candidate_id' => $request->recruitment['id'],
                        'skills' => $skills['skills'],
                        'proficiency' => $skills['proficiency'],
                        'total_experience' => $skills['total_experience'],
                        'last_worked_on' => $skills['last_worked_on'],
                    ]);
                }
                $existcertificate = CandidateCertificate::where('candidate_id', $request->recruitment['id'])->delete();
                foreach ($request->certification as $certificate) {
                    if ($certificate['certification_title']) {
                        CandidateCertificate::create([
                            'candidate_id' => $request->recruitment['id'],
                            'certification_title' => $certificate['certification_title'],
                            'obtained_date' => $certificate['obtained_date'],
                        ]);
                    }
                }

                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);

            } else {
                DB::beginTransaction();
                $recruite_candidate_details = RecruitmentCandidates::create([
                    'salutation' => $request->recruitment['salutation'],
                    'name' => $request->recruitment['name'],
                    'email' => $request->recruitment['email'],
                    'mobile' => $request->recruitment['mobile'],
                    //'candidate_skills' => json_encode($request->recruitment['candidate_skills']),
                    'preffered_location' => json_encode($request->recruitment['preffered_location']),
                    'date_of_birth' => $request->recruitment['date_of_birth'],
                    'nationality' => $request->recruitment['nationality'],
                    'current_company' => $request->recruitment['current_company'],
                    'current_location' => $request->recruitment['current_location'],
                    'relevant_experience' => $request->recruitment['relevant_experience'],
                    'relevant_experience_months' => $request->recruitment['relevant_experience_months'],
                    'current_designation' => $request->recruitment['current_designation'],
                    'candidate_gender' => $request->recruitment['candidate_gender'],
                    'current_ctc' => $request->recruitment['current_ctc'],
                    'expected_ctc' => $request->recruitment['expected_ctc'],
                    'notice_period' => $request->recruitment['notice_period'],
                    'willing_to_travel' => $request->recruitment['willing_to_travel'],
                    'passport_expiry' => $request->recruitment['passport_expiry'],
                    'candidate_queries' => $request->recruitment['candidate_queries'],
                    // 'jobs' => json_encode($request->recruitment['jobs']),
                    'candidate_visa' => $request->recruitment['candidate_visa'],
                    'candidate_travel_history' => $request->recruitment['candidate_travel_history'],
                    'marital_status' => $request->recruitment['marital_status'],
                    'courses' => $request->recruitment['courses'],
                    'candidate_qualification' => $request->recruitment['candidate_qualification'],
                    'youtube' => $request->recruitment['youtube'],
                    'twitter' => $request->recruitment['twitter'],
                    'facebook' => $request->recruitment['facebook'],
                    'instagram' => $request->recruitment['instagram'],
                    'linkedin' => $request->recruitment['linkedin'],
                    'website' => $request->recruitment['website'],
                    'country_code' => $request->recruitment['country_code'],
                    'total_experience_months' => $request->recruitment['total_experience_months'],
                    'total_experience_year' => $request->recruitment['total_experience_year'],
                    'lastworking_days' => $request->recruitment['lastworking_days'],
                    'emp_type_looking' => json_encode($request->recruitment['emp_type_looking']),
                    'source_data' => $request->recruitment['source_data'],
                    'source_type' => $request->recruitment['source_type'],
                    'status' => $request->recruitment['status'],
                    'created_by' => $logged_in_employee->hr_employee->id,
                    'updated_by' => $logged_in_employee->hr_employee->id,
                ]);

                if (sizeOf($request->recruitment['position_applied_for']) > 0) {
                    foreach ($request->recruitment['position_applied_for'] as $position_id) {
                        CandidateAppliedJobs::create([
                            'candidate_id' => $recruite_candidate_details->id,
                            'position_applied_for' => $position_id,
                            'job_status' => 'New',
                        ]);
                    }

                }
                if ($request->file_url) {
                    CandidateDocuments::create([
                        'candidate_id' => $recruite_candidate_details->id,
                        'filename' => $request->recruitment['name'] . "-" . 'Document',
                        'file_url' => $request->recruitment['file_url'],
                        'mimetype' => $request->recruitment['mimetype'],
                        'is_creation_upload' => 1,
                        'created_by' => $logged_in_employee->hr_employee->id,
                        'updated_by' => $logged_in_employee->hr_employee->id,
                    ]);
                }
                RecruitmentAudits::create([
                    'candidate_id' => $recruite_candidate_details->id,
                    'candidate_recruitment_status' => $request->recruitment['status'],
                    'created_by' => $logged_in_employee->hr_employee->id,
                    'updated_by' => $logged_in_employee->hr_employee->id,

                ]);
                foreach ($request->skills as $skills) {
                    CandidateSkill::create([
                        'candidate_id' => $recruite_candidate_details->id,
                        'skills' => $skills['skills'],
                        'proficiency' => $skills['proficiency'],
                        'total_experience' => $skills['total_experience'],
                        'last_worked_on' => $skills['last_worked_on'],
                    ]);
                }
                foreach ($request->certification as $certificate) {
                    if ($certificate['certification_title']) {
                        CandidateCertificate::create([
                            'candidate_id' => $recruite_candidate_details->id,
                            'certification_title' => $certificate['certification_title'],
                            'obtained_date' => $certificate['obtained_date'],
                        ]);
                    }
                }
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'recruite_candidate_details' => $recruite_candidate_details]);

            }
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchCandidateBySlug(Request $request)
    {
        try {
            $interview_status = "";
            if ($request->job_id) {
                $candidate_details = RecruitmentCandidates::leftJoin('candidate_docs', 'recruitment_candidates.id', '=', 'candidate_docs.candidate_id')->where('slug', $request->slug)->select('recruitment_candidates.*', 'candidate_docs.file_url', 'candidate_docs.filename')->first();
                if ($request->tabs_page == 'Interview Scheduled' || $request->tabs_page == 'Shortlist') {
                    $interview_status = ScheduleInterview::where('job_id', $request->job_id)->where('candidate_id', $candidate_details->id)->first();
                } else {

                    $interview_status = CandidateAppliedJobs::where('position_applied_for', $request->job_id)->where('candidate_id', $candidate_details->id)->first();
                }
            }
            $candidate_details = RecruitmentCandidates::leftJoin('candidate_docs', 'recruitment_candidates.id', '=', 'candidate_docs.candidate_id')->where('slug', $request->slug)->select('recruitment_candidates.*', 'candidate_docs.file_url', 'candidate_docs.filename')->first();
            $position_applied_for = CandidateAppliedJobs::where('candidate_id', $candidate_details->id)->pluck('position_applied_for');
            if ($candidate_details->total_experience_year > 0) {
                $candidate_type = 'Experienced';
            } else {
                $candidate_type = 'Fresher';
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candidate_details' => $candidate_details, 'candidate_type' => $candidate_type, 'position_applied_for' => $position_applied_for, 'interview_status' => $interview_status]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }
    public function deleteCandidateDetails($id)
    {
        try {
            $candidate_delete_data = RecruitmentCandidates::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'candidate_delete_data' => $candidate_delete_data]);

        } catch (Excepption $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
    public function viewCandidateDetails(Request $request)
    {
        try {
            Log::info($request);
            $candidate_details = RecruitmentCandidates::with('fetchCandidateAppliedJobs.fetchJobDetails', 'fetchUploadedDocument', 'fetchCandidateReminder','fetchInterviewDetails.fetchCandidateComments')->with(['fetchInterviewDetails.fetchCandidateName' => function ($query) {
                $query->select('id', 'salutation', 'name');
            }])->with(['fetchInterviewDetails.fetchJobDetails' => function ($query) {
                $query->select('id', 'job_title');
            }])->with(['fetchInterviewDetails.fetchInterviewName' => function ($query) {
                $query->select('id', 'salutation', 'firstname', 'empno', 'profile_pic');
            }])->where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candidate_details' => $candidate_details]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }
    public function fetchCandidateTimeline(Request $request)
    {
        try {
            $candidate_details = RecruitmentAudits::with('fetch_schedule_interview_details', 'fetch_schedule_interview_details.fetchJobDetails')->with(['fetch_created_by_details' => function ($query) {
                $query->select('id', 'empno', 'firstname', 'lastname');
            }])->with(['fetch_schedule_interview_details.fetchInterviewName' => function ($query) {
                $query->select('id', 'empno', 'firstname', 'lastname');
            }])->where('candidate_id', $request->candidate_id)->orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candidate_details' => $candidate_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }
    public function updateRecruitmentCandidateStatus(Request $request)
    {
        {
            try {
                $recruitment_jobs = RecruitmentCandidates::where('id', $request->id)->first();
                if ($recruitment_jobs->status == 1) {
                    $status = RecruitmentCandidates::where('id', $request->id)->update(['status' => 0]);
                } else {
                    $status = RecruitmentCandidates::where('id', $request->id)->update(['status' => 1]);
                }
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
            } catch (\Exception $e) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
            }
        }
    }

    public function fetchRecruitmentContactById($id)
    {
        try {
            $contact_details = RecruitmentContact::where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'contact_details' => $contact_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deleteRecruitmentContactById($id)
    {

        try {
            $delete_contact_detail_parent = RecruitmentContact::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'delete_contact_detail_parent' => $delete_contact_detail_parent]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

    public function fetchRecruitmentContacts($parent_id)
    {
        try {
            $contact_details = RecruitmentContact::where('parent_id', $parent_id)->orderBy('primary', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'contact_details' => $contact_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function SaveRecruitmentContact(Request $request)
    {
        try {
            if ($request->id > 0) {
                DB::beginTransaction();
                $recruite_contact_details = RecruitmentContact::where('id', $request->id)->update([
                    'salutation' => $request->salutation,
                    'name' => $request->name,
                    'email' => $request->email,
                    'contact_no_code' => $request->contact_no_code,
                    'contact_no' => $request->contact_no,
                ]);
                $checkprimary = RecruitmentContact::where('id', $request->id)->where('primary', 1)->first();
                if ($checkprimary) {
                    $updatemainconnect = Connect::where('id', $checkprimary->parent_id)->update([
                        'salutation' => $request->salutation,
                        'contact_name' => $request->name,
                        'contact_number_code' => $request->contact_no_code,
                        'contact_number' => $request->contact_no,
                        'contact_email' => $request->email,
                    ]);

                    DB::commit();
                }
                DB::commit();
            } else {
                $recruite_contact_details = RecruitmentContact::create([
                    'parent_id' => $request->parent,
                    'salutation' => $request->salutation,
                    'name' => $request->name,
                    'email' => $request->email,
                    'contact_no_code' => $request->contact_no_code,
                    'contact_no' => $request->contact_no,
                ]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'recruite_contact_details' => $recruite_contact_details]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function FetchCandidateDoc(Request $request)
    {
        try
        {
            $candidate_doc = CandidateDocuments::where('candidate_id', $request->candidate_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candidate_doc' => $candidate_doc]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function CreateCandidateDoc(Request $request)
    {
        try
        {
            if ($request->id > 0) {
                $candidate_doc = CandidateDocuments::where('id', $request->id)->update([
                    'filename' => $request->filename,
                ]);
            } else {
                $candidate_doc = CandidateDocuments::create([
                    'candidate_id' => $request->candidate_id,
                    'filetype' => $request->filetype,
                    'filename' => $request->filename,
                    'file_url' => $request->file_url,
                ]);
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'candidate_doc' => $candidate_doc]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function DeletecandidateDoc($id)
    {
        try
        {
            CandidateDocuments::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function ChangestatuscandidateDoc($id)
    {
        try
        {
            $candidate_doc = CandidateDocuments::where('id', $id)->first();
            if ($candidate_doc->status == 1) {
                $active_status = CandidateDocuments::where('id', $id)->update(['status' => 0]);
            } else {
                $active_status = CandidateDocuments::where('id', $id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
    public function fetchCandidateDetails(Request $request)
    {
        try {
            $applied_candidate_details = CandidateAppliedJobs::where('position_applied_for', $request->job_id)->pluck('candidate_id');
            $candiate_details = RecruitmentCandidates::whereNotIn('id', $applied_candidate_details)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'candiate_details' => $candiate_details]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
    public function assignCandidateJob(Request $request)
    {
        try {
            foreach ($request->candidate_id as $job_candidate_id) {
                CandidateAppliedJobs::Create([
                    'candidate_id' => $job_candidate_id,
                    'position_applied_for' => $request->job_id,
                    'job_status' => 'New',

                ]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
    public function createConnect(Request $request)
    {
        try {
            if ($request->id > 0) {
                DB::beginTransaction();
                $data = $request->all();
                $connect = Connect::findOrFail($request->id);
                $connect->update($data);
                $recruite_contact_details = RecruitmentContact::where('parent_id', $request->id)->where('primary', 1)->update([
                    'name' => $request->contact_name,
                    'salutation' => $request->salutation,
                    'email' => $request->contact_email,
                    'contact_no' => $request->contact_number,
                    'contact_no_code' => $request->contact_number_code,
                ]);
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                DB::beginTransaction();
                $data = $request->all();
                if ($request->service_offered) {
                    $data['service_offered'] = json_encode($request->service_offered);
                }
                $leads = Connect::create($data);
                $recruite_contact_details = RecruitmentContact::create([
                    'parent_id' => $leads->id,
                    'primary' => 1,
                    'name' => $leads->salutation,
                    'name' => $leads->contact_name,
                    'email' => $leads->contact_email,
                    'contact_no' => $leads->contact_number,
                    'contact_no_code' => $leads->contact_number_code,
                ]);
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'leads' => $leads]);
            }

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchConnect()
    {
        try {
            $connect = Connect::orderBy('updated_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'connect' => $connect]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function EditConnect($id)
    {
        try {
            $connect = Connect::where('id', $id)->with('fetchcountry', 'fetchstate', 'fetchcity')->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'connect' => $connect]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function deleteConnect($id)
    {
        try {
            $connect = Connect::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'connect' => $connect]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function getConnectDocuments(Request $request)
    {
        try {
            $documents = RecruitmentConnectDocuments::where('connect_id', $request->connect_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'documents' => $documents]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createConnectDocument(Request $request)
    {
        try {
            if ($request->id > 0) {
                $data = $request->all();
                $connect = RecruitmentConnectDocuments::findOrFail($request->id);
                $connect->update($data);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                $data = $request->all();
                $leads = RecruitmentConnectDocuments::create($data);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully')]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function editConnectDocument($id)
    {
        try {
            $document = RecruitmentConnectDocuments::where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'document' => $document]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deleteConnectDocument($id)
    {
        try {
            RecruitmentConnectDocuments::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function updateConnectDocStatus(Request $request)
    {
        {
            try {
                $connect_doc = RecruitmentConnectDocuments::where('id', $request->id)->first();
                if ($connect_doc->status == 1) {
                    $status = RecruitmentConnectDocuments::where('id', $request->id)->update(['status' => 0]);
                } else {
                    $status = RecruitmentConnectDocuments::where('id', $request->id)->update(['status' => 1]);
                }
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
            } catch (\Exception $e) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
            }
        }
    }

    public function createConnectNotes(Request $request)
    {

        try {
            $logged_user = Auth::user();
            if ($request->id > 0) {
                // $data = $request->except('notes_by','created_at','updated_at');
                $data['comment'] = $request->comment;
                $data['updated_by'] = $logged_user->hr_employee->id;
                $notes = RecruitmentConnectNotes::where('id', $request->id)
                    ->update($data);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                $data = $request->all();
                $data['created_by'] = $logged_user->hr_employee->id;
                $data['updated_by'] = $logged_user->hr_employee->id;
                $notes = RecruitmentConnectNotes::create($data);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchConnectLatestNotes(Request $request)
    {
        try {
            $notes = RecruitmentConnectNotes::where('connect_id', $request->id)->latest()->limit(2)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'notes' => $notes]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchConnectNotes(Request $request)
    {
        try {
            $notes = RecruitmentConnectNotes::where('connect_id', $request->id)->latest()->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'notes' => $notes]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function CreateService(Request $request)
    {
        try {
            if ($request->old_data) {
                $olddata = $request->old_data;
            } else {
                $olddata = [];
            }
            if ($request->new_data) {
                $newdata = $request->new_data;
            } else {
                $newdata = [];
            }
            $merged_services = array_merge($olddata, $newdata);
            $connect = Connect::where('id', $request->parent_id)->update([
                'service_offered' => json_encode($merged_services),
            ]);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'connect' => $connect]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

    public function updateCompanyview(Request $request)
    {
        try {
            if ($request->type == 'company_profile') {
                $connect = Connect::where('id', $request->parent_id)->update([
                    'company_profile' => $request->data['company_profile'],
                ]);
            }
            if ($request->type == 'additional_details') {
                $connect = Connect::where('id', $request->parent_id)->update([
                    'business_gstin' => $request->data['business_gstin'],
                    'business_pan' => $request->data['business_pan'],
                    'CRN' => $request->data['CRN'],
                    'VAT_GST_NO' => $request->data['VAT_GST_NO'],
                    'linkedin' => $request->data['linkedin'],
                    'skype' => $request->data['skype'],
                    'facebook' => $request->data['facebook'],
                    'twitter' => $request->data['twitter'],
                    'website' => $request->data['website'],
                ]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'connect' => $connect]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

    public function UpdateContactPrimary($id)
    {
        try {
            $contactdetails = RecruitmentContact::where('id', $id)->first();
            if ($contactdetails->primary == 0) {
                DB::beginTransaction();
                $updateprimaryzero = RecruitmentContact::where('parent_id', $contactdetails->parent_id)->update([
                    'primary' => 0,
                ]);
                $updateprimaryone = RecruitmentContact::where('id', $id)->update([
                    'primary' => 1,
                ]);
                $updatemainconnect = Connect::where('id', $contactdetails->parent_id)->update([
                    'salutation' => $contactdetails->salutation,
                    'contact_name' => $contactdetails->name,
                    'contact_number_code' => $contactdetails->contact_no_code,
                    'contact_number' => $contactdetails->contact_no,
                    'contact_email' => $contactdetails->email,
                ]);
                DB::commit();
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'contactdetails' => $contactdetails]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function EditrecruitmentSkillsbyID(Request $request)
    {
        try {
            if ($request->type == 'certificate') {
                $data = CandidateCertificate::where('id', $request->id)->first();
            }
            if ($request->type == 'skills') {
                $data = CandidateSkill::where('id', $request->id)->first();
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $data]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

    public function SavecandidateSkillsandCertificate(Request $request)
    {
        try {
            if ($request->type == 'certificate') {
                if ($request->certificates['id'] > 0) {
                    $data = CandidateCertificate::where('id', $request->certificates['id'])->update([
                        'certification_title' => $request->certificates['certification_title'],
                        'obtained_date' => $request->certificates['obtained_date'],
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'data' => $data]);
                } else {
                    $data = CandidateCertificate::create([
                        'candidate_id' => $request->certificates['candidate_id'],
                        'certification_title' => $request->certificates['certification_title'],
                        'obtained_date' => $request->certificates['obtained_date'],
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'data' => $data]);
                }
            }
            if ($request->type == 'skills') {
                if ($request->skill['id'] > 0) {
                    $data = CandidateSkill::where('id', $request->skill['id'])->update([
                        'skills' => $request->skill['skills'],
                        'proficiency' => $request->skill['proficiency'],
                        'total_experience' => $request->skill['total_experience'],
                        'last_worked_on' => $request->skill['last_worked_on'],
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'data' => $data]);
                } else {
                    $data = CandidateSkill::create([
                        'candidate_id' => $request->skill['candidate_id'],
                        'skills' => $request->skill['skills'],
                        'proficiency' => $request->skill['proficiency'],
                        'total_experience' => $request->skill['total_experience'],
                        'last_worked_on' => $request->skill['last_worked_on'],
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'data' => $data]);
                }
            }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }

    public function DeleteCandidateBytype(Request $request)
    {
        try {
            if ($request->type == 'certificate') {
                $data = CandidateCertificate::where('id', $request->id)->delete();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
            }
            if ($request->type == 'skills') {
                $data = CandidateSkill::where('id', $request->id)->delete();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
            }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }

    }
}

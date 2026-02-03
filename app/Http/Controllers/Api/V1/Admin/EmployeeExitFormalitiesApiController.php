<?php

namespace App\Http\Controllers\Api\V1\Admin;
use Log;
use App\Http\Controllers\Controller;
use App\Models\ApplyLeave;
use App\Models\AssignManager;
use App\Models\CancelResignation;
use App\Models\EmpFullFinalSettelement;
use App\Models\EmpSeperationProcess;
use App\Models\ExitInterviewEmpDetail;
use App\Models\ExitInterviewProcess;
use App\Models\FndUserRoles;
use App\Models\HrEmployee;
use App\Models\JobHistory;
use App\Models\LeaveBalanceHistory;
use App\Models\LeaveMaster;
use App\Models\LookUp;
use App\Models\PmoProject;
use App\Models\Questions;
use App\Models\Role;
use App\Models\Section;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeExitFormalitiesApiController extends Controller
{
    /**
     * @function: to fetch EmailTemplate details.
     *
     * @author: Rohith R
     *
     * @created-on: 16 May, 2023
     *
     * @updated-on: N/A
     */
    public function fetchEmployeeSeperateProcess($emp_id)
    {
        try {
            $cancel_emp_sep = CancelResignation::where('emp_id', $emp_id)->orderBy('no_of_times_cancelled', 'DESC')->first();
            $emp_seperate = EmpSeperationProcess::where('emp_id', $emp_id)->with('primaryManager', 'approveBehalf', 'systemAdmin')->first();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $emp_seperate, 'emp_sep' => $cancel_emp_sep]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchPrimaryManagerbyID($emp_id)
    {
        try {
            $manager = AssignManager::where('emp_id', $emp_id)->with('empnamefetch')->where('is_primary', 1)->first();
            if (!isset($manager)) {
                $managerName = '';
                $managerdetails = '';
                $managerpic = '';
                $manager_desigantion = "";
            } else if ($manager->manager_id == null) {
                $managerName = 'Self';
                $managerdetails = HrEmployee::where('id', $emp_id)->first();
                $managerpic = $managerdetails->profile_pic;
                $manager_desigantion = "";
            } else {
                $managerName = $manager->empnamefetch->Full_Code;
                $managerpic = $manager->empnamefetch->profile_pic;
                $manager_desigantion = $manager->empnamefetch->designation['designation'];
            }
            $roleid = Role::where('rolename', "Manager")->first();
            $roleids = FndUserRoles::where('role_id', $roleid->id)->pluck('user_id');
            $checkwhichOrganisation = HrEmployee::where('id', $emp_id)->value('org_id');
            $checkwhichSite = HrEmployee::where('id', $emp_id)->value('site_id');

            $allmanagers = HrEmployee::whereIn('id', $roleids)
                ->where('org_id', $checkwhichOrganisation)
                ->where('site_id', $checkwhichSite)
                ->where('status', 1)
                ->where('id', "!=", $emp_id)
                ->orWhere('id',$manager->manager_id)
                ->get();
            $managerID = AssignManager::where('emp_id', $emp_id)->where('is_primary', 1)->value('manager_id');
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'manager' => $managerName, 'profile' => $managerpic, 'manager_desigantion' => $manager_desigantion, 'allmanager_list' => $allmanagers , 'managerID'=>$managerID]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function saveEmployeeSeperateProcess(Request $request)
    {
        try {
            $EmployeeSep = EmpSeperationProcess::where('emp_id', $request->emp_id)->first();

            if ($EmployeeSep) {
                $EmployeeSep = EmpSeperationProcess::where('emp_id', $request->emp_id)->update([
                    'reason_for_relieving' => $request->reason_for_relieving,
                    'remark' => $request->remark,
                    'relieving_date' => $request->relieving_date,
                    'tentative_last_working_day' => $request->tentative_last_working_day,
                    'resignation_submitted_on' => $request->resignation_submitted_on,
                    'upload_resignation_letter' => $request->upload_resignation_letter,
                    'updated_by' => Auth::user()->emp_id,
                ]);
                return response(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'data' => $EmployeeSep]);
            } else {
                $empOrgID = HrEmployee::where('id', $request->emp_id)->value('org_id');
                $empSiteID = HrEmployee::where('id', $request->emp_id)->value('site_id');
                $EmployeeSep = EmpSeperationProcess::create([
                    'emp_id' => $request->emp_id,
                    'org_id' => $empOrgID,
                    'site_id' => $empSiteID,
                    'reason_for_relieving' => $request->reason_for_relieving,
                    'remark' => $request->remark,
                    'relieving_date' => $request->relieving_date,
                    'tentative_last_working_day' => $request->tentative_last_working_day,
                    'resignation_submitted_on' => $request->resignation_submitted_on,
                    'upload_resignation_letter' => $request->upload_resignation_letter,
                    'created_by' => Auth::user()->emp_id,
                ]);

                return response(['status' => 'S', 'message' => trans('returnmessage.exit_initiated_success'), 'data' => $EmployeeSep]);
            }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function saveEmployeeSeperationFromExitInterview(Request $request)
    {
        try {
            $EmployeeSeperation = EmpSeperationProcess::where('emp_id', $request->emp_id)->first();
            if ($EmployeeSeperation->status == 'Approved') {
                $save_update_status = 'Approved';
            } elseif ($EmployeeSeperation->status == 'Rejected') {
                $save_update_status = 'Rejected';
            } elseif ($request->enable_noc_by_manager == 'No') {
                $save_update_status = null;
            } else {
                $save_update_status = 'Pending';
            }

            if ($EmployeeSeperation) {
                $EmployeeSep = EmpSeperationProcess::where('emp_id', $request->emp_id)->update([
                    'primary_manager_id' => $request->primary_manager_id,
                    'enable_noc_by_manager' => $request->enable_noc_by_manager,
                    'system_admin_no_noc_comment' => $request->system_admin_no_noc_comment,
                    'not_enable_emp_reason' => $request->not_enable_emp_reason,
                    'noc_comments' => $request->noc_comments,
                    'status' => $save_update_status,
                    'enable_noc_by_system_admin' => $request->enable_noc_by_system_admin,
                    'system_admin_id' => $request->system_admin_id,
                    'exit_interview_for_emp_enable' => $request->exit_interview_for_emp_enable,
                ]);

                // if ($request->enable_noc_by_manager == 'No') {
                //     $EmployeeSep = EmpSeperationProcess::where('emp_id', $request->emp_id)->update([
                //         'status' => 'Approved',
                //     ]);
                // }
                if ($request->enable_noc_by_system_admin == 'No') {
                    $EmployeeSep = EmpSeperationProcess::where('emp_id', $request->emp_id)->update([
                        'submit_system_admin_questions' => 0,
                    ]);
                }
                return response(['status' => 'S', 'message' => trans('returnmessage.details_added_successfully')]);
            } else {

                return response(['status' => 'NOTFOUND', 'message' => trans('returnmessage.emp_details_not_found_in_emp_seperation')]);
            }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function ApproveOnbehalf(Request $request)
    {
        try {
            $currentDate = Carbon::now()->format('Y-m-d');
            $EmployeeSep = EmpSeperationProcess::where('emp_id', $request->emp_id)->first();
            if ($EmployeeSep) {
                $EmployeeSep = EmpSeperationProcess::where('emp_id', $request->emp_id)->update([
                    'status' => 'Approved',
                    'manager_approval_date' => $currentDate,
                    'approved_behalf_id' => Auth::user()->emp_id,
                    'exit_interview_for_emp_enable' => 'Yes',
                ]);
                return response(['status' => 'S', 'message' => trans('returnmessage.status_approved')]);
            }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchAllQuestions($emp_id)
    {
        $orgID = HrEmployee::where('id', $emp_id)->value('org_id');
        $siteID = HrEmployee::where('id', $emp_id)->value('site_id');
        try {
            $questions = Questions::where('org_id', $orgID)->
                where('site_id', $siteID)->orWhere('org_id', null)->orWhere('site_id', null)
                ->where('status', 1)->with('fetchRoleName', 'fetchsection')->orderBy('sequence', 'ASC')->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'questions' => $questions]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function CreateAmendQuestions(Request $request)
    {
        try {
            $orgID = HrEmployee::where('id', Auth::user()->emp_id, )->value('org_id');
            $siteID = HrEmployee::where('id', Auth::user()->emp_id, )->value('site_id');
            if ($request->is_field_required == 'true') {
                $fieldRequired = 'Yes';
            } else {
                $fieldRequired = 'No';
            }

            if ($request->id >= 1) {
                $questions = Questions::where('id', $request->id)->update([
                    'section_id' => $request->section_id,
                    'questions' => $request->questions,
                    'role_type_id' => $request->role_type_id,
                    'lookup_parent_name' => $request->lookup_parent_name,
                    'field_type' => $request->field_type,
                    'sequence' => $request->sequence,
                    'is_field_required' => $fieldRequired,
                    'updated_by' => Auth::user()->emp_id,
                ]);
                return response(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'questions' => $questions]);
            } else {
                $questions = Questions::create([
                    'org_id' => $orgID,
                    'site_id' => $siteID,
                    'section_id' => $request->section_id,
                    'questions' => $request->questions,
                    'role_type_id' => $request->role_type_id,
                    'lookup_parent_name' => $request->lookup_parent_name,
                    'field_type' => $request->field_type,
                    'sequence' => $request->sequence,
                    'is_field_required' => $fieldRequired,
                    'status' => 1,
                    'created_by' => Auth::user()->emp_id,
                ]);

                return response(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'questions' => $questions]);
            }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function updateQuestionStatus(Request $request)
    {
        try {
            $question_update = Questions::where('id', $request->id)->first();
            if ($question_update->status == 1) {
                $active_status = Questions::where('id', $request->id)->update(['status' => 0]);
            } else {
                $active_status = Questions::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function updateSectionStatus(Request $request)
    {
        try {
            $section_update = Section::where('id', $request->id)->first();
            if ($section_update->status == 1) {
                $active_status = Section::where('id', $request->id)->update(['status' => 0]);
            } else {
                $active_status = Section::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deleteQuestion(Request $request)
    {
        try {

            $deleteQuestion = Questions::where('id', $request->id)->delete();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function deleteSections(Request $request)
    {
        try {

            $deleteSections = Section::where('id', $request->id)->delete();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchAlluserRoles()
    {
        try {
            $Role = Role::get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'roles' => $Role]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchAlllookupParent()
    {
        try {
            $lookup = LookUp::where('parent_id', 0)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'lookup' => $lookup]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function FetchQuestionByID($question_id)
    {
        try {
            $Questions = Questions::where('id', $question_id)->with('fetchsection')->first();
            if ($Questions->is_field_required == 'Yes') {
                $field = 1;
            } else {
                $field = 0;
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'question' => $Questions, 'field' => $field]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function FetchHRQuestions($emp_id)
    {
        try {
            $empQuestions = EmpSeperationProcess::where('emp_id', $emp_id)->where('submit_hr_questions', 1)->first();
            if ($empQuestions) {
                $checkSubmit = 1;
            } else {
                $checkSubmit = 0;
            }

            $questioncompleted = ExitInterviewProcess::where('emp_id', $emp_id)->where('created_by', '!=', $emp_id)->first();
            if ($questioncompleted) {
                $checkFinish = 1;
            } else {
                $checkFinish = 0;
            }

            $findHRrole = Role::where('rolename', 'HR')->value('id');
            $orgID = HrEmployee::where('id', Auth::user()->emp_id, )->value('org_id');
            $siteID = HrEmployee::where('id', Auth::user()->emp_id, )->value('site_id');

            $Questions = Questions::where('role_type_id', $findHRrole)->where('org_id', $orgID)->where('site_id', $siteID)->orderBy('sequence', 'ASC')->get();
            $lookup_values = [];
            $Questions->map(function ($item, $key) use ($lookup_values, $emp_id) {
                $answer = ExitInterviewProcess::where('emp_id', $emp_id)->where('question_id', $item->id)->value('question_ans');
                if ($item->lookup_parent_name) {
                    $lookup = LookUp::where('parent_id', 0)->get();
                    $lookID = LookUp::where('shortname', $item->lookup_parent_name)->value('id');
                    $lookupchilds = LookUp::where('parent_id', $lookID)->get();
                    if ($lookupchilds) {
                        foreach ($lookupchilds as $shortname) {
                            array_push($lookup_values, $shortname->shortname);
                        }
                    }
                }
                $item['lookup_values'] = $lookup_values;
                if ($item->field_type == 'CHECKBOX') {
                    $item['answer'] = json_decode($answer);
                } else {
                    $item['answer'] = $answer;
                }
            });

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'question' => $Questions, 'finish' => $checkFinish, 'submit' => $checkSubmit]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function FetchManagerQuestions($emp_id)
    {
        $emp_id = HrEmployee::where('slug', $emp_id)->value('id');
        $empQuestions = ExitInterviewProcess::where('emp_id', $emp_id)->first();
        $checkSubmit = 0;
        if ($empQuestions) {
            $checkFinish = 1;
            if ($empQuestions->final_submit == 1) {
                $checkSubmit = 1;
            } else {
                $checkSubmit = 0;
            }

        } else {
            $checkFinish = 0;
        }

        try {
            $findHRrole = Role::where('rolename', 'Manager')->value('id');
            $orgID = HrEmployee::where('id', Auth::user()->emp_id, )->value('org_id');
            $siteID = HrEmployee::where('id', Auth::user()->emp_id, )->value('site_id');
            if ($empQuestions) {
                $Questions = Questions::where('role_type_id', $findHRrole)->orderBy('sequence', 'ASC')->get();
                // $Questions = Questions::where('role_type_id', $findHRrole)->where('org_id', $orgID)->where('site_id', $siteID)->orderBy('sequence', 'ASC')->get();
                $lookup_values = [];
                $Questions->map(function ($item, $key) use ($lookup_values, $emp_id, $orgID, $siteID) {
                    $answer = "";
                    // if($item->questions=='Is Knowledge Transfer Given'){
                    //     $employee_details = HrEmployee::where('org_id',$orgID)->where('site_id',$siteID)->where('status',1)->get();
                    // }
                    if ($item->lookup_parent_name) {
                        if ($item->lookup_parent_name == 'Employee') {
                            $employee_details = HrEmployee::where('org_id', $orgID)->where('site_id', $siteID)->where('status', 1)->get();
                            if ($employee_details) {
                                foreach ($employee_details as $employee_full_name) {
                                    array_push($lookup_values, $employee_full_name->Full_Code);
                                }
                            }

                        } else {

                            $lookup = LookUp::where('parent_id', 0)->get();
                            $lookID = LookUp::where('shortname', $item->lookup_parent_name)->value('id');
                            $lookupchilds = LookUp::where('parent_id', $lookID)->get();
                            if ($lookupchilds) {
                                foreach ($lookupchilds as $shortname) {
                                    array_push($lookup_values, $shortname->shortname);
                                }
                            }
                        }
                    }
                    $answer = ExitInterviewProcess::where('emp_id', $emp_id)->where('question_id', $item->id)->value('question_ans');
                    $item['lookup_values'] = $lookup_values;
                    if ($item->field_type == 'CHECKBOX') {
                        $item['answer'] = json_decode($answer);
                    } else {
                        $item['answer'] = $answer;
                    }
                });
            } else {
                $Questions = Questions::where('role_type_id', $findHRrole)->orderBy('sequence', 'ASC')->get();
                // $Questions = Questions::where('role_type_id', $findHRrole)->where('org_id', $orgID)->where('site_id', $siteID)->orderBy('sequence', 'ASC')->get();
                $lookup_values = [];
                $Questions->map(function ($item, $key) use ($lookup_values, $orgID, $siteID) {
                    $answer = "";
                    if ($item->questions == 'Is Knowledge Transfer Given') {

                    }
                    if ($item->lookup_parent_name) {
                        if ($item->lookup_parent_name == 'Employee') {
                            $employee_details = HrEmployee::where('org_id', $orgID)->where('site_id', $siteID)->get();
                            if ($employee_details) {
                                foreach ($employee_details as $employee_full_name) {

                                    array_push($lookup_values, $employee_full_name->Full_Code);
                                }
                            }
                        } else {
                            $lookup = LookUp::where('parent_id', 0)->get();
                            $lookID = LookUp::where('shortname', $item->lookup_parent_name)->value('id');
                            $lookupchilds = LookUp::where('parent_id', $lookID)->get();
                            if ($lookupchilds) {
                                foreach ($lookupchilds as $shortname) {
                                    array_push($lookup_values, $shortname->shortname);
                                }
                            }
                        }
                    }
                    $item['lookup_values'] = $lookup_values;
                    if ($item->field_type == 'CHECKBOX') {
                        $item['answer'] = json_decode($answer);
                    } else {
                        $item['answer'] = $answer;
                    }
                });
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'question' => $Questions, 'finish' => $checkFinish, 'submit' => $checkSubmit]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function SaveHrAnswersforemp(Request $request)
    {
        try {
            $existProcess = EmpSeperationProcess::where('emp_id', $request->empID)->first();

            $currentDate = Carbon::now()->format('Y-m-d');

            foreach ($request->answer as $items) {
                $fieldcheck = Questions::where('id', $items['id'])->value('field_type');
                $AnswerExist = ExitInterviewProcess::where('emp_id', $request->empID)->where('question_id', $items['id'])->first();

                if ($AnswerExist) {
                    if ($fieldcheck == 'CHECKBOX') {
                        $ExitProcess = ExitInterviewProcess::where('question_id', $items['id'])->where('emp_id', $request->empID)->update([
                            'updated_by' => Auth::user()->emp_id,
                            'question_ans' => json_encode($items['answer']),
                            'updation_date' => $currentDate,
                        ]);
                    } else {
                        $ExitProcess = ExitInterviewProcess::where('question_id', $items['id'])->where('emp_id', $request->empID)->update([
                            'updated_by' => Auth::user()->emp_id,
                            'question_ans' => $items['answer'],
                            'updation_date' => $currentDate,
                        ]);
                    }

                } else {
                    if ($fieldcheck == 'CHECKBOX') {
                        $ExitProcess = ExitInterviewProcess::create([
                            'created_by' => Auth::user()->emp_id,
                            'emp_id' => $request->empID,
                            'question_id' => $items['id'],
                            'question_ans' => json_encode($items['answer']),
                            'creation_date' => $currentDate,
                        ]);
                    } else {
                        $ExitProcess = ExitInterviewProcess::create([
                            'created_by' => Auth::user()->emp_id,
                            'emp_id' => $request->empID,
                            'question_id' => $items['id'],
                            'question_ans' => $items['answer'],
                            'creation_date' => $currentDate,
                        ]);
                    }

                }
            }

            return response(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'ExitProcess' => $ExitProcess]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function saveEmployeeQuestionAnswer(Request $request)
    {

        try {
            if ($request->saveType == 'save' || $request->saveType == 'saveall') {
                $SubmitQuestion = EmpSeperationProcess::where('emp_id', $request->empID)->update([
                    'last_save' => 1,
                ]);
            }
            $currentDate = Carbon::now()->format('Y-m-d');
            foreach ($request->answer as $answer) {
                $fieldcheck = Questions::where('id', $answer['id'])->value('field_type');
                $existProcess = ExitInterviewProcess::where('emp_id', $request->empID)->where('question_id', $answer['id'])->first();
                if ($existProcess) {
                    if ($fieldcheck == 'CHECKBOX') {
                        $ExitProcess = ExitInterviewProcess::where('question_id', $answer['id'])->where('emp_id', $request->empID)->update([
                            'updated_by' => Auth::user()->emp_id,
                            'question_ans' => json_encode($answer['answer']),
                            'updation_date' => $currentDate,
                        ]);
                    } else {
                        $ExitProcess = ExitInterviewProcess::where('question_id', $answer['id'])->where('emp_id', $request->empID)->update([
                            'updated_by' => Auth::user()->emp_id,
                            'question_ans' => $answer['answer'],
                            'updation_date' => $currentDate,
                        ]);
                    }
                } else {
                    if ($fieldcheck == 'CHECKBOX') {
                        $ExitProcess = ExitInterviewProcess::create([
                            'created_by' => Auth::user()->emp_id,
                            'emp_id' => $request->empID,
                            'question_id' => $answer['id'],
                            'question_ans' => json_encode($answer['answer']),
                            'creation_date' => $currentDate,
                        ]);
                    } else {
                        $ExitProcess = ExitInterviewProcess::create([
                            'created_by' => Auth::user()->emp_id,
                            'emp_id' => $request->empID,
                            'question_id' => $answer['id'],
                            'question_ans' => $answer['answer'],
                            'creation_date' => $currentDate,
                        ]);
                    }
                }

            }

            return response(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'ExitProcess' => $ExitProcess]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function SaveManagerAnswersforemp(Request $request)
    {
        try {
            $empID = HrEmployee::where('slug', $request->empID)->value('id');
            $currentDate = Carbon::now()->format('Y-m-d');
            // $existProcess = ExitInterviewProcess::where('emp_id', $empID)->first();
            // if ($existProcess) {
            //     foreach ($request->answer as $items) {
            //         $ExitProcess = ExitInterviewProcess::where('question_id', $items['id'])->where('emp_id', $request->empID)->update([
            //             'updated_by' => Auth::user()->emp_id,
            //             'question_ans' => $items['answer'],
            //             'updation_date' => $currentDate,
            //         ]);
            //     }
            //     return response(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'ExitProcess' => $ExitProcess]);
            // } else {
            //     foreach ($request->answer as $items) {
            //         $ExitProcess = ExitInterviewProcess::create([
            //             'created_by' => Auth::user()->emp_id,
            //             'emp_id' => $request->empID,
            //             'question_id' => $items['id'],
            //             'question_ans' => $items['answer'],
            //             'creation_date' => $currentDate,
            //         ]);
            //     }
            //     return response(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'ExitProcess' => $ExitProcess]);
            // }
            foreach ($request->answer as $answer) {
                $fieldcheck = Questions::where('id', $answer['id'])->value('field_type');
                $existProcess = ExitInterviewProcess::where('emp_id', $empID)->where('question_id', $answer['id'])->first();
                if ($existProcess) {
                    if ($fieldcheck == 'CHECKBOX') {
                        $ExitProcess = ExitInterviewProcess::where('question_id', $answer['id'])->where('emp_id', $request->empID)->update([
                            'updated_by' => Auth::user()->emp_id,
                            'question_ans' => json_encode($answer['answer']),
                            'updation_date' => $currentDate,
                        ]);
                    } else {
                        $ExitProcess = ExitInterviewProcess::where('question_id', $answer['id'])->where('emp_id', $empID)->update([
                            'updated_by' => Auth::user()->emp_id,
                            'question_ans' => $answer['answer'],
                            'updation_date' => $currentDate,
                        ]);
                    }
                } else {
                    if ($fieldcheck == 'CHECKBOX') {
                        $ExitProcess = ExitInterviewProcess::create([
                            'created_by' => Auth::user()->emp_id,
                            'emp_id' => $empID,
                            'question_id' => $answer['id'],
                            'question_ans' => json_encode($answer['answer']),
                            'creation_date' => $currentDate,
                        ]);
                    } else {
                        $ExitProcess = ExitInterviewProcess::create([
                            'created_by' => Auth::user()->emp_id,
                            'emp_id' => $empID,
                            'question_id' => $answer['id'],
                            'question_ans' => $answer['answer'],
                            'creation_date' => $currentDate,
                        ]);
                    }
                }

            }
            return response(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'ExitProcess' => $ExitProcess]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function FinishHrAnswersforemp(Request $request)
    {
        try {
            $orgID = HrEmployee::where('id', $request->empID)->value('org_id');
            $siteID = HrEmployee::where('id', $request->empID)->value('site_id');
            $existProcessSubmit = EmpSeperationProcess::where('emp_id', $request->empID)->first();
            if ($existProcessSubmit) {
                EmpSeperationProcess::where('emp_id', $request->empID)->update([
                    'submit_hr_questions' => 1,
                ]);
            } else {
                EmpSeperationProcess::where('emp_id', $request->empID)->create([
                    'submit_hr_questions' => 1,
                    'emp_id' => $request->empID,
                    'site_id' => $siteID,
                    'org_id' => $orgID,
                ]);
            }

            $currentDate = Carbon::now()->format('Y-m-d');
            $existProcess = ExitInterviewProcess::where('emp_id', $request->empID)->where('created_by', '!=', $request->empID)->first();
            if ($existProcess) {
                foreach ($request->answer as $items) {
                    $ExitProcess = ExitInterviewProcess::where('question_id', $items['id'])->where('emp_id', $request->empID)->update([
                        'updated_by' => Auth::user()->emp_id,
                        'question_ans' => $items['answer'],
                        'updation_date' => $currentDate,
                        'final_submit' => 1,
                    ]);
                }
                return response(['status' => 'S', 'message' => trans('returnmessage.submittedsuccessfully'), 'ExitProcess' => $ExitProcess]);
            }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function FinishManagerAnswersforemp(Request $request)
    {
        try {
            $request['empID'] = HrEmployee::where('slug', $request->empID)->value('id');
            $currentDate = Carbon::now()->format('Y-m-d');
            $existProcess = ExitInterviewProcess::where('emp_id', $request->empID)->first();
            DB::beginTransaction();
            if ($existProcess) {
                foreach ($request->answer as $items) {
                    $ExitProcess = ExitInterviewProcess::where('question_id', $items['id'])->where('emp_id', $request->empID)->update([
                        'updated_by' => Auth::user()->emp_id,
                        'question_ans' => $items['answer'],
                        'updation_date' => $currentDate,
                        'final_submit' => 1,
                    ]);
                }
                $enable_noc_by_manager = 'Yes';
                $exit_interview_for_emp_enable = 'Yes';
                $EmployeeSep = EmpSeperationProcess::where('emp_id', $request['empID'])->update([
                    'primary_manager_id' => Auth::user()->emp_id,
                    'enable_noc_by_manager' => $enable_noc_by_manager,
                    'manager_approval_date' => $currentDate,
                    'status' => 'Approved',
                    'approver_id' => Auth::user()->emp_id,
                    'exit_interview_for_emp_enable' => $exit_interview_for_emp_enable,
                ]);
                DB::commit();
                return response(['status' => 'S', 'message' => trans('returnmessage.submittedsuccessfully'), 'ExitProcess' => $ExitProcess]);
            }

        } catch (Exception $e) {
            DB::Rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function MakeEmpInactive(Request $request)
    {
        try {

            $status = 0;
            DB::beginTransaction();
            $updateInactive = HrEmployee::where('id', $request->empID)->update([
                'status' => $status,
                'date_of_resignation' => $request->resigningDate,
            ]);

            $updateInactiveUser = User::where('emp_id', $request->empID)->update([
                'status' => $status,
            ]);
            DB::commit();
            return response(['status' => 'S', 'message' => trans('returnmessage.submittedsuccessfully')]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function FetchEmpAllLeaveDetails($emp_id)
    {
        try {
            $leavestatuslookup = LookUp::where('slug', 'leave_status')->where('longname', 'LEAVE_STATUS')->first();
            $approvedLongname = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Approved')->value('longname');
            $cancelledLongname = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Cancelled')->value('longname');
            $escalatedLongname = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Escalated')->value('longname');
            $pendingLongname = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Pending')->value('longname');
            $lopLongname = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'LOP')->value('longname');
            $rejectedLongname = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Rejected')->value('longname');
            $waitingLongname = LookUp::where('parent_id', $leavestatuslookup->id)->where('shortname', 'Waiting')->value('longname');

            $applied_leave = ApplyLeave::where('emp_id', $emp_id)->get();
            $approved_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $approvedLongname)->get();
            $cancelled_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $cancelledLongname)->get();
            $escalated_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $escalatedLongname)->get();
            $pending_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $pendingLongname)->get();
            $lop_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $lopLongname)->get();
            $rejecting_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $rejectedLongname)->get();
            $waiting_leave = ApplyLeave::where('emp_id', $emp_id)->where('status', $waitingLongname)->get();
            $appliedLeave = count($applied_leave);
            $approvedLeave = count($approved_leave);
            $cancelledLeave = count($cancelled_leave);
            $escalatedLeave = count($escalated_leave);
            $pendingLeave = count($pending_leave);
            $lopLeave = count($lop_leave);
            $rejectingLeave = count($rejecting_leave);
            $waitingLeave = count($waiting_leave);
            $hremployeeResigndate = HrEmployee::where('id', $emp_id)->value('date_of_resignation');
            $submitmakeinactive = 1;
            if ($hremployeeResigndate) {
                $submitmakeinactive = 0;
            }
            $tentactiveLastday = null;
            $lastWorkingDay = EmpSeperationProcess::where('emp_id', $emp_id)->value('tentative_last_working_day');
            if ($lastWorkingDay) {
                $tentactiveLastday = $lastWorkingDay;
            }
            $earnedleaveId = LeaveMaster::where('leave_name', 'Earned Leave')->value('id');
            $eLBalanace = 0;
            $availableEarnedLeave = LeaveBalanceHistory::where('emp_id', $emp_id)->where('leave_type_id', $earnedleaveId)
                ->orderBy('leave_total', 'desc')->first();
            if ($availableEarnedLeave) {
                $eLBalanace = $availableEarnedLeave->leave_total;
            }

            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'),
                'applied' => $appliedLeave,
                'approved' => $approvedLeave,
                'cancelled' => $cancelledLeave,
                'escalated' => $escalatedLeave,
                'pending' => $pendingLeave,
                'lop' => $lopLeave,
                'rejected' => $rejectingLeave,
                'waiting' => $waitingLeave,
                'LWD' => Carbon::parse($tentactiveLastday)->format('d-m-Y'),
                'resignDate' => $hremployeeResigndate,
                'available_EL' => $eLBalanace,
                'submittedornot' => $submitmakeinactive,
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchAllSections($emp_id)
    {
        $orgID = HrEmployee::where('id', $emp_id)->value('org_id');
        $siteID = HrEmployee::where('id', $emp_id)->value('site_id');
        try {
            $AllSections = Section::where('org_id', $orgID)->
                where('site_id', $siteID)->orWhere('org_id', null)->orWhere('site_id', null)
                ->with('fetchRoleName', 'fetchHeaderName')->get();
            $AllSections->map(function ($item, $key) {
                $visibleTo = Role::whereIn('id', json_decode($item->visible_to))->get();
                $item['visibleTo'] = $visibleTo;
            });
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'sections' => $AllSections]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function SaveSections(Request $request)
    {
        try {
            foreach ($request->section as $section) {
                if ($section['id'] >= 1) {
                    $section = Section::where('id', $section['id'])->update([
                        'parent_menu' => $section['parent_menu'],
                        'description' => $section['description'],
                        'section' => $section['section'],
                        'section_name' => $section['section_name'],
                        'visible_to' => json_encode($section['visible_to']),
                    ]);
                    return response(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
                } else {
                    $orgID = HrEmployee::where('id', $section['userID'])->value('org_id');
                    $siteID = HrEmployee::where('id', $section['userID'])->value('site_id');
                    $section = Section::create([
                        'site_id' => $siteID,
                        'org_id' => $orgID,
                        'parent_menu' => $section['parent_menu'],
                        'description' => $section['description'],
                        'section' => $section['section'],
                        'section_name' => $section['section_name'],
                        'visible_to' => json_encode($section['visible_to']),
                        'created_by' => $section['userID'],
                    ]);
                }
            }
            return response(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully')]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchsectionbyidforedit($id)
    {
        try {
            $Sections = Section::where('id', $id)->first();

            $visible_to = json_decode($Sections->visible_to);
            $item['visible_to'] = $visible_to;

            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'section' => $Sections, 'visible_to' => $visible_to]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchSectionNameFromHeader($id)
    {
        try {
            // $empOrgID = HrEmployee::where('id', Auth::user()->emp_id)->value('org_id');
            // $empSiteID = HrEmployee::where('id', Auth::user()->emp_id)->value('site_id');
            $section = Section::where('parent_menu', $id)->where('status', 1)->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'section' => $section]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchRolenamefromSection($id)
    {
        try {
            $section = Section::where('id', $id)->first();
            $visible_to = json_decode($section->visible_to);
            $role = Role::whereIn('id', $visible_to)->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'role' => $role]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchManagerNoc()
    {
        try {
            $user_id = Auth::user()->emp_id;
            // $user_details = EmpSeperationProcess::where('primary_manager_id', $user_id)->with('emp_details')->where('enable_noc_by_manager', 'Yes')->where('approved_behalf_id',null)->get();

            $user_details = EmpSeperationProcess::
                join('hr_employee', 'employee_seperation_process.emp_id', '=', 'hr_employee.id')
                ->with('emp_details')
                ->where('employee_seperation_process.enable_noc_by_manager', 'Yes')
                ->where('employee_seperation_process.primary_manager_id', $user_id)
                ->where('employee_seperation_process.approved_behalf_id', null)
            // ->where('hr_employee.date_of_resignation','!=',null)
                ->where('hr_employee.status', 1)
                ->select('employee_seperation_process.*')
                ->get();

            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'user_details' => $user_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchEmployeeSectionsforExit()
    {
        try {
            $exitInterviewLookupID = LookUp::where('slug', 'exit_interview_process')->where('longname', 'Exit Interview Process')->value('id');
            $empRoleID = Role::where('rolename', 'Employee')->value('id');
            $sectionArray = collect();
            $section = Section::where('parent_menu', $exitInterviewLookupID)->orderBy('section', 'ASC')->get();
            $section->map(function ($item, $key) use ($empRoleID, $sectionArray) {
                foreach (json_decode($item->visible_to) as $role) {
                    if ($empRoleID == $role) {
                        $sectionArray = $sectionArray->push(
                            $item
                        );
                    }
                }
            });

            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'section' => $sectionArray]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchEmpQuestionsfromSectionid(Request $request)
    {

        try {
            $EmpID = $request->emp_id;
            $RoleID = Role::where('rolename', 'Employee')->value('id');
            // $empOrgID = HrEmployee::where('id', Auth::user()->emp_id)->value('org_id');
            // $empSiteID = HrEmployee::where('id', Auth::user()->emp_id)->value('site_id');

            $checkFinalSubmit = EmpSeperationProcess::where('emp_id', $EmpID)->where('submit_emp_questions', 1)->first();
            if ($checkFinalSubmit) {
                $checksubmit = 1;
            } else {
                $checksubmit = 0;
            }

            $checklastsave = EmpSeperationProcess::where('emp_id', $EmpID)->where('last_save', 1)->first();
            if ($checklastsave) {
                $lastsave = 1;
            } else {
                $lastsave = 0;
            }

            if ($request->section_id >= 1) {
                $question = Questions::where('section_id', $request->section_id)->where('status', 1)->
                    where('role_type_id', $RoleID)->orderBy('sequence', 'ASC')->get();
                $lookup_values = [];
                $question->map(function ($item, $key) use ($lookup_values, $EmpID) {
                    $answer = "";
                    if ($item->lookup_parent_name) {
                        $lookup = LookUp::where('parent_id', 0)->get();
                        $lookID = LookUp::where('shortname', $item->lookup_parent_name)->value('id');
                        $lookupchilds = LookUp::where('parent_id', $lookID)->get();
                        if ($lookupchilds) {
                            foreach ($lookupchilds as $shortname) {
                                array_push($lookup_values, $shortname->shortname);
                            }
                        }
                    }
                    $answer = ExitInterviewProcess::where('emp_id', $EmpID)->where('question_id', $item->id)->value('question_ans');
                    $item['lookup_values'] = $lookup_values;
                    if ($item->field_type == 'CHECKBOX') {
                        $item['answer'] = json_decode($answer);
                    } else {
                        $item['answer'] = $answer;
                    }
                });
            } else {
                $exitInterviewLookupID = LookUp::where('slug', 'exit_interview_process')->where('longname', 'Exit Interview Process')->value('id');
                $empRoleID = Role::where('rolename', 'Employee')->value('id');
                $sectionArray = collect();
                $section = Section::where('parent_menu', $exitInterviewLookupID)->orderBy('section', 'ASC')->get();
                $section->map(function ($item, $key) use ($empRoleID, $sectionArray) {
                    foreach (json_decode($item->visible_to) as $role) {
                        if ($empRoleID == $role) {
                            $sectionArray = $sectionArray->push(
                                $item->id
                            );
                        }
                    }
                });

                $question = Questions::whereIn('section_id', $sectionArray)->where('questions.status', 1)
                    ->where('role_type_id', $RoleID)->join('question_sections', 'question_sections.id', 'questions.section_id')->select('questions.*', 'question_sections.section_name', 'question_sections.section')
                    ->orderBy('question_sections.section', 'ASC')->orderBy('questions.sequence', 'ASC')
                    ->get();

                $lookup_values = [];
                $question->map(function ($item, $key) use ($lookup_values, $EmpID) {
                    $answer = "";
                    if ($item->lookup_parent_name) {
                        $lookup = LookUp::where('parent_id', 0)->get();
                        $lookID = LookUp::where('shortname', $item->lookup_parent_name)->value('id');
                        $lookupchilds = LookUp::where('parent_id', $lookID)->get();
                        if ($lookupchilds) {
                            foreach ($lookupchilds as $shortname) {
                                array_push($lookup_values, $shortname->shortname);
                            }
                        }
                    }
                    $answer = ExitInterviewProcess::where('emp_id', $EmpID)->where('question_id', $item->id)->value('question_ans');
                    $item['lookup_values'] = $lookup_values;
                    if ($item->field_type == 'CHECKBOX') {
                        $item['answer'] = json_decode($answer);
                    } else {
                        $item['answer'] = $answer;
                    }
                });

            }
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'question' => $question, 'submit' => $checksubmit, 'lastsave' => $lastsave]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function SubmitEmpQuestions($emp_id)
    {
        try {
            $SubmitQuestion = EmpSeperationProcess::where('emp_id', $emp_id)->update([
                'submit_emp_questions' => 1,
            ]);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.submittedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    //EmployeeExitFormalitiesApiController

    //ess exit Interview Emp Details

//fetch based on emp ids:
    public function fetchExitInterviewEmpDetails($emp_id)
    {
        try {
            $emp_seperate = ExitInterviewEmpDetail::where('emp_id', $emp_id)->with('exitEmpDetails')->first();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $emp_seperate]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

//update and create exit interview emp details
    public function saveExitInterviewEmpDetails(Request $request)
    {
        try {
            $currenttime = date('Y-m-d h:i:s');
            $checkEmpExist = ExitInterviewEmpDetail::where('emp_id', $request->user_id)->first();
            if ($checkEmpExist) {
                $exit_interview_emp_details = ExitInterviewEmpDetail::where('emp_id', $request->user_id)
                    ->update([
                        'date_of_exit_interview' => $request->date_of_exit_interview,
                        'edit_flag' => $request->edit_flag,
                        'edit_status' => $request->edit_status,
                        'new_join_org_name' => $request->new_join_org_name,
                        'new_join_org_position' => $request->new_join_org_position,
                        'new_org_join_date' => $request->new_org_join_date,
                        'updated_by' => Auth::user()->emp_id,
                    ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'exit_interview_emp_details' => $exit_interview_emp_details]);
            } else {
                $exit_interview_emp_details = ExitInterviewEmpDetail::create([
                    'emp_id' => $request->user_id,
                    'empno' => $request->empNo,
                    'date_of_exit_interview' => $request->date_of_exit_interview,
                    'edit_flag' => $request->edit_flag,
                    'edit_status' => $request->edit_status,
                    'new_join_org_name' => $request->new_join_org_name,
                    'new_join_org_position' => $request->new_join_org_position,
                    'new_org_join_date' => $request->new_org_join_date,
                    'created_by' => Auth::user()->emp_id,
                    'created_at' => $currenttime,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'exit_interview_emp_details' => $exit_interview_emp_details]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);
        }
    }

//fetch edit details
    public function fetchExitInterviewEmpEdit($slug)
    {
        try {
            $exit_interview_emp_details = ExitInterviewEmpDetail::where('slug', $slug)->firstOrFail();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'exit_interview_emp_details' => $exit_interview_emp_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

//Employee full and final settlements

//fetch based on emp ids:
    public function fetchEmpFullFinalSettlement($emp_id)
    {
        try {
            $emp_full_final_settlement = EmpFullFinalSettelement::where('emp_id', $emp_id)->first();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_full_final_settlement' => $emp_full_final_settlement]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

//update and create exit interview emp details
    public function saveEmpFullFinalSettlement(Request $request)
    {
        try {
            $currenttime = date('Y-m-d h:i:s');
            if ($request->id > 0) {
                $exit_interview_emp_details = EmpFullFinalSettelement::where('id', $request->id)
                    ->update([
                        'emp_id' => $request->emp_id,
                        'date_of_full_and_final_settlement' => $request->date_of_full_and_final_settlement,
                        'amount_transferred' => $request->amount_transferred,
                        'mode_of_transfer' => $request->mode_of_transfer,
                        'releaving_documents_url' => $request->releaving_documents_url,
                        'transfer_reference' => $request->transfer_reference,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => $currenttime,
                    ]);

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'exit_interview_emp_details' => $exit_interview_emp_details]);

            } else {
                $exit_interview_emp_details = EmpFullFinalSettelement::create([
                    'emp_id' => $request->emp_id,
                    'date_of_full_and_final_settlement' => $request->date_of_full_and_final_settlement,
                    'amount_transferred' => $request->amount_transferred,
                    'mode_of_transfer' => $request->mode_of_transfer,
                    'releaving_documents_url' => $request->releaving_documents_url,
                    'transfer_reference' => $request->transfer_reference,
                    'created_by' => Auth::user()->id,
                    'created_at' => $currenttime,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'exit_interview_emp_details' => $exit_interview_emp_details]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);
        }
    }

//fetch edit details
    public function fetchEmpFullFinalSettlementEdit($slug)
    {
        try {
            $exit_interview_emp_details = EmpFullFinalSettelement::where('slug', $slug)->firstOrFail();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'exit_interview_emp_details' => $exit_interview_emp_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function saveEmpNewDetails(Request $request)
    {
        try {
            $checkEmpExist = ExitInterviewEmpDetail::where('emp_id', $request->user_id)->first();
            if ($checkEmpExist) {
                $saveNewDetails = ExitInterviewEmpDetail::where('emp_id', $request->user_id)->update([
                    'new_email_id' => $request->email,
                    'new_contact_no' => $request->mobile,
                    'new_address' => $request->address,
                ]);
            } else {
                $saveNewDetails = ExitInterviewEmpDetail::where('emp_id', $request->user_id)->create([
                    'empno' => $request->empNo,
                    'new_email_id' => $request->email,
                    'new_address' => $request->address,
                    'new_contact_no' => $request->mobile,
                    'emp_id' => $request->user_id,
                ]);
            }

            return response(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchEmpnewDetails($emp_id)
    {
        try {
            $details = ExitInterviewEmpDetail::where('emp_id', $emp_id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'details' => $details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    //check if the manager role

    public function checkIfManager($emp_id)
    {

        try {

            $manager_details = HrEmployee::where('id', $emp_id)->first();
            $employee_assigned = AssignManager::where('manager_id', $emp_id)->
                with(['emp_details' => function ($query) {
                $query->select('id', 'firstname', 'middlename', 'lastname', 'empno');
            }])
                ->where('is_primary', 1)->get();

            $message = $manager_details->Full_Code . " is Assigned as a Primary Manager for Employees, ensure to change the Primary Manager in order to Proceed";

            return response()->json(['status' => 'S', 'message' => $message, 'employee_assigned' => $employee_assigned]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }

    }

    public function fetchManagersFromOrganisation($emp_id)
    {
        try
        {

            // $checkwhichOrganisation = HrEmployee::where('id', $emp_id)->value('org_id');
            $user_id = Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id', $user_id)->value('site_id');

            $roleid = Role::where('rolename', "Manager")->first();
            $roleids = FndUserRoles::where('role_id', $roleid->id)->pluck('user_id');

            $getallemployees = HrEmployee::whereIn('id', $roleids)->where('id', '!=', $emp_id)->where('status', 1)->where('empno', "!=", null)->where('org_id', $org_id)->where('site_id', $site_id)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'allmanagers' => $getallemployees]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function CreateReportingManager(Request $request)
    {
        try
        {

            $todayDate = Carbon::now()->format('Y-m-d');
            foreach ($request->assigned_employees as $report_details) {

                $manager_id = $report_details['new_manager_id'];

                DB::beginTransaction();
                $updateoldmanager = AssignManager::where('emp_id', $report_details['emp_id'])->where('is_primary', 1)->update([
                    'is_primary' => 0,
                    'end_date' => $report_details['end_date'],
                ]);

                $daysToAdd = 1;
                $date = Carbon::parse($report_details['end_date'])->addDays($daysToAdd);

                $createnewmanager = AssignManager::create([
                    'emp_id' => $report_details['emp_id'],
                    // 'end_date' => $request->end_date,
                    'start_date' => $date,
                    'is_primary' => 1,
                    'manager_id' => $manager_id,
                ]);
                $manager_name = HrEmployee::where('id', $manager_id)->first();
                $JobHistory = JobHistory::where('job_status', 1)->where('emp_id', $report_details['emp_id'])->where('end_date', null)->update([
                    'last_reporting_manager' => $manager_name->Full_Code,
                ]);

                DB::commit();
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.reporting_to_updatedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }

    }

    public function fetchManagerProjectDetails(Request $request)
    {
        try {
            $emp_proeject_exist = PmoProject::with('manager_details')->where('project_manager_id', $request->emp_id)->where('active_flag', 1)->first();

            return response()->json(['status' => 'S', 'emp_proeject_exist' => $emp_proeject_exist]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);

        }

    }

    //System Admin NOC
    public function fetchSystemAdmins($emp_id)
    {
        try
        {
            $roleid = Role::where('rolename', "System Admin")->first();
            $roleids = FndUserRoles::where('role_id', $roleid->id)->pluck('user_id');

            $checkwhichOrganisation = HrEmployee::where('id', $emp_id)->value('org_id');
            $checkwhichSite = HrEmployee::where('id', $emp_id)->value('site_id');
            $getallemployees = HrEmployee::whereIn('id', $roleids)
                ->where('org_id', $checkwhichOrganisation)
                ->where('site_id', $checkwhichSite)
                ->where('id', '!=', $emp_id)
                ->where('status', 1)
                ->where('empno', "!=", null)
                ->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'allmanagers' => $getallemployees]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchSystemAdminNoc()
    {
        try {
            $user_id = Auth::user()->emp_id;

            $fndroleids = FndUserRoles::where('user_id', $user_id)->pluck('role_id');

            $roleid = Role::whereIN('id', $fndroleids)->pluck('role_display_name');

            if ($roleid->contains('SuperUser')) {
                $roles = Role::orderBy('created_at', 'desc')->get();
            }

            $user_details = EmpSeperationProcess::
                join('hr_employee', 'employee_seperation_process.emp_id', '=', 'hr_employee.id')
                ->with('emp_details')
                ->where('employee_seperation_process.enable_noc_by_system_admin', 'Yes')
                ->where('employee_seperation_process.system_admin_id', $user_id)
                ->where('hr_employee.status', 1)
                ->select('employee_seperation_process.*')
                ->get();

            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'user_details' => $user_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    //fetch System Admin Questions

    public function FetchSystemAdminQuestions($emp_id)
    {

        $emp_id = HrEmployee::where('slug', $emp_id)->value('id');

        $system_admin_id = EmpSeperationProcess::where('emp_id', $emp_id)->value('system_admin_id');

        $empQuestions = EmpSeperationProcess::where('emp_id', $emp_id)->where('submit_system_admin_questions', 1)->first();
        if ($empQuestions) {

            $checkSubmit = 1;
        } else {
            $checkSubmit = 0;
        }

        // $empQuestions = ExitInterviewProcess::where('emp_id', $emp_id)->first();
        $questioncompleted = ExitInterviewProcess::where('emp_id', $emp_id)->where('created_by', $system_admin_id)->first();

        if ($questioncompleted) {
            $checkFinish = 1;
        } else {
            $checkFinish = 0;
        }

        try {
            $findHRrole = Role::where('rolename', 'System Admin')->value('id');
            $orgID = HrEmployee::where('id', Auth::user()->emp_id, )->value('org_id');
            $siteID = HrEmployee::where('id', Auth::user()->emp_id, )->value('site_id');
            // if ($empQuestions) {
            $Questions = Questions::where('role_type_id', $findHRrole)->orderBy('sequence', 'ASC')->get();
            // $Questions = Questions::where('role_type_id', $findHRrole)->where('org_id', $orgID)->where('site_id', $siteID)->orderBy('sequence', 'ASC')->get();
            $lookup_values = [];
            $Questions->map(function ($item, $key) use ($lookup_values, $emp_id, $orgID, $siteID) {
                $answer = "";
                // if($item->questions=='Is Knowledge Transfer Given'){
                //     $employee_details = HrEmployee::where('org_id',$orgID)->where('site_id',$siteID)->where('status',1)->get();
                // }
                if ($item->lookup_parent_name) {
                    if ($item->lookup_parent_name == 'Employee') {
                        $employee_details = HrEmployee::where('org_id', $orgID)->where('site_id', $siteID)->where('status', 1)->get();
                        if ($employee_details) {
                            foreach ($employee_details as $employee_full_name) {
                                array_push($lookup_values, $employee_full_name->Full_Code);
                            }
                        }

                    } else {

                        $lookup = LookUp::where('parent_id', 0)->get();
                        $lookID = LookUp::where('shortname', $item->lookup_parent_name)->value('id');
                        $lookupchilds = LookUp::where('parent_id', $lookID)->get();
                        if ($lookupchilds) {
                            foreach ($lookupchilds as $shortname) {
                                array_push($lookup_values, $shortname->shortname);
                            }
                        }
                    }
                }
                $answer = ExitInterviewProcess::where('emp_id', $emp_id)->where('question_id', $item->id)->value('question_ans');
                $item['lookup_values'] = $lookup_values;
                if ($item->field_type == 'CHECKBOX') {
                    $item['answer'] = json_decode($answer);
                } else {
                    $item['answer'] = $answer;
                }
            });
            // } else {
            //     $Questions = Questions::where('role_type_id', $findHRrole)->orderBy('sequence', 'ASC')->get();
            //     // $Questions = Questions::where('role_type_id', $findHRrole)->where('org_id', $orgID)->where('site_id', $siteID)->orderBy('sequence', 'ASC')->get();
            //     $lookup_values = [];
            //     $Questions->map(function ($item, $key) use ($lookup_values, $orgID, $siteID) {
            //         $answer = "";
            //         if ($item->questions == 'Is Knowledge Transfer Given') {

            //         }
            //         if ($item->lookup_parent_name) {
            //             if ($item->lookup_parent_name == 'Employee') {
            //                 $employee_details = HrEmployee::where('org_id', $orgID)->where('site_id', $siteID)->get();
            //                 if ($employee_details) {
            //                     foreach ($employee_details as $employee_full_name) {

            //                         array_push($lookup_values, $employee_full_name->Full_Code);
            //                     }
            //                 }
            //             } else {
            //                 $lookup = LookUp::where('parent_id', 0)->get();
            //                 $lookID = LookUp::where('shortname', $item->lookup_parent_name)->value('id');
            //                 $lookupchilds = LookUp::where('parent_id', $lookID)->get();
            //                 if ($lookupchilds) {
            //                     foreach ($lookupchilds as $shortname) {
            //                         array_push($lookup_values, $shortname->shortname);
            //                     }
            //                 }
            //             }
            //         }
            //         $item['lookup_values'] = $lookup_values;
            //         if ($item->field_type == 'CHECKBOX') {
            //             $item['answer'] = json_decode($answer);
            //         } else {
            //             $item['answer'] = $answer;
            //         }
            //     });
            // }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'question' => $Questions, 'finish' => $checkFinish, 'submit' => $checkSubmit]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function SaveSystemAdminAnswersforemp(Request $request)
    {
        try {
            $empID = HrEmployee::where('slug', $request->empID)->value('id');
            $currentDate = Carbon::now()->format('Y-m-d');
            // $existProcess = ExitInterviewProcess::where('emp_id', $empID)->first();
            // if ($existProcess) {
            //     foreach ($request->answer as $items) {
            //         $ExitProcess = ExitInterviewProcess::where('question_id', $items['id'])->where('emp_id', $request->empID)->update([
            //             'updated_by' => Auth::user()->emp_id,
            //             'question_ans' => $items['answer'],
            //             'updation_date' => $currentDate,
            //         ]);
            //     }
            //     return response(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'ExitProcess' => $ExitProcess]);
            // } else {
            //     foreach ($request->answer as $items) {
            //         $ExitProcess = ExitInterviewProcess::create([
            //             'created_by' => Auth::user()->emp_id,
            //             'emp_id' => $request->empID,
            //             'question_id' => $items['id'],
            //             'question_ans' => $items['answer'],
            //             'creation_date' => $currentDate,
            //         ]);
            //     }
            //     return response(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'ExitProcess' => $ExitProcess]);
            // }
            foreach ($request->answer as $answer) {
                $fieldcheck = Questions::where('id', $answer['id'])->value('field_type');
                $existProcess = ExitInterviewProcess::where('emp_id', $empID)->where('question_id', $answer['id'])->first();
                if ($existProcess) {
                    if ($fieldcheck == 'CHECKBOX') {
                        $ExitProcess = ExitInterviewProcess::where('question_id', $answer['id'])->where('emp_id', $request->empID)->update([
                            'updated_by' => Auth::user()->emp_id,
                            'question_ans' => json_encode($answer['answer']),
                            'updation_date' => $currentDate,
                        ]);
                    } else {
                        $ExitProcess = ExitInterviewProcess::where('question_id', $answer['id'])->where('emp_id', $empID)->update([
                            'updated_by' => Auth::user()->emp_id,
                            'question_ans' => $answer['answer'],
                            'updation_date' => $currentDate,
                        ]);
                    }
                } else {
                    if ($fieldcheck == 'CHECKBOX') {
                        $ExitProcess = ExitInterviewProcess::create([
                            'created_by' => Auth::user()->emp_id,
                            'emp_id' => $empID,
                            'question_id' => $answer['id'],
                            'question_ans' => json_encode($answer['answer']),
                            'creation_date' => $currentDate,
                        ]);
                    } else {
                        $ExitProcess = ExitInterviewProcess::create([
                            'created_by' => Auth::user()->emp_id,
                            'emp_id' => $empID,
                            'question_id' => $answer['id'],
                            'question_ans' => $answer['answer'],
                            'creation_date' => $currentDate,
                        ]);
                    }
                }

            }
            return response(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'ExitProcess' => $ExitProcess]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function FinishSystemAdminAnswersforemp(Request $request)
    {
        try {
            $currentDate = Carbon::now()->format('Y-m-d');
            $user_id = Auth::user()->emp_id;
            $request['empID'] = HrEmployee::where('slug', $request->empID)->value('id');
            $orgID = HrEmployee::where('id', $request->empID)->value('org_id');
            $siteID = HrEmployee::where('id', $request->empID)->value('site_id');
            $existProcessSubmit = EmpSeperationProcess::where('emp_id', $request->empID)->first();
            if ($existProcessSubmit) {
                EmpSeperationProcess::where('emp_id', $request->empID)->update([
                    'submit_system_admin_questions' => 1,
                    'system_admin_approval_date' => $currentDate,
                ]);
            } else {
                EmpSeperationProcess::where('emp_id', $request->empID)->create([
                    'submit_system_admin_questions' => 1,
                    'system_admin_approval_date' => $currentDate,
                    'emp_id' => $request->empID,
                    'site_id' => $siteID,
                    'org_id' => $orgID,
                ]);
            }

            $currentDate = Carbon::now()->format('Y-m-d');
            // $existProcess = ExitInterviewProcess::where('emp_id', $request->empID)->where('created_by', '!=', $request->empID)->first();
            // if ($existProcess) {
            foreach ($request->answer as $items) {
                $ExitProcess = ExitInterviewProcess::where('question_id', $items['id'])->where('emp_id', $request->empID)->update([
                    'updated_by' => Auth::user()->emp_id,
                    'question_ans' => $items['answer'],
                    'updation_date' => $currentDate,
                    'final_submit' => 1,
                ]);
            }
            return response(['status' => 'S', 'message' => trans('returnmessage.submittedsuccessfully'), 'ExitProcess' => $ExitProcess]);
            // }

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function cancelEmpSeperation(Request $request)
    {
        try
        {
            $last_resign_date = EmpSeperationProcess::where('emp_id', $request->emp_id)->first();
           if($last_resign_date->relieving_date){
              $resign_date = $last_resign_date->relieving_date;
           }
           else{
            $resign_date = $last_resign_date->resignation_submitted_on;
           }
           $todayDate = Carbon::now()->format('Y-m-d');
            DB::beginTransaction();
            $delete_emp_seperation = EmpSeperationProcess::where('emp_id', $request->emp_id)->delete();
            $delete_hr_questions = ExitInterviewProcess::where('emp_id', $request->emp_id)->delete();
            $check_user_status = User::where('emp_id',$request->emp_id)->value('status');
            if($check_user_status==0){
                $update_status_user =  User::where('emp_id',$request->emp_id)->update([
                    'status' => 1,
                ]);
            }
            $check_hr_emp_status = HrEmployee::where('id',$request->emp_id)->value('status');
            if($check_hr_emp_status==0){
                $update_status_hr_emp =  HrEmployee::where('id',$request->emp_id)->update([
                    'status' => 1,
                ]);
            }
            $cancel_process_exist = CancelResignation::where('emp_id', $request->emp_id)->orderBy('no_of_times_cancelled', 'DESC')->first();
            if ($cancel_process_exist) {
                $seq = $cancel_process_exist->no_of_times_cancelled + 1;
            } else {
                $seq = 0;
            }
            $create_reamrk = CancelResignation::create([
                'emp_id' => $request->emp_id,
                'no_of_times_cancelled' => $seq,
                'remark' => $request->remark,
                'resigned_date' => $resign_date,
                'created_at' => $todayDate,
                'created_by' => Auth::user()->emp_id,
            ]);
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            DB::Rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
}

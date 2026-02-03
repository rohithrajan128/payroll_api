<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\CustomClass\CustomFunctions;
use App\Http\Controllers\Controller;
use App\Models\AssignManager;
use App\Models\HrEmployee;
use App\Models\Lead;
use App\Models\LeadComments;
use App\Models\LeadContact;
use App\Models\LeadDocument;
use App\Models\LeadFollowup;
use App\Models\LeadLogCall;
use App\Models\LeadMeeting;
use App\Models\SystemParameters;
use Carbon\Carbon;
use DateTime;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class LeadsApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $user_data = Auth::user();
            $org_id = $user_data->hr_employee->org_id;
            $emp_id = $user_data->hr_employee->id;
            $roles = $user_data->hr_employee->emprole_name;

            $lead_status = $request->status;
            if (in_array('HR', $roles->toArray())) {
                $users = HrEmployee::where('org_id', $org_id)->pluck('id');
                if ($lead_status == 'All') {
                    $leads = Lead::whereIn('created_by', $users)->with('fetchcountry')->orderBy('favourite', 'DESC')->get();
                } else {
                    $leads = Lead::where('lead_status', $lead_status)->whereIn('created_by', $users)->with('fetchcountry')->orderBy('favourite', 'DESC')->get();
                }

            } else {
                if (in_array('Manager', $roles->toArray())) {
                    $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
                    $empids->push($emp_id);
                    if ($lead_status == 'All') {
                        $leads = Lead::whereIn('created_by', $empids)->with('fetchcountry')->orderBy('favourite', 'DESC')->get();
                    } else {
                        $leads = Lead::where('lead_status', $lead_status)->whereIn('created_by', $empids)->with('fetchcountry')->orderBy('favourite', 'DESC')->get();
                    }
                } else {
                    if ($lead_status == 'All') {
                        $leads = Lead::where('created_by', $emp_id)->with('fetchcountry')->orderBy('favourite', 'DESC')->get();
                    } else {
                        $leads = Lead::where('lead_status', $lead_status)->where('created_by', $emp_id)->with('fetchcountry')->orderBy('favourite', 'DESC')->get();

                    }
                }
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leads' => $leads]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $exists = Lead::where('name', $request->name)->first();
            if ($exists) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.company_exists')]);
            }
            $data = $request->all();
            $data['created_by'] = Auth::user()->emp_id;
            $data['updated_by'] = Auth::user()->emp_id;
            $leads = Lead::create($data);
            $primary_contact = $request->primary_contact;
            $primary_contact['lead_id'] = $leads['id'];
            LeadContact::create($primary_contact);
            CustomFunctions::leadTimelineUpdate($leads->id, Auth::user()->emp_id, 'create_lead', $leads->name);
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.leadsuccess')]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $lead = Lead::with('fetchcountry', 'fetchstate', 'fetchcity', 'fetchcurrency', 'fetchleadowner')->findOrFail($id);
            if($lead->lead_status == 'New'){
                $lead['status_color'] = '#E91E63';
            }
            else if($lead->lead_status == 'Keeping in touch'){
                $lead['status_color'] = 'primary';
            }
            else if($lead->lead_status == 'Disqualified'){
                $lead['status_color'] = 'error';
            }
            else if($lead->lead_status == 'Converted'){
                $lead['status_color'] = 'success';
            }
            else if($lead->lead_status == 'Sales Ready'){
                $lead['status_color'] = '#9C27B0';
            }
            else{
                $lead['status_color'] = 'warning';
            }  
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'lead' => $lead]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['updated_by'] = Auth::user()->emp_id;
            $lead = Lead::findOrFail($id);
            $lead->update($data);

            $primary_contact = $request->primary_contact;
            $leadContact = LeadContact::findOrFail($primary_contact['id']);
            $leadContact->update($primary_contact);
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            Log::info($e);
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            Lead::destroy($id);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.lead_deleted')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error' => $e->getMessage()]);
        }
    }
    public function getContactLead($id)
    {
        try {
            $contact_lead = LeadContact::where('lead_id', $id)->orderBy('is_primary', 'desc')->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'contact_lead' => $contact_lead]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createContactLeadDetails(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $primary_or_not = 0;
            if ($request->is_primary == 'true' || $request->is_primary == true || $request->is_primary == 1) {
                $primary_or_not = 1;
            } else {
                $primary_or_not = 0;
            }
            if ($request->id > 0) {
                $data = $request->all();
                $data['is_primary'] = $primary_or_not;
                $ContactDetails = LeadContact::findOrFail($request->id);
                $ContactDetails->update($data);
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'update_contact', $data['contact_name']);
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'ContactDetails' => $ContactDetails]);
            } else {
                $data = $request->all();
                $data['is_primary'] = $primary_or_not;
                $data['status'] = 1;
                $ContactDetails = LeadContact::create($data);
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'create_contact', $ContactDetails->contact_name);
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'ContactDetails' => $ContactDetails]);
            }
        } catch (\Exception $e) {
            DB::Rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function deletecontactLead($id)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $data = LeadContact::where('id', $id)->first();
            LeadContact::where('id', $id)->delete();
            CustomFunctions::leadTimelineUpdate($data->lead_id, $user->hr_employee->id, 'delete_contact', $data->contact_name);
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddelorg'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchContactLeadEdit($id)
    {
        try {
            $contactlead = LeadContact::where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'data' => $contactlead]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchLeadContacts(Request $request)
    {
        try {
            $leadcontacts = LeadContact::where('lead_id', $request->lead_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'leadcontacts' => $leadcontacts]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function updateLeadContactStatus(Request $request)
    {

        try {
            $lead_update = LeadContact::where('id', $request->id)->first();
            if ($lead_update->status == 1) {
                $active_status = LeadContact::where('id', $request->id)->update(['status' => 0]);
            } else {
                $active_status = LeadContact::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchLeadDocument($id)
    {
        try {
            $lead_docs = LeadDocument::where('lead_id', $id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'data' => $lead_docs]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function SaveLeadDocument(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            if ($request->id > 0) {
                $data = $request->all();
                $data['status'] = 1;
                $data['updated_by'] = Auth::user()->emp_id;
                $LeadDocument = LeadDocument::findOrFail($request->id);
                $LeadDocument->update($data);
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'update_document', $data['document_name']);
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'LeadDocument' => $LeadDocument]);
            } else {
                $data = $request->all();
                $data['status'] = 1;
                $data['created_by'] = Auth::user()->emp_id;
                $data['updated_by'] = Auth::user()->emp_id;
                $LeadDocument = LeadDocument::create($data);

                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'create_document', $LeadDocument->document_name);
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'LeadDocument' => $LeadDocument]);
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    public function deleteLeadDocument($id)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $data = LeadDocument::where('id', $id)->first();
            LeadDocument::where('id', $id)->delete();
            CustomFunctions::leadTimelineUpdate($data->lead_id, $user->hr_employee->id, 'delete_document', $data->document_name);
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddeledu'), 'errordata' => $e->getmessage()]);
        }
    }

    public function updateLeadDocumentStatus(Request $request)
    {

        try {
            $lead_update = LeadDocument::where('id', $request->id)->first();
            if ($lead_update->status == 1) {
                $active_status = LeadDocument::where('id', $request->id)->update(['status' => 0]);
            } else {
                $active_status = LeadDocument::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchleadDocEdit($id)
    {
        try {
            $doclead = LeadDocument::where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'data' => $doclead]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function updateLeadStatus(Request $request)
    {

        try {
            $lead_update = Lead::where('id', $request->id)->first();
            if ($lead_update->status == 1) {
                $active_status = Lead::where('id', $request->id)->update(['status' => 0]);
            } else {
                $active_status = Lead::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function updateLeadFavourite(Request $request)
    {

        try {
            $fav_update = Lead::where('id', $request->id)->first();
            if ($fav_update->favourite == 1) {
                $lead_favourite = Lead::where('id', $request->id)->update(['favourite' => 0]);
            } else {
                $lead_favourite = Lead::where('id', $request->id)->update(['favourite' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchLeadownersbyrole(Request $request)
    {
        try {
            $user = Auth::user();
            $org_id = $user->hr_employee->org_id;
            $emp_id = $user->hr_employee->id;
            $roles = $user->hr_employee->emprole_name;

            if (in_array('HR', $roles->toArray())) {
                $users = HrEmployee::where('org_id', $org_id)->get(['id', 'firstname', 'middlename', 'lastname', 'empno'])->makeHidden(['emprole_name', 'full_name', 'fulllocation', 'fulladdress', 'org_name', 'full_details', "min_education", "employee_type", "employee_status", "designation", "user_email", "department"]);
            } else {
                if (in_array('Manager', $roles->toArray())) {
                    $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
                    $empids->push($emp_id);
                    $users = HrEmployee::whereIn('id', $empids)->get(['id', 'firstname', 'middlename', 'lastname', 'empno'])->makeHidden(['emprole_name', 'full_name', 'fulllocation', 'fulladdress', 'org_name', 'full_details', "min_education", "employee_type", "employee_status", "designation", "user_email", "department"]);
                } else {
                    $users = HrEmployee::where('id', $emp_id)->get(['id', 'firstname', 'middlename', 'lastname', 'empno'])->makeHidden(['emprole_name', 'full_name', 'fulllocation', 'fulladdress', 'org_name', 'full_details', "min_education", "employee_type", "employee_status", "designation", "user_email", "department"]);
                }
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'lead_owners' => $users]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createLeadNotes(Request $request)
    {
        try {
            DB::beginTransaction();
            $logged_in_employee = Auth::user();
            $data = $request->all();
            $data['title'] = 'Your title';
            $data['created_by'] = $logged_in_employee->hr_employee->id;
            $data['updated_by'] = $logged_in_employee->hr_employee->id;
            $data = LeadComments::create($data);
            CustomFunctions::leadTimelineUpdate($request->lead_id, $logged_in_employee->hr_employee->id, 'create_note');
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function getLeadNotes(Request $request)
    {
        try {
            if ($request->has('view')) {
                $notes = LeadComments::latest()->take(3)->where('lead_id', $request->lead_id)->get();
            } else {
                $notes = LeadComments::latest()->where('lead_id', $request->lead_id)->get();
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'notes' => $notes]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function updateLeadNotes(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $data = $request->all();
            $data['updated_by'] = $user->hr_employee->id;
            $lead = LeadComments::findOrFail($request->id);
            $lead->update($data);
            CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'update_note');
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function deleteLeadNote($id)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $note = LeadComments::where('id', $id)->first();
            LeadComments::destroy($id);
            CustomFunctions::leadTimelineUpdate($note->lead_id, $user->hr_employee->id, 'delete_note');
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function updateLeadTypeStatus(Request $request)
    {
        try {
            $user = Auth::user();
            $current_status = Lead::where('id', $request->lead_id)->value('lead_status');
            $active_status = Lead::where('id', $request->lead_id)->update(['lead_status' => $request->status]);
            CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'status_update', $current_status, $request->status);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.status_update_success')]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function updateLeadLogo(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            Lead::where('id', $request->id)->update([
                'logo' => $request->logo,
            ]);
            CustomFunctions::leadTimelineUpdate($request->id, $user->hr_employee->id, 'update_logo');
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function updateLeadCategory(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $current_category = Lead::where('id', $request->id)->value('lead_type');
            Lead::where('id', $request->id)->update([
                'lead_type' => $request->lead_type,
            ]);
            CustomFunctions::leadTimelineUpdate($request->id, $user->hr_employee->id, 'update_category', $current_category, $request->lead_type);
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function updatePrimaryContact(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = Auth::user();

            $f_data = LeadContact::where('lead_id', $request->lead_id)->where('is_primary', 1)->first(['id', 'salutation', 'contact_name']);
            $t_data = LeadContact::where('lead_id', $request->lead_id)->where('id', $request->contact_id)->first(['id', 'salutation', 'contact_name']);

            if ($f_data) {
                $from = $f_data->salutation . ' ' . $f_data->contact_name;
            }

            $to = $t_data->salutation . ' ' . $t_data->contact_name;

            LeadContact::where('lead_id', $request->lead_id)->update([
                'is_primary' => 0,
            ]);
            LeadContact::where('id', $request->contact_id)->where('lead_id', $request->lead_id)->update([
                'is_primary' => 1,
            ]);

            if ($f_data) {
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'p_contact_update', $from, $to);
            } else {
                CustomFunctions::leadTimelineUpdate($request->lead_id, $user->hr_employee->id, 'make_primary_contact', $to);
            }
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            Log::info($e);
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchLeadCount(Request $request)
    {
        try {
            $count['new'] = 0;
            $count['kit'] = 0;
            $count['lp'] = 0;
            $count['sr'] = 0;
            $count['cnv'] = 0;
            $count['dis'] = 0;
            if (in_array('HR', $request->roles)) {
                $users = HrEmployee::where('org_id', $request->org_id)->pluck('id');
                $leads = Lead::whereIn('created_by', $users)->get(['id', 'lead_status']);

            } else {
                if (in_array('Manager', $request->roles)) {
                    $empids = AssignManager::where('manager_id', $request->emp_id)->pluck('emp_id');
                    $empids->push($request->emp_id);
                    $leads = Lead::whereIn('created_by', $empids)->get(['id', 'lead_status']);
                } else {
                    $leads = Lead::where('created_by', $request->emp_id)->get(['id', 'lead_status']);
                }
            }
            foreach ($leads as $lead) {
                switch ($lead->lead_status) {
                    case 'New':
                        $count['new']++;
                        break;
                    case 'Keeping in touch':
                        $count['kit']++;
                        break;
                    case 'Looks promising':
                        $count['lp']++;
                        break;
                    case 'Sales Ready':
                        $count['sr']++;
                        break;
                    case 'Converted':
                        $count['cnv']++;
                        break;
                    case 'Disqualified':
                        $count['dis']++;
                        break;
                    default:
                        break;
                }
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'count' => $count]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchLeadChart(Request $request)
    {
        try {
            if (in_array('HR', $request->roles)) {
                $users = HrEmployee::where('org_id', $request->org_id)->pluck('id');
                $leads = Lead::whereIn('created_by', $users)->get(['id', 'name', 'created_at'])->makeHidden(['primary_contact']);

            } else {
                if (in_array('Manager', $request->roles)) {
                    $empids = AssignManager::where('manager_id', $request->emp_id)->pluck('emp_id');
                    $empids->push($request->emp_id);
                    $leads = Lead::whereIn('created_by', $empids)->get(['id', 'name', 'created_at'])->makeHidden(['primary_contact']);
                } else {
                    $leads = Lead::where('created_by', $request->emp_id)->get(['id', 'name', 'created_at'])->makeHidden(['primary_contact']);
                }
            }

            $sys_fin_start_day = SystemParameters::where('parameter_name', 'FIN_START_DAY_MONTH')->first();
            $sys_fin_end_day = SystemParameters::where('parameter_name', 'FIN_END_DAY_MONTH')->first();
            $start_date_fin_year = (new DateTime($sys_fin_start_day->parameter_value . '-' . Carbon::now()))->format('Y-m-d');
            $end_date_fin_year = (new DateTime($sys_fin_end_day->parameter_value . '-' . Carbon::now()->addYears(1)))->format('Y-m-d');

            $year_range = Carbon::parse($start_date_fin_year)->format('Y') . '-' . Carbon::parse($end_date_fin_year)->format('Y');

            $months = [];
            $lead_months = [];
            $lead_counts = [];

            $start_date = Carbon::parse($start_date_fin_year)->format('Y-m-d');
            $end_date = Carbon::parse($end_date_fin_year)->format('Y-m-d');

            while ($start_date <= $end_date) {
                $months[] = Carbon::parse($start_date)->format('M');
                $lead_months[] = Carbon::parse($start_date)->format('m-Y');
                $start_date = Carbon::parse($start_date)->addMonth();
            }
            foreach ($lead_months as $key => $month) {
                $lead_counts[$key] = 0;
                foreach ($leads as $lead) {
                    if (Carbon::parse($lead['created_at'])->format('m-Y') == $month) {
                        $lead_counts[$key]++;
                    }
                }
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'months' => $months, 'lead_counts' => $lead_counts, 'year_range' => $year_range]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchLeadCountDetails(Request $request)
    {
        try {
            // $user = Auth::user();
            // $org_id = $user->hr_employee->org_id;
            // $emp_id = $user->hr_employee->id;
            // $roles = $user->hr_employee->emprole_name;

            // if (in_array('HR', $roles->toArray())) {
            //     $users = HrEmployee::where('org_id', $org_id)->pluck('id');
            //     $leads = Lead::whereIn('created_by', $users)->pluck('id');
            // } else {
            //     if (in_array('Manager', $roles)) {
            //         $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
            //         $empids->push($emp_id);
            //         $leads = Lead::whereIn('created_by', $empids)->pluck('id');
            //     } else {
            //         $leads = Lead::where('created_by', Auth::user()->emp_id)->pluck('id');
            //     }
            // }
            $followup_data = LeadFollowup::get();
            $followup['scheduled'] = $followup_data->where('completion_status', 'scheduled')->count();
            $followup['done'] = $followup_data->where('completion_status', 'completed')->count();

            $meeting_data = LeadMeeting::get();
            $meeting['scheduled'] = $meeting_data->where('completion_status', 'scheduled')->count();
            $meeting['done'] = $meeting_data->where('completion_status', 'completed')->count();

            $calls_data = LeadLogCall::get();
            $calls['scheduled'] = $calls_data->where('status', 'schedule_call')->count();
            $calls['done'] = $calls_data->where('status', 'completed_call')->count();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'followup' => $followup, 'meeting' => $meeting, 'calls' => $calls]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function getLeadsList()
    {
        try {
            $user_data = Auth::user();
            $org_id = $user_data->hr_employee->org_id;
            $emp_id = $user_data->hr_employee->id;
            $roles = $user_data->hr_employee->emprole_name;

            if (in_array('HR', $roles->toArray())) {
                $users = HrEmployee::where('org_id', $org_id)->pluck('id');
                $leads = Lead::whereIn('created_by', $users)->orderBy('favourite', 'DESC')->get(['id', 'name', 'created_by', 'favourite'])->makeHidden(['primary_contact']);

            } else {
                if (in_array('Manager', $roles->toArray())) {
                    $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
                    $empids->push($emp_id);
                    $leads = Lead::whereIn('created_by', $empids)->with('fetchcountry')->orderBy('favourite', 'DESC')->get(['id', 'name', 'created_by', 'favourite'])->makeHidden(['primary_contact']);

                } else {
                    $leads = Lead::where('created_by', $emp_id)->with('fetchcountry')->orderBy('favourite', 'DESC')->get(['id', 'name', 'created_by', 'favourite'])->makeHidden(['primary_contact']);
                }
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leads' => $leads]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchLeadsExport()
    {
        try {
            $user_data = Auth::user();
            $org_id = $user_data->hr_employee->org_id;
            $emp_id = $user_data->hr_employee->id;
            $roles = $user_data->hr_employee->emprole_name;

            if (in_array('HR', $roles->toArray())) {
                $users = HrEmployee::where('org_id', $org_id)->pluck('id');
                $leads = Lead::with('fetchcurrency', 'fetchleadowner')->whereIn('created_by', $users)->orderBy('favourite', 'DESC')->get();
            } else {
                if (in_array('Manager', $roles->toArray())) {
                    $empids = AssignManager::where('manager_id', $emp_id)->pluck('emp_id');
                    $empids->push($emp_id);

                    $leads = Lead::with('fetchcurrency', 'fetchleadowner')->whereIn('created_by', $empids)->orderBy('favourite', 'DESC')->get();

                } else {
                    $leads = Lead::with('fetchcurrency', 'fetchleadowner')->where('created_by', $emp_id)->orderBy('favourite', 'DESC')->get();
                }
            }

            $count['new'] = 0;
            $count['kit'] = 0;
            $count['lp'] = 0;
            $count['sr'] = 0;
            $count['cnv'] = 0;
            $count['dis'] = 0;

            foreach ($leads as $lead) {
                switch ($lead->lead_status) {
                    case 'New':
                        $count['new']++;
                        break;
                    case 'Keeping in touch':
                        $count['kit']++;
                        break;
                    case 'Looks promising':
                        $count['lp']++;
                        break;
                    case 'Sales Ready':
                        $count['sr']++;
                        break;
                    case 'Converted':
                        $count['cnv']++;
                        break;
                    case 'Disqualified':
                        $count['dis']++;
                        break;
                    default:
                        break;
                }
            }

            $sys_fin_start_day = SystemParameters::where('parameter_name', 'FIN_START_DAY_MONTH')->first();
            $sys_fin_end_day = SystemParameters::where('parameter_name', 'FIN_END_DAY_MONTH')->first();
            $start_date_fin_year = (new DateTime($sys_fin_start_day->parameter_value . '-' . Carbon::now()))->format('Y-m-d');
            $end_date_fin_year = (new DateTime($sys_fin_end_day->parameter_value . '-' . Carbon::now()->addYears(1)))->format('Y-m-d');

            $year_range = Carbon::parse($start_date_fin_year)->format('Y') . '-' . Carbon::parse($end_date_fin_year)->format('Y');

            $months = [];
            $lead_months = [];
            $lead_counts = [];

            $start_date = Carbon::parse($start_date_fin_year)->format('Y-m-d');
            $end_date = Carbon::parse($end_date_fin_year)->format('Y-m-d');

            while ($start_date <= $end_date) {
                $months[] = Carbon::parse($start_date)->format('F');
                $lead_months[] = Carbon::parse($start_date)->format('m-Y');
                $start_date = Carbon::parse($start_date)->addMonth();
            }
            foreach ($lead_months as $key => $month) {
                $lead_counts[$key] = 0;
                foreach ($leads as $lead) {
                    if (Carbon::parse($lead['created_at'])->format('m-Y') == $month) {
                        $lead_counts[$key]++;
                    }
                }
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'leads' => $leads, 'months' => $months, 'lead_counts' => $lead_counts, 'year_range' => $year_range, 'count'=>$count]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

}

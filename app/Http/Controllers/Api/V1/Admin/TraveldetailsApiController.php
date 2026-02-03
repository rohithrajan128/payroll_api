<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmpProofDetails;
use App\Models\HrEmployee;
use App\Models\PassportDetails;
use App\Models\TravelDetails;
use App\Models\User;
use App\Models\VisaDetails;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class TraveldetailsApiController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     * @author: Rohith R
     *
     * @created-on: 28 April, 2023
     *
     * @updated-on:N/A
     */

    public function ChangeTravelDetails(Request $request)
    {
        try {
            if ($request->target == 'passport') {
                if ($request->status == 0) {
                    HrEmployee::where('id', $request->userID)->update([
                        'passport_status' => $request->status,
                        'travel_status' => null,
                    ]);
                } else {
                    HrEmployee::where('id', $request->userID)->update([
                        'passport_status' => $request->status,
                    ]);
                }

            }
            if ($request->target == 'abroad') {
                HrEmployee::where('id', $request->userID)->update([
                    'travel_status' => $request->status,
                ]);
            }
            return response()->json(['status' => 'S']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function getTravelStatus($emp_id)
    {
        try {

            $passportStatus = HrEmployee::where('id', $emp_id)->value('passport_status');
            $travelStatus = HrEmployee::where('id', $emp_id)->value('travel_status');
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'passport_status' => $passportStatus, 'travel_status' => $travelStatus]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }

    //passport details
    public function CreatePassportDetails(Request $request)
    {
        try {
            $todayDate = Carbon::now()->format('Y-m-d');
            $userID = User::where('id', Auth::user()->id)->value('emp_id');
            $checkactivePassportexist = PassportDetails::where('user_id', $request->emp_id)->where('id', '!=', $request->id)
                ->where('document_status', 'In Possession')->whereDate('date_of_expiry', '>=', $todayDate)->first();

            if ($checkactivePassportexist && $request->document_status == 'In Possession') {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.active_passport_exist')]);
            } else {
                if ($request->id == 0) {
                    $passportdetails = PassportDetails::create([
                        'user_id' => $request->emp_id,
                        'passport_no' => $request->passport_no,
                        'issuing_authority' => $request->issuing_authority,
                        'date_of_issue' => $request->date_of_issue,
                        'date_of_expiry' => $request->date_of_expiry,
                        'place_of_issue' => $request->place_of_issue,
                        'document_status' => $request->document_status,
                        'created_by' => $userID,

                    ]);
                    if ($request->doct_type) {

                        $document_upload = EmpProofDetails::create([
                            'emp_id' => $request->emp_id,
                            'proof_id' => 'Passport',
                            'proof_data' => $request->passport_no,
                            'doct_type' => $request->doct_type,
                            'check_proof_type_id' => $passportdetails->id,
                            'check_proof_type' => 'passport',
                            'issue_date' => $request->date_of_issue,
                            'expiry_date' => $request->date_of_expiry,

                        ]);
                    }
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'passportdetails' => $passportdetails]);
                } else {
                    $passportdetails = PassportDetails::where('id', $request->id)->update([
                        'user_id' => $request->emp_id,
                        'passport_no' => $request->passport_no,
                        'issuing_authority' => $request->issuing_authority,
                        'date_of_issue' => $request->date_of_issue,
                        'date_of_expiry' => $request->date_of_expiry,
                        'place_of_issue' => $request->place_of_issue,
                        'document_status' => $request->document_status,
                        'updated_by' => $userID,

                    ]);
                    if ($request->doct_type) {
                        if (EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id', 'Passport')->where('check_proof_type', 'passport')->where('check_proof_type_id', $request->id)->exists()) {

                            $document_upload = EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id', 'Passport')->where('check_proof_type', 'passport')->where('check_proof_type_id', $request->id)->update([
                                'proof_data' => $request->passport_no,
                                'doct_type' => $request->doct_type,
                                'issue_date' => $request->date_of_issue,
                                'expiry_date' => $request->date_of_expiry,
                            ]);
                        } else {

                            $document_upload = EmpProofDetails::create([
                                'emp_id' => $request->emp_id,
                                'proof_id' => 'Passport',
                                'proof_data' => $request->passport_no,
                                'doct_type' => $request->doct_type,
                                'check_proof_type_id' => $request->id,
                                'check_proof_type' => 'passport',
                                'issue_date' => $request->date_of_issue,
                                'expiry_date' => $request->date_of_expiry,

                            ]);
                        }
                    }
                    return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'passportdetails' => $passportdetails]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchPassportDetails($emp_id)
    {
        try {
            $passportdetails = PassportDetails::where('user_id', $emp_id)->where('document_status', '!=', 'Lost')->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'passportdetails' => $passportdetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchVisaDetails($emp_id)
    {
        try {
            $visadetails = VisaDetails::with('fetchpassportdetails')->where('user_id', $emp_id)->get();
            $all_passport_details = PassportDetails::where('user_id', $emp_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'visadetails' => $visadetails, 'all_passport_details' => $all_passport_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function CreateVisaDetails(Request $request)
    {
        try {
            $userID = User::where('id', Auth::user()->id)->value('emp_id');
            $passportStartdate = PassportDetails::where('id', $request->passport_id)->value('date_of_issue');
            $passportEnddate = PassportDetails::where('id', $request->passport_id)->value('date_of_expiry');
            if (($request->date_of_issue < $passportStartdate || $request->date_of_issue > $passportEnddate)) {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.visa_date_notmatching')]);
            } else {
                $visaexist = VisaDetails::where('visa_no', $request->visa_no)->where('id', '!=', $request->id)->first();
                if ($visaexist) {
                    return response()->json(['status' => 'VISAEXIST', 'message' => trans('returnmessage.visa_exist')]);
                } else {
                    if ($request->id == 0) {
                        DB::beginTransaction();
                        $visadetails = VisaDetails::create([
                            'user_id' => $request->emp_id,
                            'passport_id' => $request->passport_id,
                            'visa_no' => $request->visa_no,
                            'type_visa_issued' => $request->type_visa_issued,
                            'visa_issuing_authority' => $request->visa_issuing_authority,
                            'date_of_issue' => $request->date_of_issue,
                            'date_of_expiry' => $request->date_of_expiry,
                            'created_by' => $userID,
                        ]);
                        if ($request->doct_type) {
                            $document_upload = EmpProofDetails::create([
                                'emp_id' => $request->emp_id,
                                'proof_id' => 'Visa',
                                'proof_data' => $request->visa_no,
                                'doct_type' => $request->doct_type,
                                'issue_date' => $request->date_of_issue,
                                'expiry_date' => $request->date_of_expiry,
                                'check_proof_type' => 'Visa',
                                'check_proof_type_id' => $visadetails->id,

                            ]);

                        }
                        DB::Commit();
                        return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'visadetails' => $visadetails]);
                    } else {
                        DB::beginTransaction();
                        $visadetails = VisaDetails::where('id', $request->id)->update([
                            'user_id' => $request->emp_id,
                            'passport_id' => $request->passport_id,
                            'visa_no' => $request->visa_no,
                            'type_visa_issued' => $request->type_visa_issued,
                            'visa_issuing_authority' => $request->visa_issuing_authority,
                            'date_of_issue' => $request->date_of_issue,
                            'date_of_expiry' => $request->date_of_expiry,
                            'updated_by' => $userID,

                        ]);

                        // if ($request->doct_type) {
                        //     if (EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id','Passport')->where('check_proof_type', 'passport')->where('check_proof_type_id',$request->id)->exists()) {

                        //         $document_upload = EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id', 'Passport')->where('check_proof_type', 'passport')->where('check_proof_type_id',$request->id)->update([
                        //             'proof_data' => $request->passport_no,
                        //             'doct_type' => $request->doct_type,
                        //             'issue_date' => $request->date_of_issue,
                        //             'expiry_date' => $request->date_of_expiry,
                        //         ]);
                        //     }else{

                        //     $document_upload = EmpProofDetails::create([
                        //         'emp_id' => $request->emp_id,
                        //         'proof_id' =>'Passport',
                        //         'proof_data' => $request->passport_no,
                        //         'doct_type' => $request->doct_type,
                        //         'check_proof_type_id' => $request->id,
                        //         'check_proof_type' => 'passport',
                        //         'issue_date' => $request->date_of_issue,
                        //         'expiry_date' => $request->date_of_expiry,

                        //     ]);
                        //     }
                        // }
                        if ($request->doct_type) {
                            if (EmpProofDetails::where('emp_id', $request->emp_id)->where('proof_id', 'Visa')->where('check_proof_type', 'Visa')->where('check_proof_type_id', $request->id)->exists()) {

                                $document_upload = EmpProofDetails::where('emp_id', $request->emp_id)->update([
                                    // 'proof_id' => 'Visa',
                                    'proof_data' => $request->visa_no,
                                    'doct_type' => $request->doct_type,
                                    'issue_date' => $request->date_of_issue,
                                    'expiry_date' => $request->date_of_expiry,

                                ]);
                            } else {
                                $document_upload = EmpProofDetails::create([
                                    'emp_id' => $request->emp_id,
                                    'proof_id' => 'Visa',
                                    'proof_data' => $request->visa_no,
                                    'doct_type' => $request->doct_type,
                                    'issue_date' => $request->date_of_issue,
                                    'expiry_date' => $request->date_of_expiry,
                                    'check_proof_type' => 'Visa',
                                    'check_proof_type_id' => $request->id,

                                ]);

                            }

                        }
                        DB::Commit();
                        return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'visadetails' => $visadetails]);
                    }
                }

            }

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
    public function CreateTravelDetails(Request $request)
    {
        try {
            Log::info($request);
            $userID = User::where('id', Auth::user()->id)->value('emp_id');
            $visaStartdate = VisaDetails::where('id', $request->visa_no)->value('date_of_issue');
            $visaEnddate = VisaDetails::where('id', $request->visa_no)->value('date_of_expiry');
            if ($request->visa_no != '0' && (($request->dept_date < $visaStartdate) || ($request->date_of_arrival > $visaEnddate))) {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.traveldetails_date_notmatching')]);
            } else if ($request->visa_no == 0 && $request->date_of_arrival > Carbon::now()->format('Y-m-d')) {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.date_of_arrival_not_matching')]);
            } else {
                $deptcheck = TravelDetails::whereBetween('date_of_arrival', [$request->dept_date, $request->date_of_arrival])->first();
                $arrivalcheck = TravelDetails::whereBetween('dept_date', [$request->dept_date, $request->date_of_arrival])->first();
                if ($arrivalcheck && $request->id == 0) {
                    return response()->json(['status' => 'OL', 'message' => trans('returnmessage.traveldetails_overlapping')]);
                } else {
                    if ($request->id == 0) {
                        $TravelDetails = TravelDetails::create([
                            'user_id' => $request->emp_id,
                            'visa_no' => $request->visa_no,
                            'passport_no_or_issuing_auth' => $request->passport_no_or_issuing_auth,
                            'visa_auth' => $request->visa_auth,
                            'purpose_of_visit' => $request->purpose_of_visit,
                            'regions_visited' => $request->regions_visited,
                            'dept_date' => $request->dept_date,
                            'date_of_arrival' => $request->date_of_arrival,
                            'created_by' => $userID,

                        ]);
                        return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'TravelDetails' => $TravelDetails]);
                    } else {
                        $TravelDetails = TravelDetails::where('id', $request->id)->update([
                            'user_id' => $request->emp_id,
                            'visa_no' => $request->visa_no,
                            'passport_no_or_issuing_auth' => $request->passport_no_or_issuing_auth,
                            'visa_auth' => $request->visa_auth,
                            'purpose_of_visit' => $request->purpose_of_visit,
                            'regions_visited' => $request->regions_visited,
                            'dept_date' => $request->dept_date,
                            'date_of_arrival' => $request->date_of_arrival,
                            'updated_by' => $userID,

                        ]);
                        return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'TravelDetails' => $TravelDetails]);
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchPassportDetailsDatas($emp_id)
    {
        try {
            $passportdetails = PassportDetails::where('user_id', $emp_id)->get();
            $passportdetails->map(function ($item, $key) {
                $passport_document = EmpProofDetails::where('check_proof_type_id', $item->id)->where('check_proof_type', 'passport')->value('doct_type');
                $item['passport_document'] = $passport_document;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'passportdetails' => $passportdetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchVisaDetailsDatas($emp_id)
    {
        try {
            $visadetails = VisaDetails::where('user_id', $emp_id)->with('fetchpassportdetails')->get();
            $visadetails->map(function ($item, $key) {
                $visa_document = EmpProofDetails::where('check_proof_type_id', $item->id)->where('check_proof_type', 'Visa')->value('doct_type');
                $item['visa_document'] = $visa_document;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'visadetails' => $visadetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedfailedtogetget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchTravelDetailsDatas($emp_id)
    {
        try {
            $traveldetails = TravelDetails::where('user_id', $emp_id)->with('fetchvisadetails')->get();
            $traveldetails = $traveldetails->map(function ($item, $key) {
                $item['region_expand'] = false;

                return $item;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'traveldetails' => $traveldetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchTravelDetailsDatasForeEdit($id)
    {
        try {
            $traveldetails = TravelDetails::where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $traveldetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchVisaDetailsDatasForeEdit(Request $request)
    {
        try {
            $visadetailsedit = VisaDetails::where('id', $request->id)->value('passport_id');
            $passport_date_of_issue = PassportDetails::where('id', $visadetailsedit)->value('date_of_issue');
            $passport_date_of_expiry = PassportDetails::where('id', $visadetailsedit)->value('date_of_expiry');

            if (EmpProofDetails::where('check_proof_type_id', $request->id)->where('check_proof_type', 'Visa')->where('emp_id', $request->emp_id)->exists()) {
                $visadetails = VisaDetails::join('hr_emp_proof', 'user_id', 'hr_emp_proof.emp_id')->with('fetchpassportdetails')
                    ->where('hr_emp_proof.check_proof_type_id', '=', $request->id)->where('check_proof_type', 'Visa')->where('visa_details.id', $request->id)->Select('visa_details.*', 'hr_emp_proof.doct_type')->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $visadetails
                    , 'passport_date_of_expiry' => $passport_date_of_expiry, 'passport_date_of_issue' => $passport_date_of_issue,
                ]);
            } else {
                $visadetails = VisaDetails::where('id', $request->id)->with('fetchpassportdetails')->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $visadetails,
                    'passport_date_of_expiry' => $passport_date_of_expiry, 'passport_date_of_issue' => $passport_date_of_issue]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchPassportDetailsDatasForeEdit(Request $request)
    {
        try {
            if (EmpProofDetails::where('check_proof_type_id', $request->id)->where('check_proof_type', 'passport')->exists()) {

                $passportdetails = PassportDetails::join('hr_emp_proof', 'user_id', 'hr_emp_proof.emp_id')->where('hr_emp_proof.check_proof_type_id', '=', $request->id)->where('check_proof_type', 'passport')->where('passport_details.id', $request->id)->select('passport_details.*', 'hr_emp_proof.doct_type')->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $passportdetails]);
            } else {
                $passportdetails = PassportDetails::where('id', $request->id)->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $passportdetails]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function deletePassportDetails(Request $request)
    {
        try {

            $empId = PassportDetails::where('id', $request->id)->value('user_id');
            $checkvisaExist = VisaDetails::where('passport_id', $request->id)->where('user_id', $empId)->first();
            if ($checkvisaExist) {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.this_passport_no_is_used_in_visa_details_delete_visa_details_first')]);
            } else {
                $deletePassport = PassportDetails::where('id', $request->id)->delete();
                $document_delte = EmpProofDetails::where('check_proof_type_id', $request->id)->where('check_proof_type', 'passport')->delete();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'data' => $deletePassport]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function deleteVisaDetails(Request $request)
    {
        try {
            $empId = VisaDetails::where('id', $request->id)->value('user_id');
            $checktravelExist = TravelDetails::where('visa_no', $request->id)->where('user_id', $empId)->first();
            if ($checktravelExist) {
                return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.this_visa_no_is_used_in_travel_history_delete_travel_history_first')]);
            } else {
                $deletePassport = VisaDetails::where('id', $request->id)->delete();
                $document_delte = EmpProofDetails::where('check_proof_type_id', $request->id)->where('check_proof_type', 'Visa')->delete();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'data' => $deletePassport]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function deleteTravelDetails(Request $request)
    {
        try {
            $deleteTravelHistory = TravelDetails::where('id', $request->id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'data' => $deleteTravelHistory]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtoget'), 'errordata' => $e->getmessage()]);
        }
    }
}

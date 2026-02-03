<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeAddress;
use App\Models\EmployeeContact;
use App\Models\HrEmployee;
use App\Models\HrEmployeeRelationshipType;
use App\Models\LookUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EmployeeContactAndAddressDetails extends Controller
{
 /**
  * @function: to edit menu details.
  *
  * @author: Rohith R
  *
  * @created-on: 19 Dec, 2022
  *
  * @updated-on: N/A
  */
 public function createEmployeeContactAndAddressDetails(Request $request)
 {

  try {
   $contact_id          = $request['id'];
   $checkpermanentExist = EmployeeAddress::where('emp_id', $request['emp_id'])->where('address_type', 'Permanent')->where('id', '!=', $request['id'])->first();
   $checkcurrentExist   = EmployeeAddress::where('emp_id', $request['emp_id'])->where('address_type', 'Current')->where('id', '!=', $request['id'])->first();

   if ($checkpermanentExist && $checkpermanentExist->status = 0 && ($request['address_type'] == 'Permanent') && $request['type'] == 'normal') {
    return response()->json(['status' => 'EXISTPERMANENT']);
   } else if ($checkcurrentExist && ($request['address_type'] == 'Current') && $request['type'] == 'normal') {
    return response()->json(['status' => 'EXISTCURRENT']);
   } else {
    if ($contact_id == '0') {
     if ($request['type'] == 'advanced' && $request['address_type'] == 'Current') {
      $change_status = EmployeeAddress::where('emp_id', $request['emp_id'])
       ->where('address_type', 'Current')->update(['status' => 0]);
     }
     if ($request['type'] == 'advanced' && $request['address_type'] == 'Permanent') {
      $change_status = EmployeeAddress::where('emp_id', $request['emp_id'])
       ->where('address_type', 'Permanent')->update(['status' => 0]);
     }
     $EmployeeAddress = EmployeeAddress::create([
      'emp_id'       => $request['emp_id'],
      'address_type' => $request['address_type'],
      'address'      => $request['address'],
      'postcode'     => $request['postcode'],
      'country'      => $request['country'],
      'state'        => $request['state'],
      'county'       => $request['county'],
      'status'       => $request['status'],
     ]);
     return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'EmployeeAddress' => $EmployeeAddress]);
    } else {
     if ($request['type'] == 'advanced' && $request['address_type'] == 'Current') {
      $change_status = EmployeeAddress::where('emp_id', $request['emp_id'])
       ->where('address_type', 'Current')->update(['status' => 0]);
     }
     if ($request['type'] == 'advanced' && $request['address_type'] == 'Permanent') {
      $change_status = EmployeeAddress::where('emp_id', $request['emp_id'])
       ->where('address_type', 'Permanent')->update(['status' => 0]);
     }
     $EmployeeAddress               = EmployeeAddress::find($request['id']);
     $EmployeeAddress->address_type = $request['address_type'];
     $EmployeeAddress->address      = $request['address'];
     $EmployeeAddress->postcode     = $request['postcode'];
     $EmployeeAddress->country      = $request['country'];
     $EmployeeAddress->state        = $request['state'];
     $EmployeeAddress->county       = $request['county'];
     $EmployeeAddress->save();
     return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'updated_data' => $EmployeeAddress]);
    }
   }

  } catch (\Exception $e) {

   DB::rollback();
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedcontactdetailscreate'), 'errordata' => $e->getmessage()]);
  }
 }
 public function createEmployeeContact(Request $request)
 {
  try {

   if ($request[0]['id'] >= 1) {
    DB::beginTransaction();
    if (EmployeeContact::where('id', '!=', $request[0]['id'])->where('emp_id', $request[0]['emp_id'])->where('contact_id', $request[0]['contact_id'])->exists()) {
     return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);

    }
    $contactdetails = EmployeeContact::where('id', $request[0]['id'])->update([
     'type_id'    => $request[0]['type_id'],
     'contact_id' => $request[0]['contact_id'],
     'primary'    => $request[0]['primary'],
     'updated_by' => Auth::user()->emp_id,
    ]);
    $check_contact_type = LookUp::where('id', $request[0]['type_id'])->value('shortname');

    if (($request[0]['primary'] === '1') && ($check_contact_type == 'Email')) {
     $change_email = HrEmployee::where('id', $request[0]['emp_id'])->update([
      'personal_email' => $request[0]['contact_id'],
     ]);
    }

    if (($request[0]['primary'] === '1') && ($check_contact_type == 'Mobile Number')) {
     $change_number = HrEmployee::where('id', $request[0]['emp_id'])->update([
      'phone' => $request[0]['contact_id'],
     ]);
    }
    if ($request[0]['primary'] == 1) {

     $check_another_primary = EmployeeContact::where('primary', 1)->where('id', '!=', $request[0]['id'])
      ->where('type_id', $request[0]['type_id'])->first();

     if ($check_another_primary) {
      $changePrimary = EmployeeContact::where('id', $check_another_primary->id)->update([
       'primary' => 0,
      ]);
     }
    }
    DB::commit();
    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'contactdetails' => $contactdetails]);
   } else {
    DB::beginTransaction();
    $request_count = count(collect($request));
    for ($i = 0; $i < $request_count; $i++) {
     // Log::info($request[$i]['contact_id']);
     // die();
     if (EmployeeContact::where('emp_id', $request[$i]['emp_id'])->where('contact_id', $request[$i]['contact_id'])->exists()) {
      return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);

     }
     $contactdetails = EmployeeContact::create([
      'emp_id'     => $request[$i]['emp_id'],
      'type_id'    => $request[$i]['type_id'],
      'contact_id' => $request[$i]['contact_id'],
      'primary'    => $request[$i]['primary'],
      'created_by' => Auth::user()->emp_id,
     ]);
     if ($request[$i]['primary'] == 1) {
      $changePrimary = EmployeeContact::where('type_id', $request[$i]['type_id'])
       ->where('primary', $request[$i]['primary'])->where('id', '!=', $contactdetails->id)->update([
       'primary' => 0,
      ]);
      $check_contact_type1 = LookUp::where('id', $request[$i]['type_id'])->value('shortname');

      if ($check_contact_type1 == 'Email') {
       $change_email = HrEmployee::where('id', $request[$i]['emp_id'])->update([
        'personal_email' => $request[$i]['contact_id'],
       ]);
      }
      if ($check_contact_type1 == 'Mobile Number') {
       $change_phone = HrEmployee::where('id', $request[$i]['emp_id'])->update([
        'phone' => $request[$i]['contact_id'],
       ]);
      }
     }
    };

    DB::commit();
    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'contactdetails' => $contactdetails]);
   }

  } catch (\Exception $e) {

   DB::rollback();
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedcontactdetailscreate'), 'errordata' => $e->getmessage()]);
  }
 }

 public function deleteContactAndAddressDetails(Request $request)
 {
  try {

   if ($request->type == 'contact') {

    $dataCheckcontact = EmployeeContact::where('id', $request->id)->first();
    if ($dataCheckcontact) {
     $data1 = EmployeeContact::where('id', $request->id)->delete();
    }
    if (($data1 = 1)) {

     return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_data' => $data1]);
    } else {
     return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddelcontactdetails')]);
    }
   } elseif ($request->type == 'address') {
    $dataCheckcontact = EmployeeAddress::where('id', $request->id)->first();
    if ($dataCheckcontact) {
     $data1 = EmployeeAddress::where('id', $request->id)->delete();
    }
    if (($data1 = 1)) {
     return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_data' => $data1]);
    } else {
     return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddelcontactdetails')]);
    }
   }

  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddelcontactdetails'), 'errordata' => $e->getmessage()]);
  }
 }

 public function ContactAndAddressDetails($id)
 {
  try {
   // $contactDetails = EmployeeContact::where('emp_id' , $id)->with('Educationcoursetype', 'Educationprogramtype')->get();
   $contactDetails = EmployeeContact::where('emp_id', $id)->with('EmployeeContactType')->get();
   $addressDetails = EmployeeAddress::where('emp_id', $id)->with('countryName', 'stateName')->get();
   return response()->json(['status' => 'S', 'message' => trans('returnmessage.getcontactandaddress'), 'addressDetails' => $addressDetails, 'contactDetails' => $contactDetails]);
  } catch (\Exception $e) {

   return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedgetcontactandaddress'), 'errordata' => $e->getmessage()]);
  }
 }
 public function ContactAndAddressDetailsByID($id)
 {
  try {
   $addressDetails           = EmployeeAddress::where('id', $id)->with('countryName', 'stateName')->first();
   $permanenta_address_exist = 0;
   if ($addressDetails->address_type == 'Permanent' && $addressDetails->status == 1) {
    $permanenta_address_exist = 1;
   } else {
    $permanenta_address_exist = 0;
   }
   return response()->json(['status' => 'S', 'message' => trans('returnmessage.getcontactandaddress'), 'addressDetails' => $addressDetails, 'permanenta_address_exist' => $permanenta_address_exist]);

  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedgetcontactandaddress'), 'errordata' => $e->getmessage()]);
  }
 }
 public function ContactDetailsByID($id)
 {
  try {
   $contactDetails = EmployeeContact::where('id', $id)->get();
   return response()->json(['status' => 'S', 'message' => trans('returnmessage.getcontactandaddress'), 'contactDetails' => $contactDetails]);

  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedgetcontactandaddress'), 'errordata' => $e->getmessage()]);
  }
 }

 //family details API

 public function index($request)
 {
  try {
   $family_items = HrEmployeeRelationshipType::orderBy("id", "desc")->get();
   return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'family_items' => $family_items]);
  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
  }
 }

 public function getFamilyDetails(Request $request)
 {
  try {
   $family_items = HrEmployeeRelationshipType::with('relationship')->where('emp_id', $request->user_id)->orderBy("id", "desc")->get();
   $family_items->map(function ($item, $key) {
    $language_known         = json_decode($item->lang_known);
    $item['language_known'] = $language_known;
   });
   return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'family_items' => $family_items]);
  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
  }
 }

 public function store(Request $request)
 {
  $currenttime = date('Y-m-d h:i:s');
  $id          = $request->id;
  $validator   = Validator::make($request->all(), [
   'emp_id'     => 'required',
   'type_id'    => 'required',
   'first_name' => 'required',
   'last_name'  => 'required',
  ]);

  if ($validator->fails()) {
   return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);
  }

  try {
   if ($request->parameter_name) {
    $exists = HrEmployeeRelationshipType::where('id', '!=', $request->id)->where('parameter_name', $request->parameter_name)->first();
    if ($exists) {
     return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
    }
   }

   if ($id > 0) {
    $systemparameter = HrEmployeeRelationshipType::where('id', $id)
     ->update([
      'emp_id'        => $request->emp_id,
      'type_id'       => $request->type_id,
      'first_name'    => $request->first_name,
      'last_name'     => $request->last_name,
      'qualification' => $request->qualification,
      'occupation'    => $request->occupation,
      'age'           => $request->age,
      'lang_known'    => json_encode($request->language_known),
      'dob'           => $request->dob,
      'phone'         => $request->phone,
      'is_emergency'  => $request->is_emergency,
      'updated_at'    => $currenttime,
     ]);
    $systemparameter = HrEmployeeRelationshipType::where('id', $request->id)->first();
    return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'systemparameter' => $systemparameter]);
   } else {
    $systemparameter = HrEmployeeRelationshipType::create([
     'emp_id'        => $request->emp_id,
     'type_id'       => $request->type_id,
     'first_name'    => $request->first_name,
     'last_name'     => $request->last_name,
     'qualification' => $request->qualification,
     'occupation'    => $request->occupation,
     'age'           => $request->age,
     'lang_known'    => json_encode($request->language_known),
     'dob'           => $request->dob,
     'phone'         => $request->phone,
     'is_emergency'  => $request->is_emergency,
     'created_at'    => $currenttime,
    ]);
    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'systemparameter' => $systemparameter]);
   }
  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
  }
 }

 public function editFamilyDetails($id)
 {
  try {
   $family_details = HrEmployeeRelationshipType::where('id', $id)->first();
   $language_known = json_decode($family_details->lang_known);
   return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'family_details' => $family_details, 'language_known' => $language_known]);
  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
  }
 }

 public function deleteFamilyDetails($id)
 {
  try {
   $delete_family_details = HrEmployeeRelationshipType::where('id', $id)->delete();
   return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
  }
 }

 public function relationExistenceCheck(Request $request)
 {
  $emp_id  = $request->relation_emp_id;
  $type_id = $request->relation_type_id;

  try {
   $relationCheck = HrEmployeeRelationshipType::where('emp_id', $emp_id)->where('type_id', $type_id)->with('relationship')->first();
   $relationname  = $relationCheck->relationship->shortname;
   if (($relationname == 'Mother') || ($relationname == 'Father')) {
    return response()->json(['status' => 'EXIST', 'message' => trans('returnmessage.courseexistalready')]);
   } else {
    return response()->json(['status' => 'S']);
   }
  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.failededuget'), 'errordata' => $e->getmessage()]);
  }
 }

 public function updateAddresAstatus(Request $request)
 {
  try {
   $EmployeeAddress = EmployeeAddress::where('id', $request->id)->first();

   $checkanothercurrent   = EmployeeAddress::where('address_type', 'Current')->where('emp_id', $EmployeeAddress->emp_id)->where('status', 1)->first();
   $checkanotherpermanent = EmployeeAddress::where('address_type', 'Permanent')->where('emp_id', $EmployeeAddress->emp_id)->where('status', 1)->first();

   if ($checkanothercurrent && $EmployeeAddress->address_type == 'Current' && $EmployeeAddress->status == 0 && $request->type == 'normal') {
    return response()->json(['status' => 'EXISTC', 'message' => trans('returnmessage.already_an_active_current_address_exist')]);
   } else if ($checkanotherpermanent && $EmployeeAddress->address_type == 'Permanent' && $EmployeeAddress->status == 0 && $request->type == 'normal') {
    return response()->json(['status' => 'EXISTP', 'message' => trans('returnmessage.already_an_active_permanent_address_exist')]);
   } else {
    if ($request->type == 'advanced') {
     if ($EmployeeAddress->address_type == 'Current') {
      $change_status = EmployeeAddress::where('emp_id', $EmployeeAddress->emp_id)
       ->where('address_type', 'Current')->update(['status' => 0]);
     } else if ($EmployeeAddress->address_type == 'Permanent') {
      $change_status = EmployeeAddress::where('emp_id', $EmployeeAddress->emp_id)
       ->where('address_type', 'Permanent')->update(['status' => 0]);
     }
    }
    if ($EmployeeAddress->status == 1) {
     $active_status = EmployeeAddress::where('id', $request->id)->update(['status' => 0]);
    } else {
     $active_status = EmployeeAddress::where('id', $request->id)->update(['status' => 1]);
    }
    return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
   }

  } catch (\Exception $e) {
   return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
  }
 }
}

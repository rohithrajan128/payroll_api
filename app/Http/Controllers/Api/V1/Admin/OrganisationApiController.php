<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class OrganisationApiController extends Controller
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
    public function createOrganisation(Request $request)
    {
        try {
            $orgname = Organisation::where('org_name', $request->org_name)->first();
            if ($request->id == '0') {
                if ($orgname) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.orgadded')]);
                } else {
                    $organisation = Organisation::create([
                        'org_name' => $request->org_name,
                        'org_email' => $request->org_email,
                        'mobile' => $request->mobile,
                        'description' => $request->description,
                        'address' => $request->address,
                        'image_url' => $request->image_url,
                        'country' => $request->country,
                        'state' => $request->state,
                        'city' => $request->city,
                        'postcode' => $request->postcode,
                        'website' => $request->website,
                        'facebook' => $request->facebook,
                        'twitter' => $request->twitter,
                        'youtube' => $request->youtube,
                        'instagram' => $request->instagram,
                        'linkedin' => $request->linkedin,
                        'status' => $request->status,
                        'created_by' => Auth::user()->id,
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.orgregsuccess'), 'organisation' => $organisation]);
                }
            } else {
              
                // if ($orgname) {
                //     return response()->json(['status' => 'E', 'message' => trans('returnmessage.orgadded')]);
                // } else {
                    $organisation = Organisation::find($request->id);
                    $organisation->state = $request->state;
                    $organisation->country = $request->country;
                    $organisation->description = $request->description;
                    $organisation->org_email = $request->org_email;
                    $organisation->mobile = $request->mobile;
                    $organisation->address = $request->address;
                    $organisation->image_url = $request->image_url;
                    $organisation->org_name = $request->org_name;
                    $organisation->status = $request->status;
                    $organisation->linkedin = $request->linkedin;
                    $organisation->instagram = $request->instagram;
                    $organisation->youtube = $request->youtube;
                    $organisation->twitter = $request->twitter;
                    $organisation->facebook = $request->facebook;
                    $organisation->website = $request->website;
                    $organisation->postcode = $request->postcode;
                    $organisation->city = $request->city;
                    $organisation->updated_by = Auth::user()->id;
                    $organisation->save();
                 
                    return (['status' => 'S', 'message' =>trans('returnmessage.updatedsuccessfully'), 'updated_data' => $organisation]);
                // }
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgcreating'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getOrganisation(Request $slug)
    {
        try {
            $organisation = Organisation::where('slug', $slug->slug)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'data' => $organisation]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getallOrganisation()
    {
        try {
            $organisation = Organisation::all();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'data' => $organisation]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function deleteOrganisation(Request $slug)
    {
        try {  
            $slugcheck = Organisation::where('slug', $slug->slug)->first();  
            if( $slugcheck) {       
            $organisation = Organisation::where('slug', $slug->slug)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.delorg'), 'data' => $organisation]);}
            else{
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.slugnotexist')]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddelorg'), 'errordata' => $e->getmessage()]);
        }
    }

    public function updateOrganisationStatus(request $request)
    {
        try {
            $user = Organisation::where('slug', $request->slug)->first();
            if ($user->status == 1) {
                $status = Organisation::where('slug', $request->slug)->update(['status' => 0]);
            } else {
                $status = Organisation::where('slug', $request->slug)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchOrganisationBySlug(Request $request)
    {
        try {
            $organisation = Organisation::where('slug', $request->slug)->first();
          
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'organisation' => $organisation]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAllOrganisation(Request $request)
    {
        try {
            $organisation = Organisation::where('status', 1)->get();
          
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'organisation_details' => $organisation]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class VendorDetailsApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 07 Feb, 2023
     *
     *
     * @updated-on: N/A
     */
    public function getVendordetails()
    {
        try {
            $vendordetails = VendorDetails::all();
            $activevendors=VendorDetails::where('active_status',1)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'vendordetails' => $vendordetails,'activevendors'=>$activevendors]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     *
     *  @author: Sowmya J
     *
     * @created-on: 07 Feb, 2023
     *
     *
     * @updated-on: N/A
     *
     */
    public function createVendordetails(Request $request)
    {
        try {
            $vendordetails = VendorDetails::where('shortname', $request->shortname)->first();
            if ($request->id == 0) {
                if ($vendordetails && VendorDetails::where('email_id', $request->email_id)->exists()) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                } else {
                    $vendordetails = VendorDetails::create([
                        'shortname' => $request->shortname,
                        'registered_name' => $request->registered_name,
                        'contact_name' => $request->contact_name,
                        'email_id' => $request->email_id,
                        'address' => $request->address,
                        'mobile' => $request->mobile,
                        'gst_no' => $request->gst_no,
                        'slug' => $request->slug,
                        'active_status' => 1,
                        'icon_image' => $request->icon_image,
                        'created_by' => Auth::user()->id,
                    ]);
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'vendordetails' => $vendordetails]);
                }
            } else {
                $vendordetails = VendorDetails::find($request->id);

                $vendordetails->shortname = $request->shortname;
                $vendordetails->registered_name = $request->registered_name;
                $vendordetails->contact_name = $request->contact_name;
                $vendordetails->email_id = $request->email_id;
                $vendordetails->address = $request->address;
                $vendordetails->mobile = $request->mobile;
                $vendordetails->slug = $request->slug;
                $vendordetails->active_status = $request->active_status;
                $vendordetails->icon_image = $request->icon_image;
                $vendordetails->gst_no = $request->gst_no;
                $vendordetails->updated_by = Auth::user()->id;
                $vendordetails->save();
                return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'vendordetails' => $vendordetails]);
                // }
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *
     * @author: Sowmya J
     *
     * @created-on: 07 Feb, 2023
     *
     *
     * @updated-on: N/A
     */
    public function updateVendorstatus(Request $request)
    {    
        try {
            $vendordetails = VendorDetails::where('id', $request->id)->first();
            if ($vendordetails->active_status == 1) {
                $active_status = VendorDetails::where('id', $request->id)->update(['active_status' => 0]);
            } else {
                $active_status = VendorDetails::where('id', $request->id)->update(['active_status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
/*
@author: Sowmya J
 *
 * @created-on: 07 Feb, 2023
 *
 *
 * @updated-on: N/A
 */
    public function fetchVendorBySlug(Request $request)
    {

        try {
            $vendordetails = VendorDetails::where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'vendordetails' => $vendordetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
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
        //
    }
}

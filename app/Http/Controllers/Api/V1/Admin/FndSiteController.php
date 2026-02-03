<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\FndOrgSite;
use App\Models\FndOrg;
use App\Models\FndSite;
use App\Models\HrEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Log;

class FndSiteController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * @author:Sowmya J
     *
     * @created-on: 6 Jan, 2023
     *
     *
     * @updated-on:NA
     */
    public function getSite()
    {
        try {
            $fndSite = FndSite::with('getCountryName','getStateName','getCityName')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'data' => $fndSite]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getSiteHoliday($org_id)
    {
        try {
            $availableSite = FndOrgSite::where('org_id' , $org_id)->pluck('site_id');
      
            $fndSite = FndSite::with('getCountryName','getStateName','getCityName')->whereIn('id' , $availableSite)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'data' => $fndSite]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getOrganisation()
    {
        try {
            $fndOrg = FndOrg::get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'data' => $fndOrg]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getActiveSite()
    {
        try {
            $fndSite = FndSite::where('status',1)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'data' => $fndSite]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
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
     * @author:Sowmya J
     *
     * @created-on: 6 Jan, 2023
     *
     *
     * @updated-on:NA
     */
    public function createSite(Request $request)
    {
        try {
            $currenttime = date('Y-m-d h:i:s');

            if ($request->id > 0) {
                DB::beginTransaction();
                FndSite::where('id', $request->id)
                    ->update([
                        'shortname' => $request->shortname,
                        'description' => $request->description,
                        'location_id' => $request->location_id,
                        'address' => $request->address,
                        'state' => $request->state,
                        'city' => $request->city,
                        'country' => $request->country,
                        'postcode' => $request->postcode,
                        'phone' => $request->phone,
                        'email' => $request->email,
                        'status' => $request->status,
                        'modifiable' => $request->modifiable,
                        'deleted' => $request->deleted,
                        'attribute1' => $request->attribute1,
                        'attribute2' => $request->attribute2,
                        'attribute3' => $request->attribute3,
                        'attribute4' => $request->attribute4,
                        'attribute5' => $request->attribute5,
                        'website' => $request->website,
                        'latitude' => $request->latitude,
                        'longitude' => $request->longitude,
                        'addr_location' => $request->addr_location,
                        'sdo_geometry' => $request->sdo_geometry,

                        // $fndSite->org_id => $fndOrg->id,
                        // $fndSite->site_id => $fndSite->id,
                        // $fndSite->column1 => $request->column1,
                        // $fndSite->primary_flag => $request->primary_flag,

                        'updated_at' => $currenttime,
                        'updated_by' => Auth::user()->id,
                    ]);

                $fndSite = FndOrgSite::with('fnd_site')->where('site_id', $request->id)->first();
                DB::commit();

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'fndsite' => $fndSite]);
            } else {
                DB::beginTransaction();
                $fndSite = FndSite::create([
                    'shortname' => $request->shortname,
                    'description' => $request->description,
                    'location_id' => $request->location_id,
                    'address' => $request->address,
                    'state' => $request->state,
                    'city' => $request->city,
                    'country' => $request->country,
                    'postcode' => $request->postcode,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'website' => $request->website,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'status' => $request->status,
                    'modifiable' => $request->modifiable,
                    'deleted' => $request->deleted,
                    'attribute1' => $request->attribute1,
                    'attribute2' => $request->attribute2,
                    'attribute3' => $request->attribute3,
                    'attribute4' => $request->attribute4,
                    'attribute5' => $request->attribute5,
                    'addr_location' => $request->addr_location,
                    'sdo_geometry' => $request->sdo_geometry,
                    'created_by' => Auth::user()->id,
                    'created_at' => $currenttime,
                    'updated_at' => $currenttime,
                ]);

                // $fndSite = FndOrgSite::create([
                //     'site_id' => $fndSite->id,
                //     'status' => $fndSite->status,
                //     'modifiable' => $fndSite->modifiable,
                //     'deleted' => $fndSite->deleted,

                //     'attribute1' => $fndSite->attribute1,
                //     'attribute2' => $fndSite->attribute2,
                //     'attribute3' => $fndSite->attribute3,
                //     'attribute4' => $fndSite->attribute4,
                //     'attribute5' => $fndSite->attribute5,
                //     'column1' => $request->column1,
                //     'primary_flag' => $request->primary_flag,
                //     'created_by' => Auth::user()->id,
                //     'created_at' => $currenttime,
                //     'updated_at' => $currenttime,
                // ]);

                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'fndsite' => $fndSite]);
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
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
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @author:Sowmya J
     *
     * @created-on: 6 Jan, 2023
     *
     *
     * @updated-on:NA
     */
    public function updateSiteStatus(Request $request)
    {
        try {
            $fndSite = FndSite::where('id', $request->id)->first();

            if ($fndSite->status == 1) {
                $exists = HrEmployee::where('site_id',$request->id)->where('status',1)->first();
                if ($exists) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.active_users_site')]);
                }
                $status = FndSite::where('id', $request->id)->update(['status' => 0]);
            } else {
                $status = FndSite::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @author:Sowmya J
     *
     * @created-on: 6 Jan, 2023
     *
     *
     * @updated-on:NA
     */
    public function deleteSite($id)
    {
        try {
            $fndSite = FndSite::where('id', $id)->delete();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'data' => $fndSite]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchLocationBySlug(Request $request)
    {
        try {
            $fndSite = FndSite::where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getlocation'), 'fndSite' => $fndSite]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedlocationget'), 'errordata' => $e->getmessage()]);
        }
    }

}

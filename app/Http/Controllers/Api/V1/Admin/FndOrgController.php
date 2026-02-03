<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\FndOrg;
use App\Models\FndOrgSite;
use App\Models\HrEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Log;

class FndOrgController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * @author:Sowmya J
     *
     * @created-on: 5 Jan, 2023
     *
     *
     * @updated-on:NA
     */
    public function getOrganisation()
    {
        try {

            $fndOrg = FndOrg::where('status',1)->orderBy('id', 'DESC')->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'data' => $fndOrg]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getAllOrganisation()
    {
        try {

            $fndOrg = FndOrg::orderBy('id', 'DESC')->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'data' => $fndOrg]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @author:Sowmya J
     *
     * @created-on: 5 Jan, 2023
     *
     *
     * @updated-on:NA
     */
    public function CreateOrganisation(Request $request)
    {
        try {
            if ($request->shortname) {
                $exists = FndOrg::where('id', '!=', $request->id)->where('shortname', $request->shortname)->first();
                if ($exists) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
            }
            $currenttime = date('Y-m-d h:i:s');
            if ($request->id > 0) {
                DB::beginTransaction();
               $fndOrg=FndOrg::where('id', $request->id)
                    ->update([
                        'shortname' => $request->shortname,
                        'description' => $request->description,
                        'status' => $request->status,
                        'modifiable' => $request->modifiable,
                        'leave_calculation_year'=>$request->leave_calculation_year,
                        'working_days'=> json_encode($request->working_days),
                        'deleted' => $request->deleted,
                        'website' => $request->website,
                        'established_date' => $request->established_date,
                        'tan_no' => $request->tan_no,
                        'pan_no' => $request->pan_no,
                        'pt_reg_no' => $request->pt_reg_no,
                        'epfo_reg_no' => $request->epfo_reg_no,
                        'esic_reg_no' => $request->esic_reg_no,
                        'cov_under_graduity' => $request->cov_under_graduity,
                        'establishment_type' => $request->establishment_type,
                        'attribute1' => $request->attribute1,
                        'attribute2' => $request->attribute2,
                        'attribute3' => $request->attribute3,
                        'attribute4' => $request->attribute4,
                        'attribute5' => $request->attribute5,
                        'fnd_org_type_id' => $request->fnd_org_type_id,
                        'currency_id' => $request->currency_id,
                        'franchisee' => $request->franchisee,
                        'parent_id' => $request->parent_id,
                        'logo' => $request->logo,
                        'mime_type' => $request->mime_type,
                        'file_name' => $request->file_name,
                        'tax_number' => $request->tax_number,
                        'tax_type' => $request->tax_type,
                        //'column1' => $request->column1,
                        //'primary_flag' => $request->primary_flag,
                        'updated_at' => $currenttime,
                        'updated_by' => Auth::user()->id,
                    ]);

                // $fndOrg = FndOrgSite::where('org_id', $request->id)->first()->update([
                //     'site_id' => $request->site_id,
                // ]);
                // $fnd_org_site=FndOrgSite::first();
                
                $fndOrg=FndOrg::where('id', $request->id)->first();

                    $fnd_org_site=FndOrgSite::where('org_id',$request->id)->delete();

                foreach ($request->site_id as $location_id) {
                    FndOrgSite::create([
                        'org_id' => $request->id,
                        'site_id' =>$location_id,
                        'status' => $request->status,
                        'deleted' => $fndOrg->deleted,
                        'attribute1' => $fndOrg->attribute1,
                        'attribute2' => $fndOrg->attribute2,
                        'attribute3' => $fndOrg->attribute3,
                        'attribute4' => $fndOrg->attribute4,
                        'attribute5' => $fndOrg->attribute5,
                        'column1' => $request->column1,
                        'primary_flag' => $request->primary_flag,
                        'created_by' => Auth::user()->id,
                        'created_at' => $currenttime,
                        'updated_at' => $currenttime,
                    ]);
                }
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                DB::beginTransaction();
                $fndOrg = FndOrg::create([
                    'shortname' => $request->shortname,
                    'description' => $request->description,
                    'status' => $request->status,
                    'modifiable' => $request->modifiable,
                    'leave_calculation_year'=>$request->leave_calculation_year,
                    'working_days'=>json_encode($request->working_days),
                    'deleted' => $request->deleted,
                    'website' => $request->website,
                    'established_date' => $request->established_date,
                    'tan_no' => $request->tan_no,
                    'pan_no' => $request->pan_no,
                    'pt_reg_no' => $request->pt_reg_no,
                    'epfo_reg_no' => $request->epfo_reg_no,
                    'esic_reg_no' => $request->esic_reg_no,
                    'cov_under_graduity' => $request->cov_under_graduity,
                    'establishment_type' => $request->establishment_type,
                    'attribute1' => $request->attribute1,
                    'attribute2' => $request->attribute2,
                    'attribute3' => $request->attribute3,
                    'attribute4' => $request->attribute4,
                    'attribute5' => $request->attribute5,
                    'fnd_org_type_id' => $request->fnd_org_type_id,
                    'currency_id' => $request->currency_id,
                    'franchisee' => $request->franchisee,
                    'parent_id' => $request->parent_id,
                    'logo' => $request->logo,
                    'mime_type' => $request->mime_type,
                    'file_name' => $request->file_name,
                    'tax_number' => $request->tax_number,
                    'tax_type' => $request->tax_type,
                    'created_by' => Auth::user()->id,
                    'created_at' => $currenttime,
                    'updated_at' => $currenttime,
                ]);

                foreach ($request->site_id as $location_id) {
                    $fnd_org_site = FndOrgSite::create([
                        'org_id' => $fndOrg->id,
                        'site_id' =>$location_id,
                        'status' => $request->status,
                        'deleted' => $fndOrg->deleted,
                        'attribute1' => $fndOrg->attribute1,
                        'attribute2' => $fndOrg->attribute2,
                        'attribute3' => $fndOrg->attribute3,
                        'attribute4' => $fndOrg->attribute4,
                        'attribute5' => $fndOrg->attribute5,
                        'column1' => $request->column1,
                        'primary_flag' => $request->primary_flag,
                        'created_by' => Auth::user()->id,
                        'created_at' => $currenttime,
                        'updated_at' => $currenttime,

                    ]);
                }
                DB::commit();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'fndOrg' => $fndOrg, 'fnd_org_site' => $fnd_org_site]);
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
     *  @author:Sowmya J
     *
     * @created-on: 11 Jan, 2023
     */
    public function fetchOrgBySlug(Request $request)
    {
       
        try {
            $fndOrg = FndOrg::with('fnd_org_site')->where('slug', $request->slug)->first();
          
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getorg'), 'fndOrg' => $fndOrg]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @author:Sowmya J
     *
     * @created-on: 9 Jan, 2023
     *
     *
     * @updated-on:NA
     */
    public function updateOrganisationStatus(Request $request)
    {
        try {
            $fndOrg = FndOrg::where('id', $request->id)->first();
            if ($fndOrg->status == 1) {
                $exists = HrEmployee::where('org_id',$request->id)->where('status',1)->first();
                if ($exists) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.active_users_organisation')]);
                }
                $status = FndOrg::where('id', $request->id)->update(['status' => 0]);
            } else {
                $status = FndOrg::where('id', $request->id)->update(['status' => 1]);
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
     * @created-on: 5 Jan, 2023
     *
     *
     * @updated-on:NA
     */
    public function deleteOrganisation($id)
    {
        //
    }
    public function fetchAllOrganisation()
    {
        try {
            $organisation = FndOrg::where('status', 1)->get();
       
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'organisation_details' => $organisation]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchOrgSite(Request $request)
    {
      
        try {
            $org_site = FndOrgSite::with('fnd_site')->where('org_id', $request->org_id)->where('status',1)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'org_site_details' => $org_site]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }


      /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author:Dion
     *
     * @created-on: 23 Mar, 2023
     */

     public function fetchOrg($id){
        try {
        $org=FndOrg::where('id',$id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'org' => $org]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

     }

}

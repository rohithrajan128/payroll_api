<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetCategories;
use App\Models\AssetChildDetails;
use App\Models\AssetDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssetDetailsApicontroller extends Controller
{
    /*
     *
     * Display a listing of the resource.
     *    @author: Sowmya J
     *
     * @created-on: 08 Feb, 2023
     *
     *
     * @updated-on: N/A
     */
    public function getAssetdetails()
    {
        try {
            $assetdetails = AssetDetails::with('departmentlookupdetails')->with('vendorslist')->with('sitename')->orderBy('created_at','desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'assetdetails' => $assetdetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     * @author: Sowmya J
     *
     * @created-on: 08 Feb, 2023
     *
     *
     * @updated-on: N/A
     *
     */
    public function createAssetdetails(Request $request)
    {

        try {
            $logged_in_employee = Auth::user();

            DB::beginTransaction();
            if ($request->assetdetails['id'] == 0) {
                $assetdetails = AssetDetails::create([
                    'purchased_date' => $request->assetdetails['purchased_date'],
                    'purchased_from' => $request->assetdetails['purchased_from'],
                    'invoice_no' => $request->assetdetails['invoice_no'],
                    'site' =>  $logged_in_employee->hr_employee->site_id,
                    'department' => $request->assetdetails['department'],
                    'assettype' => $request->assetdetails['assettype'],
                    'asset_categorytype' => $request->assetdetails['asset_categorytype'],
                    'description' => $request->assetdetails['description'],
                    'invoice_attached' => $request->assetdetails['invoice_attached'],
                    'status' => $request->assetdetails['status'],
                    'created_by' => Auth::user()->id,

                ]);
            } else {
                $assetdetails = AssetDetails::find($request->assetdetails['id']);
                $assetdetails->purchased_date = $request->assetdetails['purchased_date'];
                $assetdetails->purchased_from = $request->assetdetails['purchased_from'];
                $assetdetails->invoice_no = $request->assetdetails['invoice_no'];
                // $assetdetails->site = $request->assetdetails['site'];
                $assetdetails->department = $request->assetdetails['department'];
                $assetdetails->description = $request->assetdetails['description'];
                $assetdetails->invoice_attached = $request->assetdetails['invoice_attached'];
                $assetdetails->status = $request->assetdetails['status'];

                $assetdetails->updated_by = Auth::user()->id;
                $assetdetails->save();
            }

            // $assetfulldetails = AssetChildDetails::create([
            //    ]);

            foreach ($request->assetdetails['assetslist'] as $assetadded) {
                if ($assetadded['id'] == 0) {
                    $assetfulldetails = AssetChildDetails::create([
                        'parent_category' => $assetadded['parent_category'],
                        'location' => $logged_in_employee->hr_employee->site_id,
                        'child_category' => $assetadded['child_category'],
                        'asset_tag_id' => $assetadded['asset_tagid'],
                        'metric' => $assetadded['metric'],
                        'metric_value' => $assetadded['metric_value'],
                        'quantity' => $assetadded['quantity'],
                        'unit_cost' => $assetadded['unit_cost'],
                        'tax_rate' => $assetadded['tax_rate'],
                        'total_cost' => $assetadded['total_cost'],
                        'brand' => $assetadded['brand'],
                        'model' => $assetadded['model'],
                        'serial_no' => $assetadded['serial_no'],
                        // 'asset_categorytype' => $assetadded['asset_categorytype'],
                        'asset_details_id' => $assetdetails->id,

                        'created_by' => Auth::user()->id,

                    ]);
                } else {
                    $assetfulldetails = AssetChildDetails::where('id', $assetadded['id'])->update([
                        'parent_category' => $assetadded['parent_category'],
                        'location' => $logged_in_employee->hr_employee->site_id,
                        'child_category' => $assetadded['child_category'],
                        'asset_tag_id' => $assetadded['asset_tagid'],
                        'metric' => $assetadded['metric'],
                        'metric_value' => $assetadded['metric_value'],
                        'quantity' => $assetadded['quantity'],
                        'unit_cost' => $assetadded['unit_cost'],
                        'tax_rate' => $assetadded['tax_rate'],
                        'total_cost' => $assetadded['total_cost'],
                        'brand' => $assetadded['brand'],
                        'model' => $assetadded['model'],
                        'serial_no' => $assetadded['serial_no'],
                        // 'asset_categorytype' => $assetadded['asset_categorytype'],
                        'asset_details_id' => $assetdetails->id,
                        // 'updated_at' => $currenttime,
                        'updated_by' => Auth::user()->id,

                    ]);
                }
            }
            DB::commit();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'assetdetails' => $assetdetails, 'assetfulldetails' => $assetfulldetails]);

            DB::commit();
            return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'assetdetails' => $assetdetails, 'assetfulldetails' => $assetfulldetails]);
            // return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'assetdetails' => $assetdetails]);
            // }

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
     * @return \Illuminate\Http\Response @author: Sowmya J
     *
     * @created-on: 08 Feb, 2023
     *
     *
     * @updated-on: N/A
     */
    public function updatedetailedAssetstatus(Request $request)
    {
        try {
            $assetdetails = AssetDetails::where('slug', $request->slug)->first();
            if ($assetdetails->status == 1) {
                $status = assetdetails::where('slug', $request->slug)->update(['status' => 0]);
            } else {
                $status = assetdetails::where('slug', $request->slug)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    /*
     *
    @author: Sowmya J
     *
     * @created-on: 08 Feb, 2023
     *
     *
     * @updated-on: N/A
     */
    public function fetchdetailedAssetBySlug(Request $request)
    {

        try {
            $assetdetails = AssetDetails::with('assetslist')->where('slug', $request->slug)->first();

            // $assetdetailsdup = AssetDetails::with('asset_full_info')->where('slug', $request->slug)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'assetdetails' => $assetdetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAssetCatDetails(Request $request)
    {

        try {

            $asset_cat_details = AssetCategories::with('metricValueFetch', 'metricFetch')->where('id', $request->id)->first();

            // $assetdetailsdup = AssetDetails::with('asset_full_info')->where('slug', $request->slug)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'asset_cat_details' => $asset_cat_details]);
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
    public function deleteAssetDetails($id)
    {
        try {
           $transaction_delete_data= AssetChildDetails::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), '$transaction_delete_data' => $transaction_delete_data]);

        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }

    }
}

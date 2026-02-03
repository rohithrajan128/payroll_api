<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetCategories;
use App\Models\Metric;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AssetCategoriesApiController extends Controller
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

     
    public function AssetCategoriesStatus(request $request)
    {
        try {
            $AssetCategories = AssetCategories::where('id', $request->id)->first();
            if ($AssetCategories->active == 1) {
                $status = AssetCategories::where('id', $request->id)->update(['active' => 0]);
            } else {
                $status = AssetCategories::where('id', $request->id)->update(['active' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createAssetCategories(Request $request)
    {
        try {
            foreach($request->categories_array as $asset_category){
                if ($asset_category['id'] == '0') {
                    $asset_category = AssetCategories::create([
                        'short_name' => $asset_category['short_name'],
                        'asset_type' => $asset_category['asset_type'],
                        'asset_tag_id' => $asset_category['asset_tag_id'],
                        'serialised_item' => $asset_category['serialised_item'],
                        'parent_id' => $asset_category['parent_id'],
                        'parent_metric' => $asset_category['parent_metric'],
                        'child_metric' => $asset_category['child_metric'],
                        'alert_value' => $asset_category['alert_value'],
                        'created_by' => Auth::user()->id,
                    ]);
                    $message=trans('returnmessage.createdsuccessfully');               
                } 
                else {                     
                    $asset_category = AssetCategories::where('id', $asset_category['id'])->update([
                        'short_name' => $asset_category['short_name'],
                        'asset_type' => $asset_category['asset_type'],
                        'asset_tag_id' => $asset_category['asset_tag_id'],
                        'serialised_item' => $asset_category['serialised_item'],
                        'parent_id' => $asset_category['parent_id'],
                        'parent_metric' => $asset_category['parent_metric'],
                        'child_metric' => $asset_category['child_metric'],
                        'alert_value' => $asset_category['alert_value'],
                        'updated_by' => Auth::user()->id,
                    ]);
                    $message=trans('returnmessage.updatedsuccessfully');
                }     
            }
            // if ($request->id == '0') {

              
            //     $Categories = AssetCategories::create([
            //         'short_name' => $categories->short_name,
            //         'asset_type' => $categories->asset_type,
            //         'asset_tag_id' => $request->asset_tag_id,
            //         'serialised_item' => $categories->serialised_item,
            //         'parent_id' => $categories->parent_id,
            //         'parent_metric' => $categories->parent_metric,
            //         'child_metric' => $categories->child_metric,
            //         'alert_value' => $categories->alert_value,
            //         'created_by' => Auth::user()->id,
            //     ]);

            //     return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'Categories' => $Categories , 'id'=>$Categories->id]);
            // } else {
            //     $Categories = AssetCategories::find($request->id);
            //     $Categories->short_name = $request->short_name;
            //     $Categories->asset_type = $request->asset_type;                
            //     $Categories->serialised_item = $request->serialised_item;
            //     $Categories->parent_id = $request->parent_id;
            //     $Categories->asset_tag_id = $request->asset_tag_id;
            //     $Categories->parent_metric = $request->parent_metric;
            //     $Categories->child_metric = $request->child_metric;
            //     $Categories->alert_value = $request->alert_value;
            //     $Categories->updated_by = Auth::user()->id;
            //     $Categories->save();
            // }
            return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);

        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);
        }
    }
    
    public function fetchAssetTagId($id){ 
          try {
        $CategoriesTagid = AssetCategories::select('asset_tag_id')->where('id' , $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'tag_id' => $CategoriesTagid->asset_tag_id]);
        } 
        catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function DeleteAssetcategories($id){  
        $CategoriesParentcheck = AssetCategories::where('parent_id' , $id)->first();
        try {
        if($CategoriesParentcheck){
            $CategoriesChilds = AssetCategories::select('id')->where('parent_id',$id)->get();
            foreach ($CategoriesChilds as $ids){
                $categories = AssetCategories::where('id', $ids->id)->delete();
            }
            $categories = AssetCategories::where('id', $id)->delete();
        }
        else{
            $categories = AssetCategories::where('id', $id)->delete();
        }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_timesheet' => $categories]);
        } 
        catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function getAllassetCategories()//worked
    {
        try {
            $assetCategories = AssetCategories::with('serialisedItemFetch' ,'assetStatusFetch','getParentId','metricValueFetch','metricFetch')->orderBy('parent_id')->get();

            $child_items=AssetCategories::with('serialisedItemFetch' ,'assetStatusFetch','getParentId','metricValueFetch','metricFetch')->where('parent_id','>',0)->get();
            $assetCategoriesParent = AssetCategories::with('serialisedItemFetch' ,'assetStatusFetch','getParentId','metricValueFetch','metricFetch')->where('parent_id', 0)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $assetCategories , 'parent_names' => $assetCategoriesParent,'child_items'=>$child_items]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getCategoriesbyslug($slug)
    {
        try {
            $Categories = AssetCategories::where('slug' , $slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $Categories]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getParentmetricValues()
    {
        try {
            $parentMetric = Metric::where('parent_id' , '0')->where('active' , 1)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $parentMetric]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getChildmetricValues($id)
    {
        try {
            $childMetric = Metric::where('parent_id' , $id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $childMetric]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }

     /**
     * Display a listing of the resource.
     *    @author: Sowmya J
     *
     * @created-on: 17 Feb, 2023
     *
     *
     * @updated-on: N/A
     */
    public function fetchChildCategories($id)
    {
    
        try {
            $parent_id = AssetCategories::where('id',$id)->first();
           $childasset=AssetCategories::where('parent_id',$parent_id->id)->get();
  
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'childasset' => $childasset]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
}

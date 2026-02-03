<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assets;
use App\Models\EmployeeCategories;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *  @author: Sowmya J
     *
     * @created-on: 23 Dec, 2022
     *
     * @updated-on: N/A
     */

    public function getAllCategories()
    {
        try {
            // $asset = Assets::all(); //for ascending order
            $categories = Assets::orderBy('id', 'DESC')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getasset'), 'categories' => $categories]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedassetget'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    /**
     *
     *
     * @author: Sowmya J
     *
     * @created-on: 23 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function createCategories(Request $request)
    {
        try {
            $logged_in_employee = Auth::user();

            $categories_exist = Assets::where('longname', $request->longname)->first();
            if ($request->id == 0) {
                if ($categories_exist) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                } else {
                    DB::beginTransaction();
                    $categories = Assets::create([
                        'longname' => $request->longname,
                        'shortname' => $request->shortname,
                        'icon_name' => $request->icon_name,
                        'status' => $request->status,
                        'created_by' => $logged_in_employee->hr_employee->id,
                    ]);

                    $categorie_employee = EmployeeCategories::create([
                        'emp_id' => $logged_in_employee->hr_employee->id,
                        'categories_id' => $categories->id,
                        'org_id' => $logged_in_employee->hr_employee->org_id,
                        'site_id' => $logged_in_employee->hr_employee->site_id,
                        'is_default_cat_view' => $request->is_default_cat_view,
                    ]);
                    DB::commit();

                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'categories' => $categories]);
                }
            } else {
                DB::beginTransaction();
                $asset = Assets::find($request->id);
                $asset->longname = $request->longname;
                $asset->shortname = $request->shortname;
                $asset->icon_name = $request->icon_name;
                $asset->updated_by = $logged_in_employee->id;
                $asset->save();

                $employee_categories = EmployeeCategories::where('categories_id', $request->id)->update([
                    'is_default_cat_view' => $request->is_default_cat_view,

                ]);

                DB::commit();

                return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
                // }
            }

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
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
     * @author: Sowmya J
     *
     * @created-on: 26 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function getasset(Request $slug)
    {
        try {
            $asset = Assets::where('slug', $slug->slug)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getasset'), 'data' => $asset]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedassetget'), 'errordata' => $e->getmessage()]);
        }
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
     * @author: Sowmya J
     *
     * @created-on: 26 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function updateassetstatus(Request $request)
    {
        try {
            $asset = Assets::where('slug', $request->slug)->first();
            if ($asset->status == 1) {
                $status = Assets::where('slug', $request->slug)->update(['status' => 0]);
            } else {
                $status = Assets::where('slug', $request->slug)->update(['status' => 1]);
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
     * @author: Sowmya J
     *
     * @created-on: 26 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function deleteAssetBySlug(Request $slug)
    {
        try {
            $slugcheck = Assets::where('slug', $slug->slug)->first();

            if ($slugcheck) {
                $asset = Assets::where('slug', $slug->slug)->delete();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.delasset'), 'data' => $asset]);} else {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.slugnotexist')]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddelasset'), 'errordata' => $e->getmessage()]);
        }
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 27 Dec, 2022
     *
     * @updated-on: 28 Dec, 2022
     */
    public function deleteAsset($id)
    {
        try {
            $asset = Assets::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'data' => $asset]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 26 Dec, 2022
     *
     * @updated-on: N/A
     */

    public function fetchCategoryBySlug(Request $request)
    {
        try {
            $category = Assets::where('slug', $request->slug)->join('catgories_view_employee', 'categories.id', 'categories_id')->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.retreived_succes'), 'category' => $category]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAllCategoriesEmployee()
    {
        try {
            $logged_in_employee = Auth::user();

            $categories = Assets::where('status',1)->join('catgories_view_employee', 'categories.id', 'catgories_view_employee.categories_id')->where('emp_id', $logged_in_employee->hr_employee->id)->orwhere('emp_id',null)->where('is_default_cat_view', 0)->orWhere('is_default_cat_view', 1)->select('longname','icon_name','categories.id')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'categories' => $categories]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
}

<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\PmoActivityCategories;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\PmoActivities;
use Illuminate\Http\Request;
use Log;

class PmoActivityCategoriesApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * 
     *  @author: Sowmya J
     *
     * @created-on: 16 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function getCategories()
    {
        try {
            $category =PmoActivityCategories:: orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'category' => $category]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     *
     *  @author: Sowmya J
     *
     * @created-on: 16 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function createCategory(Request $request)
    {
        try {

            $duplicates=PmoActivityCategories::where('category_name',$request->category_name)->where('id','!=',$request->id)->first();
           
            if( $duplicates){
    
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.exists')]);
            
            }

            $currenttime = date('Y-m-d h:i:s');
            if ($request->id > 0) {
                $category = PmoActivityCategories::where('id', $request->id)
                    ->update([
                        'category_name' => $request->category_name,
                        'description' => $request->description,
                        'updated_at' => $currenttime,
                        'updated_by' => Auth::user()->id,
                    ]);
                  

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'category' => $category]);

            } else {
              
                         
                    $category = PmoActivityCategories::create([
                        'category_name' => $request->category_name,
                        'description' => $request->description,
                       
                        'created_by' => Auth::user()->id,

                        'created_at' => $currenttime,
                        'updated_at' => $currenttime,
                    ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'category' => $category]);
                
            }
        
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedcategorycreation'), 'errordata' => $e->getmessage()]);
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 17 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function getcategorybyslug(Request $request)
    {
        try {
            $category = PmoActivityCategories::where('slug',  $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'category' => $category]);
        } catch (\Exception $e) {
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
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: Sowmya J
     *
     * @created-on: 16 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function deleteCategory($id)
    {
        try {
            $deletecategory = PmoActivityCategories::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

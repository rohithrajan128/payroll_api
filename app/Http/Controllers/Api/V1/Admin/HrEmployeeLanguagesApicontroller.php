<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrEmployeeLanguages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class HrEmployeeLanguagesApicontroller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 24 Feb, 2023
     *
     *
     * @updated-on: N/A
     */
    public function getlanguagesKnown($id)
    {
        try {
            $languagesknown = HrEmployeeLanguages::where('emp_id',$id)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'languagesknown' => $languagesknown]);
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
     * @created-on: 24 Feb, 2023
     *
     *
     * @updated-on: N/A
     */
    public function createlanguages(Request $request)
    {
        $currenttime = date('Y-m-d h:i:s');

        try {
            // $languagesknown = HrEmployeeLanguages::where('shortname', $request->shortname)->first();
            // if ($request->languagedetails['id'] == 0) {
            foreach ($request->languagedetails as $langadded) {

                
                    if ($langadded['id'] == '0') {

                        $languagesknown = HrEmployeeLanguages::create([
                            'emp_id' => $request->user_id,
                            'language' => $langadded['language'],
                            'read' => $langadded['read'],
                            'write' => $langadded['write'],
                            'speak' => $langadded['speak'],
                            'updated_at' => $currenttime,
                            'created_by' => Auth::user()->emp_id,
                        ]);
                        $message=trans('returnmessage.createdsuccessfully');               
                    } 
                    else {                     
                        $languagesknown = HrEmployeeLanguages::where('id', $langadded['id'])->update([
                            'emp_id' => $request->user_id,
                            'language' => $langadded['language'],
                            'read' => $langadded['read'],
                            'write' => $langadded['write'],
                            'speak' => $langadded['speak'],
                            'updated_at' => $currenttime,
                            'updated_by' => Auth::user()->id,
                        ]);
                        $message=trans('returnmessage.updatedsuccessfully');
                    }        
            }
            return response()->json(['status' => 'S', 'message' =>  $message, 'languagesknown' => $languagesknown]);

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
     */
    public function fetchlanguagesknown($id)
    {
        try {
            $languagesknown = HrEmployeeLanguages::where('id', $id)->get();
          
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'languagesknown' => $languagesknown]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deletelanguagesKnown($id)
    {
        try {
            $languagesknown = HrEmployeeLanguages::where('id', $id)->delete();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'languagesknown' => $languagesknown]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function checkLanguageExist(Request $request)
    {
        try {
            $languageExist = HrEmployeeLanguages::where('language', $request->language)->where('emp_id',$request->emp_id)->where('id','!=',$request->id)->first();
           if($languageExist){
            return response()->json(['status' => 'EXIST', 'message' => $languageExist->language . " " . trans('returnmessage.lang_already_exist')]);
           }
           else{
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived')]);
           }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }
}

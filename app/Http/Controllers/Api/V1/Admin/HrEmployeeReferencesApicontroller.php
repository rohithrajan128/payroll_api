<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrEmployeeReferences;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class HrEmployeeReferencesApicontroller extends Controller
{
    /**
     * Display a listing of the resource.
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
    public function getallreference($id)
    {
        try {
            $ref_name = HrEmployeeReferences::where('user_emp_id', $id)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'ref_name' => $ref_name]);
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
    public function createReference(Request $request)
    {
        try {
            
            $itscreated = 0;
          
                foreach ($request->reference as $request) {
              
                if ($request['id'] == 0) {
                    $ref_name = HrEmployeeReferences::create([
                        // 'ref_emp_id' => $request->ref_emp_id,
                        'user_emp_id' => $request['user_emp_id'],
                        'name' => $request['name'],
                        'position' => $request['position'],
                        'organisation' => $request['organisation'],
                        'contact_no' => $request['contact_no'],
                        'email' => $request['email'],
                        'address' => $request['address'],
                        'pincode' => $request['pincode'],
                        'city' => $request['city'],
                        'state' => $request['state'],
                        'created_by' => Auth::user()->id,
                    ]);
                  

                } else {
                    $itscreated =  $itscreated +1;

                    $ref_name = HrEmployeeReferences::find($request['id']);
                    // $ref_name->ref_emp_id = $request->ref_emp_id;
                    $ref_name->user_emp_id = $request['user_emp_id'];
                    $ref_name->name = $request['name'];
                    $ref_name->position = $request['position'];
                    $ref_name->organisation = $request['organisation'];
                    $ref_name->contact_no = $request['contact_no'];
                    $ref_name->email = $request['email'];
                    $ref_name->address = $request['address'];
                    $ref_name->pincode = $request['pincode'];
                    $ref_name->city = $request['city'];
                    $ref_name->state = $request['state'];

                    $ref_name->updated_by = Auth::user()->id;
                    $ref_name->save();
                 
                    // }
                }

            }

            if( $itscreated > 0){
                return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'ref_name' => $ref_name]);
            }
            else{
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'ref_name' => $ref_name]);
            }

        } catch (\Exception $e) {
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
    public function fetchreference($id)
    {
        try {
            $ref_num = HrEmployeeReferences::where('id', $id)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'ref_num' => $ref_num]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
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
     */
    public function deleteReference($id)
    {
        try {
            $ref_name = HrEmployeeReferences::where('id', $id)->delete();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'ref_name' => $ref_name]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

    }
}

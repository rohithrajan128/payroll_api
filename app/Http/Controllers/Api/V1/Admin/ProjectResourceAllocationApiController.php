<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\PmoProject;
use App\Models\ProjectResourceAllocation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class ProjectResourceAllocationApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *
     * @author: Sowmya J
     *
     * @created-on: 16 Jan, 2023

     * @updated-on: 06 feb,2023
     */
    public function getallresource(Request $request)
    {
        try {
            $project = PmoProject::where('slug', $request->slug)->first();
            $formatted_current_date = Carbon::now()->format('Y-m-d');

            $expired_project= ProjectResourceAllocation::where('end_date','>=', $formatted_current_date)
            ->orWhere('end_date',NULL)->pluck('id');
            
           $resources = ProjectResourceAllocation::whereIn('id',$expired_project)->
           where('project_id', $project->id)->with('hr_emp_id','pmo_projectid','user_id')
           ->orderBy('created_at', 'desc')->get();
    

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'resources' => $resources]);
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
    public function createResource(Request $request)
    {
        try {
            $formatted_current_date=Carbon::now()->format('Y-m-d');
            $currenttime = date('Y-m-d h:i:s');
            if ($request->id > 0) {
                if (ProjectResourceAllocation::where('emp_id', $request->emp_id)
                ->where('project_id', $request->project_id)->where('end_date' ,'>=' ,$request->start_date)
                ->where('id', '!=', $request->id)->count() >= 1) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                else{
                       $resource = ProjectResourceAllocation::where('id', $request->id)
                    ->update([
                        'emp_id' => $request->emp_id,
                        'project_id' => $request->project_id,
                        'start_date' => $request->start_date,
                        'end_date' => $request->end_date,
                        'updated_at' => $currenttime,
                        'updated_by' => Auth::user()->id,
                    ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'resource' => $resource]);
                }
             
            } else {
                if (ProjectResourceAllocation::where('emp_id', $request->emp_id)
                ->where('project_id', $request->project_id)->where('end_date' ,'>=' ,$request->start_date)
               ->count() >= 1) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                else{
                      $resource = ProjectResourceAllocation::create([
                    'emp_id' => $request->emp_id,
                    'project_id' => $request->project_id,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'created_by' => Auth::user()->id,
                    'created_at' => $currenttime,
                    'updated_at' => $currenttime,
                ]);
                }
              
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'resource' => $resource]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedresourceallocation'), 'errordata' => $e->getmessage()]);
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
     *  @author: Sowmya J
     *
     * @created-on: 17 Jan, 2023
     *
     * @updated-on: N/A
     */
    public function editResource($id)
    {
        try {
            $resources = ProjectResourceAllocation::where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'resources' => $resources]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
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
     *
     *  @author: Sowmya J
     *
     * @created-on: 16 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function deleteResource($id)
    {
     
        try {
            $deleteresource = ProjectResourceAllocation::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *
     * @author: Sowmya J
     *
     * @created-on: 16 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function getempid(Request $request)
    {
        try {
            $user_id=Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id',$user_id)->value('site_id');

 

            $empid = HrEmployee::
              where('org_id',$request->org_id)
            ->where('id','!=',$request->projects)
            ->where('org_id',$org_id)
            ->where('site_id',$site_id)
            ->where('status',1)
            ->where('empno','!=',null)
            ->orderBy('created_at', 'desc')
            ->get();

   
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'emp_ids' => $empid]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *
     * @author: Sowmya J
     *
     * @created-on: 16 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function getprojectid(Request $request)
    {
        try {
            $projectid = PmoProject::orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'project_ids' => $projectid]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *
     * @author: Sowmya J
     *
     * @created-on: 25 Jan, 2023

     * @updated-on: N/A
     */
    public function getresourcehistory(Request $request)
    {

        try {
            $formatted_current_date = Carbon::now()->format('Y-m-d');

            $project = PmoProject::where('slug', $request->slug)->first();

            $resources = ProjectResourceAllocation::with('hr_emp_id')->with('pmo_projectid')->where('end_date', '<', $formatted_current_date )->where('project_id', $project->id)->orderBy('created_at', 'desc')->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'resources' => $resources]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *
     * @author: Sowmya J
     *
     * @created-on: 07 march, 2023

     * @updated-on: N/A
     */
    public function getprojectsWorked(Request $request)
    {

        try {
            $user_id=Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id',$user_id)->value('site_id');

            $userempid = HrEmployee::where('slug', $request->slug)->first();

            $reportingto = ProjectResourceAllocation::with('pmo_projectid', 'pmo_projectid.manager_details')->where('emp_id', $userempid->id)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'userid' => $reportingto]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }

//

    }

}

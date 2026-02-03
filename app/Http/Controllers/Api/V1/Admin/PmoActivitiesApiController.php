<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\PmoActivities;
use App\Models\PmoProject;
use App\Models\PmoProjectActivities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Log;

class PmoActivitiesApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 17 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function getActivities(Request $request)
    {
        try {

            $project = PmoProject::where('slug', $request->slug)->first();
            $projectID =  $project->id;

            $activity = PmoProjectActivities::with('activity_id', 'project_id')->where('project_id', $project->id)->orderBy('created_at', 'desc')->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'activity' => $activity , 'projectID' => $projectID]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     * @author: Sowmya J
     *
     * @created-on: 17 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function createActivity(Request $request)
    {
      

        try {
         
            $currenttime = date('Y-m-d h:i:s');
            if ($request->id > 0) {
               
                $activity = PmoActivities::where('id', $request->activity_id)
                    ->update([

                        'activity_name' => $request->activity_id['activity_name'],
                        'description' => $request->activity_id['description'],
                        'category_id' => $request->activity_id['category_id'],

                        'updated_at' => $currenttime,
                        'updated_by' => Auth::user()->id,
                    ]);

            

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'activity' => $activity]);

            }
             else {

                DB::beginTransaction();
                $activity = PmoActivities::create([
                    'activity_name' => $request->activity_id['activity_name'],
                    'description' => $request->activity_id['description'],
                    'category_id' => $request->activity_id['category_id'],
                    'created_by' => Auth::user()->id,

                    'created_at' => $currenttime,
                    'updated_at' => $currenttime,
                ]);

                $projectactivity = PmoProjectActivities::create([
                    'activity_id' => $activity->id,
                    'project_id' => $request->project_id['id'],

                    'created_at' => $currenttime,
                    'updated_at' => $currenttime,
                ]);
                DB::commit();

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'activity' => $activity, 'projectactivity' => $projectactivity]);

            }
        } catch (\Exception $e) {
            DB::rollback();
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
    public function fetchactivitybyslug(Request $request)
    {
        try {
            $activity = PmoActivities::where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'activity' => $activity]);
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
     * @author: Sowmya J
     *
     * @created-on: 17 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */
    public function deleteActivity($id)
    {
       
        try {
            // $activity = PmoActivities::where('id', $id)->delete();
            $activity = PmoProjectActivities::with('activity_id', 'project_id')->where('id', $id)->delete();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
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

    public function editActivity($id)
    {
        try {

            $activities = PmoProjectActivities::with('project_id')->with('activity_id')->where('id', $id)->first();
        
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'activities' => $activities]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

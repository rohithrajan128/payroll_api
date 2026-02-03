<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\FndUserRoles;
use App\Models\PmoProject;
use App\Models\PmoProjectActivities;
use App\Models\ProjectResourceAllocation;
use App\Models\Role;
use Carbon\Carbon;
use App\Models\HrEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Log;
use Auth;
class PmoProjectApiController extends Controller
{
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 12 Jan, 2023
     */
    public function index(Request $request)
    {

        try {
            $projects = PmoProject::with('manager_details')->orderBy('created_at', 'desc')->paginate(10);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'projects' => $projects]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

     /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 19 Jan, 2023
     */
     public function fetchActiveProjects(Request $request)
    {
        try {
            $user_id=Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id',$user_id)->value('site_id');
            $userRoleisHR = false;
            $projectAppliedby = HrEmployee::where('id', $request->emp_id)->first();
            $user_role=$projectAppliedby->emprole_name;
            foreach ($projectAppliedby->emprole_name as $roles) {
                
                if ($roles == 'HR') {
                    $userRoleisHR = true;
                }}
           
            if($userRoleisHR){
                $projects = PmoProject::with('manager_details')->where('active_flag','=',1)->where('org_id',$org_id)->where('site_id',$site_id)->orderBy('created_at', 'desc')->get();
                $projects_inactive = PmoProject::with('manager_details')->where('active_flag','=',0)->where('org_id',$org_id)->where('site_id',$site_id)->orderBy('created_at', 'desc')->get();
            }
           else{
            $userRoleisManager = false;

$is_manager = 'Manager';

foreach ($projectAppliedby->emprole_name as $roles) {
                
    if ($roles == 'Manager') {
        $userRoleisManager = true;
    }}


    if($userRoleisManager){
        $projects = PmoProject::with('manager_details')->where('active_flag','=',1)->where('project_manager_id' , $request->emp_id)->orderBy('created_at', 'desc')->get();
        $projects1=PmoProject::join('pmo_project_allocation', 'pmo_project.id', '=', 'pmo_project_allocation.project_id')->with('manager_details')->where('pmo_project_allocation.emp_id',$request->emp_id)->where('active_flag','=',1)->select('pmo_project.*')->orderBy('pmo_project.created_at', 'desc')->get();
       $projects=$projects->concat($projects1);
        $projects_inactive = PmoProject::with('manager_details')->where('project_manager_id', $request->emp_id)->where('active_flag','=',0)->orderBy('created_at', 'desc')->get();
        $projects_inactive1=PmoProject::join('pmo_project_allocation', 'pmo_project.id', '=', 'pmo_project_allocation.project_id')->with('manager_details')->where('pmo_project_allocation.emp_id',$request->emp_id)->where('active_flag','=',0)->select('pmo_project.*')->orderBy('pmo_project.created_at', 'desc')->get();
        $projects_inactive=$projects_inactive->concat($projects_inactive1);
        // $projects = PmoProject::join('pmo_project_allocation', 'pmo_project.id', '=', 'pmo_project_allocation.project_id')->with('manager_details')->where('active_flag','=',1)->where('project_manager_id' , $request->emp_id)->orWhere('pmo_project_allocation.emp_id',$request->emp_id)->where('active_flag','=',1)->select('pmo_project.*')->distinct('id')->orderBy('created_at', 'desc')->get();
        // $projects_inactive = PmoProject::where('active_flag','=',0)->join('pmo_project_allocation', 'pmo_project.id', '=', 'pmo_project_allocation.project_id')->with('manager_details')->where('project_manager_id', $request->emp_id)->orWhere('pmo_project_allocation.emp_id',$request->emp_id)->select('pmo_project.*')->distinct('id')->orderBy('created_at', 'desc')->get();
Log::info( $projects_inactive);
    }else{
        $projects=PmoProject::join('pmo_project_allocation', 'pmo_project.id', '=', 'pmo_project_allocation.project_id')->with('manager_details')->where('pmo_project_allocation.emp_id',$request->emp_id)->where('active_flag','=',1)->select('pmo_project.*','pmo_project_allocation.*')->orderBy('pmo_project.created_at', 'desc')->get();
        $projects_inactive=PmoProject::join('pmo_project_allocation', 'pmo_project.id', '=', 'pmo_project_allocation.project_id')->with('manager_details')->where('pmo_project_allocation.emp_id',$request->emp_id)->where('active_flag','=',0)->select('pmo_project.*','pmo_project_allocation.*')->orderBy('pmo_project.created_at', 'desc')->get();
 
    }


           
        }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'projects' => $projects, 'projects_inactive' => $projects_inactive,'user_role'=>$user_role]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchPmoProjects()
    {
        try {
            $Pmoprojects = PmoProject::where('active_flag','=',1)->orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'projects' => $Pmoprojects, ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 19 Jan, 2023
     */
    public function fetchInactiveProjects(Request $request)
    {

        try {
            $projects = PmoProject::with('manager_details')->where('active_flag','=',0)->orderBy('created_at', 'desc')->paginate(10);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'projects' => $projects]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 12 Jan, 2023
     */
    public function store(Request $request)
    {

        $currenttime = date('Y-m-d h:i:s');
        $id = $request->id;
        $user_id=Auth::user()->emp_id;
        $org_id = HrEmployee::where('id', $user_id)->value('org_id');
        $site_id = HrEmployee::where('id',$user_id)->value('site_id');
        // $validator = Validator::make($request->all(), [
        //     'project_name' => 'required',
        //     'project_manager_id' => 'required',
        //     'start_date' => 'required',
        //     'end_date' => 'required',
        // ]);

        // if ($validator->fails()) {
        //     return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);
        // }

        try {
            // if ($request->project_name) {
            //     $exists = PmoProject::where('id', '!=', $request->id)->where('project_name', $request->project_name)->first();
            //     if ($exists) {
            //         return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
            //     }
            // }

            if ($id > 0) {
                $projectdetails = PmoProject::where('id', $id)
                    ->update([
                        'project_name' => $request->project_name,
                        'project_manager_id' => $request->project_manager_id,
                        'client_name'=>$request->client_name,
                        'start_date' => $request->start_date,
                        'org_id'=>$org_id,
                        'site_id'=>$site_id,
                        'end_date' => $request->end_date,
                        'active_flag' => $request->active_flag,
                        'description' => $request->description,
                        'updated_at' => $currenttime,
                    ]);
                $projectdetails = PmoProject::where('id', $request->id)->first();
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'systemparameter' => $projectdetails]);
            } else {
                $projectdetails = PmoProject::create([
                    'project_name' => $request->project_name,
                    'project_manager_id' => $request->project_manager_id,
                    'client_name'=>$request->client_name,
                    'start_date' => $request->start_date,
                    'org_id'=>$org_id,
                    'site_id'=>$site_id,
                    'end_date' => $request->end_date,
                    'active_flag' => $request->active_flag,
                    'description' => $request->description,
                    'created_at' => $currenttime,
                ]);

               
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'systemparameter' => $projectdetails]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 12 Jan, 2023
     */
    public function deleteProject($id)
    {
        try {
            $deleteprojectdetails = PmoProject::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 12 Jan, 2023
     */
    public function fetchProjectBySlug(Request $request)
    {

        try {

            $user_id=Auth::user();
            $user_role=HrEmployee::where('id',$user_id->emp_id)->first();
            $user_role=$user_role->emprole_name;
            $projects = PmoProject::where('slug', $request->slug)->first();
            $team_manager=PmoProject::with('manager_details')->where('slug', $request->slug)->first();
            $team_members=ProjectResourceAllocation::with('hr_emp_id')->where('project_id',$projects->id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'projects' => $projects,'team_manager'=>$team_manager,'team_members'=>$team_members,'user_role'=>$user_role]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *  @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 18 Jan, 2023
     */
    public function fetchProjectIdBySlug(Request $request)
    {

        try {
            $projects = PmoProject::where('slug', $request->slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'projects' => $projects]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 12 Jan, 2023
     */

    public function deleteHrProject($id)
    {
        try {
            $deleteproject = PmoProject::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * @author: dion
     *
     * @created-on:
     *
     * @author: Sowmya J
     *
     * @updated-on: 12 Jan, 2023
     */
    public function updateProjectStatus(request $request)
    {
        try {
            $projectdetails = PmoProject::where('id', $request->id)->first();
            if ($projectdetails->active_flag == 1) {
                $active_flag = PmoProject::where('id', $request->id)->update(['active_flag' => 0]);
            } else {
                $active_flag = PmoProject::where('id', $request->id)->update(['active_flag' => 1]);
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
     * @created-on: 13 Jan, 2023
     *
     *
     *
     * @updated-on: N/A
     */

    public function getManagerList()
    {
        try {
            $user_id=Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id',$user_id)->value('site_id');
            $roleid = Role::where('rolename', "Manager")->first();
            $userid = FndUserRoles::
            with('managerdetails')
            ->join('hr_employee', 'fnd_user_role.user_id', '=', 'hr_employee.id')
            ->where('fnd_user_role.role_id', $roleid->id)
            ->where('hr_employee.org_id',$org_id)
            ->where('hr_employee.site_id',$site_id)
            ->select('fnd_user_role.*')
            ->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getmanagerlist'), 'managerlist' => $userid]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtogetmanagerlist'), 'errordata' => $e->getmessage()]);
        }
    }

    //rohith for fetching manager name from project_manager_id
    public function fetchpProjectDetails($slug)
    {
        try {
            $projectDetails = PmoProject::where('slug', $slug)->with('manager_details')->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'projectDetails' => $projectDetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function fetchCurrentProjectWorking($emp_id)
    {
        try {
            $formatted_current_date = Carbon::now()->format('Y-m-d');
            $projectDetails = ProjectResourceAllocation::where('end_date',NULL)
            ->orWhere('end_date','>=' ,$formatted_current_date)->
            where('start_date', '<=' ,$formatted_current_date)
            ->where('emp_id', $emp_id)->
            with('pmo_projectid','pmo_projectid.manager_details')->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'project_worked_on' => $projectDetails]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

}

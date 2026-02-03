<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\FndUserRoles;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Log;

class RolesApiController extends Controller
{
    /**
     * @function: to fetch Role details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @author: Sowmya J
     *
     * @updated-on: 6 Feb,2023
     */
    public function index()
    {
        try
        {
            $userinfo = Auth::user()->emp_id;
      
           $fndroleids =FndUserRoles::where('user_id',  $userinfo)->pluck('role_id');
     
            $roleid = Role::whereIN('id',  $fndroleids)->pluck('role_display_name');
      
           if($roleid->contains('SuperUser')){
            $roles=Role::orderBy('created_at', 'desc')->get();
           }
           elseif($roleid->contains('Admin') || $roleid->contains('HR')){
            if($roleid->contains('Admin')){
         

                $roles= Role::whereIn('role_display_name',['HR','Employee','Manager'])->orderBy('created_at', 'desc')->get();
            }else{
      

                $roles= Role::whereIn('role_display_name',['Employee','Manager'])->orderBy('created_at', 'desc')->get();
            }
           }else{
           
            $roles=[];
           }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'role' => $roles]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to store Role details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function store(Request $request)
    {
        try
        {
            $currenttime = date('Y-m-d h:i:s');

            if (Role::where('role_display_name', $request->rolename)->count() > 0) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.role') . $request->rolename . trans('returnmessage.exists')]);
            }
            $Role = Role::create([
                'rolename' => $request->rolename,
                'role_display_name' => $request->rolename,
                'roledescription' => $request->roledescription,
                'created_at' => $currenttime,
            ]);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'role' => $Role]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to edit Role details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function edit($slug)
    {
        try
        {
            $Role = Role::where('slug', $slug)->firstOrFail();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'role' => $Role]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to update Role details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function update(Request $request, $id)
    {
        try
        {
            if (Role::where('rolename', $request->rolename)->where('id', '!=', $id)->count() > 0) {
                return response()->json(['status' => 'E', 'message' => 'Role ' . $request->rolename . ' already exists.']);
            }
            $Role = Role::findOrFail($id);
            $Role->update($request->all());
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'role' => $Role]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to delete Role details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function destroy($id)
    {
        try
        {
            Role::destroy($id);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_delete')]);
        }
    }

    /**
     * @function: to fetch Role details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @author : Sowmya J
     * @updated-on: 20 Dec, 2022
     */
    public function fetchRole(Request $request)
    {
        $userrow = Auth::user()->id;

        try {
            if ($userrow == 1) {
                $roles = Role::get();
            } else {
                $roles = Role::where('id', '>=', $userrow)->get();
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'roles' => $roles]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAllRole(Request $request)
    {
        try {
            $all_roles = Role::get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'roles_details' => $all_roles]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

}

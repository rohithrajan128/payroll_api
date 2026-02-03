<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\ToDo;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class EmpTodoApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function fetchEmployeeTodo(Request $request)
    {
        try {
            $user_role = HrEmployee::where('id', $request->user_id)->first();
            $data = ToDo::whereJsonContains('assign_to', $request->user_id)->orWhere('created_by', $request->user_id)->orderBy('favourite', 'DESC')
            ->get(['id', 'favourite', 'due_date', 'remind_me_date', 'remind_me_time', 'task_name', 'status']);
            if (in_array('HR', $user_role->emprole_name->toArray()) || in_array('Manager', $user_role->emprole_name->toArray())) {
                $assign_emp_lov = HrEmployee::where('site_id', $user_role->site_id)->where('org_id', $user_role->org_id)->where('id', '!=', $user_role->id)->get(['id', 'firstname', 'middlename', 'lastname','empno']);
                $assign_emp_lov->push(['id' => $user_role->id, 'Full_Code' => 'You']);
            } else {
                $assign_emp_lov = collect();
                $assign_emp_lov->push(['id' => $user_role->id, 'Full_Code' => 'You']);
            }
            $data->map(function ($item, $key) {
                $color = 'primary';
                $avatarcolor = 'success';
                if ($key % 5 == 0) {
                    $avatarcolor = 'success';
                };
                if ($key % 5 == 1) {
                    $avatarcolor = 'warning';
                };
                if ($key % 5 == 2) {
                    $avatarcolor = 'info';
                };
                if ($key % 5 == 3) {
                    $avatarcolor = 'error';
                };
                if ($key % 5 == 4) {
                    $avatarcolor = 'primary';
                };
                if ($item->status == 'To Do') {
                    $color = 'primary';
                }
                if ($item->status == 'In Progress') {
                    $color = 'warning';
                }
                if ($item->status == 'Completed') {
                    $color = 'success';
                }
                $item['color'] = $color;
                $item['avatarcolor'] = $avatarcolor;
            });
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $data, 'assign_to' => $assign_emp_lov]);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function SaveToDo(Request $request)
    {
        try {
            if ($request->id > 0) {
                $data = $request->all();
                $data['assign_to'] =  json_encode($request->assign_to);
                $data['updated_by'] = Auth::user()->emp_id;
                $todo = ToDo::findOrFail($request->id);
                $todo->update($data);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                $data = $request->all();
                $data['assign_to'] =  json_encode($request->assign_to);
                $data['created_by'] = Auth::user()->emp_id;
                $data['status'] = 'To Do';
                $todo = ToDo::create($data);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully')]);
            }
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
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
        try {
            $lead = Lead::with('fetchcountry', 'fetchstate', 'fetchcity', 'fetchcurrency', 'fetchleadowner')->findOrFail($id);
            if ($lead->lead_status == 'New') {
                $lead['status_color'] = '#E91E63';
            } else if ($lead->lead_status == 'Keeping in touch') {
                $lead['status_color'] = 'primary';
            } else if ($lead->lead_status == 'Disqualified') {
                $lead['status_color'] = 'error';
            } else if ($lead->lead_status == 'Converted') {
                $lead['status_color'] = 'success';
            } else if ($lead->lead_status == 'Sales Ready') {
                $lead['status_color'] = '#9C27B0';
            } else {
                $lead['status_color'] = 'warning';
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'lead' => $lead]);
        } catch (\Exception $e) {
            Log::info($e);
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
   

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function updateToDoFavourite(Request $request)
    {

        try {
            $fav_update = ToDo::where('id', $request->id)->first();
            if ($fav_update->favourite == 1) {
                $todo_fav = ToDo::where('id', $request->id)->update(['favourite' => 0]);
            } else {
                $todo_fav = ToDo::where('id', $request->id)->update(['favourite' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function EditToDoTask(Request $request)
    {
        try {
            $data = ToDo::where('id', $request->id)->with('createdby_details', 'assigned_emp_details')->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function updateToDostatus(Request $request)
    {

        try {
            $status_update = ToDo::where('id', $request->id)->update(['status' => $request->status]);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

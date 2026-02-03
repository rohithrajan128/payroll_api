<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmpDesignation;
use App\Models\EmployeeLevel;
use App\Models\HrEmployee;
use Auth;
use Illuminate\Http\Request;

class EmployeeDesignationApiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $designations_data = EmpDesignation::with('level_details')
                ->where('org_id', $request->org_id)
                ->where('site_id', $request->site_id)->orderBy('created_at', 'desc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'designations_data' => $designations_data]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function store(Request $request)
    {
        try {

            foreach ($request->designation as $designation_data) {

                if (EmpDesignation::where('designation', $designation_data['designation'])->where('org_id', $request->org_id)->where('site_id', $request->site_id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $store_designation = EmpDesignation::create([
                    'designation' => $designation_data['designation'],
                    'designation_description' => $designation_data['designation_description'],
                    'org_id' => $request->org_id,
                    'site_id' => $request->site_id,
                    'level_id' => $designation_data['level_id'],
                ]);
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'store_designation' => $store_designation]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function update(Request $request, $id)
    {

        try {

            $user_id = Auth::user()->emp_id;
            $user_org_site_id = HrEmployee::where('id', $user_id)->select('org_id', 'site_id')->first();

            // $site_id = HrEmployee::where('id', $user_id)->value('site_id');
            if (EmpDesignation::where('designation', $request->designation)->where('id', '!=', $request->id)
                ->where('org_id', $user_org_site_id->org_id)
                ->where('site_id', $user_org_site_id->site_id)
                ->count() > 0) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
            }

            $designation = EmpDesignation::findOrFail($id);
            $designation->update($request->all());
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function edit($slug)
    {
        try {
            $designation_data = EmpDesignation::where('slug', $slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'designation_data' => $designation_data]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function destroy($id)
    {
        try {

            EmpDesignation::destroy($id);
            // EmpDesignation::where('parent_id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function employeeDesignation(Request $request)
    {
        try {
            $emp_designation = EmpDesignation::where('org_id', $request->org_id)->orWhere('org_id', null)->where('site_id', $request->site_id)->orWhere('site_id', null)->get();
            return response()->json(['status' => 'S', 'emp_designation' => $emp_designation]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }

    public function fetchLevelDetails()
    {
        try {
            $employee_level = EmployeeLevel::where('status', 1)->get();
            return response()->json(['status' => 'S', 'employee_level' => $employee_level]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
    public function fetchDesignationLevelData(Request $request)
    {
        try {
            $employee_level = EmployeeLevel::where('status', 1)->where('org_id', $request->org_id)->orWhere('org_id', null)->where('site_id', $request->site_id)->orWhere('site_id', null)->get();
            return response()->json(['status' => 'S', 'employee_level' => $employee_level]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);

        }
    }
}

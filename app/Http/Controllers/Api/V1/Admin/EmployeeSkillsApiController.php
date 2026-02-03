<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeSkills;
use App\Models\LookUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;

class EmployeeSkillsApiController extends Controller
{
    /**
     * @function: to edit menu details.
     *
     * @author: Rohith R
     *
     * @created-on: 19 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function createEmployeeSkills(Request $request)
    {
        try {

            // die();
            Log::info($request->skills_data);
            foreach ($request->skills_data as $skill) {
                if (EmployeeSkills::where('emp_id', $request->emp_id)->where('skills', $skill['skills'])->exists()) {

                    EmployeeSkills::where('emp_id', $request->emp_id)->where('skills', $skill['skills'])->delete();
                }

                $all_skills = EmployeeSkills::create([
                    'emp_id' => $request->emp_id,
                    'skills' => $skill['skills'],
                    'proficiency' => $skill['proficiency'],
                    'experience' => $skill['experience'],
                    'last_worked_on' => $skill['last_worked_on'],
                ]);

            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully')]);

        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreateskill'), 'errordata' => $e->getmessage()]);
        }
    }

    public function deleteEmployeeSkills($id)
    {
        try {
            $data = EmployeeSkills::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.faileddelskills'), 'errordata' => $e->getmessage()]);
        }
    }

    public function fetchEmployeeSkills($id)
    {
        try {
            $EmployeeSkills = EmployeeSkills::where('emp_id', $id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getskills'), 'data' => $EmployeeSkills]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failgetskill'), 'errordata' => $e->getmessage()]);
        }
    }
    public function fetchEditEmployeeSkills($id)
    {
        try {
            $EmployeeSkills = EmployeeSkills::where('id', $id)->first();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.getskills'), 'employee_skills' => $EmployeeSkills]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failgetskill'), 'errordata' => $e->getmessage()]);
        }
    }
    public function AddEmpSkills(Request $request)
    {

        $getparentid = LookUp::where('shortname', $request->lookup)->value('id');
        try {
            $createLookUp = LookUp::create([
                'status' => 1,
                'longname' => $request->skills,
                'shortname' => $request->skills,
                'parent_id' => $getparentid,
            ]);

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'lookupid' => $createLookUp]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);
        }
    }

}

<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeLevel;
use App\Models\EmpDesignation;
use Illuminate\Http\Request;
use App\Models\HrEmployee;
use Auth;
use Log;
use DB;

class EmployeeLevelApiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $level_details = EmployeeLevel::with('designationArray')->orderBy('created_at', 'desc')
                ->where('org_id', $request->org_id)->orWhere('org_id',null)
                ->where('site_id', $request->site_id)->orWhere('site_id',null)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'level_details' => $level_details]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            if (EmployeeLevel::where('level',$request->level_data['level'])->where('org_id', $request->org_id)->where('site_id', $request->site_id)->count() > 0) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
            }
            $store_level = EmployeeLevel::create([
                'level' => $request->level_data['level'],
                'level_description' => $request->level_data['level_description'],
                'org_id' => $request->org_id,
                'site_id' => $request->site_id,
            ]);
            //store the designation
foreach($request->level_data['designation_array'] as $designation) {
   $emp_designation =EmpDesignation::create([
        'designation' => $designation['designation'],
        'level_id'=>$store_level->id,
        'org_id' => $request->org_id,
        'site_id' => $request->site_id,
    ]);
}
  DB::commit();
        return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'store_designation' => $emp_designation]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function edit($slug)
    {
        try {
            $level_data = EmployeeLevel::with('designationArray')->where('slug', $slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'level_data' => $level_data]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function update(Request $request, $id)
    {

        try {

            if (EmployeeLevel::where('level',$request->level_data['level'])->where('org_id', $request->org_id)->where('site_id', $request->site_id)->where('id','!=',$request->level_data['id'])->count() > 0) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
            }
            DB::beginTransaction();
            
                        $level = EmployeeLevel::findOrFail($id);
                        $level->update($request->all());
                        $required_ids=[];
                        $n=0;
                        $parent_id = $id;

                       
                foreach ($request->level_data['designation_array'] as $designation_item) {
                    // if (EmpDesignation::where('designation', $designation_item->designation)->where('parent_id',"!=",$parent_id)->count() > 0 && $designation_item) {
                    //     return response()->json(['status' => 'E', 'message' => trans('returnmessage.designation_already_exists')]);
                    // }
                
            $desig_item=EmpDesignation::where('id',$designation_item['id'])->first();
            

                  if(isset($desig_item)){
                    //update
                    $update_level = EmpDesignation::where('id',$designation_item['id'])
                    ->update([
                        'designation' => $designation_item['designation'],
                        'level_id' => $parent_id,
                        ]);
                    $required_ids[$n]=$desig_item['id'];
                    $n++;
                  }
                  else{
                    //create
                    $ref_detail = EmpDesignation::create([
                        'designation' => $designation_item['designation'],
                        'level_id' => $parent_id,
                        'org_id' => $request['org_id'],
                        'site_id' => $request['site_id'],
                        ]);
                $required_ids[$n]=$ref_detail->id;
                $n++;
                  }
            }
            
            $child_items=EmpDesignation::where('level_id',$parent_id)->whereNotIn('id',$required_ids)->delete();

            // $user_id = Auth::user()->emp_id;
            // $user_org_site_id = HrEmployee::where('id', $user_id)->select('org_id', 'site_id')->first();
    
            // // $site_id = HrEmployee::where('id', $user_id)->value('site_id');
            // if (EmployeeLevel::where('level', $request->level)->where('id', '!=', $request->id)
            //     ->where('org_id', $user_org_site_id->org_id)
            //     ->where('site_id', $user_org_site_id->site_id)
            //     ->count() > 0) {
            //     return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
            // }

            // $level_data = EmployeeLevel::findOrFail($id);
            // $level_data->update($request->all());
            DB::commit();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function destroy($id)
    {
        try {

            EmployeeLevel::destroy($id);
            // EmpDesignation::where('parent_id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function fetchAllDesignation(Request $request)
    {
        try {
            $level=null;
            if($request->slug){
                $level=EmployeeLevel::where('slug',$request->slug)->value('id');
            }
            $all_designations = EmpDesignation::where('org_id', $request->org_id)
            ->where('site_id', $request->site_id)->where('level_id','!=',$level)->orderBy('created_at', 'desc')
                ->pluck('designation');


            $designation_exists = EmpDesignation::with('level_details')->where('org_id', $request->org_id)
            ->where('site_id', $request->site_id)->where('level_id','!=',$level)->orderBy('created_at', 'desc')
                ->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'all_designations' => $all_designations,'designation_exists'=>$designation_exists]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function updateStatus(Request $request)
    {
        try {
            $section_update = EmployeeLevel::where('id', $request->id)->first();
            if ($section_update->status == 1) {
                $active_status = EmployeeLevel::where('id', $request->id)->update(['status' => 0]);
            } else {
                $active_status = EmployeeLevel::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

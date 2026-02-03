<?php
namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\LookUp;
use App\Models\TimeSheets;
use App\Models\HrEmployee;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Log;

class CompOffApiController extends Controller
{
    public function FetchAppliedCompoff()
    {

        try {
            $orgID = HrEmployee::where('id',Auth::user()->emp_id)->value('org_id');
            $CompOff = collect();
            $appliedCompoffDates = TimeSheets::where('comp_off_flag', 1)->where('org_id',$orgID)->where('submit_for_approval',1)->distinct()->select('unique_id_compoff')->where('unique_id_compoff' ,'!=',null)->get();       
            $appliedCompoffs = TimeSheets::where('comp_off_flag', 1)->where('org_id',$orgID)->where('submit_for_approval',1)->with('project_details', 'employee_details')->get();       
            $day_type = null;
            foreach ($appliedCompoffDates as $dates) {                
                $appliedCompoffDatesLoop = TimeSheets::where('comp_off_flag', 1)->where('unique_id_compoff', $dates->unique_id_compoff)->with('project_details', 'employee_details')->first();

                $checkcommondaytype = TimeSheets::where('comp_off_flag', 1)->where('unique_id_compoff', $dates->unique_id_compoff)->get();
                $totaltimeworked = $checkcommondaytype->sum('no_of_hrs');
                if ($totaltimeworked >= 8) {
                    $day_type = 'Full Day';
                }
                if (($totaltimeworked <= 7) && ($totaltimeworked >= 4)) {
                    $day_type = 'Half Day';
                }
                $statusColor = 'primary';
                if ($appliedCompoffDatesLoop->comp_off_approval == 'Pending') {
                    $statusColor = 'primary';
                }
                if ($appliedCompoffDatesLoop->comp_off_approval == 'Approved') {
                    $statusColor = 'success';
                }
                if ($appliedCompoffDatesLoop->comp_off_approval == 'Rejected') {
                    $statusColor = 'error';
                }
               
                $CompOff = $CompOff->push((object) [
                  'compoffarray' => $appliedCompoffDatesLoop , 'day_type' => $day_type , 'status_color' => $statusColor
                ]);
              
            }
    
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'appliedcompoff' => $CompOff , 'allcompoffs' =>$appliedCompoffs]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function CompOffstatusChange(Request $request)
    {
        try {
            $compoffstatuslookup = LookUp::where('slug', 'leave_status')->first();
            $compoffstatuslookupapprove = LookUp::where('parent_id', $compoffstatuslookup->id)->where('shortname', 'Approved')->first();
            $compoffstatuslookupreject = LookUp::where('parent_id', $compoffstatuslookup->id)->where('shortname', 'Rejected')->first();
            if ($request->status == 'reject') {
                $updatecompoffstatus = TimeSheets::where('unique_id_compoff', $request->id)->update([
                    'comp_off_approval' => $compoffstatuslookupreject->shortname,
                    'timesheet_status' => $compoffstatuslookupreject->shortname,
                ]);
            }
            if ($request->status == 'approve') {
                $updatecompoffstatus = TimeSheets::where('unique_id_compoff', $request->id)->update([
                    'comp_off_approval' => $compoffstatuslookupapprove->shortname,
                    'timesheet_status' => $compoffstatuslookupapprove->shortname,
                ]);
            }

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.statusupdatedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
}

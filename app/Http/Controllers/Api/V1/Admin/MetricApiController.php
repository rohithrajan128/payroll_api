<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Metric;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MetricApiController extends Controller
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
    public function updateMetricStatus(request $request)
    {
        try {
            $Metric = Metric::where('id', $request->id)->first();
            if ($Metric->active == 1) {
                $status = Metric::where('id', $request->id)->update(['active' => 0]);
            } else {
                $status = Metric::where('id', $request->id)->update(['active' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createMetric(Request $request)
    {
        try {
            $categories_exist = Metric::where('short_name', $request->short_name)->where('id', '!=', $request->id)->first();
            if ($categories_exist) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
            }
            if ($request->id == '0') {
                $Metric = Metric::create([
                    'short_name' => $request->short_name,
                    'long_name' => $request->long_name,
                    'created_by' => Auth::user()->id,
                ]);

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'Metric' => $Metric, 'id' => $Metric->id]);
            } else {
                $Metric = Metric::find($request->id);
                $Metric->short_name = $request->short_name;
                $Metric->long_name = $request->long_name;
                $Metric->updated_by == Auth::user()->id;
                $Metric->save();
                return (['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'updated_data' => $Metric, 'id' => $Metric->id]);
            }

        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);
        }
    }

    public function createMetricValue(Request $request)
    {
        $metricvalueExist = Metric::where('parent_id', $request->metric_values[0]['parent_id'])->first();
        try {
            foreach ($request->metric_values as $values) {
                if ($values['id'] == '0') {

                    $Metric = Metric::create([
                        'metric_value' => $values['metric_value'],
                        'parent_id' => $values['parent_id'],
                        'created_by' => Auth::user()->id,
                    ]);

                } else {

                    $Metric = Metric::where('id', $values['id'])->update([
                        'metric_value' => $values['metric_value'],
                        'parent_id' => $values['parent_id'],
                        'updated_by' => Auth::user()->id,
                    ]);
                }
            }
            if ($metricvalueExist) {
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'Metric' => $Metric]);
            } else {
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'Metric' => $Metric]);
            }
        } catch (\Exception $e) {

            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedtocreate'), 'errordata' => $e->getmessage()]);
        }
    }

    public function createMetricValueDelete(Request $request)
    {

        try {
            foreach ($request->delete_ids as $ids) {
                $Metric = Metric::where('id', $ids)->delete();
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_timesheet' => $Metric]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function GetallMetric()
    {
        try {
            $Metric = Metric::where('parent_id', '0')->with('metricValue_relation')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $Metric]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getMetricbyslug($slug)
    {
        try {
            $Metric = Metric::where('slug', $slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $Metric]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function getMetricvalues($slug)
    {
        try {
            $parent_id = Metric::where('slug', $slug)->value('id');
            $Metric_values = Metric::select('id', 'parent_id', 'metric_value')->where('parent_id', $parent_id)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $Metric_values]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }

    public function getMetricValuesByLongname($longname)
    {
        try {
            $Metric = Metric::where('long_name', $longname)->first();
            $metric_id = $Metric->id;
            $Metric_values = Metric::select('id', 'parent_id', 'metric_value')->where('parent_id', $metric_id)->get();

            // $Metric_values = Metric::select('id', 'parent_id', 'metric_value')->where('parent_id' , $id)->get();

            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'data' => $Metric_values]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.failedorgget'), 'errordata' => $e->getmessage()]);
        }
    }
    public function deleteMetricParent($id)
    {
        $MetricParentcheck = Metric::where('parent_id', $id)->first();
        try {
            if ($MetricParentcheck) {
                $MetricChilds = Metric::select('id')->where('parent_id', $id)->get();
                foreach ($MetricChilds as $ids) {
                    $metricDelete = Metric::where('id', $ids->id)->delete();
                }
                $metricDelete = Metric::where('id', $id)->delete();
            } else {
                $metricDelete = Metric::where('id', $id)->delete();
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_timesheet' => $metricDelete]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

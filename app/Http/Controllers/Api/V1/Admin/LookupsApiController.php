<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\HrEmployee;
use App\Models\LookUp;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Log;
class LookupsApiController extends Controller
{
    /**
     * @function: to fetch Lookup details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function index(Request $request)
    {
        try {
            $lookups = LookUp::where('parent_id', 0)->orderBy('seq','ASC')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'lookups' => $lookups]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to store Lookup details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function store(Request $request)
    {
        try {
            $user_id = Auth::user()->emp_id;
            $org_id = HrEmployee::where('id', $user_id)->value('org_id');
            $site_id = HrEmployee::where('id', $user_id)->value('site_id');
            if ($request->slug) {
                $lookups = LookUp::where('slug', $request->slug)->first();
                $request['parent_id'] = $lookups->id;
            }
            $request['org_id'] = $org_id;
            $request['site_id'] = $site_id;
            $lookup = LookUp::create($request->all());
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'lookup' => $lookup]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to edit Lookup details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function edit($slug)
    {
        try {
            $lookup = LookUp::where('slug', $slug)->firstOrFail();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.data_return'), 'lookup' => $lookup]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to update Lookup details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function update(Request $request, $id)
    {
        try {
            $lookup = LookUp::findOrFail($id);
            $lookup->update($request->all());
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to delete Lookup details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function destroy($id)
    {
        try {
            LookUp::destroy($id);
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch parent Lookup details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function parentlookups()
    {
        try {
            $lookups = LookUp::where('parent_id', 0)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'lookups' => $lookups]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch Lookup details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function lookupdata($type)
    {
        try {
            $Parentlookupid = LookUp::where('shortname', $type)->first();
            $lookups = LookUp::where('parent_id', $Parentlookupid->id)->distinct()->orderBy('seq', 'asc')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'lookups' => $lookups]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch Lookup details.
     *
     * @author: Suprith S
     *
     * @created-on: 4 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function fetchLookup(Request $request)
    {
        $lookup_type = $request->lookup_type;
        $validator = Validator::make($request->all(), [
            'lookup_type' => 'required',
        ]);
        try {
            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()]);
            } else {
                $parent = LookUp::where('shortname', $lookup_type)
                    ->first();
                if ($parent) {
                    $childs = LookUp::where('parent_id', $parent->id)->where('status', 1)->orderBy('seq', 'asc')->get();
                    if (count($childs) == 0) {
                        return response()->json(['status' => 'E', 'message' => trans('returnmessage.details_not_found')]);
                    }
                    return response()->json(['status' => 'S', 'message' => trans('returnmessage.lookup_values'), 'lookup_details' => $childs]);
                } else {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.details_not_found')]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createLookupDropdown(Request $request)
    {
        try {
            $parentLookup = LookUp::where('shortname', $request->parentname)->where('parent_id', 0)->first();
            $check_shortname_exist = LookUp::where('parent_id', $parentLookup->id)->where('longname',$request->shortname)->first();
            if ($parentLookup) {
            if ($check_shortname_exist) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.lookup_exist')]);
            } 
            else{
                $latest_seq = LookUp::where('parent_id', $parentLookup->id)->where('parent_id', '!=', 0)->orderBy('seq', 'DESC')->first();
                if ($latest_seq) {
                    $sequence = ($latest_seq->seq) + 1;
                } else {
                    $sequence = 1;
                }
                $createLookUp = LookUp::create([
                    'status' => 1,
                    'longname' => $request->shortname,
                    'shortname' => $request->shortname,
                    'parent_id' => $parentLookup->id,
                    'seq' => $sequence,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'), 'lookup' => $createLookUp]);
            }
        }
            else {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.undefined_parent_name')]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

}

<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use App\Models\Countries;
use App\Models\States;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Log;
class CountriesApiController extends Controller
{
    /**
     * @function: to fetch countries data.
     *
     * @author: Santhosha G
     *
     * @created-on: 6 Dec, 2022
     *
     * @updated-on: 7 Dec, 2022
     */
    public function index()
    {
        try {
            $countries = Countries::with('states', 'states.cities')->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'countries' => $countries]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch countries data using slug.
     *
     * @author: Santhosha G
     *
     * @created-on: 6 Dec, 2022
     *
     * @updated-on: 13 Dec, 2022
     */
    public function getCountriesBySlug($slug)
    {
        try {
            $countries = Countries::where('slug', $slug)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'countries' => $countries]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch countries data using Id.
     *
     * @author: Santhosha G
     *
     * @created-on: 6 Dec, 2022
     *
     * @updated-on: 13 Dec, 2022
     */
    public function getCountriesById($id)
    {
        try {
            $countries = Countries::where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'countries' => $countries]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to save countries details.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: 12 Dec, 2022
     */
    public function saveCountries(Request $request)
    {
        $currenttime = date('Y-m-d h:i:s');
        $id = $request->id;
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);
        }

        try {
            if ($id > 0) {
                $countries = Countries::where('id', $id)
                    ->update([
                        'name' => $request->name,
                        'updated_at' => $currenttime,
                    ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'countries' => $countries]);
            } else {
                $countries = Countries::create([
                    'name' => $request->name,
                    'updated_at' => $currenttime,
                    'created_at' => $currenttime,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'countries' => $countries]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to delet countries details.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function deleteCountries($id)
    {
        try {
            $countries = Countries::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to update countries status.
     *
     * @author: Santhosha G
     *
     * @created-on: 12 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function saveStates(Request $request)
    {
        $currenttime = date('Y-m-d h:i:s');
        $id = $request->id;
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);
        }

        try {
            if ($id > 0) {
                $states = States::where('id', $id)
                    ->update([
                        'name' => $request->name,
                        'updated_at' => $currenttime,
                    ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'states' => $states]);
            } else {
                $states = States::create([
                    'name' => $request->name,
                    'country_id' => $request->country_id,
                    'updated_at' => $currenttime,
                    'created_at' => $currenttime,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'states' => $states]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to setch states details.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: 8 Dec, 2022
     */
    public function fetchStates(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country_id' => 'required',
        ]);

        try {
            if ($validator->fails()) {
                return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);
            }
            $states = States::where('country_id', $request->country_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'states' => $states]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to setch states details using slug.
     *
     * @author: Santhosha G
     *
     * @created-on: 12 Dec, 2022
     *
     * @updated-on: 13 Dec, 2022
     */
    public function getStatesBySlug($slug)
    {
        try {
            $states = States::where('slug', $slug)->first();
            $country_id = States::where('slug', $slug)->first('country_id');
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'states' => $states, 'country_id' => $country_id->country_id]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to setch states details using Id.
     *
     * @author: Santhosha G
     *
     * @created-on: 12 Dec, 2022
     *
     * @updated-on: 13 Dec, 2022
     */
    public function getStatesById($id)
    {
        try {
            $states = States::where('id', $id)->first();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'states' => $states]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to setch states name.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: 9 Jan,2023
     */
    public function fetchStatesName( $name)
    {
        try {
            $country_id = Countries::where('id', $name)->first();
            $cid = $country_id->id;
            $name = States::where('country_id', $cid)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'states' => $name]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to setch cities name.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: 9 Jan,2023
     */
    public function fetchCitiesName($id)
    {
        try {
            $state_id = States::where('id', $id)->first();
            $sid = $state_id->id;
            $id = Cities::where('state_id', $sid)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'cities' => $id]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to delete states.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function deleteStates($id)
    {
        try {
            $states = States::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to save cities details.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function saveCities(Request $request)
    {
        $currenttime = date('Y-m-d h:i:s');
        $id = $request->id;
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);
        }

        try {
            if ($id > 0) {
                $cities = Cities::where('id', $id)
                    ->update([
                        'name' => $request->name,
                        'updated_at' => $currenttime,
                    ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully'), 'cities' => $cities]);
            } else {
                $cities = Cities::create([
                    'name' => $request->name,
                    'country_id' => $request->country_id,
                    'state_id' => $request->state_id,
                    'updated_at' => $currenttime,
                    'created_at' => $currenttime,
                ]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'cities' => $cities]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch cities details.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function fetchCities(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'state_id' => 'required',
        ]);

        try {
            if ($validator->fails()) {
                return response()->json(['status' => 'E', 'message' => $validator->errors()->all()]);
            }
            $cities = Cities::where('state_id', $request->state_id)->get();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'cities' => $cities]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to fetch cities details using slug.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: 13 Dec, 2022
     */
    public function getCitiesBySlug($slug)
    {
        try {
            $cities = Cities::where('slug', $slug)->first();
            $state_id = Cities::where('slug', $slug)->first('state_id');
            $country_id = Cities::where('slug', $slug)->first('country_id');
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'cities' => $cities, 'state_id' => $state_id->state_id, 'country_id' => $country_id->country_id]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to delete cities details.
     *
     * @author: Santhosha G
     *
     * @created-on: 7 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function deleteCities($id)
    {
        try {
            $cities = Cities::where('id', $id)->delete();
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

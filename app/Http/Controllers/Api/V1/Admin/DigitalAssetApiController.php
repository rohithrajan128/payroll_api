<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\EntityDigitalAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DigitalAssetApiController extends Controller
{
    /**
     * @function: to fetch uploaded image details.
     *
     * @author: Santhosha G
     *
     * @created-on: 6 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function uploadedImages(Request $request)
    {
        try {
            $assets = EntityDigitalAsset::with('user')
                ->where('type', $request->type);

            if (Auth::user()->active_role_id == 7) {
                $assets = $assets->where('user_uploaded', 0);
            }

            if ($request->search) {
                $assets = $assets->where(function ($query) use ($request) {
                    $query->where('alt_text', 'LIKE', "%{$request->search}%")
                        ->orWhere('description', 'LIKE', "%{$request->search}%")
                        ->orWhere('category', 'LIKE', "%{$request->search}%");
                });
            }

            if ($request->fromdate && $request->todate) {
                $assets = $assets->whereBetween('photo_year', [$request->fromdate, $request->todate]);
            }

            $assets = $assets->orderBy('id', 'desc')
                ->paginate(10);

            return response()->json(['status' => 'S', 'message' => 'uploaded Images ' . $assets->count(), 'assets' => $assets]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to shared image details.
     *
     * @author: Santhosha G
     *
     * @created-on: 6 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function sharedImages(Request $request)
    {
        try {
            $assets = EntityDigitalAsset::with('user')
                ->where('type', 'Image')
                ->where('entity_type', 'SUPERUSER')
                ->where('status', 1);

            if ($request->search) {
                $assets = $assets->where(function ($query) use ($request) {
                    $query->where('alt_text', 'LIKE', "%{$request->search}%")
                        ->orWhere('description', 'LIKE', "%{$request->search}%")
                        ->orWhere('category', 'LIKE', "%{$request->search}%");
                });
            }

            if ($request->fromdate && $request->todate) {
                $assets = $assets->whereBetween('photo_year', [$request->fromdate, $request->todate]);
            }

            $assets = $assets->orderBy('alt_text', 'asc')
                ->paginate(10);

            return response()->json(['status' => 'S', 'message' => 'Found ' . $assets->count() . ' assets', 'assets' => $assets]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    /**
     * @function: to town images details.
     *
     * @author: Santhosha G
     *
     * @created-on: 6 Dec, 2022
     *
     * @updated-on: N/A
     */
    public function townImages(Request $request)
    {
        try {
            $assets = EntityDigitalAsset::with('user')
                ->where('type', 'Image')
                ->where('status', 1);

            if ($request->search) {

                $assets = $assets->where(function ($query) use ($request) {
                    $query->where('alt_text', 'LIKE', "%{$request->search}%")
                        ->orWhere('description', 'LIKE', "%{$request->search}%")
                        ->orWhere('category', 'LIKE', "%{$request->search}%");
                });
            }

            if ($request->fromdate && $request->todate) {
                $assets = $assets->whereBetween('photo_year', [$request->fromdate, $request->todate]);
            }

            $assets = $assets->orderBy('alt_text', 'asc')
                ->paginate(10);

            return response()->json(['status' => 'S', 'message' => 'Found ' . $assets->count() . ' assets', 'assets' => $assets]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

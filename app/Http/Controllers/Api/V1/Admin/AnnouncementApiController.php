<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcements;
use Illuminate\Http\Request;
use Log;

class AnnouncementApiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $announcement_details = Announcements::where('org_id', $request->org_id)->where('site_id', $request->site_id)->orderBy('created_at', 'desc')->get();
            return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'announcement_details' => $announcement_details]);
        } catch (Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }

    public function createAnnouncements(Request $request)
    {
      
        try {
            if ($request->id > 0) {
                if (Announcements::where('title', $request->title)->where('id', '!=', $request->id)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                Announcements::where('id', $request->id)->update([
                    'title' => $request->title,
                    'content' => $request->content,
                    'document_upload' => $request->document_upload,
                    'status' => $request->status]);
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.updatedsuccessfully')]);
            } else {
                if (Announcements::where('title', $request->title)->count() > 0) {
                    return response()->json(['status' => 'E', 'message' => trans('returnmessage.already_exists')]);
                }
                $emplyee_number = Announcements::create([
                    'title' => $request->title,
                    'content' => $request->content,
                    'document_upload' => $request->document_upload,
                    'org_id' => $request->org_id,
                    'site_id' => $request->site_id,
                ]);

                return response()->json(['status' => 'S', 'message' => trans('returnmessage.createdsuccessfully'), 'emplyee_number' => $emplyee_number]);
            }
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function editAnnouncements(Request $request)
    {
        try {
            $announcement_details = Announcements::where('slug', $request->slug)->first();
            $announcement_array = [];
        
            if ($request->org_id) {
                $announcement_array = Announcements::where('status', 1)->where('org_id', $request->org_id)->where('site_id', $request->site_id)->orderBy('created_at', 'desc')->get();
          
            }
            return response(['status' => 'S', 'announcement_details' => $announcement_details, 'announcement_array' => $announcement_array]);
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function deleteAnnouncements($id)
    {
        try {
            $deleted_announcement = Announcements::where('id', $id)->delete();
            return response(['status' => 'S', 'message' => trans('returnmessage.deletedsuccessfully'), 'deleted_announcement' => $deleted_announcement]);
        } catch (Exception $e) {
            return response(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
    public function updateAnnouncementsStatus(Request $request)
    {
        try {
            $section_update = Announcements::where('id', $request->id)->first();
            if ($section_update->status == 1) {
                $active_status = Announcements::where('id', $request->id)->update(['status' => 0]);
            } else {
                $active_status = Announcements::where('id', $request->id)->update(['status' => 1]);
            }
            return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
        }
    }
}

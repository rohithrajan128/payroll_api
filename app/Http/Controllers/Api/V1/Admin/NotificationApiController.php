<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Auth;


class NotificationApiController extends Controller
{
    public function index(){
        try{
           $user_id=Auth::user()->emp_id;
           $notification= Notification::with('emp_details')->where('manager_id',$user_id)->orderBy('created_at','desc')->get();
           $notification_count= Notification::where('manager_id',$user_id)->where('is_new',1)->count();
           return response(['status' => 'S', 'message' => trans('returnmessage.dataretreived'), 'notification' => $notification,'notification_count'=>$notification_count]);
        }catch(Exception $e){
            return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'errordata' => $e->getmessage()]);
  
        }
    }


    public function updateNotificationsStatus(Request $request){
        {
            try {
                $user_id=Auth::user()->emp_id;
                    $status = Notification::where('manager_id', $user_id)->update(['is_new' => 0]);
           $notification_count= Notification::where('manager_id',$user_id)->where('is_new',1)->count();
             
                return response()->json(['status' => 'S', 'message' => trans('returnmessage.saved_success'),'notification_count'=>$notification_count]);
            } catch (\Exception $e) {
                return response()->json(['status' => 'E', 'message' => trans('returnmessage.error_processing'), 'error_data' => $e->getmessage()]);
            }
        }
    }


    
}

<?php

namespace App\Http\Controllers\Notification;

use App\Login;
use App\models\Notice\Alert;
use App\models\Settings\Module;
use App\models\Settings\NotificationModule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\ActivityLogger;
use Spatie\Activitylog\Models\Activity;

class NotificationController extends Controller{

    public function readatNotifications(Request $request){
        try{
            DB::table('notifications')
                ->where('id','=',$request->notification_id)
                ->update(['read_at' =>  Carbon::now()]);
            return response()->json([
                'status' =>  'success'
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status' =>  'error'
            ]);
        }
    }

    public function allNotificaions(Request $request)
    {
        return view('notification.notification');
    }

    public function retrieveNotifications(Request $request){
        $login = Login::find(Auth::id());
        //dd($login->unreadNotifications->count());
        return response()->json([
            'status'            =>  'success',
            'allNotifications'  =>  Auth::user()->unreadNotifications,
            'unreadCount'       =>  Auth::user()->unreadNotifications->count(),
        ]);

    }

    public function notificationTemplates(Request $request){
        $allModules     =   NotificationModule::distinct()->select('module_name')->orderBy('module_name','ASC')->get();
        //dd($allModules);
        $allModulesNoti =  NotificationModule::all(['id','module_name','module_status','type','type_status','type_description','push','sms','email','notification','alert']);
        $modules    =  [];
        foreach ($allModules as $greatMod) {
            foreach ($allModulesNoti as $module) {
                if ($greatMod->module_name==$module->module_name) {
                    $sinMod[$greatMod->module_name][] = (object)[
                        'id' => $module->id,
                        'module_name' => $module->module_name,
                        'module_status' => $module->module_status,
                        'type' => $module->type,
                        'type_status' => $module->type_status,
                        'type_description' => $module->type_description,
                        'noti' => (object)[
                            'push' => $module->push,
                            'sms' => $module->sms,
                            'email' => $module->email,
                            'notification' => $module->notification,
                            'alert' => $module->alert,
                        ]
                    ];
                    $modules = $sinMod;
                }
            }
        }
//        sort($modules);
//        dd($modules);
        $objModules    =   (object)$modules;

        $retrieve_all   =   Activity::orderBy('log_name','ASC')->distinct()->get(['log_name']);
//        dd($retrieve_all);
        $unassigned_modules =   [];
        foreach ($retrieve_all as $single) {
            $my_explode = explode('\\', $single->log_name);
            //dd($my_explode);
            if ($my_explode[0] == "App") {
                $my_last = $my_explode[count($my_explode) - 1];
//                if (!NotificationModule::where([
//                    'module_name' => $my_last,
//                ])->exists()) {
                    $unassigned_modules[]   =   $my_last;
//                }
            }
        }
        sort($unassigned_modules);
        //dd($unassigned_modules);
//        dd( $objModules);
        /*return view('settings.set_notification_templates',[
            'modules'   =>  $objModules,
            'unassigned_modules'    =>  (object)$unassigned_modules
        //dd($objModules);*/
      /*  return view('settings.set_notification_templates',[
            'modules'   =>  $objModules
        ]);  */
        return view('settings.set_notification_templates_new',[
            'modules'   =>  $objModules,
            'unassigned_modules'    =>  (object)$unassigned_modules
        ]);
    }

    public function updateNotificationModulesStatus(Request $request){
        //dd($request->all());
        $check  =   NotificationModule::findOrFail($request->module_name);
        $type   =   $request->type_name;
        if ($request->check==true) {
            $check->$type = 1;
        }
        else{
            $check->$type = 0;
        }
        $check->update();
        return response()->json([
            'status'    =>  "success",
            'message'    =>  "Updated"
        ]);
    }

    public function getNotificationModulesDescription(Request $request){
        //dd($request->moduleId);
        $check  =   NotificationModule::findOrFail($request->moduleId);
        return response()->json([
            'status'    =>  'success',
            'message'   =>  'success',
            'description'   =>  $check->type_description,
            'type'  =>  $check->module_name.' ('. $check->type.')'
        ]);
    }

    public function updateNotificationModuleDescription(Request $request){
//        dd($request->all());
        $request->validate([
            'description'   =>  'required',
            'nmid'   =>  'required|exists:notification_modules,id',
        ]);
        $check  =   NotificationModule::findOrFail($request->nmid);
        $check->type_description    =   $request->description;
        $check->save();
        return redirect()->back()->with('success','Updated');
    }

    public function notificationModule(){
     //   dd('aa');
        $count  =   0;
        $retrieve_all   =   Activity::distinct()->get(['log_name']);
//        dd($retrieve_all);
        foreach ($retrieve_all as $single){
            $my_explode =   explode('\\',$single->log_name);
            //dd($my_explode);
            if ($my_explode[0]=="App"){
                $find_single_log    =   Activity::where('log_name',$single->log_name)->distinct()->get(['description']);
//                dd($find_single_log);
                $my_last    =   $my_explode[count($my_explode)-1];
                foreach ($find_single_log as $method){
//                    dd($my_last,$method->description);
                    if (!NotificationModule::where([
                        'module_name'   =>  $my_last,
                        'type'          =>  $method->description
                    ])->exists()){
                        $newNoti    =   new NotificationModule();
                        $newNoti->module_name       =   $my_last;
                        $newNoti->module_status     =   0;
                        $newNoti->type              =   $method->description;
                        $newNoti->type_status       =   0;
                        $newNoti->type_description  =   "demo text";
                        $newNoti->push              =   0;
                        $newNoti->sms               =   0;
                        $newNoti->email             =   0;
                        $newNoti->save();
                        $count++;
                    }
                }


            }
//            dd($my_explode);
        }
//        dd($retrieve_all);
       return redirect()->back()->with('success',"$count new Module Created");
    }

    public function notificationModuleEnable(Request $request){
//        dd($request->all());
        if ($request->exists('module')) {
            foreach ($request->module as $module) {
                $moduleActions = $request->moduleAction[$module];
//            dd($moduleActions);
                foreach ($moduleActions as $action) {
                    if (!NotificationModule::where([
                        'module_name' => $module,
                        'type' => $action
                    ])->exists()) {
                        $newNoti = new NotificationModule();
                        $newNoti->module_name = $module;
                        $newNoti->module_status = 0;
                        $newNoti->type = $action;
                        $newNoti->type_status = 0;
                        $newNoti->type_description = "demo text";
                        $newNoti->push = 0;
                        $newNoti->sms = 0;
                        $newNoti->email = 0;
                        $newNoti->save();
                    }
                }
            }
            return redirect()->back()->with('success', "Module Created");
        }
        else{
            return redirect()->back()->with('error', "Please select atleast one module");
        }
    }

    public function deleteNoduleNotification(Request $request){
//        dd($request->all());
        if(NotificationModule::findOrFail($request->value)){
            NotificationModule::destroy($request->value);
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "removed"
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'   =>  "removed"
            ]);
        }
    }

    public function retrieveModuleNotificationActions(Request $request){
//        dd($request->modName);
        $modules    =   [];
        $action_log =   Activity::Where('log_name', 'like', '%' . $request->modName . '%')->distinct()->get(['description']);
        foreach ($action_log as $log){
            if (!array_key_exists($log->description, $modules)){
                $modules[]  =   $log->description;
            }
        }
        $action_alert =   Alert::Where('log_name', 'like', '%' . $request->modName . '%')->distinct()->get(['type']);
        foreach ($action_alert as $log){
            if (!array_key_exists($log->type, $modules)){
                $modules[]  =   $log->type;
            }
        }
        //dd($modules);
        return response()->json([
            'status'    =>  "success",
            'data'  =>  $modules
        ]);
    }

}

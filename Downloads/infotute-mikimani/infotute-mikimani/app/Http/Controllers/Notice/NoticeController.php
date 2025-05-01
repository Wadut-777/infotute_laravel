<?php

namespace App\Http\Controllers\Notice;

use App\Jobs\otpJob;
use App\Jobs\PushNotificationJob;
use App\Login;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\Clas;
use App\models\Department;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\FCM\FCMDevice;
use App\models\Mails\SentMail;
use App\models\Notice\Notice;
use App\models\SMS\SentSMS;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Style\Section;

class NoticeController extends Controller{

    private $smsFrom    =   "DEMOsms";
    public function __construct(){
        /*$currentSession =   AcademicSession::where([
            ['status','active']
        ])
            ->whereDate('start_date','<=',Carbon::now())
            ->whereDate('end_date','>=',Carbon::now())
            ->first();
        $this->currentSessionId   =   $currentSession->id;*/
//        $this->currentSessionId   =   MyHelper::currentSessionId();
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            return $next($request);
        });
    }

    public function retrieveNoticeDetails(Request $request){
        //dd($request->all());
        $notice_details =   Notice::findOrFail($request->notice_id,['id','title','description','students','teachers','parents','staffs','start_date','end_date','notification','attachment']);
        $notice_details->start_date   =  Carbon::parse($notice_details->start_date)->format('Y-m-d');
        $notice_details->end_date     =  Carbon::parse($notice_details->end_date)->format('Y-m-d');
        $notice_details->attachment   =  asset('storage/notices/'.$notice_details->attachment);

        $retrieve_pub_type  =   DB::table('notice_publish_types')
                                ->where([
                                    ['notice_id',$notice_details->id]
                                ])
                                ->select('type','type_id')
                                ->get();
        $notice_details->all          =  count($retrieve_pub_type);
        $publish_types           =  [
            'departments'       =>  null,
            'courses'           =>  null,
            'specializations'   =>  null,
            'classes'           =>  null,
        ];
        foreach ($retrieve_pub_type as $sin_pub){
            $type_id    =   $sin_pub->type_id;
            if ($sin_pub->type=="department"){
                $publish_types['departments'][]   =   [
                    'id'   =>  $type_id,
                    'name' =>  Department::findOrFail($type_id,['name'])->name
                ];
            }
            elseif ($sin_pub->type=="course"){
                $publish_types['courses'][]   =   [
                    'id'   =>  $type_id,
                    'name' =>  AcademicCourse::findOrFail($type_id,['name'])->name
                ];
            }
            elseif ($sin_pub->type=="specialization"){
                $publish_types['specializations'][]   =   [
                    'id'   =>  $type_id,
                    'name' =>  AcademicSpecialization::findOrFail($type_id,['name'])->name
                ];
            }
            elseif ($sin_pub->type=="class"){
                $publish_types['classes'][]   =   [
                    'id'   =>  $type_id,
                    'name' =>  Clas::findOrFail($type_id,['name'])->name
                ];
            }
            else{

            }
        }
        return response()->json([
           'status'         =>  'success',
           'notice_details' =>  $notice_details,
           'publish_types'  =>  $publish_types
        ]);
    }

    //method to delete a notice
    public function deleteNotice(Request $request){
        $deleteNotice   =   Notice::findOrFail($request->noticeID)->delete();
        if ($deleteNotice){
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    //method to update a notice
    public function updateNotice(Request $request){
        //dd($request->all());
        $request->validate([
            'notice_id'     =>  'required|exists:notices,id',
            'title'         =>  'required',
            'description'   =>  'required',
            'start_date'    =>  'required|date',
            'end_date'      =>  'required|date|after:start_date',
            'publish'       =>  'required',
        ]);
        $id =   $request->notice_id;
        DB::beginTransaction();
        try {
            if ($request->exists('attachment')){
                $mypath          =  Storage::putFile('public/notices', $request->attachment);
                $image_unique_id =  explode('/', trim($mypath, '/'))[2];
            }
            $retrieveNotice  =  Notice::findOrFail($id);
            $retrieveNotice->title       = $request->title;
            $retrieveNotice->description = $request->description;

            $retrieveNotice->parents    =   null;
            $retrieveNotice->students   =   null;
            $retrieveNotice->teachers   =   null;
            $retrieveNotice->staffs     =   null;

            $retrieveNotice->start_date   =   Carbon::parse($request->start_date)->format('Y-m-d');
            $retrieveNotice->end_date     =   Carbon::parse($request->end_date)->format('Y-m-d');
            foreach ($request->publish as $key=>$value){
                if ($value == 'parents') {
                    $retrieveNotice->parents = 1;
                } else if ($value == 'students') {
                    $retrieveNotice->students = 1;
                } else if ($value == 'teachers') {
                    $retrieveNotice->teachers = 1;
                } else if ($value == 'staffs') {
                    $retrieveNotice->staffs = 1;
                }
            }
            if ($request->exists('attachment')) {
                $retrieveNotice->attachment = $image_unique_id;
            }
            if ($request->exists('notification')){
                $retrieveNotice->notification = 1;
            }
            $retrieveNotice->update();
            DB::commit();
            return redirect()->route("view-notices")->with('success', 'Notice updated successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e);
        }
    }

    //method to view notice edit page
    public function editNotice($id){
        $retrieveNotice     =   Notice::findOrFail($id);
        return view("notices.edit-notice",[
            'retrieveNotice'    =>  $retrieveNotice
        ]);
    }

    //method to view all notices
    public function viewNotices(){
        $allNotices         =   Notice::orderBy('start_date', 'DESC')->get();
        $allDepartments     =   MyHelper::academic("departments",$this->currentSessionId,null);
        $allCourses         =   MyHelper::academic("courses",$this->currentSessionId,null);
        $allSpecialization  =   MyHelper::academic("specializations",$this->currentSessionId,null);
        $allClasses         =   MyHelper::academic("classes",$this->currentSessionId,null);
        $allTeachers        =   (object)MyHelper::allUsers("teachers");
        $allStaffs          =   (object)MyHelper::allUsers("staffs");
      /*  return view("notices.view-notice",[
            'allNotices'           =>  $allNotices,
            "allDepartments"       =>  $allDepartments,
            "allCourses"           =>  $allCourses,
            "allSpecialization"    =>  $allSpecialization,
            "allClasses"           =>  $allClasses,
        ]); */
        return view("notices.view-notice_new",[
            'allNotices'           =>  $allNotices,
            "allDepartments"       =>  $allDepartments,
            "allCourses"           =>  $allCourses,
            "allSpecialization"    =>  $allSpecialization,
            "allClasses"           =>  $allClasses,
            'allTeachers'   =>  $allTeachers,
            'allStaffs'     =>  $allStaffs
        ]);
    }

    //method to save new notice
    public function saveNotice(Request $request){
       // dd($request->all());
        $request->validate([
            'pub_type'      =>  'required',
            'publish'       =>  'required',
            'title'         =>  'required',
            'start_time'         =>  'required',
            'end_time'         =>  'required',
            'start_date'    =>  'required|date',
            'end_date'      =>  'required|date|after_or_equal:start_date',
            /*'attachment'    =>  'required|mimes:jpeg,jpg,png,pdf',*/
        ]);
        $pub_type   =   $request->pub_type;

        if ($pub_type=="departments"){
            $request->validate([
                'departments'       =>  'required',
            ]);
        }
        elseif ($pub_type=="courses"){
            $request->validate([
                'courses'       =>  'required',
            ]);
        }
        elseif ($pub_type=="specializations"){
            $request->validate([
                'specializations'       =>  'required',
            ]);
        }
        elseif ($pub_type=="class_sections"){
            $request->validate([
                'class_sections'       =>  'required',
            ]);
        }
        else{

        }
//        dd('aa');
        $students           =  false;
        $teachers           =  false;
        $parents            =  false;
        $staffs             =  false;
        foreach ($request->publish as $sin_pub){
            if($sin_pub=="teachers"){
                $teachers    =  true;
                if ($pub_type!=="all") {
                    $request->validate([
                        'teachers' => 'required'
                    ]);
                }
            }
            elseif ($sin_pub=="students"){
                $students    =  true;
                if ($pub_type!=="all") {
                   /* $request->validate([
                        'students' => 'required'
                    ]);*/
                }
            }
            elseif ($sin_pub=="parents"){
                $parents     =  true;
                if ($pub_type!=="all") {
                    /*$request->validate([
                        'students' => 'required'
                    ]);*/
                }
            }
            elseif ($sin_pub=="staffs"){
                $staffs      =  true;
                if ($pub_type!=="all") {
                    $request->validate([
                        'staffs' => 'required'
                    ]);
                }
            }
            else{}

        }
        DB::beginTransaction();
        try {
            if (Auth::user()->user_type=="super_admin"){
                $user_from   =   "super_admin";
            }
            else{
                $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "email");
            }
            $image_unique_id = null;
            if($request->attachment <> null){
                $mypath = Storage::putFile('public/notices/converted', $request->attachment);
                $image_unique_id = explode('/', trim($mypath, '/'))[3];
            }
//            dd($mypath);
//            dd($image_unique_id);
            $createNotice   =   new Notice;
            $createNotice->title        =   $request->title;
            $createNotice->description  =   $request->description;
            $createNotice->start_date   =   Carbon::parse($request->start_date)->format('Y-m-d').' '.Carbon::parse($request->start_time)->format('g:i:00');
            $createNotice->end_date     =   Carbon::parse($request->end_date)->format('Y-m-d').' '.Carbon::parse($request->end_time)->format('g:i:00');
           /* $createNotice->start_time     =  Carbon::parse($request->start_time)->format('g:i A') ;
            $createNotice->end_time    =   Carbon::parse($request->start_time)->format('g:i A');*/
            foreach ($request->publish as $key=>$value){
                if ($value == 'parents') {
                    $createNotice->parents = 1;
                } else if ($value == 'students') {
                    $createNotice->students = 1;
                } else if ($value == 'teachers') {
                    $createNotice->teachers = 1;
                } else if ($value == 'staffs') {
                    $createNotice->staffs = 1;
                }
            }
            if($image_unique_id <> null) {
                $createNotice->attachment = $image_unique_id;
            }
            if ($request->exists('notification')){
                $createNotice->notification = 1;
            }
//            dd(auth()->id());
            $createNotice->save();
//            dd('yyy');
            if ($pub_type=="departments"){
                foreach ($request->departments  as $k=>$dept){
                    DB::table('notice_publish_types')->insert(
                        ['notice_id' => $createNotice->id, 'type' => "department", "type_id"=>$dept,'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]
                    );
                }
            }
            elseif ($pub_type=="courses"){
                foreach ($request->courses  as $k=>$crs){
                    DB::table('notice_publish_types')->insert(
                        ['notice_id' => $createNotice->id, 'type' => "course", "type_id"=>$crs,'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]
                    );
                }
            }
            elseif ($pub_type=="specializations"){
                foreach ($request->specializations  as $k=>$spec){
                    DB::table('notice_publish_types')->insert(
                        ['notice_id' => $createNotice->id, 'type' => "specialization", "type_id"=>$spec,'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]
                    );
                }
            }
            elseif ($pub_type=="class_sections"){
              //  $section = Section::where(['classid' => $request->class_sections])->first();
                if($request->Select_Student == "Class_Section_students"){
                    foreach ($request->class_sections  as $k=>$cls){
                        DB::table('notice_publish_types')->insert(
                            ['notice_id' => $createNotice->id, 'type' => "class", "type_id"=>$cls,'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]
                        );
                    }
                }
                elseif ($request->Select_Student == "All_students"){
                    foreach ($request->class_sections  as $k=>$cls){
                        DB::table('notice_publish_types')->insert(
                            ['notice_id' => $createNotice->id, 'type' => "class", "type_id"=>$cls,'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]
                        );
                    }
                }

            }
            elseif($pub_type=="all"){
                $all_students = DB::table('admitted_students as ads')
                    ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                    ->where([
                        ['ass.session_id', $this->currentSessionId],
                        ['ass.status', "active"],
                        ['ass.deleted_at', null],
                        ['ads.status', "active"],
                        ['ads.deleted_at', null]
                    ])
                    ->select('ads.id','ads.parent_id')
                    ->get();
                foreach ($all_students as $sin_stud) {
                    $type   =  $request->abiType;
                    foreach ($type as $abiType){
                        if($abiType == "email") {
                            if ($students) {
                                $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                if ($details['toEmail'] <> null) {
                                    $sent_to_login_id = Login::where([
                                        'user_id'   =>  $sin_stud->id,
                                        'user_type' =>  "student",
                                    ])->first(['id']);
                                    if ($sent_to_login_id) {
                                        $newEmail = new SentMail;
                                        $newEmail->email_from = $user_from;
                                        $newEmail->email_to = $details['toEmail'];
                                        $newEmail->subject = $createNotice->title;
                                        $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                        /*$newEmail->attachment = $details['file_name'];*/
                                        $newEmail->type = "Custom Email";
                                        $newEmail->email_from_id = Auth::id();
                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                        $newEmail->save();
                                    }
                                }
                                else{
                                    if (!$parents) {
                                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                        if ($details['toEmail'] <> null) {
                                            $sent_to_login_id = Login::where([
                                                'user_id'   =>  $sin_stud->parent_id,
                                                'user_type' =>  "parent",
                                            ])->first(['id']);
                                            if ($sent_to_login_id) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $createNotice->title;
                                                $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                /*$newEmail->attachment = $details['file_name'];*/
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                            }
                                        }
                                    }
                                }
                            }
                            if ($parents){
                                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                if ($details['toEmail'] <> null) {
                                    $sent_to_login_id = Login::where([
                                        'user_id'   =>  $sin_stud->parent_id,
                                        'user_type' =>  "parent",
                                    ])->first(['id']);
                                    if ($sent_to_login_id) {
                                        $newEmail = new SentMail;
                                        $newEmail->email_from = $user_from;
                                        $newEmail->email_to = $details['toEmail'];
                                        $newEmail->subject = $createNotice->title;
                                        $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                        /*$newEmail->attachment = $details['file_name'];*/
                                        $newEmail->type = "Custom Email";
                                        $newEmail->email_from_id = Auth::id();
                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                        $newEmail->save();
                                    }
                                }
                            }
                        }
                        else {
                            if ($students) {
                                $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                if ($details['toSMS'] <> null) {
                                    if (Auth::user()->user_type=="super_admin"){
                                        $user_from   =   "super_admin";
                                    }
                                    else{
                                        $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                    }
                                    $newSMS = new SentSMS;
                                    $newSMS->sms_from   =  $this->smsFrom ;;
                                    $newSMS->sms_to     =  $details['toSMS'];
                                    $newSMS->type       = $abiType;
                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                    $newSMS->sms_from_id = Auth::id();
                                    $sent_to_login_id   =   Login::where([
                                        'user_id'   =>  $sin_stud->id,
                                        'user_type' =>  "student",
                                    ])->first(['id']);
                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                    if (!SentSMS::where([
                                        'sms_to_id'=> $newSMS->sms_to_id,
                                        'message'  => $newSMS->message
                                    ])->exists()) {
                                        $newSMS->save();
                                        if ($abiType == "sms") {
                                            /*if ($sms_status==1) {
                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                            }*/
                                        } else if ($abiType == "push") {
                                            $login = Login::where([
                                                'user_type' => "parent",
                                                "user_id" => $sin_stud->parent_id
                                            ])->first(['id']);
                                            $fcm_devices = FCMDevice::where([
                                                'login_id' => $login->id,
                                                'status' => 1
                                            ])->get(['registration_id']);
                                            if ($fcm_devices->count() > 0) {
                                                $details_new = [
                                                    'to' => [],
                                                    'title' => "Notification",
                                                    'body' => $newSMS->message
                                                ];
                                                $device_to = [];
                                                foreach ($fcm_devices as $device) {
                                                    $device_to[] = $device->registration_id;
                                                }
                                                $details_new['to'] = $device_to;
                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                            }
                                        } else {
                                        }
                                    }
                                }

                                else{
                                    if (!$parents) {
                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                        if ($details['toSMS'] <> null) {
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from = $this->smsFrom;
                                            $newSMS->sms_to = $details['toSMS'];
                                            $newSMS->type = $abiType;
                                            $newSMS->message = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->parent_id,
                                                'user_type' => "parent",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($abiType == "sms") {
                                                    /*if ($sms_status==1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }*/
                                                } else if ($abiType == "push") {
                                                    $login = Login::where([
                                                        'user_type' => "parent",
                                                        "user_id" => $sin_stud->parent_id
                                                    ])->first(['id']);
                                                    $fcm_devices = FCMDevice::where([
                                                        'login_id' => $login->id,
                                                        'status' => 1
                                                    ])->get(['registration_id']);
                                                    if ($fcm_devices->count() > 0) {
                                                        $details_new = [
                                                            'to' => [],
                                                            'title' => "Notification",
                                                            'body' => $newSMS->message
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            if ($parents){
                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                if ($details['toSMS'] <> null) {
                                    $newSMS = new SentSMS;
                                    $newSMS->sms_from   =  $this->smsFrom ;
                                    $newSMS->sms_to     =  $details['toSMS'];
                                    $newSMS->type       =  $abiType;
                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                    $newSMS->sms_from_id = Auth::id();
                                    $sent_to_login_id   =   Login::where([
                                        'user_id'   =>  $sin_stud->parent_id,
                                        'user_type' =>  "parent",
                                    ])->first(['id']);
                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                    if (!SentSMS::where([
                                        'sms_to_id'=> $newSMS->sms_to_id,
                                        'message'  => $newSMS->message
                                    ])->exists()) {
                                        $newSMS->save();
                                        if ($abiType == "sms") {
                                            /*if ($sms_status==1) {
                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                            }*/
                                        } else if ($abiType == "push") {
                                            $login = Login::where([
                                                'user_type' => "parent",
                                                "user_id" => $sin_stud->parent_id
                                            ])->first(['id']);
                                            $fcm_devices = FCMDevice::where([
                                                'login_id' => $login->id,
                                                'status' => 1
                                            ])->get(['registration_id']);
                                            if ($fcm_devices->count() > 0) {
                                                $details_new = [
                                                    'to' => [],
                                                    'title' => "Notification",
                                                    'body' => $newSMS->message
                                                ];
                                                $device_to = [];
                                                foreach ($fcm_devices as $device) {
                                                    $device_to[] = $device->registration_id;
                                                }
                                                $details_new['to'] = $device_to;
                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                            }
                                        } else {
                                        }
                                    }
                                }
                            }
                        }
                    }

                }
            }
            else{

            }
            if ($pub_type!=="all" && $pub_type !== "direct") {
                if ($students || $parents) {
                    if ($request->Select_Student == "Class_Section_students"){
                        $section_studs = DB::table('admitted_students as ads')
                            ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                            ->where([
                                ['ass.session_id', $this->currentSessionId],
                                ['ass.status', "active"],
                                ['ass.deleted_at', null],
                                ['ads.status', "active"],
                                ['ads.deleted_at', null],
                                //['ass.section_id', $sec_id]
                            ])
                            ->whereIn('ads.id', $request->students)
                            ->select('ads.id', 'ads.parent_id')
                            ->get();
                        //    dd($section_studs);
                        foreach ($section_studs as $sin_stud) {
//                            if ($students) {
//                                $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
//                                if ($details['toSMS'] <> null) {
//                                    if (Auth::user()->user_type=="super_admin"){
//                                        $user_from   =   "super_admin";
//                                    }
//                                    else{
//                                        $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
//                                    }
//                                    $type   =   "push";
//                                    $newSMS = new SentSMS;
//                                    $newSMS->sms_from   =  $this->smsFrom ;;
//                                    $newSMS->sms_to     =  $details['toSMS'];
//                                    $newSMS->type       =  "push";
//                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                    $newSMS->sms_from_id = Auth::id();
//                                    $sent_to_login_id   =   Login::where([
//                                        'user_id'   =>  $sin_stud->id,
//                                        'user_type' =>  "student",
//                                    ])->first(['id']);
//                                    $newSMS->sms_to_id = $sent_to_login_id->id;
//                                    if (!SentSMS::where([
//                                        'sms_to_id'=> $newSMS->sms_to_id,
//                                        'message'  => $newSMS->message
//                                    ])->exists()) {
//                                        $newSMS->save();
//                                        if ($type == "Custom SMS") {
//                                            /*if ($sms_status==1) {
//                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                            }*/
//                                        } else if ($type == "push") {
//                                            $login = Login::where([
//                                                'user_type' => "parent",
//                                                "user_id" => $sin_stud->parent_id
//                                            ])->first(['id']);
//                                            $fcm_devices = FCMDevice::where([
//                                                'login_id' => $login->id,
//                                                'status' => 1
//                                            ])->get(['registration_id']);
//                                            if ($fcm_devices->count() > 0) {
//                                                $details_new = [
//                                                    'to' => [],
//                                                    'title' => "Notification",
//                                                    'body' => $newSMS->message
//                                                ];
//                                                $device_to = [];
//                                                foreach ($fcm_devices as $device) {
//                                                    $device_to[] = $device->registration_id;
//                                                }
//                                                $details_new['to'] = $device_to;
//                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                            }
//                                        } else {
//                                        }
//                                    }
//                                }
//                                else{
//                                    if (!$parents) {
//                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                        if ($details['toSMS'] <> null) {
//                                            $type = "push";
//                                            $newSMS = new SentSMS;
//                                            $newSMS->sms_from = $this->smsFrom;
//                                            $newSMS->sms_to = $details['toSMS'];
//                                            $newSMS->type = $type;
//                                            $newSMS->message = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                            $newSMS->sms_from_id = Auth::id();
//                                            $sent_to_login_id = Login::where([
//                                                'user_id' => $sin_stud->parent_id,
//                                                'user_type' => "parent",
//                                            ])->first(['id']);
//                                            $newSMS->sms_to_id = $sent_to_login_id->id;
//                                            if (!SentSMS::where([
//                                                'sms_to_id'=> $newSMS->sms_to_id,
//                                                'message'  => $newSMS->message
//                                            ])->exists()) {
//                                                $newSMS->save();
//                                                if ($type == "Custom SMS") {
//                                                    /*if ($sms_status==1) {
//                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                                    }*/
//                                                } else if ($type == "push") {
//                                                    $login = Login::where([
//                                                        'user_type' => "parent",
//                                                        "user_id" => $sin_stud->parent_id
//                                                    ])->first(['id']);
//                                                    $fcm_devices = FCMDevice::where([
//                                                        'login_id' => $login->id,
//                                                        'status' => 1
//                                                    ])->get(['registration_id']);
//                                                    if ($fcm_devices->count() > 0) {
//                                                        $details_new = [
//                                                            'to' => [],
//                                                            'title' => "Notification",
//                                                            'body' => $newSMS->message
//                                                        ];
//                                                        $device_to = [];
//                                                        foreach ($fcm_devices as $device) {
//                                                            $device_to[] = $device->registration_id;
//                                                        }
//                                                        $details_new['to'] = $device_to;
//                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                                    }
//                                                } else {
//                                                }
//                                            }
//                                        }
//                                    }
//                                }
//                            }
//                            if ($parents){
//                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                if ($details['toSMS'] <> null) {
//                                    $type   =   "push";
//                                    $newSMS = new SentSMS;
//                                    $newSMS->sms_from   =  $this->smsFrom ;
//                                    $newSMS->sms_to     =  $details['toSMS'];
//                                    $newSMS->type       =  $type;
//                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                    $newSMS->sms_from_id = Auth::id();
//                                    $sent_to_login_id   =   Login::where([
//                                        'user_id'   =>  $sin_stud->parent_id,
//                                        'user_type' =>  "parent",
//                                    ])->first(['id']);
//                                    $newSMS->sms_to_id = $sent_to_login_id->id;
//                                    if (!SentSMS::where([
//                                        'sms_to_id'=> $newSMS->sms_to_id,
//                                        'message'  => $newSMS->message
//                                    ])->exists()) {
//                                        $newSMS->save();
//                                        if ($type == "Custom SMS") {
//                                            /*if ($sms_status==1) {
//                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                            }*/
//                                        } else if ($type == "push") {
//                                            $login = Login::where([
//                                                'user_type' => "parent",
//                                                "user_id" => $sin_stud->parent_id
//                                            ])->first(['id']);
//                                            $fcm_devices = FCMDevice::where([
//                                                'login_id' => $login->id,
//                                                'status' => 1
//                                            ])->get(['registration_id']);
//                                            if ($fcm_devices->count() > 0) {
//                                                $details_new = [
//                                                    'to' => [],
//                                                    'title' => "Notification",
//                                                    'body' => $newSMS->message
//                                                ];
//                                                $device_to = [];
//                                                foreach ($fcm_devices as $device) {
//                                                    $device_to[] = $device->registration_id;
//                                                }
//                                                $details_new['to'] = $device_to;
//                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                            }
//                                        } else {
//                                        }
//                                    }
//                                }
//                            }
                            $type   =  $request->abiType;
                            foreach ($type as $abiType){
                                if($abiType == "email") {
                                    if ($students) {
                                        $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                        if ($details['toEmail'] <> null) {
                                            $sent_to_login_id = Login::where([
                                                'user_id'   =>  $sin_stud->id,
                                                'user_type' =>  "student",
                                            ])->first(['id']);
                                            if ($sent_to_login_id) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $createNotice->title;
                                                $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                /*$newEmail->attachment = $details['file_name'];*/
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                            }
                                        }
                                        else{
                                            if (!$parents) {
                                                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                if ($details['toEmail'] <> null) {
                                                    $sent_to_login_id = Login::where([
                                                        'user_id'   =>  $sin_stud->parent_id,
                                                        'user_type' =>  "parent",
                                                    ])->first(['id']);
                                                    if ($sent_to_login_id) {
                                                        $newEmail = new SentMail;
                                                        $newEmail->email_from = $user_from;
                                                        $newEmail->email_to = $details['toEmail'];
                                                        $newEmail->subject = $createNotice->title;
                                                        $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                        /*$newEmail->attachment = $details['file_name'];*/
                                                        $newEmail->type = "Custom Email";
                                                        $newEmail->email_from_id = Auth::id();
                                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                                        $newEmail->save();
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    if ($parents){
                                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                        if ($details['toEmail'] <> null) {
                                            $sent_to_login_id = Login::where([
                                                'user_id'   =>  $sin_stud->parent_id,
                                                'user_type' =>  "parent",
                                            ])->first(['id']);
                                            if ($sent_to_login_id) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $createNotice->title;
                                                $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                /*$newEmail->attachment = $details['file_name'];*/
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                            }
                                        }
                                    }
                                }
                                else {
                                    if ($students) {
                                        $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                        if ($details['toSMS'] <> null) {
                                            if (Auth::user()->user_type=="super_admin"){
                                                $user_from   =   "super_admin";
                                            }
                                            else{
                                                $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                            }
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from   =  $this->smsFrom ;;
                                            $newSMS->sms_to     =  $details['toSMS'];
                                            $newSMS->type       = $abiType;
                                            $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id   =   Login::where([
                                                'user_id'   =>  $sin_stud->id,
                                                'user_type' =>  "student",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($abiType == "sms") {
                                                    /*if ($sms_status==1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }*/
                                                } else if ($abiType == "push") {
                                                    $login = Login::where([
                                                        'user_type' => "parent",
                                                        "user_id" => $sin_stud->parent_id
                                                    ])->first(['id']);
                                                    $fcm_devices = FCMDevice::where([
                                                        'login_id' => $login->id,
                                                        'status' => 1
                                                    ])->get(['registration_id']);
                                                    if ($fcm_devices->count() > 0) {
                                                        $details_new = [
                                                            'to' => [],
                                                            'title' => "Notification",
                                                            'body' => $newSMS->message
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                }
                                            }
                                        }

                                        else{
                                            if (!$parents) {
                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                if ($details['toSMS'] <> null) {
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from = $this->smsFrom;
                                                    $newSMS->sms_to = $details['toSMS'];
                                                    $newSMS->type = $abiType;
                                                    $newSMS->message = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id = Login::where([
                                                        'user_id' => $sin_stud->parent_id,
                                                        'user_type' => "parent",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "sms") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Notification",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    if ($parents){
                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                        if ($details['toSMS'] <> null) {
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from   =  $this->smsFrom ;
                                            $newSMS->sms_to     =  $details['toSMS'];
                                            $newSMS->type       =  $abiType;
                                            $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id   =   Login::where([
                                                'user_id'   =>  $sin_stud->parent_id,
                                                'user_type' =>  "parent",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($abiType == "sms") {
                                                    /*if ($sms_status==1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }*/
                                                } else if ($abiType == "push") {
                                                    $login = Login::where([
                                                        'user_type' => "parent",
                                                        "user_id" => $sin_stud->parent_id
                                                    ])->first(['id']);
                                                    $fcm_devices = FCMDevice::where([
                                                        'login_id' => $login->id,
                                                        'status' => 1
                                                    ])->get(['registration_id']);
                                                    if ($fcm_devices->count() > 0) {
                                                        $details_new = [
                                                            'to' => [],
                                                            'title' => "Notification",
                                                            'body' => $newSMS->message
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    elseif($request->Select_Student == "All_students"){
                        $sections = \App\models\Section::where(['classid' => $request->class_sections])->get();
                        foreach ($sections as $sec_key=>$sec){
                            $section_studs = DB::table('admitted_students as ads')
                                ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                                ->where([
                                    ['ass.session_id', $this->currentSessionId],
                                    ['ass.status', "active"],
                                    ['ass.deleted_at', null],
                                    ['ads.status', "active"],
                                    ['ads.deleted_at', null],
                                    ['ass.section_id', $sec->id]
                                ])
                                ->select('ads.id', 'ads.parent_id')
                                ->get();
                            $sections[$sec_key]->studs = $section_studs;
                        }
                        //dd($section_studs);
                        foreach ($sections as $section) {
                            foreach ($section->studs as $sin_stud) {
                                $check_active   =   MyHelper::retrieveUserStatus("student",$sin_stud->id);
                                if($check_active->status=="active") {
//                                    if ($students) {
//                                        $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
//                                        // dd($details);
//                                        if ($details['toSMS'] <> null) {
//                                            $type   =   "push";
//                                            $newSMS = new SentSMS;
//                                            $newSMS->sms_from   = $this->smsFrom ;;
//                                            $newSMS->sms_to     = $details['toSMS'];
//                                            $newSMS->type       = $type;
////                                $newSMS->message    = $details['body'];
//                                            $newSMS->message    = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                            $newSMS->sms_from_id = Auth::id();
//                                            $sent_to_login_id   =   Login::where([
//                                                'user_id'   =>  $sin_stud->id,
//                                                'user_type' =>  "student",
//                                            ])->first(['id']);
//                                            $newSMS->sms_to_id = $sent_to_login_id->id;
//                                            if (!SentSMS::where([
//                                                'sms_to_id'=> $newSMS->sms_to_id,
//                                                'message'  => $newSMS->message
//                                            ])->exists()) {
//                                                $newSMS->save();
//                                                if ($type == "Custom SMS") {
//                                                    /* if ($sms_status==1) {
//                                                         otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                                     }*/
//                                                } else if ($type == "push") {
//                                                    $login = Login::where([
//                                                        'user_type' => "parent",
//                                                        "user_id" => $sin_stud->parent_id
//                                                    ])->first(['id']);
//                                                    $fcm_devices = FCMDevice::where([
//                                                        'login_id' => $login->id,
//                                                        'status' => 1
//                                                    ])->get(['registration_id']);
//                                                    if ($fcm_devices->count() > 0) {
//                                                        $details_new = [
//                                                            'to' => [],
//                                                            'title' => "Notification",
//                                                            'body' => $newSMS->message
//                                                        ];
//                                                        $device_to = [];
//                                                        foreach ($fcm_devices as $device) {
//                                                            $device_to[] = $device->registration_id;
//                                                        }
//                                                        $details_new['to'] = $device_to;
//                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                                    }
//                                                } else {
//                                                }
//                                            }
//                                        }
//                                        else{
//                                            if (!$parents){
//                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
////                                    dd(MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone"),$sin_stud->parent_id,$details['toSMS']);
//                                                $type   =   "push";
//                                                if ($details['toSMS'] <> null) {
//                                                    $newSMS = new SentSMS;
//                                                    $newSMS->sms_from   = $this->smsFrom;
//                                                    $newSMS->sms_to     = $details['toSMS'];
//                                                    $newSMS->type       = $type;
////                                        $newSMS->message    = $details['body'];
//                                                    $newSMS->message    = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                                    $newSMS->sms_from_id = Auth::id();
//                                                    $sent_to_login_id   =   Login::where([
//                                                        'user_id'   =>  $sin_stud->parent_id,
//                                                        'user_type' =>  "parent",
//                                                    ])->first(['id']);
//                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
//                                                    if (!SentSMS::where([
//                                                        'sms_to_id'=> $newSMS->sms_to_id,
//                                                        'message'  => $newSMS->message
//                                                    ])->exists()) {
//                                                        $newSMS->save();
//                                                        if ($type == "Custom SMS") {
//                                                            /*if ($sms_status==1) {
//                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                                            }*/
//                                                        } else if ($type == "push") {
//                                                            $login = Login::where([
//                                                                'user_type' => "parent",
//                                                                "user_id" => $sin_stud->parent_id
//                                                            ])->first(['id']);
//                                                            $fcm_devices = FCMDevice::where([
//                                                                'login_id' => $login->id,
//                                                                'status' => 1
//                                                            ])->get(['registration_id']);
//                                                            if ($fcm_devices->count() > 0) {
//                                                                $details_new = [
//                                                                    'to' => [],
//                                                                    'title' => "Notification",
//                                                                    'body' => $newSMS->message
//                                                                ];
//                                                                $device_to = [];
//                                                                foreach ($fcm_devices as $device) {
//                                                                    $device_to[] = $device->registration_id;
//                                                                }
//                                                                $details_new['to'] = $device_to;
//                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                                            }
//                                                        } else {
//                                                            dd($type);
//                                                        }
//                                                    }
//                                                }
//                                            }
//                                        }
//                                    }
//                                    if ($parents) {
//                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                        if ($details['toSMS'] <> null) {
//                                            $type   =   "push";
//                                            $newSMS = new SentSMS;
//                                            $newSMS->sms_from   = $this->smsFrom ;
//                                            $newSMS->sms_to     = $details['toSMS'];
//                                            $newSMS->type       = $type;
////                                $newSMS->message    = $details['body'];
//                                            $newSMS->message    = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                            $newSMS->sms_from_id = Auth::id();
//                                            $sent_to_login_id   =   Login::where([
//                                                'user_id'   =>  $sin_stud->parent_id,
//                                                'user_type' =>  "parent",
//                                            ])->first(['id']);
//                                            $newSMS->sms_to_id = $sent_to_login_id->id;
//                                            if (!SentSMS::where([
//                                                'sms_to_id'=> $newSMS->sms_to_id,
//                                                'message'  => $newSMS->message
//                                            ])->exists()) {
//                                                $newSMS->save();
//                                                if ($type == "Custom SMS") {
//                                                    /*if ($sms_status==1) {
//                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                                    }*/
//                                                } else if ($type == "push") {
//                                                    $login = Login::where([
//                                                        'user_type' => "parent",
//                                                        "user_id" => $sin_stud->parent_id
//                                                    ])->first(['id']);
//                                                    $fcm_devices = FCMDevice::where([
//                                                        'login_id' => $login->id,
//                                                        'status' => 1
//                                                    ])->get(['registration_id']);
//                                                    if ($fcm_devices->count() > 0) {
//                                                        $details_new = [
//                                                            'to' => [],
//                                                            'title' => "Notification",
//                                                            'body' => $newSMS->message
//                                                        ];
//                                                        $device_to = [];
//                                                        foreach ($fcm_devices as $device) {
//                                                            $device_to[] = $device->registration_id;
//                                                        }
//                                                        $details_new['to'] = $device_to;
//                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                                    }
//                                                } else {
//                                                }
//                                            }
//                                        }
//                                    }
                                    $type   =  $request->abiType;
                                    foreach ($type as $abiType){
                                        if($abiType == "email") {
                                            if ($students) {
                                                $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                                if ($details['toEmail'] <> null) {
                                                    $sent_to_login_id = Login::where([
                                                        'user_id'   =>  $sin_stud->id,
                                                        'user_type' =>  "student",
                                                    ])->first(['id']);
                                                    if ($sent_to_login_id) {
                                                        $newEmail = new SentMail;
                                                        $newEmail->email_from = $user_from;
                                                        $newEmail->email_to = $details['toEmail'];
                                                        $newEmail->subject = $createNotice->title;
                                                        $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                        /*$newEmail->attachment = $details['file_name'];*/
                                                        $newEmail->type = "Custom Email";
                                                        $newEmail->email_from_id = Auth::id();
                                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                                        $newEmail->save();
                                                    }
                                                }
                                                else{
                                                    if (!$parents) {
                                                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                        if ($details['toEmail'] <> null) {
                                                            $sent_to_login_id = Login::where([
                                                                'user_id'   =>  $sin_stud->parent_id,
                                                                'user_type' =>  "parent",
                                                            ])->first(['id']);
                                                            if ($sent_to_login_id) {
                                                                $newEmail = new SentMail;
                                                                $newEmail->email_from = $user_from;
                                                                $newEmail->email_to = $details['toEmail'];
                                                                $newEmail->subject = $createNotice->title;
                                                                $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                                /*$newEmail->attachment = $details['file_name'];*/
                                                                $newEmail->type = "Custom Email";
                                                                $newEmail->email_from_id = Auth::id();
                                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                                $newEmail->save();
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            if ($parents){
                                                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                if ($details['toEmail'] <> null) {
                                                    $sent_to_login_id = Login::where([
                                                        'user_id'   =>  $sin_stud->parent_id,
                                                        'user_type' =>  "parent",
                                                    ])->first(['id']);
                                                    if ($sent_to_login_id) {
                                                        $newEmail = new SentMail;
                                                        $newEmail->email_from = $user_from;
                                                        $newEmail->email_to = $details['toEmail'];
                                                        $newEmail->subject = $createNotice->title;
                                                        $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                        /*$newEmail->attachment = $details['file_name'];*/
                                                        $newEmail->type = "Custom Email";
                                                        $newEmail->email_from_id = Auth::id();
                                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                                        $newEmail->save();
                                                    }
                                                }
                                            }
                                        }
                                        else {
                                            if ($students) {
                                                $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                                if ($details['toSMS'] <> null) {
                                                    if (Auth::user()->user_type=="super_admin"){
                                                        $user_from   =   "super_admin";
                                                    }
                                                    else{
                                                        $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                                    }
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from   =  $this->smsFrom ;;
                                                    $newSMS->sms_to     =  $details['toSMS'];
                                                    $newSMS->type       = $abiType;
                                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id   =   Login::where([
                                                        'user_id'   =>  $sin_stud->id,
                                                        'user_type' =>  "student",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "sms") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Notification",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }
                                                }

                                                else{
                                                    if (!$parents) {
                                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                        if ($details['toSMS'] <> null) {
                                                            $newSMS = new SentSMS;
                                                            $newSMS->sms_from = $this->smsFrom;
                                                            $newSMS->sms_to = $details['toSMS'];
                                                            $newSMS->type = $abiType;
                                                            $newSMS->message = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                                            $newSMS->sms_from_id = Auth::id();
                                                            $sent_to_login_id = Login::where([
                                                                'user_id' => $sin_stud->parent_id,
                                                                'user_type' => "parent",
                                                            ])->first(['id']);
                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                            if (!SentSMS::where([
                                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                                'message'  => $newSMS->message
                                                            ])->exists()) {
                                                                $newSMS->save();
                                                                if ($abiType == "sms") {
                                                                    /*if ($sms_status==1) {
                                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                    }*/
                                                                } else if ($abiType == "push") {
                                                                    $login = Login::where([
                                                                        'user_type' => "parent",
                                                                        "user_id" => $sin_stud->parent_id
                                                                    ])->first(['id']);
                                                                    $fcm_devices = FCMDevice::where([
                                                                        'login_id' => $login->id,
                                                                        'status' => 1
                                                                    ])->get(['registration_id']);
                                                                    if ($fcm_devices->count() > 0) {
                                                                        $details_new = [
                                                                            'to' => [],
                                                                            'title' => "Notification",
                                                                            'body' => $newSMS->message
                                                                        ];
                                                                        $device_to = [];
                                                                        foreach ($fcm_devices as $device) {
                                                                            $device_to[] = $device->registration_id;
                                                                        }
                                                                        $details_new['to'] = $device_to;
                                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                                    }
                                                                } else {
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            if ($parents){
                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                if ($details['toSMS'] <> null) {
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from   =  $this->smsFrom ;
                                                    $newSMS->sms_to     =  $details['toSMS'];
                                                    $newSMS->type       =  $abiType;
                                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id   =   Login::where([
                                                        'user_id'   =>  $sin_stud->parent_id,
                                                        'user_type' =>  "parent",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "sms") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Notification",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }

                            }
                        }
                    }
                }
                if ($parents) {
                    if ($request->Select_Student == "Class_Section_students"){
                        $section_studs = DB::table('admitted_students as ads')
                            ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                            ->where([
                                ['ass.session_id', $this->currentSessionId],
                                ['ass.status', "active"],
                                ['ass.deleted_at', null],
                                ['ads.status', "active"],
                                ['ads.deleted_at', null],
                                //['ass.section_id', $sec_id]
                            ])
                            ->whereIn('ads.id', $request->students)
                            ->select('ads.id', 'ads.parent_id')
                            ->get();
                        //    dd($section_studs);
                        foreach ($section_studs as $sin_stud) {
//                            if ($students) {
//                                $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
//                                if ($details['toSMS'] <> null) {
//                                    if (Auth::user()->user_type=="super_admin"){
//                                        $user_from   =   "super_admin";
//                                    }
//                                    else{
//                                        $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
//                                    }
//                                    $type   =   "push";
//                                    $newSMS = new SentSMS;
//                                    $newSMS->sms_from   =  $this->smsFrom ;;
//                                    $newSMS->sms_to     =  $details['toSMS'];
//                                    $newSMS->type       =  "push";
//                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                    $newSMS->sms_from_id = Auth::id();
//                                    $sent_to_login_id   =   Login::where([
//                                        'user_id'   =>  $sin_stud->id,
//                                        'user_type' =>  "student",
//                                    ])->first(['id']);
//                                    $newSMS->sms_to_id = $sent_to_login_id->id;
//                                    if (!SentSMS::where([
//                                        'sms_to_id'=> $newSMS->sms_to_id,
//                                        'message'  => $newSMS->message
//                                    ])->exists()) {
//                                        $newSMS->save();
//                                        if ($type == "Custom SMS") {
//                                            /*if ($sms_status==1) {
//                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                            }*/
//                                        } else if ($type == "push") {
//                                            $login = Login::where([
//                                                'user_type' => "parent",
//                                                "user_id" => $sin_stud->parent_id
//                                            ])->first(['id']);
//                                            $fcm_devices = FCMDevice::where([
//                                                'login_id' => $login->id,
//                                                'status' => 1
//                                            ])->get(['registration_id']);
//                                            if ($fcm_devices->count() > 0) {
//                                                $details_new = [
//                                                    'to' => [],
//                                                    'title' => "Notification",
//                                                    'body' => $newSMS->message
//                                                ];
//                                                $device_to = [];
//                                                foreach ($fcm_devices as $device) {
//                                                    $device_to[] = $device->registration_id;
//                                                }
//                                                $details_new['to'] = $device_to;
//                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                            }
//                                        } else {
//                                        }
//                                    }
//                                }
//                                else{
//                                    if (!$parents) {
//                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                        if ($details['toSMS'] <> null) {
//                                            $type = "push";
//                                            $newSMS = new SentSMS;
//                                            $newSMS->sms_from = $this->smsFrom;
//                                            $newSMS->sms_to = $details['toSMS'];
//                                            $newSMS->type = $type;
//                                            $newSMS->message = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                            $newSMS->sms_from_id = Auth::id();
//                                            $sent_to_login_id = Login::where([
//                                                'user_id' => $sin_stud->parent_id,
//                                                'user_type' => "parent",
//                                            ])->first(['id']);
//                                            $newSMS->sms_to_id = $sent_to_login_id->id;
//                                            if (!SentSMS::where([
//                                                'sms_to_id'=> $newSMS->sms_to_id,
//                                                'message'  => $newSMS->message
//                                            ])->exists()) {
//                                                $newSMS->save();
//                                                if ($type == "Custom SMS") {
//                                                    /*if ($sms_status==1) {
//                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                                    }*/
//                                                } else if ($type == "push") {
//                                                    $login = Login::where([
//                                                        'user_type' => "parent",
//                                                        "user_id" => $sin_stud->parent_id
//                                                    ])->first(['id']);
//                                                    $fcm_devices = FCMDevice::where([
//                                                        'login_id' => $login->id,
//                                                        'status' => 1
//                                                    ])->get(['registration_id']);
//                                                    if ($fcm_devices->count() > 0) {
//                                                        $details_new = [
//                                                            'to' => [],
//                                                            'title' => "Notification",
//                                                            'body' => $newSMS->message
//                                                        ];
//                                                        $device_to = [];
//                                                        foreach ($fcm_devices as $device) {
//                                                            $device_to[] = $device->registration_id;
//                                                        }
//                                                        $details_new['to'] = $device_to;
//                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                                    }
//                                                } else {
//                                                }
//                                            }
//                                        }
//                                    }
//                                }
//                            }
//                            if ($parents){
//                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                if ($details['toSMS'] <> null) {
//                                    $type   =   "push";
//                                    $newSMS = new SentSMS;
//                                    $newSMS->sms_from   =  $this->smsFrom ;
//                                    $newSMS->sms_to     =  $details['toSMS'];
//                                    $newSMS->type       =  $type;
//                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                    $newSMS->sms_from_id = Auth::id();
//                                    $sent_to_login_id   =   Login::where([
//                                        'user_id'   =>  $sin_stud->parent_id,
//                                        'user_type' =>  "parent",
//                                    ])->first(['id']);
//                                    $newSMS->sms_to_id = $sent_to_login_id->id;
//                                    if (!SentSMS::where([
//                                        'sms_to_id'=> $newSMS->sms_to_id,
//                                        'message'  => $newSMS->message
//                                    ])->exists()) {
//                                        $newSMS->save();
//                                        if ($type == "Custom SMS") {
//                                            /*if ($sms_status==1) {
//                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                            }*/
//                                        } else if ($type == "push") {
//                                            $login = Login::where([
//                                                'user_type' => "parent",
//                                                "user_id" => $sin_stud->parent_id
//                                            ])->first(['id']);
//                                            $fcm_devices = FCMDevice::where([
//                                                'login_id' => $login->id,
//                                                'status' => 1
//                                            ])->get(['registration_id']);
//                                            if ($fcm_devices->count() > 0) {
//                                                $details_new = [
//                                                    'to' => [],
//                                                    'title' => "Notification",
//                                                    'body' => $newSMS->message
//                                                ];
//                                                $device_to = [];
//                                                foreach ($fcm_devices as $device) {
//                                                    $device_to[] = $device->registration_id;
//                                                }
//                                                $details_new['to'] = $device_to;
//                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                            }
//                                        } else {
//                                        }
//                                    }
//                                }
//                            }
                            $type   =  $request->abiType;
                            foreach ($type as $abiType){
                                if($abiType == "email") {
                                    if ($students) {
                                        $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                        if ($details['toEmail'] <> null) {
                                            $sent_to_login_id = Login::where([
                                                'user_id'   =>  $sin_stud->id,
                                                'user_type' =>  "student",
                                            ])->first(['id']);
                                            if ($sent_to_login_id) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $createNotice->title;
                                                $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                /*$newEmail->attachment = $details['file_name'];*/
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                            }
                                        }
                                        else{
                                            if (!$parents) {
                                                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                if ($details['toEmail'] <> null) {
                                                    $sent_to_login_id = Login::where([
                                                        'user_id'   =>  $sin_stud->parent_id,
                                                        'user_type' =>  "parent",
                                                    ])->first(['id']);
                                                    if ($sent_to_login_id) {
                                                        $newEmail = new SentMail;
                                                        $newEmail->email_from = $user_from;
                                                        $newEmail->email_to = $details['toEmail'];
                                                        $newEmail->subject = $createNotice->title;
                                                        $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                        /*$newEmail->attachment = $details['file_name'];*/
                                                        $newEmail->type = "Custom Email";
                                                        $newEmail->email_from_id = Auth::id();
                                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                                        $newEmail->save();
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    if ($parents){
                                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                        if ($details['toEmail'] <> null) {
                                            $sent_to_login_id = Login::where([
                                                'user_id'   =>  $sin_stud->parent_id,
                                                'user_type' =>  "parent",
                                            ])->first(['id']);
                                            if ($sent_to_login_id) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $createNotice->title;
                                                $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                /*$newEmail->attachment = $details['file_name'];*/
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                            }
                                        }
                                    }
                                }
                                else {
                                    if ($students) {
                                        $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                        if ($details['toSMS'] <> null) {
                                            if (Auth::user()->user_type=="super_admin"){
                                                $user_from   =   "super_admin";
                                            }
                                            else{
                                                $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                            }
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from   =  $this->smsFrom ;;
                                            $newSMS->sms_to     =  $details['toSMS'];
                                            $newSMS->type       = $abiType;
                                            $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id   =   Login::where([
                                                'user_id'   =>  $sin_stud->id,
                                                'user_type' =>  "student",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($abiType == "sms") {
                                                    /*if ($sms_status==1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }*/
                                                } else if ($abiType == "push") {
                                                    $login = Login::where([
                                                        'user_type' => "parent",
                                                        "user_id" => $sin_stud->parent_id
                                                    ])->first(['id']);
                                                    $fcm_devices = FCMDevice::where([
                                                        'login_id' => $login->id,
                                                        'status' => 1
                                                    ])->get(['registration_id']);
                                                    if ($fcm_devices->count() > 0) {
                                                        $details_new = [
                                                            'to' => [],
                                                            'title' => "Notification",
                                                            'body' => $newSMS->message
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                }
                                            }
                                        }

                                        else{
                                            if (!$parents) {
                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                if ($details['toSMS'] <> null) {
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from = $this->smsFrom;
                                                    $newSMS->sms_to = $details['toSMS'];
                                                    $newSMS->type = $abiType;
                                                    $newSMS->message = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id = Login::where([
                                                        'user_id' => $sin_stud->parent_id,
                                                        'user_type' => "parent",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "sms") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Notification",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    if ($parents){
                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                        if ($details['toSMS'] <> null) {
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from   =  $this->smsFrom ;
                                            $newSMS->sms_to     =  $details['toSMS'];
                                            $newSMS->type       =  $abiType;
                                            $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id   =   Login::where([
                                                'user_id'   =>  $sin_stud->parent_id,
                                                'user_type' =>  "parent",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($abiType == "sms") {
                                                    /*if ($sms_status==1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }*/
                                                } else if ($abiType == "push") {
                                                    $login = Login::where([
                                                        'user_type' => "parent",
                                                        "user_id" => $sin_stud->parent_id
                                                    ])->first(['id']);
                                                    $fcm_devices = FCMDevice::where([
                                                        'login_id' => $login->id,
                                                        'status' => 1
                                                    ])->get(['registration_id']);
                                                    if ($fcm_devices->count() > 0) {
                                                        $details_new = [
                                                            'to' => [],
                                                            'title' => "Notification",
                                                            'body' => $newSMS->message
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    elseif($request->Select_Student == "All_students"){
                        $sections = \App\models\Section::where(['classid' => $request->class_sections])->get();
                        foreach ($sections as $sec_key=>$sec){
                            $section_studs = DB::table('admitted_students as ads')
                                ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                                ->where([
                                    ['ass.session_id', $this->currentSessionId],
                                    ['ass.status', "active"],
                                    ['ass.deleted_at', null],
                                    ['ads.status', "active"],
                                    ['ads.deleted_at', null],
                                    ['ass.section_id', $sec->id]
                                ])
                                ->select('ads.id', 'ads.parent_id')
                                ->get();
                            $sections[$sec_key]->studs = $section_studs;
                        }
                        //dd($section_studs);
                        foreach ($sections as $section) {
                            foreach ($section->studs as $sin_stud) {
                                $check_active   =   MyHelper::retrieveUserStatus("student",$sin_stud->id);
                                if($check_active->status=="active") {
//                                    if ($students) {
//                                        $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
//                                        // dd($details);
//                                        if ($details['toSMS'] <> null) {
//                                            $type   =   "push";
//                                            $newSMS = new SentSMS;
//                                            $newSMS->sms_from   = $this->smsFrom ;;
//                                            $newSMS->sms_to     = $details['toSMS'];
//                                            $newSMS->type       = $type;
////                                $newSMS->message    = $details['body'];
//                                            $newSMS->message    = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                            $newSMS->sms_from_id = Auth::id();
//                                            $sent_to_login_id   =   Login::where([
//                                                'user_id'   =>  $sin_stud->id,
//                                                'user_type' =>  "student",
//                                            ])->first(['id']);
//                                            $newSMS->sms_to_id = $sent_to_login_id->id;
//                                            if (!SentSMS::where([
//                                                'sms_to_id'=> $newSMS->sms_to_id,
//                                                'message'  => $newSMS->message
//                                            ])->exists()) {
//                                                $newSMS->save();
//                                                if ($type == "Custom SMS") {
//                                                    /* if ($sms_status==1) {
//                                                         otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                                     }*/
//                                                } else if ($type == "push") {
//                                                    $login = Login::where([
//                                                        'user_type' => "parent",
//                                                        "user_id" => $sin_stud->parent_id
//                                                    ])->first(['id']);
//                                                    $fcm_devices = FCMDevice::where([
//                                                        'login_id' => $login->id,
//                                                        'status' => 1
//                                                    ])->get(['registration_id']);
//                                                    if ($fcm_devices->count() > 0) {
//                                                        $details_new = [
//                                                            'to' => [],
//                                                            'title' => "Notification",
//                                                            'body' => $newSMS->message
//                                                        ];
//                                                        $device_to = [];
//                                                        foreach ($fcm_devices as $device) {
//                                                            $device_to[] = $device->registration_id;
//                                                        }
//                                                        $details_new['to'] = $device_to;
//                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                                    }
//                                                } else {
//                                                }
//                                            }
//                                        }
//                                        else{
//                                            if (!$parents){
//                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
////                                    dd(MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone"),$sin_stud->parent_id,$details['toSMS']);
//                                                $type   =   "push";
//                                                if ($details['toSMS'] <> null) {
//                                                    $newSMS = new SentSMS;
//                                                    $newSMS->sms_from   = $this->smsFrom;
//                                                    $newSMS->sms_to     = $details['toSMS'];
//                                                    $newSMS->type       = $type;
////                                        $newSMS->message    = $details['body'];
//                                                    $newSMS->message    = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                                    $newSMS->sms_from_id = Auth::id();
//                                                    $sent_to_login_id   =   Login::where([
//                                                        'user_id'   =>  $sin_stud->parent_id,
//                                                        'user_type' =>  "parent",
//                                                    ])->first(['id']);
//                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
//                                                    if (!SentSMS::where([
//                                                        'sms_to_id'=> $newSMS->sms_to_id,
//                                                        'message'  => $newSMS->message
//                                                    ])->exists()) {
//                                                        $newSMS->save();
//                                                        if ($type == "Custom SMS") {
//                                                            /*if ($sms_status==1) {
//                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                                            }*/
//                                                        } else if ($type == "push") {
//                                                            $login = Login::where([
//                                                                'user_type' => "parent",
//                                                                "user_id" => $sin_stud->parent_id
//                                                            ])->first(['id']);
//                                                            $fcm_devices = FCMDevice::where([
//                                                                'login_id' => $login->id,
//                                                                'status' => 1
//                                                            ])->get(['registration_id']);
//                                                            if ($fcm_devices->count() > 0) {
//                                                                $details_new = [
//                                                                    'to' => [],
//                                                                    'title' => "Notification",
//                                                                    'body' => $newSMS->message
//                                                                ];
//                                                                $device_to = [];
//                                                                foreach ($fcm_devices as $device) {
//                                                                    $device_to[] = $device->registration_id;
//                                                                }
//                                                                $details_new['to'] = $device_to;
//                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                                            }
//                                                        } else {
//                                                            dd($type);
//                                                        }
//                                                    }
//                                                }
//                                            }
//                                        }
//                                    }
//                                    if ($parents) {
//                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                        if ($details['toSMS'] <> null) {
//                                            $type   =   "push";
//                                            $newSMS = new SentSMS;
//                                            $newSMS->sms_from   = $this->smsFrom ;
//                                            $newSMS->sms_to     = $details['toSMS'];
//                                            $newSMS->type       = $type;
////                                $newSMS->message    = $details['body'];
//                                            $newSMS->message    = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
//                                            $newSMS->sms_from_id = Auth::id();
//                                            $sent_to_login_id   =   Login::where([
//                                                'user_id'   =>  $sin_stud->parent_id,
//                                                'user_type' =>  "parent",
//                                            ])->first(['id']);
//                                            $newSMS->sms_to_id = $sent_to_login_id->id;
//                                            if (!SentSMS::where([
//                                                'sms_to_id'=> $newSMS->sms_to_id,
//                                                'message'  => $newSMS->message
//                                            ])->exists()) {
//                                                $newSMS->save();
//                                                if ($type == "Custom SMS") {
//                                                    /*if ($sms_status==1) {
//                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
//                                                    }*/
//                                                } else if ($type == "push") {
//                                                    $login = Login::where([
//                                                        'user_type' => "parent",
//                                                        "user_id" => $sin_stud->parent_id
//                                                    ])->first(['id']);
//                                                    $fcm_devices = FCMDevice::where([
//                                                        'login_id' => $login->id,
//                                                        'status' => 1
//                                                    ])->get(['registration_id']);
//                                                    if ($fcm_devices->count() > 0) {
//                                                        $details_new = [
//                                                            'to' => [],
//                                                            'title' => "Notification",
//                                                            'body' => $newSMS->message
//                                                        ];
//                                                        $device_to = [];
//                                                        foreach ($fcm_devices as $device) {
//                                                            $device_to[] = $device->registration_id;
//                                                        }
//                                                        $details_new['to'] = $device_to;
//                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
//                                                    }
//                                                } else {
//                                                }
//                                            }
//                                        }
//                                    }
                                    $type   =  $request->abiType;
                                    foreach ($type as $abiType){
                                        if($abiType == "email") {
                                            if ($students) {
                                                $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                                if ($details['toEmail'] <> null) {
                                                    $sent_to_login_id = Login::where([
                                                        'user_id'   =>  $sin_stud->id,
                                                        'user_type' =>  "student",
                                                    ])->first(['id']);
                                                    if ($sent_to_login_id) {
                                                        $newEmail = new SentMail;
                                                        $newEmail->email_from = $user_from;
                                                        $newEmail->email_to = $details['toEmail'];
                                                        $newEmail->subject = $createNotice->title;
                                                        $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                        /*$newEmail->attachment = $details['file_name'];*/
                                                        $newEmail->type = "Custom Email";
                                                        $newEmail->email_from_id = Auth::id();
                                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                                        $newEmail->save();
                                                    }
                                                }
                                                else{
                                                    if (!$parents) {
                                                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                        if ($details['toEmail'] <> null) {
                                                            $sent_to_login_id = Login::where([
                                                                'user_id'   =>  $sin_stud->parent_id,
                                                                'user_type' =>  "parent",
                                                            ])->first(['id']);
                                                            if ($sent_to_login_id) {
                                                                $newEmail = new SentMail;
                                                                $newEmail->email_from = $user_from;
                                                                $newEmail->email_to = $details['toEmail'];
                                                                $newEmail->subject = $createNotice->title;
                                                                $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                                /*$newEmail->attachment = $details['file_name'];*/
                                                                $newEmail->type = "Custom Email";
                                                                $newEmail->email_from_id = Auth::id();
                                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                                $newEmail->save();
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            if ($parents){
                                                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                if ($details['toEmail'] <> null) {
                                                    $sent_to_login_id = Login::where([
                                                        'user_id'   =>  $sin_stud->parent_id,
                                                        'user_type' =>  "parent",
                                                    ])->first(['id']);
                                                    if ($sent_to_login_id) {
                                                        $newEmail = new SentMail;
                                                        $newEmail->email_from = $user_from;
                                                        $newEmail->email_to = $details['toEmail'];
                                                        $newEmail->subject = $createNotice->title;
                                                        $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                                        /*$newEmail->attachment = $details['file_name'];*/
                                                        $newEmail->type = "Custom Email";
                                                        $newEmail->email_from_id = Auth::id();
                                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                                        $newEmail->save();
                                                    }
                                                }
                                            }
                                        }
                                        else {
                                            if ($students) {
                                                $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                                if ($details['toSMS'] <> null) {
                                                    if (Auth::user()->user_type=="super_admin"){
                                                        $user_from   =   "super_admin";
                                                    }
                                                    else{
                                                        $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                                    }
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from   =  $this->smsFrom ;;
                                                    $newSMS->sms_to     =  $details['toSMS'];
                                                    $newSMS->type       = $abiType;
                                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id   =   Login::where([
                                                        'user_id'   =>  $sin_stud->id,
                                                        'user_type' =>  "student",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "sms") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Notification",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }
                                                }

                                                else{
                                                    if (!$parents) {
                                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                        if ($details['toSMS'] <> null) {
                                                            $newSMS = new SentSMS;
                                                            $newSMS->sms_from = $this->smsFrom;
                                                            $newSMS->sms_to = $details['toSMS'];
                                                            $newSMS->type = $abiType;
                                                            $newSMS->message = '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                                            $newSMS->sms_from_id = Auth::id();
                                                            $sent_to_login_id = Login::where([
                                                                'user_id' => $sin_stud->parent_id,
                                                                'user_type' => "parent",
                                                            ])->first(['id']);
                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                            if (!SentSMS::where([
                                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                                'message'  => $newSMS->message
                                                            ])->exists()) {
                                                                $newSMS->save();
                                                                if ($abiType == "sms") {
                                                                    /*if ($sms_status==1) {
                                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                    }*/
                                                                } else if ($abiType == "push") {
                                                                    $login = Login::where([
                                                                        'user_type' => "parent",
                                                                        "user_id" => $sin_stud->parent_id
                                                                    ])->first(['id']);
                                                                    $fcm_devices = FCMDevice::where([
                                                                        'login_id' => $login->id,
                                                                        'status' => 1
                                                                    ])->get(['registration_id']);
                                                                    if ($fcm_devices->count() > 0) {
                                                                        $details_new = [
                                                                            'to' => [],
                                                                            'title' => "Notification",
                                                                            'body' => $newSMS->message
                                                                        ];
                                                                        $device_to = [];
                                                                        foreach ($fcm_devices as $device) {
                                                                            $device_to[] = $device->registration_id;
                                                                        }
                                                                        $details_new['to'] = $device_to;
                                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                                    }
                                                                } else {
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            if ($parents){
                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                if ($details['toSMS'] <> null) {
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from   =  $this->smsFrom ;
                                                    $newSMS->sms_to     =  $details['toSMS'];
                                                    $newSMS->type       =  $abiType;
                                                    $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id   =   Login::where([
                                                        'user_id'   =>  $sin_stud->parent_id,
                                                        'user_type' =>  "parent",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "sms") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Notification",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }

                            }
                        }
                    }
                }
            }
            //student-parent end

            if ($teachers) {
                //teachers start
                if ($pub_type=="all"){
                    $all_teachers = Teacher::where('status', 'active')->get();
                }
                else {
                    $all_teachers = Teacher::where('status', 'active')
                        ->whereIn('id', $request->teachers)
                        ->get();
                }

                foreach ($all_teachers as $sin_tea) {
                    $type   =  $request->abiType;
                    foreach ($type as $abiType){
                        if($abiType == "email") {
                            $details['toEmail'] = MyHelper::getUserContactDetail("teacher", $sin_tea->id, "email");
                            if ($details['toEmail'] <> null) {
                                $sent_to_login_id = Login::where([
                                    'user_id'   =>  $sin_tea->id,
                                    'user_type' =>  "teacher",
                                ])->first(['id']);
                                if ($sent_to_login_id) {
                                    $newEmail = new SentMail;
                                    $newEmail->email_from = $user_from;
                                    $newEmail->email_to = $details['toEmail'];
                                    $newEmail->subject = $createNotice->title;
                                    $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                    /*$newEmail->attachment = $details['file_name'];*/
                                    $newEmail->type = "Custom Email";
                                    $newEmail->email_from_id = Auth::id();
                                    $newEmail->email_to_id = $sent_to_login_id->id;
                                    $newEmail->save();
                                }
                            }
                        }
                        else {
                            $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $sin_tea->id, "phone");
                            if ($details['toSMS'] <> null) {
                                $newSMS = new SentSMS;
                                $newSMS->sms_from   =  $this->smsFrom ; ;
                                $newSMS->sms_to     =  $details['toSMS'];
                                $newSMS->type       =  $abiType;
                                $newSMS->message    =  '<h3>' .'<b>'. $createNotice->title .'</b>'. '</h3>' . '<br>' . '<br>'.$createNotice->description;
                                $newSMS->sms_from_id = Auth::id();
                                $sent_to_login_id   =   Login::where([
                                    'user_id'   =>  $sin_tea->id,
                                    'user_type' =>  "teacher",
                                ])->first(['id']);
                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                // dd($newSMS);
                                if (!SentSMS::where([
                                    'sms_to_id'=> $newSMS->sms_to_id,
                                    'message'  => $newSMS->message
                                ])->exists()) {
                                    $newSMS->save();
                                    if ($abiType == "sms") {
                                        /*if ($sms_status==1) {
                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                        }*/
                                    } else if ($abiType == "push") {
                                        $login = Login::where([
                                            'user_type' => "teacher",
                                            "user_id" => $sin_tea->id
                                        ])->first(['id']);
                                        $fcm_devices = FCMDevice::where([
                                            'login_id' => $login->id,
                                            'status' => 1
                                        ])->get(['registration_id']);
                                        if ($fcm_devices->count() > 0) {
                                            $details_new = [
                                                'to' => [],
                                                'title' => "Notification",
                                                'body' => $newSMS->message
                                            ];
                                            $device_to = [];
                                            foreach ($fcm_devices as $device) {
                                                $device_to[] = $device->registration_id;
                                            }
                                            $details_new['to'] = $device_to;
                                            PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                        }
                                    } else {
                                    }
                                }
                            }
                        }
                    }
                }
                //teachers end
            }

            if ($staffs) {
                //staff start
                if ($pub_type=="all"){
                    $all_staffs = DynamicFieldUser::where([
                        'status' => 'active',
                        'user_type' => 'staff',
                    ])
                        ->get();
                }
                else {
                    $all_staffs = DynamicFieldUser::where([
                        'status' => 'active',
                        'user_type' => 'staff',
                    ])
                        ->whereIn('id', $request->staffs)
                        ->get();
                }
                foreach ($all_staffs as $sin_staff) {
                    $type   =  $request->abiType;
                    foreach ($type as $abiType){
                        if($abiType == "email") {
                            $details['toEmail'] = MyHelper::getUserContactDetail("staff", $sin_staff->id, "email");
                            if ($details['toEmail'] <> null) {
                                $sent_to_login_id = Login::where([
                                    'user_id' => $sin_staff->id,
                                    'user_type' => "staff",
                                ])->first(['id']);
                                if ($sent_to_login_id) {
                                    $newEmail = new SentMail;
                                    $newEmail->email_from = $user_from;
                                    $newEmail->email_to = $details['toEmail'];
                                    $newEmail->subject = $createNotice->title;
                                    $newEmail->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                    /*$newEmail->attachment = $details['file_name'];*/
                                    $newEmail->type = "Custom Email";
                                    $newEmail->email_from_id = Auth::id();
                                    $newEmail->email_to_id = $sent_to_login_id->id;
                                    $newEmail->save();
                                }
                            }
                        }
                        else {
                            $details['toSMS'] = MyHelper::getUserContactDetail("staff", $sin_staff->id, "phone");
                            if ($details['toSMS'] <> null) {
                                $newSMS = new SentSMS;
                                $newSMS->sms_from = $this->smsFrom;;
                                $newSMS->sms_to = $details['toSMS'];
                                $newSMS->type = $abiType;
                                $newSMS->message = '<h3>' . '<b>' . $createNotice->title . '</b>' . '</h3>' . '<br>' . '<br>' . $createNotice->description;
                                $newSMS->sms_from_id = Auth::id();
                                $sent_to_login_id = Login::where([
                                    'user_id' => $sin_staff->id,
                                    'user_type' => "staff",
                                ])->first(['id']);
                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                if (!SentSMS::where([
                                    'sms_to_id' => $newSMS->sms_to_id,
                                    'message' => $newSMS->message
                                ])->exists()) {
                                    $newSMS->save();
                                    if ($abiType == "sms") {
                                        /*if ($sms_status==1) {
                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                        }*/
                                    } else if ($abiType == "push") {
                                        $login = Login::where([
                                            'user_type' => "staff",
                                            "user_id" => $sin_staff->id
                                        ])->first(['id']);
                                        $fcm_devices = FCMDevice::where([
                                            'login_id' => $login->id,
                                            'status' => 1
                                        ])->get(['registration_id']);
                                        if ($fcm_devices->count() > 0) {
                                            $details_new = [
                                                'to' => [],
                                                'title' => "Notification",
                                                'body' => $createNotice->title
                                            ];
                                            $device_to = [];
                                            foreach ($fcm_devices as $device) {
                                                $device_to[] = $device->registration_id;
                                            }
                                            $details_new['to'] = $device_to;
                                            PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                        }
                                    } else {
                                    }
                                }
                            }
                        }
                    }
                }
                //staff end
            }
//            dd('zz');
            DB::commit();
            return redirect()->back()->with('success','Notice Created');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }

    }

    //method to view new notice page
    public function manageNotice(){

        return view("notices.manage-notice");
    }
}

<?php

namespace App\Http\Controllers\SMS;

use App\Jobs\otpJob;
use App\Jobs\PushNotificationJob;
use App\Jobs\SendEmailJob;
use App\Jobs\SendSMSJob;
use App\Login;
use App\mobileVerificationOtp;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\AcademicSession\SessionSection;
use App\models\Communications\BirthdayNotification;
use App\models\Communications\BirthdayNotificationUser;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\FCM\FCMDevice;
use App\models\Finance\FinanceInvoice;
use App\models\GroupType;
use App\models\Mails\SentMail;
use App\models\Parents\ParentGuardian;
use App\models\Settings\Holiday;
use App\models\Settings\HolidayUsers;
use App\models\Settings\OrganizationSettings;
use App\models\SMS\SentSMS;
use App\models\SMS\SMSSettings;
use App\models\Students\AdmittedStudent;
use App\models\Teachers\Teacher;
use App\models\User\UserType;
use App\Services\MyHelper;
use App\Services\PushNotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use PhpOffice\PhpWord\Element\Section;

class SMSController extends Controller{

    private $smsFrom    =   "System Admin";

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

    public function generateOtp(Request $request){
//        dd($request->contact);
        $sms_details    =   SMSSettings::first();
        if ($sms_details){
            if ($sms_details->password_reset==1){
                $sent_opt   =   false;

                $loginDetails   =   Login::where('username',$request->contact)->first();
                if ($loginDetails){


                    if($loginDetails->user_type=='student') {
                        if (DB::table('parents')->where(['mobile' => $request->contact, 'deleted_at' => null])->exists()) {
                            $user = DB::table('parents')->where(['mobile' => $request->contact, 'deleted_at' => null])->select('id', 'father_name', 'mother_name')->first();
                            //  dd($user->id);
                            $student = DB::table('admitted_students')->where(['parent_id' => $user->id, 'deleted_at' => null])->get();
                            //dd($student);
                            $students = "";

                            foreach ($student as $stu) {
                                $student_name = MyHelper::singleUserDetail($stu->id, "student");
                                $section = DB::table('sections')->where(['id' => $stu->section_id, 'deleted_at' => null])->first();
                                $class = DB::table('classes')->where(['id' => $section->classid, 'deleted_at' => null])->first();

                                $students = $students . $student_name['first_name'] . ' ' . $student_name['last_name'] . ' ' . $section->name . ' ' . $class->name . '    ';

                            }

                            //dd($students);

                            $sent_opt   =   true;
                        }
                    }
                    else{
                        if (DB::table('parents')->where(['mobile' => $request->contact, 'deleted_at' => null])->exists()) {
                            $sent_opt   =   true;
                        }
                    }

                    $teacher = DB::table('dynamic_fields')
                        ->join('teacher_inserts','teacher_inserts.dynamic_field_id','dynamic_fields.id')
                        ->where(['teacher_inserts.value' => $request->contact])
                        ->first();

                    if($teacher != null)
                    {
                        $check = Teacher::where(['id' => $teacher->teacher_id,'deleted_at' => null])->exists();
                        $login_id = Login::where(['user_id' => $teacher->teacher_id, 'user_type' => 'teacher'])->first();
                        $user = MyHelper::loginDetails($login_id->id);
                        if($check)
                        {
                            $sent_opt   =   true;
                        }
                    }

                    $student = DB::table('dynamic_fields')
                        ->join('student_inserts','student_inserts.dynamic_field_id','dynamic_fields.id')
                        ->where(['student_inserts.value' => $request->contact/*,'student_inserts.deleted_at' => null*/])
                        ->first();

                    if($student != null)
                    {
                        $check = AdmittedStudent::where(['id' => $student->student_id,'deleted_at' => null])->exists();
                        $login_id = Login::where(['user_id' => $student->student_id, 'user_type' => 'student'])->first();
                        $user = MyHelper::loginDetails($login_id->id);
                        if($check)
                        {
                            $sent_opt   =   true;
                        }
                    }

                    $staff = DB::table('dynamic_fields')
                        ->join('dynamic_field_user_datas','dynamic_field_user_datas.dynamic_field_id','dynamic_fields.id')
                        ->where(['dynamic_field_user_datas.value' => $request->contact,'dynamic_field_user_datas.deleted_at' => null])
                        ->first();

                    if($staff)
                    {
                        $check = DynamicFieldUser::where(['id' => $staff->user_id,'deleted_at' => null])->exists();
                        $login_id = Login::where(['user_id' => $staff->user_id, 'user_type' => 'staff'])->first();
                        $user = MyHelper::loginDetails($login_id->id);
                        if($check) {
                            $sent_opt   =   true;
                        }
                    }

                    $pre = DB::table('dynamic_fields')
                        ->join('pre_admission_value_datas','pre_admission_value_datas.dynamic_field_id','dynamic_fields.id')
                        ->where(['pre_admission_value_datas.value' => $request->contact,'pre_admission_value_datas.deleted_at' => null])
                        ->exists();

                    if($pre)
                    {
                        $sent_opt   =   true;
                    }

                    //pre admission submittion
                    if(DB::table('pre_admission_submissions')->where(['mobile' => $request->contact,'deleted_at' => null])->exists())
                    {
                        return response([
                            'status' => '0',
                            'msg' => 'Mobile number already in use for pre-admissions'
                        ]);
                    }

                    if ($sent_opt){


                        $generator = "1357902468";
                        $generatedOtp = "";

                        for ($i = 1; $i <= 4; $i++)
                        {
                            $generatedOtp .= substr($generator, (rand()%(strlen($generator))), 1);
                        }


                        if ($sms_details->password_reset == 1) {
                            $check_institute_code   =   OrganizationSettings::where('key','inst_short_code')->first();
                            if ($check_institute_code) {
                                $result = $generatedOtp . " is your OTP to register by Infotute under $check_institute_code->value.";
                            }

                            $details['toSMS'] = $request->contact;
                            $details['body'] = $result;


                            if ($sms_details->total_sms>0) {
                                $sms_details->total_sms = $sms_details->total_sms - 1;
                                $sms_details->update();
                                $dt = Carbon::now();
                                $time = $dt->toDateTimeString();
                                $etime = Carbon::parse($time)->addMinutes(30);
                                $endTime = $etime->toDateTimeString();

                                $saveOtp = new mobileVerificationOtp();
                                $saveOtp->otp = $generatedOtp;
                                $saveOtp->phone = $request->contact;
                                $saveOtp->start_time = $time;
                                $saveOtp->end_time = $endTime;
                                $saveOtp->status = 0;
                                $saveOtp->save();
                                //queue working
                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                return response()->json([
                                    'status'    =>  'success',
                                    'message'   =>  "OTP send",

                                ],200);
                            }
                            else{
                                return response()->json([
                                    'status'    =>  'error',
                                    'message'   =>  "Low credit",
                                ],400);
                            }
                        }



                    }
                    else{
                        return response()->json([
                            'status'    =>  'error',
                            'message'   =>  "User Not Found.",
                        ],400);
                    }
                }

                else{
                    return response()->json([
                        'status'    =>  'error',
                        'message'   =>  "User Not Found.",
                    ],400);
                }
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  "OTP disabled for password change/reset",
                ],400);
            }

        }
        else{
            return response()->json([
                'status'    =>  'error',
                'message'   =>  "SMS Setting not found",
            ],400);
        }






    }

    public function composeSMS(){
        $allDepartments     =   MyHelper::academic("departments",$this->currentSessionId,null);
        $allCourses         =   MyHelper::academic("courses",$this->currentSessionId,null);
        $allSpecialization  =   MyHelper::academic("specializations",$this->currentSessionId,null);
        $allClasses         =   MyHelper::academic("classes",$this->currentSessionId,null);
        $allTeachers        =   (object)MyHelper::allUsers("teachers");
        $allStaffs          =   (object)MyHelper::allUsers("staffs");
        /*return view("messaging.msgng_sms",[
            "allDepartments"       =>  $allDepartments,
            "allCourses"           =>  $allCourses,
            "allSpecialization"    =>  $allSpecialization,
            "allClasses"           =>  $allClasses,
            "allTeachers"          =>  $allTeachers,
            "allStaffs"            =>  $allStaffs,
        ]);*/
        return view("messaging.msgng_sms_new",[
            "allDepartments"       =>  $allDepartments,
            "allCourses"           =>  $allCourses,
            "allSpecialization"    =>  $allSpecialization,
            "allClasses"           =>  $allClasses,
            "allTeachers"          =>  $allTeachers,
            "allStaffs"            =>  $allStaffs,
        ]);
    }

    public function pushNotification(){
        $allSentPUSH  =   SentSMS::where([
             'type'     =>  'push',
            'status'    =>  'active',
        ])
            ->orderBy('created_at', 'DESC')
            ->get();
        $allSentPUSH  =   $this->paginate(collect($allSentPUSH));

        return view("messaging.push_notification",[
            'allSentPUSH'    =>  $allSentPUSH
        ]);

    }

    public function smsLogss(){
        $allSentSMS  =   SentSMS::where([
            'status'    =>  'active',
        ])
            ->where('type','Custom SMS')
            ->orWhere('type', 'custom_sms')
            ->orderBy('created_at', 'DESC')
            ->get();
        $allSentSMS  =   $this->paginate(collect($allSentSMS));
        foreach ($allSentSMS as $key=>$SMS){

            try {
                $login = Login::findOrFail($SMS->sms_to_id);
//            dd($login);
                $photo = (object)MyHelper::singleUserDetail($login->user_id, $login->user_type);

                $allSentSMS[$key]->user_type = $login->user_type;
                $allSentSMS[$key]->user_id = $login->user_id;
                if($login->user_id!=null){
                    if($login->user_type=="parent"){
                        $allSentSMS[$key]->name = $photo->father_name;
                        $allSentSMS[$key]->image = $photo->father_image;
                    }
                    else{
                        $allSentSMS[$key]->name = $photo->first_name . " " . $photo->last_name;;
                        $allSentSMS[$key]->image = $photo->photo_thumbnail;
                    }
                }
            }
            catch (\Exception $e){
                unset($allSentSMS[$key]);
            }
        }
     //   dd($this->paginate(collect($allSentSMS)));
        return view("messaging.msgng_sms_log_new",[
            'allSentSMS'    =>  $allSentSMS
        ]);
    }

    public function smsLogs(){
        $allSentSMS  =   SentSMS::where([
                            'status'    =>  'active'
                        ])
                        ->orderBy('created_at', 'DESC')
                        ->select('id','sms_from as from','created_at','sms_to as to','type','message as msg','created_at','sms_from_id as from_id','sms_to_id as to_id')
                        ->get();
//        dd($allSentSMS);
        $allSentEmails  =   SentMail::where([
            'mail_id'   =>  null,
            'status'    =>  'active'
        ])
            ->orderBy('created_at', 'DESC')
            ->select('id','email_from as from','created_at','email_to as to','type','subject as msg','attachment','created_at','email_from_id as from_id','email_to_id as to_id')
            ->get();
     //  dd($allSentSMS->toArray(),$allSentEmails->toArray());

        $allSMS = $allSentEmails->concat($allSentSMS);
//        dd((object)$allSMS);
//        dd($this->paginate(collect($allSMS)));
        $allSMS->all();
        $allSMS =   $this->paginate(collect($allSMS)->sortByDesc('created_at'), 10);

        foreach ($allSMS as $key=>$SMS){

            try {
                $login = Login::findOrFail($SMS->to_id);
//            dd($login);
                $photo = (object)MyHelper::singleUserDetail($login->user_id, $login->user_type);

                $allSMS[$key]->user_type = $login->user_type;
                $allSMS[$key]->user_id = $login->user_id;
                if($login->user_id!=null){
                    if($login->user_type=="parent"){
                        $allSMS[$key]->name = $photo->father_name;
                        $allSMS[$key]->image = $photo->father_image;
                    }
                    else{
                        $allSMS[$key]->name = $photo->first_name . " " . $photo->last_name;;
                        $allSMS[$key]->image = $photo->photo_thumbnail;
                    }
                }
            }
            catch (\Exception $e){
                unset($allSMS[$key]);
            }
        }
       // dd($allSMS);
        $sorted = $allSMS;
        $sorted->values()->all();


//        dd($sorted->toArray());

        /*return view("messaging.msgng_sms_log",[
            'allSentSMS'    =>  $allSentSMS
        ]);*/
      /*  return view("messaging.msgng_sms_log_new",[
            'allSentSMS'    =>  $allSentSMS
        ]); */
        return view("messaging.msgng_sms_log_new1", compact('allSMS','sorted'));

    }

    //method to view all emails
    public function viewEmail(){

        $studentGroupTypeID=GroupType::where('group_type','student')->first();

        $studentFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_first_name')
            ->select('df.id')
            ->first();

        $studentFirstName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentFirstNameDFid->id)
            ->select('si.student_id','si.value')
            ->get();

        $studentLastNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_last_name')
            ->select('df.id')
            ->first();

        $studentLastName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentLastNameDFid->id)
            ->select('si.student_id','si.value')
            ->get();

        $studentPhoneNoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_phone')
            ->select('df.id')
            ->first();
        $studentPhoneNumbers=DB::table('admitted_students as as')
            ->join('student_inserts as si','as.id','si.student_id')
            ->where('dynamic_field_id',$studentPhoneNoDFid->id)
            ->select('si.student_id','si.value')
            ->get();

        $studentEmailDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_email')
            ->select('df.id')
            ->first();
        $studentEmails=DB::table('admitted_students as as')
            ->join('student_inserts as si','as.id','si.student_id')
            ->where('dynamic_field_id',$studentEmailDFid->id)
            ->select('si.student_id','si.value')
            ->get();

        $retrieveAllParents=ParentGuardian::all();

        $allSentEmails  =   SentMail::where([
            'mail_id'   =>  null,
            'status'    =>  'active'
        ])
            ->orderBy('created_at', 'DESC')
            ->get();
        //dd($allSentEmails);
        return view("mail.emails",[
            'studentFirstName'      =>      $studentFirstName,
            'studentLastName'       =>      $studentLastName,
            'studentEmails'         =>      $studentEmails,
            'retrieveAllParents'    =>      $retrieveAllParents,
            'allSentEmails'         =>      $allSentEmails
        ]);
    }

    //method to send custom sms
    public function sendSMS(Request $request){
     //   dd($request->students);
        try {
            $sms_setting = SMSSettings::first(['status']);
            $sms_status =   $sms_setting->status;
        }
        catch (\Exception $exception){
            return redirect()->back()->with('error','SMS is not activated');
        }
       // dd($sms_setting);
        //$sms_status =   $sms_setting->status;
        $type   =   "custom_sms";
        if ($request->exists('type')){
            $type   =   $request->type;
        }
        if ($request->pub_type=="class-sections" &&  $request->pub_type=="all"){
            $request->validate([
                'pub_type'      =>  'required',
                'publish'       =>  'required',
                'message'       =>  'required',
            ]);
        }
        else{
            $request->validate([
                'pub_type'      =>  'required',
                'message'       =>  'required',
            ]);
        }

        $message_before_replace =   $request->message;
        $message_after_replace  =   $request->message;
//        dd(preg_match('/({{.+}})/',$message_before_replace,$matches));
        $pub_type   =   $request->pub_type;
        if ($pub_type=="departments"){
            $request->validate([
                'departments'     =>  'required',
            ]);
        }
        elseif ($pub_type=="courses"){
            $request->validate([
                'courses'         =>  'required',
            ]);
        }
        elseif ($pub_type=="specializations"){
            $request->validate([
                'specializations' =>  'required',
            ]);
        }
        elseif ($pub_type=="class_sections"){
            $request->validate([
                'class_sections'  =>  'required',
            ]);
        }
        elseif ($pub_type=="direct"){
            $request->validate([
                'unique_id'  =>  'required',
            ]);
        }
        else{

        }
        $students = false;
        $teachers = false;
        $parents = false;
        $staffs = false;
        if ($request->pub_type!=="direct" && $request->pub_type!=="direct_push" ){
            foreach ($request->publish as $sin_pub) {
                if ($sin_pub == "teachers") {
                    $teachers = true;
                    if ($pub_type !== "all") {
                        $request->validate([
                            'teachers' => 'required'
                        ]);
                    }
                } elseif ($sin_pub == "students") {
                    $students = true;
                    if ($pub_type !== "all") {
                       /* $request->validate([
                            'students' => 'required'
                        ]);*/
                    }
                } elseif ($sin_pub == "parents") {
                    $parents = true;
                    if ($pub_type !== "all") {
                        /*$request->validate([
                            'students' => 'required'
                        ]);*/
                    }
                } elseif ($sin_pub == "staffs") {
                    $staffs = true;
                    if ($pub_type !== "all") {
                        $request->validate([
                            'staffs' => 'required'
                        ]);
                    }
                } else {
                }

            }
        }


        DB::beginTransaction();
        try {
            if (Auth::user()->user_type == "super_admin") {
                $user_from = "super_admin";
            } else {
                $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
            }
            $details['body'] = $request->message;

            $section_ids = [];
            if ($pub_type == "departments") {
                if ($parents || $students) {
                    $departments = $request->departments;
                    foreach ($departments as $dept) {
                        $dept_course = MyHelper::academic('course', $this->currentSessionId, null, null, null, $dept);
                        foreach ($dept_course as $crs) {
                            if (AcademicSpecialization::where('course_id', $crs->id)->exists()) {
                                $crs_specialization = MyHelper::academic('specialization', $this->currentSessionId, null, null, null, null, $crs);
                                foreach ($crs_specialization as $spe) {
                                    $special_classes = MyHelper::academic('classes', $this->currentSessionId, null, 'specialization', $spe);
                                    foreach ($special_classes as $cls) {
                                        $sections = MyHelper::academic('sections', $this->currentSessionId, $cls->id);
                                        foreach ($sections as $sec) {
                                            $section_ids[] = $sec->id;
                                        }
                                    }
                                }
                            } else {
                                $course_classes = MyHelper::academic('classes', $this->currentSessionId, null, 'course', $crs);
                                foreach ($course_classes as $cls) {
                                    $sections = MyHelper::academic('sections', $this->currentSessionId, $cls->id);
                                    foreach ($sections as $sec) {
                                        $section_ids[] = $sec->id;
                                    }
                                }
                            }
                        }

                        $dept_specialization = MyHelper::academic('specialization', $this->currentSessionId, null, null, null, $dept);
                        foreach ($dept_specialization as $spe) {
                            $special_classes = MyHelper::academic('classes', $this->currentSessionId, null, 'specialization', $spe->id);
                            foreach ($special_classes as $cls) {
                                $sections = MyHelper::academic('sections', $this->currentSessionId, $cls->id);
                                foreach ($sections as $sec) {
                                    $section_ids[] = $sec->id;
                                }
                            }
                        }
                    }
                }
            } elseif ($pub_type == "courses") {
                if ($parents || $students) {
                    $courses = $request->courses;
                    foreach ($courses as $crs) {
                        if (AcademicSpecialization::where('course_id', $crs)->exists()) {
                            $crs_specialization = MyHelper::academic('specialization', $this->currentSessionId, null, null, null, null, $crs);
                            foreach ($crs_specialization as $spe) {
                                $special_classes = MyHelper::academic('classes', $this->currentSessionId, null, 'specialization', $spe);
                                foreach ($special_classes as $cls) {
                                    $sections = MyHelper::academic('sections', $this->currentSessionId, $cls->id);
                                    foreach ($sections as $sec) {
                                        $section_ids[] = $sec->id;
                                    }
                                }
                            }
                        } else {
                            $course_classes = MyHelper::academic('classes', $this->currentSessionId, null, 'course', $crs);
                            foreach ($course_classes as $cls) {
                                $sections = MyHelper::academic('sections', $this->currentSessionId, $cls->id);
                                foreach ($sections as $sec) {
                                    $section_ids[] = $sec->id;
                                }
                            }
                        }
                    }
                }
            } elseif ($pub_type == "specializations") {
                if ($parents || $students) {
                    $specializations = $request->specializations;
                    foreach ($specializations as $spe) {
                        $special_classes = MyHelper::academic('classes', $this->currentSessionId, null, 'specialization', $spe);
                        foreach ($special_classes as $cls) {
                            $sections = MyHelper::academic('sections', $this->currentSessionId, $cls->id);
                            foreach ($sections as $sec) {
                                $section_ids[] = $sec->id;
                            }
                        }
                    }
                }
            } elseif ($pub_type == "class_sections") {
//                dd('aa');
                if ($parents || $students) {
//                    dd('bb');
                    $classes = $request->class_sections;
                    foreach ($classes as $cls) {
                        $sections = MyHelper::academic('sections', $this->currentSessionId, $cls);
                        foreach ($sections as $sec) {
                            $section_ids[] = $sec->id;
                        }
                    }

                }
//                dd($section_ids);
            }
            elseif ($pub_type == "all") {
                //dd('ddd');
                $all_students = DB::table('admitted_students as ads')
                    ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                    ->where([
                        ['ass.session_id', $this->currentSessionId],
                        ['ass.status', "active"],
                        ['ass.deleted_at', null],
                        ['ads.status', "active"],
                        ['ads.deleted_at', null]
                    ])
                    ->select('ads.id', 'ads.parent_id')
                    ->get();

                foreach ($all_students as $sin_stud) {
                    if ($students) {
                        $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                      //  dd($details);
                        if ($details['toSMS'] <> null) {
                            if (Auth::user()->user_type == "super_admin") {
                                $user_from = "super_admin";
                            } else {
                                $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                            }
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $user_from;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = $type;
                            $newSMS->message = $details['body'];
                            $newSMS->sms_from_id = Auth::id();
                            $sent_to_login_id = Login::where([
                                'user_id' => $sin_stud->id,
                                'user_type' => "student",
                            ])->first(['id']);
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            /*$student_id = Login::where([
                                'user_id' => $sin_stud->id,
                                'user_type' => "student",
                            ])->first(['user_id']);
                            $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                            $newSMS->message = $studentVariable;*/
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($type == "Custom SMS") {
                                    if ($sms_status == 1) {
                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                    }
                                } else if ($type == "push") {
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
                                            'body' => $message_after_replace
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
                        } else {
                            if (!$parents) {
                                if (strpos($message_before_replace, "{{std_name}}") !== false) {
                                    $my_val = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student First Name");
                                    $my_val_last = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student Last Name");
                                    $message_after_replace = str_replace("{{std_name}}", $my_val . " " . $my_val_last, $message_before_replace);
                                }
                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                    dd(MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone"),$sin_stud->parent_id,$details['toSMS']);
                                if ($details['toSMS'] <> null) {
                                    $newSMS = new SentSMS;
                                    $newSMS->sms_from = $user_from;
                                    $newSMS->sms_to = $details['toSMS'];
                                    $newSMS->type = $type;
                                    $newSMS->message    = $details['body'];
                            //        $newSMS->message = $message_after_replace;
                                    $newSMS->sms_from_id = Auth::id();
                                    $sent_to_login_id = Login::where([
                                        'user_id' => $sin_stud->parent_id,
                                        'user_type' => "parent",
                                    ])->first(['id']);
                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                    /*$student_id = Login::where([
                                        'user_id' => $sin_stud->id,
                                        'user_type' => "student",
                                    ])->first(['user_id']);
                                    $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                                    $newSMS->message = $studentVariable;*/
                                    if (!SentSMS::where([
                                        'sms_to_id'=> $newSMS->sms_to_id,
                                        'message'  => $newSMS->message
                                    ])->exists()) {
                                        $newSMS->save();
                                        if ($type == "Custom SMS") {
                                            if ($sms_status == 1) {
                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                            }
                                        } else if ($type == "push") {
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
                                                    'body' => $message_after_replace
                                                ];
                                                $device_to = [];
                                                foreach ($fcm_devices as $device) {
                                                    $device_to[] = $device->registration_id;
                                                }
                                                $details_new['to'] = $device_to;
                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                            }
                                        } else {
                                            dd($type);
                                        }
                                    }
                                }
                            }
                        }
                    }
                    if ($parents) {
                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                        if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = $type;
                            $newSMS->message = $details['body'];
                            $newSMS->sms_from_id = Auth::id();
                            $sent_to_login_id = Login::where([
                                'user_id' => $sin_stud->parent_id,
                                'user_type' => "parent",
                            ])->first(['id']);
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            /*$student_id = Login::where([
                                'user_id' => $sin_stud->id,
                                'user_type' => "student",
                            ])->first(['user_id']);
                            $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                            $newSMS->message = $studentVariable;*/
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($type == "Custom SMS") {
                                    if ($sms_status == 1) {
                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                    }
                                } else if ($type == "push") {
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
                                            'body' => $message_after_replace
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
            elseif ($pub_type == "direct")
            {
                // dd('bbbbbbbb');
                $login = DB::table('logins')
                    ->where([
                        'unique_id' => $request->unique_id
                    ])->first();
                //dd($login);
                $single_students = DB::table('admitted_students as ads')
                    ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                    ->where([
                        ['ass.session_id', $this->currentSessionId],
                        ['ads.id', $login->user_id],
                        ['ass.status', "active"],
                        ['ass.deleted_at', null],
                        ['ads.status', "active"],
                        ['ads.deleted_at', null]
                    ])
                    ->select('ads.id', 'ads.parent_id')
                    ->first();
//dd($single_students);

                        $details['toSMS'] = MyHelper::getUserContactDetail(Auth::user()->user_type, $login->user_id, "phone");
                       // dd($details);
                        $newSMS = new SentSMS;
                        $newSMS->sms_from = $user_from;
                        $newSMS->sms_to = $details['toSMS'];
                        $newSMS->type = $type;
                        $newSMS->message = $details['body'];
                        $newSMS->sms_from_id = Auth::id();
                        $newSMS->sms_to_id = $login->id;
                       // dd($newSMS);
                if (!SentSMS::where([
                    'sms_to_id'=> $newSMS->sms_to_id,
                    'message'  => $newSMS->message
                ])->exists()) {
                    $newSMS->save();
                }

            }

            //dd($section_ids);
            //student-parent start
            if ($pub_type !== "all" && $pub_type !== "direct") {
                if ($students || $parents) {
                    if ($request->Select_Student == "Class_Section_students") {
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
                            if ($students) {
                                $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                if ($details['toSMS'] <> null) {
                                    if (strpos($message_before_replace, "{{std_name}}") !== false) {
                                        $my_val = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student First Name");
                                        $my_val_last = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student Last Name");
                                        $message_after_replace = str_replace("{{std_name}}", $my_val . " " . $my_val_last, $message_before_replace);
                                    }
                                    $newSMS = new SentSMS;
                                    $newSMS->sms_from = $user_from;
                                    $newSMS->sms_to = $details['toSMS'];
                                    $newSMS->type = $type;
                                    $newSMS->message = $details['body'];
//                                $newSMS->message = $message_after_replace;
                                    $newSMS->sms_from_id = Auth::id();
                                    $sent_to_login_id = Login::where([
                                        'user_id' => $sin_stud->id,
                                        'user_type' => "student",
                                    ])->first(['id']);
                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                    /*$student_id = Login::where([
                                        'user_id' => $sin_stud->id,
                                        'user_type' => "student",
                                    ])->first(['user_id']);
                                    $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                                    $newSMS->message = $studentVariable;*/
                                    if (!SentSMS::where([
                                        'sms_to_id'=> $newSMS->sms_to_id,
                                        'message'  => $newSMS->message
                                    ])->exists()) {
                                        $newSMS->save();
                                        if ($type == "custom_sms") {
                                            if ($sms_status == 1) {
                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                            }
                                        } else if ($type == "push") {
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
                                                    'body' => $message_after_replace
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
                                } else {
                                    if (!$parents) {
                                        if (strpos($message_before_replace, "{{std_name}}") !== false) {
                                            $my_val = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student First Name");
                                            $my_val_last = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student Last Name");
                                            $message_after_replace = str_replace("{{std_name}}", $my_val . " " . $my_val_last, $message_before_replace);
                                        }
                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                    dd(MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone"),$sin_stud->parent_id,$details['toSMS']);
                                        if ($details['toSMS'] <> null) {
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from = $user_from;
                                            $newSMS->sms_to = $details['toSMS'];
                                            $newSMS->type = $type;
                                            $newSMS->message = $details['body'];
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->parent_id,
                                                'user_type' => "parent",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            $student_id = Login::where([
                                                'user_id' => $sin_stud->id,
                                                'user_type' => "student",
                                            ])->first(['user_id']);
                                            /* if($request->sms_template !==null){
                                                 $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                                                 foreach ($studentVariable as  $var){
                                                     $newSMS->message = $var;
                                                 }
                                                // dd($studentVariable);

                                             }*/

                                            // dd($newSMS);
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();


                                                if ($type == "custom_sms") {
                                                    if ($sms_status == 1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }
                                                } else if ($type == "push") {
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
                                                            'body' => $message_after_replace
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                    dd($type);
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    elseif($request->Select_Student == "All_students"){

                        /*foreach ($section_ids as $sec_key=>$sec){*/
                            $section_studs = DB::table('admitted_students as ads')
                                ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                                ->where([
                                    ['ass.session_id', $this->currentSessionId],
                                    ['ass.status', "active"],
                                    ['ass.deleted_at', null],
                                    ['ads.status', "active"],
                                    ['ads.deleted_at', null],

                                ])
                                ->whereIn('ads.section_id',$section_ids)
                                ->select('ads.id', 'ads.parent_id', 'ads.section_id')
                                ->get();
                           /* $sections[$sec_key]->studs = $section_studs;
                        }*/
                        //dd($section_studs);

                            foreach ($section_studs as $sin_stud) {
                                $check_active   =   MyHelper::retrieveUserStatus("student",$sin_stud->id);
                                if($check_active->status=="active") {
                                    if ($students) {
                                        $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                        if ($details['toSMS'] <> null) {
                                            if (strpos($message_before_replace, "{{std_name}}") !== false) {
                                                $my_val = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student First Name");
                                                $my_val_last = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student Last Name");
                                                $message_after_replace = str_replace("{{std_name}}", $my_val . " " . $my_val_last, $message_before_replace);
                                            }
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from = $user_from;
                                            $newSMS->sms_to = $details['toSMS'];
                                            $newSMS->type = $type;
                                            $newSMS->message = $details['body'];
//                                $newSMS->message = $message_after_replace;
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->id,
                                                'user_type' => "student",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            /*$student_id = Login::where([
                                                'user_id' => $sin_stud->id,
                                                'user_type' => "student",
                                            ])->first(['user_id']);
                                            $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                                            $newSMS->message = $studentVariable;*/
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($type == "custom_sms") {
                                                    if ($sms_status == 1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }
                                                } else if ($type == "push") {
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
                                                            'body' => $message_after_replace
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
                                        } else {
                                            if (!$parents) {
                                                if (strpos($message_before_replace, "{{std_name}}") !== false) {
                                                    $my_val = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student First Name");
                                                    $my_val_last = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student Last Name");
                                                    $message_after_replace = str_replace("{{std_name}}", $my_val . " " . $my_val_last, $message_before_replace);
                                                }
                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
//                                    dd(MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone"),$sin_stud->parent_id,$details['toSMS']);
                                                if ($details['toSMS'] <> null) {
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from = $user_from;
                                                    $newSMS->sms_to = $details['toSMS'];
                                                    $newSMS->type = $type;
                                                    $newSMS->message = $details['body'];
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id = Login::where([
                                                        'user_id' => $sin_stud->parent_id,
                                                        'user_type' => "parent",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    $student_id = Login::where([
                                                        'user_id' => $sin_stud->id,
                                                        'user_type' => "student",
                                                    ])->first(['user_id']);
                                                    /* if($request->sms_template !==null){
                                                         $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                                                         foreach ($studentVariable as  $var){
                                                             $newSMS->message = $var;
                                                         }
                                                        // dd($studentVariable);

                                                     }*/

                                                    // dd($newSMS);
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();

                                                        if ($type == "custom_sms") {
                                                            if ($sms_status == 1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }
                                                        } else if ($type == "push") {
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
                                                                    'body' => $message_after_replace
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                            dd($type);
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
                            foreach ($section_studs as $sin_stud) {
                                if (strpos($message_before_replace, "{{std_name}}") !== false) {
                                    $my_val = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student First Name");
                                    $my_val_last = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student Last Name");
                                    $message_after_replace = str_replace("{{std_name}}", $my_val . " " . $my_val_last, $message_before_replace);
                                }
                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                if ($details['toSMS'] <> null) {
                                    $newSMS = new SentSMS;
                                    $newSMS->sms_from = $user_from;
                                    $newSMS->sms_to = $details['toSMS'];
                                    $newSMS->type = $type;
                                    $newSMS->message    = $details['body'];
//                                $newSMS->message = $message_after_replace;
                                    $newSMS->sms_from_id = Auth::id();
                                    $sent_to_login_id = Login::where([
                                        'user_id' => $sin_stud->parent_id,
                                        'user_type' => "parent",
                                    ])->first(['id']);
                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                    /*$student_id = Login::where([
                                        'user_id' => $sin_stud->id,
                                        'user_type' => "student",
                                    ])->first(['user_id']);
                                    $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                                    $newSMS->message = $studentVariable;*/
                                    //dd($newSMS);
                                    if (!SentSMS::where([
                                        'sms_to_id'=> $newSMS->sms_to_id,
                                        'message'  => $newSMS->message
                                    ])->exists()) {
                                        $newSMS->save();
                                        if ($type == "custom_sms") {
                                            if ($sms_status == 1) {
                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                            }
                                        } else if ($type == "push") {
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
                                                    'body' => $message_after_replace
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
                              //dd($sections);
                            foreach ($sections as $section) {
                                foreach ($section->studs as $sin_stud) {
                                    $check_active   =   MyHelper::retrieveUserStatus("student",$sin_stud->id);
                                    if($check_active->status=="active") {
                                        if (strpos($message_before_replace, "{{std_name}}") !== false) {
                                            $my_val = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student First Name");
                                            $my_val_last = MyHelper::getUserDyFdLabelValue("student", $sin_stud->id, "Student Last Name");
                                            $message_after_replace = str_replace("{{std_name}}", $my_val . " " . $my_val_last, $message_before_replace);
                                        }
                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                        if ($details['toSMS'] <> null) {
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from = $user_from;
                                            $newSMS->sms_to = $details['toSMS'];
                                            $newSMS->type = $type;
                                            $newSMS->message    = $details['body'];
//                                $newSMS->message = $message_after_replace;
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->parent_id,
                                                'user_type' => "parent",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            /*$student_id = Login::where([
                                                'user_id' => $sin_stud->id,
                                                'user_type' => "student",
                                            ])->first(['user_id']);
                                            $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                                            $newSMS->message = $studentVariable;*/
                                            //dd($newSMS);
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($type == "custom_sms") {
                                                    if ($sms_status == 1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }
                                                } else if ($type == "push") {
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
                                                            'body' => $message_after_replace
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
                    //}
                }

            //student-parent end

            if ($teachers) {
                //teachers start
                if ($pub_type == "all") {
                    $all_teachers = Teacher::where('status', 'active')->get();
                } else {
                    $all_teachers = Teacher::where('status', 'active')
                        ->whereIn('id', $request->teachers)
                        ->get();
                }
                foreach ($all_teachers as $sin_tea) {
                    $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $sin_tea->id, "phone");
                    if ($details['toSMS'] <> null) {
                        $newSMS = new SentSMS;
                        $newSMS->sms_from = $user_from;
                        $newSMS->sms_to = $details['toSMS'];
                        $newSMS->type = $type;
                        $newSMS->message = $details['body'];
                        $newSMS->sms_from_id = Auth::id();
                        $sent_to_login_id = Login::where([
                            'user_id' => $sin_tea->id,
                            'user_type' => "teacher",
                        ])->first(['id']);
                        $newSMS->sms_to_id = $sent_to_login_id->id;
                        /*$student_id = Login::where([
                            'user_id' => $sin_stud->id,
                            'user_type' => "student",
                        ])->first(['user_id']);
                        $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                        $newSMS->message = $studentVariable;*/
                        if (!SentSMS::where([
                            'sms_to_id'=> $newSMS->sms_to_id,
                            'message'  => $newSMS->message
                        ])->exists()) {
                            $newSMS->save();
                            if ($type == "Custom SMS") {
                                if ($sms_status == 1) {
                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                }
                            } else if ($type == "push") {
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
                                        'body' => $message_after_replace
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
                //teachers end
            }

            if ($staffs) {
                //staff start
                if ($pub_type == "all") {
                    $all_staffs = DynamicFieldUser::where([
                        'status' => 'active',
                        'user_type' => 'staff',
                    ])
                        ->get();
                } else {
                    $all_staffs = DynamicFieldUser::where([
                        'status' => 'active',
                        'user_type' => 'staff',
                    ])
                        ->whereIn('id', $request->staffs)
                        ->get();
                }
                foreach ($all_staffs as $sin_staff) {
                    $details['toSMS'] = MyHelper::getUserContactDetail("staff", $sin_staff->id, "phone");
                    if ($details['toSMS'] <> null) {
                        $newSMS = new SentSMS;
                        $newSMS->sms_from = $user_from;
                        $newSMS->sms_to = $details['toSMS'];
                        $newSMS->type = $type;
                        $newSMS->message = $details['body'];
                        $newSMS->sms_from_id = Auth::id();
                        $sent_to_login_id = Login::where([
                            'user_id' => $sin_staff->id,
                            'user_type' => "staff",
                        ])->first(['id']);
                        $newSMS->sms_to_id = $sent_to_login_id->id;
                        /*$student_id = Login::where([
                            'user_id' => $sin_stud->id,
                            'user_type' => "student",
                        ])->first(['user_id']);
                        $studentVariable = MyHelper::studentVariable($request->sms_template,$student_id->user_id);
                        $newSMS->message = $studentVariable;*/
                        if (!SentSMS::where([
                            'sms_to_id'=> $newSMS->sms_to_id,
                            'message'  => $newSMS->message
                        ])->exists()) {
                            $newSMS->save();
                            if ($type == "Custom SMS") {
                                if ($sms_status == 1) {
                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                }
                            } else if ($type == "push") {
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
                                        'body' => $message_after_replace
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
                //staff end
            }

            if ($request->custom_sms <> null) {
                $numbers = explode(',', $request->custom_sms);
                foreach ($numbers as $number) {
                    if ($number <> null) {
                        $details['toSMS'] = $number;
                        $newSMS = new SentSMS;
                        $newSMS->sms_from = $user_from;
                        $newSMS->sms_to = $details['toSMS'];
                        $newSMS->type = $type;
                        $newSMS->message = $details['body'];
                        if (!SentSMS::where([
                            'sms_to_id'=> $newSMS->sms_to_id,
                            'message'  => $newSMS->message
                        ])->exists()) {
                            $newSMS->save();
                            if ($type == "Custom SMS") {
                                if ($sms_status == 1) {
                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                }
                            } else {
                            }
                        }
                    }
                }
            }
            if ($type == "push") {
                $abi_type = "Push Notification";
            } else {
                $abi_type = "SMS";
            }
            DB::commit();
            return redirect()->back()->with('success', "$abi_type sent successful");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    //method to view send sms page
    public function viewSMS(){
        $studentGroupTypeID=GroupType::where('group_type','student')->first();

        $studentFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_first_name')
            ->select('df.id')
            ->first();

        $studentFirstName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentFirstNameDFid->id)
            ->select('si.student_id','si.value')
            ->get();

        $studentLastNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_last_name')
            ->select('df.id')
            ->first();

        $studentLastName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentLastNameDFid->id)
            ->select('si.student_id','si.value')
            ->get();

        $studentPhoneNoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_phone')
            ->select('df.id')
            ->first();
        $studentPhoneNumbers=DB::table('admitted_students as as')
            ->join('student_inserts as si','as.id','si.student_id')
            ->where('dynamic_field_id',$studentPhoneNoDFid->id)
            ->select('si.student_id','si.value')
            ->get();

        /*$studentEmailDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_email')
            ->select('df.id')
            ->first();
        $studentEmails=DB::table('admitted_students as as')
            ->join('student_inserts as si','as.id','si.student_id')
            ->where('dynamic_field_id',$studentEmailDFid->id)
            ->select('si.student_id','si.value')
            ->get();*/

        $retrieveAllParents=ParentGuardian::all();

        $allSentSMS=SentSMS::where([
            'status'    =>  'active'
        ])->orderBy('created_at', 'DESC')
            ->get();

        return view("sms.sms",[
            'studentFirstName'      =>      $studentFirstName,
            'studentLastName'       =>      $studentLastName,
            'studentPhoneNumbers'   =>      $studentPhoneNumbers,
            'retrieveAllParents'    =>      $retrieveAllParents,
            'allSentSMS'            =>      $allSentSMS
        ]);
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, [
            'path' => Paginator::resolveCurrentPath()
        ]);
    }

    public function sendNotification(Request $request)
    {
//        dd($request->all());
        $loginId = Login::where([
            'unique_id' => $request->unique_id
        ])->first(['user_type', 'user_id']);
        $admitted_student = AdmittedStudent::findOrFail($loginId->user_id, ['parent_id', 'id']);
//        dd($loginId);
        $type = $request->notification;
        $allInvoicesCount = 0;
        $allInvoicesTotal = 0;
        if ($type == "overdue") {
            $allInvoicesCount = DB::table('academic_sessions as acc_sess')
                ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                ->where([
                    'ff.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'fi.type' => $loginId->user_type,
                    'fi.type_id' => $loginId->user_id,
                    'ff.acc_session_id' => $this->currentSessionId,
                ])
                ->whereDate('fi.due_date', '<', Carbon::now())
                ->orderBy('ff.invoice_date', "DESC")
                ->count();
            $allInvoicesTotal = DB::table('academic_sessions as acc_sess')
                ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                ->where([
                    'ff.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'fi.type' => $loginId->user_type,
                    'fi.type_id' => $loginId->user_id,
                    'ff.acc_session_id' => $this->currentSessionId,
                ])
                ->whereDate('fi.due_date', '<', Carbon::now())
                ->orderBy('ff.invoice_date', "DESC")
                ->sum('tot_amount');
        }
        elseif ($type == "due") {
            $dueInDays = $request->duedays;
            $dueInDate = Carbon::now()->addDays($dueInDays);
//            dd($dueInDate);
            $allInvoicesCount = DB::table('academic_sessions as acc_sess')
                ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                ->where([
                    'ff.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'fi.type' => $loginId->user_type,
                    'fi.type_id' => $loginId->user_id,
                    'ff.acc_session_id' => $this->currentSessionId,
                ])
                ->whereDate('fi.due_date', '=', $dueInDate)
                ->orderBy('ff.invoice_date', "DESC")
                ->count();
            $allInvoicesTotal = DB::table('academic_sessions as acc_sess')
                ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                ->where([
                    'ff.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'fi.type' => $loginId->user_type,
                    'fi.type_id' => $loginId->user_id,
                    'ff.acc_session_id' => $this->currentSessionId,
                ])
                ->whereDate('fi.due_date', '=', $dueInDate)
                ->orderBy('ff.invoice_date', "DESC")
                ->sum('tot_amount');
//            dd($dueInDays,$allInvoicesCount,$allInvoicesTotal);
        }
        else {}
        $details = [];
        $msg = "You have $allInvoicesCount $type invoice(s) amount Rs. $allInvoicesTotal date".Carbon::now()->format('d-m-Y');
        if ($allInvoicesCount>0) {
            $details['body'] = $msg;

//        dd($allInvoicesCount,$allInvoicesTotal);

            if (in_array('push', $request->type)) {
//            dd($details);
                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "phone");
//            dd($details);
                if ($details['toSMS'] <> null) {
//                dd($details['toSMS']);
                    if (Auth::user()->user_type == "super_admin") {
                        $user_from = "Administrator";
                    } else {
                        $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                    }
//                dd($details);
                    $newSMS = new SentSMS;
//                dd($details);
                    $newSMS->sms_from_id = Auth::id();
                    $newSMS->sms_from = $user_from;
                    $newSMS->sms_to = $details['toSMS'];
                    $newSMS->type = "push";
                    $newSMS->message = $msg;
                    $sent_to_login_id = Login::where([
                        'user_id' => $admitted_student->id,
                        'user_type' => "student",
                    ])->first(['id']);
//                dd($admitted_student);
                    $newSMS->sms_to_id = $sent_to_login_id->id;
                    if (!SentSMS::where([
                        'sms_to_id'=> $newSMS->sms_to_id,
                        'message'  => $newSMS->message
                    ])->exists()) {
                        $newSMS->save();
                        $login = Login::where([
                            'user_type' => "parent",
                            "user_id" => $admitted_student->parent_id
                        ])->first(['id']);
                        $fcm_devices = FCMDevice::where([
                            'login_id' => $login->id,
                            'status' => 1
                        ])->get(['registration_id']);
                        if ($fcm_devices->count() > 0) {
                            $details_new = [
                                'to' => [],
                                'title' => "Notification",
                                'body' => $details['body']
                            ];
                            $device_to = [];
                            foreach ($fcm_devices as $device) {
                                $device_to[] = $device->registration_id;
                            }
                            $details_new['to'] = $device_to;
                            PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                        }
//                dd('aa');
                    }

                }
            }
            if (in_array('sms', $request->type)) {
                try {
                    $sms_setting = SMSSettings::first(['status']);
                    $sms_status = $sms_setting->status;
                } catch (\Exception $exception) {
                    return redirect()->back()->with('error', 'SMS is not activated');
                }

//            dd('sms');
                try {
                    $sms_setting = SMSSettings::first(['status']);
                    $sms_status = $sms_setting->status;
                } catch (\Exception $exception) {
                    return redirect()->back()->with('error', 'SMS is not activated');
                }
                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "phone");
//            dd($details);
                if ($details['toSMS'] <> null) {
                    if (Auth::user()->user_type == "super_admin") {
                        $user_from = "Administrator";
                    } else {
                        $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                    }
                    $newSMS = new SentSMS;
//            dd($details);
                    $newSMS->sms_from_id = Auth::id();
                    $newSMS->sms_from = $user_from;
                    $newSMS->sms_to = $details['toSMS'];
                    $newSMS->type = "Custom SMS";
                    $newSMS->message = $msg;
                    $sent_to_login_id = Login::where([
                        'user_id' => $admitted_student->id,
                        'user_type' => "student",
                    ])->first(['id']);
                    $newSMS->sms_to_id = $sent_to_login_id->id;
                    if (!SentSMS::where([
                        'sms_to_id'=> $newSMS->sms_to_id,
                        'message'  => $newSMS->message
                    ])->exists()) {
                        $newSMS->save();

                        if ($sms_status == 1) {
                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                        }
                    }
                }

            }
            if (in_array('email', $request->type)) {
//            dd('email');
                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "email");
                if (Auth::user()->user_type == "super_admin") {
                    $user_from = "Administrator";
                } else {
                    $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "email");
                }
                if ($user_from <> null) {
                    $newEmail = new SentMail();
//            dd($details);
                    $newEmail->email_from_id = Auth::id();
                    $newEmail->email_from = $user_from;
                    $newEmail->email_to = $details['toEmail'];
                    $newEmail->type = "Custom Email";
                    $newEmail->subject = $msg;
                    $newEmail->message = $msg;
                    $sent_to_login_id = Login::where([
                        'user_id' => $admitted_student->id,
                        'user_type' => "student",
                    ])->first(['id']);
                    $newEmail->email_to_id = $sent_to_login_id->id;
                    $newEmail->save();

                }
            }
        }

        return redirect()->back()->with('success', "Notification send");
    }

    public function sendNotificationSection(Request $request){
//        dd($request->all());
        foreach ($request->section as $sec){
            $section_std    =   MyHelper::allUsers('students_min',$this->currentSessionId,null,$sec);
//            dd($section_std['details']);
            foreach ($section_std['details'] as $std){
//                dd($std);

                $admitted_student = AdmittedStudent::findOrFail($std['id'], ['parent_id', 'id']);
//        dd($loginId);
                $type = $request->notification;
                $allInvoicesCount = 0;
                $allInvoicesTotal = 0;
                if ($type == "overdue") {
                    $allInvoicesCount = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => "student",
                            'fi.type_id' => $std['id'],
                            'ff.acc_session_id' => $this->currentSessionId,
                        ])
                        ->whereDate('fi.due_date', '<', Carbon::now())
                        ->orderBy('ff.invoice_date', "DESC")
                        ->count();
                    $allInvoicesTotal = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => "student",
                            'fi.type_id' => $std['id'],
                            'ff.acc_session_id' => $this->currentSessionId,
                        ])
                        ->whereDate('fi.due_date', '<', Carbon::now())
                        ->orderBy('ff.invoice_date', "DESC")
                        ->sum('tot_amount');
                }
                elseif ($type == "due") {
                    $dueInDays = $request->duedays;
                    $dueInDate = Carbon::now()->addDays($dueInDays);
//            dd($dueInDate);
                    $allInvoicesCount = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => "student",
                            'fi.type_id' => $std['id'],
                            'ff.acc_session_id' => $this->currentSessionId,
                        ])
                        ->whereDate('fi.due_date', '=', $dueInDate)
                        ->orderBy('ff.invoice_date', "DESC")
                        ->count();
                    $allInvoicesTotal = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => "student",
                            'fi.type_id' => $std['id'],
                            'ff.acc_session_id' => $this->currentSessionId,
                        ])
                        ->whereDate('fi.due_date', '=', $dueInDate)
                        ->orderBy('ff.invoice_date', "DESC")
                        ->sum('tot_amount');
//            dd($dueInDays,$allInvoicesCount,$allInvoicesTotal);
                }
                else {
                }
                $details = [];
                $msg = "You have $allInvoicesCount $type invoice(s) amount Rs. $allInvoicesTotal date".Carbon::now()->format('d-m-Y');
                if ($allInvoicesCount>0) {
                    $details['body'] = $msg;
                    if (in_array('push', $request->type)) {
//            dd($details);
                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "phone");
//            dd($details);
                        if ($details['toSMS'] <> null) {
//                dd($details['toSMS']);
                            if (Auth::user()->user_type == "super_admin") {
                                $user_from = "super_admin";
                            } else {
                                $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                            }
//                dd($details);
                            $newSMS = new SentSMS;
//                dd($details);
                            $newSMS->sms_from_id = Auth::id();
                            $newSMS->sms_from = $user_from;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            $newSMS->message = $msg;
                            $sent_to_login_id = Login::where([
                                'user_id' => $admitted_student->id,
                                'user_type' => "student",
                            ])->first(['id']);
//                dd($admitted_student);
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                $login = Login::where([
                                    'user_type' => "parent",
                                    "user_id" => $admitted_student->parent_id
                                ])->first(['id']);
                                $fcm_devices = FCMDevice::where([
                                    'login_id' => $login->id,
                                    'status' => 1
                                ])->get(['registration_id']);
                                if ($fcm_devices->count() > 0) {
                                    $details_new = [
                                        'to' => [],
                                        'title' => "Notification",
                                        'body' => $details['body']
                                    ];
                                    $device_to = [];
                                    foreach ($fcm_devices as $device) {
                                        $device_to[] = $device->registration_id;
                                    }
                                    $details_new['to'] = $device_to;
                                    PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                                }
//                dd('aa');
                            }

                        }
                    }
                    if (in_array('sms', $request->type)) {
                        try {
                            $sms_setting = SMSSettings::first(['status']);
                            $sms_status = $sms_setting->status;
                        } catch (\Exception $exception) {
                            return redirect()->back()->with('error', 'SMS is not activated');
                        }

//            dd('sms');
                        try {
                            $sms_setting = SMSSettings::first(['status']);
                            $sms_status = $sms_setting->status;
                        } catch (\Exception $exception) {
                            return redirect()->back()->with('error', 'SMS is not activated');
                        }
                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "phone");
//            dd($details);
                        if ($details['toSMS'] <> null) {
                            if (Auth::user()->user_type == "super_admin") {
                                $user_from = "super_admin";
                            } else {
                                $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                            }
                            $newSMS = new SentSMS;
//            dd($details);
                            $newSMS->sms_from_id = Auth::id();
                            $newSMS->sms_from = $user_from;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "Custom SMS";
                            $newSMS->message = $msg;
                            $sent_to_login_id = Login::where([
                                'user_id' => $admitted_student->id,
                                'user_type' => "student",
                            ])->first(['id']);
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();

                                if ($sms_status == 1) {
                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                }
                            }
                        }

                    }
                    if (in_array('email', $request->type)) {
//            dd('email');
                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "email");
                        if (Auth::user()->user_type == "super_admin") {
                            $user_from = "super_admin";
                        } else {
                            $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "email");
                        }
                        if ($user_from <> null) {
                            $newEmail = new SentMail();
//            dd($details);
                            $newEmail->email_from_id = Auth::id();
                            $newEmail->email_from = $user_from;
                            $newEmail->email_to = $details['toEmail'];
                            $newEmail->type = "Custom Email";
                            $newEmail->subject = $msg;
                            $newEmail->message = $msg;
                            $sent_to_login_id = Login::where([
                                'user_id' => $admitted_student->id,
                                'user_type' => "student",
                            ])->first(['id']);
                            $newEmail->email_to_id = $sent_to_login_id->id;
                            $newEmail->save();

                        }
                    }
                }
            }
        }
        return redirect()->back()->with('success', "Notification send");
    }

    public function smsLogsSingle(){
        $allSentSMS  =   SentSMS::where([
            'status'    =>  'active',
            'sms_to_id' => Auth::id()
        ])
            ->orderBy('created_at', 'DESC')
            ->select('id','sms_from as from','created_at','sms_to as to','type','message as msg','created_at','sms_from_id as from_id')
            ->get();
      //  dd($allSentSMS);
        $allSentEmails  =   SentMail::where([
            'mail_id'   =>  null,
            'status'    =>  'active',
            'email_to_id' => Auth::id()
        ])
            ->orderBy('created_at', 'DESC')
            ->select('id','email_from as from','created_at','email_to as to','type','subject as msg','message','attachment','created_at','email_from_id as from_id')
            ->get();
        //  dd($allSentSMS->toArray(),$allSentEmails->toArray());

        $allSMS = $allSentEmails->concat($allSentSMS);
//        dd((object)$allSMS);
//        dd($this->paginate(collect($allSMS)));
        $allSMS->all();

        foreach ($allSMS as $key=>$SMS){
            $login = Login::where(['id' => $SMS->from_id])->first();
            $photo = MyHelper::singleUserDetail($login->user_id, $login->user_type);
            $allSMS[$key]->user_type = $login->user_type;
            $allSMS[$key]->user_id = $login->user_id;
            if($login->user_id!=null){
                $allSMS[$key]->image = $photo['photo_thumbnail'];
            }
        }
//dd($allSMS);
        $allSMS =   $this->paginate(collect($allSMS)->sortByDesc('created_at'), 10);
        $sorted = $allSMS;
        $sorted->values()->all();
      //  dd($sorted->toArray());

        return view("messaging.msgng_sms_log_new1_single", compact('allSMS','sorted'));

    }

    public function searchSmsEmailPush(Request $request){
        dd('aaaaaaa');
    }

    public function BirthdayNotification(){
        $staff_category = UserType::where(['user_type' => 'staff'])->get();
        $teacher_category = UserType::where(['user_type' => 'teacher'])->get();

        foreach ($teacher_category as $key_cat=>$cat){
            $allteacher = Teacher::join('logins','logins.user_id','teachers.id')
                ->where([
                    'teachers.user_type_id' => $cat->id,
                    'logins.status'         => 'active',
                    'logins.user_type'      => 'teacher',
                ])
                ->get(['teachers.id','logins.id as log_id']);
            $BirthdayNotificationTeacher = BirthdayNotificationUser::join('birthday_notifications as bn','bn.id','birthday_notification_users.bir_noti_id')
                ->where([
                    'bn.type' => "category",
                    'bn.type_id' => $cat->id,
                ])->first(['bn.type_id']);
            foreach ($allteacher as $key_tea=>$tea){
                $teacher = MyHelper::singleUserDetail($tea->id,'teacher');
                $allteacher[$key_tea]->tea = $teacher;
            }
            $teacher_category[$key_cat]->teacher = $allteacher;
            if($BirthdayNotificationTeacher <> null){
                $teacher_category[$key_cat]->category = $BirthdayNotificationTeacher->type_id;
            }
        }

        foreach ($staff_category   as $key_cat=>$cat){
            $allstaff = DynamicFieldUser::join('logins','logins.user_id','dynamic_field_users.id')
                ->where([
                    'dynamic_field_users.user_type_id' => $cat->id,
                    'dynamic_field_users.deleted_at'   => null,
                    'logins.status' => 'active',
                    'logins.user_type' => 'staff',
                ])->get(['dynamic_field_users.id','dynamic_field_users.deleted_at','logins.id as log_id']);

            foreach ($allstaff as $key_sta=>$sta){
                $staff = MyHelper::singleUserDetail($sta->id,'staff');
                $allstaff[$key_sta]->sta = $staff;
            }
            $staff_category[$key_cat]->staff = $allstaff;
        }

        $student = BirthdayNotification::where(['type' => "student"])->first();
        $teacherr = BirthdayNotification::where(['type' => "category",])->get();

//        dd($teacher_category);

        return view('messaging.birthday_notification',[
            'staff_category'   =>  $staff_category,
            'teacher_category' =>  $teacher_category,
            'student'          =>  $student,
            'teacherr'          =>  $teacherr,
        ]);
    }

    public function SaveStudentBirthdayNotification(Request $request){
       // dd($request->all());
            $student = BirthdayNotification::where([
                'type' => "student",
            ])->first();
            if (!$student) {
                $newBirthdayNotification = new BirthdayNotification;
                $newBirthdayNotification->type = "student";
                $newBirthdayNotification->self = $request->self;
                $newBirthdayNotification->parent = $request->parent;
                $newBirthdayNotification->class_teacher = $request->cls_teacher;
                $newBirthdayNotification->alt_teacher = $request->alt_teacher;
                $newBirthdayNotification->status = $request->status;
                $newBirthdayNotification->save();
            }
            else{
                $newBirthdayNotification = BirthdayNotification::findOrFail($student->id);
                $newBirthdayNotification->type = "student";
                $newBirthdayNotification->self = $request->self;
                $newBirthdayNotification->parent = $request->parent;
                $newBirthdayNotification->class_teacher = $request->cls_teacher;
                $newBirthdayNotification->alt_teacher = $request->alt_teacher;
                $newBirthdayNotification->status = $request->status;
                $newBirthdayNotification->update();
            }
            if($request->staffs <> null) {
                foreach ($request->staffs as $sta) {
                    $login = Login::where(['unique_id' => $sta])->first();

                    if (!BirthdayNotificationUser::where([
                        'bir_noti_id' => $newBirthdayNotification->id,
                        'login_id' => $login->id,
                    ])->exists()) {
                        $newBirthdayNotificationUser = new BirthdayNotificationUser;
                        $newBirthdayNotificationUser->bir_noti_id = $newBirthdayNotification->id;
                        $newBirthdayNotificationUser->login_id = $login->id;
                        $newBirthdayNotificationUser->save();
                    }
                }
            }

        return redirect()->back()->with([
            'success' => 'Saved Successfully',
        ]);
    }

    public function SaveTeacherBirthdayNotification(Request $request){
//        dd($request->all());
        foreach ($request->self_tea as $key => $self_tea) {
            //   dd($self_tea);
            $teacher = BirthdayNotification::where([
                'type' => "category",
                'type_id' => $key,
            ])->first();
            if (!$teacher) {
                $newBirthdayNotification = new BirthdayNotification;
                $newBirthdayNotification->type = "category";
                $newBirthdayNotification->type_id = $key;
                $newBirthdayNotification->self = $self_tea;
                foreach ($request->status as $key_stat => $status) {
                    if($key == $key_stat) {
                        $newBirthdayNotification->status = $status;
                    }
                }
                $newBirthdayNotification->save();
            } else {
                $newBirthdayNotification = BirthdayNotification::findOrFail($teacher->id);
                $newBirthdayNotification->self    = $self_tea;
                foreach ($request->status as $key_stat => $status) {
                    if($key == $key_stat) {
                        $newBirthdayNotification->status = $status;
                    }
                }
                $newBirthdayNotification->update();

            }
            if ($request->staffs <> null) {
//                dd($request->staffs);
                foreach ($request->staffs as $key_sta => $sta) {
//                    dd($sta);
                    foreach ($sta as $st) {
//                        dd($st);
                        $login = Login::where(['unique_id' => $st])->first();
                        $BirthdayNotification = BirthdayNotification::where(['type' => 'category', 'type_id' => $key_sta])->first();
//                        dd();
                        if ($BirthdayNotification) {
                            if (!BirthdayNotificationUser::where([
                                'bir_noti_id' => $BirthdayNotification->id,
                                'login_id' => $login->id,
                            ])->exists()) {
                                $newBirthdayNotificationUser = new BirthdayNotificationUser;
                                $newBirthdayNotificationUser->bir_noti_id = $BirthdayNotification->id;
                                $newBirthdayNotificationUser->login_id = $login->id;
                                $newBirthdayNotificationUser->save();
                            }
                            else{

                            }
                        }
                    }
                }
            }
        }

        return redirect()->back()->with([
            'success' => 'Saved Successfully',
        ]);
    }

    public function SaveStaffBirthdayNotification(Request $request){
       // dd($request->all());
        foreach ($request->self_sta as $key => $self_sta) {
            //   dd($self_sta);
            $teacher = BirthdayNotification::where([
                'type' => "category",
                'type_id' => $key,
            ])->first();
            if (!$teacher) {
                $newBirthdayNotification = new BirthdayNotification;
                $newBirthdayNotification->type = "category";
                $newBirthdayNotification->type_id = $key;
                $newBirthdayNotification->self = $self_sta;
                foreach ($request->status as $key_stat => $status) {
                    if($key == $key_stat) {
                        $newBirthdayNotification->status = $status;
                    }
                }
                $newBirthdayNotification->save();
            } else {
                $newBirthdayNotification = BirthdayNotification::findOrFail($teacher->id);
                $newBirthdayNotification->self    = $self_sta;
                foreach ($request->status as $key_stat => $status) {
                    if($key == $key_stat) {
                        $newBirthdayNotification->status = $status;
                    }
                }
                $newBirthdayNotification->update();

            }
            if ($request->staffs <> null) {
                foreach ($request->staffs as $key_sta => $sta) {
                    foreach ($sta as $st) {
                        $login = Login::where(['unique_id' => $st])->first();
                        $BirthdayNotification = BirthdayNotification::where(['type' => 'category', 'type_id' => $key_sta])->first();

                        if ($BirthdayNotification) {
                            if (!BirthdayNotificationUser::where([
                                'bir_noti_id' => $BirthdayNotification->id,
                                'login_id' => $login->id,
                            ])->exists()) {
                                $newBirthdayNotificationUser = new BirthdayNotificationUser;
                                $newBirthdayNotificationUser->bir_noti_id = $BirthdayNotification->id;
                                $newBirthdayNotificationUser->login_id = $login->id;
                                $newBirthdayNotificationUser->save();
                            }
                            else{

                            }
                        }
                    }
                }
            }
        }

        return redirect()->back()->with([
            'success' => 'Saved Successfully',
        ]);
    }

    public function SendBirthdayNotification(){
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;
        $today_month_day    =   Carbon::now()->format('m-d');

        $staffGroupTypeID =   GroupType::where('group_type','staff')->first();
        $staffDobId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$staffGroupTypeID->id)
            ->where('df.field_id','staff_dob')
            ->select('df.id')
            ->first();
        $staff_users  =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfud.user_id','=','dfu.id')
            ->where([
                'dfu.deleted_at' =>  null,
                'dfud.deleted_at' =>  null,
                'dfud.dynamic_field_id'   =>  $staffDobId->id
            ])
            ->where('dfud.value','LIKE','%'.$today_month_day)
            ->get(['dfud.user_id','dfu.user_type_id']);
  //dd($staff_users);

        $staff_category = [];
        foreach ($staff_users as $key=>$usr){
            $userTypestaff = UserType::where(['id' => $usr->user_type_id])->first();
            if ($userTypestaff) {
                $usr = (object)MyHelper::singleUserDetail($usr->user_id, "staff");
                $staff_users[$key]->name = $usr->first_name . " " . $usr->last_name;
                $staff_users[$key]->type = "teacher";
                $staff_users[$key]->photo = $usr->photo_thumbnail;
                $staff_category[$key] = $userTypestaff->id;
            }
        }

        $all_category_staff = UserType::whereIn('id' , $staff_category)->get();

        foreach ($all_category_staff as $key_cat=>$cat_staff){
            $staff_user    =   DB::table('dynamic_field_users as dfu')
                ->join('dynamic_field_user_datas as dfud','dfud.user_id','=','dfu.id')
                ->where([
                    'dfu.deleted_at' =>  null,
                    'dfud.deleted_at' =>  null,
                    'dfu.user_type_id' =>  $cat_staff->id,
                    'dfud.dynamic_field_id'   =>  $staffDobId->id
                ])
                ->where('dfud.value','LIKE','%'.$today_month_day)
                ->get(['dfud.user_id','dfu.user_type_id']);

            $all_category_staff[$key_cat]->staffs = $staff_user->toArray();
        }
      //  dd($all_category_staff);
        $staffs = BirthdayNotification::where(['type' => "category"])
            ->whereIn('type_id' , $staff_category)
            ->get();
        foreach ($staffs as $staff){
            if($staff->status == "enable") {
                $BirthdayNotificationUsersStaff = BirthdayNotificationUser::where(['bir_noti_id' => $staff->id])->get();
                //  dd($BirthdayNotificationUsersTea);
                foreach ($BirthdayNotificationUsersStaff as $user) {
                    $sent_to_login_id = Login::where([
                        'id' => $user->login_id,
                    ])->first();

                    if ($sent_to_login_id <> null) {
                        $details['toSMS'] = MyHelper::getUserContactDetail($sent_to_login_id->user_type, $sent_to_login_id->user_id, "phone");
                        if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            $message = [];
                            $messages = [];

                            foreach ($all_category_staff as $key_se => $all_cat) {
                                foreach ($all_cat->staffs as $key_std => $tea_cat) {
                                    $tea_dea = MyHelper::singleUserDetail($tea_cat->user_id, 'staff');
                                    $message[$key_std] = $tea_dea['staff_full_name'];
                                }
                                $messages[$key_se] = $message;
                            }
                            //dd($messages);
                            $today_birthday = [];
                            foreach ($messages as $msg) {
                                $today_birthday[] = implode("<br>", $msg);
                            }
                            $birthdays = implode("<br>", $today_birthday);

                            // dd($birthdays);
                            $newSMS->message = '<h3>' . "Todays Birthday" . '</h3>' . " " . Carbon::now()->format('d M, Y') . "<br>" . "<br>" . $birthdays;
                            $newSMS->sms_from_id = Auth::id();
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            $newSMS->module = "communication";
                            $newSMS->sub_module = "birthday";
                            /*$newSMS->sub_module_id = $newEvent->id;*/
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($newSMS->type == "push") {
                                    $login = Login::where([
                                        'user_type' => $sent_to_login_id->user_type,
                                        "user_id" => $sent_to_login_id->user_id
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
                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                    }
                                } else {
                                }
                            }
                        }
                    }
                }

                foreach ($all_category_staff as $all_cat) {
                    foreach ($all_cat->staffs as $tea_cat) {
                        if ($staff->self == 1 && $tea_cat->user_type_id == $staff->type_id) {
                            $std_dea = MyHelper::singleUserDetail($tea_cat->user_id, 'staff');
                            $details['toSMS'] = MyHelper::getUserContactDetail("staff", $tea_cat->user_id, "phone");
                            if ($details['toSMS'] <> null) {
                                $newSMS = new SentSMS;
                                $newSMS->sms_from = $this->smsFrom;;
                                $newSMS->sms_to = $details['toSMS'];
                                $newSMS->type = "push";
                                $newSMS->message = '<b>' . "Happy Birthday!" . '</b>' . '<br>' . '<br>' . 'Dear' . ' ' . '<b>' . $std_dea['first_name'] . '</b>' . ',' . '<br>' . '<br>' . 'On behalf of our' . ' ' . '<b>' . $objSettings->inst_name . '</b>' . ',' . ' ' . 'we want to wish you a' . '<br>' . '<br>' . '<b>' . "Happy Birthday!" . '</b>' . '<br>' . '<br>' . "We hope this year brings you joy, happiness and many smiles" . '<br>' . '<br>' . 'Have a wonderful day ahead' . '<br>' . '<br>';
                                $newSMS->sms_from_id = Auth::id();
                                $sent_to_login_id = Login::where([
                                    'user_id' => $tea_cat->user_id,
                                    'user_type' => "staff",
                                ])->first(['id']);
                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                $newSMS->module = "communication";
                                $newSMS->sub_module = "birthday";
                                /*$newSMS->sub_module_id = $newEvent->id;*/
                                if (!SentSMS::where([
                                    'sms_to_id'=> $newSMS->sms_to_id,
                                    'message'  => $newSMS->message
                                ])->exists()) {
                                    $newSMS->save();
                                    if ($newSMS->type == "push") {
                                        $login = Login::where([
                                            'user_type' => "staff",
                                            "user_id" => $tea_cat->user_id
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
                                            PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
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
      //    dd('teaaaaa');

        $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
        $teacherDobId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_dob')
            ->select('df.id')
            ->first();
        $tea_users  =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'tea.deleted_at' =>  null,
                'ti.deleted_at' =>  null,
                'ti.dynamic_field_id'   =>  $teacherDobId->id
            ])
            ->where('ti.value','LIKE','%'.$today_month_day)
            ->get(['ti.teacher_id','tea.user_type_id']);
//  dd($tea_users);

        $teacher_category = [];
        foreach ($tea_users as $key=>$usr){
            $userType = UserType::where(['id' => $usr->user_type_id])->first();
            if ($userType) {
                $usr = (object)MyHelper::singleUserDetail($usr->teacher_id, "teacher");
                $tea_users[$key]->name = $usr->first_name . " " . $usr->last_name;
                $tea_users[$key]->type = "teacher";
                $tea_users[$key]->photo = $usr->photo_thumbnail;
                $teacher_category[$key] = $userType->id;
            }
        }

        $all_category = UserType::whereIn('id' , $teacher_category)->get();

        foreach ($all_category as $key_cat=>$cat_tea){
            $tea_user    =   DB::table('teachers as tea')
                ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
                ->where([
                    'tea.deleted_at' =>  null,
                    'tea.user_type_id' =>  $cat_tea->id,
                    'ti.deleted_at' =>  null,
                    'ti.dynamic_field_id'   =>  $teacherDobId->id
                ])
                ->where('ti.value','LIKE','%'.$today_month_day)
                ->get(['ti.teacher_id','tea.user_type_id']);

            $all_category[$key_cat]->teachers = $tea_user->toArray();
        }
        $teacher = BirthdayNotification::where(['type' => "category"])
            ->whereIn('type_id' , $teacher_category)
            ->get();
        //dd($teacher);
        foreach ($teacher as $tea){
            if($tea->status == "enable") {
                $BirthdayNotificationUsersTea = BirthdayNotificationUser::where(['bir_noti_id' => $tea->id])->get();
                //  dd($BirthdayNotificationUsersTea);
                foreach ($BirthdayNotificationUsersTea as $user) {
                    $sent_to_login_id = Login::where([
                        'id' => $user->login_id,
                    ])->first();

                        if ($sent_to_login_id <> null) {
                            $details['toSMS'] = MyHelper::getUserContactDetail($sent_to_login_id->user_type, $sent_to_login_id->user_id, "phone");
                            if ($details['toSMS'] <> null) {
                                $newSMS = new SentSMS;
                                $newSMS->sms_from = $this->smsFrom;;
                                $newSMS->sms_to = $details['toSMS'];
                                $newSMS->type = "push";
                                $message = [];
                                $messages = [];

                                foreach ($all_category as $key_se => $all_cat) {
                                    foreach ($all_cat->teachers as $key_std => $tea_cat) {
                                        $tea_dea = MyHelper::singleUserDetail($tea_cat->teacher_id, 'teacher');
                                        $message[$key_std] = $tea_dea['tea_full_name'];
                                    }
                                    $messages[$key_se] = $message;
                                }

                                //dd($messages);
                                $today_birthday = [];
                                foreach ($messages as $msg) {
                                    $today_birthday[] = implode("<br>", $msg);
                                }
                                $birthdays = implode("<br>", $today_birthday);

                                // dd($birthdays);
                                $newSMS->message = '<h3>' . "Todays Birthday" . '</h3>' . " " . Carbon::now()->format('d M, Y') . "<br>" . "<br>" . $birthdays;
                                $newSMS->sms_from_id = Auth::id();
                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                $newSMS->module = "communication";
                                $newSMS->sub_module = "birthday";
                                /*$newSMS->sub_module_id = $newEvent->id;*/
                                if (!SentSMS::where([
                                    'sms_to_id'=> $newSMS->sms_to_id,
                                    'message'  => $newSMS->message
                                ])->exists()) {
                                    $newSMS->save();
                                    if ($newSMS->type == "push") {
                                        $login = Login::where([
                                            'user_type' => $sent_to_login_id->user_type,
                                            "user_id" => $sent_to_login_id->user_id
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
                                            PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                        }
                                    } else {
                                    }
                                }
                            }
                        }

                }

                foreach ($all_category as $all_cat) {
                    foreach ($all_cat->teachers as $tea_cat) {
                        if ($tea->self == 1 && $tea_cat->user_type_id == $tea->type_id) {
                            $std_dea = MyHelper::singleUserDetail($tea_cat->teacher_id, 'teacher');
                            $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $tea_cat->teacher_id, "phone");
                            if ($details['toSMS'] <> null) {
                                $newSMS = new SentSMS;
                                $newSMS->sms_from = $this->smsFrom;;
                                $newSMS->sms_to = $details['toSMS'];
                                $newSMS->type = "push";
                                $newSMS->message = '<b>' . "Happy Birthday!" . '</b>' . '<br>' . '<br>' . 'Dear' . ' ' . '<b>' . $std_dea['first_name'] . '</b>' . ',' . '<br>' . '<br>' . 'On behalf of our' . ' ' . '<b>' . $objSettings->inst_name . '</b>' . ',' . ' ' . 'we want to wish you a' . '<br>' . '<br>' . '<b>' . "Happy Birthday!" . '</b>' . '<br>' . '<br>' . "We hope this year brings you joy, happiness and many smiles" . '<br>' . '<br>' . 'Have a wonderful day ahead' . '<br>' . '<br>';
                                $newSMS->sms_from_id = Auth::id();
                                $sent_to_login_id = Login::where([
                                    'user_id' => $tea_cat->teacher_id,
                                    'user_type' => "teacher",
                                ])->first(['id']);
                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                $newSMS->module = "communication";
                                $newSMS->sub_module = "birthday";
                                /*$newSMS->sub_module_id = $newEvent->id;*/
                                if (!SentSMS::where([
                                    'sms_to_id'=> $newSMS->sms_to_id,
                                    'message'  => $newSMS->message
                                ])->exists()) {
                                    $newSMS->save();
                                    if ($newSMS->type == "push") {
                                        $login = Login::where([
                                            'user_type' => "teacher",
                                            "user_id" => $tea_cat->teacher_id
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
                                            PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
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
       // dd('teaaaaa');

        $studentGroupTypeID   =   GroupType::where('group_type', 'student')->first();
        $studentDobId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_dob')
            ->select('df.id')
            ->first();
//        dd($studentDobId->id);
        $std_users  =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as admStd','ass.student_id','=','admStd.id')
            ->join('student_inserts as si','admStd.id','=','si.student_id')
            ->where([
                'ass.deleted_at' =>  null,
                'admStd.deleted_at' =>  null,
                'si.deleted_at' =>  null,
                'si.dynamic_field_id'   =>  $studentDobId->id,
                'ass.session_id'    =>  MyHelper::currentSessionId()
            ])
            ->where('si.value','LIKE','%'.$today_month_day)
            ->get(['si.student_id','ass.section_id']);
      //  dd($std_users);
        $section_id = [];
        foreach ($std_users as $key=>$usr){
            $section = \App\models\Section::where(['id' => $usr->section_id])->first();
            //dd($section->id);
            $usr   =   (object)MyHelper::singleUserDetail($usr->student_id,"student");
            $std_users[$key]->name  =   $usr->first_name." ".$usr->last_name;
            $std_users[$key]->type  =   "student";
            $std_users[$key]->photo  =   $usr->photo_thumbnail;
            $section_id[$key] =   $section->id;
        }
        $all_section = \App\models\Section::whereIn('id' , $section_id)->get();
    //    dd($section);
        foreach ($all_section as $key_sec=>$sec){
            $user    =   DB::table('academic_student_sessions as ass')
                ->join('admitted_students as admStd','ass.student_id','=','admStd.id')
                ->join('student_inserts as si','admStd.id','=','si.student_id')
                ->where([
                    'ass.deleted_at' =>  null,
                    'admStd.deleted_at' =>  null,
                    'si.deleted_at' =>  null,
                    'si.dynamic_field_id'   =>  $studentDobId->id,
                    'ass.section_id'   =>  $sec->id,
                    'ass.session_id'    =>  MyHelper::currentSessionId()
                ])
                ->where('si.value','LIKE','%'.$today_month_day)
                ->get(['si.student_id','admStd.parent_id','ass.section_id']);

            $all_section[$key_sec]->students = $user->toArray();
        }

        $student = BirthdayNotification::where(['type' => "student",])->first();

        $BirthdayNotificationUsers = BirthdayNotificationUser::where(['bir_noti_id' => $student->id])->get();

       // dd($all_section);
        if($student->status == "enable") {
            if ($student->self == 1) {
                foreach ($all_section as $secc) {
                    foreach ($secc->students as $std) {
                        $std_dea = MyHelper::singleUserDetail($std->student_id, 'student');
                        $details['toSMS'] = MyHelper::getUserContactDetail("student", $std->student_id, "phone");
                        if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            $newSMS->message = '<h3>' . '<b>' . "Happy Birthday!" . '</b>' . '</h3>' . '<br>' . '<br>' . 'Dear' . ' ' . '<b>' . $std_dea['first_name'] . '</b>' . ',' . '<br>' . '<br>' . 'On behalf of our' . ' ' . '<b>' . $objSettings->inst_name . '</b>' . ',' . ' ' . 'we want to wish you a very' . '<br>' . '<br>' . '<b>' . "Happy Birthday!" . '</b>' . '<br>' . '<br>' . "We hope this year brings you joy, happiness and many smiles." . '<br>' . '<br>' . 'Have a wonderful day ahead.' . '<br>' . '<br>';
                            $newSMS->sms_from_id = Auth::id();
                            $sent_to_login_id = Login::where([
                                'user_id' => $std->student_id,
                                'user_type' => "student",
                            ])->first(['id']);
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            $newSMS->module = "communication";
                            $newSMS->sub_module = "birthday";
                            /*$newSMS->sub_module_id = $newEvent->id;*/
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($newSMS->type == "push") {
                                    $login = Login::where([
                                        'user_type' => "student",
                                        "user_id" => $std->student_id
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
                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                    }
                                } else {
                                }
                            }
                        }
                    }
                }
            }
            if ($student->parent == 1) {
                foreach ($all_section as $secc) {
                    foreach ($secc->students as $std) {
                        $std_dea = MyHelper::singleUserDetail($std->student_id, 'student');
                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $std->parent_id, "phone");
                        if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            $newSMS->message = '<b>' . "Happy Birthday!" . '</b>' . '<br>' . '<br>' . 'Dear' . ' ' . '<b>' . $std_dea['first_name'] . '</b>' . ',' . '<br>' . '<br>' . 'On behalf of our' . ' ' . '<b>' . $objSettings->inst_name . '</b>' . ',' . ' ' . 'we want to wish you a very' . '<br>' . '<br>' . '<b>' . "Happy Birthday!" . '</b>' . '<br>' . '<br>' . "We hope this year brings you joy, happiness and many smiles." . '<br>' . '<br>' . 'Have a wonderful day ahead.' . '<br>' . '<br>';
                            $newSMS->sms_from_id = Auth::id();
                            $sent_to_login_id = Login::where([
                                'user_id' => $std->parent_id,
                                'user_type' => "parent",
                            ])->first(['id']);
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            $newSMS->module = "communication";
                            $newSMS->sub_module = "birthday";
                            /*$newSMS->sub_module_id = $newEvent->id;*/
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($newSMS->type == "push") {
                                    $login = Login::where([
                                        'user_type' => "parent",
                                        "user_id" => $std->parent_id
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
                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                    }
                                } else {
                                }
                            }
                        }
                    }
                }
            }
            if ($student->class_teacher == 1) {
                foreach ($all_section as $secc) {
                    $cls_teacher = SessionSection::where([
                        'acc_session_id' => MyHelper::currentSessionId(),
                        'section_id' => $secc->id,
                    ])->first();
                    $sent_to_login_id = Login::where([
                        'id' => $cls_teacher->section_teacher,
                        'user_type' => "teacher",
                    ])->first();

                    if ($sent_to_login_id <> null) {
                        $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $sent_to_login_id->user_id, "phone");
                        if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            $message = [];
                            foreach ($secc->students as $key_std => $std) {
                                $std_dea = MyHelper::singleUserDetail($std->student_id, 'student');
                                $message[$key_std] = $std_dea['std_full_name'] . ' ' . $std_dea['class_section'];
                            }
                            $today_birthday = implode("<br>", $message);
                            // dd($today_birthday);
                            $newSMS->message = '<h3>' . "Todays Birthday" . '</h3>' . " " . Carbon::now()->format('d M, Y') . "<br>" . "<br>" . $today_birthday;
                            $newSMS->sms_from_id = Auth::id();
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            $newSMS->module = "communication";
                            $newSMS->sub_module = "birthday";
                            /*$newSMS->sub_module_id = $newEvent->id;*/
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($newSMS->type == "push") {
                                    $login = Login::where([
                                        'user_type' => "teacher",
                                        "user_id" => $sent_to_login_id->user_id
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
                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                    }
                                } else {
                                }
                            }
                        }
                    }
                }
            }
            if ($student->alt_teacher == 1) {
                foreach ($all_section as $secc) {
                    $cls_teacher = SessionSection::where([
                        'acc_session_id' => MyHelper::currentSessionId(),
                        'section_id' => $secc->id,
                    ])->first();
                    $sent_to_login_id = Login::where([
                        'id' => $cls_teacher->alt_tea_id,
                        'user_type' => "teacher",
                    ])->first(['id', 'user_id']);
                    $std_dea = MyHelper::singleUserDetail($std->student_id, 'student');
                    if ($sent_to_login_id <> null) {
                        $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $sent_to_login_id->user_id, "phone");
                        if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            $message = [];
                            foreach ($secc->students as $key_std => $std) {
                                $std_dea = MyHelper::singleUserDetail($std->student_id, 'student');
                                $message[$key_std] = $std_dea['std_full_name'] . ' ' . $std_dea['class_section'];
                            }
                            $today_birthday = implode("<br>", $message);
                            // dd($today_birthday);
                            $newSMS->message = '<h3>' . "Todays Birthday" . '</h3>' . " " . Carbon::now()->format('d M, Y') . "<br>" . "<br>" . $today_birthday;
                            $newSMS->sms_from_id = Auth::id();
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            $newSMS->module = "communication";
                            $newSMS->sub_module = "birthday";
                            /*$newSMS->sub_module_id = $newEvent->id;*/
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($newSMS->type == "push") {
                                    $login = Login::where([
                                        'user_type' => "teacher",
                                        "user_id" => $sent_to_login_id->user_id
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
                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                    }
                                } else {
                                }
                            }
                        }
                    }
                }
            }
            foreach ($BirthdayNotificationUsers as $user) {
                $sent_to_login_id = Login::where([
                    'id' => $user->login_id,
                ])->first();
                foreach ($all_section as $key_se => $secc) {
                    if ($sent_to_login_id <> null) {
                        $details['toSMS'] = MyHelper::getUserContactDetail($sent_to_login_id->user_type, $sent_to_login_id->user_id, "phone");
                        if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            $message = [];
                            $messages = [];

                            foreach ($secc->students as $key_std => $std) {
                                $std_dea = MyHelper::singleUserDetail($std->student_id, 'student');
                                $message[$key_std] = $std_dea['std_full_name'] . ' ' . $std_dea['class_section'];

                                $messages[$key_se] = $message;
                            }
                            $today_birthday = [];
                            foreach ($messages as $msg) {
                                //  dd($sections);
                                $today_birthday[] = implode("<br>", $msg);
                            }
                            $birthdays = implode("<br>", $today_birthday);

                            // dd($birthdays);
                            $newSMS->message = '<h3>' . "Todays Birthday" . '</h3>' . " " . Carbon::now()->format('d M, Y') . "<br>" . "<br>" . $birthdays;
                            $newSMS->sms_from_id = Auth::id();
                            /*  $sent_to_login_id = Login::where([
                                  'user_id' => $cls_teacher->section_teacher,
                                  'user_type' => "teacher",
                              ])->first(['id']);*/
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            $newSMS->module = "communication";
                            $newSMS->sub_module = "birthday";
                            /*$newSMS->sub_module_id = $newEvent->id;*/
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($newSMS->type == "push") {
                                    $login = Login::where([
                                        'user_type' => $sent_to_login_id->user_type,
                                        "user_id" => $sent_to_login_id->user_id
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
                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                    }
                                } else {
                                }
                            }
                        }
                    }
                }
            }
        }
        echo "end";
    }

    public function SendHolidayNotification(){
        $today   =   Carbon::now();
        $today_month_day = $today->addDays(1)->format('Y-m-d');
        $holiday = Holiday::where('date','LIKE','%'.$today_month_day)->get();
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;

        foreach ($holiday as $holi){
            if($holi->student == 1){
                $HolidayUsers = HolidayUsers::where(['holiday_id' => $holi->id , 'type' => "class"])->get();
                foreach ($HolidayUsers as $users){
                    $section = \App\models\Section::where(['classid' => $users->type_id])->first();
                    $all_students = MyHelper::allUsers('students',MyHelper::currentSessionId(),null,$section->id,null,'active');

                    foreach ($all_students['details'] as $student){
                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $student['parents']['id'], "phone");
                        if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            if($holi->date == $holi->end_date){
                                $newSMS->message = '<h3>' .'<b>'. 'Dear Parents & Students,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed on'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'i.e'.' '.Carbon::parse($holi->date)->format('l').', on account of '.'<b>'. $holi->title .'</b>'. '.'. '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                            }
                            elseif ($holi->end_date == null){
                                $newSMS->message = '<h3>' .'<b>'. 'Dear Parents & Students,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed on'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'i.e'.' '.Carbon::parse($holi->date)->format('l').', on account of '.'<b>'. $holi->title .'</b>'. '.'. '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                            }
                            else {
                                $newSMS->message = '<h3>' .'<b>'. 'Dear Parents & Students,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed from'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'to'.' '. Carbon::parse($holi->end_date)->format('d M, Y') .' '.', on account of '.'<b>'. $holi->title .'</b>'. '.'.  'School will reopen on'.' '.Carbon::parse($holi->end_date)->addDays(1)->format('d M, Y').' '.'i.e'.' '.Carbon::parse($holi->end_date)->addDays(1)->format('l'). '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                            }
                            $newSMS->sms_from_id = Auth::id();
                            $sent_to_login_id = Login::where([
                                'user_id' => $student['parents']['id'],
                                'user_type' => "parent",
                            ])->first(['id']);
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            $newSMS->module = "holiday";
                            $newSMS->sub_module = "holiday";
                            $newSMS->sub_module_id = $holi->id;
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()) {
                                $newSMS->save();
                                if ($newSMS->type == "push") {
                                    $login = Login::where([
                                        'user_type' => 'parent',
                                        "user_id" => $student['parents']['id']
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
                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                    }
                                } else {
                                }
                            }
                        }
                    }
                }
            }
            if($holi->teacher == 1){
                $HolidayUsers = HolidayUsers::where(['holiday_id' => $holi->id , 'type' => "category"])->get();
                foreach ($HolidayUsers as $users){
                    $UserTypes = UserType::where(['id' => $users->type_id, "user_type" => "teacher"])->get();
                    foreach ($UserTypes as $key_usr=>$Type){
                        $UserTypes[$key_usr]= $Type->id;
                    }
                    $CategoryTeacher = Teacher::whereIn('user_type_id' , $UserTypes)->get();
                    foreach ($CategoryTeacher as $key=>$cat){
                        $all_teacher = MyHelper::singleUserDetail($cat->id,'teacher');
                        $CategoryTeacher[$key]->tea = $all_teacher;
                    }
                   // dd($CategoryTeacher);
                    foreach ($CategoryTeacher as $teacher){
                        $sent_to_login_id = Login::where([
                            'user_id' => $teacher->tea['id'],
                            'user_type' => "teacher",
                            'status'     => "active",
                        ])->first(['id']);
                        if($sent_to_login_id <> null){
                            $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $teacher->tea['id'], "phone");
                            if ($details['toSMS'] <> null) {
                                $newSMS = new SentSMS;
                                $newSMS->sms_from = $this->smsFrom;
                                $newSMS->sms_to = $details['toSMS'];
                                $newSMS->type = "push";
                                if($holi->date == $holi->end_date){
                                    $newSMS->message = '<h3>' .'<b>'. 'Dear Teacher,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed on'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'i.e'.' '.Carbon::parse($holi->date)->format('l').', on account of '.'<b>'. $holi->title .'</b>'. '.'. '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                                }
                                elseif ($holi->end_date == null){
                                    $newSMS->message = '<h3>' .'<b>'. 'Dear Teacher,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed on'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'i.e'.' '.Carbon::parse($holi->date)->format('l').', on account of '.'<b>'. $holi->title .'</b>'. '.'. '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                                }
                                else {
                                    $newSMS->message = '<h3>' .'<b>'. 'Dear Teacher,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed from'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'to'.' '. Carbon::parse($holi->end_date)->format('d M, Y') .' '.', on account of '.'<b>'. $holi->title .'</b>'. '.'.  'School will reopen on'.' '.Carbon::parse($holi->end_date)->addDays(1)->format('d M, Y').' '.'i.e'.' '.Carbon::parse($holi->end_date)->addDays(1)->format('l'). '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                                }
                                $newSMS->sms_from_id = Auth::id();
                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                $newSMS->module = "holiday";
                                $newSMS->sub_module = "holiday";
                                $newSMS->sub_module_id = $holi->id;
                                if (!SentSMS::where([
                                    'sms_to_id'=> $newSMS->sms_to_id,
                                    'message'  => $newSMS->message
                                ])->exists()) {
                                    $newSMS->save();
                                    if ($newSMS->type == "push") {
                                        $login = Login::where([
                                            'user_type' => 'teacher',
                                            "user_id" => $teacher->tea['id']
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
                                            PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                        }
                                    } else {
                                    }
                                }
                            }
                        }
                    }
                }
            }
            if($holi->staff == 1){
                $HolidayUsers = HolidayUsers::where(['holiday_id' => $holi->id , 'type' => "category"])->get();
                foreach ($HolidayUsers as $users){
                    $UserTypes = UserType::where(['id' => $users->type_id, "user_type" => "staff"])->get();
                    foreach ($UserTypes as $key_usr=>$Type){
                        $UserTypes[$key_usr]= $Type->id;
                    }
                    $CategoryStaff = DynamicFieldUser::whereIn('user_type_id' , $UserTypes)->get();
                    foreach ($CategoryStaff as $key=>$cat){
                        $all_staff = MyHelper::singleUserDetail($cat->id,'staff');
                        $CategoryStaff[$key]->staf = $all_staff;
                    }
                   // dd($CategoryStaff);
                    foreach ($CategoryStaff as $staff){
                        $sent_to_login_id = Login::where([
                            'user_id' => $staff->staf['id'],
                            'user_type' => "staff",
                            'status'    => "active",
                        ])->first(['id']);
                        if($sent_to_login_id <> null) {
                            $details['toSMS'] = MyHelper::getUserContactDetail("staff", $staff->staf['id'], "phone");
                            if ($details['toSMS'] <> null) {
                                $newSMS = new SentSMS;
                                $newSMS->sms_from = $this->smsFrom;
                                $newSMS->sms_to = $details['toSMS'];
                                $newSMS->type = "push";
                                if($holi->date == $holi->end_date){
                                    $newSMS->message = '<h3>' .'<b>'. 'Dear Staff,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed on'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'i.e'.' '.Carbon::parse($holi->date)->format('l').', on account of '.'<b>'. $holi->title .'</b>'. '.'. '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                                }
                                elseif ($holi->end_date == null){
                                    $newSMS->message = '<h3>' .'<b>'. 'Dear Staff,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed on'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'i.e'.' '.Carbon::parse($holi->date)->format('l').', on account of '.'<b>'. $holi->title .'</b>'. '.'. '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                                }
                                else {
                                    $newSMS->message = '<h3>' .'<b>'. 'Dear Staff,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed from'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'to'.' '. Carbon::parse($holi->end_date)->format('d M, Y') .' '.', on account of '.'<b>'. $holi->title .'</b>'. '.'.  'School will reopen on'.' '.Carbon::parse($holi->end_date)->addDays(1)->format('d M, Y').' '.'i.e'.' '.Carbon::parse($holi->end_date)->addDays(1)->format('l'). '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                                }
                                $newSMS->sms_from_id = Auth::id();
                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                $newSMS->module = "holiday";
                                $newSMS->sub_module = "holiday";
                                $newSMS->sub_module_id = $holi->id;
                                if (!SentSMS::where([
                                    'sms_to_id'=> $newSMS->sms_to_id,
                                    'message'  => $newSMS->message
                                ])->exists()) {
                                    $newSMS->save();
                                    if ($newSMS->type == "push") {
                                        $login = Login::where([
                                            'user_type' => 'staff',
                                            "user_id" => $staff->staf['id']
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
                                            PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                        }
                                    } else {
                                    }
                                }
                            }
                        }
                    }
                }
            }
            if($holi->student_all == 1){
                $all_students = MyHelper::allUsers('students',MyHelper::currentSessionId(),null,null,null,'active');
                foreach ($all_students['details'] as $student){
                    $details['toSMS'] = MyHelper::getUserContactDetail("parent", $student['parents']['id'], "phone");
                    $sent_to_login_id = Login::where([
                        'user_id' => $student['parents']['id'],
                        'user_type' => "parent",
                    ])->first(['id']);
                    if ($details['toSMS'] <> null) {
                            $newSMS = new SentSMS;
                            $newSMS->sms_from = $this->smsFrom;
                            $newSMS->sms_to = $details['toSMS'];
                            $newSMS->type = "push";
                            if ($holi->date == $holi->end_date) {
                                $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . 'The school will remain closed on' . ' ' . Carbon::parse($holi->date)->format('d M, Y') . ' ' . 'i.e' . ' ' . Carbon::parse($holi->date)->format('l') . ', on account of ' . '<b>' . $holi->title . '</b>' . '.' . '<br>' . '<br>' . 'Principal' . '<br>' . '<br>' . $objSettings->inst_name;
                            } elseif ($holi->end_date == null) {
                                $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . 'The school will remain closed on' . ' ' . Carbon::parse($holi->date)->format('d M, Y') . ' ' . 'i.e' . ' ' . Carbon::parse($holi->date)->format('l') . ', on account of ' . '<b>' . $holi->title . '</b>' . '.' . '<br>' . '<br>' . 'Principal' . '<br>' . '<br>' . $objSettings->inst_name;
                            } else {
                                $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . 'The school will remain closed from' . ' ' . Carbon::parse($holi->date)->format('d M, Y') . ' ' . 'to' . ' ' . Carbon::parse($holi->end_date)->format('d M, Y') . ' ' . ', on account of ' . '<b>' . $holi->title . '</b>' . '.' . 'School will reopen on' . ' ' . Carbon::parse($holi->end_date)->addDays(1)->format('d M, Y') . ' ' . 'i.e' . ' ' . Carbon::parse($holi->end_date)->addDays(1)->format('l') . '<br>' . '<br>' . 'Principal' . '<br>' . '<br>' . $objSettings->inst_name;
                            }
                            $newSMS->sms_from_id = Auth::id();
                            $newSMS->sms_to_id = $sent_to_login_id->id;
                            $newSMS->module = "holiday";
                            $newSMS->sub_module = "holiday";
                            $newSMS->sub_module_id = $holi->id;
                            if (!SentSMS::where([
                                'sms_to_id'=> $newSMS->sms_to_id,
                                'message'  => $newSMS->message
                            ])->exists()){
                                $newSMS->save();
                                if ($newSMS->type == "push") {
                                    $login = Login::where([
                                        'user_type' => 'parent',
                                        "user_id" => $student['parents']['id']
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
                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                    }
                                } else {
                                }
                        }
                    }
                }
            }
            if($holi->teacher_all == 1){
                $all_teacher = MyHelper::allUsers('teachers',MyHelper::currentSessionId(),null,null,null,'active');
                foreach ($all_teacher as $teacher){
                    $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $teacher['id'], "phone");
                    if ($details['toSMS'] <> null) {
                        $newSMS = new SentSMS;
                        $newSMS->sms_from = $this->smsFrom;
                        $newSMS->sms_to = $details['toSMS'];
                        $newSMS->type = "push";
                        if($holi->date == $holi->end_date){
                            $newSMS->message = '<h3>' .'<b>'. 'Dear Teacher,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed on'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'i.e'.' '.Carbon::parse($holi->date)->format('l').', on account of '.'<b>'. $holi->title .'</b>'. '.'. '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                        }
                        elseif ($holi->end_date == null){
                            $newSMS->message = '<h3>' .'<b>'. 'Dear Teacher,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed on'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'i.e'.' '.Carbon::parse($holi->date)->format('l').', on account of '.'<b>'. $holi->title .'</b>'. '.'. '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                        }
                        else {
                            $newSMS->message = '<h3>' .'<b>'. 'Dear Teacher,' .'</b>'. '</h3>' . '<br>' . '<br>'.'The school will remain closed from'.' '. Carbon::parse($holi->date)->format('d M, Y') .' '.'to'.' '. Carbon::parse($holi->end_date)->format('d M, Y') .' '.', on account of '.'<b>'. $holi->title .'</b>'. '.'.  'School will reopen on'.' '.Carbon::parse($holi->end_date)->addDays(1)->format('d M, Y').' '.'i.e'.' '.Carbon::parse($holi->end_date)->addDays(1)->format('l'). '<br>' . '<br>'.'Principal'. '<br>' . '<br>'. $objSettings->inst_name;
                        }
                        $newSMS->sms_from_id = Auth::id();
                        $sent_to_login_id = Login::where([
                            'user_id' => $teacher['id'],
                            'user_type' => "teacher",
                        ])->first(['id']);
                        $newSMS->sms_to_id = $sent_to_login_id->id;
                        $newSMS->module = "holiday";
                        $newSMS->sub_module = "holiday";
                        $newSMS->sub_module_id = $holi->id;
                        if (!SentSMS::where([
                            'sms_to_id'=> $newSMS->sms_to_id,
                            'message'  => $newSMS->message
                        ])->exists()) {
                            $newSMS->save();
                            if ($newSMS->type == "push") {
                                $login = Login::where([
                                    'user_type' => 'teacher',
                                    "user_id" => $teacher['id']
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
                                    PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                }
                            } else {
                            }
                        }
                    }
                }
            }
            if($holi->staff_all == 1){
                $all_staff = MyHelper::allUsers('staffs',MyHelper::currentSessionId(),null,null,null,'active');

                foreach ($all_staff as $staff){
                    $details['toSMS'] = MyHelper::getUserContactDetail("staff", $staff['id'], "phone");
                    $sent_to_login_id = Login::where([
                        'user_id' => $staff['id'],
                        'user_type' => "staff",
                    ])->first(['id']);
                    if ($details['toSMS'] <> null) {
                        $newSMS = new SentSMS;
                        $newSMS->sms_from = $this->smsFrom;
                        $newSMS->sms_to = $details['toSMS'];
                        $newSMS->type = "push";
                        if ($holi->date == $holi->end_date) {
                                $newSMS->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . 'The school will remain closed on' . ' ' . Carbon::parse($holi->date)->format('d M, Y') . ' ' . 'i.e' . ' ' . Carbon::parse($holi->date)->format('l') . ', on account of ' . '<b>' . $holi->title . '</b>' . '.' . '<br>' . '<br>' . 'Principal' . '<br>' . '<br>' . $objSettings->inst_name;
                            } elseif ($holi->end_date == null) {
                                $newSMS->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . 'The school will remain closed on' . ' ' . Carbon::parse($holi->date)->format('d M, Y') . ' ' . 'i.e' . ' ' . Carbon::parse($holi->date)->format('l') . ', on account of ' . '<b>' . $holi->title . '</b>' . '.' . '<br>' . '<br>' . 'Principal' . '<br>' . '<br>' . $objSettings->inst_name;
                            } else {
                                $newSMS->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . 'The school will remain closed from' . ' ' . Carbon::parse($holi->date)->format('d M, Y') . ' ' . 'to' . ' ' . Carbon::parse($holi->end_date)->format('d M, Y') . ' ' . ', on account of ' . '<b>' . $holi->title . '</b>' . '.' . 'School will reopen on' . ' ' . Carbon::parse($holi->end_date)->addDays(1)->format('d M, Y') . ' ' . 'i.e' . ' ' . Carbon::parse($holi->end_date)->addDays(1)->format('l') . '<br>' . '<br>' . 'Principal' . '<br>' . '<br>' . $objSettings->inst_name;
                            }
                        $newSMS->sms_from_id = Auth::id();
                        $newSMS->sms_to_id = $sent_to_login_id->id;
                        $newSMS->module = "holiday";
                        $newSMS->sub_module = "holiday";
                        $newSMS->sub_module_id = $holi->id;
                        if (!SentSMS::where([
                            'sms_to_id'=> $newSMS->sms_to_id,
                            'message'  => $newSMS->message
                        ])->exists()) {
                            $newSMS->save();
                            if ($newSMS->type == "push") {
                                $login = Login::where([
                                    'user_type' => 'staff',
                                    "user_id" => $staff['id']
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
                                    PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                }
                            } else {
                            }
                        }
                    }
                }
            }
        }
        echo "end";
    }

}


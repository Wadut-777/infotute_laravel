<?php

namespace App\Http\Controllers\Mail;

use App\Jobs\otpJob;
use App\Jobs\ParentsJob;
use App\Jobs\PushNotificationJob;
use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\FCM\FCMDevice;
use App\models\GroupType;
use App\models\Mails\SentMail;
use App\models\Parents\ParentGuardian;
use App\models\SMS\CustomSMSTemplate;
use App\models\SMS\SentSMS;
use App\models\Students\AdmittedStudent;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmailJob;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class MailController extends Controller{

    private $emailFrom    =   "system@infotute.in";
    private $smsFrom      =   "system";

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

    public function replyEmail(Request $request){
        //dd($request->all());
        $request->validate([
            'email_id'      =>  'required|exists:sent_mails,id',
        ]);
        DB::beginTransaction();
        try {
            $email = SentMail::findOrFail($request->email_id);
            $details['file_name'] = null;
            if ($request->exists('attachment')) {
                $request->validate([
                    'attachment' => 'required',
                ]);
                //file name with extension
                $filenameWithExt = $request->file('attachment')->getClientOriginalName();
                //get file name
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                //get file extension
                $extension = $request->file('attachment')->getClientOriginalExtension();
                //file name with date, to be stored in database
                $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                //upload image to public/cover_image folder
                $path = $request->file('attachment')->storeAs('public/Email-Attachments', $fileNameToStore);

                $mimeType = $request->file('attachment')->getClientMimeType();
                $getRealPath = $request->file('attachment')->getRealPath();

                $details['emailAttachmentNameWithExt'] = $filenameWithExt;
                $details['emailAttachmentMimeType'] = $mimeType;
                $details['emailAttachmentGetRealPath'] = $getRealPath;
                $details['file_name'] = $fileNameToStore;
            }
            $newEmail = new SentMail;
            $newEmail->mail_id      = $request->email_id;
            if ($request->type=="email"){
                $newEmail->email_from   = $email->email_from;
                $newEmail->email_to     = $email->email_to;
            }
            else{
                $newEmail->email_from   = $email->email_to;
                $newEmail->email_to     = $email->email_from;
            }
            $newEmail->subject      = $request->subject;
            $newEmail->message      = $request->message;
            $newEmail->attachment   = $details['file_name'];
            $newEmail->type         = "Reply";
            $newEmail->save();
            //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
            DB::commit();
            return redirect()->back()->with('success', 'Email sent successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', "Something went wrong");
        }
    }

    public function replyMailPage($id){
        if (SentMail::findOrFail($id)->exists()) {
            $email = SentMail::where([
                        'id' => $id
                    ])->first();
            if ($email->attachment<>null) {
                $email->attachment = asset('/storage/Email-Attachments/' . $email->attachment);
            }

            //$replied        =   false;
            //$replied_mail   =   null;
            $replied_mail   =   SentMail::where([
                                    'mail_id' => $id
                                ])->get();
            //dd($replied_mail);
            /*if ($replied_mail){
                $replied    =   true;
                if ($replied_mail->attachment<>null) {
                    $replied_mail->attachment = asset('/storage/Email-Attachments/' . $replied_mail->attachment);
                }
            }*/
            $data = [
                'email'          =>  $email,
                //'replied'        =>  $replied,
                'replied_mail'   =>  $replied_mail,
            ];
            //dd($data);
            return view('dashboard.reply_mail',$data);
        }
        else{
            return redirect()->back()->with('error','Email doesnot exists');
        }
    }

    public function retrieveReplyEmailDetails(Request $request){
        $retrieveReplyEmail  =   SentMail::where('mail_id',$request->email_id)->get();
        foreach ($retrieveReplyEmail as $key=>$value){
            if ($value->attachment<>null) {
                $retrieveReplyEmail[$key]->attachment    =    asset('/storage/Email-Attachments/' . $value->attachment);
            }
        }
        //dd($retrieveReplyEmail);
        /*$retrieveReplyEmail  =   SentMail::where('mail_id',$request->email_id,['email_to','type','subject','message','attachment','created_at'])->first();
        if ($retrieveReplyEmail->attachment<>null) {
            $retrieveReplyEmail->attachment = asset('/storage/Email-Attachments/' . $retrieveReplyEmail->attachment);
        }
        //$retrieveSentEmail->created_at  =   Carbon::parse($retrieveSentEmail->created_at)->format('d-m-Y g:i A');
        $retrieveReplyEmail->created_at  =   Carbon::parse($retrieveReplyEmail->created_at);*/
        return response()->json([
            'status'    =>  "success",
            'detail'    =>  $retrieveReplyEmail
        ]);
    }

    public function retrieveSentEmailDetailsUsers(Request $request){
        if($request->type=="Custom Email"){
            $retrieveSentEmail  =   SentMail::findOrFail($request->email_id,['email_to as to','type','subject','message as msg','attachment','created_at','email_from_id as from_id','email_from as from','email_to_id as to_id']);
            if ($retrieveSentEmail->attachment<>null) {
                $retrieveSentEmail->attachment = asset('storage/attachments/converted/' . $retrieveSentEmail->attachment);
            }
            //$retrieveSentEmail->created_at  =   Carbon::parse($retrieveSentEmail->created_at)->format('d-m-Y g:i A');
            $retrieveSentEmail->created_at  =   Carbon::parse($retrieveSentEmail->created_at);

            $login = Login::where(['id' => $retrieveSentEmail->from_id])->first();

            if($login->user_id!=null) {
              $photo = MyHelper::singleUserDetail($login->user_id, $login->user_type);

                return response()->json([
                    'status'    =>  "success",
                    'detail'    =>  $retrieveSentEmail,
                    'date'      => Carbon::parse($retrieveSentEmail->created_at)->format('D, M d,Y'),
                    'time'      => Carbon::parse($retrieveSentEmail->created_at)->format('g:i a'),
                    'name'      =>  $photo['first_name'].' '.$photo['last_name'],
                    'image'      =>  $photo['photo_thumbnail']
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  "success",
                    'detail'    =>  $retrieveSentEmail,
                    'date'      => Carbon::parse($retrieveSentEmail->created_at)->format('D, M d,Y'),
                    'time'      => Carbon::parse($retrieveSentEmail->created_at)->format('g:i a'),
                    'name'      =>  "",
                    'image'      =>  ""
                ]);
            }
        }
        else{
            $retrieveSentSMS  =   SentSMS::where('id',$request->email_id)
            ->select(['id','sms_from as from','created_at','sms_to as to','type','message as msg','created_at','sms_from_id as from_id','sms_from as from','sms_to_id as to_id'])
                ->addSelect(DB::raw("'' as attachment"))
                ->first();
//                dd($retrieveSentSMS);
//            $retrieveSentSMS  =   SentSMS::findOrFail($request->email_id,['id','sms_from as from','created_at','sms_to as to','type','message as msg','created_at','sms_from_id as from_id','sms_from as from'])
//            ->select('type','');
            $login = Login::where(['id' => $retrieveSentSMS->from_id])->first();
            if($login->user_id!=null) {
                $photo = MyHelper::singleUserDetail($login->user_id, $login->user_type);
                return response()->json([
                    'status'    =>  "success",
                    'detail'    =>  $retrieveSentSMS,
                    'date'      => Carbon::parse($retrieveSentSMS->created_at)->format('D, M d,Y'),
                    'time'      => Carbon::parse($retrieveSentSMS->created_at)->format('g:i a'),
                    'name'      =>  $photo['first_name'].' '.$photo['last_name'],
                    'image'      =>  $photo['photo_thumbnail']
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  "success",
                    'detail'    =>  $retrieveSentSMS,
                    'date'      => Carbon::parse($retrieveSentSMS->created_at)->format('D, M d,Y'),
                    'time'      => Carbon::parse($retrieveSentSMS->created_at)->format('g:i a'),
                    'name'      =>  "",
                    'image'      =>  ""
                ]);
            }

        }





    }

    public function retrieveSentEmailDetails(Request $request){
        if($request->type=="Custom Email"){
            $retrieveSentEmail  =   SentMail::findOrFail($request->email_id,['email_to as to','type','subject','message as msg','attachment','created_at','email_from_id as from_id','email_from as from','email_to_id as to_id']);
            if ($retrieveSentEmail->attachment<>null) {
                $retrieveSentEmail->attachment = asset('storage/attachments/converted/' . $retrieveSentEmail->attachment);
            }
            //$retrieveSentEmail->created_at  =   Carbon::parse($retrieveSentEmail->created_at)->format('d-m-Y g:i A');
            $retrieveSentEmail->created_at  =   Carbon::parse($retrieveSentEmail->created_at);

            $login = Login::where(['id' => $retrieveSentEmail->to_id])->first();

            if($login->user_id!=null) {
              $photo = MyHelper::singleUserDetail($login->user_id, $login->user_type);
                if($login->user_type=='parent'){
                    return response()->json([
                        'status'    =>  "success",
                        'detail'    =>  $retrieveSentEmail,
                        'date'      => Carbon::parse($retrieveSentEmail->created_at)->format('D, M d,Y'),
                        'time'      => Carbon::parse($retrieveSentEmail->created_at)->format('g:i a'),
                        'name'      =>  $photo['father_name'],
                        'image'      =>  $photo['father_image']
                    ]);
                }
                else{
                    return response()->json([
                        'status'    =>  "success",
                        'detail'    =>  $retrieveSentEmail,
                        'date'      => Carbon::parse($retrieveSentEmail->created_at)->format('D, M d,Y'),
                        'time'      => Carbon::parse($retrieveSentEmail->created_at)->format('g:i a'),
                        'name'      =>  $photo['first_name'].' '.$photo['last_name'],
                        'image'      =>  $photo['photo_thumbnail']
                    ]);
                }
            }
            else{
                return response()->json([
                    'status'    =>  "success",
                    'detail'    =>  $retrieveSentEmail,
                    'date'      => Carbon::parse($retrieveSentEmail->created_at)->format('D, M d,Y'),
                    'time'      => Carbon::parse($retrieveSentEmail->created_at)->format('g:i a'),
                    'name'      =>  "",
                    'image'      =>  ""
                ]);
            }
        }
        else{
            $retrieveSentSMS  =   SentSMS::where('id',$request->email_id)
            ->select(['id','sms_from as from','created_at','sms_to as to','type','message as msg','created_at','sms_from_id as from_id','sms_from as from','sms_to_id as to_id'])
                ->addSelect(DB::raw("'' as attachment"))
                ->first();
//                dd($retrieveSentSMS);
//            $retrieveSentSMS  =   SentSMS::findOrFail($request->email_id,['id','sms_from as from','created_at','sms_to as to','type','message as msg','created_at','sms_from_id as from_id','sms_from as from'])
//            ->select('type','');
            $login = Login::where(['id' => $retrieveSentSMS->to_id])->first();
            if($login->user_id!=null) {
                $photo = MyHelper::singleUserDetail($login->user_id, $login->user_type);
             if($login->user_type=='parent'){
                 return response()->json([
                     'status'    =>  "success",
                     'detail'    =>  $retrieveSentSMS,
                     'date'      => Carbon::parse($retrieveSentSMS->created_at)->format('D, M d,Y'),
                     'time'      => Carbon::parse($retrieveSentSMS->created_at)->format('g:i a'),
                     'name'      =>  $photo['father_name'],
                     'image'      =>  $photo['father_image']
                 ]);
             }
             else{
                 return response()->json([
                     'status'    =>  "success",
                     'detail'    =>  $retrieveSentSMS,
                     'date'      => Carbon::parse($retrieveSentSMS->created_at)->format('D, M d,Y'),
                     'time'      => Carbon::parse($retrieveSentSMS->created_at)->format('g:i a'),
                     'name'      =>  $photo['first_name'].' '.$photo['last_name'],
                     'image'      =>  $photo['photo_thumbnail']
                 ]);
             }
            }
            else{
                 return response()->json([
                    'status'    =>  "success",
                    'detail'    =>  $retrieveSentSMS,
                    'date'      => Carbon::parse($retrieveSentSMS->created_at)->format('D, M d,Y'),
                    'time'      => Carbon::parse($retrieveSentSMS->created_at)->format('g:i a'),
                    'name'      =>  "",
                    'image'      =>  ""
                ]);
            }

        }





    }

    public function composeEmail(){
        $allDepartments     =   MyHelper::academic("departments",$this->currentSessionId,null);
        $allCourses         =   MyHelper::academic("courses",$this->currentSessionId,null);
        $allSpecialization  =   MyHelper::academic("specializations",$this->currentSessionId,null);
        $allClasses         =   MyHelper::academic("classes",$this->currentSessionId,null);
        $allTeachers        =   (object)MyHelper::allUsers("teachers");
        $allStaffs          =   (object)MyHelper::allUsers("staffs");
        $custom_sms_templates =   CustomSMSTemplate::all(['id','title','template']);
        //dd($allTeachers);
       /* return view("messaging.msgng_compose_email",[
            "allDepartments"       =>  $allDepartments,
            "allCourses"           =>  $allCourses,
            "allSpecialization"    =>  $allSpecialization,
            "allClasses"           =>  $allClasses,
            "allTeachers"          =>  $allTeachers,
            "allStaffs"            =>  $allStaffs,
        ]); */
    /*    return view("messaging.msgng_compose_email_new",[
            "allDepartments"       =>  $allDepartments,
            "allCourses"           =>  $allCourses,
            "allSpecialization"    =>  $allSpecialization,
            "allClasses"           =>  $allClasses,
            "allTeachers"          =>  $allTeachers,
            "allStaffs"            =>  $allStaffs,
        ]);  */
        return view("messaging.msgng_compose_email_new1",[
            "allDepartments"       =>  $allDepartments,
            "allCourses"           =>  $allCourses,
            "allSpecialization"    =>  $allSpecialization,
            "allClasses"           =>  $allClasses,
            "allTeachers"          =>  $allTeachers,
            "allStaffs"            =>  $allStaffs,
            'custom_sms_templates'  =>  $custom_sms_templates
        ]);
    }

    public function emailLogs(){
        $allSentEmails  =   SentMail::where([
                                'status'    =>  'active',
                                'mail_id'   =>  null,
                            ])
                            ->orderBy('created_at', 'DESC')
                            ->get();
        $allSentEmails  =   $this->paginate(collect($allSentEmails));
       /* return view("messaging.msgng_inbox_mail",[
            'allSentEmails' =>  $allSentEmails
        ]); */
        return view("messaging.msgng_inbox_mail_new",[
            'allSentEmails' =>  $allSentEmails
        ]);
    }

    //method to send email to parents
    public function sendEmailParents(Request $request){
        if ($request->has('parents')){
            if ($request->sendType=="email"){
                foreach ($request->parents as $singleParent){
                    $parent=ParentGuardian::findOrFail($singleParent);
                    if ($parent->email<>null){
                        $details['email']           =   $parent->email;
                        $details['user_id']         =   $parent->user_id;
                        $details['password']        =   $parent->password;
                        $parent->invited            =   "Yes";
                        $parent->update();

                        $newEmail               =   new SentMail;
                        $newEmail->email_from   =   $this->emailFrom ;
                        $newEmail->email_to     =   $details['email'];
                        $newEmail->subject      =   "Login Credential";
                        $newEmail->message      =   "Login Id: ".$details['user_id']." Password: ".$details['password'];
                        $newEmail->save();

                        ParentsJob::dispatch($details)->delay(now()->addSeconds(5));
                    }
                }
            }
            elseif ($request->sendType=="sms"){
                foreach ($request->parents as $singleParent) {
                    $parent = ParentGuardian::findOrFail($singleParent);
                    if ($parent->mobile<>null) {
                        $details['mobile']      = $parent->mobile;
                        $details['user_id']     = $parent->user_id;
                        $details['password']    = $parent->password;
                        $parent->invited        = "Yes";
                        $parent->update();

                        $newSMS = new SentSMS;
                        $newSMS->sms_from   = $this->smsFrom;
                        $newSMS->sms_to     = $details['mobile'];
                        $newSMS->message    = "Login Id: " . $details['user_id'] . "Password : ********";
                        $newSMS->save();
                    }
                }
            }
        }
        else{
            return redirect()->route("manage-parents")->with('error','Select atleast one parent(s)');
        }

        return redirect()->back()->with('success','Invitation send successfully');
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

    //method to send custom email
    public function sendEmail(Request $request){
       // dd($request->all());
        if ($request->pub_type=="class-sections" &&  $request->pub_type=="all") {
            $request->validate([
                'pub_type' => 'required',
                'publish' => 'required',
                'subject' => 'required',
                'message' => 'required',
            ]);
        }
        else{
            $request->validate([
                'pub_type' => 'required',
                'subject' => 'required',
                'message' => 'required',
            ]);
        }
        $pub_type   =   $request->pub_type;
        if ($pub_type=="departments"){
            $request->validate([
                'departments'      =>  'required',
            ]);
        }
        elseif ($pub_type=="courses"){
            $request->validate([
                'courses'          =>  'required',
            ]);
        }
        elseif ($pub_type=="specializations"){
            $request->validate([
                'specializations'  =>  'required',
            ]);
        }
        elseif ($pub_type=="class_sections"){
            $request->validate([
                'class_sections'   =>  'required',
            ]);
        }
        elseif ($pub_type=="direct_email"){
            $request->validate([
                'unique_id'  =>  'required',
            ]);
        }
        else{
        }
        $filenameWithExt    =  null;
        $mimeType           =  null;
        $getRealPath        =  null;
        $students           =  false;
        $teachers           =  false;
        $parents            =  false;
        $staffs             =  false;
        if ($request->pub_type!=="direct_email") {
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
                        /*$request->validate([
                            'students' => 'required'
                        ]);*/
                    }
                } elseif ($sin_pub == "parents") {
                    $parents = true;
                    if ($pub_type !== "all") {
                        $request->validate([
                            'students' => 'required'
                        ]);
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
            if (Auth::user()->user_type=="super_admin"){
                $user_from   =   "super_admin";
            }
            else{
                $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "email");
            }
            $details['file_name']  =  null;
            if ($request->exists('attachment')) {
                $request->validate([
                    'attachment' => 'required|mimes:jpg,png,jpeg,pdf|max:10000',
                ]);
                //file name with extension
                $filenameWithExt = $request->file('attachment')->getClientOriginalName();
                //get file name
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                //get file extension
                $extension = $request->file('attachment')->getClientOriginalExtension();
                //file name with date, to be stored in database
                $fileNameToStore = rand() . '_' . time() . '.' . $extension;
                //upload image to public/cover_image folder
                $path = $request->file('attachment')->storeAs('public/attachments/converted/', $fileNameToStore);

                $mimeType = $request->file('attachment')->getClientMimeType();
                $getRealPath = $request->file('attachment')->getRealPath();

                $details['emailAttachmentNameWithExt']  =  $filenameWithExt;
                $details['emailAttachmentMimeType']     =  $mimeType;
                $details['emailAttachmentGetRealPath']  =  $getRealPath;
                $details['file_name']                   =  $fileNameToStore;
            }

            $details['subject']                     =  $request->subject;
            $details['body']                        =  $request->message;

            $section_ids    =   [];
            if ($pub_type=="departments"){
                if ($parents||$students) {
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
            }
            elseif ($pub_type=="courses"){
                if ($parents||$students) {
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
            }
            elseif ($pub_type=="specializations"){
                if ($parents||$students) {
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
            }
            elseif ($pub_type=="class_sections"){
                if ($parents||$students) {
                    $classes = $request->class_sections;
                    foreach ($classes as $cls) {
                        $sections = MyHelper::academic('sections', $this->currentSessionId, $cls);
                        foreach ($sections as $sec) {
                            $section_ids[] = $sec->id;
                        }
                    }
                }
            }
            elseif($pub_type=="all"){
                //all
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
                    if ($students) {
                        $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                        if ($details['toEmail'] <> null) {
                            $sent_to_login_id   =   Login::where([
                                'user_id'   =>  $sin_stud->id,
                                'user_type' =>  "student",
                            ])->first(['id']);
                            if ($sent_to_login_id) {
                                $newEmail = new SentMail;
                                $newEmail->email_from = $user_from;
                                $newEmail->email_to = $details['toEmail'];
                                $newEmail->attachment = $details['file_name'];
                                $newEmail->type = "Custom Email";
                                $newEmail->subject = $details['subject'];
                                $newEmail->message = $details['body'];
                                $newEmail->type = "Custom Email";
                                $newEmail->email_from_id = Auth::id();
                                $newEmail->email_to_id = $sent_to_login_id->id;
                                $newEmail->save();
                            }
                            //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                        }
                        else{
                            if (!$parents) {
                                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                if ($details['toEmail'] <> null) {
                                    $sent_to_login_id = Login::where([
                                        'user_id' => $sin_stud->parent_id,
                                        'user_type' => "parent",
                                    ])->first(['id']);
                                    if ($sent_to_login_id) {
                                        $newEmail = new SentMail;
                                        $newEmail->email_from = $user_from;
                                        $newEmail->email_to = $details['toEmail'];
                                        $newEmail->subject = $details['subject'];
                                        $newEmail->message = $details['body'];
                                        $newEmail->attachment = $details['file_name'];
                                        $newEmail->type = "Custom Email";
                                        $newEmail->email_from_id = Auth::id();
                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                        $newEmail->save();
                                    }
                                    //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                                }
                            }
                        }
                    }
                    if ($parents){
                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                        if ($details['toEmail'] <> null) {
                            $sent_to_login_id   =   Login::where([
                                'user_id'   =>  $sin_stud->parent_id,
                                'user_type' =>  "parent",
                            ])->first(['id']);
                            if ($sent_to_login_id) {
                                $newEmail = new SentMail;
                                $newEmail->email_from = $user_from;
                                $newEmail->email_to = $details['toEmail'];
                                $newEmail->subject = $details['subject'];
                                $newEmail->message = $details['body'];
                                $newEmail->attachment = $details['file_name'];
                                $newEmail->type = "Custom Email";
                                $newEmail->email_from_id = Auth::id();
                                $newEmail->email_to_id = $sent_to_login_id->id;
                                $newEmail->save();
                            }
                            //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                        }
                    }
                }
            }
            elseif($pub_type=="direct_email"){
                $login = DB::table('logins')
                    ->where([
                        'unique_id' => $request->unique_id
                    ])->first();

                /*$all_students = DB::table('admitted_students as ads')
                    ->join('academic_student_sessions as ass', 'ass.id', '=', 'ads.session_id')
                    ->where([
                        ['ass.session_id', $this->currentSessionId],
                        ['ads.id', $login->user_id],
                        ['ass.status', "active"],
                        ['ass.deleted_at', null],
                        ['ads.status', "active"],
                        ['ads.deleted_at', null]
                    ])
                    ->select('ads.id','ads.parent_id')
                    ->first();*/
                $sent_to_login_id   =   Login::where([
                    'user_id'   =>  $login->user_id,
                ])->first(['id']);

                $details['toEmail'] = MyHelper::getUserContactDetail($login->user_type, $login->user_id, "email");
              //  dd($details);
                if ($sent_to_login_id) {
                    $newEmail = new SentMail;
                    $newEmail->email_from = $user_from;
                    $newEmail->email_to = $details['toEmail'];
                    $newEmail->attachment = $details['file_name'];
                    $newEmail->type = "Custom Email";
                    $newEmail->subject = $details['subject'];
                    $newEmail->message = $details['body'];
                    $newEmail->type = "Custom Email";
                    $newEmail->email_from_id = Auth::id();
                    $newEmail->email_to_id = $login->id;
                //    dd($newEmail);
                    $newEmail->save();
                }
            }
            else{
                dd("aa");
            }
            //dd($section_ids);
            //student-parent start
            if ($pub_type!=="all" && $pub_type!=="direct_email") {
                if ($students || $parents) {
                    //foreach ($section_ids as $sec_id) {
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
                    //    dd($request->students);
                        foreach ($section_studs as $sin_stud) {
                            if ($students) {
                                $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                if ($details['toEmail'] <> null) {
                                    $newEmail = new SentMail;
                                    $newEmail->email_from = $user_from;
                                    $newEmail->email_to = $details['toEmail'];
                                    $newEmail->subject = $details['subject'];
                                    $newEmail->message = $details['body'];
                                    $newEmail->attachment = $details['file_name'];
                                    $newEmail->type = "Custom Email";
                                    $newEmail->email_from_id = Auth::id();
                                    $sent_to_login_id   =   Login::where([
                                        'user_id'   =>  $sin_stud->id,
                                        'user_type' =>  "student",
                                    ])->first(['id']);
                                    $newEmail->email_to_id = $sent_to_login_id->id;
                                    $newEmail->save();
                                    //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                                }
                                else{

                                    if (!$parents) {
                                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                       // dd($details);
                                        if ($details['toEmail'] <> null) {
                                            $newEmail = new SentMail;
                                            $newEmail->email_from = $user_from;
                                            $newEmail->email_to = $details['toEmail'];
                                            $newEmail->subject = $details['subject'];
                                            $newEmail->message = $details['body'];
                                            $newEmail->attachment = $details['file_name'];
                                            $newEmail->type = "Custom Email";
                                            $newEmail->email_from_id = Auth::id();
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->parent_id,
                                                'user_type' => "parent",
                                            ])->first(['id']);
                                            $newEmail->email_to_id = $sent_to_login_id->id;
                                            $newEmail->save();
                                            //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                                        }
                                    }
                                }
                            }
                            if ($parents) {
                                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                if ($details['toEmail'] <> null) {
                                    $newEmail = new SentMail;
                                    $newEmail->email_from = $user_from;
                                    $newEmail->email_to = $details['toEmail'];
                                    $newEmail->subject = $details['subject'];
                                    $newEmail->message = $details['body'];
                                    $newEmail->attachment = $details['file_name'];
                                    $newEmail->type = "Custom Email";
                                    $newEmail->email_from_id = Auth::id();
                                    $sent_to_login_id   =   Login::where([
                                        'user_id'   =>  $sin_stud->parent_id,
                                        'user_type' =>  "parent",
                                    ])->first(['id']);
                                    $newEmail->email_to_id = $sent_to_login_id->id;
                                    $newEmail->save();
                                    //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                                }
                            }
                        }
                    }
                    elseif($request->Select_Student == "All_students"){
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
                            ->whereIn('ass.section_id', $section_ids)
                            ->select('ads.id', 'ads.parent_id')
                            ->get();
                      //  dd($section_studs);
                        foreach ($section_studs as $sin_stud) {
                            $check_active   =   MyHelper::retrieveUserStatus("student",$sin_stud->id);
                            if($check_active->status=="active") {
                                if ($students) {
                                    $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                    if ($details['toEmail'] <> null) {
                                        $newEmail = new SentMail;
                                        $newEmail->email_from = $user_from;
                                        $newEmail->email_to = $details['toEmail'];
                                        $newEmail->subject = $details['subject'];
                                        $newEmail->message = $details['body'];
                                        $newEmail->attachment = $details['file_name'];
                                        $newEmail->type = "Custom Email";
                                        $newEmail->email_from_id = Auth::id();
                                        $sent_to_login_id   =   Login::where([
                                            'user_id'   =>  $sin_stud->id,
                                            'user_type' =>  "student",
                                        ])->first(['id']);
                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                        $newEmail->save();
                                        //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                                    }
                                    else{

                                        if (!$parents) {
                                            $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                            if ($details['toEmail'] <> null) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $details['subject'];
                                                $newEmail->message = $details['body'];
                                                $newEmail->attachment = $details['file_name'];
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $sent_to_login_id = Login::where([
                                                    'user_id' => $sin_stud->parent_id,
                                                    'user_type' => "parent",
                                                ])->first(['id']);
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                                //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    //}
                    //student-parent end
                }
            }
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
                    $details['toEmail'] = MyHelper::getUserContactDetail("teacher", $sin_tea->id, "email");
                    if ($details['toEmail'] <> null) {
                        $sent_to_login_id   =   Login::where([
                            'user_id'   =>  $sin_tea->id,
                            'user_type' =>  "teacher",
                        ])->first(['id']);
                        if ($sent_to_login_id) {
                            $newEmail = new SentMail;
                            $newEmail->email_from = $user_from;
                            $newEmail->email_to = $details['toEmail'];
                            $newEmail->subject = $details['subject'];
                            $newEmail->message = $details['body'];
                            $newEmail->attachment = $details['file_name'];
                            $newEmail->type = "Custom Email";
                            $newEmail->email_from_id = Auth::id();
                            $newEmail->email_to_id = $sent_to_login_id->id;
                            $newEmail->save();
                        }
                        //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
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
                    $details['toEmail'] = MyHelper::getUserContactDetail("staff", $sin_staff->id, "email");
                    if ($details['toEmail'] <> null) {
                        $sent_to_login_id   =   Login::where([
                            'user_id'   =>  $sin_staff->id,
                            'user_type' =>  "staff",
                        ])->first(['id']);
                        if ($sent_to_login_id) {
                            $newEmail = new SentMail;
                            $newEmail->email_from = $user_from;
                            $newEmail->email_to = $details['toEmail'];
                            $newEmail->subject = $details['subject'];
                            $newEmail->message = $details['body'];
                            $newEmail->attachment = $details['file_name'];
                            $newEmail->type = "Custom Email";
                            $newEmail->email_from_id = Auth::id();
                            $newEmail->email_to_id = $sent_to_login_id->id;
                            $newEmail->save();
                        }
                        //SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                    }
                }
                //staff end
            }

            if ($request->custom_emails<>null){
                $emails =   explode(',', $request->custom_emails);
                foreach ($emails as $email) {
                    if ($email <> null) {
                        $details['toEmail'] = $email;
                        $newEmail = new SentMail;
                        $newEmail->email_from   = $user_from;
                        $newEmail->email_to     = $details['toEmail'];
                        $newEmail->subject      = $details['subject'];
                        $newEmail->message      = $details['body'];
                        $newEmail->attachment   = $details['file_name'];
                        $newEmail->type         = "Custom Email";
                        $newEmail->save();
                        SendEmailJob::dispatch($details)->delay(now()->addSeconds(5));
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Email sent successful');
        }
        catch (\Exception $e){
            DB::rollBack();
//            dd($e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, [
            'path' => Paginator::resolveCurrentPath()
        ]);
    }

}

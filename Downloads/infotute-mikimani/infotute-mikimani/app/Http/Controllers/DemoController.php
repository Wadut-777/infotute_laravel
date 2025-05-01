<?php

namespace App\Http\Controllers;

use App\Jobs\otpJob;
use App\Login;
use App\mobileVerificationOtp;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\Department;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Finance\FinanceInvoiceStudentItemDiscount;
use App\models\GroupType;
use App\models\Settings\OrganizationSettings;
use App\models\Settings\TermCondition;
use App\models\SMS\SMSSettings;
use App\models\Students\AdmittedStudent;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use App\Services\SMSService;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class DemoController extends Controller{

    public function vuejschart(){
        return view('Test.vuechartjs');
    }

    public function index(){
        return view('Test.typeahead');
    }

    public function autocomplete(Request $request)
    {
        //dd($request->all());
        $data = Department::select("name")
            ->where("name","LIKE","%{$request->query1}%")
            ->get();

        return response()->json($data);
    }

    public function demoTest(Request $request){
        return view('demo');
    }

    public function demoTestPost(Request $request){
        dd($request->all());
    }

    public function checking()
    {
        dd(MyHelper::uniqueIdForAll("parent"));
    }


    //otp function
    public function generateOtpFunction(Request $request)
    {
       if($request->type=='student') {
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

                   $students = $students . $student_name['first_name'] . ' '. $student_name['middle_name'] . ' ' . $student_name['last_name'] . ' ' . $section->name . ' ' . $class->name . '    ';

               }

               //dd($students);

               return response([
                   'status' => 'p',
                   'msg' => 'Mobile number already in use for parents',
                   'user' => DB::table('parents')->where(['mobile' => $request->contact, 'deleted_at' => null])->select('id', 'father_name', 'mother_name')->first(),
                   'student_name' => $students,

               ]);
           }
       }
        else{
            if (DB::table('parents')->where(['mobile' => $request->contact, 'deleted_at' => null])->exists()) {
                return response([
                    'status' => 0,
                    'msg' => 'Mobile number already in use for parents',
                ]);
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
                return response([
                    'status' => 0,
                    'msg' => 'Mobile number already in use for teacher'.'('.$user.', '.$login_id->unique_id.')',
                    'user'  =>  []
                ]);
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
                return response([
                    'status' => 0,
                    'msg' => 'Mobile number already in use for student'.'('.$user.', '.$login_id->unique_id.')',
                    'user'  =>  []
                ]);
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
                return response([
                    'status' => 0,
                    'msg' => 'Mobile number already in use for staff'.'('.$user.', '.$login_id->unique_id.')'
                ]);
            }
        }

        $pre = DB::table('dynamic_fields')
            ->join('pre_admission_value_datas','pre_admission_value_datas.dynamic_field_id','dynamic_fields.id')
            ->where(['pre_admission_value_datas.value' => $request->contact,'pre_admission_value_datas.deleted_at' => null])
            ->exists();

        if($pre)
        {
            return response([
                'status' => 0,
                'msg' => 'Mobile number already in use for pre-admissions'
            ]);
        }

        //pre admission submittion
        if(DB::table('pre_admission_submissions')->where(['mobile' => $request->contact,'deleted_at' => null])->exists())
        {
            return response([
                'status' => '0',
                'msg' => 'Mobile number already in use for pre-admissions'
            ]);
        }

        $generator = "1357902468";
        $generatedOtp = "";

        for ($i = 1; $i <= 4; $i++)
        {
            $generatedOtp .= substr($generator, (rand()%(strlen($generator))), 1);
        }

        $checkSMSSetting   =    SMSSettings::first();
        if ($checkSMSSetting->status == 1) {
            $check_institute_code   =   OrganizationSettings::where('key','inst_short_code')->first();
            if ($check_institute_code) {
                $result = $generatedOtp . " is your OTP to register by Infotute under $check_institute_code->value.";
//                $result = "Your Son/Daughter has checked in at DJSD at 2023-04-22 7.29 AM and his/her attendance is recorded for the day by the class teacher, by INFOTUTE.";
            }

            $details['toSMS'] = $request->contact;
            $details['body'] = $result;

            //queue working
            otpJob::dispatch($details)->delay(now()->addSeconds(5));
//        SMSService::sendCustomSMS($request->contact,$result);
        }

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


        if ($checkSMSSetting){
            if ($checkSMSSetting->status == 0) {
                $message = "otp sent: $generatedOtp";
            } else {
                if ($checkSMSSetting->total_sms>0) {
                    $message = "otp sent";
                    $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                    $checkSMSSetting->update();
                }
                else{
                    $message    =   "Low SMS Credit";
                }
            }
        }
        else{
            $message    =   "otp sent: $generatedOtp";
        }

        return response([
            'status' => 1,
            'msg' => $message
            //'msg' => "otp sent: $generatedOtp"
        ]);
    }

    //verify otp
    public function verifyMobileOtp(Request $request)
    {
//        dd($request);
        $otpData = [];
        $otpData = mobileVerificationOtp::where([
            'otp'    => $request->otp,
            'phone'  => $request->contact,
            'status' => 0
        ])->first();

        if($otpData != null)
        {
            $currentTime = Carbon::now();
            $startTime = Carbon::parse($otpData->start_time);
            $endTime = Carbon::parse($otpData->endTime);

            $diff =  $startTime->diffInMinutes($currentTime);
//            dd($diff,$endTime,$startTime,$currentTime);

            if($diff <= 30)
            {
                $otpData->status = 1;
                if($otpData->update())
                {
                    return response(['status' => "updated and in between"]);
                }
                else
                {
                    return response(['status' => "not updated and in between"]);
                }
            }
            else
            {
                return response(['status' => "not in between"]);
            }
        }
        else
        {
            return response(['status' => "no otp"]);
        }
    }

    public function testLink()
    {
        dd(MyHelper::invoiceIdForAll());
    }

    //school terms
    public function schoolTerms(Request $request)
    {
        $myvalue    =   "";
        $subject   =   "";
        $check  =   TermCondition::where(['id' => $request->id])->first();
        if ($check){
            $myvalue    =   $check->value;
            $subject    =   $check->subject;
        }
        return view('auth.school_terms',[
            'myvalue'   =>  $myvalue,
            'subject'   =>  $subject
        ]);
    }

    public function dbFields(){
        //if (request()->getHttpHost() === 'dev2.infotute.com' || request()->getHttpHost()==="infotute.abi.com") {
            $groupType = GroupType::where('group_type', '=', "student")->first();
            $dynamicFields = DB::table('dynamic_fields as df')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', '=', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
                ->where([
                    'dg.group_type_id' => $groupType->id,
                    'df.deleted_at' => null,
                    'dg.deleted_at' => null,
                    'ft.deleted_at' => null,
                ])
                ->select('df.label_name', 'ft.field_type', 'df.field_id', 'df.id as dfId')
                ->orderBy('df.label_name', 'ASC')
                ->get()
                ->toArray();
//        dd($dynamicFields);
            $images_urls = [
                [
                    'dfId' => 1,
                    "field_id" => "student_photo",
                    'url' => "https://thumbs.dreamstime.com/z/happy-children-girls-girlfriend-schoolgirl-student-elementary-school-happy-children-girlfriend-schoolgirl-student-elementary-121447690.jpg"
                ],
                [
                    'dfId' => 2,
                    "field_id" => "student_sign",
                    'url' => "https://static.cdn.wisestamp.com/wp-content/uploads/2020/08/Oprah-Winfrey-Signature-1.png"
                ],
                [
                    'dfId' => 3,
                    "field_id" => "student_qr",
                    'url' => "https://upload.wikimedia.org/wikipedia/commons/thumb/d/d0/QR_code_for_mobile_English_Wikipedia.svg/1200px-QR_code_for_mobile_English_Wikipedia.svg.png"
                ],
                [
                    'dfId' => 4,
                    "field_id" => "student_barcode",
                    'url' => "https://www.incimages.com/uploaded_files/image/1920x1080/*Barcode_32896.jpg"
                ]
            ];
            $images_base64 = [
                [
                    'dfId' => 1,
                    "field_id" => "student_sign",
                    'url' => "data:image/png;base64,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"
                ],
                [
                    'dfId' => 2,
                    "field_id" => "student_photo",
                    'url' => "data:image/jpeg;base64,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"
                ],
                [
                    'dfId' => 3,
                    "field_id" => "student_barcode",
                    'url' => "data:image/png;base64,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"
                ],
                [
                    'dfId' => 4,
                    "field_id" => "student_qr",
                    'url' => "data:image/png;base64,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"
                ]
            ];
            $data = [
                'dynamicFields' => $dynamicFields,
                'images_urls' => $images_urls,
                'images_base64' => $images_base64
            ];
            return response()->json([
                'status' => "success",
                'dynamicFields' => $dynamicFields,
                'images_urls' => $images_urls,
                'images_base64' => $images_base64
                //'data' => $data
            ]);
        //}
    }

    public function template(Request $request){
//        dd(request()->getHttpHost());
        if (request()->getHttpHost() === 'dev2.infotute.com' || request()->getHttpHost()==="infotute.abi.com") {
            $data = [
                'id' => 1,
                "data" => json_decode('{"state":{"objects":[{"type":"image","originX":"left","originY":"top","left":40,"top":30,"width":800,"height":600,"fill":"rgb(0,0,0)","stroke":null,"strokeWidth":1,"strokeDashArray":null,"strokeLineCap":"butt","strokeLineJoin":"miter","strokeMiterLimit":10,"scaleX":0.9,"scaleY":0.9,"angle":0,"flipX":false,"flipY":false,"opacity":1,"shadow":null,"visible":true,"clipTo":null,"backgroundColor":"","fillRule":"nonzero","globalCompositeOperation":"source-over","selectable":false,"name":"image","src":"data:image/jpeg;base64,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AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAf/9k=","filters":[],"crossOrigin":"","alignX":"none","alignY":"none","meetOrSlice":"meet"},{"type":"i-text","originX":"left","originY":"top","left":95.66,"top":173.53,"width":121.11,"height":43.26,"fill":"#fff","stroke":null,"strokeWidth":1,"strokeDashArray":null,"strokeLineCap":"butt","strokeLineJoin":"miter","strokeMiterLimit":10,"scaleX":1,"scaleY":1,"angle":0,"flipX":false,"flipY":false,"opacity":1,"shadow":null,"visible":true,"clipTo":null,"backgroundColor":"","fillRule":"nonzero","globalCompositeOperation":"source-over","selectable":true,"name":"text","text":"Class X A","fontSize":33.005893909626714,"fontWeight":400,"fontFamily":"Dancing Script","fontStyle":"","lineHeight":1.16,"textDecoration":"","textAlign":"left","textBackgroundColor":"","styles":{"0":{"1":{},"2":{},"3":{},"4":{},"5":{},"6":{},"7":{},"8":{},"9":{}}}},{"type":"image","originX":"left","originY":"top","left":436.9,"top":436.58,"width":318,"height":159,"fill":"rgb(0,0,0)","stroke":null,"strokeWidth":1,"strokeDashArray":null,"strokeLineCap":"butt","strokeLineJoin":"miter","strokeMiterLimit":10,"scaleX":0.56,"scaleY":0.56,"angle":0,"flipX":false,"flipY":false,"opacity":1,"shadow":null,"visible":true,"clipTo":null,"backgroundColor":"","fillRule":"nonzero","globalCompositeOperation":"source-over","selectable":true,"name":"image","src":"data:image/png;base64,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","filters":[],"crossOrigin":"","alignX":"none","alignY":"none","meetOrSlice":"meet"},{"type":"image","originX":"left","originY":"top","left":487.07,"top":150.57,"width":203,"height":260,"fill":"rgb(0,0,0)","stroke":null,"strokeWidth":1,"strokeDashArray":null,"strokeLineCap":"butt","strokeLineJoin":"miter","strokeMiterLimit":10,"scaleX":0.72,"scaleY":0.72,"angle":0,"flipX":false,"flipY":false,"opacity":1,"shadow":null,"visible":true,"clipTo":null,"backgroundColor":"","fillRule":"nonzero","globalCompositeOperation":"source-over","selectable":true,"name":"image","src":"data:image/jpeg;base64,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","filters":[],"crossOrigin":"","alignX":"none","alignY":"none","meetOrSlice":"meet"}],"background":""},"index":1,"canvasWidth":800,"canvasHeight":600}', true),
            ];

            return response()->json([
                'status' => "success",
                'template' => $data
            ]);
        }
    }

    public function zipDownload(Request $request){
            $zip      = new ZipArchive;
            $date   =  Carbon::now()->format('d-m-Y H:i:s');
            $name   =   "attachment_$date";
            $fileName = $name.".zip";
//            dd($date,$name);
        try {


            if ($zip->open(public_path('/storage/custom_templates/zip_files/' . $fileName), ZipArchive::CREATE) === TRUE) {
                for ($i = 0; $i < 3; $i++) {
                    $info = new \SplFileInfo(public_path('public/custom_templates/templates_result_images/image_0dpJxXk7RG4AY5jPQ89a_1636781359.png'));
//                dd($info);
                    $files = File::files(public_path('/storage/custom_templates/templates_result_images'));
//                dd($files,$info);
                    $relativeName = basename($info);
                    $zip->addFile($info, $relativeName);
                }
                /*foreach ($files as $key => $value) {
                    $relativeName = basename($value);
                    dd($relativeName,$value);
                }*/
//                dd(Storage::get('public/custom_templates/templates_result_images/image_0dpJxXk7RG4AY5jPQ89a_1636781359.png'));
                $single_file = Storage::get('public/custom_templates/templates_result_images/image_0dpJxXk7RG4AY5jPQ89a_1636781359.png');
                /*$single_file    =   Storage::url('/custom_templates/templates_result_images/image_0dpJxXk7RG4AY5jPQ89a_1636781359.png');
                $relativeName = basename($single_file);
                $zip->addFile($single_file, $relativeName);*/
                $zip->close();
            }
            return response()->download(public_path('/storage/custom_templates/zip_files/' . $fileName));
        }
        catch (\Exception $e){
            dd($e->getMessage());
        }


    }
    public function zipDownloadDirectory(Request $request){
        $zip      = new ZipArchive;
        $myFileName = "attachment.zip";
        if ($zip->open(public_path('/storage/custom_templates/zip_files/'.$myFileName), ZipArchive::CREATE) === TRUE) {
            $files = File::files(public_path('/storage/custom_templates/templates_result_images/'));
            foreach ($files as $key => $value) {
                $relativeName = basename($value);
                $zip->addFile($value, $relativeName);
            }
            $zip->close();
        }
        return response()->download(public_path('/storage/custom_templates/zip_files/'.$myFileName));
    }

    public function deleteErrorSectionTable(){
        $allSectionTimeTable    =   SectionTimeTable::all();
        $i=0;
        foreach ($allSectionTimeTable as $sin){
            if (Carbon::parse($sin->date)->format('l')!==$sin->day){
                $i++;
                SectionTimeTable::destroy($sin->id);
            }
        }
        dd($i);
    }

    public function testDiscount(){
//        dd('aa');
        $dis_applied    =   DB::table('finance_fees_discounts as fees')
            ->join('finance_fees_items_discounts as dis','fees.id','=','dis.discount_id')
            ->join('finance_fees_student_discounts as ffsd','dis.discount_id','=','ffsd.discount_id')
            ->where([
                'dis.item_id'   =>  201,
                'ffsd.student_id'   =>  1462,
                'ffsd.deleted_at'   =>  null,
                'dis.deleted_at'   =>  null,
                'fees.deleted_at'   =>  null
            ])->get();
        foreach ($dis_applied as $stdDis){
            if (!FinanceInvoiceStudentItemDiscount::where([
                'item_id'        => $stdDis->item_id,
                'discount_id'    => $stdDis->discount_id
            ])->exists()) {
                $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                $saveDisStudent->item_id        = $stdDis->item_id;
                $saveDisStudent->discount_id    = $stdDis->discount_id;
                $saveDisStudent->percentage     = $stdDis->percentage;
                $saveDisStudent->type           = $stdDis->type;
                $saveDisStudent->save();
            }
        }
        dd(count($dis_applied));
    }

    public function chartjs(){
        $users = User::select(DB::raw("COUNT(*) as count"), DB::raw("MONTHNAME(created_at) as month_name"))

            ->whereYear('created_at', date('Y'))

            ->groupBy(DB::raw("Month(created_at)"))

            ->pluck('count', 'month_name');



        $labels = $users->keys();

        $data = $users->values();



        return view('chartjs.chartjs', compact('labels', 'data'));
    }
}

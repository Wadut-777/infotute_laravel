<?php

namespace App\Services;

use App\Login;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\AcademicSession\SessionClass;
use App\models\AcademicSession\SessionClassCategory;
use App\models\AcademicSession\SessionCourse;
use App\models\AcademicSession\SessionSection;
use App\models\AcademicSession\SessionSpecialization;
use App\models\AcademicSession\SessionSubject;
use App\models\AssessmentGradings\Assessment;
use App\models\AssessmentGradings\AssessmentCategoryClassSubjectLink;
use App\models\AssessmentGradings\AssessmentClassSubjectLink;
use App\models\AssessmentGradings\AssessmentLinkStatus;
use App\models\AssessmentGradings\Category;
use App\models\AssessmentGradings\Grade;
use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\GradePeriodClassSubjectLink;
use App\models\AssessmentGradings\GradePeriodFee;
use App\models\AssessmentGradings\GradeSetting;
use App\models\AssessmentGradings\GradeValue;
use App\models\AssessmentGradings\Remark;
use App\models\AssessmentGradings\RemarkElement;
use App\models\AssessmentGradings\SectionGpResult;
use App\models\AssessmentGradings\SkillElement;
use App\models\AssessmentGradings\SkillSection;
use App\models\AssessmentGradings\SkillStudent;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\AssessmentGradings\StudentCategoryGradeValue;
use App\models\AssessmentGradings\StudentGpAttendance;
use App\models\AssessmentGradings\StudentGpResult;
use App\models\AssessmentGradings\StudentSubjectRemark;
use App\models\Asset\AssetCopy;
use App\models\Attendance\AttendanceStatus;
use App\models\Attendance\StaffAttendance;
use App\models\Attendance\StudentAttendance;
use App\models\Attendance\TeacherAttendance;
use App\models\Badges\BadgeAutoIssue;
use App\models\Badges\BadgeManualIssue;
use App\models\Badges\BadgesAssign;
use App\models\Book\BookAuthor;
use App\models\Clas;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\Communications\BirthdayNotification;
use App\models\Communications\BirthdayNotificationUser;
use App\models\CustomTemplate\CustomTemplate;
use App\models\CustomTemplate\CustomTemplateClass;
use App\models\CustomTemplate\CustomTemplateResult;
use App\models\Department;
use App\models\DynamicField;
use App\models\DynamicFields\DynamicFieldUserData;
use App\models\DynamicGroup;
use App\models\Examination\ExamPlan;
use App\models\Examination\ExamPlanGradePeriod;
use App\models\FieldOption;
use App\models\FieldRule;
use App\models\FieldType;
use App\models\FieldValidation;
use App\models\Finance\FinanceAccount;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceFeesDiscount;
use App\models\Finance\FinanceFeesItemsDiscount;
use App\models\Finance\FinanceFeesStudentDiscount;
use App\models\Finance\FinanceFeeTax;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceInvoiceItemTax;
use App\models\Finance\FinanceInvoicePayment;
use App\models\Finance\FinanceInvoiceStudentItemDiscount;
use App\models\Finance\FinanceSetting;
use App\models\Finance\LateFeeInvoice;
use App\models\Finance\Multipayment;
use App\models\Finance\MultipaymentInvoice;
use App\models\Finance\Wallet\Wallet;
use App\models\Finance\Wallet\WalletCredit;
use App\models\Finance\Wallet\WalletDebit;
use App\models\GroupType;
use App\models\Hostel\HostelRoomPayment;
use App\models\Hrms\LeaveRequest;
use App\models\Library\BookCopy;
use App\models\Library\BookCopyCondition;
use App\models\Library\BookIssueMaster;
use App\models\Library\BookStockHistory;
use App\models\Library\LibraryMember;
use App\models\LMS\LMSAssignment;
use App\models\LMS\LMSAssignmentAttempt;
use App\models\LMS\LMSPost;
use App\models\LMS\LMSPostComment;
use App\models\LMS\LMSQuestionFileType;
use App\models\LMS\LMSQuizSelectedQuestion;
use App\models\LMS\LMSQuizStudentAnswer;
use App\models\LMS\LMSWorkshop;
use App\models\LMS\LMSWorkshopAttempt;
use App\models\Mails\SentMail;
use App\models\OnlineClass\BigBlueButtonSectionLink;
use App\models\Parents\ParentGuardian;
use App\models\PreAdmissions\PreAdmissionSubmission;
use App\models\PreAdmissions\PreAdmissionValueData;
use App\models\Report\FieldDisplayType;
use App\models\RFID\MapRFIDUser;
use App\models\SchoolStructure\RoomBench;
use App\models\SchoolStructure\SchoolRoom;
use App\models\Section;
use App\models\Settings\EmptyTableMessage;
use App\models\Settings\Holiday;
use App\models\Settings\OnlineStatus;
use App\models\SMS\CustomSMSTemplate;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Students\StudentInsert;
use App\models\Subject;
use App\models\Teacher\TeacherSectionCapable;
use App\models\Teachers\Teacher;
use App\models\Teachers\TeacherInsert;
use App\models\Transport\PaymentBusFare;
use App\models\User\UserType;
use App\OnlineAttendance;use App\UniqueIdAll;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;use Intervention\Image;
use Vinkla\Hashids\Facades\Hashids;

Class MyHelper{

    public static function systemVersion(){
        return "Version 11.39.22";
    }

    public static function currentSessionIdSession(){
        $currentSessionIdFromSess = Session::get('acc_session');
        if ($currentSessionIdFromSess==null){
            $currentSessionIdFromSess = self::currentSessionId();
        }
        return $currentSessionIdFromSess;
    }

    public static function getUserRFID($type,$typeId){
        $retrieverfid   =   MapRFIDUser::where([
            'user_type'     =>  $type,
            'user_type_id'  =>  $typeId,
            'acc_sess_id'   =>  self::currentAcademicSessionId()
        ])->first();
        if ($retrieverfid){
            return $retrieverfid->RFID;
        }
        return null;
    }

    public static function getUserDetailFromAuth($auth_id){
        $myauth   =   Login::findOrFail($auth_id,['user_type','user_id']);
        if ($myauth){
            return $myauth;
        }
    }

    public static function templateResult($temp_id,$type,$user_type,$user_type_id){
        $temp_id         =   Hashids::decode($temp_id)[0];
        $user_type_id    =   Hashids::decode($user_type_id)[0];
    //    dd($temp_id,$user_type,$user_type_id,$type);
        $check  =   CustomTemplateResult::where([
            'cus_temp_id'  =>  $temp_id,
            'type'          =>  $user_type,
            'type_id'       =>  $user_type_id,
        ])->first();
       // dd($check);
        $path = '/storage/custom_templates/templates_result_images/';

        if ($check){
            if ($type=="image"){
                $login = Login::where(['user_id'=>$user_type_id, 'user_type'=>$user_type,])->first();
                $ext = pathinfo($path.$check->image_name, PATHINFO_EXTENSION);
              //  dd($ext);
                $url    =   asset($path.$check->image_name);
                return $url;
            }
            else if ($type=="pdf"){

            }
            else{
                return null;
            }
        }
        else{
            return null;
        }
    }

    /*public static function customTemplateUrl(){
        return  "http://template.abi.com/";
        //return  "http://localhost:4000/";
    }*/


    public static function getSectionOnlineClassLink($secId,$sessId)
    {
        $sess_sec_id    =   SessionSection::where([
            'acc_session_id'    =>  $sessId,
            'section_id'        =>  $secId,
        ])->first();


//        $check  =   BigBlueButtonSectionLink::findOrFail($sess_sec_id->id);
        $check  =   BigBlueButtonSectionLink::where('sess_section_id',$sess_sec_id->id)->first();
        if ($check)
        {
            return $check->link;
        }
        else
        {
            return null;
        }
    }

    public static function getBookCopiesStatus($bookId,$status=null){
        if ($status==null){
            $myCount    =   BookCopy::where([
                'book_id'  =>  $bookId,
            ])->count();
        }
        else{
            $myCount    =   BookCopy::where([
                'book_id'  =>  $bookId,
                'book_copy_status'    =>  $status
            ])->count();
        }
        return $myCount;
    }

    public static function getUserDyFdValue($type,$type_id,$dy_fd_id){
        if($type=="student"){
            $myValue = DB::table('admitted_students as ads')
                ->join('student_inserts as si', 'ads.id', 'si.student_id')
                ->where([
                    'si.dynamic_field_id'  =>  $dy_fd_id,
                    'si.student_id'        =>  $type_id,
                    'ads.status'           =>  "active",
                    'si.deleted_at'        =>  null,
                    'ads.deleted_at'       =>  null,
                ])
                ->select('si.student_id', 'si.value')
                ->first();
            if ($myValue){
                return $myValue->value;
            }
            else{
                return "";
            }
        }
        else if($type=="teacher"){
            $myValue = DB::table('teachers as t')
                ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
                ->where([
                    'dynamic_field_id'  =>   $dy_fd_id,
                    'ti.teacher_id'     =>  $type_id,
                    't.status'          =>  "active",
                    't.deleted_at'      =>  null,
                    'ti.deleted_at'     =>  null,
                ])
                ->select('ti.teacher_id', 'ti.value')
                ->first();
            if ($myValue){
                return $myValue->value;
            }
            else{
                return "";
            }
        }
        else if($type=="staff"){
            $myValue = DB::table('dynamic_field_users as dfu')
                ->join('dynamic_field_user_datas as dfud','dfu.id','dfud.user_id')
                ->where([
                    'dynamic_field_id'  =>   $dy_fd_id,
                    'dfud.user_id'      =>  $type_id,
                    'dfu.status'        =>  "active",
                    'dfu.deleted_at'    =>  null,
                    'dfud.deleted_at'   =>  null,
                ])
                ->select('dfud.user_id','dfud.value')
                ->first();
            if ($myValue){
                return $myValue->value;
            }
            else{
                return "";
            }
        }
        else if($type=="pre-admission"){
            $myValue = DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where([
                    'dynamic_field_id'          =>   $dy_fd_id,
                    'data.pre_admission_id'     =>  $type_id,
                    //'dfu.status'                =>  "active",
                    'sub.deleted_at'            =>  null,
                    //'dfud.deleted_at'           =>  null,
                ])
                ->select('sub.id', 'data.value')
                ->first();
            if ($myValue){
                return $myValue->value;
            }
            else{
                return "";
            }
        }
        else{
            return null;
        }
    }

    public static function getUserDyFdLabelValue($type,$type_id,$label_name){
        if($type=="student"){
            $groupType = GroupType::where('group_type', "student")->first();
            $dynamic_field = DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                ->where([
                    'dynamic_groups.group_type_id' => $groupType->id,
//                    'dynamic_groups.status' => "active",
                    'df.status' => "active",
                    'dynamic_groups.deleted_at' => null,
                    'df.deleted_at' => null,
                    'label_name'    =>  $label_name
                ])
                //->where('df.map_to_student','<>',null)
                ->select('df.id','df.field_id','field_types.field_type','field_rules.rule_type')
                ->first();
            if ($dynamic_field){
                //parent
                $field_id   =   $dynamic_field->field_id;
                if ($field_id=="parent_mother_name"||$field_id=="parent_father_name"||$field_id=="parent_email"||$field_id=="parent_phone"){
                    $admitted_std   =   AdmittedStudent::findOrFail($type_id,['parent_id']);
                    $parent =   ParentGuardian::findOrFail($admitted_std->parent_id);
                    if ($field_id=="parent_mother_name"){
                        return  $parent->mother_name;
                    }
                    elseif ($field_id=="parent_father_name"){
//                        dd($parent->father_name);
                        return  $parent->father_name;
                    }
                    elseif($field_id=="parent_email"){
                        return  $parent->email;
                    }
                    elseif ($field_id=="parent_phone"){
                        return  $parent->mobile;
                    }
                    else{
                        return "";
                    }
                }
                else {
                    $myValue = DB::table('admitted_students as ads')
                        ->join('student_inserts as si', 'ads.id', 'si.student_id')
                        ->where([
                            'si.dynamic_field_id' => $dynamic_field->id,
                            'si.student_id' => $type_id,
                            'ads.status' => "active",
                            'si.deleted_at' => null,
                            'ads.deleted_at' => null,
                        ])
                        ->select('si.student_id', 'si.value')
                        ->first();
                    if ($myValue) {
                        if ($dynamic_field->field_type=="text"||$dynamic_field->field_type=="textarea"||$dynamic_field->field_type=="file"){
                            if($dynamic_field->rule_type=="date"){
                                try{
                                    return Carbon::parse($myValue->value)->format('d-M-Y');
                                }
                                catch (\Exception $e){
                                    return $myValue->value;
                                }
                            }
                            else {
                                return $myValue->value;
                            }
                        }
                        elseif($dynamic_field->field_type=="select"||$dynamic_field->field_type=="radio"){
                            $value =   FieldOption::findOrFail($myValue->value,['option_name']);
                            return  $value->option_name;

                        }
                        elseif($dynamic_field->field_type=="checkbox"){
                            return "checkbox";
                        }
                        else{
                            return "";
                        }

                    } else {
                        return "";
                    }
                }
            }
            else{
                return "";
            }
        }
        else if($type=="teacher"){
            $groupType = GroupType::where('group_type', "teacher")->first();
            $dynamic_field = DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                ->where([
                    'dynamic_groups.group_type_id' => $groupType->id,
                    'dynamic_groups.status' => "active",
                    'df.status' => "active",
                    'dynamic_groups.deleted_at' => null,
                    'df.deleted_at' => null,
                    'label_name'    =>  $label_name
                ])
                //->where('df.map_to_student','<>',null)
                ->select('df.id','df.field_id','field_types.field_type','field_rules.rule_type')
                ->first();
            if ($dynamic_field){
                    $myValue = DB::table('teachers as tea')
                        ->join('teacher_inserts as ti', 'tea.id', 'ti.teacher_id')
                        ->where([
                            'ti.dynamic_field_id' => $dynamic_field->id,
                            'ti.teacher_id' => $type_id,
                            'tea.status' => "active",
                            'ti.deleted_at' => null,
                            'tea.deleted_at' => null,
                        ])
                        ->select('ti.teacher_id', 'ti.value')
                        ->first();
                    if ($myValue) {
                        if ($dynamic_field->field_type=="text"||$dynamic_field->field_type=="textarea"||$dynamic_field->field_type=="file"){
                            if($dynamic_field->rule_type=="date"){
                                try{
                                    return Carbon::parse($myValue->value)->format('d-M-Y');
                                }
                                catch (\Exception $e){
                                    return $myValue->value;
                                }
                            }
                            else {
                                return $myValue->value;
                            }
                        }
                        elseif($dynamic_field->field_type=="select"||$dynamic_field->field_type=="radio"){
                            $value =   FieldOption::findOrFail($myValue->value,['option_name']);
                            return  $value->option_name;

                        }
                        elseif($dynamic_field->field_type=="checkbox"){
                            return "checkbox";
                        }
                        else{
                            return "";
                        }

                    } else {
                        return "";
                    }

            }
            else{
                return "";
            }
        }
        else if($type=="staff"){
            $groupType = GroupType::where('group_type', "staff")->first();
            $dynamic_field = DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                ->where([
                    'dynamic_groups.group_type_id' => $groupType->id,
                    'dynamic_groups.status' => "active",
                    'df.status' => "active",
                    'dynamic_groups.deleted_at' => null,
                    'df.deleted_at' => null,
                    'label_name'    =>  $label_name
                ])
                //->where('df.map_to_student','<>',null)
                ->select('df.id','df.field_id','field_types.field_type','field_rules.rule_type')
                ->first();
            if ($dynamic_field){
                    $myValue = DB::table('dynamic_field_users as users')
                        ->join('dynamic_field_user_datas as ui', 'users.id', 'ui.user_id')
                        ->where([
                            'ui.dynamic_field_id' => $dynamic_field->id,
                            'ui.user_id' => $type_id,
                            'users.status' => "active",
                            'ui.deleted_at' => null,
                            'users.deleted_at' => null,
                        ])
                        ->select('ui.dynamic_field_id', 'ui.value')
                        ->first();
                    if ($myValue) {
                        if ($dynamic_field->field_type=="text"||$dynamic_field->field_type=="textarea"||$dynamic_field->field_type=="file"){
                            if($dynamic_field->rule_type=="date"){
                                try{
                                    return Carbon::parse($myValue->value)->format('d-M-Y');
                                }
                                catch (\Exception $e){
                                    return $myValue->value;
                                }
                            }
                            else {
                                return $myValue->value;
                            }
                        }
                        elseif($dynamic_field->field_type=="select"||$dynamic_field->field_type=="radio"){
                            $value =   FieldOption::findOrFail($myValue->value,['option_name']);
                            return  $value->option_name;

                        }
                        elseif($dynamic_field->field_type=="checkbox"){
                            return "checkbox";
                        }
                        else{
                            return "";
                        }

                    } else {
                        return "";
                    }
                }

            else{
                return "";
            }
        }

    }

    public static function imageCompress($imageUrl,$width=500,$height=400){
        $file_headers = @get_headers($imageUrl);
        if(strpos($file_headers[0],"200")) {
            /* $img_type       = "jpeg";
             $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize($width, $height)->encode($img_type);
             $base64Image    = 'data:image/' . $img_type . ';base64,' . base64_encode($myImage);
             return $base64Image;*/
            return  $imageUrl;
        }
        else{
            return asset('/storage/male.jpg');
        }
    }

    public static function getParentStudents($parentId){
        $students   =   AdmittedStudent::where([
            'parent_id'    =>  $parentId
        ])->get();
        $parentStuds   =   [];
        foreach ($students as $std){
            /*$name   =   self::getUserDetail("student",$std->id);
            $parentStuds[]   = (object)[
                'student_name'  =>  $name,
                'student_id'    =>  $std->id
            ];*/
            //dd((object)self::singleUserDetail($std->id,'student'));
            $parentStuds[]  =   (object)self::singleUserDetail($std->id,'student');
            //dd($parentStuds);
        }
        //dd($parentStuds);
        return $parentStuds;
    }

    public static function getInvoicedetail($type,$type_id){
        if ($type=="id"){
            try {
                $invoice = FinanceInvoice::findOrfail($type_id);
                $name = self::getUserDetail($invoice->type, $invoice->type_id);
                $Student = self::singleUserDetail($invoice->type_id, $invoice->type);
                $fees_name = self::getFeesName($invoice->fees_id);
                $invoice_no = $invoice->invoice_id;
                $data = [
                    'name' => $name,
                    'class_section' => $Student['class_section'],
                    'id_no' => $Student['id_no'],
                    'invoice_no' => $invoice_no,
                    'fees_name' => $fees_name
                ];
            }
            catch(\Exception $e){
                $data = [
                    'name' => "N/A",
                    'class_section' => "N/A",
                    'id_no' => "N/A",
                    'invoice_no' => "N/A",
                    'fees_name' => "N/A"
                ];
            }
            //dd($data);
            return $data;
        }
        elseif ($type=="no"){

        }
        else{
            return "demo";
        }
    }

    public static function financeAccountCollection($accId,$today=null){
        $session    =   AcademicSession::findOrFail(Session::get('acc_session'));
//        dd($session->start_date.' 00:00:01');
        if ($today){
            $session_payment    =   DB::table('finance_fees as ff')
                ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                ->where([
                    'ff.deleted_at'     =>  null,
                    'fi.deleted_at'     =>  null,
                    'fip.deleted_at'    =>  null,
                    'ff.status'         =>  "active",
                    'fi.status'         =>  "active",
                    'fip.status'        =>  "active",
                    'fip.account_id'    =>  $accId,
                    'ff.acc_session_id' =>  self::currentSessionIdSession(),
                    /*'ff.account_id'     =>  $accId,*/
                ])
                ->whereDate('payment_date',Carbon::today())
                ->sum('fip.paid_amount');
//            dd($session_payment);
            return $session_payment;
            /*return FinanceInvoicePayment::where([
                'account_id'    =>  $accId
            ])
                ->whereDate('payment_date',Carbon::today())
                ->sum('paid_amount');*/
        }
        else{
//            dd(self::currentSessionIdSession());
            $session_payment    =   DB::table('finance_fees as ff')
                                    ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                                    ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                                    ->where([
                                        'ff.deleted_at'     =>  null,
                                        'fi.deleted_at'     =>  null,
                                        'fip.deleted_at'    =>  null,
                                        'ff.status'         =>  "active",
                                        'fi.status'         =>  "active",
                                        'fip.status'        =>  "active",
                                        'fip.account_id'    =>  $accId,
                                        'ff.acc_session_id' =>  self::currentSessionIdSession(),
                                        /*'ff.account_id'     =>  $accId,*/
                                    ])
                                    ->sum('fip.paid_amount');
//            dd($session_payment);
            return $session_payment;

            /*return FinanceInvoicePayment::where([
                'account_id'    =>  $accId
            ])
//                ->whereBetween('payment_date',['2021-11-20', '2021-11-20'])
                ->whereBetween('payment_date',[$session->start_date.' 00:00:01', $session->end_date.' 23:59:59'])
                ->sum('paid_amount');*/
        }

    }

    public static function getDynamicId($type,$length=5){
        if ($type=="library_member"){
            $prefix = "LM-".Carbon::now()->format('Y')."/";
            $gen_unique_id = $prefix . substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
            if (!LibraryMember::where('lm_unique_id', $gen_unique_id)->exists()) {
                return $gen_unique_id;
            } else {
                return self::getDynamicId($type,$length);
            }
        }
        else{
            return null;
        }
    }

    public  static function transactionId($type,$length = 8,$pre=null){
        if ($type=="transport") {
            $prefix = "tra";
            $gen_unique_id = $prefix . substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
            if (!PaymentBusFare::where('transaction_id', $gen_unique_id)->exists()) {
                return $gen_unique_id;
            } else {
                return self::transactionId($type,$length = 8);
            }
        }
        elseif ($type=="hostel") {
            $prefix = "hos";
            $gen_unique_id = $prefix . substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
            if (!HostelRoomPayment::where('transaction_id', $gen_unique_id)->exists()) {
                return $gen_unique_id;
            } else {
                return self::transactionId($type,$length = 8);
            }
        }
        elseif ($type=="fees") {
            //$prefix = "fee";
            $prefix = '';
            $gen_unique_id = $prefix . substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
            if (!FinanceInvoicePayment::where('transaction_id', $gen_unique_id)->exists()) {
                return $gen_unique_id;
            } else {
                return self::transactionId($type,$length = 8);
            }
        }
        elseif($type=="book_copy"){
            $prefix = $pre."/";
            $gen_unique_id = $prefix . substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
            if (!BookCopy::where('book_copy_unique_id', $gen_unique_id)->exists()) {
                return $gen_unique_id;
            } else {
                return self::transactionId($type,$length,$pre);
            }
        }
        elseif($type=="asset_copy"){
            $prefix = $pre."/";
            $gen_unique_id = $prefix . substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
            if (!AssetCopy::where('copy_unique_id', $gen_unique_id)->exists()) {
                return $gen_unique_id;
            } else {
                return self::transactionId($type,$length,$pre);
            }
        }
        elseif ($type=="transaction") {
            $prefix = '';
            $gen_unique_id = $prefix . substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
            if (!Multipayment::where('transaction_id', $gen_unique_id)->exists()) {
                return $gen_unique_id;
            } else {
                return self::transactionId($type);
            }
        }
        elseif ($type=="preadmission"){
            $prefix = '';
            $gen_unique_id = $prefix . substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);
            if (!PreAdmissionSubmission::where('pre_admission_no', $gen_unique_id)->exists()) {
                return $gen_unique_id;
            } else {
                return self::transactionId($type,$length);
            }
        }
        else{}
    }

    public static function checkFinanceAccount($accId){
        if (FinanceInvoicePayment::where('account_id',$accId)->exists()){
            return 1;
        }
        return 0;
    }

    public  static function invoiceIdForAll($length = 5){
        //$prefix = "";
        //$prefix = "inv";
        //$gen_unique_id = $prefix.substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);

        /*$gen_unique_id = substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);*/

        //if(!FinanceInvoice::where('invoice_id', $gen_unique_id)->exists()){

        /*if(!DB::table('finance_invoices')->where('invoice_id', $gen_unique_id)->exists()){
            if (($gen_unique_id<>null)) {
                return $gen_unique_id;
            }
            else{
                self::invoiceIdForAll();
            }
        }
        else{
            self::invoiceIdForAll();
            //self::invoiceIdForAll($length = 5);
        }*/

        $generator = "1357902468";
        $gen_unique_id = "";
        for ($i = 1; $i <= $length; $i++){
            $gen_unique_id .= substr($generator, (rand()%(strlen($generator))), 1);
        }

        if(!DB::table('finance_invoices')->where('invoice_id', $gen_unique_id)->exists()){
            /*if ($gen_unique_id==null){
                self::invoiceIdForAll();
            }
            if ($gen_unique_id==""){
                self::invoiceIdForAll();
            }*/
            return $gen_unique_id;
        }
        else{
            return self::invoiceIdForAll();
        }

    }

    public  static function uniqueIdForAll($type, $length = 4)
    {
        /*if($type == "pre-admission")
        {
            $prefix = "";
            //$prefix = "pr";
        }
        elseif($type == "student")
        {
            $prefix = "";
            //$prefix = "sd";
        }
        elseif ($type == "teacher")
        {
            $prefix = "";
            //$prefix = "te";
        }
        elseif ($type == "staff")
        {
            $prefix = "";
            //$prefix = "st";
        }
        elseif ($type == "parent")
        {
            $prefix = "";
            //$prefix = "pa";
        }
        else
        {
            return "false";
        }*/

        //$gen_unique_id = $prefix.substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);

        /*$gen_unique_id = substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);*/

        //if(!Login::where('unique_id', $gen_unique_id)->exists())
        /*if(!DB::table('logins')->where('unique_id', $gen_unique_id)->exists())
        {
            if (($gen_unique_id<>null)) {
                return $gen_unique_id;
            }
            else{
                self::uniqueIdForAll($type);
            }
        }
        else
        {
            self::uniqueIdForAll($type);
            //self::uniqueIdForAll($type,$length = 4);
//            return "demo";
//             $this->uniqueIdForAll($type,$length = 4);
        }*/

        $generator = "1357902468";
        $gen_unique_id = "";
        for ($i = 1; $i <= $length; $i++){
            $gen_unique_id .= substr($generator, (rand()%(strlen($generator))), 1);
        }
        if(!DB::table('logins')->where('unique_id', $gen_unique_id)->exists()){
            /*if ($gen_unique_id==null){
                self::uniqueIdForAll($type);
            }
            if ($gen_unique_id==""){
                self::uniqueIdForAll($type);
            }*/
            return $gen_unique_id;
        }
        else{
            return self::uniqueIdForAll($type);
        }
    }

    public static function retrieveUniqueId($type, $type_id)
    {
        $myDetail   =   Login::where([
            'user_type' =>  $type,
            'user_id'   =>  $type_id,
        ])->first();
        if ($myDetail){
            return $myDetail->unique_id;
        }
        return false;
        /*if($type == "pre-admission")
        {
            $prefix = "pr";
        }
        elseif($type == "student")
        {
            $prefix = "sd";
        }
        elseif ($type == "teacher")
        {
            $prefix = "te";
        }
        elseif ($type == "staff")
        {
            $prefix = "st";
        }
        elseif ($type == "parent")
        {
            $prefix = "pa";
        }
        else
        {
            return "false";
        }

        $gen_unique_id = $prefix.substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);

        if(!Login::where('unique_id', $gen_unique_id)->exists())
        {
            return $gen_unique_id;
        }
        else
        {
            self::uniqueIdForAll($type,$length = 4);
//            return "demo";
//             $this->uniqueIdForAll($type,$length = 4);
        }*/
    }

    public static function retrieveUserStatus($type, $type_id)
    {
        $myDetail   =   Login::where([
            'user_type' =>  $type,
            'user_id'   =>  $type_id,
        ])->first();
        if ($myDetail){
            return $myDetail;
        }
        return false;
        /*if($type == "pre-admission")
        {
            $prefix = "pr";
        }
        elseif($type == "student")
        {
            $prefix = "sd";
        }
        elseif ($type == "teacher")
        {
            $prefix = "te";
        }
        elseif ($type == "staff")
        {
            $prefix = "st";
        }
        elseif ($type == "parent")
        {
            $prefix = "pa";
        }
        else
        {
            return "false";
        }

        $gen_unique_id = $prefix.substr(str_shuffle(str_repeat($x = '0123456789', ceil($length / strlen($x)))), 1, $length);

        if(!Login::where('unique_id', $gen_unique_id)->exists())
        {
            return $gen_unique_id;
        }
        else
        {
            self::uniqueIdForAll($type,$length = 4);
//            return "demo";
//             $this->uniqueIdForAll($type,$length = 4);
        }*/
    }

    public static function checkAssessAllotted($myass){
        /*if (StudentAssessmentGradeValue::where('assessment_id',$myass)->exists()){
            return true;
        }*/
        if (AssessmentClassSubjectLink::where('assessment_id',$myass)->exists()){
            return true;
        }
        if (LMSAssignment::where('assessment_id',$myass)->exists()){
            return true;
        }
        if (LMSWorkshop::where('assessment_id',$myass)->exists()){
            return true;
        }
        else{
            return false;
        }

    }

    public static function checkAssessCategory($categoryId){
        if (Assessment::where('assessment_category_id',$categoryId)->exists()){
            return true;
        }
        else{
            return false;
        }
    }

    public static function checkAssessGrade($gradeId){
        if (Assessment::where([
            'grade_scale_type'    =>  "grade",
            'grade_scale_id'    =>  $gradeId
        ])->exists()){
            return true;
        }
        else{
            return false;
        }
    }

    public static function getBatchDetail($sId){
        $clsSection =   DB::table('sections as sec')
            ->join('classes as cls','cls.id','=','sec.classid')
            ->where('sec.id',$sId)
            ->select('sec.name as secName','cls.name as clsName')
            ->first();
        $batch  =   $clsSection->secName." (".$clsSection->clsName.")";
        return $batch;

    }

    public static function checkDataExist($dfId,$type){
        $exist  =   false;
        if ($type=="pre-admission"){
            if (PreAdmissionValueData::where('dynamic_field_id',$dfId)->exists()){
                $exist  =   true;
            }
        }
        elseif ($type=="student"){
            if (StudentInsert::where('dynamic_field_id',$dfId)->exists()){
                $exist  =   true;
            }
        }
        elseif ($type=="teacher"){
            if (TeacherInsert::where('dynamic_field_id',$dfId)->exists()){
                $exist  =   true;
            }
        }
        elseif ($type=="staff"){
            if (DynamicFieldUserData::where('dynamic_field_id',$dfId)->exists()){
                $exist  =   true;
            }
        }
        else{
            dd("other");
        }
        return $exist;
    }

    public static function getSectionStudentLimit($sectionId,$currSessId){
        $value  =   SessionSection::where([
            ['acc_session_id',$currSessId],
            ['section_id',$sectionId],
        ])->select('student_limit')->get()->last();
        if (!empty($value)){
            return $value->student_limit;
        }
        else{
            return null;
        }
    }

    public static function getClassStudentLimit($classId,$currSessId){
        $value  =   SessionClass::where([
            ['acc_session_id',$currSessId],
            ['class_id',$classId],
        ])->select('student_limit')->first();
        if (!empty($value)){
            return $value->student_limit;
        }
        else{
            return null;
        }
    }

    public static function getSpecialSeat($specialId,$currSessId){
        $value  =   SessionSpecialization::where([
            ['acc_session_id',$currSessId],
            ['specialization_id',$specialId],
        ])->select('seat')->first();
        if (!empty($value)){
            return $value->seat;
        }
        else{
            return null;
        }
    }

    public static function getCourseSeat($courseId,$currSessId,$enSpe){
        if($enSpe==0) {
            $value = SessionCourse::where([
                ['acc_session_id', $currSessId],
                ['course_id', $courseId],
            ])->select('seat')->first();
            if (!empty($value)) {
                return $value->seat;
            } else {
                return null;
            }
        }
        elseif($enSpe==1) {
            $value  =   DB::table('academic_specializations as spe')
                ->join('session_specializations as sessSpe','spe.id','=','sessSpe.specialization_id')
                ->where([
                    ['spe.course_id',$courseId],
                    ['sessSpe.acc_session_id',$currSessId],
                ])->sum('sessSpe.seat');
            if (!empty($value)) {
                return $value;
            } else {
                return null;
            }
        }
        else{

        }
    }

    public static function getSubjectStudentLimit($subId,$currSessId){
        $value  =   SessionSubject::where([
            ['acc_session_id',$currSessId],
            ['subject_id',$subId],
        ])->select('student_limit')->first();
        if (!empty($value)){
            return $value->student_limit;
        }
        else{
            return null;
        }
    }

    public static function getStudAssGrade($sId,$assId,$type,$subId){

        if (($type=="all")||($type=="class")||($type=="section")||($type=="core")){
            $assValue   =   StudentAssessmentGradeValue::where([
                ['student_id',$sId],
                ['assessment_id',$assId],
                ['status',"active"],
                ['deleted_at',null],
            ])->first();
            if ($assValue){
                return $assValue->value;
            }
            else{
                return "N/A";
            }
        }
        elseif (($type=="elective")){
            //check if student have elective subject
            if (ElectiveSubjectsAllocation::where([
                ['student_id',$sId],
                ['subject_id',$subId]
            ])->exists()){
                $assValue   =   StudentAssessmentGradeValue::where([
                    ['student_id',$sId],
                    ['assessment_id',$assId],
                    ['status',"active"],
                    ['deleted_at',null],
                ])->first();
                if ($assValue){
                    return $assValue->value;
                }
                else{
                    return "N/A";
                }
            }
            return "";
        }
        else{
            return 0;
        }
    }

    public static function dyFieldValue($type,$typeId,$dfId,$dfType){
        if ($type=="student"){
            if (($dfType=="text")||($dfType=="textarea")){
                //dd($typeId,$dfId);
                $detail  =  StudentInsert::where([
                    ['student_id','=',$typeId],
                    ['dynamic_field_id','=',$dfId],
                ])->first();
                if ($detail){
                    return $detail['value'];
                }
                else{
                    return null;
                }
            }
            elseif (($dfType=="select")||($dfType=="radio")){
                $detail  =  DB::table('field_options as fo')
                    ->join('student_inserts as si','fo.id','=','si.value')
                    ->where([
                        ['si.student_id','=',$typeId],
                        ['si.dynamic_field_id','=',$dfId],
                    ])
                    ->select('fo.option_name')
                    ->first();
                if ($detail){
                    return $detail->option_name;
                }
                else{
                    return null;
                }
            }
            elseif ($dfType=="checkbox"){
                $detail  =  DB::table('field_options as fo')
                    ->join('student_inserts as si','fo.id','=','si.value')
                    ->where([
                        ['si.student_id','=',$typeId],
                        ['si.dynamic_field_id','=',$dfId],
                    ])
                    ->select('fo.option_name')
                    ->get();
                if ($detail){
                    $myValue  =  null;
                    foreach ($detail as $de){
                        if ($myValue==null){
                            $myValue  =  $de->option_name;
                        }
                        else{
                            $myValue  =  $myValue ."," .$de->option_name;
                        }
                    }
                    return $myValue;
                }
                else{
                    return null;
                }
            }
            elseif ($dfType=="file"){
                $detail  =  StudentInsert::where([
                    ['student_id','=',$typeId],
                    ['dynamic_field_id','=',$dfId],
                ])->first();
                if ($detail){
                    return $detail['value'];
                }
                else{
                    return null;
                }
            }
            else{
                dd('other');
            }
        }
        else if ($type=="pre-admission"){
            if (($dfType=="text")||($dfType=="textarea")){
                //dd($typeId,$dfId);
                $detail  =  PreAdmissionValueData::where([
                    ['pre_admission_id','=',$typeId],
                    ['dynamic_field_id','=',$dfId],
                ])->first();
                if ($detail){
                    return $detail['value'];
                }
                else{
                    return null;
                }
            }
            elseif (($dfType=="select")||($dfType=="radio")){
                $detail  =  DB::table('field_options as fo')
                    ->join('pre_admission_value_datas as pavd','fo.id','=','pavd.value')
                    ->where([
                        ['pavd.pre_admission_id','=',$typeId],
                        ['pavd.dynamic_field_id','=',$dfId],
                    ])
                    ->select('fo.option_name')
                    ->first();
                if ($detail){
                    return $detail->option_name;
                }
                else{
                    return null;
                }
            }
            elseif ($dfType=="checkbox"){
                $detail  =  DB::table('field_options as fo')
                    ->join('pre_admission_value_datas as pavd','fo.id','=','pavd.value')
                    ->where([
                        ['pavd.pre_admission_id','=',$typeId],
                        ['pavd.dynamic_field_id','=',$dfId],
                    ])
                    ->select('fo.option_name')
                    ->get();
                if ($detail){
                    $myValue  =  null;
                    foreach ($detail as $de){
                        if ($myValue==null){
                            $myValue  =  $de->option_name;
                        }
                        else{
                            $myValue  =  $myValue ."," .$de->option_name;
                        }
                    }
                    return $myValue;
                }
                else{
                    return null;
                }
            }
            else{dd('file');}
        }
        else if ($type=="teacher"){
            if (($dfType=="text")||($dfType=="textarea")){
                //dd($typeId,$dfId);
                $detail  =  TeacherInsert::where([
                    ['teacher_id','=',$typeId],
                    ['dynamic_field_id','=',$dfId],
                ])->first();
                if ($detail){
                    return $detail['value'];
                }
                else{
                    return null;
                }
            }
            elseif (($dfType=="select")||($dfType=="radio")){
                $detail  =  DB::table('field_options as fo')
                    ->join('teacher_inserts as ti','fo.id','=','ti.value')
                    ->where([
                        ['ti.teacher_id','=',$typeId],
                        ['ti.dynamic_field_id','=',$dfId],
                    ])
                    ->select('fo.option_name')
                    ->first();
                if ($detail){
                    return $detail->option_name;
                }
                else{
                    return null;
                }
            }
            elseif ($dfType=="checkbox"){
                $detail  =  DB::table('field_options as fo')
                    ->join('teacher_inserts as ti','fo.id','=','ti.value')
                    ->where([
                        ['ti.teacher_id','=',$typeId],
                        ['ti.dynamic_field_id','=',$dfId],
                    ])
                    ->select('fo.option_name')
                    ->get();
                if ($detail){
                    $myValue  =  null;
                    foreach ($detail as $de){
                        if ($myValue==null){
                            $myValue  =  $de->option_name;
                        }
                        else{
                            $myValue  =  $myValue ."," .$de->option_name;
                        }
                    }
                    return $myValue;
                }
                else{
                    return null;
                }
            }
            elseif($dfType=="file"){
                $detail  =  TeacherInsert::where([
                    ['teacher_id','=',$typeId],
                    ['dynamic_field_id','=',$dfId],
                ])->first();
                if ($detail){
                    return $detail['value'];
                }
                else{
                    return null;
                }
            }
            else{dd('other');}
        }
        else if ($type=="staff"){
            if (($dfType=="text")||($dfType=="textarea")){
                $detail  =  DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfu.id','=',$typeId],
                        ['dfud.dynamic_field_id','=',$dfId],
                        ['dfu.user_type','=',$type],
                    ])->first();
                /*$detail  =  DynamicFieldUserData::where([
                    ['user_id','=',$typeId],
                    ['dynamic_field_id','=',$dfId],
                ])->first();*/

                if ($detail){
                    return $detail->value;
                }
                else{
                    return null;
                }
            }
            elseif (($dfType=="select")||($dfType=="radio")){
                $detail  =  DB::table('field_options as fo')
                    ->join('dynamic_field_user_datas as dfud','fo.id','=','dfud.value')
                    ->join('dynamic_field_users as dfu','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfu.user_type','=',$type],
                        ['dfud.user_id','=',$typeId],
                        ['dfud.dynamic_field_id','=',$dfId],
                    ])
                    ->select('fo.option_name')
                    ->first();
                if ($detail){
                    return $detail->option_name;
                }
                else{
                    return null;
                }
            }
            elseif ($dfType=="checkbox"){
                $detail  =  DB::table('field_options as fo')
                    ->join('dynamic_field_user_datas as dfud','fo.id','=','dfud.value')
                    ->join('dynamic_field_users as dfu','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfu.user_type','=',$type],
                        ['dfud.user_id','=',$typeId],
                        ['dfud.dynamic_field_id','=',$dfId],
                    ])
                    ->select('fo.option_name')
                    ->get();
                if ($detail){
                    $myValue  =  null;
                    foreach ($detail as $de){
                        if ($myValue==null){
                            $myValue  =  $de->option_name;
                        }
                        else{
                            $myValue  =  $myValue ."," .$de->option_name;
                        }
                    }
                    return $myValue;
                }
                else{
                    return null;
                }
            }
            elseif($dfType=="file"){
                $detail  =  DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfu.id','=',$typeId],
                        ['dfud.dynamic_field_id','=',$dfId],
                        ['dfu.user_type','=',$type],
                    ])->first();
                /*$detail  =  DynamicFieldUserData::where([
                    ['user_id','=',$typeId],
                    ['dynamic_field_id','=',$dfId],
                ])->first();*/

                if ($detail){
                    return $detail->value;
                }
                else{
                    return null;
                }
            }
            else{dd('other');}
        }
        else{
            dd('other2');
        }
    }

    public static function getRoomCapacity($rId,$type){
        if($type=='class'){
            $myclass  = RoomBench::where('school_room_id',$rId)
                ->get();
            $tot  =  0;
            foreach ($myclass as $cls){
                $tot  = $tot  + ($cls->bench_no * $cls->class_capacity);
            }
            return $tot;
        }
        elseif ($type=='exam'){
            $myexam = RoomBench::where('school_room_id',$rId)
                ->get();
            $tot  =  0;
            foreach ($myexam as $exm){
                $tot  = $tot  + ($exm->bench_no * $exm->exam_capacity);
            }
            return $tot;
        }
        else{
            return 0;
        }
    }

    public static function alternateClassDetail($alternateId){
        $alternateClass  =  SectionTimeTable::findOrFail($alternateId);
        //return $alternateClass->teacher_id;
        return [
            $alternateClass->teacher_id,
            $alternateClass->subject_id
        ];
    }

    public static function schoolRoomName($roomID){
        $room_number  =  SchoolRoom::findOrFail($roomID);
        return $room_number->room_number;
    }

    //all users code
    public static function allUsers($type,$sessId=null,$formId=null,$section=null,$count=null,$status=null)
    {
//        dd($sessId,$section);
        if ($type=="students"){

            if (is_null($count)) {
                if ($section <> null) {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.id', 'stdSec.student_id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['stdSec.section_id', '=', $section],
//                            ['sections.id', '=', $section],
                            ['as.deleted_at', '=', null],
                            ['stdSec.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code','as.stoppage_id')
                        ->get();
                    //dd($applications);
                } else {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['as.deleted_at', '=', null],
                            ['stdSec.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code','as.stoppage_id')
                        ->get();
                }
            }
            else{
                if ($section <> null) {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['sections.id', '=', $section],
                            ['as.deleted_at', '=', null],
                            ['stdSec.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code','as.stoppage_id')
                        /*->offset($count)*/
                        ->limit($count)
                        ->orderBy('as.id', 'DESC')
                        ->get();
                } else {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['as.deleted_at', '=', null],
                            ['stdSec.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code','as.stoppage_id')
                        //->offset($count)
                        ->limit($count)
                        ->orderBy('as.id', 'DESC')
                        ->get();
                    //dd($applications);
                }
            }


            $studentGroupTypeID   =   GroupType::where('group_type', 'student')->first();
            $studentFirstNameDFid =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_first_name')
                ->select('df.id')
                ->first();

            /*$studentFirstName = DB::table('admitted_students as ads')
                ->join('student_inserts as si', 'ads.id', 'si.student_id')
                ->where('dynamic_field_id', $studentFirstNameDFid->id)
                ->select('si.student_id', 'si.value')
                ->get();*/

            $studentLastNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_last_name')
                ->select('df.id')
                ->first();
            /*$studentLastName = DB::table('admitted_students as ads')
                ->join('student_inserts as si', 'ads.id', 'si.student_id')
                ->where('dynamic_field_id', $studentLastNameDFid->id)
                ->select('si.student_id', 'si.value')
                ->get();*/

            $studentMiddleNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_middle_name')
                ->select('df.id')
                ->first();

            $studentPhoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_phone')
                ->select('df.id')
                ->first();
            /*$studentPhoneNumbers = DB::table('admitted_students as as')
                ->join('student_inserts as si', 'as.id', 'si.student_id')
                ->where('dynamic_field_id', $studentPhoneNoDFid->id)
                ->select('si.student_id', 'si.value')
                ->get();*/

            $studentEmailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_email')
                ->select('df.id')
                ->first();
            /*$studentEmails = DB::table('admitted_students as as')
                ->join('student_inserts as si', 'as.id', 'si.student_id')
                ->where('dynamic_field_id', $studentEmailDFid->id)
                ->select('si.student_id', 'si.value')
                ->get();*/

            $studentPhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_photo')
                ->select('df.id')
                ->first();
            /*$studentPhotos  =  DB::table('admitted_students as as')
                ->join('student_inserts as si','as.id','si.student_id')
                ->where([
                    'dynamic_field_id'  =>  $studentPhotoDFid->id,
                    'si.deleted_at'     =>  null
                ])
                ->select('si.student_id','si.value')
                ->get();*/


            $studentDobId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_dob')
                ->select('df.id')
                ->first();

            $studentBloodGroupId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.label_name','Blood Group')
                ->select('df.id')
                ->first();

            $studentAdmissionNoId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.label_name','Admission No')
                ->orWhere('df.label_name','Admission No/ ID No')
                ->select('df.id')
                ->first();

            $studentVillId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_vill')
//                ->where('df.label_name','Vill/Ward')
                ->select('df.id')
                ->first();
            $studentPOId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_po')
//                ->where('df.label_name','Post Office')
                ->select('df.id')
                ->first();
            $studentPSId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_ps')
//                ->where('df.label_name','PS')
                ->select('df.id')
                ->first();
            $studentDistrictId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_district')
//                ->where('df.label_name','District')
                ->select('df.id')
                ->first();
            $studentStateId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_state')
//                ->where('df.label_name','State')
                ->select('df.id')
                ->first();
            $studentPInId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.label_name','PIN')
                ->select('df.id')
                ->first();
            $studentRollId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.label_name','Roll No')
//                ->where('df.label_name','State')
                ->select('df.id')
                ->first();


            /*$studentDob = DB::table('admitted_students as as')
                ->join('student_inserts as si','as.id','si.student_id')
                ->where([
                    'dynamic_field_id'  =>  $studentDobId->id,
                    'si.deleted_at'     =>  null
                ])
                ->select('si.student_id','si.value')
                ->get();*/


            $details  =  [];
            foreach ($applications as $abi=>$single){
//                dd($abi);
                $all    =   false;
                if ($status=="all"){
                    $all    =   true;
                }
                $check_active   =   self::retrieveUserStatus("student",$single->id);
                if($check_active->status=="active") {
                    $all = true;
                }
//                dd($check_active->status);
                    $single_user = [];
                    $single_user['id'] = $single->id;
                    $single_user['roll_no'] = $single->roll_no;
                    $single_user['id_no'] = self::retrieveUniqueId("student", $single->id);
                    $single_user['section_id'] = $single->section_id;
                    $single_user['section_name'] = $single->secName;
                    $single_user['section_code'] = $single->secName;
                    $single_user['class_name'] = $single->clsName;
                    $single_user['class_code'] = $single->clsName;
                    $single_user['class_section'] = $single->sec_code;
                    $single_user['stoppage_id'] = $single->stoppage_id;
                    $single_user['first_name'] = self::getUserDyFdValue('student', $single->id, $studentFirstNameDFid->id);
                    $single_user['last_name'] = self::getUserDyFdValue('student', $single->id, $studentLastNameDFid->id);
                    $single_user['std_full_name'] = self::getUserDyFdValue('student', $single->id, $studentFirstNameDFid->id) . " " . self::getUserDyFdValue('student', $single->id, $studentLastNameDFid->id);
                    $single_user['name'] = $single_user['first_name'] . " " . $single_user['last_name'];
                    $single_user['phone'] = self::getUserDyFdValue('student', $single->id, $studentPhoneNoDFid->id);
                    $single_user['dob'] = self::getUserDyFdValue('student', $single->id, $studentDobId->id);
                    //dd(self::getUserDyFdValue('student',$single->id,$studentDobId->id));
                    $single_user['dob'] =  "";
                    $single_user['dob_formated'] =  "";
                    if ($studentDobId) {
                        $single_user['dob'] = self::getUserDyFdValue('student', $single->id, $studentDobId->id);
                        if ($single_user['dob']!=="") {
                            try {
                                $single_user['dob_formated'] = Carbon::parse(self::getUserDyFdValue('student', $single->id, $studentDobId->id))->format('d-M-Y');
                            }
                            catch (\Exception $e){
    //                                dd($single_user['dob']);
                                $single_user['dob_formated'] =  "";
                            }
                        }
                        else{
                            $single_user['dob_formated'] =  "";
                        }
                    }

                    $single_user['email'] = self::getUserDyFdValue('student', $single->id, $studentEmailDFid->id);
                    $single_user['status'] = Login::where('unique_id', $single_user['id_no'])->first()->status;
                    $single_user['admission_no'] = self::getUserDyFdValue('student', $single->id, $studentAdmissionNoId->id);
                    //$single_user['address']       =  self::getUserDyFdValue('student',$single->id,$studentVillId->id)." ".self::getUserDyFdValue('student',$single->id,$studentPOId->id)." ".self::getUserDyFdValue('student',$single->id,$studentDistrictId->id)." ".self::getUserDyFdValue('student',$single->id,$studentPInId->id);
                    $single_user['address'] = "";
                    $typeId = $single->id;
                    if ($studentVillId) {
                        $single_user['address'] = "Vill/WN: " . self::getUserDyFdValue('student', $typeId, $studentVillId->id);
                    }
                    if ($studentPOId) {
                        $single_user['address'] = $single_user['address'] . "; P.O: " . self::getUserDyFdValue('student', $typeId, $studentPOId->id);
                    }
                    if ($studentPSId) {
                        $single_user['address'] = $single_user['address'] . "; P.S:" . self::getUserDyFdValue('student', $typeId, $studentPSId->id);
                    }
                    if ($studentDistrictId) {
                        $single_user['address'] = $single_user['address'] . "; Dist:" . self::getUserDyFdValue('student', $typeId, $studentDistrictId->id);
                    }
                    if ($studentStateId) {
                        $single_user['address'] = $single_user['address'] . "; State:" . self::getUserDyFdValue('student', $typeId, $studentStateId->id);
                    }
                    if ($studentPInId) {
                        $single_user['address'] = $single_user['address'] . "; PIN:" . self::getUserDyFdValue('student', $typeId, $studentPInId->id);
                    }
                    if ($studentRollId) {
                        $single_user['roll_number'] = (int)self::getUserDyFdValue('student', $typeId, $studentRollId->id);
                    }
                $single_user['middle_name']  =  "";
                    if ($studentMiddleNameDFid) {
                        $single_user['middle_name'] = self::getUserDyFdValue('student', $typeId, $studentMiddleNameDFid->id);
                    }

                    //$single_user['address']       =  self::getUserDyFdValue('student',$single->id,$studentVillId->id)." ".self::getUserDyFdValue('student',$single->id,$studentPOId->id)." ".self::getUserDyFdValue('student',$single->id,$studentPSId->id)." ".self::getUserDyFdValue('student',$single->id,$studentDistrictId->id)." ".self::getUserDyFdValue('student',$single->id,$studentStateId->id)." ".self::getUserDyFdValue('student',$single->id,$studentPInId->id);

                $single_user['blood_group'] = "";
                if($studentBloodGroupId){
                    $myValue = DB::table('admitted_students as ads')
                        ->join('student_inserts as si', 'ads.id', 'si.student_id')
                        ->join('field_options as fo', 'si.value', 'fo.id')
                        ->where([
                            'si.dynamic_field_id' => $studentBloodGroupId->id,
                            'si.student_id' => $single->id,
                            'ads.status' => "active",
                            'si.deleted_at' => null,
                            'ads.deleted_at' => null,
                        ])
                        ->select('si.student_id', 'si.value', 'fo.option_name')
                        ->first();
                    if ($myValue) {
                        $single_user['blood_group'] = $myValue->option_name;
                    }
                }



                    /*$single_user['first_name']  =  null;
                    $single_user['last_name']   =  null;
                    $single_user['name']        =  null;
                    $single_user['phone']       =  null;
                    $single_user['dob']         =  null;
                    $single_user['email']       =  null;*/

                    /*$img_type   =   "jpeg";
                    $myImage    =   Image\Facades\Image::make(file_get_contents(asset('/storage/pre-admission/photos/23hKfQenIe15vGRaeOErj8U5lDXYVDdfVcNuH9q4M.jpg')))->resize(500, 400)->rotate(-90)->encode($img_type);
                    $base64 = 'data:image/' . $img_type . ';base64,' . base64_encode($myImage);
                    $single_user['photo']       =  $base64;*/

                    $single_user['photo'] = asset('/storage/male.jpg');
                    $single_user['photo_thumbnail'] = asset('/storage/male.jpg');
                    $single_user['photo_name'] = "sample.jpeg";
                    $image_value = self::getUserDyFdValue('student', $single->id, $studentPhotoDFid->id);
                    if ($image_value <> null) {
                        $single_user['photo'] = asset('/storage/pre-admission/photos/' . $image_value);
                        $single_user['photo_name'] = $image_value;
                        if (Storage::disk('public')->exists('pre-admission/photos_thumbnails/' . $image_value)) {
                            $single_user['photo_thumbnail'] = asset('/storage/pre-admission/photos_thumbnails/' . $image_value);
                        } else {
                            $single_user['photo_thumbnail'] = asset('/storage/pre-admission/photos/' . $image_value);
                        }

                        /*$imageUrl = asset('/storage/pre-admission/photos/' . $image_value);
                        $single_user['photo'] = self::imageCompress($imageUrl, 500, 400);*/
                    }

                    $single_user['parents'] = null;
                    if ($single->parent_id <> null) {
                        $single_user['parents'] = ParentGuardian::findOrFail($single->parent_id, ['id', 'user_id', 'father_name', 'mother_name', 'mobile', 'email'])->toArray();
                        $single_user['father_name'] = $single_user['parents']['father_name'];
                        $single_user['father_mobile'] = $single_user['parents']['mobile'];
                    }
                    /*foreach ($studentFirstName as $tal=>$first){
                        if ($single->id==$first->student_id){
                            $single_user['first_name']  =  $first->value;
                        }
                    }
                    foreach ($studentLastName as $tal=>$last){
                        if ($single->id==$last->student_id){
                            $single_user['last_name']  =  $last->value;
                        }
                    }
                    $single_user['name']        =  $single_user['first_name']." ".$single_user['last_name'];
                    foreach ($studentPhoneNumbers as $tal=>$phone){
                        if ($single->id==$phone->student_id){
                            $single_user['phone']  =  $phone->value;
                        }
                    }
                    foreach ($studentEmails as $tal=>$email){
                        if ($single->id==$email->student_id){
                            $single_user['email']  =  $email->value;
                        }
                    }
                    foreach ($studentPhotos as $tal=>$photo){
                        if ($single->id==$photo->student_id){
    //                        $img_type   =   "jpeg";
    //                        $myImage    =   Image\Facades\Image::make(file_get_contents(asset('/storage/pre-admission/photos/'.$photo->value)))->resize(500, 400)->encode($img_type);
    //                        $base64     = 'data:image/' . $img_type . ';base64,' . base64_encode($myImage);
    //                        $single_user['photo']       =  $base64;
                            $imageUrl   =   asset('/storage/pre-admission/photos/'.$photo->value);
                            $single_user['photo'] = self::imageCompress($imageUrl, 500, 400);
                            //$single_user['photo']  =  asset('/storage/pre-admission/photos/'.$photo->value);
                        }
                    }
                    foreach ($studentDob as $tal=>$dob){
                        if ($single->id==$dob->student_id){
                            $single_user['dob']  =  $dob->value;
                        }
                    }*/
                if ($all==false){
//                    dd($abi);
                    unset($applications[$abi]);
                }
                else {
                    $details[] = $single_user;
                }
//                dd($all);

            }
            //dd($details);
            return[
                'details'  =>  $details,
            ];
        }
        else if ($type=="students_min"){
            if (is_null($count)) {
                if ($section <> null) {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['sections.id', '=', $section],
                            ['as.deleted_at', '=', null],
                            ['stdSec.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code')
                        ->get();
                    //dd($applications);
                } else {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['as.deleted_at', '=', null],
                            ['stdSec.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code')
                        ->get();
                }
            }
            else{
                if ($section <> null) {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['sections.id', '=', $section],
                            ['as.deleted_at', '=', null],
                            ['stdSec.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code')
                        /*->offset($count)*/
                        ->limit($count)
                        ->orderBy('as.id', 'DESC')
                        ->get();
                } else {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['as.deleted_at', '=', null],
                            ['stdSec.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code')
                        //->offset($count)
                        ->limit($count)
                        ->orderBy('as.id', 'DESC')
                        ->get();
                    //dd($applications);
                }
            }
            $studentGroupTypeID   =   GroupType::where('group_type', 'student')->first();
            $studentFirstNameDFid =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_first_name')
                ->select('df.id')
                ->first();

            $studentLastNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_last_name')
                ->select('df.id')
                ->first();

            $studentPhoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_phone')
                ->select('df.id')
                ->first();

            $studentEmailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_email')
                ->select('df.id')
                ->first();

            $studentPhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_photo')
                ->select('df.id')
                ->first();
            $details  =  [];
            foreach ($applications as $abi=>$single){
                $all    =   false;
                if ($status=="all"){
                    $all    =   true;
                }
                $check_active   =   self::retrieveUserStatus("student",$single->id);
                if($check_active->status=="active") {
                    $all = true;
                }
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['roll_no']     =  $single->roll_no;
                $single_user['id_no']       =  self::retrieveUniqueId("student",$single->id);
                $single_user['section_id']  =  $single->section_id;
                $single_user['section_name']  =  $single->secName;
                $single_user['section_code']  =  $single->secName;
                $single_user['class_name']  =  $single->clsName;
                $single_user['class_code']  =  $single->clsName;
                $single_user['class_section']       =  $single->sec_code;
                $single_user['first_name']  =  self::getUserDyFdValue('student',$single->id,$studentFirstNameDFid->id);
                $single_user['last_name']   =  self::getUserDyFdValue('student',$single->id,$studentLastNameDFid->id);
                $single_user['std_full_name']   =  $single_user['first_name']." ".$single_user['last_name'];
                $single_user['name']        =  $single_user['first_name']." ".$single_user['last_name'];
                /*$single_user['phone']       =  self::getUserDyFdValue('student',$single->id,$studentPhoneNoDFid->id);
                $single_user['email']       =  self::getUserDyFdValue('student',$single->id,$studentEmailDFid->id);
                $single_user['status']      =   Login::where('unique_id',$single_user['id_no'])->first()->status;*/

                $single_user['photo']       =  asset('/storage/male.jpg');
                $single_user['photo_thumbnail']       =  asset('/storage/male.jpg');
                $single_user['photo_name']  =  "sample.jpeg";
                $image_value    =   self::getUserDyFdValue('student',$single->id,$studentPhotoDFid->id);
                if ($image_value<>null) {
                    $single_user['photo'] =  asset('/storage/pre-admission/photos/' . $image_value);
                    $single_user['photo_name'] =  $image_value;
                    if(Storage::disk('public')->exists('pre-admission/photos_thumbnails/'.$image_value)) {
                        $single_user['photo_thumbnail']      = asset('/storage/pre-admission/photos_thumbnails/' . $image_value);
                    }
                    else{
                        $single_user['photo_thumbnail']      = asset('/storage/pre-admission/photos/' . $image_value);
                    }
                }

                $single_user['parents']     =  null;
                if ($single->parent_id<>null){
                    $single_user['parents']  =  ParentGuardian::findOrFail($single->parent_id,['id','user_id','father_name','mother_name','mobile','email'])->toArray();
                    $single_user['father_name']  =  $single_user['parents']['father_name'];
                    $single_user['father_mobile']  =  $single_user['parents']['mobile'];
                }
                if ($all==false){
//                    dd($abi);
                    unset($applications[$abi]);
                }
                else {
                    $details[] = $single_user;
                }
            }
            return[
                'details'  =>  $details,
            ];
        }
        else if ($type=="students_id"){
            if (is_null($count)) {
                if ($section <> null) {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['sections.id', '=', $section],
                            ['as.deleted_at', '=', null],
                        ])
                        ->select('as.id', 'as.created_at', 'as.section_id','as.stoppage_id')
                        ->get();
                    //dd($applications);
                } else {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['as.deleted_at', '=', null],
                        ])
                        ->select('as.id', 'as.created_at', 'as.section_id','as.stoppage_id')
                        ->get();
                }
            }
            else{
                if ($section <> null) {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['sections.id', '=', $section],
                            ['as.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code')
                        /*->offset($count)*/
                        ->limit($count)
                        ->orderBy('as.id', 'DESC')
                        ->get();
                } else {
                    $applications = DB::table('admitted_students as as')
                        ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
                        ->join('sections', 'sections.id', 'stdSec.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where([
                            ['as.status', '=', 'active'],
                            ['as.deleted_at', '=', null],
                            ['stdSec.session_id', '=', $sessId],
                            ['as.deleted_at', '=', null],
                        ])
                        ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code')
                        //->offset($count)
                        ->limit($count)
                        ->orderBy('as.id', 'DESC')
                        ->get();
                    //dd($applications);
                }
            }
            $studentGroupTypeID   =   GroupType::where('group_type', 'student')->first();
            $details  =  [];
            foreach ($applications as $abi=>$single){
                $all    =   false;
                if ($status=="all"){
                    $all    =   true;
                }
                $check_active   =   self::retrieveUserStatus("student",$single->id);
                if($check_active->status=="active") {
                    $all = true;
                }
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['id_no']       =  self::retrieveUniqueId("student",$single->id);
                $single_user['section_id']  =  $single->section_id;
                $single_user['stoppage_id']  =  $single->stoppage_id;
                if ($all==false){
//                    dd($abi);
                    unset($applications[$abi]);
                }
                else {
                    $details[] = $single_user;
                }
            }
            return[
                'details'  =>  $details,
            ];
        }
        else if($type=="pre-admission"){
            if ($formId<>null){
                $applications = DB::table('pre_admission_submissions as pre')
                    ->where([
                        ['pre.p_a_f_id','=',$formId],
                        ['pre.deleted_at','=',null]
                    ])
                    ->orderBy('pre.points_secured','DESC')
                    ->select('*')
                    ->get();
            }
            /*else if ($formId<>null){

            }*/
            else{
                $applications = DB::table('pre_admission_submissions as pre')
                    ->where([
                        ['pre.acc_session_id','=',$sessId],
                        ['pre.deleted_at','=',null]
                    ])
                    ->orderBy('pre.points_secured','DESC')
                    ->select('*')
                    ->get();
            }
//            dd($applications);

            $preGroupTypeID = GroupType::where('group_type', 'pre-admission')->first();
            $preFirstNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $preGroupTypeID->id)
                ->where('df.field_id', 'pre_first_name')
                ->select('df.id')
                ->first();
            /*$preFirstName = DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where('dynamic_field_id', $preFirstNameDFid->id)
                ->select('sub.id', 'data.value')
                ->get();*/
            $preLastNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $preGroupTypeID->id)
                ->where('df.field_id', 'pre_last_name')
                ->select('df.id')
                ->first();
            /*$preLastName = DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where('dynamic_field_id', $preLastNameDFid->id)
                ->select('sub.id', 'data.value')
                ->get();*/
            $prePhoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $preGroupTypeID->id)
                ->where('df.field_id', 'pre_parent_phone')
                ->select('df.id')
                ->first();
            /*$prePhoneNumbers = DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where('dynamic_field_id', $prePhoneNoDFid->id)
                ->select('sub.id', 'data.value')
                ->get();*/
            $preEmailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $preGroupTypeID->id)
                ->where('df.field_id', 'pre_email')
                ->select('df.id')
                ->first();
            /*$preEmails = DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where('dynamic_field_id', $preEmailDFid->id)
                ->select('sub.id', 'data.value')
                ->get();*/
            $prePhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $preGroupTypeID->id,
                    'df.field_id'       =>  'pre_photo',
                ])
                ->select('df.id')
                ->first();
            $preDobDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $preGroupTypeID->id,
                    'df.field_id'       =>  'pre_dob',
                ])
                ->select('df.id')
                ->first();
            /*$prePhotos  =  DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where([
                    'dynamic_field_id'  =>  $prePhotoDFid->id,
                    'data.deleted_at'   =>  null,
                ])
                ->select('sub.id', 'data.value')
                ->get();*/
            $details  =  [];
            foreach ($applications as $abi=>$single){
                $preAddDetail   =   PreAdmissionSubmission::findOrFail($single->id,['f_name','l_name','mobile','dob']);


//                dd($single);
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['roll_no']     =  $single->pre_admission_no;
                $single_user['id_no']       =  self::retrieveUniqueId($type,$single->id);
                if (PreAdmissionValueData::where([
                    'pre_admission_id'  =>  $single->id
                ])->exists()){
                    $single_user['status']      =  $single->status;
                }
                else{
                    $single_user['status']      =  "Not Submitted";
                }
                $single_user['first_name']  =  self::getUserDyFdValue('pre-admission',$single->id,$preFirstNameDFid->id);
                $single_user['last_name']   =  self::getUserDyFdValue('pre-admission',$single->id,$preLastNameDFid->id);
                $single_user['phone']       =  self::getUserDyFdValue('pre-admission',$single->id,$prePhoneNoDFid->id);
                $single_user['dob']       =  self::getUserDyFdValue('pre-admission',$single->id,$preDobDFid->id);
                if ($single_user['first_name']==""){
                    $single_user['first_name']  =   $preAddDetail->f_name;
                    $single_user['last_name']  =   $preAddDetail->l_name;
                    $single_user['phone']  =   $preAddDetail->mobile;
                    $single_user['dob']  =   $preAddDetail->dob;
                }
                $single_user['email']       =  self::getUserDyFdValue('pre-admission',$single->id,$preEmailDFid->id);
                /*$single_user['first_name']  =  null;
                $single_user['last_name']   =  null;
                $single_user['phone']       =  null;
                $single_user['email']       =  null;*/
                $single_user['photo']       =  asset('/storage/male.jpg');
                $image_value    =   self::getUserDyFdValue('pre-admission',$single->id,$prePhotoDFid->id);
                if ($image_value<>null) {
                    $imageUrl = asset('/storage/pre-admission/photos/' . $image_value);
//                    $single_user['photo'] = self::imageCompress($imageUrl, 500, 400);
                    $single_user['photo'] =  asset('/storage/pre-admission/photos/' . $image_value);
                    if(Storage::disk('public')->exists('pre-admission/photos_thumbnails/'.$image_value)) {
                        $single_user['photo_thumbnail']      = asset('/storage/pre-admission/photos_thumbnails/' . $image_value);
                    }
                    else{
                        $single_user['photo_thumbnail']      = asset('/storage/pre-admission/photos/' . $image_value);
                    }
                }
                else{
                    $single_user['photo_thumbnail']      = asset('/storage/male.jpg');
                }
                $single_user['admission']   =  null;
                $single_user['points_secured']   =  $single->points_secured;

                /*foreach ($preFirstName as $tal=>$first){
                    if ($single->id==$first->id){
                        $single_user['first_name']  =  $first->value;
                    }
                }
                foreach ($preLastName as $tal=>$last){
                    if ($single->id==$last->id){
                        $single_user['last_name']  =  $last->value;
                    }
                }
                foreach ($prePhoneNumbers as $tal=>$phone){
                    if ($single->id==$phone->id){
                        $single_user['phone']  =  $phone->value;
                    }
                }
                foreach ($preEmails as $tal=>$email){
                    if ($single->id==$email->id){
                        $single_user['email']  =  $email->value;
                    }
                }
                foreach ($prePhotos as $tal=>$photo){
                    if ($single->id==$photo->id){
                        $imageUrl   =   asset('/storage/pre-admission/photos/'.$photo->value);
                        $single_user['photo']       =  self::imageCompress($imageUrl,500,400);
                        //$single_user['photo']  =  asset('/storage/pre-admission/photos/'.$photo->value);
                    }
                }*/

                $myAdm  =   [];

                $admission  =   DB::table('pre_admission_form_applicables as applicable')
                    ->join('pre_admission_form_applicable_applicants as applicant','applicable.id','applicant.p_a_f_app_id')
                    ->where([
                        ['pre_adm_id',$single->id],
                    ])
                    ->select('applicable.type','applicable.type_id')
                    ->get();
                foreach ($admission as $sinAdm){
                    if ($sinAdm->type=="class"){
                        $single = Clas::findOrFail($sinAdm->type_id,['code']);

                    }
                    elseif ($sinAdm->type=="course"){
                        $single = AcademicCourse::findOrFail($sinAdm->type_id,['short_code as code']);
                    }
                    elseif ($sinAdm->type=="specialization"){
                        $single = AcademicSpecialization::findOrFail($sinAdm->type_id,['short_code as code']);
                    }
                    else{}
                    $myAdm[]    =   $single->code;
                }
                $single_user['admission']   =   $myAdm;
                //dd($admission);

                $details[]  =  $single_user;
            }
            //dd($details);
            return[
                'details'  =>  $details,
            ];
        }
        else if ($type=="teachers"){
            $allTeachers = Teacher::where([
                ['status', '=', 'active'],
                ['deleted_at', '=', null],
            ])->select('id', 'teacher_ID')->get();

            $teacherGroupTypeID = GroupType::where('group_type', 'teacher')->first();
            $teacherFirstNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_first_name')
                ->select('df.id')
                ->first();
            $teacherMiddleNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_middle_name')
                ->select('df.id')
                ->first();
//            dd($teacherMiddleNameDFid);

            /*$teachersFirstName = DB::table('teachers as t')
                ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
                ->where('dynamic_field_id', $teacherFirstNameDFid->id)
                ->select('ti.teacher_id', 'ti.value')
                ->get();*/
            $teacherLastNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_last_name')
                ->select('df.id')
                ->first();
            /*$teachersLastName = DB::table('teachers as t')
                ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
                ->where('dynamic_field_id', $teacherLastNameDFid->id)
                ->select('ti.teacher_id', 'ti.value')
                ->get();*/
            $teacherPhoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_phone')
                ->select('df.id')
                ->first();
            /*$teacherPhoneNumbers = DB::table('teachers as t')
                ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
                ->where('dynamic_field_id', $teacherPhoneNoDFid->id)
                ->select('ti.teacher_id', 'ti.value')
                ->get();*/
            $teacherEmailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_email')
                ->select('df.id')
                ->first();
            /*$teacherEmails = DB::table('teachers as t')
                ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
                ->where('dynamic_field_id', $teacherEmailDFid->id)
                ->select('ti.teacher_id', 'ti.value')
                ->get();*/
            $teacherPhotoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_photo')
                ->select('df.id')
                ->first();
            $teacherDesignationDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_designation')
                ->select('df.id')
                ->first();

            /*$teacherPhotos = DB::table('teachers as t')
                ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
                ->where('dynamic_field_id', $teacherPhotoDFid->id)
                ->select('ti.teacher_id', 'ti.value')
                ->get();*/
            $userVillId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_vill')
//                ->where('df.label_name','Vill/Ward')
                ->select('df.id')
                ->first();
            $userPOId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_po')
//                ->where('df.label_name','Post Office')
                ->select('df.id')
                ->first();
            $userPSId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_ps')
//                ->where('df.label_name','PS')
                ->select('df.id')
                ->first();
            $userDistrictId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_district')
//                ->where('df.label_name','District')
                ->select('df.id')
                ->first();
            $userStateId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_state')
//                ->where('df.label_name','State')
                ->select('df.id')
                ->first();
            $userPInId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_state')
                ->select('df.id')
                ->first();
            $userDobId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_dob')
                ->select('df.id')
                ->first();
            $details = [];
            foreach ($allTeachers as $abi => $single) {
                $all    =   false;
                if ($status=="all"){
                    $all    =   true;
                }
                $check_active   =   self::retrieveUserStatus("teacher",$single->id);
                if($check_active->status=="active") {
                    $all = true;
                }

                    $single_user = [];
                    $single_user['id'] = $single->id;
                    $single_user['roll_no'] = $single->teacher_ID;
                    $single_user['id_no'] = self::retrieveUniqueId("teacher", $single->id);
                    /*$single_user['first_name']  =   null;
                    $single_user['last_name']   =   null;
                    $single_user['phone']       =   null;
                    $single_user['email']       =   null;*/
                    $single_user['first_name'] = self::getUserDyFdValue('teacher', $single->id, $teacherFirstNameDFid->id);
                    $single_user['middle_name']  =  "";

                if ($teacherMiddleNameDFid) {
                    $single_user['middle_name'] = self::getUserDyFdValue('teacher', $single->id, $teacherMiddleNameDFid->id);
                }

                    $single_user['last_name'] = self::getUserDyFdValue('teacher', $single->id, $teacherLastNameDFid->id);
                    $single_user['tea_full_name'] = $single_user['first_name'] . " " . $single_user['last_name'];
                    $single_user['phone'] = self::getUserDyFdValue('teacher', $single->id, $teacherPhoneNoDFid->id);
                    $single_user['email'] = self::getUserDyFdValue('teacher', $single->id, $teacherEmailDFid->id);
                    $single_user['dob'] = "";
                    $single_user['dob_formated'] = "";
                    if ($userDobId) {
//                        dd($single_user['dob']);
                        $single_user['dob'] = self::getUserDyFdValue('teacher', $single->id, $userDobId->id);
                        //dd(self::getUserDyFdValue('student',$single->id,$studentDobId->id));
                        if ($single_user['dob']!=="") {
//                            dd($single_user['dob']);
                            try {
                                $single_user['dob_formated'] = Carbon::parse(self::getUserDyFdValue('teacher', $single->id, $userDobId->id))->format('d-M-Y');
                            }
                            catch (\Exception $e){
//                                dd($single_user['dob']);
                                $single_user['dob_formated'] =  "";
                            }
                        }
                        else{
                            $single_user['dob_formated'] =  "";
                        }
                    }
                    $single_user['designation'] = "";
                    if ($teacherDesignationDFid) {
                        $single_user['designation'] = self::getUserDyFdValue('teacher', $single->id, $teacherDesignationDFid->id);
                    }
                    $single_user['photo'] = asset('/storage/male.jpg');
                    $single_user['photo_thumbnail'] = asset('/storage/male.jpg');
                    $mystatus = Login::where('unique_id', $single_user['id_no'])->first();
                    if ($mystatus) {
                        $single_user['status'] = $mystatus->status;
                    } else {
                        $single_user['status'] = "N/A";
                    }
                    $image_value = self::getUserDyFdValue('teacher', $single->id, $teacherPhotoDFid->id);
                    if ($image_value <> null) {
                        $imageUrl = asset('/storage/teachers/photos/' . $image_value);
                        $single_user['photo'] = $imageUrl;
                        if (Storage::disk('public')->exists('teachers/photos_thumbnails/' . $image_value)) {
                            $single_user['photo_thumbnail'] = asset('/storage/teachers/photos_thumbnails/' . $image_value);
                        } else {
                            $single_user['photo_thumbnail'] = asset('/storage/teachers/photos/' . $image_value);
                        }
//                    $single_user['photo_thumbnail']      = asset('/storage/teachers/photos_thumbnails/' . $image_value);
                        //$single_user['photo'] = self::imageCompress($imageUrl, 500, 400);
                    }
                    $single_user['address'] = "";
                    $typeId = $single->id;
                    if ($userVillId) {
                        $single_user['address'] = "Vill/WN: " . self::getUserDyFdValue('teacher', $typeId, $userVillId->id);
                    }
                    if ($userPOId) {
                        $single_user['address'] = $single_user['address'] . "; P.O: " . self::getUserDyFdValue('teacher', $typeId, $userVillId->id);
                    }
                    if ($userPSId) {
                        $single_user['address'] = $single_user['address'] . "; P.S:" . self::getUserDyFdValue('teacher', $typeId, $userPSId->id);
                    }
                    if ($userDistrictId) {
                        $single_user['address'] = $single_user['address'] . "; Dist:" . self::getUserDyFdValue('teacher', $typeId, $userDistrictId->id);
                    }
                    if ($userStateId) {
                        $single_user['address'] = $single_user['address'] . "; State:" . self::getUserDyFdValue('teacher', $typeId, $userStateId->id);
                    }
                    if ($userPInId) {
                        $single_user['address'] = $single_user['address'] . "; PIN:" . self::getUserDyFdValue('teacher', $typeId, $userPInId->id);
                    }
                    /*foreach ($teachersFirstName as $tal => $first) {
                        if ($single->id == $first->teacher_id) {
                            $single_user['first_name'] = $first->value;
                        }
                    }
                    foreach ($teachersLastName as $tal => $last) {
                        if ($single->id == $last->teacher_id) {
                            $single_user['last_name'] = $last->value;
                        }
                    }
                    foreach ($teacherPhoneNumbers as $tal => $phone) {
                        if ($single->id == $phone->teacher_id) {
                            $single_user['phone'] = $phone->value;
                        }
                    }
                    foreach ($teacherEmails as $tal => $email) {
                        if ($single->id == $email->teacher_id) {
                            $single_user['email'] = $email->value;
                        }
                    }
                    foreach ($teacherPhotos as $tal => $photo) {
                        if ($single->id == $photo->teacher_id){
                            $imageUrl   =   asset('/storage/teachers/photos/'.$photo->value);
                            $single_user['photo']       =  self::imageCompress($imageUrl,500,400);
                            //$single_user['photo']  =  asset('/storage/teachers/photos/'.$photo->value);
                        }
                    }*/
                    $mystatus = Login::where([
                        'user_type' => "teacher",
                        'user_id' => $single->id
                    ])->pluck('username')->first();
                    if ($mystatus) {
                        $single_user['user_name'] = $mystatus;
                    } else {
                        $single_user['user_name'] = "N/A";
                    }
                if ($all==false){
//                    dd($abi);
                    unset($allTeachers[$abi]);
                }
                else {
                    $details[] = $single_user;
                }
            }
//            //dd($details);
//
//            $applications = DB::table('dynamic_field_users as as')
//                ->where([
//                    ['user_type', '=', 'staff'],
//                    ['status', '=', 'active'],
//                    ['deleted_at', '=', null]
//                ])
//                ->select('*')
//                ->get();
//            $groupTypeID = GroupType::where('group_type', 'staff')->first();
//            $staffFirstNameDFid = DB::table('dynamic_groups as dg')
//                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
//                ->where('dg.group_type_id', $groupTypeID->id)
//                ->where('df.field_id', 'staff_first_name')
//                ->select('df.id')
//                ->first();
//            $staffFirstName = DB::table('dynamic_field_users as ads')
//                ->join('dynamic_field_user_datas as si', 'ads.id', 'si.user_id')
//                ->where('dynamic_field_id', $staffFirstNameDFid->id)
//                ->select('si.user_id', 'si.value')
//                ->get();
//            $staffLastNameDFid = DB::table('dynamic_groups as dg')
//                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
//                ->where('dg.group_type_id', $groupTypeID->id)
//                ->where('df.field_id', 'staff_last_name')
//                ->select('df.id')
//                ->first();
//            $staffLastName = DB::table('dynamic_field_users as ads')
//                ->join('dynamic_field_user_datas as si', 'ads.id', 'si.user_id')
//                ->where('dynamic_field_id', $staffLastNameDFid->id)
//                ->select('si.user_id', 'si.value')
//                ->get();
//            $staffPhoneNoDFid = DB::table('dynamic_groups as dg')
//                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
//                ->where('dg.group_type_id', $groupTypeID->id)
//                ->where('df.field_id', 'staff_phone')
//                ->select('df.id')
//                ->first();
//            $staffPhoneNumbers = DB::table('dynamic_field_users as as')
//                ->join('dynamic_field_user_datas as si', 'as.id', 'si.user_id')
//                ->where('dynamic_field_id', $staffPhoneNoDFid->id)
//                ->select('si.user_id', 'si.value')
//                ->get();
//            $staffEmailDFid = DB::table('dynamic_groups as dg')
//                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
//                ->where('dg.group_type_id', $groupTypeID->id)
//                ->where('df.field_id', 'staff_email')
//                ->select('df.id')
//                ->first();
//            $staffEmails = DB::table('dynamic_field_users as as')
//                ->join('dynamic_field_user_datas as si', 'as.id', 'si.user_id')
//                ->where('dynamic_field_id', $staffEmailDFid->id)
//                ->select('si.user_id', 'si.value')
//                ->get();
//            $staffPhotoDFid = DB::table('dynamic_groups as dg')
//                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
//                ->where('dg.group_type_id', $groupTypeID->id)
//                ->where('df.field_id', 'staff_photo')
//                ->select('df.id')
//                ->first();
//            $staffPhotos = DB::table('dynamic_field_users as ads')
//                ->join('dynamic_field_user_datas as si', 'ads.id', 'si.user_id')
//                ->where('dynamic_field_id', $staffPhotoDFid->id)
//                ->select('si.user_id', 'si.value')
//                ->get();
//
//            foreach ($applications as $abi => $single) {
//                $single_user = [];
//                $single_user['id'] = $single->id;
//                $single_user['id_no'] = $single->user_identification_no;
//                $single_user['first_name'] = null;
//                $single_user['last_name'] = null;
//                $single_user['phone'] = null;
//                $single_user['email'] = null;
//                $single_user['photo'] = null;
//                foreach ($staffFirstName as $tal => $first) {
//                    if ($single->id == $first->user_id) {
//                        $single_user['first_name'] = $first->value;
//                    }
//                }
//                foreach ($staffLastName as $tal => $last) {
//                    if ($single->id == $last->user_id) {
//                        $single_user['last_name'] = $last->value;
//                    }
//                }
//                foreach ($staffPhoneNumbers as $tal => $phone) {
//                    if ($single->id == $phone->user_id) {
//                        $single_user['phone'] = $phone->value;
//                    }
//                }
//                foreach ($staffEmails as $tal => $email) {
//                    if ($single->id == $email->user_id) {
//                        $single_user['email'] = $email->value;
//                    }
//                }
//                foreach ($staffPhotos as $tal => $photo) {
//                    if ($single->id == $photo->user_id) {
//                        $single_user['photo'] = $photo->value;
//                    }
//                }
//                $details[] = $single_user;
//            }teacher
            //dd($details);
            return $details;
        }
        else if ($type=="staffs"){
            $applications  =  DB::table('dynamic_field_users as as')
                ->where([
                    ['user_type','=','staff'],
                    ['status','=','active'],
                    ['deleted_at','=',null]
                ])
                ->select('*')
                ->get();
            $groupTypeID  =  GroupType::where('group_type','staff')->first();
            $staffFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
            /*$staffFirstName=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffFirstNameDFid->id)
                ->select('si.user_id','si.value')
                ->get();*/
            $staffMiddleNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $groupTypeID->id)
                ->where('df.field_id', 'staff_middle_name')
                ->select('df.id')
                ->first();
            $staffLastNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_last_name')
                ->select('df.id')
                ->first();
            /*$staffLastName=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffLastNameDFid->id)
                ->select('si.user_id','si.value')
                ->get();*/
            $staffPhoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_phone')
                ->select('df.id')
                ->first();
            /*$staffPhoneNumbers=DB::table('dynamic_field_users as as')
                ->join('dynamic_field_user_datas as si','as.id','si.user_id')
                ->where('dynamic_field_id',$staffPhoneNoDFid->id)
                ->select('si.user_id','si.value')
                ->get();*/
            $staffEmailDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_email')
                ->select('df.id')
                ->first();
            /*$staffEmails=DB::table('dynamic_field_users as as')
                ->join('dynamic_field_user_datas as si','as.id','si.user_id')
                ->where('dynamic_field_id',$staffEmailDFid->id)
                ->select('si.user_id','si.value')
                ->get();*/
            $staffPhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_photo')
                ->select('df.id')
                ->first();
            /*$staffPhotos=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffPhotoDFid->id)
                ->select('si.user_id','si.value')
                ->get();*/
            $staffDesignationDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_designation')
                ->select('df.id')
                ->first();
            $userVillId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_vill')
//                ->where('df.label_name','Vill/Ward')
                ->select('df.id')
                ->first();
            $userPOId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_po')
//                ->where('df.label_name','Post Office')
                ->select('df.id')
                ->first();
            $userPSId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_ps')
//                ->where('df.label_name','PS')
                ->select('df.id')
                ->first();
            $userDistrictId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_district')
//                ->where('df.label_name','District')
                ->select('df.id')
                ->first();
            $userStateId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_state')
//                ->where('df.label_name','State')
                ->select('df.id')
                ->first();
            $userPInId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_pin')
                ->select('df.id')
                ->first();
//            dd($userPInId);
            $userDobId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_dob')
                ->select('df.id')
                ->first();

        //    dd($staffDesignationDFid);
            $details  =  [];
            foreach ($applications as $abi=>$single){
                $all    =   false;
                if ($status=="all"){
                    $all    =   true;
                }
                $check_active   =   self::retrieveUserStatus("staff",$single->id);
                if($check_active->status=="active") {
                    $all = true;
                }

                    $single_user = [];
                    $single_user['id'] = $single->id;
                    $single_user['roll_no'] = $single->user_identification_no;
                    $single_user['id_no'] = self::retrieveUniqueId("staff", $single->id);
                    $single_user['first_name'] = self::getUserDyFdValue('staff', $single->id, $staffFirstNameDFid->id);
                    $single_user['last_name'] = self::getUserDyFdValue('staff', $single->id, $staffLastNameDFid->id);
                    $single_user['staff_full_name'] = $single_user['first_name'] . " " . $single_user['last_name'];
                    $single_user['phone'] = self::getUserDyFdValue('staff', $single->id, $staffPhoneNoDFid->id);
                    $single_user['email'] = self::getUserDyFdValue('staff', $single->id, $staffEmailDFid->id);
                    $single_user['dob'] = "";
                    $single_user['dob_formated'] = "";
                    if ($userDobId) {
                        $single_user['dob'] = self::getUserDyFdValue('staff', $single->id, $userDobId->id);
                        //dd(self::getUserDyFdValue('student',$single->id,$studentDobId->id));
                        try {
                            $single_user['dob_formated'] = Carbon::parse(self::getUserDyFdValue('staff', $single->id, $userDobId->id))->format('d-M-Y');
                        }
                        catch(\Exception $e){
                            $single_user['dob_formated'] =  "";
                        }
                    }
                    $single_user['designation'] = "";
                    if ($staffDesignationDFid) {
                        $single_user['designation'] = self::getUserDyFdValue('staff', $single->id, $staffDesignationDFid->id);
                    }
                $single_user['middle_name']  =  "";

                if ($staffMiddleNameDFid) {
                    $single_user['middle_name'] = self::getUserDyFdValue('staff', $single->id, $staffMiddleNameDFid->id);
                }
                    /*$single_user['first_name']  =  null;
                    $single_user['last_name']   =  null;
                    $single_user['phone']       =  null;
                    $single_user['email']       =  null;*/
                    $single_user['photo'] = asset('/storage/male.jpg');
                    $single_user['photo_thumbnail'] = asset('/storage/male.jpg');
                    $single_user['status'] = Login::where('unique_id', $single_user['id_no'])->first()->status;
                    $image_value = self::getUserDyFdValue('staff', $single->id, $staffPhotoDFid->id);
                    if ($image_value <> null) {
                        $imageUrl = asset('/storage/staff/photos/' . $image_value);
                        $single_user['photo'] = $imageUrl;
                        if (Storage::disk('public')->exists('staff/photos_thumbnails/' . $image_value)) {
                            $single_user['photo_thumbnail'] = asset('/storage/staff/photos_thumbnails/' . $image_value);
                        } else {
                            $single_user['photo_thumbnail'] = asset('/storage/staff/photos/' . $image_value);
                        }
//                        $single_user['photo_thumbnail'] = asset('/storage/staff/photos_thumbnails/' . $image_value);
//                    $single_user['photo'] = self::imageCompress($imageUrl, 500, 400);
                    }
                    $single_user['address'] = "";
                    $typeId = $single->id;
                    if ($userVillId) {
                        $single_user['address'] = "Vill/WN: " . self::getUserDyFdValue('staff', $typeId, $userVillId->id);
                    }
                    if ($userPOId) {
                        $single_user['address'] = $single_user['address'] . "; P.O: " . self::getUserDyFdValue('staff', $typeId, $userVillId->id);
                    }
                    if ($userPSId) {
                        $single_user['address'] = $single_user['address'] . "; P.S:" . self::getUserDyFdValue('staff', $typeId, $userPSId->id);
                    }
                    if ($userDistrictId) {
                        $single_user['address'] = $single_user['address'] . "; Dist:" . self::getUserDyFdValue('staff', $typeId, $userDistrictId->id);
                    }
                    if ($userStateId) {
                        $single_user['address'] = $single_user['address'] . "; State:" . self::getUserDyFdValue('staff', $typeId, $userStateId->id);
                    }
                    if ($userPInId) {
                        $single_user['address'] = $single_user['address'] . "; PIN:" . self::getUserDyFdValue('staff', $typeId, $userPInId->id);
                    }
                    /*foreach ($staffFirstName as $tal=>$first){
                        if ($single->id==$first->user_id){
                            $single_user['first_name']  =  $first->value;
                        }
                    }
                    foreach ($staffLastName as $tal=>$last){
                        if ($single->id==$last->user_id){
                            $single_user['last_name']  =  $last->value;
                        }
                    }
                    foreach ($staffPhoneNumbers as $tal=>$phone){
                        if ($single->id==$phone->user_id){
                            $single_user['phone']  =  $phone->value;
                        }
                    }
                    foreach ($staffEmails as $tal=>$email){
                        if ($single->id==$email->user_id){
                            $single_user['email']  =  $email->value;
                        }
                    }
                    foreach ($staffPhotos as $tal=>$photo){
                        if ($single->id==$photo->user_id){
                            $imageUrl   =   asset('/storage/staff/photos/'.$photo->value);
                            $single_user['photo']       =  self::imageCompress($imageUrl,500,400);
                            //$single_user['photo']  =  asset('/storage/staff/photos/'.$photo->value);
                        }
                    }*/
                if ($all==false){
//                    dd($abi);
                    unset($applications[$abi]);
                }
                else {
                    $details[] = $single_user;
                }
            }
            //dd($details);
            return $details;
        }
        /*else if ($type=="parents"){
            $retrieveAllParents  =  ParentGuardian::where([
                'status'      =>  'active',
                'deleted_at'  =>  null,
            ])->get();
            return[
                'details'  =>  $retrieveAllParents,
            ];
        }*/
        else{
        }
    }

    public static function classType($type,$type_id){
        if ($type=="course"){
            $cour =  AcademicCourse::findOrFail($type_id,['short_code']);
            return $cour->short_code;
        }
        else if ($type=="specialization"){
            $spe  =  AcademicSpecialization::findOrFail($type_id,['short_code','course_id']);
            $cour =  AcademicCourse::findOrFail($spe->course_id,['short_code']);
            return  $cour->short_code." (".$spe->short_code.")";
        }
        else{

        }
    }

    public static function showType($type,$type_id){
        if ($type=="department"){
            $dept =  Department::findOrFail($type_id,['name']);
            return $dept->name;
        }
        else if ($type=="specialization"){
            $spe  =  AcademicSpecialization::findOrFail($type_id,['name','dept_id']);
            $dept =  Department::findOrFail($spe->dept_id,['name']);
            return  $dept->name." (".$spe->name.")";
        }
        else if ($type=="course"){
            $course  =  AcademicCourse::findOrFail($type_id,['name']);
            return  $course->name;
        }
        else{

        }
    }

    public static function getAvailableLeave($id){
        $selectApprovedLeave = LeaveRequest::where([
            ['l_m_id','=',$id],
            ['status','=',"approved"]
        ])->get();
        $approvedLeave = 0;
        foreach ($selectApprovedLeave as $single){
            if ($single->halfday==0) {
                $cou = (Carbon::parse($single->date_from))->diffInDays(Carbon::parse($single->date_till));
                $cou++;
            }
            else{
                $cou = (Carbon::parse($single->date_from))->diffInDays(Carbon::parse($single->date_till));
                $cou++;
                $cou *= 0.5;
            }
            $approvedLeave += $cou;
        }
        return $approvedLeave;

    }

    public static function getFeesName($feesId){
        $feesName   = FinanceFee::findOrFail($feesId);
        return $feesName->fees_name;
    }

    public static function hashDBIds(array $idFieldsToHash,$inputCollection){
        foreach ($inputCollection as $key => $inputRow){
            foreach ($idFieldsToHash as $fieldName){
                $inputCollection[$key][$fieldName] = Hashids::encode($inputRow[$fieldName]);
            }
        }
        return $inputCollection;
    }

    public static function hashDBIdsNew(array $idFieldsToHash,$inputCollection){
        foreach ($inputCollection as $key => $inputRow){
            foreach ($idFieldsToHash as $fieldName){
                $inputCollection[$key]->$fieldName = Hashids::encode($inputRow->$fieldName);
            }
        }
        return $inputCollection;
    }

    public static function checkInvoices($fId){
        $fees_id   =  Hashids::decode($fId)[0];
        if (FinanceInvoice::where('fees_id','=',$fees_id)->exists()){
            return true;
        }
        else{
            false;
        }
    }

    public static function getInvoicePaymentAmount($iId){
        $amount_paid  =  0;
        $invoice_id   =  Hashids::decode($iId)[0];
        $invoiceDetail  =   FinanceInvoice::findOrFail($invoice_id,['id','invoice_id','fees_id','type','type_id','invoice_date','due_date','discount_label','discount_qty','discount_type','tot_amount','tot_paid_amount']);
        if ($invoiceDetail->tot_paid_amount<>null){
            return $invoiceDetail->tot_paid_amount;
        }
        else {
            $invoice_payments = FinanceInvoicePayment::where('invoice_id', '=', $invoice_id)->sum('paid_amount');
            //update
            $invoiceDetail->tot_paid_amount  =   $invoice_payments;
            $invoiceDetail->update();
            //update
            return $invoice_payments;
        }
        /*$invoice_payments   =   FinanceInvoicePayment::where('invoice_id','=',$invoice_id)->get(['paid_amount']);
        foreach ($invoice_payments as $single_payment){
            $amount_paid=$amount_paid   +   $single_payment->paid_amount;
        }
        return $amount_paid;*/
    }

    public static function getInvoiceTotal($iId){
        $invoiceId  =   Hashids::decode($iId)[0];

        $invoiceDetail  =   FinanceInvoice::findOrFail($invoiceId,['id','invoice_id','fees_id','type','type_id','invoice_date','due_date','discount_label','discount_qty','discount_type','tot_amount','tot_paid_amount']);

        if ($invoiceDetail->tot_amount>0){
            return $invoiceDetail->tot_amount;
        }
//        elseif($invoiceDetail->tot_amount==null || $invoiceDetail->tot_amount==0) {
        elseif($invoiceDetail->tot_amount===null) {
//            dd('aa',$invoiceId,$invoiceDetail);
            $invoiceItem = FinanceInvoiceItem::where('invoice_id', '=', $invoiceId)->get(['id','item_name', 'item_description', 'rate', 'qty','discount','dis_type']);
            $invoiceTax = FinanceInvoiceItemTax::where('invoice_id', '=', $invoiceId)->get();
            $totWithoutDiscount = 0;
            $inside_item_discount   =   false;
            $grand_total  =   0;
            $grand_discount  =   0;
            $grand_tax  =   0;
            foreach ($invoiceItem as $key => $singleItem) {
                $grand_total  =   $grand_total  +($singleItem->rate * $singleItem->qty);
                $abi_sinItem_total  =   ($singleItem->rate * $singleItem->qty);

                if ($abi_sinItem_total>0) {
                    //new 2
                    if ($singleItem->dis_type == "percentage") {
                        $inside_item_discount = true;
                        $grand_discount = $grand_discount + ($singleItem->discount / 100) * $abi_sinItem_total;
                        $abi_sinItem_total = $abi_sinItem_total - (($singleItem->discount / 100) * $abi_sinItem_total);
                    }
                    elseif ($singleItem->dis_type == "amount") {
                        $inside_item_discount = true;
                        $grand_discount = $grand_discount + $singleItem->discount;
                        $abi_sinItem_total = ($abi_sinItem_total - $singleItem->discount);
                    }
                    else {}
                }
                //new 2

                //new
//                dd($invoiceDetail->fees_id,$singleItem->item_name);
                $fees_item_id   =   FinanceFeeItem::where([
                    'fees_id'   =>  $invoiceDetail->fees_id,
                    'item_name' =>  $singleItem->item_name
                ])
                    ->first();
                    if($fees_item_id<>null) {
//                dd($sinItem,$fees_item_id);
                        if (FinanceFeesItemsDiscount::where([
                            'item_id' => $fees_item_id->id
                        ])->exists()) {
                            $item_discounts = DB::table('finance_fees_discounts as ffd')
                                ->join('finance_fees_items_discounts as ffid', 'ffd.id', '=', 'ffid.discount_id')
                                ->where([
                                    'ffid.item_id' => $fees_item_id->id
                                ])->get(['*']);
                            //dd($item_discounts);

                            $abi_item_single_discount = 0;
                            foreach ($item_discounts as $abiDis) {
//                        dd($item_discounts,$invoiceDetail);
                                if (FinanceFeesStudentDiscount::where([
                                    'discount_id' => $abiDis->discount_id,
                                    'student_id' => $invoiceDetail->type_id
                                ])->exists()) {
//                            dd('bb');
//                            dd($singleItem->id,$abiDis->discount_id,$abiDis->percentage);
                                    if (!FinanceInvoiceStudentItemDiscount::where([
                                        'item_id' => $singleItem->id,
                                        'discount_id' => $abiDis->discount_id,
                                    ])->exists()) {
                                        $newItemStdSave = new FinanceInvoiceStudentItemDiscount();
                                        $newItemStdSave->item_id = $singleItem->id;
                                        $newItemStdSave->discount_id = $abiDis->discount_id;
                                        $newItemStdSave->percentage = $abiDis->percentage;
                                        $newItemStdSave->type = $abiDis->type;
                                        $newItemStdSave->save();

                                        //
                                        $abi_item_single_discount = $abiDis->percentage;
                                        if ($abi_item_single_discount > 0 && $abiDis->type=="percentage") {
                                            $itm_discount = ($abi_sinItem_total - (($abi_item_single_discount / 100) * $abi_sinItem_total));
//                        dd($itm_discount);
                                            $totWithoutDiscount = $totWithoutDiscount + $itm_discount;
                                            $grand_discount =   $grand_discount +   (($abi_item_single_discount / 100) * $abi_sinItem_total);
                                        } else if ($abi_item_single_discount > 0 && $abiDis->type=="amount") {
                                            $totWithoutDiscount = $totWithoutDiscount + ($abi_sinItem_total -   $abi_item_single_discount);
                                            $grand_discount =   $grand_discount +   $abi_item_single_discount;
                                        }
                                        else{
//                                            dd("$abiDis->type $abi_item_single_discount other then percentage/amount");
                                        }
                                        //

                                    }

                                }
                            }
                            //TODO if percentage and rs applied to single item for single student
//                        ->sum('ffd.percentage');
//                    dd($abi_item_single_discount);

                        } else {
                            $totWithoutDiscount = $totWithoutDiscount + $abi_sinItem_total;
                        }
//                dd($totWithoutDiscount);
                    }

                //new


            }

            //18-08
            foreach ($invoiceItem as $key => $singleItem) {
                $retInvItem =  FinanceInvoiceItem::findOrFail($singleItem->id);
                $totWithoutDiscount =   $singleItem->rate  *   $singleItem->qty;
                $tot_discount   =   0;
                $abi_discount_type   =   "";
                $abi_discount   =   "";
                $checkFeesItemDis   =   FinanceFeesItemsDiscount::where([
                    'item_id'   =>  $retInvItem->fees_item_id
                ])->get();
                foreach ($checkFeesItemDis as $sinFeeItemDis){
                    $checkStdContainDiscount    =   FinanceFeesStudentDiscount::where([
                        'discount_id'   =>  $sinFeeItemDis->discount_id,
                        'student_id'    =>  $invoiceDetail->type_id
                    ])->first();
                    if ($checkStdContainDiscount){
                        $dis    =   FinanceFeesDiscount::findOrFail($sinFeeItemDis->discount_id);
                        if ($dis->type == "percentage") {
                            $abi_discount_type  =   $dis->type;
                            $abi_discount   =   $dis->percentage;
                            $amount = ($dis->percentage / 100) * ($singleItem->rate * $singleItem->qty);
//                                                $totWithoutDiscount = $totWithoutDiscount - $amount;
                            $tot_discount += $amount;
                            break;
                        } else if ($dis->type == "amount") {
                            $abi_discount   =   $dis->percentage;
                            $abi_discount_type  =   $dis->type;
//                                                $totWithoutDiscount = $totWithoutDiscount - $dis->percentage;
                            $tot_discount += $dis->percentage;
                            break;
                        } else {

                        }

                    }
                }
                if ($abi_discount_type<>"") {
                    $retInvItem->tot_dis = $tot_discount;
                    $retInvItem->tot_amt = $totWithoutDiscount - $tot_discount;

                    $retInvItem->discount = $abi_discount;
                    $retInvItem->dis_type = $abi_discount_type;
                    $retInvItem->update();
                }
            }
            //18-08



            if (!$inside_item_discount){
                $totWithDiscount = 0;
                if ($invoiceDetail->discount_qty <> null) {
                    if ($invoiceDetail->discount_type == "percentage") {
                        $grand_discount =   $grand_discount +   (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                        $totWithDiscount = $totWithoutDiscount - (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                    } else {
                        $grand_discount =   $grand_discount +   $invoiceDetail->discount_qty;
                        $totWithDiscount = $totWithoutDiscount - $invoiceDetail->discount_qty;
                    }
                } else {
                    $totWithDiscount = $totWithoutDiscount;
                }
            }
            else {
                $totWithDiscount = $totWithoutDiscount;
            }

            $totWithTax = $totWithDiscount;
            if ($invoiceTax) {
                $totTaxPer = 0;
                foreach ($invoiceTax as $key => $sinTax) {
                    $totTaxPer = $totTaxPer + $sinTax->tax_rate;
                }
                $grand_tax  =   ($totTaxPer / 100) * $totWithDiscount;
                $totWithTax = $totWithDiscount + (($totTaxPer / 100) * $totWithDiscount);
            } else {
                //no tax
                $totWithTax = $totWithDiscount;
            }
            //update
            $invoiceDetail->tot_amount      =   $grand_total-$grand_discount;
            if ($invoiceDetail->tot_paid_amount==null) {
                $invoiceDetail->tot_paid_amount = 0;
            }
            $invoiceDetail->grand_total     =   $grand_total;
            $invoiceDetail->grand_discount  =   $grand_discount;
            $invoiceDetail->grand_tax       =   $grand_tax;
            $invoiceDetail->update();
            //update

            return $totWithTax;
        }
    }

    public static function getInvoiceGrandTotal($iId){
        $invoiceId  =   Hashids::decode($iId)[0];

        $invoiceDetail  =   FinanceInvoice::findOrFail($invoiceId,['id','invoice_id','fees_id','type','type_id','invoice_date','due_date','discount_label','discount_qty','discount_type','tot_amount','tot_paid_amount','grand_total']);

        if ($invoiceDetail->tot_amount>0){
            return $invoiceDetail->grand_total;
        }
//        elseif($invoiceDetail->tot_amount==null || $invoiceDetail->tot_amount==0) {
        elseif($invoiceDetail->tot_amount===null) {
//            dd('aa',$invoiceId,$invoiceDetail);
            $invoiceItem = FinanceInvoiceItem::where('invoice_id', '=', $invoiceId)->get(['id','item_name', 'item_description', 'rate', 'qty','discount','dis_type']);
            $invoiceTax = FinanceInvoiceItemTax::where('invoice_id', '=', $invoiceId)->get();
            $totWithoutDiscount = 0;
            $inside_item_discount   =   false;
            $grand_total  =   0;
            $grand_discount  =   0;
            $grand_tax  =   0;
            foreach ($invoiceItem as $key => $singleItem) {
                $grand_total  =   $grand_total  +($singleItem->rate * $singleItem->qty);
                $abi_sinItem_total  =   ($singleItem->rate * $singleItem->qty);

                if ($abi_sinItem_total>0) {
                    //new 2
                    if ($singleItem->dis_type == "percentage") {
                        $inside_item_discount = true;
                        $grand_discount = $grand_discount + ($singleItem->discount / 100) * $abi_sinItem_total;
                        $abi_sinItem_total = $abi_sinItem_total - (($singleItem->discount / 100) * $abi_sinItem_total);
                    }
                    elseif ($singleItem->dis_type == "amount") {
                        $inside_item_discount = true;
                        $grand_discount = $grand_discount + $singleItem->discount;
                        $abi_sinItem_total = ($abi_sinItem_total - $singleItem->discount);
                    }
                    else {}
                }
                //new 2

                //new
//                dd($invoiceDetail->fees_id,$singleItem->item_name);
                $fees_item_id   =   FinanceFeeItem::where([
                    'fees_id'   =>  $invoiceDetail->fees_id,
                    'item_name' =>  $singleItem->item_name
                ])
                    ->first();
                    if($fees_item_id<>null) {
//                dd($sinItem,$fees_item_id);
                        if (FinanceFeesItemsDiscount::where([
                            'item_id' => $fees_item_id->id
                        ])->exists()) {
                            $item_discounts = DB::table('finance_fees_discounts as ffd')
                                ->join('finance_fees_items_discounts as ffid', 'ffd.id', '=', 'ffid.discount_id')
                                ->where([
                                    'ffid.item_id' => $fees_item_id->id
                                ])->get(['*']);
                            //dd($item_discounts);

                            $abi_item_single_discount = 0;
                            foreach ($item_discounts as $abiDis) {
//                        dd($item_discounts,$invoiceDetail);
                                if (FinanceFeesStudentDiscount::where([
                                    'discount_id' => $abiDis->discount_id,
                                    'student_id' => $invoiceDetail->type_id
                                ])->exists()) {
//                            dd('bb');
//                            dd($singleItem->id,$abiDis->discount_id,$abiDis->percentage);
                                    if (!FinanceInvoiceStudentItemDiscount::where([
                                        'item_id' => $singleItem->id,
                                        'discount_id' => $abiDis->discount_id,
                                    ])->exists()) {
                                        $newItemStdSave = new FinanceInvoiceStudentItemDiscount();
                                        $newItemStdSave->item_id = $singleItem->id;
                                        $newItemStdSave->discount_id = $abiDis->discount_id;
                                        $newItemStdSave->percentage = $abiDis->percentage;
                                        $newItemStdSave->type = $abiDis->type;
                                        $newItemStdSave->save();

                                        //
                                        $abi_item_single_discount = $abiDis->percentage;
                                        if ($abi_item_single_discount > 0 && $abiDis->type=="percentage") {
                                            $itm_discount = ($abi_sinItem_total - (($abi_item_single_discount / 100) * $abi_sinItem_total));
//                        dd($itm_discount);
                                            $totWithoutDiscount = $totWithoutDiscount + $itm_discount;
                                            $grand_discount =   $grand_discount +   (($abi_item_single_discount / 100) * $abi_sinItem_total);
                                        } else if ($abi_item_single_discount > 0 && $abiDis->type=="amount") {
                                            $totWithoutDiscount = $totWithoutDiscount + ($abi_sinItem_total -   $abi_item_single_discount);
                                            $grand_discount =   $grand_discount +   $abi_item_single_discount;
                                        }
                                        else{
//                                            dd("$abiDis->type $abi_item_single_discount other then percentage/amount");
                                        }
                                        //

                                    }

                                }
                            }
                            //TODO if percentage and rs applied to single item for single student
//                        ->sum('ffd.percentage');
//                    dd($abi_item_single_discount);

                        } else {
                            $totWithoutDiscount = $totWithoutDiscount + $abi_sinItem_total;
                        }
//                dd($totWithoutDiscount);
                    }

                //new


            }

            //18-08
            foreach ($invoiceItem as $key => $singleItem) {
                $retInvItem =  FinanceInvoiceItem::findOrFail($singleItem->id);
                $totWithoutDiscount =   $singleItem->rate  *   $singleItem->qty;
                $tot_discount   =   0;
                $abi_discount_type   =   "";
                $abi_discount   =   "";
                $checkFeesItemDis   =   FinanceFeesItemsDiscount::where([
                    'item_id'   =>  $retInvItem->fees_item_id
                ])->get();
                foreach ($checkFeesItemDis as $sinFeeItemDis){
                    $checkStdContainDiscount    =   FinanceFeesStudentDiscount::where([
                        'discount_id'   =>  $sinFeeItemDis->discount_id,
                        'student_id'    =>  $invoiceDetail->type_id
                    ])->first();
                    if ($checkStdContainDiscount){
                        $dis    =   FinanceFeesDiscount::findOrFail($sinFeeItemDis->discount_id);
                        if ($dis->type == "percentage") {
                            $abi_discount_type  =   $dis->type;
                            $abi_discount   =   $dis->percentage;
                            $amount = ($dis->percentage / 100) * ($singleItem->rate * $singleItem->qty);
//                                                $totWithoutDiscount = $totWithoutDiscount - $amount;
                            $tot_discount += $amount;
                            break;
                        } else if ($dis->type == "amount") {
                            $abi_discount   =   $dis->percentage;
                            $abi_discount_type  =   $dis->type;
//                                                $totWithoutDiscount = $totWithoutDiscount - $dis->percentage;
                            $tot_discount += $dis->percentage;
                            break;
                        } else {

                        }

                    }
                }
                if ($abi_discount_type<>"") {
                    $retInvItem->tot_dis = $tot_discount;
                    $retInvItem->tot_amt = $totWithoutDiscount - $tot_discount;

                    $retInvItem->discount = $abi_discount;
                    $retInvItem->dis_type = $abi_discount_type;
                    $retInvItem->update();
                }
            }
            //18-08



            if (!$inside_item_discount){
                $totWithDiscount = 0;
                if ($invoiceDetail->discount_qty <> null) {
                    if ($invoiceDetail->discount_type == "percentage") {
                        $grand_discount =   $grand_discount +   (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                        $totWithDiscount = $totWithoutDiscount - (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                    } else {
                        $grand_discount =   $grand_discount +   $invoiceDetail->discount_qty;
                        $totWithDiscount = $totWithoutDiscount - $invoiceDetail->discount_qty;
                    }
                } else {
                    $totWithDiscount = $totWithoutDiscount;
                }
            }
            else {
                $totWithDiscount = $totWithoutDiscount;
            }

            $totWithTax = $totWithDiscount;
            if ($invoiceTax) {
                $totTaxPer = 0;
                foreach ($invoiceTax as $key => $sinTax) {
                    $totTaxPer = $totTaxPer + $sinTax->tax_rate;
                }
                $grand_tax  =   ($totTaxPer / 100) * $totWithDiscount;
                $totWithTax = $totWithDiscount + (($totTaxPer / 100) * $totWithDiscount);
            } else {
                //no tax
                $totWithTax = $totWithDiscount;
            }
            //update
            $invoiceDetail->tot_amount      =   $grand_total-$grand_discount;
            if ($invoiceDetail->tot_paid_amount==null) {
                $invoiceDetail->tot_paid_amount = 0;
            }
            $invoiceDetail->grand_total     =   $grand_total;
            $invoiceDetail->grand_discount  =   $grand_discount;
            $invoiceDetail->grand_tax       =   $grand_tax;
            $invoiceDetail->update();
            //update

            return $totWithTax;
        }
    }

    public static function getInvoiceTotalForce($iId){
        $invoiceId  =   Hashids::decode($iId)[0];
        $invoiceDetail  =   FinanceInvoice::findOrFail($invoiceId,['id','invoice_id','fees_id','type','type_id','invoice_date','due_date','discount_label','discount_qty','discount_type','tot_amount','tot_paid_amount']);
        $invoiceItem = FinanceInvoiceItem::where('invoice_id', '=', $invoiceId)->get(['id','item_name', 'item_description', 'rate', 'qty','discount','dis_type']);
        $invoiceTax = FinanceInvoiceItemTax::where('invoice_id', '=', $invoiceId)->get();

        $totWithoutDiscount     = 0;
        $inside_item_discount   =   false;
        $grand_total            =   0;
        $grand_discount         =   0;
        $grand_tax              =   0;
        foreach ($invoiceItem as $key => $singleItem) {
            $grand_total  =   $grand_total  +($singleItem->rate * $singleItem->qty);
            $abi_sinItem_total  =   ($singleItem->rate * $singleItem->qty);
//            dd($abi_sinItem_total);

            if ($abi_sinItem_total>0) {
                //new 2
                if ($singleItem->dis_type == "percentage") {
                    $inside_item_discount = true;
                    $grand_discount = $grand_discount + ($singleItem->discount / 100) * $abi_sinItem_total;
                    $abi_sinItem_total = $abi_sinItem_total - (($singleItem->discount / 100) * $abi_sinItem_total);
//                    dd($abi_sinItem_total);
                    $totWithoutDiscount +=  $abi_sinItem_total;
                }
                elseif ($singleItem->dis_type == "amount") {
                    $inside_item_discount = true;
                    $grand_discount = $grand_discount + $singleItem->discount;
                    $abi_sinItem_total = ($abi_sinItem_total - $singleItem->discount);
                    $totWithoutDiscount +=  $abi_sinItem_total;
                }
                else {
                    $totWithoutDiscount +=  $abi_sinItem_total;
                }
            }
            //new 2
        }
//        dd($totWithoutDiscount);
        if (!$inside_item_discount){
            $totWithDiscount = 0;
            if ($invoiceDetail->discount_qty <> null) {
                if ($invoiceDetail->discount_type == "percentage") {
                    $grand_discount =   $grand_discount +   (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                    $totWithDiscount = $totWithoutDiscount - (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                } else {
                    $grand_discount =   $grand_discount +   $invoiceDetail->discount_qty;
                    $totWithDiscount = $totWithoutDiscount - $invoiceDetail->discount_qty;
                }
            } else {
                $totWithDiscount = $totWithoutDiscount;
            }
        }
        else {
            $totWithDiscount = $totWithoutDiscount;
        }

        $totWithTax = $totWithDiscount;
        if ($invoiceTax) {
            $totTaxPer = 0;
            foreach ($invoiceTax as $key => $sinTax) {
                $totTaxPer = $totTaxPer + $sinTax->tax_rate;
            }
            $grand_tax  =   ($totTaxPer / 100) * $totWithDiscount;
            $totWithTax = $totWithDiscount + (($totTaxPer / 100) * $totWithDiscount);
        } else {
            //no tax
            $totWithTax = $totWithDiscount;
        }

        //update
        $invoiceDetail->tot_amount      =   $totWithTax;
        if ($invoiceDetail->tot_paid_amount==null) {
            $invoiceDetail->tot_paid_amount = 0;
        }
        $invoiceDetail->grand_total     =   $grand_total;
        $invoiceDetail->grand_discount  =   $grand_discount;
        $invoiceDetail->grand_tax       =   $grand_tax;
        $invoiceDetail->update();
        //update
//        dd($invoiceDetail);

        return $totWithTax;
    }

    public static function PayerType($pType,$pId){
        if($pType=='section'){
            if (Section::findOrFail($pId)){
                return Section::findOrFail($pId)->name.',';
            }
            else{
                return '';
            }
        }
        elseif ($pType=='subject'){
            //dd('aa');
            if (Subject::findOrFail($pId)){
                return Subject::findOrFail($pId)->name.',';
            }
            else{
                return '';
            }
        }
        elseif ($pType=='class'){
            if (Clas::findOrFail($pId)->exists()){
                return Clas::findOrFail($pId)->name.',';
            }
            else{
                return '';
            }
        }
        elseif ($pType=='student'){

        }
        else{

        }

    }

    public static function checkAutoCriteria($badgeId){
        $badgeId    =   Hashids::decode($badgeId)[0];
        if (BadgeAutoIssue::where('fk_badge_id',$badgeId)->exists()){
            return true;
        }
        else{
            return false;
        }
    }

    public static function checkManualCriteria($badgeId){
        $badgeId    =   Hashids::decode($badgeId)[0];
        if (BadgeManualIssue::where('fk_badge_id',$badgeId)->exists()){
            return true;
        }
        else{
            return false;
        }
    }

    public static function gradeName($gradeId){
        $checkGrade  =   Grade::findOrFail($gradeId);
        if ($checkGrade){
            return $checkGrade->name;
        }
        else{
            return null;
        }
    }

    public static function findAssessment($assId){
        $assessmentDetail  =   Assessment::findOrFail($assId);
        if ($assessmentDetail){
            return $assessmentDetail->name;
        }
        else{
            return null;
        }
    }

    public static function checkWorkshopAttempt($workId){
        if (LMSWorkshopAttempt::where('workshop_id',$workId)->exists()){
            return 1;
        }
        else{
            return 0;
        }
    }

    public static function checkWorkshopFileExtension($workId){
        $extensions  =   DB::table('file_types as ft')
            ->join('l_m_s_workshop_file_types as wft','ft.id','=','wft.file_type_id')
            ->where('wft.workshop_id',$workId)
            ->distinct('ft.file_type')
            ->select('ft.file_type')
            ->get();
        $ext    =   null;
        foreach ($extensions as $key=>$value){
            $ext   =    $ext." ".$value->file_type;
        }
        return $ext;
    }

    public static function checkAssignmentAttempt($assId){
        if (LMSAssignmentAttempt::where('assignment_id',$assId)->exists()){
            return 1;
        }
        else{
            return 0;
        }
    }

    public static function checkAssignmentFileExtension($assId){
        $extensions  =   DB::table('file_types as ft')
            ->join('l_m_s_assignment_file_types as aft','ft.id','=','aft.file_type_id')
            ->where('aft.assignment_id',$assId)
            ->distinct('ft.file_type')
            ->select('ft.file_type')
            ->get();
        $ext    =   null;
        foreach ($extensions as $key=>$value){
            $ext   =    $ext." ".$value->file_type;
        }
        return $ext;
    }

    public static function checkQuestionFileExtension($qnId){
        $extensions  =   DB::table('file_types as ft')
            ->join('l_m_s_question_file_types as qft','ft.id','=','qft.file_type_id')
            ->where('qft.qn_id',$qnId)
            ->distinct('ft.file_type')
            ->select('ft.file_type')
            ->get();
        $ext    =   null;
        foreach ($extensions as $key=>$value){
            $ext   =    $ext." ".$value->file_type;
        }
        return $ext;
    }

    public static function checkQuizQnGenerated($quizId){
        if (LMSQuizSelectedQuestion::where('quiz_id',$quizId)->exists()){
            return 1;
        }
        else{
            return 0;
        }
    }

    public static function checkQuizAttempt($quizId){
        if (LMSQuizStudentAnswer::where('quiz_id',$quizId)->exists()){
            return 1;
        }
        else{
            return 0;
        }
    }

    public static function getCountPostComment($postId){
        return LMSPostComment::where('post_id',$postId)->count();
    }

    public static function getUserContactDetail($type,$typeId,$contact_type){
        if ($type=='student'){
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            if ($contact_type=="email"){
                $studentEmailDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_email')
                    ->select('df.id')
                    ->first();

                $studentEmail       =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where([
                        'si.dynamic_field_id' =>   $studentEmailDFid->id,
                        'si.student_id'       =>   $typeId,
                    ])
                    ->select('si.student_id','si.value')
                    ->first();
                if($studentEmail) {
                    return $studentEmail->value;
                }
                else{
                    return null;
                }
            }
            else if ($contact_type=="phone"){
                $studentPhoneDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_phone')
                    ->select('df.id')
                    ->first();

                $studentPhone        =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where([
                        'si.dynamic_field_id'  =>   $studentPhoneDFid->id,
                        'si.student_id'        =>   $typeId,
                    ])
                    ->select('si.value')
                    ->first();
                if($studentPhone) {
                    return $studentPhone->value;
                }
                else{
                    return null;
                }
            }
            else{

            }
        }
        else if ($type=='teacher'){
            $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
            if ($contact_type=="email"){
                $teacherEmailDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$teacherGroupTypeID->id)
                    ->where('df.field_id','teacher_email')
                    ->select('df.id')
                    ->first();

                $teacherEmail       =   DB::table('teachers as t')
                    ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                    ->where([
                        'dynamic_field_id'  =>  $teacherEmailDFid->id,
                        'ti.teacher_id'     =>   $typeId,
                    ])
                    ->select('ti.teacher_ID','ti.value')
                    ->first();
                if ($teacherEmail) {
                    return $teacherEmail->value;
                }
                else{
                    return null;
                }
            }
            else if ($contact_type=="phone"){
                $teacherPhoneDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$teacherGroupTypeID->id)
                    ->where('df.field_id','teacher_phone')
                    ->select('df.id')
                    ->first();

                $teacherPhone        =   DB::table('teachers as t')
                    ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                    ->where([
                        'dynamic_field_id'  =>  $teacherPhoneDFid->id,
                        'ti.teacher_id'     =>   $typeId,
                    ])
                    ->select('ti.teacher_ID','ti.value')
                    ->first();
                if ($teacherPhone) {
                    return $teacherPhone->value;
                }
                else{
                    return null;
                }
            }
            else{

            }
        }
        else if ($type=='parent'){
            $retrieveParent =   ParentGuardian::find($typeId);
            if ($retrieveParent) {
                if ($contact_type == "phone") {
                    return $retrieveParent->mobile;
                } elseif ($contact_type == "email") {
                    return $retrieveParent->email;
                } else {

                }
            }
            else{

            }
        }
        else if ($type=='staff'){
            $staffGroupTypeID =   GroupType::where('group_type','staff')->first();
            if ($contact_type=="phone") {
                $staffPhoneDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $staffGroupTypeID->id)
                    ->where('df.field_id', 'staff_phone')
                    ->select('df.id')
                    ->first();
                $staffPhone = DB::table('dynamic_field_users as t')
                    ->join('dynamic_field_user_datas as ti', 't.id', 'ti.user_id')
                    ->where([
                        'dynamic_field_id' => $staffPhoneDFid->id,
                        'ti.user_id'       => $typeId,
                    ])
                    ->select('ti.user_id', 'ti.value')
                    ->first();
                if ($staffPhone){
                    return $staffPhone->value;
                }
                else{
                    return null;
                }
            }
            else if ($contact_type=="email"){
                $staffEmailDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_email')
                    ->select('df.id')
                    ->first();
                $staffEmail       =   DB::table('dynamic_field_users as t')
                    ->join('dynamic_field_user_datas as ti','t.id','ti.user_id')
                    ->where([
                        'dynamic_field_id'  =>  $staffEmailDFid->id,
                        'ti.user_id'        =>   $typeId,
                    ])
                    ->select('ti.user_id','ti.value')
                    ->first();
                if ($staffEmail){
                    return $staffEmail->value;
                }
                else{
                    return null;
                }
            }
            else{

            }
        }
        else if ($type=='super_admin'){
            if ($contact_type=="phone") {
                return 1234567890;
            }
            else if ($contact_type=="email"){
                return 'abinash@apexaspire.in';
            }
            else{

            }
        }
        else if ($type=='pre-admission'){
            $groupTypeID =   GroupType::where('group_type','Pre-Admission')->first();
            if ($contact_type=="phone") {
                $phoneDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'pre_parent_phone')
                    ->select('df.id')
                    ->first();
                $phone = DB::table('pre_admission_submissions as pas')
                    ->join('pre_admission_value_datas as pavd', 'pas.id', 'pavd.pre_admission_id')
                    ->where([
                        'dynamic_field_id' => $phoneDFid->id,
                        'pas.id'       => $typeId,
                    ])
                    ->select('pavd.pre_admission_id', 'pavd.value')
                    ->first();
                if ($phone){
                    return $phone->value;
                }
                else{
                    return "0123456789";
                }
            }
            else if ($contact_type=="email"){
                $emailDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'pre_email_phone')
                    ->select('df.id')
                    ->first();
                if ($emailDFid) {
                    $email = DB::table('pre_admission_submissions as pas')
                        ->join('pre_admission_value_datas as pavd', 'pas.id', 'pavd.pre_admission_id')
                        ->where([
                            'dynamic_field_id' => $emailDFid->id,
                            'pas.id' => $typeId,
                        ])
                        ->select('pavd.pre_admission_id', 'pavd.value')
                        ->first();
                    if ($email) {
                        return $email->value;
                    } else {
                        return "demo1@gmail.com";
                    }
                }
                else{
                    return "demo1@gmail.com";
                }
            }
            else{

            }
        }
        else{
            if ($contact_type=="email"){
                return 'demo@gmail.com';
            }
            if ($contact_type=="phone"){
                return '1234567890';
            }

        }
    }

    // return name of user
    public static function getUserDetail($type,$typeId){
        if ($type=='student'){
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName       =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id' =>   $studentFirstNameDFid->id,
                    'si.student_id'       =>   $typeId,
                ])
                ->select('si.student_id','si.value')
                ->first();

            $studentMiddleNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_middle_name')
                ->select('df.id')
                ->first();
            $studentMiddleName = "";
          if ($studentMiddleNameDFid) {
              $studentMiddleName = DB::table('admitted_students as ads')
                  ->join('student_inserts as si', 'ads.id', 'si.student_id')
                  ->where([
                      'si.dynamic_field_id' => $studentMiddleNameDFid->id,
                      'si.student_id' => $typeId,
                  ])
                  ->select('si.student_id', 'si.value')
                  ->first();
          }

            $studentLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_last_name')
                ->select('df.id')
                ->first();

            $studentLastName        =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id'  =>   $studentLastNameDFid->id,
                    'si.student_id'        =>   $typeId,
                ])
                ->select('si.value')
                ->first();


            if ($studentFirstName){
                $mName = "";
                if ($studentMiddleName) {
                    $mName = $studentMiddleName->value;
                }
                $fName  =   $studentFirstName->value;
                if ($studentLastName) {
                    $lName = $studentLastName->value;
                    return $fName." ".$mName." ".$lName;
                }
                else{
                    return $fName;
                }
            }
            return null;

        }
        else if ($type=='teacher'){
            $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();

            $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();

            $teachersFirstName      =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'dynamic_field_id'  =>  $teacherFirstNameDFid->id,
                    'ti.teacher_id'     =>   $typeId,
                ])
                ->select('ti.teacher_ID','ti.value')
                ->first();

            $teacherMiddleNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_middle_name')
                ->select('df.id')
                ->first();
            $teacherMiddleName = "";
            if ($teacherMiddleNameDFid) {
                $teacherMiddleName = DB::table('teachers as t')
                    ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                    ->where([
                        'dynamic_field_id'  =>  $teacherMiddleNameDFid->id,
                        'ti.teacher_id'     =>   $typeId,
                    ])
                    ->select('ti.teacher_ID','ti.value')
                    ->first();
            }

            $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();
            $teachersLastName       =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'dynamic_field_id'  =>  $teacherLastNameDFid->id,
                    'ti.teacher_id'     =>   $typeId,
                ])
                ->select('ti.teacher_ID','ti.value')
                ->first();

            if ($teachersFirstName){
                $mName = "";
                if ($teacherMiddleName) {
                    $mName = $teacherMiddleName->value;
                }
                $fName  =   $teachersFirstName->value;
                if ($teachersLastName) {
                    $lName = $teachersLastName->value;
                    return $fName." ".$mName." ".$lName;
                }
                else{
                    return $fName;
                }
            }
        }
        else if ($type=='parent'){
            $retrieveParent =   ParentGuardian::findOrFail($typeId);
            $father =   $retrieveParent->father_name;
            $mother =   $retrieveParent->mother_name;
            return "Father: ".$father." Mother: ".$mother;
        }
        else if ($type=='staff')
        {
            $staffGroupTypeID =   GroupType::where('group_type','staff')->first();
            $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$staffGroupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
            $staffFirstName      =   DB::table('dynamic_field_users as t')
                ->join('dynamic_field_user_datas as ti','t.id','ti.user_id')
                ->where([
                    'dynamic_field_id'  =>  $staffFirstNameDFid->id,
                    'ti.user_id'     =>   $typeId,
                ])
                ->select('ti.user_id','ti.value')
                ->first();
            $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$staffGroupTypeID->id)
                ->where('df.field_id','staff_last_name')
                ->select('df.id')
                ->first();
            $staffLastName       =   DB::table('dynamic_field_users as t')
                ->join('dynamic_field_user_datas as ti','t.id','ti.user_id')
                ->where([
                    'dynamic_field_id'  =>  $staffLastNameDFid->id,
                    'ti.user_id'     =>   $typeId,
                ])
                ->select('ti.user_id','ti.value')
                ->first();

            /*$fName  =   $staffFirstName->value;
            $lName  =   $staffLastName->value;

            return $fName." ".$lName;*/

            if ($staffFirstName){
                $fName  =   $staffFirstName->value;
                if ($staffLastName) {
                    $lName = $staffLastName->value;
                    return $fName." ".$lName;
                }
                else{
                    return $fName;
                }
            }
        }
        else if ($type=='pre-admission'){
            $groupTypeID     =   GroupType::where('group_type','Pre-Admission')->first();
            $firstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','pre_first_name')
                ->select('df.id')
                ->first();

            $firstName       =   DB::table('pre_admission_submissions as ads')
                ->join('pre_admission_value_datas as si','ads.id','si.pre_admission_id')
                ->where([
                    'si.dynamic_field_id' =>   $firstNameDFid->id,
                    'si.pre_admission_id'       =>   $typeId,
                ])
                ->select('si.pre_admission_id','si.value')
                ->first();

            $lastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','pre_last_name')
                ->select('df.id')
                ->first();

            $lastName        =   DB::table('pre_admission_submissions as ads')
                ->join('pre_admission_value_datas as si','ads.id','si.pre_admission_id')
                ->where([
                    'si.dynamic_field_id'  =>   $lastNameDFid->id,
                    'si.pre_admission_id'        =>   $typeId,
                ])
                ->select('si.value')
                ->first();
            $fName  =   "demo F";
            $lName  =   "demo L";
            if ($firstName){
                $fName  =   $firstName->value;
            }
            if ($lastName){
                $lName  =   $lastName->value;
            }

            return $fName." ".$lName;
        }
        else{
            return 'demo';
        }
    }

    /*public static function getMeetDetail($type,$typeId){
        if ($type=='student'){
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName       =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id' =>   $studentFirstNameDFid->id,
                    'si.student_id'       =>   $typeId,
                ])
                ->select('si.student_id','si.value')
                ->first();

            $studentLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_last_name')
                ->select('df.id')
                ->first();

            $studentLastName        =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id'  =>   $studentLastNameDFid->id,
                    'si.student_id'        =>   $typeId,
                ])
                ->select('si.value')
                ->first();


            $fName  =   $studentFirstName->value;
            $lName  =   $studentLastName->value;

            return $fName." ".$lName;
        }

    }*/

    public static function subjectDetails($subId){
        try {
            $subjectDetail  =   Subject::findOrFail($subId);
            $name_type      =   $subjectDetail->code ." (".substr($subjectDetail->subject_type,0,1).")";
            return  $name_type;
        }
        catch (\Exception $e){
            return "Deleted Subject";
        }
    }

    public static function subjectType($subId){
        try {
            $subjectDetail = Subject::findOrFail($subId);
            $name_type = $subjectDetail->subject_type;
            return  $name_type;
        }
        catch (\Exception $e){
            return "Deleted Subject";
        }

    }

    public static function getAllotedElectiveSubjectCount($subjectid){
        return ElectiveSubjectsAllocation::where('subject_id',$subjectid)->count();
    }



    //library, event, training and placement

    public static function getAssociatedDynamicFieldsByGroupType($groupType){

        $groupType = GroupType::where('group_type', $groupType)->first();
        $fieldType = FieldType::all();
        $fieldRule = FieldRule::all();
        $fieldOptions = FieldOption::all();

        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            ->where('dynamic_groups.group_type_id',$groupType->id)
            ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type')
            ->orderBy('df.position', 'ASC')
            ->get();

        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where('group_type_id',$groupType->id)->get();
        $fieldValidation = FieldValidation::all();
        $data = [
            'groupType'       => $groupType,
            'fieldType'       => $fieldType,
            'fieldRule'       => $fieldRule,
            'dynamicField'    => $dynamicField,
            'dynamicGroup'    => $dynamicGroup,
            'fieldValidation' => $fieldValidation,
            'fieldOptions'    => $fieldOptions,
        ];

        return $data;
    }

    public static function validateDynamicFields($groupType, Request $requestValues, array $dynamicFieldGroupLinkRefs = [])    {
        $additionalRequest = [];
        $keyValues = [];
//        echo "<pre>";
//        print_r($requestValues);
//        echo "<pre>";
        $gt = GroupType::where('group_type', $groupType)->first();
        $df = DB::table('dynamic_fields')
            ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
            ->where('dynamic_groups.group_type_id', $gt->id)
            ->where('dynamic_fields.status', 'active')
            ->select('dynamic_fields.id', 'dynamic_fields.label_name','dynamic_fields.dynamic_group_id')
            ->get();

        if(isset($dynamicFieldGroupLinkRefs) && !empty($dynamicFieldGroupLinkRefs))
        {
            $dynamicFieldGroupLinks = DynamicFieldGroupLink::join($dynamicFieldGroupLinkRefs['tableName'],$dynamicFieldGroupLinkRefs['tableName'].'.id','dynamic_field_group_links.linked_table_id')
                ->where([
                    'dynamic_field_group_links.linked_table_name' => $dynamicFieldGroupLinkRefs['tableName'],
                    'dynamic_field_group_links.linked_table_id' => $dynamicFieldGroupLinkRefs['rowId']
                ])
                ->select('dynamic_field_group_links.linked_table_id','dynamic_field_group_links.fk_dynamic_groups_id')
                ->get();
        }

//dd(print_r($df));
        try{
            foreach ($df as $singleFormData) {
                $validationRules = "";
                if (DynamicField::where('id', $singleFormData->id)->exists()) {
                    if($dynamicFieldGroupLinks->count() >  0){
                        foreach ($dynamicFieldGroupLinks as $dynamicFieldGroupLink)
                        {
                            if($singleFormData->dynamic_group_id === $dynamicFieldGroupLink->fk_dynamic_groups_id){
                                $validationResults = self::processDynamicFieldValidation($singleFormData,$requestValues);
                                $additionalRequest = $validationResults['additionalRequest'];
                                $keyValues = $validationResults['keyValues'];
                            }
                        }
                    }else{
                        $validationResults = self::processDynamicFieldValidation($singleFormData,$requestValues);
                        $additionalRequest = $validationResults['additionalRequest'];
                        $keyValues = $validationResults['keyValues'];
                    }
                }

//                dd($requestValues);
//                array_merge($requestValues,$additionalRequest);
                $requestValues->merge($additionalRequest);
            }
        }catch (\Exception $e){
            return Redirect::back()->with(['fail' => 'custom field validation error. #Contact Service Provider.']);

        }

        return $requestValues->validate($keyValues);
    }

    private static function processDynamicFieldValidation($singleFormData,Request $requestValues){
        $validationRules = "";
        //find All the field rules
        $fieldRules = DB::table('dynamic_fields')
            ->join('field_rules', 'dynamic_fields.field_rule_id', 'field_rules.id')
            ->where('dynamic_fields.id', $singleFormData->id)
            ->where('dynamic_fields.field_rule_id', '<>', NULL)
            ->first();
        if ($fieldRules) {
            $value = $fieldRules->rule_type;
            if ($value == "date") {
                $validationRules = 'date';
            } elseif ($value == "number") {
                $validationRules = 'numeric';
            } elseif ($value == "text") {
                $validationRules = 'alpha_num';
            } elseif ($value == "password") {
                $validationRules = 'alpha_num';
            } elseif ($value == "email") {
                $validationRules = 'email';
            }
        }
        //check for field validations
        $fieldValidations = DB::table('dynamic_fields')
            ->join('field_validations', 'dynamic_fields.field_validation_id', 'field_validations.id')
            ->where('dynamic_fields.id', $singleFormData->id)
            ->first();
        if ($fieldValidations) {
            if ($fieldValidations->validator_name == "required") {
                if ($validationRules == "") {
                    $validationRules = 'required';
                } else {
                    $validationRules .= '|required';
                }
            }elseif ($fieldValidations->validator_name == "optional"){
                $validationRules = '';
            }
        }elseif(file_exists($singleFormData)){
            if ($validationRules == "") {
                $validationRules = 'png,jpg,jpeg,doc,docx,pdf';
            } else {
                $validationRules .= '|png,jpg,jpeg,doc,docx,pdf';
            }
        }
        $mx = $singleFormData->id;
//                dd($singleFormData->label_name);
//                dd($requestValues);
        $additionalRequest[$singleFormData->label_name]= $requestValues[$mx];
        $keyValues[$singleFormData->label_name] = $validationRules;

        $data = [
            'additionalRequest' => $additionalRequest,
            'keyValues' => $keyValues
        ];

        return $data;
    }

    public static function insertDynamicFieldValues($dynamicFormData,$dynamicFieldTableLinkRefs,$dynamicFilePath = null){

        $dynamicFormDataToSave = [];
        $savedFilesKeysNNames = [];
        foreach ($dynamicFormData as $key => $value) {
            if(gettype($value) === 'array'){
                foreach ($value as $subValue){
                    $dynamicFormDataToSave[] = [
                        'reference_id' => $dynamicFieldTableLinkRefs['rowId'],
                        'reference_table' => $dynamicFieldTableLinkRefs['tableName'],
                        'dynamic_field_id' => $key,
                        'dynamic_field_value' => $subValue,
                        'created_at' => Carbon::now()
                    ];
                }
            }else{

                if(file_exists($dynamicFormData[$key])){
                    $dynamicFileName = uniqid().'.'.$dynamicFormData[$key]->getClientOriginalExtension();

                    if(Storage::putFileAs($dynamicFilePath, $dynamicFormData[$key],$dynamicFileName)){
                        $savedFilesKeysNNames[] = [
                            $key => $dynamicFileName
                        ];
                        $dynamicFormDataToSave[] = [
                            'reference_id' => $dynamicFieldTableLinkRefs['rowId'],
                            'reference_table' => $dynamicFieldTableLinkRefs['tableName'],
                            'dynamic_field_id' => $key,
                            'dynamic_field_value' => $dynamicFileName,
                            'created_at' => Carbon::now()
                        ];
                    }else{
                        return Redirect::back()->with(['fail' => 'Failed to upload custom field file!!! Please try again.']);
                    }
                }else{

                    $dynamicFormDataToSave[] = [
                        'reference_id' => $dynamicFieldTableLinkRefs['rowId'],
                        'reference_table' => $dynamicFieldTableLinkRefs['tableName'],
                        'dynamic_field_id' => $key,
                        'dynamic_field_value' => $value,
                        'created_at' => Carbon::now()
                    ];
                }
            }
        }

        return [
            'dFInsert' => DynamicFieldValues::insert($dynamicFormDataToSave),
            'savedFilesKeysNNames' => $savedFilesKeysNNames
        ];
    }

    public static function findDuplicateArray($raw_array) {
        $dupes = array();
        natcasesort($raw_array);
        reset($raw_array);

        $old_key   = NULL;
        $old_value = NULL;
        foreach ($raw_array as $key => $value) {
            if ($value === NULL) { continue; }
            if (strcasecmp($old_value, $value) === 0) {
                $dupes[$old_key] = $old_value;
                $dupes[$key]     = $value;
            }
            $old_value = $value;
            $old_key   = $key;
        }
//        return $dupes;// All duplicates with array index
        return array_unique($dupes); // one of each duplicate
    }

    public static function compressSentence($sentence){
        $op = '';
        $wordArray = explode(' ',$sentence);

        foreach($wordArray as $word){
            $op .= strtoupper(substr($word,0,1));
        }
        return $op;
    }

    public static function generateUniqueBookRefId($bookCode,$vendorCode,$slNo){
        $slNo = sprintf("%05d", $slNo);
        return "$bookCode/$vendorCode/$slNo/".Carbon::now()->format('d/m/Y');
    }

    public static function attachStudentInfoToCollection($studentIdColumnName,$studentIdObject, $inputCollection){
        /*$extractStudentNameFromDF = DynamicField::join('student_inserts as si','si.dynamic_field_id','dynamic_fields.id')
//            ->whereIn('dynamic_fields.field_id',['student_first_name','student_last_name'])
            ->whereIn('si.student_id',$studentIdObject)
            ->select('si.student_id','dynamic_fields.field_id as field_name','si.value')
            ->get();*/

        $studentGroupTypeID   =   GroupType::where('group_type', 'student')->first();
        $studentFirstNameDFid =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_first_name')
            ->select('df.id')
            ->first();
        $studentLastNameDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_last_name')
            ->select('df.id')
            ->first();
        $studentPhoneNoDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_phone')
            ->select('df.id')
            ->first();
        $studentEmailDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_email')
            ->select('df.id')
            ->first();
        $studentPhotoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_photo')
            ->select('df.id')
            ->first();
        /*$studentDobId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_dob')
            ->select('df.id')
            ->first();*/
        //dd($inputCollection);
        foreach ($inputCollection as $key => $student){
//            dd($inputCollection[$key]->student_first_name);
            /* foreach ($extractStudentNameFromDF as $studentName){
                 if($student->lm_ref_id == $studentName->student_id){*/
            $inputCollection[$key]->student_first_name = self::getUserDyFdValue('student',$student->lm_ref_id,$studentFirstNameDFid->id);
            $inputCollection[$key]->student_last_name  = self::getUserDyFdValue('student',$student->lm_ref_id,$studentLastNameDFid->id);
            $inputCollection[$key]->student_email      = self::getUserDyFdValue('student',$student->lm_ref_id,$studentEmailDFid->id);
            $inputCollection[$key]->student_phone      = self::getUserDyFdValue('student',$student->lm_ref_id,$studentPhoneNoDFid->id);
            $inputCollection[$key]->student_photo      = asset('/storage/male.jpg');;
            $inputCollection[$key]->unique_id          = self::retrieveUniqueId("student",$student->lm_ref_id);
            $image_value    =   self::getUserDyFdValue('student',$student->lm_ref_id,$studentPhotoDFid->id);
            if ($image_value<>null) {
                $inputCollection[$key]->student_photo =  asset('/storage/pre-admission/photos/' . $image_value);
            }
            $single_user['parents']     =  null;
            $std_detail =   AdmittedStudent::findOrFail($student->lm_ref_id,['parent_id']);
            if ($std_detail->parent_id<>null){
                $inputCollection[$key]->parents  =  ParentGuardian::findOrFail($std_detail->parent_id,['id','user_id','father_name','mother_name','mobile','email'])->toArray();
            }
            /*}
        }*/
            /*$single_user['parents']     =  null;
            if ($single->parent_id<>null){
                $single_user['parents']  =  ParentGuardian::findOrFail($single->parent_id,['id','user_id','father_name','mother_name','mobile','email'])->toArray();
            }*/
            /*foreach ($extractStudentNameFromDF as $studentName){
                if($student[$studentIdColumnName] == $studentName->student_id){
                    if($studentName->field_name == 'student_first_name'){

                        $inputCollection[$key]['student_first_name'] = $studentName->value;
                    }
                    if($studentName->field_name == 'student_last_name'){
                        $inputCollection[$key]['student_last_name'] = $studentName->value;
                    }
                    if($studentName->field_name == 'student_email'){
                        $inputCollection[$key]['student_email'] = $studentName->value;
                    }
                    if($studentName->field_name == 'student_phone'){
                        $inputCollection[$key]['student_phone'] = $studentName->value;
                    }
                    if($studentName->field_name == 'student_photo'){
                        $inputCollection[$key]['student_photo'] = $studentName->value;
                    }
                }
            }*/
        }
        return $inputCollection;
    }

    public static function attachTeacherInfoToCollection($teacherIdColumnName,$teacherIdObject, $inputCollection){
        $extractTeacherNameFromDF = DynamicField::join('teacher_inserts as ti','ti.dynamic_field_id','dynamic_fields.id')
//            ->whereIn('dynamic_fields.field_id',['teacher_first_name','teacher_last_name'])
            ->whereIn('ti.teacher_id',$teacherIdObject)
            ->select('ti.teacher_id','dynamic_fields.field_id as field_name','ti.value')
            ->get();
   //     dd($extractTeacherNameFromDF);
        foreach ($inputCollection as $key => $teacher){
            //dd($teacher);
            foreach ($extractTeacherNameFromDF as $teacherName){
                $inputCollection[$key]['unique_id'] = self::retrieveUniqueId("teacher",$teacher->id);
                if($teacher[$teacherIdColumnName] == $teacherName->teacher_id){
                    if($teacherName->field_name == 'teacher_first_name'){
                        $inputCollection[$key]['teacher_first_name'] = $teacherName->value;
                    }
                    if($teacherName->field_name == 'teacher_last_name'){
                        $inputCollection[$key]['teacher_last_name'] = $teacherName->value;
                    }
                    if($teacherName->field_name == 'teacher_email'){
                        $inputCollection[$key]['teacher_email'] = $teacherName->value;
                    }
                    if($teacherName->field_name == 'teacher_phone'){
                        $inputCollection[$key]['teacher_phone'] = $teacherName->value;
                    }
                    if($teacherName->field_name == 'teacher_photo'){
                        $inputCollection[$key]['teacher_photo'] = $teacherName->value;
                    }
                }
            }
        }
        return $inputCollection;
    }


    public static function decodeHashIdsArray(array $hashIdsArray){
        $decodedArray = [];
        if(!empty($hashIdsArray)){
            foreach ($hashIdsArray as $hashedId) {
                $decodedArray[] = Hashids::decode($hashedId)[0];
            }
        }
        return $decodedArray;
    }

    public static function decodePrefixedHashIdsArray(array $prefixedHashIdsArray = NULL){
        $decodedArray = [];
        if(!empty($prefixedHashIdsArray)){
            foreach ($prefixedHashIdsArray as $prefixedHashedId) {
                $prefix = explode('_',$prefixedHashedId)[0];
                $hashedId = explode('_',$prefixedHashedId)[1];
                $decodedArray[] = $prefix.'_'.Hashids::decode($hashedId)[0];
            }
        }else{
            return false;
        }
        return $decodedArray;
    }

    public static function searchDynamicFieldContent($tableToJoin,$joinKey,$fieldsToSearch,$inputSearchTerm,$fieldToReturn){

        $searchTermArray = explode(' ',$inputSearchTerm);

        $result = DynamicField::join($tableToJoin,"$tableToJoin.$joinKey",'dynamic_fields.id');
//dd($fieldsToSearch);

        $loopCount = 0;
        foreach ($fieldsToSearch as $fieldName){
            if(++$loopCount == 1){
                $result = $result->where('dynamic_fields.field_id','=',$fieldName);
            }else{
                $result = $result->orWhere('dynamic_fields.field_id','=',$fieldName);
            }

        }

        $loopCount = 0;
        foreach ($searchTermArray as $searchTerm){
            if(++$loopCount == 1){
                $result = $result->where($tableToJoin.'.value','LIKE',"%$searchTerm%");
            }else{
                $result = $result->orWhere($tableToJoin.'.value','LIKE',"%$searchTerm%");
            }

        }

        foreach ($fieldToReturn as $returnField){
            echo $returnField;
            $result = $result->select($returnField);
        }

        return $result->get();
    }

    public static function getAlreadyIssuedBookByMemberId($memberId)
    {
        return BookIssueMaster::from('book_issue_masters as bim')
            ->join('book_issues as bi','bi.bim_id','bim.bim_id')
            ->join('library_members as lm','lm.lm_id','bim.lm_id')
            ->join('book_copies as bc','bc.book_copy_id','bi.book_copies_id')
            ->select('bi.book_issued_from as issued_on')
            ->where([
                'bim.lm_id' => $memberId,
                'bi.bi_status' => 'issued',
            ])
            ->groupBy('bi.bi_id')
            ->get();
    }

    public static function checkBookCopyConditionByBookCopyId($bookCopyIdArray)
    {
        $bookCopyUniqueIdWithConditions = [];
        $bookCopyConditions = BookCopyCondition::from('book_copy_conditions as bcc')
            ->join('book_copies as bc','bc.book_copy_id','bcc.book_copy_id')
            ->whereIn('bcc.book_copy_id',$bookCopyIdArray)
            /*->whereNotIn('book_copy_condition',['repairing','lost','stolen'])*/
            ->where(['book_copy_condition' => 'damaged'])
            ->select('bc.book_copy_unique_id','bcc.*')
            ->groupBy('book_copy_id')
            ->latest('created_at')
            ->get();

        if($bookCopyConditions->count()){
            foreach ($bookCopyConditions as $bookCopyCondition){
                $bookCopyUniqueIdWithConditions[] = $bookCopyCondition->book_copy_unique_id.' is '.$bookCopyCondition->book_copy_condition;
            }
            return [
                'hasProblem' => true,
                'message' => 'Book with book ID '.implode(', ',$bookCopyUniqueIdWithConditions).'.'
            ];
        }

        return false;
    }

    public static function getLibraryMemberDetailsById($memberId,$refType = 'member_id')
    {
        if($refType == 'unique_id'){
            $libraryMember = LibraryMember::where('lm_unique_id',$memberId)->first();
        }else{
            $libraryMember = LibraryMember::findOrFail($memberId);
        }

        if(!isset($libraryMember)){
            return false;
        }

        $memberName = '';
        $memberContactNumber = '';
        $memberEmail = '';
        $memberPhotoLink = asset('storage/dummy/dummy_user.png');

        switch ($libraryMember->lm_type){
            case 'student':
                $memberName = self::getUserDetail($libraryMember->lm_type,$libraryMember->lm_ref_id);
                $studentInfo = DynamicField::join('student_inserts as si','si.dynamic_field_id','dynamic_fields.id')
//            ->whereIn('dynamic_fields.field_id',['student_first_name','student_last_name'])
                    ->where('si.student_id',$libraryMember->lm_ref_id)
                    ->select('si.student_id','dynamic_fields.field_id as field_name','si.value')
                    ->get();

                $memberType = 'Student';
                foreach ($studentInfo as $student){
                    /*if($student->field_name == 'student_first_name'){
                        $memberName = $student->value;
                    }
                    if($student->field_name == 'student_last_name'){
                        $memberName = $student->value;
                    }*/
                    if($student->field_name == 'student_email'){
                        $memberContactNumber = $student->value;
                    }
                    if($student->field_name == 'student_phone'){
                        $memberEmail = $student->value;
                    }
                    if($student->field_name == 'student_photo'){
                        $memberPhotoLink = !in_array($student->value,['dummy_user.png','',null]) ? asset('storage/pre-admission/photos/'.$student->value) : asset('storage/dummy/dummy_user.png');
                    }
                }
                break;
            case 'teacher':
                $memberName = self::getUserDetail($libraryMember->lm_type,$libraryMember->lm_ref_id);
                $teacherInfo = DynamicField::join('teacher_inserts as ti','ti.dynamic_field_id','dynamic_fields.id')
//            ->whereIn('dynamic_fields.field_id',['teacher_first_name','teacher_last_name'])
                    ->where('ti.teacher_id',$libraryMember->lm_ref_id)
                    ->select('ti.teacher_id','dynamic_fields.field_id as field_name','ti.value')
                    ->get();

                $memberType = 'Teacher';
                foreach ($teacherInfo as $teacher){
                    /*if($teacher->field_name == 'teacher_first_name'){
                        $memberName = $teacher->value;
                    }
                    if($teacher->field_name == 'teacher_last_name'){
                        $memberName = $teacher->value;
                    }*/
                    if($teacher->field_name == 'teacher_email'){
                        $memberContactNumber = $teacher->value;
                    }
                    if($teacher->field_name == 'teacher_phone'){
                        $memberEmail = $teacher->value;
                    }
                    if($teacher->field_name == 'teacher_photo'){
                        $memberPhotoLink = !in_array($teacher->value,['dummy_user.png','',null]) ? asset('storage/teachers/photos/'.$teacher->value) : asset('storage/dummy/dummy_user.png');
                    }
                }
                break;
            default:
                $lmOutsider = LibraryMemberOutsider::where('lmo_id',$libraryMember->lm_ref_id)->first();

                $memberType = 'Outsider';
                $memberName = $lmOutsider->lmo_full_name;
                $memberContactNumber = $lmOutsider->lmo_contact_number;
                $memberEmail = $lmOutsider->lmo_email;
                $memberPhotoLink = !in_array($lmOutsider->lmo_photo,['dummy_user.png','',null]) ? asset('storage/library/member/outsider/'.$lmOutsider->lmo_photo) : asset('storage/dummy/dummy_user.png');
                break;
        }

        return $data = [
            'memberName' => $memberName,
            'memberId' => $libraryMember->lm_id,
            'memberUniqueId' => $libraryMember->lm_unique_id,
            'memberIdHashed' => Hashids::encode($libraryMember->lm_id),
            'memberType' => $memberType,
            'memberContactNumber' => $memberContactNumber,
            'memberEmail' => $memberEmail,
            'memberPhotoLink' => $memberPhotoLink,
            'memberDummyPhotoLink' => asset('storage/dummy/dummy_user.png')
        ];
    }

    public static function getLibraryMemberByRefIdAndType(string $authUserType, int $authUserId)
    {
        switch ($authUserType){
            case 'student':
                $lmType = 'students';
                break;
            case 'teacher':
                $lmType = 'teachers';
                break;
            default:
                $lmType = 'library_member_outsiders';
                break;
        }
        return LibraryMember::where([
            'lm_type'   => $lmType,
            'lm_ref_id' => $authUserId
        ])->first();
    }

    public static function bookIdWiseAuthorsCSV(array $bookIdArray)
    {
        $bookWiseAuthors = BookAuthor::from('book_authors as ba')
            ->join('authors as a','a.id','ba.author_id')
            ->whereIn('book_id',$bookIdArray)
            ->select('ba.book_id','a.a_name')
            ->get();

        $return[] = [];
        $alreadyParseIdArray = [];

        foreach ($bookWiseAuthors as $bookWiseAuthor){
            $relatedAuthorsArray = [];
            if(!in_array($bookWiseAuthor->book_id,$alreadyParseIdArray)){
                $alreadyParseIdArray[] = $bookWiseAuthor->book_id;
                foreach ($bookWiseAuthors as $bookWiseAuthorAgain){
                    if($bookWiseAuthor->book_id === $bookWiseAuthorAgain->book_id){
                        $relatedAuthorsArray[] = $bookWiseAuthorAgain->a_name;
                    }
                }
                $return[$bookWiseAuthor->book_id] = $relatedAuthorsArray;
            }
        }

        $moddedReturn = [];
        foreach (array_filter($return) as $key => $a){
            $moddedReturn[] = [
                'bookIdHashed' => Hashids::encode($key),
                'authors'      => implode(', ',$a)
            ];
        }

        return $moddedReturn;
    }

    //single user detail
    public static function singleUserDetail($typeId,$type,$sessId=null)
    {
//        dd($typeId,$type,$sessId);
        if ($sessId==null){
//            dd(self::currentAcademicSessionId());
            $sessId =   self::currentAcademicSessionId();
//            $sessId =   12;
        }
//        dd($typeId,$type);
        if ($type=='student'){
//            dd($typeId,$type,$sessId);
//            dd($sessId);
            $student    =   DB::table('admitted_students as as')
                ->join('academic_student_sessions as stdSec', 'as.id', 'stdSec.student_id')
                ->join('sections', 'sections.id', 'stdSec.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->where([
                    ['as.status', '=', 'active'],
                    ['as.deleted_at', '=', null],
                    ['stdSec.session_id', '=', $sessId],
                    ['as.id','=',$typeId],
                    ['as.deleted_at', '=', null],
                    ['stdSec.deleted_at', '=', null],
                ])
                ->select('as.*','stdSec.*', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName','classes.code as cls_code','sections.code as sec_code','as.stoppage_id','classes.id as clsId','sections.id as secId','as.id as stdId')
                ->first();
//            dd($student);
            /*$student    =   DB::table('admitted_students as as')
                ->join('academic_student_sessions as stdSec', 'as.id', 'stdSec.student_id')
                ->where([
                    ['as.status', '=', 'active'],
                    ['as.deleted_at', '=', null],
                    ['stdSec.session_id', '=', $sessId],
                    ['stdSec.deleted_at', '=', null],
                    ['as.id','=',$typeId]
                ])
                ->select('as.*','stdSec.*')
                ->first();*/
//            return redirect()->route('dashboard')->with('error',"Student dont belong to this session");
//            dd($student);
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName       =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id' =>   $studentFirstNameDFid->id,
                    'si.student_id'       =>   $typeId,
                    'si.deleted_at'        => null,
                ])
                ->select('si.student_id','si.value')
                ->first();
            $studentMiddleNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_middle_name')
                ->select('df.id')
                ->first();
            $studentMiddleName  =   "";
            if($studentMiddleNameDFid) {
                $studentMiddleName = DB::table('admitted_students as ads')
                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                    ->where([
                        'si.dynamic_field_id' => $studentMiddleNameDFid->id,
                        'si.student_id' => $typeId,
                        'si.deleted_at' => null,
                    ])
                    ->select('si.student_id', 'si.value')
                    ->first();
            }

            $studentLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_last_name')
                ->select('df.id')
                ->first();

            $studentLastName        =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id'  =>   $studentLastNameDFid->id,
                    'si.student_id'        =>   $typeId,
                    'si.deleted_at'        => null,
                ])
                ->select('si.value')
                ->first();

            $studentPhoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_phone')
                ->select('df.id')
                ->first();

            $studentPhoneNumbers = DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id'  => $studentPhoneNoDFid->id,
                    'si.student_id'        => $typeId,
                    'si.deleted_at'        => null,
                ])
                ->pluck('si.value')
                ->first();

            $studentEmailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_email')
                ->select('df.id')
                ->first();

            $studentEmails = DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id'  => $studentEmailDFid->id,
                    'si.student_id'        => $typeId,
                    'si.deleted_at'        => null,
                ])
                ->pluck('si.value')
                ->first();

            $studentPhotoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_photo')
                ->select('df.id')
                ->first();

            $studentPhotos = DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'si.dynamic_field_id'  => $studentPhotoDFid->id,
                    'si.student_id'        => $typeId,
                    'si.deleted_at'        => null,
                ])
                ->pluck('si.value')
                ->first();

            $studentSectionId = DB::table('admitted_students as as')
                ->join('academic_student_sessions as stdSec', 'as.id', 'stdSec.student_id')
                ->join('sections', 'sections.id', 'stdSec.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->where([
                    ['as.status','=','active'],
                    ['as.deleted_at','=',null],
                    ['stdSec.deleted_at','=',null],
                    ['as.id', $typeId],
                    ['stdSec.session_id', '=', $sessId]
                ])
                ->select(
                    'as.source',
                    'as.id',
                    'as.created_at',
                    'sections.name',
                    'sections.code as sCode',
                    'as.roll_no',
                    'classes.name as cName',
                    'classes.code as cCode',
                    'as.section_id',
                    'as.parent_id',
                    'as.roll_no',
                    'as.stoppage_id'
                )
                ->first();

            $studentDobId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_dob')
                ->select('df.id')
                ->first();

            $studentBloodGroupId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_bloodgroup')
                ->select('df.id')
                ->first();

            $studentAdmissionNoId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.label_name','Admission No')
                ->orWhere('df.label_name','Admission No/ ID No')
                ->select('df.id')
                ->first();

            $studentVillId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $studentGroupTypeID->id,
                    'df.field_id'       =>  'student_vill',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $studentPOId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $studentGroupTypeID->id,
                    'df.field_id'       =>  'student_po',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $studentPSId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $studentGroupTypeID->id,
                    'df.field_id'       =>  'student_ps',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $studentDistrictId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $studentGroupTypeID->id,
                    'df.field_id'       =>  'student_district',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $studentStateId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $studentGroupTypeID->id,
                    'df.field_id'       =>  'student_state',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $studentPInId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $studentGroupTypeID->id,
                    'df.field_id'       =>  'student_pin',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $studentRollId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.label_name','Roll No')
                ->select('df.id')
                ->first();

            $std_details = DB::table('admitted_students as as')
                ->join('academic_student_sessions as stdSec', 'as.id', 'stdSec.student_id')
                ->join('sections', 'sections.id', 'stdSec.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->where([
                    ['as.status', '=', 'active'],
                    ['as.deleted_at', '=', null],
                    ['as.id', '=', $typeId],
                    ['stdSec.session_id', '=', $sessId],
                    ['stdSec.deleted_at', '=', null],
                ])
                ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code','as.stoppage_id')
                ->first();
//            dd($std_details);
            $coreSubjects   =   [];
            $electiveSubjects   =   [];
            $milSubjects   =   [];
//            dd($student);
            if ($student) {
                //core subjects
                $coreSubjects = DB::table('subjects as sub')
                    ->join('academic_link_subject_classes as alsc', 'sub.id', '=', 'alsc.subject_id')
                    ->where([
                        'alsc.acc_session_id' => self::currentSessionId(),
                        'sub.subject_type' => "Core",
                        'alsc.class_id' => $student->clsId,
                        'sub.deleted_at' => null,
                        'alsc.deleted_at' => null,
                    ])
                    ->where('alsc.position', "<>", 0)
                    ->orderBy('alsc.position', "ASC")
                    ->get(['alsc.id', 'sub.id', 'sub.name', 'sub.code']);


                $electiveSubjects = DB::table('subjects as sub')
                    ->join('elective_subjects_allocations as esa', 'sub.id', '=', 'esa.subject_id')
                    ->join('academic_link_subject_classes as alsc', 'sub.id', '=', 'alsc.subject_id')
                    ->where([
                        'esa.acc_session_id' => self::currentSessionId(),
                        'sub.subject_type' => "Elective",
                        'esa.section_id' => $student->secId,
                        'esa.student_id' => $student->stdId,
                        'sub.deleted_at' => null,
                        'esa.deleted_at' => null,
                    ])
                    ->where('alsc.position', "<>", 0)
                    ->orderBy('alsc.position', "ASC")
                    ->distinct("sub.id")
                    ->get(['esa.id', 'sub.id', 'sub.name', 'sub.code']);
//                        dd($electiveSubjects);
                $milSubjects = DB::table('subjects as sub')
                    ->join('elective_subjects_allocations as esa', 'sub.id', '=', 'esa.subject_id')
                    ->join('academic_link_subject_classes as alsc', 'sub.id', '=', 'alsc.subject_id')
                    ->where([
                        'esa.acc_session_id' => self::currentSessionId(),
                        'sub.subject_type' => "MIL",
                        'esa.section_id' => $student->secId,
                        'esa.student_id' => $student->stdId,
                        'sub.deleted_at' => null,
                        'esa.deleted_at' => null,
                    ])
                    ->where('alsc.position', "<>", 0)
                    ->orderBy('alsc.position', "ASC")
                    ->distinct("sub.id")
                    ->get(['esa.id', 'sub.id', 'sub.name', 'sub.code']);
            }
//            dd($electiveSubjects,$milSubjects);
//            dd($coreSubjects,$student->clsId);
            //elective subjects
            //mil subjects

            $single_user = [];
            $single_user['first_name']    =  null;
            $single_user['middle_name']   =  "";
            $single_user['last_name']     =  null;
            $single_user['phone']         =  null;
            $single_user['email']         =  null;
            $single_user['rfid']          =  null;
            $single_user['rfid_2']          =  null;
            $single_user['rfid_1_status']          =  null;
            $single_user['rfid_2_status']          =  null;
            $single_user['roll_number']   = null;
            $single_user['section_name'] = "";
            $single_user['section_code'] = "";
            $single_user['class_name'] = "";
            $single_user['class_code'] = "";
            $single_user['class_section'] = "";
            $single_user['stoppage_id'] = "";
            $single_user['class_teacher_name'] = "";
            $single_user['class_teacher_mobile'] = "";
            $single_user['alt_teacher_name'] = "";
            $single_user['alt_teacher_mobile'] = "";

            $cSub   =   "";
            $cSubCode   =   "";
            foreach ($coreSubjects as $key=>$sub){
                if (count($coreSubjects)<>$key+1) {
                    $cSub = $cSub . $sub->name . ", ";
                    $cSubCode = $cSubCode . $sub->code . ", ";
                }
                else{
                    $cSub = $cSub . $sub->name;
                    $cSubCode = $cSubCode . $sub->code;
                }
                $sl    =    ++$key;
                $single_user['core'.$sl]   =  $sub->name;
                $single_user['core_code'.$sl]   =  $sub->code;
            }
            $eSub   =   "";
            $eSubCode   =   "";
            foreach ($electiveSubjects as $key=>$sub){
                if (count($electiveSubjects)<>$key+1) {
                    $eSub = $eSub . $sub->name . ", ";
                    $eSubCode = $eSubCode . $sub->code . ", ";
                }
                else{
                    $eSub = $eSub . $sub->name;
                    $eSubCode = $eSubCode . $sub->code;
                }
                $sl    =    ++$key;
                $single_user['elective'.$sl]   =  $sub->name;
                $single_user['elective_code'.$sl]   =  $sub->code;
            }
            $mSub   =   "";
            $mSubCode   =   "";
            foreach ($milSubjects as $key=>$sub){
                if (count($milSubjects)<>$key+1) {
                    $mSub = $mSub . $sub->name . ", ";
                    $mSubCode = $mSubCode . $sub->code . ", ";
                }
                else{
                    $mSub = $mSub . $sub->name;
                    $mSubCode = $mSubCode . $sub->code;
                }
                $sl    =    ++$key;
                $single_user['mil'.$sl]   =  $sub->name;
                $single_user['mil_code'.$sl]   =  $sub->code;
            }
//            dd($cSub,$eSub,$mSub);
            $single_user['core_subjects']           =  $cSub;
            $single_user['core_subjects_code']      =  $cSubCode;
            $single_user['elective_subjects']       =  $eSub;
            $single_user['elective_subjects_code']  =  $eSubCode;
            $single_user['mil_subjects']            =  $mSub;
            $single_user['mil_subjects_code']       =  $mSubCode;
            $single_user['id']            =  $typeId;
            $single_user['id']            =  $typeId;
            $single_user['id_no']         =  self::retrieveUniqueId($type,$typeId);
            $check  =   Login::where('unique_id',$single_user['id_no'])->first();
            $single_user['value']   =   "";
            if ($check) {
                $single_user['status'] = $check->status;
            }
            else{
                $single_user['status'] = "N/A";
            }
            //$single_user['id_no']         =  $studentSectionId->roll_no;
            if ($studentFirstName) {
                $single_user['first_name'] = $studentFirstName->value;
                $single_user['value']=  $studentFirstName->value;
            }
            if ($studentMiddleName<>"") {
                $single_user['middle_name'] = $studentMiddleName->value;
            }
            if ($studentLastName) {
                $single_user['last_name'] = $studentLastName->value;
                $single_user['value']   =   $single_user['value']." ".$single_user['middle_name']." ".$studentLastName->value." ".$single_user['id_no'];
            }
            $single_user['std_full_name']   =  self::getUserDyFdValue('student',$typeId,$studentFirstNameDFid->id)." ". $single_user['middle_name'] ." ".self::getUserDyFdValue('student',$typeId,$studentLastNameDFid->id);
            if ($studentPhoneNumbers) {
                $single_user['phone'] = $studentPhoneNumbers;
            }
            if ($studentEmails) {
                $single_user['email'] = $studentEmails;
            }
            if ($studentSectionId) {
                $single_user['section_name'] = $studentSectionId->name;
                $single_user['section_code'] = $studentSectionId->sCode;
                $single_user['class_name'] = $studentSectionId->cName;
                $single_user['class_code'] = $studentSectionId->cCode;
                $single_user['stoppage_id'] = $studentSectionId->stoppage_id;
            }
            $retrieverfid   =   MapRFIDUser::where([
                'user_type'     =>  $type,
                'user_type_id'  =>  $typeId,
                'acc_sess_id'    =>  self::currentAcademicSessionId()
            ])->first();
            if ($retrieverfid){
                $single_user['rfid']          =  $retrieverfid->RFID;
                $single_user['rfid_2']          =  $retrieverfid->RFID_2;
                $single_user['rfid_1_status']          =  $retrieverfid->RFID_status;
                $single_user['rfid_2_status']          =  $retrieverfid->RFID_2_status;
            }
            $single_user['photo_name']  =  "sample.jpg";
            if($studentPhotos) {
                $image   =  asset('storage/pre-admission/photos/' . $studentPhotos);
                $single_user['photo_name']  =  $studentPhotos;
                if(Storage::disk('public')->exists('pre-admission/photos_thumbnails/'.$studentPhotos)) {
                    $image_thumbnail      = asset('/storage/pre-admission/photos_thumbnails/' . $studentPhotos);
                }
                else{
                    $image_thumbnail      = asset('/storage/pre-admission/photos/' . $studentPhotos);
                }
            }
            else{
                $image  =  asset('storage/male.jpg');
                $image_thumbnail  =  asset('storage/male.jpg');
            }
            $single_user['photo']      = $image;
            $single_user['photo_thumbnail']      = $image_thumbnail;

            try {
                $single_user['dob'] = self::getUserDyFdValue('student', $typeId, $studentDobId->id);
                $single_user['dob_formated'] = Carbon::parse(self::getUserDyFdValue('student', $typeId, $studentDobId->id))->format('d-M-Y');
            }
            catch (\Exception $e){
                $single_user['dob'] = "";
                $single_user['dob_formated'] = "";
            }
//            dd(self::getUserDyFdValue('student',$typeId,$studentDobId->id));
            if ($std_details) {
                $single_user['class_section'] = $std_details->sec_code;
            }
            else{
                $single_user['class_section'] = "N/A";
            }
            $single_user['blood_group']       = "";
            if ($studentBloodGroupId){
                $myValue = DB::table('admitted_students as ads')
                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                    ->join('field_options as fo', 'si.value', 'fo.id')
                    ->where([
                        'si.dynamic_field_id'  =>  $studentBloodGroupId->id,
                        'si.student_id'        =>  $typeId,
                        'ads.status'           =>  "active",
                        'si.deleted_at'        =>  null,
                        'ads.deleted_at'       =>  null,
                    ])
                    ->select('si.student_id', 'si.value','fo.option_name')
                    ->first();
                if ($myValue){
                    $single_user['blood_group']       = $myValue->option_name;
                }
            }

            $single_user['admission_no']       =  self::getUserDyFdValue('student',$typeId,$studentAdmissionNoId->id);
            $single_user['address'] =   "";
            if ($studentVillId) {
                $single_user['address'] = "Vill/WN: ".self::getUserDyFdValue('student', $typeId, $studentVillId->id);
            }
            if ($studentPOId){
                $single_user['address'] = $single_user['address']. "; P.O: " . self::getUserDyFdValue('student', $typeId, $studentPOId->id);
            }
            if ($studentPSId){
                $single_user['address'] = $single_user['address']. "; P.S:" . self::getUserDyFdValue('student', $typeId, $studentPSId->id);
            }
            if ($studentDistrictId){
                $single_user['address'] = $single_user['address']. "; Dist:" . self::getUserDyFdValue('student', $typeId, $studentDistrictId->id);
            }
            if ($studentStateId){
                $single_user['address'] = $single_user['address']. "; State:" . self::getUserDyFdValue('student', $typeId, $studentStateId->id);
            }
            if ($studentPInId){
                $single_user['address'] = $single_user['address']. "; PIN:" . self::getUserDyFdValue('student', $typeId, $studentPInId->id);
            }
            /*if ($studentVillId) {
                $single_user['address'] = self::getUserDyFdValue('student', $typeId, $studentVillId->id);
                //$single_user['address'] = self::getUserDyFdValue('student', $typeId, $studentVillId->id) . " " . self::getUserDyFdValue('student', $typeId, $studentPOId->id) . " " . self::getUserDyFdValue('student', $typeId, $studentPSId->id) . " " . self::getUserDyFdValue('student', $typeId, $studentDistrictId->id) . " " . self::getUserDyFdValue('student', $typeId, $studentStateId->id) . " " . self::getUserDyFdValue('student', $typeId, $studentPInId->id);
            }
            if ($studentPOId){
                $single_user['address'] = $single_user['address']. " " . self::getUserDyFdValue('student', $typeId, $studentPOId->id);
            }
            if ($studentPSId){
                $single_user['address'] = $single_user['address']. " " . self::getUserDyFdValue('student', $typeId, $studentPSId->id);
            }
            if ($studentDistrictId){
                $single_user['address'] = $single_user['address']. " " . self::getUserDyFdValue('student', $typeId, $studentDistrictId->id);
            }
            if ($studentStateId){
                $single_user['address'] = $single_user['address']. " " . self::getUserDyFdValue('student', $typeId, $studentStateId->id);
            }
            if ($studentPInId){
                $single_user['address'] = $single_user['address']. " " . self::getUserDyFdValue('student', $typeId, $studentPInId->id);
            }*/
            if ($studentRollId){
                $single_user['roll_number'] =  (int)self::getUserDyFdValue('student', $typeId, $studentRollId->id);
            }
//            dd(self::currentSessionId(), Session::get('acc_session'));



            /*$single_user['section']    = $studentSectionId->name;
            $single_user['class']      = $studentSectionId->cName;*/
            $single_user['parents']     =  null;
//            dd($student);
            if ($student) {
                $sessionSection =   SessionSection::where([
                    'acc_session_id'    =>  self::currentSessionId(),
                    'section_id'        =>  $student->secId,
                ])->first();
                if ($sessionSection){
                    if ($sessionSection->section_teacher<>null){
                        $login  =   Login::where('id',$sessionSection->section_teacher)->first();
                        if ($login){
                            $single_user['class_teacher_name'] =   MyHelper::loginDetails($sessionSection->section_teacher);
                            $single_user['class_teacher_mobile'] =   MyHelper::getUserContactDetail($login->user_type,$login->user_id,'phone');

                        }
                    }
                    if ($sessionSection->alt_tea_id<>null){
                        $login  =   Login::where('id',$sessionSection->alt_tea_id)->first();
                        if ($login){
                            $single_user['alt_teacher_name'] =   MyHelper::loginDetails($sessionSection->alt_tea_id);
                            $single_user['alt_teacher_mobile'] =   MyHelper::getUserContactDetail($login->user_type,$login->user_id,'phone');

                        }
                    }
                }


                if ($student->parent_id <> null) {
                    $single_user['parents'] = ParentGuardian::findOrFail($student->parent_id, ['id', 'user_id', 'father_name', 'mother_name', 'mobile', 'email'])->toArray();
                    $single_user['father_name'] = $single_user['parents']['father_name'];
                    $single_user['mother_name'] = $single_user['parents']['mother_name'];
                    $single_user['father_mobile'] = $single_user['parents']['mobile'];
                }
                $single_user['section_name'] = $student->secName;
                $single_user['section_code'] = $student->secName;
                $single_user['class_name'] = $student->clsName;
                $single_user['class_code'] = $student->clsName;
            }
            else{
                $single_user['parents'] = [];
                $single_user['father_name'] = "";
                $single_user['mother_name'] = "";
                $single_user['father_mobile'] = "";
            }
//            dd($single_user);
            return $single_user;
        }
        else if($type=="pre-admission"){
            $preGroupTypeID = GroupType::where('group_type', 'pre-admission')->first();
            $preFirstNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>   $preGroupTypeID->id,
                    'df.field_id'       =>   'pre_first_name',
                    'dg.deleted_at'     =>   null,
                    'df.deleted_at'     =>   null,
                    'dg.status'         =>   'active',
                    'df.status'         =>   'active'
                ])
                ->select('df.id')
                ->first();
            $preFirstName = DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where([
                    'dynamic_field_id'          => $preFirstNameDFid->id,
                    'data.pre_admission_id'     =>   $typeId,
                    'data.deleted_at'           =>  null,
                ])
                ->select('sub.id', 'data.value','sub.pre_admission_no','sub.points_secured','sub.status')
                ->get();
            $preLastNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>   $preGroupTypeID->id,
                    'df.field_id'       =>   'pre_last_name',
                    'dg.deleted_at'     =>   null,
                    'df.deleted_at'     =>   null,
                    'dg.status'         =>   'active',
                    'df.status'         =>   'active'
                ])
                ->select('df.id')
                ->first();
            $preLastName = DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where([
                    'dynamic_field_id'          => $preLastNameDFid->id,
                    'data.pre_admission_id'     =>   $typeId,
                    'data.deleted_at'           =>  null,
                ])
                ->select('sub.id', 'data.value')
                ->get();
            $prePhoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>   $preGroupTypeID->id,
                    'df.field_id'       =>   'pre_parent_phone',
                    'dg.deleted_at'     =>   null,
                    'df.deleted_at'     =>   null,
                    'dg.status'         =>   'active',
                    'df.status'         =>   'active'
                ])
                ->select('df.id')
                ->first();
            $prePhoneNumbers = DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where([
                    'dynamic_field_id'          =>  $prePhoneNoDFid->id,
                    'data.pre_admission_id'     =>   $typeId,
                    'data.deleted_at'           =>  null,
                ])
                ->select('sub.id', 'data.value')
                ->get();
            $preEmailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>   $preGroupTypeID->id,
                    'df.field_id'       =>   'pre_parent_email',
                    'dg.deleted_at'     =>   null,
                    'df.deleted_at'     =>   null,
                    'dg.status'         =>   'active',
                    'df.status'         =>   'active'
                ])
                ->select('df.id')
                ->first();
//            dd($preEmailDFid);
            if ($preEmailDFid) {
                $preEmails = DB::table('pre_admission_submissions as sub')
                    ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                    ->where([
                        'dynamic_field_id' => $preEmailDFid->id,
                        'data.pre_admission_id' => $typeId,
                        'data.deleted_at' => null,
                    ])
                    ->select('sub.id', 'data.value')
                    ->get();
            }
            else{
                $preEmails  =   [];
            }
            $prePhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>   $preGroupTypeID->id,
                    'df.field_id'       =>   'pre_photo',
                    'dg.deleted_at'     =>   null,
                    'df.deleted_at'     =>   null,
                    'dg.status'         =>   'active',
                    'df.status'         =>   'active'
                ])
                ->select('df.id')
                ->first();
            $prePhotos  =  DB::table('pre_admission_submissions as sub')
                ->join('pre_admission_value_datas as data', 'sub.id', 'data.pre_admission_id')
                ->where([
                    'dynamic_field_id'          =>  $prePhotoDFid->id,
                    'data.pre_admission_id'     =>   $typeId,
                    'data.deleted_at'           =>  null,
                ])
                ->select('sub.id', 'data.value')
                ->get();
            //$details  =  [];

            $single_user = [];
            $single_user['first_name']    =  null;
            $single_user['last_name']     =  null;
            $single_user['phone']         =  null;
            $single_user['email']         =  null;
            $single_user['rfid']          =  null;
            $single_user['id']               =  $typeId;
            $single_user['admission']        =  null;
            /*$single_user['id_no']            =  $preFirstName->pre_admission_no;*/
            $single_user['id_no']            =  self::retrieveUniqueId($type,$typeId);
//            dd($preFirstName);
            if (count($preFirstName)>0) {
                $single_user['status'] = $preFirstName[0]->status;
                $single_user['first_name'] = $preFirstName[0]->value;
                $single_user['points_secured'] = $preFirstName[0]->points_secured;

                if ($preLastName) {
                    $single_user['last_name'] = $preLastName[0]->value;
                }
                if ($prePhoneNumbers) {
                    $single_user['phone'] = $prePhoneNumbers;
                }
                if ($preEmails) {
                    $single_user['email'] = $preEmails;
                }
                $single_user['photo'] = asset('/storage/male.jpg');

                if ($prePhotos) {
                    $image = asset('storage/pre-admission/photos/' . $prePhotos);
//                $single_user['photo_thumbnail']      =  asset('storage/pre-admission/photos_thumbnail/' . $prePhotos);
                    if (Storage::disk('public')->exists('pre-admission/photos_thumbnails/' . $prePhotos)) {
                        $single_user['photo_thumbnail'] = asset('/storage/pre-admission/photos_thumbnails/' . $prePhotos);
                    } else {
                        $single_user['photo_thumbnail'] = asset('/storage/pre-admission/photos/' . $prePhotos);
                    }
                } else {
                    $image = asset('/storage/male.jpg');
                    $single_user['photo_thumbnail'] = asset('/storage/male.jpg');
                }
                $single_user['photo'] = $image;
            }
            else{
                $single_user['status'] = "Not Submitted";
                $single_user['points_secured'] = "";
                $single_user['photo_thumbnail'] = asset('/storage/male.jpg');
            }
            $myAdm  =   [];

            $admission  =   DB::table('pre_admission_form_applicables as applicable')
                ->join('pre_admission_form_applicable_applicants as applicant','applicable.id','applicant.p_a_f_app_id')
                ->where([
                    ['pre_adm_id',$typeId],
                ])
                ->select('applicable.type','applicable.type_id')
                ->get();
            foreach ($admission as $sinAdm){
                if ($sinAdm->type=="class"){
                    $single = Clas::findOrFail($sinAdm->type_id,['code']);
                }
                elseif ($sinAdm->type=="course"){
                    $single = AcademicCourse::findOrFail($sinAdm->type_id,['short_code as code']);
                }
                elseif ($sinAdm->type=="specialization"){
                    $single = AcademicSpecialization::findOrFail($sinAdm->type_id,['short_code as code']);
                }
                else{}
                $myAdm[]    =   $single->code;
            }
            $single_user['admission']   =   $myAdm;
            //dd($admission);
//            dd($single_user);
            return $single_user;

        }
        else if ($type=='teacher'){
//            dd('bb');
            $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();
            $teachersFirstName      =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'ti.dynamic_field_id'  =>  $teacherFirstNameDFid->id,
                    'ti.teacher_id'     =>   $typeId,
                    'ti.deleted_at'        => null,
                    't.deleted_at'         => null,
                ])
                ->select('ti.teacher_ID','ti.value','t.teacher_ID')
                ->first();

            $userMiddleNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.label_name','Middle Name')
                ->select('df.id')
                ->first();
//            dd($userMiddleNameDFid);
            $userMiddleName  =   "";
            if($userMiddleNameDFid) {
                $userMiddleName = DB::table('teachers as usr')
                    ->join('teacher_inserts as ui', 'usr.id', 'ui.teacher_id')
                    ->where([
                        'ui.dynamic_field_id' => $userMiddleNameDFid->id,
                        'ui.teacher_id' => $typeId,
                        'ui.deleted_at' => null,
                        'usr.deleted_at' => null,
                    ])
                    ->select('ui.teacher_id', 'ui.value')
                    ->first();
            }

            $userSignatureDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.label_name','Signature')
                ->select('df.id')
                ->first();
//            dd($userMiddleNameDFid);
            $userSignature  =   "";
            if($userSignatureDFid) {
                $userSignature = DB::table('teachers as usr')
                    ->join('teacher_inserts as ui', 'usr.id', 'ui.teacher_id')
                    ->where([
                        'ui.dynamic_field_id' => $userSignatureDFid->id,
                        'ui.teacher_id' => $typeId,
                        'ui.deleted_at' => null,
                        'usr.deleted_at' => null,
                    ])
                    ->select('ui.teacher_id', 'ui.value')
                    ->first();
            }

            $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();
            $teachersLastName       =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'ti.dynamic_field_id'  =>  $teacherLastNameDFid->id,
                    'ti.teacher_id'     =>   $typeId,
                    'ti.deleted_at'        => null,
                    't.deleted_at'         => null,
                ])
                ->select('ti.teacher_ID','ti.value')
                ->first();

            $teacherPhoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_phone')
                ->select('df.id')
                ->first();

            $teacherPhoneNumbers = DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'ti.dynamic_field_id'  => $teacherPhoneNoDFid->id,
                    'ti.teacher_id'        => $typeId,
                    'ti.deleted_at'        => null,
                    't.deleted_at'         => null,
                ])
                ->pluck('ti.value')
                ->first();

            $teacherEmailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_email')
                ->select('df.id')
                ->first();

            $teacherEmails = DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'ti.dynamic_field_id'  => $teacherEmailDFid->id,
                    'ti.teacher_id'        => $typeId,
                    'ti.deleted_at'        => null,
                    't.deleted_at'         => null,
                ])
                ->pluck('ti.value')
                ->first();

            $teacherPhotoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_photo')
                ->select('df.id')
                ->first();

            $teacherPhotos = DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'ti.dynamic_field_id'  => $teacherPhotoDFid->id,
                    'ti.teacher_id'        => $typeId,
                    'ti.deleted_at'        => null,
                    't.deleted_at'         => null,
                ])
                ->pluck('ti.value')
                ->first();
            $teacherDesignationDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.field_id', 'teacher_designation')
                ->select('df.id')
                ->first();
            $single_user = [];
            $single_user['designation'] =   null;
            $single_user['first_name']    =  null;
            $single_user['last_name']     =  null;
            $single_user['middle_name']   =   null;
            $single_user['signature']     =   null;
            $single_user['phone']         =  null;
            $single_user['tea_mobile']    =     null;
            $single_user['email']         =  null;
            $single_user['rfid']          =  null;
            $single_user['rfid_2']          =  null;
            $single_user['rfid_1_status']          =  null;
            $single_user['rfid_2_status']          =  null;
            $single_user['dob']          =  "";
            $single_user['id']            =  $typeId;
            /*$single_user['id_no']         =  $teachersFirstName->teacher_ID;*/
            $single_user['id_no']         =  self::retrieveUniqueId($type,$typeId);
            $single_user['value']   =   "";
            if (Login::where('unique_id',$single_user['id_no'])->first()) {
                $single_user['status'] = Login::where('unique_id', $single_user['id_no'])->first()->status;
            }
            else{
                $single_user['status'] = "Deleted";
            }
            if ($userMiddleName<>"") {
                $single_user['middle_name'] = $userMiddleName->value;
            }
            if ($userSignature<>"") {
                $single_user['signature'] = $userSignature->value;
            }
            $single_user['user_name']   =   Login::where('unique_id',$single_user['id_no'])->pluck('username')->first();
            if ($teachersFirstName){
                $single_user['first_name']    =  $teachersFirstName->value;
                $single_user['value']=  $teachersFirstName->value;
            }
            if ($teachersLastName) {
                $single_user['last_name'] = $teachersLastName->value;
                $single_user['value']   =   $single_user['value']." ".$single_user['middle_name']." ".$teachersLastName->value." ".$single_user['id_no'];
            }

            $single_user['tea_full_name']   =  self::getUserDyFdValue('teacher',$typeId,$teacherFirstNameDFid->id)." ".$single_user['middle_name'] ." ".self::getUserDyFdValue('teacher',$typeId,$teacherLastNameDFid->id);
            if ($teacherPhoneNumbers) {
                $single_user['phone'] = $teacherPhoneNumbers;
                $single_user['tea_mobile'] = $teacherPhoneNumbers;
            }
            if ($teacherEmails) {
                $single_user['email'] = $teacherEmails;
            }
            if ($teacherDesignationDFid){
                $single_user['designation'] =   self::getUserDyFdValue($type,$typeId,$teacherDesignationDFid->id);
            }
            $retrieverfid   =   MapRFIDUser::where([
                'user_type'     =>  $type,
                'user_type_id'  =>  $typeId,
                'acc_sess_id'    =>  self::currentAcademicSessionId()
            ])->first();
            if ($retrieverfid){
                $single_user['rfid']          =  $retrieverfid->RFID;
                $single_user['rfid_2']          =  $retrieverfid->RFID_2;
                $single_user['rfid_1_status']          =  $retrieverfid->RFID_status;
                $single_user['rfid_2_status']          =  $retrieverfid->RFID_2_status;
            }
            $single_user['photo_name']  =  "sample.jpeg";
            if($teacherPhotos) {
                $image   =  asset('storage/teachers/photos/' . $teacherPhotos);
                $single_user['photo_name']  = $teacherPhotos;
                //$single_user['photo_thumbnail']      =  asset('storage/teachers/photos_thumbnail/' . $teacherPhotos);
                if(Storage::disk('public')->exists('teachers/photos_thumbnails/'.$teacherPhotos)) {
                    $single_user['photo_thumbnail']     = asset('/storage/teachers/photos_thumbnails/' . $teacherPhotos);
                }
                else{
                    $single_user['photo_thumbnail']      = asset('/storage/teachers/photos/' . $teacherPhotos);
                }
            }
            else{
                $image  =  asset('/storage/male.jpg');
                $single_user['photo_thumbnail']  =  asset('/storage/male.jpg');
            }
            $single_user['photo']      = $image;

            //teacher father
            $teacherFatherDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $teacherGroupTypeID->id)
                ->where('df.label_name', 'Father Name')
                //->where('df.field_id', 'teacher_father_name')
                ->select('df.id')
                ->first();
            $single_user['father_name'] =   "";
            if ($teacherFatherDFid) {
                $single_user['father_name'] = self::getUserDyFdValue('teacher', $typeId, $teacherFatherDFid->id);
            }
            //

            $teacherDobId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.label_name','Date of Birth')
                //->where('df.field_id','teacher_dob')
                ->select('df.id')
                ->first();
            if ($teacherDobId) {
                $single_user['dob'] = self::getUserDyFdValue('teacher', $typeId, $teacherDobId->id);
                try {
                    $single_user['dob_formated'] = Carbon::parse(self::getUserDyFdValue('teacher', $typeId, $teacherDobId->id))->format('d-M-Y');
                }
                catch(\Exception $e){
                    $single_user['dob_formated'] = self::getUserDyFdValue('teacher', $typeId, $teacherDobId->id);
                }
            }

            $teacherBloodGroupId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.label_name','Blood Group')
//                ->where('df.field_id','teacher_bloodgroup')
                ->select('df.id')
                ->first();
            $single_user['blood_group']       = "";
            if ($teacherBloodGroupId){
                $myValue = DB::table('teachers as ads')
                    ->join('teacher_inserts as si', 'ads.id', 'si.teacher_id')
                    ->join('field_options as fo', 'si.value', 'fo.id')
                    ->where([
                        'si.dynamic_field_id'  =>  $teacherBloodGroupId->id,
                        'si.teacher_id'        =>  $typeId,
                        'ads.status'           =>  "active",
                        'si.deleted_at'        =>  null,
                        'ads.deleted_at'       =>  null,
                    ])
                    ->select('si.teacher_id', 'si.value','fo.option_name')
                    ->first();
                if ($myValue){
                    $single_user['blood_group']       = $myValue->option_name;
                }
            }


            $teacherVillId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
//                ->where('df.field_id','teacher_vill')
                ->where([
                    'dg.group_type_id'  =>  $teacherGroupTypeID->id,
                    'df.field_id'       =>  'teacher_vill',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $teacherPOId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
//                ->where('df.field_id','teacher_po')
                ->where([
                    'dg.group_type_id'  =>  $teacherGroupTypeID->id,
                    'df.field_id'       =>  'teacher_po',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $teacherPSId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $teacherGroupTypeID->id,
                    'df.field_id'       =>  'teacher_ps',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $teacherDistrictId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $teacherGroupTypeID->id,
                    'df.field_id'       =>  'teacher_district',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $teacherStateId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $teacherGroupTypeID->id,
                    'df.field_id'       =>  'teacher_state',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $teacherPInId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $teacherGroupTypeID->id,
                    'df.field_id'       =>  'teacher_pin',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $single_user['address']       = "";
            if ($teacherVillId) {
                $single_user['address'] = "Vill/WN: ".self::getUserDyFdValue('teacher', $typeId, $teacherVillId->id);
            }
            if ($teacherPOId){
                $single_user['address'] = $single_user['address']. "; P.O: " . self::getUserDyFdValue('teacher', $typeId, $teacherPOId->id);
            }
            if ($teacherPSId){
                $single_user['address'] = $single_user['address']. "; P.S:" . self::getUserDyFdValue('teacher', $typeId, $teacherPSId->id);
            }
            if ($teacherDistrictId){
                $single_user['address'] = $single_user['address']. "; Dist:" . self::getUserDyFdValue('teacher', $typeId, $teacherDistrictId->id);
            }
            if ($teacherStateId){
                $single_user['address'] = $single_user['address']. "; State:" . self::getUserDyFdValue('teacher', $typeId, $teacherStateId->id);
            }
            if ($teacherPInId){
                $single_user['address'] = $single_user['address']. "; PIN:" . self::getUserDyFdValue('teacher', $typeId, $teacherPInId->id);
            }
            /*if ($teacherVillId){
                $single_user['address']       =  self::getUserDyFdValue('teacher',$typeId,$teacherVillId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherPOId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherPSId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherDistrictId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherStateId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherPInId->id);
            }*/
            /*else{
                $single_user['address']       = "";
            }*/

            /*$teacherDobId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_dob')
                ->select('df.id')
                ->first();
            if ($teacherDobId) {
                $single_user['dob'] = self::getUserDyFdValue('teacher', $typeId, $teacherDobId->id);
            }*/



//            dd('zz');

            return $single_user;
            /*$fName  =   $teachersFirstName->value;
            $lName  =   $teachersLastName->value;

            return $fName." ".$lName;*/
        }
        else if ($type=='parent'){
            $retrieveParent =   ParentGuardian::findOrFail($typeId);
            $father =   $retrieveParent->father_name;
            $mother =   $retrieveParent->mother_name;
            return $retrieveParent;
            //return "Father: ".$father."\n Mother: ".$mother;
        }
        else if ($type=='staff')
        {
//            dd('aa');
            $groupTypeID =   GroupType::where('group_type','staff')->first();
            $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
            $staffFirstName      =   DB::table('dynamic_field_users as t')
                ->join('dynamic_field_user_datas as ti','t.id','ti.user_id')
                ->where([
                    'dynamic_field_id'  =>  $staffFirstNameDFid->id,
                    'ti.user_id'     =>   $typeId,
                ])
                ->select('ti.user_id','ti.value','t.user_identification_no as staff_id')
                ->first();
            $userMiddleNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.label_name','Middle Name')
                ->select('df.id')
                ->first();
//            dd($userMiddleNameDFid);
            $userMiddleName  =   "";
            if($userMiddleNameDFid) {
                $userMiddleName = DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui', 'usr.id', 'ui.user_id')
                    ->where([
                        'ui.dynamic_field_id' => $userMiddleNameDFid->id,
                        'ui.user_id' => $typeId,
                        'ui.deleted_at' => null,
                        'usr.deleted_at' => null,
                    ])
                    ->select('ui.user_id', 'ui.value')
                    ->first();
            }
            $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_last_name')
                ->select('df.id')
                ->first();
            $staffLastName       =   DB::table('dynamic_field_users as t')
                ->join('dynamic_field_user_datas as ti','t.id','ti.user_id')
                ->where([
                    'dynamic_field_id'  =>  $staffLastNameDFid->id,
                    'ti.user_id'     =>   $typeId,
                ])
                ->select('ti.user_id','ti.value')
                ->first();

            $phoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>   $groupTypeID->id,
                    'df.field_id'       =>   'staff_phone',
                    'dg.deleted_at'     =>   null,
                    'df.deleted_at'     =>   null,
                    'dg.status'         =>   'active',
                    'df.status'         =>   'active'
                ])
                ->select('df.id')
                ->first();

            $phoneNumber = DB::table('dynamic_field_users as usr')
                ->join('dynamic_field_user_datas as data','usr.id','data.user_id')
                ->where([
                    'data.dynamic_field_id'  => $phoneNoDFid->id,
                    'data.user_id'           => $typeId,
                    'data.deleted_at'        => null,
                    'usr.deleted_at'         => null,
                ])
                ->pluck('data.value')
                ->first();

            $emailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>   $groupTypeID->id,
                    'df.field_id'       =>   'staff_email',
                    'dg.deleted_at'     =>   null,
                    'df.deleted_at'     =>   null,
                    'dg.status'         =>   'active',
                    'df.status'         =>   'active'
                ])
                ->select('df.id')
                ->first();

            $email = DB::table('dynamic_field_users as usr')
                ->join('dynamic_field_user_datas as data','usr.id','data.user_id')
                ->where([
                    'data.dynamic_field_id'  => $emailDFid->id,
                    'data.user_id'           => $typeId,
                    'data.deleted_at'        => null,
                    'usr.deleted_at'         => null,
                ])
                ->pluck('data.value')
                ->first();

            $photoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>   $groupTypeID->id,
                    'df.field_id'       =>   'staff_photo',
                    'dg.deleted_at'     =>   null,
                    'df.deleted_at'     =>   null,
                    'dg.status'         =>   'active',
//                    'df.status'         =>   'active'
                ])
                ->select('df.id')
                ->first();

            $photo = DB::table('dynamic_field_users as usr')
                ->join('dynamic_field_user_datas as data','usr.id','data.user_id')
                ->where([
                    'data.dynamic_field_id'  => $photoDFid->id,
                    'data.user_id'           => $typeId,
                    'data.deleted_at'        => null,
                    'usr.deleted_at'         => null,
                ])
                ->pluck('data.value')
                ->first();
            $staffDesignationDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_designation')
                ->select('df.id')
                ->first();
            $staffDobId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.label_name','Date of Birth')
                //->where('df.field_id','teacher_dob')
                ->select('df.id')
                ->first();

            $single_user = [];


            $single_user['first_name']    =  null;
            $single_user['staff_full_name']    =  null;
            $single_user['last_name']     =  null;
            $single_user['middle_name'] =   null;
            $single_user['phone']         =  null;
            $single_user['email']         =  null;
            $single_user['rfid']          =  null;
            $single_user['rfid_2']          =  null;
            $single_user['rfid_1_status']          =  null;
            $single_user['rfid_2_status']          =  null;
            $single_user['designation']          =  null;
            $single_user['dob']          =  null;
            $single_user['dob_formated']          =  null;
            $single_user['id']            =  $typeId;
            /*$single_user['id_no']         =  $staffFirstName->staff_id;*/
            $single_user['id_no']         =  self::retrieveUniqueId($type,$typeId);
            //dd($single_user['id_no'],$type,$typeId);
            $single_user['status']      =   Login::where('unique_id',$single_user['id_no'])->first()->status;
            $single_user['value']   =   "";
            if ($userMiddleName<>"") {
                $single_user['middle_name'] = $userMiddleName->value;
            }
            if ($staffFirstName) {
                $single_user['first_name'] = $staffFirstName->value;
                $single_user['value']=  $staffFirstName->value;
            }
            if ($staffLastName) {
                $single_user['last_name'] = $staffLastName->value;
                $single_user['value']   =   $single_user['value']." ".$staffLastName->value." ".$single_user['id_no'];
                $single_user['staff_full_name']    =    $staffFirstName->value ." ".$single_user['middle_name'] ." ".$staffLastName->value;
            }
            if ($phoneNumber) {
                $single_user['phone'] = $phoneNumber;
            }
            if ($email) {
                $single_user['email'] = $email;
            }
            if($staffDesignationDFid){
                $single_user['designation'] =   self::getUserDyFdValue($type,$typeId,$staffDesignationDFid->id);
            }
            $retrieverfid   =   MapRFIDUser::where([
                'user_type'     =>  $type,
                'user_type_id'  =>  $typeId,
                'acc_sess_id'    =>  self::currentAcademicSessionId()
            ])->first();
            if ($retrieverfid){
                $single_user['rfid']          =  $retrieverfid->RFID;
                $single_user['rfid_2']          =  $retrieverfid->RFID_2;
                $single_user['rfid_1_status']          =  $retrieverfid->RFID_status;
                $single_user['rfid_2_status']          =  $retrieverfid->RFID_2_status;
            }
            $single_user['photo_name']  =  "sample.jpg";
            if($photo) {
                $image   =  asset('storage/staff/photos/' . $photo);
                $single_user['photo_name']  = $photo;
                //$single_user['photo_thumbnail']      =  asset('storage/teachers/photos_thumbnail/' . $photo);
                if(Storage::disk('public')->exists('staff/photos_thumbnails/'.$photo)) {
                    $single_user['photo_thumbnail']     = asset('/storage/staff/photos_thumbnails/' . $photo);
                }
                else{
                    $single_user['photo_thumbnail']      = asset('/storage/staff/photos/' . $photo);
                }
            }
            else{
                $image  =  asset('/storage/male.jpg');
                $single_user['photo_thumbnail']  =  asset('/storage/male.jpg');
            }
            if ($staffDobId) {
//                dd(self::getUserDyFdValue('staff', $typeId, $staffDobId->id));
                $single_user['dob'] = self::getUserDyFdValue('staff', $typeId, $staffDobId->id);
                try {
                    $single_user['dob_formated'] = Carbon::parse(self::getUserDyFdValue('staff', $typeId, $staffDobId->id))->format('d-M-Y');
                }
                catch(\Exception $e){
                    $single_user['dob_formated'] = self::getUserDyFdValue('staff', $typeId, $staffDobId->id);
                }
            }

            $single_user['photo']      = $image;

            $staffVillId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupTypeID->id,
                    'df.field_id'       =>  'staff_vill',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $staffPOId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupTypeID->id,
                    'df.field_id'       =>  'staff_po',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $staffPSId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupTypeID->id,
                    'df.field_id'       =>  'staff_ps',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $staffDistrictId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupTypeID->id,
                    'df.field_id'       =>  'staff_district',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $staffStateId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupTypeID->id,
                    'df.field_id'       =>  'staff_state',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $staffPInId = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupTypeID->id,
                    'df.field_id'       =>  'staff_pin',
                    'df.status'         =>  "active",
                    'df.deleted_at'         =>  null,
                ])
                ->select('df.id')
                ->first();
            $single_user['address']       = "";

            if ($staffVillId) {
                $single_user['address'] = "Vill/WN: ".self::getUserDyFdValue('staff', $typeId, $staffVillId->id);
            }
            if ($staffPOId){
                $single_user['address'] = $single_user['address']. "; P.O: " . self::getUserDyFdValue('staff', $typeId, $staffPOId->id);
            }
            if ($staffPSId){
                $single_user['address'] = $single_user['address']. "; P.S:" . self::getUserDyFdValue('staff', $typeId, $staffPSId->id);
            }
            if ($staffDistrictId){
                $single_user['address'] = $single_user['address']. "; Dist:" . self::getUserDyFdValue('staff', $typeId, $staffDistrictId->id);
            }
            if ($staffStateId){
                $single_user['address'] = $single_user['address']. "; State:" . self::getUserDyFdValue('staff', $typeId, $staffStateId->id);
            }
            if ($staffPInId){
                $single_user['address'] = $single_user['address']. "; PIN:" . self::getUserDyFdValue('staff', $typeId, $staffPInId->id);
            }
            /*if ($teacherVillId){
                $single_user['address']       =  self::getUserDyFdValue('teacher',$typeId,$teacherVillId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherPOId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherPSId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherDistrictId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherStateId->id)." ".self::getUserDyFdValue('teacher',$typeId,$teacherPInId->id);
            }*/
//            dd($single_user);

            return $single_user;

            /*$fName  =   $staffFirstName->value;
            $lName  =   $staffLastName->value;

            return $fName." ".$lName;*/
        }
        else{
            return null;
        }
    }

    public static function getUser($type)
    {
        if($type=="students")
        {
            $applications = DB::table('admitted_students as as')
                ->join('sections', 'sections.id', 'as.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->where([
                    ['as.status','=','active'],
                    ['as.deleted_at','=',null]
                ])
                ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName','as.section_id','as.parent_id')
                ->get();
            $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
            $studentFirstNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_first_name')
                ->select('df.id')
                ->first();
            $studentFirstName = DB::table('admitted_students as ads')
                ->join('student_inserts as si', 'ads.id', 'si.student_id')
                ->where('dynamic_field_id', $studentFirstNameDFid->id)
                ->select('si.student_id', 'si.value')
                ->get();
            $studentLastNameDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_last_name')
                ->select('df.id')
                ->first();
            $studentLastName = DB::table('admitted_students as ads')
                ->join('student_inserts as si', 'ads.id', 'si.student_id')
                ->where('dynamic_field_id', $studentLastNameDFid->id)
                ->select('si.student_id', 'si.value')
                ->get();
            $studentPhoneNoDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_phone')
                ->select('df.id')
                ->first();
            $studentPhoneNumbers = DB::table('admitted_students as as')
                ->join('student_inserts as si', 'as.id', 'si.student_id')
                ->where('dynamic_field_id', $studentPhoneNoDFid->id)
                ->select('si.student_id', 'si.value')
                ->get();
            $studentEmailDFid = DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                ->where('dg.group_type_id', $studentGroupTypeID->id)
                ->where('df.field_id', 'student_email')
                ->select('df.id')
                ->first();
            $studentEmails = DB::table('admitted_students as as')
                ->join('student_inserts as si', 'as.id', 'si.student_id')
                ->where('dynamic_field_id', $studentEmailDFid->id)
                ->select('si.student_id', 'si.value')
                ->get();
            $studentPhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_photo')
                ->select('df.id')
                ->first();
            $studentPhotos  =  DB::table('admitted_students as as')
                ->join('student_inserts as si','as.id','si.student_id')
                ->where('dynamic_field_id',$studentPhotoDFid->id)
                ->select('si.student_id','si.value')
                ->get();
            $details  =  [];
            foreach ($applications as $abi=>$single)
            {
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['id_no']       =  $single->roll_no;
                $single_user['section_id']  =  $single->section_id;
                $single_user['first_name']  =  null;
                $single_user['last_name']   =  null;
                $single_user['phone']       =  null;
                $single_user['email']       =  null;
                $single_user['photo']       =  null;
                $single_user['parents']     =  null;
                if ($single->parent_id<>null)
                {
                    $single_user['parents']  =  ParentGuardian::findOrFail($single->parent_id,['id','user_id','father_name','mother_name','mobile','email'])->toArray();
                }
                foreach ($studentFirstName as $tal=>$first)
                {
                    if ($single->id==$first->student_id)
                    {
                        $single_user['first_name']  =  $first->value;
                    }
                }
                foreach ($studentLastName as $tal=>$last)
                {
                    if ($single->id==$last->student_id)
                    {
                        $single_user['last_name']  =  $last->value;
                    }
                }
                foreach ($studentPhoneNumbers as $tal=>$phone)
                {
                    if ($single->id==$phone->student_id)
                    {
                        $single_user['phone']  =  $phone->value;
                    }
                }
                foreach ($studentEmails as $tal=>$email)
                {
                    if ($single->id==$email->student_id)
                    {
                        $single_user['email']  =  $email->value;
                    }
                }
                foreach ($studentPhotos as $tal=>$photo)
                {
                    if ($single->id==$photo->student_id)
                    {
                        $single_user['photo']  =  $photo->value;
                    }
                }
                $details[]  =  $single_user;
            }
            //dd($details);
            return[
                'details'  =>  $details,
            ];
        }
        else if ($type=="teachers")
        {
            $allTeachers    =   Teacher::where([
                ['status','=','active'],
                ['deleted_at','=',null],
            ])->select('id','teacher_ID')->get();
            $teacherGroupTypeID    =  GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid  =  DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();
            $teachersFirstName=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherFirstNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $teacherLastNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();
            $teachersLastName=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherLastNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $teacherPhoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_phone')
                ->select('df.id')
                ->first();
            $teacherPhoneNumbers=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherPhoneNoDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $teacherEmailDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_email')
                ->select('df.id')
                ->first();
            $teacherEmails=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherEmailDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $teacherPhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_photo')
                ->select('df.id')
                ->first();
            $teacherPhotos  =  DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherPhotoDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $details  =  [];
            foreach ($allTeachers as $abi=>$single)
            {
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['id_no']       =  $single->teacher_ID;
                $single_user['first_name']  =  null;
                $single_user['last_name']   =  null;
                $single_user['phone']       =  null;
                $single_user['email']       =  null;
                $single_user['photo']       =  null;
                foreach ($teachersFirstName as $tal=>$first)
                {
                    if ($single->id==$first->teacher_id)
                    {
                        $single_user['first_name']  =  $first->value;
                    }
                }
                foreach ($teachersLastName as $tal=>$last)
                {
                    if ($single->id==$last->teacher_id)
                    {
                        $single_user['last_name']  =  $last->value;
                    }
                }
                foreach ($teacherPhoneNumbers as $tal=>$phone)
                {
                    if ($single->id==$phone->teacher_id)
                    {
                        $single_user['phone']  =  $phone->value;
                    }
                }
                foreach ($teacherEmails as $tal=>$email)
                {
                    if ($single->id==$email->teacher_id)
                    {
                        $single_user['email']  =  $email->value;
                    }
                }
                foreach ($teacherPhotos as $tal=>$photo)
                {
                    if ($single->id==$photo->teacher_id)
                    {
                        $single_user['photo']  =  $photo->value;
                    }
                }
                $details[]  =  $single_user;
            }
            //dd($details);
            return[
                'details'  =>  $details,
            ];
        }
        else if ($type=="staffs")
        {
            $applications  =  DB::table('dynamic_field_users as as')
                ->where([
                    ['user_type','=','staff'],
                    ['status','=','active'],
                    ['deleted_at','=',null]
                ])
                ->select('*')
                ->get();
            $groupTypeID  =  GroupType::where('group_type','staff')->first();
            $staffFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
            $staffFirstName=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffFirstNameDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $staffLastNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_last_name')
                ->select('df.id')
                ->first();
            $staffLastName=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffLastNameDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $staffPhoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_phone')
                ->select('df.id')
                ->first();
            $staffPhoneNumbers=DB::table('dynamic_field_users as as')
                ->join('dynamic_field_user_datas as si','as.id','si.user_id')
                ->where('dynamic_field_id',$staffPhoneNoDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $staffEmailDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_email')
                ->select('df.id')
                ->first();
            $staffEmails=DB::table('dynamic_field_users as as')
                ->join('dynamic_field_user_datas as si','as.id','si.user_id')
                ->where('dynamic_field_id',$staffEmailDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $staffPhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_photo')
                ->select('df.id')
                ->first();
            $staffPhotos=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffPhotoDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $details  =  [];
            foreach ($applications as $abi=>$single)
            {
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['id_no']       =  $single->user_identification_no;
                $single_user['first_name']  =  null;
                $single_user['last_name']   =  null;
                $single_user['phone']       =  null;
                $single_user['email']       =  null;
                $single_user['photo']       =  null;
                foreach ($staffFirstName as $tal=>$first)
                {
                    if ($single->id==$first->user_id)
                    {
                        $single_user['first_name']  =  $first->value;
                    }
                }
                foreach ($staffLastName as $tal=>$last)
                {
                    if ($single->id==$last->user_id)
                    {
                        $single_user['last_name']  =  $last->value;
                    }
                }
                foreach ($staffPhoneNumbers as $tal=>$phone)
                {
                    if ($single->id==$phone->user_id)
                    {
                        $single_user['phone']  =  $phone->value;
                    }
                }
                foreach ($staffEmails as $tal=>$email)
                {
                    if ($single->id==$email->user_id)
                    {
                        $single_user['email']  =  $email->value;
                    }
                }
                foreach ($staffPhotos as $tal=>$photo)
                {
                    if ($single->id==$photo->user_id)
                    {
                        $single_user['photo']  =  $photo->value;
                    }
                }
                $details[]  =  $single_user;
            }
            return[
                'details'  =>  $details,
            ];
        }
        else
        {

        }
    }

    public static function getComplainHead($id)
    {
        //teachers
        $allTeachers = DB::table('teachers')
            ->join('complain_category_heads','complain_category_heads.user_type_id','=','teachers.id')
            ->where([
                ['teachers.status','=','active'],
                ['teachers.deleted_at','=',null],
                ['complain_category_heads.category_id','=',$id],
            ])->select('teachers.id','teachers.teacher_ID')->get();

        $teacherGroupTypeID    =  GroupType::where('group_type','teacher')->first();

        $teacherFirstNameDFid  =  DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_first_name')
            ->select('df.id')
            ->first();

        $teachersFirstName=DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->join('complain_category_heads','complain_category_heads.user_type_id','=','ti.teacher_id')
            ->where(['dynamic_field_id'=>$teacherFirstNameDFid->id,'complain_category_heads.category_id' => $id])
            ->select('ti.teacher_id','ti.value')
            ->get();

        $teacherLastNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_last_name')
            ->select('df.id')
            ->first();
        $teachersLastName=DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->join('complain_category_heads','complain_category_heads.user_type_id','=','ti.teacher_id')
            ->where(['dynamic_field_id' => $teacherLastNameDFid->id,'complain_category_heads.category_id' => $id])
            ->select('ti.teacher_id','ti.value')
            ->get();

        $details  =  [];
        foreach ($allTeachers as $abi=>$single) {
            $single_user = [];
            $single_user['id'] = $single->id;
            $single_user['id_no'] = $single->teacher_ID;
            $single_user['first_name'] = null;
            $single_user['last_name'] = null;
            foreach ($teachersFirstName as $tal => $first) {
                if ($single->id == $first->teacher_id) {
                    $single_user['first_name'] = $first->value;
                }
            }
            foreach ($teachersLastName as $tal => $last) {
                if ($single->id == $last->teacher_id) {
                    $single_user['last_name'] = $last->value;
                }
            }
            $detailsTeacher[] = $single_user;
        }

        //staffs
        $applications  =  DB::table('dynamic_field_users')
            ->join('complain_category_heads','complain_category_heads.user_type_id','=','dynamic_field_users.id')
            ->where([
                ['dynamic_field_users.user_type','=','staff'],
                ['dynamic_field_users.status','=','active'],
                ['dynamic_field_users.deleted_at','=',null],
                ['complain_category_heads.category_id','=',$id],
                ['complain_category_heads.user_type','=','staffs']
            ])
            ->select('dynamic_field_users.*')
            ->get();


        $groupTypeID  =  GroupType::where('group_type','staff')->first();

        $staffFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupTypeID->id)
            ->where('df.field_id','staff_first_name')
            ->select('df.id')
            ->first();

        $staffFirstName=DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
            ->join('complain_category_heads','complain_category_heads.user_type_id','=','si.user_id')
            ->where(['dynamic_field_id'=>$staffFirstNameDFid->id,'complain_category_heads.category_id' => $id])
            ->select('si.user_id','si.value')
            ->get();

        $staffLastNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupTypeID->id)
            ->where('df.field_id','staff_last_name')
            ->select('df.id')
            ->first();

        $staffLastName=DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
            ->join('complain_category_heads','complain_category_heads.user_type_id','=','si.user_id')
            ->where(['dynamic_field_id' => $staffLastNameDFid->id,'complain_category_heads.category_id' => $id])
            ->select('si.user_id','si.value')
            ->get();

        $details  =  [];
        foreach ($applications as $abi=>$single){
            $single_user  =  [];
            $single_user['id']          =  $single->id;
            $single_user['id_no']       =  $single->user_identification_no;
            $single_user['first_name']  =  null;
            $single_user['last_name']   =  null;
            foreach ($staffFirstName as $tal=>$first){
                if ($single->id==$first->user_id){
                    $single_user['first_name']  =  $first->value;
                }
            }
            foreach ($staffLastName as $tal=>$last){
                if ($single->id==$last->user_id){
                    $single_user['last_name']  =  $last->value;
                }
            }
            $detailsTeacher[]  =  $single_user;
        }

        $details = $detailsTeacher;

        return[
            'details'  =>  $details,
        ];


    }

    //for everyday menu
    public static function getEverydayMenuCategoryType($id,$sid)
    {
        $getMenu = DB::table('cafe_everyday_menus')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->where([
//                'cafe_everyday_menus.status' => 1,
                'cafe_food_items.status' => 1,
                'cafe_item_types.status' => 1,
                'cafe_everyday_menus.serve_id' => $id,
                'cafe_food_items.category⁯_id' => $sid
            ])
//            ->where('cafe_everyday_menus.stock','>',0)
            ->whereDate( 'cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
            ->select(
                'cafe_food_items.item_name'
            )
            ->exists();

        if($getMenu == true)
        {
            return 1;
        }
        else
        {
            return 0;
        }


    }

    //for staff menu list
    public static function getMenuCategoryType($id,$sid)
    {
        $getMenu = DB::table('cafe_everyday_menus')
            ->join('cafe_food_items','cafe_food_items.id','=','cafe_everyday_menus.item_id')
            ->join('cafe_item_types','cafe_item_types.id','=','cafe_food_items.category⁯_id')
            ->where([
//                'cafe_everyday_menus.status' => 1,
                'cafe_food_items.status' => 1,
                'cafe_item_types.status' => 1,
                'cafe_everyday_menus.serve_id' => $id,
                'cafe_food_items.category⁯_id' => $sid
            ])
            ->where('cafe_everyday_menus.stock','>',0)
            ->whereDate( 'cafe_everyday_menus.menu_date','=',Carbon::today()->format('Y-m-d'))
            ->select(
                'cafe_food_items.item_name'
            )
            ->exists();

        if($getMenu == true)
        {
            return 1;
        }
        else
        {
            return 0;
        }


    }

    public  static function getItemCartCount($id)
    {
        //todo userid authentication

        $getQuantity = DB::table('cafe_item_carts')
            ->join('cafe_everyday_menus','cafe_everyday_menus.id','=','cafe_item_carts.menu_item_id')
            ->where(['cafe_item_carts.user_id'=>1,'cafe_item_carts.status'=>1,'cafe_item_carts.menu_item_id'=>$id])
            ->whereDate('cafe_item_carts.created_at','=',Carbon::today()->format('Y-m-d'))
            ->pluck('cafe_item_carts.quantity')
            ->first();


        return $getQuantity;

    }

    // list student w.r.t section
    public static function getStudentList($sid,$acc_session_id=null,$sub_type=null,$sub_type_id=null)
    {
        $applications   =   DB::table('admitted_students as as')
            ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
            ->join('sections', 'sections.id', 'stdSec.section_id')
            ->join('classes', 'classes.id', 'sections.classid')
            ->where([
                ['as.status', '=', 'active'],
                ['as.deleted_at', '=', null],
                ['stdSec.session_id', '=', $acc_session_id],
                ['sections.id', '=', $sid],
                ['as.deleted_at', '=', null],
            ])
            ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code')
            ->get();
        /*$applications = DB::table(' as as')
            ->join('admitted_students as as', 'sections.id', 'as.section_id')
            ->join('sections', 'sections.id', 'as.section_id')
            ->join('classes', 'classes.id', 'sections.classid')
            ->where([
                ['as.status','=','active'],
                ['as.deleted_at','=',null],
                ['as.section_id','=',$sid]
            ])
            ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName','as.section_id','as.parent_id')
            ->get();*/
        $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
        $studentFirstNameDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_first_name')
            ->select('df.id')
            ->first();
        $studentFirstName = DB::table('admitted_students as ads')
            ->join('student_inserts as si', 'ads.id', 'si.student_id')
            ->where('dynamic_field_id', $studentFirstNameDFid->id)
            ->select('si.student_id', 'si.value')
            ->get();
        $studentMiddleNameDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_middle_name')
            ->select('df.id')
            ->first();
        $studentMiddleName = DB::table('admitted_students as ads')
            ->join('student_inserts as si', 'ads.id', 'si.student_id')
            ->where('dynamic_field_id', $studentMiddleNameDFid->id)
            ->select('si.student_id', 'si.value')
            ->get();
        $studentLastNameDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_last_name')
            ->select('df.id')
            ->first();
        $studentLastName = DB::table('admitted_students as ads')
            ->join('student_inserts as si', 'ads.id', 'si.student_id')
            ->where('dynamic_field_id', $studentLastNameDFid->id)
            ->select('si.student_id', 'si.value')
            ->get();
        $studentPhoneNoDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_phone')
            ->select('df.id')
            ->first();
        $studentPhoneNumbers = DB::table('admitted_students as as')
            ->join('student_inserts as si', 'as.id', 'si.student_id')
            ->where('dynamic_field_id', $studentPhoneNoDFid->id)
            ->select('si.student_id', 'si.value')
            ->get();
        $studentEmailDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $studentGroupTypeID->id)
            ->where('df.field_id', 'student_email')
            ->select('df.id')
            ->first();
        $studentEmails = DB::table('admitted_students as as')
            ->join('student_inserts as si', 'as.id', 'si.student_id')
            ->where('dynamic_field_id', $studentEmailDFid->id)
            ->select('si.student_id', 'si.value')
            ->get();
        $studentPhotoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_photo')
            ->select('df.id')
            ->first();
        $studentPhotos  =  DB::table('admitted_students as as')
            ->join('student_inserts as si','as.id','si.student_id')
            ->where('dynamic_field_id',$studentPhotoDFid->id)
            ->select('si.student_id','si.value')
            ->get();
        $details  =  [];
        foreach ($applications as $abi=>$single){
            $count  =   true;
            if (($sub_type=="Elective")||($sub_type=="MIL")){
                if (ElectiveSubjectsAllocation::where([
                    'acc_session_id'    =>  $acc_session_id,
                    'student_id'        =>  $single->id,
                    'subject_id'        =>  $sub_type_id,
                ])->exists()){
                    $count  =   true;
                }
                else{
                    $count  =   false;
                }
            }
            if($count){
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['id_no']       =  $single->roll_no;
                $single_user['section_id']  =  $single->section_id;
                $single_user['first_name']  =  null;
                $single_user['middle_name'] =  null;
                $single_user['last_name']   =  null;
                $single_user['phone']       =  null;
                $single_user['email']       =  null;
                $single_user['photo']       =  null;
                $single_user['parents']     =  null;
                if ($single->parent_id<>null){
                    $single_user['parents']  =  ParentGuardian::findOrFail($single->parent_id,['id','user_id','father_name','mother_name','mobile','email'])->toArray();
                }
                foreach ($studentFirstName as $tal=>$first){
                    if ($single->id==$first->student_id){
                        $single_user['first_name']  =  $first->value;
                    }
                }
                foreach ($studentMiddleName as $tal=>$middle){
                    if ($single->id==$middle->student_id){
                        $single_user['middle_name']  =  $middle->value;
                    }
                }
                foreach ($studentLastName as $tal=>$last){
                    if ($single->id==$last->student_id){
                        $single_user['last_name']  =  $last->value;
                    }
                }
                foreach ($studentPhoneNumbers as $tal=>$phone){
                    if ($single->id==$phone->student_id){
                        $single_user['phone']  =  $phone->value;
                    }
                }
                foreach ($studentEmails as $tal=>$email){
                    if ($single->id==$email->student_id){
                        $single_user['email']  =  $email->value;
                    }
                }
                foreach ($studentPhotos as $tal=>$photo){
                    if ($single->id==$photo->student_id){
                        $single_user['photo']  =  $photo->value;
                    }
                }
                $single_user['std_full_name']   = $single_user['first_name'] ." ". $single_user['middle_name'] ." ".$single_user['last_name'] ;
                $details[]  =  $single_user;
            }
        }
        //dd($details);
        return[
            'details'  =>  $details,
        ];
    }

    public static function academic($type,$currSessId,$class=null,$cls_type=null,$cls_type_id=null,$dept_id=null,$course_id=null,$sub_type=null,$sub_type_id=null){
        $allDetails =   [];
        if ($type=="classes"){
            if ($cls_type_id==null) {
                $allDetails = DB::table('classes as cls')
                    ->join('session_classes as sessCls', 'cls.id', '=', 'sessCls.class_id')
                    ->where([
                        //['cls.type_id', '=', null],
                        ['sessCls.acc_session_id', '=', $currSessId],
                        ['cls.status', '=', 'active'],
                        ['cls.deleted_at', '=', null],
                        //['sessCls.status','=','active'],
                        ['sessCls.deleted_at', '=', null],
                    ])
                    ->select('cls.id', 'cls.name', 'cls.code','sessCls.id as sessClassId','cls.code')
                    ->orderBy('cls.code', 'ASC')
                    ->get();
            }
            else{
                if ($cls_type=="course"){
                    $allDetails = DB::table('classes as cls')
                        ->join('session_classes as sessCls', 'cls.id', '=', 'sessCls.class_id')
                        ->where([
                            ['cls.type_id', '=', $cls_type_id],
                            ['cls.type', '=', "course"],
                            ['sessCls.acc_session_id', '=', $currSessId],
                            ['cls.status', '=', 'active'],
                            ['cls.deleted_at', '=', null],
                            //['sessCls.status','=','active'],
                            ['sessCls.deleted_at', '=', null],
                        ])
                        ->select('cls.id', 'cls.name', 'cls.code')
                        ->orderBy('cls.code', 'ASC')
                        ->get();
                }
                elseif ($cls_type=="specialization"){
                    $allDetails = DB::table('classes as cls')
                        ->join('session_classes as sessCls', 'cls.id', '=', 'sessCls.class_id')
                        ->where([
                            ['cls.type_id', '=', $cls_type_id],
                            ['cls.type', '=', "specialization"],
                            ['sessCls.acc_session_id', '=', $currSessId],
                            ['cls.status', '=', 'active'],
                            ['cls.deleted_at', '=', null],
                            //['sessCls.status','=','active'],
                            ['sessCls.deleted_at', '=', null],
                        ])
                        ->select('cls.id', 'cls.name', 'cls.code')
                        ->orderBy('cls.name', 'ASC')
                        ->get();
                }
                else{
                    dd('other');
                }
            }
        }
        elseif ($type=="courses"){
            if ($dept_id==null) {
                $allDetails = DB::table('academic_courses as crs')
                    ->join('session_courses as sessCrs', 'crs.id', '=', 'sessCrs.course_id')
                    ->where([
                        ['sessCrs.acc_session_id', '=', $currSessId],
                        ['crs.status', '=', 'active'],
                        ['crs.deleted_at', '=', null],
                        ['sessCrs.deleted_at', '=', null],
                    ])
                    ->select('crs.id', 'crs.name', 'crs.short_code')
                    ->orderBy('crs.name', 'ASC')
                    ->get();
            }
            else{
                $allDetails = DB::table('academic_courses as crs')
                    ->join('session_courses as sessCrs', 'crs.id', '=', 'sessCrs.course_id')
                    ->where([
                        ['sessCrs.acc_session_id', '=', $currSessId],
                        ['crs.status', '=', 'active'],
                        ['crs.deleted_at', '=', null],
                        ['sessCrs.deleted_at', '=', null],
                        ['crs.dept_id','=',$dept_id],
                    ])
                    ->select('crs.id', 'crs.name', 'crs.short_code')
                    ->orderBy('crs.name', 'ASC')
                    ->get();
            }
        }
        elseif ($type=="specializations"){
            if (($dept_id==null)&&($course_id<>null)){
                $allDetails     =   DB::table('academic_specializations as spec')
                    ->join('session_specializations as sessSpec','spec.id','=','sessSpec.specialization_id')
                    ->where([
                        ['sessSpec.acc_session_id','=',$currSessId],
                        ['spec.status','=','active'],
                        ['spec.deleted_at','=',null],
                        ['sessSpec.deleted_at','=',null],
                        ['spec.dept_id','=',$dept_id],
                    ])
                    ->select('spec.id','spec.name','spec.short_code')
                    ->orderBy('spec.name','ASC')
                    ->get();
            }
            elseif (($dept_id<>null)&&($course_id==null)){
                $allDetails     =   DB::table('academic_specializations as spec')
                    ->join('session_specializations as sessSpec','spec.id','=','sessSpec.specialization_id')
                    ->where([
                        ['sessSpec.acc_session_id','=',$currSessId],
                        ['spec.status','=','active'],
                        ['spec.deleted_at','=',null],
                        ['sessSpec.deleted_at','=',null],
                        ['spec.course_id','=',$course_id],
                    ])
                    ->select('spec.id','spec.name','spec.short_code')
                    ->orderBy('spec.name','ASC')
                    ->get();
            }
            else{
                $allDetails     =   DB::table('academic_specializations as spec')
                    ->join('session_specializations as sessSpec','spec.id','=','sessSpec.specialization_id')
                    ->where([
                        ['sessSpec.acc_session_id','=',$currSessId],
                        ['spec.status','=','active'],
                        ['spec.deleted_at','=',null],
                        ['sessSpec.deleted_at','=',null],
                    ])
                    ->select('spec.id','spec.name','spec.short_code')
                    ->orderBy('spec.name','ASC')
                    ->get();
            }
        }
        elseif ($type=="sections"){
            if ($class==null){
                $allDetails     =   DB::table('sections as sec')
                    ->join('session_sections as sessSec','sec.id','=','sessSec.section_id')
                    ->join('classes','classes.id','sec.classid')
                    ->where([
                        ['sessSec.acc_session_id','=',$currSessId],
                        ['sec.status','=','active'],
                        ['sec.deleted_at','=',null],
                        ['sessSec.deleted_at','=',null],
                        ['classes.deleted_at','=',null],
                    ])
                    ->select('sec.id','sec.name','sec.code','sec.classid')
                    ->orderBy('sec.code','ASC')
                    ->get();
            }
            else{
                $allDetails     =   DB::table('sections as sec')
                    ->join('session_sections as sessSec','sec.id','=','sessSec.section_id')
                    ->where([
                        ['sessSec.acc_session_id','=',$currSessId],
                        ['sec.status','=','active'],
                        ['sec.deleted_at','=',null],
                        ['sessSec.deleted_at','=',null],
                        ['sec.classid','=',$class],
                    ])
                    ->select('sec.id','sec.name','sec.code','sec.classid','sessSec.id as accSectionId')
                    ->orderBy('sec.code','ASC')
                    ->get();
            }
        }
        elseif ($type=="subjects"){
            if ($class<>null) {
                if ($sub_type == null) {
                    $allCoreSubjects = DB::table('subjects as sub')
                        ->join('academic_link_subject_classes as clsSub', 'sub.id', '=', 'clsSub.subject_id')
                        ->where([
                            ['clsSub.acc_session_id', '=', $currSessId],
                            /*['sub.subject_type','=',"Core"],*/
                            ['clsSub.class_id', '=', $class],
                            ['sub.status', '=', 'active'],
                            ['clsSub.display', '=', 1],
                            ['clsSub.status', '=', 'active'],
                            ['sub.deleted_at', '=', null],
                            ['clsSub.deleted_at', '=', null],
                        ])
                        ->select('sub.id', 'sub.name', 'sub.subject_type as subType', 'sub.code', 'clsSub.credit', 'clsSub.class_id', 'clsSub.image')
                        ->orderBy('name', 'ASC')
                        ->distinct('sub.id')
                        ->get();
                    //$allCoreSubjects->image_url =   asset('storage/subjects/images/' . $allCoreSubjects->image);
                    /*$allElectiveSubjects  =  DB::table('subjects as sub')
                        ->join('session_subjects as sessSub','sub.id','=','sessSub.subject_id')
                        ->where([
                            ['sessSub.acc_session_id','=',$currSessId],
                            ['sub.subject_type','=',"Elective"],
                            ['sub.status','=','active'],
                            ['sub.deleted_at','=',null],
                            ['sessSub.deleted_at','=',null],
                        ])
                        ->select('sub.id','sub.name','sub.subject_type','sub.code','sub.credit')
                        ->orderBy('name','ASC')
                        ->distinct('sub.id')
                        ->get();
                    $allDetails    =   $allCoreSubjects->merge($allElectiveSubjects);
                    $allDetails    =   $allDetails->sortBy('name');*/
                    $allDetails = $allCoreSubjects->sortBy('name');
//                    dd($allDetails);
                }
                else if ($sub_type == "Core") {
                    $allCoreSubjects = DB::table('subjects as sub')
                        ->join('academic_link_subject_classes as clsSub', 'sub.id', '=', 'clsSub.subject_id')
                        ->where([
                            'clsSub.acc_session_id' => $currSessId,
                            'sub.subject_type' => "Core",
                            /*'sub.type'   =>  $sub_type,
                            'sub.type_id'   =>  $sub_type_id,*/
                            'sub.status' => 'active',
                            'clsSub.display'  => 1,
                            'clsSub.status' => 'active',
                            'sub.deleted_at' => null,
                            'clsSub.deleted_at' => null,
                            'clsSub.class_id' => $class,
                        ])
                        ->select('sub.id', 'sub.name', 'sub.subject_type as subType', 'clsSub.image', 'sub.code', 'clsSub.credit', 'clsSub.class_id')
                        ->orderBy('name', 'ASC')
                        ->distinct('sub.id')
                        ->get();
                    //$allCoreSubjects->image_url =   asset('storage/subjects/images/' . $allCoreSubjects->image);
                    $allDetails = $allCoreSubjects->sortBy('name');
                }
                else if ($sub_type == "Elective") {
                    $allCoreSubjects = DB::table('subjects as sub')
                        ->join('academic_link_subject_classes as clsSub', 'sub.id', '=', 'clsSub.subject_id')
                        ->where([
                            'clsSub.acc_session_id' => $currSessId,
                            'sub.subject_type' => "Elective",
                            /*'sub.type'    =>  $sub_type,
                            'sub.type_id'   =>  $sub_type_id,*/
                            'sub.status' => 'active',
                            'clsSub.display' => 1,
                            'clsSub.status' => 'active',
                            'sub.deleted_at' => null,
                            'clsSub.deleted_at' => null,
                            'clsSub.class_id' => $class,
                        ])
                        ->select('sub.id', 'sub.name', 'sub.subject_type as subType', 'clsSub.image', 'sub.code', 'clsSub.credit', 'clsSub.class_id')
                        ->orderBy('name', 'ASC')
                        ->distinct('sub.id')
                        ->get();
                   // dd($allCoreSubjects);
                    //$allCoreSubjects->image_url =   asset('storage/subjects/images/' . $allCoreSubjects->image);
                    $allDetails = $allCoreSubjects->sortBy('name');
                }
                else if ($sub_type == "MIL") {
                    $allCoreSubjects = DB::table('subjects as sub')
                        ->join('academic_link_subject_classes as clsSub', 'sub.id', '=', 'clsSub.subject_id')
                        ->where([
                            'clsSub.acc_session_id' => $currSessId,
                            'sub.subject_type' => $sub_type,
                            /*'sub.type'    =>  $sub_type,
                            'sub.type_id'   =>  $sub_type_id,*/
                            'sub.status' => 'active',
                            'clsSub.display' => 1,
                            'clsSub.status' => 'active',
                            'sub.deleted_at' => null,
                            'clsSub.deleted_at' => null,
                            'clsSub.class_id' => $class,
                        ])
                        ->select('sub.id', 'sub.name', 'sub.subject_type as subType', 'clsSub.image', 'sub.code', 'clsSub.credit', 'clsSub.class_id')
                        ->orderBy('name', 'ASC')
                        ->distinct('sub.id')
                        ->get();
                    //$allCoreSubjects->image_url =   asset('storage/subjects/images/' . $allCoreSubjects->image);
                    $allDetails = $allCoreSubjects->sortBy('name');
                }
                else {
                    $allCoreSubjects = DB::table('subjects as sub')
                        ->join('academic_link_subject_classes as clsSub', 'sub.id', '=', 'clsSub.subject_id')
                        ->where([
                            ['clsSub.acc_session_id', '=', $currSessId],
                            /*['sub.subject_type','=',"Core"],
                            ['sub.type','=',$sub_type],
                            ['sub.type_id','=',$sub_type_id],*/
                            ['sub.status', '=', 'active'],
                            ['clsSub.display', '=', 1],
                            ['clsSub.status', '=', 'active'],
                            ['sub.deleted_at', '=', null],
                            ['clsSub.deleted_at', '=', null],
                        ])
                        ->select('sub.id', 'sub.name', 'sub.subject_type as subType', 'clsSub.image', 'sub.code', 'clsSub.credit', 'clsSub.class_id')
                        ->orderBy('name', 'ASC')
                        ->distinct('sub.id')
                        ->get();
                    //$allCoreSubjects->image_url =   asset('storage/subjects/images/' . $allCoreSubjects->image);
                    /*$allElectiveSubjects  =  DB::table('subjects as sub')
                        ->join('session_subjects as sessSub','sub.id','=','sessSub.subject_id')
                        ->where([
                            ['sessSub.acc_session_id','=',$currSessId],
                            ['sub.subject_type','=',"Elective"],
                            ['sub.type','=',$sub_type],
                            ['sub.type_id','=',$sub_type_id],
                            ['sub.status','=','active'],
                            ['sub.deleted_at','=',null],
                            ['sessSub.deleted_at','=',null],
                        ])
                        ->select('sub.id','sub.name','sub.subject_type')
                        ->orderBy('name','ASC')
                        ->distinct('sub.id')
                        ->get();
                    $allDetails    =   $allCoreSubjects->merge($allElectiveSubjects);
                    $allDetails    =   $allDetails->sortBy('name');*/
                    $allDetails = $allCoreSubjects->sortBy('name');
                }
            }
            else if (($class==null)&&($sub_type<>null)) {
                //Elective & MIL
//                dd($currSessId);
                $allSubjects = DB::table('subjects as sub')
                    ->join('academic_link_subject_classes as clsSub', 'sub.id', '=', 'clsSub.subject_id')
                    ->join('classes as cls', 'cls.id', '=', 'clsSub.class_id')
                    ->where([
                        'clsSub.acc_session_id'     =>   $currSessId,
                        'sub.status'                =>  'active',
                        'sub.subject_type'          =>  $sub_type,
                        'clsSub.status'             =>  'active',
                        'sub.deleted_at'            =>  null,
                        'clsSub.deleted_at'         =>  null,
                    ])
                    ->whereIn('sub.subject_type', [$sub_type,"MIL"])
                    ->select('sub.id', 'sub.name', 'sub.subject_type','sub.code', 'sub.code', 'clsSub.credit', 'clsSub.class_id','cls.code','clsSub.id as link_id')
//                    ->distinct('sub.id')
                    ->orderBy('name', 'ASC')
                    ->get();
                $allDetails = $allSubjects->sortBy('name');
            }
            else{
                $allCoreSubjects = DB::table('subjects as sub')
                    ->join('academic_link_subject_classes as clsSub', 'sub.id', '=', 'clsSub.subject_id')
                    ->join('classes as cls', 'cls.id', '=', 'clsSub.class_id')
                    ->where([
                        ['clsSub.acc_session_id', '=', $currSessId],
                        ['sub.status', '=', 'active'],
                        ['clsSub.status', '=', 'active'],
                        ['sub.deleted_at', '=', null],
                        ['sub.subject_type','=',  $sub_type],
                        ['clsSub.deleted_at', '=', null],
                    ])
                    ->select('sub.id', 'sub.name', 'sub.subject_type','sub.code', 'sub.code', 'clsSub.credit', 'clsSub.class_id','cls.code')
//                    ->distinct()
                    ->orderBy('name', 'ASC')
                    ->get();
                $allDetails = $allCoreSubjects->sortBy('name');
            }
        }
        elseif ($type=="departments"){
            $allDetails     =   DB::table('departments as dept')
                ->join('session_departments as sessDept','dept.id','=','sessDept.department_id')
                ->where([
                    ['sessDept.acc_session_id','=',$currSessId],
                    ['dept.status','=','active'],
                    ['dept.deleted_at','=',null],
                    ['sessDept.deleted_at','=',null],
                ])
                ->select('dept.id','dept.name','dept.short_code')
                ->orderBy('dept.name','ASC')
                ->get();
        }
        else{

        }
        return $allDetails;
    }

    public static function studentAcademic($studentId,$sectionId){
        $details    =   [];
        $section    =   Section::findOrFail($sectionId,['name','code','classid']);
        $details['section_name']  =   $section->name;
        $details['section_code']  =   $section->code;
        $class      =   Clas::findOrFail($section->classid,['name','code','type','type_id']);
        $details['class_name']   =   $class->name;
        $details['class_code']   =   $class->code;
        $details['course_name']  =   null;
        $details['course_code']  =   null;
        $details['specialization_name']  =   null;
        $details['specialization_code']  =   null;
        $details['department_name']  =   null;
        $details['department_code']  =   null;
        if (($class->type=="course")&&($class->type_id<>null)){
            $course =   AcademicCourse::findOrFail($class->type_id,['name','short_code','dept_id']);
            $details['course_name']  =   $course->name;
            $details['course_code']  =   $course->short_code;
            if ($course->dept_id<>null){
                $dept   =   Department::findOrFail($course->dept_id,['name','short_code']);
                $details['department_name']  =   $dept->name;
                $details['department_code']  =   $dept->short_code;
            }
        }
        else if (($class->type=="specialization")&&($class->type_id<>null)){
            $specialization =   AcademicSpecialization::findOrFail($class->type_id,['name','short_code','dept_id','course_id']);
            $details['specialization_name']  =   $specialization->name;
            $details['specialization_code']  =   $specialization->short_code;
            if ($specialization->dept_id<>null){
                $dept   =   Department::findOrFail($specialization->dept_id,['name','short_code']);
                $details['department_name']  =   $dept->name;
                $details['department_code']  =   $dept->short_code;
            }
            if ($specialization->course_id<>null){
                $course =   AcademicCourse::findOrFail($specialization->course_id,['name','short_code','dept_id']);
                $details['course_name']  =   $course->name;
                $details['course_code']  =   $course->short_code;
            }
        }
        else{

        }
        return $details;

    }


    public static function allTeachersStaffs()
    {
        $allTeachers = Teacher::where([
            ['status', '=', 'active'],
            ['deleted_at', '=', null],
        ])->select('id', 'teacher_ID')->get();
        $teacherGroupTypeID = GroupType::where('group_type', 'teacher')->first();
        $teacherFirstNameDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $teacherGroupTypeID->id)
            ->where('df.field_id', 'teacher_first_name')
            ->select('df.id')
            ->first();
        $teachersFirstName = DB::table('teachers as t')
            ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
            ->where('dynamic_field_id', $teacherFirstNameDFid->id)
            ->select('ti.teacher_id', 'ti.value')
            ->get();
        $teacherLastNameDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $teacherGroupTypeID->id)
            ->where('df.field_id', 'teacher_last_name')
            ->select('df.id')
            ->first();
        $teachersLastName = DB::table('teachers as t')
            ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
            ->where('dynamic_field_id', $teacherLastNameDFid->id)
            ->select('ti.teacher_id', 'ti.value')
            ->get();
        $teacherPhoneNoDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $teacherGroupTypeID->id)
            ->where('df.field_id', 'teacher_phone')
            ->select('df.id')
            ->first();
        $teacherPhoneNumbers = DB::table('teachers as t')
            ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
            ->where('dynamic_field_id', $teacherPhoneNoDFid->id)
            ->select('ti.teacher_id', 'ti.value')
            ->get();
        $teacherEmailDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $teacherGroupTypeID->id)
            ->where('df.field_id', 'teacher_email')
            ->select('df.id')
            ->first();
        $teacherEmails = DB::table('teachers as t')
            ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
            ->where('dynamic_field_id', $teacherEmailDFid->id)
            ->select('ti.teacher_id', 'ti.value')
            ->get();
        $teacherPhotoDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $teacherGroupTypeID->id)
            ->where('df.field_id', 'teacher_photo')
            ->select('df.id')
            ->first();
        $teacherPhotos = DB::table('teachers as t')
            ->join('teacher_inserts as ti', 't.id', 'ti.teacher_id')
            ->where('dynamic_field_id', $teacherPhotoDFid->id)
            ->select('ti.teacher_id', 'ti.value')
            ->get();
        $details = [];
        foreach ($allTeachers as $abi => $single) {
            $single_user = [];
            $single_user['type'] = "teacher";
            $single_user['id'] = $single->id;
            $single_user['id_no'] = $single->teacher_ID;
            $single_user['first_name'] = null;
            $single_user['last_name'] = null;
            $single_user['phone'] = null;
            $single_user['email'] = null;
            $single_user['photo'] = null;
            foreach ($teachersFirstName as $tal => $first) {
                if ($single->id == $first->teacher_id) {
                    $single_user['first_name'] = $first->value;
                }
            }
            foreach ($teachersLastName as $tal => $last) {
                if ($single->id == $last->teacher_id) {
                    $single_user['last_name'] = $last->value;
                }
            }
            foreach ($teacherPhoneNumbers as $tal => $phone) {
                if ($single->id == $phone->teacher_id) {
                    $single_user['phone'] = $phone->value;
                }
            }
            foreach ($teacherEmails as $tal => $email) {
                if ($single->id == $email->teacher_id) {
                    $single_user['email'] = $email->value;
                }
            }
            foreach ($teacherPhotos as $tal => $photo) {
                if ($single->id == $photo->teacher_id) {
                    $single_user['photo'] = $photo->value;
                }
            }
            $details[] = $single_user;
        }
        //dd($details);

        $applications = DB::table('dynamic_field_users as as')
            ->where([
                ['user_type', '=', 'staff'],
                ['status', '=', 'active'],
                ['deleted_at', '=', null]
            ])
            ->select('*')
            ->get();
        $groupTypeID = GroupType::where('group_type', 'staff')->first();
        $staffFirstNameDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $groupTypeID->id)
            ->where('df.field_id', 'staff_first_name')
            ->select('df.id')
            ->first();
        $staffFirstName = DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si', 'ads.id', 'si.user_id')
            ->where('dynamic_field_id', $staffFirstNameDFid->id)
            ->select('si.user_id', 'si.value')
            ->get();
        $staffLastNameDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $groupTypeID->id)
            ->where('df.field_id', 'staff_last_name')
            ->select('df.id')
            ->first();
        $staffLastName = DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si', 'ads.id', 'si.user_id')
            ->where('dynamic_field_id', $staffLastNameDFid->id)
            ->select('si.user_id', 'si.value')
            ->get();
        $staffPhoneNoDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $groupTypeID->id)
            ->where('df.field_id', 'staff_phone')
            ->select('df.id')
            ->first();
        $staffPhoneNumbers = DB::table('dynamic_field_users as as')
            ->join('dynamic_field_user_datas as si', 'as.id', 'si.user_id')
            ->where('dynamic_field_id', $staffPhoneNoDFid->id)
            ->select('si.user_id', 'si.value')
            ->get();
        $staffEmailDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $groupTypeID->id)
            ->where('df.field_id', 'staff_email')
            ->select('df.id')
            ->first();
        $staffEmails = DB::table('dynamic_field_users as as')
            ->join('dynamic_field_user_datas as si', 'as.id', 'si.user_id')
            ->where('dynamic_field_id', $staffEmailDFid->id)
            ->select('si.user_id', 'si.value')
            ->get();
        $staffPhotoDFid = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
            ->where('dg.group_type_id', $groupTypeID->id)
            ->where('df.field_id', 'staff_photo')
            ->select('df.id')
            ->first();
        $staffPhotos = DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si', 'ads.id', 'si.user_id')
            ->where('dynamic_field_id', $staffPhotoDFid->id)
            ->select('si.user_id', 'si.value')
            ->get();

        foreach ($applications as $abi => $single) {
            $single_user = [];
            $single_user['type'] = "staff";
            $single_user['id'] = $single->id;
            $single_user['id_no'] = $single->user_identification_no;
            $single_user['first_name'] = null;
            $single_user['last_name'] = null;
            $single_user['phone'] = null;
            $single_user['email'] = null;
            $single_user['photo'] = null;
            foreach ($staffFirstName as $tal => $first) {
                if ($single->id == $first->user_id) {
                    $single_user['first_name'] = $first->value;
                }
            }
            foreach ($staffLastName as $tal => $last) {
                if ($single->id == $last->user_id) {
                    $single_user['last_name'] = $last->value;
                }
            }
            foreach ($staffPhoneNumbers as $tal => $phone) {
                if ($single->id == $phone->user_id) {
                    $single_user['phone'] = $phone->value;
                }
            }
            foreach ($staffEmails as $tal => $email) {
                if ($single->id == $email->user_id) {
                    $single_user['email'] = $email->value;
                }
            }
            foreach ($staffPhotos as $tal => $photo) {
                if ($single->id == $photo->user_id) {
                    $single_user['photo'] = $photo->value;
                }
            }
            $details[] = $single_user;
        }
//        dd($details);
        return $details;

    }

    public static function currentSessionId(){
//        dd(Session::get('acc_session'));
        if (Session::get('acc_session')==null) {
            $currentSession = AcademicSession::where([
                ['status', 'active']
            ])
                ->whereDate('start_date', '<=', Carbon::now())
                ->whereDate('end_date', '>=', Carbon::now())
                ->first();
            if ($currentSession <> null) {
//            dd($currentSession,'not null');
                Session::put('acc_session', $currentSession->id);
                return $currentSession->id;
            } else {
//            dd('null');
                $nextSession = AcademicSession::where([
                    ['status', 'active']
                ])
                    ->whereDate('start_date', '>', Carbon::now())
                    ->first();
                if ($nextSession <> null) {
                    Session::put('acc_session', $nextSession->id);
                    return $nextSession->id;
                }
                return null;
                //dd('aa');
                //alert('ffdfd');
                //Session::forget('error');
                //return redirect()->back()->with('error',"First Create Academic Session");
                //return redirect()->route('academic-session');
            }
        }
        else{
            return Session::get('acc_session');
        }
    }

    public static function getStudentAssigned($type,$type_id){
        if($type=="section"){
            /*$studCount  =   AcademicStudentSession::where([
                ['session_id',self::currentSessionId()],
                ['section_id',$type_id]
            ])->count();*/
            $studCount  =   DB::table('academic_student_sessions as ass')
                            ->join('admitted_students as ads','ass.student_id','=','ads.id')
                            ->join('logins','logins.user_id','=','ass.student_id')
                            ->where([
//                                'ass.session_id'    =>  self::currentSessionId(),
                                'ass.session_id'    =>  Session::get('acc_session'),
                                'ass.section_id'    =>  $type_id,
                                'ads.deleted_at'    =>  null,
                                'logins.deleted_at'    =>  null,
                                'logins.status'    =>  "active",
                                'logins.user_type'    =>  "student",
                                'ass.deleted_at'    =>  null
                            ])
                            ->count();
       //     dd($studCount);
            return $studCount;
        }
        else if ($type=="class"){
            $sessSections   =   DB::table('sections as sec')
                ->join('session_sections as sesSec','sec.id','=','sesSec.section_id')
                ->where([
                    ['sesSec.acc_session_id',Session::get('acc_session')],
//                    ['sesSec.acc_session_id',self::currentSessionId()],
                    ['sec.classid',$type_id],
                    ['sec.deleted_at',null],
                    ['sesSec.deleted_at',null],
                ])
                ->select('sec.id','sec.name','sec.code')
                ->get();
            //dd($sessSections);
            $secCount   =   0;
            foreach ($sessSections as $sinSec){
                $secCount   +=  self::getStudentAssigned('section',$sinSec->id);
            }
            return  $secCount;
            //return $sessSections;
        }
        else{}

    }

    public static function getElectiveSubjectAssigned($sub_id,$type=null,$type_id=null){
        if ($type=="section"){
            $studCount  =   ElectiveSubjectsAllocation::where([
                ['acc_session_id',Session::get('acc_session')],
//                ['acc_session_id',self::currentSessionId()],
                ['subject_id',$sub_id],
                ['section_id',$type_id]
            ])->count();
            //dd($studCount);
            return $studCount;
        }
        else if ($type=="class"){
            //dd(Hashids::decode($type_id)[0]);
            $class_id   =   Hashids::decode($type_id)[0];
            $sessSections   =   DB::table('sections as sec')
                ->join('session_sections as sesSec','sec.id','=','sesSec.section_id')
                ->where([
                    ['sesSec.acc_session_id',Session::get('acc_session')],
                    ['sec.classid',$class_id],
                    ['sec.deleted_at',null],
                    ['sesSec.deleted_at',null],
                ])
                ->select('sec.id','sec.name','sec.code')
                ->get();
            //dd($sessSections);
            $secCount   =   0;
            foreach ($sessSections as $sinSec){
                $secCount   +=  self::getElectiveSubjectAssigned($sub_id,'section',$sinSec->id);
            }
            return  $secCount;
        }
        else{
            $studCount  =   ElectiveSubjectsAllocation::where([
                ['session_id',Session::get('acc_session')],
//                ['session_id',self::currentSessionId()],
                ['subject_id',$sub_id],
            ])->count();
            //dd($studCount);
            return $studCount;
        }
    }

    public static function loginUserDetails(){
        return Session::get('user');
    }

    public static function roomDetail($roomid){
        $school_room   =   SchoolRoom::findOrFail($roomid);
        return $school_room;
    }

    public static function periodDetail($periodid){
        $time_set_period   =   TimeSetPeriod::findOrFail($periodid,['period_name','start_time','end_time','break']);
        return $time_set_period;
    }

    public static function checkEmailReply($mId){
        if (SentMail::where('mail_id',$mId)->exists()){
            return true;
        }
        else{
            return false;
        }
    }

    public static function checkFeesTypeUsed($ft){
        if (FinanceFee::where('fees_type',$ft)->exists()){
            return true;
        }
        return false;
    }

    public static function templateImage($template_id,$type,$type_id){
        $template_id  =   Hashids::decode($template_id)[0];
        $template_image =   CustomTemplateResult::where([
            'cus_temp_id'    =>  $template_id,
            'type'          =>  $type,
            'type_id'       =>  $type_id
        ])->first();
        if ($template_image){
            return  asset('storage/custom_templates/templates_result_images/' . $template_image->image_name);
        }
        else{
            return null;
        }

    }

    public static function checkInvoiceMulti($invoice_id){
        if(Multipayment::join('multipayment_invoices as mpi','multipayments.id','=','mpi.multipayment_id')
                ->where([
                    'mpi.invoice_id'=>$invoice_id,
                    'multipayments.status'  =>  "paid"
                ])->exists()){
            return true;
        }
        return false;

    }

    public static function displayInvoicePaymentDetails($invoice_id){
        return FinanceInvoicePayment::where('invoice_id',$invoice_id)->latest()->first();
    }

    public static function getFeesTotal($fees_id){
        $singleFee   =   FinanceFee::findOrFail($fees_id);
        $subTot=0;
        $allFinanceFeesItems=   FinanceFeeItem::where('fees_id',$fees_id)->get();
        foreach ($allFinanceFeesItems as $singleFeesItems){
            $subTot =   $subTot +   $singleFeesItems->rate*$singleFeesItems->qty;
        }
        $afterDiscount=$subTot;
        if($singleFee->discount_qty<>null) {
            if ($singleFee->discount_type == 'amount') {
                $afterDiscount = $subTot - $singleFee->discount_qty;
            }
            if ($singleFee->discount_type == 'percentage') {
                $afterDiscount = $subTot - (($singleFee->discount_qty / 100) * $subTot);
            }
        }
        $myTax=0;
        $myTaxAmount=0;
        $grandAmount=0;
        $allFinanceFeesTax  =   FinanceFeeTax::where('fees_id',$fees_id)->get();
        foreach($allFinanceFeesTax as $singleTax) {
            if ($singleTax->fees_id == $singleFee->id) {
                $myTax = $myTax + $singleTax->tax_rate;
            }
        }
        if($myTax==0) {
        }
        else{
            $myTaxAmount= ($myTax/100)*$afterDiscount;
        }
        $grandAmount=$afterDiscount+$myTaxAmount;
        return $grandAmount;

    }

    public static function getFeesDetails($fees_id){
        $grandTotInvoices   =   FinanceInvoice::where([
            'fees_id'   =>  $fees_id
        ])->sum('grand_total');
        $grandDiscountInvoices   =   FinanceInvoice::where([
            'fees_id'   =>  $fees_id
        ])->sum('grand_discount');
        $payableInvoices   =   FinanceInvoice::where([
            'fees_id'   =>  $fees_id
        ])->sum('tot_amount');
        $paidInvoices   =   FinanceInvoice::where([
            'fees_id'   =>  $fees_id
        ])->sum('tot_paid_amount');
        return  [$grandTotInvoices,$grandDiscountInvoices,$payableInvoices,$paidInvoices];

    }

    public static function getFeesDetail($fees_id){
        $fees_id    =   Hashids::decode($fees_id)[0];
        $totInvoices    =   FinanceInvoice::where('fees_id','=',$fees_id)->count();

        $allInvoices    =   FinanceInvoice::where([
            'fees_id'   =>  $fees_id,
            'status'    =>  'active',
        ])->get();

        $grandInvoiceAmount= 0;
        $grandInvoiceAmountReceived= 0;

        $fullPaid=0;
        $partialPaid=0;
        $notPaid=0;

        foreach ($allInvoices as $singIn){
            $invoice_tot         =   MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
            $invoice_tot_paid    =   MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));

            $grandInvoiceAmount =   $grandInvoiceAmount +   $invoice_tot;
            $grandInvoiceAmountReceived=$grandInvoiceAmountReceived+$invoice_tot_paid;

            if ($invoice_tot==$invoice_tot_paid){
                $fullPaid++;
            }
            elseif (($invoice_tot>$invoice_tot_paid)&&($invoice_tot_paid<>0)){
                $partialPaid++;
            }
            else{
                $notPaid++;
            }

        }
        //dd($grandInvoiceAmount);
        return (object)[
            'totInvoices'                   =>  $totInvoices,
            'grandInvoiceAmount'            =>  $grandInvoiceAmount,
            'grandInvoiceAmountReceived'    =>  $grandInvoiceAmountReceived,
            'fullPaid'                      =>  $fullPaid,
            'partialPaid'                   =>  $partialPaid,
            'notPaid'                       =>  $notPaid,
        ];

    }

    public static function classSections($cls_id){
        $sections   =   DB::table('sections as sec')
                        ->join('session_sections as sess_sec','sec.id','=','sess_sec.section_id')
                        ->where([
                            'sec.deleted_at'    =>  null,
                            'sess_sec.deleted_at'    =>  null,
                            'sess_sec.acc_session_id'    =>  Session::get('acc_session'),
//                            'sess_sec.acc_session_id'    =>  self::currentSessionId(),
                            'sec.classid'    =>  $cls_id,
                        ])
                        ->select('sec.name','sec.code')
                        ->get();
        return $sections;
    }

    public static function currentAcademicSessionId(){
        return Session::get('acc_session');
    }

    public static function loginDetails($login_id){
        if ($login_id<>null) {
            try {
                $check = Login::findOrFail($login_id);
//                dd(self::getUserDetail($check->user_type, $check->user_id));
                return self::getUserDetail($check->user_type, $check->user_id);
            }
            catch(\Exception $e){
                return null;
            }
        }
        else{
            return null;
        }
    }

    public static function checkHoliday($mydate,$type=null){
//        dd(Carbon::parse($mydate)->format('Y-m-d'));
        $checkDate  =   Carbon::parse($mydate)->format('Y-m-d');
        if ($type==null) {
            if (Holiday::where('date', $checkDate)->exists()) {
                return true;
            } else {
                /*dd(Holiday::whereDate('date','<=', $checkDate)
                    ->whereDate('end_date','>=', $checkDate)
    //                ->where('end_date','<>',null)
                    ->exists());*/
                if (Holiday::whereDate('date', '<=', $checkDate)
                    ->whereDate('end_date', '>=', $checkDate)
                    ->where('end_date', '<>', null)
                    ->exists()) {
//                dd($checkDate);
                    return true;
                }
            }
        }
        elseif($type=="student"){
            if (Holiday::where(['date'=> $checkDate,'student'=> 1])->exists()) {
                return true;
            }
            else {
                if (Holiday::whereDate('date', '<=', $checkDate)
                    ->whereDate('end_date', '>=', $checkDate)
                    ->where('end_date', '<>', null)
                    ->where('student', 1)
                    ->exists()) {
//                dd($checkDate);
                    return true;
                }
            }
        }
        elseif($type=="teacher"){
            if (Holiday::where(['date'=> $checkDate,'teacher'=> 1])->exists()) {
                return true;
            }
            else {
                if (Holiday::whereDate('date', '<=', $checkDate)
                    ->whereDate('end_date', '>=', $checkDate)
                    ->where('end_date', '<>', null)
                    ->where('teacher', 1)
                    ->exists()) {
//                dd($checkDate);
                    return true;
                }
            }
        }
        elseif($type=="staff"){
            if (Holiday::where(['date'=> $checkDate,'staff'=> 1])->exists()) {
                return true;
            }
            else {
                if (Holiday::whereDate('date', '<=', $checkDate)
                    ->whereDate('end_date', '>=', $checkDate)
                    ->where('end_date', '<>', null)
                    ->where('staff', 1)
                    ->exists()) {
//                dd($checkDate);
                    return true;
                }
            }
        }
        else{
            return false;
        }
        return false;
    }

    public static function camelCase2UnderScore($str, $separator = "_")
    {
        if (empty($str)) {
            return $str;
        }
        $str = lcfirst($str);
        $str = preg_replace("/[A-Z]/", $separator . "$0", $str);
        return strtolower($str);
    }

    public static function getAssessmentGradeNew($section_id,$sub_id,$ass_id,$sinGP_id,$std_id,$gr_setup_id,$cat_id){
//        dd('dd');
        $class_id   =   Section::findOrfail($section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $ass_link   =   AssessmentClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'assessment_id' =>  $ass_id,
            'section_id'    =>  $section_id,
            'gr_period_id'  =>  $sinGP_id
        ])->first(['id','mul_index','grade_scale_type','grade_scale_id','weight','max_point','pass_point']);
        if($ass_link) {
            $check_submit = StudentAssessmentGradeValue::where([
                'ass_cls_sub_lk_id' => $ass_link->id,
                'student_id' => $std_id
            ])->first(['value', 'contribution', 'position', 'abs']);
        }
        else{
            $check_submit = [];
        }
//        dd($ass_link,$check_submit);
        if($check_submit){
            $result =   "";
            if ($check_submit->value<$ass_link->pass_point){
                $result =   "fail";
            }
            return [
                $check_submit->value,$check_submit->contribution,$check_submit->position,$check_submit->abs,$result
            ];

        }
        else{
            return [
                '','','','',''
            ];
        }
    }

    public static function getAssessmentGrade($section_id,$sub_id,$ass_id,$sinGP_id,$std_id,$gr_setup_id,$cat_id){
//        dd('dd');
        $class_id   =   Section::findOrfail($section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $ass_link   =   AssessmentClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'assessment_id' =>  $ass_id,
            'section_id'    =>  $section_id,
            'gr_period_id'  =>  $sinGP_id
        ])->first(['id','mul_index','grade_scale_type','grade_scale_id','weight','max_point','pass_point']);
       // dd( $ass_id,$sinGP_id,$std_id,$ass_link);
        if ($ass_link) {
            $ass_max    =   ($ass_link->weight/100)*($ass_link->max_point*$ass_link->mul_index);

            $stdAssGV = StudentAssessmentGradeValue::where([
                'ass_cls_sub_lk_id' => $ass_link->id,
                'student_id' => $std_id,
            ])->first();
           // dd($stdAssGV);
            if ($stdAssGV) {
                $grade  =   $stdAssGV->grade;
//
                if($ass_link->grade_scale_type=="percentage"||$ass_link->grade_scale_type=="actual_point"){
                    $grade  =   $stdAssGV->contribution;
                }
//                dd($stdAssGV->value*$ass_link->mul_index,$stdAssGV->weight."%",$stdAssGV->contribution,$stdAssGV->value,$ass_max,$grade);

                return [
                    $stdAssGV->value*$ass_link->mul_index,$stdAssGV->weight."%",$stdAssGV->contribution,$stdAssGV->value,$ass_max,$grade,$stdAssGV->abs
//                    $stdAssGV->value . "[" . $stdAssGV->grade . "]", $stdAssGV->weight." %", $stdAssGV->contribution
                ];
            } else {
                return [
                    "N/A", "N/A", "N/A", "N/A", $ass_max, "N/A",''
                ];
            }
        }
        else {
            return [
                "", "", "", "", 0, "",''
            ];
        }



        $all_assessments    =   Assessment::where([
            'assessment_category_id'    =>  $cat_id
        ])->get(['id']);
        $all_lk_assessment_sub =   AssessmentClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'section_id'        =>  $section_id,
            'gr_period_id'  =>  $sinGP_id,
        ])
        ->whereIn('assessment_id',$all_assessments)
        ->sum('weight');
//        ->get(['weight']);

//        dd($all_lk_assessment_sub);


//        dd($ass_percentage);
        $ass_contrib    =   "X";

        /*$grade_setting  =   Assessment::where([
            'id'    =>  $ass_id,
            'status'    =>  "active"
        ])->first(['grade_scale_type','grade_scale_id','max_point','pass_point']);*/
        $section    =   Section::findOrFail($section_id,['classid']);
        $academic_link_subject  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'  =>  $section->classid,
            'subject_id'    =>  $sub_id
        ])->first(['id']);


        /*$assessment_weight      =   AssessmentClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'section_id'        =>  $section_id,
            'gr_period_id'  =>  $sinGP_id,
            'assessment_id' =>  $ass_id
        ])->first(['weight']);*/
        $ass_percentage =   "X";

        if ($ass_link){
            $ass_max    =   ($ass_link->weight/100)*($ass_link->max_point*$ass_link->mul_index);
            $check_submit   =   StudentAssessmentGradeValue::where([
                'ass_cls_sub_lk_id' =>  $ass_link->id,
                'student_id'    =>  $std_id
            ])->first(['value']);

            if ($check_submit){
                $grade_type =   $ass_link->grade_scale_type;
                if ($ass_link->grade_scale_type<>"manual_entry") {
                    $ass_percentage = $ass_link->weight."%";
                    if ($ass_link->weight > 0) {
                        $ass_contrib = round(($check_submit->value * $ass_link->weight) / 100,2) * $ass_link->mul_index;
//                        $ass_contrib = round(($check_submit->value * $assessment_weight->weight) / $all_lk_assessment_sub,2);
                    } else if ($ass_link->weight == 0) {
//                        $ass_contrib = $check_submit->value;
                        $ass_contrib = $check_submit->value * $ass_link->mul_index;
//                        dd($ass_contrib);
                    } else if ($ass_link->weight == -1) {
                        $ass_contrib = "-1";
                    } else {
                        $ass_contrib = "X";
                    }

                }
                else{
                    $ass_contrib    =   "X";
                    $ass_percentage = "X";
                }
                if ($ass_contrib<>"X"&&$ass_contrib<>"-1"){
                    $ass_contrib    =   round($ass_contrib);
                }

                if ($grade_type=="actual_point"){
                    return [
                        $check_submit->value*$ass_link->mul_index,$ass_percentage,$ass_contrib,$check_submit->value,$ass_max,$ass_contrib,$check_submit->abs
                        ];
                }
                elseif($grade_type=="percentage"){
                    $myRetVal   =   $check_submit->value ."[".round((($check_submit->value/$ass_link->max_point)*100)).'%]';
                    return [
                        $myRetVal,$ass_percentage,$ass_contrib,$check_submit->value,$ass_max,$ass_contrib,$check_submit->abs
                        ];
                }
                elseif($grade_type=="grade"){
//                    dd('grade');
//                    $myRetVal   =   ($check_submit->value/$ass_link->max_point)*100;
                    $myRetVal   =   $check_submit->value;
                    $check_grade    =   GradeValue::where('min_value','<=', $myRetVal)
                        ->where('max_value','>=', $myRetVal)
                        ->where('grade_id','=', $ass_link->grade_scale_id)
                        ->first(['grade_point','grade_letter']);
                    if ($check_grade){
//                dd($checkDate);
                        return [
                            $check_submit->value*$ass_link->mul_index,$ass_percentage,$ass_contrib,$check_submit->value,$ass_max,$check_grade->grade_letter,$check_submit->abs
//                            $check_submit->value ."[".$check_grade->grade_letter."]",$ass_percentage,$ass_contrib,$check_submit->value,$ass_max,$check_grade->grade_letter
                            ];
//                    return "<span color='$check_grade->hex_color_value'>$check_grade->grade_letter</span>";
                    }
                    else{
                        return [
                            $check_submit->value*$ass_link->mul_index,$ass_percentage,$ass_contrib,$check_submit->value,$ass_max,'',$check_submit->abs
                        ];
                    }
                }
                else{
                    return [
                        "X","X","X",'X',0,'',''
                    ];
                }

                 //return  $check_submit->value;
            }
            else{
                return [
                        "N S",$ass_percentage,$ass_contrib,'X',$ass_max,'',''
                    ];
            }
        }
        else{
            return [
                "X",$ass_percentage,$ass_contrib,'X',0,'',''
                ];
        }
    }

    public static function getAssCategoryGrade($section_id,$sub_id,$cat_id,$sinGP_id,$std_id,$gr_setup_id){
        $class_id   =   Section::findOrfail($section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $cat_link   =   AssessmentCategoryClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'ass_cat_id' =>  $cat_id,
            'section_id'    =>  $section_id,
            'gr_period_id'  =>  $sinGP_id
        ])->first(['id','weight','grade_scale_type']);

        if ($cat_link) {
            $stdCatGV = StudentCategoryGradeValue::where([
                'cat_link_id' => $cat_link->id,
                'std_id' => $std_id,
            ])->first();

            if ($stdCatGV) {

                return [
                    $stdCatGV->contribution . "[" . $stdCatGV->grade . "]", $stdCatGV->weight." %", $stdCatGV->contribution,$stdCatGV->total,$stdCatGV->total,$stdCatGV->weight,$stdCatGV->contribution,$cat_link->grade_scale_type
//                    round($cat_contrib) ."[".$check_grade->grade_letter."]",$cat_per,$cat_contrib,$tot_grade_value,$max_point,$cat_per_a,$check_grade->grade_letter
                ];
            } else {
                return [
                    "x", "x", "x",'x','x','x','x'
                ];
            }
        }
        else {
            return [
                "x1", "x1", "x1","x1", "x1", "x1",'x1'
            ];
        }


        $class_id   =   Section::findOrfail($section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $all_assessments    =   Assessment::where([
            'assessment_category_id'    =>  $cat_id
        ])->get(['id']);
        $all_lk_assessment_sub =   AssessmentClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'section_id'        =>  $section_id,
            'gr_period_id'  =>  $sinGP_id,
        ])
            ->whereIn('assessment_id',$all_assessments)
            ->sum('weight');
//        dd($all_lk_assessment_sub);

        $all_cate_weight    =   AssessmentCategoryClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'section_id'        =>  $section_id,
            'gr_period_id'  =>  $sinGP_id,
        ])
            ->sum('weight');
        $cat_per    =   "X";
        //dd($all_cate_weight);
        $cat_grade  =   0;
        $cat_grade_tot  =   0;
        $cat_contrib    =   "X";

        $grade_setting  =   GradeSetting::where([
            'gr_setup_id'   =>  $gr_setup_id,
            'acc_session_id'   =>  self::currentAcademicSessionId(),
            'status'    =>  "active"
        ])->first(['over_all_score_type','type_id']);
        $cat_total  =   0;
        $section    =   Section::findOrFail($section_id,['classid']);
        $academic_link_subject  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'  =>  $section->classid,
            'subject_id'    =>  $sub_id
        ])->first(['id']);
        $cat_link   =   AssessmentCategoryClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $academic_link_subject->id,
            'ass_cat_id' =>  $cat_id,
            'section_id'    =>  $section_id,
            'gr_period_id'  =>  $sinGP_id
        ])->first(['id','weight','grade_scale_type','grade_scale_id']);
        if ($cat_link){
            $cat_link_ass_manual_entry   =   Category::join('assessments as ass','assessment_category.id','=','ass.assessment_category_id')
                ->join('assessment_class_subject_links as ass_cls_sub','ass.id','=','ass_cls_sub.assessment_id')
                ->where([
                    'ass_cls_sub.acc_link_sub_cls_id'   =>  $academic_link_subject->id,
                    'ass_cls_sub.section_id'    =>  $section_id,
                    'gr_period_id'  =>  $sinGP_id,
                    'assessment_category.id'    =>  $cat_id,
                    'assessment_category.status'    =>  "active",
                    'ass.status'    =>  "active",
                    'ass_cls_sub.status'    =>  "active",
                    'assessment_category.deleted_at'    =>  null,
                    'ass.deleted_at'    =>  null,
                    'ass_cls_sub.deleted_at'    =>  null,
                    'ass_cls_sub.grade_scale_type'  =>  "manual_entry"
                ])
                ->select('ass_cls_sub.assessment_id','ass.name','ass_cls_sub.weight','ass_cls_sub.id','ass_cls_sub.max_point','ass_cls_sub.pass_point')
                ->get();
            if(count($cat_link_ass_manual_entry)==0){

                $cat_link_ass   =   Category::join('assessments as ass','assessment_category.id','=','ass.assessment_category_id')
                    ->join('assessment_class_subject_links as ass_cls_sub','ass.id','=','ass_cls_sub.assessment_id')
                    ->where([
                        'ass_cls_sub.acc_link_sub_cls_id'   =>  $academic_link_subject->id,
                        'ass_cls_sub.section_id'    =>  $section_id,
                        'gr_period_id'  =>  $sinGP_id,
                        'assessment_category.id'    =>  $cat_id,
                        'assessment_category.status'    =>  "active",
                        'ass.status'    =>  "active",
                        'ass_cls_sub.status'    =>  "active",
                        'assessment_category.deleted_at'    =>  null,
                        'ass.deleted_at'    =>  null,
                        'ass_cls_sub.deleted_at'    =>  null,
                    ])
                    ->select('ass_cls_sub.assessment_id','ass.name','ass_cls_sub.weight','ass_cls_sub.id','ass_cls_sub.max_point','ass_cls_sub.pass_point')
                    ->get();
                $tot_weight =   0;
                $sub_total  =   0;
                $max_point  =   0;
                $tot_grade_value    =   0;
//            dd($cat_link_ass);
                foreach ($cat_link_ass as $ass_key=>$my_ass){
                    $std_grade  =   StudentAssessmentGradeValue::where([
                        'ass_cls_sub_lk_id' =>  $my_ass->id,
                        'student_id'    =>  $std_id
                    ])->first(['value']);
                    if ($std_grade){
                        $cat_link_ass[$ass_key]->value  =   $std_grade->value;

                        $sub_total  +=   (float)$std_grade->value   *   $my_ass->weight;
                        $tot_weight +=  $my_ass->weight;
//                    dd($my_ass,$sub_total,$my_ass->weight,$sub_total,$tot_weight);
                        $cat_total  +=  $my_ass->max_point  *   $my_ass->weight;

                        /*if($all_lk_assessment_sub>0) {
                            $cat_grade += round(((float)$std_grade->value* $my_ass->weight) / $all_lk_assessment_sub,2);
                            $cat_grade_tot += round(($my_ass->max_point* $my_ass->weight) / $all_lk_assessment_sub,2);
                        }*/
                        $cat_grade += round(((float)$std_grade->value* $my_ass->weight) / 100,2);
                        $cat_grade_tot += round(($my_ass->max_point* $my_ass->weight) / 100,2);


                        $assessment_weight      =   AssessmentClassSubjectLink::where([
                            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
                            'section_id'        =>  $section_id,
                            'gr_period_id'  =>  $sinGP_id,
                            'assessment_id' =>  $my_ass->assessment_id
                        ])->first(['weight','mul_index']);

                        if ($assessment_weight) {
                            $ass_percentage = $assessment_weight->weight;
                            if ($ass_percentage>0){
                                $max_point  +=  ($ass_percentage/100)*$my_ass->max_point* $assessment_weight->mul_index;
                                if (is_numeric($std_grade->value )) {
                                    $tot_grade_value += ($std_grade->value * $assessment_weight->mul_index) * ($assessment_weight->weight / 100);
                                }
                            }
                            /*if ($all_lk_assessment_sub>0) {
                                $ass_percentage = round(($assessment_weight->weight / $all_lk_assessment_sub) * 100, 2);
                                if ($ass_percentage>0){
                                    $max_point  +=  ($ass_percentage/100)*$my_ass->max_point;
                                    $tot_grade_value    +=   $std_grade->value ;
                                }
                            }
                            else if($all_lk_assessment_sub==0){
                                $tot_grade_value    += ($std_grade->value * $assessment_weight->mul_index);
                            }
                            else if($all_lk_assessment_sub==-1){
                                $tot_grade_value    =   -1;
                            }*/
                        }

                    }
                    else{
                        //dd('aa');
                        $cat_link_ass[$ass_key]->value  =   0;
                    }


                }
//            dd($sub_total,$tot_weight);
                if ($tot_weight>0) {
                    $sub_total /=   $tot_weight;
                    $cat_total /=   $tot_weight;
                    $cat_grade  =   ($cat_grade/$cat_grade_tot)*100;
                }
                else if($tot_weight==0){
                    $sub_total =   $tot_weight;
                }
                else if($tot_weight==-1){
                }
                else{

                }

                //dd($sub_total);
                /*$cat_per    =   round(($cat_link->weight/$all_cate_weight)*100,2) .'%';
                $cat_per_a    =   round(($cat_link->weight/$all_cate_weight)*100,2);*/
                $cat_per    =    $cat_link->weight .'%';
                $cat_per_a    =   $cat_link->weight;

                $grade_type =   $cat_link->grade_scale_type;
//                $grade_type =   $grade_setting->over_all_score_type;


                if ($max_point==0){
                    $max_point  =   1;
                }

//            $cat_contrib    =   $cat_link->weight;
//            $cat_contrib = round(($cat_per_a/$max_point) * ($cat_per_a),2);
                $cat_contrib = round(($tot_grade_value * $cat_link->weight) / 100);

                if ($grade_type=="actual"){
                    return [
                        round($sub_total),$cat_per,$cat_contrib,$tot_grade_value,$max_point,$cat_per_a,$cat_contrib
                    ];
                }
                elseif($grade_type=="percentage"){
                    //(secure/tot)*100
//                return $total+" / "+;
//                return 1;
                    return [
                        round($sub_total) ."[".round($cat_grade).'%]',$cat_per,$cat_contrib,$tot_grade_value,$max_point,$cat_per_a,$cat_contrib
                    ];
                }
                elseif($grade_type=="grade"){
                    $check_grade    =   GradeValue::where('min_value','<=', $cat_contrib)
                        ->where('max_value','>=', $cat_contrib)
                        ->where('grade_id','=', $cat_link->grade_scale_id)
                        ->first(['grade_point','grade_letter']);
                    if ($check_grade){
//                dd($checkDate);
                        return [
                            round($cat_contrib) ."[".$check_grade->grade_letter."]",$cat_per,$cat_contrib,$tot_grade_value,$max_point,$cat_per_a,$check_grade->grade_letter
                        ];
//                    return "<span color='$check_grade->hex_color_value'>$check_grade->grade_letter</span>";
                    }
                    else{
                        return [
                            "Z",$cat_per,$cat_contrib,$tot_grade_value,$max_point,$cat_per_a,'X'
                        ];
                    }
                }
                else{
                    return [
                        "X","X","X","X",'X','X','X'
                    ];
                }
                //return $sub_total;

            }
            else{
                return [
                    'X','X','X','X','X','X','X'
                ];
            }

        }
        else{
            return [
                'X',$cat_per,$cat_contrib,'X','X','X','X'
            ];
        }
    }

    public static function getAssTermGrade($section_id,$sub_id,$sinGP_id,$std_id,$gr_setup_id){
        $class_id   =   Section::findOrfail($section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $gp_link   =   GradePeriodClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'section_id'    =>  $section_id,
            'gr_period_id'  =>  $sinGP_id
        ])->first(['id','weight','grade_scale_type','decimal']);
        if ($gp_link) {
            $stdGpGV = StudentSubjectRemark::where([
                'link_sub_id' => $acc_lk_cls_sub_id->id,
                'gp_id'  =>  $sinGP_id,
                'std_id' => $std_id,
            ])->first();
            if ($stdGpGV) {
                $grade  =$stdGpGV->grade;
                if($gp_link->grade_scale_type=="percentage"||$gp_link->grade_scale_type=="actual_point"){
                    $grade  =   $stdGpGV->contribution;
                }
                return [
                    $stdGpGV->contribution."[".$stdGpGV->grade."]",0,$stdGpGV->contribution,0,$grade,$stdGpGV->total
//                    $stdGpGV->value . "[" . $stdGpGV->grade . "]", $stdGpGV->weight." %", $stdGpGV->contribution,$stdGpGV->total
                ];
            } else {
                return [
                    "N/A", "N/A", "N/A",'N/A','N/A','N/A'
                ];
            }
        }
        else {
            return [
                "", "", "","","",""
            ];
        }

        $class_id   =   Section::findOrfail($section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);

        //term start
        $all_grade_period_grade_setup   =   GradePeriod::where([
            'gr_setup_id'   =>  $gr_setup_id
        ])->get(['id','weight']);
        $tot_grade_value    =   0;
        foreach ($all_grade_period_grade_setup as $single){
            if (!GradePeriodClassSubjectLink::where([
                'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
                'section_id'            =>  $section_id,
                'gr_period_id'          =>  $single->id
            ])->exists()){
                $newGPweight    =   new GradePeriodClassSubjectLink();
                $newGPweight->acc_link_sub_cls_id   =   $acc_lk_cls_sub_id->id;
                $newGPweight->section_id            =   $section_id;
                $newGPweight->gr_period_id          =   $single->id;
                $newGPweight->weight                =   $single->weight;
                $newGPweight->save();
            }
        }
        //term end
        $all_lk_grade_period_sub =   GradePeriodClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'section_id'            =>  $section_id,
        ])
            ->sum('weight');
//        dd($all_lk_grade_period_sub);
        $grade_period_weight =   GradePeriodClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'section_id'            =>  $section_id,
            'gr_period_id'          =>  $sinGP_id
        ])->first();
        $period_percentage  =   "X";
        $term_contrib       =   "X";



        $grade_setting  =   GradeSetting::where([
            'gr_setup_id'   =>  $gr_setup_id,
            'acc_session_id'   =>  self::currentAcademicSessionId(),
            'status'    =>  "active"
        ])->first(['over_all_score_type','type_id']);
        $section    =   Section::findOrFail($section_id,['classid']);
        $academic_link_subject  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'  =>  $section->classid,
            'subject_id'    =>  $sub_id
        ])->first(['id']);
        $cat_link   =   AssessmentCategoryClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $academic_link_subject->id,
//            'ass_cat_id' =>  $cat_id,
            'section_id'    =>  $section_id,
            'gr_period_id'  =>  $sinGP_id
        ])->get(['id','weight','ass_cat_id as cat_id']);
        $cat_link_sum   =   AssessmentCategoryClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $academic_link_subject->id,
//            'ass_cat_id' =>  $cat_id,
            'section_id'    =>  $section_id,
            'gr_period_id'  =>  $sinGP_id
        ])->sum('weight');
//        dd($cat_link);
        $tot_weight = 0;
        $total = 0;
        $ass_total  =   0;
        $cat_total  =   0;
        foreach ($cat_link as $sin_cat) {
//            dd($sin_cat);
            $cat_link_ass = Category::join('assessments as ass', 'assessment_category.id', '=', 'ass.assessment_category_id')
                ->join('assessment_class_subject_links as ass_cls_sub', 'ass.id', '=', 'ass_cls_sub.assessment_id')
                ->where([
                    'ass_cls_sub.acc_link_sub_cls_id' => $academic_link_subject->id,
                    'ass_cls_sub.section_id' => $section_id,
                    'gr_period_id' => $sinGP_id,
                    'assessment_category.id'    =>  $sin_cat->cat_id,
                    'assessment_category.status' => "active",
                    'ass.status' => "active",
                    'ass_cls_sub.status' => "active",
                    'assessment_category.deleted_at' => null,
                    'ass.deleted_at' => null,
                    'ass_cls_sub.deleted_at' => null,
                ])
                ->select('ass_cls_sub.assessment_id', 'ass.name', 'ass_cls_sub.weight', 'ass_cls_sub.id','ass.max_point','ass.pass_point')
                ->get();
            $tot_weight +=  $sin_cat->weight;
            $tot_cat_weight = 0;
            $sub_total = 0;
            $cat_sub_total  =   0;
//            dd($cat_link_ass);
            $all_assessments    =   Assessment::where([
                'assessment_category_id'    =>  $sin_cat->cat_id
            ])->get(['id']);
            $all_lk_assessment_sub =   AssessmentClassSubjectLink::where([
                'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
                'section_id'        =>  $section_id,
                'gr_period_id'  =>  $sinGP_id,
            ])
                ->whereIn('assessment_id',$all_assessments)
                ->sum('weight');
            $max_point  =   0;
            $cat_contrib    =   0;
            foreach ($cat_link_ass as $ass_key => $my_ass) {
                $std_grade = StudentAssessmentGradeValue::where([
                    'ass_cls_sub_lk_id' => $my_ass->id,
                    'student_id' => $std_id
                ])->first(['value']);
                if ($std_grade) {
                    $cat_link_ass[$ass_key]->value = $std_grade->value;
                    //$tot_grade_value    +=  $std_grade->value;
                    $sub_total += (integer)$std_grade->value * $my_ass->weight;
                    $tot_cat_weight += $my_ass->weight;
//                    dd($my_ass,$sub_total,$my_ass->weight,$sub_total,$tot_weight);
                    $cat_sub_total  +=  $my_ass->max_point  *   $my_ass->weight;


                    $assessment_weight      =   AssessmentClassSubjectLink::where([
                        'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
                        'section_id'        =>  $section_id,
                        'gr_period_id'  =>  $sinGP_id,
                        'assessment_id' =>  $my_ass->assessment_id
                    ])->first(['weight','mul_index']);
                    if ($assessment_weight) {
                        $ass_percentage = $assessment_weight->weight;
                        if ($ass_percentage>0){
                            $max_point  +=  ($ass_percentage/100)*($my_ass->max_point * $assessment_weight->mul_index);
                            if (is_numeric($std_grade->value)) {
                                $tot_grade_value += ($std_grade->value  * $assessment_weight->mul_index)* ($assessment_weight->weight / 100);
                                $ass_contrib = round(($std_grade->value  * $assessment_weight->mul_index)* ($assessment_weight->weight / 100),2);
                                $cat_contrib += $ass_contrib;
//                                $cat_contrib = round(($std_grade->value  * $assessment_weight->mul_index)* ($assessment_weight->weight / 100),2);
//                                $cat_total += $cat_contrib;

                            }
                        }
                        /*if ($all_lk_assessment_sub>0) {
                            $ass_percentage = round(($assessment_weight->weight / $all_lk_assessment_sub) * 100, 2);
                            if ($ass_percentage>0){
                                $max_point  +=  ($ass_percentage/100)*$my_ass->max_point;
                                $tot_grade_value    +=   $std_grade->value;
                                $cat_contrib = round(($std_grade->value * $assessment_weight->weight) / $all_lk_assessment_sub,2);
                                $cat_total          +=  $cat_contrib;
                            }
                        }*/
                    }

                } else {
                    //dd('aa');
                    $cat_link_ass[$ass_key]->value = 0;
                }



            }
//            dd($sub_total,$tot_weight);
            if ($tot_cat_weight > 0) {
                /*$sub_total /= $tot_cat_weight;
//                $total  +=   $sub_total*(($sin_cat->weight/$cat_link_sum)*100);
                $total  +=   $sub_total;
                $cat_sub_total  /=  $tot_cat_weight;
                $cat_total +=   $cat_sub_total;*/
            }

            //cat 0
            $cat_weight      =   AssessmentCategoryClassSubjectLink::where([
                'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
                'section_id'        =>  $section_id,
                'gr_period_id'  =>  $sinGP_id,
                'ass_cat_id' =>  $sin_cat->cat_id
            ])->first(['weight']);

            if ($cat_weight) {
                $cat_contrib    =   $cat_contrib    *   ($cat_weight->weight/100);
                $cat_total += $cat_contrib;
                $total  +=   $cat_contrib;
                /*if ($cat_link_sum>0) {
                    $cat_percentage = round(($cat_weight->weight / $cat_link_sum) * 100,2);
                    if ($cat_percentage>0){
                        if ($max_point==0){
                            $max_point  =   1;
                        }
                        $cat_contrib = round(($cat_total/$max_point) * ($cat_percentage),2);

                        $sub_total /= $cat_link_sum;
                        $total  +=   $cat_contrib;
//                        $total  +=   $sub_total;
                        $cat_sub_total  /=  $cat_link_sum;
                        //$cat_total +=   $cat_sub_total;
                    }
                }*/
            }
            //cat 0

            //dd($sub_total);
        }
//        dd($tot_weight,$total);

        if ($tot_weight>0){
            if ($grade_period_weight){
                if ($grade_period_weight->weight>0){
                    $period_percentage  =   $grade_period_weight->weight."%";
                    $term_contrib = round(($total * $grade_period_weight->weight) / 100);
                }
                else{
                    $period_percentage  =   "100%";
                    $term_contrib = round($total);
                }
            }
            else{
                $period_percentage  =   "100%";
                $term_contrib = round($total);
            }
//            dd($total);
            $tot_grade_value    =   round($tot_grade_value);
            $grade_type =   $grade_period_weight->grade_scale_type;
            if ($grade_type=="actual"){
                return [
                    $term_contrib,$period_percentage,$term_contrib,$tot_grade_value,$period_percentage
                ];
            }
            elseif($grade_type=="percentage"){
                //(secure/tot)*100
                if ($cat_total>0) {
                    //$grade_value    =   round($total,2)."[".round(($total/$cat_total)*100,2)."%]";
                    return [
                        $term_contrib,$period_percentage,$term_contrib,$tot_grade_value,$term_contrib
                    ];
                }
                else{
                    return [
                        "X",$period_percentage,$term_contrib,$tot_grade_value,0
                    ];
                }
//                return $cat_total /=    $tot_weight;
            }
            elseif($grade_type=="grade"){
                if ($cat_total>0) {
                    $grade_value    =   ($total/$cat_total)*100;
                    $check_grade    =   GradeValue::where('min_value','<=', $term_contrib)
                        ->where('max_value','>=', $term_contrib)
                        ->where('grade_id','=', $grade_period_weight->grade_scale_id)
                        ->first(['grade_point','grade_letter']);
                    if ($check_grade){
//                dd($checkDate);
                        return [
                            round($term_contrib)."[".$check_grade->grade_letter."]",$period_percentage,$term_contrib,$tot_grade_value,$check_grade->grade_letter
                        ];
//                    return "<span color='$check_grade->hex_color_value'>$check_grade->grade_letter</span>";
                    }
                    else{
                        return [
                            "X4",$period_percentage,$term_contrib,$tot_grade_value,'X11'
                        ];
                    }
                }
                else{
                    return [
                        "X",$period_percentage,$term_contrib,$tot_grade_value,'X2'
                    ];
                }

            }
            else{
                return [
                    "X","X","X","X"
                ];
            }
//            $total  /=  $tot_weight;
        }
        else if ($tot_weight==0){
            if ($grade_period_weight){
                if ($grade_period_weight->weight==0&&$all_lk_grade_period_sub==0){
                    $period_percentage  =   "100%";
                    $term_contrib = round(($total));
                }
            }

            $grade_type =   $grade_period_weight->grade_scale_type;
            if ($grade_type=="actual"){
                return [
                    round($total),$period_percentage,$term_contrib,$tot_grade_value,$period_percentage
                ];
            }
            elseif($grade_type=="percentage"){
                //(secure/tot)*100
                if ($cat_total>0) {
                    $grade_value    =   round($total)."[".round(($total/$cat_total)*100)."%]";
                    return [
                        $grade_value,$period_percentage,$term_contrib,$tot_grade_value,$period_percentage
                    ];
                }
                else{
                    return [
                        "X",$period_percentage,$term_contrib,$tot_grade_value,0
                    ];
                }
//                return $cat_total /=    $tot_weight;
            }
            elseif($grade_type=="grade"){
                if ($cat_total>0) {
                    $grade_value    =   ($total/$cat_total)*100;
                    $check_grade    =   GradeValue::where('min_value','<=', $tot_grade_value)
                        ->where('max_value','>=', $tot_grade_value)
                        ->where('grade_id','=', $grade_setting->grade_scale_id)
                        ->first(['grade_point','grade_letter']);
                    if ($check_grade){
//                dd($checkDate);
                        return [
                            round($total)."[".$check_grade->grade_letter."]",$period_percentage,$term_contrib,$tot_grade_value,$check_grade->grade_letter
                        ];
//                    return "<span color='$check_grade->hex_color_value'>$check_grade->grade_letter</span>";
                    }
                    else{
                        return [
                            "X",$period_percentage,$term_contrib,$tot_grade_value,0
                        ];
                    }
                }
                else{
                    return [
                        "X",$period_percentage,$term_contrib,$tot_grade_value,0
                    ];
                }

            }
            else{
                return [
                    "X","X","X","X",0
                ];
            }
        }
        else if ($tot_weight==-1){

        }
        else{
            return [
                "X",$period_percentage,$term_contrib,$tot_grade_value,0
            ];
        }
    }

    public static function getEmptyMessage(){
        $abi_random_message =   EmptyTableMessage::inRandomOrder()->first();
        $message    =   "sample message";
        $image      =   "sample image";
        if ($abi_random_message<>null){
            $message    =   $abi_random_message->message;
            $image      =   asset("storage/Settings/empty_message/$abi_random_message->empty_image");
        }
        return view('settings.empty_message',[
            'message'    =>  $message,
            'image'    =>  $image,
        ]);
    }

    public static function checkOnline($id){
        $check_online   =   OnlineStatus::where([
            'login_id'  =>  $id
        ])->first();
        if ($check_online){
            $check_online->device   =   "laravel";
            $check_online->updated_at   =   Carbon::now();
            $check_online->update();
        }
        else{
            $newOnline  =   new OnlineStatus();
//            dd($id);
            $newOnline->login_id    =   $id;
            $newOnline->device   =   "laravel";
            $newOnline->save();
        }
    }

    public static function checkTermAssessment(){

    }

    public static function classStudent($cid){
        $sessionClsSection  =   Section::join('session_sections as ss','sections.id','=','ss.section_id')
                                ->where([
                                    'ss.acc_session_id'    =>  self::currentAcademicSessionId(),
                                    'sections.classid'      =>  $cid
                                ])
                                ->get(['section_id']);
        $total_std  =   0;
        foreach ($sessionClsSection as $section){
            $sectionStudentsCount   =   DB::table('academic_student_sessions as ass')
                                        ->join('admitted_students as adStd','ass.id','=','adStd.session_id')
                                        ->where([
                                            'ass.session_id'    =>  self::currentAcademicSessionId(),
                                            'ass.section_id'    =>  $section->section_id
                                        ])
                                        ->count();
            $total_std  +=    $sectionStudentsCount;
        }

        //dd($sessionClsSection,$total_std);
        return $total_std;
    }

    public static function classAssessmentCount($cid){
        $sessionClsSection  =   Section::join('session_sections as ss','sections.id','=','ss.section_id')
            ->where([
                'ss.acc_session_id'    =>  self::currentAcademicSessionId(),
                'sections.classid'      =>  $cid
            ])
            ->get(['section_id']);
        $total_ass  =   0;
        foreach ($sessionClsSection as $section){
            $assessmentCount    =   /*DB::table('assessments as ass')*/
                                    Assessment::join('assessment_class_subject_links as acsl','assessments.id','=','acsl.assessment_id')
                                    ->join('academic_link_subject_classes as alsc','alsc.id','=','acsl.acc_link_sub_cls_id')
                                    ->where([
                                        'acsl.section_id'    =>  $section->section_id,
                                        'assessments.exam_type'     =>  'sitting'
                                    ])
                                    ->distinct('assessments.name')
                                    ->get(['assessments.name'])->count();
//            dd($assessmentCount);
            $total_ass  +=    $assessmentCount;
        }
        return $total_ass;
    }

    public static function checkElectiveMilAllocated($stdId,$subId,$secId){
        if (ElectiveSubjectsAllocation::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'student_id'    =>  $stdId,
            'subject_id'    =>  $subId,
            'section_id'    =>  $secId
        ])->exists()){
//            dd($stdId,$subId,$secId);
            return true;
        }
        return false;
    }

    public static function getCountTotalBook($bid,$bsid){
        $book_stock_history =   BookStockHistory::where([
            'book_stock_id' =>  $bsid
        ])->get(['bsh_id']);
     //   dd($book_stock_history);
       /* $aaaaa = BookCopy::where([
            'book_id'   => $bid,
        ])
            ->whereIn('bsh_id',$book_stock_history)
            ->count();
        */
        return BookCopy::where([
            'book_id'   => $bid,
        ])
            ->whereIn('bsh_id',$book_stock_history)
            ->count();

    }

    public  static function getWeeklyOff($type_id, $day)
    {
//        dd($type_id,$day);
        $weeklyOff = DB::table('weekly_offs')->where([
            'type'  =>  'class',
            'type_id'=> $type_id,
            'day'=> $day,
        ])->exists();
//        dd($weeklyOff);

        return $weeklyOff;

    }

    public  static function getIntimeOuttime($type,$type_id, $day)
    {
//        dd($type_id,$day);
        $intimeOuttime= DB::table('institute_timings')->where([
            'type'  =>  $type,
            'type_id'=> $type_id,
            'day'=> $day,
        ])->exists();
//        dd($weeklyOff);

        return $intimeOuttime;

    }

    public static function getRfid($rfid)
    {
       $rfid_user   =   MapRFIDUser::where([
               "status" => "active"
           ])
           ->where('RFID',$rfid)
           ->orWhere('RFID_2',$rfid)
           ->first(['id','RFID','user_type','user_type_id','RFID_2']);
//       dd($rfid_user);
       if ($rfid_user) {
           $user_detail = self::getUserDetail($rfid_user->user_type, $rfid_user->user_type_id);
           return $user_detail." (".$rfid_user->user_type.")";
       }
       return null;
    }

    public static function getAssign($unique_id,$badge_id)

    {
        $bad_id    =   Hashids::decode($badge_id)[0];
       // dd($tid);
       // dd($unique_id,$badge_id);
        $login = DB::table('logins')
            ->where([
                'unique_id' => $unique_id
            ])->first();

        if (BadgesAssign::where([
            'user_id'=> $login->id,
            'badge_id'=> $bad_id,
        ])->exists()) {

            return true;
        }
        else{
            return false;
        }
    }

    public static function getGrandTotal($grand,$gr_setup_id){
//        dd($grand,$gr_setup_id);
        $grade_setting  =   GradeSetting::where([
            'gr_setup_id'   =>  $gr_setup_id,
            'acc_session_id'   =>  self::currentAcademicSessionId(),
            'status'    =>  "active"
        ])->first(['over_all_score_type','type_id']);
        $grade_type =   $grade_setting->over_all_score_type;
        if ($grade_type=="actual"){
            return [
                $grand
            ];
        }
        elseif($grade_type=="percentage"){
            return [
                ($grand)."%"
            ];

        }
        elseif($grade_type=="grade") {

            $check_grade = GradeValue::where('min_value', '<=', $grand)
                ->where('max_value', '>=', $grand)
                ->where('grade_id', '=', $grade_setting->type_id)
                ->first(['grade_point', 'grade_letter']);
            if ($check_grade) {
                return [
                    $check_grade->grade_point."[".$check_grade->grade_letter."]"
                ];
            } else {
                return [
                    "X[X]"
                ];
            }
        }

    }

    public static function getTermDetails($section_id,$sub_id,$sinGP_id,$gr_setup_id,$mark_secured){
        $class_id   =   Section::findOrfail($section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $term_link_ass_manual_entry   =   Category::join('assessments as ass','assessment_category.id','=','ass.assessment_category_id')
            ->join('assessment_class_subject_links as ass_cls_sub','ass.id','=','ass_cls_sub.assessment_id')
            ->where([
                'ass_cls_sub.acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
                'ass_cls_sub.section_id'    =>  $section_id,
                'gr_period_id'  =>  $sinGP_id,
                'assessment_category.status'    =>  "active",
                'ass.status'    =>  "active",
                'ass_cls_sub.status'    =>  "active",
                'assessment_category.deleted_at'    =>  null,
                'ass.deleted_at'    =>  null,
                'ass_cls_sub.deleted_at'    =>  null,
                'ass_cls_sub.grade_scale_type'  =>  "manual_entry"
            ])
            ->select('ass_cls_sub.assessment_id','ass.name','ass_cls_sub.weight','ass_cls_sub.id','ass_cls_sub.max_point','ass_cls_sub.pass_point')
            ->get();
        if(count($term_link_ass_manual_entry)==0) {


            $grade_period_weight = GradePeriodClassSubjectLink::where([
                'acc_link_sub_cls_id' => $acc_lk_cls_sub_id->id,
                'section_id' => $section_id,
                'gr_period_id' => $sinGP_id
            ])->first();
            if ($grade_period_weight) {
                if ($grade_period_weight->weight > 0) {
                    $period_percentage = $grade_period_weight->weight . "%";
                    $period_percentage_a = $grade_period_weight->weight;
                } else {
                    $period_percentage = "100%";
                    $period_percentage_a = 100;
                }
            } else {
                $period_percentage = "100%";
                $period_percentage_a = 100;
            }
            $grade_setting = GradeSetting::where([
                'gr_setup_id' => $gr_setup_id,
                'acc_session_id' => self::currentAcademicSessionId(),
                'status' => "active"
            ])->first(['over_all_score_type', 'type_id']);
            $grade_type = $grade_setting->over_all_score_type;
            $term_contrib_a = 'X';
            if ($grade_type == "actual") {
                $term_contrib = $mark_secured;
                $term_contrib_a = $mark_secured;
            } elseif ($grade_type == "percentage") {
                $term_contrib = ($mark_secured * $period_percentage_a) / 100;
                $term_contrib_a = $mark_secured;
            } elseif ($grade_type == "grade") {
                $term_contrib = ($mark_secured * $period_percentage_a) / 100;
                $check_grade = GradeValue::where('min_value', '<=', $term_contrib)
                    ->where('max_value', '>=', $term_contrib)
                    ->where('grade_id', '=', $grade_setting->type_id)
                    ->first(['grade_point', 'grade_letter']);
                if ($check_grade) {
                    $term_contrib = $check_grade->grade_point . "[" . $check_grade->grade_letter . "]";
                    $term_contrib_a = $mark_secured;
                } else {
                    $term_contrib = "X";
                }
            } else {
                $term_contrib = "X";
            }

            return [
                $period_percentage, $term_contrib, $term_contrib_a
            ];
        }
        else{
            return [
                "X", "X", "X"
            ];
        }
    }

    public static function getAttendanceDetail($user_type,$id,$type,$type_id=null,$date){
        if($user_type=='student'){
            if($type=='day'){
                /*studentattendance query(date,student_id,)join attendance status*/

                $status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
                    ->where([
                        'student_attendances.student_id'  => $id,
                        'student_attendances.attendance_date'  => $date
                    ])
                    ->select('attendance_statuses.status_code')
                    ->get();
               // dd($status);
                return  $status;
            }

            elseif($type=='subject'){
              //  dd('gggg');
              /*  section_id date subjecct_id get  id of  section_time table
                day_period_id  studentattendance query(date,student_id,)join attendance status
                return  statuscode;*/
                $subject = SectionTimeTable::join('student_attendances','student_attendances.day_period_id','section_time_tables.id')->select('section_time_tables.id','section_time_tables.section_id','section_time_tables.subject_id')->first();
               // dd($subject->id);

                    $status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
                        ->where([
                            'student_attendances.student_id'  => $id,
                            'student_attendances.attendance_date'  => $date,
                            'student_attendances.day_period_id'  => $subject->id,
                        ])
                        ->select('attendance_statuses.status_code')
                        ->get();

             //   dd($status);
                return  $status;
            }
            }
        elseif($user_type=='teacher'){
        $status = AttendanceStatus::join('teacher_attendances','teacher_attendances.attendance_status_id','attendance_statuses.id')
            ->where([
                'teacher_attendances.teacher_id'  => $id,
                'teacher_attendances.attendance_date'  => $date
            ])
            ->select('attendance_statuses.status_name')
            ->get();

        // dd($status);
        return  $status;
        }
        elseif($user_type=='staff'){
        $status = AttendanceStatus::join('staff_attendances','staff_attendances.attendance_status_id','attendance_statuses.id')
            ->where([
                'staff_attendances.staff_id'  => $id,
                'staff_attendances.attendance_date'  => $date
            ])
            ->select('attendance_statuses.status_code')
            ->get();
        // dd($status);
        return  $status;
        }
    }

    public static function getLateFeesDetails($inv_id){
        $check  =   LateFeeInvoice::where([
            'invoice_id'    =>  $inv_id
        ])->first();
        $amt    =   null;
        if($check){
            try {
               /* $inv = FinanceInvoice::findOrFail($check->fine_invoice_id, ['tot_amount']);*/
                $inv = FinanceInvoiceItem::where([
                    'invoice_id'    =>  $check->fine_invoice_id,
                    'item_name'    =>  "Late Fine"
                ])->first();
      //          $amt = $inv->tot_amount;
                $amt = $inv->original_tot;
            }
            catch(\Exception $e){
                return $amt;
            }
        }
        return $amt;
    }

    public static function walletDetails($user_id){
        $checkWallet    =   Wallet::where('login_id',$user_id)->first();
        if ($checkWallet){
            $credit =   self::walletCredit($checkWallet->id);
            $debit =   self::walletDebit($checkWallet->id);
//            dd($credit,$debit);
            $amt_avl    =   $credit - $debit;
            return $amt_avl;
        }
        else{
            return -1;
        }
    }

    public static function walletCredit($wId){
        $credits    =   WalletCredit::where([
            'wallet_id' =>  $wId,
            'deleted_date'  =>  null
        ])->sum('amount');
        return $credits;
    }

    public static function walletDebit($wId){
        $debits    =   WalletDebit::where([
            'wallet_id' =>  $wId,
            'deleted_date'  =>  null
        ])->sum('amount');
        return $debits;
    }

    public static function walletCreditStatement($wId){
        $credits    =   WalletCredit::where([
            'wallet_id' =>  $wId,
        ])->get(['amount','transaction_type as type','transaction_id','added_date as date','deleted_date']);
        return $credits;
    }

    public static function walletDebitStatement($wId){
        $debits    =   WalletDebit::where([
            'wallet_id' =>  $wId,
        ])->get(['amount','used_for_type as type','transaction_id','used_date as date','deleted_date']);
        return $debits;
    }

    /*public static function studentVariable($tempId, $stuId){
        $template = CustomSMSTemplate::where([
            'id' => $tempId
        ])->first();
        // $TemplateVariable = explode(" ",$template->template);

        $Template = preg_match_all('#\[(.*?)\]#', $template->template, $match);
        //dd($match[1]);
        $match = $match[1];

        $studentDetail = self::singleUserDetail($stuId, 'student');

        foreach ($match as $key=>$val){
            $value = $studentDetail[$val];
            //dd(strpos($template->template, $val) );

            $replace_message = str_replace($val, $value, $template->template);
            $match[$key]->message=$replace_message;
        }
        //dd($match);
        return $match;


    }*/


    public static function categoryName($catId){
        $category = UserType::where(['id' => $catId])->first();

        return $category->category_type;
    }

    public static function getCarryDetail($carry_type,$carry_type_id){
        try {
            if ($carry_type == 'ass') {
                $ass_id = AssessmentClassSubjectLink::findOrFail($carry_type_id, ['assessment_id','gr_period_id','acc_link_sub_cls_id','section_id']);
                $assessment = Assessment::findOrFail($ass_id->assessment_id, ['name']);
                $gp = GradePeriod::findOrFail($ass_id->gr_period_id, ['name']);
                $acc_cls_sub_lk =   AcademicLinkSubjectClass::findOrFail($ass_id->acc_link_sub_cls_id);
                $sub    =   Subject::findOrFail($acc_cls_sub_lk->subject_id);
                $sec    =   Section::findOrFail($ass_id->section_id);
                return $assessment->name.'['.$gp->name."]($sub->name)($sec->code)";
            } elseif ($carry_type == "cat") {
                $cat_id = AssessmentCategoryClassSubjectLink::findOrFail($carry_type_id, ['ass_cat_id','gr_period_id','acc_link_sub_cls_id','section_id']);
                $gp = GradePeriod::findOrFail($cat_id->gr_period_id, ['name']);
                $category = Category::findOrFail($cat_id->ass_cat_id, ['name']);
                $acc_cls_sub_lk =   AcademicLinkSubjectClass::findOrFail($cat_id->acc_link_sub_cls_id);
                $sub    =   Subject::findOrFail($acc_cls_sub_lk->subject_id);
                $sec    =   Section::findOrFail($cat_id->section_id);
                return $category->name.'['.$gp->name."]($sub->name)($sec->code)";
            } elseif ($carry_type == "gp") {
                $gp_id = GradePeriodClassSubjectLink::findOrFail($carry_type_id, ['gr_period_id','acc_link_sub_cls_id','section_id']);
                $gp = GradePeriod::findOrFail($gp_id->gr_period_id, ['name']);
                $acc_cls_sub_lk =   AcademicLinkSubjectClass::findOrFail($gp_id->acc_link_sub_cls_id);
                $sub    =   Subject::findOrFail($acc_cls_sub_lk->subject_id);
                $sec    =   Section::findOrFail($gp_id->section_id);
                return $gp->name."($sub->name)($sec->code)";
            }
            else{
                return "Unknown";
            }
        }
        catch (\Exception $e){
            return $e->getMessage();
        }
    }

    public static function getAttendanceStatus($user_type,$user_id,$date){
        if($user_type=='teacher'){
            $holiday = Holiday::where(['date' => $date])->first();
            $status = AttendanceStatus::join('teacher_attendances','teacher_attendances.attendance_status_id','attendance_statuses.id')
                ->where([
                    'teacher_attendances.teacher_id'  => $user_id,
                    'teacher_attendances.attendance_date'  => $date,
                ])
                ->select('attendance_statuses.status_code')
                ->first();
           if($status!==null){
               return  $status->status_code;
           }
           elseif($holiday){
               return  'H';
           }
           elseif(Carbon::parse($date)->format('l') == "Sunday"){
               return  'H';
           }
           else{
               return 'N/A';
           }

        }
        elseif($user_type=='staff'){
            $holiday = Holiday::where(['date' => $date])->first();
            $status = AttendanceStatus::join('staff_attendances','staff_attendances.attendance_status_id','attendance_statuses.id')
                ->where([
                    'staff_attendances.staff_id'  => $user_id,
                    'staff_attendances.attendance_date'  => $date,
                ])
                ->select('attendance_statuses.status_code')
                ->first();
           if($status!==null){
               return  $status->status_code;
           }
           elseif($holiday){
               return  'H';
           }
           elseif(Carbon::parse($date)->format('l') == "Sunday"){
               return  'H';
           }
           else{
               return 'N/A';
           }

        }
        elseif($user_type=='student'){
            $holiday = Holiday::where(['date' => $date])->first();
            $status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
                ->where([
                    'student_attendances.student_id'  => $user_id,
                    'student_attendances.attendance_date'  => $date,
                ])
                ->select('attendance_statuses.status_code')
                ->first();
           if($status!==null){
               return  $status->status_code;
           }
           elseif($holiday){
               return  'H';
           }
           elseif(Carbon::parse($date)->format('l') == "Sunday"){
               return  'H';
           }
           else{
               return 'N/A';
           }

        }

        }

    public static function getAssessmentGradeStatus($section_id,$sub_id,$ass_id,$sinGP_id){

        $section    =   Section::findOrFail($section_id,['classid']);
        $academic_link_subject  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'  =>  $section->classid,
            'subject_id'    =>  $sub_id
        ])->first(['id']);
        if($academic_link_subject){
            $ass_link   =   AssessmentClassSubjectLink::where([
                'acc_link_sub_cls_id'   =>  $academic_link_subject->id,
                'assessment_id' =>  $ass_id,
                'section_id'    =>  $section_id,
                'gr_period_id'  =>  $sinGP_id
            ])->first(['id','mul_index','grade_scale_type','published_by']);

            if($ass_link !== null){
                $ass_link_status =  AssessmentLinkStatus::where(['ass_link_id'  => $ass_link->id])
                    ->latest()
                    ->limit(1)
                    ->first();

                $Studentcount = StudentAssessmentGradeValue::where(['ass_cls_sub_lk_id' => $ass_link->id])->count();

                if($ass_link_status !== null){
                    if($ass_link->published_by !== null){
                        return "Published";
                    }
                    else{
                        if($ass_link_status->status == "opened"){
                            return "Re-opened";
                        }
                        else{
                            return $ass_link_status->status ;
                        }
                    }
                }
                else{
                    return "Open";
                }
            }
            else{
                return "N/A";
            }
        }

    }

    public static function getAssessmentGradeStatusStudentCount($section_id,$sub_id,$ass_id,$sinGP_id){

        $section    =   Section::findOrFail($section_id,['classid']);
        $academic_link_subject  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'  =>  $section->classid,
            'subject_id'    =>  $sub_id
        ])->first(['id']);
        if($academic_link_subject) {
            $ass_link = AssessmentClassSubjectLink::where([
                'acc_link_sub_cls_id' => $academic_link_subject->id,
                'assessment_id' => $ass_id,
                'section_id' => $section_id,
                'gr_period_id' => $sinGP_id
            ])->first(['id', 'mul_index', 'grade_scale_type', 'published_by']);

            $Subjects = Subject::where([
                'id' => $sub_id
            ])->first(['subject_type']);

            $Core_Students = AcademicStudentSession::join('logins','logins.user_id', 'academic_student_sessions.student_id')
                ->where([
                'academic_student_sessions.section_id' => $section_id,
                'academic_student_sessions.session_id' => self::currentSessionId(),
                'logins.user_type' => "student",
                'logins.status' => "active",
                'logins.deleted_at' => null,
                'academic_student_sessions.deleted_at' => null,
            ])->count();
            $Elective_Students = ElectiveSubjectsAllocation::join('logins','logins.user_id', 'elective_subjects_allocations.student_id')
                ->where([
                    'elective_subjects_allocations.section_id' => $section_id,
                    'elective_subjects_allocations.subject_id' => $sub_id,
                    'elective_subjects_allocations.acc_session_id' => self::currentSessionId(),
                    'logins.user_type' => "student",
                    'logins.status' => "active",
                    'logins.deleted_at'        =>  null,
                    'elective_subjects_allocations.deleted_at'        =>  null,
            ])->count();
         //    dd($section_id,$sub_id);

            if ($ass_link !== null) {
                $ass_link_status = AssessmentLinkStatus::where(['ass_link_id' => $ass_link->id])
                    ->latest()
                    ->limit(1)
                    ->first();

                $Studentcount = StudentAssessmentGradeValue::where(['ass_cls_sub_lk_id' => $ass_link->id])->count();


                if ($Subjects->subject_type == "Core") {
                    return '[' . $Studentcount . '/' . $Core_Students . ']';
                } else {
                    return '[' . $Studentcount . '/' . $Elective_Students . ']';
                }


            }
        }
    }

    public static function getStdSubRemark($gp_id,$class_id,$subject_id,$student_id){
        $subLink    =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentSessionId(),
            'class_id'          =>  $class_id,
            'subject_id'          =>  $subject_id,
        ])->first();
        if($subLink){
            $check  =   StudentSubjectRemark::where([
                'link_sub_id'   =>  $subLink->id,
                'gp_id'         =>  $gp_id,
                'std_id'        =>  $student_id
            ])->first(['comment','contribution','position']);
            if ($check){
                return [
                    $check->comment,$check->contribution,$check->position
                ];
            }
            else{
                return [
                    '','',''
                ];
            }
        }

    }

    public static function checkSectionSkill($sec_id,$skill_id,$gp_id){
//        dd($sec_id,$skill_id,$gp_id);
        if (SkillSection::where([
            'acc_sess_id' => self::currentSessionId(),
            'section_id' => $sec_id,
            'skill_id' => $skill_id,
            'gp_id' => $gp_id
        ])->exists()) {
            return  true;
        }
        return false;
    }

    public static function getSectionGpValues($gp_id,$section_id){
        $checkGpValues  =   SectionGpResult::where([
            'acc_sess_id'   =>  self::currentSessionId(),
            'gp_id' =>  $gp_id,
            'section_id'    =>  $section_id
        ])->first();
        if($checkGpValues){
            return [$checkGpValues->lowest_grade,$checkGpValues->highest_grade,$checkGpValues->avg_grade];
        }
        else{
            return ['','',''];
        }
    }

    public static function checkSubGpDetail($sec_id,$gp_id,$sub_id){
        $section    =   Section::findOrFail($sec_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentSessionId(),
            'class_id'          =>  $section->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $gp_link   =   GradePeriodClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'section_id'    =>  $sec_id,
            'gr_period_id'  =>  $gp_id
        ])->first(['id','overall_count']);
        if (!$gp_link){
            $aa =   (object)['overall_count' =>   0];
//            dd($aa);
            return $aa;
        }
        return $gp_link;

    }

    public static function checkStdSkill($ele_id,$std_id,$skSecId){
        $skillStd   =   SkillStudent::where([
            'std_id'    =>  $std_id,
            'ele_id'    =>  $ele_id,
            'skill_section_id'    =>  $skSecId
        ])->first();
        if ($skillStd){
            return [
                $skillStd->result,$skillStd->result_grade,$skillStd->comment,$skillStd->abs
            ];
        }
        return  ['','','','',''];
    }

    public static function attendanceAndClsTeacher($gp_id,$std_id,$sec_id){

        $stdAtt =   StudentGpAttendance::where([
            'acc_sess_id'   =>  self::currentSessionId(),
            'gp_id' =>  $gp_id,
            'std_id'    =>  $std_id
        ])->first();
        $data   =   ['','','','','','','','','','',''];
        if ($stdAtt){
            $data[0]    =   $stdAtt->present_days;
            $data[1]    =   $stdAtt->present_percentage;
            $data[2]    =   $stdAtt->comment;
        }
        $stdResult  =   StudentGpResult::where([
            'acc_sess_id'   =>  self::currentSessionId(),
            'gp_id' =>  $gp_id,
            'std_id'    =>  $std_id,
            'section_id'    =>  $sec_id
        ])->first();
        if($stdResult){
            $data[3]    =   $stdResult->cls_teacher_remark;
            $data[4]    =   $stdResult->status;
            $data[5]    =   $stdResult->result_remark;
            $data[6]    =   $stdResult->status;
            $data[7]    =   $stdResult->personality;
            $data[8]    =   asset("/storage/transcripts/".$stdResult->url);
            $data[9]    =   $stdResult->publish;
            $data[10]   =   $stdResult->contribution;
            if ($stdResult->s3_url<>null){
                $data[8]    =   $stdResult->s3_url;
            }
        }
       // dd($data);
        return $data;
    }

    public static function checkElectiveMil($sec_id,$sub_id,$std_id){
        if (ElectiveSubjectsAllocation::where([
            'acc_session_id'    =>  self::currentSessionId(),
            'student_id'        =>  $std_id,
            'subject_id'        =>  $sub_id,
            'section_id'        =>  $sec_id
        ])->exists()){
            return true;
        }
        return false;

    }

    public static function ClassSectionsPaidUnpaid($fees_id,$std_id){
        if (FinanceInvoice::where(['fees_id' => $fees_id, 'type_id' => $std_id])->exists()){
           $FinanceInvoice = FinanceInvoice::where(['fees_id' => $fees_id, 'type_id' => $std_id])->first();
            $amount = $FinanceInvoice->tot_amount - $FinanceInvoice->tot_paid_amount;
            if($FinanceInvoice->tot_amount == $FinanceInvoice->tot_paid_amount){
                return[
                    "Paid", "$amount"
                ];
            }
            elseif ($FinanceInvoice->tot_paid_amount == 0){
                return[
                    "Unpaid", "$amount"
                ];
            }
            else{
                return[
                    "Partially Paid", "$amount"
                ];
               // return "Partially Paid".' '."[$FinanceInvoice->tot_paid_amount]";
            }
        }
        else{
            return[
                "N/A", "N/A"
            ];
        }
    }

    public static function getGradeValue($gp_id,$val){
//        dd($gp_id->id,$val);
        $grade_setup_id =   GradePeriod::findOrFail($gp_id->id);
        $grade_setting  =   GradeSetting::where([
            'gr_setup_id'   =>  $grade_setup_id->gr_setup_id
        ])->first();
//        dd($grade_setting->type_id);
        if ($grade_setting->over_all_score_type=="grade"){
            $result =   "N/A";
            $findGradeValues = GradeValue::where('grade_id', $grade_setting->type_id)->orderBy('min_value', "ASC")->get();
//                            dd($findGradeValues);
            foreach ($findGradeValues as $key => $singleGradeValue) {
//                dd($val);
                if (($val >= $singleGradeValue->min_value) && ($val <= $singleGradeValue->max_value)) {
                    $result = $singleGradeValue->grade_letter;

                }
            }
       //     dd($result);
            return $result;
        }
        else{
            return $val;
        }

    }

    public static function subjectGPStatus($sec_id,$sub_id,$gp_id){
        $section    =   Section::findOrFail($sec_id,['classid']);
        $acc_lk_cls_sub =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentSessionId(),
            'class_id'  =>  $section->classid,
            'subject_id'    =>  $sub_id,
        ])->first(['id']);
       // dd($acc_lk_cls_sub);
        if($acc_lk_cls_sub){
            $ass_cls_sub_lk =   AssessmentClassSubjectLink::where([
                'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub->id,
                'section_id'    =>  $sec_id,
                'gr_period_id'    =>  $gp_id
            ])->get(['id']);
            $status =   1;
            foreach ($ass_cls_sub_lk as $ass){
                $checkStatus    =   AssessmentLinkStatus::where([
                    'ass_link_id'   =>  $ass->id
                ])->latest()->first();
                if ($checkStatus){
                    if ($checkStatus->status=="opened"){
                        $status =   0;
                    }
                }
                else{
                    $status =   0;
                }
            }
            return $status;
        }
    }

    public static function stdGpResult($sec_id,$gp_id,$std_id){
        $stdGpResult    =   StudentGpResult::where([
            'acc_sess_id'   =>  self::currentSessionId(),
            'gp_id' =>  $gp_id,
            'std_id' =>  $std_id,
            'section_id' =>  $sec_id,
        ])->first();
        if ($stdGpResult){
            return[
                $stdGpResult->total,$stdGpResult->total_secured,$stdGpResult->contribution,$stdGpResult->position,$stdGpResult->grade
            ];
        }
        else{
            return[
                'N/A','N/A','N/A','N/A','N/A'
            ];
        }

    }

    public static function checkAdmit($examName){
        $cusTem     =   CustomTemplate::where([
            'session_id'    =>  self::currentSessionId(),
            'name'      =>  $examName
        ])->first();
        if($cusTem){
            $type   =   'new';
            if ($cusTem->json_name<>null){
                $type   =   'edit';
            }
            else{
                $type   =   'new';
            }
            return [
                1,$type,$cusTem->id,$cusTem->width,$cusTem->height
            ];
        }
        else{
            return [
                0,'null'
            ]
            ;
        }

    }

    public static function checkStdInvoice($std,$gp_name){
//        dd($std,$gp_name);
        $exam_plan  =   ExamPlanGradePeriod::where([
            'exam_plan_id'  =>  $gp_name
        ])->first(['grade_period_id as id']);
//        dd($gp);
        if ($exam_plan){
            $status =   "paid";
            $gp =   GradePeriod::where([
                'id'  =>  $exam_plan->id
            ])->first();
            if($gp) {
                if ($gp->validation == 1) {
                    $fees = GradePeriodFee::where([
                        'gp_id' => $gp->id
                    ])->get();
//                    dd($fees, $std);
                    foreach ($fees as $fee) {
                        $invoice = FinanceInvoice::where([
                            'fees_id' => $fee->fees_id,
                            'type' => "student",
                            'type_id' => $std,
                        ])->first(['tot_amount', 'tot_paid_amount']);
                        if ($invoice) {
//                    dd($invoice);
                            if ($invoice->tot_amount > $invoice->tot_paid_amount) {
                                $status = "pending";
                            }
                        }
                    }
                }
            }
            else{
                $status =   "GP not found";
            }
        }
        else{
            $status =   "GP & exam name mismatch";
        }
        return $status;
    }

    public static function checkStdInvoiceGp($std,$gp_id){
//        dd($std,$gp_name);

        $status =   "paid";
        $gp =   GradePeriod::where([
            'id'  =>  $gp_id
        ])->first();
        if($gp) {
            if ($gp->validation == 1) {
                $fees = GradePeriodFee::where([
                    'gp_id' => $gp->id
                ])->get();
//                    dd($fees, $std);
                foreach ($fees as $fee) {
                    $invoice = FinanceInvoice::where([
                        'fees_id' => $fee->fees_id,
                        'type' => "student",
                        'type_id' => $std,
                    ])->first(['tot_amount', 'tot_paid_amount']);
                    if ($invoice) {
//                    dd($invoice);
                        if ($invoice->tot_amount > $invoice->tot_paid_amount) {
                            $status = "pending";
                        }
                    }
                }
            }
        }
        else{
            $status =   "GP not found";
        }

        return $status;
    }

    public static function checkStdInvoiceAllGp($std){
//        dd($std,$gp_name);

        $status =   "paid";

        $stdGpResults    =   StudentGpResult::where([
            'acc_sess_id'   =>  self::currentSessionId(),
            'std_id'        =>  $std
        ])->get(['gp_id']);
        foreach ($stdGpResults as $gp_id) {
            $gp = GradePeriod::where([
                'id' => $gp_id->gp_id
            ])->first();
            if ($gp) {
                if ($gp->validation == 1) {
                    $fees = GradePeriodFee::where([
                        'gp_id' => $gp_id->gp_id
                    ])->get();
//                    dd($fees, $std);
                    foreach ($fees as $fee) {
                        $invoice = FinanceInvoice::where([
                            'fees_id' => $fee->fees_id,
                            'type' => "student",
                            'type_id' => $std,
                        ])->first(['tot_amount', 'tot_paid_amount']);
                        if ($invoice) {
//                    dd($invoice);
                            if ($invoice->tot_amount > $invoice->tot_paid_amount) {
                                $status = "pending";
                            }
                        }
                    }
                }
            } else {
                $status = "GP not found";
            }
        }
//        dd($status);

        return $status;
    }

    public static function checkStdPendingFees($std,$gp_id){
//        dd($std,$gp_name);
        $gp =   GradePeriod::where([
            'id'  =>  $gp_id
        ])->first();
        if ($gp){
            $status =   "paid";
            if($gp->validation==1) {
                $fees = GradePeriodFee::where([
                    'gp_id' => $gp->id
                ])->get();
//            dd($fees,$std);
                foreach ($fees as $fee) {
                    $invoice = FinanceInvoice::where([
                        'fees_id' => $fee->fees_id,
                        'type' => "student",
                        'type_id' => $std,
                    ])->first(['tot_amount', 'tot_paid_amount']);
                    if ($invoice) {
                        if ($invoice->tot_amount > $invoice->tot_paid_amount) {
                            $status = "pending";
                        }
                    }
                }
            }
        }
        else{
            $status =   "GP & exam name mismatch";
        }
       // dd($status);
        return $status;
    }

    public static function getAssessmentGradeNewClasswise($sub_id,$ass_id,$sinGP_id,$std_id,$gr_setup_id,$cat_id){
//        dd('dd');
        $sectionId = AdmittedStudent::findOrfail($std_id);

        $class_id   =   Section::findOrfail($sectionId->section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $ass_link   =   AssessmentClassSubjectLink::where([
            'acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'assessment_id' =>  $ass_id,
            'section_id'    =>  $sectionId->section_id,
            'gr_period_id'  =>  $sinGP_id
        ])->first(['id','mul_index','grade_scale_type','grade_scale_id','weight','max_point','pass_point']);

        if($ass_link == null){
            $check_submit   =   StudentAssessmentGradeValue::where([
                'ass_cls_sub_lk_id' =>  null,
                'student_id'    =>  $std_id
            ])->first(['value','contribution','position','abs']);
        }
        else{
            $check_submit   =   StudentAssessmentGradeValue::where([
                'ass_cls_sub_lk_id' =>  $ass_link->id,
                'student_id'    =>  $std_id
            ])->first(['value','contribution','position','abs']);
        }


//        dd($ass_link,$check_submit);
        if($check_submit){
            $result =   "";
            if ($check_submit->value<$ass_link->pass_point){
                $result =   "fail";
            }
            return [
                $check_submit->value,$check_submit->contribution,$check_submit->position,$check_submit->abs,$result
            ];

        }
        else{
            return [
                '','','','',''
            ];
        }
    }

    public static function attendanceAndClsTeacherClasswise($gp_id,$std_id){

        $sectionId = AdmittedStudent::findOrfail($std_id);
        $stdAtt =   StudentGpAttendance::where([
            'acc_sess_id'   =>  self::currentSessionId(),
            'gp_id' =>  $gp_id,
            'std_id'    =>  $std_id
        ])->first();
        $data   =   ['','','','','','','','','',''];
        if ($stdAtt){
            $data[0]    =   $stdAtt->present_days;
            $data[1]    =   $stdAtt->present_percentage;
            $data[2]    =   $stdAtt->comment;
        }
        $stdResult  =   StudentGpResult::where([
            'acc_sess_id'   =>  self::currentSessionId(),
            'gp_id' =>  $gp_id,
            'std_id'    =>  $std_id,
            'section_id'    =>  $sectionId->section_id
        ])->first();
        if($stdResult){
            $data[3]    =   $stdResult->cls_teacher_remark;
            $data[4]    =   $stdResult->status;
            $data[5]    =   $stdResult->result_remark;
            $data[6]    =   $stdResult->status;
            $data[7]    =   $stdResult->personality;
            $data[8]    =   $stdResult->url;
            $data[9]   =   $stdResult->publish;
        }
        // dd($data);
        return $data;
    }

    public static function checkGradeScaleDelete($gr_scale_id){
        $check = false;

        $ass_cls_sub_link = AssessmentClassSubjectLink::where(['grade_scale_id' => $gr_scale_id])->first();
        $gp_class_sub_link = GradePeriodClassSubjectLink::where(['grade_scale_id' => $gr_scale_id])->first();
        $grade_setting = GradeSetting::where(['type_id' => $gr_scale_id])->first();
        if ($ass_cls_sub_link <> null){
            $check = true;
        }
        elseif ($gp_class_sub_link <> null){
            $check = true;
        }
        elseif ($grade_setting <> null){
            $check = true;
        }
        return $check;
    }

    public static function getAttendanceInOut($user_type,$user_id,$date){
        if($user_type=='teacher'){
            $status = TeacherAttendance::where([
                    'teacher_id'  => $user_id,
                    'attendance_date'  => $date,
                ])
                ->select('in_time','out_time')
                ->first();
            if($status!==null){
                return  $status;
            }
            else{
                return 'N/A';
            }

        }
        elseif($user_type=='staff'){
            $status = StaffAttendance::where([
                    'staff_id'  => $user_id,
                    'attendance_date'  => $date,
                ])
                ->select('in_time','out_time')
                ->first();
            if($status!==null){
                return  $status;
            }
            else{
                return 'N/A';
            }

        }
        elseif($user_type=='student'){
            $status = StudentAttendance::where([
                    'student_id'  => $user_id,
                    'attendance_date'  => $date,
                ])
                ->select('in_time','out_time')
                ->first();
            if($status!==null){
                return  $status;
            }
            else{
                return 'N/A';
            }

        }

    }

    public static function checkSectionCapable($teacher_id,$subject_id,$section_id){
       $teacherSectionCapables  = TeacherSectionCapable::join('teacher_subject_capables as tsc','tsc.id','teacher_section_capables.tea_sub_cap_id')
           ->where([
               'tsc.teacher_id'                      => $teacher_id,
               'teacher_section_capables.section_id' => $section_id,
               'tsc.acc_session_id'                  => self::currentAcademicSessionId(),
               'tsc.subject_id'                      => $subject_id
           ])->exists();

       return $teacherSectionCapables;
    }

    public static function getPaymentGateway(){
        $pay_gate    =   FinanceSetting::first();
        $payment_gateway    =   'atom';
        $online_payment    =   '0';
        if ($pay_gate){
            $payment_gateway    =   $pay_gate->payment_gateway;
            $online_payment    =   $pay_gate->online_payment;
        }
        return (object)[
            'type'  =>  $payment_gateway,
            'online_payment'  =>  $online_payment,
        ];
    }

    public static function checkBirthdayAllocated($bir_noti_id,$login_id,$type/*,$type_id*/){
        if($type == "student") {
            if (BirthdayNotificationUser::where([
                'bir_noti_id' => $bir_noti_id,
                'login_id'    => $login_id,
            ])->exists()) {
                return true;
            }
            return false;
        }
        elseif ($type == "teacher"){
            /*if (BirthdayNotificationUser::join('birthday_notifications as bn','bn.id','birthday_notification_users.bir_noti_id')
                ->where([
                    'birthday_notification_users.bir_noti_id' => $bir_noti_id,
                    'birthday_notification_users.login_id' => $login_id,
                    'bn.type_id' => $type_id,
                    'bn.type' => "category"
                ])->exists()){

                return true;
            }
            return false;*/
            if (BirthdayNotificationUser::where([
                'bir_noti_id' => $bir_noti_id,
                'login_id'    => $login_id,
            ])->exists()) {
                return true;
            }
            return false;
        }
        elseif ($type == "category"){
            $birNot =   BirthdayNotification::where([
                'type'  =>  'category',
                'type_id'   =>  $bir_noti_id
            ])->first();
            if ($birNot) {
                if (BirthdayNotificationUser::where([
                    'bir_noti_id' => $birNot->id,
                    'login_id' => $login_id,
                ])->exists()) {
                    return true;
                }
            }
            return false;
        }
    }

    public static function checkBirthdayStatus($bir_noti_id){

            $birNot =   BirthdayNotification::where([
                'type'  =>  'category',
                'type_id'   =>  $bir_noti_id
            ])->first();
        if ($birNot) {
            if ($birNot->status == "enable") {
                return true;
            }
            else{
                return false;
            }
        }
        else{
            return true;
        }


    }

    public static function checkFieldDisplay($type,$type_id,$user_type){
        $typeSelected   =   "";
        if ($type=="static"){
            $check  =   FieldDisplayType::where([
                'static_field'  =>  $type_id,
                'user_type' =>  $user_type
            ])->first();
            if ($check){
                $typeSelected   =   $check->type;
            }
        }
        elseif($type=="dynamic"){
            $check  =   FieldDisplayType::where([
                'dy_field_id'  =>  $type_id,
                'user_type' =>  $user_type
            ])->first();
            if ($check){
                $typeSelected   =   $check->type;
            }
        }
        return [
            $typeSelected
        ];
    }

    public  static function dynamicAdmissionNo($prefix,$adm_no){
        $dynamic_adm_no =   $prefix."".$adm_no;
        if(!DB::table('student_inserts')->where('value', $dynamic_adm_no)->exists()){
            return strtoupper($dynamic_adm_no);
        }
        else{
            return self::dynamicAdmissionNo($prefix,(float)$adm_no+1);
        }
    }

    public static function getAssessmentGradeStatusNew($section_id,$ass_id,$sinGP_id){

        $section    =   Section::findOrFail($section_id,['classid']);
        $academic_link_subject  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'  =>  $section->classid,
        ])->first(['id']);
        if($academic_link_subject){
            $ass_link   =   AssessmentClassSubjectLink::where([
                'acc_link_sub_cls_id'   =>  $academic_link_subject->id,
                'assessment_id' =>  $ass_id,
                'section_id'    =>  $section_id,
                'gr_period_id'  =>  $sinGP_id
            ])->first(['id','mul_index','grade_scale_type','published_by']);

            if($ass_link !== null){
                $ass_link_status =  AssessmentLinkStatus::where(['ass_link_id'  => $ass_link->id])
                    ->latest()
                    ->limit(1)
                    ->first();

                if($ass_link_status !== null){
                    if($ass_link->published_by !== null){
                        return "Published";
                    }
                    else{
                        if($ass_link_status->status == "opened"){
                            return "Re-opened";
                        }
                        else{
                            return $ass_link_status->status ;
                        }
                    }
                }
                else{
                    return "Open";
                }
            }
            else{
                return "N/A";
            }
        }

    }

    public static function getRemark($ele){
        $SkillElement = SkillElement::where(['id' => $ele])->first();
        if($SkillElement <> null){
            $remark = [];
            if($SkillElement->remark_id <> null){
                $remark = RemarkElement::where(['remark_id' => $SkillElement->remark_id])->get();
            }
            return $remark;
        }
    }

    public static function CustomTemplateClasses($class_id,$temp_id,$type,$exam_id=null){
        if($type == "admit"){
            $Sections = [];
            $Section = Section::where(['classid' => $class_id])->get();
            foreach ($Section as $key => $Sec) {
                $Sections[$key] = $Sec->id;
            }
            //   dd($Sections);
            if($exam_id == null){
                $CustomTemplate = CustomTemplate::where(['id' => $temp_id])->first();
                $ExamPlan = ExamPlan::where(['name' => $CustomTemplate->name])->first();
                if($ExamPlan){
                    $ExamPlanGradePeriod = ExamPlanGradePeriod::where(['exam_plan_id' => $ExamPlan->id])->first();
                    if ($ExamPlanGradePeriod) {
                        $GradeSetup = GradePeriod::findOrFail($ExamPlanGradePeriod->grade_period_id);
                        $SectionTimeSet = SectionTimeSet::where([
                            'acc_session_id' => self::currentAcademicSessionId(),
                            'gr_setup_id' => $GradeSetup->gr_setup_id,
                        ])->whereIn('section_id', $Sections)->first();
                        if ($SectionTimeSet) {
                            return true;
                        } else {
                            return false;
                        }
                    }
                }
               // dd($CustomTemplate);
            }
            else {
                $ExamPlanGradePeriod = ExamPlanGradePeriod::where(['exam_plan_id' => $exam_id])->first();
                if ($ExamPlanGradePeriod) {
                    $GradeSetup = GradePeriod::findOrFail($ExamPlanGradePeriod->grade_period_id);
                    $SectionTimeSet = SectionTimeSet::where([
                        'acc_session_id' => self::currentAcademicSessionId(),
                        'gr_setup_id' => $GradeSetup->gr_setup_id,
                    ])->whereIn('section_id', $Sections)->first();
                    if ($SectionTimeSet) {
                        return true;
                    } else {
                        return false;
                    }
                }
            }
        }
        else{
            $CustomTemplate = CustomTemplateClass::where(['cus_tem_id' => $temp_id])->count();
            if($CustomTemplate == 0){
             //   dd('nn');
                return true;
            }
            else{
                $CustomTemplateClasses = CustomTemplateClass::where([
                    'cus_tem_id' => $temp_id,
                    'class_id'   => $class_id,
                ])->first();

                if($CustomTemplateClasses){

                    return true;
                }
                else{
                    return false;
                }
            }
        }
    }

    public static function getAttendanceStatusCount($user_type,$user_id,$date_from,$date_to){
        if($user_type=='teacher'){
            $Present_Status = AttendanceStatus::join('teacher_attendances','teacher_attendances.attendance_status_id','attendance_statuses.id')
                ->whereBetween('teacher_attendances.attendance_date',[$date_from,$date_to])
                ->where([
                    'teacher_attendances.teacher_id'  => $user_id,
                    'attendance_statuses.status_code'  => "P",
                    'attendance_statuses.type'  => "teacher",
                ])->count();
            $Absent_Status = AttendanceStatus::join('teacher_attendances','teacher_attendances.attendance_status_id','attendance_statuses.id')
                ->whereBetween('teacher_attendances.attendance_date',[$date_from,$date_to])
                ->where([
                    'teacher_attendances.teacher_id'  => $user_id,
                    'attendance_statuses.status_code'  => "A",
                    'attendance_statuses.type'  => "teacher",
                ])->count();
                return [$Present_Status, $Absent_Status];

        }
        elseif($user_type=='staff'){
            $Present_Status = AttendanceStatus::join('staff_attendances','staff_attendances.attendance_status_id','attendance_statuses.id')
                ->whereBetween('staff_attendances.attendance_date',[$date_from,$date_to])
                ->where([
                    'staff_attendances.staff_id'  => $user_id,
                    'attendance_statuses.status_code'  => "P",
                    'attendance_statuses.type'  => "staff",
                ])->count();
            $Absent_Status = AttendanceStatus::join('staff_attendances','staff_attendances.attendance_status_id','attendance_statuses.id')
                ->whereBetween('staff_attendances.attendance_date',[$date_from,$date_to])
                ->where([
                    'staff_attendances.staff_id'  => $user_id,
                    'attendance_statuses.status_code'  => "A",
                    'attendance_statuses.type'  => "staff",
                ])->count();
            return [$Present_Status, $Absent_Status];

        }
        elseif($user_type=='student'){
            $Present_Status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
                ->whereBetween('student_attendances.attendance_date',[$date_from,$date_to])
                ->where([
                    'student_attendances.student_id'  => $user_id,
                    'attendance_statuses.status_code'  => "P",
                    'attendance_statuses.type'  => "student",
                ])->count();
            $Absent_Status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
                ->whereBetween('student_attendances.attendance_date',[$date_from,$date_to])
                ->where([
                    'student_attendances.student_id'  => $user_id,
                    'attendance_statuses.status_code'  => "A",
                    'attendance_statuses.type'  => "student",
                ])->count();
            $Holiday_Status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
                ->whereBetween('student_attendances.attendance_date',[$date_from,$date_to])
                ->where([
                    'student_attendances.student_id'  => $user_id,
                    'attendance_statuses.status_code'  => "H",
                    'attendance_statuses.type'  => "student",
                ])->count();
            return [$Present_Status, $Absent_Status, $Holiday_Status];
        }

    }

    public static function getAttendanceThr($std_id,$date){
        $allStudentsAttendance = DB::table('student_attendances as sa')
            ->where([
                ['sa.student_id','=',$std_id],
                ['sa.attendance_date','=',$date],
                ['sa.deleted_at','=',null],
            ])
            ->select('sa.mark_thr','sa.teacher_id','sa.attendance_status_id')
            ->first();
        return $allStudentsAttendance;
    }

    public static function checkMasterClose($gp_id,$section_id){
        $Section_gp_result = SectionGpResult::where([
            'gp_id' => $gp_id,
            'section_id' => $section_id,
        ])->first();

        if($Section_gp_result) {
            $SectionGpResult = SectionGpResult::findOrFail($Section_gp_result->id);
            $SectionGpResult->master_close = '0';
            $SectionGpResult->update();
        }
        return ;
    }

    public static function getstockVendorList($book_stock_id){
        $stockVendorList = BookStockHistory::join('vendors','vendors.id','book_stock_histories.vendor_id')
            ->where(['book_stock_histories.book_stock_id' => $book_stock_id])
            ->select('vendors.vendor_name','book_stock_histories.book_stock_id')
            ->first();

        return $stockVendorList->vendor_name;
    }

    public static function getAssessmentGradeNew2($section_id,$sub_id,$ass_id,$sinGP_id,$std_id,$gr_setup_id,$cat_id){
//        dd('dd');
        $class_id   =   Section::findOrfail($section_id,['classid']);
        $acc_lk_cls_sub_id  =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  self::currentAcademicSessionId(),
            'class_id'          =>  $class_id->classid,
            'subject_id'        =>  $sub_id
        ])->first(['id']);
        $ass_link   =   AssessmentClassSubjectLink::join('assessments','assessments.id','assessment_class_subject_links.assessment_id')
            ->join('assessment_category','assessment_category.id','assessments.assessment_category_id')
            ->where([
            'assessment_class_subject_links.acc_link_sub_cls_id'   =>  $acc_lk_cls_sub_id->id,
            'assessment_class_subject_links.assessment_id' =>  $ass_id,
            'assessment_class_subject_links.section_id'    =>  $section_id,
            'assessment_class_subject_links.gr_period_id'  =>  $sinGP_id,
            'assessment_category.id'  =>  $cat_id,
        ])->first(['assessment_class_subject_links.id','assessment_class_subject_links.mul_index','assessment_class_subject_links.grade_scale_type','assessment_class_subject_links.grade_scale_id','assessment_class_subject_links.weight','assessment_class_subject_links.max_point','assessment_class_subject_links.pass_point']);

        // dd( $ass_link);
        if ($ass_link) {
            $ass_max    =   ($ass_link->weight/100)*($ass_link->max_point*$ass_link->mul_index);

            $stdAssGV = StudentAssessmentGradeValue::where([
                'ass_cls_sub_lk_id' => $ass_link->id,
                'student_id' => $std_id,
            ])->first();
            //dd($stdAssGV);
            if ($stdAssGV) {
                $grade  =   $stdAssGV->grade;
//
                if($ass_link->grade_scale_type=="percentage"||$ass_link->grade_scale_type=="actual_point"){
                    $grade  =   $stdAssGV->contribution;
                }
//                dd($stdAssGV->value*$ass_link->mul_index,$stdAssGV->weight."%",$stdAssGV->contribution,$stdAssGV->value,$ass_max,$grade);

                return [
                    $stdAssGV->value*$ass_link->mul_index,$stdAssGV->weight."%",$stdAssGV->contribution,$stdAssGV->value,$ass_max,$grade,$stdAssGV->abs
//                    $stdAssGV->value . "[" . $stdAssGV->grade . "]", $stdAssGV->weight." %", $stdAssGV->contribution
                ];
            } else {
                return [
                    "N/A", "N/A", "N/A", "N/A", $ass_max, "N/A",''
                ];
            }
        }
        else {
            return [
                "", "", "", "", 0, "",''
            ];
        }

    }

    public  static function dynamicSerialNo($prefix,$sl_no){
        $dynamic_sl_no =   $prefix."".$sl_no;
        if(!DB::table('student_inserts')->where('value', $dynamic_sl_no)->exists()){
            return strtoupper($dynamic_sl_no);
        }
        else{
            return self::dynamicAdmissionNo($prefix,(float)$sl_no+1);
        }
    }

}
?>

<?php

namespace App\Http\Controllers\Students;

use App\Jobs\otpJob;
use App\Login;
use App\mobileVerificationOtp;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\AcademicSession\SessionClass;
use App\models\AcademicSession\SessionClassCategory;
use App\models\AcademicSession\SessionSection;
use App\models\AssessmentGradings\Assessment;
use App\models\AssessmentGradings\AssessmentCategoryClassSubjectLink;
use App\models\AssessmentGradings\AssessmentClassSubjectLink;
use App\models\AssessmentGradings\Category;
use App\models\AssessmentGradings\ClassGpTranscript;
use App\models\AssessmentGradings\Grade;
use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\GradePeriodClassSubjectLink;
use App\models\AssessmentGradings\GradeSetting;
use App\models\AssessmentGradings\SectionGpAttendance;
use App\models\AssessmentGradings\SectionGpResult;
use App\models\AssessmentGradings\Skill;
use App\models\AssessmentGradings\SkillElement;
use App\models\AssessmentGradings\SkillStudent;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\AssessmentGradings\StudentGpAttendance;
use App\models\AssessmentGradings\StudentGpResult;
use App\models\AssessmentGradings\StudentSubjectRemark;
use App\models\AssessmentGradings\Transcript;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\ClassSchedule\TimeSet;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceFeesDiscount;
use App\models\Finance\FinanceFeesStudentDiscount;
use App\models\Finance\FinanceFeeTax;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceInvoiceItemTax;
use App\models\Finance\FinanceInvoiceStudentItemDiscount;
use App\models\Hrms\LeaveRequest;
use App\models\Library\BookCopy;
use App\models\Library\BookIssue;
use App\models\Parents\ParentGuardian;
use App\models\PreAdmissions\PreAdmissionSubmission;
use App\models\RFID\MapRFIDUser;
use App\models\Section;
use App\models\Settings\OrganizationSettings;
use App\models\Students\AdmissionNoDynamic;
use App\models\Students\Attachment;
use App\models\Students\BloodGroup;
use App\models\Students\Immunization;
use App\models\Students\Incident;
use App\models\Students\MedicalNote;
use App\models\Students\Medication;
use App\models\Students\RoutineCheckUp;
use App\models\Students\StudentActvity;
use App\models\Students\TcSerialNoDynamic;
use App\models\Subject;
use App\models\Teacher\TeacherSubjectCapable;
use App\models\Teachers\Teacher;
use App\models\Transcript\TranscriptImage;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Department;
use App\models\Clas;
use App\models\DynamicField;
use App\models\DynamicGroup;
use App\models\FieldOption;
use App\models\FieldRule;
use App\models\FieldType;
use App\models\FieldValidation;
use App\models\GroupType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\models\Students\StudentInsert;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Students\Allergy;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Validator;
use Vinkla\Hashids\Facades\Hashids;
use Intervention\Image;

class StudentsController extends Controller{

    private $currentSessionId;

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
            $this->user  =   Auth::id();
            MyHelper::checkOnline($this->user);
            return $next($request);
        });
    }

    public function retrieveClassesStudents(Request $request){
        //dd($request->all());
        $classes   =   $request->classes;
        if ($classes<>null){
            $section_ids    =   [];
            $students   =   [];
            foreach ($classes as $cls){
                $sections = MyHelper::academic('sections', $this->currentSessionId, $cls);
                foreach ($sections as $sec) {
                    $section_ids[] = $sec->id;
                $sectionStudents    =   MyHelper::allUsers("students",$this->currentSessionId,null,$sec->id)['details'];
                $students =   array_merge($students,$sectionStudents);
                }
            }
            return response()->json([
                'status'    =>  "status",
                'students'  =>  $students,
            ]);
            //dd($students);
        }
    }

    public function deleteUser(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            $user_type = $request->user_type;
            $user_id = $request->user_id;
            $allow_delete = false;
            if ($user_type == "student") {
                $validator = Validator::make($request->all(), [
                    'user_type' => 'required',
                    'user_id' => 'required|exists:admitted_students,id',
                ]);
                if ($validator->passes()) {
                    if (AdmittedStudent::findOrFail($user_id)) {
                        $student = AdmittedStudent::findOrFail($user_id);
                        if ($student->parent_id <> null) {
                            $parent_unique_id = Login::where(['user_type' => 'parent', 'user_id' => $student->parent_id])->first();
                            return response()->json([
                                'status' => 'error',
                                'message' => "Student is allocated to parent with unique id $parent_unique_id->unique_id. Please unallocate student from this parent"
                            ]);
                        }
                    }
                    if (FinanceInvoice::where(['type' => $user_type, 'type_id' => $user_id])->exists()) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Invoice exists for this student. Please delete it first.'
                        ]);
                    }
                    $allow_delete = true;
                    if ($allow_delete) {
                        //Todo soft delete
                        //login credentials
                        if (Login::where(['user_type' => $user_type, 'user_id' => $user_id])->exists()) {
                            $usr = Login::where(['user_type' => $user_type, 'user_id' => $user_id])->first();
                            $usr->username = $usr->username . "(" . Carbon::now() . ")";
                            $usr->update();
                            if (Login::where(['user_type' => $user_type, 'user_id' => $user_id])->delete()) {

                            } else {
                                DB::rollBack();
                                return response()->json([
                                    "status" => "error",
                                    'message' => 'Failed to delete student login credentials'
                                ]);
                            }
                        }
                        //delete student
                        //if (AdmittedStudent::findOrFail($user_id)->forceDelete()){
                        if (AdmittedStudent::findOrFail($user_id)->delete()) {
                            DB::commit();
                            return response()->json([
                                "status" => "success",
                                'message' => 'Student record deleted.'
                            ]);
                        } else {
                            DB::rollBack();
                            return response()->json([
                                "status" => "error",
                                'message' => 'Failed to delete student record.'
                            ]);
                        }

                    } else {
                        return response()->json([
                            "status" => "error",
                            'message' => 'Delete not allowed.'
                        ]);
                    }
                } else {
                    return response()->json(['error' => $validator->errors()->all()]);
                }
            } elseif ($user_type == "staff") {
                //staff
                $validator = Validator::make($request->all(), [
                    'user_type' => 'required',
                    'user_id' => 'required|exists:dynamic_field_users,id',
                ]);
                if ($validator->passes()) {
                    $allow_delete = true;
                    if ($allow_delete) {
                        //login credentials
                        if (Login::where(['user_type' => $user_type, 'user_id' => $user_id])->exists()) {
                            $usr = Login::where(['user_type' => $user_type, 'user_id' => $user_id])->first();
                            $usr->username = $usr->username . "(" . Carbon::now() . ")";
                            $usr->update();
                            if (Login::where(['user_type' => $user_type, 'user_id' => $user_id])->delete()) {

                            } else {
                                DB::rollBack();
                                return response()->json([
                                    "status" => "error",
                                    'success' => 'Failed to delete staffs login credentials'
                                ]);
                            }
                        }
                        //delete staff
                        //if (DynamicFieldUser::findOrFail($user_id)->forceDelete()){
                        if (DynamicFieldUser::findOrFail($user_id)->delete()) {
                            DB::commit();
                            return response()->json([
                                "status" => "success",
                                'message' => 'Staff record deleted.'
                            ]);
                        } else {
                            DB::rollBack();
                            return response()->json([
                                "status" => "error",
                                'success' => 'Staff record delete fail.'
                            ]);
                        }
                    }
                } else {
                    return response()->json(['error' => $validator->errors()->all()]);
                }
            } elseif ($user_type == "teacher") {
                $validator = Validator::make($request->all(), [
                    'user_type' => 'required',
                    'user_id' => 'required|exists:teachers,id',
                ]);
                if ($validator->passes()) {
                    $allow_delete = true;
                    if ($allow_delete) {
                        //login credentials
                        if (Login::where(['user_type' => $user_type, 'user_id' => $user_id])->exists()) {
                            $usr = Login::where(['user_type' => $user_type, 'user_id' => $user_id])->first();
                            $usr->username = $usr->username . "(" . Carbon::now() . ")";
                            $usr->update();
                            if (Login::where(['user_type' => $user_type, 'user_id' => $user_id])->delete()) {

                            } else {
                                DB::rollBack();
                                return response()->json([
                                    "status" => "error",
                                    'success' => 'Failed to delete teacher login credentials'
                                ]);
                            }
                        }
                        //if (Teacher::findOrFail($user_id)->forceDelete()){
                        if (Teacher::findOrFail($user_id)->delete()) {
                            DB::commit();
                            return response()->json([
                                "status" => "success",
                                'message' => 'Teacher record deleted.'
                            ]);
                        } else {
                            DB::rollBack();
                            return response()->json([
                                "status" => "error",
                                'success' => 'Teacher record delete fail.'
                            ]);
                        }
                    }
                } else {
                    return response()->json(['error' => $validator->errors()->all()]);
                }
            } elseif ($user_type == "pre-admission") {
                //dd($request->all());
                $validator = Validator::make($request->all(), [
                    'user_type' => 'required',
                    'user_id' => 'required|exists:pre_admission_submissions,id',
                ]);
                if ($validator->passes()) {
                    $allow_delete = true;
                    if ($allow_delete) {
                        //login credentials
                        if (Login::where(['user_type' => $user_type, 'user_id' => $user_id])->exists()) {
                            $usr = Login::where(['user_type' => $user_type, 'user_id' => $user_id])->first();
                            $usr->username = $usr->username . "(" . Carbon::now() . ")";
                            $usr->update();
                            if (Login::where(['user_type' => $user_type, 'user_id' => $user_id])->delete()) {

                            } else {
                                DB::rollBack();
                                return response()->json([
                                    "status" => "error",
                                    'success' => 'Failed to delete teacher login credentials'
                                ]);
                            }
                        }
                        if (PreAdmissionSubmission::findOrFail($user_id)->delete()) {
                            DB::commit();
                            return response()->json([
                                "status" => "success",
                                'message' => 'Pre-admission record deleted.'
                            ]);
                        } else {
                            DB::rollBack();
                            return response()->json([
                                "status" => "error",
                                'success' => 'Teacher record delete fail.'
                            ]);
                        }
                        //if (PreAdmissionSubmission::findOrFail($user_id)->forceDelete()){
                        /*if (PreAdmissionSubmission::findOrFail($user_id)->delete()) {
                            DB::commit();
                            return response()->json([
                                "status" => "success",
                                'message' => 'Pre admission record deleted.'
                            ]);
                        } else {
                            DB::rollBack();
                            return response()->json([
                                "status" => "error",
                                'success' => 'Pre admission record delete fail.'
                            ]);
                        }*/
                    }
                }else {
                        return response()->json(['error' => $validator->errors()->all()]);
                    }
                } else {
                    dd("other");
                }

        }
        catch (\Exception $ex){
            DB::rollBack();
            return response()->json([
                'error' =>  $ex->getMessage()
            ]);
        }

    }

    public function searchStudent(Request $request){
//        dd($request->all());
        $searchKey  =   $request->unique_id;
        $currSessId       =   $this->currentSessionId;
//        dd($currSessId);
        $all_unique_ids =   [];
        $studentsArray   =   [];

        if (is_numeric($searchKey)){
            //unique id
                if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                    $loginTable =   Login::where([
                        'unique_id'   =>  $request->unique_id,
                        'user_type'   =>  "student"
                    ])->first();
                    if (!$loginTable){
                        return redirect()->back()->with([
                            'error' =>  "Invalid Unique Id"
                        ]);
                    }
                    /*if ($loginTable->status <> "active"){
                        return redirect()->back()->with([
                            'error' =>  "Student Status ".' '.$loginTable->status
                        ]);
                    }*/
                    if(!in_array($searchKey, $all_unique_ids, true)){
                        array_push($all_unique_ids, $searchKey);
                        $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student",$currSessId);
//                        dd($studentsArray);
                    }
                }
                else{
                    //parents phone
                    $parents    =   ParentGuardian::where('mobile','LIKE',"%{$searchKey}%")->get(['id']);
                    foreach ($parents as $parent){
                        $students   =   AdmittedStudent::where('parent_id',$parent->id)->get(['id']);
                        foreach ($students as $student){
                            $login  =   Login::where([
                                'user_type' =>  "student",
                                'user_id' =>  $student->id,
                            ])->first();
                            if(!in_array($login->unique_id, $all_unique_ids, true)){
                                array_push($all_unique_ids, $login->unique_id);
                                $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student",$currSessId);
                            }
                        }
                    }
//                    dd($parents);
//                    dd('phone');
                }
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->get();

          //  dd($studentFirstNameDFid);
            foreach ($studentFirstNameDFid as $student){
                $students   =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','=','si.student_id')
                    ->where([
                        'ads.deleted_at'    =>  null,
                        'si.deleted_at'    =>  null,
                        'si.dynamic_field_id'    =>  $student->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('ads.id','si.value')
                    ->get();
            }

//            dd($students);
            foreach ($students as $student) {
                $login = Login::where([
                    'user_type' => "student",
                    'user_id' => $student->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student",$currSessId);
                }
            }
        }
        else{
            dd('other 2');
        }
//        dd($all_unique_ids);
//        dd($studentsArray);

        /*$loginTable =   Login::where([
                            'unique_id'   =>  $request->unique_id,
                            'user_type'   =>  "student"
                        ])->first();
        if (!$loginTable){
            return redirect()->back()->with([
                'error' =>  "Invalid Unique Id"
            ]);
        }
        //$student          =   AdmittedStudent::where('roll_no',$request->unique_id)->first();
        $student          =   AdmittedStudent::findOrFail($loginTable->user_id);
        if (!$student){
            return redirect()->back()->with([
                'error' =>  "Invalid Unique Id"
            ]);
        }*/
        /*$studentDetails   =   MyHelper::singleUserDetail($student->id,"student");*/

        $sectionId        =   null;
        $classId          =   null;
        $show             =   0;
        $allSections      =   null;
        $allCourses       =   MyHelper::academic('courses',$currSessId);
        $allClasses       =   MyHelper::academic('classes',$currSessId);
        $allSession       =   AcademicSession::where('status','active')->get(['id','session_name']);
      //  dd($studentsArray);
       /* return view("students.applications",[
            'allSession'        =>  $allSession,
            'applications'      =>  array($studentDetails),
            'selectedSessId'    =>  $currSessId,
            'allCourses'        =>  $allCourses,
            'allClasses'        =>  $allClasses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,
            'unique_id'         =>  $request->unique_id,
        ]); */
        return view("students.applications_new",[
            'allSession'        =>  $allSession,
            'applications'      =>  $studentsArray,
//            'applications'      =>  array($studentDetails),
            'selectedSessId'    =>  $currSessId,
            'allCourses'        =>  $allCourses,
            'allClasses'        =>  $allClasses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,
            'unique_id'         =>  $request->unique_id,
        ]);
    }

    public function myInvoices($sId,$sess_id){
        $allInvoices   =   FinanceInvoice::where([
            ['type','=','student'],
            ['type_id','=',$sId],
        ])
        ->orderBy('invoice_date',"DESC")
        ->get();
        $singleDetail     =   AdmittedStudent::findOrFail($sId);
        $studentAcademic  =   MyHelper::studentAcademic($sId,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($sId,"student",$sess_id);
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        /* return view('students.std_finance',[
            'allInvoices'   =>  $allInvoices,
            'sID'                        =>   $sId,
            'singleStudent'              =>   1,
            'studentAcademic'               =>  $studentAcademic,
            'studentDetails'                =>  $studentDetails,
        ]); */
        return view('students.std_finance_new',[
            'allInvoices'   =>  $allInvoices,
            'sID'                        =>   $sId,
            'singleStudent'              =>   1,
            'studentAcademic'               =>  $studentAcademic,
            'studentDetails'                =>  $studentDetails,
            'parent_image'                =>  $parent_image,
            'sess_id'                     =>  $sess_id,
        ]);
    }

    //method to save private note
    public function savePrivateNote(Request $request){
        //dd($request->all());
        $request->validate([
           'studentID'      =>  'required|exists:admitted_students,id',
           'privateMessage' =>  'required',
        ]);
        $newStudentPrivateMessage=  new StudentActvity;
        $newStudentPrivateMessage->student_id       =   $request->studentID;
        $newStudentPrivateMessage->activity_type    =   "private message";
        $newStudentPrivateMessage->message          =   $request->privateMessage;
        $newStudentPrivateMessage->save();

        return redirect()->back()->with('success',"Private message saved successful");
    }

    public function myActivities(Request $request,$sId,$sess_id){
        $retrieveStudentActivities  =   StudentActvity::where('student_id',$sId)
                                        ->orderBy('created_at','DESC')
                                        ->get();
        $singleDetail     =   AdmittedStudent::findOrFail($sId);
        $studentAcademic  =   MyHelper::studentAcademic($sId,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($sId,"student",$sess_id);
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        /*  return view('students.student-activities',[
              'retrieveStudentActivities'  =>   $retrieveStudentActivities,
              'sID'                        =>   $sId,
              'singleStudent'              =>   1,
              'studentAcademic'               =>  $studentAcademic,
              'studentDetails'                =>  $studentDetails,
          ]); */

        return view('students.student-activities_new',[
            'retrieveStudentActivities'  =>   $retrieveStudentActivities,
            'sID'                        =>   $sId,
            'singleStudent'              =>   1,
            'studentAcademic'               =>  $studentAcademic,
            'studentDetails'                =>  $studentDetails,
            'parent_image'                =>  $parent_image,
            'sess_id'                =>  $sess_id,
        ]);
    }

    //method to show student activities
    public function studentActivities(Request $request){
        $allStudents =   MyHelper::allUsers('students',$this->currentSessionId,null,null);
        //dd($allStudents['details']);

        $retrieveStudentActivities  =   null;
        $sID                        =   null;
        $singleDetail               =   null;
        $studentAcademic            =   null;
        $studentDetails             =   null;
        if ($request->student<>null){
            $sID    =   $request->student;
            $retrieveStudentActivities  =   StudentActvity::where('student_id',$sID)->orderBy('created_at','DESC')->get();
            $singleDetail     =   AdmittedStudent::findOrFail($sID);
            $studentAcademic  =   MyHelper::studentAcademic($sID,$singleDetail->section_id);
            $studentDetails   =   MyHelper::singleUserDetail($sID,"student");
        }
        //dd('aa');

    /*    return view('students.student-activities-all',[
            'retrieveStudentActivities'     =>  $retrieveStudentActivities,
            'sID'                           =>  $sID,
            'singleStudent'                 =>  0,
            'allStudents'                   =>  $allStudents['details'],
            'studentAcademic'               =>  $studentAcademic,
            'studentDetails'                =>  $studentDetails,
        ]);   */
        return view('students.student-activities-all_new',[
            'retrieveStudentActivities'     =>  $retrieveStudentActivities,
            'sID'                           =>  $sID,
            'singleStudent'                 =>  0,
            'allStudents'                   =>  $allStudents['details'],
            'studentAcademic'               =>  $studentAcademic,
            'studentDetails'                =>  $studentDetails,
        ]);
    }

   // method to allocate elective subjects to students
    public function saveElectiveSubjectAllocation(Request $request){
        $neededFormData =   $request->student;
        DB::beginTransaction();
        try{
            $invoiceGeneratedCount  =   0;
            foreach ($neededFormData as $key=>$value){
                $studentID  =   $key;
                $acc_std_sess   =   AcademicStudentSession::where([
                    'session_id'    =>  $this->currentSessionId,
                    'section_id'    =>  $request->sectionId,
                    'student_id'    =>  $studentID
                ])->first();
                $deletePrevAlloted  =   ElectiveSubjectsAllocation::where([
                    ['student_id',$studentID],
                    ['section_id',$request->sectionId],
                    ['acc_session_id',$this->currentSessionId],
                ])->delete();
                foreach ($value as $val){
                    $electiveSubjectsAllocation     =   new ElectiveSubjectsAllocation;
                    $electiveSubjectsAllocation->acc_session_id     =   $this->currentSessionId;
                    $electiveSubjectsAllocation->student_id         =   $studentID;
                    $electiveSubjectsAllocation->subject_id         =   $val;
                    $electiveSubjectsAllocation->section_id         =   $request->sectionId;
                    $electiveSubjectsAllocation->save();
                    //check if fees enable for elective/MIL
                    $section    =   Section::findOrFail($request->sectionId);
                    $linkSub    =   AcademicLinkSubjectClass::where([
                        'acc_session_id'    =>  $this->currentSessionId,
                        'subject_id'    =>  $val,
                        'class_id'      =>  $section->classid
                    ])->first();
//                    dd($linkSub);
                    if ($linkSub) {
                        $mySubjectFees = DB::table('finance_fees as ff')
                            ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                            ->where([
                                'ff.status' => 'active',
                                'ff.acc_session_id' => $this->currentSessionId,
                                'ff.deleted_at' => null,
                                'ffp.deleted_at' => null,
                                'ffp.payer_type' => 'subject',
                                'ffp.payer_id' => $linkSub->id,
                        ])
                            ->where('admission_type', '=', null)
                            ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type','ff.description')
                            ->get();
                        $mySubjectFees1   =   DB::table('finance_fees_types as fft')
                            ->join('finance_fees as ff','ff.fees_type','fft.id')
                            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                            ->where([
                                'ff.status'         =>  'active',
                                'ff.acc_session_id' =>  $this->currentSessionId,
                                'ff.deleted_at'     =>  null,
                                'ffp.deleted_at'    =>  null,
                                'ffp.payer_type'    =>  'subject',
                                'ffp.payer_id'      =>  $linkSub->id,
                            ])
//                            ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                            ->where('admission_type','=',$acc_std_sess->admission_type)
                            ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type','ff.description')
                            ->get();
                        $mySubjectFees =   $mySubjectFees->merge($mySubjectFees1);
//                        dd($mySubjectFees);
                        foreach ($mySubjectFees as $sinFee) {
                            //dd($sinFee);
                            if (!FinanceInvoice::where([
                                'fees_id' => $sinFee->id,
                                'type' => "student",
                                'type_id' => $studentID,
                            ])->exists()) {
                                // new invoice
                                $newInvoice = new FinanceInvoice;
                                $newInvoice->fees_id = $sinFee->id;
                                $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                $newInvoice->fees_name = $sinFee->fees_name;
                                $newInvoice->description = $sinFee->description;
                                $newInvoice->type = "student";
                                $newInvoice->type_id = $studentID;
                                $newInvoice->invoice_date = $sinFee->invoice_date;
                                $newInvoice->due_date = $sinFee->due_date;
                                $newInvoice->discount_label = $sinFee->discount_label;
                                $newInvoice->discount_qty = $sinFee->discount_qty;
                                $newInvoice->discount_type = $sinFee->discount_type;
                                $newInvoice->save();
                                $invoiceGeneratedCount++;

                                // invoice item
                                $getAllFeesItems = FinanceFeeItem::where([
                                    'fees_id' => $sinFee->id
                                ])->get();

                                foreach ($getAllFeesItems as $key => $single_item) {
                                    $newItem = new FinanceInvoiceItem;
                                    $newItem->invoice_id = $newInvoice->id;
                                    $newItem->item_name = $single_item->item_name;
                                    $newItem->item_description = $single_item->item_description;
                                    $newItem->rate = $single_item->rate;
                                    $newItem->qty = $single_item->qty;
                                    $newItem->original_tot = $single_item->qty * $single_item->rate;
                                    $newItem->fees_item_id = $single_item->id;
                                    /* if ($request->enableDiscount == 1) {
                                         $newItem->discount = $request->itemCusDis[$key];
                                         $newItem->dis_type = $request->discountType;
                                     }*/
                                    $newItem->save();
                                }

                                if ($request->enableTax == 1) {
                                    //invoice tax
                                    foreach ($request->taxName as $key => $single_tax) {
                                        $newTax = new FinanceInvoiceItemTax;
                                        $newTax->invoice_id = $newInvoice->id;
                                        $newTax->tax_name = $request->taxName[$key];;
                                        $newTax->tax_rate = $request->taxRate[$key];
                                        $newTax->save();
                                    }
                                }
                                MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                            } else {
                                // invoice already generated
                            }
                        }
                    }

                }
            }
            DB::commit();
            return Redirect()->back()->with('success', "Elective/MIL subjects assigned successfully. Invoice Generated : $invoiceGeneratedCount");
        }
        catch (\Exception $e){
            DB::rollBack();
            return Redirect()->back()->with('error', $e->getMessage());
        }
    }


    /*public function saveElectiveSubjectAllocation(Request $request)
    {
        $studentsData = $request->student;
        DB::beginTransaction();
        try {
            $invoiceGeneratedCount = 0;

            foreach ($studentsData as $studentID => $subjects) {
                // Fetch student's academic session
                $studentSession = AcademicStudentSession::where([
                    'session_id' => $this->currentSessionId,
                    'section_id' => $request->sectionId,
                    'student_id' => $studentID
                ])->first();

                if (!$studentSession) {
                    \Log::error("Student session not found for student ID: " . $studentID);
                    continue;
                }

                // Remove previous elective subject allocations
                ElectiveSubjectsAllocation::where([
                    'student_id' => $studentID,
                    'section_id' => $request->sectionId,
                    'acc_session_id' => $this->currentSessionId
                ])->delete();

                // Insert new subject allocations
                $subjectAllocations = collect();
                foreach ($subjects as $subjectID) {
                    $subjectAllocations->push([
                        'acc_session_id' => $this->currentSessionId,
                        'student_id' => $studentID,
                        'subject_id' => $subjectID,
                        'section_id' => $request->sectionId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                ElectiveSubjectsAllocation::insert($subjectAllocations->toArray());

                // Fetch finance fees for assigned elective subjects
                $section = Section::findOrFail($request->sectionId);
                $subjectFees = collect();

                foreach ($subjects as $subjectID) {
                    $linkedSubject = AcademicLinkSubjectClass::where([
                        'acc_session_id' => $this->currentSessionId,
                        'subject_id' => $subjectID,
                        'class_id' => $section->classid
                    ])->first();

                    if ($linkedSubject) {
                        $fees = DB::table('finance_fees as ff')
                            ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                            ->where([
                                'ff.status' => 'active',
                                'ff.acc_session_id' => $this->currentSessionId,
                                'ffp.payer_type' => 'subject',
                                'ffp.payer_id' => $linkedSubject->id,
                            ])
                            ->whereNull('ff.deleted_at')
                            ->whereNull('ffp.deleted_at')
                            ->whereIn('ff.admission_type', [null, $studentSession->admission_type])
                            ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.description')
                            ->get();

                        $subjectFees = $subjectFees->merge($fees);
                    }
                }

                // **Fix: Log fetched fees**
                if ($subjectFees->isEmpty()) {
                    \Log::warning("No fees found for student ID: " . $studentID);
                    continue;
                }

                // Generate invoices for subject fees
                foreach ($subjectFees as $fee) {
                    // **Fix: Check if invoice already exists correctly**
                    $invoiceExists = FinanceInvoice::where([
                        ['fees_id', '=', $fee->id],
                        ['type', '=', "student"],
                        ['type_id', '=', $studentID],
                    ])->exists();

                    if (!$invoiceExists) {
                        // Insert invoice
                        $invoice = new FinanceInvoice();
                        $invoice->fees_id = $fee->id;
                        $invoice->invoice_id = MyHelper::invoiceIdForAll();
                        $invoice->fees_name = $fee->fees_name;
                        $invoice->description = $fee->description;
                        $invoice->type = "student";
                        $invoice->type_id = $studentID;
                        $invoice->invoice_date = $fee->invoice_date;
                        $invoice->due_date = $fee->due_date;
                        $invoice->discount_label = $fee->discount_label ?? '';
                        $invoice->discount_qty = $fee->discount_qty ?? 0;
                        $invoice->discount_type = $fee->discount_type ?? 'fixed';

                        if ($invoice->save()) {
                            $invoiceGeneratedCount++;
                            \Log::info("Invoice successfully created for student ID: " . $studentID);
                        } else {
                            \Log::error("Invoice creation failed for student ID: " . $studentID);
                        }

                        // Batch insert invoice items
                        $items = FinanceFeeItem::where('fees_id', $fee->id)->get()->map(function ($item) use ($invoice) {
                            return [
                                'invoice_id' => $invoice->id,
                                'item_name' => $item->item_name,
                                'item_description' => $item->item_description,
                                'rate' => $item->rate,
                                'qty' => $item->qty,
                                'original_tot' => $item->rate * $item->qty,
                                'fees_item_id' => $item->id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        })->toArray();
                        FinanceInvoiceItem::insert($items);

                        // Batch insert invoice taxes if enabled
                        if ($request->enableTax == 1 && isset($request->taxName) && isset($request->taxRate)) {
                            $taxes = collect();
                            foreach ($request->taxName as $key => $taxName) {
                                $taxes->push([
                                    'invoice_id' => $invoice->id,
                                    'tax_name' => $taxName,
                                    'tax_rate' => $request->taxRate[$key],
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }
                            FinanceInvoiceItemTax::insert($taxes->toArray());
                        }

                        // Update total amount in invoice
                        $invoiceTotal = MyHelper::getInvoiceTotal(Hashids::encode($invoice->id));
                        $invoice->update(['tot_amount' => $invoiceTotal]);
                    }
                }
            }

            DB::commit();
            return Redirect()->back()->with('success', "Elective/MIL subjects assigned successfully. Invoice Generated: $invoiceGeneratedCount");
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect()->back()->with('error', $e->getMessage());
        }
    }*/

    //method to show students to whom elective subject needs to be assigned
    public function showAllElectiveSubjectAllocation(Request $request){
        //dd($request->all());
        //dd($this->currentSessionId);
        $sectionID          =   Section::findOrFail($request->section);
        /*$allClassSections   =   Section::where('classid',$sectionID->classid)->get();
        $allClasses     =   Clas::where([
            ['status','active'],
        ])->orderBy('name','asc')->get();*/
        $allClasses          =   MyHelper::academic('classes',$this->currentSessionId);
        $allClassSections    =   MyHelper::academic('sections',$this->currentSessionId,$sectionID->classid);

        /*$studentGroupTypeID     =   GroupType::where('group_type','student')->first();
        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_first_name')
            ->select('df.id')
            ->first();

        $studentFirstName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentFirstNameDFid->id)
            ->where('ads.section_id',$request->section)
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
            ->where('ads.section_id',$request->section)
            ->select('si.student_id','si.value')
            ->get();*/
        $sectionStudents    =   MyHelper::allUsers("students",$this->currentSessionId,null,$request->section);
//        dd($sectionStudents['details']);
        $names = array();

        foreach ($sectionStudents['details'] as  $key=>$val)
        {
            $names[$key] = $val['roll_number'];
        }

        array_multisort($names, SORT_ASC, $sectionStudents['details']);
        //dd($sectionStudents['details']);

        $allDept    =   Department::orderBy('name', 'asc')->get();
        if ($request->department!=0){
            $deptName   =   Department::findOrFail($request->department);
            $deptName   =   $deptName->name;
        }
        else{
            $deptName="No Department";
        }
        $className      =   Clas::findOrFail($request->clas);
        $className      =   $className->name;
        $sectionName    =   Section::findOrFail($request->section);
        $sectionName    =   $sectionName->name;

        $allElectiveMILSubjectAllocation   =   ElectiveSubjectsAllocation::where([
                                                ['acc_session_id',$this->currentSessionId],
                                                ['section_id',$request->section]
                                            ])->get(['id','student_id','subject_id']);
        /*$sectionSubjects  =  Subject::where([
                                        ['subject_type','=','Elective'],
                                        ['status','=','active']
                                    ])
                                    ->orderBy('name','ASC')
                                    ->get();*/
        /*$sectionSubjects   =   DB::table('subjects as sub')
                                            ->join('session_subjects as sessSub','sub.id','=','sessSub.subject_id')
                                            ->where([
                                                ['sessSub.acc_session_id',$this->currentSessionId],
                                                ['sessSub.deleted_at',null],
                                                ['sub.deleted_at',null],
                                                ['sub.subject_type',"Elective"],
                                            ])
                                            ->orderBy('sub.name','ASC')
                                            ->select('sub.id','sub.name','sub.code')
                                            ->get();*/
        $electiveSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,$request->clas,null,null,null,null,"Elective");
       // dd($electiveSubjects);
        $milSubjectsSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,$request->clas,null,null,null,null,"MIL");
        $milElectiveSubjects    =   $electiveSubjects->merge($milSubjectsSubjects);
        //dd($electiveSubjects->merge($milSubjects));
        //dd($allElectiveMILSubjectAllocation,$milElectiveSubjects);

        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
       /* return view('students.elective-subject-allocation',[
                    //'allDept'                           =>  $allDept,
                    'milElectiveSubjects'                   =>  $milElectiveSubjects,
                    'allElectiveMILSubjectAllocation'      =>  $allElectiveMILSubjectAllocation,
                    //'deptName'                          =>  $deptName,
                    //'className'                         =>  $className,
                    //'sectionName'                       =>  $sectionName,
                    'studentFirstName'                  =>  $studentFirstName,
                    'studentLastName'                   =>  $studentLastName,
                    'show'                              =>  1,
                    'allClassSections'                  =>  $allClassSections,
                    'section'                           =>  $request->section,
                    'clas'                              =>  $request->clas,
                    'allCourses'                        =>  $allCourses,
                    'allClasses'                        =>  $allClasses
            ]); */
        return view('students.elective-subject-allocation_new',[
            //'allDept'                           =>  $allDept,
            'milElectiveSubjects'                   =>  $milElectiveSubjects,
            'allElectiveMILSubjectAllocation'      =>  $allElectiveMILSubjectAllocation,
            //'deptName'                          =>  $deptName,
            //'className'                         =>  $className,
            //'sectionName'                       =>  $sectionName,
            /*'studentFirstName'                  =>  $studentFirstName,
            'studentLastName'                   =>  $studentLastName,*/
            'show'                              =>  1,
            'allClassSections'                  =>  $allClassSections,
            'section'                           =>  $request->section,
            'clas'                              =>  $request->clas,
            'allCourses'                        =>  $allCourses,
            'allClasses'                        =>  $allClasses,
            'unique_id'                         =>  null,
            'sectionStudents'   =>  (object)$sectionStudents['details']
        ]);
    }

    //method to view elective allocation page
    public function allElectiveSubjectAllocation()
     {
        /*$allDept        =   Department::orderBy('name', 'asc')->get();
        $allClasses     =   Clas::where([
            ['status','active'],
        ])->orderBy('name','asc')->get();
        $allCourses     =   AcademicCourse::where([['status','active']])->orderBy('name','asc')->get();*/
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);

        /* return view('students.elective-subject-allocation',[  */
            /*'allDept'               =>  $allDept,*/
           /* 'sectionSubjects'       =>  null,
            'deptName'              =>  null,
            'className'             =>  null,
            'sectionName'           =>  null,
            'allTeacher'            =>  null,
            'allSubjectAllocation'  =>  null,
            'studentFirstName'      =>  array(),
            'allClasses'            =>  $allClasses,
            'show'                  =>  0,
            'allCourses'            =>  $allCourses
        ]); */
         return view('students.elective-subject-allocation_new',[
             /*'allDept'               =>  $allDept,*/
             'sectionSubjects'       =>  null,
             'deptName'              =>  null,
             'className'             =>  null,
             'sectionName'           =>  null,
             'allTeacher'            =>  null,
             'allSubjectAllocation'  =>  null,
             'unique_id'         =>  null,
             'studentFirstName'      =>  array(),
             'allClasses'            =>  $allClasses,
             'show'                  =>  0,
             'allCourses'            =>  $allCourses
         ]);

    }

    //method to delete student attachment
    public function deleteAttachment(Request $request,$id)
    {
        DB::beginTransaction();
        try
        {
            $findAttachment = Attachment::findOrFail($id);
            Storage::delete('public/attachments/' . $findAttachment->attachment_name);
            $findAttachment->delete();
            DB::commit();
            return Redirect()->back()->with('success', 'Attachment deleted successfully');
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return Redirect()->back()->with('error', 'Something went wrong');
        }
    }

    //method to save student attachment
    public function saveStudentAttachment(Request $request,$id){
        $request->validate([
            'Title'         =>      'required',
            'Description'   =>      'required',
            'attachment'    =>      'required|mimes:jpeg,jpg,png,png'
        ]);
        DB::beginTransaction();
        try {
            //extension
            $filenameWithExt=$request->file('attachment')->getClientOriginalName();
            //get file name
            $filename=pathinfo($filenameWithExt,PATHINFO_FILENAME);
            //get file extension
            $extension=$request->file('attachment')->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore=$filename.'_'.time().'.'.$extension;
            //upload image to public/attachments folder
            if ($request->file('attachment')->storeAs('public/attachments',$fileNameToStore)){
                $studentAttachment      =   new Attachment;
                $studentAttachment->student_id          =   $id;
                $studentAttachment->title               =   $request->Title;
                $studentAttachment->description         =   $request->Description;
                $studentAttachment->attachment_name     =   $fileNameToStore;
                if ($studentAttachment->save()){
                    DB::commit();
                    return Redirect()->back()->with('success', 'Document attachment saved successfully');
                }
            }
            else{
                return Redirect()->back()->with('error', 'Attachment not saved');
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return Redirect()->back()->with('error', 'Something went wrong');
        }
    }

    //method to save student incident
    public function saveStudentIncident(Request $request,$id){
        $request->validate([
            'incidentDate'      =>      'required|date',
            'incidentName'      =>      'required',
            'incidentComment'   =>      'required'
        ]);
        DB::beginTransaction();
        try {
            $studentIncident                    =       new Incident;
            $studentIncident->student_id        =       $id;
        //  $studentIncident->incident_type     =       $request->incidentType;
            $studentIncident->incident_name     =       $request->incidentName;
            $studentIncident->comment           =       $request->incidentComment;
            $studentIncident->incident_date     =       $request->incidentDate;
            $studentIncident->save();
            DB::commit();
            return Redirect()->back()->with('success', 'Incident saved successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return Redirect()->back()->with('error', 'Something went wrong');
        }
    }

    //method to save routine checkup of student
    public function saveRoutineCheckUp(Request $request,$id){
        $request->validate([
            'RoutineCheckUpDate'    =>      'required',
            'height'                =>      'required',
            'weight'                =>      'required'
        ]);
        DB::beginTransaction();
        try {
            $studentRoutineCheckUp      =   new RoutineCheckUp;
            $studentRoutineCheckUp->student_id      =   $id;
            $studentRoutineCheckUp->height          =   $request->height;
            $studentRoutineCheckUp->weight          =   $request->weight;
            $studentRoutineCheckUp->comment         =   $request->comment;
            $studentRoutineCheckUp->check_up_date   =   $request->RoutineCheckUpDate;
            $studentRoutineCheckUp->eye_left        =   $request->eye_left;
            $studentRoutineCheckUp->eye_right       =   $request->eye_right;
            $studentRoutineCheckUp->save();
            DB::commit();
            return Redirect()->back()->with('success', 'Routine checkup save successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return Redirect()->back()->with('error', 'Something went wrong');
        }
    }

    //method to save student immunization
    public function studentImmunization(Request $request){
        $checkStudentImmunization   =   Immunization::where(['student_id'=>$request->student_id,
                    'immunization_name'     =>  $request->studentImmunization
        ])->first();
        if ($checkStudentImmunization==null){
            $studentImmunization    =   new Immunization;
            $studentImmunization->student_id            =   $request->student_id;
            $studentImmunization->immunization_name     =   $request->studentImmunization;
            $studentImmunization->save();
        }
        else{
            $checkStudentImmunization->delete();
        }
        return response()->json([
                 'status' => 'success',
        ]);
    }

    //method to save student blood group
    public function studentBloodGroup(Request $request){

        $checkStudentBloodGroup     =   BloodGroup::where('student_id',$request->student_id)->first();

        if ($checkStudentBloodGroup==null){
            $studentBloodGroup      =   new BloodGroup;
            $studentBloodGroup->student_id      =   $request->student_id;
            $studentBloodGroup->blood_group     =   $request->bloodGroup;
            $studentBloodGroup->save();
            return response()->json([
                'status' => 'success',
            ]);
        }
        else{
            $checkStudentBloodGroup->blood_group    =   $request->bloodGroup;
            $checkStudentBloodGroup->update();
            dd($request->all());
            return response()->json([
                'status' => 'success',
            ]);
        }
    }

    //method to save student medical note
    public function studentMedicalNote(Request $request){
        //check if medical note exist
        $checkMedicalNote   =   MedicalNote::where('student_id',$request->student_id)->first();
        if($checkMedicalNote==null){
            $medicalNote        =   new MedicalNote;
            $medicalNote->student_id        =   $request->student_id;
            $medicalNote->medical_note      =   $request->medicalNote;
            $medicalNote->save();
        }
        else{
            $checkMedicalNote->medical_note     =   $request->medicalNote;
            $checkMedicalNote->update();
        }
        return response()->json([
            'status' => 'success',
        ]);
    }

    //method to save student medication
    public function studentMedications(Request $request){
        Medication::where('student_id',$request->student_id)->delete();
        $totalMedications=count($request->fieldValue);
        if ($request->fieldValue[0]!=null){
            for ($i=0;$i<$totalMedications;$i++){
                $studentMedication      =   new Medication;
                $studentMedication->student_id          =   $request->student_id;
                $studentMedication->medication_name     =   $request->fieldValue[$i];
                $studentMedication->save();
            }
        }
        return response()->json([
            'status' => 'success',
        ]);
    }

    //method to save student allergies
    public function studentAllergies(Request $request){
        Allergy::where('student_id',$request->student_id)->delete();
        $totalAllergies=count($request->fieldValue);
        if ($request->fieldValue[0]!=null) {
            for ($i = 0; $i < $totalAllergies; $i++) {
                $studentAllergy = new Allergy;
                $studentAllergy->student_id         =       $request->student_id;
                $studentAllergy->allergy_name       =       $request->fieldValue[$i];
                $studentAllergy->save();
            }
        }
        return response()->json([
            'status' => 'success',
        ]);
    }

    //method to show student health record
    public function showHealthRecord($id,$sess_id){
        $studentAllergies       =   Allergy::where('student_id',$id)->get();
        $studentMedications     =   Medication::where('student_id',$id)->get();
        $studentMedicalNote     =   MedicalNote::where('student_id',$id)->first();
        if ($studentMedicalNote!=null){
            $studentMedicalNote     =   $studentMedicalNote->medical_note;
        }
        else{
            $studentMedicalNote=null;
        }
        $studentBloodGroup      =   BloodGroup::where('student_id',$id)->first();
        if ($studentBloodGroup!=null){
            $studentBloodGroup      =   $studentBloodGroup->blood_group;
        }
        else{
            $studentBloodGroup  =   null;
        }
        $studentImmunization    =   Immunization::where('student_id',$id)->get();
        $studentAttachment      =   Attachment::where('student_id',$id)->get();

        $studentRoutineCheckUpLogs  =   RoutineCheckUp::where('student_id',$id)->orderby('check_up_date','desc')->get();
        $studentIncidentLogs        =   Incident::where('student_id',$id)->orderby('incident_date','desc')->get();
        $singleDetail     =   AdmittedStudent::findOrFail($id);
        $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($id,"student",$sess_id);
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();
        /* return view('students.health-record1',[
            'student_id'                    =>  $id,
            'studentAllergies'              =>  $studentAllergies,
            'studentMedicalNote'            =>  $studentMedicalNote,
            'studentMedications'            =>  $studentMedications,
            'studentBloodGroup'             =>  $studentBloodGroup,
            'studentImmunization'           =>  $studentImmunization,
            'studentRoutineCheckUpLogs'     =>  $studentRoutineCheckUpLogs,
            'studentIncidentLogs'           =>  $studentIncidentLogs,
            'studentAttachment'             =>  $studentAttachment,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
        ]); */

        return view('students.health-record1_new',[
            'student_id'                    =>  $id,
            'studentAllergies'              =>  $studentAllergies,
            'studentMedicalNote'            =>  $studentMedicalNote,
            'studentMedications'            =>  $studentMedications,
            'studentBloodGroup'             =>  $studentBloodGroup,
            'studentImmunization'           =>  $studentImmunization,
            'studentRoutineCheckUpLogs'     =>  $studentRoutineCheckUpLogs,
            'studentIncidentLogs'           =>  $studentIncidentLogs,
            'studentAttachment'             =>  $studentAttachment,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
            'parent_image'            =>  $parent_image,
            'sess_id'                =>  $sess_id,
        ]);
    }

    //method to assign elective subject to a student
    public function electiveSubjectAllocations(Request $request){
        $checkAlreadyAlloted    =   ElectiveSubjectsAllocation::where([
                        'student_id'    =>  $request->student_id,
                        'subject_id'    =>  $request->subjectId
                        ])->first();
        if($checkAlreadyAlloted==null){
            $studentElectiveSubjectAllocate     =   new ElectiveSubjectsAllocation;
            $studentElectiveSubjectAllocate->student_id     =   $request->student_id;
            $studentElectiveSubjectAllocate->subject_id     =   $request->subjectId;
            $studentElectiveSubjectAllocate->save();

            $findSubject    =   Subject::findOrFail($request->subjectId);
            $subject        =   $findSubject->name;

            return response()->json([
                    'status'        =>      'success',
                    'subject'       =>      $subject
            ]);
        }
        else{
            return response()->json([
                    'status'        =>      'error'
            ]);
        }
    }

    //method to assign elective subject to students in bulk
    public function multipleElectiveSubjectAllocations(Request $request){

//        if (!is_array($request->subjectId)){
//
//            //Todo delete all allocation
//            $checkAlreadyAlloted    =   ElectiveSubjectsAllocation::where('student_id',$request->student_id)->delete();
//            return response()->json([
//                        'status' => 'success',
//            ]);
//        }
//        else
            if (is_array($request->subjectId)){
            //dd($request->all());
//            $checkAlreadyAllotted   =   ElectiveSubjectsAllocation::where('student_id',$request->student_id)->delete();
            $recordCantAllocateSubjectID[]  =   null;
            foreach ($request->subjectId as $index=>$si){
                //todo check if elective subject limit exceed or not
                $totalElectiveSubjectAllotted       =   ElectiveSubjectsAllocation::where('subject_id',$si)->count();
                $electiveSubjectStudentLimit        =   Subject::findOrFail($si);
                if ($electiveSubjectStudentLimit->student_limit>$totalElectiveSubjectAllotted){
                    $studentElectiveSubjectAllocate     =   new ElectiveSubjectsAllocation;
                    $studentElectiveSubjectAllocate->student_id     =   $request->student_id;
                    $studentElectiveSubjectAllocate->subject_id     =   $si;
                    $studentElectiveSubjectAllocate->save();
                }
                else{
                    $recordCantAllocateSubjectID[]      =   $si;
                }
            }
            return response()->json([
                        'status'    =>      'success',
                        'not'       =>      $recordCantAllocateSubjectID
            ]);
        }
    }

    //method to change student's section
    public function changeStudentSection(Request $request){
        //admitted
      //  dd($request->all());
        DB::beginTransaction();
        try {
            $changeSection = AdmittedStudent::findOrFail($request->student_id);

            $stdCls =   Section::findOrFail($changeSection->section_id,['classid']);
            $accClsSubLk    =   AcademicLinkSubjectClass::where([
                'acc_session_id'    =>  $request->sess_id,
                'class_id'      =>  $stdCls->classid,
            ])
                ->pluck('id');
//            dd($accClsSubLk);
            $assClsSubLk    =   AssessmentClassSubjectLink::where([
                'section_id'    =>  $changeSection->section_id
            ])
                ->whereIn('acc_link_sub_cls_id',$accClsSubLk)
                ->pluck('id');
//            dd($assClsSubLk);
            $stdAssGradeValue   =   StudentAssessmentGradeValue::where([
                'student_id'    =>  $request->student_id
            ])
                ->whereIn('ass_cls_sub_lk_id',$assClsSubLk)
                ->pluck('id');
//            dd($stdAssGradeValue);
            if (count($stdAssGradeValue)>0){
                return response()->json([
                    'status' => 'error',
                    'message' => "Can't change section. Examination Mark exists."
                ]);
            }
            else {
                $changeSection->section_id = $request->section_id;
                $changeSection->update();
                //session
                $updateSessionStudent = AcademicStudentSession::where('id', $changeSection->session_id)->update(['section_id' => $request->section_id]);
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Section Saved Successful'
                ]);
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    //method to update student value
    public function fieldValueUpdateStudent(Request $request){
       // dd($request->all());
        try {
            $updateFieldValueStudent    =   StudentInsert::where('dynamic_field_id',$request->field_id)
                ->where('student_id',$request->student_id)
                ->first();
            if ($request->exists('type')){
                dd($request->all());
            }

            if ($updateFieldValueStudent==null){
                $newInsert      =   new StudentInsert;
                $newInsert->student_id          =   $request->student_id;
                $newInsert->dynamic_field_id    =   $request->field_id;
                $newInsert->value               =   $request->field_value;
                $newInsert->save();
            }
            else{
                $updateFieldValueStudent->value  =  $request->field_value;
                $updateFieldValueStudent->update();
            }

            $academicStudentSessions = AcademicStudentSession::where([
                'session_id' => $this->currentSessionId,
                'student_id' => $request->student_id
            ])->first();

            $dynamic_field = DynamicField::where(['id' => $request->field_id])->first();
            if($dynamic_field->label_name == "Roll No") {
                $updateRollno = AcademicStudentSession::findOrFail($academicStudentSessions->id);
                $updateRollno->roll_no = $request->field_value;
                $updateRollno->update();
            }


            return response()->json([
                'status'    =>  'success',
                'message'   =>  'Saved/updated Successful'
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function fieldValueUpdateStudentFile(Request $request){
//        dd($request->all());
        /*if($request->ajax()){
            dd('yes');
        }
        dd('no');*/
        try {
            $updateFieldValueStudent    =   StudentInsert::where('dynamic_field_id',$request->field_id)
                ->where('student_id',$request->student_id)
                ->first();
            //dd($updateFieldValueStudent);

            $mypath = Storage::putFile('public/pre-admission/photos', $request->field_value);
            $image_unique_id = explode('/', trim($mypath, '/'))[3];

            if ($updateFieldValueStudent==null){
                $newInsert      =   new StudentInsert;
                $newInsert->student_id          =   $request->student_id;
                $newInsert->dynamic_field_id    =   $request->field_id;
                $newInsert->value               =   $image_unique_id;
                $newInsert->save();
            }
            else{
                if($updateFieldValueStudent->value <> null){
                    Storage::delete('public/pre-admission/photos/'. $updateFieldValueStudent->value);
                }
                $updateFieldValueStudent->value  =  $image_unique_id;
                $updateFieldValueStudent->update();
            }
            return response()->json([
                'status'    =>  'success',
                'message'   =>  'Saved/updated Successful'
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function studentHome($id,$sess_id){
     //   dd($sess_id);
        $timeTable = [];
        $currentSession = $sess_id;

        $academic_student_sessions = AcademicStudentSession::where(['session_id'=>$currentSession])->first();

        $sectionId = AdmittedStudent::where(['id' => $id/*, 'session_id'=>$academic_student_sessions->id*/])->first();
   //     dd($sectionId);
        $sectionTimeSetId   =   SectionTimeSet::where([
            'section_id'    =>  $sectionId->section_id,
            'acc_session_id'    =>  $currentSession
        ])->first();
        if (!$sectionTimeSetId){
            return redirect()->back()->with('error','TimeSet not assigned for this Class');
        }
        $todayDate = Carbon::now()->format('Y-m-d');
        $timeSets = TimeSetPeriod::where([
            'time_set_id'   =>  $sectionTimeSetId->time_sets_id
        ]) ->orderBy('start_time','ASC')->get();

        $attendance = DB::table('section_time_tables')
            ->join('student_attendances','student_attendances.day_period_id','section_time_tables.id')
            ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
            ->where([
                'section_time_tables.section_id' => $sectionId->section_id,
                'section_time_tables.date' => $todayDate,
                'student_attendances.student_id' => $id
            ])
            ->select(
                'attendance_statuses.status_name',
                'attendance_statuses.status_code',
                'attendance_statuses.status_color',
                'section_time_tables.period_id',
                'section_time_tables.id as timeTableId',
                'student_attendances.*'
            )
            ->get();

        $todays = DB::table('section_time_tables')
            ->join('time_set_periods','time_set_periods.id','section_time_tables.period_id')
            ->join('subjects','subjects.id','section_time_tables.subject_id')
            ->join('school_rooms','school_rooms.id','section_time_tables.room_id')
            ->where([
                'section_time_tables.section_id' => $sectionId->section_id,
                'section_time_tables.date' => $todayDate
            ])
            ->orderBy('start_time','ASC')
            ->select(
                'section_time_tables.*',
                'subjects.name as subject',
                'subjects.id as subject_id',
                'subjects.subject_type as subject_type',
                'school_rooms.room_number',
                'time_set_periods.id as period_id',
                'time_set_periods.period_name as period_name',
                'time_set_periods.start_time',
                'time_set_periods.end_time',
                'time_set_periods.break'
            )
            ->get();

        $elective = ElectiveSubjectsAllocation::where([
            'student_id' => $id,
            'acc_session_id' => $sess_id,
            'section_id' => $sectionId->section_id
        ])->get();

        foreach ($todays as $today)
        {
            if($today->break == 0)
            {
                if($today->subject_type == "Elective")
                {
                    foreach($elective as $ele)
                    {
                        if($ele->subject_id == $today->subject_id)
                        {
                            $detail  =  [];
                            $detail['teacher_id'] = $today->teacher_id;
                            $detail['subject'] = $today->subject;
                            $detail['room_id'] = $today->room_id;
                            $detail['room'] = $today->room_number;
                            $detail['period'] = $today->period_name;
                            $detail['period_id'] = $today->period_id;
                            $detail['start_time'] = $today->start_time;
                            $detail['end_time'] = $today->end_time;
                            $detail['break'] = $today->break;
                            $detail['subject_type'] = $today->subject_type;

                            $timeTable[]  =  $detail;
                        }
                    }
                }
                else
                {
                    $detail  =  [];
                    $detail['teacher_id'] = $today->teacher_id;
                    $detail['subject'] = $today->subject;
                    $detail['room_id'] = $today->room_id;
                    $detail['room'] = $today->room_number;
                    $detail['period'] = $today->period_name;
                    $detail['period_id'] = $today->period_id;
                    $detail['start_time'] = $today->start_time;
                    $detail['end_time'] = $today->end_time;
                    $detail['break'] = $today->break;
                    $detail['subject_type'] = $today->subject_type;

                    $timeTable[]  =  $detail;
                }
            }
        }
        $singleDetail     =   AdmittedStudent::findOrFail($id);
        $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($id,"student",$sess_id);
  //      dd($studentDetails);
        if ($studentDetails['parents']==null){
            return redirect()->back()->with('error','Student is from previous session');
        }
        $studentRoutineCheckUpLogs  =   RoutineCheckUp::where('student_id',$id)->orderby('check_up_date','desc')->get();
        $studentIncidentLogs        =   Incident::where('student_id',$id)->orderby('incident_date','desc')->get();
        $studentHeight  =   Incident::where('student_id',$id)->where('incident_name' , 'height')->get()->last();
        $studentWeight  =   Incident::where('student_id',$id)->where('incident_name' , 'weight')->get()->last();
        $studentBmi  =   Incident::where('student_id',$id)->where('incident_name' , 'bmi')->get()->last();
        $incidentFever         =   Incident::where('student_id',$id)->where('incident_name' , 'fever')->get()->last();
        $incidentHeartRate         =   Incident::where('student_id',$id)->where('incident_name' , 'heart rate')->get()->last();
        $incidentPressureLow   =   Incident::where('student_id',$id)->where('incident_name' , 'blood pressure low')->get()->last();
        $incidentPressureHigh  =   Incident::where('student_id',$id)->where('incident_name' , 'blood pressure high')->get()->last();
        $library = BookCopy::all();
        $libraryIssue = BookCopy::where('book_copy_status','issued')->get();
        $libraryAvailable = BookCopy::where('book_copy_status','available')->get();
        $libraryPending = BookIssue::where(['bi_status' => 'issued','book_return_date' => null])
            ->where('book_issued_to','<',Carbon::now())
            ->get();
       $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

       $Session = AcademicSession::where(['id' => $sess_id])->first();
       $student_present = DB::table('student_attendances')
           ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
           ->where([
               'student_attendances.student_id' => $id,
               'attendance_statuses.status_name' => "Present",
               'attendance_statuses.type'        => "student",
           ])
           ->whereBetween('attendance_date', [$Session->start_date, $Session->end_date])
           ->count();

        $student_absent = DB::table('student_attendances')
            ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
            ->where([
                'student_attendances.student_id' => $id,
                'attendance_statuses.status_name' => "Absent",
                'attendance_statuses.type'        => "student",
            ])
            ->whereBetween('attendance_date', [$Session->start_date, $Session->end_date])
            ->count();

        $invoice = $total_invoice_amt_paid  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
            ->where([
                'fi.type'  =>  "student",
                'fi.type_id'   =>  $id,
                'finance_fees.acc_session_id'   =>  $sess_id
            ])->count();

        $total_invoice_amt_paid  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
            ->where([
                'fi.type'  =>  "student",
                'fi.type_id'   =>  $id,
                'finance_fees.acc_session_id'   =>  $sess_id
            ])
            ->sum('tot_paid_amount');

        $total_invoice_amt_due_till_today  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
            ->where([
                'fi.type'  =>  "student",
                'fi.type_id'   =>  $id,
                'finance_fees.acc_session_id'   =>  $sess_id,
                'fi.tot_paid_amount'    =>  0
            ])
            ->whereDate('fi.invoice_date','<',Carbon::now())
            ->sum('tot_amount');

//        dd($studentDetails);
        return view('students.student-home',[
            'student_id'                =>  $id,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
            'timeTable'        => $timeTable,
            'timeSets'         => $timeSets,
            'attendance'       => $attendance,
            'studentRoutineCheckUpLogs'     =>  $studentRoutineCheckUpLogs,
            'library'          => $library,
            'libraryIssue'     => $libraryIssue,
            'libraryPending'   => $libraryPending,
            'libraryAvailable' => $libraryAvailable,
            'studentIncidentLogs'     =>  $studentIncidentLogs,
            'incidentFever'           =>  $incidentFever,
            'incidentPressureLow'     =>  $incidentPressureLow,
            'incidentPressureHigh'    =>  $incidentPressureHigh,
            'incidentHeartRate'       =>  $incidentHeartRate,
            'studentHeight'                  =>  $studentHeight,
            'studentWeight'                  =>  $studentWeight,
            'studentBmi'                  =>  $studentBmi,
            'parent_image'                  =>  $parent_image,
            'sess_id'                  =>  $sess_id,
            'student_present'                 =>  $student_present,
            'student_absent'                  =>  $student_absent,
            'invoice'                         =>  $invoice,
            'total_invoice_amt_paid'                  =>  $total_invoice_amt_paid,
            'total_invoice_amt_due_till_today'        =>  $total_invoice_amt_due_till_today,
        ]);

    }

    //method to view single student detail
    public function detailStudent($id,$sess_id){
        $allClasses     =   MyHelper::academic("classes",$sess_id);
        $singleDetails   =   AdmittedStudent::findOrFail($id);
        $singleDetail   =   AcademicStudentSession::where(['student_id' => $id, 'session_id' => $sess_id])->first();
     //   dd($singleDetail);
        $std_sess_details = AcademicStudentSession::findOrFail($singleDetail->id,['id','admission_type']);
//        dd($std_sess_details);
     //   $sectionName    =   Section::findOrFail($singleDetail->section_id);
        $sectionName    =   Section::join('session_sections','session_sections.section_id','sections.id')
            ->where(['session_sections.acc_session_id' => $sess_id, 'sections.id' => $singleDetail->section_id])->first();
        $className      =   Clas::findOrFail($sectionName->classid);
        $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($id,"student",$sess_id);
       // dd($studentDetails);
        $parent_image = ParentGuardian::where('id',$singleDetails->id)->select('father_image','mother_image')->first();

        $details1 = DB::table('student_inserts as si')
            ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
            ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
            ->join('field_types as ft', 'df.field_type_id', 'ft.id')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            ->where([
                'si.student_id' =>  $id,
                'si.deleted_at' =>  null,
                'df.deleted_at'     => null,
                'dg.deleted_at'     => null,
                'ft.deleted_at'     => null,
                'fr.deleted_at'     => null,
            ])
            ->whereIn('ft.field_type',['text','textarea','file'])
            //->where('df.field_id','<>','student_photo')
            //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
            ->select('fr.rule_type','df.dynamic_group_id','df.label_name',DB::raw("null as foid"),'ft.field_type as ftype','si.value','df.id as dfid','df.char_limit')
            ->get();
        $details2 = DB::table('student_inserts as si')
            ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
            ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
            ->join('field_types as ft', 'df.field_type_id', 'ft.id')
            ->leftjoin('field_options as fo', 'fo.id', 'si.value')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            ->where([
                'si.student_id' =>  $id,
                'si.deleted_at' =>  null,
                'df.deleted_at'     => null,
                'dg.deleted_at'     => null,
                'ft.deleted_at'     => null,
                'fo.deleted_at'     => null,
                'fr.deleted_at'     => null,
            ])
            ->whereIn('ft.field_type',['select','radio','checkbox'])
            //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
            ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','si.value','df.id as dfid')
            ->get();
      //  dd($details1);
        $details    =   $details1->merge($details2);
//        dd($details);

        $coreSubjects   =   MyHelper::academic("subjects",$sess_id,$className->id,null,null,null,null,"Core");
//dd($coreSubjects);
        /*$sectionElectiveSubjects        =   Subject::where([
            ['subject_type','=','Elective'],
            ['status','=','active'],
        ])->orderBy('name','ASC')->get();
        $allAllotedElectiveSubjects     =   ElectiveSubjectsAllocation::all();*/

        $allSectionOfClass  =   MyHelper::academic("sections",$sess_id);
//        $allSectionOfClass  =   MyHelper::academic("sections",$sess_id,$className->id);

        $allottedElectiveSubjects=DB::table('subjects')
            ->join('elective_subjects_allocations as esa','subjects.id','esa.subject_id')
            ->where([
                'esa.student_id'    =>  $id,
                'esa.acc_session_id'    =>  $sess_id,
                'esa.section_id'    =>  $singleDetail->section_id,
                'esa.deleted_at'    =>  null,
            ])
            ->select('subjects.name','subjects.subject_type as subType')
            ->orderBy('subjects.name','asc')
            ->get();
        //dd($allottedElectiveSubjects);

        $allElectiveSubjects = DB::select('select id,name from subjects where subjects.subject_type="Elective" and id not in (select subjects.id from subjects join elective_subjects_allocations as esa where (esa.subject_id=subjects.id  and esa.student_id=:studentid) and subjects.subject_type="Elective")', ['studentid'=>$id]);
        //$allElectiveSubjects = DB::select('select id,name from subjects where subjects.subject_type="Elective" and subjects.sectionid=:secid and id not in (select subjects.id from subjects join elective_subjects_allocations as esa where (esa.subject_id=subjects.id  and esa.student_id=:studentid) and subjects.sectionid=:secidd and subjects.subject_type="Elective")', ['secidd' => $singleDetail->section_id,'secid' => $singleDetail->section_id,'studentid'=>$id]);

        $groupType = GroupType::where('group_type', "student")->first();
        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
                            'group_type_id' =>  $groupType->id,
                            'status'        =>  "active"
                        ])->get();

        //dynamic group & dynamic field join
        $allDynamicFields=DB::table('dynamic_fields as df')
                    ->join('dynamic_groups as dg', 'dg.id', 'df.dynamic_group_id')
                    ->join('field_types as ft', 'ft.id', 'df.field_type_id')
                    ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                    ->where([
                        'dg.group_type_id'  =>  $groupType->id,
                        'dg.deleted_at'     =>  null,
                        'df.deleted_at'     =>  null,
                        'df.status'         =>  "active",
                        'dg.status'         =>  "active",
                    ])
                    ->orderBy('df.position',"ASC")
                    ->select('fr.rule_type','df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id','df.field_id','df.char_limit','fr.rule_type')
                    ->get();

        //dd($allDynamicFields);
        $studentParent=null;
        //dd($singleDetails->parent_id);
        if ($singleDetails->parent_id<>null){
            $studentParent  =   ParentGuardian::findOrFail($singleDetails->parent_id);
            $studentParent->user_name   =   Login::where([
                'user_type' =>  'parent',
                'user_id'   =>  $singleDetails->parent_id
            ])->pluck('username')->first();
        }

        $options=FieldOption::all();

        /*$studentPhotoDFid= \Illuminate\Support\Facades\DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupType->id)
            ->where('df.field_id','student_photo')
            ->select('df.id')
            ->first();

        $studentPhoto= \Illuminate\Support\Facades\DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentPhotoDFid->id)
            ->where('si.student_id',$id)
            ->select('si.student_id','si.value')
            ->first();*/



        /*return view("students.student-details1",[
            'sectionName'               =>  $sectionName,
            'className'                 =>  $className,
            'details'                   =>  $details,
            'allottedElectiveSubjects'  =>  $allottedElectiveSubjects,
            'singleDetail'              =>  $singleDetail,
            'dynamicGroup'              =>  $dynamicGroup,
            'allDynamicFields'          =>  $allDynamicFields,
            'allElectiveSubjects'       =>  $allElectiveSubjects,
            'coreSubjects'              =>  $coreSubjects,
            //'deptName'                  =>  $deptNameOnly,
            //'allDept'                   =>  $allDept,
            //'allClassOfDept'            =>  $allClassOfDept,
            'allSectionOfClass'         =>  $allSectionOfClass, */
            /*'sectionElectiveSubjects'   =>  $sectionElectiveSubjects,
            'allAllotedElectiveSubjects'=>  $allAllotedElectiveSubjects,*/
          /*  'options'                   =>  $options,
            'studentParent'             =>  $studentParent,
            'allClasses'                =>  $allClasses,
            'student_id'                =>  $id,
            //'studentPhoto'              =>  $studentPhoto,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
            'type'                      =>  "student",
        ]); */
        return view("students.student-details1_new",[
            'sectionName'               =>  $sectionName,
            'className'                 =>  $className,
            'details'                   =>  $details,
            'allottedElectiveSubjects'  =>  $allottedElectiveSubjects,
            'singleDetail'              =>  $singleDetails,
            'dynamicGroup'              =>  $dynamicGroup,
            'allDynamicFields'          =>  $allDynamicFields,
            'allElectiveSubjects'       =>  $allElectiveSubjects,
            'coreSubjects'              =>  $coreSubjects,
            //'deptName'                  =>  $deptNameOnly,
            //'allDept'                   =>  $allDept,
            //'allClassOfDept'            =>  $allClassOfDept,
            'allSectionOfClass'         =>  $allSectionOfClass,
            /*'sectionElectiveSubjects'   =>  $sectionElectiveSubjects,
            'allAllotedElectiveSubjects'=>  $allAllotedElectiveSubjects,*/
            'options'                   =>  $options,
            'studentParent'             =>  $studentParent,
            'allClasses'                =>  $allClasses,
            'student_id'                =>  $id,
            //'studentPhoto'              =>  $studentPhoto,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
            'type'                      =>  "student",
            'parent_image'              =>  $parent_image,
            'sess_id'                   =>  $sess_id,
            'std_sess_details'          =>  $std_sess_details
        ]);
    }

    //method to change radio dynamic field options
    public function changeRadioOption(Request $request){
        //dd($request->all());
        $updateFieldValue   =   StudentInsert::where('dynamic_field_id',$request->dynamicFieldID)
                                    ->where('student_id',$request->studentID)
                                    ->first();
        if ($updateFieldValue==null){
            $newInsert      =   new StudentInsert;
            $newInsert->student_id          =   $request->studentID;
            $newInsert->dynamic_field_id    =   $request->dynamicFieldID;
            $newInsert->value               =   $request->fieldOption;
            $newInsert->save();
        }
        else{
            $updateFieldValue->value        =   $request->fieldOption;
            $updateFieldValue->update();
        }
        return response()->json();
    }

    //method to change check box dynamic field options
    public function changeCheckBoxOption(Request $request){
        $updateFieldValue   =   StudentInsert::where('dynamic_field_id',$request->dynamicFieldID)
                                ->where('student_id',$request->studentID)
                                ->where('value',$request->fieldOption)
                                ->first();
        if ($updateFieldValue==null){
            $newInsert=new StudentInsert;
            $newInsert->student_id          =   $request->studentID;
            $newInsert->dynamic_field_id    =   $request->dynamicFieldID;
            $newInsert->value               =   $request->fieldOption;
            $newInsert->save();
        }
        else{
            $updateFieldValue->delete();
        }
        return response()->json();
    }

    //method to change select box dynamic field options
    public function changeSelectBoxOption(Request $request){
        //dd($request->all());
        $updateFieldValue=StudentInsert::where('dynamic_field_id',$request->dynamicFieldID)
                ->where('student_id',$request->studentID)
                ->first();
        if ($updateFieldValue==null){
            if ($request->fieldOption<>null) {
                $newInsert = new StudentInsert;
                $newInsert->student_id = $request->studentID;
                $newInsert->dynamic_field_id = $request->dynamicFieldID;
                $newInsert->value = $request->fieldOption;
                $newInsert->save();
                return response()->json([
                    'status' => "success",
                    'message' => "Details updated successfully"
                ]);
            }
            else{
                return response()->json([
                    'status' => "error",
                    'message' => "Field value null"
                ]);
            }
        }
        else{
            if ($request->fieldOption<>null) {
                $updateFieldValue->value = $request->fieldOption;
                $updateFieldValue->update();
                return response()->json([
                    'status' => "success",
                    'message' => "Details updated successfully"
                ]);
            }
            else{
                if ($updateFieldValue->delete()){
                    return response()->json([
                        'status' => "success",
                        'message' => "Unallocated successfully"
                    ]);
                }
            }
        }

    }

    //method to view all student applicants
    public function AdmissionApplications(Request $request){
        //dd($request->all());
        $currSessId =   $this->currentSessionId;
        $sectionId  =   null;
        $classId    =   null;
        $show       =   0;
        $allSections    =   null;
        if ($request->exists('mysession')){
            $currSessId =   $request->mysession;
            $sectionId  =   $request->section;
            $classId    =   $request->clas;
            $show       =   1;
            $allSections    =   MyHelper::academic('sections',$currSessId,$classId);
        }

        $allCourses  =   MyHelper::academic('courses',$currSessId);
        $allClasses  =   MyHelper::academic('classes',$currSessId);
        //dd('before all applications');
        if ($sectionId<>null) {
//            dd($sectionId);
            $allStudents = MyHelper::allUsers('students', $currSessId, null, $sectionId,null,'all');
            $names = array();

            foreach ($allStudents['details'] as  $key=>$val)
            {
                $names[$key] = $val['roll_number'];
            }

            array_multisort($names, SORT_ASC, $allStudents['details']);

             //        dd($allStudents['details']);
        }
        else {
            $allStudents =   MyHelper::allUsers('students',$currSessId,null,$sectionId,12,'all');
//            dd($allStudents);
        }
     //   dd($allStudents);
        //dd('after all applications');

        $allSession  =   AcademicSession::where('status','active')->orderBy('start_date','DESC')->get(['id','session_name']);
       /* return view("students.applications",[
                    'allSession'        =>  $allSession,
                    'applications'      =>  $allStudents['details'],
                    'selectedSessId'    =>  $currSessId,
                    'allCourses'        =>  $allCourses,
                    'allClasses'        =>  $allClasses,
                    'show'              =>  $show,
                    'classId'           =>  $classId,
                    'sectionId'         =>  $sectionId,
                    'allSections'       =>  $allSections,
                    'unique_id'         =>  null,
        ]); */
        return view("students.applications_new",[
            'allSession'        =>  $allSession,
            'applications'      =>  $allStudents['details'],
            'selectedSessId'    =>  $currSessId,
            'allCourses'        =>  $allCourses,
            'allClasses'        =>  $allClasses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,
            'unique_id'         =>  null,
        ]);
    }

    //method to save new student
    public function saveNewStudent(Request $request){
 //       dd($request->all());
        $fees_start_date    =   $request->fees_start_date;
        if ($request->exists('merge_parent_id')){
            $merge_parent_id    =   $request->merge_parent_id;
        }
        else{
            $merge_parent_id    =   null;
        }
        if ($merge_parent_id==null) {
            //otp
            $arr = $request->otp;
//            dd($arr);
            foreach ($arr as $key => $value) {
                if ($value!==null) {
                    if ($request->$key) {
                        if (!mobileVerificationOtp::where(['phone' => $request->$key, 'otp' => $value, 'status' => 1])->exists()) {
                            return Redirect()->back()->with('fail', 'Please Verify Your Phone Number');
                        }
                    } else {
                        return Redirect()->back()->with('fail', 'Please Verify Your Phone Number');
                    }
                }
            }
        }
//        dd('aa');

        if ($merge_parent_id==null) {
            //find parents dynamic field Ids: father name, mother name, parent email, parent email.
            $retrieveParentsDF = DynamicField::
                        where('field_id', '=', 'parent_mother_name')
                            ->orWhere('field_id', '=', 'parent_father_name')
                            ->orWhere('field_id', '=', 'parent_email')
                            ->orWhere('field_id', '=', 'parent_phone')
                            ->select('id as DFid', 'field_id as parentValue')
                            ->get();
        }

        $keyValues = [];
        $groupType = GroupType::where('group_type', 'student')->first();
        /*$df = DB::table('dynamic_fields')
                                ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
                                ->where('dynamic_groups.group_type_id',$gt->id)
                                ->where('dynamic_fields.status','active')
                                ->select('dynamic_fields.id','dynamic_fields.label_name')
                                ->get();*/
        if ($merge_parent_id==null) {
            $df = DB::table('dynamic_fields')
                ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
                ->where([
                    'dynamic_groups.group_type_id' => $groupType->id,
                    'dynamic_groups.deleted_at' => null,
                    'dynamic_fields.deleted_at' => null,
                    'dynamic_fields.status' => "active",
                    'dynamic_groups.status' => "active",
                ])
                /*->where('dynamic_groups.group_type_id',$gt->id)
                ->where('dynamic_groups.status',"active")
                ->where('dynamic_fields.status','active')*/
                ->select('dynamic_fields.id', 'dynamic_fields.label_name')
                ->get();
        }
        else{
            $df = DB::table('dynamic_fields')
                ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
                ->where([
                    'dynamic_groups.group_type_id' => $groupType->id,
                    'dynamic_groups.deleted_at' => null,
                    'dynamic_fields.deleted_at' => null,
                    'dynamic_fields.status' => "active",
                    'dynamic_groups.status' => "active",
                ])
                ->where('dynamic_groups.id','<>',9)
                ->select('dynamic_fields.id', 'dynamic_fields.label_name')
                ->get();
        }

        foreach ($df as $singleFormData) {
            $validationRules = "";
            if (DynamicField::where('id', $singleFormData->id)->exists()) {
                //find All the field rules
                /*$fieldRules = DB::table('dynamic_fields')
                    ->join('field_rules', 'dynamic_fields.field_rule_id', 'field_rules.id')
                    ->where('dynamic_fields.id', $singleFormData->id)
                    ->where('dynamic_fields.field_rule_id', '<>', NULL)
                    ->first();*/
                $fieldRules = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields', 'dynamic_fields.dynamic_group_id', 'dg.id')
                    ->join('field_rules', 'dynamic_fields.field_rule_id', 'field_rules.id')
                    ->where('dynamic_fields.id', $singleFormData->id)
                    ->where('dynamic_fields.status','active')
                    ->where('dg.status','active')
                    ->where('dynamic_fields.field_rule_id', '<>', NULL)
                    ->first();
                if ($fieldRules) {
                    $value = $fieldRules->rule_type;
                    if ($value == "date") {
                        $validationRules = 'date';
                    } elseif ($value == "number") {
                        $validationRules = 'numeric';
                    } elseif ($value == "text") {
                        $validationRules = 'regex:/^[a-zA-Z0-9.,-:;\s]+$/';
                        //$validationRules = 'regex:/^[a-zA-Z0-9\s]+$/';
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
                }
                $mx = $singleFormData->id;
                $additionalRequest[$singleFormData->label_name]= $request->$mx;
                $keyValues[$singleFormData->label_name] = $validationRules;
            }
        }

        $request->merge($additionalRequest);
        //$array1['department'] = 'required';
        $array2['clas'] = 'required|exists:classes,id';
        $array3['section'] = 'required|exists:sections,id';
        $array3['admission_type'] = 'required';

        $finalArray = array_merge($array3,$keyValues);
        //$finalArray = array_merge($array1,$array3,$keyValues);
        //dd($finalArray);
        $validatedData=$request->validate($finalArray);

        $neededFormData = $request->except(['department', 'clas', '_token']);
        //dd('aa');
        DB::beginTransaction();
        try{

            $studentAdmitted = new AdmittedStudent;
            foreach ($neededFormData as $key => $value) {
                if ($key == "section") {
                    $studentAdmitted->section_id = $value;
                }
            }
            $studentAdmitted->save();

            $id = $studentAdmitted->id;
            $rollNo = AdmittedStudent::findOrFail($id);
            $rollNo->roll_no = "roll_no_" . $id;


            //start student activity
            $newStudentPrivateMessage=  new StudentActvity;
            $newStudentPrivateMessage->student_id       =   $id;
            $newStudentPrivateMessage->activity_type    =   "profile";
            $newStudentPrivateMessage->message          =   "profile created";
            $newStudentPrivateMessage->save();
            //end student activity

            if ($merge_parent_id==null) {
                $newParentInsert = new ParentGuardian;
            }
            $parentPhone    =   "";
            foreach ($neededFormData as $key => $value) {
                $check=0;
                if (is_numeric($key)) {
                    if ($merge_parent_id==null) {
                        foreach ($retrieveParentsDF as $parentDF) {
                            if ($key == $parentDF->DFid) {
                                $parentValue = $parentDF->parentValue;
                                $check++;

                                if ($parentValue == "parent_father_name") {
                                    $newParentInsert->father_name = $value;
                                } else if ($parentValue == "parent_mother_name") {
                                    $newParentInsert->mother_name = $value;
                                } else if ($parentValue == "parent_email") {
                                    $newParentInsert->email = $value;
                                } else if ($parentValue == "parent_phone") {
                                    $newParentInsert->mobile = $value;
                                    $parentPhone = $value;
                                }
                            }
                        }
                    }
                    if ($check == 0) {
                        if (!is_array($value)) {
                            if ($value<>null) {



                                $studentValue = new StudentInsert;
                                //$studentValue->pre_admission_id = null;
                                $studentValue->dynamic_field_id = $key;
                                //$studentValue->value            = $value;
                                if ($request->hasFile($key)) {
                                    $mypath = Storage::putFile('public/pre-admission/photos', $request->$key);
                                    $image_unique_id = explode('/', trim($mypath, '/'))[3];
                                    $studentValue->value = $image_unique_id;
                                } else {
                                    if($request->exists('adm_no_id')){
                                        if ($request->adm_no_id==$key){
                                            if(DB::table('student_inserts')->where([
                                               'dynamic_field_id'   => $key,
                                                'value' => $value
                                            ])->exists()){
                                                DB::rollBack();
                                                return redirect()->back()->with('error',"Admission No Already Taken");
                                            }
                                        }
                                    }
                                    $studentValue->value = $value;
                                }
                                $studentValue->student_id = $id;
                                $studentValue->save();
                            }
                        } elseif (is_array($value)) {
                            foreach ($value as $k => $v) {
                                if ($v <> null) {
                                    $studentValue = new StudentInsert;
                                    //$studentValue->pre_admission_id = null;
                                    $studentValue->dynamic_field_id = $key;
                                    $studentValue->value            = $v;
                                    $studentValue->student_id       = $id;
                                    $studentValue->save();
                                }
                            }
                        }
                    }
                }
            }
            if ($merge_parent_id==null) {
                $newParentInsert->save();
            }

            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            $detailsParent  =   [];

            if ($merge_parent_id==null) {
                //parent login start
                if ($parentPhone <> "") {
                    $username = $parentPhone;
                    $user_type = "parent";
                    //$prefix_username   =  $user_type."_".$username;
                    $prefix_username = $username;
                    //$prefix_username   =  $username;
                    if (Login::where(['username' => $prefix_username, 'deleted_at' => null])->exists()) {
                        DB::rollBack();
                        return Redirect()->back()->with('error', 'Username for parent already exist');
                    }
                    $parent_dy_unique_id = MyHelper::uniqueIdForAll($user_type);
                    //dd($parent_dy_unique_id);
                    $newLogin = new Login;
                    $newLogin->username = $prefix_username;
                    $newLogin->password = bcrypt($prefix_username);
                    $newLogin->unique_id = $parent_dy_unique_id;
                    $newLogin->user_type = $user_type;
                    $newLogin->user_id = $newParentInsert->id;
                    $newLogin->save();

                    $result = "Dear parent your Unique Id is : " . $newLogin->unique_id . " Your username is:" . $prefix_username . "& password is: " . $prefix_username;
                    $detailsParent['toSMS'] = $username;
                    $detailsParent['body'] = $result;
                    //otpJob::dispatch($detailsParent)->delay(now()->addSeconds(5));

                    //parent role
                    $newLogin->assignRole("parent");
                }
                //parent login end
            }



            if ($merge_parent_id==null) {
                $parentID = $newParentInsert->id;
            }
            else{
                $parentID = $merge_parent_id;
            }

            $findParent  =  ParentGuardian::findOrFail($parentID);
            $findParent->user_id  =  "parent_user_id".$parentID;
            $findParent->update();

            $rollNo->parent_id=$parentID;
            $rollNo->update();

            //session student start

            $stdAcaSess     =    new AcademicStudentSession();
            $stdAcaSess->session_id =   $request->session_id;
            $stdAcaSess->section_id =   $studentAdmitted->section_id;
            $stdAcaSess->student_id =   $studentAdmitted->id;
            $stdAcaSess->admission_type =   $request->admission_type;
            $stdAcaSess->save();
            //session student end

            //update student session
            $studentAdmitted->session_id =   $stdAcaSess->id;
            $studentAdmitted->update();

            //login details
            $unique_id  =   MyHelper::uniqueIdForAll("student");
            //dd($unique_id);
            $phoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupType->id,
                    'df.field_id'       =>  'student_phone'
                ])
                ->select('df.id')
                ->first();
            $phoneNumber=DB::table('admitted_students as as')
                ->join('student_inserts as si','as.id','si.student_id')
                ->where([
                    'si.dynamic_field_id'  =>  $phoneNoDFid->id,
                    'as.id'                =>  $id
                ])
                ->select('as.id','si.value')
                ->first();
            $emailDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupType->id,
                    'df.field_id'       =>  'student_email'
                ])
                ->select('df.id')
                ->first();
            $email=DB::table('admitted_students as as')
                ->join('student_inserts as si','as.id','si.student_id')
                ->where([
                    'si.dynamic_field_id'  =>  $emailDFid->id,
                    'as.id'                =>  $id
                ])
                ->select('as.id','si.value')
                ->first();

            if ($phoneNumber) {
                $username =  $phoneNumber->value;
            }
            elseif($email){
                $username =  $email->value;
            }
            else{
                $username =  $unique_id;
            }
            $user_type = "student";
            $prefix_username = $username;
            //$prefix_username = $user_type . "_" . $username;
            if (Login::where('username', '=', $prefix_username)->exists()) {
                DB::rollBack();
                return Redirect()->back()->with('error', 'Username for student already exist');
            }
            $newLogin = new Login;
            $newLogin->username     = $prefix_username;
            $newLogin->password     = bcrypt($prefix_username);
            $newLogin->unique_id    = $unique_id;
            //$newLogin->unique_id = MyHelper::uniqueIdForAll($user_type);
            $newLogin->user_type    = $user_type;
            $newLogin->user_id      = $id;
            $newLogin->save();

            //assign role
            $newLogin->assignRole("student");

            //rfid
            //if ($request->exists('rfid')){
            if ($request->rfid<>null){
                $user_type      =   "student";
                $user_type_id   =   $id;
                $rfid           =   $request->rfid;
                if (!MapRFIDUser::where('RFID',$rfid)->exists()){
                    $mapRFIDUser    =   new MapRFIDUser;
                    $mapRFIDUser->acc_sess_id   =   $request->session_id;
                    $mapRFIDUser->RFID          =   $rfid;
                    $mapRFIDUser->user_type     =   $user_type;
                    $mapRFIDUser->user_type_id  =   $user_type_id;
                    $mapRFIDUser->save();
                }
                else{
                    DB::rollBack();
                    return redirect()->back()->with('error',"RFID already exist");
                }
            }


            //discount start
            if ($request->exists('discount_type')){
                foreach ($request->discount_type as $discount){
                    if ($discount<>null) {
                        if (!FinanceFeesStudentDiscount::where([
                            'discount_id' => $discount,
                            'student_id' => $studentAdmitted->id
                        ])->exists()) {
                            $dis = new FinanceFeesStudentDiscount();
                            $dis->discount_id = $discount;
                            $dis->student_id = $studentAdmitted->id;
                            $dis->save();
                        }
                    }
                }
            }
            //discount end

            /*//sms start
            if ($phoneNumber) {
                //student
                $result = "Unique Id of student: " . $unique_id . " Your username is:" . $prefix_username . "& password is: " . $prefix_username;
                $details['toSMS'] = $username;
                $details['body'] = $result;
                otpJob::dispatch($details)->delay(now()->addSeconds(5));
            }
            if ($parentPhone<>""){
                //parent
                $student_name   =   MyHelper::getUserDetail($user_type,$id);
                $result = "Unique Id of $student_name : " . $unique_id;
                //$result = "Unique Id of student: " . $unique_id . " Student username is:" . $prefix_username . "& password is: " . $prefix_username;
                $details['toSMS'] = $parentPhone;
                $details['body'] = $result;
                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                otpJob::dispatch($detailsParent)->delay(now()->addSeconds(5));
            }
            else{}
            //sms end*/

            //fees start
            // for class
            /*$myClassFees   =   DB::table('finance_fees as ff')
                                ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                                ->where([
                                    'ff.status'         =>  'active',
                                    'ff.acc_session_id'         =>  $this->currentSessionId,
                                    'ff.deleted_at'     =>  null,
                                    'ffp.deleted_at'    =>  null,
                                    'ffp.payer_type'    =>  'class',
                                    'ffp.payer_id'      =>  $request->clas,
                                ])
                                ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type')
                                ->get();*/
            $myClassFees   =   DB::table('finance_fees_types as fft')
                                ->join('finance_fees as ff','ff.fees_type','fft.id')
                                ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                                ->where([
                                    'ff.status'         =>  'active',
                                    'ff.acc_session_id'         =>  $request->session_id,
                                    'ff.deleted_at'     =>  null,
                                    'ffp.deleted_at'    =>  null,
                                    'ffp.payer_type'    =>  'class',
                                    'ffp.payer_id'      =>  $request->clas,
                                ])
                                ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                                ->where('invoice_date','>=',$fees_start_date)
                                ->where('admission_type','=',null)
//                                ->orWhere('admission_type','=',$request->admission_type)
                                ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                                ->get();
            $myClassFees1   =   DB::table('finance_fees_types as fft')
                                ->join('finance_fees as ff','ff.fees_type','fft.id')
                                ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                                ->where([
                                    'ff.status'         =>  'active',
                                    'ff.acc_session_id' =>  $request->session_id,
                                    'ff.deleted_at'     =>  null,
                                    'ffp.deleted_at'    =>  null,
                                    'ffp.payer_type'    =>  'class',
                                    'ffp.payer_id'      =>  $request->clas,
                                ])
                                ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                                ->where('invoice_date','>=',$fees_start_date)
                //                ->where('admission_type','=',null)
                                ->where('admission_type','=',$request->admission_type)
                                ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                                ->get();
            $myClassFeesRes =   $myClassFees->merge($myClassFees1);
            foreach ($myClassFeesRes as $sinFee){
                //dd($sinFee);
                if (!FinanceInvoice::where([
                        'fees_id'   =>  $sinFee->id,
                        'type'      =>  "student",
                        'type_id'   =>  $id,
                ])->exists()) {
                    // new invoice
                    $grand_total    =   0;
                    $grand_discount    =   0;
                    $grand_tax    =   0;
                    $dy_invoice_id =   MyHelper::invoiceIdForAll();
                    //dd($dy_invoice_id);
                    $newInvoice = new FinanceInvoice;
                    $newInvoice->fees_id        =   $sinFee->id;
                    $newInvoice->fees_name        =   $sinFee->fees_name;
                    $newInvoice->invoice_id     =   $dy_invoice_id;
                    $newInvoice->type           =   "student";
                    $newInvoice->type_id        =   $id;
                    $newInvoice->invoice_date   =   $sinFee->invoice_date;
                    $newInvoice->due_date       =   $sinFee->due_date;
                    $newInvoice->discount_label =   $sinFee->discount_label;
                    $newInvoice->discount_qty   =   $sinFee->discount_qty;
                    $newInvoice->discount_type  =   $sinFee->discount_type;
                    $newInvoice->save();
                    //$invoiceGeneratedCount++;

                    // invoice item start
                    $feesItems  =   FinanceFeeItem::where([
                            'fees_id'   =>  $sinFee->id
                    ])->get();
                    foreach ($feesItems as $key => $single_item) {
                        //item_id student_id
                        $dis_applied    =   DB::table('finance_fees_discounts as fees')
                                            ->join('finance_fees_items_discounts as dis','fees.id','=','dis.discount_id')
                                            ->join('finance_fees_student_discounts as ffsd','dis.discount_id','=','ffsd.discount_id')
                            ->where([
                                'dis.item_id'   =>  $single_item->id,
                                'ffsd.student_id'   =>  $studentAdmitted->id,
                                'ffsd.deleted_at'   =>  null,
                                'dis.deleted_at'   =>  null,
                                'fees.deleted_at'   =>  null
                            ])->get();
                        $tot_amount =   $single_item->rate *$single_item->qty;
                        $grand_total    =   $grand_total    +   $tot_amount;
                        $tot_amount_static  =   $tot_amount;
                        if (count($dis_applied)>0){
                            $newItem = new FinanceInvoiceItem;
                            $newItem->invoice_id        =   $newInvoice->id;
                            $newItem->item_name         =   $single_item->item_name;
                            $newItem->item_description  =   $single_item->item_description;
                            $newItem->rate              =   $single_item->rate;
                            $newItem->qty               =   $single_item->qty;
                            $newItem->original_tot      =   $single_item->qty   *   $single_item->rate;
                            $newItem->fees_item_id      =   $single_item->id;
                            $newItem->save();

                            foreach ($dis_applied as $stdDis){
//                                dd($stdDis,$tot_amount);
                                if (!FinanceInvoiceStudentItemDiscount::where([
                                    'item_id'        => $newItem->id,
                                    'discount_id'    => $stdDis->discount_id
                                ])->exists()) {
                                    $sinDis =   0;
                                    if ($stdDis->type=="percentage"){
                                        $sinDis =   ($stdDis->percentage/100)*$tot_amount;
                                    }
                                    else if ($stdDis->type=="amount"){
                                        $sinDis =   $stdDis->percentage;
                                    }
                                    else{
                                        dd('other');
                                    }
                                    $grand_discount  =  $sinDis;
//                                    dd($stdDis,$tot_amount);
                                    $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                                    $saveDisStudent->item_id        = $newItem->id;
                                    $saveDisStudent->discount_id    = $stdDis->discount_id;
                                    $saveDisStudent->percentage     = $stdDis->percentage;
                                    $saveDisStudent->type           = $stdDis->type;
                                    $saveDisStudent->save();
                                    $tot_amount =   $tot_amount -   $sinDis;
                                }
//                                dd($stdDis,$tot_amount,1);

                            }
                            if ($tot_amount!==$tot_amount_static) {
                                $getInvoiceItem = FinanceInvoiceItem::findOrFail($newItem->id);
                                $getInvoiceItem->rate = $tot_amount;
                                $getInvoiceItem->qty = 1;
                                $getInvoiceItem->update();
                            }
                        }
                        else{
                            $newItem = new FinanceInvoiceItem;
                            $newItem->invoice_id        =   $newInvoice->id;
                            $newItem->item_name         =   $single_item->item_name;
                            $newItem->item_description  =   $single_item->item_description;
                            $newItem->rate              =   $single_item->rate;
                            $newItem->qty               =   $single_item->qty;
                            $newItem->original_tot      =   $single_item->qty   *   $single_item->rate;
                            $newItem->fees_item_id      =   $single_item->id;
                            $newItem->save();
                        }

                    }
                    // invoice item end

                    //invoice tax start
                    $feesTax  =   FinanceFeeTax::where([
                        'fees_id'   =>  $sinFee->id
                    ])->get();
                    $tax_tot_per    =   0;
                    foreach ($feesTax as $key => $single_tax) {
                        $newTax = new FinanceInvoiceItemTax;
                        $newTax->invoice_id     =   $newInvoice->id;
                        $newTax->tax_name       =   $single_tax->tax_name;
                        $newTax->tax_rate       =   $single_tax->tax_rate;
                        $newTax->save();
                        $tax_tot_per    =   $tax_tot_per    +   $single_tax->tax_rate;
                    }
                    $grand_tax  =   (($tax_tot_per/100)*($grand_total-$grand_discount));
                    //invoice tax end
                    //$inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                    $after_discount =   $grand_total    -   $grand_discount;
                    if ($newInvoice->discount_qty<>null){
                        if ($newInvoice->discount_type=="percentage"){
                            $after_discount =   $after_discount -   (($newInvoice->discount_qty/100)*($after_discount));
                        }else{
                            $after_discount =   $after_discount -   $newInvoice->discount_qty;
                        }
                    }
                    $update_inv  =   FinanceInvoice::findOrFail($newInvoice->id);
                    $update_inv->tot_amount      =   $after_discount;
                    $update_inv->tot_paid_amount =   0;
                    $update_inv->grand_total     =   $grand_total;
                    $update_inv->grand_discount  =   $grand_discount;
                    $update_inv->grand_tax       =   $grand_tax;
                    $update_inv->update();
                } else {
                    // invoice already generated
                }
            }
            //fees end

            //elective/MIL subjects start
           // dd($request->subjects);
            if($request->subjects <> null){
                foreach ($request->subjects as $key=>$cat){
//                dd($request->clas,$key);
                    $sessCls    =   SessionClass::where([
                        'acc_session_id'    =>  $request->session_id,
                        'class_id'          =>  $request->clas
                    ])->first(['id']);
                    $sess_cls_cat   =   SessionClassCategory::where([
                        'sess_cls_id'   =>  $sessCls->id,
                        'cat_id'    =>  $key
                    ])->first();
                    $category    =   \App\models\AcademicSession\Category::findOrFail($sess_cls_cat->cat_id);
//                dd($category->name,count($cat)>=$sess_cls_cat->min_sub && count($cat)<=$sess_cls_cat->max_sub);
                    if(count($cat)>=$sess_cls_cat->min_sub && count($cat)<=$sess_cls_cat->max_sub){
                        foreach ($cat as $sub) {
                            $electiveSubjectsAllocation = new ElectiveSubjectsAllocation;
                            $electiveSubjectsAllocation->acc_session_id = $request->session_id;
                            $electiveSubjectsAllocation->student_id = $id;
                            $electiveSubjectsAllocation->subject_id = $sub;
                            $electiveSubjectsAllocation->section_id = $studentAdmitted->section_id;
                            $electiveSubjectsAllocation->save();

                            //elective subject invoices start
                            $linkSub = AcademicLinkSubjectClass::where([
                                'acc_session_id' => $request->session_id,
                                "class_id" => $request->clas,
                                'subject_id' => $sub
                            ])->first(['id']);
                            $myElectiveFees   =   DB::table('finance_fees as ff')
                                ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                                ->where([
                                    'ff.status'         =>  'active',
                                    'ff.acc_session_id' =>  $request->session_id,
                                    'ff.deleted_at'     =>  null,
                                    'ffp.deleted_at'    =>  null,
                                    'ffp.payer_type'    =>  'subject',
                                    'ffp.payer_id'      =>  $linkSub->id,
                                ])
                                ->where('admission_type','=',null)
                                ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                                ->get();

                            $myElectiveFees1   =   DB::table('finance_fees_types as fft')
                                ->join('finance_fees as ff','ff.fees_type','fft.id')
                                ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                                ->where([
                                    'ff.status'         =>  'active',
                                    'ff.acc_session_id' =>  $this->currentSessionId,
                                    'ff.deleted_at'     =>  null,
                                    'ffp.deleted_at'    =>  null,
                                    'ffp.payer_type'    =>  'subject',
                                    'ffp.payer_id'      =>  $linkSub->id,
                                ])
//                            ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                                ->where('admission_type','=',$request->admission_type)
                                ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type','ff.description')
                                ->get();
                            $myElectiveFees =   $myElectiveFees->merge($myElectiveFees1);

//                            dd($linkSub,$myElectiveFees);
                            foreach ($myElectiveFees as $sinFee){
                                //dd($sinFee);
                                if (!FinanceInvoice::where([
                                    'fees_id'   =>  $sinFee->id,
                                    'type'      =>  "student",
                                    'type_id'   =>  $id,
                                ])->exists()) {
                                    // new invoice
                                    $grand_total    =   0;
                                    $grand_discount    =   0;
                                    $grand_tax    =   0;
                                    $dy_invoice_id =   MyHelper::invoiceIdForAll();
                                    //dd($dy_invoice_id);
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id        =   $sinFee->id;
                                    $newInvoice->fees_name        =   $sinFee->fees_name;
                                    $newInvoice->invoice_id     =   $dy_invoice_id;
                                    $newInvoice->type           =   "student";
                                    $newInvoice->type_id        =   $id;
                                    $newInvoice->invoice_date   =   $sinFee->invoice_date;
                                    $newInvoice->due_date       =   $sinFee->due_date;
                                    $newInvoice->discount_label =   $sinFee->discount_label;
                                    $newInvoice->discount_qty   =   $sinFee->discount_qty;
                                    $newInvoice->discount_type  =   $sinFee->discount_type;
                                    $newInvoice->save();
                                    //$invoiceGeneratedCount++;

                                    // invoice item start
                                    $feesItems  =   FinanceFeeItem::where([
                                        'fees_id'   =>  $sinFee->id
                                    ])->get();
                                    foreach ($feesItems as $key => $single_item) {
                                        //item_id student_id
                                        $dis_applied    =   DB::table('finance_fees_discounts as fees')
                                            ->join('finance_fees_items_discounts as dis','fees.id','=','dis.discount_id')
                                            ->join('finance_fees_student_discounts as ffsd','dis.discount_id','=','ffsd.discount_id')
                                            ->where([
                                                'dis.item_id'   =>  $single_item->id,
                                                'ffsd.student_id'   =>  $studentAdmitted->id,
                                                'ffsd.deleted_at'   =>  null,
                                                'dis.deleted_at'   =>  null,
                                                'fees.deleted_at'   =>  null
                                            ])->get();
                                        $tot_amount =   $single_item->rate *$single_item->qty;
                                        $grand_total    =   $grand_total    +   $tot_amount;
                                        $tot_amount_static  =   $tot_amount;
                                        if (count($dis_applied)>0){
                                            $newItem = new FinanceInvoiceItem;
                                            $newItem->invoice_id        =   $newInvoice->id;
                                            $newItem->item_name         =   $single_item->item_name;
                                            $newItem->item_description  =   $single_item->item_description;
                                            $newItem->rate              =   $single_item->rate;
                                            $newItem->qty               =   $single_item->qty;
                                            $newItem->original_tot      =   $single_item->qty   *   $single_item->rate;
                                            $newItem->fees_item_id      =   $single_item->id;
                                            $newItem->save();

                                            foreach ($dis_applied as $stdDis){
//                                dd($stdDis,$tot_amount);
                                                if (!FinanceInvoiceStudentItemDiscount::where([
                                                    'item_id'        => $newItem->id,
                                                    'discount_id'    => $stdDis->discount_id
                                                ])->exists()) {
                                                    $sinDis =   0;
                                                    if ($stdDis->type=="percentage"){
                                                        $sinDis =   ($stdDis->percentage/100)*$tot_amount;
                                                    }
                                                    else if ($stdDis->type=="amount"){
                                                        $sinDis =   $stdDis->percentage;
                                                    }
                                                    else{
                                                        dd('other');
                                                    }
                                                    $grand_discount  =  $sinDis;
//                                    dd($stdDis,$tot_amount);
                                                    $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                                                    $saveDisStudent->item_id        = $newItem->id;
                                                    $saveDisStudent->discount_id    = $stdDis->discount_id;
                                                    $saveDisStudent->percentage     = $stdDis->percentage;
                                                    $saveDisStudent->type           = $stdDis->type;
                                                    $saveDisStudent->save();
                                                    $tot_amount =   $tot_amount -   $sinDis;
                                                }
//                                dd($stdDis,$tot_amount,1);

                                            }
                                            if ($tot_amount!==$tot_amount_static) {
                                                $getInvoiceItem = FinanceInvoiceItem::findOrFail($newItem->id);
                                                $getInvoiceItem->rate = $tot_amount;
                                                $getInvoiceItem->qty = 1;
                                                $getInvoiceItem->update();
                                            }
                                        }
                                        else{
                                            $newItem = new FinanceInvoiceItem;
                                            $newItem->invoice_id        =   $newInvoice->id;
                                            $newItem->item_name         =   $single_item->item_name;
                                            $newItem->item_description  =   $single_item->item_description;
                                            $newItem->rate              =   $single_item->rate;
                                            $newItem->qty               =   $single_item->qty;
                                            $newItem->original_tot      =   $single_item->qty   *   $single_item->rate;
                                            $newItem->fees_item_id      =   $single_item->id;
                                            $newItem->save();
                                        }

                                    }
                                    // invoice item end

                                    //invoice tax start
                                    $feesTax  =   FinanceFeeTax::where([
                                        'fees_id'   =>  $sinFee->id
                                    ])->get();
                                    $tax_tot_per    =   0;
                                    foreach ($feesTax as $key => $single_tax) {
                                        $newTax = new FinanceInvoiceItemTax;
                                        $newTax->invoice_id     =   $newInvoice->id;
                                        $newTax->tax_name       =   $single_tax->tax_name;
                                        $newTax->tax_rate       =   $single_tax->tax_rate;
                                        $newTax->save();
                                        $tax_tot_per    =   $tax_tot_per    +   $single_tax->tax_rate;
                                    }
                                    $grand_tax  =   (($tax_tot_per/100)*($grand_total-$grand_discount));
                                    //invoice tax end
                                    //$inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                    $after_discount =   $grand_total    -   $grand_discount;
                                    if ($newInvoice->discount_qty<>null){
                                        if ($newInvoice->discount_type=="percentage"){
                                            $after_discount =   $after_discount -   (($newInvoice->discount_qty/100)*($after_discount));
                                        }else{
                                            $after_discount =   $after_discount -   $newInvoice->discount_qty;
                                        }
                                    }
                                    $update_inv  =   FinanceInvoice::findOrFail($newInvoice->id);
                                    $update_inv->tot_amount      =   $after_discount;
                                    $update_inv->tot_paid_amount =   0;
                                    $update_inv->grand_total     =   $grand_total;
                                    $update_inv->grand_discount  =   $grand_discount;
                                    $update_inv->grand_tax       =   $grand_tax;
                                    $update_inv->update();
                                } else {
                                    // invoice already generated
                                }
                            }
                            //elective subject invoices end
                        }

                    }
                    else {
                        DB::rollBack();
                        redirect()->back()->with('error',"Please select atleast $sess_cls_cat->min_sub and atmost $sess_cls_cat->max_sub subject(s) for $category->name");
                    }
                }
            }

            //elective/MIL subjects end

            //sms start
            if ($phoneNumber) {
                //student
                $result = "Unique Id of student: " . $unique_id . " Your username is:" . $prefix_username . "& password is: " . $prefix_username;
                $details['toSMS'] = $username;
                $details['body'] = $result;
                otpJob::dispatch($details)->delay(now()->addSeconds(5));
            }
            if ($parentPhone<>""){
                //parent
                $student_name   =   MyHelper::getUserDetail($user_type,$id);
                $result = "Unique Id of $student_name : " . $unique_id;
                //$result = "Unique Id of student: " . $unique_id . " Student username is:" . $prefix_username . "& password is: " . $prefix_username;
                $details['toSMS'] = $parentPhone;
                $details['body'] = $result;
                otpJob::dispatch($details)->delay(now()->addSeconds(5));
              //  otpJob::dispatch($detailsParent)->delay(now()->addSeconds(5));
            }
            else{}
            //sms end
            //dd("zz");
            DB::commit();
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            $collectFees    =   route('retrieve-user-payments-sessid',[$request->session_id,'unique_id'=>$unique_id]);
            return Redirect()->back()->with([
                'success3' => "Student saved successfully with unique Id: $unique_id.",
                'session_id' => $request->session_id,
                'unique_id' => $unique_id,
            ]);
//            return Redirect()->back()->with('success', "Student saved successfully with unique Id: $unique_id. Pay <a href=$collectFees target='_blank' class='btn btn-primary'>Fees</a>");
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    //method to view student dynamic form
    public function displayStudentForm($sess_id){
//        dd(route('retrieve-user-payments-sessid',[15,'unique_id'=>1111]));
        /*$myClassFees   =   DB::table('finance_fees as ff')
            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
            ->where([
                'ff.status'         =>  'active',
                'ff.acc_session_id'         =>  $this->currentSessionId,
                'ff.deleted_at'     =>  null,
                'ffp.deleted_at'    =>  null,
                'ffp.payer_type'    =>  'class',
                'ffp.payer_id'      =>  46,
            ])
            ->where('admission_type',null)
            ->orWhere('admission_type',"new")
            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
            ->get();
        dd($myClassFees);*/
        /*$allClasses     =   Clas::where([
            ['status','active'],
        ])->orderBy('name','asc')->get();*/
        /*$allClasses =   DB::table('classes as cls')
                        ->join('session_classes as sessCls','cls.id','=','sessCls.class_id')
                        ->where([
                            ['cls.type_id','=',null],
                            ['sessCls.acc_session_id','=',$this->currentSessionId],
                            ['cls.status','=','active'],
                            ['cls.deleted_at','=',null],
                            //['sessCls.status','=','active'],
                            ['sessCls.deleted_at','=',null],
                        ])

                        ->select('cls.id','cls.name','cls.code')
                        ->orderBy('cls.name','ASC')
                        ->get();*/
//        dd($sess_id);
        $allClasses     =   MyHelper::academic('classes',$sess_id);
        //$allDept      = Department::orderBy('name', 'asc')->get();
        $groupType    = GroupType::where('group_type', "student")->first();
        $fieldType    = FieldType::all();
        $fieldRule    = FieldRule::all();
        $fieldOptions = FieldOption::all();

        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id','df.char_limit','df.otp_validation')
            ->orderBy('df.position', 'ASC')
            ->get();

        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
                            'group_type_id'    =>  $groupType->id,
                            'status'           =>  "active",
                            'deleted_at'       =>   null
                        ])->get();
        $fieldValidation = FieldValidation::all();
        //$allCourses     =   AcademicCourse::where([['status','active']])->orderBy('name','asc')->get();
        $allCourses     =   DB::table('academic_courses as crs')
                            ->join('session_courses as sessCrs','crs.id','=','sessCrs.course_id')
                            ->where([
                                ['sessCrs.acc_session_id','=',$sess_id],
                                ['crs.status','=','active'],
                                ['crs.deleted_at','=',null],
                                ['sessCrs.deleted_at','=',null],
                            ])

                            ->select('crs.id','crs.name','crs.short_code')
                            ->orderBy('crs.name','ASC')
                            ->get();

        $finance_fees_discount  =   FinanceFeesDiscount::where([
            'status'    =>  "active",
        ])->get(['id','name','short_code','percentage','type']);
        $accSession =   AcademicSession::findOrFail($sess_id,['start_date']);
//        dd($accSession);

        $dynamic_adm_enable =   false;
        $dynamic_adm_no =   "";
        $dynamic_adm_no_id =   "";
        $dynamic_adm_no_setting =   AdmissionNoDynamic::first();
        if ($dynamic_adm_no_setting){
            if ($dynamic_adm_no_setting->enable==1){
                $dynamic_adm_no_id= $dynamic_adm_no_setting->dy_field_id;
                $dynamic_adm_enable =   true;
                if ($dynamic_adm_no_setting->last_used_no==null){
//                    $dynamic_adm_no =   $dynamic_adm_no_setting->prefix."".$dynamic_adm_no_setting->start_no;
                    $dynamic_adm_no =   MyHelper::dynamicAdmissionNo( $dynamic_adm_no_setting->prefix,$dynamic_adm_no_setting->start_no);
                }
                else{
                    $dynamic_adm_no =   MyHelper::dynamicAdmissionNo( $dynamic_adm_no_setting->prefix,$dynamic_adm_no_setting->last_used_no);
                }
            }

        }

        $dynamic_sl_enable =   false;
        $dynamic_sl_no =   "";
        $dynamic_sl_no_id =   "";
        $dynamic_sl_no_setting =   TcSerialNoDynamic::first();
        if ($dynamic_sl_no_setting){
            if ($dynamic_sl_no_setting->enable==1){
                $dynamic_sl_no_id= $dynamic_sl_no_setting->dy_field_id;
                $dynamic_sl_enable =   true;
                if ($dynamic_sl_no_setting->last_used_no==null){
//                    $dynamic_adm_no =   $dynamic_adm_no_setting->prefix."".$dynamic_adm_no_setting->start_no;
                    $dynamic_sl_no =   MyHelper::dynamicSerialNo( $dynamic_sl_no_setting->prefix,$dynamic_sl_no_setting->start_no);
                }
                else{
                    $dynamic_adm_no =   MyHelper::dynamicSerialNo( $dynamic_sl_no_setting->prefix,$dynamic_sl_no_setting->last_used_no);
                }
            }

        }
//        dd($dynamic_adm_no_id,$dynamic_adm_enable,$dynamic_adm_no);

        $data = [
                    'groupType'         =>      $groupType,
                    'fieldType'         =>      $fieldType,
                    'fieldRule'         =>      $fieldRule,
                    'dynamicField'      =>      $dynamicField,
                    'dynamicGroup'      =>      $dynamicGroup,
                    'fieldValidation'   =>      $fieldValidation,
                    'fieldOptions'      =>      $fieldOptions,
                    'allClasses'        =>      $allClasses,
                    'finance_fees_discount' =>  $finance_fees_discount,
                    'accSession'        =>  $accSession,
                    'unique_id'         =>  "",
                    'sess_id'           =>  $sess_id,
                    'dynamic_adm_no_id' =>  $dynamic_adm_no_id,
                    'dynamic_adm_enable'=>  $dynamic_adm_enable,
                    'dynamic_adm_no'    =>  $dynamic_adm_no,
                    'dynamic_sl_no_id'  =>  $dynamic_sl_no_id,
                    'dynamic_sl_enable' =>  $dynamic_sl_enable,
                    'dynamic_sl_no'     =>  $dynamic_sl_no,
        ];
      /*  return view('students.student-form-display', [
            //'allDept'     =>   $allDept,
            'allCourses'  =>  $allCourses,
            //'allClasses'  =>  $allClasses
        ])->with($data); */

        return view('students.student-form-display_new', [
            //'allDept'     =>   $allDept,
            'allCourses'  =>  $allCourses,
            //'allClasses'  =>  $allClasses
        ])->with($data);
    }

    //method to manage student dynamic field
    public function getManageStudentView(){
        $groupType      =       GroupType::where('group_type', "student")->first();
        $fieldType      =       FieldType::all();
        $fieldRule      =       FieldRule::all();
        $fieldOptions   =       FieldOption::all();

        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
            ])
            ->select('field_validations.validator_name', 'df.position', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.status','df.field_id','df.char_limit','field_rules.rule_type','df.otp_validation')
            ->orderBy('df.position', 'ASC')
            ->get();

        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
            'group_type_id' =>  $groupType->id,
            'deleted_at'    =>  null,
        ])->get();
        $fieldValidation = FieldValidation::all();
        $sess_id    =   $this->currentSessionId;
        $data = [
                    'groupType'             =>      $groupType,
                    'fieldType'             =>      $fieldType,
                    'fieldRule'             =>      $fieldRule,
                    'dynamicField'          =>      $dynamicField,
                    'dynamicGroup'          =>      $dynamicGroup,
                    'fieldValidation'       =>      $fieldValidation,
                    'fieldOptions'          =>      $fieldOptions,
                    'mymap'                 =>      0,
                    'formType'              =>      "student",
                    'sess_id'               =>      $sess_id
        ];
      /*  return view('students.manage-student-fields')->with($data); */
        return view('students.manage-student-fields_new')->with($data);
    }

    //method to retrieve classes based on department
    public function retrieveClass(Request $request){
        if ($request->DepartmentId<>0){
            $allClass = Clas::where('departmentid', $request->DepartmentId)
                         ->orderBy('name', 'asc')->get();
            return response()->json($allClass);
        }
        else{
            $allClass = Clas::where('departmentid', null)
                        ->orderBy('name', 'asc')->get();
            return response()->json($allClass);
        }
    }

    //method to retrieve sections based on class
    public function retrieveSection(Request $request){
      //  dd( $request->sess_id);
//        dd(key_exists('sess_id',$request->all()));
        if (key_exists('sess_id',$request->all())){
            $sess_id    =   $request->sess_id;
        }
        else{
            $sess_id    =   $this->currentSessionId;
        }
        //$allSection = Section::where('classid', $request->ClasId)->orderBy('name', 'asc')->get();
        /*$allSection = DB::table('sections as sec')
                        ->join('session_sections as sessSec','sec.id','=','sessSec.section_id')
                        ->where([
                            ['sec.classid','=', $request->ClasId],
                            ['sessSec.acc_session_id','=',$this->currentSessionId],
                            ['sec.status','=','active'],
                            ['sec.deleted_at','=',null],
                            //['sessSec.status','=','active'],
                            ['sessSec.deleted_at','=',null],
                        ])
                        ->select('sec.id as id','sec.name as name')
                        ->orderBy('name','ASC')
                        ->get();*/
        $allSection     =   MyHelper::academic("sections",$sess_id,$request->ClasId);
        /*$classSubjects  =  DB::table('subjects as sub')
                            ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
                            ->where([
                                ['clsSub.class_id','=', $request->ClasId],
                                ['clsSub.acc_session_id','=',$this->currentSessionId],
                                ['sub.status','=','active'],
                                ['sub.deleted_at','=',null],
                                //['clsSub.status','=','active'],
                                ['clsSub.deleted_at','=',null],
                            ])
                            ->select('sub.id as id','sub.name as name','sub.subject_type as subType')
                            ->orderBy('name','ASC')
                            ->get();*/
        $classSubjects      =   MyHelper::academic('subjects',$sess_id,$request->ClasId);

        $clsCategories  =   DB::table('session_classes as cls')
                            ->join('session_class_categories as clsCat','cls.id','=','clsCat.sess_cls_id')
                            ->join('categories as cat','cat.id','=','clsCat.cat_id')
                            ->where([
                                'cls.class_id'  =>  $request->ClasId,
                                'cls.acc_session_id'    =>  $sess_id
                            ])->get(['cat.id as cat_id','cat.name','clsCat.min_sub','clsCat.max_sub']);
        foreach ($clsCategories as $key=>$cat){
            $catSubjects    =   DB::table('subjects as sub')
                                ->join('academic_link_subject_classes as alsc','sub.id','=','alsc.subject_id')
                                ->where([
                                    'alsc.acc_session_id'    =>  $sess_id,
                                    'alsc.class_id'  =>  $request->ClasId,
                                    'alsc.cat_id'    =>  $cat->cat_id,
                                    'alsc.deleted_at'    =>  null,
                                    'sub.deleted_at'    =>  null
                                ])
                                ->orderBy('sub.name','ASC')
                                ->get(['sub.id as sub_id','sub.name as sub_name','sub.code','alsc.mandatory']);
            $clsCategories[$key]->subjects  =   $catSubjects;
        }
//        dd($clsCategories);

        //dd($classSubjects);
        /*$classSections  =   Section::where([
                                ['classid',$request->ClasId]
                            ])
                            ->get(['id']);
        $classSectionsIds   =   [];
        foreach ($classSections as $k=>$sinSec){
            $classSectionsIds[] =   $sinSec->id;
        }
        $classSectionStudentsElectiveSubjects  =  DB::table('subjects as sub')
                                ->join('elective_subjects_allocations as esa','sub.id','=','esa.subject_id')
                                ->where([
                                    ['esa.acc_session_id','=',$this->currentSessionId],
                                    ['sub.status','=','active'],
                                    ['sub.deleted_at','=',null],
                                ])
                                ->distinct('esa.subject_id')
                                ->whereIn('esa.section_id',$classSectionsIds)
                                ->select('sub.id as id','sub.name as name','sub.subject_type as subType')
                                ->orderBy('sub.name','ASC')
                                ->get();
        $classSubjects  =   $classSubjects->merge($classSectionStudentsElectiveSubjects);*/
        //dd($classSubjects,$classSectionStudentsElectiveSubjects);
        return response()->json([
            'allSection'     =>  $allSection,
            'classSubjects'  =>  $classSubjects,
            'clsCategories' =>  $clsCategories
            //'classSectionStudentsElectiveSubjects'=>$classSectionStudentsElectiveSubjects
        ]);
    }

    public function retrieveSectionNew(Request $request){
        $allSection     =   MyHelper::academic("sections",$this->currentSessionId,$request->ClasId);

      //  $classSubjects      =   MyHelper::academic('subjects',$this->currentSessionId,$request->ClasId);

        return response()->json([
            'allSectionNew'     =>  $allSection,
          /*  'classSubjectsNew'  =>  $classSubjects,*/
        ]);
    }

    //method to retrieve subjects based on section
    public function retrieveSubject(Request $request){
        $allSubjects = Subject::where('sectionId', $request->sId)
            ->orderBy('name', 'asc')->get();
        return response()->json($allSubjects);
    }

    public function studGradeBook(Request $request,$id,$sess_id){
//        dd('aa');
        $display    =   false;
        $std_section_id =   AdmittedStudent::findOrFail($id,['section_id']);
        $section_time_set   =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'    =>  $std_section_id->section_id
        ])->first(['gr_setup_id']);
        if ($section_time_set){
            $grade_setting  =   GradeSetting::where([
                'gr_setup_id'   =>  $section_time_set->gr_setup_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->first(['grade_book_display']);
            if ($grade_setting){
                if ($grade_setting->grade_book_display==1){
                    $display    =   true;
                }
            }
        }
//        dd($display);
        if (!$display){
            return redirect()->route('gradings')->with('error','Grade book display is not enabled');
        }

        $singleDetail   =   AdmittedStudent::findOrFail($id);
        $section_timetable  =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'        =>  $singleDetail->section_id
        ])->first();
//        dd($section_timetable);
        $sectionName    =   Section::findOrFail($singleDetail->section_id);
        $className      =   Clas::findOrFail($sectionName->classid);
        $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($id,"student",$sess_id);

        //grade setup category
        $grade_setup_id =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'    =>  $singleDetail->section_id,

        ])->first(['gr_setup_id']);
        if (!$grade_setup_id){
            return redirect()->back()->with('error','Grade Setup is not assigned for this section');
        }
//        dd($studentDetails);
        $all_grade_setup_categories =   Category::where([
            'gr_setup_id'   =>  $grade_setup_id->gr_setup_id,
            'acc_session_id'    =>  $this->currentSessionId,
            'status'        =>  "active"
        ])->get(['id','name as cat_name']);
        foreach ($all_grade_setup_categories as $catKey=>$sinCat){
            $cat_assess =   Assessment::where([
                'assessment_category_id'    =>  $sinCat->id,
                'status'        =>  "active"
            ])->get(['id','name as ass_name','assessment_category_id as cat_id','max_point']);
            $all_grade_setup_categories[$catKey]->assess    =   $cat_assess;
        }
//        dd($all_grade_setup_categories);

        //category assessment
        //student subjects

        $studentCoreSubjects   =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
            ->where([
                ['alsc.class_id', '=', $sectionName->classid],
                ['alsc.acc_session_id', '=', $this->currentSessionId],
                ['alsc.deleted_at', '=', null],
                ['sub.deleted_at', '=', null],
                ['sub.status', '=', "active"],
                ['sub.subject_type', '=', "Core"],
            ])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->get();
        $allottedElectiveSubjects=DB::table('subjects as sub')
                                ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
                                ->where([
                                    'esa.student_id'    =>  $id,
                                    'esa.acc_session_id'    =>  $this->currentSessionId,
                                    'esa.section_id'    =>  $singleDetail->section_id,
                                    'sub.deleted_at'    =>  null,
                                    'sub.status'=> "active",
                                ])
                                ->whereIn('sub.subject_type',["MIL","Elective"])
                                ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
                                ->orderBy('sub.name','asc')
                                ->get();
        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);

        //student subject cat-ass map
        foreach ($studentSubjects as $keySub=>$subject) {
            $studentSubjects[$keySub]->cat  =   $all_grade_setup_categories;
        }
//        dd($studentSubjects);

        $gradePeriods      =    GradePeriod::where([
                                    ['status','=','active'],
                                    ['acc_session_id','=',$this->currentSessionId],
                                    ['gr_setup_id','=',$section_timetable->gr_setup_id],
                                ])->get(['id','name','weight']);
        $gradePeriodTotal   =   GradePeriod::where([
                                    ['status','=','active'],
                                    ['acc_session_id','=',$this->currentSessionId],
                                    ['gr_setup_id','=',$section_timetable->gr_setup_id],
                                ])->sum('weight');
//        dd($gradePeriods);
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();


//        $studentCoreSubjects   =   DB::table('subjects as sub')
//            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
//            ->where([
//                ['alsc.class_id', '=', $sectionName->classid],
//                ['alsc.acc_session_id', '=', $this->currentSessionId],
//                ['alsc.deleted_at', '=', null],
//                ['sub.deleted_at', '=', null],
//                ['sub.status', '=', "active"],
//                ['sub.subject_type', '=', "Core"],
//            ])
//            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
//            ->get();
//        $allottedElectiveSubjects=DB::table('subjects as sub')
//                                ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
//                                ->where([
//                                    'esa.student_id'    =>  $id,
//                                    'esa.acc_session_id'    =>  $this->currentSessionId,
//                                    'esa.section_id'    =>  $singleDetail->section_id,
//                                    'sub.deleted_at'    =>  null,
//                                    'sub.status'=> "active",
//                                ])
//                                ->whereIn('sub.subject_type',["MIL","Elective"])
//                                ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
//                                ->orderBy('sub.name','asc')
//                                ->get();
//        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);
//
//        $all_std_assessment =   [];
//        $all_std_ass_cat    =   [];
//
//        $all_grade_periods    =   [];
//        $all_categories    =   [];
//        $all_assess    =   [];
//        $academic_class_subject_classes =   AcademicLinkSubjectClass::where([
//                                                'acc_session_id'    =>  $this->currentSessionId,
//                                                'class_id'          =>  $sectionName->classid
//                                            ])->get(['id']);
////        dd(array_unique( array_merge([1,2,4], [1,2,3]) ));
//        foreach ($academic_class_subject_classes as $cls){
//            //grades
//            $all_grades =   GradePeriodClassSubjectLink::where([
//                                'acc_link_sub_cls_id'   =>  $cls->id,
//                                'section_id'        =>  $singleDetail->section_id
//                            ])->pluck('gr_period_id')->values()->toArray();
//            $all_grade_periods  =   array_unique(array_merge($all_grade_periods,$all_grades));
//            //grades
//            //cat
//            $all_cat    =   AssessmentCategoryClassSubjectLink::where([
//                                'acc_link_sub_cls_id'   =>  $cls->id,
//                                'section_id'        =>  $singleDetail->section_id
//                            ])->pluck('ass_cat_id')->values()->toArray();
//            $all_categories  =   array_unique(array_merge($all_categories,$all_cat));
//            //cat
//            //ass
//            $all_ass    =   AssessmentClassSubjectLink::where([
//                'acc_link_sub_cls_id'   =>  $cls->id,
//                'section_id'        =>  $singleDetail->section_id
//            ])->pluck('assessment_id')->values()->toArray();
//            $all_assess  =   array_unique(array_merge($all_assess,$all_ass));
//            //ass
//        }
////        dd($all_grade_periods,$all_categories,$all_assess);
////        dd($academic_class_subject_classes);
//
//
//
//
//        foreach ($studentSubjects as $keySub=>$subject) {
//            $acc_cls_sub_link = AcademicLinkSubjectClass::where([
//                'acc_session_id' => $this->currentSessionId,
//                'class_id'   => $sectionName->classid,
//                'subject_id' => $subject->subId,
//            ])->first();
//
//            foreach ($all_grade_periods as $gr_period){
//                $all_grade_period_cat    =   AssessmentCategoryClassSubjectLink::where([
//                    'acc_link_sub_cls_id'   =>  $acc_cls_sub_link->id,
//                    'section_id'            =>  $singleDetail->section_id,
//                    'gr_period_id'          =>  $gr_period
//                ])->get();
//            }
//            $studentSubjects[$keySub]->gp   =   $all_grade_periods;
////            dd($studentSubjects[$keySub]->gp);
//
//
//
//
//            /*foreach ($academic_class_subject_classes_section as $myCat){
//                $check_exists    =   array_key_exists($myCat->gr_period_id,$studentSubjects[$keySub]->gp);
//                if ($check_exists){
////                    dd($check_exists);
//                    $studentSubjects[$keySub]->gp[$myCat->gr_period_id] =   $myCat->ass_cat_id;
////                    dd($studentSubjects[$keySub]->gp[$myCat->gr_period_id]);
//                }
//            }*/
////            dd($studentSubjects[$keySub]->gp,$academic_class_subject_classes_section);
//
//
//
//
//
//            $linked_assessments = DB::table('assessment_category as cat')
//                ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                ->where([
//                    'cat.acc_session_id' => $this->currentSessionId,
//                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'ass_link.section_id' => $singleDetail->section_id,
//                    'cat.status' => "active",
//                    'ass.status' => "active",
//                    'ass_link.status' => "active",
//                    'ass.deleted_at' => null,
//                    'cat.deleted_at' => null,
//                    'ass_link.deleted_at' => null,
//                ])
//                ->where('ass_link.gr_period_id','!=',null)
//                ->select('cat.id as cat_id', 'cat.name as cat_name', 'ass.name as ass_name', 'ass.id as ass_id', 'ass_link.weight', 'ass_link.id as ass_link_id','ass_link.gr_period_id as grade_period_id')
//                ->orderBy('ass.name', "ASC")
//                ->get();
////            dd($linked_assessments);
//
//            //dd($linked_assessments_tot_weight);
//            foreach ($linked_assessments as $keyGrade=>$ass){
//                $assessment =   Assessment::findOrFail($ass->ass_id,['assessment_category_id']);
////                dd($ass->ass_id);
//                if (!in_array($ass->ass_id, $all_std_assessment, TRUE)){
//                    array_push($all_std_assessment,$ass->ass_id);
//                }
//                if (!in_array($ass->cat_id, $all_std_ass_cat, TRUE)){
//                    array_push($all_std_ass_cat,$ass->cat_id);
//                }
//
//                $grade_value    =   StudentAssessmentGradeValue::where([
//                                    'ass_cls_sub_lk_id' =>  $ass->ass_link_id,
//                                    'student_id'        =>  $id
//                                ])->select(['value','student_id'])->first();
//                if ($grade_value) {
//                    $linked_assessments[$keyGrade]->std_score = $grade_value->value;
//                }
//                else{
//                    $linked_assessments[$keyGrade]->std_score = null;
//                }
//                $linked_assessments_tot_weight = DB::table('assessment_category as cat')
//                    ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                    ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                    ->where([
//                        'cat.acc_session_id' => $this->currentSessionId,
//                        'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                        'ass_link.section_id' => $singleDetail->section_id,
//                        'cat.status' => "active",
//                        'ass.status' => "active",
//                        'ass_link.status' => "active",
//                        'ass.deleted_at' => null,
//                        'cat.deleted_at' => null,
//                        'ass_link.deleted_at' => null,
//                        'cat.id'    =>  $assessment->assessment_category_id
//                    ])
//                    ->sum('ass_link.weight');
//                $linked_assessments[$keyGrade]->ass_cat_weight_tot = $linked_assessments_tot_weight;
//            }
//            $studentSubjects[$keySub]->assessments =   $linked_assessments;
//            //$studentSubjects[$keySub]->assessments_tot_weight =   $linked_assessments_tot_weight;
//            $linked_assessment_categories = DB::table('assessment_category as cat')
//                ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                ->where([
//                    'cat.acc_session_id' => $this->currentSessionId,
//                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'ass_link.section_id' => $singleDetail->section_id,
//                    'cat.status' => "active",
//                    'ass_link.status' => "active",
//                    'ass.status' => "active",
//                    'ass.deleted_at' => null,
//                    'cat.deleted_at' => null,
//                    'ass_link.deleted_at' => null,
//                ])
//                ->select('cat.id', 'cat.name')
//                ->distinct()
//                ->get();
//
//            foreach ($linked_assessment_categories as $key => $cat) {
//                $myCatAbi = AssessmentCategoryClassSubjectLink::where([
//                    'acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'section_id' => $singleDetail->section_id,
//                    'ass_cat_id' => $cat->id
//                ])->first();
//                if ($myCatAbi) {
//                    $linked_assessment_categories[$key]->weight = $myCatAbi->weight;
//                } else {
//                    $linked_assessment_categories[$key]->weight = 0;
//                }
//
//            }
////            dd($linked_assessment_categories);
//            $studentSubjects[$keySub]->assessments_categories  =   $linked_assessment_categories;
//        }
//
//
//        //
//        $all_ass_categories    =   Category::whereIn('id',$all_std_ass_cat)->get(['id','name']);
//        $mygp   =   [];
//        foreach ($all_ass_categories as $catKey=>$cat){
//            $all_ass_categories[$catKey]->count =   0;
////            $all_ass_categories[$catKey]->count =   Assessment::whereIn('id',$all_std_assessment)->where('assessment_category_id',$cat->id)->count();
//            foreach ($gradePeriods as $gp){
//                $mygp[$gp->id]  =DB::table('assessment_category as cat')
//                    ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                    ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                    ->where([
//                        'cat.acc_session_id' => $this->currentSessionId,
////                        'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                        'ass_link.section_id' => $singleDetail->section_id,
//                        'cat.status' => "active",
//                        'ass.status' => "active",
//                        'ass_link.status' => "active",
//                        'ass.deleted_at' => null,
//                        'cat.deleted_at' => null,
//                        'ass_link.deleted_at' => null,
//                        'ass_link.gr_period_id'    =>  $gp->id,
//                        'cat.id'        =>  $cat->id
//                    ])
////                    ->get();
//                    ->count();
////                dd($mygp[$gp->id],$singleDetail->section_id,$gp->id);
//                /*$mygp[$gp->id]  =   Assessment::whereIn('id',$all_std_assessment)->where([
//                                        'assessment_category_id'    =>  $cat->id,
//                                        'grade_period_id'    =>  $gp->id
//                                    ])->count();*/
//            }
//            $all_ass_categories[$catKey]->grade_period   =   $mygp;
//        }
//        //TODO
//        //$all_assessments    =   Assessment::whereIn('id',$all_std_assessment)->get(['id','name','assessment_category_id','grade_period_id','max_point']);
//        $all_assessments = DB::table('assessment_category as cat')
//            ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//            ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//            ->where([
//                'cat.acc_session_id' => $this->currentSessionId,
////                'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                'ass_link.section_id' => $singleDetail->section_id,
//                'cat.status' => "active",
//                'ass.status' => "active",
//                'ass_link.status' => "active",
//                'ass.deleted_at' => null,
//                'cat.deleted_at' => null,
//                'ass_link.deleted_at' => null,
//            ])
//            ->where('ass_link.gr_period_id','!=',null)
//            ->select('cat.id as assessment_category_id', 'cat.name as cat_name', 'ass.name as name', 'ass.id as id', 'ass_link.weight', 'ass_link.id as ass_link_id','ass_link.gr_period_id as grade_period_id','ass.max_point')
//            ->orderBy('ass.name', "ASC")
//            ->get();
//
//
////        dd($all_ass_categories,$all_assessments);
//        //
//
//        foreach ($studentSubjects as $keySub1=>$subject) {
//            $subjects_assessments   =   [];
//            foreach ($all_grade_periods as $sinGP) {
//                foreach ($all_ass_categories as $ass_cat) {
//                    foreach ($all_assessments as $ass) {
//                        if (($sinGP == $ass->grade_period_id) && ($ass->assessment_category_id == $ass_cat->id)) {
////                            dd($ass->name);
//                            $subjects_assessments[$keySub1]->assessments  =    $ass->name;
//                        }
//                    }
//                }
//            }
//        }
//        dd($studentSubjects);

//        dd($all_ass_categories);

//        dd($all_assessments,$all_ass_categories,$studentSubjects);
//        dd($studentSubjects,$studentCoreSubjects,$allottedElectiveSubjects);
        $gradeSettings  =   GradeSetting::where([
            ['status','active'],
            ['acc_session_id',$this->currentSessionId],
            ['gr_setup_id',$grade_setup_id->gr_setup_id],
        ])->first();
        $consolidate    =   $gradeSettings->consolidate;
        $data   =   [
            'studentDetails'    =>  $studentDetails,
            'studentAcademic'   =>  $studentAcademic,
            'gradePeriods'      =>  $gradePeriods,
            'gradePeriodTotal'  =>  $gradePeriodTotal,
            'studentSubjects'     =>  $studentSubjects,
            /*'all_assessments'   =>$all_assessments,
            'all_ass_categories'    =>  $all_ass_categories*/

            'all_grade_setup_categories'   =>  $all_grade_setup_categories,
            'section_id'    =>  $singleDetail->section_id,
            'gr_setup_id'  =>  $grade_setup_id->gr_setup_id,
            'consolidate'   =>  $consolidate,
            'parent_image'   =>  $parent_image,
            'student_id'   =>  $id,
            'show'   =>  0,
            'sess_id'   =>  $sess_id,
        ];
//        return view('students.grade_book_section_std',$data);
        return view('students.grade_book_new',$data);
    }

    public function retrieveSectionDetails(Request $request){
//        dd($request->all());
        $section_time_set   =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'        =>  $request->sectionId
        ])->first();
//        dd($section_time_set);
        /*if ($section_time_set==null){
            return response()->json([
                'status'    =>  'error',
                'message' =>  'Please assign Grade Setup for this section'
            ]);
        }*/
        if ($section_time_set<>null) {
            $grade_periods = GradePeriod::where([
                'acc_session_id' => $this->currentSessionId,
                'gr_setup_id' => $section_time_set->gr_setup_id
            ])
                ->select('id', 'name')
                ->get();
        }
        else{
            $grade_periods  =   [];
        }

        $user_type = Auth::user()->user_type;
        $ClassId = Section::where([
            'id' => $request->sectionId
        ])->first();

        $login = Login::where([
            'user_id' => Auth::user()->user_id,
            'user_type' => $user_type
        ])->first();

        /*$permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'grade-book-entry',
                'model_has_permissions.model_id' => $login->id
            ])->first();*/

        $Section_Teacher = SessionSection::join('sections','sections.id','session_sections.section_id')
            ->where([
                'sections.deleted_at' => null,
                'session_sections.deleted_at' => null,
                'session_sections.section_teacher' => $login->id,
                'sections.id' => $request->sectionId,
            ])->first();

        $Alt_Teacher = SessionSection::join('sections','sections.id','session_sections.section_id')
            ->where([
                'sections.deleted_at' => null,
                'session_sections.deleted_at' => null,
                'session_sections.alt_tea_id' => $login->id,
                'sections.id' => $request->sectionId,
            ])->first();
      //   dd($Section_Teacher, $Alt_Teacher);

        if ($user_type=="super_admin"||$user_type=="admin") {
            $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $ClassId->classid);
//            dd($allSubjects);
            return response()->json([
                'status'    =>  'success',
                'grade_periods' =>  $grade_periods,
                'allSubjects' =>  $allSubjects,
            ]);
        }
       /* elseif ($permission!==null){
            $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $ClassId->classid);
//            dd($allSubjects);
            return response()->json([
                'status'    =>  'success',
                'grade_periods' =>  $grade_periods,
                'allSubjects' =>  $allSubjects,
            ]);
        }*/
        elseif (Auth::user()->hasPermissionTo('grade-book-entry')){
            $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $ClassId->classid);
//            dd($allSubjects);
            return response()->json([
                'status'    =>  'success',
                'grade_periods' =>  $grade_periods,
                'allSubjects' =>  $allSubjects,
            ]);
        }
        elseif ($user_type=="teacher"){
            if($Section_Teacher!==null || $Alt_Teacher!==null){
                $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $ClassId->classid);
                return response()->json([
                    'status'    =>  'success',
                    'grade_periods' =>  $grade_periods,
                    'allSubjects' =>  $allSubjects,
                ]);
            }
            else{
              /*  $allSubjects    =   DB::table('subjects as sub')
                    ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                    ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
                    ->where([
                        'link.acc_session_id'   =>  $this->currentSessionId,
                        'link.class_id'         =>  $ClassId->classid,
                        'link.deleted_at'       =>  null,
                        'sub.deleted_at'        =>  null,
                        'stt.deleted_at'        =>  null,
                        'stt.section_id'        =>  $request->sectionId,
                        'stt.teacher_id'        =>  Auth::user()->user_id,
                    ])
                    ->distinct('stt.subject_id')
                    ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type as subType','sub.code','sub.credit','link.image')
                    ->get();*/
                $allSubjects = TeacherSubjectCapable::join('teacher_section_capables as tsc','tsc.tea_sub_cap_id','teacher_subject_capables.id')
                    ->join('subjects as sub','sub.id','teacher_subject_capables.subject_id')
                    ->where([
                        'teacher_subject_capables.teacher_id'        =>  Auth::user()->user_id,
                        'teacher_subject_capables.class_id'       => $ClassId->classid,
                        'tsc.section_id'                          => $request->sectionId,
                        'teacher_subject_capables.deleted_at'     =>  null,
                        'tsc.deleted_at'        =>  null,
                        'sub.deleted_at'        =>  null,
                    ])
                    ->distinct('stt.subject_id')
                    ->select('teacher_subject_capables.teacher_id','sub.id as id','sub.name as name','sub.subject_type as subType','sub.code','sub.credit')
                    ->get();
             //   dd($allSubjects);
                return response()->json([
                    'status'    =>  'success',
                    'grade_periods' =>  $grade_periods,
                    'allSubjects' =>  $allSubjects,
                ]);
            }
        }
       /* else{
            if($section!==null){
                $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $ClassId->classid);
                return response()->json([
                    'status'    =>  'success',
                    'grade_periods' =>  $grade_periods,
                    'allSubjects' =>  $allSubjects,
                ]);
            }
            else{
                dd("other");
            }

        }*/


    }

    public function compressImagesStudent(){
        $files = Storage::disk('public')->allFiles('pre-admission/photos');
        foreach ($files as $file) {
            $image_unique_id    =   explode('/',$file)[2];
            //compress start
            $img_type = explode('.',$image_unique_id)[1];
            $imageUrl = asset('/storage/pre-admission/photos/' . $image_unique_id);
            //thumbnail start
            if(!Storage::disk('public')->exists('pre-admission/photos_thumbnails/'.$image_unique_id)){
                try {
                    $myImage = Image\Facades\Image::make(file_get_contents($imageUrl))->orientate()->resize(300, 400,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/pre-admission/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                }
                catch (\Exception $e){}
            }
            //thumbnail end
            //medium start
            if(!Storage::disk('public')->exists('pre-admission/photos_medium/'.$image_unique_id)) {
                try {
                    $myImage = Image\Facades\Image::make(file_get_contents($imageUrl));
//                dd($image_unique_id);
                    $myImage->orientate()
                        ->resize(600,800, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })
                        ->encode($img_type);
                    /*$myImage = Image\Facades\Image::make(file_get_contents($imageUrl))->orientate()->resize(600, 800,
                         function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);*/
                    $myImage->save(storage_path().'/app/public/pre-admission/photos_medium/'.$image_unique_id);
//                Storage::put('public/pre-admission/photos_medium/' . $image_unique_id, $myImage);
                }
                catch (\Exception $e){}
            }
            //medium end
            //compress end
        }
        return response()->json([
            'status'    =>  'success'
        ]);
    }

    public function compressImagesTeacher(){
        $files = Storage::disk('public')->allFiles('teachers/photos');
        foreach ($files as $file) {
            $image_unique_id    =   explode('/',$file)[2];
            //compress start
            $img_type = explode('.',$image_unique_id)[1];
            $imageUrl = asset('/storage/teachers/photos/' . $image_unique_id);
            //thumbnail start
            if(!Storage::disk('public')->exists('teachers/photos_thumbnails/'.$image_unique_id)){
                try {
                    $myImage = Image\Facades\Image::make(file_get_contents($imageUrl))->orientate()->resize(300, 400,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/teachers/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                }
                catch (\Exception $e){}
            }
            //thumbnail end
            //medium start
            if(!Storage::disk('public')->exists('teachers/photos_medium/'.$image_unique_id)) {
                try {
                    $myImage = Image\Facades\Image::make(file_get_contents($imageUrl));
//                dd($image_unique_id);
                    $myImage->orientate()
                        ->resize(600, 800, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })
                        ->encode($img_type);
                    /*$myImage = Image\Facades\Image::make(file_get_contents($imageUrl))->orientate()->resize(600, 800,
                         function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);*/
                    $myImage->save(storage_path() . '/app/public/teachers/photos_medium/' . $image_unique_id);
                }
                catch (\Exception $e){}
//                Storage::put('public/pre-admission/photos_medium/' . $image_unique_id, $myImage);
            }
            //medium end
            //compress end
        }
        return response()->json([
            'status'    =>  'success'
        ]);
    }

    public function compressImagesStaff(){
        $files = Storage::disk('public')->allFiles('staff/photos');
        foreach ($files as $file) {
            $image_unique_id    =   explode('/',$file)[2];
            //compress start
            $img_type = explode('.',$image_unique_id)[1];
            $imageUrl = asset('/storage/staff/photos/' . $image_unique_id);
            //thumbnail start
            if(!Storage::disk('public')->exists('staff/photos_thumbnails/'.$image_unique_id)){
                try {
                    $myImage = Image\Facades\Image::make(file_get_contents($imageUrl))->orientate()->resize(300, 400,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/staff/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                }
                catch (\Exception $e){}
            }
            //thumbnail end
            //medium start
            if(!Storage::disk('public')->exists('staff/photos_medium/'.$image_unique_id)) {
                try {
                    $myImage = Image\Facades\Image::make(file_get_contents($imageUrl));
//                dd($image_unique_id);
                    $myImage->orientate()
                        ->resize(600, 800, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })
                        ->encode($img_type);
                    /*$myImage = Image\Facades\Image::make(file_get_contents($imageUrl))->orientate()->resize(600, 800,
                         function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);*/
                    $myImage->save(storage_path() . '/app/public/staff/photos_medium/' . $image_unique_id);
                }
                catch (\Exception $e){}
//                Storage::put('public/pre-admission/photos_medium/' . $image_unique_id, $myImage);
            }
            //medium end
            //compress end
        }
        return response()->json([
            'status'    =>  'success'
        ]);
    }

    public function stdTest(){
        $myClassFees   =   DB::table('finance_fees as ff')
            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
            ->where([
                'ff.status'         =>  'active',
                'ff.acc_session_id'         =>  $this->currentSessionId,
                'ff.deleted_at'     =>  null,
                'ffp.deleted_at'    =>  null,
                'ffp.payer_type'    =>  'class',
                'ffp.payer_id'      =>  43,
            ])
            ->where('admission_type',null)
            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type','ffp.payer_id')
            ->get();
        $myClassFees1  =   DB::table('finance_fees as ff')
            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
            ->where([
                'ff.status'         =>  'active',
                'ff.acc_session_id'         =>  $this->currentSessionId,
                'ff.deleted_at'     =>  null,
                'ffp.deleted_at'    =>  null,
                'ffp.payer_type'    =>  'class',
                'ffp.payer_id'      =>  43,
            ])
            ->where('admission_type',"new")
            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type','ffp.payer_id')
            ->get();
        dd($myClassFees->merge($myClassFees1));
    }

    public function studTranscripts($id,$sess_id){
        $display    =   false;
        $std_section_id =   AdmittedStudent::findOrFail($id,['section_id']);
        $section_time_set   =   SectionTimeSet::where([
            'acc_session_id'    =>  $sess_id,
            'section_id'    =>  $std_section_id->section_id
        ])->first(['gr_setup_id']);
        if ($section_time_set){
            $grade_setting  =   GradeSetting::where([
                'gr_setup_id'   =>  $section_time_set->gr_setup_id,
                'acc_session_id'    =>  $sess_id,
            ])->first(['grade_book_display']);
            if ($grade_setting){
                if ($grade_setting->grade_book_display==1){
                    $display    =   true;
                }
            }
        }
//        dd($display);
        if (!$display){
            return redirect()->back()->with('error','Grade book display is not enabled');
        }
        $singleDetail   =   AdmittedStudent::findOrFail($id);
        $section_timetable  =   SectionTimeSet::where([
            'acc_session_id'    =>  $sess_id,
            'section_id'        =>  $singleDetail->section_id
        ])->first();
//        dd($section_timetable);
        $sectionName    =   Section::findOrFail($singleDetail->section_id);
        $className      =   Clas::findOrFail($sectionName->classid);
        $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($id,"student",$sess_id);

        //grade setup category
        $grade_setup_id =   SectionTimeSet::where([
            'acc_session_id'    =>  $sess_id,
            'section_id'    =>  $singleDetail->section_id,

        ])->first(['gr_setup_id']);
        if (!$grade_setup_id){
            return redirect()->back()->with('error','Grade Setup is not assigned for this section');
        }
//        dd($studentDetails);
        $all_grade_setup_categories =   Category::where([
            'gr_setup_id'   =>  $grade_setup_id->gr_setup_id,
            'acc_session_id'    =>  $sess_id,
            'status'        =>  "active"
        ])->get(['id','name as cat_name']);
        foreach ($all_grade_setup_categories as $catKey=>$sinCat){
            $cat_assess =   Assessment::where([
                'assessment_category_id'    =>  $sinCat->id,
                'status'        =>  "active"
            ])->get(['id','name as ass_name','assessment_category_id as cat_id','max_point']);
            $all_grade_setup_categories[$catKey]->assess    =   $cat_assess;
        }
//        dd($all_grade_setup_categories);

        //category assessment
        //student subjects

        $studentCoreSubjects   =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
            ->where([
                ['alsc.class_id', '=', $sectionName->classid],
                ['alsc.acc_session_id', '=', $sess_id],
                ['alsc.deleted_at', '=', null],
                ['sub.deleted_at', '=', null],
                ['sub.status', '=', "active"],
                ['sub.subject_type', '=', "Core"],
            ])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->get();
        $allottedElectiveSubjects=DB::table('subjects as sub')
            ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
            ->where([
                'esa.student_id'    =>  $id,
                'esa.acc_session_id'    =>  $sess_id,
                'esa.section_id'    =>  $singleDetail->section_id,
                'sub.deleted_at'    =>  null,
                'sub.status'=> "active",
            ])
            ->whereIn('sub.subject_type',["MIL","Elective"])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->orderBy('sub.name','asc')
            ->get();
        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);

        //student subject cat-ass map
        foreach ($studentSubjects as $keySub=>$subject) {
            $studentSubjects[$keySub]->cat  =   $all_grade_setup_categories;
        }
//        dd($studentSubjects);

        $gradePeriods      =    GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$sess_id],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->get(['id','name','weight']);
        $gradePeriodTotal   =   GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$sess_id],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->sum('weight');
//        dd($gradePeriods);

//        $studentCoreSubjects   =   DB::table('subjects as sub')
//            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
//            ->where([
//                ['alsc.class_id', '=', $sectionName->classid],
//                ['alsc.acc_session_id', '=', $this->currentSessionId],
//                ['alsc.deleted_at', '=', null],
//                ['sub.deleted_at', '=', null],
//                ['sub.status', '=', "active"],
//                ['sub.subject_type', '=', "Core"],
//            ])
//            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
//            ->get();
//        $allottedElectiveSubjects=DB::table('subjects as sub')
//                                ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
//                                ->where([
//                                    'esa.student_id'    =>  $id,
//                                    'esa.acc_session_id'    =>  $this->currentSessionId,
//                                    'esa.section_id'    =>  $singleDetail->section_id,
//                                    'sub.deleted_at'    =>  null,
//                                    'sub.status'=> "active",
//                                ])
//                                ->whereIn('sub.subject_type',["MIL","Elective"])
//                                ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
//                                ->orderBy('sub.name','asc')
//                                ->get();
//        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);
//
//        $all_std_assessment =   [];
//        $all_std_ass_cat    =   [];
//
//        $all_grade_periods    =   [];
//        $all_categories    =   [];
//        $all_assess    =   [];
//        $academic_class_subject_classes =   AcademicLinkSubjectClass::where([
//                                                'acc_session_id'    =>  $this->currentSessionId,
//                                                'class_id'          =>  $sectionName->classid
//                                            ])->get(['id']);
////        dd(array_unique( array_merge([1,2,4], [1,2,3]) ));
//        foreach ($academic_class_subject_classes as $cls){
//            //grades
//            $all_grades =   GradePeriodClassSubjectLink::where([
//                                'acc_link_sub_cls_id'   =>  $cls->id,
//                                'section_id'        =>  $singleDetail->section_id
//                            ])->pluck('gr_period_id')->values()->toArray();
//            $all_grade_periods  =   array_unique(array_merge($all_grade_periods,$all_grades));
//            //grades
//            //cat
//            $all_cat    =   AssessmentCategoryClassSubjectLink::where([
//                                'acc_link_sub_cls_id'   =>  $cls->id,
//                                'section_id'        =>  $singleDetail->section_id
//                            ])->pluck('ass_cat_id')->values()->toArray();
//            $all_categories  =   array_unique(array_merge($all_categories,$all_cat));
//            //cat
//            //ass
//            $all_ass    =   AssessmentClassSubjectLink::where([
//                'acc_link_sub_cls_id'   =>  $cls->id,
//                'section_id'        =>  $singleDetail->section_id
//            ])->pluck('assessment_id')->values()->toArray();
//            $all_assess  =   array_unique(array_merge($all_assess,$all_ass));
//            //ass
//        }
////        dd($all_grade_periods,$all_categories,$all_assess);
////        dd($academic_class_subject_classes);
//
//
//
//
//        foreach ($studentSubjects as $keySub=>$subject) {
//            $acc_cls_sub_link = AcademicLinkSubjectClass::where([
//                'acc_session_id' => $this->currentSessionId,
//                'class_id'   => $sectionName->classid,
//                'subject_id' => $subject->subId,
//            ])->first();
//
//            foreach ($all_grade_periods as $gr_period){
//                $all_grade_period_cat    =   AssessmentCategoryClassSubjectLink::where([
//                    'acc_link_sub_cls_id'   =>  $acc_cls_sub_link->id,
//                    'section_id'            =>  $singleDetail->section_id,
//                    'gr_period_id'          =>  $gr_period
//                ])->get();
//            }
//            $studentSubjects[$keySub]->gp   =   $all_grade_periods;
////            dd($studentSubjects[$keySub]->gp);
//
//
//
//
//            /*foreach ($academic_class_subject_classes_section as $myCat){
//                $check_exists    =   array_key_exists($myCat->gr_period_id,$studentSubjects[$keySub]->gp);
//                if ($check_exists){
////                    dd($check_exists);
//                    $studentSubjects[$keySub]->gp[$myCat->gr_period_id] =   $myCat->ass_cat_id;
////                    dd($studentSubjects[$keySub]->gp[$myCat->gr_period_id]);
//                }
//            }*/
////            dd($studentSubjects[$keySub]->gp,$academic_class_subject_classes_section);
//
//
//
//
//
//            $linked_assessments = DB::table('assessment_category as cat')
//                ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                ->where([
//                    'cat.acc_session_id' => $this->currentSessionId,
//                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'ass_link.section_id' => $singleDetail->section_id,
//                    'cat.status' => "active",
//                    'ass.status' => "active",
//                    'ass_link.status' => "active",
//                    'ass.deleted_at' => null,
//                    'cat.deleted_at' => null,
//                    'ass_link.deleted_at' => null,
//                ])
//                ->where('ass_link.gr_period_id','!=',null)
//                ->select('cat.id as cat_id', 'cat.name as cat_name', 'ass.name as ass_name', 'ass.id as ass_id', 'ass_link.weight', 'ass_link.id as ass_link_id','ass_link.gr_period_id as grade_period_id')
//                ->orderBy('ass.name', "ASC")
//                ->get();
////            dd($linked_assessments);
//
//            //dd($linked_assessments_tot_weight);
//            foreach ($linked_assessments as $keyGrade=>$ass){
//                $assessment =   Assessment::findOrFail($ass->ass_id,['assessment_category_id']);
////                dd($ass->ass_id);
//                if (!in_array($ass->ass_id, $all_std_assessment, TRUE)){
//                    array_push($all_std_assessment,$ass->ass_id);
//                }
//                if (!in_array($ass->cat_id, $all_std_ass_cat, TRUE)){
//                    array_push($all_std_ass_cat,$ass->cat_id);
//                }
//
//                $grade_value    =   StudentAssessmentGradeValue::where([
//                                    'ass_cls_sub_lk_id' =>  $ass->ass_link_id,
//                                    'student_id'        =>  $id
//                                ])->select(['value','student_id'])->first();
//                if ($grade_value) {
//                    $linked_assessments[$keyGrade]->std_score = $grade_value->value;
//                }
//                else{
//                    $linked_assessments[$keyGrade]->std_score = null;
//                }
//                $linked_assessments_tot_weight = DB::table('assessment_category as cat')
//                    ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                    ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                    ->where([
//                        'cat.acc_session_id' => $this->currentSessionId,
//                        'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                        'ass_link.section_id' => $singleDetail->section_id,
//                        'cat.status' => "active",
//                        'ass.status' => "active",
//                        'ass_link.status' => "active",
//                        'ass.deleted_at' => null,
//                        'cat.deleted_at' => null,
//                        'ass_link.deleted_at' => null,
//                        'cat.id'    =>  $assessment->assessment_category_id
//                    ])
//                    ->sum('ass_link.weight');
//                $linked_assessments[$keyGrade]->ass_cat_weight_tot = $linked_assessments_tot_weight;
//            }
//            $studentSubjects[$keySub]->assessments =   $linked_assessments;
//            //$studentSubjects[$keySub]->assessments_tot_weight =   $linked_assessments_tot_weight;
//            $linked_assessment_categories = DB::table('assessment_category as cat')
//                ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                ->where([
//                    'cat.acc_session_id' => $this->currentSessionId,
//                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'ass_link.section_id' => $singleDetail->section_id,
//                    'cat.status' => "active",
//                    'ass_link.status' => "active",
//                    'ass.status' => "active",
//                    'ass.deleted_at' => null,
//                    'cat.deleted_at' => null,
//                    'ass_link.deleted_at' => null,
//                ])
//                ->select('cat.id', 'cat.name')
//                ->distinct()
//                ->get();
//
//            foreach ($linked_assessment_categories as $key => $cat) {
//                $myCatAbi = AssessmentCategoryClassSubjectLink::where([
//                    'acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'section_id' => $singleDetail->section_id,
//                    'ass_cat_id' => $cat->id
//                ])->first();
//                if ($myCatAbi) {
//                    $linked_assessment_categories[$key]->weight = $myCatAbi->weight;
//                } else {
//                    $linked_assessment_categories[$key]->weight = 0;
//                }
//
//            }
////            dd($linked_assessment_categories);
//            $studentSubjects[$keySub]->assessments_categories  =   $linked_assessment_categories;
//        }
//
//
//        //
//        $all_ass_categories    =   Category::whereIn('id',$all_std_ass_cat)->get(['id','name']);
//        $mygp   =   [];
//        foreach ($all_ass_categories as $catKey=>$cat){
//            $all_ass_categories[$catKey]->count =   0;
////            $all_ass_categories[$catKey]->count =   Assessment::whereIn('id',$all_std_assessment)->where('assessment_category_id',$cat->id)->count();
//            foreach ($gradePeriods as $gp){
//                $mygp[$gp->id]  =DB::table('assessment_category as cat')
//                    ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                    ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                    ->where([
//                        'cat.acc_session_id' => $this->currentSessionId,
////                        'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                        'ass_link.section_id' => $singleDetail->section_id,
//                        'cat.status' => "active",
//                        'ass.status' => "active",
//                        'ass_link.status' => "active",
//                        'ass.deleted_at' => null,
//                        'cat.deleted_at' => null,
//                        'ass_link.deleted_at' => null,
//                        'ass_link.gr_period_id'    =>  $gp->id,
//                        'cat.id'        =>  $cat->id
//                    ])
////                    ->get();
//                    ->count();
////                dd($mygp[$gp->id],$singleDetail->section_id,$gp->id);
//                /*$mygp[$gp->id]  =   Assessment::whereIn('id',$all_std_assessment)->where([
//                                        'assessment_category_id'    =>  $cat->id,
//                                        'grade_period_id'    =>  $gp->id
//                                    ])->count();*/
//            }
//            $all_ass_categories[$catKey]->grade_period   =   $mygp;
//        }
//        //TODO
//        //$all_assessments    =   Assessment::whereIn('id',$all_std_assessment)->get(['id','name','assessment_category_id','grade_period_id','max_point']);
//        $all_assessments = DB::table('assessment_category as cat')
//            ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//            ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//            ->where([
//                'cat.acc_session_id' => $this->currentSessionId,
////                'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                'ass_link.section_id' => $singleDetail->section_id,
//                'cat.status' => "active",
//                'ass.status' => "active",
//                'ass_link.status' => "active",
//                'ass.deleted_at' => null,
//                'cat.deleted_at' => null,
//                'ass_link.deleted_at' => null,
//            ])
//            ->where('ass_link.gr_period_id','!=',null)
//            ->select('cat.id as assessment_category_id', 'cat.name as cat_name', 'ass.name as name', 'ass.id as id', 'ass_link.weight', 'ass_link.id as ass_link_id','ass_link.gr_period_id as grade_period_id','ass.max_point')
//            ->orderBy('ass.name', "ASC")
//            ->get();
//
//
////        dd($all_ass_categories,$all_assessments);
//        //
//
//        foreach ($studentSubjects as $keySub1=>$subject) {
//            $subjects_assessments   =   [];
//            foreach ($all_grade_periods as $sinGP) {
//                foreach ($all_ass_categories as $ass_cat) {
//                    foreach ($all_assessments as $ass) {
//                        if (($sinGP == $ass->grade_period_id) && ($ass->assessment_category_id == $ass_cat->id)) {
////                            dd($ass->name);
//                            $subjects_assessments[$keySub1]->assessments  =    $ass->name;
//                        }
//                    }
//                }
//            }
//        }
//        dd($studentSubjects);

//        dd($all_ass_categories);

//        dd($all_assessments,$all_ass_categories,$studentSubjects);
//        dd($studentSubjects,$studentCoreSubjects,$allottedElectiveSubjects);
        $gradeSettings  =   GradeSetting::where([
            ['status','active'],
            ['acc_session_id',$sess_id],
            ['gr_setup_id',$grade_setup_id->gr_setup_id],
        ])->first();
        if (!$gradeSettings){
            return redirect()->back()->with('error','Please assign grade setup for this section');
        }
        $consolidate    =   $gradeSettings->consolidate;
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        $data   =   [
            'studentDetails'    =>  $studentDetails,
            'studentAcademic'   =>  $studentAcademic,
            'gradePeriods'      =>  $gradePeriods,
            'gradePeriodTotal'  =>  $gradePeriodTotal,
            'studentSubjects'     =>  $studentSubjects,
            /*'all_assessments'   =>$all_assessments,
            'all_ass_categories'    =>  $all_ass_categories*/

            'all_grade_setup_categories'   =>  $all_grade_setup_categories,
            'section_id'    =>  $singleDetail->section_id,
            'gr_setup_id'  =>  $grade_setup_id->gr_setup_id,
            'consolidate'   =>  $consolidate,
            'parent_image'   =>  $parent_image,
            'sess_id'   =>  $sess_id,
        ];
        //      return view('students.grade_book',$data);
        return view('students.transcript',$data);
    }

    public function saveStudentTranscript(Request $request){
        //dd($request->all());
        $image = $request->input('image');
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = "aaaa".'_' . time() . '.' . 'png';

        Storage::disk('public')->put('/custom_templates/transcript/'.$imageName, base64_decode($image));
        $check  =   TranscriptImage::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'std_id'            =>  $request->student_id
        ])->first();
        if ($check){
            $check->image   =   $imageName;
            $check->update();
        }
        else{
            $newTranscriptImage =   new TranscriptImage();
            $newTranscriptImage->acc_session_id =   $this->currentSessionId;
            $newTranscriptImage->std_id         =    $request->student_id;
            $newTranscriptImage->image          =   $imageName;
            $newTranscriptImage->save();
        }
        return response()->json([
            'status'    =>  "success"
        ]);
    }

    public function studNewTranscripts(Request $request,$id){
//        dd('ss');

        $display    =   false;
        $std_section_id =   AdmittedStudent::findOrFail($id,['section_id']);
        $section_time_set   =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'    =>  $std_section_id->section_id
        ])->first(['gr_setup_id']);
        if ($section_time_set){
            $grade_setting  =   GradeSetting::where([
                'gr_setup_id'   =>  $section_time_set->gr_setup_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->first(['grade_book_display']);
            if ($grade_setting){
                if ($grade_setting->grade_book_display==1){
                    $display    =   true;
                }
            }
        }
//        dd($display);
        if (!$display){
            return redirect()->route('gradings')->with('error','Grade book display is not enabled');
        }

        $singleDetail   =   AdmittedStudent::findOrFail($id);
        $section_timetable  =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'        =>  $singleDetail->section_id
        ])->first();
//        dd($section_timetable);
        $sectionName    =   Section::findOrFail($singleDetail->section_id);
        $className      =   Clas::findOrFail($sectionName->classid);
        $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($id,"student");

        //grade setup category
        $grade_setup_id =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'    =>  $singleDetail->section_id,

        ])->first(['gr_setup_id']);
        if (!$grade_setup_id){
            return redirect()->back()->with('error','Grade Setup is not assigned for this section');
        }
//        dd($studentDetails);
        $all_grade_setup_categories =   Category::where([
            'gr_setup_id'   =>  $grade_setup_id->gr_setup_id,
            'acc_session_id'    =>  $this->currentSessionId,
            'status'        =>  "active"
        ])->get(['id','name as cat_name']);
        foreach ($all_grade_setup_categories as $catKey=>$sinCat){
            $cat_assess =   Assessment::where([
                'assessment_category_id'    =>  $sinCat->id,
                'status'        =>  "active"
            ])->get(['id','name as ass_name','assessment_category_id as cat_id','max_point']);
            $all_grade_setup_categories[$catKey]->assess    =   $cat_assess;
        }
//        dd($all_grade_setup_categories);

        //category assessment
        //student subjects

        $studentCoreSubjects   =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
            ->where([
                ['alsc.class_id', '=', $sectionName->classid],
                ['alsc.acc_session_id', '=', $this->currentSessionId],
                ['alsc.deleted_at', '=', null],
                ['sub.deleted_at', '=', null],
                ['sub.status', '=', "active"],
                ['sub.subject_type', '=', "Core"],
            ])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->get();
        $allottedElectiveSubjects=DB::table('subjects as sub')
            ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
            ->where([
                'esa.student_id'    =>  $id,
                'esa.acc_session_id'    =>  $this->currentSessionId,
                'esa.section_id'    =>  $singleDetail->section_id,
                'sub.deleted_at'    =>  null,
                'sub.status'=> "active",
            ])
            ->whereIn('sub.subject_type',["MIL","Elective"])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->orderBy('sub.name','asc')
            ->get();
        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);

        //student subject cat-ass map
        foreach ($studentSubjects as $keySub=>$subject) {
            $studentSubjects[$keySub]->cat  =   $all_grade_setup_categories;
        }
//        dd($studentSubjects);

        $gradePeriods      =    GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$this->currentSessionId],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->get(['id','name','weight']);
        $gradePeriodTotal   =   GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$this->currentSessionId],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->sum('weight');
//        dd($gradePeriods);
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();


//        $studentCoreSubjects   =   DB::table('subjects as sub')
//            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
//            ->where([
//                ['alsc.class_id', '=', $sectionName->classid],
//                ['alsc.acc_session_id', '=', $this->currentSessionId],
//                ['alsc.deleted_at', '=', null],
//                ['sub.deleted_at', '=', null],
//                ['sub.status', '=', "active"],
//                ['sub.subject_type', '=', "Core"],
//            ])
//            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
//            ->get();
//        $allottedElectiveSubjects=DB::table('subjects as sub')
//                                ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
//                                ->where([
//                                    'esa.student_id'    =>  $id,
//                                    'esa.acc_session_id'    =>  $this->currentSessionId,
//                                    'esa.section_id'    =>  $singleDetail->section_id,
//                                    'sub.deleted_at'    =>  null,
//                                    'sub.status'=> "active",
//                                ])
//                                ->whereIn('sub.subject_type',["MIL","Elective"])
//                                ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
//                                ->orderBy('sub.name','asc')
//                                ->get();
//        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);
//
//        $all_std_assessment =   [];
//        $all_std_ass_cat    =   [];
//
//        $all_grade_periods    =   [];
//        $all_categories    =   [];
//        $all_assess    =   [];
//        $academic_class_subject_classes =   AcademicLinkSubjectClass::where([
//                                                'acc_session_id'    =>  $this->currentSessionId,
//                                                'class_id'          =>  $sectionName->classid
//                                            ])->get(['id']);
////        dd(array_unique( array_merge([1,2,4], [1,2,3]) ));
//        foreach ($academic_class_subject_classes as $cls){
//            //grades
//            $all_grades =   GradePeriodClassSubjectLink::where([
//                                'acc_link_sub_cls_id'   =>  $cls->id,
//                                'section_id'        =>  $singleDetail->section_id
//                            ])->pluck('gr_period_id')->values()->toArray();
//            $all_grade_periods  =   array_unique(array_merge($all_grade_periods,$all_grades));
//            //grades
//            //cat
//            $all_cat    =   AssessmentCategoryClassSubjectLink::where([
//                                'acc_link_sub_cls_id'   =>  $cls->id,
//                                'section_id'        =>  $singleDetail->section_id
//                            ])->pluck('ass_cat_id')->values()->toArray();
//            $all_categories  =   array_unique(array_merge($all_categories,$all_cat));
//            //cat
//            //ass
//            $all_ass    =   AssessmentClassSubjectLink::where([
//                'acc_link_sub_cls_id'   =>  $cls->id,
//                'section_id'        =>  $singleDetail->section_id
//            ])->pluck('assessment_id')->values()->toArray();
//            $all_assess  =   array_unique(array_merge($all_assess,$all_ass));
//            //ass
//        }
////        dd($all_grade_periods,$all_categories,$all_assess);
////        dd($academic_class_subject_classes);
//
//
//
//
//        foreach ($studentSubjects as $keySub=>$subject) {
//            $acc_cls_sub_link = AcademicLinkSubjectClass::where([
//                'acc_session_id' => $this->currentSessionId,
//                'class_id'   => $sectionName->classid,
//                'subject_id' => $subject->subId,
//            ])->first();
//
//            foreach ($all_grade_periods as $gr_period){
//                $all_grade_period_cat    =   AssessmentCategoryClassSubjectLink::where([
//                    'acc_link_sub_cls_id'   =>  $acc_cls_sub_link->id,
//                    'section_id'            =>  $singleDetail->section_id,
//                    'gr_period_id'          =>  $gr_period
//                ])->get();
//            }
//            $studentSubjects[$keySub]->gp   =   $all_grade_periods;
////            dd($studentSubjects[$keySub]->gp);
//
//
//
//
//            /*foreach ($academic_class_subject_classes_section as $myCat){
//                $check_exists    =   array_key_exists($myCat->gr_period_id,$studentSubjects[$keySub]->gp);
//                if ($check_exists){
////                    dd($check_exists);
//                    $studentSubjects[$keySub]->gp[$myCat->gr_period_id] =   $myCat->ass_cat_id;
////                    dd($studentSubjects[$keySub]->gp[$myCat->gr_period_id]);
//                }
//            }*/
////            dd($studentSubjects[$keySub]->gp,$academic_class_subject_classes_section);
//
//
//
//
//
//            $linked_assessments = DB::table('assessment_category as cat')
//                ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                ->where([
//                    'cat.acc_session_id' => $this->currentSessionId,
//                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'ass_link.section_id' => $singleDetail->section_id,
//                    'cat.status' => "active",
//                    'ass.status' => "active",
//                    'ass_link.status' => "active",
//                    'ass.deleted_at' => null,
//                    'cat.deleted_at' => null,
//                    'ass_link.deleted_at' => null,
//                ])
//                ->where('ass_link.gr_period_id','!=',null)
//                ->select('cat.id as cat_id', 'cat.name as cat_name', 'ass.name as ass_name', 'ass.id as ass_id', 'ass_link.weight', 'ass_link.id as ass_link_id','ass_link.gr_period_id as grade_period_id')
//                ->orderBy('ass.name', "ASC")
//                ->get();
////            dd($linked_assessments);
//
//            //dd($linked_assessments_tot_weight);
//            foreach ($linked_assessments as $keyGrade=>$ass){
//                $assessment =   Assessment::findOrFail($ass->ass_id,['assessment_category_id']);
////                dd($ass->ass_id);
//                if (!in_array($ass->ass_id, $all_std_assessment, TRUE)){
//                    array_push($all_std_assessment,$ass->ass_id);
//                }
//                if (!in_array($ass->cat_id, $all_std_ass_cat, TRUE)){
//                    array_push($all_std_ass_cat,$ass->cat_id);
//                }
//
//                $grade_value    =   StudentAssessmentGradeValue::where([
//                                    'ass_cls_sub_lk_id' =>  $ass->ass_link_id,
//                                    'student_id'        =>  $id
//                                ])->select(['value','student_id'])->first();
//                if ($grade_value) {
//                    $linked_assessments[$keyGrade]->std_score = $grade_value->value;
//                }
//                else{
//                    $linked_assessments[$keyGrade]->std_score = null;
//                }
//                $linked_assessments_tot_weight = DB::table('assessment_category as cat')
//                    ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                    ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                    ->where([
//                        'cat.acc_session_id' => $this->currentSessionId,
//                        'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                        'ass_link.section_id' => $singleDetail->section_id,
//                        'cat.status' => "active",
//                        'ass.status' => "active",
//                        'ass_link.status' => "active",
//                        'ass.deleted_at' => null,
//                        'cat.deleted_at' => null,
//                        'ass_link.deleted_at' => null,
//                        'cat.id'    =>  $assessment->assessment_category_id
//                    ])
//                    ->sum('ass_link.weight');
//                $linked_assessments[$keyGrade]->ass_cat_weight_tot = $linked_assessments_tot_weight;
//            }
//            $studentSubjects[$keySub]->assessments =   $linked_assessments;
//            //$studentSubjects[$keySub]->assessments_tot_weight =   $linked_assessments_tot_weight;
//            $linked_assessment_categories = DB::table('assessment_category as cat')
//                ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                ->where([
//                    'cat.acc_session_id' => $this->currentSessionId,
//                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'ass_link.section_id' => $singleDetail->section_id,
//                    'cat.status' => "active",
//                    'ass_link.status' => "active",
//                    'ass.status' => "active",
//                    'ass.deleted_at' => null,
//                    'cat.deleted_at' => null,
//                    'ass_link.deleted_at' => null,
//                ])
//                ->select('cat.id', 'cat.name')
//                ->distinct()
//                ->get();
//
//            foreach ($linked_assessment_categories as $key => $cat) {
//                $myCatAbi = AssessmentCategoryClassSubjectLink::where([
//                    'acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'section_id' => $singleDetail->section_id,
//                    'ass_cat_id' => $cat->id
//                ])->first();
//                if ($myCatAbi) {
//                    $linked_assessment_categories[$key]->weight = $myCatAbi->weight;
//                } else {
//                    $linked_assessment_categories[$key]->weight = 0;
//                }
//
//            }
////            dd($linked_assessment_categories);
//            $studentSubjects[$keySub]->assessments_categories  =   $linked_assessment_categories;
//        }
//
//
//        //
//        $all_ass_categories    =   Category::whereIn('id',$all_std_ass_cat)->get(['id','name']);
//        $mygp   =   [];
//        foreach ($all_ass_categories as $catKey=>$cat){
//            $all_ass_categories[$catKey]->count =   0;
////            $all_ass_categories[$catKey]->count =   Assessment::whereIn('id',$all_std_assessment)->where('assessment_category_id',$cat->id)->count();
//            foreach ($gradePeriods as $gp){
//                $mygp[$gp->id]  =DB::table('assessment_category as cat')
//                    ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                    ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                    ->where([
//                        'cat.acc_session_id' => $this->currentSessionId,
////                        'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                        'ass_link.section_id' => $singleDetail->section_id,
//                        'cat.status' => "active",
//                        'ass.status' => "active",
//                        'ass_link.status' => "active",
//                        'ass.deleted_at' => null,
//                        'cat.deleted_at' => null,
//                        'ass_link.deleted_at' => null,
//                        'ass_link.gr_period_id'    =>  $gp->id,
//                        'cat.id'        =>  $cat->id
//                    ])
////                    ->get();
//                    ->count();
////                dd($mygp[$gp->id],$singleDetail->section_id,$gp->id);
//                /*$mygp[$gp->id]  =   Assessment::whereIn('id',$all_std_assessment)->where([
//                                        'assessment_category_id'    =>  $cat->id,
//                                        'grade_period_id'    =>  $gp->id
//                                    ])->count();*/
//            }
//            $all_ass_categories[$catKey]->grade_period   =   $mygp;
//        }
//        //TODO
//        //$all_assessments    =   Assessment::whereIn('id',$all_std_assessment)->get(['id','name','assessment_category_id','grade_period_id','max_point']);
//        $all_assessments = DB::table('assessment_category as cat')
//            ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//            ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//            ->where([
//                'cat.acc_session_id' => $this->currentSessionId,
////                'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                'ass_link.section_id' => $singleDetail->section_id,
//                'cat.status' => "active",
//                'ass.status' => "active",
//                'ass_link.status' => "active",
//                'ass.deleted_at' => null,
//                'cat.deleted_at' => null,
//                'ass_link.deleted_at' => null,
//            ])
//            ->where('ass_link.gr_period_id','!=',null)
//            ->select('cat.id as assessment_category_id', 'cat.name as cat_name', 'ass.name as name', 'ass.id as id', 'ass_link.weight', 'ass_link.id as ass_link_id','ass_link.gr_period_id as grade_period_id','ass.max_point')
//            ->orderBy('ass.name', "ASC")
//            ->get();
//
//
////        dd($all_ass_categories,$all_assessments);
//        //
//
//        foreach ($studentSubjects as $keySub1=>$subject) {
//            $subjects_assessments   =   [];
//            foreach ($all_grade_periods as $sinGP) {
//                foreach ($all_ass_categories as $ass_cat) {
//                    foreach ($all_assessments as $ass) {
//                        if (($sinGP == $ass->grade_period_id) && ($ass->assessment_category_id == $ass_cat->id)) {
////                            dd($ass->name);
//                            $subjects_assessments[$keySub1]->assessments  =    $ass->name;
//                        }
//                    }
//                }
//            }
//        }
//        dd($studentSubjects);

//        dd($all_ass_categories);

//        dd($all_assessments,$all_ass_categories,$studentSubjects);
//        dd($studentSubjects,$studentCoreSubjects,$allottedElectiveSubjects);
        $gradeSettings  =   GradeSetting::where([
            ['status','active'],
            ['acc_session_id',$this->currentSessionId],
            ['gr_setup_id',$grade_setup_id->gr_setup_id],
        ])->first();
        $consolidate    =   $gradeSettings->consolidate;



        /*$singleDetail   =   AdmittedStudent::findOrFail($id);
        $section_timetable  =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'        =>  $singleDetail->section_id
        ])->first();
//        dd($section_timetable);
        $sectionName    =   Section::findOrFail($singleDetail->section_id);
        $className      =   Clas::findOrFail($sectionName->classid);
        $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($id,"student");

        //grade setup category
        $grade_setup_id =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'    =>  $singleDetail->section_id,

        ])->first(['gr_setup_id']);
        if (!$grade_setup_id){
            return redirect()->back()->with('error','Grade Setup is not assigned for this section');
        }
//        dd($studentDetails);
        $all_grade_setup_categories =   Category::where([
            'gr_setup_id'   =>  $grade_setup_id->gr_setup_id,
            'acc_session_id'    =>  $this->currentSessionId,
            'status'        =>  "active"
        ])->get(['id','name as cat_name']);
        foreach ($all_grade_setup_categories as $catKey=>$sinCat){
            $cat_assess =   Assessment::where([
                'assessment_category_id'    =>  $sinCat->id,
                'status'        =>  "active"
            ])->get(['id','name as ass_name','assessment_category_id as cat_id','max_point']);
            $all_grade_setup_categories[$catKey]->assess    =   $cat_assess;
        }
//        dd($all_grade_setup_categories);

        //category assessment
        //student subjects

        $studentCoreSubjects   =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
            ->where([
                ['alsc.class_id', '=', $sectionName->classid],
                ['alsc.acc_session_id', '=', $this->currentSessionId],
                ['alsc.deleted_at', '=', null],
                ['sub.deleted_at', '=', null],
                ['sub.status', '=', "active"],
                ['sub.subject_type', '=', "Core"],
            ])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->get();
        $allottedElectiveSubjects=DB::table('subjects as sub')
            ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
            ->where([
                'esa.student_id'    =>  $id,
                'esa.acc_session_id'    =>  $this->currentSessionId,
                'esa.section_id'    =>  $singleDetail->section_id,
                'sub.deleted_at'    =>  null,
                'sub.status'=> "active",
            ])
            ->whereIn('sub.subject_type',["MIL","Elective"])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->orderBy('sub.name','asc')
            ->get();
        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);

        //student subject cat-ass map
        foreach ($studentSubjects as $keySub=>$subject) {
            $studentSubjects[$keySub]->cat  =   $all_grade_setup_categories;
        }
//        dd($studentSubjects);

        $gradePeriods      =    GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$this->currentSessionId],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->get(['id','name','weight']);
        $gradePeriodTotal   =   GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$this->currentSessionId],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->sum('weight');

        $gradeSettings  =   GradeSetting::where([
            ['status','active'],
            ['acc_session_id',$this->currentSessionId],
            ['gr_setup_id',$grade_setup_id->gr_setup_id],
        ])->first();
        if (!$gradeSettings){
            return redirect()->back()->with('error','Grade Setup not found for this section');
        }
        $consolidate    =   $gradeSettings->consolidate;



        */
        $allTranscripts  =   Transcript::all(['id as t_id','transcript_name as name']);
        $all_transcripts    =   MyHelper::hashDBIds(['t_id'],$allTranscripts);
//        dd($all_transcripts);
        $check  =   TranscriptImage::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'std_id'            => $id
        ])->first();
        if ($check){
            $link   =   asset('storage/custom_templates/transcript/'.$check->image);
        }
        else{
            $link   =   null;
        }
        $data   =   [
            'studentDetails'    =>  $studentDetails,
            'studentAcademic'   =>  $studentAcademic,
            'gradePeriods'      =>  $gradePeriods,
            'gradePeriodTotal'  =>  $gradePeriodTotal,
            'studentSubjects'     =>  $studentSubjects,
            'all_grade_setup_categories'   =>  $all_grade_setup_categories,
            'section_id'    =>  $singleDetail->section_id,
            'gr_setup_id'  =>  $grade_setup_id->gr_setup_id,
            'consolidate'   =>  $consolidate,
            'all_transcripts'   =>  $all_transcripts,
            'link'              =>  $link
        ];
        return view('students.std-view-transcript',$data);
    }

    //method to delete student incident
    public function incidentDelete(Request $request){
        Incident::where('id',$request->incident_id)->delete();
        return response()->json([
            'status'  => 'success',
            'message' => 'Incident deleted successfully',
        ]);
    }

    //method to delete student routine checkup
    public function checkupDelete(Request $request){
        RoutineCheckUp::where('id',$request->checkup_id)->delete();
        return response()->json([
            'status'  => 'success',
            'message' => 'Routine Checkup deleted successfully',
        ]);
    }

    public function searchStudentsApplication(Request $request){
   //     dd($request->all());
        $searchKey  =   $request->search;
      //  dd(preg_match('/^\S.*\s.*\S$/', $searchKey));

        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
//            dd('number');
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    'status'      =>  "active",
                    'user_type'   =>  "student"
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student");
                }
            }
            else{
                //parents phone
                $parents    =   ParentGuardian::where('mobile','LIKE',"%{$searchKey}%")->get(['id']);
                foreach ($parents as $parent){
                    $students   =   AdmittedStudent::where('parent_id',$parent->id)->get(['id']);

                    foreach ($students as $key_std=>$student){
                        $login  =   Login::where([
                            'user_type' =>  "student",
                            'user_id' =>  $student->id,
                            'status' =>  "active",
                        ])->first();
                        /*if(!in_array($login->search, $all_unique_ids, true)){*/
                            array_push($all_unique_ids, $login->search);
                            $studentsArray[$key_std]    = MyHelper::singleUserDetail($student->id,"student");
                     /*   }*/
                    }
                }
            //        dd($studentsArray);
//                    dd('phone');
            }
        }
        elseif (is_string($searchKey)){
            $space = preg_match('/^\S.*\s.*\S$/', $searchKey);

            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            if($space == 0){
                $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_first_name')
                    ->orWhere('df.field_id','student_last_name')
                    ->select('df.id')
                    ->get();
                foreach ($studentFirstNameDFid as $key=>$student){
                    $students   =   DB::table('admitted_students as ads')
                        ->join('student_inserts as si','ads.id','=','si.student_id')
                        ->where([
                            'ads.deleted_at'    =>  null,
                            'si.deleted_at'    =>  null,
                            'si.dynamic_field_id'    =>  $student->id,
                        ])
                        ->where('value','LIKE',"%{$searchKey}%")
                        ->select('ads.id','si.value')
                        ->get();
                    $studentFirstNameDFid[$key]->name = $students;
                }
                // dd($studentFirstNameDFid);
                foreach ($studentFirstNameDFid as $studentName) {
                    foreach ($studentName->name as $student) {
                        $login = Login::where([
                            'user_type' => "student",
                            'user_id' => $student->id,
                            'status' =>  "active",
                        ])->first();
                        if($login) {
                            if (!in_array($login->unique_id, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $login->unique_id);
                                $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                            }
                        }
                    }
                }
            }
            elseif($space == 1){
                $fullName = explode(' ',$searchKey);

                $FirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_first_name')
                    ->select('df.id')
                    ->first();

                $LastNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_last_name')
                    ->select('df.id')
                    ->first();

                $studentFullName   =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','=','si.student_id')
                    ->where([
                        'ads.deleted_at'    =>  null,
                        'si.deleted_at'    =>  null,
                        'si.dynamic_field_id'    =>  $FirstNameDFid->id,
                    ])
                    ->where('value','LIKE',"%{$fullName[0]}%")
                    ->select('ads.id','si.value')
                    ->get();

                $studentFullNames   =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','=','si.student_id')
                    ->where([
                        'ads.deleted_at'    =>  null,
                        'si.deleted_at'    =>  null,
                        'si.dynamic_field_id'    =>  $LastNameDFid->id,
                    ])
                    ->where('value','LIKE',"%{$fullName[1]}%")
                    ->select('ads.id','si.value')
                    ->get();

                foreach ($studentFullName as $student) {
                    $login = Login::where([
                        'user_type' => "student",
                        'user_id' => $student->id,
                        'status' =>  "active",
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        /*$studentsArray[] = MyHelper::singleUserDetail($student->id, "student");*/
                        $studentsArray[]   =  MyHelper::getUserDyFdValue('student',$student->id,$FirstNameDFid->id)."  ".MyHelper::getUserDyFdValue('student',$student->id,$LastNameDFid->id);
                    }
                }
            }
        }
        else{
            dd('other 2');
        }
        $user_type = Auth::user()->user_type;
//dd($studentsArray);
        $login = Login::where([
            'user_id' => Auth::user()->user_id,
            'user_type' => $user_type
        ])->first();

       /* $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'student-search',
                'model_has_permissions.model_id' => $login->id
            ])->first();*/

        if (Auth::user()->hasPermissionTo('student-search')){
            return response()->json($studentsArray);
        }
        elseif ($user_type=="super_admin"||$user_type=="admin"){
            return response()->json($studentsArray);
        }
        else{
            return response()->json(['status'    =>  'error','message'    =>  'permission not given']);
        }
    }

    public function studentAlert(Request $request,$sId,$sess_id){
        $retrieveStudentActivities  =   StudentActvity::where('student_id',$sId)
            ->orderBy('created_at','DESC')
            ->get();
        $singleDetail     =   AdmittedStudent::findOrFail($sId);
        $studentAcademic  =   MyHelper::studentAcademic($sId,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($sId,"student");
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        return view('students.student-alert',[
            'retrieveStudentActivities'  =>   $retrieveStudentActivities,
            'sID'                        =>   $sId,
            'singleStudent'              =>   1,
            'studentAcademic'               =>  $studentAcademic,
            'studentDetails'                =>  $studentDetails,
            'parent_image'                =>  $parent_image,
            'sess_id'                =>  $sess_id,
        ]);
    }

    public function studentHostel(Request $request,$sId,$sess_id){
        $retrieveStudentActivities  =   StudentActvity::where('student_id',$sId)
            ->orderBy('created_at','DESC')
            ->get();
        $singleDetail     =   AdmittedStudent::findOrFail($sId);
        $studentAcademic  =   MyHelper::studentAcademic($sId,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($sId,"student");
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        return view('students.student-hostel',[
            'retrieveStudentActivities'  =>   $retrieveStudentActivities,
            'sID'                        =>   $sId,
            'singleStudent'              =>   1,
            'studentAcademic'               =>  $studentAcademic,
            'studentDetails'                =>  $studentDetails,
            'parent_image'                =>  $parent_image,
            'sess_id'                =>  $sess_id,
        ]);
    }

    public function studentCertificate(Request $request,$sId,$sess_id){
        $retrieveStudentActivities  =   StudentActvity::where('student_id',$sId)
            ->orderBy('created_at','DESC')
            ->get();
        $singleDetail     =   AdmittedStudent::findOrFail($sId);
        $studentAcademic  =   MyHelper::studentAcademic($sId,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($sId,"student");
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        return view('students.student-certificate',[
            'retrieveStudentActivities'  =>   $retrieveStudentActivities,
            'sID'                        =>   $sId,
            'singleStudent'              =>   1,
            'studentAcademic'               =>  $studentAcademic,
            'studentDetails'                =>  $studentDetails,
            'parent_image'                =>  $parent_image,
            'sess_id'                =>  $sess_id,
        ]);
    }

    public function teacherSubjectAllocated($tid,$type=null,$cls=null,$sess_id=null){
        if ($type=="elective"){
            if ($sess_id<>null) {
                /* $teachersSectionSubjects = DB::table('subjects as sub')
                     ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')*/
                /*$teachersSectionSubjects    =   DB::table('classes as cls')
                    ->join('academic_link_subject_classes as clsSub', 'cls.id', '=', 'clsSub.class_id')
                    ->join('subjects as sub', 'sub.id', '=', 'clsSub.subject_id')
                    ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')*/
                $teachersSectionSubjects    =   DB::table('subjects as sub')
                    ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')
                    ->where([
                        ['sub.subject_type', '=', 'Elective'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
//                        ['clsSub.acc_session_id', '=', $this->currentSessionId],
                        ['tsc.acc_session_id', '=', $this->currentSessionId],
//                        ['cls.deleted_at', '=', null],
//                        ['clsSub.deleted_at', '=', null],
                        ['tsc.deleted_at', '=', null],
                    ])
                    ->orderBy('sub.name', "ASC")
                    ->select('*')
                    ->get();
            }
            else if ($sess_id==null){
                /*$teachersSectionSubjects = DB::table('subjects as sub')
                    ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')*/
                $teachersSectionSubjects    =   DB::table('classes as cls')
                    ->join('academic_link_subject_classes as clsSub', 'cls.id', '=', 'clsSub.class_id')
                    ->join('subjects as sub', 'sub.id', '=', 'clsSub.subject_id')
                    ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')
                    ->where([
                        ['sub.subject_type', '=', 'Elective'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['cls.deleted_at', '=', null],
                        ['clsSub.deleted_at', '=', null],
                        ['tsc.deleted_at', '=', null],
                    ])
                    ->orderBy('sub.name', "ASC")
                    ->select('*')
                    ->get();
            }
            return $teachersSectionSubjects;
        }
        elseif ($type=="core"){
            if ($sess_id<>null) {
                $teachersSectionSubjects =  DB::table('subjects as sub')
                    ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')
                    ->where([
                        ['sub.subject_type', '=', 'Core'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['tsc.acc_session_id', '=', $this->currentSessionId],
                        ['tsc.deleted_at', '=', null],
                    ])
                    ->orderBy('sub.name', "ASC")
                    ->select('*')
                    ->get();
            }
            elseif ($sess_id==null){
                $teachersSectionSubjects = DB::table('classes as cls')
                    ->join('academic_link_subject_classes as clsSub', 'cls.id', '=', 'clsSub.class_id')
                    ->join('subjects as sub', 'sub.id', '=', 'clsSub.subject_id')
                    ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')
                    ->where([
                        ['cls.id', '=', $cls],
                        ['sub.subject_type', '=', 'Core'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['cls.deleted_at', '=', null],
                        ['clsSub.deleted_at', '=', null],
                        ['tsc.deleted_at', '=', null],
                    ])
                    ->orderBy('sub.name', "ASC")
                    ->select('*')
                    ->get();
            }
            return $teachersSectionSubjects;
        }
        elseif ($type=="MIL"){
            if ($sess_id<>null) {
                $teachersSectionSubjects = DB::table('subjects as sub')
                    ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')
                    ->where([
                        ['sub.subject_type', '=', 'MIL'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['tsc.acc_session_id', '=', $this->currentSessionId],
                        ['tsc.deleted_at', '=', null],
                    ])
                    ->orderBy('sub.name', "ASC")
                    ->select('*')
                    ->get();
            }
            elseif ($sess_id==null){
                $teachersSectionSubjects = DB::table('classes as cls')
                    ->join('academic_link_subject_classes as clsSub', 'cls.id', '=', 'clsSub.class_id')
                    ->join('subjects as sub', 'sub.id', '=', 'clsSub.subject_id')
                    ->join('teacher_subject_capables as tsc', 'sub.id', '=', 'tsc.subject_id')
                    ->where([
                        ['cls.id', '=', $cls],
                        ['sub.subject_type', '=', 'MIL'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['cls.deleted_at', '=', null],
                        ['clsSub.deleted_at', '=', null],
                        ['tsc.deleted_at', '=', null],
                    ])
                    ->orderBy('sub.name', "ASC")
                    ->select('*')
                    ->get();
            }
            return $teachersSectionSubjects;
        }
        else{
            return 0;
        }

    }

    public function studentSchedule(Request $request,$id)
    {
        $singleDetail = AdmittedStudent::findOrFail($id);
        //dd($singleDetail);

        $studentAcademic = MyHelper::studentAcademic($id, $singleDetail->section_id);

        $studentDetails = MyHelper::singleUserDetail($id, "student");
        $parent_image = ParentGuardian::where('id', $singleDetail->id)->select('father_image', 'mother_image')->first();

        $section_details  =   Section::findOrFail($singleDetail->section_id);
        $class_details  =   Clas::findOrFail($section_details->classid);

        //dd($class_details);
        $start = Carbon::today();
        $edit   =   true;
        $end    =  Carbon::parse($request->scheduleDate)->endOfWeek()->subDay('1');
        $dateAbiIterate  =  Carbon::parse($request->scheduleDate);
        $diff_start_end =   $start->diffInDays($end)+1;
        $dayDate  =  [];
        for($i=0;$i<$diff_start_end;$i++){
            $dayDate[]  =  [Carbon::parse($dateAbiIterate)->format('l'),$dateAbiIterate->format('d-m-Y')];
            $dateAbiIterate->addDay('1');
        }
        $start->format('Y-m-d');
        $end->format('Y-m-d');
        $allSectionTimeTable    =   DB::table('section_time_tables as stt')
            ->join('sections as sec','sec.id','=','stt.section_id')
            ->join('time_set_periods as tsp','tsp.id','=','stt.period_id')
            ->join('subjects as sub','sub.id','=','stt.subject_id')
            ->where([
                'stt.status'    =>  'active',
                'stt.alternate' =>  null,
                'sub.deleted_at'    =>  null,
                'stt.deleted_at'    =>  null,
                'sec.deleted_at'    =>  null,
                'tsp.deleted_at'    =>  null,
            ])
            ->select('tsp.start_time as start_time','tsp.end_time as end_time','sub.name as subName','sec.name as secName','stt.day as day','stt.teacher_id as teacher_id','sub.subject_type')
            ->orderBy('tsp.start_time', 'asc')
            ->get();


        $retrieveSectionTimeTables = DB::table('section_time_tables as sct')
            ->leftJoin('subject_categories as sc', 'sct.category_id', '=', 'sc.id')
            ->where([
                ['sct.section_id', $request->section],
                ['sct.status', 'active'],
                ['sct.deleted_at', null],
                ['sct.alternate', null],
                ['sc.deleted_at', null]
            ])
            ->select('sct.*', 'sc.category_short_code', 'sc.id as sc_id')
            ->whereBetween('sct.date',[$start,$end])
            ->orderBy('sct.date','ASC')
            ->get();
//            dd($retrieveSectionTimeTables);

        // dump($retrieveSectionTimeTables);
        // dd($retrieveSectionTimeTables);
        $teacher_section  =  DB::table('classes as cls')
            ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
            ->join('subjects as sub','sub.id','=','clsSub.subject_id')
            ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
            ->join('teachers as tea','tea.id','=','tsc.teacher_id')
            ->where([
                ['cls.id','=',$request->clas],
                ['tsc.class_id','=',$request->clas],
                ['sub.subject_type','=','Core'],
                ['sub.deleted_at','=',null],
                ['tsc.deleted_at','=',null],
                ['cls.deleted_at','=',null],
                ['clsSub.deleted_at','=',null],
                ['tea.deleted_at','=',null],
                ['tsc.acc_session_id','=',$this->currentSessionId],
            ])
            ->select('*')
            ->get();
        $teacher_section1  =   DB::table('classes as cls')
            ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
            ->join('subjects as sub','sub.id','=','clsSub.subject_id')
            ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
            ->join('teachers as tea','tea.id','=','tsc.teacher_id')
            ->where([
                ['cls.id','=',$request->clas],
                ['tsc.class_id','=',$request->clas],
                ['sub.subject_type','=','Core'],
                ['sub.deleted_at','=',null],
                ['tsc.deleted_at','=',null],
                ['cls.deleted_at','=',null],
                ['clsSub.deleted_at','=',null],
                ['tea.deleted_at','=',null],
                ['tsc.acc_session_id','=',$this->currentSessionId],
            ])
            ->select('*')
            ->groupby('tea.id')
            ->get();
        $teachers   =   MyHelper::allUsers('teachers');
//             dd($teachers);
        foreach ($teachers as $key=>$tea){
            $teachersSectionSubjects    =   $this->teacherSubjectAllocated($tea['id'],"core",$request->clas,$this->currentSessionId);
            $teachersSectionSubjectsElective    =   $this->teacherSubjectAllocated($tea['id'],"elective",$request->clas,$this->currentSessionId);
//                dd($teachersSectionSubjectsElective);
            $teachersSectionSubjectsMIL    =   $this->teacherSubjectAllocated($tea['id'],"MIL",$request->clas,$this->currentSessionId);

            //dd($teachersSectionSubjects);
            $teachers[$key]['subjects']['core'] =   $teachersSectionSubjects;
            $teachers[$key]['subjects']['elective'] =   $teachersSectionSubjectsElective;
            $teachers[$key]['subjects']['mil'] =   $teachersSectionSubjectsMIL;
        }
//            dd($teachers);

        $teacher_section_elective  =  DB::table('classes as cls')
            ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
            ->join('subjects as sub','sub.id','=','clsSub.subject_id')
            ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
            ->join('teachers as tea','tea.id','=','tsc.teacher_id')
            ->where([
                ['cls.id','=',$request->clas],
                ['tsc.class_id','=',$request->clas],
                ['sub.subject_type','=','Elective'],
                ['sub.deleted_at','=',null],
                ['tsc.deleted_at','=',null],
                ['cls.deleted_at','=',null],
                ['clsSub.deleted_at','=',null],
                ['tea.deleted_at','=',null],
                ['tsc.acc_session_id','=',$this->currentSessionId],
            ])
            ->select('*')
            ->get();

        $teacher_section1_elective  =   DB::table('classes as cls')
            ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
            ->join('subjects as sub','sub.id','=','clsSub.subject_id')
            ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
            ->join('teachers as tea','tea.id','=','tsc.teacher_id')
            ->where([
                ['cls.id','=',$request->clas],
                ['tsc.class_id','=',$request->clas],
                ['sub.subject_type','=','Elective'],
                ['sub.deleted_at','=',null],
                ['tsc.deleted_at','=',null],
                ['cls.deleted_at','=',null],
                ['clsSub.deleted_at','=',null],
                ['tea.deleted_at','=',null],
                ['tsc.acc_session_id','=',$this->currentSessionId],
            ])
            ->select('*')
            ->groupby('tea.id')
            ->get();

        //dd($teacher_section_elective,$teacher_section1_elective);
        $sectionTimeSet  =   DB::table('section_time_sets as sts')
            ->join('time_sets as ts','ts.id','=','sts.time_sets_id')
            ->where([
                'sts.section_id'    =>  $request->section,
                'sts.deleted_at'    =>  null,
                'ts.deleted_at'    =>  null,
                'sts.acc_session_id'    =>  $this->currentSessionId,
            ])
            ->select('ts.id as tsId','ts.time_set_name as tsName')
            ->first();

        if (!$sectionTimeSet){
            return redirect()->back()->with('error','Time Set not assigned for this section.');
        }

        $sectionTimeSetPeriod  =   TimeSetPeriod::where('time_set_id',$sectionTimeSet->tsId)->get();

        $allClass    =  MyHelper::academic('classes',$this->currentSessionId);
        $allSection  =  MyHelper::academic('sections',$this->currentSessionId);

        $sectionID          =   Section::findOrFail($singleDetail->section_id);
        $allClassSections   =   MyHelper::academic('sections',$this->currentSessionId,$sectionID->classid);

        //$secTimeSet  =  SectionTimeSet::all();

        $schoolRoom  =  DB::table('school_rooms as sr')
            ->join('room_multi_types as rmt','sr.id','=','rmt.room_id')
            ->join('school_room_types as srt','srt.id','=','rmt.room_type_id')
            ->where([
                'srt.type_name' =>  'Class',
                'sr.deleted_at' =>  null,
                'srt.deleted_at' =>  null,
                'rmt.deleted_at' =>  null,
            ])
            ->select('sr.id','sr.room_number')
            ->get();


        /*$edit   =   false;
        $start = Carbon::today();
        $end = Carbon::parse($request->scheduleDate);
       // dd($end);
        //$today = Carbon::today();

        $dateAbiIterate = Carbon::parse($request->scheduleDate);
        $diff_start_end = $start->diffInDays($end) + 1;

        $dayDate = [];
        for ($i = 0; $i < $diff_start_end; $i++) {
                $dayDate[] = [Carbon::parse($dateAbiIterate)->format('l'), $dateAbiIterate->format('d-m-Y')];
                $dateAbiIterate->addDay('1');
            }
        $start->format('Y-m-d');
        $end->format('Y-m-d');
       // $today->format('Y-m-d');
        $allSectionTimeTable = DB::table('section_time_tables as stt')
            ->join('sections as sec', 'sec.id', '=', 'stt.section_id')
            ->join('time_set_periods as tsp', 'tsp.id', '=', 'stt.period_id')
            ->join('subjects as sub', 'sub.id', '=', 'stt.subject_id')
            ->where([
                    ['stt.status', '=', 'active'],
                    ['stt.alternate', '=', null],
                    ['stt.deleted_at', '=', null],
                    ['sec.deleted_at', '=', null],
                    ['tsp.deleted_at', '=', null],
                    ['sub.deleted_at', '=', null],
                ])
            ->select('tsp.start_time as start_time', 'tsp.end_time as end_time', 'sub.name as subName', 'sec.name as secName', 'stt.day as day', 'stt.teacher_id as teacher_id', 'sub.subject_type')
            ->orderBy('tsp.start_time', 'asc')
            ->get();

        $retrieveSectionTimeTables = DB::table('section_time_tables as sct')
            ->leftJoin('subject_categories as sc', 'sct.category_id', '=', 'sc.id')
            ->where([
                    ['sct.section_id', $request->section],
                    ['sct.status', 'active'],
                    ['sct.deleted_at', null],
                    ['sct.alternate', null],
                    ['sc.deleted_at', null]
                ])
            ->select('sct.*', 'sc.category_short_code', 'sc.id as sc_id')
            ->whereBetween('sct.date', [$start,$end])
            ->orderBy('sct.date', 'ASC')
            ->get();
        //dd($retrieveSectionTimeTables);

            $check_period = SectionTimeTable::where([
                'date' => $start
            ])->first();
            if ($check_period) {
                $time_set_period = TimeSetPeriod::findOrFail($check_period->period_id);


                $sectionTimeSet = TimeSet::findOrFail($time_set_period->time_set_id, ['id as tsId', 'time_set_name as tsName']);


                $sectionTimeSetPeriod = TimeSetPeriod::where('time_set_id', $sectionTimeSet->tsId)->get();
                $allClass = MyHelper::academic('classes', $this->currentSessionId);
                $allSection = MyHelper::academic('sections', $this->currentSessionId);

                $sectionID = Section::findOrFail($singleDetail->section_id);


                $allClassSections = MyHelper::academic('sections', $this->currentSessionId, $sectionID->classid);

                $schoolRoom = DB::table('school_rooms as sr')
                    ->join('room_multi_types as rmt', 'sr.id', '=', 'rmt.room_id')
                    ->join('school_room_types as srt', 'srt.id', '=', 'rmt.room_type_id')
                    ->where([
                        'srt.type_name' => 'Class',
                        'sr.deleted_at' => null,
                        'srt.deleted_at' => null,
                        'rmt.deleted_at' => null,
                    ])
                    ->select('sr.id', 'sr.room_number')
                    ->get();
                 //dd($schoolRoom);

            }*/
//            dd($sectionTimeSetPeriod);
        return view('students.student-class-schedule-all', [
            'studentDetails' => $studentDetails,
            'studentAcademic' => $studentAcademic,
            'parent_image' => $parent_image,
            'allSectionTimeTable' => $allSectionTimeTable,
            'retrieveSectionTimeTables' => $retrieveSectionTimeTables,
            'sectionTimeSetPeriod' => $sectionTimeSetPeriod,
            'allClass' => $allClass,
            'allSection' => $allSection,
            'allClassSections' => $allClassSections,
            'class_details' => $class_details,
            'section_details' => $section_details,
            'schoolRoom' => $schoolRoom,
            'diff_start_end' =>  $diff_start_end,
            'dayDate'  =>  $dayDate,
            'show'     =>  1,
            'edit'     =>   $edit,
            /*'today' => $today,*/
        ]);
    }

    public function studentWizard(){
        $allClasses     =   MyHelper::academic('classes',$this->currentSessionId);
        //$allDept      = Department::orderBy('name', 'asc')->get();
        $groupType    = GroupType::where('group_type', "student")->first();
        $fieldType    = FieldType::all();
        $fieldRule    = FieldRule::all();
        $fieldOptions = FieldOption::all();

        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id','df.char_limit','df.otp_validation')
            ->orderBy('df.position', 'ASC')
            ->get();

        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
            'group_type_id'    =>  $groupType->id,
            'status'           =>  "active",
            'deleted_at'       =>   null
        ])->get();
        $fieldValidation = FieldValidation::all();
        //$allCourses     =   AcademicCourse::where([['status','active']])->orderBy('name','asc')->get();
        $allCourses     =   DB::table('academic_courses as crs')
            ->join('session_courses as sessCrs','crs.id','=','sessCrs.course_id')
            ->where([
                ['sessCrs.acc_session_id','=',$this->currentSessionId],
                ['crs.status','=','active'],
                ['crs.deleted_at','=',null],
                ['sessCrs.deleted_at','=',null],
            ])

            ->select('crs.id','crs.name','crs.short_code')
            ->orderBy('crs.name','ASC')
            ->get();
        $data = [
            'groupType'         =>      $groupType,
            'fieldType'         =>      $fieldType,
            'fieldRule'         =>      $fieldRule,
            'dynamicField'      =>      $dynamicField,
            'dynamicGroup'      =>      $dynamicGroup,
            'fieldValidation'   =>      $fieldValidation,
            'fieldOptions'      =>      $fieldOptions,
            'allClasses'        =>      $allClasses,
            'allCourses'        =>      $allCourses,
        ];
        return view('students.student-wizard',$data);
    }

    function validateDynamicGroup(Request $request){
//        dd($request->all());
        $groupType = GroupType::where('group_type', 'student')->first();
        $df = DB::table('dynamic_fields')
            ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
            ->where([
                'dynamic_groups.group_type_id' => $groupType->id,
                'dynamic_groups.deleted_at' => null,
                'dynamic_fields.deleted_at' => null,
                'dynamic_fields.status' => "active",
                'dynamic_groups.status' => "active",
                'dynamic_groups.id' => $request->dgid,
            ])
            ->where('dynamic_groups.id','<>',9)
            ->select('dynamic_fields.id', 'dynamic_fields.label_name')
            ->get();
        foreach ($df as $singleFormData) {
            $validationRules = "";
            if (DynamicField::where('id', $singleFormData->id)->exists()) {
                //find All the field rules
                /*$fieldRules = DB::table('dynamic_fields')
                    ->join('field_rules', 'dynamic_fields.field_rule_id', 'field_rules.id')
                    ->where('dynamic_fields.id', $singleFormData->id)
                    ->where('dynamic_fields.field_rule_id', '<>', NULL)
                    ->first();*/

                //check for field validations
                $fieldValidations = DB::table('dynamic_fields')
                    ->join('field_validations', 'dynamic_fields.field_validation_id', 'field_validations.id')
                    ->where('dynamic_fields.id', $singleFormData->id)
                    ->first();
                if ($fieldValidations) {
                    if ($fieldValidations->validator_name == "required") {
                        $validationRules = 'required';
                    }elseif ($fieldValidations->validator_name == "optional"){
                        $validationRules = '';
                    }
                }

                $fieldRules = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields', 'dynamic_fields.dynamic_group_id', 'dg.id')
                    ->join('field_rules', 'dynamic_fields.field_rule_id', 'field_rules.id')
                    ->where('dynamic_fields.id', $singleFormData->id)
                    ->where('dynamic_fields.status','active')
                    ->where('dg.status','active')
                    ->where('dynamic_fields.field_rule_id', '<>', NULL)
                    ->first();
                if ($fieldRules) {
                    $value = $fieldRules->rule_type;
                    if ($validationRules == "") {
                        if ($value == "date") {
                            $validationRules = 'date';
                        } elseif ($value == "number") {
                            $validationRules = 'numeric';
                        } elseif ($value == "text") {
                            $validationRules = 'regex:/^[a-zA-Z0-9.,-:;\s]+$/';
                            //$validationRules = 'regex:/^[a-zA-Z0-9\s]+$/';
                        } elseif ($value == "password") {
                            $validationRules = 'alpha_num';
                        } elseif ($value == "email") {
                            $validationRules = 'email';
                        }
                    }
                }
//                dd($validationRules);

                $mx = $singleFormData->id;
                $additionalRequest[$singleFormData->label_name]= $request->$mx;
                $keyValues[$singleFormData->label_name] = $validationRules;
            }
        }
        $request->merge($additionalRequest);
        //$array1['department'] = 'required';
        $array2['clas'] = 'required|exists:classes,id';
        $array3['section'] = 'required|exists:sections,id';
        $array3['admission_type'] = 'required';

        $finalArray = array_merge($array3,$keyValues);
        //$finalArray = array_merge($array1,$array3,$keyValues);
        //dd($finalArray);
        $validatedData=$request->validate($finalArray);

        return response()->json([
            'status'    =>  "",
            'message'   =>  "",
            'errors'    =>  ""
        ]);
    }

    public  function searchSubjectAllocations(Request $request){
        //dd($request->all());
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->unique_id,
                    'user_type'   =>  "student"
                ])->first();
                //        dd($loginTable);
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student");
                    //    dd($studentsArray);
                }
            }
            else{
                //parents phone
                $parents    =   ParentGuardian::where('mobile','LIKE',"%{$searchKey}%")->get(['id']);
                foreach ($parents as $parent){
                    $students   =   AdmittedStudent::where('parent_id',$parent->id)->get(['id']);
                    foreach ($students as $student){
                        $login  =   Login::where([
                            'user_type' =>  "student",
                            'user_id' =>  $student->id,
                        ])->first();
                        if(!in_array($login->unique_id, $all_unique_ids, true)){
                            array_push($all_unique_ids, $login->unique_id);
                            $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student");
                        }
                    }
                }
//                    dd($parents);
//                    dd('phone');
            }
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $students   =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','=','si.student_id')
                ->where([
                    'ads.deleted_at'    =>  null,
                    'si.deleted_at'    =>  null,
                    'si.dynamic_field_id'    =>  $studentFirstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('ads.id','si.value')
                ->get();
//            dd($students);
            foreach ($students as $student) {
                $login = Login::where([
                    'user_type' => "student",
                    'user_id' => $student->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                }
            }
        }
        else{
            dd('other 2');
        }
//        dd($all_unique_ids);
//        dd($studentsArray);

        /*$studentDetails   =   MyHelper::singleUserDetail($student->id,"student");*/
        //dd(array($studentDetails));
        $retrieveSectionID = AcademicStudentSession::where([
            'student_id' => $loginTable->user_id,
            'session_id' => $this->currentSessionId,
            ])->first();

       // dd($retrieveSectionID);
        $retrieveClassID = Section::join('session_sections as ss','ss.section_id','sections.id')
            ->where([
            'sections.id'       => $retrieveSectionID->section_id,
            'ss.acc_session_id' => $this->currentSessionId,
        ])->first();
     //   dd($retrieveClassID);
        $allClassSections    =   MyHelper::academic('sections',$this->currentSessionId,$retrieveClassID->classid);
        $sectionStudents[]    =   MyHelper::singleUserDetail($loginTable->user_id, "student",$this->currentSessionId);
        //dd($sectionStudents);

        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);


        $allDept    =   Department::orderBy('name', 'asc')->get();
     /*   $className      =   Clas::findOrFail($retrieveClassID);*/
       /* $className      =   $className->name;*/
       /* $sectionName    =   Section::findOrFail($retrieveSectionID);*/
        /*$sectionName    =   $sectionName->name;*/

        $allElectiveMILSubjectAllocation   =   ElectiveSubjectsAllocation::where([
            ['acc_session_id',$this->currentSessionId],
            ['section_id',$retrieveSectionID->section_id]
        ])->get(['id','student_id','subject_id']);

        $electiveSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,$retrieveClassID->classid,null,null,null,null,"Elective");
        $milSubjectsSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,$retrieveClassID->classid,null,null,null,null,"MIL");
       // dd($this->currentSessionId);
      //  dd($electiveSubjects,$milSubjectsSubjects);

        $milElectiveSubjects    =   $electiveSubjects->merge($milSubjectsSubjects);
        //dd($electiveSubjects->merge($milSubjects));

        return view("students.elective-subject-allocation_new",[
//            'allSession'        =>  $allSession,
            'applications'      =>  $studentsArray,
//            'applications'      =>  array($studentDetails),
            /*'selectedSessId'    =>  $currSessId,
            'allCourses'        =>  $allCourses,
            'allClasses'        =>  $allClasses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,*/
            'unique_id'         =>  $request->unique_id,
            'show'              =>  1,
            'allCourses'        =>  $allCourses,
            'allClasses'        =>  $allClasses,
            'sectionID'         =>  $loginTable->user_id,
            'retrieveSectionID' =>  $retrieveSectionID,
            'section' =>  $retrieveSectionID->section_id,
            'retrieveClassID'   =>  $retrieveClassID,
            'clas'   =>  $retrieveClassID->classid,
            /*'sectionStudents'   =>  $sectionStudents,*/
            'allDept'           =>  $allDept,
            'allElectiveMILSubjectAllocation'           =>  $allElectiveMILSubjectAllocation,
            'milElectiveSubjects'    =>  $milElectiveSubjects,
            'sectionStudents'    =>  $sectionStudents,
            'allClassSections'    =>  $allClassSections,
            /*'allottedElectiveSubjects'    =>  $allottedElectiveSubjects,*/
           /* 'className'    =>  $className,
            'sectionName'  =>  $sectionName,*/
        ]);
    }

    public function marksheet1(){
        return view('marksheet.marksheet-1');
    }

    public function marksheet2(){
        return view('marksheet.marksheet-2');
    }

    public function marksheet3(){
        return view('marksheet.marksheet-3');
    }

    public function marksheet4(){
        return view('marksheet.marksheet-4');
    }

    public function studGradeBookVertical(Request $request,$id){
//        dd('aa');
        $display    =   false;
        $std_section_id =   AdmittedStudent::findOrFail($id,['section_id']);
        $section_time_set   =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'    =>  $std_section_id->section_id
        ])->first(['gr_setup_id']);
        if ($section_time_set){
            $grade_setting  =   GradeSetting::where([
                'gr_setup_id'   =>  $section_time_set->gr_setup_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->first(['grade_book_display']);
            if ($grade_setting){
                if ($grade_setting->grade_book_display==1){
                    $display    =   true;
                }
            }
        }
//        dd($display);
        if (!$display){
            return redirect()->route('gradings')->with('error','Grade book display is not enabled');
        }

        $singleDetail   =   AdmittedStudent::findOrFail($id);
        $section_timetable  =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'        =>  $singleDetail->section_id
        ])->first();
//        dd($section_timetable);
        $sectionName    =   Section::findOrFail($singleDetail->section_id);
        $className      =   Clas::findOrFail($sectionName->classid);
        $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($id,"student");

        //grade setup category
        $grade_setup_id =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'    =>  $singleDetail->section_id,

        ])->first(['gr_setup_id']);
        if (!$grade_setup_id){
            return redirect()->back()->with('error','Grade Setup is not assigned for this section');
        }
//        dd($studentDetails);
        $all_grade_setup_categories =   Category::where([
            'gr_setup_id'   =>  $grade_setup_id->gr_setup_id,
            'acc_session_id'    =>  $this->currentSessionId,
            'status'        =>  "active"
        ])->get(['id','name as cat_name']);
        $assess_count   =   0;
        foreach ($all_grade_setup_categories as $catKey=>$sinCat){
            $cat_assess =   Assessment::where([
                'assessment_category_id'    =>  $sinCat->id,
                'status'        =>  "active"
            ])->get(['id','name as ass_name','assessment_category_id as cat_id','max_point']);
            $all_grade_setup_categories[$catKey]->assess    =   $cat_assess;
            $assess_count   +=   count($cat_assess);
        }
//        dd($all_grade_setup_categories);

        //category assessment
        //student subjects

        $studentCoreSubjects   =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
            ->where([
                ['alsc.class_id', '=', $sectionName->classid],
                ['alsc.acc_session_id', '=', $this->currentSessionId],
                ['alsc.deleted_at', '=', null],
                ['sub.deleted_at', '=', null],
                ['sub.status', '=', "active"],
                ['sub.subject_type', '=', "Core"],
            ])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->get();
        $allottedElectiveSubjects=DB::table('subjects as sub')
            ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
            ->where([
                'esa.student_id'    =>  $id,
                'esa.acc_session_id'    =>  $this->currentSessionId,
                'esa.section_id'    =>  $singleDetail->section_id,
                'sub.deleted_at'    =>  null,
                'sub.status'=> "active",
            ])
            ->whereIn('sub.subject_type',["MIL","Elective"])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->orderBy('sub.name','asc')
            ->get();
        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);

        //student subject cat-ass map
        foreach ($studentSubjects as $keySub=>$subject) {
            $studentSubjects[$keySub]->cat  =   $all_grade_setup_categories;
            $studentSubjects[$keySub]->assess_count  =   $assess_count;
        }
//        dd($studentSubjects);

        $gradePeriods      =    GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$this->currentSessionId],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->get(['id','name','weight']);
        $gradePeriodTotal   =   GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$this->currentSessionId],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->sum('weight');
//        dd($gradePeriods);
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();


//        $studentCoreSubjects   =   DB::table('subjects as sub')
//            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
//            ->where([
//                ['alsc.class_id', '=', $sectionName->classid],
//                ['alsc.acc_session_id', '=', $this->currentSessionId],
//                ['alsc.deleted_at', '=', null],
//                ['sub.deleted_at', '=', null],
//                ['sub.status', '=', "active"],
//                ['sub.subject_type', '=', "Core"],
//            ])
//            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
//            ->get();
//        $allottedElectiveSubjects=DB::table('subjects as sub')
//                                ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
//                                ->where([
//                                    'esa.student_id'    =>  $id,
//                                    'esa.acc_session_id'    =>  $this->currentSessionId,
//                                    'esa.section_id'    =>  $singleDetail->section_id,
//                                    'sub.deleted_at'    =>  null,
//                                    'sub.status'=> "active",
//                                ])
//                                ->whereIn('sub.subject_type',["MIL","Elective"])
//                                ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
//                                ->orderBy('sub.name','asc')
//                                ->get();
//        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);
//
//        $all_std_assessment =   [];
//        $all_std_ass_cat    =   [];
//
//        $all_grade_periods    =   [];
//        $all_categories    =   [];
//        $all_assess    =   [];
//        $academic_class_subject_classes =   AcademicLinkSubjectClass::where([
//                                                'acc_session_id'    =>  $this->currentSessionId,
//                                                'class_id'          =>  $sectionName->classid
//                                            ])->get(['id']);
////        dd(array_unique( array_merge([1,2,4], [1,2,3]) ));
//        foreach ($academic_class_subject_classes as $cls){
//            //grades
//            $all_grades =   GradePeriodClassSubjectLink::where([
//                                'acc_link_sub_cls_id'   =>  $cls->id,
//                                'section_id'        =>  $singleDetail->section_id
//                            ])->pluck('gr_period_id')->values()->toArray();
//            $all_grade_periods  =   array_unique(array_merge($all_grade_periods,$all_grades));
//            //grades
//            //cat
//            $all_cat    =   AssessmentCategoryClassSubjectLink::where([
//                                'acc_link_sub_cls_id'   =>  $cls->id,
//                                'section_id'        =>  $singleDetail->section_id
//                            ])->pluck('ass_cat_id')->values()->toArray();
//            $all_categories  =   array_unique(array_merge($all_categories,$all_cat));
//            //cat
//            //ass
//            $all_ass    =   AssessmentClassSubjectLink::where([
//                'acc_link_sub_cls_id'   =>  $cls->id,
//                'section_id'        =>  $singleDetail->section_id
//            ])->pluck('assessment_id')->values()->toArray();
//            $all_assess  =   array_unique(array_merge($all_assess,$all_ass));
//            //ass
//        }
////        dd($all_grade_periods,$all_categories,$all_assess);
////        dd($academic_class_subject_classes);
//
//
//
//
//        foreach ($studentSubjects as $keySub=>$subject) {
//            $acc_cls_sub_link = AcademicLinkSubjectClass::where([
//                'acc_session_id' => $this->currentSessionId,
//                'class_id'   => $sectionName->classid,
//                'subject_id' => $subject->subId,
//            ])->first();
//
//            foreach ($all_grade_periods as $gr_period){
//                $all_grade_period_cat    =   AssessmentCategoryClassSubjectLink::where([
//                    'acc_link_sub_cls_id'   =>  $acc_cls_sub_link->id,
//                    'section_id'            =>  $singleDetail->section_id,
//                    'gr_period_id'          =>  $gr_period
//                ])->get();
//            }
//            $studentSubjects[$keySub]->gp   =   $all_grade_periods;
////            dd($studentSubjects[$keySub]->gp);
//
//
//
//
//            /*foreach ($academic_class_subject_classes_section as $myCat){
//                $check_exists    =   array_key_exists($myCat->gr_period_id,$studentSubjects[$keySub]->gp);
//                if ($check_exists){
////                    dd($check_exists);
//                    $studentSubjects[$keySub]->gp[$myCat->gr_period_id] =   $myCat->ass_cat_id;
////                    dd($studentSubjects[$keySub]->gp[$myCat->gr_period_id]);
//                }
//            }*/
////            dd($studentSubjects[$keySub]->gp,$academic_class_subject_classes_section);
//
//
//
//
//
//            $linked_assessments = DB::table('assessment_category as cat')
//                ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                ->where([
//                    'cat.acc_session_id' => $this->currentSessionId,
//                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'ass_link.section_id' => $singleDetail->section_id,
//                    'cat.status' => "active",
//                    'ass.status' => "active",
//                    'ass_link.status' => "active",
//                    'ass.deleted_at' => null,
//                    'cat.deleted_at' => null,
//                    'ass_link.deleted_at' => null,
//                ])
//                ->where('ass_link.gr_period_id','!=',null)
//                ->select('cat.id as cat_id', 'cat.name as cat_name', 'ass.name as ass_name', 'ass.id as ass_id', 'ass_link.weight', 'ass_link.id as ass_link_id','ass_link.gr_period_id as grade_period_id')
//                ->orderBy('ass.name', "ASC")
//                ->get();
////            dd($linked_assessments);
//
//            //dd($linked_assessments_tot_weight);
//            foreach ($linked_assessments as $keyGrade=>$ass){
//                $assessment =   Assessment::findOrFail($ass->ass_id,['assessment_category_id']);
////                dd($ass->ass_id);
//                if (!in_array($ass->ass_id, $all_std_assessment, TRUE)){
//                    array_push($all_std_assessment,$ass->ass_id);
//                }
//                if (!in_array($ass->cat_id, $all_std_ass_cat, TRUE)){
//                    array_push($all_std_ass_cat,$ass->cat_id);
//                }
//
//                $grade_value    =   StudentAssessmentGradeValue::where([
//                                    'ass_cls_sub_lk_id' =>  $ass->ass_link_id,
//                                    'student_id'        =>  $id
//                                ])->select(['value','student_id'])->first();
//                if ($grade_value) {
//                    $linked_assessments[$keyGrade]->std_score = $grade_value->value;
//                }
//                else{
//                    $linked_assessments[$keyGrade]->std_score = null;
//                }
//                $linked_assessments_tot_weight = DB::table('assessment_category as cat')
//                    ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                    ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                    ->where([
//                        'cat.acc_session_id' => $this->currentSessionId,
//                        'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                        'ass_link.section_id' => $singleDetail->section_id,
//                        'cat.status' => "active",
//                        'ass.status' => "active",
//                        'ass_link.status' => "active",
//                        'ass.deleted_at' => null,
//                        'cat.deleted_at' => null,
//                        'ass_link.deleted_at' => null,
//                        'cat.id'    =>  $assessment->assessment_category_id
//                    ])
//                    ->sum('ass_link.weight');
//                $linked_assessments[$keyGrade]->ass_cat_weight_tot = $linked_assessments_tot_weight;
//            }
//            $studentSubjects[$keySub]->assessments =   $linked_assessments;
//            //$studentSubjects[$keySub]->assessments_tot_weight =   $linked_assessments_tot_weight;
//            $linked_assessment_categories = DB::table('assessment_category as cat')
//                ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                ->where([
//                    'cat.acc_session_id' => $this->currentSessionId,
//                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'ass_link.section_id' => $singleDetail->section_id,
//                    'cat.status' => "active",
//                    'ass_link.status' => "active",
//                    'ass.status' => "active",
//                    'ass.deleted_at' => null,
//                    'cat.deleted_at' => null,
//                    'ass_link.deleted_at' => null,
//                ])
//                ->select('cat.id', 'cat.name')
//                ->distinct()
//                ->get();
//
//            foreach ($linked_assessment_categories as $key => $cat) {
//                $myCatAbi = AssessmentCategoryClassSubjectLink::where([
//                    'acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                    'section_id' => $singleDetail->section_id,
//                    'ass_cat_id' => $cat->id
//                ])->first();
//                if ($myCatAbi) {
//                    $linked_assessment_categories[$key]->weight = $myCatAbi->weight;
//                } else {
//                    $linked_assessment_categories[$key]->weight = 0;
//                }
//
//            }
////            dd($linked_assessment_categories);
//            $studentSubjects[$keySub]->assessments_categories  =   $linked_assessment_categories;
//        }
//
//
//        //
//        $all_ass_categories    =   Category::whereIn('id',$all_std_ass_cat)->get(['id','name']);
//        $mygp   =   [];
//        foreach ($all_ass_categories as $catKey=>$cat){
//            $all_ass_categories[$catKey]->count =   0;
////            $all_ass_categories[$catKey]->count =   Assessment::whereIn('id',$all_std_assessment)->where('assessment_category_id',$cat->id)->count();
//            foreach ($gradePeriods as $gp){
//                $mygp[$gp->id]  =DB::table('assessment_category as cat')
//                    ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//                    ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//                    ->where([
//                        'cat.acc_session_id' => $this->currentSessionId,
////                        'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                        'ass_link.section_id' => $singleDetail->section_id,
//                        'cat.status' => "active",
//                        'ass.status' => "active",
//                        'ass_link.status' => "active",
//                        'ass.deleted_at' => null,
//                        'cat.deleted_at' => null,
//                        'ass_link.deleted_at' => null,
//                        'ass_link.gr_period_id'    =>  $gp->id,
//                        'cat.id'        =>  $cat->id
//                    ])
////                    ->get();
//                    ->count();
////                dd($mygp[$gp->id],$singleDetail->section_id,$gp->id);
//                /*$mygp[$gp->id]  =   Assessment::whereIn('id',$all_std_assessment)->where([
//                                        'assessment_category_id'    =>  $cat->id,
//                                        'grade_period_id'    =>  $gp->id
//                                    ])->count();*/
//            }
//            $all_ass_categories[$catKey]->grade_period   =   $mygp;
//        }
//        //TODO
//        //$all_assessments    =   Assessment::whereIn('id',$all_std_assessment)->get(['id','name','assessment_category_id','grade_period_id','max_point']);
//        $all_assessments = DB::table('assessment_category as cat')
//            ->join('assessments as ass', 'ass.assessment_category_id', '=', 'cat.id')
//            ->join('assessment_class_subject_links as ass_link', 'ass.id', '=', 'ass_link.assessment_id')
//            ->where([
//                'cat.acc_session_id' => $this->currentSessionId,
////                'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
//                'ass_link.section_id' => $singleDetail->section_id,
//                'cat.status' => "active",
//                'ass.status' => "active",
//                'ass_link.status' => "active",
//                'ass.deleted_at' => null,
//                'cat.deleted_at' => null,
//                'ass_link.deleted_at' => null,
//            ])
//            ->where('ass_link.gr_period_id','!=',null)
//            ->select('cat.id as assessment_category_id', 'cat.name as cat_name', 'ass.name as name', 'ass.id as id', 'ass_link.weight', 'ass_link.id as ass_link_id','ass_link.gr_period_id as grade_period_id','ass.max_point')
//            ->orderBy('ass.name', "ASC")
//            ->get();
//
//
////        dd($all_ass_categories,$all_assessments);
//        //
//
//        foreach ($studentSubjects as $keySub1=>$subject) {
//            $subjects_assessments   =   [];
//            foreach ($all_grade_periods as $sinGP) {
//                foreach ($all_ass_categories as $ass_cat) {
//                    foreach ($all_assessments as $ass) {
//                        if (($sinGP == $ass->grade_period_id) && ($ass->assessment_category_id == $ass_cat->id)) {
////                            dd($ass->name);
//                            $subjects_assessments[$keySub1]->assessments  =    $ass->name;
//                        }
//                    }
//                }
//            }
//        }
//        dd($studentSubjects);

//        dd($all_ass_categories);

//        dd($all_assessments,$all_ass_categories,$studentSubjects);
//        dd($studentSubjects,$studentCoreSubjects,$allottedElectiveSubjects);
        $gradeSettings  =   GradeSetting::where([
            ['status','active'],
            ['acc_session_id',$this->currentSessionId],
            ['gr_setup_id',$grade_setup_id->gr_setup_id],
        ])->first();
        $consolidate    =   $gradeSettings->consolidate;
        $data   =   [
            'studentDetails'    =>  $studentDetails,
            'studentAcademic'   =>  $studentAcademic,
            'gradePeriods'      =>  $gradePeriods,
            'gradePeriodTotal'  =>  $gradePeriodTotal,
            'studentSubjects'     =>  $studentSubjects,
            /*'all_assessments'   =>$all_assessments,
            'all_ass_categories'    =>  $all_ass_categories*/

            'all_grade_setup_categories'   =>  $all_grade_setup_categories,
            'section_id'    =>  $singleDetail->section_id,
            'gr_setup_id'  =>  $grade_setup_id->gr_setup_id,
            'consolidate'   =>  $consolidate,
            'parent_image'   =>  $parent_image
        ];
//        return view('students.grade_book_section_std',$data);
        return view('students.grade_book_new_vertical',$data);
    }

    public function saveStudentTemplateDynamicForm(Request $request){
//        dd($request->all());
        $login  =   Login::where('unique_id',$request->unique_id)->first();
        if ($login->user_type=="student"){
            $neededFormData = $request->except(['unique_id', '_token']);
//            dd($neededFormData);
            foreach ($neededFormData as $key=>$data) {
                $check  =   StudentInsert::where([
                    'dynamic_field_id'  =>  $key,
                    'student_id' => $login->user_id,
                ])->first();
                if ($check){
//                    dd('if');
                    $check->value = $data;
                    $check->update();
                }
                else {
//                    dd('else');
                    $studentValue = new StudentInsert;
                    $studentValue->dynamic_field_id = $key;
                    $studentValue->value = $data;
                    $studentValue->student_id = $login->user_id;
                    $studentValue->save();
                }
            }
            return redirect()->back()->with('success',"Data save successful");
        }
        else{
            return redirect()->back()->with('error',"Only Student");
        }
    }

    public function changeStudentAdmissionType(Request $request){
//        dd($request->all());
        DB::beginTransaction();
        try {
            $acc_std_sess = AcademicStudentSession::findOrFail($request->acc_std_sess_id);
            $acc_std_sess->admission_type = $request->admission_type;
            $acc_std_sess->update();
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message'   =>  'Admission type update Successful'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function studentMarksheet(Request $request){
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;
        return view('students.student-marksheet',[
            'objSettings' => $objSettings
        ]);
    }

    public function studentGradeBook(Request $request){
      //  dd($request->all());
        $display    =   false;
        $std_section_id =   AdmittedStudent::findOrFail($request->student_id,['section_id']);
        $section_time_set   =   SectionTimeSet::where([
            'acc_session_id'    =>  $request->sess_id,
            'section_id'    =>  $std_section_id->section_id
        ])->first(['gr_setup_id']);
        if ($section_time_set){
            $grade_setting  =   GradeSetting::where([
                'gr_setup_id'   =>  $section_time_set->gr_setup_id,
                'acc_session_id'    =>  $request->sess_id,
            ])->first(['grade_book_display']);
            if ($grade_setting){
                if ($grade_setting->grade_book_display==1){
                    $display    =   true;
                }
            }
        }
//        dd($display);
        if (!$display){
            return redirect()->route('gradings')->with('error','Grade book display is not enabled');
        }

        $singleDetail   =   AdmittedStudent::findOrFail($request->student_id);
        $section_timetable  =   SectionTimeSet::where([
            'acc_session_id'    =>  $request->sess_id,
            'section_id'        =>  $singleDetail->section_id
        ])->first();
//        dd($section_timetable);
        $sectionName    =   Section::findOrFail($singleDetail->section_id);
        $className      =   Clas::findOrFail($sectionName->classid);
        $studentAcademic  =   MyHelper::studentAcademic($request->student_id,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($request->student_id,"student");

        //grade setup category
        $grade_setup_id =   SectionTimeSet::where([
            'acc_session_id'    =>  $request->sess_id,
            'section_id'    =>  $singleDetail->section_id,

        ])->first(['gr_setup_id']);
        if (!$grade_setup_id){
            return redirect()->back()->with('error','Grade Setup is not assigned for this section');
        }
//        dd($studentDetails);
        $all_grade_setup_categories =   Category::where([
            'gr_setup_id'   =>  $grade_setup_id->gr_setup_id,
            'acc_session_id'    =>  $request->sess_id,
            'status'        =>  "active"
        ])->get(['id','name as cat_name']);
        $assess_count   =   0;
        foreach ($all_grade_setup_categories as $catKey=>$sinCat){
            $cat_assess =   Assessment::where([
                'assessment_category_id'    =>  $sinCat->id,
                'status'        =>  "active"
            ])->get(['id','name as ass_name','assessment_category_id as cat_id','max_point']);
            //$all_grade_setup_categories[$catKey]->assess    =   $cat_assess;
            foreach ($cat_assess as $keyAss=>$assessments){
                if($assessment_class_subject_links = AssessmentClassSubjectLink::where([
                    'assessment_id' => $assessments->id,
                    'gr_period_id' => $request->gp_id,
                ])->exists()){

                }
                else{
                    unset($cat_assess[$keyAss]);
                }
            }

            if(count($cat_assess) == 0){
                unset($all_grade_setup_categories[$catKey]);
            }
            else{
                $all_grade_setup_categories[$catKey]->assess    =   $cat_assess;
                $assess_count   +=   count($cat_assess);
            }
        }

        /*$studentCoreSubjects   =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
            ->where([
                ['alsc.class_id', '=', $sectionName->classid],
                ['alsc.acc_session_id', '=', $this->currentSessionId],
                ['alsc.deleted_at', '=', null],
                ['sub.deleted_at', '=', null],
                ['sub.status', '=', "active"],
                ['sub.subject_type', '=', "Core"],
            ])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->get();
        $allottedElectiveSubjects=DB::table('subjects as sub')
            ->join('elective_subjects_allocations as esa','sub.id','esa.subject_id')
            ->where([
                'esa.student_id'    =>  $request->student_id,
                'esa.acc_session_id'    =>  $this->currentSessionId,
                'esa.section_id'    =>  $singleDetail->section_id,
                'sub.deleted_at'    =>  null,
                'sub.status'=> "active",
            ])
            ->whereIn('sub.subject_type',["MIL","Elective"])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->orderBy('sub.name','asc')
            ->get();
        $studentSubjects =  $studentCoreSubjects->merge($allottedElectiveSubjects);*/
        $studentSubjects = MyHelper::academic("subjects", $request->sess_id, $sectionName->classid);

        //student subject cat-ass map
        foreach ($studentSubjects as $keySub=>$subject) {
            $studentSubjects[$keySub]->cat  =   $all_grade_setup_categories;
        }
//        dd($studentSubjects);

        $gradePeriods      =    GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$request->sess_id],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
            ['id','=',$request->gp_id],
        ])->get(['id','name','weight']);
        $gradePeriodTotal   =   GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$request->sess_id],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
            ['id','=',$request->gp_id],
        ])->sum('weight');
//        dd($gradePeriods);
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        $gradeSettings  =   GradeSetting::where([
            ['status','active'],
            ['acc_session_id',$request->sess_id],
            ['gr_setup_id',$grade_setup_id->gr_setup_id],
        ])->first();
        $consolidate    =   $gradeSettings->consolidate;
        $AllgradePeriods      =    GradePeriod::where([
            ['status','=','active'],
            ['acc_session_id','=',$request->sess_id],
            ['gr_setup_id','=',$section_timetable->gr_setup_id],
        ])->get(['id','name','weight']);
        $data   =   [
            'studentDetails'    =>  $studentDetails,
            'studentAcademic'   =>  $studentAcademic,
            'gradePeriods'      =>  $gradePeriods,
            'gradePeriodTotal'  =>  $gradePeriodTotal,
            'studentSubjects'     =>  $studentSubjects,
            'all_grade_setup_categories'   =>  $all_grade_setup_categories,
            'section_id'    =>  $singleDetail->section_id,
            'gr_setup_id'  =>  $grade_setup_id->gr_setup_id,
            'consolidate'   =>  $consolidate,
            'parent_image'   =>  $parent_image,
            'student_id'   =>  $request->student_id,
            'show'   =>  1,
            'AllgradePeriods'   =>  $AllgradePeriods,
            'sess_id'   =>  $request->sess_id,
        ];

        return view('students.grade_book_new',$data);
    }

    public function retrieveClassNew(Request $request){
        $allClass = SessionClass::join('classes as cls','cls.id','session_classes.class_id')
            ->where(['session_classes.acc_session_id' => $request->SessionId])
            ->get(['cls.id','cls.name']);

        return response()->json([
            'allClass'  => $allClass,
            'SessionId'  => $request->SessionId,
        ]);
    }

    public function unlinkStudentView(Request $request){
        //   dd('aaa');
        $show = null;
        return view('students.student-unlink', [
            'show'         =>$show,
            'unique_id'    =>   null,
            'fees'         =>   null,
            'fees_unpaid'  =>   null,
            'fees_paid'    =>   null,
            'student'      =>   null,
        ]);
    }

    public function searchStudentUnlink(Request $request){
        $show = 1;
        $login = Login::where(['unique_id' => $request->unique_id])->first();


        if($login<>null){
            $academic_student_session = AcademicStudentSession::where([
                'session_id' => $this->currentSessionId,
                'student_id' => $login->user_id,
                'status'     => "active",
                'deleted_at' => null,
            ])->first(['id']);
            if($academic_student_session <> null) {
                $student = MyHelper::singleUserDetail($login->user_id, 'student');
                $fees = FinanceFee::join('finance_invoices as ffi', 'ffi.fees_id', 'finance_fees.id')
                    ->where([
                        'finance_fees.acc_session_id' => $this->currentSessionId,
                        'ffi.type_id' => $login->user_id,
                        'ffi.type' => "student",
                        'ffi.deleted_at' => null,
                        'ffi.status' => "active",
                        'finance_fees.status' => "active",
                        'finance_fees.deleted_at' => null,
                    ])->count();

                $fees_unpaid = FinanceFee::join('finance_invoices as ffi', 'ffi.fees_id', 'finance_fees.id')
                    ->where([
                        'finance_fees.acc_session_id' => $this->currentSessionId,
                        'ffi.type_id' => $login->user_id,
                        'ffi.tot_paid_amount' => 0,
                        'ffi.type' => "student",
                        'ffi.deleted_at' => null,
                        'ffi.status' => "active",
                        'finance_fees.status' => "active",
                        'finance_fees.deleted_at' => null,
                    ])->count();

                $fees_paid = $fees - $fees_unpaid;
                //  dd($student);

            }
            else{
                return redirect()->back()->with('error','This student does not belong to this academic session');
            }
            return view('students.student-unlink', [
                'show' => $show,
                'unique_id' => $request->unique_id,
                'fees' => $fees,
                'fees_unpaid' => $fees_unpaid,
                'fees_paid' => $fees_paid,
                'student' => $student,
            ]);
        }
        else{
           return redirect()->back()->with('error','Invalid Unique Id');
       }
    }

    public function unlinkStudent(Request $request){
        DB::beginTransaction();
        try {
            $fees = FinanceFee::join('finance_invoices as ffi', 'ffi.fees_id', 'finance_fees.id')
                ->where([
                    'finance_fees.acc_session_id' => $this->currentSessionId,
                    'ffi.type_id' => $request->std_id,
                    'ffi.type' => "student",
                    'ffi.deleted_at' => null,
                    'ffi.status' => "active",
                    'finance_fees.status' => "active",
                    'finance_fees.deleted_at' => null,
                ])->count();

            $fees_unpaid = FinanceFee::join('finance_invoices as ffi', 'ffi.fees_id', 'finance_fees.id')
                ->where([
                    'finance_fees.acc_session_id' => $this->currentSessionId,
                    'ffi.type_id' => $request->std_id,
                    'ffi.tot_paid_amount' => 0,
                    'ffi.type' => "student",
                    'ffi.deleted_at' => null,
                    'ffi.status' => "active",
                    'finance_fees.status' => "active",
                    'finance_fees.deleted_at' => null,
                ])->count();

            $fees_paid = $fees - $fees_unpaid;
            if ($fees_paid == 0) {
                $academic_student_session = AcademicStudentSession::where([
                    'session_id' => $this->currentSessionId,
                    'student_id' => $request->std_id,
                    'status' => "active",
                    'deleted_at' => null,
                ])->first(['id']);

                $admitStudent = AdmittedStudent::where(['id' => $request->std_id])->first();

                //  dd($academic_student_session);
                if ($academic_student_session->id == $admitStudent->session_id) {
                    $admitted_student = AdmittedStudent::findOrFail($request->std_id);
                    $admitted_student->section_id = null;
                    $admitted_student->session_id = null;
                    $admitted_student->update();

                    $student = AcademicStudentSession::findOrFail($academic_student_session->id);
                    // dd($student);
                    $student->delete();
                } else {
                    $student = AcademicStudentSession::findOrFail($academic_student_session->id);
                    // dd($student);
                    $student->delete();
                }

                $invoices = FinanceFee::join('finance_invoices as ffi', 'ffi.fees_id', 'finance_fees.id')
                    ->where([
                        'finance_fees.acc_session_id' => $this->currentSessionId,
                        'ffi.type_id' => $request->std_id,
                        'ffi.tot_paid_amount' => 0,
                        'ffi.type' => "student",
                        'ffi.deleted_at' => null,
                        'ffi.status' => "active",
                        'finance_fees.status' => "active",
                        'finance_fees.deleted_at' => null,
                    ])->get(['ffi.id']);
                foreach ($invoices as $inv){
                    $invoice = FinanceInvoice::findOrFail($inv->id);
                    $invoice->delete();
                }

                DB::commit();
                return redirect()->route('unlink-student-view')->with('success', 'Unlink successfully');

            } else {
                return redirect()->back()->with('error', 'Fees Already Paid');
            }
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }

    }

    public function studentMarksheetNew(Request $request){
        try {
            $studentDetails = MyHelper::singleUserDetail($request->std_id, 'student');
//        $studentDetails   =   MyHelper::singleUserDetail($id,"student");
//        dd($studentDetails);
            $allSettings = OrganizationSettings::all(['key', 'value']);
            $settings = [];
            foreach ($allSettings as $setting) {
                $sinSet[$setting->key] = $setting->value;
                $settings = $sinSet;
            }
            $objSettings = (object)$settings;
//dd($objSettings);
            $gradePeriods = GradePeriod::where([
                ['status', '=', 'active'],
                ['acc_session_id', '=', $this->currentSessionId],
                ['id', '=', $request->gp_id],
//            ['gr_setup_id','=',$section_timetable->gr_setup_id],
            ])->get(['id', 'name', 'weight','transcript']);
            $singleDetail = AdmittedStudent::findOrFail($request->std_id);
            $section = Section::findOrFail($singleDetail->section_id);
            $grade_setup_id = SectionTimeSet::where([
                'acc_session_id' => $this->currentSessionId,
                'section_id' => $singleDetail->section_id,

            ])->first(['gr_setup_id']);
            if (!$grade_setup_id) {
                return redirect()->back()->with('error', 'Grade Setup is not assigned for this section');
            }

            $transcript =   $gradePeriods[0]->transcript;
            $clsGpTranscript    =   ClassGpTranscript::where([
                'gp_id' =>  $request->gp_id,
                'cls_id'    =>  $section->classid
            ])->first();
            if ($clsGpTranscript){
                $transcript =   $clsGpTranscript->transcript;
            }
//            dd($section,$transcript);
            if ($transcript==""){
                return view('assessment-gradings.mark-sheets.empty-transcript');
            }

            // dd($all_grade_setup_categories);

            $sectionName = Section::findOrFail($singleDetail->section_id);
            $studentCoreSubjects = DB::table('subjects as sub')
                ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=', 'sub.id')
                ->where([
                    ['alsc.class_id', '=', $sectionName->classid],
                    ['alsc.acc_session_id', '=', $this->currentSessionId],
                    ['alsc.display', '=', 1],
                    ['alsc.deleted_at', '=', null],
                    ['sub.deleted_at', '=', null],
                    ['sub.status', '=', "active"],
                    ['sub.subject_type', '=', "Core"],
                ])
                ->select('sub.id as subId', 'sub.name as subName', 'sub.code', 'sub.credit', 'sub.subject_type')
                ->get();
            $allottedElectiveSubjects = DB::table('subjects as sub')
                ->join('elective_subjects_allocations as esa', 'sub.id', 'esa.subject_id')
                ->join('academic_link_subject_classes as clsSub', 'sub.id', '=', 'clsSub.subject_id')
                ->where([
                    'esa.student_id' => $request->std_id,
                    'esa.acc_session_id' => $this->currentSessionId,
                    'clsSub.acc_session_id' => $this->currentSessionId,
                    'esa.section_id' => $singleDetail->section_id,
                    'sub.status'=> "active",
//                    'sub.subject_type' => "Elective",
                    'clsSub.display' => 1,
                    'clsSub.class_id' => $sectionName->classid,
                    'clsSub.status' => 'active',
                    'sub.deleted_at'    =>  null,
                    'esa.deleted_at'    =>  null,
                    'clsSub.deleted_at' => null,
                ])
                ->whereIn('sub.subject_type', ["MIL", "Elective"])
                ->select('sub.id as subId', 'sub.name as subName', 'sub.code', 'sub.credit', 'sub.subject_type')
                ->orderBy('sub.name', 'asc')
                ->get();
//            dd($request->std_id,$request->clas,$sectionName->classid);
//            dd($allottedElectiveSubjects);
            $studentSubjects = $studentCoreSubjects->merge($allottedElectiveSubjects);
            //  dd($studentSubjects);

            $all_grade_setup_categories = Category::where([
                'gr_setup_id' => $grade_setup_id->gr_setup_id,
                'acc_session_id' => $this->currentSessionId,
                'status' => "active"
            ])->get(['id', 'name as cat_name']);
            foreach ($all_grade_setup_categories as $catKey => $sinCat) {
                if (AssessmentCategoryClassSubjectLink::where([
                    'ass_cat_id' => $sinCat->id,
                ])
                    ->where('weight', '>', 0)
                    ->exists()) {
                    $cat_assess = Assessment::where([
                        'assessment_category_id' => $sinCat->id,
                        'status' => "active"
                    ])->get(['id', 'name as ass_name', 'assessment_category_id as cat_id', 'max_point', 'pass_point']);
                    foreach ($cat_assess as $assKey=>$ass){
                        $checkAss   =   false;
                        $max_point    =   [];
                        $ass_name    =   [];
                        foreach ($studentSubjects as $keySub => $subject){
                            $linkSub = AcademicLinkSubjectClass::where([
                                'acc_session_id' => $this->currentSessionId,
                                "class_id" => $section->classid,
                                'subject_id' => $subject->subId
                            ])->first(['id']);
                            $ckLkAss    =   AssessmentClassSubjectLink::where([
                                'assessment_id' =>  $ass->id,
                                'acc_link_sub_cls_id' =>  $linkSub->id,
                                'section_id'    =>  $singleDetail->section_id,
                                'gr_period_id'    =>  $request->gp_id,
                                'display'    =>  1,
                            ])->first();


                            if ($ckLkAss){
                                if (!in_array($ckLkAss->max_point, $max_point)){
                                    array_push($max_point,$ckLkAss->max_point);
                                    array_push($ass_name,$ckLkAss->ass_name);
                                }
                                $checkAss   =   true;
                                $cat_assess[$assKey]->ass_id =    $ckLkAss->assessment_id;
                                $cat_assess[$assKey]->ass_link_id =    $ckLkAss->id;
                                $cat_assess[$assKey]->grade_scale_type =    $ckLkAss->grade_scale_type;
                                $cat_assess[$assKey]->grade_scale_id =    $ckLkAss->grade_scale_id;
                                $cat_assess[$assKey]->weight =    $ckLkAss->weight;
                                $cat_assess[$assKey]->mul_index =    $ckLkAss->mul_index;
                            }
                        }
                        sort($max_point);
                        $cat_assess[$assKey]->max_point_arr =    $max_point;
                        $cat_assess[$assKey]->ass_name_arr =    $ass_name;
                        if (!$checkAss){
                            unset($cat_assess[$assKey]);
                        }
                    }
                    if (count($cat_assess)>0) {
                        $all_grade_setup_categories[$catKey]->assess = $cat_assess;
                    }
                    else{
                        unset($all_grade_setup_categories[$catKey]);
                    }
                } else {
                    unset($all_grade_setup_categories[$catKey]);
                }
            }

            //student subject cat-ass map
            foreach ($studentSubjects as $keySub => $subject) {
                $studentSubjects[$keySub]->cat = $all_grade_setup_categories;
                //  dd($subject);
                $linkSub = AcademicLinkSubjectClass::where([
                    'acc_session_id' => $this->currentSessionId,
                    "class_id" => $section->classid,
                    /*'display' => 1,*/
                    'subject_id' => $subject->subId
                ])->first(['id','position']);
                //   dd($linkSub);
                if ($linkSub) {
                    $checkGpClsSubLk =   GradePeriodClassSubjectLink::where([
                        'acc_link_sub_cls_id' => $linkSub->id,
                        'gr_period_id' => $request->gp_id,
                        'section_id' => $singleDetail->section_id,
                        'display' =>  1
                    ])->first();
                    if ($checkGpClsSubLk) {
                        $subGp = StudentSubjectRemark::where([
                            'link_sub_id' => $linkSub->id,
                            'gp_id' => $request->gp_id,
                            'std_id' => $request->std_id,
                        ])->first();
                        $studentSubjects[$keySub]->values = $subGp;
                        $studentSubjects[$keySub]->overall_count = $checkGpClsSubLk->overall_count;
                        $studentSubjects[$keySub]->position = $linkSub->position;


                        $subAllAssessments  =   Assessment::join('assessment_class_subject_links as acsl','assessments.id','=','acsl.assessment_id')
                            ->where([
                                'acsl.acc_link_sub_cls_id'   =>  $linkSub->id,
                                'acsl.gr_period_id'  => $request->gp_id,
                                'acsl.section_id'    =>   $singleDetail->section_id,
                                'acsl.deleted_at'    =>   null,
                                'acsl.display'    =>   1,
                            ])->orderBy('acsl.sorting','ASC')
                            ->get(['acsl.id','assessments.name as assName','acsl.ass_name as lkAssName','acsl.weight','acsl.max_point','acsl.pass_point']);
                        foreach ($subAllAssessments as $assValKey=>$assVal){
                            $stdAssVal  =   StudentAssessmentGradeValue::where([
                                'ass_cls_sub_lk_id' =>  $assVal->id,
                                'student_id'    =>  $request->std_id
                            ])->first();
                            if ($stdAssVal){
                                $subAllAssessments[$assValKey]->mark_secured    =   $stdAssVal->contribution;
                            }
                            else{
                                $subAllAssessments[$assValKey]->mark_secured    =   "N/A";
                            }
                        }
                        $studentSubjects[$keySub]->allAss = $subAllAssessments;

                    }
                    else{
                        unset($studentSubjects[$keySub]);
                    }
                }
            }
//            dd($all_grade_setup_categories,$studentSubjects);
            $studentSubjects_new    =   $studentSubjects->sortBy('position');
            //      dd($studentSubjects_new);

            $skills = Skill::join('skill_sections as ss', 'skills.id', '=', 'ss.skill_id')
                ->where([
                    'skills.type' => "skills",
                    'ss.section_id' => $singleDetail->section_id,
                    'ss.gp_id' => $request->gp_id,
                    'skills.deleted_at' => null,
                    'ss.deleted_at' => null,
                ])->get(['skills.id', 'skills.name', 'skills.type', 'ss.id as ssid']);
            foreach ($skills as $key => $skill) {
                $skillElements = SkillElement::where([
                    'skill_id' => $skill->id
                ])->get();
                foreach ($skillElements as $eleKey => $ele) {
                    $check_entry = SkillStudent::where([
                        'skill_section_id' => $skill->ssid,
                        'std_id' => $request->std_id,
                        'ele_id' => $ele->id,
                    ])->first();
                    if ($check_entry) {
                        $dataResult = [
                            'result' => $check_entry->result,
                            'result_grade' => $check_entry->result_grade,
                            'comment' => $check_entry->comment,
                        ];
                        $skillElements[$eleKey]->result = (object)$dataResult;
                    } else {
                        $dataResult = [
                            'result' => "",
                            'result_grade' => "",
                            'comment' => "",
                        ];
                        $skillElements[$eleKey]->result = (object)$dataResult;
                    }
                }
                $skills[$key]->elements = $skillElements;
            }
//        dd($skills);

            $coscholastic = Skill::join('skill_sections as ss', 'skills.id', '=', 'ss.skill_id')
                ->where([
                    'skills.type' => "coscholastic",
                    'ss.section_id' => $singleDetail->section_id,
                    'ss.gp_id' => $request->gp_id,
                    'skills.deleted_at' => null,
                    'ss.deleted_at' => null,
                ])->get(['skills.id', 'skills.name', 'skills.type', 'ss.id as ssid']);
            foreach ($coscholastic as $key => $skill) {
                $skillElements = SkillElement::where([
                    'skill_id' => $skill->id
                ])->get();
                foreach ($skillElements as $eleKey => $ele) {
                    $check_entry = SkillStudent::where([
                        'skill_section_id' => $skill->ssid,
                        'std_id' => $request->std_id,
                        'ele_id' => $ele->id,
                    ])->first();
                    if ($check_entry) {
                        $dataResult = [
                            'result' => $check_entry->result,
                            'result_grade' => $check_entry->result_grade,
                            'comment' => $check_entry->comment,
                        ];
                        $skillElements[$eleKey]->result = (object)$dataResult;
                    } else {
                        $dataResult = [
                            'result' => "",
                            'result_grade' => "",
                            'comment' => "",
                        ];
                        $skillElements[$eleKey]->result = (object)$dataResult;
                    }
                }
                $coscholastic[$key]->elements = $skillElements;
            }

            $discipline = Skill::join('skill_sections as ss', 'skills.id', '=', 'ss.skill_id')
                ->where([
                    'skills.type' => "discipline",
                    'ss.section_id' => $singleDetail->section_id,
                    'ss.gp_id' => $request->gp_id,
                    'skills.deleted_at' => null,
                    'ss.deleted_at' => null,
                ])->get(['skills.id', 'skills.name', 'skills.type', 'ss.id as ssid']);
            foreach ($discipline as $key => $skill) {
                $skillElements = SkillElement::where([
                    'skill_id' => $skill->id
                ])->get();
                foreach ($skillElements as $eleKey => $ele) {
                    $check_entry = SkillStudent::where([
                        'skill_section_id' => $skill->ssid,
                        'std_id' => $request->std_id,
                        'ele_id' => $ele->id,
                    ])->first();
                    if ($check_entry) {
                        $dataResult = [
                            'result' => $check_entry->result,
                            'result_grade' => $check_entry->result_grade,
                            'comment' => $check_entry->comment,
                        ];
                        $skillElements[$eleKey]->result = (object)$dataResult;
                    } else {
                        $dataResult = [
                            'result' => "",
                            'result_grade' => "",
                            'comment' => "",
                        ];
                        $skillElements[$eleKey]->result = (object)$dataResult;
                    }
                }
                $discipline[$key]->elements = $skillElements;
            }
//        dd($coscholastic);
            $studentGpValues = StudentGpResult::where([
                'gp_id' => $request->gp_id,
                'std_id' => $request->std_id,
                'section_id' => $singleDetail->section_id,
            ])->first();
            $sectionGpValues = SectionGpResult::where([
                'acc_sess_id' => $this->currentSessionId,
                'gp_id' => $request->gp_id,
                'section_id' => $singleDetail->section_id,
            ])->first();
//            dd($studentGpValues);
            if ($studentGpValues) {
                $stdGp = [
                    $studentGpValues->contribution,
                    $studentGpValues->grade,
                    $studentGpValues->position,
                    $studentGpValues->result_remark,
                    $studentGpValues->cls_teacher_remark,
                    $studentGpValues->status,
                    $studentGpValues->total,
                    $studentGpValues->total_secured,
                ];
            } else {
                $stdGp = [
                    0,
                    "N/A",
                    "",
                    "",
                    "",
                    "",
                    "",
                    "",
                ];
            }
            if ($sectionGpValues) {
                $secGp = [
                    $sectionGpValues->avg_grade,
                ];
            } else {
                $secGp = [
                    0,
                ];
            }
            $checkSecAtt    =   SectionGpAttendance::where([
                'acc_sess_id'   =>  $this->currentSessionId,
                'gp_id' =>  $request->gp_id,
                'section_id'    =>  $singleDetail->section_id
            ])->first();
            $checkStdAtt    =   StudentGpAttendance::where([
                'acc_sess_id'   =>  $this->currentSessionId,
                'gp_id' =>  $request->gp_id,
                'std_id'    =>  $request->std_id
            ])->first();
//            dd($checkStdAtt,$checkSecAtt);
            $stdAtt =   ['N/A',0,""];
            if ($checkStdAtt){
                $stdAtt =   [
                    $checkStdAtt->present_days,
                    $checkStdAtt->present_percentage,
                    $checkStdAtt->comment,
                ];
            }
            $secAtt =   [0,0];
            if ($checkSecAtt){
                $secAtt =   [
                    $checkSecAtt->total_work_days,
                    $checkSecAtt->sec_avg_percentage,
                ];
            }

            $allSkills = Skill::join('skill_sections as ss', 'skills.id', '=', 'ss.skill_id')
                ->where([
                    'ss.section_id' => $singleDetail->section_id,
                    'ss.gp_id' => $request->gp_id,
                    'skills.deleted_at' => null,
                    'ss.deleted_at' => null,
                ])->get(['skills.id', 'skills.name', 'skills.type', 'ss.id as ssid']);
            foreach ($allSkills as $key => $skill) {
                $skillElements = SkillElement::where([
                    'skill_id' => $skill->id
                ])->get();
                foreach ($skillElements as $eleKey => $ele) {
                    $check_entry = SkillStudent::where([
                        'skill_section_id' => $skill->ssid,
                        'std_id' => $request->std_id,
                        'ele_id' => $ele->id,
                    ])->first();
                    if ($check_entry) {
                        $dataResult = [
                            'result' => $check_entry->result,
                            'result_grade' => $check_entry->result_grade,
                            'comment' => $check_entry->comment,
                        ];
                        $skillElements[$eleKey]->result = (object)$dataResult;
                    } else {
                        $dataResult = [
                            'result' => "",
                            'result_grade' => "",
                            'comment' => "",
                        ];
                        $skillElements[$eleKey]->result = (object)$dataResult;
                    }
                }
                $allSkills[$key]->elements = $skillElements;
            }
            //       dd($allSkills);
            $sessionSection = SessionSection::where([
                'acc_session_id' => $this->currentSessionId,
                'section_id' => $singleDetail->section_id,
            ])->first();
            $login_primary = Login::where([
                'id' => $sessionSection->section_teacher
            ])->first();
            $ClassTeacher = MyHelper::singleUserDetail($login_primary->user_id,'teacher');
            if($ClassTeacher<>null){
                $ClassTeacher = $ClassTeacher['tea_full_name'];
            }
            else{
                "";
            }
            $viewName   =   "assessment-gradings.mark-sheets.student-marksheet_new";
            $GP_Name = GradePeriod::where(['id' => $request->gp_id])->first();
          //  dd($all_grade_setup_categories);
            //   dd($studentSubjects);
            return view($viewName, [
                'objSettings' => $objSettings,
//            'student'   =>  $student,
                'gradePeriods' => $gradePeriods,
                'all_grade_setup_categories' => $all_grade_setup_categories,
                'studentSubjects' => $studentSubjects_new,
                'section_id' => $singleDetail->section_id,
                'studentDetails' => $studentDetails,
                'gr_setup_id' => $grade_setup_id->gr_setup_id,
                'sinGP' => (object)['id' => $request->gp_id],
                'gp_id' =>  $request->gp_id,
                'skills' => $skills,
                'coscholastic' => $coscholastic,
                'discipline' => $discipline,
                'studentGpValues' => $studentGpValues,
                'sectionGpValues' => $sectionGpValues,
                'secGp' => $secGp,
                'stdGp' => $stdGp,
                'checkSecAtt'   =>  $checkSecAtt,
                'stdAtt'    =>  $stdAtt,
                'secAtt'    =>  $secAtt,
                'allSkills' =>  $allSkills,
                'ClassTeacher' =>  $ClassTeacher,
                'cls_id'    =>  $section->classid,
                'GP_Name'    =>  $GP_Name->name,
                'std_id'    =>  $request->std_id,
                'sess_id'    =>  $this->currentSessionId,
                'classid'    =>  $sectionName->classid,
            ]);
        }
        catch (\Exception $e){
            dd($e->getLine()." ".$e->getMessage());
        }
    }

    public function AdmissionApplicationsNew(Request $request){
        $currSessId =   $this->currentSessionId;
        $sectionId  =   null;
        $classId    =   null;
        $show       =   0;
        $allSections    =   null;
        if ($request->exists('mysession')){
            $currSessId =   $request->mysession;
            $sectionId  =   $request->section;
            $classId    =   $request->clas;
            $show       =   1;
            $allSections    =   MyHelper::academic('sections',$currSessId,$classId);
        }

        $allCourses  =   MyHelper::academic('courses',$currSessId);
        $allClasses  =   MyHelper::academic('classes',$currSessId);
        //$allSectionOfClass  =   MyHelper::academic("sections",$this->currentSessionId);
        //dd($allSectionOfClass); exit;
        if ($sectionId<>null) {
            //dd($sectionId); exit;
            $allStudents = MyHelper::allUsers('students', $currSessId, null, $sectionId,null,'all');

            //         dd($allStudents);
        }
        else {
            $allStudents =   MyHelper::allUsers('students',$currSessId,null,$sectionId,12,'all');
//            dd($allStudents);
        }
        //   dd($allStudents);
        //dd('after all applications');

        $allSession  =   AcademicSession::where('status','active')->orderBy('start_date','DESC')->get(['id','session_name']);
        /* return view("students.applications",[
                     'allSession'        =>  $allSession,
                     'applications'      =>  $allStudents['details'],
                     'selectedSessId'    =>  $currSessId,
                     'allCourses'        =>  $allCourses,
                     'allClasses'        =>  $allClasses,
                     'show'              =>  $show,
                     'classId'           =>  $classId,
                     'sectionId'         =>  $sectionId,
                     'allSections'       =>  $allSections,
                     'unique_id'         =>  null,
         ]); */

        $options=FieldOption::all();
        $fieldType    = FieldType::all();
        $fieldOptions = FieldOption::all();

        $groupType = GroupType::where('group_type', "student")->first();
        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
            'group_type_id' =>  $groupType->id,
            'status'        =>  "active"
        ])->get();

        //dynamic group & dynamic field join
        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id','df.char_limit','df.otp_validation')
            ->orderBy('df.position', 'ASC')
            ->get();

        if ($sectionId<>null) {
            $studentList = DB::table('admitted_students as as')
                ->join('academic_student_sessions as stdSec', 'as.id', 'stdSec.student_id')
                ->join('sections', 'sections.id', 'stdSec.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->where([
                    ['as.status', '=', 'active'],
                    ['as.deleted_at', '=', null],
                    ['stdSec.session_id', '=', $currSessId],
                    ['stdSec.section_id', '=', $sectionId],
//                            ['sections.id', '=', $section],
                    ['as.deleted_at', '=', null],
                ])
                ->select('as.source', 'as.id', 'as.created_at', 'sections.name as secName', 'as.roll_no', 'classes.name as clsName', 'as.section_id', 'as.parent_id','classes.code as cls_code','sections.code as sec_code','as.stoppage_id')
                ->get();

            //dd($studentList); exit;


            // $studentList =   DB::table('student_inserts')
            //     ->groupBy('student_id')
            //     ->select("student_id")
            //     ->take(100)
            //     ->get();
            //print_r($studentList);exit;

            //$dataarray[] = $studentList;

            $studList = array();
            foreach($studentList as $stud_res){
                if($stud_res->id != "")
                {
                    $studentdetails = DB::table('student_inserts')
                        ->where("student_id",$stud_res->id)
                        ->select("student_id","dynamic_field_id","value")
                        ->get()
                        ->keyBy('dynamic_field_id')
                        ->map(function ($item) {
                            return $item->value;
                        });

                    $studentdetails["student_id"] = $stud_res->id;

                    $studList[] = $studentdetails;

                }
            }

            return view("students.applications_new1",[
                'allSession'        =>  $allSession,
                'applications'      =>  $allStudents['details'],
                'studList'          =>  $studList,
                'selectedSessId'    =>  $currSessId,
                'allCourses'        =>  $allCourses,
                'allClasses'        =>  $allClasses,
                'show'              =>  $show,
                'classId'           =>  $classId,
                'sectionId'         =>  $sectionId,
                'allSections'       =>  $allSections,
                'unique_id'         =>  null,
                'dynamicGroup'      =>  $dynamicGroup,
                'alldynamicFields'      =>  $dynamicField,
                'options'           =>  $options,
                'fieldType'         =>  $fieldType,
                'fieldOptions'      =>  $fieldOptions,
                'type'              =>  "student",
            ]);
        }

        return view("students.applications_new1",[
            'allSession'        =>  $allSession,
            'applications'      =>  $allStudents['details'],
            'selectedSessId'    =>  $currSessId,
            'allCourses'        =>  $allCourses,
            'allClasses'        =>  $allClasses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,
            'unique_id'         =>  null,
            'dynamicGroup'      =>  $dynamicGroup,
            'alldynamicFields'      =>  $dynamicField,
            'options'           =>  $options,
            'fieldType'         =>  $fieldType,
            'fieldOptions'      =>  $fieldOptions,
            'type'              =>  "student",
        ]);

    }

    public function retrievePendingFeesAmount(Request $request){
        //dd($request->all());
        $FeesInvoicePrev = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
            ->where([
                'finance_fees.acc_session_id' => $request->sess_id,
                'fi.type_id'                  =>$request->id,
                'fi.type'                     =>"student",
                'fi.tot_paid_amount'          =>  0 ,
                'fi.deleted_at'               => null ,
                'finance_fees.deleted_at'     => null ,
            ])
            ->whereDate('fi.invoice_date','<',Carbon::now()->format('Y-m-d'))
            ->sum('fi.grand_total');

        $FeesInvoiceUpcoming = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
            ->where([
                'finance_fees.acc_session_id' => $request->sess_id,
                'fi.type_id'                  =>$request->id,
                'fi.type'                     =>"student",
                'fi.tot_paid_amount'          =>  0 ,
                'fi.deleted_at'               => null ,
                'finance_fees.deleted_at'     => null ,
            ])
            ->whereDate('fi.invoice_date','>',Carbon::now()->format('Y-m-d'))
            ->sum('fi.grand_total');


        return response()->json([
            'status'    =>  "success",
            'rem_amt_prev'  =>  $FeesInvoicePrev,
            'rem_amt_upcoming'  =>  $FeesInvoiceUpcoming,
            'student_id'  =>  $request->id,
            'unique_id'  =>  $request->unique_id,
            'sess_id'  =>  $request->sess_id,
        ]);
    }

    public function deleteAllPendingFees(Request $request){
       // dd($request->type);
        if($request->type == "prev"){
            $FeesInvoicePrev = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                ->where([
                    'finance_fees.acc_session_id' => $request->sess_id,
                    'fi.type_id'                  => $request->std_id,
                    'fi.type'                     => "student",
                    'fi.tot_paid_amount'          =>  0 ,
                    'fi.deleted_at'               => null ,
                    'finance_fees.deleted_at'     => null ,
                ])
                ->whereDate('fi.invoice_date','<',Carbon::now()->format('Y-m-d'))
                ->get(['fi.id']);

            foreach ($FeesInvoicePrev as $invPre){
                $invoices_prev = FinanceInvoice::findOrFail($invPre->id);
                $invoices_prev->delete();
            }
            $FeesInvoicePrevAmount = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                ->where([
                    'finance_fees.acc_session_id' => $request->sess_id,
                    'fi.type_id'                  => $request->std_id,
                    'fi.type'                     => "student",
                    'fi.tot_paid_amount'          =>  0 ,
                    'fi.deleted_at'               => null ,
                    'finance_fees.deleted_at'     => null ,
                ])
                ->whereDate('fi.invoice_date','<',Carbon::now()->format('Y-m-d'))
                ->sum('fi.grand_total');
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Previous fees deleted successfully",
                'prev_amount'    =>  $FeesInvoicePrevAmount,
            ]);
        }

        if($request->type == "upcoming") {
            $FeesInvoiceUpcoming = FinanceFee::join('finance_invoices as fi', 'fi.fees_id', 'finance_fees.id')
                ->where([
                    'finance_fees.acc_session_id' => $request->sess_id,
                    'fi.type_id' => $request->std_id,
                    'fi.type' => "student",
                    'fi.tot_paid_amount' => 0,
                    'fi.deleted_at' => null,
                    'finance_fees.deleted_at' => null,
                ])
                ->whereDate('fi.invoice_date', '>=', Carbon::now()->format('Y-m-d'))
                ->get(['fi.id']);

            foreach ($FeesInvoiceUpcoming as $invUp) {
                $invoices_up = FinanceInvoice::findOrFail($invUp->id);
                $invoices_up->delete();
            }
            $FeesInvoiceUpcomingAmt = FinanceFee::join('finance_invoices as fi', 'fi.fees_id', 'finance_fees.id')
                ->where([
                    'finance_fees.acc_session_id' => $request->sess_id,
                    'fi.type_id' => $request->std_id,
                    'fi.type' => "student",
                    'fi.tot_paid_amount' => 0,
                    'fi.deleted_at' => null,
                    'finance_fees.deleted_at' => null,
                ])
                ->whereDate('fi.invoice_date', '>=', Carbon::now()->format('Y-m-d'))
                ->sum('fi.grand_total');

            return response()->json([
                'status'    =>  "success",
                'message'  =>  "upcoming fees deleted successfully",
                'up_amount'    =>  $FeesInvoiceUpcomingAmt,
            ]);
        }

    }

    public function studentLeave(Request $request){
        $date_from  =   Carbon::parse(Carbon::today());
        $date_till  =   Carbon::parse(Carbon::today());
        $date_till_1  =   Carbon::parse($date_till)->addDay(1);
        $approval_students   =   DB::table('student_leave_requests as lr')
            ->where([
                'lr.deleted_at'  =>  null,
                'lr.acc_session_id' =>  $this->currentSessionId
            ])
            ->whereDate('date_from','>=',$date_from)
            ->whereDate('date_till','<=',$date_till_1)
            ->get(['lr.date_from','lr.date_till','lr.status','lr.reason','lr.id','lr.login_id']);
        foreach ($approval_students as $key=>$app){
            $std_login  =   Login::where('id',$app->login_id)->first();
            if ($std_login) {
                $adm_std    =   AdmittedStudent::where('id',$std_login->user_id)->first(['section_id']);
                $sec=   Section::where('id',$adm_std->section_id)->first(['code']);
                $usr = (object)MyHelper::singleUserDetail($std_login->user_id, $std_login->user_type);
//            dd($usr);
                $approval_students[$key]->name = $usr->first_name . " " . $usr->last_name;
                $approval_students[$key]->photo = $usr->photo_thumbnail;
                $approval_students[$key]->section_code = $sec->code;
            }
            else{
                unset($approval_students[$key]);
            }
        }
        return view('students.student-leave',[
            'approval_students' => $approval_students,
            'date_from' => $date_from,
            'date_till' => $date_till,

        ]);
    }

    public function studentLeaveDashboard(Request $request){
        $date_from  =   Carbon::parse(Carbon::today());
        $date_till  =   Carbon::parse(Carbon::today());
        $date_till_1  =   Carbon::parse($date_till)->addDay(1);
        $approval_students   =   DB::table('student_leave_requests as lr')
            ->where([
                'lr.deleted_at'  =>  null,
                'lr.acc_session_id' =>  $this->currentSessionId
            ])
            ->whereDate('date_from','>=',$date_from)
            ->whereDate('date_till','<=',$date_till_1)
            ->get(['lr.date_from','lr.date_till','lr.status','lr.reason','lr.id','lr.login_id']);

        foreach ($approval_students as $key=>$app){
            $std_login  =   Login::where('id',$app->login_id)->first();
            if ($std_login) {
                $adm_std    =   AdmittedStudent::where('id',$std_login->user_id)->first(['section_id']);
                $sec=   Section::where('id',$adm_std->section_id)->first(['code']);
                $usr = (object)MyHelper::singleUserDetail($std_login->user_id, $std_login->user_type);
//            dd($usr);
                $approval_students[$key]->name = $usr->first_name . " " . $usr->last_name;
                $approval_students[$key]->photo = $usr->photo_thumbnail;
                $approval_students[$key]->section_code = $sec->code;
                if($std_login->user_type == "parent"){
                    $approval_students[$key]->type = "student";
                }
                else{
                    $approval_students[$key]->type = $std_login->user_type;
                }
            }
            else{
                unset($approval_students[$key]);
            }
        }

        $approval_teachers = DB::table('leave_managements as lm')
            ->join('leave_requests as lr', 'lm.id', '=', 'lr.l_m_id')
            ->whereIn('lm.user_type',['teacher','staff'])
            ->whereBetween('lr.created_at', [$date_from, $date_till_1])
            ->select('lr.id', 'lr.date_from', 'lr.date_till', 'lr.status', 'lm.user_type', 'lm.user_id','lr.reason','lr.created_at')
            ->orderBy('created_at',"ASC")
            ->get();

        $allLeaveRequest = [];
        foreach ($approval_teachers as $singleLeaveRequest){
            $single =   [];
            $single['Name']         =  MyHelper::getUserDetail($singleLeaveRequest->user_type,$singleLeaveRequest->user_id);
            $single['id']           =  $singleLeaveRequest->id;
            $single['date_from']    =  Carbon::parse($singleLeaveRequest->date_from)->format('d-m-Y');
            $single['date_till']    =  Carbon::parse($singleLeaveRequest->date_till)->format('d-m-Y');
            $single['status']       =  $singleLeaveRequest->status;
            $single['user_type']    =  $singleLeaveRequest->user_type;
            $single['reason']       =  $singleLeaveRequest->reason;
            $single['applied_on']   =  Carbon::parse($singleLeaveRequest->created_at)->format('d-m-Y');
            $single['days']         =  Carbon::parse($singleLeaveRequest->date_from)->diffInDays(Carbon::parse($singleLeaveRequest->date_till))+1;

            $allLeaveRequest[]  =   $single;
        }

        return view('students.student-teacher-leave',[
            'approval_students' => $approval_students,
            'approval_teacher' => $allLeaveRequest,
            'date_from' => $date_from,
            'date_till' => $date_till,

        ]);
    }

    public function retrieveStudentLeave(Request $request){
     //   dd($request->all());
        $date_from  =   Carbon::parse($request->date_from);
        $date_till  =   Carbon::parse($request->date_till);
        $date_till_1  =   Carbon::parse($date_till)->addDay(1);
        $approval_students   =   DB::table('student_leave_requests as lr')
            ->where([
                'lr.deleted_at'  =>  null,
                'lr.acc_session_id' =>  $this->currentSessionId
            ])
            ->whereDate('date_from','>=',$date_from)
            ->whereDate('date_till','<=',$date_till_1)
            ->get(['lr.date_from','lr.date_till','lr.status','lr.reason','lr.id','lr.login_id']);
        foreach ($approval_students as $key=>$app){
            $std_login  =   Login::where('id',$app->login_id)->first();
            if ($std_login) {
                $adm_std    =   AdmittedStudent::where('id',$std_login->user_id)->first(['section_id']);
                $sec=   Section::where('id',$adm_std->section_id)->first(['code']);
                $usr = (object)MyHelper::singleUserDetail($std_login->user_id, $std_login->user_type);
//            dd($usr);
                $approval_students[$key]->name = $usr->first_name . " " . $usr->last_name;
                $approval_students[$key]->photo = $usr->photo_thumbnail;
                $approval_students[$key]->section_code = $sec->code;
            }
            else{
                unset($approval_students[$key]);
            }
        }
        return view('students.student-leave',[
            'approval_students' => $approval_students,
            'date_from' => $date_from,
            'date_till' => $date_till,

        ]);
    }

    public function retrieveStudentLeaveDashboard(Request $request){
     //   dd($request->all());
        $date_from  =   Carbon::parse($request->date_from);
        $date_till  =   Carbon::parse($request->date_till);
        $date_till_1  =   Carbon::parse($date_till)->addDay(1);
        $approval_students   =   DB::table('student_leave_requests as lr')
            ->where([
                'lr.deleted_at'  =>  null,
                'lr.acc_session_id' =>  $this->currentSessionId
            ])
            ->whereDate('date_from','>=',$date_from)
            ->whereDate('date_till','<=',$date_till_1)
            ->get(['lr.date_from','lr.date_till','lr.status','lr.reason','lr.id','lr.login_id']);
        foreach ($approval_students as $key=>$app){
            $std_login  =   Login::where('id',$app->login_id)->first();
            if ($std_login) {
                $adm_std    =   AdmittedStudent::where('id',$std_login->user_id)->first(['section_id']);
                $sec=   Section::where('id',$adm_std->section_id)->first(['code']);
                $usr = (object)MyHelper::singleUserDetail($std_login->user_id, $std_login->user_type);

                $approval_students[$key]->name = $usr->first_name . " " . $usr->last_name;
                $approval_students[$key]->photo = $usr->photo_thumbnail;
                $approval_students[$key]->section_code = $sec->code;
                if($std_login->user_type == "parent"){
                    $approval_students[$key]->type = "student";
                }
                else{
                    $approval_students[$key]->type = $std_login->user_type;
                }

            }
            else{
                unset($approval_students[$key]);
            }
        }

        $approval_teachers = DB::table('leave_managements as lm')
            ->join('leave_requests as lr', 'lm.id', '=', 'lr.l_m_id')
            ->whereIn('lm.user_type',['teacher','staff'])
            ->whereBetween('lr.created_at', [$date_from, $date_till_1])
            ->select('lr.id', 'lr.date_from', 'lr.date_till', 'lr.status', 'lm.user_type', 'lm.user_id','lr.reason','lr.created_at')
            ->orderBy('created_at',"ASC")
            ->get();

        $allLeaveRequest = [];
        foreach ($approval_teachers as $singleLeaveRequest){
            $single =   [];
            $single['Name']         =  MyHelper::getUserDetail($singleLeaveRequest->user_type,$singleLeaveRequest->user_id);
            $single['id']           =  $singleLeaveRequest->id;
            $single['date_from']    =  Carbon::parse($singleLeaveRequest->date_from)->format('d-m-Y');
            $single['date_till']    =  Carbon::parse($singleLeaveRequest->date_till)->format('d-m-Y');
            $single['status']       =  $singleLeaveRequest->status;
            $single['user_type']    =  $singleLeaveRequest->user_type;
            $single['reason']       =  $singleLeaveRequest->reason;
            $single['applied_on']   =  Carbon::parse($singleLeaveRequest->created_at)->format('d-m-Y');
            $single['days']         =  Carbon::parse($singleLeaveRequest->date_from)->diffInDays(Carbon::parse($singleLeaveRequest->date_till))+1;

            $allLeaveRequest[]  =   $single;
        }

        return view('students.student-teacher-leave',[
            'approval_students' => $approval_students,
            'approval_teacher' => $allLeaveRequest,
            'date_from' => $date_from,
            'date_till' => $date_till,

        ]);
    }


}

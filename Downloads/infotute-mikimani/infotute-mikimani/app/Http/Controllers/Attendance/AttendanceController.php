<?php

namespace App\Http\Controllers\Attendance;

use App\Login;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicSession\SessionClass;
use App\models\Attendance\AttendanceStatus;
use App\models\Attendance\ManageAttendance;
use App\models\Attendance\ManageSession;
use App\models\Attendance\StaffAttendance;
use App\models\Attendance\StudentAttendance;
use App\models\Attendance\TeacherAttendance;
use App\models\Clas;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\CustomTemplate\CustomTemplate;
use App\models\Department;
use App\models\DynamicField;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Events\Event;
use App\models\Events\EventCategory;
use App\models\FieldOption;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoicePayment;
use App\models\GroupType;
use App\models\Notice\Notice;
use App\models\Parents\ParentGuardian;
use App\models\Section;
use App\models\Settings\Holiday;
use App\models\Settings\OnlineStatus;
use App\models\Students\AdmittedStudent;
use App\models\Subject;
use App\models\Teachers\Teacher;
use App\models\Teachers\TeacherInsert;
use App\models\User\UserType;
use App\models\User\UserTypeAccess;
use App\Services\MyHelper;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use MaddHatter\LaravelFullcalendar\Calendar;
use Rainwater\Active\Active;
use Vinkla\Hashids\Facades\Hashids;

class AttendanceController extends Controller{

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

    public function periodAttendance(Request $request){
        //dd($request->pId);
        $day_period_id  =   $request->pId;
        $period_details =   SectionTimeTable::findOrFail($request->pId);
        $period_des =   [];
        $period_des['period']       =  MyHelper::periodDetail($period_details->period_id);
        $period_des['date']         =  Carbon::parse($period_details->date)->format('d-m-Y');
        $period_des['teacher_name'] =  MyHelper::getUserDetail("teacher",$period_details->teacher_id);
        $period_des['subject_name'] =  MyHelper::subjectDetails($period_details->subject_id);
        $period_des['room_number']  =  MyHelper::roomDetail($period_details->room_id)->room_number;

        $period_des =   (object)$period_des;
        //dd($period_des->period->period_name);
        $checkSubject   =   Subject::findOrFail($period_details->subject_id);
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"student")->get();
        $studentGroupTypeID =   GroupType::where('group_type','student')->first();
        $studentFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_first_name')
            ->select('df.id')
            ->first();
        $studentLastNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_last_name')
            ->select('df.id')
            ->first();
        if ($checkSubject->subject_type=="Core"){
            //subject==core
            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->where('ads.section_id',$period_details->section_id)
                ->select('si.student_id','si.value','ads.roll_no')
                ->get();

            $studentLastName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentLastNameDFid->id)
                ->where('ads.section_id',$period_details->section_id)
                ->select('si.student_id','si.value')
                ->get();

        }
        elseif ($checkSubject->subject_type=="Elective"){
            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
                ->where([
                    'dynamic_field_id'      =>  $studentFirstNameDFid->id,
                    'esa.subject_id'        =>  $period_details->subject_id,
                    'esa.section_id'        =>  $period_details->section_id,
                    'esa.acc_session_id'    =>  $this->currentSessionId,
                ])
                ->select('si.student_id','si.value','ads.roll_no')
                ->get();
            //dd($studentFirstName);

            $studentLastName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
                ->where([
                    'dynamic_field_id'      =>  $studentLastNameDFid->id,
                    'esa.subject_id'        =>  $period_details->subject_id,
                    'esa.section_id'        =>  $period_details->section_id,
                    'esa.acc_session_id'    =>  $this->currentSessionId,
                ])
                ->select('si.student_id','si.value')
                ->get();

        }
        else{
            dd("other type");
        }
        $allStudentsAttendance=DB::table('student_attendances as sa')
            ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
            ->where([
                /*'sa.subject_id'         =>  $period_details->subject_id,
                'sa.session_id'         =>  null,
                'sa.attendance_date'    =>  $period_details->date*/
                'sa.day_period_id'      =>  $day_period_id
            ])
            ->select('sa.attendance_status_id','as.status_code','as.status_color','sa.student_id')
            ->get();

      /*  return view('attendance.period-attendance-manage',[
            'studentFirstName'          =>  $studentFirstName,
            'studentLastName'           =>  $studentLastName,
            'allStudentsAttendance'     =>  $allStudentsAttendance,
            'sessionName'               =>  null,
            'show'                      =>  1,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'attendanceDate'            =>  $period_details->date,
            'sectionID'                 =>  $period_details->section_id,
            'subjectID'                 =>  $period_details->subject_id,
            'sessionID'                 =>  0,
            'day_period_id'             =>  $day_period_id,
            'period_des'                =>  $period_des,
        ]); */
        return view('attendance.period-attendance-manage_new',[
            'studentFirstName'          =>  $studentFirstName,
            'studentLastName'           =>  $studentLastName,
            'allStudentsAttendance'     =>  $allStudentsAttendance,
            'sessionName'               =>  null,
            'show'                      =>  1,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'attendanceDate'            =>  $period_details->date,
            'sectionID'                 =>  $period_details->section_id,
            'subjectID'                 =>  $period_details->subject_id,
            'sessionID'                 =>  0,
            'day_period_id'             =>  $day_period_id,
            'period_des'                =>  $period_des,
        ]);
    }

    public function attendance(Request $request,$sId,$sess_id){
//        dd($request->all());
        $monthQuery = $request->query('month');
        $yearQuery = $request->query('year');
        if (!$monthQuery || !$yearQuery)
        {
//            dd($monthQuery,$yearQuery);
            $monthQuery = Carbon::now()->month;
            $yearQuery = Carbon::now()->year;
        }
        //dd($sId);
        $allAttendance = StudentAttendance::where('student_id',$sId)->get();
        //dd($allAttendance);
        $allDetails = DB::table('student_attendances as sa')
                        ->join('subjects as sub','sub.id','=','sa.subject_id')
                        ->join('attendance_statuses as ast','ast.id','=','sa.attendance_status_id')
                        ->join('manage_sessions as ms','ms.id','=','sa.session_id')
                        ->where('student_id',$sId)
                        ->select('sa.attendance_date','ast.status_code','ast.status_name','ast.status_color','sub.name as subject_name','ms.session_name')
                        ->get();
        //dd($allDetails);
        $singleDetail   =   AdmittedStudent::findOrFail($sId);
        $studentAcademic  =   MyHelper::studentAcademic($sId,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($sId,"student",$sess_id);
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        $events      =   [];

        foreach ($allDetails as $singleDetail){
            $events[]  =  Calendar::event(
                "$singleDetail->subject_name ($singleDetail->status_code)",
                true,
                "$singleDetail->attendance_date",
                "$singleDetail->attendance_date",
                "",
                [
                    'textColor' => 'white',
                    'color'     =>  $singleDetail->status_color,
                ]
            );
        }

        $calendar   =   \Calendar::addEvents($events)
            ->setOPtions([
                'firstday'=>1
            ])->setCallbacks([

            ]);
        //dd($calendar);
       /* $Date = Carbon::now()->month;*/

        /*$month = Carbon::createFromFormat('d/m/Y', $paymentDate)->format('F');*/
        //dd($paymentDate);

        $attendance_status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
            ->where('student_attendances.student_id',$sId)
            ->whereMonth('student_attendances.attendance_date',$monthQuery)
            ->whereYear('student_attendances.attendance_date',$yearQuery)
            ->select('student_attendances.student_id','student_attendances.in_time','student_attendances.out_time','attendance_statuses.status_code','student_attendances.attendance_date')
            ->get();

    //dd($studentDetails);
      /*  return view('students.attendance',[
            'allDetails'  =>  $allDetails,
            'calendar'    =>  $calendar,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
        ]);*/

        return view('students.attendance_new',[
            'allDetails'                =>  $allDetails,
            'calendar'                  =>  $calendar,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
            'parent_image'              =>  $parent_image,
            'attendance_status'         =>  $attendance_status,
            'sess_id'                   =>  $sess_id,
            'sId'                       =>$sId
        ]);
    }

    public function attendanceChangeMonth(Request $request,$sId){
      //  dd($request->all());
        $monthQuery = $request->query('month');
        $yearQuery = $request->query('year');
        if (!$monthQuery || !$yearQuery)
        {
//            dd($monthQuery,$yearQuery);
            $monthQuery = Carbon::now()->month;
            $yearQuery = Carbon::now()->year;
        }
        //dd($sId);
        $allAttendance = StudentAttendance::where('student_id',$sId)->get();
        //dd($allAttendance);
        $allDetails = DB::table('student_attendances as sa')
                        ->join('subjects as sub','sub.id','=','sa.subject_id')
                        ->join('attendance_statuses as ast','ast.id','=','sa.attendance_status_id')
                        ->join('manage_sessions as ms','ms.id','=','sa.session_id')
                        ->where('student_id',$sId)
                        ->select('sa.attendance_date','ast.status_code','ast.status_name','ast.status_color','sub.name as subject_name','ms.session_name')
                        ->get();
        //dd($allDetails);
        $singleDetail   =   AdmittedStudent::findOrFail($sId);
        $studentAcademic  =   MyHelper::studentAcademic($sId,$singleDetail->section_id);
        $studentDetails   =   MyHelper::singleUserDetail($sId,"student");
        $parent_image = ParentGuardian::where('id',$singleDetail->id)->select('father_image','mother_image')->first();

        $events      =   [];

        foreach ($allDetails as $singleDetail){
            $events[]  =  Calendar::event(
                "$singleDetail->subject_name ($singleDetail->status_code)",
                true,
                "$singleDetail->attendance_date",
                "$singleDetail->attendance_date",
                "",
                [
                    'textColor' => 'white',
                    'color'     =>  $singleDetail->status_color,
                ]
            );
        }

        $calendar   =   \Calendar::addEvents($events)
            ->setOPtions([
                'firstday'=>1
            ])->setCallbacks([

            ]);
        //dd($calendar);
       /* $Date = Carbon::now()->month;*/

        /*$month = Carbon::createFromFormat('d/m/Y', $paymentDate)->format('F');*/
        //dd($paymentDate);

        $attendance_status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
            ->where('student_attendances.student_id',$sId)
            ->whereMonth('student_attendances.attendance_date',$monthQuery)
            ->whereYear('student_attendances.attendance_date',$yearQuery)
            ->select('student_attendances.student_id','student_attendances.in_time','student_attendances.out_time','attendance_statuses.status_code','student_attendances.attendance_date')
            ->get();

   // dd($attendance_status);

        return response()->json([
            'allDetails'                =>  $allDetails,
            'calendar'                  =>  $calendar,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
            'parent_image'              =>  $parent_image,
            'attendance_status'         =>  $attendance_status,
            'sId'                       =>$sId
        ]);
    }

    //method to update student attendance
    public function updateEachStudentAttendance(Request $request){
       // dd($request->all());
        $user_detail    =   Auth::user();
//        dd($user_detail);
        if($user_detail->user_type=="teacher"){

            $findAllAttendanceStatus    =   AttendanceStatus::where('type','=',"student")->get();

            $studentSectionId   =   AdmittedStudent::findOrFail($request->studentID,['section_id']);
            if ($request->subjectID!=0){
                $checkPeriod = SectionTimeTable::where([
                    'subject_id' => $request->subjectID,
//                'teacher_id'    =>  $user_detail->user_id,
                    'section_id' => $studentSectionId->section_id,
                    'date' => $request->attendanceDate,
                    'day' => Carbon::parse($request->attendanceDate)->format('l'),
                ])->first();
                if (!$checkPeriod) {
                    return response()->json([
                        'status' => "error",
                        'message' => "Class Schedule Not Present for this date",
                    ]);
                }
                if ($checkPeriod->teacher_id!==$user_detail->user_id){
                    return response()->json([
                        'status'    =>  "error",
                        'message'    =>  "Only Period Teacher can give attendance",
                    ]);
                }
            }

            if (($request->subjectID==0)&&($request->sessionID==0)){
                $findStudentAttendance=StudentAttendance::where([
                    ['student_id',      '=',    $request->studentID],
                    ['subject_id',      '=',    null],
                    ['session_id',      '=',    null],
                    ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
//                if ($findStudentAttendance)
//                dd($findStudentAttendance);
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStudentAttendance->attendance_status_id=$singleAttendanceStatus->id;
                        $findStudentAttendance->in_time    =   Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->update();
                        $done++;
                    }
                    if ($findStudentAttendance) {
                        if ($singleAttendanceStatus->id == $findStudentAttendance->attendance_status_id) {
                            $check++;
                        }
                    }
                    else{
                        $done   =   0;
                    }
                }
                if ($done==0) {
                    $findFirstAttendanceStatus = AttendanceStatus::where([
                        'type' => 'student'
                    ])->first();
                    if ($findStudentAttendance) {
                        $findStudentAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                        $findStudentAttendance->in_time = Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->update();
                    } else {
                        //new attendance
                        $findStudentAttendance = new StudentAttendance;
//                        $findStudentAttendance->day_period_id       =   $request->day_period_id;
//                        $findStudentAttendance->day_period_id = $checkPeriod->id;
                        $findStudentAttendance->acc_session_id        =   $this->currentSessionId;
                        $findStudentAttendance->student_id = $request->studentID;
//                        $findStudentAttendance->subject_id = $request->subjectID;
                        $findStudentAttendance->attendance_date = Carbon::parse($request->attendanceDate)->format('Y-m-d');
                        $findStudentAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                        $findStudentAttendance->in_time = Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->save();

                    }
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStudentAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'studentID'         =>   $request->studentID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID==0)&&($request->sessionID!=0)){
                $findStudentAttendance=StudentAttendance::where([
                    ['student_id',      '=',    $request->studentID],
                    ['subject_id',      '=',    null],
                    ['session_id',      '=',    $request->sessionID],
                    ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStudentAttendance->attendance_status_id=$singleAttendanceStatus->id;
                        $findStudentAttendance->in_time    =   Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id==$findStudentAttendance->attendance_status_id){
                        $check++;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus=AttendanceStatus::first();
                    $findStudentAttendance->attendance_status_id=$findFirstAttendanceStatus->id;
                    $findStudentAttendance->in_time    =   Carbon::now();
                    $findStudentAttendance->teacher_id = Auth::user()->user_id;
                    $findStudentAttendance->mark_thr   = "web";
                    $findStudentAttendance->update();
                }
                $findStatusCodeAndColor=AttendanceStatus::findOrFail($findStudentAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'studentID'         =>   $request->studentID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID!=0)&&($request->sessionID==0)){
                $findStudentAttendance=StudentAttendance::where([
                    ['student_id',          '=',    $request->studentID],
                    ['subject_id',          '=',    $request->subjectID],
                    ['session_id',          '=',    null],
                    ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStudentAttendance->attendance_status_id=$singleAttendanceStatus->id;
                        $findStudentAttendance->in_time    =   Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->update();
                        $done++;
                    }
                    if ($findStudentAttendance) {
                        if ($singleAttendanceStatus->id == $findStudentAttendance->attendance_status_id) {
                            $check++;
                        }
                    }
                    else{
                        $done   =   0;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus  =   AttendanceStatus::where([
                                                    'type'  =>  'student'
                                                ])->first();
                    if ($findStudentAttendance) {
                        $findStudentAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                        $findStudentAttendance->in_time    =   Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->update();
                    }
                    else{
                        //new attendance
                        $findStudentAttendance  =   new StudentAttendance;
//                        $findStudentAttendance->day_period_id       =   $request->day_period_id;
                        $findStudentAttendance->day_period_id       =   $checkPeriod->id;
                        $findStudentAttendance->acc_session_id        =   $this->currentSessionId;
                        $findStudentAttendance->student_id          =   $request->studentID;
                        $findStudentAttendance->subject_id          =   $request->subjectID;
                        $findStudentAttendance->attendance_date     =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                        $findStudentAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                        $findStudentAttendance->in_time    =   Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->save();

                    }
                }
                $findStatusCodeAndColor=AttendanceStatus::findOrFail($findStudentAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'studentID'         =>   $request->studentID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID!=0)&&($request->sessionID!=0)){
                $findStudentAttendance=StudentAttendance::where([
                    ['student_id',          '=',    $request->studentID],
                    ['subject_id',          '=',    $request->subjectID],
                    ['session_id',          '=',    $request->sessionID],
                    ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStudentAttendance->attendance_status_id=$singleAttendanceStatus->id;
                        $findStudentAttendance->in_time    =   Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id==$findStudentAttendance->attendance_status_id){
                        $check++;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus=AttendanceStatus::first();
                    /*$findStudentAttendance->attendance_status_id=$findFirstAttendanceStatus->id;
                    $findStudentAttendance->update();*/
                    if ($findStudentAttendance) {
                        $findStudentAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                        $findStudentAttendance->in_time    =   Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->update();
                    }
                    else{
                        //new attendance
                        $findStudentAttendance  =   new StudentAttendance;
//                        $findStudentAttendance->day_period_id       =   $request->day_period_id;
                        $findStudentAttendance->day_period_id       =   $checkPeriod->id;
                        $findStudentAttendance->acc_session_id        =   $this->currentSessionId;
                        $findStudentAttendance->student_id          =   $request->studentID;
                        $findStudentAttendance->subject_id          =   $request->subjectID;
                        $findStudentAttendance->attendance_date     =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                        $findStudentAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                        $findStudentAttendance->in_time    =   Carbon::now();
                        $findStudentAttendance->teacher_id = Auth::user()->user_id;
                        $findStudentAttendance->mark_thr   = "web";
                        $findStudentAttendance->save();

                    }
                }
                $findStatusCodeAndColor=AttendanceStatus::findOrFail($findStudentAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'studentID'         =>   $request->studentID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else{
                dd("other");
            }
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'    =>  "Only teacher can give attendance",
            ]);
        }
    }

    //each teacher
    public function updateEachTeacherAttendance(Request $request){
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"teacher")->get();
        $myDate =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
        if (($request->subjectID==0)&&($request->sessionID==0)){
            $findTeacherAttendance  =   TeacherAttendance::where([
                ['teacher_id',      '=',    $request->teacherID],
                ['subject_id',      '=',    null],
                ['session_id',      '=',    null],
                ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();
            if ($findTeacherAttendance) {
                $check = 0;
                $done = 0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus) {
                    if ($check == 1) {
                        $findTeacherAttendance->attendance_status_id = $singleAttendanceStatus->id;
                        $findTeacherAttendance->in_time    =   Carbon::now();
                        $findTeacherAttendance->mark_thr    =   "web";
                        $findTeacherAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id == $findTeacherAttendance->attendance_status_id) {
                        $check++;
                    }
                }
                if ($done == 0) {
                    $findFirstAttendanceStatus = AttendanceStatus::where("type", '=', "teacher")->first();
                    $findTeacherAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                    $findTeacherAttendance->in_time    =   Carbon::now();
                    $findTeacherAttendance->mark_thr    =   "web";
                    $findTeacherAttendance->update();
                }
            }
            else{
                $findFirstAttendanceStatus = AttendanceStatus::where("type", '=', "teacher")->first();
                $findTeacherAttendance    =   new TeacherAttendance;
                $findTeacherAttendance->attendance_date       = $myDate;
                $findTeacherAttendance->teacher_id            = $request->teacherID;
                $findTeacherAttendance->acc_session_id = $this->currentSessionId;
                $findTeacherAttendance->attendance_status_id  = $findFirstAttendanceStatus->id;
                $findTeacherAttendance->in_time    =   Carbon::now();
                $findTeacherAttendance->mark_thr    =   "web";
                $findTeacherAttendance->save();
            }
            $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findTeacherAttendance->attendance_status_id);
            return response()->json([
                'status'            =>   'success',
                'teacherID'         =>   $request->teacherID,
                'statusCode'        =>   $findStatusCodeAndColor->status_code,
                'statusColor'       =>   $findStatusCodeAndColor->status_color,
            ]);
        }
        else if (($request->subjectID==0)&&($request->sessionID!=0)){
            $findTeacherAttendance  =   TeacherAttendance::where([
                ['teacher_id',      '=',   $request->teacherID],
                ['subject_id',      '=',   null],
                ['session_id',      '=',   $request->sessionID],
                ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();
            $check  =   0;
            $done   =   0;
            foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                if ($check==1){
                    $findTeacherAttendance->attendance_status_id    =   $singleAttendanceStatus->id;
                    $findTeacherAttendance->in_time    =   Carbon::now();
                    $findTeacherAttendance->mark_thr    =   "web";
                    $findTeacherAttendance->update();
                    $done++;
                }
                if ($singleAttendanceStatus->id==$findTeacherAttendance->attendance_status_id){
                    $check++;
                }
            }
            if ($done==0){
                $findFirstAttendanceStatus  =   AttendanceStatus::where("type",'=',"teacher")->first();
                $findTeacherAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                $findTeacherAttendance->in_time    =   Carbon::now();
                $findTeacherAttendance->mark_thr    =   "web";
                $findTeacherAttendance->update();
            }
            $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findTeacherAttendance->attendance_status_id);
            return response()->json([
                'status'            =>   'success',
                'teacherID'         =>   $request->teacherID,
                'statusCode'        =>   $findStatusCodeAndColor->status_code,
                'statusColor'       =>   $findStatusCodeAndColor->status_color,
            ]);
        }
        else if (($request->subjectID!=0)&&($request->sessionID==0)){
            $findTeacherAttendance  =   TeacherAttendance::where([
                ['teacher_id',          '=',   $request->teacherID],
                ['subject_id',          '=',   $request->subjectID],
                ['session_id',          '=',   null],
                ['attendance_date',     '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();
            $check  =   0;
            $done   =   0;
            foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                if ($check==1){
                    $findTeacherAttendance->attendance_status_id  =  $singleAttendanceStatus->id;
                    $findTeacherAttendance->in_time    =   Carbon::now();
                    $findTeacherAttendance->mark_thr    =   "web";
                    $findTeacherAttendance->update();
                    $done++;
                }
                if ($singleAttendanceStatus->id==$findTeacherAttendance->attendance_status_id){
                    $check++;
                }
            }
            if ($done==0){
                $findFirstAttendanceStatus  =   AttendanceStatus::where("type",'=',"teacher")->first();
                $findTeacherAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                $findTeacherAttendance->in_time    =   Carbon::now();
                $findTeacherAttendance->mark_thr    =   "web";
                $findTeacherAttendance->update();
            }
            $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findTeacherAttendance->attendance_status_id);
            return response()->json([
                'status'            =>   'success',
                'teacherID'         =>   $request->teacherID,
                'statusCode'        =>   $findStatusCodeAndColor->status_code,
                'statusColor'       =>   $findStatusCodeAndColor->status_color,
            ]);
        }
        else if (($request->subjectID!=0)&&($request->sessionID!=0)){
            $findTeacherAttendance  =   TeacherAttendance::where([
                ['teacher_id',          '=',    $request->teacherID],
                ['subject_id',          '=',    $request->subjectID],
                ['session_id',          '=',    $request->sessionID],
                ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();
            if ($findTeacherAttendance) {
//                dd($request->all(), $findTeacherAttendance);
                $check = 0;
                $done = 0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus) {
                    if ($check == 1) {
                        $findTeacherAttendance->attendance_status_id = $singleAttendanceStatus->id;
                        $findTeacherAttendance->in_time = Carbon::now();
                        $findTeacherAttendance->mark_thr    =   "web";
                        $findTeacherAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id == $findTeacherAttendance->attendance_status_id) {
                        $check++;
                    }
                }
                if ($done == 0) {
                    $findFirstAttendanceStatus = AttendanceStatus::where("type", '=', "teacher")->first();
                    $findTeacherAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                    $findTeacherAttendance->in_time = Carbon::now();
                    $findTeacherAttendance->mark_thr    =   "web";
                    $findTeacherAttendance->update();
                }
            }
            else{
                $findFirstAttendanceStatus = AttendanceStatus::where("type", '=', "teacher")->first();
                $findTeacherAttendance    =   new TeacherAttendance;
                $findTeacherAttendance->attendance_date       = $myDate;
                $findTeacherAttendance->teacher_id            = $request->teacherID;
                $findTeacherAttendance->acc_session_id = $this->currentSessionId;
                $findTeacherAttendance->attendance_status_id  = $findFirstAttendanceStatus->id;
                $findTeacherAttendance->session_id  = $request->sessionID;
                $findTeacherAttendance->subject_id  = $request->subjectID;
                $findTeacherAttendance->in_time    =   Carbon::now();
                $findTeacherAttendance->mark_thr    =   "web";
                $findTeacherAttendance->save();
            }
            $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findTeacherAttendance->attendance_status_id);
            return response()->json([
                'status'            =>   'success',
                'teacherID'         =>   $request->teacherID,
                'statusCode'        =>   $findStatusCodeAndColor->status_code,
                'statusColor'       =>   $findStatusCodeAndColor->status_color,
            ]);
        }
        else{
            dd("other");
        }
    }

    public function updateEachStaffAttendance(Request $request){
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"staff")->get();
        $myDate =   Carbon::parse($request->attendanceDate)->format('Y-m-d');

        $accessUser = UserTypeAccess::join('logins','logins.id','user_type_accesses.login_id')
        ->where([
            'logins.user_id' => Auth::user()->user_id
        ])->first();
        //dd($accessUser);

        if($accessUser!==null)
        {
            if (($request->subjectID==0)&&($request->sessionID==0)){
                $findStaffAttendance  =   StaffAttendance::where([
                    ['staff_id',        '=',    $request->staffID],
                    ['subject_id',      '=',    null],
                    ['session_id',      '=',    null],
                    ['attendance_date', '=',   $myDate],
                ])->first();
                if ($findStaffAttendance) {
                    $check = 0;
                    $done = 0;
                    foreach ($findAllAttendanceStatus as $singleAttendanceStatus) {
                        if ($check == 1) {
                            $findStaffAttendance->attendance_status_id = $singleAttendanceStatus->id;
                            $findStaffAttendance->in_time    =   Carbon::now();
                            $findStaffAttendance->update();
                            $done++;
                        }
                        if ($singleAttendanceStatus->id == $findStaffAttendance->attendance_status_id) {
                            $check++;
                        }
                    }
                    if ($done == 0) {
                        $findFirstAttendanceStatus = AttendanceStatus::where("type", '=', "staff")->first();
                        $findStaffAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                        $findStaffAttendance->in_time    =   Carbon::now();
                        $findStaffAttendance->update();
                    }
                }
                else{
                    $findFirstAttendanceStatus = AttendanceStatus::where("type", '=', "staff")->first();
                    $findStaffAttendance    =   new StaffAttendance;
                    $findStaffAttendance->attendance_date       = $myDate;
                    $findStaffAttendance->staff_id              = $request->staffID;
                    $findStaffAttendance->acc_session_id = $this->currentSessionId;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->attendance_status_id  = $findFirstAttendanceStatus->id;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->mark_thr    =   "web";
                    $findStaffAttendance->save();
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStaffAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'staffID'           =>   $request->staffID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID==0)&&($request->sessionID!=0)){
                $findStaffAttendance  =   StaffAttendance::where([
                    ['staff_id',        '=',    $request->staffID],
                    ['subject_id',      '=',    null],
                    ['session_id',      '=',    $request->sessionID],
                    ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStaffAttendance->attendance_status_id  =  $singleAttendanceStatus->id;
                        $findStaffAttendance->in_time    =   Carbon::now();
                        $findStaffAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id==$findStaffAttendance->attendance_status_id){
                        $check++;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus  =   AttendanceStatus::where("type",'=',"staff")->first();
                    $findStaffAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->update();
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStaffAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'staffID'           =>   $request->staffID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID!=0)&&($request->sessionID==0)){
                $findStaffAttendance  =   StaffAttendance::where([
                    ['staff_id',        '=',    $request->staffID],
                    ['subject_id',      '=',    $request->subjectID],
                    ['session_id',      '=',    null],
                    ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStaffAttendance->attendance_status_id  =  $singleAttendanceStatus->id;
                        $findStaffAttendance->in_time    =   Carbon::now();
                        $findStaffAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id==$findStaffAttendance->attendance_status_id){
                        $check++;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus  =   AttendanceStatus::where("type",'=',"staff")->first();
                    $findStaffAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->update();
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStaffAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'staffID'           =>   $request->staffID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID!=0)&&($request->sessionID!=0)){
                $findStaffAttendance  =   StaffAttendance::where([
                    ['staff_id',        '=',    $request->staffID],
                    ['subject_id',      '=',    $request->subjectID],
                    ['session_id',      '=',    $request->sessionID],
                    ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStaffAttendance->attendance_status_id  =  $singleAttendanceStatus->id;
                        $findStaffAttendance->in_time    =   Carbon::now();
                        $findStaffAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id==$findStaffAttendance->attendance_status_id){
                        $check++;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus  =   AttendanceStatus::where("type",'=',"staff")->first();
                    $findStaffAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->update();
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStaffAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'staffID'           =>   $request->staffID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else{
                dd("other");
            }
        }
        elseif (Auth::user()->user_type=="super_admin"){
            if (($request->subjectID==0)&&($request->sessionID==0)){
                $findStaffAttendance  =   StaffAttendance::where([
                    ['staff_id',        '=',    $request->staffID],
                    ['subject_id',      '=',    null],
                    ['session_id',      '=',    null],
                    ['attendance_date', '=',   $myDate],
                ])->first();
                if ($findStaffAttendance) {
                    $check = 0;
                    $done = 0;
                    foreach ($findAllAttendanceStatus as $singleAttendanceStatus) {
                        if ($check == 1) {
                            $findStaffAttendance->attendance_status_id = $singleAttendanceStatus->id;
                            $findStaffAttendance->in_time    =   Carbon::now();
                            $findStaffAttendance->update();
                            $done++;
                        }
                        if ($singleAttendanceStatus->id == $findStaffAttendance->attendance_status_id) {
                            $check++;
                        }
                    }
                    if ($done == 0) {
                        $findFirstAttendanceStatus = AttendanceStatus::where("type", '=', "staff")->first();
                        $findStaffAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                        $findStaffAttendance->in_time    =   Carbon::now();
                        $findStaffAttendance->update();
                    }
                }
                else{
                    $findFirstAttendanceStatus = AttendanceStatus::where("type", '=', "staff")->first();
                    $findStaffAttendance    =   new StaffAttendance;
                    $findStaffAttendance->attendance_date       = $myDate;
                    $findStaffAttendance->staff_id              = $request->staffID;
                    $findStaffAttendance->acc_session_id = $this->currentSessionId;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->attendance_status_id  = $findFirstAttendanceStatus->id;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->mark_thr    =   "web";
                    $findStaffAttendance->save();
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStaffAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'staffID'           =>   $request->staffID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID==0)&&($request->sessionID!=0)){
                $findStaffAttendance  =   StaffAttendance::where([
                    ['staff_id',        '=',    $request->staffID],
                    ['subject_id',      '=',    null],
                    ['session_id',      '=',    $request->sessionID],
                    ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStaffAttendance->attendance_status_id  =  $singleAttendanceStatus->id;
                        $findStaffAttendance->in_time    =   Carbon::now();
                        $findStaffAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id==$findStaffAttendance->attendance_status_id){
                        $check++;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus  =   AttendanceStatus::where("type",'=',"staff")->first();
                    $findStaffAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->update();
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStaffAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'staffID'           =>   $request->staffID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID!=0)&&($request->sessionID==0)){
                $findStaffAttendance  =   StaffAttendance::where([
                    ['staff_id',        '=',    $request->staffID],
                    ['subject_id',      '=',    $request->subjectID],
                    ['session_id',      '=',    null],
                    ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStaffAttendance->attendance_status_id  =  $singleAttendanceStatus->id;
                        $findStaffAttendance->in_time    =   Carbon::now();
                        $findStaffAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id==$findStaffAttendance->attendance_status_id){
                        $check++;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus  =   AttendanceStatus::where("type",'=',"staff")->first();
                    $findStaffAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->update();
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStaffAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'staffID'           =>   $request->staffID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else if (($request->subjectID!=0)&&($request->sessionID!=0)){
                $findStaffAttendance  =   StaffAttendance::where([
                    ['staff_id',        '=',    $request->staffID],
                    ['subject_id',      '=',    $request->subjectID],
                    ['session_id',      '=',    $request->sessionID],
                    ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                $check  =   0;
                $done   =   0;
                foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                    if ($check==1){
                        $findStaffAttendance->attendance_status_id  =  $singleAttendanceStatus->id;
                        $findStaffAttendance->in_time    =   Carbon::now();
                        $findStaffAttendance->update();
                        $done++;
                    }
                    if ($singleAttendanceStatus->id==$findStaffAttendance->attendance_status_id){
                        $check++;
                    }
                }
                if ($done==0){
                    $findFirstAttendanceStatus  =   AttendanceStatus::where("type",'=',"staff")->first();
                    $findStaffAttendance->attendance_status_id    =   $findFirstAttendanceStatus->id;
                    $findStaffAttendance->in_time    =   Carbon::now();
                    $findStaffAttendance->update();
                }
                $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStaffAttendance->attendance_status_id);
                return response()->json([
                    'status'            =>   'success',
                    'staffID'           =>   $request->staffID,
                    'statusCode'        =>   $findStatusCodeAndColor->status_code,
                    'statusColor'       =>   $findStatusCodeAndColor->status_color,
                ]);
            }
            else{
                dd("other");
            }
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'    =>  "Only Access Staff can give Attendance",
            ]);
        }

    }

    //method to show students for attendance
    public function updateStudentAttendance(Request $request)
    {
//        dd($request->all());
        $user_detail    =   Auth::user();
        if($user_detail->user_type=="teacher")
        {
            if ($request->subjectID!=0) {
                $checkPeriod = SectionTimeTable::where([
                    'subject_id' => $request->subjectID,
//                'teacher_id'    =>  $user_detail->user_id,
                    'section_id' => $request->sectionID,
                    'date' => $request->attendanceDate,
                    'day' => Carbon::parse($request->attendanceDate)->format('l'),
                ])->first();
                if (!$checkPeriod) {
                    return response()->json([
                        'status' => "error",
                        'message' => "Class Schedule Not Present for this date",
                    ]);
                }
//            dd($checkPeriod);
                if ($checkPeriod->teacher_id !== $user_detail->user_id) {
                    return response()->json([
                        'status' => "error",
                        'message' => "Only Period Teacher can give attendance",
                    ]);
                }
                //dd('aa');
                $day_period_id  =   $checkPeriod->id;
                $period_details =   SectionTimeTable::findOrFail($day_period_id);
            }

            if (($request->subjectID==0)&&($request->sessionID==0)){
                //section wise & not session wise & not subject wise
                $findAllSectionStudents=AdmittedStudent::where('section_id',$request->sectionID)->get();
                foreach ($findAllSectionStudents as $singleSectionStudents){
                    $deleteAllStudentAttendanceRecord=StudentAttendance::where([
                        ['student_id',          '=',    $singleSectionStudents->id],
                        ['subject_id',          '=',    null],
                        ['session_id',          '=',    null],
                        ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStudentAttendanceRecord){
                        $deleteAllStudentAttendanceRecord->delete();
                    }

                    $insertStudentAttendance = new StudentAttendance;
                    $insertStudentAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStudentAttendance->student_id            =   $singleSectionStudents->id;
                    $insertStudentAttendance->acc_session_id        =   $this->currentSessionId;
                    $insertStudentAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStudentAttendance->subject_id            =   null;
                    $insertStudentAttendance->session_id            =   null;
                    $insertStudentAttendance->teacher_id            =   $user_detail->user_id;
                    $insertStudentAttendance->in_time    =   Carbon::now();
                    $insertStudentAttendance->mark_thr   = "web";
                    $insertStudentAttendance->save();
                }
                $findStatusCode=AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>  'success',
                    'findStatusCode'    =>  $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);

            }
            else if (($request->subjectID==0)&&($request->sessionID!=0)){
                // session wise not subject wise
                $findAllSectionStudents=AdmittedStudent::where('section_id',$request->sectionID)->get();
                foreach ($findAllSectionStudents as $singleSectionStudents){
                    $deleteAllStudentAttendanceRecord=StudentAttendance::where([
                        ['student_id',          '=',    $singleSectionStudents->id],
                        ['subject_id',          '=',    null],
                        ['session_id',          '=',    $request->sessionID],
                        ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStudentAttendanceRecord){
                        $deleteAllStudentAttendanceRecord->delete();
                    }

                    $insertStudentAttendance    =new StudentAttendance;
                    $insertStudentAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStudentAttendance->student_id            =   $singleSectionStudents->id;
                    $insertStudentAttendance->acc_session_id        =   $this->currentSessionId;
                    $insertStudentAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStudentAttendance->subject_id            =   null;
                    $insertStudentAttendance->session_id            =   $request->sessionID;
                    $insertStudentAttendance->teacher_id            =   $user_detail->user_id;
                    $insertStudentAttendance->in_time               =   Carbon::now();
                    $insertStudentAttendance->mark_thr              = "web";
                    $insertStudentAttendance->save();
                }
                $findStatusCode=AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>  'success',
                    'findStatusCode'    =>  $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);

            }
            else if (($request->subjectID!=0)&&($request->sessionID==0)){
                // subject wise & not session wise
                $checkSubjectType   =   Subject::findOrFail($request->subjectID);
                if($checkSubjectType->subject_type=="Core"){
                    //if subject == core
                    $findAllSectionStudents=AdmittedStudent::where('section_id',$request->sectionID)->get();
                    foreach ($findAllSectionStudents as $singleSectionStudents){
                        $deleteAllStudentAttendanceRecord=StudentAttendance::where([
                            ['student_id',          '=',    $singleSectionStudents->id],
                            ['subject_id',          '=',    $request->subjectID],
                            ['session_id',          '=',    null],
                            ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                        ])->first();
                        if ($deleteAllStudentAttendanceRecord){
                            $deleteAllStudentAttendanceRecord->delete();
                        }

                        $insertStudentAttendance    =new StudentAttendance;
                        $insertStudentAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                        $insertStudentAttendance->student_id            =   $singleSectionStudents->id;
                        $insertStudentAttendance->acc_session_id        =   $this->currentSessionId;
                        $insertStudentAttendance->attendance_status_id  =   $request->statusCode;
                        $insertStudentAttendance->subject_id            =   $request->subjectID;
                        $insertStudentAttendance->session_id            =   null;
                        $insertStudentAttendance->teacher_id            =   $user_detail->user_id;
                        $insertStudentAttendance->day_period_id         =   $request->day_period_id;
                        $insertStudentAttendance->in_time    =   Carbon::now();
                        $insertStudentAttendance->mark_thr   = "web";
                        $insertStudentAttendance->save();
                    }
                    $findStatusCode=AttendanceStatus::findOrFail($request->statusCode);
                    return response()->json([
                        'status'            =>  'success',
                        'findStatusCode'    =>  $findStatusCode->status_code,
                        'statusColor'       =>   $findStatusCode->status_color,
                    ]);
                }
                elseif ($checkSubjectType->subject_type=="Elective"){
                    //if subject == elective
                    $studentGroupTypeID=GroupType::where('group_type','student')->first();
                    $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                        ->where('dg.group_type_id',$studentGroupTypeID->id)
                        ->where('df.field_id','student_first_name')
                        ->select('df.id')
                        ->first();

                    $electiveSubjectStudent=DB::table('admitted_students as ads')
                        ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
                        ->where([
                            'esa.subject_id'        =>  $request->subjectID,
                            'esa.subject_id'        =>  $period_details->subject_id,
                            'esa.section_id'        =>  $period_details->section_id,
                            'esa.acc_session_id'    =>  $this->currentSessionId,
                        ])
                        ->select('ads.id','ads.roll_no','esa.subject_id')
                        ->get();
                    foreach ($electiveSubjectStudent as $singleElectiveSubjectStudent){
                        $deleteAllStudentAttendanceRecord=StudentAttendance::where([
                            ['student_id',          '=',    $singleElectiveSubjectStudent->id],
                            ['subject_id',          '=',    $request->subjectID],
                            ['session_id',          '=',    null],
                            ['attendance_date',     '=',    $request->attendanceDate],
                        ])->first();
                        if ($deleteAllStudentAttendanceRecord){
                            $deleteAllStudentAttendanceRecord->delete();
                        }
                        $insertStudentAttendance    =new StudentAttendance;
                        $insertStudentAttendance->attendance_date       =   $request->attendanceDate;
                        $insertStudentAttendance->acc_session_id        =   $this->currentSessionId;
                        $insertStudentAttendance->student_id            =   $singleElectiveSubjectStudent->id;
                        $insertStudentAttendance->attendance_status_id  =   $request->statusCode;
                        $insertStudentAttendance->subject_id            =   $request->subjectID;
                        $insertStudentAttendance->session_id            =   null;
                        $insertStudentAttendance->teacher_id            =   $user_detail->user_id;
                        $insertStudentAttendance->day_period_id         =   $request->day_period_id;
                        $insertStudentAttendance->in_time    =   Carbon::now();
                        $insertStudentAttendance->mark_thr   = "web";
                        $insertStudentAttendance->save();
                    }
                    $findStatusCode=AttendanceStatus::findOrFail($request->statusCode);
                    return response()->json([
                        'status'            =>  'success',
                        'findStatusCode'    =>  $findStatusCode->status_code,
                        'statusColor'       =>   $findStatusCode->status_color,
                    ]);

                }
            }
            else if (($request->subjectID!=0)&&($request->sessionID!=0)){
                //subject wise & session wise
                $checkSubjectType=Subject::findOrFail($request->subjectID);
                if($checkSubjectType->subject_type=="Core"){
                    //if subject == core
                    $findAllSectionStudents=AdmittedStudent::where('section_id',$request->sectionID)->get();
                    foreach ($findAllSectionStudents as $singleSectionStudents){
                        $deleteAllStudentAttendanceRecord=StudentAttendance::where([
                            ['student_id',          '=',    $singleSectionStudents->id],
                            ['subject_id',          '=',    $request->subjectID],
                            ['session_id',          '=',    $request->sessionID],
                            ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                        ])->first();
                        if ($deleteAllStudentAttendanceRecord){
                            $deleteAllStudentAttendanceRecord->delete();
                        }

                        $insertStudentAttendance    =new StudentAttendance;
                        $insertStudentAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                        $insertStudentAttendance->student_id            =   $singleSectionStudents->id;
                        $insertStudentAttendance->acc_session_id        =   $this->currentSessionId;
                        $insertStudentAttendance->attendance_status_id  =   $request->statusCode;
                        $insertStudentAttendance->subject_id            =   $request->subjectID;
                        $insertStudentAttendance->session_id            =   $request->sessionID;
                        $insertStudentAttendance->teacher_id            =   $user_detail->user_id;
                        $insertStudentAttendance->day_period_id         =   $request->day_period_id;
                        $insertStudentAttendance->in_time    =   Carbon::now();
                        $insertStudentAttendance->mark_thr   = "web";
                        $insertStudentAttendance->save();
                    }
                    $findStatusCode=AttendanceStatus::findOrFail($request->statusCode);
                    return response()->json([
                        'status'            =>  'success',
                        'findStatusCode'    =>  $findStatusCode->status_code,
                        'statusColor'       =>   $findStatusCode->status_color,
                    ]);
                }
                elseif ($checkSubjectType->subject_type=="Elective"){
                    //if subject == elective
                    $studentGroupTypeID=GroupType::where('group_type','student')->first();
                    $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                        ->where('dg.group_type_id',$studentGroupTypeID->id)
                        ->where('df.field_id','student_first_name')
                        ->select('df.id')
                        ->first();

                    $electiveSubjectStudent=DB::table('admitted_students as ads')
                        ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
                        ->where('esa.subject_id',$request->subjectID)
                        ->select('ads.id','ads.roll_no','esa.subject_id')
                        ->get();
                    foreach ($electiveSubjectStudent as $singleElectiveSubjectStudent){
                        $deleteAllStudentAttendanceRecord=StudentAttendance::where([
                            ['student_id',          '=',    $singleElectiveSubjectStudent->id],
                            ['subject_id',          '=',    $request->subjectID],
                            ['session_id',          '=',    $request->sessionID],
                            ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                        ])->first();
                        if ($deleteAllStudentAttendanceRecord){
                            $deleteAllStudentAttendanceRecord->delete();
                        }

                        $insertStudentAttendance    =new StudentAttendance;
                        $insertStudentAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                        $insertStudentAttendance->student_id            =   $singleElectiveSubjectStudent->id;
                        $insertStudentAttendance->attendance_status_id  =   $request->statusCode;
                        $insertStudentAttendance->acc_session_id        =   $this->currentSessionId;
                        $insertStudentAttendance->subject_id            =   $request->subjectID;
                        $insertStudentAttendance->session_id            =   $request->sessionID;
                        $insertStudentAttendance->teacher_id            =   $user_detail->user_id;
                        $insertStudentAttendance->day_period_id         =   $request->day_period_id;
                        $insertStudentAttendance->in_time    =   Carbon::now();
                        $insertStudentAttendance->mark_thr   = "web";
                        $insertStudentAttendance->save();
                    }
                    $findStatusCode=AttendanceStatus::findOrFail($request->statusCode);
                    return response()->json([
                        'status'            =>  'success',
                        'findStatusCode'    =>  $findStatusCode->status_code,
                        'statusColor'       =>   $findStatusCode->status_color,
                    ]);

                }
            }
            else{
                dd("other");
            }
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'    =>  "Only teacher can give attendance",
            ]);
        }
    }

    public function updateTeacherAttendance(Request $request){
        //dd($request->all());
        if (($request->subjectID==0)&&($request->sessionID==0)){
            //  day-wise
            $findAllTeachers =   Teacher::where('status','=',"active")->get();
            foreach ($findAllTeachers as $singleTeacher){
                $deleteAllTeacherAttendanceRecord   =   TeacherAttendance::where([
                    ['teacher_id',          '=',    $singleTeacher->id],
                    ['subject_id',          '=',    null],
                    ['session_id',          '=',    null],
                    ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                if ($deleteAllTeacherAttendanceRecord){
                    $deleteAllTeacherAttendanceRecord->delete();
                }

                $insertTeacherAttendance    =   new TeacherAttendance;
                $insertTeacherAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                $insertTeacherAttendance->teacher_id            =   $singleTeacher->id;
                $insertTeacherAttendance->acc_session_id = $this->currentSessionId;
                $insertTeacherAttendance->attendance_status_id  =   $request->statusCode;
                $insertTeacherAttendance->subject_id            =   null;
                $insertTeacherAttendance->session_id            =   null;
                $insertTeacherAttendance->in_time    =   Carbon::now();
                $insertTeacherAttendance->mark_thr    =   "web";
                $insertTeacherAttendance->save();
            }
            $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
            return response()->json([
                'status'            =>   'success',
                'findStatusCode'    =>   $findStatusCode->status_code,
                'statusColor'       =>   $findStatusCode->status_color,
            ]);

        }
        else if (($request->subjectID==0)&&($request->sessionID!=0)){
            // session wise not subject wise
            $findAllTeachers =   Teacher::where('status','=',"active")->get();
            foreach ($findAllTeachers as $singleTeacher){
                $deleteAllTeacherAttendanceRecord   =   TeacherAttendance::where([
                    ['teacher_id',          '=',    $singleTeacher->id],
                    ['subject_id',          '=',    null],
                    ['session_id',          '=',    $request->sessionID],
                    ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                if ($deleteAllTeacherAttendanceRecord){
                    $deleteAllTeacherAttendanceRecord->delete();
                }

                $insertTeacherAttendance    =   new TeacherAttendance;
                $insertTeacherAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                $insertTeacherAttendance->teacher_id            =   $singleTeacher->id;
                $insertTeacherAttendance->acc_session_id = $this->currentSessionId;
                $insertTeacherAttendance->attendance_status_id  =   $request->statusCode;
                $insertTeacherAttendance->subject_id            =   null;
                $insertTeacherAttendance->session_id            =   $request->sessionID;
                $insertTeacherAttendance->in_time    =   Carbon::now();
                $insertTeacherAttendance->mark_thr    =   "web";
                $insertTeacherAttendance->save();
            }
            $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
            return response()->json([
                'status'            =>   'success',
                'findStatusCode'    =>   $findStatusCode->status_code,
                'statusColor'       =>   $findStatusCode->status_color,
            ]);

        }
        else if (($request->subjectID!=0)&&($request->sessionID==0)){
            // subject wise & not session wise
            //TODO show teachers allocated to this subject
            $findAllTeachers =   DB::table('section_time_tables as stt')
                                ->join('teachers as t','t.id','=','stt.teacher_id')
                                ->where([
                                    ['stt.subject_id','=',$request->subjectID],
                                    ['t.status','=','active']
                                ])
                                ->select('*')
                                ->get();
            foreach ($findAllTeachers as $singleTeacher){
                $deleteAllTeacherAttendanceRecord   =   TeacherAttendance::where([
                    ['teacher_id',          '=',    $singleTeacher->id],
                    ['subject_id',          '=',    $request->subjectID],
                    ['session_id',          '=',    null],
                    ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                if ($deleteAllTeacherAttendanceRecord){
                    $deleteAllTeacherAttendanceRecord->delete();
                }

                $insertTeacherAttendance    =   new TeacherAttendance;
                $insertTeacherAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                $insertTeacherAttendance->teacher_id            =   $singleTeacher->id;
                $insertTeacherAttendance->acc_session_id = $this->currentSessionId;
                $insertTeacherAttendance->attendance_status_id  =   $request->statusCode;
                $insertTeacherAttendance->subject_id            =   $request->subjectID;
                $insertTeacherAttendance->session_id            =   null;
                $insertTeacherAttendance->in_time    =   Carbon::now();
                $insertTeacherAttendance->mark_thr    =   "web";
                $insertTeacherAttendance->save();
            }
            $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
            return response()->json([
                'status'            =>   'success',
                'findStatusCode'    =>   $findStatusCode->status_code,
                'statusColor'       =>   $findStatusCode->status_color,
            ]);

        }
        else if (($request->subjectID!=0)&&($request->sessionID!=0)){
            //subject wise & session wise
            //TODO show teachers allocated to this subject
            $findAllTeachers =   DB::table('section_time_tables as stt')
                ->join('teachers as t','t.id','=','stt.teacher_id')
                ->where([
                    ['stt.subject_id','=',$request->subjectID],
                    ['t.status','=','active']
                ])
                ->select('*')
                ->get();
            foreach ($findAllTeachers as $singleTeacher){
                $deleteAllTeacherAttendanceRecord   =   TeacherAttendance::where([
                    ['teacher_id',          '=',    $singleTeacher->id],
                    ['subject_id',          '=',    $request->subjectID],
                    ['session_id',          '=',    $request->sessionID],
                    ['attendance_date',     '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                ])->first();
                if ($deleteAllTeacherAttendanceRecord){
                    $deleteAllTeacherAttendanceRecord->delete();
                }

                $insertTeacherAttendance    =   new TeacherAttendance;
                $insertTeacherAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                $insertTeacherAttendance->teacher_id            =   $singleTeacher->id;
                $insertTeacherAttendance->acc_session_id = $this->currentSessionId;
                $insertTeacherAttendance->attendance_status_id  =   $request->statusCode;
                $insertTeacherAttendance->subject_id            =   $request->subjectID;
                $insertTeacherAttendance->session_id            =   $request->sessionID;
                $insertTeacherAttendance->in_time    =   Carbon::now();
                $insertTeacherAttendance->save();
            }
            $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
            return response()->json([
                'status'            =>   'success',
                'findStatusCode'    =>   $findStatusCode->status_code,
                'statusColor'       =>   $findStatusCode->status_color,
            ]);

        }
        else{
            dd("other");
        }
    }

    public function updateStaffAttendance(Request $request){
        //dd($request->all());
        $accessUser = UserTypeAccess::join('logins','logins.id','user_type_accesses.login_id')
            ->where([
                'logins.user_id' => Auth::user()->user_id
            ])->first();

        if($accessUser!==null){
            if (($request->subjectID==0)&&($request->sessionID==0)){
                //  day-wise
                $findAllStaff =   DynamicFieldUser::where([
                    ['status',   '=',   "active"],
                    ['user_type','=',   "staff"],
                    ['user_type_id','=',$accessUser->user_type_id]
                ])->get();
                // dd($findAllStaff);
                foreach ($findAllStaff as $singleStaff){
                    $deleteAllStaffAttendanceRecord   =   StaffAttendance::where([
                        ['staff_id',        '=',    $singleStaff->id],
                        ['subject_id',      '=',    null],
                        ['session_id',      '=',    null],
                        ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStaffAttendanceRecord){
                        $deleteAllStaffAttendanceRecord->delete();
                    }

                    $insertStaffAttendance    =   new StaffAttendance;
                    $insertStaffAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStaffAttendance->staff_id              =   $singleStaff->id;
                    $insertStaffAttendance->acc_session_id = $this->currentSessionId;
                    $insertStaffAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStaffAttendance->subject_id            =   null;
                    $insertStaffAttendance->session_id            =   null;
                    $insertStaffAttendance->in_time    =   Carbon::now();
                    $insertStaffAttendance->mark_thr    =   "web";
                    $insertStaffAttendance->save();
                }
                $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>   'success',
                    'findStatusCode'    =>   $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);

            }
            else if (($request->subjectID==0)&&($request->sessionID!=0)){
                // session wise not subject wise
                $findAllStaff =   DynamicFieldUser::where([
                    ['status',   '=',   "active"],
                    ['user_type','=',   "staff"],
                    ['user_type_id','=',$accessUser->user_type_id]
                ])->get();
                foreach ($findAllStaff as $singleStaff){
                    $deleteAllStaffAttendanceRecord   =   StaffAttendance::where([
                        ['staff_id',        '=',    $singleStaff->id],
                        ['subject_id',      '=',    null],
                        ['session_id',      '=',    $request->sessionID],
                        ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStaffAttendanceRecord){
                        $deleteAllStaffAttendanceRecord->delete();
                    }

                    $insertStaffAttendance    =   new StaffAttendance;
                    $insertStaffAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStaffAttendance->staff_id              =   $singleStaff->id;
                    $insertStaffAttendance->acc_session_id = $this->currentSessionId;
                    $insertStaffAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStaffAttendance->subject_id            =   null;
                    $insertStaffAttendance->session_id            =   $request->sessionID;
                    $insertStaffAttendance->in_time    =   Carbon::now();
                    $insertStaffAttendance->mark_thr    =   "web";
                    $insertStaffAttendance->save();
                }
                $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>   'success',
                    'findStatusCode'    =>   $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);
            }
            else if (($request->subjectID!=0)&&($request->sessionID==0)){
                // subject wise & not session wise
                //TODO show staff allocated to this subject
                $findAllStaff =   DynamicFieldUser::where([
                    ['status',   '=',   "active"],
                    ['user_type','=',   "staff"],
                    ['user_type_id','=',$accessUser->user_type_id]
                ])->get();
                foreach ($findAllStaff as $singleStaff){
                    $deleteAllStaffAttendanceRecord   =   StaffAttendance::where([
                        ['staff_id',        '=',    $singleStaff->id],
                        ['subject_id',      '=',    $request->subjectID],
                        ['session_id',      '=',    null],
                        ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStaffAttendanceRecord){
                        $deleteAllStaffAttendanceRecord->delete();
                    }

                    $insertStaffAttendance    =   new StaffAttendance;
                    $insertStaffAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStaffAttendance->staff_id              =   $singleStaff->id;
                    $insertStaffAttendance->acc_session_id = $this->currentSessionId;
                    $insertStaffAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStaffAttendance->subject_id            =   $request->subjectID;
                    $insertStaffAttendance->session_id            =   null;
                    $insertStaffAttendance->in_time    =   Carbon::now();
                    $insertStaffAttendance->mark_thr    =   "web";
                    $insertStaffAttendance->save();
                }
                $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>   'success',
                    'findStatusCode'    =>   $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);

            }
            else if (($request->subjectID!=0)&&($request->sessionID!=0)){
                //dd($request->all());
                // subject wise & not session wise
                //TODO show staff allocated to this subject
                $findAllStaff =   DynamicFieldUser::where([
                    ['status',   '=',   "active"],
                    ['user_type','=',   "staff"],
                    ['user_type_id','=',$accessUser->user_type_id]
                ])->get();
                foreach ($findAllStaff as $singleStaff){
                    $deleteAllStaffAttendanceRecord   =   StaffAttendance::where([
                        ['staff_id',        '=',    $singleStaff->id],
                        ['subject_id',      '=',    $request->subjectID],
                        ['session_id',      '=',    $request->subjectID],
                        ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStaffAttendanceRecord){
                        $deleteAllStaffAttendanceRecord->delete();
                    }

                    $insertStaffAttendance    =   new StaffAttendance;
                    $insertStaffAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStaffAttendance->staff_id              =   $singleStaff->id;
                    $insertStaffAttendance->acc_session_id = $this->currentSessionId;
                    $insertStaffAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStaffAttendance->subject_id            =   $request->subjectID;
                    $insertStaffAttendance->session_id            =   $request->sessionID;
                    $insertStaffAttendance->in_time    =   Carbon::now();
                    $insertStaffAttendance->mark_thr    =   "web";
                    $insertStaffAttendance->save();
                }

                $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>   'success',
                    'findStatusCode'    =>   $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);
            }
            else{
                dd("other");
            }
        }
        elseif (Auth::user()->user_type=="super_admin"){
            if (($request->subjectID==0)&&($request->sessionID==0)){
                //  day-wise
                $findAllStaff =   DynamicFieldUser::where([
                    ['status',   '=',   "active"],
                    ['user_type','=',   "staff"],
                ])->get();
                // dd($findAllStaff);
                foreach ($findAllStaff as $singleStaff){
                    $deleteAllStaffAttendanceRecord   =   StaffAttendance::where([
                        ['staff_id',        '=',    $singleStaff->id],
                        ['subject_id',      '=',    null],
                        ['session_id',      '=',    null],
                        ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStaffAttendanceRecord){
                        $deleteAllStaffAttendanceRecord->delete();
                    }

                    $insertStaffAttendance    =   new StaffAttendance;
                    $insertStaffAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStaffAttendance->staff_id              =   $singleStaff->id;
                    $insertStaffAttendance->acc_session_id = $this->currentSessionId;
                    $insertStaffAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStaffAttendance->subject_id            =   null;
                    $insertStaffAttendance->session_id            =   null;
                    $insertStaffAttendance->in_time    =   Carbon::now();
                    $insertStaffAttendance->mark_thr    =   "web";
                    $insertStaffAttendance->save();
                }
                $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>   'success',
                    'findStatusCode'    =>   $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);

            }
            else if (($request->subjectID==0)&&($request->sessionID!=0)){
                // session wise not subject wise
                $findAllStaff =   DynamicFieldUser::where([
                    ['status',   '=',   "active"],
                    ['user_type','=',   "staff"],
                ])->get();
                foreach ($findAllStaff as $singleStaff){
                    $deleteAllStaffAttendanceRecord   =   StaffAttendance::where([
                        ['staff_id',        '=',    $singleStaff->id],
                        ['subject_id',      '=',    null],
                        ['session_id',      '=',    $request->sessionID],
                        ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStaffAttendanceRecord){
                        $deleteAllStaffAttendanceRecord->delete();
                    }

                    $insertStaffAttendance    =   new StaffAttendance;
                    $insertStaffAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStaffAttendance->staff_id              =   $singleStaff->id;
                    $insertStaffAttendance->acc_session_id = $this->currentSessionId;
                    $insertStaffAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStaffAttendance->subject_id            =   null;
                    $insertStaffAttendance->session_id            =   $request->sessionID;
                    $insertStaffAttendance->in_time    =   Carbon::now();
                    $insertStaffAttendance->mark_thr    =   "web";
                    $insertStaffAttendance->save();
                }
                $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>   'success',
                    'findStatusCode'    =>   $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);
            }
            else if (($request->subjectID!=0)&&($request->sessionID==0)){
                // subject wise & not session wise
                //TODO show staff allocated to this subject
                $findAllStaff =   DynamicFieldUser::where([
                    ['status',   '=',   "active"],
                    ['user_type','=',   "staff"],
                ])->get();
                foreach ($findAllStaff as $singleStaff){
                    $deleteAllStaffAttendanceRecord   =   StaffAttendance::where([
                        ['staff_id',        '=',    $singleStaff->id],
                        ['subject_id',      '=',    $request->subjectID],
                        ['session_id',      '=',    null],
                        ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStaffAttendanceRecord){
                        $deleteAllStaffAttendanceRecord->delete();
                    }

                    $insertStaffAttendance    =   new StaffAttendance;
                    $insertStaffAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStaffAttendance->staff_id              =   $singleStaff->id;
                    $insertStaffAttendance->acc_session_id = $this->currentSessionId;
                    $insertStaffAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStaffAttendance->subject_id            =   $request->subjectID;
                    $insertStaffAttendance->session_id            =   null;
                    $insertStaffAttendance->in_time    =   Carbon::now();
                    $insertStaffAttendance->mark_thr    =   "web";
                    $insertStaffAttendance->save();
                }
                $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>   'success',
                    'findStatusCode'    =>   $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);

            }
            else if (($request->subjectID!=0)&&($request->sessionID!=0)){
                //dd($request->all());
                // subject wise & not session wise
                //TODO show staff allocated to this subject
                $findAllStaff =   DynamicFieldUser::where([
                    ['status',   '=',   "active"],
                    ['user_type','=',   "staff"],
                ])->get();
                foreach ($findAllStaff as $singleStaff){
                    $deleteAllStaffAttendanceRecord   =   StaffAttendance::where([
                        ['staff_id',        '=',    $singleStaff->id],
                        ['subject_id',      '=',    $request->subjectID],
                        ['session_id',      '=',    $request->subjectID],
                        ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ])->first();
                    if ($deleteAllStaffAttendanceRecord){
                        $deleteAllStaffAttendanceRecord->delete();
                    }

                    $insertStaffAttendance    =   new StaffAttendance;
                    $insertStaffAttendance->attendance_date       =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $insertStaffAttendance->staff_id              =   $singleStaff->id;
                    $insertStaffAttendance->acc_session_id = $this->currentSessionId;
                    $insertStaffAttendance->attendance_status_id  =   $request->statusCode;
                    $insertStaffAttendance->subject_id            =   $request->subjectID;
                    $insertStaffAttendance->session_id            =   $request->sessionID;
                    $insertStaffAttendance->in_time    =   Carbon::now();
                    $insertStaffAttendance->mark_thr    =   "web";
                    $insertStaffAttendance->save();
                }

                $findStatusCode =   AttendanceStatus::findOrFail($request->statusCode);
                return response()->json([
                    'status'            =>   'success',
                    'findStatusCode'    =>   $findStatusCode->status_code,
                    'statusColor'       =>   $findStatusCode->status_color,
                ]);
            }
            else{
                dd("other");
            }
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'    =>  "Only Access Staff can give Attendance",
            ]);
        }

    }

    //method to show all students attendance
    public function showAllStudentsAttendance(Request $request){
        //dd($request->all());
        $allClasses = MyHelper::academic('classes',$this->currentSessionId);

        $holiday    =   MyHelper::checkHoliday(Carbon::parse($request->attendanceDate)->format('Y-m-d'));

        $retrieveSubjectSectionID       =   null;
        $allClassSubjects               =   null;
        $allClassSections               =   null;
        $retrieveSectionID              =   null;
        $allDepartmentClasses           =   null;
        $selectedDepartment             =   null;
        $retrieveClassID                =   null;

        if (($request->subject==0)&&($request->attendance_session==0)){
            $retrieveSectionID          =   Section::findOrFail($request->section);
            $allClassSections           =   Section::where([
                                            'status'=>'active',
                                            'classid'=>$retrieveSectionID->classid
                                            ])
                                            ->orderBy('name','ASC')
                                            ->get();
            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    /*'departmentid'=>null*/
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses   =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  $retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
        }
        elseif(($request->subject==0)&&($request->attendance_session!=0)){
            $retrieveSectionID          =   Section::findOrFail($request->section);
            $allClassSections           =   Section::where([
                'status'    =>  'active',
                'classid'   =>  $retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',

                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>$retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
        }
        elseif (($request->subject!=0)&&($request->attendance_session==0)){
            /*$retrieveSubjectSectionID    =   Subject::findOrFail($request->subject);
            $retrieveSectionID          =   Section::findOrFail($retrieveSubjectSectionID->sectionid);*/
            $retrieveSubjectSectionID   =   Subject::findOrFail($request->subject);
            $retrieveSectionID          =   Section::findOrFail($request->section);
            $allClassSubjects  =  DB::table('subjects as sub')
                                    ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
                                    ->where([
                                        ['clsSub.class_id','=',$retrieveSectionID->classid],
                                        ['sub.status','=','active'],
                                        ['sub.deleted_at','=',null],
                                        ['clsSub.status','=','active'],
                                        ['clsSub.deleted_at','=',null],
                                        ['clsSub.acc_session_id','=',$this->currentSessionId],
                                    ])
                                    ->select('sub.id','sub.name','sub.subject_type')
                                    ->orderBy('sub.name','ASC')
                                    ->get();

            /*$allClassSections           =   Section::where([
                'status'=>'active',
                'classid'=>$retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();*/
            $allClassSections   =   MyHelper::academic("sections",$this->currentSessionId,$retrieveSectionID->classid);

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            /*if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  $retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }*/
        }
        elseif (($request->subject!=0)&&($request->attendance_session!=0)){
            /*$retrieveSubjectSectionID   =   Subject::findOrFail($request->subject);
            $retrieveSectionID          =   Section::findOrFail($retrieveSubjectSectionID->sectionid);*/
            $retrieveSubjectSectionID   =   Subject::findOrFail($request->subject);
            $retrieveSectionID          =   Section::findOrFail($request->section);

            $allClassSubjects  =  DB::table('subjects as sub')
                ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
                ->where([
                    ['clsSub.class_id','=',$retrieveSectionID->classid],
                    ['sub.status','=','active'],
                    ['sub.deleted_at','=',null],
                    ['clsSub.status','=','active'],
                    ['clsSub.deleted_at','=',null],
                    ['clsSub.acc_session_id','=',$this->currentSessionId],
                ])
                ->select('sub.id','sub.name')
                ->orderBy('sub.name','ASC')
                ->get();

            $allClassSections           =   Section::where([
                'status'=>'active',
                'classid'=>$retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();


            $allClassSections           =   Section::where([
                'status'=>'active',
                'classid'=>$retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    /*'departmentid'=>null*/
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>$retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
        }
        else{
            dd("other");
        }
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"student")->get();

        $allDept                    =   Department::orderBy('name', 'asc')->get();
        $allSessions                =   ManageSession::where("type",'=',"student")->get();

        //dd($request->attendanceDate);
        $attendanceDate =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
//        dd($attendanceDate);

        $status_new =   [];
        $student_all_details   =   [];

        foreach ($findAllAttendanceStatus as $sKey => $sta) {
            $student_attendance = AdmittedStudent::join('student_attendances', 'student_attendances.student_id', 'admitted_students.id')
                ->where([
                    'student_attendances.attendance_status_id' => $sta->id,
                    'student_attendances.attendance_date' => $attendanceDate,
                    'admitted_students.section_id' => $request->section
                ])->get(['section_id', 'student_id', 'attendance_date','in_time','out_time']);
            $student_attendance_count = AdmittedStudent::join('student_attendances', 'student_attendances.student_id', 'admitted_students.id')
                ->where([
                    'student_attendances.attendance_status_id' => $sta->id,
                    'student_attendances.attendance_date' => $attendanceDate,
                    'admitted_students.section_id' => $request->section
                ])->count();

//dd($student_count);
            foreach ($student_attendance as $key_att => $att) {
                //stuntent name
                // dd($att->student_id);
                $student_name = MyHelper::singleUserDetail($att->student_id, 'student');
//dd($student_name);
                $student_attendance[$key_att]->name = $student_name['std_full_name'];
                $student_attendance[$key_att]->unique_id = $student_name['id_no'];
                $student_attendance[$key_att]->sec = $request->section;
            }
            //  dd($student_attendance);
            $status_new [] = (object)[
                'status_name' => $sta->status_name,
                'status_code' => $sta->status_code,
                'status_color' => $sta->status_color,
                'students' => $student_attendance,
                'student_attendance_count' => $student_attendance_count,
                'section' => $request->section,
            ];
        }

        $student_all_details[] =   $status_new;
//dd($student_all_details);


        /*$holiday    =   false;
        if (Holiday::where('date',$attendanceDate)->exists()){
            $holiday    =   true;
        }*/
        if (($request->subject==0)&&($request->attendance_session==0)){
            /*$studentGroupTypeID=GroupType::where('group_type','student')->first();
            $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName=DB::table('academic_student_sessions as ass')
                ->join('admitted_students as ads','ass.id','=','ads.session_id')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->where([
                    'ads.section_id'    =>  $request->section,
                    'ass.session_id'    =>  $this->currentSessionId
                ])
                ->select('si.student_id','si.value','ads.roll_no')
                ->get();
            foreach ($studentFirstName as $key=>$fN){
                $check_active   =   MyHelper::retrieveUserStatus("student",$fN->student_id);
                if ($check_active) {
                    if ($check_active->status !== "active") {
                        unset($studentFirstName[$key]);
                    }
                }
                else{
                    unset($studentFirstName[$key]);
                }
            }

            $studentLastNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_last_name')
                ->select('df.id')
                ->first();

            $studentLastName=DB::table('academic_student_sessions as ass')
                ->join('admitted_students as ads','ass.id','=','ads.session_id')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentLastNameDFid->id)
                ->where('ads.section_id',$request->section)
                ->select('si.student_id','si.value')
                ->get();*/

            $studentList = $students = MyHelper::allUsers('students', $this->currentSessionId, null, $request->section,null,'active');

            $names = array();

            foreach ($studentList['details'] as  $key_val=>$val)
            {
                $names[$key_val] = $val['roll_number'];
            }
            array_multisort($names, SORT_ASC, $studentList['details']);

         //   dd($studentList);
            //join student attendance with status

            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',null],['sa.session_id','=',null],['sa.attendance_date','=',$attendanceDate],['sa.deleted_at','=',null],['as.deleted_at','=',null]])
                ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                ->get();

          //  dd($Present_Status);
            $allDept = Department::orderBy('name', 'asc')->get();
            if ($request->department!=0){
                $deptName=Department::findOrFail($request->department);
                $deptName=$deptName->name;
            }
            else{
                $deptName="No Department";
            }

            $className=Clas::findOrFail($retrieveSectionID->classid);
            $className=$className->name;
            $sectionName=Section::findOrFail($request->section);
            $sectionName=$sectionName->name;
            $section_teacher    =   Clas::join('sections','classes.id','=','sections.classid')
                ->join('session_sections as ss','sections.id','=','ss.section_id')
                ->where([
                    'acc_session_id'=>  $this->currentSessionId,
                    'ss.section_teacher'    =>  Auth::id()
                ])
                ->get(['sections.id','sections.code as name','classes.code as cls_code']);
//            $allClassSections   =   $section_teacher;
         //   dd($holiday);
            /* return view('attendance.attendance-manage',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                'studentFirstName'          =>  $studentFirstName,
                'studentLastName'           =>  $studentLastName,
                'allStudentsAttendance'     =>  $allStudentsAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allClassSubjects'=>$allClassSubjects,'allClassSections'=>$allClassSections,'allDepartmentClasses'=>$allDepartmentClasses,
                'retrieveClassID'=>$retrieveClassID,'SectionID'=>$request->section,'subID'=>$request->subject,
                'show'=>1,'allClasses'=>$allClasses
            ]); */
            return view('attendance.attendance-manage_new',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                /*'studentFirstName'          =>  $studentFirstName,
                'studentLastName'           =>  $studentLastName,*/
                'allStudentsAttendance'     =>  $allStudentsAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allClassSubjects'=>$allClassSubjects,'allClassSections'=>$allClassSections,'allDepartmentClasses'=>$allDepartmentClasses,
                'retrieveClassID'=>$retrieveClassID,'SectionID'=>$request->section,'subID'=>$request->subject,
                'show'=>1,'allClasses'=>$allClasses,
                'holiday'   =>  $holiday,
                'unique_id' =>  $request->unique_id,
                'studentList' =>  $studentList,
                'student_all_details' => $student_all_details
            ]);
        }
        elseif(($request->subject==0)&&($request->attendance_session!=0)){
          /*  $studentGroupTypeID=GroupType::where('group_type','student')->first();
            $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->where('ads.section_id',$request->section)
                ->select('si.student_id','si.value','ads.roll_no')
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

            $studentList = $students = MyHelper::allUsers('students', $this->currentSessionId, null, $request->section,null,'active');

            $names = array();

            foreach ($studentList['details'] as  $key_val=>$val)
            {
                $names[$key_val] = $val['roll_number'];
            }
            array_multisort($names, SORT_ASC, $studentList['details']);

            //join student attendance with status

            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',null],['sa.session_id','=',$request->attendance_session],['sa.attendance_date','=',$attendanceDate]])
                ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                ->get();

            $allDept = Department::orderBy('name', 'asc')->get();
            if ($request->department!=0){
                $deptName=Department::findOrFail($request->department);
                $deptName=$deptName->name;
            }
            else{
                $deptName="No Department";
            }
            $className=Clas::findOrFail($request->clas);
            $className=$className->name;
            $sectionName=Section::findOrFail($request->section);
            $sectionName=$sectionName->name;
            $sessionName=ManageSession::findOrFail($request->attendance_session);
            $sessionName=$sessionName->session_name;

            /* return view('attendance.attendance-manage',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                'studentFirstName'          =>  $studentFirstName,
                'studentLastName'           =>  $studentLastName,
                'allStudentsAttendance'     =>  $allStudentsAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  $sessionName,
                'subjectName'               =>  null,
                'allClassSubjects'=>$allClassSubjects,'allClassSections'=>$allClassSections,'allDepartmentClasses'=>$allDepartmentClasses,
                'retrieveClassID'=>$retrieveClassID,'SectionID'=>$request->section,'subID'=>$request->subject,
                'show'                      =>  1,'sessionName'=>$request->attendance_session,'allClasses'=>$allClasses
            ]); */
            return view('attendance.attendance-manage_new',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                /*'studentFirstName'          =>  $studentFirstName,
                'studentLastName'           =>  $studentLastName,*/
                'allStudentsAttendance'     =>  $allStudentsAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  $sessionName,
                'subjectName'               =>  null,
                'allClassSubjects'=>$allClassSubjects,'allClassSections'=>$allClassSections,'allDepartmentClasses'=>$allDepartmentClasses,
                'retrieveClassID'=>$retrieveClassID,'SectionID'=>$request->section,'subID'=>$request->subject,
                'show'                      =>  1,'allClasses'=>$allClasses,
                'holiday'   =>  $holiday,
                'unique_id' =>  $request->unique_id,
                'studentList' =>  $studentList,
                'student_all_details' => $student_all_details
            ]);
        }
        elseif (($request->subject!=0)&&($request->attendance_session==0)){
            $checkSubject   =   Subject::findOrFail($request->subject);
           // dd($checkSubject);
            if ($checkSubject->subject_type=="Core"){
                //subject==core
               /* $studentGroupTypeID =   GroupType::where('group_type','student')->first();
                $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_first_name')
                    ->select('df.id')
                    ->first();

                $studentFirstName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where('dynamic_field_id',$studentFirstNameDFid->id)
                    ->where('ads.section_id',$request->section)
                    ->select('si.student_id','si.value','ads.roll_no')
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

                $studentList = $students = MyHelper::allUsers('students', $this->currentSessionId, null, $request->section,null,'active');

                $names = array();

                foreach ($studentList['details'] as  $key_val=>$val)
                {
                    $names[$key_val] = $val['roll_number'];
                }
                array_multisort($names, SORT_ASC, $studentList['details']);

                $allStudentsAttendance=DB::table('student_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                    ->where([['sa.subject_id','=',$request->subject],['sa.session_id','=',null],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                    ->get();

                /*$allDept = Department::orderBy('name', 'asc')->get();
                if ($request->department!=0){
                    $deptName=Department::findOrFail($request->department);
                    $deptName=$deptName->name;
                }
                else{
                    $deptName="No Department";
                }
                $className=Clas::findOrFail($request->clas);
                $className=$className->name;
                $sectionName=Section::findOrFail($request->section);
                $sectionName=$sectionName->name;
                $subjectName=Subject::findOrFail($request->subject);
                $subjectName=$subjectName->name;*/

                /* return view('attendance.attendance-manage',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    'studentFirstName'          =>  $studentFirstName,
                    'studentLastName'           =>  $studentLastName,
                    'allStudentsAttendance'     =>  $allStudentsAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    //'subjectName'               =>  $subjectName,
                    'allClassSubjects'          =>  $allClassSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses
                ]); */
//                dd($allClassSubjects);
                return view('attendance.attendance-manage_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    /*'studentFirstName'          =>  $studentFirstName,
                    'studentLastName'           =>  $studentLastName,*/
                    'allStudentsAttendance'     =>  $allStudentsAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    //'subjectName'               =>  $subjectName,
                    'allClassSubjects'          =>  $allClassSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'holiday'   =>  $holiday,
                    'unique_id' =>  $request->unique_id,
                    'studentList' =>  $studentList,
                    'student_all_details' => $student_all_details
                ]);
            }
            elseif ($checkSubject->subject_type=="Elective"){
               /* $studentGroupTypeID=GroupType::where('group_type','student')->first();
                $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where([
                        'dg.group_type_id'  =>  $studentGroupTypeID->id,
                        'df.field_id'       =>  'student_first_name'
                    ])
                    ->select('df.id')
                    ->first();

                $studentFirstName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
                    ->where([
                        'dynamic_field_id'  =>  $studentFirstNameDFid->id,
                        'esa.subject_id'        =>  $request->subject,
                        'esa.section_id'        =>  $request->section,
                        'esa.acc_session_id'        =>  $this->currentSessionId,
                    ])
                    ->select('si.student_id','si.value','ads.roll_no')
                    ->get();

                $studentLastNameDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where([
                        'dg.group_type_id'  =>  $studentGroupTypeID->id,
                        'df.field_id'       =>  'student_last_name'
                    ])
                    ->select('df.id')
                    ->first();

                $studentLastName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
                    ->where([
                        'dynamic_field_id'  =>  $studentLastNameDFid->id,
                        'esa.subject_id'        =>  $request->subject,
                        'esa.section_id'        =>  $request->section,
                        'esa.acc_session_id'        =>  $this->currentSessionId,
                    ])
                    ->select('si.student_id','si.value')
                    ->get();*/

                $studentList = $students = MyHelper::allUsers('students', $this->currentSessionId, null, $request->section,null,'active');

                $names = array();

                foreach ($studentList['details'] as  $key_val=>$val)
                {
                    $names[$key_val] = $val['roll_number'];
                }
                array_multisort($names, SORT_ASC, $studentList['details']);

                $allStudentsAttendance=DB::table('student_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                    ->where([
                        'sa.subject_id'         =>  $request->subject,
                        'sa.session_id'         =>  null,
                        'sa.attendance_date'    =>  $attendanceDate
                    ])
                    ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                    ->get();

                /*$allDept = Department::orderBy('name', 'asc')->get();
                if ($request->department!=0){
                    $deptName=Department::findOrFail($request->department);
                    $deptName=$deptName->name;
                }
                else{
                    $deptName="No Department";
                }
                $className=Clas::findOrFail($request->clas);
                $className=$className->name;
                $sectionName=Section::findOrFail($request->section);
                $sectionName=$sectionName->name;
                $subjectName=Subject::findOrFail($request->subject);
                $subjectName=$subjectName->name;*/

               /* return view('attendance.attendance-manage',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    'studentFirstName'          =>  $studentFirstName,
                    'studentLastName'           =>  $studentLastName,
                    'allStudentsAttendance'     =>  $allStudentsAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    //'subjectName'               =>  $subjectName,
                    'allClassSubjects'          =>  $allClassSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses
                ]); */
                return view('attendance.attendance-manage_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    /*'studentFirstName'          =>  $studentFirstName,
                    'studentLastName'           =>  $studentLastName,*/
                    'allStudentsAttendance'     =>  $allStudentsAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    //'subjectName'               =>  $subjectName,
                    'allClassSubjects'          =>  $allClassSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'holiday'   =>  $holiday,
                    'unique_id' =>  $request->unique_id,
                    'studentList' =>  $studentList,
                    'student_all_details' => $student_all_details
                ]);
            }
        }
        elseif (($request->subject!=0)&&($request->attendance_session!=0)){
            $checkSubject=Subject::findOrFail($request->subject);
            if ($checkSubject->subject_type=="Core"){
                //session & subject==core
                //dd($request->all());
                /*$studentGroupTypeID=GroupType::where('group_type','student')->first();
                $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_first_name')
                    ->select('df.id')
                    ->first();

                $studentFirstName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where('dynamic_field_id',$studentFirstNameDFid->id)
                    ->where('ads.section_id',$request->section)
                    ->select('si.student_id','si.value','ads.roll_no')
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

                $studentList = $students = MyHelper::allUsers('students', $this->currentSessionId, null, $request->section,null,'active');

                $names = array();

                foreach ($studentList['details'] as  $key_val=>$val)
                {
                    $names[$key_val] = $val['roll_number'];
                }
                array_multisort($names, SORT_ASC, $studentList['details']);

                //join student attendance with status

                $allStudentsAttendance=DB::table('student_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                    ->where([['sa.subject_id','=',$request->subject],['sa.session_id','=',$request->attendance_session],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                    ->get();

                $allDept = Department::orderBy('name', 'asc')->get();
                if ($request->department!=0){
                    $deptName=Department::findOrFail($request->department);
                    $deptName=$deptName->name;
                }
                else{
                    $deptName="No Department";
                }
                $className=Clas::findOrFail($request->clas);
                $className=$className->name;
                $sectionName=Section::findOrFail($request->section);
                $sectionName=$sectionName->name;
                $sessionName=ManageSession::findOrFail($request->attendance_session);
                $sessionName=$sessionName->session_name;
                $subjectName=Subject::findOrFail($request->subject);
                $subjectName=$subjectName->name;

              /*  return view('attendance.attendance-manage',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    'studentFirstName'          =>  $studentFirstName,
                    'studentLastName'           =>  $studentLastName,
                    'allStudentsAttendance'     =>  $allStudentsAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  $sessionName,
                    'subjectName'               =>  $subjectName,
                    'allClassSubjects'          =>  $allClassSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses
                ]); */
                return view('attendance.attendance-manage_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                   /* 'studentFirstName'          =>  $studentFirstName,
                    'studentLastName'           =>  $studentLastName,*/
                    'allStudentsAttendance'     =>  $allStudentsAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  $sessionName,
                    'subjectName'               =>  $subjectName,
                    'allClassSubjects'          =>  $allClassSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'holiday'   =>  $holiday,
                    'unique_id' =>  $request->unique_id,
                    'studentList' =>  $studentList,
                    'student_all_details' => $student_all_details
                ]);
            }
            elseif ($checkSubject->subject_type=="Elective"){
               /* $studentGroupTypeID=GroupType::where('group_type','student')->first();
                $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_first_name')
                    ->select('df.id')
                    ->first();

                $studentFirstName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
                    ->where('dynamic_field_id',$studentFirstNameDFid->id)
                    ->where('subject_id',$request->subject)
                    ->select('si.student_id','si.value','ads.roll_no')
                    ->get();

                $studentLastNameDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_last_name')
                    ->select('df.id')
                    ->first();

                $studentLastName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
                    ->where('dynamic_field_id',$studentLastNameDFid->id)
                    ->where('subject_id',$request->subject)
                    ->select('si.student_id','si.value')
                    ->get();*/

                $studentList = $students = MyHelper::allUsers('students', $this->currentSessionId, null, $request->section,null,'active');

                $names = array();

                foreach ($studentList['details'] as  $key_val=>$val)
                {
                    $names[$key_val] = $val['roll_number'];
                }
                array_multisort($names, SORT_ASC, $studentList['details']);

                $allStudentsAttendance=DB::table('student_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                    ->where([['sa.subject_id','=',$request->subject],['sa.session_id','=',$request->attendance_session],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                    ->get();

                $allDept = Department::orderBy('name', 'asc')->get();
                if ($request->department!=0){
                    $deptName=Department::findOrFail($request->department);
                    $deptName=$deptName->name;
                }
                else{
                    $deptName="No Department";
                }
                $className=Clas::findOrFail($request->clas);
                $className=$className->name;
                $sectionName=Section::findOrFail($request->section);
                $sectionName=$sectionName->name;
                $subjectName=Subject::findOrFail($request->subject);
                $subjectName=$subjectName->name;
                $sessionName=ManageSession::findOrFail($request->attendance_session);
                $sessionName=$sessionName->session_name;


               /* return view('attendance.attendance-manage',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    'studentFirstName'          =>  $studentFirstName,
                    'studentLastName'           =>  $studentLastName,
                    'allStudentsAttendance'     =>  $allStudentsAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  $sessionName,
                    'subjectName'               =>  $subjectName,
                    '$allClassSubjects'        =>  $allClassSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses
                ]); */
                return view('attendance.attendance-manage_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    /*'studentFirstName'          =>  $studentFirstName,
                    'studentLastName'           =>  $studentLastName,*/
                    'allStudentsAttendance'     =>  $allStudentsAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  $sessionName,
                    'subjectName'               =>  $subjectName,
                    '$allClassSubjects'        =>  $allClassSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'holiday'   =>  $holiday,
                    'unique_id' =>  $request->unique_id,
                    'studentList' =>  $studentList,
                    'student_all_details' => $student_all_details
                ]);
            }
            //session & subject==elective
        }
    }

    //showAllTeachersAttendance
    public function showAllTeachersAttendance(Request $request){
        //dd($request->all());
        $allClasses = MyHelper::academic('classes',$this->currentSessionId);

        $retrieveSubjectSectionID       =   null;
        $allSectionSubjects             =   null;
        $allClassSections               =   null;
        $retrieveSectionID              =   null;
        $allDepartmentClasses           =   null;
        $selectedDepartment             =   null;
        $retrieveClassID                =   null;

        if (($request->subject==0)&&($request->attendance_session==0)){
            /*$retrieveSectionID          =   Section::findOrFail($request->section);
            $allClassSections           =   Section::where([
                'status'    =>  'active',
                'classid'   =>  $retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses   =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  $retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }*/
        }
        elseif(($request->subject==0)&&($request->attendance_session!=0)){
            /*dd('aa');
            $retrieveSectionID          =   Section::findOrFail($request->section);
            $allClassSections           =   Section::where([
                'status'    =>  'active',
                'classid'   =>  $retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>$retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }*/
        }
        elseif (($request->subject!=0)&&($request->attendance_session==0)){
            $retrieveSubjectSectionID    =   Subject::findOrFail($request->subject);
            $retrieveSectionID          =   Section::findOrFail($request->section);
            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);

            $allSectionSubjects          =   MyHelper::academic('subjects',$this->currentSessionId,$retrieveClassID->id);

            $allClassSections           =   Section::where([
                'status'=>'active',
                'classid'=>$retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            /*if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  $retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }*/
        }
        elseif (($request->subject!=0)&&($request->attendance_session!=0)){
//            dd($request->all());
            $retrieveSectionID          =   Section::findOrFail($request->section);
            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            $retrieveSubjectSectionID    =   Subject::findOrFail($request->subject);
            $allSectionSubjects          =   MyHelper::academic('subjects',$this->currentSessionId,$retrieveClassID->id);
//            dd($allSectionSubjects,(int)$request->subject);

            $allClassSections           =   Section::where([
                'status'=>'active',
                'classid'=>$retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();


            /*if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>$retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }*/
        }
        else{
            dd("other");
        }

        $findManageAttendance       =   ManageAttendance::where("type",'=',"teacher")->first();
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"teacher")->get();

        $allDept                    =   Department::orderBy('name', 'asc')->get();
        $allSessions                =   ManageSession::where("type",'=',"teacher")->get();

        //dd($request->attendanceDate);
        $attendanceDate     =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
        //dd($request->attendanceDate);

        $status_new =   [];
        $teacher_all_details   =   [];

        foreach ($findAllAttendanceStatus as $sKey => $sta) {
            $findAllAttendanceStatus->status   =   $sta;
            $teacher_attendance = Teacher::join('teacher_attendances', 'teacher_attendances.teacher_id', 'teachers.id')
                ->where([
                    'teacher_attendances.attendance_status_id' => $sta->id,
                    'teacher_attendances.attendance_date' => $attendanceDate,
                ])->get(['teacher_attendances.teacher_id', 'teacher_attendances.attendance_date','teacher_attendances.in_time','teacher_attendances.out_time']);

            $teacher_attendance_count = Teacher::join('teacher_attendances', 'teacher_attendances.teacher_id', 'teachers.id')
                ->where([
                    'teacher_attendances.attendance_status_id' => $sta->id,
                    'teacher_attendances.attendance_date' => $attendanceDate,
                ])->count();
            //    dd($teacher_attendance);
            foreach ($teacher_attendance as $key_att => $att) {
                $teacher_name = MyHelper::singleUserDetail($att->teacher_id, 'teacher');
                $teacher_attendance[$key_att]->name = $teacher_name['tea_full_name'];
                $teacher_attendance[$key_att]->unique_id = $teacher_name['id_no'];
            }
            $status_new [] = (object)[
                'status_code' => $sta->status_code,
                'status_color' => $sta->status_color,
                'status_name' => $sta->status_name,
                'teachers_count' => $teacher_attendance_count,
            ];
        }

        $teacher_all_details[] =   $status_new;
//dd($teacher_all_details);

        if (($request->subject==0)&&($request->attendance_session==0)){

            /*$teacherGroupTypeID     =   GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();

            $teacherFirstName       =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'dynamic_field_id'  =>  $teacherFirstNameDFid->id,
                    't.deleted_at'  =>  null
                ])
                ->select('ti.teacher_id','ti.value')
                ->get();

            $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();

            $teacherLastName        =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'dynamic_field_id'  =>  $teacherLastNameDFid->id,
                    't.deleted_at'  =>  null
                ])
                ->select('ti.teacher_id','ti.value')
                ->get();*/

            $AllTeachers = MyHelper::allUsers('teachers',$this->currentSessionId, null, $request->section,null,'active');

            //join student attendance with status

            $allTeachersAttendance  =   DB::table('teacher_attendances as ta')
                ->join('attendance_statuses as as','ta.attendance_status_id','as.id')
                ->where([
                    ['ta.subject_id','=',null],
                    ['ta.session_id','=',null],
                    ['ta.deleted_at','=',null],
                    ['ta.attendance_date','=',$attendanceDate]
                ])
                ->select('ta.attendance_status_id','ta.mark_thr','as.status_code','as.status_color','ta.teacher_id','ta.in_time','ta.out_time','ta.created_at')
                ->get();

            if (!(($request->subject==0)&&($request->attendance_session==0))){
                $allDept = Department::orderBy('name', 'asc')->get();
                if ($request->department!=0){
                    $deptName   =   Department::findOrFail($request->department);
                    $deptName   =   $deptName->name;
                }
                else{
                    $deptName   =   "No Department";
                }
                $className      =   Clas::findOrFail($request->clas);
                $className      =   $className->name;
                $sectionName    =   Section::findOrFail($request->section);
                $sectionName    =   $sectionName->name;
            }
      //      dd($AllTeachers);

         /*   return view('attendance.attendance-manage-teacher',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                'teacherFirstName'          =>  $teacherFirstName,
                'teacherLastName'           =>  $teacherLastName,
                'allTeachersAttendance'     =>  $allTeachersAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allSectionSubjects'        =>  $allSectionSubjects,
                'allClassSections'          =>  $allClassSections,
                'allDepartmentClasses'      =>  $allDepartmentClasses,
                'retrieveClassID'           =>  $retrieveClassID,
                'SectionID'                 =>  $request->section,
                'subID'                     =>  $request->subject,
                'show'                      =>  1,
                'allClasses'                =>  $allClasses
            ]);  */
            return view('attendance.attendance-manage-teacher_new',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
               /* 'teacherFirstName'          =>  $teacherFirstName,
                'teacherLastName'           =>  $teacherLastName,*/
                'allTeachersAttendance'     =>  $allTeachersAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allSectionSubjects'        =>  $allSectionSubjects,
                'allClassSections'          =>  $allClassSections,
                'allDepartmentClasses'      =>  $allDepartmentClasses,
                'retrieveClassID'           =>  $retrieveClassID,
                'SectionID'                 =>  $request->section,
                'subID'                     =>  $request->subject,
                'show'                      =>  1,
                'allClasses'                =>  $allClasses,
                'teacher_all_details'       => $teacher_all_details,
                'AllTeachers'       => $AllTeachers,
            ]);

        }
        elseif(($request->subject==0)&&($request->attendance_session!=0)){
            //dd('bb');
          /*  $teacherGroupTypeID     =   GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();

            $teacherFirstName       =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherFirstNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();

            $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();

            $teacherLastName        =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherLastNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();*/
            $AllTeachers = MyHelper::allUsers('teachers',$this->currentSessionId, null, $request->section,null,'active');

            //join student attendance with status

            $allTeachersAttendance  =   DB::table('teacher_attendances as ta')
                ->join('attendance_statuses as as','ta.attendance_status_id','as.id')
                ->where([['ta.subject_id','=',null],['ta.session_id','=',$request->attendance_session],['ta.deleted_at','=',null],['ta.attendance_date','=',$attendanceDate]])
                ->select('ta.attendance_status_id','ta.mark_thr','as.status_code','as.status_color','ta.teacher_id','ta.in_time','ta.out_time','ta.created_at')
                ->get();

            /*if (!(($request->subject==0)&&($request->attendance_session!=0))){
                $allDept = Department::orderBy('name', 'asc')->get();
                if ($request->department!=0){
                    $deptName   =   Department::findOrFail($request->department);
                    $deptName   =   $deptName->name;
                }
                else{
                    $deptName   =   "No Department";
                }
                $className      =   Clas::findOrFail($request->clas);
                $className      =   $className->name;
                $sectionName    =   Section::findOrFail($request->section);
                $sectionName    =   $sectionName->name;
            }*/

         /*   return view('attendance.attendance-manage-teacher',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                'teacherFirstName'          =>  $teacherFirstName,
                'teacherLastName'           =>  $teacherLastName,
                'allTeachersAttendance'     =>  $allTeachersAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allSectionSubjects'        =>  $allSectionSubjects,
                'allClassSections'          =>  $allClassSections,
                'allDepartmentClasses'      =>  $allDepartmentClasses,
                'retrieveClassID'           =>  $retrieveClassID,
                'SectionID'                 =>  $request->section,
                'subID'                     =>  $request->subject,
                'show'                      =>  1,
                'allClasses'                =>  $allClasses
            ]);  */

            return view('attendance.attendance-manage-teacher_new',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                /*'teacherFirstName'          =>  $teacherFirstName,
                'teacherLastName'           =>  $teacherLastName,*/
                'allTeachersAttendance'     =>  $allTeachersAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allSectionSubjects'        =>  $allSectionSubjects,
                'allClassSections'          =>  $allClassSections,
                'allDepartmentClasses'      =>  $allDepartmentClasses,
                'retrieveClassID'           =>  $retrieveClassID,
                'SectionID'                 =>  $request->section,
                'subID'                     =>  $request->subject,
                'show'                      =>  1,
                'allClasses'                =>  $allClasses,
                'teacher_all_details'       => $teacher_all_details,
                'AllTeachers'       => $AllTeachers,
            ]);
        }
        elseif (($request->subject!=0)&&($request->attendance_session==0)){
          /*  $teacherGroupTypeID     =   GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();

            $teacherFirstName       =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherFirstNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();

            $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();

            $teacherLastName        =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherLastNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();*/
            $AllTeachers = MyHelper::allUsers('teachers',$this->currentSessionId, null, $request->section,null,'active');
            //Todo class schedule needs to be integrated
            $allTeachersAttendance  =   DB::table('teachers as t')
                ->join('teacher_attendances as ta','ta.teacher_id','=','t.id')
                //->join('section_time_tables as stt','stt.teacher_id','=','t.id')
                ->join('attendance_statuses as as','ta.attendance_status_id','=','as.id')
                ->where([
                    ['ta.subject_id','=',$request->subject],
                    ['ta.session_id','=',null],
                    ['ta.attendance_date','=',$attendanceDate],
                    ['ta.deleted_at','=',null],
                ])
                ->select('*')
                //->select('ta.attendance_status_id','as.status_code','as.status_color','ta.teacher_id')
                ->get();

            /*$findAllTeachers =   DB::table('section_time_tables as stt')
                ->join('teachers as t','t.id','=','stt.teacher_id')
                ->where([
                    ['stt.subject_id','=',$request->subject],
                    ['t.status','=','active']
                ])
                ->select('*')
                ->get();*/
            //dd($allTeachersAttendance);
         /*   return view('attendance.attendance-manage-teacher',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                'teacherFirstName'          =>  $teacherFirstName,
                'teacherLastName'           =>  $teacherLastName,
                'allTeachersAttendance'     =>  $allTeachersAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allSectionSubjects'        =>  $allSectionSubjects,
                'allClassSections'          =>  $allClassSections,
                'allDepartmentClasses'      =>  $allDepartmentClasses,
                'retrieveClassID'           =>  $retrieveClassID,
                'SectionID'                 =>  $request->section,
                'subID'                     =>  $request->subject,
                'show'                      =>  1,
                'allClasses'                =>  $allClasses
            ]);  */

            return view('attendance.attendance-manage-teacher_new',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                /*'teacherFirstName'          =>  $teacherFirstName,
                'teacherLastName'           =>  $teacherLastName,*/
                'allTeachersAttendance'     =>  $allTeachersAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allSectionSubjects'        =>  $allSectionSubjects,
                'allClassSections'          =>  $allClassSections,
                'allDepartmentClasses'      =>  $allDepartmentClasses,
                'retrieveClassID'           =>  $retrieveClassID,
                'SectionID'                 =>  $request->section,
                'subID'                     =>  $request->subject,
                'show'                      =>  1,
                'allClasses'                =>  $allClasses,
                'teacher_all_details'       => $teacher_all_details,
                'AllTeachers'       => $AllTeachers,
            ]);
        }
        elseif (($request->subject!=0)&&($request->attendance_session!=0)){
           /* $teacherGroupTypeID     =   GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();

            $teacherFirstName       =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherFirstNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();

            $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();

            $teacherLastName        =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherLastNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();*/
            $AllTeachers = MyHelper::allUsers('teachers',$this->currentSessionId, null, $request->section,null,'active');
            //Todo class schedule need to be integrated
            $allTeachersAttendance  =   DB::table('teachers as t')
                ->join('teacher_attendances as ta','ta.teacher_id','=','t.id')
                //->join('section_time_tables as stt','stt.teacher_id','=','t.id')
                ->join('attendance_statuses as as','ta.attendance_status_id','=','as.id')
                ->where([
                    ['ta.subject_id','=',$request->subject],
                    ['ta.session_id','=',$request->attendance_session],
                    ['ta.attendance_date','=',$attendanceDate],
                    ['ta.deleted_at','=',null],
                ])
                ->select('*')
                //->select('ta.attendance_status_id','as.status_code','as.status_color','ta.teacher_id')
                ->get();

         /*   return view('attendance.attendance-manage-teacher',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                'teacherFirstName'          =>  $teacherFirstName,
                'teacherLastName'           =>  $teacherLastName,
                'allTeachersAttendance'     =>  $allTeachersAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allSectionSubjects'        =>  $allSectionSubjects,
                'allClassSections'          =>  $allClassSections,
                'allDepartmentClasses'      =>  $allDepartmentClasses,
                'retrieveClassID'           =>  $retrieveClassID,
                'SectionID'                 =>  $request->section,
                'subID'                     =>  $request->subject,
                'show'                      =>  1,
                'allClasses'                =>  $allClasses
            ]);  */

            return view('attendance.attendance-manage-teacher_new',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                /*'teacherFirstName'          =>  $teacherFirstName,
                'teacherLastName'           =>  $teacherLastName,*/
                'allTeachersAttendance'     =>  $allTeachersAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $request->section,
                'subjectID'                 =>  $request->subject,
                'sessionID'                 =>  $request->attendance_session,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allSectionSubjects'        =>  $allSectionSubjects,
                'allClassSections'          =>  $allClassSections,
                'allDepartmentClasses'      =>  $allDepartmentClasses,
                'retrieveClassID'           =>  $retrieveClassID,
                'SectionID'                 =>  $request->section,
                'subID'                     =>  (int)$request->subject,
                'show'                      =>  1,
                'allClasses'                =>  $allClasses,
                'teacher_all_details'       => $teacher_all_details,
                'AllTeachers'       => $AllTeachers,
            ]);
        }
        else{
            dd("other");
        }
    }

    //showAllStaffAttendance
    public function showAllStaffAttendance(Request $request){
        //dd($request->all());
        $allClasses = MyHelper::academic('classes',$this->currentSessionId);

        $retrieveSubjectSectionID       =   null;
        $allSectionSubjects             =   null;
        $allClassSections               =   null;
        $retrieveSectionID              =   null;
        $allDepartmentClasses           =   null;
        $selectedDepartment             =   null;
        $retrieveClassID                =   null;

        if (($request->subject==0)&&($request->attendance_session==0)){
            /*$retrieveSectionID          =   Section::findOrFail($request->section);
            $allClassSections           =   Section::where([
                'status'    =>  'active',
                'classid'   =>  $retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses   =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  $retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }*/
        }
        elseif(($request->subject==0)&&($request->attendance_session!=0)){
            /*dd('aa');
            $retrieveSectionID          =   Section::findOrFail($request->section);
            $allClassSections           =   Section::where([
                'status'    =>  'active',
                'classid'   =>  $retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>$retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }*/
        }
        elseif (($request->subject!=0)&&($request->attendance_session==0)){
            $retrieveSubjectSectionID    =   Subject::findOrFail($request->subject);
            $allSectionSubjects          =   Subject::where([
                'status'=>'active',
                'sectionid'=>$retrieveSubjectSectionID->sectionid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveSectionID          =   Section::findOrFail($retrieveSubjectSectionID->sectionid);
            $allClassSections           =   Section::where([
                'status'=>'active',
                'classid'=>$retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'=>'active',
                    'departmentid'=>null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  $retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
        }
        elseif (($request->subject!=0)&&($request->attendance_session!=0)){
            $retrieveSubjectSectionID    =   Subject::findOrFail($request->subject);
            $allSectionSubjects          =   Subject::where([
                'status'    =>  'active',
                'sectionid' =>  $retrieveSubjectSectionID->sectionid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveSectionID          =   Section::findOrFail($retrieveSubjectSectionID->sectionid);
            $allClassSections           =   Section::where([
                'status'    =>  'active',
                'classid'   =>  $retrieveSectionID->classid
            ])
                ->orderBy('name','ASC')
                ->get();

            $retrieveClassID                    =   Clas::findOrFail($retrieveSectionID->classid);
            if ($retrieveClassID->departmentid==null){
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  null
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
            else{
                $allDepartmentClasses           =   Clas::where([
                    'status'        =>  'active',
                    'departmentid'  =>  $retrieveClassID->departmentid
                ])
                    ->orderBy('name','ASC')
                    ->get();
            }
        }
        else{
            dd("other");
        }

        $findManageAttendance       =   ManageAttendance::where("type",'=',"staff")->first();
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"staff")->get();

        $allDept                    =   Department::orderBy('name', 'asc')->get();
        $allSessions                =   ManageSession::where("type",'=',"staff")->get();

        //dd($request->attendanceDate);
        $attendanceDate     =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
        //dd($request->attendanceDate);

        $status_new =   [];
        $staff_all_details   =   [];

        foreach ($findAllAttendanceStatus as $sKey => $sta) {
            $findAllAttendanceStatus->status   =   $sta;
                $staff_attendance = StaffAttendance::where([
                    'attendance_status_id' => $sta->id,
                    'attendance_date' => $attendanceDate,
                ])->get(['staff_id', 'attendance_date','in_time','out_time']);
            $staff_attendance_count = StaffAttendance::where([
                'attendance_status_id' => $sta->id,
                'attendance_date' => $attendanceDate,
            ])->count();
                //  dd($staff_attendance);
                foreach ($staff_attendance as $key_att => $att) {
                    $staff_name = MyHelper::singleUserDetail($att->staff_id, 'staff');
//dd($student_name);
                    $staff_attendance[$key_att]->name = $staff_name['first_name'] .' '. $staff_name['last_name'];
                    $staff_attendance[$key_att]->unique_id = $staff_name['id_no'];
                }
                $status_new [] = (object)[
                    'status_name' => $sta->status_name,
                    'status_code' => $sta->status_code,
                    'status_color' => $sta->status_color,
                    'staff_count' => $staff_attendance_count,
                ];
            }
       $staff_all_details[] =   $status_new;
//dd($staff_all_details);

        $accessUser = UserTypeAccess::join('logins','logins.id','user_type_accesses.login_id')
            ->where([
                'logins.user_id' => Auth::user()->user_id
            ])->first();

        if($accessUser!==null){
            if (($request->subject==0)&&($request->attendance_session==0)){
              /*  $staffGroupTypeID     =   GroupType::where('group_type','staff')->first();
                $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_first_name')
                    ->select('df.id')
                    ->first();

                $staffFirstName       =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffFirstNameDFid->id],
                        ['dfu.user_type_id','=',$accessUser->user_type_id],
                        ['dfu.user_type','=',"staff"],
                        ['dfu.deleted_at','=',null]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();

                $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_last_name')
                    ->select('df.id')
                    ->first();

                $staffLastName        =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffLastNameDFid->id],
                        ['dfu.user_type_id','=',$accessUser->user_type_id],
                        ['dfu.user_type','=',"staff"],
                        ['dfu.deleted_at','=',null]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();*/
                $AllStaffs = MyHelper::allUsers('staffs',$this->currentSessionId, null, $request->section,null,'active');

                //join student attendance with status

                $allStaffAttendance  =   DB::table('staff_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','=','as.id')
                    ->where([
                        ['sa.subject_id','=',null],
                        ['sa.session_id','=',null],
                        ['sa.deleted_at','=',null],
                        ['sa.attendance_date','=',$attendanceDate]
                    ])
                    ->select('sa.attendance_status_id','sa.mark_thr','as.status_code','as.status_color','sa.staff_id','sa.in_time','sa.out_time','sa.created_at')
                    ->get();

                if (!(($request->subject==0)&&($request->attendance_session==0))){
                    $allDept = Department::orderBy('name', 'asc')->get();
                    if ($request->department!=0){
                        $deptName   =   Department::findOrFail($request->department);
                        $deptName   =   $deptName->name;
                    }
                    else{
                        $deptName   =   "No Department";
                    }
                    $className      =   Clas::findOrFail($request->clas);
                    $className      =   $className->name;
                    $sectionName    =   Section::findOrFail($request->section);
                    $sectionName    =   $sectionName->name;
                }

                /*    return view('attendance.attendance-manage-staff',[
                        'findManageAttendance'      =>  $findManageAttendance,
                        'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                        'allDept'                   =>  $allDept,
                        'allSessions'               =>  $allSessions,
                        'staffFirstName'            =>  $staffFirstName,
                        'staffLastName'             =>  $staffLastName,
                        'allStaffAttendance'        =>  $allStaffAttendance,
                        'attendanceDate'            =>  $attendanceDate,
                        'sectionID'                 =>  $request->section,
                        'subjectID'                 =>  $request->subject,
                        'sessionID'                 =>  $request->attendance_session,
                        'sessionName'               =>  null,
                        'subjectName'               =>  null,
                        'allSectionSubjects'        =>  $allSectionSubjects,
                        'allClassSections'          =>  $allClassSections,
                        'allDepartmentClasses'      =>  $allDepartmentClasses,
                        'retrieveClassID'           =>  $retrieveClassID,
                        'SectionID'                 =>  $request->section,
                        'subID'                     =>  $request->subject,
                        'show'                      =>  1,
                        'allClasses'                =>  $allClasses
                    ]);   */
                return view('attendance.attendance-manage-staff_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    /*'staffFirstName'            =>  $staffFirstName,
                    'staffLastName'             =>  $staffLastName,*/
                    'allStaffAttendance'        =>  $allStaffAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    'subjectName'               =>  null,
                    'allSectionSubjects'        =>  $allSectionSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'SectionID'                 =>  $request->section,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'staff_all_details'         => $staff_all_details,
                    'AllStaffs'         => $AllStaffs,
                ]);

            }
            elseif(($request->subject==0)&&($request->attendance_session!=0)){
               /* $staffGroupTypeID     =   GroupType::where('group_type','staff')->first();
                $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_first_name')
                    ->select('df.id')
                    ->first();

                $staffFirstName       =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffFirstNameDFid->id],
                        ['dfu.user_type_id','=',$accessUser->user_type_id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();

                $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_last_name')
                    ->select('df.id')
                    ->first();

                $staffLastName        =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffLastNameDFid->id],
                        ['dfu.user_type_id','=',$accessUser->user_type_id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();*/
                $AllStaffs = MyHelper::allUsers('staffs',$this->currentSessionId, null, $request->section,null,'active');

                //join student attendance with status

                $allStaffAttendance  =   DB::table('staff_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','=','as.id')
                    ->where([['sa.subject_id','=',null],['sa.session_id','=',$request->attendance_session],['sa.deleted_at','=',null],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','as.status_code','as.status_color','sa.staff_id','sa.in_time','sa.out_time','sa.created_at')
                    ->get();

                if (!(($request->subject==0)&&($request->attendance_session!=0))){
                    $allDept = Department::orderBy('name', 'asc')->get();
                    if ($request->department!=0){
                        $deptName   =   Department::findOrFail($request->department);
                        $deptName   =   $deptName->name;
                    }
                    else{
                        $deptName   =   "No Department";
                    }
                    $className      =   Clas::findOrFail($request->clas);
                    $className      =   $className->name;
                    $sectionName    =   Section::findOrFail($request->section);
                    $sectionName    =   $sectionName->name;
                }

                /*  return view('attendance.attendance-manage-staff',[
                      'findManageAttendance'      =>  $findManageAttendance,
                      'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                      'allDept'                   =>  $allDept,
                      'allSessions'               =>  $allSessions,
                      'staffFirstName'            =>  $staffFirstName,
                      'staffLastName'             =>  $staffLastName,
                      'allStaffAttendance'        =>  $allStaffAttendance,
                      'attendanceDate'            =>  $attendanceDate,
                      'sectionID'                 =>  $request->section,
                      'subjectID'                 =>  $request->subject,
                      'sessionID'                 =>  $request->attendance_session,
                      'sessionName'               =>  null,
                      'subjectName'               =>  null,
                      'allSectionSubjects'        =>  $allSectionSubjects,
                      'allClassSections'          =>  $allClassSections,
                      'allDepartmentClasses'      =>  $allDepartmentClasses,
                      'retrieveClassID'           =>  $retrieveClassID,
                      'SectionID'                 =>  $request->section,
                      'subID'                     =>  $request->subject,
                      'show'                      =>  1,
                      'allClasses'                =>  $allClasses
                  ]);  */
                return view('attendance.attendance-manage-staff_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    /*'staffFirstName'            =>  $staffFirstName,
                    'staffLastName'             =>  $staffLastName,*/
                    'allStaffAttendance'        =>  $allStaffAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    'subjectName'               =>  null,
                    'allSectionSubjects'        =>  $allSectionSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'SectionID'                 =>  $request->section,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'staff_all_details'         => $staff_all_details,
                    'AllStaffs'         => $AllStaffs,
                ]);
            }
            elseif (($request->subject!=0)&&($request->attendance_session==0)){
                /*$staffGroupTypeID     =   GroupType::where('group_type','staff')->first();
                $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_first_name')
                    ->select('df.id')
                    ->first();

                $staffFirstName       =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffFirstNameDFid->id],
                        ['dfu.user_type_id','=',$accessUser->user_type_id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();

                $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_last_name')
                    ->select('df.id')
                    ->first();

                $staffLastName        =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffLastNameDFid->id],
                        ['dfu.user_type_id','=',$accessUser->user_type_id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();*/
                $AllStaffs = MyHelper::allUsers('staffs',$this->currentSessionId, null, $request->section,null,'active');
                //join student attendance with status

                $allStaffAttendance  =   DB::table('staff_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','=','as.id')
                    ->where([['sa.subject_id','=',$request->subject],['sa.session_id','=',null],['sa.deleted_at','=',null],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','as.status_code','as.status_color','sa.staff_id','sa.in_time','sa.out_time','sa.created_at')
                    ->get();

                if (!(($request->subject==0)&&($request->attendance_session==0))){
                    $allDept = Department::orderBy('name', 'asc')->get();
                    if ($request->department!=0){
                        $deptName   =   Department::findOrFail($request->department);
                        $deptName   =   $deptName->name;
                    }
                    else{
                        $deptName   =   "No Department";
                    }
                    $className      =   Clas::findOrFail($request->clas);
                    $className      =   $className->name;
                    $sectionName    =   Section::findOrFail($request->section);
                    $sectionName    =   $sectionName->name;
                }

                /*  return view('attendance.attendance-manage-staff',[
                      'findManageAttendance'      =>  $findManageAttendance,
                      'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                      'allDept'                   =>  $allDept,
                      'allSessions'               =>  $allSessions,
                      'staffFirstName'            =>  $staffFirstName,
                      'staffLastName'             =>  $staffLastName,
                      'allStaffAttendance'        =>  $allStaffAttendance,
                      'attendanceDate'            =>  $attendanceDate,
                      'sectionID'                 =>  $request->section,
                      'subjectID'                 =>  $request->subject,
                      'sessionID'                 =>  $request->attendance_session,
                      'sessionName'               =>  null,
                      'subjectName'               =>  null,
                      'allSectionSubjects'        =>  $allSectionSubjects,
                      'allClassSections'          =>  $allClassSections,
                      'allDepartmentClasses'      =>  $allDepartmentClasses,
                      'retrieveClassID'           =>  $retrieveClassID,
                      'SectionID'                 =>  $request->section,
                      'subID'                     =>  $request->subject,
                      'show'                      =>  1,
                      'allClasses'                =>  $allClasses
                  ]);  */
                return view('attendance.attendance-manage-staff_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                   /* 'staffFirstName'            =>  $staffFirstName,
                    'staffLastName'             =>  $staffLastName,*/
                    'allStaffAttendance'        =>  $allStaffAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    'subjectName'               =>  null,
                    'allSectionSubjects'        =>  $allSectionSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'SectionID'                 =>  $request->section,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'staff_all_details'         =>  $staff_all_details,
                    'AllStaffs'         => $AllStaffs,
                ]);
            }
            elseif (($request->subject!=0)&&($request->attendance_session!=0)){
                //dd('aa');
              /*  $staffGroupTypeID     =   GroupType::where('group_type','staff')->first();
                $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_first_name')
                    ->select('df.id')
                    ->first();

                $staffFirstName       =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffFirstNameDFid->id],
                        ['dfu.user_type_id','=',$accessUser->user_type_id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();

                $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_last_name')
                    ->select('df.id')
                    ->first();

                $staffLastName        =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffLastNameDFid->id],
                        ['dfu.user_type_id','=',$accessUser->user_type_id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();*/
                $AllStaffs = MyHelper::allUsers('staffs',$this->currentSessionId, null, $request->section,null,'active');
                //join student attendance with status

                $allStaffAttendance  =   DB::table('staff_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','=','as.id')
                    ->where([['sa.subject_id','=',$request->subject],['sa.session_id','=',$request->attendance_session],['sa.deleted_at','=',null],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','as.status_code','as.status_color','sa.staff_id','sa.in_time','sa.out_time','sa.created_at')
                    ->get();

                if (!(($request->subject!=0)&&($request->attendance_session!=0))){
                    $allDept = Department::orderBy('name', 'asc')->get();
                    if ($request->department!=0){
                        $deptName   =   Department::findOrFail($request->department);
                        $deptName   =   $deptName->name;
                    }
                    else{
                        $deptName   =   "No Department";
                    }
                    $className      =   Clas::findOrFail($request->clas);
                    $className      =   $className->name;
                    $sectionName    =   Section::findOrFail($request->section);
                    $sectionName    =   $sectionName->name;
                }

                /*  return view('attendance.attendance-manage-staff',[
                      'findManageAttendance'      =>  $findManageAttendance,
                      'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                      'allDept'                   =>  $allDept,
                      'allSessions'               =>  $allSessions,
                      'staffFirstName'            =>  $staffFirstName,
                      'staffLastName'             =>  $staffLastName,
                      'allStaffAttendance'        =>  $allStaffAttendance,
                      'attendanceDate'            =>  $attendanceDate,
                      'sectionID'                 =>  $request->section,
                      'subjectID'                 =>  $request->subject,
                      'sessionID'                 =>  $request->attendance_session,
                      'sessionName'               =>  null,
                      'subjectName'               =>  null,
                      'allSectionSubjects'        =>  $allSectionSubjects,
                      'allClassSections'          =>  $allClassSections,
                      'allDepartmentClasses'      =>  $allDepartmentClasses,
                      'retrieveClassID'           =>  $retrieveClassID,
                      'SectionID'                 =>  $request->section,
                      'subID'                     =>  $request->subject,
                      'show'                      =>  1,
                      'allClasses'                =>  $allClasses
                  ]);  */
                return view('attendance.attendance-manage-staff_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    /*'staffFirstName'            =>  $staffFirstName,
                    'staffLastName'             =>  $staffLastName,*/
                    'allStaffAttendance'        =>  $allStaffAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    'subjectName'               =>  null,
                    'allSectionSubjects'        =>  $allSectionSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'SectionID'                 =>  $request->section,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'staff_all_details'         =>  $staff_all_details,
                    'AllStaffs'         => $AllStaffs,
                ]);
            }
            else{
                dd("other");
            }
        }
        elseif(Auth::user()->user_type=="super_admin"){
            if (($request->subject==0)&&($request->attendance_session==0)){
               /* $staffGroupTypeID     =   GroupType::where('group_type','staff')->first();
                $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_first_name')
                    ->select('df.id')
                    ->first();

                $staffFirstName       =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffFirstNameDFid->id],
                        ['dfu.user_type','=',"staff"],
                        ['dfu.deleted_at','=',null]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();

                $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_last_name')
                    ->select('df.id')
                    ->first();

                $staffLastName        =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffLastNameDFid->id],
                        ['dfu.user_type','=',"staff"],
                        ['dfu.deleted_at','=',null]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();*/
                $AllStaffs = MyHelper::allUsers('staffs',$this->currentSessionId, null, $request->section,null,'active');
                //join student attendance with status

                $allStaffAttendance  =   DB::table('staff_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','=','as.id')
                    ->where([['sa.subject_id','=',null],['sa.session_id','=',null],['sa.deleted_at','=',null],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','as.status_code','as.status_color','sa.staff_id','sa.in_time','sa.out_time','sa.created_at')
                    ->get();

                if (!(($request->subject==0)&&($request->attendance_session==0))){
                    $allDept = Department::orderBy('name', 'asc')->get();
                    if ($request->department!=0){
                        $deptName   =   Department::findOrFail($request->department);
                        $deptName   =   $deptName->name;
                    }
                    else{
                        $deptName   =   "No Department";
                    }
                    $className      =   Clas::findOrFail($request->clas);
                    $className      =   $className->name;
                    $sectionName    =   Section::findOrFail($request->section);
                    $sectionName    =   $sectionName->name;
                }

                /*    return view('attendance.attendance-manage-staff',[
                        'findManageAttendance'      =>  $findManageAttendance,
                        'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                        'allDept'                   =>  $allDept,
                        'allSessions'               =>  $allSessions,
                        'staffFirstName'            =>  $staffFirstName,
                        'staffLastName'             =>  $staffLastName,
                        'allStaffAttendance'        =>  $allStaffAttendance,
                        'attendanceDate'            =>  $attendanceDate,
                        'sectionID'                 =>  $request->section,
                        'subjectID'                 =>  $request->subject,
                        'sessionID'                 =>  $request->attendance_session,
                        'sessionName'               =>  null,
                        'subjectName'               =>  null,
                        'allSectionSubjects'        =>  $allSectionSubjects,
                        'allClassSections'          =>  $allClassSections,
                        'allDepartmentClasses'      =>  $allDepartmentClasses,
                        'retrieveClassID'           =>  $retrieveClassID,
                        'SectionID'                 =>  $request->section,
                        'subID'                     =>  $request->subject,
                        'show'                      =>  1,
                        'allClasses'                =>  $allClasses
                    ]);   */
                return view('attendance.attendance-manage-staff_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    /*'staffFirstName'            =>  $staffFirstName,
                    'staffLastName'             =>  $staffLastName,*/
                    'allStaffAttendance'        =>  $allStaffAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    'subjectName'               =>  null,
                    'allSectionSubjects'        =>  $allSectionSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'SectionID'                 =>  $request->section,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'staff_all_details'         => $staff_all_details,
                    'AllStaffs'         => $AllStaffs,
                ]);

            }
            elseif(($request->subject==0)&&($request->attendance_session!=0)){
               /* $staffGroupTypeID     =   GroupType::where('group_type','staff')->first();
                $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_first_name')
                    ->select('df.id')
                    ->first();

                $staffFirstName       =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffFirstNameDFid->id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();

                $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_last_name')
                    ->select('df.id')
                    ->first();

                $staffLastName        =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffLastNameDFid->id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();*/
                $AllStaffs = MyHelper::allUsers('staffs',$this->currentSessionId, null, $request->section,null,'active');
                //join student attendance with status

                $allStaffAttendance  =   DB::table('staff_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','=','as.id')
                    ->where([['sa.subject_id','=',null],['sa.session_id','=',$request->attendance_session],['sa.deleted_at','=',null],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','as.status_code','as.status_color','sa.staff_id','sa.in_time','sa.out_time','sa.created_at')
                    ->get();

                if (!(($request->subject==0)&&($request->attendance_session!=0))){
                    $allDept = Department::orderBy('name', 'asc')->get();
                    if ($request->department!=0){
                        $deptName   =   Department::findOrFail($request->department);
                        $deptName   =   $deptName->name;
                    }
                    else{
                        $deptName   =   "No Department";
                    }
                    $className      =   Clas::findOrFail($request->clas);
                    $className      =   $className->name;
                    $sectionName    =   Section::findOrFail($request->section);
                    $sectionName    =   $sectionName->name;
                }

                /*  return view('attendance.attendance-manage-staff',[
                      'findManageAttendance'      =>  $findManageAttendance,
                      'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                      'allDept'                   =>  $allDept,
                      'allSessions'               =>  $allSessions,
                      'staffFirstName'            =>  $staffFirstName,
                      'staffLastName'             =>  $staffLastName,
                      'allStaffAttendance'        =>  $allStaffAttendance,
                      'attendanceDate'            =>  $attendanceDate,
                      'sectionID'                 =>  $request->section,
                      'subjectID'                 =>  $request->subject,
                      'sessionID'                 =>  $request->attendance_session,
                      'sessionName'               =>  null,
                      'subjectName'               =>  null,
                      'allSectionSubjects'        =>  $allSectionSubjects,
                      'allClassSections'          =>  $allClassSections,
                      'allDepartmentClasses'      =>  $allDepartmentClasses,
                      'retrieveClassID'           =>  $retrieveClassID,
                      'SectionID'                 =>  $request->section,
                      'subID'                     =>  $request->subject,
                      'show'                      =>  1,
                      'allClasses'                =>  $allClasses
                  ]);  */
                return view('attendance.attendance-manage-staff_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                   /* 'staffFirstName'            =>  $staffFirstName,
                    'staffLastName'             =>  $staffLastName,*/
                    'allStaffAttendance'        =>  $allStaffAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    'subjectName'               =>  null,
                    'allSectionSubjects'        =>  $allSectionSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'SectionID'                 =>  $request->section,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'staff_all_details'         => $staff_all_details,
                    'AllStaffs'         => $AllStaffs,
                ]);
            }
            elseif (($request->subject!=0)&&($request->attendance_session==0)){
              /*  $staffGroupTypeID     =   GroupType::where('group_type','staff')->first();
                $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_first_name')
                    ->select('df.id')
                    ->first();

                $staffFirstName       =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffFirstNameDFid->id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();

                $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_last_name')
                    ->select('df.id')
                    ->first();

                $staffLastName        =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffLastNameDFid->id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();*/
                $AllStaffs = MyHelper::allUsers('staffs',$this->currentSessionId, null, $request->section,null,'active');
                //join student attendance with status

                $allStaffAttendance  =   DB::table('staff_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','=','as.id')
                    ->where([['sa.subject_id','=',$request->subject],['sa.session_id','=',null],['sa.deleted_at','=',null],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','as.status_code','as.status_color','sa.staff_id','sa.in_time','sa.out_time','sa.created_at')
                    ->get();

                if (!(($request->subject==0)&&($request->attendance_session==0))){
                    $allDept = Department::orderBy('name', 'asc')->get();
                    if ($request->department!=0){
                        $deptName   =   Department::findOrFail($request->department);
                        $deptName   =   $deptName->name;
                    }
                    else{
                        $deptName   =   "No Department";
                    }
                    $className      =   Clas::findOrFail($request->clas);
                    $className      =   $className->name;
                    $sectionName    =   Section::findOrFail($request->section);
                    $sectionName    =   $sectionName->name;
                }

                /*  return view('attendance.attendance-manage-staff',[
                      'findManageAttendance'      =>  $findManageAttendance,
                      'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                      'allDept'                   =>  $allDept,
                      'allSessions'               =>  $allSessions,
                      'staffFirstName'            =>  $staffFirstName,
                      'staffLastName'             =>  $staffLastName,
                      'allStaffAttendance'        =>  $allStaffAttendance,
                      'attendanceDate'            =>  $attendanceDate,
                      'sectionID'                 =>  $request->section,
                      'subjectID'                 =>  $request->subject,
                      'sessionID'                 =>  $request->attendance_session,
                      'sessionName'               =>  null,
                      'subjectName'               =>  null,
                      'allSectionSubjects'        =>  $allSectionSubjects,
                      'allClassSections'          =>  $allClassSections,
                      'allDepartmentClasses'      =>  $allDepartmentClasses,
                      'retrieveClassID'           =>  $retrieveClassID,
                      'SectionID'                 =>  $request->section,
                      'subID'                     =>  $request->subject,
                      'show'                      =>  1,
                      'allClasses'                =>  $allClasses
                  ]);  */
                return view('attendance.attendance-manage-staff_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                    /*'staffFirstName'            =>  $staffFirstName,
                    'staffLastName'             =>  $staffLastName,*/
                    'allStaffAttendance'        =>  $allStaffAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    'subjectName'               =>  null,
                    'allSectionSubjects'        =>  $allSectionSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'SectionID'                 =>  $request->section,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'staff_all_details'         =>  $staff_all_details,
                    'AllStaffs'         => $AllStaffs,
                ]);
            }
            elseif (($request->subject!=0)&&($request->attendance_session!=0)){
                //dd('aa');
             /*   $staffGroupTypeID     =   GroupType::where('group_type','staff')->first();
                $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_first_name')
                    ->select('df.id')
                    ->first();

                $staffFirstName       =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffFirstNameDFid->id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();

                $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$staffGroupTypeID->id)
                    ->where('df.field_id','staff_last_name')
                    ->select('df.id')
                    ->first();

                $staffLastName        =   DB::table('dynamic_field_users as dfu')
                    ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
                    ->where([
                        ['dfud.dynamic_field_id','=',$staffLastNameDFid->id],
                        ['dfu.user_type','=',"staff"]
                    ])
                    ->select('dfud.user_id','dfud.value')
                    ->get();*/
                $AllStaffs = MyHelper::allUsers('staffs',$this->currentSessionId, null, $request->section,null,'active');
                //join student attendance with status

                $allStaffAttendance  =   DB::table('staff_attendances as sa')
                    ->join('attendance_statuses as as','sa.attendance_status_id','=','as.id')
                    ->where([['sa.subject_id','=',$request->subject],['sa.session_id','=',$request->attendance_session],['sa.deleted_at','=',null],['sa.attendance_date','=',$attendanceDate]])
                    ->select('sa.attendance_status_id','sa.mark_thr','as.status_code','as.status_color','sa.staff_id','sa.in_time','sa.out_time','sa.created_at')
                    ->get();

                if (!(($request->subject!=0)&&($request->attendance_session!=0))){
                    $allDept = Department::orderBy('name', 'asc')->get();
                    if ($request->department!=0){
                        $deptName   =   Department::findOrFail($request->department);
                        $deptName   =   $deptName->name;
                    }
                    else{
                        $deptName   =   "No Department";
                    }
                    $className      =   Clas::findOrFail($request->clas);
                    $className      =   $className->name;
                    $sectionName    =   Section::findOrFail($request->section);
                    $sectionName    =   $sectionName->name;
                }

                /*  return view('attendance.attendance-manage-staff',[
                      'findManageAttendance'      =>  $findManageAttendance,
                      'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                      'allDept'                   =>  $allDept,
                      'allSessions'               =>  $allSessions,
                      'staffFirstName'            =>  $staffFirstName,
                      'staffLastName'             =>  $staffLastName,
                      'allStaffAttendance'        =>  $allStaffAttendance,
                      'attendanceDate'            =>  $attendanceDate,
                      'sectionID'                 =>  $request->section,
                      'subjectID'                 =>  $request->subject,
                      'sessionID'                 =>  $request->attendance_session,
                      'sessionName'               =>  null,
                      'subjectName'               =>  null,
                      'allSectionSubjects'        =>  $allSectionSubjects,
                      'allClassSections'          =>  $allClassSections,
                      'allDepartmentClasses'      =>  $allDepartmentClasses,
                      'retrieveClassID'           =>  $retrieveClassID,
                      'SectionID'                 =>  $request->section,
                      'subID'                     =>  $request->subject,
                      'show'                      =>  1,
                      'allClasses'                =>  $allClasses
                  ]);  */
                return view('attendance.attendance-manage-staff_new',[
                    'findManageAttendance'      =>  $findManageAttendance,
                    'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                    'allDept'                   =>  $allDept,
                    'allSessions'               =>  $allSessions,
                   /* 'staffFirstName'            =>  $staffFirstName,
                    'staffLastName'             =>  $staffLastName,*/
                    'allStaffAttendance'        =>  $allStaffAttendance,
                    'attendanceDate'            =>  $attendanceDate,
                    'sectionID'                 =>  $request->section,
                    'subjectID'                 =>  $request->subject,
                    'sessionID'                 =>  $request->attendance_session,
                    'sessionName'               =>  null,
                    'subjectName'               =>  null,
                    'allSectionSubjects'        =>  $allSectionSubjects,
                    'allClassSections'          =>  $allClassSections,
                    'allDepartmentClasses'      =>  $allDepartmentClasses,
                    'retrieveClassID'           =>  $retrieveClassID,
                    'SectionID'                 =>  $request->section,
                    'subID'                     =>  $request->subject,
                    'show'                      =>  1,
                    'allClasses'                =>  $allClasses,
                    'staff_all_details'         =>  $staff_all_details,
                    'AllStaffs'         => $AllStaffs,
                ]);
            }
            else{
                dd("other");
            }
        }

    }

    //
    public function attendanceManageTeacher(){
        $allClasses = MyHelper::academic('classes',$this->currentSessionId);

        $findManageAttendance     =  ManageAttendance::where("type",'=',"teacher")->first();
        $findAllAttendanceStatus  =  AttendanceStatus::where("type",'=',"teacher")->get();

        $allDept      =  Department::orderBy('name', 'asc')->get();
        $allSessions  =  ManageSession::where("type",'=',"teacher")->get();
      /*  return view('attendance.attendance-manage-teacher',[
            'findManageAttendance'      =>  $findManageAttendance,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'allDept'                   =>  $allDept,
            'allSessions'               =>  $allSessions,
            'allClasses'                =>  $allClasses,
            'show'                      =>  0,
            'attendanceDate'            =>  null,
            'sectionID'                 =>  null,
            'subjectID'                 =>  null,
            'sessionID'                 =>  null,
        ]);  */
        return view('attendance.attendance-manage-teacher_new',[
            'findManageAttendance'      =>  $findManageAttendance,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'allDept'                   =>  $allDept,
            'allSessions'               =>  $allSessions,
            'allClasses'                =>  $allClasses,
            'show'                      =>  0,
            'attendanceDate'            =>  null,
            'sectionID'                 =>  null,
            'subjectID'                 =>  null,
            'sessionID'                 =>  null,
        ]);
    }

    //
    public function attendanceManageStaff(){
        $allClasses = MyHelper::academic('classes',$this->currentSessionId);

        $findManageAttendance     =  ManageAttendance::where("type",'=',"staff")->first();
        $findAllAttendanceStatus  =  AttendanceStatus::where("type",'=',"staff")->get();

        $allDept      =  Department::orderBy('name', 'asc')->get();
        $allSessions  =  ManageSession::where("type",'=',"staff")->get();
       /* return view('attendance.attendance-manage-staff',[
            'findManageAttendance'      =>  $findManageAttendance,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'allDept'                   =>  $allDept,
            'allSessions'               =>  $allSessions,
            'allClasses'                =>  $allClasses,
            'show'                      =>  0,
            'attendanceDate'            =>  null,
            'sectionID'                 =>  null,
            'subjectID'                 =>  null,
            'sessionID'                 =>  null,
        ]);  */
        return view('attendance.attendance-manage-staff_new',[
            'findManageAttendance'      =>  $findManageAttendance,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'allDept'                   =>  $allDept,
            'allSessions'               =>  $allSessions,
            'allClasses'                =>  $allClasses,
            'show'                      =>  0,
            'attendanceDate'            =>  null,
            'sectionID'                 =>  null,
            'subjectID'                 =>  null,
            'sessionID'                 =>  null,
        ]);
    }

    //method to view attendance page
    public function attendanceManage(){
        $check_student_attendance_setting   =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();
        if (!$check_student_attendance_setting){
            return redirect()->back()->with('error','Student attendance settings not found');
        }
        $section_teacher    =   [];
        if ($check_student_attendance_setting->subject_wise==0){
            $section_teacher    =   Clas::join('sections','classes.id','=','sections.classid')
                                    ->join('session_sections as ss','sections.id','=','ss.section_id')
                                    ->where([
                                        'acc_session_id'=>  $this->currentSessionId,
                                        'ss.section_teacher'    =>  Auth::id()
                                    ])
                                    ->get(['sections.id','sections.code as sec_code','classes.code as cls_code']);
//            dd($section_teacher,Auth::user()->user_id);
        }
        //$allClasses = Clas::orderBy('name','asc')->get();
        $allClasses = MyHelper::academic('classes',$this->currentSessionId);

        $findManageAttendance     =  ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();
        $findAllAttendanceStatus  =  AttendanceStatus::where("type",'=',"student")->get();
        $allDept      =  Department::orderBy('name', 'asc')->get();
        $allSessions  =  ManageSession::where("type",'=',"student")->get();


        /* return view('attendance.attendance-manage',[
            'findManageAttendance'      =>  $findManageAttendance,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'allDept'                   =>  $allDept,
            'allSessions'               =>  $allSessions,
            'studentFirstName'          =>  array(),
            'studentLastName'           =>  array(),
            'attendanceDate'            =>  null,
            'sectionID'                 =>  null,
            'subjectID'                 =>  null,
            'sessionID'                 =>  null,
            'sessionName'               =>  null,
            'subjectName'               =>  null,
            'show'                      =>  0,
            'allClasses'                =>  $allClasses,
        ]); */
        return view('attendance.attendance-manage_new',[
            'findManageAttendance'      =>  $findManageAttendance,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'allDept'                   =>  $allDept,
            'allSessions'               =>  $allSessions,
            'studentFirstName'          =>  array(),
            'studentLastName'           =>  array(),
            'attendanceDate'            =>  null,
            'sectionID'                 =>  null,
            'subjectID'                 =>  null,
            'sessionID'                 =>  null,
            'sessionName'               =>  null,
            'subjectName'               =>  null,
            'show'                      =>  0,
            'allClasses'                =>  $allClasses,
            'check_student_attendance_setting'  =>  $check_student_attendance_setting,
            'section_teacher'           =>  $section_teacher,
            'unique_id' =>  null
        ]);
    }

    //method to manage attendance subject wise
    public function updateAttendanceSubjectWise(Request $request){
        $checkAttendanceSubjectWise     =   ManageAttendance::where([
            'type'  =>  $request->type,
            'acc_session_id'=>  $this->currentSessionId
        ])->first();
        $checkAttendanceSubjectWise->subject_wise  =  $request->subjectWise;
        $checkAttendanceSubjectWise->update();
        //dd($checkAttendanceMultipleSession);
        if ($checkAttendanceSubjectWise){
            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    //method to manage attendance multiple session wise
    public function updateAttendanceMultipleSession(Request $request){
        $checkAttendanceMultipleSession     =   ManageAttendance::where([
            'type'  =>  $request->type,
            'acc_session_id'=>  $this->currentSessionId
        ])->first();

        //dd($checkAttendanceMultipleSession);
        if ($checkAttendanceMultipleSession){
            $checkAttendanceMultipleSession->session_wise   =   $request->sessionWise;
            $checkAttendanceMultipleSession->update();
            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            $checkAttendanceMultipleSession   =   new ManageAttendance;
            $checkAttendanceMultipleSession->acc_session_id   =   $this->currentSessionId;
            $checkAttendanceMultipleSession->type   =   $request->type;
            $checkAttendanceMultipleSession->session_wise   =   $request->sessionWise;
            $checkAttendanceMultipleSession->save();
            return response()->json([
                'status'    =>  'success',
            ]);
        }
    }

    //method to update session name
    public function updateSessionName(Request $request){
        //dd($request->sessionID,$request->sessionName);
        $checkSessionName   =   ManageSession::findOrFail($request->sessionID);
        if ($checkSessionName){
            $checkSessionName->session_name  =  $request->sessionName;
            $checkSessionName->update();
            return response()->json([
                'status'    =>  'success',
                'sessionID' =>  $request->sessionID,
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    //method to delete attendance session
    public function deleteAttendanceSession(Request $request){
        $deleteAttendanceSession    =   ManageSession::findOrFail($request->sessionID)->delete();
        if ($deleteAttendanceSession){
            return response()->json([
                'status'    =>  'success',
                'sessionID' =>  $request->sessionID,
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    //method to save new attendance session
    public function saveNewAttendanceSession(Request $request){
        $request->validate([
            'sessionName'   =>  'required'
        ]);
        if (!ManageSession::where('session_name',$request->sessionName)->exists()){
            $saveNewSession     =   new ManageSession;
            $saveNewSession->session_name  =  $request->sessionName;
            $saveNewSession->type          =  $request->type;
            $saveNewSession->acc_session_id          =  $this->currentSessionId;
            $saveNewSession->save();
            if ($saveNewSession){
                return redirect()->back()->with('success','Session save successful.');
            }
            else{
                return redirect()->back()->with('error','Session save unsuccessful.');
            }
        }
        else{
            return redirect()->back()->with('error','Session Already Exists.');
        }

    }

    //method to update status color
    public function updateStatusColor(Request $request){
        //dd($request->all());
        $updateAttendanceStatus     =   AttendanceStatus::findOrFail($request->statusID);
        $updateAttendanceStatus->status_color  =  $request->statusColor;
        if ($updateAttendanceStatus->update()){
            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    //method to update status code
    public function updateStatusCode(Request $request){
        $updateAttendanceStatus     =   AttendanceStatus::findOrFail($request->statusID);
        $updateAttendanceStatus->status_code    =   $request->statusCode;
        $updateAttendanceStatus->update();
        if ($updateAttendanceStatus){
            return response()->json([
                'status'=>'success',
            ]);
        }
        else{
            return response()->json([
                'status'=>'fail',
            ]);
        }
    }

    //method to update status name
    public function updateStatusName(Request $request){
        $updateAttendanceStatus     =   AttendanceStatus::findOrFail($request->statusID);
        $updateAttendanceStatus->status_name    =   $request->statusName;
        $updateAttendanceStatus->update();
        if ($updateAttendanceStatus){
            return response()->json([
                'status'=>'success',
            ]);
        }
        else{
            return response()->json([
                'status'=>'fail',
            ]);
        }
    }

    //method to delete attendance status
    public function deleteAttendanceStatus(Request $request){
        $deleteAttendanceStatus     =   AttendanceStatus::findOrFail($request->statusID)->delete();
        if ($deleteAttendanceStatus){
            return response()->json([
                'status'=>'success',
                'statusId'=>$request->statusID,
            ]);
        }
        else{
            return response()->json([
                'status'=>'fail',
            ]);
        }
    }

    //method to show all attendance status
    public function attendanceStatus($type){
//        dd($type);
        $allAttendanceStatus    =   AttendanceStatus::where('type','=',$type)->get();
        $allAttendanceSession   =   ManageSession::where([
                                        'type'              =>  $type,
                                        'acc_session_id'    =>  $this->currentSessionId
                                    ])->get();
        $manageAttendance       =   ManageAttendance::where([
                                        'type'  =>  $type,
                                        'acc_session_id'    =>  $this->currentSessionId
                                    ])->first();
//        dd($manageAttendance);
        /*return view('attendance.attendance-status',[
            'allAttendanceStatus'    =>  $allAttendanceStatus,
            'allAttendanceSession'   =>  $allAttendanceSession,
            'manageAttendance'       =>  $manageAttendance,
            'type'                   =>  $type
        ]);*/
        return view('attendance.attendance-status_new',[
            'allAttendanceStatus'    =>  $allAttendanceStatus,
            'allAttendanceSession'   =>  $allAttendanceSession,
            'manageAttendance'       =>  $manageAttendance,
            'type'                   =>  $type
        ]);
    }

    //method to save new attendance status
    public function saveNewAttendanceStatus(Request $request){
        //dd($request->all());
        $request->validate([
            'status'            =>  'required',
            'status_short_code' =>  'required',
            'status_color'      =>  'required',
        ]);
        $checkAttendance    =   AttendanceStatus::where([
            'status_name'   =>      $request->status,
            'status_code'   =>      $request->status_short_code
        ])->first();
        //dd('aa');

        if ($checkAttendance){
            //dd('bb');
            return redirect()->back()->with('error',"Status Already Exists");
        }
        else{
            $newStatusAttendance    =   new AttendanceStatus;
            $newStatusAttendance->status_name   =  $request->status;
            $newStatusAttendance->status_code   =  $request->status_short_code;
            $newStatusAttendance->status_color  =  $request->status_color;
            $newStatusAttendance->type          =  $request->type;
            $newStatusAttendance->save();

            return redirect()->back()->with('success',"Status Save Successful.");
        }
    }

    public function searchStudent(Request $request){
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
        $section_teacher    =   Clas::join('sections','classes.id','=','sections.classid')
            ->join('session_sections as ss','sections.id','=','ss.section_id')
            ->where([
                'acc_session_id'=>  $this->currentSessionId,
                'ss.section_teacher'    =>  Auth::id()
            ])
            ->get(['sections.id','sections.code as name','classes.code as cls_code']);

        $allClasses = MyHelper::academic('classes',$this->currentSessionId);
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();
        $attendanceDate =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
       // dd($request->attendanceDate);
        $retrieveSectionID          =   AdmittedStudent::where([
            'id' => $loginTable->user_id
        ])->first();
        //dd($retrieveSectionID);

        $retrieveClassID = Section::where([
            'id' => $retrieveSectionID->section_id
        ])->first();
        //dd($retrieveClassID);

        $retriveClass = Clas::where([
            'id' => $retrieveClassID->classid
        ])->first();
        //dd($retriveClass);

        /*$allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $retrieveClassID->classid);*/

        $retrieveSubjectSectionID       =   null;
        $allClassSubjects               =   null;
        $allClassSections               =   null;
        $allDepartmentClasses           =   null;

        $holiday    =   MyHelper::checkHoliday(Carbon::parse($request->attendanceDate)->format('Y-m-d'));
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"student")->get();
        $allDept                    =   Department::orderBy('name', 'asc')->get();
        $allSessions                =   ManageSession::where("type",'=',"student")->get();

        $check_student_attendance_setting   =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();
      //  dd($check_student_attendance_setting);

        if (($check_student_attendance_setting->subject_wise==0)&&($check_student_attendance_setting->session_wise==0)){
            /*$studentGroupTypeID=GroupType::where('group_type','student')->first();
            $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->where('ads.section_id',$retrieveSectionID->section_id)
                ->where('ads.id',$loginTable->user_id)
                ->select('si.student_id','si.value','ads.roll_no')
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
                ->where('ads.section_id',$retrieveSectionID->section_id)
                ->where('ads.id',$loginTable->user_id)
                ->select('si.student_id','si.value')
                ->get();*/

            $studentList = $students = MyHelper::singleUserDetail($loginTable->user_id, 'student');

            //join student attendance with status

            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',null],['sa.session_id','=',null],['sa.attendance_date','=',$attendanceDate],['sa.deleted_at','=',null],['as.deleted_at','=',null]])
                ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                ->get();

//            dd($studentFirstName,$allStudentsAttendance);
            $allDept = Department::orderBy('name', 'asc')->get();
            if ($request->department!=0){
                $deptName=Department::findOrFail($request->department);
                $deptName=$deptName->name;
            }
            else{
                $deptName="No Department";
            }

            return view('attendance.attendance-manage_new',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
                /*'studentFirstName'          =>  $studentFirstName,
                'studentLastName'           =>  $studentLastName,*/
                'allStudentsAttendance'     =>  $allStudentsAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  null,
                'subjectID'                 =>  0,
                'sessionID'                 =>  0,
                'sessionName'               =>  null,
                'subjectName'               =>  null,
                'allClassSubjects'=>$allClassSubjects,'allClassSections'=>$allClassSections,'allDepartmentClasses'=>$allDepartmentClasses,
                'retrieveClassID'=>$retrieveClassID,'SectionID'=>$retrieveSectionID->section_id,'subID'=>$request->subject,
                'show'=>3,'allClasses'=>$allClasses,
                'holiday'   =>  $holiday,
                'unique_id' =>  $request->unique_id,
                'studentList' =>  $studentList,
                'retriveClass'=> $retriveClass
            ]);
        }
        elseif(($check_student_attendance_setting->subject_wise==0)&&($check_student_attendance_setting->session_wise!=0)){
           /* $studentGroupTypeID=GroupType::where('group_type','student')->first();
            $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->where('ads.section_id',$retrieveSectionID->section_id)
                ->where('ads.id',$loginTable->user_id)
                ->select('si.student_id','si.value','ads.roll_no')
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
                ->where('ads.section_id',$retrieveSectionID->section_id)
                ->where('ads.id',$loginTable->user_id)
                ->select('si.student_id','si.value')
                ->get();*/

            $studentList = $students = MyHelper::singleUserDetail($loginTable->user_id, 'student');

            //join student attendance with status

            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',null],['sa.session_id','=',$request->attendance_session],['sa.attendance_date','=',$attendanceDate]])
                ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                ->get();

            $allDept = Department::orderBy('name', 'asc')->get();
            if ($request->department!=0){
                $deptName=Department::findOrFail($request->department);
                $deptName=$deptName->name;
            }
            else{
                $deptName="No Department";
            }

            $sessionName=ManageSession::get();
         //   dd($sessionName);
          /*  $sessionName=$sessionName->session_name;*/

            return view('attendance.attendance-manage_new',[
                'findManageAttendance'      =>  $findManageAttendance,
                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'allDept'                   =>  $allDept,
                'allSessions'               =>  $allSessions,
               /* 'studentFirstName'          =>  $studentFirstName,
                'studentLastName'           =>  $studentLastName,*/
                'allStudentsAttendance'     =>  $allStudentsAttendance,
                'attendanceDate'            =>  $attendanceDate,
                'sectionID'                 =>  $retrieveSectionID->section_id,
                'subjectID'                 =>  0,
                'sessionID'                 =>  null,
                'sessionName'               =>  $sessionName,
                'subjectName'               =>  null,
                'allClassSubjects'=>$allClassSubjects,'allClassSections'=>$allClassSections,'allDepartmentClasses'=>$allDepartmentClasses,
                'retrieveClassID'=>$retrieveClassID,'SectionID'=>$request->section,'subID'=>$request->subject,
                'show'                      =>  4,'allClasses'=>$allClasses,
                'holiday'   =>  $holiday,
                'studentList'   =>  $studentList,
                'unique_id'          =>  $request->unique_id,
            ]);
        }
        elseif (($check_student_attendance_setting->subject_wise!=0)&&($check_student_attendance_setting->session_wise==0)){

            $coreSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,$retrieveClassID->classid,null,null,null,null,"Core");
            //dd($coreSubjects);
            $ElectiveSubjects = MyHelper::academic("subjects",$this->currentSessionId,$retrieveClassID->classid,null,null,null,null,"Elective");
           // dd($allElectiveSubjects);
            $MILSubjects = MyHelper::academic("subjects",$this->currentSessionId,$retrieveClassID->classid,null,null,null,null,"MIL");
            //dd($MILSubjects);
            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',$request->subject_id],['sa.session_id','=',null],['sa.attendance_date','=',$attendanceDate]])
                ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                ->get();

            return view("attendance.attendance-manage_new",[
//            'allSession'        =>  $allSession,
                'applications'       =>  $studentsArray,
                'unique_id'          =>  $request->unique_id,
                'section_teacher'    =>  $section_teacher,
                'show'               =>  2,
                'allClasses'         =>  $allClasses,
                'findManageAttendance'  =>  $findManageAttendance,
                'attendanceDate'     =>  $attendanceDate,
                'retrieveSectionID'  =>  $retrieveSectionID,
                'sectionID'          =>  $loginTable->user_id,
                'retrieveClassID'    =>  $retrieveClassID,
                'coreSubjects'       =>  $coreSubjects,
                'ElectiveSubjects'   =>  $ElectiveSubjects,
                'MILSubjects'        =>  $MILSubjects,
                'subjectID'          =>  null,
                'sessionID'          =>  0,
                'check_student_attendance_setting'  =>  $check_student_attendance_setting,
                'allStudentsAttendance'  =>  $allStudentsAttendance,
            ]);

        }
        elseif (($check_student_attendance_setting->subject_wise!=0)&&($check_student_attendance_setting->session_wise!=0)){
            $coreSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,$retrieveClassID->classid,null,null,null,null,"Core");
            //dd($coreSubjects);
            $ElectiveSubjects = MyHelper::academic("subjects",$this->currentSessionId,$retrieveClassID->classid,null,null,null,null,"Elective");
            // dd($allElectiveSubjects);
            $MILSubjects = MyHelper::academic("subjects",$this->currentSessionId,$retrieveClassID->classid,null,null,null,null,"MIL");
            //dd($MILSubjects);
            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',$request->subject],['sa.session_id','=',$request->attendance_session],['sa.attendance_date','=',$attendanceDate]])
                ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                ->get();

            return view("attendance.attendance-manage_new",[
//            'allSession'        =>  $allSession,
                'applications'       =>  $studentsArray,
                'unique_id'          =>  $request->unique_id,
                'section_teacher'    =>  $section_teacher,
                'show'               =>  5,
                'allClasses'         =>  $allClasses,
                'findManageAttendance'  =>  $findManageAttendance,
                'attendanceDate'     =>  $attendanceDate,
                'retrieveSectionID'  =>  $retrieveSectionID,
                'sectionID'          =>  $loginTable->user_id,
                'retrieveClassID'    =>  $retrieveClassID,
                'coreSubjects'       =>  $coreSubjects,
                'ElectiveSubjects'   =>  $ElectiveSubjects,
                'MILSubjects'        =>  $MILSubjects,
                'subjectID'          =>  null,
                'sessionID'          =>  null,
                'check_student_attendance_setting'  =>  $check_student_attendance_setting,
            ]);

        }


    }

    public  function showSearchStudent(Request $request, $unique_id, $subjectID, $sessionID){
        //dd($subjectID);
        $searchKey  =   $unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $unique_id,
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

        $allClasses = MyHelper::academic('classes',$this->currentSessionId);
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();
        $attendanceDate =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
        // dd($request->attendanceDate);
        $retrieveSectionID          =   AdmittedStudent::where([
            'id' => $loginTable->user_id
        ])->first();
        //dd($retrieveSectionID);

        $retrieveClassID = Section::where([
            'id' => $retrieveSectionID->section_id
        ])->first();
        //dd($retrieveClassID);

        $retriveClass = Clas::where([
            'id' => $retrieveClassID->classid
        ])->first();

        $retrieveSubjectSectionID       =   null;
        $allClassSubjects               =   null;
        $allClassSections               =   null;
        $allDepartmentClasses           =   null;

        $holiday    =   MyHelper::checkHoliday(Carbon::parse($request->attendanceDate)->format('Y-m-d'));
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"student")->get();
        $allDept                    =   Department::orderBy('name', 'asc')->get();
        $allSessions                =   ManageSession::where("type",'=',"student")->get();

        /*$studentGroupTypeID =   GroupType::where('group_type','student')->first();
        $studentFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_first_name')
            ->select('df.id')
            ->first();
        $studentFirstName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentFirstNameDFid->id)
            ->where('ads.section_id',$retrieveSectionID->section_id)
            ->where('ads.id',$loginTable->user_id)
            ->select('si.student_id','si.value','ads.roll_no')
            ->get();
        //dd($studentFirstName);
        $studentLastNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_last_name')
            ->select('df.id')
            ->first();

        $studentLastName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentLastNameDFid->id)
            ->where('ads.section_id',$retrieveSectionID->section_id)
            ->where('ads.id',$loginTable->user_id)
            ->select('si.student_id','si.value')
            ->get();*/

        $studentList = $students = MyHelper::singleUserDetail($loginTable->user_id, 'student');

        if($sessionID==null)
        {
            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',$subjectID],['sa.session_id','=',null],['sa.attendance_date','=',$attendanceDate]])
                ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id')
                ->get();
        }
        elseif($subjectID!==null && $sessionID!==null){
            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',$subjectID],['sa.session_id','=',$sessionID],['sa.attendance_date','=',$attendanceDate]])
                ->select('sa.attendance_status_id','sa.mark_thr','sa.teacher_id','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                ->get();
        }

        return view('attendance.attendance-manage_new',[
            'findManageAttendance'      =>  $findManageAttendance,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'allDept'                   =>  $allDept,
            'allSessions'               =>  $allSessions,
            /*'studentFirstName'          =>  $studentFirstName,
            'studentLastName'           =>  $studentLastName,*/
            'allStudentsAttendance'     =>  $allStudentsAttendance,
            'attendanceDate'            =>  $attendanceDate,
            'sectionID'                 =>  $retrieveSectionID->section_id,
            'subjectID'                 =>  $subjectID,
            'sessionID'                 =>  $sessionID,
            'sessionName'               =>  null,
            //'subjectName'               =>  $subjectName,
            'allClassSubjects'          =>  $allClassSubjects,
            'allClassSections'          =>  $allClassSections,
            'allDepartmentClasses'      =>  $allDepartmentClasses,
            'retrieveClassID'           =>  $retrieveClassID,
            'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
            /*'subID'                     =>  $request->subject,*/
            'show'                      =>  3,
            'allClasses'                =>  $allClasses,
            'holiday'   =>  $holiday,
            'unique_id' =>  $request->unique_id,
            'studentList' =>  $studentList,
            'retriveClass' => $retriveClass
        ]);
    }

    public  function showSessionSubjectSearchStudent(Request $request, $unique_id, $subjectID){
        //dd($subjectID);
        $searchKey  =   $unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $unique_id,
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

        $allClasses = MyHelper::academic('classes',$this->currentSessionId);
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();
        $attendanceDate =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
        // dd($request->attendanceDate);
        $retrieveSectionID          =   AdmittedStudent::where([
            'id' => $loginTable->user_id
        ])->first();
        //dd($retrieveSectionID);

        $retrieveClassID = Section::where([
            'id' => $retrieveSectionID->section_id
        ])->first();
        //dd($retrieveClassID);

        $retriveClass = Clas::where([
            'id' => $retrieveClassID->classid
        ])->first();

        $retrieveSubjectSectionID       =   null;
        $allClassSubjects               =   null;
        $allClassSections               =   null;
        $allDepartmentClasses           =   null;

        $holiday    =   MyHelper::checkHoliday(Carbon::parse($request->attendanceDate)->format('Y-m-d'));
        $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"student")->get();
        $allDept                    =   Department::orderBy('name', 'asc')->get();
        $allSessions                =   ManageSession::where("type",'=',"student")->get();

        /*$studentGroupTypeID =   GroupType::where('group_type','student')->first();
        $studentFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_first_name')
            ->select('df.id')
            ->first();
        $studentFirstName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentFirstNameDFid->id)
            ->where('ads.section_id',$retrieveSectionID->section_id)
            ->where('ads.id',$loginTable->user_id)
            ->select('si.student_id','si.value','ads.roll_no')
            ->get();
        //dd($studentFirstName);
        $studentLastNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_last_name')
            ->select('df.id')
            ->first();

        $studentLastName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentLastNameDFid->id)
            ->where('ads.section_id',$retrieveSectionID->section_id)
            ->where('ads.id',$loginTable->user_id)
            ->select('si.student_id','si.value')
            ->get();*/

        $studentList = $students = MyHelper::singleUserDetail($loginTable->user_id, 'student');

        $sessionName=ManageSession::get();


            $allStudentsAttendance=DB::table('student_attendances as sa')
                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
                ->where([['sa.subject_id','=',$subjectID],['sa.session_id','=',null],['sa.attendance_date','=',$attendanceDate]])
                ->select('sa.attendance_status_id','sa.teacher_id','sa.mark_thr','as.status_code','as.status_color','sa.student_id','sa.in_time','sa.out_time')
                ->get();


     //   dd($sessionName);

        return view('attendance.attendance-manage_new',[
            'findManageAttendance'      =>  $findManageAttendance,
            'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
            'allDept'                   =>  $allDept,
            'allSessions'               =>  $allSessions,
            /*'studentFirstName'          =>  $studentFirstName,
            'studentLastName'           =>  $studentLastName,*/
            'allStudentsAttendance'     =>  $allStudentsAttendance,
            'attendanceDate'            =>  $attendanceDate,
            'sectionID'                 =>  $retrieveSectionID->section_id,
            'subjectID'                 =>  $subjectID,
            'sessionID'                 =>  0,
            //'subjectName'               =>  $subjectName,
            'allClassSubjects'          =>  $allClassSubjects,
            'allClassSections'          =>  $allClassSections,
            'allDepartmentClasses'      =>  $allDepartmentClasses,
            'retrieveClassID'           =>  $retrieveClassID,
            'retrieveSubjectSectionID'  =>  $retrieveSubjectSectionID,
            /*'subID'                     =>  $request->subject,*/
            'show'                      =>  4,
            'allClasses'                =>  $allClasses,
            'holiday'   =>  $holiday,
            'sessionName' =>  $sessionName,
            'unique_id'  =>  $request->unique_id,
            'studentList'  =>  $studentList,
            'retriveClass' => $retriveClass
        ]);
    }

    public function studentAttendance(Request $request){
        $status = AttendanceStatus::join('student_attendances','student_attendances.attendance_status_id','attendance_statuses.id')
           /* ->where('student_attendances.student_id',$sId)*/
            ->whereMonth('student_attendances.attendance_date', Carbon::now()->subMonth()->month)
            ->whereYear('student_attendances.attendance_date', Carbon::now()->year)
            ->select('student_attendances.student_id','student_attendances.in_time','student_attendances.out_time','attendance_statuses.status_code','student_attendances.attendance_date')
            ->get();

        return view('students.attendance_new',[
            'status'                =>  $status,
        ]);
    }

    public function attendanceDashboard(Request $request){
        $student    =   [];

        //student female start
        $std_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "student_gender"
        ])->first(['id']);
        $std_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_std_female_all   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->get(['si.student_id']);
        foreach ($count_std_female_all as $fSKey=>$female){
            $check  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $female->student_id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_std_female_all[$fSKey]);
                }
            }
            else{
                unset($count_std_female_all[$fSKey]);
            }
        }

        $count_std_female   =   $count_std_female_all->count();
//        dd($count_std_female);
        //student female end
        //student male start
        $std_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_std_male_all   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->get(['si.student_id']);
        foreach ($count_std_male_all as $mSKey=>$male){
            $check  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $male->student_id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_std_male_all[$mSKey]);
                }
            }
            else{
                unset($count_std_male_all[$mSKey]);
            }
        }
        $count_std_male =   $count_std_male_all->count();
//        dd($count_std_male_all);
        //student male end

        //teacher female start
        $tea_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "teacher_gender"
        ])->first(['id']);
        $tea_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_tea_female_all   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->get(['tea.id']);
        foreach ($count_tea_female_all as $fT=>$female){
            $check  =   Login::where([
                'user_type' =>  "teacher",
                'user_id'   =>  $female->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_tea_female_all[$fT]);
                }
            }
            else{
                unset($count_tea_female_all[$fT]);
            }
        }

        $count_tea_female   =   $count_tea_female_all->count();
//        dd($count_tea_female);
        //teacher female end
        //teacher male start
        $tea_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_tea_male_all   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->get(['tea.id']);
        foreach ($count_tea_male_all as $mT=>$male){
            $check  =   Login::where([
                'user_type' =>  "teacher",
                'user_id'   =>  $male->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_tea_male_all[$mT]);
                }
            }
            else{
                unset($count_tea_male_all[$mT]);
            }
        }

        $count_tea_male =   $count_tea_male_all->count();
//        dd($count_tea_male);
        //teacher male end

        //staff female start
        $staff_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "staff_gender"
        ])->first(['id']);
        $staff_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_staff_female_all   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->get(['dfu.id']);

        foreach ($count_staff_female_all as $fS=>$female){
            $check  =   Login::where([
                'user_type' =>  "staff",
                'user_id'   =>  $female->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_staff_female_all[$fS]);
                }
            }
            else{
                unset($count_staff_female_all[$fS]);
            }
        }
        $count_staff_female =   $count_staff_female_all->count();

        //staff female end
        //staff male start
        $staff_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_staff_male_all   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->get(['dfu.id']);
        foreach ($count_staff_male_all as $mS=>$male){
            $check  =   Login::where([
                'user_type' =>  "staff",
                'user_id'   =>  $male->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_staff_male_all[$mS]);
                }
            }
            else{
                unset($count_staff_male_all[$mS]);
            }
        }
        $count_staff_male   =   $count_staff_male_all->count();

        //teacher male end


        $teacher = [];
        $staff = [];

        $student_present    =   null;
        $student_present_male   =   0;
        $student_present_female   =   0;
        $teacher_present_male   =   0;
        $teacher_present_female   =   0;
        $staff_present_female   =   0;
        $staff_present_male   =   0;
        $student_present_male_absent    =   0;
        $student_absent     =   null;
        $staff_present      =   null;
        $staff_absent       =   null;
        $teacher_present     =   null;

        //active users start
        $users = Active::users()->get();
        foreach ($users as $key=>$usr) {
            $login  =   Login::findOrFail($usr->user_id,['user_type','user_id']);
            $users[$key]->user_type =   $login->user_type;
        }
        $user['parents']    =   $users->where('user_type','parent')->count();
        $user['teachers']   =   $users->where('user_type','teacher')->count();
        $user['staffs']     =   $users->where('user_type','staff')->count();
        //active users end

        //student present today
        $today_date =   Carbon::now()->format('Y-m-d');
        $presentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "P"
        ])->first();
        $presentStatusCodeAbsent  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "A"
        ])->first();

        $std_male_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();
//            dd($std_male_ids);

        $student_present_male    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_male_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
//            dd($student_present_male);
        $std_male_ids_absent   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();

        if($presentStatusCodeAbsent){
            $student_present_male_absent    =   StudentAttendance::where([
                'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
                //'attendance_date'   =>  "2021-02-01",
                'attendance_status_id'  =>  $presentStatusCodeAbsent->id
            ])
                ->whereIn('student_id',$std_male_ids_absent)
                ->select('student_id')
                ->distinct('student_id')
                ->get();

            foreach ($student_present_male_absent as $fSKey=>$male){
                $check  =   Login::where([
                    'user_type' =>  "student",
                    'user_id'   =>  $male->student_id
                ])->first(['status']);
                if ($check){
                    if ($check->status<>"active"){
                        unset($student_present_male_absent[$fSKey]);
                    }
                }
                else{
                    unset($student_present_male_absent[$fSKey]);
                }
            }
        }
        $student_present_male_absent = $student_present_male_absent->count();

        $std_female_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();
//            dd($std_female_ids);

        $std_female_ids_absent   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();

        $student_present_female    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_female_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
//            dd($student_present_female);

        $absentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "A"
        ])->first();
        //student absent today
        $student_absent    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $absentStatusCode->id
        ])
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
        //dd($student_present);
        if($presentStatusCodeAbsent){
            $student_present_female_absent    =   StudentAttendance::where([
                'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
                'attendance_status_id'  =>  $presentStatusCodeAbsent->id
            ])
                ->whereIn('student_id',$std_female_ids_absent)
                ->select('student_id')
                ->distinct('student_id')
                ->get();

            foreach ($student_present_female_absent as $fSKey=>$female){
                $check  =   Login::where([
                    'user_type' =>  "student",
                    'user_id'   =>  $female->student_id
                ])->first(['status']);
                if ($check){
                    if ($check->status<>"active"){
                        unset($student_present_female_absent[$fSKey]);
                    }
                }
                else{
                    unset($student_present_female_absent[$fSKey]);
                }
            }
        }
        $student_present_female_absent = $student_present_female_absent->count();
        //teacher start
        $presentStatusCodeTeacher  =   AttendanceStatus::where([
            'type'          =>  "teacher",
            "status_code"   =>  "P"
        ])->first();
        $presentStatusCodeTeacherAbsent  =   AttendanceStatus::where([
            'type'          =>  "teacher",
            "status_code"   =>  "A"
        ])->first();

        $tea_male_ids   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $tea_male_ids_absent   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $teacher_present_male    =   TeacherAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeTeacher->id
        ])
            ->whereIn('teacher_id',$tea_male_ids)
            ->select('teacher_id')
            ->distinct('teacher_id')
            ->get()
            ->count();
//            dd($teacher_present_male);
        if($presentStatusCodeTeacherAbsent){
            $teacher_present_male_absent    =   TeacherAttendance::where([
                'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
                'attendance_status_id'  =>  $presentStatusCodeTeacherAbsent->id
            ])
                ->whereIn('teacher_id',$tea_male_ids_absent)
                ->select('teacher_id')
                ->distinct('teacher_id')
                ->get();

            foreach ($teacher_present_male_absent as $fSKey=>$male){
                $check  =   Login::where([
                    'user_type' =>  "teacher",
                    'user_id'   =>  $male->teacher_id
                ])->first(['status']);
                if ($check){
                    if ($check->status<>"active"){
                        unset($teacher_present_male_absent[$fSKey]);
                    }
                }
                else{
                    unset($teacher_present_male_absent[$fSKey]);
                }
            }

        }
        $teacher_present_male_absent = $teacher_present_male_absent->count();

        $tea_female_ids   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $tea_female_ids_absent   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $teacher_present_female    =   TeacherAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeTeacher->id
        ])
            ->whereIn('teacher_id',$tea_female_ids)
            ->select('teacher_id')
            ->distinct('teacher_id')
            ->get()
            ->count();
//            dd($teacher_present_female);
        if($presentStatusCodeTeacherAbsent){
            $teacher_present_female_absent    =   TeacherAttendance::where([
                'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
                'attendance_status_id'  =>  $presentStatusCodeTeacherAbsent->id
            ])
                ->whereIn('teacher_id',$tea_female_ids_absent)
                ->select('teacher_id')
                ->distinct('teacher_id')
                ->get();

            foreach ($teacher_present_female_absent as $fSKey=>$female){
                $check  =   Login::where([
                    'user_type' =>  "teacher",
                    'user_id'   =>  $female->teacher_id
                ])->first(['status']);
                if ($check){
                    if ($check->status<>"active"){
                        unset($teacher_present_female_absent[$fSKey]);
                    }
                }
                else{
                    unset($teacher_present_female_absent[$fSKey]);
                }
            }

        }
        $teacher_present_female_absent = $teacher_present_female_absent->count();
        //teacher end

        //staff start
        $presentStatusCodeStaff  =   AttendanceStatus::where([
            'type'          =>  "staff",
            "status_code"   =>  "P"
        ])->first();
        $presentStatusCodeStaffAbsent  =   AttendanceStatus::where([
            'type'          =>  "staff",
            "status_code"   =>  "A"
        ])->first();

        $staff_female_ids   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_female_ids_absent   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_present_female    =   StaffAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCodeStaff->id
        ])
            ->whereIn('staff_id',$staff_female_ids)
            ->select('staff_id')
            ->distinct('staff_id')
            ->get()
            ->count();
//            dd($staff_present_female);
        if($presentStatusCodeStaffAbsent){
            $staff_present_female_absent    =   StaffAttendance::where([
                'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
                //'attendance_date'   =>  "2021-02-01",
                'attendance_status_id'  =>  $presentStatusCodeStaffAbsent->id
            ])
                ->whereIn('staff_id',$staff_female_ids_absent)
                ->select('staff_id')
                ->distinct('staff_id')
                ->get();

            foreach ($staff_present_female_absent as $fSKey=>$female){
                $check  =   Login::where([
                    'user_type' =>  "staff",
                    'user_id'   =>  $female->staff_id
                ])->first(['status']);
                if ($check){
                    if ($check->status<>"active"){
                        unset($staff_present_female_absent[$fSKey]);
                    }
                }
                else{
                    unset($staff_present_female_absent[$fSKey]);
                }
            }
        }
        $staff_present_female_absent = $staff_present_female_absent->count();

        $staff_male_ids   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_male_ids_absent   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_present_male    =   StaffAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeStaff->id
        ])
            ->whereIn('staff_id',$staff_male_ids)
            ->select('staff_id')
            ->distinct('staff_id')
            ->get()
            ->count();
        if($presentStatusCodeStaffAbsent){
            $staff_present_male_absent    =   StaffAttendance::where([
                'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
                'attendance_status_id'  =>  $presentStatusCodeStaffAbsent->id
            ])
                ->whereIn('staff_id',$staff_male_ids_absent)
                ->select('staff_id')
                ->distinct('staff_id')
                ->get();

            foreach ($staff_present_male_absent as $fSKey=>$male){
                $check  =   Login::where([
                    'user_type' =>  "staff",
                    'user_id'   =>  $male->staff_id
                ])->first(['status']);
                if ($check){
                    if ($check->status<>"active"){
                        unset($staff_present_male_absent[$fSKey]);
                    }
                }
                else{
                    unset($staff_present_male_absent[$fSKey]);
                }
            }
        }
        $staff_present_male_absent = $staff_present_male_absent->count();

        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();

        $classes = DB::table('classes')
            ->where([ 'deleted_at' => null])
            ->get();
//             dd($classes);

        $sections =  DB::table('sections')
            ->join('session_sections','session_sections.section_id','sections.id')
            ->where([
                'session_sections.acc_session_id' => $this->currentSessionId,
                'session_sections.course_id' => null,
                'session_sections.deleted_at' => null,
                'sections.deleted_at' => null,
            ])->select('sections.id','sections.name','sections.classid','sections.code')
            ->get();
         // dd($sections);
        $subject = Subject::join('academic_link_subject_classes','academic_link_subject_classes.subject_id','subjects.id')
            ->where([
                'academic_link_subject_classes.acc_session_id' => $this->currentSessionId,
            ])
            ->select('subjects.id','subjects.name')
            ->distinct()
            ->get();

        $status_student = AttendanceStatus::where(['type' => 'student'])->get();
        $status_teacher = AttendanceStatus::where(['type' => 'teacher'])->get();
        $status_staff = AttendanceStatus::where(['type' => 'staff'])->get();

       // dd($status);
        return view('attendance.attendance-dashboard',[
            'student' => $student,
            'teacher' => $teacher,
            'staff' => $staff,
            'count_std_female' => $count_std_female,
            'student_present_female' => $student_present_female,
            'count_std_male' => $count_std_male,
            'student_present_male' => $student_present_male,
            'count_tea_female' => $count_tea_female,
            'teacher_present_female' => $teacher_present_female,
            'count_tea_male' => $count_tea_male,
            'teacher_present_male' => $teacher_present_male,
            'count_staff_female' => $count_staff_female,
            'staff_present_female' => $staff_present_female,
            'count_staff_male' => $count_staff_male,
            'staff_present_male' => $staff_present_male,
            'classes'          => $classes,
            'sections'         => $sections,
            'findManageAttendance'  => $findManageAttendance,
            'subject'  => $subject,
            'status_teacher'  => $status_teacher,
            'status_student'  => $status_student,
            'status_staff'  => $status_staff,
            'student_present'  =>  $student_present,
            'student_absent'   =>  $student_absent,
            'staff_present'    =>  $staff_present,
            'staff_absent'     =>  $staff_absent,
            'teacher_present'   =>  $teacher_present,
            'user'              =>  $user,
            'teacher_present_male_absent'           =>  $teacher_present_male_absent,
            'teacher_present_female_absent'           =>  $teacher_present_female_absent,
            'staff_present_female_absent'           =>  $staff_present_female_absent,
            'staff_present_male_absent'           =>  $staff_present_male_absent,
            'student_present_female_absent'           =>  $student_present_female_absent,
            'student_present_male_absent'           =>  $student_present_male_absent,
            /*'allClass'      => $allClass,
            'sessionClass'  => $sessionClass,*/
        ]);
    }

    public function attendanceView(Request $request){
     //  dd($request->all());
        $date =  Carbon::parse($request->date);
        $to_date =  Carbon::parse($request->to_date);
        $dateAbiIterate  =  Carbon::parse($request->date);
        $diff_start_end =   $date->diffInDays($to_date)+1;
        $dayDate  =  [];
        for($i=0;$i<$diff_start_end;$i++){
            $dayDate[]  =  $dateAbiIterate->format('Y-m-d');
            $dateAbiIterate->addDay('1');
        }

        $sections   =   [];
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  => $request->type
        ])->first();

        if($findManageAttendance->type=='student'){

            $sections_all_details   =   [];
            $statusss = $request->status;

            if (($findManageAttendance->subject_wise == 0) && ($findManageAttendance->session_wise == 0)) {
                foreach ($dayDate as $day) {
                    $days = StudentAttendance::where(['attendance_date' => $day])->first(['attendance_date']);
                    $new_date = [];
                    if ($request->section !== null) {
                        $sections_all = $request->section;
                        foreach ($sections_all as $key => $section) {

                            $section_details = Section::where('id', $section)->first(['id', 'name', 'code', 'status']);
                            $status_new = [];
                            // dd($section_details->section);
                            if ($request->status_student !== null) {
                                $status = AttendanceStatus::where(['status' => 'active'])
                                    ->whereIn('attendance_statuses.id', $request->status_student)
                                    /* ->where('attendance_statuses.id' , $request->status_student)*/
                                    ->get(['id', 'status_name', 'status_code', 'status_color']);

                                $section_details->section = $section;
                                $days['day'] = $day;

                                foreach ($status as $sKey => $sta) {
                                    /* if  not unmmarkk*/
                                    // dd($sta->id,$date,$section);
                                    $student_attendance = AdmittedStudent::join('student_attendances', 'student_attendances.student_id', 'admitted_students.id')
                                        ->where([
                                            'student_attendances.attendance_status_id' => $sta->id,
                                            'student_attendances.attendance_date' => $day,
                                            'admitted_students.section_id' => $section
                                        ])->get(['section_id', 'student_id', 'attendance_date', 'in_time', 'out_time']);

                                    $student_attendance_count = AdmittedStudent::join('student_attendances', 'student_attendances.student_id', 'admitted_students.id')
                                        ->where([
                                            'student_attendances.attendance_status_id' => $sta->id,
                                            'student_attendances.attendance_date' => $day,
                                            'admitted_students.section_id' => $section
                                        ])->count();

//dd($student_count);

                                    $studentAttendance = [];
                                    foreach ($student_attendance as $key_att => $att) {
                                        $check_active   =   MyHelper::retrieveUserStatus("student",$att->student_id);
                                        // dd($att->student_id);
                                        if($check_active->status=="active") {
                                            $student_name = MyHelper::singleUserDetail($att->student_id, 'student');
//dd($student_name);
                                            $studentAttendance[$key_att]['name'] = $student_name['first_name'] . ' ' .$student_name['middle_name'] . ' ' . $student_name['last_name'];
                                            $studentAttendance[$key_att]['unique_id'] = $student_name['id_no'];
                                            $studentAttendance[$key_att]['roll_number'] = $student_name['roll_number'];
                                            $studentAttendance[$key_att]['sec'] = $section;
                                            $studentAttendance[$key_att]['photo'] = $student_name['photo_thumbnail'];
                                            $studentAttendance[$key_att]['in_time'] = $att['in_time'];
                                            $studentAttendance[$key_att]['out_time'] = $att['out_time'];
                                        }
                                    }
                                    $names = array();
                                    foreach ($studentAttendance as  $key_val=>$val)
                                    {
                                        $names[$key_val] = $val['roll_number'];
                                    }
                                    array_multisort($names, SORT_ASC, $studentAttendance);

                                   // dd($studentAttendance);
                                    $status_new [] = (object)[
                                        'status_name' => $sta->status_name,
                                        'status_code' => $sta->status_code,
                                        'status_color' => $sta->status_color,
                                        'students' => $studentAttendance,
                                        'student_attendance_count' => $student_attendance_count,
                                        'section' => $section,
                                    ];
                                }
                            }

                            if ($statusss == "unmark") {
                                //  dd('aaaa');
                                $student_attendance_unmark = AdmittedStudent::where([
                                    'section_id' => $section
                                ])->get(['id', 'section_id']);

                                //  dd($student_attendance_unmark);

                                $student_Unassigned = [];
                                foreach ($student_attendance_unmark as $key_att => $att) {
                                    $attendance_unmark = StudentAttendance::where([
                                        'student_id' => $att->id,
                                        'attendance_date' => $day
                                    ])->first(['student_id', 'attendance_date', 'in_time', 'out_time']);
                                    $check_active   =   MyHelper::retrieveUserStatus("student",$att->id);
                                    if ($attendance_unmark == null) {
//dd($att->id);
                                        if($check_active->status=="active") {
                                            $student_name = MyHelper::singleUserDetail($att->id, 'student');
                                            //    dd($student_name);
                                            $student_Unassigned[$key_att]['name'] = $student_name['first_name'] . ' ' .$student_name['middle_name'] . ' ' . $student_name['last_name'];
                                            $student_Unassigned[$key_att]['unique_id'] = $student_name['id_no'];
                                            $student_Unassigned[$key_att]['roll_number'] = $student_name['roll_number'];
                                            $student_Unassigned[$key_att]['section'] = $section;
                                            $student_Unassigned[$key_att]['photo'] = $student_name['photo_thumbnail'];
                                        }
                                    }
                                }
                                $names = array();

                                foreach ($student_Unassigned as  $key_val=>$val)
                                {
                                    $names[$key_val] = $val['roll_number'];
                                }
                                array_multisort($names, SORT_ASC, $student_Unassigned);

                                $status_new[] = (object)[
                                    'status_name' => "unassigned",
                                    'section' => $section,
                                    'students' => $student_Unassigned,
                                    'status_code' => '',
                                    'status_color' => '',
                                ];

                            }

                            $new_date[] = (object)[
                                'status' => $status_new,
                                'date' => $day,
                                'day' =>Carbon::parse($day)->format('l'),
                                'section' => $section_details->code
                            ];
                        }
                    }

                    $days['date'] = $day;
                    $days['dates'] = $new_date;
                    $sections_all_details[] = $days;
                }
            }
           /* if (($findManageAttendance->subject_wise !== 0) && ($findManageAttendance->session_wise == 0)) {
                $section_details = Section::where('sections.id', $section)->first();
                $class_details = Clas::where('classes.id', $section_details->classid)->first();
                $subject = $request->subject;

                $sec['section_name'] = $section_details->name;
                $sec['class_name'] = $class_details->name;
                $sec['subject_name'] = $subject;
                $sec['students'] = MyHelper::allUsers('students_min', $this->currentSessionId, null, $section, null)['details'];
//                    $sections[] = $sec;

                $subjects = AcademicLinkSubjectClass::where([
                    'acc_session_id' => $this->currentSessionId,
                    'subject_id' => $request->subject,
                    'class_id' => $class_details->id,
                ])->first();
//                   dd($subjects);
                $sec['subject'] = $subjects;
                $sections[] = $sec;

//                dd($sections);
            }*/
         //   dd($sections_all_details);
            return view('attendance.attendance-view',[
                'findManageAttendance' => $findManageAttendance,
                'sections' => $sections,
                'date' => $date,
                'sections_all_details' => $sections_all_details,
                'statusss' => $statusss,
            ]);
        }

        elseif($findManageAttendance->type=='teacher'){
            $teacher_all_details   =   [];

            foreach ($dayDate as $day){
                $status_new =   [];
                $days = TeacherAttendance::where(['attendance_date' => $day])->first(['attendance_date']);

                    if($request->status_teacher!==null){
                        $status_tea = AttendanceStatus::where(['status' => 'active'])
                            ->whereIn('attendance_statuses.id' , $request->status_teacher)
                            ->get(['id','status_name','status_code','status_color']);
                        $days['day'] = $day;
                    foreach ($status_tea as $sKey => $sta) {
                        $status_tea->status   =   $sta;
                        $teacher_attendance = Teacher::join('teacher_attendances', 'teacher_attendances.teacher_id', 'teachers.id')
                            ->join('logins','logins.user_id','teachers.id')
                            ->where([
                                'teacher_attendances.attendance_status_id' => $sta->id,
                                'logins.status' => 'active',
                            ])
                            ->whereDate('teacher_attendances.attendance_date','=',$day)
                            ->get(['teacher_attendances.teacher_id', 'teacher_attendances.attendance_date','teacher_attendances.in_time','teacher_attendances.out_time']);

                        $teacher_attendance_count = Teacher::join('teacher_attendances', 'teacher_attendances.teacher_id', 'teachers.id')
                            ->join('logins','logins.user_id','teachers.id')
                            ->where([
                                'teacher_attendances.attendance_status_id' => $sta->id,
                                'logins.status' => 'active',
                            ])
                            ->whereDate('teacher_attendances.attendance_date','=',$day)
                            ->count();
                        foreach ($teacher_attendance as $key_att => $att) {
                            //stuntent name
                            //    dd($att->teacher_id);
                            $teacher_name = MyHelper::singleUserDetail($att->teacher_id, 'teacher');
//dd($student_name);
                            $teacher_attendance[$key_att]->name = $teacher_name['tea_full_name'];
                            $teacher_attendance[$key_att]->unique_id = $teacher_name['id_no'];
                        }
                        $status_new [] = (object)[
                            'status_name' => $sta->status_name,
                            'status_code' => $sta->status_code,
                            'status_color' => $sta->status_color,
                            'teachers' => $teacher_attendance,
                            'teachers_count' => $teacher_attendance_count,
                            'day' =>Carbon::parse($day)->format('l'),
                        ];
                    }

                }

                if($request->tea_status=="unmark"){
                    //    dd('aaaa');
                    $teacher_attendance_unmark = Teacher::join('logins','logins.user_id','teachers.id')
                        ->where([
                            'logins.status' => 'active',
                        ])->get(['teachers.id']);
                    // dd($teacher_attendance_unmark);

                    $teacher_Unassigned =   [];
                    foreach ($teacher_attendance_unmark as $key_att=>$att){
                        $attendance_unmark = TeacherAttendance::where([
                            'teacher_id' => $att->id,
                            'attendance_date' => $day
                        ])->first(['teacher_id','attendance_date','in_time','out_time']);
//dd($attendance_unmark);

                        if ($attendance_unmark==null){
//dd($att->id);
                            $teacher_name =  MyHelper::singleUserDetail($att->id,'teacher');
                            $teacher_Unassigned[$key_att]['name'] =  $teacher_name['tea_full_name'];
                            $teacher_Unassigned[$key_att]['unique_id'] =  $teacher_name['id_no'];
                        }

                    }

                    $status_new []  =   (object)[
                        'status_name' =>    "unassigned",
                        'teachers'=>    $teacher_Unassigned,
                        'teachers_count'=>    $teacher_Unassigned,
                        'status_code'=>    '',
                        'status_color'=>    '',
                        'day' =>Carbon::parse($day)->format('l'),
                    ];
                }

                $days['dates'] = $status_new;
                $teacher_all_details[] =   $days;

            }
        //    dd($teacher_all_details);

            return view('attendance.attendance-view',[
                'findManageAttendance' => $findManageAttendance,
                'teacher_all_details' => $teacher_all_details,
            ]);
        }

        elseif($findManageAttendance->type=='staff') {
            $staff_all_details   =   [];
                foreach ($dayDate as $day){
                    $status_new =   [];
                    $days = StaffAttendance::where(['attendance_date' => $day])->first(['attendance_date']);
                    if($request->status_staff!==null){
                        $status_sta = AttendanceStatus::where(['status' => 'active'])
                            ->whereIn('attendance_statuses.id' , $request->status_staff)
                            ->get(['id','status_name','status_code','status_color']);
                        $days['day'] = $day;
                        foreach ($status_sta as $sKey => $sta) {
                            $status_sta->status   =   $sta;
                            $staff_attendance = StaffAttendance::where([
                                'attendance_status_id' => $sta->id,
                                'attendance_date' => $day,
                            ])->get(['staff_id', 'attendance_date','in_time','out_time']);
                            //  dd($staff_attendance);
                            foreach ($staff_attendance as $key_att => $att) {
                                //stuntent name
                                //    dd($att->teacher_id);
                                $staff_name = MyHelper::singleUserDetail($att->staff_id, 'staff');
//dd($student_name);
                                $staff_attendance[$key_att]->name = $staff_name['first_name'] .' '. $staff_name['last_name'];
                                $staff_attendance[$key_att]->unique_id = $staff_name['id_no'];
                            }
                            $status_new [] = (object)[
                                'status_name' => $sta->status_name,
                                'status_color' => $sta->status_color,
                                'status_code' => $sta->status_code,
                                'staffs' => $staff_attendance,
                                'day' =>Carbon::parse($day)->format('l'),
                            ];
                        }
                    }

                    if($request->sta_status=="unmark"){
                        //    dd('aaaa');
                        $staff_attendance_unmark = MyHelper::allUsers('staffs');

                        // dd($staff_attendance_unmark);

                        $staff_Unassigned =   [];
                        foreach ($staff_attendance_unmark as $key_att=>$att){
                            $attendance_unmark = StaffAttendance::where([
                                'staff_id' => $att['id'],
                                'attendance_date' => $day
                            ])->first(['staff_id','attendance_date','in_time','out_time']);
//dd($attendance_unmark);

                            if ($attendance_unmark==null){
//dd($att->id);
                                $staff_name =  MyHelper::singleUserDetail($att['id'],'staff');
                                $staff_Unassigned[$key_att]['name'] =  $staff_name['first_name'].' '.$staff_name['last_name'];
                                $staff_Unassigned[$key_att]['unique_id'] =  $staff_name['id_no'];
                            }

                        }
                        //      dd($teacher_Unassigned);

                        $status_new []  =   (object)[
                            'status_name' =>    "unassigned",
                            'staffs'=>    $staff_Unassigned,
                            'status_code'=>    '',
                            'status_color'=>    '',
                            'day' =>Carbon::parse($day)->format('l'),
                        ];
                    }

                    $days['dates'] = $status_new;
                    $staff_all_details[] =   $days;
                }
            return view('attendance.attendance-view',[
                //'section_details' => $section_details,
                'findManageAttendance' => $findManageAttendance,
                'staff_all_details' => $staff_all_details,
            ]);
        }

    }

    public function attendanceDashboardNew(Request $request){
        $student    =   [];

        //student female start
        $std_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "student_gender"
        ])->first(['id']);
        $std_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_std_female_all   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->get(['si.student_id']);
        foreach ($count_std_female_all as $fSKey=>$female){
            $check  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $female->student_id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_std_female_all[$fSKey]);
                }
            }
            else{
                unset($count_std_female_all[$fSKey]);
            }
        }

        $count_std_female   =   $count_std_female_all->count();
//        dd($count_std_female);
        //student female end
        //student male start
        $std_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_std_male_all   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->get(['si.student_id']);
        foreach ($count_std_male_all as $mSKey=>$male){
            $check  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $male->student_id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_std_male_all[$mSKey]);
                }
            }
            else{
                unset($count_std_male_all[$mSKey]);
            }
        }
        $count_std_male =   $count_std_male_all->count();
//        dd($count_std_male_all);
        //student male end

        //teacher female start
        $tea_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "teacher_gender"
        ])->first(['id']);
        $tea_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_tea_female_all   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->get(['tea.id']);
        foreach ($count_tea_female_all as $fT=>$female){
            $check  =   Login::where([
                'user_type' =>  "teacher",
                'user_id'   =>  $female->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_tea_female_all[$fT]);
                }
            }
            else{
                unset($count_tea_female_all[$fT]);
            }
        }

        $count_tea_female   =   $count_tea_female_all->count();
//        dd($count_tea_female);
        //teacher female end
        //teacher male start
        $tea_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_tea_male_all   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->get(['tea.id']);
        foreach ($count_tea_male_all as $mT=>$male){
            $check  =   Login::where([
                'user_type' =>  "teacher",
                'user_id'   =>  $male->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_tea_male_all[$mT]);
                }
            }
            else{
                unset($count_tea_male_all[$mT]);
            }
        }

        $count_tea_male =   $count_tea_male_all->count();
//        dd($count_tea_male);
        //teacher male end

        //staff female start
        $staff_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "staff_gender"
        ])->first(['id']);
        $staff_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_staff_female_all   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->get(['dfu.id']);

        foreach ($count_staff_female_all as $fS=>$female){
            $check  =   Login::where([
                'user_type' =>  "staff",
                'user_id'   =>  $female->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_staff_female_all[$fS]);
                }
            }
            else{
                unset($count_staff_female_all[$fS]);
            }
        }
        $count_staff_female =   $count_staff_female_all->count();

        //staff female end
        //staff male start
        $staff_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_staff_male_all   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->get(['dfu.id']);
        foreach ($count_staff_male_all as $mS=>$male){
            $check  =   Login::where([
                'user_type' =>  "staff",
                'user_id'   =>  $male->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_staff_male_all[$mS]);
                }
            }
            else{
                unset($count_staff_male_all[$mS]);
            }
        }
        $count_staff_male   =   $count_staff_male_all->count();

        //teacher male end


        $teacher = [];
        $staff = [];

        $student_present    =   null;
        $student_present_male   =   0;
        $student_present_female   =   0;
        $teacher_present_male   =   0;
        $teacher_present_female   =   0;
        $staff_present_female   =   0;
        $staff_present_male   =   0;
        $student_absent     =   null;
        $staff_present      =   null;
        $staff_absent       =   null;
        $teacher_present     =   null;

        //active users start
        $users = Active::users()->get();
        foreach ($users as $key=>$usr) {
            $login  =   Login::findOrFail($usr->user_id,['user_type','user_id']);
            $users[$key]->user_type =   $login->user_type;
        }
        $user['parents']    =   $users->where('user_type','parent')->count();
        $user['teachers']   =   $users->where('user_type','teacher')->count();
        $user['staffs']     =   $users->where('user_type','staff')->count();
        //active users end

        //student present today
        $today_date =   Carbon::now()->format('Y-m-d');
        $presentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "P"
        ])->first();

        $std_male_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();
//            dd($std_male_ids);

        $student_present_male    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_male_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
//            dd($student_present_male);
        $std_female_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();
//            dd($std_female_ids);

        $student_present_female    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_female_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
//            dd($student_present_female);

        $absentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "A"
        ])->first();
        //student absent today
        $student_absent    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $absentStatusCode->id
        ])
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
        //dd($student_present);

        //teacher start
        $presentStatusCodeTeacher  =   AttendanceStatus::where([
            'type'          =>  "teacher",
            "status_code"   =>  "P"
        ])->first();
        $tea_male_ids   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $teacher_present_male    =   TeacherAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeTeacher->id
        ])
            ->whereIn('teacher_id',$tea_male_ids)
            ->select('teacher_id')
            ->distinct('teacher_id')
            ->get()
            ->count();
//            dd($teacher_present_male);

        $tea_female_ids   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $teacher_present_female    =   TeacherAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeTeacher->id
        ])
            ->whereIn('teacher_id',$tea_female_ids)
            ->select('teacher_id')
            ->distinct('teacher_id')
            ->get()
            ->count();
//            dd($teacher_present_female);

        //teacher end

        //staff start
        $presentStatusCodeStaff  =   AttendanceStatus::where([
            'type'          =>  "staff",
            "status_code"   =>  "P"
        ])->first();
        $staff_female_ids   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_present_female    =   StaffAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCodeStaff->id
        ])
            ->whereIn('staff_id',$staff_female_ids)
            ->select('staff_id')
            ->distinct('staff_id')
            ->get()
            ->count();
//            dd($staff_present_female);
        $staff_male_ids   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_present_male    =   StaffAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeStaff->id
        ])
            ->whereIn('staff_id',$staff_male_ids)
            ->select('staff_id')
            ->distinct('staff_id')
            ->get()
            ->count();

        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();

        $classes = DB::table('classes')
            ->where([ 'deleted_at' => null,])
            ->get();
//             dd($classes);

        $sections =  DB::table('sections')
            ->join('session_sections','session_sections.section_id','sections.id')
            ->where([
                'session_sections.acc_session_id' => $this->currentSessionId,
                'session_sections.course_id' => null,
                'session_sections.deleted_at' => null,
                'sections.deleted_at' => null,
            ])->select('sections.id','sections.name','sections.classid','sections.code')
            ->get();
        // dd($sections);
        $subject = Subject::join('academic_link_subject_classes','academic_link_subject_classes.subject_id','subjects.id')
            ->where([
                'academic_link_subject_classes.acc_session_id' => $this->currentSessionId,
            ])
            ->select('subjects.id','subjects.name')
            ->distinct()
            ->get();

        $tea_category = UserType::where(['user_type' => 'teacher'])->get(['id','category_type']);
        $sta_category = UserType::where(['user_type' => 'staff'])->get(['id','category_type']);

        $status_student = AttendanceStatus::where(['type' => 'student'])->get();
        $status_teacher = AttendanceStatus::where(['type' => 'teacher'])->get();
        $status_staff = AttendanceStatus::where(['type' => 'staff'])->get();

        // dd($status);
        return view('attendance.attendance-dashboard_new',[
            'student' => $student,
            'teacher' => $teacher,
            'staff' => $staff,
            'count_std_female' => $count_std_female,
            'student_present_female' => $student_present_female,
            'count_std_male' => $count_std_male,
            'student_present_male' => $student_present_male,
            'count_tea_female' => $count_tea_female,
            'teacher_present_female' => $teacher_present_female,
            'count_tea_male' => $count_tea_male,
            'teacher_present_male' => $teacher_present_male,
            'count_staff_female' => $count_staff_female,
            'staff_present_female' => $staff_present_female,
            'count_staff_male' => $count_staff_male,
            'staff_present_male' => $staff_present_male,
            'classes'          => $classes,
            'sections'         => $sections,
            'findManageAttendance'  => $findManageAttendance,
            'subject'  => $subject,
            'status_teacher'  => $status_teacher,
            'status_student'  => $status_student,
            'status_staff'  => $status_staff,
            'student_present'  =>  $student_present,
            'student_absent'   =>  $student_absent,
            'staff_present'    =>  $staff_present,
            'staff_absent'     =>  $staff_absent,
            'teacher_present'   =>  $teacher_present,
            'user'              =>  $user,
            'tea_category'      =>  $tea_category,
            'sta_category'      =>  $sta_category,
            /*'allClass'      => $allClass,
            'sessionClass'  => $sessionClass,*/
        ]);
    }

    public function attendanceDashboardNewStatus(Request $request){
        $student    =   [];

        //student female start
        $std_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "student_gender"
        ])->first(['id']);
        $std_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_std_female_all   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->get(['si.student_id']);
        foreach ($count_std_female_all as $fSKey=>$female){
            $check  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $female->student_id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_std_female_all[$fSKey]);
                }
            }
            else{
                unset($count_std_female_all[$fSKey]);
            }
        }

        $count_std_female   =   $count_std_female_all->count();
//        dd($count_std_female);
        //student female end
        //student male start
        $std_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_std_male_all   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->get(['si.student_id']);
        foreach ($count_std_male_all as $mSKey=>$male){
            $check  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $male->student_id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_std_male_all[$mSKey]);
                }
            }
            else{
                unset($count_std_male_all[$mSKey]);
            }
        }
        $count_std_male =   $count_std_male_all->count();
//        dd($count_std_male_all);
        //student male end

        //teacher female start
        $tea_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "teacher_gender"
        ])->first(['id']);
        $tea_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_tea_female_all   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->get(['tea.id']);
        foreach ($count_tea_female_all as $fT=>$female){
            $check  =   Login::where([
                'user_type' =>  "teacher",
                'user_id'   =>  $female->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_tea_female_all[$fT]);
                }
            }
            else{
                unset($count_tea_female_all[$fT]);
            }
        }

        $count_tea_female   =   $count_tea_female_all->count();
//        dd($count_tea_female);
        //teacher female end
        //teacher male start
        $tea_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_tea_male_all   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->get(['tea.id']);
        foreach ($count_tea_male_all as $mT=>$male){
            $check  =   Login::where([
                'user_type' =>  "teacher",
                'user_id'   =>  $male->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_tea_male_all[$mT]);
                }
            }
            else{
                unset($count_tea_male_all[$mT]);
            }
        }

        $count_tea_male =   $count_tea_male_all->count();
//        dd($count_tea_male);
        //teacher male end

        //staff female start
        $staff_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "staff_gender"
        ])->first(['id']);
        $staff_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_staff_female_all   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->get(['dfu.id']);

        foreach ($count_staff_female_all as $fS=>$female){
            $check  =   Login::where([
                'user_type' =>  "staff",
                'user_id'   =>  $female->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_staff_female_all[$fS]);
                }
            }
            else{
                unset($count_staff_female_all[$fS]);
            }
        }
        $count_staff_female =   $count_staff_female_all->count();

        //staff female end
        //staff male start
        $staff_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_staff_male_all   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->get(['dfu.id']);
        foreach ($count_staff_male_all as $mS=>$male){
            $check  =   Login::where([
                'user_type' =>  "staff",
                'user_id'   =>  $male->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_staff_male_all[$mS]);
                }
            }
            else{
                unset($count_staff_male_all[$mS]);
            }
        }
        $count_staff_male   =   $count_staff_male_all->count();

        //teacher male end


        $teacher = [];
        $staff = [];

        $student_present    =   null;
        $student_present_male   =   0;
        $student_present_female   =   0;
        $teacher_present_male   =   0;
        $teacher_present_female   =   0;
        $staff_present_female   =   0;
        $staff_present_male   =   0;
        $student_absent     =   null;
        $staff_present      =   null;
        $staff_absent       =   null;
        $teacher_present     =   null;

        //active users start
        $users = Active::users()->get();
        foreach ($users as $key=>$usr) {
            $login  =   Login::findOrFail($usr->user_id,['user_type','user_id']);
            $users[$key]->user_type =   $login->user_type;
        }
        $user['parents']    =   $users->where('user_type','parent')->count();
        $user['teachers']   =   $users->where('user_type','teacher')->count();
        $user['staffs']     =   $users->where('user_type','staff')->count();
        //active users end

        //student present today
        $today_date =   Carbon::now()->format('Y-m-d');
        $presentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "P"
        ])->first();

        $std_male_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();
//            dd($std_male_ids);

        $student_present_male    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_male_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
//            dd($student_present_male);
        $std_female_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();
//            dd($std_female_ids);

        $student_present_female    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_female_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
//            dd($student_present_female);

        $absentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "A"
        ])->first();
        //student absent today
        $student_absent    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $absentStatusCode->id
        ])
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
        //dd($student_present);

        //teacher start
        $presentStatusCodeTeacher  =   AttendanceStatus::where([
            'type'          =>  "teacher",
            "status_code"   =>  "P"
        ])->first();
        $tea_male_ids   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $teacher_present_male    =   TeacherAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeTeacher->id
        ])
            ->whereIn('teacher_id',$tea_male_ids)
            ->select('teacher_id')
            ->distinct('teacher_id')
            ->get()
            ->count();
//            dd($teacher_present_male);

        $tea_female_ids   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $teacher_present_female    =   TeacherAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeTeacher->id
        ])
            ->whereIn('teacher_id',$tea_female_ids)
            ->select('teacher_id')
            ->distinct('teacher_id')
            ->get()
            ->count();
//            dd($teacher_present_female);

        //teacher end

        //staff start
        $presentStatusCodeStaff  =   AttendanceStatus::where([
            'type'          =>  "staff",
            "status_code"   =>  "P"
        ])->first();
        $staff_female_ids   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_present_female    =   StaffAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCodeStaff->id
        ])
            ->whereIn('staff_id',$staff_female_ids)
            ->select('staff_id')
            ->distinct('staff_id')
            ->get()
            ->count();
//            dd($staff_present_female);
        $staff_male_ids   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_present_male    =   StaffAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeStaff->id
        ])
            ->whereIn('staff_id',$staff_male_ids)
            ->select('staff_id')
            ->distinct('staff_id')
            ->get()
            ->count();

        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();

        $classes = DB::table('classes')
            ->where([ 'deleted_at' => null,])
            ->get();
//             dd($classes);

        $sections =  DB::table('sections')
            ->join('session_sections','session_sections.section_id','sections.id')
            ->where([
                'session_sections.acc_session_id' => $this->currentSessionId,
                'session_sections.course_id' => null,
                'session_sections.deleted_at' => null,
                'sections.deleted_at' => null,
            ])->select('sections.id','sections.name','sections.classid','sections.code')
            ->get();
        // dd($sections);
        $subject = Subject::join('academic_link_subject_classes','academic_link_subject_classes.subject_id','subjects.id')
            ->where([
                'academic_link_subject_classes.acc_session_id' => $this->currentSessionId,
            ])
            ->select('subjects.id','subjects.name')
            ->distinct()
            ->get();

        $tea_category = UserType::where(['user_type' => 'teacher'])->get(['id','category_type']);
        $sta_category = UserType::where(['user_type' => 'staff'])->get(['id','category_type']);

        $status_student = AttendanceStatus::where(['type' => 'student'])->get();
        $status_teacher = AttendanceStatus::where(['type' => 'teacher'])->get();
        $status_staff = AttendanceStatus::where(['type' => 'staff'])->get();

        // dd($status);
        return view('attendance.attendance-dashboard_new_status',[
            'student' => $student,
            'teacher' => $teacher,
            'staff' => $staff,
            'count_std_female' => $count_std_female,
            'student_present_female' => $student_present_female,
            'count_std_male' => $count_std_male,
            'student_present_male' => $student_present_male,
            'count_tea_female' => $count_tea_female,
            'teacher_present_female' => $teacher_present_female,
            'count_tea_male' => $count_tea_male,
            'teacher_present_male' => $teacher_present_male,
            'count_staff_female' => $count_staff_female,
            'staff_present_female' => $staff_present_female,
            'count_staff_male' => $count_staff_male,
            'staff_present_male' => $staff_present_male,
            'classes'          => $classes,
            'sections'         => $sections,
            'findManageAttendance'  => $findManageAttendance,
            'subject'  => $subject,
            'status_teacher'  => $status_teacher,
            'status_student'  => $status_student,
            'status_staff'  => $status_staff,
            'student_present'  =>  $student_present,
            'student_absent'   =>  $student_absent,
            'staff_present'    =>  $staff_present,
            'staff_absent'     =>  $staff_absent,
            'teacher_present'   =>  $teacher_present,
            'user'              =>  $user,
            'tea_category'      =>  $tea_category,
            'sta_category'      =>  $sta_category,
            /*'allClass'      => $allClass,
            'sessionClass'  => $sessionClass,*/
        ]);
    }

    public function attendanceViewNew(Request $request)
    {
        //  dd($request->all());
        $date = Carbon::parse($request->date);
        $to_date = Carbon::parse($request->to_date);
        $dateAbiIterate = Carbon::parse($request->date);
        $diff_start_end = $date->diffInDays($to_date) + 1;
        $dayDate = [];
        for ($i = 0; $i < $diff_start_end; $i++) {
            $dayDate[] = [Carbon::parse($dateAbiIterate)->format('l'), $dateAbiIterate->format('d-m-Y')];
            $dateAbiIterate->addDay('1');
        }

        $findManageAttendance = ManageAttendance::where([
            'acc_session_id' => $this->currentSessionId,
            'type' => $request->type
        ])->first();

        $Tea_category = $request->tea_category;
        $Sta_category = $request->sta_category;

        if ($findManageAttendance->type == 'teacher') {
            foreach ($Tea_category as $key=>$cat) {
                $category = UserType::where(['id' => $cat])->first();
                $teacher = Teacher::join('logins','logins.user_id','teachers.id')
                    ->where([
                        'teachers.user_type_id' => $cat,
                        'logins.status'         => 'active',
                    ])
                    ->get(['teachers.id']);
                foreach ($teacher  as $key_tea=>$tea){
                    $check_active   =   MyHelper::retrieveUserStatus("teacher",$tea->id);

                    $teacher[$key_tea] = MyHelper::singleUserDetail($tea->id, 'teacher');

                }
                $teacher_all_details[] = (object)[
                    'teachers' => $teacher,
                    'category' => $category->category_type
                ];
            }
        // dd($teacher_all_details);

        return view('attendance.attendance-view_new', [
            'findManageAttendance' => $findManageAttendance,
            'teacher_all_details' => $teacher_all_details,
            'diff_start_end' => $diff_start_end,
            'dayDate' => $dayDate,
            'date' => $date,
            'to_date' => $to_date,
        ]);
    }
        elseif ($findManageAttendance->type == 'staff') {
            foreach ($Sta_category as $key=>$cat) {
                $category = UserType::where(['id' => $cat])->first();
                $staff = DynamicFieldUser::join('logins','logins.user_id','dynamic_field_users.id')
                    ->where([
                        'dynamic_field_users.user_type_id' => $cat,
                        'logins.status' => 'active',
                    ])->get(['dynamic_field_users.id']);
                foreach ($staff  as $key_tea=>$tea){
                    $staff[$key_tea] = MyHelper::singleUserDetail($tea->id,'staff');
                }
                $staff_all_details[] = (object)[
                    'staffs' => $staff,
                    'category' => $category->category_type
                ];
            }
         //   dd($staff_all_details);

        return view('attendance.attendance-view_new', [
            'findManageAttendance' => $findManageAttendance,
            'staff_all_details' => $staff_all_details,
            'diff_start_end' => $diff_start_end,
            'dayDate' => $dayDate,
            'date' => $date,
            'to_date' => $to_date,
        ]);
    }
        elseif($findManageAttendance->type=='student'){
            $sections_all_details   =   [];

            if (($findManageAttendance->subject_wise == 0) && ($findManageAttendance->session_wise == 0)) {
                if ($request->section !== null) {
                    $sections_all = $request->section;
                    foreach ($sections_all as $key_sec=>$section) {
                        $section_details = Section::where('id', $section)->first(['id', 'name', 'code', 'status']);
                        $students = MyHelper::allUsers('students', $this->currentSessionId, null, $section_details->id,null,'active');

                        $names = array();

                        foreach ($students['details'] as  $key_val=>$val)
                        {
                            $names[$key_val] = $val['roll_number'];
                        }
                        array_multisort($names, SORT_ASC, $students['details']);
                        $sections_all_details[] = (object)[
                            'students' => $students['details'],
                            'section' => $section_details->code
                        ];
                    }
                }
            }
        }
       // dd($sections_all_details);
        return view('attendance.attendance-view_new',[
                'findManageAttendance' => $findManageAttendance,
                'diff_start_end' => $diff_start_end,
                'dayDate' => $dayDate,
                'date' => $date,
                'to_date' => $to_date,
                'sections_all_details' => $sections_all_details,
            ]);
        }

    public function attendanceViewNewStatus(Request $request)
    {
        //  dd($request->all());
        $date = Carbon::parse($request->date);
        $to_date = Carbon::parse($request->to_date);
        $dateAbiIterate = Carbon::parse($request->date);
        $diff_start_end = $date->diffInDays($to_date) + 1;
        $dayDate = [];
        for ($i = 0; $i < $diff_start_end; $i++) {
            $dayDate[] = [Carbon::parse($dateAbiIterate)->format('l'), $dateAbiIterate->format('d-m-Y')];
            $dateAbiIterate->addDay('1');
        }

        $findManageAttendance = ManageAttendance::where([
            'acc_session_id' => $this->currentSessionId,
            'type' => $request->type
        ])->first();

        $Tea_category = $request->tea_category;
        $Sta_category = $request->sta_category;

        if ($findManageAttendance->type == 'teacher') {
            foreach ($Tea_category as $key=>$cat) {
                $category = UserType::where(['id' => $cat])->first();
                $teacher = Teacher::join('logins','logins.user_id','teachers.id')
                    ->where([
                        'teachers.user_type_id' => $cat,
                        'logins.status'         => 'active',
                    ])
                    ->get(['teachers.id']);
                foreach ($teacher  as $key_tea=>$tea){
                    $check_active   =   MyHelper::retrieveUserStatus("teacher",$tea->id);

                    $teacher[$key_tea] = MyHelper::singleUserDetail($tea->id, 'teacher');

                }
                $teacher_all_details[] = (object)[
                    'teachers' => $teacher,
                    'category' => $category->category_type
                ];
            }
        // dd($teacher_all_details);

        return view('attendance.attendance-view_new', [
            'findManageAttendance' => $findManageAttendance,
            'teacher_all_details' => $teacher_all_details,
            'diff_start_end' => $diff_start_end,
            'dayDate' => $dayDate,
            'date' => $date,
            'to_date' => $to_date,
        ]);
    }
        elseif ($findManageAttendance->type == 'staff') {
            foreach ($Sta_category as $key=>$cat) {
                $category = UserType::where(['id' => $cat])->first();
                $staff = DynamicFieldUser::join('logins','logins.user_id','dynamic_field_users.id')
                    ->where([
                        'dynamic_field_users.user_type_id' => $cat,
                        'logins.status' => 'active',
                    ])->get(['dynamic_field_users.id']);
                foreach ($staff  as $key_tea=>$tea){
                    $staff[$key_tea] = MyHelper::singleUserDetail($tea->id,'staff');
                }
                $staff_all_details[] = (object)[
                    'staffs' => $staff,
                    'category' => $category->category_type
                ];
            }
         //   dd($staff_all_details);

        return view('attendance.attendance-view_new', [
            'findManageAttendance' => $findManageAttendance,
            'staff_all_details' => $staff_all_details,
            'diff_start_end' => $diff_start_end,
            'dayDate' => $dayDate,
            'date' => $date,
            'to_date' => $to_date,
        ]);
    }
        elseif($findManageAttendance->type=='student'){
            $sections_all_details   =   [];

            if (($findManageAttendance->subject_wise == 0) && ($findManageAttendance->session_wise == 0)) {
                if ($request->section !== null) {
                    $sections_all = $request->section;
                    /*foreach ($sections_all as $key_sec=>$section) {*/
                        /*$section_details = Section::where('id', $section)->first(['id', 'name', 'code', 'status']);*/
                        $students = MyHelper::allUsers('students', $this->currentSessionId, null, null,null,'active');

                        $names = array();

                        foreach ($students['details'] as  $key_val=>$val)
                        {
                            $names[$key_val] = $val['roll_number'];
                        }
                        array_multisort($names, SORT_ASC, $students['details']);
                        $sections_all_details[] = (object)[
                            'students' => $students['details'],
                            /*'section' => $section_details->code*/
                        ];
                    /*}*/
                }
            }
        }
        //dd($sections_all_details);
        return view('attendance.attendance-view_new_status',[
                'findManageAttendance' => $findManageAttendance,
                'diff_start_end' => $diff_start_end,
                'dayDate' => $dayDate,
                'date' => $date,
                'to_date' => $to_date,
                'sections_all_details' => $sections_all_details,
            ]);
        }

    public function attendanceDashboardSingleUser(){
        $student    =   [];

        //student female start
        $std_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "student_gender"
        ])->first(['id']);
        $std_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_std_female_all   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->get(['si.student_id']);
        foreach ($count_std_female_all as $fSKey=>$female){
            $check  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $female->student_id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_std_female_all[$fSKey]);
                }
            }
            else{
                unset($count_std_female_all[$fSKey]);
            }
        }

        $count_std_female   =   $count_std_female_all->count();
//        dd($count_std_female);
        //student female end
        //student male start
        $std_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_std_male_all   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->get(['si.student_id']);
        foreach ($count_std_male_all as $mSKey=>$male){
            $check  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $male->student_id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_std_male_all[$mSKey]);
                }
            }
            else{
                unset($count_std_male_all[$mSKey]);
            }
        }
        $count_std_male =   $count_std_male_all->count();
//        dd($count_std_male_all);
        //student male end

        //teacher female start
        $tea_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "teacher_gender"
        ])->first(['id']);
        $tea_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_tea_female_all   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->get(['tea.id']);
        foreach ($count_tea_female_all as $fT=>$female){
            $check  =   Login::where([
                'user_type' =>  "teacher",
                'user_id'   =>  $female->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_tea_female_all[$fT]);
                }
            }
            else{
                unset($count_tea_female_all[$fT]);
            }
        }

        $count_tea_female   =   $count_tea_female_all->count();
//        dd($count_tea_female);
        //teacher female end
        //teacher male start
        $tea_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_tea_male_all   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->get(['tea.id']);
        foreach ($count_tea_male_all as $mT=>$male){
            $check  =   Login::where([
                'user_type' =>  "teacher",
                'user_id'   =>  $male->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_tea_male_all[$mT]);
                }
            }
            else{
                unset($count_tea_male_all[$mT]);
            }
        }

        $count_tea_male =   $count_tea_male_all->count();
//        dd($count_tea_male);
        //teacher male end

        //staff female start
        $staff_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "staff_gender"
        ])->first(['id']);
        $staff_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        $count_staff_female_all   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->get(['dfu.id']);

        foreach ($count_staff_female_all as $fS=>$female){
            $check  =   Login::where([
                'user_type' =>  "staff",
                'user_id'   =>  $female->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_staff_female_all[$fS]);
                }
            }
            else{
                unset($count_staff_female_all[$fS]);
            }
        }
        $count_staff_female =   $count_staff_female_all->count();

        //staff female end
        //staff male start
        $staff_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);
        $count_staff_male_all   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->get(['dfu.id']);
        foreach ($count_staff_male_all as $mS=>$male){
            $check  =   Login::where([
                'user_type' =>  "staff",
                'user_id'   =>  $male->id
            ])->first(['status']);
            if ($check){
                if ($check->status<>"active"){
                    unset($count_staff_male_all[$mS]);
                }
            }
            else{
                unset($count_staff_male_all[$mS]);
            }
        }
        $count_staff_male   =   $count_staff_male_all->count();

        //teacher male end


        $teacher = [];
        $staff = [];

        $student_present    =   null;
        $student_present_male   =   0;
        $student_present_female   =   0;
        $teacher_present_male   =   0;
        $teacher_present_female   =   0;
        $staff_present_female   =   0;
        $staff_present_male   =   0;
        $student_absent     =   null;
        $staff_present      =   null;
        $staff_absent       =   null;
        $teacher_present     =   null;

        //active users start
        $users = Active::users()->get();
        foreach ($users as $key=>$usr) {
            $login  =   Login::findOrFail($usr->user_id,['user_type','user_id']);
            $users[$key]->user_type =   $login->user_type;
        }
        $user['parents']    =   $users->where('user_type','parent')->count();
        $user['teachers']   =   $users->where('user_type','teacher')->count();
        $user['staffs']     =   $users->where('user_type','staff')->count();
        //active users end

        //student present today
        $today_date =   Carbon::now()->format('Y-m-d');
        $presentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "P"
        ])->first();

        $std_male_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();
//            dd($std_male_ids);

        $student_present_male    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_male_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
//            dd($student_present_male);
        $std_female_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_female_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();
//            dd($std_female_ids);

        $student_present_female    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_female_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
//            dd($student_present_female);

        $absentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "A"
        ])->first();
        //student absent today
        $student_absent    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $absentStatusCode->id
        ])
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();
        //dd($student_present);

        //teacher start
        $presentStatusCodeTeacher  =   AttendanceStatus::where([
            'type'          =>  "teacher",
            "status_code"   =>  "P"
        ])->first();
        $tea_male_ids   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_male_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $teacher_present_male    =   TeacherAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeTeacher->id
        ])
            ->whereIn('teacher_id',$tea_male_ids)
            ->select('teacher_id')
            ->distinct('teacher_id')
            ->get()
            ->count();
//            dd($teacher_present_male);

        $tea_female_ids   =   DB::table('teachers as tea')
            ->join('teacher_inserts as ti','tea.id','=','ti.teacher_id')
            ->where([
                'ti.dynamic_field_id'  =>  $tea_gender_dynamic_id->id,
                'ti.value'             =>  $tea_female_field_option->id,
                'tea.deleted_at'  =>  null,
                'ti.deleted_at'   =>  null
            ])->pluck('tea.id')->toArray();
        $teacher_present_female    =   TeacherAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeTeacher->id
        ])
            ->whereIn('teacher_id',$tea_female_ids)
            ->select('teacher_id')
            ->distinct('teacher_id')
            ->get()
            ->count();
//            dd($teacher_present_female);

        //teacher end

        //staff start
        $presentStatusCodeStaff  =   AttendanceStatus::where([
            'type'          =>  "staff",
            "status_code"   =>  "P"
        ])->first();
        $staff_female_ids   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_female_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_present_female    =   StaffAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCodeStaff->id
        ])
            ->whereIn('staff_id',$staff_female_ids)
            ->select('staff_id')
            ->distinct('staff_id')
            ->get()
            ->count();
//            dd($staff_present_female);
        $staff_male_ids   =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','=','dfud.user_id')
            ->where([
                'dfud.dynamic_field_id'  =>  $staff_gender_dynamic_id->id,
                'dfud.value'             =>  $staff_male_field_option->id,
                'dfu.user_type'  =>  "staff",
                'dfud.deleted_at'  =>  null,
                'dfu.deleted_at'   =>  null
            ])->pluck('dfu.id')->toArray();
        $staff_present_male    =   StaffAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCodeStaff->id
        ])
            ->whereIn('staff_id',$staff_male_ids)
            ->select('staff_id')
            ->distinct('staff_id')
            ->get()
            ->count();

        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();

        $classes = DB::table('classes')
            ->where([ 'deleted_at' => null,])
            ->get();
//             dd($classes);

        $sections =  DB::table('sections')
            ->join('session_sections','session_sections.section_id','sections.id')
            ->where([
                'session_sections.acc_session_id' => $this->currentSessionId,
                'session_sections.course_id' => null,
                'session_sections.deleted_at' => null,
                'sections.deleted_at' => null,
            ])->select('sections.id','sections.name','sections.classid','sections.code')
            ->get();
        // dd($sections);
        $subject = Subject::join('academic_link_subject_classes','academic_link_subject_classes.subject_id','subjects.id')
            ->where([
                'academic_link_subject_classes.acc_session_id' => $this->currentSessionId,
            ])
            ->select('subjects.id','subjects.name')
            ->distinct()
            ->get();

        $tea_category = UserType::where(['user_type' => 'teacher'])->get(['id','category_type']);
        $sta_category = UserType::where(['user_type' => 'staff'])->get(['id','category_type']);

        $status_student = AttendanceStatus::where(['type' => 'student'])->get();
        $status_teacher = AttendanceStatus::where(['type' => 'teacher'])->get();
        $status_staff = AttendanceStatus::where(['type' => 'staff'])->get();

        // dd($status);
        return view('attendance.attendance-dashboard_single_user',[
            'student' => $student,
            'teacher' => $teacher,
            'staff' => $staff,
            'count_std_female' => $count_std_female,
            'student_present_female' => $student_present_female,
            'count_std_male' => $count_std_male,
            'student_present_male' => $student_present_male,
            'count_tea_female' => $count_tea_female,
            'teacher_present_female' => $teacher_present_female,
            'count_tea_male' => $count_tea_male,
            'teacher_present_male' => $teacher_present_male,
            'count_staff_female' => $count_staff_female,
            'staff_present_female' => $staff_present_female,
            'count_staff_male' => $count_staff_male,
            'staff_present_male' => $staff_present_male,
            'classes'          => $classes,
            'sections'         => $sections,
            'findManageAttendance'  => $findManageAttendance,
            'subject'  => $subject,
            'status_teacher'  => $status_teacher,
            'status_student'  => $status_student,
            'status_staff'  => $status_staff,
            'student_present'  =>  $student_present,
            'student_absent'   =>  $student_absent,
            'staff_present'    =>  $staff_present,
            'staff_absent'     =>  $staff_absent,
            'teacher_present'   =>  $teacher_present,
            'user'              =>  $user,
            'tea_category'      =>  $tea_category,
            'sta_category'      =>  $sta_category,
            /*'allClass'      => $allClass,
            'sessionClass'  => $sessionClass,*/
        ]);
    }

    public function attendanceViewSingleUser(Request $request)
    {
     //     dd($request->all());
        $date = Carbon::parse($request->date);
        $to_date = Carbon::parse($request->to_date);
        $dateAbiIterate = Carbon::parse($request->date);
        $diff_start_end = $date->diffInDays($to_date) + 1;
        $sundays = intval($diff_start_end / 7) + ($date->format('N') + $diff_start_end % 7 >= 7);
        $tot_days = ($diff_start_end - $sundays) ;
        $Holiday = Holiday::whereBetween('date', [$date, $to_date])
           ->get();
        $Holidayss = 0;
        foreach ($Holiday as $Holi){
            $Holistart = new DateTime(Carbon::parse($Holi->date));
            if($Holi->end_date <> null) {
                if($Holi->start_date == $Holi->end_date) {
//                    dd($Holi,"a1");
                    $Holidayss += 1;
                    /*print $Holidayss." -a1</br>";*/
                }
                else {
                    $Holiend = new DateTime(Carbon::parse($Holi->end_date)->addDay(1));
                    if ($Holiend<$to_date){
                        $Holiend    =   $Holiend;
                    }
                    else{
                        $Holiend    =   $to_date;
                    }
                    $Holidays = $Holistart->diff($Holiend, true)->days;
                    $Holidayss += $Holidays;
//                    dd($Holi,$Holidays,$Holidayss,"a2");
                   /* print $Holidayss." -a2</br>";*/
                }
            }
            else{
//                dd($Holi,$Holidayss,"b");
                $Holidayss += 1;
               /* print $Holidayss." -b</br>";*/
            }
        }
        $total_days = $diff_start_end-$Holidayss ;
     //   dd($Holidayss);
        $dayDate = [];
        for ($i = 0; $i < $diff_start_end; $i++) {
            $dayDate[] = [Carbon::parse($dateAbiIterate)->format('l'), $dateAbiIterate->format('d-m-Y')];
            $dateAbiIterate->addDay('1');
        }

        $login = Login::where(['unique_id' => $request->unique_id])->first();

        $findManageAttendance = ManageAttendance::where([
            'acc_session_id' => $this->currentSessionId,
            'type' => $login->user_type
        ])->first();

        if ($findManageAttendance->type == 'teacher') {
            $students = MyHelper::singleUserDetail($login->user_id, 'teacher');
        }
        elseif ($findManageAttendance->type == 'staff') {
            $students = MyHelper::singleUserDetail($login->user_id, 'staff');
        }
        elseif($findManageAttendance->type=='student'){
            $students = MyHelper::singleUserDetail($login->user_id, 'student');
        }

//dd($students);
       /* $Tea_category = $request->tea_category;
        $Sta_category = $request->sta_category;

        if ($findManageAttendance->type == 'teacher') {
            foreach ($Tea_category as $key=>$cat) {
                $category = UserType::where(['id' => $cat])->first();
                $teacher = Teacher::where(['user_type_id' => $cat])->get();
                foreach ($teacher  as $key_tea=>$tea){
                    $teacher[$key_tea] = MyHelper::singleUserDetail($tea->id,'teacher');
                }
                $teacher_all_details[] = (object)[
                    'teachers' => $teacher,
                    'category' => $category->category_type
                ];
            }
            // dd($teacher_all_details);

            return view('attendance.attendance-view_new', [
                'findManageAttendance' => $findManageAttendance,
                'teacher_all_details' => $teacher_all_details,
                'diff_start_end' => $diff_start_end,
                'dayDate' => $dayDate,
                'date' => $date,
                'to_date' => $to_date,
            ]);
        }
        elseif ($findManageAttendance->type == 'staff') {
            foreach ($Sta_category as $key=>$cat) {
                $category = UserType::where(['id' => $cat])->first();
                $staff = DynamicFieldUser::where(['user_type_id' => $cat])->get();
                foreach ($staff  as $key_tea=>$tea){
                    $staff[$key_tea] = MyHelper::singleUserDetail($tea->id,'staff');
                }
                $staff_all_details[] = (object)[
                    'staffs' => $staff,
                    'category' => $category->category_type
                ];
            }
//            dd($staff_all_details);

            return view('attendance.attendance-view_new', [
                'findManageAttendance' => $findManageAttendance,
                'staff_all_details' => $staff_all_details,
                'diff_start_end' => $diff_start_end,
                'dayDate' => $dayDate,
                'date' => $date,
                'to_date' => $to_date,
            ]);
        }
        elseif($findManageAttendance->type=='student'){
            $sections_all_details   =   [];

            if (($findManageAttendance->subject_wise == 0) && ($findManageAttendance->session_wise == 0)) {
                if ($request->section !== null) {
                    $sections_all = $request->section;
                    foreach ($sections_all as $key_sec=>$section) {
                        $section_details = Section::where('id', $section)->first(['id', 'name', 'code', 'status']);
                        $students = MyHelper::allUsers('students', $this->currentSessionId, null, $section_details->id,null,'active');

                        $names = array();

                        foreach ($students['details'] as  $key_val=>$val)
                        {
                            $names[$key_val] = $val['roll_number'];
                        }
                        array_multisort($names, SORT_ASC, $students['details']);

                        $sections_all_details[] = (object)[
                            'students' => $students['details'],
                            'section' => $section_details->code
                        ];
                    }
                }
            }
        }*/
    //     dd($students);
        return view('attendance.attendance-view_single_user',[
            'findManageAttendance' => $findManageAttendance,
            'diff_start_end' => $diff_start_end,
            'dayDate' => $dayDate,
            'date' => $date,
            'to_date' => $to_date,
            'students' => $students,
            'total_days' => $total_days,
            'sundays' => $sundays,
        ]);
    }

}

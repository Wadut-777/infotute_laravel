<?php

namespace App\Http\Controllers\DeptClass;

use App\Http\Controllers\Controller;
use App\Http\Controllers\RFID\RFIDController;
use App\Login;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\AcademicSession\Category;
use App\models\AcademicSession\SessionCategory;
use App\models\AcademicSession\SessionClass;
use App\models\AcademicSession\SessionClassCategory;
use App\models\AcademicSession\SessionCourse;
use App\models\AcademicSession\SessionDepartment;
use App\models\AcademicSession\SessionSection;
use App\models\AcademicSession\SessionSpecialization;
use App\models\AcademicSession\SessionSubject;
use App\models\AssessmentGradings\AssessmentClassSubjectLink;
use App\models\Attendance\AttendanceStatus;
use App\models\Attendance\ManageAttendance;
use App\models\Attendance\StaffAttendance;
use App\models\Attendance\StudentAttendance;
use App\models\Attendance\TeacherAttendance;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\Department;
use App\models\Clas;
use App\models\DynamicField;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Events\Event;
use App\models\Events\EventCategory;
use App\models\FieldOption;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceFeeTax;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceInvoiceItemTax;
use App\models\Finance\FinanceInvoicePayment;
use App\models\Finance\FinanceInvoiceStudentItemDiscount;
use App\models\GroupType;
use App\models\Library\BookCopy;
use App\models\Library\BookIssue;
use App\models\Library\LibraryMember;
use App\models\Mails\SentMail;
use App\models\Notice\Notice;
use App\models\Parents\ParentGuardian;
use App\models\PreAdmissions\PreAdmissionSubmission;
use App\models\RFID\AttendReport;
use App\models\RFID\DailyAttendanceUser;
use App\models\RFID\RfidControl;
use App\models\Section;
use App\models\Settings\OnlineStatus;
use App\models\Settings\OrganizationSettings;
use App\models\SMS\SentSMS;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Students\Incident;
use App\models\Students\RollNoDynamic;
use App\models\Students\RoutineCheckUp;
use App\models\Students\StudentInsert;
use App\models\Subject;
use App\models\Teachers\Teacher;
use App\models\Teachers\TeacherAttachment;
use App\models\Teachers\TeacherInsert;
use App\OnlineAttendance;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use MaddHatter\LaravelFullcalendar\Calendar;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Vinkla\Hashids\Facades\Hashids;
use Validator;
use App\models\Subject\SubjectCategory;
use App\models\Subject\ClassSubjectCategory;
use Active;


class DeptClassController extends Controller{

    public function __construct(){
//        dd(Auth::user()==null);
        /*if (Auth::user()==null){
            Session::flush('parent_mobile');
            Session::flush('parent_mobile_otp');
            Auth::logout();
            Session::remove('password_hash');
            return redirect()->route('login');
        }*/
//        $this->currentSessionId =   null;
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
//            dd("a",Session::get('acc_session'));
            $this->currentSessionId = Session::get('acc_session');
//            dd($this->currentSessionId,Session::get('acc_session'));
            if ( $this->currentSessionId==null){
//                dd('ss');
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            $this->user  =   Auth::id();
//            dd($this->currentSessionId);
            MyHelper::checkOnline($this->user);
            return $next($request);
        });

        /*if (MyHelper::currentAcademicSessionId()<>null){
            $this->currentSessionId = Session::get('acc_session');
            dd($this->currentSessionId);
        }
        else {
            $this->currentSessionId = MyHelper::currentSessionId();
        }*/
//        dd($this->currentSessionId);
//        dd(session::get('acc_session'));


    }

    public function getInformativeDashboardDetail(){
        $studentDetail = MyHelper::allUsers('students',$this->currentSessionId);
        $users  =   [];
        foreach($studentDetail['details'] as $birthday) {
            if ($birthday['dob'] == \Carbon\Carbon::now()->format('Y-m-d')) {
                $user['first_name'] = $birthday['first_name'];
                $user['last_name']  = $birthday['last_name'];

                $users[]    =   $user;
            }
        }
        return response()->json([
            'status'    =>  'success',
            'users'     =>  $users
        ]);
    }

    public function dashboard()
    {

//        $allSessions  =   AcademicSession::whereDate('end_date','>',\Carbon\Carbon::now())->get();
//        dd($allSessions,'aa',$this->currentSessionId);
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "teacher"
        ])->first();
        //dd($findManageAttendance);
        $userName = Auth::user();
        $section = [];
        $todays = [];
        $timeTable = [];
        $timeSets = [];
        $attendance = [];
        $todayDate = Carbon::now()->format('Y-m-d');

        if($userName->user_type == "student")
        {
            $sectionId = AdmittedStudent::where(['id' => $userName->user_id])->first();
            $sectionTimeSetId   =   SectionTimeSet::where([
                'section_id'    =>  $sectionId->section_id,
                'acc_session_id'    =>  $this->currentSessionId
            ])->first();

            $timeSets = TimeSetPeriod::where([
                            'time_set_id'   =>  $sectionTimeSetId->time_sets_id
                        ]) ->orderBy('start_time','ASC')->get();

            $attendance = DB::table('section_time_tables')
                ->join('student_attendances','student_attendances.day_period_id','section_time_tables.id')
                ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                ->where([
                    'section_time_tables.section_id' => $sectionId->section_id,
                    'section_time_tables.date' => $todayDate,
                    'student_attendances.student_id' => $userName->user_id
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
                'student_id' => $userName->user_id,
                'acc_session_id' => $this->currentSessionId,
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
//            dd($timeTable,$timeSets);
        }
        elseif ($userName->user_type == "teacher")
        {
            if ($findManageAttendance == null){
                dd('No Record found in manage_attendances table');
            }
            $section = DB::table('section_time_tables')
                ->join('time_set_periods','time_set_periods.id','section_time_tables.period_id')
                ->join('subjects','subjects.id','section_time_tables.subject_id')
                ->join('school_rooms','school_rooms.id','section_time_tables.room_id')
                ->join('sections','sections.id','section_time_tables.section_id')
                ->join('classes','classes.id','sections.classid')
                ->where(['section_time_tables.teacher_id' => $userName->user_id,'section_time_tables.date' => $todayDate,
                    'section_time_tables.deleted_at'    =>  null
                    ])
                ->select(
                    'section_time_tables.*',
                    'subjects.name as subject',
                    'time_set_periods.*',
                    'subjects.name as subject',
                    'school_rooms.room_number',
                    'section_time_tables.id',
                    'sections.name as section_name',
                    'sections.code as section_code',
                    'classes.name as class_name',
                    'classes.code as class_code'
                )
                ->get();

        }


        /*$student = DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->where([
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null
            ])
            ->get();*/
        $student    =   [];
//        $student    =   MyHelper::allUsers('students_min',$this->currentSessionId)['details'];
//        dd($student);
        //student female start
     /*   $std_gender_dynamic_id  =   DynamicField::where([
            'field_id'  =>  "student_gender"
        ])->first(['id']);
        $std_female_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Female"
        ])->first(['id']);
        /*$count_std_female_all   =   DB::table('academic_student_sessions as ass')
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
        }*/

//        $count_std_female   =   $count_std_female_all->count();
        $count_std_female   =   0;
//        dd($count_std_female);
        //student female end
        //student male start
       /* $std_male_field_option    =   FieldOption::where([
            'dynamic_field_id'  =>  $std_gender_dynamic_id->id,
            'option_name'       =>  "Male"
        ])->first(['id']);*/
        /*$count_std_male_all   =   DB::table('academic_student_sessions as ass')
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
        $count_std_male =   $count_std_male_all->count();*/
        $count_std_male =   0;
//        dd($count_std_male_all);
        //student male end

        //teacher female start
        /*$tea_gender_dynamic_id  =   DynamicField::where([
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
//        dd($count_staff_female);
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
        $count_staff_male   =   $count_staff_male_all->count();*/
//        dd($count_staff_male);
        //staff male end


        $teacher = [];
//        $teacher = MyHelper::allUsers('teachers');
//        $teacher = Teacher::where('status','active')->get();

        $staff = [];
//        $staff = MyHelper::allUsers('staffs');
//        $staff = DynamicFieldUser::where(['user_type' => 'staff','status' => 'active'])->get();

      /*  $library = [];
        $libraryIssue = [];
        $libraryAvailable = 0;
        $libraryPending = [];*/
        $student_present    =   null;
       /* $student_present_male   =   0;
        $student_present_male_absent    =   0;
        $student_present_female   =   0;
        $student_present_female_absent    =   0;
        $teacher_present_male   =   0;
        $teacher_present_male_absent   =   0;
        $teacher_present_female   =   0;
        $teacher_present_female_absent   =   0;
        $staff_present_female   =   0;
        $staff_present_female_absent    =   0;
        $staff_present_male   =   0;
        $staff_present_male_absent    =   0;*/
        $student_absent     =   null;
        $staff_present      =   null;
        $staff_absent       =   null;
        $teacher_present     =   null;
        /*$libraryIssue     =   [];
        $libraryPending     =   [];*/
        $grandInvoiceAmount         = 0;
        $grandInvoiceAmountReceived = 0;
        //dd('before invoice');
        if (Auth::user()->hasPermissionTo('finance-write')||Auth::user()->user_type=="super_admin") {
            //finance start
            /*$allInvoices = FinanceInvoice::where([
                'status' => 'active',
            ])->get();
            foreach ($allInvoices as $singIn) {
                $invoice_tot = MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
                $invoice_tot_paid = MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));
                $grandInvoiceAmount += $invoice_tot;
                $grandInvoiceAmountReceived += $invoice_tot_paid;
            }*/
            //finance end
        }
        //dd('after invoice');

        //active users start
        /*$users = Active::users()->get();
        foreach ($users as $key=>$usr) {
            $login  =   Login::findOrFail($usr->user_id,['user_type','user_id']);
            $users[$key]->user_type =   $login->user_type;
        }
        $user['parents']    =   $users->where('user_type','parent')->count();
        $user['teachers']   =   $users->where('user_type','teacher')->count();
        $user['staffs']     =   $users->where('user_type','staff')->count();*/
        //active users end

        //school calender start
        $events =   EventCategory::join('events as eve','event_categories.id','=','eve.category_id')
                    //->orderBy('start_date','DESC')
                    ->whereDate('eve.start_date','<=', Carbon::today())
                    ->whereDate('eve.end_date','>=', Carbon::today())
                    ->get(['eve.title','event_categories.category','eve.start_time','eve.end_time','eve.start_date','eve.end_date']);
//        dd($events);
        $notices =   Notice::whereDate('start_date','<=', Carbon::today())
                    ->whereDate('end_date','>=', Carbon::today())
                    ->get(['title','start_date as start_time','end_date as end_time',DB::raw("'notice' as category")]);
        $events =   $events->concat($notices)->sortByDesc('start_time');
   //     dd($events);
//        dd($events->isEmpty());
        if ($events->isEmpty()){
            $events =   EventCategory::join('events as eve','event_categories.id','=','eve.category_id')
                ->latest('eve.created_at')->limit(10)
                ->get(['eve.title','event_categories.category','eve.start_time','eve.end_time','eve.start_date','eve.end_date']);
       // dd($events);
            $notices =   Notice::latest()->limit(10)
                ->get(['title','start_date as start_time','end_date as end_time',DB::raw("'notice' as category")]);
            $events =   $events->concat($notices)->sortByDesc('start_time');
        }

        $myevents      =   [];
        $allEvents   =   Event::orderBy('start_date','ASC')->get();
//        dd("$allEvents");
        foreach ($allEvents as $singleEvent)
        {
            $myevents[]  =  Calendar::event(
                "$singleEvent->title",
                false,
                "$singleEvent->start_date".'T'."$singleEvent->start_time",
                "$singleEvent->end_date".'T'."$singleEvent->end_time",
                "event"."$singleEvent->id",
                [
                    'url' => route('events',$singleEvent->id),
                    'color' =>  $singleEvent->event_color
                ]
            );
        }
        $calendar   =   \Calendar::addEvents($myevents)
            ->setOPtions([
                'firstday' => 1
            ])->setCallbacks([

            ]);
     //   dd($events);
//        dd($calendar);
        //school calender end
        //online start
        /*$online_users   =   OnlineStatus::where('updated_at', '>', Carbon::now()->subMinute(5))->get(['login_id','device']);

        $online_users_web = 0;
        $online_users_android = 0;

        $online_users_count_web   =   OnlineStatus::where('updated_at', '>', Carbon::now()->subMinute(5))
            ->where(['device' => 'laravel'])->get();
        foreach ($online_users_count_web as $key_web=>$user){
            $login  =   Login::findOrFail($user->login_id,['user_type','user_id']);
            if ($login->user_type<>"super_admin"&&$login->user_type<>"pre-admission"){
                $online_users_web   =  $key_web;
            }
        }

        $online_users_count_android   =   OnlineStatus::where('updated_at', '>', Carbon::now()->subMinute(5))
            ->where(['device' => 'android'])->get();
        foreach ($online_users_count_android as $key_android=>$user){
            $login  =   Login::findOrFail($user->login_id,['user_type','user_id']);
            if ($login->user_type<>"super_admin"&&$login->user_type<>"pre-admission"){
                $online_users_android   =   OnlineStatus::where('updated_at', '>', Carbon::now()->subHour())
                    ->where(['device' => 'android'])->count();
            }
        }
     //   dd($online_users_android);
//        dd($online_users,Carbon::now()->subHour()->toDateString().' '.Carbon::now()->subHour()->toTimeString());
        $online_users_active    =   [];

        foreach ($online_users as $user){
            $login  =   Login::findOrFail($user->login_id,['user_type','user_id']);
//dd($login->user_type);

            if ($login->user_type<>"super_admin"&&$login->user_type<>"pre-admission"){
                $usr_details    =   (object)MyHelper::singleUserDetail($login->user_id,$login->user_type);
                if ($login->user_type=="parent"){
//                    dd($usr_details->father_image);
                    if ($usr_details->father_image<>null) {
                        if (Storage::disk('public')->exists('parents/photos_thumbnails/' . $usr_details->father_image)) {
                            $single_user['photo_thumbnail'] = asset('/storage/parents/photos_thumbnails/' . $usr_details->father_image);
                        } else {
                            $single_user['photo_thumbnail'] = asset('/storage/parents/photos/' . $usr_details->father_image);
                        }
                    }
                    else{
                        $single_user['photo_thumbnail'] = asset('/storage/male.jpg');
                    }
                    $online_user   =   (object)[
                        'name'  => $usr_details->father_name,
                        'type'  =>  $login->user_type,
                        'photo' =>  $single_user['photo_thumbnail'],
                        'device' =>  $user->device
                    ];
                }
                //teacher and staff
                else{
                    $online_user   =   (object)[
                        'name'  => $usr_details->first_name. " ". $usr_details->last_name ,
                        'type'  =>  $login->user_type,
                        'photo' =>  $usr_details->photo_thumbnail,
                        'device' =>  $user->device,
                    ];
                }
                $online_users_active[]    =   $online_user;

            }
        }*/
        //online end
        //birthday start
      /*  $today_month_day    =   Carbon::now()->format('m-d');
        $all_birthday_users =   [];
        $studentGroupTypeID   =   GroupType::where('group_type', 'student')->first();
        $studentDobId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_dob')
            ->select('df.id')
            ->first();
//        dd($studentDobId->id);
        $std_users= collect();
        $std_users  =   DB::table('academic_student_sessions as ass')
                        ->join('admitted_students as admStd','ass.id','=','admStd.session_id')
                        ->join('student_inserts as si','admStd.id','=','si.student_id')
                        ->where([
                            'ass.deleted_at' =>  null,
                            'admStd.deleted_at' =>  null,
                            'si.deleted_at' =>  null,
                            'si.dynamic_field_id'   =>  $studentDobId->id,
                            'ass.session_id'    =>  $this->currentSessionId
                        ])
                        ->where('si.value','LIKE','%'.$today_month_day)
                        ->get(['si.student_id']);
//        dd($std_users);
        foreach ($std_users as $key=>$usr){
//            dd($usr->student_id);
            $usr    =   (object)MyHelper::singleUserDetail($usr->student_id,"student");
//            dd($usr);
            $std_users[$key]->name  =   $usr->first_name." ".$usr->last_name;
            $std_users[$key]->type  =   "student";
            $std_users[$key]->photo  =   $usr->photo_thumbnail;
        }
        $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
        $teacherDobId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
//            ->where('df.label_name','Date of Birth')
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
            ->get(['ti.teacher_id']);
//        dd($tea_users);
//        dd('aawwww',$this->currentSessionId);
        foreach ($tea_users as $key=>$usr){
            $usr    =   (object)MyHelper::singleUserDetail($usr->teacher_id,"teacher");
//            dd($usr);
            $tea_users[$key]->name  =   $usr->first_name." ".$usr->last_name;
            $tea_users[$key]->type  =   "teacher";
            $tea_users[$key]->photo  =   $usr->photo_thumbnail;
        }
//        dd($tea_users->toArray(),$std_users->toArray());
//        dd('aawrrrw',$this->currentSessionId);
        $all_birthday_users =   array_merge($tea_users->toArray(),$std_users->toArray());*/
        //dd($all_birthday_users);
        //birthday end
        //attendance start
        $student_attendance =   StudentAttendance::whereDate('in_time',Carbon::now()->format('Y-m-d'))
            ->where('in_time','<>',null)->latest()->limit(10)->get(['id','in_time','student_id','out_time']);
//        dd($student_attendance);
        if($student_attendance->isEmpty()){
            $student_attendance =   StudentAttendance::latest()->where('in_time','<>',null)->limit(10)->get(['in_time','student_id','out_time']);
        }
        foreach ($student_attendance as $key=>$std){
            $usr    =   (object)MyHelper::singleUserDetail($std->student_id,"student");
            $student_attendance[$key]->name  =   $usr->first_name." ".$usr->middle_name." ".$usr->last_name;
            $student_attendance[$key]->type  =   "student";
            $student_attendance[$key]->photo  =   $usr->photo_thumbnail;
            $student_attendance[$key]->class_section  =   $usr->class_section;
        }
//        dd($student_attendance);
        //attendance end
        //finance today start
        $finance_invoice_payment    =   FinanceInvoicePayment::latest()->limit(10)->get(['paid_amount','invoice_id','paid_by','payment_method','payment_date']);
//        dd($finance_invoice_payment);
        foreach ($finance_invoice_payment as $key=>$payment){
            try {
                $invoice = FinanceInvoice::findOrFail($payment->invoice_id);
                if ($invoice->type == "student") {
                    $usr = (object)MyHelper::singleUserDetail($invoice->type_id, $invoice->type);
                    $finance_invoice_payment[$key]->name = $usr->first_name . " " . $usr->last_name;
                    $finance_invoice_payment[$key]->type = $invoice->type;
                    $finance_invoice_payment[$key]->photo = $usr->photo_thumbnail;
                    $finance_invoice_payment[$key]->class_section = $usr->class_section;
                } else {
                    unset($finance_invoice_payment[$key]);
                }
            }
            catch (\Exception $e){
                unset($finance_invoice_payment[$key]);
            }
        }
//        dd($finance_invoice_payment);
        //finance today end
        //approval start
        $approval   =   DB::table('leaves as l')
                        ->join('leave_managements as lm','l.id','=','lm.leave_type_id')
                        ->join('leave_requests as lr','lr.l_m_id','=','lm.id')
                        ->where([
                            'l.deleted_at'  =>  null,
                            'lm.deleted_at'  =>  null,
                            'lr.deleted_at'  =>  null,
                            'lr.status'     =>  "pending"
                        ])
                        ->get(['l.leave_short_name','lm.user_type','lm.user_id','lr.date_from','lr.date_till','lr.status','lr.reason','lr.id']);
        foreach ($approval as $key=>$app){
            $usr    =   (object)MyHelper::singleUserDetail($app->user_id,$app->user_type);
//            dd($usr);
            $approval[$key]->name  =   $usr->first_name." ".$usr->last_name;
            $approval[$key]->photo  =   $usr->photo_thumbnail;
        }
        $approval_students   =   DB::table('student_leave_requests as lr')
            ->where([
                'lr.deleted_at'  =>  null,
                'lr.acc_session_id' =>  $this->currentSessionId,
                'lr.status'     =>  "pending"
            ])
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
//        dd($approval_students);
        //approval end

        //student present today
        $today_date =   Carbon::now()->format('Y-m-d');
       /* $presentStatusCode  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "P"
        ])->first();
        $presentStatusCodeAbsent  =   AttendanceStatus::where([
            'type'          =>  "student",
            "status_code"   =>  "A"
        ])->first();

        /*$std_male_ids   =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->join('student_inserts as si','ads.id','=','si.student_id')
            ->where([
                'si.dynamic_field_id'  =>  $std_gender_dynamic_id->id,
                'si.value'             =>  $std_male_field_option->id,
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null,
                'si.deleted_at'   =>  null
            ])->pluck('ads.id')->toArray();*/

        /*$std_male_ids_absent   =   DB::table('academic_student_sessions as ass')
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
//            dd($std_male_ids);*/

        /*$student_present_male    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            //'attendance_date'   =>  "2021-02-01",
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_male_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();*/
        $student_present_male   =   0;
        /*if($presentStatusCodeAbsent){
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
        }*/
//        $student_present_male_absent = $student_present_male_absent->count();
        $student_present_male_absent = 0;

//            dd($student_present_male);
        /*$std_female_ids   =   DB::table('academic_student_sessions as ass')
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
//            dd($std_female_ids);

        $student_present_female    =   StudentAttendance::where([
            'attendance_date'   =>  Carbon::now()->format('Y-m-d'),
            'attendance_status_id'  =>  $presentStatusCode->id
        ])
            ->whereIn('student_id',$std_female_ids)
            ->select('student_id')
            ->distinct('student_id')
            ->get()
            ->count();*/
        $student_present_female =   0;

        /*if($presentStatusCodeAbsent){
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
        $student_present_female_absent = $student_present_female_absent->count();*/
        $student_present_female_absent =    0;

//            dd($student_present_female);

      /*  $absentStatusCode  =   AttendanceStatus::where([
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

    //        dd($teacher_present_male_absent);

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

    //        dd($teacher_present_female_absent);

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

        $staff_present_male_absent = $staff_present_male_absent->count();*/

//            dd($staff_present_male);
        //staff end
        if($userName->user_type == "super_admin")
        {
            /*$library = BookCopy::all();
            $libraryIssue = BookCopy::where('book_copy_status','issued')->get();
            $libraryAvailable = BookCopy::where('book_copy_status','available')->get();
            $libraryPending = BookIssue::where(['bi_status' => 'issued','book_return_date' => null])
                ->where('book_issued_to','<',Carbon::now())
                ->get();*/
         /*   $library = BookCopy::count();
            $libraryIssue = BookCopy::where('book_copy_status','issued')->count();
            $libraryAvailable = BookCopy::where('book_copy_status','available')->count();
            $libraryPending = BookIssue::where(['bi_status' => 'issued','book_return_date' => null])
                ->where('book_issued_to','<',Carbon::now())
                ->count();*/


        }
       /* elseif ($userName->user_type == "student")
        {
            $libraryMember = LibraryMember::where(['lm_ref_id' => $userName->user_id,'lm_status' => 'active'])->first();
            if ($libraryMember){
                $libraryIssue = DB::table('book_issue_masters')
                    ->join('book_issues','book_issues.bim_id','book_issue_masters.bim_id')
                    ->where([
                        'book_issue_masters.lm_id' => $libraryMember->lm_id,
                        'book_issues.bi_status' => 'returned'
                    ])
                    ->get();

                $libraryPending = DB::table('book_issue_masters')
                    ->join('book_issues','book_issues.bim_id','book_issue_masters.bim_id')
                    ->where([
                        'book_issue_masters.lm_id' => $libraryMember->lm_id,
                        'book_issues.bi_status' => 'issued',
                        'book_issues.book_return_date' => null
                    ])
                    ->where('book_issues.book_issued_to','<',Carbon::now())
                    ->get();
            }
        }
        elseif ($userName->user_type == "teacher"){

        }
        elseif ($userName->user_type == "staff"){

        }
        elseif ($userName->user_type == "parent")
        {

        }*/
        else
        {
          //  $libraryMember = LibraryMember::where(['lm_ref_id' => $userName->user_id,'lm_status' => 'active'])->first();
            /*$libraryIssue = DB::table('book_issue_masters')
                ->join('book_issues','book_issues.bim_id','book_issue_masters.bim_id')
                ->where([
                    'book_issue_masters.lm_id' => $libraryMember->lm_id,
                    'book_issues.bi_status' => 'returned'
                ])
                ->get();

            $libraryPending = DB::table('book_issue_masters')
                ->join('book_issues','book_issues.bim_id','book_issue_masters.bim_id')
                ->where([
                    'book_issue_masters.lm_id' => $libraryMember->lm_id,
                    'book_issues.bi_status' => 'issued',
                    'book_issues.book_return_date' => null
                ])
                ->where('book_issues.book_issued_to','<',Carbon::now())
                ->get();*/

        }

        $events_all =   EventCategory::join('events as eve','event_categories.id','=','eve.category_id')
            ->where([
                'eve.deleted_at' =>  null,
                'eve.status' =>  "active",
            ])
            ->get(['eve.title','event_categories.category','eve.start_time','eve.end_time','eve.start_date','end_date']);
//        dd($events_all);

        $sms    =   SentSMS::where([
            'sms_to_id' =>  Auth::id()
        ])->get(['type','message','created_at']);
        $mail    =   SentMail::where([
            'email_to_id' =>  Auth::id()
        ])->get(['type','subject','created_at']);
        $daily_bulletin =   $sms->concat($mail);
        if($daily_bulletin->isEmpty()){
            $sms    =   SentSMS::where([
                'sms_to_id' =>  Auth::id()
            ])->get(['type','message','created_at']);
            $mail    =   SentMail::where([
                'email_to_id' =>  Auth::id()
            ])->get(['type','subject','created_at']);
            $daily_bulletin =   $sms->concat($mail);
        }
        if(auth()->user()->hasPermissionTo('finance-dashboard')||\auth()->user()->user_type=="super_admin")
        {
            $sms    =   SentSMS::latest()->limit(5)
                ->get(['type','message','created_at'])->unique('message');
            $mail    =   SentMail::latest()->limit(5)
                ->get(['type','subject','created_at'])->unique('subject');
            $daily_bulletin =   $sms->concat($mail);
        }
//        dd($daily_bulletin);

        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;

        //rfid start
        $controllers    =   RfidControl::all(['name','controller']);

        foreach ($controllers as $key=>$control){
            $att_rep    =   AttendReport::where([
                'SID'   =>  $control->controller,
                'MID'   =>  "mid_0000000",
                'RFID'  =>  "rfid_0000000",
            ])->whereDate('created_at',Carbon::today())
            ->latest()
            ->first();
//            dd($att_rep);
            if ($att_rep) {
                $controllers[$key]->sync_at = $att_rep->created_at;
            }
            else{
                $controllers[$key]->sync_at = "";
            }
        }
        if($controllers->isEmpty()){
            $controllers = [];
        }
        if($approval->isEmpty()){
            $approval = [];
        }
        if($student_attendance->isEmpty()){
            $student_attendance = [];
        }
        if($daily_bulletin->isEmpty()){
            $daily_bulletin = [];
        }
        if($events->isEmpty()){
            $events = [];
        }
        if($finance_invoice_payment->isEmpty()){
            $finance_invoice_payment = [];
        }

//dd($all_birthday_users);
        //rfid end

        $data = [
            'username'         => $userName,
            'student'          => $student,
            'teacher'          => $teacher,
            'staff'            => $staff,
            /*'library'          => $library,
            'libraryIssue'     => $libraryIssue,
            'libraryPending'   => $libraryPending,
            'libraryAvailable' => $libraryAvailable,*/
            'student_present'  =>  $student_present,
            'student_absent'   =>  $student_absent,
            'staff_present'    =>  $staff_present,
            'staff_absent'     =>  $staff_absent,
            'teacher_present'   =>  $teacher_present,
            'section'          => $section,
            'todays'           => $todays,
            'timeTable'        => $timeTable,
            'timeSets'         => $timeSets,
            'attendance'       => $attendance,
//            'objSettings'      => $objSettings,
            'grandInvoiceAmount'    =>  $grandInvoiceAmount,
            'grandInvoiceAmountReceived'    =>  $grandInvoiceAmountReceived,
          /*  'user'              =>  $user,*/
           /* 'count_std_male'    =>  $count_std_male,
//            'user'              =>  $user,
            'count_std_male'    =>  $count_std_male,
            'count_std_female'    =>  $count_std_female,
            'count_tea_male'    =>  $count_tea_male,
            'count_tea_female'    =>  $count_tea_female,
            'count_staff_male'  =>  $count_staff_male,
            'count_staff_female'  =>  $count_staff_female,*/
            'events'   =>   $events,
            'calendar'  =>  $calendar,
            /*'online_users_active'   =>  $online_users_active,*/
            'findManageAttendance'  =>  $findManageAttendance,
           /* 'all_birthday_users'    =>  $all_birthday_users,*/
            'student_attendance'    =>  $student_attendance,
            'finance_invoice_payment'   =>  $finance_invoice_payment,
            'approval'                  =>  $approval,
            /*'student_present_female'    =>  $student_present_female,
            'student_present_male'    =>  $student_present_male,
            'teacher_present_female'    =>  $teacher_present_female,
            'teacher_present_male'    =>  $teacher_present_male,
            'staff_present_male'    =>  $staff_present_male,
            'staff_present_female'    =>  $staff_present_female,*/
            'events_all'            =>  $events_all,
            'daily_bulletin'    =>  $daily_bulletin,
            'objSettings'    =>  $objSettings,
            /*'online_users_web'    =>  $online_users_web,
            'online_users_android'    =>  $online_users_android,*/
            'controllers'           =>  $controllers,
            /*'teacher_present_male_absent'           =>  $teacher_present_male_absent,
            'teacher_present_female_absent'           =>  $teacher_present_female_absent,
            'staff_present_female_absent'           =>  $staff_present_female_absent,
            'staff_present_male_absent'           =>  $staff_present_male_absent,
            'student_present_female_absent'           =>  $student_present_female_absent,
            'student_present_male_absent'           =>  $student_present_male_absent,*/
            'approval_students'                 =>  $approval_students
        ];
//        dd($data);
//        dd($approval_students);
//        return view('dashboard.dashboard',$data);
//        dd('zz');
          return view('dashboard.dashboard_new',$data);
    }

    public function widget(){
        return view('dashboard.widgets');
    }

    public function secondDashboard()
    {
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings                =   $sinSet;
        }
        $objSettings    =   (object)$settings;


        $userName = Auth::user();

        $section = [];
        $studentDetail = [];
        $section = [];
        $todays = [];
        $timeTable = [];
        $timeSets = [];
        $attendance = [];
        $todayDate = Carbon::now()->format('Y-m-d');
        //dd('bb');
        //$studentDetail = MyHelper::allUsers('students',$this->currentSessionId);
        //dd('cc');

        if($userName->user_type == "student")
        {
            $sectionId = AdmittedStudent::where(['id' => $userName->user_id])->first();

            $timeSets = TimeSetPeriod::where(['deleted_at' => null]) ->orderBy('start_time','ASC')->get();

            $attendance = DB::table('section_time_tables')
                ->join('student_attendances','student_attendances.day_period_id','section_time_tables.id')
                ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                ->where([
                    'section_time_tables.section_id' => $sectionId->section_id,
                    'section_time_tables.date' => $todayDate,
                    'student_attendances.student_id' => $userName->user_id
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

//            dd($attendance);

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
                'student_id' => $userName->user_id,
                'acc_session_id' => $this->currentSessionId,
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
        }
        elseif ($userName->user_type == "teacher")
        {
//            $section = SectionTimeTable::where(['teacher_id' => $userName->user_id,'date' => $todayDate])->get();
            $section = DB::table('section_time_tables')
                ->join('time_set_periods','time_set_periods.id','section_time_tables.period_id')
                ->join('subjects','subjects.id','section_time_tables.subject_id')
                ->join('school_rooms','school_rooms.id','section_time_tables.room_id')
                ->join('sections','sections.id','section_time_tables.section_id')
                ->join('classes','classes.id','sections.classid')
                ->where(['section_time_tables.teacher_id' => $userName->user_id,'section_time_tables.date' => $todayDate])
                ->select(
                    'section_time_tables.*',
                    'subjects.name as subject',
                    'time_set_periods.*',
                    'subjects.name as subject',
                    'school_rooms.room_number',
                    'section_time_tables.id',
                    'sections.name as section_name',
                    'sections.code as section_code',
                    'classes.name as class_name',
                    'classes.code as class_code'
                )
                ->get();

        }

        $events = DB::table('events')
            ->join('event_categories','event_categories.id','events.category')
            ->where('events.status','active')
            ->select('events.*','event_categories.category as category_name')
            ->get();

        if($userName->user_type == "super_admin")
        {
            $email = SentMail::where(['email_from'=>'abinashSIQES@gmail.com'])->get();
            $allSms = SentSMS::where(['sms_from'=>'DEMOsms'])->get();
        }
        else
        {
            $userDetail = MyHelper::singleUserDetail($userName->user_id,$userName->user_type);

            $email = SentMail::where(['email_to' => $userDetail['email']])->get();
            $allSms = SentSMS::where(['sms_to' => $userDetail['phone']])->get();
        }

        //dd($studentDetail);

        $data = [
            'userName'  => $userName,
            'allEvents' => $events,
            'email'     => $email,
            'allSms'    => $allSms,
            'username'  => $userName,
            'section'   => $section,
            'timeTable' => $timeTable,
            //'details' => $studentDetail['details'],
            'timeSets'   => $timeSets,
            'attendance' => $attendance,
            'objSettings' => $objSettings
        ];

        return view('dashboard.dashboard2',$data);
    }

    public function retrieveAcademic(Request $request){
        //dd($request->all());
        if ($request->type=="dept"){
            $allTypes   =   MyHelper::academic("departments",$this->currentSessionId);
        }
        else if($request->type=="special"){
            $allTypes   =   MyHelper::academic("specializations",$this->currentSessionId);
        }
        else{

        }
        return response()->json([
            'allTypes'  =>  $allTypes
        ]);
    }

    public function updateSessionSection(Request $request){
        //dd($request->all());
        $request->validate([
            'sections'    =>  'required'
        ]);
        DB::beginTransaction();
        try {
            $savedIds   =   [];
            foreach ($request->sections as $key=>$sinSection){
                $check  =   SessionSection::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['section_id',$sinSection],
                ])->first();
                if (!$check){
                    $newSessionSection  =   new SessionSection();
                    $newSessionSection->acc_session_id      =   $this->currentSessionId;
                    $newSessionSection->section_id          =   $sinSection;
                    $newSessionSection->student_limit       =   0;
                    $newSessionSection->save();
                    $savedIds[] =   $newSessionSection->id;
                }
                else{
                    //exists
                    $savedIds[] =   $check->id;
                }
            }
//            DB::table('session_sections')->whereNotIn('id',$savedIds)->update(['deleted_at' => Carbon::now()]);
            DB::commit();
            return redirect()->back()->with('success',"Session's Section added/updated successful.");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Something went wrong.");
        }
    }

    public function unallocateClassSubject(Request $request){
        $class_id   =   Hashids::decode($request->class_id)[0];
        $request->merge(['class_id' => $class_id]);
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'class_id'   => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $checkSubAss    =   AcademicLinkSubjectClass::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['class_id',$request->class_id],
                    ['subject_id',$request->subject_id],
                ])->first();
                if($checkSubAss){
                    /*dd(!AssessmentClassSubjectLink::where([
                        'acc_link_sub_cls_id'   =>  $checkSubAss->id
                    ])->exists(),$checkSubAss);*/
                    if (!AssessmentClassSubjectLink::where([
                        'acc_link_sub_cls_id'   =>  $checkSubAss->id
                    ])->exists()){
                        $checkSubAss->delete();
                    }
                    else{
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'Assessment exists for this subject.',
                        ]);
                    }
                }
                DB::commit();
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Subject unallocate successfully.',
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong.',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors()->all()
            ]);
        }
    }

    public function specializationDelete(Request $request){
        $validator = Validator::make($request->all(), [
            'special_id' => 'required|exists:academic_specializations,id',
        ]);
        if (Clas::where([
            ['type','specialization'],
            ['type_id',$request->special_id],
        ])->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Class exist for this specialization',
            ]);
        }
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                AcademicSpecialization::destroy($request->special_id);
                DB::commit();
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Specialization deleted successfully.',
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong.',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors()->all()
            ]);
        }
    }

    public function courseDelete(Request $request){
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:academic_courses,id',
        ]);
        if (AcademicSpecialization::where('course_id',$request->course_id)->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Specialization exist for this course',
            ]);
        }
        if (Clas::where([
            ['type','course'],
            ['type_id',$request->course_id],
        ])->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Class exist for this course',
            ]);
        }
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                AcademicCourse::destroy($request->course_id);
                DB::commit();
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Course deleted successfully.',
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong.',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors()->all()
            ]);
        }
    }

    public function updateSessionClass(Request $request){
        //dd($request->all());
        $request->validate([
            'classes'    =>  'required'
        ]);
        DB::beginTransaction();
        try {
            $savedIds   =   [];
            foreach ($request->classes as $key=>$sinClass){
                $check  =   SessionClass::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['class_id',$sinClass],
                ])->first();
                if (!$check){
                    $newSessionClass  =   new SessionClass();
                    $newSessionClass->acc_session_id    =   $this->currentSessionId;
                    $newSessionClass->class_id          =   $sinClass;
                    $newSessionClass->student_limit     =   0;
                    $newSessionClass->save();
                    $savedIds[] =   $newSessionClass->id;
                }
                else{
                    //exists
                    $savedIds[] =   $check->id;
                }
            }
//            SessionClass::where('acc_session_id',$this->currentSessionId)->whereNotIn('id',$savedIds)->delete();
//            DB::table('session_classes')->where('acc_session_id',$this->currentSessionId)->whereNotIn('id',$savedIds)->delete();
            DB::commit();
            return redirect()->back()->with('success',"Session's Classes added/updated successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Session's Classes added/updated unsuccessful");
        }

    }

    public function updateSessionSpecialization(Request $request){
        //dd($request->all());
        $request->validate([
            'specializations'    =>  'required'
        ]);
        DB::beginTransaction();
        try {
            $savedIds   =   [];
            foreach ($request->specializations as $key=>$sinSpecial){
                $check  =   SessionSpecialization::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['specialization_id',$sinSpecial],
                ])->first();
                if (!$check){
                    $newSessionSpecialization  =   new SessionSpecialization();
                    $newSessionSpecialization->acc_session_id       =   $this->currentSessionId;
                    $newSessionSpecialization->specialization_id    =   $sinSpecial;
                    $newSessionSpecialization->seat                 =   0;
                    $newSessionSpecialization->save();
                    $savedIds[] =   $newSessionSpecialization->id;
                }
                else{
                    //exists
                    $savedIds[] =   $check->id;
                }
            }
            DB::table('session_specializations')->whereNotIn('id',$savedIds)->delete();
            DB::commit();
            return redirect()->back()->with('success',"Session's Specialization added/updated successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Session's Specialization added/updated unsuccessful");
        }

    }

    public function updateSessionCourse(Request $request){
        //dd($request->all());
        $request->validate([
            'courses'    =>  'required'
        ]);
        DB::beginTransaction();
        try {
            $savedIds   =   [];
            foreach ($request->courses as $key=>$sinCourse){
                $check  =   SessionCourse::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['course_id',$sinCourse],
                ])->first();
                if (!$check){
                    $newSessionCourse  =   new SessionCourse();
                    $newSessionCourse->acc_session_id  =   $this->currentSessionId;
                    $newSessionCourse->course_id   =   $sinCourse;
                    $newSessionCourse->save();
                    $savedIds[] =   $newSessionCourse->id;
                }
                else{
                    //exists
                    $savedIds[] =   $check->id;
                }
            }
            DB::table('session_courses')->whereNotIn('id',$savedIds)->delete();
            DB::commit();
            return redirect()->back()->with('success',"Session's Courses added/updated successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Session's Departments added/updated unsuccessful");
        }

    }

    public function updateSessionDepartment(Request $request){
        //dd($request->all());
        $request->validate([
            'departments'    =>  'required'
        ]);
        DB::beginTransaction();
        try {
            $savedIds   =   [];
            foreach ($request->departments as $key=>$sinDept){
                $check  =   SessionDepartment::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['department_id',$sinDept],
                ])->first();
                if (!$check){
                    $newSessionDepartment  =   new SessionDepartment();
                    $newSessionDepartment->acc_session_id  =   $this->currentSessionId;
                    $newSessionDepartment->department_id   =   $sinDept;
                    $newSessionDepartment->save();
                    $savedIds[] =   $newSessionDepartment->id;
                }
                else{
                    //exists
                    $savedIds[] =   $check->id;
                }
            }
            DB::table('session_departments')->whereNotIn('id',$savedIds)->delete();
            DB::commit();
            return redirect()->back()->with('success',"Session's Departments added/updated successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Session's Departments added/updated unsuccessful");
        }

    }

    public function updateClass(Request $request){
        //dd($request->all());
        $request->validate([
            'classId'              =>  'required|exists:classes,id',
            'class_name'           =>  'required|unique:classes,name,'.$request->classId,
            'class_short_code'     =>  'required|unique:classes,name,'.$request->classId,
            'class_student_limit'  =>  'required|numeric',
        ]);
        DB::beginTransaction();
        try{
            $aBIupdateClass   =   Clas::findOrFail($request->classId);
            $aBIupdateClass->name            =   $request->class_name;
            $aBIupdateClass->code            =   $request->class_short_code;
            //$aBIupdateClass->student_limit   =   $request->class_student_limit;
            $aBIupdateClass->description     =   $request->class_description;
            $aBIupdateClass->update();

            $checkExist =   SessionClass::where([
                ['acc_session_id',$this->currentSessionId],
                ['class_id',$request->classId]
            ])->first();
            if (!empty($checkExist)){
                $checkExist->student_limit  =   $request->class_student_limit;
                $checkExist->update();
            }
            else{
                $newSessionClass  =   new SessionClass;
                $newSessionClass->acc_session_id    =   $this->currentSessionId;
                $newSessionClass->class_id          =   $request->classId;
                $newSessionClass->student_limit     =   $request->class_student_limit;
                $newSessionClass->save();
            }

            DB::commit();
            return redirect()->back()->with([
                'success'       =>'Class Updated Successfully',
                'acc_type'      =>  'class'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something Went Wrong');
        }
    }

    public function retrieveClassDetails(Request $request){
        //dd($request->all());
        $classDetails   =   Clas::findOrFail($request->class_id,['name','code','description','type','type_id']);
        $class_type   =   null;
        if ($classDetails->type=="course"){
            $class_type   =   AcademicCourse::findOrFail($classDetails->type_id,['name'])->name;
        }
        elseif ($classDetails->type=="specialization"){
            $temp               =   AcademicSpecialization::findOrFail($classDetails->type_id,['name','course_id']);
            $temp_class_type    =   AcademicCourse::findOrFail($temp->course_id,['name'])->name;
            $class_type         =   $temp_class_type." ( ".$temp->name." )";
        }
        else{}
        $classDetails->class_type     =   $class_type;
        $classDetails->student_limit  =   MyHelper::getClassStudentLimit($request->class_id,$this->currentSessionId);
        return response()->json([
            'status'         =>  'success',
            'classDetails'   =>  $classDetails,
        ]);
    }

    public function updateSpecialization(Request $request){
        //dd($request->all());
        $request->validate([
            'specializationId'              =>  'required|exists:academic_specializations,id',
            'specialization_name'           =>  'required|unique:academic_specializations,name,'.$request->specializationId,
            'specialization_short_code'     =>  'required|unique:academic_specializations,short_code,'.$request->specializationId,
            'specialization_seat'           =>  'required|numeric',
            'specialization_type'           =>  'required',
            'specialization_type_duration'  =>  'required|numeric',
        ]);

        DB::beginTransaction();
        try{
            $talukUpdateSpecial  =  AcademicSpecialization::findOrFail($request->specializationId);
            $talukUpdateSpecial->name                  =  $request->specialization_name;
            $talukUpdateSpecial->short_code            =  $request->specialization_short_code;
            $talukUpdateSpecial->description           =  $request->specialization_description;
            //$talukUpdateSpecial->seat                  =  $request->specialization_seat;
            $talukUpdateSpecial->term_type             =  $request->specialization_type;
            $talukUpdateSpecial->term_type_duration    =  $request->specialization_type_duration;
            $talukUpdateSpecial->update();

            $checkExist =   SessionSpecialization::where([
                ['acc_session_id',$this->currentSessionId],
                ['specialization_id',$request->specializationId]
            ])->first();
            if (!empty($checkExist)){
                $checkExist->seat  =   $request->specialization_seat;
                $checkExist->update();
            }
            else{
                $newSessionSpecialization  =   new SessionSpecialization;
                $newSessionSpecialization->acc_session_id        =   $this->currentSessionId;
                $newSessionSpecialization->specialization_id     =   $request->specializationId;
                $newSessionSpecialization->seat                  =   $request->specialization_seat;
                $newSessionSpecialization->save();
            }

            DB::commit();
            return redirect()->back()->with('success',"Specialization Updated Successfully");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Something Went Wrong");
        }
    }

    public function retrieveSpecializationDetails(Request $request){
        //dd($request->all());
        $specializationDetails   =   AcademicSpecialization::findOrFail($request->specialiaztion_id,['name','short_code','description','term_type','term_type_duration','course_id','dept_id']);
        $specializationDetails->course_name =   AcademicCourse::findOrFail($specializationDetails->course_id,['name'])->name;
        $specializationDetails->seat    =   MyHelper::getSpecialSeat($request->specialiaztion_id,$this->currentSessionId);
        $dept_name  =   null;
        if ($specializationDetails->dept_id<>null){
            $deptName   =   Department::findOrFail($specializationDetails->dept_id,['name']);
            $dept_name  =   $deptName->name;
        }
        $specializationDetails->dept_name   =   $dept_name;
        return response()->json([
            'status'         =>  'success',
            'specializationDetails'  =>  $specializationDetails,
        ]);
    }

    public function updateCourse(Request $request){
        //dd($request->all());
        $request->validate([
            'course_name'       => 'required|unique:academic_courses,name,'.$request->courseId,
            'course_short_code' => 'required|unique:academic_courses,short_code,'.$request->courseId,
            'course_duration'   => 'required|numeric'
        ]);

        $retrieveCourse =   AcademicCourse::findOrFail($request->courseId);
        if ($retrieveCourse->has_specialization==0){
            $request->validate([
                'course_seat'           => 'required|numeric',
                'course_type'           => 'required',
                'course_type_duration'  => 'required|numeric'
            ]);
        }

        DB::beginTransaction();
        try{
            $retrieveCourse->name                   = $request->course_name;
            $retrieveCourse->short_code             = $request->course_short_code;
            $retrieveCourse->duration               = $request->course_duration;
            $retrieveCourse->description            = $request->course_description;
            if ($retrieveCourse->has_specialization==0) {
                //$retrieveCourse->seat                = $request->course_seat;
                $retrieveCourse->term_type           = $request->course_type;
                $retrieveCourse->term_type_duration  = $request->course_type_duration;
            }
            $retrieveCourse->update();

            $checkExist =   SessionCourse::where([
                ['acc_session_id',$this->currentSessionId],
                ['course_id',$request->courseId]
            ])->first();
            if (!empty($checkExist)){
                $checkExist->seat  =   $request->course_seat;
                $checkExist->update();
            }
            else{
                $newSessionCourse  =   new SessionCourse();
                $newSessionCourse->acc_session_id    =   $this->currentSessionId;
                $newSessionCourse->course_id         =   $request->courseId;
                $newSessionCourse->seat              =   $request->course_seat;
                $newSessionCourse->save();
            }

            DB::commit();
            return redirect()->back()->with([
                'success'   =>  'Course Updated Successfully',
                'acc_type'  =>  'course'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something Went Wrong');
        }
    }

    public function retrieveCourseDetail(Request $request){
        //dd($request->all());
        $courseDetails   =   AcademicCourse::findOrFail($request->course_id,['name','short_code','duration','description','has_specialization as special','term_type','term_type_duration','dept_id']);
        $dept_name  =   null;
        if ($courseDetails->dept_id<>null){
            $deptName   =   Department::findOrFail($courseDetails->dept_id,['name']);
            $dept_name  =   $deptName->name;
        }
        $courseDetails->dept_name   =   $dept_name;
        $courseDetails->seat        =   MyHelper::getCourseSeat($request->course_id,$this->currentSessionId,$courseDetails->has_specialization);
        return response()->json([
            'status'         =>  'success',
            'courseDetails'  =>  $courseDetails,
        ]);
    }

    public function updateSubject(Request $request){
        //dd($request->all());
        $request->validate([
            'subject_name'       =>  'required|unique:subjects,name,'.$request->subjectId,
            'subject_code'       =>  'required|unique:subjects,code,'.$request->subjectId,
            'subject_credit'     =>  'numeric',
            //'subject_credit'     =>  'required|numeric',
        ]);
        $studentLimit   =   null;
        DB::beginTransaction();
        try{
            $editSubject     =   Subject::findOrFail($request->subjectId);
            if ($editSubject->subject_type=="Elective"){
                /*$request->validate([
                    'student_limit'       =>  'required|numeric',
                ]);
                $studentLimit   =   $request->student_limit;*/
            }
            $editSubject->name           =   $request->subject_name;
            $editSubject->code           =   $request->subject_code;
            if ($request->exists('subject_credit')) {
                $editSubject->credit = $request->subject_credit;
            }
            $editSubject->description    =   $request->subject_description;

            /*if ($studentLimit<>null){
                $checkExist =   SessionSubject::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['subject_id',$request->subjectId]
                ])->first();
                if (!empty($checkExist)){
                    $checkExist->student_limit  =   $studentLimit;
                    $checkExist->update();
                }
                else{
                    $newSessionSubject  =   new SessionSubject;
                    $newSessionSubject->acc_session_id         =   $this->currentSessionId;
                    $newSessionSubject->subject_id             =   $request->subjectId;
                    $newSessionSubject->student_limit          =   $studentLimit;
                    $newSessionSubject->save();
                }
            }*/

            $editSubject->update();
            DB::commit();
            return redirect()->back()->with([
                'success'   =>  'Subject updated Successful',
                'acc_type'  =>  'subject'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Something Went Wrong");
        }
    }

    public function getSubjectDetail(Request $request){
        //dd($request->all());
        $subjectDetails    =   Subject::findOrFail($request->subject_id,['name','code as short_code','credit','subject_type','description','type','type_id']);
        /*$checkExist =   SessionSubject::where([
                            ['acc_session_id',$this->currentSessionId],
                            ['subject_id',$request->subject_id]
                        ])->first();
        if (!empty($checkExist)){
            $subjectDetails->student_limit  =   $checkExist->student_limit;
        }
        else{
            $subjectDetails->student_limit  =   null;
        }*/
        $type_name  =   null;
        if ($subjectDetails->type=="department"){
            $dept_name  =   Department::findOrFail($subjectDetails->type_id,['name']);
            $type_name  =   $dept_name->name;
            $subjectDetails->type   =   "Department : ";
        }
        elseif ($subjectDetails->type=="specialization"){
            $detail =   DB::table('academic_specializations as spe')
                ->join('departments as dept','dept.id','=','spe.dept_id')
                ->where([
                    ['spe.id',$subjectDetails->type_id],
                    ['spe.status',"active"],
                    ['dept.status',"active"],
                    ['spe.deleted_at',null],
                    ['dept.deleted_at',null],
                ])
                ->select('dept.name as dept_name','spe.name as special_name')
                ->first();
            $type_name  =   $detail->dept_name." ( ".$detail->special_name." )";
            $subjectDetails->type   =   "Department (Specialization)";
        }
        else{}
        $subjectDetails->type_name  =   $type_name;
        return response()->json([
            'status'         =>  'success',
            'subjectDetails' =>  $subjectDetails,
        ]);
    }

    public function updateDepartment(Request $request){
        $request->validate([
            'deptId'                 =>  'required|exists:departments,id',
            'department_name'        =>  'required|unique:departments,name,'.$request->deptId,
            'department_short_code'  =>  'required|unique:departments,short_code,'.$request->deptId,
        ]);
        DB::beginTransaction();
        try {
            $dept   =   Department::findOrFail($request->deptId);
            $dept->name             =   $request->department_name;
            $dept->short_code       =   $request->department_short_code;
            $dept->description      =   $request->department_description;
            $dept->update();

            DB::commit();
            return redirect()->back()->with('success','Department updated successfully.');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('success','Something went wrong.');
        }
    }

    public function retrieveDeptDetails(Request $request){
        $deptDetails    =   Department::findOrFail($request->depart_id,['id','name','short_code','description']);
        $sessionDept   =   SessionDepartment::where([
            'department_id' => $request->depart_id
        ])->first(['user_id']);
        $deptHOD = Login::where([
            'id' => $sessionDept->user_id
        ])->first();
        $deptHODNmae = MyHelper::singleUserDetail($deptHOD->user_id, 'teacher');

              return response()->json([
            'status'      => 'success',
            'deptDetails' => $deptDetails,
            'HODName'     => $deptHODNmae['first_name'].' '.$deptHODNmae['last_name'],
        ]);
    }

    public function academic(){
//        dd($this->currentSessionId);
        //dd(Session::get('acc_structure'));
        $allDept                   =  Department::where('status','active')->orderBy('name','ASC')->get();
        $sessionDept               =  SessionDepartment::where([['acc_session_id',$this->currentSessionId]])->get();
        $allSubject                =  Subject::all();

        $allCourses                =  AcademicCourse::where('status','active')->orderBy('name','ASC')->get();
        $sessionCourses            =  SessionCourse::where([
            ['acc_session_id',$this->currentSessionId]
        ])->get(['course_id']);
        $allSpecial                =  AcademicSpecialization::where('status','active')->orderBy('name','ASC')->get();
        $sessionSpecializations    =  SessionSpecialization::where([
            ['acc_session_id',$this->currentSessionId]
        ])->get(['specialization_id']);
        $allClass                  =  Clas::where('status','=','active')->orderBy('level', 'asc')->get();
        $allCategory                  =  Category::where('status','=','active')->get();
//        dd($allClass);
        $sessionClass              =  SessionClass::join('classes','classes.id','session_classes.class_id')
        ->where([
//            ['acc_session_id',14]
            ['session_classes.acc_session_id',$this->currentSessionId],
            ['session_classes.course_id',null],
            ['session_classes.deleted_at' ,null],
            ['classes.deleted_at' ,null],
        ])->orderBy('classes.level', 'asc')->get(['session_classes.id as sess_id','class_id','classes.level']);
        $sessionCategory           =  SessionCategory::join('categories','categories.id','session_categories.cat_id')
            ->where([
                ['session_categories.acc_sess_id',$this->currentSessionId],
                ['categories.deleted_at' ,null],
            ])->get(['categories.id','categories.name']);
//        dd($sessionClass);
        $acc_session_students      =  $applications = DB::table('admitted_students as as')
            ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
           ->where([
                ['as.status', '=', 'active'],
                ['as.deleted_at', '=', null],
                ['stdSec.session_id', '=', $this->currentSessionId],
                ['stdSec.deleted_at', '=', null],
            ])
            ->count();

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
//$count_std_female+$count_std_male);
        $session_sections   =   DB::table('sections as sec')
            ->join('session_sections as sess_sec','sec.id','=','sess_sec.section_id')
            ->join('classes','classes.id','=','sec.classid')
            ->where([
                'sec.deleted_at'    =>  null,
                'sess_sec.deleted_at'    =>  null,
                'classes.deleted_at'    =>  null,
                'sess_sec.acc_session_id'    =>  $this->currentSessionId
            ])->count();
        //   dd($session_sections);
        $session_subjects_core  =   Subject::where([
            'subject_type'  =>  "Core"
        ])->count();
        $session_subjects_elective  =   Subject::where([
            'subject_type'  =>  "Elective"
        ])->count();
        $session_subjects_mil  =   Subject::where([
            'subject_type'  =>  "MIL"
        ])->count();

        $countCourse     = DB::table('academic_courses')
            ->join('session_courses', 'session_courses.course_id', 'academic_courses.id')
            ->where([
                'academic_courses.status' => 'active' ,
                'session_courses.deleted_at' => null,
                'session_courses.acc_session_id' => $this->currentSessionId,
                'academic_courses.deleted_at' => null,
            ])
            ->count();
        $department     = DB::table('departments')
            ->join('session_departments', 'session_departments.department_id', 'departments.id')
            ->where([
                'departments.status' => 'active' ,
                'departments.deleted_at' => null,
                'session_departments.acc_session_id' => $this->currentSessionId,
                'session_departments.deleted_at' => null,
            ])
            ->count();
        $specialization     = DB::table('academic_specializations')
            ->join('session_specializations', 'session_specializations.specialization_id', 'academic_specializations.id')
            ->where([
                'academic_specializations.status' => 'active' ,
                'academic_specializations.deleted_at' => null,
                'session_specializations.acc_session_id' => $this->currentSessionId,
                'session_specializations.deleted_at' => null,
            ])
            ->count();



    //  dd($course);
     //   dd($acc_session_students);

       /*     return view('deptclass.academic',[
            'allDept'   =>  $allDept,
            'allSubject'  =>  $allSubject,
            'allCourses'  =>  $allCourses,
            'allSpecial'  =>  $allSpecial,
            'allClass'   =>  $allClass,
            'currentSessionId'  =>  $this->currentSessionId,
            'sessionDept'   =>  $sessionDept,
            'sessionCourses'    =>  $sessionCourses,
            'sessionSpecializations'    =>  $sessionSpecializations,
            'sessionClass'  =>  $sessionClass,
        ]);*/
        return view('deptclass.academic_new',[
            'allDept'   =>  $allDept,
            'allSubject'  =>  $allSubject,
            'allCourses'  =>  $allCourses,
            'allSpecial'  =>  $allSpecial,
            'allClass'   =>  $allClass,
            'currentSessionId'  =>  $this->currentSessionId,
            'sessionDept'   =>  $sessionDept,
            'sessionCourses'    =>  $sessionCourses,
            'sessionSpecializations'    =>  $sessionSpecializations,
            'sessionClass'  =>  $sessionClass,
            'acc_session_students'  =>  $acc_session_students,
            'session_sections'  =>  $session_sections,
            'session_subjects_core' =>  $session_subjects_core,
            'session_subjects_elective' =>  $session_subjects_elective,
            'session_subjects_mil' =>  $session_subjects_mil,
            'countCourse' =>  $countCourse,
            'department' =>  $department,
            'specialization' =>  $specialization,
            'sessionCategory'   =>  $sessionCategory,
            'count_std_female'   =>  $count_std_female,
            'count_std_male'   =>  $count_std_male,
            'allCategory'       =>  $allCategory,

        ]);
    }

    public function retrieveClassSections(Request $request){
        //dd($request->class);
        $clsIds  =  [];
        foreach ($request->class as $single){
            $clsIds[] = $single['id'];
        }
        //dd($clsIds);
        $sections     =   DB::table('classes as cls')
            ->join('sections as sec','cls.id','=','sec.classid')
            ->join('session_sections as sessSec','sec.id','=','sessSec.section_id')
            ->where([
                ['sessSec.acc_session_id','=',$this->currentSessionId],
                ['sec.status','=','active'],
                ['sec.deleted_at','=',null],
                ['sessSec.deleted_at','=',null],
                //['sec.classid','=',$class],
            ])
            ->whereIn('classid',$clsIds)
            ->select('sec.id as id','sec.name as name','cls.code as code')
            ->orderBy('sec.name','ASC')
            ->get();


        /*$sections  = Section::where([
            'status'=>'active',
        ])
            ->whereIn('classid',$clsIds)
            ->orderBy('name','ASC')
            ->get(['id','name']);*/
        //dd($sections,$clsIds);
        return response()->json([
            'sections'  => $sections
        ]);
    }

    public function retrieveBaseSubject(Request $request){
        if ($request->type=="dept"){
            $allSpecial  =  AcademicSpecialization::where([
                ['dept_id','=',$request->dept_id],
                ['status','=',"active"],
            ])
                ->orderBy('name','ASC')
                ->get(['id','name']);
            $spe  =  0;
            $allSubject  =  null;
            if (count($allSpecial)>0){
                $spe  =  1;
            }
            else{
                $spe  =  0;
            }
            $allSubject  =  Subject::where([
                ['type','=','department'],
                ['type_id','=',$request->dept_id],
                ['status','=',"active"],
            ])->orderBy('name','ASC')->get(['id','name']);
            return response()->json([
                'spe'         =>  $spe,
                'allSpecial'  =>  $allSpecial,
                'allSubject'  =>  $allSubject,
            ]);
        }
        elseif ($request->type=="special"){
            $allSubject  =  Subject::where([
                ['type','=','specialization'],
                ['type_id','=',$request->spec_id],
                ['status','=',"active"],
            ])->orderBy('name','ASC')->get(['id','name']);
            return response()->json([
                'allSubject'  =>  $allSubject,
            ]);
        }
        elseif ($request->type=="school"){
            $allSubject  =  Subject::where([
                ['type_id','=',null],
                ['status','=',"active"],
            ])->orderBy('name','ASC')->get(['id','name']);
            return response()->json([
                'allSubject'  =>  $allSubject,
            ]);
        }
        else{

        }

    }

    public function saveLinkClassSubject(Request $request){
      //  dd($request->all());
        $request->validate([
            'class'  => "required"
        ]);
        /*DB::beginTransaction();
        try{*/
            $classId   =  Hashids::decode($request->class)[0];
            if (Clas::findOrFail($classId)){
                foreach ($request->subjects as $key=>$subject){
                    //dd($subject);
                    if (!AcademicLinkSubjectClass::where([
                        ['class_id','=',$classId],
                        ['subject_id','=',$subject],
                        ['acc_session_id','=',$this->currentSessionId],
                    ])->exists()) {
                        $subject_detail    =   Subject::findOrFail($subject);
                        $abiNewLinkTal = new AcademicLinkSubjectClass;
                        $abiNewLinkTal->class_id        =  $classId;
                        $abiNewLinkTal->subject_id      =  $subject;
                        $abiNewLinkTal->acc_session_id  =  $this->currentSessionId;
                        $abiNewLinkTal->credit          =  $subject_detail->credit;
                        $abiNewLinkTal->save();

                    }
                }
                return redirect()->back()->with('success','Subject(s) Assigned Successfully');

            }
            else{
                return redirect()->back()->with('error','Class not found');
            }
        /*}
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something Went Wrong');
        }*/
    }

    public function linkClassSubject($cid){
        $classId      =  Hashids::decode($cid)[0];
        $class        =  Clas::findOrFail($classId,['name','id']);
        $allCategories = Category::all();

        $ElectiveSubject = Subject::where(['subject_type' => "MIL"])
            ->orWhere(['subject_type' => "Elective"])
            ->orderBy('name','ASC')
            ->get();


     //  dd($myPermissionIds);
        $sessclass = SessionClass::where([
            'class_id' => $class->id,
            'acc_session_id'    =>  $this->currentSessionId
        ])->first();
        $sessclasscat = SessionClassCategory::where([
            'sess_cls_id' => $sessclass->id,
        ])->first();
      //  dd($sessclasscat);
        if($sessclasscat == null){
            $allSubjects  =  DB::table('academic_link_subject_classes as alsc')
                ->join('subjects as sub','sub.id','=','alsc.subject_id')
                ->where([
                    ['alsc.class_id','=',$classId],
                    ['alsc.status','=','active'],
                    ['alsc.deleted_at','=',null],
                   /* ['sub.subject_type','=','Core'],*/
                    ['sub.status','=','active'],
                    ['sub.deleted_at','=',null],
                    ['alsc.acc_session_id','=',$this->currentSessionId],
                ])
                ->select('alsc.*', 'sub.*', 'alsc.id as acc_lk_sub_class_id','alsc.id as linkid','alsc.credit as link_credit')
                ->orderBy('name','ASC')
                ->get();
//dd($allSubjects);
            $subjects    =  Subject::where([
                ['status','=','active'],
                ['subject_type','=','Core'],
            ])
                ->orderBy('name','ASC')
                ->get(['id','name','subject_type','code']);
            $allDept     =  Department::where('status','=','active')->orderBy('name','ASC')->get(['id','name']);

            $subjCategories = SubjectCategory::all();

            foreach($allSubjects as $key=>$subjectall)
            {
                $asignSubCategories = DB::table('subject_categories as subcats')
                    ->join('class_subject_categories as clsubcats', 'clsubcats.subject_category_id', '=', 'subcats.id')
                    ->where([['clsubcats.acc_lk_sub_class_id', $subjectall->acc_lk_sub_class_id],
                        ['clsubcats.deleted_at', null],
                        ['subcats.deleted_at', null]])
                    ->get();
                $allSubjects[$key]->cats = $asignSubCategories;
            }

            $Category = Category::join('session_class_categories','session_class_categories.cat_id','categories.id')
                ->join('session_classes','session_classes.id','session_class_categories.sess_cls_id')
                ->where([
                    'session_classes.class_id' => $classId,
                    'session_classes.acc_session_id'    =>  $this->currentSessionId
                ])
                ->select('categories.*','session_class_categories.min_sub','session_class_categories.max_sub')
                ->get();

            $linkele = AcademicLinkSubjectClass::where([
                ['class_id','=',$classId],
                ['acc_session_id','=',$this->currentSessionId],
            ])->get();
            $myPermissionIds  =  [];
            foreach ($linkele as $single){
                if($single->cat_id  <> null){
                    $myPermissionIds[]    =   $single->subject_id;
                }
            }
//            dd($allSubjects);
            //dd($allAsignSubCat[0][0]);
            /* return view('deptclass.link_class_subject',[
                'classId'      =>  $cid,
                'allSubjects'  =>  $allSubjects,
                'class'        =>  $class,
                'subjects'     =>  $subjects,
                'allDept'      =>  $allDept,
                'subjCategories'  => $subjCategories,
            ]); */
            return view('deptclass.link_class_subject_new',[
                'classId'      =>  $cid,
                'allSubjects'  =>  $allSubjects,
                'class'        =>  $class,
                'subjects'     =>  $subjects,
                'allDept'      =>  $allDept,
                'subjCategories'  => $subjCategories,
                'allCategories'   => $allCategories,
                'Category'   => $Category,
                'ElectiveSubject'   => $ElectiveSubject,
                'myPermissionIds'       =>  $myPermissionIds,
                'class_Id'       =>  $classId,
                'sessclass'     =>  $sessclass,
                'sessclasscat'     =>  $sessclasscat,
            ]);
        }
        else{
            $allSubjects  =  DB::table('academic_link_subject_classes as alsc')
                ->join('subjects as sub','sub.id','=','alsc.subject_id')
                ->where([
                    ['alsc.class_id','=',$classId],
                    ['alsc.status','=','active'],
                    ['alsc.deleted_at','=',null],
                    ['sub.subject_type','=','Core'],
                    ['sub.status','=','active'],
                    ['sub.deleted_at','=',null],
                    ['alsc.acc_session_id','=',$this->currentSessionId],
                ])
                ->select('alsc.*', 'sub.*', 'alsc.id as acc_lk_sub_class_id','alsc.id as linkid','alsc.credit as link_credit')
                ->orderBy('name','ASC')
                ->get();
            $Category = Category::join('session_class_categories','session_class_categories.cat_id','categories.id')
                ->join('session_classes','session_classes.id','session_class_categories.sess_cls_id')
                ->where([
                    'session_classes.class_id' => $classId,
                    'session_classes.acc_session_id' => $this->currentSessionId,
                ])
                ->select('categories.*','session_class_categories.min_sub','session_class_categories.max_sub')
                ->get();

            foreach ($Category as $key=>$Cat){
                $allElectiveSubjects  =  DB::table('academic_link_subject_classes as alsc')
                    ->join('subjects as sub','sub.id','=','alsc.subject_id')
                    ->where([
                        ['alsc.class_id','=',$classId],
                        ['alsc.cat_id','=',$Cat->id],
                        ['alsc.status','=','active'],
                        ['alsc.deleted_at','=',null],
                        ['sub.subject_type','=','MIL'],
                        ['sub.status','=','active'],
                        ['sub.deleted_at','=',null],
                        ['alsc.acc_session_id','=',$this->currentSessionId],
                    ])
                    ->orWhere([
                        ['alsc.class_id','=',$classId],
                        ['alsc.cat_id','=',$Cat->id],
                        ['alsc.status','=','active'],
                        ['alsc.deleted_at','=',null],
                        ['sub.status','=','active'],
                        ['sub.deleted_at','=',null],
                        ['alsc.acc_session_id','=',$this->currentSessionId],
                        ['sub.subject_type' ,'=', "Elective"]
                    ])
                    ->select('alsc.*', 'sub.*', 'alsc.id as acc_lk_sub_class_id','alsc.id as linkid','alsc.credit as link_credit')
                    ->orderBy('name','ASC')
                    ->get();

                $Category[$key]->Subjects =  $allElectiveSubjects;
            }

            $subjects    =  Subject::where([
                ['status','=','active'],
                ['subject_type','=','Core'],
            ])
                ->orderBy('name','ASC')
                ->get(['id','name','subject_type','code']);
            $allDept     =  Department::where('status','=','active')->orderBy('name','ASC')->get(['id','name']);

            $subjCategories = SubjectCategory::all();

            foreach($allSubjects as $key=>$subjectall)
            {
                $asignSubCategories = DB::table('subject_categories as subcats')
                    ->join('class_subject_categories as clsubcats', 'clsubcats.subject_category_id', '=', 'subcats.id')
                    ->where([['clsubcats.acc_lk_sub_class_id', $subjectall->acc_lk_sub_class_id],
                        ['clsubcats.deleted_at', null],
                        ['subcats.deleted_at', null]])
                    ->get();
                $allSubjects[$key]->cats = $asignSubCategories;
            }

            $linkele = AcademicLinkSubjectClass::where([
                ['class_id','=',$classId],
                ['acc_session_id','=',$this->currentSessionId],
            ])->get();
            $myPermissionIds  =  [];
            foreach ($linkele as $single){
                if($single->cat_id  <> null) {
                    $myPermissionIds[] = $single->subject_id;
                }
            }
//            dd($subjCategories,$allCategories);
            return view('deptclass.link_class_subject_new',[
                'classId'      =>  $cid,
                'allSubjects'  =>  $allSubjects,
                'class'        =>  $class,
                'subjects'     =>  $subjects,
                'allDept'      =>  $allDept,
                'subjCategories'  => $subjCategories,
                'allCategories'   => $allCategories,
                'Category'   => $Category,
                'ElectiveSubject'   => $ElectiveSubject,
                'myPermissionIds'       =>  $myPermissionIds,
                'class_Id'       =>  $classId,
                'sessclass'     =>  $sessclass,
                'sessclasscat'     =>  $sessclasscat,
            ]);
        }
        /*$allSubjects  =  DB::table('academic_link_subject_classes as alsc')
            ->join('subjects as sub','sub.id','=','alsc.subject_id')
            ->where([
                ['alsc.class_id','=',$classId],
                ['alsc.status','=','active'],
                ['alsc.deleted_at','=',null],
                ['sub.subject_type','=','Core'],
                ['sub.status','=','active'],
                ['sub.deleted_at','=',null],
                ['alsc.acc_session_id','=',$this->currentSessionId],
            ])
            ->select('alsc.*', 'sub.*', 'alsc.id as acc_lk_sub_class_id','alsc.id as linkid','alsc.credit as link_credit')
            ->orderBy('name','ASC')
            ->get();*/
    }

    public function demoDept(){
        $allDept    =   Department::orderBy('name', 'asc')->get();
        return view('deptclass.department1',[
            'allDept'   =>  $allDept
        ]);
    }

    public function retrieveBaseClass(Request $request){
        //dd($request->all());
        if ($request->exists('course_id')){
            //$allSpecial  =  AcademicSpecialization::where('course_id','=',$request->course_id)->get(['id','name']);
            $allSpecial  =  DB::table('academic_specializations as spe')
                ->join('session_specializations as sessSpe','spe.id','=','sessSpe.specialization_id')
                ->where([
                    ['sessSpe.acc_session_id','=',$this->currentSessionId],
                    ['spe.status','=','active'],
                    ['spe.deleted_at','=',null],
                    //['sessSpe.status','=','active'],
                    ['spe.course_id','=',$request->course_id],
                    ['sessSpe.deleted_at','=',null],
                ])
                ->select('spe.id as id','spe.name as name')
                ->orderBy('name','ASC')
                ->get();
            $spe         =  0;
            $allClass    =  null;
            if (count($allSpecial)>0){
                $spe  =  1;
            }
            else{
                /*$allClass  =  Clas::where([
                    ['type','=','course'],
                    ['type_id','=',$request->course_id],
                ])->orderBy('name','ASC')->get(['id','name']);*/
                $allClass  =  DB::table('classes as cls')
                    ->join('session_classes as sessCls','cls.id','=','sessCls.class_id')
                    ->where([
                        ['cls.type','=','course'],
                        ['cls.type_id','=',$request->course_id],
                        ['sessCls.acc_session_id','=',$this->currentSessionId],
                        ['cls.status','=','active'],
                        ['cls.deleted_at','=',null],
                        //['sessCls.status','=','active'],
                        ['sessCls.deleted_at','=',null],
                    ])
                    ->select('cls.id as id','cls.name as name')
                    ->orderBy('name','ASC')
                    ->get();
            }
            return response()->json([
                'spe'         =>  $spe,
                'allSpecial'  =>  $allSpecial,
                'allClass'    =>  $allClass,
            ]);
        }
        elseif ($request->exists('special_id')){
            /*$allClass  =  Clas::where([
                ['type','=','specialization'],
                ['type_id','=',$request->special_id],
            ])->orderBy('name','ASC')->get(['id','name']);*/
            $allClass  =  DB::table('classes as cls')
                ->join('session_classes as sessCls','cls.id','=','sessCls.class_id')
                ->where([
                    ['cls.type','=','specialization'],
                    ['cls.type_id','=',$request->special_id],
                    ['sessCls.acc_session_id','=',$this->currentSessionId],
                    ['cls.status','=','active'],
                    ['cls.deleted_at','=',null],
                    //['sessCls.status','=','active'],
                    ['sessCls.deleted_at','=',null],
                ])
                ->select('cls.id as id','cls.name as name')
                ->orderBy('name','ASC')
                ->get();
            return response()->json([
                'allClass'    =>  $allClass,
            ]);
        }
        else{
            /*$allClass  =  Clas::where([
                ['type_id','=',null],
            ])->orderBy('name','ASC')->get(['id','name']);*/
            $allClass  =  DB::table('classes as cls')
                ->join('session_classes as sessCls','cls.id','=','sessCls.class_id')
                ->where([
                    ['cls.type_id','=',null],
                    ['sessCls.acc_session_id','=',$this->currentSessionId],
                    ['cls.status','=','active'],
                    ['cls.deleted_at','=',null],
                    //['sessCls.status','=','active'],
                    ['sessCls.deleted_at','=',null],
                ])
                ->select('cls.id as id','cls.name as name')
                ->orderBy('name','ASC')
                ->get();
            return response()->json([
                'allClass'    =>  $allClass,
            ]);
        }
    }

    public function saveSpecialization(Request $request){
        //dd($request->all());
        $request->validate([
            'specialization_name'           =>  'required|unique:academic_specializations,name',
            'specialization_short_code'     =>  'required|unique:academic_specializations,short_code',
            'specialization_seat'           =>  'required|numeric',
            'course'                        =>  'required|numeric|exists:academic_courses,id',
            'specialization_type'           =>  'required',
            'specialization_type_duration'  =>  'required|numeric',
        ]);
        $dept   =   null;
        if ($request->exists('department')){
            $request->validate([
                'department' => 'required|numeric|exists:departments,id'
            ]);
            $dept   =   $request->department;
        }
        DB::beginTransaction();
        try{
            $talukNewSpecial  =  new AcademicSpecialization;
            $talukNewSpecial->name                  =  $request->specialization_name;
            $talukNewSpecial->short_code            =  $request->specialization_short_code;
            $talukNewSpecial->description           =  $request->specialization_description;
            //$talukNewSpecial->seat                  =  $request->specialization_seat;
            $talukNewSpecial->term_type             =  $request->specialization_type;
            $talukNewSpecial->term_type_duration    =  $request->specialization_type_duration;
            $talukNewSpecial->course_id             =  $request->course;
            $talukNewSpecial->dept_id               =  $dept;
            $talukNewSpecial->save();

            //seat session wise
            $newSessionSpecialization  =   new SessionSpecialization();
            $newSessionSpecialization->acc_session_id      =   $this->currentSessionId;
            $newSessionSpecialization->specialization_id   =   $talukNewSpecial->id;
            $newSessionSpecialization->seat                =   $request->specialization_seat;
            $newSessionSpecialization->save();

            DB::commit();
            return redirect()->back()->with('success',"Specialization Added Successfully");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Something Went Wrong");
        }
    }

    public function saveCourse(Request $request){
//        dd($request->all());
        $request->validate([
            'course_name'       => 'required|unique:academic_courses,name',
            'course_short_code' => 'required|unique:academic_courses,short_code',
            'course_duration'   => 'required|numeric'
        ]);

        $dept   =   null;
        if ($request->department<>null){
            $request->validate([
                'department' => 'required|numeric|exists:departments,id'
            ]);
            $dept   =   $request->department;
        }

        $special            =   1;
        $termType           =   null;
        $termTypeDuration   =   null;
        if (!$request->exists('course_specialization')){
            $request->validate([
                'course_type'          => 'required',
                'course_type_duration' => 'required|numeric',
                'course_seat'          => 'required|numeric',
            ]);
            $special    =   0;
            $termType           =   $request->course_type;
            $termTypeDuration   =   $request->course_type_duration;
        }
        DB::beginTransaction();
        try{
            $talukNewCourse  =  new AcademicCourse;
            $talukNewCourse->name                   = $request->course_name;
            $talukNewCourse->short_code             = $request->course_short_code;
            $talukNewCourse->duration               = $request->course_duration;
            $talukNewCourse->description            = $request->course_description;
            $talukNewCourse->has_specialization     = $special;
            //$talukNewCourse->seat                   = $request->course_seat;
            $talukNewCourse->term_type              = $termType;
            $talukNewCourse->term_type_duration     = $termTypeDuration;
            $talukNewCourse->dept_id                = $dept;
            $talukNewCourse->save();

            //seat session wise
            $newSessionCourse  =   new SessionCourse();
            $newSessionCourse->acc_session_id      =   $this->currentSessionId;
            $newSessionCourse->course_id           =   $talukNewCourse->id;
            $newSessionCourse->seat                =   $request->course_seat;
            $newSessionCourse->save();

            DB::commit();
            return redirect()->back()->with('success','Course Added Successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something Went Wrong');
        }
    }

    public function courses(){
        $allCourses  =  AcademicCourse::where('status','active')->orderBy('name','ASC')->get();
        $allDept     =  Department::where('status','active')->orderBy('name','ASC')->get();
        return view('deptclass.courses',[
            'allCourses'  =>  $allCourses,
            'allDept'     =>  $allDept
        ]);
    }

    public function specializations(){
        $allSpecial  =  AcademicSpecialization::where('status','active')->orderBy('name','ASC')->get();
        $allDept     =  Department::where('status','active')->orderBy('name','ASC')->get();
        $allCourse   =  AcademicCourse::where('status','active')->orderBy('name','ASC')->get();
        return view('deptclass.specializations',[
            'allSpecial'  =>  $allSpecial,
            'allDept'     =>  $allDept,
            'allCourse'   =>  $allCourse
        ]);
    }

    public function academicProcess(){
        return view('deptclass.academic-process');
    }


    //method to display all departments
    public function index(Request $request,$id=null){
        //dd(Session::getId());
        //dd(Car());
        //dd(Auth::user()->toArray());
        //$permission = Permission::create(['guard_name' => 'web', 'name' => 'delete articles']);
        //dd($permission);
        //Auth::user()->givePermissionTo($permission->name);
        //Auth::user()->revokePermissionTo('dept_create');
        //print_r(app('auth')->user()->can('delete articles'));
        //Auth::user()->assignRole('admin');

        //Role::findByName('student')->revokePermissionTo('dept_create');
        //dd(Auth::user()->getAllPermissions()->pluck('name'));
        $allDept    =   Department::orderBy('name', 'asc')->get();
        return view('deptclass.department',[
            'allDept'   =>  $allDept
        ]);
    }

    //xx

    //method to save new department
    public function saveDept(Request $request){
      //  dd($request->department_hod);
        $request->validate([
            'department_name'        =>  'required|unique:departments,name',
            'department_short_code'  =>  'required|unique:departments,short_code',
        ]);
        DB::beginTransaction();
        try {
            $newDepartment      =   new Department();
            $newDepartment->name            =   $request->department_name;
            $newDepartment->short_code      =   $request->department_short_code;
            $newDepartment->description     =   $request->department_description;
            $newDepartment->status          =   "active";
          //  dd($newDepartment);
            $newDepartment->save();

            //dept session wise
            $newSessionDepartment  =   new SessionDepartment();
            $login = Login::where([
                'unique_id' => $request->department_hod
            ])->first();
            $newSessionDepartment->acc_session_id  =   $this->currentSessionId;
            $newSessionDepartment->department_id   =   $newDepartment->id;
            $newSessionDepartment->save();

            DB::commit();
            return redirect()->back()->with([
                'success'       =>'Department Added Successfully',
                'acc_type'      =>  'dept'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong.');
        }
    }

    //method to delete a department
    public  function deptDelete(Request $request){
        $validator = Validator::make($request->all(), [
            'deptID' => 'required|exists:departments,id',
        ]);
        if (AcademicSpecialization::where('dept_id',$request->deptID)->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Specialization exist for this department',
            ]);
        }
        if (AcademicCourse::where('dept_id',$request->deptID)->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Course exist for this department',
            ]);
        }
        if (Subject::where([
            ['type','department'],
            ['type_id',$request->deptID],
        ])->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Subject exist for this department',
            ]);
        }
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                Department::destroy($request->deptID);
                DB::commit();
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Department deleted successfully.',
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong.',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors()->all()
            ]);
        }
    }

    //method to delete a class
    public  function classDelete(Request $request){
        $validator = Validator::make($request->all(), [
            'class_id' => 'required|exists:classes,id',
        ]);
//        dd(Section::where('classid',$request->class_id)->exists());
        if (Section::where('classid',$request->class_id)->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Section(s) exist for this class',
            ]);
        }
        if (AcademicLinkSubjectClass::where([
            ['class_id',$request->class_id],
        ])->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => " This Class has subject(s) linked.",
            ]);
        }
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $clas    =   Clas::findOrFail($request->class_id);
                $clas->code =   $clas->code.Carbon::now();
                $clas->deleted_at =   Carbon::now();
                $clas->update();

//                Clas::destroy($request->class_id);
                DB::commit();
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Class deleted successfully.',
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong.',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors()->all()
            ]);
        }
    }

    public  function classUnlink(Request $request){
        $validator = Validator::make($request->all(), [
            'sess_class_id' => 'required|exists:session_classes,id',
        ]);
        //check section linked
//        dd(Section::where('classid',$request->class_id)->exists());
        /*if (Section::where('classid',$request->class_id)->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Section(s) exist for this class',
            ]);
        }
        if (AcademicLinkSubjectClass::where([
            ['class_id',$request->class_id],
        ])->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => " This Class has subject(s) linked.",
            ]);
        }
        if ($validator->passes()) {*/
            DB::beginTransaction();
            try {
                $student = MyHelper::getStudentAssigned('class',$request->classID);
                if($student == 0) {
                    SessionClass::destroy($request->sess_class_id);
                    DB::commit();
                    return response()->json([
                        'status'  => 'success',
                        'message' => 'Class Unlink successfully.',
                    ]);
                }
                else{
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Student Already Assigned',
                    ]);
                }

            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong.',
                ]);
            }
        /*}
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors()->all()
            ]);
        }*/
    }

    //method to show all classes
    public function allClasses($id=null){
        /*if ($id<>null){
            $id =   Hashids::decode($id)[0];
            $dept=Department::findOrFail($id);
            $allClass = Clas::where('departmentid',$id)
                                ->orderBy('name', 'asc')->get();
            return view('deptclass.allclass',[
                        'allClass'      =>  $allClass,
                        'deptt'         =>  $dept
            ]);
        }
        else{*/
        $allClass    =  Clas::where('status','=','active')->orderBy('name', 'asc')->get();
        $allCourse   =  AcademicCourse::where('status','active')->orderBy('name','ASC')->get();
        return view('deptclass.allclass',[
            'allClass'   =>  $allClass,
            'allCourse'  =>  $allCourse
        ]);
        /*}*/
    }

    //method to update class student limit
    public function classStudentLimitUpdate(Request $request){
        $validator = Validator::make($request->all(), [
            'class_id'      => 'required|exists:classes,id',
            'student_limit' => 'required|numeric',
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $checkExist = SessionClass::where([
                    ['acc_session_id',  $this->currentSessionId],
                    ['class_id',        $request->class_id]
                ])->first();
                if (!empty($checkExist)) {
                    $checkExist->student_limit = $request->student_limit;
                    $checkExist->update();
                } else {
                    $newSessionSubject = new SessionClass;
                    $newSessionSubject->acc_session_id  =   $this->currentSessionId;
                    $newSessionSubject->class_id        =   $request->class_id;
                    $newSessionSubject->student_limit   =   $request->student_limit;
                    $newSessionSubject->save();
                }
                DB::commit();
                return response()->json([
                    'status'  => 'success',
                    'message' => "Class student limit updated successfully.",
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => "Something went wrong."
                ]);
            }
        }
    }

    //method to save new class when department is enable
    public function saveClass(Request $request){
        //dd($request->all());
        $request->validate([
            'class_name'     =>  'required',
            'class_short_code'     =>  'required|unique:classes,code,NULL,id,deleted_at,NULL',
            'class_student_limit'  =>  'required|numeric',
            'level'  =>  'required|numeric',
        ]);
        $ty  =  0;
        if ($request->exists('courseCheck')){
            $request->validate([
                'course'  =>  'required|numeric|exists:academic_courses,id',
            ]);
            $ty  =  1;
            if ($request->exists('special')){
                $request->validate([
                    'special'  =>  'required|numeric|exists:academic_specializations,id',
                ]);
                $ty  =  2;
            }
            else {
                $count = AcademicSpecialization::where('course_id', '=', $request->course)->count();
                if ($count > 0) {
                    return redirect()->back()->with('error', 'specialization field is required');
                }
            }
        }
        DB::beginTransaction();
        try{
            //dd('aa');
            if ($ty==0){
                //dd('aa11');
                if (Clas::where([
                    ['name'      ,'=',  $request->className],
                    ['type'      ,'=',  'school'],
                    ['type_id'   ,'=',    null],
                ])->exists()){
                    return redirect()->back()->with([
                        'status'    =>  'error',
                        'message'   =>  'Class Already Exists for this School!'
                    ]);
                }
            }
            elseif ($ty==1){
                if (Clas::where([
                    ['name'      ,'=',  $request->className],
                    ['type'      ,'=',  'course'],
                    ['type_id'   ,'=',  $request->course],
                ])->exists()){
                    return redirect()->back()->with([
                        'status'    =>  'error',
                        'message'   =>  'Class Already Exists for this Course!'
                    ]);
                }
            }
            elseif ($ty==2){
                if (Clas::where([
                    ['name'       ,'=',  $request->className],
                    ['type'       ,'=',  'specialization'],
                    ['type_id'    ,'=',  $request->special],
                ])->exists()){
                    return redirect()->back()->with([
                        'status'    =>  'error',
                        'message'   =>  'Class Already Exists for this Specialization!'
                    ]);
                }
            }
            else{}

            $newClass   =   new Clas;
            $newClass->name            =   $request->class_name;
            $newClass->code            =   $request->class_short_code;
            //$newClass->student_limit   =   $request->class_student_limit;
            $newClass->level           =   $request->level;
            $newClass->description     =   $request->class_description;

            if ($ty==0){
                $newClass->type        =   "school";
            }
            elseif ($ty==1){
                $newClass->type        =   "course";
                $newClass->type_id     =   $request->course;
            }
            elseif ($ty==2){
                $newClass->type        =   "specialization";
                $newClass->type_id     =   $request->special;
            }
            else{}

            $newClass->save();

            //student limit session wise
            $newSessionClass  =   new SessionClass();
            $newSessionClass->acc_session_id      =   $this->currentSessionId;
            $newSessionClass->class_id            =   $newClass->id;
            $newSessionClass->student_limit       =   $request->class_student_limit;

            $newSessionClass->save();

            DB::commit();
            return redirect()->back()->with([
                'success'=>'Class Added Successfully',
                'acc_type'      =>  'class'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    //method to show all classes of no department
    public function allClassesNoDept(){
        $allClass = Clas::where('departmentid',null)
            ->orderBy('name', 'asc')->get();
        return view('deptclass.allclassnodept',[
            'allClass'  =>  $allClass
        ]);
    }

    //method to save class when department is disable
    public function saveClassNoDept(Request $request){
        if(!Clas::where(['name'=>$request->className,'departmentid'=>null])->exists()){
            $newClass   =   new Clas();
            $newClass->name             =   $request->className;
            $newClass->code             =   $request->classCode;
            $newClass->student_limit    =   $request->studentLimit;
            $newClass->status           =   "active";
            $newClass->departmentid     =   null;
            if($newClass->save()){
                return response()->json([
                    'status'            =>      'success',
                    'classID'           =>      $newClass->id,
                    'classNamee'        =>      $newClass->name
                ]);
            }
        }else{
            return response()->json([
                'status'        =>      'fail',
                'message'       =>      'Class Already Exists !'
            ]);
        }
    }

    //method to retrieve all section of a particular class
    public function allSection($id){
//        dd('aaa');
//        dd($this->currentSessionId);
        $id         =   Hashids::decode($id)[0];
        $clas       =   Clas::findOrFail($id);
        $sessionClassLimit  =   SessionClass::where([
            ['acc_session_id',$this->currentSessionId],
            ['class_id',$id],
        ])->first(['student_limit']);
        if (!empty($sessionClassLimit)){
            $clas->student_limit    =   $sessionClassLimit->student_limit;
        }
        else{
            $clas->student_limit    =   0;
        }
        $allSection =   Section::where('classid',$id)->orderBy('name', 'asc')->get();

        $totAlloted =   DB::table('sections as sec')
            ->join('session_sections as secSec','sec.id','=','secSec.section_id')
            ->where([
                ['secSec.acc_session_id',$this->currentSessionId],
                ['sec.classid',$id],
                ['sec.deleted_at',null],
                ['secSec.deleted_at',null],
            ])
            ->sum('secSec.student_limit');

        $session_sections   =   DB::table('sections as sec')
            ->join('session_sections as secSec','sec.id','=','secSec.section_id')
            ->where([
                ['secSec.acc_session_id',$this->currentSessionId],
                ['sec.classid',$id],
                ['sec.deleted_at',null],
                ['secSec.deleted_at',null],
                ['sec.status',"active"],
            ])
            ->get(['secSec.id as secSec_id','secSec.section_id','secSec.section_teacher','secSec.alt_tea_id']);
//        dd($session_sections);
        return view('deptclass.allsection_new',[
            'allSection'        =>  $allSection,
            'clas'              =>  $clas,
            'totAlloted'        =>  $totAlloted,
            'session_sections'  =>  $session_sections,
            'currentSessionId'  =>  $this->currentSessionId
        ]);
    }

    public function allSections(){
//        dd('aa');
        $allSections    =   MyHelper::academic('sections',$this->currentSessionId);
        return response()->json([
            'status'    =>  "success",
            'data'      =>  $allSections
        ]);
    }

    //method to save new section
    public function saveSection(Request $request,$id){
        $request->validate([
            'sectionName'  =>  'required',
            'sectionCode'  =>  'required|unique:sections,code',
            'studentLimit' =>  'required|numeric|gt:0',
        ]);
        DB::beginTransaction();
        try{
//            dd($request->all());
            $check     =   SessionClass::where([
                ['acc_session_id',$this->currentSessionId],
                ['class_id',$id],
            ])->get()->last();
            //check if section student limit is less than or equal to class student limit
            if ($check->student_limit>=$request->studentLimit){
                //check student limit of each sections of particular class
                $checkSectionTotal =   DB::table('sections as sec')
                    ->join('session_sections as secSec','sec.id','=','secSec.section_id')
                    ->where([
                        ['secSec.acc_session_id',$this->currentSessionId],
                        ['sec.classid',$id],
                    ])
                    ->sum('secSec.student_limit');
                //$checkSectionTotal  =   Section::where(['classid'=>$id])->sum('student_limit');
                $remaining  =   $check->student_limit-$checkSectionTotal;
                if ($remaining>=$request->studentLimit){
//                    dd('aa');
                    if(!Section::where(['name'=>$request->sectionName,'classid'=>$id])->exists()){
                        $newSection     =   new Section();
                        $newSection->name           =   $request->sectionName;
                        $newSection->code           =   $request->sectionCode;
                        //$newSection->student_limit  =   $request->studentLimit;
                        $newSection->classid        =   $id;
                        $newSection->description    =   $request->section_description;
                        $newSection->save();
                        //session section limit
                        $newSessionSectionLimit =   new SessionSection;
                        $newSessionSectionLimit->acc_session_id     =   $this->currentSessionId;
                        $newSessionSectionLimit->section_id         =   $newSection->id;
                        $newSessionSectionLimit->student_limit      =   $request->studentLimit;
                        $newSessionSectionLimit->save();
                        DB::commit();
                        return redirect()->back()->with('success','Section Saved Successfully');
                    }else{
                        return redirect()->back()->with('error','Section Already Exists !');
                    }
                }
                else{
//                    dd('aa');
                    DB::commit();
                    return redirect()->back()->with('error','Remaining Student limit is less than You Entered !');
                }
            }
            else{
//                dd('bb');
                DB::commit();
                return redirect()->back()->with('error','Greater than Class Student Limits !');
            }

        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something Went Wrong');
        }
    }

    //method to delete a section
    public function sectionDelete(Request $request){
        if (AdmittedStudent::where('section_id',$request->sectionID)->exists()){
            return response()->json([
                'status'    => 'error',
                'message'   => 'Student Exists for this section'
            ]);
        }
        elseif (PreAdmissionSubmission::where('section_id',$request->sectionID)->exists()){
            return response()->json([
                'status'    => 'error',
                'message'   => 'Pre-Admission Exists for this section'
            ]);
        }
        elseif (AcademicStudentSession::where('section_id',$request->sectionID)->exists()){
            return response()->json([
                'status'    => 'error',
                'message'   => 'Student Exists for this section'
            ]);
        }
        else{
            DB::beginTransaction();
            try {
                Section::findOrFail($request->sectionID)->delete();
                SessionSection::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['section_id',$request->sectionID],
                ])->delete();
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message'   => 'Section deleted successful'
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'    => 'error',
                    'message'   => 'Something went wrong'
                ]);
            }
        }
    }

    //method to delete a subject
    public function subjectDelete(Request $request){
        $validator = Validator::make($request->all(), [
            'subject_id' => 'required|exists:subjects,id',
        ]);
        if (AcademicLinkSubjectClass::where([
            ['subject_id',$request->subject_id],
        ])->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => " This Subject is linked to class.",
            ]);
        }
        if (ElectiveSubjectsAllocation::where('subject_id',$request->subject_id)->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'This elective subject is allotted by student(s)',
            ]);
        }
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $subject    =   Subject::findOrFail($request->subject_id);
                $subject->name  =   $subject->name."_".Carbon::now();
                $subject->code  =   $subject->code."_".Carbon::now();
                $subject->update();
                Subject::destroy($request->subject_id);
                DB::commit();
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Subject deleted successfully.',
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage(),
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors()->all()
            ]);
        }

    }

    public function retrieveSpecial(Request $request){
        $allSpe  =  AcademicSpecialization::where([
            'dept_id' => $request->dept_id,
            'status'  => 'active'
        ])->get();

        return response()->json([
            'allSpe' =>  $allSpe
        ]);
    }

    //method to retrieve all subjects based on section
    public function allSubject(){
        $allSubject =   Subject::where('status','active')->orderBy('name', 'asc')->get();
        $allDept    =   Department::where('status','active')->orderBy('name','ASC')->get();

        /*$section    =   Section::findOrFail($id);
        $allSubject =   Subject::where('sectionid',$id)->orderBy('name', 'asc')->get();

        $allDept    =   Department::where('status','active')->orderBy('name','ASC')->get();
        $checkAllocatedelectiveSubjects=DB::table('subjects as s')
                                        ->join('elective_subjects_allocations as esa','s.id','esa.subject_id')
                                        ->get();*/
        return view('deptclass.allsubject',[
            'allSubject'  =>  $allSubject,
            'allDept'     =>  $allDept
        ]);
    }

    //method to save a new subject
    public function saveSubject(Request $request){
        //dd($request->all());
        $request->validate([
            'subject_name'       =>  'required',
            'subject_code'       =>  'required|unique:subjects,code',
            'subject_credit'     =>  'numeric',
            //'subject_credit'     =>  'required|numeric',
            'subject_type'       =>  'required',
        ]);
        $studentLimit   =   null;
        if ($request->subject_type=="Elective"){
            /*$request->validate([
                'student_limit'       =>  'required|numeric',
            ]);
            $studentLimit   =   $request->student_limit;*/
        }
        DB::beginTransaction();
        try{
            if(!Subject::where(['name'=>$request->subjectName])->exists()){
                $newSubject     =   new Subject();
                $newSubject->name           =   $request->subject_name;
                $newSubject->code           =   $request->subject_code;
                if ($request->exists('subject_credit')) {
                    $newSubject->credit = $request->subject_credit;
                }
                $newSubject->subject_type   =   $request->subject_type;
                $newSubject->description    =   $request->subject_description;

                if (($request->has('enDept'))&&(!$request->has('enSpecialization'))){
                    $request->validate([
                        'department'       =>  'required|exists:departments,id',
                    ]);
                    $newSubject->type      =   'department';
                    $newSubject->type_id   =   $request->department;
                }
                elseif (($request->has('enDept'))&&($request->has('enSpecialization'))){
                    $request->validate([
                        'department'       =>  'required|exists:departments,id',
                        'specialization'   =>  'required|exists:academic_specializations,id',
                    ]);
                    $newSubject->type      =   'specialization';
                    $newSubject->type_id   =   $request->specialization;
                }
                else{}

                $newSubject->save();

                /*if ($studentLimit<>null){
                    //student limit session wise
                    $newSessionSubject  =   new SessionSubject;
                    $newSessionSubject->acc_session_id         =   $this->currentSessionId;
                    $newSessionSubject->subject_id             =   $newSubject->id;
                    $newSessionSubject->student_limit          =   $studentLimit;
                    $newSessionSubject->save();
                }*/
                DB::commit();

                return redirect()->back()->with([
                    'success'       =>  'Subject added Successfully',
                    'acc_type'      =>  'subject'
                ]);
            }else{
                return redirect()->back()->with('error','Subject Already Exist');
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Something Went Wrong");
        }
    }

    //method to update elective subject student limit
    public function electiveSubjectStudentLimitUpdate(Request $request){
        $validator = Validator::make($request->all(), [
            'subjectID'         => 'required|exists:subjects,id',
            'student_limit'     => 'required|numeric',
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $checkExist =   SessionSubject::where([
                    ['acc_session_id',  $this->currentSessionId],
                    ['subject_id',      $request->subjectID]
                ])->first();
                if (!empty($checkExist)){
                    $checkExist->student_limit  =   $request->student_limit;
                    $checkExist->update();
                }
                else{
                    $newSessionSubject  =   new SessionSubject;
                    $newSessionSubject->acc_session_id         =   $this->currentSessionId;
                    $newSessionSubject->subject_id             =   $request->subjectID;
                    $newSessionSubject->student_limit          =   $request->student_limit;
                    $newSessionSubject->save();
                }
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Subject student limit updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update subject name
    public function updateSubjectName(Request $request){
        $validator = Validator::make($request->all(), [
            'subjectID' => 'required|exists:subjects,id',
            'subjectName' => 'required|unique:subjects,name,'.$request->subjectID,
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateSubjectName          =   Subject::findOrFail($request->subjectID);
                $updateSubjectName->name    =   $request->subjectName;
                $updateSubjectName->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Subject name updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update subject code
    public function updateSubjectCode(Request $request){
        $validator = Validator::make($request->all(), [
            'subjectID'     => 'required|exists:subjects,id',
            'subjectCode'   => 'required|unique:subjects,code,'.$request->subjectID,
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateSubjectCode          =   Subject::findOrFail($request->subjectID);
                $updateSubjectCode->code    =   $request->subjectCode;
                $updateSubjectCode->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Subject code updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update subject credit
    public function updateSubjectCredit(Request $request){
        $validator = Validator::make($request->all(), [
            'subjectID'     => 'required|exists:subjects,id',
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateSubjectCredit            =   Subject::findOrFail($request->subjectID);
                $updateSubjectCredit->credit    =   $request->subjectCredit;
                $updateSubjectCredit->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Subject credit updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update department name
    public function updateDeptName(Request $request){
        $validator = Validator::make($request->all(), [
            'deptID' => 'required|exists:departments,id',
            'mytype' => 'required',
            'departmentValue' => 'required',
        ]);
        if ($request->mytype=="name"){
            $mymessage  =   "The department name has been updated successfully";
            $validator = Validator::make($request->all(), [
                'departmentValue' => 'required|unique:departments,name,'.$request->deptID,
            ],
                ['departmentValue.unique:departments,name,'.$request->deptID => 'The department name has already been taken.']
            );
        }
        elseif ($request->mytype=="code"){
            $mymessage  =   "The department short code has been updated successfully";
            $validator = Validator::make($request->all(), [
                'departmentValue' => 'required|unique:departments,short_code,'.$request->deptID,
            ],
                ['departmentValue.unique:departments,name,'.$request->deptID => 'The department short code has already been taken.']
            );
        }
        else{}

        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updatedept     =   Department::findOrFail($request->deptID);
                $type   =   $request->mytype;
                if($type=="name"){
                    $updatedept->name   =   $request->departmentValue;
                }
                elseif ($type=="code"){
                    $updatedept->short_code   =   $request->departmentValue;
                }
                else{}
                $updatedept->update();
                DB::commit();
                return response()->json([
                    'status'   =>  'success',
                    'message'  =>  $mymessage,
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
            }
        }
        return response()->json(['error'=>$validator->errors()->all()]);
    }

    //method to update class name
    public function updateClassName(Request $request){
        $validator = Validator::make($request->all(), [
            'classID'   => 'required|exists:classes,id',
            'className' => 'required|unique:classes,name,'.$request->classID,
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateClassName    =   Clas::findOrFail($request->classID);
                $updateClassName->name  =   $request->className;
                $updateClassName->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Class name updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    public function updateClassLevel(Request $request){
        $validator = Validator::make($request->all(), [
            'classID'   => 'required|exists:classes,id',
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateClass    =   Clas::findOrFail($request->classID);
                $updateClass->level  =   $request->classLevel;
                $updateClass->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Class level updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update class code
    public function updateClassCode(Request $request){
        $validator = Validator::make($request->all(), [
            'classID'   => 'required|exists:classes,id',
            'classCode' => 'required|unique:classes,code,'.$request->classID,
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateClassCode        =   Clas::findOrFail($request->classID);
                $updateClassCode->code  =   $request->classCode;
                $updateClassCode->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Class code updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update section name
    public function updateSectionName(Request $request){
        $validator = Validator::make($request->all(), [
            'sectionID'     =>  'required|exists:sections,id',
//            'sectionName'   =>  'required|unique:sections,name,'.$request->sectionID,
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateSectionName          =   Section::findOrFail($request->sectionID);
                $updateSectionName->name    =   $request->sectionName;
                $updateSectionName->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Section name updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update section code
    public function updateSectionCode(Request $request){
        $validator = Validator::make($request->all(), [
            'sectionID'     =>  'required|exists:sections,id',
            'sectionCode'   =>  'required|unique:sections,code,'.$request->sectionID,
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateSectionCode          =   Section::findOrFail($request->sectionID);
                $updateSectionCode->code    =   $request->sectionCode;
                $updateSectionCode->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Section code updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    public function updateSectionDescription(Request $request){
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'sectionID'            =>  'required|exists:sections,id',
        ]);
        if ($validator->passes()) {
            DB::beginTransaction();
            try {
                $updateSectionCode          =   Section::findOrFail($request->sectionID);
                $updateSectionCode->description    =   $request->sectionDescription;
                $updateSectionCode->update();
                DB::commit();
                return response()->json([
                    'status'   => 'success',
                    'message'  =>  "Section description updated successfully.",
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'   => 'error',
                    'message'  =>  "Something went wrong."
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update section student limit
    public function sectionStudentLimitUpdate(Request $request){
        $validator = Validator::make($request->all(), [
            'sectionID'       =>  'required|exists:sections,id',
            'student_limit'   =>  'required|numeric',
        ]);
        if ($validator->passes()) {
            $check     =   SessionClass::where([
                ['acc_session_id',$this->currentSessionId],
                ['class_id',$request->classId],
            ])->get()->last();
            //check if section student limit is less than or equal to class student limit
            if ($check->student_limit>=$request->student_limit){
                //check student limit of each sections of particular class
                $checkSectionTotal =   DB::table('sections as sec')
                    ->join('session_sections as secSec','sec.id','=','secSec.section_id')
                    ->where([
                        ['secSec.acc_session_id',$this->currentSessionId],
                        ['sec.classid',$request->classId],
                    ])
                    ->where('secSec.section_id','<>',$request->sectionID)
                    ->where([
                        'sec.deleted_at'    =>  null,
                        'secSec.deleted_at'    =>  null,
                    ])
//                    ->get();
                    ->sum('secSec.student_limit');
//                dd($checkSectionTotal);
                $remaining      =   $check->student_limit   -   $checkSectionTotal;
                //dd($check->student_limit,$checkSectionTotal);
                if ($remaining>=$request->student_limit){
                    $checkExist = SessionSection::where([
                        ['acc_session_id',  $this->currentSessionId],
                        ['section_id',      $request->sectionID]
                    ])->first();
                    if (!empty($checkExist)) {
                        $checkExist->student_limit = $request->student_limit;
                        $checkExist->update();
                    } else {
                        $newSessionSubject = new SessionSection;
                        $newSessionSubject->acc_session_id  =   $this->currentSessionId;
                        $newSessionSubject->section_id      =   $request->sectionID;
                        $newSessionSubject->student_limit   =   $request->student_limit;
                        $newSessionSubject->save();
                    }
                    return response()->json([
                        'status'  => 'success',
                        'message' => 'Student limit updated successful.',
                    ]);
                }
                else{
                    return response()->json([
                        'status'    =>  'error',
                        'message'   =>  'Remaining Student limit is : '.$remaining.'!'
                    ]);
                }
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Class Student Limit : '.$check->student_limit.' !'
                ]);
            }
        }
        return response()->json([
            'status' => 'errors',
            'errors' => $validator->errors()->all()
        ]);
    }

    //method to update subject type
    public function updateSubjectType(Request $request){
        $changeSubjectType      =   Subject::findOrFail($request->subjectID);
        $changeSubjectType->subject_type    =   $request->subjectType;
        if($request->subjectType=='Core'){
            $changeSubjectType->student_limit   =   null;
        }
        elseif($request->subjectType=='Elective'){
            $changeSubjectType->student_limit   =   0;
        }
        $changeSubjectType->update();
        if ($request->subjectType=='Core'){
            $deleteAllocationOfElectiveSubjects     =   ElectiveSubjectsAllocation::where('subject_id',$request->subjectID)->delete();
        }
        return response()->json([
            'status' => 'success',
        ]);
    }

    public function saveClassSubjectCategory(Request $request){

        //dd($request->all());
        $request->validate([
            'acc_lk_sub_class_id'  => "required",
            'sub_category'  => "required"
        ]);

        $categories_data_not_required = DB::table('subject_categories as subCat')
                                        ->join('class_subject_categories as classSubCat', 'classSubCat.subject_category_id', '=', 'subCat.id')
                                        ->whereNotIn('classSubCat.subject_category_id', $request->sub_category)
                                        ->where([['classSubCat.acc_lk_sub_class_id', $request->acc_lk_sub_class_id],
                                                ['subCat.deleted_at', null],
                                                ['classSubCat.deleted_at', null]])
                                        ->get();



            DB::beginTransaction();
            try{

                foreach ($request->sub_category as $key=>$sub_category){

                    if(!ClassSubjectCategory::where([['acc_lk_sub_class_id', $request->acc_lk_sub_class_id],['subject_category_id', $sub_category]])->first())
                    {
                        $newsubCategory =   new ClassSubjectCategory;
                        $newsubCategory->acc_lk_sub_class_id   =   $request->acc_lk_sub_class_id;
                        $newsubCategory->subject_category_id   =   $sub_category;
                        $newsubCategory->save();
                    }
                }

                foreach($categories_data_not_required as $categoriy_data_not_required)
                {
                    //section_time_tables,,,category_id,,subject_id,,,
                    //acc_link.....primarykey_class_id, seesion_id
                   // CHECK if Not Exist....

                   $ac_link_sub_cls = AcademicLinkSubjectClass::findOrFail($request->acc_lk_sub_class_id);
                   //dd($ac_link_sub_cls);
                   $academic_session = AcademicSession::findOrFail($ac_link_sub_cls->acc_session_id);

                    $check_exist = DB::table('section_time_tables as sc')
                                    ->join('sections as s', 's.id', '=', 'sc.section_id')
                                    ->join('classes as cl', 'cl.id', '=', 's.classid')
                                    ->where([['sc.category_id', $categoriy_data_not_required->subject_category_id],
                                            ['sc.deleted_at', null],
                                            ['cl.id', $ac_link_sub_cls->class_id],
                                            ['cl.deleted_at', null],
                                            ['sc.subject_id', $ac_link_sub_cls->subject_id],
                                            ['s.deleted_at', null]])
                                    ->whereBetween('sc.date', [$academic_session->start_date, $academic_session->end_date])
                                    ->get();
                    //dd($check_exist);
                    if($check_exist->isEmpty())
                    {
                        //dd($check_exist);
                        ClassSubjectCategory::where([['acc_lk_sub_class_id', $request->acc_lk_sub_class_id], ['subject_category_id', $categoriy_data_not_required->subject_category_id]])->delete();
                    }
                    else
                    {
                        //dd($check_exist);
                        DB::rollBack();
                        return redirect()->back()->with('error','Subject category already asigned');
                    }
                }
                DB::commit();
                return redirect()->back()->with('success','Subject(s) Category Assigned Successfully');
            }
            catch (\Exception $e){
                DB::rollBack();
                return redirect()->back()->with('error','Something Went Wrong');
            }

    }

    public function getClassSubjectCategory(Request $request){
        $sub_category     =   ClassSubjectCategory::where('acc_lk_sub_class_id', $request->acc_lk_sub_class_id)->get();

        return response()->json([
            'status' => 'success',
            'data'  => $sub_category,
        ]);

    }

    public function updateTypeStatus(Request $request){
//        dd($request->all());
        $type      =   $request->type;
        $type_id   =   $request->type_id;
        $status    =   $request->status;
        if ($type=="subject"){
            $check  =   Subject::findOrFail($type_id);
            if ($check->status=="active"){
                $check->status  =   "deactive";
            }
            else{
                $check->status  =   "active";
            }
            $check->update();
            return response()->json([
                'status'    =>  "success",
                'login_status'  =>  $check->status
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "error",
            ]);
        }
    }

    public function updateSectionTeacher(Request $request){
        //dd($request->all());
        $request->validate([
            'teacher_type'  =>  'required',
            'unique_id'      =>  'required|exists:logins,unique_id',
            'sessionsection' =>  'required|exists:session_sections,id',
        ]);
        $check  =   Login::where('unique_id',$request->unique_id)->first();
        if ($check->user_type=="teacher"){
            $sessSecCheck   =   SessionSection::findOrfail($request->sessionsection);
            if ($request->teacher_type=="main") {
                $sessSecCheck->section_teacher = $check->id;
            }
            elseif ($request->teacher_type=="alt") {
                $sessSecCheck->alt_tea_id = $check->id;
            }
            else{
                return redirect()->back()->with('error','Invalid');
            }
           // dd($sessSecCheck);
            $sessSecCheck->update();
            return redirect()->back()->with('success','Class teacher saved successfully.');
        }
        else{
            return redirect()->back()->with('error','Please select unique id for teacher.');
        }

    }

    public function uniqueIdName(Request $request){
//        dd($request->all());
        $validator = Validator::make($request->all(), [
            'unique_id'      =>  'required|exists:logins,unique_id',
        ]);
        if ($validator->passes()) {
            $check = Login::where('unique_id', $request->unique_id)->first();
            if ($check->user_type == "teacher") {
                $name = MyHelper::getUserDetail($check->user_type, $check->user_id);
                return response()->json([
                    'status' => 'success',
                    "message" => $name
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    "message" => "Please select unique id for teacher."
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors()->all()
            ]);
        }
    }

    public function updateSubjectCreditClass(Request $request){
        //dd($request->all());
        $link   =   AcademicLinkSubjectClass::findOrFail($request->linkid);
        $link->credit   =   $request->credit;
        if ($link->update()){
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Update Successful"
            ]);
        }
        return response()->json([
            'status'    =>  "error",
            'message'   =>  "Update Failed"
        ]);
    }

    public function dashboardSearch(Request $request){
        $searchKey  =   $request->search;

        $user_type = Auth::user()->user_type;

        $login = Login::where([
            'user_id' => Auth::user()->user_id,
            'user_type' => $user_type
        ])->first();

       /* $permission_student = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'student-search',
                'model_has_permissions.model_id' => $login->id
            ])->first();
        $permission_teacher = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'teacher-search',
                'model_has_permissions.model_id' => $login->id
            ])->first();
        $permission_staff = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'staff-search',
                'model_has_permissions.model_id' => $login->id
            ])->first();*/

        $all_unique_ids =   [];
        $userArray = [];
        $studentsArray = [];
        $staffArray = [];

        if (Auth::user()->hasPermissionTo('teacher-search')) {
            if (is_numeric($searchKey)) {
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        "user_type" => 'teacher'
                    ])->first();
                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $userArray[] = MyHelper::singleUserDetail($loginTable->user_id, "teacher");
                    }
                } else {
//                dd('phone');
                    //teacher phone
                    $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                    $phoneDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $groupTypeID->id)
                        ->where('df.field_id', 'teacher_phone')
                        ->select('df.id')
                        ->first();
//            dd($studentFirstNameDFid);
                    $users = DB::table('teachers as usr')
                        ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                        ->where([
                            'usr.deleted_at' => null,
                            'ui.deleted_at' => null,
                            'ui.dynamic_field_id' => $phoneDFid->id,
                        ])
                        ->where('value', 'LIKE', "%{$searchKey}%")
                        ->select('usr.id', 'ui.value')
                        ->get();
//            dd($users);
                    foreach ($users as $user) {
                        $login = Login::where([
                            'user_type' => "teacher",
                            'user_id' => $user->id,
                        ])->first();
                        if (!in_array($login->search, $all_unique_ids, true)) {
                            array_push($all_unique_ids, $login->search);
                            $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                        }
                    }

                }
            } elseif (is_string($searchKey)) {
                //student name
//            dd('string');
                $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                $firstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'teacher_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users = DB::table('teachers as usr')
                    ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                    ->where([
                        'usr.deleted_at' => null,
                        'ui.deleted_at' => null,
                        'ui.dynamic_field_id' => $firstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('usr.id', 'ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "teacher",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                    }
                }
            } else {
                dd('other 2');
            }
        }
        elseif ($user_type=="super_admin"||$user_type=="admin"){
            if (is_numeric($searchKey)) {
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        "user_type" => 'teacher'
                    ])->first();
                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $userArray[] = MyHelper::singleUserDetail($loginTable->user_id, "teacher");
                    }
                } else {
//                dd('phone');
                    //teacher phone
                    $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                    $phoneDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $groupTypeID->id)
                        ->where('df.field_id', 'teacher_phone')
                        ->select('df.id')
                        ->first();
//            dd($studentFirstNameDFid);
                    $users = DB::table('teachers as usr')
                        ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                        ->where([
                            'usr.deleted_at' => null,
                            'ui.deleted_at' => null,
                            'ui.dynamic_field_id' => $phoneDFid->id,
                        ])
                        ->where('value', 'LIKE', "%{$searchKey}%")
                        ->select('usr.id', 'ui.value')
                        ->get();
//            dd($users);
                    foreach ($users as $user) {
                        $login = Login::where([
                            'user_type' => "teacher",
                            'user_id' => $user->id,
                        ])->first();
                        if (!in_array($login->search, $all_unique_ids, true)) {
                            array_push($all_unique_ids, $login->search);
                            $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                        }
                    }

                }
            } elseif (is_string($searchKey)) {
                //student name
//            dd('string');
                $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                $firstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'teacher_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users = DB::table('teachers as usr')
                    ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                    ->where([
                        'usr.deleted_at' => null,
                        'ui.deleted_at' => null,
                        'ui.dynamic_field_id' => $firstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('usr.id', 'ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "teacher",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                    }
                }
            } else {
                dd('other 2');
            }
        }

        if (Auth::user()->hasPermissionTo('student-search')) {
            if (is_numeric($searchKey)) {
//            dd('number');
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        'user_type' => "student"
                    ])->first();
                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $studentsArray[] = MyHelper::singleUserDetail($loginTable->user_id, "student");
                    }
                } else {
                    //parents phone
                    $parents = ParentGuardian::where('mobile', 'LIKE', "%{$searchKey}%")->get(['id']);
                    foreach ($parents as $parent) {
                        $students = AdmittedStudent::where('parent_id', $parent->id)->get(['id']);
                        foreach ($students as $student) {
                            $login = Login::where([
                                'user_type' => "student",
                                'user_id' => $student->id,
                            ])->first();
                            if (!in_array($login->search, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $login->search);
                                $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                            }
                        }
                    }
//                    dd($parents);
//                    dd('phone');
                }
            } elseif (is_string($searchKey)) {
//            dd('string');
                //student name
//            dd('string');
                $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                $studentFirstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                    ->where('df.field_id', 'student_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $students = DB::table('admitted_students as ads')
                    ->join('student_inserts as si', 'ads.id', '=', 'si.student_id')
                    ->where([
                        'ads.deleted_at' => null,
                        'si.deleted_at' => null,
                        'si.dynamic_field_id' => $studentFirstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('ads.id', 'si.value')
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
            } else {
                dd('other 2');
            }
        }
        elseif ($user_type=="super_admin"||$user_type=="admin"){
            if (is_numeric($searchKey)) {
//            dd('number');
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        'user_type' => "student"
                    ])->first();
                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $studentsArray[] = MyHelper::singleUserDetail($loginTable->user_id, "student");
                    }
                } else {
                    //parents phone
                    $parents = ParentGuardian::where('mobile', 'LIKE', "%{$searchKey}%")->get(['id']);
                    foreach ($parents as $parent) {
                        $students = AdmittedStudent::where('parent_id', $parent->id)->get(['id']);
                        foreach ($students as $student) {
                            $login = Login::where([
                                'user_type' => "student",
                                'user_id' => $student->id,
                            ])->first();
                            if (!in_array($login->search, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $login->search);
                                $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                            }
                        }
                    }

//                    dd($parents);
//                    dd('phone');
                }
            } elseif (is_string($searchKey)) {
//            dd('string');
                //student name
//            dd('string');
                $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                $studentFirstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                    ->where('df.field_id', 'student_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $students = DB::table('admitted_students as ads')
                    ->join('student_inserts as si', 'ads.id', '=', 'si.student_id')
                    ->where([
                        'ads.deleted_at' => null,
                        'si.deleted_at' => null,
                        'si.dynamic_field_id' => $studentFirstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('ads.id', 'si.value')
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
            } else {
                dd('other 2');
            }
        }
        //dd($studentsArray);
        if (Auth::user()->hasPermissionTo('staff-search')) {
            if (is_numeric($searchKey)) {
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        "user_type" => 'staff'
                    ])->first();
                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $staffArray[] = MyHelper::singleUserDetail($loginTable->user_id, "staff");
                    }
                } else {
//                dd('phone');
                    //teacher phone
                    $groupTypeID = GroupType::where('group_type', 'staff')->first();
                    $phoneDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $groupTypeID->id)
                        ->where('df.field_id', 'staff_phone')
                        ->select('df.id')
                        ->first();
//            dd($studentFirstNameDFid);
                    $users = DB::table('dynamic_field_users as usr')
                        ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                        ->where([
                            'usr.deleted_at' => null,
                            'ui.deleted_at' => null,
                            'ui.dynamic_field_id' => $phoneDFid->id,
                        ])
                        ->where('value', 'LIKE', "%{$searchKey}%")
                        ->select('usr.id', 'ui.value')
                        ->get();
//            dd($users);
                    foreach ($users as $user) {
                        $login = Login::where([
                            'user_type' => "staff",
                            'user_id' => $user->id,
                        ])->first();
                        if (!in_array($login->unique_id, $all_unique_ids, true)) {
                            array_push($all_unique_ids, $login->unique_id);
                            $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                        }
                    }

                }
            } elseif (is_string($searchKey)) {
                //student name
//            dd('string');
                $groupTypeID = GroupType::where('group_type', 'staff')->first();
                $firstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'staff_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users = DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                    ->where([
                        'usr.deleted_at' => null,
                        'ui.deleted_at' => null,
                        'ui.dynamic_field_id' => $firstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('usr.id', 'ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "staff",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->search);
                        $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                    }
                }
            } else {
                dd('other 2');
            }
        }
        elseif ($user_type=="super_admin"||$user_type=="admin"){
            if (is_numeric($searchKey)) {
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        "user_type" => 'staff'
                    ])->first();
                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $staffArray[] = MyHelper::singleUserDetail($loginTable->user_id, "staff");
                    }
                } else {
//                dd('phone');
                    //teacher phone
                    $groupTypeID = GroupType::where('group_type', 'staff')->first();
                    $phoneDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $groupTypeID->id)
                        ->where('df.field_id', 'staff_phone')
                        ->select('df.id')
                        ->first();
//            dd($studentFirstNameDFid);
                    $users = DB::table('dynamic_field_users as usr')
                        ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                        ->where([
                            'usr.deleted_at' => null,
                            'ui.deleted_at' => null,
                            'ui.dynamic_field_id' => $phoneDFid->id,
                        ])
                        ->where('value', 'LIKE', "%{$searchKey}%")
                        ->select('usr.id', 'ui.value')
                        ->get();
//            dd($users);
                    foreach ($users as $user) {
                        $login = Login::where([
                            'user_type' => "staff",
                            'user_id' => $user->id,
                        ])->first();
                        if (!in_array($login->unique_id, $all_unique_ids, true)) {
                            array_push($all_unique_ids, $login->unique_id);
                            $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                        }
                    }

                }
            } elseif (is_string($searchKey)) {
                //student name
//            dd('string');
                $groupTypeID = GroupType::where('group_type', 'staff')->first();
                $firstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'staff_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users = DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                    ->where([
                        'usr.deleted_at' => null,
                        'ui.deleted_at' => null,
                        'ui.dynamic_field_id' => $firstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('usr.id', 'ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "staff",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->search);
                        $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                    }
                }
            } else {
                dd('other 2');
            }
        }

        $mergeStudentTeacher  = array_merge($userArray, $studentsArray);
        // dd($mergeStudentTeacher);

        $mergeStudentTeacherStaff  = array_merge($mergeStudentTeacher, $staffArray);
        //dd($mergeStudentTeacherStaff);
        return response()->json($mergeStudentTeacherStaff);
    }

    public function dashboardSearchTeacherStudentStaff(Request $request){
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $login=Login::where([
            'unique_id'=>$searchKey
        ])->first();
      //  dd($login);
        /*if($request->unique_id!==null){*/
        if($login) {
            if ($searchKey !== null) {
                $type = $login->user_type;
                $id = $login->user_id;
                if ($type == 'teacher') {
                    $all_unique_ids = [];
                    $userArray = [];
                    if (is_numeric($searchKey)) {
                        //unique id
                        if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                            $loginTable = Login::where([
                                'unique_id' => $request->unique_id,
                                "user_type" => 'teacher'
                            ])->first();
                            if (!$loginTable) {
                                return redirect()->back()->with([
                                    'error' => "Invalid Unique Id"
                                ]);
                            }
                            if (!in_array($searchKey, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $searchKey);
                                $userArray[] = MyHelper::singleUserDetail($loginTable->user_id, "teacher");
                            }
                        } else {
//                dd('phone');
                            //teacher phone
                            $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                            $phoneDFid = DB::table('dynamic_groups as dg')
                                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                                ->where('dg.group_type_id', $groupTypeID->id)
                                ->where('df.field_id', 'teacher_phone')
                                ->select('df.id')
                                ->first();
//            dd($studentFirstNameDFid);
                            $users = DB::table('teachers as usr')
                                ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                                ->where([
                                    'usr.deleted_at' => null,
                                    'ui.deleted_at' => null,
                                    'ui.dynamic_field_id' => $phoneDFid->id,
                                ])
                                ->where('value', 'LIKE', "%{$searchKey}%")
                                ->select('usr.id', 'ui.value')
                                ->get();
//            dd($users);
                            foreach ($users as $user) {
                                $login = Login::where([
                                    'user_type' => "teacher",
                                    'user_id' => $user->id,
                                ])->first();
                                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                                    array_push($all_unique_ids, $login->unique_id);
                                    $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                                }
                            }

                        }
                    } elseif (is_string($searchKey)) {
                        //student name
//            dd('string');
                        $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                        $firstNameDFid = DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                            ->where('dg.group_type_id', $groupTypeID->id)
                            ->where('df.field_id', 'teacher_first_name')
                            ->select('df.id')
                            ->first();
//            dd($studentFirstNameDFid);
                        $users = DB::table('teachers as usr')
                            ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                            ->where([
                                'usr.deleted_at' => null,
                                'ui.deleted_at' => null,
                                'ui.dynamic_field_id' => $firstNameDFid->id,
                            ])
                            ->where('value', 'LIKE', "%{$searchKey}%")
                            ->select('usr.id', 'ui.value')
                            ->get();
//            dd($users);
                        foreach ($users as $user) {
                            $login = Login::where([
                                'user_type' => "teacher",
                                'user_id' => $user->id,
                            ])->first();
                            if (!in_array($login->unique_id, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $login->unique_id);
                                $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                            }
                        }
                    } else {
                        dd('other 2');
                    }
//        dd($all_unique_ids);
//        dd($userArray);
                    $findManageAttendance = ManageAttendance::where([
                        'acc_session_id' => $this->currentSessionId,
                        'type' => "student"
                    ])->first();
                    $teacherDetails = MyHelper::singleUserDetail($id, "teacher");
                    $userName = $id;
                    $todayDate = Carbon::now()->format('Y-m-d');
                    $section = DB::table('section_time_tables')
                        ->join('time_set_periods', 'time_set_periods.id', 'section_time_tables.period_id')
                        ->join('subjects', 'subjects.id', 'section_time_tables.subject_id')
                        ->join('school_rooms', 'school_rooms.id', 'section_time_tables.room_id')
                        ->join('sections', 'sections.id', 'section_time_tables.section_id')
                        ->join('classes', 'classes.id', 'sections.classid')
                        ->where(['section_time_tables.teacher_id' => $id, 'section_time_tables.date' => $todayDate,
                            'section_time_tables.deleted_at' => null
                        ])
                        ->select(
                            'section_time_tables.*',
                            'subjects.name as subject',
                            'time_set_periods.*',
                            'subjects.name as subject',
                            'school_rooms.room_number',
                            'section_time_tables.id',
                            'sections.name as section_name',
                            'sections.code as section_code',
                            'classes.name as class_name',
                            'classes.code as class_code'
                        )
                        ->get();
                    //  dd($section);
                    $library = BookCopy::all();
                    $libraryIssue = BookCopy::where('book_copy_status', 'issued')->get();
                    $libraryAvailable = BookCopy::where('book_copy_status', 'available')->get();
                    $libraryPending = BookIssue::where(['bi_status' => 'issued', 'book_return_date' => null])
                        ->where('book_issued_to', '<', Carbon::now())
                        ->get();
                    return view('teachers.teacher-home', [
                        'teacherDetails' => $teacherDetails,
                        'section' => $section,
                        'findManageAttendance' => $findManageAttendance,
                        'userName' => $userName,
                        'library' => $library,
                        'libraryIssue' => $libraryIssue,
                        'libraryAvailable' => $libraryAvailable,
                        'libraryPending' => $libraryPending,
                    ]);
                } elseif ($type == 'student') {
                    $currSessId = $this->currentSessionId;
                    $all_unique_ids = [];
                    $studentsArray = [];
                    if (is_numeric($searchKey)) {
                        //unique id
                        if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                            $loginTable = Login::where([
                                'unique_id' => $request->unique_id,
                                'user_type' => "student"
                            ])->first();
                            if (!$loginTable) {
                                return redirect()->back()->with([
                                    'error' => "Invalid Unique Id"
                                ]);
                            }
                            if ($loginTable->status <> "active") {
                                return redirect()->back()->with([
                                    'error' => "Student Status " . ' ' . $loginTable->status
                                ]);
                            }
                            if (!in_array($searchKey, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $searchKey);
                                $studentsArray[] = MyHelper::singleUserDetail($loginTable->user_id, "student", $currSessId);
                            }
                        } else {
                            //parents phone
                            $parents = ParentGuardian::where('mobile', 'LIKE', "%{$searchKey}%")->get(['id']);
                            foreach ($parents as $parent) {
                                $students = AdmittedStudent::where('parent_id', $parent->id)->get(['id']);
                                foreach ($students as $student) {
                                    $login = Login::where([
                                        'user_type' => "student",
                                        'user_id' => $student->id,
                                    ])->first();
                                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                                        array_push($all_unique_ids, $login->unique_id);
                                        $studentsArray[] = MyHelper::singleUserDetail($student->id, "student", $currSessId);
                                    }
                                }
                            }

                            $groupTypeID = GroupType::where('group_type', 'student')->first();
                            $phoneDFid = DB::table('dynamic_groups as dg')
                                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                                ->where('dg.group_type_id', $groupTypeID->id)
                                ->where('df.field_id', 'mother_phone')
                                ->select('df.id')
                                ->first();

                            $users = DB::table('admitted_students as ads')
                                ->join('student_inserts as si', 'ads.id', '=', 'si.student_id')
                                ->where([
                                    'ads.deleted_at' => null,
                                    'si.deleted_at' => null,
                                    'si.dynamic_field_id' => $phoneDFid->id,
                                ])
                                ->where('value', 'LIKE', "%{$searchKey}%")
                                ->select('ads.id', 'si.value')
                                ->get();
//            dd($users);
                            foreach ($users as $user) {
                                $login = Login::where([
                                    'user_type' => "student",
                                    'user_id' => $user->id,
                                ])->first();
                                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                                    array_push($all_unique_ids, $login->unique_id);
                                    $studentsArray[] = MyHelper::singleUserDetail($user->id, "student", $currSessId);
                                }
                            }
//                    dd($parents);
//                    dd('phone');
                        }
                    } elseif (is_string($searchKey)) {
                        //student name
//            dd('string');
                        $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                        $studentFirstNameDFid = DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                            ->where('dg.group_type_id', $studentGroupTypeID->id)
                            ->where('df.field_id', 'student_first_name')
                            ->select('df.id')
                            ->first();
//            dd($studentFirstNameDFid);
                        $students = DB::table('admitted_students as ads')
                            ->join('student_inserts as si', 'ads.id', '=', 'si.student_id')
                            ->where([
                                'ads.deleted_at' => null,
                                'si.deleted_at' => null,
                                'si.dynamic_field_id' => $studentFirstNameDFid->id,
                            ])
                            ->where('value', 'LIKE', "%{$searchKey}%")
                            ->select('ads.id', 'si.value')
                            ->get();
//            dd($students);
                        foreach ($students as $student) {
                            $login = Login::where([
                                'user_type' => "student",
                                'user_id' => $student->id,
                            ])->first();
                            if (!in_array($login->unique_id, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $login->unique_id);
                                $studentsArray[] = MyHelper::singleUserDetail($student->id, "student", $currSessId);
                            }
                        }
                    } else {
                        dd('other 2');
                    }

                    $sectionId = null;
                    $classId = null;
                    $show = 0;
                    $allSections = null;
                    $allCourses = MyHelper::academic('courses', $currSessId);
                    $allClasses = MyHelper::academic('classes', $currSessId);
                    $allSession = AcademicSession::where('status', 'active')->get(['id', 'session_name']);
                    //dd(array($studentDetails));
                    $timeTable = [];
                    $sectionId = AdmittedStudent::where(['id' => $id])->first();
                    $sectionTimeSetId = SectionTimeSet::where([
                        'section_id' => $sectionId->section_id,
                        'acc_session_id' => $this->currentSessionId
                    ])->first();
                    if (!$sectionTimeSetId) {
                        return redirect()->back()->with('error', 'TimeSet not assigned for this Claas');;
                    }
                    $todayDate = Carbon::now()->format('Y-m-d');
                    $timeSets = TimeSetPeriod::where([
                        'time_set_id' => $sectionTimeSetId->time_sets_id
                    ])->orderBy('start_time', 'ASC')->get();

                    $attendance = DB::table('section_time_tables')
                        ->join('student_attendances', 'student_attendances.day_period_id', 'section_time_tables.id')
                        ->join('attendance_statuses', 'attendance_statuses.id', 'student_attendances.attendance_status_id')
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
                        ->join('time_set_periods', 'time_set_periods.id', 'section_time_tables.period_id')
                        ->join('subjects', 'subjects.id', 'section_time_tables.subject_id')
                        ->join('school_rooms', 'school_rooms.id', 'section_time_tables.room_id')
                        ->where([
                            'section_time_tables.section_id' => $sectionId->section_id,
                            'section_time_tables.date' => $todayDate
                        ])
                        ->orderBy('start_time', 'ASC')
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
                        'acc_session_id' => $this->currentSessionId,
                        'section_id' => $sectionId->section_id
                    ])->get();

                    foreach ($todays as $today) {
                        if ($today->break == 0) {
                            if ($today->subject_type == "Elective") {
                                foreach ($elective as $ele) {
                                    if ($ele->subject_id == $today->subject_id) {
                                        $detail = [];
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

                                        $timeTable[] = $detail;
                                    }
                                }
                            } else {
                                $detail = [];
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

                                $timeTable[] = $detail;
                            }
                        }
                    }
                    $singleDetail = AdmittedStudent::findOrFail($id);
                    $studentAcademic = MyHelper::studentAcademic($id, $singleDetail->section_id);
                    $studentDetails = MyHelper::singleUserDetail($id, "student", $this->currentSessionId);
                    $academicStudentSessions = AcademicStudentSession::where(['id' => $singleDetail->session_id])->first(['session_id']);
                    $sess_name = AcademicSession::where(['id' => $academicStudentSessions->session_id])->first(['session_name']);
                    //dd($sess_name->session_name);
                    if ($studentDetails['parents'] == null) {
                        return redirect()->back()->with('error', 'Student is from'.' '. $sess_name->session_name .' '.'session');
                    }
                    $studentRoutineCheckUpLogs = RoutineCheckUp::where('student_id', $id)->orderby('check_up_date', 'desc')->get();
                    $studentIncidentLogs = Incident::where('student_id', $id)->orderby('incident_date', 'desc')->get();
                    $studentHeight = Incident::where('student_id', $id)->where('incident_name', 'height')->get()->last();
                    $studentWeight = Incident::where('student_id', $id)->where('incident_name', 'weight')->get()->last();
                    $studentBmi = Incident::where('student_id', $id)->where('incident_name', 'bmi')->get()->last();
                    $incidentFever = Incident::where('student_id', $id)->where('incident_name', 'fever')->get()->last();
                    $incidentHeartRate = Incident::where('student_id', $id)->where('incident_name', 'heart rate')->get()->last();
                    $incidentPressureLow = Incident::where('student_id', $id)->where('incident_name', 'blood pressure low')->get()->last();
                    $incidentPressureHigh = Incident::where('student_id', $id)->where('incident_name', 'blood pressure high')->get()->last();
                    $library = BookCopy::all();
                    $libraryIssue = BookCopy::where('book_copy_status', 'issued')->get();
                    $libraryAvailable = BookCopy::where('book_copy_status', 'available')->get();
                    $libraryPending = BookIssue::where(['bi_status' => 'issued', 'book_return_date' => null])
                        ->where('book_issued_to', '<', Carbon::now())
                        ->get();
//                dd($singleDetail);
                    $parent_image = ParentGuardian::where('id', $singleDetail->parent_id)->select('father_image', 'mother_image')->first();

                    $Session = AcademicSession::where(['id' => $this->currentSessionId])->first();
                    $student_present = DB::table('student_attendances')
                        ->join('attendance_statuses', 'attendance_statuses.id', 'student_attendances.attendance_status_id')
                        ->where([
                            'student_attendances.student_id' => $id,
                            'attendance_statuses.status_name' => "Present",
                            'attendance_statuses.type' => "student",
                        ])
                        ->whereBetween('attendance_date', [$Session->start_date, $Session->end_date])
                        ->count();

                    $student_absent = DB::table('student_attendances')
                        ->join('attendance_statuses', 'attendance_statuses.id', 'student_attendances.attendance_status_id')
                        ->where([
                            'student_attendances.student_id' => $id,
                            'attendance_statuses.status_name' => "Absent",
                            'attendance_statuses.type' => "student",
                        ])
                        ->whereBetween('attendance_date', [$Session->start_date, $Session->end_date])
                        ->count();

                    $invoice = $total_invoice_amt_paid = FinanceFee::join('finance_invoices as fi', 'finance_fees.id', '=', 'fi.fees_id')
                        ->where([
                            'fi.type' => "student",
                            'fi.type_id' => $id,
                            'finance_fees.acc_session_id' => $this->currentSessionId
                        ])->count();

                    $total_invoice_amt_paid = FinanceFee::join('finance_invoices as fi', 'finance_fees.id', '=', 'fi.fees_id')
                        ->where([
                            'fi.type' => "student",
                            'fi.type_id' => $id,
                            'finance_fees.acc_session_id' => $this->currentSessionId
                        ])
                        ->sum('tot_paid_amount');

                    $total_invoice_amt_due_till_today = FinanceFee::join('finance_invoices as fi', 'finance_fees.id', '=', 'fi.fees_id')
                        ->where([
                            'fi.type' => "student",
                            'fi.type_id' => $id,
                            'finance_fees.acc_session_id' => $this->currentSessionId,
                            'fi.tot_paid_amount' => 0
                        ])
                        ->whereDate('fi.invoice_date', '<', Carbon::now())
                        ->sum('tot_amount');
                    //    dd($studentDetails);
                    return view('students.student-home', [
                        'student_id' => $id,
                        'studentAcademic' => $studentAcademic,
                        'studentDetails' => $studentDetails,
                        'timeTable' => $timeTable,
                        'timeSets' => $timeSets,
                        'attendance' => $attendance,
                        'studentRoutineCheckUpLogs' => $studentRoutineCheckUpLogs,
                        'library' => $library,
                        'libraryIssue' => $libraryIssue,
                        'libraryPending' => $libraryPending,
                        'libraryAvailable' => $libraryAvailable,
                        'studentIncidentLogs' => $studentIncidentLogs,
                        'incidentFever' => $incidentFever,
                        'incidentPressureLow' => $incidentPressureLow,
                        'incidentPressureHigh' => $incidentPressureHigh,
                        'incidentHeartRate' => $incidentHeartRate,
                        'studentHeight' => $studentHeight,
                        'studentWeight' => $studentWeight,
                        'studentBmi' => $studentBmi,
                        'parent_image' => $parent_image,
                        'sess_id' => $this->currentSessionId,
                        'student_present' => $student_present,
                        'student_absent' => $student_absent,
                        'invoice' => $invoice,
                        'total_invoice_amt_paid' => $total_invoice_amt_paid,
                        'total_invoice_amt_due_till_today' => $total_invoice_amt_due_till_today,
                    ]);

                } else {
                    $all_unique_ids = [];
                    $staffArray = [];
                    if (is_numeric($searchKey)) {
                        //unique id
                        if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                            $loginTable = Login::where([
                                'unique_id' => $request->unique_id,
                                "user_type" => 'staff'
                            ])->first();
                            if (!$loginTable) {
                                return redirect()->back()->with([
                                    'error' => "Invalid Unique Id"
                                ]);
                            }
                            if (!in_array($searchKey, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $searchKey);
                                $staffArray[] = MyHelper::singleUserDetail($loginTable->user_id, "staff");
                            }
                        } else {
//                dd('phone');
                            //teacher phone
                            $groupTypeID = GroupType::where('group_type', 'staff')->first();
                            $phoneDFid = DB::table('dynamic_groups as dg')
                                ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                                ->where('dg.group_type_id', $groupTypeID->id)
                                ->where('df.field_id', 'staff_phone')
                                ->select('df.id')
                                ->first();
//            dd($studentFirstNameDFid);
                            $users = DB::table('dynamic_field_users as usr')
                                ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                                ->where([
                                    'usr.deleted_at' => null,
                                    'ui.deleted_at' => null,
                                    'ui.dynamic_field_id' => $phoneDFid->id,
                                ])
                                ->where('value', 'LIKE', "%{$searchKey}%")
                                ->select('usr.id', 'ui.value')
                                ->get();
//            dd($users);
                            foreach ($users as $user) {
                                $login = Login::where([
                                    'user_type' => "staff",
                                    'user_id' => $user->id,
                                ])->first();
                                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                                    array_push($all_unique_ids, $login->unique_id);
                                    $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                                }
                            }

                        }
                    } elseif (is_string($searchKey)) {
                        //student name
//            dd('string');
                        $groupTypeID = GroupType::where('group_type', 'staff')->first();
                        $firstNameDFid = DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                            ->where('dg.group_type_id', $groupTypeID->id)
                            ->where('df.field_id', 'staff_first_name')
                            ->select('df.id')
                            ->first();
//            dd($studentFirstNameDFid);
                        $users = DB::table('dynamic_field_users as usr')
                            ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                            ->where([
                                'usr.deleted_at' => null,
                                'ui.deleted_at' => null,
                                'ui.dynamic_field_id' => $firstNameDFid->id,
                            ])
                            ->where('value', 'LIKE', "%{$searchKey}%")
                            ->select('usr.id', 'ui.value')
                            ->get();
//            dd($users);
                        foreach ($users as $user) {
                            $login = Login::where([
                                'user_type' => "staff",
                                'user_id' => $user->id,
                            ])->first();
                            if (!in_array($login->unique_id, $all_unique_ids, true)) {
                                array_push($all_unique_ids, $login->unique_id);
                                $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                            }
                        }
                    } else {
                        dd('other 2');
                    }
                    $staffDetails = MyHelper::singleUserDetail($id, "staff");
                    $details1 = DB::table('dynamic_field_user_datas as si')
                        ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
                        ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                        ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                        ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                        ->where([
                            'si.user_id' => $id,
                            'si.deleted_at' => null,
                            'df.deleted_at' => null,
                            'dg.deleted_at' => null,
                            'ft.deleted_at' => null,
                            'fr.deleted_at' => null,
                        ])
                        ->whereIn('ft.field_type', ['text', 'textarea', 'file'])
                        //->where('si.deleted_at', '=', null)
                        //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
                        ->select('fr.rule_type', 'df.dynamic_group_id', 'df.label_name', DB::raw("null as foid"), 'ft.field_type as ftype', 'si.value', 'df.id as dfid', 'df.char_limit')
                        ->get();
                    $details2 = DB::table('dynamic_field_user_datas as si')
                        ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
                        ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                        ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                        ->leftjoin('field_options as fo', 'fo.id', 'si.value')
                        ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                        ->where([
                            'si.user_id' => $id,
                            'si.deleted_at' => null,
                            'df.deleted_at' => null,
                            'dg.deleted_at' => null,
                            'ft.deleted_at' => null,
                            'fo.deleted_at' => null,
                            'fr.deleted_at' => null,
                        ])
                        ->whereIn('ft.field_type', ['select', 'radio', 'checkbox'])
                        //->where('si.deleted_at', '=', null)
                        //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
                        ->select('fr.rule_type', 'df.dynamic_group_id', 'df.label_name', 'fo.id as foid', 'ft.field_type as ftype', 'si.value', 'df.id as dfid', 'df.char_limit')
                        ->get();
                    $details = $details1->merge($details2);
//       dd($details);
                    $library = BookCopy::all();
                    $libraryIssue = BookCopy::where('book_copy_status', 'issued')->get();
                    $libraryAvailable = BookCopy::where('book_copy_status', 'available')->get();
                    $libraryPending = BookIssue::where(['bi_status' => 'issued', 'book_return_date' => null])
                        ->where('book_issued_to', '<', Carbon::now())
                        ->get();
                    return view('staff.staff-home', [
                        'staffDetails' => $staffDetails,
                        'library' => $library,
                        'libraryIssue' => $libraryIssue,
                        'libraryAvailable' => $libraryAvailable,
                        'libraryPending' => $libraryPending,
                        'details' => $details,
                    ]);
                }
            } else {
                return redirect()->back()->with('error', 'please enter valid unique id');
            }
        }
        else{
            return redirect()->back()->with('error', ' invalid user id');
        }
        /*}
        else{
            return redirect()->back()->with('error','please enter unique id');
        }*/


    }

    public function classTeacherMapping(Request $request){
        $classes = DB::table('classes')
            ->where([
                'status' => 'active',
                'deleted_at' => null,
            ])
            ->get();

        $sections =  DB::table('sections')
            ->join('session_sections','session_sections.section_id','sections.id')
            ->where([
                'session_sections.acc_session_id' => $this->currentSessionId,
                'session_sections.deleted_at' => null,
                'sections.deleted_at' => null,
            ])->select('session_sections.id','sections.name','sections.classid')
            ->get();
       //   dd($sections);

        return view('deptclass.class-teacher-mapping',[
            'classes'  => $classes,
            'sections' => $sections,
            'primary_teacher' => null,
            'secondary_teacher' => null,
        ]);
    }

    public function saveClassTeacher(Request $request){
      //  dd($request->all());
        $request->validate([
            'section'                =>  'required',
            'unique_id_primary'      =>  'required',
        ]);

        $primary  =   Login::where(['unique_id' => $request->unique_id_primary, 'user_type' => "teacher"])->first();
        $secondary  =   Login::where(['unique_id'=> $request->unique_id_secondary, 'user_type' => "teacher"])->first();

            $saveClassTeacher =  SessionSection::findOrfail($request->section);
            $saveClassTeacher->section_teacher = $primary->id;

            if($secondary!==null){
                $saveClassTeacher->alt_tea_id = $secondary->id;
            }
        //    dd($saveClassTeacher);
            $saveClassTeacher->update();

            return redirect()->back()->with('success','Class teacher saved successfully.');

    }

    public function retrieveTeacher(Request $request){
        if($request->section_id!==null){
            $section = SessionSection::where([
                'id' =>   $request->section_id,
                'deleted_at' =>   null
            ])->first();
        }
        //dd($section);
        if($section!==null) {
            $login_primary = Login::where([
                'id' => $section->section_teacher
            ])->first();
            $login_secondary = Login::where([
                'id' => $section->alt_tea_id
            ])->first();

            if($login_primary!==null  || $login_secondary!==null){
                $primary_teacher = MyHelper::singleUserDetail($login_primary->user_id,'teacher');
                if($login_secondary!==null){
                    $secondary_teacher = MyHelper::singleUserDetail($login_secondary->user_id, 'teacher');
                    return response()->json([
                        'status'   =>  'success',
                        'primary_teacher_name' => $primary_teacher['tea_full_name'],
                        'primary_teacher_phone' => $primary_teacher['phone'],
                        'primary_teacher_unique_id' => $primary_teacher['id_no'],
                        'primary_teacher_designation' => $primary_teacher['designation'],
                        'primary_teacher_email' => $primary_teacher['email'],
                        'primary_teacher_user_name' => $primary_teacher['user_name'],

                        'secondary_teacher_name' => $secondary_teacher['tea_full_name'],
                        'secondary_teacher_phone' => $secondary_teacher['phone'],
                        'secondary_teacher_unique_id' => $secondary_teacher['id_no'],
                        'secondary_teacher_designation' => $secondary_teacher['designation'],
                        'secondary_teacher_email' => $secondary_teacher['email'],
                        'secondary_teacher_user_name' => $secondary_teacher['user_name'],
                    ]);
                }else{
                    return response()->json([
                        'status'   =>  'success',
                        'primary_teacher_name' => $primary_teacher['tea_full_name'],
                        'primary_teacher_unique_id' => $primary_teacher['id_no'],
                        'primary_teacher_designation' => $primary_teacher['designation'],
                        'primary_teacher_email' => $primary_teacher['email'],
                        'primary_teacher_user_name' => $primary_teacher['user_name'],
                    ]);
                }
            }
            else{
                return response()->json([
                    'status'   =>  'error',
                ]);
            }
        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }
    }

    public function assignTeacher($DeptId){
        $allTeachers = MyHelper::allUsers('teachers');
        $dynamicUser = Teacher::where(['dept_id' => $DeptId])->get();
        $myPermissionIds  =  [];
        foreach ($dynamicUser as $single){
            $myPermissionIds[]    =   $single->id;
        }
        // dd($myPermissionIds);
        return view('deptclass.assign-teacher',[
            'allTeachers'           => $allTeachers,
            'DeptId'                => $DeptId,
            'dynamicUser'           => $dynamicUser,
            'myPermissionIds'       =>  $myPermissionIds,
        ]);
    }

    public function saveAssignTeacher(Request $request){
        $request->validate([
            'dept_id'  => "required",
        ]);

        DB::beginTransaction();
        try{
                $DeptId   =  $request->dept_id;
                // dd($DeptId);
                if (Department::findOrFail($DeptId)){
                    foreach ($request->teachers as $key=>$tea){
                        $subject_detail    =   Teacher::findOrFail($tea);
                        $subject_detail->dept_id = $DeptId;
                        $subject_detail->save();
                    }
                    DB::commit();
                    return redirect()->back()->with('success','Teachers(s) Assigned Successfully');
                }
                else{
                    return redirect()->back()->with('error','Category not found');
                }
            }
            catch (\Exception $e){
                DB::rollBack();
                return redirect()->back()->with('error','Something Went Wrong');
            }
    }

    public function saveAssignHOD(Request $request){
       // dd($request->all());
        $request->validate([
            'unique_id'      =>  'required',
        ]);
        $check  =   Login::where('unique_id',$request->unique_id)->first();

            $sessSecCheck   =   SessionDepartment::findOrfail($request->deptSession);
            $sessSecCheck->user_id = $check->id;
            $sessSecCheck->update();
            return redirect()->back()->with('success','HOD saved successfully.');

    }

    public function addLevel(Request $request){
        $request->validate([
            'id'      =>  'required',
        ]);

        if (!Clas::where([
            'level'=> $request->level,
        ])->exists()){
            $addLevel   =   Clas::findOrfail($request->id);
            $addLevel->level = $request->level;
            $addLevel->update();
            return redirect()->back()->with('success','Level saved successfully');
        }
        else{
            return redirect()->back()->with('error','This Level is Already Assign');
        }
    }

    public function updateClassSubjectPosition(Request $request){
        $link   =   AcademicLinkSubjectClass::findOrFail($request->linkid);
        $link->position   =   $request->position;
        if ($link->update()){
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Update Successful"
            ]);
        }
        return response()->json([
            'status'    =>  "error",
            'message'   =>  "Update Failed"
        ]);
    }

    public function saveCategory(Request $request){
//        dd($request->all());
        if (!Category::where([
            'name'  =>  $request->category_name
        ])->exists()){
            $newCat =   new Category();
            $newCat->name = $request->category_name;
            $newCat->save();

            $newSessCat =   new SessionCategory();
            $newSessCat->acc_sess_id    =   $this->currentSessionId;
            $newSessCat->cat_id    =   $newCat->id;
            $newSessCat->save();
        }
        return redirect()->back()->with('success','Saved Successful');
    }

    public function saveSessionCategory(Request $request){
//        dd($request->all());
        foreach ($request->categories as $cat){
            if (!SessionCategory::where([
                'cat_id'  =>  $cat,
                'acc_sess_id'  =>  $this->currentSessionId,
            ])->exists()){
                $newSessCat =   new SessionCategory();
                $newSessCat->acc_sess_id    =   $this->currentSessionId;
                $newSessCat->cat_id    =   $cat;
                $newSessCat->save();
            }
        }
        return redirect()->back()->with('success','Saved Successful');
    }

    public function retrieveElectiveSubject(Request $request){
        $ele = Subject::where(['subject_type' => "MIL"])
            ->orWhere(['subject_type' => "Elective"])
            ->get();

        $cat = Category::where(['id' => $request->optionValue])->first(['id']);

        return response()->json([
            'status'    =>  "success",
            'cat'       =>  $cat,
            'allSubject'       =>  $ele
        ]);
    }

    public  function catDelete(Request $request){

        if (AcademicLinkSubjectClass::where([
            ['cat_id',$request->cat_id],
        ])->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => " This Category has subject(s) linked.",
            ]);
        }
        else{
            Category::findOrFail($request->cat_id)->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Category deleted successfully.',
            ]);
        }
    }

    public function saveElectiveSubjectLinkClassSubject(Request $request){
          //dd($request->all());
        $request->validate([
            'class'  => "required"
        ]);
        /* DB::beginTransaction();
         try{*/
        if($request->cat == null){
            return redirect()->back()->with('error','Category can not be null');
        }
        else{
            $classId   =  Hashids::decode($request->class)[0];
            if (Clas::findOrFail($classId)){
                $SessionClas = SessionClass::where([
                    'class_id' => $classId,
                    'acc_session_id'    =>  $this->currentSessionId
                ])->first();
                //    dd($SessionClas);


                if (!SessionClassCategory::where([
                    ['cat_id','=',$request->cat],
                    ['sess_cls_id','=',$SessionClas->id],
                ])->exists()){
                    $SessionCategory = new SessionClassCategory();
                    $SessionCategory->sess_cls_id = $SessionClas->id;
                    $SessionCategory->cat_id = $request->cat;
                    $SessionCategory->min_sub = $request->min;
                    $SessionCategory->max_sub = $request->max;
                    //   dd($SessionCategory);
                    $SessionCategory->save();
                }
                else{
                    $SessionClassCategory = SessionClassCategory::where([
                        ['cat_id','=',$request->cat],
                        ['sess_cls_id','=',$SessionClas->id],
                    ])->first();

                    $SessionCategory = SessionClassCategory::findOrFail($SessionClassCategory->id);
                    $SessionCategory->min_sub = $request->min;
                    $SessionCategory->max_sub = $request->max;
                    //      dd($SessionCategory);
                    $SessionCategory->update();
                }

                foreach ($request->eleSub as $sub) {
                    if (!AcademicLinkSubjectClass::where([
                        ['class_id','=',$classId],
                        ['subject_id','=',$sub],
                        ['acc_session_id','=',$this->currentSessionId],
                    ])->exists()) {
                        $subject_detail = Subject::findOrFail($sub);
                        $abiNewLinkTal = new AcademicLinkSubjectClass;
                        $abiNewLinkTal->class_id = $classId;
                        $abiNewLinkTal->subject_id = $sub;
                        $abiNewLinkTal->cat_id = $request->cat;
                        $abiNewLinkTal->acc_session_id = $this->currentSessionId;
                        $abiNewLinkTal->credit = $subject_detail->credit;
                        // dd($abiNewLinkTal);
                        $abiNewLinkTal->save();
                    }

                    else{
                        $AcademicLinkSubjectClass    =  AcademicLinkSubjectClass::where([
                            ['class_id','=',$classId],
                            ['subject_id','=',$sub],
                            ['acc_session_id','=',$this->currentSessionId],
                        ])->first();

                        if($AcademicLinkSubjectClass->cat_id == null){
                            $AcademicLinkSubject = AcademicLinkSubjectClass::findOrFail($AcademicLinkSubjectClass->id);
                            $AcademicLinkSubject->cat_id = $request->cat;
                            $AcademicLinkSubject->update();
                        }
                        else{
                            return redirect()->back()->with('error','Subject(s) Already Assigned');
                        }
                    }
                }

                return redirect()->back()->with('success','Subject(s) Assigned Successfully');

            }
            else{
                return redirect()->back()->with('error','Class not found');
            }
        }

        /*}
        catch (\Exception $e){
            DB::rollBack();*/
        //  return redirect()->back()->with('error','Something Went Wrong');
        /* }*/
    }

    public function updateClassFourth(Request $request){
//        dd($request->all());
        try{
            $sessCls    =   SessionClass::findOrFail($request->sessClsid);
            $sessCls->fourth    =   $request->fourth;
            $sessCls->update();
            return response()->json([
                'status'    =>  'success',
                'message'   =>  "Successfully updated"
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function updateMin(Request $request){
       // dd($request->all());
        $sess_class = SessionClass::where([
            'class_id'       => $request->classID,
            'acc_session_id' => $this->currentSessionId,
        ])->first();

        $sess_class_cat  = SessionClassCategory::where([
            'sess_cls_id' => $sess_class->id,
            'cat_id' =>   $request->catID,
        ])->first();

        $updateMin =  SessionClassCategory::findOrfail($sess_class_cat->id);
        $updateMin->min_sub =  $request->Min;
        $updateMin->update();

        return response()->json([
            'status'   =>  'success',
            'message'  =>  "Min Subject updated successfully."
            ]);
    }

    public function updateMax(Request $request){
       // dd($request->all());
        $sess_class = SessionClass::where([
            'class_id'       => $request->classID,
            'acc_session_id' => $this->currentSessionId,
        ])->first();

        $sess_class_cat  = SessionClassCategory::where([
            'sess_cls_id' => $sess_class->id,
            'cat_id' =>   $request->catID,
        ])->first();

        $updateMin =  SessionClassCategory::findOrfail($sess_class_cat->id);
        $updateMin->max_sub =  $request->Max;
        $updateMin->update();

        return response()->json([
            'status'   =>  'success',
            'message'  =>  "Max Subject updated successfully."
            ]);
    }

    public function RetreiveMinMax(Request $request){
        $sess_class = SessionClass::where([
            'class_id'       => $request->classID,
            'acc_session_id' => $this->currentSessionId,
        ])->first();

        $sess_class_cat  = SessionClassCategory::where([
            'sess_cls_id' => $sess_class->id,
            'cat_id' =>   $request->catID,
        ])->first();

        if($sess_class_cat ==  null){
            return response()->json([
                'status'   =>  'success',
                'Min'   =>  0,
                'Max'   =>  0,
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'success',
                'Min'   =>  $sess_class_cat->min_sub,
                'Max'   =>  $sess_class_cat->max_sub,
            ]);
        }
    }

    public function showAssignedStudents(Request $request, $SubId, $ClassId){
        $ClassName = Clas::where(['id' => $ClassId])->first();
        $SubjectName = Subject::where(['id' => $SubId])->first();
        $AllSection = Section::where([
                'classid' => $ClassId,
            ])->get(['id','name']);

        foreach ($AllSection as $key=>$section){
            $ele_sub = ElectiveSubjectsAllocation::where([
                'acc_session_id' => $this->currentSessionId,
                'subject_id'     => $SubId,
                'section_id'     => $section->id,
            ])->get();
            foreach ($ele_sub as $k=>$ele){
                $ele_sub[$k] = MyHelper::singleUserDetail($ele->student_id,'student',$this->currentSessionId);
            }
            $students = $ele_sub->toArray();
            $names = array();

            foreach ($students as $key_val => $value) {
                $names[$key_val] = $value['roll_number'];
            }
            array_multisort($names, SORT_ASC, $students);
            $AllSection[$key]->sec = $students;
        }
//dd($AllSection);
       return view('deptclass.show-assigned-students',[
           'AllSection' => $AllSection,
           'ClassName'  => $ClassName->name,
           'SubjectName'  => $SubjectName->name,
       ]);
    }

    public function showAssignedStudentsAll(Request $request){
//dd($request->all());
        $ClassName = Clas::where(['id' => $request->class])->first();
        $AllSection = Section::where(['classid' => $request->class,])->get(['id','name']);
        if($request->subjects <> null){
            $Subjects = Subject::whereIn('id', $request->subjects)->get();
            foreach ($AllSection as $key=>$section){
                $AllSubjects = [];
                $AllSubject = [];
                foreach ($Subjects as $sub_key=>$sub) {
                    $ele_sub = ElectiveSubjectsAllocation::where([
                        'acc_session_id' => $this->currentSessionId,
                        'subject_id' => $sub->id,
                        'section_id' => $section->id,
                        'deleted_at' => null,
                    ])->get();
                    foreach ($ele_sub as $h=>$std){
                        $ele_sub[$h] = MyHelper::singleUserDetail($std->student_id, 'student');
                    }
                    $students = $ele_sub->toArray();
                    $names = array();

                    foreach ($students as $key_val => $value) {
                        $names[$key_val] = $value['roll_number'];
                    }
                    array_multisort($names, SORT_ASC, $students);
                    $AllSubjects[$sub_key]['subject_name'] = $sub->name;
                    $AllSubjects[$sub_key]['student'] = $students;
                    //  $AllSubject[] = $sub->name;
                    //    $AllSubjects[$sub_key]->stu = $students;
                }

                $AllSection[$key]->stu = $AllSubjects;
                //    $AllSection[$key]->sub = $AllSubject;
            }
            return view('deptclass.show-assigned-students-all',[
                'AllSection' => $AllSection,
                'ClassName'  => $ClassName->name,
            ]);
        }
        else{
            return redirect()->back()->with('error',"Elective Subject Not Assigned");
        }

    }

    public function showAssignedStudentsAllClasswise(Request $request){
//dd($request->all());
        $ClassName = Clas::where(['id' => $request->class])->first();
        $AllSection = Section::where([
            'classid' => $request->class,
        ])->get(['id','name']);
        $AllSections = [];
        foreach ($AllSection as $key=>$section){
            $AllSections[] = $section->id;
        //    $AllSection[$key]->sub = $AllSubject;
        }
        if($request->subjects <> null) {
            $Subjects = Subject::whereIn('id', $request->subjects)->get();
            $AllSubjects = [];
            foreach ($Subjects as $sub_key => $sub) {
                $ele_sub = ElectiveSubjectsAllocation::where([
                    'acc_session_id' => $this->currentSessionId,
                    'subject_id' => $sub->id,
                    'deleted_at' => null,
                ])->whereIn('section_id', $AllSections)
                    ->get();
                foreach ($ele_sub as $h => $std) {
                    $ele_sub[$h] = MyHelper::singleUserDetail($std->student_id, 'student');
                }
                $students = $ele_sub->toArray();
                $names = array();

                foreach ($students as $key_val => $value) {
                    $names[$key_val] = $value['roll_number'];
                }
                array_multisort($names, SORT_ASC, $students);
                $AllSubjects[$sub_key]['subject_name'] = $sub->name;
                $AllSubjects[$sub_key]['student'] = $students;
                //  $AllSubject[] = $sub->name;
                //    $AllSubjects[$sub_key]->stu = $students;
            }
            //   dd($AllSubjects);

            return view('deptclass.show-assigned-students-all-classwise', [
                'AllSubjects' => $AllSubjects,
                'ClassName' => $ClassName->name,
            ]);
        }
        else{
            return redirect()->back()->with('error',"Elective Subject Not Assigned");
        }
    }

    public function SaveSubjectEnableDisable(Request $request){
      //  dd($request->all());
        if($request->subject_id) {
            $academic_link_subject_classes = AcademicLinkSubjectClass::findOrFail($request->subject_id);
            $academic_link_subject_classes->display = $request->disValue;
            $academic_link_subject_classes->update();

            return response()->json([
                'status'    =>  'success',
                'message'     =>  'Updated Successfully'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
                'message'     =>  'Subject not Available'
            ]);
        }
    }

    public function saveSubjectMandatory(Request $request){
        //  dd($request->all());
        if($request->subject_id) {
            $academic_link_subject_classes = AcademicLinkSubjectClass::findOrFail($request->subject_id);
            $academic_link_subject_classes->mandatory = $request->disValue;
            $academic_link_subject_classes->update();

            return response()->json([
                'status'    =>  'success',
                'message'     =>  'Updated Successfully'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
                'message'     =>  'Subject not Available'
            ]);
        }
    }

    public function CopyClassSection(Request $request){
    //    dd($request->sess_id);
        $request->validate([
            'sess_id'  =>  'required',
        ]);

        DB::beginTransaction();
        try {
            $SessionClasses = SessionClass::where(['acc_session_id' => $request->sess_id])->get();
            $SessionSections = SessionSection::where(['acc_session_id' => $request->sess_id])->get();
            $count = 0;
            $count2 = 0;

            foreach ($SessionClasses as $sessionClass) {
                if (!SessionClass::where([
                    'acc_session_id' => $this->currentSessionId,
                    'class_id' => $sessionClass->class_id,
                ])->exists()) {
                    $newSessionSubject = new SessionClass;
                    $newSessionSubject->acc_session_id = $this->currentSessionId;
                    $newSessionSubject->class_id = $sessionClass->class_id;
                    $newSessionSubject->student_limit = $sessionClass->student_limit;
                    $newSessionSubject->min_sub = $sessionClass->min_sub;
                    $newSessionSubject->course_id = $sessionClass->course_id;
                    $newSessionSubject->fourth = $sessionClass->fourth;
                    $newSessionSubject->save();
//                    DB::commit();
                    $count++;
                }
            }

            foreach ($SessionSections as $sessionSection) {
                if (!SessionSection::where([
                    'acc_session_id' => $this->currentSessionId,
                    'section_id' => $sessionSection->section_id,
                ])->exists()) {
                    $newSessionSubject = new SessionSection;
                    $newSessionSubject->acc_session_id = $this->currentSessionId;
                    $newSessionSubject->section_id = $sessionSection->section_id;
                    $newSessionSubject->student_limit = $sessionSection->student_limit;
                    $newSessionSubject->section_teacher = $sessionSection->section_teacher;
                    $newSessionSubject->alt_tea_id = $sessionSection->alt_tea_id;
                    $newSessionSubject->course_id = $sessionSection->course_id;
                    $newSessionSubject->save();
//                    DB::commit();
                    $count2++;
                }
            }
            DB::commit();
            return redirect()->back()->with([
                'success'             =>$count.' '.'Classes & '.' '.$count2.' '.'Sections Successfully Copied',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something Went Wrong');
        }

    }

    public function RetrieveSessId(Request $request){
     //   dd($request->sess_id);
        $SessionClasses = SessionSection::where(['acc_session_id' => $request->sess_id])->first();
        if($SessionClasses == null) {
            return response()->json([
                'status' => 'success',
                'message' => "Classes are not Available for this Session"
            ]);
        }
    }

    public function CopyCoreSubject(Request $request){
      //  dd($request->all());
        $request->validate([
            'sess_id'  =>  'required',
        ]);
        $SessionClasses = SessionClass::where(['acc_session_id' => $this->currentSessionId])->first();
        if($SessionClasses == null){
            return redirect()->back()->with('error','Class-Sections not available for this session');
        }

        DB::beginTransaction();
        try {
            $AcademicSubject = AcademicLinkSubjectClass::where(['acc_session_id' => $request->sess_id])->get();

            $count = 0;
            foreach ($AcademicSubject as $sub) {
                if (!AcademicLinkSubjectClass::where([
                    'acc_session_id' => $this->currentSessionId,
                    'class_id'       => $sub->class_id,
                    'subject_id'     => $sub->subject_id,
                    'cat_id'         => $sub->cat_id,
                ])->exists()) {
                    $newAcademicSubject                 = new AcademicLinkSubjectClass;
                    $newAcademicSubject->acc_session_id = $this->currentSessionId;
                    $newAcademicSubject->class_id       = $sub->class_id;
                    $newAcademicSubject->subject_id     = $sub->subject_id;
                    $newAcademicSubject->cat_id         = $sub->cat_id;
                    $newAcademicSubject->position       = $sub->position;
                    $newAcademicSubject->display        = $sub->display;
                    $newAcademicSubject->course_id        = $sub->course_id;
                    $newAcademicSubject->credit         = $sub->credit;
                    $newAcademicSubject->image          = $sub->image;
                    $newAcademicSubject->status         = $sub->status;
                    $newAcademicSubject->save();

                    $count++ ;

                    $cls_sub_cat    =   ClassSubjectCategory::where([
                        'acc_lk_sub_class_id'   =>  $sub->id,
                    ])->get();
                    foreach ($cls_sub_cat as $subCat){
                        $newClsSubCat                 = new ClassSubjectCategory;
                        $newClsSubCat->acc_lk_sub_class_id = $newAcademicSubject->id;
                        $newClsSubCat->subject_category_id = $subCat->subject_category_id;
                        $newClsSubCat->save();
                    }
                }
            }
            DB::commit();
            return redirect()->back()->with([
                'success'             =>$count.' '.'Subjects Successfully Copied',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something Went Wrong');
        }
    }

    public function RetrieveCoreSubjectSessId(Request $request){
        //   dd($request->sess_id);
        $SessionClasses = AcademicLinkSubjectClass::where(['acc_session_id' => $request->sess_id])->first();
        if($SessionClasses == null) {
            return response()->json([
                'status' => 'success',
                'message' => "Subjects are not Available for this Session"
            ]);
        }
    }

    public function CopyElectiveSubject(Request $request){
        //  dd($request->all());
        $request->validate([
            'sess_id'  =>  'required',
        ]);
        $SessionClasses = SessionClass::where(['acc_session_id' => $this->currentSessionId])->first();
        $AcademicSubject = AcademicLinkSubjectClass::where(['acc_session_id' => $this->currentSessionId])->get();

        if($SessionClasses == null){
            return redirect()->back()->with('error','Class-Sections not available for this session');
        }
        if($AcademicSubject == null){
            return redirect()->back()->with('error','Subjects not available for this session');
        }

        DB::beginTransaction();
        try {
            $AcademicSubject = ElectiveSubjectsAllocation::where(['acc_session_id' => $request->sess_id ])->get();
            $count = 0;

            foreach ($AcademicSubject as $sub) {
                $AdmittedStudent = AcademicStudentSession::where([
                    'session_id'       => $this->currentSessionId,
                    'student_id'      => $sub->student_id,
                ])->first();
               // dd($AdmittedStudent);

                if($AdmittedStudent <> null) {
                    $clasId = Section::where(['id' => $AdmittedStudent->section_id])->first();

                    if (!ElectiveSubjectsAllocation::where([
                        'acc_session_id' => $this->currentSessionId,
                        'student_id' => $sub->student_id,
                        'subject_id' => $sub->subject_id,
                        'section_id' => $AdmittedStudent->section_id,
                    ])->exists()) {
                        //elective subject invoices start
                        $linkSub = AcademicLinkSubjectClass::where([
                            'acc_session_id' => $this->currentSessionId,
                            "class_id" => $clasId->classid,
                            'subject_id' => $sub->subject_id
                        ])->first(['id']);
                        //  dd($linkSub);
                        if ($linkSub) {

                            $newAcademicSubject = new ElectiveSubjectsAllocation;
                            $newAcademicSubject->acc_session_id = $this->currentSessionId;
                            $newAcademicSubject->student_id = $sub->student_id;
                            $newAcademicSubject->subject_id = $sub->subject_id;
                            $newAcademicSubject->section_id = $AdmittedStudent->section_id;
                            $newAcademicSubject->save();

                            $count++ ;

                            $myElectiveFees = DB::table('finance_fees as ff')
                                ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                                ->where([
                                    'ff.status' => 'active',
                                    'ff.acc_session_id' => $this->currentSessionId,
                                    'ff.deleted_at' => null,
                                    'ffp.deleted_at' => null,
                                    'ffp.payer_type' => 'subject',
                                    'ffp.payer_id' => $linkSub->id,
                                ])
                                ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type')
                                ->get();
                            //       dd($linkSub,$myElectiveFees);
                            foreach ($myElectiveFees as $sinFee) {
                                $login = Login::where([
                                    'user_id'     => $newAcademicSubject->student_id ,
                                    'user_type'   =>  "student"
                                ])->first();
                                if($login->status == "active") {
                                    if ($sinFee->admission_type == null) {
                                        //dd($sinFee);
                                        if (!FinanceInvoice::where([
                                            'fees_id' => $sinFee->id,
                                            'type' => "student",
                                            'type_id' => $newAcademicSubject->student_id,
                                        ])->exists()) {
                                            // dd('aaaa');
                                            // new invoice
                                            $grand_total = 0;
                                            $grand_discount = 0;
                                            $grand_tax = 0;
                                            $dy_invoice_id = MyHelper::invoiceIdForAll();
                                            //dd($dy_invoice_id);
                                            $newInvoice = new FinanceInvoice;
                                            $newInvoice->fees_id = $sinFee->id;
                                            $newInvoice->fees_name = $sinFee->fees_name;
                                            $newInvoice->invoice_id = $dy_invoice_id;
                                            $newInvoice->type = "student";
                                            $newInvoice->type_id = $newAcademicSubject->student_id;
                                            $newInvoice->invoice_date = $sinFee->invoice_date;
                                            $newInvoice->due_date = $sinFee->due_date;
                                            $newInvoice->discount_label = $sinFee->discount_label;
                                            $newInvoice->discount_qty = $sinFee->discount_qty;
                                            $newInvoice->discount_type = $sinFee->discount_type;
                                            $newInvoice->save();
                                            //$invoiceGeneratedCount++;

                                            // invoice item start
                                            $feesItems = FinanceFeeItem::where([
                                                'fees_id' => $sinFee->id
                                            ])->get();
                                            foreach ($feesItems as $key => $single_item) {
                                                //item_id student_id
                                                $dis_applied = DB::table('finance_fees_discounts as fees')
                                                    ->join('finance_fees_items_discounts as dis', 'fees.id', '=', 'dis.discount_id')
                                                    ->join('finance_fees_student_discounts as ffsd', 'dis.discount_id', '=', 'ffsd.discount_id')
                                                    ->where([
                                                        'dis.item_id' => $single_item->id,
                                                        'ffsd.student_id' => $newAcademicSubject->student_id,
                                                        'ffsd.deleted_at' => null,
                                                        'dis.deleted_at' => null,
                                                        'fees.deleted_at' => null
                                                    ])->get();
                                                $tot_amount = $single_item->rate * $single_item->qty;
                                                $grand_total = $grand_total + $tot_amount;
                                                $tot_amount_static = $tot_amount;
                                                if (count($dis_applied) > 0) {
                                                    $newItem = new FinanceInvoiceItem;
                                                    $newItem->invoice_id = $newInvoice->id;
                                                    $newItem->item_name = $single_item->item_name;
                                                    $newItem->item_description = $single_item->item_description;
                                                    $newItem->rate = $single_item->rate;
                                                    $newItem->qty = $single_item->qty;
                                                    $newItem->original_tot = $single_item->qty * $single_item->rate;
                                                    $newItem->fees_item_id = $single_item->id;
                                                    $newItem->save();

                                                    foreach ($dis_applied as $stdDis) {
//                                dd($stdDis,$tot_amount);
                                                        if (!FinanceInvoiceStudentItemDiscount::where([
                                                            'item_id' => $newItem->id,
                                                            'discount_id' => $stdDis->discount_id
                                                        ])->exists()) {
                                                            $sinDis = 0;
                                                            if ($stdDis->type == "percentage") {
                                                                $sinDis = ($stdDis->percentage / 100) * $tot_amount;
                                                            } else if ($stdDis->type == "amount") {
                                                                $sinDis = $stdDis->percentage;
                                                            } else {
                                                                dd('other');
                                                            }
                                                            $grand_discount = $sinDis;
//                                    dd($stdDis,$tot_amount);
                                                            $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                                                            $saveDisStudent->item_id = $newItem->id;
                                                            $saveDisStudent->discount_id = $stdDis->discount_id;
                                                            $saveDisStudent->percentage = $stdDis->percentage;
                                                            $saveDisStudent->type = $stdDis->type;
                                                            $saveDisStudent->save();
                                                            $tot_amount = $tot_amount - $sinDis;
                                                        }
//                                dd($stdDis,$tot_amount,1);

                                                    }
                                                    if ($tot_amount !== $tot_amount_static) {
                                                        $getInvoiceItem = FinanceInvoiceItem::findOrFail($newItem->id);
                                                        $getInvoiceItem->rate = $tot_amount;
                                                        $getInvoiceItem->qty = 1;
                                                        $getInvoiceItem->update();
                                                    }
                                                } else {
                                                    $newItem = new FinanceInvoiceItem;
                                                    $newItem->invoice_id = $newInvoice->id;
                                                    $newItem->item_name = $single_item->item_name;
                                                    $newItem->item_description = $single_item->item_description;
                                                    $newItem->rate = $single_item->rate;
                                                    $newItem->qty = $single_item->qty;
                                                    $newItem->original_tot = $single_item->qty * $single_item->rate;
                                                    $newItem->fees_item_id = $single_item->id;
                                                    $newItem->save();
                                                }

                                            }
                                            // invoice item end

                                            //invoice tax start
                                            $feesTax = FinanceFeeTax::where([
                                                'fees_id' => $sinFee->id
                                            ])->get();
                                            $tax_tot_per = 0;
                                            foreach ($feesTax as $key => $single_tax) {
                                                $newTax = new FinanceInvoiceItemTax;
                                                $newTax->invoice_id = $newInvoice->id;
                                                $newTax->tax_name = $single_tax->tax_name;
                                                $newTax->tax_rate = $single_tax->tax_rate;
                                                $newTax->save();
                                                $tax_tot_per = $tax_tot_per + $single_tax->tax_rate;
                                            }
                                            $grand_tax = (($tax_tot_per / 100) * ($grand_total - $grand_discount));
                                            //invoice tax end
                                            //$inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                            $after_discount = $grand_total - $grand_discount;
                                            if ($newInvoice->discount_qty <> null) {
                                                if ($newInvoice->discount_type == "percentage") {
                                                    $after_discount = $after_discount - (($newInvoice->discount_qty / 100) * ($after_discount));
                                                } else {
                                                    $after_discount = $after_discount - $newInvoice->discount_qty;
                                                }
                                            }
                                            $update_inv = FinanceInvoice::findOrFail($newInvoice->id);
                                            $update_inv->tot_amount = $after_discount;
                                            $update_inv->tot_paid_amount = 0;
                                            $update_inv->grand_total = $grand_total;
                                            $update_inv->grand_discount = $grand_discount;
                                            $update_inv->grand_tax = $grand_tax;
                                            $update_inv->update();
                                        } else {
                                            // invoice already generated
                                        }
                                    } else {
                                        $academicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                            'student_id' => $newAcademicSubject->student_id,
                                        ])->first();
                                        if ($sinFee->admission_type == $academicStudentSession->admission_type) {
                                            if (!FinanceInvoice::where([
                                                'fees_id' => $sinFee->id,
                                                'type' => "student",
                                                'type_id' => $newAcademicSubject->student_id,
                                            ])->exists()) {
                                                // dd('aaaa');
                                                // new invoice
                                                $grand_total = 0;
                                                $grand_discount = 0;
                                                $grand_tax = 0;
                                                $dy_invoice_id = MyHelper::invoiceIdForAll();
                                                //dd($dy_invoice_id);
                                                $newInvoice = new FinanceInvoice;
                                                $newInvoice->fees_id = $sinFee->id;
                                                $newInvoice->fees_name = $sinFee->fees_name;
                                                $newInvoice->invoice_id = $dy_invoice_id;
                                                $newInvoice->type = "student";
                                                $newInvoice->type_id = $newAcademicSubject->student_id;
                                                $newInvoice->invoice_date = $sinFee->invoice_date;
                                                $newInvoice->due_date = $sinFee->due_date;
                                                $newInvoice->discount_label = $sinFee->discount_label;
                                                $newInvoice->discount_qty = $sinFee->discount_qty;
                                                $newInvoice->discount_type = $sinFee->discount_type;
                                                $newInvoice->save();
                                                //$invoiceGeneratedCount++;

                                                // invoice item start
                                                $feesItems = FinanceFeeItem::where([
                                                    'fees_id' => $sinFee->id
                                                ])->get();
                                                foreach ($feesItems as $key => $single_item) {
                                                    //item_id student_id
                                                    $dis_applied = DB::table('finance_fees_discounts as fees')
                                                        ->join('finance_fees_items_discounts as dis', 'fees.id', '=', 'dis.discount_id')
                                                        ->join('finance_fees_student_discounts as ffsd', 'dis.discount_id', '=', 'ffsd.discount_id')
                                                        ->where([
                                                            'dis.item_id' => $single_item->id,
                                                            'ffsd.student_id' => $newAcademicSubject->student_id,
                                                            'ffsd.deleted_at' => null,
                                                            'dis.deleted_at' => null,
                                                            'fees.deleted_at' => null
                                                        ])->get();
                                                    $tot_amount = $single_item->rate * $single_item->qty;
                                                    $grand_total = $grand_total + $tot_amount;
                                                    $tot_amount_static = $tot_amount;
                                                    if (count($dis_applied) > 0) {
                                                        $newItem = new FinanceInvoiceItem;
                                                        $newItem->invoice_id = $newInvoice->id;
                                                        $newItem->item_name = $single_item->item_name;
                                                        $newItem->item_description = $single_item->item_description;
                                                        $newItem->rate = $single_item->rate;
                                                        $newItem->qty = $single_item->qty;
                                                        $newItem->original_tot = $single_item->qty * $single_item->rate;
                                                        $newItem->fees_item_id = $single_item->id;
                                                        $newItem->save();

                                                        foreach ($dis_applied as $stdDis) {
//                                dd($stdDis,$tot_amount);
                                                            if (!FinanceInvoiceStudentItemDiscount::where([
                                                                'item_id' => $newItem->id,
                                                                'discount_id' => $stdDis->discount_id
                                                            ])->exists()) {
                                                                $sinDis = 0;
                                                                if ($stdDis->type == "percentage") {
                                                                    $sinDis = ($stdDis->percentage / 100) * $tot_amount;
                                                                } else if ($stdDis->type == "amount") {
                                                                    $sinDis = $stdDis->percentage;
                                                                } else {
                                                                    dd('other');
                                                                }
                                                                $grand_discount = $sinDis;
//                                    dd($stdDis,$tot_amount);
                                                                $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                                                                $saveDisStudent->item_id = $newItem->id;
                                                                $saveDisStudent->discount_id = $stdDis->discount_id;
                                                                $saveDisStudent->percentage = $stdDis->percentage;
                                                                $saveDisStudent->type = $stdDis->type;
                                                                $saveDisStudent->save();
                                                                $tot_amount = $tot_amount - $sinDis;
                                                            }
//                                dd($stdDis,$tot_amount,1);

                                                        }
                                                        if ($tot_amount !== $tot_amount_static) {
                                                            $getInvoiceItem = FinanceInvoiceItem::findOrFail($newItem->id);
                                                            $getInvoiceItem->rate = $tot_amount;
                                                            $getInvoiceItem->qty = 1;
                                                            $getInvoiceItem->update();
                                                        }
                                                    } else {
                                                        $newItem = new FinanceInvoiceItem;
                                                        $newItem->invoice_id = $newInvoice->id;
                                                        $newItem->item_name = $single_item->item_name;
                                                        $newItem->item_description = $single_item->item_description;
                                                        $newItem->rate = $single_item->rate;
                                                        $newItem->qty = $single_item->qty;
                                                        $newItem->original_tot = $single_item->qty * $single_item->rate;
                                                        $newItem->fees_item_id = $single_item->id;
                                                        $newItem->save();
                                                    }

                                                }
                                                // invoice item end

                                                //invoice tax start
                                                $feesTax = FinanceFeeTax::where([
                                                    'fees_id' => $sinFee->id
                                                ])->get();
                                                $tax_tot_per = 0;
                                                foreach ($feesTax as $key => $single_tax) {
                                                    $newTax = new FinanceInvoiceItemTax;
                                                    $newTax->invoice_id = $newInvoice->id;
                                                    $newTax->tax_name = $single_tax->tax_name;
                                                    $newTax->tax_rate = $single_tax->tax_rate;
                                                    $newTax->save();
                                                    $tax_tot_per = $tax_tot_per + $single_tax->tax_rate;
                                                }
                                                $grand_tax = (($tax_tot_per / 100) * ($grand_total - $grand_discount));
                                                //invoice tax end
                                                //$inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                                $after_discount = $grand_total - $grand_discount;
                                                if ($newInvoice->discount_qty <> null) {
                                                    if ($newInvoice->discount_type == "percentage") {
                                                        $after_discount = $after_discount - (($newInvoice->discount_qty / 100) * ($after_discount));
                                                    } else {
                                                        $after_discount = $after_discount - $newInvoice->discount_qty;
                                                    }
                                                }
                                                $update_inv = FinanceInvoice::findOrFail($newInvoice->id);
                                                $update_inv->tot_amount = $after_discount;
                                                $update_inv->tot_paid_amount = 0;
                                                $update_inv->grand_total = $grand_total;
                                                $update_inv->grand_discount = $grand_discount;
                                                $update_inv->grand_tax = $grand_tax;
                                                $update_inv->update();
                                            } else {
                                                // invoice already generated
                                            }
                                        }
                                    }
                                }
                            }
                        }
                        //elective subject invoices end
                    }

                }
            }
            DB::commit();
            return redirect()->back()->with([
                'success'             =>$count.' '.'Elective Subjects Successfully Copied',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something Went Wrong');
        }
    }

    public function RetrieveElectiveSubjectSessId(Request $request){
        //   dd($request->sess_id);
        $SessionClasses = ElectiveSubjectsAllocation::where(['acc_session_id' => $request->sess_id])->first();
        if($SessionClasses == null) {
            return response()->json([
                'status' => 'success',
                'message' => "Elective Subjects not Available for this Session"
            ]);
        }
    }

    public function copyAcademic(){
        $allSession = AcademicSession::where('status','active')->orderBy('start_date','DESC')->get(['id','session_name']);
        $SessionClasses = SessionClass::where(['acc_session_id' => $this->currentSessionId])->first();
        $SessionClassesCount = SessionClass::where(['acc_session_id' => $this->currentSessionId])->count();
        $SessionSections = SessionSection::where(['acc_session_id' => $this->currentSessionId])->first();
        $SessionSectionsCount = SessionSection::where(['acc_session_id' => $this->currentSessionId])->count();
        $AcademicSubject = AcademicLinkSubjectClass::where(['acc_session_id' => $this->currentSessionId])->first();
        $AcademicSubjectCount = AcademicLinkSubjectClass::where(['acc_session_id' => $this->currentSessionId])->count();
        $ElectiveSubject = ElectiveSubjectsAllocation::where(['acc_session_id' => $this->currentSessionId])->first();
        $ElectiveSubjectCount = ElectiveSubjectsAllocation::where(['acc_session_id' => $this->currentSessionId])->count();
        $SessionCls = SessionClass::join('session_class_categories as scc', 'scc.sess_cls_id', 'session_classes.id')
            ->where([
                'session_classes.acc_session_id' => $this->currentSessionId,
                'session_classes.deleted_at' => null,
            ])->first();
        $SessionClsCount = SessionCategory::where(['acc_sess_id' => $this->currentSessionId])->count();
        return view('deptclass.copy-academics',[
            'allSession'            =>  $allSession,
            'SessionClasses'        =>  $SessionClasses,
            'SessionSections'       =>  $SessionSections,
            'AcademicSubject'       =>  $AcademicSubject,
            'ElectiveSubject'       =>  $ElectiveSubject,
            'selectedSessId'        =>  $this->currentSessionId,
            'SessionCls'            =>  $SessionCls,
            'SessionClassesCount'   =>  $SessionClassesCount,
            'SessionSectionsCount'  =>  $SessionSectionsCount,
            'AcademicSubjectCount'  =>  $AcademicSubjectCount,
            'ElectiveSubjectCount'  =>  $ElectiveSubjectCount,
            'SessionClsCount'       =>  $SessionClsCount,
        ]);
    }

    public function CopyCategory(Request $request)
    {
        //    dd($request->sess_id);
        $request->validate([
            'sess_id' => 'required',
        ]);

        $SessionClasses = SessionClass::where(['acc_session_id' => $this->currentSessionId])->first();
        $AcademicSubject = AcademicLinkSubjectClass::where(['acc_session_id' => $this->currentSessionId])->get();

        if($SessionClasses == null){
            return redirect()->back()->with('error','Class-Sections not available for this session');
        }
        if($AcademicSubject == null){
            return redirect()->back()->with('error','Subjects not available for this session');
        }

        DB::beginTransaction();
        try {
            $SessionClasses = SessionClass::join('session_class_categories as scc', 'scc.sess_cls_id', 'session_classes.id')
                ->where([
                    'session_classes.acc_session_id' => $request->sess_id,
                    'session_classes.deleted_at' => null,
                ])->get(['scc.cat_id', 'scc.min_sub', 'scc.max_sub', 'session_classes.class_id']);
            $SessionCategories = SessionCategory::where(['acc_sess_id' => $request->sess_id])->get();

            $count = 0;
            foreach ($SessionClasses as $sessionClass) {
                $session_classes = SessionClass::where([
                    'acc_session_id' => $this->currentSessionId,
                    'class_id' => $sessionClass->class_id,
                ])->first();

                if (!SessionClassCategory::where([
                    'sess_cls_id' => $session_classes->id,
                    'cat_id' => $sessionClass->cat_id,
                ])->exists()) {
                    $newSessionSubject = new SessionClassCategory;
                    $newSessionSubject->sess_cls_id = $session_classes->id;
                    $newSessionSubject->cat_id      = $sessionClass->cat_id;
                    $newSessionSubject->min_sub     = $sessionClass->min_sub;
                    $newSessionSubject->max_sub     = $sessionClass->max_sub;
                    $newSessionSubject->save();

                    $count++;
                }
            }
            foreach ($SessionCategories as $sess_cat) {
                if (!SessionCategory::where([
                    'acc_sess_id' => $this->currentSessionId,
                    'cat_id' => $sess_cat->cat_id,
                ])->exists()) {
                    $newSessionSubject = new SessionCategory;
                    $newSessionSubject->acc_sess_id = $this->currentSessionId;
                    $newSessionSubject->cat_id = $sess_cat->cat_id;
                    $newSessionSubject->save();
                }
            }
            DB::commit();

            return redirect()->back()->with([
                'success' => $count . ' ' . 'Category Successfully Copied',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function rollNoSort(Request $request){
//        dd($request->all());
        $request->validate([
            'section' => 'required',
            'confirm' => 'required',
        ]);
        DB::beginTransaction();
        try {
            if ($request->section == "section" && $request->confirm == "confirm") {
                $sec = $request->sec;
                    $students = MyHelper::allUsers('students', $this->currentSessionId, null, $sec, null, "active");
                    $names = array();
                    foreach ($students['details'] as $key_val => $val) {
                        $std_name = strtoupper($val['std_full_name']);
                        $names[$key_val] = $std_name;
                    }
                    array_multisort($names, SORT_ASC, $students['details']);

                    $roll_no = 0;
                    $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                    $studentRollId = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                        ->where('dg.group_type_id',$studentGroupTypeID->id)
                        ->where('df.label_name','Roll No')
                        ->select('df.id')
                        ->first();
                    $RollNoDynamic  = RollNoDynamic::where(['dy_field_id' => $studentRollId->id])->first();

                   // dd($students['details']);
                    if($RollNoDynamic) {
                        if($RollNoDynamic->enable == 1) {
                            if ($RollNoDynamic->male == 0 && $RollNoDynamic->female == 0) {
                                foreach ($students['details'] as $std) {
                                    $roll_no++;

                                    $AcademicStudentSession = AcademicStudentSession::where([
                                        'session_id' => $this->currentSessionId,
                                        'section_id' => $sec,
                                        'student_id' => $std['id'],
                                    ])->first();
                                    if ($AcademicStudentSession) {
                                        if ($RollNoDynamic->prefix <> null) {
                                            $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                        } else {
                                            $AcademicStudentSession->roll_no = $roll_no;
                                        }
                                        $AcademicStudentSession->update();
                                    }

                                    $dynamic_field = StudentInsert::where([
                                        'student_id' => $std['id'],
                                        'dynamic_field_id' => $studentRollId->id,
                                    ])->first();
                                    if ($dynamic_field) {
                                        if ($RollNoDynamic->prefix <> null) {
                                            $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                        } else {
                                            $dynamic_field->value = $roll_no;
                                        }
                                        $dynamic_field->update();
                                    } else {
                                        $newdynamic_field = new StudentInsert;
                                        $newdynamic_field->student_id = $std['id'];
                                        $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                        if ($RollNoDynamic->prefix <> null) {
                                            $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                        } else {
                                            $newdynamic_field->value = $roll_no;
                                        }
                                        $newdynamic_field->save();
                                    }
                                }
                            }
                            else {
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
                                        'ass.section_id'  =>  $sec,
                                        'ads.deleted_at'  =>  null,
                                        'ass.deleted_at'  =>  null,
                                        'si.deleted_at'   =>  null
                                    ])->get(['si.student_id']);
                                foreach ($count_std_female_all as $fSKey=>$female){
                                    $std_female = MyHelper::singleUserDetail($female->student_id,"student");
                                    $check  =   Login::where([
                                        'user_type' =>  "student",
                                        'user_id'   =>  $female->student_id
                                    ])->first(['status']);
                                    if ($check){
                                        if ($check->status<>"active"){
                                            unset($count_std_female_all[$fSKey]);
                                        }
                                        $count_std_female_all[$fSKey]->female = $std_female['std_full_name'];
                                    }
                                    else{
                                        unset($count_std_female_all[$fSKey]);
                                    }
                                }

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
                                        'ass.section_id'  =>  $sec,
                                        'ads.deleted_at'  =>  null,
                                        'ass.deleted_at'  =>  null,
                                        'si.deleted_at'   =>  null
                                    ])->get(['si.student_id']);

                                foreach ($count_std_male_all as $mSKey=>$male){
                                    $check  =   Login::where([
                                        'user_type' =>  "student",
                                        'user_id'   =>  $male->student_id
                                    ])->first(['status']);
                                    $std_male = MyHelper::singleUserDetail($male->student_id,"student");
                                    if ($check){
                                        if ($check->status<>"active"){
                                            unset($count_std_male_all[$mSKey]);
                                        }
                                        else {
                                            $count_std_male_all[$mSKey]->male = $std_male['std_full_name'];
                                        }
                                    }
                                    else{
                                        unset($count_std_male_all[$mSKey]);
                                    }
                                }

                                $std_female_all = $count_std_female_all->toArray();
                                $std_male_all   = $count_std_male_all->toArray();

                                $names_female = array();
                                foreach ($std_female_all as $key_female => $val) {
                                   /* $names_female[$key_female] = $val->female;*/
                                    $std_name_female = strtoupper($val->female);
                                    $names_female[$key_female] = $std_name_female;
                                }
                                array_multisort($names_female, SORT_ASC, $std_female_all);

                                $names_male = array();
                                foreach ($std_male_all as $key_male => $val) {
                                    /*$names_male[$key_male] = $val->male;*/
                                    $std_name_male = strtoupper($val->male);
                                    $names_male[$key_male] = $std_name_male;
                                }
                                array_multisort($names_male, SORT_ASC, $std_male_all);

                                if ($RollNoDynamic->male == 1) {
                                    foreach ($std_male_all as $std) {
                                        $roll_no++;
                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                            'section_id' => $sec,
                                            'student_id' => $std->student_id,
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                        $dynamic_field = StudentInsert::where([
                                            'student_id' => $std->student_id,
                                            'dynamic_field_id' => $studentRollId->id,
                                        ])->first();
                                        if ($dynamic_field) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $dynamic_field->value = $roll_no;
                                            }
                                            $dynamic_field->update();
                                        }
                                        else {
                                            $newdynamic_field = new StudentInsert;
                                            $newdynamic_field->student_id = $std->student_id;
                                            $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                            if ($RollNoDynamic->prefix <> null) {
                                                $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $newdynamic_field->value = $roll_no;
                                            }
                                            $newdynamic_field->save();
                                        }
                                    }
                                    foreach ($std_female_all as $std_female) {
                                        $roll_no++;
                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                            'section_id' => $sec,
                                            'student_id' => $std_female->student_id,
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                        $dynamic_field = StudentInsert::where([
                                            'student_id' => $std_female->student_id,
                                            'dynamic_field_id' => $studentRollId->id,
                                        ])->first();
                                        if ($dynamic_field) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $dynamic_field->value = $roll_no;
                                            }
                                            $dynamic_field->update();
                                        }
                                        else {
                                            $newdynamic_field = new StudentInsert;
                                            $newdynamic_field->student_id = $std_female->student_id;
                                            $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                            if ($RollNoDynamic->prefix <> null) {
                                                $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $newdynamic_field->value = $roll_no;
                                            }
                                            $newdynamic_field->save();
                                        }
                                    }
                                }
                                elseif ($RollNoDynamic->female == 1) {
                                    foreach ($std_female_all as $std_female) {
                                        $roll_no++;
                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                            'section_id' => $sec,
                                            'student_id' => $std_female->student_id,
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                        $dynamic_field = StudentInsert::where([
                                            'student_id' => $std_female->student_id,
                                            'dynamic_field_id' => $studentRollId->id,
                                        ])->first();
                                        if ($dynamic_field) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $dynamic_field->value = $roll_no;
                                            }
                                            $dynamic_field->update();
                                        }
                                        else {
                                            $newdynamic_field = new StudentInsert;
                                            $newdynamic_field->student_id = $std_female->student_id;
                                            $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                            if ($RollNoDynamic->prefix <> null) {
                                                $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $newdynamic_field->value = $roll_no;
                                            }
                                            $newdynamic_field->save();
                                        }
                                    }
                                    foreach ($std_male_all as $std) {
                                        $roll_no++;
                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                            'section_id' => $sec,
                                            'student_id' => $std->student_id,
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                        $dynamic_field = StudentInsert::where([
                                            'student_id' => $std->student_id,
                                            'dynamic_field_id' => $studentRollId->id,
                                        ])->first();
                                        if ($dynamic_field) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $dynamic_field->value = $roll_no;
                                            }
                                            $dynamic_field->update();
                                        }
                                        else {
                                            $newdynamic_field = new StudentInsert;
                                            $newdynamic_field->student_id = $std->student_id;
                                            $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                            if ($RollNoDynamic->prefix <> null) {
                                                $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $newdynamic_field->value = $roll_no;
                                            }
                                            $newdynamic_field->save();
                                        }
                                    }
                                }
                            }
                        }
                        else{
                            DB::commit();
                            return redirect()->back()->with('error', 'Please enable Rollno Setting');
                        }
                    }

                DB::commit();
                return redirect()->back()->with('success', 'Sorted Successfully');
            }
            else {
                DB::commit();
                return redirect()->back()->with('error', "Please type section and confirm");
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage()."-".$e->getLine());
        }
    }

    public function rollNoSortClasswise(Request $request){
        //dd($request->all());
        $request->validate([
            'class' => 'required',
            'confirm' => 'required',
        ]);
        DB::beginTransaction();
        try {
            if ($request->class == "class" && $request->confirm == "confirm") {
                $clas = $request->clas;
                $Section = MyHelper::academic('sections',$this->currentSessionId,$clas);

                $sectionIds =   [];
                foreach ($Section as $section){
                    $sectionIds[]   =   $section->id;
                }

                $allstudent = [];
                $allstudents = [];
                foreach ($Section as $sec) {
                    $students = MyHelper::allUsers('students', $this->currentSessionId, null, $sec->id, null, "active");
                    $allstudent[] = $students;
                }

                foreach ($allstudent  as $stu){
                    if($stu){
                        foreach ($stu['details']  as $key_std=>$student){
                            $allstudents[] = $student;
                        }
                    }
                }

                $names = array();
                foreach ($allstudents as $key_val => $val) {
                    $std_name = strtoupper($val['std_full_name']);
                    $names[$key_val] = $std_name;
                }

                array_multisort($names, SORT_ASC, $allstudents);


//dd($allstudents);
                    $roll_no = 0;
                    $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                    $studentRollId = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                        ->where('dg.group_type_id',$studentGroupTypeID->id)
                        ->where('df.label_name','Roll No')
                        ->select('df.id')
                        ->first();
                    $RollNoDynamic  = RollNoDynamic::where(['dy_field_id' => $studentRollId->id])->first();

                   // dd($students['details']);
                    if($RollNoDynamic) {
                        if($RollNoDynamic->enable == 1) {
                            if ($RollNoDynamic->male == 0 && $RollNoDynamic->female == 0) {
                                foreach ($allstudents as $std) {
                                    $roll_no++;

                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                           /* 'section_id' => $sec,*/
                                            'student_id' => $std['id'],
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                    $dynamic_field = StudentInsert::where([
                                        'student_id' => $std['id'],
                                        'dynamic_field_id' => $studentRollId->id,
                                    ])->first();
                                    if ($dynamic_field) {
                                        if ($RollNoDynamic->prefix <> null) {
                                            $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                        } else {
                                            $dynamic_field->value = $roll_no;
                                        }
                                        $dynamic_field->update();
                                    } else {
                                        $newdynamic_field = new StudentInsert;
                                        $newdynamic_field->student_id = $std['id'];
                                        $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                        if ($RollNoDynamic->prefix <> null) {
                                            $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                        } else {
                                            $newdynamic_field->value = $roll_no;
                                        }
                                        $newdynamic_field->save();
                                    }
                                }
                            }
                            else {
                                $std_female_all = [];
                                $std_male_all = [];
                                foreach ($Section as $sec) {
                                    $std_gender_dynamic_id = DynamicField::where([
                                        'field_id' => "student_gender"
                                    ])->first(['id']);
                                    $std_female_field_option = FieldOption::where([
                                        'dynamic_field_id' => $std_gender_dynamic_id->id,
                                        'option_name' => "Female"
                                    ])->first(['id']);
                                    $count_std_female_all = DB::table('academic_student_sessions as ass')
                                        ->join('admitted_students as ads', 'ads.id', 'ass.student_id')
                                        ->join('student_inserts as si', 'ads.id', '=', 'si.student_id')
                                        ->where([
                                            'si.dynamic_field_id' => $std_gender_dynamic_id->id,
                                            'si.value' => $std_female_field_option->id,
                                            'ass.session_id' => $this->currentSessionId,
                                            'ass.section_id' => $sec->id,
                                            'ads.deleted_at' => null,
                                            'ass.deleted_at' => null,
                                            'si.deleted_at' => null
                                        ])->get(['si.student_id']);
                                    foreach ($count_std_female_all as $fSKey => $female) {
                                        $std_female = MyHelper::singleUserDetail($female->student_id, "student");
                                        $check = Login::where([
                                            'user_type' => "student",
                                            'user_id' => $female->student_id
                                        ])->first(['status']);
                                        if ($check) {
                                            if ($check->status <> "active") {
                                                unset($count_std_female_all[$fSKey]);
                                            }
                                            $count_std_female_all[$fSKey]->female = $std_female['std_full_name'];
                                        } else {
                                            unset($count_std_female_all[$fSKey]);
                                        }
                                    }

                                    $std_male_field_option = FieldOption::where([
                                        'dynamic_field_id' => $std_gender_dynamic_id->id,
                                        'option_name' => "Male"
                                    ])->first(['id']);
                                    $count_std_male_all = DB::table('academic_student_sessions as ass')
                                        ->join('admitted_students as ads', 'ads.id', 'ass.student_id')
                                        ->join('student_inserts as si', 'ads.id', '=', 'si.student_id')
                                        ->where([
                                            'si.dynamic_field_id' => $std_gender_dynamic_id->id,
                                            'si.value' => $std_male_field_option->id,
                                            'ass.session_id' => $this->currentSessionId,
                                            'ass.section_id' => $sec->id,
                                            'ads.deleted_at' => null,
                                            'ass.deleted_at' => null,
                                            'si.deleted_at' => null
                                        ])->get(['si.student_id']);

                                    foreach ($count_std_male_all as $mSKey => $male) {
                                        $check = Login::where([
                                            'user_type' => "student",
                                            'user_id' => $male->student_id
                                        ])->first(['status']);
                                        $std_male = MyHelper::singleUserDetail($male->student_id, "student");
                                        if ($check) {
                                            if ($check->status <> "active") {
                                                unset($count_std_male_all[$mSKey]);
                                            } else {
                                                $count_std_male_all[$mSKey]->male = $std_male['std_full_name'];
                                            }
                                        } else {
                                            unset($count_std_male_all[$mSKey]);
                                        }
                                    }
                                    $std_female_all[] = $count_std_female_all->toArray();
                                    $std_male_all[]   = $count_std_male_all->toArray();
                                }
                                $std_females = [];
                                foreach ($std_female_all as $female_all){
                                    if($female_all) {
                                        foreach ($female_all as $female) {
                                            $std_females[] = $female;
                                        }
                                    }
                                }

                                $std_males = [];
                                foreach ($std_male_all as $male_all){
                                    if($male_all) {
                                        foreach ($male_all as $male) {
                                            $std_males[] = $male;
                                        }
                                    }
                                }

                                $names_female = array();
                                foreach ($std_females as $key_female => $val) {
                                   /* $names_female[$key_female] = $val->female;*/
                                    $std_name_female = strtoupper($val->female);
                                    $names_female[$key_female] = $std_name_female;
                                }
                                array_multisort($names_female, SORT_ASC, $std_females);

                                $names_male = array();
                                foreach ($std_males as $key_male => $val) {
                                    /*$names_male[$key_male] = $val->male;*/
                                    $std_name_male = strtoupper($val->male);
                                    $names_male[$key_male] = $std_name_male;
                                }
                                array_multisort($names_male, SORT_ASC, $std_males);

                                if ($RollNoDynamic->male == 1) {
                                    foreach ($std_males as $std) {
                                        $roll_no++;
                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                            /*'section_id' => $sec,*/
                                            'student_id' => $std->student_id,
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                        $dynamic_field = StudentInsert::where([
                                            'student_id' => $std->student_id,
                                            'dynamic_field_id' => $studentRollId->id,
                                        ])->first();
                                        if ($dynamic_field) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $dynamic_field->value = $roll_no;
                                            }
                                            $dynamic_field->update();
                                        }
                                        else {
                                            $newdynamic_field = new StudentInsert;
                                            $newdynamic_field->student_id = $std->student_id;
                                            $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                            if ($RollNoDynamic->prefix <> null) {
                                                $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $newdynamic_field->value = $roll_no;
                                            }
                                            $newdynamic_field->save();
                                        }
                                    }
                                    foreach ($std_females as $std_female) {
                                        $roll_no++;
                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                            /*'section_id' => $sec,*/
                                            'student_id' => $std_female->student_id,
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                        $dynamic_field = StudentInsert::where([
                                            'student_id' => $std_female->student_id,
                                            'dynamic_field_id' => $studentRollId->id,
                                        ])->first();
                                        if ($dynamic_field) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $dynamic_field->value = $roll_no;
                                            }
                                            $dynamic_field->update();
                                        }
                                        else {
                                            $newdynamic_field = new StudentInsert;
                                            $newdynamic_field->student_id = $std_female->student_id;
                                            $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                            if ($RollNoDynamic->prefix <> null) {
                                                $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $newdynamic_field->value = $roll_no;
                                            }
                                            $newdynamic_field->save();
                                        }
                                    }
                                }
                                elseif ($RollNoDynamic->female == 1) {
                                    foreach ($std_females as $std_female) {
                                        $roll_no++;
                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                            /*'section_id' => $sec,*/
                                            'student_id' => $std_female->student_id,
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                        $dynamic_field = StudentInsert::where([
                                            'student_id' => $std_female->student_id,
                                            'dynamic_field_id' => $studentRollId->id,
                                        ])->first();
                                        if ($dynamic_field) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $dynamic_field->value = $roll_no;
                                            }
                                            $dynamic_field->update();
                                        }
                                        else {
                                            $newdynamic_field = new StudentInsert;
                                            $newdynamic_field->student_id = $std_female->student_id;
                                            $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                            if ($RollNoDynamic->prefix <> null) {
                                                $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $newdynamic_field->value = $roll_no;
                                            }
                                            $newdynamic_field->save();
                                        }
                                    }
                                    foreach ($std_males as $std) {
                                        $roll_no++;
                                        $AcademicStudentSession = AcademicStudentSession::where([
                                            'session_id' => $this->currentSessionId,
                                           /* 'section_id' => $sec,*/
                                            'student_id' => $std->student_id,
                                        ])->first();
                                        if ($AcademicStudentSession) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $AcademicStudentSession->roll_no = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $AcademicStudentSession->roll_no = $roll_no;
                                            }
                                            $AcademicStudentSession->update();
                                        }

                                        $dynamic_field = StudentInsert::where([
                                            'student_id' => $std->student_id,
                                            'dynamic_field_id' => $studentRollId->id,
                                        ])->first();
                                        if ($dynamic_field) {
                                            if ($RollNoDynamic->prefix <> null) {
                                                $dynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $dynamic_field->value = $roll_no;
                                            }
                                            $dynamic_field->update();
                                        }
                                        else {
                                            $newdynamic_field = new StudentInsert;
                                            $newdynamic_field->student_id = $std->student_id;
                                            $newdynamic_field->dynamic_field_id = $studentRollId->id;
                                            if ($RollNoDynamic->prefix <> null) {
                                                $newdynamic_field->value = $RollNoDynamic->prefix . $roll_no;
                                            } else {
                                                $newdynamic_field->value = $roll_no;
                                            }
                                            $newdynamic_field->save();
                                        }
                                    }
                                }
                            }
                        }
                        else{
                            return redirect()->back()->with('error', 'Please enable Rollno Setting');
                        }
                    }

                DB::commit();
                return redirect()->back()->with('success', 'Sorted Successfully');
            }
            else {
                return redirect()->back()->with('error', "Please type section and confirm");
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage()."-".$e->getLine());
        }
    }

    public  function sectionUnlink(Request $request){
//dd($request->all());
        DB::beginTransaction();
        try {
            $student = MyHelper::getStudentAssigned('section',$request->SectionID);
            if($student == 0) {
                SessionSection::destroy($request->sess_sec_id);
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Section Unlink successfully.',
                ]);
            }
            else{
                return response()->json([
                    'status' => 'error',
                    'message' => 'Student Already Assigned',
                ]);
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ]);
        }

    }

    public function statisticsStudent(){
        $student_present    =   null;
        $student_present_male   =   0;
        $student_present_male_absent    =   0;
        $student_present_female   =   0;
        $student_present_female_absent    =   0;
        $teacher_present_male   =   0;
        $teacher_present_male_absent   =   0;
        $teacher_present_female   =   0;
        $teacher_present_female_absent   =   0;
        $staff_present_female   =   0;
        $staff_present_female_absent    =   0;
        $staff_present_male   =   0;
        $staff_present_male_absent    =   0;
        $student_absent     =   null;
        $staff_present      =   null;
        $staff_absent       =   null;
        $teacher_present     =   null;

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

        //        dd($teacher_present_male_absent);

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
//        dd($count_staff_female);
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

        return response()->json([
            'status'    =>  "success",
            'count_std_female'    =>  $count_std_female.' '.'F',
            'count_std_male'    =>  $count_std_male.' '.'M',
            'total_students'    =>  $count_std_male+$count_std_female,
            'student_present_female'    =>  'P'.' '.$student_present_female,
            'student_present_male'    =>  'P'.' '.$student_present_male,
            'student_present_female_absent'           =>  'A'.' '.$student_present_female_absent,
            'student_present_male_absent'           =>  'A'.' '.$student_present_male_absent,
        ]);
    }

    public function statisticsTeacher(){
        $teacher_present_male   =   0;
        $teacher_present_male_absent   =   0;
        $teacher_present_female   =   0;
        $teacher_present_female_absent   =   0;
        $teacher_present     =   null;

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

        //        dd($teacher_present_male_absent);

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

        return response()->json([
            'status'    =>  "success",
            'count_tea_female'    =>  $count_tea_female.' '.'F',
            'count_tea_male'    =>  $count_tea_male.' '.'M',
            'total_teachers'    =>  $count_tea_male+$count_tea_female,
            'teacher_present_female'    =>  'P'.' '.$teacher_present_female,
            'teacher_present_male'    =>  'P'.' '.$teacher_present_male,
            'teacher_present_female_absent'           =>  'A'.' '.$teacher_present_female_absent,
            'teacher_present_male_absent'           =>  'A'.' '.$teacher_present_male_absent,
        ]);
    }

    public function statisticsStaff(){
        $staff_present_female   =   0;
        $staff_present_female_absent    =   0;
        $staff_present_male   =   0;
        $staff_present_male_absent    =   0;
        $staff_present      =   null;
        $staff_absent       =   null;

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
//        dd($count_staff_female);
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

        return response()->json([
            'status'    =>  "success",
            'count_staff_female'    =>  $count_staff_female.' '.'F',
            'count_staff_male'    =>  $count_staff_male.' '.'M',
            'total_staffs'    =>  $count_staff_male+$count_staff_female,
            'staff_present_female'    =>  'P'.' '.$staff_present_female,
            'staff_present_male'    =>  'P'.' '.$staff_present_male,
            'staff_present_female_absent'           =>  'A'.' '.$staff_present_female_absent,
            'staff_present_male_absent'           =>  'A'.' '.$staff_present_male_absent,
        ]);
    }

    public function onlineUsers(){
        $online_users   =   OnlineStatus::where('updated_at', '>', Carbon::now()->subMinute(5))->get(['login_id','device']);

        $online_users_web = 0;
        $online_users_android = 0;

        $online_users_count_web   =   OnlineStatus::where('updated_at', '>', Carbon::now()->subMinute(5))
            ->where(['device' => 'laravel'])->get();
        foreach ($online_users_count_web as $key_web=>$user){
            $login  =   Login::findOrFail($user->login_id,['user_type','user_id']);
            if ($login->user_type<>"super_admin"&&$login->user_type<>"pre-admission"){
                $online_users_web   =  $key_web;
            }
        }

        $online_users_count_android   =   OnlineStatus::where('updated_at', '>', Carbon::now()->subMinute(5))
            ->where(['device' => 'android'])->get();
        foreach ($online_users_count_android as $key_android=>$user){
            $login  =   Login::findOrFail($user->login_id,['user_type','user_id']);
            if ($login->user_type<>"super_admin"&&$login->user_type<>"pre-admission"){
                $online_users_android   =   OnlineStatus::where('updated_at', '>', Carbon::now()->subMinute(5))
                    ->where(['device' => 'android'])->count();
            }
        }
        //   dd($online_users_android);
//        dd($online_users,Carbon::now()->subHour()->toDateString().' '.Carbon::now()->subHour()->toTimeString());
        $online_users_active    =   [];

        foreach ($online_users as $user){
            $login  =   Login::findOrFail($user->login_id,['user_type','user_id']);
//dd($login->user_type);
            if ($login->user_type<>"super_admin"&&$login->user_type<>"pre-admission"){
                $usr_details    =   (object)MyHelper::singleUserDetail($login->user_id,$login->user_type);
                if ($login->user_type=="parent"){
//                    dd($usr_details->father_image);
                    if ($usr_details->father_image<>null) {
                        if (Storage::disk('public')->exists('parents/photos_thumbnails/' . $usr_details->father_image)) {
                            $single_user['photo_thumbnail'] = asset('/storage/parents/photos_thumbnails/' . $usr_details->father_image);
                        } else {
                            $single_user['photo_thumbnail'] = asset('/storage/parents/photos/' . $usr_details->father_image);
                        }
                    }
                    else{
                        $single_user['photo_thumbnail'] = asset('/storage/male.jpg');
                    }
                    $online_user   =   (object)[
                        'name'  => $usr_details->father_name,
                        'type'  =>  $login->user_type,
                        'photo' =>  $single_user['photo_thumbnail'],
                        'device' =>  $user->device
                    ];
                }
                //teacher and staff
                else{

                    $online_user   =   (object)[
                        'name'  => $usr_details->first_name. " ". $usr_details->last_name ,
                        'type'  =>  $login->user_type,
                        'photo' =>  $usr_details->photo_thumbnail,
                        'device' =>  $user->device,
                    ];
                }
                $online_users_active[]    =   $online_user;

            }
        }

        return response()->json([
            'status'    =>  "success",
            'online_users_web'    =>  $online_users_web,
            'online_users_android'    =>  $online_users_android,
            'online_users_active'    =>  $online_users_active,
        ]);
    }

    public function retrieveLibrarySummary(){
        $library = [];
        $libraryAvailable = 0;
        $libraryIssue     =   0;
        $libraryPending     =   0;
        $userName = Auth::user();

        if($userName->user_type == "super_admin")
        {
            $library = BookCopy::count();
            $libraryIssue = BookCopy::where('book_copy_status','issued')->count();
            $libraryAvailable = BookCopy::where('book_copy_status','available')->count();
            $libraryPending = BookIssue::where(['bi_status' => 'issued','book_return_date' => null])
                ->where('book_issued_to','<',Carbon::now())
                ->count();
        }
        elseif ($userName->user_type == "student")
        {
            $libraryMember = LibraryMember::where(['lm_ref_id' => $userName->user_id,'lm_status' => 'active'])->first();
            if ($libraryMember){
                $libraryIssue = DB::table('book_issue_masters')
                    ->join('book_issues','book_issues.bim_id','book_issue_masters.bim_id')
                    ->where([
                        'book_issue_masters.lm_id' => $libraryMember->lm_id,
                        'book_issues.bi_status' => 'returned'
                    ])
                    ->get();

                $libraryPending = DB::table('book_issue_masters')
                    ->join('book_issues','book_issues.bim_id','book_issue_masters.bim_id')
                    ->where([
                        'book_issue_masters.lm_id' => $libraryMember->lm_id,
                        'book_issues.bi_status' => 'issued',
                        'book_issues.book_return_date' => null
                    ])
                    ->where('book_issues.book_issued_to','<',Carbon::now())
                    ->get();
            }
        }
        elseif ($userName->user_type == "teacher"){

        }
        elseif ($userName->user_type == "staff"){

        }
        elseif ($userName->user_type == "parent")
        {

        }
        else
        {
            $libraryMember = LibraryMember::where(['lm_ref_id' => $userName->user_id,'lm_status' => 'active'])->first();
        }

        return response()->json([
            'status'    =>  "success",
            'library'          => $library,
            'libraryIssue'     => $libraryIssue,
            'libraryPending'   => $libraryPending,
            'libraryAvailable' => $libraryAvailable,
        ]);
    }

    public function retrieveBirthdaySummary(){
        $today_month_day    =   Carbon::now()->format('m-d');
        $all_birthday_users =   [];
        $studentGroupTypeID   =   GroupType::where('group_type', 'student')->first();
        $studentDobId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_dob')
            ->select('df.id')
            ->first();
//        dd($studentDobId->id);
        $std_users= collect();
        $std_users  =   DB::table('academic_student_sessions as ass')
            ->join('admitted_students as admStd','ass.id','=','admStd.session_id')
            ->join('student_inserts as si','admStd.id','=','si.student_id')
            ->where([
                'ass.deleted_at' =>  null,
                'admStd.deleted_at' =>  null,
                'si.deleted_at' =>  null,
                'si.dynamic_field_id'   =>  $studentDobId->id,
                'ass.session_id'    =>  $this->currentSessionId
            ])
            ->where('si.value','LIKE','%'.$today_month_day)
            ->get(['si.student_id']);
//        dd($std_users);
        foreach ($std_users as $key=>$usr){
//            dd($usr->student_id);
            $usr    =   (object)MyHelper::singleUserDetail($usr->student_id,"student");
//            dd($usr);
            $std_users[$key]->name  =   $usr->first_name." ".$usr->last_name;
            $std_users[$key]->type  =   "student";
            $std_users[$key]->photo  =   $usr->photo_thumbnail;
        }
        $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
        $teacherDobId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
//            ->where('df.label_name','Date of Birth')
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
            ->get(['ti.teacher_id']);
//        dd($tea_users);
//        dd('aawwww',$this->currentSessionId);
        foreach ($tea_users as $key=>$usr){
            $usr    =   (object)MyHelper::singleUserDetail($usr->teacher_id,"teacher");
//            dd($usr);
            $tea_users[$key]->name  =   $usr->first_name." ".$usr->last_name;
            $tea_users[$key]->type  =   "teacher";
            $tea_users[$key]->photo  =   $usr->photo_thumbnail;
        }
//        dd($tea_users->toArray(),$std_users->toArray());
//        dd('aawrrrw',$this->currentSessionId);
        $all_birthday_users =   array_merge($tea_users->toArray(),$std_users->toArray());
        $count = count($all_birthday_users);
        //dd($count);
        return response()->json([
            'status'    =>  "success",
            'all_birthday_users'    =>  $all_birthday_users,
            'count'    =>  $count,
        ]);
    }

}

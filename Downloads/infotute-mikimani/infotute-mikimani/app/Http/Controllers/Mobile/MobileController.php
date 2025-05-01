<?php

namespace App\Http\Controllers\Mobile;

use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\Library\LibraryMember;
use App\models\Mails\SentMail;
use App\models\Settings\OrganizationSettings;
use App\models\SMS\SentSMS;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class MobileController extends Controller
{

    public function __construct()
    {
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

    //change password page
    public function changePasswordPage()
    {
        return view('mobile.pages.change_password');
    }

    //change password post
    public function changePassword(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'current_password'      =>  'required',
            'new_password'          =>  'required',
            'new_confirm_password'  =>  ['same:new_password'],
        ]);
        if (Hash::check($request->current_password, auth()->user()->password))
        {
            //dd('same');
            //Change Password
            $user = Auth::user();
            $user->password = bcrypt($request->get('new_password'));
            if ($user->update())
            {
                return redirect()->back()->with('success', "Password changed");
            }
            else
            {
                return redirect()->back()->with('error',"Unable to change password");
            }
            /*if (Login::findOrFail(auth()->user()->id)->update(['password'=> Hash::make($request->new_password)])) {
                return redirect()->back()->with('success', "Password changed");
            }
            else{
                return redirect()->back()->with('error',"Unable to change password");
            }*/
        }
        else {
            return redirect()->back()->with('error', "Invalid current password");
            //dd('not same');
        }
    }

    //profile tabs
    public function userProfileTab()
    {
        return view('mobile.pages.user-profile-tab');
    }

    //login page
    public function mobLogin()
    {
        $allSchool    =   OrganizationSettings::all(['key','value']);
        $school      =   [];
        foreach ($allSchool as $settings){
            $sinSet[$settings->key]   =   $settings->value;
            $school                =   $sinSet;
        }
        $objSchool   =   (object)$school;

        if (!Auth::guest()){
            return redirect()->route('mob-home');
        }

        $data = ['objSchool' => $objSchool];
        return view('mobile.pages.page-login',$data);
    }

    //login post
    public function mobileLoginPost(Request $request)
    {
        $request->validate([
            'username' => 'required|string|exists:logins,username',
            'password' => 'required'
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $myBlockPermissions   =   DB::table('logins as log')
                ->join('model_block_permissions as mbp','log.id','=','mbp.model_id')
                ->join('permissions as p','p.id','=','mbp.permission_id')
                ->where([
                    'log.user_type' =>  Auth::user()->user_type,
                    'log.user_id'   =>  Auth::user()->user_id
                ])
                ->select('p.id as permission_id','p.name as permission_name')
                ->orderBy('name','ASC')
                ->get();

            $myBlockPermissionIds =   [];
            foreach ($myBlockPermissions as $single)
            {
                $myBlockPermissionIds[]  =  $single->permission_name;
            }

            if(Auth::user()->user_type == "parent")
            {
                $check = AdmittedStudent::where(['parent_id' => Auth::user()->user_id,'deleted_at' => null])->count();
//                dd($check);
                if($check > 1)
                {
                    return redirect()->route('get-parent-child');
                }
                elseif ($check === 0)
                {
                    Session::flush();
                    Auth::logout();
                    \Illuminate\Support\Facades\Session::remove('password_hash');
                    return redirect()->route('get-login')->with('error','You do not have any assigned student');
                }
                else
                {
                    $student = AdmittedStudent::where(['parent_id' => Auth::user()->user_id])->first();
                    Session::put('stdId',$student->id);
                    return redirect()->route('mob-home');
                }
            }
            \Illuminate\Support\Facades\Session::put('block_permissions', $myBlockPermissionIds);
            return redirect()->route('mob-home');
        }
        else
        {
            return redirect()->back()->with('error','Unmatched Username/Password');
        }
    }

    //parents login if children > 1
    public function parentChildCard()
    {
        $student = AdmittedStudent::where(['parent_id' => Auth::user()->user_id])->get();

        Session::put('student',$student);

        $data = ['students' => $student];

        return view('mobile.pages.parent_child_card',$data);
    }

    //logout
    public function mobileLogout()
    {
        Session::flush();
        Auth::logout();
        \Illuminate\Support\Facades\Session::remove('password_hash');

        return redirect()->route('get-login');
    }

    //dashboard
    public function getIHomePage()
    {
        $user = Auth::user();
        $section = [];
        $todays = [];
        $timeTable = [];
        $timeSets = [];
        $attendance = [];
        $libraryIssue = [];
        $libraryPending = [];
        $todayDate = Carbon::now()->format('Y-m-d');
        $student = [];

        $events = DB::table('events')
            ->join('event_categories','event_categories.id','events.category')
            ->where('events.status','active')
            ->select('events.*','event_categories.category as category_name')
            ->get();

        if(Session::has('stdId'))
        {
//            dd(Session::get('stdId'));
            $id = Session::get('stdId');
//            Session::put('stdId',$id);
//            $student = AdmittedStudent::where(['parent_id' => Auth::user()->user_id,'deleted_at' => null])->get();

            $libraryMember = LibraryMember::where(['lm_ref_id' => Session::get('stdId'),'lm_status' => 'active'])->first();
            if($libraryMember)
            {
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
            $sectionId = AdmittedStudent::where(['id' => Session::get('stdId'),'deleted_at' => null])->first();
            $sectionTimeSetId   =   SectionTimeSet::where('section_id',$sectionId->section_id)->first();

            $timeSets   =   (object)[];
            if ($sectionTimeSetId) {
                $timeSets = TimeSetPeriod::where([
                    'deleted_at' => null,
                    'time_set_id' => $sectionTimeSetId->time_sets_id
                ])->orderBy('start_time', 'ASC')->get();
            }

            $attendance = DB::table('section_time_tables')
                ->join('student_attendances','student_attendances.day_period_id','section_time_tables.id')
                ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                ->where([
                    'section_time_tables.section_id' => $sectionId->section_id,
                    'section_time_tables.date' => $todayDate,
                    'student_attendances.student_id' => Session::get('stdId')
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
                'student_id' => Session::get('stdId'),
                'acc_session_id' => $this->currentSessionId,
                'section_id' => $sectionId->section_id
            ])->get();

            foreach ($todays as $today)
            {
                if($today->break == 0)
                {
                    if(($today->subject_type == "Elective")||($today->subject_type == "MIL"))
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
        else
        {
            if($user->user_type == "student")
            {
                $libraryMember = LibraryMember::where(['lm_ref_id' => $user->user_id,'lm_status' => 'active'])->first();
                if ($libraryMember)
                {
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
                $sectionId = AdmittedStudent::where(['id' => $user->user_id,'deleted_at' => null])->first();
                $sectionTimeSetId   =   SectionTimeSet::where('section_id',$sectionId->section_id)->first();

                $timeSets = TimeSetPeriod::where([
                    'deleted_at'    => null,
                    'time_set_id'   =>  $sectionTimeSetId->time_sets_id
                ]) ->orderBy('start_time','ASC')->get();

                $attendance = DB::table('section_time_tables')
                    ->join('student_attendances','student_attendances.day_period_id','section_time_tables.id')
                    ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                    ->where([
                        'section_time_tables.section_id' => $sectionId->section_id,
                        'section_time_tables.date' => $todayDate,
                        'student_attendances.student_id' => $user->user_id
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
                    'student_id' => $user->user_id,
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
            elseif ($user->user_type == "teacher")
            {
                $section = DB::table('section_time_tables')
                    ->join('time_set_periods','time_set_periods.id','section_time_tables.period_id')
                    ->join('subjects','subjects.id','section_time_tables.subject_id')
                    ->join('school_rooms','school_rooms.id','section_time_tables.room_id')
                    ->join('sections','sections.id','section_time_tables.section_id')
                    ->join('classes','classes.id','sections.classid')
                    ->where(['section_time_tables.teacher_id' => $user->user_id,'section_time_tables.date' => $todayDate,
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
            elseif ($user->user_type == "parent")
            {
                $student = AdmittedStudent::where(['parent_id' => Auth::user()->user_id,'deleted_at' => null])->first();

                $libraryMember = LibraryMember::where(['lm_ref_id' => $student->id,'lm_status' => 'active'])->first();
                if($libraryMember)
                {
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
                $sectionId = AdmittedStudent::where(['id' => $student->id,'deleted_at' => null])->first();
                $sectionTimeSetId   =   SectionTimeSet::where('section_id',$sectionId->section_id)->first();
                $timeSets   =   (object)[];
                if ($sectionTimeSetId) {
                    $timeSets = TimeSetPeriod::where([
                        'deleted_at' => null,
                        'time_set_id' => $sectionTimeSetId->time_sets_id
                    ])->orderBy('start_time', 'ASC')->get();
                }

                $attendance = DB::table('section_time_tables')
                    ->join('student_attendances','student_attendances.day_period_id','section_time_tables.id')
                    ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                    ->where([
                        'section_time_tables.section_id' => $sectionId->section_id,
                        'section_time_tables.date' => $todayDate,
                        'student_attendances.student_id' => $student->id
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
                    'student_id' => $student->id,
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
        }

        $data = [
            'user' => $user,
            'timeSets' => $timeSets,
            'attendance' => $attendance,
            'todays' => $todays,
            'timeTable' => $timeTable,
            'section' => $section,
            'libraryIssue' => $libraryIssue,
            'libraryPending' => $libraryPending,
            'allEvents' => $events,
            'student' => $student
        ];

        return view('mobile.pages.page-home',$data);

    }

    //change student
    public function changeStudentParents($id)
    {
        Session::put('stdId',$id);

        return redirect()->back();
    }

    //select student dashboard
    public function selectStudentParents($id)
    {
        Session::put('stdId',$id);

        return redirect()->route('mob-home');
    }

    //school terms
    public function schoolTerms()
    {
        return view('mobile.pages.school_terms');
    }

    public function getStarted()
    {
        return view('mobile.mobile-pages.get-started');
    }

    public  function getNotification()
    {
        $user   =   Auth::user()->user_type;
        $user_id   =   null;
        if ($user=="parent"){
            $user_id    =   Auth::user()->user_id;
            /*$user   =   "student";
            $user_id    =   \session('stdId');*/
        }
        elseif ($user=="student"){
            $user_id    =   Auth::user()->user_id;
        }
        elseif ($user=="teacher"){
            $user_id    =   Auth::user()->user_id;
        }
        else{
            dd('other');
        }
        $email  =   MyHelper::getUserContactDetail($user,$user_id,'email');
        //dd($user,$user_id,$email);
        $my_emails  =   SentMail::where([
        'email_to'  =>  $email
        ])->get();
        return view('mobile.pages.notification.emails',[
            'my_emails' =>  $my_emails
        ]);
    }

    public  function getNotificationDetails(Request $request)
    {
        $email_id   =   $request->id;
        $email  =   SentMail::findOrFail($email_id);
        return view('mobile.pages.notification.email-details',[
            'email'=>  $email
        ]);
    }

    public  function getNotificationSMS()
    {
        $user   =   Auth::user()->user_type;
        $user_id   =   null;
        if ($user=="parent"){
            $user_id    =   Auth::user()->user_id;
            /*$user   =   "student";
            $user_id    =   \session('stdId');*/
        }
        elseif ($user=="student"){
            $user_id    =   Auth::user()->user_id;
        }
        elseif ($user=="teacher"){
            $user_id    =   Auth::user()->user_id;
        }
        else{
            dd('other');
        }
        $sms  =   MyHelper::getUserContactDetail($user,$user_id,'phone');
        //dd($user,$user_id,$email);
        $my_sms  =   SentSMS::where([
            'sms_to'  =>  $sms
        ])->get();
        return view('mobile.pages.notification.sms',[
            'my_sms' =>  $my_sms
        ]);
    }

    public  function getNotificationDetailsSMS(Request $request)
    {
        $sms_id   =   $request->id;
        $sms  =   SentSMS::findOrFail($sms_id);
        return view('mobile.pages.notification.sms-details',[
            'sms'=>  $sms
        ]);
    }


    public  function getEvents()
    {
        return view('mobile.mobile-pages.events');
    }

    public function getEventsDetails()
    {
        return view('mobile.mobile-pages.events-details');
    }

    public function getMyPayments()
    {
        return view ('mobile.mobile-pages.payments');
    }

    public  function getMyInvoice()
    {
        return view ('mobile.mobile-pages.invoice');
    }

    public function sendOTP()
    {
        return view('mobile.mobile-pages.otp_send');
    }

    public function confirmOTP()
    {
        return view('mobile.mobile-pages.otp-confirm');
    }

    public function studentAttendanceByTeacher()
    {
        return view('mobile.mobile-pages.student_attendance');
    }

    public function takeStdAttendanceByTeacher()
    {
        return view('mobile.mobile-pages.take_attendance');
    }


    public function getMyAttendance()
    {
        return view('mobile.mobile-pages.my_attendance');
    }

    public function getLMSMenu()
    {
        return view('mobile.mobile-pages.lms_menu');
    }

    public function getFlipClass()
    {
        return view('mobile.mobile-pages.flip_class');
    }

    public function getFlipClassSession()
    {
        return view('mobile.mobile-pages.flip_class_session');
    }

    public function getmobVideo()
    {
        return view('mobile.mobile-pages.embed_video');
    }

    public function getmobAudio()
    {
        return view('mobile.mobile-pages.embed_audio');
    }

    public function getmobPPT()
    {
        return view('mobile.mobile-pages.embed_ppt');
    }

    public function getmobDoc()
    {
        return view('mobile.mobile-pages.embed_document');
    }

    public function getmobText()
    {
        return view('mobile.mobile-pages.embed_text');
    }



    public function LMSDiscuss()
    {
        return view('mobile.mobile-pages.lms_discussion');
    }

    public  function LMSAddPost()
    {
        return view('mobile.mobile-pages.lms_add_post');
    }

    public  function LMSEditPost()
    {
        return view('mobile.mobile-pages.lms_edit_post');
    }

    public  function LMSComments()
    {
        return view('mobile.mobile-pages.lms_all_comments');
    }

    public function LMSEditComment()
    {
        return view('mobile.mobile-pages.lms_edit_comment');
    }



    ///////////////////////// quiz //////////////////////

    public function quizDash(){
        return view('mobile.mobile-pages.quiz_dash');
    }


    public  function quizDetails(){
        return view('mobile.mobile-pages.quiz_details');
    }

    public  function quizStart(){
        return view('mobile.mobile-pages.start_quiz');
    }

    public  function quizThankyou(){
        return view('mobile.mobile-pages.quiz_thankyou');
    }

    public function quizViewResults(){
        return view('mobile.mobile-pages.view_results');
    }

    public function quizCompDetails(){
        return view('mobile.mobile-pages.quiz_complete_details');
    }

    public function quizInCompDetails(){
        return view('mobile.mobile-pages.quiz_incomplete_details');
    }

    public function quizEnded(){
        return view('mobile.mobile-pages.quiz_ended');
    }


    public function quizPlayedBy(){
        return view('mobile.mobile-pages.quiz_played_list');
    }


    ///////// assignment ////////////
    public function LMSAssignment(){
        return view('mobile.mobile-pages.assignment-list');
    }

    public function LMSDoAssignment(){
        return view('mobile.mobile-pages.do-assignment');
    }

    public function LMSCompletedAssignment(){
        return view('mobile.mobile-pages.completed-assignment');
    }

    public  function LMSAssignmentSubmissionList(){
        return view('mobile.mobile-pages.assignment-submission-list');
    }


    /////////////////////// homework ///////////////////////////
    public function LMSHomework(){
        return view ('mobile.mobile-pages.homework-list');
    }

    public function LMSDoHomework(){
        return view ('mobile.mobile-pages.do-homework');
    }



    public function LMSCompletedHomework(){
        return view ('mobile.mobile-pages.completed-homework');
    }

    public function LMSHomeworkSubmissionList(){
        return view ('mobile.mobile-pages.homework-submission-list');
    }


    ////////////////////////////// Workshop ////////////////////
    public function LMSWorkshop(){
        return view('mobile.mobile-pages.workshop-list');
    }

    public function LMSDoWorkshop(){
        return view ('mobile.mobile-pages.do-workshop');
    }

    public function workshopThankyou(){
        return view ('mobile.mobile-pages.workshop_thankyou');
    }

    public function LMSCompletedWorkshop(){
        return view ('mobile.mobile-pages.completed-workshop');
    }

    public function LMSWorkshopSubmissionList(){
        return view ('mobile.mobile-pages.workshop-submission-list');
    }


    /////////////////////////// Create Assignment ////////////////////////

    public function AddAssignment(){
        return view('mobile.mobile-pages.teacher_add_assignment');
    }

    public function LinkAssignment(){
        return view('mobile.mobile-pages.teacher_link_assignment');
    }

    public function EditAssignment(){
        return view('mobile.mobile-pages.teacher_edit_assignment');
    }

    public function ViewAssignment(){
        return view('mobile.mobile-pages.teacher_view_assignment');
    }


    /////////////////////////// Create Homework //////////////////////////

    public function AddHomework(){
        return view('mobile.mobile-pages.teacher_add_homework');
    }


    public function EditHomework(){
        return view('mobile.mobile-pages.teacher_edit_homework');
    }

    public function ViewHomework(){
        return view('mobile.mobile-pages.teacher_view_homework');
    }


    /////////////////////////// Create Workshop ////////////////////////

    public function AddWorkshop(){
        return view('mobile.mobile-pages.teacher_add_workshop');
    }

    public function LinkWorkshop(){
        return view('mobile.mobile-pages.teacher_link_workshop');
    }

    public function EditWorkshop(){
        return view('mobile.mobile-pages.teacher_edit_workshop');
    }

    public function ViewWorkshop(){
        return view('mobile.mobile-pages.teacher_view_workshop');
    }

}

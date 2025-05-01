<?php

namespace App\Http\Controllers\RFID;

use App\Jobs\otpJob;
use App\Jobs\PushNotificationJob;
use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\Attendance\AttendanceStatus;
use App\models\Attendance\ManageAttendance;
use App\models\Attendance\StaffAttendance;
use App\models\Attendance\StudentAttendance;
use App\models\Attendance\TeacherAttendance;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\DynamicFields\DynamicFieldUserData;
use App\models\FCM\FCMDevice;
use App\models\GroupType;
use App\models\Library\BookCopy;
use App\models\Library\BookIssue;
use App\models\Parents\ParentGuardian;
use App\models\RFID\AttendReport;
use App\models\RFID\DailyAttendanceUser;
use App\models\RFID\MapRFIDUser;
use App\models\RFID\RfidControl;
use App\models\Section;
use App\models\Settings\Holiday;
use App\models\Settings\InstituteTiming;
use App\models\Settings\OrganizationSettings;
use App\models\SMS\SentSMS;
use App\models\SMS\SMSSettings;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Students\Incident;
use App\models\Students\RoutineCheckUp;
use App\models\Students\StudentInsert;
use App\models\Teachers\Teacher;
use App\models\Teachers\TeacherInsert;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Validator;

class RFIDController extends Controller{

    // 0: saved , //1: success, //2: same , //10: rfid no assigned, //9: no in time //8: no institute timing //7: before grace period
    //6 : not rfid //5: no biometric //4 : biometric not assigned

    public function __construct(){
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

    public function automaticEmployeeUnavailableAttendance(){
        $today_date =   Carbon::now()->format('Y-m-d');
        $day    =   Carbon::now();
        $my_user_type   =   ["teacher","staff"];
        //if holiday
        $absCount   =   0;
        if ((Holiday::whereDate('date',$today_date)->exists())||($day->englishDayOfWeek=="Sunday")) {
            $teacher_holiday_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "H",
                'type'          =>  $my_user_type[0]
            ])->first();
            $staff_holiday_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "H",
                'type'          =>  $my_user_type[1]
            ])->first();
            //teacher
            if ($teacher_holiday_status_id) {
                $userAttendanceId    =   $teacher_holiday_status_id->id;
                $allUsersData =   Teacher::where([
                                        'status'    =>  'active',
                                        'deleted_at'    =>  null,
                                    ])->get();
                foreach ($allUsersData as $sinUsr) {
                    if (Login::where([
                        'user_type' =>  $my_user_type[0],
                        'user_id'   =>  $sinUsr->id,
                        'status'    =>  "active"
                    ])->exists()) {
                        if (!TeacherAttendance::where([
                            'attendance_date' => $today_date,
                            'teacher_id' => $sinUsr->id,
                        ])->exists()) {
                            $usr_atten = new TeacherAttendance;
                            $usr_atten->attendance_date = $today_date;
                            $usr_atten->teacher_id = $sinUsr->id;
                            $usr_atten->attendance_status_id = $userAttendanceId;
                            $usr_atten->acc_session_id = MyHelper::currentSessionId();
                            $usr_atten->mark_thr = "system";
                            $usr_atten->save();
                        }
                    }
                }
            }
            //staff
            if ($staff_holiday_status_id) {
                $userAttendanceId    =   $staff_holiday_status_id->id;
                $allUsersData =   DynamicFieldUser::
                                    where([
                                        'user_type'     => $my_user_type[1],
                                        'status'        =>  'active',
                                        'deleted_at'    =>  null,
                                    ])
                                    ->get();
                foreach ($allUsersData as $sinUsr) {
                    if (Login::where([
                        'user_type' =>  $my_user_type[1],
                        'user_id'   =>  $sinUsr->id,
                        'status'    =>  "active"
                    ])->exists()) {
                        if (!StaffAttendance::where([
                            'attendance_date' => $today_date,
                            'staff_id' => $sinUsr->id,
                        ])->exists()) {
                            $usr_atten = new StaffAttendance;
                            $usr_atten->attendance_date = $today_date;
                            $usr_atten->staff_id = $sinUsr->id;
                            $usr_atten->attendance_status_id = $userAttendanceId;
                            $usr_atten->mark_thr             =  "system";
                            $usr_atten->acc_session_id = MyHelper::currentSessionId();
                            $usr_atten->save();
                        }
                    }
                }
            }
        }
        else {
            //absent
            $teacher_absent_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "A",
                'type'          =>  $my_user_type[0]
            ])->first();
            $staff_absent_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "A",
                'type'          =>  $my_user_type[1]
            ])->first();
            //teacher
            if ($teacher_absent_status_id) {
                $userAttendanceId    =   $teacher_absent_status_id->id;
                $allUsersData =   Teacher::where([
                                    'status'    =>  'active',
                                    'deleted_at'    =>  null,
                                ])->get();
                foreach ($allUsersData as $sinUsr) {
                    if (Login::where([
                        'user_type' =>  $my_user_type[0],
                        'user_id'   =>  $sinUsr->id,
                        'status'    =>  "active"
                    ])->exists()) {
                        if (!TeacherAttendance::where([
                            'attendance_date' => $today_date,
                            'teacher_id' => $sinUsr->id,
                        ])->exists()) {
                            $usr_atten = new TeacherAttendance;
                            $usr_atten->attendance_date = $today_date;
                            $usr_atten->teacher_id = $sinUsr->id;
                            $usr_atten->attendance_status_id = $userAttendanceId;
                            $usr_atten->acc_session_id = MyHelper::currentSessionId();
                            $usr_atten->mark_thr = "system";
                            $usr_atten->save();
                            $absCount++;
                        }
                    }
                }
            }
            //staff
            if ($staff_absent_status_id) {
                $userAttendanceId    =   $staff_absent_status_id->id;
                $allUsersData =   DynamicFieldUser::
                                    where([
                                        'user_type' => $my_user_type[1],
                                        'status'    =>  'active',
                                        'deleted_at'    =>  null,
                                    ])
                    ->get();
                foreach ($allUsersData as $sinUsr) {
                    if (Login::where([
                        'user_type' =>  $my_user_type[1],
                        'user_id'   =>  $sinUsr->id,
                        'status'    =>  "active"
                    ])->exists()) {
                        if (!StaffAttendance::where([
                            'attendance_date' => $today_date,
                            'staff_id' => $sinUsr->id,
                        ])->exists()) {
                            $usr_atten = new StaffAttendance;
                            $usr_atten->attendance_date = $today_date;
                            $usr_atten->staff_id = $sinUsr->id;
                            $usr_atten->attendance_status_id = $userAttendanceId;
                            $usr_atten->mark_thr             =  "system";
                            $usr_atten->acc_session_id = MyHelper::currentSessionId();
                            $usr_atten->save();
                            $absCount++;
                        }
                    }
                }
            }
        }
        return "$today_date Absent: $absCount";
        //dd('success');
    }

    public function automaticEmployeeAttendance(){
        $today_date =   Carbon::now()->format('Y-m-d');
        $my_user_type   =   ["teacher","staff"];
        //if not holiday
        if (!Holiday::whereDate('date',$today_date)->exists()) {
            $teacher_present_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "P",
                'type'          =>  $my_user_type[0]
            ])->first();
            $staff_present_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "P",
                'type'          =>  $my_user_type[1]
            ])->first();
            //teacher
            if ($teacher_present_status_id) {
                $userAttendanceId    =   $teacher_present_status_id->id;
                $allUsersInData =   DailyAttendanceUser::
                                    where([
                                        'user_type' => $my_user_type[0],
                                    ])
                                    ->whereDate('in_time', '=', $today_date)
                                    ->get();
                foreach ($allUsersInData as $sinUsr) {
                    if (!TeacherAttendance::where([
                        'attendance_date' => $today_date,
                        'teacher_id'      => $sinUsr->user_type_id,
                    ])->exists()) {
                        $usr_atten = new TeacherAttendance;
                        $usr_atten->attendance_date      =  $today_date;
                        $usr_atten->teacher_id           =  $sinUsr->user_type_id;
                        $usr_atten->attendance_status_id =  $userAttendanceId;
                        $usr_atten->acc_session_id = MyHelper::currentSessionId();
                        $usr_atten->mark_thr = "system";
                        $usr_atten->save();
                    }
                }
            }
            //staff
            if ($staff_present_status_id) {
                $userAttendanceId    =   $teacher_present_status_id->id;
                $allUsersInData =   DailyAttendanceUser::
                                    where([
                                        'user_type' => $my_user_type[1],
                                    ])
                                    ->whereDate('in_time', '=', $today_date)
                                    ->get();
                foreach ($allUsersInData as $sinUsr) {
                    if (!StaffAttendance::where([
                        'attendance_date' => $today_date,
                        'staff_id' => $sinUsr->user_type_id,
                    ])->exists()) {
                        $usr_atten = new StaffAttendance;
                        $usr_atten->attendance_date      =  $today_date;
                        $usr_atten->staff_id             =  $sinUsr->user_type_id;
                        $usr_atten->mark_thr             =  "system";
                        $usr_atten->attendance_status_id =  $userAttendanceId;
                        $usr_atten->save();
                    }
                }
            }
        }
        return "success";
    }

    public function automaticPeriodUnavailableAttendance(){
        //absent & holiday
        $today_date     =   Carbon::now()->format('Y-m-d');
        $session_studs  = DB::table('admitted_students as std')
                        ->join('academic_student_sessions as sessStd', 'std.id', '=', 'sessStd.student_id')
                        ->where([
                            'sessStd.session_id' => $this->currentSessionId,
                            'std.deleted_at'     => null,
                            'sessStd.deleted_at' => null,
                            'std.status'         => "active",
                            'sessStd.status'     => "active",
                            'sessStd.retain'     => null,
                            'sessStd.graduate'   => null,
                        ])
                        ->select('sessStd.student_id','std.section_id')
                        ->get();
        //dd($session_studs);
        $type      =   'absent';
        $type_id   =   null;
        //if holiday
        if (Holiday::whereDate('date',$today_date)->exists()) {
            //holiday
            $type   =   'holiday';
            $student_holiday_status_id  =   AttendanceStatus::where([
                                                'status_code'   =>  "H",
                                                'type'          =>  "student"
                                            ])->first();
            if ($student_holiday_status_id) {
                $type_id    =   $student_holiday_status_id->id;
            }
        }
        else{
            //absent
            $type   =   'absent';
            $student_absent_status_id  =   AttendanceStatus::where([
                                                'status_code'   =>  "A",
                                                'type'          =>  "student"
                                            ])->first();
            if ($student_absent_status_id) {
                $type_id    =   $student_absent_status_id->id;
            }
        }
        if ($type_id<>null){
            foreach ($session_studs as $sinUsr){
                //check if not present
                if (!DailyAttendanceUser::where([
                    'user_type'     =>  "student",
                    'user_type_id'  =>  $sinUsr->student_id,
                ])
                    ->whereDate('in_time','=',$today_date)
                    ->exists()){
                    if (($type=="holiday")||($type=="absent")){
                        if ($sinUsr->section_id<>null) {
                            $todays = DB::table('section_time_tables')
                                        ->join('time_set_periods', 'time_set_periods.id', 'section_time_tables.period_id')
                                        ->join('subjects', 'subjects.id', 'section_time_tables.subject_id')
                                        ->where([
                                            'section_time_tables.section_id' => $sinUsr->section_id,
                                            'section_time_tables.date' => $today_date
                                        ])
                                        ->orderBy('start_time', 'ASC')
                                        ->select(
                                            'subjects.subject_type as subject_type',
                                            'time_set_periods.break',
                                            'section_time_tables.id as day_period_id',
                                            'subjects.id as subject_id'
                                        )
                                        ->get();

                            $elective = ElectiveSubjectsAllocation::where([
                                            'student_id'     => $sinUsr->student_id,
                                            'acc_session_id' => $this->currentSessionId,
                                            'section_id'     => $sinUsr->section_id
                                        ])->get();
                            //dd($todays);

                            foreach ($todays as $today) {
                                //dd('aa');
                                if ($today->break == 0) {
                                    $my_period = false;
                                    if ($today->subject_type == "Elective") {
                                        foreach ($elective as $ele) {
                                            if ($ele->subject_id == $today->subject_id) {
                                                $my_period = true;
                                            }
                                        }
                                    } else {
                                        $my_period = true;
                                    }
                                    if ($my_period) {
                                        if (!StudentAttendance::where([
                                            'day_period_id'     => $today->day_period_id,
                                            'attendance_date'   => $today_date,
                                            'student_id'        => $sinUsr->student_id,
                                            'subject_id'        => $today->subject_id,
                                        ])->exists()) {
                                            $stud_period_atten = new StudentAttendance;
                                            $stud_period_atten->day_period_id        = $today->day_period_id;
                                            $stud_period_atten->attendance_date      = $today_date;
                                            $stud_period_atten->student_id           = $sinUsr->student_id;
                                            $stud_period_atten->attendance_status_id = $type_id;
                                            $stud_period_atten->subject_id           = $today->subject_id;
                                            $stud_period_atten->mark_thr = "system";
                                            $stud_period_atten->save();
                                        }
                                    }
                                }
                            }
                        }
                    }
                    else{}
                }
            }
        }
        return "success";
    }

    public function automaticPeriodAttendance(){
        $today_date =   Carbon::now()->format('Y-m-d');
        //if not holiday
        if (!Holiday::whereDate('date',$today_date)->exists()) {
            $my_user_type   =   "student";
            $student_present_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "P",
                'type'          =>  "student"
            ])->first();
            if ($student_present_status_id) {
                //dd($student_present_status_id->id);
                $studPid    =   $student_present_status_id->id;
                $allUsersInData = DailyAttendanceUser::
                                    where([
                                        'user_type' => $my_user_type,
                                    ])
                                        ->whereDate('in_time', '=', $today_date)
                                        ->get();

                foreach ($allUsersInData as $sinUsr) {
                    $sectionId = AdmittedStudent::where(['id' => $sinUsr->user_type_id])->first();
                    if ($sectionId) {
                        $todays = DB::table('section_time_tables')
                            ->join('time_set_periods', 'time_set_periods.id', 'section_time_tables.period_id')
                            ->join('subjects', 'subjects.id', 'section_time_tables.subject_id')
                            //->join('school_rooms', 'school_rooms.id', 'section_time_tables.room_id')
                            ->where([
                                'section_time_tables.section_id' => $sectionId->section_id,
                                'section_time_tables.date' => $today_date
                            ])
                            ->orderBy('start_time', 'ASC')
                            ->select(
                            /*'section_time_tables.*',
                            'subjects.name as subject',
                            'subjects.id as subject_id',
                            'school_rooms.room_number',
                            'time_set_periods.id as period_id',
                            'time_set_periods.period_name as period_name',
                            'time_set_periods.start_time',
                            'time_set_periods.end_time',*/
                            'subjects.subject_type as subject_type',
                            'time_set_periods.break',
                            'section_time_tables.id as day_period_id',
                            'subjects.id as subject_id'
                            )
                            ->get();

                        $elective = ElectiveSubjectsAllocation::where([
                            'student_id' => $sinUsr->user_type_id,
                            'acc_session_id' => $this->currentSessionId,
                            'section_id' => $sectionId->section_id
                        ])->get();
                        //dd($todays);

                        foreach ($todays as $today) {
                            //dd('aa');
                            if ($today->break == 0) {
                                $my_period = false;
                                if ($today->subject_type == "Elective") {
                                    foreach ($elective as $ele) {
                                        if ($ele->subject_id == $today->subject_id) {
                                            $my_period = true;
                                        }
                                    }
                                } else {
                                    $my_period = true;
                                }
                                if ($my_period) {
                                    if (!StudentAttendance::where([
                                        'day_period_id' => $today->day_period_id,
                                        'attendance_date' => $today_date,
                                        'student_id' => $sinUsr->user_type_id,
                                        'subject_id' => $today->subject_id,
                                    ])->exists()) {
                                        $stud_period_atten = new StudentAttendance;
                                        $stud_period_atten->day_period_id = $today->day_period_id;
                                        $stud_period_atten->attendance_date = $today_date;
                                        $stud_period_atten->student_id = $sinUsr->user_type_id;
                                        $stud_period_atten->attendance_status_id = $studPid;
                                        $stud_period_atten->subject_id = $today->subject_id;
                                        $stud_period_atten->mark_thr = "system";
                                        $stud_period_atten->save();
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return "success";
        //dd('success');
    }

    public function updateUserRfid(Request $request){
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'user_type' => 'required',
            'rfid'      => 'required',
        ]);
        if ($validator->passes()) {
            $user_type      =   $request->user_type;
            $user_type_id   =   $request->user_type_id;
            if ($user_type == "student") {
                $validator_user = Validator::make($request->all(), [
                    'user_type_id' => 'required|exists:admitted_students,id',
                ]);
            } elseif ($user_type == "teacher") {
                $validator_user = Validator::make($request->all(), [
                    'user_type_id' => 'required|exists:teachers,id',
                ]);
            } elseif ($user_type == "staff") {
                $validator_user = Validator::make($request->all(), [
                    'user_type_id' => 'required|exists:dynamic_field_users,id',
                ]);
            } else {
            }
            if ($validator_user->passes()){
                $check  =   MapRFIDUser::where([
                                'RFID'  =>  $request->rfid
                            ])->first();
                if ($check){
                    /*if (($check->user_type==$user_type)&&($check->user_type_id==$user_type_id)){
                        $check->RFID           =   $request->rfid;
                        $check->update();
                        return response()->json([
                            'status'    =>  "success",
                            'message'   =>  "Updated",
                        ]);
                    }
                    else{*/
                        return response()->json([
                            'status'    =>  "error",
                            'message'   =>  "Assigned to other user",
                        ]);
                    /*}*/
                }
                else{
                    $check = MapRFIDUser::where([
                        'user_type'     =>   $user_type,
                        'user_type_id'  =>   $user_type_id
                    ])->first();

                    if ($check) {
                        $check->RFID = $request->rfid;
                        $check->update();
                        return response()->json([
                            'status' => "success",
                            'message' => "Rfid update successful",
                        ]);

                    } else {
                        $saveNewRFID = new MapRFIDUser;
                        $saveNewRFID->RFID = $request->rfid;
                        $saveNewRFID->user_type = $user_type;
                        $saveNewRFID->user_type_id = $user_type_id;
                        $saveNewRFID->save();
                        return response()->json([
                            'status' => "success",
                            'message' => "Rfid assigned successful",
                        ]);
                    }
                }
            }
            else{
                return response()->json([
                    'status'    =>  "error",
                    'message'   =>  "Error",
                    'error'     =>  $validator_user->errors()->all()
                ]);
            }
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'   =>  "Error",
                'error'     =>  $validator->errors()->all()
            ]);
        }
    }

    public function myRfid(Request $request){
//        dd('aa');
        $qs = str_replace('$', '', $_SERVER['QUERY_STRING']); // get rid of the $
        $qs = str_replace('*', '', $qs); // get rid  of the *
        $submissions = explode(',', $qs); // split the subs

        $SID = ""; // store for sid
        $MID = ""; // store for mid

        $all_saved  = 0;
        // loop
        for ($i = 0; $i < count($submissions); $i++) {
            $sections = explode('&', $submissions[$i]);

            if($i == 0) {
                $SID  = $sections[0];
                $MID  = $sections[1];
                $RFID = $sections[2];
                $DOT  = $sections[3];
            } else {
                $RFID = $sections[0];
                $DOT  = $sections[1];
            }
            $string = $DOT;

            $day    = substr($string, 0, 2);
            $month  = substr($string, 2, 2);
            $year   = substr($string, 4, 4);

            $hour   = substr($string, 8, 2);
            $min    = substr($string, 10, 2);
            $sec    = substr($string, 12, 2);

            $result_date = $year.'-'.$month.'-'.$day.' '.$hour.':'.$min.':'.$sec;

            //$result_date  =  date('Y-m-d H:i:s', $DOT);

            $insert  =  DB::table('attend_reports')->insert(
                [
                    'SID'         => $SID,
                    'MID'         => $MID,
                    'RFID'        => $RFID,
                    'result_date' => $result_date,
                    'created_at'  => Carbon::now(),
                    'updated_at'  => Carbon::now(),
                ]
            );
            if($insert){
                $all_saved  =   1;
                /*echo '$RFID=0#';*/
            }
            else{
                //echo 'Values are not registered';
            }
        }
        if ($all_saved==1){
            echo '$RFID=0#';
        }
        else{
            echo 'Values are not registered';
        }
    }

    public function rfidAttendanceIn(){
        //dd("aa");
        //$today_date =   Carbon::now()->format('Y-m-d');
        //if not holiday
        //if (!Holiday::whereDate('date',$today_date)->exists()) {
            //in-time
            $allRFIDAttendanceIn = AttendReport::
                                    where([
                                    'SID'   =>  "99999",
                                    'MID' => '01',
                                    'status'    =>  0
                                ])
//                                    ->whereDate('result_date', '=', $today_date)
                                    ->get(['id','MID','RFID','result_date','status']);
//            dd($allRFIDAttendanceIn);
            foreach ($allRFIDAttendanceIn as $single) {
                $myUserNew = MapRFIDUser::where([
                    'RFID' => $single->RFID,
                    "status" => "active"
                ])->first();
                //dd($myUserNew);
                if ($myUserNew) {
                    //dd($myUserNew);
                    if (!DailyAttendanceUser::
                    where([
                        'user_type' => $myUserNew->user_type,
                        'user_type_id' => $myUserNew->user_type_id,
//                        'in_time'   =>   $single->result_date
                    ])
                        ->whereDate('in_time', '=', Carbon::parse($single->result_date)->format('Y-m-d'))
                        ->exists()) {
                        $insert = new DailyAttendanceUser;
                        $insert->user_type      = $myUserNew->user_type;
                        $insert->user_type_id   = $myUserNew->user_type_id;
                        $insert->in_time        = $single->result_date;
                        $insert->out_time       = null;
                        if ($insert->save()){
                            //dd($insert);
                            $updateAttendReport =   AttendReport::where('id',$single->id)->update(['status'=>1]);
                            if ($insert->user_type=="student"){
                                //holiday,sunday check
                                $std_present_status_id  =   AttendanceStatus::where([
                                    'status_code'   =>  "P",
                                    'type'          => $insert->user_type
                                ])->first();
                                if ($std_present_status_id) {
                                    $userAttendanceId = $std_present_status_id->id;
                                    //day wise start
                                    if (!StudentAttendance::where([
                                        'student_id'      => $insert->user_type_id,
                                    ])
                                        ->whereDate('attendance_date','=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                        ->exists()) {
                                        $stud_period_atten = new StudentAttendance;
                                        $stud_period_atten->attendance_date      = Carbon::parse($single->result_date)->format('Y-m-d');
                                        $stud_period_atten->student_id           = $insert->user_type_id;
                                        $stud_period_atten->attendance_status_id = $userAttendanceId;
                                        $stud_period_atten->in_time              = $single->result_date;
                                        $stud_period_atten->acc_session_id       = MyHelper::currentSessionId();
                                        $stud_period_atten->mark_thr = "rfid";
                                        if ($stud_period_atten->save()){
                                            $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);
                                        }
                                    }
                                    else{
                                        //$updateDailyAttendusers =   DailyAttendanceUser::where('id',$insert->id)->update(['status'=>1]);
                                    }
                                    //day wise end
                                }

                            }
                            elseif ($insert->user_type=="teacher"){
                                $teacher_present_status_id  =   AttendanceStatus::where([
                                    'status_code'   =>  "P",
                                    'type'          => $myUserNew->user_type
                                ])->first();

                                //teacher
                                if ($teacher_present_status_id) {
                                    $userAttendanceId    =   $teacher_present_status_id->id;
                                    if (!TeacherAttendance::where([
                                        'teacher_id'      => $myUserNew->user_type_id,
                                    ])
                                        ->whereDate('attendance_date','=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                        ->exists()) {
                                        $usr_atten = new TeacherAttendance;
                                        $usr_atten->attendance_date      =  Carbon::parse($single->result_date)->format('Y-m-d');
                                        $usr_atten->teacher_id           =  $myUserNew->user_type_id;
                                        $usr_atten->attendance_status_id =  $userAttendanceId;
                                        $usr_atten->in_time              = $single->result_date;
                                        $usr_atten->acc_session_id       = MyHelper::currentSessionId();
                                        $usr_atten->mark_thr = "rfid";
                                        if ($usr_atten->save()){
                                            $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);
                                        }
                                    }
                                }
                            }
                            elseif($insert->user_type=="staff"){
                                $staff_present_status_id  =   AttendanceStatus::where([
                                    'status_code'   =>  "P",
                                    'type'          =>  $myUserNew->user_type
                                ])->first();
                                if ($staff_present_status_id) {
                                    $userAttendanceId    =   $staff_present_status_id->id;
                                    if (!StaffAttendance::where([
                                        'staff_id'        => $myUserNew->user_type_id,
                                    ])
                                        ->whereDate('attendance_date','=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                        ->exists()) {
                                        $usr_atten = new StaffAttendance;
                                        $usr_atten->attendance_date      =  $single->result_date;
                                        $usr_atten->staff_id             =  $myUserNew->user_type_id;
                                        $usr_atten->attendance_status_id =  $userAttendanceId;
                                        $usr_atten->in_time              =  $single->result_date;
                                        $usr_atten->mark_thr             =  "rfid";
                                        $usr_atten->acc_session_id       =  MyHelper::currentSessionId();
                                        if ($usr_atten->save()){
                                            $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);
                                        }
                                    }
                                }
                            }
                            else{}
                            /*$my_user_type   =   $myUserNew->user_type;
                            if ($my_user_type=="student"){
                                //sent sms to parent
                                $stud   =   AdmittedStudent::findOrFail($myUserNew->user_type_id,['parent_id']);
                                if ($stud){
                                    $parent =  ParentGuardian::findOrFail($stud->parent_id);
                                    if ($parent) {
                                        if ($parent->mobile<>null) {
                                            $result = "In time for " . MyHelper::getUserDetail('student', $myUserNew->user_type_id) . " is: " . $single->result_date;
                                            $details['toSMS'] = $parent->mobile;
                                            $details['body'] = $result;
                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                            $insert->notify =   1;
                                            $insert->update();
                                        }
                                    }
                                }
                            }*/
                        }
                    }
                    else{
                        //duplicate punch for same card
                        $updateAttendReport =   AttendReport::where('id',$single->id)->update(['status'=>2]);
                    }
                }
                else{
                    //rfid not assigned to anyone
                    $updateAttendReport =   AttendReport::where('id',$single->id)->update(['status'=>10]);
                }
            }
        //}
        print Carbon::now() .": success \n";
//        return "success";
    }

    public function biometricAttendanceInOut(){
        $check_institute_code   =   OrganizationSettings::where('key','inst_short_code')->first();
        $inst_name  =   "the";
        if ($check_institute_code) {
            $inst_name = $check_institute_code->value;
        }
            $allRFIDAttendanceIn = AttendReport::
                                    where([
                                    'SID'   =>  "99999",
                                    'MID'   => '99',
                                    'status' =>  0
                                ])
//                                    ->whereDate('result_date', '=', $today_date)
                                    ->get(['id','MID','RFID','result_date','status','created_at']);
//            dd($allRFIDAttendanceIn);
        foreach ($allRFIDAttendanceIn as $single) {
            $rfid   =   $single->RFID;
//            dd($rfid);
//            dd(strlen($single->RFID));
            $len    =   strlen($single->RFID);
            if ($len==1){
                $rfid   =   "000".$rfid;
            }
            elseif ($len==2){
                $rfid   =   "00".$rfid;
            }
            elseif ($len==3){
                $rfid   =   "0".$rfid;
            }
            else{

            }

            $myUserNew = MapRFIDUser::where([
                "status" => "active"
            ])
                ->where('RFID',$rfid)
                ->orWhere('RFID_2',$rfid)
                ->first();
//                dd($myUserNew);
            if ($myUserNew) {
                if ($myUserNew->user_type == "student"){
                    $day = strtolower(Carbon::parse($single->result_date)->format('l'));
                    $admitted_student = AdmittedStudent::findOrFail($myUserNew->user_type_id, ['parent_id', 'id','section_id']);
                    $section = Section::findOrFail($admitted_student->section_id, ['classid']);
                    $timing = InstituteTiming::where([
                        'type' => "class",
                        'type_id' => $section->classid,
                        'day' => $day,
                        'acc_session_id' => MyHelper::currentSessionId(),
                    ])->first();
                    if ($timing) {
                        if ($timing->attendance_type=="biometric"){
                            //dd($myUserNew);
                            if (!DailyAttendanceUser::
                            where([
                                'user_type' => $myUserNew->user_type,
                                'user_type_id' => $myUserNew->user_type_id,
                            ])
                                ->whereDate('in_time', '=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                ->exists()) {
                                $insert = new DailyAttendanceUser;
                                $insert->user_type = $myUserNew->user_type;
                                $insert->user_type_id = $myUserNew->user_type_id;
                                $insert->in_time = $single->result_date;
                                $insert->out_time = null;
                                if ($insert->save()) {
                                    //dd($insert);
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                    if ($insert->user_type == "student") {
                                        //holiday,sunday check
                                        $std_present_status_id = AttendanceStatus::where([
                                            'status_code' => "P",
                                            'type' => $insert->user_type
                                        ])->first();
                                        if ($std_present_status_id) {
                                            $userAttendanceId = $std_present_status_id->id;
                                            //day wise start
                                            if (!StudentAttendance::where([
                                                'student_id' => $insert->user_type_id,
                                            ])
                                                ->whereDate('attendance_date', '=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                                ->exists()) {
                                                $stud_period_atten = new StudentAttendance;
                                                $stud_period_atten->attendance_date = Carbon::parse($single->result_date)->format('Y-m-d');
                                                $stud_period_atten->student_id = $insert->user_type_id;
                                                $stud_period_atten->attendance_status_id = $userAttendanceId;
                                                $stud_period_atten->in_time = $single->result_date;
                                                $stud_period_atten->acc_session_id = MyHelper::currentSessionId();
                                                $stud_period_atten->mark_thr = "biometric";
                                                if ($stud_period_atten->save()) {
                                                    $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);
                                                    $time = Carbon::parse($single->result_date)->format("d-m-Y g:i A");
                                                    $msg="Your Son/Daughter has checked in at $inst_name at $time and his/her attendance is recorded for the day by the class teacher, by INFOTUTE.";
//                                                    $msg="Your Son/Daughter has checked in at $inst_name on $time and his/her attendance is recorded for the day by the class teacher, by INFOTUTE.";
                                                    $details['body'] = $msg;
                                                    $details['toSMS'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "phone");
                                                    if ($timing->push==1) {
                                                        //push start
                                                        if ($details['toSMS'] <> null) {
                                                            $newSMS = new SentSMS;
                                                            $newSMS->sms_from_id = 9;
                                                            $newSMS->sms_from = "Administrator";
                                                            $newSMS->sms_to = $details['toSMS'];
                                                            $newSMS->type = "push";
                                                            $newSMS->message = $msg;
                                                            $sent_to_login_id = Login::where([
                                                                'user_id' => $admitted_student->id,
                                                                'user_type' => "student",
                                                            ])->first(['id']);
//                dd($admitted_student);
                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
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
                                                        }
                                                        //push end
                                                    }
                                                    if ($timing->sms==1){
                                                        if ($details['toSMS'] <> null) {
                                                            $checkSMSSetting   =    SMSSettings::first();
                                                            if ($checkSMSSetting){
//                                                                if ($checkSMSSetting->status == 1) {
                                                                    if ($checkSMSSetting->total_sms>0) {
                                                                        $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                        $checkSMSSetting->update();
                                                                        $newSMS = new SentSMS;
                                                                        $newSMS->sms_from_id = 9;
                                                                        $newSMS->sms_from = "Administrator";
                                                                        $newSMS->sms_to = $details['toSMS'];
                                                                        $newSMS->type = "custom_sms";
                                                                        $newSMS->message = $msg;
                                                                        $sent_to_login_id = Login::where([
                                                                            'user_id' => $admitted_student->id,
                                                                            'user_type' => "student",
                                                                        ])->first(['id']);
                                                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                        $newSMS->save();
                                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                    }
//                                                                }
                                                            }

                                                        }
                                                    }

                                                }
                                            } else {
                                                //$updateDailyAttendusers =   DailyAttendanceUser::where('id',$insert->id)->update(['status'=>1]);
                                            }
                                            //day wise end
                                        }

                                    }
                                }
                            } else {
                                //duplicate punch for same card
                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                            }
                        }
                        else {
                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 5]);
                        }
                    }
                    else {
                        //timing not assigned
                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                    }
                }
                elseif ($myUserNew->user_type == "teacher"){
                    $day = strtolower(Carbon::parse($single->created_at)->format('l'));
                    $check_user_category    =   Teacher::findOrFail($myUserNew->user_type_id,['user_type_id']);
                    $timing = InstituteTiming::where([
                        'type' => "category",
                        'type_id' => $check_user_category->user_type_id,
                        'day' => $day,
                        'acc_session_id' => MyHelper::currentSessionId(),
                    ])->first();
                    if ($timing) {
                        if ($timing->attendance_type=="biometric"){
                            //dd($myUserNew);
                            if (!DailyAttendanceUser::
                            where([
                                'user_type' => $myUserNew->user_type,
                                'user_type_id' => $myUserNew->user_type_id,
                            ])
                                ->whereDate('in_time', '=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                ->exists()) {
                                $insert = new DailyAttendanceUser;
                                $insert->user_type = $myUserNew->user_type;
                                $insert->user_type_id = $myUserNew->user_type_id;
                                $insert->in_time = $single->result_date;
                                $insert->out_time = null;
                                if ($insert->save()) {
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                    if ($insert->user_type == "teacher") {
                                        $teacher_present_status_id = AttendanceStatus::where([
                                            'status_code' => "P",
                                            'type' => $myUserNew->user_type
                                        ])->first();
                                        //teacher
                                        if ($teacher_present_status_id) {
                                            $userAttendanceId = $teacher_present_status_id->id;
                                            if (!TeacherAttendance::where([
                                                'teacher_id' => $myUserNew->user_type_id,
                                            ])
                                                /*->whereDate('attendance_date', '=', Carbon::parse($single->result_date)->format('Y-m-d'))*/
                                                ->whereDate('attendance_date', '=', Carbon::parse($single->created_at)->format('Y-m-d'))
                                                ->exists()) {
                                                $usr_atten = new TeacherAttendance;
                                                $usr_atten->attendance_date = Carbon::parse($single->created_at)->format('Y-m-d');
                                                $usr_atten->teacher_id = $myUserNew->user_type_id;
                                                $usr_atten->attendance_status_id = $userAttendanceId;
                                           //     $usr_atten->in_time = $single->result_date;
                                                $usr_atten->in_time = $single->created_at;
                                                $usr_atten->acc_session_id = MyHelper::currentSessionId();
                                                $usr_atten->mark_thr = "biometric";
                                                if ($usr_atten->save()) {
                                                    //                                            dd($usr_atten);
                                                    $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);

                                                    $date = Carbon::parse($single->result_date)->format("d/m/Y");
                                                    $time = Carbon::parse($single->result_date)->format("g:i A");
                                                    $msg = "You have Checked in at $inst_name on $date at $time and your attendance is marked by the school/ by INFOTUTE.";
                                                    $details['body'] = $msg;
                                                    $details['toSMS'] = MyHelper::getUserContactDetail($myUserNew->user_type, $myUserNew->user_type_id, "phone");
                                                    if ($timing->push==1) {
                                                        //push start
                                                        if ($details['toSMS'] <> null) {
                                                            $newSMS = new SentSMS;
                                                            $newSMS->sms_from_id = 9;
                                                            $newSMS->sms_from = "Administrator";
                                                            $newSMS->sms_to = $details['toSMS'];
                                                            $newSMS->type = "push";
                                                            $newSMS->message = $msg;
                                                            $sent_to_login_id = Login::where([
                                                                'user_id' => $myUserNew->user_type_id,
                                                                'user_type' => $insert->user_type,
                                                            ])->first(['id']);
                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                            $newSMS->save();
                                                            $login = Login::where([
                                                                'user_type' => $insert->user_type,
                                                                "user_id" => $myUserNew->user_type_id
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
                                                        }
                                                        //push end
                                                    }
                                                    if ($timing->sms==1) {
                                                        if ($details['toSMS'] <> null) {
                                                            $checkSMSSetting   =    SMSSettings::first();
                                                            if ($checkSMSSetting){
//                                                                if ($checkSMSSetting->status == 1) {
                                                                    if ($checkSMSSetting->total_sms>0) {
                                                                        $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                        $checkSMSSetting->update();
                                                                        $newSMS = new SentSMS;
                                                                        $newSMS->sms_from_id = 9;
                                                                        $newSMS->sms_from = "Administrator";
                                                                        $newSMS->sms_to = $details['toSMS'];
                                                                        $newSMS->type = "custom_sms";
                                                                        $newSMS->message = $msg;
                                                                        $sent_to_login_id = Login::where([
                                                                            'user_id' => $myUserNew->user_type_id,
                                                                            'user_type' => $insert->user_type,
                                                                        ])->first(['id']);
                                                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                        $newSMS->save();
                                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                    }
//                                                                }
                                                            }

                                                        }
                                                    }


                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            else {
                                //if greater then early leave mark out
                                $checkExist = DailyAttendanceUser::
                                    where([
                                    'user_type' => $myUserNew->user_type,
                                    'user_type_id' => $myUserNew->user_type_id,
                                ])
                                    ->whereDate('in_time', '=', Carbon::parse($single->result_date))
                                    ->first();
                                if ($checkExist){
                                    if ($timing) {
                                        if ($timing->attendance_type=="biometric") {
//                                dd('if');
                                            $out_time = Carbon::parse($timing->out_time)->toTimeString();
                                            $early_leave = Carbon::parse($timing->early_leave)->toTimeString();
                                            $my_out_time = Carbon::parse($single->result_date)->toTimeString();
                                            if ($my_out_time >= $early_leave) {
                                                if ($checkExist->out_time == null) {
                                                    //dd('greater than grace');
                                                    $checkExist->out_time = $single->created_at;
                                                    if ($checkExist->update()) {
                                                        if ($myUserNew->user_type == "teacher") {
                                                            $user_status_id = AttendanceStatus::where([
                                                                'status_code' => "P",
                                                                'type' => $myUserNew->user_type
                                                            ])->first();
                                                            if ($user_status_id) {
                                                                $userAttendanceId = $user_status_id->id;
                                                                //day wise start
                                                                $checkInAttendance = TeacherAttendance::where([
                                                                    'teacher_id' => $myUserNew->user_type_id,
                                                                ])
                                                                    ->whereDate('attendance_date', '=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                                                    ->first();
                                                                if ($checkInAttendance) {
                                                                    //exists in time
                                                                    $checkInAttendance->out_time = $single->result_date;
                                                                    if ($checkInAttendance->update()) {
                                                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                                                        $date = Carbon::parse($single->result_date)->format("d/m/Y");
                                                                        $time = Carbon::parse($single->result_date)->format("g:i A");
                                                                        $msg = "You have Checked out from $inst_name on $date at $time and your attendance is marked by the school/ by INFOTUTE.";
                                                                        $details['body'] = $msg;
                                                                        $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $checkInAttendance->teacher_id, "phone");
                                                                        if (Carbon::now()->format('d/m/Y')==$date) {
                                                                            if ($timing->push_out == 1) {
                                                                                //push start
                                                                                if ($details['toSMS'] <> null) {
                                                                                    $newSMS = new SentSMS;
                                                                                    $newSMS->sms_from_id = 9;
                                                                                    $newSMS->sms_from = "Administrator";
                                                                                    $newSMS->sms_to = $details['toSMS'];
                                                                                    $newSMS->type = "push";
                                                                                    $newSMS->message = $msg;
                                                                                    $sent_to_login_id = Login::where([
                                                                                        'user_id' => $checkInAttendance->teacher_id,
                                                                                        'user_type' => "teacher",
                                                                                    ])->first(['id']);
//                dd($admitted_student);
                                                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                                    $newSMS->save();
                                                                                    $login = Login::where([
                                                                                        'user_id' => $checkInAttendance->teacher_id,
                                                                                        'user_type' => "teacher",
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
                                                                                }
                                                                                //push end
                                                                            }
                                                                            if ($timing->sms_out == 1) {
                                                                                if ($details['toSMS'] <> null) {
                                                                                    $checkSMSSetting = SMSSettings::first();
                                                                                    if ($checkSMSSetting) {
//                                                                                    if ($checkSMSSetting->status == 1) {
                                                                                        if ($checkSMSSetting->total_sms > 0) {
                                                                                            $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                                            $checkSMSSetting->update();
                                                                                            $newSMS = new SentSMS;
                                                                                            $newSMS->sms_from_id = 9;
                                                                                            $newSMS->sms_from = "Administrator";
                                                                                            $newSMS->sms_to = $details['toSMS'];
                                                                                            $newSMS->type = "custom_sms";
                                                                                            $newSMS->message = $msg;
                                                                                            $sent_to_login_id = Login::where([
                                                                                                'user_id' => $checkInAttendance->teacher_id,
                                                                                                'user_type' => "teacher",
                                                                                            ])->first(['id']);
//                dd($admitted_student);
                                                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                                            $newSMS->save();
                                                                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                                        }
//                                                                                    }
                                                                                    }

                                                                                }
                                                                            }
                                                                        }


                                                                    }
                                                                } else {
                                                                    //no in time
                                                                    //$updateDailyAttendusers =   DailyAttendanceUser::where('id',$insert->id)->update(['status'=>1]);
                                                                }
                                                                //day wise end
                                                            }
                                                        }
                                                    }
                                                } else {
                                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                                }

                                            } else {
                                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 7]);
                                            }
                                            //dd($out_time,$out_time_grace,$my_out_time);
                                        }
                                        else{
                                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 6]);
                                        }
                                    } else {
                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                                    }
                                }

                            }
                        }
                        else {
                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 5]);
                        }

                    }
                    else {
                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                    }
                }
                elseif ($myUserNew->user_type == "staff"){
                    $check_user_category    =   DynamicFieldUser::findOrFail($myUserNew->user_type_id,['user_type_id']);
                    $day = strtolower(Carbon::parse($single->result_date)->format('l'));
                    $timing = InstituteTiming::where([
                        'type' => "category",
                        'type_id' => $check_user_category->user_type_id,
                        'day' => $day,
                        'acc_session_id' => MyHelper::currentSessionId(),
                    ])->first();
                    if ($timing) {
                        if ($timing->attendance_type=="biometric"){
//dd($myUserNew);
                            if (!DailyAttendanceUser::
                            where([
                                'user_type' => $myUserNew->user_type,
                                'user_type_id' => $myUserNew->user_type_id,
                            ])
                                ->whereDate('in_time', '=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                ->exists()) {
                                $insert = new DailyAttendanceUser;
                                $insert->user_type = $myUserNew->user_type;
                                $insert->user_type_id = $myUserNew->user_type_id;
                                $insert->in_time = $single->result_date;
                                $insert->out_time = null;
                                if ($insert->save()) {
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                    if ($insert->user_type == "staff") {
                                        $staff_present_status_id = AttendanceStatus::where([
                                            'status_code' => "P",
                                            'type' => $myUserNew->user_type
                                        ])->first();
                                        if ($staff_present_status_id) {
                                            $userAttendanceId = $staff_present_status_id->id;
                                            if (!StaffAttendance::where([
                                                'staff_id' => $myUserNew->user_type_id,
                                            ])
                                                /*->whereDate('attendance_date', '=', Carbon::parse($single->result_date)->format('Y-m-d'))*/
                                                ->whereDate('attendance_date', '=', Carbon::parse($single->created_at)->format('Y-m-d'))
                                                ->exists()) {
                                                $usr_atten = new StaffAttendance;
                                                $usr_atten->attendance_date = $single->created_at;
                                                $usr_atten->staff_id = $myUserNew->user_type_id;
                                                $usr_atten->attendance_status_id = $userAttendanceId;
                                               // $usr_atten->in_time = $single->result_date;
                                                $usr_atten->in_time = $single->created_at;
                                                $usr_atten->mark_thr             =  "biometric";
                                                $usr_atten->acc_session_id = MyHelper::currentSessionId();
                                                if ($usr_atten->save()) {
                                                    $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);
                                                    $date = Carbon::parse($single->result_date)->format("d/m/Y");
                                                    $time = Carbon::parse($single->result_date)->format("g:i A");
                                                    $msg = "You have Checked in at $inst_name on $date at $time and your attendance is marked by the school/ by INFOTUTE.";
                                                    $details['body'] = $msg;
                                                    $details['toSMS'] = MyHelper::getUserContactDetail($myUserNew->user_type, $myUserNew->user_type_id, "phone");
                                                    if (Carbon::now()->format('d/m/Y')==$date) {
                                                        if ($timing->push == 1) {
                                                            //push start
                                                            if ($details['toSMS'] <> null) {
                                                                $newSMS = new SentSMS;
                                                                $newSMS->sms_from_id = 9;
                                                                $newSMS->sms_from = "Administrator";
                                                                $newSMS->sms_to = $details['toSMS'];
                                                                $newSMS->type = "push";
                                                                $newSMS->message = $msg;
                                                                $sent_to_login_id = Login::where([
                                                                    'user_id' => $myUserNew->user_type_id,
                                                                    'user_type' => $insert->user_type,
                                                                ])->first(['id']);
                                                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                $newSMS->save();
                                                                $login = Login::where([
                                                                    'user_type' => $insert->user_type,
                                                                    "user_id" => $myUserNew->user_type_id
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
                                                            }
                                                            //push end
                                                        }
                                                        if ($timing->sms == 1) {
                                                            //sms start
                                                            if ($details['toSMS'] <> null) {
                                                                $checkSMSSetting = SMSSettings::first();
                                                                if ($checkSMSSetting) {
//                                                                if ($checkSMSSetting->status == 1) {
                                                                    if ($checkSMSSetting->total_sms > 0) {
                                                                        $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                        $checkSMSSetting->update();
                                                                        $newSMS = new SentSMS;
                                                                        $newSMS->sms_from_id = 9;
                                                                        $newSMS->sms_from = "Administrator";
                                                                        $newSMS->sms_to = $details['toSMS'];
                                                                        $newSMS->type = "custom_sms";
                                                                        $newSMS->message = $msg;
                                                                        $sent_to_login_id = Login::where([
                                                                            'user_id' => $myUserNew->user_type_id,
                                                                            'user_type' => $insert->user_type,
                                                                        ])->first(['id']);
                                                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                        $newSMS->save();
                                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                    }
                                                                    //}
                                                                }

                                                            }
                                                            //sms end
                                                        }
                                                    }

                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            else {
                                //if greater then early leave mark out
                                $checkExist = DailyAttendanceUser::
                                    where([
                                        'user_type' => $myUserNew->user_type,
                                        'user_type_id' => $myUserNew->user_type_id,
                                    ])
                                    ->whereDate('in_time', '=', Carbon::parse($single->result_date))
                                    ->first();
                                if ($checkExist){
                                    if ($timing) {
                                        if ($timing->attendance_type=="biometric") {
                                            $out_time = Carbon::parse($timing->out_time)->toTimeString();
                                            $early_leave = Carbon::parse($timing->early_leave)->toTimeString();
                                            $my_out_time = Carbon::parse($single->result_date)->toTimeString();
                                            if ($my_out_time >= $early_leave) {
                                                if ($checkExist->out_time == null) {
                                                    //dd('greater than grace');
                                                    $checkExist->out_time = $single->result_date;
                                                    if ($checkExist->update()) {
                                                        if ($myUserNew->user_type == "staff") {
                                                            $user_status_id = AttendanceStatus::where([
                                                                'status_code' => "P",
                                                                'type' => $myUserNew->user_type
                                                            ])->first();
                                                            if ($user_status_id) {
                                                                $userAttendanceId = $user_status_id->id;
                                                                //day wise start
                                                                $checkInAttendance = StaffAttendance::where([
                                                                    'staff_id' => $myUserNew->user_type_id,
                                                                ])
                                                                    ->whereDate('attendance_date', '=', Carbon::parse($single->result_date)->format('Y-m-d'))
                                                                    ->first();
                                                                if ($checkInAttendance) {
                                                                    //exists in time
                                                                    $checkInAttendance->out_time = $single->result_date;
                                                                    if ($checkInAttendance->update()) {
                                                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                                                        $date = Carbon::parse($single->result_date)->format("d/m/Y");
                                                                        $time = Carbon::parse($single->result_date)->format("g:i A");
                                                                        $msg = "You have Checked out from $inst_name on $date at $time and your attendance is marked by the school/ by INFOTUTE.";
                                                                        $details['body'] = $msg;
                                                                        $details['toSMS'] = MyHelper::getUserContactDetail("staff", $checkInAttendance->staff_id, "phone");
                                                                        if ($timing->push_out==1){
                                                                            //push start
                                                                            if ($details['toSMS'] <> null) {
                                                                                $newSMS = new SentSMS;
                                                                                $newSMS->sms_from_id = 9;
                                                                                $newSMS->sms_from = "Administrator";
                                                                                $newSMS->sms_to = $details['toSMS'];
                                                                                $newSMS->type = "push";
                                                                                $newSMS->message = $msg;
                                                                                $sent_to_login_id = Login::where([
                                                                                    'user_id' => $checkInAttendance->staff_id,
                                                                                    'user_type' => "staff",
                                                                                ])->first(['id']);
//                dd($admitted_student);
                                                                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                                $newSMS->save();
                                                                                $login = Login::where([
                                                                                    'user_type' => "staff",
                                                                                    "user_id" => $checkInAttendance->staff_id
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
                                                                            }
                                                                            //push end
                                                                        }
                                                                        if ($timing->push_out==1){
                                                                            if ($details['toSMS'] <> null) {
                                                                                $checkSMSSetting   =    SMSSettings::first();
                                                                                if ($checkSMSSetting){
//                                                                                    if ($checkSMSSetting->status == 1) {
                                                                                        if ($checkSMSSetting->total_sms>0) {
                                                                                            $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                                            $checkSMSSetting->update();
                                                                                            $newSMS = new SentSMS;
                                                                                            $newSMS->sms_from_id = 9;
                                                                                            $newSMS->sms_from = "Administrator";
                                                                                            $newSMS->sms_to = $details['toSMS'];
                                                                                            $newSMS->type = "custom_sms";
                                                                                            $newSMS->message = $msg;
                                                                                            $sent_to_login_id = Login::where([
                                                                                                'user_id' => $checkInAttendance->staff_id,
                                                                                                'user_type' => "staff",
                                                                                            ])->first(['id']);
                                                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                                            $newSMS->save();
                                                                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                                        }
                                                                                    //}
                                                                                }

                                                                            }
                                                                        }


                                                                    }
                                                                } else {
                                                                    //no in time
                                                                    //$updateDailyAttendusers =   DailyAttendanceUser::where('id',$insert->id)->update(['status'=>1]);
                                                                }
                                                                //day wise end
                                                            }
                                                        }
                                                    }
                                                } else {
                                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                                }
                                            } else {
                                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 7]);
                                            }
                                            //dd($out_time,$out_time_grace,$my_out_time);
                                        }
                                        else{
                                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 6]);
                                        }
                                    } else {
                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                                    }
                                }

                            }
                        }
                        else {
                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 5]);
                        }
                    }
                    else {
                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                    }
                }


            } else {
                //biometric not assigned to anyone
                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 4]);
            }
        }
        print Carbon::now() .": success \n";
//        return "success";
    }

    public function rfidAttendanceControllerIn(){
        $check_institute_code   =   OrganizationSettings::where('key','inst_short_code')->first();
        $inst_name  =   "the";
        if ($check_institute_code) {
            $inst_name = $check_institute_code->value;
        }
        $allRfidControl =   RfidControl::all(['controller','antenna_one','antenna_oneB','antenna_two','antenna_twoB','antenna_three','antenna_threeB','antenna_four','antenna_fourB','setting']);
//        dd($allRfidControl);

        foreach ($allRfidControl as $control) {
            $checkDate  =   $control->setting;
//            dd($control);
            $inAntenna  =   [];
            if ($control->antenna_one=="in"||$control->antenna_oneB=="in"){
                $inAntenna[]    =   '1';
            }
            if ($control->antenna_two=="in"||$control->antenna_twoB=="in"){
                $inAntenna[]    =   '2';
            }
            if ($control->antenna_three=="in"||$control->antenna_threeB=="in"){
                $inAntenna[]    =   '3';
            }
            if ($control->antenna_four=="in"||$control->antenna_fourB=="in"){
                $inAntenna[]    =   '4';
            }
//            dd($inAntenna);

            $allRFIDAttendanceIn = AttendReport::
                where([
                'SID' => $control->controller,
                'status' => 0
            ])
                ->whereIn('MID',$inAntenna)
//                                    ->whereDate('created_at', '=', $today_date)
                ->get(['id', 'MID', 'RFID', 'result_date', 'status','created_at']);
//            dd($allRFIDAttendanceIn);
            foreach ($allRFIDAttendanceIn as $single) {
                if ($checkDate=="save"){
                    $formatDate =   Carbon::parse($single->created_at)->format('Y-m-d');
                    $unFormatDate =   Carbon::parse($single->created_at);
                }
                elseif ($checkDate=="punch"){
                    $formatDate =   Carbon::parse($single->result_date)->format('Y-m-d');
                    $unFormatDate =   Carbon::parse($single->result_date);
                }
                else{

                }

                $myUserNew = MapRFIDUser::where([
                    "status" => "active"
                ])
                    ->where('RFID',$single->RFID)
                    ->orWhere('RFID_2',$single->RFID)
                    ->first();
//                dd($myUserNew);
                if ($myUserNew) {
                    if ($myUserNew->user_type == "student"){
                        $day = strtolower($unFormatDate->format('l'));
                        $admitted_student = AdmittedStudent::findOrFail($myUserNew->user_type_id, ['parent_id', 'id','section_id']);
                        $section = Section::findOrFail($admitted_student->section_id, ['classid']);
                        $timing = InstituteTiming::where([
                            'type' => "class",
                            'type_id' => $section->classid,
                            'day' => $day,
                            'acc_session_id' => MyHelper::currentSessionId(),
                        ])->first();
                        if ($timing) {
                            if ($timing->attendance_type=="rfid"){
                                //dd($myUserNew);
                                if (!DailyAttendanceUser::
                                where([
                                    'user_type' => $myUserNew->user_type,
                                    'user_type_id' => $myUserNew->user_type_id,
                                ])
                                    ->whereDate('in_time', '=', $formatDate)
                                    ->exists()) {
                                    $insert = new DailyAttendanceUser;
                                    $insert->user_type = $myUserNew->user_type;
                                    $insert->user_type_id = $myUserNew->user_type_id;
                                    $insert->in_time = $unFormatDate;
                                    $insert->out_time = null;
                                    if ($insert->save()) {
                                        //dd($insert);
                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                        if ($insert->user_type == "student") {
                                            //holiday,sunday check
                                            $std_present_status_id = AttendanceStatus::where([
                                                'status_code' => "P",
                                                'type' => $insert->user_type
                                            ])->first();
                                            if ($std_present_status_id) {
                                                $userAttendanceId = $std_present_status_id->id;
                                                //day wise start
                                                if (!StudentAttendance::where([
                                                    'student_id' => $insert->user_type_id,
                                                ])
                                                    ->whereDate('attendance_date', '=', $formatDate)
                                                    ->exists()) {
                                                    $stud_period_atten = new StudentAttendance;
                                                    $stud_period_atten->attendance_date = $formatDate;
                                                    $stud_period_atten->student_id = $insert->user_type_id;
                                                    $stud_period_atten->attendance_status_id = $userAttendanceId;
                                                    $stud_period_atten->in_time = $unFormatDate;
                                                    $stud_period_atten->mark_thr = "rfid";
                                                    $stud_period_atten->acc_session_id = MyHelper::currentSessionId();
                                                    if ($stud_period_atten->save()) {
                                                        $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);
                                                        $time = $unFormatDate->format("d-m-Y g:i A");
                                                        $msg="Your Son/Daughter has checked in at $inst_name at $time and his/her attendance is recorded for the day by the class teacher, by INFOTUTE.";
//                                                        $msg="Your Son/Daughter has checked in $inst_name on $time and his/her attendance is recorded for the day by the class teacher, by INFOTUTE.";
                                                        $details['body'] = $msg;
                                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "phone");
//                                                        dd($details);
                                                        if (Carbon::now()->format('Y-m-d')==$formatDate) {
                                                            if ($timing->push == 1) {
                                                                //push start
                                                                if ($details['toSMS'] <> null) {
                                                                    $login = Login::where([
                                                                        'user_type' => "parent",
                                                                        "user_id" => $admitted_student->parent_id
                                                                    ])->first(['id']);
                                                                    if (!SentSMS::where([
                                                                        'sms_to_id' =>  $login->id,
                                                                        'message'   =>  $msg,
                                                                        'type' => "push",
                                                                    ])->exists()) {
                                                                        $newSMS = new SentSMS;
                                                                        $newSMS->sms_from_id = 9;
                                                                        $newSMS->sms_from = "Administrator";
                                                                        $newSMS->sms_to = $details['toSMS'];
                                                                        $newSMS->type = "push";
                                                                        $newSMS->message = $msg;
                                                                        $sent_to_login_id = Login::where([
                                                                            'user_id' => $admitted_student->id,
                                                                            'user_type' => "student",
                                                                        ])->first(['id']);
//                dd($admitted_student);

                                                                        $newSMS->sms_to_id = $login->id;
                                                                        $newSMS->save();
//                                                                $newSMS->sms_to_id = $sent_to_login_id->id;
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
                                                                    }
                                                                }
                                                                //push end
                                                            }
                                                            if ($timing->sms == 1) {
                                                                if ($details['toSMS'] <> null) {
                                                                    $login = Login::where([
                                                                        'user_type' => "parent",
                                                                        "user_id" => $admitted_student->parent_id
                                                                    ])->first(['id']);
                                                                    if (!SentSMS::where([
                                                                        'sms_to_id' =>  $login->id,
                                                                        'message'   =>  $msg,
                                                                        'type' => "custom_sms",
                                                                    ])->exists()) {
                                                                        $checkSMSSetting = SMSSettings::first();
                                                                        if ($checkSMSSetting) {
//                                                                    if ($checkSMSSetting->status == 1) {
                                                                            if ($checkSMSSetting->total_sms > 0) {
                                                                                $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                                $checkSMSSetting->update();
                                                                                $newSMS = new SentSMS;
                                                                                $newSMS->sms_from_id = 9;
                                                                                $newSMS->sms_from = "Administrator";
                                                                                $newSMS->sms_to = $details['toSMS'];
                                                                                $newSMS->type = "custom_sms";
                                                                                $newSMS->sub_module = "custom_sms2";
                                                                                $newSMS->message = $msg;
                                                                                $sent_to_login_id = Login::where([
                                                                                    'user_id' => $admitted_student->id,
                                                                                    'user_type' => "student",
                                                                                ])->first(['id']);

//                                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                                $newSMS->sms_to_id = $login->id;
                                                                                $newSMS->save();
                                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                            }
//                                                                    }
                                                                        }
                                                                    }



                                                                }
                                                            }
                                                        }

                                                    }
                                                } else {
                                                    //$updateDailyAttendusers =   DailyAttendanceUser::where('id',$insert->id)->update(['status'=>1]);
                                                }
                                                //day wise end
                                            }

                                        }
                                    }
                                } else {
                                    //duplicate punch for same card
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                }
                            }
                            else {
                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 6]);
                            }
                        }
                        else {
                            //timing not assigned
                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                        }
                    }
                    elseif ($myUserNew->user_type == "teacher"){
                        $day = strtolower($unFormatDate->format('l'));
                        $check_user_category    =   Teacher::findOrFail($myUserNew->user_type_id,['user_type_id']);
                        $timing = InstituteTiming::where([
                            'type' => "category",
                            'type_id' => $check_user_category->user_type_id,
                            'day' => $day,
                            'acc_session_id' => MyHelper::currentSessionId(),
                        ])->first();
                        if ($timing) {
                            if ($timing->attendance_type=="rfid"){
                                //dd($myUserNew);
                                if (!DailyAttendanceUser::
                                where([
                                    'user_type' => $myUserNew->user_type,
                                    'user_type_id' => $myUserNew->user_type_id,
                                ])
                                    ->whereDate('in_time', '=', $formatDate)
                                    ->exists()) {
                                    $insert = new DailyAttendanceUser;
                                    $insert->user_type = $myUserNew->user_type;
                                    $insert->user_type_id = $myUserNew->user_type_id;
                                    $insert->in_time = $unFormatDate;
                                    $insert->out_time = null;
                                    if ($insert->save()) {
                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                        if ($insert->user_type == "teacher") {
                                            $teacher_present_status_id = AttendanceStatus::where([
                                                'status_code' => "P",
                                                'type' => $myUserNew->user_type
                                            ])->first();
                                            //teacher
                                            if ($teacher_present_status_id) {
                                                $userAttendanceId = $teacher_present_status_id->id;
                                                if (!TeacherAttendance::where([
                                                    'teacher_id' => $myUserNew->user_type_id,
                                                ])
                                                    ->whereDate('attendance_date', '=', $formatDate)
                                                    ->exists()) {
                                                    $usr_atten = new TeacherAttendance;
                                                    $usr_atten->attendance_date = $formatDate;
                                                    $usr_atten->teacher_id = $myUserNew->user_type_id;
                                                    $usr_atten->attendance_status_id = $userAttendanceId;
                                                    $usr_atten->in_time = $unFormatDate;
                                                    $usr_atten->acc_session_id = MyHelper::currentSessionId();
                                                    $usr_atten->mark_thr = "rfid";
                                                    if ($usr_atten->save()) {
        //                                            dd($usr_atten);
                                                        $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);

                                                        $time = $unFormatDate->format("d-m-Y g:i A");
                                                        $msg = "You have Checked in at $inst_name on $day at $time and your attendance is marked by the school/ by INFOTUTE.";
                                                        $details['body'] = $msg;
                                                        $details['toSMS'] = MyHelper::getUserContactDetail($myUserNew->user_type, $myUserNew->user_type_id, "phone");
                                                        if ($timing->push==1) {
                                                            //push start
                                                            if ($details['toSMS'] <> null) {
                                                                $newSMS = new SentSMS;
                                                                $newSMS->sms_from_id = 9;
                                                                $newSMS->sms_from = "Administrator";
                                                                $newSMS->sms_to = $details['toSMS'];
                                                                $newSMS->type = "push";
                                                                $newSMS->message = $msg;
                                                                $sent_to_login_id = Login::where([
                                                                    'user_id' => $myUserNew->user_type_id,
                                                                    'user_type' => $insert->user_type,
                                                                ])->first(['id']);
                                                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                $newSMS->save();
                                                                $login = Login::where([
                                                                    'user_type' => $insert->user_type,
                                                                    "user_id" => $myUserNew->user_type_id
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
                                                            }
                                                            //push end
                                                        }
                                                        if ($timing->sms==1) {
                                                            if ($details['toSMS'] <> null) {
                                                                $checkSMSSetting   =    SMSSettings::first();
                                                                if ($checkSMSSetting){
//                                                                    if ($checkSMSSetting->status == 1) {
                                                                        if ($checkSMSSetting->total_sms>0) {
                                                                            $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                            $checkSMSSetting->update();
                                                                            $newSMS = new SentSMS;
                                                                            $newSMS->sms_from_id = 9;
                                                                            $newSMS->sms_from = "Administrator";
                                                                            $newSMS->sms_to = $details['toSMS'];
                                                                            $newSMS->type = "custom_sms";
                                                                            $newSMS->sub_module = "custom_sms1";
                                                                            $newSMS->message = $msg;
                                                                            $sent_to_login_id = Login::where([
                                                                                'user_id' => $myUserNew->user_type_id,
                                                                                'user_type' => $insert->user_type,
                                                                            ])->first(['id']);
                                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                            $newSMS->save();
                                                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                        }
//                                                                    }
                                                                }

                                                            }
                                                        }


                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                                else {
                                    //duplicate punch for same card
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                }
                            }
                            else {
                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 6]);
                            }

                        }
                        else {
                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                        }
                    }
                    elseif ($myUserNew->user_type == "staff"){
                        $check_user_category    =   DynamicFieldUser::findOrFail($myUserNew->user_type_id,['user_type_id']);
                        $day = strtolower($unFormatDate->format('l'));
                        $timing = InstituteTiming::where([
                            'type' => "category",
                            'type_id' => $check_user_category->user_type_id,
                            'day' => $day,
                            'acc_session_id' => MyHelper::currentSessionId(),
                        ])->first();
                        if ($timing) {
                            if ($timing->attendance_type=="rfid"){
//dd($myUserNew);
                                if (!DailyAttendanceUser::
                                where([
                                    'user_type' => $myUserNew->user_type,
                                    'user_type_id' => $myUserNew->user_type_id,
                                ])
                                    ->whereDate('in_time', '=', $formatDate)
                                    ->exists()) {
                                    $insert = new DailyAttendanceUser;
                                    $insert->user_type = $myUserNew->user_type;
                                    $insert->user_type_id = $myUserNew->user_type_id;
                                    $insert->in_time = $unFormatDate;
                                    $insert->out_time = null;
                                    if ($insert->save()) {
                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                        if ($insert->user_type == "staff") {
                                            $staff_present_status_id = AttendanceStatus::where([
                                                'status_code' => "P",
                                                'type' => $myUserNew->user_type
                                            ])->first();
                                            if ($staff_present_status_id) {
                                                $userAttendanceId = $staff_present_status_id->id;
                                                if (!StaffAttendance::where([
                                                    'staff_id' => $myUserNew->user_type_id,
                                                ])
                                                    ->whereDate('attendance_date', '=', $formatDate)
                                                    ->exists()) {
                                                    $usr_atten = new StaffAttendance;
                                                    $usr_atten->attendance_date = $formatDate;
                                                    $usr_atten->staff_id = $myUserNew->user_type_id;
                                                    $usr_atten->attendance_status_id = $userAttendanceId;
                                                    $usr_atten->in_time = $unFormatDate;
                                                    $usr_atten->mark_thr             =  "rfid";
                                                    $usr_atten->acc_session_id = MyHelper::currentSessionId();
                                                    if ($usr_atten->save()) {
                                                        $updateDailyAttendusers = DailyAttendanceUser::where('id', $insert->id)->update(['status' => 1]);
                                                        $date = $unFormatDate->format("d/m/Y");
                                                        $time = $unFormatDate->format("g:i A");
                                                        $msg = "You have Checked in at $inst_name on $date at $time and your attendance is marked by the school/ by INFOTUTE.";
                                                        $details['body'] = $msg;
                                                        $details['toSMS'] = MyHelper::getUserContactDetail($myUserNew->user_type, $myUserNew->user_type_id, "phone");
                                                        if ($timing->push==1) {
                                                            //push start
                                                            if ($details['toSMS'] <> null) {
                                                                $newSMS = new SentSMS;
                                                                $newSMS->sms_from_id = 9;
                                                                $newSMS->sms_from = "Administrator";
                                                                $newSMS->sms_to = $details['toSMS'];
                                                                $newSMS->type = "push";
                                                                $newSMS->message = $msg;
                                                                $sent_to_login_id = Login::where([
                                                                    'user_id' => $myUserNew->user_type_id,
                                                                    'user_type' => $insert->user_type,
                                                                ])->first(['id']);
                                                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                $newSMS->save();
                                                                $login = Login::where([
                                                                    'user_type' => $insert->user_type,
                                                                    "user_id" => $myUserNew->user_type_id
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
                                                            }
                                                            //push end
                                                        }
                                                        if ($timing->sms==1) {
                                                            //sms start
                                                            if ($details['toSMS'] <> null) {
                                                                $checkSMSSetting   =    SMSSettings::first();
                                                                if ($checkSMSSetting){
//                                                                    if ($checkSMSSetting->status == 1) {
                                                                        if ($checkSMSSetting->total_sms>0) {
                                                                            $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                            $checkSMSSetting->update();
                                                                            $newSMS = new SentSMS;
                                                                            $newSMS->sms_from_id = 9;
                                                                            $newSMS->sms_from = "Administrator";
                                                                            $newSMS->sms_to = $details['toSMS'];
                                                                            $newSMS->type = "custom_sms";
                                                                            $newSMS->message = $msg;
                                                                            $sent_to_login_id = Login::where([
                                                                                'user_id' => $myUserNew->user_type_id,
                                                                                'user_type' => $insert->user_type,
                                                                            ])->first(['id']);
                                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                            $newSMS->save();
                                                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                        }
//                                                                    }
                                                                }

                                                            }
                                                            //sms end
                                                        }

                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                                else {
                                    //duplicate punch for same card
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                }
                            }
                            else {
                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 6]);
                            }
                        }
                        else {
                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                        }
                    }


                } else {
                    //rfid not assigned to anyone
                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 10]);
                }
            }
            //}
        }
        print Carbon::now() .": success \n";
//        return "success";
    }

    public function rfidAttendanceControllerOut(){
        $check_institute_code   =   OrganizationSettings::where('key','inst_short_code')->first();
        $inst_name  =   "the";
        if ($check_institute_code) {
            $inst_name = $check_institute_code->value;
        }
        $allRfidControl =   RfidControl::all(['controller','antenna_one','antenna_oneB','antenna_two','antenna_twoB','antenna_three','antenna_threeB','antenna_four','antenna_fourB','setting']);
        foreach ($allRfidControl as $control) {
            $checkDate  =   $control->setting;
//            dd($control);
            $inAntenna = [];
            if ($control->antenna_one == "out"||$control->antenna_oneB == "out") {
                $inAntenna[] = '1';
            }
            if ($control->antenna_two == "out"||$control->antenna_twoB == "out") {
                $inAntenna[] = '2';
            }
            if ($control->antenna_three == "out"||$control->antenna_threeB == "out") {
                $inAntenna[] = '3';
            }
            if ($control->antenna_four == "out"||$control->antenna_fourB == "out") {
                $inAntenna[] = '4';
            }

            $allRFIDAttendanceOut = AttendReport::
                where([
                    'SID' => $control->controller,
                    'status' => 0
                ])
                ->whereIn('MID',$inAntenna)
//                ->whereDate('created_at', '=', $today_date)
                ->get();
            foreach ($allRFIDAttendanceOut as $single) {
                if ($checkDate=="save"){
                    $formatDate =   Carbon::parse($single->created_at)->format('Y-m-d');
                    $unFormatDate =   Carbon::parse($single->created_at);
                }
                elseif ($checkDate=="punch"){
                    $formatDate =   Carbon::parse($single->result_date)->format('Y-m-d');
                    $unFormatDate =   Carbon::parse($single->result_date);
                }
                else{

                }
                $myUserUpdate = MapRFIDUser::where([
                    "status" => "active"
                ])
                    ->where('RFID',$single->RFID)
                    ->orWhere('RFID_2',$single->RFID)
                    ->first();
                if ($myUserUpdate) {
                    $checkUpdate = DailyAttendanceUser::
                        where([
                            'user_type' => $myUserUpdate->user_type,
                            'user_type_id' => $myUserUpdate->user_type_id,
                        ])
                        ->whereDate('in_time', '=', $unFormatDate)
                        ->first();
//                    dd($checkUpdate);
                    if ($checkUpdate) {
                        $my_user_type = $myUserUpdate->user_type;
                        $my_user_type_id = $myUserUpdate->user_type_id;
                        $day = $unFormatDate->format('l');
                        if ($my_user_type == "student") {
                            $admitted_student = AdmittedStudent::findOrFail($my_user_type_id, ['section_id', 'id']);
                            $section = Section::findOrFail($admitted_student->section_id, ['classid']);
                            $timing = InstituteTiming::where([
                                'type' => "class",
                                'type_id' => $section->classid,
                                'day' => $day,
                                'acc_session_id' => MyHelper::currentSessionId(),
                            ])->first();
                            if ($timing) {
                                if ($timing->attendance_type=="rfid") {
//                                dd('if');
                                    $out_time = Carbon::parse($timing->out_time)->toTimeString();
                                    $early_leave = Carbon::parse($timing->early_leave)->toTimeString();
                                    $my_out_time = $unFormatDate->toTimeString();
                                    if ($my_out_time >= $early_leave) {
                                        //dd('greater than grace');
                                        if ($checkUpdate->out_time == null) {
                                            $checkUpdate->out_time = $unFormatDate;
                                            if ($checkUpdate->update()) {
                                                if ($my_user_type == "student") {
                                                    $user_status_id = AttendanceStatus::where([
                                                        'status_code' => "P",
                                                        'type' => $my_user_type
                                                    ])->first();
                                                    if ($user_status_id) {
                                                        $userAttendanceId = $user_status_id->id;
                                                        //day wise start
                                                        $checkInAttendance = StudentAttendance::where([
                                                            'student_id' => $myUserUpdate->user_type_id,
                                                        ])
                                                            ->whereDate('attendance_date', '=', $formatDate)
                                                            ->first();
                                                        if ($checkInAttendance) {
                                                            //exists in time
                                                            $checkInAttendance->out_time = $unFormatDate;
                                                            if ($checkInAttendance->update()) {
                                                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                                                $time = $unFormatDate->format("d-m-Y g:i A");
                                                                $msg = "Your Son/Daughter has checked out from $inst_name at $time and his/her attendance is recorded for the day by the class teacher, by INFOTUTE.";
                                                                $details['body'] = $msg;
                                                                $admitted_student = AdmittedStudent::findOrFail($checkInAttendance->student_id, ['parent_id', 'id']);
                                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $admitted_student->parent_id, "phone");
                                                                if (Carbon::now()->format('Y-m-d')==$formatDate) {
                                                                    if ($timing->push_out == 1) {
                                                                        //push start
                                                                        if ($details['toSMS'] <> null) {
                                                                            $login = Login::where([
                                                                                'user_type' => "parent",
                                                                                "user_id" => $admitted_student->parent_id
                                                                            ])->first(['id']);
                                                                            if (!SentSMS::where([
                                                                                'sms_to_id' =>  $login->id,
                                                                                'message'   =>  $msg,
                                                                                'type' => "push",
                                                                            ])->exists()) {
                                                                                $newSMS = new SentSMS;
                                                                                $newSMS->sms_from_id = 9;
                                                                                $newSMS->sms_from = "Administrator";
                                                                                $newSMS->sms_to = $details['toSMS'];
                                                                                $newSMS->type = "push";
                                                                                $newSMS->message = $msg;
                                                                                $sent_to_login_id = Login::where([
                                                                                    'user_id' => $admitted_student->id,
                                                                                    'user_type' => "student",
                                                                                ])->first(['id']);
//                dd($admitted_student);

                                                                                $newSMS->sms_to_id = $login->id;
                                                                                $newSMS->save();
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
                                                                            }
                                                                        }
                                                                        //push end
                                                                    }
                                                                    if ($timing->sms_out == 1) {
                                                                        if ($details['toSMS'] <> null) {
                                                                            $login = Login::where([
                                                                                'user_type' => "parent",
                                                                                "user_id" => $admitted_student->parent_id
                                                                            ])->first(['id']);
                                                                            if (!SentSMS::where([
                                                                                'sms_to_id' =>  $login->id,
                                                                                'message'   =>  $msg,
                                                                                'type' => "custom_sms",
                                                                            ])->exists()) {

                                                                                $checkSMSSetting = SMSSettings::first();
                                                                                if ($checkSMSSetting) {
//                                                                            if ($checkSMSSetting->status == 1) {
                                                                                    if ($checkSMSSetting->total_sms > 0) {
                                                                                        $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                                        $checkSMSSetting->update();
                                                                                        $newSMS = new SentSMS;
                                                                                        $newSMS->sms_from_id = 9;
                                                                                        $newSMS->sms_from = "Administrator";
                                                                                        $newSMS->sms_to = $details['toSMS'];
                                                                                        $newSMS->type = "custom_sms";
                                                                                        $newSMS->sub_module = "custom_sms3";
                                                                                        $newSMS->message = $msg;
                                                                                        $sent_to_login_id = Login::where([
                                                                                            'user_id' => $admitted_student->id,
                                                                                            'user_type' => "student",
                                                                                        ])->first(['id']);
//                dd($admitted_student);

                                                                                        $newSMS->sms_to_id = $login->id;
                                                                                        $newSMS->save();
                                                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                                    }
//                                                                            }
                                                                                }
                                                                            }


                                                                        }
                                                                    }
                                                                }

                                                            }
                                                        } else {
                                                            //no in attendance
                                                        }
                                                        //day wise end
                                                    }
                                                }
                                            }
                                        } else {
                                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                        }
                                    } else {
                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                    }
                                }
                                else {
                                    //not rfid
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 6]);
                                }
                            }
                            else {
                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 7]);
                            }
                            //dd($out_time,$out_time_grace,$my_out_time);
                        }
                        if ($my_user_type == "teacher") {
                            $check_user_category    =   Teacher::findOrFail($myUserUpdate->user_type_id,['user_type_id']);
                            $timing = InstituteTiming::where([
                                'type' => "category",
                                'type_id' => $check_user_category->user_type_id,
                                'day' => $day,
                                'acc_session_id' => MyHelper::currentSessionId(),
                            ])->first();
                            if ($timing) {
                                if ($timing->attendance_type=="rfid") {
//                                dd('if');
                                    $out_time = Carbon::parse($timing->out_time)->toTimeString();
                                    $early_leave = Carbon::parse($timing->early_leave)->toTimeString();
                                    $my_out_time = $unFormatDate->toTimeString();
                                    if ($my_out_time >= $early_leave) {
                                        if ($checkUpdate->out_time == null) {
                                            //dd('greater than grace');
                                            $checkUpdate->out_time = $unFormatDate;
                                            if ($checkUpdate->update()) {
                                                if ($my_user_type == "teacher") {
                                                    $user_status_id = AttendanceStatus::where([
                                                        'status_code' => "P",
                                                        'type' => $my_user_type
                                                    ])->first();
                                                    if ($user_status_id) {
                                                        $userAttendanceId = $user_status_id->id;
                                                        //day wise start
                                                        $checkInAttendance = TeacherAttendance::where([
                                                            'teacher_id' => $myUserUpdate->user_type_id,
                                                        ])
                                                            ->whereDate('attendance_date', '=', $formatDate)
                                                            ->first();
                                                        if ($checkInAttendance) {
                                                            //exists in time
                                                            $checkInAttendance->out_time = $unFormatDate;
                                                            if ($checkInAttendance->update()) {
                                                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                                                $date = $unFormatDate->format("d/m/Y");
                                                                $time = $unFormatDate->format("g:i A");
                                                                $msg = "You have Checked out from $inst_name on $date at $time and your attendance is marked by the school/ by INFOTUTE.";
                                                                $details['body'] = $msg;
                                                                $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $checkInAttendance->teacher_id, "phone");
                                                                if ($timing->push_out==1) {
                                                                    //push start
                                                                    if ($details['toSMS'] <> null) {
                                                                        $newSMS = new SentSMS;
                                                                        $newSMS->sms_from_id = 9;
                                                                        $newSMS->sms_from = "Administrator";
                                                                        $newSMS->sms_to = $details['toSMS'];
                                                                        $newSMS->type = "push";
                                                                        $newSMS->message = $msg;
                                                                        $sent_to_login_id = Login::where([
                                                                            'user_id' => $checkInAttendance->teacher_id,
                                                                            'user_type' => "teacher",
                                                                        ])->first(['id']);
//                dd($admitted_student);
                                                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                        $newSMS->save();
                                                                        $login = Login::where([
                                                                            'user_id' => $checkInAttendance->teacher_id,
                                                                            'user_type' => "teacher",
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
                                                                    }
                                                                    //push end
                                                                }
                                                                if ($timing->sms_out==1) {
                                                                    if ($details['toSMS'] <> null) {
                                                                        $checkSMSSetting   =    SMSSettings::first();
                                                                        if ($checkSMSSetting){
//                                                                            if ($checkSMSSetting->status == 1) {
                                                                                if ($checkSMSSetting->total_sms>0) {
                                                                                    $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                                    $checkSMSSetting->update();
                                                                                    $newSMS = new SentSMS;
                                                                                    $newSMS->sms_from_id = 9;
                                                                                    $newSMS->sms_from = "Administrator";
                                                                                    $newSMS->sms_to = $details['toSMS'];
                                                                                    $newSMS->type = "custom_sms";
                                                                                    $newSMS->message = $msg;
                                                                                    $sent_to_login_id = Login::where([
                                                                                        'user_id' => $checkInAttendance->teacher_id,
                                                                                        'user_type' => "teacher",
                                                                                    ])->first(['id']);
//                dd($admitted_student);
                                                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                                    $newSMS->save();
                                                                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                                }
//                                                                            }
                                                                        }

                                                                    }
                                                                }


                                                            }
                                                        } else {
                                                            //no in time
                                                            //$updateDailyAttendusers =   DailyAttendanceUser::where('id',$insert->id)->update(['status'=>1]);
                                                        }
                                                        //day wise end
                                                    }
                                                }
                                            }
                                        } else {
                                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                        }

                                    } else {
                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 7]);
                                    }
                                    //dd($out_time,$out_time_grace,$my_out_time);
                                }
                                else{
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 6]);
                                }
                            } else {
                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                            }
                        }
                        if ($my_user_type == "staff") {
                            $check_user_category    =   DynamicFieldUser::findOrFail($myUserUpdate->user_type_id,['user_type_id']);
                            $day = strtolower($unFormatDate->format('l'));
                            $timing = InstituteTiming::where([
                                'type' => "category",
                                'type_id' => $check_user_category->user_type_id,
                                'day' => $day,
                                'acc_session_id' => MyHelper::currentSessionId(),
                            ])->first();
//                            dd($timing);
                            if ($timing) {
                                if ($timing->attendance_type=="rfid") {
//                                dd('if');
                                    $out_time = Carbon::parse($timing->out_time)->toTimeString();
                                    $early_leave = Carbon::parse($timing->early_leave)->toTimeString();
                                    $my_out_time = $unFormatDate->toTimeString();
                                    if ($my_out_time >= $early_leave) {
                                        if ($checkUpdate->out_time == null) {
                                            //dd('greater than grace');
                                            $checkUpdate->out_time = $unFormatDate;
                                            if ($checkUpdate->update()) {
                                                if ($my_user_type == "staff") {
                                                    $user_status_id = AttendanceStatus::where([
                                                        'status_code' => "P",
                                                        'type' => $my_user_type
                                                    ])->first();
                                                    if ($user_status_id) {
                                                        $userAttendanceId = $user_status_id->id;
                                                        //day wise start
                                                        $checkInAttendance = StaffAttendance::where([
                                                            'staff_id' => $myUserUpdate->user_type_id,
                                                        ])
                                                            ->whereDate('attendance_date', '=', $formatDate)
                                                            ->first();
                                                        if ($checkInAttendance) {
                                                            //exists in time
                                                            $checkInAttendance->out_time = $unFormatDate;
                                                            if ($checkInAttendance->update()) {
                                                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 1]);
                                                                $date = $unFormatDate->format("d/m/Y");
                                                                $time = $unFormatDate->format("g:i A");
                                                                $msg = "You have Checked out from $inst_name on $date at $time and your attendance is marked by the school/ by INFOTUTE.";
                                                                $details['body'] = $msg;
                                                                $details['toSMS'] = MyHelper::getUserContactDetail("staff", $checkInAttendance->staff_id, "phone");
                                                                if ($timing->push_out==1){
                                                                    //push start
                                                                    if ($details['toSMS'] <> null) {
                                                                        $newSMS = new SentSMS;
                                                                        $newSMS->sms_from_id = 9;
                                                                        $newSMS->sms_from = "Administrator";
                                                                        $newSMS->sms_to = $details['toSMS'];
                                                                        $newSMS->type = "push";
                                                                        $newSMS->message = $msg;
                                                                        $sent_to_login_id = Login::where([
                                                                            'user_id' => $checkInAttendance->staff_id,
                                                                            'user_type' => "staff",
                                                                        ])->first(['id']);
//                dd($admitted_student);
                                                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                        $newSMS->save();
                                                                        $login = Login::where([
                                                                            'user_type' => "staff",
                                                                            "user_id" => $checkInAttendance->staff_id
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
                                                                    }
                                                                    //push end
                                                                }
                                                                if ($timing->push_out==1){
                                                                    if ($details['toSMS'] <> null) {
                                                                        $checkSMSSetting   =    SMSSettings::first();
                                                                        if ($checkSMSSetting){
//                                                                            if ($checkSMSSetting->status == 1) {
                                                                                if ($checkSMSSetting->total_sms>0) {
                                                                                    $checkSMSSetting->total_sms = $checkSMSSetting->total_sms - 1;
                                                                                    $checkSMSSetting->update();
                                                                                    $newSMS = new SentSMS;
                                                                                    $newSMS->sms_from_id = 9;
                                                                                    $newSMS->sms_from = "Administrator";
                                                                                    $newSMS->sms_to = $details['toSMS'];
                                                                                    $newSMS->type = "custom_sms";
                                                                                    $newSMS->message = $msg;
                                                                                    $sent_to_login_id = Login::where([
                                                                                        'user_id' => $checkInAttendance->staff_id,
                                                                                        'user_type' => "staff",
                                                                                    ])->first(['id']);
                                                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                                    $newSMS->save();
                                                                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                                }
//                                                                            }
                                                                        }

                                                                    }
                                                                }


                                                            }
                                                        } else {
                                                            //no in time
                                                            //$updateDailyAttendusers =   DailyAttendanceUser::where('id',$insert->id)->update(['status'=>1]);
                                                        }
                                                        //day wise end
                                                    }
                                                }
                                            }
                                        } else {
                                            $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 2]);
                                        }
                                    } else {
                                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 7]);
                                    }
                                    //dd($out_time,$out_time_grace,$my_out_time);
                                }
                                else{
                                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 6]);
                                }
                            } else {
                                $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 8]);
                            }
                        }

                    } else {
                        //dd('no in_time');
                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 9]);
                    }
                }
                else{
                    //rfif not assigned to anyone
                    $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 10]);
                }
            }


        }
        print Carbon::now() .": success \n";

    }

    public function rfidAttendanceOut(){
        //dd("aa");
        $today_date =   Carbon::now()->format('Y-m-d');
        //if not holiday
        if (!Holiday::whereDate('date',$today_date)->exists()) {
            //out-time
            $allRFIDAttendanceOut = AttendReport::
            where([
                'MID' => '02',
            ])
                ->whereDate('result_date', '=', $today_date)
                ->get();
            foreach ($allRFIDAttendanceOut as $single) {
                $myUserUpdate = MapRFIDUser::where([
                    'RFID' => $single->RFID,
                    "status" => "active"
                ])->first();
                if ($myUserUpdate) {
                    $checkUpdate = DailyAttendanceUser::
                        where([
                            'user_type' => $myUserUpdate->user_type,
                            'user_type_id' => $myUserUpdate->user_type_id,
                        ])
                        ->whereDate('in_time', '=', $today_date)
                        ->first();
                    if ($checkUpdate) {
                        $checkUpdate->out_time = $single->result_date;
                        if ($checkUpdate->update()){
                            $my_user_type   =   $myUserUpdate->user_type;
                            if ($my_user_type=="student"){
                                //sent sms to parent
                                $stud   =   AdmittedStudent::findOrFail($myUserUpdate->user_type_id,['parent_id']);
                                if ($stud){
                                    $parent =  ParentGuardian::findOrFail($stud->parent_id);
                                    if ($parent) {
                                        if ($parent->mobile<>null) {
                                            $result = "Out time for " . MyHelper::getUserDetail('student', $myUserUpdate->user_type_id) . " is: " . $single->result_date;
                                            $details['toSMS'] = $parent->mobile;
                                            $details['body'] = $result;
                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                            $my_user_type->update();
                                        }
                                    }
                                }
                            }
                        }
                    } else {
                        //no in time
                        $updateAttendReport = AttendReport::where('id', $single->id)->update(['status' => 9]);
                    }
                }
            }
        }
        return "success";
    }

    public function rfidUpdate(){
        $data = ['app' => null,'unique_id'=>null];
        /*return view('rfid.rfid-update',$data);*/
        return view('rfid.rfid-update_new',$data);
    }

    public function rfidUserDetails(Request $request){
//        dd($request->all());
        $request->validate([
            'search' =>  'required|exists:logins,unique_id',
        ]);
        $loginTable =   Login::where([
            'unique_id'   =>  $request->search,
            //'user_type'   =>  "student"
        ])->first();
      //  dd($loginTable->user_type);
        if ($loginTable->user_type=="student") {
            $user = AdmittedStudent::findOrFail($loginTable->user_id);
          //  dd($user);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Student Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "student");
//            dd($user_details);
        }
        else if ($loginTable->user_type=="teacher") {
            $user = Teacher::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Teacher Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "teacher");
        }
        else if ($loginTable->user_type=="staff") {
            $user = DynamicFieldUser::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Staff Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "staff");
        }
        else{
            return redirect()->back()->with('error',"Please enter unique id for student/teacher/staff");
        }
       /* return view('rfid.rfid-update',[
            'app'      =>  $user_details,
            'unique_id'         =>  $request->search,
            'user_type'         =>  $loginTable->user_type,
            'status'            =>  $loginTable->status
        ]);*/
        return view('rfid.rfid-update_new',[
            'app'      =>  $user_details,
            'unique_id'         =>  $request->search,
            'user_type'         =>  $loginTable->user_type,
            'status'            =>  $loginTable->status
        ]);
    }

    public function updateRfidUser(Request $request){
//        dd($request->all());
        $request->validate([
            'unique_id' =>  'required|exists:logins,unique_id',
            'rfid'      =>  'required',
//            'rfid'      =>  'required|unique:map_r_f_i_d_users,RFID',
//            'rfid'      =>  'required|unique:map_r_f_i_d_users,RFID_2',
//            'rfid_secondary'      =>  'unique:map_r_f_i_d_users,RFID',
//            'rfid_secondary'      =>  'unique:map_r_f_i_d_users,RFID_2'
        ]);
//        dd($request->all());
        DB::beginTransaction();
        try {
            $loginTable =   Login::where([
                'unique_id'   =>  $request->unique_id,
            ])->first();
//            dd($loginTable);
//            if ($loginTable->user_type=="student") {
                $check = MapRFIDUser::where([
                    'user_type'     =>   $loginTable->user_type,
                    'user_type_id'  =>   $loginTable->user_id,
                    'acc_sess_id'   => $this->currentSessionId
                ])->first();

                if ($check) {
                    if ($request->rfid<>null){

                        $rfid1  =   MapRFIDUser::where('RFID',$request->rfid)->orWhere('RFID_2',$request->rfid)->first();
                        if ($rfid1) {
//                            dd($rfid1->user_type,$loginTable->user_type, $rfid1->user_type_id, $loginTable->user_id);
                            if (!($rfid1->user_type == $loginTable->user_type && $rfid1->user_type_id == $loginTable->user_id)) {
//                                dd('ff');
                                $login  =   Login::where([
                                    'user_type'=>   $rfid1->user_type,
                                    'user_id'   =>  $rfid1->user_type_id
                                ])->first(['unique_id']);
                                DB::rollBack();
                                return redirect()->back()->with('error', "Primary RFID no already exists to unique id: $login->unique_id");
                            }
                        }
                    }
                    if ($request->rfid_secondary<>null){
                        $rfid2  =   MapRFIDUser::where('RFID',$request->rfid_secondary)->orWhere('RFID_2',$request->rfid_secondary)->first();
                        if ($rfid2) {
//                            dd($rfid2);
                            if (!($rfid2->user_type == $loginTable->user_type && $rfid2->user_type_id == $loginTable->user_id)) {
                                $login  =   Login::where([
                                    'user_type'=>   $rfid2->user_type,
                                    'user_id'   =>  $rfid2->user_type_id
                                ])->first(['unique_id']);
                                DB::rollBack();
                                return redirect()->back()->with('error', "Secondary RFID no already exists to unique id: $login->unique_id");
                            }
                        }
                    }
//                    dd('aa');
                    $check->RFID = $request->rfid;
                    $check->RFID_2 = $request->rfid_secondary;
                    if ($request->exists('rfid_primary_reprint')){
                        $check->RFID_status = "reprint";
                    }
                    if ($request->exists('rfid_secondary_reprint')){
                        $check->RFID_2_status = "reprint";
                    }
                    $check->update();

                } else {
                    if ($request->rfid<>null){
                        if (MapRFIDUser::where('RFID',$request->rfid)->orWhere('RFID_2',$request->rfid)->exists()){
                            $rfid1  =   MapRFIDUser::where('RFID',$request->rfid)->orWhere('RFID_2',$request->rfid)->first();
                            $login  =   Login::where([
                                'user_type'=>   $rfid1->user_type,
                                'user_id'   =>  $rfid1->user_type_id
                            ])->first(['unique_id']);
//                            dd('aa');
                            DB::rollBack();
                            return redirect()->back()->with('error', "Primary RFID no already exists to unique id: $login->unique_id");
                        }
                    }
                    if ($request->rfid_secondary<>null){
                        if (MapRFIDUser::where('RFID',$request->rfid_secondary)->orWhere('RFID_2',$request->rfid_secondary)->exists()){
                            $rfid2  =   MapRFIDUser::where('RFID',$request->rfid_secondary)->orWhere('RFID_2',$request->rfid_secondary)->first();
                            $login  =   Login::where([
                                'user_type'=>   $rfid2->user_type,
                                'user_id'   =>  $rfid2->user_type_id
                            ])->first(['unique_id']);
//                            dd('bb');
                            DB::rollBack();
                            return redirect()->back()->with('error', "Secondary RFID already exists to unique id: $login->unique_id");
                        }
                    }
//                    dd($request->rfid,$request->rfid_secondary);
                    $insert = new MapRFIDUser();
                    $insert->RFID           = $request->rfid;
                    $insert->user_type      = $loginTable->user_type;
                    $insert->user_type_id   = $loginTable->user_id;
                    $insert->RFID_2         = $request->rfid_secondary;
                    $insert->acc_sess_id    = $this->currentSessionId;
                    if ($request->exists('rfid_primary_reprint')){
                        $insert->RFID_status = "reprint";
                    }
                    if ($request->exists('rfid_secondary_reprint')){
                        $insert->RFID_2_status = "reprint";
                    }
                    $insert->save();

                }
                DB::commit();
                return redirect()->back()->with('success', 'User RFID saved/updated successfully');

            /*}
            else if ($loginTable->user_type=="teacher") {

            }
            else if ($loginTable->user_type=="staff") {

            }
            else{
                return redirect()->back()->with('error', 'Please upload profile picture for student');
            }*/
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());

        }
    }

    public  function rfidReport(Request $request){
        $report = AttendReport::whereDate('result_date', \Carbon\Carbon::today())
           /* ->whereDate('created_at', \Carbon\Carbon::today())*/
               ->where('MID',"<>",'mid_0000000')
            ->get();

        $report  =   $this->paginate(collect($report));
      //  dd($report);
        return view('rfid.rfid-report',[
            'report' => $report,
            'fromDate'  =>Carbon::today()->format('Y-m-d'),
            'toDate'   =>Carbon::today()->format('Y-m-d'),
            'to'       => null,
            'date'     =>null,
           /* 'from'     =>null,
            'type'     =>null,*/
        ]);
    }

    public function searchRecord(Request $request){

       // dd($request->all());
        $date  = $request->date;
        $fromDate = Carbon::parse($request->fromDate)->format('Y-m-d');
        $toDate = Carbon::parse($request->toDate)->format('Y-m-d');

        /* $report = DB::select("SELECT * FROM attend_reports WHERE result_date BETWEEN '$fromDate 00:00:00'AND'$toDate 23:59:59'");*/

        if($date=="punch_date"){
            $report = DB::table('attend_reports')
                ->whereDate('result_date','>=',$fromDate)
                ->whereDate('result_date','<=',$toDate)
                ->where('rfid','<>',"rfid_0000000")
                ->get();
          //  dd($report);
            $report  =   $this->paginate(collect($report));

            return view('rfid.rfid-report',[
                'status'   =>  'success',
                'report' => $report,
                'fromDate'  =>$fromDate,
                'toDate'   =>$toDate,
                'date'     =>$date,
            ]);
          /*  return response()->json([
                'status'   =>  'success',
                'report' => $report,
                'fromDate'  =>$fromDate,
                'toDate'   =>$toDate,
                'date'     =>$date,
            ]);*/
            /*return view('rfid.rfid-table', compact('report'))->render();*/

        }

        elseif($date=="save_date"){
            $report = DB::table('attend_reports')->select()
                ->whereDate('created_at','>=',$fromDate)
                ->whereDate('created_at','<=',$toDate)
                ->where('rfid','<>',"rfid_0000000")
                ->get();
            $report  =   $this->paginate(collect($report));
         //   dd($report);
            return view('rfid.rfid-report',[
                'status'   =>  'success',
                'report' => $report,
                'fromDate'  =>$fromDate,
                'toDate'   =>$toDate,
                'date'     =>$date,
            ]);
            /*return response()->json([
                'status'   =>  'success',
                'report' => $report,
                'fromDate'  =>$fromDate,
                'toDate'   =>$toDate,
                'date'     =>$date,
            ]);*/
           /* return view('rfid.rfid-table', compact('report'))->render();*/
        }
    }

    public function rfidReportSingle(Request $request){
        return view('rfid.rfid-report-single',[
            'unique_id' => null,
            'date' => null,
            'show' => 0,
            'fromDate'  =>Carbon::today()->format('Y-m-d'),
            'toDate'   =>Carbon::today()->format('Y-m-d'),
        ]);
    }

    public function rfidSearchSingle(Request $request){
        $searchKey  =   $request->search;

//       dd($searchKey);
        $all_unique_ids =   [];
        $userArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    "user_type"   =>  'teacher'
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $userArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"teacher");
                }
            }
            else{
//                dd('phone');
                //teacher phone
                $groupTypeID     =   GroupType::where('group_type','teacher')->first();
                $phoneDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$groupTypeID->id)
                    ->where('df.field_id','teacher_phone')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users   =   DB::table('teachers as usr')
                    ->join('teacher_inserts as ui','usr.id','=','ui.teacher_id')
                    ->where([
                        'usr.deleted_at'    =>  null,
                        'ui.deleted_at'    =>  null,
                        'ui.dynamic_field_id'    =>  $phoneDFid->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('usr.id','ui.value')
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
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $groupTypeID     =   GroupType::where('group_type','teacher')->first();
            $firstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $users   =   DB::table('teachers as usr')
                ->join('teacher_inserts as ui','usr.id','=','ui.teacher_id')
                ->where([
                    'usr.deleted_at'    =>  null,
                    'ui.deleted_at'    =>  null,
                    'ui.dynamic_field_id'    =>  $firstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('usr.id','ui.value')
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
        else{
            dd('other 2');
        }
//        dd($all_unique_ids);
//        dd($userArray);

        $studentsArray   =   [];
        if (is_numeric($searchKey)){
//            dd('number');
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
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
                    foreach ($students as $student){
                        $login  =   Login::where([
                            'user_type' =>  "student",
                            'user_id' =>  $student->id,
                        ])->first();
                        if(!in_array($login->search, $all_unique_ids, true)){
                            array_push($all_unique_ids, $login->search);
                            $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student");
                        }
                    }
                }
                $groupTypeID     =   GroupType::where('group_type','student')->first();
                $phoneDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$groupTypeID->id)
                    ->where('df.field_id','mother_phone')
                    ->select('df.id')
                    ->first();

                $users   =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','=','si.student_id')
                    ->where([
                        'ads.deleted_at'    =>  null,
                        'si.deleted_at'    =>  null,
                        'si.dynamic_field_id'    =>  $phoneDFid->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('ads.id','si.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "student",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        $studentsArray[] = MyHelper::singleUserDetail($user->id, "student");
                    }
                }
//                    dd($parents);
//                    dd('phone');
            }
        }
        elseif (is_string($searchKey)){
//            dd('string');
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
        /*$studentDetails   =   MyHelper::singleUserDetail($student->id,"student");*/
        $currSessId       =   $this->currentSessionId;
        $sectionId        =   null;
        $classId          =   null;
        $show             =   0;
        $allSections      =   null;
        $allCourses       =   MyHelper::academic('courses',$currSessId);
        $allClasses       =   MyHelper::academic('classes',$currSessId);
        $allSession       =   AcademicSession::where('status','active')->get(['id','session_name']);
        //dd(array($studentDetails));

        //dd($studentsArray);

        $mergeStudentTeacher  = array_merge($userArray, $studentsArray);
        // dd($mergeStudentTeacher);

        $staffArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    "user_type"   =>  'staff'
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $staffArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"staff");
                }
            }
            else{
//                dd('phone');
                //teacher phone
                $groupTypeID     =   GroupType::where('group_type','staff')->first();
                $phoneDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$groupTypeID->id)
                    ->where('df.field_id','staff_phone')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users   =   DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui','usr.id','=','ui.user_id')
                    ->where([
                        'usr.deleted_at'    =>  null,
                        'ui.deleted_at'    =>  null,
                        'ui.dynamic_field_id'    =>  $phoneDFid->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('usr.id','ui.value')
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
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $groupTypeID     =   GroupType::where('group_type','staff')->first();
            $firstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $users   =   DB::table('dynamic_field_users as usr')
                ->join('dynamic_field_user_datas as ui','usr.id','=','ui.user_id')
                ->where([
                    'usr.deleted_at'    =>  null,
                    'ui.deleted_at'    =>  null,
                    'ui.dynamic_field_id'    =>  $firstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('usr.id','ui.value')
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
        }

        else{
            dd('other 2');
        }

        $mergeStudentTeacherStaff  = array_merge($mergeStudentTeacher, $staffArray);
        //dd($mergeStudentTeacherStaff);
        return response()->json($mergeStudentTeacherStaff);
    }

    public function searchRecordSingle(Request $request){
        $searchKey  =   $request->unique_id;
        $login = Login::where([
            'unique_id' => $searchKey
        ])->first();

        $rfid_user   =   MapRFIDUser::where([
            'acc_sess_id'   =>  $this->currentSessionId,
            'user_type' => $login->user_type,
            'user_type_id' => $login->user_id
        ])->first(['id','RFID','user_type','user_type_id','RFID_2']);
    //    dd($rfid_user->RFID);
        if($rfid_user == null){
            return redirect()->back()->with('error','RFID not present for the User');
        }
        else {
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

                    $fromDate = Carbon::parse($request->fromDate)->format('Y-m-d');
                    $toDate = Carbon::parse($request->toDate)->format('Y-m-d');
                    $date = $request->date;


                    if ($date == "punch_date") {
                        $report = DB::table('attend_reports')
                            ->whereBetween('result_date',[$fromDate." 00:00:00",$toDate." 23:59:59"])
                            ->whereIn('RFID', [$rfid_user->RFID,$rfid_user->RFID_2,$searchKey])
                            ->get();
                        //  dd($report);
//                        dd($fromDate,$toDate,$report);
                    } elseif ($date == "save_date") {
                        $report = DB::table('attend_reports')
                            ->whereBetween('created_at',[$fromDate." 00:00:00",$toDate." 23:59:59"])
                            ->whereIn('RFID', [$rfid_user->RFID,$rfid_user->RFID_2,$searchKey])
                            ->get();
                    }

                    return view('rfid.rfid-report-single', [
                        'date' => $date,
                        'unique_id' => $searchKey,
                        'show' => 1,
                        'report' => $report,
                        'fromDate' => $fromDate,
                        'toDate' => $toDate
                    ]);

                }
                elseif ($type == 'student') {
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
                    }
                    else {
                        dd('other 2');
                    }

                    $fromDate = Carbon::parse($request->fromDate)->format('Y-m-d');
                    $toDate = Carbon::parse($request->toDate)->format('Y-m-d');
                    $date = $request->date;

                    if ($date == "punch_date") {
                        $report = DB::table('attend_reports')
                            ->whereBetween('result_date',[$fromDate." 00:00:00",$toDate." 23:59:59"])
                            ->whereIn('RFID', [$rfid_user->RFID,$rfid_user->RFID_2,$searchKey])
                            ->get();
                        //     dd($report);
                    } elseif ($date == "save_date") {
                        $report = DB::table('attend_reports')
                            ->whereBetween('created_at',[$fromDate." 00:00:00",$toDate." 23:59:59"])
                            ->whereIn('RFID', [$rfid_user->RFID,$rfid_user->RFID_2,$searchKey])
                            ->get();
                    }

                    return view('rfid.rfid-report-single', [
                        'date' => $date,
                        'unique_id' => $searchKey,
                        'show' => 1,
                        'report' => $report,
                        'fromDate' => $fromDate,
                        'toDate' => $toDate
                    ]);
                }
                elseif ($type == 'staff') {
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

                    $fromDate = Carbon::parse($request->fromDate)->format('Y-m-d');
                    $toDate = Carbon::parse($request->toDate)->format('Y-m-d');
                    $date = $request->date;

                    if ($date == "punch_date") {
                        //  dd($request->toDate);
                        $report = DB::table('attend_reports')
                            ->whereBetween('result_date',[$fromDate." 00:00:00",$toDate." 23:59:59"])
                            ->whereIn('RFID', [$rfid_user->RFID,$rfid_user->RFID_2,$searchKey])
                            ->get();
                        //      dd($report);
                    } elseif ($date == "save_date") {
                        $report = DB::table('attend_reports')
                            ->whereBetween('created_at',[$fromDate." 00:00:00",$toDate." 23:59:59"])
                            ->whereIn('RFID', [$rfid_user->RFID,$rfid_user->RFID_2,$searchKey])
                            ->get();
                    }

                    return view('rfid.rfid-report-single', [
                        'date' => $date,
                        'unique_id' => $searchKey,
                        'show' => 1,
                        'report' => $report,
                        'fromDate' => $fromDate,
                        'toDate' => $toDate
                    ]);
                }
            } else {
                return redirect()->back()->with('error', 'Invalid Unique Id');
            }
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

    public function rfidControllerStatus(Request $request){
        $controllers    =   RfidControl::all(['name','controller']);
        foreach ($controllers as $key=>$control){
            $att_rep    =   AttendReport::where([
                'SID'   =>  $control->controller,
                'MID'   =>  "mid_0000000",
                'RFID'  =>  "rfid_0000000",
            ])->whereDate('created_at',Carbon::today())
                ->orderBy('created_at','DESC')
                ->get();
//            dd($att_rep);
            if ($att_rep) {
                $controllers[$key]->sync_at = $att_rep;
            }
            else{
                $controllers[$key]->sync_at = [];
            }
        }
      //  dd($controllers);
        return view('rfid.rfid-controller-status',[
            'controllers'   =>  $controllers,
            'show'   =>  0,
            'date'   =>  Carbon::today()->format('d-m-Y'),
        ]);
    }

    public function automaticUnavailableAttendance(){
//absent & holiday
        $today_date     =   Carbon::now()->format('Y-m-d');
        $session_studs  = DB::table('admitted_students as std')
            ->join('academic_student_sessions as sessStd', 'std.id', '=', 'sessStd.student_id')
            ->where([
                'sessStd.session_id' => MyHelper::currentSessionId(),
                'std.deleted_at'     => null,
                'sessStd.deleted_at' => null,
                'std.status'         => "active",
                'sessStd.status'     => "active",
                'sessStd.retain'     => null,
                'sessStd.graduate'   => null,
            ])
            ->select('sessStd.student_id','std.section_id')
            ->get();
//        dd($session_studs);
        $type      =   'absent';
        $type_id   =   null;
        //if holiday
//        dd(Carbon::now()->format('D'));
        if (Holiday::whereDate('date',$today_date)->exists()) {
            //holiday
            $type   =   'holiday';
            $student_holiday_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "H",
                'type'          =>  "student"
            ])->first();
            if ($student_holiday_status_id) {
                $type_id    =   $student_holiday_status_id->id;
            }
        }
        elseif (Carbon::now()->format('D')=="Sun"){
            return "Sunday";
        }
        else{
            //absent
            $type   =   'absent';
            $student_absent_status_id  =   AttendanceStatus::where([
                'status_code'   =>  "A",
                'type'          =>  "student"
            ])->first();
            if ($student_absent_status_id) {
                $type_id    =   $student_absent_status_id->id;
            }
        }
        $absCount   =   0;
        if ($type_id<>null){
            foreach ($session_studs as $sinUsr){
                //check if not present
                if (!StudentAttendance::where([
                    'attendance_date'   => $today_date,
                    'student_id'        => $sinUsr->student_id,
                ])->exists()) {
                    $stud_period_atten = new StudentAttendance;
                    $stud_period_atten->attendance_date      = $today_date;
                    $stud_period_atten->student_id           = $sinUsr->student_id;
                    $stud_period_atten->attendance_status_id = $type_id;
                    $stud_period_atten->mark_thr = "system";
                    $stud_period_atten->save();
                    $absCount++;
                }
            }
        }
        return "$today_date Absent: $absCount";
    }

    public function retrieveDatewiseController(Request $request)
    {
    //    dd(Carbon::parse($request->Date)->format('Y-m-d') );
        $controllers = RfidControl::all(['name', 'controller']);
        foreach ($controllers as $key => $control) {
            $att_rep = AttendReport::where([
                'SID' => $control->controller,
                'MID' => "mid_0000000",
                'RFID' => "rfid_0000000",
            ])->whereDate('created_at', Carbon::parse($request->Date)->format('Y-m-d') )
                ->orderBy('created_at', 'DESC')
                ->get();
          //  dd($att_rep);
            if ($att_rep) {
                $controllers[$key]->sync_at = $att_rep;
            } else {
                $controllers[$key]->sync_at = [];
            }
        }
        //  dd($controllers);
        return view('rfid.rfid-controller-status', [
            'controllers'   =>  $controllers,
            'show'   =>  1,
            'date'   => Carbon::parse($request->Date)->format('d-m-Y')
        ]);
    }
}

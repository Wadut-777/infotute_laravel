<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\RFID\RFIDController;
use App\Imports\HolidayImport;
use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicSession\SessionClass;
use App\models\Attendance\AttendanceStatus;
use App\models\Attendance\ManageAttendance;
use App\models\Attendance\StaffAttendance;
use App\models\Attendance\StudentAttendance;
use App\models\Attendance\TeacherAttendance;
use App\models\Clas;
use App\models\ClassSchedule\ClassSchedule;
use App\models\DynamicField;
use App\models\GroupType;
use App\models\Hrms\Leave;
use App\models\Library\LibrarySettings;
use App\models\Parents\ParentGuardian;
use App\models\RFID\RfidControl;
use App\models\Settings\EmptyTableMessage;
use App\models\Settings\Holiday;
use App\models\Settings\HolidayUsers;
use App\models\Settings\InstituteTiming;
use App\models\Settings\LeaveSetting;
use App\models\Settings\Module;
use App\models\Settings\OrganizationSettings;
use App\models\Settings\PasswordChangeSetting;
use App\models\Settings\TermCondition;
use App\models\Settings\WeeklyOff;
use App\models\SMS\CustomSMSTemplate;
use App\models\SMS\SMSCredit;
use App\models\SMS\SMSSettings;
use App\models\Students\AdmissionNoDynamic;
use App\models\Students\AdmittedStudent;
use App\models\Students\RollNoDynamic;
use App\models\Students\TcSerialNoDynamic;
use App\models\Subject\SubjectCategory;
use App\models\Teachers\Teacher;
use App\models\User\UserType;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use kcfinder\type_img;
use MaddHatter\LaravelFullcalendar\Calendar;
use App\Exports\HolidayExport;
use Maatwebsite\Excel\Facades\Excel;



class OrganizationSettingsController extends Controller{

    public function __construct(){
        $this->middleware(function ($request, $next) {
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            return $next($request);
        });
    }

    public function exportHoliday()
    {
        ob_end_clean();
        return Excel::download(new HolidayExport('all'), 'holiday.xlsx');
    }

    public function exportSample()
    {
        ob_end_clean();
        return Excel::download(new HolidayExport('sample'), 'sample.xlsx');
    }

    public function importHoliday(Request $request)
    {
        $type  =  new HolidayImport();
        Excel::import($type, request()->file('file'));
        $savedCount   =  $type->getRowCount();
        $unSavedRows  =  $type->getNotSavedCount();
        $unSavedRowsString  =   implode(",",$unSavedRows);
        return redirect()->back()->with([
            'success'   =>  "$savedCount user saved, row(s) no $unSavedRowsString unable to save",
            'saved'     =>  $savedCount,
            'unSaved'   =>  $unSavedRows
        ]);
     //   Excel::import(new HolidayImport, 'holiday.xlsx');
    }

    public function deleteHoliday(Request $request){
      //  dd($request->all());
        $date = Carbon::parse($request->date);
        $to_date = Carbon::parse($request->to_date);
        $dateAbiIterate = Carbon::parse($request->date);
        $diff_start_end = $date->diffInDays($to_date) + 1;
        $dayDate = [];
        for ($i = 0; $i < $diff_start_end; $i++) {
            $dayDate[] =  $dateAbiIterate->format('Y-m-d');
            $dateAbiIterate->addDay('1');
        }
        //dd($dayDate);
        DB::beginTransaction();
        try{
        if (Holiday::findOrFail($request->holiday_id)->delete()){

            $StudentAttendance = StudentAttendance::whereIn('attendance_date', $dayDate)->get();
            $TeacherAttendance = TeacherAttendance::whereIn('attendance_date', $dayDate)->get();
            $StaffAttendance = StaffAttendance::whereIn('attendance_date', $dayDate)->get();
         //   dd($StudentAttendance);
            foreach ($StudentAttendance as $Attendance){
                $attendance =  StudentAttendance::findOrfail($Attendance->id);
                $attendance->attendance_status_id =  $request->attendance_status;
                $attendance->update();
            }
            foreach ($TeacherAttendance as $Attendance){
                $attendance =  TeacherAttendance::findOrfail($Attendance->id);
                $attendance->attendance_status_id =  $request->attendance_status_tea;
                $attendance->update();
            }
            foreach ($StaffAttendance as $Attendance){
                $attendance =  StaffAttendance::findOrfail($Attendance->id);
                $attendance->attendance_status_id =  $request->attendance_status_staff;
                $attendance->update();
            }

        }
            DB::commit();
            return redirect()->back()->with([
                'success'   =>  "Holiday delete successful"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }

    }

    public function saveHoliday(Request $request){
        //dd($request->all());
        $request->validate([
            'holiday_name'  =>  'required',
            'holiday_date'  =>  'required',
            'holiday_date_end'  =>  'required',
            /*'holiday_for'  =>  'required',*/
        ]);

        $date = Carbon::parse($request->holiday_date);
        $to_date = Carbon::parse($request->holiday_date_end);
        $dateAbiIterate = Carbon::parse($request->holiday_date);
        $diff_start_end = $date->diffInDays($to_date) + 1;
        $dayDate = [];
        for ($i = 0; $i < $diff_start_end; $i++) {
            $dayDate[] =  $dateAbiIterate->format('Y-m-d');
            $dateAbiIterate->addDay('1');
        }

        DB::beginTransaction();
        try{
            $newHoliday = new Holiday;
            $newHoliday->title = $request->holiday_name;
            $newHoliday->description = $request->holiday_description;
            $newHoliday->date = $request->holiday_date;
            $newHoliday->end_date = $request->holiday_date_end;


            if ($request->holiday_for_tea == 'all_teacher') {
                $newHoliday->teacher_all = 1;
            } else {
                $newHoliday->teacher_all = 0;
            }
            if ($request->holiday_for_stu == 'all_student') {
                $newHoliday->student_all = 1;
            } else {
                $newHoliday->student_all = 0;
            }
            if ($request->holiday_for_sta == 'all_staff') {
                $newHoliday->staff_all = 1;
            } else{
                $newHoliday->staff_all = 0;
            }
            if ($request->holiday_for_tea == 'tea_category') {
                $newHoliday->teacher = 1;
            } else {
                $newHoliday->teacher = 0;
            }
            if ($request->holiday_for_stu == 'student') {
                $newHoliday->student = 1;
            } else {
                $newHoliday->student = 0;
            }
            if ($request->holiday_for_sta == 'sta_category') {
                $newHoliday->staff = 1;
            } else{
                $newHoliday->staff = 0;
            }
//dd($newHoliday);
            $newHoliday->save();

            if($request->class!=null){
                foreach ($request->class as $k => $type_id) {
                    //      dd('aaaaa');
                    if ($request->holiday_for_stu == 'student') {
                        $newHolidayUser = new HolidayUsers;
                        $newHolidayUser->holiday_id = $newHoliday->id;
                        $newHolidayUser->type = "class";
                        $newHolidayUser->type_id = $type_id;
                        //      dd($newHolidayUser);
                        $newHolidayUser->save();
                    }
                }

            }

            if($request->teacher!=null){
                foreach ($request->teacher as $k => $type_id) {
                    //      dd('aaaaa');
                    if ($request->holiday_for_tea == 'tea_category') {
                        $newHolidayUser = new HolidayUsers;
                        $newHolidayUser->holiday_id = $newHoliday->id;
                        $newHolidayUser->type = "category";
                        $newHolidayUser->type_id = $type_id;
                        //      dd($newHolidayUser);
                        $newHolidayUser->save();
                    }
                }

            }

            if($request->staff!=null){
                foreach ($request->staff as $k => $type_id) {
                    //      dd('aaaaa');
                    if ($request->holiday_for_sta == 'sta_category') {
                        $newHolidayUser = new HolidayUsers;
                        $newHolidayUser->holiday_id = $newHoliday->id;
                        $newHolidayUser->type = "category";
                        $newHolidayUser->type_id = $type_id;
                        //      dd($newHolidayUser);
                        $newHolidayUser->save();
                    }
                }

            }

            /*if ($request->holiday_date_end==null) {
                if (!Holiday::where('date', Carbon::parse($request->holiday_date)->format('Y-m-d'))->exists()) {
                    $newHoliday = new Holiday;
                    $newHoliday->title = $request->holiday_name;
                    $newHoliday->description = $request->holiday_description;
                    $newHoliday->date = $request->holiday_date;
                    $newHoliday->save();
                }
            }
            else{
                //date range
                $startDate  =   Carbon::parse($request->holiday_date);
                $endDate  =   Carbon::parse($request->holiday_date_end);
                if ($startDate->lt($endDate)){
    //                dd($startDate,$endDate);
                    while ($startDate->lte($endDate)){
                        if (!Holiday::where('date', $startDate->format('Y-m-d'))->exists()) {
                            $newHoliday = new Holiday;
                            $newHoliday->title = $request->holiday_name;
                            $newHoliday->description = $request->holiday_description;
                            $newHoliday->date = $startDate->format('Y-m-d');
                            $newHoliday->save();
                        }
                        $startDate->addDay(1);
                    }
                }
                else{
                    return redirect()->back()->with([
                        'error'   =>  "End date should be greater then start date"
                    ]);
                }
            }*/
            $std_attendance = StudentAttendance::join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                ->where([
                /*'student_attendances.attendance_date' => $request->holiday_date,*/
                'attendance_statuses.status_code' => 'A',
                'attendance_statuses.type' => 'student',
            ])
                ->whereIn('student_attendances.attendance_date', $dayDate)
                ->get(['student_attendances.*']);
//dd($std_attendance);
            $tea_attendance = TeacherAttendance::join('attendance_statuses','attendance_statuses.id','teacher_attendances.attendance_status_id')
                ->where([
                'attendance_statuses.status_code' => 'A',
                'attendance_statuses.type' => 'teacher',
                /*'teacher_attendances.attendance_date' => $request->holiday_date*/
            ])
                ->whereIn('teacher_attendances.attendance_date', $dayDate)
                ->get(['teacher_attendances.*']);
            $sta_attendance = StaffAttendance::join('attendance_statuses','attendance_statuses.id','staff_attendances.attendance_status_id')
                ->where([
                    'attendance_statuses.status_code' => 'A',
                    'attendance_statuses.type' => 'staff',
                    /*'staff_attendances.attendance_date' => $request->holiday_date*/
                ])
                ->whereIn('staff_attendances.attendance_date', $dayDate)
                ->get(['staff_attendances.*']);
            $attendance_status_std = AttendanceStatus::where([
                'status_code' => 'H',
                'type'        => 'student',
            ])->first();
            $attendance_status_tea = AttendanceStatus::where([
                'status_code' => 'H',
                'type'        => 'teacher',
            ])->first();
            $attendance_status_sta = AttendanceStatus::where([
                'status_code' => 'H',
                'type'        => 'staff',
            ])->first();
            // dd($std_attendance);
            foreach ($std_attendance as $std){
                $attendance =  StudentAttendance::findOrfail($std->id);
                $attendance->attendance_status_id =  $attendance_status_std->id;
                $attendance->update();
            }
            foreach ($tea_attendance as $tea){
                $attendance =  TeacherAttendance::findOrfail($tea->id);
                $attendance->attendance_status_id =  $attendance_status_tea->id;
                $attendance->update();
            }
            foreach ($sta_attendance as $sta){
                $attendance =  StaffAttendance::findOrfail($sta->id);
                $attendance->attendance_status_id =  $attendance_status_sta->id;
                $attendance->update();
            }

            DB::commit();
            return redirect()->back()->with([
                'success'   =>  "Holiday saved successful"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function updateHoliday(Request $request){
  //      dd($request->all());
        $request->validate([
            'holiday_name_update'  =>  'required',
            'holiday_date_update'  =>  'required',
            'holiday_date_end_update'  =>  'required',
        ]);

        $date = Carbon::parse($request->date_update);
        $to_date = Carbon::parse($request->to_date_update);
        $date_update = Carbon::parse($request->holiday_date_update);
        $to_date_update = Carbon::parse($request->holiday_date_end_update);
        $dateAbiIterate = Carbon::parse($request->holiday_date_update);
        $dateAbiIterate2 = Carbon::parse($request->date_update);
        $dateAbiIterate3 = Carbon::parse($request->to_date_update);
        $diff_start_end = $date_update->diffInDays($to_date_update) + 1;
        $diff_start = $date_update->diffInDays($date);
        $diff_end = $to_date_update->diffInDays($to_date);
      //  dd($dateAbiIterate3);

        $dayDate = [];
        for ($i = 0; $i < $diff_start_end; $i++) {
            $dayDate[] =  $dateAbiIterate->format('Y-m-d');
            $dateAbiIterate->addDay('1');
        }

        DB::beginTransaction();
        try{
            $Holiday =  Holiday::findOrFail($request->holiday_id_update);
            $Holiday->title = $request->holiday_name_update;
            $Holiday->description = $request->holiday_description_update;
            $Holiday->date = $request->holiday_date_update;
            $Holiday->end_date = $request->holiday_date_end_update;
            $Holiday->update();

            if($date_update > $date){
                $dayDateStart = [];
                for ($i = 0; $i < $diff_start; $i++) {
                    $dayDateStart[] =  $dateAbiIterate2->format('Y-m-d');
                    $dateAbiIterate2->addDay('1');
                }
                $std_attendance = StudentAttendance::join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                    ->where([
                        'attendance_statuses.status_code' => 'H',
                        'attendance_statuses.type' => 'student',
                    ])
                    ->whereIn('student_attendances.attendance_date', $dayDateStart)
                    ->get(['student_attendances.*']);
//dd($std_attendance);
                $tea_attendance = TeacherAttendance::join('attendance_statuses','attendance_statuses.id','teacher_attendances.attendance_status_id')
                    ->where([
                        'attendance_statuses.status_code' => 'H',
                        'attendance_statuses.type' => 'teacher',
                    ])
                    ->whereIn('teacher_attendances.attendance_date', $dayDateStart)
                    ->get(['teacher_attendances.*']);
                $sta_attendance = StaffAttendance::join('attendance_statuses','attendance_statuses.id','staff_attendances.attendance_status_id')
                    ->where([
                        'attendance_statuses.status_code' => 'H',
                        'attendance_statuses.type' => 'staff',
                    ])
                    ->whereIn('staff_attendances.attendance_date', $dayDateStart)
                    ->get(['staff_attendances.*']);

                // dd($std_attendance);
                foreach ($std_attendance as $std){
                    $attendance =  StudentAttendance::findOrfail($std->id);
                    $attendance->attendance_status_id =  $request->attendance_status;
                    $attendance->update();
                }
                foreach ($tea_attendance as $tea){
                    $attendance =  TeacherAttendance::findOrfail($tea->id);
                    $attendance->attendance_status_id =  $request->attendance_status_tea;
                    $attendance->update();
                }
                foreach ($sta_attendance as $sta){
                    $attendance =  StaffAttendance::findOrfail($sta->id);
                    $attendance->attendance_status_id =  $request->attendance_status_staff;
                    $attendance->update();
                }
            }
            elseif ($to_date > $to_date_update){
                $dayDateEnd = [];
                for ($i = 0; $i < $diff_end; $i++) {
                    $dayDateEnd[] =  $dateAbiIterate3->format('Y-m-d');
                    $dateAbiIterate3->subDay('1');
                }
                $std_attendance = StudentAttendance::join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                    ->where([
                        'attendance_statuses.status_code' => 'H',
                        'attendance_statuses.type' => 'student',
                    ])
                    ->whereIn('student_attendances.attendance_date', $dayDateEnd)
                    ->get(['student_attendances.*']);
//dd($std_attendance);
                $tea_attendance = TeacherAttendance::join('attendance_statuses','attendance_statuses.id','teacher_attendances.attendance_status_id')
                    ->where([
                        'attendance_statuses.status_code' => 'H',
                        'attendance_statuses.type' => 'teacher',
                    ])
                    ->whereIn('teacher_attendances.attendance_date', $dayDateEnd)
                    ->get(['teacher_attendances.*']);
                $sta_attendance = StaffAttendance::join('attendance_statuses','attendance_statuses.id','staff_attendances.attendance_status_id')
                    ->where([
                        'attendance_statuses.status_code' => 'H',
                        'attendance_statuses.type' => 'staff',
                    ])
                    ->whereIn('staff_attendances.attendance_date', $dayDateEnd)
                    ->get(['staff_attendances.*']);

                foreach ($std_attendance as $std){
                    $attendance =  StudentAttendance::findOrfail($std->id);
                    $attendance->attendance_status_id =  $request->attendance_status;
                    $attendance->update();
                }
                foreach ($tea_attendance as $tea){
                    $attendance =  TeacherAttendance::findOrfail($tea->id);
                    $attendance->attendance_status_id =  $request->attendance_status_tea;
                    $attendance->update();
                }
                foreach ($sta_attendance as $sta){
                    $attendance =  StaffAttendance::findOrfail($sta->id);
                    $attendance->attendance_status_id =  $request->attendance_status_staff;
                    $attendance->update();
                }
            }
            else{
                if($request->type == "absent"){
                    $std_attendance = StudentAttendance::join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                        ->where([
                            'attendance_statuses.status_code' => 'A',
                            'attendance_statuses.type' => 'student',
                        ])
                        ->whereIn('student_attendances.attendance_date', $dayDate)
                        ->get(['student_attendances.*']);
//dd($std_attendance);
                    $tea_attendance = TeacherAttendance::join('attendance_statuses','attendance_statuses.id','teacher_attendances.attendance_status_id')
                        ->where([
                            'attendance_statuses.status_code' => 'A',
                            'attendance_statuses.type' => 'teacher',
                        ])
                        ->whereIn('teacher_attendances.attendance_date', $dayDate)
                        ->get(['teacher_attendances.*']);
                    $sta_attendance = StaffAttendance::join('attendance_statuses','attendance_statuses.id','staff_attendances.attendance_status_id')
                        ->where([
                            'attendance_statuses.status_code' => 'A',
                            'attendance_statuses.type' => 'staff',
                        ])
                        ->whereIn('staff_attendances.attendance_date', $dayDate)
                        ->get(['staff_attendances.*']);
                    $attendance_status_std = AttendanceStatus::where([
                        'status_code' => 'H',
                        'type'        => 'student',
                    ])->first();
                    $attendance_status_tea = AttendanceStatus::where([
                        'status_code' => 'H',
                        'type'        => 'teacher',
                    ])->first();
                    $attendance_status_sta = AttendanceStatus::where([
                        'status_code' => 'H',
                        'type'        => 'staff',
                    ])->first();
                    // dd($std_attendance);
                    foreach ($std_attendance as $std){
                        $attendance =  StudentAttendance::findOrfail($std->id);
                        $attendance->attendance_status_id =  $attendance_status_std->id;
                        $attendance->update();
                    }
                    foreach ($tea_attendance as $tea){
                        $attendance =  TeacherAttendance::findOrfail($tea->id);
                        $attendance->attendance_status_id =  $attendance_status_tea->id;
                        $attendance->update();
                    }
                    foreach ($sta_attendance as $sta){
                        $attendance =  StaffAttendance::findOrfail($sta->id);
                        $attendance->attendance_status_id =  $attendance_status_sta->id;
                        $attendance->update();
                    }
                }
                elseif ($request->type == "all"){
                    $std_attendance = StudentAttendance::whereIn('attendance_date', $dayDate)->get();
                    $tea_attendance = TeacherAttendance::whereIn('attendance_date', $dayDate)->get();
                    $sta_attendance = StaffAttendance::whereIn('attendance_date', $dayDate)->get();

                    $attendance_status_std = AttendanceStatus::where([
                        'status_code' => 'H',
                        'type'        => 'student',
                    ])->first();
                    $attendance_status_tea = AttendanceStatus::where([
                        'status_code' => 'H',
                        'type'        => 'teacher',
                    ])->first();
                    $attendance_status_sta = AttendanceStatus::where([
                        'status_code' => 'H',
                        'type'        => 'staff',
                    ])->first();
                    // dd($std_attendance);
                    foreach ($std_attendance as $std){
                        $attendance =  StudentAttendance::findOrfail($std->id);
                        $attendance->attendance_status_id =  $attendance_status_std->id;
                        $attendance->update();
                    }
                    foreach ($tea_attendance as $tea){
                        $attendance =  TeacherAttendance::findOrfail($tea->id);
                        $attendance->attendance_status_id =  $attendance_status_tea->id;
                        $attendance->update();
                    }
                    foreach ($sta_attendance as $sta){
                        $attendance =  StaffAttendance::findOrfail($sta->id);
                        $attendance->attendance_status_id =  $attendance_status_sta->id;
                        $attendance->update();
                    }
                }
            }
            DB::commit();
            return redirect()->back()->with([
                'success'   =>  "Holiday saved successful"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function saveHolidayDatewise(Request $request){

        $date = Carbon::parse($request->date);
        $to_date = Carbon::parse($request->toDate);
        $dateAbiIterate = Carbon::parse($request->date);
        $diff_start_end = $date->diffInDays($to_date) + 1;
        $dayDate = [];
        for ($i = 0; $i < $diff_start_end; $i++) {
            $dayDate[] =  $dateAbiIterate->format('Y-m-d');
            $dateAbiIterate->addDay('1');
        }
//dd($dayDate);

        $std_attendance = StudentAttendance::join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                ->where([
                    'attendance_statuses.status_code' => 'H',
                    'attendance_statuses.type' => 'student',
                    ])
                ->whereIn('student_attendances.attendance_date', $dayDate)
                ->get(['student_attendances.*']);
//dd($std_attendance);

            $attendance_status_std = AttendanceStatus::where([
                'status_code' => 'A',
                'type'        => 'student',
            ])->first();

            foreach ($std_attendance as $std){
                $attendance =  StudentAttendance::findOrfail($std->id);
                $attendance->attendance_status_id =  $attendance_status_std->id;
                $attendance->update();
            }

        echo "end";

    }

    public function holidays(){
        $Session = AcademicSession::where(['id' => $this->currentSessionId])->first();
        $allHolidays   =   Holiday::whereBetween('date', [$Session->start_date, $Session->end_date])->orderBy('date','ASC')->get();
        //dd($allHolidays);
        $allClass =  Clas::join('session_classes','session_classes.class_id','classes.id')
        ->where([
            'session_classes.acc_session_id' => $this->currentSessionId,
            'classes.status' => 'active',
            'classes.deleted_at' => null,
            'session_classes.deleted_at' => null,
        ])->orderBy('classes.name', 'asc')->get();

        $staff_category = UserType::where(['user_type' => 'staff'])->get();
        $teacher_category = UserType::where(['user_type' => 'teacher'])->get();


            $holiday_class = HolidayUsers::join('classes','classes.id','holiday_users.type_id')
            ->where([
                'holiday_users.type' => 'class',
            ])->get(['holiday_users.holiday_id','classes.name','classes.code']);

//dd($holiday_class);

        $holiday_teacher = HolidayUsers::join('user_types','user_types.id','holiday_users.type_id')
            ->where([
                'holiday_users.type' => 'teacher',
                'user_types.user_type' => 'teacher',
            ])
            ->get();
        $holiday_staff = HolidayUsers::join('user_types','user_types.id','holiday_users.type_id')
            ->where([
                'holiday_users.type' => 'staff',
                'user_types.user_type' => 'staff',
            ])
            ->get();

        $AttendanceStatus = AttendanceStatus::where(['type' => 'student'])->get();
        $AttendanceStatusTeacher = AttendanceStatus::where(['type' => 'teacher'])->get();
        $AttendanceStatusStaff = AttendanceStatus::where(['type' => 'staff'])->get();
        //dd($allClass);

        //dd($allHolidays);
//        foreach ($allHolidays as $singleHoliday){
//            $events[]=Calendar::event(
//                "$singleHoliday->title",
//                true,
//                "$singleHoliday->date",
//                "$singleHoliday->date",
//                "holiday"."$singleHoliday->id",
//                [
//                    /*'url' => "if confirm('delete?'){ route('holidays') }",*/
//                    'color' =>  "#FF0000"
//                ]
//
//            );
//        }
//        $calendar=\Calendar::addEvents($events)
//            ->setOPtions([
//                'firstday'=>1
//            ])->setCallbacks([
//                //'eventClick' => "function(event) { if(confirm('Do you want to delete ? ')) { alert(event.id) }}",
//            ]);
        /*dd((object)$events);
        $myEvents   =   [
            {"id"   =  "holiday1","title":"Republic Day","allDay":true,"start":"2021-01-26T00:00:00+05:30","end":"2021-01-26T00:00:00+05:30","color":"#FF0000"},
                    {"id":"holiday2","title":"Holiday 1","allDay":true,"start":"2021-02-01T00:00:00+05:30","end":"2021-02-01T00:00:00+05:30","color":"#FF0000"}
                    ];*/
   /*    return view('settings.holidays',[
            //'calendar'          =>  $calendar,
            //'events'            =>  (object)$events,
            'allHolidays'       =>  $allHolidays,
        ]); */
        return view('settings.holidays_new',[
            //'calendar'          =>  $calendar,
            //'events'            =>  (object)$events,
            'allHolidays'        =>  $allHolidays,
            'allClass'           =>  $allClass,
            'staff_category'     =>  $staff_category,
            'teacher_category'   =>  $teacher_category,
            'holiday_class'      =>  $holiday_class,
            'holiday_teacher'    =>  $holiday_teacher,
            'holiday_staff'      =>  $holiday_staff,
            'AttendanceStatus'      =>  $AttendanceStatus,
            'AttendanceStatusTeacher'      =>  $AttendanceStatusTeacher,
            'AttendanceStatusStaff'      =>  $AttendanceStatusStaff,
        ]);
    }

    public function updateAccStructure(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try{
            $enable =   "false";
            if ($request->enable){
                $enable =   "true";
            }

            OrganizationSettings::where('key',$request->type)->update(['value'=>$enable]);
            DB::commit();
            //academic structure
            $keys   =   ['inst_academic_department','inst_academic_course','inst_academic_specialization','inst_academic_subject_credit'];
            $allSettings    =   OrganizationSettings::whereIn('key',$keys)
                ->get(['key','value']);
           // dd($allSettings);
            $settings       =   [];
            foreach ($allSettings as $setting){
                $sinSet[$setting->key]   =   $setting->value;
                $settings     =   $sinSet;
            }
            $objSettings    =   (object)$settings;
            Session::put('acc_structure', $objSettings);
            //dd(Session::get('acc_structure'));
            return response()->json([
                'status'    =>  "success"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error'
            ]);
        }
    }

    public function accStructure(){
        $keys   =   ['inst_academic_department','inst_academic_course','inst_academic_specialization','inst_academic_subject_credit'];
        $allSettings    =   OrganizationSettings::whereIn('key',$keys)
                            ->get(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;
        //dd($objSettings);
   /*     return view('settings.acc_structure',[
            'settings'  =>  $objSettings
        ]);   */

        return view('settings.acc_structure_new',[
            'settings'  =>  $objSettings
        ]);
    }

    public function updateModulesStatus(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            $checkModule    =   Module::where('name',$request->module_name)->first();
            if ($checkModule){
                if ($request->check){
                    $enable =   1;
                }
                else{
                    $enable =   0;
                }
                if ($request->module_name==$request->type_name){
                    $checkModule->enable    =   $enable;
                }
                else{
                    $type   =   $request->type_name;
                    $checkModule->$type   =   $enable;
                }
                $checkModule->update();
            }
            DB::commit();
            return response()->json([
                'status'   =>   "success",
                'message'   =>   "Successful",
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'   =>   "error",
                'message'   =>   $e,
            ]);
        }
    }

    public function updateOrganizationProfile(Request $request){
//        dd($request->all());
        $request->validate([
            'inst_name'                  =>  'required',
            'inst_short_code'            =>  'required',
            'inst_address'               =>  'required',
            'inst_school_code'           =>  'required',
            'inst_country'               =>  'required|alpha',
            'inst_phone_country_code'    =>  'required',
            'inst_postcode'              =>  'required|numeric|digits:6',
            'inst_email'                 =>  'required|email',
            'inst_phone'                 =>  'required|numeric|digits:10',
            'inst_timezone'              =>  'required',
            'inst_dateformat'            =>  'required',
            'inst_timeformat'            =>  'required',
            'inst_currency'              =>  'required|alpha',
            'inst_background_color_code' =>  'required',
        ]);
        try{
            $allTextValues  =   $request->except('_token','_method','inst_logo','inst_loginscreen','inst_loginscreenvideo','inst_text_brand');
            $allImgVideo    =   $request->all('inst_logo','inst_loginscreen','inst_loginscreenvideo','inst_app_logo','inst_app_screen','inst_text_brand','inst_invoice_header','inst_invoice_footer');
//            dd($allTextValues,$allImgVideo);
            DB::beginTransaction();
            foreach ($allTextValues as $sinKey=>$sinVal){
                $check  =   OrganizationSettings::where('key',$sinKey)->first();
                //dd($check);
                if ($check<>null){
                    $check->value   =   $sinVal;
                    $check->update();
                }
                else{
                    $newSetting =   new OrganizationSettings();
                    $newSetting->key    =   $sinKey;
                    $newSetting->value    =   $sinVal;
                    $newSetting->save();
                }
            }
            //images & videos
            foreach ($allImgVideo as $sinKey=>$sinVal){
                //dd($sinVal);
                if ($sinVal<>null){
                    $check  =   OrganizationSettings::where('key',$sinKey)->first();
                    //dd($check);
                    if ($check<>null){
                        $done   =   false;
                        if ($sinKey=="inst_logo"){
                            /*$request->validate([
                                'inst_logo' =>  'mimes:jpg,jpeg,png,png|size:500'
                            ]);*/
                            $done   =   true;

                        }
                        elseif ($sinKey=="inst_text_brand"){
                            /*$request->validate([
                                'inst_logo' =>  'mimes:jpg,jpeg,png,png|size:500'
                            ]);*/
                            $done   =   true;

                        }
                        elseif ($sinKey=="inst_app_logo"){
                            /*$request->validate([
                                'inst_logo' =>  'mimes:jpg,jpeg,png,png|size:500'
                            ]);*/
                            $done   =   true;

                        }
                        elseif ($sinKey=="inst_loginscreen"){
                            /*$request->validate([
                                'inst_loginscreen' =>  'mimes:jpg,jpeg,png|png,size:500'
                            ]);*/
                            $done   =   true;
                        }
                        elseif ($sinKey=="inst_app_screen"){
                            /*$request->validate([
                                'inst_loginscreen' =>  'mimes:jpg,jpeg,png|png,size:500'
                            ]);*/
                            $done   =   true;
                        }
                        elseif ($sinKey=="inst_loginscreenvideo"){
                            //dd($sinVal);
                            /*$request->validate([
                                'inst_loginscreenvideo' =>  'mimes:avi,mp4'
                            ]);*/
                            dd('aa');
                            $done   =   true;
                        }
                        elseif ($sinKey=="inst_invoice_header"){
                            $done   =   true;
                        }
                        elseif ($sinKey=="inst_invoice_footer"){
                            $done   =   true;
                        }
                        else{}
                        if ($done){
                            $mypath = Storage::putFile('public/Settings/OrganizationProfile', $request->$sinKey);
                            $image_unique_id = explode('/', trim($mypath, '/'))[3];
                            $check->value   =   $image_unique_id;
                            $check->update();
                        }
                    }
                    else{
                        $mypath = Storage::putFile('public/Settings/OrganizationProfile', $request->$sinKey);
                        $image_unique_id = explode('/', trim($mypath, '/'))[3];
                        $newSetting =   new OrganizationSettings();
                        $newSetting->key    =   $sinKey;
                        $newSetting->value    =   $image_unique_id;
                        $newSetting->save();
                    }
                }
            }
            //dd('success');
            $keys    =   ['inst_academic_department','inst_academic_course','inst_academic_specialization','inst_academic_subject_credit'];
            $allSettings    =   OrganizationSettings::whereIn('key',$keys)
                ->get(['key','value']);
            $settings       =   [];
            foreach ($allSettings as $setting){
                $sinSet[$setting->key]   =   $setting->value;
                $settings     =   $sinSet;
            }
            $objSettings    =   (object)$settings;
            \Illuminate\Support\Facades\Session::put('acc_structure', $objSettings);

            $allSchool    =   OrganizationSettings::all(['key','value']);
            $school      =   [];
            foreach ($allSchool as $settings){
                $sinSet[$settings->key]   =   $settings->value;
                $school                =   $sinSet;
            }
            $objSchool   =   (object)$school;
            \Illuminate\Support\Facades\Session::put('acc_school', $objSchool);
            DB::commit();
            return redirect()->back()->with('success',"Organization profile saved successfully");
        }
        catch (\Exception $e){
            //dd($e);
            DB::rollBack();
            return redirect()->back()->with('error',$e);
        }
    }

    public function organizationSettings(Request $request)
    {
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;
     //   dd($objSettings->inst_name);
    /*    return view('settings.set_manage_profile',[
            'settings'  =>  $objSettings
        ]); */
        return view('settings.set_manage_profile_new',[
            'settings'  =>  $objSettings
        ]);
    }

    public function passwordChangeSetting(){
        $PasswordChangeSetting    =   PasswordChangeSetting::first();
        return view('settings.password-change-setting',[
            'PasswordChangeSetting'  =>  $PasswordChangeSetting
        ]);
    }

    public function setBilling(Request $request){
 //       return view('settings.set_billing');
        return view('settings.set_billing_new');
    }

    public function setImpoxpo(Request $request){
    //    return view('settings.set_impo_export');
        return view('settings.set_impo_export_new');
    }

    public function setStdalert(Request $request){
    //    return view('settings.set_std_alert');
        return view('settings.set_std_alert_new');
    }

    public function setEmailTemplate(Request $request){
    //    return view('settings.set_email_template');
        return view('settings.set_email_template_new');
    }

    public function setModules(Request $request){
        $allModules =  Module::all(['id','name','enable','admin','student','teacher','staff','parent']);
        $modules    =  [];
        foreach ($allModules as $module){
            $sinMod[$module->name]   =   (object)[
                'id'        =>  $module->id,
                'name'      =>  $module->name,
                'enable'    =>  $module->enable,
                'type'      =>  (object)[
                                    'admin'    =>  $module->admin,
                                    'student'  =>  $module->student,
                                    'teacher'  =>  $module->teacher,
                                    'staff'    =>  $module->staff,
                                    'parent'   =>  $module->parent,
                                ]
            ];
            $modules     =   $sinMod;
        }
        $objModules    =   (object)$modules;
        //dd($objModules);
        //dd($objModules->academic->name,$objModules,$modules);
     /*   return view('settings.set_modules',[
            'modules'   =>  $objModules
        ]);  */
        return view('settings.set_modules_new',[
            'modules'   =>  $objModules
        ]);
    }

    public function setApis(Request $request){
     //   return view('settings.set_apis');
        return view('settings.set_apis_new');
    }


    public function subjCategory(){
        $allCategories   =   SubjectCategory::orderBy('category_name','ASC')->get();


     /*   return view('settings.subject_category',[
            //'calendar'          =>  $calendar,
            //'events'            =>  (object)$events,
             'allCategories'       =>  $allCategories,
        ]); */
        return view('settings.subject_category_new',[
            //'calendar'          =>  $calendar,
            //'events'            =>  (object)$events,
            'allCategories'       =>  $allCategories,
        ]);
    }

    public function saveSubjectCategory(Request $request){
        $request->validate([
            'category_name'  =>  'required',
            'category_code'  =>  'required|unique:subject_categories,category_short_code',
        ]);
        $newCategory =   new SubjectCategory;
        $newCategory->category_name        =   $request->category_name;
        $newCategory->category_short_code  =   $request->category_code;
        $newCategory->save();
        return redirect()->back()->with([
            'success'   =>  "Subject saved successful"
        ]);
    }

    public function deleteSubCategory(Request $request){
        $check_category_at_cls_sub_cat = DB::table('class_subject_categories')
                                        ->where('subject_category_id', $request->sub_category_id)
                                        ->first();
        //dd($check_category_at_cls_sub_cat);

        if (!$check_category_at_cls_sub_cat){

            SubjectCategory::findOrFail($request->sub_category_id)->delete();
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Subject Category Deleted Successful"
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'   =>  "Category is already assigned"
            ]);
        }
    }

    public function changeAcademicSession(){
        $acc_session    =   AcademicSession::all();
        $session_id =   Session::get('acc_session');
        $acc_session_name   =   "";
        if ($session_id<>null||$session_id<>'') {
            $acc_session_name = AcademicSession::findOrfail($session_id, ['session_name']);
        }
//        dd($session_id);
//        dd($acc_session);
    /*    return view('settings.academic_session',[
            'acc_session'   =>  $acc_session
        ]); */
        return view('settings.academic_session_new',[
            'acc_session'   =>  $acc_session,
            'acc_session_name'  =>  $acc_session_name
        ]);
    }

    public function updateCurrentSession(Request $request){
//        dd($request->all());
        \Illuminate\Support\Facades\Session::put('acc_session', $request->session_id);
        return redirect()->back()->with('success','updates');
    }

    public function termsConditions(){
        $myvalue    =   "";
        $check_id = null;
        $check  =   TermCondition::first();
//        dd($check->value);
        if ($check){
            $myvalue    =   $check->value;
            $check_id   =  $check->id;
        }
//       dd($myvalue);
        return view('settings.terms_conditions',[
            'myvalue'   =>  $myvalue,
            'check_id'   =>  $check_id,
        ]);
    }

    public function updateTermsConditions(Request $request){
//        dd($request->all());
        $request->validate([
            'terms_conditions'  =>  'required'
        ]);
//        dd(TermCondition::first());
        $check  =   TermCondition::first();
        if ($check){
            $check->value   =   $request->terms_conditions;
            $check->update();
        }
        else{
            $newTerms   =   new TermCondition();
            $newTerms->value    =   $request->terms_conditions;
            $newTerms->save();
        }
        return redirect()->back()->with('success','Updated successfully');
    }

    public function emptyTableMessage(){
        $allEmptyTableMessage   =   EmptyTableMessage::all(['id','message','empty_image']);
       /* return view('settings.empty_table_message',[
            'allEmptyTableMessage'  =>  $allEmptyTableMessage
        ]);*/
        return view('settings.empty_table_message_new',[
            'allEmptyTableMessage'  =>  $allEmptyTableMessage
        ]);
    }

    public function saveEmptyTableMessage(Request $request){
        $request->validate([
           'message'    =>  'required',
           'message_file'    =>  'required',
        ]);
        $mypath = Storage::putFile('public/Settings/empty_message', $request->message_file);
        $image_unique_id = explode('/', trim($mypath, '/'))[3];
        $saveMessage    =   new EmptyTableMessage();
        $saveMessage->message       =   $request->message;
        $saveMessage->empty_image   =   $image_unique_id;
        $saveMessage->save();

        return redirect()->back()->with('success','Message Saved Successfully');
    }

    public function deleteEmptyMessage(Request $request){
        $check  =   EmptyTableMessage::findOrFail($request->message_id);
        if ($check){
            $check->delete();
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Message deleted successfully"
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'   =>  "Message not found"
            ]);
        }
    }

    public function smsModule(){
        $getSMSValue    =   SMSSettings::first();
        $sms_value  =   null;
        $sms_status  =   null;
        if ($getSMSValue){
            $sms_value  =   $getSMSValue->total_sms;
            $sms_status  =   $getSMSValue->status;
        }
        $allSMSTemplates    =   CustomSMSTemplate::all(['id','title','template',]);

        $smscredit   =    SMSCredit::join('logins','logins.id','s_m_s_credits.add_by_id')->get();

        $student = MyHelper::singleUserDetail('','student');
//dd($student);
       /* return view('settings.sms-module',[
            'sms_value' =>  $sms_value,
            'sms_status'    =>  $sms_status,
            'allSMSTemplates'   =>  $allSMSTemplates
        ]);*/
        return view('settings.sms-module_new',[
            'sms_value'         =>  $sms_value,
            'sms_status'        =>  $sms_status,
            'allSMSTemplates'   =>  $allSMSTemplates,
            'smscredit'         =>  $smscredit,
            'student'           =>  $student,
        ]);
    }

    public function updateSmsCount(Request $request){
//        dd($request->all());
        $getSMSValue    =   SMSSettings::first();
        if ($getSMSValue){
            $getSMSValue->total_sms =   $request->sms_count;
            $getSMSValue->update();
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Updated Successfully"
            ]);
        }
        else{
            $newSMSSetting  =   new SMSSettings();
            $newSMSSetting->total_sms  =   $request->sms_count;
            $newSMSSetting->status  =   0;
            $newSMSSetting->save();
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Updated Successfully"
            ]);
        }
    }

    public function updateSmsStatus(Request $request){
        $getSMSValue    =   SMSSettings::first();
        if ($getSMSValue){
            if ($getSMSValue->status==1) {
                $getSMSValue->status =   0;
            }
            else{
                $getSMSValue->status =   1;
            }
            $getSMSValue->update();
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Updated Successfully"
            ]);
        }
        else{
            $newSMSSetting  =   new SMSSettings();
            $newSMSSetting->total_sms  =   0;
            $newSMSSetting->status  =   1;
            $newSMSSetting->save();
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Updated Successfully"
            ]);
        }
    }

    public function saveSmsTemplate(Request $request){
        //dd($request->all());
        $request->validate([
            'title' =>  "required",
            'template'  =>  'required'
        ]);
        $newTemplate    =   new CustomSMSTemplate();
        $newTemplate->title     =   $request->title;
        $newTemplate->template  =   $request->template;
        if ($newTemplate->save()){
            return redirect()->back()->with('success','Template created successfully');
        }
        return redirect()->back()->with('error',"Error in saving");
    }

    public function deleteCustomTemplate(Request $request){
        if (CustomSMSTemplate::destroy($request->templateId)){
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Template deleted successfully"
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'   =>  "Failed to delete Template"
            ]);
        }
    }

    public function weeklyOff(Request $request){
        $allClass =  Clas::where('status','=','active')->orderBy('name', 'asc')->get();
        $sessionClass              =  SessionClass::where([
//            ['acc_session_id',14]
            ['acc_session_id',$this->currentSessionId]
        ])->get(['class_id']);
     //   dd($sessionClass);
        $weekly_off = WeeklyOff::where('status','=','active')->get();
        $staff_category = UserType::where(['user_type' => 'staff'])->get();
        $teacher_category = UserType::where(['user_type' => 'teacher'])->get();

        $teacher = WeeklyOff::where([
            'type'=>'teacher'
        ])->get(['day']);
//        dd($teacher);
        $staff = WeeklyOff::where([
            'type'=>'staff'
        ])->get(['day']);
        $classes = WeeklyOff::where([
            'type'=>'class'
        ])->get(['day','type_id']);
       /* $users = collect(['name' => 'John Doe', 'email' => 'johndoe@example.com']);

        $users->contains('John Doe');
       dd($classes->contains(["day" => "monday","type_id" => 46]),$classes);*/
        //       dd($classes);
        return view('settings.weekly_off',[
            'allClass'   =>    $allClass,
            'weekly_off'   =>    $weekly_off,
            'sessionClass'   =>    $sessionClass,
            'teacher'   =>    $teacher,
            'classes'   =>  $classes,
            'staff'   =>  $staff,
            'teacher_category'   =>  $teacher_category,
            'staff_category'   =>  $staff_category,
        ]);
    }

    public function saveWeeklyOff(Request $request)
    {
        $enable =   "false";
        if ($request->enable){
            $enable =   "true";
        }

        if (!WeeklyOff::where([
            'day'=> $request->day,
            'type'=> $request->type,
            'type_id'=> $request->type_id,
            'acc_session_id'=> $this->currentSessionId
        ])->exists()) {
            $newweeklyOff = new WeeklyOff;
            $newweeklyOff->day = $request->day;
            $newweeklyOff->type = $request->type;
            $newweeklyOff->type_id = $request->type_id;
            $newweeklyOff->acc_session_id = $this->currentSessionId;
            $newweeklyOff->save();
        }
        return redirect()->back()->with([
            'success'   =>  "Updated Successfully"
        ]);
    }

    public function leaveSetting(){

        $allClass =  Clas::where('status','=','active')->orderBy('name', 'asc')->get();
        //dd($allClass);
        $sessionClass              =  SessionClass::where([
//            ['acc_session_id',14]
            ['acc_session_id',$this->currentSessionId]
        ])->get(['class_id']);

    //dd($sessionClass);
        $newleave = LeaveSetting::leftjoin('logins as log','leave_settings.verify_by_id','=','log.id')
            ->leftjoin('classes as clas','leave_settings.type_id','=','clas.id')
            ->select('leave_settings.id as leave_id', 'leave_settings.min as min','leave_settings.max as max','leave_settings.type as type','leave_settings.type_id as type_id','log.user_type as user_type','log.user_id as user_id','leave_settings.verify_by_id','leave_settings.cls_sub_teacher_verify as cls_sub_teacher_verify','clas.name as class_name','leave_settings.level','leave_settings.leave_id')
            ->get();
        //dd($newleave);

        $manageAttendance       =   ManageAttendance::where([
            'type'  =>  "student",
            'acc_session_id'    =>  $this->currentSessionId
        ])->first(['subject_wise']);
        $staff_category = UserType::where(['user_type' => 'staff'])->get();
        $teacher_category = UserType::where(['user_type' => 'teacher'])->get();
        $allLeave = Leave::where(['status' => 'active', 'deleted_at' => null])->get();

        return view('settings.leave_setting',[
            'allClass'           => $allClass,
            'sessionClass'       => $sessionClass,
            'newleave'           => $newleave,
            'manageAttendance'   =>  $manageAttendance,
            'staff_category'     =>  $staff_category,
            'teacher_category'   =>  $teacher_category,
            'allLeave'           =>  $allLeave,
        ]);
    }

//    public  function saveLeaveSetting(Request $request){
//        //dd($request->all());
//        //$teacherDetails   =   MyHelper::singleUserDetail($request->id,"teacher");
//        /*if ($request->id<>null) {
//            foreach ($request->id as $id){
//                $login = Login::where([
//                    'unique_id' => $id
//                ])->get();
//            }
//        }*/
//        $request->validate([
//            'min'  => "required",
//            'max'  => "required",
//            'type'  => "required",
//        ]);
//        if ($request->type=="class") {
//            if ($request->select=="select_class") {
//                foreach ($request->type_id as $key => $type_id) {
//                    foreach ($request->id as $verify_key=>$id) {
//                      //  dd($request->level[$verify_key]);
//                        if ($id <> null) {
//                            $login = Login::where([
//                                'unique_id' => $id
//                            ])->first();
//                            $newleave = new LeaveSetting;
//                            $newleave->type = $request->type;
//                            $newleave->type_id = $type_id;
//                            $newleave->min = $request->min;
//                            $newleave->max = $request->max;
//                            $newleave->verify_by_id = $login->id;
//                            $newleave->level = $request->level[$verify_key];
//                            $newleave->cls_sub_teacher_verify = $request->cls_sub_teacher_verify;
//                            $newleave->acc_session_id = $this->currentSessionId;
//                     //       dd($newleave);
//                            $newleave->save();
//                        }
//                        else{
//                            $newleave = new LeaveSetting;
//                            $newleave->type = $request->type;
//                            $newleave->type_id = $type_id;
//                            $newleave->min = $request->min;
//                            $newleave->max = $request->max;
//                            $newleave->cls_sub_teacher_verify = $request->cls_sub_teacher_verify;
//                            $newleave->acc_session_id = $this->currentSessionId;
//                            $newleave->save();
//                        }
//                    }
//                }
//            }
//            elseif ($request->select=="all_class"){
//                $allClassess    =   MyHelper::academic('classes',$this->currentSessionId);
//
//                foreach ($allClassess as $key => $type_id) {
//                    foreach ($request->id as $verify_key=>$id) {
//                        if ($id <> null) {
//                            $login = Login::where([
//                                'unique_id' => $id
//                            ])->first();
//                            $newleave = new LeaveSetting;
//                            $newleave->type = $request->type;
//                            $newleave->type_id = $type_id->id;
//                            $newleave->min = $request->min;
//                            $newleave->max = $request->max;
//                            $newleave->verify_by_id = $login->id;
//                            $newleave->level = $request->level[$verify_key];
//                            $newleave->cls_sub_teacher_verify = $request->cls_sub_teacher_verify;
//                            $newleave->acc_session_id = $this->currentSessionId;
//                            $newleave->save();
//                        }
//                        else{
//                            $newleave = new LeaveSetting;
//                            $newleave->type     = $request->type;
//                            $newleave->type_id  = $type_id->id;
//                            $newleave->min      = $request->min;
//                            $newleave->max      = $request->max;
//                            $newleave->cls_sub_teacher_verify = $request->cls_sub_teacher_verify;
//                            $newleave->acc_session_id = $this->currentSessionId;
//                            $newleave->save();
//                        }
//                    }
//                }
//            }
//            else{
//                return redirect()->back()->with([
//                    'status'   =>  "error",
//                    'message'   =>  "leave saved unsuccessful"
//                ]);
//            }
//        }
//        elseif($request->type=="teacher"){
//            foreach ($request->tea_cat as $key => $type_id) {
//                foreach ($request->id as $verify_key=>$id){
//                    if ($id <> null) {
//                        $login = Login::where([
//                            'unique_id' => $id
//                        ])->first();
//                      /*  $teacher_category = UserType::where([
//                            'user_type' => 'teacher',
//                            'id'     =>  $type_id
//                        ])->first();*/
//                        $newleave = new LeaveSetting;
//                        $newleave->type = "category";
//                        $newleave->type_id = $type_id;
//                        $newleave->min = $request->min;
//                        $newleave->max = $request->max;
//                        $newleave->acc_session_id = $this->currentSessionId;
//                        $newleave->verify_by_id = $login->id;
//                        if($request->level[$verify_key]=='l1'){
//                            $newleave->cls_sub_teacher_verify = $request->user_type;
//                        }
//                        $newleave->level = $request->level[$verify_key];
//                        $newleave->save();
//                    }
//                    else{
//                       /* $teacher_category = UserType::where([
//                            'user_type' => 'teacher',
//                            'id'     =>  $type_id
//                        ])->first();*/
//                        $newleave = new LeaveSetting;
//                        $newleave->type = "category";
//                        $newleave->type_id = $type_id;
//                        $newleave->min = $request->min;
//                        $newleave->max = $request->max;
//                        $newleave->cls_sub_teacher_verify = $request->user_type;
//                        $newleave->acc_session_id = $this->currentSessionId;
//                        $newleave->save();
//                    }
//                    if ($id == null && $request->user_type==null){
//                        return redirect()->back()->with([
//                            'error'   =>  "Please select Verify By or Re-Verify by Unique id"
//                        ]);
//                    }
//                }
//            }
//        }
//        elseif($request->type=="staff"){
//            foreach ($request->staff_cat as $key => $type_id) {
//                foreach ($request->id as $verify_key=>$id) {
//                    if ($id <> null){
//                        $login = Login::where([
//                            'unique_id' => $id
//                        ])->first();
//                        /*$staff_category = UserType::where([
//                            'user_type' => 'staff',
//                            'id' => $type_id
//                        ])->first();*/
//                        $newleave = new LeaveSetting;
//                        $newleave->type = "category";
//                        $newleave->type_id = $type_id;
//                        $newleave->min = $request->min;
//                        $newleave->max = $request->max;
//                        $newleave->verify_by_id = $login->id;
//                        $newleave->level = $request->level[$verify_key];
//                        $newleave->acc_session_id = $this->currentSessionId;
//                        $newleave->save();
//                    }
//                    else{
//                    /* $staff_category = UserType::where([
//                         'user_type' => 'staff',
//                         'id'     =>  $type_id
//                     ])->first();*/
//                    $newleave = new LeaveSetting;
//                    $newleave->type = "category";
//                    $newleave->type_id = $type_id;
//                    $newleave->min = $request->min;
//                    $newleave->max = $request->max;
//                    $newleave->acc_session_id = $this->currentSessionId;
//                    $newleave->save();
//                }
//            }
//            }
//        }
//
//        return redirect()->back()->with([
//            'success'   =>  "leave saved successful"
//        ]);
//    }

    public  function saveLeaveSetting(Request $request){
        //dd($request->all());

        $request->validate([
            'min'  => "required",
            'max'  => "required|gt:min",
            'type'  => "required",
        ]);
        if ($request->type=="class") {
            if ($request->select=="select_class") {
                foreach ($request->type_id as $key => $type_id) {
                    foreach ($request->id as $verify_key=>$id) {
                      //  dd($request->level[$verify_key]);
                        if ($id <> null) {
                            $login = Login::where([
                                'unique_id' => $id
                            ])->first();
                            if ($login <> null) {
                                $newleave = new LeaveSetting;
                                $newleave->type = $request->type;
                                $newleave->type_id = $type_id;
                                $newleave->min = $request->min;
                                $newleave->max = $request->max;
                                $newleave->verify_by_id = $login->id;
                                $newleave->level = $request->level_student[$verify_key];
                                $newleave->cls_sub_teacher_verify = $request->cls_sub_teacher_verify;
                                $newleave->acc_session_id = $this->currentSessionId;
                                //       dd($newleave);
                                $newleave->save();
                            }
                            else{
                                return redirect()->back()->with([
                                    'error'   =>  "Invalid Unique Id"
                                ]);
                            }
                        }
                        else{
                            $newleave = new LeaveSetting;
                            $newleave->type = $request->type;
                            $newleave->type_id = $type_id;
                            $newleave->min = $request->min;
                            $newleave->max = $request->max;
                            $newleave->cls_sub_teacher_verify = $request->cls_sub_teacher_verify;
                            $newleave->acc_session_id = $this->currentSessionId;
                            $newleave->save();
                        }
                    }
                }
            }
            elseif ($request->select=="all_class"){
                $allClassess    =   MyHelper::academic('classes',$this->currentSessionId);

                foreach ($allClassess as $key => $type_id) {
                    foreach ($request->id as $verify_key=>$id) {
                        if ($id <> null) {
                            $login = Login::where([
                                'unique_id' => $id
                            ])->first();
                            if ($login <> null) {
                                $newleave = new LeaveSetting;
                                $newleave->type = $request->type;
                                $newleave->type_id = $type_id->id;
                                $newleave->min = $request->min;
                                $newleave->max = $request->max;
                                $newleave->verify_by_id = $login->id;
                                $newleave->level = $request->level_student[$verify_key];
                                $newleave->cls_sub_teacher_verify = $request->cls_sub_teacher_verify;
                                $newleave->acc_session_id = $this->currentSessionId;
                                $newleave->save();
                            }
                            else{
                                return redirect()->back()->with([
                                    'error'   =>  "Invalid Unique Id"
                                ]);
                            }
                        }
                        else{
                            $newleave = new LeaveSetting;
                            $newleave->type     = $request->type;
                            $newleave->type_id  = $type_id->id;
                            $newleave->min      = $request->min;
                            $newleave->max      = $request->max;
                            $newleave->cls_sub_teacher_verify = $request->cls_sub_teacher_verify;
                            $newleave->acc_session_id = $this->currentSessionId;
                            $newleave->save();
                        }
                    }
                }
            }
            else{
                return redirect()->back()->with([
                    'status'   =>  "error",
                    'message'   =>  "leave saved unsuccessful"
                ]);
            }
        }
        elseif($request->type=="teacher"){
            foreach ($request->tea_cat as $key => $type_id) {
                foreach ($request->level as $key_level => $level){
                    foreach ($level as $key_lev=>$lev){
                        if ($lev <> null) {
                            $login = Login::where([
                                'unique_id' => $lev
                            ])->first();
                            if ($login <> null) {
                                $newleave = new LeaveSetting;
                                $newleave->type = "category";
                                $newleave->leave_id = $request->leaveType[$key_level][$key_lev];
                                $newleave->type_id = $type_id;
                                $newleave->min = $request->min;
                                $newleave->max = $request->max;
                                $newleave->acc_session_id = $this->currentSessionId;
                                $newleave->verify_by_id = $login->id;
                                /*$newleave->cls_sub_teacher_verify = $request->user_type[$key_level][$key_lev];*/
                                $newleave->level = $key_level;
                                $newleave->save();
                            }
                            else{
                                return redirect()->back()->with([
                                    'error'   =>  "Invalid Unique Id"
                                ]);
                            }
                        }
                        else{
                            $newleave = new LeaveSetting;
                            $newleave->type = "category";
                            $newleave->type_id = $type_id;
                            $newleave->min = $request->min;
                            $newleave->max = $request->max;
                            /*$newleave->cls_sub_teacher_verify = $request->user_type[$key_level][$key_lev];*/
                            $newleave->acc_session_id = $this->currentSessionId;
                            $newleave->save();
                        }
                        /*if ($lev == null && $request->user_type[$key_level][$key_lev]==null){
                        return redirect()->back()->with([
                            'error'   =>  "Please select Verify By or Re-Verify by Unique id"
                        ]);
                    }*/
                    }
                }
            }
        }
        elseif($request->type=="staff"){
            foreach ($request->staff_cat as $key => $type_id) {
                foreach ($request->level_staff as $key_level => $level){
                    foreach ($level as $key_lev=>$lev){
                        if ($lev <> null) {
                            $login = Login::where([
                                'unique_id' => $lev
                            ])->first();
                            if ($login <> null) {
                                $newleave = new LeaveSetting;
                                $newleave->type = "category";
                                $newleave->leave_id = $request->leaveType_staff[$key_level][$key_lev];
                                $newleave->type_id = $type_id;
                                $newleave->min = $request->min;
                                $newleave->max = $request->max;
                                $newleave->acc_session_id = $this->currentSessionId;
                                $newleave->verify_by_id = $login->id;
                                $newleave->level = $key_level;
                                $newleave->save();
                            }
                            else{
                                return redirect()->back()->with([
                                    'error'   =>  "Invalid Unique Id"
                                ]);
                            }
                        }
                        else{
                            $newleave = new LeaveSetting;
                            $newleave->type = "category";
                            $newleave->type_id = $type_id;
                            $newleave->min = $request->min;
                            $newleave->max = $request->max;
                            $newleave->acc_session_id = $this->currentSessionId;
                            $newleave->save();
                        }
                    }
                }
            }
        }

        return redirect()->back()->with([
            'success'   =>  "leave saved successful"
        ]);
    }

    public function leaveDetails(Request $request){
        $retrieveDetails =  LeaveSetting::findOrfail($request->leaveId);

        if ($retrieveDetails) {
            return response()->json([
                'min' => $retrieveDetails->min,
                'max' => $retrieveDetails->max,
                /*'type' => $retrieveDetails->type,
                'type_id' => $retrieveDetails->type_id,
                'select' => $retrieveDetails->select,
                'cls_sub_teacher_verify' => $retrieveDetails->cls_sub_teacher_verify,
                'verify_by_id' => $retrieveDetails->verify_by_id,*/
            ]);
        }
    }

    public  function updateLeaveSetting(Request $request){
       // dd($request->all());
        $editleave = LeaveSetting::findOrfail($request->editLeaveID);
        $editleave->min = $request->min;
        $editleave->max = $request->max;
        $editleave->update();
        // dd($editleave);
        return redirect()->back()->with([
            'success'   =>  "leave updated successful"
        ]);
    }

    public function leaveDelete(Request $request){
        LeaveSetting::where('id',$request->leave_id)->delete();
        return response()->json([
            'status'  => 'success',
            'message' => 'Leave deleted successfully',
        ]);
    }

    public  function searchUniqueId(Request $request){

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

        $mergeTeacherStaff  = array_merge($userArray, $staffArray);
        //dd($mergeStudentTeacherStaff);
        return response()->json($mergeTeacherStaff);

    }

    public function intimeOuttime(Request $request){
        $allClass =  Clas::where('status','=','active')->orderBy('name', 'asc')->get();
        $sessionClass              =  SessionClass::where([
            ['acc_session_id',$this->currentSessionId]
        ])->get(['class_id']);

        $intime_outtime = InstituteTiming::where('status','=','active')->get();
        $staff_category = UserType::where(['user_type' => 'staff'])->get();
        $teacher_category = UserType::where(['user_type' => 'teacher'])->get();

        $att_tea = AttendanceStatus::where([
            'type' => 'teacher'
        ])->get();
        $att_sta = AttendanceStatus::where([
            'type' => 'staff'
        ])->get();
        $att_cls = AttendanceStatus::where([
            'type' => 'student'
        ])->get();

        foreach ($intime_outtime as $key_tea=>$in_out){
            $attendance_status_in_tea = AttendanceStatus::where([
                'id' => $in_out->in_att_sts_id
            ])->get();

            $attendance_status_out_tea = AttendanceStatus::where([
                'id' => $in_out->out_att_sts_id
            ])->get();

            $intime_outtime[$key_tea]->status_in_tea = $attendance_status_in_tea;
            $intime_outtime[$key_tea]->status_out_tea = $attendance_status_out_tea;
        }
//        dd($intime_outtime);




        $teacher = InstituteTiming::where([
            'type'=>'teacher',
            'acc_session_id'    =>  $this->currentSessionId
        ])->get(['day','type_id']);
//        dd($teacher);
        $staff = InstituteTiming::where([
            'type'=>'staff',
            'acc_session_id'    =>  $this->currentSessionId
        ])->get(['day','type_id']);
        $classes = InstituteTiming::where([
            'type'=>'class',
            'acc_session_id'    =>  $this->currentSessionId
        ])->get(['day','type_id']);

        return view('settings.intime-outtime',[
            'allClass' => $allClass,
            'sessionClass' => $sessionClass,
            'intime_outtime' => $intime_outtime,
            'teacher'   =>    $teacher,
            'classes'   =>  $classes,
            'staff'   =>  $staff,
            'staff_category'   =>  $staff_category,
            'teacher_category'   =>  $teacher_category,
            'att_tea'   =>  $att_tea,
            'att_sta'   =>  $att_sta,
            'att_cls'   =>  $att_cls,
        ]);
    }

    public function rfidSettings(){
        $allrfid    =   RfidControl::all();
        return view('settings.rfid_settings',[
            'allrfid'   =>  $allrfid
        ]);
    }

    public function saveRfidController(Request $request){
//        dd($request->all());
        $newController  =   new RfidControl();
        $newController->name  =   $request->conName;
        $newController->controller  =   $request->controller;
        $newController->antenna_one  =   $request->one;
        $newController->antenna_oneB  =   $request->oneB;
        $newController->antenna_two  =   $request->two;
        $newController->antenna_twoB  =   $request->twoB;
        $newController->antenna_three  =   $request->three;
        $newController->antenna_threeB  =   $request->threeB;
        $newController->antenna_four  =   $request->four;
        $newController->antenna_fourB  =   $request->fourB;
        $newController->setting  =   $request->setting;
        $newController->save();
        return redirect()->back()->with([
            'success'   =>  "Saved successful"
        ]);
    }

    public function saveIntimeOuttime(Request $request){
     /*   $request->validate([
            'in_time'    =>  'required|date_format:h:i A',
            'in_time_grace'    =>  'required|date_format:h:i A',
            'out_time'    =>  'required|date_format:h:i A|after:in_time',
            'out_time_grace'    =>  'required|date_format:h:i A',
        ]);*/

        $enable =   "false";
        if ($request->enable){
            $enable =   "true";
        }
        /*if (!InstituteTiming::where([
            'day'=> $request->day,
            'type'=> $request->type,
            'type_id'=> $request->type_id,
            'acc_session_id'=> $this->currentSessionId
        ])->exists())*/
        $deletePrevAlloted = InstituteTiming::where([
            'day'=> $request->day,
            'type'=> $request->type,
            'type_id'=> $request->type_id,
            /*'in_time'=> Carbon::parse($request->in_time)->format("H:i:s"),
            'in_time_grace'=> Carbon::parse($request->in_time_grace)->format("H:i:s"),
            'out_time'=> Carbon::parse($request->out_time)->format("H:i:s"),
            'out_time_grace'=> Carbon::parse($request->out_time_grace)->format("H:i:s"),*/
            'acc_session_id'=> $this->currentSessionId
        ])->delete();

            $newIntimeOuttime = new InstituteTiming;
            $newIntimeOuttime->day = $request->day;
            $newIntimeOuttime->type = $request->type;
            $newIntimeOuttime->type_id = $request->type_id;
            $newIntimeOuttime->in_time = Carbon::parse($request->in_time)->format("H:i:s");
            $newIntimeOuttime->in_time_grace = Carbon::parse($request->in_time_grace)->format("H:i:s");
            $newIntimeOuttime->out_time = Carbon::parse($request->out_time)->format("H:i:s");
            $newIntimeOuttime->out_time_grace = Carbon::parse($request->out_time_grace)->format("H:i:s");
            $newIntimeOuttime->early_leave = Carbon::parse($request->early_leave)->format("H:i:s");
            $newIntimeOuttime->acc_session_id = $this->currentSessionId;
            $newIntimeOuttime->attendance_type = $request->attendance_type;
            $newIntimeOuttime->sms = $request->sms;
            $newIntimeOuttime->email = $request->email;
            $newIntimeOuttime->push = $request->push;
            $newIntimeOuttime->sms_out = $request->sms_out;
            $newIntimeOuttime->email_out = $request->email_out;
            $newIntimeOuttime->push_out = $request->push_out;
         //   dd($newIntimeOuttime);

            $newIntimeOuttime->save();


        // dd($newIntimeOuttime);

        return redirect()->back()->with([
            'success'   =>  "Updated Successfully"
        ]);
    }

    public function saveIntimeOuttimeMultipleTeacher(Request $request){
        $enable =   "false";
        if ($request->enable){
            $enable =   "true";
        }
        foreach ($request->days as $key=>$day){
            foreach ($request->users as $user) {
                $deletePrevAlloted = InstituteTiming::where([
                    'day' => $day,
                    'type' => "category",
                    'type_id' => $user,
                    'acc_session_id' => $this->currentSessionId
                ])->delete();
                $newIntimeOuttime = new InstituteTiming;
                $newIntimeOuttime->day = $day;
                $newIntimeOuttime->type = "category";
                $newIntimeOuttime->type_id = $user;
                $newIntimeOuttime->in_time = Carbon::parse($request->in_time)->format("H:i:s");
                $newIntimeOuttime->in_time_grace = Carbon::parse($request->in_time_grace)->format("H:i:s");
                $newIntimeOuttime->out_time = Carbon::parse($request->out_time)->format("H:i:s");
                $newIntimeOuttime->out_time_grace = Carbon::parse($request->out_time_grace)->format("H:i:s");
                $newIntimeOuttime->early_leave = Carbon::parse($request->early_leave)->format("H:i:s");
                $newIntimeOuttime->acc_session_id = $this->currentSessionId;
                $newIntimeOuttime->attendance_type = $request->attendance_type;
                $newIntimeOuttime->sms = $request->sms;
                $newIntimeOuttime->email = $request->email;
                $newIntimeOuttime->push = $request->push;
                $newIntimeOuttime->sms_out = $request->sms_out;
                $newIntimeOuttime->email_out = $request->email_out;
                $newIntimeOuttime->push_out = $request->push_out;
                $newIntimeOuttime->in_att_sts_id = $request->attendance_status_in;
                $newIntimeOuttime->out_att_sts_id = $request->attendance_status_out;
                // dd($newIntimeOuttime);
                $newIntimeOuttime->save();
            }
      //      }
        }
        // dd($newIntimeOuttime);

        return redirect()->back()->with([
            'success'   =>  "Added Successfully"
        ]);
    }

    public function saveIntimeOuttimeMultipleStaff(Request $request){
        $enable =   "false";
        if ($request->enable){
            $enable =   "true";
        }
        foreach ($request->days as $key=>$day){
            foreach ($request->users as $user) {
                $deletePrevAlloted = InstituteTiming::where([
                    'day' => $day,
                    'type' => "category",
                    'type_id' => $user,
                    'acc_session_id' => $this->currentSessionId
                ])->delete();
                $newIntimeOuttime = new InstituteTiming;
                $newIntimeOuttime->day = $day;
                $newIntimeOuttime->type = "category";
                $newIntimeOuttime->type_id = $user;
                $newIntimeOuttime->in_time = Carbon::parse($request->in_time)->format("H:i:s");
                $newIntimeOuttime->in_time_grace = Carbon::parse($request->in_time_grace)->format("H:i:s");
                $newIntimeOuttime->out_time = Carbon::parse($request->out_time)->format("H:i:s");
                $newIntimeOuttime->out_time_grace = Carbon::parse($request->out_time_grace)->format("H:i:s");
                $newIntimeOuttime->early_leave = Carbon::parse($request->early_leave)->format("H:i:s");
                $newIntimeOuttime->acc_session_id = $this->currentSessionId;
                $newIntimeOuttime->attendance_type = $request->attendance_type;
                $newIntimeOuttime->sms = $request->sms;
                $newIntimeOuttime->email = $request->email;
                $newIntimeOuttime->push = $request->push;
                $newIntimeOuttime->sms_out = $request->sms_out;
                $newIntimeOuttime->email_out = $request->email_out;
                $newIntimeOuttime->push_out = $request->push_out;
                $newIntimeOuttime->in_att_sts_id = $request->attendance_status_in;
                $newIntimeOuttime->out_att_sts_id = $request->attendance_status_out;
               //  dd($newIntimeOuttime);
                $newIntimeOuttime->save();
            }
      //      }
        }
        // dd($newIntimeOuttime);

        return redirect()->back()->with([
            'success'   =>  "Added Successfully"
        ]);
    }

    public function saveIntimeOuttimeMultipleClass(Request $request){
        //dd($request->cls);
        $enable =   "false";
        if ($request->enable){
            $enable =   "true";
        }
        foreach ($request->days as $key=>$day){
            foreach ($request->cls as $clas){
                /*if (!InstituteTiming::where([
                    'day'=> $day,
                    'type'=> $request->type,
                    'type_id'=> $clas,
                    'acc_session_id'=> $this->currentSessionId
                ])->exists()) {*/
                    $deletePrevAlloted = InstituteTiming::where([
                        'day'=> $day,
                        'type'=> $request->type,
                        'type_id'=>$clas,
                        'acc_session_id'=> $this->currentSessionId
                    ])->delete();
                    $newIntimeOuttime = new InstituteTiming;
                    $newIntimeOuttime->day = $day;
                    $newIntimeOuttime->type = $request->type;
                    $newIntimeOuttime->type_id = $clas;
                    $newIntimeOuttime->in_time = Carbon::parse($request->in_time)->format("H:i:s");
                    $newIntimeOuttime->in_time_grace = Carbon::parse($request->in_time_grace)->format("H:i:s");
                    $newIntimeOuttime->out_time = Carbon::parse($request->out_time)->format("H:i:s");
                    $newIntimeOuttime->out_time_grace = Carbon::parse($request->out_time_grace)->format("H:i:s");
                    $newIntimeOuttime->early_leave = Carbon::parse($request->early_leave)->format("H:i:s");
                    $newIntimeOuttime->acc_session_id = $this->currentSessionId;
                    $newIntimeOuttime->attendance_type = $request->attendance_type;
                    $newIntimeOuttime->sms = $request->sms;
                    $newIntimeOuttime->email = $request->email;
                    $newIntimeOuttime->push = $request->push;
                    $newIntimeOuttime->sms_out = $request->sms_out;
                    $newIntimeOuttime->email_out = $request->email_out;
                    $newIntimeOuttime->push_out = $request->push_out;
                    $newIntimeOuttime->in_att_sts_id = $request->attendance_status_in;
                    $newIntimeOuttime->out_att_sts_id = $request->attendance_status_out;
                    // dd($newIntimeOuttime);
                    $newIntimeOuttime->save();
//            }
            }
        }
        // dd($newIntimeOuttime);

        return redirect()->back()->with([
            'success'   =>  "Added Successfully"
        ]);
    }

    public function rfidControllerDelete(Request $request){
        //dd($request->rfid_id);
        RfidControl::findOrFail($request->rfid_id)->delete();
        return response()->json([
            'status'  => 'success',
            'message' => 'Leave deleted successfully',
        ]);
    }

    public function retrieveIntimeOuttime(Request $request){
     //   dd($request->InOutday);
        $intimeouttime = InstituteTiming::where([
            'type_id' => $request->IntimeOutId,
            'day'     => $request->InOutday,
        ])->first();

        $intimeOuttimeDetail  =   InstituteTiming::findOrFail($intimeouttime->id);
        if ($intimeOuttimeDetail){
            return response()->json([
                'in_time' => Carbon::parse($intimeOuttimeDetail->in_time)->format('g:iA'),
                'in_time_grace' => Carbon::parse($intimeOuttimeDetail->in_time_grace)->format('g:iA'),
                'out_time' => Carbon::parse($intimeOuttimeDetail->out_time)->format('g:iA'),
                'out_time_grace' => Carbon::parse($intimeOuttimeDetail->out_time_grace)->format('g:iA'),
                'early_leave' => Carbon::parse($intimeOuttimeDetail->early_leave)->format('g:iA'),
                'attendance_type' => $intimeOuttimeDetail->attendance_type,
                'push' => $intimeOuttimeDetail->push,
                'sms' => $intimeOuttimeDetail->sms,
                'email' => $intimeOuttimeDetail->email,
                'push_out' => $intimeOuttimeDetail->push_out,
                'sms_out' => $intimeOuttimeDetail->sms_out,
                'email_out' => $intimeOuttimeDetail->email_out,
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }
    }

    public function saveNotificationIntimeOuttime(Request $request){

        $teacher_category = UserType::join('institute_timings','institute_timings.type_id','user_types.id')
            ->where([
                'user_types.user_type' => "teacher",
                'institute_timings.type' => "category"
            ])->get(['institute_timings.id']);


        foreach ($teacher_category as $tea){
            $newIntimeOuttime = InstituteTiming::findOrFail($tea->id);
            $newIntimeOuttime->sms = $request->sms;
            $newIntimeOuttime->email = $request->email;
            $newIntimeOuttime->push = $request->push;
            $newIntimeOuttime->sms_out = $request->sms_out;
            $newIntimeOuttime->email_out = $request->email_out;
            $newIntimeOuttime->push_out = $request->push_out;
           // dd($newIntimeOuttime);
            $newIntimeOuttime->update();
        }
        return redirect()->back()->with([
            'success'   =>  "Added Successfully"
        ]);
    }

    public function saveNotificationIntimeOuttimeStaff(Request $request){
        $staff_category = UserType::join('institute_timings','institute_timings.type_id','user_types.id')
            ->where([
               'user_types.user_type' => "staff",
               'institute_timings.type' => "category"
            ])
            ->get(['institute_timings.id']);
       // dd($staff_category);
        foreach ($staff_category as $sta){
            $newIntimeOuttime = InstituteTiming::findOrFail($sta->id);
            $newIntimeOuttime->sms = $request->sms;
            $newIntimeOuttime->email = $request->email;
            $newIntimeOuttime->push = $request->push;
            $newIntimeOuttime->sms_out = $request->sms_out;
            $newIntimeOuttime->email_out = $request->email_out;
            $newIntimeOuttime->push_out = $request->push_out;
            //dd($newIntimeOuttime);
            $newIntimeOuttime->update();
        }
        return redirect()->back()->with([
            'success'   =>  "Added Successfully"
        ]);
    }

    public function saveNotificationIntimeOuttimeClass(Request $request){
        $classes = Clas::join('institute_timings','institute_timings.type_id','classes.id')
            ->where([
               'institute_timings.type' => "class"
            ])
            ->get(['institute_timings.id']);
       // dd($staff_category);
        foreach ($classes as $sta){
            $newIntimeOuttime = InstituteTiming::findOrFail($sta->id);
            $newIntimeOuttime->sms = $request->sms;
            $newIntimeOuttime->email = $request->email;
            $newIntimeOuttime->push = $request->push;
            $newIntimeOuttime->sms_out = $request->sms_out;
            $newIntimeOuttime->email_out = $request->email_out;
            $newIntimeOuttime->push_out = $request->push_out;
            //dd($newIntimeOuttime);
            $newIntimeOuttime->update();
        }
        return redirect()->back()->with([
            'success'   =>  "Added Successfully"
        ]);
    }

    public function saveNewCount(Request $request){
        $request->validate([
            'new_count'  =>  'required',
        ]);
        $getSMSValue    =   SMSSettings::first();

        $save_new_count = new SMSCredit;
        $save_new_count->add_date = Carbon::now()->format('Y-m-d');
        $save_new_count->add_by_id = Auth::user()->id ;
        $save_new_count->qty = $request-> new_count ;
      //  dd($save_new_count);
        $save_new_count->save() ;

        $save_sms_setting = SMSSettings::findOrfail($getSMSValue->id);;
        $save_sms_setting->total_sms  = $getSMSValue->total_sms + $request-> new_count;
        $save_sms_setting->save();
      //  dd($save_sms_setting);
        return redirect()->back()->with([
            'success'   =>  "Saved Successfully"
        ]);
    }

    public function retrieveHoliday(Request $request){
        $holiday_all = HolidayUsers::where([
            'holiday_id' => $request->TypeId,
        ])->get();
      //     dd($holiday_all);
        $holiday_for_all = Holiday::where([
            'id' => $request->TypeId,
        ])->first();
        $holidayDetail  =   Holiday::findOrFail($holiday_for_all->id);
      // dd($holidayDetail);

        if ($holiday_all!==null){
            $classes="";
            $teachers="";
            $staffs="";

            foreach ($holiday_all as $holiday){
                if($holiday->type=='class') {
                    $class_name = Clas::where(['id' => $holiday->type_id])->first();
                    $classes = $classes . $class_name['name'] . ' ' . $class_name['code'] .','.'  ';
                }
                elseif($holiday->type=='category'){
                    $teacher_category =  UserType::where(['id' => $holiday->type_id])->first();
                    $teachers= $teachers.$teacher_category['category_type'].','.'    ';
                }
               /* elseif($holiday->type=='staff'){
                    $staff_category =  UserType::where(['id' => $holiday->type_id])->first();
                    $staffs= $staffs.$staff_category['category_type'].','.'    ';
                }*/

            }

            return response()->json([
                    'student_all' => $holidayDetail->student_all,
                    'teacher_all' => $holidayDetail->teacher_all,
                    'staff_all' => $holidayDetail->staff_all,
                    'class_name' => $classes,
                    'teacher_cat' => $teachers,
                    /*'staff_cat' => $staffs,*/
                ]);

        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }
    }

    public function updateRfidController(Request $request){
//        dd($request->all());
        $rfidcontroller =   RfidControl::findOrFail($request->link_id);
        $rfidcontroller->setting    =   $request->value;
        $rfidcontroller->update();
        return response()->json([
            'status'    =>  'success',
            'message'   =>  "Successfull"
        ]);
    }

    public function TermsConditionMultiple(Request $request){
        $TermsConditionMultiple = TermCondition::all();

        return view('settings.terms_condition_multiple', [
            'TermsConditionMultiple' => $TermsConditionMultiple
        ]);
    }

    public function SaveTermsConditionMultiple(Request $request){
       // dd($request->all());
        $request->validate([
            'subject'  =>  'required',
            'key'      =>  'required',
            'terms_conditions'    =>  'required',
        ]);
        DB::beginTransaction();
        try{
            $TermsConditionMultiple = new TermCondition();
            $TermsConditionMultiple->subject = $request->subject;
            $TermsConditionMultiple->key = $request->key;
            $TermsConditionMultiple->value = $request->terms_conditions;
            $TermsConditionMultiple->save();

            DB::commit();

            return redirect()->back()->with([
                'success'   =>  "Saved Successfully"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function updateTermsConditionMultipleSort(Request $request){
      //  dd($request->all());
        $request->validate([
            'sortValue'  =>  'required',
            'sortID'      =>  'required',
        ]);
        DB::beginTransaction();
        try{
            $TermsConditionMultiple = TermCondition::findOrfail($request->sortID);
            $TermsConditionMultiple->sort = $request->sortValue;
            $TermsConditionMultiple->update();

            DB::commit();
            return response()->json([
                'status'    =>  'success',
                'message'   =>  "Saved Successfully"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  "error",
                'message'   =>  "Error"
            ]);
        }
    }

    public function retrieveTermsConditionMultiple(Request $request){
        //dd($request->id);
        if ($request->id !== null){
            $TermsCondition = TermCondition::findOrFail($request->id);
            return view('settings.terms_condition_multiple_update', [
                'TermsCondition' => $TermsCondition
            ]);
        }
    }

    public function UpdateTermsConditionMultiple(Request $request){
       //  dd($request->all());
        $request->validate([
            'update_subject'  =>  'required',
            'update_key'      =>  'required',
            'update_terms_conditions'    =>  'required',
        ]);
        DB::beginTransaction();
        try{
            $TermsConditionMultiple = TermCondition::findOrFail($request->update_id);
            $TermsConditionMultiple->subject = $request->update_subject;
            $TermsConditionMultiple->key = $request->update_key;
            $TermsConditionMultiple->value = $request->update_terms_conditions;
            $TermsConditionMultiple->save();

            DB::commit();

            return redirect()->route('terms-condition-multiple')->with('success','Updated Successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function DeleteTermsConditionMultiple(Request $request){
       // dd($request->all());
        if (TermCondition::findOrFail($request->TypeId)->delete()){
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Deleted"
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'   =>  "Failed"
            ]);
        }
    }

    public function updatePasswordReset(Request $request){
       // dd($request->all());
        $getSMSValue    =   SMSSettings::first();
        if ($getSMSValue){
            if ($getSMSValue->password_reset==1) {
                $getSMSValue->password_reset =   0;
            }
            else{
                $getSMSValue->password_reset =   1;
            }
            $getSMSValue->update();
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Updated Successfully"
            ]);
        }
    }

    public function savePasswordChangeSetting(Request  $request){
        //dd($request->all());
        $PasswordChangeSetting    =   PasswordChangeSetting::first();
        if ($PasswordChangeSetting){
            $getPasswordChangeSetting               =  PasswordChangeSetting::findOrFail($PasswordChangeSetting->id);
            $getPasswordChangeSetting->student      = $request->student;
            $getPasswordChangeSetting->student_time = $request->student_date;
            $getPasswordChangeSetting->parent       = $request->parent;
            $getPasswordChangeSetting->parent_time  = $request->parent_date;
            $getPasswordChangeSetting->teacher      = $request->teacher;
            $getPasswordChangeSetting->teacher_time = $request->teacher_date;
            $getPasswordChangeSetting->staff        = $request->staff;
            $getPasswordChangeSetting->staff_time   = $request->staff_date;
            $getPasswordChangeSetting->update();
            return redirect()->back()->with('success','Updated Successfully');
        }
        else{
            $getPasswordChangeSetting               =   new PasswordChangeSetting;
            $getPasswordChangeSetting->student      = $request->student;
            $getPasswordChangeSetting->student_time = $request->student_date;
            $getPasswordChangeSetting->parent       = $request->parent;
            $getPasswordChangeSetting->parent_time  = $request->parent_date;
            $getPasswordChangeSetting->teacher      = $request->teacher;
            $getPasswordChangeSetting->teacher_time = $request->teacher_date;
            $getPasswordChangeSetting->staff        = $request->staff;
            $getPasswordChangeSetting->staff_time   = $request->staff_date;
            $getPasswordChangeSetting->save();
            return redirect()->back()->with('success','Saved Successfully');
        }
    }

    public function admissionRollnoSetting(Request $request){
        $DynamicField = DynamicField::where(['label_name' => "Admission No"])->first();
        $AdmissionNoDynamic = AdmissionNoDynamic::first();
        $DynamicFieldRoll = DynamicField::where(['label_name' => "Roll No"])->first();
        $RollNoDynamic = RollNoDynamic::first();
        $DynamicFieldSerialNo = DynamicField::where(['label_name' => "Serial No"])->first();
        $SerialNoDynamic = TcSerialNoDynamic::first();
        return view('settings.admission_rollno_setting', [
            'DynamicField' => $DynamicField,
            'DynamicFieldRoll' => $DynamicFieldRoll,
            'AdmissionNoDynamic' => $AdmissionNoDynamic,
            'RollNoDynamic' => $RollNoDynamic,
            'SerialNoDynamic' => $SerialNoDynamic,
            'DynamicFieldSerialNo' => $DynamicFieldSerialNo,
        ]);
    }

    public function saveAdmissionSetting(Request $request){
       // dd($request->all());
        $DynamicField = AdmissionNoDynamic::first();
        if (!$DynamicField) {
            $newAdmissionNoDynamic = new AdmissionNoDynamic;
            $newAdmissionNoDynamic->enable = $request->enable;
            $newAdmissionNoDynamic->prefix = $request->prefix;
            $newAdmissionNoDynamic->start_no = $request->start_no;
            $newAdmissionNoDynamic->last_used_no = $request->last_used_no;
            $newAdmissionNoDynamic->dy_field_id = $request->dy_field_id;
            $newAdmissionNoDynamic->save();
        }
        else{
            $newAdmissionNoDynamic = AdmissionNoDynamic::findOrFail($DynamicField->id);
            $newAdmissionNoDynamic->enable = $request->enable;
            $newAdmissionNoDynamic->prefix = $request->prefix;
            $newAdmissionNoDynamic->start_no = $request->start_no;
            $newAdmissionNoDynamic->last_used_no = $request->last_used_no;
            $newAdmissionNoDynamic->dy_field_id = $request->dy_field_id;
            $newAdmissionNoDynamic->update();
        }
        return redirect()->back()->with('success','Saved Successfully');
    }

    public function saveRollnoSetting(Request $request){
        //dd($request->all());
        $DynamicField = RollNoDynamic::first();
        if (!$DynamicField) {
            $newRollNoDynamic = new RollNoDynamic;
            $newRollNoDynamic->enable = $request->enable;
            $newRollNoDynamic->prefix = $request->prefix;
            $newRollNoDynamic->order = $request->order;
            $newRollNoDynamic->male = $request->male;
            $newRollNoDynamic->female = $request->female;
            $newRollNoDynamic->others = $request->other;
            $newRollNoDynamic->dy_field_id = $request->dy_field_id;
            $newRollNoDynamic->save();
        }
        else{
            $newRollNoDynamic = RollNoDynamic::findOrFail($DynamicField->id);
            $newRollNoDynamic->enable = $request->enable;
            $newRollNoDynamic->prefix = $request->prefix;
            $newRollNoDynamic->order = $request->order;
            $newRollNoDynamic->male = $request->male;
            $newRollNoDynamic->female = $request->female;
            $newRollNoDynamic->others = $request->other;
            $newRollNoDynamic->dy_field_id = $request->dy_field_id;
            $newRollNoDynamic->update();
        }
        return redirect()->back()->with('success','Saved Successfully');
    }

    public function saveSerialNoSetting(Request $request){
        // dd($request->all());
        $DynamicField = TcSerialNoDynamic::first();
        if (!$DynamicField) {
            $newAdmissionNoDynamic = new TcSerialNoDynamic();
            $newAdmissionNoDynamic->enable = $request->enable;
            $newAdmissionNoDynamic->prefix = $request->prefix;
            $newAdmissionNoDynamic->start_no = $request->start_no;
            $newAdmissionNoDynamic->last_used_no = $request->last_used_no;
            $newAdmissionNoDynamic->dy_field_id = $request->dy_field_id;
            $newAdmissionNoDynamic->save();
        }
        else{
            $newAdmissionNoDynamic = TcSerialNoDynamic::findOrFail($DynamicField->id);
            $newAdmissionNoDynamic->enable = $request->enable;
            $newAdmissionNoDynamic->prefix = $request->prefix;
            $newAdmissionNoDynamic->start_no = $request->start_no;
            $newAdmissionNoDynamic->last_used_no = $request->last_used_no;
            $newAdmissionNoDynamic->dy_field_id = $request->dy_field_id;
            $newAdmissionNoDynamic->update();
        }
        return redirect()->back()->with('success','Saved Successfully');
    }

}

<?php

namespace App\Http\Controllers\Mobile\Student;

use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\Attendance\AttendanceStatus;
use App\models\Clas;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\DynamicField;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\DynamicFields\DynamicFieldUserData;
use App\models\DynamicGroup;
use App\models\FieldOption;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Students\Allergy;
use App\models\Students\Attachment;
use App\models\Students\BloodGroup;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Students\Immunization;
use App\models\Students\Incident;
use App\models\Students\MedicalNote;
use App\models\Students\Medication;
use App\models\Students\RoutineCheckUp;
use App\models\Students\StudentInsert;
use App\models\Subject;
use App\models\Teacher\TeacherClassCapable;
use App\models\Teacher\TeacherSubjectCapable;
use App\models\Teachers\Teacher;
use App\models\Teachers\TeacherInsert;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use MaddHatter\LaravelFullcalendar\Calendar;
use Intervention\Image;


class StudentController extends Controller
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

    //get profile page
    public function getUserProfile($id)
    {
        $allClasses = [];
        $singleDetail = [];
        $sectionName = [];
        $className = [];
        $details = [];
        $allottedElectiveSubjects = [];
        $dynamicGroup = [];
        $allDynamicFields = [];
        $allElectiveSubjects =[];
        $coreSubjects = [];
        $allSectionOfClass = [];
        $options = [];
        $studentParent = [];
        $studentAcademic = [];
        $studentDetails = [];
        $teacherDetail = [];
        $section = [];

        if((Auth::user()->user_type == "student") || (Auth::user()->user_type == "parent"))
        {

            $allClasses     =   MyHelper::academic("classes",$this->currentSessionId);
            $singleDetail   =   AdmittedStudent::findOrFail($id);
            $sectionName    =   Section::findOrFail($singleDetail->section_id);
            $className      =   Clas::findOrFail($sectionName->classid);
            $studentAcademic  =   MyHelper::studentAcademic($id,$singleDetail->section_id);
            $studentDetails   =   MyHelper::singleUserDetail($id,"student");

            $details = DB::table('student_inserts as si')
                ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_options as fo', 'fo.id', 'si.value')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'si.student_id' =>  $id,
                    'si.deleted_at' =>  null,
                    'df.deleted_at' =>  null,
                    'dg.deleted_at' =>  null,
                    'df.status'         =>  "active",
                    'dg.status'         =>  "active",
                ])
                //->where('df.field_id','<>','student_photo')
                //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
                ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','si.value','df.id as dfid')
                ->get();

            $coreSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,$className->id,null,null,null,null,"Core");

            $allSectionOfClass  =   MyHelper::academic("sections",$this->currentSessionId,$className->id);

            $allottedElectiveSubjects=DB::table('subjects')
                ->join('elective_subjects_allocations as esa','subjects.id','esa.subject_id')
                ->where([
                    'esa.student_id'    =>  $id,
                    'esa.acc_session_id'    =>  $this->currentSessionId,
                    'esa.section_id'    =>  $singleDetail->section_id,
                ])
                ->select('subjects.name')
                ->orderBy('subjects.name','asc')
                ->get();

            $allElectiveSubjects = DB::select('select id,name from subjects where subjects.subject_type="Elective" and id not in (select subjects.id from subjects join elective_subjects_allocations as esa where (esa.subject_id=subjects.id  and esa.student_id=:studentid) and subjects.subject_type="Elective")', ['studentid'=>$id]);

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
                ->select('fr.rule_type','df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id','df.field_id')
                ->get();

            $studentParent=null;
            if ($singleDetail->parent_id<>null)
            {
                $studentParent  =   ParentGuardian::findOrFail($singleDetail->parent_id);
            }

            $options=FieldOption::all();
        }
        elseif (Auth::user()->user_type == "teacher")
        {
            $singleDetail = Teacher::findOrFail($id);

            $details = DB::table('teacher_inserts as ti')
                ->join('dynamic_fields as df', 'df.id', 'ti.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_options as fo', 'fo.id', 'ti.value')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'ti.teacher_id'     => $id,
                    'ti.deleted_at'     => null,
                    'df.deleted_at'     => null,
                    'dg.deleted_at'     => null,
                ])
                //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
                ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','ti.value','df.id as dfid')
                ->get();

            $groupType      = GroupType::where('group_type', "teacher")->first();
            $dynamicGroup   = DynamicGroup::orderBy('position', 'ASC')->where([
                'group_type_id' =>  $groupType->id,
                'status'        =>  "active"
            ])->get();

            //dynamic group & dynamic field join
            $allDynamicFields=DB::table('dynamic_fields as df')
                ->join('dynamic_groups as dg', 'dg.id', 'df.dynamic_group_id')
                ->join('field_types as ft', 'ft.id', 'df.field_type_id')
                ->where([
                    'dg.group_type_id'  =>  $groupType->id,
                    'dg.deleted_at'     =>  null,
                    'df.deleted_at'     =>  null,
                ])
                ->orderBy('df.position',"ASC")
                ->select('df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id')
                ->get();

//            dd($allDynamicFields);

            $options=FieldOption::all();

            $teacherDetail   =   MyHelper::singleUserDetail($id,"teacher");

            $section = DB::table('section_time_tables')
                ->join('time_set_periods','time_set_periods.id','section_time_tables.period_id')
                ->join('subjects','subjects.id','section_time_tables.subject_id')
                ->join('school_rooms','school_rooms.id','section_time_tables.room_id')
                ->join('sections','sections.id','section_time_tables.section_id')
                ->join('classes','classes.id','sections.classid')
                ->where(['section_time_tables.teacher_id' => $id,])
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
                ->groupBy('subjects.name','classes.code')
                ->get();

        }

        $data = [
            'sectionName'               =>  $sectionName,
            'className'                 =>  $className,
            'details'                   =>  $details,
            'allottedElectiveSubjects'  =>  $allottedElectiveSubjects,
            'singleDetail'              =>  $singleDetail,
            'dynamicGroup'              =>  $dynamicGroup,
            'allDynamicFields'          =>  $allDynamicFields,
            'allElectiveSubjects'       =>  $allElectiveSubjects,
            'coreSubjects'              =>  $coreSubjects,
            'allSectionOfClass'         =>  $allSectionOfClass,
            'options'                   =>  $options,
            'studentParent'             =>  $studentParent,
            'allClasses'                =>  $allClasses,
            'student_id'                =>  $id,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
            'type'                      =>  "student",
            'teacherDetail'             => $teacherDetail,
             'id'                           =>  $id,
//            'allTeacherClassCapabilities'   =>  $allTeacherClassCapabilities,
//            'allCapableClasses'             =>  $allCapableClasses,
            'section'                      =>  $section,
//            'subjects'                      =>  $subjects,
//            'capableSubjects'               =>  $capableSubjects,
//            'classSubjects'                 =>  $classSubjects,
//            'electiveSubjects'              =>  $electiveSubjects
        ];

//        dd($data);

        return view("mobile.pages.user-profile",$data);
    }

    //calendar
    public function getUserProfileAttendance($sId)
    {
        $allDetails = DB::table('student_attendances as sa')
            ->join('subjects as sub','sub.id','=','sa.subject_id')
            ->join('attendance_statuses as ast','ast.id','=','sa.attendance_status_id')
//            ->join('manage_sessions as ms','ms.id','=','sa.session_id')
            ->where('student_id',$sId)
            ->select('sa.attendance_date','ast.status_code','ast.status_name','ast.status_color','sub.name as subject_name')
            ->get();

        $events =   [];

        foreach ($allDetails as $singleDetail)
        {
            $events[]  =  Calendar::event(
                $singleDetail->status_color,
                true,
                "$singleDetail->attendance_date",
                "$singleDetail->attendance_date",
                "",
                [
//                    'url'       => route('user-single-attendance'),
                    'textColor' => 'white',
                    'color'     =>  $singleDetail->status_color,
                    'display' => 'background',
                ]
            );
        }

        $calendar   =   \Calendar::addEvents($events)
            ->setOPtions([
                'firstday'=>1
            ])->setCallbacks([

            ]);

        $data = [
            'calendar' => $calendar,
            'sId' => $sId
        ];

        return view('mobile.pages.user-profile-attendance',$data);
    }

    // single user attendance detail
    public function singleAttendanceDetail($start,$id)
    {
        $timeTable = [];
        $section = [];
        $studentDetails = [];
        $timeSets = [];
        $attendance = [];

        if((Auth::user()->user_type == "student") || (Auth::user()->user_type == "parent"))
        {
            $studentDetails   =   MyHelper::singleUserDetail($id,"student");
            $sectionId = AdmittedStudent::where(['id' => $id])->first();
            $sectionTimeSetId = SectionTimeSet::where('section_id',$sectionId->section_id)->first();

            $timeSets = TimeSetPeriod::where([
                'deleted_at'    => null,
                'time_set_id'   =>  $sectionTimeSetId->time_sets_id
            ]) ->orderBy('start_time','ASC')->get();


//            $timeSets = TimeSetPeriod::where(['deleted_at' => null]) ->orderBy('start_time','ASC')->get();

            $attendance = DB::table('section_time_tables')
                ->join('student_attendances','student_attendances.day_period_id','section_time_tables.id')
                ->join('attendance_statuses','attendance_statuses.id','student_attendances.attendance_status_id')
                ->where([
                    'section_time_tables.section_id' => $sectionId->section_id,
                    'section_time_tables.date' => $start,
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
                    'section_time_tables.date' => $start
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
        elseif(Auth::user()->user_type == "teacher")
        {
            $studentDetails   =   MyHelper::singleUserDetail($id,"teacher");

            $section = DB::table('section_time_tables')
                ->join('time_set_periods','time_set_periods.id','section_time_tables.period_id')
                ->join('subjects','subjects.id','section_time_tables.subject_id')
                ->join('school_rooms','school_rooms.id','section_time_tables.room_id')
                ->join('sections','sections.id','section_time_tables.section_id')
                ->join('classes','classes.id','sections.classid')
                ->where(['section_time_tables.teacher_id' => $id,'section_time_tables.date' => $start])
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

        $data = [
            'studentDetails' => $studentDetails,
            'timeTable'      => $timeTable,
            'timeSets'       => $timeSets,
            'attendance'     => $attendance,
            'section'        => $section
        ];

        return view('mobile.pages.single_user_attendance_detail',$data);
    }

    //single user health record
    public function singleHealthRecord($id)
    {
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
        $studentDetails   =   MyHelper::singleUserDetail($id,"student");

        return view('mobile.pages.user-profile-health-record',[
            'student_id'                =>  $id,
            'studentAllergies'          =>  $studentAllergies,
            'studentMedicalNote'        =>  $studentMedicalNote,
            'studentMedications'        =>  $studentMedications,
            'studentBloodGroup'         =>  $studentBloodGroup,
            'studentImmunization'       =>  $studentImmunization,
            'studentRoutineCheckUpLogs' =>  $studentRoutineCheckUpLogs,
            'studentIncidentLogs'       =>  $studentIncidentLogs,
            'studentAttachment'         =>  $studentAttachment,
            'studentAcademic'           =>  $studentAcademic,
            'studentDetails'            =>  $studentDetails,
        ]);
//        return view('mobile.pages.user-profile-health-record');
    }

    //give attendance teacher
    public function attendanceListTeacher($id)
    {
        $day_period_id  =   $id;
        $period_details =   SectionTimeTable::findOrFail($id);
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
        elseif ($checkSubject->subject_type=="Elective")
        {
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
        else {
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

        $AbsentArr = DB::table('student_attendances as sa')
            ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
            ->where([
                'sa.day_period_id' => $day_period_id,
                'as.status_code' => 'A'
            ])
            ->select('sa.attendance_status_id','as.status_code','as.status_color','sa.student_id')
            ->get();

        $presentArr = DB::table('student_attendances as sa')
            ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
            ->where([
                'sa.day_period_id' => $day_period_id,
                'as.status_code' => 'P'
            ])
            ->select('sa.attendance_status_id','as.status_code','as.status_color','sa.student_id')
            ->get();

        $present = count($presentArr);
        $absent = count($AbsentArr);
        $other = count($allStudentsAttendance) - ($present + $absent);

        $data = [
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
            'present'                   => $present,
            'absent'                    => $absent,
            'other'                     => $other
        ];

//        dd($data);
        return view('mobile.pages.user_profile_attendance_list_teacher',$data);
    }

    //upload student profile picture
    public function uploadStudentImage()
    {
        $data = ['applications' => null,'unique_id'=>null];
        return view('mobile.pages.Student.Upload.upload_profile_picture',$data);
    }

    //search student by unique id
    public function searchStudent(Request $request)
    {
        $request->validate([
            'search' =>  'required|exists:logins,unique_id',
        ]);
        $loginTable =   Login::where([
            'unique_id'   =>  $request->search,
            //'user_type'   =>  "student"
        ])->first();
        if ($loginTable->user_type=="student") {
            $user = AdmittedStudent::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Unique Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "student");
        }
        else if ($loginTable->user_type=="teacher") {
            $user = Teacher::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Unique Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "teacher");
        }
        else if ($loginTable->user_type=="staff") {
            $user = DynamicFieldUser::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Unique Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "staff");
        }
        else{
            return redirect()->back()->with('error',"Please enter unique id for student/teacher/staff");
        }
        return view('mobile.pages.Student.Upload.upload_profile_picture',[
            'applications'      =>  array($user_details),
            'unique_id'         =>  $request->search,
            'user_type'         =>  $loginTable->user_type
        ]);
    }

    //save student profile picture
    public function saveStudentProfilePicture(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'unique_id' =>  'required|exists:logins,unique_id',
            'image'     =>  'required|mimes:jpeg,jpg,png|max:10000'
        ]);
        $loginTable =   Login::where([
            'unique_id'   =>  $request->unique_id,
        ])->first();
        if ($loginTable->user_type=="student") {

            $groupType = GroupType::where('group_type', 'student')->first();

            $df = DB::table('dynamic_fields')
                ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
                ->join('field_types', 'field_types.id', 'dynamic_fields.field_type_id')
                ->where([
                    'dynamic_groups.group_type_id' => $groupType->id,
                    'dynamic_fields.field_id' => 'student_photo',
                    'dynamic_groups.deleted_at' => null,
                    'dynamic_fields.deleted_at' => null,
                    'dynamic_fields.status' => "active",
                    'dynamic_groups.status' => "active",
                ])
                ->select('dynamic_fields.id', 'dynamic_fields.label_name', 'field_types.field_type')
                ->first();
            if ($df) {
                $check = StudentInsert::where(['student_id' => $loginTable->user_id, 'dynamic_field_id' => $df->id]);

                if ($check->exists()) {
                    $insert = StudentInsert::where(['student_id' => $loginTable->user_id, 'dynamic_field_id' => $df->id])->first();
                    Storage::delete('public/pre-admission/photos/'.$insert->value);
                    Storage::delete('public/pre-admission/photos_thumbnails/'.$insert->value);

//            if ($request->hasFile($request->image)){
//                $mypath = Storage::putFile('public/pre-admission/photos', $request->image);
//                $image_unique_id = explode('/', trim($mypath, '/'))[3];
//                $insert->value = $image_unique_id;
//            }

//            dd($request->all());
                    $mypath = Storage::putFile('public/pre-admission/photos', $request->image);
                    $image_unique_id = explode('/', trim($mypath, '/'))[3];
                    $insert->value = $image_unique_id;
                    $insert->update();
                    //compress start
                    $img_type       = explode('.',$image_unique_id)[1];
                    $imageUrl = asset('/storage/pre-admission/photos/' . $image_unique_id);
                    //thumbnail start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(300, 400)->encode($img_type);
                    Storage::put('public/pre-admission/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                    //thumbnail end
                    //medium start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(600, 800)->encode($img_type);
                    Storage::put('public/pre-admission/photos_medium/' . $image_unique_id, $myImage->encode());
                    //medium end
                    //compress end

                } else {
                    $insert = new StudentInsert();
                    $insert->student_id = $loginTable->user_id;
                    $insert->dynamic_field_id = $df->id;
                    $mypath = Storage::putFile('public/pre-admission/photos', $request->image);
                    $image_unique_id = explode('/', trim($mypath, '/'))[3];
                    $insert->value = $image_unique_id;
                    $insert->save();
                    //compress start
                    $img_type       = explode('.',$image_unique_id)[1];
                    $imageUrl = asset('/storage/pre-admission/photos/' . $image_unique_id);
                    //thumbnail start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(300, 400,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/pre-admission/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                    //thumbnail end
                    //medium start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(600, 800,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/pre-admission/photos_medium/' . $image_unique_id, $myImage->encode());
                    //medium end
                    //compress end

                }

                return redirect()->back()->with('success', 'Student profile picture saved successfully');
            }
            else{
                return redirect()->back()->with('error', 'Student dynamic photo field is either disable/deleted');
            }
        }
        else if ($loginTable->user_type=="teacher") {
//            dd('teacher');
            $groupType = GroupType::where('group_type', 'teacher')->first();
            $df = DB::table('dynamic_fields')
                ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
                ->join('field_types', 'field_types.id', 'dynamic_fields.field_type_id')
                ->where([
                    'dynamic_groups.group_type_id'  =>  $groupType->id,
                    'dynamic_fields.field_id'       =>  'teacher_photo',
                    'dynamic_groups.deleted_at'     =>  null,
                    'dynamic_fields.deleted_at'     =>  null,
                    'dynamic_fields.status'         =>  "active",
                    'dynamic_groups.status'         =>  "active",
                ])
                ->select('dynamic_fields.id', 'dynamic_fields.label_name', 'field_types.field_type')
                ->first();
            if ($df) {
                $check = TeacherInsert::where(['teacher_id' => $loginTable->user_id, 'dynamic_field_id' => $df->id]);
                if ($check->exists()) {
//                    dd('exists');
                    $insert = TeacherInsert::where(['teacher_id' => $loginTable->user_id, 'dynamic_field_id' => $df->id])->first();
                    Storage::delete('public/teachers/photos/'.$insert->value);
                    Storage::delete('public/teachers/photos_thumbnails/'.$insert->value);

                    $mypath = Storage::putFile('public/teachers/photos', $request->image);
                    $image_unique_id = explode('/', trim($mypath, '/'))[3];
                    $insert->value = $image_unique_id;
                    $insert->update();
                    //compress start
                    $img_type       = explode('.',$image_unique_id)[1];
                    $imageUrl = asset('/storage/teachers/photos/' . $image_unique_id);
                    //thumbnail start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(300, 400,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/teachers/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                    //thumbnail end
                    //medium start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(600, 800,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/teachers/photos_medium/' . $image_unique_id, $myImage->encode());
                    //medium end
                    //compress end
                } else {
//                    dd('not exist');
                    $insert = new TeacherInsert();
                    $insert->teacher_id = $loginTable->user_id;
                    $insert->dynamic_field_id = $df->id;
                    $mypath = Storage::putFile('public/teachers/photos', $request->image);
                    $image_unique_id = explode('/', trim($mypath, '/'))[3];
                    $insert->value = $image_unique_id;
                    $insert->save();
                    //compress start
                    $img_type       = explode('.',$image_unique_id)[1];
                    $imageUrl = asset('/storage/teachers/photos/' . $image_unique_id);
                    //thumbnail start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(300, 400,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/teachers/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                    //thumbnail end
                    //medium start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(600, 800,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/teachers/photos_medium/' . $image_unique_id, $myImage->encode());
                    //medium end
                    //compress end
                }
                return redirect()->back()->with('success', 'Teacher profile picture saved successfully');
            }
            else{
                return redirect()->back()->with('error', 'Teacher dynamic photo field is either disable/deleted');
            }
        }
        else if ($loginTable->user_type=="staff") {
            $groupType = GroupType::where('group_type', 'staff')->first();
            $df = DB::table('dynamic_fields')
                ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
                ->join('field_types', 'field_types.id', 'dynamic_fields.field_type_id')
                ->where([
                    'dynamic_groups.group_type_id'  =>  $groupType->id,
                    'dynamic_fields.field_id'       =>  'staff_photo',
                    'dynamic_groups.deleted_at'     =>  null,
                    'dynamic_fields.deleted_at'     =>  null,
                    'dynamic_fields.status'         =>  "active",
                    'dynamic_groups.status'         =>  "active",
                ])
                ->select('dynamic_fields.id', 'dynamic_fields.label_name', 'field_types.field_type')
                ->first();
            if ($df) {
                $check = DynamicFieldUserData::where(['user_id' => $loginTable->user_id, 'dynamic_field_id' => $df->id]);
                if ($check->exists()) {
                    $insert = DynamicFieldUserData::where(['user_id' => $loginTable->user_id, 'dynamic_field_id' => $df->id])->first();
                    Storage::delete('public/staff/photos/'.$insert->value);
                    Storage::delete('public/staff/photos_thumbnails/'.$insert->value);
                    $mypath = Storage::putFile('public/staff/photos', $request->image);
                    $image_unique_id    = explode('/', trim($mypath, '/'))[3];
                    $insert->value      = $image_unique_id;
                    $insert->update();
                    //compress start
                    $img_type       = explode('.',$image_unique_id)[1];
                    $imageUrl = asset('/storage/staff/photos/' . $image_unique_id);
                    //thumbnail start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(300, 400,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/staff/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                    //thumbnail end
                    //medium start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(600, 800)->encode($img_type);
                    Storage::put('public/staff/photos_medium/' . $image_unique_id, $myImage->encode());
                    //medium end
                    //compress end
                }
                else {
                    $insert = new DynamicFieldUserData();
                    $insert->user_id            = $loginTable->user_id;
                    $insert->dynamic_field_id   = $df->id;
                    $mypath = Storage::putFile('public/staff/photos', $request->image);
                    $image_unique_id            = explode('/', trim($mypath, '/'))[3];
                    $insert->value              = $image_unique_id;
                    $insert->save();
                    //compress start
                    $img_type       = explode('.',$image_unique_id)[1];
                    $imageUrl = asset('/storage/staff/photos/' . $image_unique_id);
                    //thumbnail start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(300, 400,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode($img_type);
                    Storage::put('public/staff/photos_thumbnails/' . $image_unique_id, $myImage->encode());
                    //thumbnail end
                    //medium start
                    $myImage        = Image\Facades\Image::make(file_get_contents($imageUrl))->resize(600, 800)->encode($img_type);
                    Storage::put('public/staff/photos_medium/' . $image_unique_id, $myImage->encode());
                    //medium end
                    //compress end
                }
                return redirect()->back()->with('success', 'Staff profile picture saved successfully');
            }
            else{
                return redirect()->back()->with('error', 'Staff dynamic photo field is either disable/deleted');
            }
        }
        else{
            return redirect()->back()->with('error', 'Please upload profile picture for student');
        }

    }

}

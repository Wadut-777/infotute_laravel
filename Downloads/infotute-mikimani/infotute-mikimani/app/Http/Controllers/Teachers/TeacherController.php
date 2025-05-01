<?php

namespace App\Http\Controllers\Teachers;

use App\Jobs\otpJob;
use App\Login;
use App\mobileVerificationOtp;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicSession\SessionSection;
use App\models\Attendance\ManageAttendance;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\Library\BookCopy;
use App\models\Library\BookIssue;
use App\models\Parents\ParentGuardian;
use App\models\RFID\MapRFIDUser;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Students\StudentInsert;
use App\models\Subject;
use App\models\Teacher\TeacherClassCapable;
use App\models\Teacher\TeacherSectionCapable;
use App\models\Teacher\TeacherSubjectCapable;
use App\models\Teachers\SubjectAllocation;
use App\models\Teachers\Teacher;
use App\models\Teachers\TeacherAttachment;
use App\models\Teachers\TeacherBloodGroup;
use App\models\Teachers\TeacherInsert;
use App\models\Teachers\TeacherRoutineCheckUp;
use App\models\User\UserType;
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
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;

class  TeacherController extends Controller{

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

    public function searchTeacher(Request $request){
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $userArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->unique_id,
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
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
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
       /* return view("teachers.teachers-applications",[
            'allTeachers'    =>    $userArray,
//            'allTeachers'    =>    array($userArray)
            'unique_id'         =>  $request->unique_id,
        ]);  */
        return view("teachers.teachers-applications_new",[
            'allTeachers'    =>    $userArray,
//            'allTeachers'    =>    array($userArray)
            'unique_id'         =>  $request->unique_id,
        ]);
    }

    public function searchTeacherSkills(Request $request){
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $userArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->unique_id,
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
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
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
       /* return view("teachers.teachers-applications",[
            'allTeachers'    =>    $userArray,
//            'allTeachers'    =>    array($userArray)
            'unique_id'         =>  $request->unique_id,
        ]);  */

        return view("teachers.teacher-subject-allocation_new",[
            'allTeachers'    =>    $userArray,
//            'allTeachers'    =>    array($userArray)
            'unique_id'         =>  $request->unique_id,
        ]);
    }

    public function searchTeacherSkillsNew(Request $request){
       // dd($request->all());
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $userArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->unique_id,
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
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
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

        return view("teachers.teacher-subject-allocation_new1",[
            'allTeachers'    =>    $userArray,
//            'allTeachers'    =>    array($userArray)
            'unique_id'         =>  $request->unique_id,
        ]);
    }

    public function saveTeacherSkillElectiveSubject(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            /*DB::table('subjects as sub')
                ->joins('teacher_subject_capables tsc','sub.id','=','tsc.subject_id')
                ->where([
                    ['tsc.acc_session_id'   =>  $this->currentSessionId],
                    ['tsc.teacher_id'       =>  $request->tid],
                    ['sub.subject_type'     =>  "Elective"],
                ])->delete();*/
            /*TeacherSubjectCapable::where([
                ['acc_session_id'   =>  $this->currentSessionId],
                ['teacher_id'       =>  $request->tid]
            ])->delete();*/

            //TODO delete unselected elective subjects
            $subids =   [];
            foreach ($request->subjects as $key=>$sinEleSub){
                if (!TeacherSubjectCapable::where([
                    ['acc_session_id',$this->currentSessionId],
                    ['teacher_id',$request->tid],
                    ['subject_id',$sinEleSub],
                ])->exists()){
                    $newTeacherSubjectCapable   =   new TeacherSubjectCapable;
                    $newTeacherSubjectCapable->acc_session_id   =   $this->currentSessionId;
                    $newTeacherSubjectCapable->teacher_id       =   $request->tid;
                    $newTeacherSubjectCapable->subject_id       =   $sinEleSub;
                    $newTeacherSubjectCapable->save();
                    $subids[]   =   $sinEleSub;
                }
            }
            DB::commit();
            return redirect()->back()->with([
                'status'   =>  "success",
                'message'  =>  "Successful"
            ]);
        }
        Catch(\Exception $e){
            DB::rollBack();
            return redirect()->back()->with([
                'status'   =>  "error",
                'message'  =>  $e
            ]);
        }
    }

    public function saveTeacherSubjectCapable($tid,Request $request){
        //dd($request->all(),$tid);
        if (TeacherSubjectCapable::where([
                ['teacher_id','=',$tid],
                ['subject_id','=',$request->subjectId],
                ['class_id','=',$request->classId],
                ['acc_session_id','=',$this->currentSessionId],
        ])->delete()){
            //dd('if');
            return response()->json([
                'status'   =>  'success',
                'message'  =>  "deleted"
            ]);
        }
        else{
            //dd('else');
            $newTeacherSubjectCapable   =   new TeacherSubjectCapable;
            $newTeacherSubjectCapable->acc_session_id   =   $this->currentSessionId;
            $newTeacherSubjectCapable->teacher_id   =   $tid;
            $newTeacherSubjectCapable->subject_id   =   $request->subjectId;
            $newTeacherSubjectCapable->class_id   =   $request->classId;
            if ($newTeacherSubjectCapable->save()){
                return response()->json([
                   'status'   =>  'success',
                   'message'  =>  "Added"
                ]);
            }
            else{
                return response()->json([
                    'status' =>  'fail',
                ]);
            }
        }
    }

    public function saveTeacherSkill($tid,Request $request){
        //dd($request->all());
        TeacherClassCapable::where([
            'teacher_id'  =>  $tid,
            'acc_session_id'   =>  $this->currentSessionId
        ])->delete();

        foreach ($request->classes as $key=>$classId){
            /*if (TeacherClassCapable::where([
                'teacher_id'  =>  $tid,
                'class_id'    =>  $classId,
            ])->first()){

            }
            else{*/
                $newTeacherClassCapable  =   new TeacherClassCapable;
                $newTeacherClassCapable->acc_session_id   =   $this->currentSessionId;
                $newTeacherClassCapable->teacher_id =  $tid;
                $newTeacherClassCapable->class_id   =  $classId;
                $newTeacherClassCapable->save();
            //}
        }
        return redirect()->back()->with('success','Teacher Class Capability Successful');
    }

    public function teacherSkills($tid){
        $teacherDetails   =   MyHelper::singleUserDetail($tid,"teacher");
        $user_details   =   (object)MyHelper::singleUserDetail($tid,"teacher");
       //dd($user_details);
        $allTeacherClassCapabilities    =   TeacherClassCapable::where([
            'teacher_id'    =>  $tid,
            'acc_session_id'    =>  $this->currentSessionId
        ])->get();
        //$allDept     =  Department::where('status','active')->orderBy('name','asc')->get();
        $allClasses  =  MyHelper::academic('classes',$this->currentSessionId);
        //$allClasses  =  Clas::where('status','active')->orderBy('name','ASC')->get();

        $allCapableClasses  =   DB::table('teacher_class_capables as tcc')
                                ->join('classes as c','c.id','=','tcc.class_id')
                                ->where([
                                    'tcc.acc_session_id'    =>  $this->currentSessionId,
                                    'tcc.teacher_id'    =>  $tid,
                                    'tcc.deleted_at'    =>  null,
                                    'c.deleted_at'      =>  null
                                ])
                                ->get();
        //dd($allCapableClasses);
        $sections           =   DB::table('teacher_class_capables as tcc')
                                ->join('sections as s','tcc.class_id','=','s.classid')
//                                ->where('tcc.teacher_id',$tid)
//                                ->where('s.deleted_at','=',null)
                                ->where([
                                    'tcc.acc_session_id'    =>  $this->currentSessionId,
                                    'tcc.teacher_id'    =>  $tid,
                                    'tcc.deleted_at'    =>  null,
                                    's.deleted_at'      =>  null
                                ])
                                ->get();

        $subjects          =   DB::table('teacher_class_capables as tcc')
                                ->join('classes as cls','cls.id','=','tcc.class_id')
                                ->join('academic_link_subject_classes as als','als.class_id','=','cls.id')
                                ->join('subjects as sub','sub.id','=','als.subject_id')
                                ->where([
                                    ['tcc.teacher_id'   ,'=',  $tid],
                                    ['tcc.acc_session_id'   ,'=',  $this->currentSessionId],
                                    ['tcc.deleted_at'   ,'=',  null],
                                    ['cls.deleted_at'   ,'=',  null],
                                    ['als.deleted_at'   ,'=',  null],
                                    ['sub.deleted_at'   ,'=',  null],
                                    /*['sub.subject_type'   ,'=',  "Core"],*/
                                ])
                               /* ->where('tcc.teacher_id',$tid)
                                ->where('s.deleted_at','=',null)
                                ->where('sub.deleted_at','=',null)*/
                                ->select('sub.id as subId','sub.name as subName','sub.subject_type')
                                //->select('sub.id as subId','sub.name as subName','sub.sectionid as subSectionId')
                                ->get();

        //dd($subject);

        $classSubjects      =   DB::table('subjects as sub')
                                ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
                                ->where([
                                    ['sub.status','=','active'],
                                    ['clsSub.acc_session_id','=',$this->currentSessionId],
                                    ['clsSub.display','=', 1],
                                    ['clsSub.status','=','active'],
                                    ['sub.deleted_at','=',null],
                                    ['clsSub.deleted_at','=',null],
                                    /*['sub.subject_type'   ,'=',  "Core"],*/
                                ])
                                ->select('sub.name as subName','sub.id as subId','clsSub.class_id as classId','sub.subject_type')
                                ->get();
        $capableSubjects    =   TeacherSubjectCapable::where([
                                    ['teacher_id',$tid],
                                    ['acc_session_id',$this->currentSessionId]
                                ])->get();
        /*$electiveSubjects   =   Subject::where([
                                    ['subject_type','Elective'],
                                ])->get();*/
        //dd($classSubjects);
        /* return view('teachers.teacher-skills',[
            'tid'                           =>  $tid,
            //'allDept'                       =>  $allDept,
            'allClasses'                    =>  $allClasses,
            'allTeacherClassCapabilities'   =>  $allTeacherClassCapabilities,
            'allCapableClasses'             =>  $allCapableClasses,
            'sections'                      =>  $sections,
            'subjects'                      =>  $subjects,
            'capableSubjects'               =>  $capableSubjects,
            'classSubjects'                 =>  $classSubjects,
            //'electiveSubjects'              =>  $electiveSubjects
            'user_details'                  =>  $user_details
        ]); */
        return view('teachers.teacher-skills_new1',[
            'tid'                           =>  $tid,
            //'allDept'                       =>  $allDept,
            'allClasses'                    =>  $allClasses,
            'allTeacherClassCapabilities'   =>  $allTeacherClassCapabilities,
            'allCapableClasses'             =>  $allCapableClasses,
            'sections'                      =>  $sections,
            'subjects'                      =>  $subjects,
            'capableSubjects'               =>  $capableSubjects,
            'classSubjects'                 =>  $classSubjects,
            //'electiveSubjects'              =>  $electiveSubjects
            'user_details'                  =>  $user_details,
            'user_id'              =>  $tid,
            'teacherDetails'    =>  $teacherDetails
        ]);
    }

    public function teacherSkillsNew(Request $request){
     //   dd($request->all());
        $teacher_id = Login::where([
            'unique_id' => $request->unique_id
        ])->first();
     //     dd($teacher_id);
        $user_details   =   (object)MyHelper::singleUserDetail($teacher_id->user_id,"teacher");
        $teacherDetails   =   MyHelper::singleUserDetail($teacher_id->user_id,"teacher");
//dd($teacherDetails);
        $allTeacherClassCapabilities    =   TeacherClassCapable::where([
            'teacher_id'    =>  $teacher_id->user_id,
            'acc_session_id'    =>  $this->currentSessionId
        ])->get();
        //$allDept     =  Department::where('status','active')->orderBy('name','asc')->get();
        $allClasses  =  MyHelper::academic('classes',$this->currentSessionId);
        //$allClasses  =  Clas::where('status','active')->orderBy('name','ASC')->get();

        $allCapableClasses  =   DB::table('teacher_class_capables as tcc')
                                ->join('classes as c','c.id','=','tcc.class_id')
                                ->where([
                                    'tcc.acc_session_id'    =>  $this->currentSessionId,
                                    'tcc.teacher_id'    =>  $teacher_id->user_id,
                                    'tcc.deleted_at'    =>  null,
                                    'c.deleted_at'      =>  null
                                ])
                                ->get();
//dd($allCapableClasses);
        $sections           =   DB::table('teacher_class_capables as tcc')
                                ->join('sections as s','tcc.class_id','=','s.classid')
//                                ->where('tcc.teacher_id',$tid)
//                                ->where('s.deleted_at','=',null)
                                ->where([
                                    'tcc.acc_session_id'    =>  $this->currentSessionId,
                                    'tcc.teacher_id'    =>  $teacher_id->user_id,
                                    'tcc.deleted_at'    =>  null,
                                    's.deleted_at'      =>  null
                                ])
                                ->get();

        $subjects          =   DB::table('teacher_class_capables as tcc')
                                ->join('classes as cls','cls.id','=','tcc.class_id')
                                ->join('academic_link_subject_classes as als','als.class_id','=','cls.id')
                                ->join('subjects as sub','sub.id','=','als.subject_id')
                                ->where([
                                    ['tcc.teacher_id'   ,'=',  $teacher_id->user_id],
                                    ['tcc.acc_session_id'   ,'=',  $this->currentSessionId],
                                    ['tcc.deleted_at'   ,'=',  null],
                                    ['cls.deleted_at'   ,'=',  null],
                                    ['als.deleted_at'   ,'=',  null],
                                    ['sub.deleted_at'   ,'=',  null],
                                    /*['sub.subject_type'   ,'=',  "Core"],*/
                                ])
                               /* ->where('tcc.teacher_id',$tid)
                                ->where('s.deleted_at','=',null)
                                ->where('sub.deleted_at','=',null)*/
                                ->select('sub.id as subId','sub.name as subName','sub.subject_type')
                                //->select('sub.id as subId','sub.name as subName','sub.sectionid as subSectionId')
                                ->get();

        //dd($subject);

        $classSubjects      =   DB::table('subjects as sub')
                                ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
                                ->where([
                                    ['sub.status','=','active'],
                                    ['clsSub.acc_session_id','=',$this->currentSessionId],
                                    ['clsSub.status','=','active'],
                                    ['sub.deleted_at','=',null],
                                    ['clsSub.deleted_at','=',null],
                                    /*['sub.subject_type'   ,'=',  "Core"],*/
                                ])
                                ->select('sub.name as subName','sub.id as subId','clsSub.class_id as classId','sub.subject_type')
                                ->get();
        $capableSubjects    =   TeacherSubjectCapable::where([
                                    ['teacher_id',$teacher_id->user_id],
                                    ['acc_session_id',$this->currentSessionId]
                                ])->get();
        /*$electiveSubjects   =   Subject::where([
                                    ['subject_type','Elective'],
                                ])->get();*/
        //dd($capableSubjects);

        return view('teachers.teacher-skills_new1',[
            'tid'                           =>  $teacher_id->user_id,
            //'allDept'                       =>  $allDept,
            'allClasses'                    =>  $allClasses,
            'allTeacherClassCapabilities'   =>  $allTeacherClassCapabilities,
            'allCapableClasses'             =>  $allCapableClasses,
            'sections'                      =>  $sections,
            'subjects'                      =>  $subjects,
            'capableSubjects'               =>  $capableSubjects,
            'classSubjects'                 =>  $classSubjects,
            //'electiveSubjects'              =>  $electiveSubjects
            'user_details'                  =>  $user_details,
            'teacherDetails'    =>  $teacherDetails,
            'user_id'    =>  $teacher_id->user_id,
        ]);
    }

    //method to save teacher subject allocation
    public function saveTeacherSubjectAllocation(Request $request){
        $neededFormData     =   $request->subjects;
        foreach ($neededFormData as $key=>$value){
            $subjectID      =   $key;
            $deletePrevAlloted      =   SubjectAllocation::where(['subject_id'=>$subjectID,'acc_session_id'=>$this->currentSessionId])->delete();
            foreach ($value as $val){
                $check      =       SubjectAllocation::where(['teacher_id'=>$val,'subject_id'=>$subjectID,'acc_session_id'=>$this->currentSessionId])->first();
                if ($check==0){
                    $subjectAllocationSave  =   new SubjectAllocation;
                    $subjectAllocationSave->teacher_id      =   $val;
                    $subjectAllocationSave->subject_id      =   $subjectID;
                    $subjectAllocationSave->acc_session_id  =   $this->currentSessionId;
                    $subjectAllocationSave->save();
                }
            }
        }
        $allSubjectAllocation   =   SubjectAllocation::where([
                                        ['status','active'],
                                        ['acc_session_id',$this->currentSessionId],
                                    ])->get();
        return Redirect()->back()->with('success', 'Success')->with('allSubjectAllocation',$allSubjectAllocation);
    }

    //method to view teacher subject allocation page based on section
    public function showSubjectAllocation(Request $request){
        //$allClasses     =   Clas::orderBy('name','asc')->get();
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);
        $sectionID      =   Section::findOrFail($request->section);

        //$allClassSections   =   Section::where('classid',$sectionID->classid)->get();
        $allClassSections   =     MyHelper::academic('sections',$this->currentSessionId,$request->clas);

        $teacherGroupTypeID =GroupType::where('group_type','teacher')->first();

        $teacherFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_first_name')
            ->select('df.id')
            ->first();
        $teachersFirstName=DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherFirstNameDFid->id)
            ->select('ti.teacher_ID','ti.value')
            ->get();

        $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_last_name')
            ->select('df.id')
            ->first();
        $teachersLastName       =   DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherLastNameDFid->id)
            ->select('ti.teacher_ID','ti.value')
            ->get();
        //dd($teachersFirstName,$teachersLastName);

        /*if ($request->department!=0){
            $deptName   =   Department::where('id',$request->department)->first();
            $deptName   =   $deptName->name;
        }
        else{
            $deptName   =   "No Department";
        }*/

        //$className      =   Clas::findOrFail($request->clas);
        //$className      =   $className->name;
        //$sectionName    =   Section::findOrFail($request->section);
        //$sectionName    =   $sectionName->name;

        //$allDept        =   Department::orderBy('name', 'asc')->get();

        //$sectionSubjects=   Subject::where('sectionid',$request->section)->get();
        $classSubjects  =   DB::table('subjects as sub')
                            ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
                            ->where([
                                ['clsSub.class_id','=',$request->clas],
                                ['clsSub.deleted_at','=',null],
                                ['sub.status','=','active'],
                                ['sub.deleted_at','=',null],
                                ['clsSub.acc_session_id','=',$this->currentSessionId],
                            ])
                            ->select('sub.id as id','sub.name as name')
                            ->orderBy('name','ASC')
                            ->get();
        //dd($classSubjects);

        $allSubjectAllocation   =   SubjectAllocation::where([
                                        ['status','active'],
                                        ['acc_session_id',$this->currentSessionId],
                                    ])->get();
        $capableSubjects        =   TeacherSubjectCapable::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'class_id'          =>  $request->clas,
        ])->get();
        //$capableSubjects        =   TeacherSubjectCapable::all();

        return view('teachers.teacher-subject-allocation1',[
            //'sectionSubjects'           =>  $sectionSubjects,
            //'allDept'                   =>  $allDept,
            //'deptName'                  =>  $deptName,
            //'className'                 =>  $className,
            //'sectionName'               =>  $sectionName,
            'teachersFirstName'         =>  $teachersFirstName,
            'teachersLastName'          =>  $teachersLastName,
            'allSubjectAllocation'      =>  $allSubjectAllocation,
            'show'                      =>  1,
            'allClasses'                =>  $allClasses,
            'allClassSections'          =>  $allClassSections,
            'section'                   =>  $request->section,
            'clas'                      =>  $request->clas,
            'capableSubjects'           =>  $capableSubjects,
            'classSubjects'             =>  $classSubjects
        ]);
    }

    public function teacherSubjectAllocationSkills(Request $request)
    {
        $allTeachers =   MyHelper::allUsers('teachers',null,null,null);
        /*$teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");*/
        $login = Login::where(['unique_id' => $request->unique_id])->first();
        return view('teachers.teacher-subject-allocation_new',[
            'allTeachers'           =>      $allTeachers,
            'unique_id'         =>  $request->unique_id,
            'user_id'         =>  $login->user_id,
           /* 'teacherDetails'    =>  $teacherDetails,
            'teacher_id'               =>  $id,*/
        ]);
    }

    public function teacherSubjectAllocationSkillsNew(Request $request)
    {
        $allTeachers =   MyHelper::allUsers('teachers',null,null,null);
        /*$teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");*/
        $teacher_id = Login::where([
            'user_type'  =>  'teacher'
        ])->first();
        //  dd($teacher_id);
        $teacherDetails   =   MyHelper::singleUserDetail($teacher_id->user_id,"teacher");
//dd($teacherDetails);
        return view('teachers.teacher-subject-allocation_new1',[
            'allTeachers'           =>      $allTeachers,
           'teacherDetails'    =>  $teacherDetails,
        ]);
    }

    //method to view teacher subject allocation page
    public function teacherSubjectAllocationDisplay(){
        /*$allDept    = Department::orderBy('name', 'asc')->get();*/
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);
        /*$allClasses     =   Clas::where([
            ['status','active'],
        ])->orderBy('name','asc')->get();
        $allCourses     =   AcademicCourse::where([['status','active']])->orderBy('name','asc')->get();*/

        return view('teachers.teacher-subject-allocation1',[
            /*'allDept'               =>  $allDept,*/
            'sectionSubjects'       =>  null,
            'deptName'              =>  null,
            'className'             =>  null,
            'sectionName'           =>  null,
            'allTeacher'            =>  null,
            'allSubjectAllocation'  =>  null,
            'show'                  =>  0,
            'allClasses'            =>  $allClasses,
            'allCourses'            =>  $allCourses
        ]);
    }

    //method to save teacher attachment
    public function saveTeacherAttachment(Request $request,$id){
        $validatedData=$request->validate([
            'Title'         =>      'required',
            'Description'   =>      'required',
            'attachment'    =>      'required'
        ]);
        \Illuminate\Support\Facades\DB::beginTransaction();
        try{
            //extension
            $filenameWithExt=$request->file('attachment')->getClientOriginalName();
            //get file name
            $filename=pathinfo($filenameWithExt,PATHINFO_FILENAME);
            //get file extension
            $extension=$request->file('attachment')->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore=$filename.'_'.time().'.'.$extension;
            //upload image to public/cover_image folder
            $path=$request->file('attachment')->storeAs('public/Teachers-Attachments',$fileNameToStore);

            $teacherAttachment      =   new TeacherAttachment;
            $teacherAttachment->teacher_id          =   $id;
            $teacherAttachment->title               =   $request->Title;
            $teacherAttachment->description         =   $request->Description;
            $teacherAttachment->attachment_name     =   $fileNameToStore;
            $teacherAttachment->save();
            \Illuminate\Support\Facades\DB::commit();

            return Redirect()->back()->with('success', 'Success');
        }
        catch (\Exception $e){
            \Illuminate\Support\Facades\DB::rollBack();
            return Redirect()->back()->with('error', 'Something went wrong');
        }

    }

    //method to save teacher routine checkup
    public function teacherRoutineCheckUp(Request $request,$id){
        $validatedData=$request->validate([
            'RoutineCheckUpDate'        =>      'required',
            'height'                    =>      'required',
            'weight'                    =>      'required'
        ]);

        $teacherRoutineCheckUp      =   new TeacherRoutineCheckUp;
        $teacherRoutineCheckUp->teacher_id      =   $id;
        $teacherRoutineCheckUp->height          =   $request->height;
        $teacherRoutineCheckUp->weight          =   $request->weight;
        $teacherRoutineCheckUp->comment         =   $request->comment;
        $teacherRoutineCheckUp->check_up_date   =   $request->RoutineCheckUpDate;
        $teacherRoutineCheckUp->save();

        return Redirect()->back()->with('success', 'Success');
    }

    //method to save teacher bloodgroup
    public function teacherBloodGroup(Request $request){
        $checkTeacherBloodGroup     =   TeacherBloodGroup::where('teacher_id',$request->teacher_id)->first();
        if ($checkTeacherBloodGroup==null){
            $checkTeacherBloodGroup     =   new TeacherBloodGroup;
            $checkTeacherBloodGroup->teacher_id     =   $request->teacher_id;
            $checkTeacherBloodGroup->blood_group    =   $request->bloodGroup;
            $checkTeacherBloodGroup->save();
            //dd("inside");
            return response()->json([
                'status' => 'success',
            ]);
        }
        else{
            $checkTeacherBloodGroup->blood_group    =   $request->bloodGroup;
            $checkTeacherBloodGroup->update();
            return response()->json([
                'status' => 'success',
            ]);
        }
    }

    //method to save teacher health record
    public function teacherHealthRecord($id){
        $teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");
        $teacherBloodGroup      =   TeacherBloodGroup::where('teacher_id',$id)->first();
        if ($teacherBloodGroup!=null){
            $teacherBloodGroup=$teacherBloodGroup->blood_group;
        }
        else{
            $teacherBloodGroup=null;
        }
        $teacherAttachment  =   TeacherAttachment::where('teacher_id',$id)->get();

        $teacherRoutineCheckUpLogs  =   TeacherRoutineCheckUp::where('teacher_id',$id)->orderby('check_up_date','desc')->get();

     /*   return view('teachers.teacher-health-Record1',[
            'teacher_id'                 =>  $id,
            'teacherAttachment'          =>  $teacherAttachment,
            'teacherBloodGroup'          =>  $teacherBloodGroup,
            'teacherRoutineCheckUpLogs'  =>  $teacherRoutineCheckUpLogs,
            'tid'                        =>  $id
        ]);   */
        return view('teachers.teacher-health-record_new',[
            'teacher_id'                 =>  $id,
            'teacherAttachment'          =>  $teacherAttachment,
            'teacherBloodGroup'          =>  $teacherBloodGroup,
            'teacherRoutineCheckUpLogs'  =>  $teacherRoutineCheckUpLogs,
            'tid'                        =>  $id,
            'teacherDetails'    =>  $teacherDetails
        ]);
    }

    //method to update teacher dynamic field value
    public function teacherFieldValueUpdate(Request $request){
        DB::beginTransaction();
        try {
            $dy_field   =   DynamicField::findOrFail($request->field_id);
            $updateTeacherFieldValue = TeacherInsert::where([
                'dynamic_field_id' => $request->field_id,
                'teacher_id' => $request->teacher_id
            ])
                ->first();
            if ($updateTeacherFieldValue == null) {
                if ($dy_field->field_id=="teacher_phone"){
                    if (!Login::where('username', $request->field_value)->exists()){
                        //new teacher create credentials
                    }
                    else{
                        DB::rollBack();
                        return response()->json([
                            'status'    =>  'error',
                            'message' =>  "Phone no already exists"
                        ]);
                    }
                }
                $newInsert = new TeacherInsert();
                $newInsert->teacher_id = $request->teacher_id;
                $newInsert->dynamic_field_id = $request->field_id;
                $newInsert->value = $request->field_value;
                $newInsert->save();

            } else {
                if ($dy_field->field_id=="teacher_phone"){
                    if (!Login::where('username', $request->field_value)->exists()){
                        //update teacher credentials
                        $login = Login::where([
                            'user_type' => "teacher",
                            'user_id' => $request->teacher_id,
                        ])->first();
                        $login->username = $request->field_value;
                        $login->password = bcrypt($request->field_value);
                        $login->update();
                    }
                    else{
                        DB::rollBack();
                        return response()->json([
                            'status'    =>  'error',
                            'message' =>  "Phone no already exists"
                        ]);
                    }
                }
                $updateTeacherFieldValue->value = $request->field_value;
                $updateTeacherFieldValue->update();
            }
            DB::commit();
            return response()->json([
                'status' => 'success',
            ]);
        }
        catch (\Exception $ex){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error',
                'message' =>  $ex->getMessage()
            ]);
        }
    }

    //method to show detail of a student
    public function detailTeacher($id){
        $singleDetail = Teacher::findOrFail($id);
        $teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");
//        dd($teacherDetails);

        $details1 = DB::table('teacher_inserts as ti')
            ->join('dynamic_fields as df', 'df.id', 'ti.dynamic_field_id')
            ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
            ->join('field_types as ft', 'df.field_type_id', 'ft.id')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            ->where([
                'ti.teacher_id'     => $id,
                'ti.deleted_at'     => null,
                'df.deleted_at'     => null,
                'dg.deleted_at'     => null,
                'ft.deleted_at'     => null,
                'fr.deleted_at'     => null,
            ])
            ->whereIn('ft.field_type',['text','textarea','file'])
            //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
            ->select('fr.rule_type','df.dynamic_group_id','df.label_name',DB::raw("null as foid"),'ft.field_type as ftype','ti.value','df.id as dfid','df.char_limit')
            ->get();
        $details2 = DB::table('teacher_inserts as ti')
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
                'ft.deleted_at'     => null,
                'fo.deleted_at'     => null,
                'fr.deleted_at'     => null,
            ])
            ->whereIn('ft.field_type',['select','radio','checkbox'])
            //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
            ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','ti.value','df.id as dfid')
            ->get();
//        dd($details2);
        $details    =   $details1->merge($details2);
//        dd($details);

        $groupType      = GroupType::where('group_type', "teacher")->first();
        $dynamicGroup   = DynamicGroup::orderBy('position', 'ASC')->where([
                            'group_type_id' =>  $groupType->id,
                            'status'        =>  "active"
                        ])->get();

        //dynamic group & dynamic field join
        /*$allDynamicFields=DB::table('dynamic_fields as df')
            ->join('dynamic_groups as dg', 'dg.id', 'df.dynamic_group_id')
            ->join('field_types as ft', 'ft.id', 'df.field_type_id')
            ->where([
                'dg.group_type_id'  =>  $groupType->id,
                'dg.deleted_at'     =>  null,
                'df.deleted_at'     =>  null,
            ])
            ->orderBy('df.position',"ASC")
            ->select('df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id')
            ->get();*/
        $allDynamicFields=DB::table('dynamic_fields as df')
            ->join('dynamic_groups as dg', 'dg.id', 'df.dynamic_group_id')
            ->join('field_types as ft', 'ft.id', 'df.field_type_id')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            ->where([
                'dg.group_type_id'  =>  $groupType->id,
                'dg.deleted_at'     =>  null,
                'df.deleted_at'     =>  null,
                'ft.deleted_at'     =>  null,
                'fr.deleted_at'     =>  null,
                'df.status'         =>  "active",
                'dg.status'         =>  "active",
            ])
            ->orderBy('df.position',"ASC")
            ->select('fr.rule_type','df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id','df.field_id','df.char_limit')
            ->get();
//        dd($allDynamicFields,$details,$details2,$dynamicGroup);

        $options=FieldOption::all();

        $login = Login::where([
            'user_id' => $id,
            'user_type' => "teacher",
        ])->first();
   //  dd($details);
        $sectionss=[];
        $classTeacher = SessionSection::where('section_teacher',$login->id)->get();
        foreach ($classTeacher as $key)
        {
            $section = Section::where('id',$key->section_id)->first();
            $sectionss[]=$section->code;

        }
      // dd($teacherDetails);


      /*  return view("teachers.teacher-details1", [
            'details'           =>      $details,
            'singleDetail'      =>      $singleDetail,
            'dynamicGroup'      =>      $dynamicGroup,
            'allDynamicFields'  =>      $allDynamicFields,
            'options'           =>      $options,
            'tid'               =>      $singleDetail->id,
            'type'              =>  "teacher",
            'teacherDetails'    =>  $teacherDetails,
        ]); */
        return view("teachers.teacher-details1_new", [
            'details'           =>      $details,
            'singleDetail'      =>      $singleDetail,
            'dynamicGroup'      =>      $dynamicGroup,
            'allDynamicFields'  =>      $allDynamicFields,
            'options'           =>      $options,
            'tid'               =>      $singleDetail->id,
            'type'              =>  "teacher",
            'teacherDetails'    =>  $teacherDetails,
            'classTeacher'      =>  $classTeacher,
          //  'section'           =>  $section,
            'sectionss'        =>   $sectionss
        ]);
    }

    //method to update radio dynamic field option
    public function changeRadioOption(Request $request){
        $updateFieldValue=TeacherInsert::where([
            'dynamic_field_id'=>$request->dynamicFieldID,
            'teacher_id'=>$request->teacherID
        ])
            ->first();
        if ($updateFieldValue==null){
            $newInsert          =       new TeacherInsert;
            $newInsert->teacher_id          =   $request->teacherID;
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

    //method to update checkbox dynamic field option
    public function changeCheckBoxOption(Request $request){
        $updateFieldValue=TeacherInsert::where('dynamic_field_id',$request->dynamicFieldID)
            ->where('teacher_id',$request->teacherID)
            ->where('value',$request->fieldOption)
            ->first();
        if ($updateFieldValue==null){
            $newInsert          =       new TeacherInsert;
            $newInsert->teacher_id          =   $request->teacherID;
            $newInsert->dynamic_field_id    =   $request->dynamicFieldID;
            $newInsert->value               =   $request->fieldOption;
            $newInsert->save();
        }
        else{
            $updateFieldValue->delete();
        }
        return response()->json();
    }

    //method to update select dynamic field option
    public function changeSelectBoxOption(Request $request){
        $updateFieldValue=TeacherInsert::where('dynamic_field_id',$request->dynamicFieldID)
            ->where('teacher_id',$request->teacherID)
            ->first();
        if ($updateFieldValue==null){
            $newInsert          =       new TeacherInsert;
            $newInsert->teacher_id          =   $request->teacherID;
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

    //method to view all teacher applicants
    public function teacherApplications(Request $request){
        $allTeachers =   MyHelper::allUsers('teachers',null,null,null,null,"all");

        //dd($allTeachers);
        /*$allTeachers    =   Teacher::all();

        $teacherGroupTypeID=GroupType::where('group_type','teacher')->first();

        $teacherFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_first_name')
            ->select('df.id')
            ->first();
        $teachersFirstName=DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherFirstNameDFid->id)
            ->select('ti.teacher_ID','ti.value')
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
            ->select('ti.teacher_ID','ti.value')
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
            ->get();*/
       /* return view("teachers.teachers-applications",[  */
            /*'teachersFirstName'     =>      $teachersFirstName,
            'teachersLastName'      =>      $teachersLastName,
            'teacherPhoneNumbers'   =>      $teacherPhoneNumbers,
            'teacherEmails'         =>      $teacherEmails,*/
        /*    'allTeachers'           =>      $allTeachers
        ]); */
        $details    =   [];
        foreach ($allTeachers as  $key=>$app){
            //dd($app['id']);
            $details = DB::table('teacher_inserts as ti')
                ->join('dynamic_fields as df', 'df.id', 'ti.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_options as fo', 'fo.id', 'ti.value')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'ti.teacher_id'     => $app['id'],
                    'ti.deleted_at'     => null,
                    'df.deleted_at'     => null,
                    'dg.deleted_at'     => null,
                    'ft.deleted_at'     => null,
                    'fo.deleted_at'     => null,
                    'fr.deleted_at'     => null,
                ])
                ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','ti.value','df.id as dfid')
                ->get();
        }
//dd($details);
        return view("teachers.teachers-applications_new",[
            /*'teachersFirstName'     =>      $teachersFirstName,
            'teachersLastName'      =>      $teachersLastName,
            'teacherPhoneNumbers'   =>      $teacherPhoneNumbers,
            'teacherEmails'         =>      $teacherEmails,*/
            'allTeachers'           =>      $allTeachers,
            'unique_id'         =>  $request->unique_id,
            'details'         =>  $details,
        ]);
    }

    //method to save new teacher
    public function saveNewTeacher(Request $request){
        //otp
        /*$request->validate([
            'category'     =>      'required'
        ]);*/
        $arr = $request->otp;
        foreach($arr as $key => $value)
        {
            if($request->$key)
            {
                if(!mobileVerificationOtp::where(['phone' => $request->$key,'otp' => $value,'status' => 1])->exists())
                {
                    return Redirect()->back()->with('fail', 'Please Verify Your Phone Number');
                }
            }
            else
            {
                return Redirect()->back()->with('fail', 'Please Verify Your Phone Number');
            }
        }

        $keyValues = [];
        $groupType = GroupType::where('group_type', 'teacher')->first();
        /*$df = DB::table('dynamic_fields')
            ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
            ->where('dynamic_groups.group_type_id',$gt->id)
            ->where('dynamic_fields.status','active')
            ->select('dynamic_fields.id','dynamic_fields.label_name')
            ->get();*/
        $df = DB::table('dynamic_fields')
            ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'dynamic_fields.deleted_at'     =>  null,
                'dynamic_fields.status'         =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            /*->where('dynamic_groups.group_type_id',$gt->id)
            ->where('dynamic_groups.status',"active")
            ->where('dynamic_fields.status','active')*/
            ->select('dynamic_fields.id','dynamic_fields.label_name')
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

                $additionalRequest[$singleFormData->label_name] = $request->$mx;
                $keyValues[$singleFormData->label_name]         = $validationRules;
                $keyValues['category']         = 'required';
            }
        }
       // dd($keyValues);
        $request->merge($additionalRequest);

        $finalArray = array_merge($keyValues);

        $validatedData=$request->validate($finalArray);

        $neededFormData = $request->except(['_token']);

        DB::beginTransaction();
        try {
            $teacher = new Teacher;

            $teacher->save();

            $id = $teacher->id;
            $rollNo = Teacher::findOrFail($id);
            $rollNo->teacher_ID = "teacher_" . $id;
            $rollNo->user_type_id = $request->category;
            $rollNo->save();
            foreach ($neededFormData as $key => $value) {
                if (is_numeric($key)) {
                    $a = $key;
                    if (!is_array($value)) {
                        if ($value<>null) {
                            $teacherValue = new TeacherInsert();
                            $teacherValue->dynamic_field_id = $key;
                            //$teacherValue->value = $value;
                            if ($request->hasFile($key)) {
                                $mypath = Storage::putFile('public/teachers/photos', $request->$key);
                                $image_unique_id = explode('/', trim($mypath, '/'))[3];
                                $teacherValue->value = $image_unique_id;
                            } else {
                                $teacherValue->value = $value;
                            }
                            $teacherValue->teacher_id = $id;
                            $teacherValue->save();
                        }
                    } elseif (is_array($value)) {
                        foreach ($value as $k => $v) {
                            if ($v <> null) {
                                $teacherValue = new TeacherInsert;
                                $teacherValue->dynamic_field_id     =   $a;
                                $teacherValue->value                =   $v;
                                $teacherValue->teacher_id           =   $id;
                                $teacherValue->save();
                            }
                        }
                    }
                }
            }

            //login details
            $phoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupType->id,
                    'df.field_id'       =>  'teacher_phone'
                ])
                ->select('df.id')
                ->first();
            $phoneNumber=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where([
                    'ti.dynamic_field_id'  =>  $phoneNoDFid->id,
                    't.id'                 =>  $id
                ])
                ->select('t.id','ti.value')
                ->first();

            $username       =  $phoneNumber->value;
            $user_type      =  "teacher";
            //$prefix_username   =  $user_type."_".$username;
            $prefix_username   =  $username;
            if (Login::where('username','=',$prefix_username)->exists()){
                DB::rollBack();
                return Redirect()->back()->with('error', 'Username already exist');
            }
            $newLogin   =   new Login;
            $newLogin->username   = $prefix_username;
            $newLogin->password   = bcrypt($prefix_username);
            $newLogin->unique_id  = MyHelper::uniqueIdForAll($user_type);
            $newLogin->user_type  = $user_type;
            $newLogin->user_id    = $id;
            $newLogin->save();

            $result = "Unique Id : ".$newLogin->unique_id." Your username is:".$prefix_username."& password is: ".$prefix_username;
            $details['toSMS'] = $username;
            $details['body']  = $result;
            otpJob::dispatch($details)->delay(now()->addSeconds(5));

            //assign teacher role
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            $newLogin->assignRole("teacher");

            //rfid
            //if ($request->exists('rfid')){
            if ($request->rfid<>null){
                $user_type      =   "teacher";
                $user_type_id   =   $id;
                $rfid           =   $request->rfid;
                if (!MapRFIDUser::where('RFID',$rfid)->exists()){
                    $mapRFIDUser    =   new MapRFIDUser;
                    $mapRFIDUser->acc_sess_id   =   $this->currentSessionId;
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

            DB::commit();
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            return Redirect()->back()->with('success', "Teacher added successfully with unique Id: $newLogin->unique_id");
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    //method to show teacher dynamic form
    public function displayTeacherForm(){
        $groupType      =   GroupType::where('group_type', "teacher")->first();
        $fieldType      =   FieldType::all();
        $fieldRule      =   FieldRule::all();
        $fieldOptions   =   FieldOption::all();

        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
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
                            'group_type_id'     =>  $groupType->id,
                            'status'            =>  'active',
                            'deleted_at'        =>  null,
                        ])->get();
        $fieldValidation = FieldValidation::all();

        $teacher_category = UserType::where(['user_type' => 'teacher'])->get();
        $data = [
            'groupType'         =>      $groupType,
            'fieldType'         =>      $fieldType,
            'fieldRule'         =>      $fieldRule,
            'dynamicField'      =>      $dynamicField,
            'dynamicGroup'      =>      $dynamicGroup,
            'fieldValidation'   =>      $fieldValidation,
            'fieldOptions'      =>      $fieldOptions,
            'teacher_category'  =>      $teacher_category,
            'dynamic_adm_enable'    =>  false,
            'dynamic_sl_enable'    =>  false
        ];
        //return $data;
      /*  return view('teachers.teachers-form-display1')->with($data); */
        return view('teachers.teachers-form-display1_new')->with($data);
    }

    //method to manage teacher dynamic field
    public function teacherDynamicFields(){
        $groupType      =   GroupType::where('group_type', "teacher")->first();
        $fieldType      =   FieldType::all();
        $fieldRule      =   FieldRule::all();
        $fieldOptions   =   FieldOption::all();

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
                /*'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",*/
            ])
            ->select('df.field_id','field_validations.validator_name', 'df.position', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.status','df.char_limit','field_rules.rule_type','df.otp_validation')
            ->orderBy('df.position', 'ASC')
            ->get();

        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
                            'group_type_id'    =>  $groupType->id,
                            'deleted_at'    =>  null
                            /*'status'           =>  "active"*/
                        ])->get();
        $fieldValidation = FieldValidation::all();
        $data = [
            'groupType'         =>      $groupType,
            'fieldType'         =>      $fieldType,
            'fieldRule'         =>      $fieldRule,
            'dynamicField'      =>      $dynamicField,
            'dynamicGroup'      =>      $dynamicGroup,
            'fieldValidation'   =>      $fieldValidation,
            'fieldOptions'      =>      $fieldOptions,
            'mymap'             =>      0,
            'formType'          =>      "teacher",
            'sess_id'               =>      $this->currentSessionId,
        ];
        /* return view('teachers.manage-teachers-fields')->with($data); */
        return view('teachers.manage-teachers-fields_new')->with($data);
    }

    public  function teacherHours($id){
        $teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");
        $teacher_subjects   =   SectionTimeTable::join('subjects as sub','sub.id','=','section_time_tables.subject_id')->where([
            'section_time_tables.teacher_id'    =>  $id,
            'section_time_tables.acc_session_id'    =>  $this->currentSessionId
        ])
            ->distinct('section_time_tables.section_id','section_time_tables.subject_id')
            ->get(['section_time_tables.section_id','section_time_tables.subject_id','sub.code']);
        $classes    =   MyHelper::academic('classes',$this->currentSessionId);
        $sections    =   MyHelper::academic('sections',$this->currentSessionId);
//        dd($teacher_subjects);
        foreach ($classes as $key=>$cls){
            $cls_sec    =   [];
            foreach ($sections as $keyy=>$sec){
                if ($cls->id==$sec->classid){
                    $sec_sub    =   [];
                    foreach ($teacher_subjects as $sub){
                        if ($sec->id==$sub->section_id){
                            $sec_sub[]    = $sub;
                        }

                    }
                    $sec->subjects  =   $sec_sub;
                    $cls_sec[]  =    $sec;

                }
            }
            $classes[$key]->sections  =   $cls_sec;
        }
        foreach ($classes as $key=>$cls){
            if (empty($cls->sections)){
                unset($classes[$key]);
            }
            else {
                foreach ($cls->sections as $keyy => $sec) {
                    if (empty($sec->subjects)){
                        unset($classes[$key]);
                    }
                }
            }
        }

//        dd($classes);
        /*dd($teacher_subjects);*/

        return view('teachers.teacher-hours',[
            'teacherDetails' => $teacherDetails,
            'classes'   =>  $classes
        ]);
    }

    public function searchTeachers(Request $request){
        $searchKey  =   $request->search;
//        dd($searchKey);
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
        $user_type = Auth::user()->user_type;

        $login = Login::where([
            'user_id' => Auth::user()->user_id,
            'user_type' => $user_type
        ])->first();

       /* $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'teacher-search',
                'model_has_permissions.model_id' => $login->id
            ])->first();*/
        if (Auth::user()->hasPermissionTo('teacher-search')){
            return response()->json($userArray);
        }
        elseif ($user_type=="super_admin"||$user_type=="admin"){
            return response()->json($userArray);
        }
        else{
            return response()->json(['status'    =>  'error','message'    =>  'permission not given']);
        }
    }

    public function teacherHome($id){
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "student"
        ])->first();
        $teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");
        $userName = $id;
        $todayDate = Carbon::now()->format('Y-m-d');
        $section = DB::table('section_time_tables')
            ->join('time_set_periods','time_set_periods.id','section_time_tables.period_id')
            ->join('subjects','subjects.id','section_time_tables.subject_id')
            ->join('school_rooms','school_rooms.id','section_time_tables.room_id')
            ->join('sections','sections.id','section_time_tables.section_id')
            ->join('classes','classes.id','sections.classid')
            ->where(['section_time_tables.teacher_id' => $id,'section_time_tables.date' => $todayDate,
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
      //  dd($section);
        $library = BookCopy::all();
        $libraryIssue = BookCopy::where('book_copy_status','issued')->get();
        $libraryAvailable = BookCopy::where('book_copy_status','available')->get();
        $libraryPending = BookIssue::where(['bi_status' => 'issued','book_return_date' => null])
            ->where('book_issued_to','<',Carbon::now())
            ->get();
        return view('teachers.teacher-home',[
            'teacherDetails' => $teacherDetails,
            'section' => $section,
            'findManageAttendance' => $findManageAttendance,
            'userName' => $userName,
            'library' => $library,
            'libraryIssue' => $libraryIssue,
            'libraryAvailable' => $libraryAvailable,
            'libraryPending' => $libraryPending,
        ]);
    }

    public function fieldValueUpdateTeacherFile(Request $request){
//        dd($request->all());
        /*if($request->ajax()){
            dd('yes');
        }
        dd('no');*/
        try {
            $updateFieldValueStudent    =   TeacherInsert::where('dynamic_field_id',$request->field_id)
                ->where('teacher_id',$request->teacher_id)
                ->first();
            $mypath = Storage::putFile('public/teachers/photos', $request->field_value);
            $image_unique_id = explode('/', trim($mypath, '/'))[3];

            if ($updateFieldValueStudent==null){
                $newInsert      =   new TeacherInsert;
                $newInsert->teacher_id          =   $request->teacher_id;
                $newInsert->dynamic_field_id    =   $request->field_id;
                $newInsert->value               =   $image_unique_id;
                $newInsert->save();
            }
            else{
                if($updateFieldValueStudent->value <> null){
                    Storage::delete('public/teachers/photos/'. $updateFieldValueStudent->value);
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

    public function teacherClassScheduleWeekly(Request $request,  $id){
        $teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");

        $edit   =   false;
        $start  =   Carbon::now()->startOfWeek();
//        dd(Carbon::now()->startOfWeek(),Carbon::now()->endOfWeek()->subDay('1'));
        $end    =  Carbon::now()->endOfWeek()->subDay('1');
        $dateAbiIterate  =  Carbon::now()->startOfWeek();
        $diff_start_end =   $start->diffInDays($end)+1;
        $dayDate  =  [];
        for($i=0;$i<$diff_start_end;$i++){
            $dayDate[]  =  [Carbon::parse($dateAbiIterate)->format('l'),$dateAbiIterate->format('d-m-Y')];
            $dateAbiIterate->addDay('1');
        }
        $start->format('Y-m-d');
        $end->format('Y-m-d');

        $teachers   =   [];
        $sections   =   [];

            $teacherTimeSet  =   SectionTimeTable::where([
                ['teacher_id','=',$id],
                ['status','=','active']
            ])
                ->whereBetween('date',[$start,$end])
                ->orderBy('date','ASC')
                ->first();
//            dd($teacherTimeSet);
            if ($teacherTimeSet!==null) {

                $retrieveSectionTimeTables = SectionTimeTable::where([
                    ['teacher_id', '=', $id],
                    ['status', '=', 'active']
                ])
                    ->whereBetween('date', [$start, $end])
                    ->orderBy('date', 'ASC')
                    ->get();
//            dd($retrieveSectionTimeTables);

                $sectionTimeSet = DB::table('section_time_sets as sts')
                    ->join('time_sets as ts', 'ts.id', '=', 'sts.time_sets_id')
                    ->where([
                        'sts.section_id' => $teacherTimeSet->section_id,
                        'sts.acc_session_id' => $this->currentSessionId
                    ])
                    ->select('ts.id as tsId', 'ts.time_set_name as tsName')
                    ->first();
                $section    =   Section::findOrFail($teacherTimeSet->section_id,['code']);
//            dd($sectionTimeSet);

                if ($sectionTimeSet <> null) {
                    $sectionTimeSetPeriod = TimeSetPeriod::where('time_set_id', $sectionTimeSet->tsId)->get();

                    $sections[] = view('teachers.teacher-class-schedule-weekly_content', [
                        'show' => 1,
                        'scheduleDate' => Carbon::today()->format('Y-m-d'),

                        'sectionTimeSetPeriod' => $sectionTimeSetPeriod,
                        'start' => $start,
                        'end' => $end,
                        'dayDate' => $dayDate,
                        'diff_start_end' => $diff_start_end,
                        'edit' => $edit,
                        'retrieveSectionTimeTables' => $retrieveSectionTimeTables,
                        'sectionTimeSet' => $sectionTimeSet,
                        'teacherDetails'  => $teacherDetails,
                        'section_code' => $section->code
                    ]);
                }
            }

//       dd($sections);
        return view('teachers.teacher-class-schedule-weekly',[
            'sections' =>  $sections,
            'show' => 1,
            'teacherDetails'  => $teacherDetails
        ]);
    }

    public function teacherClassScheduleWeeklyDatewise(Request  $request,$id){
      //  dd($request->all());
        $teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");

        $edit   =   false;
        $start  =   Carbon::parse($request->fromDate);
//        dd(Carbon::now()->startOfWeek(),Carbon::now()->endOfWeek()->subDay('1'));
        $end    =  Carbon::parse($request->toDate);
        $dateAbiIterate  =  Carbon::parse($request->fromDate);
        $diff_start_end =   $start->diffInDays($end)+1;
        $dayDate  =  [];
        for($i=0;$i<$diff_start_end;$i++){
            $dayDate[]  =  [Carbon::parse($dateAbiIterate)->format('l'),$dateAbiIterate->format('d-m-Y')];
            $dateAbiIterate->addDay('1');
        }
        $start->format('Y-m-d');
        $end->format('Y-m-d');

        $teachers   =   [];
        $sections   =   [];

        $teacherTimeSet  =   SectionTimeTable::where([
            ['teacher_id','=',$id],
            ['status','=','active']
        ])
            ->whereBetween('date',[$start,$end])
            ->orderBy('date','ASC')
            ->first();
//            dd($teacherTimeSet);
        if ($teacherTimeSet!==null) {

            $retrieveSectionTimeTables = SectionTimeTable::where([
                ['teacher_id', '=', $id],
                ['status', '=', 'active']
            ])
                ->whereBetween('date', [$start, $end])
                ->orderBy('date', 'ASC')
                ->get();
//            dd($retrieveSectionTimeTables);

            $sectionTimeSet = DB::table('section_time_sets as sts')
                ->join('time_sets as ts', 'ts.id', '=', 'sts.time_sets_id')
                ->where([
                    'sts.section_id' => $teacherTimeSet->section_id,
                    'sts.acc_session_id' => $this->currentSessionId
                ])
                ->select('ts.id as tsId', 'ts.time_set_name as tsName')
                ->first();
            $section    =   Section::findOrFail($teacherTimeSet->section_id,['code']);
//            dd($sectionTimeSet);

            if ($sectionTimeSet <> null) {
                $sectionTimeSetPeriod = TimeSetPeriod::where('time_set_id', $sectionTimeSet->tsId)->get();

                $sections[] = view('teachers.teacher-class-schedule-weekly_content', [
                    'show' => 1,
                    'scheduleDate' => Carbon::today()->format('Y-m-d'),

                    'sectionTimeSetPeriod' => $sectionTimeSetPeriod,
                    'start' => $start,
                    'end' => $end,
                    'dayDate' => $dayDate,
                    'diff_start_end' => $diff_start_end,
                    'edit' => $edit,
                    'retrieveSectionTimeTables' => $retrieveSectionTimeTables,
                    'sectionTimeSet' => $sectionTimeSet,
                    'teacherDetails'  => $teacherDetails,
                    'section_code' => $section->code
                ]);
            }
        }

//       dd($sections);
        return view('teachers.teacher-class-schedule-weekly',[
            'sections' =>  $sections,
            'show' => 1,
            'teacherDetails'  => $teacherDetails
        ]);
    }

    public function saveCopyTeacherSkill(Request $request){
       // dd($request->user_id);
        $login = Login::where(['unique_id' =>  $request->copyFrom])->first();
      //  $loginTo = Login::where(['unique_id' =>  $request->copyTo])->first();
        $skill = TeacherClassCapable::where(['teacher_id' => $login->user_id])->get();

        foreach ($skill as $skl){
            if (!TeacherClassCapable::where([
                'teacher_id'=> $request->user_id,
                'class_id'=> $skl->class_id,
                'acc_session_id'=> $this->currentSessionId
            ])->exists()) {
                $newTeacherClassCapable = new TeacherClassCapable;
                $newTeacherClassCapable->acc_session_id = $this->currentSessionId;
                $newTeacherClassCapable->teacher_id = $request->user_id;
                $newTeacherClassCapable->class_id = $skl->class_id;
                //    dd($newTeacherClassCapable);
                $newTeacherClassCapable->save();
            }

            $subject = TeacherSubjectCapable::where(['teacher_id' => $login->user_id])->get();
//dd($subject);
            foreach ($subject as $sub){
                if (!TeacherSubjectCapable::where([
                    'teacher_id'=> $request->user_id,
                    'class_id'=> $sub->class_id,
                    'subject_id'=> $sub->subject_id,
                    'acc_session_id'=> $this->currentSessionId
                ])->exists()) {
                    $newTeacherSubjectCapable = new TeacherSubjectCapable;
                    $newTeacherSubjectCapable->acc_session_id = $this->currentSessionId;
                    $newTeacherSubjectCapable->teacher_id = $request->user_id;
                    $newTeacherSubjectCapable->class_id = $sub->class_id;
                    $newTeacherSubjectCapable->subject_id = $sub->subject_id;
                    //dd($newTeacherSubjectCapable);
                    $newTeacherSubjectCapable->save();
                }
            }
        }
        return redirect()->back()->with('success','Teacher Class Copy Successful');

    }

    public function saveTeacherSectionCapable($tid,Request $request){
       // dd($tid,$request->all());

        $save_teacher_subject_capable = TeacherSubjectCapable::where([
            'acc_session_id' => $this->currentSessionId,
            'teacher_id'     => $tid,
            'subject_id'     => $request->subjectId,
            'class_id'       => $request->classId,
        ])->first();
      //  dd($save_teacher_subject_capable);

        if (TeacherSectionCapable::where([
            ['tea_sub_cap_id','=',$save_teacher_subject_capable->id],
            ['section_id','=',$request->SecId],
        ])->delete()){
            //dd('if');
            return response()->json([
                'status'   =>  'success',
                'message'  =>  "deleted"
            ]);
        }
        else{
            //dd('else');
            $newTeacherSubjectCapable   =   new TeacherSectionCapable;
            $newTeacherSubjectCapable->tea_sub_cap_id   =   $save_teacher_subject_capable->id;
            $newTeacherSubjectCapable->section_id   =   $request->SecId;
            if ($newTeacherSubjectCapable->save()){
                return response()->json([
                    'status'   =>  'success',
                    'message'  =>  "Added"
                ]);
            }
            else{
                return response()->json([
                    'status' =>  'fail',
                ]);
            }
        }
    }

}

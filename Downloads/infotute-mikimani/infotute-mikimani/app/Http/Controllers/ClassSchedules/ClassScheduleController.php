<?php

namespace App\Http\Controllers\ClassSchedules;

use App\Exports\ExportClassSchedule;
use App\Login;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicSession\SessionSection;
use App\models\Clas;
use App\models\ClassSchedule\ClassSchedule;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\ClassSchedule\TimeSet;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\Department;
use App\models\GroupType;
use App\models\SchoolStructure\SchoolRoom;
use App\models\Section;
use App\models\Subject;
use App\models\Teacher\TeacherClassCapable;
use App\models\Teacher\TeacherSubjectCapable;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use MaddHatter\LaravelFullcalendar\Calendar;

use App\Imports\ClassSchedulesImport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\Storage;

class ClassScheduleController extends Controller{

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

    public function getTeacherTimeSlots(Request $request){
        //dd($request->all());
        $date   =   Carbon::parse($request->date);
        $weekStart  =   $date->startOfWeek()->format('Y-m-d');
        $weekEnd    =   $date->endOfWeek()->format('Y-m-d');
        //dd($weekStart,$weekEnd);
        $teacher_time_slots =   SectionTimeTable::where('teacher_id',$request->t_id)
                                ->whereBetween('date',[$weekStart,$weekEnd])
                                ->get();

//        dd($teacher_time_slots);
        $teaSlots   =   [];
        foreach ($teacher_time_slots as $sinTeaSl){
            $teaSlots[]    =   'pid'.$sinTeaSl->period_id.Carbon::parse($sinTeaSl->date)->format('d-m-Y');
        }

        //dd($teaSlots);
        $sectionTimeSet  =   DB::table('section_time_sets as sts')
            ->join('time_sets as ts','ts.id','=','sts.time_sets_id')
            ->where([
                'sts.section_id'    =>  $request->section_id,
                'sts.acc_session_id'    =>  $this->currentSessionId,
                'ts.acc_session_id'    =>  $this->currentSessionId,
                'sts.deleted_at'    =>  null,
                'ts.deleted_at'    =>  null,
            ])
            ->select('ts.id as tsId','ts.time_set_name as tsName')
            ->first();

        $sectionTimeSetPeriod  =   TimeSetPeriod::where([
                ['time_set_id'  , $sectionTimeSet->tsId],
                ['break'        ,  0]
            ])->get();
        //dd($sectionTimeSetPeriod);
        $allPeriod  =   [];
        foreach($sectionTimeSetPeriod as $singleSectionTimeSetPeriod){
            $weekStartNew   =   Carbon::parse($date)->startOfWeek();
            //$weekStartNew   =   $date->startOfWeek()->format('Y-m-d');
            $weekEndNew     =   $date->endOfWeek()->subDay(1);
            //$weekEndNew     =   $date->endOfWeek()->format('Y-m-d');
            //dd($weekStartNew,$weekEndNew);
            while($weekStartNew->lessThanOrEqualTo($weekEndNew)){
                //$allPeriod[]    =   'pid'.$singleSectionTimeSetPeriod->id.Carbon::parse($weekStartNew)->format('d-m-Y');
                $myCount    =   SectionTimeTable::
                    where([
                        ['teacher_id',$request->t_id],
                        ['date',Carbon::parse($weekStartNew)->format('Y-m-d')],
                        ['period_id',$singleSectionTimeSetPeriod->id]
                    ])
                    ->count();
                $allPeriod['pid'.$singleSectionTimeSetPeriod->id.Carbon::parse($weekStartNew)->format('d-m-Y')]    =   $myCount;
                $weekStartNew->addDay(1);
            }
        }
        /*foreach ($allPeriod as $sinPe){

        }*/
        //dd($teaSlots,$allPeriod);
        return response()->json([
            'status'     =>  'success',
            'allPeriod'  =>  $allPeriod,
            'teaSlots'   =>  $teaSlots,
        ]);
    }

    public function saveMergeTeacherTimeSlot(Request $request)
    {
//dd($request->all());
        $currentSession =   AcademicSession::findOrFail($this->currentSessionId,['start_date','end_date']);

        $myDate =   Carbon::parse($request->date)->format('Y-m-d');

        if ($request->period_type=="this"){
            //current day
            $newSectionTimeTable    =   new SectionTimeTable;
            $newSectionTimeTable->section_id    = $request->section_id;
            $newSectionTimeTable->day           = $request->day;
            $newSectionTimeTable->date          = $myDate;
            $newSectionTimeTable->period_id     = $request->period_id;
            $newSectionTimeTable->teacher_id    = $request->teacher_id;
            $newSectionTimeTable->subject_id    = $request->subject_id;
            $newSectionTimeTable->room_id       = $request->room_id;
            $newSectionTimeTable->category_id   = $request->category_id;
            $newSectionTimeTable->alternate     = null;
            $newSectionTimeTable->save();
        }
        elseif ($request->period_type=="date_range") {
            $startDate = Carbon::parse($request->date_from);
            $endDate = Carbon::parse($request->date_till);
            while ($startDate->lessThanOrEqualTo($endDate)) {
                //delete if future exists
                //TODO check subject core/elective
                $checkPeriodAva =   SectionTimeTable::where([
                    ['period_id',$request->period_id],
                    ['section_id',$request->section_id],
                    ['day',$request->day],
                    ['date',$startDate->format('Y-m-d')],
                    ['subject_id',$request->subject_id]
                ])->first();
                if ($checkPeriodAva!==null) {
                    $checkPeriodAva->deleted_at = Carbon::now();
                    $checkPeriodAva->updated();
                }

                //save new
                $newSectionTimeTable    =   new SectionTimeTable;
                $newSectionTimeTable->section_id    = $request->section_id;
                $newSectionTimeTable->day           = $request->day;
                $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                $newSectionTimeTable->period_id     = $request->period_id;
                $newSectionTimeTable->teacher_id    = $request->teacher_id;
                $newSectionTimeTable->subject_id    = $request->subject_id;
                $newSectionTimeTable->room_id       = $request->room_id;
                $newSectionTimeTable->category_id   = $request->category_id;
                $newSectionTimeTable->acc_session_id   = $this->currentSessionId;
                $newSectionTimeTable->alternate     = null;
                $newSectionTimeTable->save();

                $startDate->addWeek(1);
            }
        }
        else
        {
            //session periods
            $startDate   =   Carbon::parse($request->date);
            $endDate     =   Carbon::parse($currentSession->end_date);
            while ($startDate->lessThanOrEqualTo($endDate)) {
                //delete if future exists
                //TODO check subject core/elective
                $checkPeriodAva =   SectionTimeTable::where([
                    ['period_id',$request->period_id],
                    ['section_id',$request->section_id],
                    ['day',$request->day],
                    ['date',$startDate->format('Y-m-d')],
                    ['subject_id',$request->subject_id]
                ])->first();
                if ($checkPeriodAva!==null) {
                    $checkPeriodAva->deleted_at = Carbon::now();
                    $checkPeriodAva->updated();
                }

                //save new
                $newSectionTimeTable    =   new SectionTimeTable;
                $newSectionTimeTable->section_id    = $request->section_id;
                $newSectionTimeTable->day           = $request->day;
                $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                $newSectionTimeTable->period_id     = $request->period_id;
                $newSectionTimeTable->teacher_id    = $request->teacher_id;
                $newSectionTimeTable->subject_id    = $request->subject_id;
                $newSectionTimeTable->room_id       = $request->room_id;
                $newSectionTimeTable->category_id   = $request->category_id;
                $newSectionTimeTable->alternate     = null;
                $newSectionTimeTable->save();

                $startDate->addWeek(1);
            }
        }

        //dd($newSectionTimeTable);

        $details[] = null;

        $subject    =   Subject::findOrFail($request->subject_id);
        //dd($subject);
        $details['subject_type']    =   $subject->subject_type;


        //dd($subCategory);
        if ($details['subject_type']=="Elective" || $details['subject_type']=="MIL"){

            $periodSubjects = SectionTimeTable::where([
                ['period_id', $request->period_id],
                ['section_id', $request->section_id],
                ['day', $request->day],
                ['date', $myDate]
            ])->get();
            //dump($periodSubjects);
            $subObjects =[];

            foreach ($periodSubjects as $sinSub) {
                $category_short_code = null;
                if($sinSub->category_id <> null)
                {
                $subCategory = DB::table('subject_categories')
                        ->where([['id', $sinSub->category_id],
                                ['deleted_at', null]])
                        ->first();
                        $category_short_code = $subCategory->category_short_code;
                }

                $teacher_details = MyHelper::singleUserDetail($sinSub->teacher_id, 'teacher');
                $teacher_photo = $teacher_details['photo'];

            $myObj   =   (object)[

                    'teacherName'  =>  MyHelper::getUserDetail('teacher',$sinSub->teacher_id),
                    'teacher_photo' => $teacher_photo,
                    'subjectName'  =>  MyHelper::subjectDetails($sinSub->subject_id),
                    'roomName'     =>  MyHelper::schoolRoomName($sinSub->room_id),
                    'period_id'    =>  $sinSub->period_id,
                    'subCategory'  =>  $category_short_code,

            ];
            $subObjects[] = $myObj;
            }
            $subObjects =   (object)$subObjects;
            //dump($periodSubjects);
            return response()->json([
                'status'   =>  "success",
                'message'  =>  "Successful",
                'details'  =>  $details,
                'subObjects'   =>  $subObjects,
                // 'data' => $newSectionTimeTable,
            ]);
        }
        else{
            $category_short_code = null;
            if($request->category_id <> null)
            {
            $subCategory = DB::table('subject_categories')
            ->where([['id', $request->category_id],
                    ['deleted_at', null]])
            ->first();
            $category_short_code = $subCategory->category_short_code;
            }

            $teacher_details = MyHelper::singleUserDetail($request->teacher_id, 'teacher');
            $teacher_photo = $teacher_details['photo'];

            $subObjects    =   (object)[
                'teacherName'  =>  MyHelper::getUserDetail('teacher',$request->teacher_id),
                'teacher_photo' => $teacher_photo,
                'subjectName'  =>  MyHelper::subjectDetails($request->subject_id),
                'roomName'     =>  MyHelper::schoolRoomName($request->room_id),
                'period_id'    =>  $request->period_id,
                'subCategory'  =>  $category_short_code,
            ];
            return response()->json([
                'status'   =>  "success",
                'message'  =>  "Successful",
                'details'  =>  $details,
                'subObjects'   =>  $subObjects,
                // 'data' => $newSectionTimeTable,
            ]);
        }

    }

    public function saveTeacherTimeSlot(Request $request){
      //  dd($request->date);
      //  dd($request->date_from);
        $currentSession =   AcademicSession::findOrFail($this->currentSessionId,['start_date','end_date']);

        DB::beginTransaction();
        try {
            $myDate =   Carbon::parse($request->date)->format('Y-m-d');

            $checkPeriodAva =   SectionTimeTable::where([
                                    ['period_id',$request->period_id],
                                    ['section_id',$request->section_id],
                                    ['day',$request->day],
                                    ['date',$myDate]
                                ])->first();
            //dd($checkPeriodAva);
            if ($checkPeriodAva==null){

                ////check merge
                $check_merge = SectionTimeTable::where([
                    ['period_id',$request->period_id],
                    ['section_id', '!=', $request->section_id],
                    ['teacher_id',$request->teacher_id],
                    ['subject_id',$request->subject_id],
                    ['date',$myDate]
                ])->first();

                if($check_merge != null)
                {
                    $details[] = null;
                    $cat_name = null;
                    if($request->category_id <> null)
                    {
                    $subject_category = DB::table('subject_categories')
                                        ->where([['id', $request->category_id],
                                                ['deleted_at', null]])
                                        ->first();
                    $cat_name = $subject_category->category_name;
                    }

                    $period = TimeSetPeriod::findOrFail($request->period_id);

                    //$subDet =   Subject::findOrFail($checkPeriodAva->subject_id,['subject_type'])->subject_type;
                    $newSub =   Subject::findOrFail($request->subject_id,['subject_type'])->subject_type;
                    $details['subject_type']    =   $newSub;


                    $class_details = DB::table('sections as s')
                                    ->join('classes as cl', 'cl.id', '=', 's.classid')
                                    ->where([['s.id', $check_merge->section_id],
                                        ['s.deleted_at', null],
                                        ['cl.deleted_at', null]])
                                    ->select('s.id as section_id', 's.name as section_name', 'cl.name as class_name')
                                    ->first();

                    //dd($period->period_name);
                    $details['class_name'] = $class_details->class_name;
                    $details['section_name'] = $class_details->section_name;
                    $details['period_id'] = $request->period_id;
                    $details['section_id'] = $request->section_id;
                    $details['subject_id'] = $request->subject_id;
                    $details['teacher_id'] = $request->teacher_id;
                    $details['sub_category_id'] = $request->category_id;
                    $details['room_id'] = $check_merge->room_id;
                    $details['date'] = $request->date;
                    $details['day'] = $request->day;
                    $details['subject_name'] = MyHelper::subjectDetails($request->subject_id);
                    $details['teacher_name'] = MyHelper::getUserDetail('teacher',$request->teacher_id);
                    $details['room_name'] = MyHelper::schoolRoomName($check_merge->room_id);
                    $details['sub_category_name'] = $cat_name;
                    $details['period_name'] = $period->period_name;
                    //$details['periodType'] = $request->periodType;

                    return response()->json([
                        'status'   =>  "merge",
                        'details'   => $details,
                        'message'  =>  "Teacher already asigned"
                    ]);
                }
                //dd('new');
                //period is null
                //check teacher available
                $checkTeacherAvailable  =    SectionTimeTable::where([
                                                ['period_id',$request->period_id],
                                                ['teacher_id',$request->teacher_id],
                                                ['day',$request->day],
                                                ['date',$myDate]
                                            ])->first();


                if ($checkTeacherAvailable!==null){
                    $section =  Section::where([
                        'id' => $checkTeacherAvailable->section_id
                    ])->first();

                    $class = Clas::where([
                        'id' => $section->classid
                    ])->first();

                    $subject = Subject::where([
                        'id' => $checkTeacherAvailable->subject_id
                    ])->first();

                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  "Teacher is assigned to $class->name $section->code - $subject->name"
                    ]);
                }
                //check room available
                $checkRoomAvailable  =    SectionTimeTable::where([
                                                ['period_id',$request->period_id],
                                                ['room_id',$request->room_id],
                                                ['day',$request->day],
                                                ['date',$myDate]
                                            ])->first();
                //dd($checkTeacherAvailable);
                if ($checkRoomAvailable!==null){
                    $section =  Section::where([
                        'id' => $checkRoomAvailable->section_id
                    ])->first();

                    $class = Clas::where([
                        'id' => $section->classid
                    ])->first();

                    $subject = Subject::where([
                        'id' => $checkRoomAvailable->subject_id
                    ])->first();

                    $teacher   =   MyHelper::singleUserDetail($checkRoomAvailable->teacher_id,"teacher");
                   // dd($teacher['first_name']);
                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  "Room is occupied for  $class->name $section->name $subject->name {$teacher['first_name']} {$teacher['last_name']}",
                        // 'data' => $checkRoomAvailable
                    ]);
                }
                $details    =   [];
                //period type this/session periods
                if ($request->period_type=="this"){
                    //current day
                    $newSectionTimeTable    =   new SectionTimeTable;
                    $newSectionTimeTable->section_id    = $request->section_id;
                    $newSectionTimeTable->day           = $request->day;
                    $newSectionTimeTable->date          = $myDate;
                    $newSectionTimeTable->period_id     = $request->period_id;
                    $newSectionTimeTable->teacher_id    = $request->teacher_id;
                    $newSectionTimeTable->subject_id    = $request->subject_id;
                    $newSectionTimeTable->room_id       = $request->room_id;
                    $newSectionTimeTable->category_id   = $request->category_id;
                    $newSectionTimeTable->acc_session_id   = $this->currentSessionId;
                    $newSectionTimeTable->alternate     = null;
                    $newSectionTimeTable->save();
                }
                elseif ($request->period_type=="date_range"){
                    $startDate   =    Carbon::parse($request->date_from);
                    $endDate     =    Carbon::parse($request->date_till);
                    while ($startDate->lessThanOrEqualTo($endDate)) {
                        //delete if future exists
                        //TODO check subject core/elective
                        $checkPeriodAva =   SectionTimeTable::where([
                            ['period_id',$request->period_id],
                            ['section_id',$request->section_id],
                            ['day',$request->day],
                            ['date',$startDate->format('Y-m-d')],
                            ['subject_id',$request->subject_id]
                        ])->first();
                        if ($checkPeriodAva!==null) {
                            $checkPeriodAva->deleted_at = Carbon::now();
                            $checkPeriodAva->updated();
                        }

                        //save new
                        $newSectionTimeTable    =   new SectionTimeTable;
                        $newSectionTimeTable->section_id    = $request->section_id;
                        $newSectionTimeTable->day           = $request->day;
                        $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                        $newSectionTimeTable->period_id     = $request->period_id;
                        $newSectionTimeTable->teacher_id    = $request->teacher_id;
                        $newSectionTimeTable->subject_id    = $request->subject_id;
                        $newSectionTimeTable->room_id       = $request->room_id;
                        $newSectionTimeTable->category_id   = $request->category_id;
                        $newSectionTimeTable->acc_session_id   = $this->currentSessionId;
                        $newSectionTimeTable->alternate     = null;
                        $newSectionTimeTable->save();

                        $startDate->addWeek(1);
                    }
                }
                else{
                    //session periods
                    $startDate   =   Carbon::parse($request->date);
                    $endDate     =   Carbon::parse($currentSession->end_date);
                    while ($startDate->lessThanOrEqualTo($endDate)) {
                        //delete if future exists
                        //TODO check subject core/elective
                        $checkPeriodAva =   SectionTimeTable::where([
                            ['period_id',$request->period_id],
                            ['section_id',$request->section_id],
                            ['day',$request->day],
                            ['date',$startDate->format('Y-m-d')],
                            ['subject_id',$request->subject_id]
                        ])->first();
                        if ($checkPeriodAva!==null) {
                            $checkPeriodAva->deleted_at = Carbon::now();
                            $checkPeriodAva->updated();
                        }

                        //save new
                        $newSectionTimeTable    =   new SectionTimeTable;
                        $newSectionTimeTable->section_id    = $request->section_id;
                        $newSectionTimeTable->day           = $request->day;
                        $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                        $newSectionTimeTable->period_id     = $request->period_id;
                        $newSectionTimeTable->teacher_id    = $request->teacher_id;
                        $newSectionTimeTable->subject_id    = $request->subject_id;
                        $newSectionTimeTable->room_id       = $request->room_id;
                        $newSectionTimeTable->category_id   = $request->category_id;
                        $newSectionTimeTable->acc_session_id   = $this->currentSessionId;
                        $newSectionTimeTable->alternate     = null;
                        $newSectionTimeTable->save();

                        $startDate->addWeek(1);
                    }

                }

                $subject    =   Subject::findOrFail($request->subject_id);
                //dd($subject);
                $details['subject_type']    =   $subject->subject_type;
                $teacher_details = MyHelper::singleUserDetail($request->teacher_id, 'teacher');
                $teacher_photo = $teacher_details['photo'];
                $cat_name   =   null;
                if($request->category_id<>null){
                    //dd($request->category_id);
                    $subCategory = DB::table('subject_categories')
                        ->where([['id', $request->category_id],
                            ['deleted_at', null]])
                        ->first();
                    $cat_name   =   $subCategory->category_short_code;
                }

                //dd($subCategory);
                if ($details['subject_type']=="Elective" || $details['subject_type']=="MIL"){
                    $subObjects    =   (object)[
                        [
                            'teacherName'  =>  MyHelper::getUserDetail('teacher',$request->teacher_id),
                            'teacher_photo' => $teacher_photo,
                            'subjectName'  =>  MyHelper::subjectDetails($request->subject_id),
                            'roomName'     =>  MyHelper::schoolRoomName($request->room_id),
                            'period_id'    =>  $newSectionTimeTable->id,
                            'subCategory'  =>  $cat_name,
                        ],
                    ];
                }
                else{
                    $subObjects    =   (object)[
                        'teacherName'  =>  MyHelper::getUserDetail('teacher',$request->teacher_id),
                        'teacher_photo' => $teacher_photo,
                        'subjectName'  =>  MyHelper::subjectDetails($request->subject_id),
                        'roomName'     =>  MyHelper::schoolRoomName($request->room_id),
                        'period_id'    =>  $newSectionTimeTable->id,
                        'subCategory'  =>  $cat_name,
                    ];
                }
            }
            else{

                ////check merge
                $check_merge = SectionTimeTable::where([
                    ['period_id',$request->period_id],
                    ['section_id', '!=', $request->section_id],
                    ['teacher_id',$request->teacher_id],
                    ['subject_id',$request->subject_id],
                    ['date',$myDate]
                ])->first();

                if($check_merge != null)
                {
                    //check teacher available
                    $checkTeacherAvailable  =    SectionTimeTable::where([
                        ['period_id',$request->period_id],
                        ['teacher_id',$request->teacher_id],
                        ['section_id', $request->section_id],
                        ['day',$request->day],
                        ['date',$myDate]
                    ])->first();
                    if ($checkTeacherAvailable!==null){
                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  "Teacher is already asigned for this slot"
                    ]);
                    }

                    $subDet =   Subject::findOrFail($checkPeriodAva->subject_id,['subject_type'])->subject_type;
                    $newSub =   Subject::findOrFail($request->subject_id,['subject_type'])->subject_type;
                    $details['subject_type']    =   $newSub;
                    //dd($subDet);
                    if ($subDet == "Core") {
                        return response()->json([
                            'status'   =>  "error",
                            'message'  =>  "Period asigned by Core subject"
                        ]);
                    }
                    elseif(($subDet == "Elective" && $newSub == "Core") || ($subDet == "MIL" && $newSub == "Core")){
                        return response()->json([
                            'status'   =>  "error",
                            'message'  =>  "Period asigned by Elective or MIL subject"
                        ]);
                    }
                    elseif(($subDet == "Elective" && $newSub == "Elective") || ($subDet == "MIL" && $newSub == "Elective") || ($subDet == "MIL" && $newSub == "MIL"))
                    {
                        $details[] = null;
                        $cat_name   =   null;
                        if($request->category_id<>null){
                        $subject_category = DB::table('subject_categories')
                                        ->where([['id', $request->category_id],
                                                ['deleted_at', null]])
                                        ->first();
                        $cat_name = $subject_category->category_name;
                        }
                        $period = TimeSetPeriod::findOrFail($request->period_id);

                        $class_details = DB::table('sections as s')
                                    ->join('classes as cl', 'cl.id', '=', 's.classid')
                                    ->where([['s.id', $check_merge->section_id],
                                        ['s.deleted_at', null],
                                        ['cl.deleted_at', null]])
                                    ->select('s.id as section_id', 's.name as section_name', 'cl.name as class_name')
                                    ->first();

                        //dd($period->period_name);
                        $details['class_name'] = $class_details->class_name;
                        $details['section_name'] = $class_details->section_name;

                        $details['period_id'] = $request->period_id;
                        $details['section_id'] = $request->section_id;
                        $details['subject_id'] = $request->subject_id;
                        $details['teacher_id'] = $request->teacher_id;
                        $details['sub_category_id'] = $request->category_id;
                        $details['room_id'] = $check_merge->room_id;
                        $details['date'] = $request->date;
                        $details['day'] = $request->day;
                        $details['subject_name'] = MyHelper::subjectDetails($request->subject_id);
                        $details['teacher_name'] = MyHelper::getUserDetail('teacher',$request->teacher_id);
                        $details['room_name'] = MyHelper::schoolRoomName($check_merge->room_id);
                        $details['sub_category_name'] = $cat_name;
                        $details['period_name'] = $period->period_name;
                        //$details['periodType'] = $request->periodType;

                        return response()->json([
                            'status'   =>  "merge",
                            'details'   => $details,
                            'message'  =>  "Teacher already asigned"
                        ]);
                    }


                }

                //check teacher available
                $checkTeacherAvailable  =    SectionTimeTable::where([
                                                ['period_id',$request->period_id],
                                                ['teacher_id',$request->teacher_id],
                                                ['day',$request->day],
                                                ['date',$myDate]
                                            ])->first();
                if ($checkTeacherAvailable!==null){
                    $section =  Section::where([
                        'id' => $checkTeacherAvailable->section_id
                    ])->first();

                    $class = Clas::where([
                        'id' => $section->classid
                    ])->first();

                    $subject = Subject::where([
                        'id' => $checkTeacherAvailable->subject_id
                    ])->first();
                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  "Teacher is assigned to $class->name $section->code - $subject->name"
                    ]);
                }
                //check room available
                $checkRoomAvailable  =    SectionTimeTable::where([
                                            ['period_id',$request->period_id],
                                            ['room_id',$request->room_id],
                                            ['day',$request->day],
                                            ['date',$myDate]
                                        ])->first();

                //dd($checkRoomAvailable);
                if ($checkRoomAvailable!==null){
                    $section =  Section::where([
                        'id' => $checkRoomAvailable->section_id
                    ])->first();

                    $class = Clas::where([
                        'id' => $section->classid
                    ])->first();

                    $subject = Subject::where([
                        'id' => $checkRoomAvailable->subject_id
                    ])->first();

                    $teacher   =   MyHelper::singleUserDetail($checkRoomAvailable->teacher_id,"teacher");
                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  "Room is occupied for  $class->name $section->name $subject->name {$teacher['first_name']} {$teacher['last_name']}"
                    ]);
                }
                //dd('exists');
                //check prev subject type & new subject type
                $subDet =   Subject::findOrFail($checkPeriodAva->subject_id,['subject_type'])->subject_type;
                $newSub =   Subject::findOrFail($request->subject_id,['subject_type'])->subject_type;
                $details['subject_type']    =   $newSub;

                if ($subDet == "Core") {
                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  "Period asigned by Core subject"
                    ]);
                }
                elseif(($subDet == "Elective" && $newSub == "Core") || ($subDet == "MIL" && $newSub == "Core")){
                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  "Period asigned by Elective or MIL subject"
                    ]);
                }

                //dd($subDet,$newSub);
                //if($subDet==$newSub) {
                elseif(($subDet == "Elective" && $newSub == "Elective") || ($subDet == "MIL" && $newSub == "Elective") || ($subDet == "MIL" && $newSub == "MIL"))
                {
                    //dd('same subject type');
                    if ($request->period_type=="this"){
                        //this period
                        $newSectionTimeTable = new SectionTimeTable;
                        $newSectionTimeTable->section_id    = $request->section_id;
                        $newSectionTimeTable->day           = $request->day;
                        $newSectionTimeTable->date          = $myDate;
                        $newSectionTimeTable->period_id     = $request->period_id;
                        $newSectionTimeTable->teacher_id    = $request->teacher_id;
                        $newSectionTimeTable->subject_id    = $request->subject_id;
                        $newSectionTimeTable->room_id       = $request->room_id;
                        $newSectionTimeTable->category_id   = $request->category_id;
                        $newSectionTimeTable->acc_session_id   = $this->currentSessionId;
                        $newSectionTimeTable->alternate     = null;
                        $newSectionTimeTable->save();
                    }
                    elseif ($request->period_type=="date_range"){
                        $startDate   =    Carbon::parse($request->date_from);
                        $endDate     =    Carbon::parse($request->date_from);
                        while ($startDate->lessThanOrEqualTo($endDate)) {
                            //delete if future exists
                            //TODO check subject core/elective
                            $checkPeriodAva =   SectionTimeTable::where([
                                ['period_id',$request->period_id],
                                ['section_id',$request->section_id],
                                ['day',$request->day],
                                ['date',$startDate->format('Y-m-d')],
                                ['subject_id',$request->subject_id]
                            ])->first();
                            if ($checkPeriodAva!==null) {
                                $checkPeriodAva->deleted_at = Carbon::now();
                                $checkPeriodAva->updated();
                            }

                            //save new
                            $newSectionTimeTable    =   new SectionTimeTable;
                            $newSectionTimeTable->section_id    = $request->section_id;
                            $newSectionTimeTable->day           = $request->day;
                            $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                            $newSectionTimeTable->period_id     = $request->period_id;
                            $newSectionTimeTable->teacher_id    = $request->teacher_id;
                            $newSectionTimeTable->subject_id    = $request->subject_id;
                            $newSectionTimeTable->room_id       = $request->room_id;
                            $newSectionTimeTable->category_id   = $request->category_id;
                            $newSectionTimeTable->acc_session_id   = $this->currentSessionId;
                            $newSectionTimeTable->alternate     = null;
                            $newSectionTimeTable->save();

                            $startDate->addWeek(1);
                        }
                    }
                    else{
                        //session periods
                        $startDate   =   Carbon::parse($request->date);
                        $endDate     =   Carbon::parse($currentSession->end_date);
                        while ($startDate->lessThanOrEqualTo($endDate)) {
                            //delete if future exists
                            //TODO check subject core/elective
                            $checkPeriodAva =   SectionTimeTable::where([
                                ['period_id',$request->period_id],
                                ['section_id',$request->section_id],
                                ['day',$request->day],
                                ['date',$startDate->format('Y-m-d')],
                                ['subject_id',$request->subject_id]
                            ])->first();
                            if ($checkPeriodAva!==null) {
                                $checkPeriodAva->deleted_at = Carbon::now();
                                $checkPeriodAva->updated();
                            }

                            //save new
                            $newSectionTimeTable    =   new SectionTimeTable;
                            $newSectionTimeTable->section_id    = $request->section_id;
                            $newSectionTimeTable->day           = $request->day;
                            $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                            $newSectionTimeTable->period_id     = $request->period_id;
                            $newSectionTimeTable->teacher_id    = $request->teacher_id;
                            $newSectionTimeTable->subject_id    = $request->subject_id;
                            $newSectionTimeTable->room_id       = $request->room_id;
                            $newSectionTimeTable->category_id   = $request->category_id;
                            $newSectionTimeTable->acc_session_id   = $this->currentSessionId;
                            $newSectionTimeTable->alternate     = null;
                            $newSectionTimeTable->save();

                            $startDate->addWeek(1);
                        }
                    }


                    if ($subDet == "Core") {
                        //dd('core');
                        //replace old, save new
                        $category_short_code   =   null;
                        if($request->category_id<>null){
                        $subCategory = DB::table('subject_categories')
                            ->where('id', $request->category_id)
                            ->first();
                        $category_short_code = $subCategory->category_short_code;
                        }
                        $checkPeriodAva->deleted_at = Carbon::now();
                        $checkPeriodAva->update();
                        $teacher_details = MyHelper::singleUserDetail($request->teacher_id, 'teacher');
                        $teacher_photo = $teacher_details['photo'];
                        $subObjects = (object)[
                            'teacherName' => MyHelper::getUserDetail('teacher', $request->teacher_id),
                            'teacher_photo' => $teacher_photo,
                            'subjectName' => MyHelper::subjectDetails($request->subject_id),
                            'roomName'    => MyHelper::schoolRoomName($request->room_id),
                            'subCategory'  =>  $category_short_code,
                        ];
                    } else if ($subDet == "Elective" || $subDet == "MIL") {
                        //dd('elective');
                        //add new elective
                        //loop all subjects
                        $periodSubjects = SectionTimeTable::where([
                            ['period_id', $request->period_id],
                            ['section_id', $request->section_id],
                            ['day', $request->day],
                            ['date', $myDate]
                        ])->get();
                        //dd($periodSubjects);
                        $subObjects = [];

                        foreach ($periodSubjects as $sinSub) {
                            $category_short_code = null;
                            if($sinSub->category_id <> null)
                            {
                            $subCategorynew = DB::table('subject_categories')
                            ->where([['id', $sinSub->category_id],
                                    ['deleted_at', null]])
                            ->first();
                            $category_short_code = $subCategorynew->category_short_code;
                            }

                            $myObj =
                                [
                                    'teacherName'   => MyHelper::getUserDetail('teacher', $sinSub->teacher_id),
                                    $teacher_details = MyHelper::singleUserDetail($sinSub->teacher_id, 'teacher'),
                                    $teacher_photo = $teacher_details['photo'],
                                    'teacher_photo' => $teacher_photo,
                                    'subjectName'   => MyHelper::subjectDetails($sinSub->subject_id),
                                    'roomName'      => MyHelper::schoolRoomName($sinSub->room_id),
                                    'period_id'     => $sinSub->id,
                                    'subCategory'  =>  $category_short_code,
                                ];
                            $subObjects[] = $myObj;
                        }
                        $subObjects =   (object)$subObjects;
                    } else {
                    }
                }
                else{
                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  "Core and Elective subjects cant be in a single period",
                    ]);
                }
            }
            DB::commit();
            //dd($subObjects);
            return response()->json([
                'status'   =>  "success",
                'message'  =>  "Successful",
                'details'  =>  $details,
                'subObjects'   =>  $subObjects,
                // 'data' => $newSectionTimeTable,
            ]);
        }
         Catch(\Exception $e){
             //DB::rollBack();
             return response()->json([
                 'status'   =>  "error",
                 'message'  =>  $e
             ]);
         }

    }

    public function teacherSubjectAllocated($tid,$type=null,$cls=null,$sec=null,$sess_id=null){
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
                    ->join('teacher_section_capables as tscs', 'tsc.id', '=', 'tscs.tea_sub_cap_id')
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
                        ['tscs.section_id', '=', $sec],
                        ['tscs.deleted_at', '=', null],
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
                    ->join('teacher_section_capables as tscs', 'tsc.id', '=', 'tscs.tea_sub_cap_id')
                    ->where([
                        ['sub.subject_type', '=', 'Elective'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['cls.deleted_at', '=', null],
                        ['clsSub.deleted_at', '=', null],
                        ['tsc.deleted_at', '=', null],
                        ['tscs.section_id', '=', $sec],
                        ['tscs.deleted_at', '=', null],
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
                    ->join('teacher_section_capables as tscs', 'tsc.id', '=', 'tscs.tea_sub_cap_id')
                    ->where([
                        ['sub.subject_type', '=', 'Core'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['tsc.acc_session_id', '=', $this->currentSessionId],
                        ['tsc.deleted_at', '=', null],
                        ['tscs.section_id', '=', $sec],
                        ['tscs.deleted_at', '=', null],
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
                    ->join('teacher_section_capables as tscs', 'tsc.id', '=', 'tscs.tea_sub_cap_id')
                    ->where([
                        ['cls.id', '=', $cls],
                        ['sub.subject_type', '=', 'Core'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['cls.deleted_at', '=', null],
                        ['clsSub.deleted_at', '=', null],
                        ['tsc.deleted_at', '=', null],
                        ['tscs.section_id', '=', $sec],
                        ['tscs.deleted_at', '=', null],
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
                    ->join('teacher_section_capables as tscs', 'tsc.id', '=', 'tscs.tea_sub_cap_id')
                    ->where([
                        ['sub.subject_type', '=', 'MIL'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['tsc.acc_session_id', '=', $this->currentSessionId],
                        ['tsc.deleted_at', '=', null],
                        ['tscs.section_id', '=', $sec],
                        ['tscs.deleted_at', '=', null],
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
                    ->join('teacher_section_capables as tscs', 'tsc.id', '=', 'tscs.tea_sub_cap_id')
                    ->where([
                        ['cls.id', '=', $cls],
                        ['sub.subject_type', '=', 'MIL'],
                        ['sub.deleted_at', '=', null],
                        ['tsc.teacher_id', '=', $tid],
                        ['tsc.class_id', '=', $cls],
                        ['cls.deleted_at', '=', null],
                        ['clsSub.deleted_at', '=', null],
                        ['tsc.deleted_at', '=', null],
                        ['tscs.section_id', '=', $sec],
                        ['tscs.deleted_at', '=', null],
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

    public function getTeacherTimeslotTimeTable(Request $request){
        //dd($request->all());
        $clsId  =   Section::findOrFail($request->section_id,['id','classid']);
        //$teacherSubjects    = MyHelper::academic('subjects',$this->currentSessionId);
        $teacherSubjects    =   $this->teacherSubjectAllocated($request->teacher_id,"core",$clsId->classid,$request->section_id,$this->currentSessionId);
        $teacherSubjectsElective    =   $this->teacherSubjectAllocated($request->teacher_id,"elective",$clsId->classid,$request->section_id,$this->currentSessionId);
        $teacherSubjectsMIL    =   $this->teacherSubjectAllocated($request->teacher_id,"MIL",$clsId->classid,$request->section_id,$this->currentSessionId);
        $teacherSubjects    =   $teacherSubjects->merge($teacherSubjectsElective)->merge($teacherSubjectsMIL);
        //dd($teacherSubjects);

        //validate room type class
        //$rooms  =   SchoolRoom::where('status','active')->get();
        $rooms  =   DB::table('school_rooms as sr')
                    ->join('room_multi_types as rmt','sr.id','=','rmt.room_id')
                    ->join('school_room_types as srt','srt.id','=','rmt.room_type_id')
                    ->where([
                        ['srt.type_name','Class'],
                        ['sr.status','active'],
                        ['sr.deleted_at',null],
                        ['srt.status','active'],
                        ['srt.deleted_at',null],
                        ['rmt.status','active'],
                        ['rmt.deleted_at',null],
                    ])
                    ->orderBy('sr.room_number',"ASC")
                    ->select('*','sr.id')
                    ->get();
        //dd($teacherSubjects,$rooms);
        return response()->json([
            'status'    =>  'success',
            'subjects'  =>  $teacherSubjects,
            'rooms'     =>  $rooms
        ]);
    }

    public function getPeriodElectiveSubject(Request $request){
        //dd($request->all(),Carbon::parse($request->weekDate)->format('Y-m-d'));
        $retrieveSectionTimeTables  =   SectionTimeTable::where([
            ['section_id', '=', $request->section_id],
            ['date',       '=', Carbon::parse($request->weekDate)->format('Y-m-d')],
            ['day',        '=', $request->weekDay],
            ['period_id',  '=', $request->weekPeriod],
            ['status',     '=', "active"],
        ])
            ->get();
        $myPeriodSubjects  =  [];
        $schoolRoom  =  DB::table('school_rooms as sr')
            ->join('room_multi_types as rmt','sr.id','=','rmt.room_id')
            ->join('school_room_types as srt','srt.id','=','rmt.room_type_id')
            ->where([
                ['srt.type_name','=','Class']
            ])
            ->select('sr.id','sr.room_number')
            ->get();
        foreach ($retrieveSectionTimeTables as $key=>$value){
            $type  =  Subject::findOrFail($value->subject_id,['subject_type']);
            if ($type->subject_type==="Elective") {
                $single['subject']      =  MyHelper::subjectDetails($value->subject_id);
                $single['teacher']      =  MyHelper::getUserDetail("teacher", $value->teacher_id);
                $single['room']         =  $value->room_id;
                if($value->room_id<>null) {
                    $single['room_number'] =  MyHelper::schoolRoomName($value->room_id);
                }
                else{
                    $single['room_number'] =  "unassigned";
                }
                $single['period_id']    =  $value->period_id;
                $single['day']          =  $value->day;
                $single['date']         =  $value->date;
                $single['teacher_id']   =  $value->teacher_id;
                $single['subject_id']   =  $value->subject_id;
                $myPeriodSubjects[]     =  $single;
            }
        }
        return response()->json([
            'status'      =>  "success",
            'mydata'      =>  $myPeriodSubjects,
            'count'       =>  count($myPeriodSubjects),
            'schoolRoom'  =>  $schoolRoom
        ]);
        //dd($retrieveSectionTimeTables);
    }

    public function retrieveUnallocatedRooms(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try{
            $section  =  Section::findOrFail($request->section_id,['classid']);
            $class    =  Clas::findOrFail($section->classid,['start','end']);
            $start    =  Carbon::parse($request->weekDate);
            $end      =  Carbon::parse($class->end);

            $newRoomPeriod   =  TimeSetPeriod::findOrFail($request->weekPeriod);
            $checkStartTime  =  new Carbon($newRoomPeriod->start_time);
            $checkEndTime    =  new Carbon($newRoomPeriod->end_time);

            $retrieveRoomAllottedPeriod   =   SectionTimeTable::where([
                ['room_id'  ,'=',  $request->roomID],
                ['day'      ,'=',  $request->weekDay],
                ['date'     ,'=',  Carbon::parse($request->weekDate)->format('yy-m-d')],
            ])->get();
            //dd($retrieveRoomAllottedPeriod);
            $alreadyAllotted  =  0;
            foreach ($retrieveRoomAllottedPeriod as $retrieveRoomSingleAllottedPeriod){
                $findStartAndEndTime  =  TimeSetPeriod::findOrFail($retrieveRoomSingleAllottedPeriod->period_id);
                $startTime  =  new Carbon($findStartAndEndTime->start_time);
                $endTime    =  new Carbon($findStartAndEndTime->end_time);

                if($checkStartTime->between($startTime, $endTime)){
                    $alreadyAllotted  =  1;
                }
                if($checkEndTime->between($startTime, $endTime)){
                    $alreadyAllotted  =  1;
                }
            }
            if ($alreadyAllotted==1){
                //dd('already allocated');
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Room Already Allocated for this slot',
                ]);
            }
            else{
                //dd($request->section_id,$request->weekDay,$start->format('Y-m-d'),$request->weekPeriod,$request->teacherID,$request->subID);
                while ($start->lessThanOrEqualTo($end)){
                    $myAbiCheck  =  SectionTimeTable::where([
                        'section_id'  =>  $request->section_id,
                        'day'         =>  $request->weekDay,
                        'period_id'   =>  $request->weekPeriod,
                        'teacher_id'  =>  $request->teacherID,
                        'subject_id'  =>  $request->subID,
                        'date'        =>  $start->format('Y-m-d'),
                    ])->first();
                    if ($myAbiCheck){
                        $myAbiCheck->room_id  =  $request->roomID;
                        $myAbiCheck->update();
                    }
                    $start->addWeek(1);
                }
            }

            DB::commit();
            return response()->json([
                'status'  => 'success',
                'message' => 'Room Allocated for this slot',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Something Went Wrong',
            ]);
        }
    }

    public function deleteSectionClassSchedule(Request $request){
        //dd($request->all());
        if ($request->type=="this"){
            $get_data = SectionTimeTable::findOrFail($request->pid);
            //dd($get_data);
            //if ($deleteSectionAssignPeriod  =   SectionTimeTable::findOrFail($request->pid)){
            if ($deleteSectionAssignPeriod  =   SectionTimeTable::findOrFail($request->pid)->delete()){

                $checkSubject = Subject::findOrFail($get_data->subject_id);
                //dd($get_data);
                if($checkSubject->subject_type == "Core"){
                    return response()->json([
                        'status'    =>  'success',
                        'message'   =>  'Deleted',
                        'subject'   =>  'Core',
                    ]);
                }
                else
                {
                $retrive_elective_period = SectionTimeTable::where([
                    ['period_id', $get_data->period_id],
                    ['section_id', $get_data->section_id],
                    ['day', $get_data->day],
                    ['date', $get_data->date]
                    ])->get();

                $count_period =  count($retrive_elective_period);

                if($count_period != 0){

                    $subObjects = [];

                        foreach ($retrive_elective_period as $sinSub) {
                            $category_short_code = null;
                            if($sinSub->category_id <> null)
                            {
                                $subCategorynew = DB::table('subject_categories')
                                ->where('id', $sinSub->category_id)
                                ->first();
                                $category_short_code = $subCategorynew->category_short_code;
                            }
                            $myObj =
                                [
                                    'teacherName'   => MyHelper::getUserDetail('teacher', $sinSub->teacher_id),
                                    $teacher_details = MyHelper::singleUserDetail($sinSub->teacher_id, 'teacher'),
                                    'teacher_photo' => $teacher_details['photo'],
                                    'subjectName'   => MyHelper::subjectDetails($sinSub->subject_id),
                                    'roomName'      => MyHelper::schoolRoomName($sinSub->room_id),
                                    'period_id'     => $sinSub->id,
                                    'subCategory'  =>  $category_short_code,
                                ];
                            $subObjects[] = $myObj;
                        }
                        $subObjects =   (object)$subObjects;
                        //dd($subObjects);
                        return response()->json([
                            'status'    =>  'success',
                            'message'   =>  'Deleted',
                            'subject'   =>  'Elective',
                            'details'   =>  $subObjects,
                        ]);
                        }
                        else
                        {
                            return response()->json([
                                'status'    =>  'success',
                                'message'   =>  'Deleted',
                                'subject'   =>  'None',
                            ]);
                        }



                }


            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Error in deleting',
                ]);
            }
        }
        elseif ($request->type=="future"){
            $section  =  Section::findOrFail($request->section_id,['classid']);
            $class    =  Clas::findOrFail($section->classid,['start','end']);
            $start    =  Carbon::parse($request->weekDate);
            $end      =  Carbon::parse($class->end);
            while ($start->lessThanOrEqualTo($end)){
                if (SectionTimeTable::where([
                    ['section_id' ,'=',  $request->section_id],
                    ['day'        ,'=',  $request->weekDay],
                    ['date'       ,'=',  $start->format('Y-m-d')],
                    ['period_id'  ,'=',  $request->periodId],
                    ['teacher_id' ,'=',  $request->teacherID],
                    ['subject_id' ,'=',  $request->subID],
                ])->delete()){

                }
                else{

                }
                $start->addWeek(1);
            }
            return response()->json([
                'status'    =>  'success',
                'message'   =>  'Unallocated',
            ]);
        }
        elseif ($request->type=="all"){
            $get_data = SectionTimeTable::findOrFail($request->pid);
            //dd($request->section_id);
            //if ($deleteSectionAssignPeriod  =   SectionTimeTable::findOrFail($request->pid)){
            if ($deleteSectionAssignPeriod  =   SectionTimeTable::where([
            ['section_id', $get_data->section_id],
            ['period_id', $get_data->period_id],
            ['day', $get_data->day],
            ['teacher_id', $get_data->teacher_id]])
            ->delete())

            {
                //dd($deleteSectionAssignPeriod);

                $checkSubject = Subject::findOrFail($get_data->subject_id);
                //dd($get_data);
                if($checkSubject->subject_type == "Core"){
                    return response()->json([
                        'status'    =>  'success',
                        'message'   =>  'Deleted',
                        'subject'   =>  'Core',
                    ]);
                }
                else
                {
                $retrive_elective_period = SectionTimeTable::where([
                    ['period_id', $get_data->period_id],
                    ['section_id', $get_data->section_id],
                    ['day', $get_data->day],
                    ['date', $get_data->date]
                    ])->get();

                $count_period =  count($retrive_elective_period);

                if($count_period != 0){

                    $subObjects = [];

                        foreach ($retrive_elective_period as $sinSub) {
                            $category_short_code = null;
                            if($sinSub->category_id <> null)
                            {
                            $subCategorynew = DB::table('subject_categories')
                            ->where('id', $sinSub->category_id)
                            ->first();
                            $category_short_code = $subCategorynew->category_short_code;
                            }
                            $myObj =
                                [
                                    'teacherName'   => MyHelper::getUserDetail('teacher', $sinSub->teacher_id),
                                    $teacher_details = MyHelper::singleUserDetail($sinSub->teacher_id, 'teacher'),
                                    'teacher_photo' => $teacher_details['photo'],
                                    'subjectName'   => MyHelper::subjectDetails($sinSub->subject_id),
                                    'roomName'      => MyHelper::schoolRoomName($sinSub->room_id),
                                    'period_id'     => $sinSub->id,
                                    'subCategory'  =>  $category_short_code,
                                ];
                            $subObjects[] = $myObj;
                        }
                        $subObjects =   (object)$subObjects;
                        //dd($subObjects);
                        return response()->json([
                            'status'    =>  'success',
                            'message'   =>  'Deleted',
                            'subject'   =>  'Elective',
                            'details'   =>  $subObjects,
                        ]);
                        }
                        else
                        {
                            return response()->json([
                                'status'    =>  'success',
                                'message'   =>  'Deleted',
                                'subject'   =>  'None',
                            ]);
                        }



                }


            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Error in deleting',
                ]);
            }
        }
        elseif ($request->type=="date_range"){
            $get_data = SectionTimeTable::findOrFail($request->pid);
            //if ($deleteSectionAssignPeriod  =   SectionTimeTable::findOrFail($request->pid)){
            if ($deleteSectionAssignPeriod  =   SectionTimeTable::where([
            ['section_id', $get_data->section_id],
            ['period_id', $get_data->period_id],
            ['day', $get_data->day],
            ['teacher_id', $get_data->teacher_id]])
                ->whereBetween('date',[$request->date_from,$request->date_till])
                ->delete())

            {
                //dd($deleteSectionAssignPeriod);

                $checkSubject = Subject::findOrFail($get_data->subject_id);
                //dd($get_data);
                if($checkSubject->subject_type == "Core"){
                    return response()->json([
                        'status'    =>  'success',
                        'message'   =>  'Deleted',
                        'subject'   =>  'Core',
                    ]);
                }
                else
                {
                $retrive_elective_period = SectionTimeTable::where([
                    ['period_id', $get_data->period_id],
                    ['section_id', $get_data->section_id],
                    ['day', $get_data->day],
                    /*['date', $get_data->date]*/
                    ])
                    ->whereBetween('date',[$request->date_from,$request->date_till])
                    ->get();

                $count_period =  count($retrive_elective_period);

                if($count_period != 0){

                    $subObjects = [];

                        foreach ($retrive_elective_period as $sinSub) {
                            $category_short_code = null;
                            if($sinSub->category_id <> null)
                            {
                            $subCategorynew = DB::table('subject_categories')
                            ->where('id', $sinSub->category_id)
                            ->first();
                            $category_short_code = $subCategorynew->category_short_code;
                            }
                            $myObj =
                                [
                                    'teacherName'   => MyHelper::getUserDetail('teacher', $sinSub->teacher_id),
                                    $teacher_details = MyHelper::singleUserDetail($sinSub->teacher_id, 'teacher'),
                                    'teacher_photo' => $teacher_details['photo'],
                                    'subjectName'   => MyHelper::subjectDetails($sinSub->subject_id),
                                    'roomName'      => MyHelper::schoolRoomName($sinSub->room_id),
                                    'period_id'     => $sinSub->id,
                                    'subCategory'  =>  $category_short_code,
                                ];
                            $subObjects[] = $myObj;
                        }
                        $subObjects =   (object)$subObjects;
                        //dd($subObjects);
                        return response()->json([
                            'status'    =>  'success',
                            'message'   =>  'Deleted',
                            'subject'   =>  'Elective',
                            'details'   =>  $subObjects,
                        ]);
                        }
                else
                {
                    return response()->json([
                        'status'    =>  'success',
                        'message'   =>  'Deleted',
                        'subject'   =>  'None',
                    ]);
                }
                }
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Error in deleting',
                ]);
            }
        }
    }

    public function saveSectionWeekTimeTable(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try{
            $section  =  Section::findOrFail($request->section_id,['classid']);
            $class    =  Clas::findOrFail($section->classid,['start','end']);
            $start    =  Carbon::parse($request->weekDate);
            $end      =  Carbon::parse($class->end);
            $subject  =  Subject::findOrFail($request->subject_id,['subject_type']);
            $subject_type  =  $subject->subject_type;
            if ($subject_type=="Core") {
                if ($start->lessThanOrEqualTo($end)) {
                    if (SectionTimeTable::where([
                        'section_id' => $request->section_id,
                        'day'        => $request->weekDay,
                        'date'       => Carbon::parse($request->weekDate)->format('yy-m-d'),
                        'period_id'  => $request->weekPeriod,
                        'teacher_id' => $request->teacher_id,
                        'subject_id' => $request->subject_id,
                        'status'     => 'active',
                        'alternate'  => null
                    ])->exists()) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'This slot is already assigned.',
                        ]);
                    } else {
                        /*$check1  =   SectionTimeTable::where([
                            'section_id'  =>  $request->section_id,
                            'day'         =>  $request->weekDay,
                            'date'        =>  Carbon::parse($request->weekDate)->format('yy-m-d'),
                            'period_id'   =>  $request->weekPeriod,
                        ])->first();
                        if ($check1){
                            $check1->delete();
                        }*/

                        $newTeacherPeriod = TimeSetPeriod::findOrFail($request->weekPeriod);
                        $checkStartTime   = new Carbon($newTeacherPeriod->start_time);
                        $checkEndTime     = new Carbon($newTeacherPeriod->end_time);

                        $retrieveTeacherAllottedPeriod = SectionTimeTable::where([
                            'teacher_id' => $request->teacher_id,
                            'day'        => $request->weekDay,
                            'date'       => Carbon::parse($request->weekDate)->format('yy-m-d'),
                        ])->get();
                        //dd($retrieveTeacherAllottedPeriod);

                        $alreadyAllotted = 0;

                        foreach ($retrieveTeacherAllottedPeriod as $retrieveTeacherSingleAllottedPeriod) {
                            $findStartAndEndTime = TimeSetPeriod::findOrFail($retrieveTeacherSingleAllottedPeriod->period_id);
                            $startTime  = new Carbon($findStartAndEndTime->start_time);
                            $endTime    = new Carbon($findStartAndEndTime->end_time);

                            if ($checkStartTime->between($startTime, $endTime)) {
                                //dd($retrieveTeacherSingleAllottedPeriod);
                                $alreadyAllotted = 1;
                                //dd($checkStartTime,$startTime, $endTime);
                            }
                            if ($checkEndTime->between($startTime, $endTime)) {
                                //dd($findStartAndEndTime);
                                $alreadyAllotted = 1;
                                //dd($checkStartTime,$startTime, $endTime);
                            }
                        }

                        if ($alreadyAllotted == 1) {
                            //dd('already allocated');
                            return response()->json([
                                'status'  => 'error',
                                'message' => 'Teacher Already Allocated for this slot',
                            ]);
                        } elseif ($alreadyAllotted == 0) {
                            while ($start->lessThanOrEqualTo($end)) {
                                //dd('inside while');
                                if (!SectionTimeTable::where([
                                    'section_id' => $request->section_id,
                                    'day'        => $request->weekDay,
                                    'date'       => $start->format('yy-m-d'),
                                    'period_id'  => $request->weekPeriod,
                                    'teacher_id' => $request->teacher_id,
                                    'subject_id' => $request->subject_id,
                                    'alternate'  => null
                                ])->exists()) {
                                    //dd('not exist');
                                    if (SectionTimeTable::where([
                                        'section_id' => $request->section_id,
                                        'day'        => $request->weekDay,
                                        'date'       => $start->format('yy-m-d'),
                                        'period_id'  => $request->weekPeriod,
                                        'subject_id' => $request->subject_id,
                                        'alternate'  => null
                                    ])->exists()) {
                                        dd('exist');
                                        /*SectionTimeTable::where([
                                            'section_id'  =>  $request->section_id,
                                            'day'         =>  $request->weekDay,
                                            'date'        =>  $start->format('yy-m-d'),
                                            'period_id'   =>  $request->weekPeriod,
                                        ])->delete();*/
                                    } else {
                                        //dd('does not exist');
                                        $newSectionTimeTable = new SectionTimeTable;
                                        $newSectionTimeTable->section_id = $request->section_id;
                                        $newSectionTimeTable->day        = $request->weekDay;
                                        $newSectionTimeTable->date       = $start->format('yy-m-d');
                                        $newSectionTimeTable->period_id  = $request->weekPeriod;
                                        $newSectionTimeTable->teacher_id = $request->teacher_id;
                                        $newSectionTimeTable->subject_id = $request->subject_id;
                                        $newSectionTimeTable->acc_session_id = $this->currentSessionId;
                                        $newSectionTimeTable->room_id    = null;
                                        $newSectionTimeTable->save();
                                    }
                                }
                                $start->addWeek(1);
                            }
                            $teacherName = MyHelper::getUserDetail("teacher", $request->teacher_id);
                            $subjectName = Subject::findOrFail($request->subject_id);
                            //$subject_type =  $subjectName->subject_type;
                            DB::commit();
                            return response()->json([
                                'status'      => 'success',
                                'message'     => 'Subject allotted successfully',
                                'teacherName' => $teacherName,
                                'subjectName' => $subjectName->name . "(" . $subjectName->subject_type . ")",
                            ]);
                        }
                    }
                }
                else {
                    return response()->json([
                        'status' => "error",
                        'message' => "Cant assign time table when section session is over"
                    ]);
                }
            }
            else if($subject_type=="Elective"){
                if ($start->lessThanOrEqualTo($end)) {
                    if (SectionTimeTable::where([
                        'section_id'  =>  $request->section_id,
                        'day'         =>  $request->weekDay,
                        'date'        =>  Carbon::parse($request->weekDate)->format('yy-m-d'),
                        'period_id'   =>  $request->weekPeriod,
                        'teacher_id'  =>  $request->teacher_id,
                        'subject_id'  =>  $request->subject_id,
                        'status'      =>  'active',
                        'alternate'   => null
                    ])->exists()) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'This slot is already assigned.Elec',
                        ]);
                    } else {
                        /*$check1  =   SectionTimeTable::where([
                            'section_id'  =>  $request->section_id,
                            'day'         =>  $request->weekDay,
                            'date'        =>  Carbon::parse($request->weekDate)->format('yy-m-d'),
                            'period_id'   =>  $request->weekPeriod,
                        ])->first();
                        if ($check1){
                            $check1->delete();
                        }*/

                        $newTeacherPeriod =  TimeSetPeriod::findOrFail($request->weekPeriod);
                        $checkStartTime   =  new Carbon($newTeacherPeriod->start_time);
                        $checkEndTime     =  new Carbon($newTeacherPeriod->end_time);

                        $retrieveTeacherAllottedPeriod = SectionTimeTable::where([
                            'teacher_id' =>  $request->teacher_id,
                            'day'        =>  $request->weekDay,
                            'date'       =>  Carbon::parse($request->weekDate)->format('yy-m-d'),
                        ])->get();

                        $alreadyAllotted = 0;

                        foreach ($retrieveTeacherAllottedPeriod as $retrieveTeacherSingleAllottedPeriod) {
                            $findStartAndEndTime = TimeSetPeriod::findOrFail($retrieveTeacherSingleAllottedPeriod->period_id);
                            $startTime =  new Carbon($findStartAndEndTime->start_time);
                            $endTime   =  new Carbon($findStartAndEndTime->end_time);

                            if ($checkStartTime->between($startTime, $endTime)) {
                                $alreadyAllotted = 1;
                            }
                            if ($checkEndTime->between($startTime, $endTime)) {
                                $alreadyAllotted = 1;
                            }
                        }

                        if ($alreadyAllotted == 1) {
                            //dd('already allocated');
                            return response()->json([
                                'status'  =>  'error',
                                'message' =>  'Teacher Already Allocated for this slot',
                            ]);
                        } elseif ($alreadyAllotted == 0) {
                            while ($start->lessThanOrEqualTo($end)) {
                                //dd('inside while');
                                if (!SectionTimeTable::where([
                                    'section_id' =>  $request->section_id,
                                    'day'        =>  $request->weekDay,
                                    'date'       =>  $start->format('yy-m-d'),
                                    'period_id'  =>  $request->weekPeriod,
                                    'teacher_id' =>  $request->teacher_id,
                                    'subject_id' =>  $request->subject_id,
                                    'alternate'  => null
                                ])->exists()) {
                                    //dd('not exist');
                                    if (SectionTimeTable::where([
                                        'section_id' => $request->section_id,
                                        'day'        => $request->weekDay,
                                        'date'       => $start->format('yy-m-d'),
                                        'period_id'  => $request->weekPeriod,
                                        'subject_id' => $request->subject_id,
                                        'alternate'  => null
                                    ])->exists()) {
                                        //dd('exist');
                                        /*SectionTimeTable::where([
                                            'section_id'  =>  $request->section_id,
                                            'day'         =>  $request->weekDay,
                                            'date'        =>  $start->format('yy-m-d'),
                                            'period_id'   =>  $request->weekPeriod,
                                        ])->delete();*/
                                    } else {
                                        //dd('does not exist');
                                        $newSectionTimeTable = new SectionTimeTable;
                                        $newSectionTimeTable->section_id = $request->section_id;
                                        $newSectionTimeTable->day        = $request->weekDay;
                                        $newSectionTimeTable->date       = $start->format('yy-m-d');
                                        $newSectionTimeTable->period_id  = $request->weekPeriod;
                                        $newSectionTimeTable->teacher_id = $request->teacher_id;
                                        $newSectionTimeTable->subject_id = $request->subject_id;
                                        $newSectionTimeTable->acc_session_id = $this->currentSessionId;
                                        $newSectionTimeTable->room_id    = null;
                                        $newSectionTimeTable->save();
                                    }
                                }
                                $start->addWeek(1);
                            }
                            $teacherName = MyHelper::getUserDetail("teacher", $request->teacher_id);
                            $subjectName = Subject::findOrFail($request->subject_id);
                            //$subject_type =  $subjectName->subject_type;
                            DB::commit();
                            return response()->json([
                                'status'      =>  'success',
                                'message'     =>  'Subject allotted successfully',
                                'teacherName' =>  $teacherName,
                                'subjectName' =>  $subjectName->name . "(" . $subjectName->subject_type . ")",
                            ]);
                        }
                    }
                }
                else {
                    return response()->json([
                        'status'  => "error",
                        'message' => "Cant assign time table when section session is over"
                    ]);
                }
            }
            else{

            }
        }
        Catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'   =>  "error",
                'message'  =>  "Something went wrong"
            ]);
        }
    }

    public function saveSectionWeekTimeTableDaily(Request $request){
        DB::beginTransaction();
        try {
            $section =  Section::findOrFail($request->section_id, ['classid']);
            $class   =  Clas::findOrFail($section->classid, ['start', 'end']);
            $csId    =  SectionTimeTable::findOrFail($request->cs_id);
            if ($csId->alternate_class_id <> null) {
                SectionTimeTable::destroy($csId->alternate_class_id);
            }

                /*$start    =  Carbon::parse($request->weekDate);
                $end      =  Carbon::parse($class->end);
                $subject  =  Subject::findOrFail($request->subject_id,['subject_type']);
                $subject_type  =  $subject->subject_type;*/
                //if ($subject_type=="Core") {
                //if ($start->lessThanOrEqualTo($end)) {
                $newTeacherPeriod = TimeSetPeriod::findOrFail($request->weekPeriod);
                $checkStartTime = new Carbon($newTeacherPeriod->start_time);
                $checkEndTime = new Carbon($newTeacherPeriod->end_time);

                $retrieveTeacherAllottedPeriod = SectionTimeTable::where([
                    'teacher_id' => $request->teacher_id,
                    'day' => $request->weekDay,
                    'date' => Carbon::parse($request->weekDate)->format('yy-m-d'),
                ])->get();

                $alreadyAllotted = 0;

                foreach ($retrieveTeacherAllottedPeriod as $retrieveTeacherSingleAllottedPeriod) {
                    $findStartAndEndTime = TimeSetPeriod::findOrFail($retrieveTeacherSingleAllottedPeriod->period_id);
                    $startTime = new Carbon($findStartAndEndTime->start_time);
                    $endTime = new Carbon($findStartAndEndTime->end_time);

                    if ($checkStartTime->between($startTime, $endTime)) {
                        //dd($retrieveTeacherSingleAllottedPeriod);
                        $alreadyAllotted = 1;
                        //dd($checkStartTime,$startTime, $endTime);
                    }
                    if ($checkEndTime->between($startTime, $endTime)) {
                        //dd($findStartAndEndTime);
                        $alreadyAllotted = 1;
                        //dd($checkStartTime,$startTime, $endTime);
                    }
                }

                if ($alreadyAllotted == 1) {
                    //dd('already allocated');
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Teacher Already Allocated for this slot',
                    ]);
                } elseif ($alreadyAllotted == 0) {
                    $newSectionTimeTable = new SectionTimeTable;
                    $newSectionTimeTable->section_id = $csId->section_id;
                    $newSectionTimeTable->day = $csId->day;
                    $newSectionTimeTable->date = $csId->date;
                    $newSectionTimeTable->period_id = $csId->period_id;
                    $newSectionTimeTable->teacher_id = $request->teacher_id;
                    $newSectionTimeTable->subject_id = $request->subject_id;
                    $newSectionTimeTable->room_id = null;
                    $newSectionTimeTable->alternate = 1;
                    $newSectionTimeTable->save();

                    $csId->alternate_class_id = $newSectionTimeTable->id;
                    $csId->update();

                    $teacherName = MyHelper::getUserDetail("teacher", $request->teacher_id);
                    $subjectName = Subject::findOrFail($request->subject_id);
                    //$subject_type =  $subjectName->subject_type;
                    DB::commit();
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Alternate Subject allotted successfully',
                        'teacherName' => $teacherName,
                        'subjectName' => $subjectName->name . "(" . $subjectName->subject_type . ")",
                    ]);
                } //}
                else {
                    return response()->json([
                        'status' => "error",
                        'message' => "Cant assign time table when section session is over"
                    ]);
                }
                //}


        }
        Catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'   =>  "error",
                'message'  =>  "Something went wrong"
            ]);
        }
    }

    public function classTimeTableDaily(){
        /*$all  =  MyHelper::allUsers('students');
        dd($all['details']);*/

        $allTimeSet        =  TimeSet::where('status','active')->get();
        $allTimeSetPeriod  =  TimeSetPeriod::orderBy('start_time','ASC')->get();

        $allDept     =  Department::where('status','active')->orderBy('name','ASC')->get();
        $allClasses  =  Clas::where('status','active')->orderBy('name','ASC')->get();
        $allSection  =  Section::where('status','active')->get();

        $secTimeSet  =   SectionTimeSet::all();
        $allCourses  =  AcademicCourse::where([
            ['status','=','active'],
        ])
            ->orderBy('name','ASC')
            ->get(['id','name']);
        $schoolRoom  =  [];
        //dd($secTimeSet);

        return view('class-schedule.class-time-table-daily',[
            'allTimeSet'        =>  $allTimeSet,
            'allTimeSetPeriod'  =>  $allTimeSetPeriod,
            'allDept'           =>  $allDept,
            'allClasses'        =>  $allClasses,
            'allSection'        =>  $allSection,
            'secTimeSet'        =>  $secTimeSet,
            'show'              =>  0,
            'section'           =>  null,
            'allCourses'        =>  $allCourses,
            'scheduleDate'      =>  Carbon::today()->format('d-m-yy'),
            'schoolRoom'        =>  $schoolRoom,
        ]);
    }

    public function allClassTimeTable(){
        $allSections    =   MyHelper::academic('sections',$this->currentSessionId);
      //  dd($allSections);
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

        $sections   =   [];

        foreach ($allSections as $section) {
            /*$allSectionTimeTable    =   DB::table('section_time_tables as stt')
                ->join('sections as sec','sec.id','=','stt.section_id')
                ->join('time_set_periods as tsp','tsp.id','=','stt.period_id')
                ->join('subjects as sub','sub.id','=','stt.subject_id')
                ->where([
                    ['stt.status','=','active']
                ])
                ->select('tsp.start_time as start_time','tsp.end_time as end_time','sub.name as subName','sec.name as secName','stt.day as day','stt.teacher_id as teacher_id','sub.subject_type')
                ->orderBy('tsp.start_time', 'asc')
                ->get();*/
            $retrieveSectionTimeTables  =   SectionTimeTable::where([
                ['section_id','=',$section->id],
                ['status','=','active']
            ])
                ->whereBetween('date',[$start,$end])
                ->orderBy('date','ASC')
                ->get();
            $sectionTimeSet  =   DB::table('section_time_sets as sts')
                ->join('time_sets as ts','ts.id','=','sts.time_sets_id')
                ->where([
                    'sts.section_id'    =>  $section->id,
                    'sts.acc_session_id'    =>  $this->currentSessionId
                ])
                ->select('ts.id as tsId','ts.time_set_name as tsName')
                ->first();
//            dd($sectionTimeSet);

            if ($sectionTimeSet<>null) {
                $sectionTimeSetPeriod = TimeSetPeriod::where('time_set_id', $sectionTimeSet->tsId)->get();

                $sections[] = view('class-schedule.class-time-table_new_all_content', [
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
                    'section_code' => $section->code,
                    'section_id' => $section->id,
                    'acc_session_id' => $this->currentSessionId,
                ]);
            }
        }
//        dd($sections);
        return view('class-schedule.class-time-table_new_all',[
            'sections' =>  $sections,
            'show' => 1,
        ]);
    }

    public function classTimeTable(){
     //  dd('aa');
        $allTimeSet        =  TimeSet::where('status','active')->get();
        $allTimeSetPeriod  =  TimeSetPeriod::orderBy('start_time','ASC')->get();

        //$allDept     =  Department::where('status','active')->orderBy('name','ASC')->get();
        //$allClasses  =  Clas::where('status','active')->orderBy('name','ASC')->get();
        $allClasses  =  MyHelper::academic('classes',$this->currentSessionId);
        //$allSection  =  Section::where('status','active')->get();
        $allSection  =  MyHelper::academic('sections',$this->currentSessionId);

        $secTimeSet  =   SectionTimeSet::all();
        /*$allCourses  =  AcademicCourse::where([
            ['status','=','active'],
        ])
            ->orderBy('name','ASC')
            ->get(['id','name']);*/
        $allCourses     =   MyHelper::academic('courses',$this->currentSessionId);
        $schoolRoom  =  [];
        //dd($secTimeSet);

       /* return view('class-schedule.class-time-table',[
            'allTimeSet'        =>  $allTimeSet,
            'allTimeSetPeriod'  =>  $allTimeSetPeriod,
            //'allDept'           =>  $allDept,
            'allClasses'        =>  $allClasses,
            'allSection'        =>  $allSection,
            'secTimeSet'        =>  $secTimeSet,
            'show'              =>  0,
            'section'           =>  1,
            'allCourses'        =>  $allCourses,
            'scheduleDate'      =>  Carbon::today()->format('Y-m-d'),
            'schoolRoom'        =>  $schoolRoom,
        ]); */
        return view('class-schedule.class-time-table_new',[
            'allTimeSet'        =>  $allTimeSet,
            'allTimeSetPeriod'  =>  $allTimeSetPeriod,
            //'allDept'           =>  $allDept,
            'allClasses'        =>  $allClasses,
            'allSection'        =>  $allSection,
            'secTimeSet'        =>  $secTimeSet,
            'show'              =>  0,
            'section'           =>  1,
            'allCourses'        =>  $allCourses,
            'scheduleDate'      =>  Carbon::today()->format('Y-m-d'),
            'schoolRoom'        =>  $schoolRoom,
        ]);
    }

    public function retrieveSectionTimeTableDaily(Request $request){
        $start  =  Carbon::parse($request->scheduleDate)->startOfWeek();
        $end    =  Carbon::parse($request->scheduleDate)->endOfWeek()->subDay('1');
        $dateAbiIterate  =  Carbon::parse($request->scheduleDate)->startOfWeek();
        $days     =  array('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
        $dayDate  =  [];
        for($i=0;$i<6;$i++){
            $dayDate[]  =  [$days[$i],$dateAbiIterate->format('d-m-yy')];
            $dateAbiIterate->addDay('1');
        }
        $start->format('yy-m-d');
        $end->format('yy-m-d');
        $allSectionTimeTable    =   DB::table('section_time_tables as stt')
                                    ->join('sections as sec','sec.id','=','stt.section_id')
                                    ->join('time_set_periods as tsp','tsp.id','=','stt.period_id')
                                    ->join('subjects as sub','sub.id','=','stt.subject_id')
                                    ->where([
                                        ['stt.status','=','active']
                                    ])
                                    ->select('tsp.start_time as start_time','tsp.end_time as end_time','sub.name as subName','sec.name as secName','stt.day as day','stt.teacher_id as teacher_id','sub.subject_type')
                                    ->orderBy('tsp.start_time', 'asc')
                                    ->get();
        $retrieveSectionTimeTables  =   SectionTimeTable::where([
                    ['section_id','=',$request->section],
                    ['status','=','active']
                ])
                ->whereBetween('date',[$start,$end])
                ->orderBy('date','ASC')
                ->get();
        //dd($retrieveSectionTimeTables);
        $teacher_section  =  DB::table('classes as cls')
                ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
                ->join('subjects as sub','sub.id','=','clsSub.subject_id')
                ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
                ->join('teachers as tea','tea.id','=','tsc.teacher_id')
                ->where([
                    ['cls.id','=',$request->clas],
                    ['sub.subject_type','=','Core'],
                    ['sub.deleted_at','=',null]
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
                ['sub.subject_type','=','Core'],
                ['sub.deleted_at','=',null]
            ])
                ->select('*')
                ->groupby('tea.id')
                ->get();

        $teacher_section_elective  =  DB::table('classes as cls')
            ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
            ->join('subjects as sub','sub.id','=','clsSub.subject_id')
            ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
            ->join('teachers as tea','tea.id','=','tsc.teacher_id')
            ->where([
                ['cls.id','=',$request->clas],
                ['sub.subject_type','=','Elective'],
                ['sub.deleted_at','=',null]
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
                ['sub.subject_type','=','Elective'],
                ['sub.deleted_at','=',null]
            ])
            ->select('*')
            ->groupby('tea.id')
            ->get();

        //dd($teacher_section_elective,$teacher_section1_elective);
        $sectionTimeSet  =   DB::table('section_time_sets as sts')
                            ->join('time_sets as ts','ts.id','=','sts.time_sets_id')
                            ->where('sts.section_id',$request->section)
                            ->select('ts.id as tsId','ts.time_set_name as tsName')
                            ->first();

        $sectionTimeSetPeriod  =   TimeSetPeriod::where('time_set_id',$sectionTimeSet->tsId)->get();

        $allDept     =  Department::where('status','active')->orderBy('name','ASC')->get();
        $allClass    =  Clas::where('status','active')->orderBy('name','ASC')->get();
        $allSection  =  Section::where('status','active')->get();

        $sectionID          =   Section::findOrFail($request->section);
        $allClassSections   =   Section::where('classid',$sectionID->classid)->get();

        $secTimeSet  =  SectionTimeSet::all();

        $schoolRoom  =  DB::table('school_rooms as sr')
                        ->join('room_multi_types as rmt','sr.id','=','rmt.room_id')
                        ->join('school_room_types as srt','srt.id','=','rmt.room_type_id')
                        ->where([
                            ['srt.type_name','=','Class']
                        ])
                        ->select('sr.id','sr.room_number')
                        ->get();

        $teacher_school  =  DB::table('classes as cls')
                ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
                ->join('subjects as sub','sub.id','=','clsSub.subject_id')
                ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
                ->join('teachers as tea','tea.id','=','tsc.teacher_id')
                ->where([
                    ['sub.deleted_at','=',null]
                ])
                ->select('*')
                ->orderBy('sub.name','ASC')
                ->get();
        $teacher_school_count  =   DB::table('classes as cls')
            ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
            ->join('subjects as sub','sub.id','=','clsSub.subject_id')
            ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
            ->join('teachers as tea','tea.id','=','tsc.teacher_id')
            ->where([
                ['sub.deleted_at','=',null]
            ])
            ->select('*')
            ->groupby('tea.id')
            ->get();
        //dd($teacher_school);

        return view('class-schedule.class-time-table-daily',[
            'allDept'                   =>  $allDept,
            'allClass'                  =>  $allClass,
            'allSection'                =>  $allSection,
            'secTimeSet'                =>  $secTimeSet,
            'show'                      =>  1,
            'clas'                      =>  $request->clas,
            'section'                   =>  $request->section,
            'allClassSections'          =>  $allClassSections,
            'sectionTimeSet'            =>  $sectionTimeSet,
            'sectionTimeSetPeriod'      =>  $sectionTimeSetPeriod,
            'teacher_section'           =>  $teacher_section,
            'retrieveSectionTimeTables' =>  $retrieveSectionTimeTables,
            'allSectionTimeTable'       =>  $allSectionTimeTable,
            'teacher_section1'          =>  $teacher_section1,
            'start'                     =>  $start,
            'end'                       =>  $end,
            'dayDate'                   =>  $dayDate,
            'scheduleDate'              =>  Carbon::parse($request->scheduleDate)->format('d-m-yy'),
            'schoolRoom'                =>  $schoolRoom,
            'teacher_section_elective'  =>  $teacher_section_elective,
            'teacher_section1_elective' =>  $teacher_section1_elective,
            'teacher_school'            =>  $teacher_school,
            'teacher_school_count'      =>  $teacher_school_count
        ]);
    }

    public function retrieveSectionTimeTable(Request $request){
    //    dd($request->all());
        $class_details  =   Clas::findOrFail($request->clas);
//        dd($class_details);
        $section_details  =   Section::findOrFail($request->section);
        $edit   =   false;
        $start  =  Carbon::parse($request->scheduleDate)->startOfWeek();
        //dd(Carbon::parse($request->scheduleDate)->startOfWeek(),Carbon::parse($request->scheduleDate)->endOfWeek()->subDay('1'));
        /*$start  =  Carbon::parse($request->scheduleDate);*/
        if (Carbon::parse($request->scheduleDate)->lt(Carbon::today())){
            $end    =  Carbon::parse($request->scheduleDate)->endOfWeek()->subDay('1');
            //  $end    =  Carbon::parse($request->scheduleDate);
            $dateAbiIterate  =  Carbon::parse($request->scheduleDate)->startOfWeek();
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
                    ['stt.status','=','active'],
                    ['stt.alternate','=',null],
                    ['stt.deleted_at','=',null],
                    ['sec.deleted_at','=',null],
                    ['tsp.deleted_at','=',null],
                    ['sub.deleted_at','=',null],
                ])
                ->select('tsp.start_time as start_time','tsp.end_time as end_time','sub.name as subName','sec.name as secName','stt.day as day','stt.teacher_id as teacher_id','sub.subject_type')
                ->orderBy('tsp.start_time', 'asc')
                ->get();
            // $retrieveSectionTimeTables  =   SectionTimeTable::where([
            //     ['section_id','=',$request->section],
            //     ['status','=','active'],
            //     ['alternate','=',null]
            //     ])
            //     ->whereBetween('date',[$start,$end])
            //     ->orderBy('date','ASC')
            //     ->get();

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
            //dd($retrieveSectionTimeTables);
            //check period exist for this date
            $check_period   =   SectionTimeTable::/*where([
                'date'  =>  $start
            ])->*/first();
            //dd($check_period);
            if ($check_period){
              //  dd('bbbb');
                $time_set_period    =   TimeSetPeriod::findOrFail($check_period->period_id);
                //dd($time_set_period);
                //if exist retrieve section timeset id
                //else return no timeset
                /*$sectionTimeSet  =   DB::table('section_time_sets as sts')
                    ->join('time_sets as ts','ts.id','=','sts.time_sets_id')
                    ->where('sts.section_id',$request->section)
                    ->select('ts.id as tsId','ts.time_set_name as tsName')
                    ->first();*/

//                $timeSet  =   TimeSet::where('id',$time_set_period->time_set_id)->get();
//                dd($timeSet);
                $sectionTimeSet  =   TimeSet::findOrFail($time_set_period->time_set_id,['id as tsId','time_set_name as tsName']);

                $sectionTimeSetPeriod  =   TimeSetPeriod::where('time_set_id',$sectionTimeSet->tsId)->get();

                $allClass    =  MyHelper::academic('classes',$this->currentSessionId);
                $allSection  =  MyHelper::academic('sections',$this->currentSessionId);

                $sectionID          =   Section::findOrFail($request->section);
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
                //dd($sectionTimeSet->tsName);
                /*return view('class-schedule.class-time-table',[
                    'allClass'                  =>  $allClass,
                    'allSection'                =>  $allSection,
                    //'secTimeSet'                =>  $secTimeSet,
                    'show'                      =>  1,
                    'clas'                      =>  $request->clas,
                    'section'                   =>  $request->section,
                    'allClassSections'          =>  $allClassSections,
                    'sectionTimeSet'            =>  $sectionTimeSet,
                    'sectionTimeSetPeriod'      =>  $sectionTimeSetPeriod,
                    'retrieveSectionTimeTables' =>  $retrieveSectionTimeTables,
                    'allSectionTimeTable'       =>  $allSectionTimeTable,
                    'start'                     =>  $start,
                    'end'                       =>  $end,
                    'dayDate'                   =>  $dayDate,
                    'scheduleDate'              =>  Carbon::parse($request->scheduleDate)->format('Y-m-d'),
                    'schoolRoom'                =>  $schoolRoom,
                    'diff_start_end'            =>  $diff_start_end,
                    'edit'                      =>  $edit
                ]);*/
                return view('class-schedule.class-time-table_new',[
                    'allClass'                  =>  $allClass,
                    'allSection'                =>  $allSection,
                    //'secTimeSet'                =>  $secTimeSet,
                    'show'                      =>  1,
                    'clas'                      =>  $request->clas,
                    'section'                   =>  $request->section,
                    'allClassSections'          =>  $allClassSections,
                    'sectionTimeSet'            =>  $sectionTimeSet,
                    'sectionTimeSetPeriod'      =>  $sectionTimeSetPeriod,
                    'retrieveSectionTimeTables' =>  $retrieveSectionTimeTables,
                    'allSectionTimeTable'       =>  $allSectionTimeTable,
                    'start'                     =>  $start,
                    'end'                       =>  $end,
                    'dayDate'                   =>  $dayDate,
                    'scheduleDate'              =>  Carbon::parse($request->scheduleDate)->format('Y-m-d'),
                    'schoolRoom'                =>  $schoolRoom,
                    'diff_start_end'            =>  $diff_start_end,
                    'edit'                      =>  $edit,
                    'class_details'             =>  $class_details,
                    'section_details'             =>  $section_details,
                ]);

            }
            else{
                //dd('aaaaaaaaaaaaaaaaaaaaaaaa');
                return redirect()->back()->with('error','Schedule doesnot exist for this date');
            }
        }
        else{
           // dd('aaaaa');
            $edit   =   true;
            $end    =  Carbon::parse($request->scheduleDate)->endOfWeek()->subDay('1');
            $dateAbiIterate  =  Carbon::parse($request->scheduleDate)->startOfWeek();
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
            // $retrieveSectionTimeTables  =   SectionTimeTable::where([
            //     ['section_id','=',$request->section],
            //     ['status','=','active'],
            //     ['alternate','=',null]
            //     ])
            //     ->whereBetween('date',[$start,$end])
            //     ->orderBy('date','ASC')
            //     ->get();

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
                $teachersSectionSubjects    =   $this->teacherSubjectAllocated($tea['id'],"core",$request->clas,$request->section,$this->currentSessionId);
                $teachersSectionSubjectsElective    =   $this->teacherSubjectAllocated($tea['id'],"elective",$request->clas,$request->section,$this->currentSessionId);
//                dd($teachersSectionSubjectsElective);
                $teachersSectionSubjectsMIL    =   $this->teacherSubjectAllocated($tea['id'],"MIL",$request->clas,$request->section,$this->currentSessionId);
                /*$teachersSectionSubjects    =   DB::table('classes as cls')
                    ->join('academic_link_subject_classes as clsSub','cls.id','=','clsSub.class_id')
                    ->join('subjects as sub','sub.id','=','clsSub.subject_id')
                    ->join('teacher_subject_capables as tsc','sub.id','=','tsc.subject_id')
                    ->where([
                        ['cls.id','=',$request->clas],
                        ['sub.subject_type','=','Core'],
                        ['sub.deleted_at','=',null],
                        ['tsc.teacher_id','=',$tea['id']],
                        //['tsc.acc_session_id','=',$this->currentSessionId]
                    ])
                    ->select('*')
                    ->get();*/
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

            $sectionID          =   Section::findOrFail($request->section);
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
            //dd($sectionTimeSet->tsName);
            //dd($retrieveSectionTimeTables);

           /* return view('class-schedule.class-time-table',[
                'teachers'                  =>  $teachers,
                //'allDept'                   =>  $allDept,
                'allClass'                  =>  $allClass,
                'allSection'                =>  $allSection,
                //'secTimeSet'                =>  $secTimeSet,
                'show'                      =>  1,
                'clas'                      =>  $request->clas,
                'section'                   =>  $request->section,
                'allClassSections'          =>  $allClassSections,
                'sectionTimeSet'            =>  $sectionTimeSet,
                'sectionTimeSetPeriod'      =>  $sectionTimeSetPeriod,
                'teacher_section'           =>  $teacher_section,
                'retrieveSectionTimeTables' =>  $retrieveSectionTimeTables,
                'allSectionTimeTable'       =>  $allSectionTimeTable,
                'teacher_section1'          =>  $teacher_section1,
                'start'                     =>  $start,
                'end'                       =>  $end,
                'dayDate'                   =>  $dayDate,
                'scheduleDate'              =>  Carbon::parse($request->scheduleDate)->format('Y-m-d'),
                'schoolRoom'                =>  $schoolRoom,
                'teacher_section_elective'  =>  $teacher_section_elective,
                'teacher_section1_elective' =>  $teacher_section1_elective,
                'diff_start_end'            =>  $diff_start_end,
                'edit'                      =>  $edit,
                'class_details'             =>  $class_details,
                'section_details'             =>  $section_details,
            ]);*/
          //  dd($teachers);
            return view('class-schedule.class-time-table_new',[
                'teachers'                  =>  $teachers,
                //'allDept'                   =>  $allDept,
                'allClass'                  =>  $allClass,
                'allSection'                =>  $allSection,
                //'secTimeSet'                =>  $secTimeSet,
                'show'                      =>  1,
                'clas'                      =>  $request->clas,
                'section'                   =>  $request->section,
                'allClassSections'          =>  $allClassSections,
                'sectionTimeSet'            =>  $sectionTimeSet,
                'sectionTimeSetPeriod'      =>  $sectionTimeSetPeriod,
                'teacher_section'           =>  $teacher_section,
                'retrieveSectionTimeTables' =>  $retrieveSectionTimeTables,
                'allSectionTimeTable'       =>  $allSectionTimeTable,
                'teacher_section1'          =>  $teacher_section1,
                'start'                     =>  $start,
                'end'                       =>  $end,
                'dayDate'                   =>  $dayDate,
                'scheduleDate'              =>  Carbon::parse($request->scheduleDate)->format('Y-m-d'),
                'schoolRoom'                =>  $schoolRoom,
                'teacher_section_elective'  =>  $teacher_section_elective,
                'teacher_section1_elective' =>  $teacher_section1_elective,
                'diff_start_end'            =>  $diff_start_end,
                'edit'                      =>  $edit,
                'class_details'             =>  $class_details,
                'section_details'             =>  $section_details,
            ]);
        }
    }

    public function saveSectionTimeSet(Request $request){
        //dd($request->all());
        $session    =   AcademicSession::findOrFail($this->currentSessionId,['start_date','end_date']);
        if (SectionTimeTable::where([
            'section_id'    =>  $request->sectionId,
        ])
            ->whereDate('date','>=', $session->start_date)
            ->whereDate('date','<=', $session->end_date)
            //->whereDate('date','>',Carbon::now()->format('Y-m-d'))
            ->exists()){
            //archive previous
            //delete future

            $my_future  =   SectionTimeTable::where([
                'section_id'    =>  $request->sectionId,
            ])
                ->whereDate('date','>=', Carbon::now()->format('Y-m-d'))
                ->whereDate('date','<=', $session->end_date)
                ->exists();
            //dd($my_future);

            if ($my_future){
                //delete then change
                if (SectionTimeTable::where([
                    'section_id'    =>  $request->sectionId,
                ])
                    ->whereDate('date','>=', Carbon::now()->format('Y-m-d'))
                    ->whereDate('date','<=', $session->end_date)
                    ->delete()){

                    $check   =    TimeSet::join('section_time_sets as sts','time_sets.id','=','sts.time_sets_id')
                        ->where([
                            'time_sets.acc_session_id'  =>  $this->currentSessionId,
                            'sts.section_id'            =>  $request->sectionId,
                            'sts.deleted_at'            =>  null,
                        ])
                        ->first();
                    //$check  =   SectionTimeSet::where('section_id',$request->sectionId)->first();
                    if ($check){
                        $check_update  =   SectionTimeSet::findOrFail($check->id);
                        $check_update->time_sets_id    =   $request->timeSetId;
                        if ($check_update->update()){
                            return response()->json([
                                'status'    =>  'success',
                                'message'   =>  "Section Time Set update successful"
                            ]);
                        }
                        else{
                            return response()->json([
                                'status'    =>  'error',
                                'message'   =>  "error to update"
                            ]);
                        }
                    }
                    else{
                        $secTimeSet =   new SectionTimeSet;
                        $secTimeSet->section_id    =  $request->sectionId;
                        $secTimeSet->time_sets_id  =  $request->timeSetId;
                        $secTimeSet->acc_session_id    =   $this->currentSessionId;
                        if ($secTimeSet->save()){
                            return response()->json([
                                'status'    =>  'success',
                                'message'   =>  "Section Time Set save successful"
                            ]);
                        }
                        else{
                            return response()->json([
                                'status'    =>  'error',
                                'message'   =>  "error to save"
                            ]);
                        }
                    }
                }
                else{
                    return response()->json([
                        'status'     =>  'error',
                        'message'    =>  'Unable to delete',
                    ]);
                }
            }
            else{
//                dd('bb');
                //nothing to delete
                //change
                $check   =    TimeSet::join('section_time_sets as sts','time_sets.id','=','sts.time_sets_id')
                    ->where([
                        'time_sets.acc_session_id'  =>  $this->currentSessionId,
                        'sts.section_id'            =>  $request->sectionId,
                        'sts.deleted_at'            =>  null,
                    ])
                    ->first();
//                dd($check);

                if ($check){
                    $check_update  =   SectionTimeSet::findOrFail($check->id);
//                    dd('aa');
                    $check_update->time_sets_id    =   $request->timeSetId;
                    $check_update->acc_session_id    =   $this->currentSessionId;
//                    dd('bb');
                    if ($check_update->update()){
                        return response()->json([
                            'status'    =>  'success',
                            'message'   =>  "Section Time Set update successful"
                        ]);
                    }
                    else{
                        return response()->json([
                            'status'    =>  'error',
                            'message'   =>  "error to update"
                        ]);
                    }
                }
                else{
                    $secTimeSet =   new SectionTimeSet;
                    $secTimeSet->section_id    =  $request->sectionId;
                    $secTimeSet->time_sets_id  =  $request->timeSetId;
                    $secTimeSet->acc_session_id    =   $this->currentSessionId;
                    if ($secTimeSet->save()){
                        return response()->json([
                            'status'    =>  'success',
                            'message'   =>  "Section Time Set save successful"
                        ]);
                    }
                    else{
                        return response()->json([
                            'status'    =>  'error',
                            'message'   =>  "error to save"
                        ]);
                    }
                }
            }

            //dd(Carbon::now()->format('Y-m-d'));
            //$findSectionTimeSet =   SectionTimeSet::where('section_id',$request->sectionId)->first();
            /*return response()->json([
                'status'     =>  'exist',
                'message'    =>  'Class Schedule Already exist. You have to delete all assigned periods in order to change Time Set.',
                //'timeSetId'  =>  $findSectionTimeSet->time_sets_id,
            ]);*/
        }
        else{
//            dd('aa');
            $check   =    TimeSet::join('section_time_sets as sts','time_sets.id','=','sts.time_sets_id')
                ->where([
                    'time_sets.acc_session_id'  =>  $this->currentSessionId,
                    'sts.section_id'            =>  $request->sectionId,
                    'sts.deleted_at'            =>  null,
                ])
                ->first();
            if ($check){
                $check_update  =   SectionTimeSet::findOrFail($check->id);
                $check_update->time_sets_id    =   $request->timeSetId;
                $check_update->acc_session_id    =   $this->currentSessionId;
                if ($check_update->update()){
                    return response()->json([
                        'status'    =>  'success',
                        'message'   =>  "Section Time Set update successful"
                    ]);
                }
                else{
                    return response()->json([
                        'status'    =>  'error',
                        'message'   =>  "error to update"
                    ]);
                }
            }
            else{
                $secTimeSet =   new SectionTimeSet;
                $secTimeSet->section_id    =  $request->sectionId;
                $secTimeSet->time_sets_id  =  $request->timeSetId;
                $secTimeSet->acc_session_id    =   $this->currentSessionId;
                if ($secTimeSet->save()){
                    return response()->json([
                        'status'    =>  'success',
                        'message'   =>  "Section Time Set save successful"
                    ]);
                }
                else{
                    return response()->json([
                        'status'    =>  'error',
                        'message'   =>  "error to save"
                    ]);
                }
            }
        }
    }

    public function deleteTimeSet(Request $request){
        //dd($request->all());
        if (SectionTimeSet::where('time_sets_id',$request->timeSetId)->exists()){
            return response()->json([
                'status'  =>  'fail',
                'message' => 'Time set assigned to section',
            ]);
        }
        else{
            //check timeset period alloted
            $all_timeset_periods    =   TimeSetPeriod::where('time_set_id',$request->timeSetId)->get();
            if ($all_timeset_periods) {
                foreach ($all_timeset_periods as $sinPeriod) {
                    if (SectionTimeTable::where('period_id', $sinPeriod->id)->exist()) {
                        return response()->json([
                            'status' => 'fail',
                            'message' => 'Class Schedule exist for this time set period',
                        ]);
                    }
                }
            }
            if (TimeSet::findOrFail($request->timeSetId)->delete()){
                return response()->json([
                    'status'  =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'  =>  'fail',
                ]);
            }
        }

    }

    public function deleteTimeSetPeriod(Request $request){
        //print_r($request->all());
        if (!SectionTimeTable::where('period_id',$request->timeSetPeriodId)->exists()) {
            if (TimeSetPeriod::findOrFail($request->timeSetPeriodId)->delete()) {
                return response()->json([
                    'status' => 'success',
                ]);
            } else {
                return response()->json([
                    'status' => 'fail',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'fail',
                'message' => 'Class Schedule exist for this period',
            ]);
        }
    }

    public function updateTimingSet(Request $request){
        //dd($request->all());
        $request->validate([
            'editSetName'         =>  'required|unique:time_sets,time_set_name,'.$request->editTimeSetId,
            'timeSetPeriodName'   =>  'required',
            'startTime'           =>  'required',
            'endTime'             =>  'required',
            'editBreakTime'           =>  'required',
            'editTimeSetId'       =>  'required|exists:time_sets,id',
            'enableEdit'          =>  'required',
        ]);
        DB::beginTransaction();
        try {
            $retrieveTimeSet    =   TimeSet::findOrFail($request->editTimeSetId);
            $retrieveTimeSet->time_set_name         =   $request->editSetName;
            $retrieveTimeSet->time_set_description  =   $request->editSetDescription;
            $retrieveTimeSet->update();
            $index  =   0;
            foreach ($request->timeSetPeriodName as $key=>$value){
                $editTimeSetPeriod   =   TimeSetPeriod::findOrFail($key);
                $editTimeSetPeriod->period_name  =    $value;
                $editTimeSetPeriod->start_time   =    $request->startTime[$key];
                $editTimeSetPeriod->end_time     =    $request->endTime[$key];
                $editTimeSetPeriod->break        =    $request->editBreakTime[$index];
                $editTimeSetPeriod->update();
                $index++;
            }
            if ($request->enableEdit>0){
                foreach ($request->editTimeSetPeriodName as $key=>$value){
                    $newTimeSetPeriod   =   new TimeSetPeriod;
                    $newTimeSetPeriod->time_set_id  =    $request->editTimeSetId;
                    $newTimeSetPeriod->period_name  =    $value;
                    $newTimeSetPeriod->start_time   =    $request->editStartTime[$key];
                    $newTimeSetPeriod->end_time     =    $request->editEndTime[$key];
                    $newTimeSetPeriod->break        =    $request->editBreakTime[$index];
                    $newTimeSetPeriod->save();
                    $index++;
                }
            }
            DB::commit();
            return redirect()->back()->with('success','Time Set Updated Successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e);
        }
    }

    public function retrieveTimeSetAndPeriod(Request $request){
        //dd($request->all());
        /*if (SectionTimeSet::where('time_sets_id',$request->timeSetId)->exists()){
            return response()->json([
                'status'  =>  'alloted',
            ]);
        }
        else {*/
            $allotted   =   0;
            if (SectionTimeSet::where('time_sets_id',$request->timeSetId)->exists()){
                $allotted   =   1;
            }
            else{
                $allotted   =   0;
            }

            $retrieveTimeSet        =   TimeSet::findOrFail($request->timeSetId);
            $retrieveTimeSetPeriod  =   TimeSetPeriod::where('time_set_id', $request->timeSetId)->orderBy('start_time', 'ASC')->get();
            //dd($retrieveTimeSetPeriod);
            return response()->json([
                'status'                 =>  'success',
                'retrieveTimeSet'        =>  $retrieveTimeSet,
                'retrieveTimeSetPeriod'  =>  $retrieveTimeSetPeriod,
                'allotted'               =>  $allotted,
            ]);
        //}
    }

    public function saveNewTimingSet(Request $request){
        //dd($request->all());
        $request->validate([
            'setName'             =>  'required|unique:time_sets,time_set_name',
            'timeSetPeriodName'   =>  'required',
            'startTime'           =>  'required',
            'endTime'             =>  'required',
            'breakTime'           =>  'required',
        ]);
        DB::beginTransaction();
        try {
            $newTimeSet =   new TimeSet;
            $newTimeSet->acc_session_id        =  $this->currentSessionId;
            $newTimeSet->time_set_name         =  $request->setName;
            $newTimeSet->time_set_description  =  $request->setDescription;
            $newTimeSet->save();
            //dd($request->all());
            foreach ($request->timeSetPeriodName as $key=>$value){
                //dd(Carbon::parse($request->startTime[$key])->toTimeString());
                $newTimeSetPeriod   =   new TimeSetPeriod;
                $newTimeSetPeriod->time_set_id      =    $newTimeSet->id;
                $newTimeSetPeriod->period_name      =    $value;
                $newTimeSetPeriod->start_time       =    Carbon::parse($request->startTime[$key])->toTimeString();
                $newTimeSetPeriod->end_time         =    Carbon::parse($request->endTime[$key])->toTimeString();
                $newTimeSetPeriod->break            =    $request->breakTime[$key];
                $newTimeSetPeriod->save();
            }
            DB::commit();
            return redirect()->back()->with('success','Time Set Created Successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Something went wrong");
        }
    }

    public function classScheduleNew(){
        $allTimeSet        =  TimeSet::where([
                    ['status','active'],
                    ['acc_session_id',$this->currentSessionId]
        ])->get();
        //$allTimeSetPeriod  =  TimeSetPeriod::orderBy('start_time','ASC')->get();
        $allTimeSetPeriod  =    TimeSet::join('time_set_periods as tsp','time_sets.id','=','tsp.time_set_id')
                                ->where('time_sets.acc_session_id',$this->currentSessionId)
                                ->get(['*']);
        //dd($allTimeSetPeriod);

        /*$allDept     =  Department::where('status','active')->orderBy('name','ASC')->get();
        $allClass    =  Clas::where('status','active')->orderBy('name','ASC')->get();
        $allSection  =  Section::where('status','active')->get();*/
        $allClass    =  MyHelper::academic('classes',$this->currentSessionId);
        $allSection  =  MyHelper::academic('sections',$this->currentSessionId);
     //   dd($allClass);
        //dd($allClass,$allSection);

        //$secTimeSet =   SectionTimeSet::all();
        $secTimeSet =   TimeSet::join('section_time_sets as sts','time_sets.id','=','sts.time_sets_id')
                        ->where([
                            'time_sets.acc_session_id' =>  $this->currentSessionId,
                            'sts.deleted_at'    =>  null
                        ])
                        ->get(['sts.*']);

        foreach ($allTimeSet as $key=>$sin){
            if(SectionTimeSet::where([
                'time_sets_id'  =>  $sin->id,
                'acc_session_id'  =>  $this->currentSessionId
            ])->exists()){
                $allTimeSet[$key]->alloted   =   1;
            }
            else{
                $allTimeSet[$key]->alloted   =   0;
            }
        }
        //dd($allTimeSet);

        /*return view('class-schedule.class-schedule-new1',[
            'allTimeSet'        =>  $allTimeSet,
            'allTimeSetPeriod'  =>  $allTimeSetPeriod, */
            /*'allDept'           =>  $allDept,*/
           /* 'allClass'          =>  $allClass,
            'allSection'        =>  $allSection,
            'secTimeSet'        =>  $secTimeSet,
            'show'              =>  0,
        ]); */
        return view('class-schedule.class-schedule-new1_new',[
            'allTimeSet'        =>  $allTimeSet,
            'allTimeSetPeriod'  =>  $allTimeSetPeriod,
            /*'allDept'           =>  $allDept,*/
            'allClass'          =>  $allClass,
            'allSection'        =>  $allSection,
            'secTimeSet'        =>  $secTimeSet,
            'show'              =>  0,
        ]);
    }

    //method to delete class schedule
    public function deleteClassSchedule(Request $request){
        $deleteClassSchedule  =  ClassSchedule::findOrFail($request->classScheduleID);
        if ($deleteClassSchedule->delete()) {
            return redirect()->route('manage-class-schedule');
        }
    }

    //method to update class schedule
    public function updateClassSchedule(Request $request,$id){
        $request->validate([
            'title'             =>  'required',
            'department'        =>  'required',
            'clas'              =>  'required',
            'section'           =>  'required',
            'subject'           =>  'required',
            'teacher'           =>  'required',
            'class_date'        =>  'required',
            'start_time'        =>  'required',
            'end_time'          =>  'required',
            'description'       =>  'required',
            'class_color'       =>  'required',
        ]);
        $retrieveClassSchedule  =   ClassSchedule::findOrFail($id);
        $retrieveClassSchedule->title                   =   $request->title;
        $retrieveClassSchedule->description             =   $request->description;
        $retrieveClassSchedule->subject_id              =   $request->subject;
        $retrieveClassSchedule->teacher_id              =   $request->teacher;
        $retrieveClassSchedule->class_schedule_date     =   $request->class_date;
        $retrieveClassSchedule->class_schedule_color    =   $request->class_color;
        $retrieveClassSchedule->start_time              =   $request->start_time;
        $retrieveClassSchedule->end_time                =   $request->end_time;
        $retrieveClassSchedule->update();

        return redirect(route('manage-class-schedule',$id))->with('status','Class Schedule Updated');
    }

    //method to save new class schedule
    public function saveClassSchedule(Request $request){
        $request->validate([
            'title'             =>  'required',
            'department'        =>  'required',
            'clas'              =>  'required',
            'section'           =>  'required',
            'subject'           =>  'required',
            'teacher'           =>  'required',
            'class_date'        =>  'required',
            'start_time'        =>  'required',
            'end_time'          =>  'required',
            'description'       =>  'required',
            'class_color'       =>  'required',
        ]);
        $newClassSchedule=new ClassSchedule;
        $newClassSchedule->title                =   $request->title;
        $newClassSchedule->description          =   $request->description;
        $newClassSchedule->subject_id           =   $request->subject;
        $newClassSchedule->teacher_id           =   $request->teacher;
        $newClassSchedule->class_schedule_date  =   $request->class_date;
        $newClassSchedule->class_schedule_color =   $request->class_color;
        $newClassSchedule->start_time           =   $request->start_time;
        $newClassSchedule->end_time             =   $request->end_time;

        if ($newClassSchedule->save()){
            return redirect(route('manage-class-schedule'))->with('status','Class Schedule Created');
        }
        else{
            return redirect(route('manage-class-schedule'))->with('status','Error');
        }
    }

    //method to show class schedule
    public function manageClassSchedule($id=null){
        $allClasses = Clas::orderBy('name','asc')->get();

        $teacherGroupTypeID     =   GroupType::where('group_type','teacher')->first();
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

        $allDept = Department::orderBy('name', 'asc')->get();

        $retrieveClassSchedule          =   null;
        $retrieveSubjectSectionID       =   null;
        $allSectionSubjects             =   null;
        $allClassSections               =   null;
        $retrieveSectionID              =   null;
        $allDepartmentClasses           =   null;
        $selectedDepartment             =   null;
        $retrieveClassID                =   null;

        if ($id<>null){
            $retrieveClassSchedule=ClassSchedule::findOrFail($id);

            $retrieveSubjectSectionID    =   Subject::findOrFail($retrieveClassSchedule->subject_id);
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
                                                    'status'=>'active',
                                                    'departmentid'=>$retrieveClassID->departmentid
                                                ])
                                                    ->orderBy('name','ASC')
                                                    ->get();
            }
        }

        $allClassSchedule   =   ClassSchedule::orderBy('class_schedule_date','ASC')->get();

        foreach ($allClassSchedule as $singleClassSchedule){
            $events[]=Calendar::event(
                "$singleClassSchedule->title",
                false,
                "$singleClassSchedule->class_schedule_date".'T'."$singleClassSchedule->start_time",
                "$singleClassSchedule->class_schedule_date".'T'."$singleClassSchedule->end_time",
                "classSchedule"."$singleClassSchedule->id",
                [
                    'url' => route('manage-class-schedule',$singleClassSchedule->id),
                    'color' =>  $singleClassSchedule->class_schedule_color
                ]

            );
        }
            $calendar=\Calendar::addEvents($events)
                ->setOPtions([
                    'firstday'=>1
                ])->setCallbacks([

                ]);
        return view('class-schedule.class-schedule',[
            'calendar'                      =>      $calendar,
            'retrieveClassSchedule'         =>      $retrieveClassSchedule,
            'allDept'                       =>      $allDept,
            'teachersFirstName'             =>      $teachersFirstName,
            'teachersLastName'              =>      $teachersLastName,
            'allSectionSubjects'            =>      $allSectionSubjects,
            'allClassSections'              =>      $allClassSections,
            'retrieveSubjectSectionID'      =>      $retrieveSubjectSectionID,
            'allDepartmentClasses'          =>      $allDepartmentClasses,
            'retrieveClassID'               =>      $retrieveClassID,
            'allClasses'                    =>      $allClasses,
        ]);
    }

    public function getSessionPeriodTimeTable(Request $request){
        $get_teacher= SectionTimeTable::findOrFail($request->pid);
        $get_period_session_data = SectionTimeTable::where([['section_id', $request->section_id],
        ['period_id', $request->period_id],
        ['day', $request->day],
        ['teacher_id', $get_teacher->teacher_id]])->get();

        $count_get_period_session_data = count($get_period_session_data);

        return $count_get_period_session_data;
    }

    public function ImportClassSchedules(Request $request)
    {
        //dd($request->all());
        $this->validate($request,[
            'import_class_schedule'=>'required',
            'class'=>'required',
            'section'=>'required',
            'date'=>'required'
         ]);

        $class = $request->class;
        $section = $request->section;
        $date = $request->date;
        $session_id = $this->currentSessionId;

        $import = new ClassSchedulesImport($class,$section,$date,$session_id);
        Excel::import($import,request()->file('import_class_schedule'));

        $success_no    =   count(collect($import->data_success));

        if($import->data_fail != null)
        {
            $data_insert_fail_report = $import->data_fail;
        }
        else
        {
            $data_insert_fail_report = "No Error Found";
        }

        if($import->data_fail_date != null)
        {
            $data_insert_fail_date = $import->data_fail_date;
        //  $data_insert_fail_report = implode(',',$import->data_fail);
        //  $data_insert_fail_date = implode(',',$import->data_fail_date);
        }
        else
        {
            $data_insert_fail_date = "No Error Found";
        }

        return response()->json([
            'status'                 =>  'success',
            'no_of_success'        =>  $success_no,
            'data_insert_fail_report'  =>  $data_insert_fail_report,
            'data_insert_fail_date'     =>  $data_insert_fail_date,
        ]);

       /* return redirect()->back()->with([
            'success'   =>  $success_no,
            'data_insert_fail_report'  =>  $data_insert_fail_report,
            'data_insert_fail_date'     =>  $data_insert_fail_date,
        ]);*/

    }

    //download_class_schedule_excel_file
    public function DownloadClassScheduleExcelFile(){
        ob_end_clean(); // this
        ob_start(); // and this
        return response()->download(Storage::disk('public')->path('ClassSchedule/Class_Schedule_Sample.xlsx'));
       // dd($excel_file);
    }

    public function exportClassScheduleSample(Request $request)
    {
        $file_name  =   "sample"."_".Carbon::now()->format('d-m-Y').".xlsx";
        ob_end_clean();
        return Excel::download(new ExportClassSchedule('sample',$request->section_id,$request->date), $file_name);
    }

    public function exportClassScheduleExport(Request $request)
    {
     //   dd($request->date);
        ob_end_clean();
        return Excel::download(new ExportClassSchedule('all',$request->section_id,$request->date), 'export-class-schedule.xlsx');
    }

    public function getSubjectCategory(Request $request){
        //dump($request->class_id,$request->subject_id);
       $ac_id = DB::table('academic_link_subject_classes')
                ->where([['acc_session_id', $this->currentSessionId],
                        ['subject_id', $request->subject_id],
                        ['class_id', $request->class_id],
                        ['deleted_at', null]])
                ->first();
        //dump($ac_id->id);
        $subject_category = DB::table('class_subject_categories as clSubCat')
                ->join('subject_categories as subCat', 'subCat.id', '=', 'clSubCat.subject_category_id')

                ->where([['clSubCat.acc_lk_sub_class_id', $ac_id->id],
                        ['clSubCat.deleted_at', null],
                        ['subCat.deleted_at', null]])
                ->select('clSubCat.subject_category_id','subCat.category_name','clSubCat.*')
                ->get();

        //dd($subject_category);
        if(!$subject_category->isEmpty())
        {
            return response()->json([
                'status'   =>  'success',
                'data'     =>  $subject_category,
            ]);
        }
        elseif($subject_category->isEmpty())
        {
            return response()->json([
                'status'   =>  'no_data',
                'data'     =>  $subject_category,
            ]);
        }


    }

    public function carryforwardTeachersSkills(Request $request,$sess_id){
//        dd($sess_id);
//        dd($request->sess_id);
        /*$this->validate($request,[
            'sess_id'   =>  'required|exists:academic_sessions,id'
        ]);*/
        DB::beginTransaction();
        try {
            if (AcademicSession::findOrFail($sess_id)->exists()) {
                $allTeacherClassCapable = TeacherClassCapable::where([
                    'acc_session_id' => $sess_id
                ])->get();
                foreach ($allTeacherClassCapable as $sinTeacherCapable) {
                    if (!TeacherClassCapable::where([
                        'acc_session_id'    =>  $this->currentSessionId,
                        'teacher_id'    =>  $sinTeacherCapable->teacher_id,
                        'class_id'    =>  $sinTeacherCapable->class_id
                    ])->exists()) {
                        $carryforward = new TeacherClassCapable();
                        $carryforward->acc_session_id = $this->currentSessionId;
                        $carryforward->teacher_id = $sinTeacherCapable->teacher_id;
                        $carryforward->class_id = $sinTeacherCapable->class_id;
                        $carryforward->save();
                    }
                }
                $allTeacherSubjectCapable = TeacherSubjectCapable::where([
                    'acc_session_id' => $sess_id
                ])->get();
                foreach ($allTeacherSubjectCapable as $sinTeacherSubCapable) {
                    if (!TeacherSubjectCapable::where([
                        'acc_session_id'    =>  $this->currentSessionId,
                        'teacher_id'    =>  $sinTeacherSubCapable->teacher_id,
                        'subject_id'    =>  $sinTeacherSubCapable->subject_id,
                        'class_id'    =>  $sinTeacherSubCapable->class_id
                    ])->exists()) {
                        $carryforward = new TeacherSubjectCapable();
                        $carryforward->acc_session_id = $this->currentSessionId;
                        $carryforward->teacher_id = $sinTeacherSubCapable->teacher_id;
                        $carryforward->subject_id = $sinTeacherSubCapable->subject_id;
                        $carryforward->class_id = $sinTeacherSubCapable->class_id;
                        $carryforward->save();
                    }
                }
                DB::commit();
                return response()->json([
                   'status' =>  "success",
                   'message'    =>  "success"
                ]);
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' =>  "error",
                'message'    =>  $e->getMessage()
            ]);
        }

    }

    public function allTeacherTimeTable(){
        $allTeachers    =   MyHelper::allUsers('teachers');
//        dd($allTeachers);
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

        foreach ($allTeachers as $teacher) {
            $teacherTimeSet  =   SectionTimeTable::where([
                ['teacher_id','=',$teacher['id']],
                ['status','=','active']
            ])
                ->whereBetween('date',[$start,$end])
                ->orderBy('date','ASC')
                ->first();
//            dd($teacherTimeSet);
            if ($teacherTimeSet!==null) {

                $retrieveSectionTimeTables = SectionTimeTable::where([
                    ['teacher_id', '=', $teacher['id']],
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

                    $sections[] = view('class-schedule.class-time-table_teacher_content', [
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
                        'name'  =>  $teacher['first_name']." ".$teacher['last_name'],
                        'section_code' => $section->code
                    ]);
                }
            }
        }
//        dd($sections);
        return view('class-schedule.class-time-table_teacher_all',[
            'sections' =>  $sections,
            'show' => 1,
        ]);
    }

    public function classTimeTableTeacher(Request $request){
        return view('class-schedule.class-time-table-teacher',[
            'show' => null,
            'unique_id' => null
        ]);
    }

    public function classScheduleSearch(Request $request){
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $login=Login::where([
            'unique_id'=>$searchKey
        ])->first();
    //       dd($login->user_id);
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

        $allTeachers    =   MyHelper::singleUserDetail($login->user_id,'teacher');
//        dd($allTeachers);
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
                ['teacher_id','=',$login->user_id],
                ['status','=','active']
            ])
            ->whereBetween('date',[$start,$end])
            ->orderBy('date','ASC')
            ->first();
          //  dd($teacherTimeSet);
            if ($teacherTimeSet!==null) {

                $retrieveSectionTimeTables = SectionTimeTable::where([
                    ['teacher_id', '=', $login->user_id],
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

                foreach ($retrieveSectionTimeTables as $key=>$sectionTime){

                    $section    =   Section::findOrFail($sectionTime->section_id,['code']);
                    $retrieveSectionTimeTables[$key]->section_code = $section->code;
                }
        //    dd($retrieveSectionTimeTables);

                if ($sectionTimeSet <> null) {
                    $sectionTimeSetPeriod = TimeSetPeriod::where('time_set_id', $sectionTimeSet->tsId)->get();

                    $sections[] = view('class-schedule.class-time-table_teacher_content', [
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
                        'name'  =>  $allTeachers['first_name']." ".$allTeachers['last_name'],
                        'section_code' => $section->code
                    ]);
                }

        }
    //    dd($dayDate);
        return view('class-schedule.class-time-table-teacher',[
            'sections' =>  $sections,
            'show' => 2,
            'unique_id' => $searchKey
        ]);

    }

    public function classTimeTableStudent(Request $request){
        $classes = DB::table('classes')->get();
//             dd($classes);

        $all_section =  DB::table('sections')
            ->join('session_sections','session_sections.section_id','sections.id')
            ->where([
                'session_sections.acc_session_id' => $this->currentSessionId,
                'session_sections.course_id' => null,
                'session_sections.deleted_at' => null,
                'sections.deleted_at' => null,
            ])->select('sections.id','sections.name','sections.classid','sections.code')
            ->get();

        return view('class-schedule.class-time-table-student',[
            'classes'          => $classes,
            'all_section'         => $all_section,
            'show' => null,
        ]);
    }

    public function classwiseTimtable(Request $request){
       // dd($request->section);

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

        $sections   =   [];

        foreach ($request->section as $section) {
            $section_code = Section::where(['id'=>$section])->first(['id','code']);

            $retrieveSectionTimeTables  =   SectionTimeTable::where([
                ['section_id','=',$section],
                ['status','=','active']
            ])
                ->whereBetween('date',[$start,$end])
                ->orderBy('date','ASC')
                ->get();
            $sectionTimeSet  =   DB::table('section_time_sets as sts')
                ->join('time_sets as ts','ts.id','=','sts.time_sets_id')
                ->where([
                    'sts.section_id'    =>  $section,
                    'sts.acc_session_id'    =>  $this->currentSessionId
                ])
                ->select('ts.id as tsId','ts.time_set_name as tsName')
                ->first();
//            dd($sectionTimeSet);

            if ($sectionTimeSet<>null) {
                $sectionTimeSetPeriod = TimeSetPeriod::where('time_set_id', $sectionTimeSet->tsId)->get();

                $sections[] = view('class-schedule.class-time-table_new_all_content', [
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
                    'section_id' => $section_code->id,
                    'section_code' => $section_code->code,
                    'acc_session_id' => $this->currentSessionId,
                ]);
            }
        }
        $classes = DB::table('classes')->get();
//             dd($classes);

        $all_section =  DB::table('sections')
            ->join('session_sections','session_sections.section_id','sections.id')
            ->where([
                'session_sections.acc_session_id' => $this->currentSessionId,
                'session_sections.course_id' => null,
                'session_sections.deleted_at' => null,
                'sections.deleted_at' => null,
            ])->select('sections.id','sections.name','sections.classid','sections.code','sections.code')
            ->get();

        return view('class-schedule.class-time-table-student',[
            'classes'  => $classes,
            'all_section'  => $all_section,
            'sections' =>  $sections,
            'show' => 1,
        ]);
    }

    public function saveCopyTeacherSchedule(Request $request){
        $login = Login::where(['unique_id' =>  $request->copyFrom])->first();
        $loginTo = Login::where(['unique_id' =>  $request->copyTo])->first();

        $sectionTime = SectionTimeTable::where(['teacher_id' => $login->user_id, 'section_id' => $request->section,])
            ->where('date','>=', Carbon::now()->format('Y-m-d'))
            ->get();

     //   dd($sectionTime);
        foreach ($sectionTime as $time){
                $editSectionTime = SectionTimeTable::findOrfail($time->id);
                $editSectionTime->teacher_id = $loginTo->user_id;
               // dd($editSectionTime);
                $editSectionTime->update();

            $skill = TeacherClassCapable::where(['teacher_id' => $login->user_id, 'class_id' => $request->clas])->get();

            foreach ($skill as $skl){
                if (!TeacherClassCapable::where([
                    'teacher_id'=> $loginTo->user_id,
                    'class_id'=> $skl->class_id,
                    'acc_session_id'=> $this->currentSessionId
                ])->exists()) {
                    $newTeacherClassCapable = new TeacherClassCapable;
                    $newTeacherClassCapable->acc_session_id = $this->currentSessionId;
                    $newTeacherClassCapable->teacher_id = $loginTo->user_id;
                    $newTeacherClassCapable->class_id = $skl->class_id;
                    //    dd($newTeacherClassCapable);
                    $newTeacherClassCapable->save();
                }

                $subject = TeacherSubjectCapable::where(['teacher_id' => $login->user_id, 'class_id' => $request->clas])->get();
//dd($subject);
                foreach ($subject as $sub){
                    if (!TeacherSubjectCapable::where([
                        'teacher_id'=> $loginTo->user_id,
                        'class_id'=> $sub->class_id,
                        'subject_id'=> $sub->subject_id,
                        'acc_session_id'=> $this->currentSessionId
                    ])->exists()) {
                        $newTeacherSubjectCapable = new TeacherSubjectCapable;
                        $newTeacherSubjectCapable->acc_session_id = $this->currentSessionId;
                        $newTeacherSubjectCapable->teacher_id = $loginTo->user_id;
                        $newTeacherSubjectCapable->class_id = $sub->class_id;
                        $newTeacherSubjectCapable->subject_id = $sub->subject_id;
                        //dd($newTeacherSubjectCapable);
                        $newTeacherSubjectCapable->save();
                    }
                }
            }
        }

        return redirect()->back()->with('success','Class Schedule Copy Successful');


    }

    public function classScheduleCopy(Request $request){
         return view('class-schedule.class-schedule-copy');

    }

    public function saveClassScheduleCopy(Request $request){
     //   dd( Carbon::parse($request->date)->format('Y-m-d'));
        $request->validate([
            'date' => 'after-or-equal:today'
        ]);
        $login = Login::where(['unique_id' =>  $request->copyFrom])->first();
        $loginTo = Login::where(['unique_id' =>  $request->copyTo])->first();

        $sectionTime = SectionTimeTable::where(['teacher_id' => $login->user_id])
            ->whereDate('date','>=', Carbon::parse($request->date)->format('Y-m-d'))
            ->get();
//dd($sectionTime);

        foreach ($sectionTime as $time){
            $editSectionTime = SectionTimeTable::findOrfail($time->id);
            $editSectionTime->teacher_id = $loginTo->user_id;
            // dd($editSectionTime);
            $editSectionTime->update();

            $skill = TeacherClassCapable::where(['teacher_id' => $login->user_id, 'class_id' => $request->clas])->get();

            foreach ($skill as $skl){
                if (!TeacherClassCapable::where([
                    'teacher_id'=> $loginTo->user_id,
                    'class_id'=> $skl->class_id,
                    'acc_session_id'=> $this->currentSessionId
                ])->exists()) {
                    $newTeacherClassCapable = new TeacherClassCapable;
                    $newTeacherClassCapable->acc_session_id = $this->currentSessionId;
                    $newTeacherClassCapable->teacher_id = $loginTo->user_id;
                    $newTeacherClassCapable->class_id = $skl->class_id;
                    //    dd($newTeacherClassCapable);
                    $newTeacherClassCapable->save();
                }

                $subject = TeacherSubjectCapable::where(['teacher_id' => $login->user_id, 'class_id' => $request->clas])->get();
//dd($subject);
                foreach ($subject as $sub){
                    if (!TeacherSubjectCapable::where([
                        'teacher_id'=> $loginTo->user_id,
                        'class_id'=> $sub->class_id,
                        'subject_id'=> $sub->subject_id,
                        'acc_session_id'=> $this->currentSessionId
                    ])->exists()) {
                        $newTeacherSubjectCapable = new TeacherSubjectCapable;
                        $newTeacherSubjectCapable->acc_session_id = $this->currentSessionId;
                        $newTeacherSubjectCapable->teacher_id = $loginTo->user_id;
                        $newTeacherSubjectCapable->class_id = $sub->class_id;
                        $newTeacherSubjectCapable->subject_id = $sub->subject_id;
                        //dd($newTeacherSubjectCapable);
                        $newTeacherSubjectCapable->save();
                    }
                }
            }
        }

        return redirect()->route('class-time-table-teacher');
     //   return redirect()->back()->with('success','Class Schedule Copy Successful');

    }
}

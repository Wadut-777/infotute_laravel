<?php

namespace App\Http\Controllers\Examination;

use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\Examination\ExamPlanGradePeriod;
use App\models\AssessmentGradings\Assessment;
use App\models\AssessmentGradings\AssessmentApplied;
use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\GradeSetup;
use App\models\Clas;
use App\models\Department;
use App\models\Examination\Examination;
use App\models\Examination\ExamPlan;
use App\models\Examination\ExamPlanRoomAllocation;
use App\models\Examination\ExamPlanSection;
use App\models\Examination\ExamPlanSession;
use App\models\Examination\ExamPlanSessionDateRoom;
use App\models\Examination\ExamPlanSessionDates;
use App\models\Examination\ExamPlanStudentSeat;
use App\models\Examination\ExamSchedule;
use App\models\Examination\ExamSeatPlan;
use App\models\GroupType;
use App\models\SchoolStructure\RoomBench;
use App\models\SchoolStructure\SchoolRoom;
use App\models\SchoolStructure\SchoolRoomType;
use App\models\Section;
use App\models\AcademicProcess\AcademicCourse;
use App\models\Settings\OrganizationSettings;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Subject;
use App\Services\MyHelper;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Dotenv\Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;

class ExaminationController extends Controller{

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
            return $next($request);
        });
    }

    public function examRoomSeatPlan(Request $request){
        //dd($request->all());
        $examDate  =  Carbon::parse($request->date)->format('Y-m-d');
        $roomSeats  =  DB::table('exam_plan_sections as eps')
            ->join('exam_plan_room_allocations as epra','eps.id','=','epra.exam_plan_section_id')
            ->join('exam_plan_student_seats as epss','epra.id','=','epss.exam_plan_room_allocation_id')
            ->where([
                ['eps.exam_plans_id','=',$request->examPlanId],
                ['eps.exam_plans_session_id','=',$request->sessionId],
                ['eps.exam_date','=',$examDate],
                ['epra.room_id','=',$request->roomId],
                ['epra.deleted_at','=',null],
                ['eps.deleted_at','=',null],
            ])
            ->select('epss.student_id','epss.seat_no','epss.block as b','epss.col as c','epss.seat as s','eps.assessment_id as assId','eps.section_id as secId')
            ->orderBy('epss.seat_no','ASC')
            ->get();
        //dd($roomSeats);
        if (count($roomSeats)>0){
            $allSeats  =  [];
            foreach ($roomSeats as $seat){
                //$mySeat['student_id']  =  $seat->student_id;
                $mySeat['student_id']  =  MyHelper::retrieveUniqueId('student',$seat->student_id);
                $mySeat['stud_name']   =  MyHelper::getUserDetail('student',$seat->student_id);
                $mySeat['ass_name']    =  $seat->assId;
                $mySeat['section']     =  $seat->secId;
                $mySeat['seat_no']     =  $seat->seat_no;
                $mySeat['b']           =  $seat->b;
                $mySeat['c']           =  $seat->c;
                $mySeat['s']           =  $seat->s;
                $allSeats[]  =  $mySeat;
            }
            $myRooms  =  RoomBench::where([
                ['school_room_id','=',$request->roomId]
            ])
                ->select('bench_no as row','exam_capacity as qty')
                ->get();
            return response()->json([
                'status'  =>  'success',
                'seats'   =>  $allSeats,
                'bench'   =>  $myRooms,
            ]);
        }
        else{
            $myAssessments  =  DB::table('exam_plan_sections as eps')
                ->join('exam_plan_room_allocations as epra','eps.id','=','epra.exam_plan_section_id')
                ->where([
                    ['eps.exam_plans_id','=',$request->examPlanId],
                    ['eps.exam_plans_session_id','=',$request->sessionId],
                    ['eps.exam_date','=',$examDate],
                    ['epra.room_id','=',$request->roomId],
                    ['epra.deleted_at','=',null],
                    ['eps.deleted_at','=',null],
                ])
                ->select('eps.assessment_id as assId','epra.qty as students')
                ->get()
                ->toArray();
            $allAssessments  =  [];
            foreach ($myAssessments as $sinAss){
                $inter['assId']     =  $sinAss->assId;
                $inter['students']  =  $sinAss->students;
                $allAssessments[]   =  $inter;
            }

            $totStudents  =  DB::table('exam_plan_sections as eps')
                ->join('exam_plan_room_allocations as epra','eps.id','=','epra.exam_plan_section_id')
                ->where([
                    ['eps.exam_plans_id','=',$request->examPlanId],
                    ['eps.exam_plans_session_id','=',$request->sessionId],
                    ['eps.exam_date','=',$examDate],
                    ['epra.room_id','=',$request->roomId],
                    ['epra.deleted_at','=',null],
                    ['eps.deleted_at','=',null],
                ])
                ->sum('epra.qty');

            //room
            $myRooms  =  RoomBench::where([
                ['school_room_id','=',$request->roomId]
            ])
                ->select('bench_no as row','exam_capacity as qty')
                ->get();
            $allRooms  =  [];
            foreach ($myRooms as $sinRoom){
                $interRoom['row']  =  $sinRoom->row;
                $interRoom['qty']  =  $sinRoom->qty;
                $allRooms[]    =  $interRoom;
            }

            //dd($allRooms,$allAssessments,$totStudents);

            //3
            //sort assessments descending
            /*$assessments  =  [
             [
                'assId'     =>   "e",
                'students'  =>   7
            ],
            [
                'assId'     =>   "b",
                'students'  =>   9
            ],
            [
                'assId'     =>   "c",
                'students'  =>   8
            ],
            [
                'assId'     =>   "d",
                'students'  =>   8
            ],
            [
                'assId'     =>   "a",
                'students'  =>   16
            ],
    ];*/
            /*$assessments   =  [
                [
                    'assId'     =>   "a",
                    'students'  =>   20
                ],
                [
                    'assId'     =>   "b",
                    'students'  =>   12
                ],
                [
                    'assId'     =>   "c",
                    'students'  =>   8
                ],
            ];
                    $tot_students  =  40;*/
            // TODO
            $assessments  =    $allAssessments;
            $tot_students =    $totStudents;
            // TODO

            usort($assessments, function ($item1, $item2) {
                return $item2['students'] <=> $item1['students'];
            });

            $current_ass_index  =  0;
            $total_ass  =  count($assessments)-1;
            //1
            /*$columns  =  [
    [
        'row'  =>   8,
        'qty'  =>   2
    ],[
        'row'  =>   8,
        'qty'  =>   2
    ],
    [
        'row'  =>   8,
        'qty'  =>   2
    ],
];*/
            /*$columns  =  [
                        [
                            'row'  =>   8,
                            'qty'  =>   2
                        ],[
                            'row'  =>   8,
                            'qty'  =>   2
                        ],
                        [
                            'row'  =>   8,
                            'qty'  =>   2
                        ],
                    ];*/
            // TODO
            $columns  = $allRooms;
            // TODO
            //2
            $colm  =  [];
            foreach ($columns as $colKey=>$col){
                //4
                for ($i=1;$i<=$col['qty'];$i++){
                    $my_row   =  0;
                    $rem_row  =  $col['row'];
                    if ($tot_students>0) {
                        while ($my_row < $col['row']  &&  $tot_students > 0) {
                            foreach ($assessments as $key => $assess) {
                                if ($current_ass_index == $key) {
                                    if ($assessments[$key]['students'] > 0) {
                                        if ($assessments[$key]['students'] >= $rem_row) {
                                            $a = $rem_row;
                                            for ($j = 1; $j <= $a; $j++) {
                                                $colm[$colKey][$i][] = $assess['assId'];
                                                //$colm[$colKey][$i][] = $assess['assId'] . "-" . $j;
                                                $my_row++;
                                                $rem_row--;
                                                $assessments[$key]['students']--;
                                                $tot_students--;
                                            }
                                        } else {
                                            for ($j = 1; $j <= $assess['students']; $j++) {
                                                $colm[$colKey][$i][] = $assess['assId'];
                                                //$colm[$colKey][$i][] = $assess['assId'] . "-" . $j;
                                                $my_row++;
                                                $rem_row--;
                                                $assessments[$key]['students']--;
                                                $tot_students--;
                                            }
                                        }
                                        /*if ($current_ass_index < $total_ass) {
                                            $current_ass_index++;
                                        } else {
                                            $current_ass_index = 0;
                                        }*/
                                    } else {
                                        if ($current_ass_index < $total_ass) {
                                            $current_ass_index++;
                                        } else {
                                            $current_ass_index = 0;
                                        }
                                    }
                                }
                            }
                        }
                    }
                    if ($current_ass_index < $total_ass) {
                        $current_ass_index++;
                    } else {
                        $current_ass_index = 0;
                    }
                }
                /*if ($current_ass_index < $total_ass) {
                    $current_ass_index++;
                } else {
                    $current_ass_index = 0;
                }*/
            }

            $seatNo  =  0;
            $b  =  0;
            //dd($colm);
            foreach ($colm as $sinCol){
                $c  =  1;
                foreach ($sinCol as $bench){
                    $s  =  0;
                    foreach ($bench as $ass){
                        //dd($sinCol,$bench,$ass);
                        $seatNo++;

                        $findRoom  =  DB::table('exam_plan_sections as eps')
                            ->join('exam_plan_room_allocations as epra','eps.id','=','epra.exam_plan_section_id')
                            ->where([
                                ['eps.exam_plans_id','=',$request->examPlanId],
                                ['eps.exam_plans_session_id','=',$request->sessionId],
                                ['eps.exam_date','=',$examDate],
                                ['eps.assessment_id','=',$ass],
                                ['epra.room_id','=',$request->roomId],
                                ['epra.deleted_at','=',null],
                                ['eps.deleted_at','=',null],
                            ])
                            ->select('epra.id','eps.section_id')
                            ->first();

                        $searchAssess  =  Assessment::findOrFail($ass,['applies_to']);
                        if (($searchAssess->applies_to=="all")||($searchAssess->applies_to=="section")||($searchAssess->applies_to=="class")){
                            $sectionStudents  =  AdmittedStudent::where([
                                'section_id'  =>  $findRoom->section_id
                            ])->get(['id']);
                            $allotted  =  false;
                            foreach ($sectionStudents as $std){
                                if (!$allotted){
                                    $checkStd  =  ExamPlanStudentSeat::where([
                                        'exam_plan_room_allocation_id'  =>  $findRoom->id,
                                        'student_id'                    =>  $std->id,
                                    ])->first();
                                    if ($checkStd==null){
                                        $saveSeat  =  new ExamPlanStudentSeat;
                                        $saveSeat->exam_plan_room_allocation_id  =  $findRoom->id;
                                        $saveSeat->student_id                    =  $std->id;
                                        $saveSeat->seat_no                       =  $seatNo;
                                        $saveSeat->block                         =  $b;
                                        $saveSeat->col                           =  $c;
                                        $saveSeat->seat                          =  $s;
                                        $saveSeat->save();
                                        $allotted  =  true;
                                    }
                                }
                            }
                        }
                        else if ($searchAssess->applies_to=="subject"){
                            //dd('aa');
                            $checkSubjectId  =  AssessmentApplied::where([
                                'assessment_id'  =>  $ass,
                                'type'           =>  "subject"
                            ])->first(['type_id']);
                            $checkSubject  =  Subject::findOrFail($checkSubjectId->type_id,['id','subject_type']);
                            if ($checkSubject->subject_type=="Core"){
                                $sectionStudents  =  AdmittedStudent::where([
                                    'section_id'  =>  $findRoom->section_id
                                ])->get(['id']);
                                $allotted  =  false;
                                foreach ($sectionStudents as $std){
                                    if (!$allotted){
                                        $checkStd  =  ExamPlanStudentSeat::where([
                                            'exam_plan_room_allocation_id'  =>  $findRoom->id,
                                            'student_id'                    =>  $std->id,
                                        ])->first();
                                        if ($checkStd==null){
                                            $saveSeat  =  new ExamPlanStudentSeat;
                                            $saveSeat->exam_plan_room_allocation_id  =  $findRoom->id;
                                            $saveSeat->student_id                    =  $std->id;
                                            $saveSeat->seat_no                       =  $seatNo;
                                            $saveSeat->block                         =  $b;
                                            $saveSeat->col                           =  $c;
                                            $saveSeat->seat                          =  $s;
                                            $saveSeat->save();
                                            $allotted  =  true;
                                        }
                                    }
                                }
                            }
                            else if ($checkSubject->subject_type=="Elective"){
                                $sectionStudents  =  DB::table('admitted_students as ads')
                                    ->join('elective_subjects_allocations as esa','ads.id','=','esa.student_id')
                                    ->where([
                                        ['section_id','=',$findRoom->section_id],
                                        ['esa.subject_id','=',$checkSubject->id],
                                        ['esa.status','=','active'],
                                        ['esa.deleted_at','=',null],
                                    ])
                                    ->select('ads.id as id')
                                    ->get();
                                $allotted  =  false;
                                foreach ($sectionStudents as $std){
                                    if (!$allotted){
                                        $checkStd  =  ExamPlanStudentSeat::where([
                                            'exam_plan_room_allocation_id'  =>  $findRoom->id,
                                            'student_id'                    =>  $std->id,
                                        ])->first();
                                        if ($checkStd==null){
                                            $saveSeat  =  new ExamPlanStudentSeat;
                                            $saveSeat->exam_plan_room_allocation_id  =  $findRoom->id;
                                            $saveSeat->student_id                    =  $std->id;
                                            $saveSeat->seat_no                       =  $seatNo;
                                            $saveSeat->block                         =  $b;
                                            $saveSeat->col                           =  $c;
                                            $saveSeat->seat                          =  $s;
                                            $saveSeat->save();
                                            $allotted  =  true;
                                        }
                                    }
                                }
                            }
                            else{ dd('other'); }

                            //core
                            //elective

                        }
                        else{  dd('others'); }

                        $s++;
                    }
                    $c++;
                }
                $b++;
            }


            $roomSeats  =  DB::table('exam_plan_sections as eps')
                ->join('exam_plan_room_allocations as epra','eps.id','=','epra.exam_plan_section_id')
                ->join('exam_plan_student_seats as epss','epra.id','=','epss.exam_plan_room_allocation_id')
                ->where([
                    ['eps.exam_plans_id','=',$request->examPlanId],
                    ['eps.exam_plans_session_id','=',$request->sessionId],
                    ['eps.exam_date','=',$examDate],
                    ['epra.room_id','=',$request->roomId],
                    ['epra.deleted_at','=',null],
                    ['eps.deleted_at','=',null],
                ])
                ->select('epss.student_id','epss.seat_no','epss.block as b','epss.col as c','epss.seat as s','eps.assessment_id as assId','eps.section_id as secId')
                ->orderBy('epss.seat_no','ASC')
                ->get();
            //dd($roomSeats);
            $allSeats  =  [];
            foreach ($roomSeats as $seat){
                $mySeat['student_id']  =  $seat->student_id;
                $mySeat['stud_name']   =  MyHelper::getUserDetail('student',$seat->student_id);
                $mySeat['ass_name']    =  $seat->assId;
                $mySeat['section']     =  $seat->secId;
                $mySeat['seat_no']     =  $seat->seat_no;
                $mySeat['b']           =  $seat->b;
                $mySeat['c']           =  $seat->c;
                $mySeat['s']           =  $seat->s;
                $allSeats[]  =  $mySeat;
            }

            return response()->json([
                'status'  =>  'success',
                'seats'   =>  $allSeats,
                'bench'   =>  $myRooms,
            ]);

            //dd($roomSeats);
            //dd($colm,$myRooms,$assessments);
        }


    }

    public function deleteExamPlanAssessment(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try{
            ExamPlanSection::where('group','=',$request->group_id)->delete();
            DB::commit();
            return response()->json([
                'status'  => 'success'
            ]);
            //dd('success');
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'   => 'error',
                'message'  => 'Something went wrong',
            ]);
            //dd('Something went wrong');
        }
    }

    public function retrieveExamPlanSessionSchedule(Request $request){
        //dd($request->all());
        $examDate  =  Carbon::parse($request->examPlanDate)->format('Y-m-d');
        $schedule  =  DB::table('exam_plan_sections as eps')
                        ->join('sections as sec','sec.id','=','eps.section_id')
                        ->join('assessments as ass','ass.id','=','eps.assessment_id')
                        ->where([
                            ['eps.exam_plans_id','=',$request->examPlanId],
                            ['eps.exam_plans_session_id','=',$request->examPlanSessionId],
                            ['eps.exam_date','=',$examDate],
                            ['eps.deleted_at','=',null],
                            ['sec.deleted_at','=',null],
                            ['ass.deleted_at','=',null],
                        ])
                        ->select('eps.id as planId','sec.name as secName','ass.name as assName','sec.classid')
                        ->get()
                        ->toArray();
        //dd($schedule);
        $allSchedule  =  [];
            /* important dont delete */
            //                foreach ($schedule as $key=>$sinSchedule){
            //                    $sinScheduleWithRoom  =  DB::table('exam_plan_room_allocations as epra')
            //                        ->join('school_rooms as sr','sr.id','=','epra.room_id')
            //                        ->where([
            //                            ['exam_plan_section_id','=',$sinSchedule->planId]
            //                        ])
            //                        ->select('epra.exam_plan_section_id as planId','sr.room_number as room_name','epra.qty as qty')
            //                        ->get()
            //                        ->toArray();
            //
            //                    $schedule[$key]->rooms  =  $sinScheduleWithRoom;
            //
            //                    /*$mySchedule['planId'] =  $sinSchedule->planId;
            //                    $mySchedule['secName'] =  $sinSchedule->secName;
            //                    $mySchedule['assName'] =  $sinSchedule->assName;
            //
            //                    $allAssRooms = [];
            //                    foreach ($sinScheduleWithRoom as $sinRoom){
            //                        if ($sinRoom->planId==$sinSchedule->planId){
            //                            $myRoom['planId']  =  $sinRoom->planId;
            //                            $myRoom['room_name']  =  $sinRoom->room_name;
            //                            $myRoom['qty']          = $sinRoom->qty;
            //                            $allAssRooms[]  =   $myRoom;
            //                        }
            //                    }
            //                    $mySchedule['rooms'] =  $allAssRooms;
            //                    $allSchedule[]  =  $mySchedule;*/
            //                }


        $examRoomsDistinct  =  DB::table('exam_plan_room_allocations as epra')
            ->join('exam_plan_sections as eps','eps.id','=','epra.exam_plan_section_id')
            ->where([
                ['eps.exam_plans_id','=',$request->examPlanId],
                ['eps.exam_plans_session_id','=',$request->examPlanSessionId],
                ['eps.exam_date','=',$examDate],
                ['eps.deleted_at','=',null],
                ['epra.deleted_at','=',null],
            ])
            ->select('epra.room_id as roomId')
            ->distinct()
            ->get()
            ->toArray();

        $examRooms  =  DB::table('exam_plan_sections as eps')
            ->join('exam_plan_room_allocations as epra','eps.id','=','epra.exam_plan_section_id')
            ->join('school_rooms as sr','sr.id','=','epra.room_id')
            ->where([
                ['eps.exam_plans_id','=',$request->examPlanId],
                ['eps.exam_plans_session_id','=',$request->examPlanSessionId],
                ['eps.exam_date','=',$examDate],
                ['eps.deleted_at','=',null],
                ['epra.deleted_at','=',null],
            ])
            ->select('epra.exam_plan_section_id as planId','epra.room_id as roomId','sr.room_number as roomName','epra.qty as qty','eps.group')
            ->get()
            ->toArray();

        //dd($examRoomsDistinct,$examRooms);
        $finalRooms  = [];
        $groups =  [];
        foreach ($examRoomsDistinct as $sinRoomDist){
            $room  = [];
            foreach ($examRooms as $sinRoom){
                if ($sinRoomDist->roomId==$sinRoom->roomId){
                    $room['roomId']    =  $sinRoom->roomId;
                    $room['roomName']  =  $sinRoom->roomName;
                    $room['group']     =  $sinRoom->group;

                    foreach ($schedule as $mySche){
                        $class_name =   Clas::findOrFail($mySche->classid,['name','code']);
                        if ($mySche->planId==$sinRoom->planId){
                            $aa['roomId']  = $sinRoom->roomId;
                            $aa['secName'] = $mySche->secName;
                            $aa['clsName'] = $class_name->name;
                            $aa['assName'] = $mySche->assName;
                            $aa['qty']     = $sinRoom->qty;
                            $room['assess'][]  =  $aa;

                            $groups[]          =  $sinRoom->group;
                        }
                    }
                }
            }
            $finalRooms[]  =  $room;
        }
        $uniqueGroups  =  array_unique($groups);
        //dd($groups,array_unique($groups));

        $lastRooms  =  [];
        foreach ($uniqueGroups as $sinRoom){
            $aaa  =  [];
            foreach ($finalRooms as $sR){
                if ($sinRoom==$sR['group']){
                   $aaa[]   =  $sR;
                }
            }
            $lastRooms[][$sinRoom]  =  $aaa;
        }

        //dd($lastRooms);

        //dd($allSchedule);
        return response()->json([
            'status'    =>  'success',
            'schedule'  =>  $lastRooms,
            //'schedule'  =>  $finalRooms,
            //'schedule'  =>  $schedule,
        ]);
    }

    public function saveExamPlanAssessment(Request $request){
        //dd($request->all());
        $assessments  = $request->sectionsAssess;
        $rooms  =  $request->rooms;
        //check sections already assigned
        foreach ($assessments as $checkAss){
            if (ExamPlanSection::where([
                ['exam_plans_id','=',$request->examPlanId],
                ['exam_plans_session_id','=',$request->sessionId],
                ['exam_date','=',Carbon::parse($request->date)->format('Y-m-d')],
                ['assessment_id','=',$checkAss['assId']],
                ['assessment_id','=',$checkAss['secId']]
            ])->exists()){
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Assessment Already Allocated',
                ]);
            }
        }

        //check rooms already assigned
        foreach ($rooms as $checkRoom){
            $checkRoomExist  =  DB::table('exam_plan_sections as eps')
                ->join('exam_plan_room_allocations as epra','eps.id','=','epra.exam_plan_section_id')
                ->where([
                    ['eps.exam_plans_id','=',$request->examPlanId],
                    ['eps.exam_plans_session_id','=',$request->sessionId],
                    ['eps.exam_date','=',Carbon::parse($request->date)->format('Y-m-d')],
                    ['epra.room_id','=',$checkRoom['id']],
                ])
                ->count();
            if ($checkRoomExist>0){
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Room Already Allocated',
                ]);
            }
        }

        //dd('bb');

        //generate group number
        $group  =  ExamPlanSection::max('group');
        //dd($group);
        if ($group<>null){
            $group++;
        }

        //1
        $assCount  =  count($request->sectionsAssess);
        //2
        $percentage  =  (integer)floor(100/$assCount);
        //3

        //rooms capacity sort ascending
        usort($rooms, function ($item1, $item2) {
            return $item1['exam_capacity'] <=> $item2['exam_capacity'];
        });

        foreach ($rooms as $key=>$room){
            $sin_cap  =  (integer)floor(($percentage/100)*$room['exam_capacity']);
            $rooms[$key]['rem_cap']  =  $room['exam_capacity'];
            $rooms[$key]['sin_cap']  =  $sin_cap;
        }

        //4

        //assessments sort descending
        usort($assessments, function ($item1, $item2) {
            return $item2['assStudents'] <=> $item1['assStudents'];
        });
        //dd($assessments);
        foreach ($rooms as $key=>$room){
            $assess_cap  =  [];
            foreach ($assessments as $assKey=>$assess){
                if ($assess['assStudents_rem']>0){
                    if ($room['sin_cap']<=$assess['assStudents_rem']){
                        $redCap  =  $room['sin_cap'];

                    }
                    else{
                        $redCap  =  $assess['assStudents_rem'];
                    }
                    //$tmp[$assess['assId']]  =  $redCap;
                    $assessments[$assKey]['assStudents_rem']  =  $assessments[$assKey]['assStudents_rem'] - $redCap;
                    //$assess_cap[] = $tmp;
                            ////$rooms[$key]['assess'][$assess['assId']]  =  $redCap;

                    //
                    $rooms[$key]['assess'][$assess['secId']][$assess['assId']]  =  $redCap;
                    //


                    //room rem cap decrement
                    $rooms[$key]['rem_cap']  -= $redCap;
                }
                else{
                    //dd('aa');
                            ////$rooms[$key]['assess'][$assess['assId']] = 0;
                    //
                    $rooms[$key]['assess'][$assess['secId']][$assess['assId']]  =  0;
                    //
                }
            }
            //$rooms[$key]['assess']  =  $assess_cap;
        }
        //dd($assessments,$rooms);

        //5
        foreach ($assessments as $assKey=>$sinAss){
            if ($assessments[$assKey]['assStudents_rem']>0){
                foreach ($rooms as $key=>$sinRoom){
                    if ($rooms[$key]['rem_cap']>0){
                        //dd($sinRoom['assess']);
                        foreach ($rooms[$key]['assess'] as $kkk=>$vaa){
                            //
                            //dd($kkk,$sinAss['secId']);
                            if ($kkk==(integer)$sinAss['secId']){
                                //dd('aaa');
                                foreach ($vaa as $k=>$v){
                                    if (($k==$sinAss['assId'])){
                                        if ($assessments[$assKey]['assStudents_rem']>=$rooms[$key]['rem_cap']){
                                            $rooms[$key]['assess'][$kkk][$k]  +=  $sinRoom['rem_cap'];
                                            $rooms[$key]['rem_cap']     -=  $sinRoom['rem_cap'];
                                            $assessments[$assKey]['assStudents_rem']  -=  $sinRoom['rem_cap'];
                                        }
                                        else{
                                            $rooms[$key]['assess'][$kkk][$k]  +=  $assessments[$assKey]['assStudents_rem'];
                                            $rooms[$key]['rem_cap']     -=  $assessments[$assKey]['assStudents_rem'];
                                            $assessments[$assKey]['assStudents_rem']  -=  $assessments[$assKey]['assStudents_rem'];
                                        }
                                    }
                                }
                            }
                            //

                            /*  important don't delete
                             * if (($k==$sinAss['assId'])){
                                if ($assessments[$assKey]['assStudents_rem']>=$rooms[$key]['rem_cap']){
                                    $rooms[$key]['assess'][$k]  +=  $sinRoom['rem_cap'];
                                    $rooms[$key]['rem_cap']     -=  $sinRoom['rem_cap'];
                                    $assessments[$assKey]['assStudents_rem']  -=  $sinRoom['rem_cap'];
                                }
                                else{
                                    $rooms[$key]['assess'][$k]  +=  $assessments[$assKey]['assStudents_rem'];
                                    $rooms[$key]['rem_cap']     -=  $assessments[$assKey]['assStudents_rem'];
                                    $assessments[$assKey]['assStudents_rem']  -=  $assessments[$assKey]['assStudents_rem'];
                                }
                            }*/
                        }
                    }
                }
            }

        }

        //dd($assessments,$rooms);
        DB::beginTransaction();
        try{
            // save exam plan section
            foreach ($assessments as $ky=>$val){
                $newExamPlanSection  =  new ExamPlanSection;
                $newExamPlanSection->exam_plans_id          =  $request->examPlanId;
                $newExamPlanSection->exam_plans_session_id  =  $request->sessionId;
                $newExamPlanSection->section_id             =  (integer)$val['secId'];
                $newExamPlanSection->assessment_id          =  $val['assId'];
                $newExamPlanSection->exam_date              =  Carbon::parse($request->date)->format('Y-m-d');
                $newExamPlanSection->group                  =  $group;
                $newExamPlanSection->save();

                // save exam plan allocation
                foreach ($rooms as $kroom=>$sinRoom){
                    foreach ($sinRoom['assess'] as $ksec=>$sSec){
                        if ($ksec==(integer)$val['secId']){
                            foreach ($sSec as $kass=>$sAss){
                                if ($kass==$val['assId']){
                                    $assessmentRoom  =  new ExamPlanRoomAllocation;
                                    $assessmentRoom->exam_plan_section_id  =  $newExamPlanSection->id;
                                    $assessmentRoom->room_id               =  $sinRoom['id'];
                                    $assessmentRoom->qty                   =  $sAss;
                                    $assessmentRoom->save();
                                }
                            }
                        }

                    }
                }
            }
            DB::commit();
            //dd('success');
            return response()->json([
                'status'  =>  'success'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            //dd('Something went wrong');
            return response()->json([
                'status'  =>  'error',
                'message' =>  'Something went wrong'
            ]);
        }

    }

    public function retrieveSectionsAssessments(Request $request){
        //dd($request->all());
        $gradePeriodId  =  ExamPlan::findOrFail($request->examPlanId,['grade_period_id']);
        $gradePeriod  =  $gradePeriodId->grade_period_id;
        $lastNetAssessment  =  [];
        foreach ($request->sections as $sinSec){
            $sectionTotStudents  =  AdmittedStudent::where([
                ['section_id','=',$sinSec['id']]
            ])->count();
            //dd($sectionTotStudents);

            $sectionDetail  =  Section::where([
                ['status','=','active'],
                ['id','=',$sinSec['id']]
            ])
                ->select('classid')
                ->first();
            //dd($sectionDetail->classid);

            //all
            $allAssessments  =  DB::table('assessments as ass')
                ->where([
                    'ass.applies_to' =>  'all',
                    'ass.grade_period_id' =>  $gradePeriod,
                    'ass.deleted_at' =>  null,
                ])
                ->select('id as assId','name as assName')
                ->get()
                ->toArray();
            $arrayAllAssessments  =  [];
            foreach ($allAssessments as $sinAss){
                $single['assId']        =  $sinAss->assId;
                $single['assName']      =  $sinAss->assName;
                $single['totStudents']  =  $sectionTotStudents;
                $single['type']         =  "core";
                $arrayAllAssessments[]  =  $single;
            }

            //class
            $classAssessments  =  DB::table('assessments as ass')
                ->join('assessment_applies as app','ass.id','=','app.assessment_id')
                ->where([
                    'ass.applies_to' =>  'class',
                    'app.type'       =>  'class',
                    'app.type_id'    =>  $sectionDetail->classid,
                    'ass.grade_period_id' =>  $gradePeriod,
                    'ass.deleted_at' =>  null,
                ])
                ->select('assessment_id as assId','name as assName')
                ->get()
                ->toArray();
            $arrayClassAssessments  =  [];
            foreach ($classAssessments as $sinAss){
                $single['assId']        =  $sinAss->assId;
                $single['assName']      =  $sinAss->assName;
                $single['totStudents']  =  $sectionTotStudents;
                $single['type']         =  'core';
                $arrayClassAssessments[]  =  $single;
            }
            //dd($allAssessments);

            //section
            $sectionAssessments  =  DB::table('assessments as ass')
                ->join('assessment_applies as app','ass.id','=','app.assessment_id')
                ->where([
                    'ass.applies_to' =>  'section',
                    'app.type'       =>  'section',
                    'app.type_id'    =>  $sinSec['id'],
                    'ass.grade_period_id' =>  $gradePeriod,
                    'ass.deleted_at' =>  null,
                ])
                ->select('assessment_id as assId','name as assName')
                ->get()
                ->toArray();

            $arraySectionAssessments  =  [];
            foreach ($sectionAssessments as $sinAss){
                $single['assId']        =  $sinAss->assId;
                $single['assName']      =  $sinAss->assName;
                $single['totStudents']  =  $sectionTotStudents;
                $single['type']         =  'core';
                $arraySectionAssessments[]  =  $single;
            }

            //subject
            $allClassSubjects  =  DB::table('subjects as sub')
                ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
                ->where([
                    ['clsSub.class_id','=',$sectionDetail->classid],
                    ['sub.status','=','active'],
                    ['sub.deleted_at','=',null],
                    ['clsSub.status','=','active'],
                    ['clsSub.deleted_at','=',null],
                ])
                ->select('sub.id as id','sub.name','sub.subject_type')
                ->orderBy('sub.name','ASC')
                ->get();

            //$subjectsAssessments = [];
            //$netAssessment  =  array_merge($allAssessments,$classAssessments,$sectionAssessments);
            $netAssessment  =  array_merge($arrayAllAssessments,$arrayClassAssessments,$arraySectionAssessments);
            foreach ($allClassSubjects as $singleSubject){
                $subjectType  =  Subject::findOrFail($singleSubject->id,['subject_type']);
                $subjectAssessments  =  DB::table('assessments as ass')
                    ->join('assessment_applies as app','ass.id','=','app.assessment_id')
                    ->where([
                        'ass.applies_to' =>  'subject',
                        'app.type'       =>  'subject',
                        'app.type_id'    =>  $singleSubject->id,
                        'ass.grade_period_id' =>  $gradePeriod,
                        'ass.deleted_at' =>  null,
                    ])
                    ->select('assessment_id as assId','name as assName')
                    ->get();

                if ((!$subjectAssessments->isEmpty())){
                    //$subjectsAssessments[] =  $subjectAssessments->toArray();
                    $arraySubjectAssessments  =  [];
                    if ($subjectType->subject_type=="Core"){
                        foreach ($subjectAssessments as $sinAss){
                            $single['assId']        =  $sinAss->assId;
                            $single['assName']      =  $sinAss->assName;
                            $single['totStudents']  =  $sectionTotStudents;
                            $single['type']         =  "core";
                            $arraySubjectAssessments[]  =  $single;
                        }
                    }
                    elseif ($subjectType->subject_type=="Elective"){
                        $electiveSubjectTotStudents  =  ElectiveSubjectsAllocation::where([
                            ['subject_id','=',$singleSubject->id]
                        ])->count();
                        foreach ($subjectAssessments as $sinAss){
                            $single['assId']        =  $sinAss->assId;
                            $single['assName']      =  $sinAss->assName;
                            $single['totStudents']  =  $electiveSubjectTotStudents;
                            $single['type']         =  "elective";
                            $arraySubjectAssessments[]  =  $single;
                        }
                    }
                    else{}
                    //$netAssessment  = array_merge($netAssessment,$subjectAssessments->toArray());
                    $netAssessment  = array_merge($netAssessment,$arraySubjectAssessments);
                }
            }
            $lastNetAssessment[$sinSec['id']]  =  $netAssessment;
        }

        //dd($lastNetAssessment);

        return response()->json([
            'lastNetAssessment'  =>  $lastNetAssessment,
        ]);
    }

    public function retrieveExamRooms(){
        $examRoomId  =  SchoolRoomType::where('type_name','=','Exam')->first();
        $examRooms  =  DB::table('school_rooms as sr')
            ->join('room_multi_types as rmt','sr.id','=','rmt.room_id')
            ->where('rmt.room_type_id','=',$examRoomId->id)
            ->select('sr.id','sr.room_number','sr.exam_capacity')
            ->get();
        $examRoomsCapacity  =  [];
        foreach ($examRooms as $room){
            $inter['id']             =  $room->id;
            $inter['room_number']    =  $room->room_number;
            $inter['exam_capacity']  =  MyHelper::getRoomCapacity($room->id,'exam');
            $examRoomsCapacity[]     =  $inter;
        }

        return response()->json([
            'examRooms'  =>  $examRoomsCapacity
        ]);
    }

    public function retrieveExamSchedulePlan(Request $request){
//        dd($request->all());
        /*$aa     =   ExamPlanSection::where([
            'exam_plans_id'  =>  $request->exam_plan,
            'exam_plans_session_id'  =>  $request->exam_session
        ])->get()->last();
        $aaSubject  =   Subject::findOrFail($aa->subject_id);
//        dd($aaSubject->subject_type);
        if ($aaSubject->subject_type=="Core"){
            $ssstudents =   AdmittedStudent::where(['section_id'=>$aa->section_id])->count();
            $ssstudentsAll =   AdmittedStudent::where(['section_id'=>$aa->section_id])->get();
            dd($ssstudents,$ssstudentsAll);
        }*/




        $exam_details   =   ExamPlan::findOrFail($request->exam_plan,['exam_from','exam_till']);
        //dd($exam_details);
        $startDate = Carbon::createFromFormat('Y-m-d', $exam_details->exam_from);
        $endDate = Carbon::createFromFormat('Y-m-d', $exam_details->exam_till);
        $myDates = CarbonPeriod::create($startDate, $endDate);
//        dd($myDates->toArray());
        $myArray    =   $myDates->toArray();
        $abiDates   =   [];
        foreach ($myArray as $sinDate){
            $abiDates[] =   Carbon::parse($sinDate)->format('d-m-Y');
        }
        $exam_session   =   ExamPlanSession::where('id',$request->exam_session)->get(['id','session_name']);
//        dd($exam_session);

        $exam_plan_id  =  $request->exam_plan;
        $allExamPlan    =   ExamPlan::where([
            'status'            =>  'active',
            'acc_session_id'    =>  $this->currentSessionId
        ])->orderBy('exam_from',"DESC")->get();

        $allExamPlanSessions  =  DB::table('exam_plan_sessions as eps')
            ->join('exam_plans as ep','ep.id','=','eps.exam_plan_id')
            ->where([
                ['eps.exam_plan_id','=',$exam_plan_id],
                ['eps.status','=','active'],
                ['ep.status','=','active'],
                ['ep.deleted_at','=',null],
                ['eps.deleted_at','=',null],
                ['eps.id','=',$request->exam_session]
            ])
            ->select('*','eps.id as session_id')
            ->get();

        $exm_pla_sess_date_id   =   ExamPlanSessionDates::where([
            'exam_plan_sess_id' =>  $request->exam_session,
            'session_date'      =>  Carbon::parse($request->exam_date)->format('Y-m-d')
        ])->first();
        if (!$exm_pla_sess_date_id){
            return redirect()->back()->with('error','Invalid data');
        }
//        dd($exm_pla_sess_date_id->id);
        $selected_rooms =   SchoolRoom::join('exam_plan_session_date_rooms as epsdr','school_rooms.id','=','epsdr.room_id')
                            ->where([
                                'epsdr.ex_pl_sess_date_id'  =>$exm_pla_sess_date_id->id,
                                'school_rooms.deleted_at'   =>  null,
                                'epsdr.deleted_at'   =>  null,
                                'epsdr.status'   =>  "active",
                                'school_rooms.status'   =>  "active",
                            ])
                            ->select('school_rooms.id as room_id','school_rooms.room_number','epsdr.id')
                            ->get();
//        dd($selected_rooms);

        $examRoomId  =  SchoolRoomType::where('type_name','=','exam')->first();
        $examRooms  =  DB::table('school_rooms as sr')
                      ->join('room_multi_types as rmt','sr.id','=','rmt.room_id')
                      ->where('rmt.room_type_id','=',$examRoomId->id)
                      ->select('sr.id','sr.room_number')
                      ->get();
//        dd($allExamPlanSessions);
        $gradeSetups    =   GradeSetup::join('grade_periods as gp','grade_setups.id','=','gp.gr_setup_id')
                            ->join('exam_plan_grade_periods as epgp','gp.id','=','epgp.grade_period_id')
                            ->where([
                                'gp.deleted_at' =>  null,
                                'grade_setups.deleted_at' =>  null,
                                'epgp.deleted_at' =>  null,
                                'gp.status' =>  "active",
                                'grade_setups.status' =>  "active",
                                'epgp.status' =>  1,
                                'epgp.exam_plan_id' =>  $exam_plan_id
                            ])
                            ->select('grade_setups.id as gsId')
//                            ->select('grade_setups.id as gsId','grade_setups.name as gsName')
                            ->distinct('grade_setups.name')
                            ->get()->toArray();
//        dd($gradeSetups);
        $classes        =   Clas::join('sections as sec','classes.id','=','sec.classid')
                            ->join('section_time_sets as sts','sec.id','=','sts.section_id')
                            ->where([
                                'classes.status'    =>  "active",
                                'sec.status'    =>  "active",
                                'classes.deleted_at'    =>  null,
                                'sec.deleted_at'    =>  null,
                                'sts.deleted_at'    =>  null,
                                'sts.acc_session_id'    =>  $this->currentSessionId
                            ])
                            ->whereIn('sts.gr_setup_id',$gradeSetups)
                            ->distinct('classes.id as clsId')
                            ->select('classes.id as clsId','classes.name as clsName')
                            ->get();
        foreach ($classes as $key=>$cls){
//            dd($cls->clsId);
            $cls_subjects   =   Subject::join('academic_link_subject_classes as alsc','subjects.id','=','alsc.subject_id')
                                ->where([
                                    'alsc.class_id'         =>  $cls->clsId,
                                    'alsc.acc_session_id'   =>  $this->currentSessionId,
                                    'subjects.deleted_at'   =>  null,
                                    'alsc.deleted_at'       =>  null,
                                ])->get(['alsc.subject_id','subjects.name','subjects.code','subjects.subject_type','alsc.id']);
            //dd($cls_subjects);

            $sessionClsSection  =   Section::join('session_sections as ss','sections.id','=','ss.section_id')
                ->where([
                    'ss.acc_session_id'    =>  $this->currentSessionId,
                    'sections.classid'      =>  $cls->clsId
                ])
                ->get(['sections.id'])->pluck('id');
//            dd($sessionClsSection);
//                ->first(['ss.section_id','sections.name','sections.code']);
            if ($sessionClsSection){
                foreach ($cls_subjects as $subKey=>$sub) {
                    $allSectionAssessments = Assessment::join('assessment_class_subject_links as acsl', 'assessments.id', '=', 'acsl.assessment_id')
                        ->where([
                            'acsl.acc_link_sub_cls_id'  =>  $sub->id,
//                            'acsl.section_id' => $sessionClsSection->section_id,
                            'assessments.deleted_at' => null,
                            'acsl.deleted_at' => null,
                        ])
                        ->whereIn('acsl.section_id',$sessionClsSection)
                        ->distinct('assessments.name')
                        ->get(['assessments.id', 'assessments.name']);
//                    dd($allSectionAssessments);
                    $cls_subjects[$subKey]->assessments =   $allSectionAssessments;
                }
            }
            $classes[$key]->subjects    =   $cls_subjects;
//            dd($sessionClsSection);
        }
//        dd($classes);
        $exam_rooms   =  DB::table('school_rooms as sr')
                ->join('room_multi_types as rmt','sr.id','=','rmt.room_id')
                ->join('school_room_types as srt','srt.id','=','rmt.room_type_id')
                ->where([
                    ['srt.type_name','=','exam']
                ])
                ->select('sr.id','sr.room_number')
                ->get();

        $exam_schedule  =   ExamPlanSection::where([
            'exam_plans_id'  =>  $exam_plan_id
        ])->get(['id','exam_plans_id','exam_plans_session_id','section_id','subject_id','assessment_id','exam_date']);
        foreach ($exam_schedule as $key=>$schedule){
            $data   =   [];
            $cls_sec    =   Clas::join('sections as sec','classes.id','=','sec.classId')
                            ->where([
                                'classes.status'    =>  "active",
                                'sec.status'         =>  "active",
                                'classes.deleted_at'    =>  null,
                                'sec.deleted_at'    =>  null,
                                'sec.id'    =>  $schedule->section_id
                            ])
                            ->first(['classes.name as clsName','classes.code as clsCode','sec.name as secName','sec.code as secCode']);
            $data['class_section']  =   $cls_sec;
            if ($schedule->subject_id<>null) {
                $data['subject'] = Subject::findOrFail($schedule->subject_id, ['name'])->name;
            }
            else{
                $data['subject'] = "";
            }
            $data['assessment']  =   Assessment::findOrFail($schedule->assessment_id,['name']);

            $rooms  =   SchoolRoom::join('exam_plan_room_allocations as epra','school_rooms.id','=','epra.room_id')
                ->where([
                    'school_rooms.status'   =>  "active",
                    'epra.status'   =>  "active",
                    'school_rooms.deleted_at'   =>  null,
                    'epra.deleted_at'   =>  null,
                    'epra.exam_plan_section_id'   =>  $schedule->id,
                ])->first(['school_rooms.room_number','epra.qty','school_rooms.id']);
            $data['rooms']  =  $rooms;
            $exam_schedule[$key]->data =   (object)$data;
        }
//        dd($exam_schedule);
//        dd($exam_rooms);

       /* return view('examination.exam-schedule-plan',[
            'allExamPlan'  =>  $allExamPlan,
            'check'        =>  1,
            'examPlan'     =>  $exam_plan_id,
            'allExamPlanSessions'  =>  $allExamPlanSessions,
            'examRooms'    =>   $examRooms,
        ]); */
        return view('examination.exam-schedule-plan_new',[
            'allExamPlan'  =>  $allExamPlan,
            'check'        =>  1,
            'examPlan'     =>  $exam_plan_id,
            'allExamPlanSessions'  =>  $allExamPlanSessions,
            'examRooms'    =>   $examRooms,
            'classes'      =>  $classes,
            'exam_rooms'        =>   $exam_rooms,
            'exam_schedule' =>  $exam_schedule,
            'abiDates'      =>  $abiDates,
            'exam_date'     =>  $request->exam_date,
            'exam_session_id'     =>  $request->exam_session,
            'exam_session'  =>  $exam_session,
            'selected_rooms'    =>  $selected_rooms
        ]);
    }

    public function examSchedulePlan(){
        $allExamPlan    =   ExamPlan::where([
            'status'            =>  'active',
            'acc_session_id'    =>  $this->currentSessionId
        ])->orderBy('exam_from',"DESC")->get();
        $abiDates   =   [];
        /*$allExamPlan  =  DB::table('exam_plans as ep')
            ->join('grade_periods as gp','ep.grade_period_id','=','gp.id')
            ->where([
                ['ep.status','=','active'],
                ['gp.status','=','active'],
                ['gp.deleted_at','=',null],
                ['ep.deleted_at','=',null],
            ])
            ->select('*')
            ->get();*/

     /*   return view('examination.exam-schedule-plan',[
            'allExamPlan'  =>  $allExamPlan,
            'check'        =>  0,
        ]);  */
        return view('examination.exam-schedule-plan_new',[
            'allExamPlan'  =>  $allExamPlan,
            'check'        =>  0,
            'abiDates'      =>  $abiDates,
            'exam_session'  =>  []
        ]);
    }

    public function saveExamPlanSession(Request $request){
     //   dd(Carbon::parse($request->sess_till)->format("H:i:s"));
    //  dd($request->all());
        $request->validate([
//          'exam_session' =>  'required|exists:exam_plans,id',
            'session_name' =>  'required|alpha',
            'examDates' =>  'required',
            'sess_from'    =>  'required|date_format:h:i A',
            'sess_till'    =>  'required|date_format:h:i A|after:sess_from',
        ]);

        DB::beginTransaction();
        try{
            $exam_plan_id   =   Hashids::decode($request->exam_plan)[0];
            $saveExamPlan  =  new ExamPlanSession;
            $saveExamPlan->exam_plan_id  = $exam_plan_id;
            $saveExamPlan->session_name  = $request->session_name;
            $saveExamPlan->sess_from     = Carbon::parse($request->sess_from)->format("H:i:s");
            $saveExamPlan->sess_till     = Carbon::parse($request->sess_till)->format("H:i:s");
            $saveExamPlan->save();
            foreach ($request->examDates as $date){
                $newDate    =   new ExamPlanSessionDates;
                $newDate->exam_plan_sess_id =   $saveExamPlan->id;
                $newDate->session_date =   Carbon::parse($date)->format('Y-m-d');
                $newDate->save();
            }
            DB::commit();
            return redirect()->back()->with('success','Exam Plan Session Created Successfully');
        }
        catch (\Exception $exception){
            DB::rollBack();
            return redirect()->back()->with('errors','Something Went Wrong');
        }
    }

    public function examPlanSession(){
        $allExamPlanSessions  =  DB::table('exam_plan_sessions as eps')
            ->join('exam_plans as ep','ep.id','=','eps.exam_plan_id')
//            ->join('grade_periods as gp','ep.grade_period_id','=','gp.id')
            ->where([
                ['eps.status','=','active'],
                ['ep.status','=','active'],
                ['ep.deleted_at','=',null],
                ['eps.deleted_at','=',null],
            ])
            ->select('eps.id as session_id','eps.session_name','ep.name as exam_name','eps.sess_from','eps.sess_till')
            ->get();
        $allExamPlan    =   ExamPlan::where([
                                'status'            =>  'active',
                                'acc_session_id'    =>  $this->currentSessionId
                            ])->get();
        /*$allExamPlan  =  DB::table('exam_plans as ep')
            ->join('grade_periods as gp','ep.grade_period_id','=','gp.id')
            ->where([
                ['ep.status','=','active'],
                ['gp.status','=','active'],
                ['gp.deleted_at','=',null],
                ['ep.deleted_at','=',null],
            ])
            ->select('*')
            ->get();*/
//        dd($allExamPlan);
        $rooms  =   DB::table('school_rooms as sr')
            ->join('room_multi_types as rmt','sr.id','=','rmt.room_id')
            ->join('school_room_types as srt','srt.id','=','rmt.room_type_id')
            ->where([
                ['srt.type_name','exam'],
                ['sr.status','active'],
                ['sr.deleted_at',null],
                ['srt.status','active'],
                ['srt.deleted_at',null],
                ['rmt.status','active'],
                ['rmt.deleted_at',null],
            ])
            ->orderBy('sr.room_number',"ASC")
            ->select('sr.id as room_id','sr.room_number')
            ->get();
//        dd($rooms);

       /* return view('examination.exam-plan-session',[
            'allExamPlanSessions'  =>  $allExamPlanSessions,
            'allExamPlan'          =>  $allExamPlan,
        ]); */
        return view('examination.exam-plan-session_new',[
            'allExamPlanSessions'  =>  $allExamPlanSessions,
            'allExamPlan'          =>  $allExamPlan,
            'rooms'                =>  $rooms
        ]);
    }

    public function saveExamPlan(Request $request){
//        dd($request->all());
        $request->validate([
            'exam_name'  =>  'required',
            'exam_from'     =>  'required|date',
            'exam_till'     =>  'required|date|after:exam_from',
//            'grade_period'  =>  'required',
        ]);

        DB::beginTransaction();
        try{
            $saveExamPlan  =  new ExamPlan;
            $saveExamPlan->acc_session_id  = $this->currentSessionId;
            $saveExamPlan->name             = $request->exam_name;
            $saveExamPlan->exam_from        = Carbon::parse($request->exam_from)->format('Y-m-d');
            $saveExamPlan->exam_till        = Carbon::parse($request->exam_till)->format('Y-m-d');
            $saveExamPlan->save();
            foreach ($request->grade_period as $gp){
                $newExamGP  =   new ExamPlanGradePeriod;
                $newExamGP->exam_plan_id    =   $saveExamPlan->id;
                $newExamGP->grade_period_id    =   Hashids::decode($gp)[0];
                $newExamGP->save();
            }
            DB::commit();
            return redirect()->back()->with('success','Exam Plan Created Successfully');
        }
        catch (\Exception $exception){
            DB::rollBack();
            return redirect()->back()->with('error',$exception->getMessage());
        }
    }

    public function examPlan(){
        $allGradeSetUp  =   GradeSetup::where([
                                'acc_session_id'    =>  $this->currentSessionId,
                                'status'            =>  "active"
                            ])
                                ->get();
        $allGradePeriods  =  GradePeriod::where([
            'status' =>  'active',
            'acc_session_id'    =>  $this->currentSessionId,
        ])->get();

        $allExamPlan    =   ExamPlan::where([
                            'status'            =>  'active',
                            'acc_session_id'    =>  $this->currentSessionId
                        ])->orderBy('exam_from',"DESC")->get();
//        dd($allExamPlan);
        /*$allExamPlan  =  DB::table('exam_plans as ep')
                         ->join('grade_periods as gp','ep.grade_period_id','=','gp.id')
                         ->join('grade_setups as gsu','gp.gr_setup_id','=','gsu.id')
                         ->where([
                             ['ep.status','=','active'],
                             ['gp.status','=','active'],
                             ['gp.deleted_at','=',null],
                             ['ep.deleted_at','=',null],
                             ['gsu.acc_session_id','=',$this->currentSessionId],
                         ])
                         ->select('gsu.name as gsuName','gp.name as gpName','ep.exam_from','ep.exam_till')
                         ->get();*/

        return view('examination.exam-plan_new',[
            'allGradePeriods'  =>  $allGradePeriods,
            'allExamPlan'      =>  $allExamPlan,
            'allGradeSetUp'     =>  $allGradeSetUp
        ]);
    }

    public function seatPlan(){
        return view('examination.exam-seat-plan');
    }

    public function retrieveAllExamAssessment(Request $request){
        //dd($request->all());
        //all
        $allAssessments  =  DB::table('assessments as ass')
            ->where([
                'ass.applies_to' =>  'all',
            ])
            ->select('*')
            ->get()
            ->toArray();

        /*$allAssessments  =  Assessment::where([
            'applies_to'  =>  'all',
            'exam_type'   =>  'sitting',
        ])->get();*/

        //class
        $classAssessments  =  DB::table('assessments as ass')
                                ->join('assessment_applies as app','ass.id','=','app.assessment_id')
                                ->where([
                                    'ass.applies_to' =>  'class',
                                    'app.type'       =>  'class',
                                    'app.type_id'    =>  $request->clas,
                                ])
                                ->select('*')
                                ->get()
                                ->toArray();
        //dd($allAssessments);

        //section
        $sectionAssessments  =  DB::table('assessments as ass')
            ->join('assessment_applies as app','ass.id','=','app.assessment_id')
            ->where([
                'ass.applies_to' =>  'section',
                'app.type'       =>  'section',
                'app.type_id'    =>  $request->section,
            ])
            ->select('*')
            ->get()
            ->toArray();


        //subject
        $allClassSubjects  =  DB::table('subjects as sub')
            ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
            ->where([
                ['clsSub.class_id','=',$request->clas],
                ['sub.status','=','active'],
                ['sub.deleted_at','=',null],
                ['clsSub.status','=','active'],
                ['clsSub.deleted_at','=',null],
            ])
            ->select('sub.id as id','sub.name')
            ->orderBy('sub.name','ASC')
            ->get();

        //$subjectsAssessments = [];
        $netAssessment  =  array_merge($allAssessments,$classAssessments,$sectionAssessments);
        foreach ($allClassSubjects as $singleSubject){
            $subjectAssessments  =  DB::table('assessments as ass')
                ->join('assessment_applies as app','ass.id','=','app.assessment_id')
                ->where([
                    'ass.applies_to' =>  'subject',
                    'app.type'       =>  'subject',
                    'app.type_id'    =>  $singleSubject->id,
                ])
                ->select('*')
                ->get();

            if ((!$subjectAssessments->isEmpty())){
                //$subjectsAssessments[] =  $subjectAssessments->toArray();
                $netAssessment  = array_merge($netAssessment,$subjectAssessments->toArray());
            }
        }

        $allGradePeriod  =  GradePeriod::where('status','=','active')->select('id','name')->get();
        //dd($allGradePeriod);

        $allClass    =  Clas::where('status','active')->orderBy('name','ASC')->get();
        $allSection  =  Section::where('status','active')->get();
        $allClassSections   =   Section::where('classid',$request->clas)->get();

    /*    return view('examination.exam-assessment',[
            'netAssessment'  =>  $netAssessment,
            'allClasses'       =>  $allClass,
            'allClassSections'          =>  $allClassSections,
            'allSection'     =>  $allSection,
            'show'           =>  1,
            'clas'           =>  $request->clas,
            'section'        =>  $request->section,
            'allGradePeriod'      =>  $allGradePeriod,

        ]); */
        return view('examination.exam-assessment_new',[
            'netAssessment'  =>  $netAssessment,
            'allClasses'       =>  $allClass,
            'allClassSections'          =>  $allClassSections,
            'allSection'     =>  $allSection,
            'show'           =>  1,
            'clas'           =>  $request->clas,
            'section'        =>  $request->section,
            'allGradePeriod'      =>  $allGradePeriod,

        ]);
    }

    public function examAssessment(Request $request){
        //$allExamination =   Examination::where('status','active')->get();
        //$allDept        =   Department::orderBy('name', 'asc')->get();
        //$allClasses     =   Clas::orderBy('name', 'asc')->get();
        $allClasses     =   MyHelper::academic("classes",$this->currentSessionId);

        /*$allCourses  =  AcademicCourse::where([
            ['status','=','active'],
        ])*/
        $allCourses  =  MyHelper::academic("courses",$this->currentSessionId);

      /*  return view('examination.exam-assessment',[
            //'allDept'         =>  $allDept,
            'allClasses'      =>  $allClasses,
            //'allExamination'  =>  $allExamination,
            'show'            =>  0,
            'allCourses'      =>  $allCourses,
        ]); */
        return view('examination.exam-assessment_new',[
            //'allDept'         =>  $allDept,
            'allClasses'      =>  $allClasses,
            //'allExamination'  =>  $allExamination,
            'show'            =>  0,
            'allCourses'      =>  $allCourses,
        ]);
    }

    public function saveNewSeatPlan(Request $request){
        //print_r($request->all());
        if (ExamSeatPlan::where([
                    'student_id'        =>  $request->studentID,
                    'exam_schedule_id'  =>  $request->examScheduleID,
                    'room_id'           =>  $request->roomID,
        ])->exists()){
              return response()->json([
                   'status'    =>  'fail'
              ]);
        }
        elseif (
        ExamSeatPlan::where([
            'student_id'        =>  $request->studentID,
            'exam_schedule_id'  =>  $request->examScheduleID,
        ])->exists()
        ){
            $checkIfExist  =   ExamSeatPlan::where([
                'student_id'        =>  $request->studentID,
                'exam_schedule_id'  =>  $request->examScheduleID,
            ])->first();
            $checkIfExist->room_id  =   $request->roomID;
            if ($checkIfExist->update()){
                return response()->json([
                    'status'    =>  'success'
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'fail'
                ]);
            }
        }
        else{
            $newExamSeatPlan   =    new ExamSeatPlan;
            $newExamSeatPlan->student_id        =   $request->studentID;
            $newExamSeatPlan->exam_schedule_id  =   $request->examScheduleID;
            $newExamSeatPlan->room_id           =   $request->roomID;
            if ($newExamSeatPlan->save()){
                return response()->json([
                    'status'    =>  'success'
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'fail'
                ]);
            }
        }
    }

    public function updateExamSchedule(Request $request){
        //dd($request->all());
        $request->validate([
            'editExam'             =>  'required',
            'clas2'                =>  'required',
            'section2'             =>  'required',
            'subject2'             =>  'required',
            'edit_exam_date'       =>  'required|date',
            'edit_exam_start_time' =>  'required',
            'edit_exam_end_time'   =>  'required|after:edit_exam_start_time',
            'edit_exam_room'       =>  'required',
        ]);

        $retrieveExamSchedule   =   ExamSchedule::findOrFail($request->esID);
        $retrieveExamSchedule->exam_id          =$request->editExam;
        $retrieveExamSchedule->subject_id       =$request->subject2;
        $retrieveExamSchedule->exam_date        =$request->edit_exam_date;
        $retrieveExamSchedule->exam_start_time  =$request->edit_exam_start_time;
        $retrieveExamSchedule->exam_end_time    =$request->edit_exam_end_time;
        $retrieveExamSchedule->room_id          =$request->edit_exam_room;
        if ($retrieveExamSchedule->update()){
            return redirect()->back()->with('success','Exam Schedule Updated Successfully');
        }
        else{
            return redirect()->back()->with('error','Error in Updating Exam Schedule');
        }
    }

    public function retrieveExamScheduleDetails(Request $request){
        $retrieveExamSchedule   =   ExamSchedule::findOrFail($request->examScheduleID);

        $retrieveExamDetail =   Examination::findOrFail($retrieveExamSchedule->exam_id);

        return response()->json([
                    'status'                =>  'success',
                    'retrieveExamSchedule'  =>  $retrieveExamSchedule,
                    'retrieveExamDetail'    =>  $retrieveExamDetail,
        ]);
    }

    public function deleteExamSchedule(Request $request){
        //print_r($request->all());
        if (ExamSchedule::findOrFail($request->examScheduleID)->delete()){
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function retrieveAllExamSchedule(Request $request){
        //dd($request->all());
        $studentExamSeatAllocation   =   DB::table('admitted_students as ads')
                                    ->join('exam_seat_plans as esp','esp.student_id','ads.id')
                                    ->where('ads.section_id',$request->section)
                                    ->select('*')
                                    ->get();
        //dd($studentExamSeatAllocation);
        $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                            ->where('dg.group_type_id',$studentGroupTypeID->id)
                            ->where('df.field_id','student_first_name')
                            ->select('df.id')
                            ->first();

        $studentFirstName   =   DB::table('admitted_students as ads')
                            ->join('student_inserts as si','ads.id','si.student_id')
                            ->where('dynamic_field_id',$studentFirstNameDFid->id)
                            ->where('ads.section_id',$request->section)
                            ->select('si.student_id','si.value')
                            ->get();

        $studentLastNameDFid    =   DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                            ->where('dg.group_type_id',$studentGroupTypeID->id)
                            ->where('df.field_id','student_last_name')
                            ->select('df.id')
                            ->first();

        $studentLastName    =   DB::table('admitted_students as ads')
                            ->join('student_inserts as si','ads.id','si.student_id')
                            ->where('dynamic_field_id',$studentLastNameDFid->id)
                            ->where('ads.section_id',$request->section)
                            ->select('si.student_id','si.value')
                            ->get();

        $allSchoolRoom  =   DB::table('school_rooms as sr')
                            ->join('school_floors as sf','sf.id','sr.floor_id')
                            ->join('blocks as b','b.id','sf.block_id')
                            ->select('sr.id as srID','sr.room_number as srn','b.block_name as bname','sf.floor_number as sfn')
                            ->get();

        $allSectionSubjects = Subject::where([
                        'status'    =>  'active',
                        'sectionid' =>  $request->section
        ])->orderBy('name','ASC')
            ->get();

        //dd('ee');

        $retrieveSectionID         =   Section::findOrFail($request->section);
        $allClassSections          =   Section::where([
                'status'  =>  'active',
                'classid' =>  $retrieveSectionID->classid
        ])
            ->orderBy('name','ASC')
            ->get();

        /*$retrieveClassID   =    Clas::findOrFail($retrieveSectionID->classid);
        if ($retrieveClassID->departmentid == null) {
            $allDepartmentClasses = Clas::where([
                'status'        =>      'active',
                'departmentid'  =>      null
            ])
                ->orderBy('name', 'ASC')
                ->get();
        } else {
            $allDepartmentClasses       =       Clas::where([
                'status'        => 'active',
                'departmentid'  => $retrieveClassID->departmentid
            ])
                ->orderBy('name', 'ASC')
                ->get();
        }*/
        //dd($allDepartmentClasses);

        $allExamination =   Examination::where('status','active')->get();
        $allDept        =   Department::orderBy('name', 'asc')->get();
        //$allClasses     =   Clas::orderBy('name', 'asc')->get();
        $allClass       =   Clas::where('status','active')->orderBy('name','ASC')->get();
        $retrieveAllExamSchedule    =   DB::table('exam_schedules as es')
                                        ->join('examinations as e','e.id','es.exam_id')
                                        ->join('subjects as s','s.id','es.subject_id')
                                        ->join('sections as se','se.id','s.sectionid')
                                        ->join('classes as c','c.id','se.classid')
                                        ->leftjoin('departments as d','d.id','c.departmentid')
                                        ->where('se.id',$request->section)
                                        //->get();
                                        ->get(['se.id as seID','es.id as esID','e.exam_name as exam_name','c.name as class_name','se.name as section_name','s.name as subject_name','es.exam_date as exam_date','es.exam_start_time as exam_start_time','es.exam_end_time as exam_end_time','es.room_id as exam_room']);
        //dd($retrieveAllExamSchedule);

        return view('examination.exam-schedule',[
                    'allDept'                       =>  $allDept,
                    //'allClasses'                    =>  $allClasses,
                    'allClasses'                    =>  $allClass,
                    'clas'                          =>  $request->clas,
                    'section'                       =>  $request->section,
                    'allExamination'                =>  $allExamination,
                    //'retrieveClassID'               =>  $retrieveClassID,
                    'allClassSections'              =>  $allClassSections,
                    'retrieveSubjectSectionID'      =>  $request->section,
                    'allSectionSubjects'            =>  $allSectionSubjects,
                    //'subjectName'                 =>  $retrieveSubjectSectionID->name,
                    'subID'                         =>  $request->subject,
                    'retrieveAllExamSchedule'       =>  $retrieveAllExamSchedule,
                    'show'                          =>  1,
                    'studentFirstName'              =>  $studentFirstName,
                    'studentLastName'               =>  $studentLastName,
                    'allSchoolRoom'                 =>  $allSchoolRoom,
                    'studentExamSeatAllocation'     =>  $studentExamSeatAllocation,

        ]);
    }

    public function saveNewExamSchedule(Request $request){
        //dd($request->all());
        $request->validate([
                    'exam'            =>  'required',
                    'clas'            =>  'required',
                    'section'         =>  'required',
                    'subject'         =>  'required',
                    'exam_date'       =>  'required|date',
                    'exam_start_time' =>  'required|date_format:H:i',
                    'exam_end_time'   =>  'required|date_format:H:i|after:exam_start_time',
                    'exam_room'       =>  'required',
        ]);

        $newExamSchedule    =   new ExamSchedule;
        $newExamSchedule->exam_id           =   $request->exam;
        $newExamSchedule->subject_id        =   $request->subject;
        $newExamSchedule->exam_date         =   $request->exam_date;
        $newExamSchedule->exam_start_time   =   $request->exam_start_time;
        $newExamSchedule->exam_end_time     =   $request->exam_end_time;
        $newExamSchedule->room_id           =   $request->exam_room;
        if ($newExamSchedule->save()){
            return redirect()->back()->with(['success'  =>  'Exam Schedule Created Successfully']);
        }
        else{
            return redirect()->back()->with(['error'  =>  'Error in Creating Exam Schedule']);
        }
    }

    public function examSchedule(){
        $allExamination =   Examination::where('status','active')->get();
        $allDept        =   Department::orderBy('name', 'asc')->get();
        $allClasses     =   Clas::orderBy('name', 'asc')->get();

        $allCourses  =  AcademicCourse::where([
            ['status','=','active'],
        ])
            ->orderBy('name','ASC')
            ->get(['id','name']);

        return view('examination.exam-schedule',[
                'allDept'         =>  $allDept,
                'allClasses'      =>  $allClasses,
                'allExamination'  =>  $allExamination,
                'show'            =>  0,
                'allCourses'      =>  $allCourses,
        ]);
    }

    public function updateExam(Request $request){
        //dd($request->all());
        $request->validate([
            'edit_exam_name'       =>  'required',
            'edit_exam_start_date' =>  'required|date',
            'edit_exam_end_date'   =>  'required|date|after:exam_start_date',
        ]);

        $retrieveExam   =   Examination::findOrFail($request->examID);
        if ($retrieveExam){
            $retrieveExam->exam_name        =   $request->edit_exam_name;
            $retrieveExam->start_date       =   $request->edit_exam_start_date;
            $retrieveExam->end_date         =   $request->edit_exam_end_date;
            $retrieveExam->description      =   $request->edit_exam_description;
            if ($retrieveExam->update()){
                return redirect()->back()->with([
                    'success'  =>  'Exam Successfully Updated.'
                ]);
            }
            else{
                return redirect()->back([
                    'error'    =>  'Error in Updating examination.'
                ]);
            }
        }
        else{
            return redirect()->back([
                'error'    =>  'Error in Updating examination.'
            ]);
        }
    }

    public function deleteExam(Request $request){
        //print_r($request->all());
        if (Examination::findOrFail($request->examID)->delete()){
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function saveNewExam(Request $request){
        //dd($request->all());
        $request->validate([
                'exam_name'       =>  'required',
                'exam_start_date' =>  'required|date',
                'exam_end_date'   =>  'required|date|after:exam_start_date',
        ]);

        $saveNewExam    =   new Examination;
        $saveNewExam->exam_name     =   $request->exam_name;
        $saveNewExam->start_date    =   $request->exam_start_date;
        $saveNewExam->end_date      =   $request->exam_end_date;
        $saveNewExam->description   =   $request->exam_description;
        if ($saveNewExam->save()){
            return redirect()->back()->with([
                    'success'  =>  'Exam Successfully Created.'
            ]);
        }
        else{
            return redirect()->back([
                    'error'    =>  'Error in creating examination.'
            ]);
        }
    }

    public function exam(){
        $allExamination =   Examination::where([
            'status'    =>   'active'
        ])->orderBy('start_date','DESC')
            ->get();
        return view('examination.exam',[
            'allExamination'    =>  $allExamination
        ]);
    }

    public function getExamPlanDetails(Request $request){
        $exam_plan_id   =   Hashids::decode($request->exam_plan_id)[0];
        $exam_plan  =   ExamPlan::findOrFail($exam_plan_id,['name','exam_from','exam_till']);
        $exam_plan_grade_period =   GradeSetup::join('grade_periods as gp','grade_setups.id','=','gp.gr_setup_id')
                                    ->join('exam_plan_grade_periods as epgp','gp.id','=','epgp.grade_period_id')
                                    ->where([
                                        'epgp.exam_plan_id' =>  $exam_plan_id,
                                        'epgp.status'   =>  1,
                                        'gp.status'  =>  'active',
                                        'grade_setups.status'  =>  'active',
                                        'gp.deleted_at'  =>  null,
                                        'grade_setups.deleted_at'  =>  null,
                                        'epgp.deleted_at'  =>  null,
                                    ])->get(['gp.name as gp_name','grade_setups.name as gsu_name']);

        $start = Carbon::createFromFormat('Y-m-d', $exam_plan->exam_from);
        $end = Carbon::createFromFormat('Y-m-d', $exam_plan->exam_till);

        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->copy()->format('d-m-Y');
            $start->addDay();
        }
        return response()->json([
            'status'    =>  'success',
            'exam_plan' =>  $exam_plan,
            'exam_plan_grade_period'    =>  $exam_plan_grade_period,
            'dates'     =>  $dates
        ]);
    }

    public function getExamPlanSessionDetails(Request $request){
        $exam_session_id   =   Hashids::decode($request->exam_session_id)[0];
//        dd($exam_session_id);
        $exam_session  =   ExamPlan::join('exam_plan_sessions as eps','exam_plans.id','=','eps.exam_plan_id')
                                ->where([
                                    'eps.id'    =>  $exam_session_id,
                                    'exam_plans.status' =>  'active',
                                    'eps.status' =>  'active',
                                    'exam_plans.deleted_at' =>  null,
                                    'eps.deleted_at' =>  null,
                                ])
                                ->first(['exam_plans.name as ep_name','session_name','sess_from','sess_till']);
        $dates  =   ExamPlanSessionDates::where([
                        'exam_plan_sess_id' =>  $exam_session_id,
                        'status'            =>  1
                    ])
                        ->get(['session_date']);
        return response()->json([
            'status'    =>  'success',
            'exam_session' =>  $exam_session,
            'dates'     =>  $dates
        ]);
    }

    public function retrieveSectionSubjectAssessments(Request $request){
//        dd($request->all());
        $section_time_set   =   SectionTimeSet::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'section_id'        =>  $request->section_id
        ])->first();
        $acc_cls_sub_link = AcademicLinkSubjectClass::where([
            'acc_session_id'    => $this->currentSessionId,
            'class_id'          => $request->class_id,
            'subject_id'        => $request->subject_id,
        ])->first();
        $linked_assessments = DB::table('assessment_category as cat')
            ->join('assessments as ass','ass.assessment_category_id','=','cat.id')
            ->join('assessment_class_subject_links as ass_link','ass.id','=','ass_link.assessment_id')
            ->where([
                'cat.acc_session_id'  =>  $this->currentSessionId,
                'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
                'ass_link.section_id' => $request->section_id,
                'cat.status'  =>  "active",
                'ass.status'  =>  "active",
                'ass_link.status'  =>  "active",
                'ass.deleted_at'  =>  null,
                'cat.deleted_at'  =>  null,
                'ass_link.deleted_at'  =>  null,
                'ass_link.gr_period_id'  =>  $request->grade_period_id,
                'cat.gr_setup_id'       =>  $section_time_set->gr_setup_id,
                'ass.exam_type' =>  "sitting"
            ])
            ->select('cat.id as cat_id','cat.name as cat_name','ass.name as ass_name','ass.id as ass_id','ass_link.weight','ass_link.id as ass_link_id')
            ->orderBy('ass.name',"ASC")
            ->get();

//        dd($linked_assessments);

        return response()->json([
            'status'    =>  "success",
            'data'      =>  [
                'linked_assessments'    =>  $linked_assessments
            ]
        ]);


    }

    public function retrieveSectionDetailsExamPlan(Request $request){
        $exam_plan_grade_periods    =   ExamPlanGradePeriod::where([
            'exam_plan_id'  =>  $request->exam_plan_id
        ])->get(['grade_period_id'])->toArray();

        $gr_set_up  =   SectionTimeSet::where([
            'section_id'    =>  $request->section_id,
            'acc_session_id'    =>  $this->currentSessionId
        ])->first(['gr_setup_id']);
        if($gr_set_up->gr_setup_id<>null){
            $section_grade_periods  =   GradePeriod::where([
                'gr_setup_id'   =>  $gr_set_up->gr_setup_id
            ])
                ->whereIn('id',$exam_plan_grade_periods)
                ->get(['id','name'])->toArray();
//            dd($exam_plan_grade_periods,$section_grade_periods);
            return response()->json([
                'status'    =>  "success",
                'data'      =>  [
                    'section_grade_periods' =>  $section_grade_periods
                ]
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'   =>  'Please assign Grade Setup for this section'
            ]);
        }
//        dd($exam_plan_grade_periods);
    }

    public function saveExamPlanSection(Request $request){
//        dd($request->all());
        $validator  =   \Validator::make($request->all(), [
            'exam_plan_id' =>  "required",
            'session_id' =>  "required",
            'section_id' =>  "required",
            'assessment_id' =>  "required",
            'schedule_date' =>  "required",
            'subject_id' =>  "required",
            'room_no_id' =>  "required",
        ]);
        if ($validator->fails()){
            return response()->json([
                'status'    =>  'errors',
                'errors'    =>  $validator->errors()->all()
            ]);
        }
        else {
            $assessment_id = $request->assessment_id;
            $room_no_ids = $request->room_no_ids;
            $grade_period_id = $request->grade_period_id;
            $subject_id = $request->subject_id;
            $section_id = $request->section_id;
            $session_id = $request->session_id;
            $exam_plan_id = $request->exam_plan_id;
            $schedule_date = $request->schedule_date;

            if (ExamPlanSection::where([
                'exam_plans_id' => $exam_plan_id,
                'assessment_id' => $assessment_id,
                'section_id' => $section_id,
                'subject_id' => $subject_id
            ])->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Assessment Already Allocated for this section',
                ]);
            }

            //check rooms already assigned
//            foreach ($room_no_ids as $checkRoom) {
                /*$checkRoomExist = DB::table('exam_plan_sections as eps')
                    ->join('exam_plan_room_allocations as epra', 'eps.id', '=', 'epra.exam_plan_section_id')
                    ->where([
                        ['eps.exam_plans_id', '=', $exam_plan_id],
                        ['eps.exam_date', '=', Carbon::parse($schedule_date)->format('Y-m-d')],
                        ['epra.room_id', '=', $request->room_no_id],
                        ['eps.deleted_at', '=', null],
                        ['epra.deleted_at', '=', null],
                    ])
                    ->count();
                if ($checkRoomExist > 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Room Already Allocated',
                    ]);
                }*/
//            }

            DB::beginTransaction();
            try {

                // save exam plan section
                $newExamPlanSection = new ExamPlanSection;
                $newExamPlanSection->exam_plans_id = $exam_plan_id;
                $newExamPlanSection->exam_plans_session_id = $session_id;
                $newExamPlanSection->section_id = $section_id;
                $newExamPlanSection->assessment_id = $assessment_id;
                $newExamPlanSection->exam_date = Carbon::parse($schedule_date)->format('Y-m-d');
                $newExamPlanSection->group = null;
                $newExamPlanSection->subject_id = $subject_id;
                $newExamPlanSection->save();

                // save exam plan allocation
//                foreach ($room_no_ids as $kroom => $sinRoom) {
                    $assessmentRoom = new ExamPlanRoomAllocation;
                    $assessmentRoom->exam_plan_section_id = $newExamPlanSection->id;
                    $assessmentRoom->room_id = $request->room_no_id;
                    $assessmentRoom->qty = 0;
                    $assessmentRoom->save();
//                }
                DB::commit();
                //dd('success');
                return response()->json([
                    'status' => 'success'
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                //dd('Something went wrong');
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ]);
            }
        }
    }

    public function examPlanSessionDetails($eId,$sId){
//        dd($eId,$sId);
        $exam_rooms =   ExamPlanSection::join('exam_plan_room_allocations as epra','exam_plan_sections.id','=','epra.exam_plan_section_id')
                        ->where([
                            'exam_plan_sections.exam_plans_id'  =>  $eId,
                            'exam_plan_sections.exam_plans_session_id' =>  $sId,
                            'exam_plan_sections.status' =>  "active",
                            'exam_plan_sections.deleted_at' =>  null,
                            'epra.status' =>  "active",
                            'epra.deleted_at' =>  null,
                        ])
                        ->distinct('epra.room_id')
                        ->get(['epra.room_id']);
//        dd($exam_rooms);
        foreach ($exam_rooms as $key_room=>$room){
            $exams  =   [];
            $all_exam_plan_section  =   ExamPlanSection::join('exam_plan_room_allocations as epra','exam_plan_sections.id','=','epra.exam_plan_section_id')
                ->where([
                    'exam_plan_sections.exam_plans_id'  =>  $eId,
                    'exam_plan_sections.exam_plans_session_id' =>  $sId,
                    'exam_plan_sections.status' =>  "active",
                    'exam_plan_sections.deleted_at' =>  null,
                    'epra.status' =>  "active",
                    'epra.deleted_at' =>  null,
                    'epra.room_id'  =>  $room->room_id
                ])
                ->get();
            foreach ($all_exam_plan_section as $single){
//                dd($single);
                $cls_sec    =   Clas::join('sections as sec','classes.id','=','sec.classId')
                    ->where([
                        'classes.status'    =>  "active",
                        'sec.status'         =>  "active",
                        'classes.deleted_at'    =>  null,
                        'sec.deleted_at'    =>  null,
                        'sec.id'    =>  $single->section_id
                    ])
                    ->first(['classes.name as clsName','classes.code as clsCode','sec.name as secName','sec.code as secCode']);
                $data['class_section']  =   $cls_sec;
                if ($single->subject_id<>null) {
                    $data['subject'] = Subject::findOrFail($single->subject_id, ['name'])->name;
                }
                else{
                    $data['subject'] = "";
                }
                $data['assessment']  =   Assessment::findOrFail($single->assessment_id,['name']);
                $data['room_sec_stds']  =   $single->qty;
                $exams[]    =   (object)$data;
            }
            $exam_rooms[$key_room]->exams  =   $exams;
            $exam_rooms[$key_room]->teacher  =   (object)['name'=>'demo','unique_id'=>'1111'];
            $exam_rooms[$key_room]->room_details  =   SchoolRoom::findOrFail($room->room_id,['room_number']);
            $exam_rooms[$key_room]->room_capacity  =   RoomBench::where([
                                                        'school_room_id'=>$room->room_id,
                                                        'status'    =>  'active'
                                                    ])->get(['bench_no','class_capacity','exam_capacity']);
//            dd($all_exam_plan_section);
        }
//        dd($exam_rooms);


        /*$exam_schedule  =   ExamPlanSection::where([
            'exam_plans_id'  =>  $eId,
            'exam_plans_session_id' =>  $sId
        ])->get(['id','exam_plans_id','exam_plans_session_id','section_id','subject_id','assessment_id','exam_date']);
        foreach ($exam_schedule as $key=>$schedule){
            $data   =   [];
            $cls_sec    =   Clas::join('sections as sec','classes.id','=','sec.classId')
                ->where([
                    'classes.status'    =>  "active",
                    'sec.status'         =>  "active",
                    'classes.deleted_at'    =>  null,
                    'sec.deleted_at'    =>  null,
                    'sec.id'    =>  $schedule->section_id
                ])
                ->first(['classes.name as clsName','classes.code as clsCode','sec.name as secName','sec.code as secCode']);
            $data['class_section']  =   $cls_sec;
            if ($schedule->subject_id<>null) {
                $data['subject'] = Subject::findOrFail($schedule->subject_id, ['name'])->name;
            }
            else{
                $data['subject'] = "";
            }
            $data['assessment']  =   Assessment::findOrFail($schedule->assessment_id,['name']);

            $rooms  =   SchoolRoom::join('exam_plan_room_allocations as epra','school_rooms.id','=','epra.room_id')
                ->where([
                    'school_rooms.status'   =>  "active",
                    'epra.status'   =>  "active",
                    'school_rooms.deleted_at'   =>  null,
                    'epra.deleted_at'   =>  null,
                    'epra.exam_plan_section_id'   =>  $schedule->id,
                ])->get(['school_rooms.room_number','epra.qty']);
            $data['rooms']  =  $rooms;
            $exam_schedule[$key]->data =   (object)$data;
        }*/
//        dd($exam_schedule);

        return view('examination.exam-schedule-plan-session',[
//            'exam_schedule' => $exam_schedule
            'exam_rooms'    =>  $exam_rooms,
            'eId'   =>  $eId,
            'sId'   =>  $sId
        ]);
    }

    public function retrieveExamRoomDetails(Request $request){
//        dd($request->all());
        $school_room_details    =   RoomBench::where([
                                'school_room_id'    =>  $request->exam_room_id
                            ])->get(['bench_no','exam_capacity','class_capacity']);
        $subjects    =   ExamPlanSection::join('exam_plan_room_allocations as epra','exam_plan_sections.id','=','epra.exam_plan_section_id')
                            ->where([
                                'exam_plan_sections.exam_plans_id'          =>  $request->exam_plan_id,
                                'exam_plan_sections.exam_plans_session_id'  =>  $request->exam_session_id,
                                'exam_plan_sections.status'                 =>  'active',
                                'exam_plan_sections.deleted_at'             =>  null,
                                'epra.room_id'                              =>  $request->exam_room_id,
                                'epra.status'                               =>  "active",
                                'epra.deleted_at'                           =>  null,
                            ])
                            ->get(['section_id','subject_id','assessment_id']);
//        dd($subjects);
        $allStudents   =   [];
        foreach ($subjects as $sub){
            $abiSubject =   Subject::findOrFail($sub->subject_id,['subject_type']);
            $type   =   $abiSubject->subject_type;
            if ($type==="Core"){
//                dd('aa');
                $students   =   MyHelper::allUsers('students',$this->currentSessionId,null,$sub->section_id);
//                dd($allStudents,$students['details']);
                $allStudents    =   array_merge($allStudents,$students['details']);
            }
            elseif ($type==="Elective" || $type==="MIL"){

            }
            else{
                //other
            }
        }
//        dd($allStudents);
//        dd($school_room_details);
        return response()->json([
            'status'    =>  'success',
            'data'      =>  [
                'school_room_details'   =>  $school_room_details,
                'allStudents'           =>  $allStudents
            ]
        ]);
    }

    public function retrieveExamDate(Request $request){
        $exam_details   =   ExamPlan::findOrFail($request->exam_id,['exam_from','exam_till']);
        //dd($exam_details);
        $startDate = Carbon::createFromFormat('Y-m-d', $exam_details->exam_from);
        $endDate = Carbon::createFromFormat('Y-m-d', $exam_details->exam_till);
        $myDates = CarbonPeriod::create($startDate, $endDate);
//        dd($myDates->toArray());
        $myArray    =   $myDates->toArray();
        $abiDates   =   [];
        foreach ($myArray as $sinDate){
            $abiDates[] =   Carbon::parse($sinDate)->format('d-m-Y');
        }
//        dd($abiDates);
        return response()->json([
            'status'    =>  'success',
            'myDates'   =>  $abiDates
        ]);
    }

    public function retrieveExamDateSession(Request $request){
//        dd($request->all());
        $exam_plan_date_session =   ExamPlanSession::join('exam_plan_session_dates as epsd','exam_plan_sessions.id','=','epsd.exam_plan_sess_id')
                                    ->where([
                                        'epsd.session_date' =>  Carbon::parse($request->exam_date),
                                        'exam_plan_sessions.exam_plan_id'   =>  $request->exam_id,
                                        'exam_plan_sessions.deleted_at'   =>  null,
                                        'exam_plan_sessions.deleted_at'   =>  null,
                                    ])->get(['exam_plan_sessions.id','exam_plan_sessions.session_name']);
//        dd($exam_plan_date_session);
        return response()->json([
            'status'    =>  'success',
            'mySessions'    =>  $exam_plan_date_session
        ]);
    }

    public function saveExamPlanSessionDateRoom(Request $request){
//        dd($request->all());
        $request->validate([
            'exam_date' =>  'required',
            'exam_plan_session_id'  =>  'required'
        ]);
        DB::beginTransaction();
        try {
            $exam_plan_session_id =   Hashids::decode($request->exam_plan_session_id)[0];
//        dd($exam_plan_session_id);
            foreach ($request->exam_date as $sinDate=>$myDate){
                foreach ($myDate as $rooms){
                    //dd($rooms);
                    $check_session_date =   ExamPlanSessionDates::where([
                        'exam_plan_sess_id' =>  $exam_plan_session_id,
                        'session_date'      =>  $sinDate
                    ])->first();
                    if ($check_session_date){
                        if (!ExamPlanSessionDateRoom::where([
                            'ex_pl_sess_date_id'    =>  $check_session_date->id,
                            'room_id'       =>  $rooms
                        ])->exists()) {
                            $exam_plan_session_date_room = new ExamPlanSessionDateRoom();
                            $exam_plan_session_date_room->ex_pl_sess_date_id = $check_session_date->id;
                            $exam_plan_session_date_room->room_id = $rooms;
                            $exam_plan_session_date_room->save();
                        }
                    }
                }
            }
            DB::commit();
            return redirect()->back()->with('success',"Exam Session Date Room Allocated successfully");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }

    }

    public function seatPlanDetails(Request $request){
        $ex_pl_sess_date_room_id    =   $request->ex_pl_sess_date_room_id;
//        dd($ex_pl_sess_date_room_id);
        $ex_pl_sess_date_room   =   ExamPlanSessionDateRoom::findOrFail($ex_pl_sess_date_room_id,['ex_pl_sess_date_id','room_id']);
        $ex_pl_sess_date    =   ExamPlanSessionDates::findOrFail($ex_pl_sess_date_room->ex_pl_sess_date_id,['exam_plan_sess_id','session_date']);
        $ex_plan_session    =   ExamPlanSession::findOrFail($ex_pl_sess_date->exam_plan_sess_id,['exam_plan_id','id']);
        $ex_plan_section    =   ExamPlanSection::where([
            'exam_plans_id' =>  $ex_plan_session->exam_plan_id,
            'exam_plans_session_id' =>  $ex_plan_session->id,
        ])->get(['section_id','subject_id','assessment_id','exam_date']);
        //dd($ex_plan_section);
        $room_capacity   =   RoomBench::where([
            'school_room_id'    =>  $ex_pl_sess_date_room->room_id
        ])->sum(DB::raw('bench_no * exam_capacity'));
//        dd($room_capacity);
        $students   =   collect();
//        dd($ex_plan_section);
        $sstudents  =   [];

        /*$original = array( 'a', 'b', 'c', 'd', 'e' );
        $inserted = array( 'x' ); // not necessarily an array, see manual quote

        array_splice( $original, 3, 0, $inserted ); // splice in at position 3
// $original is now a b c x d e
            dd($original);*/

        foreach ($ex_plan_section as $kk=>$section) {
            $assessment =   Assessment::findOrFail($section->assessment_id,['name']);
            $retrieve   =   (integer)(floor($room_capacity/$ex_plan_section->count()));
//            $retrieve   =   (integer)(floor($room_capacity/3));
//            dd($retrieve);
            $subject = Subject::findOrFail($section->subject_id, ['subject_type']);
            /*if ($subject->subject_type == "Core") {*/
                $section_students   =   AdmittedStudent::where([
                    'section_id'    =>  $section->section_id
                ])->limit($retrieve)->get(['id','section_id']);
                $sl=0;
                foreach ($section_students as $key=>$student){
//                    dd($student,$sstudents);
                    $section_students[$key]->assessment =   $assessment->name;
                    $aa =   array([
                        'id'    =>  $section_students[$key]->id,
                        'assessment'    =>  $assessment->name,
                    ]);
                    if ($kk==0) {
                        array_push($sstudents,[
                            'id'    =>  $section_students[$key]->id,
                            'assessment'    =>  $assessment->name,
                        ]);
                    }
                    else{
                        array_splice($sstudents,$sl++, 0, $aa);
                        /*if ($key==1)
                        dd($sstudents);*/
                    }
                    $sl++;
                    //dd($sstudents,$aa);
                }
                $students   =    $students->merge($section_students) ;
//                dd($sstudents);
            /*} else {


            }*/
        }
//        dd($students,$sstudents);



        /*$random =   collect([]);
        $last   =   null;
        foreach ($students as $std){
            if ($last==null){
                $random[]    =   (object)$std;
            }
            else{
                if (($last!==$std->assessment)){
                    $random[]    =   (object)$std;
                }
            }
            $last    =   $std->assessment;
        }
        dd($students,$random);*/

//        dd($ex_plan_section);
//        dd($ex_pl_sess_date_room_id,$ex_plan_session->exam_plan_id,$ex_pl_sess_date->session_date,$ex_plan_session->id);
//        dd($ex_pl_sess_date_room->room_id);

        $room_column   =   RoomBench::where([
            'school_room_id'    =>  $ex_pl_sess_date_room->room_id
        ])->get(['bench_no','exam_capacity']);
//        dd($room_column);

        return view('examination.exam-seat-plan-new',[
            'room_column'   =>  $room_column,
            'students'      =>  $students,
            'sstudents'     =>  $sstudents,
            'ex_pl_sess_date_room_id'   =>  $ex_pl_sess_date_room_id
        ]);
    }

    public function printSeatPlan(Request $request){
        $ex_pl_sess_date_room_id    =   $request->ex_pl_sess_date_room_id;
//        dd($ex_pl_sess_date_room_id);
        $ex_pl_sess_date_room   =   ExamPlanSessionDateRoom::findOrFail($ex_pl_sess_date_room_id,['ex_pl_sess_date_id','room_id']);
        $ex_pl_sess_date    =   ExamPlanSessionDates::findOrFail($ex_pl_sess_date_room->ex_pl_sess_date_id,['exam_plan_sess_id','session_date']);
        $ex_plan_session    =   ExamPlanSession::findOrFail($ex_pl_sess_date->exam_plan_sess_id,['exam_plan_id','id']);
        $ex_plan_section    =   ExamPlanSection::where([
            'exam_plans_id' =>  $ex_plan_session->exam_plan_id,
            'exam_plans_session_id' =>  $ex_plan_session->id,
        ])->get(['section_id','subject_id','assessment_id','exam_date']);
        //dd($ex_plan_section);
        $room_capacity   =   RoomBench::where([
            'school_room_id'    =>  $ex_pl_sess_date_room->room_id
        ])->sum(DB::raw('bench_no * exam_capacity'));
//        dd($room_capacity);
        $students   =   collect();
//        dd($ex_plan_section);
        $sstudents  =   [];

        /*$original = array( 'a', 'b', 'c', 'd', 'e' );
        $inserted = array( 'x' ); // not necessarily an array, see manual quote

        array_splice( $original, 3, 0, $inserted ); // splice in at position 3
// $original is now a b c x d e
            dd($original);*/

        foreach ($ex_plan_section as $kk=>$section) {
            $assessment =   Assessment::findOrFail($section->assessment_id,['name']);
            $retrieve   =   (integer)(floor($room_capacity/$ex_plan_section->count()));
//            $retrieve   =   (integer)(floor($room_capacity/3));
//            dd($retrieve);
            $subject = Subject::findOrFail($section->subject_id, ['subject_type']);
            /*if ($subject->subject_type == "Core") {*/
            $section_students   =   AdmittedStudent::where([
                'section_id'    =>  $section->section_id
            ])->limit($retrieve)->get(['id','section_id']);
            $sl=0;
            foreach ($section_students as $key=>$student){
//                    dd($student,$sstudents);
                $section_students[$key]->assessment =   $assessment->name;
                $aa =   array([
                    'id'    =>  $section_students[$key]->id,
                    'assessment'    =>  $assessment->name,
                ]);
                if ($kk==0) {
                    array_push($sstudents,[
                        'id'    =>  $section_students[$key]->id,
                        'assessment'    =>  $assessment->name,
                    ]);
                }
                else{
                    array_splice($sstudents,$sl++, 0, $aa);
                    /*if ($key==1)
                    dd($sstudents);*/
                }
                $sl++;
                //dd($sstudents,$aa);
            }
            $students   =    $students->merge($section_students) ;
//                dd($sstudents);
            /*} else {


            }*/
        }
//        dd($students,$sstudents);



        /*$random =   collect([]);
        $last   =   null;
        foreach ($students as $std){
            if ($last==null){
                $random[]    =   (object)$std;
            }
            else{
                if (($last!==$std->assessment)){
                    $random[]    =   (object)$std;
                }
            }
            $last    =   $std->assessment;
        }
        dd($students,$random);*/

//        dd($ex_plan_section);
//        dd($ex_pl_sess_date_room_id,$ex_plan_session->exam_plan_id,$ex_pl_sess_date->session_date,$ex_plan_session->id);
//        dd($ex_pl_sess_date_room->room_id);

        $room_column   =   RoomBench::where([
            'school_room_id'    =>  $ex_pl_sess_date_room->room_id
        ])->get(['bench_no','exam_capacity']);
//        dd($room_column);

        return view('examination.exam-seat-plan-print',[
            'room_column'   =>  $room_column,
            'students'      =>  $students,
            'sstudents'     =>  $sstudents,
            'ex_pl_sess_date_room_id'   =>  $ex_pl_sess_date_room_id
        ]);
    }

    public function printSeatPlanAdmit(Request $request){
        $ex_pl_sess_date_room_id    =   $request->ex_pl_sess_date_room_id;
//        dd($ex_pl_sess_date_room_id);
        $ex_pl_sess_date_room   =   ExamPlanSessionDateRoom::findOrFail($ex_pl_sess_date_room_id,['ex_pl_sess_date_id','room_id']);
        $ex_pl_sess_date    =   ExamPlanSessionDates::findOrFail($ex_pl_sess_date_room->ex_pl_sess_date_id,['exam_plan_sess_id','session_date']);
        $ex_plan_session    =   ExamPlanSession::findOrFail($ex_pl_sess_date->exam_plan_sess_id,['exam_plan_id','id']);
        $ex_plan_section    =   ExamPlanSection::where([
            'exam_plans_id' =>  $ex_plan_session->exam_plan_id,
            'exam_plans_session_id' =>  $ex_plan_session->id,
        ])->get(['section_id','subject_id','assessment_id','exam_date']);
        //dd($ex_plan_section);
        $room_capacity   =   RoomBench::where([
            'school_room_id'    =>  $ex_pl_sess_date_room->room_id
        ])->sum(DB::raw('bench_no * exam_capacity'));
//        dd($room_capacity);
        $students   =   collect();
//        dd($ex_plan_section);
        $sstudents  =   [];

        foreach ($ex_plan_section as $kk=>$section) {
            $assessment =   Assessment::findOrFail($section->assessment_id,['name']);
            $retrieve   =   (integer)(floor($room_capacity/$ex_plan_section->count()));
//            $retrieve   =   (integer)(floor($room_capacity/3));
//            dd($retrieve);
            $subject = Subject::findOrFail($section->subject_id, ['subject_type']);
            /*if ($subject->subject_type == "Core") {*/
            $section_students   =   AdmittedStudent::where([
                'section_id'    =>  $section->section_id
            ])->limit($retrieve)->get(['id','section_id']);
            $sl=0;
            foreach ($section_students as $key=>$student){
//                    dd($student,$sstudents);
                $section_students[$key]->assessment =   $assessment->name;
                $aa =   array([
                    'id'    =>  $section_students[$key]->id,
                    'assessment'    =>  $assessment->name,
                ]);
                if ($kk==0) {
                    array_push($sstudents,[
                        'id'    =>  $section_students[$key]->id,
                        'assessment'    =>  $assessment->name,
                    ]);
                }
                else{
                    array_splice($sstudents,$sl++, 0, $aa);
                    /*if ($key==1)
                    dd($sstudents);*/
                }
                $sl++;
                //dd($sstudents,$aa);
            }
            $students   =    $students->merge($section_students) ;
//                dd($sstudents);
            /*} else {


            }*/
        }
//        dd($students,$sstudents);

        $room_column   =   RoomBench::where([
            'school_room_id'    =>  $ex_pl_sess_date_room->room_id
        ])->get(['bench_no','exam_capacity']);
//        dd($room_column);

        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings                =   $sinSet;
        }
        $objSettings    =   (object)$settings;

        return view('examination.exam-seat-plan-print-admit',[
            'room_column'   =>  $room_column,
            'students'      =>  $students,
            'sstudents'     =>  $sstudents,
            'ex_pl_sess_date_room_id'   =>  $ex_pl_sess_date_room_id,
            'objSettings'   =>  $objSettings
        ]);
    }
}

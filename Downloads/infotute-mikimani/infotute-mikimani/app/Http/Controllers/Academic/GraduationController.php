<?php

namespace App\Http\Controllers\Academic;

use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\AssessmentGradings\GradePeriod;
use App\models\Clas;
use App\Http\Controllers\Controller;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use mysql_xdevapi\Session;

class GraduationController extends Controller{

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
            $this->currentSessionId = \Illuminate\Support\Facades\Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            $this->user  =   Auth::id();
            MyHelper::checkOnline($this->user);
            return $next($request);
        });
    }

    public function finalGraduateStudents(Request $request){
        //dd($request->all());
        $request->validate([
            'studentGraduate'  =>  'required'
        ],
            ['studentGraduate.required' => 'Please select atleast one Student to Graduate !']
        );
        DB::beginTransaction();
        try{
            foreach ($request->studentGraduate as $key=>$sinStud){
                $request->validate([
                    $key  =>  'exists:academic_student_sessions,id'
                ]);
                $checkForUpdate =   AcademicStudentSession::findOrFail($key);
                $checkForUpdate->retain =   0;
                $checkForUpdate->graduate =   1;
                $checkForUpdate->comment=   $request->studentComment[$key];
                $checkForUpdate->update();

                //set admitted student table section & sessionid null
                $student    =   AdmittedStudent::findOrFail($checkForUpdate->student_id);
                $student->section_id    =   null;
                $student->session_id    =   null;
                $student->update();
            }
            DB::commit();
            return redirect()->back()->with('success',"Graduation Successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Something went wrong");
        }
    }

    public function retrieveGraduateStudents(Request $request){
        //dd($request->all());
        $request->validate([
            'sess'  =>  'required'
            ],
            ['sess.required' => 'Please select atleast one Class !']
        );
        $sessions       =   [];
        $classDetails   =   [];
        foreach ($request->sess as $sessId=>$sinSess){
            $secIds         =   [];
            //$classDetails   =   [];
            foreach ($sinSess as $k=>$clsId){
                $classDetails[] =   Clas::findOrFail($clsId,['id','name']);
                /*$clsSections    =   Section::where([
                                            ['classId',$clsId],
                                            ['status',"active"],
                                        ])
                                    ->get(['id']);*/
                $clsSections     =   MyHelper::academic('sections',$this->currentSessionId,$clsId);
                $grade_periods   =   GradePeriod::where([
                    ['acc_session_id',$sessId],
                    ['status',"active"]
                ])->get(['id','name','weight']);
                $secIds['session_id']                     =   AcademicSession::findOrFail($sessId,['id'])->id;
                $secIds['session_name']                   =   AcademicSession::findOrFail($sessId,['session_name'])->session_name;
                $secIds['grade_period']                   =   $grade_periods;
                $secIds['grade_period_tot']               =   GradePeriod::where([
                                                                ['acc_session_id',$sessId],
                                                                ['status',"active"]
                                                            ])->sum('weight');
                $secIds['classes'][$clsId]['class_id']    =   (int)$clsId;
                $secIds['classes'][$clsId]['class_name']  =   Clas::findOrFail($clsId,['name'])->name;

                //core subjects
                $classSubjects   =   DB::table('subjects as sub')
                    ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
                    ->where([
                        ['alsc.class_id', '=', $clsId],
                        ['alsc.acc_session_id', '=', $sessId],
                        ['alsc.deleted_at', '=', null],
                        ['sub.deleted_at', '=', null],
                        ['sub.status', '=', "active"]
                    ])
                    ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
                    ->get()
                    ->toArray();

                //all assessments
                $allAssessments = DB::table('assessments as a')
                    ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                    ->where([
                        ['a.overall_count', '=', 1],
                        ['a.applies_to', '=', 'all'],
                        ['a.published', '=', 1],
                        ['a.grade_period_id', '<>', null],
                        ['a.deleted_at', '=', null],
                        ['a.status', '=', "active"],
                        ['ac.acc_session_id', '=', $sessId],
                    ])
                    ->select('*','a.name as assName','a.id as assId')
                    ->get()
                    ->toArray();
                //cls assessments
                $classAssessments = DB::table('classes as cls')
                    ->join('assessment_applies as aa', 'cls.id', 'aa.type_id')
                    ->join('assessments as a', 'a.id', 'aa.assessment_id')
                    ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                    ->where([
                        ['a.overall_count', '=', 1],
                        ['a.applies_to', '=', 'class'],
                        ['a.published', '=', 1],
                        ['a.grade_period_id', '<>', null],
                        ['a.deleted_at', '=', null],
                        ['a.status', '=', "active"],
                        ['aa.type', '=', "class"],
                        ['aa.type_id', '=', $clsId],
                        ['ac.acc_session_id', '=', $sessId],
                    ])
                    ->select('*','a.name as assName','a.id as assId')
                    ->get()
                    ->toArray();

                //core subject assessments
                $subjectCoreAssessments = DB::table('assessment_category as ac')
                    ->join('assessments as a','ac.id','=','a.assessment_category_id')
                    ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                    ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                    ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
                    ->where([
                        ['a.overall_count', '=', 1],
                        ['a.applies_to', '=', 'subject'],
                        ['aa.type', '=', "subject"],
                        ['a.published', '=', 1],
                        ['a.grade_period_id', '<>', null],
                        ['alsc.class_id', '=', $clsId],
                        ['alsc.acc_session_id', '=', $sessId],
                        ['alsc.deleted_at', '=', null],
                        ['ac.acc_session_id', '=', $sessId],
                        ['a.deleted_at', '=', null],
                        ['a.status', '=', "active"],
                        ['sub.subject_type', '=', "Core"],
                    ])
                    ->select('*','a.name as assName','a.id as assId')
                    ->get()
                    ->toArray();

                //
                //dd($grade_periods);
                foreach ($classSubjects as $subKey=>$sinSub){
                    $term   =   [];
                    foreach ($grade_periods as $sinGP){
                        $count  =   0;
                        foreach ($allAssessments as $ass){
                            if ($ass->grade_period_id===$sinGP->id){
                                $count++;
                            }
                        }
                        foreach ($classAssessments as $ass){
                            if ($ass->grade_period_id===$sinGP->id){
                                $count++;
                            }
                        }
                        /*foreach ($sectionAssessments as $ass){
                            if ($ass->grade_period_id===$sinGP->id){
                                $count++;
                            }
                        }*/
                        foreach ($subjectCoreAssessments as $ass){
                            if (($ass->grade_period_id===$sinGP->id)&&($sinSub->subId===$ass->subject_id)){
                                $count++;
                            }
                        }
                        $term[$sinGP->id]   =   $count;
                    }
                    $classSubjects[$subKey]->terms =   $term;
                }
                $secIds['classes'][$clsId]['core_subjects']     =   $classSubjects;
                //
                $secIds['classes'][$clsId]['core_assessments']  =   array_merge($allAssessments,$classAssessments,$subjectCoreAssessments);
                $temp   =   null;
                foreach ($clsSections as $kSec=>$sinSec){
                    $allSectionStudentsGraduate   =   DB::table('admitted_students as ads')
                        ->join('academic_student_sessions as ass','ads.id','=','ass.student_id')
                        ->where([
                            ['ass.session_id','=',$sessId],
                            ['ass.section_id','=',$sinSec->id],
                            ['ads.status','=','active'],
                            ['ads.deleted_at','=',null],
                            ['ass.retain','=',null],
                            ['ass.status','=','active'],
                            ['ass.deleted_at','=',null],
                        ])
                        ->select('ads.id as sId','ads.roll_no','ass.retain','ass.comment','ass.graduate','ads.session_id as studSessId')
                        ->orderBy('ads.roll_no','ASC')
                        ->get();
                    $allSectionStudentsPromotion   =   DB::table('admitted_students as ads')
                        ->join('academic_student_sessions as ass','ads.id','=','ass.student_id')
                        ->where([
                            ['ass.session_id','=',$sessId],
                            ['ass.section_id','=',$sinSec->id],
                            ['ads.status','=','active'],
                            ['ads.deleted_at','=',null],
                            ['ass.retain','=',0],
                            ['ass.status','=','active'],
                            ['ass.deleted_at','=',null],
                        ])
                        ->select('ads.id as sId','ads.roll_no','ass.retain','ass.comment','ass.graduate','ads.session_id as studSessId')
                        ->orderBy('ads.roll_no','ASC')
                        ->get();
                    $allSectionStudents =   $allSectionStudentsPromotion->merge($allSectionStudentsGraduate);

                    $secIdss['section_id']     =   $sinSec->id;
                    $secIdss['section_name']   =   Section::findOrFail($sinSec->id,['name'])->name;
                    $secIdss['students']       =   $allSectionStudents;

                    $allElectiveSubjects       =   [];
                    foreach ($allSectionStudents as $singleStudent) {
                        $studElective = DB::table('subjects as sub')
                            ->join('elective_subjects_allocations as esa', 'sub.id', '=', 'esa.subject_id')
                            ->where([
                                ['sub.status', 'active'],
                                ['sub.deleted_at', null],
                                ['esa.section_id', $sinSec->id],
                                ['esa.student_id', $singleStudent->sId],
                                ['esa.acc_session_id', $sessId],
                            ])
                            ->select('sub.id as subId', 'sub.name as subName', 'esa.student_id as sId', 'sub.code', 'sub.credit', 'sub.subject_type')
                            ->get();

                        foreach ($studElective as $myK => $siEle) {
                            $c = 0;
                            foreach ($allElectiveSubjects as $kEleSub => $eleSub) {
                                if ($eleSub->subId == $siEle->subId) {
                                    $c++;
                                }
                            }
                            if ($c == 0) {
                                $allElectiveSubjects[] = $siEle;
                            }
                        }
                    }

                    //
                    foreach ($allElectiveSubjects as $subKey=>$sinSub){
                        foreach ($grade_periods as $sinGP) {
                            $subElectiveAssessCount = DB::table('assessment_category as ac')
                                ->join('assessments as a','ac.id','=','a.assessment_category_id')
                                ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                                ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                                ->where([
                                    ['a.overall_count', '=', 1],
                                    ['a.applies_to', '=', 'subject'],
                                    ['aa.type', '=', "subject"],
                                    ['aa.type_id', '=', $sinSub->subId],
                                    ['a.published', '=', 1],
                                    ['a.grade_period_id', '=', $sinGP->id],
                                    ['ac.acc_session_id', '=', $sessId],
                                    ['a.deleted_at', '=', null],
                                    ['a.status', '=', "active"],
                                    ['sub.id', '=', $sinSub->subId],
                                    ['sub.subject_type', '=', 'Elective'],
                                ])
                                ->count();
                            //dd($subElectiveAssessCount);
                            $term[$sinGP->id]   =   $subElectiveAssessCount;
                        }
                        $allElectiveSubjects[$subKey]->terms =   $term;
                    }
                    //

                    $secIdss['elective_subjects']      =   $allElectiveSubjects;

                    $allElectiveSubjectsAssessments =   [];
                    foreach ($allElectiveSubjects as $sinElecSubject){
                        $elecSubAssessments =   DB::table('assessment_category as ac')
                            ->join('assessments as a','ac.id','=','a.assessment_category_id')
                            ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                            ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                            ->where([
                                ['a.overall_count', '=', 1],
                                ['a.applies_to', '=', 'subject'],
                                ['aa.type', '=', "subject"],
                                ['aa.type_id', '=', $sinElecSubject->subId],
                                ['a.published', '=', 1],
                                ['ac.acc_session_id', '=', $sessId],
                                ['a.deleted_at', '=', null],
                                ['a.status', '=', "active"],
                                ['sub.subject_type', '=', 'Elective'],
                            ])
                            ->select('*','a.name as assName','a.id as assId','sub.id as subject_id')
                            ->get()
                            ->toArray();
                        foreach ($elecSubAssessments as $sin){
                            $allElectiveSubjectsAssessments[]   =   $sin;
                        }
                    }

                    $secIdss['elective_assessments']   =   $allElectiveSubjectsAssessments;
                    //section assessments
                    $sectionAssessments = DB::table('sections as sec')
                        ->join('assessment_applies as aa', 'sec.id', 'aa.type_id')
                        ->join('assessments as a', 'a.id', 'aa.assessment_id')
                        ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                        ->where([
                            ['a.overall_count', '=', 1],
                            ['a.applies_to', '=', 'section'],
                            ['a.published', '=', 1],
                            ['a.grade_period_id', '<>', null],
                            ['a.deleted_at', '=', null],
                            ['a.status', '=', "active"],
                            ['aa.type', '=', "section"],
                            ['aa.type_id', '=', $sinSec->id],
                            ['ac.acc_session_id', '=', $sessId],
                        ])
                        ->select('*','a.name as assName','a.id as assId')
                        ->get()
                        ->toArray();
                    $secIdss['section_assessments']         =   $sectionAssessments;
                    $temp[$sinSec->id]                      =   $secIdss;
                    $secIds['classes'][$clsId]['sections']  =   $temp;
                }
            }
            $sessions[$sessId]   =   $secIds;
        }
        //dd($classDetails);
      /*  return view('academic.graduation',[
            'check'         =>  2,
            'sessions'      =>  $sessions,
            'classDetails'  =>  $classDetails,
        ]); */
        return view('academic.graduation_new',[
            'check'         =>  2,
            'sessions'      =>  $sessions,
            'classDetails'  =>  $classDetails,
        ]);
    }

    public function retrieveSessionClasses(Request $request){
        //dd($request->all());
        $findSessions   =   AcademicSession::whereIn('id',$request->sessFrom)->get(['id','session_name']);
        $findCls        =   Clas::whereIn('id',$request->clas)->get(['id','name']);
        $clsCount       =   $findCls->count();
        //dd($findSessions,$findCls,$clsCount);
      /*  return view('academic.graduation',[
            'check'         =>  1,
            'findSessions'  =>  $findSessions,
            'findCls'       =>  $findCls,
            'clsCount'      =>  $clsCount,
        ]); */
        return view('academic.graduation_new',[
            'check'         =>  1,
            'findSessions'  =>  $findSessions,
            'findCls'       =>  $findCls,
            'clsCount'      =>  $clsCount,
        ]);
    }

    public function graduation(){
        $allSessions    =   AcademicSession::where('status','active')->orderBy('start_date','ASC')->get(['id','session_name','start_date','end_date']);
        /*$allCourses         =   AcademicCourse::where([
            ['status','active']
        ])->orderBy('name', 'asc')->get();
        $allClasses         =   Clas::orderBy('name','asc')->get();*/
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);
        /* return view('academic.graduation',[
            'check'         =>  0,
            'allSessions'   =>  $allSessions,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
        ]); */
        return view('academic.graduation_new',[
            'check'         =>  0,
            'allSessions'   =>  $allSessions,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
        ]);
    }

}

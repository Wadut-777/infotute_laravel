<?php

namespace App\Http\Controllers\Mobile\LMS;

use App\Login;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AssessmentGradings\Grade;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\Attendance\AttendanceStatus;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\FileType;
use App\models\GroupType;
use App\models\LMS\LMSAssignment;
use App\models\LMS\LMSAssignmentAttachment;
use App\models\LMS\LMSAssignmentAttempt;
use App\models\LMS\LMSAssignmentFileType;
use App\models\LMS\LMSAssignmentStudentScore;
use App\models\LMS\LMSLecture;
use App\models\LMS\LMSLectureAudio;
use App\models\LMS\LMSLectureDocument;
use App\models\LMS\LMSLecturePresentation;
use App\models\LMS\LMSLectureText;
use App\models\LMS\LMSLectureVideo;
use App\models\LMS\LMSPost;
use App\models\LMS\LMSPostComment;
use App\models\LMS\LMSQuestionBankAnswer;
use App\models\LMS\LMSQuestionBankCategory;
use App\models\LMS\LMSQuestionBankQuestion;
use App\models\LMS\LMSQuiz;
use App\models\LMS\LMSQuizAttempt;
use App\models\LMS\LMSQuizStudentAnswer;
use App\models\LMS\LMSSection;
use App\models\LMS\LMSWorkshop;
use App\models\LMS\LMSWorkshopAttachment;
use App\models\LMS\LMSWorkshopAttempt;
use App\models\LMS\LMSWorkshopFileType;
use App\models\LMS\LMSWorkshopStudentScore;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Subject;
use App\Notifications\ReceptionNotification;
use App\OnlineAttendance;
use App\OnlineSectionPeriod;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use MaddHatter\LaravelFullcalendar\Calendar;
use NcJoes\OfficeConverter\OfficeConverter;

class LMSController extends Controller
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

    //
    public function linkToGradebook(Request $request){
        //check if teacher
        if (Auth::user()->user_type=="teacher") {
            $quiz_detail    = LMSQuiz::findOrFail($request->qid);
            $unique_students = LMSQuizAttempt::where([
                'quiz_id' => $request->qid
            ])->get()->unique('student_id');
            $total = [];
            foreach ($unique_students as $key => $std) {
                $std_tot = LMSQuizAttempt::where('student_id', $std->student_id)->sum('marks_obtained');
                $total[$std->student_id] = $std_tot;
            }
            //dd($unique_students, $total_score);
            foreach ($total as $stdId=>$score) {
                $check  =   StudentAssessmentGradeValue::where([
                    'student_id'    =>  $stdId,
                    'assessment_id' =>  $quiz_detail->assessment_id
                ])->first();
                if ($check) {
                    $check->value   =   $score;
                    $check->update();
                }
                else{
                    $newGrade = new StudentAssessmentGradeValue;
                    $newGrade->student_id       =   $stdId;
                    $newGrade->assessment_id    =   $quiz_detail->assessment_id;
                    $newGrade->teacher_id       =   Auth::user()->user_id;
                    $newGrade->value            =   $score;
                    $newGrade->save();
                }
            }
            //dd($unique_students, $total);
            return redirect()->back()->with('success',"Linked to grade book");
        }
        else{
            return redirect()->back()->with('error',"Only Teacher can Link to grade book");
        }
    }

    //lms student
    public function getStudentLMSDashboard()
    {
        $allClasses      =  MyHelper::academic('classes',$this->currentSessionId);
        $auth_user       =  Auth::user();
        $auth_user_type  =  $auth_user->user_type;

//        $allSection         =  MyHelper::academic('sections',$this->currentSessionId);
//        $sectionID          =  Section::findOrFail($request->section);
//        $allClassSections   =  MyHelper::academic('sections',$this->currentSessionId,$sectionID->classid);

        $clas            =  null;
        $section         =  null;
        $allSubjects     =  [];

        if(($auth_user_type=="super_admin")||($auth_user_type=="admin"))
        {
            //$allSubjects   =   MyHelper::academic("subjects",$this->currentSessionId);
            //dd($allSubjects);
            $show   =   0;
        }
        elseif($auth_user_type=="student")
        {
            $auth_user_id    =   $auth_user->user_id;
//            dd($auth_user_id);
            $student_detail  =   AdmittedStudent::findOrFail($auth_user_id,['section_id']);
            $section_detail  =   Section::findOrFail($student_detail->section_id);
            $cls_subjects    =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->where([
                    ['link.acc_session_id',$this->currentSessionId],
                    ['link.class_id',$section_detail->classid],
                    ['link.deleted_at',null],
                    ['sub.deleted_at',null],
                    ['sub.subject_type',"Core"],
                ])
                ->select('sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit','link.image')
                ->get();
            $elective_subjects  =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->join('elective_subjects_allocations as ele','link.subject_id','=','ele.subject_id')
                ->where([
                    ['ele.acc_session_id',$this->currentSessionId],
                    ['ele.student_id',$auth_user_id],
                    ['ele.section_id',$student_detail->section_id],
                    ['sub.deleted_at',null],
                    ['link.deleted_at',null],
                    ['sub.subject_type',"Elective"],
                ])
                ->select('sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit','link.image')
                ->get();
            $allSubjects    =   $cls_subjects->merge($elective_subjects);
            $allSubjects    =   $allSubjects->sortBy('name');
            $clas           =   $section_detail->classid;
            //dd($allSubjects);
            $section         =  $student_detail->section_id;
            $show   =   0;
        }
        elseif($auth_user_type=="teacher")
        {
            $show   =   1;
        }
        elseif($auth_user_type=="parent")
        {
            $auth_user_id    =   $auth_user->user_id;

            if(Session::has('stdId'))
            {
                $student_detail = AdmittedStudent::findOrFail(Session::get('stdId'));
            }
            else
            {
                $student_detail  =   AdmittedStudent::where(['parent_id' => $auth_user_id])->first();
            }

            $section_detail  =   Section::findOrFail($student_detail->section_id);
            $cls_subjects    =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->where([
                    ['link.acc_session_id',$this->currentSessionId],
                    ['link.class_id',$section_detail->classid],
                    ['link.deleted_at',null],
                    ['sub.deleted_at',null],
                    ['sub.subject_type',"Core"],
                ])
                ->select('sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit','link.image')
                ->get();


            $elective_subjects  =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->join('elective_subjects_allocations as ele','link.subject_id','=','ele.subject_id')
                ->where([
                    ['ele.acc_session_id',$this->currentSessionId],
                    ['ele.student_id',$student_detail->id],
                    ['link.class_id',$section_detail->classid],
                    ['ele.section_id',$student_detail->section_id],
                    ['sub.deleted_at',null],
                    ['link.deleted_at',null],
                    ['sub.subject_type',"Elective"],
                ])
                ->select('sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit','link.image')
                ->get();
//            dd($elective_subjects);
            $allSubjects    =   $cls_subjects->merge($elective_subjects);
            $allSubjects    =   $allSubjects->sortBy('name');
            $clas           =   $section_detail->classid;
            $section         =  $student_detail->section_id;
            $show   =   0;
        }
        else
        {
            dd('other');
        }
        return view('mobile.pages.LMS.lms_dash',[
            'allSubjects'   =>  $allSubjects,
            'allSub'        =>  true,
            'type'          =>  null,
            'allTypes'      =>  [],
            'show'          =>  $show,
            'allClasses'    =>  $allClasses,
            'clas'          =>  $clas,
            'section'       =>  $section
        ]);
    }

    //online class
    public function onlineLmsClass($section)
    {
        MyHelper::getSectionOnlineClassLink($section,$this->currentSessionId);
    }

    public function lmsMobileDashboardSubjects(Request $request)
    {
        //dd($request->all());
        $allClasses         =  MyHelper::academic('classes',$this->currentSessionId);
        $allSection         =  MyHelper::academic('sections',$this->currentSessionId);
        $sectionID          =  Section::findOrFail($request->section);
        $allClassSections   =  MyHelper::academic('sections',$this->currentSessionId,$sectionID->classid);
        $user_type  =   Auth::user()->user_type;
        if ($user_type=="super_admin"||$user_type=="admin") {
            $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $request->clas);
        }
        elseif ($user_type=="teacher"){
            //teacher allotted subjects from class schedule

            // TODO session subjects
            /*$subjectsAllotted   =   DB::table('section_time_tables as stt')
                                    ->where([
                                        'stt.section_id'    =>  $request->section,
                                        'stt.teacher_id'    =>  Auth::user()->user_id,
                                    ])
                                    ->select('stt.teacher_id','stt.subject_id')
                                    ->distinct('stt.subject_id')
                                    ->get();
            //dd($subjectsAllotted);*/
            $allSubjects    =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
                ->where([
                    'link.acc_session_id'   =>  $this->currentSessionId,
                    'link.class_id'         =>  $request->clas,
                    'link.deleted_at'       =>  null,
                    'sub.deleted_at'        =>  null,
                    'stt.deleted_at'        =>  null,
                    'stt.section_id'        =>  $request->section,
                    'stt.teacher_id'        =>  Auth::user()->user_id,
                ])
                ->distinct('stt.subject_id')
                ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit','link.image')
                ->get();
            //dd($allSubjects);
        }
        else{
            dd("other");
        }
        //dd($allSubjects);

        return view('mobile.pages.LMS.lms_dash',[
            'allClasses'                =>  $allClasses,
            'allSection'                =>  $allSection,
            'show'                      =>  1,
            'clas'                      =>  $request->clas,
            'section'                   =>  $request->section,
            'allClassSections'          =>  $allClassSections,
            'allSubjects'   =>  $allSubjects,
        ]);
    }

    //lms menu
    public function lmsStudentMenu($sid,$cid,$secId=null)
    {
        $data = [
            'session' => $this->currentSessionId,
            'sid' => $sid,
            'clas' => $cid,
            'section' => $secId
        ];
        return view('mobile.pages.LMS.lms_menu',$data);
    }

    //student flip class
    public function lmsStudentFlipClass($sid,$cid,$secId=null)
    {
        $checkSubject = Subject::findOrFail($sid);
        if ($checkSubject)
        {
            $subjectDetails = Subject::findOrFail($sid, ['id as subId']);

            $retrieveSubjectSections = LMSSection::where([
                'subject_id' => $sid,
                'class_id' => $cid,
            ]);

            $retrieveLectures = DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec', 'sec.id', '=', 'lec.lmsSection_id')
                ->where([
                    'sec.subject_id' => $sid,
                    'sec.class_id' => $cid,
                    'sec.deleted_at' => null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();

            $allSubjects    =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
                ->where([
                    'link.acc_session_id'   =>  $this->currentSessionId,
                    'link.class_id'         =>  $cid,
                    'stt.subject_id'        =>  $sid,
                    'link.deleted_at'       =>  null,
                    'sub.deleted_at'        =>  null,
                    'stt.section_id'        =>  $secId,
                ])
                ->distinct('stt.subject_id')
                ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit')
                ->first();

            $user_type    =  "teacher";
            if ($allSubjects)
            {
                $user_type_id = $allSubjects->teacher_id;
            }
            else
            {
                $user_type_id = null;
            }

            if(Auth::user()->user_type == "teacher")
            {
                //dd(Auth::user());
                $retrieveLectures  = $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  Auth::user()->user_id
                ])->get();

                $retrieveSubjectSections = $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  Auth::user()->user_id,
                    'status'        =>  "active"
                ])->get();
            }
            else
            {
                $retrieveLectures = $retrieveLectures->where([
                    'lec.status'    =>  "live",
                    'lec.deleted_at' => null
                ])->get();

                $retrieveSubjectSections = $retrieveSubjectSections->where([
//                'created_by'    =>  $user_type,
//                'created_by_id' =>  $user_type_id,
                    'status'        =>  "active"
                ])->get();
            }


            return view('mobile.pages.LMS.flip_class', [
                'subjectDetails'          => $subjectDetails,
                'retrieveSubjectSections' => $retrieveSubjectSections,
                'retrieveLectures'        => $retrieveLectures,
                'sid'                     => $sid,
                'checkSubject'            => $checkSubject,
//                'class_id'                => $cid,
                'section'                 => $secId,
//                'lectures'                => $lectures,
                'clas'                    => $cid
            ]);
        }
    }

    //add section //teacher
    public function addSectionFlipClassLms($sid,$cid,$secId)
    {
        $data = [
            'sid' => $sid,
            'cid' => $cid,
            'section' => $secId
        ];
        return view('mobile.pages.LMS.add_section_flip_class',$data);
    }

    //edit section //teacher
    public function editSectionFlipClassLms($sid,$cid,$secId=null,$sbsecid)
    {
        $subSection = LMSSection::where('id',$sbsecid)->first();

        $data = [
            'subSection' => $subSection,
            'sId' => $sid,
            'clas' => $cid,
            'section' => $secId
        ];

        return view('mobile.pages.LMS.edit_section_flip_class',$data);
    }

    //edit section post //teacher
    public function editSectionFlipClassLmsPost(Request $request)
    {
        $request->validate([
            'sectionTitle'        =>  'required',
            'sectionObjective'  =>  'required',
            'editSectionId'       =>  'required',
        ]);

        $updateSectionDetail  =   LMSSection::findOrFail($request->editSectionId);
        if ($updateSectionDetail)
        {
            $updateSectionDetail->title     =   $request->sectionTitle;
            $updateSectionDetail->objective =   $request->sectionObjective;
            if ($updateSectionDetail->update())
            {
                return redirect()->route('get-lms-student-flip-class',['sid' => $request->sId,'cid' => $request->classId,'secId' => $request->section])->with('success','Section Details Updated Successfully.');
            }
            else
            {
                return redirect()->route('get-lms-student-flip-class',['sid' => $request->sId,'cid' => $request->classId,'secId' => $request->section])->with('error','Error in Updating Section Details');
            }
        }
        else
        {
            return redirect()->route('get-lms-student-flip-class',['sid' => $request->sId,'cid' => $request->classId,'secId' => $request->section])->with('error','Section Not Found.');
        }
    }

    //add section post //teacher
    public function addSectionFlipClassLmsPost(Request $request)
    {
        $request->validate([
            'sectionTitle'      =>  'required',
            'sectionObjective'  =>  'required',
        ]);

        $saveLMSSection    =   new LMSSection;
        $saveLMSSection->title       =   $request->sectionTitle;
        $saveLMSSection->objective   =   $request->sectionObjective;
        $saveLMSSection->subject_id  =   $request->subjectId;
        $saveLMSSection->class_id    =   $request->classId;
        $user   =   MyHelper::loginUserDetails();
        $saveLMSSection->created_by      =   Auth::user()->user_type;
        $saveLMSSection->created_by_id   =   Auth::user()->user_id;
        if ($saveLMSSection->save())
        {
            return redirect()->route('get-lms-student-flip-class',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section])->with('success','Section Created Successfully');
//            return redirect()->back()->with('success','Section Created Successfully');
        }
        else
        {
            return redirect()->route('get-lms-student-flip-class',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section])->with('error','Error in Creating Section');
//            return redirect()->back()->with('error','Error in Creating Section');
        }
    }

    //add lectures //teacher
    public function addLecturesFlipClassLms($sbsecid,$sid,$cid,$secId=null)
    {
        $data = [
            'sid' => $sid,
            'cid' => $cid,
            'secId' => $secId,
            'sbsecid' => $sbsecid
        ];
        return view('mobile.pages.LMS.add_lectures_flip_class',$data);
    }

    //add lectures post //teacher
    public function addLecturesFlipClassLmsPost(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'lectureTitle'        =>  'required',
            'lectureDescription'  =>  'required',
            'lmsSectionId'        =>  'required',
        ]);

        $saveLMSLecture    =   new LMSLecture;
        $saveLMSLecture->title          =   $request->lectureTitle;
        $saveLMSLecture->description    =   $request->lectureDescription;
        $saveLMSLecture->lmsSection_id  =   $request->lmsSectionId;
        if ($saveLMSLecture->save())
        {
            return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Lecture Created Successfully');
//            return redirect()->back()->with('success','Lecture Created Successfully');
        }
        else
        {
            return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('error','Error in Creating Lecture');
//            return redirect()->back()->with('error','Error in Creating Lecture');
        }
    }

    //student flip class lectures
    public function lmsStudentFlipClassSession($sid,$cid,$secId=null,$id)
    {
        $title = LMSSection::where(['id' => $id,'status' => "active"])->pluck('title')->first();

        if((Auth::user()->user_type == 'student') || (Auth::user()->user_type == 'parent'))
        {
            $retrieveLectures   =  LMSLecture::where([
                'lmsSection_id'  => $id,
                'deleted_at' =>  null,
                'status'         => 'live'
            ])->get();

        }
        elseif (Auth::user()->user_type == 'teacher')
        {
            $retrieveLectures   =  LMSLecture::where([
                'lmsSection_id'  => $id,
                'deleted_at' =>  null,
            ])->get();
        }


        $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
            ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
            ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
            ->where([
                'sec.subject_id'    =>  $sid,
                'sec.class_id'      =>  $cid,
                'sec.deleted_at'    =>  null,
            ])
            ->select('*');

        $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
            ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
            ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
            ->where([
                'sec.subject_id'    =>  $sid,
                'sec.class_id'      =>  $cid,
                'sec.deleted_at'    =>  null,
            ])
            //->where('original_document_type','<>','image')
            ->select('*');

        $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
            ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
            ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
            ->where([
                'sec.subject_id'    =>  $sid,
                'sec.class_id'      =>  $cid,
                'sec.deleted_at'    =>  null,
            ])
            ->select('*');

        $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
            ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
            ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
            ->where([
                'sec.subject_id'    =>  $sid,
                'sec.class_id'      =>  $cid,
                'sec.deleted_at'    =>  null,
            ])
            ->select('*');

        $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
            ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
            ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
            ->where([
                'sec.subject_id'    =>  $sid,
                'sec.class_id'      =>  $cid,
                'sec.deleted_at'    =>  null,
            ])
            ->select('*');

        $allSubjects    =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
            ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
            ->where([
                'link.acc_session_id'   =>  $this->currentSessionId,
                'link.class_id'         =>  $cid,
                'stt.subject_id'        =>  $sid,
                'link.deleted_at'       =>  null,
                'sub.deleted_at'        =>  null,
                'stt.section_id'        =>  $secId,
            ])
            ->distinct('stt.subject_id')
            ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit')
            ->first();

        $user_type    =  "teacher";
        if ($allSubjects) {
            $user_type_id = $allSubjects->teacher_id;
        }
        else{
            $user_type_id = null;
        }

        if((Auth::user()->user_type == 'student') || (Auth::user()->user_type == 'parent'))
        {
            $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                'lecText.status' =>  "active",
                'lecText.deleted_at'    => null
            ])->get();
            $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                'lecDoc.status' =>  "active",
                'lecDoc.deleted_at'    => null
            ])->get();
            $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                'lecPre.status' =>  "active",
                'lecPre.deleted_at' => null
            ])->get();
            $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                'lecAudio.status' =>  "active",
                'lecAudio.deleted_at'    => null
            ])->get();
            $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                'lecVideo.status' =>  "active",
                'lecVideo.deleted_at'    => null
            ])->get();
        }
        elseif (Auth::user()->user_type == 'teacher')
        {
            $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                'created_by'    =>  $user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'lecText.status' =>  "active",
                'lecText.deleted_at'    => null
            ])->get();
            $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                'created_by'    =>  $user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'lecDoc.status' =>  "active",
                'lecDoc.deleted_at'    => null
            ])->get();
            $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                'created_by'    =>  $user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'lecPre.status' =>  "active",
                'lecPre.deleted_at' => null
            ])->get();
            $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                'created_by'    =>  $user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'lecAudio.status' =>  "active",
                'lecAudio.deleted_at'    => null
            ])->get();
            $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                'created_by'    =>  $user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'lecVideo.status' =>  "active",
                'lecVideo.deleted_at'    => null
            ])->get();
        }



//        dd($retrieveLecturesVideos);

        $data = [
            'title'                         =>  $title,
            'retrieveLectures'              =>  $retrieveLectures,
            'retrieveLecturesTexts'         =>  $retrieveLecturesTexts,
            'retrieveLecturesDocs'          =>  $retrieveLecturesDocs,
            'retrieveLecturesPresentations' =>  $retrieveLecturesPresentations,
            'retrieveLecturesAudios'        =>  $retrieveLecturesAudios,
            'retrieveLecturesVideos'        =>  $retrieveLecturesVideos,
            'sid'                           =>  $sid,
            'class_id'                      =>  $cid,
            'secId'                         =>  $secId,
            'subSecid'                      => $id
        ];

        return view('mobile.pages.LMS.flip_class_session',$data);
    }

    //add lecture documents
    public function addLectureFile($lId,$sid,$cid,$secId=null,$id)
    {
        $data = [
            'sid'      =>  $sid,
            'class_id' =>  $cid,
            'secId'    =>  $secId,
            'subSecid' => $id,
            'lectureId' => $lId
        ];
        return view('mobile.pages.LMS.add_lecture_files',$data);
    }

    //add lecture documents post
    public function addLectureFilePost(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'fileTitle'    =>  'required',
            'lmsLectureId' =>  'required',
            'type'         => 'required',
        ]);

        if($request->type == "video")
        {
            $request->validate([
                'file'      =>  'required|mimes:avi,mp4,wmv',
            ]);

            $filenameWithExt    =   $request->file('file')->getClientOriginalName();
            $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            $extension          =   $request->file('file')->getClientOriginalExtension();
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            $license_doc_path   =   $request->file('file')->storeAs('public/LMS/Videos/',$fileNameToStore);
            //end Doc

            $saveNewLectureVideo =   new LMSLectureVideo;
            $saveNewLectureVideo->title           =   $request->fileTitle;
            $saveNewLectureVideo->video_name      =   $fileNameToStore;
            $saveNewLectureVideo->lmsLecture_id   =   $request->lmsLectureId;
            if ($saveNewLectureVideo->save())
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Video Uploaded Successfully');
            }
            else
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('error','Video saved unsuccessful.');
            }
        }
        elseif ($request->type == "audio")
        {
            $request->validate([
//                'file'     =>  'required|mimes:mp3',
            ]);

            //start Doc
            $filenameWithExt    =   $request->file('file')->getClientOriginalName();
            $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            $extension          =   $request->file('file')->getClientOriginalExtension();
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            $license_doc_path   =   $request->file('file')->storeAs('public/LMS/Audios/',$fileNameToStore);
            //end Doc

            $saveNewLectureAudio =   new LMSLectureAudio;
            $saveNewLectureAudio->title           =   $request->fileTitle;
            $saveNewLectureAudio->audio_name      =   $fileNameToStore;
            $saveNewLectureAudio->lmsLecture_id   =   $request->lmsLectureId;
            if ($saveNewLectureAudio->save())
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Audio saved successfully');
            }
            else
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Audio saved unsuccessful.');
            }
        }
        elseif ($request->type == "document")
        {
            $request->validate([
                'file'  =>  'required|mimes:doc,docx,xls,xlsx,pdf,ppt,pptx',
            ]);

            //start Doc
            $filenameWithExt    =   $request->file('file')->getClientOriginalName();
            $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            $extension          =   $request->file('file')->getClientOriginalExtension();
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            $fileNameToStore_withoutextension = $filename . '_' . time();
            $license_doc_path   =   $request->file('file')->storeAs('public/LMS/Documents/',$fileNameToStore);
            //end Doc

            $doc_path = Storage::path('/public/LMS/Documents/'.$fileNameToStore);
            $converter = new OfficeConverter($doc_path);
            $converter->convertTo($fileNameToStore_withoutextension.".pdf");

            $saveNewLectureDocument =   new LMSLectureDocument();
            $saveNewLectureDocument->title              =   $request->fileTitle;
            $saveNewLectureDocument->document_name = $fileNameToStore_withoutextension.".pdf";
            $saveNewLectureDocument->original_document_name = $fileNameToStore;
            $saveNewLectureDocument->original_document_type = $extension;
            $saveNewLectureDocument->lmsLecture_id      =   $request->lmsLectureId;
            if ($saveNewLectureDocument->save())
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Presentation saved successfully.');
            }
            else
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Presentation saved unsuccessfully.');
            }
        }
        elseif ($request->type == "image")
        {
            $request->validate([
                'file'  =>  'required|mimes:jpg,jpeg,png',
            ]);

            //start Doc
            $filenameWithExt    =   $request->file('file')->getClientOriginalName();
            $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            $extension          =   $request->file('file')->getClientOriginalExtension();
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            $fileNameToStore_withoutextension = $filename . '_' . time();
            $license_doc_path   =   $request->file('file')->storeAs('public/LMS/Documents/',$fileNameToStore);
            //end Doc

            $saveNewLectureDocument =   new LMSLectureDocument();
            $saveNewLectureDocument->title              =   $request->fileTitle;
            $saveNewLectureDocument->document_name = $fileNameToStore;
            $saveNewLectureDocument->original_document_name = $fileNameToStore;
            $saveNewLectureDocument->original_document_type = $request->type;
            $saveNewLectureDocument->lmsLecture_id      =   $request->lmsLectureId;
            if ($saveNewLectureDocument->save())
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Presentation saved successfully.');
            }
            else
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Presentation saved unsuccessfully.');
            }
        }
        elseif ($request->type == "text"||$request->type == "link")
        {
            $saveNewLectureText =   new LMSLectureText;
            $saveNewLectureText->title          =   $request->fileTitle;
            $saveNewLectureText->body           =   $request->description;
            $saveNewLectureText->type           =   $request->type;
            $saveNewLectureText->lmsLecture_id  =   $request->lmsLectureId;
            if ($saveNewLectureText->save())
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Lecture Text Created Successfully');
            }
            else
            {
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->lmsSectionId])->with('success','Error in Creating Lecture Text');
            }
        }
        else
        {
            return redirect()->back()->with('error','please select valid file type');
        }

    }

    //student lms media player
    public function lmsStudentPlayer($sid,$media_type,$media_type_id,$cid,$secId)
    {
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $subjectImage   =   AcademicLinkSubjectClass::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'class_id'          =>  $cid,
            'subject_id'        =>  $sid,
        ])->first();
        if ($subjectImage->image==null){
            $subjectImage->image_url    =  null;
        }
        else{
            $subjectImage->image_url    =  asset('storage/subjects/images/' . $subjectImage->image);
        }

        $checkSubject   =   Subject::findOrFail($sid);
        if ($checkSubject) {
            $subjectDetails = Subject::findOrFail($sid, ['id as subId']);
            $retrieveSubjectSections = LMSSection::where([
                'subject_id' => $sid,
                'class_id' => $cid,
            ]);
            $retrieveLectures = DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec', 'sec.id', '=', 'lec.lmsSection_id')
                ->where([
                    'sec.subject_id' => $sid,
                    'sec.class_id' => $cid,
                    'sec.deleted_at' => null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();

            $retrieveLecturesTexts = DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec', 'sec.id', '=', 'lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText', 'lec.id', '=', 'lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id' => $sid,
                    'sec.class_id' => $cid,
                    'sec.deleted_at' => null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();

            $retrieveLecturesDocs = DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec', 'sec.id', '=', 'lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc', 'lec.id', '=', 'lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id' => $sid,
                    'sec.class_id' => $cid,
                    'sec.deleted_at' => null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->where('original_document_type','<>','image')
                ->select('*');
            //->get();

            $retrieveLecturesPresentations = DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec', 'sec.id', '=', 'lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre', 'lec.id', '=', 'lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id' => $sid,
                    'sec.class_id' => $cid,
                    'sec.deleted_at' => null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();

            $retrieveLecturesAudios = DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec', 'sec.id', '=', 'lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio', 'lec.id', '=', 'lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id' => $sid,
                    'sec.class_id' => $cid,
                    'sec.deleted_at' => null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();

            $retrieveLecturesVideos = DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec', 'sec.id', '=', 'lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo', 'lec.id', '=', 'lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id' => $sid,
                    'sec.class_id' => $cid,
                    'sec.deleted_at' => null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();

            //media type start
            if ($media_type == "video") {
                $retrieve_media = LMSLectureVideo::findOrFail($media_type_id, ['title', 'video_name']);
                $retrieve_media->url = asset('/storage/LMS/Videos/' . $retrieve_media->video_name);
                //dd($retrieve_media);
            } elseif ($media_type == "audio") {
                $retrieve_media = LMSLectureAudio::findOrFail($media_type_id, ['title', 'audio_name']);
                $retrieve_media->url = asset('/storage/LMS/Audios/' . $retrieve_media->audio_name);
            } elseif ($media_type == "document") {
                $retrieve_media = LMSLectureDocument::findOrFail($media_type_id, ['title', 'document_name','original_document_type']);
                $retrieve_media->url = asset('/storage/LMS/Documents/' . $retrieve_media->document_name);
                $check_type = explode(".", $retrieve_media->document_name)[1];
                if ($check_type == "pdf") {
                    $media_type = explode(".", $retrieve_media->document_name)[1];
                }
                elseif ($retrieve_media->original_document_type == "image"){
                    $media_type =   "image";
                }
                else{
                    dd('other');
                }


            } /*elseif ($media_type=="pdf"){
                $retrieve_media =   LMSLectureDocument::findOrFail($media_type_id,['title','document_name']);
                $retrieve_media->url    =   asset('/storage/LMS/Documents/'.$retrieve_media->document_name);
            }*/
            elseif ($media_type == "presentation") {
                $retrieve_media = LMSLecturePresentation::findOrFail($media_type_id, ['title', 'presentation_name']);
                $retrieve_media->url = asset('/storage/LMS/Presentations/' . $retrieve_media->presentation_name);
                //dd($retrieve_media);
            } elseif ($media_type == "text") {
                $retrieve_media = LMSLectureText::findOrFail($media_type_id, ['title', 'body','type']);
                if ($retrieve_media->type=="text"){
                    $media_type =   "text";
                }
                elseif ($retrieve_media->type=="link"){
                    $media_type =   "link";
                }
                else{
                    dd("other");
                }
            } else {

            }
            //media type end

            //section teacher contents
            $allSubjects = DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link', 'sub.id', '=', 'link.subject_id')
                ->join('section_time_tables as stt', 'link.subject_id', '=', 'stt.subject_id')
                ->where([
                    'link.acc_session_id' => $this->currentSessionId,
                    'link.class_id' => $cid,
                    'stt.subject_id' => $sid,
                    'link.deleted_at' => null,
                    'sub.deleted_at' => null,
                    'stt.section_id' => $secId,
                ])
                ->distinct('stt.subject_id')
                ->select('stt.teacher_id', 'sub.id as id', 'sub.name as name', 'sub.subject_type', 'sub.code', 'sub.credit')
                ->first();
            //dd($allSubjects);
            $user_type = "teacher";
            if ($allSubjects) {
                $user_type_id = $allSubjects->teacher_id;
            } else {
                $user_type_id = null;
            }
            $retrieveSubjectSections = $retrieveSubjectSections->where([
                'created_by' => $user_type,
                'created_by_id' => $user_type_id,
            ])->get();
            $retrieveLectures = $retrieveLectures->where([
                'created_by' => $user_type,
                'created_by_id' => $user_type_id,
            ])->get();
            $retrieveLecturesTexts = $retrieveLecturesTexts->where([
                'created_by' => $user_type,
                'created_by_id' => $user_type_id,
            ])->get();
            $retrieveLecturesDocs = $retrieveLecturesDocs->where([
                'created_by' => $user_type,
                'created_by_id' => $user_type_id,
            ])->get();
            $retrieveLecturesPresentations = $retrieveLecturesPresentations->where([
                'created_by' => $user_type,
                'created_by_id' => $user_type_id,
            ])->get();
            $retrieveLecturesAudios = $retrieveLecturesAudios->where([
                'created_by' => $user_type,
                'created_by_id' => $user_type_id,
            ])->get();
            $retrieveLecturesVideos = $retrieveLecturesVideos->where([
                'created_by' => $user_type,
                'created_by_id' => $user_type_id,
            ])->get();

//            dd($retrieve_media);
            return view('mobile.pages.LMS.embed_video', [
                'subjectDetails' => $subjectDetails,
                'retrieveSubjectSections' => $retrieveSubjectSections,
                'retrieveLectures' => $retrieveLectures,
                'retrieveLecturesTexts' => $retrieveLecturesTexts,
                'retrieveLecturesDocs' => $retrieveLecturesDocs,
                'retrieveLecturesPresentations' => $retrieveLecturesPresentations,
                'retrieveLecturesAudios' => $retrieveLecturesAudios,
                'retrieveLecturesVideos' => $retrieveLecturesVideos,
                'sid' => $sid,
                'checkSubject' => $checkSubject,
                'media_type' => $media_type,
                'media_type_id' => $media_type_id,
                'retrieve_media' => $retrieve_media,
                'subjectImage' => $subjectImage,
                'class_id' => $cid,
                'secId' => $secId,
            ]);
        }

//        return view('mobile.pages.LMS.embed_video');
    }

    //lms student assignment
    public function lmsStudentAssignment($sid,$cid,$secId=null)
    {
        $allLMSAssignment  =   LMSAssignment::where([
            'subject_id'    =>  $sid,
            'class_id'      =>  $cid,
            'type'          =>  "assignment",
            'acc_session_id'    =>  $this->currentSessionId
        ]);

        $allSubjects    =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
            ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
            ->where([
                'link.acc_session_id'   =>  $this->currentSessionId,
                'link.class_id'         =>  $cid,
                'stt.subject_id'        =>  $sid,
                'link.deleted_at'       =>  null,
                'sub.deleted_at'        =>  null,
                'stt.section_id'        =>  $secId,
            ])
            ->distinct('stt.subject_id')
            ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit')
            ->first();


        $user_type    =  "teacher";
        if ($allSubjects) {
            $user_type_id = $allSubjects->teacher_id;
        }
        else{
            $user_type_id = null;
        }

        if(Auth::user()->user_type == 'teacher')
        {
            $allLMSAssignment = $allLMSAssignment->where([
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
            ])->orderBy('id','DESC')->get();
        }
        else
        {
            $allLMSAssignment = $allLMSAssignment->where(['status' => "live"])->orderBy('id','DESC')->get();
        }

        return view('mobile.pages.LMS.assignment_list',[
            'allLMSAssignment' =>  $allLMSAssignment,
            'sid'              =>  $sid,
            'class_id'         =>  $cid,
            'secId'            =>  $secId,
        ]);

    }

    //lms student attempt assignment page
    public function attemptLmsAssignment($id)
    {
        $assignment = LMSAssignment::findOrFail($id);
        if ($assignment->status=="live")
        {
            $auth_user = Auth::user();
            $auth_user_type = $auth_user->user_type;
            if (($auth_user_type == "super_admin") || ($auth_user_type == "admin")) {
                //$studentId       =  AdmittedStudent::first()->id;
                return redirect()->back()->with('error', "Only student can submit");

            }
            elseif ($auth_user_type == "student")
            {
                $auth_user_id = $auth_user->user_id;
                $studentId = $auth_user_id;
            }
            elseif ($auth_user_type == "parent")
            {
                if(Session::has('stdId'))
                {
                    $student = AdmittedStudent::findOrFail(Session::get('stdId'));
                }
                else
                {
                    $student  =   AdmittedStudent::where(['parent_id' => $auth_user->user_id])->first();
                }

                $studentId = $student->id;
            }
            else
            {
                dd("other");
            }

            $student_details = MyHelper::singleUserDetail($studentId, 'student');

            $assignmentAttachment = LMSAssignmentAttachment::where('assignment_id', $id)->get();

            if (LMSAssignmentAttempt::where([
                'student_id' => $studentId,
                'assignment_id' => $id,
            ])->exists()) {
                $retrieveUpload = LMSAssignmentAttempt::where([
                    'student_id' => $studentId,
                    'assignment_id' => $id
                ])->get();

                $retrieveScore = LMSAssignmentStudentScore::where([
                    'student_id' => $studentId,
                    'assignment_id' => $id
                ])->select('score')
                    ->first();
                if ($retrieveScore)
                {
                    $retrieveScore = $retrieveScore->score;
                } else {
                    $retrieveScore = null;
                }
                return view('mobile.pages.LMS.attempt_assignment', [
                    'assignmentAttachment' => $assignmentAttachment,
                    'assignment' => $assignment,
                    'studentId' => $studentId,
                    'assignmentId' => $id,
                    'attempted' => 1,
                    'retrieveUpload' => $retrieveUpload,
                    'retrieveScore' => $retrieveScore,
                    'student_details' => $student_details
                ]);
            } else {
                if ($assignment)
                {
                    return view('mobile.pages.LMS.attempt_assignment', [
                        'assignmentAttachment' => $assignmentAttachment,
                        'assignment' => $assignment,
                        'studentId' => $studentId,
                        'assignmentId' => $id,
                        'attempted' => 0,
                        'student_details' => $student_details
                    ]);
                }
            }
        }
        else{
            return redirect()->back()->with('error', 'Cant attempt in draft mode');
        }

    }

    //attempt lms assignment post
    public function attemptLlsAssignmentPost(Request $request)
    {
//        dd(Session::get('stdId'));
        $request->validate([
            'assignmentId'  =>  'required|exists:l_m_s_assignments,id',
        ]);

        $checkAssignment    =   LMSAssignment::findOrFail($request->assignmentId);
        if ($checkAssignment->status=="live") {
            if ($checkAssignment->online_submit == 1) {
                $request->validate([
                    'onlineEdit' => 'required',
                ]);
            }
            if ($checkAssignment->file_upload == 1) {
                $request->validate([
                    'fileUpload' => 'required',
                ]);
            }

            if (Auth::user()->user_type == "student")
            {
                $studentId = Auth::user()->user_id;
            }
            elseif(Auth::user()->user_type == "parent")
            {
//                dd(Session::get('stdId'));
                $studentId = Session::get('stdId');
            }
            else
            {
                return redirect()->back()->with('error', "Only student can submit");
            }

            if ($checkAssignment->online_submit == 1)
            {
                $lmsAttemptAssignment = new LMSAssignmentAttempt;
                $lmsAttemptAssignment->student_id = $studentId;
                $lmsAttemptAssignment->assignment_id = $request->assignmentId;
                $lmsAttemptAssignment->attachment = $request->onlineEdit;
                $lmsAttemptAssignment->file = 0;
                $lmsAttemptAssignment->save();
            }
            if ($checkAssignment->file_upload == 1)
            {
                foreach ($request->fileUpload as $key => $value)
                {
                    if ($value <> null)
                    {
                        $filenameWithExt = $value->getClientOriginalName();
                        //get file name
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        //get file extension
                        $extension = $value->getClientOriginalExtension();
                        //file name with date, to be stored in database
                        $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                        //upload image to public/attachments folder
                        if ($value->storeAs('public/LMS/Assignment', $fileNameToStore))
                        {
                            $lmsAttemptAssignment = new LMSAssignmentAttempt;
                            $lmsAttemptAssignment->student_id = $studentId;
                            $lmsAttemptAssignment->assignment_id = $request->assignmentId;
                            $lmsAttemptAssignment->attachment = $fileNameToStore;
                            $lmsAttemptAssignment->file = 1;
                            $lmsAttemptAssignment->save();
                        }
                    }
                }
            }
//            return redirect()->back()->with('success', 'Assignment Submitted Successful');
            return redirect()->route('assignment-done');
        }
        else
        {
            return redirect()->back()->with('error', 'Cant attempt in draft mode');
        }
    }

    //homework list
    public function lmsHomeworkList($sid,$cid,$secId=null)
    {
        $subjectDetails =   Subject::findOrFail($sid,['id as subId']);

        $allLMSHomework  =   LMSAssignment::where([
            'subject_id'    =>  $sid,
            'class_id'      =>  $cid,
            'type'          =>  "homework",
            'acc_session_id' =>  $this->currentSessionId,
        ]);

        $user_type    =  "teacher";
        if ($subjectDetails) {
            $user_type_id = $subjectDetails->teacher_id;
        }
        else{
            $user_type_id = null;
        }

        if(Auth::user()->user_type == 'teacher')
        {
            $allLMSHomework = $allLMSHomework->where([
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
            ])
                ->orderBy('id','DESC')->get();
        }
        else
        {
            $allLMSHomework = $allLMSHomework->where(['status' => "live"])->orderBy('id','DESC')->get();
        }

        return view('mobile.pages.LMS.homework_list',[
            'subjectDetails'                 =>  $subjectDetails,
            'sid'                            =>  $sid,
            'class_id'                       =>  $cid,
            'allLMSHomework'                 =>  $allLMSHomework,
            'secId'                          =>  $secId,
        ]);
    }

    //workshop list
    public function lmsWorkshopList($sid,$cid,$secId=null)
    {
        $allLMSWorkshop           =   LMSWorkshop::where([
            'subject_id'    =>  $sid,
            'class_id'      =>  $cid,
            'acc_session_id'    =>  $this->currentSessionId,
            /*'created_by'    =>  $auth_user->user_type,
            'created_by_id'  =>  $auth_user->user_id,*/
        ]);

        if(Auth::user()->user_type == "teacher")
        {
            $allLMSWorkshop = $allLMSWorkshop->where([
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id'  =>  Auth::user()->user_id,
            ])->orderBy('id','DESC')->get();
        }
        else
        {
            $allLMSWorkshop = $allLMSWorkshop->where(['status' => "live"])->orderBy('id','DESC')->get();
        }

        return view('mobile.pages.LMS.workshop_list',[
            'allLMSWorkshop' =>  $allLMSWorkshop,
            'sid'            =>  $sid,
            'class_id'       =>  $cid,
            'secId'          =>  $secId,
        ]);

    }

    //workshop attempt page
    public function attemptWorkshop($id)
    {
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;
        if (($auth_user_type=="super_admin")||($auth_user_type=="admin")){
            //$studentId       =  AdmittedStudent::first()->id;
            return redirect()->back()->with('error', "Only student can submit");
        }
        elseif ($auth_user_type=="student"){
            $auth_user_id    =  $auth_user->user_id;
            $studentId       =  $auth_user_id;
        }
        elseif ($auth_user_type=="parent")
        {
            if(Session::has('stdId'))
            {
                $student = AdmittedStudent::findOrFail(Session::get('stdId'));
            }
            else
            {
                $student  =   AdmittedStudent::where(['parent_id' => $auth_user->user_id])->first();
            }

            $studentId = $student->id;
        }
        else{
            dd("other");
        }

        $workshop             =   LMSWorkshop::findOrFail($id);
        $workshopAttachment   =   LMSWorkshopAttachment::where('workshop_id',$id)->get();

        if ($workshop->status=="live")
        {
            if (LMSWorkshopAttempt::where([
                'student_id'    =>  $studentId,
                'workshop_id' =>  $id,
            ])->exists()){
                $retrieveUpload =   LMSWorkshopAttempt::where([
                    'student_id'    =>  $studentId,
                    'workshop_id'   =>  $id
                ])->get();

                $retrieveScore  =   LMSWorkshopStudentScore::where([
                    'student_id'    =>  $studentId,
                    'workshop_id'   =>  $id
                ])->select('score')
                    ->first();
                if ($retrieveScore){
                    $retrieveScore  = $retrieveScore->score;
                }
                else{
                    $retrieveScore  =   null;
                }

                return view('mobile.pages.LMS.attempt_workshop',[
                    'workshopAttachment'  =>  $workshopAttachment,
                    'workshop'            =>  $workshop,
                    'studentId'           =>  $studentId,
                    'workshopId'          =>  $id,
                    'attempted'           =>  1,
                    'retrieveUpload'      =>  $retrieveUpload,
                    'retrieveScore'       =>  $retrieveScore,
                ]);
            }
            else{
                if ($workshop){
                    return view('mobile.pages.LMS.attempt_workshop',[
                        'workshopAttachment'  =>  $workshopAttachment,
                        'workshop'            =>  $workshop,
                        'studentId'           =>  $studentId,
                        'workshopId'          =>  $id,
                        'attempted'           =>  0,
                    ]);
                }
            }
        }
        else
        {
            return redirect()->back()->with('error','Workshop is not online');
        }
    }

    //workshop attempt post student
    public function attemptWorkshopPost(Request $request)
    {
        $request->validate([
            'workshopId'  =>  'required|exists:l_m_s_workshops,id',
        ]);
        $checkWorkshop    =   LMSWorkshop::findOrFail($request->workshopId);
        if ($checkWorkshop->status=="live")
        {
            if ($checkWorkshop->online_submit == 1)
            {
                $request->validate([
                    'onlineEdit' => 'required',
                ]);
            }
            if ($checkWorkshop->file_upload == 1)
            {
                $request->validate([
                    'fileUpload' => 'required',
                ]);
            }

            //check if student has this subject
            if (Auth::user()->user_type == "student")
            {
                $studentId = Auth::user()->user_id;
            }
            elseif(Auth::user()->user_type == "parent")
            {
//                dd(Session::get('stdId'));
                $studentId = Session::get('stdId');
            }
            else
            {
                return redirect()->back()->with('error', "Only student can submit");
            }

            $checkWorkshop    =   LMSWorkshop::findOrFail($request->workshopId);
            if ($checkWorkshop)
            {
                if ($checkWorkshop->online_submit==1)
                {
                    $lmsAttemptWorkshop   =   new LMSWorkshopAttempt;
                    $lmsAttemptWorkshop->student_id      = $studentId;
                    $lmsAttemptWorkshop->workshop_id    = $request->workshopId;
                    $lmsAttemptWorkshop->attachment      = $request->onlineEdit;
                    $lmsAttemptWorkshop->file            = 0;
                    $lmsAttemptWorkshop->save();
                }
                if ($checkWorkshop->file_upload==1)
                {
                    foreach ($request->fileUpload as $key=>$value)
                    {
                        if ($value<>null)
                        {
                            $filenameWithExt    =   $value->getClientOriginalName();
                            //get file name
                            $filename   =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
                            //get file extension
                            $extension  =   $value->getClientOriginalExtension();
                            //file name with date, to be stored in database
                            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
                            //upload image to public/attachments folder
                            if ($value->storeAs('public/LMS/Workshop',$fileNameToStore))
                            {
                                $lmsAttemptWorkshop   =   new LMSWorkshopAttempt;
                                $lmsAttemptWorkshop->student_id     = $studentId;
                                $lmsAttemptWorkshop->workshop_id    = $request->workshopId;
                                $lmsAttemptWorkshop->attachment     = $fileNameToStore;
                                $lmsAttemptWorkshop->file           = 1;
                                $lmsAttemptWorkshop->save();
                            }
                        }
                    }
                }
                return redirect()->back()->with('success','Workshop Submitted Successful');
            }
            else
            {
                return redirect()->back()->with('error','Workshop does not exist');
            }
        }
        else
        {
            return redirect()->back()->with('error', 'Cant attempt in draft mode');
        }
    }

    //discussion
    public function lmsDiscussionPostPage($sid,$cid,$secId=null)
    {
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $retrieveLMSPost    =   DB::table('subjects as sub')
            ->join('l_m_s_posts as post','sub.id','=','post.subject_id')
            ->where([
                'sub.id'            =>  $sid,
                'post.class_id'     =>  $cid,
                'sub.deleted_at'    =>  null,
                'post.deleted_at'   =>  null,
                /*'post.posted_by'     =>  $auth_user->user_type,
                'post.posted_by_id'  =>  $auth_user->user_id,*/
                'post.acc_session_id'    =>  $this->currentSessionId,
            ])
            ->select('*');
        //->get();

        $retrieveLMSPostComments    =   DB::table('subjects as sub')
            ->join('l_m_s_posts as post','sub.id','=','post.subject_id')
            ->join('l_m_s_post_comments as com','post.id','=','com.post_id')
            ->where([
                'sub.id'          =>  $sid,
                'post.class_id'      =>  $cid,
                'sub.deleted_at'  =>  null,
                'post.deleted_at' =>  null,
                'com.deleted_at' =>  null,
                /*'post.posted_by'     =>  $auth_user->user_type,
                'post.posted_by_id'  =>  $auth_user->user_id,*/
                'post.acc_session_id'    =>  $this->currentSessionId,
            ])
            ->select('*');

        if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){

            $retrieveLMSPost                =   $retrieveLMSPost->get();
            $retrieveLMSPostComments        =   $retrieveLMSPostComments->get();

            return view('mobile.pages.LMS.posts',[
                'retrieveLMSPost'         =>  $retrieveLMSPost,
                'retrieveLMSPostComments' =>  $retrieveLMSPostComments,
                'sid'                     =>  $sid,
                'class_id'                =>  $cid,
                'secId'                   =>  $secId,
            ]);
        }
        elseif($auth_user_type=="student"){
            //section teacher contents
            $allSubjects    =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
                ->where([
                    'link.acc_session_id'   =>  $this->currentSessionId,
                    'link.class_id'         =>  $cid,
                    'stt.subject_id'        =>  $sid,
                    'link.deleted_at'       =>  null,
                    'sub.deleted_at'        =>  null,
                    'stt.section_id'        =>  $secId,
                ])
                ->distinct('stt.subject_id')
                ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit')
                ->first();
            //dd($allSubjects);
            $user_type    =  "teacher";
            if ($allSubjects)
            {
                $user_type_id = $allSubjects->teacher_id;
            }
            else{
                $user_type_id = null;
            }

            $retrieveLMSPost                =   $retrieveLMSPost->where([
                'posted_by'    =>  $user_type,
                'posted_by_id' =>  $user_type_id,
            ])->get();
            $retrieveLMSPostComments        =   $retrieveLMSPostComments->where([
                'posted_by'    =>  $user_type,
                'posted_by_id' =>  $user_type_id,
            ])->get();

            return view('mobile.pages.LMS.posts',[
                'retrieveLMSPost'         =>  $retrieveLMSPost,
                'retrieveLMSPostComments' =>  $retrieveLMSPostComments,
                'sid'                     =>  $sid,
                'class_id'                =>  $cid,
                'secId'                   =>  $secId,
            ]);
        }
        elseif($auth_user_type=="parent")
        {
            $allSubjects    =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
                ->where([
                    'link.acc_session_id'   =>  $this->currentSessionId,
                    'link.class_id'         =>  $cid,
                    'stt.subject_id'        =>  $sid,
                    'link.deleted_at'       =>  null,
                    'sub.deleted_at'        =>  null,
                    'stt.section_id'        =>  $secId,
                ])
                ->distinct('stt.subject_id')
                ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit')
                ->first();
            //dd($allSubjects);
            $user_type    =  "teacher";
            if ($allSubjects)
            {
                $user_type_id = $allSubjects->teacher_id;
            }
            else{
                $user_type_id = null;
            }

            $retrieveLMSPost                =   $retrieveLMSPost->where([
//                'posted_by'    =>  $user_type,
//                'posted_by_id' =>  $user_type_id,
            ])->get();


            $retrieveLMSPostComments        =   $retrieveLMSPostComments->where([
//                'posted_by'    =>  $user_type,
//                'posted_by_id' =>  $user_type_id,
            ])->get();

            return view('mobile.pages.LMS.posts',[
                'retrieveLMSPost'         =>  $retrieveLMSPost,
                'retrieveLMSPostComments' =>  $retrieveLMSPostComments,
                'sid'                     =>  $sid,
                'class_id'                =>  $cid,
                'secId'                   =>  $secId,
            ]);
        }
        else
        {
            dd("other");
        }
    }

    //comment
    public function lmsPostsComment($id)
    {
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $retrieveLMSPostComments = [];

        $retrieveLMSPostComments = LMSPostComment::where(['post_id' => $id]);

        if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher"))
        {
            $retrieveLMSPostComments        =   $retrieveLMSPostComments->get();
            return view('mobile.pages.LMS.comment',[
                'retrieveLMSPostComments' =>  $retrieveLMSPostComments,
//                'sid'                     =>  $sid,
//                'class_id'                =>  $cid,
//                'secId'                   =>  $secId,
                'post_id' => $id
            ]);
        }
        elseif($auth_user_type=="student"){
            //section teacher contents
            $allSubjects    =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
                ->where([
                    'link.acc_session_id'   =>  $this->currentSessionId,
//                    'link.class_id'         =>  $cid,
//                    'stt.subject_id'        =>  $sid,
                    'link.deleted_at'       =>  null,
                    'sub.deleted_at'        =>  null,
//                    'stt.section_id'        =>  $secId,
                ])
                ->distinct('stt.subject_id')
                ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit')
                ->first();
            //dd($allSubjects);
            $user_type    =  "teacher";
            if ($allSubjects)
            {
                $user_type_id = $allSubjects->teacher_id;
            }
            else{
                $user_type_id = null;
            }

            $retrieveLMSPostComments        =   $retrieveLMSPostComments->where([
                'posted_by'    =>  $user_type,
                'posted_by_id' =>  $user_type_id,
            ])->get();

            return view('mobile.pages.LMS.comment',[
                'retrieveLMSPostComments' =>  $retrieveLMSPostComments,
//                'sid'                     =>  $sid,
//                'class_id'                =>  $cid,
//                'secId'                   =>  $secId,
                'post_id' =>$id
            ]);
        }
        elseif($auth_user_type=="parent")
        {
            $allSubjects    =   DB::table('subjects as sub')
                ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
                ->where([
                    'link.acc_session_id'   =>  $this->currentSessionId,
//                    'link.class_id'         =>  $cid,
//                    'stt.subject_id'        =>  $sid,
                    'link.deleted_at'       =>  null,
                    'sub.deleted_at'        =>  null,
//                    'stt.section_id'        =>  $secId,
                ])
                ->distinct('stt.subject_id')
                ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit')
                ->first();
            //dd($allSubjects);
            $user_type    =  "teacher";
            if ($allSubjects)
            {
                $user_type_id = $allSubjects->teacher_id;
            }
            else{
                $user_type_id = null;
            }

            $retrieveLMSPostComments        =   $retrieveLMSPostComments->get();
//            dd($retrieveLMSPostComments);

            return view('mobile.pages.LMS.comment',[
//                'retrieveLMSPost'         =>  $retrieveLMSPost,
                'retrieveLMSPostComments' =>  $retrieveLMSPostComments,
//                'sid'                     =>  $sid,
//                'class_id'                =>  $cid,
//                'secId'                   =>  $secId,
                'post_id' => $id
            ]);
        }
        else
        {
            dd("other");
        }

        return view('mobile.pages.LMS.comment');
    }

    //quiz list
    public function lmsQuizList($sid,$cid,$secId=null)
    {
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);

            $allCategories  =   LMSQuestionBankCategory::where([
                'subject_id'  =>  $sid,
                'class_id'      =>  $cid,
                'status'      =>  'active',
                /*'created_by'    =>  $auth_user->user_type,
                'created_by_id' =>  $auth_user->user_id,*/
                'deleted_at' =>  null,
            ])
                ->orderBy('title','ASC');
            //->get();
            //dd($allCategories);

            $allQuiz        =   LMSQuiz::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
                'deleted_at'    =>  null,
                /*'created_by'    =>  $auth_user->user_type,
                'created_by_id' =>  $auth_user->user_id,*/
                'acc_session_id'    =>  $this->currentSessionId,
            ]);
            //->get();

            $quizSelectedCategory   =   DB::table('l_m_s_quizzes as quiz')
                ->join('l_m_s_quiz_question_categories as cat','quiz.id','=','cat.quiz_id')
                ->where([
                    'quiz.subject_id'   =>  $sid,
                    'quiz.class_id'      =>  $cid,
                    'quiz.deleted_at'   =>  null,
                    /*'quiz.created_by'    =>  $auth_user->user_type,
                    'quiz.created_by_id' =>  $auth_user->user_id,*/
                    'quiz.acc_session_id'    =>  $this->currentSessionId,
                ])
                ->select('*');
            //->get();

            $quizQuestionDistribution   =   DB::table('l_m_s_quizzes as quiz')
                ->join('l_m_s_quiz_question_distributions as dis','quiz.id','=','dis.quiz_id')
                ->where([
                    'quiz.subject_id'   =>  $sid,
                    'quiz.class_id'      =>  $cid,
                    'quiz.deleted_at'   =>  null,
                    /*'quiz.created_by'    =>  $auth_user->user_type,
                    'quiz.created_by_id' =>  $auth_user->user_id,*/
                    'quiz.acc_session_id'    =>  $this->currentSessionId,
                    'dis.deleted_at'    =>  null,
                ])
                ->orderBy('dis.mark','ASC')
                ->select('*');
            //->get();

            $categoryMarkCount  =   DB::table('l_m_s_question_bank_categories as cat')
                ->join('l_m_s_question_bank_questions as qn','cat.id','=','qn.qbCategory_id')
                ->where([
                    'cat.subject_id'   =>  $sid,
                    'cat.class_id'      =>  $cid,
                    'cat.deleted_at'   =>  null,
                    'qn.deleted_at'    =>  null,
                    /*'cat.created_by'    =>  $auth_user->user_type,
                    'cat.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select(DB::raw('count(mark) as totMark,mark,cat.id as catId'))
                ->groupBy(['qn.qbCategory_id','qn.mark']);
            //->get();

            $allFileType       =   FileType::where('status','active')->orderBy('file_type','ASC')->get();

            $allGrades      =   Grade::where([
                'status'    => 'active',
                'acc_session_id'    =>  $this->currentSessionId,
            ])->get();

            $assessmentAll  =   DB::table('assessment_category as cat')
                ->join('assessments as ass','cat.id','=','ass.assessment_category_id')
                ->where([
                    'ass.applies_to'  =>  'all',
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'cat.acc_session_id'    =>  $this->currentSessionId,
                ])
                ->orderBy('ass.name','ASC')
                ->select('*','ass.id as assId')
                ->get();

            $assessmentSection  =   DB::table('assessment_category as cat')
                ->join('assessments as ass','cat.id','=','ass.assessment_category_id')
                ->join('assessment_applies as app','ass.id','=','app.assessment_id')
                ->where([
                    'ass.applies_to'        =>  'section',
                    'app.type'        =>  'section',
                    'app.type_id'     =>  $secId,
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'cat.acc_session_id'    =>  $this->currentSessionId,
                ])
                ->orderBy('ass.name','ASC')
                ->select('*','ass.id as assId')
                ->get();

            $assessmentSubject  =   DB::table('assessment_category as cat')
                ->join('assessments as ass','cat.id','=','ass.assessment_category_id')
                ->join('assessment_applies as app','ass.id','=','app.assessment_id')
                ->where([
                    'ass.applies_to'        =>  'subject',
                    'app.type'        =>  'subject',
                    'app.type_id'     =>  $sid,
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'cat.acc_session_id'    =>  $this->currentSessionId,
                ])
                ->orderBy('ass.name','ASC')
                ->select('*','ass.id as assId')
                ->get();
            $assessmentClass  =   DB::table('assessment_category as cat')
                ->join('assessments as ass','cat.id','=','ass.assessment_category_id')
                ->join('assessment_applies as app','ass.id','=','app.assessment_id')
                ->where([
                    'ass.applies_to'        =>  'class',
                    'app.type'        =>  'class',
                    'app.type_id'     =>  $cid,
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'cat.acc_session_id'    =>  $this->currentSessionId,
                ])
                ->orderBy('ass.name','ASC')
                ->select('*','ass.id as assId')
                ->get();
            //dd($assessmentClass);
            $assessmentSectionSubject   =   [];
            if ($assessmentSection->isNotEmpty()){
                if ($assessmentSectionSubject<>null) {
                    $assessmentSectionSubject = $assessmentSectionSubject->merge($assessmentSection);
                }
                else{
                    $assessmentSectionSubject = $assessmentSection;
                }
            }
            if ($assessmentSubject->isNotEmpty()){
                if ($assessmentSectionSubject<>null) {
                    $assessmentSectionSubject = $assessmentSectionSubject->merge($assessmentSubject);
                }
                else{
                    $assessmentSectionSubject = $assessmentSubject;
                }
            }
            if ($assessmentClass->isNotEmpty()){
                if ($assessmentSectionSubject<>null) {
                    $assessmentSectionSubject = $assessmentSectionSubject->merge($assessmentClass);
                }
                else{
                    $assessmentSectionSubject = $assessmentClass;
                }
            }

            //dd($myClassSections);


            //if core subject then section students show
            //else elective subjects then students allotted show

            //dd($subjectImage);

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if ($auth_user_type=="teacher"){
                    $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();

                    $allQuiz        =   $allQuiz->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $allCategories  =   $allCategories->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $quizSelectedCategory   =   $quizSelectedCategory->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $quizQuestionDistribution   =   $quizQuestionDistribution->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $categoryMarkCount  =   $categoryMarkCount->where([
                        'cat.created_by'    =>  $auth_user->user_type,
                        'cat.created_by_id' =>  $auth_user->user_id,
                    ])->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->count();

                    $checkLinkAssessment    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentCount;$i++)
                    {
                        $checkLinkAssessment[$i]['type']    =   "quiz";
                    }

                    $checkLinkAssessmentWorkCount    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->count();

                }
                else
                {
                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
                    $quizSelectedCategory           =   $quizSelectedCategory->get();
                    $quizQuestionDistribution       =   $quizQuestionDistribution->get();
                    $categoryMarkCount              =   $categoryMarkCount->get();
                    $allQuiz                        =   $allQuiz->get();
                    $allCategories                  =   $allCategories->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->count();

                    $checkLinkAssessment    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentCount;$i++){
                        $checkLinkAssessment[$i]['type']    =   "quiz";
                    }

                }
                return view('mobile.pages.LMS.quiz_dash',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $assessmentAll,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'allCategories'                  =>  $allCategories,
                    'allQuiz'                        =>  $allQuiz,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId
                ]);
            }
            elseif($auth_user_type=="student")
            {
                dd('not allowed');
            }
            else if ($auth_user_type=="parent")
            {
                $allSubjects    =   DB::table('subjects as sub')
                    ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                    ->join('section_time_tables as stt','link.subject_id','=','stt.subject_id')
                    ->where([
                        'link.acc_session_id'   =>  $this->currentSessionId,
                        'link.class_id'         =>  $cid,
                        'stt.subject_id'        =>  $sid,
                        'link.deleted_at'       =>  null,
                        'sub.deleted_at'        =>  null,
                        'stt.section_id'        =>  $secId,
                    ])
                    ->distinct('stt.subject_id')
                    ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type','sub.code','sub.credit')
                    ->first();
                //dd($allSubjects);

                $allQuiz        =   $allQuiz->where([
//                    'created_by'    =>  $auth_user->user_type,
//                    'created_by_id' =>  $auth_user->user_id,
                    'status'        =>  "live",
                ])->get();


                $attempt = LMSQuizAttempt::where(['student_id' => Session::get('stdId')])->orderBy('quiz_id')->get();


                return view('mobile.pages.LMS.quiz_dash',[
                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $assessmentAll,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'allCategories'                  =>  $allCategories,
                    'allQuiz'                        =>  $allQuiz,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'attempt' => $attempt
                ]);
            }
            else{
                dd("other");
            }
        }
        else{
            return redirect()->back();
        }
    }

    //get single quiz detail
    public function singleQuizDetail($qId)
    {
        $lmsQuiz = LMSQuiz::where(['id' => $qId])->first();
        $auth_user_type = Auth::user()->user_type;

        if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher"))
        {
            //$studentId       =  AdmittedStudent::first()->id;
//            return redirect()->back()->with('error', "Only student can submit");
        }
        elseif ($auth_user_type=="student")
        {
            $studentId       =  $auth_user_type;
        }
        elseif($auth_user_type == "parent")
        {
            $auth_user_id = Session::get('stdId');
            $studentId       =  $auth_user_id;
        }
        else
        {
            dd('other');
        }

        $marks = 0;
        $check = LMSQuizAttempt::where(['quiz_id' => $qId,'student_id' => $studentId]);

        if($check->exists())
        {
            $marks = $check->sum('marks_obtained');
            $attempt = 1;
        }
        else
        {
            $attempt = 0;
        }

        $data = [
            'lmsQuiz' => $lmsQuiz,
            'attempt' => $attempt,
            'studentId' => $studentId,
            'marks' => $marks
        ];

        return view('mobile.pages.LMS.quiz_details',$data);
    }

    //attempt quiz page
    public function attemptLmsQuiz($quizId)
    {
        $checkQuiz = LMSQuiz::findOrFail($quizId);

        if($checkQuiz->status == "live")
        {
            $auth_user       =   Auth::user();
            $auth_user_type  =   $auth_user->user_type;
            //dd($auth_user_type);
            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher"))
            {
                //$studentId       =  AdmittedStudent::first()->id;
                return redirect()->back()->with('error', "Only student can submit");
            }
            elseif ($auth_user_type=="student")
            {
                $auth_user_id    =  $auth_user->user_id;
                $studentId       =  $auth_user_id;
            }
            elseif($auth_user_type == "parent")
            {
                $auth_user_id = Session::get('stdId');
                $studentId       =  $auth_user_id;
            }
            else
            {
                dd('other');
            }

            $alreadySaved   =   0;
            $attempted      =   0;
            if (LMSQuizAttempt::where([
                'quiz_id' => $quizId,
                'student_id' => $studentId,
            ])->exists()) {
                if (LMSQuizStudentAnswer::where([
                    'quiz_id' => $quizId,
                    'student_id' => $studentId,
                ])->exists()) {
                    $attempted = 1;
                } else {
                    $attempted = 0;
                }

                $questionDistribution = DB::table('l_m_s_quiz_question_distributions as qnDis')
                    ->where([
                        'qnDis.quiz_id' => $quizId,
                        'qnDis.deleted_at' => null
                    ])
                    ->orderBy('mark', 'ASC')
                    ->get();

                $retrieveQuizQuestion = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->where([
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at' => null
                    ])
                    ->select('*')
                    ->get();

                $retrieveQuizQuestionAnswers = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->join('l_m_s_question_bank_answers as ans'                                                                           , 'qn.id', '=', 'ans.qn_id')
                    ->where([
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at' => null,
                        'ans.deleted_at' => null
                    ])
                    ->where('qn.qn_type', '<>', 'blank')
                    ->select('ans.*')
                    ->orderBy(DB::raw('RAND()'))
                    ->get();

                $retrieveQuizQuestionAnswersBlank = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->join('l_m_s_question_bank_answers as ans', 'qn.id', '=', 'ans.qn_id')
                    ->where([
                        'qn.qn_type' => 'blank',
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at' => null,
                        'ans.deleted_at' => null,
                    ])
                    ->select('ans.*')
                    ->orderBy('ans.id', 'ASC')
                    ->get();

                $alreadySaved = 1;
//                dd($retrieveQuizQuestion);
            }
            else
            {
                $questionDistribution = DB::table('l_m_s_quiz_question_distributions as qnDis')
                    ->where([
                        'qnDis.quiz_id' => $quizId,
                        'qnDis.deleted_at' => null
                    ])
                    ->orderBy('mark', 'ASC')
                    ->get();

                $retrieveRandQuizQuestion = DB::table('l_m_s_quiz_selected_questions as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.qn_id')
                    ->where([
                        'selQn.quiz_id' => $quizId,
                        'qn.deleted_at' => null
                    ])
                    ->select('*')
                    ->orderBy(DB::raw('RAND()'))
                    ->get();

                foreach ($questionDistribution as $singleCategoryMarkCount) {
                    $sl = 0;
                    foreach ($retrieveRandQuizQuestion as $singleRandomQuestion) {
                        if ($singleRandomQuestion->mark == $singleCategoryMarkCount->mark) {
                            $sl++;
                            if ($sl <= $singleCategoryMarkCount->required_question) {
                                $qnForStudent = new LMSQuizAttempt;
                                $qnForStudent->quiz_id = $quizId;
                                $qnForStudent->student_id = $studentId;
                                $qnForStudent->question_id = $singleRandomQuestion->id;
                                $qnForStudent->save();
                            }
                        }
                    }
                }

                $alreadySaved = 0;

                $retrieveQuizQuestion = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->where([
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at' => null
                    ])
                    ->select('*')
                    ->get();

                $retrieveQuizQuestionAnswers = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->join('l_m_s_question_bank_answers as ans', 'qn.id', '=', 'ans.qn_id')
                    ->where([
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at' => null,
                        'ans.deleted_at' => null
                    ])
                    ->where('qn.qn_type', '<>', 'blank')
                    ->select('ans.*')
                    ->orderBy(DB::raw('RAND()'))
                    ->get();

                $retrieveQuizQuestionAnswersBlank = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->join('l_m_s_question_bank_answers as ans', 'qn.id', '=', 'ans.qn_id')
                    ->where([
                        'qn.qn_type' => 'blank',
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at' => null,
                        'ans.deleted_at' => null
                    ])
                    ->select('ans.*')
                    ->orderBy('qn.id', 'ASC')
                    ->get();
            }

            return view('mobile.pages.LMS.start_quiz', [
                'quizTitle'                         => $checkQuiz->quizTitle,
                'quizId'                            => $quizId,
                'retrieveQuizQuestion'              => $retrieveQuizQuestion,
                'questionDistribution'              => $questionDistribution,
                'alreadySaved'                      => $alreadySaved,
                'studentId'                         => $studentId,
                'retrieveQuizQuestionAnswers'       => $retrieveQuizQuestionAnswers,
                'retrieveQuizQuestionAnswersBlank'  => $retrieveQuizQuestionAnswersBlank,
                'attempted'                         => $attempted,
            ]);
        }
        else{
            return redirect()->route('lms-subject-view',[$checkQuiz->subject_id])->with('error','Quiz is not online');
        }

//        return view('mobile.pages.LMS.start_quiz');
    }

    //attempt quiz
    public function attemptQuiz(Request $request)
    {
//        dd($request->all());
        if (LMSQuizStudentAnswer::where([
            'quiz_id'    => $request->quizId,
            'student_id' => $request->studentId,
        ])->exists()) {
            return redirect()->back()->with('error', 'Already attempted the Quiz');
        } else {
            $studentQuizQuestions = LMSQuizAttempt::where([
                'quiz_id'    => $request->quizId,
                'student_id' => $request->studentId,
            ])
                ->select('question_id','id')
                ->get();
            $count = 0;
            foreach ($studentQuizQuestions as $singleQuestion) {
                if ($request->answers){
                    foreach ($request->answers as $qnId => $value) {
                        if ($singleQuestion->question_id == $qnId) {
                            //check qn type
                            $checkQnType = LMSQuestionBankQuestion::findOrFail($singleQuestion->question_id);
                            $checkQnType = $checkQnType->qn_type;

                            if ($value != null)
                            {
                                if (is_array($value))
                                {
                                    $c = 0;
                                    if ($checkQnType == 'checkbox')
                                    {
                                        $allAnswers     =   LMSQuestionBankAnswer::where('qn_id',$qnId)->get();
                                        $countCorrectAnswers     =   LMSQuestionBankAnswer::where([
                                            'qn_id'   => $qnId,
                                            'correct' => 1,
                                        ])->count();
                                        $countCorrect   = 0;
                                        $countIncorrect = 0;
                                        foreach ($allAnswers as $singleAnswers){
                                            foreach ($value as $k => $v) {
                                                if ($singleAnswers->id==$v){
                                                    if ($v != null) {
                                                        if ($singleAnswers->correct==1){
                                                            $countCorrect++;
                                                        }
                                                        else{
                                                            $countIncorrect++;
                                                        }
                                                        $c = 1;
                                                        $saveStudentAnswer = new LMSQuizStudentAnswer;
                                                        $saveStudentAnswer->quiz_id     =    $request->quizId;
                                                        $saveStudentAnswer->qn_id       =    $qnId;
                                                        $saveStudentAnswer->student_id  =    $request->studentId;
                                                        $saveStudentAnswer->answer_id   =    $v;
                                                        $saveStudentAnswer->answer      =    null;
                                                        $saveStudentAnswer->save();
                                                    }
                                                }
                                            }
                                        }

                                        $quizDetail = LMSQuiz::findOrFail($request->quizId);
//                                        dd($quizDetail);
                                        if ($quizDetail->score_based == 1)
                                        {
                                            $questionMark = LMSQuestionBankQuestion::findOrFail($singleQuestion->question_id);
                                            /*$totCorrectAnswer   =   LMSQuestionBankAnswer::where([
                                                'correct'   =>  1,
                                                'qn_id'     =>  $qnId
                                            ])->count();*/

                                            if ($quizDetail->partial_score == 1)
                                            {
                                                if ($quizDetail->negative_score == 1)
                                                {
                                                    if (($countCorrectAnswers == $countCorrect)&&($countIncorrect==0))
                                                    {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                    else
                                                    {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
//                                                        dd($markSecured,$questionMark->mark);
                                                        //$markSecured->marks_obtained = -($questionMark->mark) * ($quizDetail->negative_point_numerator / $quizDetail->negative_point_denomenator);
                                                        $markSecured->marks_obtained = (($questionMark->mark/$countCorrectAnswers)*$countCorrect)-(($questionMark->mark/$countCorrectAnswers)*$countIncorrect);
                                                        $markSecured->update();
                                                    }
                                                } elseif ($quizDetail->negative_score == 0)
                                                {
                                                    if ($countCorrectAnswers == $countCorrect)
                                                    {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                    else{
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = ($questionMark->mark/$countCorrectAnswers)*$countCorrect;
                                                        $markSecured->update();
                                                    }
                                                }
                                            }
                                            elseif ($quizDetail->partial_score == 0) {
                                                if ($quizDetail->negative_score == 1) {
                                                    if ($countCorrectAnswers == $countCorrect) {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                    elseif ($countCorrectAnswers != $countCorrect){
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = -($questionMark->mark) * ($quizDetail->negative_point_numerator / $quizDetail->negative_point_denomenator);
                                                        $markSecured->update();
                                                    }
                                                } elseif ($quizDetail->negative_score == 0) {
                                                    if ($countCorrectAnswers == $countCorrect) {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                    else{
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = 0;
                                                        $markSecured->update();
                                                    }
                                                }
                                            }
                                        }
                                    }

                                    if ($checkQnType == 'blank') {
                                        $allAnswers     =   LMSQuestionBankAnswer::where('qn_id',$qnId)->get();
                                        $countCorrectAnswers     =   LMSQuestionBankAnswer::where([
                                            'qn_id'   => $qnId
                                        ])->count();
                                        $countCorrect   = 0;
                                        $countIncorrect = 0;
                                        foreach ($allAnswers as $singleAnswers){
                                            foreach ($value as $k => $v) {
                                                if ($singleAnswers->id==$k){
                                                    if ($v != null) {
                                                        if ($singleAnswers->answer==$v){
                                                            $countCorrect++;
                                                        }
                                                        else{
                                                            $countIncorrect++;
                                                        }
                                                        $c = 1;
                                                        $saveStudentAnswer = new LMSQuizStudentAnswer;
                                                        $saveStudentAnswer->quiz_id     =    $request->quizId;
                                                        $saveStudentAnswer->qn_id       =    $qnId;
                                                        $saveStudentAnswer->student_id  =    $request->studentId;
                                                        $saveStudentAnswer->answer_id   =    $k;
                                                        $saveStudentAnswer->answer      =    $v;
                                                        $saveStudentAnswer->save();
                                                    }
                                                }
                                            }
                                        }

                                        $quizDetail = LMSQuiz::findOrFail($request->quizId);
                                        if ($quizDetail->score_based == 1) {
                                            $questionMark = LMSQuestionBankQuestion::findOrFail($singleQuestion->question_id);
                                            if ($quizDetail->partial_score == 1) {
                                                if ($quizDetail->negative_score == 1) {
                                                    if ($countCorrectAnswers == $countCorrect) {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                    else{
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = (($questionMark->mark/$countCorrectAnswers)*$countCorrect)-(($questionMark->mark/$countCorrectAnswers)*$countIncorrect);
                                                        $markSecured->update();
                                                    }
                                                } elseif ($quizDetail->negative_score == 0) {
                                                    if ($countCorrectAnswers == $countCorrect) {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                    else{
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = ($questionMark->mark/$countCorrectAnswers)*$countCorrect;
                                                        $markSecured->update();
                                                    }
                                                }
                                            }
                                            elseif ($quizDetail->partial_score == 0) {
                                                if ($quizDetail->negative_score == 1) {
                                                    if ($countCorrectAnswers == $countCorrect) {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                    elseif ($countCorrectAnswers != $countCorrect){
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = -($questionMark->mark) * ($quizDetail->negative_point_numerator / $quizDetail->negative_point_denomenator);
                                                        $markSecured->update();
                                                    }
                                                } elseif ($quizDetail->negative_score == 0) {
                                                    if ($countCorrectAnswers == $countCorrect) {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                }
                                            }
                                        }

                                    }

                                } else {
                                    $count++;
                                    $saveStudentAnswer = new LMSQuizStudentAnswer;
                                    $saveStudentAnswer->quiz_id     =   $request->quizId;
                                    $saveStudentAnswer->qn_id       =   $qnId;
                                    $saveStudentAnswer->student_id  =   $request->studentId;
                                    if (($checkQnType == 'multiple') || ($checkQnType == 'trueFalse')) {
                                        $saveStudentAnswer->answer_id   =   $value;
                                        $saveStudentAnswer->answer      =   null;

                                        $quizDetail = LMSQuiz::findOrFail($request->quizId);
                                        if ($quizDetail->score_based == 1) {
                                            //retrieve question answers
                                            $retrieveQuestionsAnswers = LMSQuestionBankAnswer::where('qn_id', $qnId)->get();
                                            $correct = 0;
                                            foreach ($retrieveQuestionsAnswers as $singleAnswer) {
                                                if (($singleAnswer->id == $value) && ($singleAnswer->correct == 1)) {
                                                    $correct = 1;
                                                } elseif (($singleAnswer->id == $value) && ($singleAnswer->correct == 0)) {
                                                    $correct = -1;
                                                }
                                            }

                                            $questionMark = LMSQuestionBankQuestion::findOrFail($singleQuestion->question_id);
                                            if ($quizDetail->negative_score == 1) {
                                                if ($correct == 1) {
                                                    $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                    $markSecured->marks_obtained = $questionMark->mark;
                                                    $markSecured->update();
                                                } elseif ($correct == -1) {
                                                    $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                    $markSecured->marks_obtained = -($questionMark->mark) * ($quizDetail->negative_point_numerator / $quizDetail->negative_point_denomenator);
                                                    $markSecured->update();
                                                }
                                            } elseif ($quizDetail->negative_score == 0) {
                                                if ($correct == 1) {
                                                    $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                    $markSecured->marks_obtained = $questionMark->mark;
                                                    $markSecured->update();
                                                } //elseif ($correct == -1) {do nothing }
                                            }
                                        } //elseif ($quizDetail->score_based == 0) {/*do nothing*/}


                                    } elseif ($checkQnType == 'essay') {
                                        $saveStudentAnswer->answer_id = null;
                                        $saveStudentAnswer->answer    = $value;
                                    }
                                    elseif ($checkQnType == 'document'){
                                        $filenameWithExt    =   $value->getClientOriginalName();
                                        //get file name
                                        $filename   =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
                                        //get file extension
                                        $extension  =   $value->getClientOriginalExtension();
                                        //file name with date, to be stored in database
                                        $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
                                        //upload image to public/attachments folder
                                        if ($value->storeAs('public/LMS/Quiz',$fileNameToStore)){
                                            $saveStudentAnswer->answer_id = null;
                                            $saveStudentAnswer->answer    = $fileNameToStore;
                                        }
                                    }
                                    $saveStudentAnswer->save();


                                }
                            }
                        }
                    }
                }
            }

            return redirect()->route('get-lms-quiz-complete',[$request->quizId,$request->studentId]);
//            return redirect()->back()->with('success', 'You have successfully submitted the quiz');
        }
    }

    //quiz complete thank you
    public function quizCompleted($quizId,$stdId)
    {
        $data = [
            'lmsQuizId' => $quizId,
            'studentId' => $stdId
        ];
        return view('mobile.pages.LMS.quiz_thankyou',$data);
    }

    //view attempted quiz student
    public function attemptedQuizView($quizId,$studentId)
    {
        $retrieveQuizDetail =   LMSQuiz::findOrFail($quizId);

        $retrieveStudentAnswers =   LMSQuizStudentAnswer::where([
            'quiz_id'     =>  $quizId,
            'student_id'  =>  $studentId,
            'deleted_at' => null
        ])->get();

        $questionDistribution   =   DB::table('l_m_s_quiz_question_distributions as qnDis')
            ->where([
                'qnDis.quiz_id'   =>  $quizId,
                'qnDis.deleted_at' => null
            ])
            ->orderBy('mark','ASC')
            ->get();

        $retrieveQuizQuestion =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->where([
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId,
                'qn.deleted_at' => null
            ])
            ->select('*')
            ->get();

        $retrieveQuizQuestionAnswers =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->join('l_m_s_question_bank_answers as ans','qn.id','=','ans.qn_id')
            ->where([
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId,
                'qn.deleted_at' => null,
                'ans.deleted_at' => null
            ])
            ->where('qn.qn_type','<>','blank')
            ->select('ans.*')
            ->orderBy('ans.answer','ASC')
            //->orderBy(DB::raw('RAND()'))
            ->get();

        $retrieveQuizQuestionAnswersBlank =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->join('l_m_s_question_bank_answers as ans','qn.id','=','ans.qn_id')
            ->where([
                'qn.qn_type'        =>  'blank',
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId,
                'qn.deleted_at' => null,
                'ans.deleted_at' => null
            ])
            ->select('ans.*')
            ->orderBy('ans.id','ASC')
            ->get();

        return view('mobile.pages.LMS.quiz_attempted_student',[
            'quizId'                            =>  $quizId,
            'retrieveQuizQuestion'              =>  $retrieveQuizQuestion,
            'questionDistribution'              =>  $questionDistribution,
            'studentId'                         =>  $studentId,
            'retrieveQuizQuestionAnswers'       =>  $retrieveQuizQuestionAnswers,
            'retrieveQuizQuestionAnswersBlank'  =>  $retrieveQuizQuestionAnswersBlank,
            'retrieveStudentAnswers'            =>  $retrieveStudentAnswers,
            'retrieveQuizDetail'                =>  $retrieveQuizDetail,
        ]);

    }

    //view student list quiz teacher
    public function studentListQuiz($quizId)
    {
        $allAttemptedQuiz   =   LMSQuizStudentAnswer::where('quiz_id',$quizId)->distinct('student_id')->select('student_id')->get();
        $attempt = LMSQuizAttempt::where(['quiz_id' => $quizId])->get();
        foreach ($allAttemptedQuiz as $key=>$sinStud)
        {
            $allAttemptedQuiz[$key]['student_detail']   =   MyHelper::singleUserDetail($sinStud->student_id,"student");
        }

        $quiz = LMSQuiz::where(['id' => $quizId])->pluck('total_score')->first();
        $quiz_details = LMSQuiz::where(['id' => $quizId])->first();
        return view('mobile.pages.LMS.quiz_played_list',[
            'allAttemptedQuiz'  =>  $allAttemptedQuiz,
            'quizId'            =>  $quizId,
            'attempt' => $attempt,
            'quiz' => $quiz,
            'quiz_details' => $quiz_details
        ]);
    }

    //evaluate quiz teacher
    public function evaluateQuizTeacher($quizId,$studentId)
    {
        $retrieveQuizDetail =   LMSQuiz::findOrFail($quizId);

        $retrieveStudentAnswers =   LMSQuizStudentAnswer::where([
            'quiz_id'     =>  $quizId,
            'student_id'  =>  $studentId,
            'deleted_at' => null
        ])->get();

        //dd($retrieveStudentAnswers);

        $questionDistribution   =   DB::table('l_m_s_quiz_question_distributions as qnDis')
            ->where([
                'qnDis.quiz_id'   =>  $quizId,
                'qnDis.deleted_at' => null
            ])
            ->orderBy('mark','ASC')
            ->get();

        $retrieveQuizQuestion =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->where([
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId,
                'qn.deleted_at' => null
            ])
            ->select('*','selQn.id as attemptQnId')
            ->get();

        $retrieveQuizQuestionAnswers =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->join('l_m_s_question_bank_answers as ans','qn.id','=','ans.qn_id')
            ->where([
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId,
                'qn.deleted_at' => null
            ])
            ->where('qn.qn_type','<>','blank')
            ->select('ans.*')
            ->orderBy('ans.answer','ASC')
            //->orderBy(DB::raw('RAND()'))
            ->get();
        //dd($retrieveQuizQuestion);

        $retrieveQuizQuestionAnswersBlank =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->join('l_m_s_question_bank_answers as ans','qn.id','=','ans.qn_id')
            ->where([
                'qn.qn_type'        =>  'blank',
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId,
                'qn.deleted_at' => null
            ])
            ->select('ans.*')
            ->orderBy('ans.id','ASC')
            ->get();



        return view('mobile.pages.LMS.quiz_evaluate_student',[
            'quizId'                            =>  $quizId,
            'retrieveQuizQuestion'              =>  $retrieveQuizQuestion,
            'questionDistribution'              =>  $questionDistribution,
            'studentId'                         =>  $studentId,
            'retrieveQuizQuestionAnswers'       =>  $retrieveQuizQuestionAnswers,
            'retrieveQuizQuestionAnswersBlank'  =>  $retrieveQuizQuestionAnswersBlank,
            'retrieveStudentAnswers'            =>  $retrieveStudentAnswers,
            'retrieveQuizDetail'                =>  $retrieveQuizDetail,
        ]);
    }

    //delete lecture
    public function deleteLecture(Request $request)
    {
//        dd($request->all());
        if (LMSLecture::findOrFail($request->lectureId)->delete())
        {
            return response()->json([
                'status'         =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }
    }

    //add homework teacher
    public function addLmsHomework($sid,$cid,$secId=null)
    {
        $allFileType = FileType::where('status','active')->orderBy('file_type','ASC')->get();

        $allGrades = Grade::where(['status' => 'active','acc_session_id' => $this->currentSessionId])->get();

        $data = [
            'allGrades'   => $allGrades,
            'allFileType' => $allFileType,
            'sid'         => $sid,
            'class_id'    => $cid,
            'secId'       => $secId
        ];
        return view('mobile.pages.LMS.add_homework',$data);
    }

    //add assignment teacher
    public function addLmsAssignment($sid,$cid,$secId=null)
    {
        $allFileType = FileType::where('status','active')->orderBy('file_type','ASC')->get();

        $allGrades = Grade::where(['status' => 'active','acc_session_id' => $this->currentSessionId])->get();

        $data = [
            'allGrades'   => $allGrades,
            'allFileType' => $allFileType,
            'sid'         => $sid,
            'class_id'    => $cid,
            'secId'       => $secId
        ];
        return view('mobile.pages.LMS.add_assignment',$data);
    }

    //save homework teacher
    public function saveLmsHomework(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'title'             =>  'required',
            'description'       =>  'required',
            'assSubmitType'     =>  'required',
            'availableFromDate' =>  'required',
            'availableFromTime' =>  'required',
            'availableToDate'   =>  'required',
            'availableToTime'   =>  'required',
        ]);
        if ($request->scoreBased=='yes'){
            $request->validate([
                'scoretot'  =>  'required',
                'gradings'  =>  'required'
            ]);
            if ($request->gradings=='grades'){
                $request->validate([
                    'grades'  =>  'required'
                ]);
            }
        }

        if ($request->assSubmitType=='online'){
            $request->validate([
                'assWordLimit'  =>  'required',
            ]);
        }
        if ($request->assSubmitType=='file_upload'){
            $request->validate([
                'assFileSize'   =>  'required',
                'assMaxAttach'  =>  'required',
                'fileType'          =>  'required',
            ]);
        }

        $newLMSAssignment   =   new LMSAssignment;
//        $user   =   MyHelper::loginUserDetails();
        $user   =   Auth::user();
//        dd($user);
        $newLMSAssignment->created_by      =   $user->user_type;
        $newLMSAssignment->created_by_id   =   $user->user_id;
//        $newLMSAssignment->created_by_id   =   $user->user_id;
        $newLMSAssignment->acc_session_id           =   $this->currentSessionId;
        $newLMSAssignment->subject_id               =   $request->subjectId;
        $newLMSAssignment->class_id                 =   $request->classId;
        if ($request->exists('type')){
            $newLMSAssignment->type     =   $request->type;
        }
        $newLMSAssignment->title                    =   $request->title;
        $newLMSAssignment->description              =   $request->description;
        if ($request->assSubmitType=='online'){
            $newLMSAssignment->online_submit            =   1;
            $newLMSAssignment->word_limit               =   $request->assWordLimit;
        }
        elseif ($request->assSubmitType=='file_upload'){
            $newLMSAssignment->file_upload              =   1;
            $newLMSAssignment->file_size                =   $request->assFileSize;
            $newLMSAssignment->max_attachment           =   $request->assMaxAttach;
        }
        if ($request->scoreBased=='yes'){
            $newLMSAssignment->score              =   $request->scoretot;
            $newLMSAssignment->grade_scale_type   =   $request->gradings;
            if ($request->gradings=='grades'){
                $newLMSAssignment->grade_scale_id           =   $request->grades;
            }
        }
        $newLMSAssignment->available_date           =   $request->availableFromDate;
        $newLMSAssignment->available_time           =   $request->availableFromTime;
        $newLMSAssignment->due_date                 =   $request->availableToDate;
        $newLMSAssignment->due_time                 =   $request->availableToTime;
        //$newLMSAssignment->assessment_id            =   $request->availableToTime;

        if ($request->afterDueDate)
        {
            $newLMSAssignment->enable_submit_after_due  =   1;
        }
        if ($newLMSAssignment->save())
        {
            if($request->file_attachment)
            {
                $filenameWithExt    =   $request->file_attachment->getClientOriginalName();
                //get file name
                $filename   =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
                //get file extension
                $extension  =   $request->file_attachment->getClientOriginalExtension();
                //file name with date, to be stored in database
                $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
                //upload image to public/attachments folder
                if ($request->file('file_attachment')->storeAs('public/LMS/Assignment',$fileNameToStore))
                {
                    $lmsAssignmentAttachment    =   new LMSAssignmentAttachment;
                    $lmsAssignmentAttachment->assignment_id = $newLMSAssignment->id;
                    $lmsAssignmentAttachment->attachment    = $fileNameToStore;
                    if ($lmsAssignmentAttachment->save())
                    {
                        if ($request->assSubmitType=='file_upload')
                        {
                            foreach ($request->fileType as $key=>$value)
                            {
                                $newAssignmentAttachment = new LMSAssignmentFileType;
                                $newAssignmentAttachment->assignment_id =   $newLMSAssignment->id;
                                $newAssignmentAttachment->file_type_id  =   $value;
                                $newAssignmentAttachment->save();
                            }
                        }
//                    return redirect()->back()->with('success', $request->type.' save successful.');
                    }

                }
            }
//            dd($this->currentSessionId);

            $student = DB::table('admitted_students')
                ->join('academic_student_sessions','academic_student_sessions.student_id','=','admitted_students.id')
                ->where([
                    'academic_student_sessions.section_id' => $request->section,
                    'academic_student_sessions.session_id' => $this->currentSessionId
                ])
                ->get();

            if($request->type == 'homework')
            {
                DB::beginTransaction();
                try {

                    $notification_type = "Homework";
                    $notification_subject = "Homework";
                    $notification_message = "New homework has been created";

                    foreach($student as $std)
                    {
                        $login = Login::where([
                            'user_type' => 'student',
                            'user_id' => $std->student_id,
                        ])->first();

                        $user_email = MyHelper::getUserContactDetail($user->user_type, $user->user_id, 'email');

                        $login->notify(new ReceptionNotification(['database'], $notification_type, $notification_message, $notification_subject));

                        Notification::route('mail', $user_email)
                            ->notify(new ReceptionNotification(['mail'], $notification_type, $notification_message, $notification_subject));
                        DB::commit();
                    }

                }
                catch (\Exception $e){
                    DB::rollBack();
                }

                return redirect()->route('get-lms-student-homework',[$request->subjectId,$request->classId,$request->setion]);
            }
            elseif ($request->type == 'assignment')
            {

                DB::beginTransaction();
                try {
//                    $login = Login::where([
//                        'user_type' => $user->user_type,
//                        'user_id' => $user->user_id,
//                    ])->first();


                    $notification_type = "Assignment";
                    $notification_subject = "Assignment";
                    $notification_message = "New assignment has been created";

                    foreach($student as $std)
                    {
                        $login = Login::where([
                            'user_type' => 'student',
                            'user_id' => $std->student_id,
                        ])->first();

                        $user_email = MyHelper::getUserContactDetail($user->user_type, $user->user_id, 'email');

                        $login->notify(new ReceptionNotification(['database'], $notification_type, $notification_message, $notification_subject));

                        Notification::route('mail', $user_email)
                            ->notify(new ReceptionNotification(['mail'], $notification_type, $notification_message, $notification_subject));
                        DB::commit();
                    }

//                    $login->notify(new ReceptionNotification(['database'], $notification_type, $notification_message, $notification_subject));
//
//                    Notification::route('mail', $user_email)
//                        ->notify(new ReceptionNotification(['mail'], $notification_type, $notification_message, $notification_subject));
//                    DB::commit();
                }
                catch (\Exception $e){
                    DB::rollBack();
                }

                return redirect()->route('get-lms-student-assignment',[$request->subjectId,$request->classId,$request->setion]);
            }
            else
            {
                return redirect()->back();
            }
        }

    }

    //delete lecture file
    public function deleteLmsLectureFile(Request $request)
    {
        if($request->type == 'video')
        {
            $check  =   LMSLectureVideo::findOrFail($request->fileId);
            if ($check)
            {
                $audioName    =   $check->video_name;
                Storage::delete('public/LMS/Videos/'.$audioName);
                $check->delete();
                return response()->json([
                    'status'   =>  'success',
                    'type'     => $request->type
                ]);
            }
            else{
                return response()->json([
                    'status'   =>  'error',
                ]);
            }
        }
        elseif($request->type == "audio")
        {
            $check  =   LMSLectureAudio::findOrFail($request->fileId);
            if ($check){
                $audioName    =   $check->audio_name;
                Storage::delete('public/LMS/Audios/'.$audioName);
                $check->delete();
                return response()->json([
                    'status'   =>  'success',
                    'type'     => $request->type
                ]);
            }
            else{
                return response()->json([
                    'status'   =>  'error',
                ]);
            }
        }
        elseif($request->type == "ppt")
        {
            $check  =   LMSLecturePresentation::findOrFail($request->fileId);
            if ($check){
                $preName    =   $check->presentation_name;
                Storage::delete('public/LMS/Presentations/'.$preName);
                $check->delete();
                return response()->json([
                    'status'   =>  'success',
                    'type'     => $request->type
                ]);
            }
            else{
                return response()->json([
                    'status'   =>  'error',
                ]);
            }
        }
        elseif($request->type == "doc")
        {
            $check  =   LMSLectureDocument::findOrFail($request->fileId);
            if ($check){
                $docName    =   $check->document_name;
                Storage::delete('public/LMS/Documents/'.$docName);
                $check->delete();
                return response()->json([
                    'status'   =>  'success',
                    'type'     => $request->type
                ]);
            }
            else{
                return response()->json([
                    'status'   =>  'error',
                ]);
            }
        }
        elseif($request->type == "text")
        {
            if (LMSLectureText::findOrFail($request->fileId)->delete()){
                return response()->json([
                    'status'    =>  'success',
                    'type'     => $request->type
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                ]);
            }
        }
    }

    //assignment submission complete page
    public  function assignmentThankyou()
    {
        return view('mobile.pages.LMS.assignment_thankyou');
    }

    //homework submission complete page
    public function homeworkThankyou()
    {
        return view ('mobile.mobile-pages.homework_thankyou');
    }

    //homework submitted student list
    public function HomeworkSubmittedStudentList($hwId)
    {
        $allAttemptedAssignment   =   LMSAssignmentAttempt::where('assignment_id',$hwId)
            ->distinct('student_id')
            ->select('student_id')
            ->orderBy('student_id')
            ->get();
        foreach ($allAttemptedAssignment as $key=>$sinStud){
            $allAttemptedAssignment[$key]['student_detail']   =   MyHelper::singleUserDetail($sinStud->student_id,"student");
        }

        $data = [
            'allAttemptedAssignment'  =>  $allAttemptedAssignment,
            'hwId'            =>  $hwId,
        ];

        return view('mobile.pages.LMS.homework_submission_list',$data);
    }

    //homework submitted evaluate
    public function homeworkEvaluate($assignmentId,$studentId)
    {
        $assignment             =   LMSAssignment::findOrFail($assignmentId);
        $assignmentAttachment   =   LMSAssignmentAttachment::where('assignment_id',$assignmentId)->get();

        $student_details    =   MyHelper::singleUserDetail($studentId,'student');

        if (LMSAssignmentAttempt::where([
            'student_id'    =>  $studentId,
            'assignment_id' =>  $assignmentId,
        ])->exists())
        {
            $retrieveUpload =   LMSAssignmentAttempt::where([
                'student_id'    =>  $studentId,
                'assignment_id' =>  $assignmentId
            ])->get();

            $retrieveScore  =   LMSAssignmentStudentScore::where([
                'student_id'    =>  $studentId,
                'assignment_id' =>  $assignmentId
            ])->select('score')
                ->first();
            //dd($retrieveScore);
            if ($retrieveScore){
                $retrieveScore  = $retrieveScore->score;
            }
            else{
                $retrieveScore  =   null;
            }

            return view('mobile.pages.LMS.completed_homework',[
                'assignmentAttachment'  =>  $assignmentAttachment,
                'assignment'            =>  $assignment,
                'studentId'             =>  $studentId,
                'assignmentId'          =>  $assignmentId,
                'attempted'             =>  1,
                'retrieveUpload'        =>  $retrieveUpload,
                'retrieveScore'         =>  $retrieveScore,
                'student_details'       =>  $student_details,
            ]);
        }
        else{
            if ($assignment){
                return view('mobile.pages.LMS.completed_homework',[
                    'assignmentAttachment'  =>  $assignmentAttachment,
                    'assignment'            =>  $assignment,
                    'studentId'             =>  $studentId,
                    'assignmentId'          =>  $assignmentId,
                    'attempted'             =>  0,
                    'student_details'       =>  $student_details,
                ]);
            }
        }
    }

    //add workshop
    public function addWorkshop($sid,$cid,$secId=null)
    {
        $allFileType = FileType::where('status','active')->orderBy('file_type','ASC')->get();

        $allGrades = Grade::where(['status' => 'active','acc_session_id' => $this->currentSessionId])->get();

        $data = [
            'allGrades'   => $allGrades,
            'allFileType' => $allFileType,
            'sid'         => $sid,
            'class_id'    => $cid,
            'secId'       => $secId
        ];

        return view('mobile.pages.LMS.add_workshop',$data);
    }

    //add workshop post
    public function addWorkshopPost(Request $request)
    {
        $request->validate([
            'title'             =>  'required',
            'description'       =>  'required',
            'file_attachment'   =>  'required',
            'submitType'        =>  'required',
            'availableFromDate' =>  'required',
            'availableFromTime' =>  'required',
            'availableToDate'   =>  'required',
            'availableToTime'   =>  'required',
        ]);
        if ($request->scoreBased=='yes'){
            $request->validate([
                'score'  =>  'required',
                'gradings'  =>  'required'
            ]);
            if ($request->gradings=='grades'){
                $request->validate([
                    'grades'  =>  'required'
                ]);
            }
        }


        if ($request->input('submitType')=='online'){
            $request->validate([
                'wordLimit'  =>  'required',
            ]);
        }
        if ($request->input('submitType')=='file_upload'){
            $request->validate([
                'fileSize'   =>  'required',
                'maxAttach'  =>  'required',
                'fileType'   =>  'required',
            ]);
        }
        //dd('aa');
        $newLMSWorkshop   =   new LMSWorkshop;
        $newLMSWorkshop->acc_session_id           =   $this->currentSessionId;
        $user   =   MyHelper::loginUserDetails();
        $newLMSWorkshop->created_by      =   Auth::user()->user_type;
        $newLMSWorkshop->created_by_id   =   Auth::user()->user_id;
        $newLMSWorkshop->subject_id               =   $request->subjectId;
        $newLMSWorkshop->class_id                 =   $request->classId;
        $newLMSWorkshop->title                    =   $request->title;
        $newLMSWorkshop->description              =   $request->description;
        if ($request->input('submitType')=='online'){
            $newLMSWorkshop->online_submit            =   1;
            $newLMSWorkshop->word_limit               =   $request->wordLimit;
        }
        elseif ($request->input('submitType')=='file_upload'){
            $newLMSWorkshop->file_upload              =   1;
            $newLMSWorkshop->file_size                =   $request->fileSize;
            $newLMSWorkshop->max_attachment           =   $request->maxAttach;
        }
        if ($request->scoreBased=='yes'){
            $newLMSWorkshop->score              =   $request->score;
            $newLMSWorkshop->grade_scale_type   =   $request->gradings;
            if ($request->gradings=='grades'){
                $newLMSWorkshop->grade_scale_id    =   $request->grades;
            }
        }

        $newLMSWorkshop->available_date           =   $request->availableFromDate;
        $newLMSWorkshop->available_time           =   $request->availableFromTime;
        $newLMSWorkshop->due_date                 =   $request->availableToDate;
        $newLMSWorkshop->due_time                 =   $request->availableToTime;
        if ($request->input('afterDueDate')){
            $newLMSWorkshop->enable_submit_after_due  =   1;
        }
        if ($newLMSWorkshop->save()){
            $filenameWithExt    =   $request->file_attachment->getClientOriginalName();
            //get file name
            $filename   =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            //get file extension
            $extension  =   $request->file_attachment->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            //upload image to public/attachments folder
            if ($request->file_attachment->storeAs('public/LMS/Workshop',$fileNameToStore)){
                $lmsWorkshopAttachment    =   new LMSWorkshopAttachment;
                $lmsWorkshopAttachment->workshop_id   = $newLMSWorkshop->id;
                $lmsWorkshopAttachment->attachment    = $fileNameToStore;
                if ($lmsWorkshopAttachment->save()){
                    if ($request->input('submitType')=='file_upload'){
                        foreach ($request->fileType as $key=>$value){
                            $newWorkshopAttachment = new LMSWorkshopFileType;
                            $newWorkshopAttachment->workshop_id   =   $newLMSWorkshop->id;
                            $newWorkshopAttachment->file_type_id  =   $value;
                            $newWorkshopAttachment->save();
                        }
                    }

                    DB::beginTransaction();
                    try {
                        $login = Login::where([
                            'user_type' => $user->user_type,
                            'user_id' => $user->user_id,
                        ])->first();

                        $user_email = MyHelper::getUserContactDetail($user->user_type, $user->user_id, 'email');

                        $notification_type = "Workshop";
                        $notification_subject = "Workshop";
                        $notification_message = "New workshop has been created";

                        $student = AdmittedStudent::where(['section_id' => $request->setion])->get();


                        $login->notify(new ReceptionNotification(['database'], $notification_type, $notification_message, $notification_subject));

                        Notification::route('mail', $user_email)
                            ->notify(new ReceptionNotification(['mail'], $notification_type, $notification_message, $notification_subject));
                        DB::commit();
                    }
                    catch (\Exception $e){
                        DB::rollBack();
                    }

                    return redirect()->route('get-lms-student-workshop',[$request->subjectId,$request->classId,$request->setion]);
                }
            }

        }
    }

    //workshop student list
    public function workshopStudentList($wId)
    {
        $allAttemptedWorkshop  =   LMSWorkshopAttempt::where('workshop_id',$wId)
            ->distinct('student_id')
            ->select('student_id')
            ->orderBy('student_id')
            ->get();
        foreach ($allAttemptedWorkshop as $key=>$sinStud){
            $allAttemptedWorkshop[$key]['student_detail']   =   MyHelper::singleUserDetail($sinStud->student_id,"student");
        }

        $data = [
            'allAttemptedWorkshop' => $allAttemptedWorkshop,
            'wId'            =>  $wId
        ];

        return view('mobile.pages.LMS.workshop_submission_list',$data);
    }

    //workshop student submitted answers
    public function workshopEvaluatePage($workshopId,$studentId)
    {
        $workshop             =   LMSWorkshop::findOrFail($workshopId);
        $workshopAttachment   =   LMSWorkshopAttachment::where('workshop_id',$workshopId)->get();
        $student_details    =   MyHelper::singleUserDetail($studentId,'student');

        if (LMSWorkshopAttempt::where([
            'student_id'  =>  $studentId,
            'workshop_id' =>  $workshopId,
        ])->exists()) {
            $retrieveUpload = LMSWorkshopAttempt::where([
                'student_id'  => $studentId,
                'workshop_id' => $workshopId
            ])->get();

            $retrieveScore = LMSWorkshopStudentScore::where([
                'student_id'    => $studentId,
                'workshop_id'   => $workshopId
            ])->select('score')
                ->first();
            if ($retrieveScore) {
                $retrieveScore = $retrieveScore->score;
            } else {
                $retrieveScore = null;
            }

            return view('mobile.pages.LMS.completed_workshop', [
                'workshopAttachment' =>     $workshopAttachment,
                'workshop'           =>     $workshop,
                'studentId'          =>     $studentId,
                'workshopId'         =>     $workshopId,
                'attempted'          =>     1,
                'retrieveUpload'     =>     $retrieveUpload,
                'retrieveScore'      =>     $retrieveScore,
                'student_details'       =>  $student_details,
            ]);
        }
    }

    public function addLmsPost($sid,$cid)
    {
        $data = [
            'sid' => $sid,
            'cid' => $cid,
        ];
        return view('mobile.pages.LMS.lms_add_post',$data);
    }

    public function saveLmsPost(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'postMessage' =>  'required',
            'subjectId'   =>  'required',
            //'postFile'    =>  'required|mimes:doc,docx,xls,xlsx,pdf,jpg,jpeg,gif,ppt,pptx',
        ]);

        $fileNameToStore    =   null;
        if ($request->postFile !== null)
        {
            //start Doc
            $filenameWithExt    =   $request->file('postFile')->getClientOriginalName();
            $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            $extension          =   $request->file('postFile')->getClientOriginalExtension();
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            $store_file_path    =   $request->file('postFile')->storeAs('public/LMS/Posts/',$fileNameToStore);
            //end Doc
        }

        //dd($filenameWithExt);

        $saveNewLMSPost =   new LMSPost;
        $saveNewLMSPost->acc_session_id =   $this->currentSessionId;
        $saveNewLMSPost->post_message   =   $request->postMessage;
        $saveNewLMSPost->subject_id     =   $request->subjectId;
        $saveNewLMSPost->class_id       =   $request->classId;

        $user   =   Auth::user();
        //dd($user);
        //dd($this->user);
        $saveNewLMSPost->posted_by      =   $user->user_type;
        $saveNewLMSPost->posted_by_id   =   $user->user_id;
        $saveNewLMSPost->file_title     =   $fileNameToStore;
        if ($saveNewLMSPost->save())
        {
            return redirect()->route('get-lms-discussion',[$request->subjectId,$request->classId]);
//            return redirect()->back()->with('success','Post saved successfully.');
        }
        else
        {
            return redirect()->route('get-lms-discussion',[$request->subjectId,$request->classId]);
        }
    }

    //post comments on a post
    public function saveCommentLmsPost(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'myComment' => 'required',
        ]);

        $newPostComment  =   new LMSPostComment;
        $newPostComment->post_id          =   $request->postId;
        $newPostComment->comment          =   $request->myComment;
        $user   =   Auth::user();
        $user_type  =   $user->user_type;
        $newPostComment->commented_by     =   $user_type;
        $newPostComment->commented_by_id  =   $user->user_id;
        if ($user_type=="super_admin"||$user_type=="admin")
        {
            $name    =   $user_type;
            $photo   =   $user_type;
        }
        else
        {
            $user_details   =   MyHelper::singleUserDetail($user->user_id,$user_type);

            $name    =   $user_details['first_name']." ".$user_details['last_name']."(".$user_type.")";
            $photo   =   $user_details['photo'];
        }
        if ($newPostComment->save()){
            return response()->json([
                'status'            =>  'success',
                'postCommentTime'   =>  $newPostComment->created_at->diffForHumans(),
                'commentId'         =>  $newPostComment->id,
                'name'              =>  $name,
                'photo'             =>  $photo
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    //student list calendar
    public function studentListLmsCalendar($subId,$secId,$clasId)
    {
//        $allDetails = DB::table('student_attendances as sa')
//            ->join('subjects as sub','sub.id','=','sa.subject_id')
//            ->join('attendance_statuses as ast','ast.id','=','sa.attendance_status_id')
////            ->join('manage_sessions as ms','ms.id','=','sa.session_id')
//            ->where(['sa.subject_id' => $subId,''])
//            ->select('sa.attendance_date','ast.status_code','ast.status_name','ast.status_color','sub.name as subject_name')
//            ->get();

        $events = [];

//        foreach ($allDetails as $singleDetail)
//        {
        $events[]  =  Calendar::event(
//                $singleDetail->status_color,
            true,
            Carbon::now()->format('d-m-Y'),
            Carbon::now()->format('d-m-Y'),
            "",
            [
//                    'url'       => route('get-lms-student-calendar',[$subId,$clasId,$secId]),
                'textColor' => 'white',
//                    'color'     =>  $singleDetail->status_color,
                'display' => 'background',
            ]
        );
//        }

        $calendar   =   \Calendar::addEvents($events)
            ->setOPtions([
                'firstday'=>1
            ])->setCallbacks([

            ]);

        $data = [
            'calendar' => $calendar,
            'subjectId'    => $subId,
            'classId'   => $clasId,
            'sectionId'    => $secId
        ];

        return view('mobile.pages.LMS.lms_student_list_calendar',$data);
    }

    //student list
    public function studentListLmsOnline($subId,$secId,$start,$id)
    {
//        dd($start,$subId,$secId,$id);
        $section = [];

        if(Auth::user()->user_type == "teacher")
        {
            $period = DB::table('online_section_periods as osp')
                ->join('online_attendances as oa', 'oa.period_id', '=', 'osp.id')
                ->where([
                    'osp.subject_id' => $subId,
                    'osp.section_id' => $secId,
                    'osp.date' => $start,
                    'osp.teacher_id' => Auth::user()->user_id
                ])

                ->get();

//            dd($period);

            $student = AdmittedStudent::where(['section_id' => $secId])->get();

//            $absentStd = array_udiff($student, $period);

//            dd($absentStd);

            $absentStd = DB::table('admitted_students')
                ->join('online_attendances','online_attendances.student_id','<>','admitted_students.id')
                ->join('academic_student_sessions','academic_student_sessions.student_id','=','online_attendances.student_id')
                ->where(['admitted_students.section_id' => $secId,'academic_student_sessions.session_id' => $this->currentSessionId])
                ->select('admitted_students.id')
                ->get();

            $cls = Section::where('id',$secId)->first();


            $present = count($period);
            $absent = count($student) - $present;

            $subject = MyHelper::subjectDetails($subId);
            $checkSubject   =   Subject::findOrFail($subId);



            $studentGroupTypeID =   GroupType::where('group_type','student')->first();

//            $studentFirstNameDFid=DB::table('dynamic_groups as dg')
//                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
//                ->where('dg.group_type_id',$studentGroupTypeID->id)
//                ->where('df.field_id','student_first_name')
//                ->select('df.id')
//                ->first();
//            $studentLastNameDFid=DB::table('dynamic_groups as dg')
//                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
//                ->where('dg.group_type_id',$studentGroupTypeID->id)
//                ->where('df.field_id','student_last_name')
//                ->select('df.id')
//                ->first();
//            if ($checkSubject->subject_type=="Core")
//            {
//                //subject==core
//                $studentFirstName=DB::table('admitted_students as ads')
//                    ->join('student_inserts as si','ads.id','si.student_id')
//                    ->where('dynamic_field_id',$studentFirstNameDFid->id)
//                    ->where('ads.section_id',$secId)
//                    ->select('si.student_id','si.value','ads.roll_no')
//                    ->get();
//
//                $studentLastName=DB::table('admitted_students as ads')
//                    ->join('student_inserts as si','ads.id','si.student_id')
//                    ->where('dynamic_field_id',$studentLastNameDFid->id)
//                    ->where('ads.section_id',$secId)
//                    ->select('si.student_id','si.value')
//                    ->get();
//
//            }
//            elseif ($checkSubject->subject_type=="Elective"){
//                $studentFirstName=DB::table('admitted_students as ads')
//                    ->join('student_inserts as si','ads.id','si.student_id')
//                    ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
//                    ->where([
//                        'dynamic_field_id'      =>  $studentFirstNameDFid->id,
//                        'esa.subject_id'        =>  $subId,
//                        'esa.section_id'        =>  $secId,
//                        'esa.acc_session_id'    =>  $this->currentSessionId,
//                    ])
//                    ->select('si.student_id','si.value','ads.roll_no')
//                    ->get();
//                //dd($studentFirstName);
//
//                $studentLastName=DB::table('admitted_students as ads')
//                    ->join('student_inserts as si','ads.id','si.student_id')
//                    ->join('elective_subjects_allocations as esa','esa.student_id','ads.id')
//                    ->where([
//                        'dynamic_field_id'      =>  $studentLastNameDFid->id,
//                        'esa.subject_id'        =>  $subId,
//                        'esa.section_id'        =>  $secId,
//                        'esa.acc_session_id'    =>  $this->currentSessionId,
//                    ])
//                    ->select('si.student_id','si.value')
//                    ->get();
//
//            }
//            else{
//                dd("other type");
//            }

//            $findAllAttendanceStatus    =   AttendanceStatus::where("type",'=',"student")->get();
//
//            $allStudentsAttendance=DB::table('student_attendances as sa')
//                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
//                ->where([
//                    /*'sa.subject_id'         =>  $period_details->subject_id,
//                    'sa.session_id'         =>  null,
//                    'sa.attendance_date'    =>  $period_details->date*/
//                    'sa.day_period_id'      =>  $day_period_id
//                ])
//                ->select('sa.attendance_status_id','as.status_code','as.status_color','sa.student_id')
//                ->get();
//
//            $AbsentArr = DB::table('student_attendances as sa')
//                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
//                ->where([
//                    'sa.day_period_id' => $day_period_id,
//                    'as.status_code' => 'A'
//                ])
//                ->select('sa.attendance_status_id','as.status_code','as.status_color','sa.student_id')
//                ->get();
//
//            $presentArr = DB::table('student_attendances as sa')
//                ->join('attendance_statuses as as','sa.attendance_status_id','as.id')
//                ->where([
//                    'sa.day_period_id' => $day_period_id,
//                    'as.status_code' => 'P'
//                ])
//                ->select('sa.attendance_status_id','as.status_code','as.status_color','sa.student_id')
//                ->get();
//
//            $present = count($presentArr);
//            $other = count($allStudentsAttendance) - ($present + $absent);

            $data = [
//                'studentFirstName'          =>  $studentFirstName,
//                'studentLastName'           =>  $studentLastName,
//                'allStudentsAttendance'     =>  $allStudentsAttendance,
                'sessionName'               =>  null,
                'show'                      =>  1,
//                'findAllAttendanceStatus'   =>  $findAllAttendanceStatus,
                'sessionID'                 =>  0,
//                'day_period_id'             =>  $day_period_id,
                'present'                   => $present,
                'absent'                    => $absent,
//                'other'                     => $other,
                'period' => $period,
                'subject' => $subject,
                'cls' => $cls,
                'allStudent' => $student
            ];
//            dd($data);

            return view('mobile.pages.LMS.lms_student_list', $data);

        }

    }

    //online class teacher
    public function onlineLmsClassTeacher(Request $request)
    {
        $user = Auth::user()->user_id;

        $check = OnlineSectionPeriod::where([
            'teacher_id' => $user,
            'subject_id' => $request->subjectId,
            'section_id' => $request->sectionId,
            'date' => Carbon::now()->format('Y-m-d')
        ]);

        if($check->exists())
        {
            $clas = $check->first();
            $clas->start_time = Carbon::now()->format('h:i:s');
            if($clas->update())
            {
                return response([
                    'status' => 'success'
                ]);
            }
            else
            {
                return response([
                    'status' => 'fail'
                ]);
            }
        }
        else
        {
            $newClass = new OnlineSectionPeriod();
            $newClass->teacher_id = $user;
            $newClass->subject_id = $request->subjectId;
            $newClass->section_id = $request->sectionId;
            $newClass->date = Carbon::now()->format('Y-m-d');
            $newClass->start_time = Carbon::now()->format('h:m:i');
            if($newClass->save())
            {
                return response([
                    'status' => 'success'
                ]);
            }
            else
            {
                return response([
                    'status' => 'fail'
                ]);
            }
        }

    }

    //online class student
    public function onlineLmsClassStudent(Request $request)
    {
        if(Auth::user()->user_type == 'parent')
        {
            $url = MyHelper::getSectionOnlineClassLink($request->sectionId,$this->currentSessionId);
            $period = OnlineSectionPeriod::where([
                'section_id' => $request->sectionId,
                'subject_id' => $request->subjectId,
                'date'       => Carbon::now()->format('Y-m-d')
            ])->first();

            $std = Session::get('stdId');

            if($period !== null)
            {
                $check = OnlineAttendance::where(['period_id' => $period->id,'student_id' => $std]);

                if(!$check->exists())
                {
                    $newAttendance = new OnlineAttendance();
                    $newAttendance->period_id = $period->id;
                    $newAttendance->student_id = $std;
                    $newAttendance->in_time = Carbon::now()->format('h:i:s');
                    if($newAttendance->save())
                    {
                        return response([
                            'status' => 'success',
                            'url' => $url,
                        ]);
                    }
                    else
                    {
                        return response([
                            'status' => 'fail'
                        ]);
                    }
                }
                else
                {
                    $attendance = $check->first();
                    $attendance->in_time = Carbon::now()->format('h:i:s');
                    if($attendance->update())
                    {
                        return response([
                            'status' => 'success',
                            'url' => $url,
                        ]);
                    }
                }

            }
            else
            {
                return response([
                    'status' => 'failed',
                    'msg' => 'period not available'
                ]);
            }


        }
        elseif(Auth::user() == 'student')
        {

        }
        else
        {
            dd('other');
        }

    }

    //edit homework teacher
    public function editHomeworkPage($id,$sid,$cid,$secId)
    {
        $allFileType = FileType::where('status','active')->orderBy('file_type','ASC')->get();

        $allLMSAssignmentFileType = LMSAssignmentFileType::where('assignment_id',$id)->get();

        $allGrades = Grade::where(['status' => 'active','acc_session_id' => $this->currentSessionId])->get();

//      $subjectDetails =   Subject::findOrFail($sid,['id as subId']);

        $allLMSHomework  =   LMSAssignment::where(['id' => $id])->first();

        $allLMSAssignmentAttachment = LMSAssignmentAttachment::where(['assignment_id' => $id])->get();

        $data = [
            'allGrades'   => $allGrades,
            'allFileType' => $allFileType,
            'sid'         => $sid,
            'class_id'    => $cid,
            'secId'       => $secId,
            'allLMSHomework' => $allLMSHomework,
            'allLMSAssignmentFileType'   => $allLMSAssignmentFileType,
            'allLMSAssignmentAttachment' => $allLMSAssignmentAttachment
        ];

        return view('mobile.pages.LMS.edit_homework',$data);
    }

    //edit homework post
    public function postEditHomework(Request $request)
    {
        $request->validate([
            'title'             =>  'required',
            'description'       =>  'required',
            'availableFromDate' =>  'required',
            'availableFromTime' =>  'required',
            'availableToDate'   =>  'required',
            'availableToTime'   =>  'required',
            'assignmentId'      =>  'required|exists:l_m_s_assignments,id',
        ]);

        $checkAssignment    =   LMSAssignment::findOrFail($request->assignmentId);

        if ($checkAssignment->online_submit==1){
            $request->validate([
                'assWordLimit'  =>  'required',
            ]);
        }
        elseif ($checkAssignment->file_upload==1){
            $request->validate([
                'assFileSize'   =>  'required',
                'assMaxAttach'  =>  'required',
                'fileType'          =>  'required',
            ]);
        }

        if ($checkAssignment){
            $checkAssignment->title         =   $request->title;
            $checkAssignment->description   =   $request->description;
            if ($checkAssignment->online_submit==1){
                $checkAssignment->word_limit               =   $request->assWordLimit;
            }
            elseif ($checkAssignment->file_upload==1){
                $checkAssignment->file_size                =   $request->assFileSize;
                $checkAssignment->max_attachment           =   $request->assMaxAttach;
            }
            $checkAssignment->available_date           =   $request->availableFromDate;
            $checkAssignment->available_time           =   $request->availableFromTime;
            $checkAssignment->due_date                 =   $request->availableToDate;
            $checkAssignment->due_time                 =   $request->availableToTime;
            if ($request->input('afterDueDate')){
                $checkAssignment->enable_submit_after_due  =   1;
            }
            else{
                $checkAssignment->enable_submit_after_due  =   0;
            }

            if ($checkAssignment->update()){
                if ($checkAssignment->file_upload==1){
                    LMSAssignmentFileType::where('assignment_id',$request->assignmentId)->delete();
                    foreach ($request->fileType as $key=>$value){
                        $newAssignmentAttachment = new LMSAssignmentFileType;
                        $newAssignmentAttachment->assignment_id =   $request->assignmentId;
                        $newAssignmentAttachment->file_type_id  =   $value;
                        $newAssignmentAttachment->save();
                    }
                }
            }
            return redirect()->route('get-lms-student-homework',[$request->subjectId,$request->classId,$request->section]);
        }
        else{
            return redirect()->back()->with('error','Assignment Not Found');
        }
    }

    //edit flip class session
    public function editFlipClassSession($id,$sid,$class_id,$secId,$subSecid)
    {

        $retrieveLectures   =  LMSLecture::where(['id' => $id,'deleted_at' =>  null])->first();

        $data = [
            'retrieveLectures' => $retrieveLectures,
            'sid'      => $sid,
            'cid'      => $class_id,
            'secId'    => $secId,
            'id'       => $id,
            'subSecId' => $subSecid
        ];
        return view('mobile.pages.LMS.edit_flip_class_session',$data);
    }

    //edit flip class session
    public function editPostFlipClassSession(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'lmsSessionId' => 'required'
        ]);

        $retrieve = LMSLecture::where(['id' => $request->lmsSessionId,'deleted_at' =>  null])->first();
        if($retrieve)
        {
            $retrieve->title = $request->lectureTitle;
            $retrieve->description = $request->lectureDescription;
            if($retrieve->update())
            {
//                return redirect()->route('get-lms-student-flip-class',['sid' => $request->sId,'cid' => $request->classId,'secId' => $request->section])->with('error','Error in Updating Section Details');
                return redirect()->route('get-lms-student-flip-class-session',['sid' => $request->subjectId,'cid' => $request->classId,'secId' => $request->section,'fid' => $request->subSecId]);
            }
            else
            {
                return redirect()->back();
            }
        }
        else
        {
            return redirect()->back();
        }
    }

    //edit assignment page
    public function editAssignmentPage($id,$sid,$cid,$secId)
    {
        $allFileType = FileType::where('status','active')->orderBy('file_type','ASC')->get();

        $allLMSAssignmentFileType = LMSAssignmentFileType::where('assignment_id',$id)->get();

        $allGrades = Grade::where(['status' => 'active','acc_session_id' => $this->currentSessionId])->get();

//      $subjectDetails =   Subject::findOrFail($sid,['id as subId']);

        $allLMSHomework  =   LMSAssignment::where(['id' => $id])->first();

        $allLMSAssignmentAttachment = LMSAssignmentAttachment::where(['assignment_id' => $id])->get();

        $data = [
            'allGrades'   => $allGrades,
            'allFileType' => $allFileType,
            'sid'         => $sid,
            'class_id'    => $cid,
            'secId'       => $secId,
            'allLMSHomework' => $allLMSHomework,
            'allLMSAssignmentFileType'   => $allLMSAssignmentFileType,
            'allLMSAssignmentAttachment' => $allLMSAssignmentAttachment
        ];

        return view('mobile.pages.LMS.edit_assignment',$data);
    }

    //edit assignment post
    public function postEditAssignment(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'title'             =>  'required',
            'description'       =>  'required',
            'availableFromDate' =>  'required',
            'availableFromTime' =>  'required',
            'availableToDate'   =>  'required',
            'availableToTime'   =>  'required',
            'assignmentId'      =>  'required|exists:l_m_s_assignments,id',
        ]);

        $checkAssignment    =   LMSAssignment::findOrFail($request->assignmentId);

        if ($checkAssignment->online_submit==1){
            $request->validate([
                'assWordLimit'  =>  'required',
            ]);
        }
        elseif ($checkAssignment->file_upload==1){
            $request->validate([
                'assFileSize'   =>  'required',
                'assMaxAttach'  =>  'required',
                'fileType'          =>  'required',
            ]);
        }

        if ($checkAssignment)
        {
            $checkAssignment->title         =   $request->title;
            $checkAssignment->description   =   $request->description;
            if ($checkAssignment->online_submit==1){
                $checkAssignment->word_limit               =   $request->assWordLimit;
            }
            elseif ($checkAssignment->file_upload==1){
                $checkAssignment->file_size                =   $request->assFileSize;
                $checkAssignment->max_attachment           =   $request->assMaxAttach;
            }
            $checkAssignment->available_date           =   $request->availableFromDate;
            $checkAssignment->available_time           =   $request->availableFromTime;
            $checkAssignment->due_date                 =   $request->availableToDate;
            $checkAssignment->due_time                 =   $request->availableToTime;
            if ($request->input('afterDueDate')){
                $checkAssignment->enable_submit_after_due  =   1;
            }
            else{
                $checkAssignment->enable_submit_after_due  =   0;
            }

            if ($checkAssignment->update()){
                if ($checkAssignment->file_upload==1){
                    LMSAssignmentFileType::where('assignment_id',$request->assignmentId)->delete();
                    foreach ($request->fileType as $key=>$value){
                        $newAssignmentAttachment = new LMSAssignmentFileType;
                        $newAssignmentAttachment->assignment_id =   $request->assignmentId;
                        $newAssignmentAttachment->file_type_id  =   $value;
                        $newAssignmentAttachment->save();
                    }
                }
            }
            return redirect()->route('get-lms-student-assignment',[$request->subjectId,$request->classId,$request->section]);
        }
        else{
            return redirect()->back()->with('error','Assignment Not Found');
        }
    }

    //edit workshop page
    public function editWorkshopPage($id,$sid,$cid,$secId)
    {
        $allFileType = FileType::where('status','active')->orderBy('file_type','ASC')->get();

        $allLMSAssignmentFileType = LMSAssignmentFileType::where('assignment_id',$id)->get();

        $allGrades = Grade::where(['status' => 'active','acc_session_id' => $this->currentSessionId])->get();

//      $subjectDetails =   Subject::findOrFail($sid,['id as subId']);

        $allLMSWorkshop =   LMSWorkshop::where(['id' => $id])->first();

        $allLMSAssignmentAttachment = LMSAssignmentAttachment::where(['assignment_id' => $id])->get();

        $data = [
            'allGrades'      => $allGrades,
            'allFileType'    => $allFileType,
            'sid'            => $sid,
            'class_id'       => $cid,
            'secId'          => $secId,
            'allLMSWorkshop' => $allLMSWorkshop,
            'allLMSAssignmentFileType'   => $allLMSAssignmentFileType,
            'allLMSAssignmentAttachment' => $allLMSAssignmentAttachment
        ];

        return view('mobile.pages.LMS.edit_workshop',$data);
    }

    //edit workshop post
    public function editWorkshopPost(Request $request)
    {
        $request->validate([
            'title'             =>  'required',
            'description'       =>  'required',
            'availableFromDate' =>  'required',
            'availableFromTime' =>  'required',
            'availableToDate'   =>  'required',
            'availableToTime'   =>  'required',
        ]);

        $checkWorkshop    =   LMSWorkshop::findOrFail($request->workshopId);

        if ($checkWorkshop->online_submit==1){
            $request->validate([
                'wordLimit'  =>  'required',
            ]);
        }
        if ($checkWorkshop->file_upload==1){
            $request->validate([
                'fileSize'   =>  'required',
                'maxAttach'  =>  'required',
                'fileType'   =>  'required',
            ]);
        }

        if ($checkWorkshop)
        {
            $checkWorkshop->title         =   $request->title;
            $checkWorkshop->description   =   $request->description;
            $checkWorkshop->score         = $request->scoretot;

            if ($checkWorkshop->online_submit==1){
                $checkWorkshop->word_limit               =   $request->wordLimit;
            }
            elseif ($checkWorkshop->file_upload==1){
                $checkWorkshop->file_size                =   $request->fileSize;
                $checkWorkshop->max_attachment           =   $request->maxAttach;
            }
            $checkWorkshop->available_date           =   $request->availableFromDate;
            $checkWorkshop->available_time           =   $request->availableFromTime;
            $checkWorkshop->due_date                 =   $request->availableToDate;
            $checkWorkshop->due_time                 =   $request->availableToTime;
            if ($request->input('afterDueDate')){
                $checkWorkshop->enable_submit_after_due  =   1;
            }
            else{
                $checkWorkshop->enable_submit_after_due  =   0;
            }

            if ($checkWorkshop->update()){
                if ($checkWorkshop->file_upload==1){
                    LMSWorkshopFileType::where('workshop_id',$request->workshopId)->delete();
                    foreach ($request->fileType as $key=>$value){
                        $newWorkshopAttachment = new LMSWorkshopFileType;
                        $newWorkshopAttachment->workshop_id   =   $request->workshopId;
                        $newWorkshopAttachment->file_type_id  =   $value;
                        $newWorkshopAttachment->save();
                    }
                }
            }
            return redirect()->route('get-lms-student-workshop',[$request->subjectId,$request->classId,$request->section]);

        }
        else{
            return redirect()->back()->with('error','Workshop Not Found');
        }
    }

}

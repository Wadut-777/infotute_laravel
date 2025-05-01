<?php

namespace App\Http\Controllers\LMS;

use App\Exports\LMSQuestionBankQuestionExport;
use App\Imports\LMSQuestionBankQuestionImport;
use App\Login;
use App\models\AssessmentGradings\AssessmentClassSubjectLink;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\Students\Student;
use App\models\Teacher\TeacherSubjectCapable;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Response;

use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicSession;
use App\models\AssessmentGradings\Grade;
use App\models\Asset\Asset;
use App\models\Clas;
use App\models\Department;
use App\models\FileType;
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
use App\models\LMS\LMSQuestionFileType;
use App\models\LMS\LMSQuiz;
use App\models\LMS\LMSQuizAttempt;
use App\models\LMS\LMSQuizQuestionCategory;
use App\models\LMS\LMSQuizQuestionDistribution;
use App\models\LMS\LMSQuizSelectedQuestion;
use App\models\LMS\LMSQuizStudentAnswer;
use App\models\LMS\LMSSection;
use App\models\LMS\LMSWorkshop;
use App\models\LMS\LMSWorkshopAttachment;
use App\models\LMS\LMSWorkshopAttempt;
use App\models\LMS\LMSWorkshopFileType;
use App\models\LMS\LMSWorkshopStudentScore;
use App\models\OnlineClass\BigBlueButtonSectionLink;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Subject;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use NcJoes\OfficeConverter\OfficeConverter;
use Spatie\Permission\Models\Permission;
use Vinkla\Hashids\Facades\Hashids;
use App\Services\AbiOfficeConverter;


class LMSController extends Controller{

    public function __construct(){
        /*$currentSession =   AcademicSession::where([
            ['status','active']
        ])
            ->whereDate('start_date','<=',Carbon::now())
            ->whereDate('end_date','>=',Carbon::now())
            ->first();
        $this->currentSessionId   =   $currentSession->id;*/
//        $this->currentSessionId   =   MyHelper::currentSessionId();
        //$this->user   =   MyHelper::loginUserDetails();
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

    public function updateSectionOnlineClassLink(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            $updateLink = BigBlueButtonSectionLink::where('sess_section_id', $request->sessSectionId)->first();
            if ($updateLink) {
                $updateLink->link = $request->sectionLink;
                $updateLink->update();
            } else {
                $newLink = new BigBlueButtonSectionLink;
                $newLink->sess_section_id = $request->sessSectionId;
                $newLink->link = $request->sectionLink;
                $newLink->save();
            }
            DB::commit();
            return response()->json([
                'status'    => "success",
                'message'   => "Link updated successfully"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    => "error",
                'error'     =>  $e->getMessage(),
                'message'   => "something went wrong"
            ]);
        }
    }

    public function sectionLink(Request $request){
        $class_id       =   Hashids::decode($request->cid)[0];
        $allSections    =   MyHelper::academic('sections',$this->currentSessionId,$class_id);

        foreach ($allSections as $key=>$section){
            $checkLinkExist =   BigBlueButtonSectionLink::where('sess_section_id',$section->accSectionId)->first();
            if ($checkLinkExist){
                $allSections[$key]->link = $checkLinkExist->link;
            }
            else {
                $allSections[$key]->link = '';
            }
        }
        //dd($allSections);
        /* return view('lms.lms-section-links',[
            'allSections'    =>  $allSections
        ]); */
        return view('lms.lms-section-links_new',[
            'allSections'    =>  $allSections
        ]);
    }

    public function sectionLinks(){
        $allClasses =   MyHelper::academic('classes',$this->currentSessionId);
      /* return view('lms.lms-class-links',[
            'allClasses'    =>  $allClasses
        ]);  */
        return view('lms.lms-class-links_new',[
            'allClasses'    =>  $allClasses
        ]);
    }

    public function updateSubjectImage(Request $request){
        //dd($request->all());
        $request->validate([
            'image'         =>  'required|file|mimes:jpg,jpeg,bmp,png',
            'class_id'      =>  'required|exists:classes,id',
            'subject_id'    =>  'required|exists:subjects,id',
            'type'          =>  'required',
        ]);
       /* DB::beginTransaction();
        try {*/
            $myType =   $request->type;
            if ($myType=="classSubjectImage"){
                $findClassSubject   =   AcademicLinkSubjectClass::where([
                    'acc_session_id'    =>  $this->currentSessionId,
                    'class_id'          =>  $request->class_id,
                    'subject_id'        =>  $request->subject_id,
                ])->first();
                if ($findClassSubject){
                    $mypath = Storage::putFile('public/subjects/images', $request->image);
                    $image_unique_id = explode('/', trim($mypath, '/'))[3];
                    $findClassSubject->image  =  $image_unique_id;
                    $findClassSubject->update();
                }

            }
            elseif ($myType=="subjectImage"){

            }
            else{
                dd('other');
            }
            //DB::commit();
        return redirect()->back()->with('success',"Image updated successfully");
        /*}
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Image update unsuccessful");
        }*/
    }

    public function viewlmsMedia(Request $request){
//        dd($request->all());
        //dd($request->sid,$request->type,$request->type_id);
        $sid         =   $request->sid;
        $cid         =   $request->cid;
        $secId         =   $request->secId;
        $media_type  =   $request->type;
        $media_type_id   =   $request->type_id;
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
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
            $retrieveSubjectSectionsGlobal    =    LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);

            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesTextsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesDocsGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesPresentationsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesAudiosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesVideosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            //media type start
            $media_file_type    =   null;
            if ($media_type=="video"){
                $retrieve_media =   LMSLectureVideo::findOrFail($media_type_id,['title','video_name']);
                $retrieve_media->url    =   asset('/storage/LMS/Videos/'.$retrieve_media->video_name);
                //dd($retrieve_media);
            }
            elseif ($media_type=="audio"){
                $retrieve_media =   LMSLectureAudio::findOrFail($media_type_id,['title','audio_name']);
                $retrieve_media->url    =   asset('/storage/LMS/Audios/'.$retrieve_media->audio_name);
            }
            elseif ($media_type=="document"){
                $retrieve_media =   LMSLectureDocument::findOrFail($media_type_id,['title','document_name','original_document_type']);
                $retrieve_media->url    =   asset('/storage/LMS/Documents/'.$retrieve_media->document_name);
                $retrieve_media->path   =  '/storage/LMS/Documents/'.$retrieve_media->document_name;
                //dd($retrieve_media->path);
                $aaaa   =   explode(".",$retrieve_media->document_name);
                $check_type =   end($aaaa);
//                dd($check_type);
                if ($check_type=="pdf"){
                    $media_type =   explode(".",$retrieve_media->document_name)[1];
                }
                elseif ($retrieve_media->original_document_type=="jpg"){
                    $media_type =   "image";
                }
                else{
                    dd("othera");
                }
                //dd($media_type);

            }
            /*elseif ($media_type=="pdf"){
                $retrieve_media =   LMSLectureDocument::findOrFail($media_type_id,['title','document_name']);
                $retrieve_media->url    =   asset('/storage/LMS/Documents/'.$retrieve_media->document_name);
            }*/
            elseif ($media_type=="presentation"){
                $retrieve_media =   LMSLecturePresentation::findOrFail($media_type_id,['title','presentation_name']);
                $retrieve_media->url    =   asset('/storage/LMS/Presentations/'.$retrieve_media->presentation_name);
                //dd($retrieve_media);
            }
            elseif ($media_type=="text"){
                $retrieve_media =   LMSLectureText::findOrFail($media_type_id,['title','body','type']);
                $media_type =   $retrieve_media->type;
            }
            else{

            }
            //media type end

            //global start
            $retrieveSubjectSectionsGlobal  =   $retrieveSubjectSectionsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesGlobal         =   $retrieveLecturesGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesTextsGlobal    =   $retrieveLecturesTextsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesDocsGlobal =   $retrieveLecturesDocsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesPresentationsGlobal    =   $retrieveLecturesPresentationsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesAudiosGlobal   =   $retrieveLecturesAudiosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesVideosGlobal   =   $retrieveLecturesVideosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();

            //global end

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if ($auth_user_type=="teacher"){
                    $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
//                    dd($retrieveSubjectSections);
                    $retrieveLectures   =   $retrieveLectures->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesTexts  =   $retrieveLecturesTexts->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesDocs   =   $retrieveLecturesDocs->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesAudios =   $retrieveLecturesAudios->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesVideos=   $retrieveLecturesVideos->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                }
                else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                }
              /*  return view('lms.student.lms_subject_view_student_media',[
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'media_type'                     =>  $media_type,
                    'media_type_id'                  =>  $media_type_id,
                    'retrieve_media'                 =>  $retrieve_media,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);*/
                return view('lms.student.lms_subject_view_student_media_new',[
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'media_type'                     =>  $media_type,
                    'media_type_id'                  =>  $media_type_id,
                    'retrieve_media'                 =>  $retrieve_media,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else if ($auth_user_type=="student"){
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
                if ($allSubjects) {
                    $user_type_id = $allSubjects->teacher_id;
                }
                else{
                    $user_type_id = null;
                }
                $retrieveSubjectSections        =   $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $retrieveLectures               =   $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();

                /*return view('lms.student.lms_subject_view_student_media',[
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'media_type'                     =>  $media_type,
                    'media_type_id'                  =>  $media_type_id,
                    'retrieve_media'                 =>  $retrieve_media,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);*/
                return view('lms.student.lms_subject_view_student_media_new',[
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'media_type'                     =>  $media_type,
                    'media_type_id'                  =>  $media_type_id,
                    'retrieve_media'                 =>  $retrieve_media,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else{
                dd("others");
            }
        }
        else{
            return redirect()->back();
        }

    }

    public function linkAssignmentAssessment(Request $request){
        $checkAssignment  =   LMSAssignment::findOrFail($request->assignment);
        if ($checkAssignment){
            if (
                (!LMSAssignment::where([
                'subject_id'    =>  $request->sid,
                'assessment_id' =>  $request->assessment
            ])->exists())
                &&
                (!LMSWorkshop::where([
                    'subject_id'    =>  $request->sid,
                    'assessment_id' =>  $request->assessment
                ])->exists())
            &&
                (!LMSQuiz::where([
                    'subject_id'    =>  $request->sid,
                    'assessment_id' =>  $request->assessment
                ])->exists())
            )
            {
                $request->validate([
                    'assessment'    =>  'required|exists:assessments,id'
                ]);
                $checkAssignment->assessment_id   =   $request->assessment;
                if ($checkAssignment->update()){
                    return redirect()->back()->with('success','Assessment Linked Successful');
                }
                else{
                    return redirect()->back()->with('error','Failed to link Assessment');
                }
            }
            else{
                return redirect()->back()->with('error', 'Assessment Linked to other');
            }
        }
        else{
            return redirect()->route('lms-dashboard')->with('error','Assignment not found');
        }
    }

    public function linkWorkshopAssessment(Request $request){
        $checkWorkshop  =   LMSWorkshop::findOrFail($request->workshop);
        if ($checkWorkshop){

            if (
                (!LMSAssignment::where([
                    'subject_id'    =>  $request->sid,
                    'assessment_id' =>  $request->assessment
                ])->exists())
                &&
                (!LMSWorkshop::where([
                    'subject_id'    =>  $request->sid,
                    'assessment_id' =>  $request->assessment
                ])->exists())
                &&
                (!LMSQuiz::where([
                    'subject_id'    =>  $request->sid,
                    'assessment_id' =>  $request->assessment
                ])->exists())
            ) {

                $request->validate([
                    'assessment' => 'required|exists:assessments,id'
                ]);
                $checkWorkshop->assessment_id = $request->assessment;
                if ($checkWorkshop->update()) {
                    return redirect()->back()->with('success', 'Assessment Linked Successful');
                } else {
                    return redirect()->back()->with('error', 'Failed to link Assessment');
                }
            }
            else{
                return redirect()->back()->with('error', 'Assessment Linked to other');
            }
        }
        else{
            return redirect()->route('lms-dashboard')->with('error','Workshop not found');
        }

    }

    public function linkQuizAssessment(Request $request){
        //dd($request->all());
        $request->validate([
            'assessment' => 'required|exists:assessments,id'
        ]);
        $checkQuiz  =   LMSQuiz::findOrFail($request->quiz);
        if ($checkQuiz){
            if (
                (!LMSAssignment::where([
                    'subject_id'    =>  $request->sid,
                    'assessment_id' =>  $request->assessment
                ])->exists())
                &&
                (!LMSWorkshop::where([
                    'subject_id'    =>  $request->sid,
                    'assessment_id' =>  $request->assessment
                ])->exists())
                &&
                (!LMSQuiz::where([
                    'subject_id'    =>  $request->sid,
                    'assessment_id' =>  $request->assessment
                ])->exists())
            ) {
                $checkQuiz->assessment_id = $request->assessment;
                if ($checkQuiz->update()) {
                    return redirect()->back()->with('success', 'Assessment Linked Successful');
                } else {
                    return redirect()->back()->with('error', 'Failed to link Assessment');
                }
            }
            else{
                return redirect()->back()->with('error', 'Assessment Linked to other');
            }
        }
        else{
            return redirect()->route('lms-dashboard')->with('error','Quiz not found');
        }

    }

    public function deleteWorkshop(Request $request){
        //dd('aa');
        //check if assignment is attempted
        if (LMSWorkshopAttempt::where('workshop_id',$request->work_Id)->exists()){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  'Workshop already Attempted.',
            ]);
        }
        else{
            $checkWorkshopAttachment    =   LMSWorkshopAttachment::where('workshop_id',$request->work_Id)->get();
            foreach ($checkWorkshopAttachment as $singleAttachment ){
                if (Storage::delete('public/LMS/Workshop/original/'.$singleAttachment->attachment)){
                }
                else{
                    return response()->json([
                        'status'    =>  'error',
                        'message'   =>  'Attachment cant be deleted.',
                    ]);
                }
            }
            if (LMSWorkshop::findOrFail($request->work_Id)->delete()){
                return response()->json([
                    'status'    =>  'success',
                    'message'   =>  'Workshop Deleted Successfully.',
                ]);
            }

        }
    }

    public function updateWorkshopScore(Request $request){
        //dd($request->all());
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
        else{
            dd("other");
        }
        $checkWorkshop    =   LMSWorkshop::findOrFail($request->workshopId);
        if ($checkWorkshop){
            if ($checkWorkshop->score>=$request->mark){
                $check  =   LMSWorkshopStudentScore::where([
                    'student_id'   =>  $studentId,
                    'workshop_id'  =>  $request->workshopId,
                ])->first();
                if ($check){
                    $check->score   =   $request->mark;
                    if ($check->update()){
                        return response()->json([
                            'status'    =>  'success'
                        ]);
                    }
                    else{
                        return response()->json([
                            'status'    =>  'fail',
                            'message'   =>  'Fail to save score'
                        ]);
                    }
                }
                else{
                    $scoreWorkshop    =   new LMSWorkshopStudentScore;
                    $scoreWorkshop->student_id    =   $studentId;
                    $scoreWorkshop->workshop_id   =   $request->workshopId;
                    $scoreWorkshop->score         =   $request->mark;
                    if ($scoreWorkshop->save()){
                        return response()->json([
                            'status'    =>  'success'
                        ]);
                    }
                    else{
                        return response()->json([
                            'status'    =>  'fail',
                            'message'   =>  'Fail to save score'
                        ]);
                    }
                }
            }
            else{
                return response()->json([
                    'status'    =>  'fail',
                    'message'    =>  'Score cant be greater then max score',
                ]);
            }
        }
        else{
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Workshop Not Found',
            ]);
        }
    }

    public  function attemptWorkshopViewAdmin($workshopId,$studentId){
        $workshop             =   LMSWorkshop::findOrFail($workshopId);
        $workshopAttachment   =   LMSWorkshopAttachment::where('workshop_id',$workshopId)->get();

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

            return view('lms.workshop.admin-view-workshop', [
                'workshopAttachment' =>     $workshopAttachment,
                'workshop'           =>     $workshop,
                'studentId'          =>     $studentId,
                'workshopId'         =>     $workshopId,
                'attempted'          =>     1,
                'retrieveUpload'     =>     $retrieveUpload,
                'retrieveScore'      =>     $retrieveScore,
            ]);
        }
    }

    public function resultWorkshop($workshopId){
        //dd($assignmentId);
        $allAttemptedWorkshop   =   LMSWorkshopAttempt::where('workshop_id',$workshopId)->distinct('student_id')->select('student_id')->get();
       /* return view('lms.workshop.result-workshop',[
            'allAttemptedWorkshop'  =>  $allAttemptedWorkshop,
            'workshopId'     =>  $workshopId,
        ]);*/
        return view('lms.workshop.result-workshop_new',[
            'allAttemptedWorkshop'  =>  $allAttemptedWorkshop,
            'workshopId'     =>  $workshopId,
        ]);
    }

    public function updateWorkStatus(Request $request){
        //dd('aaa');
        if (LMSWorkshopAttempt::where('workshop_id',$request->workshopId)->exists()){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  'Workshop is Attempted',
            ]);
        }
        else{
            $updateStatus = LMSWorkshop::findOrFail($request->workshopId);
            $updateStatus->status   =   $request->status;
            if ($updateStatus->update()){
                return response()->json([
                    'status'    =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Failed to change Workshop Status',
                ]);
            }
        }
    }

    public function studentAttemptWorkshop(Request $request){
        //dd($request->all());
        //check if student has this subject
        //$studentId   =   23;
        $request->validate([
            'workshopId'  =>  'required|exists:l_m_s_workshops,id',
        ]);
        $checkWorkshop    =   LMSWorkshop::findOrFail($request->workshopId);
        if ($checkWorkshop->status=="active") {
            if ($checkWorkshop->online_submit == 1) {
                $request->validate([
                    'onlineEdit' => 'required',
                ]);
            }
            if ($checkWorkshop->file_upload == 1) {
                $request->validate([
                    'fileUpload' => 'required',
                ]);
            }

            //check if student has this subject
            //$studentId   =   22;
            //$studentId   =   AdmittedStudent::first()->id;
            if (Auth::user()->user_type == "student") {
                $studentId = Auth::user()->user_id;
            } else {
                return redirect()->back()->with('error', "Only student can submit");
            }


            $checkWorkshop    =   LMSWorkshop::findOrFail($request->workshopId);
            if ($checkWorkshop){
                if ($checkWorkshop->online_submit==1){
                    $lmsAttemptWorkshop   =   new LMSWorkshopAttempt;
                    $lmsAttemptWorkshop->student_id      = $studentId;
                    $lmsAttemptWorkshop->workshop_id    = $request->workshopId;
                    $lmsAttemptWorkshop->attachment      = $request->onlineEdit;
                    $lmsAttemptWorkshop->file            = 0;
                    $lmsAttemptWorkshop->save();
                }
                if ($checkWorkshop->file_upload==1){
                    foreach ($request->fileUpload as $key=>$value){
                        if ($value<>null){
                            $filenameWithExt    =   $value->getClientOriginalName();
                            //get file name
                            $filename   =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
                            //get file extension
                            $extension  =   $value->getClientOriginalExtension();
                            //file name with date, to be stored in database
                            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
                            //upload image to public/attachments folder
                            if ($value->storeAs('public/LMS/Workshop/attempt/',$fileNameToStore)){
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
            else{
                return redirect()->back()->with('error','Workshop does not exist');
            }
        }
        else{
            return redirect()->back()->with('error', 'Cant attempt in draft mode');
        }

    }

    public function attemptWorkshop($workshopId){
        //check if student has this subject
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
        else{
            dd("other");
        }

        $student_details = MyHelper::singleUserDetail($studentId, 'student');
        $workshop             =   LMSWorkshop::findOrFail($workshopId);
        $workshopAttachment   =   LMSWorkshopAttachment::where('workshop_id',$workshopId)->get();

        if ($workshop->status=="live"){
            if (LMSWorkshopAttempt::where([
                'student_id'    =>  $studentId,
                'workshop_id' =>  $workshopId,
            ])->exists()){
                $retrieveUpload =   LMSWorkshopAttempt::where([
                    'student_id'    =>  $studentId,
                    'workshop_id'   =>  $workshopId
                ])->get();

                $retrieveScore  =   LMSWorkshopStudentScore::where([
                    'student_id'    =>  $studentId,
                    'workshop_id'   =>  $workshopId
                ])->select('score')
                    ->first();
                if ($retrieveScore){
                    $retrieveScore  = $retrieveScore->score;
                }
                else{
                    $retrieveScore  =   null;
                }

                /*return view('lms.workshop.attempt-workshop',[
                    'workshopAttachment'  =>  $workshopAttachment,
                    'workshop'            =>  $workshop,
                    'studentId'           =>  $studentId,
                    'workshopId'          =>  $workshopId,
                    'attempted'           =>  1,
                    'retrieveUpload'      =>  $retrieveUpload,
                    'retrieveScore'       =>  $retrieveScore,
                ]);*/
                return view('lms.workshop.attempt-workshop_new',[
                    'workshopAttachment'  =>  $workshopAttachment,
                    'workshop'            =>  $workshop,
                    'studentId'           =>  $studentId,
                    'workshopId'          =>  $workshopId,
                    'attempted'           =>  1,
                    'retrieveUpload'      =>  $retrieveUpload,
                    'retrieveScore'       =>  $retrieveScore,
                    'student_details' => $student_details
                ]);
            }
            else{
                if ($workshop){
                   /* return view('lms.workshop.attempt-workshop',[
                        'workshopAttachment'  =>  $workshopAttachment,
                        'workshop'            =>  $workshop,
                        'studentId'           =>  $studentId,
                        'workshopId'          =>  $workshopId,
                        'attempted'           =>  0,
                    ]);*/
                    return view('lms.workshop.attempt-workshop_new',[
                        'workshopAttachment'  =>  $workshopAttachment,
                        'workshop'            =>  $workshop,
                        'studentId'           =>  $studentId,
                        'workshopId'          =>  $workshopId,
                        'attempted'           =>  0,
                        'student_details' => $student_details
                    ]);
                }
            }
        }
        else{
            return redirect()->route('lms-subject-view',[$workshop->subject_id])->with('error','Workshop is not online');
        }

    }

    public function updateWorkshop(Request $request){
        //dd($request->all());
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

        if ($checkWorkshop){
            $checkWorkshop->title         =   $request->title;
            $checkWorkshop->description   =   $request->description;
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
            return redirect()->back()->with('success','Workshop Updated Successful.');
        }
        else{
            return redirect()->back()->with('error','Workshop Not Found');
        }
    }

    public function saveWorkshop(Request $request){
        //dd($request->all());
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
        $newLMSWorkshop->created_by      =   $user->user_type;
        $newLMSWorkshop->created_by_id   =   $user->user_id;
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
        $newLMSWorkshop->section_id               =   $request->sectionId;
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
            if ($request->file_attachment->storeAs('public/LMS/Workshop/original/',$fileNameToStore)){
                $fileNameToStore_withoutextension = $filename . '_' . time();
                $doc_path = Storage::path('/public/LMS/Workshop/original/' . $fileNameToStore);
                $converter = new OfficeConverter($doc_path,Storage::path('/public/LMS/Workshop/converted/'));
                $converter->convertTo($fileNameToStore_withoutextension . ".pdf");

                $lmsWorkshopAttachment    =   new LMSWorkshopAttachment;
                $lmsWorkshopAttachment->workshop_id   = $newLMSWorkshop->id;
                $lmsWorkshopAttachment->original_attachment    = $fileNameToStore;
                $lmsWorkshopAttachment->attachment             = $fileNameToStore_withoutextension . ".pdf";;
                if ($lmsWorkshopAttachment->save()){
                    if ($request->input('submitType')=='file_upload'){
                        foreach ($request->fileType as $key=>$value){
                            $newWorkshopAttachment = new LMSWorkshopFileType;
                            $newWorkshopAttachment->workshop_id   =   $newLMSWorkshop->id;
                            $newWorkshopAttachment->file_type_id  =   $value;
                            $newWorkshopAttachment->save();
                        }
                    }
                    return redirect()->back()->with('success', 'Workshop Saved Successfully.');
                }
            }

        }
    }

    public function updateAssignmentScore(Request $request){
        //dd($request->all());
        $studentId   =   $request->studentId;
        $checkAssignment    =   LMSAssignment::findOrFail($request->assignmentId);
        if ($checkAssignment){
            if ($checkAssignment->score>=$request->mark){
                $check  =   LMSAssignmentStudentScore::where([
                    'student_id'    =>  $studentId,
                    'assignment_id' =>  $request->assignmentId,
                ])->first();
                if ($check){
                    $check->score   =   $request->mark;
                    if ($check->update()){
                        return response()->json([
                            'status'    =>  'success'
                        ]);
                    }
                    else{
                        return response()->json([
                            'status'    =>  'fail',
                            'message'   =>  'Fail to save score'
                        ]);
                    }
                }
                else{
                    $scoreAssignment    =   new LMSAssignmentStudentScore;
                    $scoreAssignment->student_id    =   $studentId;
                    $scoreAssignment->assignment_id =   $request->assignmentId;
                    $scoreAssignment->score         =   $request->mark;
                    if ($scoreAssignment->save()){
                        return response()->json([
                            'status'    =>  'success'
                        ]);
                    }
                    else{
                        return response()->json([
                            'status'    =>  'fail',
                            'message'   =>  'Fail to save score'
                        ]);
                    }
                }
            }
            else{
                return response()->json([
                    'status'    =>  'fail',
                    'message'    =>  'Score cant be greater then max score',
                ]);
            }


        }
        else{
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Assignment Not Found',
            ]);
        }


    }

    public function attemptAssignmentViewAdmin($assignmentId,$studentId)
    {
        $assignment             =   LMSAssignment::findOrFail($assignmentId);
        $assignmentAttachment   =   LMSAssignmentAttachment::where('assignment_id',$assignmentId)->get();

        $student_details    =   MyHelper::singleUserDetail($studentId,'student');

        if (LMSAssignmentAttempt::where([
            'student_id'    =>  $studentId,
            'assignment_id' =>  $assignmentId,
        ])->exists()){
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


            /*return view('lms.admin-view-assignment',[
                'assignmentAttachment'  =>  $assignmentAttachment,
                'assignment'            =>  $assignment,
                'studentId'             =>  $studentId,
                'assignmentId'          =>  $assignmentId,
                'attempted'             =>  1,
                'retrieveUpload'        =>  $retrieveUpload,
                'retrieveScore'         =>  $retrieveScore,
                'student_details'       =>  $student_details,
            ]);*/
            return view('lms.admin-view-assignment_new',[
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
               /* return view('lms.admin-view-assignment',[
                    'assignmentAttachment'  =>  $assignmentAttachment,
                    'assignment'            =>  $assignment,
                    'studentId'             =>  $studentId,
                    'assignmentId'          =>  $assignmentId,
                    'attempted'             =>  0,
                    'student_details'       =>  $student_details,
                ]);*/
                return view('lms.admin-view-assignment_new',[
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

    public function resultAssignment($assignmentId,$secId){
        //dd($assignmentId);
        $allAttemptedAssignment   =   LMSAssignmentAttempt::where('assignment_id',$assignmentId)
                                        ->distinct('student_id')
                                        ->select('student_id')
                                        ->orderBy('student_id')
                                        ->get();
        foreach ($allAttemptedAssignment as $key=>$sinStud){
            $allAttemptedAssignment[$key]['student_detail']   =   MyHelper::singleUserDetail($sinStud->student_id,"student");
        }
        //dd($allAttemptedAssignment);
     /*   return view('lms.result-assignment',[
            'allAttemptedAssignment'  =>  $allAttemptedAssignment,
            'assignmentId'            =>  $assignmentId,
            'secId'                   =>  $secId
        ]);  */
        return view('lms.result-assignment_new',[
            'allAttemptedAssignment'  =>  $allAttemptedAssignment,
            'assignmentId'            =>  $assignmentId,
            'secId'                   =>  $secId
        ]);
    }

    public function studentAttemptAssignment(Request $request){
        //dd($request->all());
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

            //check if student has this subject
            //$studentId   =   22;
            //$studentId   =   AdmittedStudent::first()->id;
            if (Auth::user()->user_type == "student") {
                $studentId = Auth::user()->user_id;
            } else {
                return redirect()->back()->with('error', "Only student can submit");
            }


            if ($checkAssignment->online_submit == 1) {
                $lmsAttemptAssignment = new LMSAssignmentAttempt;
                $lmsAttemptAssignment->student_id = $studentId;
                $lmsAttemptAssignment->assignment_id = $request->assignmentId;
                $lmsAttemptAssignment->attachment = $request->onlineEdit;
                $lmsAttemptAssignment->file = 0;
                $lmsAttemptAssignment->save();
            }
            if ($checkAssignment->file_upload == 1) {
                foreach ($request->fileUpload as $key => $value) {
                    if ($value <> null) {
                        $filenameWithExt = $value->getClientOriginalName();
                        //get file name
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        //get file extension
                        $extension = $value->getClientOriginalExtension();
                        //file name with date, to be stored in database
                        $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                        //upload image to public/attachments folder
                        if ($value->storeAs('public/LMS/Assignment/attempt/original/', $fileNameToStore)) {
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


            return redirect()->back()->with('success', 'Assignment Submission Successful');
        }
        else{
            return redirect()->back()->with('error', 'Cant attempt in draft mode');
        }
    }

    public function attemptAssignment($assignmentId){
        //check if student has this subject
        //$studentId   =   22;
        $assignment             =   LMSAssignment::findOrFail($assignmentId);
        if ($assignment->status=="live") {
            $auth_user = Auth::user();
            $auth_user_type = $auth_user->user_type;
            if (($auth_user_type == "super_admin") || ($auth_user_type == "admin")) {
                //$studentId       =  AdmittedStudent::first()->id;
                return redirect()->back()->with('error', "Only student can submit");

            } elseif ($auth_user_type == "student") {
                $auth_user_id = $auth_user->user_id;
                $studentId = $auth_user_id;
            } else {
                dd("other");
            }
            $student_details = MyHelper::singleUserDetail($studentId, 'student');

            $assignmentAttachment = LMSAssignmentAttachment::where('assignment_id', $assignmentId)->get();

            if (LMSAssignmentAttempt::where([
                'student_id' => $studentId,
                'assignment_id' => $assignmentId,
            ])->exists()) {
                $retrieveUpload = LMSAssignmentAttempt::where([
                    'student_id' => $studentId,
                    'assignment_id' => $assignmentId
                ])->get();

                $retrieveScore = LMSAssignmentStudentScore::where([
                    'student_id' => $studentId,
                    'assignment_id' => $assignmentId
                ])->select('score')
                    ->first();
                if ($retrieveScore) {
                    $retrieveScore = $retrieveScore->score;
                } else {
                    $retrieveScore = null;
                }

                /*return view('lms.attempt-assignment', [
                    'assignmentAttachment' => $assignmentAttachment,
                    'assignment' => $assignment,
                    'studentId' => $studentId,
                    'assignmentId' => $assignmentId,
                    'attempted' => 1,
                    'retrieveUpload' => $retrieveUpload,
                    'retrieveScore' => $retrieveScore,
                    'student_details' => $student_details
                ]);*/
                return view('lms.attempt-assignment_new', [
                    'assignmentAttachment' => $assignmentAttachment,
                    'assignment' => $assignment,
                    'studentId' => $studentId,
                    'assignmentId' => $assignmentId,
                    'attempted' => 1,
                    'retrieveUpload' => $retrieveUpload,
                    'retrieveScore' => $retrieveScore,
                    'student_details' => $student_details
                ]);
            } else {
                if ($assignment) {
                   /* return view('lms.attempt-assignment', [
                        'assignmentAttachment' => $assignmentAttachment,
                        'assignment' => $assignment,
                        'studentId' => $studentId,
                        'assignmentId' => $assignmentId,
                        'attempted' => 0,
                        'student_details' => $student_details
                    ]);*/
                    return view('lms.attempt-assignment_new', [
                        'assignmentAttachment' => $assignmentAttachment,
                        'assignment' => $assignment,
                        'studentId' => $studentId,
                        'assignmentId' => $assignmentId,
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

    public function updateAssignmentStatus(Request $request){
        //dd('aaa');
        if (LMSAssignmentAttempt::where('assignment_id',$request->assignmentId)->exists()){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  'Assignment is Attempted',
            ]);
        }
        else{
            $updateStatus = LMSAssignment::findOrFail($request->assignmentId);
            $updateStatus->status   =   $request->status;
            if ($updateStatus->update()){
                return response()->json([
                    'status'    =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Failed to change Assignment Status',
                ]);
            }
        }
    }

    public function deleteAssignment(Request $request){
        //dd($request->all());
        //check if assignment is attempted
        if (LMSAssignmentAttempt::where('assignment_id',$request->assignment_Id)->exists()){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  'Assignment already Attempted.',
            ]);
        }
        else{
            $checkAssignmentAttachment    =   LMSAssignmentAttachment::where('assignment_id',$request->assignment_Id)->get();
            foreach ($checkAssignmentAttachment as $singleAttachment ){
                if (Storage::delete('public/LMS/Assignment/original/'.$singleAttachment->attachment)){
                }
                else{
                    return response()->json([
                        'status'    =>  'error',
                        'message'   =>  'Attachment cant be deleted.',
                    ]);
                }
            }

            if (LMSAssignment::findOrFail($request->assignment_Id)->delete()){
                return response()->json([
                    'status'    =>  'success',
                    'message'   =>  'Assignment Deleted Successfully.',
                ]);
            }

        }
    }

    public function updateAssignment(Request $request)
    {
        //dd($request->all());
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
            return redirect()->back()->with('success','Assignment Updated Successful.');
        }
        else{
            return redirect()->back()->with('error','Assignment Not Found');
        }
    }

    public function saveAssignment(Request $request){
//        dd($request->all());
        $request->validate([
            'title'             =>  'required',
            'description'       =>  'required',
            'file_attachment'   =>  'required',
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
        $user   =   MyHelper::loginUserDetails();
        //dd($user);
        $newLMSAssignment->created_by      =   $user->user_type;
        $newLMSAssignment->created_by_id   =   $user->user_id;
        $newLMSAssignment->created_by_id   =   $user->user_id;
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
        $newLMSAssignment->section_id               =   $request->sectionId;

        if ($request->afterDueDate){
            $newLMSAssignment->enable_submit_after_due  =   1;
        }
        if ($newLMSAssignment->save()){
//            dd('aa');
            $filenameWithExt    =   $request->file_attachment->getClientOriginalName();
            //get file name
            $filename   =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            //get file extension
            $extension  =   $request->file_attachment->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            //upload image to public/attachments folder
            if ($request->file('file_attachment')->storeAs('public/LMS/Assignment/original',$fileNameToStore)){

                $fileNameToStore_withoutextension = $filename . '_' . time();
                $doc_path = Storage::path('/public/LMS/Assignment/original/' . $fileNameToStore);
                if ($extension=="docx"||$extension=="doc"||$extension=="xlsx"||$extension=="xls"||$extension=="ppt"||$extension=="pptx"){
                    $converter = new AbiOfficeConverter($doc_path,Storage::path('/public/LMS/Assignment/converted/'));
                    $converter->convertTo($fileNameToStore_withoutextension . ".pdf");
                    $extension  =   "pdf";
//                dd($converter);
                }
                else{
                    $request->file('file_attachment')->storeAs('public/LMS/Assignment/converted',$fileNameToStore);
                }

                $lmsAssignmentAttachment    =   new LMSAssignmentAttachment;
                $lmsAssignmentAttachment->assignment_id = $newLMSAssignment->id;
                $lmsAssignmentAttachment->original_attachment    = $fileNameToStore;
                $lmsAssignmentAttachment->attachment    = $fileNameToStore_withoutextension .".". $extension;
                if ($lmsAssignmentAttachment->save()){
                    if ($request->assSubmitType=='file_upload'){
                        foreach ($request->fileType as $key=>$value){
                            $newAssignmentAttachment = new LMSAssignmentFileType;
                            $newAssignmentAttachment->assignment_id =   $newLMSAssignment->id;
                            $newAssignmentAttachment->file_type_id  =   $value;
                            $newAssignmentAttachment->save();
                        }
                    }
                    return redirect()->back()->with('success', $request->type.' save successful.');
                }
            }

        }


    }

    public function deleteQuiz(Request $request){
        if (LMSQuizSelectedQuestion::where('quiz_id',$request->quizId)->exists()){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  "Question already assigned"
            ]);
        }
        else{
            if (LMSQuiz::findOrFail($request->quizId)->delete()){
                return response()->json([
                    'status'    =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  "Fail to delete the Quiz"
                ]);
            }
        }
    }

    public function updateQuizScore(Request $request){
        //dd($request->all());
        $detail     =   LMSQuizAttempt::findOrFail($request->attemptId);
        $qnDetail   =   LMSQuestionBankQuestion::findOrFail($detail->question_id);
        if ($qnDetail->mark<$request->mark){
            return response()->json([
                'status'    =>  'greater',
            ]);
        }
        else{
            $detail->marks_obtained =   $request->mark;
            if ($detail->update()){
                return response()->json([
                    'status'    =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                ]);
            }
        }

    }

    public function attemptQuizViewAdmin($quizId,$studentId){
        $retrieveQuizDetail =   LMSQuiz::findOrFail($quizId);

        $retrieveStudentAnswers =   LMSQuizStudentAnswer::where([
            'quiz_id'     =>  $quizId,
            'student_id'  =>  $studentId,
            'deleted_at'  =>  null,
        ])->get();

        //dd($retrieveStudentAnswers);

        $questionDistribution   =   DB::table('l_m_s_quiz_question_distributions as qnDis')
            ->where([
                'qnDis.quiz_id'   =>  $quizId,
                'qnDis.deleted_at'   =>  null,
            ])
            ->orderBy('mark','ASC')
            ->get();

        $retrieveQuizQuestion =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->where([
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId,
                'qn.deleted_at'  =>  null
            ])
            ->select('*','selQn.id as attemptQnId')
            ->get();

        $retrieveQuizQuestionAnswers =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->join('l_m_s_question_bank_answers as ans','qn.id','=','ans.qn_id')
            ->where([
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId,
                'qn.deleted_at'  =>  null,
                'ans.deleted_at'  =>  null,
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
                'qn.deleted_at'  =>  null,
                'ans.deleted_at'  =>  null,
            ])
            ->select('ans.*')
            ->orderBy('ans.id','ASC')
            ->get();



        return view('lms.attempt-quiz-view-admin',[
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

    public function quizResult($quizId){
        //dd($quizId);
        $allAttemptedQuiz   =   LMSQuizStudentAnswer::where([
            'quiz_id'   =>  $quizId,
            'deleted_at'   =>  null,
        ])->distinct('student_id')->select('student_id')->get();
        foreach ($allAttemptedQuiz as $key=>$sinStud){
            $allAttemptedQuiz[$key]['student_detail']   =   MyHelper::singleUserDetail($sinStud->student_id,"student");
        }
        return view('lms.result-quiz',[
            'allAttemptedQuiz'  =>  $allAttemptedQuiz,
            'quizId'            =>  $quizId,
        ]);
    }

    public function updateQuizStatus(Request $request){
        //dd($request->all());
        if (LMSQuizAttempt::where('quiz_id',$request->quizId)->exists()){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  'Quiz is Already Attempted.',
            ]);
        }
        else{
            $updateStatus = LMSQuiz::findOrFail($request->quizId);
            $updateStatus->status   =   $request->status;
            if ($updateStatus->update()){
                return response()->json([
                    'status'    =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  'Failed to change Status',
                ]);
            }

        }
    }

    public function attemptQuizView($quizId,$studentId)
    {
        $retrieveQuizDetail =   LMSQuiz::findOrFail($quizId);

        $retrieveStudentAnswers =   LMSQuizStudentAnswer::where([
                                    'quiz_id'     =>  $quizId,
                                    'student_id'  =>  $studentId,
                                ])->get();

        $questionDistribution   =   DB::table('l_m_s_quiz_question_distributions as qnDis')
            ->where([
                'qnDis.quiz_id'   =>  $quizId,
            ])
            ->orderBy('mark','ASC')
            ->get();

        $retrieveQuizQuestion =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->where([
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId
            ])
            ->select('*')
            ->get();

        $retrieveQuizQuestionAnswers =   DB::table('l_m_s_quiz_attempts as selQn')
            ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.question_id')
            ->join('l_m_s_question_bank_answers as ans','qn.id','=','ans.qn_id')
            ->where([
                'selQn.quiz_id'     =>  $quizId,
                'selQn.student_id'  =>  $studentId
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
                'selQn.student_id'  =>  $studentId
            ])
            ->select('ans.*')
            ->orderBy('ans.id','ASC')
            ->get();
        $student_details = MyHelper::singleUserDetail($studentId, 'student');

        /*return view('lms.attempt-quiz-view',[
            'quizId'                            =>  $quizId,
            'retrieveQuizQuestion'              =>  $retrieveQuizQuestion,
            'questionDistribution'              =>  $questionDistribution,
            'studentId'                         =>  $studentId,
            'retrieveQuizQuestionAnswers'       =>  $retrieveQuizQuestionAnswers,
            'retrieveQuizQuestionAnswersBlank'  =>  $retrieveQuizQuestionAnswersBlank,
            'retrieveStudentAnswers'            =>  $retrieveStudentAnswers,
            'retrieveQuizDetail'                =>  $retrieveQuizDetail,
        ]);*/
        return view('lms.attempt-quiz-view_new',[
            'quizId'                            =>  $quizId,
            'retrieveQuizQuestion'              =>  $retrieveQuizQuestion,
            'questionDistribution'              =>  $questionDistribution,
            'studentId'                         =>  $studentId,
            'retrieveQuizQuestionAnswers'       =>  $retrieveQuizQuestionAnswers,
            'retrieveQuizQuestionAnswersBlank'  =>  $retrieveQuizQuestionAnswersBlank,
            'retrieveStudentAnswers'            =>  $retrieveStudentAnswers,
            'retrieveQuizDetail'                =>  $retrieveQuizDetail,
            'student_details'                   =>  $student_details,
        ]);
    }

    public function submitQuiz(Request $request)
    {
        //dd($request->all());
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

                            if ($value != null) {
                                if (is_array($value)) {
                                    $c = 0;

                                    if ($checkQnType == 'checkbox') {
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
                                        if ($quizDetail->score_based == 1) {
                                            $questionMark = LMSQuestionBankQuestion::findOrFail($singleQuestion->question_id);
                                            /*$totCorrectAnswer   =   LMSQuestionBankAnswer::where([
                                                'correct'   =>  1,
                                                'qn_id'     =>  $qnId
                                            ])->count();*/

                                            if ($quizDetail->partial_score == 1) {
                                                if ($quizDetail->negative_score == 1) {
                                                    if (($countCorrectAnswers == $countCorrect)&&($countIncorrect==0)) {
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        $markSecured->marks_obtained = $questionMark->mark;
                                                        $markSecured->update();
                                                    }
                                                    else{
                                                        $markSecured = LMSQuizAttempt::findOrFail($singleQuestion->id);
                                                        //$markSecured->marks_obtained = -($questionMark->mark) * ($quizDetail->negative_point_numerator / $quizDetail->negative_point_denomenator);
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


                                    /*foreach ($value as $k => $v) {
                                        if ($v != null) {
                                            $c = 1;
                                            $saveStudentAnswer = new LMSQuizStudentAnswer;
                                            $saveStudentAnswer->quiz_id     =    $request->quizId;
                                            $saveStudentAnswer->qn_id       =    $qnId;
                                            $saveStudentAnswer->student_id  =    $request->studentId;
                                            if ($checkQnType == 'checkbox') {
                                                $saveStudentAnswer->answer_id   =   $v;
                                                $saveStudentAnswer->answer      =   null;
                                            }
                                            elseif ($checkQnType == 'blank') {
                                                $saveStudentAnswer->answer_id = $k;
                                                $saveStudentAnswer->answer    = $v;
                                            }
                                            $saveStudentAnswer->save();
                                        }
                                    }*/

                                    /*if ($c == 1) {
                                        $count++;
                                    }*/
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
                            /*if (($checkQnType=='multiple')||($checkQnType=='trueFalse')||($checkQnType=='checkbox')||($checkQnType=='blank')) {
                                if ($quizDetail->score_based==1){
                                            if ($quizDetail->partial_score == 1) {
                                                if ($quizDetail->negative_score == 1) {

                                                } elseif ($quizDetail->negative_score == 0) {

                                                }
                                            } elseif ($quizDetail->partial_score == 0) {
                                                if ($quizDetail->negative_score == 1) {

                                                } elseif ($quizDetail->negative_score == 0) {

                                                }
                                            }
                                        }
                                        elseif ($quizDetail->score_based==0){
                                            //do nothing
                                        }

                            }*/


                        }
                    }
                }
            }
            return redirect()->back()->with('success', 'You have successfully submitted the quiz');
        }
    }

    public function attemptQuizTest($quizId,Request $request)
    {
        $checkQuiz = LMSQuiz::findOrFail($quizId);
        if ($checkQuiz->status == "live") {
            $auth_user       =   Auth::user();
            $auth_user_type  =   $auth_user->user_type;
            //dd($auth_user_type);
            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                //$studentId       =  AdmittedStudent::first()->id;
                return redirect()->back()->with('error', "Only student can Attempt");
            }
            elseif ($auth_user_type=="student"){
                $auth_user_id    =  $auth_user->user_id;
                $studentId       =  $auth_user_id;
            }
            else{
                dd("other");
            }
            $student_details = MyHelper::singleUserDetail($studentId, 'student');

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
                        'qnDis.deleted_at' => null,
                    ])
                    ->orderBy('mark', 'ASC')
                    ->get();

                $retrieveQuizQuestion = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->where([
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at'    =>  null,
                    ])
                    ->select('*')
                    ->get();

                $retrieveQuizQuestionAnswers = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->join('l_m_s_question_bank_answers as ans', 'qn.id', '=', 'ans.qn_id')
                    ->where([
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at'    =>  null,
                        'ans.deleted_at'    =>  null,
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
                        'qn.deleted_at'    =>  null,
                        'ans.deleted_at'    =>  null,
                    ])
                    ->select('ans.*')
                    ->orderBy('ans.id', 'ASC')
                    ->get();

                $alreadySaved = 1;
                //dd($retrieveQuizQuestion);
            } else {
                $questionDistribution = DB::table('l_m_s_quiz_question_distributions as qnDis')
                    ->where([
                        'qnDis.quiz_id' => $quizId,
                        'qnDis.deleted_at' => null,
                    ])
                    ->orderBy('mark', 'ASC')
                    ->get();

                $retrieveRandQuizQuestion = DB::table('l_m_s_quiz_selected_questions as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.qn_id')
                    ->where([
                        'selQn.quiz_id'    =>  $quizId,
                        'selQn.deleted_at' =>  null,
                        'qn.deleted_at'    =>  null,
                    ])
                    ->select('*')
                    ->orderBy(DB::raw('RAND()'))
                    ->get();
                //dd($questionDistribution,$retrieveRandQuizQuestion);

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
                        'qn.deleted_at'    =>  null,
                    ])
                    ->select('*')
                    ->get();

                $retrieveQuizQuestionAnswers = DB::table('l_m_s_quiz_attempts as selQn')
                    ->join('l_m_s_question_bank_questions as qn', 'qn.id', '=', 'selQn.question_id')
                    ->join('l_m_s_question_bank_answers as ans', 'qn.id', '=', 'ans.qn_id')
                    ->where([
                        'selQn.quiz_id' => $quizId,
                        'selQn.student_id' => $studentId,
                        'qn.deleted_at'    =>  null,
                        'ans.deleted_at'    =>  null,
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
                        'qn.deleted_at'    =>  null,
                        'ans.deleted_at'    =>  null,
                    ])
                    ->select('ans.*')
                    ->orderBy('qn.id', 'ASC')
                    ->get();
            }

            /*return view('lms.attempt-quiz', [
                'quizId'                            => $quizId,
                'retrieveQuizQuestion'              => $retrieveQuizQuestion,
                'questionDistribution'              => $questionDistribution,
                'alreadySaved'                      => $alreadySaved,
                'studentId'                         => $studentId,
                'retrieveQuizQuestionAnswers'       => $retrieveQuizQuestionAnswers,
                'retrieveQuizQuestionAnswersBlank'  => $retrieveQuizQuestionAnswersBlank,
                'attempted'                         => $attempted,
            ]);*/
            return view('lms.attempt-quiz_new', [
                'quizId'                            => $quizId,
                'retrieveQuizQuestion'              => $retrieveQuizQuestion,
                'questionDistribution'              => $questionDistribution,
                'alreadySaved'                      => $alreadySaved,
                'studentId'                         => $studentId,
                'retrieveQuizQuestionAnswers'       => $retrieveQuizQuestionAnswers,
                'retrieveQuizQuestionAnswersBlank'  => $retrieveQuizQuestionAnswersBlank,
                'attempted'                         => $attempted,
                'student_details' => $student_details
            ]);
        }
        else{
            return redirect()->back()->with('error',"Quiz is not online");
            //return redirect()->route('lms-subject-view',[$checkQuiz->subject_id])->with('error','Quiz is not online');
        }
    }

    public function saveQuizQuestions(Request $request){
        //dd($request->all());
        $selectedQuestion    =   explode(',',$request->quizQn);
        //dd(($selectedQuestion));
        for ($i=0;$i<count($selectedQuestion);$i++){
            $quizQuestion   =   new LMSQuizSelectedQuestion;
            $quizQuestion->quiz_id  =   $request->quizId;
            $quizQuestion->qn_id    =   $selectedQuestion[$i];
            $quizQuestion->status   =   "active";
            $quizQuestion->save();
        }
        return redirect()->route('generate-random-question',$request->quizId)->with('success','Question Save Successful');
        //return redirect()->back()->with('success','Question Save Successful');
    }

    public function generateRandomQuestion($quizId){
        $category   =   DB::table('l_m_s_quiz_question_categories as quizCat')
                        ->join('l_m_s_question_bank_categories as cat','cat.id','=','quizCat.quiz_category_id')
                        ->where([
                            'quizCat.quiz_id'   =>  $quizId,
                            'cat.deleted_at'   =>  null,
                        ])
                        ->get();

        $questionDistribution   =   DB::table('l_m_s_quiz_question_distributions as qnDis')
                                    ->where([
                                        'qnDis.quiz_id'   =>  $quizId,
                                        'qnDis.deleted_at'   =>  null,
                                    ])
                                    ->orderBy('mark','ASC');
                                    //->get();
        /*$questionCount   =   DB::table('l_m_s_quiz_question_distributions as qnDis')
                                ->where([
                                    'qnDis.quiz_id'   =>  $quizId,
                                    'qnDis.deleted_at'   =>  null,
                                ])
                                ->sum('total_question');*/
        $questionCount          =   $questionDistribution->sum('total_question');
        $questionCount          =   (int)$questionCount;
        $questionDistribution   =   $questionDistribution->get();

        $selectedQn =   0;
        if (LMSQuizSelectedQuestion::where('quiz_id',$quizId)->exists()){
            $retrieveRandomQuestion =   DB::table('l_m_s_quiz_selected_questions as selQn')
                                        ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.qn_id')
                                        ->where([
                                            'selQn.quiz_id' =>  $quizId,
                                            'qn.deleted_at' =>  null,
                                            'selQn.deleted_at' =>  null,
                                        ])
                                        ->select('*')
                                        ->get();

            $retrieveRandomQuestionAnswers =   DB::table('l_m_s_quiz_selected_questions as selQn')
                                                ->join('l_m_s_question_bank_questions as qn','qn.id','=','selQn.qn_id')
                                                ->join('l_m_s_question_bank_answers as ans','qn.id','=','ans.qn_id')
                                                ->where([
                                                    'selQn.quiz_id' =>  $quizId,
                                                    'qn.deleted_at' =>  null,
                                                    'selQn.deleted_at' =>  null,
                                                    'ans.deleted_at' =>  null,
                                                ])
                                                ->select('ans.*')
                                                ->get();

            $selectedQn =   1;
            //dd($retrieveRandomQuestion);
        }
        else{
            $retrieveRandomQuestion =   DB::table('l_m_s_question_bank_categories as qnBankCat')
                ->join('l_m_s_quiz_question_categories as quizCat','qnBankCat.id','=','quizCat.quiz_category_id')
                ->join('l_m_s_question_bank_questions as qn','quizCat.quiz_category_id','=','qn.qbCategory_id')
                ->join('l_m_s_quiz_question_distributions as dis','dis.mark','=','qn.mark')
                ->where([
                    'quizCat.quiz_id'   =>  $quizId,
                    'dis.quiz_id'       =>  $quizId,
                    'qnBankCat.deleted_at'       =>  null,
                    'qn.deleted_at'       =>  null,
                    'dis.deleted_at'       =>  null,
                ])
                ->orderBy('qn.mark','ASC')
                ->select('qn.question','qn.mark','qn.id as qn_id','qn.qn_type','qn.max_file_size','qn.max_char')
                ->orderBy(DB::raw('RAND()'))
                ->get();

            $retrieveRandomQuestionAnswers  = LMSQuestionBankAnswer::all();

            $selectedQn =   0;
            //dd($questionCount==$retrieveRandomQuestion->count());
            //dd($questionCount,$questionDistribution,$retrieveRandomQuestion->count());
        }

     /*   return view('lms.random-question-generate',[
                'quizId'                        =>  $quizId,
                'category'                      =>  $category,
                'questionDistribution'          =>  $questionDistribution,
                'retrieveRandomQuestion'        =>  $retrieveRandomQuestion,
                'selectedQn'                    =>  $selectedQn,
                'retrieveRandomQuestionAnswers' =>  $retrieveRandomQuestionAnswers,
                'questionCount'                 =>  $questionCount,
        ]);  */
        return view('lms.random-question-generate_new',[
            'quizId'                        =>  $quizId,
            'category'                      =>  $category,
            'questionDistribution'          =>  $questionDistribution,
            'retrieveRandomQuestion'        =>  $retrieveRandomQuestion,
            'selectedQn'                    =>  $selectedQn,
            'retrieveRandomQuestionAnswers' =>  $retrieveRandomQuestionAnswers,
            'questionCount'                 =>  $questionCount,
        ]);
    }

    public function deleteQuizQnDistribution(Request $request){
        //dd($request->all());
        if (LMSQuizSelectedQuestion::where('quiz_id',$request->quizId)->exists()){
            return response()->json([
                'status'    =>  'QuestionAlreadySelected',
            ]);
        }
        else{
            if (LMSQuizQuestionDistribution::where('quiz_id',$request->quizId)->count()>1){
                if (LMSQuizQuestionDistribution::findOrFail($request->qnDistributionId)->delete()){
                    return response()->json([
                        'status'    =>  'success',
                    ]);
                }
                else{
                    return response()->json([
                        'status'    =>  'fail',
                    ]);
                }
            }
            else{
                return response()->json([
                    'status'    =>  'onlyOne',
                ]);
            }
        }
    }

    public function updateQuiz(Request $request){
        $request->validate([
            'quizTitle'         =>  'required',
            'quizDescription'   =>  'required',
            'availableFromDate' =>  'required',
            'availableFromTime' =>  'required',
            'availableTillDate' =>  'required',
            'availableTillTime' =>  'required',
            'questionCategory'  =>  'required',
            'duration'          =>  'required|numeric',
        ]);
        //dd($request->all());
        $updateQuiz    =   LMSQuiz::findOrFail($request->quizId);
        $updateQuiz->quizTitle                   =   $request->quizTitle;
        $updateQuiz->quizDescription             =   $request->quizDescription;
        $updateQuiz->score_based                 =   $request->editScoreBased;
        $updateQuiz->total_score                 =   $request->totalScore;
        $updateQuiz->partial_score               =   $request->editPartialMarking;
        $updateQuiz->negative_score              =   $request->editNegativeMarking;
        $updateQuiz->negative_point_numerator    =   $request->negativeScoreNumerator;
        $updateQuiz->negative_point_denomenator  =   $request->negativeScoreDenominator;
        $updateQuiz->available_date              =   $request->availableFromDate;
        $updateQuiz->available_time              =   $request->availableFromTime;
        $updateQuiz->till_date                   =   $request->availableTillDate;
        $updateQuiz->till_time                   =   $request->availableTillTime;
        $updateQuiz->duration                    =   $request->duration;
        if ($request->afterDueDate){
            $updateQuiz->enable_submit_after_due  =   1;
        }
        else{
            $updateQuiz->enable_submit_after_due  =   0;
        }
        if ($updateQuiz->update()){
            $deletePrevLMSQuizQuestionCategory =   LMSQuizQuestionCategory::where('quiz_id',$request->quizId)->delete();
            foreach ($request->questionCategory as $key=>$value){
                $newQuizCategory    =    new LMSQuizQuestionCategory;
                $newQuizCategory->quiz_id           =   $request->quizId;
                $newQuizCategory->quiz_category_id  =   $value;
                $newQuizCategory->save();
            }

            $deletePrevQuizQuestionDistribution =   LMSQuizQuestionDistribution::where('quiz_id',$request->quizId)->delete();
            foreach ($request->mark as $key1=>$value1){
                $newQuizQuestionDistribution    =   new LMSQuizQuestionDistribution;
                $newQuizQuestionDistribution->quiz_id            =  $request->quizId;
                $newQuizQuestionDistribution->mark               =  $request->mark[$key1];
                $newQuizQuestionDistribution->required_question  =  $request->noOfQuestion[$key1];
                $newQuizQuestionDistribution->total_question     =  $request->selectQuestion[$key1];
                $newQuizQuestionDistribution->save();
            }
            return redirect()->back()->with('success','Success in Updating Quiz');
        }
        else{
            return redirect()->back()->with('error','Error in Updating Quiz');
        }
    }

    public function saveNewQuiz(Request $request){
        //dd($request->all());
        $request->validate([
            'subjectId'         =>  'required',
            'quizTitle'         =>  'required',
            'quizDescription'   =>  'required',
            'scoreBased'        =>  'required',
            'partialScore'      =>  'required',
            'availableFromDate' =>  'required',
            'availableFromTime' =>  'required',
            'availableTillDate' =>  'required',
            'availableTillTime' =>  'required',
            'questionCategory'  =>  'required',
            'duration'          =>  'required|numeric',
            //'afterDueDate'      =>  'required',
        ]);
        if ($request->scoreBased==1){
            $request->validate([
                'gradings'  =>  'required'
            ]);
            if ($request->gradings=='grades'){
                $request->validate([
                    'grades'  =>  'required'
                ]);
            }
        }
        DB::beginTransaction();
        try {
            $newQuiz    =   new LMSQuiz;
            $newQuiz->acc_session_id              =   $this->currentSessionId;
            $user   =   MyHelper::loginUserDetails();
            $newQuiz->created_by      =   $user->user_type;
            $newQuiz->created_by_id   =   $user->user_id;
            $newQuiz->subject_id                  =   $request->subjectId;
            $newQuiz->class_id                    =   $request->classId;
            $newQuiz->quizTitle                   =   $request->quizTitle;
            $newQuiz->quizDescription             =   $request->quizDescription;
            $newQuiz->score_based                 =   $request->scoreBased;
            $newQuiz->total_score                 =   $request->totalScore;
            $newQuiz->partial_score               =   $request->partialScore;
            $newQuiz->negative_score              =   $request->negativeMarking;
            $newQuiz->negative_point_numerator    =   $request->negativeScoreNumerator;
            $newQuiz->negative_point_denomenator  =   $request->negativeScoreDenominator;
            $newQuiz->available_date              =   $request->availableFromDate;
            $newQuiz->available_time              =   $request->availableFromTime;
            $newQuiz->till_date                   =   $request->availableTillDate;
            $newQuiz->till_time                   =   $request->availableTillTime;
            $newQuiz->section_id                  =   $request->sectionId;
            $newQuiz->duration                    =   $request->duration;
            if ($request->afterDueDate){
                $newQuiz->enable_submit_after_due  =   1;
            }


            if ($request->scoreBased==1){
                $newQuiz->grade_scale_type            =   $request->gradings;
                if ($request->gradings=='grades'){
                    $newQuiz->grade_scale_id              =   $request->grades;
                }
            }
            $newQuiz->save();


            foreach ($request->questionCategory as $key=>$value){
                    $newQuizCategory    =    new LMSQuizQuestionCategory;
                    $newQuizCategory->quiz_id           =   $newQuiz->id;
                    $newQuizCategory->quiz_category_id  =   $value;
                    $newQuizCategory->save();
        }

            foreach ($request->mark as $key1=>$value1){
                if (!LMSQuizQuestionDistribution::where([
                    'quiz_id'   =>  $newQuiz->id,
                    'mark'      =>  $request->mark[$key1]
                ])->exists()) {
                    $newQuizQuestionDistribution = new LMSQuizQuestionDistribution;
                    $newQuizQuestionDistribution->quiz_id = $newQuiz->id;
                    $newQuizQuestionDistribution->mark = $request->mark[$key1];
                    $newQuizQuestionDistribution->required_question = $request->noOfQuestion[$key1];
                    $newQuizQuestionDistribution->total_question = $request->selectQuestion[$key1];
                    $newQuizQuestionDistribution->save();
                }
            }
            DB::commit();
            return redirect()->back()->with('success','Success in Creating Quiz');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',"Something went wrong");
        }
    }

    public function deleteLMSPost(Request $request){
        //dd($request->all());
        if (LMSPost::findOrFail($request->postId)->delete()){
            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    public function deleteLMSPostComment(Request $request){
        //dd($request->all());
        if (LMSPostComment::findOrFail($request->commentId)->delete()){
            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    public function saveLMSPostComment(Request $request){
        //dd($request->all());
        $request->validate([
            'myComment' => 'required',
        ]);
        $newPostComment  =   new LMSPostComment;
        $newPostComment->post_id          =   $request->postId;
        $newPostComment->comment          =   $request->myComment;
        $user   =   Auth::user();
        $user_type  =   $user->user_type;
        //dd($user);
        $newPostComment->commented_by     =   $user_type;
        $newPostComment->commented_by_id  =   $user->user_id;
        if ($user_type=="super_admin"||$user_type=="admin"){
            $name    =   $user_type;
            $photo   =   \asset('storage/male.jpg');
        }
        else{
            $user_details   =   MyHelper::singleUserDetail($user->user_id,$user_type);
//            $user_details   =   MyHelper::getUserDetail($user_type,$user->user_id);
//            dd($user_details);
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

    public function saveNewPost(Request $request){
        //dd($request->all());
        $request->validate([
            'postMessage' =>  'required',
            'subjectId'   =>  'required',
            //'postFile'    =>  'required|mimes:doc,docx,xls,xlsx,pdf,jpg,jpeg,gif,ppt,pptx',
        ]);

        $fileNameToStore    =   null;
        if ($request->exists('postFile')){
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
        $saveNewLMSPost->acc_session_id           =   $this->currentSessionId;
        $saveNewLMSPost->post_message   =   $request->postMessage;
        $saveNewLMSPost->subject_id     =   $request->subjectId;
        $saveNewLMSPost->class_id       =   $request->classId;
        $saveNewLMSPost->section_id     =   $request->sectionId;

        $user   =   MyHelper::loginUserDetails();
        //dd($user);
        //dd($this->user);
        $saveNewLMSPost->posted_by      =   $user->user_type;
        $saveNewLMSPost->posted_by_id   =   $user->user_id;
        $saveNewLMSPost->file_title     =   $fileNameToStore;
        if ($saveNewLMSPost->save()){
            return redirect()->back()->with('success','Post saved successfully.');
        }
        else{
            return redirect()->back()->with('error','Post saved unsuccessful.');
        }

    }

    public function deleteLMSAnswer(Request $request){
        //dd($request->all());
        $retrieveQnId   =   LMSQuestionBankAnswer::findOrFail($request->answerId);
        if (LMSQuizSelectedQuestion::where('qn_id',$retrieveQnId->qn_id)->exists()){
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Question is already assigned for Quiz so cant alter this option',
            ]);
        }
        else{
            if (LMSQuestionBankAnswer::findOrFail($request->answerId)->delete()){
                return response()->json([
                    'status'    =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'fail',
                    'message'   =>  'Fail to delete option.',
                ]);
            }
        }

    }

    public function updateQuestion(Request $request){
        //dd($request->all());
        $checkQuestion    =   LMSQuestionBankQuestion::findOrFail($request->qnId);
        if ($checkQuestion){
            $checkQuestion->question       =   $request->questionTitle;
            $checkQuestion->description    =   $request->questionDescription;
            $checkQuestion->qbCategory_id  =   $request->questionCategory;
            $checkQuestion->mark           =   $request->qnMark;

            if ($checkQuestion->update()){
                if ($request->questionType1=="multiple"){
                    $multipleCorrect =   "multipleCorrect".$request->qnId;
                    foreach ($request->answerMultiple as $key=>$value){
                        $checkAnswer =   LMSQuestionBankAnswer::findOrFail($key);
                        $checkAnswer->answer    =    $value;
                        $checkAnswer->update();
                    }
                    if ($request->edit>0){
                        foreach ($request->editAnswerMultiple as $key=>$value){
                            $saveAnswer =   new LMSQuestionBankAnswer;
                            $saveAnswer->qn_id     =    $request->qnId;
                            $saveAnswer->answer    =    $value;
                            //$saveAnswer->correct   =;
                            $saveAnswer->save();
                        }
                    }
                    $nullAll = LMSQuestionBankAnswer::where('qn_id', $request->qnId)->update(['correct'=>null]);
                    if ($nullAll){
                        LMSQuestionBankAnswer::where([
                            'qn_id'     => $request->qnId,
                            'answer'    =>  $request->$multipleCorrect
                        ])->update(['correct'=>1]);
                    }
                    return redirect()->back()->with('success','question Updated Successful');
                }
                elseif ($request->questionType1=="checkbox"){
                    //dd($request->all());
                    $checkboxCorrect =   "checkboxCorrect".$request->qnId;
                    foreach ($request->answerCheckbox as $key=>$value){
                        $checkAnswer =   LMSQuestionBankAnswer::findOrFail($key);
                        $checkAnswer->answer    =    $value;
                        $checkAnswer->update();
                    }
                    if ($request->edit>0){
                        foreach ($request->editAnswerCheck as $key=>$value){
                            $saveAnswer =   new LMSQuestionBankAnswer;
                            $saveAnswer->qn_id     =    $request->qnId;
                            $saveAnswer->answer    =    $value;
                            //$saveAnswer->correct   =;
                            $saveAnswer->save();
                        }
                    }
                    $nullAll = LMSQuestionBankAnswer::where('qn_id', $request->qnId)->update(['correct'=>null]);
                    if ($nullAll){
                        LMSQuestionBankAnswer::where([
                            'qn_id'     => $request->qnId,
                        ])
                            ->whereIn('answer',$request->$checkboxCorrect)->update(['correct'=>1]);
                    }
                    return redirect()->back()->with('success','Question Updated Successful');
                }
                elseif ($request->questionType1=="trueFalse"){
                    //dd($request->all(),$request->trueFalseCorrectUpdate);
                    $nullAll = LMSQuestionBankAnswer::where('qn_id', $request->qnId)->update(['correct'=>null]);
                    if ($nullAll){
                        LMSQuestionBankAnswer::where([
                            'qn_id'     => $request->qnId,
                            'answer'    =>  $request->trueFalseCorrectUpdate
                        ])->update(['correct'=>1]);
                    }
                    return redirect()->back()->with('success','Question Saved Successful');
                }
                elseif ($request->questionType1=="blank"){
                    foreach ($request->answerBlank as $key=>$value){
                        $checkAnswer =   LMSQuestionBankAnswer::findOrFail($key);
                        $checkAnswer->answer    =    $value;
                        $checkAnswer->update();
                    }
                    if ($request->edit>0){
                        foreach ($request->editAnswerBlank as $key=>$value){
                            $saveAnswer =   new LMSQuestionBankAnswer;
                            $saveAnswer->qn_id     =    $request->qnId;
                            $saveAnswer->answer    =    $value;
                            //$saveAnswer->correct   =;
                            $saveAnswer->save();
                        }
                    }
                    return redirect()->back()->with('success','Question Updated Successful');
                }
                elseif ($request->questionType1=="essay"){
                    $updateQuestionMaxChar  =   LMSQuestionBankQuestion::findOrFail($request->qnId);
                    $updateQuestionMaxChar->max_char    =   $request->maxChar;
                    if ($updateQuestionMaxChar->update()){
                        return redirect()->back()->with('success','Question Updated Successful');
                    }
                    else{
                        return redirect()->back()->with('error','Question Updated Unsuccessful');
                    }
                }
                elseif ($request->questionType1=="document"){
                    $updateQuestionMaxFileSize  =   LMSQuestionBankQuestion::findOrFail($request->qnId);
                    $updateQuestionMaxFileSize->max_file_size    =   $request->maxFileSize;
                    if ($updateQuestionMaxFileSize->update()){
                        foreach ($request->fileType as $key=>$value){

                            if (LMSQuestionFileType::where([
                                'qn_id'         =>  $request->qnId,
                                'file_type_id'  =>  $value,
                            ])->exists()){

                            }
                            else{
                                $saveQnFileType =   new LMSQuestionFileType;
                                $saveQnFileType->qn_id          =   $request->qnId;
                                $saveQnFileType->file_type_id   =   $value;
                                $saveQnFileType->save();
                            }

                        }
                        return redirect()->back()->with('success','Question Updated Successful');
                    }
                    else{
                        return redirect()->back()->with('error','Question Update Unsuccessful');
                    }
                }
            }
            else{
                return redirect()->back()->with('error','Question Update Unsuccessful');
            }
        }
    }

    public function deleteLMSQuestionBankQuestion(Request $request){
        //dd($request->all());
        if (LMSQuizSelectedQuestion::where('qn_id',$request->questionId)->exists()){
            return response()->json([
                'status'    =>  'fail',
                'message'    =>  'Question is already assigned for Quiz',
            ]);
        }
        else{
            if (LMSQuestionBankQuestion::findOrFail($request->questionId)->delete()){
                return response()->json([
                    'status'    =>  'success'
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'fail',
                    'message'    =>  'fail to delete question',
                ]);
            }
        }

    }

    public function saveLMSQuestion(Request $request){
//        dd($request->all());
        $request->validate([
            'questionTitle' =>  'required',
            'questionDescription' =>  'required',
            'questionCategory' =>  'required',
            'qnMark' =>  'required',
        ]);
        DB::beginTransaction();
        try{
            $saveNewQuestion    =   new LMSQuestionBankQuestion;
            $saveNewQuestion->question       =   $request->questionTitle;
            $saveNewQuestion->description    =   $request->questionDescription;
            $saveNewQuestion->qbCategory_id  =   $request->questionCategory;
            $saveNewQuestion->qn_type        =   $request->questionType;
            $saveNewQuestion->mark           =   $request->qnMark;
            $user   =   MyHelper::loginUserDetails();
            $saveNewQuestion->created_by      =   $user->user_type;
            $saveNewQuestion->created_by_id   =   $user->user_id;
            $saveNewQuestion->acc_session_id   =   $this->currentSessionId;
            if ($saveNewQuestion->save()){
                if ($request->questionType=="multiple"){
                    //dd($request->all());
                    foreach ($request->answerMultiple as $key=>$value){
                        $saveAnswer =   new LMSQuestionBankAnswer;
                        $saveAnswer->qn_id     =    $saveNewQuestion->id;
                        $saveAnswer->answer    =    $value;
                        if ($value==$request->multipleCorrect){
                            $saveAnswer->correct   =  1;
                        }
                        $saveAnswer->save();
                    }
                    DB::commit();
                    return redirect()->back()->with('success','Question Saved Successful');
                }
                elseif ($request->questionType=="checkbox"){
                    //dd($request->all());
                    foreach ($request->answerCheckbox as $key=>$value){
                        $saveAnswer =   new LMSQuestionBankAnswer;
                        $saveAnswer->qn_id     =    $saveNewQuestion->id;
                        $saveAnswer->answer    =    $value;

                        if (in_array($value,$request->checkboxCorrect)){
                            $saveAnswer->correct   =  1;
                        }
                        /*foreach ($request->checkboxCorrect as $key1=>$value1){
                            if ($value1==$value){
                                $saveAnswer->correct   =  1;
                            }
                        }*/
                        $saveAnswer->save();
                    }
                    DB::commit();
                    return redirect()->back()->with('success','Question Saved Successful');
                }
                elseif ($request->questionType=="trueFalse"){
                    //dd($request->all());
                    $saveAnswer =   new LMSQuestionBankAnswer;
                    $saveAnswer->qn_id     =    $saveNewQuestion->id;
                    $saveAnswer->answer    =    "true";
                    if ($request->trueFalseCorrect=='true'){
                        $saveAnswer->correct   =  1;
                    }
                    $saveAnswer->save();

                    $saveAnswer1 =   new LMSQuestionBankAnswer;
                    $saveAnswer1->qn_id     =    $saveNewQuestion->id;
                    $saveAnswer1->answer    =    "false";
                    if ($request->trueFalseCorrect=='false'){
                        $saveAnswer1->correct   =  1;
                    }
                    $saveAnswer1->save();
                    DB::commit();
                    return redirect()->back()->with('success','Question Saved Successful');
                }
                elseif ($request->questionType=="blank"){
                    foreach ($request->answerBlank as $key=>$value){
                        $saveAnswer =   new LMSQuestionBankAnswer;
                        $saveAnswer->qn_id     =    $saveNewQuestion->id;
                        $saveAnswer->answer    =    $value;
                        //$saveAnswer->correct   =;
                        $saveAnswer->save();
                    }
                    DB::commit();
                    return redirect()->back()->with('success','Question Saved Successful');
                }
                elseif ($request->questionType=="essay"){
                    $updateQuestionMaxChar  =   LMSQuestionBankQuestion::findOrFail($saveNewQuestion->id);
                    $updateQuestionMaxChar->max_char    =   $request->maxChar;
                    if ($updateQuestionMaxChar->update()){
                        DB::commit();
                        return redirect()->back()->with('success','Question Saved Successful');
                    }
                    else{
                        return redirect()->back()->with('error','Question Saved Unsuccessful');
                    }
                }
                elseif ($request->questionType=="document"){
                    $updateQuestionMaxFileSize  =   LMSQuestionBankQuestion::findOrFail($saveNewQuestion->id);
                    $updateQuestionMaxFileSize->max_file_size    =   $request->maxFileSize;
                    if ($updateQuestionMaxFileSize->update()){
                        foreach ($request->fileType as $key=>$value){
                            $saveQnFileType =   new LMSQuestionFileType;
                            $saveQnFileType->qn_id          =   $saveNewQuestion->id;
                            $saveQnFileType->file_type_id   =   $value;
                            $saveQnFileType->save();
                        }
                        DB::commit();
                        return redirect()->back()->with('success','Question Saved Successful');
                    }
                    else{
                        return redirect()->back()->with('error','Question Saved Unsuccessful');
                    }
                }
            }
            else{
                return redirect()->back()->with('error','Question Saved Unsuccessful');
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function updateLMSQuestionBankCategory(Request $request){
        //dd($request->all());
        $check =   LMSQuestionBankCategory::findOrFail($request->categoryId);
        if ($check){
            $check->title         =  $request->catName;
            $check->description   =  $request->catDescription;
            if ($check->update()){
                return redirect()->back()->with('success','Category Updated Successfully');
            }
            else{
                return redirect()->back()->with('error','Category Updated Unsuccessfully');
            }
        }
        else{
            return redirect()->back()->with('error','Category Unavailable');
        }

    }

    public function retrieveLMSQuestionBankCategoryDetails(Request $request){
        //dd($request->all());
        $retrieveCategoryDetails    =   LMSQuestionBankCategory::findOrFail($request->categoryId);
        if ($retrieveCategoryDetails){
            return response()->json([
                'status'                    =>  'success',
                'retrieveCategoryDetails'   =>  $retrieveCategoryDetails,
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'fail',
            ]);
        }
    }

    public function deleteLMSQuestionBankCategory(Request $request){
        //dd($request->all());
        if (LMSQuestionBankQuestion::where('qbCategory_id',$request->categoryId)->exists()){
            return response()->json([
                'status'    => 'fail',
                'message'   =>  "Question(s) exist for this category"
            ]);
        }
        else {
            if (LMSQuestionBankCategory::findOrFail($request->categoryId)->delete()) {
                return response()->json([
                    'status' => 'success'
                ]);
            } else {
                return response()->json([
                    'status' => 'fail',
                    'message'   =>  "Fail to delete category"
                ]);
            }
        }
    }

    public function saveLMSQuestionBankCategory(Request $request){
        //dd($request->all());
        $request->validate([
            'catName'   =>  'required',
            'subjectId' =>  'required|exists:subjects,id',
            'classId'   =>  'required|exists:classes,id',
        ]);
        $newCategory    =   new LMSQuestionBankCategory;
        $newCategory->title         =   $request->catName;
        $newCategory->description   =   $request->catDescription;
        $newCategory->subject_id    =   $request->subjectId;
        $newCategory->class_id      =   $request->classId;
        $user   =   MyHelper::loginUserDetails();
        $newCategory->created_by      =   $user->user_type;
        $newCategory->created_by_id   =   $user->user_id;
        $newCategory->acc_session_id   =   $this->currentSessionId;
        if ($newCategory->save()){
            return redirect()->back()->with('success','Category created successfully');
        }
        else{
            return redirect()->back()->with('error','Category created unsuccessfully');
        }
    }

    public function questionBank(Request $request,$subId,$cid){
        $user      =   Auth::user()->user_type;
        $user_id   =   Auth::user()->user_id;

        $login = Login::where([
            'user_id' => $user_id,
            'user_type' => $user
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'academics',
                'model_has_permissions.model_id' => $login->id
            ])->first();

        if (($user=="super_admin")||($user=="admin")||($user=="teacher")){
            if($permission==null){
                if($user=="teacher"){
                    $allCategories  =   LMSQuestionBankCategory::where([
                        'status'      =>  'active',
                        'subject_id'  =>  $subId,
                        'class_id'    =>  $cid,
                        'created_by'  =>  $user,
                        'created_by_id'  =>  $user_id,
                    ])->orderBy('title','ASC')
                        ->get();
                }
                else{
                    $allCategories  =   LMSQuestionBankCategory::where([
                        'status'      =>  'active',
                        'subject_id'  =>  $subId,
                        'class_id'    =>  $cid,
                        /*'created_by'  =>  $user,
                        'created_by_id'  =>  $user_id,*/
                    ])->orderBy('title','ASC')
                        ->get();
                }
            }
            else{
                $allCategories  =   LMSQuestionBankCategory::where([
                    'status'      =>  'active',
                    'subject_id'  =>  $subId,
                    'class_id'    =>  $cid,
                    /*'created_by'  =>  $user,
                    'created_by_id'  =>  $user_id,*/
                ])->orderBy('title','ASC')
                    ->get();
            }
        }
        else{
            if($permission!==null){
                $allCategories  =   LMSQuestionBankCategory::where([
                    'status'      =>  'active',
                    'subject_id'  =>  $subId,
                    'class_id'    =>  $cid,
                    /*'created_by'  =>  $user,
                    'created_by_id'  =>  $user_id,*/
                ])->orderBy('title','ASC')
                    ->get();
            }
            else{
                dd("other");
            }
        }

        $lmsQuestions    =   DB::table('subjects as sub')
                                ->join('l_m_s_question_bank_categories as category','sub.id','=','category.subject_id')
                                ->join('l_m_s_question_bank_questions as questions','category.id','=','questions.qbCategory_id')
                                ->where([
                                    'sub.id'    =>  $subId,
                                    'sub.deleted_at'        =>  null,
                                    'category.deleted_at'   =>  null,
                                    'questions.deleted_at'   =>  null,
                                ])
                                ->orderBy('questions.question','ASC')
                                ->select('*')
                                ->get();

        $lmsAnswers    =   DB::table('subjects as sub')
                            ->join('l_m_s_question_bank_categories as category','sub.id','=','category.subject_id')
                            ->join('l_m_s_question_bank_questions as question','category.id','=','question.qbCategory_id')
                            ->join('l_m_s_question_bank_answers as answer','question.id','=','answer.qn_id')
                            ->where([
                                'sub.id'                =>  $subId,
                                'sub.deleted_at'        =>  null,
                                'category.deleted_at'   =>  null,
                                'question.deleted_at'   =>  null,
                                'answer.deleted_at'     =>  null,
                            ])
                            ->select('*')
                            ->get();

        $allFileType    =   FileType::where('status','active')->orderBy('file_type','ASC')->get();

        $lmsQuestionSelectedFileType    =   DB::table('subjects as sub')
                            ->join('l_m_s_question_bank_categories as category','sub.id','=','category.subject_id')
                            ->join('l_m_s_question_bank_questions as question','category.id','=','question.qbCategory_id')
                            ->join('l_m_s_question_file_types as qnFileType','question.id','=','qnFileType.qn_id')
                            ->where([
                                'sub.id'    =>  $subId,
                                'sub.deleted_at'        =>  null,
                                'category.deleted_at'   =>  null,
                                'question.deleted_at'   =>  null,
                            ])
                            ->select('*')
                            ->get();
    //    dd($allCategories);



        /* return view('lms.lms-question-bank',[
                'subId'                         =>  $subId,
                'class_id'                      =>  $cid,
                'allCategories'                 =>  $allCategories,
                'lmsQuestions'                  =>  $lmsQuestions,
                'lmsAnswers'                    =>  $lmsAnswers,
                'allFileType'                   =>  $allFileType,
                'lmsQuestionSelectedFileType'   =>  $lmsQuestionSelectedFileType,
        ]); */
        return view('lms.lms-question-bank_new',[
            'subId'                         =>  $subId,
            'class_id'                      =>  $cid,
            'allCategories'                 =>  $allCategories,
            'lmsQuestions'                  =>  $lmsQuestions,
            'lmsAnswers'                    =>  $lmsAnswers,
            'allFileType'                   =>  $allFileType,
            'lmsQuestionSelectedFileType'   =>  $lmsQuestionSelectedFileType,
        ]);
    }

    public function updateLectureStatus(Request $request){
        //dd($request->all());
        /*$request->validate([
            'lectureId'      =>  'required',
            'status'  =>  'required',
        ]);*/
        $updateLectureStatus  =   LMSLecture::findOrFail($request->lectureId);
        if ($updateLectureStatus){
            $updateLectureStatus->status       =   $request->status;
            if ($updateLectureStatus->update()){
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
            return response()->json([
                'status'    =>  'error'
            ]);
        }
    }

    public function deleteLMSLectureAudio(Request $request){
        //dd($request->all());
        $check  =   LMSLectureAudio::findOrFail($request->lecAudioId);
        if ($check){
            $audioName    =   $check->presentation_name;
            Storage::delete('public/LMS/Audios/'.$audioName);
            $check->delete();
            return response()->json([
                'status'   =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }
    }

    public function deleteLMSLecturePresentation(Request $request){
        //dd($request->all());
        $check  =   LMSLecturePresentation::findOrFail($request->lecPresentationId);
        if ($check){
            $preName    =   $check->presentation_name;
            Storage::delete('public/LMS/Presentations/'.$preName);
            $check->delete();
            return response()->json([
                'status'   =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }
    }

    public function lmsSaveLectureVideo(Request $request){
        //dd($request->all());
        $request->validate([
            'videoTitle'    =>  'required',
            'lmsLectureId'  =>  'required',
            'videoFile'     =>  'required|mimes:avi,mp4,wmv|max:100000',
        ]);

        //start Doc
        $filenameWithExt    =   $request->file('videoFile')->getClientOriginalName();
        $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
        $extension          =   $request->file('videoFile')->getClientOriginalExtension();
        $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
        $license_doc_path   =   $request->file('videoFile')->storeAs('public/LMS/Videos/',$fileNameToStore);
        //end Doc

        $saveNewLectureVideo =   new LMSLectureVideo;
        $saveNewLectureVideo->title           =   $request->videoTitle;
        $saveNewLectureVideo->video_name      =   $fileNameToStore;
        $saveNewLectureVideo->lmsLecture_id   =   $request->lmsLectureId;
        if ($saveNewLectureVideo->save()){
            return redirect()->back()->with('success','Video saved successfully.');
        }
        else{
            return redirect()->back()->with('error','Video saved unsuccessful.');
        }
    }

    public function lmsSaveLectureAudio(Request $request){
        //dd($request->all());
        $request->validate([
            'audioTitle'    =>  'required',
            'lmsLectureId'  =>  'required',
            'audioFile'     =>  'required|mimes:mp3|max:100000',
        ]);

        //start Doc
        $filenameWithExt    =   $request->file('audioFile')->getClientOriginalName();
        $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
        $extension          =   $request->file('audioFile')->getClientOriginalExtension();
        $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
        $license_doc_path   =   $request->file('audioFile')->storeAs('public/LMS/Audios/',$fileNameToStore);
        //end Doc

        $saveNewLectureAudio =   new LMSLectureAudio;
        $saveNewLectureAudio->title           =   $request->audioTitle;
        $saveNewLectureAudio->audio_name      =   $fileNameToStore;
        $saveNewLectureAudio->lmsLecture_id   =   $request->lmsLectureId;
        if ($saveNewLectureAudio->save()){
            return redirect()->back()->with('success','Audio saved successfully.');
        }
        else{
            return redirect()->back()->with('error','Audio saved unsuccessful.');
        }
    }

    public function lmsSaveLecturePresentation(Request $request){
        //dd($request->all());
        $request->validate([
            'presentationTitle' =>  'required',
            'lmsLectureId'      =>  'required',
            'presentationFile'  =>  'required|mimes:ppt,pptx',
        ]);

        //start Doc
        $filenameWithExt    =   $request->file('presentationFile')->getClientOriginalName();
        $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
        $extension          =   $request->file('presentationFile')->getClientOriginalExtension();
        $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
        $license_doc_path   =   $request->file('presentationFile')->storeAs('public/LMS/Presentations/',$fileNameToStore);
        //end Doc

        $saveNewLecturePresentation =   new LMSLecturePresentation;
        $saveNewLecturePresentation->title              =   $request->presentationTitle;
        $saveNewLecturePresentation->presentation_name  =   $fileNameToStore;
        $saveNewLecturePresentation->lmsLecture_id      =   $request->lmsLectureId;
        if ($saveNewLecturePresentation->save()){
            return redirect()->back()->with('success','Presentation saved successfully.');
        }
        else{
            return redirect()->back()->with('error','Presentation saved unsuccessful.');
        }
    }

    public function deleteLMSLectureDoc(Request $request){
        //dd($request->all());
        $check  =   LMSLectureDocument::findOrFail($request->lectureDocId);
        if ($check){
            $docName    =   $check->document_name;
            Storage::delete('public/LMS/Documents/'.$docName);
            $check->delete();
            return response()->json([
                'status'   =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }
    }

    public function lmsSaveLectureDocument(Request $request){
//        dd($request->all());
//        dd(strtoupper(substr(PHP_OS, 0, 3)));
        $request->validate([
            'documentTitle' => 'required',
            'lmsLectureId' => 'required',
            'type'           => 'required',
        ]);

        if ($request->type=="image") {
            $request->validate([
                'documentFile' => 'required|mimes:jpg,jpeg,png',
            ]);
        }
        elseif ($request->type=="document") {
            $request->validate([
                'documentFile' => 'required|mimes:doc,docx,xls,xlsx,pdf,ppt,pptx',
            ]);
        }
        else {
            dd("other");
        }
        DB::beginTransaction();
        try {
            //start Doc
            $filenameWithExt = $request->file('documentFile')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('documentFile')->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
            $fileNameToStore_withoutextension = $filename . '_' . time();
            $license_doc_path = $request->file('documentFile')->storeAs('public/LMS/Documents/', $fileNameToStore);
            //end Doc
            if ($request->type=="document") {
//                dd($extension);
                if ($extension<>"pdf") {
//            $doc_path = Storage::path($license_doc_path);
                    $doc_path = Storage::path('/public/LMS/Documents/' . $fileNameToStore);
                    $converter = new AbiOfficeConverter($doc_path);
                    $converter->convertTo($fileNameToStore_withoutextension . ".pdf");
//            $converter->convertTo('public/LMS/Documents/'.$fileNameToStore_withoutextension.".pdf");
                }
            }
            if ($request->type=="document") {
                $saveNewLectureDocument = new LMSLectureDocument;
                $saveNewLectureDocument->title                  = $request->documentTitle;
                $saveNewLectureDocument->document_name          = $fileNameToStore_withoutextension . ".pdf";
                $saveNewLectureDocument->original_document_name = $fileNameToStore;
                $saveNewLectureDocument->original_document_type = 'pdf';
                $saveNewLectureDocument->lmsLecture_id          = $request->lmsLectureId;
                $saveNewLectureDocument->save();
            }
            elseif ($request->type=="image") {
                $saveNewLectureDocument = new LMSLectureDocument;
                $saveNewLectureDocument->title                  = $request->documentTitle;
                $saveNewLectureDocument->document_name          = $fileNameToStore;
                $saveNewLectureDocument->original_document_name = $fileNameToStore;
                $saveNewLectureDocument->original_document_type = "jpg";
                $saveNewLectureDocument->lmsLecture_id          = $request->lmsLectureId;
                $saveNewLectureDocument->save();
            }
            else{
                dd('other');
            }

            DB::commit();
            return redirect()->back()->with('success', 'Document saved successfully.');

        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function deleteLMSLectureText(Request $request){
        //dd($request->all());;
        if (LMSLectureText::findOrFail($request->lectureTextId)->delete()){
            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'error',
            ]);
        }
    }

    public function lmsUpdateLectureText(Request $request){
        //dd($request->all());
        $request->validate([
            'contentTitle'        =>  'required',
            'contentDescription'  =>  'required',
            'lmsLectureTextId'    =>  'required',
        ]);
        $check  =   LMSLectureText::findOrFail($request->lmsLectureTextId);
        if ($check){
            if ($check->type=="link"){
                $my_explode =   explode('/',$request->contentDescription);
                $description    =   "https://www.youtube.com/embed/".$my_explode[3];
            }
            elseif($check->link=="text"){
                $description    =   $request->contentDescription;
            }
            else{}
            $check->title   =   $request->contentTitle;
            $check->body    =   $description;
            if ($check->update()){
                return redirect()->back()->with('success','Updated Successful');
            }
            else{
                return redirect()->back()->with('error','Update not Successful');
            }
        }
        else{
            return redirect()->back()->with('error','Not Found');
        }
    }

    public function retrieveLMSLectureTextDetail(Request $request){
        //dd($request->all());
        $retrieveLectureTextDetail  =   LMSLectureText::findOrFail($request->lecTextId);
        if ($retrieveLectureTextDetail){
            return response()->json([
                'status'                    =>  'success',
                'retrieveLectureTextDetail' =>  $retrieveLectureTextDetail,
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'fail',
            ]);
        }
    }

    public function lmsSaveLectureText(Request $request){
//        dd($request->all());
        $request->validate([
            'contentTitle'        =>  'required',
            'contentDescription'  =>  'required',
            'lmsLectureId'        =>  'required',
        ]);
        /*if ($request->type=="text"){

        }
        elseif ($request->type=="link"){

        }
        else{
            dd("other");
        }*/
        if($request->type=="link"){
            $my_explode =   explode('/',$request->contentDescription);
//            dd(strlen($my_explode[3]));
            if (strlen($my_explode[3])==11){
                $description    =   "https://www.youtube.com/embed/".$my_explode[3];
            }
            else{
                return redirect()->back()->with('error','Invalid url format');
            }
        }
        elseif($request->type=="text"){
            $description    =   $request->contentDescription;
        }
        else{}
        $saveNewLectureText =   new LMSLectureText;
        $saveNewLectureText->title          =   $request->contentTitle;
        $saveNewLectureText->body           =   $description;
        $saveNewLectureText->type           =   $request->type;
        $saveNewLectureText->lmsLecture_id  =   $request->lmsLectureId;
        if ($saveNewLectureText->save()){
            return redirect()->back()->with('success',"Lecture $request->type Created Successfully");
        }
        else{
            return redirect()->back()->with('error',"Error in Creating Lecture $request->type");
        }
    }

    public function deleteLMSSection(Request $request){
        //dd($request->all());
        if (LMSSection::findOrFail($request->sectionId)->delete()){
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

    public function deleteLMSLecture(Request $request){
//        dd($request->all());
        if (LMSLecture::findOrFail($request->lectureId)->delete()){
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

    public function retrieveLMSLectureDetail(Request $request)
    {
        //dd($request->all());
        //$lectureDetail  =   LMSLecture::findOrFail($request->lectureId);
        if (LMSLecture::findOrFail($request->lectureId)){
            return response()->json([
                'status'         =>  'success',
                'lectureDetail'  =>   LMSLecture::findOrFail($request->lectureId),
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }
    }

    public function lmsUpdateLecture(Request $request){
        //dd($request->all());
        $request->validate([
            'lectureTitle'        =>  'required',
            'lectureDescription'  =>  'required',
            'editLectureId'       =>  'required',
        ]);
        $updateLectureDetail  =   LMSLecture::findOrFail($request->editLectureId);
        if ($updateLectureDetail){
            $updateLectureDetail->title       =   $request->lectureTitle;
            $updateLectureDetail->description =   $request->lectureDescription;
            if ($updateLectureDetail->update()){
                return redirect()->back()->with('success','Lecture Details Updated Successfully.');
            }
            else{
                return redirect()->back()->with('error','Error in Updating Lecture Details');
            }
        }
        else{
            return redirect()->back()->with('error','Lecture Not Found.');
        }
    }

    public function lmsUpdateSection(Request $request){
        //dd($request->all());
        $request->validate([
            'sectionTitle'        =>  'required',
            'sectionObjective'  =>  'required',
            'editSectionId'       =>  'required',
        ]);
        $updateSectionDetail  =   LMSSection::findOrFail($request->editSectionId);
        if ($updateSectionDetail){
            $updateSectionDetail->schedule_start_date   =   Carbon::parse($request->startDate)->format('Y-m-d');
            $updateSectionDetail->schedule_end_date     =   Carbon::parse($request->endDate)->format('Y-m-d');
            $updateSectionDetail->title     =   $request->sectionTitle;
            $updateSectionDetail->objective =   $request->sectionObjective;
            if ($updateSectionDetail->update()){
                return redirect()->back()->with('success','Section Details Updated Successfully.');
            }
            else{
                return redirect()->back()->with('error','Error in Updating Section Details');
            }
        }
        else{
            return redirect()->back()->with('error','Section Not Found.');
        }
    }

    public function retrieveLMSSectionDetail(Request $request){
        $sectionDetail  =   LMSSection::findOrFail($request->sectionId);
        if ($sectionDetail){
            return response()->json([
                'status'         =>  'success',
                'sectionDetail'  =>  $sectionDetail,
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'error',
            ]);
        }

    }

    public function lmsSaveLecture(Request $request){
        //dd($request->all());
        $request->validate([
            'lectureTitle'        =>  'required',
            'lectureDescription'  =>  'required',
            'lmsSectionId'        =>  'required',
        ]);

        $saveLMSLecture    =   new LMSLecture;
        $saveLMSLecture->title          =   $request->lectureTitle;
        $saveLMSLecture->description    =   $request->lectureDescription;
        $saveLMSLecture->lmsSection_id  =   $request->lmsSectionId;
        $saveLMSLecture->schedule_start_date  =   $request->LecturestartDate;
        $saveLMSLecture->schedule_end_date  =   $request->LectureendDate;
        if ($saveLMSLecture->save()){
            return redirect()->back()->with('success','Lecture Created Successfully');
        }
        else{
            return redirect()->back()->with('error','Error in Creating Lecture');
        }
    }

    public function lmsSaveSection(Request $request){
        //dd($request->all());
        $request->validate([
            'sectionTitle'      =>  'required',
            'sectionObjective'  =>  'required',
        ]);

        $saveLMSSection    =   new LMSSection;
        $saveLMSSection->title       =   $request->sectionTitle;
        $saveLMSSection->objective   =   $request->sectionObjective;
        $saveLMSSection->subject_id  =   $request->subjectId;
        $saveLMSSection->class_id    =   $request->classId;
        $saveLMSSection->schedule_start_date  =   Carbon::parse($request->startDate)->format('Y-m-d');
        $saveLMSSection->schedule_end_date    =   Carbon::parse($request->endDate)->format('Y-m-d');
        $user   =   MyHelper::loginUserDetails();
        $saveLMSSection->created_by      =   $user->user_type;
        $saveLMSSection->created_by_id   =   $user->user_id;
        $saveLMSSection->acc_session_id   =   $this->currentSessionId;
        $saveLMSSection->section_id   =   $request->sectionId;
        if ($saveLMSSection->save()){
            return redirect()->back()->with('success','Section Created Successfully');
        }
        else{
            return redirect()->back()->with('error','Error in Creating Section');
        }
    }

    public function lmsSubjectView($sid,$cid,$secId=null){
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
//            dd($retrieveSubjectSections->get());

            $retrieveSubjectSectionsGlobal    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);

            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
                //->get();
            $retrieveLecturesGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
                //->get();
            $retrieveLecturesTextsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
                //->get();
            $retrieveLecturesDocsGlobal =       DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
                //->get();
            $retrieveLecturesPresentationsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
                //->get();
            $retrieveLecturesAudiosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
                //->get();
            $retrieveLecturesVideosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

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
                ->select('*')
                ->orderByDesc('com.updated_at');
                //->get();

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
                                            'cat.deleted_at'   =>  null,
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

            $allLMSAssignment  =   LMSAssignment::where([
                                        'subject_id'    =>  $sid,
                                        'class_id'      =>  $cid,
                                        'type'          =>  "assignment",
                                        'acc_session_id'    =>  $this->currentSessionId,
                                        /*'created_by'    =>  $auth_user->user_type,
                                        'created_by_id' =>  $auth_user->user_id,*/
                                    ]);
                                    //->get();

            $allLMSHomework  =   LMSAssignment::where([
                                    'subject_id'    =>  $sid,
                                    'class_id'      =>  $cid,
                                    'type'          =>  "homework",
                                    'acc_session_id'  =>  $this->currentSessionId,
                                    /*'created_by'    =>  $auth_user->user_type,
                                    'created_by_id' =>  $auth_user->user_id,*/
                                ]);
                                //->get();
            $allLMSAssignmentAttachment =   LMSAssignmentAttachment::all();

            $allLMSAssignmentFileType   =   DB::table('l_m_s_assignments as ass')
                ->join('l_m_s_assignment_file_types as type','ass.id','=','type.assignment_id')
                ->where([
                    'ass.subject_id'    =>  $sid,
                    'ass.class_id'      =>  $cid,
                    /*'ass.created_by'    =>  $auth_user->user_type,
                    'ass.created_by_id'  =>  $auth_user->user_id,*/
                    'ass.acc_session_id'  =>  $this->currentSessionId,
                ])
                ->select('type.*');
                //->get();

            $allLMSWorkshop           =   LMSWorkshop::where([
                                            'subject_id'    =>  $sid,
                                            'class_id'      =>  $cid,
                                            'acc_session_id'    =>  $this->currentSessionId,
                                            /*'created_by'    =>  $auth_user->user_type,
                                            'created_by_id'  =>  $auth_user->user_id,*/
                                          ]);
                                            //->get();
            $allLMSWorkshopAttachment =   DB::table('l_m_s_workshops as work')
                ->join('l_m_s_workshop_attachments as att','work.id','=','att.workshop_id')
                ->where([
                    'work.subject_id'   =>  $sid,
                    'work.class_id'      =>  $cid,
                    'work.acc_session_id'    =>  $this->currentSessionId,
                    /*'work.created_by'    =>  $auth_user->user_type,
                    'work.created_by_id'  =>  $auth_user->user_id,*/
                ])
                ->select('att.*');
                //->get();

            $allLMSWorkshopFileType   =   DB::table('l_m_s_workshops as work')
                ->join('l_m_s_workshop_file_types as type','work.id','=','type.workshop_id')
                ->where([
                    'work.subject_id'   =>  $sid,
                    'work.class_id'      =>  $cid,
                    'work.acc_session_id'    =>  $this->currentSessionId,
                    /*'work.created_by'    =>  $auth_user->user_type,
                    'work.created_by_id'  =>  $auth_user->user_id,*/
                ])
                ->select('type.*');
                //->get();
            $allGrades      =   Grade::where([
                                    'status'    => 'active',
                                    'acc_session_id'    =>  $this->currentSessionId,
                                ])->get();

            /*$assessmentAll  =   DB::table('assessment_category as cat')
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
                                            'ass.applies_to'        =>  'sections',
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
                                                'ass.applies_to'        =>  'subjects',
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
                                                'ass.applies_to'        =>  'classes',
                                                'app.type'        =>  'class',
                                                'app.type_id'     =>  $cid,
                                                'ass.deleted_at'  =>  null,
                                                'cat.deleted_at'  =>  null,
                                                'cat.acc_session_id'    =>  $this->currentSessionId,
                                            ])
                                            ->orderBy('ass.name','ASC')
                                            ->select('*','ass.id as assId')
                                            ->get();
//            dd($assessmentClass);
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
            }*/
            //dd ($assessmentSectionSubject);
            //dd($sid,$cid,$secId,$assessmentAll,$assessmentSectionSubject);

            $acc_cls_sub_link = AcademicLinkSubjectClass::where([
                'acc_session_id' => $this->currentSessionId,
                'class_id' => $cid,
                'subject_id' => $sid,
            ])->first();
            $linked_assessments = DB::table('assessment_category as cat')
                ->join('assessments as ass','ass.assessment_category_id','=','cat.id')
                ->join('assessment_class_subject_links as ass_link','ass.id','=','ass_link.assessment_id')
                ->where([
                    'cat.acc_session_id'  =>  $this->currentSessionId,
                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
                    'ass_link.section_id' => $secId,
                    'cat.status'  =>  "active",
                    'ass.status'  =>  "active",
                    'ass_link.status'  =>  "active",
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'ass_link.deleted_at'  =>  null,
                ])
                ->select('cat.id as acID','cat.name as acName','ass.name as name','ass.id as assId','ass_link.weight','ass_link.id as ass_link_id','ass.max_point','ass.pass_point','ass.grade_scale_type','ass.grade_scale_id')
                ->orderBy('ass.name',"ASC")
                ->get();

            /*$checkLinkAssessmentCount    =   LMSQuiz::where([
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

            for ($i=0;$i<$checkLinkAssessmentCount;$i++){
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

            $checkLinkAssessmentWork    =   LMSWorkshop::where([
                'subject_id'    =>  $sid,
                'deleted_at'    =>  null,
                'created_by'    =>  $auth_user->user_type,
                'created_by_id' =>  $auth_user->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])
                ->where('assessment_id','<>',null)
                ->select('id','assessment_id','score as total_score')
                ->get();

            for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                $checkLinkAssessmentWork[$i]['type']    =   "workshop";
            }

            $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                'subject_id'    =>  $sid,
                'deleted_at'    =>  null,
                'created_by'    =>  $auth_user->user_type,
                'created_by_id' =>  $auth_user->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])
                ->where('assessment_id','<>',null)
                ->select('id','assessment_id','total_score as total_score')
                ->count();
            $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                'subject_id'    =>  $sid,
                'deleted_at'    =>  null,
                'created_by'    =>  $auth_user->user_type,
                'created_by_id' =>  $auth_user->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])
                ->where('assessment_id','<>',null)
                ->select('id','assessment_id','score as total_score')
                ->get();

            for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
            }

            $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);
            $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);*/

            //class section then section students
            $myClassSections    =   DB::table('sections as sec')
                                    ->join('session_sections as sesSec','sec.id','=','sesSec.section_id')
                                    ->where([
                                        'sec.classId'             =>  $cid,
                                        'sesSec.acc_session_id'   =>  $this->currentSessionId,
                                        'sec.deleted_at'          =>  null,
                                        'sesSec.deleted_at'       =>  null,
                                        'sec.id'                  =>  $secId,
                                    ])
                                    ->select('sec.id','sec.name','sec.code','sec.classId')
                                    ->get();
            $subType    =   $checkSubject->subject_type;
            foreach($myClassSections as $key=>$sinSec)
            {
                //if core
                if ($subType=="Core"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId)['details'];
                }
                elseif ($subType=="Elective"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"Elective",$sid)['details'];
                }
                elseif ($subType=="MIL"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"MIL",$sid)['details'];
//                    dd($students);
                }
                else{}
                $myClassSections[$key]->students=   (object)$students;
            }
            //dd($myClassSections);

            //if core subject then section students show
            //else elective subjects then students allotted show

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

//            dd($assessmentClass);
//            dd($assessmentSectionSubject);

            //global start
            $retrieveSubjectSectionsGlobal  =   $retrieveSubjectSectionsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesGlobal         =   $retrieveLecturesGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
//            dd(Auth::user()->user_type,$retrieveLecturesGlobal);
            $retrieveLecturesTextsGlobal    =   $retrieveLecturesTextsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesDocsGlobal =   $retrieveLecturesDocsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesPresentationsGlobal    =   $retrieveLecturesPresentationsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesAudiosGlobal   =   $retrieveLecturesAudiosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesVideosGlobal   =   $retrieveLecturesVideosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();

            //global end

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if ($auth_user_type=="teacher"){
                    $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
//                    dd($retrieveSubjectSections);
                    $retrieveLectures   =   $retrieveLectures->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesTexts  =   $retrieveLecturesTexts->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesDocs   =   $retrieveLecturesDocs->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesAudios =   $retrieveLecturesAudios->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLecturesVideos=   $retrieveLecturesVideos->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLMSPost    =   $retrieveLMSPost->where([
                        'posted_by'    =>  $auth_user->user_type,
                        'posted_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $retrieveLMSPostComments    =   $retrieveLMSPostComments->where([
                        'posted_by'    =>  $auth_user->user_type,
                        'posted_by_id' =>  $auth_user->user_id,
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
                    $allLMSAssignment   =   $allLMSAssignment->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $allLMSHomework =   $allLMSHomework->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $allLMSAssignmentFileType=   $allLMSAssignmentFileType->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $allLMSWorkshop =   $allLMSWorkshop->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $allLMSWorkshopAttachment   =   $allLMSWorkshopAttachment->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
                    $allLMSWorkshopFileType =   $allLMSWorkshopFileType->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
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

                    for ($i=0;$i<$checkLinkAssessmentCount;$i++){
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

                    $checkLinkAssessmentWork    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                        $checkLinkAssessmentWork[$i]['type']    =   "workshop";
                    }

                    $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->count();

                    $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                        $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                    }

                    $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);
                    $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);

                    $AssignmentCount    =   $allLMSAssignment->count();

                    $HomeworkCount    =   $allLMSHomework->count();

                    $QizCount    =   $allQuiz->count();

                    $WorkshopCount    =   $allLMSWorkshop->count();

                }
                else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $retrieveLMSPost                =   $retrieveLMSPost->get();
                    $retrieveLMSPostComments        =   $retrieveLMSPostComments->get();
                    $quizSelectedCategory           =   $quizSelectedCategory->get();
                    $quizQuestionDistribution       =   $quizQuestionDistribution->get();
                    $categoryMarkCount              =   $categoryMarkCount->get();
                    $allLMSAssignment               =   $allLMSAssignment->get();
                    $allLMSHomework                 =   $allLMSHomework->get();
                    $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();
                    $allLMSWorkshop                 =   $allLMSWorkshop->get();
                    $allLMSWorkshopAttachment       =   $allLMSWorkshopAttachment->get();
                    $allLMSWorkshopFileType         =   $allLMSWorkshopFileType->get();
                    $allQuiz                        =   $allQuiz->get();
                    $allCategories                        =   $allCategories->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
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
                        'class_id'      =>  $cid,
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

                    $checkLinkAssessmentWorkCount    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->count();

                    $checkLinkAssessmentWork    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                        $checkLinkAssessmentWork[$i]['type']    =   "workshop";
                    }

                    $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->count();

                    $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                        $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                    }

                    $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);
                    $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);
//                    dd($linked_assessments,$checkLinkAssessment);

                    $AssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'type'          =>  "assignment",
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                    $HomeworkCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'type'          =>  "homework",
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                    $QizCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                    $WorkshopCount    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                }
               /* return view('lms.lms-subject-view',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
//                    'linked_assessments'             =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'allLMSWorkshop'                 =>  $allLMSWorkshop,
                    'allLMSWorkshopAttachment'       =>  $allLMSWorkshopAttachment,
                    'allLMSWorkshopFileType'         =>  $allLMSWorkshopFileType,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'retrieveLMSPost'                =>  $retrieveLMSPost,
                    'retrieveLMSPostComments'        =>  $retrieveLMSPostComments,
                    'allCategories'                  =>  $allCategories,
                    'allQuiz'                        =>  $allQuiz,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignment'               =>  $allLMSAssignment,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'allLMSHomework'                 =>  $allLMSHomework,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId
                ]); */
           // dd($AssignmentCount);
                return view('lms.lms-subject-view_new',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
//                    'linked_assessments'             =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'allLMSWorkshop'                 =>  $allLMSWorkshop,
                    'allLMSWorkshopAttachment'       =>  $allLMSWorkshopAttachment,
                    'allLMSWorkshopFileType'         =>  $allLMSWorkshopFileType,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'retrieveLMSPost'                =>  $retrieveLMSPost,
                    'retrieveLMSPostComments'        =>  $retrieveLMSPostComments,
                    'allCategories'                  =>  $allCategories,
                    'allQuiz'                        =>  $allQuiz,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignment'               =>  $allLMSAssignment,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'allLMSHomework'                 =>  $allLMSHomework,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                    'AssignmentCount'  =>  $AssignmentCount,
                    'HomeworkCount'  =>  $HomeworkCount,
                    'WorkshopCount'  =>  $WorkshopCount,
                    'QizCount'  =>  $QizCount,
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
                if ($allSubjects) {
                    $user_type_id = $allSubjects->teacher_id;
                }
                else{
                    $user_type_id = null;
                }

                $retrieveSubjectSections       =   $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "active"
                ])->get();
                //for global content
                /*$retrieveSubjectSections_super_admin = LMSSection::where([
                    'subject_id'    =>  $sid,
                    'class_id'      =>  $cid,
                    'created_by'    =>  "super_admin",
                    'created_by_id' =>  null,
                    'status'        =>  "active"
                ])->get();
                $retrieveSubjectSections=$retrieveSubjectSections->merge($retrieveSubjectSections_super_admin);*/
//                dd($retrieveSubjectSections);
                //for global content
                $retrieveLectures               =   $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lec.status'    =>  "live",
                ])->get();
                $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecText.status' =>  "active",
                ])->get();
                $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecDoc.status' =>  "active",
                ])->get();
                $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecPre.status' =>  "active",
                ])->get();
                $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecAudio.status' =>  "active",
                ])->get();
                $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecVideo.status' =>  "active",
                ])->get();
                $retrieveLMSPost                =   $retrieveLMSPost->where([
                    'posted_by'    =>  $user_type,
                    'posted_by_id' =>  $user_type_id,
                ])->get();
                $retrieveLMSPostComments        =   $retrieveLMSPostComments->where([
                    'posted_by'    =>  $user_type,
                    'posted_by_id' =>  $user_type_id,
                ])->get();
                $allQuiz        =   $allQuiz->where([
//                    'created_by'    =>  $auth_user->user_type,
//                    'created_by_id' =>  $auth_user->user_id,
                    'status'        =>  "live",
                ])->get();

                $quizSelectedCategory = $quizSelectedCategory->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $quizQuestionDistribution       =   $quizQuestionDistribution->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $categoryMarkCount              =   $categoryMarkCount->where([
                    'cat.created_by'    =>  $user_type,
                    'cat.created_by_id' =>  $user_type_id,
                ])->get();
                $allLMSAssignment               =   $allLMSAssignment->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "live",
                ])->get();
                $allLMSHomework                 =   $allLMSHomework->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "live",
                ])->get();
                $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $allLMSWorkshop                 =   $allLMSWorkshop->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "live",
                ])->get();
                $allLMSWorkshopAttachment       =   $allLMSWorkshopAttachment->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $allLMSWorkshopFileType         =   $allLMSWorkshopFileType->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $checkLinkAssessmentCount    =   LMSQuiz::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->count();

                $checkLinkAssessment    =   LMSQuiz::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentCount;$i++){
                    $checkLinkAssessment[$i]['type']    =   "quiz";
                }

                $checkLinkAssessmentWorkCount    =   LMSWorkshop::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','score as total_score')
                    ->count();

                $checkLinkAssessmentWork    =   LMSWorkshop::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                    $checkLinkAssessmentWork[$i]['type']    =   "workshop";
                }

                $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->count();
                $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                    $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                }

                $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);
                $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);
             /*   return view('lms.student.lms_subject_view_student',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'allLMSWorkshop'                 =>  $allLMSWorkshop,
                    'allLMSWorkshopAttachment'       =>  $allLMSWorkshopAttachment,
                    'allLMSWorkshopFileType'         =>  $allLMSWorkshopFileType,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'retrieveLMSPost'                =>  $retrieveLMSPost,
                    'retrieveLMSPostComments'        =>  $retrieveLMSPostComments,
                    'allCategories'                  =>  $allCategories,
                    'allQuiz'                        =>  $allQuiz,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignment'               =>  $allLMSAssignment,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'myClassSections'                =>  $myClassSections,
                    'allLMSHomework'                 =>  $allLMSHomework,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);*/
                return view('lms.student.lms_subject_view_student_new',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'allLMSWorkshop'                 =>  $allLMSWorkshop,
                    'allLMSWorkshopAttachment'       =>  $allLMSWorkshopAttachment,
                    'allLMSWorkshopFileType'         =>  $allLMSWorkshopFileType,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'retrieveLMSPost'                =>  $retrieveLMSPost,
                    'retrieveLMSPostComments'        =>  $retrieveLMSPostComments,
                    'allCategories'                  =>  $allCategories,
                    'allQuiz'                        =>  $allQuiz,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignment'               =>  $allLMSAssignment,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'myClassSections'                =>  $myClassSections,
                    'allLMSHomework'                 =>  $allLMSHomework,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else if ($auth_user_type=="parent"){
                dd("parent");
            }
            else{
                dd("other");
            }
        }
        else{
            return redirect()->route('lms-dashboard');
        }
    }

    public function retrieveSubjects(Request $request){
        //dd($request->all());
        $allSub =   false;
        if ($request->exists("courseCheckbox")){
            $allSub =   true;
        }
        $sub_type      =   null;
        $sub_type_id   =   $request->type_id;
        if ($request->type=="special"){
            $sub_type   =   "specialization";
        }
        elseif ($request->type=="dept"){
            $sub_type   =   "department";
        }
        else{}
        $type       =   null;
        $allTypes   =   [];
        if ($request->type<>null){
            $type   =   $request->type;
            if ($type=="dept"){
                $allTypes   =   MyHelper::academic("departments",$this->currentSessionId);
            }
            else if($type=="special"){
                $allTypes   =   MyHelper::academic("specializations",$this->currentSessionId);
            }
            else{

            }
        }
        if ($allSub){
            $allSubjects   =   MyHelper::academic("subjects",$this->currentSessionId);
        }
        else{
            $allSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,null,null,null,null,null,$sub_type,$sub_type_id);
        }

       /* foreach ($allSub as $i=>$subject){
            $allSub[$i]->assignmentcount    =  LMSAssignment::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'type'          =>  "assignment",
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSub as $i=>$subject){
            $allSub[$i]->homeworkcount    =  LMSAssignment::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'type'          =>  "homework",
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSub as $i=>$subject){
            $allSub[$i]->quizcount    =  LMSQuiz::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSub as $i=>$subject){
            $allSub[$i]->workshopcount    =  LMSWorkshop::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }*/

       /* return view('lms.lms-dashboard',[
            'allSubjects'           =>  $allSubjects,
            'allSub'                =>  $allSub,
            'type'                  =>  $type,
            'allTypes'              =>  $allTypes,
            'sub_type_id'           =>  $sub_type_id,
        ]); */

        return view('lms.lms-dashboard_new',[
            'allSubjects'           =>  $allSubjects,
            'allSub'                =>  $allSub,
            'type'                  =>  $type,
            'allTypes'              =>  $allTypes,
            'sub_type_id'           =>  $sub_type_id,
        ]);
    }

    public function lmsDashboardSubjects(Request $request)
    {
        //dd($request->all());
        $allClasses         =  MyHelper::academic('classes',$this->currentSessionId);
        $allSection         =  MyHelper::academic('sections',$this->currentSessionId);
        $sectionID          =  Section::findOrFail($request->section);
        $allClassSections   =  MyHelper::academic('sections',$this->currentSessionId,$sectionID->classid);
        $user_type  =   Auth::user()->user_type;

        $login = Login::where([
            'user_id' => Auth::user()->user_id,
            'user_type' => $user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'academics',
                'model_has_permissions.model_id' => $login->id
            ])->first();

        //  dd($permission);

        if ($user_type=="super_admin"||$user_type=="admin") {
            $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $request->clas);
//            dd($allSubjects);
        }
        elseif ($user_type=="teacher"){
            if(Auth::user()->hasPermissionTo('academics')){
                $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $request->clas);
            }
            else{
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
                $allSubjects = TeacherSubjectCapable::join('teacher_section_capables as tsc','tsc.tea_sub_cap_id','teacher_subject_capables.id')
                    ->join('subjects as sub','sub.id','teacher_subject_capables.subject_id')
                    ->where([
                        'teacher_subject_capables.teacher_id'        =>  Auth::user()->user_id,
                        'teacher_subject_capables.class_id'       => $request->clas,
                        'tsc.section_id'                          => $request->section,
                        'teacher_subject_capables.deleted_at'     =>  null,
                        'tsc.deleted_at'        =>  null,
                        'sub.deleted_at'        =>  null,
                    ])
                    ->distinct('stt.subject_id')
                    ->select('teacher_subject_capables.teacher_id','sub.id as id','sub.name as name','sub.subject_type as subType','sub.code','sub.credit')
                    ->get();
             //   dd($allSubjects);

               /* $allSubjects    =   DB::table('subjects as sub')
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
                    ->select('stt.teacher_id','sub.id as id','sub.name as name','sub.subject_type as subType','sub.code','sub.credit','link.image')
                    ->get();*/
            }
        }
        else{
            if(Auth::user()->hasPermissionTo('academics')){
                $allSubjects = MyHelper::academic("subjects", $this->currentSessionId, $request->clas);
            }
            else{
                dd("other");
            }

        }

        foreach ($allSubjects as $i=>$subject){
            $allSubjects[$i]->assignmentcount    =  LMSAssignment::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'type'          =>  "assignment",
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSubjects as $i=>$subject){
            $allSubjects[$i]->homeworkcount    =  LMSAssignment::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'type'          =>  "homework",
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSubjects as $i=>$subject){
            $allSubjects[$i]->quizcount    =  LMSQuiz::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSubjects as $i=>$subject){
            $allSubjects[$i]->workshopcount    =  LMSWorkshop::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

//         dd($allSubjects);

       /* return view('lms.lms-dashboard',[
            'allClasses'                =>  $allClasses,
            'allSection'                =>  $allSection,
            'show'                      =>  1,
            'clas'                      =>  $request->clas,
            'section'                   =>  $request->section,
            'allClassSections'          =>  $allClassSections,
            'allSubjects'   =>  $allSubjects,
        ]); */
        return view('lms.lms-dashboard_new',[
            'allClasses'                =>  $allClasses,
            'allSection'                =>  $allSection,
            'show'                      =>  1,
            'clas'                      =>  $request->clas,
            'section'                   =>  $request->section,
            'allClassSections'          =>  $allClassSections,
            'allSubjects'   =>  $allSubjects,
        ]);
    }

    public function lmsDashboard(){
        $allCourses      =  MyHelper::academic('courses',$this->currentSessionId);
//        dd($allCourses);
        $allClasses      =  MyHelper::academic('classes',$this->currentSessionId);
        $auth_user       =  Auth::user();
        $auth_user_type  =  $auth_user->user_type;
        $clas            =  null;
        $section         =  null;
        $allSubjects     =  [];
        //dd($auth_user_type);

        $login = Login::where([
            'user_id' => $auth_user->user_id,
            'user_type' => $auth_user->user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
        ->where([
            'permissions.name' => 'academics',
            'model_has_permissions.model_id' => $login->id
        ])->first();

      //  dd($permission);
        if (($auth_user_type=="super_admin")||($auth_user_type=="admin")){
            //$allSubjects   =   MyHelper::academic("subjects",$this->currentSessionId);
            //dd($allSubjects);
            $show   =   0;
        }
        elseif ($auth_user_type=="student"){
            $auth_user_id    =   $auth_user->user_id;
            //dd($auth_user_id);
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
                                ->select('sub.id as id','sub.name as name','sub.subject_type as subType','sub.code','sub.credit','link.image')
                                ->get();
            $elective_subjects  =   DB::table('subjects as sub')
                                    ->join('academic_link_subject_classes as link','sub.id','=','link.subject_id')
                                    ->join('elective_subjects_allocations as ele','link.subject_id','=','ele.subject_id')
                                    ->where([
                                        ['ele.acc_session_id',$this->currentSessionId],
                                        ['ele.student_id',$auth_user_id],
                                        ['ele.section_id',$student_detail->section_id],
                                        ['link.class_id',$section_detail->classid],
                                        ['sub.deleted_at',null],
                                        ['sub.subject_type',"Elective"],
                                    ])
                                    ->select('sub.id as id','sub.name as name','sub.subject_type as subType','sub.code','sub.credit','link.image')
                                    ->get();
            $allSubjects    =   $cls_subjects->merge($elective_subjects);
            $allSubjects    =   $allSubjects->sortBy('name');
            $clas           =   $section_detail->classid;
            //dd($allSubjects);
            $section         =  $student_detail->section_id;
            $show   =   1;
        }
        elseif ($auth_user_type=="teacher"){
            $show   =   0;

        }
        elseif ($auth_user_type=="parent"){
           return redirect()->back()->with('error','Please login with student credentials to view LMS/ Login in App using parent credentials to view LMS');
        }
        elseif ($auth_user_type=="staff"){
            if($permission!==null){
                $show   =   0;
            }
            else{
                return redirect()->back()->with('error','Your access to LMS is disable');
            }
        }
        else{
            dd('other');
        }

        foreach ($allSubjects as $i=>$subject){
            $allSubjects[$i]->assignmentcount    =  LMSAssignment::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'type'          =>  "assignment",
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSubjects as $i=>$subject){
            $allSubjects[$i]->homeworkcount    =  LMSAssignment::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'type'          =>  "homework",
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSubjects as $i=>$subject){
            $allSubjects[$i]->quizcount    =  LMSQuiz::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        foreach ($allSubjects as $i=>$subject){
            $allSubjects[$i]->workshopcount    =  LMSWorkshop::where([
                'subject_id'    =>  $subject->id,
                'deleted_at'    =>  null,
                'created_by'    =>  Auth::user()->user_type,
                'created_by_id' =>  Auth::user()->user_id,
                'acc_session_id'    =>  $this->currentSessionId,
            ])->count();
        }

        /* return view('lms.lms-dashboard',[
            'allSubjects'   =>  $allSubjects,
            'allSub'        =>  true,
            'type'          =>  null,
            'allTypes'      =>  [],
            'show'          =>  $show,
            'allClasses'    =>  $allClasses,
            'clas'          =>  $clas,
            'section'       =>  $section
        ]); */
        return view('lms.lms-dashboard_new',[
            'allSubjects'   =>  $allSubjects,
            'allSub'        =>  true,
            'type'          =>  null,
            'allTypes'      =>  [],
            'show'          =>  $show,
            'allClasses'    =>  $allClasses,
            'clas'          =>  $clas,
            'section'       =>  $section,
            'allCourses'    =>  $allCourses
        ]);
    }

    public function ExportQuestionBankQuestion(Request $request){
        ob_end_clean(); // this
        ob_start(); // and this
        $category = $request->input('exportCategory');
        return Excel::download(new LMSQuestionBankQuestionExport($category),'LMS_Question_Excel.xlsx');
    }

    public function ImportQuestionBankQuestion(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xls,xlsx|max:10000',
        ]);
        $auth_user      =   Auth::user();
        $user_id    =   $auth_user->user_id;
        $user_type= $auth_user->user_type;
        $importCategory = $request->input('qbCategory_id');

        $import = new LMSQuestionBankQuestionImport($importCategory,$user_type,$user_id,$this->currentSessionId);
        Excel::import($import,request()->file('excel_file'));

        $success_no    =   count(collect($import->data_success));

        if($import->data_fail)
        {
        $data_insert_fail_report = implode(',',$import->data_fail);
        }
        else
        {
            $data_insert_fail_report = null;
        }

        return redirect()->back()
         ->with('no_of_success', $success_no)
         ->with('data_insert_fail_report', $data_insert_fail_report);
    }

    public function DownloadExcelFile(){
        ob_end_clean(); // this
        ob_start(); // and this
        return response()->download(Storage::disk('public')->path('LMS/LMS_questions_sample.xlsx'));
       // dd($excel_file);
    }

    public function saveAssignmentPointsGradebook(Request $request){
        //dd($request->secId,$request->assignmentId);
        DB::beginTransaction();
        try {
            $assignment = LMSAssignment::findOrFail($request->assignmentId);
            $acc_lk_sub_cls = AcademicLinkSubjectClass::where([
                'acc_session_id' => $this->currentSessionId,
                'class_id' => $assignment->class_id,
                'subject_id' => $assignment->subject_id,
            ])->first();
            $ass_cls_sub_lk = AssessmentClassSubjectLink::where([
                'acc_link_sub_cls_id' => $acc_lk_sub_cls->id,
                'assessment_id' => $assignment->assessment_id,
                'section_id' => $request->secId,
            ])->first();
            //retrieve section students instead of assessment submit
            $allAttemptedAssignment = LMSAssignmentStudentScore::where('assignment_id', $request->assignmentId)
                ->select('student_id', 'score')
                ->get();
            foreach ($allAttemptedAssignment as $std) {
                $check = StudentAssessmentGradeValue::where([
                    'ass_cls_sub_lk_id' => $ass_cls_sub_lk->id,
                    'student_id' => $std->student_id
                ])->first();
                if (!$check) {
                    $newGrade = new StudentAssessmentGradeValue();
                    $newGrade->ass_cls_sub_lk_id = $ass_cls_sub_lk->id;
                    $newGrade->student_id = $std->student_id;
                    $newGrade->value = $std->score;
                    $newGrade->save();
                } else {
                    if ($check->value !== $std->score) {
                        $check->value = $std->score;
                        $check->update();
                    }
                }
            }
//            dd($allAttemptedAssignment);
            DB::commit();
            return redirect()->back()->with('success', "Successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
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

    public function lmsDiscussion(Request $request,$sid,$cid,$secId=null){
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $login = Login::where([
            'user_id' => $auth_user->user_id,
            'user_type' => $auth_user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'academics',
                'model_has_permissions.model_id' => $login->id
            ])->first();

        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
//            dd($retrieveSubjectSections->get());

            $retrieveSubjectSectionsGlobal    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);


            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesTextsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesDocsGlobal =       DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesPresentationsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesAudiosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesVideosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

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
                ->select('*')
                ->orderByDesc('com.updated_at');
            //->get();

            //class section then section students
            $myClassSections    =   DB::table('sections as sec')
                ->join('session_sections as sesSec','sec.id','=','sesSec.section_id')
                ->where([
                    'sec.classId'             =>  $cid,
                    'sesSec.acc_session_id'   =>  $this->currentSessionId,
                    'sec.deleted_at'          =>  null,
                    'sesSec.deleted_at'       =>  null,
                    'sec.id'                  =>  $secId,
                ])
                ->select('sec.id','sec.name','sec.code','sec.classId')
                ->get();
            $subType    =   $checkSubject->subject_type;
            foreach($myClassSections as $key=>$sinSec)
            {
                //if core
                if ($subType=="Core"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId)['details'];
                }
                elseif ($subType=="Elective"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"Elective",$sid)['details'];
                }
                elseif ($subType=="MIL"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"MIL",$sid)['details'];
//                    dd($students);
                }
                else{}
                $myClassSections[$key]->students=   (object)$students;
            }
            //dd($myClassSections);

            //if core subject then section students show
            //else elective subjects then students allotted show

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

//            dd($assessmentClass);
//            dd($assessmentSectionSubject);

            //global start
            $retrieveSubjectSectionsGlobal  =   $retrieveSubjectSectionsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesGlobal         =   $retrieveLecturesGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
//            dd(Auth::user()->user_type,$retrieveLecturesGlobal);
            $retrieveLecturesTextsGlobal    =   $retrieveLecturesTextsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesDocsGlobal =   $retrieveLecturesDocsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesPresentationsGlobal    =   $retrieveLecturesPresentationsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesAudiosGlobal   =   $retrieveLecturesAudiosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesVideosGlobal   =   $retrieveLecturesVideosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();

            //global end

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if($permission==null){
                    if ($auth_user_type=="teacher"){
                        $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
//                    dd($retrieveSubjectSections);
                        $retrieveLectures   =   $retrieveLectures->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesTexts  =   $retrieveLecturesTexts->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesDocs   =   $retrieveLecturesDocs->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesAudios =   $retrieveLecturesAudios->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesVideos=   $retrieveLecturesVideos->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLMSPost    =   $retrieveLMSPost->where([
                            'posted_by'    =>  $auth_user->user_type,
                            'posted_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLMSPostComments    =   $retrieveLMSPostComments->where([
                            'posted_by'    =>  $auth_user->user_type,
                            'posted_by_id' =>  $auth_user->user_id,
                        ])->get();

                    }
                    else{
                        $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                        $retrieveLectures               =   $retrieveLectures->get();
                        $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                        $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                        $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                        $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                        $retrieveLMSPost                =   $retrieveLMSPost->get();
                        $retrieveLMSPostComments        =   $retrieveLMSPostComments->get();

                    }
                }
                else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $retrieveLMSPost                =   $retrieveLMSPost->get();
                    $retrieveLMSPostComments        =   $retrieveLMSPostComments->get();

                }

                return view('lms.lms-discussion',[
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'retrieveLMSPost'                =>  $retrieveLMSPost,
                    'retrieveLMSPostComments'        =>  $retrieveLMSPostComments,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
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
                if ($allSubjects) {
                    $user_type_id = $allSubjects->teacher_id;
                }
                else{
                    $user_type_id = null;
                }

                $retrieveSubjectSections       =   $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "active"
                ])->get();
                //for global content
                /*$retrieveSubjectSections_super_admin = LMSSection::where([
                    'subject_id'    =>  $sid,
                    'class_id'      =>  $cid,
                    'created_by'    =>  "super_admin",
                    'created_by_id' =>  null,
                    'status'        =>  "active"
                ])->get();
                $retrieveSubjectSections=$retrieveSubjectSections->merge($retrieveSubjectSections_super_admin);*/
//                dd($retrieveSubjectSections);
                //for global content
                $retrieveLectures               =   $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lec.status'    =>  "live",
                ])->get();
                $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecText.status' =>  "active",
                ])->get();
                $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecDoc.status' =>  "active",
                ])->get();
                $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecPre.status' =>  "active",
                ])->get();
                $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecAudio.status' =>  "active",
                ])->get();
                $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecVideo.status' =>  "active",
                ])->get();
                $retrieveLMSPost                =   $retrieveLMSPost->where([
                    'posted_by'    =>  $user_type,
                    'posted_by_id' =>  $user_type_id,
                ])->get();
                $retrieveLMSPostComments        =   $retrieveLMSPostComments->where([
                    'posted_by'    =>  $user_type,
                    'posted_by_id' =>  $user_type_id,
                ])->get();

                return view('lms.student.lms-discussion',[
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'retrieveLMSPost'                =>  $retrieveLMSPost,
                    'retrieveLMSPostComments'        =>  $retrieveLMSPostComments,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else if ($auth_user_type=="parent"){
                dd("parent");
            }
            else{
                if($permission!==null){
                        $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                        $retrieveLectures               =   $retrieveLectures->get();
                        $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                        $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                        $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                        $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                        $retrieveLMSPost                =   $retrieveLMSPost->get();
                        $retrieveLMSPostComments        =   $retrieveLMSPostComments->get();


                    return view('lms.lms-discussion',[
                        'subjectDetails'                 =>  $subjectDetails,
                        'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                        'retrieveLectures'               =>  $retrieveLectures,
                        'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                        'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                        'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                        'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                        'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                        'retrieveLMSPost'                =>  $retrieveLMSPost,
                        'retrieveLMSPostComments'        =>  $retrieveLMSPostComments,
                        'sid'                            =>  $sid,
                        'checkSubject'                   =>  $checkSubject,
                        'class_id'                       =>  $cid,
                        'myClassSections'                =>  $myClassSections,
                        'subjectImage'                   =>  $subjectImage,
                        'secId'                          =>  $secId,
                        'session'                        => $this->currentSessionId,
                        'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                        'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                        'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                        'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                        'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                        'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                        'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                    ]);

                }
                else{
                    dd("other");
                }
            }
        }
        else{
            return redirect()->route('lms-dashboard');
        }
    }

    public function lmsAssignment(Request $request,$sid,$cid,$secId=null){

        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $login = Login::where([
            'user_id' => $auth_user->user_id,
            'user_type' => $auth_user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'academics',
                'model_has_permissions.model_id' => $login->id
            ])->first();

        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
//            dd($retrieveSubjectSections->get());

            $retrieveSubjectSectionsGlobal    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);

            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesTextsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesDocsGlobal =       DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesPresentationsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesAudiosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesVideosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $allFileType       =   FileType::where('status','active')->orderBy('file_type','ASC')->get();

            $allLMSAssignment  =   LMSAssignment::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
                'type'          =>  "assignment",
                'acc_session_id'    =>  $this->currentSessionId,
                /*'created_by'    =>  $auth_user->user_type,
                'created_by_id' =>  $auth_user->user_id,*/
            ])->orderBy('created_at', 'DESC');
            //->get();

            $allLMSAssignmentAttachment =   LMSAssignmentAttachment::all();

            $allLMSAssignmentFileType   =   DB::table('l_m_s_assignments as ass')
                ->join('l_m_s_assignment_file_types as type','ass.id','=','type.assignment_id')
                ->where([
                    'ass.subject_id'    =>  $sid,
                    'ass.class_id'      =>  $cid,
                    /*'ass.created_by'    =>  $auth_user->user_type,
                    'ass.created_by_id'  =>  $auth_user->user_id,*/
                    'ass.acc_session_id'  =>  $this->currentSessionId,
                ])
                ->select('type.*');
            //->get();

            $allGrades      =   Grade::where([
                'status'    => 'active',
                'acc_session_id'    =>  $this->currentSessionId,
            ])->get();

            $acc_cls_sub_link = AcademicLinkSubjectClass::where([
                'acc_session_id' => $this->currentSessionId,
                'class_id' => $cid,
                'subject_id' => $sid,
            ])->first();
            $linked_assessments = DB::table('assessment_category as cat')
                ->join('assessments as ass','ass.assessment_category_id','=','cat.id')
                ->join('assessment_class_subject_links as ass_link','ass.id','=','ass_link.assessment_id')
                ->where([
                    'cat.acc_session_id'  =>  $this->currentSessionId,
                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
                    'ass_link.section_id' => $secId,
                    'cat.status'  =>  "active",
                    'ass.status'  =>  "active",
                    'ass_link.status'  =>  "active",
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'ass_link.deleted_at'  =>  null,
                ])
                ->select('cat.id as acID','cat.name as acName','ass.name as name','ass.id as assId','ass_link.weight','ass_link.id as ass_link_id','ass.max_point','ass.pass_point','ass.grade_scale_type','ass.grade_scale_id')
                ->orderBy('ass.name',"ASC")
                ->get();

            //class section then section students
            $myClassSections    =   DB::table('sections as sec')
                ->join('session_sections as sesSec','sec.id','=','sesSec.section_id')
                ->where([
                    'sec.classId'             =>  $cid,
                    'sesSec.acc_session_id'   =>  $this->currentSessionId,
                    'sec.deleted_at'          =>  null,
                    'sesSec.deleted_at'       =>  null,
                    'sec.id'                  =>  $secId,
                ])
                ->select('sec.id','sec.name','sec.code','sec.classId')
                ->get();
            $subType    =   $checkSubject->subject_type;
            foreach($myClassSections as $key=>$sinSec)
            {
                //if core
                if ($subType=="Core"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId)['details'];
                }
                elseif ($subType=="Elective"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"Elective",$sid)['details'];
                }
                elseif ($subType=="MIL"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"MIL",$sid)['details'];
//                    dd($students);
                }
                else{}
                $myClassSections[$key]->students=   (object)$students;
            }
            //dd($myClassSections);

            //if core subject then section students show
            //else elective subjects then students allotted show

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

//            dd($assessmentClass);
//            dd($assessmentSectionSubject);

            //global start
            $retrieveSubjectSectionsGlobal  =   $retrieveSubjectSectionsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesGlobal         =   $retrieveLecturesGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
//            dd(Auth::user()->user_type,$retrieveLecturesGlobal);
            $retrieveLecturesTextsGlobal    =   $retrieveLecturesTextsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesDocsGlobal =   $retrieveLecturesDocsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesPresentationsGlobal    =   $retrieveLecturesPresentationsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesAudiosGlobal   =   $retrieveLecturesAudiosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesVideosGlobal   =   $retrieveLecturesVideosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();

            //global end

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if($permission==null){
                    if ($auth_user_type=="teacher"){
                        $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
//                    dd($retrieveSubjectSections);
                        $retrieveLectures   =   $retrieveLectures->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesTexts  =   $retrieveLecturesTexts->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesDocs   =   $retrieveLecturesDocs->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesAudios =   $retrieveLecturesAudios->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesVideos=   $retrieveLecturesVideos->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $allLMSAssignment   =   $allLMSAssignment->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $allLMSAssignmentFileType=   $allLMSAssignmentFileType->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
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

                        for ($i=0;$i<$checkLinkAssessmentCount;$i++){
                            $checkLinkAssessment[$i]['type']    =   "quiz";
                        }

                        $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','total_score as total_score')
                            ->count();

                        $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','score as total_score')
                            ->get();

                        for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                            $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                        }


                        $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);

                        $AssignmentCount    =   $allLMSAssignment->count();


                    }
                    else{
                        $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                        $retrieveLectures               =   $retrieveLectures->get();
                        $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                        $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                        $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                        $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                        $allLMSAssignment               =   $allLMSAssignment->get();
                        $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();

                        $checkLinkAssessmentCount    =   LMSQuiz::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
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
                            'class_id'      =>  $cid,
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

                        $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
                            /*'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,*/
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','total_score as total_score')
                            ->count();

                        $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
                            /*'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,*/
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','score as total_score')
                            ->get();

                        for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                            $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                        }

                        $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);
//                    dd($linked_assessments,$checkLinkAssessment);

                        $AssignmentCount    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'type'          =>  "assignment",
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])->count();

                    }
                }
                else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $allLMSAssignment               =   $allLMSAssignment->get();
                    $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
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
                        'class_id'      =>  $cid,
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

                    $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->count();

                    $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                        $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                    }

                    $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);
//                    dd($linked_assessments,$checkLinkAssessment);

                    $AssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'type'          =>  "assignment",
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                }
                $allLMSAssignment  =   $this->paginate(collect($allLMSAssignment));
                // dd($allLMSAssignment);
                return view('lms.lms-assignment',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
//                    'linked_assessments'             =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignment'               =>  $allLMSAssignment,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                    'AssignmentCount'  =>  $AssignmentCount,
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
                if ($allSubjects) {
                    $user_type_id = $allSubjects->teacher_id;
                }
                else{
                    $user_type_id = null;
                }

                $retrieveSubjectSections       =   $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "active"
                ])->get();
                //for global content
                /*$retrieveSubjectSections_super_admin = LMSSection::where([
                    'subject_id'    =>  $sid,
                    'class_id'      =>  $cid,
                    'created_by'    =>  "super_admin",
                    'created_by_id' =>  null,
                    'status'        =>  "active"
                ])->get();
                $retrieveSubjectSections=$retrieveSubjectSections->merge($retrieveSubjectSections_super_admin);*/
//                dd($retrieveSubjectSections);
                //for global content
                $retrieveLectures               =   $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lec.status'    =>  "live",
                ])->get();
                $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecText.status' =>  "active",
                ])->get();
                $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecDoc.status' =>  "active",
                ])->get();
                $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecPre.status' =>  "active",
                ])->get();
                $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecAudio.status' =>  "active",
                ])->get();
                $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecVideo.status' =>  "active",
                ])->get();
                $allLMSAssignment               =   $allLMSAssignment->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "live",
                ])->get();
                $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();

                $checkLinkAssessmentCount    =   LMSQuiz::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->count();

                $checkLinkAssessment    =   LMSQuiz::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentCount;$i++){
                    $checkLinkAssessment[$i]['type']    =   "quiz";
                }

                $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->count();
                $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                    $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                }

                $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);
                $allLMSAssignment  =   $this->paginate(collect($allLMSAssignment));
                return view('lms.student.lms-assignment',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignment'               =>  $allLMSAssignment,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else if ($auth_user_type=="parent"){
                dd("parent");
            }
            else{
                if($permission!==null){

                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $allLMSAssignment               =   $allLMSAssignment->get();
                    $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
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
                        'class_id'      =>  $cid,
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

                    $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->count();

                    $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                        $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                    }

                    $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);
//                    dd($linked_assessments,$checkLinkAssessment);

                    $AssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'type'          =>  "assignment",
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();
                    $allLMSAssignment  =   $this->paginate(collect($allLMSAssignment));
                    // dd($allLMSAssignment);
                    return view('lms.lms-assignment',[
                        'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                        'assessmentAll'                  =>  $linked_assessments,
//                    'linked_assessments'             =>  $linked_assessments,
                        'allGrades'                      =>  $allGrades,
                        'subjectDetails'                 =>  $subjectDetails,
                        'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                        'retrieveLectures'               =>  $retrieveLectures,
                        'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                        'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                        'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                        'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                        'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                        'allFileType'                    =>  $allFileType,
                        'allLMSAssignment'               =>  $allLMSAssignment,
                        'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                        'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                        'sid'                            =>  $sid,
                        'checkSubject'                   =>  $checkSubject,
                        'class_id'                       =>  $cid,
                        'myClassSections'                =>  $myClassSections,
                        'subjectImage'                   =>  $subjectImage,
                        'secId'                          =>  $secId,
                        'session'                        => $this->currentSessionId,
                        'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                        'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                        'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                        'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                        'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                        'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                        'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                        'AssignmentCount'  =>  $AssignmentCount,
                    ]);
                }
                else{
                    dd("other");
                }
            }
        }
        else{
            return redirect()->route('lms-dashboard');
        }
    }

    public function lmsHomework(Request $request,$sid,$cid,$secId=null){
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $login = Login::where([
            'user_id' => $auth_user->user_id,
            'user_type' => $auth_user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'academics',
                'model_has_permissions.model_id' => $login->id
            ])->first();
        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
//            dd($retrieveSubjectSections->get());

            $retrieveSubjectSectionsGlobal    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);

            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesTextsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesDocsGlobal =       DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesPresentationsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesAudiosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesVideosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $allFileType       =   FileType::where('status','active')->orderBy('file_type','ASC')->get();

            $allLMSHomework  =   LMSAssignment::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
                'type'          =>  "homework",
                'acc_session_id'  =>  $this->currentSessionId,
                /*'created_by'    =>  $auth_user->user_type,
                'created_by_id' =>  $auth_user->user_id,*/
            ])->orderBy('created_at', 'DESC');
            //->get();
            $allLMSAssignmentAttachment =   LMSAssignmentAttachment::all();

            $allLMSAssignmentFileType   =   DB::table('l_m_s_assignments as ass')
                ->join('l_m_s_assignment_file_types as type','ass.id','=','type.assignment_id')
                ->where([
                    'ass.subject_id'    =>  $sid,
                    'ass.class_id'      =>  $cid,
                    /*'ass.created_by'    =>  $auth_user->user_type,
                    'ass.created_by_id'  =>  $auth_user->user_id,*/
                    'ass.acc_session_id'  =>  $this->currentSessionId,
                ])
                ->select('type.*');
            //->get();

            $allGrades      =   Grade::where([
                'status'    => 'active',
                'acc_session_id'    =>  $this->currentSessionId,
            ])->get();

            //class section then section students

            $subType    =   $checkSubject->subject_type;

            //if core subject then section students show
            //else elective subjects then students allotted show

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

//            dd($assessmentClass);
//            dd($assessmentSectionSubject);

            //global start
            $retrieveSubjectSectionsGlobal  =   $retrieveSubjectSectionsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesGlobal         =   $retrieveLecturesGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
//            dd(Auth::user()->user_type,$retrieveLecturesGlobal);
            $retrieveLecturesTextsGlobal    =   $retrieveLecturesTextsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesDocsGlobal =   $retrieveLecturesDocsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesPresentationsGlobal    =   $retrieveLecturesPresentationsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesAudiosGlobal   =   $retrieveLecturesAudiosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesVideosGlobal   =   $retrieveLecturesVideosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();

            //global end

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if($permission==null){
                    if ($auth_user_type=="teacher"){
                        $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
//                    dd($retrieveSubjectSections);
                        $retrieveLectures   =   $retrieveLectures->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesTexts  =   $retrieveLecturesTexts->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesDocs   =   $retrieveLecturesDocs->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesAudios =   $retrieveLecturesAudios->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesVideos=   $retrieveLecturesVideos->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $allLMSHomework =   $allLMSHomework->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $allLMSAssignmentFileType=   $allLMSAssignmentFileType->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();

                        $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','total_score as total_score')
                            ->count();

                        $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','score as total_score')
                            ->get();

                        for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                            $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                        }

                        $HomeworkCount    =   $allLMSHomework->count();

                    }
                    else{
                        $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                        $retrieveLectures               =   $retrieveLectures->get();
                        $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                        $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                        $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                        $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                        $allLMSHomework                 =   $allLMSHomework->get();
                        $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();

                        $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
                            /*'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,*/
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','total_score as total_score')
                            ->count();

                        $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
                            /*'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,*/
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','score as total_score')
                            ->get();

                        for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                            $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                        }

//                    dd($linked_assessments,$checkLinkAssessment);

                        $HomeworkCount    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'type'          =>  "homework",
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])->count();

                    }
                }
                else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $allLMSHomework                 =   $allLMSHomework->get();
                    $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();

                    $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->count();

                    $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                        $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                    }

//                    dd($linked_assessments,$checkLinkAssessment);

                    $HomeworkCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'type'          =>  "homework",
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                }
                $allLMSHomework  =   $this->paginate(collect($allLMSHomework));
                // dd($AssignmentCount);
                return view('lms.lms-homework',[
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
//                    'linked_assessments'             =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'allLMSHomework'                 =>  $allLMSHomework,
                    'subjectImage'                   =>  $subjectImage,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                    'HomeworkCount'  =>  $HomeworkCount,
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
                if ($allSubjects) {
                    $user_type_id = $allSubjects->teacher_id;
                }
                else{
                    $user_type_id = null;
                }

                $retrieveSubjectSections       =   $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "active"
                ])->get();
                //for global content
                /*$retrieveSubjectSections_super_admin = LMSSection::where([
                    'subject_id'    =>  $sid,
                    'class_id'      =>  $cid,
                    'created_by'    =>  "super_admin",
                    'created_by_id' =>  null,
                    'status'        =>  "active"
                ])->get();
                $retrieveSubjectSections=$retrieveSubjectSections->merge($retrieveSubjectSections_super_admin);*/
//                dd($retrieveSubjectSections);
                //for global content
                $retrieveLectures               =   $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lec.status'    =>  "live",
                ])->get();
                $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecText.status' =>  "active",
                ])->get();
                $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecDoc.status' =>  "active",
                ])->get();
                $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecPre.status' =>  "active",
                ])->get();
                $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecAudio.status' =>  "active",
                ])->get();
                $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecVideo.status' =>  "active",
                ])->get();
                $allLMSHomework                 =   $allLMSHomework->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "live",
                ])->get();
                $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();

                $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->count();
                $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                    $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                }

                $allLMSHomework  =   $this->paginate(collect($allLMSHomework));

                return view('lms.student.lms-homework',[
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'allLMSHomework'                 =>  $allLMSHomework,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else if ($auth_user_type=="parent"){
                dd("parent");
            }
            else{
                if($permission!==null){

                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $allLMSHomework                 =   $allLMSHomework->get();
                    $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();

                    $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','total_score as total_score')
                        ->count();

                    $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                        $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                    }

//                    dd($linked_assessments,$checkLinkAssessment);

                    $HomeworkCount    =   LMSAssignment::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'type'          =>  "homework",
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();
                    $allLMSHomework  =   $this->paginate(collect($allLMSHomework));
                    // dd($AssignmentCount);
                    return view('lms.lms-homework',[
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
//                    'linked_assessments'             =>  $linked_assessments,
                        'allGrades'                      =>  $allGrades,
                        'subjectDetails'                 =>  $subjectDetails,
                        'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                        'retrieveLectures'               =>  $retrieveLectures,
                        'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                        'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                        'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                        'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                        'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                        'allFileType'                    =>  $allFileType,
                        'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                        'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                        'sid'                            =>  $sid,
                        'checkSubject'                   =>  $checkSubject,
                        'class_id'                       =>  $cid,
                        'allLMSHomework'                 =>  $allLMSHomework,
                        'subjectImage'                   =>  $subjectImage,
                        'secId'                          =>  $secId,
                        'session'                        => $this->currentSessionId,
                        'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                        'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                        'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                        'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                        'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                        'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                        'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                        'HomeworkCount'  =>  $HomeworkCount,
                    ]);
                }
                else{
                    dd("other");
                }
            }
        }
        else{
            return redirect()->route('lms-dashboard');
        }
    }

    public function lmsQuiz(Request $request,$sid,$cid,$secId=null){
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;
        $login = Login::where([
            'user_id' => $auth_user->user_id,
            'user_type' => $auth_user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'academics',
                'model_has_permissions.model_id' => $login->id
            ])->first();

        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
//            dd($retrieveSubjectSections->get());

            $retrieveSubjectSectionsGlobal    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);

            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesTextsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesDocsGlobal =       DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesPresentationsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesAudiosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesVideosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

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
            ])->orderBy('created_at', 'DESC');
            //->get();

            $quizSelectedCategory   =   DB::table('l_m_s_quizzes as quiz')
                ->join('l_m_s_quiz_question_categories as cat','quiz.id','=','cat.quiz_id')
                ->where([
                    'quiz.subject_id'   =>  $sid,
                    'quiz.class_id'      =>  $cid,
                    'quiz.deleted_at'   =>  null,
                    'cat.deleted_at'   =>  null,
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

            $allLMSAssignmentAttachment =   LMSAssignmentAttachment::all();

            $allLMSAssignmentFileType   =   DB::table('l_m_s_assignments as ass')
                ->join('l_m_s_assignment_file_types as type','ass.id','=','type.assignment_id')
                ->where([
                    'ass.subject_id'    =>  $sid,
                    'ass.class_id'      =>  $cid,
                    /*'ass.created_by'    =>  $auth_user->user_type,
                    'ass.created_by_id'  =>  $auth_user->user_id,*/
                    'ass.acc_session_id'  =>  $this->currentSessionId,
                ])
                ->select('type.*');
            //->get();

            $allGrades      =   Grade::where([
                'status'    => 'active',
                'acc_session_id'    =>  $this->currentSessionId,
            ])->get();

            $acc_cls_sub_link = AcademicLinkSubjectClass::where([
                'acc_session_id' => $this->currentSessionId,
                'class_id' => $cid,
                'subject_id' => $sid,
            ])->first();
            $linked_assessments = DB::table('assessment_category as cat')
                ->join('assessments as ass','ass.assessment_category_id','=','cat.id')
                ->join('assessment_class_subject_links as ass_link','ass.id','=','ass_link.assessment_id')
                ->where([
                    'cat.acc_session_id'  =>  $this->currentSessionId,
                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
                    'ass_link.section_id' => $secId,
                    'cat.status'  =>  "active",
                    'ass.status'  =>  "active",
                    'ass_link.status'  =>  "active",
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'ass_link.deleted_at'  =>  null,
                ])
                ->select('cat.id as acID','cat.name as acName','ass.name as name','ass.id as assId','ass_link.weight','ass_link.id as ass_link_id','ass.max_point','ass.pass_point','ass.grade_scale_type','ass.grade_scale_id')
                ->orderBy('ass.name',"ASC")
                ->get();

            //class section then section students

            $subType    =   $checkSubject->subject_type;

            //if core subject then section students show
            //else elective subjects then students allotted show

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

//            dd($assessmentClass);
//            dd($assessmentSectionSubject);

            //global start
            $retrieveSubjectSectionsGlobal  =   $retrieveSubjectSectionsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesGlobal         =   $retrieveLecturesGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
//            dd(Auth::user()->user_type,$retrieveLecturesGlobal);
            $retrieveLecturesTextsGlobal    =   $retrieveLecturesTextsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesDocsGlobal =   $retrieveLecturesDocsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesPresentationsGlobal    =   $retrieveLecturesPresentationsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesAudiosGlobal   =   $retrieveLecturesAudiosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesVideosGlobal   =   $retrieveLecturesVideosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();

            //global end

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if($permission==null){
                    if ($auth_user_type=="teacher"){
                        $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
//                    dd($retrieveSubjectSections);
                        $retrieveLectures   =   $retrieveLectures->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesTexts  =   $retrieveLecturesTexts->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesDocs   =   $retrieveLecturesDocs->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesAudios =   $retrieveLecturesAudios->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesVideos=   $retrieveLecturesVideos->where([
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
                        $allLMSAssignmentFileType=   $allLMSAssignmentFileType->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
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

                        for ($i=0;$i<$checkLinkAssessmentCount;$i++){
                            $checkLinkAssessment[$i]['type']    =   "quiz";
                        }

                        $QizCount    =   $allQuiz->count();

                    }
                    else{
                        $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                        $retrieveLectures               =   $retrieveLectures->get();
                        $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                        $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                        $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                        $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                        $quizSelectedCategory           =   $quizSelectedCategory->get();
                        $quizQuestionDistribution       =   $quizQuestionDistribution->get();
                        $categoryMarkCount              =   $categoryMarkCount->get();
                        $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();
                        $allQuiz                        =   $allQuiz->get();
                        $allCategories                  =   $allCategories->get();

                        $checkLinkAssessmentCount    =   LMSQuiz::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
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
                            'class_id'      =>  $cid,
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

//                    dd($linked_assessments,$checkLinkAssessment);

                        $QizCount    =   LMSQuiz::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])->count();

                    }
                }
                else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $quizSelectedCategory           =   $quizSelectedCategory->get();
                    $quizQuestionDistribution       =   $quizQuestionDistribution->get();
                    $categoryMarkCount              =   $categoryMarkCount->get();
                    $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();
                    $allQuiz                        =   $allQuiz->get();
                    $allCategories                  =   $allCategories->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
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
                        'class_id'      =>  $cid,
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

//                    dd($linked_assessments,$checkLinkAssessment);

                    $QizCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                }
                // dd($AssignmentCount);
                $allQuiz  =   $this->paginate(collect($allQuiz));
                return view('lms.lms-quiz',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
//                    'linked_assessments'             =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allCategories'                  =>  $allCategories,
                    'allQuiz'                        =>  $allQuiz,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'subjectImage'                   =>  $subjectImage,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                    'QizCount'  =>  $QizCount,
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
                if ($allSubjects) {
                    $user_type_id = $allSubjects->teacher_id;
                }
                else{
                    $user_type_id = null;
                }

                $retrieveSubjectSections       =   $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "active"
                ])->get();
                //for global content
                /*$retrieveSubjectSections_super_admin = LMSSection::where([
                    'subject_id'    =>  $sid,
                    'class_id'      =>  $cid,
                    'created_by'    =>  "super_admin",
                    'created_by_id' =>  null,
                    'status'        =>  "active"
                ])->get();
                $retrieveSubjectSections=$retrieveSubjectSections->merge($retrieveSubjectSections_super_admin);*/
//                dd($retrieveSubjectSections);
                //for global content
                $retrieveLectures               =   $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lec.status'    =>  "live",
                ])->get();
                $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecText.status' =>  "active",
                ])->get();
                $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecDoc.status' =>  "active",
                ])->get();
                $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecPre.status' =>  "active",
                ])->get();
                $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecAudio.status' =>  "active",
                ])->get();
                $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecVideo.status' =>  "active",
                ])->get();
                $allQuiz        =   $allQuiz->where([
//                    'created_by'    =>  $auth_user->user_type,
//                    'created_by_id' =>  $auth_user->user_id,
                    'status'        =>  "live",
                ])->get();

                $quizSelectedCategory = $quizSelectedCategory->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $quizQuestionDistribution       =   $quizQuestionDistribution->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $categoryMarkCount              =   $categoryMarkCount->where([
                    'cat.created_by'    =>  $user_type,
                    'cat.created_by_id' =>  $user_type_id,
                ])->get();
                $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $checkLinkAssessmentCount    =   LMSQuiz::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->count();

                $checkLinkAssessment    =   LMSQuiz::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentCount;$i++){
                    $checkLinkAssessment[$i]['type']    =   "quiz";
                }

                $allQuiz  =   $this->paginate(collect($allQuiz));

                return view('lms.student.lms-quiz',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allCategories'                  =>  $allCategories,
                    'allQuiz'                        =>  $allQuiz,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else if ($auth_user_type=="parent"){
                dd("parent");
            }
            else{
                if($permission!==null){

                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $quizSelectedCategory           =   $quizSelectedCategory->get();
                    $quizQuestionDistribution       =   $quizQuestionDistribution->get();
                    $categoryMarkCount              =   $categoryMarkCount->get();
                    $allLMSAssignmentFileType       =   $allLMSAssignmentFileType->get();
                    $allQuiz                        =   $allQuiz->get();
                    $allCategories                  =   $allCategories->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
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
                        'class_id'      =>  $cid,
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

//                    dd($linked_assessments,$checkLinkAssessment);

                    $QizCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();
                    $allQuiz  =   $this->paginate(collect($allQuiz));
                    return view('lms.lms-quiz',[
                        'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                        'assessmentAll'                  =>  $linked_assessments,
//                    'linked_assessments'             =>  $linked_assessments,
                        'allGrades'                      =>  $allGrades,
                        'subjectDetails'                 =>  $subjectDetails,
                        'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                        'retrieveLectures'               =>  $retrieveLectures,
                        'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                        'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                        'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                        'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                        'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                        'allCategories'                  =>  $allCategories,
                        'allQuiz'                        =>  $allQuiz,
                        'quizSelectedCategory'           =>  $quizSelectedCategory,
                        'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                        'categoryMarkCount'              =>  $categoryMarkCount,
                        'allFileType'                    =>  $allFileType,
                        'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                        'allLMSAssignmentFileType'       =>  $allLMSAssignmentFileType,
                        'sid'                            =>  $sid,
                        'checkSubject'                   =>  $checkSubject,
                        'class_id'                       =>  $cid,
                        'subjectImage'                   =>  $subjectImage,
                        'secId'                          =>  $secId,
                        'session'                        => $this->currentSessionId,
                        'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                        'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                        'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                        'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                        'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                        'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                        'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                        'QizCount'  =>  $QizCount,
                    ]);
                }
                else{
                    dd("other");
                }
            }
        }
        else{
            return redirect()->route('lms-dashboard');
        }
    }

    public function lmsWorkshop(Request $request,$sid,$cid,$secId=null){
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;
        $login = Login::where([
            'user_id' => $auth_user->user_id,
            'user_type' => $auth_user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'academics',
                'model_has_permissions.model_id' => $login->id
            ])->first();

        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
//            dd($retrieveSubjectSections->get());

            $retrieveSubjectSectionsGlobal    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);

            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesTextsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesDocsGlobal =       DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesPresentationsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesAudiosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesVideosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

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


            $quizSelectedCategory   =   DB::table('l_m_s_quizzes as quiz')
                ->join('l_m_s_quiz_question_categories as cat','quiz.id','=','cat.quiz_id')
                ->where([
                    'quiz.subject_id'   =>  $sid,
                    'quiz.class_id'      =>  $cid,
                    'quiz.deleted_at'   =>  null,
                    'cat.deleted_at'   =>  null,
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

            $allLMSAssignmentAttachment =   LMSAssignmentAttachment::all();

            $allLMSWorkshop           =   LMSWorkshop::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
                'acc_session_id'    =>  $this->currentSessionId,
                /*'created_by'    =>  $auth_user->user_type,
                'created_by_id'  =>  $auth_user->user_id,*/
            ])->orderBy('created_at', 'DESC');
            //->get();
            $allLMSWorkshopAttachment =   DB::table('l_m_s_workshops as work')
                ->join('l_m_s_workshop_attachments as att','work.id','=','att.workshop_id')
                ->where([
                    'work.subject_id'   =>  $sid,
                    'work.class_id'      =>  $cid,
                    'work.acc_session_id'    =>  $this->currentSessionId,
                    /*'work.created_by'    =>  $auth_user->user_type,
                    'work.created_by_id'  =>  $auth_user->user_id,*/
                ])
                ->select('att.*');
            //->get();

            $allLMSWorkshopFileType   =   DB::table('l_m_s_workshops as work')
                ->join('l_m_s_workshop_file_types as type','work.id','=','type.workshop_id')
                ->where([
                    'work.subject_id'   =>  $sid,
                    'work.class_id'      =>  $cid,
                    'work.acc_session_id'    =>  $this->currentSessionId,
                    /*'work.created_by'    =>  $auth_user->user_type,
                    'work.created_by_id'  =>  $auth_user->user_id,*/
                ])
                ->select('type.*');
            //->get();
            $allGrades      =   Grade::where([
                'status'    => 'active',
                'acc_session_id'    =>  $this->currentSessionId,
            ])->get();

            $acc_cls_sub_link = AcademicLinkSubjectClass::where([
                'acc_session_id' => $this->currentSessionId,
                'class_id' => $cid,
                'subject_id' => $sid,
            ])->first();
            $linked_assessments = DB::table('assessment_category as cat')
                ->join('assessments as ass','ass.assessment_category_id','=','cat.id')
                ->join('assessment_class_subject_links as ass_link','ass.id','=','ass_link.assessment_id')
                ->where([
                    'cat.acc_session_id'  =>  $this->currentSessionId,
                    'ass_link.acc_link_sub_cls_id' => $acc_cls_sub_link->id,
                    'ass_link.section_id' => $secId,
                    'cat.status'  =>  "active",
                    'ass.status'  =>  "active",
                    'ass_link.status'  =>  "active",
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'ass_link.deleted_at'  =>  null,
                ])
                ->select('cat.id as acID','cat.name as acName','ass.name as name','ass.id as assId','ass_link.weight','ass_link.id as ass_link_id','ass.max_point','ass.pass_point','ass.grade_scale_type','ass.grade_scale_id')
                ->orderBy('ass.name',"ASC")
                ->get();

            //class section then section students
            $myClassSections    =   DB::table('sections as sec')
                ->join('session_sections as sesSec','sec.id','=','sesSec.section_id')
                ->where([
                    'sec.classId'             =>  $cid,
                    'sesSec.acc_session_id'   =>  $this->currentSessionId,
                    'sec.deleted_at'          =>  null,
                    'sesSec.deleted_at'       =>  null,
                    'sec.id'                  =>  $secId,
                ])
                ->select('sec.id','sec.name','sec.code','sec.classId')
                ->get();
            $subType    =   $checkSubject->subject_type;
            foreach($myClassSections as $key=>$sinSec)
            {
                //if core
                if ($subType=="Core"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId)['details'];
                }
                elseif ($subType=="Elective"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"Elective",$sid)['details'];
                }
                elseif ($subType=="MIL"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"MIL",$sid)['details'];
//                    dd($students);
                }
                else{}
                $myClassSections[$key]->students=   (object)$students;
            }
            //dd($myClassSections);

            //if core subject then section students show
            //else elective subjects then students allotted show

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

//            dd($assessmentClass);
//            dd($assessmentSectionSubject);

            //global start
            $retrieveSubjectSectionsGlobal  =   $retrieveSubjectSectionsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesGlobal         =   $retrieveLecturesGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
//            dd(Auth::user()->user_type,$retrieveLecturesGlobal);
            $retrieveLecturesTextsGlobal    =   $retrieveLecturesTextsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesDocsGlobal =   $retrieveLecturesDocsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesPresentationsGlobal    =   $retrieveLecturesPresentationsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesAudiosGlobal   =   $retrieveLecturesAudiosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesVideosGlobal   =   $retrieveLecturesVideosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();

            //global end

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if($permission==null){
                    if ($auth_user_type=="teacher"){
                        $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
//                    dd($retrieveSubjectSections);
                        $retrieveLectures   =   $retrieveLectures->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesTexts  =   $retrieveLecturesTexts->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesDocs   =   $retrieveLecturesDocs->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesAudios =   $retrieveLecturesAudios->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesVideos=   $retrieveLecturesVideos->where([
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
                        $allLMSWorkshop =   $allLMSWorkshop->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $allLMSWorkshopAttachment   =   $allLMSWorkshopAttachment->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $allLMSWorkshopFileType =   $allLMSWorkshopFileType->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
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

                        for ($i=0;$i<$checkLinkAssessmentCount;$i++){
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

                        $checkLinkAssessmentWork    =   LMSWorkshop::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','score as total_score')
                            ->get();

                        for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                            $checkLinkAssessmentWork[$i]['type']    =   "workshop";
                        }

                        $checkLinkAssessmentAssignmentCount    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','total_score as total_score')
                            ->count();

                        $checkLinkAssessmentAssignment    =   LMSAssignment::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','score as total_score')
                            ->get();

                        for ($i=0;$i<$checkLinkAssessmentAssignmentCount;$i++){
                            $checkLinkAssessmentAssignment[$i]['type']    =   "assignment";
                        }

                        $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);
                        $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentAssignment);

                        $WorkshopCount    =   $allLMSWorkshop->count();

                    }
                    else{
                        $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                        $retrieveLectures               =   $retrieveLectures->get();
                        $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                        $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                        $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                        $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                        $quizSelectedCategory           =   $quizSelectedCategory->get();
                        $quizQuestionDistribution       =   $quizQuestionDistribution->get();
                        $categoryMarkCount              =   $categoryMarkCount->get();
                        $allLMSWorkshop                 =   $allLMSWorkshop->get();
                        $allLMSWorkshopAttachment       =   $allLMSWorkshopAttachment->get();
                        $allLMSWorkshopFileType         =   $allLMSWorkshopFileType->get();
                        $allCategories                        =   $allCategories->get();

                        $checkLinkAssessmentCount    =   LMSQuiz::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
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
                            'class_id'      =>  $cid,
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

                        $checkLinkAssessmentWorkCount    =   LMSWorkshop::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
                            /*'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,*/
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','score as total_score')
                            ->count();

                        $checkLinkAssessmentWork    =   LMSWorkshop::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'class_id'      =>  $cid,
                            /*'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,*/
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])
                            ->where('assessment_id','<>',null)
                            ->select('id','assessment_id','score as total_score')
                            ->get();

                        for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                            $checkLinkAssessmentWork[$i]['type']    =   "workshop";
                        }

                        $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);

                        $WorkshopCount    =   LMSWorkshop::where([
                            'subject_id'    =>  $sid,
                            'deleted_at'    =>  null,
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                            'acc_session_id'    =>  $this->currentSessionId,
                        ])->count();

                    }
                }
                else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $quizSelectedCategory           =   $quizSelectedCategory->get();
                    $quizQuestionDistribution       =   $quizQuestionDistribution->get();
                    $categoryMarkCount              =   $categoryMarkCount->get();
                    $allLMSWorkshop                 =   $allLMSWorkshop->get();
                    $allLMSWorkshopAttachment       =   $allLMSWorkshopAttachment->get();
                    $allLMSWorkshopFileType         =   $allLMSWorkshopFileType->get();
                    $allCategories                        =   $allCategories->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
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
                        'class_id'      =>  $cid,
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

                    $checkLinkAssessmentWorkCount    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->count();

                    $checkLinkAssessmentWork    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                        $checkLinkAssessmentWork[$i]['type']    =   "workshop";
                    }

                    $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);

                    $WorkshopCount    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                }

             //    dd($allLMSWorkshop);
                $allLMSWorkshop  =   $this->paginate(collect($allLMSWorkshop));

                return view('lms.lms-workshop',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
//                    'linked_assessments'             =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'allLMSWorkshop'                 =>  $allLMSWorkshop,
                    'allLMSWorkshopAttachment'       =>  $allLMSWorkshopAttachment,
                    'allLMSWorkshopFileType'         =>  $allLMSWorkshopFileType,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allCategories'                  =>  $allCategories,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                    'WorkshopCount'  =>  $WorkshopCount,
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
                if ($allSubjects) {
                    $user_type_id = $allSubjects->teacher_id;
                }
                else{
                    $user_type_id = null;
                }

                $retrieveSubjectSections       =   $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "active"
                ])->get();

                //for global content
                $retrieveLectures               =   $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lec.status'    =>  "live",
                ])->get();
                $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecText.status' =>  "active",
                ])->get();
                $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecDoc.status' =>  "active",
                ])->get();
                $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecPre.status' =>  "active",
                ])->get();
                $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecAudio.status' =>  "active",
                ])->get();
                $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecVideo.status' =>  "active",
                ])->get();
                $quizSelectedCategory = $quizSelectedCategory->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $quizQuestionDistribution       =   $quizQuestionDistribution->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $categoryMarkCount              =   $categoryMarkCount->where([
                    'cat.created_by'    =>  $user_type,
                    'cat.created_by_id' =>  $user_type_id,
                ])->get();
                $allLMSWorkshop                 =   $allLMSWorkshop->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "live",
                ])->get();
                $allLMSWorkshopAttachment       =   $allLMSWorkshopAttachment->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $allLMSWorkshopFileType         =   $allLMSWorkshopFileType->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                ])->get();
                $checkLinkAssessmentCount    =   LMSQuiz::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->count();

                $checkLinkAssessment    =   LMSQuiz::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','total_score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentCount;$i++){
                    $checkLinkAssessment[$i]['type']    =   "quiz";
                }

                $checkLinkAssessmentWorkCount    =   LMSWorkshop::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','score as total_score')
                    ->count();

                $checkLinkAssessmentWork    =   LMSWorkshop::where([
                    'subject_id'    =>  $sid,
                    'deleted_at'    =>  null,
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'acc_session_id'    =>  $this->currentSessionId,
                ])
                    ->where('assessment_id','<>',null)
                    ->select('id','assessment_id','score as total_score')
                    ->get();

                for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                    $checkLinkAssessmentWork[$i]['type']    =   "workshop";
                }

                $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);

                $allLMSWorkshop  =   $this->paginate(collect($allLMSWorkshop));

                return view('lms.student.lms-workshop',[
                    'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                    'assessmentAll'                  =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'allLMSWorkshop'                 =>  $allLMSWorkshop,
                    'allLMSWorkshopAttachment'       =>  $allLMSWorkshopAttachment,
                    'allLMSWorkshopFileType'         =>  $allLMSWorkshopFileType,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allCategories'                  =>  $allCategories,
                    'quizSelectedCategory'           =>  $quizSelectedCategory,
                    'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                    'categoryMarkCount'              =>  $categoryMarkCount,
                    'allFileType'                    =>  $allFileType,
                    'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else if ($auth_user_type=="parent"){
                dd("parent");
            }
            else{
                if($permission!==null){

                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();
                    $quizSelectedCategory           =   $quizSelectedCategory->get();
                    $quizQuestionDistribution       =   $quizQuestionDistribution->get();
                    $categoryMarkCount              =   $categoryMarkCount->get();
                    $allLMSWorkshop                 =   $allLMSWorkshop->get();
                    $allLMSWorkshopAttachment       =   $allLMSWorkshopAttachment->get();
                    $allLMSWorkshopFileType         =   $allLMSWorkshopFileType->get();
                    $allCategories                        =   $allCategories->get();

                    $checkLinkAssessmentCount    =   LMSQuiz::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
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
                        'class_id'      =>  $cid,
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

                    $checkLinkAssessmentWorkCount    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->count();

                    $checkLinkAssessmentWork    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'class_id'      =>  $cid,
                        /*'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,*/
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])
                        ->where('assessment_id','<>',null)
                        ->select('id','assessment_id','score as total_score')
                        ->get();

                    for ($i=0;$i<$checkLinkAssessmentWorkCount;$i++){
                        $checkLinkAssessmentWork[$i]['type']    =   "workshop";
                    }

                    $checkLinkAssessment    =   $checkLinkAssessment->merge($checkLinkAssessmentWork);

                    $WorkshopCount    =   LMSWorkshop::where([
                        'subject_id'    =>  $sid,
                        'deleted_at'    =>  null,
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                        'acc_session_id'    =>  $this->currentSessionId,
                    ])->count();

                    $allLMSWorkshop  =   $this->paginate(collect($allLMSWorkshop));

                    return view('lms.lms-workshop',[
                        'checkLinkAssessment'            =>  $checkLinkAssessment,
//                    'assessmentSectionSubject'       =>  $assessmentSectionSubject,
                        'assessmentAll'                  =>  $linked_assessments,
//                    'linked_assessments'             =>  $linked_assessments,
                        'allGrades'                      =>  $allGrades,
                        'allLMSWorkshop'                 =>  $allLMSWorkshop,
                        'allLMSWorkshopAttachment'       =>  $allLMSWorkshopAttachment,
                        'allLMSWorkshopFileType'         =>  $allLMSWorkshopFileType,
                        'subjectDetails'                 =>  $subjectDetails,
                        'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                        'retrieveLectures'               =>  $retrieveLectures,
                        'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                        'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                        'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                        'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                        'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                        'allCategories'                  =>  $allCategories,
                        'quizSelectedCategory'           =>  $quizSelectedCategory,
                        'quizQuestionDistribution'       =>  $quizQuestionDistribution,
                        'categoryMarkCount'              =>  $categoryMarkCount,
                        'allFileType'                    =>  $allFileType,
                        'allLMSAssignmentAttachment'     =>  $allLMSAssignmentAttachment,
                        'sid'                            =>  $sid,
                        'checkSubject'                   =>  $checkSubject,
                        'class_id'                       =>  $cid,
                        'myClassSections'                =>  $myClassSections,
                        'subjectImage'                   =>  $subjectImage,
                        'secId'                          =>  $secId,
                        'session'                        => $this->currentSessionId,
                        'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                        'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                        'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                        'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                        'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                        'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                        'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                        'WorkshopCount'  =>  $WorkshopCount,
                    ]);
                }
                else{
                    dd("other");
                }
            }
        }
        else{
            return redirect()->route('lms-dashboard');
        }
    }

    public function lmsStudent(Request $request,$sid,$cid,$secId=null){
        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;
        $login = Login::where([
            'user_id' => $auth_user->user_id,
            'user_type' => $auth_user->user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'academics',
                'model_has_permissions.model_id' => $login->id
            ])->first();

        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
//            dd($retrieveSubjectSections->get());

            $retrieveSubjectSectionsGlobal    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);

            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesGlobal =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesTexts   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesTextsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_texts as lecText','lec.id','=','lecText.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecText.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesDocs   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesDocsGlobal =       DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_documents as lecDoc','lec.id','=','lecDoc.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecDoc.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesPresentations   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesPresentationsGlobal    =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_presentations as lecPre','lec.id','=','lecPre.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecPre.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesAudios   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesAudiosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_audios as lecAudio','lec.id','=','lecAudio.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecAudio.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');

            $retrieveLecturesVideos   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();
            $retrieveLecturesVideosGlobal   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->join('l_m_s_lecture_videos as lecVideo','lec.id','=','lecVideo.lmsLecture_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    'lecVideo.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');


            $allFileType       =   FileType::where('status','active')->orderBy('file_type','ASC')->get();

            $allGrades      =   Grade::where([
                'status'    => 'active',
                'acc_session_id'    =>  $this->currentSessionId,
            ])->get();

            //dd ($assessmentSectionSubject);
            //dd($sid,$cid,$secId,$assessmentAll,$assessmentSectionSubject);

            //class section then section students
            $myClassSections    =   DB::table('sections as sec')
                ->join('session_sections as sesSec','sec.id','=','sesSec.section_id')
                ->where([
                    'sec.classId'             =>  $cid,
                    'sesSec.acc_session_id'   =>  $this->currentSessionId,
                    'sec.deleted_at'          =>  null,
                    'sesSec.deleted_at'       =>  null,
                    'sec.id'                  =>  $secId,
                ])
                ->select('sec.id','sec.name','sec.code','sec.classId')
                ->get();
            $subType    =   $checkSubject->subject_type;
            foreach($myClassSections as $key=>$sinSec)
            {
                //if core
                if ($subType=="Core"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId)['details'];
                }
                elseif ($subType=="Elective"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"Elective",$sid)['details'];
                }
                elseif ($subType=="MIL"){
                    $students   =   MyHelper::getStudentList($sinSec->id,$this->currentSessionId,"MIL",$sid)['details'];
//                    dd($students);
                }
                else{}
                $myClassSections[$key]->students=   (object)$students;
            }
            //dd($myClassSections);

            //if core subject then section students show
            //else elective subjects then students allotted show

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

//            dd($assessmentClass);
//            dd($assessmentSectionSubject);

            //global start
            $retrieveSubjectSectionsGlobal  =   $retrieveSubjectSectionsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesGlobal         =   $retrieveLecturesGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
//            dd(Auth::user()->user_type,$retrieveLecturesGlobal);
            $retrieveLecturesTextsGlobal    =   $retrieveLecturesTextsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesDocsGlobal =   $retrieveLecturesDocsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesPresentationsGlobal    =   $retrieveLecturesPresentationsGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesAudiosGlobal   =   $retrieveLecturesAudiosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();
            $retrieveLecturesVideosGlobal   =   $retrieveLecturesVideosGlobal->where([
                'created_by'    =>  'super_admin',
            ])->get();

            //global end

            if (($auth_user_type=="super_admin")||($auth_user_type=="admin")||($auth_user_type=="teacher")){
                if($permission==null){
                    if ($auth_user_type=="teacher"){
                        $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
//                    dd($retrieveSubjectSections);
                        $retrieveLectures   =   $retrieveLectures->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesTexts  =   $retrieveLecturesTexts->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesDocs   =   $retrieveLecturesDocs->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesAudios =   $retrieveLecturesAudios->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();
                        $retrieveLecturesVideos=   $retrieveLecturesVideos->where([
                            'created_by'    =>  $auth_user->user_type,
                            'created_by_id' =>  $auth_user->user_id,
                        ])->get();

                    }
                    else{
                        $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                        $retrieveLectures               =   $retrieveLectures->get();
                        $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                        $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                        $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                        $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                        $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();

                    }
                }
                else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();

                }

                return view('lms.lms-student',[
//                    'linked_assessments'             =>  $linked_assessments,
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allFileType'                    =>  $allFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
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
                if ($allSubjects) {
                    $user_type_id = $allSubjects->teacher_id;
                }
                else{
                    $user_type_id = null;
                }

                $retrieveSubjectSections       =   $retrieveSubjectSections->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'status'        =>  "active"
                ])->get();
                //for global content
                /*$retrieveSubjectSections_super_admin = LMSSection::where([
                    'subject_id'    =>  $sid,
                    'class_id'      =>  $cid,
                    'created_by'    =>  "super_admin",
                    'created_by_id' =>  null,
                    'status'        =>  "active"
                ])->get();
                $retrieveSubjectSections=$retrieveSubjectSections->merge($retrieveSubjectSections_super_admin);*/
//                dd($retrieveSubjectSections);
                //for global content
                $retrieveLectures               =   $retrieveLectures->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lec.status'    =>  "live",
                ])->get();
                $retrieveLecturesTexts          =   $retrieveLecturesTexts->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecText.status' =>  "active",
                ])->get();
                $retrieveLecturesDocs           =   $retrieveLecturesDocs->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecDoc.status' =>  "active",
                ])->get();
                $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecPre.status' =>  "active",
                ])->get();
                $retrieveLecturesAudios         =   $retrieveLecturesAudios->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecAudio.status' =>  "active",
                ])->get();
                $retrieveLecturesVideos         =   $retrieveLecturesVideos->where([
                    'created_by'    =>  $user_type,
                    'created_by_id' =>  $user_type_id,
                    'lecVideo.status' =>  "active",
                ])->get();

                return view('lms.student.lms_subject_view_student_new',[
                    'allGrades'                      =>  $allGrades,
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                    'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                    'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                    'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                    'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                    'allFileType'                    =>  $allFileType,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'myClassSections'                =>  $myClassSections,
                    'subjectImage'                   =>  $subjectImage,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                    'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                    'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                    'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                    'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                    'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                    'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                    'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal
                ]);
            }
            else if ($auth_user_type=="parent"){
                dd("parent");
            }
            else{
                if($permission!==null){

                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
//                    $retrieveSubjectSections        =   $retrieveSubjectSections->get();
//                    $retrieveLectures               =   $retrieveLectures->where('created_by',"<>","super_admin")->get();
                    $retrieveLectures               =   $retrieveLectures->get();
                    $retrieveLecturesTexts          =   $retrieveLecturesTexts->get();
                    $retrieveLecturesDocs           =   $retrieveLecturesDocs->get();
                    $retrieveLecturesPresentations  =   $retrieveLecturesPresentations->get();
                    $retrieveLecturesAudios         =   $retrieveLecturesAudios->get();
                    $retrieveLecturesVideos         =   $retrieveLecturesVideos->get();

                    return view('lms.lms-student',[
//                    'linked_assessments'             =>  $linked_assessments,
                        'allGrades'                      =>  $allGrades,
                        'subjectDetails'                 =>  $subjectDetails,
                        'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                        'retrieveLectures'               =>  $retrieveLectures,
                        'retrieveLecturesTexts'          =>  $retrieveLecturesTexts,
                        'retrieveLecturesDocs'           =>  $retrieveLecturesDocs,
                        'retrieveLecturesPresentations'  =>  $retrieveLecturesPresentations,
                        'retrieveLecturesAudios'         =>  $retrieveLecturesAudios,
                        'retrieveLecturesVideos'         =>  $retrieveLecturesVideos,
                        'allFileType'                    =>  $allFileType,
                        'sid'                            =>  $sid,
                        'checkSubject'                   =>  $checkSubject,
                        'class_id'                       =>  $cid,
                        'myClassSections'                =>  $myClassSections,
                        'subjectImage'                   =>  $subjectImage,
                        'secId'                          =>  $secId,
                        'session'                        => $this->currentSessionId,
                        'retrieveSubjectSectionsGlobal' =>  $retrieveSubjectSectionsGlobal,
                        'retrieveLecturesGlobal'        =>  $retrieveLecturesGlobal,
                        'retrieveLecturesTextsGlobal'   =>  $retrieveLecturesTextsGlobal,
                        'retrieveLecturesDocsGlobal'    =>  $retrieveLecturesDocsGlobal,
                        'retrieveLecturesPresentationsGlobal'   =>  $retrieveLecturesPresentationsGlobal,
                        'retrieveLecturesAudiosGlobal'  =>  $retrieveLecturesAudiosGlobal,
                        'retrieveLecturesVideosGlobal'  =>  $retrieveLecturesVideosGlobal,
                    ]);
                }
                else{
                    dd("other");
                }
            }
        }
        else{
            return redirect()->route('lms-dashboard');
        }
    }

    public function lmsSaveCompleteDate(Request $request){
        //dd($request->all());
        $request->validate([
            'completestartDate' => 'required|date',
            'completeendDate' => 'required|date|after:completestartDate'
        ]);
        $retrievelmsSection = LMSSection::findOrFail($request->CompleteDateId);

        $retrievelmsSection->complete_start_date  =   Carbon::parse($request->completestartDate)->format('Y-m-d');
        $retrievelmsSection->complete_end_date    =   Carbon::parse($request->completeendDate)->format('Y-m-d');
           //  dd($retrievelmsSection);
        $retrievelmsSection->update();

        return redirect()->back()->with([
            'success'   =>  "Complete date added Successfully"
        ]);
        }

    public function lmsSaveScheduleDate(Request $request){
        //dd($request->all());
        $request->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate'
        ]);
        $retrievelmsSection  =   LMSSection::findOrFail($request->StartDateId);

        $retrievelmsSection->schedule_start_date  =   Carbon::parse($request->startDate)->format('Y-m-d');
        $retrievelmsSection->schedule_end_date    =   Carbon::parse($request->endDate)->format('Y-m-d');
           //  dd($retrievelmsSection);
        $retrievelmsSection->update();

        return redirect()->back()->with([
            'success'   =>  "Start date added Successfully"
        ]);
        }

    public function lmsSaveLectureScheduleDate(Request $request){
        //dd($request->all());
        $request->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate'
        ]);
        $retrievelmsSection = LMSLecture::findOrFail($request->LectureStartDateId);

        $retrievelmsSection->schedule_start_date  =   Carbon::parse($request->startDate)->format('Y-m-d');
        $retrievelmsSection->schedule_end_date    =   Carbon::parse($request->endDate)->format('Y-m-d');
        //  dd($retrievelmsSection);
        $retrievelmsSection->update();

        return redirect()->back()->with([
            'success'   =>  "Schedule date added Successfully"
        ]);
    }

    public function lmsSaveLectureCompleteDate(Request $request){
        //dd($request->all());
        $request->validate([
            'completestartDate' => 'required|date',
            'completeendDate' => 'required|date|after:completestartDate'
        ]);
        $retrievelmsSection = LMSLecture::findOrFail($request->LectureCompleteDateId);

        $retrievelmsSection->complete_start_date  =   Carbon::parse($request->completestartDate)->format('Y-m-d');
        $retrievelmsSection->complete_end_date    =   Carbon::parse($request->completeendDate)->format('Y-m-d');
        //  dd($retrievelmsSection);
        $retrievelmsSection->update();

        return redirect()->back()->with([
            'success'   =>  "Complete date added Successfully"
        ]);
    }

    public function lmsLessonPlanner(Request $request,$sid,$cid,$secId=null){

        $auth_user       =   Auth::user();
        $auth_user_type  =   $auth_user->user_type;

        $checkSubject    =   Subject::findOrFail($sid);
        if ($checkSubject){
            $subjectDetails =   Subject::findOrFail($sid,['id as subId']);
            $retrieveSubjectSections    =   LMSSection::where([
                'subject_id'    =>  $sid,
                'class_id'      =>  $cid,
            ]);
//            dd($retrieveSubjectSections->get());

            $retrieveLectures   =   DB::table('l_m_s_sections as sec')
                ->join('l_m_s_lectures as lec','sec.id','=','lec.lmsSection_id')
                ->where([
                    'sec.subject_id'    =>  $sid,
                    'sec.class_id'      =>  $cid,
                    'sec.deleted_at'    =>  null,
                    'lec.deleted_at'    =>  null,
                    /*'sec.created_by'    =>  $auth_user->user_type,
                    'sec.created_by_id' =>  $auth_user->user_id,*/
                ])
                ->select('*');
            //->get();

            if ($auth_user_type=="teacher"){
                    $retrieveSubjectSections   =   $retrieveSubjectSections->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();
//                    dd($retrieveSubjectSections);
                    $retrieveLectures   =   $retrieveLectures->where([
                        'created_by'    =>  $auth_user->user_type,
                        'created_by_id' =>  $auth_user->user_id,
                    ])->get();

                }
            else{
                    $retrieveSubjectSections        =   $retrieveSubjectSections->where('created_by',"<>","super_admin")->get();
                    //dd($retrieveSubjectSections);
                    $retrieveLectures               =   $retrieveLectures->get();
                }

            return view('lms.lesson-planner',[
                    'subjectDetails'                 =>  $subjectDetails,
                    'retrieveSubjectSections'        =>  $retrieveSubjectSections,
                    'retrieveLectures'               =>  $retrieveLectures,
                    'sid'                            =>  $sid,
                    'checkSubject'                   =>  $checkSubject,
                    'class_id'                       =>  $cid,
                    'secId'                          =>  $secId,
                    'session'                        => $this->currentSessionId,
                ]);

        }
        else{
            return redirect()->route('lms-dashboard');
        }
    }

    public function SubmitlmsLessonPlanner(Request $request){
       // dd($request->sectionEndDate);

       // dd($retrievelmsSection);
        foreach ($request->sectionEndDate as $key=>$section){
            $lmsSection = LMSSection::findOrFail($key);

            $lmsSection->schedule_verified_by_id = Auth::id();
            $lmsSection->schedule_verified_date = Carbon::now()->format('Y-m-d');
            $lmsSection->schedule_end_date    =   Carbon::parse($section)->format('Y-m-d');
          //  dd($lmsSection);
            if($lmsSection->schedule_verified_by_id!==null){
                $lmsSection->update();
                return redirect()->back()->with([
                    'success'   =>  "Submit Successfully"
                ]);
            }
            else{
                return redirect()->back()->with([
                    'error'   =>  "Already Submitted"
                ]);
            }
        }

        foreach ($request->sectionStartDate as $key=>$section){
            $lmsSection = LMSSection::findOrFail($key);

            $lmsSection->schedule_start_date    =   Carbon::parse($section)->format('Y-m-d');
         //   dd($lmsSection);
            if($lmsSection->schedule_verified_by_id!==null){
                $lmsSection->update();
                return redirect()->back()->with([
                    'success'   =>  "Submit Successfully"
                ]);
            }
            else{
                return redirect()->back()->with([
                    'error'   =>  "Already Submitted"
                ]);
            }
        }

        foreach ($request->lectureStartDate as $key=>$section){
            $lmsSection = LMSLecture::findOrFail($key);

            $lmsSection->schedule_start_date    =   Carbon::parse($section)->format('Y-m-d');
            //   dd($lmsSection);
            if($lmsSection->schedule_verified_by_id!==null){
                $lmsSection->update();
                return redirect()->back()->with([
                    'success'   =>  "Submit Successfully"
                ]);
            }
            else{
                return redirect()->back()->with([
                    'error'   =>  "Already Submitted"
                ]);
            }
        }

        foreach ($request->lectureEndDate as $key=>$section){
            $lmsSection = LMSLecture::findOrFail($key);

            $lmsSection->schedule_verified_by_id = Auth::id();
            $lmsSection->schedule_verified_date = Carbon::now()->format('Y-m-d');
            $lmsSection->schedule_end_date    =   Carbon::parse($section)->format('Y-m-d');
            //  dd($lmsSection);
            if($lmsSection->schedule_verified_by_id!==null){
                $lmsSection->update();
                return redirect()->back()->with([
                    'success'   =>  "Submit Successfully"
                ]);
            }
            else{
                return redirect()->back()->with([
                    'error'   =>  "Already Submitted"
                ]);
            }

        }

    }

}

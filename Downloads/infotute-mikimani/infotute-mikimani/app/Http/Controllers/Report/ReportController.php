<?php

namespace App\Http\Controllers\Report;

use App\Exports\CustomReportExport;
use App\Exports\DemoExport;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\AssessmentGradings\Assessment;
use App\models\AssessmentGradings\Category;
use App\models\AssessmentGradings\Grade;
use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\GradeSetup;
use App\models\Attendance\AttendanceStatus;
use App\models\Attendance\ManageAttendance;
use App\models\Attendance\ManageSession;
use App\models\Attendance\StudentAttendance;
use App\models\Clas;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\Department;
use App\models\DynamicField;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Finance\FinanceAccount;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeesType;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoicePayment;
use App\models\Hostel\Hostel;
use App\models\LMS\LMSAssignment;
use App\models\LMS\LMSQuestionBankCategory;
use App\models\LMS\LMSQuiz;
use App\models\LMS\LMSWorkshop;
use App\models\Parents\ParentGuardian;
use App\models\PreAdmissions\PreAdmissionSubmission;
use App\models\Report\ReportDownloadHistory;
use App\models\Report\ReportTemplate;
use App\models\Report\ReportTemplateElement;
use App\models\Section;
use App\models\Settings\OrganizationSettings;
use App\models\Students\AdmittedStudent;
use App\models\Subject;
use App\models\Teachers\Teacher;
use App\Repositories\Repository;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChartExport;

class ReportController extends Controller{
    protected $model;

    public function __construct(FinanceFeesType $financeFeesType){
        $this->model        = new Repository($financeFeesType);
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            $this->user  =   Auth::id();
            MyHelper::checkOnline($this->user);
//            dd($next($request));
            return $next($request);
        });
    }

    public function deleteReportHistoryTemplate(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            ReportDownloadHistory::destroy($request->temId);
            DB::commit();
            return response()->json([
                'status'   =>  "success",
                'message'  =>  "Record Deleted Successfully",
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  "error",
                'message'   =>  $e,
            ]);
        }
    }

    public function getCustomDownloadHistory(Request $request){
        //dd($request->all());
        $cus_temp_history   =   ReportDownloadHistory::where('custom_template_id',$request->temId)
                                ->orderBy('created_at','DESC')
                                ->get(['id','name','created_at']);
        foreach ($cus_temp_history as $key=>$value){
            $cus_temp_history[$key]->name   =   $value->name;
            $cus_temp_history[$key]->url    =   asset('storage/Report/Template_History/'.$value->name);
            //$cus_temp_history[$key]->created_at   =   $value->created_at;
            //$demo   =   Carbon::createFromTimestamp($value->created_at);
            //$cus_temp_history[$key]->created_at   =   $demo->toDateTimeString();
        }
        return response()->json([
            'report_history'   =>  $cus_temp_history
        ]);
    }

    public function downloadReportTemplate(Request $request,$type,$tempId,$section_id=null,$fees_id=null){
      //  dd($type);
        ob_end_clean();
        $templateName   =   ReportTemplate::findOrFail($tempId,['name','type']);
        //$test   =   Storage::put('public/Report/Template_History/demo2.xlsx',new CustomReportExport($tempId,$templateName->type));
        //dd(new CustomReportExport($tempId,$templateName->type));
        if ($fees_id<>null&&$fees_id<>"null"){
//            dd('fees');
            $fees_name  =   FinanceFee::findOrFail($fees_id,['id','fees_name']);
            $file_name = $templateName->name . "[$fees_name->fees_name](" . Carbon::now()->format('d-m-Y h-i') . ").xlsx";
        }
        elseif ($section_id<>null&&$section_id<>"null"){
//            dd('section');
            $section    =   Section::findOrFail($section_id,['code']);
            $file_name = $templateName->name . "[$section->code](" . Carbon::now()->format('d-m-Y h-i') . ").xlsx";
        }
        else {
        //    dd('else');
            $file_name = $templateName->name . "(" . Carbon::now()->format('d-m-Y h-i') . ").xlsx";
        }
        Excel::store(new CustomReportExport($type,$tempId,$templateName->type,$this->currentSessionId,$section_id,$fees_id),'public/Report/Template_History/'.$file_name);
        $newReportHistory   =   new ReportDownloadHistory;
        $newReportHistory->custom_template_id   =   $tempId;
        $newReportHistory->name                 =   $file_name;
        $newReportHistory->save();
        //return Excel::download(new CustomReportExport($tempId,$templateName->type,$this->currentSessionId,$section_id),$file_name);
        $file= public_path(). "/storage/Report/Template_History/".$file_name;
        return response()->download($file, $file_name);

        /*Storage::disk('local')->put($templateName->name."(".Carbon::now()->format('d-m-Y h-i').").xlsx", new CustomReportExport($tempId,$templateName->type));
        return Excel::download(new DemoExport,$templateName->name."(".Carbon::now()->format('d-m-Y h-i').").xlsx");*/

        //return Excel::store(new DemoExport,'demo1.xlsx');
        //return Excel::store(new CustomReportExport($tempId,$templateName->type),$templateName->name.'.xlsx',storage_path('public/Report/Template_History'));
    }

    public function deleteReportTemplate(Request $request){
        //dd($request->all());
        $checkValidation    =   Validator::make($request->all(),[
            'temId'=>'required|exists:report_templates,id',
        ]);
        if (!$checkValidation->passes()) {
            return response()->json([
                'status'    =>  'error',
                'errors'    =>  $checkValidation->errors()->all()
            ]);
        }
        DB::beginTransaction();
        try{
            if (!ReportDownloadHistory::where([
                'custom_template_id'    =>  $request->temId
            ])->exists()) {
                ReportTemplate::findOrFail($request->temId)->delete();
                DB::commit();
                return response()->json([
                    'status' =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  "Cant delete after file(s) are generated."
                ]);
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function updateReportTemplate(Request $request){
        //dd($request->all());
        $tmp_id =   $request->temp_id;
        $checkValidation    =   Validator::make($request->all(),[
            'temp_id'=>'required|exists:report_templates,id',
            'temp_name'=>'required|unique:report_templates,name,'.$tmp_id,
        ]);
        if (!$checkValidation->passes()) {
            return response()->json([
                'status'    =>  'error',
                'errors'    =>  $checkValidation->errors()->all()
            ]);
        }
        DB::beginTransaction();
        try{
            $updateTemplate    =   ReportTemplate::findOrFail($tmp_id);
            $updateTemplate->name  =   $request->temp_name;
            $updateTemplate->update();
            //delete prev datas
            ReportTemplateElement::where([
                ['rep_tem_id','=',$updateTemplate->id],
            ])->delete();
            foreach ($request->temp_stat as $k=>$val){
                if(!ReportTemplateElement::where([
                    ['rep_tem_id','=',$updateTemplate->id],
                    ['static_field','=',$val],
                ])->exists()){
                    $newTemplateEle = new ReportTemplateElement;
                    $newTemplateEle->rep_tem_id     =   $updateTemplate->id;
                    $newTemplateEle->static_field   =   $val;
                    $newTemplateEle->save();
                }
            }
            foreach ($request->temp_dyna as $k=>$val){
                if(!ReportTemplateElement::where([
                    ['rep_tem_id','=',$updateTemplate->id],
                    ['dy_field_id','=',$val],
                ])->exists()) {
                    if (DynamicField::findOrfail($val)) {
                        $newTemplateEle = new ReportTemplateElement;
                        $newTemplateEle->rep_tem_id     =  $updateTemplate->id;
                        $newTemplateEle->dy_field_id    =  $val;
                        $newTemplateEle->save();
                    }
                }
            }
            DB::commit();
            return response()->json([
                'status' =>  'success',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' =>  'error'
            ]);
        }
    }

    public function getReportTemplateElement(Request $request){
        //dd($request->all());
        $tempId =   $request->temId;
        $allSelStaticElements   =   ReportTemplateElement::where([
            ['status','=','active'],
            ['deleted_at','=',null],
            ['dy_field_id','=',null],
            ['rep_tem_id','=',$tempId],
        ])
            ->select('static_field')
            ->get();
        $allSelDynamicElements   =   ReportTemplateElement::where([
            ['status','=','active'],
            ['deleted_at','=',null],
            ['static_field','=',null],
            ['rep_tem_id','=',$tempId],
        ])
            ->select('dy_field_id')
            ->get();
        $selStEle   =   [];
        foreach ($allSelStaticElements as $key=>$value){
            $selStEle[] =   $value['static_field'];
        }
        $selDyEle   =   [];
        foreach ($allSelDynamicElements as $key=>$value){
            $selDyEle[] =   $value['dy_field_id'];
        }
        return response()->json([
            'status'    =>  "success",
            'selStEle'  =>  $selStEle,
            'selDyEle'  =>  $selDyEle,
        ]);
    }

    public function saveReportTemplate(Request $request){
        //dd($request->all());
        $checkValidation    =   Validator::make($request->all(),[
            'temp_name'=>'required|unique:report_templates,name',
            'temp_type'=>'required',
        ]);
        if (!$checkValidation->passes()) {
            return response()->json([
                'status'    =>  'error',
                'errors'    =>  $checkValidation->errors()->all()
            ]);
        }
        DB::beginTransaction();
        try{
            $newTemplate    =   new ReportTemplate;
            $newTemplate->name  =   $request->temp_name;
            $newTemplate->type  =   $request->temp_type;
            $newTemplate->save();
            foreach ($request->temp_stat as $k=>$val){
                $newTemplateEle = new ReportTemplateElement;
                $newTemplateEle->rep_tem_id     =   $newTemplate->id;
                $newTemplateEle->static_field   =   $val;
                $newTemplateEle->save();
            }
            foreach ($request->temp_dyna as $k=>$val){
                if (DynamicField::findOrfail($val)){
                    $newTemplateEle = new ReportTemplateElement;
                    $newTemplateEle->rep_tem_id     =   $newTemplate->id;
                    $newTemplateEle->dy_field_id    =   $val;
                    $newTemplateEle->save();
                }
            }
            DB::commit();
            $allTemplates   =   ReportTemplate::where('status','active')->orderBy('type','ASC')->get();
            return response()->json([
               'status' =>  'success',
               'allTemplates'  =>  $allTemplates
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' =>  'error'
            ]);
        }
    }

    /*public function getReportDetailSection(Request $request){
        $myDate =   $request->myDate;
        $mySection =   $request->mySection;
        $datasetsBar        =  [];
        //student attendance
        $allSections =   DB::table('sections as sec')
            ->join('classes as cls','cls.id','=','sec.classid')
            ->where([
                ['cls.status','=','active'],
                ['sec.status','=','active'],
                ['cls.deleted_at','=',null],
                ['sec.deleted_at','=',null],
                ['sec.id','=',$mySection],
            ])
            ->select('sec.id as secId','sec.name as secName','cls.name as clsName')
            ->orderBy('sec.name','ASC')
            ->get();
        $allStudentAttendanceStatus =   AttendanceStatus::where([
            ['type','=','student'],
            ['status','=','active'],
            ['status_name','<>','Holiday'],
        ])
            ->select('id','status_name','status_code','status_color')
            ->get();
        $myLabel  =  [];
        $myDataDynamic   =   [];
        foreach ($allStudentAttendanceStatus as $k=>$mySta){
            $myDataDynamic[$k]  =   [];
        }
        foreach ($allSections as $key=>$mySec){
            array_push($myLabel,$mySec->secName."( ".$mySec->clsName." )");
            foreach ($allStudentAttendanceStatus as $k=>$mySta){
                $myCount    =   DB::table('sections as sec')
                    ->join('admitted_students as std','sec.id','=','std.section_id')
                    ->join('student_attendances as att','std.id','=','att.student_id')
                    ->where([
                        ['sec.id','=',$mySec->secId],
                        ['att.attendance_status_id','=',$mySta->id],
                        ['sec.deleted_at','=',null],
                        ['std.deleted_at','=',null],
                        ['sec.status','=',"active"],
                        ['std.status','=',"active"],
                        ['att.attendance_date','=',$myDate],
                    ])
                    ->count();
                array_push($myDataDynamic[$k],$myCount);
            }
        }
        $labelsBar  =  $myLabel;
        foreach ($allStudentAttendanceStatus as $k=>$mySta){
            array_push($datasetsBar,
                collect(
                    [
                        'label'            =>  $mySta->status_name,
                        'backgroundColor'  =>  $mySta->status_color,
                        'data'             =>  $myDataDynamic[$k]
                    ])
            );
        }
        //
        return response()->json([
            'status'   =>  'success',
            'labelsBar'=>$labelsBar,
            'datasetsBar'=>$datasetsBar,
            'myDate'=>$myDate,
        ]);
    }*/

    public function getReportDetail(Request $request){
        $reportType         =  $request->repType;
        $labelsBar          =  [];
        $labelsDoughnut     =  [];
        $labelsPie          =  [];
        $datasetsBar        =  [];
        $datasetsDoughnut   =  [];
        $datasetsPie        =  [];
        if ($reportType=="academic"){
            //
            $labelsPie  =  ['Student','Teacher','Staff','Parent'];
            $tempPie  =  collect(
                [
                    'backgroundColor'  =>  [$this->random_color(), $this->random_color(), $this->random_color(), $this->random_color()],
                    'data'             =>  [
                        AdmittedStudent::all()->count(),
                        Teacher::all()->count(),
                        DynamicFieldUser::where('user_type','staff')->count(),
                        ParentGuardian::where('status','active')->count(),
                    ]
                ]
            );

            array_push($datasetsPie,$tempPie);
            //
            //
            $labelsDoughnut  =  ['Department','Course','Specialization','Class','Section','Subject'];
            $tempDoughnut  =  collect(
                [
                    'backgroundColor'  =>  [$this->random_color(), $this->random_color(), $this->random_color(), $this->random_color(), $this->random_color(),$this->random_color()],
                    'data'             =>  [
                        Department::all()->count(),
                        AcademicCourse::all()->count(),
                        AcademicSpecialization::all()->count(),
                        Clas::all()->count(),
                        Section::all()->count(),
                        Subject::all()->count()
                    ]
                ]
            );

            array_push($datasetsDoughnut,$tempDoughnut);

            //

            //
            $allClasses  =  Clas::where('status','active')->orderBy('name','ASC')->select('name','id')->get();
            $myLabel  =  [];
            $myData   =  [];
            foreach ($allClasses as $key=>$myCls){
                array_push($myLabel,$myCls->name);
                $singleData  =  AcademicLinkSubjectClass::where('class_id',$myCls->id)->count();
                array_push($myData,$singleData);
            }
            //dd($myLabel,$myData);

            $labelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Subject',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBar,$te);
            //

            //
            $allSpecialization  =  AcademicSpecialization::where('status','active')->orderBy('name','ASC')->select('name','id')->get();
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarSpecialization  =  [];
            foreach ($allSpecialization as $key=>$mySpe){
                array_push($myLabel,$mySpe->name);
                $singleData  =  Subject::where([
                    ['type','specialization'],
                    ['type_id',$mySpe->id],
                ])->count();
                array_push($myData,$singleData);
            }
            $specializationLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Subject',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarSpecialization,$te);
            //

            //
            $allDepartment  =  Department::where('status','active')->orderBy('name','ASC')->select('name','id')->get();
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarDepartment  =  [];
            foreach ($allDepartment as $key=>$myDept){
                array_push($myLabel,$myDept->name);
                $totData  = 0;
                $specializationDepartment  =  AcademicSpecialization::where('dept_id',$myDept->id)->select('id')->get();
                foreach ($specializationDepartment as $key=>$mySpe){
                    $tempData  =  Subject::where([
                        ['type','specialization'],
                        ['type_id',$mySpe->id],
                    ])->count();
                    $totData+=$tempData;
                }

                $singleData  =  Subject::where([
                    ['type','department'],
                    ['type_id',$myDept->id],
                ])->count();
                $totData+=$singleData;

                array_push($myData,$totData);
            }
            $departmentLabelsBar  =  $myLabel;

            $te  =  collect(
                [
                    'label'            =>  'Subject',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarDepartment,$te);
            //

            //
            //$allDep  =  Department::where('status','active')->orderBy('name','ASC')->select('name','id')->get();
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarDeptCourse  =  [];
            foreach ($allDepartment as $key=>$myDept){
                array_push($myLabel,$myDept->name);
                $singleData  =  AcademicCourse::where([
                    ['dept_id',$myDept->id],
                ])->count();
                array_push($myData,$singleData);
            }
            $deptCourseLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Course',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarDeptCourse,$te);
            //

            //
            $allCourse  =  AcademicCourse::where('status','active')->orderBy('name','ASC')->select('name','id')->get();
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarCourseSpecial  =  [];
            foreach ($allCourse as $key=>$myCourse){
                array_push($myLabel,$myCourse->name);
                $singleData  =  AcademicSpecialization::where([
                    ['course_id',$myCourse->id],
                ])->count();
                array_push($myData,$singleData);
            }
            $courseSpecialLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Specialization',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarCourseSpecial,$te);
            //

            //
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarDeptSpecial  =  [];
            foreach ($allDepartment as $key=>$myDept){
                array_push($myLabel,$myDept->name);
                $singleData  =  AcademicSpecialization::where([
                    ['dept_id',$myDept->id],
                ])->count();
                array_push($myData,$singleData);
            }
            $deptSpecialLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Specialization',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarDeptSpecial,$te);
            //

            //
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarClsCourse  =  [];
            foreach ($allCourse as $key=>$myCourse){
                array_push($myLabel,$myCourse->name);
                $singleData  =  Clas::where([
                    ['type_id',$myCourse->id],
                    ['type','course'],
                ])->count();
                array_push($myData,$singleData);
            }
            $clsCourseLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Class',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarClsCourse,$te);

            //

            //
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarClsSpecial  =  [];
            foreach ($allSpecialization as $key=>$mySpecial){
                array_push($myLabel,$mySpecial->name);
                $singleData  =  Clas::where([
                    ['type_id',$mySpecial->id],
                    ['type','specialization'],
                ])->count();
                array_push($myData,$singleData);
            }
            $clsSpecialLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Class',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarClsSpecial,$te);
            //

            //
            $allSection  =  DB::table('sections as sec')
                            ->join('classes as cls','cls.id','=','sec.classid')
                            ->where([
                                ['cls.deleted_at','=',null],
                                ['sec.deleted_at','=',null],
                                ['cls.status','=','active'],
                                ['sec.status','=','active'],
                            ])
                            ->select('sec.id as secId','sec.name as secName','cls.name as clsName')
                            ->orderBy('sec.name','ASC')
                            ->get();

            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarSecStudent  =  [];
            foreach ($allSection as $key=>$mySec){
                array_push($myLabel,$mySec->secName."( ". $mySec->clsName ." )");
                $singleData  =  AdmittedStudent::where([
                    ['section_id',$mySec->secId],
                ])->count();
                array_push($myData,$singleData);
            }
            $secStudentLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Student',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarSecStudent,$te);
            //

            //
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarSpeStudent  =  [];
            foreach ($allSpecialization as $key=>$mySpe){
                array_push($myLabel,$mySpe->name);
                $totData  =  0;
                $allSpeCls  =  Clas::where([
                    ['type','=','specialization'],
                    ['type_id','=',$mySpe->id],
                ])->get(['id']);
                foreach ($allSpeCls as $myCls){
                    $allClsSections  =  Section::where('classid',$myCls->id)->get();
                    foreach ($allClsSections as $mySec){
                        $singleData  =  AdmittedStudent::where([
                            ['section_id',$mySec->secId],
                        ])->count();
                        $totData+=$singleData;
                    }
                }
                array_push($myData,$totData);
            }
            $speStudentLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Student',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarSpeStudent,$te);
            //

            //
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarCrsStudent  =  [];
            foreach ($allCourse as $k=>$myCrs){
                array_push($myLabel,$myCrs->name);
                $totData  =  0;
                //course-specialization
                $allCrsSpecial  =  AcademicSpecialization::where('course_id',$myCrs->id)->get(['id']);
                foreach ($allCrsSpecial as $key=>$mySpe){
                    $allSpeCls  =  Clas::where([
                        ['type','=','specialization'],
                        ['type_id','=',$mySpe->id],
                    ])->get(['id']);
                    foreach ($allSpeCls as $myCls){
                        $allClsSections  =  Section::where('classid',$myCls->id)->get();
                        foreach ($allClsSections as $mySec){
                            $singleData  =  AdmittedStudent::where([
                                ['section_id',$mySec->secId],
                            ])->count();
                            $totData+=$singleData;
                        }
                    }
                }
                //direct course
                $allCrsCls  =  Clas::where([
                    ['type','=','course'],
                    ['type_id','=',$myCrs->id],
                ])->get(['id']);
                foreach ($allCrsCls as $myCls){
                    $allClsSections  =  Section::where('classid',$myCls->id)->get();
                    foreach ($allClsSections as $mySec){
                        $singleData  =  AdmittedStudent::where([
                            ['section_id',$mySec->secId],
                        ])->count();
                        $totData+=$singleData;
                    }
                }

                array_push($myData,$totData);
            }
            $crsStudentLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Student',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarCrsStudent,$te);
            //

            //
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarDeptStudent  =  [];
            foreach ($allDepartment as $key=>$myDept){
                array_push($myLabel,$myDept->name);
                $totData  =  0;
                //dept-special
                $allDeptSpecial  =  AcademicSpecialization::where('dept_id',$myDept->id)->get(['id']);
                foreach ($allDeptSpecial as $k=>$mySpe){
                    $allSpeCls  =  Clas::where([
                        ['type','=','specialization'],
                        ['type_id','=',$mySpe->id],
                    ])->get(['id']);
                    foreach ($allSpeCls as $myCls){
                        $allClsSections  =  Section::where('classid',$myCls->id)->get();
                        foreach ($allClsSections as $mySec){
                            $singleData  =  AdmittedStudent::where([
                                ['section_id',$mySec->secId],
                            ])->count();
                            $totData+=$singleData;
                        }
                    }
                }
                //dept-course-specialization
                $allDeptCourse  =  AcademicCourse::where('dept_id',$myDept->id)->get(['id']);
                foreach ($allDeptCourse as $k=>$myCrs){
                    $allDeptSpecial  =  AcademicSpecialization::where('course_id',$myCrs->id)->get(['id']);
                    foreach ($allDeptSpecial as $key=>$mySpe){
                        $allSpeCls  =  Clas::where([
                            ['type','=','specialization'],
                            ['type_id','=',$mySpe->id],
                        ])->get(['id']);
                        foreach ($allSpeCls as $myCls){
                            $allClsSections  =  Section::where('classid',$myCls->id)->get();
                            foreach ($allClsSections as $mySec){
                                $singleData  =  AdmittedStudent::where([
                                    ['section_id',$mySec->secId],
                                ])->count();
                                $totData+=$singleData;
                            }
                        }
                    }
                }
                array_push($myData,$totData);
            }
            $deptStudentLabelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Student',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );

            array_push($datasetsBarDeptStudent,$te);
            //


            return response()->json([
                'status'           =>  'success',
                'deptStudentLabelsBar'=>$deptStudentLabelsBar,
                'datasetsBarDeptStudent'=>$datasetsBarDeptStudent,
                'crsStudentLabelsBar'=>$crsStudentLabelsBar,
                'datasetsBarCrsStudent'=>$datasetsBarCrsStudent,
                'speStudentLabelsBar'=>$speStudentLabelsBar,
                'datasetsBarSpeStudent'=>$datasetsBarSpeStudent,

                'labelsBar'        =>  $labelsBar,
                'labelsDoughnut'   =>  $labelsDoughnut,
                'labelsPie'        =>  $labelsPie,
                'datasetsBar'      =>  $datasetsBar,
                'datasetsDoughnut' =>  $datasetsDoughnut,
                'datasetsPie'      =>  $datasetsPie,
                'specializationLabelsBar'   =>  $specializationLabelsBar,
                'datasetsBarSpecialization' =>  $datasetsBarSpecialization,
                'departmentLabelsBar'=>$departmentLabelsBar,
                'datasetsBarDepartment'=>$datasetsBarDepartment,
                'deptCourseLabelsBar'=>$deptCourseLabelsBar,
                'datasetsBarDeptCourse'=>$datasetsBarDeptCourse,
                'courseSpecialLabelsBar'=>$courseSpecialLabelsBar,
                'datasetsBarCourseSpecial'=>$datasetsBarCourseSpecial,
                'deptSpecialLabelsBar'=>$deptSpecialLabelsBar,
                'datasetsBarDeptSpecial'=>$datasetsBarDeptSpecial,
                'clsCourseLabelsBar'=>$clsCourseLabelsBar,
                'datasetsBarClsCourse'=>$datasetsBarClsCourse,
                'clsSpecialLabelsBar'=>$clsSpecialLabelsBar,
                'datasetsBarClsSpecial'=>$datasetsBarClsSpecial,
                'secStudentLabelsBar'=>$secStudentLabelsBar,
                'datasetsBarSecStudent'=>$datasetsBarSecStudent,
            ]);
        }
        elseif ($reportType=="health"){
            $labelsDoughnut  =  ['Department','Course','Specialization','Class','Section'];
            $tempDoughnut  =  collect(
                [
                    'backgroundColor'  =>  [$this->random_color(), $this->random_color(), $this->random_color(), $this->random_color(), $this->random_color()],
                    'data'             =>  [
                        Department::all()->count(),
                        AcademicCourse::all()->count(),
                        AcademicSpecialization::all()->count(),
                        Clas::all()->count(),
                        Section::all()->count(),
                    ]
                ]
            );
            array_push($datasetsDoughnut,$tempDoughnut);
            return response()->json([
                'status'           =>  'success',
                'labelsBar'        =>  $labelsBar,
                'labelsDoughnut'   =>  $labelsDoughnut,
                'labelsPie'        =>  $labelsPie,
                'datasetsBar'      =>  $datasetsBar,
                'datasetsDoughnut' =>  $datasetsDoughnut,
                'datasetsPie'      =>  $datasetsPie,
            ]);
        }
        elseif ($reportType=="fees"){
            // fees vs invoice && fees vs amount
            $allFees  =  FinanceFee::where('status','active')->orderBy('fees_name','ASC')->select('fees_name','id')->get();
            $myLabel  =  [];
            $myData   =  [];
            $myDataFull      =  [];
            $myDataPartial   =  [];
            $myDataNot       =  [];
            $myDataTotal       =  [];
            $myDataReceived       =  [];
            $myDataPending       =  [];
            $datasetsBarAmount        =  [];

            foreach ($allFees as $key=>$myFee){
                array_push($myLabel,$myFee->fees_name);
                $singleData  =  FinanceInvoice::where('fees_id',$myFee->id)->count();
                array_push($myData,$singleData);

                $allInvoices    =   FinanceInvoice::where([
                    'fees_id'   =>  $myFee->id,
                    'status'    =>  'active',
                ])->get();

                $grandInvoiceAmount         = 0;
                $grandInvoiceAmountReceived = 0;

                $fullPaid    =  0;
                $partialPaid =  0;
                $notPaid     =  0;

                foreach ($allInvoices as $singIn){
                    $invoice_tot         =   MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
                    $invoice_tot_paid    =   MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));

                    $grandInvoiceAmount =   $grandInvoiceAmount +   $invoice_tot;
                    $grandInvoiceAmountReceived=$grandInvoiceAmountReceived+$invoice_tot_paid;

                    if ($invoice_tot==$invoice_tot_paid){
                        $fullPaid++;
                    }
                    elseif (($invoice_tot>$invoice_tot_paid)&&($invoice_tot_paid<>0)){
                        $partialPaid++;
                    }
                    else{
                        $notPaid++;
                    }

                }
                array_push($myDataFull,$fullPaid);
                array_push($myDataPartial,$partialPaid);
                array_push($myDataNot,$notPaid);
                array_push($myDataTotal,$grandInvoiceAmount);
                array_push($myDataReceived,$grandInvoiceAmountReceived);
                array_push($myDataPending,$grandInvoiceAmount-$grandInvoiceAmountReceived);
            }
            //dd($myLabel,$myData);

            $labelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Invoice(s)',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            $teFull  =  collect(
                [
                    'label'            =>  'Full',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataFull
                ]
            );
            $tePartial  =  collect(
                [
                    'label'            =>  'Partial',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataPartial
                ]
            );
            $teNot  =  collect(
                [
                    'label'            =>  'Not Paid',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataNot
                ]
            );
            $teTotal =  collect(
                [
                    'label'            =>  'Total',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataTotal,
                    'tot'              =>  array_sum($myDataTotal)
                ]
            );
            $teRecieved  =  collect(
                [
                    'label'            =>  'Received',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataReceived,
                    'tot'              =>  array_sum($myDataReceived)
                ]
            );
            $tePending  =  collect(
                [
                    'label'            =>  'Pending',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataPending,
                    'tot'              =>  array_sum($myDataPending)
                ]
            );
            array_push($datasetsBar,$te);
            array_push($datasetsBar,$teFull);
            array_push($datasetsBar,$tePartial);
            array_push($datasetsBar,$teNot);
            array_push($datasetsBarAmount,$teTotal);
            array_push($datasetsBarAmount,$teRecieved);
            array_push($datasetsBarAmount,$tePending);
            //

            //account vs amount
            $allAccount  =  FinanceAccount::where('status','active')->orderBy('account_name','ASC')->select('account_name','id')->get();
            $myLabel  =  [];
            $myDataTotal   =  [];
            $myDataPending      =  [];
            $datasetsBarAccountAmount        =  [];

            foreach ($allAccount as $key=>$myAcc){
                array_push($myLabel,$myAcc->account_name);
                $grandInvoiceAmount         = 0;
                $grandInvoiceAmountReceived = 0;
                $allFees  =  FinanceFee::where([
                    ['status','active'],
                    ['account_id',$myAcc->id],
                ])->orderBy('fees_name','ASC')->select('fees_name','id')->get();
                foreach ($allFees as $k=>$myFee){
                    $singleData  =  FinanceInvoice::where('fees_id',$myFee->id)->count();
                    array_push($myData,$singleData);

                    $allInvoices    =   FinanceInvoice::where([
                        'fees_id'   =>  $myFee->id,
                        'status'    =>  'active',
                    ])->get();

                    foreach ($allInvoices as $singIn){
                        $invoice_tot         =   MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
                        $invoice_tot_paid    =   MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));

                        $grandInvoiceAmount =   $grandInvoiceAmount +   $invoice_tot;
                        $grandInvoiceAmountReceived=$grandInvoiceAmountReceived+$invoice_tot_paid;
                    }
                }
                array_push($myDataTotal,$grandInvoiceAmountReceived);
                array_push($myDataPending,$grandInvoiceAmount-$grandInvoiceAmountReceived);
            }
            $labelsBarAccountAmt  =  $myLabel;
            $teBalance  =  collect(
                [
                    'label'            =>  'Amount',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataTotal
                ]
            );
            $tePending  =  collect(
                [
                    'label'            =>  'Pending',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataPending
                ]
            );
            array_push($datasetsBarAccountAmount,$teBalance);
            array_push($datasetsBarAccountAmount,$tePending);
            //

            //fees_type vs amount
            $allFeesType  =  FinanceFeesType::where('status','active')->orderBy('fees_type','ASC')->select('fees_type','id')->get();
            $myLabel  =  [];
            $myDataFTTotal   =  [];
            $myDataFTPending      =  [];
            $myDataFTReceived      =  [];
            $datasetsBarFeesTypeAmount        =  [];

            $myLabelFeesType  =  [];
            $myDataFTFees      =  [];
            $datasetsBarFeesTypeFees  =  [];

            foreach ($allFeesType as $key=>$myFeeType){
                array_push($myLabel,$myFeeType->fees_type);
                $grandInvoiceAmount         = 0;
                $grandInvoiceAmountReceived = 0;
                $allFees  =  FinanceFee::where([
                    ['status','active'],
                    ['fees_type',$myFeeType->id],
                ])->orderBy('fees_name','ASC')->select('fees_name','id')->get();
                foreach ($allFees as $k=>$myFee){
                    $singleData  =  FinanceInvoice::where('fees_id',$myFee->id)->count();
                    array_push($myData,$singleData);

                    $allInvoices    =   FinanceInvoice::where([
                        'fees_id'   =>  $myFee->id,
                        'status'    =>  'active',
                    ])->get();

                    foreach ($allInvoices as $singIn){
                        $invoice_tot         =   MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
                        $invoice_tot_paid    =   MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));

                        $grandInvoiceAmount =   $grandInvoiceAmount +   $invoice_tot;
                        $grandInvoiceAmountReceived=$grandInvoiceAmountReceived+$invoice_tot_paid;
                    }
                }
                array_push($myDataFTTotal,$grandInvoiceAmount);
                array_push($myDataFTReceived,$grandInvoiceAmountReceived);
                array_push($myDataFTPending,$grandInvoiceAmount-$grandInvoiceAmountReceived);

                array_push($myDataFTFees,FinanceFee::where([
                    ['status','active'],
                    ['fees_type',$myFeeType->id]])->count());
            }
            $labelsBarFTAmt  =  $myLabel;
            $teTot  =  collect(
                [
                    'label'            =>  'Amount',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataFTTotal
                ]
            );
            $tePending  =  collect(
                [
                    'label'            =>  'Pending',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataFTPending
                ]
            );
            $teRec  =  collect(
                [
                    'label'            =>  'Received',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataFTReceived
                ]
            );
            array_push($datasetsBarFeesTypeAmount,$teTot);
            array_push($datasetsBarFeesTypeAmount,$teRec);
            array_push($datasetsBarFeesTypeAmount,$tePending);

            $teFeesTypeFeesCount  =  collect(
                [
                    'label'            =>  'Fees',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataFTFees
                ]
            );
            array_push($datasetsBarFeesTypeFees,$teFeesTypeFeesCount);
            //

            return response()->json([
                'status'   =>  'success',
                'labelsBarAccountAmt'=>$labelsBarAccountAmt,
                'datasetsBarAccountAmount'=>$datasetsBarAccountAmount,
                'labelsBarFTAmt'=>$labelsBarFTAmt,
                'datasetsBarFeesTypeAmount'=>$datasetsBarFeesTypeAmount,
                'datasetsBarFeesTypeFees'=>$datasetsBarFeesTypeFees,

                'labelsBar'        =>  $labelsBar,
                'datasetsBar'      =>  $datasetsBar,
                'datasetsBarAmount'=>$datasetsBarAmount,
            ]);
        }
        elseif ($reportType=="pre-admission"){
            $labelsDoughnut  =  ['Pending','Accepted','Admission Offered','Enroll'];
            $tempDoughnut  =  collect(
                [
                    'backgroundColor'  =>  [$this->random_color(), $this->random_color(), $this->random_color(), $this->random_color()],
                    'data'             =>  [
                        PreAdmissionSubmission::where('status','Pending')->count(),
                        PreAdmissionSubmission::where('status','Accepted')->count(),
                        PreAdmissionSubmission::where('status','Admission Offered')->count(),
                        PreAdmissionSubmission::where('status','Enrol')->count(),
                    ]
                ]
            );
            array_push($datasetsDoughnut,$tempDoughnut);
            return response()->json([
                'status'           =>  'success',
                'labelsBar'        =>  $labelsBar,
                'labelsDoughnut'   =>  $labelsDoughnut,
                'labelsPie'        =>  $labelsPie,
                'datasetsBar'      =>  $datasetsBar,
                'datasetsDoughnut' =>  $datasetsDoughnut,
                'datasetsPie'      =>  $datasetsPie,
            ]);
        }
        elseif ($reportType=="assessment"){
            $assessmentCategoryCount  =  Category::where('status','active')->count();
            $assessmentCount  =  Assessment::where('status','active')->count();
            $gradePeriodCount  =  GradePeriod::where('status','active')->count();

            //category vs assessment
            $allAssCat  =  Category::where('status','active')->orderBy('name','ASC')->select('name','id')->get();
            $myLabel  =  [];
            $myData   =  [];
            foreach ($allAssCat as $key=>$myCat){
                array_push($myLabel,$myCat->name);
                $singleData  =  Assessment::where('assessment_category_id',$myCat->id)->count();
                array_push($myData,$singleData);
            }
            $labelsBar  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Assessment',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBar,$te);
            //

            //grade period vs assessment
            $allPeriod  =  GradePeriod::where('status','active')->orderBy('name','ASC')->select('name','id')->get();
            $myLabel  =  [];
            $myData   =  [];
            $datasetsBarPerAss  =   [];
            foreach ($allPeriod as $key=>$myPer){
                array_push($myLabel,$myPer->name);
                $singleData  =  Assessment::where('grade_period_id',$myPer->id)->count();
                array_push($myData,$singleData);
            }
            $labelsBarPerAss  =  $myLabel;
            $te  =  collect(
                [
                    'label'            =>  'Assessment',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            array_push($datasetsBarPerAss,$te);
            //

            return response()->json([
                'status'   =>  'success',
                'labelsBarPerAss'=>$labelsBarPerAss,
                'datasetsBarPerAss'=>$datasetsBarPerAss,
                'assessmentCategoryCount'=>$assessmentCategoryCount,
                'assessmentCount'=>$assessmentCount,
                'gradePeriodCount'=>$gradePeriodCount,
                'labelsBar'        =>  $labelsBar,
                'datasetsBar'      =>  $datasetsBar,
            ]);
        }
        elseif ($reportType=="hostel"){
            $hostelCount  =  Hostel::where('status','active')->count();
            $hostelSeatCount =   DB::table('hostels as h')
                                ->join('hostel_floors as hf','h.id','=','hf.hostel_id')
                                ->join('hostel_rooms as hr','hf.id','=','hr.hostel_floor_id')
                                ->where([
                                    ['h.deleted_at',null],
                                    //['hf.deleted_at',null],
                                    ['hr.deleted_at',null],
                                    ['h.status','active'],
                                    ['hf.status','active'],
                                    ['hr.status','active'],
                                ])
                                ->sum('hr.no_of_beds');
            $hostelSeatCountAllotted    =   0;

            $allHostels =   Hostel::where('status','active')->get(['id','hostel_name','type']);
            $myLabel  =  [];
            $myData   =  [];
            $myDataAllo   =  [];
            $myDataAva   =  [];
            foreach ($allHostels as $key=>$myHos){
                array_push($myLabel,$myHos->hostel_name."( ". $myHos->type ." )");
                $singleData =   DB::table('hostels as h')
                    ->join('hostel_floors as hf','h.id','=','hf.hostel_id')
                    ->join('hostel_rooms as hr','hf.id','=','hr.hostel_floor_id')
                    ->where([
                        ['h.id',$myHos->id],
                        ['h.deleted_at',null],
                        //['hf.deleted_at',null],
                        ['hr.deleted_at',null],
                        ['h.status','active'],
                        ['hf.status','active'],
                        ['hr.status','active'],
                    ])
                    ->sum('hr.no_of_beds');
                array_push($myData,$singleData);

                //allocated
                $singleDataAllocated =   DB::table('hostels as h')
                    ->join('hostel_floors as hf','h.id','=','hf.hostel_id')
                    ->join('hostel_rooms as hr','hf.id','=','hr.hostel_floor_id')
                    ->join('hostel_room_allocations as hra','hr.id','=','hra.hostel_room_id')
                    ->where([
                        ['h.id',$myHos->id],
                        ['h.deleted_at',null],
                        //['hf.deleted_at',null],
                        ['hr.deleted_at',null],
                        ['hra.deleted_at',null],
                        ['h.status','active'],
                        ['hf.status','active'],
                        ['hr.status','active'],
                        ['hra.status','active'],
                        ['hra.vacated_on',null],
                    ])
                    ->count();
                $hostelSeatCountAllotted    +=  $singleDataAllocated;
                array_push($myDataAllo,$singleDataAllocated);
                array_push($myDataAva,$singleData-$singleDataAllocated);
            }
            $labelsBar  =  $myLabel;
            $teTotal  =  collect(
                [
                    'label'            =>  'Total Seats',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myData
                ]
            );
            $teAllocated  =  collect(
                [
                    'label'            =>  'Allocated Seats',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataAllo
                ]
            );
            $teAvailable  =  collect(
                [
                    'label'            =>  'Available Seats',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataAva
                ]
            );
            array_push($datasetsBar,$teTotal);
            array_push($datasetsBar,$teAllocated);
            array_push($datasetsBar,$teAvailable);

            return response()->json([
                'status'   =>  'success',
                'labelsBar'=>$labelsBar,
                'datasetsBar'=>$datasetsBar,
                'hostelCount'=>$hostelCount,
                'hostelSeatCount'=>$hostelSeatCount,
                'hostelSeatCountAllotted'=>$hostelSeatCountAllotted,
                'hostelSeatCountAvailable'=>$hostelSeatCount-$hostelSeatCountAllotted,
            ]);
        }
        elseif ($reportType=="lms"){
            $allSubjects =   Subject::where('status','active')->orderBy('name','ASC')->get(['id','name']);
            $myLabel  =  [];
            $myDataCat   =  [];
            $myDataQn   =  [];
            $myDataQuiz   =  [];
            $myDataAssign   =  [];
            $myDataWork   =  [];
            foreach ($allSubjects as $key=>$mySub){
                array_push($myLabel,$mySub->name);
                $singleDataCat =   LMSQuestionBankCategory::where([
                    ['subject_id','=',$mySub->id],
                    ['status','=','active'],
                ])
                ->count();
                array_push($myDataCat,$singleDataCat);
                //qn
                $singleDataQn =   DB::table('l_m_s_question_bank_questions as qn')
                    ->join('l_m_s_question_bank_categories as cat','cat.id','=','qn.qbCategory_id')
                    ->where([
                        ['cat.subject_id',$mySub->id],
                        ['qn.deleted_at',null],
                        ['cat.deleted_at',null],
                        ['qn.status','active'],
                        ['cat.status','active'],
                    ])
                    ->count();
                array_push($myDataQn,$singleDataQn);
                //quiz
                $singleDataQuiz =   LMSQuiz::where([
                    ['subject_id','=',$mySub->id],
                    //['status','=','active'],
                ])
                    ->count();
                array_push($myDataQuiz,$singleDataQuiz);
                //workshop
                $singleDataWork =   LMSWorkshop::where([
                    ['subject_id','=',$mySub->id],
                    //['status','=','active'],
                ])
                    ->count();
                array_push($myDataWork,$singleDataWork);
                //Assignment
                $singleDataAssign =   LMSAssignment::where([
                    ['subject_id','=',$mySub->id],
                    //['status','=','active'],
                ])
                    ->count();
                array_push($myDataAssign,$singleDataAssign);
            }
            $labelsBar  =  $myLabel;
            $teCat  =  collect(
                [
                    'label'            =>  'Category',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataCat,
                    'tot'              =>  array_sum($myDataCat)
                ]
            );
            $teQn  =  collect(
                [
                    'label'            =>  'Question',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataQn,
                    'tot'              =>  array_sum($myDataQn)
                ]
            );
            $teQuiz  =  collect(
                [
                    'label'            =>  'Quiz',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataQuiz,
                    'tot'              =>  array_sum($myDataQuiz)
                ]
            );
            $teAssign  =  collect(
                [
                    'label'            =>  'Assignment',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataAssign,
                    'tot'              =>  array_sum($myDataAssign)
                ]
            );
            $teWork  =  collect(
                [
                    'label'            =>  'Workshop',
                    'backgroundColor'  =>  $this->random_color(),
                    'data'             =>  $myDataWork,
                    'tot'              =>  array_sum($myDataWork)
                ]
            );
            array_push($datasetsBar,$teCat);
            array_push($datasetsBar,$teQn);
            array_push($datasetsBar,$teQuiz);
            array_push($datasetsBar,$teAssign);
            array_push($datasetsBar,$teWork);

            return response()->json([
                'status'   =>  'success',
                'labelsBar'=>$labelsBar,
                'datasetsBar'=>$datasetsBar,
            ]);
        }
        elseif ($reportType=="attendance"){
            $myDate =   $request->myDate;
            //student attendance
            if ($request->mySection<>""){
                $mySection =   $request->mySection;
                $allSections =   DB::table('sections as sec')
                    ->join('classes as cls','cls.id','=','sec.classid')
                    ->where([
                        ['cls.status','=','active'],
                        ['sec.status','=','active'],
                        ['cls.deleted_at','=',null],
                        ['sec.deleted_at','=',null],
                        ['sec.deleted_at','=',null],
                        ['sec.id','=',$mySection],
                    ])
                    ->select('sec.id as secId','sec.name as secName','cls.name as clsName')
                    ->orderBy('sec.name','ASC')
                    ->get();
            }
            else {
                $allSections = DB::table('sections as sec')
                    ->join('classes as cls', 'cls.id', '=', 'sec.classid')
                    ->where([
                        ['cls.status', '=', 'active'],
                        ['sec.status', '=', 'active'],
                        ['cls.deleted_at', '=', null],
                        ['sec.deleted_at', '=', null],
                        ['sec.deleted_at', '=', null],
                    ])
                    ->select('sec.id as secId', 'sec.code as secName', 'cls.name as clsName')
                    ->orderBy('sec.name', 'ASC')
                    ->get();
                //dd($allSections);
            }
            $allStudentAttendanceStatus =   AttendanceStatus::where([
                ['type','=','student'],
                ['status','=','active'],
                ['status_name','<>','Holiday'],
            ])
                ->select('id','status_name','status_code','status_color')
                ->get();
            $myLabel  =  [];
            $myDataDynamic   =   [];
            foreach ($allStudentAttendanceStatus as $k=>$mySta){
                $myDataDynamic[$k]  =   [];
            }
            foreach ($allSections as $key=>$mySec){
                array_push($myLabel,$mySec->secName."( ".$mySec->clsName." )");
                foreach ($allStudentAttendanceStatus as $k=>$mySta){
                    $myCount    =   DB::table('sections as sec')
                        ->join('admitted_students as std','sec.id','=','std.section_id')
                        ->join('student_attendances as att','std.id','=','att.student_id')
                        ->where([
                            ['sec.id','=',$mySec->secId],
                            ['att.attendance_status_id','=',$mySta->id],
                            ['sec.deleted_at','=',null],
                            ['std.deleted_at','=',null],
                            ['sec.status','=',"active"],
                            ['std.status','=',"active"],
                            ['att.attendance_date','=',$myDate],
                        ])
                        ->count();
                    array_push($myDataDynamic[$k],$myCount);
                }
            }
            $labelsBar  =  $myLabel;
            foreach ($allStudentAttendanceStatus as $k=>$mySta){
                array_push($datasetsBar,
                    collect(
                        [
                            'label'            =>  $mySta->status_name,
                            'backgroundColor'  =>  $mySta->status_color,
                            'data'             =>  $myDataDynamic[$k],
                            'tot'              =>  array_sum($myDataDynamic[$k])
                        ])
                );
            }
            if ($request->mySection<>""){
                $allSections = DB::table('sections as sec')
                    ->join('classes as cls', 'cls.id', '=', 'sec.classid')
                    ->where([
                        ['cls.status', '=', 'active'],
                        ['sec.status', '=', 'active'],
                        ['cls.deleted_at', '=', null],
                        ['sec.deleted_at', '=', null],
                        ['sec.deleted_at', '=', null],
                    ])
                    ->select('sec.id as secId', 'sec.name as secName', 'cls.name as clsName')
                    ->orderBy('sec.name', 'ASC')
                    ->get();
            }
            //

            //teacher attendance
            $allTeacherAttendanceStatus =   AttendanceStatus::where([
                ['type','=','teacher'],
                ['status','=','active'],
                ['status_name','<>','teac Holiday'],
            ])
                ->select('id','status_name','status_code','status_color')
                ->get();
            $myLabel  =  [];
            $myDataDynamicTea   =   [];
            $datasetsBarTea =   [];
            foreach ($allTeacherAttendanceStatus as $k=>$mySta){
                $myCount    =   DB::table('teachers as tec')
                    ->join('teacher_attendances as att','tec.id','=','att.teacher_id')
                    ->where([
                        ['att.attendance_status_id','=',$mySta->id],
                        ['tec.deleted_at','=',null],
                        ['tec.status','=',"active"],
                        ['att.attendance_date','=',$myDate],
                    ])
                    ->count();
                $myDataDynamicTea[$k]  =   [];
                array_push($myDataDynamicTea[$k],$myCount);
            }
            $labelsBarTeacher  =  $myLabel;
            foreach ($allTeacherAttendanceStatus as $k=>$mySta){
                array_push($datasetsBarTea,
                    collect(
                        [
                            'label'            =>  $mySta->status_name,
                            'backgroundColor'  =>  $mySta->status_color,
                            'data'             =>  $myDataDynamicTea[$k],
                            'tot'              =>  array_sum($myDataDynamicTea[$k])
                        ])
                );
            }
            //

            //staff attendance
            $allStaffAttendanceStatus =   AttendanceStatus::where([
                ['type','=','staff'],
                ['status','=','active'],
                ['status_name','<>','staff Holiday'],
            ])
                ->select('id','status_name','status_code','status_color')
                ->get();
            $myLabel  =  [];
            $myDataDynamicStaff   =   [];
            $datasetsBarStaff =   [];
            foreach ($allStaffAttendanceStatus as $k=>$mySta){
                $myCount    =   DB::table('dynamic_field_users as staff')
                    ->join('staff_attendances as att','staff.id','=','att.staff_id')
                    ->where([
                        ['att.attendance_status_id','=',$mySta->id],
                        ['staff.deleted_at','=',null],
                        ['staff.status','=',"active"],
                        ['staff.user_type','=',"staff"],
                        ['att.attendance_date','=',$myDate],
                    ])
                    ->count();
                $myDataDynamicStaff[$k]  =   [];
                array_push($myDataDynamicStaff[$k],$myCount);
            }
            $labelsBarStaff  =  $myLabel;
            foreach ($allStaffAttendanceStatus as $k=>$mySta){
                array_push($datasetsBarStaff,
                    collect(
                        [
                            'label'            =>  $mySta->status_name,
                            'backgroundColor'  =>  $mySta->status_color,
                            'data'             =>  $myDataDynamicStaff[$k],
                            'tot'              =>  array_sum($myDataDynamicStaff[$k])
                        ])
                );
            }
            //

            return response()->json([
                'status'   =>  'success',
                'labelsBar'=>$labelsBar,
                'datasetsBar'=>$datasetsBar,
                'labelsBarTeacher'=>$labelsBarTeacher,
                'datasetsBarTea'=>$datasetsBarTea,
                'labelsBarStaff'=>$labelsBarStaff,
                'datasetsBarStaff'=>$datasetsBarStaff,
                'myDate'=>$myDate,
                'allSections'=>$allSections
            ]);
        }
        elseif ($reportType=="custom"){
            $allTemplates   =   ReportTemplate::where('status','active')->orderBy('type','ASC')->get(['id','name','type']);
            return response()->json([
                'status'        =>  'success',
                'allTemplates'  =>  $allTemplates
            ]);
        }
        else{
            return response()->json([
                'status'   =>  'success',
                'labelsBar'        =>  $labelsBar,
                'labelsDoughnut'   =>  $labelsDoughnut,
                'labelsPie'        =>  $labelsPie,
                'datasetsBar'      =>  $datasetsBar,
                'datasetsDoughnut' =>  $datasetsDoughnut,
                'datasetsPie'      =>  $datasetsPie,
            ]);
        }
    }

    public function reports(){
  //      return view('reports.reports');
        return view('reports.reports_new');
    }

    public function random_color_part() {
        return str_pad( dechex( mt_rand( 0, 255 ) ), 2, '0', STR_PAD_LEFT);
    }

    public function random_color() {
        return '#'.$this->random_color_part() . $this->random_color_part() . $this->random_color_part();
    }

    public function downloadExcelFile(Request $request)
    {
        ob_end_clean(); // this
        ob_start(); // and this
        $labels_input  =   $request->input('labels');
        //dump($labels_input);
        $labels = explode(',', $labels_input);
        $datasets[] = explode(',', $request->input('datasets'));
        //dd($request->input('datasets'));
        $chart_name  =   $request->input('name');
        $data = new ChartExport($labels,$datasets);
        //dd($data);
        return Excel::download($data, $chart_name.'.xlsx');
    }

    public function academicReports(){
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;
        return view('reports.academic-reports',[
            'show'   => 0,
            'date_till'   => null,
            'date_from'   => null,
            'objSettings'   => $objSettings,
            'sections_all_details' => []
        ]);
    }

    public function getAcademicReports(Request $request){
     //   dd($request->all());
        $date_from  =   Carbon::parse($request->date_from)->format('Y-m-d');
        $date_till  =   Carbon::parse($request->date_till)->format('Y-m-d');
        $date_till_1  =   Carbon::parse($date_till)->addDay(1)->format('Y-m-d');
        $allSections    =   MyHelper::academic('sections',$this->currentSessionId);

        if ($allSections !== null) {
            foreach ($allSections as $key => $section) {
//dd($section);
                $section_details = Section::where('id', $section->id)->first(['id', 'name', 'code', 'status']);
                $status_new = [];
                $status = AttendanceStatus::where(['status' => 'active'])
                    ->where([
                        'type'  =>  "student",
                         'status_code'  =>  "P",
                    ])
                    /*->whereIn('status_code' , ["A", "P"])*/
                    ->get(['id', 'status_name', 'status_code', 'status_color']);
//dd($status);
                foreach ($status as $sKey => $sta) {
                    $student_attendance_count = AdmittedStudent::join('student_attendances', 'student_attendances.student_id', 'admitted_students.id')
                        ->where([
                            'student_attendances.attendance_status_id' => $sta->id,
                            'admitted_students.section_id' => $section->id
                        ])
                        ->whereBetween('student_attendances.attendance_date',[$date_from,$date_till])
                        ->count();

                    $status_new [] = (object)[
                        'status_name' => $sta->status_name,
                        'status_code' => $sta->status_code,
                        'status_color' => $sta->status_color,
                        'student_attendance_count' => $student_attendance_count,
                        /*'section' => $section->id,*/
                        'section' => MyHelper::getStudentAssigned('section',$section->id),
                        'section_id' => $section->id,
                    ];
                }

                $sections_all_details[] = (object)[
                    'status' => $status_new,
                    'section' => $section_details->code
                ];
            }
        }
     //   dd($sections_all_details);
        $allAccounts    =    FinanceAccount::get();
        $allFeesType    =  $this->model->all();
//        dd($allFeesType);
        foreach ($allFeesType as $key=>$type){
            $feesTypeTotal   =   DB::table('finance_fees_types as fft')
                ->join('finance_fees as ff','fft.id','=','ff.fees_type')
                ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                ->where([
                    'fft.id'    =>  $type->id,
                    'fip.status' => "active",
                    'fft.deleted_at'    =>  null,
                    'ff.deleted_at'    =>  null,
                    'fi.deleted_at'    =>  null,
                    'fip.deleted_at'    =>  null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till])
                ->sum('paid_amount');
            $allFeesType[$key]->tot_paid    =   $feesTypeTotal;

            $FinanceFee   =   FinanceFee::where([
                    'fees_type'    =>  $type->id,
                    /*'acc_session_id'    =>  $this->currentSessionId,*/
                ])
                ->whereBetween('invoice_date',[$date_from,$date_till])
                ->get();
            foreach ($FinanceFee as $key_fee=>$fee){
                $feesTypeTotal   =   FinanceInvoice::where([
                        'fees_id'    =>  $fee->id,
                        'status' => "active",
                    ])->sum('tot_amount');
                $FinanceFee[$key_fee]->tot_amount = $feesTypeTotal;
            }

            $allFeesType[$key]->fees_name    =   $FinanceFee;
        }

        $GradePeriod = GradePeriod::whereBetween('gp_start_date',[$date_from,$date_till])->get();
        foreach ($GradePeriod as $key_gp=>$GP){
            $GradeSetup = GradeSetup::where(['id' => $GP->gr_setup_id])->first();

            $SectionTimeSet = SectionTimeSet::where(['gr_setup_id' => $GradeSetup->id])->get();
            foreach ($SectionTimeSet as $key_sec=>$Section){
                $Section = Section::where(['id' => $Section->section_id])->first();
                $SectionTimeSet[$key_sec]->name = $Section->code;
            }
            $GradePeriod[$key_gp]->Section = $SectionTimeSet;
        }

        $amount_collected   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->sum('paid_amount');
        $amount_collected_cash   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->where('payment_type','manual')
            ->sum('paid_amount');
        $amount_collected_online   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->where('payment_type','online')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->sum('paid_amount');
     //   dd($GradePeriod);
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings     =   $sinSet;
        }
        $objSettings    =   (object)$settings;
     //   dd($objSettings);
        return view('reports.academic-reports',[
            'sections_all_details'   => $sections_all_details,
            'date_till'   => $date_till,
            'date_from'   => $date_from,
            'allAccounts'   => $allAccounts,
            'allFeesType'   => $allFeesType,
            'GradePeriod'   => $GradePeriod,
            'amount_collected'   => $amount_collected,
            'amount_collected_cash'   => $amount_collected_cash,
            'amount_collected_online'   => $amount_collected_online,
            'objSettings'   => $objSettings,
            'show'   => 2,
        ]);
    }

}

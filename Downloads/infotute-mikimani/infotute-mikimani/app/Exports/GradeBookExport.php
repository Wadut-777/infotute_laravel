<?php

namespace App\Exports;

use App\Login;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AssessmentGradings\Assessment;
use App\models\AssessmentGradings\AssessmentCategoryClassSubjectLink;
use App\models\AssessmentGradings\AssessmentClassSubjectLink;
use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\AssessmentGradings\StudentSubjectRemark;
use App\models\Clas;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\Department;
use App\models\GroupType;
use App\models\LMS\LMSAssignment;
use App\models\LMS\LMSQuiz;
use App\models\LMS\LMSWorkshop;
use App\models\Section;
use App\models\Settings\Holiday;
use App\models\Subject;
use App\Services\MyHelper;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GradeBookExport implements FromCollection, WithHeadings {
    protected $type;
    protected $section_time_set;
    protected $acc_cls_sub_link;
    protected $linked_assessments;
    protected $allAssessments;
    protected $currentSessionId;
    protected $sec_id;
    protected $sub_id;
    protected $grade_period_id;
    protected $class_id;
    protected $allassessments;
    protected $gr_setup_id;
    protected $grade_name;
    protected $sec_name;
    protected $class_name;
    protected $sub_name;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($type,$currentSessionId,$sec_id,$sub_id,$grade_period_id,$class_id,$gr_setup_id,$grade_name,$sec_name,$class_name,$sub_name)
    {
        $this->type = $type;
        $this->currentSessionId = $currentSessionId;
        $this->sec_id = $sec_id;
        $this->sub_id = $sub_id;
        $this->class_id = $class_id;
        $this->grade_period_id = $grade_period_id;
        $this->gr_setup_id = $gr_setup_id;
        $this->grade_name = $grade_name;
        $this->sec_name = $sec_name;
        $this->class_name = $class_name;
        $this->sub_name = $sub_name;


      /*  if ($this->type=="classwise_data"){
            $sections  =   Section::where([
                ['classid',$class_id]
            ])->get();
            $allassessment = [];
            foreach ($sections as $sec){
                $this->section_time_set   =   SectionTimeSet::where([
                    'acc_session_id'    =>  $currentSessionId,
                    'section_id'        =>  $sec->id
                ])->first();
                $this->acc_cls_sub_link = AcademicLinkSubjectClass::where([
                    'acc_session_id' => $currentSessionId,
                    'class_id' => $class_id,
                    'subject_id' => $sub_id,
                ])->first();
                $this->linked_assessments = DB::table('assessment_category as cat')
                    ->join('assessments as ass','ass.assessment_category_id','=','cat.id')
                    ->join('assessment_class_subject_links as ass_link','ass.id','=','ass_link.assessment_id')
                    ->where([
                        'cat.acc_session_id'  =>  $currentSessionId,
                        'ass_link.acc_link_sub_cls_id' => $this->acc_cls_sub_link->id,
                        'ass_link.section_id' => $sec->id,
                        'cat.status'  =>  "active",
                        'ass.status'  =>  "active",
                        'ass_link.status'  =>  "active",
                        'ass.deleted_at'  =>  null,
                        'cat.deleted_at'  =>  null,
                        'ass_link.deleted_at'  =>  null,
                        'ass_link.gr_period_id'  =>  $grade_period_id,
                        'cat.gr_setup_id'       =>  $this->section_time_set->gr_setup_id
                    ])
                    ->select('cat.id as acID','cat.name as acName','ass.name as aName','ass.id as aID','ass_link.weight','ass_link.id as ass_link_id','ass_link.grade_scale_type','ass_link.grade_scale_id','ass_link.gr_period_id','ass_link.max_point','ass_link.pass_point')
                    ->orderBy('ass.name',"ASC")
                    ->get();
       // dd($this->linked_assessments);
                $this->allAssessments =   $this->linked_assessments;
                foreach ($this->allAssessments as $kAss=>$ass) {
                    $check = false;
                    if (LMSAssignment::where([
                        'acc_session_id' => $currentSessionId,
                        'class_id' => $class_id,
                        'subject_id' => $sub_id,
                        'assessment_id' =>  $ass->aID
                    ])->exists()) {
                        $check = true;
                    }
                    if (LMSQuiz::where([
                        'acc_session_id' => $currentSessionId,
                        'class_id' => $class_id,
                        'subject_id' => $sub_id,
                        'assessment_id' =>  $ass->aID
                    ])->exists()) {
                        $check = true;
                    }
                    if (LMSWorkshop::where([
                        'acc_session_id' => $currentSessionId,
                        'class_id' => $class_id,
                        'subject_id' => $sub_id,
                        'assessment_id' =>  $ass->aID
                    ])->exists()) {
                        $check = true;
                    }
                    $this->allAssessments[$kAss]->enable = $check;
                }
                $allassessment[] = $this->allAssessments;
            }

            $this->allassessments = [];
            foreach ($allassessment  as $stu){
                foreach ($stu  as $key_std=>$student){
                    $this->allassessments[] = $student;
                }
            }
          //  dd($this->allassessments);

        }
        else{*/
            $this->section_time_set   =   SectionTimeSet::where([
                'acc_session_id'    =>  $currentSessionId,
                'section_id'        =>  $sec_id
            ])->first();
            $this->acc_cls_sub_link = AcademicLinkSubjectClass::where([
                'acc_session_id' => $currentSessionId,
                'class_id' => $class_id,
                'subject_id' => $sub_id,
            ])->first();
            $this->linked_assessments = DB::table('assessment_category as cat')
                ->join('assessments as ass','ass.assessment_category_id','=','cat.id')
                ->join('assessment_class_subject_links as ass_link','ass.id','=','ass_link.assessment_id')
                ->where([
                    'cat.acc_session_id'  =>  $currentSessionId,
                    'ass_link.acc_link_sub_cls_id' => $this->acc_cls_sub_link->id,
                    'ass_link.section_id' => $sec_id,
                    'cat.status'  =>  "active",
                    'ass.status'  =>  "active",
                    'ass_link.status'  =>  "active",
                    'ass.deleted_at'  =>  null,
                    'cat.deleted_at'  =>  null,
                    'ass_link.deleted_at'  =>  null,
                    'ass_link.gr_period_id'  =>  $grade_period_id,
                    'cat.gr_setup_id'       =>  $this->section_time_set->gr_setup_id
                ])
                ->select('cat.id as acID','cat.name as acName','ass.name as aName','ass.id as aID','ass_link.weight','ass_link.id as ass_link_id','ass_link.grade_scale_type','ass_link.grade_scale_id','ass_link.gr_period_id','ass_link.max_point','ass_link.pass_point')
                ->orderBy('ass_link.sorting',"ASC")
//                ->orderBy('ass.name',"ASC")
                ->get();
//        dd($linked_assessments);
            $this->allAssessments =   $this->linked_assessments;
            foreach ($this->allAssessments as $kAss=>$ass) {
                $check = false;
                if (LMSAssignment::where([
                    'acc_session_id' => $currentSessionId,
                    'class_id' => $class_id,
                    'subject_id' => $sub_id,
                    'assessment_id' =>  $ass->aID
                ])->exists()) {
                    $check = true;
                }
                if (LMSQuiz::where([
                    'acc_session_id' => $currentSessionId,
                    'class_id' => $class_id,
                    'subject_id' => $sub_id,
                    'assessment_id' =>  $ass->aID
                ])->exists()) {
                    $check = true;
                }
                if (LMSWorkshop::where([
                    'acc_session_id' => $currentSessionId,
                    'class_id' => $class_id,
                    'subject_id' => $sub_id,
                    'assessment_id' =>  $ass->aID
                ])->exists()) {
                    $check = true;
                }
                $this->allAssessments[$kAss]->enable = $check;
            }
     /*   }*/

    }
    public function collection()
    {
        if ($this->type=="sample"){
         //   dd('sample');
            $checkSubject           =       Subject::findOrFail($this->sub_id);
            $studentFirstName   =   [];
            if ($checkSubject->subject_type == "Core") {
                $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                $studentFirstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                    ->where('df.field_id', 'student_first_name')
                    ->select('df.id')
                    ->first();

                $studentFirstName = DB::table('academic_student_sessions as ass')
                    ->join('admitted_students as ads', 'ads.session_id', 'ass.id')
                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                    ->where('dynamic_field_id', $studentFirstNameDFid->id)
                    ->where('ads.section_id', $this->sec_id)
                    ->where('ass.session_id',$this->currentSessionId)
                    ->select('si.student_id', 'si.value')
                    ->get();
//            dd($studentFirstName);

            }
            elseif ($checkSubject->subject_type == "Elective"||$checkSubject->subject_type=="MIL") {
                $studentGroupTypeID     =   GroupType::where('group_type', 'student')->first();
                $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                    ->where('df.field_id', 'student_first_name')
                    ->select('df.id')
                    ->first();

                $studentFirstName = DB::table('academic_student_sessions as ass')
                    ->join('admitted_students as ads', 'ads.session_id', 'ass.id')
                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                    ->join('elective_subjects_allocations as esa', 'esa.student_id', 'ads.id')
                    ->where([
                        ['si.dynamic_field_id', $studentFirstNameDFid->id],
                        ['esa.subject_id', $this->sub_id],
                        ['ads.section_id', $this->sec_id],
                        ['esa.section_id', $this->sec_id],
                        ['esa.acc_session_id', $this->currentSessionId],
                        ['ass.session_id', $this->currentSessionId],
                        ['esa.deleted_at', null],
                    ])
//                    ->distinct('si.student_id')
                    ->select('si.student_id', 'si.value')
                    ->get();
//                dd($studentFirstName);
            }
            else{
                dd("other");
            }
            $sl =   0;
            foreach ($studentFirstName as $key=>$std){
                $check_active   =   MyHelper::retrieveUserStatus("student",$std->student_id);
                $roll_no = MyHelper::singleUserDetail($std->student_id, "student");
             //   dd($roll_no['roll_number']);
                $check  =   Login::where([
                                'user_type' =>  "student",
                                'user_id'   =>  $std->student_id
                            ])->first(['unique_id','status']);
                if ($check) {
                    if ($check->status == "active") {
                        $studentFirstName[$key]->sl  =   0;
                        $studentFirstName[$key]->roll_no = $roll_no['roll_number'];
                        if ($check) {
                            $studentFirstName[$key]->unique_id = $check->unique_id;
                        }
                        $studentFirstName[$key]->name = MyHelper::getUserDetail("student", $std->student_id);
                        unset($studentFirstName[$key]->student_id);
                        unset($studentFirstName[$key]->value);
                    } else {
                        unset($studentFirstName[$key]);
                    }
                }
                else{
                    unset($studentFirstName[$key]);
                }

                //dd($std);
            }
            $allstudents = [];

            foreach ($studentFirstName  as $stu){
                $allstudents[] = $stu;
            }
            $names = array();
            foreach ($allstudents as $key => $val) {
                $names[$key] = $val->roll_no;
            }

            array_multisort($names, SORT_ASC, $allstudents);
            foreach ($allstudents as $key=>$std){
                $sl++;
                $allstudents[$key]->sl  =   $sl;
            }

//            dd($this->grade_name,$this->sec_name,$this->class_name,$this->sub_name,$allstudents);
            return collect($allstudents);
        }
        else if ($this->type=="data") {
            $checkSubject           =       Subject::findOrFail($this->sub_id);
            $studentFirstName   =   [];
            if ($checkSubject->subject_type == "Core") {
                $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                $studentFirstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                    ->where('df.field_id', 'student_first_name')
                    ->select('df.id')
                    ->first();

                $studentFirstName = DB::table('academic_student_sessions as ass')
                    ->join('admitted_students as ads', 'ads.session_id', 'ass.id')
                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                    ->where('dynamic_field_id', $studentFirstNameDFid->id)
                    ->where('ads.section_id', $this->sec_id)
                    ->where('ass.session_id',$this->currentSessionId)
                    ->select('si.student_id', 'si.value')
                    ->get();
//            dd($studentFirstName);

            }
            elseif ($checkSubject->subject_type == "Elective"||$checkSubject->subject_type=="MIL") {
                $studentGroupTypeID     =   GroupType::where('group_type', 'student')->first();
                $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                    ->where('df.field_id', 'student_first_name')
                    ->select('df.id')
                    ->first();

                $studentFirstName = DB::table('academic_student_sessions as ass')
                    ->join('admitted_students as ads', 'ads.session_id', 'ass.id')
                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                    ->join('elective_subjects_allocations as esa', 'esa.student_id', 'ads.id')
                    ->where([
                        ['si.dynamic_field_id', $studentFirstNameDFid->id],
                        ['esa.subject_id', $this->sub_id],
                        ['ads.section_id', $this->sec_id],
                        ['esa.section_id', $this->sec_id],
                        ['esa.acc_session_id', $this->currentSessionId],
                        ['ass.session_id', $this->currentSessionId],
                        ['esa.deleted_at', null],
                    ])
//                    ->distinct('si.student_id')
                    ->select('si.student_id', 'si.value')
                    ->get();
//                dd($studentFirstName);
            }
            else{
                dd("other");
            }
            $sl =   0;
            foreach ($studentFirstName as $key=>$std){
                $check  =   Login::where([
                    'user_type' =>  "student",
                    'user_id'   =>  $std->student_id
                ])->first(['unique_id','status']);
//                dd($check);
                if ($check) {
                    if ($check->status=="active") {
                        $studentFirstName[$key]->sl  =   0;
                        $rollNumber = MyHelper::singleUserDetail($std->student_id, "student");
                        $studentFirstName[$key]->roll_number = $rollNumber['roll_number'];
                        if ($check) {
                            $studentFirstName[$key]->unique_id = $check->unique_id;
                        }
                        $studentFirstName[$key]->name = MyHelper::getUserDetail("student", $std->student_id);

                     //   dd($this->allAssessments);
                        foreach ($this->allAssessments as $ass_index => $assessment) {
                            $ass_name = 'ass_'.$ass_index;
                            $value = "";
                            $grade_value = StudentAssessmentGradeValue::where([
                                'ass_cls_sub_lk_id' => $assessment->ass_link_id,
                                'student_id' => $std->student_id
                            ])->first(['value']);
                            if ($grade_value) {
                                $value = $grade_value->value;
                            }
                            $studentFirstName[$key]->$ass_index = $value;
                            if($assessment->pass_point <= $value){
                                $studentFirstName[$key]->$ass_name = "pass";
                            }
                            else{
                                $studentFirstName[$key]->$ass_name = "fail";
                            }
                        }

                        $Remark = StudentSubjectRemark::where([
                            'link_sub_id' => $this->acc_cls_sub_link->id,
                            'std_id'      => $std->student_id,
                            'gp_id'      => $this->grade_period_id,
                        ])->first();

                        if($Remark <> null){
                            $studentFirstName[$key]->sub_tot = $Remark->contribution;
                            $studentFirstName[$key]->sub_remark = $Remark->result;
                            $studentFirstName[$key]->remark = $Remark->comment;
                        }

                        unset($studentFirstName[$key]->student_id);
                        unset($studentFirstName[$key]->value);

                    }
                    else{
                        unset($studentFirstName[$key]);
                    }
                }
                else{
                    unset($studentFirstName[$key]);
                }
                //dd($std);
            }
            $allstudents = [];

            foreach ($studentFirstName  as $stu){
                $allstudents[] = $stu;
            }
            $names = array();
            foreach ($allstudents as $key => $val) {
                $names[$key] = $val->roll_number;
            }

            array_multisort($names, SORT_ASC, $allstudents);
            foreach ($allstudents as $key=>$std){
                $sl++;
                $allstudents[$key]->sl  =   $sl;
            }
       //      dd($allstudents);
            return collect($allstudents);

    /*        $names = array();

            foreach ($studentFirstName as  $key=>$val)
            {
                 $names[$key] = $val['roll_number'];
            }
            array_multisort($names, SORT_ASC, $studentFirstName);

            dd($studentFirstName);*/
        }
        else if ($this->type=="classwise_data") {
            $sections  =   Section::where([
                ['classid',$this->class_id]
            ])->get();
            $allstudent = [];
            $sl =   0;
            foreach ($sections as $section){
                $checkSubject           =       Subject::findOrFail($this->sub_id);
                $studentFirstName   =   [];
                if ($checkSubject->subject_type == "Core") {
                    $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                    $studentFirstNameDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $studentGroupTypeID->id)
                        ->where('df.field_id', 'student_first_name')
                        ->select('df.id')
                        ->first();

                    $studentFirstName = DB::table('academic_student_sessions as ass')
                        ->join('admitted_students as ads', 'ads.session_id', 'ass.id')
                        ->join('student_inserts as si', 'ads.id', 'si.student_id')
                        ->where('dynamic_field_id', $studentFirstNameDFid->id)
                        ->where('ads.section_id', $section->id)
                        ->where('ass.session_id',$this->currentSessionId)
                        ->select('si.student_id', 'si.value')
                        ->get();
//            dd($studentFirstName);

                }
                elseif ($checkSubject->subject_type == "Elective"||$checkSubject->subject_type=="MIL") {
                    $studentGroupTypeID     =   GroupType::where('group_type', 'student')->first();
                    $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $studentGroupTypeID->id)
                        ->where('df.field_id', 'student_first_name')
                        ->select('df.id')
                        ->first();

                    $studentFirstName = DB::table('academic_student_sessions as ass')
                        ->join('admitted_students as ads', 'ads.session_id', 'ass.id')
                        ->join('student_inserts as si', 'ads.id', 'si.student_id')
                        ->join('elective_subjects_allocations as esa', 'esa.student_id', 'ads.id')
                        ->where([
                            ['si.dynamic_field_id', $studentFirstNameDFid->id],
                            ['esa.subject_id', $this->sub_id],
                            ['ads.section_id', $section->id],
                            ['esa.section_id', $section->id],
                            ['esa.acc_session_id', $this->currentSessionId],
                            ['ass.session_id', $this->currentSessionId],
                            ['esa.deleted_at', null],
                            ['esa.deleted_at', null],
                        ])
//                        ->distinct('si.student_id')
                        ->select('si.student_id', 'si.value')
                        ->get();
                    //    dd($studentFirstName);
                }
                else{
                    dd("other");
                }

                foreach ($studentFirstName as $key=>$std){
                    $check  =   Login::where([
                        'user_type' =>  "student",
                        'user_id'   =>  $std->student_id
                    ])->first(['unique_id','status']);
//                dd($check);
                    if ($check) {
                        if ($check->status=="active") {
                            $studentFirstName[$key]->sl  =   0;
                            $rollNumber = MyHelper::singleUserDetail($std->student_id, "student");
                            $studentFirstName[$key]->roll_number = $rollNumber['roll_number'];
                            if ($check) {
                                $studentFirstName[$key]->unique_id = $check->unique_id;
                            }
                            $studentFirstName[$key]->name = MyHelper::getUserDetail("student", $std->student_id);
                            foreach ($this->allAssessments as $ass_index => $assessment) {
                                $ass_link = AssessmentClassSubjectLink::where([
                                    'ass_name' => $assessment->aName,
                                    'section_id' => $section->id,
                                    'gr_period_id' => $this->grade_period_id,
                                    'acc_link_sub_cls_id' => $this->acc_cls_sub_link->id,
                                ])->first();
//dd($ass_link);
                                $value = "";
                                $ass_name = 'ass_'.$ass_index;
                                if($ass_link == null) {
                                    $Assess = Assessment::join('assessment_category', 'assessment_category.id', 'assessments.assessment_category_id')
                                        ->where([
                                            'assessments.name' => $assessment->aName,
                                            'assessment_category.gr_setup_id' => $this->gr_setup_id ,
                                        ])->first(['assessments.id']);
                                    $value = "";
                                    if($Assess <> null){
                                        $ass_lk_id = AssessmentClassSubjectLink::where([
                                            'assessment_id' => $Assess->id,
                                            'section_id' => $section->id,
                                            'gr_period_id' => $this->grade_period_id,
                                            'acc_link_sub_cls_id' =>  $this->acc_cls_sub_link->id,
                                        ])->latest()->limit(1)->first();
                                        if ($ass_lk_id) {
                                            $grade_value = StudentAssessmentGradeValue::where([
                                                'ass_cls_sub_lk_id' => $ass_lk_id->id,
                                                'student_id' => $std->student_id
                                            ])->first(['value']);
                                            if ($grade_value) {
                                                if($grade_value->value == 0){
                                                    $value = "ABS";
                                                }
                                                else{
                                                    $value = $grade_value->value;
                                                }
                                            }
                                        }
                                    }
                                    $studentFirstName[$key]->$ass_index = $value;
                                    if($assessment->pass_point <= $value){
                                        $studentFirstName[$key]->$ass_name = "pass";
                                    }
                                    else{
                                        $studentFirstName[$key]->$ass_name = "fail";
                                    }
                                }
                                else{
                                    $grade_value = StudentAssessmentGradeValue::where([
                                        'ass_cls_sub_lk_id' => $assessment->ass_link_id,
                                        'student_id' => $std->student_id
                                    ])->first(['value']);
                                    if ($grade_value) {
                                        if($grade_value->value == 0){
                                            $value = "ABS";
                                        }
                                        else{
                                            $value = $grade_value->value;
                                        }
                                    }
                                    $studentFirstName[$key]->$ass_index = $value;
                                    if($assessment->pass_point <= $value){
                                        $studentFirstName[$key]->$ass_name = "pass";
                                    }
                                    else{
                                        $studentFirstName[$key]->$ass_name = "fail";
                                    }
                                }
                            }
                            $Remark = StudentSubjectRemark::where([
                                'link_sub_id' => $this->acc_cls_sub_link->id,
                                'std_id'      => $std->student_id,
                                'gp_id'      => $this->grade_period_id,
                            ])->first();

                            if($Remark <> null){
                                $studentFirstName[$key]->sub_tot = $Remark->contribution;
                                $studentFirstName[$key]->sub_remark = $Remark->result;
                                $studentFirstName[$key]->remark = $Remark->comment;
                            }
                      //      dd($studentFirstName);

                            unset($studentFirstName[$key]->student_id);
                            unset($studentFirstName[$key]->value);
                        }
                        else{
                            unset($studentFirstName[$key]);
                        }
                    }
                    else{
                        unset($studentFirstName[$key]);
                    }
                    //dd($std);
                }

                $allstudent[] = $studentFirstName;

            }
            $allstudents = [];

            foreach ($allstudent  as $stu){
                foreach ($stu  as $key_std=>$student){
                    $allstudents[] = $student;
                }
            }
            $names = array();
            foreach ($allstudents as $key => $val) {
                $names[$key] = $val->roll_number;
            }

            array_multisort($names, SORT_ASC, $allstudents);
         //   dd($allstudents);
            foreach ($allstudents as $key=>$std){
                $sl++;
                $allstudents[$key]->sl  =   $sl;
            }
            return collect($allstudents);

        }
        else if ($this->type=="sample_classwise_data") {
            $sections  =   Section::where([
                ['classid',$this->class_id]
            ])->get();
            $allstudent = [];
            $sl =   0;
            foreach ($sections as $sec){
                $checkSubject           =       Subject::findOrFail($this->sub_id);
                $studentFirstName   =   [];
                if ($checkSubject->subject_type == "Core") {
                    $studentGroupTypeID = GroupType::where('group_type', 'student')->first();
                    $studentFirstNameDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $studentGroupTypeID->id)
                        ->where('df.field_id', 'student_first_name')
                        ->select('df.id')
                        ->first();

                    $studentFirstName = DB::table('academic_student_sessions as ass')
                        ->join('admitted_students as ads', 'ads.session_id', 'ass.id')
                        ->join('student_inserts as si', 'ads.id', 'si.student_id')
                        ->where('dynamic_field_id', $studentFirstNameDFid->id)
                        ->where('ads.section_id', $sec->id)
                        ->where('ass.session_id',$this->currentSessionId)
                        ->select('si.student_id', 'si.value')
                        ->get();
//            dd($studentFirstName);

                }
                elseif ($checkSubject->subject_type == "Elective"||$checkSubject->subject_type=="MIL") {
                    $studentGroupTypeID     =   GroupType::where('group_type', 'student')->first();
                    $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $studentGroupTypeID->id)
                        ->where('df.field_id', 'student_first_name')
                        ->select('df.id')
                        ->first();

                    $studentFirstName = DB::table('academic_student_sessions as ass')
                        ->join('admitted_students as ads', 'ads.session_id', 'ass.id')
                        ->join('student_inserts as si', 'ads.id', 'si.student_id')
                        ->join('elective_subjects_allocations as esa', 'esa.student_id', 'ads.id')
                        ->where([
                            ['si.dynamic_field_id', $studentFirstNameDFid->id],
                            ['esa.subject_id', $this->sub_id],
                            ['ads.section_id', $sec->id],
                            ['esa.section_id', $sec->id],
                            ['esa.acc_session_id', $this->currentSessionId],
                            ['ass.session_id', $this->currentSessionId],
                            ['esa.deleted_at', null],
                        ])
//                        ->distinct('si.student_id')
                        ->select('si.student_id', 'si.value')
                        ->get();
                    //    dd($studentFirstName);
                }
                else{
                    dd("other");
                }

                foreach ($studentFirstName as $key=>$std){
                    $check_active   =   MyHelper::retrieveUserStatus("student",$std->student_id);
                    $roll_no = MyHelper::singleUserDetail($std->student_id, "student");
                    //   dd($roll_no['roll_number']);
                    $check  =   Login::where([
                        'user_type' =>  "student",
                        'user_id'   =>  $std->student_id
                    ])->first(['unique_id','status']);
                    if ($check) {
                        if ($check->status == "active") {
                            $studentFirstName[$key]->sl  =   0;
                            $studentFirstName[$key]->roll_no = $roll_no['roll_number'];
                            if ($check) {
                                $studentFirstName[$key]->unique_id = $check->unique_id;
                            }
                            $studentFirstName[$key]->name = MyHelper::getUserDetail("student", $std->student_id);
                            unset($studentFirstName[$key]->student_id);
                            unset($studentFirstName[$key]->value);
                        } else {
                            unset($studentFirstName[$key]);
                        }
                    }
                    else{
                        unset($studentFirstName[$key]);
                    }
                    //dd($std);
                }

                $allstudent[] = $studentFirstName;
            }

            $allstudents = [];

            foreach ($allstudent  as $stu){
                foreach ($stu  as $key_std=>$student){
                    $allstudents[] = $student;
                }
            }
         //   dd($allstudents);
            $names = array();
            foreach ($allstudents as $key => $val) {
                $names[$key] = $val->roll_no;
            }

            array_multisort($names, SORT_ASC, $allstudents);
           // dd($allstudents);
            foreach ($allstudents as $key=>$std){
                $sl++;
                $allstudents[$key]->sl  =   $sl;
            }
            return collect($allstudents);

        }
        else{
            dd('other');
        }
    }
    public function headings(): array{
        if($this->type=="sample" || $this->type=="sample_classwise_data"){
            $myHeaders  =  ['Sl No.','Roll Number','Unique Id','Name'];
            foreach($this->allAssessments as $assessment) {
                $myHeaders[]    =   $assessment->aName;
            }
            $myHeaders[]  =  'Remark';
            return $myHeaders;
        }
        else{
            $myHeaders1 = [$this->grade_name,$this->class_name,$this->sec_name,$this->sub_name] ;
            $myHeaders2  =  ['Sl No.','Roll Number','Unique Id','Name'];
            foreach($this->allAssessments as $assessment) {
                $myHeaders2[]    =   $assessment->aName;
                $myHeaders2[]    =   "status";
            }
            $myHeaders2[]  =  'Sub_Tot';
            $myHeaders2[]  =  'Sub_Remark';
            $myHeaders2[]  =  'Remark';
            return [$myHeaders1, $myHeaders2];
        }

    }
}

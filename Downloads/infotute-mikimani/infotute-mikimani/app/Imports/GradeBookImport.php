<?php

namespace App\Imports;

use App\Login;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AssessmentGradings\Assessment;
use App\models\AssessmentGradings\AssessmentClassSubjectLink;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\AssessmentGradings\StudentSubjectRemark;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\Settings\Holiday;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Subject;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;

class GradeBookImport implements ToCollection

{
    private $count     =  0;
    private $notSaved  =  [];
    private $class_id   =   null;
    private $sec_id   =   null;
    private $sub_id   =   null;
    private $gr_period_id   =   null;
    private $current_session_id   =   null;
    protected $type;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function __construct($class_id,$sec_id,$sub_id,$gr_period_id,$current_session_id,$type){
        $this->class_id           =   $class_id;
        $this->sec_id             =   $sec_id;
        $this->sub_id             =   $sub_id;
        $this->gr_period_id       =   $gr_period_id;
        $this->current_session_id =   $current_session_id;
        $this->type =   $type;
    }

    public function collection(Collection $rows){
//dd($this->class_id,$this->sub_id);
       // dd($rows);
        if($this->type == "section"){
            $headers  =  $rows[0];
            $academic   =   AcademicLinkSubjectClass::where([
                'acc_session_id'    =>  $this->current_session_id,
                'class_id'          =>  $this->class_id,
                'subject_id'        =>  $this->sub_id
            ])
                ->first(['id']);
            if($academic) {
                foreach ($headers as $hk => $header) {
                    if (($hk > 2) && (!empty($header))) {
//                    dd($header);

                        $check = DB::table('assessments as ass')
                            ->join('assessment_class_subject_links as link', 'ass.id', '=', 'link.assessment_id')
                            ->where([
                                'acc_link_sub_cls_id' => $academic->id,
                                'ass.name'          =>  $header,
                                'section_id'        =>  $this->sec_id,
                                'gr_period_id'      =>  $this->gr_period_id
                            ])
                            ->first(['link.id','ass.name','link.grade_scale_type']);
//                    dd($check);
                        if ($check) {
                            $headers[$hk] = $check;
                        }
                    }
                }
                foreach ($rows as $key => $row) {
                    if ($key <> 0) {
                        $check_row = false;
                        $std_id =   Login::where(['unique_id'=>$row[2]])->first(['user_id']);
                        //    dd($row,$std_id);
                        if ($std_id) {
                            foreach ($row as $k => $cell) {
                                if (($k > 2)&&(!empty($cell))) {
                                    $check_remark = count($row)-1==$k ;
                                    //check assessment type
                                    //check if exist
                                    if($check_remark == false){
                                        $check_entry = "";
                                        if ($k > 3) {

                                            $check_entry = StudentAssessmentGradeValue::where([
                                                'ass_cls_sub_lk_id' => $headers[$k]->id,
                                                'student_id' => $std_id->user_id
                                            ])->first();
                                        }
                                        if ($check_entry){
                                            if ($check_entry->value<>$cell) {
                                                $check_entry->value = $cell;
                                                $check_entry->update();
                                            }
                                        }
                                        else{
                                            $entry  =   false;
                                            if ($k > 3) {
                                                if ($headers[$k]->grade_scale_type == "grade" || $headers[$k]->grade_scale_type == "percentage" || $headers[$k]->grade_scale_type == "actual_point") {
                                                    if (is_numeric($cell)) {
                                                        $entry = true;
                                                    }
                                                } elseif ($headers[$k]->grade_scale_type == "manual_entry") {
                                                    $entry = true;
                                                }
                                            }
                                            else{
                                                $entry  =   false;
                                            }
                                            if ($entry) {
                                                $newMark = new StudentAssessmentGradeValue();
                                                $newMark->ass_cls_sub_lk_id = $headers[$k]->id;
                                                $newMark->student_id = $std_id->user_id;
                                                $newMark->value = $cell;
                                                $newMark->save();
                                            }
                                        }
                                    }
                                    elseif ($check_remark == true){
                                        if($cell){
                                            $Remark = StudentSubjectRemark::where([
                                                'gp_id' => $this->gr_period_id,
                                                'link_sub_id' => $academic->id,
                                                'std_id' => $std_id->user_id
                                            ])->first();
                                            if ($Remark){
                                                $Remark->comment = $cell;
                                                $Remark->update();
                                            }
                                            else{
                                                $remark = new StudentSubjectRemark();
                                                $remark->link_sub_id = $academic->id;
                                                $remark->gp_id = $this->gr_period_id;
                                                $remark->std_id = $std_id->user_id;
                                                $remark->comment = $cell;
                                                $remark->consider = 1;
                                                $remark->save();
                                            }
                                        }

                                    }

                                }
                            }
                        }
                    }
                }
            }
        }
        else if($this->type == "classwise"){
            $headers  =  $rows[0];

            $academic   =   AcademicLinkSubjectClass::where([
                'acc_session_id'    =>  $this->current_session_id,
                'class_id'          =>  $this->class_id,
                'subject_id'        =>  $this->sub_id
            ])
                ->first(['id']);
//            dd($academic);
            if($academic) {
                /*foreach ($rows as $key => $row) {
                    if ($key <> 0) {
                        $studentID =   Login::where(['unique_id'=>$row[2]])->first(['user_id']);
                        $sectionId = AdmittedStudent::where(['id' => $studentID->user_id])->first();
                    }
                }
                foreach ($headers as $hk => $header) {
                    if (($hk > 3) && (!empty($header))) {

                        $check = DB::table('assessments as ass')
                            ->join('assessment_class_subject_links as link', 'ass.id', '=', 'link.assessment_id')
                            ->where([
                                'acc_link_sub_cls_id' => $academic->id,
                                'ass.name'          =>  $header,
                                'section_id'        =>  $sectionId->section_id,
                                'gr_period_id'      =>  $this->gr_period_id
                            ])
                            ->first(['link.id','ass.name','link.grade_scale_type']);
                   // dd($academic->id,$header,$sectionId->section_id,$this->gr_period_id);
                        if ($check) {
                            $headers[$hk] = $check;
                        }
                    }
                }*/
              //  dd($rows);
                foreach ($rows as $key => $row) {
                    if ($key <> 0) {

                        $studentID =   Login::where(['unique_id'=>$row[2]])->first(['user_id']);
                        $sectionId = AdmittedStudent::where(['id' => $studentID->user_id])->first();
                        $gr_setup_id    =   SectionTimeSet::where([
                            'acc_session_id'    =>  $this->current_session_id,
                            'section_id'        =>  $sectionId->section_id,
                        ])->first(['gr_setup_id']);

//                        foreach ($headers as $hk => $header) {
//                            try {
//                                if (($hk > 3) && (!empty($header))) {
//
//
////                                    dd($header);
//                                    $check = DB::table('assessments as ass')
//                                        ->join('assessment_class_subject_links as link', 'ass.id', '=', 'link.assessment_id')
//                                        ->where([
//                                            'acc_link_sub_cls_id' => $academic->id,
//                                            'ass.name' => $header,
//                                            'section_id' => $sectionId->section_id,
//                                            'gr_period_id' => $this->gr_period_id
//                                        ])
//                                        ->first(['link.id', 'ass.name', 'link.grade_scale_type']);
////                                 dd($check,$academic->id,$header,$sectionId->section_id,$this->gr_period_id);
//                                    /*if ($check) {
//                                        $headers[$hk] = $check;
//                                    }
//                                    else{
//                                        dd('aa');
//                                    }*/
//
//                                }
//                            }
//                            catch (\Exception $e){
//                                dd($e->getMessage());
//                            }
//                        }
//                        dd($headers);
                        $check_row = false;

                        $checkSubject           =       Subject::findOrFail($this->sub_id);
                        //  dd($checkSubject);
                        if ($checkSubject->subject_type == "Elective"||$checkSubject->subject_type=="MIL") {
                            $std_id = ElectiveSubjectsAllocation::where([
                                'acc_session_id' => $this->current_session_id,
                                'student_id' => $studentID->user_id,
                                'subject_id' => $this->sub_id,
                                'section_id' => $sectionId->section_id,
                            ])->first();
                        }
                        else{
                            $std_id =   Login::where(['unique_id'=>$row[2]])->first(['user_id']);
                        }

                        //       dd($row,$std_id);
                        if ($std_id) {
                            foreach ($row as $k => $cell) {
                                $check_remark = count($row)-1==$k ;
                                //    dd($headers);
                                //check assessment type
                                //check if exist
                                if($check_remark == false){
                                    $check_entry = "";
                                    if ($k > 3 && (!empty($cell))) {
//                                    dd($headers[$k]);
                                        $ass_lk_id = AssessmentClassSubjectLink::where([
                                            'ass_name' => $headers[$k],
                                            'section_id' => $sectionId->section_id,
                                            'gr_period_id' => $this->gr_period_id,
                                            'acc_link_sub_cls_id' => $academic->id,
                                        ])->first();
                                        if($ass_lk_id == null) {
                                            /*$check = DB::table('assessments as ass')
                                                ->join('assessment_class_subject_links as link', 'ass.id', '=', 'link.assessment_id')
                                                ->where([
                                                    'acc_link_sub_cls_id' => $academic->id,
                                                    'ass.name' => $headers[$k],
                                                    'section_id' => $sectionId->section_id,
                                                    'gr_period_id' => $this->gr_period_id
                                                ])
                                                ->first(['link.id', 'ass.name', 'link.grade_scale_type']);*/
                                            $assessment =  Assessment::join('assessment_category','assessment_category.id','assessments.assessment_category_id')
                                                ->where([
                                                    'assessments.name' => $headers[$k],
                                                    'assessment_category.gr_setup_id' => $gr_setup_id->gr_setup_id,
                                                ])
                                                ->first(['assessments.id']);
//dd($assessment);
                                            $ass_lk_id = AssessmentClassSubjectLink::where([
                                                'assessment_id' => $assessment->id,
                                                'section_id' => $sectionId->section_id,
                                                'gr_period_id' => $this->gr_period_id,
                                                'acc_link_sub_cls_id' => $academic->id,
                                            ])->latest()->limit(1)->first();
                                        }

                                        $check_entry = StudentAssessmentGradeValue::where([
                                            'ass_cls_sub_lk_id' => $ass_lk_id->id,
                                            'student_id' => $studentID->user_id
                                        ])->first();

                                        if ($check_entry) {
                                            if ($check_entry->value <> $cell) {
                                                $check_entry->value = $cell;
                                                $check_entry->update();
                                            }
                                            if ($cell == "ABS") {
                                                $check_entry->value = 0;
                                                $check_entry->abs = 1;
                                                $check_entry->update();
                                            }
                                        }
                                        else {
                                            $entry = false;
                                            if ($k > 3) {
                                                /*if ($headers[$k]->grade_scale_type == "grade" || $headers[$k]->grade_scale_type == "percentage" || $headers[$k]->grade_scale_type == "actual_point") {*/
                                                if (is_numeric($cell)) {
                                                    $entry = true;
                                                }
                                                /* } elseif ($headers[$k]->grade_scale_type == "manual_entry") {
                                                     $entry = true;
                                                 }*/
                                            } else {
                                                $entry = false;
                                            }
                                            if ($entry) {
                                                $newMark = new StudentAssessmentGradeValue();
                                                $newMark->ass_cls_sub_lk_id = $ass_lk_id->id;
                                                $newMark->student_id = $studentID->user_id;
                                                $newMark->value = $cell;
                                                $newMark->save();
                                            }
                                            else{
                                                if ($cell == "ABS") {
                                                    $newStudentGrade = new StudentAssessmentGradeValue;
                                                    $newStudentGrade->student_id = $std_id->user_id;
                                                    $newStudentGrade->ass_cls_sub_lk_id = $ass_lk_id->id;
                                                    if (Auth::user()->user_type == "teacher") {
                                                        $newStudentGrade->teacher_id = Auth::user()->user_id;
                                                    }
                                                    $newStudentGrade->value = 0;
                                                    $newStudentGrade->abs = 1;
                                                    $newStudentGrade->save();
                                                }
                                            }
                                        }
                                    }
                                }
                                elseif ($check_remark == true){
                                    if($cell){
                                        $Remark = StudentSubjectRemark::where([
                                            'gp_id' => $this->gr_period_id,
                                            'link_sub_id' => $academic->id,
                                            'std_id' => $std_id->user_id
                                        ])->first();
                                        if ($Remark){
                                            $Remark->comment = $cell;
                                            $Remark->update();
                                        }
                                        else{
                                            $remark = new StudentSubjectRemark();
                                            $remark->link_sub_id = $academic->id;
                                            $remark->gp_id = $this->gr_period_id;
                                            $remark->std_id = $std_id->user_id;
                                            $remark->comment = $cell;
                                            $remark->consider = 1;
                                            $remark->save();
                                        }
                                    }

                                }
                            }
                        }
                    }
                }
            }
        }

    }
    public function getRowCount(): int{
        return $this->count;
    }

    public function getNotSavedCount(): array {
        return $this->notSaved;
    }
}

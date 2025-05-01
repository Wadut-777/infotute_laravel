<?php

namespace App\Imports;

use App\Login;
use App\models\AssessmentGradings\Assessment;
use App\models\AssessmentGradings\AssessmentClassSubjectLink;
use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\GradeSetup;
use App\models\AssessmentGradings\GradeValue;
use App\models\AssessmentGradings\SectionGpAttendance;
use App\models\AssessmentGradings\SkillElement;
use App\models\AssessmentGradings\SkillSection;
use App\models\AssessmentGradings\SkillStudent;
use App\models\AssessmentGradings\SkillType;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\AssessmentGradings\StudentGpAttendance;
use App\models\AssessmentGradings\StudentGpResult;
use App\models\Students\AdmittedStudent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class CoscholasticImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    private $saved     =  0;
    private $notSaved  =  [];
//    private $class_id   =   null;
    private $sec_id   =   null;
//    private $sub_id   =   null;
    private $gr_period_id   =   null;
    private $current_session_id   =   null;
//    protected $type;
    public function __construct($sec_id,$gr_period_id,$current_session_id){
//        $this->class_id           =   $class_id;
        $this->sec_id             =   $sec_id;
//        $this->sub_id             =   $sub_id;
        $this->gr_period_id       =   $gr_period_id;
        $this->current_session_id =   $current_session_id;
//        $this->type =   $type;

    }

    public function collection(Collection $rows)
    {
        $headers  =  $rows[0];
        foreach ($rows as $key => $row) {
            if ($key <> 0) {
                $studentID =   Login::where(['unique_id'=>$row[2]])->first(['user_id']);
                if ($studentID) {
                    $stdId  =   $studentID->user_id;
                    $std    =   AdmittedStudent::findOrFail($stdId,['section_id']);
                    if ($std->section_id==$this->sec_id) {
                        foreach ($row as $k => $cell) {
                            if ($k > 3 && $k <= 9 && (!empty($cell))) {
                                if ($k == 4 || $k == 5) {
                                    $checkStdGpAtten = StudentGpAttendance::where([
                                        'acc_sess_id' => $this->current_session_id,
                                        'gp_id' => $this->gr_period_id,
                                        'std_id' => $stdId,
                                    ])->first();
                                    if ($checkStdGpAtten) {
                                        if ($k == 4) {
                                            $checkStdGpAtten->present_days = $cell;
                                            $sectionAtten = SectionGpAttendance::where([
                                                'acc_sess_id' => $this->current_session_id,
                                                'gp_id' => $this->gr_period_id,
                                                'section_id' => $this->sec_id
                                            ])->first();
                                            if ($sectionAtten) {
                                                if ($sectionAtten->total_work_days <> null) {
                                                    $checkStdGpAtten->present_percentage = ($cell / $sectionAtten->total_work_days) * 100;
                                                }
                                            }

                                        }
                                        if ($k == 5) {
                                            $checkStdGpAtten->comment = $cell;
                                        }
                                        $checkStdGpAtten->update();
                                    } else {
                                        $newAttendance = new StudentGpAttendance();
                                        $newAttendance->acc_sess_id = $this->current_session_id;
                                        $newAttendance->gp_id = $this->gr_period_id;
                                        $newAttendance->std_id = $stdId;
                                        if ($k == 4) {
                                            $newAttendance->present_days = $cell;
                                            $sectionAtten = SectionGpAttendance::where([
                                                'acc_sess_id' => $this->current_session_id,
                                                'gp_id' => $this->gr_period_id,
                                                'section_id' => $this->sec_id
                                            ])->first();
                                            if ($sectionAtten) {
                                                if ($sectionAtten->total_work_days <> null) {
                                                    $newAttendance->present_percentage = ($cell / $sectionAtten->total_work_days) * 100;
                                                }
                                            }

                                        }
                                        if ($k == 5) {
                                            $newAttendance->comment = $cell;
                                        }
                                        $newAttendance->save();
                                    }
                                }
                                if ($k == 6 || $k == 7 || $k == 8 || $k == 9) {
                                    $checkStdGpResult = StudentGpResult::where([
                                        'acc_sess_id' => $this->current_session_id,
                                        'gp_id' => $this->gr_period_id,
                                        'std_id' => $stdId,
                                        'section_id' => $this->sec_id,
                                    ])->first();
                                    if ($checkStdGpResult) {
                                        if ($k == 6) {
                                            $checkStdGpResult->cls_teacher_remark = $cell;
                                        }
                                        if ($k == 7) {
                                            if ($cell == "pass" || $cell == "fail") {
                                                $checkStdGpResult->status = $cell;
                                            }
                                        }
                                        if ($k == 8) {
                                            $checkStdGpResult->result_remark = $cell;
                                        }
                                        /*if ($k == 9){
                                            $checkStdGpResult->cls_teacher_remark   =   $cell;
                                        }*/
                                        $checkStdGpResult->update();

                                    } else {
                                        $checkStdGpResult = new StudentGpResult();
                                        $checkStdGpResult->acc_sess_id = $this->current_session_id;
                                        $checkStdGpResult->gp_id = $this->gr_period_id;
                                        $checkStdGpResult->std_id = $stdId;
                                        $checkStdGpResult->section_id = $this->sec_id;
                                        if ($k == 6) {
                                            $checkStdGpResult->cls_teacher_remark = $cell;
                                        }
                                        if ($k == 7) {
                                            $checkStdGpResult->status = $cell;
                                        }
                                        if ($k == 8) {
                                            $checkStdGpResult->result_remark = $cell;
                                        }
                                        $checkStdGpResult->save();
                                    }
                                }

                            }
                            if ($k > 9 && (!empty($cell))) {
                                if ($k % 2 == 0) {
                                    $GradePeriod = GradePeriod::where([
                                        'id' => $this->gr_period_id,
                                        'acc_session_id' => $this->current_session_id,
                                    ])->first();
                                    $SkillType = SkillType::where([
                                        'gr_setup_id' => $GradePeriod->gr_setup_id,
                                    ])->first();

                                    $checkSkillElement = DB::table('skills as sk')
                                        ->join('skill_elements as se','sk.id','=','se.skill_id')
                                        ->join('skill_sections as ss','sk.id','=','ss.skill_id')
                                        ->where([
                                            'sk.grade_setup_id'    =>  $GradePeriod->gr_setup_id,
                                            'sk.skill_type_id'    =>  $SkillType->id,
                                            'sk.acc_sess_id'    =>  $this->current_session_id,
                                            'se.element' => $headers[$k],
                                            'ss.acc_sess_id' => $this->current_session_id,
                                            'ss.section_id' => $this->sec_id,
                                            'ss.gp_id' => $this->gr_period_id,
                                            'ss.deleted_at'   =>  null,
                                            'sk.deleted_at'   =>  null,
                                        ])->first(['se.*','sk.id as sk_id']);
//dd($checkSkillElement);

                                    /*$checkSkillElement = SkillElement::where([
                                        'element' => $headers[$k]
                                    ])->first();*/
                                    if ($checkSkillElement) {
                                        $skillSection = SkillSection::where([
                                            'acc_sess_id' => $this->current_session_id,
                                            'section_id' => $this->sec_id,
                                            'skill_id' => $checkSkillElement->sk_id,
                                            'gp_id' => $this->gr_period_id
                                        ])->first();
                                       //dd($this->current_session_id,$this->sec_id,$checkSkillElement->skill_id,$this->gr_period_id);
                                        if ($skillSection) {
                                           // print_r($headers[$k]);
                                            $skillStd = SkillStudent::where([
                                                'skill_section_id' => $skillSection->id,
                                                'std_id' => $stdId,
                                                'ele_id' => $checkSkillElement->id
                                            ])->first();
                                            if ($skillStd) {
                                                if ($cell<=$checkSkillElement->max) {
                                                    $skillStd->result = $cell;
                                                    $check_grade    =   GradeValue::where('min_value','<=', $cell)
                                                        ->where('max_value','>=', $cell)
                                                        ->where('grade_id','=', $checkSkillElement->scale_id)
                                                        ->first(['grade_point','grade_letter']);
                                                    if ($check_grade){
                                                        $skillStd->result_grade =   $check_grade->grade_letter;
                                                    }
                                                    else{
                                                        $skillStd->result_grade =   "N/A";
                                                    }
                                                }
                                                if($row[$k+1]) {
                                                    $skillStd->comment = $row[$k + 1];
                                                }
                                                else{
                                                    $skillStd->comment = "";
                                                }
                                                $skillStd->update();

                                            } else {
                                                $newSkillStudent    =   new SkillStudent();
                                                $newSkillStudent->skill_section_id  =   $skillSection->id;
                                                $newSkillStudent->std_id            =   $stdId;
                                                $newSkillStudent->ele_id            =   $checkSkillElement->id;
                                                if ($cell<=$checkSkillElement->max) {
                                                    $newSkillStudent->result = $cell;
                                                    $check_grade    =   GradeValue::where('min_value','<=', $cell)
                                                        ->where('max_value','>=', $cell)
                                                        ->where('grade_id','=', $checkSkillElement->scale_id)
                                                        ->first(['grade_point','grade_letter']);
                                                    if ($check_grade){
                                                        $newSkillStudent->result_grade =   $check_grade->grade_letter;
                                                    }
                                                    else{
                                                        $newSkillStudent->result_grade =   "N/A";
                                                    }
                                                }

                                                if($row[$k+1]) {
                                                    $newSkillStudent->comment           =   $row[$k+1];
                                                }
                                                else{
                                                    $newSkillStudent->comment           =   "";
                                                }
                                                $newSkillStudent->save();

                                            }
                                        }
                                    }
                                }
                            }
                        }
                        $this->saved++;
                    }
                }
            }
        }
//        dd($rows);
    }
    public function getRowCount(): int{
        return $this->saved;
    }

    public function getNotSavedCount(): array {
        return $this->notSaved;
    }
}

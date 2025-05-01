<?php

namespace App\Exports;

use App\Login;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AssessmentGradings\Assessment;
use App\models\AssessmentGradings\AssessmentClassSubjectLink;
use App\models\AssessmentGradings\GradeValue;
use App\models\AssessmentGradings\SectionGpAttendance;
use App\models\AssessmentGradings\SkillElement;
use App\models\AssessmentGradings\SkillSection;
use App\models\AssessmentGradings\SkillStudent;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\AssessmentGradings\StudentGpAttendance;
use App\models\AssessmentGradings\StudentGpResult;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\GroupType;
use App\models\LMS\LMSAssignment;
use App\models\LMS\LMSQuiz;
use App\models\LMS\LMSWorkshop;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Subject;
use App\Services\MyHelper;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CoscholasticExport implements FromCollection, WithHeadings {
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $type;
    protected $currentSessionId;
    protected $sec_id;
    protected $gr_period_id;
    public function __construct($type,$currentSessionId,$sec_id,$gr_period_id)
    {
        $this->type = $type;
        $this->currentSessionId = $currentSessionId;
        $this->sec_id = $sec_id;
        $this->gr_period_id = $gr_period_id;
        $this->allSkills  =   SkillSection::where([
            'acc_sess_id'   =>  $currentSessionId,
            'section_id'    =>  $sec_id,
            'gp_id'         =>  $gr_period_id
        ])->get();
        $this->allElements  =   [];
//        dd($this->allSkills);
        foreach ($this->allSkills as $skill){
            $allElms    =   SkillElement::where([
                'skill_id'  =>  $skill->skill_id
            ])->get(['element']);
            foreach ($allElms as $ele){
                $this->allElements[]    =   $ele;
//                dd($this->allElements);
            }
        }
//        dd($this->allElements);
    }
    public function collection()
    {
        if ($this->type=="sample"){

        }
        else if ($this->type=="section") {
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
                $sl =   0;
                foreach ($studentFirstName as $key=>$std) {

                    $check  =   Login::where([
                        'user_type' =>  "student",
                        'user_id'   =>  $std->student_id
                    ])->first(['unique_id','status']);
//                dd($check);
                    if ($check) {
                        if ($check->status == "active") {
                            $studentFirstName[$key]->sl  =   0;
                            $rollNumber = MyHelper::singleUserDetail($std->student_id, "student");
                            $studentFirstName[$key]->roll_number = $rollNumber['roll_number'];
                            if ($check) {
                                $studentFirstName[$key]->unique_id = $check->unique_id;
                            }
                            $studentFirstName[$key]->name = MyHelper::getUserDetail("student", $std->student_id);

//                            dd($this->currentSessionId);
                            $checkStdGpAtten = StudentGpAttendance::where([
                                'acc_sess_id' => $this->currentSessionId,
                                'gp_id' => $this->gr_period_id,
                                'std_id' => $std->student_id,
                            ])->first();
                            if ($checkStdGpAtten) {
//                                dd('aa');
                                $studentFirstName[$key]->present_days   =  $checkStdGpAtten->present_days;
                                $studentFirstName[$key]->comment   =  $checkStdGpAtten->comment;

                            }
                            else{
                                $studentFirstName[$key]->present_days   =  "";
                                $studentFirstName[$key]->comment   =  "";
//                                dd($this->currentSessionId,$this->gr_period_id,$std->student_id);
                            }
//                            dd($this->currentSessionId);
                            $checkStdGpResult = StudentGpResult::where([
                                'acc_sess_id' => $this->currentSessionId,
                                'gp_id' => $this->gr_period_id,
                                'std_id' => $std->student_id,
                                'section_id' => $this->sec_id,
                            ])->first();
                            if ($checkStdGpResult) {
                                $studentFirstName[$key]->cls_teacher_remark =   $checkStdGpResult->cls_teacher_remark;
                                $studentFirstName[$key]->status =   $checkStdGpResult->status;
                                $studentFirstName[$key]->result_remark =   $checkStdGpResult->result_remark;
                                $studentFirstName[$key]->mbit =   '';

                            }
                            else{
                                $studentFirstName[$key]->cls_teacher_remark =   "";
                                $studentFirstName[$key]->status =   "";
                                $studentFirstName[$key]->result_remark =   "";
                                $studentFirstName[$key]->mbit =   '';
                            }
                            foreach ($this->allElements as $ele){
                                $checkSkillElement = SkillElement::where([
                                    'element' => $ele->element
                                ])->first();
                                if ($checkSkillElement) {
                                    $skillSection = SkillSection::where([
                                        'acc_sess_id' => $this->currentSessionId,
                                        'section_id' => $this->sec_id,
                                        'skill_id' => $checkSkillElement->skill_id,
                                        'gp_id' => $this->gr_period_id
                                    ])->first();
                                    if ($skillSection) {
                                        $skillStd = SkillStudent::where([
                                            'skill_section_id' => $skillSection->id,
                                            'std_id' => $std->student_id,
                                            'ele_id' => $checkSkillElement->id
                                        ])->first();
                                        $eleName    =   $ele->element;
                                        $eleNameComment    =   $ele->element." Comment";
                                        if ($skillStd) {
                                            $studentFirstName[$key]->$eleName =   $skillStd->result;
                                            $studentFirstName[$key]->$eleNameComment =   $skillStd->comment;

                                        } else {
                                            $studentFirstName[$key]->$eleName =   "";
                                            $studentFirstName[$key]->$eleNameComment =   "";
                                        }
                                    }
                                }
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
                }
            $allstudent[] = $studentFirstName;
            $allstudents = [];

            foreach ($allstudent  as $stu){
                foreach ($stu  as $key_std=>$student){
                    $allstudents[] = $student;
                }
            }
//            dd($allstudents);
            $names = array();
            foreach ($allstudents as $key => $val) {
                $names[$key] = $val->roll_number;
            }

            array_multisort($names, SORT_ASC, $allstudents);
            foreach ($allstudents as $key=>$std){
                 $sl++;
                $allstudents[$key]->sl  =   $sl;
            }
//            dd($allstudents);
            return collect($allstudents);

        }
        else if ($this->type=="classwise_data") {


        }
        else if ($this->type=="sample_classwise_data") {


        }
        else{
            dd('other');
        }
    }

    public function headings(): array{
        $myHeaders  =  ['Sl No.','Roll Number','Unique Id','Name','Attendance Days','Attendance Remark','Class Teacher Remark','Result','Result Remark','MBTI Type'];
        foreach ($this->allElements as $ele){
            $myHeaders[]    =   $ele->element;
            $myHeaders[]    =   $ele->element." Comment";
        }

        return $myHeaders;
    }
}

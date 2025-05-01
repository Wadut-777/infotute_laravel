<?php

namespace App\Exports;

use App\Login;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\Clas;
use App\models\Parents\ParentGuardian;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\Services\MyHelper;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsExport implements FromCollection, WithHeadings {
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $sample;
    public function __construct($sample,$dyIds,$currentSessionId){
        $this->sample  =  $sample;
        $this->currentSessionId  =  $currentSessionId;
        $type  =  "student";
        if ($dyIds<>null){
            $this->exportDyFields  =  DB::table('group_types as gt')
                ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
                ->join('field_types as ft', 'ft.id', '=', 'df.field_type_id')
                ->where([
                    ['gt.group_type','=',$type],
                    ['ft.field_type','<>','file'],
                    ['gt.deleted_at', '=', null],
                    ['dg.deleted_at', '=', null],
                ])
                ->whereIn('df.id',$dyIds)
                ->select('df.id as dy_field_id','df.label_name as dy_field_name','fv.validator_name as validation','ft.field_type as type','df.field_id')
                ->get();
//            dd($this->exportDyFields);
            //dd($this->exportDyFields);
        }
        else {
//            dd('ww');
            $allDynamicFieldsRequired = DB::table('group_types as gt')
                ->join('dynamic_groups as dg', 'gt.id', '=', 'dg.group_type_id')
                ->join('dynamic_fields as df', 'dg.id', '=', 'df.dynamic_group_id')
                ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
                ->join('field_types as ft', 'ft.id', '=', 'df.field_type_id')
                ->where([
                    ['gt.group_type', '=', $type],
                    ['fv.validator_name', '=', 'required'],
                    ['ft.field_type', '<>', 'file'],
                    ['df.deleted_at', '=', null],
                    ['gt.deleted_at', '=', null],
                    ['dg.deleted_at', '=', null],
                    ['fv.deleted_at', '=', null],
                    ['ft.deleted_at', '=', null],
                ])
                ->select('df.id as dy_field_id', 'df.label_name as dy_field_name', 'fv.validator_name as validation', 'ft.field_type as type', 'df.field_id')
                ->get();

            $selectedDyFields = DB::table('group_types as gt')
                ->join('dynamic_groups as dg', 'gt.id', '=', 'dg.group_type_id')
                ->join('dynamic_fields as df', 'dg.id', '=', 'df.dynamic_group_id')
                ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
                ->join('import_export_dynamic_fields as ie', 'df.id', '=', 'ie.dynamic_field_id')
                ->join('field_types as ft', 'ft.id', '=', 'df.field_type_id')
                ->where([
                    ['gt.group_type', '=', $type],
                    ['fv.validator_name', '=', 'optional'],
                    ['ft.field_type', '<>', 'file'],
                    ['df.deleted_at', '=', null],
                    ['gt.deleted_at', '=', null],
                    ['dg.deleted_at', '=', null],
                    ['fv.deleted_at', '=', null],
                    ['ft.deleted_at', '=', null],
                ])
                ->select('df.id as dy_field_id', 'df.label_name as dy_field_name', 'fv.validator_name as validation', 'ft.field_type as type', 'df.field_id')
                ->get();
            //dd($allDynamicFieldsRequired);
            $this->exportDyFields = $allDynamicFieldsRequired->merge($selectedDyFields);
        }
    }

    public function collection(){
        if ($this->sample=="sample"){
//            $allStudents  =  AdmittedStudent::where('status','active')->limit(2)->get(['id','section_id','parent_id']);
            $allStudents  =  AdmittedStudent::join('academic_student_sessions as ass','admitted_students.id','=','ass.student_id')
                ->where([
                    'ass.session_id'    =>  $this->currentSessionId,
                    'ass.deleted_at'    =>  null,
                    'admitted_students.deleted_at'    =>  null,
                    'admitted_students.status'    =>  "active"
                ])->limit(2)->get(['admitted_students.id','admitted_students.section_id','admitted_students.parent_id']);
        }
        else{
//            $allStudents2  =  AdmittedStudent::where('status','active')->get(['id','section_id','parent_id']);
            $allStudents  =  AdmittedStudent::join('academic_student_sessions as ass','admitted_students.id','=','ass.student_id')
                ->where([
                    'ass.session_id'    =>  $this->currentSessionId,
                    'ass.deleted_at'    =>  null,
                    'admitted_students.deleted_at'    =>  null,
                    'admitted_students.status'    =>  "active"
                ])->get(['admitted_students.id','admitted_students.section_id','admitted_students.parent_id']);
            /*$allStudents    =   DB::table('admitted_students as adm')
                                ->join('academic_student_sessions as ass','adm.id','=','ass.student_id')
                                ->where([
                                    'ass.session_id'    =>  $this->currentSessionId,
                                    'ass.deleted_at'    =>  null,
                                    'adm.deleted_at'    =>  null,
                                    'adm.status'    =>  "active"
                                ])->get(['adm.id','adm.section_id','adm.parent_id']);*/
//            dd($allStudents2,$allStudents1);
        }

        foreach ($this->exportDyFields as $k=>$field){
            foreach ($allStudents as $key=>$stud){
                $sectionName  =  Section::findOrFail($stud->section_id,['name','classId','code']);
                $className    =  Clas::findOrFail($sectionName->classId,['name','type','type_id','code']);
                $parent_detail  =  null;
                if ($stud->parent_id<>null) {
                    $parent_detail = ParentGuardian::findOrFail($stud->parent_id, ['father_name','mother_name','email','mobile','user_id']);
//                    $allStudents[$key]['parent id'] = $parent_detail->user_id;
                }
                else{
                    $allStudents[$key]['parent id'] =  null;
                }
                $allStudents[$key]['unique_id']  =  MyHelper::retrieveUniqueId('student',$stud->id);
                $allStudents[$key]['section_code']  =  $sectionName->code;
                $allStudents[$key]['class_code']    =  $className->code;

                $myCourse   =  null;
                $mySpecial  =  null;
                if ($className=="course"){
                    $myCou  =  AcademicCourse::findOrFail($className->type_id,['name','short_code']);
                    $myCourse  =  $myCou->short_code;
                }
                else if ($className=="specialization"){
                    $mySpe =  AcademicSpecialization::findOrFail($className->type_id,['name','short_code']);
                    $mySpecial  =  $mySpe->short_code;
                }
                else if ($className=="school"){}
                else{
                    //dd('other then course & specialization');
                }
                $allStudents[$key]['course_code']            =  $myCourse;
                $allStudents[$key]['specialization_code']    =  $mySpecial;
                $myField  =  $field->dy_field_id;
                if (($field->field_id=="parent_father_name")||($field->field_id=="parent_mother_name")||($field->field_id=="parent_email")||($field->field_id=="parent_phone")){
                    if ($stud->parent_id<>null){
                        //$parent_detail  =  ParentGuardian::findOrFail($stud->parent_id,['father_name','mother_name','email','mobile','user_id']);
                        if ($field->field_id=="parent_father_name"){
                            $allStudents[$key]->$myField  =  $parent_detail->father_name;
                        }
                        elseif ($field->field_id=="parent_mother_name"){
                            $allStudents[$key]->$myField  =  $parent_detail->mother_name;
                        }
                        elseif ($field->field_id=="parent_email"){
                            $allStudents[$key]->$myField  =  $parent_detail->email;
                        }
                        elseif ($field->field_id=="parent_phone"){
                            $allStudents[$key]->$myField  =  $parent_detail->mobile;
                        }
                        else{ dd('parent other');  }
                    }
                    else{
                        $allStudents[$key]->$myField  =  '';
                    }
                }
                else{
                    $allStudents[$key]->$myField  =  MyHelper::dyFieldValue('student',$stud->id,$field->dy_field_id,$field->type);
                }
                //unset($allStudents[$key]->id);
                //unset($allStudents[$key]->section_id);
            }
        }
        //dd($allStudents,$exportDyFields);
        //dd($allStudents);
        foreach ($allStudents as $k=>$v){
            $login  =   Login::where([
                'user_type' =>  "student",
                'user_id'   =>  $v->id
            ])->first();
            if ($login) {
                if ($login->status == "active") {
                    unset($allStudents[$k]->id);
                    unset($allStudents[$k]->section_id);
                    unset($allStudents[$k]->parent_id);
                } else {
                    unset($allStudents[$k]);
                }
            }
            else{
                unset($allStudents[$k]->id);
            }
        }
        //dd($allStudents);
        return $allStudents;
    }
    public function headings(): array{
        $myHeaders  =  ['unique_id','section_code','class_code','course_code','specialization_code'];
        //$myHeaders  =  ['id','roll','section_id','par_id','parent id','section_name','class_name','course_name','specialization_name'];
        foreach ($this->exportDyFields as $ex){
            $myHeaders[]  =  $ex->dy_field_name;

        }
        return $myHeaders;
    }
}

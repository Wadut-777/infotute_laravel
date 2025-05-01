<?php

namespace App\Exports;

use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\Clas;
use App\models\PreAdmissions\PreAdmissionSubmission;
use App\models\Section;
use App\Services\MyHelper;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PreAdmissionExport implements FromCollection, WithHeadings {
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $sample;
    public function __construct($sample,$dyIds){
        $this->sample  =  $sample;
        $type  =  "Pre-Admission";
        if ($dyIds<>null){
            $this->exportDyFields  =  DB::table('group_types as gt')
                ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
                ->join('field_types as ft', 'ft.id', '=', 'df.field_type_id')
                ->where([
                    ['gt.group_type','=',$type],
                    ['ft.field_type','<>','file'],
                    ['df.deleted_at', '=', null],
                    ['gt.deleted_at', '=', null],
                    ['dg.deleted_at', '=', null],
                    ['fv.deleted_at', '=', null],
                    ['ft.deleted_at', '=', null],
                ])
                ->whereIn('df.id',$dyIds)
                ->select('df.id as dy_field_id','df.label_name as dy_field_name','fv.validator_name as validation','ft.field_type as type','df.field_id')
                ->get();
            //dd($this->exportDyFields);
        }
        else {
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
            $this->exportDyFields = $allDynamicFieldsRequired->merge($selectedDyFields);
            //dd($this->exportDyFieldss);
        }
    }

    public function collection(){
        if ($this->sample=="sample"){
            $allStudents  =  PreAdmissionSubmission::limit(2)->get(['id','pre_admission_no','section_id','status']);
        }
        else{
            $allStudents  =  PreAdmissionSubmission::all(['id','pre_admission_no','section_id','status']);
        }
            foreach ($this->exportDyFields as $k=>$field){
                foreach ($allStudents as $key=>$stud){
                    $allStudents[$key]['status']        =  $stud->status;
                    $sectionName  =  Section::findOrFail($stud->section_id,['name','classId']);
                    $className    =  Clas::findOrFail($sectionName->classId,['name','type','type_id']);

                    $allStudents[$key]['section_name']  =  $sectionName->name;
                    $allStudents[$key]['class_name']    =  $className->name;

                    $myCourse   =  null;
                    $mySpecial  =  null;
                    if ($className=="course"){
                        $myCou  =  AcademicCourse::findOrFail($className->type_id,['name']);
                        $myCourse  =  $myCou->name;
                    }
                    else if ($className=="specialization"){
                        $mySpe =  AcademicSpecialization::findOrFail($className->type_id,['name']);
                        $mySpecial  =  $mySpe->name;
                    }
                    else if ($className=="school"){}
                    else{
                        //dd('other then course & specialization');
                    }
                    $allStudents[$key]['course_name']            =  $myCourse;
                    $allStudents[$key]['specialization_name']    =  $mySpecial;
                    $myField  =  $field->dy_field_id;
                    $allStudents[$key]->$myField  =  MyHelper::dyFieldValue('pre-admission',$stud->id,$field->dy_field_id,$field->type);
                }
            }
            foreach ($allStudents as $k=>$v){
                unset($allStudents[$k]->id);
                unset($allStudents[$k]->section_id);
                unset($allStudents[$k]->parent_id);
            }
            //dd($allStudents);
            return $allStudents;
    }

    public function headings(): array{
        $myHeaders  =  ['Pre Admission No','status','section_name','class_name','course_name','specialization_name'];
        foreach ($this->exportDyFields as $ex){
            $myHeaders[]  =  $ex->dy_field_name;

        }
        return $myHeaders;
    }
}

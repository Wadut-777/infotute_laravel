<?php

namespace App\Exports;

use App\models\Section;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TeacherExport implements FromCollection, WithHeadings {
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $sample;
    public function __construct($sample,$dyIds){
        $this->sample  =  $sample;
        $type  =  "teacher";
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

    public function collection()
    {
        if ($this->sample=="sample"){
            $allTeachers  =  Teacher::limit(2)->get(['id']);
        }
        else{
            $allTeachers  =  Teacher::all(['id']);
        }
        foreach ($this->exportDyFields as $k=>$field){
            foreach ($allTeachers as $key=>$teacher){
                $allTeachers[$key]['unique_id']  =  MyHelper::retrieveUniqueId('teacher',$teacher->id);
                $myField  =  $field->dy_field_id;
                $allTeachers[$key]->$myField  =  MyHelper::dyFieldValue('teacher',$teacher->id,$field->dy_field_id,$field->type);
            }
        }
        foreach ($allTeachers as $k=>$v){
            unset($allTeachers[$k]->id);
        }
        //dd($allTeachers);
        return $allTeachers;
    }

    public function headings(): array{
        $myHeaders  =  ['unique_id'];
        foreach ($this->exportDyFields as $ex){
            $myHeaders[]  =  $ex->dy_field_name;

        }
        return $myHeaders;
    }
}

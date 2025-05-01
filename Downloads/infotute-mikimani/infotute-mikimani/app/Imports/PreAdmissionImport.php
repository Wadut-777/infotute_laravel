<?php

namespace App\Imports;

use App\models\FieldOption;
use App\models\PreAdmissions\PreAdmissionSubmission;
use App\models\PreAdmissions\PreAdmissionValueData;
use App\models\Section;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class PreAdmissionImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    private $count     =  0;
    private $notSaved  =  [];

    protected $det;
    public function __construct($det){
        $this->det  =  $det;
    }

    public function collection(Collection $rows){
        $type  =  "pre-admission";
        $headers  =  $rows[0];
        //dd($headers);
        foreach ($headers as $hk=>$header){
            if (($hk>5)&&(!empty($header))){
                //dd($type,$header);
                $dyFiDetail  =  DB::table('group_types as gt')
                    ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                    ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                    ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
                    ->where([
                        ['gt.group_type','=',$type],
                        ['df.label_name','=',$header],
                    ])
                    ->select('df.id as dy_field_id','df.label_name','ft.field_type','df.field_id')
                    ->first();
                $headers[$hk]  =  $dyFiDetail;
            }
        }
        foreach($headers as $key => $value){
            if(empty($value)){
                unset($headers[$key]);
            }
        }
        //dd($headers);
        foreach ($rows as $key=>$row){
            if ($key<>0){
                //dd($row);
                //static
                $pre_admission_no  =  $row[0];
                if ($pre_admission_no<>'') {
                    if ((!PreAdmissionSubmission::where('pre_admission_no', $pre_admission_no)->exists())&&($this->det=="fresh")) {
                        $newPreAdmission = new PreAdmissionSubmission;
                        $newPreAdmission->pre_admission_no = $row[0];
                        $newPreAdmission->status = $row[1];
                        $sectionId = Section::where([
                            ['name', '=', $row[2]]
                        ])->first();
                        $newPreAdmission->section_id = $sectionId->id;
                        //dd($newPreAdmission);
                        $newPreAdmission->save();
                        ++$this->count;

                        foreach ($row as $k => $cell) {
                            if (($k > 5)&&(!empty($cell))) {
                                $field_type = $headers[$k]->field_type;
                                $field_id = $headers[$k]->field_id;
                                $dy_field_id = $headers[$k]->dy_field_id;

                                if (($field_type == "text") || ($field_type == "textarea")) {
                                    $saveDyVa = new PreAdmissionValueData;
                                    $saveDyVa->pre_admission_id = $newPreAdmission->id;
                                    $saveDyVa->dynamic_field_id = $dy_field_id;
                                    $saveDyVa->value = $cell;
                                    $saveDyVa->save();
                                } else if (($field_type == "radio") || ($field_type == "select")) {
                                    if ($cell <> '') {
                                        $optionId = FieldOption::where([
                                            ['dynamic_field_id', '=', $dy_field_id],
                                            ['option_name', '=', $cell]
                                        ])->first();
                                        $saveDyVa = new PreAdmissionValueData;
                                        $saveDyVa->pre_admission_id = $newPreAdmission->id;
                                        $saveDyVa->dynamic_field_id = $dy_field_id;
                                        if ($optionId <> null) {
                                            $saveDyVa->value = $optionId->id;
                                        } else {
                                            $saveDyVa->value = null;
                                        }
                                        $saveDyVa->save();
                                    }
                                } else if ($field_type == "checkbox") {
                                    if ($cell <> '') {
                                        $allValues = explode(',', $cell);
                                        foreach ($allValues as $kv => $val) {
                                            $optionId = FieldOption::where([
                                                ['dynamic_field_id', '=', $dy_field_id],
                                                ['option_name', '=', $val]
                                            ])->first();
                                            $saveDyVa = new PreAdmissionValueData;
                                            $saveDyVa->pre_admission_id = $newPreAdmission->id;
                                            $saveDyVa->dynamic_field_id = $dy_field_id;
                                            if ($optionId <> null) {
                                                $saveDyVa->value = $optionId->id;
                                            } else {
                                                $saveDyVa->value = null;
                                            }
                                            $saveDyVa->save();
                                        }
                                    }
                                } else {
                                    dd('other field');
                                }

                            }
                        }
                    }
                    else {
                        if ($this->det=="fresh"){
                            $this->notSaved[] = ++$key;
                        }
                        elseif ($this->det=="partial"){
                            $preDetail  =  PreAdmissionSubmission::where('pre_admission_no', $pre_admission_no)->first();
                            ++$this->count;
                            foreach ($row as $k => $cell) {
                                if (($k > 5) &&(!empty($cell))) {
                                    $field_type   =  $headers[$k]->field_type;
                                    $field_id     =  $headers[$k]->field_id;
                                    $dy_field_id  =  $headers[$k]->dy_field_id;

                                    if (($field_type == "text") || ($field_type == "textarea")) {
                                        $check  =  PreAdmissionValueData::where([
                                            ['pre_admission_id'  ,'=',  $preDetail->id],
                                            ['dynamic_field_id'  ,'=',  $dy_field_id],
                                        ])->first();
                                        if ($check){
                                            if ($check->value<>$cell){
                                                $check->value  =  $cell;
                                                $check->update();
                                            }
                                        }
                                        else{
                                            $saveDyVa = new PreAdmissionValueData;
                                            $saveDyVa->pre_admission_id  =  $preDetail->id;
                                            $saveDyVa->dynamic_field_id  =  $dy_field_id;
                                            $saveDyVa->value             =  $cell;
                                            $saveDyVa->save();
                                        }
                                    } else if (($field_type == "radio") || ($field_type == "select")) {
                                        if ($cell <> '') {
                                            $optionId = FieldOption::where([
                                                ['dynamic_field_id', '=', $dy_field_id],
                                                ['option_name', '=', $cell]
                                            ])->first();
                                            $check  =  PreAdmissionValueData::where([
                                                ['pre_admission_id'  ,'=',  $preDetail->id],
                                                ['dynamic_field_id'  ,'=',  $dy_field_id],
                                            ])->first();
                                            if ($check){
                                                if ($check->value<>$optionId->id){
                                                    $check->value  =  $cell;
                                                    $check->update();
                                                }
                                            }
                                            else{
                                                $saveDyVa = new PreAdmissionValueData;
                                                $saveDyVa->pre_admission_id  =  $preDetail->id;
                                                $saveDyVa->dynamic_field_id  =  $dy_field_id;
                                                if ($optionId <> null) {
                                                    $saveDyVa->value  =  $optionId->id;
                                                } else {
                                                    $saveDyVa->value  =  null;
                                                }
                                                $saveDyVa->save();
                                            }
                                        }
                                    } else if ($field_type == "checkbox") {
                                        if ($cell <> '') {
                                            $allValues = explode(',', $cell);
                                            foreach ($allValues as $kv => $val) {
                                                $optionId = FieldOption::where([
                                                    ['dynamic_field_id', '=', $dy_field_id],
                                                    ['option_name', '=', $val]
                                                ])->first();
                                                $check  =  PreAdmissionValueData::where([
                                                    ['pre_admission_id'  ,'=',  $preDetail->id],
                                                    ['dynamic_field_id'  ,'=',  $dy_field_id],
                                                ])->first();
                                                if ($check){
                                                    if ($check->value<>$optionId->id){
                                                        $check->value  =  $cell;
                                                        $check->update();
                                                    }
                                                }
                                                else{
                                                    $saveDyVa  =  new PreAdmissionValueData;
                                                    $saveDyVa->pre_admission_id  =  $preDetail->id;
                                                    $saveDyVa->dynamic_field_id  =  $dy_field_id;
                                                    if ($optionId <> null) {
                                                        $saveDyVa->value  =  $optionId->id;
                                                    } else {
                                                        $saveDyVa->value  =  null;
                                                    }
                                                    $saveDyVa->save();
                                                }
                                            }
                                        }
                                    } else {
                                        dd('other field');
                                    }
                                }
                            }
                        }
                        else{dd('other');}
                    }
                }
                else {
                    $this->notSaved[] = ++$key;
                }
            }
        }
        //dd('success');
    }

    public function getRowCount(): int{
        return $this->count;
    }

    public function getNotSavedCount(): array {
        return $this->notSaved;
    }
}

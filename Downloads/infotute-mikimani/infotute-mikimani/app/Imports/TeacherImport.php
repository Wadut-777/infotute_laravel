<?php

namespace App\Imports;

use App\Login;
use App\models\FieldOption;
use App\models\Students\AdmittedStudent;
use App\models\Teachers\Teacher;
use App\models\Teachers\TeacherInsert;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class TeacherImport implements ToCollection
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
//        dd($rows);
        $type  =  "teacher";
        $headers  =  $rows[0];
        //dd($headers);
        foreach ($headers as $hk=>$header){
            if (($hk>0)&&(!empty($header))){
                //dd($type,$header);
                $dyFiDetail  =  DB::table('group_types as gt')
                    ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                    ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                    ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
                    ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                    ->where([
                        ['gt.group_type','=',$type],
                        ['df.label_name','=',$header],
                    ])
                    ->select('df.id as dy_field_id','df.label_name','ft.field_type','df.field_id','fr.rule_type')
                    ->first();
                if ($dyFiDetail==null){
                    DB::rollBack();
                    return redirect()->back()->with('error',"Invalid Column Name: $header");
                }
                $headers[$hk]  =  $dyFiDetail;
            }
        }
        foreach($headers as $key => $value){
            if(empty($value)){
                unset($headers[$key]);
            }
        }
//        dd($rows);
        foreach ($rows as $key=>$row){
            if ($key<>0){
//                dd($row);
                //static
                //$teacher_id  =  $row[0];

                $check_phone  =     null;
                foreach ($row as $k => $cell) {
                    if (($k > 0)&&(!empty($cell))) {
                        $field_id    =  $headers[$k]->field_id;
                        if ($field_id == "teacher_phone") {
//                            dd($cell,'aaaa');
                            $check_phone    =   $cell;

                        }
                    }
                }

                $exists =   false;
                if ($check_phone<>null) {
                    if (DB::table('parents')->where(['mobile' => $check_phone, 'deleted_at' => null])->exists()) {
                        $exists =   true;
                    }
                    $teacher = DB::table('dynamic_fields')
                        ->join('teacher_inserts', 'teacher_inserts.dynamic_field_id', 'dynamic_fields.id')
                        ->where(['teacher_inserts.value' => $check_phone])
                        ->first();

                    if ($teacher != null) {
                        $check = Teacher::where(['id' => $teacher->teacher_id, 'deleted_at' => null])->exists();
                        if ($check) {
                            $exists =   true;
                        }
                    }

                    $student = DB::table('dynamic_fields')
                        ->join('student_inserts', 'student_inserts.dynamic_field_id', 'dynamic_fields.id')
                        ->where(['student_inserts.value' => $check_phone])
                        ->first();

                    if ($student != null) {
                        $check = AdmittedStudent::where(['id' => $student->student_id, 'deleted_at' => null])->exists();
                        if ($check) {
                            $exists =   true;
                        }
                    }

                    $staff = DB::table('dynamic_fields')
                        ->join('dynamic_field_user_datas', 'dynamic_field_user_datas.dynamic_field_id', 'dynamic_fields.id')
                        ->where(['dynamic_field_user_datas.value' => $check_phone, 'dynamic_field_user_datas.deleted_at' => null])
                        ->exists();

                    if ($staff) {
                        $exists =   true;
                    }

                    $pre = DB::table('dynamic_fields')
                        ->join('dynamic_field_user_datas', 'dynamic_field_user_datas.dynamic_field_id', 'dynamic_fields.id')
                        ->where(['dynamic_field_user_datas.value' => $check_phone, 'dynamic_field_user_datas.deleted_at' => null])
                        ->exists();

                    if ($pre) {
                        $exists =   true;
                    }
                }

//                if ($teacher_id<>''){
                    if (($check_phone<>null)&&(!$exists)&&($this->det=="fresh")) {
                        $newTeacher = new Teacher;
                        $newTeacher->teacher_ID   =  null;
                        //dd($newTeacher);
                        $newTeacher->save();
                        ++$this->count;

                        foreach ($row as $k => $cell) {
                            if (($k >= 0)&&(!empty($cell))) {
//                                dd($headers[$k]);
                                $field_type   =  $headers[$k]->field_type;
                                $field_id     =  $headers[$k]->field_id;
                                $dy_field_id  =  $headers[$k]->dy_field_id;
                                $rule_type    =  $headers[$k]->rule_type;

                                if (($field_type == "text") || ($field_type == "textarea")) {
                                    if ($rule_type=="date"){
                                        $value  =   Carbon::now()->format('Y-m-d');
                                        if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$cell)) {
                                            $value  =   $cell;
                                        }
                                        else{
                                            DB::rollBack();
                                            $rowNo  =   $k+1;
                                            $cellNo =   $cell+1;
                                            return redirect()->back()->with('error',"Invalid $cellNo for row no: $rowNo");
                                        }
                                        $saveDyVa = new TeacherInsert;
                                        $saveDyVa->teacher_id        =  $newTeacher->id;
                                        $saveDyVa->dynamic_field_id  =  $dy_field_id;
                                        $saveDyVa->value             =  $value;
                                        $saveDyVa->save();
                                    }
                                    else{
                                        $saveDyVa = new TeacherInsert;
                                        $saveDyVa->teacher_id        =  $newTeacher->id;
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
                                        $saveDyVa = new TeacherInsert;
                                        $saveDyVa->teacher_id        =  $newTeacher->id;
                                        $saveDyVa->dynamic_field_id  =  $dy_field_id;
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
                                            $saveDyVa = new TeacherInsert;
                                            $saveDyVa->teacher_id        =  $newTeacher->id;
                                            $saveDyVa->dynamic_field_id  =  $dy_field_id;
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
                        $prefix_username = $check_phone;
                        $unique_id = MyHelper::uniqueIdForAll('teacher');
                        $newLogin = new Login;
                        $newLogin->username = $prefix_username;
                        $newLogin->password = bcrypt($prefix_username);
                        $newLogin->unique_id = $unique_id;
                        $newLogin->user_type = "teacher";
                        $newLogin->user_id = $newTeacher->id;
                        $newLogin->save();
                        //parent role
                        $newLogin->assignRole("teacher");
                    }
                    else{
                        if ($this->det=="fresh"){
                            $this->notSaved[] = ++$key;
                        }
                        elseif ($this->det=="partial"){
                            $unique_id  =   $row[0];
//                            dd($unique_id);
                            $login  =   Login::where([
                                'unique_id' =>  $unique_id
                            ])->first();
                            $teacherDetail  =  Teacher::where('id',$login->user_id)->first();
                            ++$this->count;
                            foreach ($row as $k => $cell) {
                                if (($k > 0) &&(!empty($cell))) {
                                    $field_type   =  $headers[$k]->field_type;
                                    $field_id     =  $headers[$k]->field_id;
                                    $dy_field_id  =  $headers[$k]->dy_field_id;

                                    if (($field_type == "text") || ($field_type == "textarea")) {
                                        $check  =  TeacherInsert::where([
                                            ['teacher_id'        ,'=',  $teacherDetail->id],
                                            ['dynamic_field_id'  ,'=',  $dy_field_id],
                                        ])->first();
                                        if ($check){
                                            if ($check->value<>$cell){
                                                $check->value  =  $cell;
                                                $check->update();
                                            }
                                        }
                                        else{
                                            $saveDyVa = new TeacherInsert;
                                            $saveDyVa->teacher_id        =  $teacherDetail->id;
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
                                            $check  =  TeacherInsert::where([
                                                ['teacher_id'        ,'=',  $teacherDetail->id],
                                                ['dynamic_field_id'  ,'=',  $dy_field_id],
                                            ])->first();
                                            if ($check){
                                                if ($check->value<>$optionId->id){
                                                    $check->value  =  $cell;
                                                    $check->update();
                                                }
                                            }
                                            else{
                                                $saveDyVa = new TeacherInsert;
                                                $saveDyVa->teacher_id        =  $teacherDetail->id;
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
                                                $check  =  TeacherInsert::where([
                                                    ['teacher_id'        ,'=',  $teacherDetail->id],
                                                    ['dynamic_field_id'  ,'=',  $dy_field_id],
                                                ])->first();
                                                if ($check){
                                                    if ($check->value<>$optionId->id){
                                                        $check->value  =  $cell;
                                                        $check->update();
                                                    }
                                                }
                                                else{
                                                    $saveDyVa  =  new TeacherInsert;
                                                    $saveDyVa->teacher_id        =  $teacherDetail->id;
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
                /*}
                else{
                    $this->notSaved[]  =  ++$key;
                }*/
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

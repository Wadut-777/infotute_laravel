<?php

namespace App\Exports;

use App\Login;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\Clas;
use App\models\Department;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Finance\FinanceInvoice;
use App\models\Parents\ParentGuardian;
use App\models\Report\ReportTemplateElement;
use App\models\RFID\MapRFIDUser;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class CustomReportExport implements FromCollection, WithHeadings{

    protected $tempId;
    protected $tempType;
    protected $type;
    protected $myTempType;
    protected $currentSessionId;
    protected $section_id;
    protected $fees_id;

    public function __construct($type,$tempId,$tempType,$currentSessionId,$section_id,$fees_id){
        $this->tempId     =   $tempId;
        $this->type     =   $type;
        $this->tempType   =   $tempType;
        $this->myTempType  =    $tempType;
        $this->currentSessionId  =    $currentSessionId;
        $this->fees_id  =    $fees_id;
        $reportTempElements =   ReportTemplateElement::where([
            ['rep_tem_id','=',$this->tempId],
            ['dy_field_id','<>',null]
        ])->get(['dy_field_id']);
        $dyIds  =   [];
        $this->section_id =   $section_id;
        foreach ($reportTempElements as $k=>$val){
            $dyIds[]    =   $val->dy_field_id;
        }
        if ($this->tempType=="finance"){
            $this->myTempType =   "student";
        }
        else{
            $this->myTempType =   $this->tempType;
        }
        $this->exportDyFields  =  DB::table('group_types as gt')
            ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
            ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
            ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
            ->join('field_types as ft', 'ft.id', '=', 'df.field_type_id')
            ->where([
                ['gt.group_type','=',$this->myTempType],
                /*['ft.field_type','<>','file'],*/
            ])
            ->whereIn('df.id',$dyIds)
            ->orderBy('dg.position','ASC')
            ->orderBy('df.position','ASC')
            ->select('df.id as dy_field_id','df.label_name as dy_field_name','fv.validator_name as validation','ft.field_type as type','df.field_id','dg.position as dgp','df.position as dfp')
            ->get();
        $this->staticFields =   ReportTemplateElement::where([
            ['rep_tem_id','=',$this->tempId],
            ['dy_field_id','=',null]
        ])->get(['static_field']);
//        dd($this->exportDyFields);
    }

    public function collection(){
        if ($this->tempType == "student") {
            //$allPeoples = AdmittedStudent::where('status','active')->get(['id','section_id','parent_id','roll_no']);
            $allUsers   =   [];
            if($this->type == 'active') {
                if ($this->section_id <> null) {
                    $allPeoples = DB::table('admitted_students as adStd')
                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                        ->join('logins', 'logins.user_id', '=', 'adStd.id')
                        ->where([
                            'ass.session_id' => $this->currentSessionId,
                            'ass.section_id' => $this->section_id,
                            'logins.user_type' => 'student',
                            'logins.status' => 'active',
                            'logins.deleted_at' => null,
                            'ass.deleted_at' => null,
                            'adStd.deleted_at' => null,
                            'adStd.status' => 'active'
                        ])
                        ->select(['adStd.id', 'adStd.section_id', 'adStd.parent_id', 'adStd.roll_no'])
                        ->get();
                } else {
                    $allPeoples = DB::table('admitted_students as adStd')
                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                        ->join('logins', 'logins.user_id', '=', 'adStd.id')
                        ->where([
                            'ass.session_id' => $this->currentSessionId,
//                    'ass.section_id'    =>  $sec->id,
                            'logins.user_type' => 'student',
                            'logins.status' => 'active',
                            'logins.deleted_at' => null,
                            'ass.deleted_at' => null,
                            'adStd.deleted_at' => null,
                            'adStd.status' => 'active'
                        ])
                        ->select(['adStd.id', 'adStd.section_id', 'adStd.parent_id', 'adStd.roll_no'])
                        ->get();
                }
            }
            else{
                if ($this->section_id <> null) {
                    $allPeoples = DB::table('admitted_students as adStd')
                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                        ->where([
                            'ass.session_id' => $this->currentSessionId,
                            'ass.section_id' => $this->section_id,
                            'ass.deleted_at' => null,
                            'adStd.deleted_at' => null,
                            'adStd.status' => 'active'
                        ])
                        ->select(['adStd.id', 'adStd.section_id', 'adStd.parent_id', 'adStd.roll_no'])
                        ->get();
                } else {
                    $allPeoples = DB::table('admitted_students as adStd')
                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                        ->where([
                            'ass.session_id' => $this->currentSessionId,
//                    'ass.section_id'    =>  $sec->id,
                            'ass.deleted_at' => null,
                            'adStd.deleted_at' => null,
                            'adStd.status' => 'active'
                        ])
                        ->select(['adStd.id', 'adStd.section_id', 'adStd.parent_id', 'adStd.roll_no'])
                        ->get();
                }
            }
//            $allPeoples =   (array)$allPeoples;
//            dd($this->staticFields,$this->exportDyFields);
            //static
            foreach ($this->staticFields as $k => $field) {
                foreach ($allPeoples as $key => $stud) {
                    //dd($stud,$field);
                    $userDetails    =   MyHelper::singleUserDetail($stud->id,"student");
//                    dd($userDetails);
                    $type   =   $field->static_field;
                    $value  =   null;
                    $section = Section::findOrFail($stud->section_id, ['id','name', 'classid']);
                    $cls     = Clas::findOrFail($section->classid, ['name', 'type','type_id']);
                    if($type=="section"){
//                        $value  =   $section->id;
                        $value  =   $section->name;
                    }
                    elseif ($type=="class_name"){
                        $value  =   $cls->name;
                    }
                    elseif ($type=="course"){
                        if ($cls->type=="course"){
                            $course =   AcademicCourse::findOrFail($cls->type_id,['name']);
                            $value  =   $course->name;
                        }
                    }
                    elseif ($type=="specialization"){
                        if ($cls->type=="specialization"){
                            $specialization =   AcademicSpecialization::findOrFail($cls->type_id,['name']);
                            $value  =   $specialization->name;
                        }
                    }
                    elseif ($type=="department"){
                        if ($cls->type=="course"){
                            $course =   AcademicCourse::findOrFail($cls->type_id,['dept_id']);
                            $dept   =   Department::findOrFail($course->dept_id,['name']);
                            $value  =   $dept->name;
                        }
                        elseif ($cls->type=="specialization"){
                            $specialization =   AcademicSpecialization::findOrFail($cls->type_id,['dept_id']);
                            $dept   =   Department::findOrFail($specialization->dept_id,['name']);
                            $value  =   $dept->name;
                        }
                        else{}
                    }
                    elseif ($type=="rollno"){
                        $value  =   $stud->roll_no;
                    }
                    elseif ($type=="hostel"){
                        $hostelDetail   =   DB::table('hostels as h')
                            ->join('hostel_floors as hf','h.id','=','hf.hostel_id')
                            ->join('hostel_rooms as hr','hf.id','=','hr.hostel_floor_id')
                            ->join('hostel_room_allocations as hra','hr.id','=','hra.hostel_room_id')
                            ->where([
                                ['h.status','=','active'],
                                ['hf.status','=','active'],
                                ['hr.status','=','active'],
                                ['hra.status','=','active'],
                                ['h.deleted_at','=',null],
                                ['hf.deleted_at','=',null],
                                ['hr.deleted_at','=',null],
                                ['hra.deleted_at','=',null],
                                ['hra.student_id','=',$stud->id],
                                ['hra.vacated_on','=',null],
                            ])
                            ->select('h.hostel_name')
                            ->first();
                        if ($hostelDetail<>null){
                            $value  =   $hostelDetail->hostel_name;
                        }
                    }
                    elseif ($type=="hostelroom"){
                        $hostelRoomDetail   =   DB::table('hostel_rooms as hr')
                            ->join('hostel_room_allocations as hra','hr.id','=','hra.hostel_room_id')
                            ->where([
                                ['hr.status','=','active'],
                                ['hra.status','=','active'],
                                ['hr.deleted_at','=',null],
                                ['hra.deleted_at','=',null],
                                ['hra.student_id','=',$stud->id],
                                ['hra.vacated_on','=',null],
                            ])
                            ->select('hr.room_number')
                            ->first();
                        if ($hostelRoomDetail<>null){
                            $value  =   $hostelRoomDetail->room_number;
                        }
                    }
                    elseif ($type=="uniqueid"){
                        $value  =   MyHelper::retrieveUniqueId($this->myTempType,$stud->id);
                    }
                    elseif ($type=="rfid"){
                        $value  =   MyHelper::getUserRFID($this->myTempType,$stud->id);
                    }
                    elseif ($type=="rfid_status"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id,
                            'acc_sess_id'   =>  $this->currentSessionId
                        ])->first();
                        if ($check){
                            if ($check->RFID<>null) {
                                $value = $check->RFID_status;
                            }
                            else{
                                $value  =   "";
                            }
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="rfid_secondary"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id,
                            'acc_sess_id'   =>  $this->currentSessionId
                        ])->first();
                        if ($check){
                            $value  =  $check->RFID_2;;
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="rfid_secondary_status"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id,
                            'acc_sess_id'   =>  $this->currentSessionId
                        ])->first();
                        if ($check){
                            if ($check->RFID_2<>null) {
                                $value   =   $check->RFID_2_status;
                            }
                            else{
                                $value  =   "";
                            }
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="rfid_update"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id
                        ])->first();
                        if ($check){
                            $value  =   Carbon::parse($check->updated_at)->format('d-m-Y H:i:s');
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="status"){
                        //dd($this->tempType,$stud->id);
                        $check  =   Login::where([
                            'user_type' =>  $this->myTempType,
                            'user_id'   =>  $stud->id
                        ])->first();
                        if ($check){
                            $value  =   $check->status;
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="electiveSubjects"){
                        $value  =   $userDetails['elective_subjects_code'];
                    }
                    elseif ($type=="milSubjects"){
                        $value  =   $userDetails['mil_subjects_code'];
                    }
                    elseif ($type=="std_full_name"){
                        $value  =   $userDetails['first_name'].' '.$userDetails['middle_name'].' '.$userDetails['last_name'];
                    }
                    /*else{
                        $value  =   null;
                    }*/
                    //dd($allPeoples[$key][$field->static_field]  , $value);
                    $allPeoples[$key]->$type  = $value;
                }
            }
//            dd($allPeoples);
            //dd("cc");
            //dynamic
            foreach ($this->exportDyFields as $k => $field) {
                foreach ($allPeoples as $key => $stud) {
                    $sectionName = Section::findOrFail($stud->section_id, ['name', 'classId']);
                    $className   = Clas::findOrFail($sectionName->classId, ['name', 'type', 'type_id']);
                    $parent_detail = null;
                    if ($stud->parent_id <> null) {
                        $parent_detail = ParentGuardian::findOrFail($stud->parent_id, ['father_name', 'mother_name', 'email', 'mobile', 'user_id']);
                        //$allPeoples[$key]['parent id'] = $parent_detail->user_id;
                    } else {
                        //$allPeoples[$key]['parent id'] = null;
                    }
                    /*$allPeoples[$key]['section_name']  = $sectionName->name;
                    $allPeoples[$key]['class_name']    = $className->name;*/

                    $myCourse   = null;
                    $mySpecial  = null;
                    if ($className == "course") {
                        $myCou      = AcademicCourse::findOrFail($className->type_id, ['name']);
                        $myCourse   = $myCou->name;
                    } else if ($className == "specialization") {
                        $mySpe      = AcademicSpecialization::findOrFail($className->type_id, ['name']);
                        $mySpecial  = $mySpe->name;
                    } else if ($className == "school") {
                    } else {
                        //dd('other then course & specialization');
                    }
                    /*$allPeoples[$key]['course_name']           = $myCourse;
                    $allPeoples[$key]['specialization_name']   = $mySpecial;*/
                    $myField = $field->dy_field_id;
                    if (($field->field_id == "parent_father_name") || ($field->field_id == "parent_mother_name") || ($field->field_id == "parent_email") || ($field->field_id == "parent_phone")) {
                        if ($stud->parent_id <> null) {
                            //$parent_detail  =  ParentGuardian::findOrFail($stud->parent_id,['father_name','mother_name','email','mobile','user_id']);
                            if ($field->field_id == "parent_father_name") {
                                $allPeoples[$key]->$myField = $parent_detail->father_name;
                            } elseif ($field->field_id == "parent_mother_name") {
                                $allPeoples[$key]->$myField = $parent_detail->mother_name;
                            } elseif ($field->field_id == "parent_email") {
                                $allPeoples[$key]->$myField = $parent_detail->email;
                            } elseif ($field->field_id == "parent_phone") {
                                $allPeoples[$key]->$myField = $parent_detail->mobile;
                            } else {
                                dd('parent other');
                            }
                        } else {
                            $allPeoples[$key]->$myField = '';
                        }
                    } else {
                        $allPeoples[$key]->$myField = MyHelper::dyFieldValue('student', $stud->id, $field->dy_field_id, $field->type);
                    }
                }
            }
            //dd('ee');
            foreach ($allPeoples as $k => $v) {
                unset($allPeoples[$k]->id);
                unset($allPeoples[$k]->section_id);
                unset($allPeoples[$k]->parent_id);
                unset($allPeoples[$k]->roll_no);
            }
      //      dd($allPeoples);
        }
        else if ($this->tempType == "teacher") {
            if($this->type == 'active') {
                $allPeoples = Teacher::join('logins', 'logins.user_id', '=', 'teachers.id')
                    ->where([
                        'logins.status' => 'active',
                        'teachers.status' => 'active',
                    ])->get(['teachers.id', 'teachers.teacher_ID']);
            }
            else{
                $allPeoples = Teacher::where(['status' => 'active'])->get(['id', 'teacher_ID']);
            }
            //static
            foreach ($this->staticFields as $k => $field) {
                foreach ($allPeoples as $key => $stud) {
                    //dd($stud,$field);
                    $type   =   $field->static_field;
                    $value  =   null;
                    if ($type=="uniqueid"){
                        $value  =   MyHelper::retrieveUniqueId($this->tempType,$stud->id);
                    }
                    elseif ($type=="rfid"){
                        $value  =   MyHelper::getUserRFID($this->tempType,$stud->id);
                    }
                    elseif ($type=="rfid_status"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id
                        ])->first();
                        if ($check){
                            $value  =   $check->RFID_status;
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="rfid_secondary"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id
                        ])->first();
                        if ($check){
                            $value  =   $value  =   $check->RFID_2;;
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="rfid_secondary_status"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id
                        ])->first();
                        if ($check){
                            $value  =   $value  =   $check->RFID_2_status;;
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    /*else{
                        $value  =   null;
                    }*/
                    //dd($allPeoples[$key][$field->static_field]  , $value);
                    $allPeoples[$key][$type]  = $value;
                }
            }
            //dynamic
            foreach ($this->exportDyFields as $k=>$field){
                foreach ($allPeoples as $key=>$teacher){
                    $myField  =  $field->dy_field_id;
                    $allPeoples[$key]->$myField  =  MyHelper::dyFieldValue('teacher',$teacher->id,$field->dy_field_id,$field->type);
                }
            }

            foreach ($allPeoples as $k => $v) {
                unset($allPeoples[$k]->id);
                unset($allPeoples[$k]->teacher_ID);
            }
        }
        else if ($this->tempType == "staff") {
            if($this->type == 'active'){
                $allPeoples = DynamicFieldUser::join('logins', 'logins.user_id', '=', 'dynamic_field_users.id')
                    ->where([
                        ['dynamic_field_users.status', 'active'],
                        ['logins.status', 'active'],
                        ['dynamic_field_users.user_type', 'staff'],
                    ])->get(['dynamic_field_users.id', 'dynamic_field_users.user_identification_no']);
            }
            else{
                $allPeoples = DynamicFieldUser::where([
                        ['status', 'active'],
                        ['user_type', 'staff'],
                    ])->get(['id', 'user_identification_no']);
            }
//static
            foreach ($this->staticFields as $k => $field) {
                foreach ($allPeoples as $key => $stud) {
                    //dd($stud,$field);
                    $type   =   $field->static_field;
                    $value  =   null;
                    if ($type=="uniqueid"){
                        $value  =   MyHelper::retrieveUniqueId($this->tempType,$stud->id);
                    }
                    elseif ($type=="rfid"){
                        $value  =   MyHelper::getUserRFID($this->tempType,$stud->id);
                    }
                    elseif ($type=="rfid_status"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id
                        ])->first();
                        if ($check){
                            $value  =   $check->RFID_status;
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="rfid_secondary"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id
                        ])->first();
                        if ($check){
                            $value  =   $value  =   $check->RFID_2;;
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    elseif ($type=="rfid_secondary_status"){
                        $check  =   MapRFIDUser::where([
                            'user_type' =>  $this->tempType,
                            'user_type_id'   =>  $stud->id
                        ])->first();
                        if ($check){
                            $value  =   $value  =   $check->RFID_2_status;;
                        }
                        else{
                            $value  =   "";
                        }
                    }
                    /*else{
                        $value  =   null;
                    }*/
                    //dd($allPeoples[$key][$field->static_field]  , $value);
                    $allPeoples[$key][$type]  = $value;
                }
            }
            //dynamic
            foreach ($this->exportDyFields as $k=>$field){
                foreach ($allPeoples as $key=>$staff){
                    $myField  =  $field->dy_field_id;
                    $allPeoples[$key]->$myField  =  MyHelper::dyFieldValue('staff',$staff->id,$field->dy_field_id,$field->type);
                }
            }
            foreach ($allPeoples as $k => $v) {
                unset($allPeoples[$k]->id);
                unset($allPeoples[$k]->user_identification_no);
            }
        }
        else if ($this->tempType == "finance"){
//            dd($this->fees_id);
//            $allPeoples = AdmittedStudent::where('status','active')->get(['id','section_id','parent_id','roll_no']);
            //static
            $allUsers   =   [];
            if ($this->section_id<>null&&$this->section_id<>"null"){
                if($this->type == 'active') {
                    $allPeoples = DB::table('admitted_students as adStd')
                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                        ->join('logins', 'logins.user_id', '=', 'adStd.id')
                        ->where([
                            'ass.session_id' => $this->currentSessionId,
                            'ass.section_id' => $this->section_id,
                            'logins.user_type' => 'student',
                            'logins.status' => 'active',
                            'logins.deleted_at' => null,
                            'ass.deleted_at' => null,
                            'adStd.deleted_at' => null
                        ])
                        ->select(['adStd.id', 'adStd.section_id', 'adStd.parent_id', 'adStd.roll_no'])
//                ->skip(0)->take(100)
                        ->get();
                }
                else{
                    $allPeoples = DB::table('admitted_students as adStd')
                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                        ->where([
                            'ass.session_id' => $this->currentSessionId,
                            'ass.section_id' => $this->section_id,
                            'ass.deleted_at' => null,
                            'adStd.deleted_at' => null
                        ])
                        ->select(['adStd.id', 'adStd.section_id', 'adStd.parent_id', 'adStd.roll_no'])
//                ->skip(0)->take(100)
                        ->get();
                }
            }
            else{
                if($this->type == 'active') {
//                dd('aa');
                    $allPeoples = DB::table('admitted_students as adStd')
                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                        ->join('logins', 'logins.user_id', '=', 'adStd.id')
                        ->where([
                            'ass.session_id' => $this->currentSessionId,
//                    'ass.section_id'    =>  $sec->id,
                            'logins.user_type' => 'student',
                            'logins.status' => 'active',
                            'logins.deleted_at' => null,
                            'ass.deleted_at' => null,
                            'adStd.deleted_at' => null
                        ])
                        ->select(['adStd.id', 'adStd.section_id', 'adStd.parent_id', 'adStd.roll_no'])
//                ->skip(0)->take(100)
                        ->get();
                }
                else{
                    $allPeoples = DB::table('admitted_students as adStd')
                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                        ->where([
                            'ass.session_id' => $this->currentSessionId,
//                    'ass.section_id'    =>  $sec->id,
                            'ass.deleted_at' => null,
                            'adStd.deleted_at' => null
                        ])
                        ->select(['adStd.id', 'adStd.section_id', 'adStd.parent_id', 'adStd.roll_no'])
//                ->skip(0)->take(100)
                        ->get();
                }
            }


            foreach ($allPeoples as $key => $stud) {
                if ($this->fees_id<>null) {
                    $allInvoices = DB::table('finance_fees as ff')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => "student",
                            'fi.type_id' => $stud->id,
                            'ff.acc_session_id' => $this->currentSessionId,
                            'ff.id' => $this->fees_id,
                        ])
                        ->orderBy('ff.invoice_date', "DESC")
                        ->select(['fi.invoice_id', 'fi.invoice_date', 'fi.due_date', 'fi.tot_amount', 'fi.tot_paid_amount', 'fi.fees_id', 'fi.grand_total', 'fi.discount_type', 'fi.discount_qty', 'ff.fees_name'])
                        ->get();
                }
                else{
                    $allInvoices = DB::table('finance_fees as ff')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => "student",
                            'fi.type_id' => $stud->id,
                            'ff.acc_session_id' => $this->currentSessionId,
                        ])
                        ->orderBy('ff.invoice_date', "DESC")
                        ->select(['fi.invoice_id', 'fi.invoice_date', 'fi.due_date', 'fi.tot_amount', 'fi.tot_paid_amount', 'fi.fees_id','fi.grand_total','fi.discount_type','fi.discount_qty', 'ff.fees_name'])
                        ->get();
                }
                foreach ($allInvoices as $sinInvoice) {
//                    dd($this->staticFields);
                    $user = [];
                    foreach ($this->staticFields as $k => $field) {
                        //dd($stud,$field);
                        $type = $field->static_field;
                        $value = null;
                        $section = Section::findOrFail($stud->section_id, ['name', 'classId']);
                        $cls = Clas::findOrFail($section->classId, ['name', 'type', 'type_id']);
                        $grand_tot = null;
                         if($sinInvoice->discount_type == "percentage"){
                             $grand_tot = $sinInvoice->tot_amount * (100/$sinInvoice->discount_qty);
                        }
                        elseif($sinInvoice->discount_type == "amount"){
                            $grand_tot = $sinInvoice->tot_amount + $sinInvoice->discount_qty;
                        }
                         else{
                             if($sinInvoice->grand_total == null) {
                                 $grand_tot = $sinInvoice->tot_amount;
                             }
                         }
                        if ($type == "section") {
                            $value = $section->name;
                        }
                        elseif ($type == "class_name") {
                            $value = $cls->name;
                        }
                        elseif ($type == "course") {
                            if ($cls->type == "course") {
                                $course = AcademicCourse::findOrFail($cls->type_id, ['name']);
                                $value = $course->name;
                            }
                        }
                        elseif ($type == "specialization") {
                            if ($cls->type == "specialization") {
                                $specialization = AcademicSpecialization::findOrFail($cls->type_id, ['name']);
                                $value = $specialization->name;
                            }
                        }
                        elseif ($type == "department") {
                            if ($cls->type == "course") {
                                $course = AcademicCourse::findOrFail($cls->type_id, ['dept_id']);
                                $dept = Department::findOrFail($course->dept_id, ['name']);
                                $value = $dept->name;
                            } elseif ($cls->type == "specialization") {
                                $specialization = AcademicSpecialization::findOrFail($cls->type_id, ['dept_id']);
                                $dept = Department::findOrFail($specialization->dept_id, ['name']);
                                $value = $dept->name;
                            } else {
                            }
                        }
                        elseif ($type == "rollno") {
                            $value = $stud->roll_no;
                        }
                        elseif ($type == "hostel") {
                            $hostelDetail = DB::table('hostels as h')
                                ->join('hostel_floors as hf', 'h.id', '=', 'hf.hostel_id')
                                ->join('hostel_rooms as hr', 'hf.id', '=', 'hr.hostel_floor_id')
                                ->join('hostel_room_allocations as hra', 'hr.id', '=', 'hra.hostel_room_id')
                                ->where([
                                    ['h.status', '=', 'active'],
                                    ['hf.status', '=', 'active'],
                                    ['hr.status', '=', 'active'],
                                    ['hra.status', '=', 'active'],
                                    ['h.deleted_at', '=', null],
                                    ['hf.deleted_at', '=', null],
                                    ['hr.deleted_at', '=', null],
                                    ['hra.deleted_at', '=', null],
                                    ['hra.student_id', '=', $stud->id],
                                    ['hra.vacated_on', '=', null],
                                ])
                                ->select('h.hostel_name')
                                ->first();
                            if ($hostelDetail <> null) {
                                $value = $hostelDetail->hostel_name;
                            }
                        }
                        elseif ($type == "hostelroom") {
                            $hostelRoomDetail = DB::table('hostel_rooms as hr')
                                ->join('hostel_room_allocations as hra', 'hr.id', '=', 'hra.hostel_room_id')
                                ->where([
                                    ['hr.status', '=', 'active'],
                                    ['hra.status', '=', 'active'],
                                    ['hr.deleted_at', '=', null],
                                    ['hra.deleted_at', '=', null],
                                    ['hra.student_id', '=', $stud->id],
                                    ['hra.vacated_on', '=', null],
                                ])
                                ->select('hr.room_number')
                                ->first();
                            if ($hostelRoomDetail <> null) {
                                $value = $hostelRoomDetail->room_number;
                            }
                        }
                        elseif ($type == "uniqueid") {
                            $value = MyHelper::retrieveUniqueId($this->myTempType, $stud->id);
                        }
                        elseif ($type == "rfid") {
                            $value = MyHelper::getUserRFID($this->myTempType, $stud->id);
                        }
                        elseif ($type == "rfid_update") {
                            $check = MapRFIDUser::where([
                                'user_type' => $this->myTempType,
                                'user_type_id' => $stud->id
                            ])->first();
                            if ($check) {
                                $value = Carbon::parse($check->updated_at)->format('d-m-Y H:i:s');
                            } else {
                                $value = "";
                            }
                        }
                        elseif ($type == "user_status") {
                            //dd($this->tempType,$stud->id);
                            $check = Login::where([
                                'user_type' => $this->myTempType,
                                'user_id' => $stud->id
                            ])->first();
                            if ($check) {
                                $value = $check->status;
                            } else {
                                $value = "";
                            }
                        }
                        elseif ($type == "amt_paid") {
                            $finance_invoice_paid = FinanceInvoice::where([
                                'type' => $this->myTempType,
                                'type_id' => $stud->id,
                            ])->sum('tot_paid_amount');
                            $value = $finance_invoice_paid;
                        }
                        elseif ($type == "amt_unpaid") {
                            $finance_invoice_tot = FinanceInvoice::where([
                                'type' => $this->myTempType,
                                'type_id' => $stud->id,
                                'fees_id' => $sinInvoice->fees_id,
                            ])->first(['tot_amount']);
                            $finance_invoice_paid = FinanceInvoice::where([
                                'type' => $this->myTempType,
                                'type_id' => $stud->id,
                                'fees_id' => $sinInvoice->fees_id,
                            ])->first(['tot_paid_amount']);
                            $value = $finance_invoice_tot->tot_amount   -   $finance_invoice_paid->tot_paid_amount;
                        }
                        elseif ($type == "invoice_id") {
                            $value = $sinInvoice->invoice_id;
                        }
                        elseif ($type == "invoice_date") {
                            $value = $sinInvoice->invoice_date;
                        }
                        elseif ($type == "due_date") {
                            $value = $sinInvoice->due_date;
                        }
                        elseif ($type == "grand_total") {
                            if($sinInvoice->grand_total == null) {
                                $value = $grand_tot;
                            }
                            else {
                                $value = $sinInvoice->grand_total;
                            }
                        }
                        elseif ($type == "tot_amount") {
                            $value = $sinInvoice->tot_amount;
                        }
                        elseif ($type=="discount"){
                            if($sinInvoice->grand_total == null) {
                                $value = $grand_tot - $sinInvoice->tot_amount;
                            }
                            else {
                                $value = $sinInvoice->grand_total - $sinInvoice->tot_amount;
                            }
                        }
                        elseif ($type == "tot_paid_amount") {
                            $value = $sinInvoice->tot_amount;
                        }
                        elseif ($type == "fees_name") {
                            $value = $sinInvoice->fees_name;
                        }
                        elseif ($type=="tax"){
                            $value  =   0;
                        }
                        /*else{
                            $value  =   null;
                        }*/
                        //dd($allPeoples[$key][$field->static_field]  , $value);
//                        $allPeoples[$key]->$type  = $value;
                        $user[$type] = $value;
                    }
//                    dd($user);

                    foreach ($this->exportDyFields as $k => $field) {
                        //dd($field->dy_field_name);
                        $sectionName = Section::findOrFail($stud->section_id, ['name', 'classId']);
                        $className = Clas::findOrFail($sectionName->classId, ['name', 'type', 'type_id']);
                        $parent_detail = null;
                        if ($stud->parent_id <> null) {
                            $parent_detail = ParentGuardian::findOrFail($stud->parent_id, ['father_name', 'mother_name', 'email', 'mobile', 'user_id']);
                            //$allPeoples[$key]['parent id'] = $parent_detail->user_id;
                        } else {
                            //$allPeoples[$key]['parent id'] = null;
                        }
                        /*$allPeoples[$key]['section_name']  = $sectionName->name;
                        $allPeoples[$key]['class_name']    = $className->name;*/

                        $myCourse = null;
                        $mySpecial = null;
                        if ($className == "course") {
                            $myCou = AcademicCourse::findOrFail($className->type_id, ['name']);
                            $myCourse = $myCou->name;
                        } else if ($className == "specialization") {
                            $mySpe = AcademicSpecialization::findOrFail($className->type_id, ['name']);
                            $mySpecial = $mySpe->name;
                        } else if ($className == "school") {
                        } else {
                            //dd('other then course & specialization');
                        }
                        /*$allPeoples[$key]['course_name']           = $myCourse;
                        $allPeoples[$key]['specialization_name']   = $mySpecial;*/
                        $myField = $field->dy_field_id;
                        if (($field->field_id == "parent_father_name") || ($field->field_id == "parent_mother_name") || ($field->field_id == "parent_email") || ($field->field_id == "parent_phone")) {
                            if ($stud->parent_id <> null) {
                                //$parent_detail  =  ParentGuardian::findOrFail($stud->parent_id,['father_name','mother_name','email','mobile','user_id']);
                                if ($field->field_id == "parent_father_name") {
                                    $value = $parent_detail->father_name;
                                } elseif ($field->field_id == "parent_mother_name") {
                                    $value = $parent_detail->mother_name;
                                } elseif ($field->field_id == "parent_email") {
                                    $value = $parent_detail->email;
                                } elseif ($field->field_id == "parent_phone") {
                                    $value = $parent_detail->mobile;
                                } else {
                                    dd('parent other');
                                }
                            } else {
                                $value = '';
                            }
                        } else {
                            $value = MyHelper::dyFieldValue('student', $stud->id, $field->dy_field_id, $field->type);
                        }
                        $user[$field->dy_field_name] = $value;

                    }
                    $allUsers[] =   (object)$user;
                }
            }
            //dd("cc");
            //dynamic
//            foreach ($this->exportDyFields as $k => $field) {
//                foreach ($allPeoples as $key => $stud) {
//                    $sectionName = Section::findOrFail($stud->section_id, ['name', 'classId']);
//                    $className   = Clas::findOrFail($sectionName->classId, ['name', 'type', 'type_id']);
//                    $parent_detail = null;
//                    if ($stud->parent_id <> null) {
//                        $parent_detail = ParentGuardian::findOrFail($stud->parent_id, ['father_name', 'mother_name', 'email', 'mobile', 'user_id']);
//                        //$allPeoples[$key]['parent id'] = $parent_detail->user_id;
//                    } else {
//                        //$allPeoples[$key]['parent id'] = null;
//                    }
//                    /*$allPeoples[$key]['section_name']  = $sectionName->name;
//                    $allPeoples[$key]['class_name']    = $className->name;*/
//
//                    $myCourse   = null;
//                    $mySpecial  = null;
//                    if ($className == "course") {
//                        $myCou      = AcademicCourse::findOrFail($className->type_id, ['name']);
//                        $myCourse   = $myCou->name;
//                    }
//                    else if ($className == "specialization") {
//                        $mySpe      = AcademicSpecialization::findOrFail($className->type_id, ['name']);
//                        $mySpecial  = $mySpe->name;
//                    }
//                    else if ($className == "school") {
//                    }
//                    else {
//                        //dd('other then course & specialization');
//                    }
//                    /*$allPeoples[$key]['course_name']           = $myCourse;
//                    $allPeoples[$key]['specialization_name']   = $mySpecial;*/
//                    $myField = $field->dy_field_id;
//                    if (($field->field_id == "parent_father_name") || ($field->field_id == "parent_mother_name") || ($field->field_id == "parent_email") || ($field->field_id == "parent_phone")) {
//                        if ($stud->parent_id <> null) {
//                            //$parent_detail  =  ParentGuardian::findOrFail($stud->parent_id,['father_name','mother_name','email','mobile','user_id']);
//                            if ($field->field_id == "parent_father_name") {
//                                $value = $parent_detail->father_name;
//                            }
//                            elseif ($field->field_id == "parent_mother_name") {
//                                $value = $parent_detail->mother_name;
//                            }
//                            elseif ($field->field_id == "parent_email") {
//                                $value = $parent_detail->email;
//                            }
//                            elseif ($field->field_id == "parent_phone") {
//                                $value  = $parent_detail->mobile;
//                            }
//                            else {
//                                dd('parent other');
//                            }
//                        } else {
//                            $value = '';
//                        }
//                    } else {
//                        $value = MyHelper::dyFieldValue('student', $stud->id, $field->dy_field_id, $field->type);
//                    }
//                }
//                $user[$myField]  = $value;
//            }
            //dd('ee');
            foreach ($allPeoples as $k => $v) {
                unset($allPeoples[$k]->id);
                unset($allPeoples[$k]->section_id);
                unset($allPeoples[$k]->parent_id);
                unset($allPeoples[$k]->roll_no);
            }
          // dd($allUsers);
            return collect($allUsers);
        }
        else{}
      //  dd($allPeoples);
        return $allPeoples;

    }

    public function headings(): array{
        if ($this->tempType=="student"){
            //$myHeaders[]  =  "unique id";
            foreach ($this->staticFields as $ex){
                $myHeaders[]  =  $ex->static_field;
            }
        }
        else if ($this->tempType=="teacher"){
          //  $myHeaders[]    =   'teacher_id';
            foreach ($this->staticFields as $ex){
                $myHeaders[]  =  $ex->static_field;
            }
        }
        elseif($this->tempType=="staff"){
        //    $myHeaders[]    =   "user_identification_no";
            foreach ($this->staticFields as $ex){
                $myHeaders[]  =  $ex->static_field;
            }
        }
        else if ($this->tempType == "finance"){
            foreach ($this->staticFields as $ex){
                $myHeaders[]  =  $ex->static_field;
            }
        }
        else{

        }

        foreach ($this->exportDyFields as $ex){
            $myHeaders[]  =  $ex->dy_field_name;
        }
        return $myHeaders;
    }
}

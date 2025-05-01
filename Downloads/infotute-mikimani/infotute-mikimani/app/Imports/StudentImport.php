<?php

namespace App\Imports;

use App\Jobs\otpJob;
use App\Login;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\FieldOption;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceFeeTax;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceInvoiceItemTax;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\RFID\MapRFIDUser;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Students\StudentActvity;
use App\models\Students\StudentInsert;
use App\models\Subject;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\ToCollection;
use Vinkla\Hashids\Facades\Hashids;

class StudentImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    private $count     =  0;
    private $notSaved  =  [];

    protected $det;
    public function __construct($det,$currentSessionId){
//        dd($det);
        $this->det  =  $det;
        $this->currentSessionId    =   $currentSessionId;
    }

    public function collection(Collection $rows){
        $type     =  "student";
        $headers  =  $rows[0];
//        dd($headers,$this->det);
        foreach ($headers as $hk=>$header){
            if (($hk>3)&&(!empty($header))&&$this->det=="fresh"){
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
                if ($dyFiDetail==null){
                    DB::rollBack();
                    return redirect()->back()->with('error',"Invalid Column Name: $header");
                }
                $headers[$hk]  =  $dyFiDetail;
            }
            elseif (($hk>6)&&(!empty($header))&&$this->det=="partial"){
//                dd($type,$header);
                $dyFiDetail  =  DB::table('group_types as gt')
                    ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                    ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                    ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
                    ->where([
                        ['gt.group_type','=',$type],
                        ['df.label_name','=',$header],
                        ['dg.deleted_at','=',null],
                        ['gt.deleted_at','=',null],
                        ['df.deleted_at','=',null],
                        ['df.deleted_at','=',null],
                    ])
                    ->select('df.id as dy_field_id','df.label_name','ft.field_type','df.field_id')
                    ->first();
                if ($dyFiDetail==null){
                    DB::rollBack();
                    return redirect()->back()->with('error',"Invalid Column Name: $header");
                }
                $headers[$hk]  =  $dyFiDetail;
            }
        }
//        dd($headers);
        foreach($headers as $key => $value){
            if(empty($value)){
                unset($headers[$key]);
            }
        }
        foreach ($rows as $key=>$row){
            if ($key<>0){
                //dd($row);
                //static
                //$roll_no       =  $row[0];
                $section_code  =  $row[0];
                $class_code  =  $row[1];
                //if ($roll_no<>'') {
                $check_phone  =     null;
                foreach ($row as $k => $cell) {
                    if (($k > 6)&&(!empty($cell))) {
                        $field_id    =  $headers[$k]->field_id;
                        if ($field_id == "parent_phone") {
//                            dd($cell,'aaaa');
                            $check_phone    =   $cell;

                        }
                    }
                }

                $exists =   false;
                $parent_already_exists_id   =   null;
                if ($check_phone<>null) {
                    if (DB::table('parents')->where(['mobile' => $check_phone, 'deleted_at' => null])->exists()) {
                        $exists =   false;
//                        dd(DB::table('parents')->where(['mobile' => $check_phone, 'deleted_at' => null])->first('id')->id);
                        $parent_already_exists_id   =   DB::table('parents')->where(['mobile' => $check_phone, 'deleted_at' => null])->first(['id'])->id;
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

                    if (($this->det=="fresh")&&($check_phone<>null)&&(!$exists)) {
                        $newStudent = new AdmittedStudent;
                        //$newStudent->roll_no  =  $roll_no;
                        $newStudent->source   =  "direct";
//                        $classId    =   Clas::where([
//                            'code'=>   $class_code
//                        ])->first();
                        $sectionId = Section::where([
                            ['code', '=', $section_code]
                        ])->first();
                        if ($sectionId==null){
                            DB::rollBack();
                            return redirect()->back()->with('error',"Section Code Not Found: $section_code");
                        }
                        $newStudent->section_id  =  $sectionId->id;
                        //dd($newStudent);
                        $newStudent->save();
                        ++$this->count;
                        $parent     =  false;
                        $parent_id  =  null;
//                        $parent_no  =  $row[1];

                        if ($parent_already_exists_id==null) {
                            $newParent = new ParentGuardian;
                        }


                        foreach ($row as $k => $cell) {
                            if (($k > 3)&&(!empty($cell))) {
                                $field_type  =  $headers[$k]->field_type;
                                $field_id    =  $headers[$k]->field_id;
                                $dy_field_id =  $headers[$k]->dy_field_id;
                                if ($parent_already_exists_id==null) {
                                    if (($field_id == "parent_father_name")) {
                                        $newParent->father_name = $cell;
                                    } else if (($field_id == "parent_mother_name")) {
                                        $newParent->mother_name = $cell;
                                    } else if (($field_id == "parent_email")) {
                                        $newParent->email = $cell;
                                    } else if (($field_id == "parent_phone")) {
                                        $newParent->mobile = $cell;
                                    } else {
                                        if (($field_type == "text") || ($field_type == "textarea")) {
                                            $saveDyVa = new StudentInsert;
                                            $saveDyVa->student_id = $newStudent->id;
                                            $saveDyVa->dynamic_field_id = $dy_field_id;
                                            $saveDyVa->value = $cell;
                                            $saveDyVa->save();
                                        } else if (($field_type == "radio") || ($field_type == "select")) {
                                            if ($cell <> '') {
                                                $optionId = FieldOption::where([
                                                    ['dynamic_field_id', '=', $dy_field_id],
                                                    ['option_name', '=', $cell]
                                                ])->first();
                                                $saveDyVa = new StudentInsert;
                                                $saveDyVa->student_id = $newStudent->id;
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
                                                    $saveDyVa = new StudentInsert;
                                                    $saveDyVa->student_id = $newStudent->id;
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
                                else{
                                    if (($field_type == "text") || ($field_type == "textarea")) {
                                        $saveDyVa = new StudentInsert;
                                        $saveDyVa->student_id = $newStudent->id;
                                        $saveDyVa->dynamic_field_id = $dy_field_id;
                                        $saveDyVa->value = $cell;
                                        $saveDyVa->save();
                                    } else if (($field_type == "radio") || ($field_type == "select")) {
                                        if ($cell <> '') {
                                            $optionId = FieldOption::where([
                                                ['dynamic_field_id', '=', $dy_field_id],
                                                ['option_name', '=', $cell]
                                            ])->first();
                                            $saveDyVa = new StudentInsert;
                                            $saveDyVa->student_id = $newStudent->id;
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
                                                $saveDyVa = new StudentInsert;
                                                $saveDyVa->student_id = $newStudent->id;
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

                        if ($parent_already_exists_id==null) {
                            $newParent->save();
                        }
                        $updateStudentParent = AdmittedStudent::findOrFail($newStudent->id);
                        if ($parent_already_exists_id==null) {
                            $updateStudentParent->parent_id = $newParent->id;
                        }
                        else{
                            $updateStudentParent->parent_id = $parent_already_exists_id;
                        }
                        $updateStudentParent->update();


                        //start student activity
                        $newStudentPrivateMessage=  new StudentActvity;
                        $newStudentPrivateMessage->student_id       =   $newStudent->id;
                        $newStudentPrivateMessage->activity_type    =   "profile";
                        $newStudentPrivateMessage->message          =   "profile created";
                        $newStudentPrivateMessage->save();
                        //end student activity


                        //$parentPhone    =   "";
                        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
                        $detailsParent  =   [];

                        if ($parent_already_exists_id==null) {
                            //parent login start

                            $username = $check_phone;
                            $user_type = "parent";
                            //$prefix_username   =  $user_type."_".$username;
                            $prefix_username = $username;
                            //$prefix_username   =  $username;
                            if (Login::where(['username' => $prefix_username, 'deleted_at' => null])->exists()) {
                                dd('already exists');
                            }
                            $parent_dy_unique_id = MyHelper::uniqueIdForAll($user_type);
                            //dd($parent_dy_unique_id);
                            $newLogin = new Login;
                            $newLogin->username = $prefix_username;
                            $newLogin->password = bcrypt($prefix_username);
                            $newLogin->unique_id = $parent_dy_unique_id;
                            $newLogin->user_type = $user_type;
                            $newLogin->user_id = $newParent->id;
                            $newLogin->save();
                            //parent role
                            $newLogin->assignRole("parent");
                        }

                        //parent login end


                        //session student start

                        $stdAcaSess     =    new AcademicStudentSession();
                        $stdAcaSess->session_id =   $this->currentSessionId;
                        $stdAcaSess->section_id =   $newStudent->section_id;
                        $stdAcaSess->student_id =   $newStudent->id;
                        $stdAcaSess->admission_type =   "renewal";
                        $stdAcaSess->save();
                        //session student end

                        //update student session
                        $newStudent->session_id =   $stdAcaSess->id;
                        $newStudent->update();

                        //login details
                        $unique_id  =   MyHelper::uniqueIdForAll("student");
                        //dd($unique_id);
                        $groupType = GroupType::where('group_type', 'student')->first();
                        $phoneNoDFid=DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                            ->where([
                                'dg.group_type_id'  =>  $groupType->id,
                                'df.field_id'       =>  'student_phone'
                            ])
                            ->select('df.id')
                            ->first();
                        $phoneNumber=DB::table('admitted_students as as')
                            ->join('student_inserts as si','as.id','si.student_id')
                            ->where([
                                'si.dynamic_field_id'  =>  $phoneNoDFid->id,
                                'as.id'                =>  $newStudent->id
                            ])
                            ->select('as.id','si.value')
                            ->first();
                        $emailDFid=DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                            ->where([
                                'dg.group_type_id'  =>  $groupType->id,
                                'df.field_id'       =>  'student_email'
                            ])
                            ->select('df.id')
                            ->first();
                        $email=DB::table('admitted_students as as')
                            ->join('student_inserts as si','as.id','si.student_id')
                            ->where([
                                'si.dynamic_field_id'  =>  $emailDFid->id,
                                'as.id'                =>  $newStudent->id
                            ])
                            ->select('as.id','si.value')
                            ->first();

                        if ($phoneNumber) {
                            $username =  $phoneNumber->value;
                        }
                        elseif($email){
                            $username =  $email->value;
                        }
                        else{
                            $username =  $unique_id;
                        }
                        $user_type = "student";
                        $prefix_username = $username;
                        //$prefix_username = $user_type . "_" . $username;
                        if (Login::where('username', '=', $prefix_username)->exists()) {
                            DB::rollBack();
                            return Redirect()->back()->with('error', 'Username for student already exist');
                        }
                        $newLogin = new Login;
                        $newLogin->username     = $prefix_username;
                        $newLogin->password     = bcrypt($prefix_username);
                        $newLogin->unique_id    = $unique_id;
                        //$newLogin->unique_id = MyHelper::uniqueIdForAll($user_type);
                        $newLogin->user_type    = $user_type;
                        $newLogin->user_id      = $newStudent->id;
                        $newLogin->save();

                        //assign role
                        $newLogin->assignRole("student");

                        $class_id   =   Section::findOrFail($sectionId->id,['classid']);
                        $myClassFees   =   DB::table('finance_fees as ff')
                            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                            ->where([
                                'ff.status'         =>  'active',
                                'ff.acc_session_id'         =>  $this->currentSessionId,
                                'ff.deleted_at'     =>  null,
                                'ffp.deleted_at'    =>  null,
                                'ffp.payer_type'    =>  'class',
                                'ffp.payer_id'      =>  $class_id->classid,
                            ])
                            ->where('admission_type','=',null)
//                                ->orWhere('admission_type','=',$request->admission_type)
                            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                            ->get();
                        $myClassFees1   =   DB::table('finance_fees as ff')
                            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                            ->where([
                                'ff.status'         =>  'active',
                                'ff.acc_session_id'         =>  $this->currentSessionId,
                                'ff.deleted_at'     =>  null,
                                'ffp.deleted_at'    =>  null,
                                'ffp.payer_type'    =>  'class',
                                'ffp.payer_id'      =>  $class_id->classid,
                            ])
                            //                ->where('admission_type','=',null)
                            ->where('admission_type','=',"renewal")
                            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                            ->get();
                        $myClassFeesRes =   $myClassFees->merge($myClassFees1);
                        //dd($myClassFeesRes);
                        foreach ($myClassFeesRes as $sinFee){
                            //dd($sinFee);
                            if (!FinanceInvoice::where([
                                'fees_id'   =>  $sinFee->id,
                                'type'      =>  "student",
                                'type_id'   =>  $newStudent->id,
                            ])->exists()) {
                                // new invoice
                                $dy_invoice_id =   MyHelper::invoiceIdForAll();
                                //dd($dy_invoice_id);
                                $newInvoice = new FinanceInvoice;
                                $newInvoice->fees_id        =   $sinFee->id;
                                $newInvoice->invoice_id     =   $dy_invoice_id;
                                $newInvoice->type           =   "student";
                                $newInvoice->type_id        =   $newStudent->id;
                                $newInvoice->invoice_date   =   $sinFee->invoice_date;
                                $newInvoice->due_date       =   $sinFee->due_date;
                                $newInvoice->discount_label =   $sinFee->discount_label;
                                $newInvoice->discount_qty   =   $sinFee->discount_qty;
                                $newInvoice->discount_type  =   $sinFee->discount_type;
                                $newInvoice->save();
                                //$invoiceGeneratedCount++;

                                // invoice item start
                                $feesItems  =   FinanceFeeItem::where([
                                    'fees_id'   =>  $sinFee->id
                                ])->get();
                                foreach ($feesItems as $key => $single_item) {
                                    $newItem = new FinanceInvoiceItem;
                                    $newItem->invoice_id        =   $newInvoice->id;
                                    $newItem->item_name         =   $single_item->item_name;
                                    $newItem->item_description  =   $single_item->item_description;
                                    $newItem->rate              =   $single_item->rate;
                                    $newItem->qty               =   $single_item->qty;
                                    $newItem->original_tot      =   $single_item->rate *   $single_item->qty;
                                    $newItem->fees_item_id      =   $single_item->id;
                                    $newItem->save();
                                }
                                // invoice item end

                                //invoice tax start
                                $feesTax  =   FinanceFeeTax::where([
                                    'fees_id'   =>  $sinFee->id
                                ])->get();
                                foreach ($feesTax as $key => $single_tax) {
                                    $newTax = new FinanceInvoiceItemTax;
                                    $newTax->invoice_id     =   $newInvoice->id;
                                    $newTax->tax_name       =   $single_tax->tax_name;
                                    $newTax->tax_rate       =   $single_tax->tax_rate;
                                    $newTax->save();
                                }
                                //invoice tax end
                                $inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                $update_inv  =   FinanceInvoice::findOrFail($newInvoice->id);
                                $update_inv->tot_amount =   $inv_tot;
                                $update_inv->update();
                            } else {
                                // invoice already generated
                            }
                        }
                        //fees end



                    }
                    else {
                        if ($this->det=="fresh"){
                            $this->notSaved[]  =  ++$key;
                        }
                        elseif ($this->det=="partial"){
                            //dd('parent remaining');
//                            dd('check the code');
                            $unique_id  =   $row[0];
                            $login  =   Login::where([
                                'unique_id' =>  $unique_id
                            ])->first();
                            if ($login) {
                                $studentDetail = AdmittedStudent::findOrFail($login->user_id);
                                if ($studentDetail) {
                                    ++$this->count;

                                    /*$parent = false;
                                    $parent_id = null;
                                    $parent_no = $row[1];
                                    if ($parent_no <> '') {
                                        //parents init
                                        if (!ParentGuardian::where('user_id', $parent_no)->exists()) {
                                            $parent = true;
                                            $newParent = new ParentGuardian;
                                            $newParent->user_id = $parent_no;
                                        } else {
                                            $my_parent = ParentGuardian::where('user_id', $parent_no)->first();
                                            $parent_id = $my_parent->id;
                                        }
                                    }*/
//                                    dd($row);
                                    $class_id_std   =   "";
                                    $sec_id_std   =   "";

                                    foreach ($row as $k => $cell) {
//                                        dd($cell);
                                        if (($k==1) && (!empty($cell))){
//                                            dd($cell);
                                            $section    =   Section::where([
                                                'code'  =>  $cell
                                            ])->first();
                                            if ($section){
                                                if ($studentDetail->section_id!==$section->id){
                                                    $studentDetail->section_id  =   $section->id;
                                                    $studentDetail->update();
                                                    $acc_sess_std   =   AcademicStudentSession::findOrFail($studentDetail->session_id);
                                                    if ($acc_sess_std){
                                                        $acc_sess_std->section_id   =   $section->id;
                                                        $acc_sess_std->update();
                                                    }
                                                }

                                                //
                                                    $class_id_std   =   $section->classid;
                                                    $sec_id_std   =   $section->id;
                                                //
                                            }

                                        }
//                                        dd($class_id_std,"a");
                                        if ($class_id_std<>"") {
                                            if (($k == 5 || $k == 6) && (!empty($cell))) {
                                                $type   =   "";
                                                if ($k==5){
                                                    $type   =  "Elective";
                                                }
                                                else{
                                                    $type   =   "MIL";
                                                }
                                                $acc_std_sess   =   AcademicStudentSession::where([
                                                    'session_id'    =>  $this->currentSessionId,
                                                    'section_id'    =>  $sec_id_std,
                                                    'student_id'    =>  $login->user_id
                                                ])->first();
                                                $subjects   =   explode(",",$cell);
                                                foreach ($subjects as $subject){
//                                                    dd($subject);
                                                    $subject_det    =   Subject::where([
                                                        'code'  =>  $subject,
                                                        'subject_type'  =>  $type
                                                    ])->first();
                                                    if ($subject_det){
                                                        $checkSubjectAssignedToCls  =   AcademicLinkSubjectClass::where([
                                                            'acc_session_id'    =>  $this->currentSessionId,
                                                            'class_id'      =>  $class_id_std,
                                                            'subject_id'    =>  $subject_det->id
                                                        ])->first();
                                                        if ($checkSubjectAssignedToCls){
                                                            if (!ElectiveSubjectsAllocation::where([
                                                                'acc_session_id'    =>  $this->currentSessionId,
                                                                'student_id'=>      $login->user_id,
                                                                'subject_id'    =>  $subject_det->id,
                                                                'section_id'    =>  $sec_id_std
                                                            ])->exists()) {
                                                                $electiveSubjectsAllocation = new ElectiveSubjectsAllocation;
                                                                $electiveSubjectsAllocation->acc_session_id = $this->currentSessionId;
                                                                $electiveSubjectsAllocation->student_id = $login->user_id;
                                                                $electiveSubjectsAllocation->subject_id = $subject_det->id;
                                                                $electiveSubjectsAllocation->section_id = $sec_id_std;
                                                                $electiveSubjectsAllocation->save();

                                                                //fees
                                                                $mySubjectFees = DB::table('finance_fees as ff')
                                                                    ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                                                                    ->where([
                                                                        'ff.status' => 'active',
                                                                        'ff.acc_session_id' => $this->currentSessionId,
                                                                        'ff.deleted_at' => null,
                                                                        'ffp.deleted_at' => null,
                                                                        'ffp.payer_type' => 'subject',
                                                                        'ffp.payer_id' => $checkSubjectAssignedToCls->id,
                                                                    ])
                                                                    ->where('admission_type', '=', null)
                                                                    ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type','ff.description')
                                                                    ->get();
                                                                $mySubjectFees1   =   DB::table('finance_fees_types as fft')
                                                                    ->join('finance_fees as ff','ff.fees_type','fft.id')
                                                                    ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                                                                    ->where([
                                                                        'ff.status'         =>  'active',
                                                                        'ff.acc_session_id' =>  $this->currentSessionId,
                                                                        'ff.deleted_at'     =>  null,
                                                                        'ffp.deleted_at'    =>  null,
                                                                        'ffp.payer_type'    =>  'subject',
                                                                        'ffp.payer_id'      =>  $checkSubjectAssignedToCls->id,
                                                                    ])
//                            ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                                                                    ->where('admission_type','=',$acc_std_sess->admission_type)
                                                                    ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type','ff.description')
                                                                    ->get();
                                                                $mySubjectFees =   $mySubjectFees->merge($mySubjectFees1);
//                        dd($mySubjectFees);
                                                                foreach ($mySubjectFees as $sinFee) {
                                                                    //dd($sinFee);
                                                                    if (!FinanceInvoice::where([
                                                                        'fees_id' => $sinFee->id,
                                                                        'type' => "student",
                                                                        'type_id' => $login->user_id,
                                                                    ])->exists()) {
                                                                        // new invoice
                                                                        $newInvoice = new FinanceInvoice;
                                                                        $newInvoice->fees_id = $sinFee->id;
                                                                        $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                                                        $newInvoice->fees_name = $sinFee->fees_name;
                                                                        $newInvoice->description = $sinFee->description;
                                                                        $newInvoice->type = "student";
                                                                        $newInvoice->type_id = $login->user_id;
                                                                        $newInvoice->invoice_date = $sinFee->invoice_date;
                                                                        $newInvoice->due_date = $sinFee->due_date;
                                                                        $newInvoice->discount_label = $sinFee->discount_label;
                                                                        $newInvoice->discount_qty = $sinFee->discount_qty;
                                                                        $newInvoice->discount_type = $sinFee->discount_type;
                                                                        $newInvoice->save();

                                                                        // invoice item
                                                                        $getAllFeesItems = FinanceFeeItem::where([
                                                                            'fees_id' => $sinFee->id
                                                                        ])->get();

                                                                        foreach ($getAllFeesItems as $key => $single_item) {
                                                                            $newItem = new FinanceInvoiceItem;
                                                                            $newItem->invoice_id = $newInvoice->id;
                                                                            $newItem->item_name = $single_item->item_name;
                                                                            $newItem->item_description = $single_item->item_description;
                                                                            $newItem->rate = $single_item->rate;
                                                                            $newItem->qty = $single_item->qty;
                                                                            $newItem->original_tot = $single_item->qty * $single_item->rate;
                                                                            $newItem->fees_item_id = $single_item->id;
                                                                            /* if ($request->enableDiscount == 1) {
                                                                                 $newItem->discount = $request->itemCusDis[$key];
                                                                                 $newItem->dis_type = $request->discountType;
                                                                             }*/
                                                                            $newItem->save();
                                                                        }


                                                                        MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                                                    } else {
                                                                        // invoice already generated
                                                                    }
                                                                }
                                                                //fees


                                                            }
                                                        }
                                                    }
                                                }
                                            }
//                                            if (($k == 6) && (!empty($cell))) {
//
//                                            }
                                        }
                                        if (($k > 6) && (!empty($cell))) {
                                            $field_type = $headers[$k]->field_type;
                                            $field_id = $headers[$k]->field_id;
                                            $dy_field_id = $headers[$k]->dy_field_id;
                                            /*if (($field_id == "parent_father_name") && ($parent)) {
                                                $newParent->father_name = $cell;
                                            } else if (($field_id == "parent_father_name") && (!empty($parent_id))) {
                                                $my_parent->father_name = $cell;
                                                $my_parent->update();
                                            }
                                            else if (($field_id == "parent_mother_name") && ($parent)) {
                                                $newParent->mother_name = $cell;
                                            } else if (($field_id == "parent_mother_name") && (!empty($parent_id))) {
                                                $my_parent->mother_name = $cell;
                                                $my_parent->update();
                                            }
                                            else if (($field_id == "parent_email") && ($parent)) {
                                                $newParent->email = $cell;
                                            } else if (($field_id == "parent_email") && (!empty($parent_id))) {
                                                $my_parent->email = $cell;
                                                $my_parent->update();
                                            }
                                            else if (($field_id == "parent_phone") && ($parent)) {
                                                $newParent->mobile = $cell;
                                            } else if (($field_id == "parent_phone") && (!empty($parent_id))) {
                                                $my_parent->mobile = $cell;
                                                $my_parent->update();
                                            }
                                            else {*/
                                            if (($field_type == "text") || ($field_type == "textarea")) {
                                                $check = StudentInsert::where([
                                                    ['student_id', '=', $studentDetail->id],
                                                    ['dynamic_field_id', '=', $dy_field_id],
                                                ])->first();
                                                if ($check) {
                                                    if ($check->value <> $cell) {
                                                        $check->value = $cell;
                                                        $check->update();
                                                    }
                                                } else {
                                                    $saveDyVa = new StudentInsert;
                                                    $saveDyVa->student_id = $studentDetail->id;
                                                    $saveDyVa->dynamic_field_id = $dy_field_id;
                                                    $saveDyVa->value = $cell;
                                                    $saveDyVa->save();
                                                }
                                            } else if (($field_type == "radio") || ($field_type == "select")) {
                                                if ($cell <> '') {
                                                    $optionId = FieldOption::where([
                                                        ['dynamic_field_id', '=', $dy_field_id],
                                                        ['option_name', '=', $cell]
                                                    ])->first();
                                                    $check = StudentInsert::where([
                                                        ['student_id', '=', $studentDetail->id],
                                                        ['dynamic_field_id', '=', $dy_field_id],
                                                    ])->first();
                                                    if ($check) {
                                                        if ($check->value <> $optionId->id) {
                                                            $check->value = $optionId->id;
                                                            $check->update();
                                                        }
                                                    } else {
                                                        $saveDyVa = new StudentInsert;
                                                        $saveDyVa->student_id = $studentDetail->id;
                                                        $saveDyVa->dynamic_field_id = $dy_field_id;
                                                        if ($optionId <> null) {
                                                            $saveDyVa->value = $optionId->id;
                                                        } else {
                                                            $saveDyVa->value = null;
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
                                                        $check = DynamicFieldUserData::where([
                                                            ['student_id', '=', $studentDetail->id],
                                                            ['dynamic_field_id', '=', $dy_field_id],
                                                        ])->first();
                                                        if ($check) {
                                                            if ($check->value <> $optionId->id) {
                                                                $check->value = $optionId->id;
                                                                $check->update();
                                                            }
                                                        } else {
                                                            $saveDyVa = new StudentInsert;
                                                            $saveDyVa->student_id = $studentDetail->id;
                                                            $saveDyVa->dynamic_field_id = $dy_field_id;
                                                            if ($optionId <> null) {
                                                                $saveDyVa->value = $optionId->id;
                                                            } else {
                                                                $saveDyVa->value = null;
                                                            }
                                                            $saveDyVa->save();
                                                        }
                                                    }
                                                }
                                            } else {
                                                dd('other field');
                                            }
                                            //}
                                        }
                                    }
//                                    dd('zz');
                                    /* if ($parent) {
                                         $newParent->save();
                                         $updateStudentParent  =  AdmittedStudent::findOrFail($studentDetail->id);
                                         $updateStudentParent->parent_id  =  $newParent->id;
                                         $updateStudentParent->update();
                                     }
                                     if ($parent_id <> null) {
                                         $updateStudentParent  =  AdmittedStudent::findOrFail($studentDetail->id);
                                         $updateStudentParent->parent_id  =  $parent_id;
                                         $updateStudentParent->update();
                                     }*/
                                }
                            }
                        }
                        else{dd('other');}
                    }
                /*}
                else {
                    $this->notSaved[] = ++$key;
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

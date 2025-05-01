<?php

namespace App\Http\Controllers\IdCard;

use App\Login;
use App\models\DynamicField;
use App\models\FieldOption;
use App\models\GroupType;
use App\models\IdCard\IdCard;
use App\models\IdCard\IdCardElement;
use App\models\Students\AdmittedStudent;
use App\models\Students\StudentInsert;
use App\Services\MyHelper;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class IdCardController extends Controller{

    public function getIdResult(Request $request){
        //dd($request->all());
        $tmpId      =   Hashids::decode($request->idCardId)[0];
        $studentId  =   Hashids::decode($request->stuId)[0];

        $allIdElementsTextTextArea = IdCard::from('id_cards as id')
                    ->join('id_card_elements as idele', 'id.id', '=', 'idele.id_card_id')
                    ->join('dynamic_fields as df', 'idele.dynamic_field_id', '=', 'df.id')
                    ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
                    ->join('student_inserts as si', 'df.id', '=', 'si.dynamic_field_id')
                    ->where('id.id', '=' ,$tmpId)
                    ->whereIn('ft.field_type' ,["text","textarea"])
                    ->where('si.student_id', '=' ,$studentId)
                    ->where('idele.dynamic_field_id', '!=' ,null)
                    ->select('df.label_name', 'df.field_id', 'idele.id as id','idele.height as h','idele.width as w','idele.top as y','idele.left as x','idele.dynamic_field_id as dfId', 'ft.field_type','si.value as result')
                    ->orderBy('df.label_name', 'ASC')
                    ->get()
                    ->toArray();

        $allIdElementsSelectRadio = IdCard::from('id_cards as id')
                    ->join('id_card_elements as idele', 'id.id', '=', 'idele.id_card_id')
                    ->join('dynamic_fields as df', 'idele.dynamic_field_id', '=', 'df.id')
                    ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
                    ->join('student_inserts as si', 'df.id', '=', 'si.dynamic_field_id')
                    ->join('field_options as fo', 'fo.id', '=', 'si.value')
                    ->where('id.id', '=' ,$tmpId)
                    ->whereIn('ft.field_type' ,["select","radio"])
                    ->where('si.student_id', '=' ,$studentId)
                    ->where('idele.dynamic_field_id', '!=' ,null)
                    ->select('df.label_name', 'df.field_id', 'idele.id as id','idele.height as h','idele.width as w','idele.top as y','idele.left as x','idele.dynamic_field_id as dfId', 'ft.field_type','fo.option_name as result')
                    ->orderBy('df.label_name', 'ASC')
                    ->get()
                    ->toArray();

        $allIdElementsParents   =   IdCard::from('id_cards as id')
                            ->join('id_card_elements as idele', 'id.id', '=', 'idele.id_card_id')
                            ->join('dynamic_fields as df', 'idele.dynamic_field_id', '=', 'df.id')
                            ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
                            ->where('id.id', '=' ,$tmpId)
                            ->whereIn('ft.field_type' ,["text","textarea"])
                            ->where('idele.dynamic_field_id', '!=' ,null)
                            ->whereIn('df.field_id', ["parent_mother_name","parent_father_name","parent_email","parent_phone"])
                            ->select('df.label_name', 'df.field_id', 'idele.id as id', 'idele.height as h', 'idele.width as w', 'idele.top as y', 'idele.left as x', 'idele.dynamic_field_id as dfId', 'ft.field_type')
                            ->orderBy('df.label_name', 'ASC')
                            ->get()
                            ->toArray();

        if (AdmittedStudent::from('admitted_students as aStu')->where([
            'aStu.id'   =>  $studentId,
            'aStu.deleted_at'   =>  null,
            ])->where('parent_id','<>',null)->withTrashed()->exists())
        {
            $studentParents =   AdmittedStudent::from('admitted_students as aStu')
                ->join('parents as p','p.id','=','aStu.parent_id')
                ->where('aStu.id', '=' ,$studentId)
                ->select('aStu.id','p.father_name as parent_father_name','p.mother_name as parent_mother_name','p.mobile as parent_phone','p.email as parent_email')
                ->withTrashed()
                ->first()
                ->toArray();
        }
        else{
            $studentParents =   AdmittedStudent::from('admitted_students as aStu')
                ->join('parents as p','p.id','=','aStu.parent_id')
                ->where('aStu.id', '=' ,$studentId)
                ->select('aStu.id','p.father_name as parent_father_name','p.mother_name as parent_mother_name','p.mobile as parent_phone','p.email as parent_email')
                ->withTrashed()
                ->first();
        }


        //dd($allIdElementsParents,$studentParents);
        foreach ($allIdElementsParents as $key=>$singleParents){
            //dd($singleParents['field_id']);
            if ($singleParents['field_id']=="parent_father_name"){
                $allIdElementsParents[$key]['result']   =   $studentParents['parent_father_name'];
            }
            else if ($singleParents['field_id']=="parent_mother_name"){
                $allIdElementsParents[$key]['result']   =   $studentParents['parent_mother_name'];
            }
            else if ($singleParents['field_id']=="parent_phone"){
                $allIdElementsParents[$key]['result']   =   $studentParents['parent_phone'];
            }
            else if ($singleParents['field_id']=="parent_email"){
                $allIdElementsParents[$key]['result']   =   $studentParents['parent_email'];
            }
            else{
                $allIdElementsParents[$key]['result']   =   'aa';
            }
        }

        $allIdElementsPhoto = IdCard::from('id_cards as id')
            ->join('id_card_elements as idele', 'id.id', '=', 'idele.id_card_id')
            ->join('dynamic_fields as df', 'idele.dynamic_field_id', '=', 'df.id')
            ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
            ->join('student_inserts as si', 'df.id', '=', 'si.dynamic_field_id')
            ->where('id.id', '=' ,$tmpId)
            ->whereIn('ft.field_type' ,["file"])
            ->where('si.student_id', '=' ,$studentId)
            ->where('idele.dynamic_field_id', '!=' ,null)
            ->select('df.label_name', 'df.field_id', 'idele.id as id','idele.height as h','idele.width as w','idele.top as y','idele.left as x','idele.dynamic_field_id as dfId', 'ft.field_type','si.value as result')
            ->orderBy('df.label_name', 'ASC')
            ->first();


        $allIdElementsCheckBox   =  IdCard::from('id_cards as id')
            ->join('id_card_elements as idele', 'id.id', '=', 'idele.id_card_id')
            ->join('dynamic_fields as df', 'idele.dynamic_field_id', '=', 'df.id')
            ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
            ->join('student_inserts as si', 'df.id', '=', 'si.dynamic_field_id')
            ->join('field_options as fo', 'fo.id', '=', 'si.value')
            ->where('id.id', '=' ,$tmpId)
            ->whereIn('ft.field_type' ,["checkbox"])
            ->where('si.student_id', '=' ,$studentId)
            ->where('idele.dynamic_field_id', '!=' ,null)
            ->select('df.label_name', 'df.field_id', 'idele.id as id','idele.height as h','idele.width as w','idele.top as y','idele.left as x','idele.dynamic_field_id as dfId', 'ft.field_type','fo.option_name as result')
            ->orderBy('df.label_name', 'ASC')
            ->get()
            ->toArray();

        //dd($allIdElementsCheckBox);
        $checkBoxArray  =  [];
        foreach ($allIdElementsCheckBox as $key =>  $sinEleCheckBoxA){
            $isFound=false;
            foreach ($checkBoxArray as $keyB => $sinEleCheckBoxB){
                if ($sinEleCheckBoxA['id']==$sinEleCheckBoxB['id']){
                    $isFound=true;
                    $checkBoxArray[$keyB]['result']  =  $checkBoxArray[$keyB]['result'].",".$sinEleCheckBoxA['result'];
                     $checkBoxArray[$keyB]['label_name']  =  $sinEleCheckBoxA['label_name'];
                     $checkBoxArray[$keyB]['field_id']  =  $sinEleCheckBoxA['field_id'];
                     $checkBoxArray[$keyB]['h']  =  $sinEleCheckBoxA['h'];
                     $checkBoxArray[$keyB]['w']  =  $sinEleCheckBoxA['w'];
                     $checkBoxArray[$keyB]['y']  =  $sinEleCheckBoxA['y'];
                     $checkBoxArray[$keyB]['x']  =  $sinEleCheckBoxA['x'];
                     $checkBoxArray[$keyB]['dfId']  =  $sinEleCheckBoxA['dfId'];
                     $checkBoxArray[$keyB]['field_type']  =  $sinEleCheckBoxA['field_type'];
                }
            }
            if (!$isFound){
                $localCheckBoxArray =[];
                $localCheckBoxArray['id']      =  $sinEleCheckBoxA['id'];
                $localCheckBoxArray['result']  =  $sinEleCheckBoxA['result'];
                $localCheckBoxArray['label_name']  =  $sinEleCheckBoxA['label_name'];
                $localCheckBoxArray['field_id']  =  $sinEleCheckBoxA['field_id'];
                $localCheckBoxArray['h']  =  $sinEleCheckBoxA['h'];
                $localCheckBoxArray['w']  =  $sinEleCheckBoxA['w'];
                $localCheckBoxArray['y']  =  $sinEleCheckBoxA['y'];
                $localCheckBoxArray['x']  =  $sinEleCheckBoxA['x'];
                $localCheckBoxArray['dfId']  =  $sinEleCheckBoxA['dfId'];
                $localCheckBoxArray['field_type']  =  $sinEleCheckBoxA['field_type'];
                $checkBoxArray[]  =   $localCheckBoxArray;
            }
        }

        if ($allIdElementsPhoto<>null){
            $allIdElementsPhoto->toArray();
            $image  =   $allIdElementsPhoto['result'];
            $allIdElementsPhoto['result']   =   asset("storage/Students/$image");
            $allIdElementsOnlyPhoto[]=$allIdElementsPhoto->toArray();
            $allIdElements  =   array_merge($allIdElementsTextTextArea,$allIdElementsSelectRadio,$allIdElementsParents,$checkBoxArray,$allIdElementsOnlyPhoto);
        }
        else{
            $allIdElements  =   array_merge($allIdElementsTextTextArea,$allIdElementsSelectRadio,$allIdElementsParents,$checkBoxArray);
        }

        $allStaticElements  =   IdCardElement::where([
            'id_card_id'        =>  $tmpId,
            'dynamic_field_id'  =>  null
        ])->get(['id','height as h','width as w','top as y','left as x', 'static_field_text'])
            ->toArray();

        return response()->json([
            'tid'               =>  $request->idCardId,
            'sId'               =>  $request->stuId,
            'tempDetails'       =>  IdCard::findOrFail($tmpId,['width','height']),
            'allIdElements'     =>  MyHelper::hashDBIds(['id','dfId'],$allIdElements),
            'allStaticElements' =>  MyHelper::hashDBIds(['id'],$allStaticElements),
        ]);
    }

    public function displayIdTemplate(Request $request,$tId,$sId){
        //dd($request->all(),$tId,$sId);
        $tmpId      =   Hashids::decode($tId)[0];
        $studentId  =   Hashids::decode($sId)[0];

        $allIdElements = IdCard::from('id_cards as id')
            ->join('id_card_elements as idele', 'id.id', '=', 'idele.id_card_id')
            ->join('dynamic_fields as df', 'idele.dynamic_field_id', '=', 'df.id')
            ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
            ->join('student_inserts as si', 'df.id', '=', 'si.dynamic_field_id')
            ->where('id.id', '=' ,$tmpId)
            ->where('si.student_id', '=' ,$studentId)
            ->where('idele.dynamic_field_id', '!=' ,null)
            ->select('df.label_name', 'df.field_id', 'idele.id as id','idele.height as h','idele.width as w','idele.top as y','idele.left as x','idele.dynamic_field_id as dfId', 'ft.field_type','si.value as result')
            ->orderBy('df.label_name', 'ASC')
            ->get()
            ->toArray();

        $allStaticElements  =   IdCardElement::where([
            'id_card_id' => $tmpId,
            'dynamic_field_id' => null
        ])->get(['id','height as h','width as w','top as y','left as x', 'static_field_text'])
            ->toArray();

        /*return view('id_card.id_display',[
            'tid'               =>  $tId,
            'sId'               =>  $sId,
            'tempDetails'       =>  IdCard::findOrFail($tmpId,['width','height','background_image']),
            'allIdElements'     =>  MyHelper::hashDBIds(['id','dfId'],$allIdElements),
            'allStaticElements' =>  MyHelper::hashDBIds(['id'],$allStaticElements),
        ]);*/
        return view('id_card.id_display_new',[
            'tid'               =>  $tId,
            'sId'               =>  $sId,
            'tempDetails'       =>  IdCard::findOrFail($tmpId,['width','height','background_image']),
            'allIdElements'     =>  MyHelper::hashDBIds(['id','dfId'],$allIdElements),
            'allStaticElements' =>  MyHelper::hashDBIds(['id'],$allStaticElements),
        ]);
    }

    public function allIdStudents(Request $request,$sId){
        $allIds =   IdCard::where('id_for','=',"student")->get();
        //dd($allIds);
        return view('students.all_ids_students',[
            'type'      =>  'student',
            'tid'       =>  $request->tId,
            'allIds'    =>  $allIds,
            'sId'       =>  Hashids::encode($sId),
        ]);
    }

    public function allTemplateUsers(Request $request){
        $user_type  =   auth()->user()->user_type;
        $user_id    =   auth()->user()->user_id;
        /*if ($user_type=="student"){
            $tempDetails  =   IdCard::all(['width','height','id_for']);
            $allStudents = DB::table('admitted_students as as')
                ->join('sections', 'sections.id', 'as.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->where('as.id','=',$user_id)
                ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName')
                ->get();

            $studentGroupTypeID = GroupType::where('group_type','student')->first();

            $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->select('si.student_id','si.value as student_first_name')
                ->get();

            $studentLastNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_last_name')
                ->select('df.id')
                ->first();

            $studentLastName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentLastNameDFid->id)
                ->select('si.student_id','si.value as student_last_name')
                ->get();

            $studentPhoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_phone')
                ->select('df.id')
                ->first();
            $studentPhoneNumbers=DB::table('admitted_students as as')
                ->join('student_inserts as si','as.id','si.student_id')
                ->where('dynamic_field_id',$studentPhoneNoDFid->id)
                ->select('si.student_id','si.value as student_phone_no')
                ->get();

            $studentEmailDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_email')
                ->select('df.id')
                ->first();
            $studentEmails=DB::table('admitted_students as as')
                ->join('student_inserts as si','as.id','si.student_id')
                ->where('dynamic_field_id',$studentEmailDFid->id)
                ->select('si.student_id','si.value as student_email')
                ->get();

            return view('id_card.all_template_users',[
                'type'                  =>  'student',
                'tid'                   =>  $request->tId,
                'tempDetails'           =>  $tempDetails,
                'allStudents'           =>  $allStudents,
                'studentFirstName'      =>  $studentFirstName,
                'studentLastName'       =>  $studentLastName,
                'studentPhoneNumbers'   =>  $studentPhoneNumbers,
                'studentEmails'         =>  $studentEmails
            ]);
        }
        else{*/
            $tmpId        =   Hashids::decode($request->tId)[0];
            $type = IdCard::where([
                'id'   =>  $tmpId
            ])->first(['id_for']);
         //   dd($type);
            $tempDetails  =   IdCard::findOrFail($tmpId,['width','height','id_for','id_name']);
            if ($tempDetails->id_for=='student'){
                $allStudents = DB::table('admitted_students as as')
                    ->join('sections', 'sections.id', 'as.section_id')
                    ->join('classes', 'classes.id', 'sections.classid')
                    ->where(['classes.id' => 61])
                    ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName')
                    ->get();

                $studentGroupTypeID = GroupType::where('group_type','student')->first();

                $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_first_name')
                    ->select('df.id')
                    ->first();

                $studentFirstName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where('dynamic_field_id',$studentFirstNameDFid->id)
                    ->select('si.student_id','si.value as student_first_name')
                    ->get();

                $studentLastNameDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_last_name')
                    ->select('df.id')
                    ->first();

                $studentLastName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where('dynamic_field_id',$studentLastNameDFid->id)
                    ->select('si.student_id','si.value as student_last_name')
                    ->get();

                $studentPhoneNoDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_phone')
                    ->select('df.id')
                    ->first();
                $studentPhoneNumbers=DB::table('admitted_students as as')
                    ->join('student_inserts as si','as.id','si.student_id')
                    ->where('dynamic_field_id',$studentPhoneNoDFid->id)
                    ->select('si.student_id','si.value as student_phone_no')
                    ->get();

                $studentEmailDFid=DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_email')
                    ->select('df.id')
                    ->first();
                $studentEmails=DB::table('admitted_students as as')
                    ->join('student_inserts as si','as.id','si.student_id')
                    ->where('dynamic_field_id',$studentEmailDFid->id)
                    ->select('si.student_id','si.value as student_email')
                    ->get();

               // dd($allStudents);
                /*$result  =  [];
                foreach ($studentFirstName as $fnKey=>$fn){
                    foreach ($studentLastName as $lnKey=>$ln) {
                        if ($fn->student_id ==  $ln->student_id){
                            $studentFirstName[$fnKey]['student_first_name']  =  $ln->student_last_name;
                        }
                        foreach ($studentPhoneNumbers as $phone) {
                            foreach ($studentEmails as $email) {
                            }
                        }
                    }
                }*/
                return view('id_card.all_template_users_new',[
                    'type'                  =>  $type,
                    'tid'                   =>  $request->tId,
                    'tempDetails'           =>  $tempDetails,
                    'allStudents'           =>  $allStudents,
                    'studentFirstName'      =>  $studentFirstName,
                    'studentLastName'       =>  $studentLastName,
                    'studentPhoneNumbers'   =>  $studentPhoneNumbers,
                    'studentEmails'         =>  $studentEmails,
                ]);
            }
            elseif ($tempDetails->id_for=='tc'){
                $login = Login::where(['status' => 'tc'])->get();

                $student_all_details=[];
                foreach ($login as $key=>$log){
                    $student = MyHelper::singleUserDetail($log->user_id,'student');

                    $login[$key]->name=  $student['first_name'].' '.$student['last_name'];
                    $login[$key]->unique_id=  $student['id_no'];
                    $login[$key]->father_name=  $student['father_name'];
                    $login[$key]->admission_no=  $student['admission_no'];
                    $login[$key]->dob=  $student['dob'];
                    $login[$key]->class_name=  $student['class_name'];
                    $login[$key]->class_code=  $student['class_code'];
                    $login[$key]->mother_name=  $student['mother_name'];
                }
                //dd($login);
                $student_all_details[] =   $login;
                return view('id_card.all_template_users_new',[
                    'type'                  =>  $type,
                    'tid'                   =>  $request->tId,
                    'tempDetails'           =>  $tempDetails,
                    'student_all_details'   =>  $student_all_details
                ]);
            }
            else{
                dd('not for students');
            }
            /*return view('id_card.all_template_users',[
                'type'                  =>  'student',
                'tid'                   =>  $request->tId,
                'tempDetails'           =>  $tempDetails,
                'allStudents'           =>  $allStudents,
                'studentFirstName'      =>  $studentFirstName,
                'studentLastName'       =>  $studentLastName,
                'studentPhoneNumbers'   =>  $studentPhoneNumbers,
                'studentEmails'         =>  $studentEmails
            ]);*/

        //}
    }

    public function deleteStaticElement(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            $staticElementId = Hashids::decode($request->id)[0];
            $idStaticElement = IdCardElement::findOrFail($staticElementId);
            $idCardId        = $idStaticElement->id_card_id;
            $idStaticElement->delete();

            DB::commit();
            $allStaticElements = IdCardElement::where([
                'id_card_id' => $idCardId,
                'dynamic_field_id' => null
            ])
            ->get(['id', 'height as h', 'width as w', 'top as y', 'left as x', 'static_field_text'])
            ->toArray();

            return response()->json([
                'status' => 'success',
                'allStaticElements' => MyHelper::hashDBIds(['id'], $allStaticElements),
            ]);

        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'fail',
                'message' => 'Something Went Wrong',
            ]);
        }
    }

    public function addStaticElement(Request $request){
        //dd($request->all());
        $cardId =   Hashids::decode($request->id)[0];
        $saveElementAbi = new IdCardElement;
        $saveElementAbi->id_card_id       = $cardId;
        $saveElementAbi->dynamic_field_id = null;
        $saveElementAbi->height           = 50;
        $saveElementAbi->width            = 50;
        $saveElementAbi->top              = 50;
        $saveElementAbi->left             = 50;
        $saveElementAbi->static_field_text   = "Write Something";
        $saveElementAbi->save();

        $allStaticElements  =   IdCardElement::where([
            'id_card_id' => $cardId,
            'dynamic_field_id' => null
        ])->get(['id','height as h','width as w','top as y','left as x', 'static_field_text'])
            ->toArray();
        return response()->json([
            'status'        =>  'success',
            'allStaticElements' =>  MyHelper::hashDBIds(['id'],$allStaticElements),
        ]);
    }

    public function idElementStaticText(Request $request){
        //dd($request->all());
        /*$request->validate([
            'eleId' =>  'required',
            'st_text'   =>  'required|max:50'
        ]);*/
        DB::beginTransaction();
        try{
            $elementId  =   Hashids::decode($request->eleId)[0];
            $check      = IdCardElement::findOrFail($elementId);
            if ($check){
                $check->static_field_text   =   $request->st_text;
                $check->update();
            }
            DB::commit();
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Something went wrong'
            ]);
        }
    }

    public function getDynamicFields(Request $request){
        //dd($request->all());
        if (($request->type=='student')||($request->type=='teacher')) {
            $groupType = GroupType::where('group_type', '=', $request->type)->first();
            $dynamicFields = DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->where('dynamic_groups.group_type_id', $groupType->id)
                ->select('df.label_name', 'field_types.field_type', 'df.field_id', 'df.id as dfId')
                ->orderBy('df.label_name', 'ASC')
                ->get()
                ->toArray();
            return response()->json([
                'status'         => 'success',
                'dynamicFields'  =>  $dynamicFields
            ]);
        }
        else{
            return response()->json([
                'status'         =>  'fail',
                'message'        =>  'No Dynamic Field Present',
            ]);
        }
    }

    public function updateIdTemplate(Request $request){
        //dd($request->all());
        $request->validate([
            'temId'       =>  'required',
            'tempName'    =>  'required|max:40',
            'tempWidth'   =>  'required|numeric',
            'tempHeight'  =>  'required|numeric'
        ]);
        DB::beginTransaction();
        try{
            $tmpId  =   Hashids::decode($request->temId)[0];
            $abiIdTemplate = IdCard::findOrFail($tmpId);
            $abiIdTemplate->id_name  =  $request->tempName;
            $abiIdTemplate->width    =  $request->tempWidth;
            $abiIdTemplate->height   =  $request->tempHeight;
            $abiIdTemplate->update();

            DB::commit();
            return redirect()->back()->with([
                'success'  =>   'Id Template update successful',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }
    }

    public function getTempDetail(Request $request){
        //dd($request->all());
        $tmpId  =   Hashids::decode($request->idCardId)[0];
        $temDetail  =   IdCard::findOrFail($tmpId,['id_name','width','height','background_image']);
        return response()->json([
            'status'=>'success',
            'temDetail'=>$temDetail
        ]);
    }

    public function saveIdTemplate(Request $request){
        //dd($request->all());
        $request->validate([
            'tempName'    =>  'required|max:40',
            'tempWidth'   =>  'required|numeric',
            'tempHeight'  =>  'required|numeric',
            'tempFor'     =>  'required',
            'temp_background'     =>  'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        DB::beginTransaction();
        try{
            //extension
            $filenameWithExt=$request->file('temp_background')->getClientOriginalName();
            //get file name
            $filename=pathinfo($filenameWithExt,PATHINFO_FILENAME);
            //get file extension
            $extension=$request->file('temp_background')->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore=$filename.'_'.time().'.'.$extension;

            $request->file('temp_background')->storeAs('public/IdCard',$fileNameToStore);

            $saveIdTemplate = new IdCard;
            $saveIdTemplate->id_name  =  $request->tempName;
            $saveIdTemplate->width    =  $request->tempWidth;
            $saveIdTemplate->height   =  $request->tempHeight;
            $saveIdTemplate->id_for   =  $request->tempFor;
            $saveIdTemplate->background_image   =  $fileNameToStore;
            $saveIdTemplate->save();

            //dd('aa');
            DB::commit();
            return redirect()->route('edit-id-template',[Hashids::encode($saveIdTemplate->id)])->with([
                'success'  =>   'Id Template save successful',
                'width'    =>   $saveIdTemplate->width,
                'height'   =>   $saveIdTemplate->height,
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }
    }

    public function getAllIdTemplates(){
        $allTemplates   =   IdCard::where('status','=','active')->get();
       /* return view('id_card.id_templates',[
            'allTemplates'  =>  $allTemplates
        ]);*/
        return view('id_card.id_templates_new',[
            'allTemplates'  =>  $allTemplates
        ]);
    }

    public function allElement(Request $request){
        $tmpId  =   Hashids::decode($request->idCardId)[0];
        //$allIdElements  =   IdCardElement::where('id_card_id','=',$tmpId)->get(['id','height as h','width as w','top as y','left as x','dynamic_field_id as dfId'])->toArray();
        //$allIdElements = IdCard::from('id_cards as id')
        $allIdElements = DB::table('id_cards as id')
            ->join('id_card_elements as idele', 'id.id', '=', 'idele.id_card_id')
            ->join('dynamic_fields as df', 'idele.dynamic_field_id', '=', 'df.id')
            ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
            ->where('id.id', '=' ,$tmpId)
            ->where('idele.dynamic_field_id', '!=' ,null)
            ->select('df.label_name', 'df.field_id', 'idele.id as id','idele.height as h','idele.width as w','idele.top as y','idele.left as x','idele.dynamic_field_id as dfId', 'ft.field_type')
            ->orderBy('df.label_name', 'ASC')
            ->get()
            //->withTrashed()
            ->toArray();
        //dd($allIdElements);

        $allStaticElements  =   IdCardElement::where([
                                    'id_card_id' => $tmpId,
                                    'dynamic_field_id' => null
                                        ])->get(['id','height as h','width as w','top as y','left as x', 'static_field_text'])
                                    ->toArray();

        $temDetail     =    IdCard::findOrFail($tmpId);
        $groupType     =    GroupType::where('group_type', '=', $temDetail->id_for)->first();
        //$dynamicFields =    DynamicField::from('dynamic_fields as df')
        $dynamicFields =    DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->where('dynamic_groups.group_type_id', $groupType->id)
                ->select('df.label_name', 'field_types.field_type', 'df.field_id', 'df.id as dfId')
                ->orderBy('df.label_name', 'ASC')
                ->get();
                //->toArray();

        //dd($dynamicFields);
        return response()->json([
            'status'        =>  'success',
            'allIdElements' =>  MyHelper::hashDBIds(['id','dfId'],$allIdElements),
            'tempDetails'   =>  IdCard::findOrFail($tmpId,['width','height']),
            'dynamicFields' =>  MyHelper::hashDBIds(['dfId'],get_object_vars($dynamicFields)),
            'allStaticElements' =>  MyHelper::hashDBIds(['id'],$allStaticElements),
        ]);
    }

    public function dragResizeElement(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try{
            //dd('aa');
            $elementId      =   Hashids::decode($request->eleId)[0];
            $findElementAbi =   IdCardElement::findOrFail($elementId);
            if ($request->type=="resize"){
                $findElementAbi->height     =   $request->height;
                $findElementAbi->width      =   $request->width;
            }
            $findElementAbi->top        =   $request->yaxis;
            $findElementAbi->left       =   $request->xaxis;
            $findElementAbi->update();
            DB::commit();
            $myData =   [
                'id' =>   $request->eleId,
                'x'  =>   $findElementAbi->left,
                'y'  =>   $findElementAbi->top,
                'w'  =>   $findElementAbi->width,
                'h'  =>   $findElementAbi->height,
            ];

            return response()->json([
                'status'    =>  'success',
                'myData'    =>  $myData,
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function addElement(Request $request){
        //dd($request->all());
        $cardId =   Hashids::decode($request->id)[0];
        DB::beginTransaction();
        $existsIds  =   [];
        try{
            if ($request->selectedItems !== []){
                //dd('aa');
                foreach ($request->selectedItems as $singleItem){
                    //dd($singleItem);
                    $dfIdDecode =   Hashids::decode($singleItem['dfId'])[0];
                    if (!IdCardElement::where([
                        'id_card_id'        =>  $cardId,
                        'dynamic_field_id'  => $dfIdDecode
                    ])->exists()) {
                        $saveElementAbi = new IdCardElement;
                        $saveElementAbi->id_card_id       = $cardId;
                        $saveElementAbi->dynamic_field_id = $dfIdDecode;
                        $saveElementAbi->height           = 50;
                        $saveElementAbi->width            = 50;
                        $saveElementAbi->top              = 50;
                        $saveElementAbi->left             = 50;
                        $saveElementAbi->save();
                        $existsIds[]  = $dfIdDecode;
                    }
                    else{
                        $existsIds[]  = $dfIdDecode;
                    }
                }
                //dd($existsIds);
                if (!empty($existsIds)){
                    //delete unselected
                    $result =   IdCardElement::from('id_card_elements as idele')
                        ->where('idele.id_card_id','=',$cardId)
                        ->whereNotIn('idele.dynamic_field_id', $existsIds)
                        ->get(['id'])
                        ->toArray();
                    //dd($result);
                    if (IdCardElement::destroy($result)){
                    }
                    else{
                    }
                }
            }
            else{
                //dd('bb');
                if (IdCardElement::where('id_card_id', '=' ,$cardId)->exists()){
                    IdCardElement::where('id_card_id', '=' ,$cardId)->delete();
                }
            }
            //dd('ww');
            DB::commit();

            //$allIdElements  =   IdCardElement::where('id_card_id','=',$cardId)->get(['id','height as h','width as w','top as y','left as x','dynamic_field_id as dfId'])->toArray();
            $allIdElements = IdCard::from('id_cards as id')
                            ->join('id_card_elements as idele', 'id.id', '=', 'idele.id_card_id')
                            ->join('dynamic_fields as df', 'idele.dynamic_field_id', '=', 'df.id')
                            ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
                            ->where('id.id', '=' ,$cardId)
                            ->where('idele.dynamic_field_id', '!=' ,null)
                            ->select('df.label_name', 'df.field_id', 'idele.id as id', 'idele.height as h', 'idele.width as w', 'idele.top as y', 'idele.left as x', 'dynamic_field_id as dfId', 'ft.field_type')
                            ->orderBy('df.label_name', 'ASC')
                            ->get()
                            ->toArray();

            $temDetail      =   IdCard::findOrFail($cardId);
            $groupType      =   GroupType::where('group_type', '=', $temDetail->id_for)->first();
            $dynamicFields  =   DynamicField::from('dynamic_fields as df')
                                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                                ->where('dynamic_groups.group_type_id', $groupType->id)
                                ->select('df.label_name', 'field_types.field_type', 'df.field_id', 'df.id as dfId')
                                ->orderBy('df.label_name', 'ASC')
                                ->get()
                                ->toArray();

            //dd($allIdElements);
            //dd('zz');

            return response()->json([
                        'status'    =>  'success',
                        'dynamicFields' =>  MyHelper::hashDBIds(['dfId'],$dynamicFields),
                        'allIdElements' =>  MyHelper::hashDBIds(['id','dfId'],$allIdElements),
                        //'tempDetails'   =>  IdCard::findOrFail($cardId,['width','height']),
                        //'id'        =>  Hashids::encode($saveElementAbi->id),
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function getEditIdTemplate($tid){
        $tmpId  =   Hashids::decode($tid)[0];
        /*return view('id_card.edit_id_template',[
            'tid'   =>  $tid,
            'tempDetails'   =>  IdCard::findOrFail($tmpId,['width','height','background_image']),
        ]);*/
        return view('id_card.edit_id_template_new',[
            'tid'   =>  $tid,
            'tempDetails'   =>  IdCard::findOrFail($tmpId,['width','height','background_image']),
        ]);
    }

    public function getViewIdTemplate($tid){
        $tmpId  =   Hashids::decode($tid)[0];
        /*return view('id_card.view_id_template',[
            'tid'   =>  $tid,
            'tempDetails'   =>  IdCard::findOrFail($tmpId,['width','height','background_image']),
        ]);*/
        return view('id_card.view_id_template_new',[
            'tid'   =>  $tid,
            'tempDetails'   =>  IdCard::findOrFail($tmpId,['width','height','background_image']),
        ]);
    }

    public function photoEditor(){
        $groupType      =   GroupType::where('group_type', '=', "student")->first();
        $dynamicFields  =   DB::table('dynamic_fields as df')
            ->join('dynamic_groups as dg', 'df.dynamic_group_id', '=', 'dg.id')
            ->join('field_types as ft', 'df.field_type_id', '=', 'ft.id')
            ->where([
                'dg.group_type_id'  =>   $groupType->id,
                'df.deleted_at' =>  null,
                'dg.deleted_at' =>  null,
                'ft.deleted_at' =>  null,
            ])
            ->select('df.label_name', 'ft.field_type', 'df.field_id', 'df.id as dfId')
            ->orderBy('df.label_name', 'ASC')
            ->get()
            ->toArray();
//        dd($dynamicFields);
        $data   =   [
            'dynamicFields' =>  $dynamicFields
        ];

        return view('id_card.photo_editor',$data);
    }

}

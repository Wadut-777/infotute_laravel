<?php

namespace App\Http\Controllers\Certificate;

use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\AssessmentGradings\Transcript;
use App\models\AssessmentGradings\TranscriptDynamicOption;
use App\models\AssessmentGradings\TranscriptFixedOption;
use App\models\Certificate\CertificateBorder;
use App\models\Clas;
use App\models\CustomTemplate\CustomTemplate;
use App\models\CustomTemplate\Template;
use App\models\DynamicField;
use App\models\DynamicGroup;
use App\models\FieldOption;
use App\models\GroupType;
use App\models\IdCard\IdCard;
use App\models\IdCard\IdCardElement;
use App\models\Parents\ParentGuardian;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Template\TemplateImage;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;
use Barryvdh\Snappy\Facades\SnappyPdf;

class CertificateController extends Controller{

    private $currentSessionId;

    public function getStudentDynamicFields(){
        $allDynamicFields   =   DB::table('dynamic_fields as df')
            ->join('dynamic_groups as dg','dg.id','=','df.dynamic_group_id')
            ->join('group_types as gt','gt.id','=','dg.group_type_id')
            ->where('group_type','student')
            ->select('df.id','df.label_name')
            ->get();
        return response()->json([
            'allDynamicFields'  =>  $allDynamicFields,
        ]);
    }

    public function viewTranscript($sid,$tid){
        $studentId      =   Hashids::decode($sid)[0];
        $transcriptId   =   Hashids::decode($tid)[0];

        //$allDynamicFields   =   DynamicField::orderBy('label_name','ASC')->get();

        /*$allDynamicFields   =   DB::table('dynamic_fields as df')
            ->join('dynamic_groups as dg','dg.id','=','df.dynamic_group_id')
            ->join('group_types as gt','gt.id','=','dg.group_type_id')
            ->where('group_type','student')
            ->get();*/


        /*$fixedOptions    =   [];
        $dynamicOptions  =   [];

        $checkTranscript    =   Transcript::findOrfail($transcriptId);
        if ($checkTranscript){
            $retrieveFixedOptions     =   TranscriptFixedOption::select('option_name')
                ->where('fk_transcript_id','=',$transcriptId)
                ->get();

            foreach ($retrieveFixedOptions as $value){
                array_push($fixedOptions,$value->option_name);
            }

            $retrieveDynamicOptions   =   TranscriptDynamicOption::where('fk_transcript_id',$transcriptId)->get();

            foreach ($retrieveDynamicOptions as $value){
                array_push($dynamicOptions,(string)$value->fk_dynamic_field_id);
            }

            return view('students.view-template',[
                'dynamicOptions'    =>  $dynamicOptions,
                'fixedOptions'      =>  $fixedOptions,
                'template_name'     =>  $checkTranscript->template_type,
                'transcript_name'   =>  $checkTranscript->transcript_name,
                'allDynamicFields'  =>  $allDynamicFields
            ]);
        }*/

        return view('students.view-template',[
            //'allDynamicFields'  =>  $allDynamicFields,
            'tid'               =>  $tid,
            'sid'               =>  $sid,
        ]);
    }

    public function myTranscripts($sid){
        $myTranscripts  =   Transcript::where([
                'status'      =>  'active',
                'deleted_at'  =>  null,
        ])->get();

        return view('students.student-templates',[
            'myTranscripts'    =>  $myTranscripts,
            'sid'              =>  $sid,
            'student_id'              =>  $sid,
        ]);
    }

    public function downloadCertificate(Request $request,$cid){
        $myCertificate  =   Template::findOrFail(Hashids::decode($cid)[0]);
        //dd($myCertificate->template_link);
        $allMappings    =   $this->allMappings();
        //change values
        $allMappings['inst_name']   =   'Abi School';
        $allMappings['username']    =   'Abinash Talukdar';
        $allMappings['inst_url']    =   'http://www.google.co.in';
        /*return view('Templates.'.$myCertificate->template_link,[

        ],$allMappings);*/

        $pdf = SnappyPdf::loadView('Templates.'.$myCertificate->template_link,$allMappings);
        return $pdf->download('Certificate.pdf');
    }

    public function viewCertificate(Request $request,$cid){
        $myCertificate  =   Template::findOrFail(Hashids::decode($cid)[0]);
        //dd($myCertificate->template_link);
        $allMappings    =   $this->allMappings();
        //change values
        $allMappings['inst_name']   =   'Abi School';
        $allMappings['username']    =   'Abinash Talukdar';
        $allMappings['inst_url']    =   'http://www.google.co.in';
        return view('Templates.'.$myCertificate->template_link,[

        ],$allMappings);
    }

    public function myCertificates($sid){

        $myCertificates =   Template::where('template_type','certificate')->get();
        $allMappings    =   $this->allMappings();
        //change values
        $allMappings['inst_name']='Abi School';
        $allMappings['username']='Abinash Talukdar';

        return view('certificates.my-certificates',[
            'myCertificates'    =>  $myCertificates,
            'sid'               =>  $sid,
            'student_id'        =>  $sid
        ],$allMappings);
    }

    public function previewCertificate(Request $request){
        //dd($request->all());
        $html = '<html><head><title>My Title</title></head><body><h1>Abinash</h1></body></html>';
        //$html = '<html><head><title>My Title</title></head><body><h1>Abinash</h1></body></html>';

        $pdf = SnappyPdf::loadView('Templates.default_other',[
            'inst_name' =>  'inst_name',
            'username'  =>  'username',
            'inst_url'  =>  'inst_url',
            'password'  =>  'password'
        ]);
        // download pdf
        return $pdf->download('userlist.pdf');

        /*return SnappyPdf::loadHTML($html)->setPaper('a4')->setOrientation('landscape')->setOption('margin-bottom', 0)->save('myfile.pdf')  ;*/
    }

    public function saveBackgroundImage(Request $request){
        //dd($request->all());
        $request->validate([
            'certificate_background_image'  =>  'required'
        ]);

        if ($request->hasFile('certificate_background_image')) {
            $file = $request->file('certificate_background_image');
            if ($file->isValid()) {
                $filenameWithExt    =   $file->getClientOriginalName();
                $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
                $extension          =   $file->getClientOriginalExtension();
                $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
                $path=$file->storeAs('public/Templates/Certificate_border',$fileNameToStore);

                $newImage   = new CertificateBorder;
                $newImage->background_image_name   =   $fileNameToStore;
                $newImage->save();

            } else {
                $message = 'An error occurred while uploading the file.';
            }
        } else {
            $message = 'No file uploaded.';
        }
        return redirect()->back()->with('success','Background Image save Successful');

    }

    public function certificateBackgroundImage(){
        $allBackgroundImages =    CertificateBorder::where('status','active')->orderBy('id','DESC')->get();
        return view('certificates.certificate-background-image',[
            'allBackgroundImages'   =>  $allBackgroundImages
        ]);
    }

    public function displayServerImage(){

        $allTemplateImages =    TemplateImage::where('status','active')->orderBy('id','DESC')->get();
        return view('certificates.all-images',[
            'allTemplateImages' =>  $allTemplateImages,
        ]);
    }

    public function sendToServerImage(Request $request){
        //dd($request->all());
        $CKEditor = $request->input('CKEditor');
        $funcNum  = $request->input('CKEditorFuncNum');
        $message  = $url = '';
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            if ($file->isValid()) {
                $filenameWithExt    =   $file->getClientOriginalName();
                $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
                $extension          =   $file->getClientOriginalExtension();
                $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
                $path=$file->storeAs('public/Templates/Images',$fileNameToStore);

                $newImage   = new TemplateImage;
                $newImage->image_name   =   $fileNameToStore;
                $newImage->save();


                //$file->move(public_path().'/wysiwyg/', $filename);
                $url = asset('/storage/Templates/Images/'.$fileNameToStore);
            } else {
                $message = 'An error occurred while uploading the file.';
            }
        } else {
            $message = 'No file uploaded.';
        }
        return response()->json([
            'url'       => $url,
        ],200,[],JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);
    }

    public function detailTemplate(Request $request,$tid){
        $cer_bor  =   asset('/storage/Templates/certificate_border.png');

        $template_id    =   Hashids::decode($tid)[0];
        //dd($template_id);
        $retrieveTemplate   =   Template::findOrFail($template_id);
        return view('certificates.template-certificate',[
            'template_id'     =>  $tid,
            'template_name'   =>  $retrieveTemplate->name,
            'template_type'   =>  $retrieveTemplate->template_type,
            'template_path'   =>  'Templates.'.$retrieveTemplate->template_link,
            'edit'            =>  1,
            'cer_bor'         =>  $cer_bor,
        ],$this->allMappings());
    }

    public function allTemplates(){
        $allTemplates   =  Template::orderBy('id','DESC')->get();

        return view('certificates.all-templates',[
            'allTemplates' =>  $allTemplates
        ]);
    }

    //save & update template
    public function saveDocTemplate(Request $request){
        //dd($request->all());

        $template_link  =   str_replace(' ', '', $request->template);
        if ($request->template_id<>null){
            $request->validate([
                'template'       =>  'required',
                //'editor'         =>  'required',
            ]);

            $template_id        =   Hashids::decode($request->template_id)[0];
            $retrieveTemplate   =   Template::findOrFail($template_id);

            Storage::disk('local')->delete('public/Templates/'.$retrieveTemplate->template_link.'.blade.php');

            $tem_link   =   $template_link.time();
            Storage::disk('local')->put('public/Templates/'.$tem_link.'.blade.php', $request->editor);

            $retrieveTemplate->name           =   $request->template;
            $retrieveTemplate->template_link  =   $tem_link;
            $retrieveTemplate->update();
        }
        else{
            $request->validate([
                'template'       =>  'required',
                'template_type'  =>  'required',
                //'editor'         =>  'required',
            ]);
            $tem_link   =   $template_link.time();
            if ($request->template_type=='certificate'){
                Storage::disk('local')->put('public/Templates/'.$tem_link.'.blade.php', $request->editor_certificate);
            }
            else{
                Storage::disk('local')->put('public/Templates/'.$tem_link.'.blade.php', $request->editor_other);
            }
            $newTemplate =  new Template;
            $newTemplate->name            = $request->template;
            $newTemplate->template_type   = $request->template_type;
            $newTemplate->template_link   = $tem_link;
            $newTemplate->save();
        }

        return redirect()->route('all-templates')->with('success','Template saved successful');

    }

    public function customTemplate(){

        $cer_bor   =   asset('/storage/Templates/Certificate_border/certificate_border.png');

        return view('certificates.template-certificate',[
            'template_id'                =>  '',
            'template_name'              =>  '',
            'template_path_other'        =>  'Templates.default_other',
            'template_path_certificate'  =>  'Templates.default_certificate',
            'edit'                       =>  0,
            'cer_bor'                    =>  $cer_bor,
        ],$this->allMappings());
    }

    public function allMappings(){
        return $data    =   [
            'inst_name'           =>     '{{$inst_name}}',
            'username'            =>     '{{$username}}',
            'inst_url'            =>     '{{$inst_url}}',
            'password'            =>     '{{$password}}',
        ];
    }

    public function transferCertificate(){
        $login = Login::where(['status' => 'tc'])->get();

        $student_all_details=[];
        foreach ($login as $key=>$log){
            $student = MyHelper::singleUserDetail($log->user_id,'student');
            // dd($student);
            /* $singleDetail   =   AdmittedStudent::findOrFail($student['id']);
             $sectionName    =   Section::findOrFail($singleDetail->section_id);
             $className      =   Clas::findOrFail($sectionName->classid);
             $coreSubjects   =   MyHelper::academic("subjects",$this->currentSessionId,$singleDetail->section_id,null,null,null,null,"Core");
             dd($coreSubjects);*/
            $groupType = GroupType::where('group_type', "student")->first();
            $allDynamicFields=DB::table('dynamic_fields as df')
                ->join('dynamic_groups as dg', 'dg.id', 'df.dynamic_group_id')
                ->join('field_types as ft', 'ft.id', 'df.field_type_id')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'dg.group_type_id'  =>  $groupType->id,
                    'dg.deleted_at'     =>  null,
                    'df.deleted_at'     =>  null,
                    'df.status'         =>  "active",
                    'dg.status'         =>  "active",
                ])
                ->orderBy('df.position',"ASC")
                ->select('fr.rule_type','df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id','df.field_id','df.char_limit','fr.rule_type')
                ->get();
            //    dd($allDynamicFields);
            $details1 = DB::table('student_inserts as si')
                ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'si.student_id' =>  $log->user_id,
                    'si.deleted_at' =>  null,
                    'df.deleted_at'     => null,
                    'dg.deleted_at'     => null,
                    'ft.deleted_at'     => null,
                    'fr.deleted_at'     => null,
                ])
                ->whereIn('ft.field_type',['text','textarea','file'])
                ->select('fr.rule_type','df.dynamic_group_id','df.label_name',DB::raw("null as foid"),'ft.field_type as ftype','si.value','df.id as dfid','df.char_limit')
                ->get();
            $details2 = DB::table('student_inserts as si')
                ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_options as fo', 'fo.id', 'si.value')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'si.student_id' =>  $log->user_id,
                    'si.deleted_at' =>  null,
                    'df.deleted_at'     => null,
                    'dg.deleted_at'     => null,
                    'ft.deleted_at'     => null,
                    'fo.deleted_at'     => null,
                    'fr.deleted_at'     => null,
                ])
                ->whereIn('ft.field_type',['select','radio','checkbox'])
                //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
                ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','si.value','df.id as dfid')
                ->get();
            $details    =   $details1->merge($details2);
            //  dd($details);
            $options=FieldOption::all();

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

        return view('certificates.transfer-certificate',[
            'student_all_details' => $student_all_details,
            'details' => $details,
            'options' => $options,
            'allDynamicFields' => $allDynamicFields,
            /*'coreSubjects' => $coreSubjects,*/
        ]);
    }

    public function getAllIdTemplatesCertificates(Request $request){
        $allTemplates   =   IdCard::where('status','=','active')->get();

        return view('certificates.id_templates_certificate',[
            'allTemplates'  =>  $allTemplates
        ]);
    }

    public function allTemplateUsersCertificate(Request $request){
        $tmpId        =   Hashids::decode($request->tId)[0];
        $type = IdCard::where([
            'id'   =>  $tmpId
        ])->first(['id_for']);
        //   dd($type);
        $tempDetails  =   IdCard::findOrFail($tmpId,['width','height','id_for','id_name']);
        if ($tempDetails->id_for=='tc'){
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
            return view('certificates.all_template_users_certificate',[
                'type'                  =>  $type,
                'tid'                   =>  $request->tId,
                'tempDetails'           =>  $tempDetails,
                'student_all_details'   =>  $student_all_details
            ]);
        }
        else{
            dd('not for students');
        }
    }

    public function displayIdTemplateCertificate(Request $request,$tId,$sId){
        //dd($request->all(),$tId,$sId);
        $tmpId      =   Hashids::decode($tId)[0];
        $studentId  =   Hashids::decode($sId)[0];

        $login = Login::where(['status' => 'tc', 'id'=>$studentId])->get();

        $student_all_details=[];
        foreach ($login as $key=>$log){
            $student = MyHelper::singleUserDetail($log->user_id,'student');
          //   dd($student);

            $groupType = GroupType::where('group_type', "student")->first();
            $allDynamicFields=DB::table('dynamic_fields as df')
                ->join('dynamic_groups as dg', 'dg.id', 'df.dynamic_group_id')
                ->join('field_types as ft', 'ft.id', 'df.field_type_id')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'dg.group_type_id'  =>  $groupType->id,
                    'dg.deleted_at'     =>  null,
                    'df.deleted_at'     =>  null,
                    'df.status'         =>  "active",
                    'dg.status'         =>  "active",
                ])
                ->orderBy('df.position',"ASC")
                ->select('fr.rule_type','df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id','df.field_id','df.char_limit','fr.rule_type')
                ->get();
            //    dd($allDynamicFields);
            $details1 = DB::table('student_inserts as si')
                ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'si.student_id' =>  $log->user_id,
                    'si.deleted_at' =>  null,
                    'df.deleted_at'     => null,
                    'dg.deleted_at'     => null,
                    'ft.deleted_at'     => null,
                    'fr.deleted_at'     => null,
                ])
                ->whereIn('ft.field_type',['text','textarea','file'])
                ->select('fr.rule_type','df.dynamic_group_id','df.label_name',DB::raw("null as foid"),'ft.field_type as ftype','si.value','df.id as dfid','df.char_limit')
                ->get();
            $details2 = DB::table('student_inserts as si')
                ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_options as fo', 'fo.id', 'si.value')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'si.student_id' =>  $log->user_id,
                    'si.deleted_at' =>  null,
                    'df.deleted_at'     => null,
                    'dg.deleted_at'     => null,
                    'ft.deleted_at'     => null,
                    'fo.deleted_at'     => null,
                    'fr.deleted_at'     => null,
                ])
                ->whereIn('ft.field_type',['select','radio','checkbox'])
                //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
                ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','si.value','df.id as dfid')
                ->get();
            $details    =   $details1->merge($details2);
            //  dd($details);
            $options=FieldOption::all();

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

        return view('certificates.transfer-certificate',[
            'student_all_details' => $student_all_details,
            'details' => $details,
            'options' => $options,
            'allDynamicFields' => $allDynamicFields,
            /*'coreSubjects' => $coreSubjects,*/
        ]);
    }
}

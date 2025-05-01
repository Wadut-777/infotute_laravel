<?php

namespace App\Http\Controllers\Template;

use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\AssessmentGradings\GradePeriod;
use App\models\CustomTemplate\CustomTemplate;
use App\models\CustomTemplate\CustomTemplateClass;
use App\models\CustomTemplate\CustomTemplateResult;
use App\models\DynamicGroup;
use App\models\Examination\ExamPlan;
use App\models\Examination\ExamPlanGradePeriod;
use App\models\FieldOption;
use App\models\FieldRule;
use App\models\FieldType;
use App\models\FieldValidation;
use App\models\Parents\ParentGuardian;
use App\models\Report\FieldDisplayType;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Students\TcSerialNoDynamic;
use App\Services\MyHelper;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use http\Client\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Milon\Barcode\DNS1D;
use Milon\Barcode\DNS2D;
use Vinkla\Hashids\Facades\Hashids;
use Intervention\Image;
use Chumper\Zipper\Zipper;
use App\models\GroupType;

class TemplateController extends Controller{

    public function __construct(){
//        $this->currentSessionId   =   MyHelper::currentSessionId();
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            return $next($request);
        });
    }

    public function templateLoad(Request $request,$template_id,$section_id,$type){
        if ($type=="students") {
            $sectionId = Hashids::decode($section_id)[0];
            $sectionStudents = MyHelper::allUsers('students', $this->currentSessionId, null, $sectionId);
            $students = $sectionStudents['details'];
//            dd($students);
            return view('custom_templates.load-template.load-template',[
                'section_id'    =>  $section_id,
                'template_id'    =>  $template_id,
                'students'      =>  $students,
                'type'          =>  $type
            ]);
        }
        elseif ($type=="teachers"){
            $applications = MyHelper::allUsers('teachers');
            //dd($students);
            return view('custom_templates.load-template.load-template',[
                'applications'      =>  $applications,
                'template_id'    =>  $template_id,
                'type'          =>  $type
            ]);
        }
        elseif ($type=="staff"){

        }
        else{
            dd('others');
        }


    }

    public function templateSectionStudents(Request $request){
        $sectionId  =   Hashids::decode($request->sid)[0];
        $temp_id    =   $request->tid;
//        dd($sectionId);
        $sectionStudents    =   MyHelper::allUsers('students',$this->currentSessionId,null,$sectionId);
        $students   =   $sectionStudents['details'];
        $names = array();

        foreach ($students as  $key=>$val)
        {
            $names[$key] = $val['roll_number'];
        }

        array_multisort($names, SORT_ASC, $students);
        //dd($students);
        $tid    =   Hashids::decode($temp_id)[0];
        //dd($tid);
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
//        dd($request->check);
       /* return view('custom_templates.section_students',[
            'students' =>  $students,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid
        ]); */
        return view('custom_templates.section_students_new',[
            'students' =>  $students,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid,
            'retrieveTemplate'  =>  $retrieveTemplate,
            'all'   =>  true,
            'dynamicField'  =>  [],
            'check' =>  $request->check
        ]);
    }

    public function templateDetail(Request $request){
//        dd($request->check);
        $tid    =   Hashids::decode($request->tid)[0];
       // dd($tid);
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
        $applicable =   $retrieveTemplate->applicable;
        if ($applicable=="student"){
//            dd($request->tid);
            if ($retrieveTemplate->type=="tc"||$retrieveTemplate->type=="certificate"||$retrieveTemplate->type=="badges"){
                $custom_result_template =   CustomTemplateResult::where([
                    'cus_temp_id'   =>  $tid,
                ])->get(['type','type_id','image_name']);
                $applications   =   [];
                foreach ($custom_result_template as $result){
                    $user   =   MyHelper::singleUserDetail($result->type_id,$result->type);
                    $applications[] =   $user;
//                    dd($user);
                }
                $groupType      =   GroupType::where('group_type', "student")->first();

                $dynamicGroup   =   DynamicGroup::where([
                    'dynamic_groups.group_type_id'  =>  $groupType->id,
                    'dynamic_groups.group_name'     =>  $retrieveTemplate->name
                ])->first();
                $dynamicGroup_name  =   "";
                if ($dynamicGroup){
                    $dynamicGroup_name  =   $dynamicGroup->group_name;
                }
                else{
                    return redirect()->back()->with('error',"Add Dynamic form Group : $retrieveTemplate->name");
//                    $dynamicGroup_name  =   $retrieveTemplate->type;
                }

                $dynamicField = DB::table('dynamic_fields as df')
                    ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                    ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                    ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                    ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                    ->where([
                        'dynamic_groups.group_type_id'  =>  $groupType->id,
                        'dynamic_groups.deleted_at'     =>  null,
                        'df.deleted_at'                 =>  null,
                        'df.status'                     =>  "active",
//                    'dynamic_groups.status'         =>  "active",
                        'dynamic_groups.group_name'     =>  $dynamicGroup_name
                    ])
                    ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id as dfId', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id','df.char_limit','df.otp_validation','field_types.field_type as ftype')
                    ->orderBy('df.position', 'ASC')
                    ->limit(2)
                    ->get();

//                dd($custom_result_template);

//            dd($applications);
                return view('custom_templates.custom_template_details_std',[
                    'applications'           =>  $applications,
                    'tid'               =>  $request->tid,
                    'applicable' => $applicable,
                    'type'              =>  "Students",
                    'temp_id'               =>  $request->tid,
                    'dynamicField'  =>  $dynamicField,
                    'check' =>  $request->check,
                    'retrieveTemplate'  =>  $retrieveTemplate
                ]);
            }
            else {
                $classes = MyHelper::academic("classes", $this->currentSessionId);
                $sections = MyHelper::academic("sections", $this->currentSessionId);
                //dd($classes,$sections);
                /*  return view('custom_templates.custom_template_details',[
                      'classes'       =>  $classes,
                      'sections'      =>  $sections,
                      'applicable'    =>  $applicable,
                      'tid'           =>  $request->tid,
                  ]); */
                return view('custom_templates.custom_template_details_new', [
                    'classes' => $classes,
                    'sections' => $sections,
                    'applicable' => $applicable,
                    'tid' => $request->tid,
                    'temp_id' => $tid,
                    'check' =>  $request->check,
                    'retrieveTemplate'  =>  $retrieveTemplate
                ]);
            }
        }
        elseif ($applicable=="teacher"){
            //dd('teacher');
            $applications   =   MyHelper::allUsers('teachers');
            $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
//            dd($applications);
            /*return view('custom_templates.custom_template_details_tea_staff',[
                'applications'           =>  $applications,
                'temp_id'               =>  $request->tid,
                'type'              =>  "Teachers"
            ]);*/
            return view('custom_templates.custom_template_details_tea_staff_new',[
                'applications'           =>  $applications,
                'temp_id'               =>  $request->tid,
                'retrieveTemplate'      =>  $retrieveTemplate,
                'type'              =>  "Teachers",
                'all'   =>  true
            ]);

        }
        elseif ($applicable=="staff"){
            $applications   =   MyHelper::allUsers('staffs');
            $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
//            dd($applications);
         /*   return view('custom_templates.custom_template_details_tea_staff',[
                'applications'           =>  $applications,
                'temp_id'               =>  $request->tid,
                'type'              =>  "Staffs"
            ]);*/
            return view('custom_templates.custom_template_details_tea_staff_new',[
                'applications'           =>  $applications,
                'temp_id'               =>  $request->tid,
                'retrieveTemplate'      =>  $retrieveTemplate,
                'type'              =>  "Staffs",
                'all'   =>  true
            ]);
        }
        else{
            dd('other');
        }
    }

    public function deleteCustomTemplate(Request $request){
//        dd($request->all());
        $request->validate([
            'templateId'    =>  'required|exists:custom_templates,id'
        ]);
        DB::beginTransaction();
        try{
            if (!CustomTemplateResult::where([
                'cus_temp_id'   =>  $request->templateId
            ])->exists()) {
                $deleteTemplate = CustomTemplate::destroy($request->templateId);
                DB::commit();
                return response()->json([
                    'status' => "success",
                    'message' => "Template deleted successfully"
                ]);
            }
            return response()->json([
                'status' => "error",
                'message' => "Template generated for user"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' =>  "error",
                'message' =>  $e->getMessage()
            ]);
        }
    }

    public function saveNewCustomTemplate(Request $request){
//        dd($request->all());
        $request->validate([
            'template_name'         =>  'required|unique:custom_templates,name,NULL,id,deleted_at,NULL',
            'template_type'         =>  'required',
            'template_applicable'   =>  'required',
            'template_width'   =>  'required|numeric',
            'template_height'   =>  'required|numeric'
        ]);
        DB::beginTransaction();
        try{
            $newTemplate    =   new CustomTemplate;
            $newTemplate->session_id    =   $this->currentSessionId;
            $newTemplate->name          =   $request->template_name;
            $newTemplate->type          =   $request->template_type;
            $newTemplate->applicable    =   $request->template_applicable;
            $newTemplate->height        =   $request->template_height;
            $newTemplate->width         =   $request->template_width;
            $data   =   0;
            if ($request->blank=="no"){
                $data   =   0;
            }
            else{
                $data   =   1;
            }
            $newTemplate->empty_generate         =   $data;
            $newTemplate->save();

            if($request->class<>null) {
                foreach ($request->class as $class) {
                    $custom_template_classes = new CustomTemplateClass;
                    $custom_template_classes->cus_tem_id = $newTemplate->id;
                    $custom_template_classes->class_id = $class;
                    $custom_template_classes->save();
                }
            }
            DB::commit();
            return redirect()->back()->with('success',"Template added successfully");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }

    }

    public function customTemplates(){
        $user_id =   Hashids::encode(AdmittedStudent::first(['id'])->id);
        $groupType    = GroupType::where('group_type', "student")->first();
        $dynamic_group  =   DynamicGroup::where('group_type_id',$groupType->id)->get(['id','group_name']);
        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->whereIn('field_types.field_type',['text','textarea','select','radio','checkbox'])
            ->select('df.label_name','df.field_id','df.dynamic_group_id','df.id as dfid')
            ->orderBy('df.position', 'ASC')
            ->get();
//         dd($dynamicField);

        $groupType_staff    = GroupType::where('group_type', "staff")->first();
        $dynamic_group_staff  =   DynamicGroup::where('group_type_id',$groupType_staff->id)->get(['id','group_name']);
        $dynamicField_staff = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType_staff->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->whereIn('field_types.field_type',['text','textarea','select','radio','checkbox'])
            ->select('df.label_name','df.field_id','df.dynamic_group_id','df.id as dfid')
            ->orderBy('df.position', 'ASC')
            ->get();

        $groupType_tea    = GroupType::where('group_type', "teacher")->first();
        $dynamic_group_tea  =   DynamicGroup::where('group_type_id',$groupType_tea->id)->get(['id','group_name']);
        $dynamicField_tea = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType_tea->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->whereIn('field_types.field_type',['text','textarea','select','radio','checkbox'])
            ->select('df.label_name','df.field_id','df.dynamic_group_id','df.id as dfid')
            ->orderBy('df.position', 'ASC')
            ->get();
//         dd($dynamicField);

        $allCustomTemplates =   CustomTemplate::where([
            'status'    =>  'active',
            'session_id'    =>  $this->currentSessionId
        ])->get();
        $classes = DB::table('classes')
            ->join('session_classes','session_classes.class_id','classes.id')
            ->where([
                'session_classes.acc_session_id' => $this->currentSessionId,
                'classes.deleted_at' => null,
                'session_classes.deleted_at' => null
            ])
            ->get(['classes.*']);
//             dd($classes);

        return view('custom_templates.custom_templates_new',[
            'allCustomTemplates'    =>  $allCustomTemplates,
            'dynamicField'                  =>  $dynamicField,
            'dynamic_group'         =>  $dynamic_group,
            'user_id'   =>  $user_id,
            'dynamic_group_tea' =>  $dynamic_group_tea,
            'dynamicField_tea'  =>  $dynamicField_tea,
            'dynamic_group_staff'   =>  $dynamic_group_staff,
            'dynamicField_staff'    =>  $dynamicField_staff,
            'classes'    =>  $classes,
        ]);
    }

    public function templateImageSave(Request $request){
//        return $request->all();
//        dd($request->all());
        $image = $request->input('myImage'); // image base64 encoded
//        dd($image);
        preg_match("/data:image\/(.*?);/",$image,$image_extension); // extract the image extension
        $image = preg_replace('/data:image\/(.*?);base64,/','',$image); // remove the type part
//        dd($image);
        $image = str_replace(' ', '+', $image);
        //$imageName = 'image_' . time() . '.' . $image_extension[1]; //generating unique file name;
        $time   =   time();
        $type   =   $request->temp_type;
        $custom_template    =   CustomTemplate::findOrFail(Hashids::decode($request->temp_id)[0]);
        if ($type=="new"||$type=="edit") {
            $imageName = $custom_template->name.'_' . $time . '.' . $image_extension[1]; //generating unique file name;
//            \File::put(storage_path() . '/app/public/custom_templates/templates/' . $imageName, base64_decode($image));
            Storage::disk('public')->put('/custom_templates/templates/'.$imageName, base64_decode($image));
            $custom_template->image_name    =   $imageName;
            $custom_template->update();
        }
        elseif($type=="student"){
//            dd($image_extension);
            //$user_id    =   $request->user_id;
            $user_id    =   Hashids::decode($request->user_id)[0];
            //dd($request->all());
            $check  =   false;
//            dd('aa');
            if ($request->exists('overwrite')){
                if ($request->overwrite==1){
                  $check    =   true;
                }
            }
//            dd($image_extension);
            if (!CustomTemplateResult::where([
                'cus_temp_id'   =>  $custom_template->id,
                'type'          =>  $type,
                'type_id'       =>  $user_id,
            ])->exists()){
                $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
                Storage::disk('public')->put('/custom_templates/templates_result_images/'.$imageName, base64_decode($image));
                $newCusTempResult   =   new CustomTemplateResult;
                $newCusTempResult->cus_temp_id  =   $custom_template->id;
                $newCusTempResult->type         =   $type;
                $newCusTempResult->type_id      =   $user_id;
                $newCusTempResult->image_name   =   $imageName;
                $newCusTempResult->save();
            }
            else{
                if ($check){
                    $deletePrev  =   CustomTemplateResult::where([
                        'cus_temp_id'   =>  $custom_template->id,
                        'type'          =>  $type,
                        'type_id'       =>  $user_id,
                    ])->first();
//                    dd($deletePrev);
                    Storage::delete('public/custom_templates/templates_result_images/' . $deletePrev->image_name);

                    $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
                    Storage::disk('public')->put('/custom_templates/templates_result_images/'.$imageName, base64_decode($image));
                    $overwrite  =   CustomTemplateResult::where([
                        'cus_temp_id'   =>  $custom_template->id,
                        'type'          =>  $type,
                        'type_id'       =>  $user_id,
                    ])->first();
                    $overwrite->image_name   =   $imageName;
                    $overwrite->update();
                }
                else {
                    //exist
                    return response()->json([
                        'status' => 'error',
                        'message' => "Already exist for this user"
                    ]);
                }
            }

        }
        elseif($type=="teacher"){
            //$user_id    =   $request->user_id;
            $user_id    =   Hashids::decode($request->user_id)[0];
            //dd($request->all());
            $check  =   false;
//            dd('aa');
            if ($request->exists('overwrite')){
                if ($request->overwrite==1){
                    $check    =   true;
                }
            }
            if (!CustomTemplateResult::where([
                'cus_temp_id'   =>  $custom_template->id,
                'type'          =>  $type,
                'type_id'       =>  $user_id,
            ])->exists()){
                $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
//                \File::put(storage_path() . '/app/public/custom_templates/templates_result_images/' . $imageName, base64_decode($image));
                Storage::disk('public')->put('/custom_templates/templates_result_images/'.$imageName, base64_decode($image));
                $newCusTempResult   =   new CustomTemplateResult;
                $newCusTempResult->cus_temp_id  =   $custom_template->id;
                $newCusTempResult->type         =   $type;
                $newCusTempResult->type_id      =   $user_id;
                $newCusTempResult->image_name   =   $imageName;
                $newCusTempResult->save();
            }
            else{
                if ($check){
                    $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
                    Storage::disk('public')->put('/custom_templates/templates_result_images/'.$imageName, base64_decode($image));
                    $overwrite  =   CustomTemplateResult::where([
                        'cus_temp_id'   =>  $custom_template->id,
                        'type'          =>  $type,
                        'type_id'       =>  $user_id,
                    ])->first();
                    $overwrite->image_name   =   $imageName;
                    $overwrite->update();
                }
                else {
                    //exist
                    return response()->json([
                        'status' => 'error',
                        'message' => "Already exist for this user"
                    ]);
                }
            }

        }
        elseif($type=="staff"){
            //$user_id    =   $request->user_id;
            $user_id    =   Hashids::decode($request->user_id)[0];
            //dd($request->all());
            $check  =   false;
//            dd('aa');
            if ($request->exists('overwrite')){
                if ($request->overwrite==1){
                    $check    =   true;
                }
            }
            if (!CustomTemplateResult::where([
                'cus_temp_id'   =>  $custom_template->id,
                'type'          =>  $type,
                'type_id'       =>  $user_id,
            ])->exists()){
                $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
//                \File::put(storage_path() . '/app/public/custom_templates/templates_result_images/' . $imageName, base64_decode($image));
                Storage::disk('public')->put('/custom_templates/templates_result_images/'.$imageName, base64_decode($image));
                $newCusTempResult   =   new CustomTemplateResult;
                $newCusTempResult->cus_temp_id  =   $custom_template->id;
                $newCusTempResult->type         =   $type;
                $newCusTempResult->type_id      =   $user_id;
                $newCusTempResult->image_name   =   $imageName;
                $newCusTempResult->save();
            }
            else{
                if ($check){
                    $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
                    Storage::disk('public')->put('/custom_templates/templates_result_images/'.$imageName, base64_decode($image));
                    $overwrite  =   CustomTemplateResult::where([
                        'cus_temp_id'   =>  $custom_template->id,
                        'type'          =>  $type,
                        'type_id'       =>  $user_id,
                    ])->first();
                    $overwrite->image_name   =   $imageName;
                    $overwrite->update();
                }
                else {
                    //exist
                    return response()->json([
                        'status' => 'error',
                        'message' => "Already exist for this user"
                    ]);
                }
            }

        }
        else {

        }
        return response()->json([
            'status'    =>  'success',
        ]);
    }

    public function templatePost(Request $request){
//        dd($request->all());
        $custom_template    =   CustomTemplate::findOrFail(Hashids::decode($request->temp_id)[0]);
        $pre_data = [
            "Name"=>    $custom_template->name,
            "Key"=>     $request->temp_id,
            "Data"  =>  json_decode($request->json('myJson'), JSON_PRETTY_PRINT)
        ];
//        $json_data  =   json_encode($request->json('myJson'), JSON_PRETTY_PRINT);
        $json_data  =   json_encode($pre_data, JSON_PRETTY_PRINT);
//        $jsonFileName = $custom_template->name.'_' . time() . '.' . 'json'; //generating unique file name;
        $jsonFileName = $pre_data['Name'].'_' . time() . '.' . 'json'; //generating unique file name;
        Storage::disk('public')->put('/custom_templates/templates/'.$jsonFileName, $json_data);
        $custom_template->json_name =   $jsonFileName;
        $custom_template->update();
        return response()->json([
            'status'    =>  'success',
        ]);
    }

    function curl_get_contents($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }

	public function templateGet(Request $request){
//        dd($request->all());
        /*try {*/
            $type = $request->temp_type;
            $temp_id = $request->temp_id;
            $custom_template = CustomTemplate::findOrFail(Hashids::decode($temp_id)[0]);
            $jsonFile = storage_path().'/app/public/custom_templates/templates/' . $custom_template->json_name;
//            dd($jsonFile,$custom_template);
            //$jsonFile = asset('/storage/custom_templates/templates/' . $custom_template->json_name);
            $context = stream_context_create(array(
                'http' => array('ignore_errors' => true),
            ));
//            $json = json_decode($this->curl_get_contents($jsonFile));
            $json = json_decode(file_get_contents($jsonFile, false, $context), true);
            //dd($json);
            if ($type == "new") {

            }
            elseif ($type == "edit"){
                //$json = json_decode(file_get_contents($jsonFile, false, $context), true);
            }
            elseif ($type == "student") {
//                dd($custom_template,$type);
                //$user_id      =   $request->user_id;
                $user_id = Hashids::decode($request->user_id)[0];
                $userData = MyHelper::singleUserDetail($user_id, $type);
//                dd($userData);

                /*if ($custom_template->type=="admit"){
                    $exam_plan  =   ExamPlan::where([
                        'name'  =>  $custom_template->name
                    ])->first(['id']);
                    $checkInvoice   =   MyHelper::checkStdInvoice($user_id,$exam_plan->id);
                    if ($checkInvoice=="pending"){
                        return response()->json([
                            'status' => 'error',
                            'data' => "Invoice Pending"
                        ]);
                    }

                }*/

                /*if ($userData['photo']<>null){
                    $values = parse_url($sinStud['photo']);
                    $host = explode('/',$values['path']);
                    //dd($values,$host[4]);
                    if ($host[4]) {
                        $file_path = asset('storage/pre-admission/photos/' . $host[4]);
                        //$image = file_get_contents($sinStud['photo']);
                        $data = file_get_contents($file_path);
                        //dd(base64_encode($file_path));
                        $encode = 'data:image/jpg;base64,' . base64_encode($data);
                        $students[$key]['photo_encode'] = $encode;
                    }
                }
                dd($students);*/
//                dd($userData);
                /*$userData   =   [
                    'school_name'   =>  "St Anthony Gossaigaon Assam",
                    'phone'   =>  "9876543210",
                ];*/
                $objects = $json['Data']['objects'];
                //dd($objects);
//                $objects = $json['Data']['layers'];
                foreach ($objects as $key => $val) {
                    /*$myName =   $val['name'];
                    if(array_key_exists($myName,$userData)){
                        $myText =   $val['text'];
                        $changeText =   $json['Data']['objects'][$key]['text']  =   $userData[$myName];
                    }*/
                    if (array_key_exists('id',$val)) {
                        $myName = $val['id'];
                    }
                    else{
                        $myName =   "";
                    }
                    if ($myName<>"") {
                        //$layer_id   =   $val['id'];
                        if ($val['type'] == "textbox" || $val['type'] == "i-text") {
//                        dd( $json['Data']['layers'][$key]['data'][0][0]['text']);
                            if (isset($myName)) {
                                //dd(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
//                            dd(strlen($json['Data']['objects'][$key]['text']));
                                $def_length = strlen($json['Data']['objects'][$key]['text']);
                                $def_font = $json['Data']['objects'][$key]['fontSize'];
//                                dd($myName);
                                $check  =   FieldDisplayType::where([
                                    'static_field'  =>  $myName,
                                    'user_type' =>  "student"
                                ])->first();
                                if ($check){
                                    if ($check->type=="small"){
                                        $json['Data']['objects'][$key]['text'] = strtolower(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                    }
                                    elseif ($check->type=="caps"){
                                        $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                    }
                                    elseif ($check->type=="title"){
                                        $json['Data']['objects'][$key]['text'] = ucwords(strtolower(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName)));
                                    }
                                    else{
                                        $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                    }
                                }
                                else{
                                    $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                }

                                $modified_length = strlen($json['Data']['objects'][$key]['text']);
//                            dd($def_length,$modified_length);
                                if ($modified_length > $def_length) {
                                    $diff = $modified_length - $def_length;
                                    $result_percentage = 10 + (round($diff / 5)) * 5;
                                    $result_change = round(($result_percentage / 100) * $def_font);
                                    $change = (int)$json['Data']['objects'][$key]['fontSize'] - $result_change;
//                                dd($change);
                                    if ($change <= 0) {
                                        $change = 10;
                                    }
                                    $json['Data']['objects'][$key]['fontSize'] = $change;
                                }
                                if ($json['Data']['objects'][$key]['text'] == "") {
                                    if (array_key_exists($myName, $userData)) {
                                        //$myText = $val['text'];
                                        //$changeText = $sinJson['Data']['objects'][$key]['text'] = $userData[$myName];

                                        if ($check){
                                            if ($check->type=="small"){
                                                $json['Data']['objects'][$key]['text'] = strtolower($userData[$myName]);
                                            }
                                            elseif ($check->type=="caps"){
                                                $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                            }
                                            elseif ($check->type=="title"){
//                                                $json['Data']['objects'][$key]['text'] ="zzz";
                                                $json['Data']['objects'][$key]['text'] = ucwords(strtolower($userData[$myName]));
                                            }
                                            else{
                                                $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                            }
                                        }
                                        else{
                                            $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                        }


                                        $modified_length = strlen($json['Data']['objects'][$key]['text']);
//                            dd($modified_length);
                                        if ($modified_length > $def_length) {
                                            $diff = $modified_length - $def_length;
                                            $result_percentage = 10 + (round($diff / 5)) * 5;
                                            $result_change = round(($result_percentage / 100) * $def_font);
                                            $change = (int)$json['Data']['objects'][$key]['fontSize'] - $result_change;
//                                        dd($change);
                                            if ($change <= 0) {
                                                $change = 10;
                                            }
                                            $json['Data']['objects'][$key]['fontSize'] = $change;
                                        }
                                    } else {
                                        $json['Data']['objects'][$key]['text'] = "";
                                        if ($custom_template->empty_generate == 0) {
                                            return response()->json([
                                                'status' => 'error',
                                                'message' => "Data not available for $myName"
                                            ]);
                                        }
                                    }
                                }
                            }

                        }
                        else if ($val['type'] == "image") {
                            //$find_key    =   array_search($layer_id, array_column($json['Data']['data'], 'id'));
//                        dd($find_key,$layer_id,$json['Data']['data']);
                            if (isset($myName)) {
                                if ($myName == "std_photo") {
//                            dd('ss');
                                    $width = $json['Data']['objects'][$key]['width'];
                                    $height = $json['Data']['objects'][$key]['height'];
                                    if ($userData['photo_name'] <> "sample.jpeg") {
                                        $image = Image\Facades\Image::make(storage_path() . '/app/public/pre-admission/photos/' . $userData['photo_name']);
//                                        dd($key, $width, $height, $image, $userData['photo_name']);
                                        try {
//                                        dd($width,$height);
                                            $image->orientate()
                                                ->resize($width, $height, function ($constraint) {
//                                        ->resize($width, $height, function ($constraint) {
                                                    /*$constraint->aspectRatio();
                                                    $constraint->upsize();*/
                                                })->encode('jpeg');
                                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                                        } catch (\Exception $e) {
                                            dd($key, $width, $height, $val, $e->getMessage());
                                        }
                                    } else {
                                        if ($custom_template->empty_generate == 0) {
                                            return response()->json([
                                                'status' => 'error',
                                                'message' => "Data not available for $myName"
                                            ]);
                                        }
                                    }
                                } else if ($myName == "std_qr") {
                                    $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                                } else if ($myName == "std_barcode") {
                                    $toBase64 = DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                                } else if ($myName == "transcript") {
                                    $image = Image\Facades\Image::make(storage_path() . '/app/public/custom_templates/transcript/aaaa_1659695997.png');
                                    $image->orientate()
                                        ->resize(2420, 3140, function ($constraint) {
                                            /*$constraint->aspectRatio();
                                            $constraint->upsize();*/
                                        })->encode('png');
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                                } else {
                                }
                            }
                        }
//                    else if ($val['type'] == "image") {
//                        if ($myName == "std_photo") {
//                            //dd($userData['photo_name']);
//                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']);
//                                $image->orientate()
//                                    ->resize(2420,3140, function ($constraint) {
//                                        /*$constraint->aspectRatio();
//                                        $constraint->upsize();*/
//                                    })->encode('jpeg');
//
//
////                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name'])->resize(2400,3140)->encode('jpeg');
//                            //dd($image);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode(file_get_contents(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']));
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64,".base64_encode(file_get_contents(asset('/storage/pre-admission/photos/' . 'n16HwoWzwI1muHWa85pHIKrKKhBTD7lXi3T7QZYm.jpg')));
//                        } else if ($myName == "std_qr") {
////                            $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                            $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
//                        } else {
//
//                        }
//                    }
                        else {
                            //
                        }
                    }
                }
//                dd($json);
            }
            elseif ($type == "section") {
//                dd($type);
//            $sectionId  =   $request->user_id;
                $sectionId = Hashids::decode($request->user_id)[0];
                $sectionStudents = MyHelper::allUsers('students', $this->currentSessionId, null, $sectionId,3);
//            dd($sectionStudents['details']);
//            $students   =   [$sectionStudents['details'][0]];
                $students = $sectionStudents['details'];
//                dd($students);
                $allJson = [];
                foreach ($students as $sinStd) {
                    $sinJson = $json;
                    $sinJson['student_id'] = Hashids::encode($sinStd['id']);
                    $userData = $sinStd;
                    $objects = $sinJson['Data']['objects'];
                    foreach ($objects as $key => $val) {
                        if (array_key_exists('id',$val)) {
                            $myName = $val['id'];
                        }
                        //$myName = $val['name'];
//                        if ($val['type'] == "textbox") {
//                           /* if (array_key_exists($myName, $userData)) {*/
//                                //$myText = $val['text'];
//                                //$changeText = $sinJson['Data']['objects'][$key]['text'] = $userData[$myName];
////                                $sinJson['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
//                            if (isset($myName)) {
//                                $sinJson['Data']['objects'][$key]['text'] = MyHelper::getUserDyFdLabelValue("student", $sinStd['id'], $myName);
//                            }
////                                dd($myName,$type,$sinStd['id'],MyHelper::getUserDyFdLabelValue("student",$sinStd['id'],$myName));
//                            /*}*/
//                        }
////                        else if ($val['type'] == "image") {
////                            if ($myName == "std_photo") {
////                                /*$image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']);
////                                $image->orientate()
////                                    ->resize(2420,3140, function ($constraint) {
//////                                        $constraint->aspectRatio();
//////                                        $constraint->upsize();
////                                    })->encode('jpeg');
////                                $sinJson['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);*/
////                                $sinJson['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode('aa');
////                            } else if ($myName == "std_qr") {
////                                /*$toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
////                                $sinJson['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";*/
////                                $sinJson['Data']['objects'][$key]['src'] = "data:image/png;base64,aa";
////                            } else {
////
////                            }
////                        }
//                        else {
//                            //
//                        }
                        if ($val['type'] == "textbox" || $val['type'] == "i-text") {
//                        dd( $json['Data']['layers'][$key]['data'][0][0]['text']);
                            if (isset($myName)) {
                                //dd(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
//                            dd(strlen($json['Data']['objects'][$key]['text']));
                                $def_length =   strlen($json['Data']['objects'][$key]['text']);
                                $json['Data']['objects'][$key]['text'] = MyHelper::getUserDyFdLabelValue($type, $sinStd['id'], $myName);
                                $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($def_length,$modified_length);
                                if ($modified_length>$def_length){
                                    $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - (($modified_length -   $def_length)*1);
//                                dd($change);
                                    if ($change<=0){
                                        $change =   10;
                                    }
                                    $json['Data']['objects'][$key]['fontSize']  =  $change;
                                }
                                if ($json['Data']['objects'][$key]['text']=="") {
                                    if (array_key_exists($myName, $userData)) {
                                        //$myText = $val['text'];
                                        //$changeText = $sinJson['Data']['objects'][$key]['text'] = $userData[$myName];
                                        $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                        $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($modified_length);
                                        if ($modified_length>$def_length){
                                            $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - (($modified_length -   $def_length)*1);
//                                        dd($change);
                                            if ($change<=0){
                                                $change =   10;
                                            }
                                            $json['Data']['objects'][$key]['fontSize']  =  $change;
                                        }
                                    } else {
                                        $json['Data']['objects'][$key]['text'] = "";
                                    }
                                }
                            }

                        }
                        else if ($val['type'] == "image") {
                            //$find_key    =   array_search($layer_id, array_column($json['Data']['data'], 'id'));
//                        dd($find_key,$layer_id,$json['Data']['data']);
                            if (isset($myName)) {
                                if ($myName == "std_photo") {
//                            dd('ss');
                                    $image = Image\Facades\Image::make(storage_path() . '/app/public/pre-admission/photos/' . $userData['photo_name']);
                                    $image->orientate()
                                        ->resize(100, 100, function ($constraint) {
                                            /*$constraint->aspectRatio();
                                            $constraint->upsize();*/
                                        })->encode('jpeg');
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                                } else if ($myName == "std_qr") {
                                    $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                                }
                                else if ($myName == "std_barcode") {
                                    $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                                }
                                else if ($myName == "transcript") {
                                    $image = Image\Facades\Image::make(storage_path() . '/app/public/custom_templates/transcript/aaaa_1659695997.png');
                                    $image->orientate()
                                        ->resize(2420, 3140, function ($constraint) {
                                            /*$constraint->aspectRatio();
                                            $constraint->upsize();*/
                                        })->encode('png');
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                                } else {
                                }
                            }
                        }
//                    else if ($val['type'] == "image") {
//                        if ($myName == "std_photo") {
//                            //dd($userData['photo_name']);
//                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']);
//                                $image->orientate()
//                                    ->resize(2420,3140, function ($constraint) {
//                                        /*$constraint->aspectRatio();
//                                        $constraint->upsize();*/
//                                    })->encode('jpeg');
//
//
////                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name'])->resize(2400,3140)->encode('jpeg');
//                            //dd($image);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode(file_get_contents(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']));
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64,".base64_encode(file_get_contents(asset('/storage/pre-admission/photos/' . 'n16HwoWzwI1muHWa85pHIKrKKhBTD7lXi3T7QZYm.jpg')));
//                        } else if ($myName == "std_qr") {
////                            $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                            $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
//                        } else {
//
//                        }
//                    }
                        else {
                            //
                        }

                    }
                    //dd($sinJson);
                    $allJson[] = $sinJson;
                }
                //dd($allJson);
                return response()->json([
                    'status' => 'success',
                    'type' => "section",
                    'data' => $allJson
                ]);
            }
            elseif ($type == "teacher") {
                //$user_id      =   $request->user_id;
                $user_id = Hashids::decode($request->user_id)[0];
                $userData = MyHelper::singleUserDetail($user_id, $type);
                //dd($userData);
                /*if ($userData['photo']<>null){
                    $values = parse_url($sinStud['photo']);
                    $host = explode('/',$values['path']);
                    //dd($values,$host[4]);
                    if ($host[4]) {
                        $file_path = asset('storage/pre-admission/photos/' . $host[4]);
                        //$image = file_get_contents($sinStud['photo']);
                        $data = file_get_contents($file_path);
                        //dd(base64_encode($file_path));
                        $encode = 'data:image/jpg;base64,' . base64_encode($data);
                        $students[$key]['photo_encode'] = $encode;
                    }
                }
                dd($students);*/
                //dd($userData);
                /*$userData   =   [
                    'school_name'   =>  "St Anthony Gossaigaon Assam",
                    'phone'   =>  "9876543210",
                ];*/
                $objects = $json['Data']['objects'];
                foreach ($objects as $key => $val) {
                    if (array_key_exists('id',$val)) {
                        $myName = $val['id'];
                    }
                    if ($val['type'] == "textbox" || $val['type'] == "i-text") {
                        if (isset($myName)) {
                            //dd(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
//                            dd(strlen($json['Data']['objects'][$key]['text']));
                            $def_length =   strlen($json['Data']['objects'][$key]['text']);
                            $def_font   =   $json['Data']['objects'][$key]['fontSize'];

                            $check  =   FieldDisplayType::where([
                                'static_field'  =>  $myName,
                                'user_type' =>  "teacher"
                            ])->first();
                            if ($check){
                                if ($check->type=="small"){
                                    $json['Data']['objects'][$key]['text'] = strtolower(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                }
                                elseif ($check->type=="caps"){
                                    $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                }
                                elseif ($check->type=="title"){
                                    $json['Data']['objects'][$key]['text'] = ucwords(strtolower(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName)));
                                }
                                else{
                                    $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                }
                            }
                            else{
                                $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                            }


//                            $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                            $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($def_length,$modified_length);
                            if ($modified_length>$def_length){
                                $diff   =   $modified_length -   $def_length;
                                $result_percentage  =   10 + (round($diff/5))*5;
                                $result_change  =   round(($result_percentage/100)*$def_font);
//                                $change  =   0;
                                $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - $result_change;
//                                dd($change);
                                if ($change<=0){
                                    $change =   10;
                                }
                                $json['Data']['objects'][$key]['fontSize']  =  $change;
                            }
                            if ($json['Data']['objects'][$key]['text']=="") {
                                if (array_key_exists($myName, $userData)) {
                                    //$myText = $val['text'];
                                    //$changeText = $sinJson['Data']['objects'][$key]['text'] = $userData[$myName];

                                    if ($check){
                                        if ($check->type=="small"){
                                            $json['Data']['objects'][$key]['text'] = strtolower($userData[$myName]);
                                        }
                                        elseif ($check->type=="caps"){
                                            $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                        }
                                        elseif ($check->type=="title"){
//                                                $json['Data']['objects'][$key]['text'] ="zzz";
                                            $json['Data']['objects'][$key]['text'] = ucwords(strtolower($userData[$myName]));
                                        }
                                        else{
                                            $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                        }
                                    }
                                    else{
                                        $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                    }

//                                    $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                    $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($modified_length);
                                    if ($modified_length>$def_length){
                                        $diff   =   $modified_length -   $def_length;
                                        $result_percentage  =   10 + (round($diff/5))*5;
                                        $result_change  =   round(($result_percentage/100)*$def_font);
//                                        $change  =   $result_change;
                                        $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - $result_change;
//                                        dd($change);
                                        if ($change<=0){
                                            $change =   10;
                                        }
                                        $json['Data']['objects'][$key]['fontSize']  =  $change;
                                    }
                                } else {
                                    $json['Data']['objects'][$key]['text'] = "";
                                    if ($custom_template->empty_generate==0) {
                                        return response()->json([
                                            'status' => 'error',
                                            'message' => "Data not available for $myName"
                                        ]);
                                    }
                                }
                            }
                        }
                    } else if ($val['type'] == "image") {
                        if (isset($myName)) {
                            if ($myName == "tea_photo") {
//                            dd('ss');
                                $width =   $json['Data']['objects'][$key]['width'];
                                $height =  $json['Data']['objects'][$key]['height'];
//                                dd($userData['photo_name']);
                                if ($userData['photo_name']<>"sample.jpeg") {
                                    $image = Image\Facades\Image::make(storage_path() . '/app/public/teachers/photos/' . $userData['photo_name']);
//                                dd($width,$height,$image);
                                    $image->orientate()
                                        ->resize($width, $height, function ($constraint) {
                                            /*$constraint->aspectRatio();
                                            $constraint->upsize();*/
                                        })->encode('jpeg');
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                                }
                                else{
                                    if ($custom_template->empty_generate==0) {
                                        return response()->json([
                                            'status' => 'error',
                                            'message' => "Data not available for $myName"
                                        ]);
                                    }
                                }
                            } else if ($myName == "tea_qr") {
                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                            } else if ($myName == "tea_barcode") {
                                $toBase64 = DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                            }
                        }
//                        if ($myName == "tea_photo") {
////                        dd($userData['photo_name']);
//                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/teachers/photos/' . $userData['photo_name'])->resize(2448,3264)->encode('jpeg');
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode(file_get_contents(storage_path().'/app/public/teachers/photos/' . $userData['photo_name']));
////                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode(file_get_contents(asset('/storage/teachers/photos/' . $userData['photo_name'])));
//                            //dd($sinJson['Data']['objects'][$key]['src']);
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64,".base64_encode(file_get_contents(asset('/storage/teachers/photos/' . 'aaa.jpg')));
//                        } else if ($myName == "tea_qr") {
////                            $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                            $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 11, 11);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
//                        } else {
//
//                        }
                    } else {
                        //
                    }
                }
                //dd($json);
            }
            elseif ($type == "staff") {
                //$user_id      =   $request->user_id;
                $user_id = Hashids::decode($request->user_id)[0];
                $userData = MyHelper::singleUserDetail($user_id, $type);
//                dd($userData);
                /*if ($userData['photo']<>null){
                    $values = parse_url($sinStud['photo']);
                    $host = explode('/',$values['path']);
                    //dd($values,$host[4]);
                    if ($host[4]) {
                        $file_path = asset('storage/pre-admission/photos/' . $host[4]);
                        //$image = file_get_contents($sinStud['photo']);
                        $data = file_get_contents($file_path);
                        //dd(base64_encode($file_path));
                        $encode = 'data:image/jpg;base64,' . base64_encode($data);
                        $students[$key]['photo_encode'] = $encode;
                    }
                }
                dd($students);*/
                //dd($userData);
                /*$userData   =   [
                    'school_name'   =>  "St Anthony Gossaigaon Assam",
                    'phone'   =>  "9876543210",
                ];*/
                $objects = $json['Data']['objects'];
                foreach ($objects as $key => $val) {
                    if (array_key_exists('id',$val)) {
                        $myName = $val['id'];
                    }
                    if ($val['type'] == "textbox" || $val['type'] == "i-text") {
                        if (isset($myName)) {
                            //dd(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
//                            dd(strlen($json['Data']['objects'][$key]['text']));
                            $def_length =   strlen($json['Data']['objects'][$key]['text']);
                            $def_font   =   $json['Data']['objects'][$key]['fontSize'];

                            $check  =   FieldDisplayType::where([
                                'static_field'  =>  $myName,
                                'user_type' =>  "staff"
                            ])->first();
                            if ($check){
                                if ($check->type=="small"){
                                    $json['Data']['objects'][$key]['text'] = strtolower(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                }
                                elseif ($check->type=="caps"){
                                    $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                }
                                elseif ($check->type=="title"){
                                    $json['Data']['objects'][$key]['text'] = ucwords(strtolower(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName)));
                                }
                                else{
                                    $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                }
                            }
                            else{
                                $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                            }

//                            $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                            $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($def_length,$modified_length);
                            if ($modified_length>$def_length){
                                $diff   =   $modified_length -   $def_length;
                                $result_percentage  =   10 + (round($diff/5))*5;
                                $result_change  =   round(($result_percentage/100)*$def_font);
//                                        $change  =   $result_change;
                                $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - $result_change;
//                                dd($change);
                                if ($change<=0){
                                    $change =   10;
                                }
                                $json['Data']['objects'][$key]['fontSize']  =  $change;
                            }
                            if ($json['Data']['objects'][$key]['text']=="") {
                                if (array_key_exists($myName, $userData)) {
                                    //$myText = $val['text'];
                                    //$changeText = $sinJson['Data']['objects'][$key]['text'] = $userData[$myName];

                                    if ($check){
                                        if ($check->type=="small"){
                                            $json['Data']['objects'][$key]['text'] = strtolower($userData[$myName]);
                                        }
                                        elseif ($check->type=="caps"){
                                            $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                        }
                                        elseif ($check->type=="title"){
//                                                $json['Data']['objects'][$key]['text'] ="zzz";
                                            $json['Data']['objects'][$key]['text'] = ucwords(strtolower($userData[$myName]));
                                        }
                                        else{
                                            $json['Data']['objects'][$key]['text'] = strtoupper(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
                                        }
                                    }
                                    else{
                                        $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                    }

//                                    $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                    $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($modified_length);
                                    if ($modified_length>$def_length){
                                        $diff   =   $modified_length -   $def_length;
                                        $result_percentage  =   10 + (round($diff/5))*5;
                                        $result_change  =   round(($result_percentage/100)*$def_font);
//                                        $change  =   $result_change;
                                        $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - $result_change;
//                                        dd($change);
                                        if ($change<=0){
                                            $change =   10;
                                        }
                                        $json['Data']['objects'][$key]['fontSize']  =  $change;
                                    }
                                } else {
                                    $json['Data']['objects'][$key]['text'] = "";
                                    if ($custom_template->empty_generate==0) {
                                        return response()->json([
                                            'status' => 'error',
                                            'message' => "Data not available for $myName"
                                        ]);
                                    }
                                }
                            }
                        }
                    } else if ($val['type'] == "image") {
                        if (isset($myName)) {
                            if ($myName == "staff_photo") {
//                            dd('ss');
                                $width =   $json['Data']['objects'][$key]['width'];
                                $height =  $json['Data']['objects'][$key]['height'];
                                if ($userData['photo_name']<>"sample.jpeg") {
                                    $image = Image\Facades\Image::make(storage_path() . '/app/public/staff/photos/' . $userData['photo_name']);
                                    $image->orientate()
                                        ->resize($width, $height, function ($constraint) {
                                            /*$constraint->aspectRatio();
                                            $constraint->upsize();*/
                                        })->encode('jpeg');
                                    $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                                }
                                else{
                                    if ($custom_template->empty_generate==0) {
                                        return response()->json([
                                            'status' => 'error',
                                            'message' => "Data not available for $myName"
                                        ]);
                                    }
                                }
                            } else if ($myName == "sta_qr") {
                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                            } else if ($myName == "sta_barcode") {
                                $toBase64 = DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                            }
                        }

//                        if ($myName == "tea_photo") {
////                        dd($userData['photo_name']);
//                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/teachers/photos/' . $userData['photo_name'])->resize(2448,3264)->encode('jpeg');
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode(file_get_contents(storage_path().'/app/public/teachers/photos/' . $userData['photo_name']));
////                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode(file_get_contents(asset('/storage/teachers/photos/' . $userData['photo_name'])));
//                            //dd($sinJson['Data']['objects'][$key]['src']);
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64,".base64_encode(file_get_contents(asset('/storage/teachers/photos/' . 'aaa.jpg')));
//                        } else if ($myName == "tea_qr") {
////                            $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                            $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 11, 11);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
//                        } else {
//
//                        }
                    } else {
                        //
                    }
                }
                //dd($json);
            }
            else {

            }
            return response()->json([
                'status' => 'success',
                'data' => $json
            ]);
        /*}
        catch (\Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }*/
    }

    public function templateGetDemo(Request $request){
//        dd($request->all());
        $type = $request->temp_type;
        $temp_id = $request->temp_id;
        $custom_template = CustomTemplate::findOrFail(Hashids::decode($temp_id)[0]);
//        dd($custom_template->id);
        $jsonFile = storage_path().'/app/public/custom_templates/templates/id_1629613422v2.json';
        $context = stream_context_create(array(
            'http' => array('ignore_errors' => true),
        ));
        $json = json_decode(file_get_contents($jsonFile, false, $context), true);

        return response()->json([
            'status' => 'success',
            'data' => $json
        ]);
    }

    public function templateGetSection(Request $request){
        $type = $request->temp_type;
        $temp_id = $request->temp_id;
        $custom_template = CustomTemplate::findOrFail(Hashids::decode($temp_id)[0]);
//        dd($custom_template->id);
        $jsonFile = storage_path().'/app/public/custom_templates/templates/section.json';
        $context = stream_context_create(array(
            'http' => array('ignore_errors' => true),
        ));
        $json = json_decode(file_get_contents($jsonFile, false, $context), true);

        return response()->json([
            'status' => 'success',
            'data' => $json
        ]);
    }

    public function jsonData(){
        $first  =   CustomTemplate::first();
        $path   =   asset('storage/custom_templates/templates/'.$first->json_name);
        $json = json_decode(file_get_contents($path), true);
//        dd($json);
        return response()->json($json);
    }

    public function customImageDelete(Request $request){
        //dd($request->all());
        $temp_id    =   Hashids::decode($request->template)[0];
        $type_id    =   Hashids::decode($request->type_id)[0];
        $check  =   CustomTemplateResult::where([
            'cus_temp_id'   =>  $temp_id,
            'type'   =>  $request->type,
            'type_id'   =>  $type_id,
        ])->first();
        if ($check){
            Storage::disk('public')->delete('custom_templates/templates_result_images/'.$check->image_name);
            $check->delete();
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        return response()->json([
            'status'    =>  'error'
        ]);
        /*if (CustomTemplateResult::where([
            'cus_temp_id'   =>  $temp_id,
            'type'   =>  $request->type,
            'type_id'   =>  $type_id,
        ])->delete()){
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        return response()->json([
            'status'    =>  'error'
        ]);*/
    }

    public function customImageDeleteBulk(Request $request)
    {
//        dd($request->all());
        /*try {*/
            $temp_id = Hashids::decode($request->template)[0];
            if ($request->type=="section") {
                $section_id = Hashids::decode($request->type_id)[0];
                $section_std = MyHelper::allUsers('students', $this->currentSessionId, null, $section_id)['details'];
//            dd($section_std);
                foreach ($section_std as $std) {
                    $check = CustomTemplateResult::where([
                        'cus_temp_id' => $temp_id,
                        'type' => 'student',
                        'type_id' => $std['id']
                    ])->first();
//            dd($check);
                    if ($check) {
                        CustomTemplateResult::destroy($check->id);
                        Storage::disk('public')->delete('custom_templates/templates_result_images/' . $check->image_name);
                        $check->delete();
                    }
                }
            }
            elseif($request->type=="teachers"){
                $check = CustomTemplateResult::where([
                    'cus_temp_id' => $temp_id,
                    'type' => 'teacher',
                ])->get();
                foreach ($check as $usr){
                    CustomTemplateResult::destroy($usr->id);
                    Storage::disk('public')->delete('custom_templates/templates_result_images/' . $usr->image_name);
                    $usr->delete();
                }
            }
            elseif($request->type=="staffs"){
                $check = CustomTemplateResult::where([
                    'cus_temp_id' => $temp_id,
                    'type' => 'staff',
                ])->get();
                foreach ($check as $usr){
                    CustomTemplateResult::destroy($usr->id);
                    Storage::disk('public')->delete('custom_templates/templates_result_images/' . $usr->image_name);
                    $usr->delete();
                }
            }
            elseif($request->type=="template"){
                $check = CustomTemplateResult::where([
                    'cus_temp_id' => $temp_id,
                ])->get();
//                dd($check);
                foreach ($check as $usr){
                    CustomTemplateResult::destroy($usr->id);
                    Storage::disk('public')->delete('custom_templates/templates_result_images/' . $usr->image_name);
                    $usr->delete();
                }
            }
            else{}
            return response()->json([
                'status' => 'success',
                'message'   =>  "success"
            ]);
        /*}
        catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message'   =>  $e->getMessage()
            ]);
        }*/
    }


    public function downloadBulkTemplates(Request $request){
        //dd('dd');
        $files = Storage::disk('public')->allFiles('mydir/');
//        dd($files);
        foreach ($files as $file) {
            Storage::delete("public/".$file);
//                dd('aa');
        }

        $temp_id    =   Hashids::decode($request->temp_id)[0];
        $type       =   $request->type;
        $my_array   =   [];
        if ($type=="section"){
         //   dd('a');
            $section_id =   Hashids::decode($request->type_id)[0];
            $section_studs  =   MyHelper::allUsers('students',$this->currentSessionId,null,$section_id);
      //      dd($section_studs['details']);
            $section_studs_details  =   $section_studs['details'];
            $temp_name = CustomTemplate::where(['id' => $temp_id])->first(['name']);
            $section_code = Section::where(['id' => $section_id])->first(['code']);
            $zipper =   new Zipper();
            $dynamic_name = $temp_name->name.'_'.$section_code->code.'_'.Carbon::now()->format('d_m_y_h-i').".zip";
            $zipper->make(storage_path() . '/app/public/mydir/' . $dynamic_name);
            foreach ($section_studs_details as $std){
//                dd($std);
                $ret_image  =   CustomTemplateResult::where([
                    'cus_temp_id'   =>  $temp_id,
                    'type'          =>  "student",
                    'type_id'       =>  $std['id']
                ])->first();
                if ($ret_image) {
//                dd($ret_image);
                    //$file= storage_path("custom_templates/templates_result_images/".$ret_image->image_name);
                    $file = public_path() . "/storage/custom_templates/templates_result_images/" . $ret_image->image_name;
                    $unique_id = MyHelper::retrieveUniqueId('student', $std['id']);
                    $ext = pathinfo(public_path() . "/storage/custom_templates/templates_result_images/" . $ret_image->image_name, PATHINFO_EXTENSION);
                    /*$headers = [

                        'Content-Type' => 'application/png',

                    ];*/
                    $my_array[] = $file;
                    $zipper->addString($unique_id.'.'.$ext, file_get_contents($file));

                }
            }

            $zipper->close();
//            $zipper->make(storage_path() . '/app/public/mydir/' . $dynamic_name)->addString('1.png',file_get_contents($my_array[1]))->close();
            ob_end_clean();
            return response()->download(public_path() . '/storage/mydir/' . $dynamic_name);
        }
        elseif ($type=="teachers"){
            $teachers  =   MyHelper::allUsers('teachers',$this->currentSessionId,null,null);
            $temp_name = CustomTemplate::where(['id' => $temp_id])->first(['name']);
            $zipper =   new Zipper();
            $dynamic_name = $temp_name->name.'_'.Carbon::now()->format('d_m_y_h-i').".zip";
            $zipper->make(storage_path() . '/app/public/mydir/' . $dynamic_name)->add($my_array);
            foreach ($teachers as $std) {
//                dd($std);
                $ret_image = CustomTemplateResult::where([
                    'cus_temp_id' => $temp_id,
                    'type' => "teacher",
                    'type_id' => $std['id']
                ])->first();
                if ($ret_image) {
               // dd($ret_image->image_name);
                    //$file= storage_path("custom_templates/templates_result_images/".$ret_image->image_name);
                    $unique_id = MyHelper::retrieveUniqueId('teacher', $std['id']);
                    $ext = pathinfo(public_path() . "/storage/custom_templates/templates_result_images/" . $ret_image->image_name, PATHINFO_EXTENSION);
                    $file = public_path() . "/storage/custom_templates/templates_result_images/" . $ret_image->image_name;

                    $my_array[] = $file;
                    $zipper->addString($unique_id.'.'.$ext, file_get_contents($file));

                    //  dd($my_array);
                }
            }
            $zipper->close();

            ob_end_clean();
            return response()->download(public_path() . '/storage/mydir/' . $dynamic_name);
        }
        elseif ($type=="student"){
//            dd('aa');
            $student_id =   Hashids::decode($request->type_id)[0];
            $ret_image  =   CustomTemplateResult::where([
                'cus_temp_id'   =>  $temp_id,
                'type'          =>  "student",
                'type_id'       =>  $student_id
            ])->first();
//                dd($ret_image);
            //$file= storage_path("custom_templates/templates_result_images/".$ret_image->image_name);
            $file= public_path(). "/storage/custom_templates/templates_result_images/".$ret_image->image_name;
            $unique_id  =   MyHelper::retrieveUniqueId('student',$student_id);
            /*$headers = [

                'Content-Type' => 'application/png',

            ];*/
            return response()->download($file);
        }
        elseif($type=="staffs"){
            $staffs  =   MyHelper::allUsers('staffs',$this->currentSessionId,null,null);
            $temp_name = CustomTemplate::where(['id' => $temp_id])->first(['name']);
            //  dd($temp_name);
            $zipper =   new Zipper();
            $dynamic_name = $temp_name->name.'_'.Carbon::now()->format('d_m_y_h-i').".zip";
            $zipper->make(storage_path() . '/app/public/mydir/' . $dynamic_name)->add($my_array);
            foreach ($staffs as $std) {
//                dd($std);
                $ret_image = CustomTemplateResult::where([
                    'cus_temp_id' => $temp_id,
                    'type' => "staff",
                    'type_id' => $std['id']
                ])->first();

                if ($ret_image) {
//                dd($ret_image);
                    //$file= storage_path("custom_templates/templates_result_images/".$ret_image->image_name);
                    $file = public_path() . "/storage/custom_templates/templates_result_images/" . $ret_image->image_name;
                    $unique_id = MyHelper::retrieveUniqueId('staff', $std['id']);
                    $ext = pathinfo(public_path() . "/storage/custom_templates/templates_result_images/" . $ret_image->image_name, PATHINFO_EXTENSION);

                    $my_array[] = $file;
                    $zipper->addString($unique_id.'.'.$ext, file_get_contents($file));
                }
            }
            $zipper->close();

            ob_end_clean();
            return response()->download(public_path() . '/storage/mydir/' . $dynamic_name);
        }
        else{
            dd('other');
        }
    }

    // public function StudentIDCard()
    // {
    //     $templates = DB::table('custom_templates')->orderby('id', 'desc')->get();
    //     return view('templates.student_id_card_templates')
    //     ->with('templates_data', $templates)
    //     ->with('no', 1);
    // }

    // public function StudentsIDCardStore(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|unique:custom_templates|max:255'
    //     ]);

    //     $newTemplate    =   new CustomTemplate;
    //     $newTemplate->session_id    =   $this->currentSessionId;
    //     $newTemplate->name          =   $request->input('name');
    //     $newTemplate->save();

    //     // Template::create([
    //     //     'session_id' => $this->currentSessionId,
    //     //     'name' => $request->input('name'),
    //     // ]);

    //     return redirect('template/students_id_card');
    // }

    public function TemplatesEditor(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'required'
        ]);

        $custom_template = CustomTemplate::findOrFail(Hashids::decode($request->template_id)[0]);
        $template_id = $custom_template->id;

        return view('templates.editor', compact('template_id'));
    }

    public function TemplatePhotoApi(Request $id)
    {
        $json_data = Storage::disk('public')->path('/demo_data/photo/json/photo.json');

        $context = stream_context_create(array(
            'http' => array('ignore_errors' => true),
            ));

            $json = json_decode(file_get_contents($json_data, false, $context), true);

            $urls = $json['results'];

            foreach($urls as $key=>$value)
            {
                if($json['results'][$key]['urls']['dbphoto'] == "logo")
                {
                $json['results'][$key]['urls']['regular'] = asset("/storage/demo_data/college/demo_logo.jpg");
                $json['results'][$key]['urls']['small'] = asset("/storage/demo_data/college/demo_logo.jpg");
                }
                if($json['results'][$key]['urls']['dbphoto'] == "photo")
                {
                $json['results'][$key]['urls']['regular'] = asset("/storage/demo_data/college/demo_photo.jpg");
                $json['results'][$key]['urls']['small'] = asset("/storage/demo_data/college/demo_photo.jpg");
                }
                if($json['results'][$key]['urls']['dbphoto'] == "signature")
                {
                $json['results'][$key]['urls']['regular'] = asset("/storage/demo_data/college/demo_sign.jpg");
                $json['results'][$key]['urls']['small'] = asset("/storage/demo_data/college/demo_sign.jpg");
                }
            }

        return response()->json($json);

     }

    public function TemplatesUserData(Request $id)
    {
        $groupType    = GroupType::where('group_type', "student")->first();

        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id')
            ->orderBy('df.position', 'ASC')
            ->get();

       // dd($dynamicField);

        $allArrar=[];
        foreach($dynamicField as $field){

                $sigarrar=[
                    's_marginBottom' => '5px',
                    's_width' => '100%',
                    's_fontSize' => '18px',
                    's_fontFamily' => 'Roboto',
                    'fontSize' => 87,
                    'text' => $field->label_name,
                    // 'text' => 'First Name',
                    'fontFamily' => 'Roboto',
                    'dblabel' => $field->label_name,
                ];

                $allArrar[] = $sigarrar;
            }

        //dd($allArrar);

        // $array = [
        //     [
        //         's_marginBottom' => '5px',
        //         's_width' => '100%',
        //         's_fontSize' => '18px',
        //         's_fontFamily' => 'Roboto',
        //         'fontSize' => 87,
        //         'text' => 'First Name',
        //         'fontFamily' => 'Roboto',
        //         'dblabel' => 'first_name'
        //     ],

        //     [
        //         's_marginBottom' => '5px',
        //         's_width' => '100%',
        //         's_fontSize' => '18px',
        //         's_fontFamily' => 'Roboto',
        //         'fontSize' => 87,
        //         'text' => 'Last Name',
        //         'fontFamily' => 'Roboto',
        //         'dblabel' => 'last_name'
        //     ],
        //     [
        //         's_marginBottom' => '5px',
        //         's_width' => '100%',
        //         's_fontSize' => '18px',
        //         's_fontFamily' => 'Roboto',
        //         'fontSize' => 87,
        //         'text' => 'Father Name',
        //         'fontFamily' => 'Roboto',
        //         'dblabel' => 'father_name'
        //     ],
        //     [
        //         's_marginBottom' => '5px',
        //         's_width' => '100%',
        //         's_fontSize' => '18px',
        //         's_fontFamily' => 'Roboto',
        //         'fontSize' => 87,
        //         'text' => 'Mother Name',
        //         'fontFamily' => 'Roboto',
        //         'dblabel' => 'mother_name'
        //     ],
        // ];

        return response()->json([
            'array' =>  $allArrar
        ]);
    }

    public function TemplatesSaveJson(Request $request)
    {
        $validated = $request->validate([
             'json' => 'required',
             't_id' => 'required',
         ]);
        //dd($request->t_id);
        //$custom_template = CustomTemplate::findOrFail(Hashids::decode($request->t_id)[0]);
        $custom_template = CustomTemplate::findOrFail($request->t_id);

        $json_data = $request->input('json');

        $jsonFileName = $custom_template->type.'_' . time() . '.' . 'json'; //generating unique file name;
        Storage::disk('public')->put('/custom_templates/templates/'.$jsonFileName, $json_data);
        $custom_template->json_name =   $jsonFileName;
        $custom_template->update();
        return response()->json([
            'status'    =>  'success',
            'message'    =>  'Save Successfully',
        ]);

        // if($custom_template->json_name == null)
        // {
        //     $pre_data = $request->input('json');
        //     $jsonFileName = $request->input('t_id') . '.' . 'json';
        //     Storage::disk('public')->put('/templates/json/student_id_card/'.$jsonFileName, $pre_data);

        //     CustomTemplate::where('id', $request->input('t_id'))->update([
        //         'json_name' => $jsonFileName,
        //     ]);
        // }
        // else
        // {
        //    $pre_data = $request->input('json');
        //     $jsonFileName = $request->input('t_id') . '.' . 'json';
        //     Storage::disk('public')->delete('/templates/json/student_id_card/'.$jsonFileName);
        //     Storage::disk('public')->put('/templates/json/student_id_card/'.$jsonFileName, $pre_data);

        //     CustomTemplate::where('id', $request->input('t_id'))->update([
        //         'json_name' => $jsonFileName,
        //     ]);
        // }

    }

    public function TemplatesSaveImage(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required',
            't_id' => 'required'
        ]);

        //$custom_template = CustomTemplate::findOrFail(Hashids::decode($request->t_id)[0]);

        $custom_template = CustomTemplate::findOrFail($request->t_id);

        $image = $request->input('image');
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = $custom_template->type.'_' . time() . '.' . 'png';

        Storage::disk('public')->put('/custom_templates/templates/'.$imageName, base64_decode($image));

        CustomTemplate::where('id', $custom_template->id)->update([
                'image_name' => $imageName,
        ]);

        // $custom_template->image_name =   $image_name;
        // $custom_template->update();
        return response()->json([
            'status'    =>  'success',
            'message'    =>  'Save Successfully',
         ]);

        // if($request->input('name') == "New")
        // {
        //     $image = $request->input('image');
        //     $image = str_replace('data:image/png;base64,', '', $image);
        //     $image = str_replace(' ', '+', $image);
        //     $imageName = $request->input('t_id') . '.png';

        //     Storage::disk('public')->put('/templates/images/student_id_card/'.$imageName, base64_decode($image));

        //     CustomTemplate::where('id', $request->input('t_id'))->update([
        //         'image_name' => $imageName,
        //     ]);
        // }
        // else
        // {
        //     $image = $request->input('image');
        //     $image = str_replace('data:image/png;base64,', '', $image);
        //     $image = str_replace(' ', '+', $image);
        //     $imageName = $request->input('t_id') . '.png';

        //     Storage::disk('public')->delete('/templates/images/student_id_card/'.$imageName);

        //     Storage::disk('public')->put('/templates/images/student_id_card/'.$imageName, base64_decode($image));

        //     CustomTemplate::where('id', $request->input('t_id'))->update([
        //         'image_name' => $imageName,
        //     ]);
        // }
    }

    public function TemplatesEdit(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'required',
        ]);

        $template_data = CustomTemplate::where('id', Hashids::decode($request->template_id)[0])->first();

        return view('templates.editor', compact('template_data'));
    }

    public function TemplateRJsonData(Request $request)
    {
        if($request->input('json') == null)
        {
            $json_data = Storage::disk('public')->path('/demo_data/demo_json/demo.json');

            $context = stream_context_create(array(
                'http' => array('ignore_errors' => true),
                ));

            $json = json_decode(file_get_contents($json_data, false, $context), true);

            return response()->json([
                'json'  =>  $json
            ]);
        }
        else if($request->input('json') != null && $request->input('user_id') == null)
        {

        $response = CustomTemplate::where('json_name', $request->input('json'))->first();
        $json_data = Storage::disk('public')->path('/custom_templates/templates/'. $request->input('json'));

        $context = stream_context_create(array(
            'http' => array('ignore_errors' => true),
            ));

            $json = json_decode(file_get_contents($json_data, false, $context), true);

            return response()->json([
                'json'  =>  $json
            ]);
        }
        else if($request->input('json') != null && $request->input('user_id') != null)
        {

        $response = CustomTemplate::where('json_name', $request->input('json'))->first();
        $json_data = Storage::disk('public')->path('/custom_templates/templates/'. $request->input('json'));

        //$user_data = User_Data::where('id', $request->input('user_id'))->first();

        $array = [

                    'First Name' => 'Drona',
                    'Last Name' => 'Baruah',

            ];


        $context = stream_context_create(array(
            'http' => array('ignore_errors' => true),
            ));

            $json = json_decode(file_get_contents($json_data, false, $context), true);

            if($array)
            {
                $children = $json['pages'][0]['children'];
                foreach($children as $key=>$value)
                {
                    if($json['pages'][0]['children'][$key]['type']== 'text')
                    {
                        if(array_key_exists($json['pages'][0]['children'][$key]['dblabel'],$array)){
                            $json['pages'][0]['children'][$key]['text'] = $array[$json['pages'][0]['children'][$key]['dblabel']];

                        }


                        // if($json['pages'][0]['children'][$key]['dblabel'] == "First Name")
                        // {
                        //     $json['pages'][0]['children'][$key]['text'] = $array['First Name'];
                        // }
                        // if($json['pages'][0]['children'][$key]['dblabel'] == "Last Name")
                        // {
                        //     $json['pages'][0]['children'][$key]['text'] = $array['Last Name'];
                        // }

                    }
                }
            }

            // if($request->input('user_id'))
            // //dd($request->input('user_id'));
            // {
            //     $children = $json['pages'][0]['children'];
            //     foreach($children as $key=>$value)
            //     {
            //         if($json['pages'][0]['children'][$key]['type']== 'text')
            //         {
            //             if($json['pages'][0]['children'][$key]['dblabel'] == "first_name")
            //             {
            //                 $json['pages'][0]['children'][$key]['text'] = $user_data->first_name;
            //             }
            //             if($json['pages'][0]['children'][$key]['dblabel'] == "last_name")
            //             {
            //                 $json['pages'][0]['children'][$key]['text'] = $user_data->last_name;
            //             }
            //             if($json['pages'][0]['children'][$key]['dblabel'] == "father_name")
            //             {
            //                 $json['pages'][0]['children'][$key]['text'] = $user_data->father_name;
            //             }
            //             if($json['pages'][0]['children'][$key]['dblabel'] == "mother_name")
            //             {
            //                 $json['pages'][0]['children'][$key]['text'] = $user_data->mother_name;
            //             }
            //         }
            //     }
            // }


            return response()->json([
                'json'  =>  $json
            ]);
        }
    }

    public function TemplateGenerateUser(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'required',
            'user_id' => 'required',
        ]);

        $template_data = CustomTemplate::where('id', Hashids::decode($request->template_id)[0])->first();

        $user_id = "1";

        $user_type = "student";

        return view('templates.editor', compact('template_data', 'user_id', 'user_type'));
    }

    public function TemplateGenerateUserSaveImage(Request $request)
    {
        dd("Template User Save Images");
    }

    public function TemplateGenerateUserSaveJson(Request $request)
    {
        dd("Template User Save Json");


    }

    public function singleTemplate(Request $request){
//        return view('custom_templates.template_editor_v4_original');
        return view('custom_templates.template_editor_v4');
    }

    public function sectionStudents(Request $request){
        $sectionId = Hashids::decode($request->user_id)[0];
//        $sectionStudents = MyHelper::allUsers('students', $this->currentSessionId, null, $sectionId);
        $sectionStudents    =   $applications = DB::table('admitted_students as as')
            ->join('academic_student_sessions as stdSec', 'as.session_id', 'stdSec.id')
            ->where([
                ['as.status', '=', 'active'],
                ['as.deleted_at', '=', null],
                ['stdSec.session_id', '=', $this->currentSessionId],
                ['as.section_id', '=', $sectionId],
                ['as.deleted_at', '=', null],
            ])
            ->select('as.id')
            ->get();
//        dd($sectionStudents);
//        dd($sectionStudents['details']);
        $students   =   [];
        foreach ($sectionStudents as $key=>$std){
            $check_active   =   MyHelper::retrieveUserStatus("student",$std->id);
            if($check_active->status!=="active") {
                unset($sectionStudents[$key]);
            }
            else {
                $students[]   =   [
                    'id'    =>  Hashids::encode($std->id)
                ];
                $sectionStudents[$key]->id = Hashids::encode($std->id);
            }
        }
//        dd($students,$sectionStudents);
        return response()->json([
            'status' => 'success',
            'data' => $students
        ]);
    }

    public function searchStudent(Request $request,$tid){
        //dd($request->all());
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->unique_id,
                    'user_type'   =>  "student"
                ])->first();
                // dd($loginTable);
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student");
                }
            }
            else{
                //parents phone
                $parents    =   ParentGuardian::where('mobile','LIKE',"%{$searchKey}%")->get(['id']);
                foreach ($parents as $parent){
                    $students   =   AdmittedStudent::where('parent_id',$parent->id)->get(['id']);
                    foreach ($students as $student){
                        $login  =   Login::where([
                            'user_type' =>  "student",
                            'user_id' =>  $student->id,
                        ])->first();
                        if(!in_array($login->unique_id, $all_unique_ids, true)){
                            array_push($all_unique_ids, $login->unique_id);
                            $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student");
                        }
                    }
                }
//                    dd($parents);
//                    dd('phone');
            }
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $students   =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','=','si.student_id')
                ->where([
                    'ads.deleted_at'    =>  null,
                    'si.deleted_at'    =>  null,
                    'si.dynamic_field_id'    =>  $studentFirstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('ads.id','si.value')
                ->get();
//            dd($students);
            foreach ($students as $student) {
                $login = Login::where([
                    'user_type' => "student",
                    'user_id' => $student->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                }
            }
        }
        else{
            dd('other 2');
        }

        $sectionId          =   AdmittedStudent::where([
            'id' => $loginTable->user_id
        ])->first();
    //    dd($sectionId);

        $retrieveClassID = Section::where([
            'id' => $sectionId->section_id
        ])->first();
        //dd($retrieveClassID);

        $temp_id    =   $tid;
        $sectionStudents    =   MyHelper::singleUserDetail($loginTable->user_id,"student");
        $students[]   =   $sectionStudents;
       // dd($students);
        $tid    =   Hashids::decode($temp_id)[0];
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
        if ($retrieveTemplate->type=="tc"||$retrieveTemplate->type=="certificate"||$retrieveTemplate->type=="badges"){
            $custom_result_template =   CustomTemplateResult::where([
                'cus_temp_id'   =>  $tid,
                'type'  =>  $retrieveTemplate->type
            ])->get(['type','type_id','image_name']);
            $applications   =   [];
            foreach ($custom_result_template as $result){
                $user   =   MyHelper::singleUserDetail($result->type_id,$result->type);
                $applications[] =   $user;
//                    dd($user);
            }
            $groupType      =   GroupType::where('group_type', "student")->first();
            $dynamicGroup   =   DynamicGroup::where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.group_name'     =>  $retrieveTemplate->name
            ])->first();
            $dynamicGroup_name  =   "";
            if ($dynamicGroup){
                $dynamicGroup_name  =   $dynamicGroup->group_name;
            }
            else{
                dd("Add Dynamic form Group : $retrieveTemplate->name");
//                $dynamicGroup_name  =   $retrieveTemplate->type;
            }
            $dynamicField = DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                ->where([
                    'dynamic_groups.group_type_id'  =>  $groupType->id,
                    'dynamic_groups.deleted_at'     =>  null,
                    'df.deleted_at'                 =>  null,
                    'df.status'                     =>  "active",
//                    'dynamic_groups.status'         =>  "active",
                    'dynamic_groups.group_name'     =>  $dynamicGroup_name
                ])
                ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id as dfId', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id','df.char_limit','df.otp_validation','field_types.field_type as ftype')
                ->orderBy('df.position', 'ASC')
                ->limit(2)
                ->get();

//                dd($dynamicField);

//            dd($applications);
            return view('custom_templates.section_students_new',[
                'applications'           =>  $applications,
                'tid'               =>  $request->tid,
                'applicable' => "student",
                'type'              =>  "Students",
                'temp_id'               =>  $request->tid,
                'dynamicField'  =>  $dynamicField,
                'section_id'  =>  $sectionId->section_id,
                'retrieveTemplate'  =>  $retrieveTemplate,
                'all'       =>  false,
                'students'  =>  $students,
            ]);
        }
        else{
            return view("custom_templates.section_students_new",[
                /* 'allSession'        =>  $allSession,*/
                'applications'      =>  $studentsArray,
//            'applications'      =>  array($studentDetails),
                /* 'selectedSessId'    =>  $currSessId,
                 'allCourses'        =>  $allCourses,
                 'allClasses'        =>  $allClasses,
                 'show'              =>  $show,
                 'classId'           =>  $classId,
                 'sectionId'         =>  $sectionId,
                 'allSections'       =>  $allSections,*/
                'unique_id'         =>  $request->unique_id,
                'retrieveClassID'  =>  $retrieveClassID,
                'section_id'  =>  $sectionId->section_id,
                'temp_id'  =>  $temp_id,
                'retrieveTemplate'  =>  $retrieveTemplate,
                'students'  =>  $students,
                'all'       =>  false,
                "check"     =>  null
            ]);
        }


    }

    public function searchStudents(Request $request){
        //dd($request->all());
        $searchKey  =   $request->search;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
//            dd('number');
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    'user_type'   =>  "student"
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student");
                }
            }
            else{
                //parents phone
                $parents    =   ParentGuardian::where('mobile','LIKE',"%{$searchKey}%")->get(['id']);
                foreach ($parents as $parent){
                    $students   =   AdmittedStudent::where('parent_id',$parent->id)->get(['id']);
                    foreach ($students as $student){
                        $login  =   Login::where([
                            'user_type' =>  "student",
                            'user_id' =>  $student->id,
                        ])->first();
                        if(!in_array($login->search, $all_unique_ids, true)){
                            array_push($all_unique_ids, $login->search);
                            $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student");
                        }
                    }
                }
//                    dd($parents);
//                    dd('phone');
            }
        }
        elseif (is_string($searchKey)){
//            dd('string');
            //student name
//            dd('string');
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $students   =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','=','si.student_id')
                ->where([
                    'ads.deleted_at'    =>  null,
                    'si.deleted_at'    =>  null,
                    'si.dynamic_field_id'    =>  $studentFirstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('ads.id','si.value')
                ->get();
//            dd($students);
            foreach ($students as $student) {
                $login = Login::where([
                    'user_type' => "student",
                    'user_id' => $student->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                }
            }
        }
        else{
            dd('other 2');
        }
//        dd($all_unique_ids);
//        dd($studentsArray);

        /*$studentDetails   =   MyHelper::singleUserDetail($student->id,"student");*/
        $currSessId       =   $this->currentSessionId;
        $sectionId        =   null;
        $classId          =   null;
        $show             =   0;
        $allSections      =   null;
        $allCourses       =   MyHelper::academic('courses',$currSessId);
        $allClasses       =   MyHelper::academic('classes',$currSessId);
        $allSession       =   AcademicSession::where('status','active')->get(['id','session_name']);
        //dd(array($studentDetails));
        /* return view("students.applications",[
             'allSession'        =>  $allSession,
             'applications'      =>  array($studentDetails),
             'selectedSessId'    =>  $currSessId,
             'allCourses'        =>  $allCourses,
             'allClasses'        =>  $allClasses,
             'show'              =>  $show,
             'classId'           =>  $classId,
             'sectionId'         =>  $sectionId,
             'allSections'       =>  $allSections,
             'unique_id'         =>  $request->unique_id,
         ]); */
        return response()->json($studentsArray);
    }

    public function templateJsonUpload(Request $request){
//        dd($request->all());
        $request->validate([
            'template_id'   =>  'required|exists:custom_templates,id',
            'template_json' =>  'required'
//            'template_json' =>  'required|mimetypes:application/json'
        ]);
        $custom_template = CustomTemplate::findOrFail($request->template_id);

        //start Doc
        $filenameWithExt    =   $request->file('template_json')->getClientOriginalName();
        $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
        $extension          =   $request->file('template_json')->getClientOriginalExtension();
        $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
        $license_doc_path   =   $request->file('template_json')->storeAs('public/custom_templates/templates/',$fileNameToStore);
        //end Doc

        /*$json_data = $request->template_json;

        $jsonFileName = $custom_template->type.'_' . time() . '.' . 'json'; //generating unique file name;
        Storage::disk('public')->put('/custom_templates/templates/'.$jsonFileName, $json_data);*/
        $custom_template->json_name =   $fileNameToStore;
        $custom_template->update();
        return redirect()->back()->with('success','Json file updated');

    }

    public function templateGetOpen(Request $request){
    //    dd($request->all());
        $type = $request->temp_type;
        $temp_id = $request->temp_id;
        $custom_template = CustomTemplate::findOrFail(Hashids::decode($temp_id)[0]);
        $jsonFile = storage_path().'/app/public/custom_templates/templates/' . $custom_template->json_name;
//            dd($jsonFile,$custom_template);
        //$jsonFile = asset('/storage/custom_templates/templates/' . $custom_template->json_name);
        $context = stream_context_create(array(
            'http' => array('ignore_errors' => true),
        ));
//            $json = json_decode($this->curl_get_contents($jsonFile));
        $json = json_decode(file_get_contents($jsonFile, false, $context), true);
        //dd($json);

        if ($type == "student") {
            //$user_id      =   $request->user_id;
            $user_id = Hashids::decode($request->user_id)[0];
            $userData = MyHelper::singleUserDetail($user_id, $type);
            /*if ($userData['photo']<>null){
                $values = parse_url($sinStud['photo']);
                $host = explode('/',$values['path']);
                //dd($values,$host[4]);
                if ($host[4]) {
                    $file_path = asset('storage/pre-admission/photos/' . $host[4]);
                    //$image = file_get_contents($sinStud['photo']);
                    $data = file_get_contents($file_path);
                    //dd(base64_encode($file_path));
                    $encode = 'data:image/jpg;base64,' . base64_encode($data);
                    $students[$key]['photo_encode'] = $encode;
                }
            }
            dd($students);*/
//                dd($userData);
            /*$userData   =   [
                'school_name'   =>  "St Anthony Gossaigaon Assam",
                'phone'   =>  "9876543210",
            ];*/
            $objects = $json['Data']['objects'];
            //dd($objects);
//                $objects = $json['Data']['layers'];
            foreach ($objects as $key => $val) {
                /*$myName =   $val['name'];
                if(array_key_exists($myName,$userData)){
                    $myText =   $val['text'];
                    $changeText =   $json['Data']['objects'][$key]['text']  =   $userData[$myName];
                }*/
                if (array_key_exists('id',$val)) {
                    $myName = $val['id'];
                }
                //$layer_id   =   $val['id'];
                if ($val['type'] == "textbox") {
//                        dd( $json['Data']['layers'][$key]['data'][0][0]['text']);
                    if (isset($myName)) {
                        //dd(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
//                            dd(strlen($json['Data']['objects'][$key]['text']));
                        $def_length =   strlen($json['Data']['objects'][$key]['text']);
                        $json['Data']['objects'][$key]['text'] = MyHelper::getUserDyFdLabelValue($type, $user_id, $myName);
                        $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($def_length,$modified_length);
                        if ($modified_length>$def_length){
                            $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - (($modified_length -   $def_length)*2);
//                                dd($change);
                            if ($change<=0){
                                $change =   10;
                            }
                            $json['Data']['objects'][$key]['fontSize']  =  $change;
                        }
                        if ($json['Data']['objects'][$key]['text']=="") {
                            if (array_key_exists($myName, $userData)) {
                                //$myText = $val['text'];
                                //$changeText = $sinJson['Data']['objects'][$key]['text'] = $userData[$myName];
                                $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($modified_length);
                                if ($modified_length>$def_length){
                                    $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - (($modified_length -   $def_length)*2);
//                                        dd($change);
                                    if ($change<=0){
                                        $change =   10;
                                    }
                                    $json['Data']['objects'][$key]['fontSize']  =  $change;
                                }
                            } else {
                                $json['Data']['objects'][$key]['text'] = "";
                            }
                        }
                    }

                }
                else if ($val['type'] == "image") {
                    //$find_key    =   array_search($layer_id, array_column($json['Data']['data'], 'id'));
//                        dd($find_key,$layer_id,$json['Data']['data']);
                    if (isset($myName)) {
                        if ($myName == "std_photo") {
//                            dd('ss');
                            $image = Image\Facades\Image::make(storage_path() . '/app/public/pre-admission/photos/' . $userData['photo_name']);
                            $image->orientate()
                                ->resize(100, 100, function ($constraint) {
                                    /*$constraint->aspectRatio();
                                    $constraint->upsize();*/
                                })->encode('jpeg');
                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                        } else if ($myName == "std_qr") {
                            $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                        }
                        else if ($myName == "std_barcode") {
                            $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                        }
                        else if ($myName == "transcript") {
                            $image = Image\Facades\Image::make(storage_path() . '/app/public/custom_templates/transcript/aaaa_1659695997.png');
                            $image->orientate()
                                ->resize(2420, 3140, function ($constraint) {
                                    /*$constraint->aspectRatio();
                                    $constraint->upsize();*/
                                })->encode('png');
                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                        } else {
                        }
                    }
                }
//                    else if ($val['type'] == "image") {
//                        if ($myName == "std_photo") {
//                            //dd($userData['photo_name']);
//                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']);
//                                $image->orientate()
//                                    ->resize(2420,3140, function ($constraint) {
//                                        /*$constraint->aspectRatio();
//                                        $constraint->upsize();*/
//                                    })->encode('jpeg');
//
//
////                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name'])->resize(2400,3140)->encode('jpeg');
//                            //dd($image);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode(file_get_contents(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']));
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64,".base64_encode(file_get_contents(asset('/storage/pre-admission/photos/' . 'n16HwoWzwI1muHWa85pHIKrKKhBTD7lXi3T7QZYm.jpg')));
//                        } else if ($myName == "std_qr") {
////                            $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                            $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
//                        } else {
//
//                        }
//                    }
                else {
                    //
                }
            }
//                dd($json);
        } elseif ($type == "section") {
//            $sectionId  =   $request->user_id;
            $sectionId = Hashids::decode($request->user_id)[0];
            $sectionStudents = MyHelper::allUsers('students', $this->currentSessionId, null, $sectionId,3);
//            dd($sectionStudents['details']);
//            $students   =   [$sectionStudents['details'][0]];
            $students = $sectionStudents['details'];
//                dd($students);
            $allJson = [];
            foreach ($students as $sinStd) {
                $sinJson = $json;
                $sinJson['student_id'] = Hashids::encode($sinStd['id']);
                $userData = $sinStd;
                $objects = $sinJson['Data']['objects'];
                foreach ($objects as $key => $val) {
                    if (array_key_exists('id',$val)) {
                        $myName = $val['id'];
                    }

                    if ($val['type'] == "textbox") {
//                        dd( $json['Data']['layers'][$key]['data'][0][0]['text']);
                        if (isset($myName)) {
                            //dd(MyHelper::getUserDyFdLabelValue($type, $user_id, $myName));
//                            dd(strlen($json['Data']['objects'][$key]['text']));
                            $def_length =   strlen($json['Data']['objects'][$key]['text']);
                            $json['Data']['objects'][$key]['text'] = MyHelper::getUserDyFdLabelValue($type, $sinStd['id'], $myName);
                            $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($def_length,$modified_length);
                            if ($modified_length>$def_length){
                                $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - (($modified_length -   $def_length)*2);
//                                dd($change);
                                if ($change<=0){
                                    $change =   10;
                                }
                                $json['Data']['objects'][$key]['fontSize']  =  $change;
                            }
                            if ($json['Data']['objects'][$key]['text']=="") {
                                if (array_key_exists($myName, $userData)) {
                                    //$myText = $val['text'];
                                    //$changeText = $sinJson['Data']['objects'][$key]['text'] = $userData[$myName];
                                    $json['Data']['objects'][$key]['text'] = strtoupper($userData[$myName]);
                                    $modified_length    =   strlen($json['Data']['objects'][$key]['text']);
//                            dd($modified_length);
                                    if ($modified_length>$def_length){
                                        $change  =   (int)$json['Data']['objects'][$key]['fontSize']  - (($modified_length -   $def_length)*2);
//                                        dd($change);
                                        if ($change<=0){
                                            $change =   10;
                                        }
                                        $json['Data']['objects'][$key]['fontSize']  =  $change;
                                    }
                                } else {
                                    $json['Data']['objects'][$key]['text'] = "";
                                }
                            }
                        }

                    }
                    else if ($val['type'] == "image") {
                        //$find_key    =   array_search($layer_id, array_column($json['Data']['data'], 'id'));
//                        dd($find_key,$layer_id,$json['Data']['data']);
                        if (isset($myName)) {
                            if ($myName == "std_photo") {
//                            dd('ss');
                                $image = Image\Facades\Image::make(storage_path() . '/app/public/pre-admission/photos/' . $userData['photo_name']);
                                $image->orientate()
                                    ->resize(100, 100, function ($constraint) {
                                        /*$constraint->aspectRatio();
                                        $constraint->upsize();*/
                                    })->encode('jpeg');
                                $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                            } else if ($myName == "std_qr") {
                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                            }
                            else if ($myName == "std_barcode") {
                                $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                                $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
                                $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
                            }
                            else if ($myName == "transcript") {
                                $image = Image\Facades\Image::make(storage_path() . '/app/public/custom_templates/transcript/aaaa_1659695997.png');
                                $image->orientate()
                                    ->resize(2420, 3140, function ($constraint) {
                                        /*$constraint->aspectRatio();
                                        $constraint->upsize();*/
                                    })->encode('png');
                                $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
                            } else {
                            }
                        }
                    }
//                    else if ($val['type'] == "image") {
//                        if ($myName == "std_photo") {
//                            //dd($userData['photo_name']);
//                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']);
//                                $image->orientate()
//                                    ->resize(2420,3140, function ($constraint) {
//                                        /*$constraint->aspectRatio();
//                                        $constraint->upsize();*/
//                                    })->encode('jpeg');
//
//
////                            $image  =   Image\Facades\Image::make(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name'])->resize(2400,3140)->encode('jpeg');
//                            //dd($image);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode($image);
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64," . base64_encode(file_get_contents(storage_path().'/app/public/pre-admission/photos/' . $userData['photo_name']));
//                            //$json['Data']['objects'][$key]['src'] = "data:image/png;base64,".base64_encode(file_get_contents(asset('/storage/pre-admission/photos/' . 'n16HwoWzwI1muHWa85pHIKrKKhBTD7lXi3T7QZYm.jpg')));
//                        } else if ($myName == "std_qr") {
////                            $toBase64   =   DNS1D::getBarcodePNG(strval($userData['id_no']), 'C39');
//                            $toBase64 = DNS2D::getBarcodePNG(strval($userData['id_no']), 'QRCODE', 7, 7);
//                            $json['Data']['objects'][$key]['src'] = "data:image/png;base64,$toBase64";
//                        } else {
//
//                        }
//                    }
                    else {
                        //
                    }

                }
                //dd($sinJson);
                $allJson[] = $sinJson;
            }
            //dd($allJson);
            return response()->json([
                'status' => 'success',
                'type' => "section",
                'data' => $allJson
            ]);
        }
        return response()->json([
            'status' => 'success',
            'data' => $json
        ]);

    }

    public function templateImageSaveOpen(Request $request){
//        return $request->all();
        //dd($request->all());
        $image = $request->input('myImage'); // image base64 encoded
//        dd($image);
        preg_match("/data:image\/(.*?);/",$image,$image_extension); // extract the image extension
        $image = preg_replace('/data:image\/(.*?);base64,/','',$image); // remove the type part
//        dd($image);
        $image = str_replace(' ', '+', $image);
        //$imageName = 'image_' . time() . '.' . $image_extension[1]; //generating unique file name;
        $time   =   time();
        $type   =   $request->temp_type;
        $custom_template    =   CustomTemplate::findOrFail(Hashids::decode($request->temp_id)[0]);
        if ($type=="new"||$type=="edit") {
            $imageName = $custom_template->name.'_' . $time . '.' . $image_extension[1]; //generating unique file name;
            \File::put(storage_path() . '/app/public/custom_templates/templates/' . $imageName, base64_decode($image));
            $custom_template->image_name    =   $imageName;
            $custom_template->update();
        }
        elseif($type=="student"){
//            dd($image_extension);
            //$user_id    =   $request->user_id;
            $user_id    =   Hashids::decode($request->user_id)[0];
            //dd($request->all());
            if (!CustomTemplateResult::where([
                'cus_temp_id'   =>  $custom_template->id,
                'type'          =>  $type,
                'type_id'       =>  $user_id,
            ])->exists()){
                $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
                \File::put(storage_path() . '/app/public/custom_templates/templates_result_images/' . $imageName, base64_decode($image));
                $newCusTempResult   =   new CustomTemplateResult;
                $newCusTempResult->cus_temp_id  =   $custom_template->id;
                $newCusTempResult->type         =   $type;
                $newCusTempResult->type_id      =   $user_id;
                $newCusTempResult->image_name   =   $imageName;
                $newCusTempResult->save();
            }
            else{
                //exist
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  "Already exist for this user"
                ]);
            }

        }
        elseif($type=="teacher"){
            //$user_id    =   $request->user_id;
            $user_id    =   Hashids::decode($request->user_id)[0];
            //dd($request->all());
            if (!CustomTemplateResult::where([
                'cus_temp_id'   =>  $custom_template->id,
                'type'          =>  $type,
                'type_id'       =>  $user_id,
            ])->exists()){
                $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
                \File::put(storage_path() . '/app/public/custom_templates/templates_result_images/' . $imageName, base64_decode($image));
                $newCusTempResult   =   new CustomTemplateResult;
                $newCusTempResult->cus_temp_id  =   $custom_template->id;
                $newCusTempResult->type         =   $type;
                $newCusTempResult->type_id      =   $user_id;
                $newCusTempResult->image_name   =   $imageName;
                $newCusTempResult->save();
            }
            else{
                //exist
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  "Already exist for this user"
                ]);
            }

        }
        elseif($type=="staff"){
            //$user_id    =   $request->user_id;
            $user_id    =   Hashids::decode($request->user_id)[0];
            //dd($request->all());
            if (!CustomTemplateResult::where([
                'cus_temp_id'   =>  $custom_template->id,
                'type'          =>  $type,
                'type_id'       =>  $user_id,
            ])->exists()){
                $imageName = 'image_'.$request->user_id .'_'. $time . '.' . $image_extension[1]; //generating unique file name;
                \File::put(storage_path() . '/app/public/custom_templates/templates_result_images/' . $imageName, base64_decode($image));
                $newCusTempResult   =   new CustomTemplateResult;
                $newCusTempResult->cus_temp_id  =   $custom_template->id;
                $newCusTempResult->type         =   $type;
                $newCusTempResult->type_id      =   $user_id;
                $newCusTempResult->image_name   =   $imageName;
                $newCusTempResult->save();
            }
            else{
                //exist
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  "Already exist for this user"
                ]);
            }

        }
        else {

        }
        return response()->json([
            'status'    =>  'success',
        ]);
    }

    public function studentAllIdcard(Request $request){
     //   dd($request->sid);
        $sectionId  =   Hashids::decode($request->sid)[0];
        $temp_id    =   $request->tid;
        $sectionStudents    =   MyHelper::allUsers('students',$this->currentSessionId,null,$sectionId);
        $students   =   $sectionStudents['details'];
        $students   =   $sectionStudents['details'];
        $names = array();

        foreach ($students as  $key=>$val)
        {
            $names[$key] = $val['roll_number'];
        }

        array_multisort($names, SORT_ASC, $students);
        $tid    =   Hashids::decode($temp_id)[0];
        //dd($tid);
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);

        return view('custom_templates.student_all_idcard',[
            'students' =>  $students,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid,
            'retrieveTemplate' =>$retrieveTemplate
        ]);
    }

    public function studentAllIdcard1(Request $request){
     //   dd($request->sid);
        $sectionId  =   Hashids::decode($request->sid)[0];
        $temp_id    =   $request->tid;
        $sectionStudents    =   MyHelper::allUsers('students',$this->currentSessionId,null,$sectionId);
        $students   =   $sectionStudents['details'];
        $students   =   $sectionStudents['details'];
        $names = array();

        foreach ($students as  $key=>$val)
        {
            $names[$key] = $val['roll_number'];
        }

        array_multisort($names, SORT_ASC, $students);
        $tid    =   Hashids::decode($temp_id)[0];
        //dd($tid);
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);

        return view('custom_templates.student_all_idcard1',[
            'students' =>  $students,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid,
            'retrieveTemplate' =>$retrieveTemplate
        ]);
    }

    public function teacherAllIdcard(Request $request){
        //   dd($request->sid);
        $tid    =   Hashids::decode($request->tid)[0];
        $temp_id    =   $request->tid;
        $applications   =   MyHelper::allUsers('teachers');
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);

        return view('custom_templates.teacher_all_idcard',[
            'applications' => $applications,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid,
            'retrieveTemplate' =>$retrieveTemplate
        ]);
    }

    public function teacherAllIdcard1(Request $request){
        //   dd($request->sid);
        $tid    =   Hashids::decode($request->tid)[0];
        $temp_id    =   $request->tid;
        $applications   =   MyHelper::allUsers('teachers');
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);

        return view('custom_templates.teacher_all_idcard1',[
            'applications' => $applications,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid,
            'retrieveTemplate' =>$retrieveTemplate
        ]);
    }

    public function staffAllIdcard(Request $request){
        //   dd($request->sid);
        $tid    =   Hashids::decode($request->tid)[0];
        $temp_id    =   $request->tid;
        $applications   =   MyHelper::allUsers('staffs');
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);

        return view('custom_templates.staff_all_idcard',[
            'applications' => $applications,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid,
            'retrieveTemplate' =>$retrieveTemplate
        ]);
    }

    public function staffAllIdcard1(Request $request){
        //   dd($request->sid);
        $tid    =   Hashids::decode($request->tid)[0];
        $temp_id    =   $request->tid;
        $applications   =   MyHelper::allUsers('staffs');
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);

        return view('custom_templates.staff_all_idcard1',[
            'applications' => $applications,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid,
            'retrieveTemplate' =>$retrieveTemplate
        ]);
    }

    public function users(Request $request){
//        dd($request->all());
        $type   =   $request->user;
        $users  =   MyHelper::allUsers($type);
//        dd($users);
        $idsUsers   =   [];
        foreach ($users as $key=>$usr){
            $users[$key]['id']  =   Hashids::encode($usr['id']);
            $idsUsers[] =   [
                'id'    =>  Hashids::encode($usr['id'])
            ];
        }
//        dd($idsUsers);
        return response()->json([
            'status' => 'success',
            'data' => $idsUsers
        ]);
    }

    public function dynamicFormDisplayTemplate(Request $request){
       // dd($request->unique_id);
        $login = Login::where([
            'unique_id' => $request->unique_id
        ])->first();
        $studentDetails = MyHelper::singleUserDetail($login->user_id,'student');
     //   dd($studentDetails);

        $tid    =   Hashids::decode($request->tid)[0];
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
        if ($retrieveTemplate->type=="tc"||$retrieveTemplate->type=="certificate"||$retrieveTemplate->type=="badges"){
//            dd('aa');
            $groupType      =   GroupType::where('group_type', "student")->first();
            $fieldType      =   FieldType::all();
            $fieldRule      =   FieldRule::all();
            $fieldOptions   =   FieldOption::all();

            $dynamicGroup   =   DynamicGroup::where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.group_name'     =>  $retrieveTemplate->name
            ])->first();
            $dynamicGroup_name  =   "";
            if ($dynamicGroup){
                $dynamicGroup_name  =   $dynamicGroup->group_name;
            }
            else{
                dd("Add Dynamic form Group : $retrieveTemplate->name");
                //$dynamicGroup_name  =   $retrieveTemplate->type;
            }

            $dynamicField = DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                ->where([
                    'dynamic_groups.group_type_id'  =>  $groupType->id,
                    'dynamic_groups.deleted_at'     =>  null,
                    'df.deleted_at'                 =>  null,
                    'df.status'                     =>  "active",
//                    'dynamic_groups.status'         =>  "active",
                    'dynamic_groups.group_name'     =>  $dynamicGroup_name
                ])
                ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id','df.char_limit','df.otp_validation','field_types.field_type as ftype')
                ->orderBy('df.position', 'ASC')
                ->get();
//            dd($dynamicField);

            $dynamicGroup       =   DynamicGroup::orderBy('position', 'ASC')->where([
                'group_type_id' =>  $groupType->id,
//                'status'        =>  'active',
                'deleted_at'    =>  null,
                'dynamic_groups.group_name'     =>  $dynamicGroup_name
            ])->get();
            $fieldValidation    =   FieldValidation::all();
            $options=FieldOption::all();

            //
            $login  =   Login::where('unique_id',$request->unique_id)->first();
            $details1 = DB::table('student_inserts as si')
                ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                ->where([
                    'si.student_id' =>  $login->user_id,
                    'si.deleted_at' =>  null,
                    'df.deleted_at'     => null,
                    'dg.deleted_at'     => null,
                    'ft.deleted_at'     => null,
                    'fr.deleted_at'     => null,
                    'dg.group_name'     => $dynamicGroup_name,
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
                    'si.student_id' =>  $login->user_id,
                    'si.deleted_at' =>  null,
                    'df.deleted_at'     => null,
                    'dg.deleted_at'     => null,
                    'ft.deleted_at'     => null,
                    'fo.deleted_at'     => null,
                    'fr.deleted_at'     => null,
                    'dg.group_name'     => $dynamicGroup_name,
                ])
                ->whereIn('ft.field_type',['select','radio','checkbox'])
                ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','si.value','df.id as dfid')
                ->get();
            $details    =   $details1->merge($details2);
//              dd($details);

            $dynamic_sl_enable =   false;
            $dynamic_sl_no =   "";
            $dynamic_sl_no_id =   "";
            $dynamic_sl_no_setting =   TcSerialNoDynamic::first();
            if ($dynamic_sl_no_setting){
                if ($dynamic_sl_no_setting->enable==1){
                    $dynamic_sl_no_id= $dynamic_sl_no_setting->dy_field_id;
                    $dynamic_sl_enable =   true;
                    if ($dynamic_sl_no_setting->last_used_no==null){
//                    $dynamic_adm_no =   $dynamic_adm_no_setting->prefix."".$dynamic_adm_no_setting->start_no;
                        $dynamic_sl_no =   MyHelper::dynamicSerialNo( $dynamic_sl_no_setting->prefix,$dynamic_sl_no_setting->start_no);
                    }
                    else{
                        $dynamic_sl_no =   MyHelper::dynamicSerialNo( $dynamic_sl_no_setting->prefix,$dynamic_sl_no_setting->last_used_no);
                    }
                }

            }
           // dd($dynamic_sl_no_id,$dynamic_sl_enable,$dynamic_sl_no);
            //

            $data = [
                'groupType'         =>      $groupType,
                'fieldType'         =>      $fieldType,
                'fieldRule'         =>      $fieldRule,
                'dynamicField'      =>      $dynamicField,
                'allDynamicFields'      =>      $dynamicField,
                'dynamicGroup'      =>      $dynamicGroup,
                'fieldValidation'   =>      $fieldValidation,
                'fieldOptions'      =>      $fieldOptions,
                'retrieveTemplate'  =>      $retrieveTemplate,
                'unique_id'         =>  $request->unique_id,

                'details'           =>  $details,
                'options'           =>  $options,
                'user_id'  =>  $login->user_id,
                'user_id_hash'  =>  Hashids::encode($login->user_id),
                'temp_id'  =>  $request->tid,
                'studentDetails'  =>  $studentDetails,
                'dynamic_adm_enable'    =>  false,
                'dynamic_sl_no_id'  =>  $dynamic_sl_no_id,
                'dynamic_sl_enable' =>  $dynamic_sl_enable,
                'dynamic_sl_no'     =>  $dynamic_sl_no,
            ];
            return view('custom_templates.display_dy_form_template',$data);
        }
        else{
            return redirect()->back()->with('error','Only TC');
        }
    }

    public function updateCustomTemplate(Request $request){
//        dd($request->all());
        $checkTemplate  =   CustomTemplate::findOrFail($request->cId);
        $data   =   0;
        if ($request->checked=="true"){
            $data   =   1;
        }
        $checkTemplate->empty_generate  =   $data;
        $checkTemplate->update();
        return \response()->json([
            'status'    =>  "active",
            'message'   =>  "success"
        ]);
    }

    public function transferCertificate(Request $request){
        $user_id =   Hashids::encode(AdmittedStudent::first(['id'])->id);
        $groupType    = GroupType::where('group_type', "student")->first();
        $dynamic_group  =   DynamicGroup::where('group_type_id',$groupType->id)->get(['id','group_name']);
        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->whereIn('field_types.field_type',['text','textarea','select','radio','checkbox'])
//            ->select('df.label_name','df.field_id','df.dynamic_group_id')
            ->select('df.label_name','df.field_id','df.dynamic_group_id','df.id as dfid')
            ->orderBy('df.position', 'ASC')
            ->get();
//         dd($dynamicField);
        $allCustomTemplates =   CustomTemplate::where([
            'type'     =>   'tc',
            'status'    =>  'active',
            'session_id'    =>  $this->currentSessionId
        ])->get();

        $CustomTemplates = CustomTemplate::where([
            'type'     =>   'tc',
            'status'    =>  'active',
            'session_id'    =>  $this->currentSessionId
        ])->first();

        $groupType_staff    = GroupType::where('group_type', "staff")->first();
        $dynamic_group_staff  =   DynamicGroup::where('group_type_id',$groupType_staff->id)->get(['id','group_name']);
        $dynamicField_staff = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType_staff->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->whereIn('field_types.field_type',['text','textarea','select','radio','checkbox'])
            ->select('df.label_name','df.field_id','df.dynamic_group_id','df.id as dfid')
            ->orderBy('df.position', 'ASC')
            ->get();

        $groupType_tea    = GroupType::where('group_type', "teacher")->first();
        $dynamic_group_tea  =   DynamicGroup::where('group_type_id',$groupType_tea->id)->get(['id','group_name']);
        $dynamicField_tea = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            //->where('dynamic_groups.group_type_id',$groupType->id)
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType_tea->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->whereIn('field_types.field_type',['text','textarea','select','radio','checkbox'])
            ->select('df.label_name','df.field_id','df.dynamic_group_id','df.id as dfid')
            ->orderBy('df.position', 'ASC')
            ->get();

        if ($CustomTemplates) {
            $template = CustomTemplate::where([
                'type'     =>   'tc',
                'status'    =>  'active',
                'session_id'    =>  $this->currentSessionId
            ])->count();
            if ($CustomTemplates->json_name !== null) {
                if ($template > 1) {
                    return view('custom_templates.custom_templates_new', [
                        'allCustomTemplates' => $allCustomTemplates,
                        'dynamicField' => $dynamicField,
                        'dynamic_group' => $dynamic_group,
                        'user_id' => $user_id,
                        'dynamic_group_tea' =>  $dynamic_group_tea,
                        'dynamicField_tea'  =>  $dynamicField_tea,
                        'dynamic_group_staff'   =>  $dynamic_group_staff,
                        'dynamicField_staff'    =>  $dynamicField_staff,
                    ]);
                } else {
                    foreach ($allCustomTemplates as $sinId) {
                        // dd($sinId->id);
                        $retrieveTemplate = CustomTemplate::findOrFail($sinId->id);
                        $applicable = $retrieveTemplate->applicable;
                        if ($applicable == "student") {
//            dd($sinId->id);
                            if ($retrieveTemplate->type == "tc") {
                                $custom_result_template = CustomTemplateResult::where([
                                    'cus_temp_id' => $sinId->id,
                                ])->get(['type', 'type_id', 'image_name']);
                                //                dd($custom_result_template);
                                $applications = [];
                                foreach ($custom_result_template as $result) {
                                    $user = MyHelper::singleUserDetail($result->type_id, $result->type);
                                    $applications[] = $user;
//                    dd($user);
                                }
                                $groupType = GroupType::where('group_type', "student")->first();
                                $dynamicField = DB::table('dynamic_fields as df')
                                    ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                                    ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                                    ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                                    ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                                    ->where([
                                        'dynamic_groups.group_type_id' => $groupType->id,
                                        'dynamic_groups.deleted_at' => null,
                                        'df.deleted_at' => null,
                                        'df.status' => "active",
//                    'dynamic_groups.status'         =>  "active",
                                        'dynamic_groups.group_name' => $retrieveTemplate->type
                                    ])
                                    ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id as dfId', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type', 'df.field_id', 'df.char_limit', 'df.otp_validation', 'field_types.field_type as ftype')
                                    ->orderBy('df.position', 'ASC')
                                    ->limit(2)
                                    ->get();

//                dd($dynamicField);

//            dd($applications);
                                return view('custom_templates.custom_template_details_std', [
                                    'applications' => $applications,
                                    'tid' => Hashids::encode($sinId->id),
                                    'applicable' => $applicable,
                                    'type' => "Students",
                                    'temp_id' => Hashids::encode($sinId->id),
                                    'dynamicField' => $dynamicField,
                                    'retrieveTemplate' => $retrieveTemplate,
                                ]);
                            } else {
                                $classes = MyHelper::academic("classes", $this->currentSessionId);
                                $sections = MyHelper::academic("sections", $this->currentSessionId);
                                //dd($classes,$sections);
                                /*  return view('custom_templates.custom_template_details',[
                                      'classes'       =>  $classes,
                                      'sections'      =>  $sections,
                                      'applicable'    =>  $applicable,
                                      'tid'           =>  $request->tid,
                                  ]); */
                                return view('custom_templates.custom_template_details_new', [
                                    'classes' => $classes,
                                    'sections' => $sections,
                                    'applicable' => $applicable,
                                    'tid' => $sinId->id,
                                ]);
                            }
                        } elseif ($applicable == "teacher") {
                            //dd('teacher');
                            $applications = MyHelper::allUsers('teachers');
                            $retrieveTemplate = CustomTemplate::findOrFail($sinId->id);
//            dd($applications);
                            /*return view('custom_templates.custom_template_details_tea_staff',[
                                'applications'           =>  $applications,
                                'temp_id'               =>  $request->tid,
                                'type'              =>  "Teachers"
                            ]);*/
                            return view('custom_templates.custom_template_details_tea_staff_new', [
                                'applications' => $applications,
                                'temp_id' => $sinId->id,
                                'retrieveTemplate' => $retrieveTemplate,
                                'type' => "Teachers",
                                'all' => true
                            ]);

                        } elseif ($applicable == "staff") {
                            $applications = MyHelper::allUsers('staffs');
                            $retrieveTemplate = CustomTemplate::findOrFail($sinId->id);
//            dd($applications);
                            /*   return view('custom_templates.custom_template_details_tea_staff',[
                                   'applications'           =>  $applications,
                                   'temp_id'               =>  $request->tid,
                                   'type'              =>  "Staffs"
                               ]);*/
                            return view('custom_templates.custom_template_details_tea_staff_new', [
                                'applications' => $applications,
                                'temp_id' => $sinId->id,
                                'retrieveTemplate' => $retrieveTemplate,
                                'type' => "Staffs",
                                'all' => true
                            ]);
                        } else {
                            dd('other');
                        }
                    }
                }
            } else {
                return redirect()->back()->with('error', 'Template is not created');
            }
        }
        else{
            return redirect()->back()->with('error', 'Template is not created');
        }
    }

    public function templateImageCompress(Request $request){
//        dd($request->tId);
        $cus_template   = CustomTemplate::findOrFail($request->tId);
        $width  =   (int)($cus_template->width*0.4);
        $height  =   (int)($cus_template->height*0.4);
        $cus_template_results    =   CustomTemplateResult::where([
            'cus_temp_id'   =>  $request->tId
        ])->get(['image_name']);
        $com_count  =   0;
        foreach ($cus_template_results as $sin){
//            dd($sin);
            $cus_image  =   Storage::disk('public')->exists('custom_templates/templates_result_images/'.$sin->image_name);
//            dd($cus_image);
            if($cus_image){
                try {
//                    $image_unique_id    =   explode('/',$cus_image)[2];
                    //compress start
//                    $img_type = explode('.',$image_unique_id)[1];
                    $imageUrl = asset('/storage/custom_templates/templates_result_images/' . $sin->image_name);
                    $myImage = Image\Facades\Image::make(file_get_contents($imageUrl))->orientate()->resize($width, $height,
                        function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })->encode('png');
                    Storage::put('public/custom_templates/templates_result_images/' . $sin->image_name, $myImage->encode());
                    $com_count++;
//                    dd('dd');
                }
                catch (\Exception $e){
//                    dd($e->getMessage());
                }
            }
        }
        if ($com_count>0) {
            $cus_template->compressed_at = Carbon::now();
            $cus_template->update();
        }
        return redirect()->back()->with('success',"$com_count Images Compress Successful");
    }

    public function updateFieldDisplayType(Request $request){
//        dd($request->all());
        $myStatus   =   false;
        $myMsg  =   "";
        if ($request->type=="static"){
            $check  =   FieldDisplayType::where([
                'static_field'  =>  $request->typeId,
                'user_type' =>  $request->userType
            ])->first();
            if ($check){
                $check->user_type = $request->userType;
                $check->type =   $request->value;
                $check->update();
                $myStatus   =   true;
            }
            else{
                $newField   =   new FieldDisplayType();
                $newField->user_type = $request->userType;
                $newField->static_field =   $request->typeId;
                $newField->type =   $request->value;
                $newField->save();
                $myStatus   =   true;
            }
        }
        elseif($request->type=="dynamic"){
            $check  =   FieldDisplayType::where([
                'dy_field_id'  =>  $request->typeId,
                'user_type' =>  $request->userType
            ])->first();
            if ($check){
                $check->user_type = $request->userType;
                $check->type =   $request->value;
                $check->update();
                $myStatus   =   true;
            }
            else{
                $newField   =   new FieldDisplayType();
                $newField->user_type = $request->userType;
                $newField->dy_field_id =   $request->typeId;
                $newField->type =   $request->value;
                $newField->save();
                $myStatus   =   true;
            }
        }
        else{

        }
        if ($myStatus) {
            return \response()->json([
                'status' =>  "success",
                "message" =>  "Successful",
            ]);
        }
        else{
            return \response()->json([
                'status' =>  "error",
                "message" =>  $myMsg,
            ]);
        }
    }

    public function addClasses(Request $request){
     //   dd($request->all());
        $request->validate([
            'class'         =>  'required',
        ]);
        DB::beginTransaction();
        try{
            foreach ($request->class as $class) {
                if (!CustomTemplateClass::where([
                    'cus_tem_id'=> $request->temp_id,
                    'class_id'=> $class,
                ])->exists()) {
                    $custom_template_classes = new CustomTemplateClass;
                    $custom_template_classes->cus_tem_id = $request->temp_id;
                    $custom_template_classes->class_id = $class;
                    $custom_template_classes->save();
                }
            }
            DB::commit();
            return redirect()->back()->with('success',"class added successfully");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function downloadTemplateDetail(Request $request){
        /*return view('custom_templates.view-pdf',[
            'url' => $request->url
        ]);*/
        $imagePath = $request->url;
        $Student_name = MyHelper::getUserDetail('student',Hashids::decode($request->student_id)[0]);
        $filename = $Student_name . '.pdf';

        $pdf = Pdf::loadView('custom_templates.view-pdf', [
            'imagePath' => $imagePath
        ]);

        return $pdf->download($filename);
    }

}

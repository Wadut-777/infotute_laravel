<?php

namespace App\Http\Controllers\Staff;

use App\Jobs\otpJob;
use App\Login;
use App\mobileVerificationOtp;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\Clas;
use App\models\Department;
use App\models\DynamicField;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\DynamicFields\DynamicFieldUserData;
use App\models\DynamicGroup;
use App\models\FieldOption;
use App\models\FieldRule;
use App\models\FieldType;
use App\models\FieldValidation;
use App\models\GroupType;
use App\models\Library\BookCopy;
use App\models\Library\BookIssue;
use App\models\Parents\ParentGuardian;
use App\models\PreAdmissions\PreAdmissionSubmission;
use App\models\PreAdmissions\PreAdmissionValueData;
use App\models\RFID\MapRFIDUser;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Students\StudentInsert;
use App\models\Subject;
use App\models\Teachers\Teacher;
use App\models\Teachers\TeacherInsert;
use App\models\User\UserType;
use App\models\User\UserTypeAccess;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Vinkla\Hashids\Facades\Hashids;

class StaffController extends Controller{

    private $currentSessionId;

    public function __construct(){
        /*$currentSession =   AcademicSession::where([
            ['status','active']
        ])
            ->whereDate('start_date','<=',Carbon::now())
            ->whereDate('end_date','>=',Carbon::now())
            ->first();
        $this->currentSessionId   =   $currentSession->id;*/
//        $this->currentSessionId   =   MyHelper::currentSessionId();
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            $this->user  =   Auth::id();
            MyHelper::checkOnline($this->user);
            return $next($request);
        });
    }

    public function searchStaff(Request $request){
 //       dd($request->all());
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $userArray   =   [];

        $login  = Login::where(['unique_id' => $searchKey, 'user_type'   =>  "staff"])->first();
        //$dynamicUserField  = DynamicFieldUser::where(['id' => $login->user_id])->first();

     //   $userType  = UserType::where(['user_type'  => 'staff' , 'id' => $dynamicUserField->user_type_id])->first();
      //  $dynamicUser  =  DynamicFieldUser::where(['user_type_id' => $userType->id])->first();

        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
             //      dd('unique id');

                if (!$login){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $userArray[]    = MyHelper::singleUserDetail($login->user_id,"staff");
                }
            }
            else{
//                dd('phone');
                //teacher phone
                $groupTypeID     =   GroupType::where('group_type','staff')->first();
                $phoneDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$groupTypeID->id)
                    ->where('df.field_id','staff_phone')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users   =   DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui','usr.id','=','ui.user_id')
                    ->where([
                        'usr.deleted_at'    =>  null,
                        'ui.deleted_at'    =>  null,
                        'ui.dynamic_field_id'    =>  $phoneDFid->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('usr.id','ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "staff",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        $userArray[] = MyHelper::singleUserDetail($login->user_id, "staff");
                    }
                }

            }
        }
        elseif (is_string($searchKey)){
            //student name
            //dd('string');
            $groupTypeID     =   GroupType::where('group_type','staff')->first();
            $firstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $users   =   DB::table('dynamic_field_users as usr')
                ->join('dynamic_field_user_datas as ui','usr.id','=','ui.user_id')
                ->where([
                    'usr.deleted_at'    =>  null,
                    'ui.deleted_at'    =>  null,
                    'ui.dynamic_field_id'    =>  $firstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('usr.id','ui.value')
                ->get();
//            dd($users);
            foreach ($users as $user) {
                $login = Login::where([
                    'user_type' => "staff",
                    'user_id' => $user->id,
                ])->first();

                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $userArray[] = MyHelper::singleUserDetail($user->id, "staff");
                }
            }
        }

        else{
            dd('other 2');
        }
        $userTypeCategory  = UserType::where(['user_type'  => 'staff'])->get();
      // dd($userArray);
        return view("staff.applications_new",[
            'applications'   =>    $userArray,
            'unique_id'         =>  $request->unique_id,
            'userTypeCategory'   =>  $userTypeCategory,
            'category'   =>  null,
        ]);
    }

    public function search(Request $request){
        $searchKey  =   $request->search;

        $all_unique_ids =   [];
        $userArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    "user_type"   =>  'staff'
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $userArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"staff");
                }
            }
            else{
//                dd('phone');
                //teacher phone
                $groupTypeID     =   GroupType::where('group_type','staff')->first();
                $phoneDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$groupTypeID->id)
                    ->where('df.field_id','staff_phone')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users   =   DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui','usr.id','=','ui.user_id')
                    ->where([
                        'usr.deleted_at'    =>  null,
                        'ui.deleted_at'    =>  null,
                        'ui.dynamic_field_id'    =>  $phoneDFid->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('usr.id','ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "staff",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        $userArray[] = MyHelper::singleUserDetail($user->id, "staff");
                    }
                }

            }
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $groupTypeID     =   GroupType::where('group_type','staff')->first();
            $firstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $users   =   DB::table('dynamic_field_users as usr')
                ->join('dynamic_field_user_datas as ui','usr.id','=','ui.user_id')
                ->where([
                    'usr.deleted_at'    =>  null,
                    'ui.deleted_at'    =>  null,
                    'ui.dynamic_field_id'    =>  $firstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('usr.id','ui.value')
                ->get();
//            dd($users);
            foreach ($users as $user) {
                $login = Login::where([
                    'user_type' => "staff",
                    'user_id' => $user->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->search);
                    $userArray[] = MyHelper::singleUserDetail($user->id, "staff");
                }
            }
        }
        else{
            dd('other 2');
        }
        $user_type = Auth::user()->user_type;

        $login = Login::where([
            'user_id' => Auth::user()->user_id,
            'user_type' => $user_type
        ])->first();

        $permission = Permission::join('model_has_permissions','model_has_permissions.permission_id','permissions.id')
            ->where([
                'permissions.name' => 'staff-search',
                'model_has_permissions.model_id' => $login->id
            ])->first();

        if (Auth::user()->hasPermissionTo('staff-search')){
            return response()->json($userArray);
        }
        elseif ($user_type=="super_admin"||$user_type=="admin"){
            return response()->json($userArray);
        }
        else{
            return response()->json(['status'    =>  'error','message'    =>  'permission not given']);
        }
    }

    public function changeCheckBoxOptionUser(Request $request){
        $updateFieldValue   =   DynamicFieldUserData::where('dynamic_field_id',$request->dynamicFieldID)
            ->where('user_id',$request->userID)
            ->where('value',$request->fieldOption)
            ->first();
        if ($updateFieldValue==null){
            $newInsert=new DynamicFieldUserData;
            $newInsert->user_id          =   $request->userID;
            $newInsert->dynamic_field_id    =   $request->dynamicFieldID;
            $newInsert->value               =   $request->fieldOption;
            $newInsert->save();
        }
        else{
            $updateFieldValue->delete();
        }
        return response()->json();
    }

    public function changeRadioOptionUser(Request $request){
        //dd($request->all());
        $updateFieldValue   =   DynamicFieldUserData::where('dynamic_field_id',$request->dynamicFieldID)
            ->where('user_id',$request->userID)
            ->first();
        if ($updateFieldValue==null){
            $newInsert      =   new DynamicFieldUserData;
            $newInsert->user_id          =   $request->userID;
            $newInsert->dynamic_field_id    =   $request->dynamicFieldID;
            $newInsert->value               =   $request->fieldOption;
            $newInsert->save();
        }
        else{
            $updateFieldValue->value        =   $request->fieldOption;
            $updateFieldValue->update();
        }
        return response()->json();
    }

    public function changeSelectBoxOptionUser(Request $request){
        $updateFieldValue=DynamicFieldUserData::where('dynamic_field_id',$request->dynamicFieldID)
            ->where('user_id',$request->userID)
            ->first();
        if ($updateFieldValue==null){
            $newInsert      =   new DynamicFieldUserData;
            $newInsert->user_id          =   $request->userID;
            $newInsert->dynamic_field_id    =   $request->dynamicFieldID;
            $newInsert->value               =   $request->fieldOption;
            $newInsert->save();
        }
        else{
            $updateFieldValue->value        =   $request->fieldOption;
            $updateFieldValue->update();
        }
        return response()->json();
    }

    public function fieldValueUpdateUser(Request $request)
    {
        $updateFieldValueUser = DynamicFieldUserData::where('dynamic_field_id', $request->field_id)
            ->where('user_id', $request->user_id)
            ->first();

        if ($updateFieldValueUser == null) {
            $newInsert = new DynamicFieldUserData;
            $newInsert->user_id = $request->user_id;
            $newInsert->dynamic_field_id = $request->field_id;
            $newInsert->value = $request->field_value;
            $newInsert->save();

        }

        else{
            $updateFieldValueUser->value  =  $request->field_value;
            $updateFieldValueUser->update();

            if ($request->type == "number"){
                if (!Login::where('username', $request->field_value)->exists()) {
                    $login = Login::where([
                        'user_type' => "staff",
                        'user_id' => $updateFieldValueUser->user_id,
                    ])->first();
                    $login->username = $request->field_value;
                    $login->password = bcrypt($request->field_value);
                    $login->update();
                }
            }

        }
        return response()->json();
    }

    public function detailStaff($id){
        $singleDetail   =   DynamicFieldUser::findOrFail($id);
        $staffDetails   =   MyHelper::singleUserDetail($id,"staff");
//        dd($staffDetails);

        $details1 = DB::table('dynamic_field_user_datas as si')
            ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
            ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
            ->join('field_types as ft', 'df.field_type_id', 'ft.id')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            ->where([
                'si.user_id'    =>  $id,
                'si.deleted_at' =>  null,
                'df.deleted_at'     => null,
                'dg.deleted_at'     => null,
                'ft.deleted_at'     => null,
                'fr.deleted_at'     => null,
            ])
            ->whereIn('ft.field_type',['text','textarea','file'])
            //->where('si.deleted_at', '=', null)
            //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
            ->select('fr.rule_type','df.dynamic_group_id','df.label_name',DB::raw("null as foid"),'ft.field_type as ftype','si.value','df.id as dfid','df.char_limit')
            ->get();
        $details2 = DB::table('dynamic_field_user_datas as si')
            ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
            ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
            ->join('field_types as ft', 'df.field_type_id', 'ft.id')
            ->leftjoin('field_options as fo', 'fo.id', 'si.value')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            ->where([
                'si.user_id'    =>  $id,
                'si.deleted_at' =>  null,
                'df.deleted_at'     => null,
                'dg.deleted_at'     => null,
                'ft.deleted_at'     => null,
                'fo.deleted_at'     => null,
                'fr.deleted_at'     => null,
            ])
            ->whereIn('ft.field_type',['select','radio','checkbox'])
            //->where('si.deleted_at', '=', null)
            //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
            ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','si.value','df.id as dfid','df.char_limit')
            ->get();
        $details    =   $details1->merge($details2);

        $groupType    = GroupType::where('group_type', "staff")->first();
        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
                            'group_type_id' =>  $groupType->id,
                            'status'        =>  "active"
                        ])->get();

        //dynamic group & dynamic field join
        /*$staffPhotoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupType->id)
            ->where('df.field_id','staff_photo')
            ->select('df.id')
            ->first();

        $staffPhoto=DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
            ->where('dynamic_field_id',$staffPhotoDFid->id)
            ->where('si.user_id',$id)
            ->select('si.user_id','si.value')
            ->first();*/

        $allDynamicFields=DB::table('dynamic_fields as df')
            ->join('dynamic_groups as dg', 'dg.id', 'df.dynamic_group_id')
            ->join('field_types as ft', 'ft.id', 'df.field_type_id')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            /*->where('dg.group_type_id', '=', $groupType->id)
            ->where('df.id', '<>', $staffPhotoDFid->id)*/
            ->where([
                'dg.group_type_id'  =>  $groupType->id,
                'dg.deleted_at'     =>  null,
                'df.deleted_at'     =>  null,
                'df.status'         =>  "active",
                'dg.status'         =>  "active",
            ])
            ->orderBy('df.position',"ASC")
            ->select('fr.rule_type','df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id','df.field_id','df.char_limit')
            ->get();
        //dd($staffPhoto);

        $options=FieldOption::all();

        /*return view("staff.staff-details",[
            'details'            =>   $details,
            'singleDetail'       =>   $singleDetail,
            'dynamicGroup'       =>   $dynamicGroup,
            'allDynamicFields'   =>   $allDynamicFields,
            'options'            =>   $options,
            //'staffPhoto'         =>   $staffPhoto,
            'stid'               =>   $singleDetail->id,
            'staffDetails'      =>  $staffDetails,
            'type'              =>  "staff",
        ]);*/

        return view("staff.staff-details_new",[
            'details'            =>   $details,
            'singleDetail'       =>   $singleDetail,
            'dynamicGroup'       =>   $dynamicGroup,
            'allDynamicFields'   =>   $allDynamicFields,
            'options'            =>   $options,
            //'staffPhoto'         =>   $staffPhoto,
            'stid'               =>   $singleDetail->id,
            'staffDetails'      =>  $staffDetails,
            'type'              =>  "staff",
        ]);

    }

    public function staffApplications(){
    //    $applications =   MyHelper::allUsers('staffs',null,null,null,null,"all");

        $userType  = UserType::where(['user_type'  => 'staff'])->first();
        $userTypeCategory  = UserType::where(['user_type'  => 'staff'])->get();
        $applications  =  DynamicFieldUser::where(['user_type_id' => $userType->id])->get();

        foreach ($applications  as $key=>$user){
            $staff  = MyHelper::singleUserDetail($user->id , 'staff');
            $applications[$key] = $staff;
        }
      //  dd($applications);


        /*$applications = DB::table('dynamic_field_users as as')
            ->where('user_type','=','staff')
            ->select('*')
            ->get();

        $groupTypeID=GroupType::where('group_type','staff')->first();

        $staffFirstNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupTypeID->id)
            ->where('df.field_id','staff_first_name')
            ->select('df.id')
            ->first();

        $staffFirstName=DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
            ->where('dynamic_field_id',$staffFirstNameDFid->id)
            ->select('si.user_id','si.value')
            ->get();
        //dd($staffFirstName);

        $staffLastNameDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupTypeID->id)
            ->where('df.field_id','staff_last_name')
            ->select('df.id')
            ->first();

        $staffLastName=DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
            ->where('dynamic_field_id',$staffLastNameDFid->id)
            ->select('si.user_id','si.value')
            ->get();

        $staffPhoneNoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupTypeID->id)
            ->where('df.field_id','staff_phone')
            ->select('df.id')
            ->first();
        $staffPhoneNumbers=DB::table('dynamic_field_users as as')
            ->join('dynamic_field_user_datas as si','as.id','si.user_id')
            ->where('dynamic_field_id',$staffPhoneNoDFid->id)
            ->select('si.user_id','si.value')
            ->get();

        $staffEmailDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupTypeID->id)
            ->where('df.field_id','staff_email')
            ->select('df.id')
            ->first();
        $staffEmails=DB::table('dynamic_field_users as as')
            ->join('dynamic_field_user_datas as si','as.id','si.user_id')
            ->where('dynamic_field_id',$staffEmailDFid->id)
            ->select('si.user_id','si.value')
            ->get();

        $staffPhotoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$groupTypeID->id)
            ->where('df.field_id','staff_photo')
            ->select('df.id')
            ->first();

        $staffPhotos=DB::table('dynamic_field_users as ads')
            ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
            ->where('dynamic_field_id',$staffPhotoDFid->id)
            ->select('si.user_id','si.value')
            ->get();*/

       /* return view("staff.applications",[
            'applications'   =>    $applications, */
            /*'firstName'      =>    $staffFirstName,
            'lastName'       =>    $staffLastName,
            'phoneNumbers'   =>    $staffPhoneNumbers,
            'emails'         =>    $staffEmails,
            'staffPhotos'    =>    $staffPhotos*/
       /* ]); */

        return view("staff.applications_new",[
            'applications'      =>    $applications,
            'unique_id'         =>  null,
            'userTypeCategory'  =>  $userTypeCategory,
            'category'          =>  $userType->category_type ,
            /*'firstName'      =>    $staffFirstName,
            'lastName'       =>    $staffLastName,
            'phoneNumbers'   =>    $staffPhoneNumbers,
            'emails'         =>    $staffEmails,
            'staffPhotos'    =>    $staffPhotos*/
        ]);
    }

    public function saveNewStaff(Request $request){
        //dd($request->all());
//        if (!$request->exists('otp')){}
        $arr = $request->otp;
        foreach($arr as $key => $value)
        {
            if($request->$key)
            {
                if(!mobileVerificationOtp::where(['phone' => $request->$key,'otp' => $value,'status' => 1])->exists())
                {
                    return Redirect()->back()->with('error', 'Please Verify Your Phone Number');
                }
            }
            else
            {
                return Redirect()->back()->with('error', 'Please Verify Your Phone Number');
            }
        }

        $keyValues          =   [];
        $additionalRequest  =   [];

        $groupType = GroupType::where('group_type', 'staff')->first();

        /*$df = DB::table('dynamic_fields')
            ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
            ->where('dynamic_groups.group_type_id',$gt->id)
            ->where('dynamic_fields.status','active')
            ->select('dynamic_fields.id','dynamic_fields.label_name')
            ->get();*/
        $df = DB::table('dynamic_fields')
            ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'dynamic_fields.deleted_at'     =>  null,
                'dynamic_fields.status'         =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            /*->where('dynamic_groups.group_type_id',$gt->id)
            ->where('dynamic_groups.status',"active")
            ->where('dynamic_fields.status','active')*/
            ->select('dynamic_fields.id','dynamic_fields.label_name')
            ->get();

        foreach ($df as $singleFormData) {
            //check if exists in dynamic field
            $validationRules = "";
            if (DynamicField::where('id', $singleFormData->id)->exists()) {
                //find All the field rules

                /*$fieldRules = DB::table('dynamic_fields')
                    ->join('field_rules', 'dynamic_fields.field_rule_id', 'field_rules.id')
                    ->where('dynamic_fields.id', $singleFormData->id)
                    ->where('dynamic_fields.field_rule_id', '<>', NULL)
                    ->first();*/
                $fieldRules = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields', 'dynamic_fields.dynamic_group_id', 'dg.id')
                    ->join('field_rules', 'dynamic_fields.field_rule_id', 'field_rules.id')
                    ->where('dynamic_fields.id', $singleFormData->id)
                    ->where('dynamic_fields.status','active')
                    ->where('dg.status','active')
                    ->where('dynamic_fields.field_rule_id', '<>', NULL)
                    ->first();

                if ($fieldRules) {
                    $value = $fieldRules->rule_type;
                    if ($value == "date") {
                        $validationRules = 'date';
                    } elseif ($value == "number") {
                        $validationRules = 'numeric';
                    } elseif ($value == "text") {
                        $validationRules = 'regex:/^[a-zA-Z0-9\s]+$/';
                    } elseif ($value == "password") {
                        $validationRules = 'alpha_num';
                    } elseif ($value == "email") {
                        $validationRules = 'email';
                    }
                }

                //check for field validations
                $fieldValidations = DB::table('dynamic_fields')
                    ->join('field_validations', 'dynamic_fields.field_validation_id', 'field_validations.id')
                    ->where('dynamic_fields.id', $singleFormData->id)
                    ->first();

                if ($fieldValidations) {
                    if ($fieldValidations->validator_name == "required") {
                        if ($validationRules == "") {
                            $validationRules = 'required';
                        } else {
                            $validationRules .= '|required';
                        }
                    }elseif ($fieldValidations->validator_name == "optional"){
                        $validationRules = '';
                    }
                }
                $mx = $singleFormData->id;

                $additionalRequest[$singleFormData->label_name] = $request->$mx;
                $keyValues[$singleFormData->label_name]         = $validationRules;
                $keyValues['category']         = 'required';
            }
        }
        $request->merge($additionalRequest);

        $finalArray = $keyValues;

        $request->validate($finalArray);

        $neededFormData = $request->except(['_token']);

        DB::beginTransaction();
        try{
            //dd($neededFormData);
            $newDynamicFieldUser = new DynamicFieldUser;
            $newDynamicFieldUser->user_type =   "staff";
            $newDynamicFieldUser->user_type_id =   $request->category;
            $newDynamicFieldUser->save();

            $userId = $newDynamicFieldUser->id;
            $userIdentificationNo = DynamicFieldUser::findOrFail($userId);
            $userIdentificationNo->user_identification_no     =   "staff_no_" . $userId;
            $userIdentificationNo->update();

            foreach ($neededFormData as $key => $value) {
                if (($key <> "section")&&(is_numeric($key))) {
                    //dd($value);
                    $a = $key;
                    if (!is_array($value)) {
                        $dataValue = new DynamicFieldUserData;
                        $dataValue->user_id    =   $userId;
                        $dataValue->dynamic_field_id    =   $key;

                        if ($request->hasFile($key)){
                            /*//extension
                            $filenameWithExt=$request->file($key)->getClientOriginalName();
                            //get file name
                            $filename=pathinfo($filenameWithExt,PATHINFO_FILENAME);
                            //get file extension
                            $extension=$request->file($key)->getClientOriginalExtension();
                            //file name with date, to be stored in database
                            $fileNameToStore=$filename.'_'.time().'.'.$extension;
                            //upload image to public/attachments folder
                            if ($request->file($key)->storeAs('public/staff/photos',$fileNameToStore)){
                                $dataValue->value  =  $fileNameToStore;
                            }*/
                            $mypath = Storage::putFile('public/staff/photos', $request->$key);
                            $image_unique_id = explode('/', trim($mypath, '/'))[3];
                            $dataValue->value = $image_unique_id;
                        }
                        else{
                            $dataValue->value = $value;
                        }

                        $dataValue->save();
                    } elseif (is_array($value)) {
                        foreach ($value as $k => $v) {
//                        dd($v);
                            if ($v <> null) {
                                $dataValue = new DynamicFieldUserData;
                                $dataValue->user_id    =   $userId;
                                $dataValue->dynamic_field_id    =   $a;
                                $dataValue->value               =   $v;
                                $dataValue->save();
                            }
                        }
                    }
                }
            }

            //login details
            $groupTypeID=GroupType::where('group_type','staff')->first();
            /*$staffFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();

            $staffFirstName=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffFirstNameDFid->id)
                ->where('user_id',$userId)
                ->select('si.user_id','si.value')
                ->first();*/


            $phoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where([
                    'dg.group_type_id'  =>  $groupTypeID->id,
                    'df.field_id'       =>  'staff_phone'
                ])
                //->where('df.field_id','staff_phone')
                ->select('df.id')
                ->first();
            $phoneNumber=DB::table('dynamic_field_users as as')
                ->join('dynamic_field_user_datas as si','as.id','si.user_id')
                ->where([
                    'dynamic_field_id'  =>  $phoneNoDFid->id,
                    'user_id'           =>  $userId
                ])
                //->where('user_id',$userId)
                ->select('si.user_id','si.value')
                ->first();

            $username       =  $phoneNumber->value;
            $user_type      =  "staff";
            $prefix_username   =  $username;
            //$prefix_username   =  $user_type."_".$username;
            if (Login::where('username','=',$prefix_username)->exists()){
                DB::rollBack();
                return Redirect()->back()->with('error', 'Username already exist');
            }
            $newLogin   =   new Login;
            $newLogin->username   = $prefix_username;
            $newLogin->password   = bcrypt($prefix_username);
            $newLogin->unique_id  = MyHelper::uniqueIdForAll($user_type);
            $newLogin->user_type  = $user_type;
            $newLogin->user_id    = $userId;
            $newLogin->save();

            /*$result = "Unique Id : ".$newLogin->unique_id." Your username is:".$prefix_username."& password is: ".$prefix_username;
            $details['toSMS'] = $username;
            $details['body']  = $result;
            otpJob::dispatch($details)->delay(now()->addSeconds(5));*/

            //assign teacher role
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            $newLogin->assignRole("staff");

            //rfid
            //if ($request->exists('rfid')){
            if ($request->rfid<>null){
                $user_type      =   "staff";
                $user_type_id   =   $userId;
                $rfid           =   $request->rfid;
                if (!MapRFIDUser::where('RFID',$rfid)->exists()){
                    $mapRFIDUser    =   new MapRFIDUser;
                    $mapRFIDUser->acc_sess_id   =   $this->currentSessionId;
                    $mapRFIDUser->RFID          =   $rfid;
                    $mapRFIDUser->user_type     =   $user_type;
                    $mapRFIDUser->user_type_id  =   $user_type_id;
                    $mapRFIDUser->save();
                }
                else{
                    DB::rollBack();
                    return redirect()->back()->with('error',"RFID already exist");
                }
            }

            DB::commit();
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            return Redirect()->back()->with('success', "Staff has been saved successfully with unique Id: $newLogin->unique_id");

        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function displayStaffForm(){
        $groupType      =   GroupType::where('group_type', "staff")->first();
        $fieldType      =   FieldType::all();
        $fieldRule      =   FieldRule::all();
        $fieldOptions   =   FieldOption::all();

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
            //->where('df.map_to_student','<>',null)
            ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id','df.char_limit','df.otp_validation')
            ->orderBy('df.position', 'ASC')
            ->get();

        $dynamicGroup       =   DynamicGroup::orderBy('position', 'ASC')->where([
                                    'group_type_id' =>  $groupType->id,
                                    'status'        =>  'active',
                                    'deleted_at'    =>  null,
                                ])->get();
        $fieldValidation    =   FieldValidation::all();
        $staff_category = UserType::where(['user_type' => 'staff'])->get();

        $data = [
            'groupType'         =>      $groupType,
            'fieldType'         =>      $fieldType,
            'fieldRule'         =>      $fieldRule,
            'dynamicField'      =>      $dynamicField,
            'dynamicGroup'      =>      $dynamicGroup,
            'fieldValidation'   =>      $fieldValidation,
            'fieldOptions'      =>      $fieldOptions,
            'staff_category'    =>      $staff_category,
            'dynamic_adm_enable'    =>  false,
            'dynamic_sl_enable'    =>  false,
        ];
       /* return view('staff.display-form', [
        ])->with($data); */
        return view('staff.display-form_new', [
        ])->with($data);
    }

    public function getManageDynamicFields(){
        $groupType      = GroupType::where('group_type', "staff")->first();
        $fieldType      = FieldType::all();
        $fieldRule      = FieldRule::all();
        $fieldOptions   = FieldOption::all();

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
                /*'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",*/
            ])
            ->select('field_validations.validator_name', 'df.field_id', 'df.position', 'df.field_rule_id', 'df.field_validation_id','df.map_to_student', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.status','df.char_limit','field_rules.rule_type','df.otp_validation')
            ->orderBy('df.position', 'ASC')
            ->get();

        //$dynamicField=DynamicField::all();
        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
                            'group_type_id'    =>  $groupType->id,
                            'deleted_at'        =>  null
                            //'status'           =>  "active"
                        ])->get();
        $fieldValidation = FieldValidation::all();
        $data = [
            'groupType'              =>     $groupType,
            'fieldType'              =>     $fieldType,
            'fieldRule'              =>     $fieldRule,
            'dynamicField'           =>     $dynamicField,
            'dynamicGroup'           =>     $dynamicGroup,
            'fieldValidation'        =>     $fieldValidation,
            'fieldOptions'           =>     $fieldOptions,
            'mymap'                  =>     0,
            'formType'               =>     "staff",
            'sess_id'               =>      $this->currentSessionId,

        ];
       /* return view('staff.manage-staff-fields')->with($data); */
        return view('staff.manage-staff-fields_new')->with($data);
   }

    public function staffHome($id){
       $staffDetails   =   MyHelper::singleUserDetail($id,"staff");
       $details1 = DB::table('dynamic_field_user_datas as si')
           ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
           ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
           ->join('field_types as ft', 'df.field_type_id', 'ft.id')
           ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
           ->where([
               'si.user_id'    =>  $id,
               'si.deleted_at' =>  null,
               'df.deleted_at'     => null,
               'dg.deleted_at'     => null,
               'ft.deleted_at'     => null,
               'fr.deleted_at'     => null,
           ])
           ->whereIn('ft.field_type',['text','textarea','file'])
           //->where('si.deleted_at', '=', null)
           //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
           ->select('fr.rule_type','df.dynamic_group_id','df.label_name',DB::raw("null as foid"),'ft.field_type as ftype','si.value','df.id as dfid','df.char_limit')
           ->get();
       $details2 = DB::table('dynamic_field_user_datas as si')
           ->join('dynamic_fields as df', 'df.id', 'si.dynamic_field_id')
           ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
           ->join('field_types as ft', 'df.field_type_id', 'ft.id')
           ->leftjoin('field_options as fo', 'fo.id', 'si.value')
           ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
           ->where([
               'si.user_id'    =>  $id,
               'si.deleted_at' =>  null,
               'df.deleted_at'     => null,
               'dg.deleted_at'     => null,
               'ft.deleted_at'     => null,
               'fo.deleted_at'     => null,
               'fr.deleted_at'     => null,
           ])
           ->whereIn('ft.field_type',['select','radio','checkbox'])
           //->where('si.deleted_at', '=', null)
           //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
           ->select('fr.rule_type','df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','si.value','df.id as dfid','df.char_limit')
           ->get();
       $details    =   $details1->merge($details2);
//       dd($details);
       $library = BookCopy::all();
       $libraryIssue = BookCopy::where('book_copy_status','issued')->get();
       $libraryAvailable = BookCopy::where('book_copy_status','available')->get();
       $libraryPending = BookIssue::where(['bi_status' => 'issued','book_return_date' => null])
           ->where('book_issued_to','<',Carbon::now())
           ->get();
        return view('staff.staff-home',[
            'staffDetails' => $staffDetails,
            'library' => $library,
            'libraryIssue' => $libraryIssue,
            'libraryAvailable' => $libraryAvailable,
            'libraryPending' => $libraryPending,
            'details' => $details,
        ]);
   }

    public function fieldValueUpdateUserFile(Request $request){
//        dd($request->all());
        /*if($request->ajax()){
            dd('yes');
        }
        dd('no');*/
        try {
            $updateFieldValueStudent    =   DynamicFieldUserData::where('dynamic_field_id',$request->field_id)
                ->where('user_id',$request->user_id)
                ->first();
            $mypath = Storage::putFile('public/staff/photos', $request->field_value);
            $image_unique_id = explode('/', trim($mypath, '/'))[3];

            if ($updateFieldValueStudent==null){
                $newInsert      =   new DynamicFieldUserData;
                $newInsert->user_id          =   $request->user_id;
                $newInsert->dynamic_field_id    =   $request->field_id;
                $newInsert->value               =   $image_unique_id;
                $newInsert->save();
            }
            else{
                if($updateFieldValueStudent->value <> null){
                    Storage::delete('public/staff/photos/'. $updateFieldValueStudent->value);
                }
                $updateFieldValueStudent->value  =  $image_unique_id;
                $updateFieldValueStudent->update();
            }
            return response()->json([
                'status'    =>  'success',
                'message'   =>  'Saved/updated Successful'
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function userCategory(Request $request){
        $allCategory = UserType::where(['status' => 'active'])->get();
       /* $category_sta = UserType::where([
            'user_type' => 'staff'
        ])->get();*/

        $category_sta = UserType::where([
                'user_type' => 'staff'
            ])->get();

        foreach ($category_sta as $key=>$sta){
            $category_count = UserType::join('dynamic_field_users','dynamic_field_users.user_type_id','user_types.id')
                ->where([
                    'user_types.user_type' => 'staff',
                    'dynamic_field_users.user_type_id' => $sta->id
                ])->count();
            $category_sta[$key]->staff_count = $category_count;
        }

        $category_tea = UserType::where([
            'user_type' => 'teacher'
        ])->get();

        foreach ($category_tea as $key_tea=>$tea){
            $category_count_tea = UserType::join('teachers','teachers.user_type_id','user_types.id')
                ->where([
                    'user_types.user_type' => 'teacher',
                    'teachers.user_type_id' => $tea->id
                ])->count();
            $category_tea[$key_tea]->teacher_count = $category_count_tea;
        }

        return view('staff.user-category',[
            'allCategory' => $allCategory,
           /* 'category_count' => $category_count,*/
            'category_sta' => $category_sta,
           /* 'category_count_tea' => $category_count_tea,*/
            'category_tea' => $category_tea,
        ]);
    }

    public function saveCategoryType(Request $request){
        $request->validate([
            'category_type'    =>  'required',
        ]);

        $saveCategoryType = new UserType;
        $saveCategoryType->category_type = $request->category_type;
        $saveCategoryType->user_type     = $request->type;
        $saveCategoryType->status     = "active";
      //  dd($saveCategoryType);
        $saveCategoryType->save();

        return redirect()->back()->with([
            'success'   =>  "Category Save Successfully"
        ]);
    }

    public function assignUser($id,$type){
       //dd($id);
        if($type=="teacher"){
            $allTeachers = MyHelper::allUsers('teachers');
            $dynamicUser = Teacher::where(['user_type_id' => $id])->get();
            $myPermissionIds  =  [];
            foreach ($dynamicUser as $single){
                $myPermissionIds[]    =   $single->id;
            }
           // dd($myPermissionIds);
            return view('staff.assign-user',[
                'allTeachers'           => $allTeachers,
                'UserTypeId'            => $id,
                'dynamicUser'           => $dynamicUser,
                'myPermissionIds'       =>  $myPermissionIds,
                'type'                  => $type
            ]);
        }
        elseif ($type=="staff"){
            $allTeachers = MyHelper::allUsers('staffs');
            $dynamicUser = DynamicFieldUser::where(['user_type' => 'staff','user_type_id' => $id])->get();
            $myPermissionIds  =  [];
            foreach ($dynamicUser as $single){
                $myPermissionIds[]    =   $single->id;
            }
            return view('staff.assign-user',[
                'allTeachers'           => $allTeachers,
                'UserTypeId'            => $id,
                'dynamicUser'           => $dynamicUser,
                'myPermissionIds'       =>  $myPermissionIds,
                'type'                  => $type
            ]);
        }

    }

    public function saveAssignUser(Request $request){
       // dd($request->all());
        $request->validate([
            'user_type_id'  => "required",
            'type'  => "required"
        ]);

        if($request->type=="teacher"){
            DB::beginTransaction();
            try{
                $UserTypeId   =  $request->user_type_id;
                // dd($UserTypeId);
                if (UserType::findOrFail($UserTypeId)){
                    foreach ($request->staffs as $key=>$staff){
                        //dd($staff);
                        $subject_detail    =   Teacher::findOrFail($staff);
                        $subject_detail->user_type_id = $UserTypeId;
                        $subject_detail->save();
                    }
                    DB::commit();
                    return redirect()->back()->with('success','Teachers(s) Assigned Successfully');
                }
                else{
                    return redirect()->back()->with('error','Category not found');
                }
            }
            catch (\Exception $e){
                DB::rollBack();
                return redirect()->back()->with('error','Something Went Wrong');
            }
        }
        elseif($request->type=="staff"){
            DB::beginTransaction();
            try{
                $UserTypeId   =  $request->user_type_id;
                // dd($UserTypeId);
                if (UserType::findOrFail($UserTypeId)){
                    foreach ($request->staffs as $key=>$staff){
                        //dd($staff);
                        $subject_detail    =   DynamicFieldUser::findOrFail($staff);
                        $subject_detail->user_type_id = $UserTypeId;
                        $subject_detail->save();
                    }
                    DB::commit();
                    return redirect()->back()->with('success','Staff(s) Assigned Successfully');
                }
                else{
                    return redirect()->back()->with('error','Category not found');
                }
            }
            catch (\Exception $e){
                DB::rollBack();
                return redirect()->back()->with('error','Something Went Wrong');
            }
        }
    }

    public function userTypeAccess($id,$type){

        $allTeachers = MyHelper::allUsers('teachers');
        $dynamicUser = UserTypeAccess::join('logins','logins.id','user_type_accesses.login_id')
            ->where(['user_type_id' => $id])
            ->get(['user_type_accesses.id','logins.user_id','logins.user_type']);

        $allStaff = MyHelper::allUsers('staffs');

        $allStaffs  = array_merge($allTeachers, $allStaff);
       // dd($allStaffs);
        return view('staff.user-type-access',[
            'allStaffs' => $allStaffs,
            'allStaff' => $allStaff,
            'allTeachers' => $allTeachers,
            'UserTypeId'  => $id,
            'type' => $type,
            'dynamicUser' => $dynamicUser
        ]);

       /* elseif ($type=="staff"){
            $allTeachers = MyHelper::allUsers('teachers');
            $allStaff = MyHelper::allUsers('staffs');
            $allStaffs  = array_merge($allTeachers, $allStaff);
            $dynamicUser = UserTypeAccess::join('logins','logins.id','user_type_accesses.login_id')
                ->where(['user_type_id' => $id])
                ->get(['user_type_accesses.id','logins.user_id','logins.user_type']);

            return view('staff.user-type-access',[
                'allStaffs' => $allStaffs,
                'UserTypeId'  => $id,
                'dynamicUser' => $dynamicUser,
                'type' => $type,
            ]);
        }*/
    }

    public function saveUserTypeAccess(Request $request)
    {
        $request->validate([
            'user_type_id' => "required"
        ]);

        $UserTypeId = $request->user_type_id;
        foreach ($request->staffs as $key => $staff) {
            $login = Login::where([
                    'unique_id'   => $staff
            ])->first();

            if (!UserTypeAccess::where([
                'user_type_id'=> $UserTypeId,
                'login_id'=> $login->id
            ])->exists()) {
                $subject_detail = new UserTypeAccess;
                $subject_detail->user_type_id = $UserTypeId;
                $subject_detail->login_id = $login->id;
                $subject_detail->save();
            }
            else{
                return redirect()->back()->with('error', 'Access Already given to this User');
            }
        }
        return redirect()->back()->with('success', 'Staff(s) Access Successfully');

    }

    public function deleteUserTypeAccess(Request $request)
    {
        UserTypeAccess::findOrFail($request->user_id)->delete();
        return response()->json([
            'status'  => 'success',
            'message' => 'Access Removed successfully',
        ]);
    }

    public function categorywiseStaff(Request $request){

        $userType  = UserType::where(['user_type'  => 'staff' , 'id' => $request->category])->first();
        $userTypeCategory  = UserType::where(['user_type'  => 'staff'])->get();
        $applications  =  DynamicFieldUser::where(['user_type_id' => $userType->id])->get();

        foreach ($applications  as $key=>$user){
            $staff  = MyHelper::singleUserDetail($user->id , 'staff');
            $applications[$key] = $staff;
        }
        return view("staff.applications_new",[
            'applications'      =>    $applications,
            'unique_id'         =>  null,
            'category'          =>  $userType->category_type ,
            'userTypeCategory'  =>  $userTypeCategory,
        ]);
    }

}

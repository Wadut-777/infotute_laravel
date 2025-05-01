<?php

namespace App\Http\Controllers\Auth;

use App\Login;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\Settings\OrganizationSettings;
use App\models\Students\AdmittedStudent;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function changePasswordGet()
    {
        $allSchool    =   OrganizationSettings::all(['key','value']);
        $school      =   [];
        foreach ($allSchool as $settings)
        {
            $sinSet[$settings->key]   =   $settings->value;
            $school                =   $sinSet;
        }
        $objSchool   =   (object)$school;

        $data   =   ['objSchool' => $objSchool];
        return view('auth.passwords.change-password',$data);
    }

    public function changePasswordPost(Request $request)
    {
        $request->validate([
            'current_password'      =>  'required',
            'new_password'          =>  'required',
            'new_confirm_password'  =>  ['same:new_password'],
        ]);
        if (Hash::check($request->current_password, auth()->user()->password)){
            //dd('same');
            //Change Password
            $user = Auth::user();
            $user->password = bcrypt($request->get('new_password'));
            if ($user->update()){
                return redirect()->back()->with('success', "Password changed");
            }
            else{
                return redirect()->back()->with('error',"Unable to change password");
            }
            /*if (Login::findOrFail(auth()->user()->id)->update(['password'=> Hash::make($request->new_password)])) {
                return redirect()->back()->with('success', "Password changed");
            }
            else{
                return redirect()->back()->with('error',"Unable to change password");
            }*/
        }
        else{
            return redirect()->back()->with('error',"Invalid current password");
            //dd('not same');
        }
    }

    public function updateUserPasswordGet()
    {
        $data = ['app' => null,'unique_id'=>null];
        /*return view('auth.passwords.update-password',$data);*/
        return view('auth.passwords.update-password_new',$data);
    }

    public function passwordUserDetails(Request $request){
//        dd($request->all());
        $request->validate([
            'search' =>  'required|exists:logins,unique_id',
        ]);
        $loginTable =   Login::where([
            'unique_id'   =>  $request->search,
            //'user_type'   =>  "student"
        ])->first();
        if ($loginTable->user_type=="student") {
            $user = AdmittedStudent::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Unique Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "student");
//            dd($user_details);
        }
        else if ($loginTable->user_type=="teacher") {
            $user = Teacher::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Unique Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "teacher");
        }
        else if ($loginTable->user_type=="staff") {
            $user = DynamicFieldUser::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Unique Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "staff");
        }
        else if ($loginTable->user_type=="parent") {
            $user = ParentGuardian::findOrFail($loginTable->user_id);
            if (!$user) {
                return redirect()->back()->with([
                    'error' => "Invalid Unique Id"
                ]);
            }
            $user_details = MyHelper::singleUserDetail($user->id, "parent");
        }
        else{
            return redirect()->back()->with('error',"Please enter unique id for student/teacher/staff");
        }
       /* return view('auth.passwords.update-password',[
            'app'      =>  $user_details,
            'unique_id'         =>  $request->search,
            'user_type'         =>  $loginTable->user_type
        ]);*/
        return view('auth.passwords.update-password_new',[
            'app'      =>  $user_details,
            'unique_id'         =>  $request->search,
            'user_type'         =>  $loginTable->user_type
        ]);
    }

    public function updateUserPasswordPost(Request $request)
    {
        $request->validate([
            'unique_id'            =>  'required',
            'new_password'          =>  'required',
            'new_confirm_password'  =>  ['same:new_password'],
        ]);
        //Change Password
        $user = Login::where('unique_id',$request->unique_id)->first();
        $user->password = bcrypt($request->get('new_password'));
        if ($user->update()){
            return redirect()->back()->with('success', "Password changed");
        }
        else{
            return redirect()->back()->with('error',"Unable to change password");
        }
    }

    public function ParentsTeacherStaff(Request $request){
        $searchKey  =   $request->search;

        $user_type = Auth::user()->user_type;

        $login = Login::where([
            'user_id' => Auth::user()->user_id,
            'user_type' => $user_type
        ])->first();

        $all_unique_ids =   [];
        $userArray = [];
        $studentsArray = [];
        $staffArray = [];

       if (is_numeric($searchKey)) {
//            dd('number');
           //unique id
           if (in_array($searchKey, range(0000, 9999))) {
              $parents = DB::table('parents as ads')
                   ->join('logins as si', 'ads.id', '=', 'si.user_id')
                   ->where([
                           'ads.deleted_at' => null,
                           'si.deleted_at' => null,
                       ])
                   ->where('si.unique_id', 'LIKE', "%{$searchKey}%")
                   ->select('ads.id','ads.father_name', 'si.unique_id as id_no')
                   ->get();
               if (!in_array($searchKey, $all_unique_ids, true)) {
                   array_push($all_unique_ids, $searchKey);
                   //    $studentsArray[] = MyHelper::singleUserDetail($loginTable->user_id, "parent");
                   foreach ($parents as $key=>$par) {
                       $studentsArray[$key]['value'] = $par->father_name . ' ' . $par->id_no;
                       $studentsArray[$key]['id_no'] = $par->id_no;
                   }
                   /*$studentsArray[] = $parents;*/
               }
           } else {
               //parents phone
               $parents = ParentGuardian::where('mobile', 'LIKE', "%{$searchKey}%")
                   ->where(['deleted_at' => null,])
                   ->get(['id','father_name']);
               //dd($parents);
               foreach ($parents as $key=>$par) {
                       $login = Login::where([
                           'user_type' => "parent",
                           'user_id' => $par->id,
                       ])->first(['unique_id as id_no']);

                   if($login<>null){
                       $studentsArray[$key]['value'] = $par->father_name.' '.$login->id_no;
                       $studentsArray[$key]['id_no'] = $login->id_no;
                      /* $studentsArray[] = $parents;*/
                   }
               }
               //  dd($studentsArray);
           }
       }
       elseif (is_string($searchKey)) {
           $parents = DB::table('parents as ads')
               ->join('logins as si', 'ads.id', '=', 'si.user_id')
               ->where([
                   'ads.deleted_at' => null,
                   'si.deleted_at' => null,
                   'si.user_type' => "parent",
               ])
               ->where('ads.father_name', 'LIKE', "%{$searchKey}%")
               ->select('ads.id','ads.father_name', 'si.unique_id as id_no')
               ->get();

           foreach ($parents as $key=>$par) {

               if($login<>null){
                   /*if (!in_array($login->unique_id, $all_unique_ids, true)) {
                       array_push($all_unique_ids, $login->unique_id);*/
                   $studentsArray[$key]['value'] = $par->father_name.' '.$par->id_no;
                   $studentsArray[$key]['id_no'] = $par->id_no;
                  /* }*/
               }
           }
         //  $studentsArray[] = $parents;
         //  dd($studentsArray);
       } else {
           dd('other 2');
       }
        //dd($parents);

        if (Auth::user()->hasPermissionTo('teacher-search')) {
            if (is_numeric($searchKey)) {
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        "user_type" => 'teacher'
                    ])->first();
                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $userArray[] = MyHelper::singleUserDetail($loginTable->user_id, "teacher");
                    }
                } else {
//                dd('phone');
                    //teacher phone
                    $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                    $phoneDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $groupTypeID->id)
                        ->where('df.field_id', 'teacher_phone')
                        ->select('df.id')
                        ->first();
//            dd($studentFirstNameDFid);
                    $users = DB::table('teachers as usr')
                        ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                        ->where([
                            'usr.deleted_at' => null,
                            'ui.deleted_at' => null,
                            'ui.dynamic_field_id' => $phoneDFid->id,
                        ])
                        ->where('value', 'LIKE', "%{$searchKey}%")
                        ->select('usr.id', 'ui.value')
                        ->get();
//            dd($users);
                    foreach ($users as $user) {
                        $login = Login::where([
                            'user_type' => "teacher",
                            'user_id' => $user->id,
                        ])->first();
                        if (!in_array($login->search, $all_unique_ids, true)) {
                            array_push($all_unique_ids, $login->search);
                            $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                        }
                    }

                }
            } elseif (is_string($searchKey)) {
                //student name
//            dd('string');
                $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                $firstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'teacher_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users = DB::table('teachers as usr')
                    ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                    ->where([
                        'usr.deleted_at' => null,
                        'ui.deleted_at' => null,
                        'ui.dynamic_field_id' => $firstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('usr.id', 'ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "teacher",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                    }
                }
            } else {
                dd('other 2');
            }
        }
        elseif ($user_type=="super_admin"||$user_type=="admin"){
            if (is_numeric($searchKey)) {
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        "user_type" => 'teacher'
                    ])->first();

                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $userArray[] = MyHelper::singleUserDetail($loginTable->user_id, "teacher");
                    }
              //      dd($userArray);
                } else {
//                dd('phone');
                    //teacher phone
                    $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                    $phoneDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $groupTypeID->id)
                        ->where('df.field_id', 'teacher_phone')
                        ->select('df.id')
                        ->first();
//            dd($studentFirstNameDFid);
                    $users = DB::table('teachers as usr')
                        ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                        ->where([
                            'usr.deleted_at' => null,
                            'ui.deleted_at' => null,
                            'ui.dynamic_field_id' => $phoneDFid->id,
                        ])
                        ->where('value', 'LIKE', "%{$searchKey}%")
                        ->select('usr.id', 'ui.value')
                        ->get();
//            dd($users);
                    foreach ($users as $user) {
                        $login = Login::where([
                            'user_type' => "teacher",
                            'user_id' => $user->id,
                        ])->first();
                        if (!in_array($login->search, $all_unique_ids, true)) {
                            array_push($all_unique_ids, $login->search);
                            $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                        }
                    }

                }
            } elseif (is_string($searchKey)) {
                //student name
//            dd('string');
                $groupTypeID = GroupType::where('group_type', 'teacher')->first();
                $firstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'teacher_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users = DB::table('teachers as usr')
                    ->join('teacher_inserts as ui', 'usr.id', '=', 'ui.teacher_id')
                    ->where([
                        'usr.deleted_at' => null,
                        'ui.deleted_at' => null,
                        'ui.dynamic_field_id' => $firstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('usr.id', 'ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "teacher",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->unique_id);
                        $userArray[] = MyHelper::singleUserDetail($user->id, "teacher");
                    }
                }
            } else {
                dd('other 2');
            }
        }

        $mergeParentTeacher  = array_merge($userArray, $studentsArray);
//dd($mergeParentTeacher);
        if (Auth::user()->hasPermissionTo('staff-search')) {
            if (is_numeric($searchKey)) {
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        "user_type" => 'staff'
                    ])->first();
                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $staffArray[] = MyHelper::singleUserDetail($loginTable->user_id, "staff");
                    }
                } else {
//                dd('phone');
                    //teacher phone
                    $groupTypeID = GroupType::where('group_type', 'staff')->first();
                    $phoneDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $groupTypeID->id)
                        ->where('df.field_id', 'staff_phone')
                        ->select('df.id')
                        ->first();
//            dd($studentFirstNameDFid);
                    $users = DB::table('dynamic_field_users as usr')
                        ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                        ->where([
                            'usr.deleted_at' => null,
                            'ui.deleted_at' => null,
                            'ui.dynamic_field_id' => $phoneDFid->id,
                        ])
                        ->where('value', 'LIKE', "%{$searchKey}%")
                        ->select('usr.id', 'ui.value')
                        ->get();
//            dd($users);
                    foreach ($users as $user) {
                        $login = Login::where([
                            'user_type' => "staff",
                            'user_id' => $user->id,
                        ])->first();
                        if (!in_array($login->unique_id, $all_unique_ids, true)) {
                            array_push($all_unique_ids, $login->unique_id);
                            $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                        }
                    }

                }
            } elseif (is_string($searchKey)) {
                //student name
//            dd('string');
                $groupTypeID = GroupType::where('group_type', 'staff')->first();
                $firstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'staff_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users = DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                    ->where([
                        'usr.deleted_at' => null,
                        'ui.deleted_at' => null,
                        'ui.dynamic_field_id' => $firstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('usr.id', 'ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "staff",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->search);
                        $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                    }
                }
            } else {
                dd('other 2');
            }
        }
        elseif ($user_type=="super_admin"||$user_type=="admin"){
            if (is_numeric($searchKey)) {
                //unique id
                if (in_array($searchKey, range(0000, 9999))) {
//                    dd('unique id');
                    $loginTable = Login::where([
                        'unique_id' => $request->search,
                        "user_type" => 'staff'
                    ])->first();

                    if (!in_array($searchKey, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $searchKey);
                        $staffArray[] = MyHelper::singleUserDetail($loginTable->user_id, "staff");
                    }
                } else {
//                dd('phone');
                    //teacher phone
                    $groupTypeID = GroupType::where('group_type', 'staff')->first();
                    $phoneDFid = DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                        ->where('dg.group_type_id', $groupTypeID->id)
                        ->where('df.field_id', 'staff_phone')
                        ->select('df.id')
                        ->first();
//            dd($studentFirstNameDFid);
                    $users = DB::table('dynamic_field_users as usr')
                        ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                        ->where([
                            'usr.deleted_at' => null,
                            'ui.deleted_at' => null,
                            'ui.dynamic_field_id' => $phoneDFid->id,
                        ])
                        ->where('value', 'LIKE', "%{$searchKey}%")
                        ->select('usr.id', 'ui.value')
                        ->get();
//            dd($users);
                    foreach ($users as $user) {
                        $login = Login::where([
                            'user_type' => "staff",
                            'user_id' => $user->id,
                        ])->first();
                        if (!in_array($login->unique_id, $all_unique_ids, true)) {
                            array_push($all_unique_ids, $login->unique_id);
                            $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                        }
                    }

                }
            } elseif (is_string($searchKey)) {
                //student name
//            dd('string');
                $groupTypeID = GroupType::where('group_type', 'staff')->first();
                $firstNameDFid = DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                    ->where('dg.group_type_id', $groupTypeID->id)
                    ->where('df.field_id', 'staff_first_name')
                    ->select('df.id')
                    ->first();
//            dd($studentFirstNameDFid);
                $users = DB::table('dynamic_field_users as usr')
                    ->join('dynamic_field_user_datas as ui', 'usr.id', '=', 'ui.user_id')
                    ->where([
                        'usr.deleted_at' => null,
                        'ui.deleted_at' => null,
                        'ui.dynamic_field_id' => $firstNameDFid->id,
                    ])
                    ->where('value', 'LIKE', "%{$searchKey}%")
                    ->select('usr.id', 'ui.value')
                    ->get();
//            dd($users);
                foreach ($users as $user) {
                    $login = Login::where([
                        'user_type' => "staff",
                        'user_id' => $user->id,
                    ])->first();
                    if (!in_array($login->unique_id, $all_unique_ids, true)) {
                        array_push($all_unique_ids, $login->search);
                        $staffArray[] = MyHelper::singleUserDetail($user->id, "staff");
                    }
                }
            } else {
                dd('other 2');
            }
        }

        $mergeParentTeacherStaff  = array_merge($mergeParentTeacher, $staffArray);

        return response()->json($mergeParentTeacherStaff);
    }
}

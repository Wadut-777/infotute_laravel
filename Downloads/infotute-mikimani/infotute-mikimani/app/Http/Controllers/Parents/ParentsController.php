<?php

namespace App\Http\Controllers\Parents;

use App\Login;
use App\mobileVerificationOtp;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Finance\FinanceFee;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\Students\AdmittedStudent;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Yajra\Datatables\Datatables;
use App\Models\User;

class ParentsController extends Controller{

    //method to update parents details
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

    public function updateParentDetail(Request $request){
        DB::beginTransaction();
        try {
            $findParent = ParentGuardian::findOrFail($request->parentId);
            if ($request->parentField == "parent_father_name") {
                $findParent->father_name = $request->parentValue;
            } else if ($request->parentField == "parent_mother_name") {
                $findParent->mother_name = $request->parentValue;
            } else if ($request->parentField == "parent_phone") {

                if(strlen($request->parentValue) == 10){
                    if (!Login::where('username', $request->parentValue)->exists()) {
                        $findParent->mobile = $request->parentValue;
                        $login = Login::where([
                            'user_type' => "parent",
                            'user_id' => $request->parentId,
                        ])->first();
                        $login->username = $request->parentValue;
                        $login->password = bcrypt($request->parentValue);
                        $login->update();
                    }
                    else{
                        DB::rollBack();
                        return response()->json([
                            'status'    =>  'error',
                            'message' =>  "Phone no already exists"
                        ]);
                    }
                }
                else{
                    DB::rollBack();
                    return response()->json([
                        'status'    =>  'error',
                        'message' =>  "please enter valid mobile number"
                    ]);
                }

            } else if ($request->parentField == "parent_email") {
                $findParent->email = $request->parentValue;
            }
            $findParent->update();
            if ($findParent) {
                DB::commit();
                return response()->json([
                    'status' => 'success',
                ]);
            }
        }
        catch (\Exception $ex){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error',
                'message' =>  $ex->getMessage()
            ]);
        }
    }

    //method to delete a parent
    public function deleteParent(Request $request){
        DB::beginTransaction();
        try {
            if (!AdmittedStudent::where('parent_id', $request->parentID)->exists()) {
                //$deleteParent = ParentGuardian::findOrFail($request->parentID)->delete();
                //if (ParentGuardian::findOrFail($request->parentID)->forceDelete()) {
                if (Login::where(['user_type' => 'parent', 'user_id' => $request->parentID])->exists()){
                    if (Login::where(['user_type' => 'parent', 'user_id' => $request->parentID])->delete()) {

                    } else {
                        DB::rollBack();
                        return response()->json([
                            "status" => "error",
                            'message' => 'Failed to delete parent login credentials'
                        ]);
                    }
                }
                if (ParentGuardian::findOrFail($request->parentID)->delete()) {
                    DB::commit();
                    return response()->json([
                        'status' => 'success',
                        'parentID' => $request->parentID,
                        'message' => 'Parent deleted successfully',
                    ]);
                } else {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Failed to delete parent',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Parent link to student',
                ]);
            }
        }
        catch (\Exception $ex){
            DB::rollBack();
            return response()->json([
                'error' =>  $ex->getMessage()
            ]);
        }
    }

    //method to assign students to parents
    public function assignStudent(Request $request){
        $findStudent        =   AdmittedStudent::findOrFail($request->studentId);
        $findStudent->parent_id     =   $request->parentID;
        $findStudent->update();
        return redirect()->route('parents-detail', [
                    'id'    =>  $request->parentID
        ]);
    }

    //method to remove students from parent
    public function removeChild(Request $request){
        //dd($request->all());
        try {
            $findStudent     =     AdmittedStudent::findOrFail($request->student_id);
            $findStudent->parent_id     =   null;
            $findStudent->update();
            return response()->json([
                'status'    =>  'success',
                'message'   =>  'Student unallocated',
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  'Something went wrong',
            ]);
        }
    }

    //method to view single parent details
    public function parentsDetail($id){
        $retrieveSingleParents      =   ParentGuardian::findOrFail($id);
        $retrieveSingleParents['unique_id'] = \App\Services\MyHelper::retrieveUniqueId('parent',$retrieveSingleParents->id);
        //dd($retrieveSingleParents);
        $parentStudents   =   MyHelper::getParentStudents($id);
        $unallocatedStudents    =   AdmittedStudent::where([
            'parent_id' =>  null,
            'status'    =>  'active'
        ])->get();
        //dd($unallocatedStudents);
        $UnStuds    =   [];
        foreach ($unallocatedStudents as $std){
            //dd('aa');
            $UnStuds[]  =   (object)MyHelper::singleUserDetail($std->id,'student');
            //dd($UnStuds);
        }

        //dd($UnStuds);


        /*$studentGroupTypeID     =   GroupType::where('group_type','student')->first();
        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_first_name')
                    ->select('df.id')
                    ->first();

        $studentFirstName       =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where('dynamic_field_id',$studentFirstNameDFid->id)
                    ->where('ads.parent_id',$id)
                    ->where(['ads.deleted_at'    =>  null])
                    ->select('si.student_id','si.value','ads.parent_id','ads.roll_no','ads.section_id')
                    ->get();

        $studentLastNameDFid    =   DB::table('dynamic_groups as dg')
                    ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                    ->where('dg.group_type_id',$studentGroupTypeID->id)
                    ->where('df.field_id','student_last_name')
                    ->select('df.id')
                    ->first();

        $studentLastName        =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where('dynamic_field_id',$studentLastNameDFid->id)
                    ->where('ads.parent_id',$id)
                    ->where(['ads.deleted_at'    =>  null])
                    ->select('si.student_id','si.value','ads.parent_id')
                    ->get();

        //$students   =   AdmittedStudent::where()

        $studentUnAssignedFirstName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where('dynamic_field_id',$studentFirstNameDFid->id)
                    ->where('ads.parent_id',null)
                    ->where(['ads.deleted_at'    =>  null])
                    ->select('si.student_id','si.value','ads.parent_id')
                    ->get();
        $studentUnAssignedLastName=DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','si.student_id')
                    ->where('dynamic_field_id',$studentLastNameDFid->id)
                    ->where('ads.parent_id',null)
                    ->where(['ads.deleted_at'    =>  null])
                    ->select('si.student_id','si.value','ads.parent_id')
                    ->get();*/

       /* return view('parents.parent-detail',[
            'retrieveSingleParents'         =>      $retrieveSingleParents, */
            /*'studentFirstName'              =>      $studentFirstName,
            'studentLastName'               =>      $studentLastName,
            'studentUnAssignedFirstName'    =>      $studentUnAssignedFirstName,
            'studentUnAssignedLastName'     =>      $studentUnAssignedLastName,*/
           /* 'parentStudents'   =>  $parentStudents,
            'UnStuds'   =>  $UnStuds
        ]); */
        return view('parents.parent-detail_new',[
            'retrieveSingleParents'         =>      $retrieveSingleParents,
            /*'studentFirstName'              =>      $studentFirstName,
            'studentLastName'               =>      $studentLastName,
            'studentUnAssignedFirstName'    =>      $studentUnAssignedFirstName,
            'studentUnAssignedLastName'     =>      $studentUnAssignedLastName,*/
            'parentStudents'   =>  $parentStudents,
            'sess_id'   =>  $this->currentSessionId,
            'UnStuds'   =>  $UnStuds
        ]);
    }

    //show all parents
    // public function manageParentsData(Request $request){

    //     //dump($request->draw);




    //     $retrieveAllParentsCount  =  ParentGuardian::all()->count();
    //     //$retrieveAllParents  =  ParentGuardian::all();
    //     $retrieveAllParents  =  ParentGuardian::skip($request->start)->take($request->length)->get();

    //     // $retrieveAllParents[] = array();

    //     // dd($retrieveAllParents);

    //     //dd($retrieveAllParents);
    //     $i = $request->start +1;
    //     foreach($retrieveAllParents as $key=>$singleParent)
    //     {
    //         $singleParent['unique_id'] = \App\Services\MyHelper::retrieveUniqueId('parent',$singleParent->id);

    //         $parentStudents  =   \App\Services\MyHelper::getParentStudents($singleParent->id);
    //         //dd($parentStudents);
    //         $students = null;

    //         foreach($parentStudents as $k=>$stud)
    //         {
    //             $students[] = $stud->first_name . ' ' . $stud->last_name;
    //         }
    //         $singleParent['students'] = implode(', ',$students);
    //         $singleParent['action'] = '<a href="#" class="btn btn-sm btn-primary">Edit</a> <a href="#" class="btn btn-sm btn-danger">Delete</a>';
    //         $singleParent['sl_no'] = $i;
    //         $i++;
    //         //dd($singleParent);
    //     }
    //     //\App\Services\MyHelper::retrieveUniqueId('parent',$singleParent->id)
    //     //$admittedStudents   =
    //     /*$studentGroupTypeID  =  GroupType::where('group_type','student')->first();

    //     $studentFirstNameDFid=DB::table('dynamic_groups as dg')
    //         ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
    //         ->where('dg.group_type_id',$studentGroupTypeID->id)
    //         ->where('df.field_id','student_first_name')
    //         ->select('df.id')
    //         ->first();

    //     $studentFirstName=DB::table('admitted_students as ads')
    //         ->join('student_inserts as si','ads.id','si.student_id')
    //         ->where([
    //             'dynamic_field_id'  =>  $studentFirstNameDFid->id,
    //             'ads.deleted_at'    =>  null
    //         ])
    //         ->select('si.student_id','si.value','ads.parent_id')
    //         ->get();

    //     $studentLastNameDFid=DB::table('dynamic_groups as dg')
    //         ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
    //         ->where('dg.group_type_id',$studentGroupTypeID->id)
    //         ->where('df.field_id','student_last_name')
    //         ->select('df.id')
    //         ->first();

    //     $studentLastName=DB::table('admitted_students as ads')
    //         ->join('student_inserts as si','ads.id','si.student_id')
    //         ->where([
    //             'dynamic_field_id'  =>  $studentLastNameDFid->id,
    //             'ads.deleted_at'    =>  null

    //         ])
    //         ->select('si.student_id','si.value','ads.parent_id')
    //         ->get();*/
    //     //dd($studentFirstName);


    //     //dd($retrieveAllParents[0]);


    //     return Datatables::of($retrieveAllParents)
    //     -> with([
    //         "data" => $retrieveAllParents,
    //         "recordsTotal" => $retrieveAllParentsCount,
    //         "recordsFiltered" => $retrieveAllParentsCount,
    //      ])
    //     ->toJson();

    //     // return view('parents.manage-parents',[
    //     //     'retrieveAllParents'    =>      $retrieveAllParents,
    //     //     /*'studentFirstName'      =>      $studentFirstName,
    //     //     'studentLastName'       =>      $studentLastName*/
    //     // ]);


    // }


    // public function manageParents()
    // {
    //     //return $dataTable->render('parents.manage-parents');
    //     return view('parents.manage-parents');
    //     //return Datatables::of(User::query())->make(true);
    // }

    // public function manageParentsData()
    // {
    //     $users = DB::table('users')->select(['id', 'name', 'email', 'created_at', 'updated_at']);

    //     return Datatables::of($users)->make();
    // }

    public function manageParents(Request $request)
    {
        $retrieveAllParents = ParentGuardian::orderBy('father_name', 'asc')->select('id','father_name','mother_name','mobile','email','status')->paginate(10);

        foreach($retrieveAllParents as $key=>$singleParent)
        {
            $singleParent['unique_id'] = \App\Services\MyHelper::retrieveUniqueId('parent',$singleParent->id);

            $students   =   AdmittedStudent::where([
                'parent_id'    =>  $singleParent->id
            ])->get();

            //dd($students);
            $Parentstudent = null;

            foreach($students as $student){
                $singleStudent = \App\Services\MyHelper::getUserDetail('student', $student->id);
                $Parentstudent[] = $singleStudent;
                //dd($Parentstudent);
            }
            if ($Parentstudent<>null) {
                $singleParent['students'] = implode(', ', $Parentstudent);
            }
            else{
                $singleParent['students'] = null;
            }
            //check login status start
            $checkLogin =   Login::where([
                'user_type' =>  "parent",
                'user_id'   =>  $singleParent->id
            ])->first();
            if ($checkLogin) {
                $singleParent['status'] = $checkLogin->status;
            }
            else {
                $singleParent['status'] = "N/A";
            }
            //check login status end

            // $parentStudents  =   \App\Services\MyHelper::getParentStudents($singleParent->id);
            //dd($parentStudents);
            // $students = null;

            // foreach($parentStudents as $k=>$stud)
            // {
            //     $students[] = $stud->first_name . ' ' . $stud->last_name;
            // }
            // $singleParent['students'] = implode(', ',$students);

        }

        $data = $retrieveAllParents;
//        dd($data);
        //dd($data->currentPage());
        /*  return view('parents.manage-parents',compact('data')); */
        return view('parents.manage-parents_new',compact('data'));
    }

    function manage_parents_fetch_data(Request $request)
    {
     if($request->ajax())
     {
            $sort_by = $request->get('sortby');
            $sort_type = $request->get('sorttype');
            $query = trim($request->get('query'));
            $length_chenger = $request->get('lengthchenger');
            //dd($length_chenger);

            if(($length_chenger == 'all' && $query == "") || ($query != "" && $length_chenger == 'all'))
            {
                $retrieveAllParents = ParentGuardian::orderBy($sort_by, $sort_type)->select('id','father_name','mother_name','mobile','email','status')->get();
                $length_chenger_count = count($retrieveAllParents);
            }
            elseif($query != "" && $length_chenger != 'all')
            {
                $retrieveAllParents = ParentGuardian::orderBy($sort_by, $sort_type)->select('id','father_name','mother_name','mobile','email','status')->get();
            }
            elseif($query == "" && $length_chenger != 'all')
            {
                //dd($length_chenger);
                $retrieveAllParents = ParentGuardian::orderBy($sort_by, $sort_type)->select('id','father_name','mother_name','mobile','email','status')->paginate($length_chenger);
            }
            else
            {
                return "error";
            }

//            dd('aa');
            foreach($retrieveAllParents as $key=>$singleParent)
            {
                $singleParent['unique_id'] = \App\Services\MyHelper::retrieveUniqueId('parent',$singleParent->id);
                //dd($singleParent);
                $parentStudents  =   \App\Services\MyHelper::getParentStudents($singleParent->id);

                $students = null;
//                dd('aa');
                foreach($parentStudents as $k=>$stud)
                {
                    $students[] = $stud->first_name . ' ' . $stud->last_name;
                }
                if ($students<>null) {
                    $singleParent['students'] = implode(', ', $students);
                }
                else{
                    $singleParent['students'] = "";
                }
//                dd('dd');
                //check login status start
                $checkLogin =   Login::where([
                    'user_type' =>  "parent",
                    'user_id'   =>  $singleParent->id
                ])->first();
                if ($checkLogin) {
                    $singleParent['status'] = $checkLogin->status;
                }
                else{
                    $singleParent['status'] = "N/A";
                }
//                dd('ff');
                //check login status end

            }

            $parent_data = null;
            $data = null;


            if($length_chenger == 'all')
            {
                if($query == "")
                {
                    $data = $this->paginate($retrieveAllParents, $length_chenger_count);
                }
                elseif($query != "")
                {
                    $searchData = $this->searchData($retrieveAllParents, $query);
                    $data = $this->paginate($searchData, $length_chenger_count);
                   // dd($data);
                }

            }
            elseif($length_chenger != 'all')
            {
                if($query == "")
                {
                    $data = $retrieveAllParents;
                }
                elseif($query != "")
                {
                    $searchData = $this->searchData($retrieveAllParents, $query);

                    $data = $this->paginate($searchData, $length_chenger);
                    //dd($data);
                }
            }
            //dd($data);
            //$data = $data;
            //dd('d');

            // if($query != "" || $length_chenger == 'all')
            // {
            //     if($query != "")
            //     {
            //         foreach ($retrieveAllParents as $key => $val) {
            //             if (stripos($val['unique_id'], $query) !== false) {
            //                 $parent_data[] = $val;
            //             }
            //             elseif (stripos($val['father_name'], $query) !== false) {
            //                 $parent_data[] = $val;
            //             }
            //             elseif (stripos($val['mother_name'], $query) !== false) {
            //                 $parent_data[] = $val;
            //             }
            //             elseif (stripos($val['mobile'], $query) !== false) {
            //                 $parent_data[] = $val;
            //             }
            //             elseif (stripos($val['email'], $query) !== false) {
            //                 $parent_data[] = $val;
            //             }
            //             elseif (stripos($val['students'], $query) !== false) {
            //                 $parent_data[] = $val;
            //             }
            //         }
            //     }
            //     if($length_chenger == 'all')
            //     {
            //         $data = $parent_data;
            //     }
            //     else
            //     {
            //         $data = $this->paginate($parent_data, $length_chenger);
            //     }

            // }
            // else
            // {
            //     $data = $retrieveAllParents;
            // }

      return view('parents.manage-parents-table', compact('data'))->render();
     }

    }

    public function paginate($items, $perPage, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    public function searchData($retrieveAllParents, $query)
    {
        //dd($retrieveAllParents);
        $parent_data    =   [];
        foreach ($retrieveAllParents as $key => $val) {
            if (stripos($val['unique_id'], $query) !== false) {
                $parent_data[] = $val;
            }
            elseif (stripos($val['father_name'], $query) !== false) {
                $parent_data[] = $val;
            }
            elseif (stripos($val['mother_name'], $query) !== false) {
                $parent_data[] = $val;
            }
            elseif (stripos($val['mobile'], $query) !== false) {
                $parent_data[] = $val;
            }
            elseif (stripos($val['email'], $query) !== false) {
                $parent_data[] = $val;
            }
            elseif (stripos($val['students'], $query) !== false) {
                $parent_data[] = $val;
            }
        }

        return $parent_data;
    }

    public function updateUserStatus(Request $request){
        //dd($request->all());
        $Login  =   Login::where(['user_id' => $request->value, 'user_type' => "student",])->first();
        if($request->type ==  "active"){
            $check = Login::where('unique_id', $Login->unique_id)->first();
        }
        else {
            $check = Login::where('unique_id', $request->unique_id)->first();
        }

        $FeesInvoiceUpcomingAmt = FinanceFee::join('finance_invoices as fi', 'fi.fees_id', 'finance_fees.id')
            ->where([
                'finance_fees.acc_session_id' => $request->sess_id,
                'fi.type_id' => $request->std_id,
                'fi.type' => "student",
                'fi.tot_paid_amount' => 0,
                'fi.deleted_at' => null,
                'finance_fees.deleted_at' => null,
            ])
            /*->whereDate('fi.invoice_date', '>', Carbon::now()->format('Y-m-d'))*/
            ->sum('fi.grand_total');
       // dd($FeesInvoiceUpcomingAmt);
        if ($FeesInvoiceUpcomingAmt == 0) {
            if ($check) {
                if ($check->status == "active") {
                    if ($request->exists('type')) {
                        $check->status = $request->type;
                    } else {
                        $check->status = "deactive";
                    }
                } else {
                    if ($request->exists('type')) {
                        $check->status = $request->type;
                    } else {
                        $check->status = "active";
                    }
                }
                $check->update();
                return response()->json([
                    'status' => "success",
                    'login_status' => $check->status
                ]);
            }
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'    =>  "Please delete the unpaid invoices",
            ]);
        }

    }

    public function searchParent(Request  $request){
        $searchKey  =   $request->unique_id;

        $user_type = Auth::user()->user_type;

        $login = Login::where([
            'unique_id' => $searchKey,
            'user_type' => 'parent'
        ])->first();
//dd($request->unique_id);
        $all_unique_ids =   [];
        $studentsArray = [];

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
                        $studentsArray[$key]['id'] = $par->id;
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
                        $studentsArray[$key]['id'] = $login->id;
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
                    $studentsArray[$key]['id'] = $par->id;
                    /* }*/
                }
            }

        } else {
            dd('other 2');
        }

        $retrieveAllParents = ParentGuardian::where(['id' => $login->user_id])
        ->orderBy('father_name', 'asc')->select('id','father_name','mother_name','mobile','email','status')->paginate(10);
//dd($retrieveAllParents);
        foreach($retrieveAllParents as $key=>$singleParent)
        {
            $singleParent['unique_id'] = \App\Services\MyHelper::retrieveUniqueId('parent',$singleParent->id);

            $students   =   AdmittedStudent::where([
                'parent_id'    =>  $singleParent->id
            ])->get();

          //  dd($students);
            $Parentstudent = null;

            foreach($students as $student){
                $singleStudent = \App\Services\MyHelper::getUserDetail('student', $student->id);
                $Parentstudent[] = $singleStudent;
                //dd($Parentstudent);
            }
            if ($Parentstudent<>null) {
                $singleParent['students'] = implode(', ', $Parentstudent);
            }
            else{
                $singleParent['students'] = null;
            }
            //check login status start
            $checkLogin =   Login::where([
                'user_type' =>  "parent",
                'user_id'   =>  $singleParent->id
            ])->first();
            $singleParent['status'] = $checkLogin->status;

        }
        $data = $retrieveAllParents;

        return view('parents.manage-parents_new',compact('data'));
    }

    public function searchParents(Request  $request){
        $searchKey  =   $request->search;

        $user_type = Auth::user()->user_type;

        $login = Login::where([
            'user_id' => Auth::user()->user_id,
            'user_type' => $user_type
        ])->first();

        $all_unique_ids =   [];
        $studentsArray = [];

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
        return response()->json($studentsArray);
    }

    public function saveNewParent(Request $request){
        //dd('aa');
        if(ParentGuardian::where(['mobile' => $request->mobile,'deleted_at' => null])->exists()){
            return redirect()->back()->with('error','Mobile number already in use for parent');
        }
        $teacher = DB::table('dynamic_fields')
            ->join('teacher_inserts','teacher_inserts.dynamic_field_id','dynamic_fields.id')
            ->where(['teacher_inserts.value' => $request->mobile])
            ->first();

        if($teacher != null)
        {
            $check = Teacher::where(['id' => $teacher->teacher_id,'deleted_at' => null])->exists();
            if($check)
            {
                return redirect()->back()->with('error','Mobile number already in use for teacher');
            }
        }

        $student = DB::table('dynamic_fields')
            ->join('student_inserts','student_inserts.dynamic_field_id','dynamic_fields.id')
            ->where(['student_inserts.value' => $request->mobile/*,'student_inserts.deleted_at' => null*/])
            ->first();

        if($student != null)
        {
            $check = AdmittedStudent::where(['id' => $student->student_id,'deleted_at' => null])->exists();
            if($check)
            {
                return redirect()->back()->with('error','Mobile number already in use for student');
            }
        }

        $staff = DB::table('dynamic_fields')
            ->join('dynamic_field_user_datas','dynamic_field_user_datas.dynamic_field_id','dynamic_fields.id')
            ->where(['dynamic_field_user_datas.value' => $request->mobile,'dynamic_field_user_datas.deleted_at' => null])
            ->first();

        if($staff)
        {
            $check = DynamicFieldUser::where(['id' => $staff->user_id,'deleted_at' => null])->exists();
            if($check) {
                return redirect()->back()->with('error','Mobile number already in use for staff');
            }
        }

        $pre = DB::table('dynamic_fields')
            ->join('pre_admission_value_datas','pre_admission_value_datas.dynamic_field_id','dynamic_fields.id')
            ->where(['pre_admission_value_datas.value' => $request->mobile,'pre_admission_value_datas.deleted_at' => null])
            ->exists();

        if($pre)
        {
            return redirect()->back()->with('error','Mobile number already in use for pre-admissions');
        }


            DB::beginTransaction();
            try {
                $addParent = new ParentGuardian;
                $addParent->father_name = $request->father_name;
                $addParent->mother_name = $request->mother_name;
                $addParent->mobile = $request->mobile;
                $addParent->email = $request->email;
                $addParent->father_image = $request->father_photo;
                $addParent->mother_image = $request->mother_photo;
                //  dd($addParent);

                $addParent->save();

                $findParent = ParentGuardian::findOrFail($addParent->id);
                $findParent->user_id = "parent_user_id" . $addParent->id;
                $findParent->update();

                $parent_dy_unique_id = MyHelper::uniqueIdForAll('parent');
                //dd($parent_dy_unique_id);
                $newLogin = new Login;
                $newLogin->username = $addParent->mobile;
                $newLogin->password = bcrypt($addParent->mobile);
                $newLogin->unique_id = $parent_dy_unique_id;
                $newLogin->user_type = "parent";
                $newLogin->user_id = $addParent->id;
                $newLogin->save();

                //parent role
                $newLogin->assignRole("parent");
                DB::commit();

                return redirect()->back()->with('success','Save Successfully');
            }
            catch (\Exception $e){
                DB::rollBack();
                return redirect()->back()->with('error',$e->getMessage());
            }

    }

}

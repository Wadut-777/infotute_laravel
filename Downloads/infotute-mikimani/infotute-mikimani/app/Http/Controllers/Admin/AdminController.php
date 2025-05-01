<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Finance\FeesController;
use App\Login;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Finance\FinanceInvoice;
use App\models\Library\BookCopy;
use App\models\Library\BookIssue;
use App\models\Teachers\Teacher;
use App\models\UserSwitch\UserGroup;
use App\models\UserSwitch\UserGroupMember;
use App\Services\Admin;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Active;

class AdminController extends Controller{

    public function __construct(Request $request){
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
        /*$requestDetail  =   (object)$request->all();
        //dd($requestDetail);
        $myDetail   =   Admin::adminDetails();
        //dd($myDetail,$requestDetail);
        if (($myDetail->ip==$requestDetail->ip)&&($myDetail->domain==$requestDetail->domain)&&($myDetail->token==$requestDetail->token)){
            //return true;

        }
        else{
            //dd('zz');
            return redirect()->route('connection-failed');
        }*/
    }

    /*public function connectionFailed(){
        return response()->json([
            'status'    =>  'error',
            'message'   =>  "Connection failed/ Invalid Credentials"
        ]);
    }*/

    public function index(Request $request){

        $students = DB::table('academic_student_sessions as ass')
            ->join('admitted_students as ads','ads.id','ass.student_id')
            ->where([
                'ass.session_id'  =>  $this->currentSessionId,
                'ads.deleted_at'  =>  null,
                'ass.deleted_at'  =>  null
            ])
            ->count();

        $teachers = Teacher::where('status','active')->count();

        $staffs = DynamicFieldUser::where(['user_type' => 'staff','status' => 'active'])->count();

        //library
        $library = BookCopy::count();
        $libraryIssue = BookCopy::where('book_copy_status','issued')->count();
        $libraryAvailable = BookCopy::where('book_copy_status','available')->count();
        $libraryPending = BookIssue::where(['bi_status' => 'issued','book_return_date' => null])
            ->where('book_issued_to','<',Carbon::now())
            ->count();
        //library



        //dd($students,$teachers,$staffs);
        $data   =   [
            'status'    =>  "success",
            'students'  =>  [
                'total'     =>  $students,
                'present'   =>  0,
                'absent'    =>  0,
            ],
            'teachers'  =>  [
                'total'     =>  $teachers,
                'present'   =>  0,
                'absent'    =>  0,
            ],
            'staffs'    =>  [
                'total'     =>  $staffs,
                'present'   =>  0,
                'absent'    =>  0,
            ],
            'library'   =>  [
                'total'         =>  $library,
                'issue'         =>  $libraryIssue,
                'available'     =>  $libraryAvailable,
                'pending'   =>  $libraryPending,
            ],
            /*'fees'      =>  [
                'grandInvoiceAmount'    =>  $grandInvoiceAmount,
                'grandInvoiceAmountReceived'    =>  $grandInvoiceAmountReceived,
                'grandInvoiceAmountUnpaid'  =>  $grandInvoiceAmount-$grandInvoiceAmountReceived,
            ]*/
        ];

        return response()->json($data);
        //dd($request->all());
        /*$check  =   $this->checkConnection($request);
        if ($check){
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'error',
                'message'   =>  "Connection failed/ Invalid Credentials"
            ]);
        }*/
        //dd($request->all());
        //check ip domain token

        //dd($myDetail);
    }

    public function finance(Request $request){
        //finance
        $grandInvoiceAmount         = 0;
        $grandInvoiceAmountReceived = 0;
        $allInvoices = FinanceInvoice::where([
            'status' => 'active',
        ])->get();
        foreach ($allInvoices as $singIn) {
            $invoice_tot = MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
            $invoice_tot_paid = MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));
            $grandInvoiceAmount += $invoice_tot;
            $grandInvoiceAmountReceived += $invoice_tot_paid;
        }
        //finance
        $data   =   [
            'status'    =>  "success",
            'fees'      =>  [
                'grandInvoiceAmount'    =>  $grandInvoiceAmount,
                'grandInvoiceAmountReceived'    =>  $grandInvoiceAmountReceived,
                'grandInvoiceAmountUnpaid'  =>  $grandInvoiceAmount-$grandInvoiceAmountReceived,
            ]
        ];
        return response()->json($data);
    }

    public function userActive(){
        $users = Active::users()->get();
        foreach ($users as $key=>$usr) {
            $login  =   Login::findOrFail($usr->user_id,['user_type','user_id']);
            $users[$key]->user_type =   $login->user_type;
        }
        $parents =   $users->where('user_type','parent')->count();
        $teachers =   $users->where('user_type','teacher')->count();
        $staffs =   $users->where('user_type','staff')->count();
    }

    public function userGroup(){
        $allGroups  =   UserGroup::all(['id','title','status']);
        foreach ($allGroups as $key=>$group){
            $users  =   [];
            $allLogin_ids  =    UserGroupMember::where('user_group_id',$group->id)->get();
            foreach ($allLogin_ids as $ids){
                try {


                    $login = Login::findOrFail($ids->login_id);
                    $user = [
                        'unique_id' => $login->unique_id,
                        'name' => MyHelper::getUserDetail($login->user_type, $login->user_id),
                        'type' => $login->user_type,
                    ];
                    $users[] = (object)$user;
                }
                catch (\Exception $e){

                }
            }
            $allGroups[$key]->users =   (object)$users;
        }
//        dd($allGroups);
      /*  return view('user-group.user-group',[
            'allGroups' =>  $allGroups
        ]);*/
        return view('user-group.user-group_new',[
            'allGroups' =>  $allGroups
        ]);
    }

    public function saveNewUserGroup(Request $request){
//        dd($request->all());
        $request->validate([
            'group_name'    =>  'required|unique:user_groups,title',
            'unique_ids'    =>  'required'
        ]);
        DB::beginTransaction();
        try {
            $arr_unique_ids = explode(',', $request->unique_ids);
//        dd($arr_unique_ids);
            $refine_unique_ids = [];
            foreach ($arr_unique_ids as $unique_id) {
                if (is_numeric($unique_id)) {
                    $check  =   Login::where('unique_id', $unique_id)->first();
                    if ($check) {
                        if (!UserGroupMember::where('login_id',$check->id)->exists()) {
//                            dd('if');
                            if (!in_array($unique_id, $refine_unique_ids)) {
//                                dd($unique_id);
                                $refine_unique_ids[] = $unique_id;
                            }
                        }
                        else{
                            return redirect()->back()->with('error',"Unique id $unique_id mapped to other group");
                        }
                    } else {
                        return redirect()->back()->with('error',"Invalid unique id $unique_id");
                    }
                }
            }
//            dd($refine_unique_ids);
            if (count($refine_unique_ids)>1) {
                $newGroup = new UserGroup();
                $newGroup->title = $request->group_name;
                $newGroup->save();
                foreach ($refine_unique_ids as $unqid) {
                    $check = Login::where('unique_id', $unqid)->first();
                    if ($check) {
                        if (!UserGroupMember::where('login_id', $check->id)->exists()) {
                            $newGroupMember = new UserGroupMember();
                            $newGroupMember->user_group_id = $newGroup->id;
                            $newGroupMember->login_id = $check->id;
                            $newGroupMember->save();
                        } else {
                            DB::rollBack();
                            return redirect()->back()->with('error', "Unique id $unqid mapped to other group");
                        }
                    }
                }
                DB::commit();
                return redirect()->back()->with('success', "Group Successful");
            }
            DB::rollBack();
            return redirect()->back()->with('error',"Empty Unique ids");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function deleteUserGroup(Request $request){
        $group_id   =   Hashids::decode($request->group_id)[0];
        UserGroup::destroy($group_id);
        return response()->json([
            'status'    =>  "success"
        ]);
    }
}

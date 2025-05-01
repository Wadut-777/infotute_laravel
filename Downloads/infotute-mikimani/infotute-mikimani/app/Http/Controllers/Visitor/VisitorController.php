<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Requests\Visitor\EnquiryStoreRequest;
use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\GroupType;
use App\models\Visitor\Enquiry;
use App\models\Visitor\Postal;
use App\models\Visitor\Visitor;
use App\Notifications\ReceptionNotification;
use App\Repositories\Repository;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;

class VisitorController extends Controller{

    public function __construct(Enquiry $enquiry){
        $this->model = new Repository($enquiry);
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
            return $next($request);
        });
    }

    public function enquiryDetail(Request $request){
        $enquiryId     = Hashids::decode($request->enquiryId)[0];
        $enquiryDetail = $this->model->show($enquiryId);
        //dd($enquiryDetail);
        return response()->json([
            'status'         =>  'success',
            'enquiryDetail'  =>  $enquiryDetail,
        ]);
    }

    public function saveEnquiry(EnquiryStoreRequest $request){
        $request->request->set('date',Carbon::parse($request->date)->format('Y-m-d'));
        //dd($request->all());
        $request->validated();
        DB::beginTransaction();
        try{
            $this->model->create($request->only($this->model->getModel()->fillable));
            DB::commit();
            return redirect()->back()->with('success','Enquiry save successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Enquiry save unsuccessful');
        }
    }

    public function manageEnquiry(){
        $allEnquiries = $this->model->all();
    /*    return view('visitor.enquiry',[
            'allEnquiries'  =>  $allEnquiries,
        ]);  */
        return view('visitor.enquiry_new',[
            'allEnquiries'  =>  $allEnquiries,
        ]);
    }

    public function postalDetail(Request $request){
        $postal_id = Hashids::decode($request->postalId)[0];
        $retrievePostal = Postal::findOrFail($postal_id,[
            'postal_to','postal_from','reference_no','postal_date','postal_type','postal_description','meet_type','meet_type_id'
        ]);
        if ($retrievePostal){
            $user_name  =   MyHelper::getUserDetail($retrievePostal->meet_type,$retrievePostal->meet_type_id).'('.$retrievePostal->meet_type.')';
            unset($retrievePostal['meet_type']);
            unset($retrievePostal['meet_type_id']);
            return response()->json([
                'status'           =>   'success',
                'retrievePostal'   =>   $retrievePostal,
                'user_name'        =>   $user_name,
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function myPostal(Request $request,$type_id,$type){
        $receivePostal = Postal::where([
            'postal_type'   =>  "receive",
            'meet_type'     =>  $type,
            'meet_type_id'  =>  $type_id,
        ])->get();
        $dispatchPostal = Postal::where([
            'postal_type'   =>  "dispatch",
            'meet_type'     =>  $type,
            'meet_type_id'  =>  $type_id,
        ])->get();

      /*  return view('visitor.postal',[
            "receivePostal"         =>  $receivePostal,
            "dispatchPostal"        =>  $dispatchPostal,
        ]); */
        return view('visitor.postal_new',[
            "receivePostal"         =>  $receivePostal,
            "dispatchPostal"        =>  $dispatchPostal,
        ]);
    }

    public function postalSave(Request $request){
        //dd($request->all());
        $userType   =   $request->visitorUserMeetType;
        $request->validate([
            'postal_to'            =>  'required|regex:"^[a-zA-Z ]*$"',
            'postal_from'          =>  'required|regex:"^[a-zA-Z ]*$"',
            'reference_no'         =>  'required|regex:"^[a-zA-Z0-9 ]*$"',
            'postal_date'          =>  'required|date',
            'postal_type'          =>  'required|alpha',
            'visitorUserMeetType'  =>  'required|alpha',
            $userType              =>  'required',
            'postel_description'   =>  'required|regex:"^[a-zA-Z0-9 ]*$"',
        ]);
        DB::beginTransaction();
        try{
            $newPostal = new Postal;
            $newPostal->postal_to           =   $request->postal_to;
            $newPostal->postal_from         =   $request->postal_from;
            $newPostal->reference_no        =   $request->reference_no;
            $newPostal->postal_date         =   Carbon::parse($request->postal_date)->format('Y-m-d');
            $newPostal->postal_type         =   $request->postal_type;
            $newPostal->postal_description  =   $request->postel_description;
            $newPostal->meet_type           =   $request->visitorUserMeetType;
            $newPostal->meet_type_id        =   $request->$userType;
            $newPostal->save();

            $login = Login::where([
                'user_type' =>  $request->visitorUserMeetType,
                'user_id'   =>  $request->$userType,
            ])->first();

            $user_email =   MyHelper::getUserContactDetail($request->visitorUserMeetType,$request->$userType,'email');

            if ($newPostal->postal_type=="dispatch"){
                $notification_type     =  "Postal";
                $notification_subject  =  "Postal Dispatch";
                $notification_message  =  "New postal has been dispatch to : ".$request->postal_to;
            }
            elseif ($newPostal->postal_type=="receive"){
                $notification_type     =  "Postal";
                $notification_subject  =  "Postal Receive";
                $notification_message  =  "New postal has been received from : ".$request->postal_from;
            }
            else{
                //
            }

            $login->notify(new ReceptionNotification(['database'],$notification_type,$notification_message,$notification_subject));

            Notification::route('mail', $user_email)
                ->notify(new ReceptionNotification(['mail'],$notification_type,$notification_message,$notification_subject));

            DB::commit();
            return redirect()->back()->with('success','Postal saved successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Postal saved unsuccessful');
        }
    }

    public function managePostal(){
        $allStudents    =   MyHelper::allUsers('students',$this->currentSessionId,null,null);
        $allTeachers    =   MyHelper::allUsers('teachers',null,null,null);
        $allStaffs      =   MyHelper::allUsers('staffs',null,null,null);
        /*//student start
        $applications = DB::table('admitted_students as as')
            ->join('sections', 'sections.id', 'as.section_id')
            ->join('classes', 'classes.id', 'sections.classid')
            ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName')
            ->get();hostel-room-type

        $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_first_name')
            ->select('df.id')
            ->first();

        $studentFirstName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentFirstNameDFid->id)
            ->select('si.student_id','si.value')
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
            ->select('si.student_id','si.value')
            ->get();
        //student end

        //teacher start
        $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
        $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_first_name')
            ->select('df.id')
            ->first();
        $teachersFirstName      =   DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherFirstNameDFid->id)
            ->select('ti.teacher_ID','ti.value')
            ->get();
        $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_last_name')
            ->select('df.id')
            ->first();
        $teachersLastName       =   DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherLastNameDFid->id)
            ->select('ti.teacher_ID','ti.value')
            ->get();
        //teacher end

        //staff start

        $staffGroupTypeID =   GroupType::where('group_type','staff')->first();
        $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$staffGroupTypeID->id)
            ->where('df.field_id','staff_first_name')
            ->select('df.id')
            ->first();
        $staffFirstName      =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','dfud.user_id')
            ->where('dynamic_field_id',$staffFirstNameDFid->id)
            ->select('dfud.user_id','dfud.value')
            ->get();
        $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$staffGroupTypeID->id)
            ->where('df.field_id','staff_last_name')
            ->select('df.id')
            ->first();
        $staffLastName       =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','dfud.user_id')
            ->where('dynamic_field_id',$staffLastNameDFid->id)
            ->select('dfud.user_id','dfud.value')
            ->get();
        //staff end*/

        $receivePostal = Postal::where([
            'postal_type'   =>  "receive"
        ])->get();
        $dispatchPostal = Postal::where([
            'postal_type'   =>  "dispatch"
        ])->get();

       // return view('visitor.postal',[
            /*'studentFirstName'      =>  $studentFirstName,
            'studentLastName'       =>  $studentLastName,
            'applications'          =>  $applications,
            'teachersFirstName'     =>  $teachersFirstName,
            'teachersLastName'      =>  $teachersLastName,
            'staffFirstName'        =>  $staffFirstName,
            'staffLastName'         =>  $staffLastName,*/
          /*  "receivePostal"         =>  $receivePostal,
            "dispatchPostal"        =>  $dispatchPostal,
            'allStudents'           =>  $allStudents['details'],
            'allTeachers'           =>  $allTeachers,
            'allStaffs'             =>  $allStaffs,
        ]); */
        return view('visitor.postal_new',[
            /*'studentFirstName'      =>  $studentFirstName,
            'studentLastName'       =>  $studentLastName,
            'applications'          =>  $applications,
            'teachersFirstName'     =>  $teachersFirstName,
            'teachersLastName'      =>  $teachersLastName,
            'staffFirstName'        =>  $staffFirstName,
            'staffLastName'         =>  $staffLastName,*/
            "receivePostal"         =>  $receivePostal,
            "dispatchPostal"        =>  $dispatchPostal,
            'allStudents'           =>  $allStudents['details'],
            'allTeachers'           =>  $allTeachers,
            'allStaffs'             =>  $allStaffs,
        ]);
    }

    public function approveVisitor(Request $request){
        try {
            $visitor = Visitor::findOrFail($request->visitorId);
            $visitor->status    =   "approved";
            $visitor->update();
            return response()->json([
                'status'  =>  'success'
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function notify(Request $request){
        try {
            $login = Login::findOrFail(2);
            $login->notify(new ReceptionNotification(['database']));

            Notification::route('mail', 'abinash.talukdar@siqes.net')
                        ->notify(new ReceptionNotification(['mail']));

            return response()->json([
                  'status'  =>  'success'
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'    =>  'fail'
            ]);
        }

    }

    public function deleteVisitor(Request $request){
        //print_r($request->all());
        if (Visitor::findOrFail($request->visitorId)->delete()){
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function visitorDetail(Request $request){
        //print_r($request->all());
        $retrieveVisitor    =   Visitor::findOrFail($request->visitorId);
        if ($retrieveVisitor){
            return response()->json([
                'status'           => 'success',
                'retrieveVisitor'  => $retrieveVisitor,
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail'
            ]);
        }
    }

    public function visitorCheckOut($id){
        //dd($id);
        $checkVisitor   =   Visitor::findOrFail($id);
        if ($checkVisitor){
            $checkVisitor->check_out    =   Carbon::now();
            $checkVisitor->update();
            return redirect()->back()->with('success','Visitor Check Out Successfull');
        }
        else{
            return redirect()->back()->with('error','Visitor Not found');
        }
    }

    public function saveNewVisitor(Request $request){
        //dd($request->all());
        $userType   =   $request->visitorUserMeetType;

        $request->validate([
                'visitorName'           =>  'required|alpha',
                'visitorEmail'          =>  'required|email',
                'visitorPhone'          =>  'required|numeric',
                'visitorComingFrom'     =>  'required|alpha_num',
                'visitorUserMeetType'   =>  'required',
                $userType               =>  'required',
                'visitorRepresenting'   =>  'required',

        ]);
        DB::beginTransaction();
        try{
            $saveNewVisitor =   new Visitor;
            $saveNewVisitor->visitor_number =   "vis".rand(1000,10000);
            $saveNewVisitor->name           =   $request->visitorName;
            $saveNewVisitor->email          =   $request->visitorEmail;
            $saveNewVisitor->phone          =   $request->visitorPhone;
            $saveNewVisitor->coming_from    =   $request->visitorComingFrom;
            $saveNewVisitor->meet_type      =   $request->visitorUserMeetType;
            $saveNewVisitor->meet_type_id   =   $request->$userType;
            $saveNewVisitor->representing   =   $request->visitorRepresenting;
            $saveNewVisitor->check_in       =   Carbon::now();
            //$saveNewVisitor->check_out      =$request->;
            //dd($request->visitorUserMeetType,$request->$userType);
            $saveNewVisitor->save();

            $login = Login::where([
                'user_type' =>  $request->visitorUserMeetType,
                'user_id'   =>  $request->$userType,
            ])->first();

            $user_email =   MyHelper::getUserContactDetail($request->visitorUserMeetType,$request->$userType,'email');

            $notification_type     =  "Visitor";
            $notification_subject  =  "Visitor";
            $notification_message  =  $request->visitorName." from ".$request->visitorComingFrom." came to meet";

            $login->notify(new ReceptionNotification(['database'],$notification_type,$notification_message,$notification_subject));

            Notification::route('mail', $user_email)
                        ->notify(new ReceptionNotification(['mail'],$notification_type,$notification_message,$notification_subject));
            DB::commit();
            return redirect()->back()->with('success','Visitor Successfully Created.');
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return redirect()->back()->with('error','Error in Creating Visitor');
        }

    }

    public function myVisitor(Request $request,$type_id,$type){
        if ($type=="student"){
            /*$applications = DB::table('admitted_students as as')
                ->join('sections', 'sections.id', 'as.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName')
                ->where('as.id','=',$type_id)
                ->get();*/

            /*$studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->select('si.student_id','si.value')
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
                ->select('si.student_id','si.value')
                ->get();*/
            //student end
        }
        else if($type=="teacher"){
            //teacher start
            /*$teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();
            $teachersFirstName      =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherFirstNameDFid->id)
                ->select('ti.teacher_ID','ti.value')
                ->get();
            $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();
            $teachersLastName       =   DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherLastNameDFid->id)
                ->select('ti.teacher_ID','ti.value')
                ->get();*/
            //teacher end
        }
        else if($type=="staff"){

        }
        else{

        }
        $allActiveVisitors    =   Visitor::where([
            'check_out'     =>  null,
            'meet_type'     =>  $type,
            'meet_type_id'  =>  $type_id,
        ])->orderBy('check_in','desc')->paginate(5);

        $allCheckOutVisitors    =   Visitor::where([
            'status'        =>  'approved',
            'meet_type'     =>  $type,
            'meet_type_id'  =>  $type_id,
        ])->where('check_out','<>',null)->get();

     /*   return view('visitor.manage-visitor',[
            'allActiveVisitors'     =>  $allActiveVisitors,
            'allCheckOutVisitors'   =>  $allCheckOutVisitors, */
            /*'studentFirstName'      =>  $studentFirstName,
            'studentLastName'       =>  $studentLastName,
            'applications'          =>  $applications,
            'teachersFirstName'     =>  $teachersFirstName,
            'teachersLastName'      =>  $teachersLastName,*/
      //  ]);
        return view('visitor.manage-visitor_new',[
            'allActiveVisitors'     =>  $allActiveVisitors,
            'allCheckOutVisitors'   =>  $allCheckOutVisitors,
            /*'studentFirstName'      =>  $studentFirstName,
            'studentLastName'       =>  $studentLastName,
            'applications'          =>  $applications,
            'teachersFirstName'     =>  $teachersFirstName,
            'teachersLastName'      =>  $teachersLastName,*/
        ]);
    }

    public function manageVisitor(Request $request){
        $allStudents    =   MyHelper::allUsers('students',$this->currentSessionId,null,null);
        $allTeachers    =   MyHelper::allUsers('teachers',null,null,null);
        $allStaffs      =   MyHelper::allUsers('staffs',null,null,null);

        /*//student start
        $applications = DB::table('admitted_students as as')
            ->join('sections', 'sections.id', 'as.section_id')
            ->join('classes', 'classes.id', 'sections.classid')
            ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName')
            ->get();

        $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.field_id','student_first_name')
            ->select('df.id')
            ->first();

        $studentFirstName=DB::table('admitted_students as ads')
            ->join('student_inserts as si','ads.id','si.student_id')
            ->where('dynamic_field_id',$studentFirstNameDFid->id)
            ->select('si.student_id','si.value')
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
            ->select('si.student_id','si.value')
            ->get();
        //student end

        //teacher start
        $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();
        $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_first_name')
            ->select('df.id')
            ->first();
        $teachersFirstName      =   DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherFirstNameDFid->id)
            ->select('ti.teacher_ID','ti.value')
            ->get();
        $teacherLastNameDFid    =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_last_name')
            ->select('df.id')
            ->first();
        $teachersLastName       =   DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherLastNameDFid->id)
            ->select('ti.teacher_ID','ti.value')
            ->get();
        //teacher end

        //staff start

        $staffGroupTypeID =   GroupType::where('group_type','staff')->first();
        $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$staffGroupTypeID->id)
            ->where('df.field_id','staff_first_name')
            ->select('df.id')
            ->first();
        $staffFirstName      =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','dfud.user_id')
            ->where('dynamic_field_id',$staffFirstNameDFid->id)
            ->select('dfud.user_id','dfud.value')
            ->get();
        $staffLastNameDFid    =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$staffGroupTypeID->id)
            ->where('df.field_id','staff_last_name')
            ->select('df.id')
            ->first();
        $staffLastName       =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','dfud.user_id')
            ->where('dynamic_field_id',$staffLastNameDFid->id)
            ->select('dfud.user_id','dfud.value')
            ->get();

        //staff end*/


        $allActiveVisitors    =   Visitor::where([
                 'check_out'  =>  null
        ])->orderBy('check_in','desc')->get();
        //dd($allActiveVisitors);

        $allCheckOutVisitors    =   Visitor::where([
                    'status'    =>  'approved',
        ])->where('check_out','<>',null)->get();
        //dd($teachersLastName);

        /* return view('visitor.manage-visitor',[
                    'allActiveVisitors'     =>  $allActiveVisitors,
                    'allCheckOutVisitors'   =>  $allCheckOutVisitors,
                    'allStudents'           =>  $allStudents['details'],
                    'allTeachers'           =>  $allTeachers,
                    'allStaffs'             =>  $allStaffs, */
                    /*'studentFirstName'      =>  $studentFirstName,
                    'studentLastName'       =>  $studentLastName,
                    'applications'          =>  $applications,
                    'teachersFirstName'     =>  $teachersFirstName,
                    'teachersLastName'      =>  $teachersLastName,
                    'staffFirstName'        =>  $staffFirstName,
                    'staffLastName'         =>  $staffLastName,*/
       // ]);
        return view('visitor.manage-visitor_new',[
            'allActiveVisitors'     =>  $allActiveVisitors,
            'allCheckOutVisitors'   =>  $allCheckOutVisitors,
            'allStudents'           =>  $allStudents['details'],
            'allTeachers'           =>  $allTeachers,
            'allStaffs'             =>  $allStaffs,
            /*'studentFirstName'      =>  $studentFirstName,
            'studentLastName'       =>  $studentLastName,
            'applications'          =>  $applications,
            'teachersFirstName'     =>  $teachersFirstName,
            'teachersLastName'      =>  $teachersLastName,
            'staffFirstName'        =>  $staffFirstName,
            'staffLastName'         =>  $staffLastName,*/
        ]);
    }

}

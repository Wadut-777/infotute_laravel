<?php

namespace App\Http\Controllers\Leave;

use App\Login;
use App\models\Attendance\AttendanceStatus;
use App\models\Attendance\StaffAttendance;
use App\models\Attendance\StudentAttendance;
use App\models\Attendance\TeacherAttendance;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\GroupType;
use App\models\Hrms\Leave;
use App\models\Hrms\LeaveManagement;
use App\models\Hrms\LeaveRequest;
use App\models\Settings\Holiday;
use App\models\Students\StudentLeaveRequest;
use App\models\Teachers\Teacher;
use App\Repositories\Repository;
use App\Services\MyHelper;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use \Illuminate\Support\Facades\Validator;

class LeaveController extends Controller{

    public function __construct(Leave $leave){
        $this->model = new Repository($leave);
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            return $next($request);
        });
    }

    public function assignLeave(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try{
            $allTeachers  =  Teacher::where('status','=','active')->get(['id']);
            $allStaff     =  DynamicFieldUser::where([
                ['user_type','=','staff'],
                ['status',   '=','active']
            ])->get(['id']);
            $from  =  Carbon::parse($request->from)->format('Y-m-d');
            $till  =  Carbon::parse($request->till)->format('Y-m-d');

            foreach ($allTeachers as $single){
                if (!LeaveManagement::where([
                    ['user_type','=',"teacher"],
                    ['user_id',  '=',$single->id],
                    ['leave_type_id','=',$request->id],
                    ['valid_from','=',$from],
                    ['valid_till','=',$till]
                ])->exists()) {
                    $saveLeaveManagement = new LeaveManagement;
                    $saveLeaveManagement->user_type      = "teacher";
                    $saveLeaveManagement->user_id        = $single->id;
                    $saveLeaveManagement->leave_type_id  = $request->id;
                    $saveLeaveManagement->leave_assigned = $request->leave_teacher;
                    $saveLeaveManagement->valid_from     = $from;
                    $saveLeaveManagement->valid_till     = $till;
                    $saveLeaveManagement->save();
                }
            }

            foreach ($allStaff as $single){
                if (!LeaveManagement::where([
                    ['user_type','=',"staff"],
                    ['user_id',  '=',$single->id],
                    ['leave_type_id','=',$request->id],
                    ['valid_from','=',$from],
                    ['valid_till','=',$till]
                ])->exists()) {
                    $saveLeaveManagement = new LeaveManagement;
                    $saveLeaveManagement->user_type      = "staff";
                    $saveLeaveManagement->user_id        = $single->id;
                    $saveLeaveManagement->leave_type_id  = $request->id;
                    $saveLeaveManagement->leave_assigned = $request->leave_staff;
                    $saveLeaveManagement->valid_from     = $from;
                    $saveLeaveManagement->valid_till     = $till;
                    $saveLeaveManagement->save();
                }
            }
            DB::commit();
            return response()->json(['success'=>"Leave Apply Successful"]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json(['error'=>"Something went wrong"]);

        }
        //dd($allTeachers,$allStaff);


    }

    public function saveNewRequest(Request $request){
        //dd($request->all());
        $request->validate([
            'date_from' =>  'required|date',
            'date_till' =>  'required|date|after_or_equal:date_from',
            'reason'    =>  'required',
            'leaveId'   =>  'required',
        ]);

        $user_type  =  Auth::user()->user_type;
        $user_id    =  Auth::user()->user_id;
        $leaveDetail =  DB::table('leave_managements as lm')
            ->join('leaves as l','l.id','=','lm.leave_type_id')
            ->where([
                ['user_type','=',$user_type],
                ['user_id'  ,'=',$user_id],
                ['lm.id'    ,'=',$request->leaveId],
            ])
            ->select(['lm.id','l.leave_name','l.leave_short_name','l.leave_carry_over','lm.leave_assigned','lm.valid_from','lm.valid_till'])
            ->first();

        if ($leaveDetail->leave_carry_over==0){
            $first   = (Carbon::parse($request->date_from))->between(Carbon::parse($leaveDetail->valid_from),Carbon::parse($leaveDetail->valid_till));
            $second  = (Carbon::parse($request->date_till))->between(Carbon::parse($leaveDetail->valid_from),Carbon::parse($leaveDetail->valid_till));

            if (!$first||!$second){
                return redirect()->back()->with('error',"From and Till date should lie between $leaveDetail->valid_from and $leaveDetail->valid_till");
            }
        }

        //dd($first,$second);

        $available = ($leaveDetail->leave_assigned) - MyHelper::getAvailableLeave($request->leaveId);

        $cou = (Carbon::parse($request->date_from))->diffInDays(Carbon::parse($request->date_till));
        $cou++;

        if ($cou>$available){
            return redirect()->back()->with('error',"Cant apply leave(s) more than available days.");
        }
        DB::beginTransaction();
        try{
            $saveLeaveRequest  =  new LeaveRequest;
            $saveLeaveRequest->l_m_id     =  $request->leaveId;
            $saveLeaveRequest->date_from  =  Carbon::parse($request->date_from)->format('Y-m-d');
            $saveLeaveRequest->date_till  =  Carbon::parse($request->date_till)->format('Y-m-d');
            if ($request->halfday){
                $saveLeaveRequest->halfday  =   1;
            }
            $saveLeaveRequest->reason     =  $request->reason;
            $saveLeaveRequest->save();

            DB::commit();
            return redirect()->back()->with('success','Leave Applied Successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error' , "Something went wrong");
        }
    }

    public function myLeave($id,$type){
        $user_type  =  $type;
        $user_id    =  $id;


        $leaveDetail =  DB::table('leave_managements as lm')
            ->join('leaves as l','l.id','=','lm.leave_type_id')
            ->where([
                ['user_type','=',$user_type],
                ['user_id'  ,'=',$user_id]
            ])
            ->select(['lm.id','l.leave_name','l.leave_short_name','l.leave_carry_over','lm.leave_assigned','lm.valid_from','lm.valid_till'])
            ->get();
        //dd($leaveDetail);

        if ($user_type==="teacher"){
            /*return view('teachers.teacher-leave',[
                'tid'          =>  $id,
                'leaveDetail'  =>  $leaveDetail,
            ]);*/
            $teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");
            return view('teachers.teacher-leave_new',[
                'tid'          =>  $id,
                'leaveDetail'  =>  $leaveDetail,
                'teacherDetails'  =>  $teacherDetails,
            ]);
        }
        elseif ($user_type==="staff"){
            /*return view('staff.staff-leave',[
                'stid'         =>  $id,
                'leaveDetail'  =>  $leaveDetail,
            ]);*/
            $staffDetails   =   MyHelper::singleUserDetail($id,"staff");
            return view('staff.staff-leave_new',[
                'stid'         =>  $id,
                'leaveDetail'  =>  $leaveDetail,
                'staffDetails'  =>  $staffDetails,
            ]);
        }
        else{

        }
    }

    public function updateStatus(Request $request){
     //   dd($request->all());
        DB::beginTransaction();
        try{
            $check = LeaveRequest::findOrFail($request->leaveRequestId);
            if ($check){
                $check->status  =  $request->leaveRequestStatus;

                if ($request->leaveRequestStatus=="approved"){
                    $check->approved_date   =   Carbon::now();
                    $check->approved_by   =   Auth::id();
                }
                elseif ($request->leaveRequestStatus=="rejected"){
                    $check->rejected_date   =   Carbon::now();
                    $check->rejected_by   =   Auth::id();
                }
                $check->update();
                if($check->status == "approved"){
                    $LeaveManagement = LeaveManagement::where(['id' => $check->l_m_id])->first();
                    $Leave = Leave::where(['id' => $LeaveManagement->leave_type_id])->first();
                    $AttendanceStatusStaff = AttendanceStatus::where(['status_code' => $Leave->leave_short_name, 'type' => "staff"])->first();
                    $AttendanceStatusTeacher = AttendanceStatus::where(['status_code' => $Leave->leave_short_name, 'type' => "teacher"])->first();

                    $start = new DateTime(Carbon::parse($check->date_from));
                    $end = new DateTime(Carbon::parse($check->date_till)->addDay(1));
                    $dateAbiIterate = Carbon::parse($check->date_from);
                    $days = $start->diff($end, true)->days;
                    $dayDate = [];
                    for ($i = 0; $i < $days; $i++) {
                        $dayDate[] =  $dateAbiIterate->format('Y-m-d');
                        $dateAbiIterate->addDay('1');
                    }

                    foreach ($dayDate as $item){
                        if($LeaveManagement->user_type == "staff"){
                            $StaffAttendance = StaffAttendance::where([
                                'staff_id' => $LeaveManagement->user_id,
                                'attendance_date' => $item,
                                /*'acc_session_id' => $this->currentSessionId,*/
                            ])->first();
                            if($StaffAttendance){
                                $StaffAttendance->attendance_status_id = $AttendanceStatusStaff->id ;
                                $StaffAttendance->update() ;
                            }
                            else{
                                $insertStaffAttendance = new StaffAttendance;
                                $insertStaffAttendance->attendance_date       =   Carbon::parse($item)->format('Y-m-d');
                                $insertStaffAttendance->staff_id              =   $LeaveManagement->user_id;
                                $insertStaffAttendance->attendance_status_id  =   $AttendanceStatusStaff->id;
                                $insertStaffAttendance->acc_session_id        =   $this->currentSessionId;
                                $insertStaffAttendance->subject_id            =   null;
                                $insertStaffAttendance->session_id            =   null;
                                $insertStaffAttendance->mark_thr    =   "web";
                                $insertStaffAttendance->save();
                            }
                        }
                        elseif ($LeaveManagement->user_type == "teacher"){
                            $TeacherAttendance = TeacherAttendance::where([
                                'teacher_id' => $LeaveManagement->user_id,
                                'attendance_date' => $item,
                                /*'acc_session_id' => $this->currentSessionId,*/
                            ])->first();
                            if($TeacherAttendance){
                                $TeacherAttendance->attendance_status_id = $AttendanceStatusTeacher->id ;
                                $TeacherAttendance->update() ;
                            }
                            else{
                                $insertTeacherAttendance = new TeacherAttendance;
                                $insertTeacherAttendance->attendance_date       =   Carbon::parse($item)->format('Y-m-d');
                                $insertTeacherAttendance->teacher_id            =   $LeaveManagement->user_id;
                                $insertTeacherAttendance->attendance_status_id  =   $AttendanceStatusTeacher->id;
                                $insertTeacherAttendance->acc_session_id        =   $this->currentSessionId;
                                $insertTeacherAttendance->subject_id            =   null;
                                $insertTeacherAttendance->session_id            =   null;
                                $insertTeacherAttendance->mark_thr              =   "web";
                                $insertTeacherAttendance->save();
                            }
                        }
                    }
                }

                DB::commit();

                return response()->json([
                    'status' => "success",
                    'message'   =>  "Leave $request->leaveRequestStatus"
                ]);
            }
            return response()->json([
                'status' => "error",
                'message' => "error"
            ]);
        }
        catch(\Exception $e){
            DB::rollback();
            return response()->json([
                'status' => "error",
                'message' => $e->getMessage()
            ]);
        }
    }

    public function updateStatusStudent(Request $request){
//        dd($request->all());
        DB::beginTransaction();
        try{
            $check = StudentLeaveRequest::findOrFail($request->leaveRequestId);
            if ($check){
                $check->status  =  $request->leaveRequestStatus;

                if ($request->leaveRequestStatus=="approved"){
                    $check->approved_date   =   Carbon::now();
                    $check->approved_by   =   Auth::id();
                }
                elseif ($request->leaveRequestStatus=="rejected"){
                    $check->rejected_date   =   Carbon::now();
                    $check->rejected_by   =   Auth::id();
                }
                $check->update();

                if($check->status == "approved"){
                    $Login = Login::where(['id' => $check->login_id])->first();
                    $AttendanceStatusStudent = AttendanceStatus::where(['status_name' => 'Sick Leave', 'type' => "student"])->first();

                    $start = new DateTime(Carbon::parse($check->date_from));
                    $end = new DateTime(Carbon::parse($check->date_till)->addDay(1));
                    $dateAbiIterate = Carbon::parse($check->date_from);
                    $days = $start->diff($end, true)->days;
                    $dayDate = [];
                    for ($i = 0; $i < $days; $i++) {
                        $dayDate[] =  $dateAbiIterate->format('Y-m-d');
                        $dateAbiIterate->addDay('1');
                    }

                    foreach ($dayDate as $item){
                        $StudentAttendance = StudentAttendance::where([
                            'student_id' => $Login->user_id,
                            'attendance_date' => $item,
                            /*'acc_session_id' => $this->currentSessionId,*/
                        ])->first();
                        if($StudentAttendance){
                            $StudentAttendance->attendance_status_id = $AttendanceStatusStudent->id ;
                            $StudentAttendance->update() ;
                        }
                        else{
                            $insertStudentAttendance = new StudentAttendance;
                            $insertStudentAttendance->attendance_date       =   Carbon::parse($item)->format('Y-m-d');
                            $insertStudentAttendance->student_id            =   $Login->user_id;
                            /*$insertStudentAttendance->teacher_id            =   $check->approved_by;*/
                            $insertStudentAttendance->attendance_status_id  =   $AttendanceStatusStudent->id;
                            $insertStudentAttendance->acc_session_id        =   $this->currentSessionId;
                            $insertStudentAttendance->subject_id            =   null;
                            $insertStudentAttendance->session_id            =   null;
                            $insertStudentAttendance->mark_thr              =   "web";
                            $insertStudentAttendance->save();
                        }
                    }
                }

                DB::commit();

                return response()->json([
                    'status' => "success",
                    'message'   =>  "Leave $request->leaveRequestStatus"
                ]);
            }
            return response()->json([
                'status' => "error",
                'message' => "error"
            ]);
        }
        catch(\Exception $e){
            DB::rollback();
            return response()->json([
                'status' => "error",
                'message' => $e->getMessage()
            ]);
        }
    }

    public function searchLeaveRequest(Request $request){
        //dd($request->all());
        $from  =  Carbon::parse($request->from)->format('Y-m-d');
        $to    =  Carbon::parse($request->to)->addDay(1)->format('Y-m-d');
        //dd($from,$to);
        if (($request->teacher=="true")&&($request->staff=="true")) {
            //dd("TT");
            $leaveRequest = DB::table('leave_managements as lm')
                ->join('leave_requests as lr', 'lm.id', '=', 'lr.l_m_id')
                ->whereIn('lm.user_type',['teacher','staff'])
                ->whereBetween('lr.created_at', [$from, $to])
                ->select('lr.id', 'lr.date_from', 'lr.date_till', 'lr.status', 'lm.user_type', 'lm.user_id','lr.reason','lr.created_at')
                ->orderBy('created_at',"ASC")
                ->get();
        }
        elseif (($request->teacher=="true")&&($request->staff=="false")){
            //dd("TF");
            $leaveRequest = DB::table('leave_managements as lm')
                ->join('leave_requests as lr', 'lm.id', '=', 'lr.l_m_id')
                ->where('lm.user_type','=',"teacher")
                ->whereBetween('lr.created_at', [$from, $to])
                ->select('lr.id', 'lr.date_from', 'lr.date_till', 'lr.status', 'lm.user_type', 'lm.user_id','lr.reason','lr.created_at')
                ->orderBy('created_at',"ASC")
                ->get();
        }
        elseif (($request->teacher=="false")&&($request->staff=="true")){
            //dd("FT");
            $leaveRequest = DB::table('leave_managements as lm')
                ->join('leave_requests as lr', 'lm.id', '=', 'lr.l_m_id')
                ->where('lm.user_type','=',"staff")
                ->whereBetween('lr.created_at', [$from, $to])
                ->select('lr.id', 'lr.date_from', 'lr.date_till', 'lr.status', 'lm.user_type', 'lm.user_id','lr.reason','lr.created_at')
                ->orderBy('created_at',"ASC")
                ->get();
        }
        else{
            dd("FF");
        }

        $allLeaveRequest = [];

        foreach ($leaveRequest as $singleLeaveRequest){
            $single =   [];
            $single['Name']         =  MyHelper::getUserDetail($singleLeaveRequest->user_type,$singleLeaveRequest->user_id);
            $single['id']           =  $singleLeaveRequest->id;
            $single['date_from']    =  Carbon::parse($singleLeaveRequest->date_from)->format('d-m-Y');
            $single['date_till']    =  Carbon::parse($singleLeaveRequest->date_till)->format('d-m-Y');
            $single['status']       =  $singleLeaveRequest->status;
            $single['user_type']    =  $singleLeaveRequest->user_type;
            $single['reason']       =  $singleLeaveRequest->reason;
            $single['applied_on']   =  Carbon::parse($singleLeaveRequest->created_at)->format('d-m-Y');
            $single['days']         =  Carbon::parse($singleLeaveRequest->date_from)->diffInDays(Carbon::parse($singleLeaveRequest->date_till))+1;

            $allLeaveRequest[]  =   $single;
        }

        //dd($allLeaveRequest);

        return response()->json([
            'status'           =>  "success",
            'allLeaveRequest'  =>  $allLeaveRequest,
        ]);
    }

    public function getLeaveRequest(Request $request){
        //dd($request->all());
        $leaveRequested = LeaveRequest::where('l_m_id','=',$request->id)
                ->orderBy('date_from',"ASC")
                ->get(['id','date_from','date_till','reason','status','halfday']);

        return response()->json([
            'status'         =>  "success",
            'leaveRequested' =>  $leaveRequested
        ]);
    }

    public function getLeaveHistory(Request $request){
        //dd($request->all());
        $leaveDetail =  DB::table('leave_managements as lm')
                        ->join('leaves as l','l.id','=','lm.leave_type_id')
                        ->where([
                            ['user_type','=',$request->type],
                            ['user_id'  ,'=',$request->id]
                        ])
                        ->select(['lm.id','l.leave_name','l.leave_short_name','lm.leave_assigned','lm.valid_from','lm.valid_till'])
                        ->get();

        //$leaveRequested = LeaveRequest::all(['date_from','date_till','status']);
        //dd($leaveDetail);

        return response()->json([
            'status'        =>   "success",
            'leaveDetail'    =>  $leaveDetail,
            //'leaveRequested' =>  $leaveRequested
        ]);

    }

    public function getStaff(){
        $allStaff    =   DynamicFieldUser::where([
            ['user_type','=','staff'],
            ['status',   '=','active']
        ])->get();

        $staffGroupTypeID =   GroupType::where('group_type','staff')->first();

        $staffFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$staffGroupTypeID->id)
            ->where('df.field_id','staff_first_name')
            ->select('df.id')
            ->first();
        $staffsFirstName  =   DB::table('dynamic_field_users as dfu')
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
        $staffsLastName  =   DB::table('dynamic_field_users as dfu')
            ->join('dynamic_field_user_datas as dfud','dfu.id','dfud.user_id')
            ->where('dynamic_field_id',$staffLastNameDFid->id)
            ->select('dfud.user_id','dfud.value')
            ->get();

        $staffs    =   [];
        foreach($allStaff as $singleStaff) {
            $sta['id'] = $singleStaff->id;
            foreach ($staffsFirstName as $sfn){
                if ($sfn->user_id == $singleStaff->id) {
                    $sta['first_name'] = $sfn->value;
                }
            }

            foreach($staffsLastName as $sln){
                if($sln->user_id == $singleStaff->id){
                    $sta['last_name'] = $sln->value;
                }
            }

            /*foreach($teacherPhoneNumbers as $pe) {
                if ($pe->teacher_id == $singleTeachers->id) {
                     $pe->value}
                }
              }
            }*/

            /*foreach($teacherEmails as $pe) {
                if ($pe->teacher_id == $singleTeachers->id) {
                     $pe->value}
                }
              }
            }*/

            $staffs[] = $sta;
        }

        //dd($teachers);

        return response()->json([
            'status'  =>  "success",
            'staffs'  =>  $staffs,
        ]);

        /*$teacherPhoneNoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_phone')
            ->select('df.id')
            ->first();
        $teacherPhoneNumbers=DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherPhoneNoDFid->id)
            ->select('ti.teacher_id','ti.value')
            ->get();

        $teacherEmailDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_email')
            ->select('df.id')
            ->first();
        $teacherEmails=DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherEmailDFid->id)
            ->select('ti.teacher_id','ti.value')
            ->get();*/
    }

    public function getTeacher(){
        $allTeachers    =   Teacher::where('status','=','active')->get();

        $teacherGroupTypeID =   GroupType::where('group_type','teacher')->first();

        $teacherFirstNameDFid   =   DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_first_name')
            ->select('df.id')
            ->first();
        $teachersFirstName  =   DB::table('teachers as t')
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
        $teachersLastName   =   DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherLastNameDFid->id)
            ->select('ti.teacher_ID','ti.value')
            ->get();
        $teachers    =   [];
        foreach($allTeachers as $singleTeachers) {
            $tea['id'] = $singleTeachers->id;
            foreach ($teachersFirstName as $tfn){
                if ($tfn->teacher_ID == $singleTeachers->id) {
                    $tea['first_name'] = $tfn->value;
                }
            }

            foreach($teachersLastName as $tln){
                if($tln->teacher_ID==$singleTeachers->id){
                    $tea['last_name'] = $tln->value;
                }
            }

            /*foreach($teacherPhoneNumbers as $pe) {
                if ($pe->teacher_id == $singleTeachers->id) {
                     $pe->value}
                }
              }
            }*/

            /*foreach($teacherEmails as $pe) {
                if ($pe->teacher_id == $singleTeachers->id) {
                     $pe->value}
                }
              }
            }*/

            $teachers[] = $tea;
        }

        //dd($teachers);

        return response()->json([
            'status'    =>  "success",
            'teachers'  =>  $teachers,
        ]);

        /*$teacherPhoneNoDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_phone')
            ->select('df.id')
            ->first();
        $teacherPhoneNumbers=DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherPhoneNoDFid->id)
            ->select('ti.teacher_id','ti.value')
            ->get();

        $teacherEmailDFid=DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$teacherGroupTypeID->id)
            ->where('df.field_id','teacher_email')
            ->select('df.id')
            ->first();
        $teacherEmails=DB::table('teachers as t')
            ->join('teacher_inserts as ti','t.id','ti.teacher_id')
            ->where('dynamic_field_id',$teacherEmailDFid->id)
            ->select('ti.teacher_id','ti.value')
            ->get();*/
    }

    public function updateLeaveType(Request $request){
        //dd($request->all());
        $validator = Validator::make($request->leave, [
            'id'                => 'required',
            'leave_name'        => 'required',
            'leave_short_name'  => 'required',
            'leave_teacher'     => 'required|numeric',
            'leave_staff'       => 'required|numeric',
            'leave_carry_over'  => 'required',
        ]);
        if (!$validator->passes()) {
            return response()->json([
                'status'    => 'errors',
                'errors'    =>  $validator->errors()->all()
            ]);
        }

        DB::beginTransaction();
        try{
            $editLeave = Leave::findOrFail($request->leave['id']);
            $editLeave->leave_name         =   $request->leave['leave_name'];
            $editLeave->leave_short_name   =   $request->leave['leave_short_name'];
            $editLeave->leave_teacher      =   $request->leave['leave_teacher'];
            $editLeave->leave_staff        =   $request->leave['leave_staff'];
            if ($request->leave['leave_carry_over']==true){
                $editLeave->leave_carry_over  =  1;
            }
            else{
                $editLeave->leave_carry_over  =  0;
            }
            $editLeave->save();
            $allLeaves = Leave::where('status','=','active')->get();
            DB::commit();

            return response()->json([
                'status'    => 'success',
                'allLeaves' =>  $allLeaves
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' =>  "Something went wrong"
            ]);
        }
    }

    public function getSingleLeave(Request $request){
        //dd($request->all());
        $leaveId = $request->leaveId;
        $leave   = Leave::where([
            ['id','=',$leaveId],
            ['status','=','active'],
        ])->first();
        return response()->json([
            'status'  =>  "success",
            'leave'   =>  $leave
        ]);
    }

    public function getLeave(){
        //dd('get-leave');
        $allLeaves = Leave::where('status','=','active')->get();
        return response()->json([
            'status'    =>  true,
            'allLeaves' =>  $allLeaves
        ]);
    }

    public function saveLeaveType(Request $request){
        //dd($request->leave['leave_name']);
        //$request->set('leave_carry_over','aa');
        //dd($request->all());
        $validator = Validator::make($request->leave, [
            'leave_name'        => 'required',
            'leave_short_name'  => 'required',
            'leave_teacher'     => 'required|numeric',
            'leave_staff'       => 'required|numeric',
            'leave_carry_over'  => 'required',
        ]);
        if (!$validator->passes()) {
            return response()->json([
                'status'    => 'errors',
                'errors'    =>  $validator->errors()->all()
            ]);
        }

        DB::beginTransaction();
        try{
            $newLeave = new Leave;
            $newLeave->leave_name         =   $request->leave['leave_name'];
            $newLeave->leave_short_name   =   $request->leave['leave_short_name'];
            $newLeave->leave_teacher      =   $request->leave['leave_teacher'];
            $newLeave->leave_staff        =   $request->leave['leave_staff'];
            if ($request->leave['leave_carry_over']==true){
                $newLeave->leave_carry_over  =  1;
            }
            else{
                $newLeave->leave_carry_over  =  0;
            }
            $newLeave->save();
            $allLeaves = Leave::where('status','=','active')->get();
            DB::commit();

            return response()->json([
                'status'    => 'success',
                'allLeaves' =>  $allLeaves
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' =>  "Something went wrong"
            ]);
        }

        /*if ($this->model->create($request->only($this->model->getModel()->fillable))){

        }
        else{

        }*/

    }

    public function leave(){
        //dd('aa');
       /* return view('single_page.single_page');*/
        return view('single_page.single_page_new');
    }
}

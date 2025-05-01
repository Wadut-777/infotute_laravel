<?php

namespace App\Http\Controllers\Hostel;

use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\Attendance\AttendanceStatus;
use App\models\Attendance\HostelAttendance;
use App\models\Attendance\ManageAttendance;
use App\models\Attendance\ManageSession;
use App\models\Clas;
use App\models\Department;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceModuleAccountFee;
use App\models\GroupType;
use App\models\Hostel\Hostel;
use App\models\Hostel\HostelFloor;
use App\models\Hostel\HostelRoom;
use App\models\Hostel\HostelRoomAllocation;
use App\models\Hostel\HostelRoomBedPriceHistory;
use App\models\Hostel\HostelRoomPayment;
use App\models\Hostel\HostelWardenAllocation;
use App\models\Hostel\RoomType;
use App\models\Parents\ParentGuardian;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Transport\VehicleRouteStoppage;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class HostelController extends Controller{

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

    public function assignWarden(Request $request){
        //print_r($request->all());
        if (
            HostelWardenAllocation::where([
                            'type'         =>  $request->type,
                            'type_id'      =>  $request->typeID,
                            'warden_type'  =>  $request->wardenType,
                            'warden_id'    =>  $request->wardenID,
        ])->exists()
        ){
            return response()->json([
                'status'    =>   'error',
                'message'   =>   'Already Assigned'
            ]);
        }
        elseif (
            HostelWardenAllocation::where([
                'type'         =>  $request->type,
                'type_id'      =>  $request->typeID,
//                'warden_type'  =>  $request->wardenType,
        ])->exists()
        ){
            $check   =   HostelWardenAllocation::where([
                        'type'         =>  $request->type,
                        'type_id'      =>  $request->typeID,
//                        'warden_type'  =>  $request->wardenType,
            ])->first();
            $check->warden_type   =   $request->wardenType;
            $check->warden_id   =   $request->wardenID;
            $check->assigned_at   =   Carbon::now();
            if ($check->update()){
                return response()->json([
                    'status'    =>   'success',
                    'message'   =>   'Assigned successful'
                ]);
            }
        }
        else{
            $newWardenAssignment    =   new HostelWardenAllocation;
            $newWardenAssignment->type          =   $request->type;
            $newWardenAssignment->type_id       =   $request->typeID;
            $newWardenAssignment->warden_type   =   $request->wardenType;
            $newWardenAssignment->warden_id     =   $request->wardenID;
            if ($newWardenAssignment->save()){
                return response()->json([
                    'status'    =>   'success',
                    'message'   =>   'Assigned successful'
                ]);
            }
        }
    }

    /*public function allocateWarden(Request $request){
        print_r($request->all());
        $findHostel =   Hostel::findOrFail($request->hostelID);
        if ($findHostel->warden_type=="hostel"){
            print_r('hostel');
        }
        elseif ($findHostel->warden_type=="floor"){
            print_r('floor');
            //retrieve all floors
            $retrieveAllFloors  =   HostelFloor::where([
                    'hostel_id' =>  $request->hostelID,
            ])->get();
            print_r($retrieveAllFloors);
            return response()->json([
                     'hostelID'           =>  $request->hostelID,
                     'retrieveAllFloors'  =>  $retrieveAllFloors,
                     'wardenType'         =>  'floor',
            ]);
        }
        elseif ($findHostel->warden_type=="room"){
            print_r('room');
        }
    }*/

    public function updateHostelWardenType(Request $request){
        //dd($request->all());
        $findHostel =   Hostel::findOrFail($request->hostelID);
        $findHostel->warden_type    =   $request->wardenType;
        if ($findHostel->update()){
            return redirect()->back();
        }
        else{
            return redirect()->back();
        }
    }

    //
    public function payTotalHostelFees(Request $request,$id){
        //dd($request->all());
        $onlyHRAidAndPrice    =   $request->except('_token','studentID');
        $request->validate([
            'studentID' =>  'required|exists:admitted_students,id',
        ]);
        DB::beginTransaction();
        try {
            if ($request->pay_type == "manual") {
                foreach ($onlyHRAidAndPrice as $id => $amount) {
                    $request->validate([
                        'payment_method' => 'required',
                        'transaction_id' => 'required',
                        'payment_date'   => 'required|date_format:Y-m-d',
                        'account_no'     => 'required|exists:finance_accounts,id',
                    ]);
                    $payHostelFees = new HostelRoomPayment;
                    $payHostelFees->student_id                  = $request->studentID;
                    $payHostelFees->hostel_room_allocation_id   = $id;
                    $payHostelFees->amount                      = $amount;
                    $payHostelFees->payment_type                = $request->pay_type;
                    $payHostelFees->payment_method              = $request->payment_method;
                    $payHostelFees->transaction_id              = MyHelper::transactionId('hostel');
                    $payHostelFees->payment_date                = $request->payment_date;
                    $payHostelFees->paid_by                     = $request->paid_by;
                    $payHostelFees->account_id                  = $request->account_no;
                    $payHostelFees->save();
                }
            }
            elseif ($request->pay_type == "virtual") {
            } else {
            }
            DB::commit();
            return redirect()->back()->with('success','Payment Successful');
        }
        catch(\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }
    }

    //
    public function payHostelFees(Request $request){
        //dd($request->all());
        $request->validate([
            'studentID' =>  'required|exists:admitted_students,id',
            'hraID'     =>  'required|exists:hostel_room_allocations,id',
            'amount'    =>  'required|numeric',
        ]);
        DB::beginTransaction();
        try {
            if ($request->pay_type == "manual") {
                $request->validate([
                    'payment_method' => 'required',
                    'transaction_id' => 'required',
                    'payment_date'   => 'required|date_format:Y-m-d',
                    'account_no'     => 'required|exists:finance_accounts,id'
                ]);
                $payHostelFees = new HostelRoomPayment;
                $payHostelFees->student_id                  = $request->studentID;
                $payHostelFees->hostel_room_allocation_id   = $request->hraID;
                $payHostelFees->amount                      = $request->amount;
                $payHostelFees->payment_type                = $request->pay_type;
                $payHostelFees->payment_method              = $request->payment_method;
                $payHostelFees->transaction_id              = MyHelper::transactionId('hostel');
                $payHostelFees->payment_date                = $request->payment_date;
                $payHostelFees->paid_by                     = $request->paid_by;
                $payHostelFees->account_id                  = $request->account_no;
                $payHostelFees->save();
            } elseif ($request->pay_type == "virtual") {
            } else {
            }
            DB::commit();
            return redirect()->back()->with('success','Payment Successful');
        }
        catch(\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Something went wrong');
        }
    }

    //method to update hostel room price and effect_from date in future
    public function updateFutureHostelRoomPrice(Request $request){
        //dd($request->all());
        $retrieveHostelFuturePrice  =   HostelRoomBedPriceHistory::findOrFail($request->id);
        if ($retrieveHostelFuturePrice){
            if ($request->type=="price"){
                $retrieveHostelFuturePrice->price            =   $request->value;
            }
            elseif ($request->type=="date"){
                $retrieveHostelFuturePrice->effective_from   =   $request->value;
            }
            $retrieveHostelFuturePrice->update();
            return response()->json([
                'status'                    =>   'success',
            ]);
        }
        else{
            //does not exist
            return response()->json([
                'status'                    =>   'fail',
            ]);
        }
    }

    //method to delete hostel room future price
    public function deleteHostelRoomFuturePrice(Request $request){
        //dd($request->all());
        if (HostelRoomBedPriceHistory::findOrFail($request->hostelRoomPriceChangeID)->delete()){
            return response()->json([
                'status'                    =>   'success',
                'hostelRoomPriceChangeID'   =>    $request->hostelRoomPriceChangeID,
            ]);
        }
        else{
            return response()->json([
                'status'      =>    'fail',
            ]);
        }
    }

    //
    public function hostelWarden(Request $request){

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

        $retrieveAllHostelFloors    =   HostelFloor::where('status','active')->get();

        $hostelFloorRoom    =   DB::table('hostels as h')
                                    ->join('hostel_floors as hf','hf.hostel_id','h.id')
                                    ->join('hostel_rooms as hr','hr.hostel_floor_id','hf.id')
                                    ->where([
                                        'h.warden_type' =>'room',
                                        'h.deleted_at'  =>  null,
                                        'hf.deleted_at'  =>  null,
                                        'hr.deleted_at'  =>  null,
                                    ])
                                    ->select('*')
                                    ->get();

        $staff  =   MyHelper::allUsers('staffs');
//        dd($hostelFloorRoom);

        $hostelWardenAllocation =   HostelWardenAllocation::where('deleted_at','=',null)->get();
        //dd($hostelWardenAllocation);

        $allHostels  =  Hostel::where([
                            'status'  =>  'active'
                        ])->orderBy('hostel_name','ASC')
                          ->get();
        /* return view('hostel.hostel-warden',[
                    'allHostels'                =>  $allHostels,
                    'teachersFirstName'         =>  $teachersFirstName,
                    'teachersLastName'          =>  $teachersLastName,
                    'retrieveAllHostelFloors'   =>  $retrieveAllHostelFloors,
                    'hostelFloorRoom'           =>  $hostelFloorRoom,
                    'hostelWardenAllocation'    =>  $hostelWardenAllocation
        ]); */
        return view('hostel.hostel-warden_new',[
            'allHostels'                =>  $allHostels,
            'teachersFirstName'         =>  $teachersFirstName,
            'teachersLastName'          =>  $teachersLastName,
            'retrieveAllHostelFloors'   =>  $retrieveAllHostelFloors,
            'hostelFloorRoom'           =>  $hostelFloorRoom,
            'hostelWardenAllocation'    =>  $hostelWardenAllocation,
            'staff'                     =>  $staff
        ]);
    }

    //method to vacate alloted hostel room for a particular student
    public function vacateHostelRoom(Request $request){
        $checkRoomToVacate  =   HostelRoomAllocation::where([
            'student_id'    =>  $request->studentID,
            'vacated_on'    =>  null,
        ])->first();

        if ($checkRoomToVacate){
            $dt     =   new Carbon();
            $checkRoomToVacate->vacated_on  =   $dt->today();
            if ($checkRoomToVacate->update()){
                return response()->json([
                    'status'      =>    'success',
                    'vacatedOn'   =>    date('d-m-Y', strtotime($checkRoomToVacate->vacated_on)),
                ]);
            }
            else{
                return response()->json([
                    'status'      =>    'fail',
                ]);
            }
        }
        else{
            return response()->json([
                'status'      =>    'NotExist',
            ]);
        }
    }

    //method to update hostel room price
    public function updateHostelRoomPrice(Request $request){
       // dd($request->all());
        $request->validate([
            'pricePerBed'    =>  'required|numeric',
            'effectiveDate'  =>  'required|date',
            'hostelRoomID'   =>  'required|exists:hostel_rooms,id'
        ]);
        //dd('aa');
        DB::beginTransaction();
        try {
            if (HostelRoomBedPriceHistory::where([
                'hostel_room_id'    =>  $request->hostelRoomID,
                'price'             =>  $request->pricePerBed,
                'effective_from'    =>  $request->effectiveDate,
            ])->exists()){
                //do nothing
                return redirect()->back()->with('error','Already exist');
                /*return response()->json([
                    'status'        =>  'alreadyExist',
                ]);*/
            }
            elseif(
            HostelRoomBedPriceHistory::where([
                'hostel_room_id'    =>  $request->hostelRoomID,
                'effective_from'    =>  $request->effectiveDate,
            ])->exists()
            ){
                HostelRoomBedPriceHistory::where([
                    'hostel_room_id'    =>  $request->hostelRoomID,
                    'effective_from'    =>  $request->effectiveDate,
                ])->first()->delete();

                $saveCostPerBed =   new HostelRoomBedPriceHistory;
                $saveCostPerBed->hostel_room_id     =   $request->hostelRoomID;
                $saveCostPerBed->price              =   $request->pricePerBed;
                $saveCostPerBed->effective_from     =   $request->effectiveDate;
                DB::commit();
                $saveCostPerBed->save();
                return redirect()->back()->with('success','price updated successfully');
                /*return response()->json([
                    'status'        =>  'success',
                    'pricePerBed'   =>  $request->pricePerBed,
                ]);*/
            }
            else{
                //retrieve latest price and set the effective_till field
                $latestPrice    =   HostelRoomBedPriceHistory::where([
                    'hostel_room_id'    =>  $request->hostelRoomID,
                ])->orderBy('effective_from','DESC')
                    ->first();
                if ($latestPrice){
                    $latestPrice->effective_till  =   date('Y-m-d H:i:s',strtotime($request->effectiveDate)-86400);
                    $latestPrice->update();

                    $saveCostPerBed =   new HostelRoomBedPriceHistory;
                    $saveCostPerBed->hostel_room_id     =   $request->hostelRoomID;
                    $saveCostPerBed->price              =   $request->pricePerBed;
                    $saveCostPerBed->effective_from     =   $request->effectiveDate;
                    $saveCostPerBed->save();
                    DB::commit();
                    return redirect()->back()->with('success','price updated successfully');
                    /*return response()->json([
                        'status'        =>  'success',
                        'pricePerBed'   =>  $request->pricePerBed,
                    ]);*/
                }
                else{

                }
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with("error",$e);
        }
    }

    //method to show single student's hostel history
    public function singleStudentHostel($id){

        $studentGroupTypeID     =   GroupType::where('group_type','student')->first();

        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

        $studentFirstName       =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'dynamic_field_id'  =>  $studentFirstNameDFid->id,
                    'student_id'        =>  $id,
                ])
                ->select('si.student_id','si.value')
                ->first();

        $studentLastNameDFid    =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_last_name')
                ->select('df.id')
                ->first();

        $studentLastName        =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where([
                    'dynamic_field_id'  =>  $studentLastNameDFid->id,
                    'student_id'        =>  $id,
                ])
                ->select('si.student_id','si.value')
                ->first();

        $studentRollSectionSubject  =   DB::table('admitted_students as ads')
                ->join('sections as s','ads.section_id','s.id')
                ->join('classes as c','c.id','s.classid')
                ->where([
                    'ads.id'        =>  $id,
                ])
                ->select('ads.id','ads.roll_no','s.name as sectionName','c.name as className')
                ->first();

        //hostel hostel room room type
        $studentHostelHistory   =   DB::table('hostel_room_allocations as hra')
                ->join('hostel_rooms as hr','hr.id','hra.hostel_room_id')
                ->join('hostel_floors as hf','hf.id','hr.hostel_floor_id')
                ->join('hostels as h','h.id','hf.hostel_id')
                ->join('room_types as rt','rt.id','hr.room_type_id')
                ->where('hra.student_id',$id)
                ->select('hra.id as hraID','hr.id as hrID','h.hostel_name as hname','hr.room_number as hrn','rt.room_type as roomtype','hra.assigned_on as joinedOn','hra.vacated_on as vacatedOn')
                ->get();

        $returnValue   =   0;
        $roomIDandPrice   =   [];
        $paidHostelFees   =   [];
        if ($studentHostelHistory->isNotEmpty()){
            $paidHostelFees =   DB::Select('SELECT student_id,hostel_room_allocation_id, SUM(amount) AS amount FROM hostel_room_payments WHERE student_id=:sID GROUP BY hostel_room_allocation_id',['sID'   =>  $id,]);
            //dd($paidHostelFees);
            $roomIDandPrice =   null;
            foreach($studentHostelHistory as $studentSingleHostelHistory){
                //dd($studentSingleHostelHistory->joinedOn);
                $returnValues   =   $this->hostelPriceCalculate($studentHostelHistory,$id,$studentFirstName->value,$studentLastName->value,$studentRollSectionSubject,$studentSingleHostelHistory->joinedOn);
                $roomIDandPrice[$studentSingleHostelHistory->hrID]  =   $returnValues->monthPrice;
                $returnValue    =   $returnValues->monthPrice;
            }
        }
        else{
        }
        //dd($studentHostelHistory);
        //dd($roomIDandPrice);
      /*  return view('hostel.hostel-room-allocation-detail',[
                        'studentHostelHistory'       =>   $studentHostelHistory,
                        'studentFirstName'           =>   $studentFirstName->value,
                        'studentLastName'            =>   $studentLastName->value,
                        'studentRollSectionSubject'  =>   $studentRollSectionSubject,
                        'studentId'                  =>   $id,
                        'monthPrice'                 =>   $returnValue,
                        'roomIDandPrice'             =>   $roomIDandPrice,
                        'month'                      =>   1,
                        'paidHostelFees'             =>   $paidHostelFees,
        ]); */
        return view('hostel.hostel-room-allocation-detail_new',[
            'studentHostelHistory'       =>   $studentHostelHistory,
            'studentFirstName'           =>   $studentFirstName->value,
            'studentLastName'            =>   $studentLastName->value,
            'studentRollSectionSubject'  =>   $studentRollSectionSubject,
            'studentId'                  =>   $id,
            'monthPrice'                 =>   $returnValue,
            'roomIDandPrice'             =>   $roomIDandPrice,
            'month'                      =>   1,
            'paidHostelFees'             =>   $paidHostelFees,
        ]);
    }

    public function hostelPriceCalculate($studentHostelHistory,$id,$studentFirstName,$studentLastName,$studentRollSectionSubject,$studentJoined){
        //dd($studentFirstName);
        $sql    =   'SELECT hra.student_id,hrbph.hostel_room_id,hrbph.price,hrbph.effective_from,hra.assigned_on,hra.vacated_on from hostel_room_bed_price_histories hrbph JOIN(select student_id,hostel_room_id,assigned_on,vacated_on from hostel_room_allocations where student_id=:sID and assigned_on =:aOn limit 1 ) hra ON hra.hostel_room_id = hrbph.hostel_room_id AND hra.assigned_on >= hrbph.effective_from order by effective_from desc LIMIT 1';
        $user  =  collect(DB::select($sql,[
                            'sID'   =>  $id,
                            'aOn'   =>  $studentJoined
        ]))->first();

        //first allotted
        //foreach ($firstAllotted as $user) {
            $assignedOn     =   new \DateTime($user->assigned_on);
            //Add 1 month
            $assignedOn->add(new \DateInterval('P1M'));
            //Get the first day of the next month as string
            $firstDayOfNextMonth    =   $assignedOn->format('Y-m-1 00:00:00');
            //dd($firstDayOfNextMonth);

            $year   =   date('Y', strtotime($user->assigned_on));
            $month  =   date('m', strtotime($user->assigned_on));
            $date   =   date('d', strtotime($user->assigned_on));

            $totalDaysInMonth  =  cal_days_in_month(CAL_GREGORIAN,$month,$year);
            if ($firstDayOfNextMonth>now()){
                //vacated on current month and vacated before today
                if (($user->vacated_on<=now()&&($user->vacated_on<>null))) {
                    $vacatedOn      =   date('d', strtotime($user->vacated_on));
                    $totalDaysLive  =   ($vacatedOn - $date) + 1;
                }
                else{
                    //till today
                    $today          =   date('d', strtotime(now()));
                    $totalDaysLive  =   ($today - $date) + 1;
                }
                $pricePerDay        =   $user->price/$totalDaysInMonth;
                $monthPrice         =   $totalDaysLive *  $pricePerDay;

                /*return view('hostel.hostel-room-allocation-detail',[*/
                                /*'studentHostelHistory'       =>   $studentHostelHistory,
                                'studentFirstName'           =>   $studentFirstName,
                                'studentLastName'            =>   $studentLastName,
                                'studentRollSectionSubject'  =>   $studentRollSectionSubject,*/
                               /* 'studentId'                  =>   $id,
                                'monthPrice'                 =>   $monthPrice,
                                'month'                      =>   1,
                ]); */
                return view('hostel.hostel-room-allocation-detail_new',[
                    /*'studentHostelHistory'       =>   $studentHostelHistory,
                    'studentFirstName'           =>   $studentFirstName,
                    'studentLastName'            =>   $studentLastName,
                    'studentRollSectionSubject'  =>   $studentRollSectionSubject,*/
                    'studentId'                  =>   $id,
                    'monthPrice'                 =>   $monthPrice,
                    'month'                      =>   1,
                ]);
            }
            else if (($user->vacated_on<date('Y-m-01', strtotime(now())))&&($user->vacated_on<>null)){
                //vacated on same month and vacated before today
                if (($user->vacated_on<=now()&($user->vacated_on<>null))) {
                    //if (($user->vacated_on<=now()&($user->vacated_on<>null))) {
                    $vacatedOn      =   date('d', strtotime($user->vacated_on));
                    $totalDaysLive  =   ($vacatedOn - $date)  + 1;
                }
                else{
                    //till today
                    $today          =   date('d', strtotime(now()));
                    $totalDaysLive  =   ($today - $date) + 1;
                }
                $pricePerDay        =   $user->price/$totalDaysInMonth;
                $monthPrice         =   $totalDaysLive  *  $pricePerDay;

               /* return view('hostel.hostel-room-allocation-detail',[*/
                                /*'studentHostelHistory'          =>   $studentHostelHistory,
                                'studentFirstName'              =>   $studentFirstName,
                                'studentLastName'               =>   $studentLastName,
                                'studentRollSectionSubject'     =>   $studentRollSectionSubject,*/
                               /* 'studentId'                     =>   $id,
                                'monthPrice'                    =>   $monthPrice,
                                'month'                         =>   1,
                ]);*/
                return view('hostel.hostel-room-allocation-detail_new',[
                    /*'studentHostelHistory'          =>   $studentHostelHistory,
                    'studentFirstName'              =>   $studentFirstName,
                    'studentLastName'               =>   $studentLastName,
                    'studentRollSectionSubject'     =>   $studentRollSectionSubject,*/
                    'studentId'                     =>   $id,
                    'monthPrice'                    =>   $monthPrice,
                    'month'                         =>   1,
                ]);
            }
            else{
                //continued living for next month
                $totalDaysLive  =   ($totalDaysInMonth-$date) + 1;
                $pricePerDay    =   $user->price/$totalDaysInMonth;
                $monthPrice     =   $totalDaysLive  *  $pricePerDay;

                //loop for next month
                $returnValues   =  $this->nextMonth($firstDayOfNextMonth,$id,$monthPrice,$studentHostelHistory,$studentFirstName,$studentLastName,$studentRollSectionSubject);

               /* return view('hostel.hostel-room-allocation-detail',[*/
                                /*'studentHostelHistory'       =>   $studentHostelHistory,
                                'studentFirstName'           =>   $studentFirstName,
                                'studentLastName'            =>   $studentLastName,
                                'studentRollSectionSubject'  =>   $studentRollSectionSubject,*/
                             /*   'studentId'                  =>   $id,
                                'monthPrice'                 =>   $returnValues->monthPrice,
                                'month'                      =>   0,
                ]);*/
                return view('hostel.hostel-room-allocation-detail_new',[
                    /*'studentHostelHistory'       =>   $studentHostelHistory,
                    'studentFirstName'           =>   $studentFirstName,
                    'studentLastName'            =>   $studentLastName,
                    'studentRollSectionSubject'  =>   $studentRollSectionSubject,*/
                    'studentId'                  =>   $id,
                    'monthPrice'                 =>   $returnValues->monthPrice,
                    'month'                      =>   0,
                ]);
            }
        }
    //}

    //method to calculate hostel room rent of next month
    public function nextMonth($firstDayOfNextMonth,$id,$prevMonthPrice,$studentHostelHistory,$studentFirstName,$studentLastName,$studentRollSectionSubject){
        $sql    =   'SELECT hra.student_id,hrbph.hostel_room_id,hrbph.price,hrbph.effective_from,hra.assigned_on,hra.vacated_on FROM hostel_room_bed_price_histories hrbph JOIN(SELECT student_id,hostel_room_id,assigned_on,vacated_on FROM hostel_room_allocations WHERE student_id	= :sID ORDER BY assigned_on ASC LIMIT 1) hra ON hra.hostel_room_id = hrbph.hostel_room_id AND :nextMonth>= hrbph.effective_from ORDER BY hrbph.effective_from DESC LIMIT 1';
        $user  =  collect(DB::select($sql,[
                'sID'       =>  $id,
                'nextMonth' =>  $firstDayOfNextMonth,
        ]))->first();
        //foreach ($nextMonthAllotted as $user) {
            $year                   =   date('Y', strtotime($firstDayOfNextMonth));
            $month                  =   date('m', strtotime($firstDayOfNextMonth));
            $date                   =   date('d', strtotime($firstDayOfNextMonth));
            $totalDaysInMonth       =   cal_days_in_month(CAL_GREGORIAN,$month,$year);

            $firstDate              =   new \DateTime($firstDayOfNextMonth);
            //Add 1 month
            $firstDate->add(new \DateInterval('P1M'));
            //Get the first day of the next month as string
            $firstDayOfNextMonth    =   $firstDate->format('Y-m-1 00:00:00');

            if ($firstDayOfNextMonth>now()){
                //till today
                $today              =   date('d', strtotime(now()));
                $totalDaysLive      =   ($today - $date)  +   1;
                if (($user->vacated_on<=now())&($user->vacated_on<>null)) {
                    //vacated on same month and vacated before today
                    $vacatedOn      =   date('d', strtotime($user->vacated_on));
                    $totalDaysLive  =   ($vacatedOn - $date)    +   1;
                }
                $pricePerDay        =   $user->price/$totalDaysInMonth;
                $monthPrice         =   $totalDaysLive  *   $pricePerDay;
                $monthPrice         =   $monthPrice     +   $prevMonthPrice;

                /*return view('hostel.hostel-room-allocation-detail',[*/
                                /*'studentHostelHistory'        =>   $studentHostelHistory,
                                'studentFirstName'            =>   $studentFirstName,
                                'studentLastName'             =>   $studentLastName,
                                'studentRollSectionSubject'   =>   $studentRollSectionSubject,*/
                               /* 'studentId'                   =>   $id,
                                'monthPrice'                  =>   $monthPrice,
                                'month'                       =>   1,
                ]);*/
                return view('hostel.hostel-room-allocation-detail_new',[
                    /*'studentHostelHistory'        =>   $studentHostelHistory,
                    'studentFirstName'            =>   $studentFirstName,
                    'studentLastName'             =>   $studentLastName,
                    'studentRollSectionSubject'   =>   $studentRollSectionSubject,*/
                    'studentId'                   =>   $id,
                    'monthPrice'                  =>   $monthPrice,
                    'month'                       =>   1,
                ]);
            }
            else {
                //dd('continued next month');
                //continued living for next month
                $totalDaysLive  =   ($totalDaysInMonth - $date) + 1;
                $pricePerDay    =   $user->price / $totalDaysInMonth;
                $monthPrice     =   $totalDaysLive * $pricePerDay;
                $monthPrice     =   $monthPrice    +   $prevMonthPrice;

                //loop for next month
                return $this->nextMonth($firstDayOfNextMonth,$id,$monthPrice,$studentHostelHistory,$studentFirstName,$studentLastName,$studentRollSectionSubject);
            }
        //}
    }

    //method to change hostel room for student
    /*public function updateAllocatedHostelRoom(Request $request){
     //   dd($request->all());
        if (HostelRoomAllocation::where([
            'student_id'        =>  $request->editStudentId,
            'hostel_room_id'    =>  $request->editHostelRoom,
            'price'    =>  $request->hostelPrice,
//            'vacated_on'        =>  null,
        ])->exists()){
            return redirect()->back()->with('error','Room already allocated');
        }
        else{
            $retrieveHostelRoomId    =   HostelRoomAllocation::where([
                'student_id'    =>  $request->editStudentId
            ])->orderBy('created_at','desc')->first();
           // dd($retrieveHostelRoomId);
            if ($retrieveHostelRoomId){
                $dt     =   new Carbon();
                $retrieveHostelRoomId->vacated_on   =   $dt->yesterday();
                //$retrieveHostelRoomId->vacated_on   =   date('Y-m-d',time()-86400);
                $retrieveHostelRoomId->update();

                $newHostelRoomAllocation  =   new HostelRoomAllocation;
                $newHostelRoomAllocation->student_id        =   $request->editStudentId;
                $newHostelRoomAllocation->hostel_room_id    =   $request->editHostelRoom;
                $newHostelRoomAllocation->price             =   $request->hostelPrice;
              //  dd($newHostelRoomAllocation);
                $newHostelRoomAllocation->assigned_on       =   $dt->today();
                if ($newHostelRoomAllocation->save()){
                    return redirect()->back();
                }
                else{
                    return 0;
                }
            }
        }
    }*/

    //method to view all student's hostel allocation
    public function editHostelRoomAllocation(Request $request){
       // dd($request->all());
        $retrieveHostelRoomId    =   HostelRoomAllocation::where([
                 'student_id'    =>  $request->studentID
                 ])->orderBy('created_at','desc')
                   ->first();

        $retrieveHostelFloorId   =   HostelRoom::findOrFail($retrieveHostelRoomId->hostel_room_id);

        $allHostelRooms     =   DB::table('hostel_rooms as hr')
                                    ->join('room_types as rt','rt.id','hr.room_type_id')
                                    ->where([
                                        'hr.deleted_at' =>  null,
                                        'rt.deleted_at' =>  null,
                                        'hr.hostel_floor_id'  =>  $retrieveHostelFloorId->hostel_floor_id
                                    ])
                                    ->select('hr.id as hrid','hr.room_number as hrn','rt.room_type as hrt')
                                    ->get();

        $retrieveHostelId  =   HostelFloor::findOrFail($retrieveHostelFloorId->hostel_floor_id);

        $allHostelFloors     =   HostelFloor::where('hostel_id',$retrieveHostelId->hostel_id)->get();


        $findHostelRoomAllocated        =   HostelRoomAllocation::where([
                                            'hostel_room_id'    =>  $retrieveHostelRoomId->hostel_room_id,
                                            'vacated_on'        =>  null,
        ])->count();

        $hostelRoomCapacityRemaining    =   $retrieveHostelFloorId->no_of_beds -   $findHostelRoomAllocated;

        $retrievePrice = $retrieveHostelRoomId->price;

        $retrieveGenPrice = $retrieveHostelFloorId->price;
        $retrieveAllPrice = HostelRoomBedPriceHistory::where(['hostel_room_id' => $retrieveHostelRoomId->hostel_room_id])->get();


        return response()->json([
                    'status'                        =>  'success',
                    'allHostelRooms'                =>  $allHostelRooms,
                    'allHostelFloors'               =>  $allHostelFloors,
                    'hostelId'                      =>  $retrieveHostelId->hostel_id,
                    'hostelFloorId'                 =>  $retrieveHostelFloorId->hostel_floor_id,
                    'hostelRoomId'                  =>  $retrieveHostelRoomId->hostel_room_id,
                    'hostelRoomCapacity'            =>  $retrieveHostelFloorId->no_of_beds,
                    'retrievePrice'                 =>  $retrievePrice,
                    'retrieveAllPrice'              =>  $retrieveAllPrice,
                    'hostelRoomCapacityRemaining'   =>  $hostelRoomCapacityRemaining,
                    'retrieveGenPrice'   =>  $retrieveGenPrice,

        ]);
    }

    public function allocateHostelRoom(Request $request){
        // dd($request->all());
        DB::beginTransaction();
        try {
            $roomCheck  =   HostelRoomAllocation::where([
                'student_id'        =>  $request->studentId,
                'vacated_on'        =>  null
            ])->first();
            $Section = AdmittedStudent::findOrFail($request->studentId);
            if (!$roomCheck){
                $newHostelRoomAllocations  =   new HostelRoomAllocation;
                $newHostelRoomAllocations->student_id        =   $request->studentId;
                $newHostelRoomAllocations->hostel_room_id    =   $request->hostelRoom;
                $newHostelRoomAllocations->price             =   $request->hostelPrice;
                $newHostelRoomAllocations->assigned_on       =   date('Y-m-d',time());
                $newHostelRoomAllocations->save();
            }
            else{
//                dd($roomCheck);
                //update room
                $roomCheck->vacated_on        =   date('Y-m-d',time());
                $roomCheck->update();
                $newHostelRoomAllocation                    =   new HostelRoomAllocation;
                $newHostelRoomAllocation->student_id        =   $request->studentId;
                $newHostelRoomAllocation->hostel_room_id    =   $request->hostelRoom;
                $newHostelRoomAllocation->price             =   $request->hostelPrice;
                $newHostelRoomAllocation->assigned_on       =   date('Y-m-d',time());
                $newHostelRoomAllocation->save();
            }
            $check = FinanceModuleAccountFee::where([
                'module_name' => "Hostel",
                'acc_sess_id' => $this->currentSessionId
            ])->first();
            if ($check) {
                $keyStd =   $request->studentId;
                if ($check->merge == 0) {
                    $fees_id = $check->fees_id;
                    $sinFee = FinanceFee::findOrFail($fees_id);
                    // dd($keyStd, $fees_id);
                    $invoice_date = Carbon::parse($sinFee->invoice_date);
                    $due_date = Carbon::parse($sinFee->due_date);
//                dd($invoice_date->format('F'),$invoice_date->format('Y'));
                    $stp_amt = $request->hostelPrice;
                    $noOfFees = $check->nooffees;
                    $interval = $check->interval;
                    //   dd(Carbon::now()->format('Y-m-d'),'jjjj',$sinFee->invoice_date);

                    if (!FinanceInvoice::where([
                        'type' => 'student',
                        'type_id' => $keyStd,
                        'fees_id' => $fees_id
                    ])->whereDate('invoice_date','>=',Carbon::parse($request->assign_date)->format('Y-m-d'))
                        ->exists()) {
                        for ($i = 1; $i <= $noOfFees; $i++) {
                            // new invoice
                            $dy_invoice_id = MyHelper::invoiceIdForAll();
                            //dd($dy_invoice_id);
                            $month = $invoice_date->format('F');
                            $year = $invoice_date->format('Y');
                            // dd($keyStd,$fees_id,Carbon::parse($request->assign_date)->format('Y-m-d'));

                            $FinanceInvoice = FinanceInvoice::where([
                                'type' => 'student',
                                'type_id' => $keyStd,
                                'invoice_date' => $invoice_date,
                                'fees_id' => $fees_id
                            ])->first();
                            if($invoice_date->gte(Carbon::parse($request->assign_date)->format('Y-m-d'))) {
                                if (!$FinanceInvoice) {
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id = $fees_id;
                                    $newInvoice->fees_name = $sinFee->fees_name . "($month-$year)";
                                    $newInvoice->invoice_id = $dy_invoice_id;
                                    $newInvoice->type = "student";
                                    $newInvoice->type_id = $keyStd;
                                    $newInvoice->invoice_date = $invoice_date;
                                    $newInvoice->due_date = $due_date;
                                    $newInvoice->discount_label = $sinFee->discount_label;
                                    $newInvoice->discount_qty = $sinFee->discount_qty;
                                    $newInvoice->discount_type = $sinFee->discount_type;
                                    $newInvoice->tot_amount = $stp_amt * $interval;;
                                    $newInvoice->tot_paid_amount = 0;
                                    $newInvoice->grand_total = $stp_amt * $interval;;
                                    $newInvoice->grand_discount = 0;
                                    $newInvoice->grand_tax = 0;
                                    $newInvoice->save();

                                    // invoice item start
                                    $feesItems = FinanceFeeItem::where([
                                        'fees_id' => $sinFee->id
                                    ])->get();
                                    foreach ($feesItems as $key => $single_item) {
                                        $newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id = $newInvoice->id;
                                        $newItem->item_name = $single_item->item_name;
                                        $newItem->item_description = $single_item->item_description;
                                        $newItem->rate = $stp_amt * $interval;
                                        $newItem->qty = 1;
                                        $newItem->original_tot = $stp_amt * $interval;
                                        $newItem->tot_amt = $stp_amt * $interval;
                                        $newItem->fees_item_id = $single_item->id;
                                        $newItem->save();


                                    }
                                    // invoice item end


                                } else {
                                    //   dd($FinanceInvoice);
                                }
                            }
                            //$invoiceGeneratedCount++;
                            $invoice_date->addMonth($interval);
                            $due_date->addMonthsNoOverflow($interval);
//                            dd('zz');


                        }
                    }
                    else{
                        $allHostelInvoices  =   FinanceInvoice::where([
                            'type' => 'student',
                            'type_id' => $keyStd,
                            'fees_id' => $fees_id
                        ])->whereDate('invoice_date',">",Carbon::parse($request->assign_date)->format('Y-m-d'))
                            ->get();

                        foreach ($allHostelInvoices as $inv){
                            $invoice    =   FinanceInvoice::findOrFail($inv->id);
                            if ($invoice->tot_paid_amount==0) {
                                $invoice->tot_amount = $stp_amt * $interval;;
//                                $invoice->tot_paid_amount = 0;
                                $invoice->grand_total = $stp_amt * $interval;;
                                $invoice->grand_discount = 0;
                                $invoice->grand_tax = 0;
                                $invoice->update();

                                // invoice item start
                                $invItems = FinanceInvoiceItem::where([
                                    'invoice_id' => $invoice->id
                                ])->get();
                                foreach ($invItems as $key => $single_item) {
                                    $sinItem    =   FinanceInvoiceItem::findOrFail($single_item->id);
                                    $sinItem->rate = $stp_amt * $interval;
                                    $sinItem->qty = 1;
                                    $sinItem->original_tot = $stp_amt * $interval;
                                    $sinItem->tot_amt = $stp_amt * $interval;
                                    $sinItem->update();


                                }
                            }
                        }

                    }


                }
                else {
//                            dd('aaa');
                    $retrieveStudent = AdmittedStudent::findOrFail($keyStd);
                    $session_std = AcademicStudentSession::where([
                        'session_id' => $this->currentSessionId,
                        'section_id' => $retrieveStudent->section_id,
                        'student_id' => $keyStd
                    ])->first();
                    $my_section = Section::findOrFail($retrieveStudent->section_id, ['classid']);
//                        dd($my_section);
                    $myClassFees = DB::table('finance_fees as ff')
                        ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                        ->where([
                            'ff.status' => 'active',
                            'ff.acc_session_id' => $this->currentSessionId,
                            'ff.deleted_at' => null,
                            'ffp.deleted_at' => null,
                            'ffp.payer_type' => 'class',
                            'ffp.payer_id' => $my_section->classid,
                        ])
                        ->where('admission_type', '=', null)
                        ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type')
                        ->get();
                    $myClassFees1 = DB::table('finance_fees as ff')
                        ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                        ->where([
                            'ff.status' => 'active',
                            'ff.acc_session_id' => $this->currentSessionId,
                            'ff.deleted_at' => null,
                            'ffp.deleted_at' => null,
                            'ffp.payer_type' => 'class',
                            'ffp.payer_id' => $my_section->classid,
                        ])
                        //                ->where('admission_type','=',null)
                        ->where('admission_type', '=', $session_std->admission_type)
                        ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type')
                        ->get();
                    $myClassFeesRes = $myClassFees->merge($myClassFees1);
//                        dd($myClassFeesRes);
                    foreach ($myClassFeesRes as $sinFee) {
                        //dd($sinFee);
                        $invoice = FinanceInvoice::where([
                            'fees_id' => $sinFee->id,
                            'type' => "student",
                            'type_id' => $keyStd,
                            'tot_paid_amount'   =>  0
                        ])->first();
                        if ($invoice) {
//                                    dd($invoice);
                            $check_item = DB::table('finance_invoices as fi')
                                ->join('finance_invoice_items as fff', 'fi.id', '=', 'fff.invoice_id')
                                ->where([
                                    'item_name' => "Hostel fees",
                                    'fees_id' => $sinFee->id,
                                    'type' => "student",
                                    'type_id' => $keyStd,
                                    'fi.deleted_at' => null,
                                    'fff.deleted_at' => null,
                                ])->first();
//                                    dd($check);
                            $stp_amt = $request->hostelPrice;
                            $noOfFees = $check->nooffees;
                            $interval = $check->interval;
//                                    dd($check_item);
                            if (!$check_item) {
                                $newItem = new FinanceInvoiceItem;
                                $newItem->invoice_id = $invoice->id;
                                $newItem->item_name = "Hostel Fees";
                                $newItem->item_description = "Hostel Fees";
                                $newItem->rate = $stp_amt * $interval;
                                $newItem->qty = 1;
                                $newItem->original_tot = $stp_amt * $interval;
                                $newItem->tot_amt = $stp_amt * $interval;
//                                $newItem->fees_item_id = $single_item->id;
                                $newItem->save();
                                $invoice->tot_amount = $invoice->tot_amount + $newItem->rate;
                                $invoice->grand_total = $invoice->grand_total + $newItem->rate;
                                $invoice->update();
                            } else {
//                                        dd(MyHelper::getInvoiceTotalForce(\Vinkla\Hashids\Facades\Hashids::encode($invoice->id)));

                                $tot = $stp_amt * $interval;
//                                        if ($check_item->tot_amt!==$tot) {
                                $inv_item = FinanceInvoiceItem::findOrFail($check_item->id);
                                $inv_item->rate = $stp_amt * $interval;
                                $inv_item->qty = 1;
                                $inv_item->original_tot = $stp_amt * $interval;
                                $inv_item->tot_amt = $stp_amt * $interval;
                                $inv_item->update();
                                $a  =   MyHelper::getInvoiceTotalForce(\Vinkla\Hashids\Facades\Hashids::encode($invoice->id));
//                                        dd($a);
                                /*$invoice->tot_amount = ($invoice->tot_amount + $inv_item->rate) - $check_item->tot_amt;
                                $invoice->grand_total = ($invoice->grand_total + $inv_item->rate) - $check_item->tot_amt;
                                $invoice->update();
                                dd($inv_item,$invoice->tot_amount,$inv_item->rate,$check_item->tot_amt,($invoice->tot_amount + $inv_item->rate) - $check_item->tot_amt,$invoice);*/
//                                        }

                            }
                        }
                        else{
//                                    dd($sinFee);
                        }
                    }
                }
            }

            $allStudents         =   MyHelper::allUsers("students",$this->currentSessionId,null,$Section->section_id);
            $retrieveAllHostels  =   Hostel::where([
                'status'    =>  'active'
            ])->orderby('updated_at','DESC')->get();

            $sectionID          =   Section::findOrFail($Section->section_id);
            $allClassSections   =   MyHelper::academic("sections",$this->currentSessionId,$sectionID->classid);
            $allClasses         =   MyHelper::academic("classes",$this->currentSessionId);


            $allStudentsHostelRoomAllocated = Hostel::join('hostel_floors as hf','hf.hostel_id','hostels.id')
                ->join('hostel_rooms as hr','hr.hostel_floor_id','hf.id')
                ->join('hostel_room_allocations as hra','hra.hostel_room_id','hr.id')
                /* ->where(['hra.vacated_on' => null])*/
                ->latest('hra.created_at')
                ->get(['hostels.*','hf.*','hr.room_number','hra.student_id','hra.price','hra.vacated_on','hra.hostel_room_id']);
            //dd($allStudentsHostelRoomAllocated);
            DB::commit();
            $FinanceModuleAccountFee = FinanceModuleAccountFee::where([
                'module_name' => "Hostel",
                'acc_sess_id' => $this->currentSessionId
            ])->first();

            return view('hostel.hostel-room-allocation_new',[
                //'allDept'                           =>      $allDept,
                'allClasses'                        =>      $allClasses,
                'show'                              =>      1,
                'section'                           =>      $Section->section_id,
                'clas'                              =>      $sectionID->classid,
                'allClassSections'                  =>      $allClassSections,
                'allStudents'                       =>      $allStudents['details'],
                'retrieveAllHostels'                =>      $retrieveAllHostels,
                'allStudentsHostelRoomAllocated'    =>      $allStudentsHostelRoomAllocated,
                'FinanceModuleAccountFee'           =>      $FinanceModuleAccountFee,
            ]);
            /*return redirect()->back()->with('success','Successful Hostel Room Allocated and Invoice Generated');*/
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }

    }

    /*public function allocateHostelRoom(Request $request)
    {
        DB::beginTransaction();
        try {
            $studentId = $request->studentId;
            $hostelRoomId = $request->hostelRoom;
            $hostelPrice = $request->hostelPrice;
            $assignDate = Carbon::parse($request->assign_date)->format('Y-m-d');

            // Check if student already has a hostel allocation
            $existingAllocation = HostelRoomAllocation::where([
                'student_id' => $studentId,
                'vacated_on' => null
            ])->first();

            if ($existingAllocation) {
                // Vacate the existing room
                $existingAllocation->vacated_on = now();
                $existingAllocation->save();
            }

            // Assign new hostel room
            $newAllocation = new HostelRoomAllocation();
            $newAllocation->student_id = $studentId;
            $newAllocation->hostel_room_id = $hostelRoomId;
            $newAllocation->price = $hostelPrice;
            $newAllocation->assigned_on = now();
            $newAllocation->save();

            // Fetch the hostel finance module fee
            $financeFee = FinanceModuleAccountFee::where([
                'module_name' => "Hostel",
                'acc_sess_id' => $this->currentSessionId
            ])->first();

            if ($financeFee) {
                $feesId = $financeFee->fees_id;
                $financeDetails = FinanceFee::findOrFail($feesId);

                $invoiceDate = Carbon::parse($financeDetails->invoice_date);
                $dueDate = Carbon::parse($financeDetails->due_date);
                $interval = $financeFee->interval;
                $noOfFees = $financeFee->nooffees;

                // Check if an invoice already exists for the student
                if (!FinanceInvoice::where([
                    'type' => 'student',
                    'type_id' => $studentId,
                    'fees_id' => $feesId
                ])->whereDate('invoice_date', '>=', $assignDate)->exists()) {

                    for ($i = 1; $i <= $noOfFees; $i++) {
                        if ($invoiceDate->gte(Carbon::parse($assignDate))) {
                            // Generate Invoice
                            $invoice = new FinanceInvoice();
                            $invoice->fees_id = $feesId;
                            $invoice->fees_name = $financeDetails->fees_name . " (" . $invoiceDate->format('F-Y') . ")";
                            $invoice->invoice_id = MyHelper::invoiceIdForAll();
                            $invoice->type = "student";
                            $invoice->type_id = $studentId;
                            $invoice->invoice_date = $invoiceDate;
                            $invoice->due_date = $dueDate;
                            $invoice->tot_amount = $hostelPrice * $interval;
                            $invoice->grand_total = $hostelPrice * $interval;
                            $invoice->tot_paid_amount = 0;
                            $invoice->grand_discount = 0;
                            $invoice->grand_tax = 0;
                            $invoice->save();

                            // Insert invoice items in batch
                            $items = FinanceFeeItem::where('fees_id', $feesId)->get()->map(function ($item) use ($invoice, $hostelPrice, $interval) {
                                return [
                                    'invoice_id' => $invoice->id,
                                    'item_name' => $item->item_name,
                                    'item_description' => $item->item_description,
                                    'rate' => $hostelPrice * $interval,
                                    'qty' => 1,
                                    'original_tot' => $hostelPrice * $interval,
                                    'tot_amt' => $hostelPrice * $interval,
                                    'fees_item_id' => $item->id,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ];
                            })->toArray();
                            FinanceInvoiceItem::insert($items);

                            // Move to next invoice cycle
                            $invoiceDate->addMonths($interval);
                            $dueDate->addMonths($interval);
                        }
                    }
                } else {
                    // Update existing invoices if price changes
                    $existingInvoices = FinanceInvoice::where([
                        'type' => 'student',
                        'type_id' => $studentId,
                        'fees_id' => $feesId
                    ])->whereDate('invoice_date', '>', $assignDate)->get();

                    foreach ($existingInvoices as $invoice) {
                        if ($invoice->tot_paid_amount == 0) {
                            $invoice->tot_amount = $hostelPrice * $interval;
                            $invoice->grand_total = $hostelPrice * $interval;
                            $invoice->update();

                            // Update existing invoice items
                            FinanceInvoiceItem::where('invoice_id', $invoice->id)
                                ->update([
                                    'rate' => $hostelPrice * $interval,
                                    'original_tot' => $hostelPrice * $interval,
                                    'tot_amt' => $hostelPrice * $interval,
                                ]);
                        }
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Hostel Room Allocated and Invoice Generated');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }*/

    public function retrieveHostelRoomCapacityAndRemainingCapacity(Request $request){
       // dd($request->hostelRoomID);
        $findHostelRoomCapacity     =   HostelRoom::findOrFail($request->hostelRoomID);
        $findHostelRoomAllocated    =   HostelRoomAllocation::where([
            'hostel_room_id'    =>  $request->hostelRoomID,
            'vacated_on'        =>  null
        ])->count();

        $hostelRoomCapacityRemaining    =   $findHostelRoomCapacity->no_of_beds -   $findHostelRoomAllocated;
        $retrievePrice = $findHostelRoomCapacity->price;

        $retrieveAllPrice = HostelRoomBedPriceHistory::where(['hostel_room_id' => $request->hostelRoomID])->get();

        return response()->json([
            'hostelRoomID'                  =>  $request->hostelRoomID,
            'hostelRoomCapacity'            =>  $findHostelRoomCapacity->no_of_beds,
            'hostelRoomCapacityRemaining'   =>  $hostelRoomCapacityRemaining,
            'retrievePrice'                 =>  $retrievePrice,
            'retrieveAllPrice'              =>  $retrieveAllPrice,
        ]);
    }

    public function retrieveHostelRoom(Request $request){
        //dd($request->all());
        $allHotelRoomWithRoomType   =   DB::table('hostel_rooms as hr')
            ->join('room_types as rt','rt.id','hr.room_type_id')
            ->where([
                'hr.hostel_floor_id' =>  $request->hostelFloorID,
                'hr.deleted_at' =>  null,
                'rt.deleted_at' =>  null,
            ])
            ->select('hr.id as hrid','hr.room_number as hrn','rt.room_type as hrt')
            ->get();
        return response()->json($allHotelRoomWithRoomType);
    }

    //method to retrieve all section students
    public function retrieveAllStudents(Request $request){
        //$allStudents         =   AdmittedStudent::where('section_id',$request->section)->get();
        //$allStudents         =   MyHelper::allUsers("students",$this->currentSessionId,null,$request->section);
        $allStudents         =   MyHelper::allUsers("students",$this->currentSessionId,null,$request->section);
       // dd(($allStudents['details']));
        $retrieveAllHostels  =   Hostel::where([
                 'status'    =>  'active'
        ])->orderby('updated_at','DESC')->get();

        $sectionID          =   Section::findOrFail($request->section);
        //$allClassSections   =   Section::where('classid',$sectionID->classid)->get();
        $allClassSections   =   MyHelper::academic("sections",$this->currentSessionId,$sectionID->classid);
        //$allClasses         =   Clas::orderBy('name','asc')->get();
        $allClasses         =   MyHelper::academic("classes",$this->currentSessionId);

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
                                    ->where('ads.section_id',$request->section)
                                    ->select('si.student_id','si.value')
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
                                    ->where('ads.section_id',$request->section)
                                    ->select('si.student_id','si.value')
                                    ->get();

        $allDept        =   Department::orderBy('name', 'asc')->get();*/

        //$allStudentsHostelRoomAllocated  =   DB::select('SELECT student_id, hostel_room_id,MAX(assigned_on) FROM hostel_room_allocations WHERE vacated_on IS NULL GROUP BY student_id');
        /*$allStudentsHostelRoomAllocated=    HostelRoomAllocation::where('vacated_on',null)
                                          //->max('assigned_on')
                                          ->groupBy('student_id')
                                          ->get();*/
        //$allStudentsHostelRoomAllocated =   DB::select('SELECT hostel_name,room_number,student_id,hostel_room_id FROM hostels h JOIN (SELECT hr.hostel_id,hr.room_number,hostel_room_id,student_id FROM hostel_rooms hr JOIN (SELECT student_id, hostel_room_id, MAX(assigned_on) FROM hostel_room_allocations WHERE vacated_on IS NULL GROUP BY student_id) hra ON hra.hostel_room_id= hr.id) b ON h.id=b.hostel_id');
       /* $allStudentsHostelRoomAllocated =   DB::select('SELECT * FROM hostels h JOIN(SELECT * FROM hostel_floors hf JOIN (SELECT hr.hostel_floor_id,hr.room_number,hostel_room_id,student_id FROM hostel_rooms hr JOIN (SELECT student_id, hostel_room_id, MAX(assigned_on) FROM hostel_room_allocations WHERE vacated_on IS NULL GROUP BY student_id) hra ON hra.hostel_room_id= hr.id) b ON hf.id=b.hostel_floor_id) c ON h.id=c.hostel_id');*/
        $allStudentsHostelRoomAllocated = Hostel::join('hostel_floors as hf','hf.hostel_id','hostels.id')
            ->join('hostel_rooms as hr','hr.hostel_floor_id','hf.id')
            ->join('hostel_room_allocations as hra','hra.hostel_room_id','hr.id')
            /*->where(['hra.vacated_on' => null])*/
            ->latest('hra.created_at')
            ->get(['hostels.*','hf.*','hr.room_number','hra.student_id','hra.price','hra.vacated_on','hra.hostel_room_id']);
        $FinanceModuleAccountFee = FinanceModuleAccountFee::where([
            'module_name' => "Hostel",
            'acc_sess_id' => $this->currentSessionId
        ])->first();
       // dd($allStudentsHostelRoomAllocated);

       /* return view('hostel.hostel-room-allocation',[
                        //'allDept'                           =>      $allDept,
                        'allClasses'                        =>      $allClasses,
                        'show'                              =>      1,
                        'section'                           =>      $request->section,
                        'clas'                              =>      $request->clas,
                        'allClassSections'                  =>      $allClassSections,*/
                        /*'studentFirstName'                  =>      $studentFirstName,
                        'studentLastName'                   =>      $studentLastName,*/
                       /* 'allStudents'                       =>      $allStudents['details'],
                        'retrieveAllHostels'                =>      $retrieveAllHostels,
                        'allStudentsHostelRoomAllocated'    =>      $allStudentsHostelRoomAllocated,
        ]);*/

        return view('hostel.hostel-room-allocation_new',[
            //'allDept'                           =>      $allDept,
            'allClasses'                        =>      $allClasses,
            'show'                              =>      1,
            'section'                           =>      $request->section,
            'clas'                              =>      $request->clas,
            'allClassSections'                  =>      $allClassSections,
            /*'studentFirstName'                  =>      $studentFirstName,
            'studentLastName'                   =>      $studentLastName,*/
            'allStudents'                       =>      $allStudents['details'],
            'retrieveAllHostels'                =>      $retrieveAllHostels,
            'allStudentsHostelRoomAllocated'    =>      $allStudentsHostelRoomAllocated,
            'FinanceModuleAccountFee'           =>      $FinanceModuleAccountFee,
        ]);
    }

    //method to view hostel room page
    public function hostelRoomAllocation(){
       /* $allDept        =   Department::orderBy('name', 'asc')->get();
        $allClasses     =   Clas::orderBy('name','asc')->get();*/
        $allClasses     =   MyHelper::academic("classes",$this->currentSessionId);
        $allCourses  =  MyHelper::academic("courses",$this->currentSessionId);
        $retrieveAllHostels  =   Hostel::where([
            'status'    =>  'active'
        ])->orderby('updated_at','DESC')->get();
     /*   return view('hostel.hostel-room-allocation',[
            //'allDept'      =>      $allDept,
            'allClasses'   =>      $allClasses,
            'allCourses'      =>  $allCourses,
            'show'         =>      0,
        ]); */
        return view('hostel.hostel-room-allocation_new',[
            //'allDept'      =>      $allDept,
            'allClasses'   =>      $allClasses,
            'allCourses'      =>  $allCourses,
            'show'         =>      0,
            'retrieveAllHostels'         =>      $retrieveAllHostels,
        ]);
    }

    //method to update hostel room details
    public function updateHostelRoom(Request $request){
//        dd($request->all());
        $request->validate([
//            'roomNumber'    =>  'required|unique:hostel_rooms,room_number,'.$request->hostelRoomID,
            'hostel'        =>  'required|exists:hostels,id',
            'hostelFloor'   =>  'required|exists:hostel_floors,id',
            'roomType'      =>  'required|exists:room_types,id',
            'beds'          =>  'required|numeric',
            'hostelRoomID'  =>  'required|exists:hostel_rooms,id'
        ]);
        //dd('aa');
        DB::beginTransaction();
        try {
            $updateHostelRoom = HostelRoom::findOrFail($request->hostelRoomID);
            if ($updateHostelRoom) {
                $updateHostelRoom->room_number = $request->roomNumber;
                $updateHostelRoom->hostel_floor_id = $request->hostelFloor;
                $updateHostelRoom->room_type_id = $request->roomType;
                $updateHostelRoom->no_of_beds = $request->beds;
                $updateHostelRoom->price = $request->costPerBed;
                $updateHostelRoom->description = $request->roomDescription;
                if ($updateHostelRoom->update()) {
                    /*$hostelName = Hostel::findOrFail($request->hostel);
                    $hostelFloorNameAndNumber = HostelFloor::findOrFail($request->hostelFloor);
                    $roomTypeName = RoomType::findOrFail($request->roomType);*/

                    HostelRoomBedPriceHistory::where([
                        ['hostel_room_id', '=', $updateHostelRoom->id]
                    ])->delete();

                    foreach ($request->name as $key=>$name) {
                        $saveCostPerBed = new HostelRoomBedPriceHistory;
                        $saveCostPerBed->hostel_room_id = $updateHostelRoom->id;
                        $saveCostPerBed->name = $request->name[$key];
                        $saveCostPerBed->price = $request->cost[$key];
                        $dt = new Carbon();
                        $saveCostPerBed->effective_from = $dt->today();
                        //$saveCostPerBed->effective_from     =   date('Y-m-d',time());
                        //dd($saveCostPerBed);
                        $saveCostPerBed->save();
                    }

                    DB::commit();
                    return redirect()->back()->with("success","Hostel room updated successfully");
                    /*return response()->json([
                        'status' => 'success',
                        'hostelName' => $hostelName->hostel_name,
                        'roomTypeName' => $roomTypeName->room_type,
                        'floorName' => $hostelFloorNameAndNumber->floor_name,
                        'floorNumber' => $hostelFloorNameAndNumber->floor_number,
                    ]);*/
                }
            }
            else {
                return redirect()->back()->with("error","Hostel room doesnot exist");
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with("error",$e);
        }
    }

    //method to view edit hostel room details
    public function editHostelRoom(Request $request){
        $hostelDetails          =   HostelRoom::findOrFail($request->hostelRoomId);
        if ($hostelDetails){
            $latestHostelRoomPrice  =   HostelRoomBedPriceHistory::where([
                'hostel_room_id'=>$request->hostelRoomId
            ])->where('effective_from','<=',now())
                ->orderBy('effective_from','desc')->get();

            //print_r($hostelDetails->hostel_floor_id);

            $retrieveHostelID   =   HostelFloor::findOrFail($hostelDetails->hostel_floor_id);
            $hostelID   =   $retrieveHostelID->hostel_id;

            $retrieveAllHostelFloorBasedOnHostel    =   HostelFloor::where('hostel_id',$hostelID)->get();

            //print_r($retrieveAllHostelFloorBasedOnHostel);

            return response()->json([
                        'status'        =>  'success',
                        'roomNumber'    =>  $hostelDetails->room_number,
                        'hostelID'      =>  $hostelID,
                        'hostelFloorID' =>  $hostelDetails->hostel_floor_id,
                        'roomTypeID'    =>  $hostelDetails->room_type_id,
                        'noOfBeds'      =>  $hostelDetails->no_of_beds,
                        'costPerBed'    =>  $hostelDetails->price,
                        'description'   =>  $hostelDetails->description,
                        'retrieveAllHostelFloorBasedOnHostel'  =>  $retrieveAllHostelFloorBasedOnHostel,
                        'latestHostelRoomPrice'  =>  $latestHostelRoomPrice,
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }

    }

    //method to delete hostel room
    public function deleteHostelRoom(Request $request){
        if(!HostelRoomAllocation::where(['hostel_room_id' => $request->hostelRoomId])->exists()){
             HostelRoom::findOrFail($request->hostelRoomId)->delete();
            return response()->json([
                'message'    =>  'Hostel room deleted successfully',
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'message'    =>  'Hostel room already assign',
                'status'    =>  'error',
            ]);
        }
    }

    //method to save a new hostel room
    public function saveHostelRoom(Request $request){
        //dd($request->all());
        $request->validate([
//            'roomNumber'    =>  'required|unique:hostel_rooms,room_number',
            'hostel'        =>  'required|exists:hostels,id',
            'floorId'       =>  'required|exists:hostel_floors,id',
            'roomType'      =>  'required|exists:room_types,id',
            'beds'          =>  'required|numeric',
            'costPerBed'    =>  'required|numeric'
        ]);
        DB::beginTransaction();
        try {
            $saveHostelRoom = new HostelRoom;
            $saveHostelRoom->room_number        = $request->roomNumber;
            //$saveHostelRoom->hostel_id        =   $request->hostel;
            $saveHostelRoom->hostel_floor_id    = $request->floorId;
            $saveHostelRoom->room_type_id       = $request->roomType;
            $saveHostelRoom->no_of_beds         = $request->beds;
            $saveHostelRoom->price              = $request->costPerBed;
            $saveHostelRoom->description        = $request->roomDescription;
            $saveHostelRoom->save();

            foreach ($request->name as $key=>$name) {
                $saveCostPerBed = new HostelRoomBedPriceHistory;
                $saveCostPerBed->hostel_room_id = $saveHostelRoom->id;
                $saveCostPerBed->name = $request->name[$key];
                $saveCostPerBed->price = $request->cost[$key];
                $dt = new Carbon();
                $saveCostPerBed->effective_from = $dt->today();
                //$saveCostPerBed->effective_from     =   date('Y-m-d',time());
                //dd($saveCostPerBed);
                $saveCostPerBed->save();
            }
            DB::commit();
            return redirect()->back()->with('success',"Hostel room saved successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with("error",$e);
        }
    }

    //method to view all hostel rooms
    public function hostelRoom(){
        $retrieveAllHostelRooms =   DB::table('hostel_rooms as hr')
            ->join('hostel_floors as hf','hf.id','hr.hostel_floor_id')
            ->join('hostels as h','h.id','hf.hostel_id')
            ->join('room_types as rt','rt.id','hr.room_type_id')
            ->where([
                'hf.deleted_at' => null,
                'hr.deleted_at' => null,
                'h.deleted_at' => null,
                'rt.deleted_at' => null,
                ])
            ->select('hf.floor_name as hfname','hf.floor_number as hfnumber','hr.id as hrID','hr.room_number as hostel_room_number','h.hostel_name as hostel_name','rt.room_type as room_type','hr.no_of_beds as no_of_beds','hr.price')
            ->get();
        //dd($retrieveAllHostelRooms);

       /* $latestHostelRoomPrice  = DB::select('select t.hostel_room_id, t.effective_from, t.price from hostel_room_bed_price_histories t inner join (select hostel_room_id, max(effective_from) as MaxDate from hostel_room_bed_price_histories WHERE effective_from<=CURDATE() group by hostel_room_id ) tm on t.hostel_room_id = tm.hostel_room_id and t.effective_from = tm.MaxDate order by hostel_room_id asc');*/
        $latestHostelRoomPrice = HostelRoomBedPriceHistory::where(['deleted_at' => null])->get();

      //  dd($latestHostelRoomPrice);

        $allottedHostelRoom     = DB::select('select hostel_room_id,count(*) as alloted from hostel_room_allocations where vacated_on IS NULL Group by hostel_room_id');


        $retrieveAllHostel  =   Hostel::where([
            'status'    =>  'active'
        ])->get();

        $retrieveAllRoomType  =   RoomType::where([
            'status'    =>  'active'
        ])->get();

        $retrieveHostelRoomPriceHistory =   HostelRoomBedPriceHistory::
                                                    orderBy('effective_from','ASC')
                                                    ->get();

        //dd($retrieveHostelRoomPriceHistory);
        /* return view('hostel.hostel-room',[
                    'retrieveAllHostelRooms'            =>  $retrieveAllHostelRooms,
                    'retrieveAllHostel'                 =>  $retrieveAllHostel,
                    'retrieveAllRoomType'               =>  $retrieveAllRoomType,
                    'latestHostelRoomPrice'             =>  $latestHostelRoomPrice,
                    'allottedHostelRoom'                =>  $allottedHostelRoom,
                    'retrieveHostelRoomPriceHistory'    =>  $retrieveHostelRoomPriceHistory,
        ]); */
        return view('hostel.hostel-room_new',[
            'retrieveAllHostelRooms'            =>  $retrieveAllHostelRooms,
            'retrieveAllHostel'                 =>  $retrieveAllHostel,
            'retrieveAllRoomType'               =>  $retrieveAllRoomType,
            'latestHostelRoomPrice'             =>  $latestHostelRoomPrice,
            'allottedHostelRoom'                =>  $allottedHostelRoom,
            'retrieveHostelRoomPriceHistory'    =>  $retrieveHostelRoomPriceHistory,
        ]);
    }

    //method to delete a room type
    public function deleteRoomType(Request $request){
        if (RoomType::findOrFail($request->roomTypeId)->delete()){
            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    //method to update room type details
    public function updateRoomType(Request $request){
        $retrieveRoomType   =   RoomType::findOrFail($request->roomTypeId);
        if ($retrieveRoomType){
            if ($request->type=="roomtype"){
                $retrieveRoomType->room_type      =   $request->value;
            }
            elseif ($request->type=="roomtypedescription"){
                $retrieveRoomType->description    =   $request->value;
            }
            if ($retrieveRoomType->update()){
                return response()->json([
                    'status'    =>  'success',
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'fail',
                ]);
            }
        }
        else{

        }
    }

    //method to save new room type
    public function saveRoomType(Request $request){
        //dd($request->all());
        $request->validate([
            'roomType'  =>  'required|unique:room_types,room_type'
        ]);
        DB::beginTransaction();
        try {
            $saveNewRoomType  =   new RoomType;
            $saveNewRoomType->room_type     =   $request->roomType;
            $saveNewRoomType->description   =   $request->roomTypeDescription;
            $saveNewRoomType->save();
            DB::commit();
            return redirect()->back()->with('success',"Room type save successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with("error",$e);
        }
    }

    //method to retrieve hostel floors
    public function retrieveHostelFloors(Request $request){
        //dd($request->all());
        $retrieveAllHostelFloors    =   HostelFloor::where([
                'hostel_id' =>  $request->hostelId,
                'status'    =>  'active',
        ])->orderBy('floor_number', 'asc')
            ->get();
        //dd($retrieveAllHostelFloors);
        return response()->json($retrieveAllHostelFloors);
    }

    public function deleteHostelFloor(Request $request){
        //dd($request->all());
        if (!HostelRoom::where('hostel_floor_id',$request->floor_id)->exist()) {
            if (HostelFloor::findOrFail($request->floor_id)->delete()) {
                return response()->json([
                    'status' => 'success',
                    'message' => "Floor deleted successfully"
                ]);
            } else {
                return response()->json([
                    'status' => 'fail',
                    'message' => "Failed to delete Hostel Floor"
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'fail',
                'message' => "Room exist for this hostel floor"
            ]);
        }
    }

    //method to save new hostel floor
    public function saveNewHostelFloor(Request $request){
        //dd($request->all());
        if (HostelFloor::where([
                'hostel_id'     =>  $request->hostelId,
                'floor_name'    =>  $request->floor_name,
                'floor_number'  =>  $request->floor_number,
        ])->exists()){
            //dd('Floor Already Exist');
            return redirect()->back()->with('hostelFloorStatus', 'Floor Already Exist');
        }
        elseif (HostelFloor::where([
            'hostel_id'     =>  $request->hostelId,
            'floor_number'  =>  $request->floor_number,
        ])->exists()){
            //dd('Floor Number Already exist');
            return redirect()->back()->with('hostelFloorStatus','Floor Number Already exist');
        }
        elseif (HostelFloor::where([
            'hostel_id'   =>  $request->hostelId,
            'floor_name'  =>  $request->floor_name,
        ])->exists()){
            //dd('Floor Name Already exist');
            return redirect()->back()->with('hostelFloorStatus','Floor Name Already exist');
        }
        else{
            //dd('All good');
            $newHostelFloor =   new HostelFloor;
            $newHostelFloor->hostel_id      =   $request->hostelId;
            $newHostelFloor->floor_number   =   $request->floor_number;
            $newHostelFloor->floor_name     =   $request->floor_name;
            $newHostelFloor->save();
            return redirect()->back()->with('hostelFloorStatus','Hostel Floor Created Successfully');
        }
    }

    //method to update hostel details
    public function updateHostel(Request $request){
        //dd($request->all());
        $request->validate([
            'hostelName'         =>  'required|unique:hostels,hostel_name,'.$request->editHostelID,
            'hostelType'         =>  'required',
            'hostelAddress'      =>  'required',
            'hostelDescription'  =>  'required',
            'editHostelID'       =>  'required|exists:hostels,id',
        ]);
        //dd('aa');
        DB::beginTransaction();
        try {
            $retrieveHostelDetail = Hostel::findOrFail($request->editHostelID);
            $retrieveHostelDetail->hostel_name  =   $request->hostelName;
            $retrieveHostelDetail->type         =   $request->hostelType;
            $retrieveHostelDetail->address      =   $request->hostelAddress;
            $retrieveHostelDetail->description  =   $request->hostelDescription;
            $retrieveHostelDetail->update();
            DB::commit();
            return redirect()->back()->with('status', 'Hostel updated successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with("error",$e);
        }
    }

    //method to view edit hostel
    public function editHostel(Request $request){
        $retrieveHostelDetail       =       Hostel::findOrfail($request->hostelId);
        if ($retrieveHostelDetail){
            return response()->json([
                'status'             =>  'success',
                'hostelName'         =>  $retrieveHostelDetail->hostel_name,
                'hostelType'         =>  $retrieveHostelDetail->type,
                'hostelAddress'      =>  $retrieveHostelDetail->address,
                'hostelDescription'  =>  $retrieveHostelDetail->description,
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    //method to delete a hostel
    public function deleteHostel(Request $request){
        if (!HostelFloor::where('hostel_id',$request->hostelId)->exists()) {
            if (Hostel::findOrFail($request->hostelId)->delete()) {
                return response()->json([
                    'status' => 'success',
                ]);
            } else {
                return response()->json([
                    'status' => 'fail',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'fail',
                'message' => "Floor exist for this hostel"
            ]);
        }
    }

    //method to save a new hostel
    public function saveHostel(Request $request){
        //dd($request->all());
        $request->validate([
            'hostelName'         =>  'required|unique:hostels,hostel_name',
            'hostelType'         =>  'required',
            'hostelAddress'      =>  'required',
            'hostelDescription'  =>  'required',
        ]);
        DB::beginTransaction();
        try {
            $saveNewHostel  =   new Hostel;
            $saveNewHostel->hostel_name     =   $request->hostelName;
            $saveNewHostel->type            =   $request->hostelType;
            $saveNewHostel->address         =   $request->hostelAddress;
            $saveNewHostel->description     =   $request->hostelDescription;
            $saveNewHostel->save();
            DB::commit();
            return redirect()->back()->with("success","Hostel saved successfully");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with("error",$e);
        }

    }

    public function hostelRoomType(){
        $retrieveAllRoomTypes   =   RoomType::where([
            'status'    =>  'active'
        ])->orderby('updated_at','DESC')->get();

      /*  return view('hostel.roomtype',[
            'retrieveAllRoomTypes'      =>  $retrieveAllRoomTypes,
        ]); */
        return view('hostel.roomtype_new',[
            'retrieveAllRoomTypes'      =>  $retrieveAllRoomTypes,
        ]);
    }

    //method to view all hostels and room types
    public function hostel(){
        $hostelRoomCapacity     =   DB::select('SELECT hf.hostel_id,sum(tot_beds) as tot_beds FROM hostel_floors hf JOIN(select hostel_floor_id,sum(no_of_beds) as tot_beds from hostel_rooms Group BY hostel_floor_id )hr ON hr.hostel_floor_id=hf.id GROUP BY hf.hostel_id order by hf.hostel_id asc');

        $hostelRoomAvailable    =   DB::select('SELECT hf.hostel_id,totAlloted FROM hostel_floors hf JOIN (SELECT hr.hostel_floor_id, alloted AS totAlloted FROM hostel_rooms hr INNER JOIN (SELECT hostel_room_id, COUNT(*) AS alloted FROM hostel_room_allocations WHERE vacated_on IS NULL GROUP BY hostel_room_id) hra ON hr.id = hra.hostel_room_id GROUP BY hr.hostel_floor_id ORDER BY hr.hostel_floor_id ASC ) gg ON hf.id=gg.hostel_floor_id GROUP BY hf.hostel_id ORDER BY hf.hostel_id ASC');

        //dd($hostelRoomAvailable);

        $retrieveAllHostels     =   Hostel::where([
                    'status'    =>  'active'
        ])->orderby('updated_at','DESC')->get();

        $retrieveAllHostelFloors    =   HostelFloor::where([
                         'status'   =>  'active'
        ])->orderby('floor_number','ASC')->get();

        $retrieveAllRoomTypes   =   RoomType::where([
                    'status'    =>  'active'
        ])->orderby('updated_at','DESC')->get();

        /* return view('hostel.hostel-roomtype',[
                    'retrieveAllHostels'        =>  $retrieveAllHostels,
                    'retrieveAllRoomTypes'      =>  $retrieveAllRoomTypes,
                    'hostelRoomCapacity'        =>  $hostelRoomCapacity,
                    'hostelRoomAvailable'       =>  $hostelRoomAvailable,
                    'retrieveAllHostelFloors'   =>  $retrieveAllHostelFloors,
        ]); */
        return view('hostel.hostel-roomtype_new',[
            'retrieveAllHostels'        =>  $retrieveAllHostels,
            'retrieveAllRoomTypes'      =>  $retrieveAllRoomTypes,
            'hostelRoomCapacity'        =>  $hostelRoomCapacity,
            'hostelRoomAvailable'       =>  $hostelRoomAvailable,
            'retrieveAllHostelFloors'   =>  $retrieveAllHostelFloors,
        ]);
    }

    public function searchStudentHostelRoomAllocation(Request $request){
        $searchKey  =   $request->unique_id;
        $currSessId       =   $this->currentSessionId;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];

        $login = Login::where(['unique_id' => $searchKey])->first();
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->unique_id,
                    'user_type'   =>  "student"
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student",$currSessId);
//                        dd($studentsArray);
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
                            $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student",$currSessId);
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
                ->get();

            //  dd($studentFirstNameDFid);
            foreach ($studentFirstNameDFid as $student){
                $students   =   DB::table('admitted_students as ads')
                    ->join('student_inserts as si','ads.id','=','si.student_id')
                    ->where([
                        'ads.deleted_at'    =>  null,
                        'si.deleted_at'    =>  null,
                        'si.dynamic_field_id'    =>  $student->id,
                    ])
                    ->where('value','LIKE',"%{$searchKey}%")
                    ->select('ads.id','si.value')
                    ->get();
            }

//            dd($students);
            foreach ($students as $student) {
                $login = Login::where([
                    'user_type' => "student",
                    'user_id' => $student->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student",$currSessId);
                }
            }
        }
        else{
            dd('other 2');
        }

        $allStudents         =   MyHelper::singleUserDetail( $login->user_id, "student");
        $retrieveAllHostels  =   Hostel::where([
            'status'    =>  'active'
        ])->orderby('updated_at','DESC')->get();

        $retrieveSectionID          =   AdmittedStudent::where([
            'id' => $login->user_id
        ])->first();

        $sectionID          =   Section::findOrFail($retrieveSectionID->section_id);
        //dd($sectionID);
        $allClassSections   =   MyHelper::academic("sections",$this->currentSessionId,$sectionID->classid);
        $allClasses         =   MyHelper::academic("classes",$this->currentSessionId);

        $allStudentsHostelRoomAllocated = Hostel::join('hostel_floors as hf','hf.hostel_id','hostels.id')
            ->join('hostel_rooms as hr','hr.hostel_floor_id','hf.id')
            ->join('hostel_room_allocations as hra','hra.hostel_room_id','hr.id')
            ->where(['hra.vacated_on' => null])
            ->get(['hostels.*','hf.*','hr.room_number','hra.student_id','hra.price']);
//dd($allStudentsHostelRoomAllocated);
        $FinanceModuleAccountFee = FinanceModuleAccountFee::where([
            'module_name' => "Hostel",
            'acc_sess_id' => $this->currentSessionId
        ])->first();

        return view('hostel.hostel-room-allocation_new',[
            //'allDept'                           =>      $allDept,
            'allClasses'                        =>      $allClasses,
            'show'                              =>      2,
            'section'                           =>      $retrieveSectionID->section_id,
            'clas'                              =>      $sectionID->classid,
            'allClassSections'                  =>      $allClassSections,
            'allStudents'                       =>      $allStudents,
            'retrieveAllHostels'                =>      $retrieveAllHostels,
            'allStudentsHostelRoomAllocated'    =>      $allStudentsHostelRoomAllocated,
            'FinanceModuleAccountFee'           =>      $FinanceModuleAccountFee,
        ]);
    }

    public function vacateHostelRoomAllocation(Request $request){
        //dd($request->all());

            $roomCheck = HostelRoomAllocation::where([
                'student_id' => $request->studentID,
                /*'vacated_on'        =>  null*/
            ])->latest()->limit(1)->first();
            $Section = AdmittedStudent::findOrFail($request->studentID);
            if ($roomCheck) {
                $roomCheck->vacated_on = Carbon::parse($request->vacate_date)->format('Y-m-d');
                $roomCheck->update();

            }
            $check = FinanceModuleAccountFee::where([
                'module_name' => "Hostel",
                'acc_sess_id' => $this->currentSessionId
            ])->first();
            if ($check) {
                $keyStd = $request->studentID;
                if ($check->merge == 0) {
                    $fees_id = $check->fees_id;
                    $sinFee = FinanceFee::findOrFail($fees_id);

                    $allHostelInvoices = FinanceInvoice::where([
                        'type' => 'student',
                        'type_id' => $keyStd,
                        'fees_id' => $fees_id
                    ])
                        ->whereDate('invoice_date','>',Carbon::parse($request->vacate_date)->format('Y-m-d'))
                        ->get();

                    foreach ($allHostelInvoices as $inv) {
                        $invoice = FinanceInvoice::findOrFail($inv->id);
                        if ($invoice->tot_paid_amount == 0) {
                            $invoice->delete();
                        }
                    }

                }
            }

        $allStudents         =   MyHelper::allUsers("students",$this->currentSessionId,null,$Section->section_id);
        $retrieveAllHostels  =   Hostel::where([
            'status'    =>  'active'
        ])->orderby('updated_at','DESC')->get();

        $sectionID          =   Section::findOrFail($Section->section_id);
        $allClassSections   =   MyHelper::academic("sections",$this->currentSessionId,$sectionID->classid);
        $allClasses         =   MyHelper::academic("classes",$this->currentSessionId);


        $allStudentsHostelRoomAllocated = Hostel::join('hostel_floors as hf','hf.hostel_id','hostels.id')
            ->join('hostel_rooms as hr','hr.hostel_floor_id','hf.id')
            ->join('hostel_room_allocations as hra','hra.hostel_room_id','hr.id')
            /* ->where(['hra.vacated_on' => null])*/
            ->latest('hra.created_at')
            ->get(['hostels.*','hf.*','hr.room_number','hra.student_id','hra.price','hra.vacated_on','hra.hostel_room_id']);
        //dd($allStudentsHostelRoomAllocated);

        $FinanceModuleAccountFee = FinanceModuleAccountFee::where([
            'module_name' => "Hostel",
            'acc_sess_id' => $this->currentSessionId
        ])->first();
        return view('hostel.hostel-room-allocation_new',[
            'allClasses'                        =>      $allClasses,
            'show'                              =>      1,
            'section'                           =>      $Section->section_id,
            'clas'                              =>      $sectionID->classid,
            'allClassSections'                  =>      $allClassSections,
            'allStudents'                       =>      $allStudents['details'],
            'retrieveAllHostels'                =>      $retrieveAllHostels,
            'allStudentsHostelRoomAllocated'    =>      $allStudentsHostelRoomAllocated,
            'FinanceModuleAccountFee'           =>      $FinanceModuleAccountFee,
        ]);

    }

    public function attendanceSetting(Request $request){
        $allAttendanceStatus    =   AttendanceStatus::where('type','=','hostel')->get();
        $allAttendanceSession   =   ManageSession::where([
            'type'              =>  'hostel',
            'acc_session_id'    =>  $this->currentSessionId
        ])->get();
        $manageAttendance       =   ManageAttendance::where([
            'type'  =>  'hostel',
            'acc_session_id'    =>  $this->currentSessionId
        ])->first();


        return view('hostel.attendance-manage',[
            'allAttendanceStatus'    =>  $allAttendanceStatus,
            'allAttendanceSession'   =>  $allAttendanceSession,
            'manageAttendance'       =>  $manageAttendance,
            'type'                   =>  'hostel'
        ]);
    }

    public function hostelAttendance(Request $request){
        $Hostel = Hostel::where(['status' => "active"])->get();

        return view('hostel.hostel-attendance',[
            'Hostel'  =>  $Hostel,
        ]);
    }

    public function StudentHostelAttendance(Request $request){
       // dd($request->hid);
        $attendanceDate =   Carbon::now()->format('Y-m-d');
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "hostel"
        ])->first();
        $allSessions                =   ManageSession::where("type",'=',"hostel")->get();

        return view('hostel.student-list-hostel-attendance',[
            'attendanceDate'  =>  $attendanceDate,
            'findManageAttendance'  =>  $findManageAttendance,
            'allSessions'  =>  $allSessions,
            'sessionID'    =>  0,
            'hid'  =>   $request->hid,
            'show'  =>   0,
        ]);
    }

    public function retrieveStudentHostelAttendance(Request $request){
       // dd($request->attendance_session);
        if($request->hid) {
            $HostelFloor = HostelFloor::where(['hostel_id' => $request->hid])->first();
        }
        if($HostelFloor) {
            $hostel_rooms = HostelRoom::where(['hostel_floor_id' => $HostelFloor->id])->first();
        }
        $Students = [];
        if($hostel_rooms) {
            $Students = HostelRoomAllocation::where([
                'hostel_room_id' => $hostel_rooms->id,
                'vacated_on' => null
            ])->get();
        }

       // dd($Students);
        $findAllAttendanceStatus    =   AttendanceStatus::where('type','=',"hostel")->get();
        $holiday    =   MyHelper::checkHoliday(Carbon::parse($request->attendanceDate)->format('Y-m-d'));

        if ($request->attendance_session==0) {
            $allStudentsAttendance = DB::table('hostel_attendances as ha')
                ->join('attendance_statuses as as', 'ha.attendance_status_id', 'as.id')
                ->where([
                    ['ha.acc_sess_id', '=', $this->currentSessionId],
                    ['ha.attendance_date', '=', Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ['ha.deleted_at', '=', null],
                    ['ha.attendance_session_id','=',null],
                    ['as.deleted_at', '=', null]
                ])
                ->select('ha.attendance_status_id','ha.attendance_time','ha.attendance_time_two', 'as.status_code', 'as.status_color', 'ha.attendance_for')
                ->get();
            $allStudentsAttendanceTwo = DB::table('hostel_attendances as ha')
                ->join('attendance_statuses as as', 'ha.attendance_status_two_id', 'as.id')
                ->where([
                    ['ha.acc_sess_id', '=', $this->currentSessionId],
                    ['ha.attendance_date', '=', Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ['ha.deleted_at', '=', null],
                    ['ha.attendance_session_id','=',null],
                    ['as.deleted_at', '=', null]
                ])
                ->select('ha.attendance_status_two_id', 'as.status_code', 'as.status_color', 'ha.attendance_for','ha.attendance_time','ha.attendance_time_two')
                ->get();
        }
        else if ($request->attendance_session!=0){
            $allStudentsAttendance = DB::table('hostel_attendances as ha')
                ->join('attendance_statuses as as', 'ha.attendance_status_id', 'as.id')
                ->where([
                    ['ha.acc_sess_id', '=', $this->currentSessionId],
                    ['ha.attendance_date', '=', Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ['ha.deleted_at', '=', null],
                    ['ha.attendance_session_id','=',$request->attendance_session],
                    ['as.deleted_at', '=', null]
                ])
                ->select('ha.attendance_status_id', 'as.status_code', 'as.status_color', 'ha.attendance_for','ha.attendance_time','ha.attendance_time_two')
                ->get();

            $allStudentsAttendanceTwo = DB::table('hostel_attendances as ha')
                ->join('attendance_statuses as as', 'ha.attendance_status_two_id', 'as.id')
                ->where([
                    ['ha.acc_sess_id', '=', $this->currentSessionId],
                    ['ha.attendance_date', '=', Carbon::parse($request->attendanceDate)->format('Y-m-d')],
                    ['ha.deleted_at', '=', null],
                    ['ha.attendance_session_id','=',$request->attendance_session],
                    ['as.deleted_at', '=', null]
                ])
                ->select('ha.attendance_status_two_id', 'as.status_code', 'as.status_color', 'ha.attendance_for','ha.attendance_time','ha.attendance_time_two')
                ->get();
        }
//dd($allStudentsAttendance);
        $attendanceDate =   Carbon::parse($request->attendanceDate)->format('Y-m-d');
        $findManageAttendance       =   ManageAttendance::where([
            'acc_session_id'    =>  $this->currentSessionId,
            'type'  =>  "hostel"
        ])->first();
        $allSessions                =   ManageSession::where("type",'=',"hostel")->get();

        return view('hostel.student-list-hostel-attendance',[
            'Students'  =>  $Students,
            'findAllAttendanceStatus'  =>  $findAllAttendanceStatus,
            'holiday'  =>  $holiday,
            'allStudentsAttendance'  =>  $allStudentsAttendance,
            'allStudentsAttendanceTwo'  =>  $allStudentsAttendanceTwo,
            'attendanceDate'  =>  $attendanceDate,
            'findManageAttendance'  =>  $findManageAttendance,
            'allSessions'  =>  $allSessions,
            'sessionID'  =>  $request->attendance_session,
            'hid'  =>   $request->hid,
            'show'  =>   1,
        ]);
    }

    public function updateEachStudentHostelAttendance(Request $request){
       // dd($request->all());
        $findAllAttendanceStatus    =   AttendanceStatus::where('type','=',"hostel")->get();

        if ($request->sessionID==0){
            $login  =   Login::where([
                'user_type' =>  "student",
                'user_id' =>  $request->studentID,
            ])->first();
            $findStudentAttendance=HostelAttendance::where([
                ['attendance_for',      '=',    $login->id],
                ['attendance_session_id',      '=',    null],
                ['acc_sess_id',      '=',    $this->currentSessionId],
                ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();

           //     dd($findStudentAttendance);
            $check  =   0;
            $done   =   0;
            foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                if ($check==1){
                    $findStudentAttendance->attendance_status_id = $singleAttendanceStatus->id;
                    $findStudentAttendance->attendance_time      =   Carbon::now();
                    $findStudentAttendance->update();
                    $done++;
                }
                if ($findStudentAttendance) {
                    if ($singleAttendanceStatus->id == $findStudentAttendance->attendance_status_id) {
                        $check++;
                    }
                }
                else{
                    $done   =   0;
                }
            }
            if ($done==0) {
                $findFirstAttendanceStatus = AttendanceStatus::where([
                    'type' => 'hostel'
                ])->first();
                if ($findStudentAttendance) {
                    $findStudentAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                    $findStudentAttendance->attendance_time = Carbon::now();
                    $findStudentAttendance->update();
                } else {
                    //new attendance

                    $findStudentAttendance = new HostelAttendance();
                    $findStudentAttendance->acc_sess_id = $this->currentSessionId;
                    $findStudentAttendance->attendance_date = Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $findStudentAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                    $findStudentAttendance->attendance_time = Carbon::now();
                    $findStudentAttendance->attendance_for = $login->id;
                    $findStudentAttendance->attendance_by = Auth::id();
                    $findStudentAttendance->framework = "laravel";
                    $findStudentAttendance->save();

                }
            }
            $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStudentAttendance->attendance_status_id);
            return response()->json([
                'status'            =>   'success',
                'studentID'         =>   $request->studentID,
                'statusCode'        =>   $findStatusCodeAndColor->status_code,
                'statusColor'       =>   $findStatusCodeAndColor->status_color,
            ]);
        }
        else if ($request->sessionID!=0){
            $login  =   Login::where([
                'user_type' =>  "student",
                'user_id' =>  $request->studentID,
            ])->first();
            $findStudentAttendance=HostelAttendance::where([
                ['attendance_for',      '=',    $login->id],
                ['attendance_session_id',      '=',    $request->sessionID],
                ['acc_sess_id',      '=',    $this->currentSessionId],
                ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();
            $check  =   0;
            $done   =   0;
            foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                if ($check==1){
                    $findStudentAttendance->attendance_status_id = $singleAttendanceStatus->id;
                    $findStudentAttendance->attendance_time      =   Carbon::now();
                    $findStudentAttendance->update();
                    $done++;
                }
                if ($findStudentAttendance) {
                    if ($singleAttendanceStatus->id == $findStudentAttendance->attendance_status_id) {
                        $check++;
                    }
                }
            }
            if ($done==0){
                $findFirstAttendanceStatus=AttendanceStatus::where([
                    'type' => 'hostel'
                ])->first();
                if ($findStudentAttendance) {
                    $findStudentAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                    $findStudentAttendance->attendance_time = Carbon::now();
                    $findStudentAttendance->update();
                } else {
                    //new attendance

                    $findStudentAttendance = new HostelAttendance();
                    $findStudentAttendance->acc_sess_id = $this->currentSessionId;
                    $findStudentAttendance->attendance_date = Carbon::parse($request->attendanceDate)->format('Y-m-d');
                    $findStudentAttendance->attendance_status_id = $findFirstAttendanceStatus->id;
                    $findStudentAttendance->attendance_session_id = $request->sessionID;
                    $findStudentAttendance->attendance_time = Carbon::now();
                    $findStudentAttendance->attendance_for = $login->id;
                    $findStudentAttendance->attendance_by = Auth::id();
                    $findStudentAttendance->framework = "laravel";
                    $findStudentAttendance->save();

                }
            }
            $findStatusCodeAndColor=AttendanceStatus::findOrFail($findStudentAttendance->attendance_status_id);
            return response()->json([
                'status'            =>   'success',
                'studentID'         =>   $request->studentID,
                'statusCode'        =>   $findStatusCodeAndColor->status_code,
                'statusColor'       =>   $findStatusCodeAndColor->status_color,
            ]);
        }
        else{
            dd("other");
        }
    }

    public function updateEachStudentHostelAttendanceTwo(Request $request){
       // dd($request->all());
        $findAllAttendanceStatus    =   AttendanceStatus::where('type','=',"hostel")->get();

        if ($request->sessionID==0){
            $login  =   Login::where([
                'user_type' =>  "student",
                'user_id' =>  $request->studentID,
            ])->first();
            $findStudentAttendanceNew = HostelAttendance::where([
                ['attendance_for',      '=',    $login->id],
                ['attendance_session_id',      '=',    null],
                ['acc_sess_id',      '=',    $this->currentSessionId],
                ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();
            $findAttendance = HostelAttendance::where([
                ['attendance_for',      '=',    $login->id],
                ['attendance_session_id',      '=',    null],
                ['acc_sess_id',      '=',    $this->currentSessionId],
                ['attendance_date', '=',   Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();

           //     dd($findStudentAttendance);
            $check  =   0;
            $done   =   0;
            foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                if ($check==1){
                    $findStudentAttendanceNew->attendance_status_two_id = $singleAttendanceStatus->id;
                    $findStudentAttendanceNew->attendance_time_two      =   Carbon::now();
                    $findStudentAttendanceNew->attendance_time      =   $findAttendance->attendance_time;
                    $findStudentAttendanceNew->update();
                    $done++;
                }
                if ($findStudentAttendanceNew) {
                    if ($singleAttendanceStatus->id == $findStudentAttendanceNew->attendance_status_two_id) {
                        $check++;
                    }
                }
                else{
                    $done   =   0;
                }
            }
            if ($done==0) {
                $findFirstAttendanceStatus = AttendanceStatus::where([
                    'type' => 'hostel'
                ])->first();
                if ($findStudentAttendanceNew) {
                    $findStudentAttendanceNew->attendance_status_two_id = $findFirstAttendanceStatus->id;
                    $findStudentAttendanceNew->attendance_time_two = Carbon::now();
                    $findStudentAttendanceNew->attendance_time      =   $findAttendance->attendance_time;
                    $findStudentAttendanceNew->update();
                }
            }
            $findStatusCodeAndColor =   AttendanceStatus::findOrFail($findStudentAttendanceNew->attendance_status_two_id);
            return response()->json([
                'status'            =>   'success',
                'studentID'         =>   $request->studentID,
                'statusCode'        =>   $findStatusCodeAndColor->status_code,
                'statusColor'       =>   $findStatusCodeAndColor->status_color,
            ]);
        }
        else if ($request->sessionID!=0){
            $login  =   Login::where([
                'user_type' =>  "student",
                'user_id' =>  $request->studentID,
            ])->first();
            $findStudentAttendanceNew = HostelAttendance::where([
                ['attendance_for',      '=',    $login->id],
                ['attendance_session_id',      '=',    $request->sessionID],
                ['acc_sess_id',      '=',    $this->currentSessionId],
                ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();
            $findAttendance = HostelAttendance::where([
                ['attendance_for',      '=',    $login->id],
                ['attendance_session_id',      '=',    $request->sessionID],
                ['acc_sess_id',      '=',    $this->currentSessionId],
                ['attendance_date', '=',    Carbon::parse($request->attendanceDate)->format('Y-m-d')],
            ])->first();
           // dd($findStudentAttendance);
            $check  =   0;
            $done   =   0;
            foreach ($findAllAttendanceStatus as $singleAttendanceStatus){
                if ($check==1){
                    $findStudentAttendanceNew->attendance_status_two_id = $singleAttendanceStatus->id;
                    $findStudentAttendanceNew->attendance_time_two      =   Carbon::now();
                    $findStudentAttendanceNew->attendance_time      =   $findAttendance->attendance_time;
                    $findStudentAttendanceNew->update();
                    $done++;
                }
                if ($findStudentAttendanceNew) {
                    if ($singleAttendanceStatus->id == $findStudentAttendanceNew->attendance_status_two_id) {
                        $check++;
                    }
                }
            }
            if ($done==0){
                $findFirstAttendanceStatus=AttendanceStatus::where([
                    'type' => 'hostel'
                ])->first();
                if ($findStudentAttendanceNew) {
                    $findStudentAttendanceNew->attendance_status_two_id = $findFirstAttendanceStatus->id;
                    $findStudentAttendanceNew->attendance_time_two = Carbon::now();
                    $findStudentAttendanceNew->attendance_time      =   $findAttendance->attendance_time;
                    $findStudentAttendanceNew->update();
                }
            }
            $findStatusCodeAndColor=AttendanceStatus::findOrFail($findStudentAttendanceNew->attendance_status_two_id);
            return response()->json([
                'status'            =>   'success',
                'studentID'         =>   $request->studentID,
                'statusCode'        =>   $findStatusCodeAndColor->status_code,
                'statusColor'       =>   $findStatusCodeAndColor->status_color,
            ]);
        }
        else{
            dd("other");
        }
    }

}

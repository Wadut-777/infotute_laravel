<?php

namespace App\Http\Controllers\Transport;

use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\Clas;
use App\models\Department;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceModuleAccountFee;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Transport\Driver;
use App\models\Transport\PaymentBusFare;
use App\models\Transport\Vehicle;
use App\models\Transport\VehicleRoute;
use App\models\Transport\VehicleRouteStoppage;
use App\Services\MyHelper;
use Carbon\Carbon;
use Hashids\Hashids;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class TransportController extends Controller{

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
            return $next($request);
        });
    }

    public function payAllBusFees($sid,Request $request){
        //dd($request->all());
        foreach ($request->pay as $month => $amt){
            //dd($amt);
            $payBusFare = new PaymentBusFare;
            $payBusFare->student_id         =   $request->studentId;
            $payBusFare->amount             =   $amt;
            $payBusFare->paid_for_month     =   $month;
            $payBusFare->save();
        }
        return redirect()->back()->with('success','Payment Successful');
    }

    public function studentTransportFee($id){
        $busFees    =   DB::table('admitted_students as as')
                                ->join('vehicle_route_stoppages as vrs','vrs.id','=','as.stoppage_id')
                                ->where('as.id',$id)
                                ->select('*')
                                ->first();
        //dd($busFees);
        if ($busFees==null){
            return redirect()->back()->with('error','Vechicle not allocated');
        }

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

        $busFeesPaid  =  PaymentBusFare::where('student_id',$id)->get();
        //dd($busFeesPaid);

    /*    return view('transport.student-transport-fee',[
                    'studentFirstName'           =>   $studentFirstName->value,
                    'studentLastName'            =>   $studentLastName->value,
                    'studentRollSectionSubject'  =>   $studentRollSectionSubject,
                    'studentId'                  =>   $id,
                    'busFees'                    =>   $busFees,
                    'month'                      =>   1,
                    'busFeesPaid'                =>   $busFeesPaid,
                    'sid'                        =>   $id,
        ]);   */
        return view('transport.student-transport-fee_new',[
            'studentFirstName'           =>   $studentFirstName->value,
            'studentLastName'            =>   $studentLastName->value,
            'studentRollSectionSubject'  =>   $studentRollSectionSubject,
            'studentId'                  =>   $id,
            'busFees'                    =>   $busFees,
            'month'                      =>   1,
            'busFeesPaid'                =>   $busFeesPaid,
            'sid'                        =>   $id,
        ]);
    }

    public function payBusRouteFare(Request $request){
        //print_r($request->all());
        if (PaymentBusFare::where([
                    'student_id'      =>  $request->studentId,
                    'paid_for_month'  =>  $request->monthYear,
        ])->exists()){
            return response()->json([
                'status'    =>  'exist'
            ]);
        }
        else{
                $payBusFare =   new PaymentBusFare;
                $payBusFare->student_id     =   $request->studentId;
                $payBusFare->amount         =   $request->price;
                $payBusFare->paid_for_month =   $request->monthYear;
                if ($payBusFare->save()){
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
    }

    public function getStudentsBusFare(Request $request){
        //dd($request->all());
        //$allDept       =   Department::where('status','active')->orderBy('name','ASC')->get();
        $allClasses    =   MyHelper::academic('classes',$this->currentSessionId);
        //$allClasses    =   Clas::where('status','active')->orderBy('name','ASC')->get();
        $selectedClassSections  =   MyHelper::academic('sections',$this->currentSessionId,$request->clas);
        /*$selectedClassSections  =   Section::where([
                    'status'    =>  'active',
                    'classid'   =>  $request->clas,
        ])->get();*/

        $allStudents            =   AdmittedStudent::where('section_id',$request->section)->get();
        $studentGroupTypeID     =   GroupType::where('group_type', 'student')->first();
        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                                    ->where('df.field_id', 'student_first_name')
                                    ->select('df.id')
                                    ->first();

        $studentFirstName       =   DB::table('admitted_students as ads')
                                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                                    ->where('dynamic_field_id', $studentFirstNameDFid->id)
                                    ->where('section_id', $request->section)
                                    ->select('si.student_id', 'si.value','ads.stoppage_id')
                                    ->get();

        $studentLastNameDFid    =   DB::table('dynamic_groups as dg')
                                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                                    ->where('df.field_id', 'student_last_name')
                                    ->select('df.id')
                                    ->first();

        /*$selectedDate           =   "$request->year"."-"."$request->months"."-31";
        $selectedMonthYear      =   "$request->year"."-"."$request->months";*/

        $studentLastName        =   DB::table('admitted_students as ads')
                                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                                    ->where('dynamic_field_id','=', $studentLastNameDFid->id)
                                    ->where('section_id', $request->section)
                                    ->select('si.student_id','si.value')
                                    ->get();

        /*$busFarePaid            =   DB::table('admitted_students as ads')
                                    ->join('payment_bus_fares as pbf', 'ads.id', 'pbf.student_id')
                                    ->where('pbf.paid_for_month','=',$selectedMonthYear)
                                    ->select('student_id')
                                    ->get();*/
        //dd($busFarePaid);

      /*  return view('transport.pay-bus-fare',[
                        'show'                   =>  1,
                        //'allDept'                =>  $allDept,
                        'allClasses'             =>  $allClasses,
                        'selectedClassSections'  =>  $selectedClassSections,
                        'selectedClass'          =>  $request->clas,
                        'selectedSection'        =>  $request->section,
                        'studentFirstName'       =>  $studentFirstName,
                        'studentLastName'        =>  $studentLastName,
                        'allStudents'            =>  $allStudents,  */
                        /*'selectedYear'           =>  $request->year,
                        'selectedMonth'          =>  $request->months,
                        'busFarePaid'            =>  $busFarePaid,*/
    //    ]);
        return view('transport.pay-bus-fare_new',[
            'show'                   =>  1,
            //'allDept'                =>  $allDept,
            'allClasses'             =>  $allClasses,
            'selectedClassSections'  =>  $selectedClassSections,
            'selectedClass'          =>  $request->clas,
            'selectedSection'        =>  $request->section,
            'studentFirstName'       =>  $studentFirstName,
            'studentLastName'        =>  $studentLastName,
            'allStudents'            =>  $allStudents,
            /*'selectedYear'           =>  $request->year,
            'selectedMonth'          =>  $request->months,
            'busFarePaid'            =>  $busFarePaid,*/
        ]);
    }

    public function payBusFare(){
        /*$allDept       =   Department::where('status','active')->orderBy('name','ASC')->get();
        $allClasses    =   Clas::where('status','active')->orderBy('name','ASC')->get();*/
        $allClasses     =   MyHelper::academic("classes",$this->currentSessionId);
        $allCourses  =  MyHelper::academic("courses",$this->currentSessionId);
      /*  return view('transport.pay-bus-fare',[
                    'show'          =>  0,
                    //'allDept'       =>  $allDept,
                    'allClasses'    =>  $allClasses,
                    'allCourses'    =>  $allCourses,
                    //'selectedMonth' =>  1,
        ]); */
        return view('transport.pay-bus-fare_new',[
            'show'          =>  0,
            //'allDept'       =>  $allDept,
            'allClasses'    =>  $allClasses,
            'allCourses'    =>  $allCourses,
            //'selectedMonth' =>  1,
        ]);
    }

    public function allocateBus(Request $request){
        //dd($request->all());
        if ($request->student){
            //dd($request->all());
            $status  =   0;
            foreach ($request->student as $key=>$value){
                if (AdmittedStudent::where([
                        'id'          =>  $key,
                        'vehicle_id'  =>  $value,
                ])->exists()){
                    $updateAllocateDate =   AdmittedStudent::findOrFail($key);
                    foreach ($request->allocateDate as $dKey=>$dValue){
                        if ($dKey==$key){
                            $updateAllocateDate->vehicle_alloted_on  =  $dValue;
                        }
                    }
                    $updateAllocateDate->update();
                    $status =   1;
                }
                else{
                    $check  =   collect(DB::select('SELECT v.id,v.seats,alloted from vehicles v join (SELECT vehicle_id,COUNT(vehicle_id) AS alloted from admitted_students ads WHERE vehicle_id=:vid ) dd ON v.id=dd.vehicle_id',['vid'=>$value]))->first();
                    //dd($check);
                    //dd($check->seats-$check->alloted);
                    if ($check==null){
                        //zero allocation
                        $retrieveStudent  =  AdmittedStudent::findOrFail($key);
                        //if ($retrieveStudent->vehicle_id==null){
                            foreach ($request->allocateDate as $dKey=>$dValue){
                                if ($dKey==$key){
                                    $retrieveStudent->vehicle_alloted_on  =  $dValue;
                                }
                            }
                        //}
                        $retrieveStudent->vehicle_id  =  $value;
                        $retrieveStudent->update();
                        $status =   1;
                    }
                    elseif ($check<>null){

                        if (($check->seats-$check->alloted)>0){
                            //dd('1');
                            //can allocate
                            $retrieveStudent  =  AdmittedStudent::findOrFail($key);
                            //if ($retrieveStudent->vehicle_id==null){
                                foreach ($request->allocateDate as $dKey=>$dValue){
                                    if ($dKey==$key){
                                        $retrieveStudent->vehicle_alloted_on  =  $dValue;
                                    }
                                }
                            //}
                            $retrieveStudent->vehicle_id  =  $value;
                            $retrieveStudent->update();
                            $status =   1;
                        }
                        else{
                            //zero remaining
                            $status =   0 ;
                        }
                    }
                }
            }
            if ($status==0){
                return redirect()->back()->with('error','Some Bus Capacity is Full');
            }
            elseif ($status==1){
                return redirect()->back()->with('success','Bus Allocated');
            }
        }
        else{
            return redirect()->back()->with('error','Please Select Bus For Atleast One Student');
        }
    }

    public function getStudentsBus(Request $request){
        //dd($request->all());
        $allStudents   =   AdmittedStudent::where('section_id',$request->section)->get();
        $allDept       =   Department::where('status','active')->orderBy('name','ASC')->get();
        $allClasses    =   Clas::where('status','active')->orderBy('name','ASC')->get();
        $selectedClassSections  =   Section::where([
                    'status'    =>  'active',
                    'classid'   =>  $request->clas,
        ])->get();

        $studentGroupTypeID     =   GroupType::where('group_type', 'student')->first();
        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                                    ->where('df.field_id', 'student_first_name')
                                    ->select('df.id')
                                    ->first();

        $studentFirstName = DB::table('admitted_students as ads')
                                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                                    ->where('dynamic_field_id', $studentFirstNameDFid->id)
                                    ->where('section_id', $request->section)
                                    ->select('si.student_id', 'si.value','ads.stoppage_id')
                                    ->get();

        $studentCanAllotVehicle   =   DB::table('admitted_students as ads')
                                    ->join('vehicle_route_stoppages as vrs', 'vrs.id', '=','ads.stoppage_id')
                                    ->join('vehicle_routes as vr', 'vr.id', '=','vrs.vehicle_route_id')
                                    ->join('vehicles as v', 'v.vehicle_route_id', '=','vr.id')
                                    ->where('ads.section_id', $request->section)
                                    ->select('ads.id as studentId','v.number as vnumber','v.id as vId','v.seats as vSeats')
                                    ->get();

        $studentLastNameDFid = DB::table('dynamic_groups as dg')
                                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
                                    ->where('dg.group_type_id', $studentGroupTypeID->id)
                                    ->where('df.field_id', 'student_last_name')
                                    ->select('df.id')
                                    ->first();

        $studentLastName = DB::table('admitted_students as ads')
                                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
                                    ->leftJoin('vehicle_route_stoppages as vrs', 'vrs.id', 'ads.stoppage_id')
                                    ->where('dynamic_field_id', $studentLastNameDFid->id)
                                    ->where('section_id', $request->section)
                                    ->select('si.student_id', 'si.value','ads.stoppage_id','ads.vehicle_id','vrs.price')
                                    ->get();

        $allRoutes          =   VehicleRoute::where('status','active')->get();
        $allRouteStoppage   =   VehicleRouteStoppage::get();

        $allocatedBusSeat   =   DB::select('SELECT vehicle_id,COUNT(vehicle_id) AS alloted FROM admitted_students WHERE vehicle_id IS NOT NULL group By vehicle_id');


     //   dd($studentFirstName, $studentLastName);
        /* return view('transport.allocate-bus',[
                        'show'                      =>  1,
                        'allDept'                   =>  $allDept,
                        'allClasses'                =>  $allClasses,
                        'selectedClassSections'     =>  $selectedClassSections,
                        'selectedClass'             =>  $request->clas,
                        'selectedSection'           =>  $request->section,
                        'studentFirstName'          =>  $studentFirstName,
                        'studentLastName'           =>  $studentLastName,
                        'allRoutes'                 =>  $allRoutes,
                        'allRouteStoppage'          =>  $allRouteStoppage,
                        'studentCanAllotVehicle'    =>  $studentCanAllotVehicle,
                        'allocatedBusSeat'          =>  $allocatedBusSeat,
                        'allStudents'               =>  $allStudents,
        ]);  */
        return view('transport.allocate-bus_new',[
            'show'                      =>  1,
            'allDept'                   =>  $allDept,
            'allClasses'                =>  $allClasses,
            'selectedClassSections'     =>  $selectedClassSections,
            'selectedClass'             =>  $request->clas,
            'selectedSection'           =>  $request->section,
            'studentFirstName'          =>  $studentFirstName,
            'studentLastName'           =>  $studentLastName,
            'allRoutes'                 =>  $allRoutes,
            'allRouteStoppage'          =>  $allRouteStoppage,
            'studentCanAllotVehicle'    =>  $studentCanAllotVehicle,
            'allocatedBusSeat'          =>  $allocatedBusSeat,
            'allStudents'               =>  $allStudents,
        ]);
    }

    public function studentBusAllocation(){
        /*$allDept       =   Department::where('status','active')->orderBy('name','ASC')->get();
        $allClasses    =   Clas::where('status','active')->orderBy('name','ASC')->get();*/
        $allClasses     =   MyHelper::academic("classes",$this->currentSessionId);
        $allCourses  =  MyHelper::academic("courses",$this->currentSessionId);
      /*  return view('transport.allocate-bus',[
            'show'          =>  0,
            //'allDept'       =>  $allDept,
            'allClasses'    =>  $allClasses,
            'allCourses'    =>  $allCourses,
        ]); */
        return view('transport.allocate-bus_new',[
            'show'          =>  0,
            //'allDept'       =>  $allDept,
            'allClasses'    =>  $allClasses,
            'allCourses'    =>  $allCourses,
        ]);
    }

    public function allocateStoppage(Request $request){
        DB::beginTransaction();
        try {
            if(count($request->student) == 1){
                $fees_start_date    =   $request->fees_start_date;
            }
            else{
                $fees_start_date    =   $request->start_date;
            }
            if ($request->student) {
//            dd($request->all());
                foreach ($request->student as $keyStd => $value) {
                    /* if (!AdmittedStudent::where([
                             'id'            =>  $keyStd,
                             'stoppage_id'   =>  $value,
                     ])->exists()){*/
//                    dd('bb');
                    $retrieveStudent = AdmittedStudent::findOrFail($keyStd);
                    $retrieveStudent->stoppage_id = $value;
                    $retrieveStudent->update();

                    $check = FinanceModuleAccountFee::where([
                        'module_name' => "Transport",
                        'acc_sess_id' => $this->currentSessionId
                    ])->first();
//                    dd($check);
                    if ($check) {
                        $stoppage = VehicleRouteStoppage::findOrFail($value, ['price']);
                        $stp_amt = $stoppage->price;
                        $noOfFees = $check->nooffees;
                        $interval = $check->interval;
                        if ($check->merge == 0) {
                            $fees_id = $check->fees_id;
                            if ($fees_id==null||$fees_id=="") {
                                //   dd('diff');
                                //all transport with under different fees :start

                                $allTransportFees = DB::table('finance_fees as ff')
                                    ->join('finance_fees_types as fft', 'ff.fees_type', '=', 'fft.id')
                                    ->where([
                                        'ff.status' => 'active',
                                        'ff.acc_session_id' => $this->currentSessionId,
                                        'fft.fees_type' => "Transport",
                                        'ff.deleted_at' => null,
                                        'fft.deleted_at' => null,
                                    ])
                                    ->where('invoice_date','>=',$fees_start_date)
                                    ->select('ff.*', 'fft.fees_type as fees_type_name')
                                    ->get();

                                foreach ($allTransportFees as $tf){
                                    $fees_tot   =   MyHelper::getFeesTotal($tf->id);
                                    //admission & monthly
                                    $invoice = FinanceInvoice::where([
                                        'fees_id' => $tf->id,
                                        'type' => "student",
                                        'type_id' => $keyStd,
//                                        'tot_paid_amount'   =>  0
                                    ])->first();
                                    if (!$invoice){
                                        $dy_invoice_id = MyHelper::invoiceIdForAll();
                                        $newInvoice = new FinanceInvoice;
                                        $newInvoice->fees_id = $tf->id;
                                        $newInvoice->fees_name = $tf->fees_name;
                                        $newInvoice->invoice_id = $dy_invoice_id;
                                        $newInvoice->type = "student";
                                        $newInvoice->type_id = $keyStd;
                                        $newInvoice->invoice_date = $tf->invoice_date;
                                        $newInvoice->due_date = $tf->due_date;
                                        $newInvoice->discount_label = $tf->discount_label;
                                        $newInvoice->discount_qty = $tf->discount_qty;
                                        $newInvoice->discount_type = $tf->discount_type;
                                        if ($fees_tot==0){
                                            //monthly : different stoppage amount
                                            $newInvoice->tot_amount = $stp_amt * $interval;
                                            $newInvoice->grand_total = $stp_amt * $interval;
                                        }
                                        elseif($fees_tot>0){
                                            //admission (same for all)
                                            $newInvoice->tot_amount = $fees_tot;
                                            $newInvoice->grand_total = $fees_tot;
                                        }
                                        else{

                                        }

                                        $newInvoice->tot_paid_amount = 0;
                                        $newInvoice->grand_discount = 0;
                                        $newInvoice->grand_tax = 0;
                                        $newInvoice->save();
                                        //$invoiceGeneratedCount++;

                                        // invoice item start
                                        $feesItems = FinanceFeeItem::where([
                                            'fees_id' => $tf->id
                                        ])->get();
                                        foreach ($feesItems as $key => $single_item) {
                                            $newItem = new FinanceInvoiceItem;
                                            $newItem->invoice_id = $newInvoice->id;
                                            $newItem->item_name = $single_item->item_name;
                                            $newItem->item_description = $single_item->item_description;
                                            if ($fees_tot==0){
                                                $newItem->rate = $stp_amt * $interval;
                                                $newItem->qty = 1;
                                                $newItem->original_tot = $stp_amt;
                                                $newItem->tot_amt = $stp_amt;
                                            }
                                            elseif($fees_tot>0){
                                                $newItem->rate = $fees_tot;
                                                $newItem->qty = 1;
                                                $newItem->original_tot = $fees_tot;
                                                $newItem->tot_amt = $fees_tot;
                                            }
                                            else{

                                            }

                                            $newItem->fees_item_id = $single_item->id;
                                            $newItem->save();


                                        }
                                    }
                                    else{
                                        //if exists update

                                        /*if ($fees_tot==0){

                                        }
                                        elseif($fees_tot>0){

                                        }
                                        else{

                                        }*/
                                        if ($invoice->tot_paid_amount==0) {
                                            if ($fees_tot == 0) {
                                                $tot = $stp_amt * $interval;
//                                        if ($check_item->tot_amt!==$tot) {
                                                $inv_item = FinanceInvoice::join('finance_invoice_items as fii', 'finance_invoices.id', 'fii.invoice_id')
                                                    ->where([
                                                        'fii.invoice_id' => $invoice->id,
                                                        'finance_invoices.deleted_at' => null,
                                                        'fii.deleted_at' => null,
                                                    ])
                                                    ->whereDate('finance_invoices.invoice_date', '>', Carbon::now())
                                                    ->first();
                                                if ($inv_item) {
//                                                dd($inv_item);
                                                    $getInvoiceItem = FinanceInvoiceItem::findOrfail($inv_item->id);
//                                                dd($getInvoiceItem);
                                                    $getInvoiceItem->rate = $tot;
                                                    $getInvoiceItem->qty = 1;
                                                    $getInvoiceItem->original_tot = $tot;
                                                    $getInvoiceItem->tot_amt = $tot;
                                                    $getInvoiceItem->update();
                                                    $a = MyHelper::getInvoiceTotalForce(\Vinkla\Hashids\Facades\Hashids::encode($invoice->id));
                                                } else {
                                                }
                                            } else {
                                                //admission fees
                                            }
                                        }

                                    }

                                }

                                //all transport with under different fees :end
                            }
                            else {
//                                dd('same');
                                //all transport with under same fees :start
                                $fees_id = $check->fees_id;
                                $sinFee = FinanceFee::findOrFail($fees_id);

//                dd($std);
                                $invoice_date = Carbon::parse($sinFee->invoice_date);
                                $due_date = Carbon::parse($sinFee->due_date);
//                dd($invoice_date->format('F'),$invoice_date->format('Y'));
                                if (!FinanceInvoice::where([
                                    'type' => 'student',
                                    'type_id' => $keyStd,
                                    'fees_id' => $fees_id
                                ])->exists()) {
                                    //
                                    $stoppage = VehicleRouteStoppage::findOrFail($value, ['price']);
                                    $stp_amt = $stoppage->price;
                                    $noOfFees = $check->nooffees;
                                    $interval = $check->interval;
                                    for ($i = 1; $i <= $noOfFees; $i++) {
                                        // new invoice
                                        $dy_invoice_id = MyHelper::invoiceIdForAll();
                                        //dd($dy_invoice_id);
                                        $month = $invoice_date->format('F');
                                        $year = $invoice_date->format('Y');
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
                                        //$invoiceGeneratedCount++;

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
                                            $newItem->original_tot = $stp_amt;
                                            $newItem->tot_amt = $stp_amt;
                                            $newItem->fees_item_id = $single_item->id;
                                            $newItem->save();


                                        }
                                        // invoice item end

                                        $invoice_date->addMonth($interval);
                                        $due_date->addMonthsNoOverflow($interval);

//                            dd('zz');


                                    }
                                }
                                //all transport with under same fees :end
                            }
                        }
                        else {
                            //                          dd('aaa');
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
                                            'item_name' => "Transport fees",
                                            'fees_id' => $sinFee->id,
                                            'type' => "student",
                                            'type_id' => $keyStd,
                                            'fi.deleted_at' => null,
                                            'fff.deleted_at' => null,
                                        ])->first();
//                                    dd($check);
                                    $stoppage = VehicleRouteStoppage::findOrFail($retrieveStudent->stoppage_id, ['price']);
                                    $stp_amt = $stoppage->price;
                                    $noOfFees = $check->nooffees;
                                    $interval = $check->interval;
//                                    dd($check_item);
                                    if (!$check_item) {
                                        /*$newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id = $invoice->id;
                                        $newItem->item_name = "Transport Fees";
                                        $newItem->item_description = "Transport Fees";
                                        $newItem->rate = $stp_amt * $interval;
                                        $newItem->qty = 1;
                                        $newItem->original_tot = $stp_amt * $interval;
                                        $newItem->tot_amt = $stp_amt * $interval;
//                                $newItem->fees_item_id = $single_item->id;
                                        $newItem->save();
                                        $invoice->tot_amount = $invoice->tot_amount + $newItem->rate;
                                        $invoice->grand_total = $invoice->grand_total + $newItem->rate;
                                        $invoice->update();*/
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

                    /*}
                    else{
    //                    dd('already exist');
                    }*/
                }
                $accSession =   AcademicSession::findOrFail($this->currentSessionId,['start_date']);
                $allClasses = MyHelper::academic('classes', $this->currentSessionId);
                $allSections = MyHelper::academic('sections', $this->currentSessionId, $request->class_id);
                $allStudents = MyHelper::allUsers('students', $this->currentSessionId, null, $request->section_id)['details'];
//        dd($allStudents);

                $allRoutes = VehicleRoute::where('status', 'active')->get();
                foreach ($allRoutes as $key => $route) {
                    $allRouteStoppage = VehicleRouteStoppage::where([
                        'vehicle_route_id' => $route->id
                    ])->get(['id', 'stoppage_name', 'price']);
                    $allRoutes[$key]->stoppages = $allRouteStoppage;
                }
                //$allRouteStoppage   =   VehicleRouteStoppage::get();
                DB::commit();
                return view('transport.assign-student-stoppage_new', [
                    'show' => 1,
                    'allClasses' => $allClasses,
                    'selectedClass' => $request->clas,
                    'selectedSection' => $request->section,
                    'allStudents' => $allStudents,
                    'allRoutes' => $allRoutes,
                    'allRouteStoppage' => $allRouteStoppage,
                    'classId' => $request->class_id,
                    'allSections' => $allSections,
                    'sectionId' => $request->section_id,
                    'accSession' => $accSession,
                    'unique_id'             =>  ""
                ])->with('success', 'Stoppage Selected');
//            return redirect()->back()->with('success','Stoppage Selected');
            } else {
                return redirect()->back()->with('error', 'Please Select Stoppage For Atleast One Student');
            }

        }
        catch (\Exception $ex){
            DB::rollBack();
            return response()->json([
                'status'=>'error',
                'message' =>  $ex->getMessage()
            ]);
        }
    }

   /* public function allocateStoppage(Request $request)
    {
        DB::beginTransaction();
        try {
            if (empty($request->student)) {
                return redirect()->back()->with('error', 'Please select stoppage for at least one student');
            }

            $feesStartDate = count($request->student) == 1 ? $request->fees_start_date : $request->start_date;
            $students = $request->student;

            // Fetch finance module fees for transport
            $financeModuleFee = FinanceModuleAccountFee::where([
                'module_name' => "Transport",
                'acc_sess_id' => $this->currentSessionId
            ])->first();

            foreach ($students as $studentId => $stoppageId) {
                // Bulk update stoppage for students
                AdmittedStudent::where('id', $studentId)->update(['stoppage_id' => $stoppageId]);

                if ($financeModuleFee) {
                    $stoppage = VehicleRouteStoppage::findOrFail($stoppageId, ['price']);
                    $stoppagePrice = $stoppage->price;
                    $noOfFees = $financeModuleFee->nooffees;
                    $interval = $financeModuleFee->interval;
                    $feesId = $financeModuleFee->fees_id;

                    if ($financeModuleFee->merge == 0) {
                        // Different transport fees for different routes
                        $transportFees = DB::table('finance_fees as ff')
                            ->join('finance_fees_types as fft', 'ff.fees_type', '=', 'fft.id')
                            ->where([
                                'ff.status' => 'active',
                                'ff.acc_session_id' => $this->currentSessionId,
                                'fft.fees_type' => "Transport",
                            ])
                            ->whereNull('ff.deleted_at')
                            ->whereNull('fft.deleted_at')
                            ->where('invoice_date', '>=', $feesStartDate)
                            ->select('ff.*')
                            ->get();

                        foreach ($transportFees as $fee) {
                            $totalFees = MyHelper::getFeesTotal($fee->id);
                            $invoiceExists = FinanceInvoice::where([
                                'fees_id' => $fee->id,
                                'type' => "student",
                                'type_id' => $studentId,
                            ])->exists();

                            if (!$invoiceExists) {
                                $newInvoice = FinanceInvoice::create([
                                    'fees_id' => $fee->id,
                                    'invoice_id' => MyHelper::invoiceIdForAll(),
                                    'fees_name' => $fee->fees_name,
                                    'type' => "student",
                                    'type_id' => $studentId,
                                    'invoice_date' => $fee->invoice_date,
                                    'due_date' => $fee->due_date,
                                    'discount_label' => $fee->discount_label,
                                    'discount_qty' => $fee->discount_qty,
                                    'discount_type' => $fee->discount_type,
                                    'tot_amount' => $totalFees == 0 ? ($stoppagePrice * $interval) : $totalFees,
                                    'grand_total' => $totalFees == 0 ? ($stoppagePrice * $interval) : $totalFees,
                                    'tot_paid_amount' => 0,
                                    'grand_discount' => 0,
                                    'grand_tax' => 0,
                                ]);

                                // Batch insert invoice items
                                $items = FinanceFeeItem::where('fees_id', $fee->id)->get()->map(function ($item) use ($newInvoice, $stoppagePrice, $interval, $totalFees) {
                                    return [
                                        'invoice_id' => $newInvoice->id,
                                        'item_name' => $item->item_name,
                                        'item_description' => $item->item_description,
                                        'rate' => $totalFees == 0 ? ($stoppagePrice * $interval) : $totalFees,
                                        'qty' => 1,
                                        'original_tot' => $totalFees == 0 ? ($stoppagePrice * $interval) : $totalFees,
                                        'tot_amt' => $totalFees == 0 ? ($stoppagePrice * $interval) : $totalFees,
                                        'fees_item_id' => $item->id,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ];
                                })->toArray();
                                FinanceInvoiceItem::insert($items);
                            }
                        }
                    } else {
                        // Same transport fees for all routes
                        if (!FinanceInvoice::where([
                            'type' => 'student',
                            'type_id' => $studentId,
                            'fees_id' => $feesId
                        ])->exists()) {
                            $feeDetails = FinanceFee::findOrFail($feesId);
                            $invoiceDate = Carbon::parse($feeDetails->invoice_date);
                            $dueDate = Carbon::parse($feeDetails->due_date);

                            for ($i = 1; $i <= $noOfFees; $i++) {
                                $newInvoice = FinanceInvoice::create([
                                    'fees_id' => $feesId,
                                    'invoice_id' => MyHelper::invoiceIdForAll(),
                                    'fees_name' => "{$feeDetails->fees_name} ({$invoiceDate->format('F-Y')})",
                                    'type' => "student",
                                    'type_id' => $studentId,
                                    'invoice_date' => $invoiceDate,
                                    'due_date' => $dueDate,
                                    'discount_label' => $feeDetails->discount_label,
                                    'discount_qty' => $feeDetails->discount_qty,
                                    'discount_type' => $feeDetails->discount_type,
                                    'tot_amount' => $stoppagePrice * $interval,
                                    'grand_total' => $stoppagePrice * $interval,
                                    'tot_paid_amount' => 0,
                                    'grand_discount' => 0,
                                    'grand_tax' => 0,
                                ]);

                                // Batch insert invoice items
                                $items = FinanceFeeItem::where('fees_id', $feeDetails->id)->get()->map(function ($item) use ($newInvoice, $stoppagePrice, $interval) {
                                    return [
                                        'invoice_id' => $newInvoice->id,
                                        'item_name' => $item->item_name,
                                        'item_description' => $item->item_description,
                                        'rate' => $stoppagePrice * $interval,
                                        'qty' => 1,
                                        'original_tot' => $stoppagePrice * $interval,
                                        'tot_amt' => $stoppagePrice * $interval,
                                        'fees_item_id' => $item->id,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ];
                                })->toArray();
                                FinanceInvoiceItem::insert($items);

                                $invoiceDate->addMonths($interval);
                                $dueDate->addMonthsNoOverflow($interval);
                            }
                        }
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Stoppage allocated successfully');
        } catch (\Exception $ex) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $ex->getMessage(),
            ]);
        }
    }*/


    public function getStudents(Request $request){
        //dd($request->all());
        $allDept       =   Department::where('status','active')->orderBy('name','ASC')->get();
        $allClasses    =   MyHelper::academic('classes',$this->currentSessionId);
        $allSections    =   MyHelper::academic('sections',$this->currentSessionId,$request->clas);
        /*$selectedClassSections  =   Section::where([
                    'status'    =>  'active',
                    'classid'   =>  $request->clas,
        ])->get();*/

//        $studentGroupTypeID     =   GroupType::where('group_type', 'student')->first();
//        $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
//                                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
//                                    ->where('dg.group_type_id', $studentGroupTypeID->id)
//                                    ->where('df.field_id', 'student_first_name')
//                                    ->select('df.id')
//                                    ->first();
//
//        $studentFirstName = DB::table('academic_student_sessions as ass')
//                                    ->join('admitted_students as ads','ass.id','=','ads.session_id')
//                                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
//                                    ->where('dynamic_field_id', $studentFirstNameDFid->id)
//                                    ->where('ads.section_id', $request->section)
//                                    ->where('ass.session_id', $this->currentSessionId)
//                                    ->select('si.student_id', 'si.value','ads.stoppage_id')
//                                    ->get();
////        dd($studentFirstName);
//
//        $studentLastNameDFid = DB::table('dynamic_groups as dg')
//                                    ->join('dynamic_fields as df', 'dg.id', 'df.dynamic_group_id')
//                                    ->where('dg.group_type_id', $studentGroupTypeID->id)
//                                    ->where('df.field_id', 'student_last_name')
//                                    ->select('df.id')
//                                    ->first();
//
//        $studentLastName = DB::table('academic_student_sessions as ass')
//                                    ->join('admitted_students as ads','ass.id','=','ads.session_id')
//                                    ->join('student_inserts as si', 'ads.id', 'si.student_id')
//                                    ->where('dynamic_field_id', $studentLastNameDFid->id)
//                                    ->where('ads.section_id', $request->section)
//                                    ->where('ass.session_id', $this->currentSessionId)
//                                    ->select('si.student_id', 'si.value','ads.stoppage_id')
//                                    ->get();
        $allStudents    =   MyHelper::allUsers('students',$this->currentSessionId,null,$request->section)['details'];

        $names = array();

        foreach ($allStudents as  $key=>$val)
        {
            $names[$key] = $val['roll_number'];
        }

        array_multisort($names, SORT_ASC, $allStudents);
//        dd($allStudents);

        $allRoutes          =   VehicleRoute::where('status','active')->get(['id','description','destination']);

        foreach ($allRoutes as $key=>$route){
            $allRouteStoppage   =   VehicleRouteStoppage::where([
                'vehicle_route_id' => $route->id
            ])->get(['id','stoppage_name','price']);
            $allRoutes[$key]->stoppages=$allRouteStoppage;
        }
        $accSession =   AcademicSession::findOrFail($this->currentSessionId,['start_date']);

     //   dd($allRoutes);

        /*  return view('transport.assign-student-stoppage',[
                          'show'                  =>  1,
                          'allDept'               =>  $allDept,
                          'allClasses'            =>  $allClasses,
                          'selectedClassSections' =>  $selectedClassSections,
                          'selectedClass'         =>  $request->clas,
                          'selectedSection'       =>  $request->section,
                          'studentFirstName'      =>  $studentFirstName,
                          'studentLastName'       =>  $studentLastName,
                          'allRoutes'             =>  $allRoutes,
                          'allRouteStoppage'      =>  $allRouteStoppage,
          ]); */
        return view('transport.assign-student-stoppage_new',[
            'show'                  =>  1,
            'allDept'               =>  $allDept,
            'allClasses'            =>  $allClasses,
//            'selectedClassSections' =>  $selectedClassSections,
            'selectedClass'         =>  $request->clas,
            'selectedSection'       =>  $request->section,
            /*'studentFirstName'      =>  $studentFirstName,
            'studentLastName'       =>  $studentLastName,*/
            'allStudents'           =>  $allStudents,
            'allRoutes'             =>  $allRoutes,
            'allRouteStoppage'      =>  $allRouteStoppage,
            'classId'   =>  $request->clas,
            'allSections'   =>  $allSections,
            'sectionId' =>  $request->section,
            'accSession' =>  $accSession,
            'unique_id'             =>  ""
        ]);
    }

    public function studentBusStoppage(){
        /*$allDept       =   Department::where('status','active')->orderBy('name','ASC')->get();
        $allClasses    =   Clas::where('status','active')->orderBy('name','ASC')->get();*/
        $allClasses     =   MyHelper::academic("classes",$this->currentSessionId);
        $allCourses  =  MyHelper::academic("courses",$this->currentSessionId);
        /* return view('transport.assign-student-stoppage',[
                'show'          =>  0,
                //'allDept'       =>  $allDept,
                'allClasses'    =>  $allClasses,
                'allCourses'    =>  $allCourses,
        ]); */
        return view('transport.assign-student-stoppage_new',[
            'show'          =>  0,
            //'allDept'       =>  $allDept,
            'allClasses'    =>  $allClasses,
            'allCourses'    =>  $allCourses,
            'unique_id'             =>  ""
        ]);
    }

    public function assignBusRoute(Request $request){
        //dd($request->all());
        foreach ($request->vehicle as $key=>$value){
            /*if (Vehicle::where('vehicle_route_id',$value)->exists()){

            }
            else{*/
                $assignDriver   =   Vehicle::findOrFail($key);
                $assignDriver->vehicle_route_id    =   $value;
                $assignDriver->update();
            //}
        }
        return redirect()->back()->with('success','Bus Route Allocation Successful');
    }

    public function unallocateBusRoute(Request $request){
        //print_r($request->all());
        if (Vehicle::findOrFail($request->vehicleId)->exists()){
            $unallocateRoute    =   Vehicle::findOrFail($request->vehicleId);
            $unallocateRoute->vehicle_route_id =   null;
            $unallocateRoute->update();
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

    public function unallocateBusDriver(Request $request){
        //print_r($request->all());
        if (Vehicle::findOrFail($request->vehicleId)->exists()){
            $unallocateDriver    =   Vehicle::findOrFail($request->vehicleId);
            $unallocateDriver->driver_id =   null;
            $unallocateDriver->update();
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

    public function assignDriver(Request $request){
        //dd($request->all());
        foreach ($request->vehicle as $key=>$value){
            if (Vehicle::where('driver_id',$value)->exists()){

            }
            else{
                $assignDriver   =   Vehicle::findOrFail($key);
                $assignDriver->driver_id    =   $value;
                $assignDriver->update();
            }
        }
        return redirect()->back()->with('success','Driver Allocation Successful');
    }

    public function updateVehicleDetail(Request $request){
        //dd($request->all());
        $request->validate([
            'editVehicleNumber'      =>  'required',
            'editVehicleModel'       =>  'required',
            'editVehicleSeats'       =>  'required',
            'editVehicleDescription' =>  'required',
        ]);
        $checkVehicle   =   Vehicle::findOrFail($request->vehicleID);
        if ($checkVehicle){
            $checkVehicle->number       =   $request->editVehicleNumber;
            $checkVehicle->model        =   $request->editVehicleModel;
            $checkVehicle->seats        =   $request->editVehicleSeats;
            $checkVehicle->description  =   $request->editVehicleDescription;
            if ($checkVehicle->update()){
                return redirect()->back()->with('success','Vehicle Detail Updated Successfully');
            }
            else{
                return redirect()->back()->with('error','Error in Updating Vehicle Detail');
            }
        }
        else{
            return redirect()->back()->with('error','Vehicle Not Found');
        }
    }

    public function retrieveBusDetail(Request $request){
        //print_r($request->all());
        $retrieveBusDetail  =   Vehicle::findOrFail($request->vehicleId);
        if ($retrieveBusDetail){
            return response()->json([
                'status'            =>  'success',
                'retrieveBusDetail' =>  $retrieveBusDetail,
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
            ]);
        }
    }

    public function deleteVehicle(Request $request){
        //print_r($request->all());
        if (Vehicle::findOrFail($request->vehicleId)->delete()){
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

    public function saveVehicle(Request $request){
        //dd($request->all());
        $request->validate([
            'vehicleNumber'       =>  'required',
            'vehicleModel'        =>  'required',
            'vehicleSeats'        =>  'required',
            'vehicleDescription'  =>  'required',
        ]);

        $newVehicle =   new Vehicle;
        $newVehicle->number         =   $request->vehicleNumber;
        $newVehicle->model          =   $request->vehicleModel;
        $newVehicle->seats          =   $request->vehicleSeats;
        $newVehicle->description    =   $request->vehicleDescription;
        if ($newVehicle->save()){
            return redirect()->back()->with('success','Vehicle Created');
        }
        else{
            return redirect()->back()->with('error','Error in Creating Vehicle');
        }

    }

    public function vehicles(){
        //$retrieveAllVehicle =   Vehicle::where('status','active')->get();
        $retrieveAllVehicle =   DB::table('vehicles as v')
                                ->leftjoin('drivers as d','d.id','=','v.driver_id')
                                ->leftJoin('vehicle_routes as vr','vr.id','=','v.vehicle_route_id')
                                ->select('v.id as vid','v.number','v.model','v.seats','v.driver_id','d.fName','d.lName','d.phone','v.vehicle_route_id','vr.destination','vr.id as vrid')
                                ->where([
                                    'v.deleted_at'  =>    null,
                                    'd.deleted_at'  =>    null,
                                    'vr.deleted_at'  =>    null,
                                ])
                                ->get();

        $allocatedDriver    =   Vehicle::where('driver_id','<>','null')->distinct('driver_id')
                                ->select('driver_id')
                                ->get();

        $vehicleRoutes      =   VehicleRoute::where('status','active')->get();

        $allVehicleRouteStoppage    =    VehicleRouteStoppage::get();

        $allocatedBusSeat   =   DB::select('SELECT vehicle_id,COUNT(vehicle_id) AS alloted FROM admitted_students WHERE vehicle_id IS NOT NULL group By vehicle_id');
        //dd($allocatedBusSeat);


        $retrieveAllDriver  =   Driver::where('status','active')->get();

     /*   return view('transport.vehicle',[
                'retrieveAllVehicle'        =>   $retrieveAllVehicle,
                'retrieveAllDriver'         =>   $retrieveAllDriver,
                'allocatedDriver'           =>   $allocatedDriver,
                'vehicleRoutes'             =>   $vehicleRoutes,
                'allVehicleRouteStoppage'   =>   $allVehicleRouteStoppage,
                'allocatedBusSeat'          =>   $allocatedBusSeat,
        ]);  */
        return view('transport.vehicle_new',[
            'retrieveAllVehicle'        =>   $retrieveAllVehicle,
            'retrieveAllDriver'         =>   $retrieveAllDriver,
            'allocatedDriver'           =>   $allocatedDriver,
            'vehicleRoutes'             =>   $vehicleRoutes,
            'allVehicleRouteStoppage'   =>   $allVehicleRouteStoppage,
            'allocatedBusSeat'          =>   $allocatedBusSeat,
        ]);
    }

    public function updateBusRouteAndStoppage(Request $request){
        //dd($request->all());
        $retrieveVehicleRoute    =   VehicleRoute::findOrFail($request->editBusRouteID);
        $retrieveVehicleRoute->destination   =   $request->editDestination;
        $retrieveVehicleRoute->description   =   $request->editDescription;
        if ($retrieveVehicleRoute->update()){
            if ($request->exists('stopName')) {
                foreach ($request->stopName as $key1 => $stopName) {
                    foreach ($request->stopPrice as $key2 => $stopPrice) {
                        if ($key1 == $key2) {
                            //print_r($stopName."-".$stopPrice);
                            $retrieveVehicleStoppage = VehicleRouteStoppage::findOrFail($key1);
                            $retrieveVehicleStoppage->stoppage_name = $stopName;
                            $retrieveVehicleStoppage->price = $stopPrice;
                            $retrieveVehicleStoppage->update();
                        }
                    }
                }
            }

            if ($request->enableEdit<>0){
                if ($request->exists('editStopName')){
                    foreach ($request->editStopName as $key1=>$stopName){
                        foreach ($request->editStopPrice as $key2=>$stopPrice){
                            if ($key1==$key2){
                                $newVehicleStoppage =   new VehicleRouteStoppage;
                                $newVehicleStoppage->vehicle_route_id   =   $request->editBusRouteID;
                                $newVehicleStoppage->stoppage_name      =   $stopName;
                                $newVehicleStoppage->price              =   $stopPrice;
                                $newVehicleStoppage->save();
                            }
                        }
                    }
                }
            }

            return redirect()->back()->with('success','Vehicle Route Updated Successfully');
        }
        else{
            return redirect()->back()->with('error','Error in Updating Vehicle Route');
        }
    }

    public function deleteBusRouteStoppage(Request $request){
        //print_r($request->all());
        if (VehicleRouteStoppage::findOrFail($request->busRouteStoppageId)->delete()){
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

    public function retrieveBusRoute(Request $request){
        //print_r($request->all());
        $retrieveVehicleRoute   =   VehicleRoute::findOrFail($request->busRouteId);
        if ($retrieveVehicleRoute){
            $retrieveVehicleRouteStoppage   =   VehicleRouteStoppage::where('vehicle_route_id',$request->busRouteId)->get();
            return response()->json([
                'status'                        =>  'success',
                'retrieveVehicleRoute'          =>  $retrieveVehicleRoute,
                'retrieveVehicleRouteStoppage'  =>  $retrieveVehicleRouteStoppage,
            ]);
        }
        else{
            return response()->json([
                 'status'    =>  'fail',
            ]);
        }
    }

    public function deleteBusRoute(Request $request){
        //print_r($request->all());
        if (VehicleRoute::findOrFail($request->busRouteId)->delete()){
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

    public function saveVehicleRoute(Request $request){
        //dd($request->all());
        $newVehicleRoute    =   new VehicleRoute;
        $newVehicleRoute->destination   =   $request->destination;
        $newVehicleRoute->description   =   $request->description;
        if ($newVehicleRoute->save()){
            foreach ($request->stopName as $key1=>$stopName){
                foreach ($request->stopPrice as $key2=>$stopPrice){
                    if ($key1==$key2){
                        print_r($stopName."-".$stopPrice);
                        $newVehicleStoppage =   new VehicleRouteStoppage;
                        $newVehicleStoppage->vehicle_route_id   =   $newVehicleRoute->id;
                        $newVehicleStoppage->stoppage_name      =   $stopName;
                        $newVehicleStoppage->price              =   $stopPrice;
                        $newVehicleStoppage->save();
                    }
                }
            }
            return redirect()->back()->with('success','Vehicle Route Created Successfully');
        }
        else{
            return redirect()->back()->with('error','Error in Creating Vehicle Route');
        }
    }

    public function roadRoutes(){

        $allVehicleRoute    =   VehicleRoute::where([
                'status'    =>  'active'])
        ->get();

        $allVehicleRouteStoppage    =    VehicleRouteStoppage::get();

       /* return view('transport.bus-route',[
                    'allVehicleRoute'           =>  $allVehicleRoute,
                    'allVehicleRouteStoppage'   =>  $allVehicleRouteStoppage,
        ]); */
        return view('transport.bus-route_new',[
            'allVehicleRoute'           =>  $allVehicleRoute,
            'allVehicleRouteStoppage'   =>  $allVehicleRouteStoppage,
        ]);
    }

    public function updateDriver(Request $request,$id){
        //dd($request->all());
        $request->validate([
            'fName'         =>  'required',
            'lName'         =>  'required',
            'phone'         =>  'required|numeric',
            'experience'    =>  'required|numeric',
            'address'       =>  'required',
            'license'       =>  'required',
        ]);

        $retrieveDriver     =   Driver::findOrFail($id);
        $retrieveDriver->fName          =   $request->fName;
        $retrieveDriver->lName          =   $request->lName;
        $retrieveDriver->license_no     =   $request->license;
        $retrieveDriver->experience     =   $request->experience;
        $retrieveDriver->phone          =   $request->phone;
        $retrieveDriver->address        =   $request->address;
        if ($retrieveDriver->update()){
            return redirect()->back()->with('success','Driver Details Updated Successfully');
        }
        else{
            return redirect()->back()->with('error','Driver Details Not Updated');
        }
    }

    public function deleteDriver(Request $request){
        //print_r($request->all());
        if (Driver::findOrFail($request->driverId)->exists()){
            $retrieveDriver =   Driver::findOrFail($request->driverId);
            Storage::delete('public/Driver-Attachments/'.$retrieveDriver->license_doc);
            Storage::delete('public/Driver-Attachments/'.$retrieveDriver->experience_doc);
            Storage::delete('public/Driver-Attachments/'.$retrieveDriver->id_doc);
            if ($retrieveDriver->delete()){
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
            return response()->json([
                'status'    =>  'NotFound',
            ]);
        }
    }

    public function saveDriver(Request $request){
        //dd($request->all());
        $request->validate([
                    'firstName'     =>  'required',
                    'lastName'      =>  'required',
                    'phone'         =>  'required|numeric',
                    'experience'    =>  'required|numeric',
                    'address'       =>  'required',
                    'license'       =>  'required',
                    'licenseDoc'    =>  'required',
                    'experienceDoc' =>  'required',
                    'idDoc'         =>  'required',
        ]);

        //start license Doc
        $license_doc_filenameWithExt    =   $request->file('licenseDoc')->getClientOriginalName();
        $license_doc_filename           =   pathinfo($license_doc_filenameWithExt,PATHINFO_FILENAME);
        $license_doc_extension          =   $request->file('licenseDoc')->getClientOriginalExtension();
        $license_doc_fileNameToStore    =   $license_doc_filename.'_'.time().'.'.$license_doc_extension;
        $license_doc_path               =   $request->file('licenseDoc')->storeAs('public/Driver-Attachments',$license_doc_fileNameToStore);
        //end license doc
        //start ID Doc
        $id_doc_filenameWithExt    =   $request->file('idDoc')->getClientOriginalName();
        $id_doc_filename           =   pathinfo($id_doc_filenameWithExt,PATHINFO_FILENAME);
        $id_doc_extension          =   $request->file('idDoc')->getClientOriginalExtension();
        $id_doc_fileNameToStore    =   $id_doc_filename.'_'.time().'.'.$id_doc_extension;
        $id_doc_path               =   $request->file('idDoc')->storeAs('public/Driver-Attachments',$id_doc_fileNameToStore);
        //end ID doc
        //start experience Doc
        $experience_doc_filenameWithExt    =   $request->file('experienceDoc')->getClientOriginalName();
        $experience_doc_filename           =   pathinfo($experience_doc_filenameWithExt,PATHINFO_FILENAME);
        $experience_doc_extension          =   $request->file('experienceDoc')->getClientOriginalExtension();
        $experience_doc_fileNameToStore    =   $experience_doc_filename.'_'.time().'.'.$experience_doc_extension;
        $experience_doc_path               =   $request->file('experienceDoc')->storeAs('public/Driver-Attachments',$experience_doc_fileNameToStore);
        //end experience doc

        $newDriver  =   new Driver;
        $newDriver->fName           =   $request->firstName;
        $newDriver->lName           =   $request->lastName;
        $newDriver->license_no      =   $request->license;
        $newDriver->experience      =   $request->experience;
        $newDriver->phone           =   $request->phone;
        $newDriver->address         =   $request->address;
        $newDriver->license_doc     =   $license_doc_fileNameToStore;
        $newDriver->experience_doc  =   $experience_doc_fileNameToStore;
        $newDriver->id_doc          =   $id_doc_fileNameToStore;
        if ($newDriver->save()){
            return redirect()->back()->with('success','Driver Created Successfully');
        }
        else{
            return redirect()->back()->with('error','Error in Creating Driver');
        }
    }

    public function driver(){
        $retrieveAllDriver =    Driver::where([
                'status'    =>  'active'
        ])->paginate(10);
        /* return view('transport.driver',[
                'retrieveAllDriver' =>  $retrieveAllDriver,
        ]);*/
        return view('transport.driver_new',[
            'retrieveAllDriver' =>  $retrieveAllDriver,
        ]);
    }

    public function searchAssignStudentStoppages(Request $request){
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
                //        dd($loginTable);
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student");
                    //    dd($studentsArray);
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
        //dd($studentsArray);
        $accSession =   AcademicSession::findOrFail($this->currentSessionId,['start_date']);
        $retrieveSectionID  =   AdmittedStudent::where(['id' => $loginTable->user_id])->first();
        $retrieveClassID    = Section::where(['id' => $retrieveSectionID->section_id])->first();
        $allDept            =   Department::where('status','active')->orderBy('name','ASC')->get();
        $allClasses         =   MyHelper::academic('classes',$this->currentSessionId);
        $allSections        =   MyHelper::academic('sections',$this->currentSessionId,$retrieveClassID->classid);
        $allStudents[]    =   MyHelper::singleUserDetail($retrieveSectionID->id, "student");
        $allRoutes          =   VehicleRoute::where('status','active')->get();
        // dd($allRoutes);
        foreach ($allRoutes as $key=>$route){
            $allRouteStoppage   =   VehicleRouteStoppage::where([
                'vehicle_route_id' => $route->id
            ])->get(['id','stoppage_name','price']);
            $allRoutes[$key]->stoppages=$allRouteStoppage;
        }
      //  $allRouteStoppage   =   VehicleRouteStoppage::get();
        return view('transport.assign-student-stoppage_new',[
            'show'                  =>  1,
            'accSession'            =>  $accSession,
            'allDept'               =>  $allDept,
            'allClasses'            =>  $allClasses,
            'selectedClass'         =>  $retrieveClassID->classid,
            'selectedSection'       =>  $retrieveSectionID->section_id,
            'allStudents'           =>  $allStudents,
            'allRoutes'             =>  $allRoutes,
            'allRouteStoppage'      =>  $allRouteStoppage,
            'classId'               =>  $retrieveClassID->classid,
            'allSections'           =>  $allSections,
            'sectionId'             =>  $retrieveSectionID->section_id,
            'busStoppageId'         =>  $retrieveSectionID->stoppage_id,
            'unique_id'             =>  $searchKey
        ]);
    }

    public function unassignBusStoppage(Request $request){
//        dd($request->all());
        DB::beginTransaction();
        try {
            $keyStd =   Login::where([
                'unique_id' =>  $request->unique_id
            ])->pluck('user_id')->first();
    //        dd($keyStd);
            $retrieveStudent = AdmittedStudent::findOrFail($keyStd);
            $retrieveStudent->stoppage_id = null;
            $retrieveStudent->update();
            $check = FinanceModuleAccountFee::where([
                'module_name' => "Transport",
                'acc_sess_id' => $this->currentSessionId
            ])->first();

            if ($check) {
                if ($check->merge == 0) {
//                    dd('aa');
                    $transportInvoices   =   DB::table('finance_fees_types as fft')
                                    ->join('finance_fees as ff','fft.id','=','ff.fees_type')
                                    ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                                    ->where([
                                        'fi.type' => 'student',
                                        'fi.type_id' => $keyStd,
                                        'ff.acc_session_id'    =>  $this->currentSessionId,
                                        'fft.deleted_at'    =>  null,
                                        'ff.deleted_at'    =>  null,
                                        'fi.deleted_at'    =>  null,
                                    ])
                                    ->where('fi.tot_paid_amount','=','0')
                                    ->where('fft.type_name','=','transport')
                                    ->get(['fi.id']);
//                    dd($transportInvoices);
                    foreach ($transportInvoices  as $inv){
                        FinanceInvoice::destroy($inv->id);
                    }
                } else {
                    $allInvoices    =   DB::table('finance_fees_types as fft')
                        ->join('finance_fees as ff','fft.id','=','ff.fees_type')
                        ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                        ->where([
                            'fi.type' => 'student',
                            'fi.type_id' => $keyStd,
                            'ff.acc_session_id'    =>  $this->currentSessionId
                        ])->get();
                    /*$allInvoices = FinanceInvoice::where([
                        'type' => 'student',
                        'type_id' => $keyStd,
                    ])->get();*/
                    foreach ($allInvoices as $invoice) {
                        $allInvoiceItems = FinanceInvoiceItem::where([
                            'invoice_id' => $invoice->id
                        ])->get();
//                        dd($allInvoiceItems);
                        foreach ($allInvoiceItems as $item) {
                            if ($item->item_name == "Transport fees"||$item->item_name == "Transport Fees") {
//                                dd($item);
                                FinanceInvoiceItem::destroy($item->id);
                            }
                        }
//                        dd('xx');
//                        dd('aa');
                        $a = MyHelper::getInvoiceTotalForce(\Vinkla\Hashids\Facades\Hashids::encode($invoice->id));
//                        dd('bb');
                    }
                }
            }
            DB::commit();
            return response()->json([
                'status' => "success",
                'message' => "Stoppage unassigned"
            ]);
        }
        catch (\Exception $ex){
            DB::rollBack();
            return response()->json([
                'status' => "error",
                'message' => $ex->getMessage()
            ]);
        }
    }

}



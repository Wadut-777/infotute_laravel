<?php

namespace App\Http\Controllers\Payroll;

use App\models\Payroll\AdvancePayment;
use App\models\Payroll\AdvancePaymentEMIMonth;
use App\models\Payroll\SalaryAllowance;
use App\models\Payroll\SalaryAllowanceDeductionEmp;
use App\models\Payroll\SalaryDeduction;
use App\models\Payroll\SalaryEmp;
use App\models\Payroll\SalarySlipAllowanceDeductionEmp;
use App\models\Payroll\SalarySlipEmp;
use App\models\Payroll\SalaryTemplateHourly;
use App\models\Payroll\SalaryTemplateMonthly;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PayrollController extends Controller{

    public function getAdvancePaymentMonth(Request $request){
        //dd($request->all());
        $findAbiMonth  =  AdvancePaymentEMIMonth::where([
            ['as_id','=',$request->advancePaymentId],
        ])->get();
        $allMonths  =  [];
        foreach ($findAbiMonth as $key=>$single){
            $singleMonth['id']       =  $single->id;
            $singleMonth['month']    =  Carbon::parse($single->month)->format('m-Y');
            $singleMonth['amount']   =  $single->amount;
            $singleMonth['status']   =  $single->status;
            if ($single->paid_on<>null){
                $singleMonth['paid_on']  =  Carbon::parse($single->paid_on)->format('d-m-Y');
            }
            else{
                $singleMonth['paid_on']  =  null;
            }

            $allMonths[]    =   $singleMonth;
        }

        return response()->json([
           'status'         =>  "success",
           'findAbiMonth'   =>  $allMonths
        ]);
    }

    public function checkAdvancePayment(Request $request){
        //dd($request->all());
        $findAbi  =  AdvancePayment::where([
            'emp_type'     =>  $request->emp_type,
            'emp_type_id'  =>  $request->emp_type_id
        ])->get();
        $allDedud  =  [];
        foreach ($findAbi as $key=>$myAbi){
            $findAbiMonth  =  AdvancePaymentEMIMonth::where([
                ['as_id','=',$myAbi->id],
                ['month','=',Carbon::parse($request->month)->format('Y-m-01')],
                ['paid_on','=',null],
            ])->get();
            foreach ($findAbiMonth as $key1=>$myMonth){
                $sinDed['id']              =  null;
                $sinDed['name']            =  "Advance Salary EMI for Month: ".Carbon::parse($myMonth->month)->format('m-Y');
                $sinDed['quantity']        =  $myMonth->amount;
                $sinDed['type']            =  'amount';
                $sinDed['allow_or_deduc']  =  'deduction';
                $sinDed['editable']        =  0;

                $allDedud[]  =  $sinDed;
            }
        }

        return response()->json([
           'status'     =>  "success",
           'allDedud'   =>  $allDedud
        ]);
    }

    public function savePayAdvancePayment(Request $request){
        $validator = Validator::make($request->all(), [
            'adPaymentId'   =>  'required|numeric',
            'amount'        =>  'required|numeric',
            'pay_type'      =>  'required|alpha',
            'pay_date'      =>  'required',
        ]);

        if (!$validator->passes()) {
            return response()->json([
                'status'    => 'errors',
                'errors'    =>  $validator->errors()->all()
            ]);
        }

        //dd($request->all());
        DB::beginTransaction();
        try{
            $check = AdvancePayment::findOrFail($request->adPaymentId);
            if ($check){
                if ($check->payment_date==null){
                    $check->amount          =  $request->amount;
                    $check->payment_method  =  $request->pay_type;
                    $check->payment_date    =  Carbon::parse($request->pay_date)->format('Y-m-d');
                    $check->status          =  "paid";
                    $check->update();

                    $per_month    =  $check->amount/$check->repay_months;
                    $month  =  Carbon::parse($check->repay_month_start);
                    for ($i=0;$i<$check->repay_months;$i++){
                        $myAbiMonth  =  new AdvancePaymentEMIMonth;
                        $myAbiMonth->as_id   =  $request->adPaymentId;
                        $myAbiMonth->month   =  $month->format('Y-m-d');
                        $myAbiMonth->amount  =  $per_month;
                        $myAbiMonth->save();
                        $month  =  $month->addMonthsNoOverflow(1);
                    }
                    DB::commit();
                    return response()->json([
                        'status'   =>  "success",
                        'message'  =>  'Payment Successful'
                    ]);
                }
                else{
                    return response()->json([
                        'status'   =>  "error",
                        'message'  =>  'Payment Already Done'
                    ]);
                }
            }
            return response()->json([
                'status'   =>  "error",
                'message'  =>  'Advance Payment not found'
            ]);
        }
        catch(\Exception $e){
            DB::rollback();
            return response()->json([
                'status' => "error"
            ]);
        }
    }

    public function updateAdvancePaymentStatus(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try{
            $check = AdvancePayment::findOrFail($request->advancePaymentId);
            if ($check){
                $check->status  =  $request->advancePaymentStatus;
                $check->update();
                DB::commit();

                return response()->json([
                    'status' => "success"
                ]);
            }
            return response()->json([
                'status' => "error"
            ]);
        }
        catch(\Exception $e){
            DB::rollback();
            return response()->json([
                'status' => "error"
            ]);
        }
    }

    public function getAllAdvancePayment(){
        $emp_type  =  Auth::user()->user_type;
        $emp_id    =  Auth::user()->user_id;
        $allAdvance  =  AdvancePayment::all();
        $allAdvancePayment = [];
        foreach ($allAdvance as $key=>$single){
            $singleAdvance['id']                     =   $single->id;
            $singleAdvance['name']                   =   MyHelper::getUserDetail($single->emp_type,$single->emp_type_id);
            $singleAdvance['emp_type']               =   $single->emp_type;
            $singleAdvance['amount']                 =   $single->amount;
            $singleAdvance['payment_required_date']  =   Carbon::parse($single->payment_required_date)->format('d-m-Y');
            $singleAdvance['payment_request_date']   =   Carbon::parse($single->created_at)->format('d-m-Y');
            if ($single->payment_date<>null) {
                $singleAdvance['payment_date'] = Carbon::parse($single->payment_date)->format('d-m-Y');
            }
            else{
                $singleAdvance['payment_date'] = "";
            }
            $singleAdvance['repay_months']           =   $single->repay_months;
            $singleAdvance['repay_month_start']      =   Carbon::parse($single->repay_month_start)->format('m-Y');
            $singleAdvance['status']                 =   $single->status;
            $allAdvancePayment[] = $singleAdvance;
        }

        return response()->json([
            'status'             => "success",
            'allAdvancePayment'  => $allAdvancePayment,
        ]);

    }

    public function saveNewAdvancePayment(Request $request){
        //dd($request->all());
        $request->validate([
            'amount'              =>  'required|numeric',
            'req_date'            =>  'required',
            'months'              =>  'required|numeric',
            're_pay_month_start'  =>  'required',
        ]);
        //dd('aa');
        DB::beginTransaction();
        try{
            $newAdvancePayment  =  new AdvancePayment;
            $newAdvancePayment->emp_type                =   Auth::user()->user_type;
            $newAdvancePayment->emp_type_id             =   Auth::user()->user_id;
            $newAdvancePayment->amount                  =   $request->amount;
            $newAdvancePayment->description             =   $request->description;
            $newAdvancePayment->payment_required_date   =   Carbon::parse($request->req_date)->format('Y-m-d');
            $newAdvancePayment->repay_months            =   $request->months;
            $newAdvancePayment->repay_month_start       =   Carbon::parse($request->re_pay_month_start)->format('Y-m-1');
            $newAdvancePayment->save();


            DB::commit();
            return redirect()->back()->with([
                'status'   =>  "success",
                'message'  =>  "Advance Payment Request Successfull"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with([
                'status'   =>  "error",
                'message'  =>  "Something went wrong"
            ]);
        }
    }

    public function myAdvancePayment($id){
        $emp_type  =  Auth::user()->user_type;
        $emp_id    =  Auth::user()->user_id;
        $teacherDetails   =   MyHelper::singleUserDetail($id,"teacher");
        $staffDetails   =   MyHelper::singleUserDetail($id,"staff");
        $allAdvance  =  AdvancePayment::where([
            ['emp_type','=',$emp_type],
            ['emp_type_id','=',$emp_id]
        ])->get();

        if ($emp_type=="teacher"){
           /* return view('teachers.teacher-advance-payment',[
                'tid'         =>  $emp_id,
                'allAdvance'  =>  $allAdvance,
            ]);*/
            return view('teachers.teacher-advance-payment_new',[
                'tid'         =>  $emp_id,
                'allAdvance'  =>  $allAdvance,
                'teacherDetails'  =>  $teacherDetails,
            ]);
        }
        elseif ($emp_type=="staff"){
           /* return view('staff.staff-advance-payment',[
                'stid'         =>  $emp_id,
                'allAdvance'  =>  $allAdvance
            ]);*/
            return view('staff.staff-advance-payment_new',[
                'stid'         =>  $emp_id,
                'allAdvance'  =>  $allAdvance,
                'staffDetails'  =>  $staffDetails,
            ]);
        }
        else{

        }
    }

    public function makePayment(Request $request){
//        dd($request->all());
        $validator = Validator::make($request->all(), [
            'empId'                 =>  'required|numeric',
            'empType'               =>  'required|alpha',
            'hours'                 =>  'required|numeric',
            'month'                 =>  'required',
            'pay_date'              =>  'required',
            'payment_type'          =>  'required',
        ]);

        if (!$validator->passes()) {
            return response()->json([
                'status'    => 'errors',
                'errors'    =>  $validator->errors()->all()
            ]);
        }
        DB::beginTransaction();
        try{
            $pay_month  =  Carbon::parse($request->month)->format('Y-m-01');
            $paid_on    =  Carbon::parse($request->pay_date)->format('Y-m-d H:m:s');
            $emp_type   =  $request->empType;
            $emp_id     =  $request->empId;
            if (!SalarySlipEmp::where([
                ['emp_type','=',$emp_type],
                ['emp_type_id','=',$emp_id],
                ['pay_month','=',$pay_month]
            ])->exists()){
                $salaryTemplate  =  SalaryEmp::where([
                    ['emp_type','=',$emp_type],
                    ['emp_type_id','=',$emp_id]
                ])->first();
                $gradeName  =  '';
                if ($salaryTemplate->salary_template_type=="monthly"){
                    $gradeName     =  SalaryTemplateMonthly::findOrFail($salaryTemplate->salary_template_id,['grade_name']);
                    $gradeName     =  $gradeName->grade_name;
                }
                elseif ($salaryTemplate->salary_template_type=="hourly"){
                    $gradeName     =  SalaryTemplateHourly::findOrFail($salaryTemplate->salary_template_id,['grade_name']);
                    $gradeName     =  $gradeName->grade_name;
                }
                else{}

                $salaryAlloOrDeduc  =  SalaryAllowanceDeductionEmp::where('s_emp_id','=',$salaryTemplate->id)->get();

                $newPayment  =  new SalarySlipEmp;
                $newPayment->emp_type       =   $emp_type;
                $newPayment->emp_type_id    =   $emp_id;
                $newPayment->type           =   $salaryTemplate->salary_template_type;
                $newPayment->type_name      =   $gradeName;
                $newPayment->pay_month      =   $pay_month;
                $newPayment->paid_on        =   $paid_on;
                $newPayment->hourly_rate    =   $salaryTemplate->hourly_rate;
                $newPayment->hours          =   $request->hours;
                $newPayment->basic_salary   =   $salaryTemplate->basic_salary;
                $newPayment->overtime       =   $salaryTemplate->overtime;
                $newPayment->payment_type   =   $request->payment_type;
                $newPayment->description    =   $request->payment_description;
                $newPayment->save();

                foreach ($salaryAlloOrDeduc as $key=>$single){
                    $newSalarySlipAlloOrDed  =  new SalarySlipAllowanceDeductionEmp;
                    $newSalarySlipAlloOrDed->s_s_id          =  $newPayment->id;
                    $newSalarySlipAlloOrDed->name            =  $single->name;
                    $newSalarySlipAlloOrDed->type            =  $single->type;
                    $newSalarySlipAlloOrDed->quantity        =  $single->quantity;
                    $newSalarySlipAlloOrDed->allow_or_deduc  =  $single->allow_or_deduc;
                    $newSalarySlipAlloOrDed->save();
                }

                $findAbi  =  AdvancePayment::where([
                    'emp_type'     =>  $request->empType,
                    'emp_type_id'  =>  $request->empId
                ])->get();
                foreach ($findAbi as $key=>$myAbi) {
                    $findAbiMonth = AdvancePaymentEMIMonth::where([
                        ['as_id', '=', $myAbi->id],
                        ['month', '=', Carbon::parse($request->month)->format('Y-m-01')],
                    ])->get();
                    foreach ($findAbiMonth as $key1 => $myMonth) {
                        $check = AdvancePaymentEMIMonth::findOrFail($myMonth->id);
                        $check->status   =  "paid";
                        $check->paid_on  =  Carbon::parse($request->pay_date)->format('Y-m-d');
                        $check->update();
                    }
                }

            }
            else{
                //payment done for this month
                DB::rollBack();
                return response()->json([
                    'status'  => "error",
                    'message' => "Already paid for this month",
                ]);
            }

            DB::commit();
            return response()->json([
                'status'    => 'success',
                'message'   =>  "Payment Successful"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  => "error",
                'message' => "Something Went wrong",
            ]);
        }
    }

    public function getSalarySlipDetails(Request $request){
        //dd($request->all());
        $check  =  SalarySlipEmp::findOrFail($request->s_s_id);
        if ($check){
            $template_type  =  $check->type;
            $gradeName      =  $check->type_name;
            $allAlloDeduc   =  null;
            if ($template_type=="monthly"){
                $allAlloDeduc  =  SalarySlipAllowanceDeductionEmp::where('s_s_id',$check->id)
                    ->select('id','name','quantity','type','allow_or_deduc')
                    ->get();


                $findAbi  =  AdvancePayment::where([
                    'emp_type'     =>  $check->emp_type,
                    'emp_type_id'  =>  $check->emp_type_id
                ])->get();
                $allDedud  =  [];
                foreach ($findAbi as $key=>$myAbi){
                    $findAbiMonth  =  AdvancePaymentEMIMonth::where([
                        ['as_id','=',$myAbi->id],
                        ['month','=',Carbon::parse($check->pay_month)->format('Y-m-01')],
                    ])->get();
                    foreach ($findAbiMonth as $key1=>$myMonth){
                        $sinDed['id']              =  null;
                        $sinDed['name']            =  "Advance Salary EMI for Month: ".Carbon::parse($myMonth->month)->format('m-Y');
                        $sinDed['quantity']        =  $myMonth->amount;
                        $sinDed['type']            =  'amount';
                        $sinDed['allow_or_deduc']  =  'deduction';
                        $sinDed['editable']        =  0;

                        $allAlloDeduc[]  =  $sinDed;
                    }
                }



            }
            elseif ($template_type=="hourly"){

            }
            else{
                dd("aa");
            }
            //dd($check);

            $myCheck = [];
            $myCheck['id']            =  $check->id;
            $myCheck['type']          =  $check->type;
            $myCheck['type_name']     =  $check->type_name;
            $myCheck['pay_month']     =  Carbon::parse($check->pay_month)->format('F-Y');
            $myCheck['paid_on']       =  Carbon::parse($check->paid_on)->format('d-m-Y');;
            $myCheck['hourly_rate']   =  $check->hourly_rate;
            $myCheck['hours']         =  $check->hours;
            $myCheck['basic_salary']  =  $check->basic_salary;
            $myCheck['overtime']      =  $check->overtime;
            //dd($myCheck);

            return response()->json([
                'status'            =>  "success",
                "gradeName"         =>  $gradeName,
                'template_type'     =>  $template_type,
                'salary_emp'        =>  $myCheck,
                'allAlloDeduc'      =>  $allAlloDeduc,
            ]);
        }
        else{
            //dd("bb");
            return response()->json([
                'status'            =>  "success",
                "gradeName"         =>  "",
                'template_type'     =>  "",
                'salary_emp'        =>  "",
                'template_type_id'  =>  "",
            ]);
        }
    }

    public function getSalarySlip(Request $request){
        //dd($request->all());
        $retrieveSalarySlip  =  SalarySlipEmp::where([
            ['emp_type','=',$request->type],
            ['emp_type_id','=',$request->emp_Id]
        ])->get();

        $salarySlips  =  [];
        foreach ($retrieveSalarySlip as $single){
            $totAllocation  =  0;
            $totDeduction   =  0;
            if ($single->type=="monthly"){
                $findAllowanceDeduction  =  SalarySlipAllowanceDeductionEmp::where('s_s_id','=',$single->id)->get();

                $findAbi  =  AdvancePayment::where([
                    'emp_type'     =>  $single->emp_type,
                    'emp_type_id'  =>  $single->emp_type_id
                ])->get();
                foreach ($findAbi as $key=>$myAbi){
                    $findAbiMonth  =  AdvancePaymentEMIMonth::where([
                        ['as_id','=',$myAbi->id],
                        ['month','=',Carbon::parse($single->pay_month)->format('Y-m-01')],
                    ])->get();
                    foreach ($findAbiMonth as $key1=>$myMonth){
                        $sinDed['id']              =  null;
                        $sinDed['name']            =  "Advance Salary EMI for Month: ".Carbon::parse($myMonth->month)->format('m-Y');
                        $sinDed['quantity']        =  $myMonth->amount;
                        $sinDed['type']            =  'amount';
                        $sinDed['allow_or_deduc']  =  'deduction';
                        $sinDed['editable']        =  0;

                        $sinDed = (object) $sinDed;
                        //dd($sinDed);

                        $findAllowanceDeduction[]  =  $sinDed;
                    }
                }
                //dd($findAllowanceDeduction);


                foreach ($findAllowanceDeduction as $key=>$mysin){
                    if ($mysin->allow_or_deduc=="allowance"){
                        if ($mysin->type=="amount"){
                            $totAllocation  +=  $mysin->quantity;
                        }
                        else{
                            $totAllocation  +=  (($mysin->quantity/100)  *  $single->basic_salary);
                        }
                    }
                    else{
                        if ($mysin->type=="amount"){
                            $totDeduction  +=  $mysin->quantity;
                        }
                        else{
                            $totDeduction  +=  (($mysin->quantity/100)  *  $single->basic_salary);
                        }
                    }
                }


                $overtime = $single->overtime * $single->hours;
                $gross  =   $single->basic_salary  +  $totAllocation +  $overtime ;
                $net    =   $gross  -  $totDeduction;
                //dd($single->basic_salary,$overtime,$totAllocation,$totDeduction,$gross,$net);

                $mySingle['id']           =  $single->id;
                $mySingle['pay_month']    =  Carbon::parse($single->pay_month)->format('F-Y');;
                $mySingle['paid_on']      =  Carbon::parse($single->paid_on)->format('d-m-Y');
                $mySingle['net_salary']   =  $net;
                $mySingle['amount_paid']  =  $net;
                $mySingle['status']  =  $single->status;

            }
            elseif ($single->type=="hourly"){
                $mySingle['id']           =  $single->id;
                $mySingle['pay_month']    =  Carbon::parse($single->pay_month)->format('F-Y');;
                $mySingle['paid_on']      =  Carbon::parse($single->paid_on)->format('d-m-Y');
                $mySingle['net_salary']   =  $single->hourly_rate*$single->hours;
                $mySingle['amount_paid']  =  $single->hourly_rate*$single->hours;
                $mySingle['status']  =  $single->status;
            }
            else{}
            $salarySlips[] =  $mySingle;
        }

        $emp_detail  = [];
        $emp_detail['type']   =  $request->type;
        $emp_detail['name']   =  MyHelper::getUserDetail($request->type,$request->emp_Id);
        $emp_detail['phone']  =  MyHelper::getUserContactDetail($request->type,$request->emp_Id,'phone');
        $emp_detail['email']  =  MyHelper::getUserContactDetail($request->type,$request->emp_Id,'email');
        //dd($emp_detail);


        return response()->json([
            'status'       =>  'success',
            'salarySlips'  =>  $salarySlips,
            'emp_detail'   =>  $emp_detail
        ]);
    }

    public function updateCustomSalaryTemplate(Request $request){
        //dd($request->all());
        $typeValidator = Validator::make($request->all(), [
            'salary_emp_id'  =>  'required',
            'type'           =>  'required',
        ]);

        if (!$typeValidator->passes()) {
            return response()->json([
                'status'    => 'errors',
                'errors'    =>  $typeValidator->errors()->all()
            ]);
        }

        $validator = [];
        if ($request->type == "monthly"){
            $validator = Validator::make($request->all(), [
                'basic_salary'             =>  'required|numeric',
                'over_time'                =>  'required|numeric',
                'allAllowancesDeductions'  =>  'required'
            ]);
        }
        else if ($request->type == "hourly"){
            $validator = Validator::make($request->all(), [
                'hourly_rate'  =>  'required|numeric',
            ]);
        }
        else{}

        if (!$validator->passes()) {
            return response()->json([
                'status'    => 'errors',
                'errors'    =>  $typeValidator->errors()->all()
            ]);
        }

        DB::beginTransaction();
        try{
            $check  =  SalaryEmp::findOrFail($request->salary_emp_id);

            if ($check->salary_template_type=="monthly"){
                $check->basic_salary  =  $request->basic_salary;
                $check->overtime      =  $request->over_time;

                foreach ($request->allAllowancesDeductions as $key=>$single){
                    if (array_key_exists("id",$single)){
                        // update
                        $myAbiCheck  =  SalaryAllowanceDeductionEmp::findOrFail($single['id']);
                        $myAbiCheck->type       =   $single['type'];
                        $myAbiCheck->quantity   =   $single['quantity'];
                        $myAbiCheck->update();
                    }
                    else{
                        // new
                        $myAbiNew  =  new SalaryAllowanceDeductionEmp;
                        $myAbiNew->s_emp_id         =   $check->id;
                        $myAbiNew->name             =   $single['name'];
                        $myAbiNew->type             =   $single['type'];
                        $myAbiNew->quantity         =   $single['quantity'];
                        $myAbiNew->allow_or_deduc   =   $single['allow_or_deduc'];
                        $myAbiNew->save();
                    }
                }
            }
            elseif ($check=="hourly"){
                $check->hourly_rate  =  $request->hourly_rate;
            }
            else{ }
            $check->update();

            DB::commit();
            return response()->json([
                'status'   =>  "success",
                'message'  =>  "Employee Custom Salary Template Updated Successfully"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  => "error",
                'message' => "Something Went wrong",
            ]);
        }

    }

    public function getCustomSalaryTemplateDetails(Request $request){
        $check  =  SalaryEmp::where([
                    'emp_type'     =>  $request->emp_type,
                    'emp_type_id'  =>  $request->emp_type_id,
        ])->first();
        if ($check){
            $template_type     =  $check->salary_template_type;
            $template_type_id  =  $check->salary_template_id;
            $allAlloDeduc      =  null;
            if ($template_type=="monthly"){
                $gradeName     =  SalaryTemplateMonthly::findOrFail($template_type_id,['grade_name']);
                $gradeName     =  $gradeName->grade_name;
                $allAlloDeduc  =  SalaryAllowanceDeductionEmp::where('s_emp_id',$check->id)
                    ->select('id','name','quantity','type','allow_or_deduc','allow_or_deduc_id as editable')
                    ->get();
            }
            elseif ($template_type=="hourly"){
                $gradeName     =  SalaryTemplateHourly::findOrFail($template_type_id,['grade_name']);
                $gradeName     =  $gradeName->grade_name;
            }
            else{
                dd("aa");
            }

            return response()->json([
                'status'            =>  "success",
                "gradeName"         =>  $gradeName,
                'template_type'     =>  $template_type,
                'salary_emp'        =>  $check,
                'allAlloDeduc'      =>  $allAlloDeduc,
            ]);

        }
        else{
            //dd("bb");
            return response()->json([
                'status'            =>  "success",
                "gradeName"         =>  "",
                'template_type'     =>  "",
                'salary_emp'        =>  "",
                'template_type_id'  =>  "",
            ]);
        }
    }

    public function updateEmpSalaryTemplate(Request $request){
        //dd($request->all());
        try{
            DB::beginTransaction();

            $validator = Validator::make($request->all(), [
                'empType'             =>  'required',
                'empId'               =>  'required|numeric',
                'salaryTemplateType'  =>  'required',
                'salaryTemplateID'    =>  'required|numeric',
            ]);

            if (!$validator->passes()) {
                return response()->json([
                    'status'    => 'errors',
                    'errors'    =>  $validator->errors()->all()
                ]);
            }

            $check  =  SalaryEmp::where([
                    'emp_type'     =>  $request->empType,
                    'emp_type_id'  =>  $request->empId,
            ])->first();
            if ($check){
                $check->salary_template_type =  $request->salaryTemplateType;
                $check->salary_template_id   =  $request->salaryTemplateID;
                $check->update();

                if ($request->salaryTemplateType=="monthly"){
                    $templateDetail  =  SalaryTemplateMonthly::findOrFail($request->salaryTemplateID);
                    $updateSalary    =  SalaryEmp::findOrFail($check->id);
                    $updateSalary->hourly_rate   =   0; // delete previous hourly
                    $updateSalary->basic_salary  =   $templateDetail->basic_salary;
                    $updateSalary->overtime      =   $templateDetail->overtime;
                    $updateSalary->update();

                    //new allowance & deduction
                    $allAllowances  =  SalaryAllowance::where([
                        'stm_id'  =>  $request->salaryTemplateID
                    ])->get();
                    //dd($allAllowances);
                    foreach ($allAllowances as $single){
                        $saveAlloDeduc  =  new SalaryAllowanceDeductionEmp;
                        $saveAlloDeduc->s_emp_id           =  $check->id;
                        $saveAlloDeduc->name               =  $single->allowance_name;
                        $saveAlloDeduc->type               =  $single->type;
                        $saveAlloDeduc->quantity           =  $single->quantity;
                        $saveAlloDeduc->allow_or_deduc     =  "allowance";
                        $saveAlloDeduc->allow_or_deduc_id  =  $single->id;
                        $saveAlloDeduc->save();
                    }
                    $allDeductions  =  SalaryDeduction::where([
                        'stm_id'  =>  $request->salaryTemplateID
                    ])->get();
                    foreach ($allDeductions as $single){
                        $saveAlloDeduc  =  new SalaryAllowanceDeductionEmp;
                        $saveAlloDeduc->s_emp_id           =  $check->id;
                        $saveAlloDeduc->name               =  $single->deduction_name;
                        $saveAlloDeduc->type               =  $single->type;
                        $saveAlloDeduc->quantity           =  $single->quantity;
                        $saveAlloDeduc->allow_or_deduc     =  "deduction";
                        $saveAlloDeduc->allow_or_deduc_id  =  $single->id;
                        $saveAlloDeduc->save();
                    }
                }
                elseif ($request->salaryTemplateType=="hourly"){
                    $templateDetail  =  SalaryTemplateHourly::findOrFail($request->salaryTemplateID);
                    $updateSalary    =  SalaryEmp::findOrFail($check->id);
                    $updateSalary->hourly_rate   =   $templateDetail->hourly_rate;
                    $updateSalary->basic_salary  =   $templateDetail->basic_salary; // delete previous monthly
                    $updateSalary->overtime      =   $templateDetail->overtime;     // delete previous monthly
                    $updateSalary->update();

                    //delete prev allocation & deduction
                    if (SalaryAllowanceDeductionEmp::where('s_emp_id',$updateSalary->id)->delete()){}
                    else{}
                }
                else{

                }

            }
            else{
                $newSalaryEmp  =  new SalaryEmp;
                $newSalaryEmp->emp_type             =  $request->empType;
                $newSalaryEmp->emp_type_id          =  $request->empId;
                $newSalaryEmp->salary_template_type =  $request->salaryTemplateType;
                $newSalaryEmp->salary_template_id   =  $request->salaryTemplateID;
                $newSalaryEmp->save();
                if ($request->salaryTemplateType=="monthly"){
                    $templateDetail  =  SalaryTemplateMonthly::findOrFail($request->salaryTemplateID);
                    $updateSalary    =  SalaryEmp::findOrFail($newSalaryEmp->id);
                    $updateSalary->basic_salary  =   $templateDetail->basic_salary;
                    $updateSalary->overtime      =   $templateDetail->overtime;
                    $updateSalary->update();

                    //new allowance & deduction
                    $allAllowances  =  SalaryAllowance::where([
                        'stm_id'  =>  $request->salaryTemplateID
                    ])->get();
                    //dd($allAllowances);
                    foreach ($allAllowances as $single){
                        $saveAlloDeduc  =  new SalaryAllowanceDeductionEmp;
                        $saveAlloDeduc->s_emp_id           =  $newSalaryEmp->id;
                        $saveAlloDeduc->name               =  $single->allowance_name;
                        $saveAlloDeduc->type               =  $single->type;
                        $saveAlloDeduc->quantity           =  $single->quantity;
                        $saveAlloDeduc->allow_or_deduc     =  "allowance";
                        $saveAlloDeduc->allow_or_deduc_id  =  $single->id;
                        $saveAlloDeduc->save();
                    }
                    $allDeductions  =  SalaryDeduction::where([
                        'stm_id'  =>  $request->salaryTemplateID
                    ])->get();
//                    dd($allDeductions);
                    foreach ($allDeductions as $single){
                        $saveAlloDeduc  =  new SalaryAllowanceDeductionEmp;
                        $saveAlloDeduc->s_emp_id           =  $newSalaryEmp->id;
                        $saveAlloDeduc->name               =  $single->deduction_name;
                        $saveAlloDeduc->type               =  $single->type;
                        $saveAlloDeduc->quantity           =  $single->quantity;
                        $saveAlloDeduc->allow_or_deduc     =  "deduction";
                        $saveAlloDeduc->allow_or_deduc_id  =  $single->id;
                        $saveAlloDeduc->save();
                    }
                }
                elseif ($request->salaryTemplateType=="hourly"){
                    $templateDetail  =  SalaryTemplateHourly::findOrFail($request->salaryTemplateID);
                    $updateSalary    =  SalaryEmp::findOrFail($newSalaryEmp->id);
                    $updateSalary->hourly_rate  =   $templateDetail->hourly_rate;
                    $updateSalary->update();
                }
                else{

                }
            }
            DB::commit();
            return response()->json([
                'status'   =>  "success",
                'message'  =>  "Employee Salary Template Updated Successfully"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  => "error",
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function getSalaryTemplates(Request $request){
        $type = $request->type;
        if ($type=="monthly"){
            $allTemplates  =  SalaryTemplateMonthly::where('status','=','active')->get();
        }
        elseif ($type=="hourly"){
            $allTemplates  =  SalaryTemplateHourly::where('status','=','active')->get();
        }
        else{

        }
        return response()->json([
            'status'        =>  "success",
            'allTemplates'  =>  $allTemplates
        ]);
    }

    public function getSalaryDetails(Request $request){
        //dd($request->all());
        $check  =  SalaryEmp::where([
            'emp_type'              =>  $request->emp_type,
            'emp_type_id'           =>  $request->emp_type_id,
        ])->first();
        if ($check){
            $template_type     =  $check->salary_template_type;
            $template_type_id  =  $check->salary_template_id  ;
            if ($template_type=="monthly"){
                $allTemplates  =  SalaryTemplateMonthly::where([
                    'status'  =>  "active"
                ])->get();
            }
            elseif ($template_type=="hourly"){
                $allTemplates  =  SalaryTemplateHourly::where([
                    'status'  =>  "active"
                ])->get();
            }
            else{
                dd("aa");
            }

            return response()->json([
                'status'            =>  "success",
                'allTemplates'      =>  $allTemplates,
                'template_type'     =>  $template_type,
                'template_type_id'  =>  $template_type_id,
            ]);

        }
        else{
            //dd("bb");
            return response()->json([
                'status'            =>  "success",
                'template_type'     =>  "",
                'template_type_id'  =>  "",
            ]);
        }

    }

    public function updateTemplate(Request $request){
        //dd($request->all());
        if ($request->type=="monthly"){
            $validator = Validator::make($request->all(), [
                'temId'         =>  'required',
                'type'          =>  'required',
                'grade_name'    =>  'required',
                'basic_salary'  =>  'required|numeric',
                'over_time'     =>  'required|numeric',
            ]);
        }
        elseif ($request->type=="hourly"){
            $validator = Validator::make($request->all(), [
                'temId'        =>  'required',
                'type'         =>  'required',
                'grade_name'   =>  'required',
                'hourly_rate'  =>  'required|numeric',
            ]);
        }
        else{

        }

        if (!$validator->passes()) {
            return response()->json([
                'status'    => 'errors',
                'errors'    =>  $validator->errors()->all()
            ]);
        }

        DB::beginTransaction();
        try {
            $temp_id  = $request->temId;
            $type     = $request->type;
            if ($type=="monthly"){
                $editTemplate  = SalaryTemplateMonthly::findOrFail($temp_id);
                $editTemplate->grade_name    =   $request->grade_name;
                $editTemplate->basic_salary  =   $request->basic_salary;
                $editTemplate->overtime      =   $request->over_time;
                $editTemplate->update();

                $existsIds  =   [];
                foreach ($request->allAllowances as $key=>$value){
                    if (array_key_exists("id",$value)){
                        $alloId = $value['id'];
                        if (SalaryAllowance::findOrfail($alloId)){
                            $updateAllowance  =  SalaryAllowance::findOrfail($alloId);
                            $updateAllowance->allowance_name  =  $value['allowance_label'];
                            $updateAllowance->type            =  $value['allowance_type'];
                            $updateAllowance->quantity        =  $value['allowance_value'];
                            $updateAllowance->update();

                            $existsIds[]  = $alloId;
                        }
                        else{
                            //
                        }
                    }
                    else{
                        $newAllowance = new SalaryAllowance;
                        $newAllowance->stm_id          =  $temp_id;
                        $newAllowance->allowance_name  =  $value['allowance_label'];
                        $newAllowance->type            =  $value['allowance_type'];
                        $newAllowance->quantity        =  $value['allowance_value'];
                        $newAllowance->save();

                        $existsIds[]  = $newAllowance->id;
                    }
                }

                if (!empty($existsIds)){
                    //delete unselected
                    $result =   SalaryAllowance::from('salary_allowances as sa')
                                ->where('sa.stm_id','=',$temp_id)
                                ->whereNotIn('sa.id', $existsIds)
                                ->get(['id'])
                                ->toArray();
                    if (SalaryAllowance::destroy($result)){
                    }
                    else{
                    }
                }


                $existsIds  =   [];
                foreach ($request->allDeductions as $key=>$value){
                    if (array_key_exists("id",$value)){
                        $deducId = $value['id'];
                        if (SalaryDeduction::findOrfail($deducId)){
                            $updateDeduction  =  SalaryDeduction::findOrfail($deducId);
                            $updateDeduction->deduction_name  =  $value['deduction_label'];
                            $updateDeduction->type            =  $value['deduction_type'];
                            $updateDeduction->quantity        =  $value['deduction_value'];
                            $updateAllowance->update();

                            $existsIds[]  =  $deducId;
                        }
                        else{
                            //
                        }
                    }
                    else{
                        $newDeduction = new SalaryDeduction;
                        $newDeduction->stm_id          =  $temp_id;
                        $newDeduction->deduction_name  =  $value['deduction_label'];
                        $newDeduction->type            =  $value['deduction_type'];
                        $newDeduction->quantity        =  $value['deduction_value'];
                        $newDeduction->save();

                        $existsIds[]  = $newDeduction->id;
                    }
                }

                if (!empty($existsIds)){
                    //delete unselected
                    $result =   SalaryDeduction::from('salary_deductions as sd')
                        ->where('sd.stm_id','=',$temp_id)
                        ->whereNotIn('sd.id', $existsIds)
                        ->get(['id'])
                        ->toArray();
                    if (SalaryDeduction::destroy($result)){
                    }
                    else{
                    }
                }

                $allTemplates  =  SalaryTemplateMonthly::where([
                        'status'  =>  "active"
                ])->get();
            }
            elseif ($type=="hourly"){
                $editSalaryTemplateHourly  =  SalaryTemplateHourly::findOrFail($temp_id);
                $editSalaryTemplateHourly->grade_name   =  $request->grade_name;
                $editSalaryTemplateHourly->hourly_rate  =  $request->hourly_rate;
                $editSalaryTemplateHourly->update();

                $allTemplates  =  SalaryTemplateHourly::where([
                    'status'  =>  "active"
                ])->get();
            }
            else{

            }

            DB::commit();
            return response()->json([
                'status'        =>  "success",
                "message"       =>  "Template Updated Successfully",
                "allTemplates"  =>  $allTemplates
            ]);

        }
        catch (\Exception $e){
            return response()->json([
                'status'   =>  "error",
                "message"  =>  "Something went wrong"
            ]);
        }
    }

    public function getTemplatesDetails(Request $request){
        $templateId  =  $request->template_id;
        if ($request->type=="monthly"){
            $templateDetail      = SalaryTemplateMonthly::findOrFail($templateId);
            $templateAllowances  =  SalaryAllowance::where([
                    'stm_id'  =>  $templateId
            ])
                ->select('id','allowance_name as allowance_label','quantity as allowance_value','type as allowance_type')
                ->get();
            $templateDeductions  =  SalaryDeduction::where([
                    'stm_id'  =>  $templateId
            ])
                ->select('id','deduction_name as deduction_label','quantity as deduction_value','type as deduction_type')
                ->get();

            return response()->json([
                'status'              =>  "success",
                "templateDetail"      =>  $templateDetail,
                "templateAllowances"  =>  $templateAllowances,
                "templateDeductions"  =>  $templateDeductions
            ]);
        }
        elseif($request->type=="hourly"){
            $templateDetail      = SalaryTemplateHourly::findOrFail($templateId);
            return response()->json([
                'status'              =>  "success",
                "templateDetail"      =>  $templateDetail,
            ]);
        }
        else{

        }
    }

    public function getTemplates(Request $request){
        if ($request->type==="monthly"){
            $allTemplates  =  SalaryTemplateMonthly::where([
                'status'  =>  "active"
            ])->get();
        }
        else{
            $allTemplates  =  SalaryTemplateHourly::where([
                'status'  =>  "active"
            ])->get();
        }

        return response()->json([
            'status'        =>  "success",
            "allTemplates"  =>  $allTemplates
        ]);
    }

    public function saveNewTemplate(Request $request){
        if ($request->type=="monthly"){
            $validator = Validator::make($request->all(), [
                'type'          =>  'required',
                'grade_name'    =>  'required',
                'basic_salary'  =>  'required|numeric',
                'over_time'     =>  'required|numeric',
            ]);
        }
        elseif ($request->type=="hourly"){
            $validator = Validator::make($request->all(), [
                'type'         =>  'required',
                'grade_name'   =>  'required',
                'hourly_rate'  =>  'required|numeric',
            ]);
        }
        else{
            //
        }

        if (!$validator->passes()) {
            return response()->json([
                'status'    => 'errors',
                'errors'    =>  $validator->errors()->all()
            ]);
        }

        DB::beginTransaction();
        try{
            $type  = $request->type;
            if ($type=="monthly"){
                $newTemplate  = new SalaryTemplateMonthly;
                $newTemplate->grade_name    =   $request->grade_name;
                $newTemplate->basic_salary  =   $request->basic_salary;
                $newTemplate->overtime      =   $request->over_time;
                $newTemplate->save();
                foreach ($request->allAllowances as $key=>$value){
                    $newAllowance = new SalaryAllowance;
                    $newAllowance->stm_id          =  $newTemplate->id;
                    $newAllowance->allowance_name  =  $value['allowance_label'];
                    $newAllowance->type            =  $value['allowance_type'];
                    $newAllowance->quantity        =  $value['allowance_value'];
                    $newAllowance->save();
                }
                foreach ($request->allDeductions as $key=>$value){
                    $newDeduction = new SalaryDeduction;
                    $newDeduction->stm_id          =  $newTemplate->id;
                    $newDeduction->deduction_name  =  $value['deduction_label'];
                    $newDeduction->type            =  $value['deduction_type'];
                    $newDeduction->quantity        =  $value['deduction_value'];
                    $newDeduction->save();
                }

                $allTemplates  =  SalaryTemplateMonthly::where([
                    'status'  =>  "active"
                ])->get();
            }
            elseif ($type=="hourly"){
                $newSalaryTemplateHourly  =  new SalaryTemplateHourly;
                $newSalaryTemplateHourly->grade_name   =  $request->grade_name;
                $newSalaryTemplateHourly->hourly_rate  =  $request->hourly_rate;
                $newSalaryTemplateHourly->save();

                $allTemplates  =  SalaryTemplateHourly::where([
                    'status'  =>  "active"
                ])->get();
            }
            else{
            }
            DB::commit();
            return response()->json([
                'status'        =>  "success",
                "message"       =>  "Template Saved Successfully",
                "allTemplates"  =>  $allTemplates
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'   =>  "error",
                "message"  =>  "Something went wrong"
            ]);
        }
    }

    public function payroll(){
       /* return view('single_page.single_page');*/
        return view('single_page.single_page_new');
    }

    public function getAllPayslip(Request $request){
//        dd($request->all());
        $paySlips   =   SalarySlipEmp::
        whereMonth('pay_month',Carbon::parse($request->month)->format('m'))
        ->whereYear('pay_month',Carbon::parse($request->month)->format('Y'))
        ->get();
//        ->get(['emp_type','emp_type_id','type','type_name','pay_month','paid_on','hourly_rate','hours','basic_salary','overtime','payment_type','description','status']);
        $salarySlips  =  [];
        foreach ($paySlips as $key=>$single){
            $mySingle['emp_name']   =   MyHelper::getUserDetail($single->emp_type,$single->emp_type_id);
            $mySingle['pay_month']   =   Carbon::parse($single->pay_month)->format('M-Y');
            $mySingle['emp_type']   =   $single->emp_type;
            $totAllocation  =  0;
            $totDeduction   =  0;
            if ($single->type=="monthly"){
                $findAllowanceDeduction  =  SalarySlipAllowanceDeductionEmp::where('s_s_id','=',$single->id)->get();

                $findAbi  =  AdvancePayment::where([
                    'emp_type'     =>  $single->emp_type,
                    'emp_type_id'  =>  $single->emp_type_id
                ])->get();
                foreach ($findAbi as $key=>$myAbi){
                    $findAbiMonth  =  AdvancePaymentEMIMonth::where([
                        ['as_id','=',$myAbi->id],
                        ['month','=',Carbon::parse($single->pay_month)->format('Y-m-01')],
                    ])->get();
                    foreach ($findAbiMonth as $key1=>$myMonth){
                        $sinDed['id']              =  null;
                        $sinDed['name']            =  "Advance Salary EMI for Month: ".Carbon::parse($myMonth->month)->format('m-Y');
                        $sinDed['quantity']        =  $myMonth->amount;
                        $sinDed['type']            =  'amount';
                        $sinDed['allow_or_deduc']  =  'deduction';
                        $sinDed['editable']        =  0;

                        $sinDed = (object) $sinDed;
                        //dd($sinDed);

                        $findAllowanceDeduction[]  =  $sinDed;
                    }
                }
                //dd($findAllowanceDeduction);


                foreach ($findAllowanceDeduction as $key=>$mysin){
                    if ($mysin->allow_or_deduc=="allowance"){
                        if ($mysin->type=="amount"){
                            $totAllocation  +=  $mysin->quantity;
                        }
                        else{
                            $totAllocation  +=  (($mysin->quantity/100)  *  $single->basic_salary);
                        }
                    }
                    else{
                        if ($mysin->type=="amount"){
                            $totDeduction  +=  $mysin->quantity;
                        }
                        else{
                            $totDeduction  +=  (($mysin->quantity/100)  *  $single->basic_salary);
                        }
                    }
                }


                $overtime = $single->overtime * $single->hours;
                $gross  =   $single->basic_salary  +  $totAllocation +  $overtime ;
                $net    =   $gross  -  $totDeduction;
                //dd($single->basic_salary,$overtime,$totAllocation,$totDeduction,$gross,$net);

                $mySingle['id']           =  $single->id;
                $mySingle['pay_month']    =  Carbon::parse($single->pay_month)->format('F-Y');;
                $mySingle['paid_on']      =  Carbon::parse($single->paid_on)->format('d-m-Y');
                $mySingle['net_salary']   =  $net;
                $mySingle['amount_paid']  =  $net;
                $mySingle['status']  =  $single->status;

            }
            elseif ($single->type=="hourly"){
                $mySingle['id']           =  $single->id;
                $mySingle['pay_month']    =  Carbon::parse($single->pay_month)->format('F-Y');;
                $mySingle['paid_on']      =  Carbon::parse($single->paid_on)->format('d-m-Y');
                $mySingle['net_salary']   =  $single->hourly_rate*$single->hours;
                $mySingle['amount_paid']  =  $single->hourly_rate*$single->hours;
                $mySingle['status']  =  $single->status;
            }
            else{}
            $salarySlips[] =  $mySingle;
        }
//        dd($salarySlips);
        return response()->json([
            'status'    =>  "success",
//            'paySlips'  =>  $paySlips,
            'salarySlips'   =>  $salarySlips
        ]);
    }

    public function getEmpList(){
        $allTeachers    =   MyHelper::allUsers('teachers');
        $allStaffs    =   MyHelper::allUsers('staffs');
//        dd($allTeachers,$allStaffs);
        return response()->json([
            'status'    =>  "success",
            'allTeachers'   =>  $allTeachers,
            'allStaffs'   =>  $allStaffs,
        ]);
    }

    public function saveNewReview(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            $count  =   0;
            //staff start
            $pay_month = Carbon::parse($request->month)->format('Y-m-01');
            $paid_on = Carbon::parse($request->month)->format('0000-00-00');
            if ($request->staffs<>null) {
                foreach ($request->staffs as $singleStaff) {
                    if (!SalarySlipEmp::where([
                        'emp_type' => "staff",
                        'emp_type_id' => $singleStaff['id'],
                    ])->whereMonth('pay_month', Carbon::parse($request->month)->format('m'))
                        ->whereYear('pay_month', Carbon::parse($request->month)->format("Y"))
                        ->exists()
                    ) {
//                        dd('aa');
                        $salaryTemplate = SalaryEmp::where([
                            'emp_type' => "staff",
                            'emp_type_id' => $singleStaff['id'],
                        ])->first();
                        if ($salaryTemplate) {
                            $gradeName = '';
                            if ($salaryTemplate->salary_template_type == "monthly") {
                                $gradeName = SalaryTemplateMonthly::findOrFail($salaryTemplate->salary_template_id, ['grade_name']);
                                $gradeName = $gradeName->grade_name;
                            } elseif ($salaryTemplate->salary_template_type == "hourly") {
                                $gradeName = SalaryTemplateHourly::findOrFail($salaryTemplate->salary_template_id, ['grade_name']);
                                $gradeName = $gradeName->grade_name;
                            } else {
                            }

                            $salaryAlloOrDeduc = SalaryAllowanceDeductionEmp::where('s_emp_id', '=', $salaryTemplate->id)->get();

                            $newPayment = new SalarySlipEmp;
                            $newPayment->emp_type = "staff";
                            $newPayment->emp_type_id = $singleStaff['id'];
                            $newPayment->type = $salaryTemplate->salary_template_type;
                            $newPayment->type_name = $gradeName;
                            $newPayment->pay_month = $pay_month;
                            $newPayment->paid_on = $paid_on;
                            $newPayment->hourly_rate = $salaryTemplate->hourly_rate;
                            $newPayment->hours = 0;
                            $newPayment->basic_salary = $salaryTemplate->basic_salary;
                            $newPayment->overtime = $salaryTemplate->overtime;
                            $newPayment->payment_type = "";
                            $newPayment->description = "";
                            $newPayment->status = "review";
                            $newPayment->save();

                            foreach ($salaryAlloOrDeduc as $key => $single) {
                                $newSalarySlipAlloOrDed = new SalarySlipAllowanceDeductionEmp;
                                $newSalarySlipAlloOrDed->s_s_id = $newPayment->id;
                                $newSalarySlipAlloOrDed->name = $single->name;
                                $newSalarySlipAlloOrDed->type = $single->type;
                                $newSalarySlipAlloOrDed->quantity = $single->quantity;
                                $newSalarySlipAlloOrDed->allow_or_deduc = $single->allow_or_deduc;
                                $newSalarySlipAlloOrDed->save();
                            }
                            $count++;
                        }
                    }
                    else{
//                        dd('else staff');
                    }
                }
            }
            //staff end

            //teacher start
            if ($request->teachers<>null) {
                foreach ($request->teachers as $singleTeacher) {
                    if (!SalarySlipEmp::where([
                        'emp_type' => "teacher",
                        'emp_type_id' => $singleTeacher['id'],
                    ])->whereMonth('pay_month', Carbon::parse($request->month)->format('m'))
                        ->whereYear('pay_month', Carbon::parse($request->month)->format("Y"))
                        ->exists()
                    ) {
                        $salaryTemplate = SalaryEmp::where([
                            'emp_type' => "teacher",
                            'emp_type_id' => $singleTeacher['id'],
                        ])->first();
                        if ($salaryTemplate) {
                            $gradeName = '';
                            if ($salaryTemplate->salary_template_type == "monthly") {
                                $gradeName = SalaryTemplateMonthly::findOrFail($salaryTemplate->salary_template_id, ['grade_name']);
                                $gradeName = $gradeName->grade_name;
                            } elseif ($salaryTemplate->salary_template_type == "hourly") {
                                $gradeName = SalaryTemplateHourly::findOrFail($salaryTemplate->salary_template_id, ['grade_name']);
                                $gradeName = $gradeName->grade_name;
                            } else {
                            }

                            $salaryAlloOrDeduc = SalaryAllowanceDeductionEmp::where('s_emp_id', '=', $salaryTemplate->id)->get();

                            $newPayment = new SalarySlipEmp;
                            $newPayment->emp_type = "teacher";
                            $newPayment->emp_type_id = $singleTeacher['id'];
                            $newPayment->type = $salaryTemplate->salary_template_type;
                            $newPayment->type_name = $gradeName;
                            $newPayment->pay_month = $pay_month;
                            $newPayment->paid_on = $paid_on;
                            $newPayment->hourly_rate = $salaryTemplate->hourly_rate;
                            $newPayment->hours = 0;
                            $newPayment->basic_salary = $salaryTemplate->basic_salary;
                            $newPayment->overtime = $salaryTemplate->overtime;
                            $newPayment->payment_type = "";
                            $newPayment->description = "";
                            $newPayment->status = "review";
                            $newPayment->save();

                            foreach ($salaryAlloOrDeduc as $key => $single) {
                                $newSalarySlipAlloOrDed = new SalarySlipAllowanceDeductionEmp;
                                $newSalarySlipAlloOrDed->s_s_id = $newPayment->id;
                                $newSalarySlipAlloOrDed->name = $single->name;
                                $newSalarySlipAlloOrDed->type = $single->type;
                                $newSalarySlipAlloOrDed->quantity = $single->quantity;
                                $newSalarySlipAlloOrDed->allow_or_deduc = $single->allow_or_deduc;
                                $newSalarySlipAlloOrDed->save();
                            }
                            $count++;
                        }
                    }
                }
            }
            //teacher end
            DB::commit();
            return response()->json([
                'status' => "success",
                'message'   =>  "$count Review generated successfully"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => "error",
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function empMakePayment(Request $request){
        //dd($request->all());
        $get_payment_details    =   SalarySlipEmp::findOrFail($request->payment_id);
        if ($get_payment_details->status<>"paid") {
            $get_payment_details->paid_on = $request->date;
            $get_payment_details->payment_type = $request->payment_type;
            $get_payment_details->description = $request->description;
            $get_payment_details->status = "paid";
            if ($get_payment_details->update()) {
                return response()->json([
                    'status' => "success",
                    'message' => "Payment Successful",
                ]);
            } else {
                return response()->json([
                    'status' => "error",
                    'message' => "Payment not successful",
                ]);
            }
        }
        else{
            return response()->json([
                'status' => "error",
                'message' => "Payment is already done",
            ]);
        }
    }

    public function payrolHome(){
        $allTeachers    =   count(MyHelper::allUsers('teachers'));
        $allStaffs    =   count(MyHelper::allUsers('staffs'));
        return response()->json([
            'status'    =>  'success',
            'total' =>  $allTeachers+$allStaffs
        ]);
    }

}

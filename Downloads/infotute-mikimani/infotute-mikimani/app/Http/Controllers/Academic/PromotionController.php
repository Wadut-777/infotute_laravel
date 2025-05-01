<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Hostel\HostelController;
use App\Login;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\AcademicSession\SessionClass;
use App\models\AcademicSession\SessionClassCategory;
use App\models\AcademicSession\SessionRange;
use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\GradeSetting;
use App\models\Clas;
use App\Http\Controllers\Controller;
use App\models\ClassSchedule\SectionTimeSet;
use App\models\Finance\FinanceAccount;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceFeesDiscount;
use App\models\Finance\FinanceFeesItemsDiscount;
use App\models\Finance\FinanceFeesStudentDiscount;
use App\models\Finance\FinanceFeeTax;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceInvoiceItemTax;
use App\models\Finance\FinanceInvoicePayment;
use App\models\Finance\FinanceInvoiceStudentItemDiscount;
use App\models\Finance\Multipayment;
use App\models\Finance\MultipaymentInvoice;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Transport\PaymentBusFare;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;

class PromotionController extends Controller{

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

    public function finalPromoteStudent(Request $request){
        $request->validate([
            'studentSection'    =>  'required',
            'studentComment'    =>  'required',
            //'studentRetain'     =>  'required',
            'sessionFrom'       =>  'required|exists:academic_sessions,id',
            'sessionTo'         =>  'required|exists:academic_sessions,id',
        ]);
//        dd($request->all());
        DB::beginTransaction();
        try{
            foreach ($request->studentSection as $studKey=>$studSection){
                //dd($studKey,(int)$studSection);
                // check from section if exist and update retain,comment
                $student    =   AdmittedStudent::findOrFail($studKey,['id','section_id']);
                $check  =   AcademicStudentSession::where([
                    ['session_id',(int)$request->sessionFrom],
                    ['section_id',$student->section_id],
                    ['student_id',$studKey],
                ])->first();
                if ($check){
                    $std    =   MyHelper::singleUserDetail($studKey,'student');
                    //   dd($std['roll_number']);
                    $check->comment     =   $request->studentComment[$studKey];
                    if($std['roll_number']<>null) {
                        $check->roll_no = $std['roll_number'];
                    }
                    $retain =   false;
                    if ($request->studentRetain) {
                        if (array_key_exists($studKey, $request->studentRetain)) {
                            $retain = true;
                        }
                    }
                    $check->retain  =   $retain;
                    $check->update();
                }

                //save new session
                //check if already saved

                $checkNewSession  =   AcademicStudentSession::where([
                    ['session_id',(int)$request->sessionTo],
//                    ['section_id',(int)$request->studentSection[$studKey]],
                    ['student_id',$studKey],
                ])->first();
                if (!$checkNewSession){
                    $studNewSession     =   new AcademicStudentSession;
                    $studNewSession->session_id     =   (int)$request->sessionTo;
                    $newSection =   (int)$request->studentSection[$studKey];
                    if ($request->studentRetain) {
                        if (array_key_exists($studKey, $request->studentRetain)) {
                            $newSection = $student->section_id;
                        }
                    }
                    $studNewSession->section_id     =   $newSection;
                    $studNewSession->student_id     =   $studKey;
                    $studNewSession->admission_type     =   "renewal";
                    if($std['roll_number']<>null){
                        $studNewSession->roll_no       =   $std['roll_number'];
                    }
                    $studNewSession->save();

                    //update admitted_student table
                    $student->section_id    =   $newSection;
                    $student->session_id    =   $studNewSession->id;
                    $student->update();

                    //fees start
                    // for class
                    $section =  Section::findOrFail($newSection,['classid']);
                    $myClassFees   =   DB::table('finance_fees_types as fft')
                        ->join('finance_fees as ff','ff.fees_type','fft.id')
                        ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                        ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                        ->where([
                            'ff.status'         =>  'active',
                            'ff.acc_session_id' =>  (int)$request->sessionTo,
                            'ff.deleted_at'     =>  null,
                            'ffp.deleted_at'    =>  null,
                            'ffp.payer_type'    =>  'class',
                            'ffp.payer_id'      =>  $section->classid,
                        ])
                        ->where('admission_type','=',null)
//                        ->orWhere('admission_type','=',"renewal")
                        ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                        ->get();
                    $myClassFees1   =   DB::table('finance_fees_types as fft')
                        ->join('finance_fees as ff','ff.fees_type','fft.id')
                        ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                        ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                        ->where([
                            'ff.status'         =>  'active',
                            'ff.acc_session_id' =>  (int)$request->sessionTo,
                            'ff.deleted_at'     =>  null,
                            'ffp.deleted_at'    =>  null,
                            'ffp.payer_type'    =>  'class',
                            'ffp.payer_id'      =>  $section->classid,
                        ])
//                        ->where('admission_type','=',null)
                        ->where('admission_type','=',"renewal")
                        ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                        ->get();
                    $myClassFeesResult  =   $myClassFees->merge($myClassFees1);
                    //dd($myClassFees);
                    foreach ($myClassFeesResult as $sinFee){
                        //dd($sinFee);
                        if (!FinanceInvoice::where([
                            'fees_id'   =>  $sinFee->id,
                            'type'      =>  "student",
                            'type_id'   =>  $studKey,
                        ])->exists()) {
                            // new invoice
                            $dy_invoice_id =   MyHelper::invoiceIdForAll();
                            //dd($dy_invoice_id);
                            $newInvoice = new FinanceInvoice;
                            $newInvoice->fees_id        =   $sinFee->id;
                            $newInvoice->invoice_id     =   $dy_invoice_id;
                            $newInvoice->type           =   "student";
                            $newInvoice->type_id        =   $studKey;
                            $newInvoice->invoice_date   =   $sinFee->invoice_date;
                            $newInvoice->due_date       =   $sinFee->due_date;
                            $newInvoice->discount_label =   $sinFee->discount_label;
                            $newInvoice->discount_qty   =   $sinFee->discount_qty;
                            $newInvoice->discount_type  =   $sinFee->discount_type;
                            $newInvoice->save();
                            //$invoiceGeneratedCount++;

                            // invoice item start
                            $feesItems  =   FinanceFeeItem::where([
                                'fees_id'   =>  $sinFee->id
                            ])->get();
                            foreach ($feesItems as $key => $single_item) {
                                $newItem = new FinanceInvoiceItem;
                                $newItem->invoice_id        =   $newInvoice->id;
                                $newItem->item_name         =   $single_item->item_name;
                                $newItem->item_description  =   $single_item->item_description;
                                $newItem->rate              =   $single_item->rate;
                                $newItem->qty               =   $single_item->qty;
                                $newItem->original_tot      =   $single_item->rate *   $single_item->qty;
                                $newItem->fees_item_id      =   $single_item->id;
                                $newItem->save();
                            }
                            // invoice item end

                            //invoice tax start
                            $feesTax  =   FinanceFeeTax::where([
                                'fees_id'   =>  $sinFee->id
                            ])->get();
                            foreach ($feesTax as $key => $single_tax) {
                                $newTax = new FinanceInvoiceItemTax;
                                $newTax->invoice_id     =   $newInvoice->id;
                                $newTax->tax_name       =   $single_tax->tax_name;
                                $newTax->tax_rate       =   $single_tax->tax_rate;
                                $newTax->save();
                            }
                            //invoice tax end
                            $inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                            $update_inv  =   FinanceInvoice::findOrFail($newInvoice->id);
                            $update_inv->tot_amount =   $inv_tot;
                            $update_inv->update();
                        } else {
                            // invoice already generated
                        }
                    }
                    //fees end


                }
            }
            DB::commit();
            return redirect()->back()->with('success',"Promotion Successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }

    }

    /*public function finalPromoteStudent(Request $request)
    {
        $request->validate([
            'studentSection' => 'required',
            'studentComment' => 'required',
            'sessionFrom' => 'required|exists:academic_sessions,id',
            'sessionTo' => 'required|exists:academic_sessions,id',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->studentSection as $studentId => $newSectionId) {
                $student = AdmittedStudent::findOrFail($studentId, ['id', 'section_id']);

                // Update current session details
                $existingSession = AcademicStudentSession::where([
                    'session_id' => (int)$request->sessionFrom,
                    'section_id' => $student->section_id,
                    'student_id' => $studentId,
                ])->first();

                if ($existingSession) {
                    $studentDetails = MyHelper::singleUserDetail($studentId, 'student');
                    $existingSession->comment = $request->studentComment[$studentId];
                    $existingSession->roll_no = $studentDetails['roll_number'] ?? $existingSession->roll_no;
                    $existingSession->retain = isset($request->studentRetain[$studentId]);
                    $existingSession->update();
                }

                // Ensure student isn't duplicated in the new session
                $newSessionExists = AcademicStudentSession::where([
                    'session_id' => (int)$request->sessionTo,
                    'student_id' => $studentId,
                ])->exists();

                if (!$newSessionExists) {
                    // Assign student to new session
                    $newSession = new AcademicStudentSession();
                    $newSession->session_id = (int)$request->sessionTo;
                    $newSession->section_id = isset($request->studentRetain[$studentId]) ? $student->section_id : (int)$newSectionId;
                    $newSession->student_id = $studentId;
                    $newSession->admission_type = "renewal";
                    $newSession->roll_no = $studentDetails['roll_number'] ?? null;
                    $newSession->save();

                    // Update student's section
                    $student->section_id = $newSession->section_id;
                    $student->session_id = $newSession->id;
                    $student->update();

                    // Generate Fees & Invoice
                    $this->generateFeesInvoice($studentId, $newSession->section_id, (int)$request->sessionTo);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', "Promotion Successful");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }*/

    /**
     * Generates Fees & Invoices for a Promoted Student.
     */
    /*private function generateFeesInvoice($studentId, $newSectionId, $sessionTo)
    {
        $section = Section::findOrFail($newSectionId, ['classid']);

        $fees = DB::table('finance_fees_types as fft')
            ->join('finance_fees as ff', 'ff.fees_type', 'fft.id')
            ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
            ->whereNotIn('fft.fees_type', ['Hostel', 'Transport'])
            ->where([
                'ff.status' => 'active',
                'ff.acc_session_id' => $sessionTo,
                'ff.deleted_at' => null,
                'ffp.deleted_at' => null,
                'ffp.payer_type' => 'class',
                'ffp.payer_id' => $section->classid,
            ])
            ->whereIn('admission_type', [null, "renewal"])
            ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name')
            ->get();

        foreach ($fees as $fee) {
            if (!FinanceInvoice::where(['fees_id' => $fee->id, 'type' => "student", 'type_id' => $studentId])->exists()) {
                // Create Invoice
                $invoice = new FinanceInvoice();
                $invoice->fees_id = $fee->id;
                $invoice->invoice_id = MyHelper::invoiceIdForAll();
                $invoice->type = "student";
                $invoice->type_id = $studentId;
                $invoice->invoice_date = $fee->invoice_date;
                $invoice->due_date = $fee->due_date;
                $invoice->discount_label = $fee->discount_label ?? '';
                $invoice->discount_qty = $fee->discount_qty ?? 0;
                $invoice->discount_type = $fee->discount_type ?? 'fixed';
                $invoice->save();

                // Insert invoice items in batch
                $items = FinanceFeeItem::where('fees_id', $fee->id)->get()->map(function ($item) use ($invoice) {
                    return [
                        'invoice_id' => $invoice->id,
                        'item_name' => $item->item_name,
                        'item_description' => $item->item_description,
                        'rate' => $item->rate,
                        'qty' => $item->qty,
                        'original_tot' => $item->rate * $item->qty,
                        'fees_item_id' => $item->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->toArray();
                FinanceInvoiceItem::insert($items);

                // Insert invoice taxes in batch
                $taxes = FinanceFeeTax::where('fees_id', $fee->id)->get()->map(function ($tax) use ($invoice) {
                    return [
                        'invoice_id' => $invoice->id,
                        'tax_name' => $tax->tax_name,
                        'tax_rate' => $tax->tax_rate,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->toArray();
                FinanceInvoiceItemTax::insert($taxes);

                // Update invoice total
                $invoiceTotal = MyHelper::getInvoiceTotal(Hashids::encode($invoice->id));
                FinanceInvoice::where('id', $invoice->id)->update(['tot_amount' => $invoiceTotal]);
            }
        }
    }*/


    public function finalCopyToPrevStudent(Request $request){
      //  dd($request->all());
        $request->validate([
            'studentSection'    =>  'required',
            'sessionFrom'       =>  'required|exists:academic_sessions,id',
            'sessionTo'         =>  'required|exists:academic_sessions,id',
        ]);
//        dd($request->all());
        DB::beginTransaction();
        try{
            foreach ($request->studentSection as $studKey=>$studSection){
                //dd($studKey,(int)$studSection);
                // check from section if exist and update retain,comment
                $student    =   AdmittedStudent::findOrFail($studKey,['id','section_id']);


                //save new session
                //check if already saved

                $checkNewSession  =   AcademicStudentSession::where([
                    ['session_id',(int)$request->sessionTo],
                    //['section_id',(int)$request->studentSection[$studKey]],
                    ['student_id',$studKey],
                ])->first();
                if (!$checkNewSession){
                    $studNewSession     =   new AcademicStudentSession;
                    $studNewSession->session_id     =   (int)$request->sessionTo;
                    $newSection =   (int)$request->studentSection[$studKey];
                    if ($request->studentRetain) {
                        if (array_key_exists($studKey, $request->studentRetain)) {
                            $newSection = $student->section_id;
                        }
                    }
                    $studNewSession->section_id     =   $newSection;
                    $studNewSession->student_id     =   $studKey;
                    $studNewSession->admission_type     =   "renewal";
                    $studNewSession->retain             =   0;
                    $studNewSession->save();


                    //fees start
                    // for class
                    $section =  Section::findOrFail($newSection,['classid']);
                    $myClassFees   =   DB::table('finance_fees as ff')
                        ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                        ->where([
                            'ff.status'         =>  'active',
                            'ff.acc_session_id' =>  (int)$request->sessionTo,
                            'ff.deleted_at'     =>  null,
                            'ffp.deleted_at'    =>  null,
                            'ffp.payer_type'    =>  'class',
                            'ffp.payer_id'      =>  $section->classid,
                        ])
                        ->where('admission_type','=',null)
//                        ->orWhere('admission_type','=',"renewal")
                        ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                        ->get();
                    $myClassFees1   =   DB::table('finance_fees as ff')
                        ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                        ->where([
                            'ff.status'         =>  'active',
                            'ff.acc_session_id' =>  (int)$request->sessionTo,
                            'ff.deleted_at'     =>  null,
                            'ffp.deleted_at'    =>  null,
                            'ffp.payer_type'    =>  'class',
                            'ffp.payer_id'      =>  $section->classid,
                        ])
//                        ->where('admission_type','=',null)
                        ->where('admission_type','=',"renewal")
                        ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                        ->get();
                    $myClassFeesResult  =   $myClassFees->merge($myClassFees1);
                    //dd($myClassFees);
                    foreach ($myClassFeesResult as $sinFee){
                        //dd($sinFee);
                        if (!FinanceInvoice::where([
                            'fees_id'   =>  $sinFee->id,
                            'type'      =>  "student",
                            'type_id'   =>  $studKey,
                        ])->exists()) {
                            // new invoice
                            $dy_invoice_id =   MyHelper::invoiceIdForAll();
                            //dd($dy_invoice_id);
                            $newInvoice = new FinanceInvoice;
                            $newInvoice->fees_id        =   $sinFee->id;
                            $newInvoice->invoice_id     =   $dy_invoice_id;
                            $newInvoice->type           =   "student";
                            $newInvoice->type_id        =   $studKey;
                            $newInvoice->invoice_date   =   $sinFee->invoice_date;
                            $newInvoice->due_date       =   $sinFee->due_date;
                            $newInvoice->discount_label =   $sinFee->discount_label;
                            $newInvoice->discount_qty   =   $sinFee->discount_qty;
                            $newInvoice->discount_type  =   $sinFee->discount_type;
                            $newInvoice->save();
                            //$invoiceGeneratedCount++;

                            // invoice item start
                            $feesItems  =   FinanceFeeItem::where([
                                'fees_id'   =>  $sinFee->id
                            ])->get();
                            foreach ($feesItems as $key => $single_item) {
                                $newItem = new FinanceInvoiceItem;
                                $newItem->invoice_id        =   $newInvoice->id;
                                $newItem->item_name         =   $single_item->item_name;
                                $newItem->item_description  =   $single_item->item_description;
                                $newItem->rate              =   $single_item->rate;
                                $newItem->qty               =   $single_item->qty;
                                $newItem->original_tot      =   $single_item->rate *   $single_item->qty;
                                $newItem->fees_item_id      =   $single_item->id;
                                $newItem->save();
                            }
                            // invoice item end

                            //invoice tax start
                            $feesTax  =   FinanceFeeTax::where([
                                'fees_id'   =>  $sinFee->id
                            ])->get();
                            foreach ($feesTax as $key => $single_tax) {
                                $newTax = new FinanceInvoiceItemTax;
                                $newTax->invoice_id     =   $newInvoice->id;
                                $newTax->tax_name       =   $single_tax->tax_name;
                                $newTax->tax_rate       =   $single_tax->tax_rate;
                                $newTax->save();
                            }
                            //invoice tax end
                            $inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                            $update_inv  =   FinanceInvoice::findOrFail($newInvoice->id);
                            $update_inv->tot_amount =   $inv_tot;
                            $update_inv->update();
                        } else {
                            // invoice already generated
                        }
                    }
                    //fees end


                }
            }
            DB::commit();
            return redirect()->back()->with('success',"Copied to previous Successful");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }

    }

    public function retrievePromotionSection(Request $request){
        //dd($request->all());
        $sessFrom       =   AcademicSession::findOrFail($request->sessFrom,['id','session_name']);
        $sessFromName   =   $sessFrom->session_name;
        $sessTo         =   AcademicSession::findOrFail($request->sessTo,['id','session_name']);
        $sessToName     =   $sessTo->session_name;
        $class          =   Clas::findOrFail($request->clas,['name']);
        $className      =   $class->name;
        $section        =   Section::findOrFail($request->section,['name']);
        $sectionName    =   $section->name;

        $students   =   DB::table('admitted_students as ads')
                        ->join('academic_student_sessions as ass','ads.id','=','ass.student_id')
                        ->where([
                            ['ass.session_id','=',$request->sessFrom],
                            ['ass.section_id','=',$request->section],
                            ['ads.status','=','active'],
                            ['ads.deleted_at','=',null],
                            ['ass.retain','=',null],
                            ['ass.status','=','active'],
                            ['ass.deleted_at','=',null],
                        ])
                        ->select('ads.id as sId','ads.roll_no')
                        ->get();
        //dd($students);


        $section_time_set   =   SectionTimeSet::where([
            'acc_session_id'    =>  $request->sessFrom,
            'section_id'        =>  $request->section
        ])->first();
        if ($section_time_set) {
            if ($section_time_set->gr_setup_id == null) {
                return redirect()->back()->with('error', "Please select Grade Setup for this section.");
            }
        }
        else{
            return redirect()->back()->with('error', "Please setup Class Schedule Set for this section");
        }
        $gradeSetting      =    GradeSetting::where([
                                        'acc_session_id' =>  $request->sessFrom,
                                        'gr_setup_id'    =>  $section_time_set->gr_setup_id
                                ])->first();
        $gradePeriods      =    GradePeriod::where([
                                   ['status','=','active'],
                                   ['acc_session_id','=',$request->sessFrom],
                                   ['gr_setup_id','=',$section_time_set->gr_setup_id]
                                ])->get();
        $gradePeriodTotal   =   GradePeriod::where([
                                    ['status','=','active'],
                                    ['acc_session_id','=',$request->sessFrom],
                                    ['gr_setup_id','=',$section_time_set->gr_setup_id]
                                ])->sum('weight');
        //dd($gradePeriodTotal);
        if ($gradeSetting->grade_period ==  0){
//            dd('gp 0');
            //all assessments
            $allAssessments = DB::table('assessments as a')
                                ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                                ->where([
                                    ['a.overall_count', '=', 1],
                                    ['a.applies_to', '=', 'all'],
                                    ['a.published', '=', 1],
                                    ['a.grade_period_id', '=', null],
                                    ['a.deleted_at', '=', null],
                                    ['a.status', '=', "active"],
                                    ['ac.acc_session_id', '=', $request->sessFrom],
                                ])
                                ->select('*','a.name as assName','a.id as assId')
                                ->get()
                                ->toArray();
            //cls assessments
            $classAssessments = DB::table('classes as cls')
                ->join('assessment_applies as aa', 'cls.id', 'aa.type_id')
                ->join('assessments as a', 'a.id', 'aa.assessment_id')
                ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                ->where([
                    ['a.overall_count', '=', 1],
                    ['a.applies_to', '=', 'class'],
                    ['a.published', '=', 1],
                    ['a.grade_period_id', '=', null],
                    ['a.deleted_at', '=', null],
                    ['a.status', '=', "active"],
                    ['aa.type', '=', "class"],
                    ['aa.type_id', '=', $request->clas],
                    ['ac.acc_session_id', '=', $request->sessFrom],
                ])
                ->select('*','a.name as assName','a.id as assId')
                ->get()
                ->toArray();
            //section assessments
            $sectionAssessments = DB::table('sections as sec')
                ->join('assessment_applies as aa', 'sec.id', 'aa.type_id')
                ->join('assessments as a', 'a.id', 'aa.assessment_id')
                ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                ->where([
                    ['a.overall_count', '=', 1],
                    ['a.applies_to', '=', 'section'],
                    ['a.published', '=', 1],
                    ['a.grade_period_id', '=', null],
                    ['a.deleted_at', '=', null],
                    ['a.status', '=', "active"],
                    ['aa.type', '=', "section"],
                    ['aa.type_id', '=', $request->section],
                    ['ac.acc_session_id', '=', $request->sessFrom],
                ])
                ->select('*','a.name as assName','a.id as assId')
                ->get()
                ->toArray();
            //core subject assessments
            $subjectAssessments = DB::table('assessment_category as ac')
                ->join('assessments as a','ac.id','=','a.assessment_category_id')
                ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
                ->where([
                    ['a.overall_count', '=', 1],
                    ['a.applies_to', '=', 'subject'],
                    ['aa.type', '=', "subject"],
                    ['a.published', '=', 1],
                    ['a.grade_period_id', '=', null],
                    ['alsc.class_id', '=', $request->clas],
                    ['alsc.acc_session_id', '=', $request->sessFrom],
                    ['ac.acc_session_id', '=', $request->sessFrom],
                    ['a.deleted_at', '=', null],
                    ['a.status', '=', "active"],
                ])
                ->select('*','a.name as assName','a.id as assId')
                ->get()
                ->toArray();
            $subjectCoreAssessments = DB::table('assessment_category as ac')
                ->join('assessments as a','ac.id','=','a.assessment_category_id')
                ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
                ->where([
                    ['a.overall_count', '=', 1],
                    ['a.applies_to', '=', 'subject'],
                    ['aa.type', '=', "subject"],
                    ['a.published', '=', 1],
                    ['a.grade_period_id', '<>', null],
                    ['alsc.class_id', '=', $request->clas],
                    ['alsc.acc_session_id', '=', $request->sessFrom],
                    ['alsc.deleted_at', '=', null],
                    ['ac.acc_session_id', '=', $request->sessFrom],
                    ['a.deleted_at', '=', null],
                    ['a.status', '=', "active"],
                    ['sub.subject_type', '=', "Core"],
                ])
                ->select('*','a.name as assName','a.id as assId')
                ->get()
                ->toArray();
        }
        else{
//            dd('gp <>0');
            //all assessments
            $allAssessments = DB::table('assessments as a')
                ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                ->where([
                    ['a.overall_count', '=', 1],
                    ['a.applies_to', '=', 'all'],
                    ['a.published', '=', 1],
                    ['a.grade_period_id', '<>', null],
                    ['a.deleted_at', '=', null],
                    ['a.status', '=', "active"],
                    ['ac.acc_session_id', '=', $request->sessFrom],
                ])
                ->select('*','a.name as assName','a.id as assId')
                ->get()
                ->toArray();
            //cls assessments
            $classAssessments = DB::table('classes as cls')
                ->join('assessment_applies as aa', 'cls.id', 'aa.type_id')
                ->join('assessments as a', 'a.id', 'aa.assessment_id')
                ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                ->where([
                    ['a.overall_count', '=', 1],
                    ['a.applies_to', '=', 'class'],
                    ['a.published', '=', 1],
                    ['a.grade_period_id', '<>', null],
                    ['a.deleted_at', '=', null],
                    ['a.status', '=', "active"],
                    ['aa.type', '=', "class"],
                    ['aa.type_id', '=', $request->clas],
                    ['ac.acc_session_id', '=', $request->sessFrom],
                ])
                ->select('*','a.name as assName','a.id as assId')
                ->get()
                ->toArray();
            //section assessments
            $sectionAssessments = DB::table('sections as sec')
                ->join('assessment_applies as aa', 'sec.id', 'aa.type_id')
                ->join('assessments as a', 'a.id', 'aa.assessment_id')
                ->join('assessment_category as ac','ac.id','=','a.assessment_category_id')
                ->where([
                    ['a.overall_count', '=', 1],
                    ['a.applies_to', '=', 'section'],
                    ['a.published', '=', 1],
                    ['a.grade_period_id', '<>', null],
                    ['a.deleted_at', '=', null],
                    ['a.status', '=', "active"],
                    ['aa.type', '=', "section"],
                    ['aa.type_id', '=', $request->section],
                    ['ac.acc_session_id', '=', $request->sessFrom],
                ])
                ->select('*','a.name as assName','a.id as assId')
                ->get()
                ->toArray();
            //core subject assessments
            $subjectCoreAssessments = DB::table('assessment_category as ac')
                ->join('assessments as a','ac.id','=','a.assessment_category_id')
                ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
                ->where([
                    ['a.overall_count', '=', 1],
                    ['a.applies_to', '=', 'subject'],
                    ['aa.type', '=', "subject"],
                    ['a.published', '=', 1],
                    ['a.grade_period_id', '<>', null],
                    ['alsc.class_id', '=', $request->clas],
                    ['alsc.acc_session_id', '=', $request->sessFrom],
                    ['alsc.deleted_at', '=', null],
                    ['ac.acc_session_id', '=', $request->sessFrom],
                    ['a.deleted_at', '=', null],
                    ['a.status', '=', "active"],
                    ['sub.subject_type', '=', "Core"],
                ])
                ->select('*','a.name as assName','a.id as assId')
                ->get()
                ->toArray();
        }

        $classSubjects   =   DB::table('subjects as sub')
            ->join('academic_link_subject_classes as alsc', 'alsc.subject_id', '=','sub.id')
            ->where([
                ['alsc.class_id', '=', $request->clas],
                ['alsc.acc_session_id', '=', $request->sessFrom],
                ['alsc.deleted_at', '=', null],
                ['sub.deleted_at', '=', null],
                ['sub.status', '=', "active"]
            ])
            ->select('sub.id as subId','sub.name as subName','sub.code','sub.credit','sub.subject_type')
            ->get()
            ->toArray();
        foreach ($classSubjects as $subKey=>$sinSub){
            $term   =   [];
            foreach ($gradePeriods as $sinGP){
                $count  =   0;
                foreach ($allAssessments as $ass){
                    if ($ass->grade_period_id===$sinGP->id){
                        $count++;
                    }
                }
                foreach ($classAssessments as $ass){
                    if ($ass->grade_period_id===$sinGP->id){
                        $count++;
                    }
                }
                foreach ($sectionAssessments as $ass){
                    if ($ass->grade_period_id===$sinGP->id){
                        $count++;
                    }
                }
                foreach ($subjectCoreAssessments as $ass){
                    if (($ass->grade_period_id===$sinGP->id)&&($sinSub->subId===$ass->subject_id)){
                        $count++;
                    }
                }
                $term[$sinGP->id]   =   $count;
            }
            $classSubjects[$subKey]->terms =   $term;
        }
        //dd($classSubjects);
        //dd($allAssessments,$classAssessments,$sectionAssessments,$subjectCoreAssessments);

        //all elective subjects for all students
        $allElectiveSubjects    =   [];

        //student elective subjects
        $studentElectiveSubjects    =   [];
        $studentAssessmentValues    =   [];
        foreach ($students as $stdKey=>$singleStudent){
            $student    =   MyHelper::singleUserDetail($singleStudent->sId,'student');
            $students[$stdKey]->details    =   $student;
//            dd($students);
            $studElective   =   DB::table('subjects as sub')
                                ->join('elective_subjects_allocations as esa','sub.id','=','esa.subject_id')
                                ->where([
                                    ['sub.status','active'],
                                    ['sub.deleted_at',null],
                                    ['esa.section_id', $request->section],
                                    ['esa.student_id',$singleStudent->sId],
                                    ['esa.acc_session_id',$request->sessFrom],
                                ])
                                ->select('sub.id as subId','sub.name as subName','esa.student_id as sId','sub.code','sub.credit','sub.subject_type')
                                ->get();
            $sinStudEle['student_id']   =   $singleStudent->sId;

            $subAssess  =   [];
            foreach ($studElective as $myK=>$siEle){
                //
                    $c  =   0;
                    foreach ($allElectiveSubjects as $kEleSub=>$eleSub){
                        if ($eleSub->subId==$siEle->subId){ $c++; }
                    }
                    if ($c==0){
                        $allElectiveSubjects[]  =   $siEle;
                    }
                //

                $subjectCoreAssess = DB::table('assessment_category as ac')
                    ->join('assessments as a','ac.id','=','a.assessment_category_id')
                    ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                    ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                    ->where([
                        ['a.overall_count', '=', 1],
                        ['a.applies_to', '=', 'subject'],
                        ['aa.type', '=', "subject"],
                        ['a.published', '=', 1],
                        ['a.grade_period_id', '<>', null],
                        ['ac.acc_session_id', '=', $request->sessFrom],
                        ['a.deleted_at', '=', null],
                        ['a.status', '=', "active"],
                        ['sub.id', '=', $siEle->subId],
                    ])
                    ->select('*','a.name as assName','a.id as assId')
                    ->get()
                    ->toArray();
                $singleAss["sub"]     = $siEle;
                $singleAss["assess"]  = $subjectCoreAssess;
                $subAssess[]    =   $singleAss;
            }
            $sinStudEle['subjects']     =   $subAssess;
            $studentElectiveSubjects[]  =   $sinStudEle;

            //student assessments score
            $studAssess    =   DB::table('assessment_category as ac')
                                ->join('assessments as a','ac.id','=','a.assessment_category_id')
                                ->join('student_assessment_grade_values as sagv','a.id','=','sagv.assessment_id')
                                ->where([
                                    ['a.published', '=', 1],
                                    ['ac.deleted_at', '=', null],
                                    ['sagv.student_id', '=', $singleStudent->sId],
                                    ['ac.status', '=', "active"],
                                    ['ac.acc_session_id', '=', $request->sessFrom],
                                ])
                                ->select('a.name as assName','a.id as assId','sagv.value as assValue')
                                ->get()
                                ->toArray();
            $stdAssValue['student_id']  =   $singleStudent->sId;
            $stdAssValue['ass_value']  =   $studAssess;

            $studentAssessmentValues[]  =   $stdAssValue;
        }

        foreach ($allElectiveSubjects as $subKey=>$sinSub){
            foreach ($gradePeriods as $sinGP) {
                $subElectiveAssessCount = DB::table('assessment_category as ac')
                    ->join('assessments as a','ac.id','=','a.assessment_category_id')
                    ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                    ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                    ->where([
                        ['a.overall_count', '=', 1],
                        ['a.applies_to', '=', 'subject'],
                        ['aa.type', '=', "subject"],
                        ['aa.type_id', '=', $sinSub->subId],
                        ['a.published', '=', 1],
                        ['a.grade_period_id', '=', $sinGP->id],
                        ['ac.acc_session_id', '=', $request->sessFrom],
                        ['a.deleted_at', '=', null],
                        ['a.status', '=', "active"],
                        ['sub.id', '=', $sinSub->subId],
                        ['sub.subject_type', '=', 'Elective'],
                    ])
                    ->count();
                //dd($subElectiveAssessCount);
                $term[$sinGP->id]   =   $subElectiveAssessCount;
            }
            $allElectiveSubjects[$subKey]->terms =   $term;
        }
        $allElectiveSubjectsAssessments =   DB::table('assessment_category as ac')
                        ->join('assessments as a','ac.id','=','a.assessment_category_id')
                        ->join('assessment_applies as aa', 'a.id', '=','aa.assessment_id')
                        ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                        ->where([
                            ['a.overall_count', '=', 1],
                            ['a.applies_to', '=', 'subject'],
                            ['aa.type', '=', "subject"],
                            ['a.published', '=', 1],
                            ['ac.acc_session_id', '=', $request->sessFrom],
                            ['a.deleted_at', '=', null],
                            ['a.status', '=', "active"],
                            ['sub.subject_type', '=', 'Elective'],
                        ])
                        ->select('*','a.name as assName','a.id as assId','sub.id as subject_id')
                        ->get()
                        ->toArray();
        //dd($allElectiveSubjects,$allElectiveSubjectsAssessments);
        //dd($studentAssessmentValues);

        //dd($allElectiveSubjects);
        /*$allCourses         =   AcademicCourse::where([
            ['status','active']
        ])->orderBy('name', 'asc')->get();
        $allClasses         =   Clas::orderBy('name','asc')->get();*/
        $allCourses  =   MyHelper::academic('courses',$request->sessTo);
        $allClasses  =   MyHelper::academic('classes',$request->sessTo);
      /*  return view('academic.promotion',[
            'students'      =>  $students,
            'check'         =>  1,
            'sessFromName'  =>  $sessFromName,
            'sessFromId'    =>  $sessFrom->id,
            'sessToName'    =>  $sessToName,
            'sessToId'      =>  $sessTo->id,
            'className'     =>  $className,
            'sectionName'   =>  $sectionName,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
            'gradePeriods'  =>  $gradePeriods,
            'enableGradePeriod' =>  $gradeSetting->grade_period,
            'classSubjects' =>  $classSubjects,
            'allAssessments'    =>  $allAssessments,
            'classAssessments'  =>  $classAssessments,
            'sectionAssessments'    =>  $sectionAssessments,
            'subjectCoreAssessments' =>  $subjectCoreAssessments,
            'studentElectiveSubjects'   =>  $studentElectiveSubjects,
            'gradePeriodTotal'  =>  $gradePeriodTotal,
            'studentAssessmentValues'   =>  $studentAssessmentValues,

            'allElectiveSubjects'   =>  $allElectiveSubjects,
            'allElectiveSubjectsAssessments'    =>  $allElectiveSubjectsAssessments
        ]);  */
        return view('academic.promotion_new',[
            'students'      =>  $students,
            'check'         =>  1,
            'sessFromName'  =>  $sessFromName,
            'sessFromId'    =>  $sessFrom->id,
            'sessToName'    =>  $sessToName,
            'sessToId'      =>  $sessTo->id,
            'className'     =>  $className,
            'sectionName'   =>  $sectionName,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
            'gradePeriods'  =>  $gradePeriods,
            'enableGradePeriod' =>  $gradeSetting->grade_period,
            'classSubjects' =>  $classSubjects,
            'allAssessments'    =>  $allAssessments,
            'classAssessments'  =>  $classAssessments,
            'sectionAssessments'    =>  $sectionAssessments,
            'subjectCoreAssessments' =>  $subjectCoreAssessments,
            'studentElectiveSubjects'   =>  $studentElectiveSubjects,
            'gradePeriodTotal'  =>  $gradePeriodTotal,
            'studentAssessmentValues'   =>  $studentAssessmentValues,

            'allElectiveSubjects'   =>  $allElectiveSubjects,
            'allElectiveSubjectsAssessments'    =>  $allElectiveSubjectsAssessments
        ]);
    }

    public function retrievePromotionSectionNew(Request $request){
        //dd($request->all());
        $sessFrom       =   AcademicSession::findOrFail($request->sessFrom,['id','session_name']);
        $sessFromName   =   $sessFrom->session_name;
        $sessTo         =   AcademicSession::findOrFail($request->sessTo,['id','session_name']);
        $sessToName     =   $sessTo->session_name;
        $class          =   Clas::findOrFail($request->clas,['name']);
        $className      =   $class->name;
        $section        =   Section::findOrFail($request->section,['name']);
        $sectionName    =   $section->name;

        $students   =   DB::table('admitted_students as ads')
            ->join('academic_student_sessions as ass','ads.id','=','ass.student_id')
//            ->join('logins as l','ass.student_id','=','l.user_id')
            ->where([
                ['ass.session_id','=',$request->sessFrom],
                ['ass.section_id','=',$request->section],
                ['ads.status','=','active'],
                ['ads.deleted_at','=',null],
                ['ass.retain','=',null],
                ['ass.status','=','active'],
                ['ass.deleted_at','=',null],
//                ['l.deleted_at','=',null],
//                ['l.status','=','active'],
            ])
            ->select('ads.id as sId','ads.roll_no')
            ->get();
        foreach ($students as $stdKey=>$singleStudent) {

            if (Login::where([
                'user_type' =>  "student",
                'user_id' =>  $singleStudent->sId,
                'status'    =>  "active"
            ])->exists()){
                $student = MyHelper::singleUserDetail($singleStudent->sId, 'student');
                $students[$stdKey]/*->details*/ = $student;
            }
            else{
                unset($students[$stdKey]);
            }

//            dd($singleStudent);
        }
        $studentss = $students->toArray();

        $names = array();

        foreach ($studentss as  $key=>$val)
        {
            $names[$key] = $val['roll_number'];
        }

        array_multisort($names, SORT_ASC, $studentss);

      //  dd($studentss);


        $allCourses  =   MyHelper::academic('courses',$request->sessTo);
        $allClasses  =   MyHelper::academic('classes',$request->sessTo);
        return view('academic.promotion_latest',[
            'students'      =>  $studentss,
            'check'         =>  1,
            'sessFromName'  =>  $sessFromName,
            'sessFromId'    =>  $sessFrom->id,
            'sessToName'    =>  $sessToName,
            'sessToId'      =>  $sessTo->id,
            'className'     =>  $className,
            'sectionName'   =>  $sectionName,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
        ]);
    }

    public function retrieveCopyToSection(Request $request){
        //dd($request->all());
        $sessFrom       =   AcademicSession::findOrFail($request->sessFrom,['id','session_name']);
        $sessFromName   =   $sessFrom->session_name;
        $sessTo         =   AcademicSession::findOrFail($request->sessTo,['id','session_name']);
        $sessToName     =   $sessTo->session_name;
        $class          =   Clas::findOrFail($request->clas,['name']);
        $className      =   $class->name;
        $section        =   Section::findOrFail($request->section,['name']);
        $sectionName    =   $section->name;

        $students   =   DB::table('admitted_students as ads')
                        ->join('academic_student_sessions as ass','ads.id','=','ass.student_id')
                        ->where([
                            ['ass.session_id','=',$request->sessFrom],
                            ['ass.section_id','=',$request->section],
                            ['ads.status','=','active'],
                            ['ads.deleted_at','=',null],
                            ['ass.retain','=',null],
                            ['ass.status','=','active'],
                            ['ass.deleted_at','=',null],
                        ])
                        ->select('ads.id as sId','ads.roll_no')
                        ->get();
        foreach ($students as $stdKey=>$singleStudent) {
            $student = MyHelper::singleUserDetail($singleStudent->sId, 'student');
            $students[$stdKey]->details = $student;
        }

//        dd($students);


        $allCourses  =   MyHelper::academic('courses',$request->sessTo);
        $allClasses  =   MyHelper::academic('classes',$request->sessTo);
        return view('academic.copytoprevsession',[
            'students'      =>  $students,
            'check'         =>  1,
            'sessFromName'  =>  $sessFromName,
            'sessFromId'    =>  $sessFrom->id,
            'sessToName'    =>  $sessToName,
            'sessToId'      =>  $sessTo->id,
            'className'     =>  $className,
            'sectionName'   =>  $sectionName,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
        ]);
    }

    public function promotion(){
        $allSessions        =   AcademicSession::where('status','active')->orderBy('start_date','ASC')->get(['id','session_name','start_date','end_date']);
        /*$allCourses         =   AcademicCourse::where([
            ['status','active']
        ])->orderBy('name', 'asc')->get();
        $allClasses         =   Clas::orderBy('name','asc')->get();*/
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);
      /*  return view('academic.promotion',[
            'check' =>  0,
            'allSessions'   =>  $allSessions,
            'allCourses'            =>   $allCourses,
            'allClasses'            =>   $allClasses,
        ]); */
        return view('academic.promotion_new',[
            'check' =>  0,
            'allSessions'   =>  $allSessions,
            'allCourses'            =>   $allCourses,
            'allClasses'            =>   $allClasses,
        ]);
    }

    public function copyToPrevSession(){
        $allSessions        =   AcademicSession::where('status','active')->orderBy('start_date','ASC')->get(['id','session_name','start_date','end_date']);
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);
        return view('academic.copytoprevsession',[
            'check' =>  0,
            'allSessions'   =>  $allSessions,
            'allCourses'            =>   $allCourses,
            'allClasses'            =>   $allClasses,
        ]);
    }

    public function promoteStudent($sess_id){
//        dd($sess_id);
        return view('students.student-promotion',[
            'view'  =>  0,
            'promoted'  =>  true,
            'unique_id' =>  null,
            'sess_id'   =>  $sess_id
        ]);
    }

    public function postPromoteStudent(Request $request){
      //  dd($request->all());
        DB::beginTransaction();
        try {
            $login = Login::where('unique_id', $request->unique_id)->first();
            $studKey = null;
            if ($login->user_type == "student") {
                $studKey = $login->user_id;
//                dd($login);
            } else {
                return redirect()->back()->with('error', 'Invalid UniqueId');
            }

            $student = AdmittedStudent::findOrFail($studKey, ['id', 'section_id']);
//            dd($student);
            $check = AcademicStudentSession::where([
                ['session_id', $this->currentSessionId],
                ['section_id', $student->section_id],
                ['student_id', $studKey],
            ])->first();
//            dd($this->currentSessionId,$student->section_id,$studKey,$check);
            if ($check) {
                $std = MyHelper::singleUserDetail($studKey, 'student');
                //   dd($std['roll_number']);
                if ($std['roll_number'] <> null) {
                    $check->roll_no = $std['roll_number'];
                    $check->update();
                }
                $check->retain  =   0;
                $check->update();

                //save new session
                //check if already saved

                $checkNewSession = AcademicStudentSession::where([
                    ['session_id', $request->session_id],
                    ['student_id', $studKey],
                ])->first();
               // dd($checkNewSession);
                if (!$checkNewSession) {
                    $studNewSession = new AcademicStudentSession;
                    $studNewSession->session_id = (int)$request->session_id;
                    $newSection = (int)$request->section;
                    $studNewSession->section_id = $request->section;
                    $studNewSession->student_id = $studKey;
                    $studNewSession->admission_type = "renewal";
                    if ($std['roll_number'] <> null) {
                        $studNewSession->roll_no = $std['roll_number'];
                    }
                    $studNewSession->save();

                    //update admitted_student table
                    $student->section_id = $newSection;
                    $student->session_id = $studNewSession->id;
                    $student->update();

                    //elective/MIL subjects start
                    // dd($request->subjects);
                    if($request->subjects <> null){
                        foreach ($request->subjects as $key=>$cat){
//                dd($request->clas,$key);
                            $sessCls    =   SessionClass::where([
                                'acc_session_id'    =>  $request->session_id,
                                'class_id'          =>  $request->clas
                            ])->first(['id']);
                            $sess_cls_cat   =   SessionClassCategory::where([
                                'sess_cls_id'   =>  $sessCls->id,
                                'cat_id'    =>  $key
                            ])->first();
                            $category    =   \App\models\AcademicSession\Category::findOrFail($sess_cls_cat->cat_id);
//                dd($category->name,count($cat)>=$sess_cls_cat->min_sub && count($cat)<=$sess_cls_cat->max_sub);
                            if(count($cat)>=$sess_cls_cat->min_sub && count($cat)<=$sess_cls_cat->max_sub){
                                foreach ($cat as $sub) {
                                    if (!$checkElective  =   ElectiveSubjectsAllocation::where([
                                        'acc_session_id'    =>  $request->session_id,
                                        'student_id'        =>  $studKey,
                                        'subject_id'        =>  $sub,
                                        'section_id'        =>  $newSection
                                    ])->exists()){
                                        $electiveSubjectsAllocation = new ElectiveSubjectsAllocation;
                                        $electiveSubjectsAllocation->acc_session_id = $request->session_id;
                                        $electiveSubjectsAllocation->student_id = $studKey;
                                        $electiveSubjectsAllocation->subject_id = $sub;
                                        $electiveSubjectsAllocation->section_id = $newSection;
                                        $electiveSubjectsAllocation->save();

                                        //elective subject invoices start
                                        $linkSub = AcademicLinkSubjectClass::where([
                                            'acc_session_id' => $request->session_id,
                                            "class_id" => $request->clas,
                                            'subject_id' => $sub
                                        ])->first(['id']);
                                        $myElectiveFees   =   DB::table('finance_fees as ff')
                                            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                                            ->where([
                                                'ff.status'         =>  'active',
                                                'ff.acc_session_id' =>  $request->session_id,
                                                'ff.deleted_at'     =>  null,
                                                'ffp.deleted_at'    =>  null,
                                                'ffp.payer_type'    =>  'subject',
                                                'ffp.payer_id'      =>  $linkSub->id,
                                            ])
                                            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                                            ->get();
//                            dd($linkSub,$myElectiveFees);
                                        foreach ($myElectiveFees as $sinFee){
                                            //dd($sinFee);
                                            if (!FinanceInvoice::where([
                                                'fees_id'   =>  $sinFee->id,
                                                'type'      =>  "student",
                                                'type_id'   =>  $studKey,
                                            ])->exists()) {
                                                // new invoice
                                                $grand_total    =   0;
                                                $grand_discount    =   0;
                                                $grand_tax    =   0;
                                                $dy_invoice_id =   MyHelper::invoiceIdForAll();
                                                //dd($dy_invoice_id);
                                                $newInvoice = new FinanceInvoice;
                                                $newInvoice->fees_id        =   $sinFee->id;
                                                $newInvoice->fees_name        =   $sinFee->fees_name;
                                                $newInvoice->invoice_id     =   $dy_invoice_id;
                                                $newInvoice->type           =   "student";
                                                $newInvoice->type_id        =   $studKey;
                                                $newInvoice->invoice_date   =   $sinFee->invoice_date;
                                                $newInvoice->due_date       =   $sinFee->due_date;
                                                $newInvoice->discount_label =   $sinFee->discount_label;
                                                $newInvoice->discount_qty   =   $sinFee->discount_qty;
                                                $newInvoice->discount_type  =   $sinFee->discount_type;
                                                $newInvoice->save();
                                                //$invoiceGeneratedCount++;

                                                // invoice item start
                                                $feesItems  =   FinanceFeeItem::where([
                                                    'fees_id'   =>  $sinFee->id
                                                ])->get();
                                                foreach ($feesItems as $key => $single_item) {
                                                    //item_id student_id
                                                    $dis_applied    =   DB::table('finance_fees_discounts as fees')
                                                        ->join('finance_fees_items_discounts as dis','fees.id','=','dis.discount_id')
                                                        ->join('finance_fees_student_discounts as ffsd','dis.discount_id','=','ffsd.discount_id')
                                                        ->where([
                                                            'dis.item_id'   =>  $single_item->id,
                                                            'ffsd.student_id'   =>  $studKey,
                                                            'ffsd.deleted_at'   =>  null,
                                                            'dis.deleted_at'   =>  null,
                                                            'fees.deleted_at'   =>  null
                                                        ])->get();
                                                    $tot_amount =   $single_item->rate *$single_item->qty;
                                                    $grand_total    =   $grand_total    +   $tot_amount;
                                                    $tot_amount_static  =   $tot_amount;
                                                    if (count($dis_applied)>0){
                                                        $newItem = new FinanceInvoiceItem;
                                                        $newItem->invoice_id        =   $newInvoice->id;
                                                        $newItem->item_name         =   $single_item->item_name;
                                                        $newItem->item_description  =   $single_item->item_description;
                                                        $newItem->rate              =   $single_item->rate;
                                                        $newItem->qty               =   $single_item->qty;
                                                        $newItem->original_tot      =   $single_item->qty   *   $single_item->rate;
                                                        $newItem->fees_item_id      =   $single_item->id;
                                                        $newItem->save();

                                                        foreach ($dis_applied as $stdDis){
//                                dd($stdDis,$tot_amount);
                                                            if (!FinanceInvoiceStudentItemDiscount::where([
                                                                'item_id'        => $newItem->id,
                                                                'discount_id'    => $stdDis->discount_id
                                                            ])->exists()) {
                                                                $sinDis =   0;
                                                                if ($stdDis->type=="percentage"){
                                                                    $sinDis =   ($stdDis->percentage/100)*$tot_amount;
                                                                }
                                                                else if ($stdDis->type=="amount"){
                                                                    $sinDis =   $stdDis->percentage;
                                                                }
                                                                else{
                                                                    dd('other');
                                                                }
                                                                $grand_discount  =  $sinDis;
//                                    dd($stdDis,$tot_amount);
                                                                $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                                                                $saveDisStudent->item_id        = $newItem->id;
                                                                $saveDisStudent->discount_id    = $stdDis->discount_id;
                                                                $saveDisStudent->percentage     = $stdDis->percentage;
                                                                $saveDisStudent->type           = $stdDis->type;
                                                                $saveDisStudent->save();
                                                                $tot_amount =   $tot_amount -   $sinDis;
                                                            }
//                                dd($stdDis,$tot_amount,1);

                                                        }
                                                        if ($tot_amount!==$tot_amount_static) {
                                                            $getInvoiceItem = FinanceInvoiceItem::findOrFail($newItem->id);
                                                            $getInvoiceItem->rate = $tot_amount;
                                                            $getInvoiceItem->qty = 1;
                                                            $getInvoiceItem->update();
                                                        }
                                                    }
                                                    else{
                                                        $newItem = new FinanceInvoiceItem;
                                                        $newItem->invoice_id        =   $newInvoice->id;
                                                        $newItem->item_name         =   $single_item->item_name;
                                                        $newItem->item_description  =   $single_item->item_description;
                                                        $newItem->rate              =   $single_item->rate;
                                                        $newItem->qty               =   $single_item->qty;
                                                        $newItem->original_tot      =   $single_item->qty   *   $single_item->rate;
                                                        $newItem->fees_item_id      =   $single_item->id;
                                                        $newItem->save();
                                                    }

                                                }
                                                // invoice item end

                                                //invoice tax start
                                                $feesTax  =   FinanceFeeTax::where([
                                                    'fees_id'   =>  $sinFee->id
                                                ])->get();
                                                $tax_tot_per    =   0;
                                                foreach ($feesTax as $key => $single_tax) {
                                                    $newTax = new FinanceInvoiceItemTax;
                                                    $newTax->invoice_id     =   $newInvoice->id;
                                                    $newTax->tax_name       =   $single_tax->tax_name;
                                                    $newTax->tax_rate       =   $single_tax->tax_rate;
                                                    $newTax->save();
                                                    $tax_tot_per    =   $tax_tot_per    +   $single_tax->tax_rate;
                                                }
                                                $grand_tax  =   (($tax_tot_per/100)*($grand_total-$grand_discount));
                                                //invoice tax end
                                                //$inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                                $after_discount =   $grand_total    -   $grand_discount;
                                                if ($newInvoice->discount_qty<>null){
                                                    if ($newInvoice->discount_type=="percentage"){
                                                        $after_discount =   $after_discount -   (($newInvoice->discount_qty/100)*($after_discount));
                                                    }else{
                                                        $after_discount =   $after_discount -   $newInvoice->discount_qty;
                                                    }
                                                }
                                                $update_inv  =   FinanceInvoice::findOrFail($newInvoice->id);
                                                $update_inv->tot_amount      =   $after_discount;
                                                $update_inv->tot_paid_amount =   0;
                                                $update_inv->grand_total     =   $grand_total;
                                                $update_inv->grand_discount  =   $grand_discount;
                                                $update_inv->grand_tax       =   $grand_tax;
                                                $update_inv->update();
                                            } else {
                                                // invoice already generated
                                            }
                                        }
                                        //elective subject invoices end

                                    }
                                }

                            }
                            else {
                                redirect()->back()->with('error',"Please select atleast $sess_cls_cat->min_sub and atmost $sess_cls_cat->max_sub subject(s) for $category->name");
                            }
                        }
                    }

                    //elective/MIL subjects end

                    //fees start
                    // for class
                    $section = Section::findOrFail($newSection, ['classid']);
                    $myClassFees = DB::table('finance_fees_types as fft')
                        ->join('finance_fees as ff','ff.fees_type','fft.id')
                        ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                        ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                        ->where([
                            'ff.status' => 'active',
                            'ff.acc_session_id' => (int)$request->session_id,
                            'ff.deleted_at' => null,
                            'ffp.deleted_at' => null,
                            'ffp.payer_type' => 'class',
                            'ffp.payer_id' => $section->classid,
                        ])
                        ->where('admission_type', '=', null)
//                        ->orWhere('admission_type','=',"renewal")
                        ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type')
                        ->get();
                    $myClassFees1 = DB::table('finance_fees_types as fft')
                        ->join('finance_fees as ff','ff.fees_type','fft.id')
                        ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                        ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                        ->where([
                            'ff.status' => 'active',
                            'ff.acc_session_id' => (int)$request->session_id,
                            'ff.deleted_at' => null,
                            'ffp.deleted_at' => null,
                            'ffp.payer_type' => 'class',
                            'ffp.payer_id' => $section->classid,
                        ])
//                        ->where('admission_type','=',null)
                        ->where('admission_type', '=', "renewal")
                        ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type')
                        ->get();
                    $myClassFeesResult = $myClassFees->merge($myClassFees1);
                    //dd($myClassFees);
                    foreach ($myClassFeesResult as $sinFee) {
                        //dd($sinFee);
                        if (!FinanceInvoice::where([
                            'fees_id' => $sinFee->id,
                            'type' => "student",
                            'type_id' => $studKey,
                        ])->exists()) {
                            // new invoice
                            $dy_invoice_id = MyHelper::invoiceIdForAll();
                            //dd($dy_invoice_id);
                            $newInvoice = new FinanceInvoice;
                            $newInvoice->fees_id = $sinFee->id;
                            $newInvoice->invoice_id = $dy_invoice_id;
                            $newInvoice->type = "student";
                            $newInvoice->type_id = $studKey;
                            $newInvoice->invoice_date = $sinFee->invoice_date;
                            $newInvoice->due_date = $sinFee->due_date;
                            $newInvoice->discount_label = $sinFee->discount_label;
                            $newInvoice->discount_qty = $sinFee->discount_qty;
                            $newInvoice->discount_type = $sinFee->discount_type;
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
                                $newItem->rate = $single_item->rate;
                                $newItem->qty = $single_item->qty;
                                $newItem->original_tot = $single_item->rate * $single_item->qty;
                                $newItem->fees_item_id = $single_item->id;
                                $newItem->save();
                            }
                            // invoice item end

                            //invoice tax start
                            $feesTax = FinanceFeeTax::where([
                                'fees_id' => $sinFee->id
                            ])->get();
                            foreach ($feesTax as $key => $single_tax) {
                                $newTax = new FinanceInvoiceItemTax;
                                $newTax->invoice_id = $newInvoice->id;
                                $newTax->tax_name = $single_tax->tax_name;
                                $newTax->tax_rate = $single_tax->tax_rate;
                                $newTax->save();
                            }
                            //invoice tax end
                            $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                            $update_inv = FinanceInvoice::findOrFail($newInvoice->id);
                            $update_inv->tot_amount = $inv_tot;
                            $update_inv->update();
                        } else {
                            // invoice already generated
                        }
                    }
                    //fees end
                } else {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Student already promoted');
                }
            }
            else {
                DB::rollBack();
                return redirect()->back()->with('error', 'Student dont belong to current session');
            }
            DB::commit();
          /*  return view('students.student-promotion', [
                'view' => 0,
                'promoted' => true,
                'unique_id' => null,
                'sess_id' => $request->session_id
            ]);*/
            return Redirect()->back()->with([
                'success4' => "Student promoted successfully",
                'view' => 0,
                'promoted' => true,
                'unique_id' => $request->unique_id,
                'std_id' => $student->id,
                'sess_id' => $request->session_id
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            dd($e->getLine()." ".$e->getMessage());
        }
    }

    public function retrieveUserPromotion(Request $request){
//        dd($request->all());

        if ($request->unique_id==null){
            return redirect()->back()->with('error','Unique Id cant be null');
        }

        $sess_id    =   $request->sess_id;
        $unique_id  =   $request->unique_id;
        $user_login =   Login::where('unique_id',$unique_id)->first(['user_type','user_id','id']);
        if (!$user_login){
            return redirect()->back()->with('error','Invalid Unique Id');
        }
        $user_type  =   $user_login->user_type;
        $user_type_id  =   $user_login->user_id;
        $current_session    =   AcademicSession::findOrFail($this->currentSessionId);
        $prev_session_ids   =   AcademicSession::where('end_date','<',$current_session->start_date)->pluck('id');
        $sessionRange   =   SessionRange::where([
            'acc_sess_id'   =>  $this->currentSessionId
        ])->get(['*']);

        $parent_login_id    =   null;
        $userDetails    =   [];
        if ($user_type=="student") {
//            dd('aa');
            /*dd(AcademicStudentSession::where([
                'session_id'=>$this->currentSessionId,
                'student_id'=>$user_type_id
            ])->exists());*/
//            dd($request->all(),$this->currentSessionId);
            if (AcademicStudentSession::where([
                'session_id'=>$this->currentSessionId,
                'student_id'=>$user_type_id
            ])->exists()) {
                //dd('bb');
                //$singleDetail = AdmittedStudent::findOrFail($user_type_id);
                //$studentAcademic = (object)MyHelper::studentAcademic($user_type_id, $singleDetail->section_id);
                $userDetails = (object)MyHelper::singleUserDetail($user_type_id, "student");
//                dd($userDetails);
                $par_login_id    =   Login::where([
                    'user_type' =>  "parent",
                    'user_id'  =>  $userDetails->parents['id']
                ])->first();
                if($par_login_id){
                    $parent_login_id   =    $par_login_id->id;
                }

                //hostel start
                //hostel hostel room room type
                $studentHostelHistory = DB::table('hostel_room_allocations as hra')
                    ->join('hostel_rooms as hr', 'hr.id', 'hra.hostel_room_id')
                    ->join('hostel_floors as hf', 'hf.id', 'hr.hostel_floor_id')
                    ->join('hostels as h', 'h.id', 'hf.hostel_id')
                    ->join('room_types as rt', 'rt.id', 'hr.room_type_id')
                    ->where('hra.student_id', $user_type_id)
                    ->select('hra.id as hraID', 'hr.id as hrID', 'h.hostel_name as hname', 'hr.room_number as hrn', 'rt.room_type as roomtype', 'hra.assigned_on as joinedOn', 'hra.vacated_on as vacatedOn')
                    ->get();
                $studentRollSectionSubject = DB::table('admitted_students as ads')
                    ->join('sections as s', 'ads.section_id', 's.id')
                    ->join('classes as c', 'c.id', 's.classid')
                    ->where([
                        'ads.id' => $user_type_id,
                    ])
                    ->select('ads.id', 'ads.roll_no', 's.name as sectionName', 'c.name as className')
                    ->first();
                $returnValue = 0;
                $roomIDandPrice = [];
                $paidHostelFees = [];
                if ($studentHostelHistory->isNotEmpty()) {
                    $paidHostelFees = DB::Select('SELECT student_id,hostel_room_allocation_id, SUM(amount) AS amount FROM hostel_room_payments WHERE student_id=:sID GROUP BY hostel_room_allocation_id', ['sID' => $user_type_id,]);
                    //dd($paidHostelFees);
                    $roomIDandPrice = null;
                    foreach ($studentHostelHistory as $studentSingleHostelHistory) {
                        //dd($studentSingleHostelHistory->joinedOn);
                        $returnValues = (new HostelController())->hostelPriceCalculate($studentHostelHistory, $user_type_id, $userDetails->first_name, $userDetails->last_name, $studentRollSectionSubject, $studentSingleHostelHistory->joinedOn);
                        $roomIDandPrice[$studentSingleHostelHistory->hrID] = $returnValues->monthPrice;
                        $returnValue = $returnValues->monthPrice;
                    }
                } else {
                }
                //end hostel

                //start transport
                $busFees = DB::table('admitted_students as as')
                    ->join('vehicle_route_stoppages as vrs', 'vrs.id', '=', 'as.stoppage_id')
                    ->where('as.id', $user_type_id)
                    ->select('*')
                    ->first();
                //dd($busFees);
                $busFeesPaid = [];
                if ($busFees <> null) {
                    $busFeesPaid = PaymentBusFare::where('student_id', $user_type_id)->get();
                }
                //end transport

                //start multi payment

                $myMultiPayment = Multipayment::where([
                    'depositor_id' => $user_login->id,
                    'status' => "paid",
                ])->orderBy('created_at', 'DESC')->get(['id', 'created_at', 'transaction_id']);


                foreach ($myMultiPayment as $key => $SinMulti) {

                    $invoice_ids = MultipaymentInvoice::where('multipayment_id', $SinMulti->id)->get(['invoice_id']);
                    $tot = 0;
                    $paid = 0;
                    $fee_detail = [];
                    $first_payment_date = "";
                    $fee_session    =   [];

                    foreach ($invoice_ids as $key1 => $singleInvoice) {
                        $fees = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                            ->where([
                                'finance_fees.acc_session_id' => $this->currentSessionId,
                                'fi.id' => $singleInvoice->invoice_id,
                            ])->first();
                        if($fees <> null){
                            if ($key1 == 0) {
                                $first_payment_date = FinanceInvoicePayment::where([
                                    'invoice_id' => $singleInvoice->invoice_id
                                ])->first();
                                if ($first_payment_date) {
                                    $first_payment_date = Carbon::parse($first_payment_date->payment_date)->format('d-m-Y H:i:s');
                                }
                            }
                            $inv = FinanceInvoice::findOrFail($singleInvoice->invoice_id);
                            $tot += MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->invoice_id));
                            $paid += MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->invoice_id));
                            $fee_detail[] = MyHelper::getFeesName($inv->fees_id);
                            $fee_session[] = AcademicSession::join('finance_fees as ff','academic_sessions.id','=','ff.acc_session_id')
                                ->where(['ff.id' => $inv->fees_id])->pluck('academic_sessions.session_name');
                        }
                        else{
                            unset($myMultiPayment[$key]);
                        }
                    }

                    if(!empty($myMultiPayment[$key])){
                        $myMultiPayment[$key]->total = $tot;
                        $myMultiPayment[$key]->paid = $paid;
                        $myMultiPayment[$key]->fees_detail = $fee_detail;
                        $myMultiPayment[$key]->payment_date = $first_payment_date;
                        $myMultiPayment[$key]->fee_session = $fee_session;
                    }

                }
//dd($myMultiPayment);
                //end multi payment

                //
                $total_invoice_amt  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $this->currentSessionId
                    ])
                    ->sum('tot_amount');
                $total_invoice_amt_paid  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $this->currentSessionId
                    ])
                    ->sum('tot_paid_amount');
                $total_invoice_amt_due_till_today  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $this->currentSessionId,
                        'fi.tot_paid_amount'    =>  0
                    ])
                    ->whereDate('fi.invoice_date','<',Carbon::now())
                    ->sum('tot_amount');
                $total_invoice_amt_unpaid_prev_session  =   0;
                $current_session_start_date =   AcademicSession::findOrFail($this->currentSessionId,['start_date']);
                if ($current_session_start_date){
//                    dd($current_session_start_date);
                    $pre_session_date   =   Carbon::parse($current_session_start_date->start_date)->subDays(40);
//                    dd($pre_session_date);
                    $prev_academic_session  =   AcademicSession::whereDate('start_date','<=',$pre_session_date)
                        ->whereDate('end_date','>=',$pre_session_date)
                        ->first();
//                    dd($prev_academic_session);
                    if ($prev_academic_session){
//                        dd($prev_academic_session->id);
                        $total_invoice_amt_unpaid_prev_session  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                            ->where([
                                'fi.type'  =>  $user_type,
                                'fi.type_id'   =>  $user_type_id,
//                                'finance_fees.acc_session_id'   =>  $prev_academic_session->id,
                                'fi.tot_paid_amount'    =>  0,
                                'finance_fees.deleted_at' => null,
                                'fi.deleted_at' => null,
                            ])
                            ->whereIn('finance_fees.acc_session_id',$prev_session_ids)
//                            ->get();
                            ->sum('tot_amount');
//                        dd($total_invoice_amt_unpaid_prev_session);
                    }
                    $discounts  =   FinanceFeesDiscount::join('finance_fees_student_discounts as ffsd','finance_fees_discounts.id','=','ffsd.discount_id')
                        ->where([
                            'student_id'    =>  $user_type_id
                        ])
                        ->get(['name','short_code']);
//                    dd($discounts);
                }


            }
            else{
//                dd('zzaa');
                return redirect()->back()->with('error','Student does not belong to this academic session');
            }
        }
        else{
            return redirect()->back()->with('error','Invoice is only for students');
        }

        $current_data   =   Carbon::now()->format('Y-m-d');

        $allClasses     =   MyHelper::academic('classes',$sess_id);
        $allCourses  =   MyHelper::academic('courses',$sess_id);

        return view('students.student-promotion',[
            'view'  =>  1,
            'unique_id'                 =>  $unique_id,
            'userDetails'               =>  $userDetails,
            'studentId'                  =>   $user_type_id,
            'sid'                        =>   $user_type_id,
            'current_data'               =>   $current_data,
            'parent_login_id'       =>  $parent_login_id,
            'sess_id'            => $sess_id,
            'allCourses'            => $allCourses,
            'allClasses'            =>  $allClasses
        ]);
    }

    public function promoteStudentPrev($sess_id){
//        dd($sess_id);
        $allSession = AcademicSession::where('status','active')->orderBy('start_date','DESC')->get(['id','session_name']);

        return view('students.student-promotion-prev',[
            'view'  =>  0,
            'promoted'  =>  true,
            'unique_id' =>  null,
            'allSession' =>  $allSession,
            'currentSess_id'             => $this->currentSessionId,
            'sess_id'   =>  $sess_id
        ]);
    }

    public function postPromoteStudentPrev(Request $request){
       //    dd($request->all());
        DB::beginTransaction();
        try {
            $login = Login::where('unique_id', $request->unique_id)->first();
            $studKey = null;
            if ($login->user_type == "student") {
                $studKey = $login->user_id;
//                dd($login);
            } else {
                return redirect()->back()->with('error', 'Invalid UniqueId');
            }

            $student = AdmittedStudent::findOrFail($studKey, ['id', 'section_id']);
//            dd($student);
            $check = AcademicStudentSession::where([
                ['session_id', $request->sess_id],
                ['section_id', $student->section_id],
                ['student_id', $studKey],
            ])->first();
//            dd($this->currentSessionId,$student->section_id,$studKey,$check);
            if ($check) {
                $std = MyHelper::singleUserDetail($studKey, 'student');
                 //  dd($std['roll_number']);
                if ($std['roll_number'] <> null) {
                    $check->roll_no = $std['roll_number'];
                    $check->update();
                }
                $check->retain  =   0;
                $check->update();

                //save new session
                //check if already saved

                $checkNewSession = AcademicStudentSession::where([
                    ['session_id', $this->currentSessionId],
                    ['student_id', $studKey],
                ])->first();
                // dd($checkNewSession);
                if (!$checkNewSession) {
                    $studNewSession = new AcademicStudentSession;
                    $studNewSession->session_id = (int)$this->currentSessionId;
                    $newSection = (int)$request->section;
                    $studNewSession->section_id = $request->section;
                    $studNewSession->student_id = $studKey;
                    $studNewSession->admission_type = "renewal";
                    if ($std['roll_number'] <> null) {
                        $studNewSession->roll_no = $std['roll_number'];
                    }
                    $studNewSession->save();

                    //update admitted_student table
                    $student->section_id = $newSection;
                    $student->session_id = $studNewSession->id;
                    $student->update();

                    //elective/MIL subjects start
                    // dd($request->subjects);
                    if($request->subjects <> null){
                        foreach ($request->subjects as $key=>$cat){
//                dd($request->clas,$key);
                            $sessCls    =   SessionClass::where([
                                'acc_session_id'    =>  $this->currentSessionId,
                                'class_id'          =>  $request->clas
                            ])->first(['id']);
                            $sess_cls_cat   =   SessionClassCategory::where([
                                'sess_cls_id'   =>  $sessCls->id,
                                'cat_id'    =>  $key
                            ])->first();
                            $category    =   \App\models\AcademicSession\Category::findOrFail($sess_cls_cat->cat_id);
//                dd($category->name,count($cat)>=$sess_cls_cat->min_sub && count($cat)<=$sess_cls_cat->max_sub);
                            if(count($cat)>=$sess_cls_cat->min_sub && count($cat)<=$sess_cls_cat->max_sub){
                                foreach ($cat as $sub) {
                                    if (!$checkElective  =   ElectiveSubjectsAllocation::where([
                                        'acc_session_id'    =>  $this->currentSessionId,
                                        'student_id'        =>  $studKey,
                                        'subject_id'        =>  $sub,
                                        'section_id'        =>  $newSection
                                    ])->exists()){
                                        $electiveSubjectsAllocation = new ElectiveSubjectsAllocation;
                                        $electiveSubjectsAllocation->acc_session_id = $this->currentSessionId;
                                        $electiveSubjectsAllocation->student_id = $studKey;
                                        $electiveSubjectsAllocation->subject_id = $sub;
                                        $electiveSubjectsAllocation->section_id = $newSection;
                                        $electiveSubjectsAllocation->save();

                                        //elective subject invoices start
                                        $linkSub = AcademicLinkSubjectClass::where([
                                            'acc_session_id' => $this->currentSessionId,
                                            "class_id" => $request->clas,
                                            'subject_id' => $sub
                                        ])->first(['id']);
                                        $myElectiveFees   =   DB::table('finance_fees as ff')
                                            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                                            ->where([
                                                'ff.status'         =>  'active',
                                                'ff.acc_session_id' =>  $this->currentSessionId,
                                                'ff.deleted_at'     =>  null,
                                                'ffp.deleted_at'    =>  null,
                                                'ffp.payer_type'    =>  'subject',
                                                'ffp.payer_id'      =>  $linkSub->id,
                                            ])
                                            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                                            ->get();
//                            dd($linkSub,$myElectiveFees);
                                        foreach ($myElectiveFees as $sinFee){
                                            //dd($sinFee);
                                            if (!FinanceInvoice::where([
                                                'fees_id'   =>  $sinFee->id,
                                                'type'      =>  "student",
                                                'type_id'   =>  $studKey,
                                            ])->exists()) {
                                                // new invoice
                                                $grand_total    =   0;
                                                $grand_discount    =   0;
                                                $grand_tax    =   0;
                                                $dy_invoice_id =   MyHelper::invoiceIdForAll();
                                                //dd($dy_invoice_id);
                                                $newInvoice = new FinanceInvoice;
                                                $newInvoice->fees_id        =   $sinFee->id;
                                                $newInvoice->fees_name        =   $sinFee->fees_name;
                                                $newInvoice->invoice_id     =   $dy_invoice_id;
                                                $newInvoice->type           =   "student";
                                                $newInvoice->type_id        =   $studKey;
                                                $newInvoice->invoice_date   =   $sinFee->invoice_date;
                                                $newInvoice->due_date       =   $sinFee->due_date;
                                                $newInvoice->discount_label =   $sinFee->discount_label;
                                                $newInvoice->discount_qty   =   $sinFee->discount_qty;
                                                $newInvoice->discount_type  =   $sinFee->discount_type;
                                                $newInvoice->save();
                                                //$invoiceGeneratedCount++;

                                                // invoice item start
                                                $feesItems  =   FinanceFeeItem::where([
                                                    'fees_id'   =>  $sinFee->id
                                                ])->get();
                                                foreach ($feesItems as $key => $single_item) {
                                                    //item_id student_id
                                                    $dis_applied    =   DB::table('finance_fees_discounts as fees')
                                                        ->join('finance_fees_items_discounts as dis','fees.id','=','dis.discount_id')
                                                        ->join('finance_fees_student_discounts as ffsd','dis.discount_id','=','ffsd.discount_id')
                                                        ->where([
                                                            'dis.item_id'   =>  $single_item->id,
                                                            'ffsd.student_id'   =>  $studKey,
                                                            'ffsd.deleted_at'   =>  null,
                                                            'dis.deleted_at'   =>  null,
                                                            'fees.deleted_at'   =>  null
                                                        ])->get();
                                                    $tot_amount =   $single_item->rate *$single_item->qty;
                                                    $grand_total    =   $grand_total    +   $tot_amount;
                                                    $tot_amount_static  =   $tot_amount;
                                                    if (count($dis_applied)>0){
                                                        $newItem = new FinanceInvoiceItem;
                                                        $newItem->invoice_id        =   $newInvoice->id;
                                                        $newItem->item_name         =   $single_item->item_name;
                                                        $newItem->item_description  =   $single_item->item_description;
                                                        $newItem->rate              =   $single_item->rate;
                                                        $newItem->qty               =   $single_item->qty;
                                                        $newItem->original_tot      =   $single_item->qty   *   $single_item->rate;
                                                        $newItem->fees_item_id      =   $single_item->id;
                                                        $newItem->save();

                                                        foreach ($dis_applied as $stdDis){
//                                dd($stdDis,$tot_amount);
                                                            if (!FinanceInvoiceStudentItemDiscount::where([
                                                                'item_id'        => $newItem->id,
                                                                'discount_id'    => $stdDis->discount_id
                                                            ])->exists()) {
                                                                $sinDis =   0;
                                                                if ($stdDis->type=="percentage"){
                                                                    $sinDis =   ($stdDis->percentage/100)*$tot_amount;
                                                                }
                                                                else if ($stdDis->type=="amount"){
                                                                    $sinDis =   $stdDis->percentage;
                                                                }
                                                                else{
                                                                    dd('other');
                                                                }
                                                                $grand_discount  =  $sinDis;
//                                    dd($stdDis,$tot_amount);
                                                                $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                                                                $saveDisStudent->item_id        = $newItem->id;
                                                                $saveDisStudent->discount_id    = $stdDis->discount_id;
                                                                $saveDisStudent->percentage     = $stdDis->percentage;
                                                                $saveDisStudent->type           = $stdDis->type;
                                                                $saveDisStudent->save();
                                                                $tot_amount =   $tot_amount -   $sinDis;
                                                            }
//                                dd($stdDis,$tot_amount,1);

                                                        }
                                                        if ($tot_amount!==$tot_amount_static) {
                                                            $getInvoiceItem = FinanceInvoiceItem::findOrFail($newItem->id);
                                                            $getInvoiceItem->rate = $tot_amount;
                                                            $getInvoiceItem->qty = 1;
                                                            $getInvoiceItem->update();
                                                        }
                                                    }
                                                    else{
                                                        $newItem = new FinanceInvoiceItem;
                                                        $newItem->invoice_id        =   $newInvoice->id;
                                                        $newItem->item_name         =   $single_item->item_name;
                                                        $newItem->item_description  =   $single_item->item_description;
                                                        $newItem->rate              =   $single_item->rate;
                                                        $newItem->qty               =   $single_item->qty;
                                                        $newItem->original_tot      =   $single_item->qty   *   $single_item->rate;
                                                        $newItem->fees_item_id      =   $single_item->id;
                                                        $newItem->save();
                                                    }

                                                }
                                                // invoice item end

                                                //invoice tax start
                                                $feesTax  =   FinanceFeeTax::where([
                                                    'fees_id'   =>  $sinFee->id
                                                ])->get();
                                                $tax_tot_per    =   0;
                                                foreach ($feesTax as $key => $single_tax) {
                                                    $newTax = new FinanceInvoiceItemTax;
                                                    $newTax->invoice_id     =   $newInvoice->id;
                                                    $newTax->tax_name       =   $single_tax->tax_name;
                                                    $newTax->tax_rate       =   $single_tax->tax_rate;
                                                    $newTax->save();
                                                    $tax_tot_per    =   $tax_tot_per    +   $single_tax->tax_rate;
                                                }
                                                $grand_tax  =   (($tax_tot_per/100)*($grand_total-$grand_discount));
                                                //invoice tax end
                                                //$inv_tot    =   MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                                $after_discount =   $grand_total    -   $grand_discount;
                                                if ($newInvoice->discount_qty<>null){
                                                    if ($newInvoice->discount_type=="percentage"){
                                                        $after_discount =   $after_discount -   (($newInvoice->discount_qty/100)*($after_discount));
                                                    }else{
                                                        $after_discount =   $after_discount -   $newInvoice->discount_qty;
                                                    }
                                                }
                                                $update_inv  =   FinanceInvoice::findOrFail($newInvoice->id);
                                                $update_inv->tot_amount      =   $after_discount;
                                                $update_inv->tot_paid_amount =   0;
                                                $update_inv->grand_total     =   $grand_total;
                                                $update_inv->grand_discount  =   $grand_discount;
                                                $update_inv->grand_tax       =   $grand_tax;
                                                $update_inv->update();
                                            } else {
                                                // invoice already generated
                                            }
                                        }
                                        //elective subject invoices end

                                    }
                                }

                            }
                            else {
                                redirect()->back()->with('error',"Please select atleast $sess_cls_cat->min_sub and atmost $sess_cls_cat->max_sub subject(s) for $category->name");
                            }
                        }
                    }

                    //elective/MIL subjects end

                    //fees start
                    // for class
                    $section = Section::findOrFail($newSection, ['classid']);
                    $myClassFees = DB::table('finance_fees_types as fft')
                        ->join('finance_fees as ff','ff.fees_type','fft.id')
                        ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                        ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                        ->where([
                            'ff.status' => 'active',
                            'ff.acc_session_id' => (int)$this->currentSessionId,
                            'ff.deleted_at' => null,
                            'ffp.deleted_at' => null,
                            'ffp.payer_type' => 'class',
                            'ffp.payer_id' => $section->classid,
                        ])
                        ->where('admission_type', '=', null)
//                        ->orWhere('admission_type','=',"renewal")
                        ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type')
                        ->get();
                    $myClassFees1 = DB::table('finance_fees_types as fft')
                        ->join('finance_fees as ff','ff.fees_type','fft.id')
                        ->join('finance_fee_payers as ffp', 'ff.id', '=', 'ffp.fees_id')
                        ->whereNotIn('fft.fees_type',['Hostel','Transport'])
                        ->where([
                            'ff.status' => 'active',
                            'ff.acc_session_id' => (int)$this->currentSessionId,
                            'ff.deleted_at' => null,
                            'ffp.deleted_at' => null,
                            'ffp.payer_type' => 'class',
                            'ffp.payer_id' => $section->classid,
                        ])
//                        ->where('admission_type','=',null)
                        ->where('admission_type', '=', "renewal")
                        ->select('ff.id', 'ff.invoice_date', 'ff.due_date', 'ff.discount_label', 'ff.discount_qty', 'ff.discount_type', 'ff.fees_name', 'ff.admission_type')
                        ->get();
                    $myClassFeesResult = $myClassFees->merge($myClassFees1);
                    //dd($myClassFees);
                    foreach ($myClassFeesResult as $sinFee) {
                        //dd($sinFee);
                        if (!FinanceInvoice::where([
                            'fees_id' => $sinFee->id,
                            'type' => "student",
                            'type_id' => $studKey,
                        ])->exists()) {
                            // new invoice
                            $dy_invoice_id = MyHelper::invoiceIdForAll();
                            //dd($dy_invoice_id);
                            $newInvoice = new FinanceInvoice;
                            $newInvoice->fees_id = $sinFee->id;
                            $newInvoice->invoice_id = $dy_invoice_id;
                            $newInvoice->type = "student";
                            $newInvoice->type_id = $studKey;
                            $newInvoice->invoice_date = $sinFee->invoice_date;
                            $newInvoice->due_date = $sinFee->due_date;
                            $newInvoice->discount_label = $sinFee->discount_label;
                            $newInvoice->discount_qty = $sinFee->discount_qty;
                            $newInvoice->discount_type = $sinFee->discount_type;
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
                                $newItem->rate = $single_item->rate;
                                $newItem->qty = $single_item->qty;
                                $newItem->original_tot = $single_item->rate * $single_item->qty;
                                $newItem->fees_item_id = $single_item->id;
                                $newItem->save();
                            }
                            // invoice item end

                            //invoice tax start
                            $feesTax = FinanceFeeTax::where([
                                'fees_id' => $sinFee->id
                            ])->get();
                            foreach ($feesTax as $key => $single_tax) {
                                $newTax = new FinanceInvoiceItemTax;
                                $newTax->invoice_id = $newInvoice->id;
                                $newTax->tax_name = $single_tax->tax_name;
                                $newTax->tax_rate = $single_tax->tax_rate;
                                $newTax->save();
                            }
                            //invoice tax end
                            $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                            $update_inv = FinanceInvoice::findOrFail($newInvoice->id);
                            $update_inv->tot_amount = $inv_tot;
                            $update_inv->update();
                        } else {
                            // invoice already generated
                        }
                    }
                    //fees end
                } else {
                    return redirect()->back()->with('error', 'Student already promoted');
                }
            }
            else {
                return redirect()->back()->with('error', 'Student dont belong to current session');
            }
            DB::commit();
            /*  return view('students.student-promotion', [
                  'view' => 0,
                  'promoted' => true,
                  'unique_id' => null,
                  'sess_id' => $request->session_id
              ]);*/
            return Redirect()->back()->with([
                'success4' => "Student promoted successfully",
                'view' => 0,
                'promoted' => true,
                'unique_id' => $request->unique_id,
                'std_id' => $student->id,
                'sess_id' => $this->currentSessionId
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            dd($e->getLine()." ".$e->getMessage());
        }
    }

    public function retrieveUserPromotionPrev(Request $request){
     //   dd($request->all());

        if ($request->unique_id==null){
            return redirect()->back()->with('error','Unique Id cant be null');
        }

        $sess_id    =   $request->sess_id;
        $unique_id  =   $request->unique_id;
        $user_login =   Login::where(['unique_id' => $unique_id, 'status' => 'active'])->first(['user_type','user_id','id']);

        if (!$user_login){
            return redirect()->back()->with('error','Invalid Unique Id');
        }

        $StudentDetails = MyHelper::singleUserDetail($user_login->user_id,'student',$request->sess_id);

        $user_type  =   $user_login->user_type;
        $user_type_id  =   $user_login->user_id;
        $current_session    =   AcademicSession::findOrFail($this->currentSessionId);
        $prev_session_ids    =   AcademicSession::findOrFail($request->sess_id);
        //$prev_session_ids   =   AcademicSession::where('end_date','<',$current_session->start_date)->pluck('id');
        $sessionRange   =   SessionRange::where([
            'acc_sess_id'   =>  $this->currentSessionId
        ])->get(['*']);

        $parent_login_id    =   null;
        $userDetails    =   [];
        if ($user_type=="student") {
//            dd('aa');
            /*dd(AcademicStudentSession::where([
                'session_id'=>$this->currentSessionId,
                'student_id'=>$user_type_id
            ])->exists());*/
//            dd($request->all(),$this->currentSessionId);
            if (AcademicStudentSession::where([
                'session_id'=>$request->sess_id,
                'student_id'=>$user_type_id
            ])->exists()) {
                //dd('bb');
                //$singleDetail = AdmittedStudent::findOrFail($user_type_id);
                //$studentAcademic = (object)MyHelper::studentAcademic($user_type_id, $singleDetail->section_id);
                $userDetails = (object)MyHelper::singleUserDetail($user_type_id, "student");
//                dd($userDetails);
                $par_login_id    =   Login::where([
                    'user_type' =>  "parent",
                    'user_id'  =>  $StudentDetails['parents']['id']
                ])->first();
                if($par_login_id){
                    $parent_login_id   =    $par_login_id->id;
                }

                //hostel start
                //hostel hostel room room type
                $studentHostelHistory = DB::table('hostel_room_allocations as hra')
                    ->join('hostel_rooms as hr', 'hr.id', 'hra.hostel_room_id')
                    ->join('hostel_floors as hf', 'hf.id', 'hr.hostel_floor_id')
                    ->join('hostels as h', 'h.id', 'hf.hostel_id')
                    ->join('room_types as rt', 'rt.id', 'hr.room_type_id')
                    ->where('hra.student_id', $user_type_id)
                    ->select('hra.id as hraID', 'hr.id as hrID', 'h.hostel_name as hname', 'hr.room_number as hrn', 'rt.room_type as roomtype', 'hra.assigned_on as joinedOn', 'hra.vacated_on as vacatedOn')
                    ->get();
                $studentRollSectionSubject = DB::table('admitted_students as ads')
                    ->join('sections as s', 'ads.section_id', 's.id')
                    ->join('classes as c', 'c.id', 's.classid')
                    ->where([
                        'ads.id' => $user_type_id,
                    ])
                    ->select('ads.id', 'ads.roll_no', 's.name as sectionName', 'c.name as className')
                    ->first();
                $returnValue = 0;
                $roomIDandPrice = [];
                $paidHostelFees = [];
                if ($studentHostelHistory->isNotEmpty()) {
                    $paidHostelFees = DB::Select('SELECT student_id,hostel_room_allocation_id, SUM(amount) AS amount FROM hostel_room_payments WHERE student_id=:sID GROUP BY hostel_room_allocation_id', ['sID' => $user_type_id,]);
                    //dd($paidHostelFees);
                    $roomIDandPrice = null;
                    foreach ($studentHostelHistory as $studentSingleHostelHistory) {
                        //dd($studentSingleHostelHistory->joinedOn);
                        $returnValues = (new HostelController())->hostelPriceCalculate($studentHostelHistory, $user_type_id, $StudentDetails['first_name'], $StudentDetails['last_name'], $studentRollSectionSubject, $studentSingleHostelHistory->joinedOn);
                        $roomIDandPrice[$studentSingleHostelHistory->hrID] = $returnValues->monthPrice;
                        $returnValue = $returnValues->monthPrice;
                    }
                } else {
                }
                //end hostel

                //start transport
                $busFees = DB::table('admitted_students as as')
                    ->join('vehicle_route_stoppages as vrs', 'vrs.id', '=', 'as.stoppage_id')
                    ->where('as.id', $user_type_id)
                    ->select('*')
                    ->first();
                //dd($busFees);
                $busFeesPaid = [];
                if ($busFees <> null) {
                    $busFeesPaid = PaymentBusFare::where('student_id', $user_type_id)->get();
                }
                //end transport

                //start multi payment

                $myMultiPayment = Multipayment::where([
                    'depositor_id' => $user_login->id,
                    'status' => "paid",
                ])->orderBy('created_at', 'DESC')->get(['id', 'created_at', 'transaction_id']);


                foreach ($myMultiPayment as $key => $SinMulti) {

                    $invoice_ids = MultipaymentInvoice::where('multipayment_id', $SinMulti->id)->get(['invoice_id']);
                    $tot = 0;
                    $paid = 0;
                    $fee_detail = [];
                    $first_payment_date = "";
                    $fee_session    =   [];

                    foreach ($invoice_ids as $key1 => $singleInvoice) {
                        $fees = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                            ->where([
                                'finance_fees.acc_session_id' => $this->currentSessionId,
                                'fi.id' => $singleInvoice->invoice_id,
                            ])->first();
                        if($fees <> null){
                            if ($key1 == 0) {
                                $first_payment_date = FinanceInvoicePayment::where([
                                    'invoice_id' => $singleInvoice->invoice_id
                                ])->first();
                                if ($first_payment_date) {
                                    $first_payment_date = Carbon::parse($first_payment_date->payment_date)->format('d-m-Y H:i:s');
                                }
                            }
                            $inv = FinanceInvoice::findOrFail($singleInvoice->invoice_id);
                            $tot += MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->invoice_id));
                            $paid += MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->invoice_id));
                            $fee_detail[] = MyHelper::getFeesName($inv->fees_id);
                            $fee_session[] = AcademicSession::join('finance_fees as ff','academic_sessions.id','=','ff.acc_session_id')
                                ->where(['ff.id' => $inv->fees_id])->pluck('academic_sessions.session_name');
                        }
                        else{
                            unset($myMultiPayment[$key]);
                        }
                    }

                    if(!empty($myMultiPayment[$key])){
                        $myMultiPayment[$key]->total = $tot;
                        $myMultiPayment[$key]->paid = $paid;
                        $myMultiPayment[$key]->fees_detail = $fee_detail;
                        $myMultiPayment[$key]->payment_date = $first_payment_date;
                        $myMultiPayment[$key]->fee_session = $fee_session;
                    }

                }
//dd($myMultiPayment);
                //end multi payment

                //
                $total_invoice_amt  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $this->currentSessionId
                    ])
                    ->sum('tot_amount');
                $total_invoice_amt_paid  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $this->currentSessionId
                    ])
                    ->sum('tot_paid_amount');
                $total_invoice_amt_due_till_today  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $this->currentSessionId,
                        'fi.tot_paid_amount'    =>  0
                    ])
                    ->whereDate('fi.invoice_date','<',Carbon::now())
                    ->sum('tot_amount');
                $total_invoice_amt_unpaid_prev_session  =   0;
                $current_session_start_date =   AcademicSession::findOrFail($this->currentSessionId,['start_date']);
                if ($current_session_start_date){
//                    dd($current_session_start_date);
                    $pre_session_date   =   Carbon::parse($current_session_start_date->start_date)->subDays(40);
//                    dd($pre_session_date);
                    $prev_academic_session  =   AcademicSession::whereDate('start_date','<=',$pre_session_date)
                        ->whereDate('end_date','>=',$pre_session_date)
                        ->first();
//                    dd($prev_academic_session);
                    if ($prev_academic_session){
//                        dd($prev_academic_session->id);
                        $total_invoice_amt_unpaid_prev_session  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                            ->where([
                                'fi.type'  =>  $user_type,
                                'fi.type_id'   =>  $user_type_id,
//                                'finance_fees.acc_session_id'   =>  $prev_academic_session->id,
                                'fi.tot_paid_amount'    =>  0,
                                'finance_fees.deleted_at' => null,
                                'fi.deleted_at' => null,
                            ])
                            ->whereIn('finance_fees.acc_session_id',$prev_session_ids)
//                            ->get();
                            ->sum('tot_amount');
//                        dd($total_invoice_amt_unpaid_prev_session);
                    }
                    $discounts  =   FinanceFeesDiscount::join('finance_fees_student_discounts as ffsd','finance_fees_discounts.id','=','ffsd.discount_id')
                        ->where([
                            'student_id'    =>  $user_type_id
                        ])
                        ->get(['name','short_code']);
//                    dd($discounts);
                }


            }
            else{
//                dd('zzaa');
                return redirect()->back()->with('error','Student does not belong to this academic session');
            }
        }
        else{
            return redirect()->back()->with('error','Invoice is only for students');
        }

        $current_data   =   Carbon::now()->format('Y-m-d');

        $allClasses     =   MyHelper::academic('classes',$this->currentSessionId);
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);

        return view('students.student-promotion-prev',[
            'view'                       =>  1,
            'unique_id'                  =>  $unique_id,
            'StudentDetails'             =>  $StudentDetails,
            'studentId'                  =>   $user_type_id,
            'sid'                        =>   $user_type_id,
            'current_data'               =>   $current_data,
            'parent_login_id'            =>  $parent_login_id,
            'sess_id'                    => $sess_id,
            'currentSess_id'             => $this->currentSessionId,
            'allCourses'                 => $allCourses,
            'allClasses'                 =>  $allClasses
        ]);
    }


}

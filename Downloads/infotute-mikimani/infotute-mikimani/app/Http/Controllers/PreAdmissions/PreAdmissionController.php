<?php

namespace App\Http\Controllers\PreAdmissions;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Hostel\HostelController;
use App\Jobs\otpJob;
use App\Login;
use App\mobileVerificationOtp;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\Clas;
use App\models\DynamicField;
use App\models\DynamicGroup;
use App\models\FieldOption;
use App\models\FieldRule;
use App\models\FieldType;
use App\models\FieldValidation;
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
use App\models\Finance\Multipayment;
use App\models\Finance\MultipaymentInvoice;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\PreAdmissions\PreAdmissionForm;
use App\models\PreAdmissions\PreAdmissionFormAcademic;
use App\models\PreAdmissions\PreAdmissionFormAcademicPoint;
use App\models\PreAdmissions\PreAdmissionFormApplicable;
use App\models\PreAdmissions\PreAdmissionFormApplicableApplicant;
use App\models\PreAdmissions\PreAdmissionFormApplicantAcademic;
use App\models\PreAdmissions\PreAdmissionFormApplicantExtraActivity;
use App\models\PreAdmissions\PreAdmissionFormFees;
use App\models\PreAdmissions\PreAdmissionFormService;
use App\models\PreAdmissions\PreAdmissionFormServiceApplicant;
use App\models\PreAdmissions\PreAdmissionSubmission;
use App\models\PreAdmissions\PreAdmissionValueData;
use App\models\Department;
use App\models\RFID\MapRFIDUser;
use App\models\Section;
use App\models\Students\AdmissionNoDynamic;
use App\models\Students\AdmittedStudent;
use App\models\Students\StudentInsert;
use App\models\Transport\PaymentBusFare;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
Use Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;

class PreAdmissionController extends Controller{

    public function __construct(Request $request){
        /*if (Auth::user()==null){
            Session::flush('parent_mobile');
            Session::flush('parent_mobile_otp');
            Auth::logout();
            Session::remove('password_hash');
            return redirect()->route('login');
        }*/
        /*$currentSession =   AcademicSession::where([
            ['status','active']
        ])
            ->whereDate('start_date','<=',Carbon::now())
            ->whereDate('end_date','>=',Carbon::now())
            ->first();
        $this->currentSessionId   =   $currentSession->id;*/
//        dd(\Request::route()->getName());

//        $this->currentSessionId   =   MyHelper::currentSessionId();
            $this->middleware(function ($request, $next) {
                // fetch session and use it in entire class with constructor
                if (\Request::route()->getName()!=="display-public-instructions") {
                    $this->currentSessionId = Session::get('acc_session');
                }
                else{
                    $this->currentSessionId =   null;
                }
                if ($this->currentSessionId == null) {
                    $this->currentSessionId = MyHelper::currentSessionId();
                }
                return $next($request);
            });

    }

    public function searchPreAdmission(Request $request){
        //dd($request->all());
        $preAdmission     =   PreAdmissionSubmission::where('pre_admission_no',$request->unique_id)->first();
        if (!$preAdmission){
            return redirect()->back()->with([
                'error' =>  "Invalid Unique Id"
            ]);
        }
        $preDetails   =   MyHelper::singleUserDetail($preAdmission->id,"pre-admission");
        $allSession =   AcademicSession::where('status','active')->get(['id','session_name']);
        $show             =   0;
        return view("pre-admission.applications_new",[
            'applications'      =>      array($preDetails),
            'allSession'        =>      $allSession,
            'selectedSessId'    =>      $this->currentSessionId,
        ]);
    }

    public function updateDynamicGroupFieldspergroup(Request $request){
        //dd($request->all());
        $validator   =   Validator::make($request->all(),[
                        'group_id'  =>  'required|exists:dynamic_groups,id',
                        'fields'    =>  'required|numeric',
        ]);
        if ($validator->passes()) {
            $dyGroup   =   DynamicGroup::findOrFail($request->group_id);
            $dyGroup->field_qty =   $request->fields;
            $dyGroup->update();
            return response()->json([
                'status'    =>  'success',
                'message'   =>  'Fields per row updated successfully',
            ]);
        }
        else{
            return response()->json(['errors'=>$validator->errors()->all()]);
        }
    }

    public function updateDynamicFieldStatus(Request $request){
        //dd($request->all());
        $validator   =   Validator::make($request->all(),[
                        'field_id'  =>  'required|exists:dynamic_fields,id',
                        'checked'   =>  'required',
        ]);
        if ($validator->passes()) {
            $dyField   =   DynamicField::findOrFail($request->field_id);
            if ($request->checked=="true"){
                $dyField->status   =   "active";
            }
            else{
                $dyField->status   =   "inactive";
            }
            $dyField->update();
            return response()->json([
                'status'    =>  'success',
                'message'   =>  'status changed',
            ]);
        }
        else{
            return response()->json(['errors'=>$validator->errors()->all()]);
        }
    }

    public function updateDynamicGroupStatus(Request $request){
        //dd($request->all());
        $validator   =   Validator::make($request->all(),[
                        'group_id'  =>  'required|exists:dynamic_groups,id',
                        'checked'   =>  'required',
        ]);
        if ($validator->passes()) {
            $dyGr   =   DynamicGroup::findOrFail($request->group_id);
            if ($request->checked=="true"){
                $dyGr->status   =   "active";
            }
            else{
                $dyGr->status   =   "inactive";
            }
            $dyGr->update();
            return response()->json([
                'status'    =>  'success',
                'message'   =>  'status changed',
            ]);
        }
        else{
            return response()->json(['errors'=>$validator->errors()->all()]);
        }
    }

    public function deletePreFees(Request $request){
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'pre_form_id'        =>  'required|exists:pre_admission_forms,id',
        ]);
        if ($validator->passes()){
            DB::beginTransaction();
            try {
                $message        =   null;
                $status         =   null;
                $checkPreForm   =   PreAdmissionForm::findOrFail($request->pre_form_id);
                if ($checkPreForm->status=="live"){
                    $status     =   "error";
                    $message    =   "Cant delete when Form is Live";
                }
                elseif (Carbon::parse($checkPreForm->start_date)->lte(Carbon::now())){
                    $status     =   "error";
                    $message    =   "Cant delete when start date is equal to/less than current date";
                }
                else{
                    $checkPreForm->delete();
                    DB::commit();
                    $status     =   "success";
                    $message    =   'Form deleted successfully.';
                }
                return response()->json([
                    'status'    =>  $status,
                    'message'   =>  $message,
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Something went wrong.',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors(),
            ]);
        }
    }

    public function updatePreFeesStatus(Request $request){
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'pre_form_id'        =>  'required|exists:pre_admission_forms,id',
            'pre_form_status'    =>  'required|alpha',
        ]);
        if ($validator->passes()){
            DB::beginTransaction();
            try {
                $retrieve_form  =   PreAdmissionForm::findOrFail($request->pre_form_id,['id','status']);
                $retrieve_form->status  =   $request->pre_form_status;
                $retrieve_form->update();
                DB::commit();
                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Form status updated successfully.',
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Something went wrong.',
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $validator->errors(),
            ]);
        }
    }

    public function updatePreAdmissionForm(Request $request){
        //dd($request->all());
        $pre_form_id    =   $request->pre_form_id;
        $retrieve_form  =   PreAdmissionForm::findOrFail($pre_form_id);

        $message        =   null;
        $status         =   null;
        $checkPreForm   =   PreAdmissionForm::findOrFail($request->pre_form_id);
        if ($checkPreForm->status=="live"){
            $status     =   "error";
            $message    =   ["Cant edit when Form is Live"];
        }
        elseif (Carbon::parse($checkPreForm->start_date)->lte(Carbon::now())){
            $status     =   "error";
            $message    =   ["Cant edit when start date is equal to/less than current date"];
        }
        else{
            $errors =   [];

            $validator = Validator::make($request->all(), [
                'pre_form_id'        =>  'required|exists:pre_admission_forms,id',
                'title'              =>  'required|unique:pre_admission_forms,form_name,'.$pre_form_id,
                'acc_session'        =>  'required',
                'start_date_time'    =>  'required|date',
                'last_date_time'     =>  'required|date|after_or_equal:start_date_time',
                'selection_criteria' =>  'required',
                'admissions'         =>  'required',
                //'last_acc_exams'     =>  'required',
                //'point_range'        =>  'required',
            ]);
            if (!$validator->passes()) {
                $errors =   array_merge($errors,$validator->errors()->all());
                //dd($validator->errors()->all());
            }
            // start academic session
            $acc_session = json_decode($request->acc_session, true);
            $validator_acc_session = Validator::make($acc_session,
                ['id'=>  'required|exists:academic_sessions,id'],
                [
                    'id.exists:academic_sessions,id'   => 'Invalid academic session.',
                    'id.required'                      => 'Academic session is required.'
                ]
            );
            if (!$validator_acc_session->passes()) {
                $errors =   array_merge($errors,$validator_acc_session->errors()->all());
                //dd($validator_acc_session->errors()->all());
            }
            // end academic session

            //fees start
            if ($request->exists('fees_last_date_time')){
                $fees = json_decode($request->fees, true);
                $validator_fees_date = Validator::make($request->all(),[
                    'fees_last_date_time'   =>  'required|date|after_or_equal:start_date_time|after_or_equal:last_date_time'
                ]);
                if (!$validator_fees_date->passes()) {
                    $errors =   array_merge($errors,$validator_fees_date->errors()->all());
                    //dd($validator_fees_date->errors()->all());
                }
                $validator_fees = Validator::make($fees,
                    ['id'=>  'required|exists:finance_fees,id'],
                    [
                        'id.exists:finance_fees;,id'   => 'Invalid fees.',
                        'id.required'                  => 'Fees is required.'
                    ]
                );
                if (!$validator_fees->passes()) {
                    $errors =   array_merge($errors,$validator_fees->errors()->all());
                    //dd($validator_fees->errors()->all());
                }
            }
            //fees end
            //extra activities start
            if ($request->exists('extra_activity_points')){
                $validator_extra_activity = Validator::make($request->all(),[
                    'extra_activity_points'   =>  'required|numeric|min:1'
                ]);
                if (!$validator_extra_activity->passes()) {
                    $errors =   array_merge($errors,$validator_extra_activity->errors()->all());
                    //dd($validator_extra_activity->errors()->all());
                }
            }
            //extra activities end
            //admission start
            foreach ($request->admissions as $sinAdmission){
                $adm    = json_decode($sinAdmission, true);
                $type   =   $adm['type'];
                if($type=="class"){
                    $validator_admission = Validator::make($adm,[
                        'id'   =>  'required|exists:classes,id'
                    ],
                        [
                            'id.exists:classes,id'   => 'Invalid Admission.',
                            'id.required'            => 'Admission is required.'
                        ]
                    );
                }
                elseif ($type=="specialization"){
                    $validator_admission = Validator::make($adm,[
                        'id'   =>  'required|exists:academic_specializations,id'
                    ],
                        [
                            'id.exists:academic_specialization,id'   => 'Invalid Admission.',
                            'id.required'                            => 'Admission is required.'
                        ]
                    );
                }
                elseif ($type=="course"){
                    $validator_admission = Validator::make($adm,[
                        'id'   =>  'required|exists:academic_courses,id'
                    ],
                        [
                            'id.exists:academic_courses,id'   => 'Invalid Admission.',
                            'id.required'                     => 'Admission is required.'
                        ]
                    );
                }
                else{dd('other');}
                if (!$validator_admission->passes()) {
                    $errors =   array_merge($errors,$validator_admission->errors()->all());
                    //dd($validator_admission->errors()->all());
                }

            }
            //admission end
            //dd(empty($errors));
            if (empty($errors)) {
                DB::beginTransaction();
                try {
                    $retrieve_form->form_name       =   $request->title;
                    $start_date_and_time    =   Carbon::parse($request->start_date_time)->format('Y-m-d')." ".Carbon::parse($request->start_date_only_time)->format('h:i:s');
                    $last_date_and_time    =   Carbon::parse($request->last_date_time)->format('Y-m-d')." ".Carbon::parse($request->last_date_only_time)->format('h:i:s');
                    $retrieve_form->start_date      =   $start_date_and_time;
//                    $retrieve_form->start_date      =   Carbon::parse($request->start_date_time)->format('Y-m-d h:i:s');
                    $retrieve_form->last_date       =   $last_date_and_time;
//                    $retrieve_form->last_date       =   Carbon::parse($request->last_date_time)->format('Y-m-d h:i:s');
                    if ($request->exists('fees_last_date_time')) {
                        $fee_date_time  =   Carbon::parse($request->fees_last_date_time)->format('Y-m-d')." ".Carbon::parse($request->fees_last_date_only_time)->format('h:i:s');
                        $retrieve_form->payment_last_date   =   $fee_date_time;
//                        $retrieve_form->payment_last_date   =   Carbon::parse($request->fees_last_date_time)->format('Y-m-d h:i:s');
                    }
                    $retrieve_form->selection_criteria = json_decode($request->selection_criteria, true)['criteria_id'];
                    if ($request->exists('extra_activity_points')) {
                        $retrieve_form->extra_activity_point    =  $request->extra_activity_points;
                    }
                    else{
                        $retrieve_form->extra_activity_point    =   null;
                    }
                    $retrieve_form->acc_session_id  =   $acc_session['id'];
                    $retrieve_form->description     =   $request->description;
                    $retrieve_form->update();

                    //fee start
                    if ($request->exists('fees')) {
                        if (!PreAdmissionFormFees::where([
                            ['pre_admission_form_id',$retrieve_form->id],
                            ['finance_fees_id',$fees['id']],
                        ])->exists()){
                            PreAdmissionFormFees::where([
                                ['pre_admission_form_id',$retrieve_form->id],
                            ])->delete();
                            $saveFees = new PreAdmissionFormFees;
                            $saveFees->pre_admission_form_id  =  $retrieve_form->id;
                            $saveFees->finance_fees_id        =  $fees['id'];
                            $saveFees->save();
                        }
                    }
                    else{
                        //delete if previously assigned
                        if (PreAdmissionFormFees::where([
                            ['pre_admission_form_id',$retrieve_form->id],
                        ])->delete()){
                            $retrieve_form->payment_last_date   =   null;
                            $retrieve_form->update();
                        }
                    }
                    //fee end
                    //admission start
                    $exists_ids =   [];
                    foreach ($request->admissions as $sinAdmission) {
                        $adm = json_decode($sinAdmission, true);
                        $check_admission    =   PreAdmissionFormApplicable::where([
                            ['pre_admission_form_id',$retrieve_form->id],
                            ['type',$adm['type']],
                            ['type_id',$adm['id']],
                        ])->first();
                        if (empty($check_admission)){
                            $newAdmission = new PreAdmissionFormApplicable;
                            $newAdmission->pre_admission_form_id    =   $retrieve_form->id;
                            $newAdmission->type                     =   $adm['type'];
                            $newAdmission->type_id                  =   $adm['id'];
                            $newAdmission->save();
                            $exists_ids[]   =   $newAdmission->id;
                        }
                        else{
                            $exists_ids[]   =   $check_admission->id;
                        }
                    }
                    if (!empty($exists_ids)){
                        PreAdmissionFormApplicable::where('pre_admission_form_id',$retrieve_form->id)->whereNotIn('id',$exists_ids)->delete();
                    }
                    //admission end
                    //service start
                    $exists_ids_service =   [];
                    if ($request->exists('services')) {
                        foreach ($request->services as $sinService) {
                            $service = json_decode($sinService, true);
                            $check_service    =   PreAdmissionFormService::where([
                                ['pre_admission_form_id',$retrieve_form->id],
                                ['service',$service['service_id']],
                            ])->first();
                            if (empty($check_service)){
                                $newService = new PreAdmissionFormService;
                                $newService->pre_admission_form_id  =  $retrieve_form->id;
                                $newService->service                =  $service['service_id'];
                                $newService->save();
                                $exists_ids_service[]     =    $newService->id;
                            }
                            else{
                                $exists_ids_service[]     =    $check_service->id;
                            }
                        }
                        if (!empty($exists_ids_service)){
                            PreAdmissionFormService::where('pre_admission_form_id',$retrieve_form->id)->whereNotIn('id',$exists_ids_service)->delete();
                        }
                    }
                    else{
                        //delete prev allotted
                        if (PreAdmissionFormService::where([
                            ['pre_admission_form_id',$retrieve_form->id],
                        ])->delete()){
                        }
                    }
                    //service end
                    //last academic start
                    $exists_ids_acc_exam =   [];
                    if ($retrieve_form->selection_criteria == "academic") {
                        foreach ($request->last_acc_exams as $sinLastAcademic) {
                            $lastAcademic = json_decode($sinLastAcademic, true);
                            $check_acc_exam = PreAdmissionFormAcademic::where([
                                ['pre_admission_form_id', $retrieve_form->id],
                                ['academic_name', $lastAcademic['name']],
                            ])->first();
                            if (empty($check_acc_exam)) {
                                $newLastAcademic = new PreAdmissionFormAcademic;
                                $newLastAcademic->pre_admission_form_id = $retrieve_form->id;
                                $newLastAcademic->academic_name = $lastAcademic['name'];
                                $newLastAcademic->save();
                                $exists_ids_acc_exam[] = $newLastAcademic->id;
                            } else {
                                $exists_ids_acc_exam[] = $check_acc_exam->id;
                            }
                        }
                        if (!empty($exists_ids_acc_exam)) {
                            PreAdmissionFormAcademic::where('pre_admission_form_id', $retrieve_form->id)->whereNotIn('id', $exists_ids_acc_exam)->delete();
                        }
                    }
                    //last academic end

                    //last academic point range start
                    $exists_ids_point_range =   [];
                    if ($retrieve_form->selection_criteria == "academic") {
                        foreach ($request->point_range as $sinPointRange) {
                            $pointRange = json_decode($sinPointRange, true);
                            $check_point_range = PreAdmissionFormAcademicPoint::where([
                                ['pre_admission_form_id', $retrieve_form->id],
                                ['start', $pointRange['min']],
                                ['end', $pointRange['max']],
                                ['points', $pointRange['point']],
                            ])->first();
                            if (empty($check_point_range)) {
                                $newPointRange = new PreAdmissionFormAcademicPoint();
                                $newPointRange->pre_admission_form_id = $retrieve_form->id;
                                $newPointRange->start = $pointRange['min'];
                                $newPointRange->end = $pointRange['max'];
                                $newPointRange->points = $pointRange['point'];
                                $newPointRange->save();
                                $exists_ids_point_range[] = $newPointRange->id;
                            } else {
                                $exists_ids_point_range[] = $check_point_range->id;
                            }
                        }
                        if (!empty($exists_ids_point_range)) {
                            PreAdmissionFormAcademicPoint::where('pre_admission_form_id', $retrieve_form->id)->whereNotIn('id', $exists_ids_point_range)->delete();
                        }
                    }
                    //last academic point range end
                    //dd('last');
                    $retrieve_form->start_date   =   Carbon::parse($retrieve_form->start_date)->format('d-m-Y H:i');
                    $retrieve_form->last_date    =   Carbon::parse($retrieve_form->last_date)->format('d-m-Y H:i');
                    if($retrieve_form->payment_last_date<>null) {
                        $retrieve_form->payment_last_date = Carbon::parse($retrieve_form->payment_last_date)->format('d-m-Y H:i');
                    }
                    if (Carbon::parse($retrieve_form->start_date)->gt(Carbon::now())){
                        $retrieve_form->editable  =  true;
                    }
                    else{
                        $retrieve_form->editable  =  false;
                    }
                    DB::commit();
                    return response()->json([
                        'status'     =>  'success',
                        'message'    =>  'Form updated successfully.',
                        'updateForm' =>  $retrieve_form,
                    ]);
                }
                catch (\Exception $e){
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => ['Something went wrong.'],
                    ]);
                }
            }
            else{
                return response()->json([
                    'status' => 'errors',
                    'errors' => $errors
                ]);
            }
        }
        return response()->json([
            'status'    =>  $status,
            'message'   =>  $message,
        ]);
    }

    public function getPreAdmissionFormDetails(Request $request){
        //dd($request->all());
        $form_id        =   $request->form_id;
        $acc_sessions   =   AcademicSession::whereDate('end_date','>=',Carbon::now())->where('status','active')->get(['id','session_name','start_date','end_date']);
        $form_details         =  PreAdmissionForm::findOrFail($form_id);
        $form_session         =  AcademicSession::findOrFail($form_details->acc_session_id,['id','session_name','start_date','end_date']);
        $form_fees            =  DB::table('finance_fees as fees')
                                 ->join('pre_admission_form_fees as form_fees','fees.id','=','form_fees.finance_fees_id')
                                 ->where([
                                     ['form_fees.pre_admission_form_id',$form_id],
                                     ['fees.status',"active"],
                                     ['fees.deleted_at',null],
                                     ['form_fees.deleted_at',null],
                                 ])
                                 ->select('fees.id as id','fees.fees_name as fees_name')
                                 ->first();
        $form_details->start_date_only_time =   Carbon::parse($form_details->start_date)->format('H:i:s');
        $form_details->last_date_only_time =   Carbon::parse($form_details->last_date)->format('H:i:s');

        $form_admission       =  PreAdmissionFormApplicable::where('pre_admission_form_id',$form_id)->get();
        $form_services        =  PreAdmissionFormService::where('pre_admission_form_id',$form_id)->get();
        $services        =     [];
        foreach ($form_services as $k=>$sinService){
            $service    =   [];
            if ($sinService->service=="transport"){
                $service    =   [
                    'service_id'    =>  $sinService->service,
                    'service_name'    =>  "Transport",
                ];
            }
            elseif ($sinService->service=="hostel"){
                $service    =   [
                    'service_id'    =>  $sinService->service,
                    'service_name'    =>  "Hostel",
                ];
            }
            else{}
            $services[] =  $service;
        }
        $form_academics       =  PreAdmissionFormAcademic::where('pre_admission_form_id',$form_id)->get(['academic_name as name']);
        $form_academic_points =  PreAdmissionFormAcademicPoint::where('pre_admission_form_id',$form_id)->get(['start as min','end as max','points as point']);
        $form_applicables     =  PreAdmissionFormApplicable::where('pre_admission_form_id',$form_id)->get(['type','type_id']);
        $applicables    =   [];
        foreach ($form_applicables as $k=>$sinApp){
            $sinApplicable  =   [];
            if ($sinApp->type=="class"){
                $academicDetails   =   Clas::findOrFail($sinApp->type_id,['id','name as admission_name','code']);
                $sinApplicable  =   [
                    'id'                => $academicDetails->id,
                    'admission_name'    => $academicDetails->admission_name.' ('.$academicDetails->code.')',
                    'code'              => $academicDetails->code,
                    'type'              => $sinApp->type,
                ];
            }
            elseif ($sinApp->type=="course"){
                $academicDetails   =   AcademicCourse::findOrFail($sinApp->type_id,['id','name as admission_name','short_code as code']);
                $sinApplicable  =   [
                    'id'                => $academicDetails->id,
                    'admission_name'    => $academicDetails->admission_name.' ('.$academicDetails->code.')',
                    'code'              => $academicDetails->code,
                    'type'              => $sinApp->type,
                ];
            }
            elseif ($sinApp->type=="specialization"){
                $academicDetails   =   AcademicSpecialization::findOrFail($sinApp->type_id,['id','name as admission_name','short_code as code','course_id']);
                $courseDetails   =   AcademicCourse::findOrFail($academicDetails->course_id,['short_code as code']);
                $sinApplicable  =   [
                    'id'                => $academicDetails->id,
                    'admission_name'    => $academicDetails->admission_name.' ('.$academicDetails->code.')['.$courseDetails->code.']',
                    'code'              => $academicDetails->code,
                    'type'              => $sinApp->type,
                ];
            }
            else{}
            $applicables[]  =   $sinApplicable;
        }
        $selection_criteria   =  null;
        if($form_details->selection_criteria=="academic"){
            $selection_criteria =   [
                'criteria_id'     =>  "academic",
                'criteria_name'   =>  "Academic",
            ];
        }
        else if ($form_details->selection_criteria=="exam"){
            $selection_criteria =   [
                'criteria_id'     =>  "exam",
                'criteria_name'   =>  "Exam",
            ];
        }
        else if ($form_details->selection_criteria=="manual"){
            $selection_criteria =   [
                'criteria_id'     =>  "manual",
                'criteria_name'   =>  "Manual",
            ];
        }
        else{}

        //dd($acc_sessions);
        return response()->json([
            'acc_sessions'          =>  $acc_sessions,
            'form_details'          =>  $form_details,
            'form_fees'             =>  $form_fees,
            'form_admission'        =>  $form_admission,
            'form_services'         =>  $form_services,
            'form_academics'        =>  $form_academics,
            'form_academic_points'  =>  $form_academic_points,
            'form_session'          =>  $form_session,
            'selection_criteria'    =>  $selection_criteria,
            'form_applicables'      =>  $form_applicables,
            'applicables'           =>  $applicables,
            'services'              =>  $services,
        ]);
    }

    public function getPreAdmissionForms(Request $request){
        //dd('aa');
        $allForms   =   PreAdmissionForm::orderBy('start_date','DESC')->get(['id','start_date','last_date','payment_last_date','form_name','status']);
        foreach ($allForms as $k=>$v){
            $allForms[$k]->hash_id      =   Hashids::encode($allForms[$k]->id);
            $allForms[$k]->start_date   =   Carbon::parse($allForms[$k]->start_date)->format('d-M-Y');
            $allForms[$k]->last_date    =   Carbon::parse($allForms[$k]->last_date)->format('d-M-Y');
            if($allForms[$k]->payment_last_date<>null) {
                $allForms[$k]->payment_last_date = Carbon::parse($allForms[$k]->payment_last_date)->format('d-M-Y');
            }
            if (Carbon::parse($allForms[$k]->start_date)->gt(Carbon::now())){
                $allForms[$k]->editable  =  true;
            }
            else{
                $allForms[$k]->editable  =  false;
            }
            $allForms[$k]->submitted_forms  =   PreAdmissionSubmission::where('p_a_f_id',$v->id)->count();
        }
        return response()->json([
           'allForms'   =>  $allForms
        ]);
    }

    public function savePreAdmissionForm(Request $request){
//        dd($request->all());
        //dd($request->admissions[0]);
        //dd(json_decode($request->acc_session)->id);
        $errors =   [];

        $validator = Validator::make($request->all(), [
            'title' =>  'required|unique:pre_admission_forms,form_name',
            'acc_session' =>  'required',
            'start_date_time' =>  'required|date',
            'last_date_time' =>  'required|date|after_or_equal:start_date_time',
            'selection_criteria' =>  'required',
            'admissions' =>  'required',
            'last_acc_exams' =>  'required',
            'point_range' =>  'required',

        ]);
        if (!$validator->passes()) {
            $errors =   array_merge($errors,$validator->errors()->all());
            //dd($validator->errors()->all());
        }
        // start academic session
        $acc_session = json_decode($request->acc_session, true);
        $validator_acc_session = Validator::make($acc_session,
            ['id'=>  'required|exists:academic_sessions,id'],
            [
                'id.exists:academic_sessions,id'   => 'Invalid academic session.',
                'id.required'                      => 'Academic session is required.'
            ]
        );
        if (!$validator_acc_session->passes()) {
            $errors =   array_merge($errors,$validator_acc_session->errors()->all());
            //dd($validator_acc_session->errors()->all());
        }
        // end academic session

        //fees start
        if ($request->exists('fees_last_date_time')){
            $fees = json_decode($request->fees, true);
            $validator_fees_date = Validator::make($request->all(),[
                'fees_last_date_time'   =>  'required|date|after_or_equal:start_date_time|after_or_equal:last_date_time'
            ]);
            if (!$validator_fees_date->passes()) {
                $errors =   array_merge($errors,$validator_fees_date->errors()->all());
                //dd($validator_fees_date->errors()->all());
            }
            $validator_fees = Validator::make($fees,
                ['id'=>  'required|exists:finance_fees,id'],
                [
                    'id.exists:finance_fees;,id'   => 'Invalid fees.',
                    'id.required'                  => 'Fees is required.'
                ]
            );
            if (!$validator_fees->passes()) {
                $errors =   array_merge($errors,$validator_fees->errors()->all());
                //dd($validator_fees->errors()->all());
            }
        }
        //fees end
        //extra activities start
        if ($request->exists('extra_activity_points')){
            $validator_extra_activity = Validator::make($request->all(),[
                'extra_activity_points'   =>  'required|numeric|min:1'
            ]);
            if (!$validator_extra_activity->passes()) {
                $errors =   array_merge($errors,$validator_extra_activity->errors()->all());
                //dd($validator_extra_activity->errors()->all());
            }
        }
        //extra activities end
        //admission start
        foreach ($request->admissions as $sinAdmission){
            $adm    = json_decode($sinAdmission, true);
            $type   =   $adm['type'];
            if($type=="class"){
                $validator_admission = Validator::make($adm,[
                        'id'   =>  'required|exists:classes,id'
                    ],
                    [
                        'id.exists:classes,id'   => 'Invalid Admission.',
                        'id.required'            => 'Admission is required.'
                    ]
                );
            }
            elseif ($type=="specialization"){
                $validator_admission = Validator::make($adm,[
                    'id'   =>  'required|exists:academic_specializations,id'
                ],
                    [
                        'id.exists:academic_specialization,id'   => 'Invalid Admission.',
                        'id.required'                            => 'Admission is required.'
                    ]
                );
            }
            elseif ($type=="course"){
                $validator_admission = Validator::make($adm,[
                    'id'   =>  'required|exists:academic_courses,id'
                ],
                    [
                        'id.exists:academic_courses,id'   => 'Invalid Admission.',
                        'id.required'                     => 'Admission is required.'
                    ]
                );
            }
            else{dd('other');}
            if (!$validator_admission->passes()) {
                $errors =   array_merge($errors,$validator_admission->errors()->all());
                //dd($validator_admission->errors()->all());
            }

        }
        //admission end
        //dd(empty($errors));
        if (empty($errors)) {
            DB::beginTransaction();
            try {
                $newPreAdmForm = new PreAdmissionForm;
                $newPreAdmForm->form_name = $request->title;

                $start_date_and_time = Carbon::parse($request->start_date_time)->format('Y-m-d') . " " . Carbon::parse($request->start_date_only_time)->format('h:i:s');
                $last_date_and_time = Carbon::parse($request->last_date_time)->format('Y-m-d') . " " . Carbon::parse($request->last_date_only_time)->format('h:i:s');
                $newPreAdmForm->start_date = $start_date_and_time;
                $newPreAdmForm->last_date = $last_date_and_time;

                /*$newPreAdmForm->start_date      =   Carbon::parse($request->start_date_time)->format('Y-m-d h:i:s');
                $newPreAdmForm->last_date       =   Carbon::parse($request->last_date_time)->format('Y-m-d h:i:s');*/
                if ($request->exists('fees_last_date_time')) {
                    $fee_date_time = Carbon::parse($request->fees_last_date_time)->format('Y-m-d') . " " . Carbon::parse($request->fees_last_date_only_time)->format('h:i:s');
                    $newPreAdmForm->payment_last_date = $fee_date_time;
//                    $newPreAdmForm->payment_last_date   =   Carbon::parse($request->fees_last_date_time)->format('Y-m-d h:i:s');
                }
                $newPreAdmForm->selection_criteria = json_decode($request->selection_criteria, true)['criteria_id'];
                if ($request->exists('extra_activity_points')) {
                    $newPreAdmForm->extra_activity_point = $request->extra_activity_points;
                }
                $newPreAdmForm->acc_session_id = $acc_session['id'];
                $newPreAdmForm->description = $request->description;
                $newPreAdmForm->save();

                //fee start
                if ($request->exists('fees')) {
                    $saveFees = new PreAdmissionFormFees;
                    $saveFees->pre_admission_form_id = $newPreAdmForm->id;
                    $saveFees->finance_fees_id = $fees['id'];
                    $saveFees->save();
                }
                //fee end
                //admission start
                foreach ($request->admissions as $sinAdmission) {
                    $adm = json_decode($sinAdmission, true);
                    $newAdmission = new PreAdmissionFormApplicable;
                    $newAdmission->pre_admission_form_id = $newPreAdmForm->id;
                    $newAdmission->type = $adm['type'];
                    $newAdmission->type_id = $adm['id'];
                    $newAdmission->save();
                }
                //admission end
                //service start
                if ($request->exists('services')) {
                    foreach ($request->services as $sinService) {
                        $service = json_decode($sinService, true);
                        $newService = new PreAdmissionFormService;
                        $newService->pre_admission_form_id = $newPreAdmForm->id;
                        $newService->service = $service['service_id'];
                        $newService->save();
                    }
                }
                //service end
                if ($newPreAdmForm->selection_criteria == "academic"){
                    //last academic start
                    foreach ($request->last_acc_exams as $sinLastAcademic) {
                        $lastAcademic = json_decode($sinLastAcademic, true);
                        $newLastAcademic = new PreAdmissionFormAcademic;
                        $newLastAcademic->pre_admission_form_id = $newPreAdmForm->id;
                        $newLastAcademic->academic_name = $lastAcademic['name'];
                        $newLastAcademic->save();
                    }
                    //last academic end

                    //last academic point range start
                    foreach ($request->point_range as $sinPointRange) {
                        $pointRange = json_decode($sinPointRange, true);
                        $newPointRange = new PreAdmissionFormAcademicPoint();
                        $newPointRange->pre_admission_form_id = $newPreAdmForm->id;
                        $newPointRange->start = $pointRange['min'];
                        $newPointRange->end = $pointRange['max'];
                        $newPointRange->points = $pointRange['point'];
                        $newPointRange->save();
                    }
                }
                //last academic point range end
                DB::commit();
                $savedForm  =   PreAdmissionForm::findOrFail($newPreAdmForm->id);
                $savedForm->start_date   =   Carbon::parse($savedForm->start_date)->format('d-m-Y H:i');
                $savedForm->last_date    =   Carbon::parse($savedForm->last_date)->format('d-m-Y H:i');
                if($savedForm->payment_last_date<>null) {
                    $savedForm->payment_last_date = Carbon::parse($savedForm->payment_last_date)->format('d-m-Y H:i');
                }
                if (Carbon::parse($savedForm->start_date)->gt(Carbon::now())){
                    $savedForm->editable  =  true;
                }
                else{
                    $savedForm->editable  =  false;
                }
                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Form saved successfully.',
                    'savedForm' =>  $savedForm,
                ]);
            }
            catch (\Exception $e){
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => ['Something went wrong.'],
                ]);
            }
        }
        else{
            return response()->json([
                'status' => 'errors',
                'errors' => $errors
            ]);
        }
    }

    public function getPreAdmissionInitialDetails(){
        $acc_sessions   =   AcademicSession::whereDate('end_date','>=',Carbon::now())->where('status','active')->get(['id','session_name','start_date','end_date']);
        //dd($acc_sessions);
        return response()->json([
            'acc_sessions'  =>  $acc_sessions
        ]);
    }

    public function preAdmissionForm(){
        /*return view('pre-admission.pre-admission-form',[

        ]);*/
        return view('pre-admission.pre-admission-form_new',[

        ]);
    }

    //method to link pre admission dynamic field to student field
    public function mapToStudent(Request $request){
        $checkPreAdmissionDF    =   DynamicField::findOrFail($request->preAdmissionDF);
        $checkStudentDF         =   DynamicField::findOrFail($request->studentDF);
        if ($checkPreAdmissionDF->field_type_id==$checkStudentDF->field_type_id){
            $checkIfStudentDFisMapped=DynamicField::where('map_to_student',$request->studentDF)->first();
            if ($checkIfStudentDFisMapped==null){
                $checkPreAdmissionDF->map_to_student    =   $request->studentDF;
                $checkPreAdmissionDF->update();
                return response()->json([
                    'status' => 'success'
                ]);
            }
            else{
                return response()->json([
                    'status'    =>      'error',
                    'message'   =>      'Already Mapped'
                ]);
            }
        }
        else{
            return response()->json([
                    'status'    =>      'error',
                    'message'   =>      'Type Mismatch'
            ]);
        }
    }

    //method to update dynamic field value
    public function fieldValueUpdate(Request $request){
        $updateFieldValue   =   PreAdmissionValueData::where('dynamic_field_id',$request->field_id)
                                                ->where('pre_admission_id',$request->pre_admission_id)
                                                ->first();
        $retrieveDynamicFieldDetails    =   DynamicField::findOrFail($request->field_id);
        $fieldValidationAndRule =   "";

        $fieldValidation    =   FieldValidation::findOrFail($retrieveDynamicFieldDetails->field_validation_id);
        $fieldValidation    =   $fieldValidation->validator_name;

        if($retrieveDynamicFieldDetails->field_rule_id!=null){
            $fieldRule = FieldRule::findOrFail($retrieveDynamicFieldDetails->field_rule_id);
            $fieldRule = $fieldRule->rule_type;
        }

        if ($fieldValidation==null){
            $fieldValidationAndRule  =   $fieldRule;
        }
        else{
            if($retrieveDynamicFieldDetails->field_rule_id!=null){
                if ($fieldRule == "date") {
                    $fieldRule = 'date';
                } elseif ($fieldRule == "number") {
                    $fieldRule = 'numeric';
                } elseif ($fieldRule == "text") {
                    $fieldRule = 'alpha_num';
                } elseif ($fieldRule == "password") {
                    $fieldRule = 'alpha_num';
                } elseif ($fieldRule == "email") {
                    $fieldRule = 'email';
                }
                $fieldValidationAndRule  =   $fieldValidation."|".$fieldRule;
            }
            else{
                $fieldValidationAndRule  =   $fieldValidation;
            }
        }

        $request[$retrieveDynamicFieldDetails->label_name] = $request->field_value;

        $validator = Validator::make($request->all(), [
            $retrieveDynamicFieldDetails->label_name=>$fieldValidationAndRule
        ]);
        if ($validator->fails()){
            return response()->json(['errors'=>$validator->errors()->all()]);
        }

        if ($updateFieldValue==null){
            $newInsert   =   new PreAdmissionValueData;
            $newInsert->pre_admission_id    =   $request->pre_admission_id;
            $newInsert->dynamic_field_id    =   $request->field_id;
            $newInsert->value               =   $request->field_value;
            $newInsert->save();
        }
        else{
            $updateFieldValue->value        =   $request->field_value;
            $updateFieldValue->update();
        }
        return response()->json();
    }

    //method to change radio dynamic field options
    public function changeRadioOption(Request $request){
        $updateFieldValue=PreAdmissionValueData::where('dynamic_field_id',$request->dynamicFieldID)
                            ->where('pre_admission_id',$request->preAdmissionID)
                            ->first();
        if ($updateFieldValue==null){
            $newInsert      =   new PreAdmissionValueData;
            $newInsert->pre_admission_id    =   $request->preAdmissionID;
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

    //method to change check box dynamic field options
    public function changeCheckBoxOption(Request $request){
        $updateFieldValue=PreAdmissionValueData::where('dynamic_field_id',$request->dynamicFieldID)
                    ->where('pre_admission_id',$request->preAdmissionID)
                    ->where('value',$request->fieldOption)
                    ->first();
        if ($updateFieldValue==null){
            $newInsert      =   new PreAdmissionValueData;
            $newInsert->pre_admission_id    =   $request->preAdmissionID;
            $newInsert->dynamic_field_id    =   $request->dynamicFieldID;
            $newInsert->value               =   $request->fieldOption;
            $newInsert->save();
        }
        else{
            $updateFieldValue->delete();
        }
        return response()->json();
    }

    //method to change select dynamic field options
    public function changeSelectBoxOption(Request $request){
        $updateFieldValue=PreAdmissionValueData::where('dynamic_field_id',$request->dynamicFieldID)
                    ->where('pre_admission_id',$request->preAdmissionID)
                    ->first();
        if ($updateFieldValue==null){
            $newInsert      =   new PreAdmissionValueData;
            $newInsert->pre_admission_id        =   $request->preAdmissionID;
            $newInsert->dynamic_field_id        =   $request->dynamicFieldID;
            $newInsert->value                   =   $request->fieldOption;
            $newInsert->save();
        }
        else{
            $updateFieldValue->value        =   $request->fieldOption;
            $updateFieldValue->update();
        }
        return response()->json();
    }

    //method to update application status
    public function changeApplicationStatus($id, Request $request){
        $applicant = PreAdmissionSubmission::findOrFail( $id);
        if($applicant->status =='Enrol'){
            return response()->json([
                'status'    => 'error',
                'message'   =>  "Cant change status after enroll"

            ]);
        }
        if ($request->status == 'Admission Offered') {
            if ($applicant->status == 'Accepted') {
                $applicant->status = $request->status;
                $applicant->save();
                return response()->json([
                    'status' => 'success'
                ]);
            } else {
                return response()->json([
                    'status' => 'error'
                ]);
            }
        }
        elseif($request->status=='Enrol'){
            if ($applicant->status=='Admission Offered'){
                try {
                    DB::beginTransaction();

                    if ($request->has('section_id')) {
                        if ($applicant->section_id == $request->section_id) {
                            $applicant->status = $request->status;
                            $applicant->update();
                        } else {
                            $applicant->section_id = $request->section_id;
                            $applicant->status = $request->status;
                            $applicant->update();
                        }
                        $newStudent = new AdmittedStudent;
                        $newStudent->section_id = $applicant->section_id;
                        $newStudent->source = 'pre-admission';
                        $newStudent->pre_admission_id = $id;
                        $newStudent->save();

                        $sid = $newStudent->id;
                        $rollNo = AdmittedStudent::where("id", $sid)->first();
                        $rollNo->roll_no = "roll_no_" . $sid;

                        $data = PreAdmissionValueData::where('pre_admission_id', $id)->get();

                        $newParentInsert = new ParentGuardian;
                        $parentPhone    =   "";
                        foreach ($data as $singleData) {
                            $findStudentDFid = DynamicField::findOrFail($singleData->dynamic_field_id);
                            if ($findStudentDFid->map_to_student != null) {
                                if (($findStudentDFid->field_id != "parent_father_name") && ($findStudentDFid->field_id != "parent_mother_name") && ($findStudentDFid->field_id != "parent_phone") && ($findStudentDFid->field_id != "parent_email")) {
                                    $transferToStudent = new StudentInsert;
                                    $transferToStudent->student_id = $sid;
                                    $transferToStudent->dynamic_field_id = $findStudentDFid->map_to_student;
                                    $transferToStudent->value = $singleData->value;
                                    //$transferToStudent->pre_admission_id = $singleData->pre_admission_id;
                                    $transferToStudent->save();
                                } elseif ($findStudentDFid->field_id == "parent_father_name") {
                                    $newParentInsert->father_name = $singleData->value;;
                                } elseif ($findStudentDFid->field_id == "parent_mother_name") {
                                    $newParentInsert->mother_name = $singleData->value;;
                                } elseif ($findStudentDFid->field_id == "parent_phone") {
                                    $newParentInsert->mobile = $singleData->value;
                                    $parentPhone    =   $singleData->value;
                                } elseif ($findStudentDFid->field_id == "parent_email") {
                                    $newParentInsert->email = $singleData->value;;
                                }
                            }
                        }

                        $newParentInsert->save();
                        $parentID = $newParentInsert->id;

                        $findParent = ParentGuardian::findOrFail($parentID);
                        $findParent->user_id = "parent_user_id" . $parentID;
                        $findParent->update();
                        $rollNo->parent_id = $parentID;
                        $rollNo->update();

                        //parent login start
                        if ($parentPhone<>""){
                            $username       =  $parentPhone;
                            $user_type      =  "parent";
                            //$prefix_username   =  $user_type."_".$username;
                            $prefix_username   =  $username;
                            //$prefix_username   =  $username;
//                            dd($prefix_username);
                            if (Login::where(['username'=>$prefix_username,'deleted_at'=>null])->exists()){
                                DB::rollBack();
                                return response()->json([
                                    'status' => 'fail',
                                    'message'   =>  'Username for parent already exist'
                                ]);
//                                return Redirect()->back()->with('error', 'Username for parent already exist');
                            }
                            $parent_dy_unique_id    =   MyHelper::uniqueIdForAll($user_type);
                            //dd($parent_dy_unique_id);
                            $newLogin   =   new Login;
                            $newLogin->username   = $prefix_username;
                            $newLogin->password   = bcrypt($prefix_username);
                            $newLogin->unique_id  = $parent_dy_unique_id;
                            $newLogin->user_type  = $user_type;
                            $newLogin->user_id    = $newParentInsert->id;
                            $newLogin->save();

                            $result = "Dear parent your Unique Id is : ".$newLogin->unique_id." Your username is:".$prefix_username."& password is: ".$prefix_username;
                            $detailsParent['toSMS'] = $username;
                            $detailsParent['body']  = $result;
                            //otpJob::dispatch($detailsParent)->delay(now()->addSeconds(5));

                            //parent role
                            $newLogin->assignRole("parent");
                        }
                        //parent login end

                        //session student start

                        $stdAcaSess = new AcademicStudentSession;
                        $stdAcaSess->session_id = $applicant->acc_session_id;
                        $stdAcaSess->section_id = $newStudent->section_id;
                        $stdAcaSess->student_id = $newStudent->id;
                        $stdAcaSess->save();
                        //session student end

                        //update student session
                        $newStudent->session_id = $stdAcaSess->id;
                        $newStudent->update();


                        //login details
                        $unique_id  =   MyHelper::uniqueIdForAll("student");
                        //dd($unique_id);
                        $groupType = GroupType::where('group_type', 'student')->first();
                        $phoneNoDFid=DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                            ->where([
                                'dg.group_type_id'  =>  $groupType->id,
                                'df.field_id'       =>  'student_phone'
                            ])
                            ->select('df.id')
                            ->first();
                        $phoneNumber=DB::table('admitted_students as as')
                            ->join('student_inserts as si','as.id','si.student_id')
                            ->where([
                                'si.dynamic_field_id'  =>  $phoneNoDFid->id,
                                'as.id'                =>  $id
                            ])
                            ->select('as.id','si.value')
                            ->first();
                        $emailDFid=DB::table('dynamic_groups as dg')
                            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                            ->where([
                                'dg.group_type_id'  =>  $groupType->id,
                                'df.field_id'       =>  'student_email'
                            ])
                            ->select('df.id')
                            ->first();
                        $email=DB::table('admitted_students as as')
                            ->join('student_inserts as si','as.id','si.student_id')
                            ->where([
                                'si.dynamic_field_id'  =>  $emailDFid->id,
                                'as.id'                =>  $id
                            ])
                            ->select('as.id','si.value')
                            ->first();

                        if ($phoneNumber) {
                            $username =  $phoneNumber->value;
                        }
                        elseif($email){
                            $username =  $email->value;
                        }
                        else{
                            $username =  $unique_id;
                        }
                        $user_type = "student";
                        $prefix_username = $username;
                        //$prefix_username = $user_type . "_" . $username;
                        if (Login::where('username', '=', $prefix_username)->exists()) {
                            DB::rollBack();
                            return response()->json([
                                'status' => 'fail',
                                'message'   =>  'Username for student already exist'
                            ]);
                            //return Redirect()->back()->with('error', 'Username for student already exist');
                        }
                        $newLogin = new Login;
                        $newLogin->username     = $prefix_username;
                        $newLogin->password     = bcrypt($prefix_username);
                        $newLogin->unique_id    = $unique_id;
                        //$newLogin->unique_id = MyHelper::uniqueIdForAll($user_type);
                        $newLogin->user_type    = $user_type;
                        $newLogin->user_id      = $newStudent->id;
                        $newLogin->save();

                        //assign role
                        $newLogin->assignRole("student");

                        //rfid
                        //if ($request->exists('rfid')){
                        if ($request->rfid<>null){
                            $user_type      =   "student";
                            $user_type_id   =   $newStudent->id;
                            $rfid           =   $request->rfid;
                            if (!MapRFIDUser::where('RFID',$rfid)->exists()){
                                $mapRFIDUser    =   new MapRFIDUser;
                                $mapRFIDUser->RFID          =   $rfid;
                                $mapRFIDUser->user_type     =   $user_type;
                                $mapRFIDUser->user_type_id  =   $user_type_id;
                                $mapRFIDUser->save();
                            }
                            else{
                                DB::rollBack();
                                return response()->json([
                                    'status' => 'fail',
                                    'message'   =>  'RFID already exist'
                                ]);
//                                return redirect()->back()->with('error',"RFID already exist");
                            }
                        }

                        /*//sms start
                        if ($phoneNumber) {
                            //student
                            $result = "Unique Id of student: " . $unique_id . " Your username is:" . $prefix_username . "& password is: " . $prefix_username;
                            $details['toSMS'] = $username;
                            $details['body'] = $result;
                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                        }
                        if ($parentPhone<>""){
                            //parent
                            $student_name   =   MyHelper::getUserDetail($user_type,$id);
                            $result = "Unique Id of $student_name : " . $unique_id;
                            //$result = "Unique Id of student: " . $unique_id . " Student username is:" . $prefix_username . "& password is: " . $prefix_username;
                            $details['toSMS'] = $parentPhone;
                            $details['body'] = $result;
                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                            otpJob::dispatch($detailsParent)->delay(now()->addSeconds(5));
                        }
                        else{}
                        //sms end*/

                        //fees start
                        $class_id   =   Section::findOrFail($request->section_id);
                        // for class
                        $myClassFees   =   DB::table('finance_fees as ff')
                            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                            ->where([
                                'ff.status'         =>  'active',
                                'ff.acc_session_id'         =>  $this->currentSessionId,
                                'ff.deleted_at'     =>  null,
                                'ffp.deleted_at'    =>  null,
                                'ffp.payer_type'    =>  'class',
                                'ffp.payer_id'      =>  $class_id->classid,
                            ])
                            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type')
                            ->get();
                        //dd($myClassFees);
                        foreach ($myClassFees as $sinFee){
                            //dd($sinFee);
                            if (!FinanceInvoice::where([
                                'fees_id'   =>  $sinFee->id,
                                'type'      =>  "student",
                                'type_id'   =>  $newStudent->id,
                            ])->exists()) {
                                // new invoice
                                $dy_invoice_id =   MyHelper::invoiceIdForAll();
                                //dd($dy_invoice_id);
                                $newInvoice = new FinanceInvoice;
                                $newInvoice->fees_id        =   $sinFee->id;
                                $newInvoice->invoice_id     =   $dy_invoice_id;
                                $newInvoice->type           =   "student";
                                $newInvoice->type_id        =   $newStudent->id;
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
                            } else {
                                // invoice already generated
                            }
                        }
                        //fees end

                        //sms start
                        if ($phoneNumber) {
                            //student
                            $result = "Unique Id of student: " . $unique_id . " Your username is:" . $prefix_username . "& password is: " . $prefix_username;
                            $details['toSMS'] = $username;
                            $details['body'] = $result;
                            //otpJob::dispatch($details)->delay(now()->addSeconds(5));
                        }
                        if ($parentPhone<>""){
                            //parent
                            $student_name   =   MyHelper::getUserDetail($user_type,$id);
                            $result = "Unique Id of $student_name : " . $unique_id;
                            //$result = "Unique Id of student: " . $unique_id . " Student username is:" . $prefix_username . "& password is: " . $prefix_username;
                            $details['toSMS'] = $parentPhone;
                            $details['body'] = $result;
                            /*otpJob::dispatch($details)->delay(now()->addSeconds(5));
                            otpJob::dispatch($detailsParent)->delay(now()->addSeconds(5));*/
                        }
                        else{}
                        //sms end
                        //dd("zz");
                        DB::commit();
                        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

                        return response()->json([
                            'status' => 'success'

                        ]);
                    } else {
                        return response()->json([
                            //'status' => 'error'
                        ]);
                    }
                }
                catch (\Exception $e){
                    DB::rollBack();
                    return response()->json([
                        'status' => 'fail',
                        'message'   =>  $e->getMessage()

                    ]);
                }

            }
            else{

                return response()->json([
                    'status' => 'Error-direct-Enrol'
                ]);
            }
        }
        else {
            $applicant->status = $request->status;
            $applicant->save();
            return response()->json([
                'status' => 'success'

            ]);
        }
    }

    //method to view details of a single applicant
    public function detailPreAdmission($id){
        $singleDetail   =   PreAdmissionSubmission::findOrFail($id);
        //$sectionName    =   Section::findOrFail($singleDetail->section_id);
        //$className      =   Clas::findOrFail($sectionName->classid);

        //$allSectionOfClass=Section::where('classid',$className->id)->get();
        //enroll sections start
        $allAcademic    =   DB::table('pre_admission_form_applicables as appli')
                            ->join('pre_admission_form_applicable_applicants as appAppli','appli.id','=','appAppli.p_a_f_app_id')
                            ->where([
                                ['appli.pre_admission_form_id',$singleDetail->p_a_f_id],
                                ['appAppli.pre_adm_id',$singleDetail->id],
                            ])
                            ->select('appli.type','appli.type_id')
                            ->get();
        //dd($allAcademic);
        $acaSections    =   [];
        foreach ($allAcademic as $sinAca){
            if ($sinAca->type=="class"){
                //retrieve all class sections
                $clsSections    =   DB::table('classes as cls')
                    ->join('sections as sec','cls.id','=','sec.classid')
                    ->where([
                        ['cls.type','school'],
                        ['cls.id',$sinAca->type_id],
                    ])
                    ->select('cls.name as acaName','cls.code as acaCode','sec.id as secId','sec.name as secName','sec.code as secCode')
                    ->get();
                if ($acaSections<>null) {
                    $acaSections = $acaSections->merge($clsSections);
                }
                else{
                    $acaSections    =   $clsSections;
                }
            }
            elseif ($sinAca->type=="course"){
                //retrieve course classes then sections of each class
                $crsSections    =   DB::table('academic_courses as crs')
                    ->join('classes as cls','crs.id','=','cls.type_id')
                    ->join('sections as sec','cls.id','=','sec.classid')
                    ->where([
                        ['cls.type','course'],
                        ['crs.id',$sinAca->type_id],
                    ])
                    ->select('crs.name as acaName','crs.short_code as acaCode','sec.id as secId','sec.name as secName','sec.code as secCode')
                    ->get();
                if ($acaSections<>null) {
                    $acaSections = $acaSections->merge($crsSections);
                }
                else{
                    $acaSections = $crsSections;
                }
            }
            elseif ($sinAca->type=="specialization"){
                //retrieve specialization classes then sections of each specialization
                $speSections    =   DB::table('academic_specializations as spe')
                    ->join('classes as cls','spe.id','=','cls.type_id')
                    ->join('sections as sec','cls.id','=','sec.classid')
                    ->where([
                        ['cls.type','specialization'],
                        ['spe.id',$sinAca->type_id],
                    ])
                    ->select('spe.name as acaName','spe.short_code as acaCode','sec.id as secId','sec.name as secName','sec.code as secCode')
                    ->get();
                if ($acaSections<>null) {
                    $acaSections = $acaSections->merge($speSections);
                }
                else{
                    $acaSections = $speSections;
                }
            }
            else{}
        }

        //$acaSections    =   $clsSections->merge($crsSections)->merge($speSections);
//        dd($acaSections);
        //enroll sections end


        $details = DB::table('pre_admission_value_datas as pavd')
            ->join('dynamic_fields as df', 'df.id', 'pavd.dynamic_field_id')
            ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
            ->join('field_types as ft', 'df.field_type_id', 'ft.id')
            ->leftjoin('field_options as fo', 'fo.id', 'pavd.value')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            /*->where('pavd.pre_admission_id', '=', $id)
            ->where('pavd.deleted_at', '=', null)*/
            ->where([
                'pavd.pre_admission_id' =>  $id,
                'pavd.deleted_at'       =>  null,
                'df.deleted_at'         =>  null,
                'dg.deleted_at'         =>  null
            ])
            //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
            ->select('df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','fr.rule_type','pavd.value','df.id as dfid')
            ->get();
        $groupType      =   GroupType::where('group_type', "pre-admission")->first();
        $dynamicGroup   =   DynamicGroup::orderBy('position', 'ASC')->where([
                                'group_type_id' =>  $groupType->id,
                                'status'        =>  "active"
                            ])->get();

        //dd($details);
        //dynamic group & dynamic field join
        $allDynamicFields=DB::table('dynamic_fields as df')
            ->join('dynamic_groups as dg', 'dg.id', 'df.dynamic_group_id')
            ->join('field_types as ft', 'ft.id', 'df.field_type_id')
            ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
            //->where('dg.group_type_id', '=', $groupType->id)
            ->where([
                'dg.group_type_id'  =>  $groupType->id,
                'dg.deleted_at'     =>  null,
                'df.deleted_at'     =>  null,
                'df.status'         =>  "active",
                'dg.status'         =>  "active",
            ])
            //->select('df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id')
            ->select('df.id','ft.field_type as ftype','df.label_name','df.dynamic_group_id','fr.rule_type','df.field_id','df.char_limit')
            ->get();
        //dd($allDynamicFields);

        $options=FieldOption::all();

        $myAdm  =   [];

        $admission  =   DB::table('pre_admission_form_applicables as applicable')
            ->join('pre_admission_form_applicable_applicants as applicant','applicable.id','applicant.p_a_f_app_id')
            ->where([
                ['applicant.pre_adm_id',$id],
                ['applicable.pre_admission_form_id',$singleDetail->p_a_f_id],
            ])
            ->select('applicable.type','applicable.type_id')
            ->get();
        foreach ($admission as $sinAdm){
            if ($sinAdm->type=="class"){
                $single = Clas::findOrFail($sinAdm->type_id,['code']);

            }
            elseif ($sinAdm->type=="course"){
                $single = AcademicCourse::findOrFail($sinAdm->type_id,['short_code as code']);
            }
            elseif ($sinAdm->type=="specialization"){
                $single = AcademicSpecialization::findOrFail($sinAdm->type_id,['short_code as code']);
            }
            else{}
            $myAdm[]    =   $single->code;
        }
       // dd($admission);

        //previous Academic details start
        $applicant_academic_details =   DB::table('pre_admission_form_applicant_academics as appAca')
                                ->join('pre_admission_form_academics as aca','aca.id','=','appAca.p_a_f_a_id')
                                ->where([
                                    ['appAca.pre_admission_id',$id],
                                ])
                                ->select('aca.academic_name','appAca.board_university','appAca.passing_year','appAca.percentage','appAca.institute','appAca.image')
                                ->get();
        //dd($applicant_academic_details);
        //previous Academic details end

        //services start
        $allServices    =   PreAdmissionFormService::where('pre_admission_form_id',$singleDetail->p_a_f_id)->get(['id','service']);
        $myServices     =   DB::table('pre_admission_form_services as ser')
                            ->leftJoin('pre_admission_form_service_applicants as appSer','ser.id','=','appSer.p_a_f_s_id')
                            ->where([
                                ['ser.pre_admission_form_id',$singleDetail->p_a_f_id],
                                ['ser.deleted_at',null],
                                ['appSer.pre_admission_id',$id],
                                ['appSer.deleted_at',null],
                            ])
                            ->get();
        foreach ($allServices as $key=>$sinSer){
            $allServices[$key]->selected    =   false;
            foreach ($myServices as $mySer) {
                if ($sinSer->id==$mySer->p_a_f_s_id){
                    $allServices[$key]->selected    =   true;
                }
            }
        }
        //dd($allServices,$myServices);
        //services end

        //extra activity start
        $extraActivities =   PreAdmissionFormApplicantExtraActivity::where([
                                ['pre_adm_id',$id],
                                ['p_a_f_id',$singleDetail->p_a_f_id],
                            ])->get(['id','activity_name','description','image']);
        //dd($extraActivities);
        //extra activity end
        /*return view("pre-admission.applications-details", [
                //'sectionName'       =>      $sectionName,
                //'className'         =>      $className,
                'details'           =>      $details,
                'singleDetail'      =>      $singleDetail,
                'dynamicGroup'      =>      $dynamicGroup,
                //'allSectionOfClass' =>      $allSectionOfClass,
                'allDynamicFields'  =>      $allDynamicFields,
                'options'           =>      $options,
                'myAdm'             =>      $myAdm,
                'applicant_academic_details'             =>      $applicant_academic_details,
                'allServices'   =>  $allServices,
                'extraActivities'   =>  $extraActivities,
                'acaSections'   =>  $acaSections,
                'type'          =>  "pre"
        ]);*/
//        dd($acaSections);
        $invoices_tot   =   FinanceInvoice::where([
            'type'  =>  "pre-admission",
            'type_id'   =>  $id
        ])->sum('tot_amount');
        $invoices_tot_paid   =   FinanceInvoice::where([
            'type'  =>  "pre-admission",
            'type_id'   =>  $id
        ])->sum('tot_paid_amount');

//        dd($invoices_tot,$invoices_tot_paid);

        return view("pre-admission.applications-details_new", [
            //'sectionName'       =>      $sectionName,
            //'className'         =>      $className,
            'details'           =>      $details,
            'singleDetail'      =>      $singleDetail,
            'dynamicGroup'      =>      $dynamicGroup,
            //'allSectionOfClass' =>      $allSectionOfClass,
            'allDynamicFields'  =>      $allDynamicFields,
            'options'           =>      $options,
            'myAdm'             =>      $myAdm,
            'applicant_academic_details'             =>      $applicant_academic_details,
            'allServices'   =>  $allServices,
            'extraActivities'   =>  $extraActivities,
            'acaSections'   =>  $acaSections,
            'type'          =>  "pre",
            'invoices_tot'  =>  $invoices_tot,
            'invoices_tot_paid' =>  $invoices_tot_paid
        ]);
    }

    //method to view all pre applicants
    public function preAdmissionApplications(Request $request){
//        dd($request->all());
        $currSessId =   $this->currentSessionId;
        $pre_form_id    =   null;
        if ($request->exists('mysession')){
            $currSessId =   $request->mysession;
        }
        elseif ($request->exists('fid')){
            $pre_form_id    =   $request->fid;
        }
        elseif ($request->exists('unique_id')){
            $pre_form_id    =   $request->fid;
        }
        else{}
//        dd('cc');
        $allPre =   MyHelper::allUsers('pre-admission',$currSessId,$pre_form_id);
//       dd($allPre['details']);

        $allSession =   AcademicSession::where('status','active')->get(['id','session_name']);

       /* return view("pre-admission.applications",[
            'applications'      =>      $allPre['details'],
            'allSession'        =>      $allSession,
            'selectedSessId'    =>      $currSessId,
        ]);*/
        return view("pre-admission.applications_new",[
            'applications'      =>      $allPre['details'],
            'allSession'        =>      $allSession,
            'selectedSessId'    =>      $currSessId,
        ]);
    }

    //method to new pre applicant
    public function saveNewPreAdmission(Request $request){
        //dd($request->all());
        $request->validate([
            'form_id'   =>  'required'
        ]);
        DB::beginTransaction();
        try{
            $id = Auth::user()->user_id;
            try {
                $preAdmNo = PreAdmissionSubmission::findOrFail($id);
            }
            catch (\Exception $exception){
                return redirect()->back()->with('error','Apply through the public registration process');
            }
            if (PreAdmissionValueData::where([
                'pre_admission_id'  =>  $preAdmNo->id
            ])->exists()){
                return Redirect()->back()->with('success', "Form already submitted successfully with unique id: $preAdmNo->pre_admission_no");
            }

            $form_id    =   Hashids::decode($request->form_id)[0];
            $pre_form_detail    =   PreAdmissionForm::findOrFail($form_id);
            $keyValues          =   [];
            $additionalRequest  =   [];

            $groupType = GroupType::where('group_type', 'Pre-Admission')->first();

            $df = DB::table('dynamic_fields')
                ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
                ->where([
                    'dynamic_groups.group_type_id'  =>  $groupType->id,
                    'dynamic_groups.deleted_at'     =>  null,
                    'dynamic_fields.deleted_at'     =>  null,
                    'dynamic_fields.status'         =>  "active",
                    'dynamic_groups.status'         =>  "active",
                ])
                ->select('dynamic_fields.id','dynamic_fields.label_name')
                ->get();

            foreach ($df as $singleFormData) {
                //check if exists in dynamic field
                $validationRules = "";
                if (DynamicField::where('id', $singleFormData->id)->exists()) {
                    //find All the field rules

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
                    $fieldValidations =  DB::table('dynamic_groups as dg')
                        ->join('dynamic_fields', 'dynamic_fields.dynamic_group_id', 'dg.id')
                        ->join('field_validations', 'dynamic_fields.field_validation_id', 'field_validations.id')
                        ->where('dynamic_fields.id', $singleFormData->id)
                        ->where('dynamic_fields.status','active')
                        ->where('dg.status','active')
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
                }
            }
            $request->merge($additionalRequest);

            $array['academic']   =   'required';
            $finalArray = array_merge( $array,$keyValues);

            $request->validate($finalArray);

            $neededFormData = $request->except(['department', 'clas', '_token']);

            $point_secured  =   null;



            //form selection criteria == academic start
            //if ($pre_form_detail->selection_criteria=="academic"){
            $points =   PreAdmissionFormAcademicPoint::where('pre_admission_form_id',$form_id)->get(['start','end','points']);
            //$point_secured   =   0;
            $percentages    =   $request->preaca['per'];
            foreach ($percentages as $key=>$sinPer){
                if ($sinPer<>"") {
                    if (is_numeric($sinPer)) {
                        foreach ($points as $ptn) {
                            if (($sinPer >= $ptn->start) && ($sinPer <= $ptn->end)) {
                                $point_secured += $ptn->points;
                            }
                        }
                    }
                    $applicantAcademic = new PreAdmissionFormApplicantAcademic;
                    $applicantAcademic->pre_admission_id = $id;
                    if (is_numeric($key)) {
                        $applicantAcademic->p_a_f_a_id = $key;
                    } else {
                        //other
                        $applicantAcademic->p_a_f_a_id = null;
                    }
                    $applicantAcademic->board_university = $request->preaca['board'][$key];
//                    dd($request->preaca['year'][$key]);
                    if ( preg_match("/^[0-9]{4}$/" ,$request->preaca['year'][$key])) {
                        $applicantAcademic->passing_year = $request->preaca['year'][$key] . '-01-01';
                    }
                    else{
                        DB::rollBack();
                        return redirect()->back()->with('error',"Invalid Year of passing");
                    }
                    $applicantAcademic->percentage = $sinPer;
                    $applicantAcademic->institute = $request->preaca['inst'][$key];
                    $image_unique_id = null;
                    if ($request->preaca['attachment'][$key] <> "") {
                        $mypath = Storage::putFile('public/pre-admission/prev-academic', $request->preaca['attachment'][$key]);
                        $image_unique_id = explode('/', trim($mypath, '/'))[3];
                    }
                    $applicantAcademic->image = $image_unique_id;
                    $applicantAcademic->save();
                }
            }
            //}
            //form selection criteria == academic end

            foreach ($neededFormData as $key => $value) {
                if (($key <> "section")&&(is_numeric($key))) {
                    //dd($value);
                    $a = $key;
                    if (!is_array($value)) {
                        $dataValue = new PreAdmissionValueData;
                        $dataValue->pre_admission_id    =   $id;
                        $dataValue->dynamic_field_id    =   $key;
                        if ($request->hasFile($key)){
                            $mypath = Storage::putFile('public/pre-admission/photos', $request->$key);
                            $image_unique_id = explode('/', trim($mypath, '/'))[3];
                            $dataValue->value = $image_unique_id;
                        }
                        else{
                            $dataValue->value = $value;
                        }
                        $dataValue->save();
                    } elseif (is_array($value)) {
                        foreach ($value as $k => $v) {
                            if ($v <> null) {
                                $dataValue = new PreAdmissionValueData;
                                $dataValue->pre_admission_id    =   $id;
                                $dataValue->dynamic_field_id    =   $a;
                                $dataValue->value               =   $v;
                                $dataValue->save();
                            }
                        }
                    }
                }
            }

            //selected course start
            if ($request->exists('academic')){
                foreach ($request->academic as $sinAca){
                    $applicantApplicable  =   new PreAdmissionFormApplicableApplicant;
                    $applicantApplicable->pre_adm_id    =   $id;
                    $applicantApplicable->p_a_f_app_id  =   $sinAca;
                    $applicantApplicable->save();
                }
            }
            //selected course end
            //services start
            if ($request->exists('services')){
                foreach ($request->services as $serviceId){
                    $applicantService   =   new PreAdmissionFormServiceApplicant;
                    $applicantService->pre_admission_id    =   $id;
                    $applicantService->p_a_f_s_id    =   $serviceId;
                    $applicantService->save();
                }
            }
            //services end
            //extra start
            if ($request->exists('extra')){
                $extra_name =   $request->extra['name'];
                foreach ($extra_name as $key=>$sinName){
                    $point_secured  +=  $pre_form_detail->extra_activity_point;
                    $applicantExtraActivity =   new PreAdmissionFormApplicantExtraActivity;
                    $applicantExtraActivity->pre_adm_id     =   $id;
                    $applicantExtraActivity->p_a_f_id       =   $form_id;
                    $applicantExtraActivity->activity_name  =   $sinName;
                    $applicantExtraActivity->description    =   $request->extra['description'][$key];
                    $image_unique_id    =   null;
                    if ($request->extra['attachment'][$key]) {
                        $mypath = Storage::putFile('public/pre-admission/extra-activities', $request->extra['attachment'][$key]);
                        $image_unique_id = explode('/', trim($mypath, '/'))[3];
                    }
                    $applicantExtraActivity->image          =   $image_unique_id;
                    $applicantExtraActivity->save();
                }
            }
            //extra end


            $preAdmNo->points_secured       =   $point_secured;
            $preAdmNo->fin_fee_dis_id       =   $request->discount_type;
            $preAdmNo->update();

            //invoice start
            $fees   =   PreAdmissionFormFees::where([
                'pre_admission_form_id' =>  $form_id
            ])->get();
            foreach ($fees as $fee){
                $sinFee    =   FinanceFee::findOrFail($fee->finance_fees_id);
                //dd($sinFee);
                if (!FinanceInvoice::where([
                    'fees_id'   =>  $fee->finance_fees_id,
                    'type'      =>  "pre-admission",
                    'type_id'   =>  $id
                ])->exists()) {
                    // new invoice
                    $dy_invoice_id =   MyHelper::invoiceIdForAll();
                    //dd($dy_invoice_id);
                    $newInvoice = new FinanceInvoice;
                    $newInvoice->fees_id        =   $fee->finance_fees_id;
                    $newInvoice->invoice_id     =   $dy_invoice_id;
                    $newInvoice->type           =   "pre-admission";
                    $newInvoice->type_id        =   $id;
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

            //invoice end

            DB::commit();
            return Redirect()->back()->with('success', "Form submitted successfully with unique id: $preAdmNo->pre_admission_no");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }


//    public function saveNewPreAdmission(Request $request){
//        //dd($request->all());
//        $request->validate([
//            'form_id'   =>  'required'
//            //'form_id'   =>  'required|exists:pre_admission_forms,id'
//        ]);
//        DB::beginTransaction();
//        try{
//            $form_id    =   Hashids::decode($request->form_id)[0];
//            $pre_form_detail    =   PreAdmissionForm::findOrFail($form_id);
//            $keyValues          =   [];
//            $additionalRequest  =   [];
//
//            $groupType = GroupType::where('group_type', 'Pre-Admission')->first();
//
//            $df = DB::table('dynamic_fields')
//                ->join('dynamic_groups', 'dynamic_fields.dynamic_group_id', 'dynamic_groups.id')
//                //->where('dynamic_groups.group_type_id',$groupType->id)
//                ->where([
//                    'dynamic_groups.group_type_id'  =>  $groupType->id,
//                    'dynamic_groups.deleted_at'     =>  null,
//                    'dynamic_fields.deleted_at'     =>  null,
//                    'dynamic_fields.status'         =>  "active",
//                    'dynamic_groups.status'         =>  "active",
//                ])
//                /*->where('dynamic_groups.status',"active")
//                ->where('dynamic_fields.status','active')*/
//                ->select('dynamic_fields.id','dynamic_fields.label_name')
//                ->get();
//
//            foreach ($df as $singleFormData) {
//                //check if exists in dynamic field
//                $validationRules = "";
//                if (DynamicField::where('id', $singleFormData->id)->exists()) {
//                    //find All the field rules
//
//                    $fieldRules = DB::table('dynamic_groups as dg')
//                        ->join('dynamic_fields', 'dynamic_fields.dynamic_group_id', 'dg.id')
//                        ->join('field_rules', 'dynamic_fields.field_rule_id', 'field_rules.id')
//                        ->where('dynamic_fields.id', $singleFormData->id)
//                        ->where('dynamic_fields.status','active')
//                        ->where('dg.status','active')
//                        ->where('dynamic_fields.field_rule_id', '<>', NULL)
//                        ->first();
//
//                    if ($fieldRules) {
//                        $value = $fieldRules->rule_type;
//                        if ($value == "date") {
//                            $validationRules = 'date';
//                        } elseif ($value == "number") {
//                            $validationRules = 'numeric';
//                        } elseif ($value == "text") {
//                            $validationRules = 'regex:/^[a-zA-Z0-9\s]+$/';
//                        } elseif ($value == "password") {
//                            $validationRules = 'alpha_num';
//                        } elseif ($value == "email") {
//                            $validationRules = 'email';
//                        }
//                    }
//
//                    //check for field validations
//                    $fieldValidations =  DB::table('dynamic_groups as dg')
//                        ->join('dynamic_fields', 'dynamic_fields.dynamic_group_id', 'dg.id')
//                        ->join('field_validations', 'dynamic_fields.field_validation_id', 'field_validations.id')
//                        ->where('dynamic_fields.id', $singleFormData->id)
//                        ->where('dynamic_fields.status','active')
//                        ->where('dg.status','active')
//                        ->first();
//
//                    if ($fieldValidations) {
//                        if ($fieldValidations->validator_name == "required") {
//                            if ($validationRules == "") {
//                                $validationRules = 'required';
//                            } else {
//                                $validationRules .= '|required';
//                            }
//                        }elseif ($fieldValidations->validator_name == "optional"){
//                            $validationRules = '';
//                        }
//                    }
//                    $mx = $singleFormData->id;
//
//                    $additionalRequest[$singleFormData->label_name] = $request->$mx;
//                    $keyValues[$singleFormData->label_name]         = $validationRules;
//                }
//            }
//            $request->merge($additionalRequest);
//
//            $array['academic']   =   'required';
//            //$array2['clas']         =   'required|exists:classes,id';
//            //$array3['section']      =   'required|exists:sections,id';
//            $finalArray = array_merge( $array,$keyValues);
//
//            //$finalArray = $keyValues;
//
//            $request->validate($finalArray);
//
//            $neededFormData = $request->except(['department', 'clas', '_token']);
//
//
//            $point_secured  =   null;
//
//            //dd($neededFormData);
//            $preAdmission = new PreAdmissionSubmission;
//            $preAdmission->acc_session_id = $pre_form_detail->acc_session_id;
//            $preAdmission->p_a_f_id       = $form_id;
//            $preAdmission->save();
//            $id = $preAdmission->id;
//
//            //form selection criteria == academic start
//            //if ($pre_form_detail->selection_criteria=="academic"){
//            $points =   PreAdmissionFormAcademicPoint::where('pre_admission_form_id',$form_id)->get(['start','end','points']);
//            $point_secured   =   0;
//            $percentages    =   $request->preaca['per'];
//            foreach ($percentages as $key=>$sinPer){
//                if ($sinPer<>"") {
//                    if (is_numeric($sinPer)) {
//                        foreach ($points as $ptn) {
//                            if (($sinPer >= $ptn->start) && ($sinPer <= $ptn->end)) {
//                                $point_secured += $ptn->points;
//                            }
//                        }
//                    }
//                    $applicantAcademic = new PreAdmissionFormApplicantAcademic;
//                    $applicantAcademic->pre_admission_id = $id;
//                    if (is_numeric($key)) {
//                        $applicantAcademic->p_a_f_a_id = $key;
//                    } else {
//                        //other
//                        $applicantAcademic->p_a_f_a_id = null;
//                    }
//                    $applicantAcademic->board_university = $request->preaca['board'][$key];
//                    $applicantAcademic->passing_year = Carbon::parse($request->preaca['year'][$key])->format('Y-m-d');
//                    $applicantAcademic->percentage = $sinPer;
//                    $applicantAcademic->institute = $request->preaca['inst'][$key];
//                    $image_unique_id = null;
//                    if ($request->preaca['attachment'][$key] <> "") {
//                        $mypath = Storage::putFile('public/pre-admission/prev-academic', $request->preaca['attachment'][$key]);
//                        $image_unique_id = explode('/', trim($mypath, '/'))[3];
//                    }
//                    $applicantAcademic->image = $image_unique_id;
//                    $applicantAcademic->save();
//                }
//            }
//            //}
//            //form selection criteria == academic end
//
//            foreach ($neededFormData as $key => $value) {
//                if (($key <> "section")&&(is_numeric($key))) {
//                    //dd($value);
//                    $a = $key;
//                    if (!is_array($value)) {
//                        $dataValue = new PreAdmissionValueData;
//                        $dataValue->pre_admission_id    =   $id;
//                        $dataValue->dynamic_field_id    =   $key;
//                        if ($request->hasFile($key)){
//                            $mypath = Storage::putFile('public/pre-admission/photos', $request->$key);
//                            $image_unique_id = explode('/', trim($mypath, '/'))[3];
//                            $dataValue->value = $image_unique_id;
//                        }
//                        else{
//                            $dataValue->value = $value;
//                        }
//                        $dataValue->save();
//                    } elseif (is_array($value)) {
//                        foreach ($value as $k => $v) {
//                            if ($v <> null) {
//                                $dataValue = new PreAdmissionValueData;
//                                $dataValue->pre_admission_id    =   $id;
//                                $dataValue->dynamic_field_id    =   $a;
//                                $dataValue->value               =   $v;
//                                $dataValue->save();
//                            }
//                        }
//                    }
//                }
//            }
//
//            //selected course start
//            if ($request->exists('academic')){
//                foreach ($request->academic as $sinAca){
//                    $applicantApplicable  =   new PreAdmissionFormApplicableApplicant;
//                    $applicantApplicable->pre_adm_id    =   $id;
//                    $applicantApplicable->p_a_f_app_id  =   $sinAca;
//                    $applicantApplicable->save();
//                }
//            }
//            //selected course end
//            //services start
//            if ($request->exists('services')){
//                foreach ($request->services as $serviceId){
//                    $applicantService   =   new PreAdmissionFormServiceApplicant;
//                    $applicantService->pre_admission_id    =   $id;
//                    $applicantService->p_a_f_s_id    =   $serviceId;
//                    $applicantService->save();
//                }
//            }
//            //services end
//            //extra start
//            if ($request->exists('extra')){
//                $extra_name =   $request->extra['name'];
//                foreach ($extra_name as $key=>$sinName){
//                    $point_secured  +=  $pre_form_detail->extra_activity_point;
//                    $applicantExtraActivity =   new PreAdmissionFormApplicantExtraActivity;
//                    $applicantExtraActivity->pre_adm_id     =   $id;
//                    $applicantExtraActivity->p_a_f_id       =   $form_id;
//                    $applicantExtraActivity->activity_name  =   $sinName;
//                    $applicantExtraActivity->description    =   $request->extra['description'][$key];
//                    $image_unique_id    =   null;
//                    if ($request->extra['attachment'][$key]) {
//                        $mypath = Storage::putFile('public/pre-admission/extra-activities', $request->extra['attachment'][$key]);
//                        $image_unique_id = explode('/', trim($mypath, '/'))[3];
//                    }
//                    $applicantExtraActivity->image          =   $image_unique_id;
//                    $applicantExtraActivity->save();
//                }
//            }
//            //extra end
//
//            $preAdmNo = PreAdmissionSubmission::findOrFail($id);
//            $preAdmNo->points_secured       =   $point_secured;
//            $preAdmNo->pre_admission_no     =   MyHelper::transactionId('preadmission',5);
////            $preAdmNo->pre_admission_no     =   "pre_admission_no_" . $id;
//            $preAdmNo->update();
//
//            //login details
//            $phoneNoDFid=DB::table('dynamic_groups as dg')
//                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
//                ->where([
//                    'dg.group_type_id'  =>  $groupType->id,
//                    'df.field_id'       =>  'parent_phone'
//                    //'df.field_id'       =>  'pre_phone'
//                ])
//                ->select('df.id')
//                ->first();
//            $phoneNumber=DB::table('pre_admission_submissions as pas')
//                ->join('pre_admission_value_datas as pavd','pas.id','=','pavd.pre_admission_id')
//                ->where([
//                    'pavd.dynamic_field_id'  =>  $phoneNoDFid->id,
//                    'pavd.pre_admission_id'  =>  $id
//                ])
//                ->select('pas.id','pavd.value')
//                ->first();
//
//            $username       =  $phoneNumber->value;
//            $user_type      =  "pre-admission";
//            $prefix_username   =  $username;
//            //$prefix_username   =  $user_type."_".$username;
//            if (Login::where('username','=',$prefix_username)->exists()){
//                DB::rollBack();
//                return Redirect()->back()->with('error', 'Username already exist');
//            }
//            $newLogin   =   new Login;
//            $newLogin->username   = $preAdmNo->pre_admission_no;
//            $newLogin->password   = bcrypt($preAdmNo->pre_admission_no);
//            $newLogin->unique_id  = $preAdmNo->pre_admission_no;
////            $newLogin->unique_id  = MyHelper::uniqueIdForAll("pre-admission");
//            $newLogin->user_type  = $user_type;
//            $newLogin->user_id    = $id;
//            $newLogin->save();
//
//            //assign pre-admission role
//            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
//            $newLogin->assignRole("Pre-Admission");
//
//            /*Session::flush('parent_mobile');
//            Session::flush('parent_mobile_otp');*/
//
//            DB::commit();
//            return Redirect()->back()->with('success', "Form submitted successfully with unique id: $preAdmNo->pre_admission_no");
//        }
//        catch (\Exception $e){
//            DB::rollBack();
//            return redirect()->back()->with('error',$e->getMessage());
//        }
//    }

    //method to display dynamic form
    public function displayDynamicFields($hfid=null)
    {
        /*$redirect    =   false;
        if (!Session::exists('parent_mobile')&&($hfid==null)) {}
        elseif (Session::exists('parent_mobile')&&($hfid<>null)){}
        else{
            return redirect()->back()->with('error','Please verify parent mobile number.');
        }*/
//        dd('aa');
                /*if (Auth::user()->user_type!=="super_admin") {
                    if (!Session::exists('parent_mobile')) {
                        return redirect()->route('display-public-instructions', [$hfid])->with('error', 'Please verify parent mobile number.');
                    }
                }*/
        /*elseif (!Auth::check()&&!Session::exists('parent_mobile')){
            return redirect()->route('display-public-instructions',[$hfid])->with('error','Please verify parent mobile number.');
//            return redirect()->back()->with('error','Please verify parent mobile number.');
        }*/

        try {
            $demo = true;
            $title = "Demo Form Name";
            $academics = null;
            $services = null;
            $admission = [];
            $form_detail = null;
            if (!$hfid == null) {
                $fid = Hashids::decode($hfid)[0];
                $demo = false;
                $form_detail = PreAdmissionForm::findOrFail($fid);
                //redirect if last date exceed or status over
                if (Carbon::now()->gt($form_detail->last_date)) {
                    Session::flush('parent_mobile');
                    Session::flush('parent_mobile_otp');
                    Auth::logout();
                    Session::remove('password_hash');
                    return redirect()->back()->with('error', "Form duration over");
                }
                $title = $form_detail->form_name;
                $academics = PreAdmissionFormAcademic::where('pre_admission_form_id', $fid)->get();
                $services = PreAdmissionFormService::where('pre_admission_form_id', $fid)->get();
                //admission aca

                $classes = DB::table('classes as cls')
                    ->join('pre_admission_form_applicables as pafm', 'cls.id', '=', 'pafm.type_id')
                    ->where([
                        ['pafm.pre_admission_form_id', $fid],
//                        ['cls.type', 'school'],
//                        ['cls.type_id', null],
                        ['cls.status', "active"],
                        ['cls.deleted_at', null],
                        ['pafm.deleted_at', null],
                        ['pafm.type', "class"],
                    ])
                    ->select(['cls.type as type', 'pafm.id as admission_id', 'cls.name as admission_name', 'cls.code'])
                    ->orderBy('cls.name', 'ASC')
                    ->get();
                foreach ($classes as $key => $cls) {
                    $classes[$key]->type = 'class';
                    $classes[$key]->admission_name = $cls->admission_name . ' (' . $cls->code . ')';
                }

                $courses = DB::table('academic_courses as course')
                    ->join('pre_admission_form_applicables as pafm', 'course.id', '=', 'pafm.type_id')
                    ->where([
                        ['pafm.pre_admission_form_id', $fid],
                        ['course.has_specialization', 0],
                        ['course.status', "active"],
                        ['course.deleted_at', null],
                        ['pafm.deleted_at', null],
                        ['pafm.type', "course"],
                    ])
                    ->select(['course.name as admission_name', 'course.short_code', 'pafm.id as admission_id'])
                    ->orderBy('course.name', 'ASC')
                    ->get();
                foreach ($courses as $key => $course) {
                    $courses[$key]->type = 'course';
                    $courses[$key]->admission_name = $course->admission_name . ' (' . $course->short_code . ')';
                }

                $specializations = DB::table('academic_courses as course')
                    ->join('academic_specializations as special', 'course.id', '=', 'special.course_id')
                    ->join('pre_admission_form_applicables as pafm', 'special.id', '=', 'pafm.type_id')
                    ->where([
                        ['pafm.pre_admission_form_id', $fid],
                        ['course.has_specialization', 1],
                        ['course.status', "active"],
                        ['special.status', "active"],
                        ['course.deleted_at', null],
                        ['special.deleted_at', null],
                        ['pafm.deleted_at', null],
                        ['pafm.type', "specialization"],
                    ])
                    ->select(['special.name as admission_name', 'special.short_code as special_short_code', 'course.name as course_name', 'course.short_code as course_short_code', 'pafm.id as admission_id'])
                    ->orderBy('special.name', 'ASC')
                    ->get();

                foreach ($specializations as $key => $special) {
                    $specializations[$key]->type = 'specialization';
                    $specializations[$key]->admission_name = $special->admission_name . ' (' . $special->special_short_code . ')[' . $special->course_short_code . ']';
                }
                //dd($session_specialization);
                //dd($session_school_classes,$session_course,$session_specialization);
                $admission = $classes->merge($courses)->merge($specializations);
                //dd($admission);
            }
            //dd($services);

            $allClasses = Clas::where([
                ['status', 'active'],
            ])->orderBy('name', 'asc')->get();

        //    dd($preAdmissionForm);
            //$allDept        =   Department::orderBy('name', 'asc')->get();

            $groupType = GroupType::where('group_type', "pre-admission")->first();
            $fieldType = FieldType::all();
            $fieldRule = FieldRule::all();
            $fieldOptions = FieldOption::all();
            $options = FieldOption::all();

            $dynamicField = DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                ->where([
                    'dynamic_groups.group_type_id' => $groupType->id,
                    'dynamic_groups.status' => "active",
                    'df.status' => "active",
                    'dynamic_groups.deleted_at' => null,
                    'df.deleted_at' => null,
                    'field_types.deleted_at' =>  null,
                    'field_rules.deleted_at'    =>  null,
                    'field_validations.deleted_at'    =>  null,
                ])
                //->where('df.map_to_student','<>',null)
                ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type', 'df.field_id','df.char_limit','df.otp_validation')
                ->orderBy('df.position', 'ASC')
                ->get();

            $allDynamicField = DB::table('dynamic_fields as df')
                ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
                ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
                ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
                ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
                ->where([
                    'dynamic_groups.group_type_id' => $groupType->id,
                    'dynamic_groups.status' => "active",
                    'df.status' => "active",
                    'dynamic_groups.deleted_at' => null,
                    'df.deleted_at' => null,
                    'field_types.deleted_at' =>  null,
                    'field_rules.deleted_at'    =>  null,
                    'field_validations.deleted_at'    =>  null,
                ])
                //->where('df.map_to_student','<>',null)
                ->select('field_rules.rule_type', 'field_validations.validator_name', 'df.field_rule_id', 'df.field_validation_id', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type', 'df.field_id','df.char_limit','df.otp_validation')
                ->orderBy('df.position', 'ASC')
                ->get();

            $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
                'group_type_id' => $groupType->id,
                'status' => 'active',
                'deleted_at' => null,
            ])->get();
            $fieldValidation = FieldValidation::all();

            $allCourses = AcademicCourse::where([['status', 'active']])->orderBy('name', 'asc')->get();

            $allInvoices    =   [];
            $myMultiPayment =   [];
            $allFinanceAccount  =   [];
            $unique_id  =   '';
            $current_data = Carbon::now()->format('Y-m-d');
            $account_id_selected = 1;
            $submitted  =   false;
            if (Auth::user()->user_type=="pre-admission") {
                $submission_id = Auth::user()->user_id;
                $preAdmNo = PreAdmissionSubmission::findOrFail($submission_id);
             //   dd($preAdmNo);
                if (PreAdmissionValueData::where([
                    'pre_admission_id' => $preAdmNo->id
                ])->exists()) {
                    $submitted = true;
                    $unique_id     =  $preAdmNo->pre_admission_no;
                }

                $allInvoices = DB::table('academic_sessions as acc_sess')
                    ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                    ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                    ->where([
                        'ff.deleted_at' => null,
                        'fi.deleted_at' => null,
                        'fi.type' => "pre-admission",
                        'fi.type_id' => $submission_id,
                        'ff.acc_session_id' => $this->currentSessionId,
                    ])
                    ->orderBy('ff.invoice_date', "DESC")
//                            ->select('*')
                    ->get();
                foreach ($allInvoices as $key => $sinInv) {
                    $invoiceItems = DB::table('finance_invoices as inv')
                        ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                        ->where([
                            'inv.id' => $sinInv->id,
                            'inv.deleted_at' => null,
                            'item.deleted_at' => null,
                        ])
                        ->sum(DB::raw('qty * rate'));
                    $allInvoices[$key]->items_total = $invoiceItems;
                    $invoice_discount = 0;

                    $invoice_discounts = DB::table('finance_invoices as inv')
                        ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                        ->where([
                            'inv.id' => $sinInv->id,
                            'inv.deleted_at' => null,
                            'item.deleted_at' => null,
                        ])
                        ->get(['*', 'item.id as item_id']);
//            dd($invoice_discounts);
                    $inside_item_discount = false;
                    foreach ($invoice_discounts as $kk => $sinItem) {
//                dd($sinItem);
                        $item_all_dis = 0;
                        $after_all_discount = $sinItem->qty * $sinItem->rate;
                        if ($sinItem->dis_type == "percentage") {
                            $inside_item_discount = true;
                            $aaa = (($sinItem->discount / 100) * $after_all_discount);
                            $after_all_discount = $after_all_discount - $aaa;
                            $invoice_discount += $aaa;
                        } elseif ($sinItem->dis_type == "amount") {
                            $inside_item_discount = true;
                            $after_all_discount = $after_all_discount - $sinItem->discount;
                            $invoice_discount += $sinItem->discount;
                        } else {
                        }
//                dd($after_all_discount);
                        if (!$inside_item_discount) {
                            if ($sinInv->discount_qty <> null) {
                                if ($sinInv->discount_label == "amount") {
                                    $item_all_dis = $sinInv->discount_qty;
                                } else {
                                    $item_all_dis = ($sinInv->discount_qty / 100) * $after_all_discount;
                                }
                                $after_all_discount -= $item_all_dis;
                            }
                        }
                        $fees_item_id = FinanceFeeItem::where([
                            'fees_id' => $sinItem->fees_id,
                            'item_name' => $sinItem->item_name,
                            'item_description' => $sinItem->item_description
                        ])
                            ->first();
//                dd($sinItem,$fees_item_id);
                        if ($fees_item_id) {
                            if (FinanceFeesItemsDiscount::where([
                                'item_id' => $fees_item_id->id
                            ])->exists()) {
//                        dd('bb');
                                $item_discount = DB::table('finance_fees_discounts as ffd')
                                    ->join('finance_fees_items_discounts as ffid', 'ffd.id', '=', 'ffid.discount_id')
                                    ->where([
                                        'ffid.item_id' => $fees_item_id->id
                                    ])->get(['*']);
//                    dd($item_discount);
                                $abi_item_single_discount = 0;


//                        ->sum('ffd.percentage');
//                    dd($item_discount);
                                $itm_discount = ($abi_item_single_discount / 100) * $after_all_discount;
                                $invoice_discount += $itm_discount;
                                $invoice_discount += $item_all_dis;
                            }
                        }
//                dd($sinItem);
                    }
//            dd($invoice_discount);
                    $allInvoices[$key]->discount_amount = $invoice_discount;
                    $allTax = FinanceInvoiceItemTax::where([
                        'invoice_id' => $sinInv->id
                    ])->sum('tax_rate');
                    $allInvoices[$key]->tax_amount = round((($sinInv->tot_amount - ($sinInv->tot_amount / (1 + ($allTax / 100))))), 2);
//            dd($allInvoices);
                }


                //start multi payment
                $myMultiPayment = Multipayment::where([
                    'depositor_id' => Auth::id(),
                    'status' => "paid"
                ])->orderBy('created_at', 'DESC')->get(['id', 'created_at', 'transaction_id']);
                foreach ($myMultiPayment as $key => $SinMulti) {
                    $invoice_ids = MultipaymentInvoice::where('multipayment_id', $SinMulti->id)->get(['invoice_id']);
                    $tot = 0;
                    $paid = 0;
                    $fee_detail = [];
                    $first_payment_date = "";
                    foreach ($invoice_ids as $key1 => $singleInvoice) {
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
                    }
                    $myMultiPayment[$key]->total = $tot;
                    $myMultiPayment[$key]->paid = $paid;
                    $myMultiPayment[$key]->fees_detail = $fee_detail;
                    $myMultiPayment[$key]->payment_date = $first_payment_date;
                }
//            dd($myMultiPayment);
                //end multi payment
                $allFinanceAccount = FinanceAccount::where('status', '=', 'active')->orderBy('account_name', 'ASC')->get();

                $my_fin_id = FinanceAccount::where([
                    'online' => 0,
                    'status' => 'active'
                ])->first();
                if ($my_fin_id) {
                    $account_id_selected = $my_fin_id->id;
                } else {
                    $account_id_selected = 1;
                }

                $preAdmissionForm =   MyHelper::singleUserDetail($preAdmNo->id,'pre-admission',$this->currentSessionId);
                $admissionNo = PreAdmissionSubmission::where(['id' => $preAdmNo->id])->first();
            }
            $finance_fees_discount  =   FinanceFeesDiscount::where([
                'status'    =>  "active",
            ])->get(['id','name','short_code','percentage','type']);
            $details = DB::table('pre_admission_value_datas as pavd')
                ->join('dynamic_fields as df', 'df.id', 'pavd.dynamic_field_id')
                ->join('dynamic_groups as dg', 'df.dynamic_group_id', 'dg.id')
                ->join('field_types as ft', 'df.field_type_id', 'ft.id')
                ->leftjoin('field_options as fo', 'fo.id', 'pavd.value')
                ->leftjoin('field_rules as fr', 'fr.id', 'df.field_rule_id')
                /*->where('pavd.pre_admission_id', '=', $id)
                ->where('pavd.deleted_at', '=', null)*/
                ->where([
                    'pavd.pre_admission_id' =>  $submission_id,
                    'pavd.deleted_at'       =>  null,
                    'df.deleted_at'         =>  null,
                    'dg.deleted_at'         =>  null
                ])
                //->select('df.dynamic_group_id','df.label_name', 'fo.option_name', 'pavd.value','df.id as dfid')
                ->select('df.dynamic_group_id','df.label_name','fo.id as foid','ft.field_type as ftype','fr.rule_type','pavd.value','df.id as dfid')
                ->get();
            //dd($details);
            //dynamic group & dynamic field join

            $myAdm  =   [];

            /*$admission  =   DB::table('pre_admission_form_applicables as applicable')
                ->join('pre_admission_form_applicable_applicants as applicant','applicable.id','applicant.p_a_f_app_id')
                ->where([
                    ['applicant.pre_adm_id',$submission_id],
                    ['applicable.pre_admission_form_id',$preAdmNo->p_a_f_id],
                ])
                ->select('applicable.type','applicable.type_id')
                ->get();

            foreach ($admission as $sinAdm){
                if ($sinAdm->type=="class"){
                    $single = Clas::findOrFail($sinAdm->type_id,['code']);

                }
                elseif ($sinAdm->type=="course"){
                    $single = AcademicCourse::findOrFail($sinAdm->type_id,['short_code as code']);
                }
                elseif ($sinAdm->type=="specialization"){
                    $single = AcademicSpecialization::findOrFail($sinAdm->type_id,['short_code as code']);
                }
                else{}
                $myAdm[]    =   $single->code;
            }*/

            $dynamic_adm_enable =   false;
            $dynamic_adm_no =   "";
            $dynamic_adm_no_id =   "";
            $dynamic_adm_no_setting =   AdmissionNoDynamic::first();
            if ($dynamic_adm_no_setting){
                if ($dynamic_adm_no_setting->enable==1){
                    $dynamic_adm_no_id= $dynamic_adm_no_setting->dy_field_id;
                    $dynamic_adm_enable =   true;
                    if ($dynamic_adm_no_setting->last_used_no==null){
//                    $dynamic_adm_no =   $dynamic_adm_no_setting->prefix."".$dynamic_adm_no_setting->start_no;
                        $dynamic_adm_no =   MyHelper::dynamicAdmissionNo( $dynamic_adm_no_setting->prefix,$dynamic_adm_no_setting->start_no);
                    }
                    else{
                        $dynamic_adm_no =   MyHelper::dynamicAdmissionNo( $dynamic_adm_no_setting->prefix,$dynamic_adm_no_setting->last_used_no);
                    }
                }

            }

            $data = [
                'form_detail' => $form_detail,
                'fid' => $hfid,
                'demo' => $demo,
                'title' => $title,
                'academics' => $academics,
                'services' => $services,
                'admission' => $admission,
                'groupType' => $groupType,
                'fieldType' => $fieldType,
                'fieldRule' => $fieldRule,
                'dynamicField' => $dynamicField,
                'allDynamicField' => $allDynamicField,
                'dynamicGroup' => $dynamicGroup,
                'fieldValidation' => $fieldValidation,
                'fieldOptions' => $fieldOptions,
                'options' => $options,
                'submitted'     =>  $submitted,
                'allInvoices'   =>  $allInvoices,
                'myMultiPayment'    =>  $myMultiPayment,
                'allFinanceAccount' =>  $allFinanceAccount,
                'unique_id'     =>  $unique_id,
                'current_data'  =>  $current_data,
                'account_id_selected'   =>  $account_id_selected,
                'finance_fees_discount' =>  $finance_fees_discount,
                'preAdmissionForm'      =>  $preAdmissionForm,
                'admissionNo'      =>  $admissionNo,
                'preAdmNo'      =>  $preAdmNo,
                'details'      =>  $details,
                'myAdm'      =>  $myAdm,
                'dynamic_adm_no_id' =>  $dynamic_adm_no_id,
                'dynamic_adm_enable'    =>  $dynamic_adm_enable,
                'dynamic_adm_no'    =>  $dynamic_adm_no,
                'my_field_id_check'    =>  null,

            ];
            /* return view('pre-admission.display', [
                //'allDept'       =>  $allDept,
                'allClasses' => $allClasses,
                'allCourses' => $allCourses,
            ])->with($data);*/

            return view('pre-admission.display_new', [
                //'allDept'       =>  $allDept,
                'allClasses' => $allClasses,
                'allCourses' => $allCourses,
            ])->with($data);
        }
        catch (\Exception $e) {
            return $e->getMessage();
        }

    }

    //method to sort dynamic fields
    public function sortDynamicFields1(Request $request){
        if ($request->exists('positions')){
            foreach ($request->positions as $position) {
                $index          =      $position[0];
                $newPosition    =      $position[1];

                $df     =   DynamicField::where('id', $index)->first();
                $df->position   =    $newPosition;
                $df->save();
            }
            return response()->json($df);
        }
        return response()->json();
    }

    //method to sort dynamic groups
    public function sortDynamicGroups1(Request $request){
        $i         =    0;
        $positions =    $request->pos;
        $positions =    explode(",", $positions);
        foreach ($positions as $position) {
            $i++;
            $pos = substr($position, 10);

            $dynamicGroupPosition       =   DynamicGroup::findOrFail($pos);
            $dynamicGroupPosition->position     =   $i;
            $dynamicGroupPosition->save();
        }
        return response()->json();
    }

    //method to manage pre admission dynamic fields
    public function getManageStudentView(){
        $groupType      = GroupType::where('group_type', "pre-admission")->first();
        $fieldType      = FieldType::all();
        $fieldRule      = FieldRule::all();
        $fieldOptions   = FieldOption::all();

        //begin: map pre admission to student
        $studentGroupType = GroupType::where('group_type', "student")->first();
        $studentSelectedDynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->where([
                'dynamic_groups.group_type_id'  =>  $studentGroupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",
            ])
            ->select('df.id','df.label_name','df.map_to_student')
            ->get();
        /*$studentDynamicField    =   DB::select('select df.id,df.label_name from dynamic_fields as df join dynamic_groups as dg on df.dynamic_group_id = dg.id where dg.group_type_id=:grTypeID and dg.deleted_at=null and df.deleted_at=null and dg.status="active" and df.status="active" and df.id not in(select df.map_to_student from dynamic_fields as df where map_to_student in(select df.id from dynamic_fields as df join dynamic_groups as dg on df.dynamic_group_id = dg.id where dg.group_type_id=:grTypeID))',['grTypeID'=>$studentGroupType->id]);*/

//        dd(DB::table('dynamic_fields')->where('map_to_student','<>',null)->pluck('map_to_student'));
        $studentDynamicField   =   DB::table('dynamic_fields as df')
            ->join('dynamic_groups as dg', 'df.dynamic_group_id', '=', 'dg.id')
            ->join('group_types as gt', 'dg.group_type_id', '=', 'gt.id')
            ->where([
//                'gt.id'  =>  1,
                'gt.id'  =>  $studentGroupType->id,
                'gt.deleted_at'     =>  null,
                'dg.deleted_at'     =>  null,
                'df.deleted_at'          =>  null,
                'df.status'          =>  "active",
                'dg.status'          =>  "active",
            ])
            ->whereNotIn('df.id', DB::table('dynamic_fields')->where('map_to_student','<>',null)->pluck('map_to_student'))
            ->select('df.id','df.label_name','df.map_to_student')
//            ->select('df.id','df.label_name')
                ->orderBy('df.label_name','ASC')
            ->get();


        //end:map pre admission to student
        //dd($studentDynamicField);

        $dynamicField = DB::table('dynamic_fields as df')
            ->join('dynamic_groups', 'df.dynamic_group_id', '=', 'dynamic_groups.id')
            ->join('field_types', 'df.field_type_id', '=', 'field_types.id')
            ->leftjoin('field_rules', 'df.field_rule_id', '=', 'field_rules.id')
            ->join('field_validations', 'df.field_validation_id', '=', 'field_validations.id')
            ->where([
                'dynamic_groups.group_type_id'  =>  $groupType->id,
                'dynamic_groups.deleted_at'     =>  null,
                'df.deleted_at'                 =>  null,
                /*'df.status'                     =>  "active",
                'dynamic_groups.status'         =>  "active",*/
            ])
            ->select('field_validations.validator_name', 'df.position', 'df.field_rule_id', 'df.field_validation_id','df.map_to_student', 'df.label_name', 'df.id', 'df.dynamic_group_id', 'df.deletable', 'field_types.field_type','df.field_id','df.status','df.char_limit','field_rules.rule_type','df.otp_validation')
            ->orderBy('df.position', 'ASC')
            ->get();

        //$dynamicField=DynamicField::all();
        $dynamicGroup = DynamicGroup::orderBy('position', 'ASC')->where([
                            'group_type_id'    =>  $groupType->id,
                            'deleted_at'    =>  null
                            //'status'           =>  "active"
                        ])->get();

        $fieldValidation = FieldValidation::all();
        $data = [
            'groupType'                     => $groupType,
            'fieldType'                     => $fieldType,
            'fieldRule'                     => $fieldRule,
            'dynamicField'                  => $dynamicField,
            'dynamicGroup'                  => $dynamicGroup,
            'fieldValidation'               => $fieldValidation,
            'fieldOptions'                  => $fieldOptions,
            'studentDynamicField'           =>$studentDynamicField,
            'studentSelectedDynamicField'   =>$studentSelectedDynamicField,
            'mymap'                         =>  1,
            'sess_id'                       =>  $this->currentSessionId,
            'formType'                      =>  "pre"

        ];
        //return view('pre-admission.manage-pre-admission-fields')->with($data);
        return view('pre-admission.manage-pre-admission-fields_new')->with($data);
    }

    //method to save new dynamic group
    public function saveNewDynamicGroup(Request $request){
        $dynamicGroup       =   new DynamicGroup;
        $dynamicGroup->group_type_id    =   $request->group_type;
        $dynamicGroup->group_name       =   $request->group_name;
        $dynamicGroup->field_qty        =   4;
        $dynamicGroup->position         =   0   ;
        $dynamicGroup->save();

        return response()->json([
                'id' => $dynamicGroup->id]
        );
    }

    //method to delete dynamic group
    public function deleteDynamicGroup(Request $request, $id){
        if (DynamicField::where('dynamic_group_id','=',$id)->exists()){
            return response()->json([
                'status'    =>  "fail",
                'message'   =>  "cant delete when dynamic field is present.",
            ]);
        }
        else{
            if (DynamicGroup::findOrFail($id)->delete()){
                return response()->json([
                    'status'    =>  "success",
                    'message'   =>  "Delete Successful"
                ]);
            }
            else{

            }
        }
    }

    //method to update dynamic group name
    public function dynamicGroupNameChange(Request $request, $id){
        $dynamicGroup   =   DynamicGroup::findOrFail($id);
        $dynamicGroup->group_name   =   $request->group_name;
        $dynamicGroup->save();
        return response()->json();
    }

    //method to update dynamic field type
    public function dynamicFieldTypeChange(Request $request, $fid, $id){
        $dynamicField       =   DynamicField::findOrFail($fid);
        if ($dynamicField->deletable=="yes"){
            $dynamicField->field_type_id    =   $id;
            if($request->field_name=="text"){
                $findFieldRuleId=FieldRule::where('rule_type','text')->first();
                $dynamicField->field_rule_id        =   $findFieldRuleId->id;
            }
            else{
                $dynamicField->field_rule_id        =   null;
            }
            $dynamicField->save();
            return response()->json([
                'status'    =>  'success'
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "fail",
                'message'   =>  "cant change file type for this dynamic field"
            ]);
        }

    }

    //method to delete dynamic field
    public function deleteDynamicField(Request $request, $id){
        $dynamicField = DynamicField::findOrFail($id)->delete();
        return response()->json([
                'status'    =>  'success',
                'message'   =>  "Dynamic field deleted"
        ]);
    }

    //method to update dynamic field label name
    public function dynamicLabelNameChange(Request $request, $id){
        $dynamicField       =   DynamicField::findOrFail($id);
        $dynamicField->label_name   =   $request->label_name;
        $dynamicField->save();
        return response()->json();
    }

    //method to save dynamic options
    public function dynamicOptions(Request $request, $id){
        FieldOption::where('dynamic_field_id', $id)->delete();
        $totOptions = count($request->option_names);
        for ($i = 0; $i < $totOptions; $i++) {
            $fieldOptions = new FieldOption();
            $fieldOptions->dynamic_field_id     =   $id;
            $fieldOptions->option_name          =   $request->option_names[$i];
            $fieldOptions->save();
        }
        return response()->json();
    }

    //method to save new dynamic-field-deletable
    public function saveNewDynamicField(Request $request){
        $newDynamicField = new DynamicField();
        $newDynamicField->dynamic_group_id      =       $request->dynamic_group;
        $newDynamicField->field_type_id         =       $request->field_type;
        $newDynamicField->field_rule_id         =       $request->field_rule;
        $newDynamicField->field_validation_id   =       $request->field_validation;
        $newDynamicField->label_name            =       $request->label_name;

        $newDynamicField->save();

        return response()->json([
            'fid'           =>      $newDynamicField->id,
            'label_name'    =>      $newDynamicField->label_name
        ]);
    }

    //method to update dynamic field validation
    public function dynamicValidationTypeChange(Request $request){
        $dynamicField = DynamicField::findOrFail($request->dField);
        if ($dynamicField->deletable=="yes"){
            $dynamicField->field_validation_id      =   $request->validation_type;
            $dynamicField->update();
            return response()->json([
                'status' => "success"
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "fail",
                'message'   =>  "cant change validation type for this dynamic field"
            ]);
        }
    }

    //method to update dynamic field rule
    public function dynamicRuleTypeChange(Request $request){
        $dynamicField       =   DynamicField::findOrFail($request->dField);
        $dynamicField->field_rule_id    =   $request->rule_type;

        $dynamicField->save();
        return response()->json();
    }

    public function displayPublicInstructions(Request $request){
        try {
            $form_id        =   Hashids::decode($request->fid)[0];
            $acc_sessions   =   AcademicSession::whereDate('end_date','>=',Carbon::now())->where('status','active')->get(['id','session_name','start_date','end_date']);
            $form_details         =  PreAdmissionForm::findOrFail($form_id);
            $form_session         =  AcademicSession::findOrFail($form_details->acc_session_id,['id','session_name','start_date','end_date']);
            $form_fees            =  DB::table('finance_fees as fees')
                ->join('pre_admission_form_fees as form_fees','fees.id','=','form_fees.finance_fees_id')
                ->where([
                    ['form_fees.pre_admission_form_id',$form_id],
                    ['fees.status',"active"],
                    ['fees.deleted_at',null],
                    ['form_fees.deleted_at',null],
                ])
                ->select('fees.id as id','fees.fees_name as fees_name')
                ->first();

            $form_admission       =  PreAdmissionFormApplicable::where('pre_admission_form_id',$form_id)->get();
            $form_services        =  PreAdmissionFormService::where('pre_admission_form_id',$form_id)->get();
            $services        =     [];
            foreach ($form_services as $k=>$sinService){
                $service    =   [];
                if ($sinService->service=="transport"){
                    $service    =   [
                        'service_id'    =>  $sinService->service,
                        'service_name'    =>  "Transport",
                    ];
                }
                elseif ($sinService->service=="hostel"){
                    $service    =   [
                        'service_id'    =>  $sinService->service,
                        'service_name'    =>  "Hostel",
                    ];
                }
                else{}
                $services[] =  $service;
            }
            $form_academics       =  PreAdmissionFormAcademic::where('pre_admission_form_id',$form_id)->get(['academic_name as name']);
            $form_academic_points =  PreAdmissionFormAcademicPoint::where('pre_admission_form_id',$form_id)->get(['start as min','end as max','points as point']);
            $form_applicables     =  PreAdmissionFormApplicable::where('pre_admission_form_id',$form_id)->get(['type','type_id']);
            $applicables    =   [];
            foreach ($form_applicables as $k=>$sinApp){
                $sinApplicable  =   [];
                if ($sinApp->type=="class"){
                    $academicDetails   =   Clas::findOrFail($sinApp->type_id,['id','name as admission_name','code']);
                    $sinApplicable  =   [
                        'id'                => $academicDetails->id,
                        'admission_name'    => $academicDetails->admission_name.' ('.$academicDetails->code.')',
                        'code'              => $academicDetails->code,
                        'type'              => $sinApp->type,
                    ];
                }
                elseif ($sinApp->type=="course"){
                    $academicDetails   =   AcademicCourse::findOrFail($sinApp->type_id,['id','name as admission_name','short_code as code']);
                    $sinApplicable  =   [
                        'id'                => $academicDetails->id,
                        'admission_name'    => $academicDetails->admission_name.' ('.$academicDetails->code.')',
                        'code'              => $academicDetails->code,
                        'type'              => $sinApp->type,
                    ];
                }
                elseif ($sinApp->type=="specialization"){
                    $academicDetails   =   AcademicSpecialization::findOrFail($sinApp->type_id,['id','name as admission_name','short_code as code','course_id']);
                    $courseDetails   =   AcademicCourse::findOrFail($academicDetails->course_id,['short_code as code']);
                    $sinApplicable  =   [
                        'id'                => $academicDetails->id,
                        'admission_name'    => $academicDetails->admission_name.' ('.$academicDetails->code.')['.$courseDetails->code.']',
                        'code'              => $academicDetails->code,
                        'type'              => $sinApp->type,
                    ];
                }
                else{}
                $applicables[]  =   $sinApplicable;
            }
            $selection_criteria   =  null;
            if($form_details->selection_criteria=="academic"){
                $selection_criteria =   [
                    'criteria_id'     =>  "academic",
                    'criteria_name'   =>  "Academic",
                ];
            }
            else if ($form_details->selection_criteria=="exam"){
                $selection_criteria =   [
                    'criteria_id'     =>  "exam",
                    'criteria_name'   =>  "Exam",
                ];
            }
            else if ($form_details->selection_criteria=="manual"){
                $selection_criteria =   [
                    'criteria_id'     =>  "manual",
                    'criteria_name'   =>  "Manual",
                ];
            }
            else{}


            $data   =   [
                "form_details"  =>  $form_details,
                'form_id'   =>  $request->fid,
                'fid'   =>  $request->fid,
            ];
        /*return view('pre-admission.display_public_instructions',$data);*/
            return view('pre-admission.display_public_instructions_new',$data);
        }
        catch (\Exception $e){
            return $e->getMessage();
        }
    }

    public function submitOTP(Request $request){
        //dd($request->all());
        if (mobileVerificationOtp::where([
            'otp'   =>  $request->otp[1],
            'phone' =>  $request->mobile,
            'status'    =>  1
        ])){
//            $form_id    =   Hashids::decode($request->fid)[0];
            Session::put('parent_mobile', $request->mobile);
            Session::put('parent_mobile_otp', $request->otp[1]);
            return redirect()->route('display-pre-admission_public',['fid'=>$request->fid]);
        }
        else{
            return redirect()->back()->with('error','Invalid OTP');
        }
    }

    public function logoutPreAdmission(Request $request){
        Session::flush('parent_mobile');
        Session::flush('parent_mobile_otp');
        Auth::logout();
        Session::remove('password_hash');
        return redirect()->route('display-public-instructions',['fid'=>$request->fid]);
    }

    public function dynamicCharLimitChange(Request $request){
//        dd($request->all());
        $dynamicField       =   DynamicField::findOrFail($request->dfid);
        $dynamicField->char_limit   =   $request->char_limit;
        $dynamicField->update();
        return response()->json([
            'status'    =>  "success"
        ]);

    }

    public function dynamicOtpFieldChange(Request $request){
//        dd($request->all());
        $dynamicField       =   DynamicField::findOrFail($request->dfid);
        $msg    =   "";
        if ($request->isChecked=="false") {
            $dynamicField->otp_validation = 0;
            $msg    =   "OTP Validation Disabled";
        }
        elseif ($request->isChecked=="true") {
            $dynamicField->otp_validation = 1;
            $msg    =   "OTP Validation Enabled";
        }
        $dynamicField->update();
        return response()->json([
            'status'    =>  "success",
            'message'   =>  $msg
        ]);
    }

    public function formTerms($fid){
        $preAdmissionform   =   PreAdmissionForm::findOrFail($fid,['id','terms']);
        return view('pre-admission.terms_conditions',[
            'preAdmissionform'  =>  $preAdmissionform
        ]);
    }

    public function updateTermsConditionsPreAdmissionForm(Request $request){
//        dd($request->all());
        $preAdmissionform   =   PreAdmissionForm::findOrFail($request->fid);
        $preAdmissionform->terms    =   $request->terms_conditions;
        $preAdmissionform->update();
        return redirect()->back()->with('success',"Terms and Conditions Updated Successfully");
    }

    public function preAdmissionRegistration(Request $request){
        //dd($request->all());
        $request->validate([
            'form_id'   =>  'required',
            'f_name'    =>  'required',
            'l_name'    =>  'required',
            'mobile'    =>  'required|numeric|unique:pre_admission_submissions,mobile',
            'dob'       =>  'required|date',
        ]);
        $otp = $request->otp;
        if(!mobileVerificationOtp::where(['phone' => $request->mobile,'otp' => $otp,'status' => 1])->exists()){
//            dd('aa');
            return Redirect()->back()->with('error', 'Please Verify Your Phone Number');
        }
        DB::beginTransaction();
        try {


            $form_id = Hashids::decode($request->form_id)[0];
            $pre_form_detail = PreAdmissionForm::findOrFail($form_id);
            $preAdmission = new PreAdmissionSubmission;
            $preAdmission->acc_session_id = $pre_form_detail->acc_session_id;
            $preAdmission->p_a_f_id = $form_id;
            $preAdmission->pre_admission_no = MyHelper::transactionId('preadmission', 5);
            $preAdmission->f_name = $request->f_name;
            $preAdmission->l_name = $request->l_name;
            $preAdmission->mobile = $request->mobile;
            $preAdmission->dob = Carbon::parse($request->dob)->format('Y-m-d');
            $preAdmission->save();
            $id = $preAdmission->id;


            $username = $preAdmission->mobile;
            $user_type = "pre-admission";
            $prefix_username = $username;
            if (Login::where('username', '=', $prefix_username)->exists()) {
                DB::rollBack();
                return Redirect()->back()->with('error', 'Mobile already exist');
            }
            $newLogin = new Login;
            $newLogin->username = $username;
            $newLogin->password = bcrypt($preAdmission->dob);
            $newLogin->unique_id = $preAdmission->pre_admission_no;
            $newLogin->user_type = $user_type;
            $newLogin->user_id = $id;
            $newLogin->save();

            //assign pre-admission role
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            $newLogin->assignRole("Pre-Admission");

            //dd('bb');
            DB::commit();
            return Redirect()->back()->with('success', "Form submitted successfully with unique id: $preAdmission->pre_admission_no");
        }
        catch (\Exception $e){
            DB::rollBack();
            return Redirect()->back()->with('error', $e->getMessage());
        }


    }

    public function preAdmissionLogin(Request $request){
//        dd($request->all());
        $form_id    =   Hashids::decode($request->form_id)[0];
//        dd($form_id,$request->all());
        if (!PreAdmissionSubmission::where([
            'p_a_f_id'  =>  $form_id,
            'mobile'    =>  $request->mobile,
            'dob'       =>  $request->dob
        ])->exists()){
            return redirect()->back()->with('error','Invalid Credentials.');
        }
//        dd($request->all(),bcrypt(Carbon::parse($request->dob)->format('Y-m-d')));
        if (Auth::attempt(['username' => $request->mobile, 'password' => $request->dob,'user_type'  =>  "pre-admission"])) {
//            dd(Auth::user()->user_id);
            $user_id    =   Auth::user()->user_id;
            $pre_adm    =   PreAdmissionSubmission::findOrFail($user_id);
            Session::put('parent_mobile', $pre_adm->mobile);
            Session::put('pre_first_name', $pre_adm->f_name);
            Session::put('pre_last_name', $pre_adm->l_name);
            Session::put('pre_dob', $pre_adm->dob);
//            Session::put('parent_mobile_otp', $request->otp[1]);
            return redirect()->route('display-pre-admission_public',['fid'=>$request->form_id]);
        }
        else{
           return redirect()->back()->with('error','Invalid Credentials');
        }
    }

}

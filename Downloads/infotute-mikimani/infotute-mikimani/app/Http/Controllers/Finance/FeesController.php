<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Hostel\HostelController;
use App\Imports\ImportFinanceFee;
use App\Imports\ImportFinanceFeeInvoice;
use App\Imports\ImportFeesPayment;
use App\Jobs\otpJob;
use App\Jobs\PushNotificationJob;
use App\Login;
use App\models\AcademicProcess\AcademicLinkSubjectClass;
use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicProcess\AcademicStudentSession;
use App\models\AcademicSession\SessionRange;
use App\models\BillDesk\BilldeskTransaction;
use App\models\Clas;
use App\models\FCM\FCMDevice;
use App\models\Finance\FinanceAccount;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceFeePayer;
use App\models\Finance\FinanceFeesDiscount;
use App\models\Finance\FinanceFeesItemsDiscount;
use App\models\Finance\FinanceFeesStudentDiscount;
use App\models\Finance\FinanceFeesType;
use App\models\Finance\FinanceFeeTax;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceInvoiceItemTax;
use App\models\Finance\FinanceInvoicePayment;
use App\models\Finance\FinanceInvoiceStudentItemDiscount;
use App\models\Finance\FinanceModuleAccountFee;
use App\models\Finance\FinanceSetting;
use App\models\Finance\LateFee;
use App\models\Finance\LateFeeInvoice;
use App\models\Finance\LateFeeRule;
use App\models\Finance\Multipayment;
use App\models\Finance\MultipaymentInvoice;
use App\models\Finance\MultipaymentPaymentMethod;
use App\models\Finance\Reconciliation;
use App\models\Finance\Wallet\Wallet;
use App\models\Finance\Wallet\WalletDebit;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\Section;
use App\models\Settings\OrganizationSettings;
use App\models\SMS\SentSMS;
use App\models\Students\AdmittedStudent;
use App\models\Students\ElectiveSubjectsAllocation;
use App\models\Transport\PaymentBusFare;
use App\models\Transport\VehicleRouteStoppage;
use App\Repositories\Repository;
use App\Services\AtomPayment;
use App\Services\Billdesk;
use App\Services\EasebuzzPayment;
use App\Services\MyHelper;
use Barryvdh\DomPDF\Facade as PDF;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Carbon\Carbon;
use Easebuzz\PayWithEasebuzzLaravel\PayWithEasebuzzLib;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use phpDocumentor\Reflection\Types\False_;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Distributions\F;
use Vinkla\Hashids\Facades\Hashids;
use Active;
use App\Exports\ ExportFinanceFees;
use App\Exports\ ExportFinanceFeeInvoice;
use Maatwebsite\Excel\Facades\Excel;
use function GuzzleHttp\Promise\all;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class FeesController extends Controller{

    protected $model;
    protected $modelAccount;
    protected $modelDiscount;
    private $currentSessionId;
    private $checksum_key;
    private $merchant_id;
    private $securityId;
    private $account_no;
    private $smsFrom    =   "DEMOsms";
    public function __construct(FinanceFeesType $financeFeesType,FinanceAccount $financeAccount,FinanceFeesDiscount $financeFeesDiscount){
        $this->model        = new Repository($financeFeesType);
        $this->modelAccount = new Repository($financeAccount);
        $this->modelDiscount = new Repository($financeFeesDiscount);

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
//            dd(Session::get('acc_session'));
            $this->currentSessionId = Session::get('acc_session');
//            dd(Session::get('acc_session'),$this->currentSessionId);
            if ( $this->currentSessionId==null){
//                dd('inside if');
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            $this->user  =   Auth::id();
            if ($this->user<>null) {
                MyHelper::checkOnline($this->user);
            }
//            dd($next($request));
//            dd(Session::get('acc_session'),$this->currentSessionId);
            return $next($request);
        });

         /*//billdesk start
        $billdeskDetails    =   Billdesk::billdeskDetails();
        //dd($billdeskDetails);

        $this->checksum_key   =   $billdeskDetails->checksum_key;
        $this->merchant_id    =   $billdeskDetails->merchant_id;
        $this->securityId     =   $billdeskDetails->securityId;
        $this->clURL          =   $billdeskDetails->clURL;
        $this->statusURL      =   $billdeskDetails->statusURL;
        $this->RU             =   $billdeskDetails->RU;
        //billdesk end*/



         //atom end


        $this->account_no     =   null;
        $financeAccount =   FinanceAccount::where([
                                'online'    =>  1,
                                'status'    =>  'active'
                            ])->first();
        if ($financeAccount){
            $this->account_no   =   $financeAccount->id;
        }
        else{
            $financeAccount =   FinanceAccount::where(['status'=>'active'])->first();
            if ($financeAccount){
                $this->account_no   =   $financeAccount->id;
            }
        }


    }

    public function retrieveInvoiceStatus(){
        $merchant_id    =   $this->merchant_id;
        $req_type       =   '0122';
        //dd($req_type);
        $bd_id          =   241;
        $current_data_time  =   Carbon::now()->format('YmdHis');
        //$str = "request_type|$merchant_id|$customer_id|datetime|checksum";
        $str = "$req_type|$merchant_id|$bd_id|$current_data_time";
        $checksum       = $this->checkSumGenerate($str);
        $strAndChecksum =   $str.'|'.$checksum;
        //dd($strAndChecksum);
        //GET start
        $client = new Client(['base_uri'=>$this->statusURL]);
        $request = $client->request("GET", '',['query' =>
            [
                'msg'    => $strAndChecksum,
            ]
        ]);
        if ($request->getStatusCode() == 200) { // 200 OK
            $response_data = $request->getBody()->getContents();
            dd($strAndChecksum,$response_data);
        }


        //return $strAndChecksum;

    }

    public function retrieveFeesSummary(){
        /*$grandInvoiceAmount         = 0;
        $grandInvoiceAmountReceived = 0;
        $allInvoices = FinanceInvoice::where([
            'status' => 'active',
        ])->get();
        foreach ($allInvoices as $singIn) {
            $invoice_tot = MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
            $invoice_tot_paid = MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));
            $grandInvoiceAmount += $invoice_tot;
            $grandInvoiceAmountReceived += $invoice_tot_paid;
        }*/
        $grandInvoiceAmount =   DB::table('finance_fees as ff')
                                ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                                ->where([
                                    'ff.deleted_at' =>  null,
                                    'fi.deleted_at' =>  null,
                                    'ff.status' =>  "active",
                                    'fi.status' =>  "active",
                                    'ff.acc_session_id' =>  $this->currentSessionId,
                                ])
                                ->sum('tot_amount');
//             $grandInvoiceAmount =    FinanceInvoice::where('status', '=', "active")->sum('tot_amount');
//        $grandInvoiceAmountReceived =   FinanceInvoice::where('status', '=', "active")->sum('tot_paid_amount');
        $grandInvoiceAmountReceived =   DB::table('finance_fees as ff')
                                        ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                                        ->where([
                                            'ff.deleted_at' =>  null,
                                            'fi.deleted_at' =>  null,
                                            'ff.status' =>  "active",
                                            'fi.status' =>  "active",
                                            'ff.acc_session_id' =>  $this->currentSessionId,
                                        ])
                                        ->sum('tot_paid_amount');
        return response()->json([
            'status'    =>  "success",
            'grandInvoiceAmount'    =>  $grandInvoiceAmount,
            'grandInvoiceAmountReceived'    =>  $grandInvoiceAmountReceived,
            'grandInvoiceAmountUnpaid'  =>  $grandInvoiceAmount-$grandInvoiceAmountReceived,
        ]);
    }

    public function generateInvoiceTotAndPaid(){
        /*$allInvoices = FinanceInvoice::where([
            'status' => 'active',
        ])->get();*/
        $allInvoices    =   DB::table('finance_fees as ff')
            ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
            ->where([
                'ff.deleted_at' =>  null,
                'fi.deleted_at' =>  null,
                'ff.status' =>  "active",
                'fi.status' =>  "active",
                'ff.acc_session_id' =>  $this->currentSessionId,
            ])->get();
        foreach ($allInvoices as $singIn) {
            MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
            MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));
        }
        return response()->json([
            'status'    =>  "success"
        ]);
    }

    public function unpayInvoice(Request $request){
        //dd($request->all());
        $request->validate([
            'invoiceId'=>'required',
        ]);

        DB::beginTransaction();
        try{
            $invoiceId=Hashids::decode($request->invoiceId)[0];
            $invoicePayments    =   FinanceInvoicePayment::where(['invoice_id'=>$invoiceId]);
            if ($invoicePayments->exists()){
                //dd($invoicePayments->first());
                $invoicePayments->delete();
                $unpay  =   FinanceInvoice::findOrFail($invoiceId);
                $unpay->tot_paid_amount = 0;
                $unpay->update();
                DB::commit();
                return response()->json([
                    'status'    =>  'success',
                    'message'   =>  'Invoice has been Unpaid (canceled) successfully',
                ]);
            }
            else{
                DB::rollBack();
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  "Payment does not exist",
                ]);
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error',
                'message'   =>  $e->getMessage(),
            ]);
        }
    }

    public function unpayMultiInvoice(Request $request){
        $request->validate([
            'multiId'=>'required',
        ]);

        DB::beginTransaction();
        try{
            $multi_invoices    =    MultipaymentInvoice::where('multipayment_id',$request->multiId)->get();
            foreach ($multi_invoices as $invoice) {
                $invoiceId = $invoice->invoice_id;
                $invoicePayments = FinanceInvoicePayment::where(['invoice_id' => $invoiceId]);
                if ($invoicePayments->exists()) {
                    $invoicePayments->delete();
                    $unpay  =   FinanceInvoice::findOrFail($invoiceId);
                    $unpay->tot_paid_amount = 0;
                    $unpay->update();
                    MultipaymentInvoice::destroy($invoice->id);

                } else {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => "Payment does not exist",
                    ]);
                }
            }
            Multipayment::destroy($request->multiId);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Multi invoice has been Unpaid (canceled) successfully',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error',
                'message'   =>  $e->getMessage(),
            ]);
        }
    }

    public function paymentInitiate(){
        return view('finance.payment_initiate');
        //return view('finance.payment_initiate_new');
    }

    //billdesk response s2c
    public function paymentResponseFromBillDeskByS2C(Request $request)
    {
        if(!$request->has('msg'))
        {
            return "msg unavailable";
        }
        $receivedMessage = $request->msg;
        //dd($receivedMessage);
        $parsedMessageArray = explode("|", $receivedMessage);

        $MerchantID         = $parsedMessageArray[0];
        $paymentAppID       = $parsedMessageArray[1];
        $TxnReferenceNo     = $parsedMessageArray[2];
        $BankReferenceNo    = $parsedMessageArray[3];
        $TxnAmount          = $parsedMessageArray[4];
        $BankID             = $parsedMessageArray[5];
        $BankMerchantID     = $parsedMessageArray[6];
        $TxnType            = $parsedMessageArray[7];
        $CurrencyName       = $parsedMessageArray[8];
        $ItemCode           = $parsedMessageArray[9];
        $SecurityType       = $parsedMessageArray[10];
        $SecurityID         = $parsedMessageArray[11];
        $SecurityPassword   = $parsedMessageArray[12];
        $TxnDate            = $parsedMessageArray[13];
        $AuthStatus         = $parsedMessageArray[14];
        $SettlementType     = $parsedMessageArray[15];
        $AdditionalInfo1    = $parsedMessageArray[16];
        $AdditionalInfo2    = $parsedMessageArray[17];
        $AdditionalInfo3    = $parsedMessageArray[18];
        $AdditionalInfo4    = $parsedMessageArray[19];
        $AdditionalInfo5    = $parsedMessageArray[20];
        $AdditionalInfo6    = $parsedMessageArray[21];
        $AdditionalInfo7    = $parsedMessageArray[22];
        $ErrorStatus        = $parsedMessageArray[23];
        $ErrorDescription   = $parsedMessageArray[24];
        $CheckSumReceived   = $parsedMessageArray[25];

        $messageWdoutChecksum = $MerchantID . "|" . $paymentAppID . "|" . $TxnReferenceNo . "|" . $BankReferenceNo . "|" . $TxnAmount . "|" . $BankID . "|" . $BankMerchantID . "|" . $TxnType . "|" . $CurrencyName . "|" . $ItemCode . "|" . $SecurityType . "|" . $SecurityID . "|" . $SecurityPassword . "|" . $TxnDate . "|" . $AuthStatus . "|" . $SettlementType . "|" . $AdditionalInfo1 . "|" . $AdditionalInfo2 . "|" . $AdditionalInfo3 . "|" . $AdditionalInfo4 . "|" . $AdditionalInfo5 . "|" . $AdditionalInfo6 . "|" . $AdditionalInfo7 . "|" . $ErrorStatus . "|" . $ErrorDescription;
        $TxnDate            = Carbon::parse($parsedMessageArray[13])->format('Y-m-d H:i:s');
        $CheckSumGenerated = $this->checkSumGenerate($messageWdoutChecksum);

        if ($CheckSumGenerated == $CheckSumReceived) {
            //echo "my response";
            if ($AuthStatus == 0300 || $AuthStatus == "0300")  //successful transaction
            {
                $statusToUpdate = "success";
            } else {
                $statusToUpdate = "failed";
            }
            $updateBilldeskTrans = BilldeskTransaction::findOrFail($paymentAppID);
            $myLogin = Login::find($updateBilldeskTrans->auth_id);
            Auth::login($myLogin);

            if ($updateBilldeskTrans->payment_status == "pending") {
                $updateBilldeskTrans->payment_status     =   $statusToUpdate;
                $updateBilldeskTrans->response_msg       =   $receivedMessage;
                $updateBilldeskTrans->closed_on          =   $TxnDate;
                $updateBilldeskTrans->auth_status        =   $AuthStatus;
                $updateBilldeskTrans->BankReferenceNo    =   $BankReferenceNo;
                $updateBilldeskTrans->TxnReferenceNo     =   $TxnReferenceNo;
                $updateBilldeskTrans->TxnAmount          =   $TxnAmount;
                $updateBilldeskTrans->BankID             =   $BankID;
                $updateBilldeskTrans->handled_by         =   "s2c";
                $updateBilldeskTrans->update();

                if ($statusToUpdate == "success") {
                    //save payment
                    if ($updateBilldeskTrans->pay_type =="invoice") {
                        $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id = $updateBilldeskTrans->pay_type_id;
                        $savePayment->paid_amount = $TxnAmount;
                        $savePayment->payment_type = "online";
                        $savePayment->payment_method = "online";
                        $savePayment->transaction_id = $TxnReferenceNo;
                        $savePayment->payment_date = $TxnDate;
                        $savePayment->paid_by = "online";
                        if ($this->account_no<>null) {
                            //$findAccountNo = FinanceAccount::where('account_number', $this->account_no)->first();
                            //if ($findAccountNo) {
                            $savePayment->account_id = $this->account_no;
                            //}
                        }
                        if ($updateBilldeskTrans->auth_id){
                            $savePayment->collector_id =    $updateBilldeskTrans->auth_id;
                        }

                        if ($savePayment->save()) {
                            //dd('after payment save before otp send');
                            //sms
                            $result = "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successful. Your transaction reference no is $TxnReferenceNo";
                            $details['toSMS'] = $AdditionalInfo2;
                            $details['body'] = $result;
                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                            //dd('after otp send');
                            //redirect url dynamic
                            return redirect($updateBilldeskTrans->url)->with("success", "Payment of INR $TxnAmount for Invoice no: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");
                        }
                        /*return redirect()->route('view-fees-invoices', Hashids::encode($invoice->fees_id))->with("success", "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");*/
                        //mobile
                        //return redirect()->route('mobile-all-invoice')->with("success", "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");
                    }
                    elseif ($updateBilldeskTrans->pay_type =="multiinvoice"){
                        $invoices   =   MultipaymentInvoice::where('multipayment_id',$updateBilldeskTrans->pay_type_id)->get();
                        foreach ($invoices as $sin_inv){
                            $invoice = FinanceInvoice::findOrFail($sin_inv, ['invoice_id', 'fees_id']);
                            $savePayment = new FinanceInvoicePayment();
                            $savePayment->invoice_id        = $invoice;
                            $savePayment->paid_amount       = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv))-MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv));
                            $savePayment->payment_type      = "online";
                            $savePayment->payment_method    = "online";
                            $savePayment->transaction_id    = $TxnReferenceNo;
                            $savePayment->payment_date      = $TxnDate;
                            $savePayment->paid_by           = "online";
                            if ($this->account_no<>null) {
                                $savePayment->account_id = $this->account_no;
                            }
                            if ($updateBilldeskTrans->auth_id){
                                $savePayment->collector_id =    $updateBilldeskTrans->auth_id;
                            }

                            if ($savePayment->save()) {
                                return redirect($updateBilldeskTrans->url)->with("success", "Payment of INR $TxnAmount is successfully received. Your transaction reference no is $TxnReferenceNo");
                            }
                        }
                    }
                    else{
                        return "other then invoice";
                    }
                }
                elseif($statusToUpdate  ==  "failed"){
                    //redirect url dynamic
                    /*if ($updateBilldeskTrans->pay_type=="invoice") {
                        $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);*/
                    return redirect($updateBilldeskTrans->url)->with("error", "S2S Payment failed !");
                    //}
                    //return "failed";
                }
                else{
                    return "other";
                }
            }
            else{
                //dd("s2c not pending");
                /*if ($updateBilldeskTrans->pay_type=="invoice") {
                    $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);*/
                return redirect($updateBilldeskTrans->url)->with("success", "Payment successful !");
                //return redirect($updateBilldeskTrans->url)->with("error", "S2C Status not pending after response !");
                //}
                //return 'Not pending';
            }
        }
        else{
            return "checksum doesnot match";
        }

    }

    //billdesk response s2s
    public function paymentResponseFromBillDeskByS2S(Request $request)
    {
        if(!$request->has('msg'))
        {
            return "msg unavailable!";
        }
        $receivedMessage = $request->msg;
        //return $receivedMessage;
        $parsedMessageArray = explode("|", $receivedMessage);

        $MerchantID         = $parsedMessageArray[0];
        $paymentAppID       = $parsedMessageArray[1];
        $TxnReferenceNo     = $parsedMessageArray[2];
        $BankReferenceNo    = $parsedMessageArray[3];
        $TxnAmount          = $parsedMessageArray[4];
        $BankID             = $parsedMessageArray[5];
        $BankMerchantID     = $parsedMessageArray[6];
        $TxnType            = $parsedMessageArray[7];
        $CurrencyName       = $parsedMessageArray[8];
        $ItemCode           = $parsedMessageArray[9];
        $SecurityType       = $parsedMessageArray[10];
        $SecurityID         = $parsedMessageArray[11];
        $SecurityPassword   = $parsedMessageArray[12];
        $TxnDate            = $parsedMessageArray[13];
        $AuthStatus         = $parsedMessageArray[14];
        $SettlementType     = $parsedMessageArray[15];
        $AdditionalInfo1    = $parsedMessageArray[16];
        $AdditionalInfo2    = $parsedMessageArray[17];
        $AdditionalInfo3    = $parsedMessageArray[18];
        $AdditionalInfo4    = $parsedMessageArray[19];
        $AdditionalInfo5    = $parsedMessageArray[20];
        $AdditionalInfo6    = $parsedMessageArray[21];
        $AdditionalInfo7    = $parsedMessageArray[22];
        $ErrorStatus        = $parsedMessageArray[23];
        $ErrorDescription   = $parsedMessageArray[24];
        $CheckSumReceived   = $parsedMessageArray[25];

        $messageWdoutChecksum = $MerchantID . "|" . $paymentAppID . "|" . $TxnReferenceNo . "|" . $BankReferenceNo . "|" . $TxnAmount . "|" . $BankID . "|" . $BankMerchantID . "|" . $TxnType . "|" . $CurrencyName . "|" . $ItemCode . "|" . $SecurityType . "|" . $SecurityID . "|" . $SecurityPassword . "|" . $TxnDate . "|" . $AuthStatus . "|" . $SettlementType . "|" . $AdditionalInfo1 . "|" . $AdditionalInfo2 . "|" . $AdditionalInfo3 . "|" . $AdditionalInfo4 . "|" . $AdditionalInfo5 . "|" . $AdditionalInfo6 . "|" . $AdditionalInfo7 . "|" . $ErrorStatus . "|" . $ErrorDescription;
        $TxnDate            = Carbon::parse($parsedMessageArray[13])->format('Y-m-d H:i:s');
        $CheckSumGenerated = $this->checkSumGenerate($messageWdoutChecksum);

        if ($CheckSumGenerated == $CheckSumReceived) {
            //echo "my response";
            if ($AuthStatus == 0300 || $AuthStatus == "0300")  //successful transaction
            {
                $statusToUpdate = "success";
            } else {
                $statusToUpdate = "failed";
            }
            //dd($AuthStatus);
            $updateBilldeskTrans = BilldeskTransaction::findOrFail($paymentAppID);
            /*$myLogin = Login::find($updateBilldeskTrans->auth_id);
            Auth::login($myLogin);*/

            if ($updateBilldeskTrans->payment_status == "pending") {
                $updateBilldeskTrans->payment_status     =   $statusToUpdate;
                $updateBilldeskTrans->response_msg       =   $receivedMessage;
                $updateBilldeskTrans->closed_on          =   $TxnDate;
                $updateBilldeskTrans->auth_status        =   $AuthStatus;
                $updateBilldeskTrans->BankReferenceNo    =   $BankReferenceNo;
                $updateBilldeskTrans->TxnReferenceNo     =   $TxnReferenceNo;
                $updateBilldeskTrans->TxnAmount          =   $TxnAmount;
                $updateBilldeskTrans->BankID             =   $BankID;
                $updateBilldeskTrans->handled_by         =   "s2s";
                $updateBilldeskTrans->update();

                if ($statusToUpdate == "success") {
                    //save payment
                    if ($updateBilldeskTrans->pay_type =="invoice") {
                        $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id = $updateBilldeskTrans->pay_type_id;
                        $savePayment->paid_amount = $TxnAmount;
                        $savePayment->payment_type = "online";
                        $savePayment->payment_method = "online";
                        $savePayment->transaction_id = $TxnReferenceNo;
                        $savePayment->payment_date = $TxnDate;
                        $savePayment->paid_by = "online";
                        if ($this->account_no<>null) {
                            //$findAccountNo = FinanceAccount::where('account_number', $this->account_no)->first();
                            //if ($findAccountNo) {
                                $savePayment->account_id = $this->account_no;
                            //}
                        }
                        if ($updateBilldeskTrans->auth_id){
                            $savePayment->collector_id =    $updateBilldeskTrans->auth_id;
                        }

                        if ($savePayment->save()) {
                            //dd('after payment save before otp send');
                            //sms
                            /*$result = "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successful. Your transaction reference no is $TxnReferenceNo";
                            $details['toSMS'] = $AdditionalInfo2;
                            $details['body'] = $result;
                            otpJob::dispatch($details)->delay(now()->addSeconds(5));*/
                            //dd('after otp send');
                            //redirect url dynamic
                            return redirect($updateBilldeskTrans->url)->with("success", "Payment of INR $TxnAmount for Invoice no: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");
                        }
                        /*return redirect()->route('view-fees-invoices', Hashids::encode($invoice->fees_id))->with("success", "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");*/
                        //mobile
                        //return redirect()->route('mobile-all-invoice')->with("success", "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");
                    }
                    elseif ($updateBilldeskTrans->pay_type =="multiinvoice"){
                        $invoices   =   MultipaymentInvoice::where('multipayment_id',$updateBilldeskTrans->pay_type_id)->get();
                        foreach ($invoices as $sin_inv){
                            //$invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id']);
                            $savePayment = new FinanceInvoicePayment();
                            $savePayment->invoice_id        = $sin_inv->invoice_id;
                            $savePayment->paid_amount       = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id))-MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                            $savePayment->payment_type      = "online";
                            $savePayment->payment_method    = "online";
                            $savePayment->transaction_id    = $TxnReferenceNo;
                            $savePayment->payment_date      = $TxnDate;
                            $savePayment->paid_by           = "online";
                            if ($this->account_no<>null) {
                                $savePayment->account_id = $this->account_no;
                            }
                            if ($updateBilldeskTrans->auth_id){
                                $savePayment->collector_id =    $updateBilldeskTrans->auth_id;
                            }
                            $savePayment->save();
                        }
                        $update_multi_payment   =   Multipayment::findOrFail($updateBilldeskTrans->pay_type_id);
                        $update_multi_payment->status   =   "paid";
                        $update_multi_payment->update();
                        return redirect($updateBilldeskTrans->url)->with("success", "Payment of INR $TxnAmount is successfully received. Your transaction reference no is $TxnReferenceNo");
                    }
                    else{
                        return "other then invoice";
                    }
                }
                elseif($statusToUpdate  ==  "failed"){
                    //redirect url dynamic
                    /*if ($updateBilldeskTrans->pay_type=="invoice") {
                        $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);*/
                        return redirect($updateBilldeskTrans->url)->with("error", "S2S Payment failed !");
                    //}
                    //return "failed";
                }
                else{
                    return "other";
                }
            }
            else{
                //dd("s2s not pending");
                /*if ($updateBilldeskTrans->pay_type=="invoice") {
                    $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);*/
                    return redirect($updateBilldeskTrans->url)->with("success", "Payment successful !");
                    //return redirect($updateBilldeskTrans->url)->with("error", "S2S Status not pending after response !");
                //}
                //return 'Not pending';
            }
        }
        else{
            return "checksum doesnot match";
        }

    }
    //billdesk response
    public function paymentResponseFromBillDesk(Request $request)
    {
        if(!$request->has('msg'))
        {
            return "msg unavailable!";
        }
        $receivedMessage = $request->msg;
        //return $receivedMessage;
        $parsedMessageArray = explode("|", $receivedMessage);

        $MerchantID         = $parsedMessageArray[0];
        $paymentAppID       = $parsedMessageArray[1];
        $TxnReferenceNo     = $parsedMessageArray[2];
        $BankReferenceNo    = $parsedMessageArray[3];
        $TxnAmount          = $parsedMessageArray[4];
        $BankID             = $parsedMessageArray[5];
        $BankMerchantID     = $parsedMessageArray[6];
        $TxnType            = $parsedMessageArray[7];
        $CurrencyName       = $parsedMessageArray[8];
        $ItemCode           = $parsedMessageArray[9];
        $SecurityType       = $parsedMessageArray[10];
        $SecurityID         = $parsedMessageArray[11];
        $SecurityPassword   = $parsedMessageArray[12];
        $TxnDate            = $parsedMessageArray[13];
        $AuthStatus         = $parsedMessageArray[14];
        $SettlementType     = $parsedMessageArray[15];
        $AdditionalInfo1    = $parsedMessageArray[16];
        $AdditionalInfo2    = $parsedMessageArray[17];
        $AdditionalInfo3    = $parsedMessageArray[18];
        $AdditionalInfo4    = $parsedMessageArray[19];
        $AdditionalInfo5    = $parsedMessageArray[20];
        $AdditionalInfo6    = $parsedMessageArray[21];
        $AdditionalInfo7    = $parsedMessageArray[22];
        $ErrorStatus        = $parsedMessageArray[23];
        $ErrorDescription   = $parsedMessageArray[24];
        $CheckSumReceived   = $parsedMessageArray[25];

        $messageWdoutChecksum = $MerchantID . "|" . $paymentAppID . "|" . $TxnReferenceNo . "|" . $BankReferenceNo . "|" . $TxnAmount . "|" . $BankID . "|" . $BankMerchantID . "|" . $TxnType . "|" . $CurrencyName . "|" . $ItemCode . "|" . $SecurityType . "|" . $SecurityID . "|" . $SecurityPassword . "|" . $TxnDate . "|" . $AuthStatus . "|" . $SettlementType . "|" . $AdditionalInfo1 . "|" . $AdditionalInfo2 . "|" . $AdditionalInfo3 . "|" . $AdditionalInfo4 . "|" . $AdditionalInfo5 . "|" . $AdditionalInfo6 . "|" . $AdditionalInfo7 . "|" . $ErrorStatus . "|" . $ErrorDescription;
        $TxnDate            = Carbon::parse($parsedMessageArray[13])->format('Y-m-d H:i:s');
        $CheckSumGenerated = $this->checkSumGenerate($messageWdoutChecksum);

        if ($CheckSumGenerated == $CheckSumReceived) {
            //echo "my response";
            if ($AuthStatus == 0300 || $AuthStatus == "0300")  //successful transaction
            {
                $statusToUpdate = "success";
            } else {
                $statusToUpdate = "failed";
            }
            //dd($AuthStatus);
            $updateBilldeskTrans = BilldeskTransaction::findOrFail($paymentAppID);
            /*$myLogin = Login::find($updateBilldeskTrans->auth_id);
            Auth::login($myLogin);*/

            if ($updateBilldeskTrans->payment_status == "pending") {
                $updateBilldeskTrans->payment_status     =   $statusToUpdate;
                $updateBilldeskTrans->response_msg       =   $receivedMessage;
                $updateBilldeskTrans->closed_on          =   $TxnDate;
                $updateBilldeskTrans->auth_status        =   $AuthStatus;
                $updateBilldeskTrans->BankReferenceNo    =   $BankReferenceNo;
                $updateBilldeskTrans->TxnReferenceNo     =   $TxnReferenceNo;
                $updateBilldeskTrans->TxnAmount          =   $TxnAmount;
                $updateBilldeskTrans->BankID             =   $BankID;
                $updateBilldeskTrans->handled_by         =   "s2s";
                $updateBilldeskTrans->update();

                if ($statusToUpdate == "success") {
                    //save payment
                    if ($updateBilldeskTrans->pay_type =="invoice") {
                        $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id = $updateBilldeskTrans->pay_type_id;
                        $savePayment->paid_amount = $TxnAmount;
                        $savePayment->payment_type = "online";
                        $savePayment->payment_method = "online";
                        $savePayment->transaction_id = $TxnReferenceNo;
                        $savePayment->payment_date = $TxnDate;
                        $savePayment->paid_by = "online";
                        if ($this->account_no<>null) {
                            //$findAccountNo = FinanceAccount::where('account_number', $this->account_no)->first();
                            //if ($findAccountNo) {
                            $savePayment->account_id = $this->account_no;
                            //}
                        }
                        if ($updateBilldeskTrans->auth_id){
                            $savePayment->collector_id =    $updateBilldeskTrans->auth_id;
                        }

                        if ($savePayment->save()) {
                            //dd('after payment save before otp send');
                            //sms
                            /*$result = "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successful. Your transaction reference no is $TxnReferenceNo";
                            $details['toSMS'] = $AdditionalInfo2;
                            $details['body'] = $result;
                            otpJob::dispatch($details)->delay(now()->addSeconds(5));*/
                            //dd('after otp send');
                            //redirect url dynamic
                            return redirect($updateBilldeskTrans->url)->with("success", "Payment of INR $TxnAmount for Invoice no: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");
                        }
                        /*return redirect()->route('view-fees-invoices', Hashids::encode($invoice->fees_id))->with("success", "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");*/
                        //mobile
                        //return redirect()->route('mobile-all-invoice')->with("success", "Payment of INR $TxnAmount for Invoice id: $invoice->invoice_id is successfully received. Your transaction reference no is $TxnReferenceNo");
                    }
                    elseif ($updateBilldeskTrans->pay_type =="multiinvoice"){
                        $invoices   =   MultipaymentInvoice::where('multipayment_id',$updateBilldeskTrans->pay_type_id)->get();
                        foreach ($invoices as $sin_inv){
                            //$invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id']);
                            $savePayment = new FinanceInvoicePayment();
                            $savePayment->invoice_id        = $sin_inv->invoice_id;
                            $savePayment->paid_amount       = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id))-MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                            $savePayment->payment_type      = "online";
                            $savePayment->payment_method    = "online";
                            $savePayment->transaction_id    = $TxnReferenceNo;
                            $savePayment->payment_date      = $TxnDate;
                            $savePayment->paid_by           = "online";
                            if ($this->account_no<>null) {
                                $savePayment->account_id = $this->account_no;
                            }
                            if ($updateBilldeskTrans->auth_id){
                                $savePayment->collector_id =    $updateBilldeskTrans->auth_id;
                            }
                            $savePayment->save();
                        }
                        $update_multi_payment   =   Multipayment::findOrFail($updateBilldeskTrans->pay_type_id);
                        $update_multi_payment->status   =   "paid";
                        $update_multi_payment->update();
                        return redirect($updateBilldeskTrans->url)->with("success", "Payment of INR $TxnAmount is successfully received. Your transaction reference no is $TxnReferenceNo");
                    }
                    else{
                        return "other then invoice";
                    }
                }
                elseif($statusToUpdate  ==  "failed"){
                    //redirect url dynamic
                    /*if ($updateBilldeskTrans->pay_type=="invoice") {
                        $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);*/
                    return redirect($updateBilldeskTrans->url)->with("error", "S2S Payment failed !");
                    //}
                    //return "failed";
                }
                else{
                    return "other";
                }
            }
            else{
                //dd("s2s not pending");
                /*if ($updateBilldeskTrans->pay_type=="invoice") {
                    $invoice = FinanceInvoice::findOrFail($updateBilldeskTrans->pay_type_id, ['invoice_id', 'fees_id']);*/
                return redirect($updateBilldeskTrans->url)->with("success", "Payment successful !");
                //return redirect($updateBilldeskTrans->url)->with("error", "S2S Status not pending after response !");
                //}
                //return 'Not pending';
            }
        }
        else{
            return "checksum doesnot match";
        }

    }

    public function paymentResponseFromFederalByS2S(Request $request){
        $path = storage_path() . "/json/federal.json";
//        dd('a');
        if(isset($_GET['msg'])){
            $msg = trim($_GET['msg']);
//            dd($msg);
            $msg_arr = explode("|", $msg);
            $count = count($msg_arr);
            $hash = $msg_arr[$count-1]; //Last hash value in pipe generated response
            $mer_array = json_decode(file_get_contents($path), true);
            $updated_array = array_slice($msg_arr,0,$count-1,false);
            $new_array = array_push($updated_array,$mer_array['salt']);
            $updated_msg = implode("|", $updated_array);
            //dd($new_array,$updated_array,$hash,$updated_msg);
            $hashed = hash('sha512',$updated_msg); //Hash value of pipe generated response except last value
            if($hash == $hashed)
            {
//                dd($msg_arr);
                echo $msg_arr[3].'|'.$msg_arr[5].'|1|$hash == $hashed';
                //id $msg_arr[3]
                //save
                //status==success $msg_arr[0]
                //invoice paid

//                dd($msg_arr[3]."aa");
                $findBilldeskTransaction    =   BilldeskTransaction::findOrFail($msg_arr[3]);
//                dd($msg_arr[3]."bb");
                if ($findBilldeskTransaction->payment_status=="pending"||$findBilldeskTransaction->payment_status=="0399"){
                    $findBilldeskTransaction->response_msg          =   $msg;
                    $findBilldeskTransaction->payment_status        =   $msg_arr[0];
                    $findBilldeskTransaction->closed_on             = Carbon::parse($msg_arr[8])->format('Y-m-d H:i:s');
                    $findBilldeskTransaction->auth_status           = $msg_arr[0];
                    $findBilldeskTransaction->BankReferenceNo       = $msg_arr[4];
                    $findBilldeskTransaction->TxnReferenceNo        = $msg_arr[5];
                    $findBilldeskTransaction->TxnAmount             = $msg_arr[6];
                    $findBilldeskTransaction->BankID                = $msg_arr[4];
                    $findBilldeskTransaction->update();
//                    dd('aa');
                    if ($msg_arr[0]=="0300"){
                        if ($findBilldeskTransaction->pay_type == "invoice") {
                            $invoice = FinanceInvoice::findOrFail($findBilldeskTransaction->pay_type_id, ['id','invoice_id', 'fees_id', 'tot_paid_amount']);
                            $invoice->tot_paid_amount = $msg_arr[6];
                            $invoice->update();
//                            dd($invoice);
                            $savePayment = new FinanceInvoicePayment();
                            $savePayment->invoice_id        = $findBilldeskTransaction->pay_type_id;
                            $savePayment->paid_amount       = $msg_arr[6];
                            $savePayment->payment_type      = "online";
                            $savePayment->payment_method    = "online";
                            $savePayment->transaction_id    = $msg_arr[5];
                            $savePayment->payment_date      = Carbon::parse($msg_arr[8])->format('Y-m-d H:i:s');
                            $savePayment->paid_by           = "online";
                            if ($this->account_no <> null) {
                                $savePayment->account_id = $this->account_no;
                            }
                            if ($findBilldeskTransaction->auth_id) {
                                $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                            }

                            if ($savePayment->save()) {

                            } else {
                            }
                        }
                        elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                            //dd('aa');
                            $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                            foreach ($invoices as $sin_inv) {
                                $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['id','invoice_id', 'fees_id', 'tot_paid_amount','tot_amount']);

                                if (!FinanceInvoicePayment::where([
                                    'invoice_id'    =>  $sin_inv->invoice_id,
                                    'transaction_id'    =>  $request->AtomTxnId
                                ])->exists()) {
                                    $savePayment = new FinanceInvoicePayment();
                                    $savePayment->invoice_id = $sin_inv->invoice_id;
                                    $savePayment->paid_amount = $invoice->tot_amount;
//                            $savePayment->paid_amount   = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                                    $savePayment->payment_type = "online";
                                    $savePayment->payment_method = "online";
                                    $savePayment->transaction_id = $msg_arr[5];
                                    $savePayment->payment_date = Carbon::parse($msg_arr[8])->format('Y-m-d H:i:s');
                                    $savePayment->paid_by = "online";
                                    if ($this->account_no <> null) {
                                        $savePayment->account_id = $this->account_no;
                                    }
                                    if ($findBilldeskTransaction->auth_id) {
                                        $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                                    }
                                    $savePayment->save();
                                    $invoice->tot_paid_amount = $invoice->tot_amount;
                                    $invoice->update();
                                }
                            }
//                    dd($findBilldeskTransaction->pay_type_id);
                            $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                            $update_multi_payment->status = "paid";
                            $update_multi_payment->update();
//                    dd('zz1');
//                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                        }
                        else {
                        }
                    }
                }



            }
            else
            {
                dd($hash,$hashed);
                echo $msg_arr[3].'|'.$msg_arr[5].'|0' ." hash == hashed";
            }
        }
        else
        {
            echo "ERROR !!! Invalid Input.";
        }
    }

    public function checkPayment(Request $request){
//        dd($request->all());
        DB::beginTransaction();
        try {
            $payment_gateway    =   MyHelper::getPaymentGateway();
//            dd($payment_gateway);

            $order_type = "invoice";
            $order_id   = Hashids::decode($request->invoice_id)[0];
            $my_inv     = FinanceInvoice::findOrFail($order_id,['invoice_id','type','type_id']);
            $amt        = $request->amount;
            $thisURL    = $request->thisURL;

            //invoice applicable unique_id
            $user_unique_id =   MyHelper::retrieveUniqueId($my_inv->type,$my_inv->type_id);

            //

            $check  =   false;
            //check payment
            if ($order_type=="invoice") {
                $invoice_tot        = MyHelper::getInvoiceTotal($request->invoice_id);
                $invoice_tot_paid   = MyHelper::getInvoicePaymentAmount($request->invoice_id);
                $remainingAmount    = $invoice_tot - $invoice_tot_paid;
                if ($remainingAmount >= $amt) {
                    $fees_detail = FinanceFee::findOrFail(FinanceInvoice::findOrFail($order_id, array('fees_id'))->fees_id);
                    if ($fees_detail->partial_payment == 1) {
                        $check  =   true;
                    } else if ($fees_detail->partial_payment == 0) {
                        if ($remainingAmount == $amt) {
                            $check  =   true;
                        } else {
                            return response()->json([
                                'status'    =>  'error',
                                'message'   =>  'Partial Payment Unavailable'
                            ]);
                        }
                    } else {
                    }
                } else {
                    return response()->json([
                        'status'    =>  'error',
                        'message'   =>  'Payment amount cant be greater then remaining amount'
                    ]);
                }
            }
            else{

            }
            //end check payment

            if ($check) {
                $email      =   MyHelper::getUserContactDetail(Auth::user()->user_type,Auth::user()->user_id,'email');
                if($email==null){
                    $email  =   "abinash@apexaspire.in";
                }
                $mobile_no  =   MyHelper::getUserContactDetail(Auth::user()->user_type,Auth::user()->user_id,'phone');
                if ($order_type=="invoice") {
                    $myInvoice = FinanceInvoice::findOrFail($order_id);
                    if ($myInvoice->type=="student"){
                        $student    =   AdmittedStudent::findOrFail($myInvoice->type_id);
                        if ($student->parent_id<>null){
                            $parent =   ParentGuardian::findOrFail($student->parent_id);
                            if ($parent){
                                if ($parent->mobile<>null){
                                    $mobile_no  =   $parent->mobile;
                                }
                                if ($parent->email<>null){
                                    $email  =   $parent->email;
                                }
                            }
                        }
                    }
                }
                $amout      = $amt;
                //same from atom & billdesk start
                $newTrans = new BilldeskTransaction;
                $newTrans->pay_type = $order_type;
                $newTrans->pay_type_id = $order_id;
                $newTrans->auth_id = Auth::id();
                $newTrans->initiated_on = Carbon::now();
                $newTrans->save();
                //same from atom & billdesk end

                if ($payment_gateway->type=="atom") {
                    //atom start
                    $atomDetails = AtomPayment::atomDetailsNew();
//                dd($atomDetails);

                    $login = $atomDetails->login;
                    $password = $atomDetails->password;
                    $product_id = $atomDetails->product_id;
                    $encRequestKey = $atomDetails->encRequestKey;
                    $decResponseKey = $atomDetails->decResponseKey;
                    $api_url = $atomDetails->api_url;
                    $payData = array(
                        'login' => $login,
                        'password' => $password,
                        'amount' => $amout,
                        'prod_id' => $product_id,
                        'txnId' => $newTrans->id,
                        'date' => date('Y-m-d H:i:s'),
                        'encKey' => $encRequestKey,
                        'decKey' => $decResponseKey,
                        'payUrl' => $api_url,
                        'email' => $email,
                        'mobile' => $mobile_no,
                        'txnCurrency' => 'INR',
                        'return_url' => \route('response-atom'),
                        'custAccNo' => $atomDetails->custAccNo,
                        'udf1' => $newTrans->id,  // optional
                        'udf2' => $my_inv->invoice_id,  // optional
                        'udf3' => $user_unique_id,  // optional
                        'udf4' => $email,  // optional
                        'udf5' => $mobile_no   // optional
                    );

                    $atomTokenId = $this->createTokenId($payData);
                    $options = (object)[
                        "atomTokenId" => $atomTokenId,
                        "merchId" => $payData['login'],
                        "custEmail" => $payData['email'],
                        "custMobile" => $payData['mobile'],
                        "returnUrl" => $payData['return_url']
                    ];
//                dd($atomTokenId,$options);

                    $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
                    $findBilldeskTransaction->request_msg = $atomTokenId;
                    $findBilldeskTransaction->url = $thisURL;
                    $findBilldeskTransaction->update();

//                echo $result;
                    //atom end
                    DB::commit();
                    return response()->json([
                        'status' => 'success',
                        'result' => $options
                    ]);
                }
                elseif($payment_gateway->type=="federal"){
                    $path = storage_path() . "/json/federal.json";
                    $mer_array = json_decode(file_get_contents($path), true);
                    $fed_data   =   [
                        "marchantId" => $mer_array['merchantCode'],
                        "salt" => $mer_array['salt'],
                        "txnId" => (string)$newTrans->id,
                        "amount" => (string)$amt,
                        "currencycode" => "INR",
                        "schemecode" => $mer_array['merchantSchemeCode'],
                        "consumerId" => "c111799",
                        "mobileNumber" => $mobile_no,
                        "email" => $email,
                        "customerName" => "$user_unique_id",
                        "accNo" => null,
                        "accountName" => null,
                        "ifscCode" => null,
                        "accountType" => null,
                        "aadharNumber" => null,
                        "debitStartDate" => null,
                        "debitEndDate" => null,
                        "maxAmount" => null,
                        "amountType" => null,
                        "frequency" => null,
                        "cardNumber" => null,
                        "expMonth" => null,
                        "expYear" => null,
                        "cvvCode" => null,
                        "paymentModeOrder" => $mer_array['paymentModeOrder'],
                    ];
                    $request->merge($fed_data);
//
                    $datastring = $request->marchantId . "|" . $request->txnId . "|" . $request->amount . "|" . "|" . $request->consumerId . "|" . $request->mobileNumber . "|" . $request->email . "||||||||||" . $request->salt;

                    $hashVal = hash('sha512', $datastring);
                    $paymentDetails = array(
                        'marchantId' => $mer_array['merchantCode'],
                        'txnId' => (string)$newTrans->id,
                        'amount' =>(string)$amt,
                        'mobileNumber' => $mobile_no,
                        'email' => $email,
                        'customerName' => "$user_unique_id",
                        'currencycode' => $request->currencycode,
                        'schemecode' => $request->schemecode,
                        'consumerId' => "c111799",
                        'accNo' => "",
                        'accountName' => "",
                        'aadharNumber' => "",
                        'ifscCode' => "",
                        'accountType' => "",
                        'debitStartDate' => "",
                        'debitEndDate' => "",
                        'maxAmount' => "",
                        'amountType' => "",
                        'frequency' => "",
                        'cardNumber' => "",
                        'expMonth' => "",
                        'expYear' => "",
                        'cvvCode' => "",
//                        "paymentModeOrder" => explode(',',$mer_array['paymentModeOrder']),
                        'hash' => $hashVal,
                        'returnUrl' => \route('response-federal'),
                    );
//                    dd($paymentDetails);
                    $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
                    $findBilldeskTransaction->request_msg = $datastring;
                    $findBilldeskTransaction->url = $thisURL;
                    $findBilldeskTransaction->update();
                    DB::commit();
                    return response()->json([
                        'status' => 'success',
                        'paymentDetails'    =>  $paymentDetails
                    ]);

                }
                elseif($payment_gateway->type=="billdesk"){
                    $billdeskDetails = Billdesk::billdeskDetails();
                    $headers = ["alg" => "HS256", "clientid" => $billdeskDetails->client_id]; // clientid given by billdesk

                    $dateTime= new \DateTime('now',new \DateTimeZone('Asia/Kolkata'));
                    $formattedDateTime= $dateTime->format('Y-m-d\TH:i:sP');

                    $order_date= $formattedDateTime;

                    $amount=$amout;

                    $payload = [
                        "mercid" => $billdeskDetails->merchant_id, // your merchantid given by billdesk
                        "orderid" => $newTrans->id, // must be unique for every request
                        "amount" => $amount,
                        "order_date" => $order_date,
                        "currency" => "356", // for INR
                        "ru" => \route('response-ru-billdesk'), // your callback url where response willbe post
                        "additional_info" => [
                            "additional_info1" => 'q34324',
                            "additional_info2" => 'dsaasaasd',
                        ],
                        "itemcode" => "DIRECT",
                        "device" => [
                            "init_channel" => "internet",
                            "ip" => $_SERVER['REMOTE_ADDR'], // your device ip address

                            "accept_header" => "text/html",
                            "user_agent"=> "Mozilla/5.0(WindowsNT10.0;WOW64;rv:51.0)Gecko/20100101 Firefox/51.0",
                            "fingerprintid"=>"61b12c18b5d0cf901be34a23ca64bb19",
                            "browser_tz"=>"-330",
                            "browser_color_depth"=>"32",
                            "browser_java_enabled"=>"false",
                            "browser_screen_height"=>"601",
                            "browser_screen_width"=>"657",
                            "browser_language"=>"en-US",
                            "browser_javascript_enabled"=>"true"
                        ]
                    ];
//                    dd($payload,$headers);

//                    $this->load->library('jwt');

                    $curl_payload = JWT::encode($payload, $billdeskDetails->checksum_key,"HS256",null,$headers); // you should use Firebase/JWT library to encrypt the response

//                    $ch = curl_init( 'https://uat1.billdesk.com/u2/payments/ve1_2/orders/create');
                    $ch = curl_init( 'https://api.billdesk.com/payments/ve1_2/orders/create');

                    $tracid=rand(1111,9999);
                    $bd_timestamp   =   Carbon::now()->format('YmdHis');
                    $ch_headers = array(
                        "Content-Type: application/jose",
                        "accept: application/jose",
                        "BD-Traceid:".$tracid,
                        "BD-Timestamp:".$bd_timestamp
                    );
                    curl_setopt( $ch, CURLOPT_HTTPHEADER, $ch_headers);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt( $ch, CURLOPT_POSTFIELDS, $curl_payload);
                    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );

                    $result = curl_exec($ch);
//                    dd($result);

                    curl_close($ch);




                    /*****************************************/
                    // Billdesk Response
                    /*****************************************/
                    $data   =   [];
                    $launch_billdesk = false;
                    try{
                        $result_decoded =JWT::decode($result,new Key($billdeskDetails->checksum_key, 'HS256'));
//                        dd($result_decoded);

                        $result_array = (array) $result_decoded;

                        if($result_decoded->status == 'ACTIVE') {
                            $bdorderid= $result_decoded->bdorderid;
                            $autharray= $result_decoded->links[1];



                            $headersArray= $autharray->headers;
                            $authorization_token=$headersArray->authorization;

                            $data['authorization_token']= $authorization_token;
                            $data['bdorderid']= $bdorderid;
                            $data['merchantId']= $billdeskDetails->merchant_id;
                            $data['returnUrl']= \route('response-ru-billdesk');

                            $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
                            $findBilldeskTransaction->request_msg = "bd_order_id-".$bdorderid."Order_id-".$newTrans->id."order_date-".$order_date."Amount-".$amount."Traceid-".$tracid."bd_timestamp-".$bd_timestamp;
                            $findBilldeskTransaction->url = $thisURL;
                            $findBilldeskTransaction->update();

                            // lauching billdesk payment page
                            DB::commit();
                            return response()->json([
                                'status' => 'success',
                                'billdesk_data'  =>  $data
                            ]);



                        } else { // Response error
                            echo "Response error";
                            dd($result_decoded);
                        }

                    } catch (\Exception $e) {
                        dd($e->getMessage());
                    }
                }
                elseif ($payment_gateway->type=="easebuzz") {
                    $easebuzzDetails = EasebuzzPayment::EasebuzzDetails();
                    $amount = $amt;
                    $key = $easebuzzDetails->merchant_key;
                    $salt = $easebuzzDetails->salt;
                    $env = $easebuzzDetails->env;

                    $FinanceFees = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                        ->where(['fi.id' => $order_id])
                        ->first(['finance_fees.account_id']);

                     if($FinanceFees){
                         $FinanceAccount = FinanceAccount::findOrFail($FinanceFees->account_id);
                     }

                    $param = array(
                        "key" => $key,
                        "txnid" => $newTrans->id,
                        "amount" => $amount,
                        "firstname" => "aaaaa",
                        "email" => $email,
                        "phone" => $mobile_no,
                        "productinfo" => "Laptop",
                        "surl" => \route('response-easebuzz'),
                        "furl" => \route('response-easebuzz'),
                        'udf1' => $newTrans->id,  // optional
                        'udf2' => $my_inv->invoice_id,  // optional
                        'udf3' => $user_unique_id,  // optional
                        'udf4' => $email,  // optional
                        'udf5' => $mobile_no,   // optional
                        "address1" => "aaaa",
                        "address2" => "aaaa",
                        "city" => "aaaa",
                        "state" => "aaaa",
                        "country" => "aaaa",
                        "zipcode" => "123123",
                     //   "split_payments" => '{'.$FinanceAccount->split_label.': '.$amount.'}'
                        'split_payments' => json_encode(array(
                            $FinanceAccount->split_label => $amount
                        ))
                    );

                    $payebz = new PayWithEasebuzzLib($key, $salt, $env);
                    $result = $payebz->initiatePaymentAPI($param, false);
                    //print_r($result);exit;
                    if($result)
                    {
                        //$result = json_decode($result);
                        //return redirect("https://testpay.easebuzz.in/pay/".$result->access_key);

                    }

                    $options = (object)[
                        "result" => json_decode($result),
                        "key" => $param['key'],
                        "custEmail" => $param['email'],
                        "custMobile" => $param['phone'],
                        "returnUrl" => $param['surl']
                    ];

//dd($options->result->access_key);
                    $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
                    $findBilldeskTransaction->request_msg = $result;
                    $findBilldeskTransaction->url = $thisURL;
                 //   dd($findBilldeskTransaction);
                    $findBilldeskTransaction->update();

         //       echo $result;
                    //easebuzz end

                    DB::commit();
                    return response()->json([
                        'status' => 'success',
                        'options' => $options
                    ]);
                }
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

    public function paymentResponseFromAtom(Request $request){
//        dd($request->all());
        $data = $request->encData;
        $atomDetails    =   AtomPayment::atomDetailsNew();

        // change decryption key below for production
        $decData = $this->decrypt($data, $atomDetails->decSalt, $atomDetails->decKey);
        $jsonData = json_decode($decData, true);
        $findBilldeskTransaction                = BilldeskTransaction::findOrFail($jsonData['payInstrument']['extras']['udf1']);
        if($jsonData['payInstrument']['responseDetails']['statusCode'] == 'OTS0000'){
            echo 'Payment status = Transaction Successful';
            echo "<br>";
            echo 'Transaction id = '.$jsonData['payInstrument']['merchDetails']['merchTxnId'];
            echo "<br>";
            echo 'Transaction date = '.$jsonData['payInstrument']['merchDetails']['merchTxnDate'];
            echo "<br>";
            echo 'Bank transaction id = '.$jsonData['payInstrument']['payModeSpecificData']['bankDetails']['bankTxnId'];

            if ($findBilldeskTransaction->payment_status=="pending") {
//                $findBilldeskTransaction->response_msg = $decrypted;
                $findBilldeskTransaction->closed_on = Carbon::now();
                $findBilldeskTransaction->auth_status = $jsonData['payInstrument']['responseDetails']['message'];
                $findBilldeskTransaction->payment_status = $jsonData['payInstrument']['responseDetails']['message'];
                $findBilldeskTransaction->BankReferenceNo = $jsonData['payInstrument']['payModeSpecificData']['bankDetails']['bankTxnId'];
                $findBilldeskTransaction->TxnReferenceNo = $jsonData['payInstrument']['payDetails']['atomTxnId'];
                $findBilldeskTransaction->TxnAmount = $jsonData['payInstrument']['payDetails']['amount'];
                $findBilldeskTransaction->BankID = $jsonData['payInstrument']['payModeSpecificData']['bankDetails']['otsBankName'];
                $findBilldeskTransaction->update();

                    if ($findBilldeskTransaction->pay_type == "invoice") {
                        $invoice = FinanceInvoice::findOrFail($findBilldeskTransaction->pay_type_id, ['invoice_id', 'fees_id', 'tot_paid_amount']);
                        $invoice->tot_paid_amount = $jsonData['payInstrument']['payDetails']['amount'];
//                        $invoice->tot_paid_amount = $invoice->tot_paid_amount + $equalSplit["amt"];
                        $invoice->update();
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id = $findBilldeskTransaction->pay_type_id;
                        $savePayment->paid_amount = $jsonData['payInstrument']['payDetails']['amount'];
                        $savePayment->payment_type = "online";
                        $savePayment->payment_method = "online";
                        $savePayment->transaction_id = $jsonData['payInstrument']['payDetails']['atomTxnId'];
                        $savePayment->payment_date = Carbon::now();
                        $savePayment->paid_by = "online";
                        if ($this->account_no <> null) {
                            $savePayment->account_id = $this->account_no;
                        }
                        if ($findBilldeskTransaction->auth_id) {
                            $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                        }

                        if ($savePayment->save()) {
                            return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount for Invoice no: $invoice->invoice_id  is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");

                            //echo "Success";
                        } else {
                        }
                    }
                    elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                        //dd('aa');
                        $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                        foreach ($invoices as $sin_inv) {
                            $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id', 'tot_paid_amount','tot_amount']);
                            if (!FinanceInvoicePayment::where([
                                'invoice_id'    =>  $sin_inv->invoice_id,
                                'transaction_id'    =>  $jsonData['payInstrument']['payDetails']['atomTxnId']
                            ])->exists()) {
                                $savePayment = new FinanceInvoicePayment();
                                $savePayment->invoice_id = $sin_inv->invoice_id;
                                $savePayment->paid_amount = $invoice->tot_amount;;
//                                $savePayment->paid_amount = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                                $savePayment->payment_type = "online";
                                $savePayment->payment_method = "online";
                                $savePayment->transaction_id = $jsonData['payInstrument']['payDetails']['atomTxnId'];
                                $savePayment->payment_date = Carbon::now();
                                $savePayment->paid_by = "online";
                                if ($this->account_no <> null) {
                                    $savePayment->account_id = $this->account_no;
                                }
                                if ($findBilldeskTransaction->auth_id) {
                                    $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                                }
                                $savePayment->save();
                                $invoice->tot_paid_amount = $invoice->tot_amount;
                                $invoice->update();
                            }
                        }
//                    dd($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment->status = "paid";
                        $update_multi_payment->update();
//                    dd('zz1');
                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                    }
                    else {

                    }


            }
        }else{
            return redirect($findBilldeskTransaction->url)->with("error", "Failed");
        }
        /*echo "<pre>";
        print_r($jsonData);*/

        /*dd('zz');


        $atomDetails    =   AtomPayment::atomDetails();
        $decHashKey =$atomDetails->decHashKey;
        $decSaltKey =$atomDetails->decSaltKey;
        $decKey     =$atomDetails->decKey;

        // to decrypt data
        $decrypted = $this->decrypt($_POST["encdata"], $decSaltKey, $decKey);

        $array_response = explode($atomDetails->delimiter, $decrypted); //change & to | for production
        //dd($array_response);
        $equalSplit = array();
        foreach ($array_response as $ar) {
            $equalSub = explode('=', $ar);
            if(!empty($equalSub[1]) && !empty($equalSub[0])){
                $temp = array(
                    $equalSub[0] => $equalSub[1],
                );
                $equalSplit += $temp;
            }
        }
        //dd($equalSplit);

        $str = $equalSplit["mmp_txn"].$equalSplit["mer_txn"].$equalSplit["f_code"].$equalSplit["prod"].$equalSplit["discriminator"].$equalSplit["amt"].$equalSplit["bank_txn"];

        $signature =  hash_hmac("sha512",$str,$decHashKey,false);

        // signature verification
        if($signature == $equalSplit["signature"]){
            $findBilldeskTransaction                = BilldeskTransaction::findOrFail($equalSplit['udf1']);
            if ($findBilldeskTransaction->payment_status=="pending") {
                $findBilldeskTransaction->response_msg = $decrypted;
                $findBilldeskTransaction->closed_on = Carbon::now();
                $findBilldeskTransaction->auth_status = $equalSplit['f_code'];
                $findBilldeskTransaction->payment_status = $equalSplit['f_code'];
                $findBilldeskTransaction->BankReferenceNo = $equalSplit["bank_txn"];
                $findBilldeskTransaction->TxnReferenceNo = $equalSplit["ipg_txn_id"];
                $findBilldeskTransaction->TxnAmount = $equalSplit["amt"];
                $findBilldeskTransaction->BankID = $equalSplit["bank_name"];
                $findBilldeskTransaction->update();
                if ($equalSplit['f_code'] == "Ok") {
                    if ($findBilldeskTransaction->pay_type == "invoice") {
                        $invoice = FinanceInvoice::findOrFail($findBilldeskTransaction->pay_type_id, ['invoice_id', 'fees_id', 'tot_paid_amount']);
                        $invoice->tot_paid_amount = $equalSplit["amt"];
//                        $invoice->tot_paid_amount = $invoice->tot_paid_amount + $equalSplit["amt"];
                        $invoice->update();
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id = $findBilldeskTransaction->pay_type_id;
                        $savePayment->paid_amount = $equalSplit["amt"];
                        $savePayment->payment_type = "online";
                        $savePayment->payment_method = "online";
                        $savePayment->transaction_id = $equalSplit["mmp_txn"];
                        $savePayment->payment_date = Carbon::now();
                        $savePayment->paid_by = "online";
                        if ($this->account_no <> null) {
                            $savePayment->account_id = $this->account_no;
                        }
                        if ($findBilldeskTransaction->auth_id) {
                            $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                        }

                        if ($savePayment->save()) {
                            return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount for Invoice no: $invoice->invoice_id  is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");

                            //echo "Success";
                        } else {
                        }
                    }
                    elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                        //dd('aa');
                        $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                        foreach ($invoices as $sin_inv) {
                            $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id', 'tot_paid_amount']);

                            $savePayment = new FinanceInvoicePayment();
                            $savePayment->invoice_id = $sin_inv->invoice_id;
                            $savePayment->paid_amount = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                            $savePayment->payment_type = "online";
                            $savePayment->payment_method = "online";
                            $savePayment->transaction_id = $equalSplit["mmp_txn"];
                            $savePayment->payment_date = Carbon::now();
                            $savePayment->paid_by = "online";
                            if ($this->account_no <> null) {
                                $savePayment->account_id = $this->account_no;
                            }
                            if ($findBilldeskTransaction->auth_id) {
                                $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                            }
                            $savePayment->save();
                            $invoice->tot_paid_amount = $savePayment->paid_amount;
                            $invoice->update();
                        }
//                    dd($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment->status = "paid";
                        $update_multi_payment->update();
//                    dd('zz1');
                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                    }
                    else {

                    }

                }
                else if ($equalSplit['f_code'] == "F") {
                    return redirect($findBilldeskTransaction->url)->with("error", "Failed");
                }
                else if ($equalSplit['f_code'] == "C") {
                    return redirect($findBilldeskTransaction->url)->with("error", "Cancelled");
                }
                else {
                    return redirect($findBilldeskTransaction->url)->with("error", "Failed !");
                }
            }
            else{
                //if response is got after callback url
                if ($findBilldeskTransaction->payment_status=="SUCCESS"){
                    if ($equalSplit['f_code'] == "Ok") {
                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                    }
                }
                else {
                    if ($equalSplit['f_code'] == "F") {
                        return redirect($findBilldeskTransaction->url)->with("error", "Failed");
                    } else if ($equalSplit['f_code'] == "C") {
                        return redirect($findBilldeskTransaction->url)->with("error", "Cancelled");
                    } else {

                    }
                    return redirect($findBilldeskTransaction->url)->with("error","Already success");
                }
            }
        } else {
            echo "signature verification failed";
//            return redirect($findBilldeskTransaction->url)->with("error","Already success");
        }*/
    }

    private function getEasyBuzzSuccess($txId,$key,$salt){
        $url = "https://dashboard.easebuzz.in/transaction/v2.1/retrieve"; // Replace with the actual API URL

        $data = [
            'txnid' => $txId,
            'key' => $key,
            'hash' => hash('sha512', "$key|$txId|$salt")
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Encode as form data
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response);
    }
    public function paymentResponseFromEasebuzz(Request $request){
        \Log::info('payment response from android', [$request]);
        $param = $request->post();
        $txIdTmp = @$request->tx ?? null;
        $easebuzzDetails = EasebuzzPayment::EasebuzzDetails();

        $key = $easebuzzDetails->merchant_key;
        $salt = $easebuzzDetails->salt;
        $env = $easebuzzDetails->env;


        // change decryption key below for production

        if($txIdTmp != null){
            $r = $this->getEasyBuzzSuccess($txIdTmp,$key,$salt);

            if(!empty($r)  ){
                if($r->status == false){
                    return json_encode(['status' => false,'msg' => 'Payment transaction false']);
                }


                if($r->msg[0]->status == 'success'){
                    $findBilldeskTransaction   = BilldeskTransaction::findOrFail($txIdTmp);
                    $param = json_decode(json_encode($r->msg[0]), true);
                    $request->t = null;
                }
                else{
                    return json_encode(['status' => false,'msg' => 'Payment transaction false']);
                }
            }
        }else {

            $findBilldeskTransaction                = BilldeskTransaction::findOrFail($param['txnid']);
        }
        // echo '<pre>';
        // print_r($param);
        // die();
        if($param['status'] == 'success'){
            echo 'Payment status = Transaction Successful';
            echo "<br>";
            echo 'Transaction id = '.$param['txnid'];
            echo "<br>";
            echo 'Transaction date = '.$param['addedon'];
            echo "<br>";
            echo 'Bank transaction id = '.$param['bank_ref_num'];
            //dd($findBilldeskTransaction);
            if ($findBilldeskTransaction->payment_status=="pending") {
//                $findBilldeskTransaction->response_msg = $decrypted;
                $findBilldeskTransaction->closed_on = Carbon::now();
                $findBilldeskTransaction->auth_status = $param['error_Message'];
                #$findBilldeskTransaction->payment_status = $param['error_Message'];
                $findBilldeskTransaction->BankReferenceNo = $param['bank_ref_num'];
                $findBilldeskTransaction->TxnReferenceNo = $param['easepayid'];
                $findBilldeskTransaction->TxnAmount = $param['amount'];
                $findBilldeskTransaction->BankID = $param['bank_ref_num'];
                $findBilldeskTransaction->update();


                if ($findBilldeskTransaction->pay_type == "invoice") {

                    $invoice = FinanceInvoice::findOrFail((int)$findBilldeskTransaction->pay_type_id);

                    $invoice->tot_paid_amount = (int) $param['amount'];
                    //dd($invoice);
//                        $invoice->tot_paid_amount = $invoice->tot_paid_amount + $equalSplit["amt"];
// DB::enableQueryLog();
                    $invoice->update();
// dd(DB::getQueryLog());
                    $savePayment = new FinanceInvoicePayment();
                    $savePayment->invoice_id = $findBilldeskTransaction->pay_type_id;
                    $savePayment->paid_amount = $param['amount'];
                    $savePayment->payment_type = "online";
                    $savePayment->payment_method = "online";
                    $savePayment->transaction_id = $param['easepayid'];
                    $savePayment->payment_date = Carbon::now();
                    $savePayment->paid_by = "online";
                    if ($this->account_no <> null) {
                        $savePayment->account_id = $this->account_no;
                    }
                    if ($findBilldeskTransaction->auth_id) {
                        $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                    }

                    if ($savePayment->save()) {
                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount for Invoice no: $invoice->invoice_id  is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");

                        //echo "Success";
                    } else {
                    }
                }
                elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                    //dd('aa');
                    $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                    foreach ($invoices as $sin_inv) {
                        $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id', 'tot_paid_amount','tot_amount']);
                        if (!FinanceInvoicePayment::where([
                            'invoice_id'    =>  $sin_inv->invoice_id,
                            'transaction_id'    =>  $param['easepayid']
                        ])->exists()) {
                            $savePayment = new FinanceInvoicePayment();
                            $savePayment->invoice_id = $sin_inv->invoice_id;
                            $savePayment->paid_amount = $invoice->tot_amount;;
//                                $savePayment->paid_amount = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                            $savePayment->payment_type = "online";
                            $savePayment->payment_method = "online";
                            $savePayment->transaction_id = $param['easepayid'];
                            $savePayment->payment_date = Carbon::now();
                            $savePayment->paid_by = "online";
                            if ($this->account_no <> null) {
                                $savePayment->account_id = $this->account_no;
                            }
                            if ($findBilldeskTransaction->auth_id) {
                                $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                            }
                            $savePayment->save();
                            $invoice->tot_paid_amount = $invoice->tot_amount;
                            $invoice->update();
                        }
                    }
//                    dd($findBilldeskTransaction->pay_type_id);
                    $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                    $update_multi_payment->status = "paid";
                    $update_multi_payment->update();
//                    dd('zz1');
                    return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                }
                else {

                }


            }
        }else{
            return redirect($findBilldeskTransaction->url)->with("error", "Failed");
        }
    }

    public function paymentResponseFromFederal(Request $request){
        $response = $request->msg;
//        dd($response);
//        $res_msg = explode("|",$_POST['msg']);
//        dd($res_msg);

        $path = storage_path() . "/json/federal.json";

        $msg_arr = explode("|", $response);
        $count = count($msg_arr);
        $hash = $msg_arr[$count-1]; //Last hash value in pipe generated response
        $mer_array = json_decode(file_get_contents($path), true);
        $updated_array = array_slice($msg_arr,0,$count-1,false);
        $new_array = array_push($updated_array,$mer_array['salt']);
        $updated_msg = implode("|", $updated_array);
        //dd($new_array,$updated_array,$hash,$updated_msg);
        $hashed = hash('sha512',$updated_msg); //Hash value of pipe generated response except last value
        if($hash == $hashed)
        {
//                dd($msg_arr);
//            echo $msg_arr[3].'|'.$msg_arr[5].'|1|$hash == $hashed';
            //id $msg_arr[3]
            //save
            //status==success $msg_arr[0]
            //invoice paid

//                dd($msg_arr[3]."aa");
            $findBilldeskTransaction    =   BilldeskTransaction::findOrFail($msg_arr[3]);
//                dd($msg_arr[3]."bb");
            if ($findBilldeskTransaction->payment_status=="pending"||$findBilldeskTransaction->payment_status=="0399"){
                $findBilldeskTransaction->response_msg          =   $response;
                $findBilldeskTransaction->payment_status        =   $msg_arr[0];
                $findBilldeskTransaction->closed_on             = Carbon::parse($msg_arr[8])->format('Y-m-d H:i:s');
                $findBilldeskTransaction->auth_status           = $msg_arr[0];
                $findBilldeskTransaction->BankReferenceNo       = $msg_arr[4];
                $findBilldeskTransaction->TxnReferenceNo        = $msg_arr[5];
                $findBilldeskTransaction->TxnAmount             = $msg_arr[6];
                $findBilldeskTransaction->BankID                = $msg_arr[4];
                $findBilldeskTransaction->update();
//                    dd('aa');
                if ($msg_arr[0]=="0300"){
                    if ($findBilldeskTransaction->pay_type == "invoice") {
                        $invoice = FinanceInvoice::findOrFail($findBilldeskTransaction->pay_type_id, ['id','invoice_id', 'fees_id', 'tot_paid_amount']);
                        $invoice->tot_paid_amount = $msg_arr[6];
                        $invoice->update();
//                            dd($invoice);
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id        = $findBilldeskTransaction->pay_type_id;
                        $savePayment->paid_amount       = $msg_arr[6];
                        $savePayment->payment_type      = "online";
                        $savePayment->payment_method    = "online";
                        $savePayment->transaction_id    = $msg_arr[5];
                        $savePayment->payment_date      = Carbon::parse($msg_arr[8])->format('Y-m-d H:i:s');
                        $savePayment->paid_by           = "online";
                        if ($this->account_no <> null) {
                            $savePayment->account_id = $this->account_no;
                        }
                        if ($findBilldeskTransaction->auth_id) {
                            $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                        }

                        if ($savePayment->save()) {
                            return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount for Invoice no: $invoice->invoice_id  is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");

                        } else {
                        }
                    }
                    elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                        //dd('aa');
                        $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                        foreach ($invoices as $sin_inv) {
                            $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id', 'tot_paid_amount','tot_amount']);

                            if (!FinanceInvoicePayment::where([
                                'invoice_id'    =>  $sin_inv->invoice_id,
                                'transaction_id'    =>  $request->AtomTxnId
                            ])->exists()) {
                                $savePayment = new FinanceInvoicePayment();
                                $savePayment->invoice_id = $sin_inv->invoice_id;
                                $savePayment->paid_amount = $invoice->tot_amount;
//                            $savePayment->paid_amount   = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                                $savePayment->payment_type = "online";
                                $savePayment->payment_method = "online";
                                $savePayment->transaction_id = $request->AtomTxnId;
                                $savePayment->payment_date = Carbon::parse($msg_arr[8])->format('Y-m-d H:i:s');
                                $savePayment->paid_by = "online";
                                if ($this->account_no <> null) {
                                    $savePayment->account_id = $this->account_no;
                                }
                                if ($findBilldeskTransaction->auth_id) {
                                    $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                                }
                                $savePayment->save();
                                $invoice->tot_paid_amount = $invoice->tot_amount;
                                $invoice->update();
                            }
                        }
//                    dd($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment->status = "paid";
                        $update_multi_payment->update();
//                    dd('zz1');
                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                    }
                    else {
                    }
                }
                else{
                    return redirect($findBilldeskTransaction->url)->with("error", "Failed");
                }
            }
            else{
                return redirect($findBilldeskTransaction->url)->with("error", "Not Pending or Failed");
            }



        }
        else
        {
            dd("else",$hash,$hashed);
            echo $msg_arr[3].'|'.$msg_arr[5].'|0' ." hash !== hashed";
//            return redirect($findBilldeskTransaction->url)->with("error", "Failed");
        }


    }

    public function getChecksumAtom($login, $password, $transfer_type, $product_id, $transactionId, $amout, $txn_currency, $encHashKey)
    {
        $str = $login . $password . $transfer_type . $product_id . $transactionId . $amout . $txn_currency;
        $signature = hash_hmac("sha512",$str,$encHashKey);
        return $signature;
    }

    //do not change anything in below function
    public function createTokenId($data)
    {
        $jsondata = '{
                "payInstrument": {
                    "headDetails": {
                        "version": "OTSv1.1",
                        "api": "AUTH",
                        "platform": "FLASH"
                    },
                    "merchDetails": {
                        "merchId": "'.$data['login'].'",
                        "userId": "",
                        "password": "'.$data['password'].'",
                        "merchTxnId": "'.$data['txnId'].'",
                        "merchTxnDate": "'.$data['date'].'"
                    },
                    "payDetails": {
                        "amount": "'.$data['amount'].'",
                        "product": "'.$data['prod_id'].'",
                        "custAccNo": "'.$data['custAccNo'].'",
                        "txnCurrency": "'.$data['txnCurrency'].'"
                    },
                    "custDetails": {
                        "custEmail": "'.$data['email'].'",
                        "custMobile": "'.$data['mobile'].'"
                    },
                    "extras": {
                        "udf1": "'.$data['udf1'].'",
                        "udf2": "'.$data['udf2'].'",
                        "udf3": "'.$data['udf3'].'",
                        "udf4": "'.$data['udf4'].'",
                        "udf5": "'.$data['udf5'].'"
                    }
                }
            }';

        $encData = $this->encrypt($jsondata, $data['encKey'], $data['encKey']);
//        dd(public_path('atom/cacert.pem'));
//        dd(asset('atom/cacert.pem'));

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $data['payUrl'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_SSL_VERIFYPEER => 1,
            CURLOPT_CAINFO => public_path('atom/cacert.pem'), //added in Controllers folder
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => "encData=".$encData."&merchId=".$data['login'],
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/x-www-form-urlencoded"
            ),
        ));
        $atomTokenId = null;
        $response = curl_exec($curl);
//        dd($curl,$response,$encData);
        $getresp = explode("&", $response);
        $encresp = substr($getresp[1], strpos($getresp[1], "=") + 1);
//        dd($encresp);
        $decData = $this->decrypt($encresp, $data['decKey'], $data['decKey']);
        if(curl_errno($curl)) {
            $error_msg = curl_error($curl);
            echo "error = ".$error_msg;
        }
        if(isset($error_msg)) {
            echo "error = ".$error_msg;
        }
        curl_close($curl);
        $res = json_decode($decData, true);
//        dd($res);
        if($res){
            if($res['responseDetails']['txnStatusCode'] == 'OTS0000'){
                $atomTokenId = $res['atomTokenId'];
            }else{
                echo "Error getting data";
                $atomTokenId = null;
            }
        }
        return $atomTokenId;
    }

    //do not change anything in below function
    public function encrypt($data, $salt, $key)
    {
        $method = "AES-256-CBC";
        $iv = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];
        $chars = array_map("chr", $iv);
        $IVbytes = join($chars);
        $salt1 = mb_convert_encoding($salt, "UTF-8"); //Encoding to UTF-8
        $key1 = mb_convert_encoding($key, "UTF-8"); //Encoding to UTF-8
        $hash = openssl_pbkdf2($key1,$salt1,'256','65536', 'sha512');
        $encrypted = openssl_encrypt($data, $method, $hash, OPENSSL_RAW_DATA, $IVbytes);
        return strtoupper(bin2hex($encrypted));
    }

    //do not change anything in below function
    public function decrypt($data, $salt, $key)
    {
        $dataEncypted = hex2bin($data);
        $method = "AES-256-CBC";
        $iv = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];
        $chars = array_map("chr", $iv);
        $IVbytes = join($chars);
        $salt1 = mb_convert_encoding($salt, "UTF-8");//Encoding to UTF-8
        $key1 = mb_convert_encoding($key, "UTF-8");//Encoding to UTF-8
        $hash = openssl_pbkdf2($key1,$salt1,'256','65536', 'sha512');
        $decrypted = openssl_decrypt($dataEncypted, $method, $hash, OPENSSL_RAW_DATA, $IVbytes);
        return $decrypted;
    }

    public function getChecksum($amount,$payCat,$clURL,$order_id,$email,$mobile_no,$bd_id,$invoice_id,$user_unique_id="NA"){
        $merchant_id    =   $this->merchant_id;
        $securityId     =   $this->securityId;
        //$str = "$merchant_id|$order_id|NA|$amount|NA|NA|NA|INR|NA|R|$securityId|NA|NA|F|$email|$mobile_no|NA|NA|NA|NA|NA";
        $str = "$merchant_id|$order_id|NA|$amount|NA|NA|NA|INR|NA|R|$securityId|NA|NA|F|$email|$mobile_no|$bd_id|$invoice_id|$user_unique_id|NA|NA|NA";
        $checksum       = $this->checkSumGenerate($str);
        //$strAndChecksum =   $str.'|'.$this->clURL.'|'.$checksum;
        $strAndChecksum =   $str.'|'.$checksum;
        //return $strAndChecksum;
        $data   =  [


            'status'                    =>  "success",
            'checksum'                  =>  $checksum,
            'str'                       =>  $str,
            'strAndChecksum'            =>  $strAndChecksum,
            'enableChildWindowPosting'  =>  true,
            'enablePaymentRetry'        =>  true,
            'retry'                     =>  2,
            'txtPayCategory'            =>  $payCat,
            'callbackUrl'               =>  $clURL,
            'RU'                        =>  $this->RU,
        ];
        return  $data;
    }

    public function checkSumGenerate($str){
        $checksum       = hash_hmac('sha256', $str, $this->checksum_key, false);
        $checksum       = strtoupper($checksum);
        return  $checksum;
    }

    public function printInvoice(Request $request){

        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings                =   $sinSet;
        }
        $objSettings    =   (object)$settings;

        $invoice_id         = Hashids::decode($request->iid)[0];
        $invoice    =   FinanceInvoice::findOrFail($invoice_id);
        $user_details   =   (object)MyHelper::singleUserDetail($invoice->type_id,$invoice->type,$request->sess_id);
        $invoice_items  =   FinanceInvoiceItem::where('invoice_id',$invoice_id)->get(['id','invoice_id','item_name','item_description','rate','qty','original_tot','discount as cus_discount','dis_type','tot_dis','tot_amt','fees_item_id']);
//        dd($user_details->id);
        $allDiscounts   =   [];
        $all_discount_sum   =   0;
        $after_all_only_special_discount    =   0;
        foreach ($invoice_items as $key=>$item){
            $findDiscounts  =   FinanceInvoiceStudentItemDiscount::where([
                'item_id'   =>  $item->id,
            ])->get();
            $invoice_items[$key]->item_tot    =   $item->rate*$item->qty;
            $invoice_items[$key]->all_discount  =   0;
            $invoice_items[$key]->discount    =   [];
            $invoice_items[$key]->all_discount_plus_special =   0;
            foreach ($findDiscounts as $dis){
                $discounts  =   DB::table('finance_fees_discounts as ffd')
                    ->join('finance_invoice_student_item_discounts as fisid','ffd.id','=','fisid.discount_id')
                    ->where([
                        'item_id'   =>  $dis->item_id
                    ])
                    ->select('ffd.name','fisid.percentage')
                    ->get();
//                  dd($invoice);

                $all_discount_sum_single    =   0;
                if ($invoice->discount_type=="percentage"){
                    $all_discount_sum_single    =   ($invoice_items[$key]->item_tot)*($invoice->discount_qty/100);
                    $invoice_items[$key]->all_discount  =   $invoice_items[$key]->item_tot  -   $all_discount_sum_single;
                }
                elseif ($invoice->discount_type=="amount"){
                    $all_discount_sum_single    =   $invoice->discount_qty;
                    $invoice_items[$key]->all_discount  =   $invoice_items[$key]->item_tot  -   $all_discount_sum_single;
                }
                $all_discount_sum   +=  $all_discount_sum_single;
//                dd($discounts);
                $tot_special_discount_per   =   0;
                $invoice_items[$key]->discount    =   $discounts;
                foreach ($discounts as $mydis) {
                    if (!in_array( $mydis->name, $allDiscounts )){
                        $allDiscounts[] =   $mydis->name;
                        $tot_special_discount_per   +=  $mydis->percentage;
                    }
                }
                $after_sin_only_special_discount =   ($invoice_items[$key]->all_discount*($tot_special_discount_per/100));
                $after_all_only_special_discount    +=  $after_sin_only_special_discount;
//                dd(($invoice_items[$key]->all_discount*($tot_special_discount_per/100)));
                $invoice_items[$key]->all_discount_plus_special =   $invoice_items[$key]->all_discount- $after_sin_only_special_discount;
            }
        }
//        dd($all_discount_sum);
//        dd($invoice_items);
        $invoice_taxes  =   FinanceInvoiceItemTax::where('invoice_id',$invoice_id)->get();
        $invoice_payment_all    =   FinanceInvoicePayment::where('invoice_id',$invoice_id)->get();
        $invoice_payment    =   FinanceInvoicePayment::where('invoice_id',$invoice_id)->get()->last();
//        dd($invoice_payment);
        $finance_fees   =   DB::table('finance_fees as ff')
                            ->join('finance_fees_types as ft','ft.id','=','ff.fees_type')
                            ->where([
                                'ff.id' =>  $invoice->fees_id,
                                'ff.status' =>  'active',
                                'ft.status' =>  'active',
                                'ff.deleted_at' =>  null,
                                'ft.deleted_at' =>  null,
                            ])
                            ->select('ff.fees_name','ft.fees_type','ft.type_name')
                            ->first();
//        dd($finance_fees);
        $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
        $studentProvGroupId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.label_name','Provisional Admission')
            ->select('df.id')
            ->first();
        if ($studentProvGroupId){
            $myValue = DB::table('admitted_students as ads')
                ->join('student_inserts as si', 'ads.id', 'si.student_id')
                ->join('field_options as fo', 'si.value', 'fo.id')
                ->where([
                    'si.dynamic_field_id'  =>  $studentProvGroupId->id,
                    'si.student_id'        =>  $user_details->id,
                    'ads.status'           =>  "active",
                    'si.deleted_at'        =>  null,
                    'ads.deleted_at'       =>  null,
                ])
                ->select('si.student_id', 'si.value','fo.option_name')
                ->first();
            if ($myValue){
                $user_details->provisional       = $myValue->option_name;
            }
            else{
                $user_details->provisional  =    "";
            }
        }
        else{
            $user_details->provisional  =    "";
        }
       // dd($invoice_items);
        $doubleInvoice  =   false;
        $finSetting =   FinanceSetting::first();
        if ($finSetting){
            if ($finSetting->double_invoice==1){
                $doubleInvoice  =   true;
            }
        }
        $data   =   [
            'invoice'         =>  $invoice,
            'user_details'    =>  $user_details,
            'invoice_items'   =>  $invoice_items,
            'invoice_taxes'   =>  $invoice_taxes,
            'invoice_payment' =>  $invoice_payment,
            'finance_fees'    =>  $finance_fees,
            'objSettings'     => $objSettings,
            'allDiscounts'      =>  $allDiscounts,
            'all_discount_sum'  =>  $all_discount_sum,
            'after_all_only_special_discount'   =>  $after_all_only_special_discount,
            'invoice_payment_all'   =>  $invoice_payment_all,
            'doubleInvoice'     =>  $doubleInvoice
        ];

//        dd($data);
        /*$pdf =  SnappyPdf::loadView('finance.fees_invoice',$data);
        return $pdf->download('Invoice.pdf');*/

        return view('finance.fees_invoice',$data);
    }

    public function downloadInvoice(Request $request){

        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings                =   $sinSet;
        }
        $objSettings    =   (object)$settings;

        $invoice_id         = Hashids::decode($request->iid)[0];
        $invoice    =   FinanceInvoice::findOrFail($invoice_id);
        $user_details   =   (object)MyHelper::singleUserDetail($invoice->type_id,$invoice->type);
        $invoice_items  =   FinanceInvoiceItem::where('invoice_id',$invoice_id)->get();
        $invoice_taxes  =   FinanceInvoiceItemTax::where('invoice_id',$invoice_id)->get();
        $invoice_payment    =   FinanceInvoicePayment::where('invoice_id',$invoice_id)->latest()->first();
        $finance_fees   =   DB::table('finance_fees as ff')
            ->join('finance_fees_types as ft','ft.id','=','ff.fees_type')
            ->where([
                'ff.id' =>  $invoice->fees_id,
                'ff.status' =>  'active',
                'ft.status' =>  'active',
                'ff.deleted_at' =>  null,
                'ft.deleted_at' =>  null,
            ])
            ->select('ff.fees_name','ft.fees_type')
            ->first();
        //dd($finance_fees);
        $data   =   [
            'invoice'         =>  $invoice,
            'user_details'    =>  $user_details,
            'invoice_items'   =>  $invoice_items,
            'invoice_taxes'   =>  $invoice_taxes,
            'invoice_payment' =>  $invoice_payment,
            'finance_fees'    =>  $finance_fees,
            'objSettings'     => $objSettings
        ];

        //dd($objSettings);
        $pdf = SnappyPdf::loadView('finance.fees_invoice_pdf',$data);
        return $pdf->download('Invoice.pdf');

        //return view('finance.fees_invoice_pdf',$data);
    }

    public function grandInvoicePayment(Request $request){
//        dd($request->all());
        $request->validate([
            'mulGrandTotalAmount'  =>  'required|numeric',
            'payGrandTotalAA'  =>  'required|numeric',
        ]);
        if ($request->exists('payGrandTotal_2')){
            $request->validate([
                'payGrandTotal_2'  =>  'required|numeric',
            ]);
            if ($request->mulGrandTotalAmount!=$request->payGrandTotalAA+$request->payGrandTotal_2){
//            dd('!=');
                return redirect()->back()->with('error','Mismatch Amount');
            }
        }
        else{
            if ($request->mulGrandTotalAmount!=$request->payGrandTotalAA){
//            dd('!=');
                return redirect()->back()->with('error','Mismatch Amount');
            }
        }

//        dd("==");
        $invoice_ids    =   explode(',',$request->invoice_ids);
        $request->validate([
           'unique_id'  =>  'required|exists:logins,unique_id'
        ]);
        DB::beginTransaction();
        try{
            if ($request->transaction_id!=="cash"&& $request->transaction_id!=="bank collect"){
                $finSetting =   FinanceSetting::first();
                if ($finSetting){
                    if ($finSetting->transaction_id_unique==1){
                        if (FinanceInvoicePayment::where([
                            'transaction_id'    =>  $request->transaction_id
                        ])->exists()){
                            DB::rollBack();
                            return redirect()->back()->with('error','Transaction Id already exists');
                        }
                    }
                }
            }
            //multipayment
            $multi  =   new Multipayment();
            $multi->transaction_id      =   MyHelper::transactionId('transaction');
            $multi->collector_id        =   Auth::id();
            $multi->depositor_id        =   Login::where('unique_id',$request->unique_id)->pluck('id')->first();
            $multi->status              =   "paid";
            $multi->save();

            $std    =   Login::where('unique_id',$request->unique_id)->first();
            $par_id  = AdmittedStudent::findOrFail($std->user_id,['parent_id']);
            $par_login =   Login::where([
                'user_type' =>  "parent",
                'user_id'   =>  $par_id->parent_id
            ])->first(['id']);

            if ($request->payGrandTotalAA>0) {
                $multiPaymentMethod1 = new MultipaymentPaymentMethod();
                $multiPaymentMethod1->mul_pay_id        = $multi->id;
                $multiPaymentMethod1->paid_amount       = $request->payGrandTotalAA;
                $multiPaymentMethod1->payment_type      = $request->pay_type;
                $multiPaymentMethod1->payment_method    = $request->payment_method;
                if ($request->payment_method=="wallet") {
                    $multiPaymentMethod1->transaction_id = $multi->transaction_id;
                }
                else{
                    $multiPaymentMethod1->transaction_id = $request->transaction_id;
                }
                $multiPaymentMethod1->account_id        = $request->account_no;
                $multiPaymentMethod1->save();
                if ($request->payment_method=="wallet"){
                    $check  =   MyHelper::walletDetails($par_login->id);
                    if ($check>$request->payGrandTotalAA) {
                        $wallet = Wallet::where('login_id', $par_login->id)->first();
                        $newWalletDebit = new WalletDebit();
                        $newWalletDebit->transaction_id = $multi->transaction_id;
                        $newWalletDebit->wallet_id = $wallet->id;
                        $newWalletDebit->amount = $request->payGrandTotalAA;
                        $newWalletDebit->used_by_id = Auth::id();
                        $newWalletDebit->used_for_id = $std->id;
                        $newWalletDebit->used_date = Carbon::now();
                        $newWalletDebit->used_for_type = "Invoice";
                        $newWalletDebit->used_for_details = "Invoice paid for student $request->unique_id";
                        $newWalletDebit->save();
                    }
                    else{
                        DB::rollBack();
                        return redirect()->back()->with('error','Insufficient amount in wallet');
                    }
                }
            }
            if ($request->exists('payGrandTotal_2')) {
                if ($request->payGrandTotal_2>0) {
                    $multiPaymentMethod2 = new MultipaymentPaymentMethod();
                    $multiPaymentMethod2->mul_pay_id = $multi->id;
                    $multiPaymentMethod2->paid_amount = $request->payGrandTotal_2;
                    $multiPaymentMethod2->payment_type = $request->pay_type;
                    $multiPaymentMethod2->payment_method = $request->payment_method_2;
                    if ($request->payment_method=="wallet") {
                        $multiPaymentMethod1->transaction_id = $multi->transaction_id;
                    }
                    else {
                        $multiPaymentMethod2->transaction_id = $request->transaction_id_2;
                    }
                    $multiPaymentMethod2->account_id = $request->account_no_2;
                    $multiPaymentMethod2->save();
                    if ($request->payment_method_2=="wallet"){
                        $check  =   MyHelper::walletDetails($par_login->id);
                        if ($check>$request->payGrandTotal_2) {
                            $wallet = Wallet::where('login_id', $par_login->id)->first();
                            $newWalletDebit = new WalletDebit();
                            $newWalletDebit->transaction_id = $multi->transaction_id;
                            $newWalletDebit->wallet_id = $wallet->id;
                            $newWalletDebit->amount = $request->payGrandTotal_2;
                            $newWalletDebit->used_by_id = Auth::id();
                            $newWalletDebit->used_for_id = $std->id;
                            $newWalletDebit->used_date = Carbon::now();
                            $newWalletDebit->used_for_type = "Invoice";
                            $newWalletDebit->used_for_details = "Invoice paid for student $request->unique_id";
                            $newWalletDebit->save();
                        }
                        else{
                            DB::rollBack();
                            return redirect()->back()->with('error','Insufficient amount in wallet');
                        }
                    }
                }
            }


            $current_time   =   Carbon::now()->format('H:i:s');
            $data_time  =   $request->payment_date." ".$current_time;
            $student    =  null;
            $paid_amount    =   0;
            foreach ($invoice_ids as $key=>$sinInv) {
                if ($request->pay_type == "manual") {
                    $request->validate([
                        'payment_method' => 'required',
                        'transaction_id' => 'required',
                        'payment_date'   => 'required|date_format:Y-m-d',
                        'account_no'     => 'required|exists:finance_accounts,id'
                    ]);
                    $invoice_id         = Hashids::decode($sinInv)[0];
                    $invoice_tot        = MyHelper::getInvoiceTotal($sinInv);
                    $invoice_tot_paid   = MyHelper::getInvoicePaymentAmount($sinInv);
                    $remainingAmount    = $invoice_tot - $invoice_tot_paid;
//                    dd($remainingAmount);
                    if ($key==0){
                        $student =  FinanceInvoice::findOrFail($invoice_id,['type','type_id']);
                    }
                    if ($remainingAmount>0){

                        $savePayment = new FinanceInvoicePayment;
                        $savePayment->invoice_id = $invoice_id;
                        $savePayment->paid_amount = $remainingAmount;
                        $paid_amount += $remainingAmount;
                        $savePayment->payment_type = $request->pay_type;
                        $savePayment->payment_method = $request->payment_method;
                        if ($request->transaction_id == null) {
                            $savePayment->transaction_id = MyHelper::transactionId('fees');
                        } else {
                            if ($request->payment_method=="wallet") {
                                $savePayment->transaction_id = $multi->transaction_id;
                            }
                            else {
                                $savePayment->transaction_id = $request->transaction_id;
                            }

                        }
                        //$savePayment->transaction_id    = $request->transaction_id;
                        //$savePayment->payment_date      = $request->payment_date;
                        $savePayment->payment_date = $data_time;
                        $savePayment->paid_by = $request->paid_by;
                        $savePayment->account_id = $request->account_no;
                        if (Auth::id()) {
                            $savePayment->collector_id = Auth::id();
                        }
                        $savePayment->save();


                        $multi_invoice  =   new MultipaymentInvoice();
                        $multi_invoice->multipayment_id     =   $multi->id;
                        $multi_invoice->invoice_id          =   $invoice_id;
                        $multi_invoice->save();
                    }
                    else{
                        DB::rollBack();
                        return redirect()->back()->with('error','Amount must be greater then 0');
                    }

                } elseif ($request->pay_type == "virtual") {
                } else {}
            }
//            dd($student);
            $parent_id  = AdmittedStudent::findOrFail($student->type_id,['parent_id']);
            $parent_detail =   ParentGuardian::findOrFail($parent_id->parent_id,['mobile']);
            $body   =   "Payment successful for unique id: $request->unique_id amount: Rs $paid_amount and transaction id is  $multi->transaction_id";
            $user_login =   Login::where([
                'user_type' =>  "parent",
                'user_id'   =>  $parent_id->parent_id
            ])->first(['id']);
            $newSMS = new SentSMS;
            $newSMS->sms_from   =  "Demo" ;
            $newSMS->sms_to     =  $parent_detail->mobile;
            $newSMS->sms_to_id     =  $user_login->id;
            $newSMS->type       =  "push";
            $newSMS->message    =  $body;
            $newSMS->save();
//            dd($parent_id);

//            dd($user_login);
            if ($user_login){
                $fcm_devices = FCMDevice::where([
                    'login_id' =>  $user_login->id,
                    'status' => 1
                ])->get(['registration_id']);
                if ($fcm_devices->count()>0) {
                    $details_new = [
                        'to' => [],
                        'title' => "Fees Payment",
                        'body' =>   $body
                    ];
                    $device_to = [];
                    foreach ($fcm_devices as $device) {
                        $device_to[] = $device->registration_id;
                    }
                    $details_new['to'] = $device_to;
                    PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                }
            }

//            dd('zz');
            DB::commit();

            return redirect()->back()->with([
                'success2'    => "Payment Successful",
                'type'        => "multiple",
                'invoice_ids' => Hashids::encode($multi->id),
                'sess_id'     => $request->sess_id,
            ]);
        }
        catch(\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function retrieveUserDueFees(Request $request){
        //dd($request->all());
        $inv_ids    =   $request->values;
        $total  =   0;
        $grand_total  =   0;
        $Invoices  =   [];
        $totalInvoice  =   [];
        $total_fine = 0;
        $total_days_initial = 0;
        $total_dis = 0;
        $total_amount = 0;
//dd($inv_ids);
        foreach ($inv_ids as $key=>$sinInv){
            $invoice_details    =   FinanceInvoice::findOrFail(Hashids::decode($sinInv)[0]);
            $date = Carbon::now()->format('Y-m-d');
     //   dd($date);
//        dd(Carbon::parse($invoice_details->due_date)->lt(Carbon::parse($request->date)));
            if (Carbon::parse($invoice_details->due_date)->lt(Carbon::parse($date))){
                $invoice = FinanceFee::join('finance_invoices as fi', 'finance_fees.id', '=', 'fi.fees_id')
                    ->where('fi.tot_amount', ">", 0)
                    ->whereColumn('fi.tot_amount', '<>', 'fi.tot_paid_amount')
                    ->where('finance_fees.late_fee_id', '<>', null)
                    ->whereDate('fi.due_date', "<", Carbon::parse($date))
                    ->where('fi.id', '=', Hashids::decode($sinInv)[0])
                    ->where([
                        'finance_fees.deleted_at'   =>  null,
                        'finance_fees.status'   =>  "active",
                        'fi.deleted_at'   =>  null,
                        'fi.status'   =>  "active",
                    ])
                    ->first(['fi.id', 'finance_fees.late_fee_id','fi.due_date','fi.type','fi.type_id','fi.invoice_id','finance_fees.fees_name','fi.fees_id']);

                if ($invoice<>null) {
                    $total_days = Carbon::parse($invoice->due_date)->diffInDays(Carbon::parse($date));
                    $total_days_initial = $total_days;
                    $applicableRules = LateFeeRule::where([
                        'late_fees_id' => $invoice->late_fee_id
                    ])
                        ->where('qty', ">=", 0)
                        ->where('start', "<=", $total_days)
                        ->orderBy('start', 'ASC')
                        ->get(['start', 'end', 'interval', 'qty', 'type']);
//                dd($total_days);

//                dd($total_days,$applicableRules);
                    foreach ($applicableRules as $rule) {
                        if ($rule->end < $total_days) {
                            if ($rule->type == "amount") {
                                if ($rule->interval==0){
                                    $amt =  $rule->qty;
                                }
                                else {
                                    $amt = (int)(($rule->end - $rule->start + 1) / $rule->interval) * $rule->qty;
                                    $total_days -= ($rule->end - $rule->start) + 1;
                                }
//                            dd($total_days,$rule->end,$rule->start);
                            } else {
                                //%
                            }
//                            dd($total_fine);
                            $total_fine += $amt;
//                        dd($total_days,$amt,$rule->end,$rule->start);

                        }
                        else {
                            if ($rule->type == "amount") {
                                if ($rule->interval==0){
                                    $amt =  $rule->qty;
                                }
                                else {
//                                dd('aa');
                                    $amt = (int)($total_days / $rule->interval) * $rule->qty;
                                }
//                            $total_days   -=  $total_days;
                            } else {
                                //%
                            }
//                        dd($total_fine);
                            $total_fine += $amt;
//                        dd($total_fine,$total_days,$amt,$rule->end,$rule->start,$rule->qty);
                        }
//                    elseif ()
                    }

                }
            }

            $invoiceItem    =   FinanceInvoiceItem::where('invoice_id','=',Hashids::decode($sinInv)[0])->get(['id','invoice_id','item_name','item_description','rate','qty','discount as cus_discount','dis_type','fees_item_id','original_tot']);

            $invoiceItemFine    =   FinanceInvoiceItem::where([
                'invoice_id' => Hashids::decode($sinInv)[0],
                'item_name' => "Late Fine",
            ])->first();
            //dd($invoiceItem);

            $tot_add_on_discount    =   0;
            $tot_add_on_discount_percentage =   0;
            $due_amount =   0;
            foreach ($invoiceItem as $key=>$item){
                $FinanceInvoice = FinanceInvoice::where([
                    'id'=> Hashids::decode($sinInv)[0]
            ])->first();
                $FeesName = FinanceFee::where([
                    'id'=> $FinanceInvoice->fees_id
            ])->get(['fees_name']);
//dd($FeesName);
                $findDiscounts  =   FinanceInvoiceStudentItemDiscount::where([
                    'item_id'   =>  $item->id,
                ])->get();
                $invoiceItem[$key]->discount    =   [];
                foreach ($findDiscounts as $dis){
                    $discounts  =   DB::table('finance_fees_discounts as ffd')
                        ->join('finance_invoice_student_item_discounts as fisid','ffd.id','=','fisid.discount_id')
                        ->where([
                            'item_id'   =>  $dis->item_id
                        ])
                        ->select('ffd.id','ffd.name','fisid.percentage')
                        ->get();
                    $invoiceItem[$key]->discount    =   $discounts;
                    $add_on_discount    =   FinanceInvoiceStudentItemDiscount::where([
                        'item_id'   =>  $item->id
                    ])->sum('percentage');
//                dd($add_on_discount);
                    $tot_add_on_discount    +=  ($add_on_discount/100)*($item->qty*$item->rate);
                    $tot_add_on_discount_percentage +=  $add_on_discount;
                }
            }
            //$inv_id =   Hashids::decode($sinInv)[0];
            $tot  = MyHelper::getInvoiceTotal($sinInv);
            $grand_tot  = MyHelper::getInvoiceGrandTotal($sinInv);

            $totalInvoice[]=    (object)[
                'FeesName'  => $FeesName,
                'invoiceItem'  => $invoiceItem,
            ];
     //       $totalInvoice[] =   $Invoices;
            $paid = MyHelper::getInvoicePaymentAmount($sinInv);
            $total  +=    ($tot-$paid);
            if($invoiceItemFine){
                $total_amount  +=    ($tot-$paid)+$invoiceItemFine->original_tot;
            }
            else{
                $total_amount  +=    ($tot-$paid);
            }
            $grand_total  +=    ($grand_tot-$paid);
            $total_dis  +=    $invoice_details->grand_discount;
         //   $total_amount  +=   $due_amount - $total_dis;
          //  dd($total_amount);
            $myData[$key]['inv_id']   =   $sinInv;
            $myData[$key]['tot']      =   $tot;
            $myData[$key]['paid']     =   $paid;
            $myData[$key]['invoiceItem']     =   $invoiceItem;
        }
        return response()->json([
            'status'    =>  'success',
            'myData'    =>  $myData,
            'total'     =>  $total,
            'total_amount'     =>  $total,
            'grandDiscount'     =>  $invoice_details->grand_discount,
            'totalInvoice'     =>  $totalInvoice,
            'data'      =>  $total_fine,
            'days'      =>  $total_days_initial
            /*'FeesName'     =>  $FeesName,*/
        ]);

    }

    public function retrieveUserPayments(Request $request){
//        dd($request->all(),$this->currentSessionId);
        if ($request->unique_id==null){
            return redirect()->back()->with('error','Unique Id cant be null');
        }
        /*if($request->session_id=="prev"){
            //dd('aa');
        }*/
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
        if ($request->session_id=="prev"){
            if (count($sessionRange)>0) {
                foreach ($sessionRange as $ranKey => $range) {
//            dd($prev_session_ids);
                    $allInvoices = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => $user_type,
                            'fi.type_id' => $user_type_id,
                        ])
                        ->where('fi.invoice_date', '>=', $range->start_date)
                        ->where('fi.invoice_date', '<=', $range->end_date)
                        ->whereIn('ff.acc_session_id', $prev_session_ids)
                        ->orderBy('ff.invoice_date', "DESC")
                        ->get();
                    $sessionRange[$ranKey]->allInvoices = $allInvoices;
                }
            }
            else{
                $allInvoices = DB::table('academic_sessions as acc_sess')
                    ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                    ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                    ->where([
                        'ff.deleted_at' => null,
                        'fi.deleted_at' => null,
                        'fi.type' => $user_type,
                        'fi.type_id' => $user_type_id,
                    ])
                    ->whereIn('ff.acc_session_id', $prev_session_ids)
                    ->orderBy('ff.invoice_date', "DESC")
                    ->get();
            }
        }
        else {
            if (count($sessionRange)>0) {
                foreach ($sessionRange as $ranKey => $range) {
                    $allInvoices = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => $user_type,
                            'fi.type_id' => $user_type_id,
                            'ff.acc_session_id' => $this->currentSessionId,
                        ])
                        ->orderBy('ff.invoice_date', "ASC")
                        /*->where('fi.invoice_date', '>=', $range->start_date)
                        ->where('fi.invoice_date', '<=', $range->end_date)*/
//                            ->select('*')
                        ->get();
                    $sessionRange[$ranKey]->allInvoices = $allInvoices;
                }
            }
            else{
                $allInvoices = DB::table('academic_sessions as acc_sess')
                    ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                    ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                    ->where([
                        'ff.deleted_at' => null,
                        'fi.deleted_at' => null,
                        'fi.type' => $user_type,
                        'fi.type_id' => $user_type_id,
                        'ff.acc_session_id' => $this->currentSessionId,
                    ])
                    ->orderBy('ff.invoice_date', "ASC")
                    ->get();
            }
        }
//        dd($allInvoices);
        if (count($sessionRange)>0) {
            foreach ($sessionRange as $ranKey => $range) {
                foreach ($range->allInvoices as $key => $sinInv) {
                    foreach ($allInvoices as $key => $sinInv) {
                        $invoiceItems = DB::table('finance_invoices as inv')
                            ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                            ->where([
                                'inv.id' => $sinInv->id,
                                'inv.deleted_at' => null,
                                'item.deleted_at' => null,
                            ])
//                                ->get('*');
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
                                    foreach ($item_discount as $abiDis) {
//                            dd($item_discount,$user_login->user_id);
                                        if (FinanceFeesStudentDiscount::where([
                                            'discount_id' => $abiDis->id,
                                            'student_id' => $user_login->user_id
                                        ])->exists()) {
                                            $abi_item_single_discount += $abiDis->percentage;
                                        }
                                    }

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

                    $this_range_inv_grand_total   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->sum('grand_total');
                    $this_range_inv_grand_dis   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->sum('grand_discount');
                    $this_range_inv_total   =   FinanceInvoice::
                        where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->sum('tot_amount');
                    $this_range_inv_total_paid   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->sum('tot_paid_amount');

                    $this_range_inv   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->get(['id']);
                    $hash_inv_ids   =   "";
                    foreach ($this_range_inv as $keyInv=>$inv){
                        if (count($this_range_inv)-1 == $keyInv) {
                            $hash_inv_ids .= Hashids::encode($inv->id);
                        }
                        else{
                            $hash_inv_ids .= Hashids::encode($inv->id) . ",";
                        }
                    }

                    $sessionRange[$ranKey]->grand_total =   $this_range_inv_grand_total;
                    $sessionRange[$ranKey]->grand_dis =   $this_range_inv_grand_dis;
                    $sessionRange[$ranKey]->total_amount =   $this_range_inv_total;
                    $sessionRange[$ranKey]->tot_paid_amount =   $this_range_inv_total_paid;
                    $sessionRange[$ranKey]->tot_remaining_amount =   $this_range_inv_total-$this_range_inv_total_paid;
                    $sessionRange[$ranKey]->invoices_ids =   $hash_inv_ids;

                }
            }
//            dd($sessionRange);
        }
        else{
            foreach ($allInvoices as $key => $sinInv) {
                $invoiceItems = DB::table('finance_invoices as inv')
                    ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                    ->where([
                        'inv.id' => $sinInv->id,
                        'inv.deleted_at' => null,
                        'item.deleted_at' => null,
                    ])
//                                ->get('*');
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
                            foreach ($item_discount as $abiDis) {
//                            dd($item_discount,$user_login->user_id);
                                if (FinanceFeesStudentDiscount::where([
                                    'discount_id' => $abiDis->id,
                                    'student_id' => $user_login->user_id
                                ])->exists()) {
                                    $abi_item_single_discount += $abiDis->percentage;
                                }
                            }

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
        }
//        dd($sessionRange);

        /*$allInvoices   =   FinanceInvoice::where([
                                'type'      =>  $user_type,
                                'type_id'   =>  $user_type_id,
                            ])
                            ->orderBy('invoice_date',"DESC")
                            ->get();*/
//        dd($allInvoices);
        $original_total = $allInvoices->sum('items_total');
//        dd($original_total);
        $abi_total = $allInvoices->sum('tot_amount');
        $discount_total = $allInvoices->sum('discount_amount');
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
                    $FinanceInvoiceItemTot = 0;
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
                            $FinanceInvoiceItem = FinanceInvoiceItem::where(['invoice_id' => $singleInvoice->invoice_id, 'item_name' => "Late Fine"])->first();
                            if($FinanceInvoiceItem) {
                                $FinanceInvoiceItemTot += ($FinanceInvoiceItem->rate * $FinanceInvoiceItem->qty);
                            }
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
                        $myMultiPayment[$key]->FinanceInvoiceItemTot = $FinanceInvoiceItemTot;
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
        $allFinanceAccount   =  FinanceAccount::where('status','=','active')->orderBy('account_name','ASC')->get();

        $current_data   =   Carbon::now()->format('Y-m-d');
        $my_fin_id  =   FinanceAccount::where([
            'online'    =>  0,
            'status'    =>  'active'
        ])->first();
        if ($my_fin_id){
            $account_id_selected    =   $my_fin_id->id;
        }
        else{
            $account_id_selected    =   1;
        }

        $allInvoiceItems = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
            ->join('finance_invoice_items as fii','fii.invoice_id','fi.id')
            ->where([
                'finance_fees.acc_session_id' => $this->currentSessionId,
                'fi.type' => 'student',
                'fi.type_id' => $user_login->user_id,
                'fii.item_name' => 'Late Fine',
                'finance_fees.status' => 'active',
                'fi.status' => 'active',
                'fii.deleted_at' => null,
                'fi.deleted_at' => null,
                'finance_fees.deleted_at' => null,
            ])->get(['fii.tot_amt','fi.tot_amount','fi.tot_paid_amount','fi.id']);
//        dd($allInvoiceItems);

        foreach ($allInvoiceItems as $key_item=>$Items){
            if($Items->tot_amount == $Items->tot_paid_amount){
                $allInvoiceItems[$key_item]->paid = $Items->tot_amt;
            }
            else{
                $allInvoiceItems[$key_item]->unpaid = $Items->tot_amt;
            }
        }

        $allInvoiceItemsPaid = $allInvoiceItems->sum(['paid']);
        $allInvoiceItemsUnpaid = $allInvoiceItems->sum(['unpaid']);

        $FeesInvoice = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
            ->where([
                'finance_fees.acc_session_id' => $this->currentSessionId,
                'fi.type' => 'student',
                'fi.type_id' => $user_type_id,
                'fi.tot_paid_amount' => 0,
                'finance_fees.status' => 'active',
                'fi.status' => 'active',
                'fi.deleted_at' => null,
                'finance_fees.deleted_at' => null,
            ])->get(['finance_fees.fees_name','fi.id']);
        $FinanceSetting = FinanceSetting::first();
        $AcademicSession = AcademicSession::where(['id'  => $this->currentSessionId,])->first();
      //  dd($userDetails);
       /* return view('finance.collect_fees',[
            'show'          =>  true,
            'allInvoices'   =>  $allInvoices,
            'unique_id'     =>  $unique_id,
            'userDetails'   =>  $userDetails,
            'allFinanceAccount' =>  $allFinanceAccount,
            'studentHostelHistory'       =>   $studentHostelHistory,
            'studentId'                  =>   $user_type_id,
            'roomIDandPrice'             =>   $roomIDandPrice,
            'paidHostelFees'             =>   $paidHostelFees,

            'busFees'                    =>   $busFees,
            'busFeesPaid'                =>   $busFeesPaid,
            'sid'                        =>   $user_type_id,
            'current_data'               =>   $current_data,
            'myMultiPayment'            =>  $myMultiPayment,
        ]);*/
        return view('finance.collect_fees_new',[
            'show'                      =>  true,
            'allInvoices'               =>  $allInvoices,
            'unique_id'                 =>  $unique_id,
            'userDetails'               =>  $userDetails,
            'allFinanceAccount'         =>  $allFinanceAccount,
            'studentHostelHistory'       =>   $studentHostelHistory,
            'studentId'                  =>   $user_type_id,
            'roomIDandPrice'             =>   $roomIDandPrice,
            'paidHostelFees'             =>   $paidHostelFees,
            'busFees'                    =>   $busFees,
            'busFeesPaid'                =>   $busFeesPaid,
            'sid'                        =>   $user_type_id,
            'current_data'               =>   $current_data,
            'myMultiPayment'            =>  $myMultiPayment,
            'total_invoice_amt'         =>  $total_invoice_amt,
            'total_invoice_amt_paid'    =>  $total_invoice_amt_paid,
            'total_invoice_amt_due_till_today'      =>  $total_invoice_amt_due_till_today,
            'total_invoice_amt_unpaid_prev_session' =>  $total_invoice_amt_unpaid_prev_session,
            'discounts'             =>  $discounts,
            'original_total'        =>  $original_total,
            'abi_total'             =>  $abi_total,
            'discount_total'        =>  $discount_total,
            'account_id_selected'   =>  $account_id_selected,
            'parent_login_id'       =>  $parent_login_id,
            'sessionRange'          =>  $sessionRange,
            'invoice_id'            =>  "",
            'session_id'            =>  $this->currentSessionId,
            'allInvoiceItemsPaid'            =>  $allInvoiceItemsPaid,
            'allInvoiceItemsUnpaid'            =>  $allInvoiceItemsUnpaid,
            'FeesInvoice'            =>  $FeesInvoice,
            'FinanceSetting'            =>  $FinanceSetting,
            'AcademicSession'            =>  $AcademicSession,
        ]);
    }

    public function retrieveUserPaymentsSessid(Request $request){
     //   dd($request->unique_id,$request->sess_id);
        if ($request->unique_id==null){
            return redirect()->back()->with('error','Unique Id cant be null');
        }
        /*if($request->session_id=="prev"){
            //dd('aa');
        }*/
        $unique_id  =   $request->unique_id;
        $user_login =   Login::where('unique_id',$unique_id)->first(['user_type','user_id','id']);
        if (!$user_login){
            return redirect()->back()->with('error','Invalid Unique Id');
        }
        $user_type  =   $user_login->user_type;
        $user_type_id  =   $user_login->user_id;
        $current_session    =   AcademicSession::findOrFail($request->sess_id);
        $prev_session_ids   =   AcademicSession::where('end_date','<',$current_session->start_date)->pluck('id');
        $sessionRange   =   SessionRange::where([
            'acc_sess_id'   =>  $request->sess_id
        ])->get(['*']);
        if ($request->session_id=="prev"){
            if (count($sessionRange)>0) {
                foreach ($sessionRange as $ranKey => $range) {
//            dd($prev_session_ids);
                    $allInvoices = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => $user_type,
                            'fi.type_id' => $user_type_id,
                        ])
                        ->where('fi.invoice_date', '>=', $range->start_date)
                        ->where('fi.invoice_date', '<=', $range->end_date)
                        ->whereIn('ff.acc_session_id', $prev_session_ids)
                        ->orderBy('ff.invoice_date', "DESC")
                        ->get();
                    $sessionRange[$ranKey]->allInvoices = $allInvoices;
                }
            }
            else{
                $allInvoices = DB::table('academic_sessions as acc_sess')
                    ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                    ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                    ->where([
                        'ff.deleted_at' => null,
                        'fi.deleted_at' => null,
                        'fi.type' => $user_type,
                        'fi.type_id' => $user_type_id,
                    ])
                    ->whereIn('ff.acc_session_id', $prev_session_ids)
                    ->orderBy('ff.invoice_date', "DESC")
                    ->get();
            }
        }
        else {
            if (count($sessionRange)>0) {
                foreach ($sessionRange as $ranKey => $range) {
                    $allInvoices = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => $user_type,
                            'fi.type_id' => $user_type_id,
                            'ff.acc_session_id' => $request->sess_id,
                        ])
                        ->orderBy('ff.invoice_date', "ASC")
                        ->where('fi.invoice_date', '>=', $range->start_date)
                        ->where('fi.invoice_date', '<=', $range->end_date)
//                            ->select('*')
                        ->get();
                    $sessionRange[$ranKey]->allInvoices = $allInvoices;
                }
            }
            else{
                $allInvoices = DB::table('academic_sessions as acc_sess')
                    ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                    ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                    ->where([
                        'ff.deleted_at' => null,
                        'fi.deleted_at' => null,
                        'fi.type' => $user_type,
                        'fi.type_id' => $user_type_id,
                        'ff.acc_session_id' => $request->sess_id,
                    ])
                    ->orderBy('ff.invoice_date', "ASC")
                    ->get();
            }
        }

        if (count($sessionRange)>0) {
            /*foreach ($sessionRange as $ranKey => $range) {
                foreach ($range->allInvoices as $key => $sinInv) {
                    $invoiceItems = DB::table('finance_invoices as inv')
                        ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                        ->where([
                            'inv.id' => $sinInv->id,
                            'inv.deleted_at' => null,
                            'item.deleted_at' => null,
                        ])
//                                ->get('*');
                        ->sum(DB::raw('qty * rate'));
                    $sessionRange[$ranKey]->$allInvoices[$key]['items_total'] = $invoiceItems;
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
                                foreach ($item_discount as $abiDis) {
//                            dd($item_discount,$user_login->user_id);
                                    if (FinanceFeesStudentDiscount::where([
                                        'discount_id' => $abiDis->id,
                                        'student_id' => $user_login->user_id
                                    ])->exists()) {
                                        $abi_item_single_discount += $abiDis->percentage;
                                    }
                                }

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
            }*/
            foreach ($sessionRange as $ranKey => $range) {
                foreach ($range->allInvoices as $key => $sinInv) {
                    foreach ($allInvoices as $key => $sinInv) {
                        $invoiceItems = DB::table('finance_invoices as inv')
                            ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                            ->where([
                                'inv.id' => $sinInv->id,
                                'inv.deleted_at' => null,
                                'item.deleted_at' => null,
                            ])
//                                ->get('*');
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
                                    foreach ($item_discount as $abiDis) {
//                            dd($item_discount,$user_login->user_id);
                                        if (FinanceFeesStudentDiscount::where([
                                            'discount_id' => $abiDis->id,
                                            'student_id' => $user_login->user_id
                                        ])->exists()) {
                                            $abi_item_single_discount += $abiDis->percentage;
                                        }
                                    }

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

                    $this_range_inv_grand_total   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->sum('grand_total');
                    $this_range_inv_grand_dis   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->sum('grand_discount');
                    $this_range_inv_total   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->sum('tot_amount');
                    $this_range_inv_total_paid   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->sum('tot_paid_amount');

                    $this_range_inv   =   FinanceInvoice::
                    where('due_date', '>=', $range->start_date)
                        ->where('due_date', '<=', $range->end_date)
                        ->where([
                            'type' => $user_type,
                            'type_id' => $user_type_id,
//                            'acc_session_id' => $this->currentSessionId,
                        ])
                        ->get(['id']);
                    $hash_inv_ids   =   "";
                    foreach ($this_range_inv as $keyInv=>$inv){
                        if (count($this_range_inv)-1 == $keyInv) {
                            $hash_inv_ids .= Hashids::encode($inv->id);
                        }
                        else{
                            $hash_inv_ids .= Hashids::encode($inv->id) . ",";
                        }
                    }

                    $sessionRange[$ranKey]->grand_total =   $this_range_inv_grand_total;
                    $sessionRange[$ranKey]->grand_dis =   $this_range_inv_grand_dis;
                    $sessionRange[$ranKey]->total_amount =   $this_range_inv_total;
                    $sessionRange[$ranKey]->tot_paid_amount =   $this_range_inv_total_paid;
                    $sessionRange[$ranKey]->tot_remaining_amount =   $this_range_inv_total-$this_range_inv_total_paid;
                    $sessionRange[$ranKey]->invoices_ids =   $hash_inv_ids;

                }
            }
        }
        else{
            foreach ($allInvoices as $key => $sinInv) {
                $invoiceItems = DB::table('finance_invoices as inv')
                    ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                    ->where([
                        'inv.id' => $sinInv->id,
                        'inv.deleted_at' => null,
                        'item.deleted_at' => null,
                    ])
//                                ->get('*');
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
                            foreach ($item_discount as $abiDis) {
//                            dd($item_discount,$user_login->user_id);
                                if (FinanceFeesStudentDiscount::where([
                                    'discount_id' => $abiDis->id,
                                    'student_id' => $user_login->user_id
                                ])->exists()) {
                                    $abi_item_single_discount += $abiDis->percentage;
                                }
                            }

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
        }
//        dd($sessionRange);

        /*$allInvoices   =   FinanceInvoice::where([
                                'type'      =>  $user_type,
                                'type_id'   =>  $user_type_id,
                            ])
                            ->orderBy('invoice_date',"DESC")
                            ->get();*/
    //    dd($allInvoices);
        $original_total = $allInvoices->sum('items_total');
//        dd($original_total);
        $abi_total = $allInvoices->sum('tot_amount');
        $discount_total = $allInvoices->sum('discount_amount');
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
            ])->exists())
            {
                //dd('bb');
                //$singleDetail = AdmittedStudent::findOrFail($user_type_id);
                //$studentAcademic = (object)MyHelper::studentAcademic($user_type_id, $singleDetail->section_id);
                $userDetails = (object)MyHelper::singleUserDetail($user_type_id, "student",$request->sess_id);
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
                    'status' => "paid"
                ])->orderBy('created_at', 'DESC')->get(['id', 'created_at', 'transaction_id']);
                foreach ($myMultiPayment as $key => $SinMulti) {
                    $invoice_ids = MultipaymentInvoice::where('multipayment_id', $SinMulti->id)->get(['invoice_id']);
                    $tot = 0;
                    $paid = 0;
                    $fee_detail = [];
                    $first_payment_date = "";
                    $fee_session    =   [];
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
                        $fee_session[] = AcademicSession::join('finance_fees as ff','academic_sessions.id','=','ff.acc_session_id')
                                        ->where('ff.id',$inv->fees_id)->pluck('academic_sessions.session_name');
                    }
                    $myMultiPayment[$key]->total = $tot;
                    $myMultiPayment[$key]->paid = $paid;
                    $myMultiPayment[$key]->fees_detail = $fee_detail;
                    $myMultiPayment[$key]->payment_date = $first_payment_date;
                    $myMultiPayment[$key]->fee_session = $fee_session;
                }
//            dd($myMultiPayment);
                //end multi payment

                //
                $total_invoice_amt  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                ->where([
                    'fi.type'  =>  $user_type,
                    'fi.type_id'   =>  $user_type_id,
                'finance_fees.acc_session_id'   =>  $request->sess_id
                ])
                ->sum('tot_amount');
                $total_invoice_amt_paid  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $request->sess_id
                    ])
                    ->sum('tot_paid_amount');
                $total_invoice_amt_due_till_today  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $request->sess_id,
                        'fi.tot_paid_amount'    =>  0
                    ])
                    ->whereDate('fi.invoice_date','<',Carbon::now())
                    ->sum('tot_amount');
                $total_invoice_amt_unpaid_prev_session  =   0;
                $current_session_start_date =   AcademicSession::findOrFail($request->sess_id,['start_date']);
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
        $allFinanceAccount   =  FinanceAccount::where('status','=','active')->orderBy('account_name','ASC')->get();

        $current_data   =   Carbon::now()->format('Y-m-d');
        $my_fin_id  =   FinanceAccount::where([
            'online'    =>  0,
            'status'    =>  'active'
        ])->first();
        if ($my_fin_id){
            $account_id_selected    =   $my_fin_id->id;
        }
        else{
            $account_id_selected    =   1;
        }
//        dd($my_fin_id);
        $allInvoiceItems = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
            ->join('finance_invoice_items as fii','fii.invoice_id','fi.id')
            ->where([
                'finance_fees.acc_session_id' => $this->currentSessionId,
                'fi.type' => 'student',
                'fi.type_id' => $user_login->user_id,
                'fii.item_name' => 'Late Fine',
                'finance_fees.status' => 'active',
                'fi.status' => 'active',
                'fii.deleted_at' => null,
                'fi.deleted_at' => null,
                'finance_fees.deleted_at' => null,
            ])->get(['fii.tot_amt','fi.tot_amount','fi.tot_paid_amount','fi.id']);

        foreach ($allInvoiceItems as $key_item=>$Items){
            if($Items->tot_amount == $Items->tot_paid_amount){
                $allInvoiceItems[$key_item]->paid = $Items->tot_amt;
            }
            else{
                $allInvoiceItems[$key_item]->unpaid = $Items->tot_amt;
            }
        }

        $allInvoiceItemsPaid = $allInvoiceItems->sum(['paid']);
        $allInvoiceItemsUnpaid = $allInvoiceItems->sum(['unpaid']);
        $FeesInvoice = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
            ->where([
                'finance_fees.acc_session_id' => $this->currentSessionId,
                'fi.type' => 'student',
                'fi.type_id' => $user_type_id,
                'fi.tot_paid_amount' => 0,
                'finance_fees.status' => 'active',
                'fi.status' => 'active',
                'fi.deleted_at' => null,
                'finance_fees.deleted_at' => null,
            ])->get(['finance_fees.fees_name','fi.id']);
        $FinanceSetting = FinanceSetting::first();
        $AcademicSession = AcademicSession::where(['id'  => $request->sess_id])->first();


        /* return view('finance.collect_fees',[
             'show'          =>  true,
             'allInvoices'   =>  $allInvoices,
             'unique_id'     =>  $unique_id,
             'userDetails'   =>  $userDetails,
             'allFinanceAccount' =>  $allFinanceAccount,
             'studentHostelHistory'       =>   $studentHostelHistory,
             'studentId'                  =>   $user_type_id,
             'roomIDandPrice'             =>   $roomIDandPrice,
             'paidHostelFees'             =>   $paidHostelFees,

             'busFees'                    =>   $busFees,
             'busFeesPaid'                =>   $busFeesPaid,
             'sid'                        =>   $user_type_id,
             'current_data'               =>   $current_data,
             'myMultiPayment'            =>  $myMultiPayment,
         ]);*/
        return view('finance.collect_fees_new',[
            'show'                      =>  true,
            'allInvoices'               =>  $allInvoices,
            'unique_id'                 =>  $unique_id,
            'userDetails'               =>  $userDetails,
            'allFinanceAccount'         =>  $allFinanceAccount,
            'studentHostelHistory'       =>   $studentHostelHistory,
            'studentId'                  =>   $user_type_id,
            'roomIDandPrice'             =>   $roomIDandPrice,
            'paidHostelFees'             =>   $paidHostelFees,
            'busFees'                    =>   $busFees,
            'busFeesPaid'                =>   $busFeesPaid,
            'sid'                        =>   $user_type_id,
            'current_data'               =>   $current_data,
            'myMultiPayment'            =>  $myMultiPayment,
            'total_invoice_amt'         =>  $total_invoice_amt,
            'total_invoice_amt_paid'    =>  $total_invoice_amt_paid,
            'total_invoice_amt_due_till_today'      =>  $total_invoice_amt_due_till_today,
            'total_invoice_amt_unpaid_prev_session' =>  $total_invoice_amt_unpaid_prev_session,
            'discounts'             =>  $discounts,
            'original_total'        =>  $original_total,
            'abi_total'             =>  $abi_total,
            'discount_total'        =>  $discount_total,
            'account_id_selected'   =>  $account_id_selected,
            'parent_login_id'       =>  $parent_login_id,
            'sessionRange'          =>  $sessionRange,
            'session_id'            =>$request->sess_id,
            'allInvoiceItemsPaid'            =>  $allInvoiceItemsPaid,
            'allInvoiceItemsUnpaid'            =>  $allInvoiceItemsUnpaid,
            'FeesInvoice'            =>  $FeesInvoice,
            'FinanceSetting'            =>  $FinanceSetting,
            'AcademicSession'            =>  $AcademicSession,
        ]);
    }

    public function collectFees(Request $request){
       /* return view('finance.collect_fees',[
            'show'          =>  false,
            'unique_id'     =>  null,
            'current_data'  =>   Carbon::now()->format('Y-m-d')
        ]); */
        return view('finance.collect_fees_new',[
            'show'          =>  false,
            'unique_id'     =>  null,
            'current_data'  =>   Carbon::now()->format('Y-m-d'),
            'account_id_selected'   =>  ""
        ]);
    }

    public function getSessionFees(Request $request){
        $acc_session_id     =   $request->acc_session_id;
        $acc_session_fees   =   FinanceFee::where([
                                    ['acc_session_id',$acc_session_id],
                                    ['status',"active"]
                                ])->get(['id','fees_name']);

        $session_school_classes =   DB::table('classes as cls')
                ->join('session_classes as sess_cls','cls.id','=','sess_cls.class_id')
                ->where([
                    ['sess_cls.acc_session_id',$acc_session_id],
//                    ['cls.type','school'],
//                    ['cls.type_id',null],
                    ['cls.status',"active"],
                    ['cls.deleted_at',null],
                    ['sess_cls.deleted_at',null],
                ])
                ->select(['cls.type as type','cls.id as id','cls.name as admission_name','cls.code','sess_cls.acc_session_id as acc_session_id'])
                ->orderBy('cls.name','ASC')
                ->get();
        foreach ($session_school_classes as $key=>$cls){
            $session_school_classes[$key]->type = 'class';
            $session_school_classes[$key]->admission_name = $cls->admission_name.' ('.$cls->code.')';
        }

        $session_course =   DB::table('academic_courses as course')
            ->join('session_courses as sess_course','course.id','=','sess_course.course_id')
            ->where([
                ['sess_course.acc_session_id',$acc_session_id],
//                ['course.has_specialization',0],
                ['course.status',"active"],
                ['course.deleted_at',null],
                ['sess_course.deleted_at',null],
            ])
            ->select(['course.id as id','course.name as admission_name','course.short_code','sess_course.acc_session_id as acc_session_id'])
            ->orderBy('course.name','ASC')
            ->get();
        foreach ($session_course as $key=>$course){
            $session_course[$key]->type = 'course';
            $session_course[$key]->admission_name = $course->admission_name.' ('.$course->short_code.')';
        }

        $session_specialization =   DB::table('academic_courses as course')
            ->join('academic_specializations as special','course.id','=','special.course_id')
            ->join('session_specializations as sess_special','special.id','=','sess_special.specialization_id')
            ->where([
                ['sess_special.acc_session_id',$acc_session_id],
//                ['course.has_specialization',1],
                ['course.status',"active"],
                ['special.status',"active"],
                ['course.deleted_at',null],
                ['special.deleted_at',null],
                ['sess_special.deleted_at',null],
            ])
            ->select(['special.id as id','special.name as admission_name','special.short_code as special_short_code','course.name as course_name','course.short_code as course_short_code','sess_special.acc_session_id as acc_session_id'])
            ->orderBy('special.name','ASC')
            ->get();

        foreach ($session_specialization as $key=>$special){
            $session_specialization[$key]->type = 'specialization';
            $session_specialization[$key]->admission_name = $special->admission_name.' ('.$special->special_short_code.')['.$special->course_short_code.']';
        }
        //dd($session_specialization);
        //dd($session_school_classes,$session_course,$session_specialization);
        $admission  =   $session_school_classes->merge($session_course)->merge($session_specialization);
        //dd($admission);

        //dd($session_school_classes);
        return response()->json([
            'acc_session_fees'  =>  $acc_session_fees,
            'admission'         =>  $admission,
            'classes'           =>  $session_school_classes,
            'courses'           =>  $session_course,
            'specialization'    =>$session_specialization,
        ]);
    }

    public function deleteInvoice(Request $request){
        //dd($request->all());
        $request->validate([
            'invoiceId'=>'required',
        ]);

        DB::beginTransaction();
        try{
            $invoiceId=Hashids::decode($request->invoiceId)[0];
            $checkInvoice   =   FinanceInvoice::findOrFail($invoiceId);
            if ($checkInvoice){
                $checkInvoice->delete();
                DB::commit();
            }
            return response()->json([
                'status'    =>  'success',
                'message'   =>  'Invoice has been deleted successfully',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Something went wrong.',
            ]);
        }
    }

    public function viewFeesReport(Request $request){
        $fees_id    =   Hashids::decode($request->fId)[0];
        //dd($fees_id);
        $fees  =   FinanceFee::findOrFail($fees_id);
        //$fees_detail  =   FinanceFee::findOrFail($fees_id);
        $totInvoices    =   FinanceInvoice::where('fees_id','=',$fees_id)->count();

        $allInvoices    =   FinanceInvoice::where([
                'fees_id'   =>  $fees_id,
                'status'    =>  'active',
        ])->get();

        $grandInvoiceAmount= 0;
        $grandInvoiceAmountReceived= 0;

        $fullPaid=0;
        $partialPaid=0;
        $notPaid=0;

        foreach ($allInvoices as $singIn){
            $invoice_tot         =   MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
            $invoice_tot_paid    =   MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));

            $grandInvoiceAmount =   $grandInvoiceAmount +   $invoice_tot;
            $grandInvoiceAmountReceived=$grandInvoiceAmountReceived+$invoice_tot_paid;

            if ($invoice_tot==$invoice_tot_paid){
                $fullPaid++;
            }
            elseif (($invoice_tot>$invoice_tot_paid)&&($invoice_tot_paid<>0)){
                $partialPaid++;
            }
            else{
                $notPaid++;
            }

        }


        /*  return view('finance.report_fees',[
            'totInvoices'                   =>  $totInvoices,
            'grandInvoiceAmount'            =>  $grandInvoiceAmount,
            'grandInvoiceAmountReceived'    =>  $grandInvoiceAmountReceived,
            'fullPaid'                      =>  $fullPaid,
            'partialPaid'                   =>  $partialPaid,
            'notPaid'                       =>  $notPaid,
        ]);  */

        return view('finance.report_fees_new',[
            'totInvoices'                   =>  $totInvoices,
            'grandInvoiceAmount'            =>  $grandInvoiceAmount,
            'grandInvoiceAmountReceived'    =>  $grandInvoiceAmountReceived,
            'fullPaid'                      =>  $fullPaid,
            'partialPaid'                   =>  $partialPaid,
            'notPaid'                       =>  $notPaid,
            'fees_name'                     =>  $fees->fees_name,
            'fId'                           =>  $request->fId
        ]);
    }

    public function invoicePayment(Request $request){
//        dd($request->all());
        $request->validate([
            'payGrandTotalAA'  =>  'required|numeric',
            'paid_amount'   =>  'required|numeric',
            'pay_type'      =>  'required',
            'invoice_id'    =>  'required',
            'paid_by'       =>  'required',
        ]);

        $invoice_idd = $request->invoice_id ;
        $invoice_id=Hashids::decode($request->invoice_id)[0];

        $inv_fees   =   DB::table("finance_invoices as fi")
                            ->join('finance_fees as ff','ff.id','=','fi.fees_id')
                            ->where([
                                'fi.id' =>  $invoice_id,
                                'fi.status' =>  "active",
                                'ff.status' =>  "active",
                            ])
                            ->select('ff.partial_payment')
                            ->first();
        $receive_amt    =   0;
        if ($request->exists('payGrandTotal_2')){
            $request->validate([
                'payGrandTotal_2'  =>  'required|numeric',
            ]);
            if ($inv_fees->partial_payment==0) {
                if ($request->paid_amount != $request->payGrandTotalAA + $request->payGrandTotal_2) {
                    return redirect()->back()->with('error', 'Mismatch Amount');
                }
            }
            $receive_amt    =   $request->payGrandTotalAA + $request->payGrandTotal_2;
        }
        else{
            if ($inv_fees->partial_payment==0) {
                if ($request->paid_amount != $request->payGrandTotalAA) {
                    return redirect()->back()->with('error', 'Mismatch Amount');
                }
            }
//            dd('aa');
            $receive_amt    =   $request->payGrandTotalAA;
        }
//        dd('aa');

        $current_time   =   Carbon::now()->format('H:i:s');
        $data_time  =   $request->payment_date." ".$current_time;
        //dd($request->payment_date,$current_time,$data_time);

        /*$invoice_id=Hashids::decode($request->invoice_id)[0];
        //discount apply
        if ($request->discount_amount>0){
            $invoice    =   FinanceInvoice::findOrFail($invoice_id);
//            dd($invoice);
            if (($invoice->discount_type=="amount")&&($invoice->discount_qty>0)){
//                dd('if');
                $invoice->discount_qty     =   $invoice->discount_qty+$request->discount_amount;
            }
            else{
//                dd('else');
                $invoice->discount_qty     =   $request->discount_amount;
            }
            $invoice->discount_label   =   $request->discount_reason;
            $invoice->discount_type    =   "amount";
            $invoice->update();
//                    dd($invoice);
        }*/

        DB::beginTransaction();
        try{
            if ($request->transaction_id!=="cash"&& $request->transaction_id!=="bank collect"){
                $finSetting =   FinanceSetting::first();
                if ($finSetting){
                    if ($finSetting->transaction_id_unique==1){
                        if (FinanceInvoicePayment::where([
                            'transaction_id'    =>  $request->transaction_id
                        ])->exists()){
                            DB::rollBack();
                            return redirect()->back()->with('error','Transaction Id already exists');
                        }
                    }
                }
            }
            if ($request->pay_type=="manual"){
                $request->validate([
                    'payment_method'  =>  'required',
                    'transaction_id'  =>  'required',
                    'payment_date'    =>  'required|date_format:Y-m-d',
                    'account_no'      =>  'required|exists:finance_accounts,id'
                ]);
                //discount apply
                $invoice    =   FinanceInvoice::findOrFail($invoice_id);
                if ($request->discount_amount>0){
                    if (($invoice->discount_type=="amount")&&($invoice->discount_qty>0)){
                        $invoice->discount_qty     =   $invoice->discount_qty+$request->discount_amount;
                        $invoice->tot_amount    =   $invoice->tot_amount-$request->discount_amount;
                    }
                    else{
                        $invoice->discount_qty     =   $request->discount_amount;
                        $invoice->tot_amount    =   $invoice->tot_amount-$request->discount_amount;
                    }
                    $invoice->discount_label   =   $request->discount_reason;
                    $invoice->discount_type    =   "amount";
                    $invoice->update();
//                    dd($invoice);
                }

                $invoice_tot         =   MyHelper::getInvoiceTotal($request->invoice_id);
                $invoice_tot_paid    =   MyHelper::getInvoicePaymentAmount($request->invoice_id);
                $remainingAmount     =   $invoice_tot-$invoice_tot_paid;
//                dd($invoice_tot,$invoice_tot_paid,$remainingAmount);
                $fees_detail     =   FinanceFee::findOrFail(FinanceInvoice::findOrFail($invoice_id,array('fees_id'))->fees_id);
                if ($fees_detail->partial_payment==0) {
                    $amount_paid = $request->paid_amount;
                }
                elseif ($fees_detail->partial_payment==1){
                    $amount_paid = $request->payGrandTotalAA;
                }
//                dd($request->all(),$remainingAmount,$amount_paid);
                if ($remainingAmount>=$amount_paid){

                    if ($fees_detail->partial_payment==1){
                        /*dd($amount_paid);
                        if ($amount_paid>0) {*/
                            $savePayment = new FinanceInvoicePayment;
                            $savePayment->invoice_id = $invoice_id;
                            $savePayment->paid_amount = $request->payGrandTotalAA;
                            $savePayment->payment_type = $request->pay_type;
                            $savePayment->payment_method = $request->payment_method;
                            $savePayment->receipt_no = $request->receipt_no;
                            if ($request->transaction_id == null) {
                                $savePayment->transaction_id = MyHelper::transactionId('fees');
                            } else {
                                $savePayment->transaction_id = $request->transaction_id;
                            }
                            //$savePayment->transaction_id =  MyHelper::transactionId('fees');
                            $savePayment->payment_date = $data_time;
                            //$savePayment->payment_date   =  $request->payment_date;
                            $savePayment->paid_by = $request->paid_by;
                            $savePayment->account_id = $request->account_no;
                            if (Auth::id()) {
                                $savePayment->collector_id = Auth::id();
                            }
                            $savePayment->save();
                            if($invoice->tot_paid_amount<>null){
                                $invoice->tot_paid_amount   =   $invoice->tot_paid_amount   +   $request->payGrandTotalAA;
                                $invoice->update();
                            }
                            if ($request->exists('payGrandTotal_2')){
                                $savePayment = new FinanceInvoicePayment;
                                $savePayment->invoice_id = $invoice_id;
                                $savePayment->paid_amount = $request->payGrandTotal_2;
                                $savePayment->payment_type = $request->pay_type;
                                $savePayment->payment_method = $request->payment_method_2;
                                if ($request->transaction_id == null) {
                                    $savePayment->transaction_id = MyHelper::transactionId('fees');
                                } else {
                                    $savePayment->transaction_id = $request->transaction_id;
                                }
                                //$savePayment->transaction_id =  MyHelper::transactionId('fees');
                                $savePayment->payment_date = $data_time;
                                //$savePayment->payment_date   =  $request->payment_date;
                                $savePayment->paid_by = $request->paid_by;
                                $savePayment->account_id = $request->account_no_2;
                                if (Auth::id()) {
                                    $savePayment->collector_id = Auth::id();
                                }
                                $savePayment->save();
                                if($invoice->tot_paid_amount<>null){
                                    $invoice->tot_paid_amount   =   $invoice->tot_paid_amount   +   $request->payGrandTotal_2;
                                    $invoice->update();
                                }
                            }
                        /*}
                        else{
                            DB::rollBack();
                            return redirect()->back()->with('error','Amount must be greater then 0');
                        }*/

                    }
                    else if($fees_detail->partial_payment==0){
                        if ($remainingAmount==$request->paid_amount){
                            /*if ($amount_paid>0) {*/

                                $savePayment    =   new FinanceInvoicePayment;
                                $savePayment->invoice_id     =  $invoice_id;
                                $savePayment->paid_amount    =  $request->payGrandTotalAA;
                                $savePayment->payment_type   =  $request->pay_type;
                                $savePayment->payment_method =  $request->payment_method;
                                $savePayment->receipt_no =  $request->receipt_no;
                                if ($request->transaction_id==null) {
                                    $savePayment->transaction_id = MyHelper::transactionId('fees');
                                }
                                else{
                                    $savePayment->transaction_id = $request->transaction_id;
                                }
                                //$savePayment->transaction_id =  MyHelper::transactionId('fees');
                                $savePayment->payment_date   =  $data_time;
                                //$savePayment->payment_date   =  $request->payment_date;
                                $savePayment->paid_by        =  $request->paid_by;
                                $savePayment->account_id     =  $request->account_no;
                                if (Auth::id()){
                                    $savePayment->collector_id =    Auth::id();
                                }
                                $savePayment->save();

                                if ($request->exists('payGrandTotal_2')) {
                                    $savePayment2 = new FinanceInvoicePayment;
                                    $savePayment2->invoice_id = $invoice_id;
                                    $savePayment2->paid_amount = $request->payGrandTotal_2;
                                    $savePayment2->payment_type = $request->pay_type;
                                    $savePayment2->payment_method = $request->payment_method_2;
                                    if ($request->transaction_id_2 == null) {
                                        $savePayment2->transaction_id = MyHelper::transactionId('fees');
                                    } else {
                                        $savePayment2->transaction_id = $request->transaction_id_2;
                                    }
                                    $savePayment2->payment_date = $data_time;
                                    $savePayment2->paid_by = $request->paid_by;
                                    $savePayment2->account_id = $request->account_no_2;
                                    if (Auth::id()) {
                                        $savePayment2->collector_id = Auth::id();
                                    }
                                    $savePayment2->save();
                                }
                            /*}
                            else{
                                DB::rollBack();
                                return redirect()->back()->with('error','Amount must be greater then 0');
                            }*/
                        }
                        else{
                            return redirect()->back()->with('error','Partial Payment Unavailable!');
                        }
                    }
                    else{}
                }
                else{
//                    dd('xx');
                    DB::rollBack();
                    return redirect()->back()->with('error',"Payment amount cannot be greater then remaining amount");
                }
            }
            elseif ($request->pay_type=="virtual"){

            }
            else{

            }
            $student =  FinanceInvoice::findOrFail($invoice_id,['type','type_id']);
            $parent_id  = AdmittedStudent::findOrFail($student->type_id,['parent_id']);
            $student_login  =   Login::where([
                'user_type'  => $student->type,
                "user_id"   =>  $student->type_id
            ])->first(['id','unique_id']);
//            dd($student_login);
            $parent_detail =   ParentGuardian::findOrFail($parent_id->parent_id,['mobile']);
            $user_login =   Login::where([
                'user_type' =>  "parent",
                'user_id'   =>  $parent_id->parent_id
            ])->first(['id']);
            $body   =   "Payment successful for unique id: $student_login->unique_id  amount: Rs $receive_amt and transaction no is $savePayment->transaction_id";
            $newSMS = new SentSMS;
            $newSMS->sms_from   =  "Administrator" ;
            $newSMS->sms_from_id   =  9; ;
            $newSMS->sms_to     =  $parent_detail->mobile;
            $newSMS->sms_to_id     =  $user_login->id;
            $newSMS->type       =  "push";
            $newSMS->message    =  $body;
            $newSMS->save();
//            dd($parent_id);

//            dd($user_login);
            if ($user_login){
                $fcm_devices = FCMDevice::where([
                    'login_id' =>  $user_login->id,
                    'status' => 1
                ])->get(['registration_id']);
                if ($fcm_devices->count()>0) {
                    $details_new = [
                        'to' => [],
                        'title' => "Fees Payment",
                        'body' =>   $body
                    ];
                    $device_to = [];
                    foreach ($fcm_devices as $device) {
                        $device_to[] = $device->registration_id;
                    }
                    $details_new['to'] = $device_to;
                    PushNotificationJob::dispatch($details_new)->delay(now()->addSeconds(5));
                }
            }
            //dd('zz');
            DB::commit();
          /* $url = "<a  href=".route("print-invoice",$invoice_id).">Print</a>";*/
            return redirect()->back()->with([
                'success2'   => "Payment Successful",
                'type'       => "single",
                'invoice_id' => $invoice_idd,
                'sess_id' => $request->sess_id,
            ]);
        }
        catch(\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }

    }

    public function getInvoicePaymentDetail(Request $request){
    //    dd($request->session_id);
        $invoice_id     =   Hashids::decode($request->invoiceId)[0];

        //$fees_detail    =   FinanceFee::findOrFail(FinanceInvoice::findOrFail($invoice_id,array('fees_id'))->fees_id);

        //$invoice_tot         =   MyHelper::getInvoiceTotal($request->invoiceId);
        //$invoice_tot_paid    =   MyHelper::getInvoicePaymentAmount($request->invoiceId);

        $invoiceItem    =   FinanceInvoiceItem::where('invoice_id','=',$invoice_id)->get(['id','invoice_id','item_name','item_description','rate','qty','discount as cus_discount','dis_type','fees_item_id']);
       // dd($invoiceItem);
        $tot_add_on_discount    =   0;
        $tot_add_on_discount_percentage =   0;
        $due_amount = 0;
        foreach ($invoiceItem as $key=>$item){
            $findDiscounts  =   FinanceInvoiceStudentItemDiscount::where([
                'item_id'   =>  $item->id,
            ])->get();
            $invoiceItem[$key]->discount    =   [];
            foreach ($findDiscounts as $dis){
                $discounts  =   DB::table('finance_fees_discounts as ffd')
                    ->join('finance_invoice_student_item_discounts as fisid','ffd.id','=','fisid.discount_id')
                    ->where([
                        'item_id'   =>  $dis->item_id
                    ])
                    ->select('ffd.id','ffd.name','fisid.percentage')
                    ->get();
                $invoiceItem[$key]->discount    =   $discounts;
                $add_on_discount    =   FinanceInvoiceStudentItemDiscount::where([
                    'item_id'   =>  $item->id
                ])->sum('percentage');
//                dd($add_on_discount);
                $tot_add_on_discount    +=  ($add_on_discount/100)*($item->qty*$item->rate);
                $tot_add_on_discount_percentage +=  $add_on_discount;
            }
            $due_amount += ($item->rate * $item->qty);
        }
        $invoiceDetail  =   FinanceInvoice::findOrFail($invoice_id);
        $financeFees   =   FinanceFee::findOrFail($invoiceDetail->fees_id);
        $fees_type     =   FinanceFeesType::findOrFail($financeFees->fees_type,['fees_type']);

        $invoice_payment_all    =   FinanceInvoicePayment::where('invoice_id',$invoice_id)->get();
        $userDetails = MyHelper::singleUserDetail($invoiceDetail->type_id, "student");

       // dd($due_amount);
        return response()->json([
          //  'due_amount'    =>  $invoice_tot-$invoice_tot_paid,
            /*'due_amount'    =>  ($invoiceDetail->grand_total-$invoiceDetail->grand_discount) - $invoiceDetail->tot_paid_amount,*/
            'due_amount'    =>  ($due_amount-$invoiceDetail->grand_discount) - $invoiceDetail->tot_paid_amount,
            'financeFees'   =>  $financeFees,
            'fees_type'     =>  $fees_type,
            'invoiceItem'   =>  $invoiceItem,
            'grandDiscount'   =>  $invoiceDetail->grand_discount,
            'invoice_payment_all'   =>  $invoice_payment_all,
            'StudentName'           =>  $userDetails['std_full_name'],
            'ClassSection'          =>  $userDetails['class_section'],
            'UniqueID'              =>  $userDetails['id_no'],
        ]);

    }

    public function updateFees(Request $request){
//        dd($request->all());
        $request->validate([
            'fees_name'         =>  'required|max:50',
            'invoice_date'      =>  'required|date_format:Y-m-d',
            'fees_type'         =>  'required',
            'due_date'          =>  'required|date_format:Y-m-d',
            'fees_description'  =>  'max:200',
            'enableDiscount'    =>  'required',
            'enableTax'         =>  'required',
            'fees_id'           =>  'required',
//            'admission_type'           =>  'required',
            //'fees_id'           =>  'required|exists:finance_fees,id',
        ]);
        if ($request->enableDiscount==1){
            $request->validate([
                'discount_name' =>  'required',
                'discount_qty'  =>  'required',
                'discountType'  =>  'required',
            ]);
        }
        /*if ($request->linkFinance==1){
            $request->validate([
                'account_id' => 'required',
            ]);
        }*/
        DB::beginTransaction();
        try {
            $fees_id    =   Hashids::decode($request->fees_id)[0];
            //abinash update the fees
            $abiFees = FinanceFee::findOrFail($fees_id);
            $abiFees->fees_name     = $request->fees_name;
            $abiFees->fees_type     = $request->fees_type;
            $abiFees->invoice_date  = $request->invoice_date;
            $abiFees->due_date      = $request->due_date;
            $abiFees->description   = $request->fees_description;
            $abiFees->admission_type   = $request->admission_type;
            if ($request->enableDiscount == 1) {
                $abiFees->discount_label = $request->discount_name;
                $abiFees->discount_qty   = $request->discount_qty;
                $abiFees->discount_type  = $request->discountType;
            }
            else{
                $abiFees->discount_label = null;
                $abiFees->discount_qty   = null;
                $abiFees->discount_type  = null;
            }
            /*$abiFees->partial_payment = $request->partial_payment;
            if ($request->linkFinance == 1) {
                $abiFees->account_id = $request->account_id;
            }*/
            $abiFees->update();


            $request->validate([
                'itemName.*'          =>  'required|max:50',
                'itemDescription.*'   =>  'max:500',
                'itemRate.*'          =>  'required|numeric',
                'itemQty.*'           =>  'required|numeric',
            ]);

            //delete previous if exist
            if (FinanceFeeItem::where('fees_id','=',$fees_id)->exists()){
                FinanceFeeItem::where('fees_id','=',$fees_id)->delete();
            }

            //abinash save fees item
            foreach ($request->itemName as $key=>$singleItem ){
                $abiItem    =   new FinanceFeeItem;
                $abiItem->fees_id           =   $fees_id;
                $abiItem->item_name         =   $request->itemName[$key];
                $abiItem->item_description  =   $request->itemDescription[$key];
                $abiItem->rate              =   $request->itemRate[$key];
                $abiItem->qty               =   $request->itemQty[$key];
                $abiItem->save();
//                dd($abiItem,$request->$key);
                if ($request->$key){
                    $discounts  =   $request->$key;
                    foreach ($discounts as $dis){
//                            dd($dis);
                        if (!FinanceFeesItemsDiscount::where([
                            'item_id'       => $abiItem->id,
                            'discount_id'   => $dis
                        ])->exists()) {
                            FinanceFeesItemsDiscount::firstOrCreate([
                                'item_id' => $abiItem->id,
                                'discount_id' => $dis
                            ]);
                        }
                    }
                }
            }

            //delete previous if exist
            if (FinanceFeeTax::where('fees_id','=',$fees_id)->exists()){
                FinanceFeeTax::where('fees_id','=',$fees_id)->delete();
            }
            //avi save the tax
            if ($request->enableTax==1){
                $request->validate([
                    'taxName.*'   =>  'required|max:50',
                    'taxRate.*'   =>  'required|numeric'
                ]);
                foreach ($request->taxName as $key=>$singleTax ) {
                    //abi save tax
                    $aviTax =   new FinanceFeeTax;
                    $aviTax->fees_id    =   $abiFees->id;
                    $aviTax->tax_name   =   $request->taxName[$key];
                    $aviTax->tax_rate   =   $request->taxRate[$key];
                    $aviTax->save();
                }
            }
            //dd('aa');
            DB::commit();
            return redirect()->back()->with('success','Fees has been Updated successfully');
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    public function getAllInvoice(Request $request){
        $fees_id       =   Hashids::decode($request->fees_id)[0];
        $allInvoices   =   FinanceInvoice::where('fees_id','=',$fees_id)->get()->toArray();

        return response()->json([
            'allInvoices'   =>  self::hashDBIds(['id','student_id','fees_id'],$allInvoices)
        ]);
    }

    public static function hashDBIds(array $idFieldsToHash,$inputCollection){
        foreach ($inputCollection as $key => $inputRow){
            foreach ($idFieldsToHash as $fieldName){
                $inputCollection[$key][$fieldName] = Hashids::encode($inputRow[$fieldName]);
            }
        }
        return $inputCollection;
    }

    public function editInvoice(Request $request){
//        dd($request->all());
        $invoice_id =   Hashids::decode($request->invoiceId)[0];
        $request->validate([
            'invoice_date'      =>  'required|date_format:Y-m-d',
            'due_date'          =>  'required|date_format:Y-m-d',
            'enableDiscount'    =>  'required',
            'enableTax'    =>  'required',
        ]);
        if ($request->enableDiscount==1){
            $request->validate([
                'discount_name' =>  'required',
                'discount_qty'  =>  'required',
                'discountType'  =>  'required',
            ]);
        }

        DB::beginTransaction();
        try {
            //abi update invoice
            $findInvoice    =   FinanceInvoice::findOrFail($invoice_id);
            $findInvoice->invoice_date  = $request->invoice_date;
            $findInvoice->due_date      = $request->due_date;
            if ($request->enableDiscount == 1) {
                $findInvoice->discount_label = $request->discount_name;
                $findInvoice->discount_qty   = $request->discount_qty;
                $findInvoice->discount_type  = $request->discountType;
            }
            else{
                $findInvoice->discount_label = null;
                $findInvoice->discount_qty   = null;
                $findInvoice->discount_type  = null;
            }
            $findInvoice->update();

            $request->validate([
                'itemName.*'          =>  'required|max:50',
                'itemDescription.*'   =>  'max:500',
                'itemRate.*'          =>  'required|numeric',
                'itemQty.*'           =>  'required|numeric',
            ]);

            //abinash save fees item
            //delete all if exist
            if (FinanceInvoiceItem::where('invoice_id','=',$invoice_id)->exists()){
                FinanceInvoiceItem::where('invoice_id','=',$invoice_id)->delete();
            }
            else{
                //new item
            }
            foreach ($request->itemName as $key=>$singleItem ){
                $findFeesItemId =   FinanceFeeItem::where([
                    'fees_id'   =>  $findInvoice->fees_id,
                    'item_name' =>  $request->itemName[$key],
                ])->first();
                $abiItem    =   new FinanceInvoiceItem;
                $abiItem->invoice_id        =   $invoice_id;
                $abiItem->item_name         =   $request->itemName[$key];
                $abiItem->item_description  =   $request->itemDescription[$key];
                $abiItem->rate              =   $request->itemRate[$key];
                $abiItem->qty               =   $request->itemQty[$key];
                $abiItem->original_tot               =   $request->itemRate[$key] * $request->itemQty[$key];
                $itemDiscount   =   0;
                if (is_array($request->discount_qty)==1) {
                    if ($request->discount_qty[$key] <> 0) {
                        $abiItem->discount = $request->discount_qty[$key];
                        $abiItem->dis_type = $request->discountType[$key];
                        if ($request->discountType[$key] == "percentage") {
                            $itemDiscount = (($request->discount_qty[$key] / 100) * $abiItem->original_tot);

                        } else {
                            $itemDiscount = $request->discount_qty[$key];
                        }
                        $abiItem->tot_dis = $itemDiscount;
                    }
                }
                $abiItem->tot_amt   =   $abiItem->original_tot  -   $itemDiscount;
                if ($findFeesItemId){
                    $abiItem->fees_item_id  =   $findFeesItemId->id;
                }
                $abiItem->save();
            }

            //avi save the tax
            //delete old tax
            if (FinanceInvoiceItemTax::where('invoice_id','=',$invoice_id)->exists()){
                FinanceInvoiceItemTax::where('invoice_id','=',$invoice_id)->delete();
            }
            else{
                //new item
            }
            if ($request->enableTax==1){
                $request->validate([
                    'taxName.*'   =>  'required|max:50',
                    'taxRate.*'   =>  'required|numeric'
                ]);
                if ($request->taxName) {
                    foreach ($request->taxName as $key => $singleTax) {
                        //abi save tax
                        $aviTax = new FinanceInvoiceItemTax;
                        $aviTax->invoice_id = $invoice_id;
                        $aviTax->tax_name = $request->taxName[$key];
                        $aviTax->tax_rate = $request->taxRate[$key];
                        $aviTax->save();
                    }
                }
                else{
                    return redirect()->back()->with('error','Add atleast one TAX');
                }
                //dd('dd');
            }

            //save updated total start
            $invoiceDetail  =   FinanceInvoice::findOrFail($invoice_id,['id','invoice_id','fees_id','type','type_id','invoice_date','due_date','discount_label','discount_qty','discount_type','tot_amount','tot_paid_amount']);
            $invoiceItem = FinanceInvoiceItem::where('invoice_id', '=', $invoice_id)->get(['item_name', 'item_description', 'rate', 'qty','original_tot','discount','dis_type','tot_amt']);
            $invoiceTax = FinanceInvoiceItemTax::where('invoice_id', '=', $invoice_id)->get();
            $totWithoutDiscount = 0;
            $totWithDiscount = 0;
            $tot_discount   =   0;
            foreach ($invoiceItem as $key => $singleItem) {
//                dd($singleItem);
                $totWithoutDiscount = $totWithoutDiscount + ($singleItem->rate * $singleItem->qty);
                $item_tot   =   ($singleItem->rate * $singleItem->qty);
                $discount   =   0;
                if ($singleItem->dis_type == "percentage") {
                    $discount   =   (($singleItem->discount / 100) * $item_tot);
                    $totWithDiscount = $totWithoutDiscount - $discount;
//                    dd($discount);
                } elseif ($singleItem->dis_type == "amount") {
                    $discount   =   $singleItem->discount;
                    $totWithDiscount = $totWithoutDiscount - $discount;
//                    dd($discount);
                }
                $tot_discount   +=  $discount;
            }
//            dd($tot_discount);

            if ($invoiceDetail->discount_qty <> null) {
                if ($invoiceDetail->discount_type == "percentage") {
                    $discount   =   (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                    $totWithDiscount = $totWithoutDiscount - $discount;
                } else {
                    $discount   =   $invoiceDetail->discount_qty;
                    $totWithDiscount = $totWithoutDiscount - $discount;
                }
                $tot_discount   +=  $discount;
            } else {
                $totWithDiscount = $totWithoutDiscount;
            }

            $totWithTax = 0;
            if ($invoiceTax) {
                $totTaxPer = 0;
                foreach ($invoiceTax as $key => $sinTax) {
                    $totTaxPer = $totTaxPer + $sinTax->tax_rate;
                }
                $totWithTax = $totWithDiscount + (($totTaxPer / 100) * $totWithDiscount);
            } else {
                //no tax
                $totWithTax = $totWithDiscount;
            }
//            dd($totWithoutDiscount,$tot_discount);
            //update
            $invoiceDetail->grand_total  =   $totWithoutDiscount;
            $invoiceDetail->grand_discount  =   $tot_discount;
            $invoiceDetail->tot_amount  =   $totWithoutDiscount -   $tot_discount;
            $invoiceDetail->update();
            //update
            //save updated total end
//            dd($invoiceDetail,$totWithoutDiscount,$tot_discount,$totWithoutDiscount -   $tot_discount);
            DB::commit();
//            dd($invoiceDetail);
            return redirect()->back()->with('success','Invoice has been updated successfully');
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage()." : ".$ex->getLine());
        }
    }

    public function getInvoiceDetail(Request $request){
        //dd($request->all());
        $invoiceId      =   Hashids::decode($request->invoiceId)[0];
        $invoiceDetail  =   FinanceInvoice::findOrFail($invoiceId);
        $invoiceItem    =   FinanceInvoiceItem::where('invoice_id','=',$invoiceId)->get(['id','invoice_id','item_name','item_description','rate','qty','discount as cus_discount','dis_type','fees_item_id']);
        $tot_add_on_discount    =   0;
        $tot_add_on_discount_percentage =   0;
        foreach ($invoiceItem as $key=>$item){
            $findDiscounts  =   FinanceInvoiceStudentItemDiscount::where([
                'item_id'   =>  $item->id,
            ])->get();
            $invoiceItem[$key]->discount    =   [];
            foreach ($findDiscounts as $dis){
                $discounts  =   DB::table('finance_fees_discounts as ffd')
                                ->join('finance_invoice_student_item_discounts as fisid','ffd.id','=','fisid.discount_id')
                                ->where([
                                    'item_id'   =>  $dis->item_id,
                                    'ffd.deleted_at'   =>  null,
                                    'fisid.deleted_at'   =>  null,
                                ])
                                ->select('ffd.id','ffd.name','fisid.percentage')
                                ->get();
                $invoiceItem[$key]->discount    =   $discounts;
                $add_on_discount    =   FinanceInvoiceStudentItemDiscount::where([
                    'item_id'   =>  $item->id
                ])->sum('percentage');
//                dd($add_on_discount);
                $tot_add_on_discount    +=  ($add_on_discount/100)*($item->qty*$item->rate);
                $tot_add_on_discount_percentage +=  $add_on_discount;
            }
        }
        $invoiceTax     =   FinanceInvoiceItemTax::where('invoice_id','=',$invoiceId)->get();
        $invoice_invoice_tax_tot    =   $invoiceTax->sum('tax_rate');
//        dd($invoice_invoice_tax_tot);


        $financeFees   =   FinanceFee::findOrFail($invoiceDetail->fees_id);
        $fees_type     =   FinanceFeesType::findOrFail($financeFees->fees_type,['fees_type']);

        //dd($invoiceDetail,$invoiceItem,$invoiceTax);

        //$invoiceDetail['id']  =   Hashids::encode($invoiceDetail->id);
        //dd($invoiceDetail);

        return response()->json([
            'invoiceDetail' =>  $invoiceDetail,
            'invoiceItem'   =>  $invoiceItem,
            'invoiceTax'    =>  $invoiceTax,
            'financeFees'   =>  $financeFees,
            'fees_type'     =>  $fees_type,
            'tot_add_on_discount'   =>  $tot_add_on_discount,
            'tot_add_on_discount_percentage'    =>  $tot_add_on_discount_percentage,
            'invoice_invoice_tax_tot'   =>  $invoice_invoice_tax_tot
        ]);
    }

    public function viewMyFeesInvoices(Request $request,$sId){
        $allInvoices   =   FinanceInvoice::where([
            ['type','=','student'],
            ['type_id','=',$sId],
            //'fees_id'      =>  $fees_id,
            //'student_id'   =>  $sId,
        ])->get();
        return view('finance.invoice',[
            'allInvoices'   =>  $allInvoices,
        ]);
    }

    public function viewFeesInvoices(Request $request){
        /*$user_type  =   auth()->user()->user_type;
        $user_id    =   auth()->user()->user_id;

        if ($user_type=="student"){
            $allInvoices   =   FinanceInvoice::where([
                                    //'fees_id'      =>  $fees_id,
                                    'student_id'   =>  $user_id,
                                ])->get();
            return view('finance.invoice',[
                'allInvoices'   =>  $allInvoices,
            ]);
        }
        else{*/
            $fees_id       =   Hashids::decode($request->fId)[0];
            $financeFees   =   FinanceFee::findOrFail($fees_id);
            $allInvoices   =   FinanceInvoice::where('fees_id','=',$fees_id)->get();
            $fees_type     =   FinanceFeesType::findOrFail($financeFees->fees_type,['fees_type']);
            $allFinanceAccount   =  FinanceAccount::where('status','=','active')->orderBy('account_name','ASC')->get();

      //  dd($allInvoices);
        /* return view('finance.invoice',[
            'allInvoices'   =>  $allInvoices,
            'financeFees'   =>  $financeFees,
            'fees_type'     =>  $fees_type,
            'fees_id'       =>  $request->fId,
            'allFinanceAccount' =>  $allFinanceAccount,
            'current_data'  =>   Carbon::now()->format('Y-m-d')
        ]); */
        return view('finance.invoice_new',[
            'allInvoices'   =>  $allInvoices,
            'financeFees'   =>  $financeFees,
            'fees_type'     =>  $fees_type,
            'fees_id'       =>  $request->fId,
            'allFinanceAccount' =>  $allFinanceAccount,
            'session_id' =>  null,
            'current_data'  =>   Carbon::now()->format('Y-m-d')
        ]);
        //}
    }

    public function addPayers(Request $request){
        //dd($request->all());
        DB::beginTransaction();
        try {
            $fees_id    =   Hashids::decode($request->fees_id)[0];
            $payer_type =   $request->fees_payer;

            //get fees detail
            $fees_detail  =   FinanceFee::findOrFail($fees_id);
            $fees_item    =   FinanceFeeItem::where('fees_id','=',$fees_id)->get();
            $fees_tax     =   FinanceFeeTax::where('fees_id','=',$fees_id)->get();

            $invoiceGeneratedCount  =   0;

            foreach ($request->editPayers as $key=>$singlePayer){
                //abi save payer
                if (!FinanceFeePayer::where([
                    'fees_id'    =>  $fees_id,
                    'payer_type' =>  $payer_type,
                    'payer_id'   =>  $singlePayer
                ])->exists()){
                    $abiPayer   =   new FinanceFeePayer;
                    $abiPayer->fees_id     =  $fees_id;
                    $abiPayer->payer_type  =  $payer_type;
                    $abiPayer->payer_id    =  $singlePayer;
                    $abiPayer->save();
                }

                if ($payer_type=="class"){
                    $allClassSections   =   MyHelper::academic('sections',$this->currentSessionId,$singlePayer);
                    foreach ($allClassSections as $sec) {
                        //academic session students
                        if($fees_detail->admission_type==null) {
                            $section_students = DB::table('admitted_students as adStd')
                                ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                ->where([
                                    'ass.session_id' => $this->currentSessionId,
                                    'ass.section_id' => $sec->id,
                                    'ass.deleted_at' => null,
                                    'adStd.deleted_at' => null
                                ])
                                ->select('adStd.id')
                                ->get();
                        }
                        elseif($fees_detail->admission_type=="new"){
                            $section_students = DB::table('admitted_students as adStd')
                                ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                ->where([
                                    'ass.session_id' => $this->currentSessionId,
                                    'ass.section_id' => $sec->id,
                                    'ass.admission_type' => "new",
                                    'ass.deleted_at' => null,
                                    'adStd.deleted_at' => null
                                ])
                                ->select('adStd.id')
                                ->get();
//                            dd($section_students);
                        }
                        elseif($fees_detail->admission_type=="renewal"){
                            $section_students = DB::table('admitted_students as adStd')
                                ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                ->where([
                                    'ass.session_id' => $this->currentSessionId,
                                    'ass.section_id' => $sec->id,
                                    'ass.admission_type' => "renewal",
                                    'ass.deleted_at' => null,
                                    'adStd.deleted_at' => null
                                ])
                                ->select('adStd.id')
                                ->get();
                        }
                        else{

                        }
                        foreach ($section_students as $keyStud => $singleStud) {
                            $login = Login::where([
                                'user_id' => $singleStud->id ,
                                'user_type'      =>  "student"
                            ])->first();
                            if($login->status == "active") {
                                //check if invoice is generated
                                if (!FinanceInvoice::where([
                                    'fees_id' => $fees_id,
                                    'type' => "student",
                                    'type_id' => $singleStud->id,
                                ])->exists()) {
                                    // new invoice
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id = $fees_detail->id;
                                    $newInvoice->fees_name = $fees_detail->fees_name;
                                    $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                    $newInvoice->type = "student";
                                    $newInvoice->type_id = $singleStud->id;
                                    //$newInvoice->student_id     =   $singleStud->id;
                                    $newInvoice->invoice_date = $fees_detail->invoice_date;
                                    $newInvoice->due_date = $fees_detail->due_date;
                                    $newInvoice->discount_label = $fees_detail->discount_label;
                                    $newInvoice->discount_qty = $fees_detail->discount_qty;
                                    $newInvoice->discount_type = $fees_detail->discount_type;
                                    $newInvoice->save();
                                    //$newInvoice->invoice_id = str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
                                    //$newInvoice->update();

                                    $invoiceGeneratedCount++;

                                    // invoice item
                                    if (count($fees_item) > 0) {
                                        foreach ($fees_item as $keySItem => $single_item) {
                                            $newItem = new FinanceInvoiceItem;
                                            $newItem->invoice_id = $newInvoice->id;
                                            $newItem->item_name = $single_item->item_name;
                                            $newItem->item_description = $single_item->item_description;
                                            $newItem->rate = $single_item->rate;
                                            $newItem->qty = $single_item->qty;
                                            $newItem->original_tot = $single_item->qty * $single_item->rate;
                                            $newItem->tot_amt = $newItem->original_tot - $newItem->tot_dis;
                                            $newItem->fees_item_id = $single_item->id;
                                            $newItem->save();
                                        }
                                    }

                                    if (count($fees_tax) > 0) {
                                        //invoice tax
                                        foreach ($request->taxName as $key => $single_tax) {
                                            $newTax = new FinanceInvoiceItemTax;
                                            $newTax->invoice_id = $newInvoice->id;
                                            $newTax->tax_name = $single_tax->tax_name;
                                            $newTax->tax_rate = $single_tax->tax_rate;
                                            $newTax->save();
                                        }
                                    }
                                    $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                    /*$update_inv  =   FinanceInvoice::findOrFail($newInvoice->id);
                                    $update_inv->tot_amount =   $inv_tot;
                                    $update_inv->update();*/
                                    /*// invoice item
                                    foreach ($request->itemName as $key => $single_item) {
                                        $newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id        =   $newInvoice->id;
                                        $newItem->item_name         =   $request->itemName[$key];
                                        $newItem->item_description  =   $request->itemDescription[$key];
                                        $newItem->rate              =   $request->itemRate[$key];
                                        $newItem->qty               =   $request->itemQty[$key];
                                        $newItem->save();
                                    }

                                    if ($request->enableTax == 1) {
                                        //invoice tax
                                        foreach ($request->taxName as $key => $single_tax) {
                                            $newTax = new FinanceInvoiceItemTax;
                                            $newTax->invoice_id     =   $newInvoice->id;
                                            $newTax->tax_name       =   $single_tax->tax_name;
                                            $newTax->tax_rate       =   $single_tax->tax_rate;
                                            $newTax->save();
                                        }
                                    }*/

                                } else {
                                    // invoice already generated
                                }
                            }
                        }
                    }
                }
                elseif ($payer_type=="subject"){
                    //$singlePayer

//                    $subDetail  =   Subject::findOrFail($singlePayer);
//                    if ($subDetail->subject_type=="Core"){
//                        //core
//
////                        $section_students = AdmittedStudent::where('section_id','=',$subDetail->sectionid)->get();
//                        $section_students   =   DB::table('admitted_students as adStd')
//                            ->join('academic_student_sessions as ass','adStd.id','=','ass.student_id')
//                            ->where([
//                                'ass.session_id'    =>  $this->currentSessionId,
//                                'ass.section_id'    =>  $subDetail->sectionid,
//                                'ass.deleted_at'    =>  null,
//                                'adStd,deleted_at'  =>  null
//                            ])
//                            ->select('adStd.id')
//                            ->get();
//                        foreach ($section_students as $keyStud=>$singleStud){
//                            //check if invoice is generated
//                            if (!FinanceInvoice::where([
//                                'fees_id'=>$fees_id,
//                                'type'      =>  "student",
//                                'type_id'   =>  $singleStud->id,
//                            ])->exists()){
//                                // new invoice
//                                $newInvoice=    new FinanceInvoice;
//                                $newInvoice->fees_id        =   $fees_id;
//                                $newInvoice->invoice_id     =   MyHelper::invoiceIdForAll();
//                                //$newInvoice->student_id     =   $singleStud->id;
//                                $newInvoice->type           =   "student";
//                                $newInvoice->type_id        =   $singlePayer;
//                                $newInvoice->invoice_date   =   $fees_detail->invoice_date;
//                                $newInvoice->due_date       =   $fees_detail->due_date;
//                                $newInvoice->discount_label =   $fees_detail->discount_label;
//                                $newInvoice->discount_qty   =   $fees_detail->discount_qty;
//                                $newInvoice->discount_type  =   $fees_detail->discount_type;
//                                $newInvoice->save();
//                                //$newInvoice->invoice_id     =   dechex($newInvoice->id);
//                                /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
//                                $newInvoice->update();*/
//
//                                $invoiceGeneratedCount++;
//
//                                // invoice item
//                                if (count($fees_item)>0) {
//                                    foreach ($fees_item as $keySItem => $single_item) {
//                                        $newItem = new FinanceInvoiceItem;
//                                        $newItem->invoice_id = $newInvoice->id;
//                                        $newItem->item_name = $single_item->item_name;
//                                        $newItem->item_description = $single_item->item_description;
//                                        $newItem->rate = $single_item->rate;
//                                        $newItem->qty = $single_item->qty;
//                                        $newItem->save();
//                                    }
//                                }
//
//                                if (count($fees_tax)>0) {
//                                    //invoice tax
//                                    foreach ($request->taxName as $key => $single_tax) {
//                                        $newTax = new FinanceInvoiceItemTax;
//                                        $newTax->invoice_id     =   $newInvoice->id;
//                                        $newTax->tax_name       =   $single_tax->tax_name;
//                                        $newTax->tax_rate       =   $single_tax->tax_rate;
//                                        $newTax->save();
//                                    }
//                                }
//                                /*// invoice item
//                                foreach ($fees_item as $key=>$single_item){
//                                    $newItem = new FinanceInvoiceItem;
//                                    $newItem->invoice_id        =   $newInvoice->id;
//                                    $newItem->item_name         =   $single_item->item_name;
//                                    $newItem->item_description  =   $single_item->item_description;
//                                    $newItem->rate              =   $single_item->rate;
//                                    $newItem->qty               =   $single_item->qty;
//                                    $newItem->save();
//                                }
//
//                                //invoice tax
//                                foreach ($fees_tax as $key=>$single_tax){
//                                    $newTax     =   new FinanceInvoiceItemTax;
//                                    $newTax->invoice_id =   $newInvoice->id;
//                                    $newTax->tax_name   =   $single_tax->tax_name;
//                                    $newTax->tax_rate   =   $single_tax->tax_rate;
//                                    $newTax->save();
//                                }*/
//
//                            }
//                            else{
//                                // invoice already generated
//                            }
//                        }
//
//                    }
//                    else if ($subDetail->subject_type=="Elective"){
//                        //elective
//                        $electiveSubStudents    =   ElectiveSubjectsAllocation::where([
//                            ['subject_id',$singlePayer],
//                            ['acc_session_id',$this->currentSessionId],
//                        ])->get();
//
//                        foreach ($electiveSubStudents as $keyStud=>$singleStud){
//                            //check if invoice is generated
//                            if (!FinanceInvoice::where([
//                                'fees_id'      =>   $fees_id,
//                                'type'      =>  "student",
//                                'type_id'   =>  $singleStud->id,
//                            ])->exists()){
//                                // new invoice
//                                $newInvoice=    new FinanceInvoice;
//                                $newInvoice->fees_id        =   $fees_id;
//                                $newInvoice->invoice_id     =   MyHelper::invoiceIdForAll();
//                                //$newInvoice->student_id     =   $singleStud->student_id;
//                                $newInvoice->type           =   "student";
//                                $newInvoice->type_id        =   $singlePayer;
//                                $newInvoice->invoice_date   =   $fees_detail->invoice_date;
//                                $newInvoice->due_date       =   $fees_detail->due_date;
//                                $newInvoice->discount_label =   $fees_detail->discount_label;
//                                $newInvoice->discount_qty   =   $fees_detail->discount_qty;
//                                $newInvoice->discount_type  =   $fees_detail->discount_type;
//                                $newInvoice->save();
//                                //$newInvoice->invoice_id     =   dechex($newInvoice->id);
//                                /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
//                                $newInvoice->update();*/
//
//                                $invoiceGeneratedCount++;
//
//                                // invoice item
//                                if (count($fees_item)>0) {
//                                    foreach ($fees_item as $keySItem => $single_item) {
//                                        $newItem = new FinanceInvoiceItem;
//                                        $newItem->invoice_id = $newInvoice->id;
//                                        $newItem->item_name = $single_item->item_name;
//                                        $newItem->item_description = $single_item->item_description;
//                                        $newItem->rate = $single_item->rate;
//                                        $newItem->qty = $single_item->qty;
//                                        $newItem->save();
//                                    }
//                                }
//
//                                if (count($fees_tax)>0) {
//                                    //invoice tax
//                                    foreach ($request->taxName as $key => $single_tax) {
//                                        $newTax = new FinanceInvoiceItemTax;
//                                        $newTax->invoice_id     =   $newInvoice->id;
//                                        $newTax->tax_name       =   $single_tax->tax_name;
//                                        $newTax->tax_rate       =   $single_tax->tax_rate;
//                                        $newTax->save();
//                                    }
//                                }
//                                /*// invoice item
//                                foreach ($fees_item as $key=>$single_item){
//                                    $newItem = new FinanceInvoiceItem;
//                                    $newItem->invoice_id        =   $newInvoice->id;
//                                    $newItem->item_name         =   $single_item->item_name;
//                                    $newItem->item_description  =   $single_item->item_description;
//                                    $newItem->rate              =   $single_item->rate;
//                                    $newItem->qty               =   $single_item->qty;
//                                    $newItem->save();
//                                }
//
//                                //invoice tax
//                                foreach ($fees_tax as $key=>$single_tax){
//                                    $newTax     =   new FinanceInvoiceItemTax;
//                                    $newTax->invoice_id =   $newInvoice->id;
//                                    $newTax->tax_name   =   $single_tax->tax_name;
//                                    $newTax->tax_rate   =   $single_tax->tax_rate;
//                                    $newTax->save();
//                                }*/
//
//                            }
//                            else{
//                                // invoice already generated
//                            }
//                        }
//
//                    }


                }
                elseif ($payer_type=="student"){
                    //check if invoice is generated
                    if (!FinanceInvoice::where([
                        'fees_id'       =>  $fees_id,
                        'type'      =>  "student",
                        'type_id'   =>  $singlePayer,
                    ])->exists()){
                        // new invoice
                        $newInvoice=    new FinanceInvoice;
                        $newInvoice->fees_id        =   $fees_id;
                        $newInvoice->invoice_id     =   MyHelper::invoiceIdForAll();
                        //$newInvoice->student_id     =   $singlePayer;
                        $newInvoice->type           =   "student";
                        $newInvoice->type_id        =   $singlePayer;
                        $newInvoice->invoice_date   =   $fees_detail->invoice_date;
                        $newInvoice->due_date       =   $fees_detail->due_date;
                        $newInvoice->discount_label =   $fees_detail->discount_label;
                        $newInvoice->discount_qty   =   $fees_detail->discount_qty;
                        $newInvoice->discount_type  =   $fees_detail->discount_type;
                        $newInvoice->save();
                        //$newInvoice->invoice_id     =   dechex($newInvoice->id);
                        /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
                        $newInvoice->update();*/

                        $invoiceGeneratedCount++;

                        // invoice item
                        if (count($fees_item)>0) {
                            foreach ($fees_item as $keySItem => $single_item) {
                                $newItem = new FinanceInvoiceItem;
                                $newItem->invoice_id = $newInvoice->id;
                                $newItem->item_name = $single_item->item_name;
                                $newItem->item_description = $single_item->item_description;
                                $newItem->rate = $single_item->rate;
                                $newItem->qty = $single_item->qty;
                                $newItem->save();
                            }
                        }

                        if (count($fees_tax)>0) {
                            //invoice tax
                            foreach ($request->taxName as $key => $single_tax) {
                                $newTax = new FinanceInvoiceItemTax;
                                $newTax->invoice_id     =   $newInvoice->id;
                                $newTax->tax_name       =   $single_tax->tax_name;
                                $newTax->tax_rate       =   $single_tax->tax_rate;
                                $newTax->save();
                            }
                        }

                        /*// invoice item
                        foreach ($request->itemName as $key1=>$single_item){
                            $newItem = new FinanceInvoiceItem;
                            $newItem->invoice_id        =   $newInvoice->id;
                            $newItem->item_name         =   $single_item->item_name;
                            $newItem->item_description  =   $single_item->item_description;
                            $newItem->rate              =   $single_item->rate;
                            $newItem->qty               =   $single_item->qty;
                            $newItem->save();
                        }

                        //invoice tax
                        foreach ($fees_tax as $key1=>$single_tax){
                            $newTax     =   new FinanceInvoiceItemTax;
                            $newTax->invoice_id =   $newInvoice->id;
                            $newTax->tax_name   =   $single_tax->tax_name;
                            $newTax->tax_rate   =   $single_tax->tax_rate;
                            $newTax->save();
                        }*/

                    }
                    else{
                        // invoice already generated
                    }

                }
                else{

                }
                //dd('zz');

            }
            DB::commit();
            return redirect()->back()->with('success','Invoice Generated : '.$invoiceGeneratedCount);
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    public function getFeesDetail(Request $request){
        $feesId             =   Hashids::decode($request->feesId)[0];
      //  dd($feesId);
        $feesDetail         =   FinanceFee::findOrFail($feesId);
        $feesType           =   FinanceFeesType::all();
        $allFinanceAccount  =   FinanceAccount::all();

        // subject
        $feesPayersSubject =   DB::table('finance_fee_payers as ffp')
//                        ->join('subjects as sub','sub.id','=','ffp.payer_id')
                        ->where([
                            'ffp.fees_id'     =>  $feesId,
                            'ffp.payer_type'  =>  'subject',
                            'ffp.deleted_at'    =>  null,
//                            'sub.deleted_at'    =>  null,
                        ])
                        ->select('ffp.id as ffp_id','ffp.payer_type','ffp.payer_id as name')
                        ->get();
       // dd($feesPayersSubject);
        foreach ($feesPayersSubject as $subPay=>$sub){
            $sub    =   DB::table('academic_link_subject_classes as alsc')
                            ->join('subjects as sub','sub.id','=','alsc.subject_id')
                            ->where([
                                'alsc.acc_session_id'   =>  $this->currentSessionId,
                                'alsc.id'   =>  $sub->name,
                                'alsc.deleted_at'   =>  null,
                                'sub.deleted_at'   =>  null,
                            ])->select(['alsc.id','sub.code','alsc.class_id'])->first();
           // dd($feesPayersSubject,$sub);
            if ($sub){
                $class  =   Clas::findOrfail($sub->class_id)->code;
//                dd($class);
//                $sub->code;
                $class;
                $feesPayersSubject[$subPay]->name   =   $sub->code.' ['.$class.']';
            }
            else{
                unset($feesPayersSubject[$subPay]);
            }
        }
        // class
        $feesPayersSection =   DB::table('finance_fee_payers as ffp')
                        ->join('classes as cls','cls.id','=','ffp.payer_id')
                        ->where([
                            'ffp.fees_id'     =>  $feesId,
                            'ffp.payer_type'  =>  'class',
                            'ffp.deleted_at'    =>  null,
                            'cls.deleted_at'    =>  null,
                        ])
                        ->select('ffp.id as ffp_id','ffp.payer_type','cls.name')
                        ->get();
        //student
        $feesPayersStudents =   DB::table('finance_fee_payers as ffp')
                                ->join('admitted_students as stu','stu.id','=','ffp.payer_id')
                                ->where([
                                    'ffp.fees_id'     =>  $feesId,
                                    'ffp.payer_type'  =>  'student',
                                    'ffp.deleted_at'    =>  null,
                                    'stu.deleted_at'    =>  null,
                                ])
                                ->select('ffp.id as ffp_id','ffp.payer_type','stu.id')
                                ->get();
        foreach ($feesPayersStudents as $key=>$std){
            $feesPayersStudents[$key]->name =   MyHelper::getUserDetail('student',$std->id);
        }

        $feesPayers=$feesPayersStudents->merge($feesPayersSubject->merge($feesPayersSection));

        $feesItem   =   FinanceFeeItem::where('fees_id','=',$feesId)->get();
        $feesTax    =   FinanceFeeTax::where('fees_id','=',$feesId)->get();

        foreach ($feesItem as $key=>$item){
            $itemDis    =   DB::table('finance_fees_discounts as ffd')
                            ->join('finance_fees_items_discounts as ffid','ffd.id','=','ffid.discount_id')
                            ->where([
                                'ffd.status'    =>  "active",
                                'ffid.status'    =>  "active",
                                'ffd.deleted_at'    =>  null,
                                'ffid.deleted_at'    =>  null,
                                'ffid.item_id'    =>  $item->id,
                            ])
                            ->get(['ffd.id','ffd.name','ffd.percentage','short_code','type']);
            $feesItem[$key]->dis  =   $itemDis;
        }
//        dd($feesItem);
        return response()->json([
            'feesDetail'  =>  $feesDetail,
            'feesType'    =>  $feesType,
            'allFinanceAccount' =>  $allFinanceAccount,
            'feesPayers'    =>  $feesPayers,
            'feesItem'      =>  $feesItem,
            'feesTax'   =>  $feesTax,
        ]);

    }

    public function updateFeesType(Request $request){
        //dd($request->all());
        $feesTypeId =   Hashids::decode($request->feesTypeId)[0];
        $request->validate([
            'fees_type'   => 'required|max:500|unique:finance_fees_types,fees_type,'.$feesTypeId
        ]);

        if ($this->model->update($request->only($this->model->getModel()->fillable), $feesTypeId)){
            return redirect()->back()->with('success','Fees Type Update Successful');
        }
        else{
            return redirect()->back()->with('error','Fees Type Update Unsuccessful');
        }
    }

    public function deleteFeesType(Request $request){
        //dd($request->all());
        $feesTypeId =   Hashids::decode($request->feesTypeId)[0];
        //check if fees exist
        if (FinanceFee::where('fees_type','=',$feesTypeId)->exists()){
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Cant delete Fees Type when one or more fees is assigned.'
            ]);
        }
        else{
            if ($this->model->delete($feesTypeId)){
                return response()->json([
                    'status'    =>  'success'
                ]);
            }
            else{
                return response()->json([
                    'status'    =>  'fail',
                    'message'   =>  'Error in deleting Account'
                ]);
            }
        }
    }

    public function saveFeesType(Request $request){
        //dd($request->all());
        $request->validate([
            'fees_type'   => 'required|max:500|unique:finance_fees_types,fees_type',
        ]);
        //dd($request->request->set(''));

        if ($this->model->create($request->only($this->model->getModel()->fillable))){
            return redirect()->back()->with('success','Fees Type Save Successful');
        }
        else{
            return redirect()->back()->with('error','Fees Type Save Unsuccessful');
        }
    }

    public function getFeesType(Request $request){
        $allFeesType    =   $this->model->all();
        return view('finance.fees_type',[
            'allFeesType'   =>   $allFeesType,
        ]);
    }

    public function getPayers(Request $request){
        $payerTypeId    =   $request->payerTypeId;
        if ($payerTypeId==1){
            /*$allClassSections = DB::table('classes as c')
                        ->join('sections as s','c.id','=','s.classid')
                        ->join('session_classes as sc','s.classid','=','sc.class_id')
                        ->where([
                            ['c.status','=','active'],
                            ['c.deleted_at','=',null],
                            ['sc.acc_session_id','=',$this->currentSessionId],
                        ])
                        ->select('s.name as section_name','c.name as class_name','s.id as id',DB::raw('CONCAT(s.name, " (", c.name,")") as name'))
                        ->orderBy('s.name','ASC')
                        ->get();*/
            $allClassSections   =   DB::table('classes as c')
                                    ->join('session_classes as sc','sc.class_id','=','c.id')
                                    ->where([
                                        ['c.status','=','active'],
                                        ['c.deleted_at','=',null],
                                        ['sc.deleted_at','=',null],
                                        ['sc.acc_session_id','=',$this->currentSessionId],
                                    ])
                                    ->select('c.name as class_name','c.id as id')
                                    ->orderBy(  'c.name','ASC')
                                    ->get();
            //dd($allClassSections);
            return response()->json([
                'payerType'  =>  1,
                'allPayers'  =>  $allClassSections
            ]);
        }
        else if ($payerTypeId==2){
            /*$allSubjects = DB::table('subjects as sub')
                            ->join('session_subjects as sessSub','sub.id','=','sessSub.subject_id')
                            ->where([
                                ['sub.subject_type','=','Elective'],
                                ['sub.status','=','active'],
                                ['sub.deleted_at','=',null],
                                ['sessSub.deleted_at','=',null],
                                ['sessSub.acc_session_id','=',$this->currentSessionId],
                            ])
                            ->select('sub.name','sub.id')
                            ->orderBy('sub.name','ASC')
                            ->get();*/
            $allSubjects    =   MyHelper::academic('subjects',$this->currentSessionId,null,null,null,null,null,"Elective");
//            dd($allSubjects);
            $allSubject_mil    =   MyHelper::academic('subjects',$this->currentSessionId,null,null,null,null,null,"MIL");
//            dd($allSubject_mil);
            $allSubjects    =   $allSubjects->merge($allSubject_mil);

            foreach ($allSubjects as $key=>$sub){
                $allSubjects[$key]->id  =   $sub->link_id;
                $allSubjects[$key]->name  =   $sub->name.' ['.$sub->code.']';
            }
//            dd($allSubjects);
            return response()->json([
                'payerType'  =>  2,
                'allPayers'  =>  $allSubjects,
            ]);
        }
        else if ($payerTypeId==3){
            $studentDetail  =   MyHelper::allUsers("students",$this->currentSessionId,null,null)['details'];

            /*$applications = DB::table('admitted_students as as')
                ->join('sections', 'sections.id', 'as.section_id')
                ->join('classes', 'classes.id', 'sections.classid')
                ->select('as.source','as.id', 'as.created_at', 'sections.name', 'as.roll_no', 'classes.name as cName')
                ->get();*/
            //dd(MyHelper::allUsers("students",$this->currentSessionId,null,null)['details']);

            /*$studentGroupTypeID=GroupType::where('group_type','student')->first();

            $studentFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();

            $studentFirstName=DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','si.student_id')
                ->where('dynamic_field_id',$studentFirstNameDFid->id)
                ->select('si.student_id','si.value as sFN')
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
                ->select('si.student_id','si.value as sLN')
                ->get();
            //dd($studentFirstName);
            $studentDetail  =   [];
            foreach ($studentFirstName as $keyF=>$sinFName){
                foreach ($studentLastName as $keyL=>$sinLName){
                    if ($sinFName->student_id==$sinLName->student_id){
                        $studentDetail[]   =   ['sId'=>$sinFName->student_id,'sFN'=>$sinFName->sFN,'sLN'=>$sinLName->sLN,
                            'id'=>$sinFName->student_id,'name'=>$sinFName->sFN." ".$sinLName->sLN];
                    }
                }
            }*/
            //dd($studentDetail);

            return response()->json([
                'payerType'  =>  3,
                //'allPayers'  => MyHelper::allUsers("students",$this->currentSessionId,null,null)['details'],
                'allPayers'  => $studentDetail,
            ]);
        }
        else{

        }
    }

    public function saveFees(Request $request){
//        dd($request->all());
        $request->validate([
            'fees_name'         =>  'required|max:50',
            'invoice_date'      =>  'required|date_format:Y-m-d',
            'fees_type'         =>  'required',
            'due_date'          =>  'required|date_format:Y-m-d',
            'fees_description'  =>  'max:200',

            'enableDiscount'    =>  'required',
            'fees_payer'        =>  'required',
            'partial_payment'   =>  'required',
            /*'linkFinance'       =>  'required',*/

        ]);
        if ($request->enableDiscount==1){
            $request->validate([
                'discount_name' =>  'required',
                'discount_qty'  =>  'required',
                'discountType'  =>  'required',
            ]);
        }
        /*if ($request->linkFinance==1){
            $request->validate([
                'account_id' => 'required',
            ]);

        }*/
        $invoiceGeneratedCount=0;

        DB::beginTransaction();
        try {
            $fees_type  =   FinanceFeesType::findOrFail($request->fees_type);
//            dd($request->all());
            $maxFees        =   $request->maxFees;
            $invoice_date   =   Carbon::parse($request->invoice_date);
            $due_date       =   Carbon::parse($request->due_date);
            if ($maxFees>0) {
//                dd($request->enableDiscount);
//                dd($maxFees);
                if ($maxFees>12){
                    return \redirect()->back()->with('error','No of Fees cant be greater than 12');
                }
                if ($request->maxFeesInterval>12){
                    return \redirect()->back()->with('error','Interval of Month cant be greater than 12');
                }
                for ($i=0;$i<$maxFees;$i++) {
                    $fees_name  =   str_replace("[month]",$invoice_date->format('F'),$request->fees_name);
                    $fees_name_last  =   str_replace("[year]",$invoice_date->format('Y'),$fees_name);
                    //abinash save the fees
                    $abiFees = new FinanceFee;
                    $abiFees->acc_session_id = $this->currentSessionId;
                    $abiFees->fees_name = $fees_name_last;
                    $abiFees->fees_type = $request->fees_type;
                    $abiFees->account_id = $request->finance_account;
                    $abiFees->invoice_date = $invoice_date;
                    $abiFees->due_date = $due_date;
                    $abiFees->description = $request->fees_description;
                    if ($request->enableDiscount == 1) {
                        $abiFees->discount_label = $request->discount_name;
                        $abiFees->discount_qty = $request->discount_qty;
                        $abiFees->discount_type = $request->discountType;
                    }
                    $abiFees->partial_payment = $request->partial_payment;
                    $fees_type = FinanceFeesType::findOrFail($request->fees_type);
                    if ($fees_type->type_name == "admission_fees") {
                        $abiFees->admission_type = $request->admission_type;
                    }
                    /*if ($request->linkFinance == 1) {
                        $abiFees->account_id = $request->account_id;
                    }*/
                    $abiFees->save();
                    $request->validate([
                        'itemName.*' => 'required|max:50',
                        'itemDescription.*' => 'max:500',
                        'itemRate.*' => 'required|numeric',
                        'itemQty.*' => 'required|numeric',
                    ]);

                    //abinash save fees item
                    foreach ($request->itemName as $key => $singleItem) {
                        $abiItem = new FinanceFeeItem;
                        $abiItem->fees_id = $abiFees->id;
                        $abiItem->item_name = $request->itemName[$key];
                        $abiItem->item_description = $request->itemDescription[$key];
                        $abiItem->rate = $request->itemRate[$key];
                        $abiItem->qty = $request->itemQty[$key];
                        if ($request->enableDiscount == 1) {
                            $abiItem->discount = $request->itemCusDis[$key];
                            $abiItem->dis_type = $request->discountType;
                        }
                        $abiItem->save();
                        if ($request->$key){
                            $discounts  =   $request->$key;
                            foreach ($discounts as $dis){
//                            dd($dis);
                                if (!FinanceFeesItemsDiscount::where([
                                    'item_id'       => $abiItem->id,
                                    'discount_id'   => $dis
                                ])->exists()) {
                                    FinanceFeesItemsDiscount::firstOrCreate([
                                        'item_id' => $abiItem->id,
                                        'discount_id' => $dis
                                    ]);
                                }
                            }
                        }
                    }
                    //avi save the tax
                    if ($request->enableTax == 1) {
                        $request->validate([
                            'taxName.*' => 'required|max:50',
                            'taxRate.*' => 'required|numeric'
                        ]);
                        foreach ($request->taxName as $key => $singleTax) {
                            //abi save tax
                            $aviTax = new FinanceFeeTax;
                            $aviTax->fees_id = $abiFees->id;
                            $aviTax->tax_name = $request->taxName[$key];
                            $aviTax->tax_rate = $request->taxRate[$key];
                            $aviTax->save();
                        }
                    }
                    //avi save the payer
                    if ($request->fees_payer<>"blank"&&$fees_type->fees_type<>"Transport"&&$fees_type->fees_type<>"Hostel") {
                        foreach ($request->payers as $key => $singlePayer) {
                            //abi save payer
                            if (!FinanceFeePayer::where([
                                'fees_id' => $abiFees->id,
                                'payer_type' => $request->fees_payer,
                                'payer_id' => $singlePayer
                            ])->exists()) {
                                $abiPayer = new FinanceFeePayer;
                                $abiPayer->fees_id = $abiFees->id;
                                $abiPayer->payer_type = $request->fees_payer;
                                $abiPayer->payer_id = $singlePayer;
                                $abiPayer->save();
                            }
                            if ($request->fees_payer == "class") {
                                $allClassSections = MyHelper::academic('sections', $this->currentSessionId, $singlePayer);
                                foreach ($allClassSections as $sec) {
                                    //$section_students = AdmittedStudent::where('section_id', '=', $sec->id)->get();
                                    $section_students = DB::table('admitted_students as adStd')
                                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                        ->where([
                                            'ass.session_id' => $this->currentSessionId,
                                            'ass.section_id' => $sec->id,
                                            'ass.deleted_at' => null,
                                            'adStd.deleted_at' => null
                                        ])
                                        ->select('adStd.id')
                                        ->get();
                                    foreach ($section_students as $keyStud => $singleStud) {
                                        //check if invoice is generated
                                        if (Login::where([
                                            'user_type' => "student",
                                            'user_id' => $singleStud->id,
                                            'status' => "active"
                                        ])->first()) {
                                            if (!FinanceInvoice::where([
                                                'fees_id' => $abiFees->id,
                                                'type' => "student",
                                                'type_id' => $singleStud->id,
                                            ])->exists()) {
                                                // new invoice
                                                $newInvoice = new FinanceInvoice;
                                                $newInvoice->fees_id = $abiFees->id;
                                                $newInvoice->fees_name = $abiFees->fees_name;
                                                $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                                $newInvoice->type = "student";
                                                $newInvoice->type_id = $singleStud->id;
                                                //$newInvoice->student_id     =   $singleStud->id;
                                                $newInvoice->invoice_date = $abiFees->invoice_date;
                                                $newInvoice->due_date = $abiFees->due_date;
                                                $newInvoice->discount_label = $abiFees->discount_label;
                                                $newInvoice->discount_qty = $abiFees->discount_qty;
                                                $newInvoice->discount_type = $abiFees->discount_type;
                                                $newInvoice->save();
                                                //$newInvoice->invoice_id = str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
                                                //$newInvoice->update();
                                                $invoiceGeneratedCount++;

                                                // invoice item
                                                $getAllFeesItems = FinanceFeeItem::where([
                                                    'fees_id' => $abiFees->id
                                                ])->get();

                                                foreach ($getAllFeesItems as $key => $single_item) {
                                                    $newItem = new FinanceInvoiceItem;
                                                    $newItem->invoice_id = $newInvoice->id;
                                                    $newItem->item_name = $single_item->item_name;
                                                    $newItem->item_description = $single_item->item_description;
                                                    $newItem->rate = $single_item->rate;
                                                    $newItem->qty = $single_item->qty;
                                                    $newItem->original_tot = $single_item->qty * $single_item->rate;
                                                    $newItem->fees_item_id = $single_item->id;
                                                    /* if ($request->enableDiscount == 1) {
                                                         $newItem->discount = $request->itemCusDis[$key];
                                                         $newItem->dis_type = $request->discountType;
                                                     }*/
                                                    $newItem->save();
                                                }
                                                /*foreach ($request->itemName as $key => $single_item) {
                                                    $newItem = new FinanceInvoiceItem;
                                                    $newItem->invoice_id = $newInvoice->id;
                                                    $newItem->item_name = $request->itemName[$key];
                                                    $newItem->item_description = $request->itemDescription[$key];
                                                    $newItem->rate = $request->itemRate[$key];
                                                    $newItem->qty = $request->itemQty[$key];
                                                    if ($request->enableDiscount == 1) {
                                                        $newItem->discount = $request->itemCusDis[$key];
                                                        $newItem->dis_type = $request->discountType;
                                                    }
                                                    $newItem->save();
                                                }*/

                                                if ($request->enableTax == 1) {
                                                    //invoice tax
                                                    foreach ($request->taxName as $key => $single_tax) {
                                                        $newTax = new FinanceInvoiceItemTax;
                                                        $newTax->invoice_id = $newInvoice->id;
                                                        $newTax->tax_name = $request->taxName[$key];;
                                                        $newTax->tax_rate = $request->taxRate[$key];
                                                        $newTax->save();
                                                    }
                                                }
//                                            dd('xx');
                                                MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
//                                            dd('yy');

                                            } else {
                                                // invoice already generated
                                            }
                                        }
                                    }
                                }
                            } elseif ($request->fees_payer == "subject") {
                                //                            dd($request->all());
                                $sublink    =   AcademicLinkSubjectClass::findOrFail($singlePayer);
                                $allsections    =   Section::where([
                                    'classid'   =>  $sublink->class_id
                                ])->pluck('id');
//                            dd($allsections);
                                $electiveStudents   =   ElectiveSubjectsAllocation::where([
                                    'acc_session_id'    =>  $sublink->acc_session_id,
                                    'subject_id'        =>  $sublink->subject_id
                                ])
                                    ->whereIn('section_id',$allsections)
                                    ->get();
//                            dd($electiveStudents);
                                foreach ($electiveStudents as $student) {
                                    if (!FinanceInvoice::where([
                                        'fees_id' => $abiFees->id,
                                        'type' => "student",
                                        'type_id' => $student->student_id,
                                    ])->exists()) {
                                        // new invoice
                                        $newInvoice = new FinanceInvoice;
                                        $newInvoice->fees_id = $abiFees->id;
                                        $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                        $newInvoice->fees_name = $abiFees->fees_name;
                                        $newInvoice->description = $abiFees->description;
                                        $newInvoice->type = "student";
                                        $newInvoice->type_id = $student->student_id;
                                        $newInvoice->invoice_date = $abiFees->invoice_date;
                                        $newInvoice->due_date = $abiFees->due_date;
                                        $newInvoice->discount_label = $abiFees->discount_label;
                                        $newInvoice->discount_qty = $abiFees->discount_qty;
                                        $newInvoice->discount_type = $abiFees->discount_type;
                                        $newInvoice->save();
                                        $invoiceGeneratedCount++;

                                        // invoice item
                                        $getAllFeesItems = FinanceFeeItem::where([
                                            'fees_id' => $abiFees->id
                                        ])->get();

                                        foreach ($getAllFeesItems as $key => $single_item) {
                                            $newItem = new FinanceInvoiceItem;
                                            $newItem->invoice_id = $newInvoice->id;
                                            $newItem->item_name = $single_item->item_name;
                                            $newItem->item_description = $single_item->item_description;
                                            $newItem->rate = $single_item->rate;
                                            $newItem->qty = $single_item->qty;
                                            $newItem->original_tot = $single_item->qty * $single_item->rate;
                                            $newItem->fees_item_id = $single_item->id;
                                            /* if ($request->enableDiscount == 1) {
                                                 $newItem->discount = $request->itemCusDis[$key];
                                                 $newItem->dis_type = $request->discountType;
                                             }*/
                                            $newItem->save();
                                        }

                                        if ($request->enableTax == 1) {
                                            //invoice tax
                                            foreach ($request->taxName as $key => $single_tax) {
                                                $newTax = new FinanceInvoiceItemTax;
                                                $newTax->invoice_id = $newInvoice->id;
                                                $newTax->tax_name = $request->taxName[$key];;
                                                $newTax->tax_rate = $request->taxRate[$key];
                                                $newTax->save();
                                            }
                                        }
                                        MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                    }
                                }
//                    //$singlePayer
//                    $subDetail  =   Subject::findOrFail($singlePayer);
//                    if ($subDetail->subject_type=="Core"){
//                        //core
//                        $section_students = AdmittedStudent::where('section_id','=',$subDetail->sectionid)->get();
//                        foreach ($section_students as $keyStud=>$singleStud){
//                            //check if invoice is generated
//                            if (!FinanceInvoice::where([
//                                'fees_id'     =>  $abiFees->id,
//                                'type'      =>  "student",
//                                'type_id'   =>  $singleStud->id,
//                            ])->exists()){
//                                // new invoice
//                                $newInvoice=    new FinanceInvoice;
//                                $newInvoice->fees_id        =   $abiFees->id;
//                                $newInvoice->invoice_id     =   MyHelper::invoiceIdForAll();
//                                $newInvoice->type           =   "student";
//                                $newInvoice->type_id        =   $singleStud->id;
//                                //$newInvoice->student_id     =   $singleStud->id;
//                                $newInvoice->invoice_date   =   $abiFees->invoice_date;
//                                $newInvoice->due_date       =   $abiFees->due_date;
//                                $newInvoice->discount_label =   $abiFees->discount_label;
//                                $newInvoice->discount_qty   =   $abiFees->discount_qty;
//                                $newInvoice->discount_type  =   $abiFees->discount_type;
//                                $newInvoice->save();
//                                /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
//                                $newInvoice->update();*/
//
//                                $invoiceGeneratedCount++;
//
//                                // invoice item
//                                foreach ($request->itemName as $key=>$single_item){
//                                    $newItem = new FinanceInvoiceItem;
//                                    $newItem->invoice_id        =   $newInvoice->id;
//                                    $newItem->item_name         =   $request->itemName[$key];
//                                    $newItem->item_description  =   $request->itemDescription[$key];
//                                    $newItem->rate              =   $request->itemRate[$key];
//                                    $newItem->qty               =   $request->itemQty[$key];
//                                    $newItem->save();
//                                }
//                                if ($request->enableTax==1) {
//                                    //invoice tax
//                                    foreach ($request->taxName as $key => $single_tax) {
//                                        $newTax = new FinanceInvoiceItemTax;
//                                        $newTax->invoice_id = $newInvoice->id;
//                                        $newTax->tax_name       =   $request->taxName[$key];;
//                                        $newTax->tax_rate       =   $request->taxRate[$key];
//                                        $newTax->save();
//                                    }
//                                }
//                            }
//                            else{
//                                // invoice already generated
//                            }
//                        }
//                    }
//                    else if ($subDetail->subject_type=="Elective"){
//                        //elective
//                        $electiveSubStudents    =   ElectiveSubjectsAllocation::where([
//                                                        'subject_id'        =>  $singlePayer,
//                                                        'acc_session_id'    =>  $this->currentSessionId
//                                                    ])->get();
//                        foreach ($electiveSubStudents as $keyStud=>$singleStud){
//                            //check if invoice is generated
//                            if (!FinanceInvoice::where([
//                                'fees_id'      =>   $abiFees->id,
//                                'type'      =>  "student",
//                                'type_id'   =>  $singleStud->student_id,
//                            ])->exists()){
//                                // new invoice
//                                $newInvoice=    new FinanceInvoice;
//                                $newInvoice->fees_id        =   $abiFees->id;
//                                $newInvoice->invoice_id     =   MyHelper::invoiceIdForAll();
//                                $newInvoice->type           =   "student";
//                                $newInvoice->type_id        =   $singleStud->student_id;
//                                //$newInvoice->student_id     =   $singleStud->id;
//                                $newInvoice->invoice_date   =   $abiFees->invoice_date;
//                                $newInvoice->due_date       =   $abiFees->due_date;
//                                $newInvoice->discount_label =   $abiFees->discount_label;
//                                $newInvoice->discount_qty   =   $abiFees->discount_qty;
//                                $newInvoice->discount_type  =   $abiFees->discount_type;
//                                $newInvoice->save();
//                                //$newInvoice->invoice_id     =   dechex($newInvoice->id);
//                                /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
//                                $newInvoice->update();*/
//
//                                $invoiceGeneratedCount++;
//
//                                // invoice item
//                                foreach ($request->itemName as $key1=>$single_item){
//                                    $newItem = new FinanceInvoiceItem;
//                                    $newItem->invoice_id        =   $newInvoice->id;
//                                    $newItem->item_name         =   $request->itemName[$key1];
//                                    $newItem->item_description  =   $request->itemDescription[$key1];
//                                    $newItem->rate              =   $request->itemRate[$key1];
//                                    $newItem->qty               =   $request->itemQty[$key1];
//                                    $newItem->save();
//                                }
//                                if ($request->enableTax==1) {
//                                    //invoice tax
//                                    foreach ($request->taxName as $key => $single_tax) {
//                                        $newTax = new FinanceInvoiceItemTax;
//                                        $newTax->invoice_id = $newInvoice->id;
//                                        $newTax->tax_name       =   $request->taxName[$key];;
//                                        $newTax->tax_rate       =   $request->taxRate[$key];
//                                        $newTax->save();
//                                    }
//                                }
//
//                            }
//                            else{
//                                // invoice already generated
//                            }
//                        }
//                    }
                            } elseif ($request->fees_payer == "student") {
                                //check if invoice is generated
                                if (!FinanceInvoice::where([
                                    'fees_id' => $abiFees->id,
                                    'type' => "student",
                                    'type_id' => $singlePayer,
                                ])->exists()) {
                                    // new invoice
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id = $abiFees->id;
                                    $newInvoice->fees_name = $abiFees->fees_name;
                                    $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                    $newInvoice->type = "student";
                                    $newInvoice->type_id = $singlePayer;
                                    //$newInvoice->student_id     =   $singlePayer;
                                    $newInvoice->invoice_date = $abiFees->invoice_date;
                                    $newInvoice->due_date = $abiFees->due_date;
                                    $newInvoice->discount_label = $abiFees->discount_label;
                                    $newInvoice->discount_qty = $abiFees->discount_qty;
                                    $newInvoice->discount_type = $abiFees->discount_type;
                                    $newInvoice->save();
                                    //$newInvoice->invoice_id     =   dechex($newInvoice->id);
                                    /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
                                    $newInvoice->update();*/

                                    $invoiceGeneratedCount++;


                                    // invoice item
                                    foreach ($request->itemName as $key1 => $single_Item) {
                                        $newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id = $newInvoice->id;
                                        $newItem->item_name = $request->itemName[$key1];
                                        $newItem->item_description = $request->itemDescription[$key1];
                                        $newItem->rate = $request->itemRate[$key1];
                                        $newItem->qty = $request->itemQty[$key1];
                                        if ($request->enableDiscount == 1) {
                                            $newItem->discount = $request->itemCusDis[$key1];
                                            $newItem->dis_type = $request->discountType;
                                        }
                                        $newItem->save();
                                    }

                                    if ($request->enableTax == 1) {
                                        //invoice tax
                                        foreach ($request->taxName as $keyTax => $single_tax) {
                                            $newTax = new FinanceInvoiceItemTax;
                                            $newTax->invoice_id = $newInvoice->id;
                                            $newTax->tax_name = $request->taxName[$keyTax];
                                            $newTax->tax_rate = $request->taxRate[$keyTax];
                                            $newTax->save();
                                        }
                                    }
                                    MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                } else {
                                    // invoice already generated
                                }
                            } else {

                            }
                        }
                    }
//                    dd('zz');
                    $invoice_date->addMonth($request->maxFeesInterval);
                    $due_date->addMonthsNoOverflow($request->maxFeesInterval);
//                    $due_date->addMonthsNoOverflow($request->maxFeesInterval)->endOfMonth();
//                    dd($invoice_date,$due_date);
                }
            }
            else{
//                dd('bb');
//                dd($request->all());
                //abinash save the fees
                $abiFees = new FinanceFee;
                $abiFees->acc_session_id = $this->currentSessionId;
                $abiFees->fees_name = $request->fees_name;
                $abiFees->fees_type = $request->fees_type;
                $abiFees->account_id = $request->finance_account;
                $abiFees->invoice_date = $request->invoice_date;
                $abiFees->due_date = $request->due_date;
                $abiFees->description = $request->fees_description;
                if ($request->enableDiscount == 1) {
                    $abiFees->discount_label = $request->discount_name;
                    $abiFees->discount_qty = $request->discount_qty;
                    $abiFees->discount_type = $request->discountType;
                }
                $abiFees->partial_payment = $request->partial_payment;
                if ($request->fees_payer    ==  "blank") {
                    $abiFees->payer_type =     "blank";
                }
                $fees_type = FinanceFeesType::findOrFail($request->fees_type);
                if ($fees_type->type_name == "admission_fees") {
                    $abiFees->admission_type = $request->admission_type;
                }
                /*if ($request->linkFinance == 1) {
                    $abiFees->account_id = $request->account_id;
                }*/
                $abiFees->save();

                $request->validate([
                    'itemName.*' => 'required|max:50',
                    'itemDescription.*' => 'max:500',
                    'itemRate.*' => 'required|numeric',
                    'itemQty.*' => 'required|numeric',
                ]);

                //abinash save fees item
                foreach ($request->itemName as $key => $singleItem) {
                    $abiItem = new FinanceFeeItem;
                    $abiItem->fees_id = $abiFees->id;
                    $abiItem->item_name = $request->itemName[$key];
                    $abiItem->item_description = $request->itemDescription[$key];
                    $abiItem->rate = $request->itemRate[$key];
                    $abiItem->qty = $request->itemQty[$key];
                    /*if ($request->enableDiscount == 1) {
                        $abiItem->discount = $request->itemCusDis[$key];
                        $abiItem->dis_type = $request->discountType;
                    }*/
                    $abiItem->save();
//                    dd($key);
//                    dd($request->$key);
                    if ($request->$key){
                        $discounts  =   $request->$key;
                        foreach ($discounts as $dis){
//                            dd($dis);
                            if (!FinanceFeesItemsDiscount::where([
                                'item_id'       => $abiItem->id,
                                'discount_id'   => $dis
                            ])->exists()) {
                                FinanceFeesItemsDiscount::firstOrCreate([
                                    'item_id' => $abiItem->id,
                                    'discount_id' => $dis
                                ]);
                            }
                        }

                    }
                }

                //avi save the tax
                if ($request->enableTax == 1) {
                    $request->validate([
                        'taxName.*' => 'required|max:50',
                        'taxRate.*' => 'required|numeric'
                    ]);
                    foreach ($request->taxName as $key => $singleTax) {
                        //abi save tax
                        $aviTax = new FinanceFeeTax;
                        $aviTax->fees_id = $abiFees->id;
                        $aviTax->tax_name = $request->taxName[$key];
                        $aviTax->tax_rate = $request->taxRate[$key];
                        $aviTax->save();
                    }
                }

                if ($request->fees_payer<>"blank"&&$fees_type->fees_type<>"Transport"&&$fees_type->fees_type<>"Hostel") {
                    //avi save the payer
                    foreach ($request->payers as $key => $singlePayer) {
                        //abi save payer
                        if (!FinanceFeePayer::where([
                            'fees_id' => $abiFees->id,
                            'payer_type' => $request->fees_payer,
                            'payer_id' => $singlePayer
                        ])->exists()) {
                            $abiPayer = new FinanceFeePayer;
                            $abiPayer->fees_id = $abiFees->id;
                            $abiPayer->payer_type = $request->fees_payer;
                            $abiPayer->payer_id = $singlePayer;
                            $abiPayer->save();
                        }
                        if ($request->fees_payer == "class") {
                            $allClassSections = MyHelper::academic('sections', $this->currentSessionId, $singlePayer);
                            foreach ($allClassSections as $sec) {
                                //$section_students = AdmittedStudent::where('section_id', '=', $sec->id)->get();
                                if($abiFees->admission_type==null) {
                                    $section_students = DB::table('admitted_students as adStd')
                                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                        ->where([
                                            'ass.session_id' => $this->currentSessionId,
                                            'ass.section_id' => $sec->id,
                                            'ass.deleted_at' => null,
                                            'adStd.deleted_at' => null
                                        ])
                                        ->select('adStd.id')
                                        ->get();
                                }
                                elseif($abiFees->admission_type=="new"){
                                    $section_students = DB::table('admitted_students as adStd')
                                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                        ->where([
                                            'ass.session_id' => $this->currentSessionId,
                                            'ass.section_id' => $sec->id,
                                            'ass.admission_type' => "new",
                                            'ass.deleted_at' => null,
                                            'adStd.deleted_at' => null
                                        ])
                                        ->select('adStd.id')
                                        ->get();
                                }
                                elseif($abiFees->admission_type=="renewal"){
                                    $section_students = DB::table('admitted_students as adStd')
                                        ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                        ->where([
                                            'ass.session_id' => $this->currentSessionId,
                                            'ass.section_id' => $sec->id,
                                            'ass.admission_type' => "renewal",
                                            'ass.deleted_at' => null,
                                            'adStd.deleted_at' => null
                                        ])
                                        ->select('adStd.id')
                                        ->get();
                                }
                                else{

                                }
                                foreach ($section_students as $keyStud => $singleStud) {
                                    if (Login::where([
                                        'user_type' => "student",
                                        'user_id' => $singleStud->id,
                                        'status' => "active"
                                    ])->first()) {
                                        //check if invoice is generated
                                        if (!FinanceInvoice::where([
                                            'fees_id' => $abiFees->id,
                                            'type' => "student",
                                            'type_id' => $singleStud->id,
                                        ])->exists()) {
                                            // new invoice
                                            $newInvoice = new FinanceInvoice;
                                            $newInvoice->fees_id = $abiFees->id;
                                            $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                            $newInvoice->fees_name = $abiFees->fees_name;
                                            $newInvoice->description = $abiFees->description;
                                            $newInvoice->type = "student";
                                            $newInvoice->type_id = $singleStud->id;
                                            //$newInvoice->student_id     =   $singleStud->id;
                                            $newInvoice->invoice_date = $abiFees->invoice_date;
                                            $newInvoice->due_date = $abiFees->due_date;
                                            $newInvoice->discount_label = $abiFees->discount_label;
                                            $newInvoice->discount_qty = $abiFees->discount_qty;
                                            $newInvoice->discount_type = $abiFees->discount_type;
                                            $newInvoice->save();
                                            //$newInvoice->invoice_id = str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
                                            //$newInvoice->update();

                                            $invoiceGeneratedCount++;

                                            // invoice item
                                            $getAllFeesItems = FinanceFeeItem::where([
                                                'fees_id' => $abiFees->id
                                            ])->get();

                                            foreach ($getAllFeesItems as $key => $single_item) {
                                                $newItem = new FinanceInvoiceItem;
                                                $newItem->invoice_id = $newInvoice->id;
                                                $newItem->item_name = $single_item->item_name;
                                                $newItem->item_description = $single_item->item_description;
                                                $newItem->rate = $single_item->rate;
                                                $newItem->qty = $single_item->qty;
                                                $newItem->original_tot = $single_item->qty * $single_item->rate;
                                                $newItem->fees_item_id = $single_item->id;
                                                /* if ($request->enableDiscount == 1) {
                                                     $newItem->discount = $request->itemCusDis[$key];
                                                     $newItem->dis_type = $request->discountType;
                                                 }*/
                                                $newItem->save();
                                            }

                                            if ($request->enableTax == 1) {
                                                //invoice tax
                                                foreach ($request->taxName as $key => $single_tax) {
                                                    $newTax = new FinanceInvoiceItemTax;
                                                    $newTax->invoice_id = $newInvoice->id;
                                                    $newTax->tax_name = $request->taxName[$key];;
                                                    $newTax->tax_rate = $request->taxRate[$key];
                                                    $newTax->save();
                                                }
                                            }
                                            MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));

                                            //new
                                            //new

                                        } else {
                                            // invoice already generated
                                        }
                                    }
                                }
                            }
                        } elseif ($request->fees_payer == "subject") {
//                            dd($request->all());
                            $sublink    =   AcademicLinkSubjectClass::findOrFail($singlePayer);
                            $allsections    =   Section::where([
                                'classid'   =>  $sublink->class_id
                            ])->pluck('id');
//                            dd($allsections);
                            $electiveStudents   =   ElectiveSubjectsAllocation::where([
                                'acc_session_id'    =>  $sublink->acc_session_id,
                                'subject_id'        =>  $sublink->subject_id
                            ])
                                ->whereIn('section_id',$allsections)
                                ->get();
//                            dd($electiveStudents);
                            foreach ($electiveStudents as $student) {
                                if (!FinanceInvoice::where([
                                    'fees_id' => $abiFees->id,
                                    'type' => "student",
                                    'type_id' => $student->student_id,
                                ])->exists()) {
                                    // new invoice
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id = $abiFees->id;
                                    $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                    $newInvoice->fees_name = $abiFees->fees_name;
                                    $newInvoice->description = $abiFees->description;
                                    $newInvoice->type = "student";
                                    $newInvoice->type_id = $student->student_id;
                                    $newInvoice->invoice_date = $abiFees->invoice_date;
                                    $newInvoice->due_date = $abiFees->due_date;
                                    $newInvoice->discount_label = $abiFees->discount_label;
                                    $newInvoice->discount_qty = $abiFees->discount_qty;
                                    $newInvoice->discount_type = $abiFees->discount_type;
                                    $newInvoice->save();
                                    $invoiceGeneratedCount++;

                                    // invoice item
                                    $getAllFeesItems = FinanceFeeItem::where([
                                        'fees_id' => $abiFees->id
                                    ])->get();

                                    foreach ($getAllFeesItems as $key => $single_item) {
                                        $newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id = $newInvoice->id;
                                        $newItem->item_name = $single_item->item_name;
                                        $newItem->item_description = $single_item->item_description;
                                        $newItem->rate = $single_item->rate;
                                        $newItem->qty = $single_item->qty;
                                        $newItem->original_tot = $single_item->qty * $single_item->rate;
                                        $newItem->fees_item_id = $single_item->id;
                                        /* if ($request->enableDiscount == 1) {
                                             $newItem->discount = $request->itemCusDis[$key];
                                             $newItem->dis_type = $request->discountType;
                                         }*/
                                        $newItem->save();
                                    }

                                    if ($request->enableTax == 1) {
                                        //invoice tax
                                        foreach ($request->taxName as $key => $single_tax) {
                                            $newTax = new FinanceInvoiceItemTax;
                                            $newTax->invoice_id = $newInvoice->id;
                                            $newTax->tax_name = $request->taxName[$key];;
                                            $newTax->tax_rate = $request->taxRate[$key];
                                            $newTax->save();
                                        }
                                    }
                                    MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                }
                            }

//                    //$singlePayer
//                    $subDetail  =   Subject::findOrFail($singlePayer);
//                    if ($subDetail->subject_type=="Core"){
//                        //core
//                        $section_students = AdmittedStudent::where('section_id','=',$subDetail->sectionid)->get();
//                        foreach ($section_students as $keyStud=>$singleStud){
//                            //check if invoice is generated
//                            if (!FinanceInvoice::where([
//                                'fees_id'     =>  $abiFees->id,
//                                'type'      =>  "student",
//                                'type_id'   =>  $singleStud->id,
//                            ])->exists()){
//                                // new invoice
//                                $newInvoice=    new FinanceInvoice;
//                                $newInvoice->fees_id        =   $abiFees->id;
//                                $newInvoice->invoice_id     =   MyHelper::invoiceIdForAll();
//                                $newInvoice->type           =   "student";
//                                $newInvoice->type_id        =   $singleStud->id;
//                                //$newInvoice->student_id     =   $singleStud->id;
//                                $newInvoice->invoice_date   =   $abiFees->invoice_date;
//                                $newInvoice->due_date       =   $abiFees->due_date;
//                                $newInvoice->discount_label =   $abiFees->discount_label;
//                                $newInvoice->discount_qty   =   $abiFees->discount_qty;
//                                $newInvoice->discount_type  =   $abiFees->discount_type;
//                                $newInvoice->save();
//                                /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
//                                $newInvoice->update();*/
//
//                                $invoiceGeneratedCount++;
//
//                                // invoice item
//                                foreach ($request->itemName as $key=>$single_item){
//                                    $newItem = new FinanceInvoiceItem;
//                                    $newItem->invoice_id        =   $newInvoice->id;
//                                    $newItem->item_name         =   $request->itemName[$key];
//                                    $newItem->item_description  =   $request->itemDescription[$key];
//                                    $newItem->rate              =   $request->itemRate[$key];
//                                    $newItem->qty               =   $request->itemQty[$key];
//                                    $newItem->save();
//                                }
//                                if ($request->enableTax==1) {
//                                    //invoice tax
//                                    foreach ($request->taxName as $key => $single_tax) {
//                                        $newTax = new FinanceInvoiceItemTax;
//                                        $newTax->invoice_id = $newInvoice->id;
//                                        $newTax->tax_name       =   $request->taxName[$key];;
//                                        $newTax->tax_rate       =   $request->taxRate[$key];
//                                        $newTax->save();
//                                    }
//                                }
//                            }
//                            else{
//                                // invoice already generated
//                            }
//                        }
//                    }
//                    else if ($subDetail->subject_type=="Elective"){
//                        //elective
//                        $electiveSubStudents    =   ElectiveSubjectsAllocation::where([
//                                                        'subject_id'        =>  $singlePayer,
//                                                        'acc_session_id'    =>  $this->currentSessionId
//                                                    ])->get();
//                        foreach ($electiveSubStudents as $keyStud=>$singleStud){
//                            //check if invoice is generated
//                            if (!FinanceInvoice::where([
//                                'fees_id'      =>   $abiFees->id,
//                                'type'      =>  "student",
//                                'type_id'   =>  $singleStud->student_id,
//                            ])->exists()){
//                                // new invoice
//                                $newInvoice=    new FinanceInvoice;
//                                $newInvoice->fees_id        =   $abiFees->id;
//                                $newInvoice->invoice_id     =   MyHelper::invoiceIdForAll();
//                                $newInvoice->type           =   "student";
//                                $newInvoice->type_id        =   $singleStud->student_id;
//                                //$newInvoice->student_id     =   $singleStud->id;
//                                $newInvoice->invoice_date   =   $abiFees->invoice_date;
//                                $newInvoice->due_date       =   $abiFees->due_date;
//                                $newInvoice->discount_label =   $abiFees->discount_label;
//                                $newInvoice->discount_qty   =   $abiFees->discount_qty;
//                                $newInvoice->discount_type  =   $abiFees->discount_type;
//                                $newInvoice->save();
//                                //$newInvoice->invoice_id     =   dechex($newInvoice->id);
//                                /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
//                                $newInvoice->update();*/
//
//                                $invoiceGeneratedCount++;
//
//                                // invoice item
//                                foreach ($request->itemName as $key1=>$single_item){
//                                    $newItem = new FinanceInvoiceItem;
//                                    $newItem->invoice_id        =   $newInvoice->id;
//                                    $newItem->item_name         =   $request->itemName[$key1];
//                                    $newItem->item_description  =   $request->itemDescription[$key1];
//                                    $newItem->rate              =   $request->itemRate[$key1];
//                                    $newItem->qty               =   $request->itemQty[$key1];
//                                    $newItem->save();
//                                }
//                                if ($request->enableTax==1) {
//                                    //invoice tax
//                                    foreach ($request->taxName as $key => $single_tax) {
//                                        $newTax = new FinanceInvoiceItemTax;
//                                        $newTax->invoice_id = $newInvoice->id;
//                                        $newTax->tax_name       =   $request->taxName[$key];;
//                                        $newTax->tax_rate       =   $request->taxRate[$key];
//                                        $newTax->save();
//                                    }
//                                }
//
//                            }
//                            else{
//                                // invoice already generated
//                            }
//                        }
//                    }
                        } elseif ($request->fees_payer == "student") {
                            //check if invoice is generated
                            if (!FinanceInvoice::where([
                                'fees_id' => $abiFees->id,
                                'type' => "student",
                                'type_id' => $singlePayer,
                            ])->exists()) {
                                // new invoice
                                $newInvoice = new FinanceInvoice;
                                $newInvoice->fees_id = $abiFees->id;
                                $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                $newInvoice->fees_name = $abiFees->fees_name;
                                $newInvoice->description = $abiFees->description;
                                $newInvoice->type = "student";
                                $newInvoice->type_id = $singlePayer;
                                //$newInvoice->student_id     =   $singlePayer;
                                $newInvoice->invoice_date = $abiFees->invoice_date;
                                $newInvoice->due_date = $abiFees->due_date;
                                $newInvoice->discount_label = $abiFees->discount_label;
                                $newInvoice->discount_qty = $abiFees->discount_qty;
                                $newInvoice->discount_type = $abiFees->discount_type;
                                $newInvoice->save();
                                //$newInvoice->invoice_id     =   dechex($newInvoice->id);
                                /*$newInvoice->invoice_id     =   str_pad(dechex($newInvoice->id), 8, "0", STR_PAD_LEFT);
                                $newInvoice->update();*/

                                $invoiceGeneratedCount++;


                                // invoice item
                                foreach ($request->itemName as $key1 => $single_Item) {
                                    $newItem = new FinanceInvoiceItem;
                                    $newItem->invoice_id = $newInvoice->id;
                                    $newItem->item_name = $request->itemName[$key1];
                                    $newItem->item_description = $request->itemDescription[$key1];
                                    $newItem->rate = $request->itemRate[$key1];
                                    $newItem->qty = $request->itemQty[$key1];
                                    if ($request->enableDiscount == 1) {
                                        $newItem->discount = $request->itemCusDis[$key1];
                                        $newItem->dis_type = $request->discountType;
                                    }
                                    $newItem->save();
                                }

                                if ($request->enableTax == 1) {
                                    //invoice tax
                                    foreach ($request->taxName as $keyTax => $single_tax) {
                                        $newTax = new FinanceInvoiceItemTax;
                                        $newTax->invoice_id = $newInvoice->id;
                                        $newTax->tax_name = $request->taxName[$keyTax];
                                        $newTax->tax_rate = $request->taxRate[$keyTax];
                                        $newTax->save();
                                    }
                                }
                                MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                            } else {
                                // invoice already generated
                            }
                        } else {

                        }
                    }
                }
                //dd('zz');
            }

            DB::commit();
            return redirect()->back()->with('success','Fees has been saved successfully. No. of Invoice(s) created is : '.$invoiceGeneratedCount);
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }

    }

    public function getFees(){
        $allFeesType    =  $this->model->all();
        //dd($allFeesType);
        $allFinanceAccount   =  FinanceAccount::where('status','=','active')->orderBy('account_name','ASC')->get();
        $allFinanceFees      =  FinanceFee::where([
                                            'status'            =>  'active',
                                            'acc_session_id'    =>  $this->currentSessionId
                                            ])
                                            ->orderBy('invoice_date','ASC')
                                            ->get();
//        dd($allFinanceFees);
        $allFinanceFeesItems =  FinanceFeeItem::all();
        $allFinanceFeesTax   =  FinanceFeeTax::all();
        $allFeesPayers       =  FinanceFeePayer::all();
        //account start
        $allAccounts    =    $this->modelAccount->all();
        //account end
        $allDiscount    =   FinanceFeesDiscount::orderBy('name','ASC')->get(['id','name','short_code','percentage','type']);
//        $allDiscount    =   $this->modelDiscount->all();
//        dd($allDiscount);
        //dd('aa');

        $moduleAccFees  =   FinanceModuleAccountFee::where([
            'acc_sess_id'   =>  $this->currentSessionId
        ])->get(['id','module_name','account_id','fees_id','nooffees','interval','merge']);
//        dd($allAccounts);
        $allLateFee   =   LateFee::where([
            'status'    =>  "active"
        ])->get(['id','name']);
        $allLateFeeRules    =   LateFee::join('late_fee_rules as lfr','late_fees.id','=','lfr.late_fees_id')
                                ->where([
                                    'late_fees.status'  =>  "active",
                                    'late_fees.deleted_at'  =>  null,
                                    'lfr.deleted_at'  =>  null,
                                ])
                                ->orderBy('start', 'ASC')
                                ->select('lfr.late_fees_id','lfr.start','lfr.end','lfr.interval','lfr.qty','lfr.type')
                                ->get();

        $allSessionRange    =   SessionRange::where([
            'acc_sess_id'   =>  $this->currentSessionId,
        ])->orderBy('start_date','ASC')->get(['*']);
//        dd($moduleAccFees);
        $FinanceSetting = FinanceSetting::first();

      /*  return view('finance.fees',[
            'allFinanceFeesTax'  =>  $allFinanceFeesTax,
            'allFinanceFeesItems'=>  $allFinanceFeesItems,
            'allFinanceAccount'  =>  $allFinanceAccount,
            'allFinanceFees'     =>  $allFinanceFees,
            'allFeesType'        =>  $allFeesType,
            'allFeesPayers'      =>  $allFeesPayers,

            'allAccounts'   =>  $allAccounts
        ]); */
        return view('finance.fees_new',[
            'allFinanceFeesTax'  =>  $allFinanceFeesTax,
            'allFinanceFeesItems'=>  $allFinanceFeesItems,
            'allFinanceAccount'  =>  $allFinanceAccount,
            'allFinanceFees'     =>  $allFinanceFees,
            'allFeesType'        =>  $allFeesType,
            'allFeesPayers'      =>  $allFeesPayers,
            'allAccounts'   =>  $allAccounts,
            'allDiscount'   =>  $allDiscount,
            'moduleAccFees' =>  $moduleAccFees,
            'allLateFee'    =>  $allLateFee,
            'allLateFeeRules'   =>  $allLateFeeRules,
            'FinanceSetting'   =>  $FinanceSetting,
            'allSessionRange'   =>  $allSessionRange
        ]);

    }

    public function getPaymentMethod(Request $request){
        //dd($request->all());
        $return_id  =   null;
        $payment_method =   $request->payment_method;
        if ($payment_method=="cash"){
            $my_fin_id  =   FinanceAccount::where([
                'online'    =>  0,
                'status'    =>  'active'
            ])->first();
            $return_id  =   $my_fin_id->id;
        }
        else{
            if ($payment_method=="wallet"){

            }
            else {
                $my_fin_id = FinanceAccount::where([
                    'online' => 1,
                    'status' => 'active'
                ])->first();
                $return_id = $my_fin_id->id;
            }
        }
        return response()->json([
            'status'    =>  'success',
            'data'  =>  $return_id
        ]);
    }

    public function Reconciliation(){
        $user_login_id  =   Auth::id();
        /*$my_collected_payments_date   = FinanceInvoicePayment::where([
                                        'collector_id'  =>  $user_login_id,
                                        'payment_method'    =>  "cash"
                                    ])
                                    ->orderBy('payment_date',"DESC")
                                    ->groupBy(DB::raw('DATE(payment_date)'))
                                    ->get(['payment_date']);*/
        $my_collected_payments_date =   DB::table('finance_fees as ff')
                                        ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                                        ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                                        ->where([
                                            'ff.deleted_at' =>  null,
                                            'fi.deleted_at' =>  null,
                                            'fip.deleted_at' =>  null,
                                            'ff.status' =>  "active",
                                            'fi.status' =>  "active",
                                            'fip.status' =>  "active",
                                            'ff.acc_session_id' =>  $this->currentSessionId,
                                            'collector_id'  =>  $user_login_id,
                                            'payment_method'    =>  "cash"
                                        ])
                                        ->orderBy('fip.payment_date',"DESC")
                                        ->groupBy(DB::raw('DATE(fip.payment_date)'))
                                        ->get(['fip.payment_date']);
        //dd($my_collected_payments_date);
        $date_payment_collections   =   [];
        foreach ($my_collected_payments_date as $sin_date){
            $day_payment_total  =   FinanceInvoicePayment::where([
                'collector_id'  =>  $user_login_id,
                'payment_method'    =>  "cash",
            ])
                ->whereDate('payment_date',Carbon::parse($sin_date->payment_date))
                ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
                ->get(['paid_amount'])
                ->sum('paid_amount');

            $amount_collected_cash  =   FinanceInvoicePayment::where([
                'collector_id'  =>  $user_login_id,
                /*'payment_method'    =>  "cash",*/
            ])
                ->whereDate('payment_date',Carbon::parse($sin_date->payment_date))
                ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
                ->get(['paid_amount'])
                ->sum('paid_amount');
            $check_reconciliation   =   Reconciliation::where([
                'login_id'  =>  Auth::id(),
                'payment_date'  =>  Carbon::parse($sin_date->payment_date)->format('Y-m-d')
            ])->first();
            $recon  =   null;
            $recon_remark  =   null;
            $verify_remark  =   null;
            $verified_by    =   null;
            if ($check_reconciliation){
                $recon  =   $check_reconciliation;
                if ($check_reconciliation->verified_by_login_id<>null){
                    $user_login =   Login::findOrFail($check_reconciliation->verified_by_login_id);
                    $verified_by    =  (object)MyHelper::singleUserDetail($user_login->user_id,$user_login->user_type);
//                    dd($verified_by);
                }
            }
            $date_payment_collections[]   =   (object)[
                'date'      =>  Carbon::parse($sin_date->payment_date)->format('d M Y'),
                'amount'    =>  $day_payment_total,
                'total_amount'    =>  $amount_collected_cash,
                'recon'     =>  $recon,
                'verified_by'   =>  $verified_by
            ];
        }


      //  dd($amount_collected_cash);
        $data     =   [
            'date_payment_collections'  =>  (object)$date_payment_collections
        ];
       // return view('finance.reconciliation',$data);
        return view('finance.reconciliation_new',$data);
    }

    public function submitReconciliation(Request $request){
        //dd($request->all());
        $request->validate([
            'cash_amount_collected' =>  'required|numeric',
            'cash_amount'           =>  'required|numeric',
            'payment_date'           =>  'required',
        ]);
        $check_if_exist =   Reconciliation::where([
            'login_id'  =>  Auth::id(),
            'payment_date'  =>  Carbon::parse($request->payment_date)->format('Y-m-d')
        ])->first();
        if ($check_if_exist){
            if ($check_if_exist->verified_by_login_id==null){
                $check_if_exist->cash_amount              =   $request->cash_amount;
                $check_if_exist->cash_amount_collected    =   $request->cash_amount_collected;
                $check_if_exist->remark_collector                  =   $request->collector_remark;
                $check_if_exist->status                   =   "re-submitted";
                $check_if_exist->update();
            }
            else{
                return redirect()->back()->with('error','Payment date already verified');
            }
        }
        else{
            $my_reconciliation  =   new Reconciliation();
            $my_reconciliation->login_id                =   Auth::id();
            $my_reconciliation->payment_date            =   Carbon::parse($request->payment_date)->format('Y-m-d');
            $my_reconciliation->cash_amount             =   $request->cash_amount;
            $my_reconciliation->cash_amount_collected   =   $request->cash_amount_collected;
            $my_reconciliation->remark_collector                  =   $request->collector_remark;
            $my_reconciliation->status                  =   "submitted";
            $my_reconciliation->save();
        }
        return redirect()->back()->with('success','Reconciliation Submitted');
    }

    public function verifyReconciliation(){
        /*$collectors =   FinanceInvoicePayment::where([
            'payment_method'    =>  "cash",
        ])
            ->where('collector_id','<>',null)
            ->distinct()
            ->get(['collector_id']);*/
        $collectors =   DB::table('finance_fees as ff')
            ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
            ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
            ->where([
                'ff.deleted_at' =>  null,
                'fi.deleted_at' =>  null,
                'fip.deleted_at' =>  null,
                'ff.status' =>  "active",
                'fi.status' =>  "active",
                'fip.status' =>  "active",
                'ff.acc_session_id' =>  $this->currentSessionId,
                'payment_method'    =>  "cash"
            ])
            ->where('collector_id','<>',null)
            ->distinct()
            ->get(['collector_id']);
//        dd($collectors);
        foreach ($collectors as $key=>$collector){
            $user_login =   Login::findOrFail($collector->collector_id);
            $collectors[$key]->details    =   (object)MyHelper::singleUserDetail($user_login->user_id,$user_login->user_type);
//            dd($collectors[$key]['details']);
        }
//        dd($collectors);

        /* return view('finance.verify-reconciliation',[
            'collectors'    =>  $collectors
        ]);*/
        return view('finance.verify-reconciliation_new',[
            'collectors'    =>  $collectors,
        ]);
    }

    public function collectorCollection(Request $request,$id){
//        $user_login_id  =   Auth::id();
        $decode_id  =   Hashids::decode($id)[0];
        $user_login_id  =   $decode_id;
        /*$my_collected_payments_date   = FinanceInvoicePayment::where([
            'collector_id'  =>  $user_login_id,
            'payment_method'    =>  "cash"
        ])
            ->orderBy('payment_date',"DESC")
            ->groupBy(DB::raw('DATE(payment_date)'))
            ->get(['payment_date']);*/
        $my_collected_payments_date =   DB::table('finance_fees as ff')
                                        ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                                        ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                                        ->where([
                                            'ff.deleted_at' =>  null,
                                            'fi.deleted_at' =>  null,
                                            'fip.deleted_at' =>  null,
                                            'ff.status' =>  "active",
                                            'fi.status' =>  "active",
                                            'fip.status' =>  "active",
                                            'ff.acc_session_id' =>  $this->currentSessionId,
                                            'collector_id'  =>  $user_login_id,
                                            'payment_method'    =>  "cash"
                                        ])
                                        ->orderBy('fip.payment_date',"DESC")
                                        ->groupBy(DB::raw('DATE(fip.payment_date)'))
                                        ->get(['fip.payment_date']);
        //dd($my_collected_payments_date);
        $date_payment_collections   =   [];
        foreach ($my_collected_payments_date as $sin_date){
            $day_payment_total  =   FinanceInvoicePayment::where([
                'collector_id'  =>  $user_login_id,
                'payment_method'    =>  "cash",
            ])
                ->whereDate('payment_date',Carbon::parse($sin_date->payment_date))
                ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
                ->get(['paid_amount'])
                ->sum('paid_amount');

            $amount_collected_cash   =   FinanceInvoicePayment::where([
                'collector_id'  =>  $user_login_id,
                'status' => "active"
            ])
                ->whereDate('payment_date',Carbon::parse($sin_date->payment_date))
                ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
                ->get(['paid_amount'])
                ->sum('paid_amount');
            $check_reconciliation   =   Reconciliation::where([
//                'login_id'  =>  Auth::id(),
                'login_id'  =>  $user_login_id,
                'payment_date'  =>  Carbon::parse($sin_date->payment_date)->format('Y-m-d')
            ])->first();
            $recon  =   null;
            $verified_by    =   null;
            if ($check_reconciliation){
                $recon  =   $check_reconciliation;
                if ($check_reconciliation->verified_by_login_id<>null){
                    $user_login =   Login::findOrFail($check_reconciliation->verified_by_login_id);
                    $verified_by    =  (object)MyHelper::singleUserDetail($user_login->user_id,$user_login->user_type);
                }
            }
            $date_payment_collections[]   =   (object)[
                'date'      =>  Carbon::parse($sin_date->payment_date)->format('d M Y'),
                'amount'    =>  $day_payment_total,
                'total_amount'    =>  $amount_collected_cash,
                'recon'     =>  $recon,
                'verified_by'   =>  $verified_by
            ];
        }

//        dd($date_payment_collections);
        $data   =   [
            'date_payment_collections'  =>  (object)$date_payment_collections
        ];
        /*return view('finance.reconciliation-check',$data);*/
        return view('finance.reconciliation-check_new',$data);
    }

    public function reconciliationVerify(Request $request){
//        dd($request->all());
        $recon_id   =   Hashids::decode($request->recon_id)[0];
        $verify_recon   =   Reconciliation::findOrFail($recon_id);
        $verify_recon->verified_by_login_id =   Auth::id();
        $verify_recon->verified_at          =   Carbon::now();
        $verify_recon->remark_verifier               =   $request->remark_verifier;
        $verify_recon->status               =   "verified";
        $verify_recon->update();
        return redirect()->back()->with('success','Reconciliation Verified');
    }

    public function financeDashboard(){
        $date_from  =   Carbon::parse(Carbon::today());
        $date_till  =   Carbon::parse(Carbon::today());
        $date_till_1  =   Carbon::parse($date_till)->addDay(1);
        /*$allFinanceFees      =  FinanceFee::where([
            'status'            =>  'active',
            'acc_session_id'    =>  $this->currentSessionId
        ])->get();*/
        $allFinanceFees     =   DB::table('finance_fees as ff')
            ->join('finance_fees_types as fft','ff.fees_type','=','fft.id')
            ->where([
                'ff.status'            =>  'active',
                'ff.acc_session_id'    =>  $this->currentSessionId,
                'ff.deleted_at'          =>  null,
                'fft.deleted_at'          =>  null,
            ])
            ->select('ff.*','fft.fees_type as fees_type_name')
            ->get();
        $allFeesType    =  $this->model->all();
//        dd($allFeesType);
        foreach ($allFeesType as $key=>$type){
            /*$feesTypeTotal   =   DB::table('finance_fees_types as fft')
                                ->join('finance_fees as ff','fft.id','=','ff.fees_type')
                                ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                                ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                                ->where([
                                    'fft.id'    =>  $type->id,
                                    'fip.status' => "active",
                                    'fft.deleted_at'    =>  null,
                                    'ff.deleted_at'    =>  null,
                                    'fi.deleted_at'    =>  null,
                                    'fip.deleted_at'    =>  null,
                                ])
                                ->whereBetween('payment_date',[$date_from,$date_till_1])
                                ->sum('paid_amount');*/

            $feesTypeTotal = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');

            $feesTypeCash = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.payment_type' => "manual",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');
            $feesTypeOnline = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.payment_type' => "online",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');

            $allFeesType[$key]->tot_paid    =   $feesTypeTotal;
            $allFeesType[$key]->cash_paid    =   $feesTypeCash;
            $allFeesType[$key]->online_paid    =   $feesTypeOnline;
//            dd($feesTypeTotal);
        }
        //dd($allFeesType);
        $allFinanceFeesItems =  FinanceFeeItem::all();
        $allFinanceFeesTax   =  FinanceFeeTax::all();

        $payments   =   FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
            ->join('finance_fees as ff','ff.id','fi.fees_id')
            ->join('finance_fees_types as fft','fft.id','ff.fees_type')
            ->where([
                'finance_invoice_payments.status' => "active",
                'finance_invoice_payments.deleted_at' => null,
                'fi.deleted_at' => null,
                'ff.deleted_at' => null,
                'fft.deleted_at' => null,
            ])
            ->orderBy('payment_date','DESC')
            ->whereDate('payment_date',Carbon::today())
            ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
            ->get(['finance_invoice_payments.*','fft.id as fees_type','fft.fees_type as fee_type']);
       /* $payments   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->whereDate('payment_date',Carbon::today())
            ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
            ->get();*/
       // dd($payments);
        $amount_collected   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->whereDate('payment_date',Carbon::today())
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');

        $amount_collected_cash   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->whereDate('payment_date',Carbon::today())
            ->where('payment_type','manual')
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');

        $amount_collected_online   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->where('payment_type','online')
            ->whereDate('payment_date',Carbon::today())
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');

        //active users start
        $users = Active::users()->get();
        foreach ($users as $key=>$usr) {
            $login  =   Login::findOrFail($usr->user_id,['user_type','user_id']);
            $users[$key]->user_type =   $login->user_type;
        }
        $user['parents']    =   $users->where('user_type','parent')->count();
        $user['teachers']   =   $users->where('user_type','teacher')->count();
        $user['staffs']     =   $users->where('user_type','staff')->count();
        //active users end
        $classes = MyHelper::academic('classes',$this->currentSessionId);
  //           dd($classes);
        $sections =  MyHelper::academic('sections',$this->currentSessionId);

        $sectionId  =   null;
        $classId    =   null;
        $show       =   0;
        $allSections    =   [];

        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allFinanceAccount   =  FinanceAccount::where('status','=','active')->orderBy('account_name','ASC')->get();

        $data   =   [
            'allFinanceFees'    =>  $allFinanceFees,
            'allFeesType'       =>  $allFeesType,
            'allFinanceFeesItems'   =>  $allFinanceFeesItems,
            'allFinanceFeesTax'     =>  $allFinanceFeesTax,
            'payments'              =>  $payments,
            'date_from'     =>  $date_from,
            'date_till'     =>  $date_till,
            'amount_collected'  =>  $amount_collected,
            'user'          =>  $user,
            'amount_collected_online'   =>  $amount_collected_online,
            'amount_collected_cash'   =>  $amount_collected_cash,
            'classes'   =>  $classes,
            'sections'   =>  $sections,
            'allCourses'        =>  $allCourses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,
            'clas'              =>  "",
            'section_id'        =>  "",
            'allFinanceAccount' =>  $allFinanceAccount,
            'paymentMethod' =>  "all",
        ];

      //  return view('finance.dashboard',$data);
        return view('finance.dashboard_new',$data);
    }

    public function printMultiInvoice(Request $request){
      //  dd($request->all());
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings                =   $sinSet;
        }
        $objSettings    =   (object)$settings;

        $mul_pay_id         = Hashids::decode($request->id)[0];
        $multi_payment  =   Multipayment::findOrFail($mul_pay_id);
        $login          =   Login::findOrFail($multi_payment->depositor_id);
        $user_details   =   (object)MyHelper::singleUserDetail($login->user_id,$login->user_type,$request->sess_id);
        $first_payment_date =   "";

        //invoices
        $invoices    =   MultipaymentInvoice::where('multipayment_id',$mul_pay_id)->get(['invoice_id']);
        $invoices_invoice_id    =   MultipaymentInvoice::where('multipayment_id',$mul_pay_id)->pluck('invoice_id');
        //dd($invoices_invoice_id);
        $transaction_details    =   null;
        $allDiscounts   =   [];
        $original_item_total_after_special_discount =   0;
        $provisional    =   false;
       // dd($invoices);
        foreach ($invoices as $key=>$singleInvoice){
            if ($key==0) {
                $first_payment_date = FinanceInvoicePayment::where([
                    'invoice_id' => $singleInvoice->invoice_id
                ])->first();
                if (MultipaymentPaymentMethod::where(['mul_pay_id'=>$mul_pay_id])->exists()){
                    $invoice_all_payment = MultipaymentPaymentMethod::where([
                        'mul_pay_id'=>$mul_pay_id
                    ])->get();
                }
                else {
                    $invoice_all_payment = FinanceInvoicePayment::where([
                        'invoice_id' => $singleInvoice->invoice_id
                    ])->limit(1)->get();
                    $invoice_all_payment[0]->paid_amount    =   FinanceInvoicePayment::whereIn('invoice_id',$invoices_invoice_id)->sum('paid_amount');
//                    dd($invoice_all_payment);
                }
                $transaction_details    =   $invoice_all_payment;
//                dd($first_payment_date);
                $first_payment_date =   Carbon::parse($first_payment_date->payment_date)->format('d-m-Y H:i:s');
                $multi_payment->payment_date    =   $first_payment_date;
            }
            $invoices[$key]->details    =   FinanceInvoice::findOrFail($singleInvoice->invoice_id);
            $invoices[$key]->total   =   MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->invoice_id));
            $invoices[$key]->paid   =   MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->invoice_id));
            $invoices[$key]->before_tax   =   0;

            $invoice    =   FinanceInvoice::findOrFail($singleInvoice->invoice_id);

            $invoiceItem    =   FinanceInvoiceItem::where('invoice_id','=',$singleInvoice->invoice_id)->get();
            $disco  =   [];
//            dd($invoiceItem);
            $invoices[$key]->invoice_items   =   $invoiceItem;
            $original_single_all_item_total =   0;
            $original_item_total_after_special_discount1 =   0;
            foreach ($invoiceItem as $key1=>$item){

                $original_item_total    =   $invoices[$key]->invoice_items[$key1]->rate*$invoices[$key]->invoice_items[$key1]->qty;
                $invoices[$key]->invoice_items[$key1]->original_item_total  =   $original_item_total;
                $original_single_all_item_total +=  $original_item_total;
//                dd($invoices[$key]->invoice_items[$key1]);
//                dd($item);
                $dis_type   =   $singleInvoice->details->discount_type;
                $dis_qty    =   $singleInvoice->details->discount_qty;
                $discount_sin_item_all  =   0;
                if ($dis_type=="amount"){
                    $discount_sin_item_all  =   $dis_qty;
                }
                else if ($dis_type=="percentage"){
                    $discount_sin_item_all  =   $original_item_total*($dis_qty/100);
                }
                else{}
                $original_item_total_after_all_discount =    $original_item_total- $discount_sin_item_all;

//                dd($original_item_total_after_all_discount);

                $findDiscounts  =   FinanceInvoiceStudentItemDiscount::where([
                    'item_id'   =>  $item->id,
                ])->get();
                foreach ($findDiscounts as $dis){
                    $discounts  =   DB::table('finance_fees_discounts as ffd')
                        ->join('finance_invoice_student_item_discounts as fisid','ffd.id','=','fisid.discount_id')
                        ->where([
                            'item_id'   =>  $dis->item_id,
                            'ffd.deleted_at'    =>  null,
                            'fisid.deleted_at'    =>  null,
                        ])
                        ->select('ffd.name','fisid.percentage')
                        ->get();
                    $disco   =   $discounts;
                    $item_special_discount_sum  =   0;
                    foreach ($discounts as $mydis) {
                        if (!in_array( $mydis->name, $allDiscounts )){
                            $allDiscounts[] =   $mydis->name;
                            $item_special_discount_sum  +=  $mydis->percentage;
                        }
                    }

                    $original_item_total_after_special_discount1 +=   $original_item_total_after_all_discount*($item_special_discount_sum/100);
                    $original_item_total_after_special_discount1    +=  $discount_sin_item_all;
                    $original_item_total_after_special_discount +=  $original_item_total_after_special_discount;
//                    dd($original_item_total_after_special_discount);
                }
            }
            $before_tax =   $original_single_all_item_total-$original_item_total_after_special_discount1;
            $invoices[$key]->before_tax =   $before_tax;
            $invoices[$key]->original_item_total_after_special_discount   =   $original_item_total_after_special_discount1;
//            dd($singleInvoice);
            $invoices[$key]->items   =   $disco;
            $invoices[$key]->original_single_all_item_total   =   $original_single_all_item_total;
//            dd($singleInvoice->invoice_id);
            $invoice_taxes  =   FinanceInvoiceItemTax::where('invoice_id',$singleInvoice->invoice_id)->get();
            $tax_sum    =   0;
            foreach ($invoice_taxes as $sin_tax){
                $tax_sum    +=  $sin_tax->tax_rate;
            }
            $invoice_tax  =   $before_tax*($tax_sum/100);
            $invoices[$key]->invoice_tax =   $invoice_tax;
            $invoices[$key]->after_tax =   $before_tax+$invoice_tax;
            $invoices[$key]->abi_dis =   $invoice->grand_discount;
           /* if ($key==1){
                dd($singleInvoice);
            }*/

            $finance_fees   =   DB::table('finance_fees as ff')
                ->join('finance_fees_types as ft','ft.id','=','ff.fees_type')
                ->where([
                    'ff.id' =>  $invoices[$key]['details']->fees_id,
                    'ff.status' =>  'active',
                    'ft.status' =>  'active',
                    'ff.deleted_at' =>  null,
                    'ft.deleted_at' =>  null,
                ])
                ->select('ff.fees_name','ft.fees_type','ft.type_name')
                ->first();
//            dd($invoices[$key]['details']->fees_id);
            if ($finance_fees->type_name=="admission_fees"){
                $provisional    =   true;
            }
            $invoice_items  =   FinanceInvoiceItem::where('invoice_id',$singleInvoice->invoice_id)->get(['id','invoice_id','item_name','item_description','rate','qty','original_tot','discount as cus_discount','dis_type','tot_dis','tot_amt','fees_item_id']);
//        dd($user_details->id);
            $allDiscounts   =   [];
            $all_discount_sum   =   0;
            $after_all_only_special_discount    =   0;
            foreach ($invoice_items as $key_item=>$item){
                $findDiscounts  =   FinanceInvoiceStudentItemDiscount::where([
                    'item_id'   =>  $item->id,
                ])->get();
                $invoice_items[$key_item]->item_tot    =   $item->rate*$item->qty;
                $invoice_items[$key_item]->all_discount  =   0;
                $invoice_items[$key_item]->discount    =   [];
                $invoice_items[$key_item]->all_discount_plus_special =   0;
                foreach ($findDiscounts as $dis){
                    $discounts  =   DB::table('finance_fees_discounts as ffd')
                        ->join('finance_invoice_student_item_discounts as fisid','ffd.id','=','fisid.discount_id')
                        ->where([
                            'item_id'   =>  $dis->item_id
                        ])
                        ->select('ffd.name','fisid.percentage')
                        ->get();
//                  dd($invoice);

                    $all_discount_sum_single    =   0;
                    if ($singleInvoice->discount_type=="percentage"){
                        $all_discount_sum_single    =   ($invoice_items[$key_item]->item_tot)*($invoice->discount_qty/100);
                        $invoice_items[$key_item]->all_discount  =   $invoice_items[$key_item]->item_tot  -   $all_discount_sum_single;
                    }
                    elseif ($invoice->discount_type=="amount"){
                        $all_discount_sum_single    =   $invoice->discount_qty;
                        $invoice_items[$key_item]->all_discount  =   $invoice_items[$key_item]->item_tot  -   $all_discount_sum_single;
                    }
                    $all_discount_sum   +=  $all_discount_sum_single;
//                dd($discounts);
                    $tot_special_discount_per   =   0;
                    $invoice_items[$key_item]->discount    =   $discounts;
                    foreach ($discounts as $mydis) {
                        if (!in_array( $mydis->name, $allDiscounts )){
                            $allDiscounts[] =   $mydis->name;
                            $tot_special_discount_per   +=  $mydis->percentage;
                        }
                    }
                    $after_sin_only_special_discount =   ($invoice_items[$key_item]->all_discount*($tot_special_discount_per/100));
                    $after_all_only_special_discount    +=  $after_sin_only_special_discount;
//                dd(($invoice_items[$key]->all_discount*($tot_special_discount_per/100)));
                    $invoice_items[$key_item]->all_discount_plus_special =   $invoice_items[$key_item]->all_discount- $after_sin_only_special_discount;
                }
            }
            $invoices[$key]->invoice_items =   $invoice_items;
        }
//        dd($provisional);
        //invoices
        $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
        $studentProvGroupId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.label_name','Provisional Admission')
            ->select('df.id')
            ->first();
        if ($studentProvGroupId){
            $myValue = DB::table('admitted_students as ads')
                ->join('student_inserts as si', 'ads.id', 'si.student_id')
                ->join('field_options as fo', 'si.value', 'fo.id')
                ->where([
                    'si.dynamic_field_id'  =>  $studentProvGroupId->id,
                    'si.student_id'        =>  $user_details->id,
                    'ads.status'           =>  "active",
                    'si.deleted_at'        =>  null,
                    'ads.deleted_at'       =>  null,
                ])
                ->select('si.student_id', 'si.value','fo.option_name')
                ->first();
            if ($myValue){
                $user_details->provisional       = $myValue->option_name;
            }
            else{
                $user_details->provisional  =    "";
            }
        }
        else{
            $user_details->provisional  =    "";
        }
      //  dd($invoices);
        $doubleInvoice  =   false;
        $finSetting =   FinanceSetting::first();
        if ($finSetting){
            if ($finSetting->double_invoice==1){
                $doubleInvoice  =   true;
            }
        }

        $data   =   [
            'objSettings'     => $objSettings,
            'multi_payment'   =>   $multi_payment,
            'user_details'    =>  $user_details,
            'invoices'      =>  $invoices,
            'transaction_details'   =>  $transaction_details,
            'allDiscounts'          =>  $allDiscounts,
            'original_item_total_after_special_discount'    =>  $original_item_total_after_special_discount,
            'provisional'   =>  $provisional,
            'doubleInvoice' =>  $doubleInvoice
        ];
//        dd($data);
        /*$pdf = SnappyPdf::loadView('finance.fees_invoice',$data);
        return $pdf->download('Invoice.pdf');*/

        return view('finance.fees_multi_invoice',$data);
    }

    public function checkGrandPayment(Request $request){
       // dd($request->all());
        DB::beginTransaction();
        try {
        $payment_gateway    =   MyHelper::getPaymentGateway();
            $invoice_ids    =   explode(',',$request->invoice_ids);
            $order_type   = "multiinvoice";
            $tot_amt      = $request->amount;
            $rem_amt      = 0;
            $thisURL      = $request->thisURL;

            //multipayment
            $multi  =   new Multipayment();
            $multi->transaction_id      =   MyHelper::transactionId('transaction');
            $multi->collector_id        =   Auth::id();
            $multi->depositor_id        =   Login::where('unique_id',$request->unique_id)->pluck('id')->first();
            $multi->save();

            $SpitAmount = [];
            //multi invoice
            // foreach ($invoice_ids as $invoice_id) {
            //     $order_id   = Hashids::decode($invoice_id)[0];
            //     //$my_inv     = FinanceInvoice::findOrFail($order_id, ['invoice_id', 'type', 'type_id']);

            //     $multi_invoice  =   new MultipaymentInvoice();
            //     $multi_invoice->multipayment_id     =   $multi->id;
            //     $multi_invoice->invoice_id          =   $order_id;
            //     $multi_invoice->save();

            //     //check payment
            //     if ($order_type == "multiinvoice") {
            //         $invoice_tot        =   MyHelper::getInvoiceTotal($invoice_id);
            //         $invoice_tot_paid   =   MyHelper::getInvoicePaymentAmount($invoice_id);
            //         $remainingAmount    =   $invoice_tot - $invoice_tot_paid;
            //         $rem_amt+=$remainingAmount;

            //         $FinanceFees = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
            //         ->where(['fi.id' => $order_id])
            //         ->first(['finance_fees.account_id']);

            //      if($FinanceFees){
            //          $FinanceAccount = FinanceAccount::findOrFail($FinanceFees->account_id);
            //      }

            //         array_push($SpitAmount,[
            //             $FinanceAccount->split_label => $SpitAmount[$FinanceAccount->split_label]+$invoice_tot
            //         ]);
            //     } else {}
            //     //end check payment
            // }
            foreach ($invoice_ids as $invoice_id) {
                $order_id   = Hashids::decode($invoice_id)[0];

                $multi_invoice  = new MultipaymentInvoice();
                $multi_invoice->multipayment_id = $multi->id;
                $multi_invoice->invoice_id = $order_id;
                $multi_invoice->save();

                // Check payment
                if ($order_type == "multiinvoice") {
                    $invoice_tot        = MyHelper::getInvoiceTotal($invoice_id);
                    $invoice_tot_paid   = MyHelper::getInvoicePaymentAmount($invoice_id);
                    $remainingAmount    = $invoice_tot - $invoice_tot_paid;
                    $rem_amt += $remainingAmount;

                    $FinanceFees = FinanceFee::join('finance_invoices as fi', 'fi.fees_id', 'finance_fees.id')
                        ->where(['fi.id' => $order_id])
                        ->first(['finance_fees.account_id']);

                    if ($FinanceFees) {
                        $FinanceAccount = FinanceAccount::findOrFail($FinanceFees->account_id);

                        // Check if the key exists in the array, then increment it
                        $split_label = $FinanceAccount->split_label;
                        if (isset($SpitAmount[$split_label])) {
                            $SpitAmount[$split_label] += $invoice_tot;
                        } else {
                            $SpitAmount[$split_label] = $invoice_tot;
                        }
                    }
                }
            }
//            dd($rem_amt==(int)$tot_amt);
            if ($rem_amt==(int)$tot_amt) {
                $email      =   MyHelper::getUserContactDetail(Auth::user()->user_type,Auth::user()->user_id,'email');
                if($email==null){
                    $email  =   "abinash@apexaspire.in";
                }
                $mobile_no  =   MyHelper::getUserContactDetail(Auth::user()->user_type,Auth::user()->user_id,'phone');
                if ($order_type=="invoice") {
//                    $myInvoice = FinanceInvoice::findOrFail($order_id);
                    $login_id   =   Login::where('unique_id',$request->unique_id)->first();
                    if ($login_id->user_type=="student"){
                        $student    =   AdmittedStudent::findOrFail($login_id->user_id);
                        if ($student->parent_id<>null){
                            $parent =   ParentGuardian::findOrFail($student->parent_id);
                            if ($parent){
                                if ($parent->mobile<>null){
                                    $mobile_no  =   $parent->mobile;
                                }
                                if ($parent->email<>null){
                                    $email  =   $parent->email;
                                }
                            }
                        }
                    }
                }
                $newTrans = new BilldeskTransaction;
                $newTrans->pay_type = $order_type;
                $newTrans->pay_type_id = $multi->id;
                $newTrans->auth_id = Auth::id();
                $newTrans->initiated_on = Carbon::now();
                $newTrans->save();
                if ($payment_gateway->type=="atom") {
                    //atom start
                    $atomDetails = AtomPayment::atomDetailsNew();
                    //dd($atomDetails);



                    $login = $atomDetails->login;
                    $password = $atomDetails->password;
                    $product_id = $atomDetails->product_id;
                    $encRequestKey = $atomDetails->encRequestKey;
                    $decResponseKey = $atomDetails->decResponseKey;
                    $api_url = $atomDetails->api_url;
                    $payData = array(
                        'login' => $login,
                        'password' => $password,
                        'amount' => $tot_amt,
                        'prod_id' => $product_id,
                        'txnId' => $newTrans->id,
                        'date' => date('Y-m-d H:i:s'),
                        'encKey' => $encRequestKey,
                        'decKey' => $decResponseKey,
                        'payUrl' => $api_url,
                        'email' => $email,
                        'mobile' => $mobile_no,
                        'txnCurrency' => 'INR',
                        'return_url' => \route('response-atom'),
                        'custAccNo' => $atomDetails->custAccNo,
                        'udf1' => $newTrans->id,  // optional
                        'udf2' => "",  // optional
                        'udf3' => $request->unique_id,  // optional
                        'udf4' => $email,  // optional
                        'udf5' => $mobile_no   // optional
                    );

                    $atomTokenId = $this->createTokenId($payData);
//                dd($atomTokenId);
                    $options = (object)[
                        "atomTokenId" => $atomTokenId,
                        "merchId" => $payData['login'],
                        "custEmail" => $payData['email'],
//                    "custMobile"    => "1234567898",
                        "custMobile" => $payData['mobile'],
                        "returnUrl" => $payData['return_url']
                    ];

                    $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
                    $findBilldeskTransaction->request_msg = $atomTokenId;
                    $findBilldeskTransaction->url = $thisURL;
                    $findBilldeskTransaction->update();

//                dd($result);


                    //atom end

                    /*//before payment billdesk_transaction
                    $payCat     =   "NETBANKING";
                    $newTrans = new BilldeskTransaction;
                    $newTrans->pay_type     = $order_type;
                    $newTrans->pay_type_id  = $multi->id;
                    $newTrans->auth_id      = Auth::id();
                    $newTrans->initiated_on = Carbon::now();
                    $newTrans->save();
                    $billdeskTransaction    = $newTrans->id;
                    $result = $this->getChecksum($tot_amt, $payCat, $this->clURL, $billdeskTransaction, $email, $mobile_no,$billdeskTransaction,$multi->id,$request->unique_id);
                    $findBilldeskTransaction                = BilldeskTransaction::findOrFail($billdeskTransaction);
                    //$findBilldeskTransaction->request_msg   = $result;
                    $findBilldeskTransaction->request_msg   = $result['strAndChecksum'];
                    $findBilldeskTransaction->url           = $thisURL;
                    $findBilldeskTransaction->update();
                    //end*/
                    DB::commit();
                    return response()->json([
                        'status' => 'success',
                        'result' => $options
                    ]);
                }
                elseif ($payment_gateway->type=="billdesk") {
//                    print 'a';
                    $billdeskDetails = Billdesk::billdeskDetails();
                    $headers = ["alg" => "HS256", "clientid" => $billdeskDetails->client_id]; // clientid given by billdesk

                    $dateTime= new \DateTime('now',new \DateTimeZone('Asia/Kolkata'));
                    $formattedDateTime= $dateTime->format('Y-m-d\TH:i:sP');

                    $order_date= $formattedDateTime;

                    $amount=$tot_amt;
//                    print "b";
                    $payload = [
                        "mercid" => $billdeskDetails->merchant_id, // your merchantid given by billdesk
                        "orderid" => $newTrans->id, // must be unique for every request
//                        "orderid" => "11111",
//                        "amount" => "101.00",
                        "amount" => $amount,
                        "order_date" => $order_date,
                        "currency" => "356", // for INR
                        "ru" => \route('response-ru-billdesk'), // your callback url where response willbe post
                        "additional_info" => [
                            "additional_info1" => 'q34324',
                            "additional_info2" => 'dsaasaasd',
                        ],
                        "itemcode" => "DIRECT",
                        "device" => [
                            "init_channel" => "internet",
                            "ip" => $_SERVER['REMOTE_ADDR'], // your device ip address

                            "accept_header" => "text/html",
                            "user_agent"=> "Mozilla/5.0(WindowsNT10.0;WOW64;rv:51.0)Gecko/20100101 Firefox/51.0",
                            "fingerprintid"=>"61b12c18b5d0cf901be34a23ca64bb19",
                            "browser_tz"=>"-330",
                            "browser_color_depth"=>"32",
                            "browser_java_enabled"=>"false",
                            "browser_screen_height"=>"601",
                            "browser_screen_width"=>"657",
                            "browser_language"=>"en-US",
                            "browser_javascript_enabled"=>"true"
                        ]
                    ];
//                    dd($payload,$headers);
//                    print "c";
//                    $this->load->library('jwt');

                    $curl_payload = JWT::encode($payload, $billdeskDetails->checksum_key,"HS256",null,$headers); // you should use Firebase/JWT library to encrypt the response
//                    dd($payload,$curl_payload,$headers);

                    //$ch = curl_init( 'https://uat1.billdesk.com/u2/payments/ve1_2/orders/create');
                    $ch = curl_init( 'https://api.billdesk.com/payments/ve1_2/orders/create');

                    $tracid=rand(1111,9999);

                    $ch_headers = array(
                        "Content-Type: application/jose",
                        "accept: application/jose",
                        "BD-Traceid:".$tracid,
                        "BD-Timestamp: 20200817132207"
                    );
                    curl_setopt( $ch, CURLOPT_HTTPHEADER, $ch_headers);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt( $ch, CURLOPT_POSTFIELDS, $curl_payload);
                    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );

                    $result = curl_exec($ch);
//                    dd($ch_headers,$result,$payload,$curl_payload,$headers);

                    curl_close($ch);

//                    print "d";


                    /*****************************************/
                    // Billdesk Response
                    /*****************************************/
                    $data   =   [];
                    $launch_billdesk = false;
                    try{
                        $result_decoded =JWT::decode($result,new Key($billdeskDetails->checksum_key, 'HS256'));
//                        dd($result_decoded);

                        $result_array = (array) $result_decoded;
                        if($result_decoded->status == 'ACTIVE') {
                            $bdorderid= $result_decoded->bdorderid;
                            $autharray= $result_decoded->links[1];


                            $headersArray= $autharray->headers;
                            $authorization_token=$headersArray->authorization;
                            $data['authorization_token']= $authorization_token;
                            $data['bdorderid']= $bdorderid;
                            $data['merchantId']= $billdeskDetails->merchant_id;
                            $data['returnUrl']= \route('response-ru-billdesk');
                            $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
//                            $findBilldeskTransaction->request_msg = $payload;
                            $findBilldeskTransaction->url = $thisURL;
                            $findBilldeskTransaction->update();
                            // lauching billdesk payment page
                            DB::commit();
                            return response()->json([
                                'status' => 'success',
                                'billdesk_data'  =>  $data
                            ]);



                        } else { // Response error
                            echo "Response error";
                            dd($result_decoded);
                        }

                    } catch (\Exception $e) {
                        dd($e->getMessage()." ".$e->getLine());
                    }




                }
                elseif($payment_gateway->type=="federal"){
                    $path = storage_path() . "/json/federal.json";
                    $mer_array = json_decode(file_get_contents($path), true);
                    $fed_data   =   [
                        "marchantId" => $mer_array['merchantCode'],
                        "salt" => $mer_array['salt'],
                        "txnId" => (string)$newTrans->id,
                        "amount" => (string)$tot_amt,
                        "currencycode" => "INR",
                        "schemecode" => $mer_array['merchantSchemeCode'],
                        "consumerId" => "c111799",
                        "mobileNumber" => $mobile_no,
                        "email" => $email,
                        "customerName" => "$request->unique_id",
                        "accNo" => null,
                        "accountName" => null,
                        "ifscCode" => null,
                        "accountType" => null,
                        "aadharNumber" => null,
                        "debitStartDate" => null,
                        "debitEndDate" => null,
                        "maxAmount" => null,
                        "amountType" => null,
                        "frequency" => null,
                        "cardNumber" => null,
                        "expMonth" => null,
                        "expYear" => null,
                        "cvvCode" => null,
                        "paymentModeOrder" => $mer_array['paymentModeOrder'],
                    ];
                    $request->merge($fed_data);
//
                    $datastring = $request->marchantId . "|" . $request->txnId . "|" . $request->amount . "|" . "|" . $request->consumerId . "|" . $request->mobileNumber . "|" . $request->email . "||||||||||" . $request->salt;

                    $hashVal = hash('sha512', $datastring);
                    $paymentDetails = array(
                        'marchantId' => $mer_array['merchantCode'],
                        'txnId' => (string)$newTrans->id,
                        'amount' =>(string)$tot_amt,
                        'mobileNumber' => $mobile_no,
                        'email' => $email,
                        'customerName' => "$request->unique_id",
                        'currencycode' => $request->currencycode,
                        'schemecode' => $request->schemecode,
                        'consumerId' => "c111799",
                        'accNo' => "",
                        'accountName' => "",
                        'aadharNumber' => "",
                        'ifscCode' => "",
                        'accountType' => "",
                        'debitStartDate' => "",
                        'debitEndDate' => "",
                        'maxAmount' => "",
                        'amountType' => "",
                        'frequency' => "",
                        'cardNumber' => "",
                        'expMonth' => "",
                        'expYear' => "",
                        'cvvCode' => "",
//                        "paymentModeOrder" => explode(',',$mer_array['paymentModeOrder']),
                        'hash' => $hashVal,
                        'returnUrl' => \route('response-federal'),
                    );
//                    dd($paymentDetails);
                    $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
                    $findBilldeskTransaction->request_msg = $datastring;
                    $findBilldeskTransaction->url = $thisURL;
                    $findBilldeskTransaction->update();
                    DB::commit();
                    return response()->json([
                        'status' => 'success',
                        'paymentDetails'    =>  $paymentDetails
                    ]);

                }
                elseif ($payment_gateway->type=="easebuzz") {
                    $easebuzzDetails = EasebuzzPayment::EasebuzzDetails();
                    $amount = $tot_amt;
                    $key = $easebuzzDetails->merchant_key;
                    $salt = $easebuzzDetails->salt;
                    $env = $easebuzzDetails->env;
               //     $formattedArray = array_merge(...$SpitAmount);

                    $param = array(
                        "merchant_key" => $key,
                        "txnid" => $newTrans->id,
                        "amount" => $amount,
                        "firstname" => $request->user_name,
                        "email" => $email,
                        "phone" => $mobile_no,
                        "productinfo" => "Laptop",
                        "surl" => \route('response-easebuzz'),
                        "furl" => \route('response-easebuzz'),
                        'udf1' => $newTrans->id,  // optional
                        'udf2' => "",  // optional
                        'udf3' => $request->unique_id,  // optional
                        'udf4' => $email,  // optional
                        'udf5' => $mobile_no,   // optional
                        "address1" => "aaaa",
                        "address2" => "aaaa",
                        "city" => "aaaa",
                        "state" => "aaaa",
                        "country" => "aaaa",
                        "zipcode" => "123123",
                        'split_payments' => json_encode(
                            $SpitAmount
                        )
                    );


                    $payebz = new PayWithEasebuzzLib($key, $salt, $env);
                    $result = $payebz->initiatePaymentAPI($param, false);
                   // print_r($result);exit;
                    if($result)
                    {
                        //$result = json_decode($result);
                        //return redirect("https://testpay.easebuzz.in/pay/".$result->access_key);

                    }

                    $options = (object)[
                        "result" => json_decode($result),
                        "merchant_key" => $param['merchant_key'],
                        "custEmail" => $param['email'],
                        "custMobile" => $param['phone'],
                        "returnUrl" => $param['surl']
                    ];

//dd($options->result->access_key);
                    $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
                    $findBilldeskTransaction->request_msg = $result;
                    $findBilldeskTransaction->url = $thisURL;
                    //   dd($findBilldeskTransaction);
                    $findBilldeskTransaction->update();

                    //       echo $result;
                    //easebuzz end

                    DB::commit();
                    return response()->json([
                        'status' => 'success',
                        'options' => $options
                    ]);
                }
                else{

                }
            }
            else{
                return response()->json([
                    'status'    =>  "error",
                    'message'    =>  'check&&$rem_amt==$tot_amt',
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

    public function financeDashboardPost(Request $request){
//        dd($request->all());
        $date_from  =   Carbon::parse($request->date_from);
        $date_till  =   Carbon::parse($request->date_till);
        $date_till_1  =   Carbon::parse($request->date_till)->addDay(1);
        $paymentMethod  =   $request->payment_method;
//        dd($date_from,$date_till);

        if($paymentMethod == "all"){
            $payments   =   FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->orderBy('payment_date','DESC')
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['finance_invoice_payments.*','fft.id as fees_type','fft.fees_type as fee_type']);
        }
        else{
            $payments   =   FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
            ->where([
                'finance_invoice_payments.status' => "active",
                'finance_invoice_payments.payment_method' => $request->payment_method,
                'finance_invoice_payments.deleted_at' => null,
                'fi.deleted_at' => null,
                'ff.deleted_at' => null,
                'fft.deleted_at' => null,
            ])
                ->orderBy('payment_date','DESC')
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['finance_invoice_payments.*','fft.id as fees_type','fft.fees_type as fee_type']);
        }

        $amount_collected   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->sum('paid_amount');
        $amount_collected_cash   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->where('payment_type','manual')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');

        $amount_collected_online   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->where('payment_type','online')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
       // dd($payments);
        /*$allFinanceFees      =  FinanceFee::where([
            'status'            =>  'active',
            'acc_session_id'    =>  $this->currentSessionId
        ])->get();*/
        $allFinanceFees     =   DB::table('finance_fees as ff')
                                ->join('finance_fees_types as fft','ff.fees_type','=','fft.id')
                                ->where([
                                    'ff.status'            =>  'active',
                                    'ff.acc_session_id'    =>  $this->currentSessionId,
                                    'ff.deleted_at'         =>  null,
                                    'fft.deleted_at'         =>  null,
                                ])
                                ->select('ff.*','fft.fees_type as fees_type_name')
                                ->get();
//        dd($allFinanceFees);
        $allFeesType    =  $this->model->all();
        foreach ($allFeesType as $key=>$type){
           /* $feesTypeTotal   =   DB::table('finance_fees_types as fft')
                ->join('finance_fees as ff','fft.id','=','ff.fees_type')
                ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                ->where([
                    'fft.id'    =>  $type->id,
                    'fip.status' => "active",
                    'fft.deleted_at'    =>  null,
                    'ff.deleted_at'    =>  null,
                    'fi.deleted_at'    =>  null,
                    'fip.deleted_at'    =>  null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->sum('paid_amount');*/

            $feesTypeTotal = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');

            $feesTypeCash = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.payment_type' => "manual",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');
            $feesTypeOnline = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.payment_type' => "online",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');

            $allFeesType[$key]->tot_paid    =   $feesTypeTotal;
            $allFeesType[$key]->cash_paid    =   $feesTypeCash;
            $allFeesType[$key]->online_paid    =   $feesTypeOnline;
//           dd($feesTypeTotal);
        }
        $allFinanceFeesItems =  FinanceFeeItem::all();
        $allFinanceFeesTax   =  FinanceFeeTax::all();
     //   dd($allFeesType);
        $classes = MyHelper::academic('classes',$this->currentSessionId);
//             dd($classes);
        $sections =  MyHelper::academic('sections',$this->currentSessionId);
        $allFinanceAccount   =  FinanceAccount::where('status','=','active')->orderBy('account_name','ASC')->get();

        $data   =   [
            'allFinanceFees'    =>  $allFinanceFees,
            'allFeesType'       =>  $allFeesType,
            'allFinanceFeesItems'   =>  $allFinanceFeesItems,
            'allFinanceFeesTax'     =>  $allFinanceFeesTax,
            'payments'              =>  $payments,
            'date_from'     =>  $date_from,
            'date_till'     =>  $date_till,
            'amount_collected'  =>  $amount_collected,
            'amount_collected_cash' =>  $amount_collected_cash,
            'amount_collected_online'   =>  $amount_collected_online,
            'classes'   =>  $classes,
            'paymentMethod'   =>  $paymentMethod,
            'allFinanceAccount' =>  $allFinanceAccount,
            'sections'  =>  $sections
        ];
       // dd($data);
        return view('finance.dashboard_new',$data);
    }

    public function retrieveFiananceSummary(){
        // start today
        $tod_cash   =   FinanceInvoicePayment::where([
            'payment_type'  =>  "manual",
            'payment_method'  =>  "cash"
        ])
            ->whereDate('payment_date',Carbon::today())
            ->sum('paid_amount');
        $tod_debit_card   =   FinanceInvoicePayment::where([
            'payment_type'  =>  "manual",
            'payment_method'  =>  "debit_card"
        ])
            ->whereDate('payment_date',Carbon::today())
            ->sum('paid_amount');
        $tod_credit_card   =   FinanceInvoicePayment::where([
            'payment_type'  =>  "manual",
            'payment_method'  =>  "credit_card"
        ])
            ->whereDate('payment_date',Carbon::today())
            ->sum('paid_amount');
        $tod_upi   =   FinanceInvoicePayment::where([
            'payment_type'  =>  "manual",
            'payment_method'  =>  "upi"
        ])
            ->whereDate('payment_date',Carbon::today())
            ->sum('paid_amount');
        $tod_online   =   FinanceInvoicePayment::where([
            'payment_type'  =>  "online",
            'payment_method'  =>  "online"
        ])
            ->whereDate('payment_date',Carbon::today())
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
        // end today

        //start week
        $now = Carbon::now();
        $weekStartDate = $now->startOfWeek()->format('Y-m-d H:i');
        $weekEndDate = $now->endOfWeek()->format('Y-m-d H:i');
        $week_cash  =   FinanceInvoicePayment::where([
            'payment_type'  =>  "manual",
            'payment_method'  =>  "cash"
        ])
            ->whereBetween('payment_date',[$weekStartDate,$weekEndDate])
            ->sum('paid_amount');
        $week_credit_card  =   FinanceInvoicePayment::whereBetween('payment_date',[$weekStartDate,$weekEndDate])
            ->where([
            'payment_type'  =>  "manual",
            'payment_method'=>"credit_card"
        ])
            ->sum('paid_amount');
        $week_debit_card  =   FinanceInvoicePayment::whereBetween('payment_date',[$weekStartDate,$weekEndDate])
            ->where([
                'payment_type'  =>  "manual",
                'payment_method'=>"debit_card"
            ])
            ->sum('paid_amount');
        $week_upi  =   FinanceInvoicePayment::whereBetween('payment_date',[$weekStartDate,$weekEndDate])
            ->where([
                'payment_type'  =>  "manual",
                'payment_method'=>"upi"
            ])

            ->sum('paid_amount');
//            ->sum('paid_amount');
        $week_billdesk  =   FinanceInvoicePayment::where([
            'payment_type'  =>  "online",
        ])
            ->where('payment_method',"online")
            ->whereBetween('payment_date',[$weekStartDate,$weekEndDate])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
//        dd($weekStartDate,$weekEndDate,$week_cash,$week_credit_card,$week_debit_card,$week_upi,$week_billdesk);
        //end week
//        start month
        $now = Carbon::now();
        $monthStartDate = $now->startOfMonth()->format('Y-m-d H:i');
        $monthEndDate = $now->endOfMonth()->format('Y-m-d H:i');
        $month_cash  =   FinanceInvoicePayment::where([
            'payment_type'  =>  "manual",
            'payment_method'  =>  "cash"
        ])
            ->whereBetween('payment_date',[$monthStartDate,$monthEndDate])
            ->sum('paid_amount');
        $month_credit_card  =   FinanceInvoicePayment::whereBetween('payment_date',[$monthStartDate,$monthEndDate])
            ->where([
                'payment_type'  =>  "manual",
                'payment_method'=>"credit_card"
            ])
            ->sum('paid_amount');
        $month_debit_card  =   FinanceInvoicePayment::whereBetween('payment_date',[$monthStartDate,$monthEndDate])
            ->where([
                'payment_type'  =>  "manual",
                'payment_method'=>"debit_card"
            ])
            ->sum('paid_amount');
        $month_upi  =   FinanceInvoicePayment::whereBetween('payment_date',[$monthStartDate,$monthEndDate])
            ->where([
                'payment_type'  =>  "manual",
                'payment_method'=>"upi"
            ])

            ->sum('paid_amount');
//            ->sum('paid_amount');
        $month_billdesk  =   FinanceInvoicePayment::where([
            'payment_type'  =>  "online",
        ])
            ->where('payment_method',"online")
            ->whereBetween('payment_date',[$monthStartDate,$monthEndDate])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
//        end month
        //start all
        $all_cash  =   FinanceInvoicePayment::where([
            'payment_type'  =>  "manual",
            'payment_method'  =>  "cash",
        ])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
        $all_credit_card  =   FinanceInvoicePayment::where([
                'payment_type'  =>  "manual",
                'payment_method'=>"credit_card"
            ])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
        $all_debit_card  =   FinanceInvoicePayment::where([
                'payment_type'  =>  "manual",
                'payment_method'=>"debit_card"
            ])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
        $all_upi  =   FinanceInvoicePayment::where([
                'payment_type'  =>  "manual",
                'payment_method'=>"upi"
            ])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
//            ->sum('paid_amount');
        $all_billdesk  =   FinanceInvoicePayment::where([
            'payment_type'  =>  "online",
        ])
            ->where('payment_method',"online")
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
        //end all
        return response()->json([
            'tod_cash'  =>  $tod_cash,
            'tod_debit_card'  =>  $tod_debit_card,
            'tod_credit_card'  =>  $tod_credit_card,
            'tod_upi'  =>  $tod_upi,
            'tod_online'  =>  $tod_online,
            'week_cash'  =>  $week_cash,
            'week_online'  =>  $week_credit_card+$week_debit_card+$week_upi+$week_billdesk,
            'month_cash'  =>  $month_cash,
            'month_online'  =>  $month_credit_card+$month_debit_card+$month_upi+$month_billdesk,
            'total_cash'  =>  $all_cash,
            'total_online'  =>  $all_credit_card+$all_debit_card+$all_upi+$all_billdesk,
            'total'  =>  $all_cash+$all_credit_card+$all_debit_card+$all_upi+$all_billdesk,
        ]);
        //dd($tod_cash);
    }

    public function retrieveFinanceSummaryTotals(){
        $grandInvoiceAmount         = 0;
        $grandInvoiceAmountReceived = 0;
       /* $allInvoices = FinanceInvoice::where([
            'status' => 'active',
        ])->get();*/
        $allInvoices    =   DB::table('finance_fees as ff')
            ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
            ->where([
                'ff.deleted_at'  =>  null,
                'fi.deleted_at'  =>  null,
                'ff.acc_session_id'  =>  $this->currentSessionId,
            ])
            ->orderBy('ff.invoice_date',"DESC")
//                            ->select('*')
            ->get();
        foreach ($allInvoices as $singIn) {
            $invoice_tot = MyHelper::getInvoiceTotal(Hashids::encode($singIn->id));
            $invoice_tot_paid = MyHelper::getInvoicePaymentAmount(Hashids::encode($singIn->id));
            $grandInvoiceAmount += $invoice_tot;
            $grandInvoiceAmountReceived += $invoice_tot_paid;
        }
        return response()->json([
            'status'    =>  "success",
            'grandInvoiceAmount'    =>  $grandInvoiceAmount,
            'grandInvoiceAmountReceived'    =>  $grandInvoiceAmountReceived,
            'grandInvoiceAmountUnpaid'  =>  $grandInvoiceAmount-$grandInvoiceAmountReceived,
        ]);
    }

    public function paymentResponseCallbackFromAtom(Request $request){
//        dd($request);
        /*$response   =   BilldeskTransaction::findOrFail(334);
        $response->response_msg =   $request->MerchantTxnID;
        $response->update();*/
        if($request->MerchantTxnID){
            $findBilldeskTransaction    =   BilldeskTransaction::findOrFail($request->MerchantTxnID);
            if ($findBilldeskTransaction->payment_status=="pending"||$findBilldeskTransaction->payment_status=="FAILED"||$findBilldeskTransaction->payment_status=="F"){
//            if ($findBilldeskTransaction->payment_status=="pending"){
                $findBilldeskTransaction->response_msg          =   $request;
                $findBilldeskTransaction->payment_status        =   $request->VERIFIED;
                $findBilldeskTransaction->closed_on             = $request->TxnDate;
                $findBilldeskTransaction->auth_status           = $request->VERIFIED;
                $findBilldeskTransaction->BankReferenceNo       = $request->BID;
                $findBilldeskTransaction->TxnReferenceNo        = $request->AtomTxnId;
                $findBilldeskTransaction->TxnAmount             = $request->AMT;
                $findBilldeskTransaction->BankID                = $request->BankName;
                $findBilldeskTransaction->update();
                if ($request->VERIFIED=="SUCCESS"){
                    if ($findBilldeskTransaction->pay_type == "invoice") {
                        $invoice = FinanceInvoice::findOrFail($findBilldeskTransaction->pay_type_id, ['id','invoice_id', 'fees_id', 'tot_paid_amount']);
                        $invoice->tot_paid_amount = $request->AMT;
//                        $invoice->tot_paid_amount = $invoice->tot_paid_amount + $request->AMT;
                        $invoice->update();
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id        = $findBilldeskTransaction->pay_type_id;
                        $savePayment->paid_amount       = $request->AMT;
                        $savePayment->payment_type      = "online";
                        $savePayment->payment_method    = "online";
                        $savePayment->transaction_id    = $request->AtomTxnId;
                        $savePayment->payment_date      = Carbon::parse($request->TxnDate)->format('Y-m-d H:i:s');
                        $savePayment->paid_by           = "online";
                        if ($this->account_no <> null) {
                            $savePayment->account_id = $this->account_no;
                        }
                        if ($findBilldeskTransaction->auth_id) {
                            $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                        }

                        if ($savePayment->save()) {
                            /*return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount for Invoice no: $invoice->invoice_id  is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");*/

                            //echo "Success";
                        } else {
                        }
                    }
                    elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                        //dd('aa');
                        $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                        foreach ($invoices as $sin_inv) {
                            $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id', 'tot_paid_amount','tot_amount']);

                            if (!FinanceInvoicePayment::where([
                                'invoice_id'    =>  $sin_inv->invoice_id,
                                'transaction_id'    =>  $request->AtomTxnId
                            ])->exists()) {
                                $savePayment = new FinanceInvoicePayment();
                                $savePayment->invoice_id = $sin_inv->invoice_id;
                                $savePayment->paid_amount = $invoice->tot_amount;
//                            $savePayment->paid_amount   = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                                $savePayment->payment_type = "online";
                                $savePayment->payment_method = "online";
                                $savePayment->transaction_id = $request->AtomTxnId;
                                $savePayment->payment_date = Carbon::parse($request->TxnDate)->format('Y-m-d H:i:s');
                                $savePayment->paid_by = "online";
                                if ($this->account_no <> null) {
                                    $savePayment->account_id = $this->account_no;
                                }
                                if ($findBilldeskTransaction->auth_id) {
                                    $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                                }
                                $savePayment->save();
                                $invoice->tot_paid_amount = $invoice->tot_amount;
                                $invoice->update();
                            }
                        }
//                    dd($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment->status = "paid";
                        $update_multi_payment->update();
//                    dd('zz1');
//                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                    }
                    else {
                    }
                }
            }
        }
    }

    public function deleteFinanceFees(Request $request){
//        dd($request->all());
        DB::beginTransaction();
        try {
            $fees_id    =   Hashids::decode($request->fees_id)[0];
            if (!FinanceInvoice::where('fees_id',$fees_id)->exists()){
                FinanceFee::destroy($fees_id);
                DB::commit();
                return response()->json([
                    'status'    =>  'success',
                    'message' =>  "Fees deleted successfully."
                ]);
            }
            else{
                //check paid invoices

                $invoiceCheck   =   FinanceInvoice::where('tot_paid_amount','>',0)->where('fees_id',$fees_id)->get();
                if ($invoiceCheck->count()>0) {
                    // show paid invoice student unique id
                    $users = [];
                    foreach ($invoiceCheck as $inv) {
                        $unique_id = Login::where([
                            'user_type' => $inv->type,
                            'user_id' => $inv->type_id,
                        ])->first()->unique_id;
                        $check = array_search($unique_id, array_column($users, 'unique_id'));
//                    dd($check);
                        if ($check == false) {
                            $usr = [
                                'name' => '',
                                'unique_id' => $unique_id,
                                'invoice_id' => $inv->invoice_id,
                            ];
                            $users[] = (object)$usr;
                        }
                    }
//                    dd($invoiceCheck->count(),$users);
                    return response()->json([
                        'status'    =>  'exists',
                        'message' =>  (object)$users
                    ]);
                }
                else{
                    // single invoice not paid delete
                    FinanceInvoice::where('fees_id',$fees_id)->delete();
                    FinanceFee::findOrFail($fees_id)->delete();
//                    dd('delete');
                    DB::commit();
                    return response()->json([
                        'status'    =>  'success',
                        'message' =>  "Fees and unpaid invoices deleted successfully."
                    ]);
                }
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

    public function paymentRequestAndroid(Request $request){
//        dd($request->i_no);
        DB::beginTransaction();
        try {
            $request_data   =   "";
            $payment_gateway    =   MyHelper::getPaymentGateway();
//            dd($payment_gateway);
            if($payment_gateway->online_payment==0){
                return response()->json([
                    'status'    =>  'error',
                    'message'      =>  "Online Payment is Disable"
                ],400);
            }


            $invoice_no = $request->i_no;
            $invoice = FinanceInvoice::where([
                'invoice_id' => $invoice_no,
                'status' => "active"
            ])->first();
            if ($invoice) {

                //
                $datastring =   "";
                $data = [
                    'txnscamt' => 0,
                    'merchantId' => "",
                    'password' => "",
                    'prodid' => "",
                    'txncurr' => "",
                    'clientcode' => "",
                    'custacc' => "",
                    'channelid' => "",
                    'amt' => "",
                    'txnid' => "",
                    'date' => "",
                    'signature_request' => "",
                    'signature_response' => "",
                    'enc_request' => "",
                    'salt_request' => "",
                    'enc_response' => "",
                    'salt_response' => "",
                    'discriminator' => "",
                    'isLive' => false,
                    'customerName' => "",
                    'customerMobileNo' => "",
                    'email' =>  "",
                    'optionalUdf9' => "",
                    'mprod' => "",
                    'ttype' => "",

                    //'payment_gateway'   =>  $payment_gateway->type
                ];
                //
                //
                $federal    =
                    [
                        "features"=> [
                            "enableAbortResponse"=> true,
                            "enableExpressPay"=> true,
                            "enableInstrumentDeRegistration"=> true,
                            "enableMerTxnDetails"=> true,
                        ],
                        "consumerData"=> [
//                            "deviceId"=> "ANDROIDSH2",   //supported values "ANDROIDSH1" or "ANDROIDSH2" for Android, supported values "iOSSH1" or "iOSSH2" for iOS and supported values
                            "token"=>"",
                            "paymentMode"=> "",
                            "merchantLogoUrl"=>
                                "", //provided merchant logo will be displayed
                            "merchantId"=> "",
                            "currency"=> "",
                            "consumerId"=> "",
                            "consumerMobileNo"=> "",
                            "consumerEmailId"=> "",
                            "txnId"=> "", //Unique merchant transaction ID
                            "items"=> [
                                ["itemId"=> "", "amount"=> "0", "comAmt"=> "0"]
                            ],
                            "customStyle"=> [
                                "PRIMARY_COLOR_CODE"=>
                                    "#45beaa", //merchant primary color code
                                "SECONDARY_COLOR_CODE"=>
                                    "#FFFFFF", //provide merchant"s suitable color code
                                "BUTTON_COLOR_CODE_1"=>
                                    "#2d8c8c", //merchant"s button background color code
                                "BUTTON_COLOR_CODE_2"=>
                                    "#FFFFFF" //provide merchant"s suitable color code for button text
                            ]
                        ]

                ];
                $payload1 = [
                    "checksum_key"  =>  "",
                    "mercid" => "", // your merchantid given by billdesk
                    "orderid" => "", // must be unique for every request
                    "amount" => "",
                    "order_date" => "",
                    "currency" => "356", // for INR
                    "ru" => \route('response-ru-billdesk'), // your callback url where response willbe post
                    "additional_info" => [
                        "additional_info1" => 'q34324',
                        "additional_info2" => 'dsaasaasd',
                    ],
                    "itemcode" => "DIRECT",
                    "device" => [
                        "init_channel" => "internet",
                        "ip" => $_SERVER['REMOTE_ADDR'], // your device ip address

                        "accept_header" => "text/html",
                        "user_agent"=> "Mozilla/5.0(WindowsNT10.0;WOW64;rv:51.0)Gecko/20100101 Firefox/51.0",
                        "fingerprintid"=>"61b12c18b5d0cf901be34a23ca64bb19",
                        "browser_tz"=>"-330",
                        "browser_color_depth"=>"32",
                        "browser_java_enabled"=>"false",
                        "browser_screen_height"=>"601",
                        "browser_screen_width"=>"657",
                        "browser_language"=>"en-US",
                        "browser_javascript_enabled"=>"true"
                    ]
                ];
                $billdesk_data_new  =   [
                    'authorization_token'   => "",
                    'bdorderid'=> "",
                    'merchantId'=> "",
                    'returnUrl'=>"",
                    'BD-Traceid'=> "",
                    'BD-Timestamp'=> "",
                    'curl_payload'   =>   "",
                    'type'  =>"",
                    'webview_url'   =>   "",
                ];
                $param = [
                    "merchant_key" => "",
                    "salt" => "",
                    "env"  => "",
                    'amount' => "",
                    'txnid' => "",
                    "firstname" => "",
                    "email" => "",
                    "phone" => "",
                    "productinfo" => "",
                    "access_key" =>"",
                    "status" => "",
                ];
                //


//            dd('if');
                $my_inv = FinanceInvoice::findOrFail($invoice->id, ['invoice_id', 'type', 'type_id','tot_amount']);
                $amt = $my_inv->tot_amount;
                $thisURL = "android";
           //  $thisURL = 'response/easebuzz/s2s';
                //invoice applicable unique_id
                $user_unique_id = MyHelper::retrieveUniqueId($my_inv->type, $my_inv->type_id);
                //
                $check = false;
                //check payment

                $invoice_tot = MyHelper::getInvoiceTotal(Hashids::encode($invoice->id));
                $invoice_tot_paid = MyHelper::getInvoicePaymentAmount(Hashids::encode($invoice->id));
                $remainingAmount = $invoice_tot - $invoice_tot_paid;
                if ($remainingAmount >= $amt) {
                    $fees_detail = FinanceFee::findOrFail(FinanceInvoice::findOrFail($invoice->id, array('fees_id'))->fees_id);
                    if ($fees_detail->partial_payment == 1) {
                        $check = true;
                    } else if ($fees_detail->partial_payment == 0) {
                        if ($remainingAmount == $amt) {
                            $check = true;
                        } else {
                            return response()->json([
                                'status' => 'error',
                                'message' => 'Partial Payment Unavailable'
                            ]);
                        }
                    } else {
                    }
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Payment amount cant be greater then remaining amount'
                    ]);
                }

                //end check payment

                if ($check) {
                    $email = '';
                    $mobile_no = '';

                    $myInvoice = FinanceInvoice::findOrFail($invoice->id);
                    if ($myInvoice->type == "student") {
                        $student = AdmittedStudent::findOrFail($myInvoice->type_id);
                        if ($student->parent_id <> null) {
                            $parent = ParentGuardian::findOrFail($student->parent_id);
                            if ($parent) {
                                if ($parent->mobile <> null) {
                                    $mobile_no = $parent->mobile;
                                }
                                if ($parent->email <> null) {
                                    $email = $parent->email;
                                }
                            }
                        }
                    }
                    if ($email==""){
                        $email  =   "institute@gmail.com";
                    }
                    $newTrans = new BilldeskTransaction;
                    $newTrans->pay_type = 'invoice';
                    $newTrans->pay_type_id = $invoice->id;
                    $newTrans->auth_id = Login::where([
                        'user_type' => 'parent',
                        'user_id' => $parent->id
                    ])->pluck('id')->first();
                    $newTrans->initiated_on = Carbon::now();
                    $newTrans->save(); //

                    if($payment_gateway->type=="atom") {
                        //atom start
                        $atomDetails = AtomPayment::atomDetailsNew();
//                dd($atomDetails);


                        $data = [
                            'txnscamt' => 0,
                            'merchantId' => $atomDetails->login,
                            'password' => $atomDetails->password,
                            'prodid' => $atomDetails->product_id,
                            'txncurr' => "INR",
                            'clientcode' => urlencode(base64_encode($atomDetails->custAccNo)),
                            'custacc' => $atomDetails->custAccNo,
                            'channelid' => "INT",
                            'amt' => (string)$amt,
                            'txnid' => (string)$newTrans->id,
                            'date' => date('Y-m-d H:i:s'),
                            'signature_request' => $atomDetails->signature_request,
                            'signature_response' => $atomDetails->signature_response,
                            'enc_request' => $atomDetails->encRequestKey,
                            'salt_request' => $atomDetails->encRequestKey,
                            'enc_response' => $atomDetails->decResponseKey,
                            'salt_response' => $atomDetails->decResponseKey,
                            'discriminator' => "NB",
                            'isLive' => $atomDetails->isLive,
                            'customerName' => $user_unique_id,
                            'customerMobileNo' => $mobile_no,
                            'email' => $email,
                            'optionalUdf9' => $my_inv->invoice_id,
                            'mprod' => "",
                            'ttype' => "",

                            //'payment_gateway'   =>  $payment_gateway->type
                        ];
                    }
                    elseif($payment_gateway->type=="federal"){
                        $path = storage_path() . "/json/federal.json";
                        $mer_array = json_decode(file_get_contents($path), true);
                        $fed_data   =   [
                            "marchantId" => $mer_array['merchantCode'],
                            "salt" => $mer_array['salt'],
//                            "txnId" => "101",
                            "txnId" => (string)$newTrans->id,
                            "amount" => (string)$amt,
                            "currencycode" => "INR",
                            "schemecode" => $mer_array['merchantSchemeCode'],
                            "consumerId" => "c111799",
                            "mobileNumber" => $mobile_no,
                            "email" => $email,
                            "customerName" => "$user_unique_id",
                            "accNo" => null,
                            "accountName" => null,
                            "ifscCode" => null,
                            "accountType" => null,
                            "aadharNumber" => null,
                            "debitStartDate" => null,
                            "debitEndDate" => null,
                            "maxAmount" => null,
                            "amountType" => null,
                            "frequency" => null,
                            "cardNumber" => null,
                            "expMonth" => null,
                            "expYear" => null,
                            "cvvCode" => null,
                        ];
                        $request->merge($fed_data);
//                        dd($request->all());
                        /*if($mer_array['typeOfPayment'] == "TEST")
                        {
                            $request->amount = 1;
                        }

                        if($mer_array['enableEmandate'] == 1 && $mer_array['enableSIDetailsAtMerchantEnd'] == 1){
                            $request->debitStartDate = date('d-m-Y');
                            $request->debitEndDate = date('d-m-Y', strtotime($request->debitStartDate ));
                        }

                        if($mer_array['enableEmandate'] == 1){
                            $amt = $request->amount;
                            $request->maxAmount = $amt *2;
                        }*/
                        $datastring = $request->marchantId . "|" . $request->txnId . "|" . $request->amount . "|" . "|" . $request->consumerId . "|" . $request->mobileNumber . "|" . $request->email . "||||||||||" . $request->salt;

                        /*if($mer_array['enableEmandate'] == 1){
                            $datastring = $request->marchantId . "|" . $request->txnId . "|" . $request->amount . "|" . "|" . $request->consumerId . "|" . $request->mobileNumber . "|" . $request->email . "||||||||||" . $request->salt;
                        }
                        if($mer_array['enableEmandate'] == 1 && $mer_array['enableSIDetailsAtMerchantEnd'] == 1 )
                        {
                            $datastring = $request->marchantId."|".$request->txnId."|".$request->amount."|".$request->accNo."|".$request->consumerId."|".$request->mobileNumber."|".$request->email."|".$request->debitStartDate."|".$request->debitEndDate."|".$request->maxAmount."|".$request->amountType."|".$request->frequency."|".$request->cardNumber."|".$request->expMonth."|".$request->expYear."|".$request->cvvCode."|".$request->salt;
                        }*/
//                        dd($datastring);
//                        dd($fed_data,$datastring);
                        $hashVal = hash('sha512', $datastring);


                        $federal    =
                            [
                                "features"=> [
                                    "enableAbortResponse"=> true,
                                    "enableExpressPay"=> true,
                                    "enableInstrumentDeRegistration"=> true,
                                    "enableMerTxnDetails"=> true,
                                ],
                                "consumerData"=> [
//                                    "deviceId"=> "ANDROIDSH2",   //supported values "ANDROIDSH1" or "ANDROIDSH2" for Android, supported values "iOSSH1" or "iOSSH2" for iOS and supported values
                                    "token"=>$hashVal,
                                    "paymentMode"=> "all",
                                    "merchantLogoUrl"=>
                                        "https://www.paynimo.com/CompanyDocs/company-logo-vertical.png", //provided merchant logo will be displayed
                                    "merchantId"=> $request->marchantId,
                                    "currency"=> "INR",
                                    "consumerId"=> $request->consumerId,
                                    "consumerMobileNo"=> $request->mobileNumber,
                                    "consumerEmailId"=> $request->email,
                                    "txnId"=> $request->txnId, //Unique merchant transaction ID
                                    "items"=> [
                                        ["itemId"=> "first", "amount"=> $request->amount, "comAmt"=> "0"]
                                    ],
                                    "customStyle"=> [
                                        "PRIMARY_COLOR_CODE"=>
                                            "#45beaa", //merchant primary color code
                                        "SECONDARY_COLOR_CODE"=>
                                            "#FFFFFF", //provide merchant"s suitable color code
                                        "BUTTON_COLOR_CODE_1"=>
                                            "#2d8c8c", //merchant"s button background color code
                                        "BUTTON_COLOR_CODE_2"=>
                                            "#FFFFFF" //provide merchant"s suitable color code for button text
                                    ]
                                ]

                            ];
//                        dd($datastring,$federal);
                    }
                    elseif($payment_gateway->type=="billdesk"){
                        $billdeskDetails = Billdesk::billdeskDetails();
                        $headers = ["alg" => "HS256", "clientid" => $billdeskDetails->client_id]; // clientid given by billdesk

                        $dateTime= new \DateTime('now',new \DateTimeZone('Asia/Kolkata'));
                        $formattedDateTime= $dateTime->format('Y-m-d\TH:i:sP');

                        $order_date= $formattedDateTime;

                        $amount=(string)$amt;

                        $payload = [
                            "checksum_key"  =>  $billdeskDetails->checksum_key,
                            "mercid" => $billdeskDetails->merchant_id, // your merchantid given by billdesk
                            "orderid" => (string)$newTrans->id, // must be unique for every request
                            "amount" => $amount,
                            "order_date" => $order_date,
                            "currency" => "356", // for INR
                            "ru" => \route('response-ru-billdesk-mobile'), // your callback url where response willbe post
                            "additional_info" => [
                                "additional_info1" => 'q34324',
                                "additional_info2" => 'dsaasaasd',
                            ],
                            "itemcode" => "DIRECT",
                            "device" => [
                                "init_channel" => "internet",
                                "ip" => $_SERVER['REMOTE_ADDR'], // your device ip address

                                "accept_header" => "text/html",
                                "user_agent"=> "Mozilla/5.0(WindowsNT10.0;WOW64;rv:51.0)Gecko/20100101 Firefox/51.0",
                                "fingerprintid"=>"61b12c18b5d0cf901be34a23ca64bb19",
                                "browser_tz"=>"-330",
                                "browser_color_depth"=>"32",
                                "browser_java_enabled"=>"false",
                                "browser_screen_height"=>"601",
                                "browser_screen_width"=>"657",
                                "browser_language"=>"en-US",
                                "browser_javascript_enabled"=>"true"
                            ]
                        ];

                        $curl_payload = JWT::encode($payload, $billdeskDetails->checksum_key,"HS256",null,$headers); // you should use Firebase/JWT library to encrypt the response

//                        $ch = curl_init( 'https://uat1.billdesk.com/u2/payments/ve1_2/orders/create');
                        $ch = curl_init( 'https://api.billdesk.com/payments/ve1_2/orders/create');

                        $tracid=rand(11111111,99999999);

                        $bd_timestamp   =   Carbon::now()->format('YmdHis');
                        $ch_headers = array(
                            "Content-Type: application/jose",
                            "accept: application/jose",
                            "BD-Traceid:".$tracid,
                            "BD-Timestamp:".$bd_timestamp,
//                            "BD-Timestamp: 20200817132207"
                        );
                        curl_setopt( $ch, CURLOPT_HTTPHEADER, $ch_headers);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt( $ch, CURLOPT_POSTFIELDS, $curl_payload);
                        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );

                        $result = curl_exec($ch);
//                    dd($result);

                        curl_close($ch);




                        /*****************************************/
                        // Billdesk Response
                        /*****************************************/
                        $dataBill   =   [];
                        $launch_billdesk = false;
                        try{
                            $result_decoded =JWT::decode($result,new Key($billdeskDetails->checksum_key, 'HS256'));
//                        dd($result_decoded);

                            $result_array = (array) $result_decoded;

                            if($result_decoded->status == 'ACTIVE') {
                                $bdorderid= $result_decoded->bdorderid;
                                $autharray= $result_decoded->links[1];



                                $headersArray= $autharray->headers;
                                $authorization_token=$headersArray->authorization;

                                $dataBill['authorization_token']= $authorization_token;
                                $dataBill['bdorderid']= $bdorderid;
                                $dataBill['merchantId']= $billdeskDetails->merchant_id;
                                $dataBill['returnUrl']= \route('response-ru-billdesk-mobile');
                                $dataBill['BD-Traceid']= $tracid;
                                $dataBill['BD-Timestamp']= $bd_timestamp;
                                $dataBill['curl_payload']   =   $curl_payload;
                                $dataBill['type']   =   "webview";
                                $data_query = array(
                                    'merchantId' => $dataBill['merchantId'],
                                    'bdorderid' => $dataBill['bdorderid'],
                                    'authorization_token' => $dataBill['authorization_token'],
                                    'returnUrl' => $dataBill['returnUrl'],
                                );
//                                http_build_query($data_query);
                                $dataBill['webview_url']   =   \route('billdesk-webview-page',[http_build_query($data_query)]);
                                $request_data   =   "bd_order_id-".$bdorderid."Order_id-".$newTrans->id."order_date-".$order_date."Amount-".$amount."Traceid-".$tracid."bd_timestamp-".$bd_timestamp;

                                /*$findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
//                            $findBilldeskTransaction->request_msg = $payload;
                                $findBilldeskTransaction->url = $thisURL;
                                $findBilldeskTransaction->update();*/
                                $billdesk_data_new  =  $dataBill;

                                // lauching billdesk payment page
                                /*DB::commit();
                                return response()->json([
                                    'status' => 'success',
                                    'billdesk_data'  =>  $data
                                ]);*/



                            } else { // Response error
                                return response()->json([
                                    'status'    =>  'error',
                                    'message'   =>  "else",
                                    'result_decoded'    =>  $result_decoded
                                ],400);
//                                dd($result_decoded);
                            }

                        } catch (\Exception $e) {
                            return response()->json([
                                'status'    =>  'error',
                                'message'   =>  $e->getMessage(),
                            ],400);
//                            dd($e->getMessage());
                        }
//                    dd($payload,$headers);

                    }
                    elseif ($payment_gateway->type=="easebuzz") {
                        // start 9156
                        $easebuzzDetails = EasebuzzPayment::EasebuzzDetails();
                        $key = $easebuzzDetails->merchant_key;
                        $salt = $easebuzzDetails->salt;
                        $env = $easebuzzDetails->env;
                        $thisURL = \route('response-easebuzz',['tx' => $newTrans->id]);
                        $FinanceFees = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                            ->where(['fi.id' => $invoice->id])
                            ->first(['finance_fees.account_id']);

                        if($FinanceFees){
                            $FinanceAccount = FinanceAccount::findOrFail($FinanceFees->account_id);
                        }
                        $data = array(
                            "key" => $key,
                            "salt" => $salt,
                            "env"  => $env,
                            "amount" => (string)$amt,
                            'txnid' => (string)$newTrans->id,
                            "firstname" => "user",
                            "email" => $email,
                            "phone" => $mobile_no,
                            "productinfo" => "Mobile",
                            "furl" => \route('response-easebuzz',['tx' => $newTrans->id]),
                            "surl" => \route('response-easebuzz',['tx' => $newTrans->id]),
                            'split_payments' => json_encode(array(
                                $FinanceAccount->split_label => $amt
                            ))
                        );
                        $payebz = new PayWithEasebuzzLib($key, $salt, $env);
                        $result = $payebz->initiatePaymentAPI($data, false);
                        if($result){
                            $result = json_decode($result);
                        }

                        $param = array(
                            "key" => $key,
                            "salt" => $salt,
                            "env"  => $env,
                            "amount" => (string)$amt,
                            'txnid' => (string)$newTrans->id,
                            "firstname" => "user",
                            "email" => $email,
                            "phone" => $mobile_no,
                            "productinfo" => "Mobile",
                            "access_key" => $result->access_key,
                            "status" => $result->status,
                            "furl" => \route('response-easebuzz',['tx' => $newTrans->id]),
                            "surl" => \route('response-easebuzz',['tx' => $newTrans->id]),
                            'split_payments' => json_encode(array(
                                $FinanceAccount->split_label => $amt
                            ))
                        );
                    }


                    /*$data = [
                        'txnscamt' => 0,
                        'merchantId' => $atomDetails->login,
                        'password' => $atomDetails->password,
                        'prodid' => $atomDetails->product_id,
                        'txncurr' => $atomDetails->txn_currency,
                        'clientcode' => urlencode(base64_encode($atomDetails->clientcode)),
                        'custacc' => $atomDetails->custacc,
                        'channelid' => $atomDetails->channelid,
                        'amt' => $amt,
                        'txnid' => $newTrans->id,
                        'date' => date('Y-m-d H:i:s'),
                        'signature_request' => $atomDetails->encHashKey,
                        'signature_response' => $atomDetails->decHashKey,
                        'enc_request' => $atomDetails->encKey,
                        'salt_request' => $atomDetails->saltKey,
                        'salt_response' => $atomDetails->decSaltKey,
                        'enc_response' => $atomDetails->decKey,
                        'discriminator' => $atomDetails->discriminator,
                        'isLive' => $atomDetails->isLive,
                        'customerName' => $user_unique_id,
                        'customerMobileNo' => $mobile_no,
                        'optionalUdf9' => $my_inv->invoice_id,
                        'mprod' => $atomDetails->mprod,
                        'ttype' => $atomDetails->transfer_type,
                        'email' =>  $email
                    ];*/
                    $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
                    $findBilldeskTransaction->request_msg = $request_data;
                    $findBilldeskTransaction->url =  $thisURL;
                    $findBilldeskTransaction->update();

                    DB::commit();
                    return response()->json([
                        'status'    =>  'success',
                        'message'   =>  "Online pay initiated",
                        'payment_gateway'   =>  $payment_gateway->type,
                        'data'      =>  $data,
                        'federal'   =>  $federal,
                        'billdesk'  =>  $payload1,
                        'param'     =>  $param,
                        'billdesk_data_new' =>  $billdesk_data_new,
                        'datastring'    =>  ""
                    ],200);

                } else {
                    return response()->json([
                        'status'    =>  'error',
                        'message'   =>  "else",
                    ],400);
                }

            }
            else{
                return response()->json([
                    'status'    =>  'error',
                    'message'   =>  "Invalid Invoice No",
                ],400);
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error',
                'message'      =>  $e->getMessage()
            ],400);
        }
    }

    public function paymentRequestAndroidMulti(Request $request){
//        dd($request->i_no);
        DB::beginTransaction();
        try {
            $request_data   =   "";
            $payment_gateway    =   MyHelper::getPaymentGateway();
//            dd($payment_gateway);
            if($payment_gateway->online_payment==0){
                return response()->json([
                    'status'    =>  'error',
                    'message'      =>  "Online Payment is Disable"
                ],400);
            }


            $invoice_nos = $request->i_no;
            $invoices   =   explode(',',$invoice_nos);
//            dd($invoices);
            //
            $datastring = "";
            $data = [
                'txnscamt' => 0,
                'merchantId' => "",
                'password' => "",
                'prodid' => "",
                'txncurr' => "",
                'clientcode' => "",
                'custacc' => "",
                'channelid' => "",
                'amt' => "",
                'txnid' => "",
                'date' => "",
                'signature_request' => "",
                'signature_response' => "",
                'enc_request' => "",
                'salt_request' => "",
                'enc_response' => "",
                'salt_response' => "",
                'discriminator' => "",
                'isLive' => false,
                'customerName' => "",
                'customerMobileNo' => "",
                'email' => "",
                'optionalUdf9' => "",
                'mprod' => "",
                'ttype' => "",

                //'payment_gateway'   =>  $payment_gateway->type
            ];
            //
            //
            $federal =
                [
                    "features" => [
                        "enableAbortResponse" => true,
                        "enableExpressPay" => true,
                        "enableInstrumentDeRegistration" => true,
                        "enableMerTxnDetails" => true,
                    ],
                    "consumerData" => [
//                            "deviceId"=> "ANDROIDSH2",   //supported values "ANDROIDSH1" or "ANDROIDSH2" for Android, supported values "iOSSH1" or "iOSSH2" for iOS and supported values
                        "token" => "",
                        "paymentMode" => "",
                        "merchantLogoUrl" =>
                            "", //provided merchant logo will be displayed
                        "merchantId" => "",
                        "currency" => "",
                        "consumerId" => "",
                        "consumerMobileNo" => "",
                        "consumerEmailId" => "",
                        "txnId" => "", //Unique merchant transaction ID
                        "items" => [
                            ["itemId" => "", "amount" => "0", "comAmt" => "0"]
                        ],
                        "customStyle" => [
                            "PRIMARY_COLOR_CODE" =>
                                "#45beaa", //merchant primary color code
                            "SECONDARY_COLOR_CODE" =>
                                "#FFFFFF", //provide merchant"s suitable color code
                            "BUTTON_COLOR_CODE_1" =>
                                "#2d8c8c", //merchant"s button background color code
                            "BUTTON_COLOR_CODE_2" =>
                                "#FFFFFF" //provide merchant"s suitable color code for button text
                        ]
                    ]

                ];
            $payload1 = [
                "checksum_key" => "",
                "mercid" => "", // your merchantid given by billdesk
                "orderid" => "", // must be unique for every request
                "amount" => "",
                "order_date" => "",
                "currency" => "356", // for INR
                "ru" => \route('response-ru-billdesk'), // your callback url where response willbe post
                "additional_info" => [
                    "additional_info1" => 'q34324',
                    "additional_info2" => 'dsaasaasd',
                ],
                "itemcode" => "DIRECT",
                "device" => [
                    "init_channel" => "internet",
                    "ip" => $_SERVER['REMOTE_ADDR'], // your device ip address

                    "accept_header" => "text/html",
                    "user_agent" => "Mozilla/5.0(WindowsNT10.0;WOW64;rv:51.0)Gecko/20100101 Firefox/51.0",
                    "fingerprintid" => "61b12c18b5d0cf901be34a23ca64bb19",
                    "browser_tz" => "-330",
                    "browser_color_depth" => "32",
                    "browser_java_enabled" => "false",
                    "browser_screen_height" => "601",
                    "browser_screen_width" => "657",
                    "browser_language" => "en-US",
                    "browser_javascript_enabled" => "true"
                ]
            ];
            $billdesk_data_new = [
                'authorization_token' => "",
                'bdorderid' => "",
                'merchantId' => "",
                'returnUrl' => "",
                'BD-Traceid' => "",
                'BD-Timestamp' => "",
                'curl_payload' => "",
                'type' => "",
                'webview_url' => "",
            ];
            $param = [
                "merchant_key" => "",
                "salt" => "",
                "env"  => "",
                'amount' => "",
                'txnid' => "",
                "firstname" => "",
                "email" => "",
                "phone" => "",
                "productinfo" => "",
                "access_key" =>"",
                "status" => "",
            ];
            //
            $total  =   0;
            $SpitAmount = [];
            foreach ($invoices as $inv) {
                $invoice = FinanceInvoice::where([
                    'invoice_id' => $inv,
                    'status' => "active"
                ])->first();
                if ($invoice) {

//            dd('if');
                    $my_inv = FinanceInvoice::findOrFail($invoice->id, ['invoice_id', 'type', 'type_id', 'tot_amount']);
                    $amt = $my_inv->tot_amount;
                    $total  +=  $amt;
                    $thisURL = "android";

                    //invoice applicable unique_id
                    $user_unique_id = MyHelper::retrieveUniqueId($my_inv->type, $my_inv->type_id);
                    //
                    $check = false;
                    //check payment

                    $invoice_tot = MyHelper::getInvoiceTotal(Hashids::encode($invoice->id));
                    $invoice_tot_paid = MyHelper::getInvoicePaymentAmount(Hashids::encode($invoice->id));
                    $remainingAmount = $invoice_tot - $invoice_tot_paid;

                    if ($remainingAmount >= $amt) {
                        $fees_detail = FinanceFee::findOrFail(FinanceInvoice::findOrFail($invoice->id, array('fees_id'))->fees_id);
                        if ($fees_detail->partial_payment == 1) {
                            $check = true;
                        } else if ($fees_detail->partial_payment == 0) {
                            if ($remainingAmount == $amt) {
                                $check = true;
                            } else {
                                return response()->json([
                                    'status' => 'error',
                                    'message' => 'Partial Payment Unavailable'
                                ]);
                            }
                        } else {
                        }
                    } else {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Payment amount cant be greater then remaining amount'
                        ]);
                    }

                    //end check payment

                    if ($check) {
                        $email = '';
                        $mobile_no = '';

                        $myInvoice = FinanceInvoice::findOrFail($invoice->id);
                        if ($myInvoice->type == "student") {
                            $student = AdmittedStudent::findOrFail($myInvoice->type_id);
                            if ($student->parent_id <> null) {
                                $parent = ParentGuardian::findOrFail($student->parent_id);
                                if ($parent) {
                                    if ($parent->mobile <> null) {
                                        $mobile_no = $parent->mobile;
                                    }
                                    if ($parent->email <> null) {
                                        $email = $parent->email;
                                    }
                                }
                            }
                        }
                        if ($email == "") {
                            $email = "institute@gmail.com";
                        }


                    } else {
                        return response()->json([
                            'status' => 'error',
                            'message' => "else",
                        ], 400);
                    }

                    $FinanceFees = FinanceFee::join('finance_invoices as fi', 'fi.fees_id', 'finance_fees.id')
                        ->where(['fi.id' => $invoice->id])
                        ->first(['finance_fees.account_id']);

                    if ($FinanceFees) {
                        $FinanceAccount = FinanceAccount::findOrFail($FinanceFees->account_id);

                        // Check if the key exists in the array, then increment it
                        $split_label = $FinanceAccount->split_label;
                        if (isset($SpitAmount[$split_label])) {
                            $SpitAmount[$split_label] += $invoice_tot;
                        } else {
                            $SpitAmount[$split_label] = $invoice_tot;
                        }
                    }

                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Invalid Invoice No",
                    ], 400);
                }
            }

            //multipayment
            $multi  =   new Multipayment();
            $multi->transaction_id      =   MyHelper::transactionId('transaction');
//            $multi->collector_id        =   Auth::id();
            $multi->depositor_id        =   Login::where('unique_id',$request->unique_id)->pluck('id')->first();
            $multi->save();
            //multi invoice
            foreach ($invoices as $key=>$invoice_id) {
                $invoice_details    =   FinanceInvoice::where([
                    'invoice_id' => $invoice_id,
                    'status' => "active"
                ])->first();
                if ($invoice_details) {
                    $multi_invoice = new MultipaymentInvoice();
                    $multi_invoice->multipayment_id = $multi->id;
                    $multi_invoice->invoice_id = $invoice_details->id;
                    $multi_invoice->save();

                    if($key==0){
                        $loginDetails   =   Login::where([
                            'user_type' =>  "student",
                            'user_id'   =>  $invoice_details->type_id
                        ])->first();
                        if ($loginDetails){
                            Multipayment::where([
                                'id'    =>  $multi->id,
                            ])->update(['depositor_id'=>$loginDetails->id]);
                        }
                    }


                }
            }

            $newTrans = new BilldeskTransaction;
            $newTrans->pay_type = 'multiinvoice';
            $newTrans->pay_type_id = $multi->id;
            $newTrans->auth_id = Login::where([
                'user_type' => 'parent',
                'user_id' => $parent->id
            ])->pluck('id')->first();
            $newTrans->initiated_on = Carbon::now();
            $newTrans->save();

            if ($payment_gateway->type == "atom") {
                //atom start
                $atomDetails = AtomPayment::atomDetailsNew();
//                dd($atomDetails);


                $data = [
                    'txnscamt' => 0,
                    'merchantId' => $atomDetails->login,
                    'password' => $atomDetails->password,
                    'prodid' => $atomDetails->product_id,
                    'txncurr' => "INR",
                    'clientcode' => urlencode(base64_encode($atomDetails->custAccNo)),
                    'custacc' => $atomDetails->custAccNo,
                    'channelid' => "INT",
                    'amt' => (string)$amt,
                    'txnid' => (string)$newTrans->id,
                    'date' => date('Y-m-d H:i:s'),
                    'signature_request' => $atomDetails->signature_request,
                    'signature_response' => $atomDetails->signature_response,
                    'enc_request' => $atomDetails->encRequestKey,
                    'salt_request' => $atomDetails->encRequestKey,
                    'enc_response' => $atomDetails->decResponseKey,
                    'salt_response' => $atomDetails->decResponseKey,
                    'discriminator' => "NB",
                    'isLive' => $atomDetails->isLive,
                    'customerName' => $user_unique_id,
                    'customerMobileNo' => $mobile_no,
                    'email' => $email,
                    'optionalUdf9' => $my_inv->invoice_id,
                    'mprod' => "",
                    'ttype' => "",

                    //'payment_gateway'   =>  $payment_gateway->type
                ];
            }
            elseif ($payment_gateway->type == "federal") {
                $path = storage_path() . "/json/federal.json";
                $mer_array = json_decode(file_get_contents($path), true);
                $fed_data = [
                    "marchantId" => $mer_array['merchantCode'],
                    "salt" => $mer_array['salt'],
                    "txnId" => (string)$newTrans->id,
                    "amount" => (string)$total,
                    "currencycode" => "INR",
                    "schemecode" => $mer_array['merchantSchemeCode'],
                    "consumerId" => "c111799",
                    "mobileNumber" => $mobile_no,
                    "email" => $email,
                    "customerName" => "$user_unique_id",
                    "accNo" => null,
                    "accountName" => null,
                    "ifscCode" => null,
                    "accountType" => null,
                    "aadharNumber" => null,
                    "debitStartDate" => null,
                    "debitEndDate" => null,
                    "maxAmount" => null,
                    "amountType" => null,
                    "frequency" => null,
                    "cardNumber" => null,
                    "expMonth" => null,
                    "expYear" => null,
                    "cvvCode" => null,
                ];
                $request->merge($fed_data);
//                        dd($request->all());
                $datastring = $request->marchantId . "|" . $request->txnId . "|" . $request->amount . "|" . "|" . $request->consumerId . "|" . $request->mobileNumber . "|" . $request->email . "||||||||||" . $request->salt;


                $hashVal = hash('sha512', $datastring);


                $federal =
                    [
                        "features" => [
                            "enableAbortResponse" => true,
                            "enableExpressPay" => true,
                            "enableInstrumentDeRegistration" => true,
                            "enableMerTxnDetails" => true,
                        ],
                        "consumerData" => [
                            "token" => $hashVal,
                            "paymentMode" => "all",
                            "merchantLogoUrl" =>
                                "https://www.paynimo.com/CompanyDocs/company-logo-vertical.png", //provided merchant logo will be displayed
                            "merchantId" => $request->marchantId,
                            "currency" => "INR",
                            "consumerId" => $request->consumerId,
                            "consumerMobileNo" => $request->mobileNumber,
                            "consumerEmailId" => $request->email,
                            "txnId" => $request->txnId, //Unique merchant transaction ID
                            "items" => [
                                ["itemId" => "first", "amount" => $request->amount, "comAmt" => "0"]
                            ],
                            "customStyle" => [
                                "PRIMARY_COLOR_CODE" =>
                                    "#45beaa", //merchant primary color code
                                "SECONDARY_COLOR_CODE" =>
                                    "#FFFFFF", //provide merchant"s suitable color code
                                "BUTTON_COLOR_CODE_1" =>
                                    "#2d8c8c", //merchant"s button background color code
                                "BUTTON_COLOR_CODE_2" =>
                                    "#FFFFFF" //provide merchant"s suitable color code for button text
                            ]
                        ]

                    ];
            }
            elseif ($payment_gateway->type == "billdesk") {
                $billdeskDetails = Billdesk::billdeskDetails();
                $headers = ["alg" => "HS256", "clientid" => $billdeskDetails->client_id]; // clientid given by billdesk

                $dateTime = new \DateTime('now', new \DateTimeZone('Asia/Kolkata'));
                $formattedDateTime = $dateTime->format('Y-m-d\TH:i:sP');

                $order_date = $formattedDateTime;

                $amount = (string)$total;

                $payload = [
                    "checksum_key" => $billdeskDetails->checksum_key,
                    "mercid" => $billdeskDetails->merchant_id, // your merchantid given by billdesk
                    "orderid" => (string)$newTrans->id, // must be unique for every request
                    "amount" => $amount,
                    "order_date" => $order_date,
                    "currency" => "356", // for INR
                    "ru" => \route('response-ru-billdesk-mobile'), // your callback url where response willbe post
                    "additional_info" => [
                        "additional_info1" => 'q34324',
                        "additional_info2" => 'dsaasaasd',
                    ],
                    "itemcode" => "DIRECT",
                    "device" => [
                        "init_channel" => "internet",
                        "ip" => $_SERVER['REMOTE_ADDR'], // your device ip address

                        "accept_header" => "text/html",
                        "user_agent" => "Mozilla/5.0(WindowsNT10.0;WOW64;rv:51.0)Gecko/20100101 Firefox/51.0",
                        "fingerprintid" => "61b12c18b5d0cf901be34a23ca64bb19",
                        "browser_tz" => "-330",
                        "browser_color_depth" => "32",
                        "browser_java_enabled" => "false",
                        "browser_screen_height" => "601",
                        "browser_screen_width" => "657",
                        "browser_language" => "en-US",
                        "browser_javascript_enabled" => "true"
                    ]
                ];

                $curl_payload = JWT::encode($payload, $billdeskDetails->checksum_key, "HS256", null, $headers); // you should use Firebase/JWT library to encrypt the response

//                        $ch = curl_init( 'https://uat1.billdesk.com/u2/payments/ve1_2/orders/create');
                $ch = curl_init('https://api.billdesk.com/payments/ve1_2/orders/create');

                $tracid = rand(11111111, 99999999);

                $bd_timestamp = Carbon::now()->format('YmdHis');
                $ch_headers = array(
                    "Content-Type: application/jose",
                    "accept: application/jose",
                    "BD-Traceid:" . $tracid,
                    "BD-Timestamp:" . $bd_timestamp,
//                            "BD-Timestamp: 20200817132207"
                );
                curl_setopt($ch, CURLOPT_HTTPHEADER, $ch_headers);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $curl_payload);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                $result = curl_exec($ch);
//                    dd($result);

                curl_close($ch);


                /*****************************************/
                // Billdesk Response
                /*****************************************/
                $dataBill = [];
                $launch_billdesk = false;
                try {
                    $result_decoded = JWT::decode($result, new Key($billdeskDetails->checksum_key, 'HS256'));
//                        dd($result_decoded);

                    $result_array = (array)$result_decoded;

                    if ($result_decoded->status == 'ACTIVE') {
                        $bdorderid = $result_decoded->bdorderid;
                        $autharray = $result_decoded->links[1];


                        $headersArray = $autharray->headers;
                        $authorization_token = $headersArray->authorization;

                        $dataBill['authorization_token'] = $authorization_token;
                        $dataBill['bdorderid'] = $bdorderid;
                        $dataBill['merchantId'] = $billdeskDetails->merchant_id;
                        $dataBill['returnUrl'] = \route('response-ru-billdesk-mobile');
                        $dataBill['BD-Traceid'] = $tracid;
                        $dataBill['BD-Timestamp'] = $bd_timestamp;
                        $dataBill['curl_payload'] = $curl_payload;
                        $dataBill['type'] = "webview";
                        $data_query = array(
                            'merchantId' => $dataBill['merchantId'],
                            'bdorderid' => $dataBill['bdorderid'],
                            'authorization_token' => $dataBill['authorization_token'],
                            'returnUrl' => $dataBill['returnUrl'],
                        );
//                                http_build_query($data_query);
                        $dataBill['webview_url'] = \route('billdesk-webview-page', [http_build_query($data_query)]);
                        $request_data = "bd_order_id-" . $bdorderid . "Order_id-" . $newTrans->id . "order_date-" . $order_date . "Amount-" . $amount . "Traceid-" . $tracid . "bd_timestamp-" . $bd_timestamp;

                        /*$findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
//                            $findBilldeskTransaction->request_msg = $payload;
                        $findBilldeskTransaction->url = $thisURL;
                        $findBilldeskTransaction->update();*/
                        $billdesk_data_new = $dataBill;

                        // lauching billdesk payment page
                        /*DB::commit();
                        return response()->json([
                            'status' => 'success',
                            'billdesk_data'  =>  $data
                        ]);*/


                    } else { // Response error
                        return response()->json([
                            'status' => 'error',
                            'message' => "else",
                            'result_decoded' => $result_decoded
                        ], 400);
//                                dd($result_decoded);
                    }

                } catch (\Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $e->getMessage(),
                    ], 400);
//                            dd($e->getMessage());
                }
//                    dd($payload,$headers);

            }
            elseif ($payment_gateway->type=="easebuzz") {
                $easebuzzDetails = EasebuzzPayment::EasebuzzDetails();
                $key = $easebuzzDetails->merchant_key;
                $salt = $easebuzzDetails->salt;
                $env = $easebuzzDetails->env;
                $thisURL = \route('response-easebuzz',['tx' => $newTrans->id]);
                $data = array(
                    "key" => $key,
                    "salt" => $salt,
                    "env"  => $env,
                    "amount" => (string)$total,
                    'txnid' => (string)$newTrans->id,
                    "firstname" => "user",
                    "email" => $email,
                    "phone" => $mobile_no,
                    "productinfo" => "Mobile",
                    "furl" => \route('response-easebuzz',['tx' => $newTrans->id]),
                    "surl" => \route('response-easebuzz',['tx' => $newTrans->id]),
                    'split_payments' => json_encode(
                        $SpitAmount
                    )
                );
                $payebz = new PayWithEasebuzzLib($key, $salt, $env);
                $result = $payebz->initiatePaymentAPI($data, false);
                //dd($result);
                if($result){
                    $result = json_decode($result);
                }

                $param = array(
                    "key" => $key,
                    "salt" => $salt,
                    "env"  => $env,
                    "amount" => (string)$total,
                    'txnid' => (string)$newTrans->id,
                    "firstname" => "user",
                    "email" => $email,
                    "phone" => $mobile_no,
                    "productinfo" => "Mobile",
                    "access_key" => $result->access_key,
                    "status" => $result->status,
                    "furl" => \route('response-easebuzz',['tx' => $newTrans->id]),
                    "surl" => \route('response-easebuzz',['tx' => $newTrans->id]),
                    'split_payments' => json_encode(
                        $SpitAmount
                    )
                );

            }


            /*$data = [
                'txnscamt' => 0,
                'merchantId' => $atomDetails->login,
                'password' => $atomDetails->password,
                'prodid' => $atomDetails->product_id,
                'txncurr' => $atomDetails->txn_currency,
                'clientcode' => urlencode(base64_encode($atomDetails->clientcode)),
                'custacc' => $atomDetails->custacc,
                'channelid' => $atomDetails->channelid,
                'amt' => $amt,
                'txnid' => $newTrans->id,
                'date' => date('Y-m-d H:i:s'),
                'signature_request' => $atomDetails->encHashKey,
                'signature_response' => $atomDetails->decHashKey,
                'enc_request' => $atomDetails->encKey,
                'salt_request' => $atomDetails->saltKey,
                'salt_response' => $atomDetails->decSaltKey,
                'enc_response' => $atomDetails->decKey,
                'discriminator' => $atomDetails->discriminator,
                'isLive' => $atomDetails->isLive,
                'customerName' => $user_unique_id,
                'customerMobileNo' => $mobile_no,
                'optionalUdf9' => $my_inv->invoice_id,
                'mprod' => $atomDetails->mprod,
                'ttype' => $atomDetails->transfer_type,
                'email' =>  $email
            ];*/
            $findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
            $findBilldeskTransaction->request_msg = $request_data;
            $findBilldeskTransaction->url = $thisURL;
            $findBilldeskTransaction->update();

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => "Online pay initiated",
                'payment_gateway' => $payment_gateway->type,
                'data' => $data,
                'federal' => $federal,
                'billdesk' => $payload1,
                'param' => $param,
                'billdesk_data_new' => $billdesk_data_new,
                'datastring' => ""
            ], 200);

        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error',
                'message'      =>  $e->getMessage()
            ],400);
        }
    }

    public function paymentRequestAndroidRange(Request $request){
//        dd($request->r_no);
        DB::beginTransaction();
        try {
            $payment_gateway    =   MyHelper::getPaymentGateway();
//            dd($payment_gateway);
            if($payment_gateway->online_payment==0){
                return response()->json([
                    'status'    =>  'error',
                    'message'      =>  "Online Payment is Disable"
                ],400);
            }


            $inv_group  =   FinanceSetting::first();
            if ($inv_group){
                if ($inv_group->invoice_group==1) {
                    $range_id   =   $request->r_id;
                    $unique_id   =   $request->std_unique_id;
                    $range  =   SessionRange::where([
                        'id'    =>  $range_id
                    ])->first();
                    if ($range) {
                        $login  =   Login::where('unique_id',$unique_id)->first();
                        if ($login) {
                            if ($login->user_type=="student") {
                                $range_inv_grand_total   =   FinanceInvoice::
                                where('due_date', '>=', $range->start_date)
                                    ->where('due_date', '<=', $range->end_date)
                                    ->where([
                                        'type' => $login->user_type,
                                        'type_id' => $login->user_id,
//                            'acc_session_id' => $this->currentSessionId,
                                    ])
                                    ->sum('tot_amount');
                                $range_invoices   =   FinanceInvoice::
                                where('due_date', '>=', $range->start_date)
                                    ->where('due_date', '<=', $range->end_date)
                                    ->where('tot_amount', '>', 0)
                                    ->where([
                                        'type' => $login->user_type,
                                        'type_id' => $login->user_id,
                                    ])
                                    ->get(['*']);
                                $student = AdmittedStudent::findOrFail($login->user_id);
                                $parent_login =   Login::where([
                                    'user_type' => 'parent',
                                    'user_id' => $student->parent_id
                                ])->first();
//                                dd($range_inv_grand_total,$range_invoices);
                                $multi  =   new Multipayment();
                                $multi->transaction_id      =   MyHelper::transactionId('transaction');
                                $multi->collector_id        =   9;
                                $multi->depositor_id        =   $parent_login->id;
                                $multi->save();
                                //multi invoice
                                foreach ($range_invoices as $invoice) {
                                    $multi_invoice = new MultipaymentInvoice();
                                    $multi_invoice->multipayment_id = $multi->id;
                                    $multi_invoice->invoice_id = $invoice->id;
                                    $multi_invoice->save();
                                }

                                //
                                $datastring = "";
                                $data = [
                                    'txnscamt' => 0,
                                    'merchantId' => "",
                                    'password' => "",
                                    'prodid' => "",
                                    'txncurr' => "",
                                    'clientcode' => "",
                                    'custacc' => "",
                                    'channelid' => "",
                                    'amt' => "",
                                    'txnid' => "",
                                    'date' => "",
                                    'signature_request' => "",
                                    'signature_response' => "",
                                    'enc_request' => "",
                                    'salt_request' => "",
                                    'enc_response' => "",
                                    'salt_response' => "",
                                    'discriminator' => "",
                                    'isLive' => false,
                                    'customerName' => "",
                                    'customerMobileNo' => "",
                                    'email' => "",
                                    'optionalUdf9' => "",
                                    'mprod' => "",
                                    'ttype' => "",

                                    //'payment_gateway'   =>  $payment_gateway->type
                                ];
                                //
                                //
                                $federal =
                                    [
                                        "features" => [
                                            "enableAbortResponse" => true,
                                            "enableExpressPay" => true,
                                            "enableInstrumentDeRegistration" => true,
                                            "enableMerTxnDetails" => true,
                                        ],
                                        "consumerData" => [
//                            "deviceId"=> "ANDROIDSH2",   //supported values "ANDROIDSH1" or "ANDROIDSH2" for Android, supported values "iOSSH1" or "iOSSH2" for iOS and supported values
                                            "token" => "",
                                            "paymentMode" => "",
                                            "merchantLogoUrl" =>
                                                "", //provided merchant logo will be displayed
                                            "merchantId" => "",
                                            "currency" => "",
                                            "consumerId" => "",
                                            "consumerMobileNo" => "",
                                            "consumerEmailId" => "",
                                            "txnId" => "", //Unique merchant transaction ID
                                            "items" => [
                                                ["itemId" => "", "amount" => "0", "comAmt" => "0"]
                                            ],
                                            "customStyle" => [
                                                "PRIMARY_COLOR_CODE" =>
                                                    "#45beaa", //merchant primary color code
                                                "SECONDARY_COLOR_CODE" =>
                                                    "#FFFFFF", //provide merchant"s suitable color code
                                                "BUTTON_COLOR_CODE_1" =>
                                                    "#2d8c8c", //merchant"s button background color code
                                                "BUTTON_COLOR_CODE_2" =>
                                                    "#FFFFFF" //provide merchant"s suitable color code for button text
                                            ]
                                        ]

                                    ];
                                $payload1 = [
                                    "checksum_key"  =>  "",
                                    "mercid" => "", // your merchantid given by billdesk
                                    "orderid" => "", // must be unique for every request
                                    "amount" => "",
                                    "order_date" => "",
                                    "currency" => "356", // for INR
                                    "ru" => \route('response-ru-billdesk-mobile'), // your callback url where response willbe post
                                    "additional_info" => [
                                        "additional_info1" => 'q34324',
                                        "additional_info2" => 'dsaasaasd',
                                    ],
                                    "itemcode" => "DIRECT",
                                    "device" => [
                                        "init_channel" => "internet",
                                        "ip" => $_SERVER['REMOTE_ADDR'], // your device ip address

                                        "accept_header" => "text/html",
                                        "user_agent"=> "Mozilla/5.0(WindowsNT10.0;WOW64;rv:51.0)Gecko/20100101 Firefox/51.0",
                                        "fingerprintid"=>"61b12c18b5d0cf901be34a23ca64bb19",
                                        "browser_tz"=>"-330",
                                        "browser_color_depth"=>"32",
                                        "browser_java_enabled"=>"false",
                                        "browser_screen_height"=>"601",
                                        "browser_screen_width"=>"657",
                                        "browser_language"=>"en-US",
                                        "browser_javascript_enabled"=>"true"
                                    ]
                                ];
                                $billdesk_data_new  =   [];
                                $param = [
                                    "merchant_key" => "",
                                    "salt" => "",
                                    "env"  => "",
                                    'amount' => "",
                                    'txnid' => "",
                                    "firstname" => "",
                                    "email" => "",
                                    "phone" => "",
                                    "productinfo" => "",
                                    "access_key" =>"",
                                    "status" => "",
                                ];
                                //


//            dd('if');
                                $amt = $range_inv_grand_total;
                                $thisURL = "android";

                                $email = '';
                                $mobile_no = '';

                                if ($student->parent_id <> null) {
                                    $parent = ParentGuardian::findOrFail($student->parent_id);
                                    if ($parent) {
                                        if ($parent->mobile <> null) {
                                            $mobile_no = $parent->mobile;
                                        }
                                        if ($parent->email <> null) {
                                            $email = $parent->email;
                                        }
                                    }
                                }
                                if ($email == "") {
                                    $email = "institute@gmail.com";
                                }
                                $newTrans = new BilldeskTransaction;
                                $newTrans->pay_type = 'multiinvoice';
                                $newTrans->pay_type_id = $multi->id;
                                $newTrans->auth_id =    $parent_login->id;
                                $newTrans->initiated_on = Carbon::now();
                                $newTrans->save();

                                if ($payment_gateway->type == "atom") {
                                    //atom start
                                    $atomDetails = AtomPayment::atomDetailsNew();
//                dd($atomDetails);


                                    $data = [
                                        'txnscamt' => 0,
                                        'merchantId' => $atomDetails->login,
                                        'password' => $atomDetails->password,
                                        'prodid' => $atomDetails->product_id,
                                        'txncurr' => "INR",
                                        'clientcode' => urlencode(base64_encode($atomDetails->custAccNo)),
                                        'custacc' => $atomDetails->custAccNo,
                                        'channelid' => "INT",
                                        'amt' => (string)$amt,
                                        'txnid' => (string)$newTrans->id,
                                        'date' => date('Y-m-d H:i:s'),
                                        'signature_request' => $atomDetails->signature_request,
                                        'signature_response' => $atomDetails->signature_response,
                                        'enc_request' => $atomDetails->encRequestKey,
                                        'salt_request' => $atomDetails->encRequestKey,
                                        'enc_response' => $atomDetails->decResponseKey,
                                        'salt_response' => $atomDetails->decResponseKey,
                                        'discriminator' => "NB",
                                        'isLive' => $atomDetails->isLive,
                                        'customerName' => $unique_id,
                                        'customerMobileNo' => $mobile_no,
                                        'email' => $email,
                                        'optionalUdf9' => "",
                                        'mprod' => "",
                                        'ttype' => "",

                                        //'payment_gateway'   =>  $payment_gateway->type
                                    ];
                                }
                                elseif ($payment_gateway->type == "federal") {
                                    $path = storage_path() . "/json/federal.json";
                                    $mer_array = json_decode(file_get_contents($path), true);
                                    $fed_data = [
                                        "marchantId" => $mer_array['merchantCode'],
                                        "salt" => $mer_array['salt'],
//                            "txnId" => "101",
                                        "txnId" => (string)$newTrans->id,
                                        "amount" => (string)$amt,
                                        "currencycode" => "INR",
                                        "schemecode" => $mer_array['merchantSchemeCode'],
                                        "consumerId" => "c111799",
                                        "mobileNumber" => $mobile_no,
                                        "email" => $email,
                                        "customerName" => "$unique_id",
                                        "accNo" => null,
                                        "accountName" => null,
                                        "ifscCode" => null,
                                        "accountType" => null,
                                        "aadharNumber" => null,
                                        "debitStartDate" => null,
                                        "debitEndDate" => null,
                                        "maxAmount" => null,
                                        "amountType" => null,
                                        "frequency" => null,
                                        "cardNumber" => null,
                                        "expMonth" => null,
                                        "expYear" => null,
                                        "cvvCode" => null,
                                    ];
                                    $request->merge($fed_data);
//                        dd($request->all());
                                    /*if($mer_array['typeOfPayment'] == "TEST")
                                    {
                                        $request->amount = 1;
                                    }

                                    if($mer_array['enableEmandate'] == 1 && $mer_array['enableSIDetailsAtMerchantEnd'] == 1){
                                        $request->debitStartDate = date('d-m-Y');
                                        $request->debitEndDate = date('d-m-Y', strtotime($request->debitStartDate ));
                                    }

                                    if($mer_array['enableEmandate'] == 1){
                                        $amt = $request->amount;
                                        $request->maxAmount = $amt *2;
                                    }*/
                                    $datastring = $request->marchantId . "|" . $request->txnId . "|" . $request->amount . "|" . "|" . $request->consumerId . "|" . $request->mobileNumber . "|" . $request->email . "||||||||||" . $request->salt;

                                    /*if($mer_array['enableEmandate'] == 1){
                                        $datastring = $request->marchantId . "|" . $request->txnId . "|" . $request->amount . "|" . "|" . $request->consumerId . "|" . $request->mobileNumber . "|" . $request->email . "||||||||||" . $request->salt;
                                    }
                                    if($mer_array['enableEmandate'] == 1 && $mer_array['enableSIDetailsAtMerchantEnd'] == 1 )
                                    {
                                        $datastring = $request->marchantId."|".$request->txnId."|".$request->amount."|".$request->accNo."|".$request->consumerId."|".$request->mobileNumber."|".$request->email."|".$request->debitStartDate."|".$request->debitEndDate."|".$request->maxAmount."|".$request->amountType."|".$request->frequency."|".$request->cardNumber."|".$request->expMonth."|".$request->expYear."|".$request->cvvCode."|".$request->salt;
                                    }*/
//                        dd($datastring);
//                        dd($fed_data,$datastring);
                                    $hashVal = hash('sha512', $datastring);


                                    $federal =
                                        [
                                            "features" => [
                                                "enableAbortResponse" => true,
                                                "enableExpressPay" => true,
                                                "enableInstrumentDeRegistration" => true,
                                                "enableMerTxnDetails" => true,
                                            ],
                                            "consumerData" => [
//                                    "deviceId"=> "ANDROIDSH2",   //supported values "ANDROIDSH1" or "ANDROIDSH2" for Android, supported values "iOSSH1" or "iOSSH2" for iOS and supported values
                                                "token" => $hashVal,
                                                "paymentMode" => "all",
                                                "merchantLogoUrl" =>
                                                    "https://www.paynimo.com/CompanyDocs/company-logo-vertical.png", //provided merchant logo will be displayed
                                                "merchantId" => $request->marchantId,
                                                "currency" => "INR",
                                                "consumerId" => $request->consumerId,
                                                "consumerMobileNo" => $request->mobileNumber,
                                                "consumerEmailId" => $request->email,
                                                "txnId" => $request->txnId, //Unique merchant transaction ID
                                                "items" => [
                                                    ["itemId" => "first", "amount" => $request->amount, "comAmt" => "0"]
                                                ],
                                                "customStyle" => [
                                                    "PRIMARY_COLOR_CODE" =>
                                                        "#45beaa", //merchant primary color code
                                                    "SECONDARY_COLOR_CODE" =>
                                                        "#FFFFFF", //provide merchant"s suitable color code
                                                    "BUTTON_COLOR_CODE_1" =>
                                                        "#2d8c8c", //merchant"s button background color code
                                                    "BUTTON_COLOR_CODE_2" =>
                                                        "#FFFFFF" //provide merchant"s suitable color code for button text
                                                ]
                                            ]

                                        ];
//                        dd($datastring,$federal);
                                }
                                elseif($payment_gateway->type=="billdesk"){
                                    $billdeskDetails = Billdesk::billdeskDetails();
                                    $headers = ["alg" => "HS256", "clientid" => $billdeskDetails->client_id]; // clientid given by billdesk

                                    $dateTime= new \DateTime('now',new \DateTimeZone('Asia/Kolkata'));
                                    $formattedDateTime= $dateTime->format('Y-m-d\TH:i:sP');

                                    $order_date= $formattedDateTime;

                                    $amount=(string)$amt;

                                    $payload = [
                                        "checksum_key"  =>  $billdeskDetails->checksum_key,
                                        "mercid" => $billdeskDetails->merchant_id, // your merchantid given by billdesk
                                        "orderid" => (string)$newTrans->id, // must be unique for every request
                                        "amount" => $amount,
                                        "order_date" => $order_date,
                                        "currency" => "356", // for INR
                                        "ru" => \route('response-ru-billdesk'), // your callback url where response willbe post
                                        "additional_info" => [
                                            "additional_info1" => 'q34324',
                                            "additional_info2" => 'dsaasaasd',
                                        ],
                                        "itemcode" => "DIRECT",
                                        "device" => [
                                            "init_channel" => "internet",
                                            "ip" => $_SERVER['REMOTE_ADDR'], // your device ip address

                                            "accept_header" => "text/html",
                                            "user_agent"=> "Mozilla/5.0(WindowsNT10.0;WOW64;rv:51.0)Gecko/20100101 Firefox/51.0",
                                            "fingerprintid"=>"61b12c18b5d0cf901be34a23ca64bb19",
                                            "browser_tz"=>"-330",
                                            "browser_color_depth"=>"32",
                                            "browser_java_enabled"=>"false",
                                            "browser_screen_height"=>"601",
                                            "browser_screen_width"=>"657",
                                            "browser_language"=>"en-US",
                                            "browser_javascript_enabled"=>"true"
                                        ]
                                    ];
//                    dd($payload,$headers);
                                    $curl_payload = JWT::encode($payload, $billdeskDetails->checksum_key,"HS256",null,$headers); // you should use Firebase/JWT library to encrypt the response

//                                    $ch = curl_init( 'https://uat1.billdesk.com/u2/payments/ve1_2/orders/create');
                                    $ch = curl_init( 'https://api.billdesk.com/payments/ve1_2/orders/create');

                                    $tracid=rand(1111,9999);

                                    $ch_headers = array(
                                        "Content-Type: application/jose",
                                        "accept: application/jose",
                                        "BD-Traceid:".$tracid,
                                        "BD-Timestamp: 20200817132207"
                                    );
                                    curl_setopt( $ch, CURLOPT_HTTPHEADER, $ch_headers);
                                    curl_setopt($ch, CURLOPT_POST, 1);
                                    curl_setopt( $ch, CURLOPT_POSTFIELDS, $curl_payload);
                                    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );

                                    $result = curl_exec($ch);
//                    dd($result);

                                    curl_close($ch);




                                    /*****************************************/
                                    // Billdesk Response
                                    /*****************************************/
                                    $dataBill   =   [];
                                    $launch_billdesk = false;
                                    try{
                                        $result_decoded =JWT::decode($result,new Key($billdeskDetails->checksum_key, 'HS256'));
//                        dd($result_decoded);

                                        $result_array = (array) $result_decoded;

                                        if($result_decoded->status == 'ACTIVE') {
                                            $bdorderid= $result_decoded->bdorderid;
                                            $autharray= $result_decoded->links[1];



                                            $headersArray= $autharray->headers;
                                            $authorization_token=$headersArray->authorization;

                                            $dataBill['authorization_token']= $authorization_token;
                                            $dataBill['bdorderid']= $bdorderid;
                                            $dataBill['merchantId']= $billdeskDetails->merchant_id;
                                            $dataBill['returnUrl']= \route('response-ru-billdesk');

                                            /*$findBilldeskTransaction = BilldeskTransaction::findOrFail($newTrans->id);
//                            $findBilldeskTransaction->request_msg = $payload;
                                            $findBilldeskTransaction->url = $thisURL;
                                            $findBilldeskTransaction->update();*/
                                            $billdesk_data_new  =  $dataBill;

                                            // lauching billdesk payment page
                                            /*DB::commit();
                                            return response()->json([
                                                'status' => 'success',
                                                'billdesk_data'  =>  $data
                                            ]);*/



                                        } else { // Response error
                                            return response()->json([
                                                'status'    =>  'error',
                                                'message'   =>  "else",
                                                'result_decoded'    =>  $result_decoded
                                            ],400);
//                                dd($result_decoded);
                                        }

                                    } catch (\Exception $e) {
                                        return response()->json([
                                            'status'    =>  'error',
                                            'message'   =>  $e->getMessage(),
                                        ],400);
//                            dd($e->getMessage());
                                    }

                                }
                                elseif ($payment_gateway->type=="easebuzz") {
                                    $easebuzzDetails = EasebuzzPayment::EasebuzzDetails();
                                    $key = $easebuzzDetails->merchant_key;
                                    $salt = $easebuzzDetails->salt;
                                    $env = $easebuzzDetails->env;
                                    $data = array(
                                        "merchant_key" => $key,
                                        "salt" => $salt,
                                        "env"  => $env,
                                        "amount" => (string)$amt,
                                        'txnid' => (string)$newTrans->id,
                                        "firstname" => "user",
                                        "email" => $email,
                                        "phone" => $mobile_no,
                                        "productinfo" => "Mobile",
                                        "furl" => \route('response-easebuzz'),
                                        "surl" => \route('response-easebuzz'),
                                    );
                                    $payebz = new PayWithEasebuzzLib($key, $salt, $env);
                                    $result = $payebz->initiatePaymentAPI($data, false);
                                    if($result){
                                        $result = json_decode($result);
                                    }

                                    $param = array(
                                        "merchant_key" => $key,
                                        "salt" => $salt,
                                        "env"  => $env,
                                        "amount" => (string)$amt,
                                        'txnid' => (string)$newTrans->id,
                                        "firstname" => "user",
                                        "email" => $email,
                                        "phone" => $mobile_no,
                                        "productinfo" => "Mobile",
                                        "access_key" => $result->access_key,
                                        "status" => $result->status,

                                    );

                                }

                                DB::commit();
                                return response()->json([
                                    'status' => 'success',
                                    'message' => "Online pay initiated",
                                    'payment_gateway' => $payment_gateway->type,
                                    'data' => $data,
                                    'federal' => $federal,
                                    'billdesk'  =>  $payload1,
                                    'billdesk_data_new' =>  $billdesk_data_new,
                                    'param' =>  $param,
                                    'datastring' => ""
                                ], 200);

                            }
                            else{
                                return response()->json([
                                    'status' => 'error',
                                    'message' => "Unique id of student required",
                                ], 400);
                            }
                        }
                        else{
                            return response()->json([
                                'status' => 'error',
                                'message' => "Invalid Unique id",
                            ], 400);
                        }
                    }
                    else{
                        return response()->json([
                            'status' => 'error',
                            'message' => "Invalid Range Id",
                        ], 400);
                    }
                }
                else{
                    return response()->json([
                        'status' => 'error',
                        'message' => "Invoice group is disable",
                    ], 400);
                }
            }


        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  'error',
                'message'      =>  $e->getMessage()." ".$e->getLine()
            ],400);
        }
    }

    public function saveFeesDiscount(Request $request){
        //dd($request->all());
        $request->validate([
           'discount_name'  =>  'required|unique:finance_fees_discounts,name',
           'discount_short_code'  =>  'required|unique:finance_fees_discounts,short_code',
           'discount_qty'  =>  'required|numeric|gte:0',
           'discountType'  =>  'required|alpha'
        ]);
        DB::beginTransaction();
        try {
            FinanceFeesDiscount::firstOrCreate([
                'name' => $request->discount_name,
                'short_code' => $request->discount_short_code,
                'percentage' => $request->discount_qty,
                'type' => $request->discountType,
            ]);
            DB::commit();
            return \redirect()->back()->with('success','Discount saved successfully');
        }
        catch (\Exception $e){
            DB::rollBack();
            return \redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function getFeesDiscount(Request $request){
        $allDiscount    =   $this->modelDiscount->all();
        return response()->json([
            'allDiscount'   =>  $allDiscount
        ]);
    }

    public function assignStudentDiscount(Request $request){
//        dd($did);
//        $dis_id =   Hashids::decode($did)[0];
//        dd($dis_id);
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);
        $data   =   [
            'show'  =>  0,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
            'unique_id'         =>  null,
//            'dis_id'        =>  $did
        ];
        /*return view('finance.fees_discount_assign',$data);*/
        return view('finance.fees_discount_assign_new',$data);
    }

    public function showDiscountStudents(Request $request){
//        dd($request->all());
        $sec_studs  =   MyHelper::getStudentList($request->section,$this->currentSessionId);
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);
        $sectionID          =   Section::findOrFail($request->section);
        $allClassSections    =   MyHelper::academic('sections',$this->currentSessionId,$sectionID->classid);
//        dd($sec_studs);
        $allDiscounts   =   FinanceFeesDiscount::all();
        foreach ($sec_studs['details'] as $key=>$std){
            $std_discount   =   FinanceFeesStudentDiscount::where([
                'student_id'    =>  $std['id']
            ])->get();
//            foreach ()
            $sec_studs['details'][$key]['discount'] =   $std_discount;
        }
   //     dd($sec_studs);
        $data   =   [/**/
            'show'  =>  1,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
            'clas'  =>  $request->clas,
            'section'  =>  $request->section,
            'allClassSections'  =>  $allClassSections,
            'sec_studs' =>  (object)$sec_studs['details'],
            'allDiscounts'  =>  $allDiscounts,
            'unique_id'         =>  null,
        ];
//        dd((object)$sec_studs['details']);
        /*return view('finance.fees_discount_assign',$data);*/
        return view('finance.fees_discount_assign_new',$data);
    }

    public function saveDiscountStudents(Request $request){
//        dd($request->all());
        /*$request->validate([
            'discount'  =>  "required",
        ]);*/
        DB::beginTransaction();
        try {
            if (!$request->exists('discount')){
                $loginId    =  Login::where('unique_id',$request->unique_id)->first();
                $getPrevDiscount    =   FinanceFeesStudentDiscount::where([
                    'student_id'  => $loginId->user_id
                ])->delete();
                DB::commit();
                return \redirect()->back()->with('success',"Discount removed successfully. Deleted previously generated discounted invoices & regenerate it (if applicable).");
            }
//            dd($request->discount);
            foreach ($request->discount as $std => $discounts) {
                $std_id = Hashids::decode($std)[0];
                $getPrevDiscount    =   FinanceFeesStudentDiscount::where([
                    'student_id'  => $std_id
                ])->get(['id','discount_id']);
//                dd($discounts,$std_id,$getPrevDiscount);

                foreach ($getPrevDiscount as $prevDis){
                    if (!in_array($prevDis->discount_id,$discounts)){
                        FinanceFeesStudentDiscount::destroy($prevDis->id);
                    }
                }
                if (count($discounts)>0) {
                    $studentFees = FinanceInvoice::where([
                        'type' => 'student',
                        'type_id' => $std_id
                    ])
                        ->where('tot_paid_amount', '==', '0')->get();
                    foreach ($discounts as $key => $dis) {
//                    dd((integer)$dis,$std_id);
                        $discount_id = (integer)$dis;
                        //student discount new
                        if (!FinanceFeesStudentDiscount::where([
                            'discount_id' => $discount_id,
                            'student_id' => $std_id
                        ])->exists()) {
                            FinanceFeesStudentDiscount::firstOrCreate([
                                'discount_id' => $discount_id,
                                'student_id' => $std_id
                            ]);
//                        dd($studentFees);
                            foreach ($studentFees as $sinFee) {
//                            dd($sinFee);
//                            dd($sinFee->fees_id,$discount_id);
                                if ($sinFee->tot_paid_amount == 0) {
                                    $checkDiscountOnFeeItems = DB::table('finance_fee_items as ffi')
                                        ->join('finance_fees_items_discounts as ffid', 'ffi.id', '=', 'ffid.item_id')
                                        ->where([
                                            'ffi.fees_id' => $sinFee->fees_id,
                                            'ffid.discount_id' => $discount_id,
                                            'ffi.deleted_at' => null,
                                            'ffid.deleted_at' => null,
                                        ])
                                        ->select('ffi.id', 'fees_id', 'ffi.item_name')
                                        ->get();
//                            dd($checkDiscountOnFeeItems,$sinFee->fees_id,$discount_id);
                                    foreach ($checkDiscountOnFeeItems as $dis) {
                                        //apply discount to student invoice items
//                                    dd($dis->item_name);
                                        $findInvoiceItem = DB::table('finance_invoices as fi')
                                            ->join('finance_invoice_items as fii', 'fi.id', '=', 'fii.invoice_id')
                                            ->where([
                                                'fi.fees_id' => $dis->fees_id,
                                                'fi.deleted_at' => null,
                                                'fii.deleted_at' => null,
                                                'fii.item_name' => $dis->item_name,
                                                'fi.type' => "student",
                                                'fi.type_id' => $std_id
                                            ])
                                            ->select('fii.id as item_id', 'fii.rate', 'fi.id as invoice_id')
                                            ->first();
//                                dd($findInvoiceItem);
                                        if ($findInvoiceItem) {
                                            if (!FinanceInvoiceStudentItemDiscount::where([
                                                'item_id' => $findInvoiceItem->item_id,
                                                'discount_id' => $discount_id
                                            ])->exists()) {
                                                $invoiceId = $findInvoiceItem->invoice_id;
                                                $invoiceDetail = FinanceInvoice::findOrFail($invoiceId, ['id', 'invoice_id', 'fees_id', 'type', 'type_id', 'invoice_date', 'due_date', 'discount_label', 'discount_qty', 'discount_type', 'tot_amount', 'tot_paid_amount']);
                                                if ($invoiceDetail->tot_paid_amount == 0) {
                                                    $disDetail = FinanceFeesDiscount::findOrFail($discount_id, ['percentage', 'type']);
//                                        dd($disDetail);
                                                    $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                                                    $saveDisStudent->item_id = $findInvoiceItem->item_id;
                                                    $saveDisStudent->discount_id = $discount_id;
                                                    $saveDisStudent->percentage = $disDetail->percentage;
                                                    $saveDisStudent->type = $disDetail->type;
                                                    $saveDisStudent->save();

                                                    //update rate
//                                            dd(($disDetail->percentage/100)*$findInvoiceItem);
                                                    $disAmount = ($disDetail->percentage / 100) * $findInvoiceItem->rate;
//                                                dd($disAmount);

                                                    $updateInvoiceItem = FinanceInvoiceItem::findOrFail($findInvoiceItem->item_id);
                                                    $updateInvoiceItem->original_tot = $updateInvoiceItem->rate * $updateInvoiceItem->qty;
                                                    $updateInvoiceItem->tot_dis = $disAmount;
                                                    $updateInvoiceItem->tot_amt = $updateInvoiceItem->original_tot - $updateInvoiceItem->tot_dis;

                                                    $updateInvoiceItem->discount = $disDetail->percentage;
                                                    $updateInvoiceItem->dis_type = $disDetail->type;
                                                    $updateInvoiceItem->update();

//                                                dd($updateInvoiceItem);


                                                    /*$updateItemRate = DB::table('finance_invoice_items as fii')
                                                        ->where('id', $findInvoiceItem->item_id)
                                                        ->update(['rate' => $findInvoiceItem->rate - $disAmount]);*/

                                                    //update tot start
                                                    $invoiceItem = FinanceInvoiceItem::where('invoice_id', '=', $invoiceId)->get(['item_name', 'item_description', 'rate', 'qty', 'discount', 'dis_type']);
                                                    $invoiceTax = FinanceInvoiceItemTax::where('invoice_id', '=', $invoiceId)->get();
                                                    $totWithoutDiscount = 0;
                                                    $tot_discount = 0;
                                                    foreach ($invoiceItem as $key => $singleItem) {
                                                        $totWithoutDiscount = $totWithoutDiscount + ($singleItem->rate * $singleItem->qty);
                                                        if ($singleItem->dis_type == "percentage") {
                                                            $amount = ($singleItem->discount / 100) * ($singleItem->rate * $singleItem->qty);
                                                            $totWithoutDiscount = $totWithoutDiscount - $amount;
                                                            $tot_discount += $amount;
                                                        } else if ($singleItem->dis_type == "amount") {
                                                            $totWithoutDiscount = $totWithoutDiscount - $singleItem->discount;
                                                            $tot_discount += $singleItem->discount;
                                                        } else {

                                                        }
                                                    }
//                                                dd($totWithoutDiscount);
                                                    $totWithDiscount = 0;
                                                    if ($invoiceDetail->discount_qty <> null) {
                                                        if ($invoiceDetail->discount_type == "percentage") {
                                                            $totWithDiscount = $totWithoutDiscount - (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                                                            $tot_discount += (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);

                                                        } else {
                                                            $totWithDiscount = $totWithoutDiscount - $invoiceDetail->discount_qty;
                                                            $tot_discount += $invoiceDetail->discount_qty;
                                                        }
                                                    } else {
                                                        $totWithDiscount = $totWithoutDiscount;
                                                    }

                                                    $totWithTax = 0;
                                                    if ($invoiceTax) {
                                                        $totTaxPer = 0;
                                                        foreach ($invoiceTax as $key => $sinTax) {
                                                            $totTaxPer = $totTaxPer + $sinTax->tax_rate;
                                                        }
                                                        $totWithTax = $totWithDiscount + (($totTaxPer / 100) * $totWithDiscount);
                                                    } else {
                                                        //no tax
                                                        $totWithTax = $totWithDiscount;
                                                    }
//                                                dd($totWithTax,$tot_discount);
                                                    //update
                                                    $invoiceDetail->tot_amount = $totWithTax;
                                                    $invoiceDetail->grand_discount =  $tot_discount;
//                                                    $invoiceDetail->grand_discount = $invoiceDetail->grand_discount + $tot_discount;
                                                    /*if ($tot_discount>0) {
                                                        $invoiceDetail->discount_label  =   "discount";
                                                        $invoiceDetail->discount_qty  =   $tot_discount;
                                                        $invoiceDetail->discount_type  =   "amount";
                                                    }*/
                                                    $invoiceDetail->update();
                                                    //update
                                                    //update tot end
                                                }
                                            }

                                        }

                                    }
//                                dd('aa');
                                }
                            }

                        } //discount already saved
                        else {
                            //no double double discount apply
//                        dd('aa');
                            //check applied to fees
                            foreach ($studentFees as $sinFee) {
//                            dd($sinFee);
                                if ($sinFee->tot_paid_amount == 0) {
                                    $checkDiscountOnFeeItems = DB::table('finance_fee_items as ffi')
                                        ->join('finance_fees_items_discounts as ffid', 'ffi.id', '=', 'ffid.item_id')
                                        ->where([
                                            'ffi.fees_id' => $sinFee->fees_id,
                                            'ffid.discount_id' => $discount_id,
                                            'ffi.deleted_at' => null,
                                            'ffid.deleted_at' => null,
                                        ])
                                        ->select('ffi.id', 'fees_id', 'ffi.item_name')
                                        ->get();
//                            dd($checkDiscountOnFeeItems);
                                    foreach ($checkDiscountOnFeeItems as $dis) {
                                        //apply discount to student invoice items
                                        $findInvoiceItem = DB::table('finance_invoices as fi')
                                            ->join('finance_invoice_items as fii', 'fi.id', '=', 'fii.invoice_id')
                                            ->where([
                                                'fi.fees_id' => $dis->fees_id,
                                                'fi.deleted_at' => null,
                                                'fii.deleted_at' => null,
                                                'fii.item_name' => $dis->item_name,
                                                'fi.type' => "student",
                                                'fi.type_id' => $std_id
                                            ])
                                            ->select('fii.id as item_id', 'fii.rate', 'fi.id as invoice_id')
                                            ->first();
//                                dd($findInvoiceItem);
                                        if ($findInvoiceItem) {
                                            if (!FinanceInvoiceStudentItemDiscount::where([
                                                'item_id' => $findInvoiceItem->item_id,
                                                'discount_id' => $discount_id
                                            ])->exists()) {
                                                $invoiceId = $findInvoiceItem->invoice_id;
                                                $invoiceDetail = FinanceInvoice::findOrFail($invoiceId, ['id', 'invoice_id', 'fees_id', 'type', 'type_id', 'invoice_date', 'due_date', 'discount_label', 'discount_qty', 'discount_type', 'tot_amount', 'tot_paid_amount']);
                                                if ($invoiceDetail->tot_paid_amount == 0) {
                                                    $disDetail = FinanceFeesDiscount::findOrFail($discount_id, ['percentage', 'type']);
//                                        dd($disDetail);
                                                    $saveDisStudent = new FinanceInvoiceStudentItemDiscount;
                                                    $saveDisStudent->item_id = $findInvoiceItem->item_id;
                                                    $saveDisStudent->discount_id = $discount_id;
                                                    $saveDisStudent->percentage = $disDetail->percentage;
                                                    $saveDisStudent->type = $disDetail->type;
                                                    $saveDisStudent->save();

                                                    //update rate
//                                            dd(($disDetail->percentage/100)*$findInvoiceItem);
                                                    $disAmount = ($disDetail->percentage / 100) * $findInvoiceItem->rate;

                                                    /*$updateItemRate = DB::table('finance_invoice_items as fii')
                                                        ->where('id', $findInvoiceItem->item_id)
                                                        ->update(['rate' => $findInvoiceItem->rate - $disAmount]);*/

                                                    //update tot start
                                                    $invoiceItem = FinanceInvoiceItem::where('invoice_id', '=', $invoiceId)->get(['item_name', 'item_description', 'rate', 'qty']);
                                                    $invoiceTax = FinanceInvoiceItemTax::where('invoice_id', '=', $invoiceId)->get();
                                                    $totWithoutDiscount = 0;
                                                    foreach ($invoiceItem as $key => $singleItem) {
                                                        $totWithoutDiscount = $totWithoutDiscount + ($singleItem->rate * $singleItem->qty);
                                                    }
                                                    $totWithDiscount = 0;
                                                    if ($invoiceDetail->discount_qty <> null) {
                                                        if ($invoiceDetail->discount_type == "percentage") {
                                                            $totWithDiscount = $totWithoutDiscount - (($invoiceDetail->discount_qty / 100) * $totWithoutDiscount);
                                                        } else {
                                                            $totWithDiscount = $totWithoutDiscount - $invoiceDetail->discount_qty;
                                                        }
                                                    } else {
                                                        $totWithDiscount = $totWithoutDiscount;
                                                    }

                                                    $totWithTax = 0;
                                                    if ($invoiceTax) {
                                                        $totTaxPer = 0;
                                                        foreach ($invoiceTax as $key => $sinTax) {
                                                            $totTaxPer = $totTaxPer + $sinTax->tax_rate;
                                                        }
                                                        $totWithTax = round($totWithDiscount + (($totTaxPer / 100) * $totWithDiscount));
                                                    } else {
                                                        //no tax
                                                        $totWithTax = $totWithDiscount;
                                                    }

                                                    //update
                                                    //dd($totWithTax,$sinFee->tot_amount);
                                                    $invoiceDetail->tot_amount = $totWithTax;
                                                    $invoiceDetail->update();
                                                    //update
                                                    //update tot end
                                                }
                                            }

                                        }

                                    }
                                }
                            }
                        }
//                    dd('aa');
                    }
                }
            }
            DB::commit();
            return \redirect()->back()->with('success',"Discount applied successfully");
        }
        catch (\Exception $e){
            DB::rollBack();
            return \redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function deleteFeesDiscount(Request $request){
//        dd($request->all());
        $discount_id    =   Hashids::decode($request->discount_id)[0];
        if (!FinanceFeesStudentDiscount::where('discount_id',$discount_id)->exists()){
            FinanceFeesDiscount::destroy($discount_id);
            return response()->json([
                'status'    =>  'success',
                "message"  =>   "Discount deleted successfully"
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'error',
                "message"  =>   "Student already assigned in this discount"
            ]);
        }
    }

    public function getFeesDiscountDetails(Request $request){
        $discount_id    =   Hashids::decode($request->discount_id)[0];
        if (!FinanceFeesStudentDiscount::where('discount_id',$discount_id)->exists()){
            $discount_details   =   FinanceFeesDiscount::findOrfail($discount_id,['name','short_code','percentage','type']);
            return response()->json([
                'status'    =>  'success',
                "data"  =>   $discount_details
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'error',
                "message"  =>   "Cant update once student(s) are assigned"
            ]);
        }
    }

    public function updateFeesDiscount(Request $request){
//        dd($request->all());
        $request->validate([
            'discount_name'  =>  'required',
            'discount_short_code'  =>  'required',
            'discount_qty'  =>  'required|numeric|gt:0',
            'discountType'  =>  'required|alpha'
        ]);
        $discount_id    =   Hashids::decode($request->discount_id)[0];
        if (!FinanceFeesStudentDiscount::where('discount_id',$discount_id)->exists()){
            $discount_details   =   FinanceFeesDiscount::findOrfail($discount_id);
            $discount_details->name         =   $request->discount_name;
            $discount_details->short_code   =   $request->discount_short_code;
            $discount_details->percentage   =   $request->discount_qty;
            $discount_details->type         =   $request->discountType;
            $discount_details->update();
            return redirect()->back()->with('success','Discount Updated Successfully');
        }
        else{
            return redirect()->back()->with('error','Cant update once student(s) are assigned');
        }
    }

    public function printTransportFees(Request $request){
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings                =   $sinSet;
        }
        $objSettings    =   (object)$settings;
//        dd($request->month,$request->amount);
        $login_id   =   Login::where([
            'unique_id' =>  $request->unique_id,
        ])->first();
        $user_details   =   (object)MyHelper::singleUserDetail($login_id->user_id,'student');
//        dd($user_details);
        $data   =   [
            'objSettings'     => $objSettings,
            'user_details'    =>    $user_details,
            'month'     =>  $request->month,
            'amount'    =>  $request->amount
        ];
        return view('finance.fees_transport_invoice',$data);
    }

    public function exportFees()
    {
        ob_end_clean();
        return Excel::download(new  ExportFinanceFees($this->currentSessionId,'all'), 'fees.xlsx');
    }

    public function exportSample()
    {
        $file_name  =   "sample"."_".Carbon::now()->format('d-m-Y').".xlsx";
        ob_end_clean();
        return Excel::download(new ExportFinanceFees($this->currentSessionId,'sample'), $file_name);
    }

    public function importFees(Request $request)
    {
        $type = new ImportFinanceFee($this->currentSessionId);
        Excel::import($type, request()->file('file'));

        $savedCount   =  $type->getRowCount();
        $unSavedRows  =  $type->getNotSavedCount();
        $unSavedRowsString  =   implode(",",$unSavedRows);
        return redirect()->back()->with([
            'success'   =>  "$savedCount fees saved, row(s) no $unSavedRowsString unable to save",
            'saved'     =>  $savedCount,
            'unSaved'   =>  $unSavedRows
        ]);
    }

    public function exportFeesInvoice(Request $request)
    {
        ob_end_clean();
        return Excel::download(new ExportFinanceFeeInvoice('all', Hashids::decode($request->fees_id)[0]), 'invoice.xlsx');
    }

    public function exportSampleInvoice(Request $request)
    {
        //dd(Hashids::decode($request->fees_id)[0]);
        ob_end_clean();

        return Excel::download(new ExportFinanceFeeInvoice('sample', Hashids::decode($request->fees_id)[0]), 'sample.xlsx');
    }

    public function importFeesInvoice(Request $request)
    {
   //     dd(Hashids::decode($request->fees_id)[0]);
        $type = new ImportFinanceFeeInvoice(Hashids::decode($request->fees_id)[0]);
        Excel::import($type, request()->file('file'));

        $savedCount   =  $type->getRowCount();
        $unSavedRows  =  $type->getNotSavedCount();
        $unSavedRowsString  =   implode(",",$unSavedRows);
       // dd($savedCount);
            return redirect()->back()->with([
                'success'   =>  "$savedCount invoice saved, row(s) no $unSavedRowsString unable to save",
                'saved'     =>  $savedCount,
                'unSaved'   =>  $unSavedRows
            ]);
    }

    public function updateFinanceModuleAccountFees(Request $request){
//        dd($request->all());
        DB::beginTransaction();
        try {
            $myVal  =   Hashids::decode($request->myVal)[0];
            $check  =   FinanceModuleAccountFee::where([
                'acc_sess_id'   =>  $this->currentSessionId,
                'module_name'   =>  $request->module
            ])->first();
//            dd($check);
            if ($check<>null){
                if ($request->type=="account"){
                    $check->account_id =   $myVal;
                }
                else if ($request->type=="fees") {
                    $check->fees_id = $myVal;
                }
                $check->update();
                DB::commit();
                return response()->json([
                    'status' =>  'success',
                    'message'   =>  "Saved Successfully"
                ]);
            }
            else{

                $newModule  =   new FinanceModuleAccountFee();
                $newModule->acc_sess_id =   $this->currentSessionId;
                $newModule->module_name =   $request->module;
                if ($request->type=="account"){
                    $newModule->account_id =   $myVal;
                }
                else if ($request->type=="fees") {
                    $newModule->fees_id = $myVal;
                }
                $newModule->save();
                DB::commit();
                return response()->json([
                    'status' =>  'success',
                    'message'   =>  "Saved Successfully"
                ]);
            }

        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' =>  'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function deleteAllInvoices(Request $request){
//        dd($request->all());
        $fees_id    =   Hashids::decode($request->fid)[0];
        $allFeesInvoices    =   FinanceInvoice::where('fees_id','=',$fees_id)->get(['id','tot_paid_amount']);
//        dd($allFeesInvoices);
        DB::beginTransaction();
        try {
            foreach ($allFeesInvoices as $invoice){
                if ($invoice->tot_paid_amount==0||$invoice->tot_paid_amount==null){
                    FinanceInvoice::destroy($invoice->id);
                }
            }
            DB::commit();
            return redirect()->back()->with('success',"Unpaid Invoices Deleted");
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function saveLateFine(Request $request){
//        dd($request->all());
        $request->validate([
            'fine_name' =>  "required",
            'start'     =>  "required",
            'end'     =>  "required",
            'interval'     =>  "required",
            'qty'     =>  "required",
            'type'     =>  "required",
        ]);
        DB::beginTransaction();
        try{
            $lateFees   =   new LateFee();
            $lateFees->name =   $request->fine_name;
            $lateFees->save();

            foreach ($request->start as $key=>$st){
                $rule   =   new LateFeeRule();
                $rule->late_fees_id =   $lateFees->id;
                $rule->start =   $request->start[$key];
                $rule->end =   $request->end[$key];
                $rule->interval =   $request->interval[$key];
                $rule->qty =   $request->qty[$key];
                $rule->type =   $request->type[$key];
                $rule->save();
            }

            DB::commit();
            return redirect()->back()->with('success','Save Successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function deleteFine(Request $request){
//        dd($request->all());
        $late_id    =   Hashids::decode($request->fine_id)[0];
        DB::beginTransaction();
        try {
            LateFee::destroy($late_id);
            DB::commit();
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "Fine Deleted Successful"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'    =>  "error",
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function getFeesAccountFineDetail(Request $request){
        $fess_id    =   Hashids::decode($request->feesId)[0];
        $account_id =   "";
        $late_fee_id =   "";
        $fees   =   FinanceFee::findOrFail($fess_id,['account_id','late_fee_id']);
//        dd($fees->account_id,$fess_id);
        if ($fees->account_id<>null){
            $account_id =  $fees->account_id;
        }
        if ($fees->late_fee_id<>null){
            $late_fee_id    =   $fees->late_fee_id;
        }
        return response()->json([
            'status'    =>  "success",
            'data'      =>  [
                'account_id'    =>  $account_id,
                'late_fee_id'    =>  $late_fee_id,
            ]
        ]);
    }

    public function updateFeesAccountLateFine(Request $request){
//        dd($request->all());
        $fess_id    =   Hashids::decode($request->fees_id)[0];
        $fees   =   FinanceFee::findOrFail($fess_id,['id','account_id','late_fee_id']);
        $count  =   0;
        if ($request->exists('account_no')){
            if ($fees->account_id!==$request->account_no){
                $fees->account_id   =   $request->account_no;
            }
            $count  =   1;
        }
        if ($request->exists('feesFine')) {
            if ($fees->late_fee_id !== $request->feesFine) {
                $fees->late_fee_id = $request->feesFine;
            }
            $count  =   1;
        }
        if ($count==1){
            $fees->update();
            return redirect()->back()->with("success",  "Update Successful");
        }
        else{
            return redirect()->back()->with("error",  "No option selected");
        }
    }

    public function allInvoiceLateFine(){
//        dd('aa');
        $allInvoices    =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
            ->where('fi.tot_amount',">",0)
            ->whereColumn('fi.tot_amount','<>', 'fi.tot_paid_amount')
            ->where('finance_fees.late_fee_id','<>',null)
            ->whereDate('fi.due_date',"<",Carbon::now()->format('Y-m-d'))
            ->where([
                'finance_fees.deleted_at'   =>  null,
                'finance_fees.status'   =>  "active",
                'fi.deleted_at'   =>  null,
                'fi.status'   =>  "active",
            ])
            ->get(['fi.id','finance_fees.late_fee_id','fi.invoice_id']);
       // dd($allInvoices);
        $fineCount  =   0;
        foreach ($allInvoices as $invoice){
//            dd($invoice);
            $value  =   $this->singleInvoiceLateFine($invoice->id);
            if ($value==1){
//                dd($invoice->id);
                $fineCount++;
            }
        }
        print Carbon::now() ." --- $fineCount fine invoice generated for invoice ". count($allInvoices).  "\n";
//        return Carbon::now() ." --- $fineCount fine invoice generated for invoice ". count($allInvoices);

    }

    public function singleInvoiceLateFine($invoiceId){
       // dd($invoiceId);
        DB::beginTransaction();
        try {
            $fineFees   =   FinanceModuleAccountFee::where([
                'module_name'   =>  "InvoiceFine",
                'acc_sess_id'   =>  MyHelper::currentSessionId()
            ])
                ->first(['fees_id','merge']);
//            dd(MyHelper::currentSessionId());
//            dd($fineFees);
            if ($fineFees) {
                $invoice = FinanceFee::join('finance_invoices as fi', 'finance_fees.id', '=', 'fi.fees_id')
                    ->where('fi.tot_amount', ">", 0)
                    ->whereColumn('fi.tot_amount', '<>', 'fi.tot_paid_amount')
                    ->where('finance_fees.late_fee_id', '<>', null)
                    ->whereDate('fi.due_date', "<", Carbon::now()->format('Y-m-d'))
                    ->where('fi.id', '=', $invoiceId)
                    /*->where('fi.tot_paid_amount', '=', null)
                    ->orWhere('fi.tot_paid_amount', '>=',0)*/
                    ->where([
                        'finance_fees.deleted_at'   =>  null,
                        'finance_fees.status'   =>  "active",
                        'fi.deleted_at'   =>  null,
                        'fi.status'   =>  "active",
                    ])
                    ->first(['fi.id', 'finance_fees.late_fee_id','fi.due_date','fi.type','fi.type_id','fi.invoice_id','finance_fees.fees_name']);
          //  dd($invoice,$fineFees);
                if ($invoice<>null) {
//                    if ()
                    $total_days = Carbon::parse($invoice->due_date)->diffInDays(Carbon::now());
                    $total_days_initial = $total_days;
                    $applicableRules = LateFeeRule::where([
                        'late_fees_id' => $invoice->late_fee_id
                    ])
                        ->where('qty', ">=", 0)
                        ->where('start', "<=", $total_days)
                        ->orderBy('start', 'ASC')
                        ->get(['start', 'end', 'interval', 'qty', 'type']);
//                dd($applicableRules,$total_days,$invoice);
                    $total_fine = 0;
//                    dd('aa');
                    foreach ($applicableRules as $rule) {
                        if ($rule->end < $total_days) {
                            if ($rule->type == "amount") {
                                if ($rule->interval==0){
                                    $amt =  $rule->qty;
                                }
                                else {
                                    $amt = (int)(($rule->end - $rule->start + 1) / $rule->interval) * $rule->qty;
                                    $total_days -= $rule->end - $rule->start + 1;
                                }
                            } else {
                                //%
                            }
//                            dd($total_fine);
                            $total_fine += $amt;
//                        dd($total_days,$amt,$rule->end,$rule->start);

                        }
                        else {
                            if ($rule->type == "amount") {
//                                dd('aa');
                                if ($rule->interval==0){
                                    $amt =  $rule->qty;
                                }
                                else {
                                    $amt = (int)($total_days / $rule->interval) * $rule->qty;
                                }
//                            $total_days   =  $rule->start   -   $total_days;
                            } else {
                                //%
                            }
                            $total_fine += $amt;
//                        dd($total_days,$rule->interval,$amt,$rule->end,$rule->start,$rule->qty);
                        }
//                    elseif ()
                    }
//                dd($total_days_initial,$total_fine);

                    if ($fineFees->merge==1){
                        $getInvoice =   FinanceInvoice::findOrFail($invoiceId);
                        $getInvItem =   FinanceInvoiceItem::where([
                            'invoice_id'    =>  $getInvoice->id,
                            'item_name' =>  "Late Fine"
                        ])->first();
                        if ($getInvItem){
                            $getInvItem->rate   =   $total_fine;
                            $getInvItem->qty   =   1;
                            $getInvItem->original_tot   =   $total_fine;
                            $getInvItem->tot_amt = $total_fine;
                            $getInvItem->update();
                            $a  =   MyHelper::getInvoiceTotalForce(\Vinkla\Hashids\Facades\Hashids::encode($invoiceId));
                        }
                        else{
                            $newInvItem   =   new FinanceInvoiceItem();
                            $newInvItem->invoice_id   =   $getInvoice->id;
                            $newInvItem->item_name   =   "Late Fine";
                            $newInvItem->item_description   =   "Late Fine";
                            $newInvItem->rate   =   $total_fine;
                            $newInvItem->qty   =   1;
                            $newInvItem->original_tot   =   $total_fine;
                            $newInvItem->tot_amt = $total_fine;
                            $newInvItem->save();
//                            dd($newInvItem);
                            $a  =   MyHelper::getInvoiceTotalForce(\Vinkla\Hashids\Facades\Hashids::encode($invoiceId));
                        }
                        DB::commit();
//                        dd($a);
                        return 1;
                    }
                    else {
//                    $check_invoice_fine_invoice = LateFeeInvoice::where('invoice_id', $invoice->id)->first();
                        $check_invoice_fine_invoice = FinanceInvoice::join('late_fee_invoices as lfi', 'finance_invoices.id', '=', 'lfi.invoice_id')
                            ->where([
                                'lfi.invoice_id' => $invoice->id,
                                'finance_invoices.deleted_at' => null
                            ])->first();
                        if (!$check_invoice_fine_invoice) {
                         //   dd($total_fine);
                            //if new
                            if ($total_fine > 0) {
                                $fine_fees = FinanceFee::findOrFail($fineFees->fees_id);
                               /* $new_invoice = new FinanceInvoice();
                                $new_invoice->invoice_id = MyHelper::invoiceIdForAll();
                                $new_invoice->fees_name = "Late Fine for Invoice no: $invoice->invoice_id -- $invoice->fees_name";
                                $new_invoice->fees_id = $fine_fees->id;
                                $new_invoice->type = $invoice->type;
                                $new_invoice->type_id = $invoice->type_id;
                                $new_invoice->invoice_date = Carbon::now()->format('Y-m-d');
                                $new_invoice->due_date = Carbon::now()->format('Y-m-d');
                                $new_invoice->tot_amount = $total_fine;
                                $new_invoice->tot_paid_amount = 0;
                                $new_invoice->grand_total = $total_fine;
                                $new_invoice->grand_discount = 0;
                                $new_invoice->grand_tax = 0;
                                $new_invoice->description = $fine_fees->description;
                                $new_invoice->save();*/
                                $new_invoice = FinanceInvoice::where('id', $invoiceId)->first();
                                $tot_amount = $new_invoice->tot_amount+$total_fine;
                                $new_invoice->tot_amount = $tot_amount;
                                $new_invoice->grand_total = $tot_amount;
                                $new_invoice->update();

                                $fess_items = FinanceFeeItem::where([
                                    'fees_id' => $fineFees->fees_id
                                ])
                                    ->first();
                                if ($fess_items) {
                                    $new_invoice_item = new FinanceInvoiceItem();
                              //      $new_invoice_item->invoice_id = $new_invoice->id;
                                    $new_invoice_item->invoice_id = $invoiceId;
                                    $new_invoice_item->item_name = "Late Fine";
                                    $new_invoice_item->item_description = "Late Fine for Invoice no: $invoice->invoice_id -- $invoice->fees_name";
                                    $new_invoice_item->rate = $total_fine;
                                    $new_invoice_item->qty = 1;
                                    $new_invoice_item->original_tot = $total_fine;
                                    $new_invoice_item->fees_item_id = $fess_items->id;
                                    $new_invoice_item->save();

                                }
                                $invoice_fine_invoice = new LateFeeInvoice();
                                $invoice_fine_invoice->invoice_id = $invoice->id;
                                $invoice_fine_invoice->fine_invoice_id = $invoiceId;
                                $invoice_fine_invoice->save();
                                DB::commit();
                                return 1;
                            } else {
                                return 0;
                            }
                        } else {
//                    dd($check_invoice_fine_invoice);
                            $invoice1 = FinanceInvoice::where('id', $check_invoice_fine_invoice->fine_invoice_id)->first();
                            $invoice2 = FinanceInvoiceItem::where(['invoice_id' => $check_invoice_fine_invoice->fine_invoice_id])->where('item_name','<>',"Late Fine")->first();
                            if ($invoice1) {

                                    //   dd(($total_fine+$invoice2->original_tot)-$invoice1->grand_discount);
                                if ($total_fine !== $invoice1->tot_amount) {
                                    $original_tot = ($total_fine+$invoice2->original_tot)-$invoice1->grand_discount ;
                          //          $invoice1->due_date = Carbon::now()->format('Y-m-d');
                                    $invoice1->tot_amount = $original_tot;
                                    $invoice1->grand_total = $original_tot;
                                    $invoice1->update();

                                    $old_invoice_item = FinanceInvoiceItem::where([
                                        'invoice_id' => $invoice1->id,
                                        'item_name' => "Late Fine"
                                    ])->first();
                                    $old_invoice_item->rate = $total_fine;
                                    $old_invoice_item->original_tot = $total_fine;
                                    $old_invoice_item->update();
                                    DB::commit();
                                    return 1;
                                }
                            } else {
                                return 0;
                            }
                        }
                    }
                }
                else{
                    return 0;
                }
            }
            else{
                return 0;
                //dd('Late Fine Fees not selected');
            }
        }
        catch (\Exception $e){
//            dd($e->getMessage());
            print $e->getMessage();
            DB::rollBack();
            return 0;
        }


    }

    public function allFees(){
        $allFinanceFees      =  FinanceFee::where([
            'status'            =>  'active',
            'acc_session_id'    =>  $this->currentSessionId
        ])
            ->orderBy('fees_name',"ASC")
            ->get(['id','fees_name']);

        return response()->json([
            'status'    =>  "success",
            'data'      =>  $allFinanceFees
        ]);
    }

    public function generateTransportFees(Request $request){
//        dd($request->all());
        $check  =   FinanceModuleAccountFee::where([
            'module_name'   =>  "Transport",
            'acc_sess_id'   =>  $this->currentSessionId
        ])->first();
        if($check){
            $fees_id   =    $check->fees_id;
//            $sinFee   =   FinanceFee::findOrFail($fees_id);
            //students-if not generated then generate
            $allStudents    =   MyHelper::allUsers('students_id',$this->currentSessionId)['details'];
            $count  =   0;
//            dd($allStudents);
            foreach ($allStudents as $std){
//                $invoice_date   =   Carbon::parse($sinFee->invoice_date);
//                $due_date       =   Carbon::parse($sinFee->due_date);
//                dd($invoice_date->format('F'),$invoice_date->format('Y'));
                if ($std['stoppage_id']<>null) {
//                    dd($std);
                    $stoppage = VehicleRouteStoppage::findOrFail($std['stoppage_id'], ['price']);
                    $stp_amt = $stoppage->price;
                    $noOfFees = $check->nooffees;
                    $interval = $check->interval;
                    if ($check->merge==0) {
                        $fees_id = $check->fees_id;
                        if ($fees_id==null||$fees_id=="") {
//                                dd('diff');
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
                                ->select('ff.*', 'fft.fees_type as fees_type_name')
                                ->get();
//                                dd($allTransportFees);
                            foreach ($allTransportFees as $tf){
                                $fees_tot   =   MyHelper::getFeesTotal($tf->id);
                                //admission & monthly
                                $invoice = FinanceInvoice::where([
                                    'fees_id' => $tf->id,
                                    'type' => "student",
                                    'type_id' => $std['id'],
//                                    'tot_paid_amount'   =>  0
                                ])->first();
                                if (!$invoice){
                                    $dy_invoice_id = MyHelper::invoiceIdForAll();
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id = $tf->id;
                                    $newInvoice->fees_name = $tf->fees_name;
                                    $newInvoice->invoice_id = $dy_invoice_id;
                                    $newInvoice->type = "student";
                                    $newInvoice->type_id = $std['id'];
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

                                    /*if ($fees_tot==0){

                                    }
                                    elseif($fees_tot>0){

                                    }
                                    else{

                                    }*/
                                    if($fees_tot==0) {
                                        $tot = $stp_amt * $interval;
//                                        if ($check_item->tot_amt!==$tot) {
                                        $inv_item = FinanceInvoice::join('finance_invoice_items as fii','finance_invoices.id','fii.invoice_id')
                                            ->where([
                                                'fii.invoice_id' => $invoice->id,
                                                'finance_invoices.deleted_at' => null,
                                                'fii.deleted_at' => null,
                                            ])
                                            ->whereDate('finance_invoices.invoice_date', '>', Carbon::now())
                                            ->first();
                                        if ($inv_item) {
//                                                dd($inv_item);
                                            $getInvoiceItem =   FinanceInvoiceItem::findOrfail($inv_item->id);
//                                                dd($getInvoiceItem);
                                            $getInvoiceItem->rate = $tot;
                                            $getInvoiceItem->qty = 1;
                                            $getInvoiceItem->original_tot = $tot;
                                            $getInvoiceItem->tot_amt = $tot;
                                            $getInvoiceItem->update();
                                            $a = MyHelper::getInvoiceTotalForce(\Vinkla\Hashids\Facades\Hashids::encode($invoice->id));
                                        } else {
                                        }
                                    }
                                    else{
                                        //admission fees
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
                                'type_id' => $std['id'],
                                'fees_id' => $fees_id
                            ])->exists()) {
                                //
                                $stoppage = VehicleRouteStoppage::findOrFail($std['stoppage_id'], ['price']);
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
                                    $newInvoice->type_id = $std['id'];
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
                    else{
//                        dd($std);
                        $session_std    =   AcademicStudentSession::where([
                            'session_id'    =>    $this->currentSessionId,
                            'section_id'    =>      $std['section_id'],
                            'student_id'    =>      $std['id']
                        ])->first();
                        $my_section    =   Section::findOrFail($std['section_id'],['classid']);
//                        dd($my_section);
                        $myClassFees   =   DB::table('finance_fees as ff')
                            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                            ->where([
                                'ff.status'         =>  'active',
                                'ff.acc_session_id'         =>  $this->currentSessionId,
                                'ff.deleted_at'     =>  null,
                                'ffp.deleted_at'    =>  null,
                                'ffp.payer_type'    =>  'class',
                                'ffp.payer_id'      =>  $my_section->classid,
                            ])
                            ->where('admission_type','=',null)
                            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                            ->get();
//                        dd($myClassFees);
                        $myClassFees1   =   DB::table('finance_fees as ff')
                            ->join('finance_fee_payers as ffp','ff.id','=','ffp.fees_id')
                            ->where([
                                'ff.status'         =>  'active',
                                'ff.acc_session_id'         =>  $this->currentSessionId,
                                'ff.deleted_at'     =>  null,
                                'ffp.deleted_at'    =>  null,
                                'ffp.payer_type'    =>  'class',
                                'ffp.payer_id'      =>  $my_section->classid,
                            ])
                            //                ->where('admission_type','=',null)
                            ->where('admission_type','=',$session_std->admission_type)
                            ->select('ff.id','ff.invoice_date','ff.due_date','ff.discount_label','ff.discount_qty','ff.discount_type','ff.fees_name','ff.admission_type')
                            ->get();
                        $myClassFeesRes =   $myClassFees->merge($myClassFees1);
//                        dd($myClassFeesRes);
                        foreach ($myClassFeesRes as $sinFee){
                            //dd($sinFee);
                            $invoice    =   FinanceInvoice::where([
                                'fees_id'   =>  $sinFee->id,
                                'type'      =>  "student",
                                'type_id'   =>  $std['id'],
                            ])->first();
//                            dd($invoice);
                            if ($invoice) {
                                if (!DB::table('finance_invoices as fi')
                                    ->join('finance_invoice_items as fff','fi.id','=','fff.invoice_id')
                                    ->where([
                                        'fff.item_name' => "Transport fees",
                                        'fi.fees_id'   =>  $sinFee->id,
                                        'fi.type'      =>  "student",
                                        'fi.type_id'   =>  $std['id'],
                                        'fff.deleted_at'    =>  null,
                                        'fi.deleted_at'    =>  null
                                    ])->exists()) {
//                                    dd('aa');
                                    $stoppage = VehicleRouteStoppage::findOrFail($std['stoppage_id'], ['price']);
                                    $stp_amt = $stoppage->price;
                                    $noOfFees = $check->nooffees;
                                    $interval = $check->interval;
                                    $newItem = new FinanceInvoiceItem;
                                    $newItem->invoice_id = $invoice->id;
                                    $newItem->item_name = "Transport fees";
                                    $newItem->item_description = "Transport fees";
                                    $newItem->rate = $stp_amt * $interval;
                                    $newItem->qty = 1;
                                    $newItem->original_tot = $stp_amt;
//                                $newItem->fees_item_id = $single_item->id;
                                    $newItem->save();
                                    $invoice->tot_amount = $invoice->tot_amount + $newItem->rate;
                                    $invoice->update();
                                }
                                else{
//                                    dd('else');
                                }
                            }
                        }
                    }
//                dd('cc');
                }
//                dd('ss');

            }
            return redirect()->back()->with('success',"Invoices generated for: $count users");
        }
        else{
            return redirect()->back()->with('error','Please select fees for Transport Module');
        }
    }

    public function moduleAccountValueUpdate(Request $request){
       // dd($request->type);
        try {
            if($request->fees == "Hostel"){
                $finance_module_hostel = FinanceModuleAccountFee::where([
                    'acc_sess_id'   =>  $this->currentSessionId,
                    'module_name'   =>  'Hostel',
                ])->first();
                if($finance_module_hostel){
                    $updateFieldValue = FinanceModuleAccountFee::findOrFail($finance_module_hostel->id);
                    if($request->val!==null) {
                        if ($request->type == "fees") {
                            $updateFieldValue->nooffees  =  $request->val;
                        } elseif ($request->type == "interval") {
                            $updateFieldValue->interval  =  $request->val;
                        }
                    }
                    $updateFieldValue->update();
                }
            }
            elseif ($request->fees == "Transport"){
                $finance_module_transport = FinanceModuleAccountFee::where([
                    'acc_sess_id'   =>  $this->currentSessionId,
                    'module_name'   =>  'Transport',
                ])->first();
                if($finance_module_transport){
                    $updateFieldValue = FinanceModuleAccountFee::findOrFail($finance_module_transport->id);
                    if($request->val!==null) {
                        if ($request->type == "fees") {
                            $updateFieldValue->nooffees  =  $request->val;
                        } elseif ($request->type == "interval") {
                            $updateFieldValue->interval  =  $request->val;
                        }
                    }
                    $updateFieldValue->update();
                }
            }






            /*if($request->fees!==null){
                $updateFieldValue->nooffees  =  $request->fees;
            }
            if($request->Interval!==null){
                $updateFieldValue->interval  =  $request->Interval;
            }*/


            return response()->json([
                'status'    =>  'success',
                'message'   =>  'Updated Successful'
            ]);
        }
        catch (\Exception $e){
            return response()->json([
                'status'    =>  'error',
                'message'   =>  $e->getMessage()
            ]);
        }
    }

    public function deleteInvoicePayment(Request $request){
       // dd($request->all());
        $invoice =   FinanceInvoicePayment::where('id',$request->id)->first();

        $invoiceId  = $invoice->invoice_id;
     //   $invoicePayments = FinanceInvoicePayment::where(['invoice_id' => $invoiceId]);

        if($invoice->exists()){
            $unpay  =   FinanceInvoice::findOrFail($invoiceId);
            $unpay->tot_paid_amount = $unpay->tot_paid_amount - $invoice->paid_amount  ;
            $unpay->update();
            $invoice->delete();
        }
       // dd($unpay);

        return response()->json([
            'status'  => 'success',
            'message' => 'Payment deleted successfully',
        ]);
    }


    public function retrieveDiscountStudents(Request $request){
        $searchKey  =   $request->unique_id;
        $currSessId       =   $this->currentSessionId;
//        dd($currSessId);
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
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student",$currSessId);
                }
            }
        }
        else{
            dd('other 2');
        }

        $login = Login::where(['unique_id' => $searchKey])->first();
        $admittedStudent = AdmittedStudent::where(['id' => $login->user_id])->first();
      //  dd($admittedStudent);

   //     $sec_studs  =   MyHelper::getStudentList($admittedStudent->section_id,$this->currentSessionId);
        $sec_studs['details']  =   MyHelper::singleUserDetail($login->user_id,'student');
        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        $allClasses  =   MyHelper::academic('classes',$this->currentSessionId);
        $sectionID          =   Section::findOrFail($admittedStudent->section_id);
        $allClassSections    =   MyHelper::academic('sections',$this->currentSessionId,$sectionID->classid);
       // dd($sec_studs['details']['id']);
        $allDiscounts   =   FinanceFeesDiscount::all();

            $std_discount   =   FinanceFeesStudentDiscount::where([
                'student_id'    =>  $sec_studs['details']['id']
            ])->get();

            $sec_studs['details']['discount'] =   $std_discount;

        $data   =   [
            'show'  =>  1,
            'allCourses'    =>  $allCourses,
            'allClasses'    =>  $allClasses,
            'clas'  =>  $sectionID->classid,
            'section'  =>  $admittedStudent->section_id,
            'allClassSections'  =>  $allClassSections,
            'sec_studs' =>  $sec_studs,
            'allDiscounts'  =>  $allDiscounts,
            'applications'      =>  $studentsArray,
            'selectedSessId'    =>  $currSessId,
            'unique_id'         =>  $request->unique_id,
        ];

        return view('finance.fees_discount_assign_new',$data);
    }

    public function checkFinanceTransactionId(Request $request){
//        dd($request->all());
        if ($request->invoiceId!=="cash" && $request->invoiceId!=="bank collect"){
            $finSetting =   FinanceSetting::first();
            if ($finSetting){
                if ($finSetting->transaction_id_unique==1){
                    if (FinanceInvoicePayment::where([
                        'transaction_id'    =>  $request->invoiceId
                    ])->exists()){
                        return response()->json([
                            'status'    =>  "error",
                            'message'   =>  "Transaction Id already exists"
                        ]);
                    }
                }
            }
        }
        return response()->json([
            'status'    =>  "error1",
            'message'   =>  "N/A"
        ]);
    }

    public function checkInvoiceFine(Request $request){
//        dd($request->all());
        $invoiceId =   Hashids::decode($request->invoiceId)[0];
        $invoice_details    =   FinanceInvoice::findOrFail($invoiceId);
//        dd($invoiceId,$invoice_details);
//        dd(Carbon::parse($invoice_details->due_date)->lt(Carbon::parse($request->date)));
        if (Carbon::parse($invoice_details->due_date)->lt(Carbon::parse($request->date))){
            $invoice = FinanceFee::join('finance_invoices as fi', 'finance_fees.id', '=', 'fi.fees_id')
                ->where('fi.tot_amount', ">", 0)
                ->whereColumn('fi.tot_amount', '<>', 'fi.tot_paid_amount')
                ->where('finance_fees.late_fee_id', '<>', null)
                ->whereDate('fi.due_date', "<", Carbon::parse($request->date))
                ->where('fi.id', '=', $invoiceId)
                ->where([
                    'finance_fees.deleted_at'   =>  null,
                    'finance_fees.status'   =>  "active",
                    'fi.deleted_at'   =>  null,
                    'fi.status'   =>  "active",
                ])
                ->first(['fi.id', 'finance_fees.late_fee_id','fi.due_date','fi.type','fi.type_id','fi.invoice_id','finance_fees.fees_name','fi.fees_id']);
//            dd(Carbon::parse($invoice->due_date)->diffInDays(Carbon::parse($request->date)),Carbon::parse($invoice->due_date),Carbon::parse($request->date));

            if ($invoice<>null) {
                $total_days = Carbon::parse($invoice->due_date)->diffInDays(Carbon::parse($request->date));
                $total_days_initial = $total_days;
                $applicableRules = LateFeeRule::where([
                    'late_fees_id' => $invoice->late_fee_id
                ])
                    ->where('qty', ">=", 0)
                    ->where('start', "<=", $total_days)
                    ->orderBy('start', 'ASC')
                    ->get(['start', 'end', 'interval', 'qty', 'type']);
//                dd($total_days);
                $total_fine = 0;
//                dd($total_days,$applicableRules);
                foreach ($applicableRules as $rule) {
                    if ($rule->end < $total_days) {
                        if ($rule->type == "amount") {
                            if ($rule->interval==0){
                                $amt =  $rule->qty;
                            }
                            else {
                                $amt = (int)(($rule->end - $rule->start + 1) / $rule->interval) * $rule->qty;
                                $total_days -= ($rule->end - $rule->start) + 1;
                            }
//                            dd($total_days,$rule->end,$rule->start);
                        } else {
                            //%
                        }
//                            dd($total_fine);
                        $total_fine += $amt;
//                        dd($total_days,$amt,$rule->end,$rule->start);

                    }
                    else {
                        if ($rule->type == "amount") {
                            if ($rule->interval==0){
                                $amt =  $rule->qty;
                            }
                            else {
//                                dd('aa');
                                $amt = (int)($total_days / $rule->interval) * $rule->qty;
                            }
//                            $total_days   -=  $total_days;
                        } else {
                            //%
                        }
//                        dd($total_fine);
                        $total_fine += $amt;
//                        dd($total_fine,$total_days,$amt,$rule->end,$rule->start,$rule->qty);
                    }
//                    elseif ()
                }
//                dd($total_days_initial,$total_fine);
                return response()->json([
                    'status'    =>  "success",
                    'data'      =>  $total_fine,
                    'days'      =>  $total_days_initial
                ]);

            }
            else{
                return response()->json([
                    'status'    =>  "success",
                    'data'      =>  0,
                    'days'      =>  0,
                    'aa'        =>  "invoice==null"
                ]);
            }
        }
        return response()->json([
            'status'    =>  "success",
            'data'      =>  0,
            'days'      =>  0,
            'aa'        =>  0
        ]);
    }

    public function addInvoiceFineItem(Request $request){
     //   dd($request->all());
        DB::beginTransaction();
        try {
            $invoiceId = Hashids::decode($request->invoiceId)[0];
            $invItemCheck = FinanceInvoiceItem::where([
                'invoice_id' => $invoiceId,
                'item_name' => "Late Fine"
            ])->first();
            if ($invItemCheck) {
                $invItemCheck->rate = $request->fineAmt;
                $invItemCheck->qty = 1;
                $invItemCheck->original_tot = $request->fineAmt;
                $invItemCheck->tot_amt = $request->fineAmt;
                $invItemCheck->update();
            } else {
                $newItem = new FinanceInvoiceItem();
                $newItem->invoice_id = $invoiceId;
                $newItem->item_name = "Late Fine";
                $newItem->item_description = "Late Fine";
                $newItem->rate = $request->fineAmt;
                $newItem->qty = 1;
                $newItem->original_tot = $request->fineAmt;
                $newItem->tot_amt = $request->fineAmt;
                $newItem->save();

            }
            $invoiceDetail  =   FinanceInvoice::findOrFail($invoiceId,['id','invoice_id','fees_id','type','type_id','invoice_date','due_date','discount_label','discount_qty','discount_type','tot_amount','tot_paid_amount']);
            $invoiceItem = FinanceInvoiceItem::where('invoice_id', '=', $invoiceId)->get(['id','item_name', 'item_description', 'rate', 'qty','discount','dis_type']);
            $grand_total  =   0;
            foreach ($invoiceItem as $key => $singleItem) {
                $grand_total  =   $grand_total  +($singleItem->rate * $singleItem->qty);
            }

            //update
            $invoiceDetail->tot_amount      =   $grand_total;
            if ($invoiceDetail->tot_paid_amount==null) {
                $invoiceDetail->tot_paid_amount = 0;
            }
            $invoiceDetail->grand_total     =   $grand_total;
            $invoiceDetail->update();
//            dd($invoiceDetail);
            //update

            DB::commit();
            return response()->json([
                'status' => "success",
                'message' => "successful",
                'grandAmt'  =>  $invoiceDetail->tot_amount
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => "error",
                'message' => $e->getMessage()
            ]);
        }
    }

    public function retrievePaymentMethod(Request $request){
        $payment_ids    =   $request->values;
        foreach ($payment_ids as $key=>$sinInv){
            $Payment    =   FinanceInvoicePayment::where('id','=',$sinInv)->first(['id']);

            $myData[$key]['id']   =   $Payment;
        }
        //dd($myData);
        return response()->json([
            'status'    =>  'success',
            'myData'    =>  $myData,
        ]);
    }

    public function transferPayment(Request $request){

        $payment_ids    =   explode(',',$request->payment_ids);

        foreach ($payment_ids as $pay){
            $payment = FinanceInvoicePayment::findOrFail($pay);
            $payment->account_id = $request->account;
            //dd($payment);
            $payment->update();
        }
        return redirect()->back()->with('success', 'Account Transfer Successfully');
    }

    public function ClassSectionFees(Request $request){
        $currSessId =   $this->currentSessionId;


        $classes = MyHelper::academic('classes',$this->currentSessionId);
        //           dd($classes);
        $sections =  MyHelper::academic('sections',$this->currentSessionId);

        $sectionId  =   null;
        $classId    =   null;
        $show       =   0;
        $allSections    =   [];

        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);

        return view('finance.Class-Section-fees',[
            'classes'   =>  $classes,
            'sections'   =>  $sections,
            'allCourses'        =>  $allCourses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,
            'clas'              =>  "",
            'section_id'              =>  "",
        ]);

    }

    public function retrieveClassSectionFees(Request $request){
       // dd($request->all());
        $currSessId =   $this->currentSessionId;
        $allFinanceFees     =   DB::table('finance_fees as ff')
            ->join('finance_fee_payers','finance_fee_payers.fees_id','=','ff.id')
            ->where([
                'ff.status'            =>  'active',
                'ff.acc_session_id'    =>  $this->currentSessionId,
                'ff.deleted_at'          =>  null,
                'finance_fee_payers.deleted_at'          =>  null,
                'finance_fee_payers.payer_id' => $request->clas
            ])
            ->select('ff.*','finance_fee_payers.fees_id')
            ->orderBy('ff.invoice_date', 'ASC')
            ->get();
    //    dd($allFinanceFees);

           /* $FeesPayer = FinanceFeePayer::where([
                'payer_type' => "class",
                'payer_id' => $request->clas
            ])->get();*/

           /* foreach ($allFinanceFees as $key=>$fees){
                $allFinanceInvoice = FinanceInvoice::where(['fees_id' => $fees->id])->get();
                $allFinanceFees[$key]->invoice = $allFinanceInvoice;
            }*/

     //   dd($allFinanceFees);


        //active users start
        $users = Active::users()->get();
        foreach ($users as $key=>$usr) {
            $login  =   Login::findOrFail($usr->user_id,['user_type','user_id']);
            $users[$key]->user_type =   $login->user_type;
        }

        //active users end
        $classes = MyHelper::academic('classes',$this->currentSessionId);
        //           dd($classes);
        $sections =  MyHelper::academic('sections',$this->currentSessionId);

        $sectionId  =   null;
        $classId    =   null;
        $show       =   1;
        $allSections    =   MyHelper::academic('sections',$currSessId,$request->clas);

        $allCourses  =   MyHelper::academic('courses',$this->currentSessionId);
        if ($request->section<>null) {
            $allStudents = MyHelper::allUsers('students', $currSessId, null, $request->section,null,'active');
            $names = array();
            $details = [];

            foreach ($allStudents as  $details)
            {
                foreach ($details as  $key=>$val)
                {
                    $names[$key] = $val['roll_number'];
                }
            }

            array_multisort($names, SORT_ASC, $details);
        }

        return view('finance.Class-Section-fees',[
            'allFinanceFees'    =>  $allFinanceFees,
            'classes'   =>  $classes,
            'sections'   =>  $sections,
            'allCourses'        =>  $allCourses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,
            /*'FeesPayer'              =>  $FeesPayer,*/
            'section_id'        =>  $request->section,
            'clas'              =>  $request->clas,
            'details'  =>  $details,
            'sess_id'  =>  $this->currentSessionId,
        ]);

    }

    public function ReeRangeDelete(Request $request){
        SessionRange::findOrFail($request->fee_range_id)->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Fees deleted successfully.',
        ]);
    }

    public function FeesPaymentImport(Request $request)
    {
        $type = new ImportFeesPayment($request->payment_method,$request->account_no);
        Excel::import($type, request()->file('file'));

        /*$savedCount   =  $type->getRowCount();
        $unSavedRows  =  $type->getNotSavedCount();
        $unSavedRowsString  =   implode(",",$unSavedRows);*/
        return redirect()->back()->with([
            /*   'success'   =>  "$savedCount user saved, row(s) no $unSavedRowsString unable to save",
               'saved'     =>  $savedCount,
             'unSaved'   =>  $unSavedRows*/
            'success'   =>  "Fess Payment Successfull"
        ]);
    }

    public function collectFeesNew(Request $request){
        /* return view('finance.collect_fees',[
             'show'          =>  false,
             'unique_id'     =>  null,
             'current_data'  =>   Carbon::now()->format('Y-m-d')
         ]); */
        return view('finance.collect_fees_new1',[
            'show'          =>  false,
            'unique_id'     =>  null,
            'current_data'  =>   Carbon::now()->format('Y-m-d'),
            'account_id_selected'   =>  ""
        ]);
    }

    public function retrieveCollectFeesNewSessid(Request $request){
        $login = Login::where(['unique_id' => $request->unique_id])->first();

        $Session_Student = AcademicStudentSession::where(['student_id' => $login->user_id])->latest()->limit(1)->first();
     //   dd($Session_Student->session_id);

        if ($request->unique_id==null){
            return redirect()->back()->with('error','Unique Id cant be null');
        }
        /*if($request->session_id=="prev"){
            //dd('aa');
        }*/
        $unique_id  =   $request->unique_id;
        $user_login =   Login::where('unique_id',$unique_id)->first(['user_type','user_id','id']);
        if (!$user_login){
            return redirect()->back()->with('error','Invalid Unique Id');
        }
        $user_type  =   $user_login->user_type;
        $user_type_id  =   $user_login->user_id;
        $current_session    =   AcademicSession::findOrFail($Session_Student->session_id);
        $prev_session_ids   =   AcademicSession::where('end_date','<',$current_session->start_date)->pluck('id');
        $sessionRange   =   SessionRange::where([
            'acc_sess_id'   =>  $Session_Student->session_id
        ])->get(['*']);
        if ($request->session_id=="prev"){
            if (count($sessionRange)>0) {
                foreach ($sessionRange as $ranKey => $range) {
//            dd($prev_session_ids);
                    $allInvoices = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => $user_type,
                            'fi.type_id' => $user_type_id,
                        ])
                        ->where('fi.invoice_date', '>=', $range->start_date)
                        ->where('fi.invoice_date', '<=', $range->end_date)
                        ->whereIn('ff.acc_session_id', $prev_session_ids)
                        ->orderBy('ff.invoice_date', "DESC")
                        ->get();
                    $sessionRange[$ranKey]->allInvoices = $allInvoices;
                }
            }
            else{
                $allInvoices = DB::table('academic_sessions as acc_sess')
                    ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                    ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                    ->where([
                        'ff.deleted_at' => null,
                        'fi.deleted_at' => null,
                        'fi.type' => $user_type,
                        'fi.type_id' => $user_type_id,
                    ])
                    ->whereIn('ff.acc_session_id', $prev_session_ids)
                    ->orderBy('ff.invoice_date', "DESC")
                    ->get();
            }
        }
        else {
            if (count($sessionRange)>0) {
                foreach ($sessionRange as $ranKey => $range) {
                    $allInvoices = DB::table('academic_sessions as acc_sess')
                        ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                        ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                        ->where([
                            'ff.deleted_at' => null,
                            'fi.deleted_at' => null,
                            'fi.type' => $user_type,
                            'fi.type_id' => $user_type_id,
                            'ff.acc_session_id' => $Session_Student->session_id,
                        ])
                        ->orderBy('ff.invoice_date', "ASC")
                        ->where('fi.invoice_date', '>=', $range->start_date)
                        ->where('fi.invoice_date', '<=', $range->end_date)
//                            ->select('*')
                        ->get();
                    $sessionRange[$ranKey]->allInvoices = $allInvoices;
                }
            }
            else{
                $allInvoices = DB::table('academic_sessions as acc_sess')
                    ->join('finance_fees as ff', 'acc_sess.id', '=', 'ff.acc_session_id')
                    ->join('finance_invoices as fi', 'ff.id', '=', 'fi.fees_id')
                    ->where([
                        'ff.deleted_at' => null,
                        'fi.deleted_at' => null,
                        'fi.type' => $user_type,
                        'fi.type_id' => $user_type_id,
                        'ff.acc_session_id' => $Session_Student->session_id,
                    ])
                    ->orderBy('ff.invoice_date', "ASC")
                    ->get();
            }
        }

        if (count($sessionRange)>0) {
            foreach ($sessionRange as $ranKey => $range) {
                foreach ($range->allInvoices as $key => $sinInv) {
                    $invoiceItems = DB::table('finance_invoices as inv')
                        ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                        ->where([
                            'inv.id' => $sinInv->id,
                            'inv.deleted_at' => null,
                            'item.deleted_at' => null,
                        ])
//                                ->get('*');
                        ->sum(DB::raw('qty * rate'));
                    $sessionRange[$ranKey]->$allInvoices[$key]['items_total'] = $invoiceItems;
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
                                foreach ($item_discount as $abiDis) {
//                            dd($item_discount,$user_login->user_id);
                                    if (FinanceFeesStudentDiscount::where([
                                        'discount_id' => $abiDis->id,
                                        'student_id' => $user_login->user_id
                                    ])->exists()) {
                                        $abi_item_single_discount += $abiDis->percentage;
                                    }
                                }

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
            }
        }
        else{
            foreach ($allInvoices as $key => $sinInv) {
                $invoiceItems = DB::table('finance_invoices as inv')
                    ->join('finance_invoice_items as item', 'inv.id', '=', 'item.invoice_id')
                    ->where([
                        'inv.id' => $sinInv->id,
                        'inv.deleted_at' => null,
                        'item.deleted_at' => null,
                    ])
//                                ->get('*');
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
                            foreach ($item_discount as $abiDis) {
//                            dd($item_discount,$user_login->user_id);
                                if (FinanceFeesStudentDiscount::where([
                                    'discount_id' => $abiDis->id,
                                    'student_id' => $user_login->user_id
                                ])->exists()) {
                                    $abi_item_single_discount += $abiDis->percentage;
                                }
                            }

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
        }
//        dd($sessionRange);

        $original_total = $allInvoices->sum('items_total');
//        dd($original_total);
        $abi_total = $allInvoices->sum('tot_amount');
        $discount_total = $allInvoices->sum('discount_amount');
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
                'session_id'=>$Session_Student->session_id,
                'student_id'=>$user_type_id
            ])->exists())
            {
                //dd('bb');
                //$singleDetail = AdmittedStudent::findOrFail($user_type_id);
                //$studentAcademic = (object)MyHelper::studentAcademic($user_type_id, $singleDetail->section_id);
                $userDetails = (object)MyHelper::singleUserDetail($user_type_id, "student",$Session_Student->session_id);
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
                    'status' => "paid"
                ])->orderBy('created_at', 'DESC')->get(['id', 'created_at', 'transaction_id']);
                foreach ($myMultiPayment as $key => $SinMulti) {
                    $invoice_ids = MultipaymentInvoice::where('multipayment_id', $SinMulti->id)->get(['invoice_id']);
                    $tot = 0;
                    $paid = 0;
                    $fee_detail = [];
                    $first_payment_date = "";
                    $fee_session    =   [];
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
                        $fee_session[] = AcademicSession::join('finance_fees as ff','academic_sessions.id','=','ff.acc_session_id')
                            ->where('ff.id',$inv->fees_id)->pluck('academic_sessions.session_name');
                    }
                    $myMultiPayment[$key]->total = $tot;
                    $myMultiPayment[$key]->paid = $paid;
                    $myMultiPayment[$key]->fees_detail = $fee_detail;
                    $myMultiPayment[$key]->payment_date = $first_payment_date;
                    $myMultiPayment[$key]->fee_session = $fee_session;
                }
//            dd($myMultiPayment);
                //end multi payment

                //
                $total_invoice_amt  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $Session_Student->session_id
                    ])
                    ->sum('tot_amount');
                $total_invoice_amt_paid  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $Session_Student->session_id
                    ])
                    ->sum('tot_paid_amount');
                $total_invoice_amt_due_till_today  =   FinanceFee::join('finance_invoices as fi','finance_fees.id','=','fi.fees_id')
                    ->where([
                        'fi.type'  =>  $user_type,
                        'fi.type_id'   =>  $user_type_id,
                        'finance_fees.acc_session_id'   =>  $Session_Student->session_id,
                        'fi.tot_paid_amount'    =>  0
                    ])
                    ->whereDate('fi.invoice_date','<',Carbon::now())
                    ->sum('tot_amount');
                $total_invoice_amt_unpaid_prev_session  =   0;
                $current_session_start_date =   AcademicSession::findOrFail($Session_Student->session_id,['start_date']);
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
        $allFinanceAccount   =  FinanceAccount::where('status','=','active')->orderBy('account_name','ASC')->get();

        $current_data   =   Carbon::now()->format('Y-m-d');
        $my_fin_id  =   FinanceAccount::where([
            'online'    =>  0,
            'status'    =>  'active'
        ])->first();
        if ($my_fin_id){
            $account_id_selected    =   $my_fin_id->id;
        }
        else{
            $account_id_selected    =   1;
        }
//        dd($my_fin_id);
        $allInvoiceItems = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
            ->join('finance_invoice_items as fii','fii.invoice_id','fi.id')
            ->where([
                'finance_fees.acc_session_id' => $Session_Student->session_id,
                'fi.type' => 'student',
                'fi.type_id' => $user_login->user_id,
                'fii.item_name' => 'Late Fine',
                'finance_fees.status' => 'active',
                'fi.status' => 'active',
                'fii.deleted_at' => null,
                'fi.deleted_at' => null,
                'finance_fees.deleted_at' => null,
            ])->get(['fii.tot_amt','fi.tot_amount','fi.tot_paid_amount','fi.id']);

        foreach ($allInvoiceItems as $key_item=>$Items){
            if($Items->tot_amount == $Items->tot_paid_amount){
                $allInvoiceItems[$key_item]->paid = $Items->tot_amt;
            }
            else{
                $allInvoiceItems[$key_item]->unpaid = $Items->tot_amt;
            }
        }

        $allInvoiceItemsPaid = $allInvoiceItems->sum(['paid']);
        $allInvoiceItemsUnpaid = $allInvoiceItems->sum(['unpaid']);
        $AcademicSession = AcademicSession::where(['id'  => $Session_Student->session_id])->first();

        return view('finance.collect_fees_new1',[
            'show'                      =>  true,
            'allInvoices'               =>  $allInvoices,
            'unique_id'                 =>  $unique_id,
            'userDetails'               =>  $userDetails,
            'allFinanceAccount'         =>  $allFinanceAccount,
            'studentHostelHistory'       =>   $studentHostelHistory,
            'studentId'                  =>   $user_type_id,
            'roomIDandPrice'             =>   $roomIDandPrice,
            'paidHostelFees'             =>   $paidHostelFees,
            'busFees'                    =>   $busFees,
            'busFeesPaid'                =>   $busFeesPaid,
            'sid'                        =>   $user_type_id,
            'current_data'               =>   $current_data,
            'myMultiPayment'            =>  $myMultiPayment,
            'total_invoice_amt'         =>  $total_invoice_amt,
            'total_invoice_amt_paid'    =>  $total_invoice_amt_paid,
            'total_invoice_amt_due_till_today'      =>  $total_invoice_amt_due_till_today,
            'total_invoice_amt_unpaid_prev_session' =>  $total_invoice_amt_unpaid_prev_session,
            'discounts'             =>  $discounts,
            'original_total'        =>  $original_total,
            'abi_total'             =>  $abi_total,
            'discount_total'        =>  $discount_total,
            'account_id_selected'   =>  $account_id_selected,
            'parent_login_id'       =>  $parent_login_id,
            'sessionRange'          =>  $sessionRange,
            'session_id'          =>  $Session_Student->session_id,
            'allInvoiceItemsUnpaid'          =>  $allInvoiceItemsUnpaid,
            'allInvoiceItemsPaid'          =>  $allInvoiceItemsPaid,
            'AcademicSession'          =>  $AcademicSession,
        ]);
    }

    public function PageDownoad(Request $request){
    //    dd($request->all());
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings                =   $sinSet;
        }
        $objSettings    =   (object)$settings;

        $invoice_id         = Hashids::decode($request->iid)[0];
        $invoice    =   FinanceInvoice::findOrFail($invoice_id);
        $user_details   =   (object)MyHelper::singleUserDetail($invoice->type_id,$invoice->type,$request->sess_id);
        $invoice_items  =   FinanceInvoiceItem::where('invoice_id',$invoice_id)->get(['id','invoice_id','item_name','item_description','rate','qty','original_tot','discount as cus_discount','dis_type','tot_dis','tot_amt','fees_item_id']);
//        dd($user_details->id);
        $allDiscounts   =   [];
        $all_discount_sum   =   0;
        $after_all_only_special_discount    =   0;
        foreach ($invoice_items as $key=>$item){
            $findDiscounts  =   FinanceInvoiceStudentItemDiscount::where([
                'item_id'   =>  $item->id,
            ])->get();
            $invoice_items[$key]->item_tot    =   $item->rate*$item->qty;
            $invoice_items[$key]->all_discount  =   0;
            $invoice_items[$key]->discount    =   [];
            $invoice_items[$key]->all_discount_plus_special =   0;
            foreach ($findDiscounts as $dis){
                $discounts  =   DB::table('finance_fees_discounts as ffd')
                    ->join('finance_invoice_student_item_discounts as fisid','ffd.id','=','fisid.discount_id')
                    ->where([
                        'item_id'   =>  $dis->item_id
                    ])
                    ->select('ffd.name','fisid.percentage')
                    ->get();
//                  dd($invoice);

                $all_discount_sum_single    =   0;
                if ($invoice->discount_type=="percentage"){
                    $all_discount_sum_single    =   ($invoice_items[$key]->item_tot)*($invoice->discount_qty/100);
                    $invoice_items[$key]->all_discount  =   $invoice_items[$key]->item_tot  -   $all_discount_sum_single;
                }
                elseif ($invoice->discount_type=="amount"){
                    $all_discount_sum_single    =   $invoice->discount_qty;
                    $invoice_items[$key]->all_discount  =   $invoice_items[$key]->item_tot  -   $all_discount_sum_single;
                }
                $all_discount_sum   +=  $all_discount_sum_single;
//                dd($discounts);
                $tot_special_discount_per   =   0;
                $invoice_items[$key]->discount    =   $discounts;
                foreach ($discounts as $mydis) {
                    if (!in_array( $mydis->name, $allDiscounts )){
                        $allDiscounts[] =   $mydis->name;
                        $tot_special_discount_per   +=  $mydis->percentage;
                    }
                }
                $after_sin_only_special_discount =   ($invoice_items[$key]->all_discount*($tot_special_discount_per/100));
                $after_all_only_special_discount    +=  $after_sin_only_special_discount;
//                dd(($invoice_items[$key]->all_discount*($tot_special_discount_per/100)));
                $invoice_items[$key]->all_discount_plus_special =   $invoice_items[$key]->all_discount- $after_sin_only_special_discount;
            }
        }
//        dd($all_discount_sum);
//        dd($invoice_items);
        $invoice_taxes  =   FinanceInvoiceItemTax::where('invoice_id',$invoice_id)->get();
        $invoice_payment_all    =   FinanceInvoicePayment::where('invoice_id',$invoice_id)->get();
        $invoice_payment    =   FinanceInvoicePayment::where('invoice_id',$invoice_id)->get()->last();
//        dd($invoice_payment);
        $finance_fees   =   DB::table('finance_fees as ff')
            ->join('finance_fees_types as ft','ft.id','=','ff.fees_type')
            ->where([
                'ff.id' =>  $invoice->fees_id,
                'ff.status' =>  'active',
                'ft.status' =>  'active',
                'ff.deleted_at' =>  null,
                'ft.deleted_at' =>  null,
            ])
            ->select('ff.fees_name','ft.fees_type','ft.type_name')
            ->first();
//        dd($finance_fees);
        $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
        $studentProvGroupId = DB::table('dynamic_groups as dg')
            ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
            ->where('dg.group_type_id',$studentGroupTypeID->id)
            ->where('df.label_name','Provisional Admission')
            ->select('df.id')
            ->first();
        if ($studentProvGroupId){
            $myValue = DB::table('admitted_students as ads')
                ->join('student_inserts as si', 'ads.id', 'si.student_id')
                ->join('field_options as fo', 'si.value', 'fo.id')
                ->where([
                    'si.dynamic_field_id'  =>  $studentProvGroupId->id,
                    'si.student_id'        =>  $user_details->id,
                    'ads.status'           =>  "active",
                    'si.deleted_at'        =>  null,
                    'ads.deleted_at'       =>  null,
                ])
                ->select('si.student_id', 'si.value','fo.option_name')
                ->first();
            if ($myValue){
                $user_details->provisional       = $myValue->option_name;
            }
            else{
                $user_details->provisional  =    "";
            }
        }
        else{
            $user_details->provisional  =    "";
        }
        // dd($user_details);
        $doubleInvoice  =   false;
        $finSetting =   FinanceSetting::first();
        if ($finSetting){
            if ($finSetting->double_invoice==1){
                $doubleInvoice  =   true;
            }
        }
        $data   =   [
            'invoice'         =>  $invoice,
            'user_details'    =>  $user_details,
            'invoice_items'   =>  $invoice_items,
            'invoice_taxes'   =>  $invoice_taxes,
            'invoice_payment' =>  $invoice_payment,
            'finance_fees'    =>  $finance_fees,
            'objSettings'     => $objSettings,
            'allDiscounts'      =>  $allDiscounts,
            'all_discount_sum'  =>  $all_discount_sum,
            'after_all_only_special_discount'   =>  $after_all_only_special_discount,
            'invoice_payment_all'   =>  $invoice_payment_all,
            'doubleInvoice'     =>  $doubleInvoice
        ];

        if($request->has('download'))
        {
            $pdf =  PDF::loadView('eg-page', $data)->setPaper('a4', 'portrait');
            $imageName = $user_details->std_full_name. '.' . 'pdf';
            $content = $pdf->download('Invoice.pdf');
            Storage::disk('public')->put('/Invoice/' . $imageName, $content);
            return $pdf->download('Invoice.pdf');
        }
      //  dd($pdf);
        /*$pdf =  SnappyPdf::loadView('finance.fees_invoice',$data);
        return $pdf->download('Invoice.pdf');*/

      //  return view('finance.fees_invoice',$data);
    }

    public function savePaymentGateway(Request $request){
       // dd($request->all());
        $request->validate([
            'transaction_id_unique'  =>  'required',
            'double_invoice'         =>  'required',
            'payment_gateway'        =>  'required',
        ]);
        $FinanceSetting = FinanceSetting::first();
        DB::beginTransaction();
        try{
            if (!$FinanceSetting){
                $newFinanceSetting = new FinanceSetting;
                $newFinanceSetting->transaction_id_unique = $request->transaction_id_unique;
                $newFinanceSetting->double_invoice = $request->double_invoice;
                $newFinanceSetting->payment_gateway = $request->payment_gateway;
                $newFinanceSetting->online_payment = $request->online_payment;
                $newFinanceSetting->save();

                DB::commit();
            }
            else {
                $newFinanceSetting = FinanceSetting::findOrfail($FinanceSetting->id);
                $newFinanceSetting->transaction_id_unique = $request->transaction_id_unique;
                $newFinanceSetting->double_invoice = $request->double_invoice;
                $newFinanceSetting->payment_gateway = $request->payment_gateway;
                $newFinanceSetting->online_payment = $request->online_payment;
                $newFinanceSetting->update();

                DB::commit();
            }
            return redirect()->back()->with([
                'success'   =>  "Updated Successfully"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function addDiscount(Request $request){
      //  dd($request->all());

        $request->validate([
            'label'         =>  'required',
            'discount_qty'  =>  'required',
            'invoice'       =>  'required',
            'std_id'        =>  'required',
        ]);

        DB::beginTransaction();
        try {

            foreach ($request->invoice as $invoice) {
                $newInvoice = FinanceInvoice::findOrFail($invoice);
                $grandDiscount  =   0;
                if ($request->discountType == "percentage") {
                    $grandDiscount = ($newInvoice->grand_total) * ($request->discount_qty / 100);
                } elseif ($request->discountType == "amount") {
                    $grandDiscount = $request->discount_qty;
                }
                $newInvoice->discount_label = $request->label;
                $newInvoice->discount_qty = $request->discount_qty;
                $newInvoice->discount_type   = $request->discountType;
                $newInvoice->grand_discount = $grandDiscount;
                $newInvoice->tot_amount = ($newInvoice->grand_total) - $grandDiscount;
                $newInvoice->update();

            }
            DB::commit();
            return redirect()->back()->with([
                'success' => "Updated Successfully"
            ]);

        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }


    public function RegenerateAllInvoices(Request $request){
        //  dd($request->all());
        DB::beginTransaction();
        try {
            $fees_id    =   Hashids::decode($request->fid)[0];

            //get fees detail
            $fees_detail  =   FinanceFee::findOrFail($fees_id);
            $fees_item    =   FinanceFeeItem::where('fees_id','=',$fees_id)->get();
            $fees_tax     =   FinanceFeeTax::where('fees_id','=',$fees_id)->get();
            $feesPayer = FinanceFeePayer::where(['fees_id' => $fees_id])->get();

            $invoiceGeneratedCount  =   0;

            foreach ($feesPayer as $key=>$singlePayer){

                if ($singlePayer->payer_type=="class"){
                    $allClassSections   =   MyHelper::academic('sections',$this->currentSessionId,$singlePayer->payer_id);
                    foreach ($allClassSections as $sec) {
                        //academic session students
                        if($fees_detail->admission_type==null) {
                            $section_students = DB::table('admitted_students as adStd')
                                ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                ->where([
                                    'ass.session_id' => $this->currentSessionId,
                                    'ass.section_id' => $sec->id,
                                    'ass.deleted_at' => null,
                                    'adStd.deleted_at' => null
                                ])
                                ->select('adStd.id')
                                ->get();
                        }
                        elseif($fees_detail->admission_type=="new"){
                            $section_students = DB::table('admitted_students as adStd')
                                ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                ->where([
                                    'ass.session_id' => $this->currentSessionId,
                                    'ass.section_id' => $sec->id,
                                    'ass.admission_type' => "new",
                                    'ass.deleted_at' => null,
                                    'adStd.deleted_at' => null
                                ])
                                ->select('adStd.id')
                                ->get();
                        }
                        elseif($fees_detail->admission_type=="renewal"){
                            $section_students = DB::table('admitted_students as adStd')
                                ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                                ->where([
                                    'ass.session_id' => $this->currentSessionId,
                                    'ass.section_id' => $sec->id,
                                    'ass.admission_type' => "renewal",
                                    'ass.deleted_at' => null,
                                    'adStd.deleted_at' => null
                                ])
                                ->select('adStd.id')
                                ->get();
                        }
                        else{

                        }
                        foreach ($section_students as $keyStud => $singleStud) {
                            $login = Login::where([
                                'user_id' => $singleStud->id ,
                                'user_type'      =>  "student"
                            ])->first();
                            if($login->status == "active") {
                                //check if invoice is generated
                                if (!FinanceInvoice::where([
                                    'fees_id' => $fees_id,
                                    'type' => "student",
                                    'type_id' => $singleStud->id,
                                ])->exists()) {
                                    // new invoice
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id = $fees_detail->id;
                                    $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                    $newInvoice->type = "student";
                                    $newInvoice->type_id = $singleStud->id;
                                    $newInvoice->invoice_date = $fees_detail->invoice_date;
                                    $newInvoice->due_date = $fees_detail->due_date;
                                    $newInvoice->discount_label = $fees_detail->discount_label;
                                    $newInvoice->discount_qty = $fees_detail->discount_qty;
                                    $newInvoice->discount_type = $fees_detail->discount_type;
                                    $newInvoice->save();

                                    $invoiceGeneratedCount++;

                                    // invoice item
                                    if (count($fees_item) > 0) {
                                        foreach ($fees_item as $keySItem => $single_item) {
                                            $newItem = new FinanceInvoiceItem;
                                            $newItem->invoice_id = $newInvoice->id;
                                            $newItem->item_name = $single_item->item_name;
                                            $newItem->item_description = $single_item->item_description;
                                            $newItem->rate = $single_item->rate;
                                            $newItem->qty = $single_item->qty;
                                            $newItem->original_tot = $single_item->qty * $single_item->rate;
                                            $newItem->fees_item_id = $single_item->id;
                                            $newItem->save();
                                        }
                                    }

                                    if (count($fees_tax) > 0) {
                                        //invoice tax
                                        foreach ($request->taxName as $key => $single_tax) {
                                            $newTax = new FinanceInvoiceItemTax;
                                            $newTax->invoice_id = $newInvoice->id;
                                            $newTax->tax_name = $single_tax->tax_name;
                                            $newTax->tax_rate = $single_tax->tax_rate;
                                            $newTax->save();
                                        }
                                    }
                                    $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));

                                } else {
                                    // invoice already generated
                                }
                            }
                        }
                    }
                }
                elseif ($singlePayer->payer_type=="subject"){
                    $sublink = AcademicLinkSubjectClass::findOrFail($singlePayer->payer_id);
                    $allsections = Section::where([
                        'classid' => $sublink->class_id
                    ])->pluck('id');
//                            dd($allsections);
                    $electiveStudents = ElectiveSubjectsAllocation::where([
                        'acc_session_id' => $sublink->acc_session_id,
                        'subject_id' => $sublink->subject_id
                    ])
                        ->whereIn('section_id', $allsections)
                        ->get();
//                            dd($electiveStudents);
                    foreach ($electiveStudents as $student) {
                        $login = Login::where([
                            'user_id' => $student->student_id ,
                            'user_type'      =>  "student"
                        ])->first();
                        if($login->status == "active") {
                            if ($fees_detail->admission_type == null) {
                                if (!FinanceInvoice::where([
                                    'fees_id' => $fees_id,
                                    'type' => "student",
                                    'type_id' => $student->student_id,
                                ])->exists()) {
                                    // new invoice
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id = $fees_id;
                                    $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                    $newInvoice->fees_name = $fees_detail->fees_name;
                                    $newInvoice->description = $fees_detail->description;
                                    $newInvoice->type = "student";
                                    $newInvoice->type_id = $student->student_id;
                                    $newInvoice->invoice_date = $fees_detail->invoice_date;
                                    $newInvoice->due_date = $fees_detail->due_date;
                                    $newInvoice->discount_label = $fees_detail->discount_label;
                                    $newInvoice->discount_qty = $fees_detail->discount_qty;
                                    $newInvoice->discount_type = $fees_detail->discount_type;
                                    $newInvoice->save();
                                    $invoiceGeneratedCount++;
                                    $grandDiscount = 0;
                                    // invoice item
                                    foreach ($fees_item as $key1 => $single_Item) {
                                        $newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id = $newInvoice->id;
                                        $newItem->item_name = $single_Item->item_name;
                                        $newItem->item_description = $single_Item->item_description;
                                        $newItem->rate = $single_Item->rate;
                                        $newItem->qty = $single_Item->qty;
                                        $newItem->original_tot = ($single_Item->rate) * ($single_Item->qty);
                                        $newItem->discount = $single_Item->itemCusDis;
                                        $newItem->dis_type = $single_Item->discountType;
                                        if ($single_Item->dis_type == "percentage") {
                                            $grandDiscount = ($newItem->original_tot) * ($newItem->qty / 100);
                                        } elseif ($single_Item->dis_type == "amount") {
                                            $grandDiscount = $newItem->qty;
                                        }
                                        $newItem->tot_dis = $grandDiscount;
                                        $newItem->tot_amt = ($newItem->original_tot) - $grandDiscount;
                                        //  dd($newItem);
                                        $newItem->save();
                                    }

                                    MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                }
                            } else {
                                $academicStudentSession = AcademicStudentSession::where([
                                    'session_id' => $this->currentSessionId,
                                    'student_id' => $student->student_id,
                                ])->first();
                                if ($fees_detail->admission_type == $academicStudentSession->admission_type) {
                                    if (!FinanceInvoice::where([
                                        'fees_id' => $fees_id,
                                        'type' => "student",
                                        'type_id' => $student->student_id,
                                    ])->exists()) {
                                        // new invoice
                                        $newInvoice = new FinanceInvoice;
                                        $newInvoice->fees_id = $fees_id;
                                        $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                        $newInvoice->fees_name = $fees_detail->fees_name;
                                        $newInvoice->description = $fees_detail->description;
                                        $newInvoice->type = "student";
                                        $newInvoice->type_id = $student->student_id;
                                        $newInvoice->invoice_date = $fees_detail->invoice_date;
                                        $newInvoice->due_date = $fees_detail->due_date;
                                        $newInvoice->discount_label = $fees_detail->discount_label;
                                        $newInvoice->discount_qty = $fees_detail->discount_qty;
                                        $newInvoice->discount_type = $fees_detail->discount_type;
                                        $newInvoice->save();
                                        $invoiceGeneratedCount++;
                                        $grandDiscount = 0;
                                        // invoice item
                                        foreach ($fees_item as $key1 => $single_Item) {
                                            $newItem = new FinanceInvoiceItem;
                                            $newItem->invoice_id = $newInvoice->id;
                                            $newItem->item_name = $single_Item->item_name;
                                            $newItem->item_description = $single_Item->item_description;
                                            $newItem->rate = $single_Item->rate;
                                            $newItem->qty = $single_Item->qty;
                                            $newItem->original_tot = ($single_Item->rate) * ($single_Item->qty);
                                            $newItem->discount = $single_Item->itemCusDis;
                                            $newItem->dis_type = $single_Item->discountType;
                                            if ($single_Item->dis_type == "percentage") {
                                                $grandDiscount = ($newItem->original_tot) * ($newItem->qty / 100);
                                            } elseif ($single_Item->dis_type == "amount") {
                                                $grandDiscount = $newItem->qty;
                                            }
                                            $newItem->tot_dis = $grandDiscount;
                                            $newItem->tot_amt = ($newItem->original_tot) - $grandDiscount;
                                            //  dd($newItem);
                                            $newItem->save();
                                        }

                                        MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                    }
                                }
                            }
                        }
                    }

                }
                elseif ($singlePayer->payer_type=="student"){
                    $login = Login::where([
                        'user_id'      => $singlePayer->payer_id ,
                        'user_type'    =>  "student"
                    ])->first();
                    if($login->status == "active") {
                        //check if invoice is generated
                        if (!FinanceInvoice::where([
                            'fees_id' => $fees_id,
                            'type' => "student",
                            'type_id' => $singlePayer->payer_id,
                        ])->exists()) {
                            // new invoice
                            $newInvoice = new FinanceInvoice;
                            $newInvoice->fees_id = $fees_id;
                            $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                            $newInvoice->type = "student";
                            $newInvoice->type_id = $singlePayer->payer_id;
                            $newInvoice->invoice_date = $fees_detail->invoice_date;
                            $newInvoice->due_date = $fees_detail->due_date;
                            $newInvoice->discount_label = $fees_detail->discount_label;
                            $newInvoice->discount_qty = $fees_detail->discount_qty;
                            $newInvoice->discount_type = $fees_detail->discount_type;
                            $newInvoice->save();

                            $invoiceGeneratedCount++;

                            // invoice item
                            if (count($fees_item) > 0) {
                                foreach ($fees_item as $keySItem => $single_item) {
                                    $newItem = new FinanceInvoiceItem;
                                    $newItem->invoice_id = $newInvoice->id;
                                    $newItem->item_name = $single_item->item_name;
                                    $newItem->item_description = $single_item->item_description;
                                    $newItem->rate = $single_item->rate;
                                    $newItem->qty = $single_item->qty;
                                    $newItem->save();
                                }
                            }

                            if (count($fees_tax) > 0) {
                                //invoice tax
                                foreach ($request->taxName as $key => $single_tax) {
                                    $newTax = new FinanceInvoiceItemTax;
                                    $newTax->invoice_id = $newInvoice->id;
                                    $newTax->tax_name = $single_tax->tax_name;
                                    $newTax->tax_rate = $single_tax->tax_rate;
                                    $newTax->save();
                                }
                            }

                            $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));

                        } else {
                            // invoice already generated
                        }
                    }

                }
                else{

                }
                //dd('zz');

            }
            DB::commit();
            return redirect()->back()->with('success','Invoice Generated : '.$invoiceGeneratedCount);
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

   /* public function RegenerateAllInvoices(Request $request){
        DB::beginTransaction();
        try {
            $fees_id = Hashids::decode($request->fid)[0];

            // Fetch necessary data
            $fees_detail = FinanceFee::findOrFail($fees_id);
            $fees_item = FinanceFeeItem::where('fees_id', $fees_id)->get();
            $fees_tax = FinanceFeeTax::where('fees_id', $fees_id)->get();
            $feesPayer = FinanceFeePayer::where('fees_id', $fees_id)->get();
            $invoiceGeneratedCount = 0;

            foreach ($feesPayer as $singlePayer) {
                // Get the list of students to process
                $students = collect(); // Empty collection to store student IDs
                if ($singlePayer->payer_type == "class") {
                    $sections = MyHelper::academic('sections', $this->currentSessionId, $singlePayer->payer_id);
                    foreach ($sections as $sec) {
                        $query = DB::table('admitted_students as adStd')
                            ->join('academic_student_sessions as ass', 'adStd.id', '=', 'ass.student_id')
                            ->where([
                                'ass.session_id' => $this->currentSessionId,
                                'ass.section_id' => $sec->id,
                                'ass.deleted_at' => null,
                                'adStd.deleted_at' => null
                            ])
                            ->select('adStd.id');

                        // Filter by admission type
                        if ($fees_detail->admission_type) {
                            $query->where('ass.admission_type', $fees_detail->admission_type);
                        }

                        $students = $students->merge($query->pluck('id'));
                    }
                } elseif ($singlePayer->payer_type == "student") {
                    $students->push($singlePayer->payer_id);
                }

                // **Process invoices in chunks** to reduce lock contention
                $students->chunk(50)->each(function ($chunk) use ($fees_id, $fees_detail, $fees_item, $fees_tax, &$invoiceGeneratedCount) {
                    foreach ($chunk as $student_id) {
                        // Check if invoice exists
                        if (!FinanceInvoice::where(['fees_id' => $fees_id, 'type' => "student", 'type_id' => $student_id])->exists()) {
                            $newInvoice = new FinanceInvoice();
                            $newInvoice->fees_id = $fees_detail->id;
                            $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                            $newInvoice->type = "student";
                            $newInvoice->type_id = $student_id;
                            $newInvoice->invoice_date = $fees_detail->invoice_date;
                            $newInvoice->due_date = $fees_detail->due_date;
                            $newInvoice->discount_label = $fees_detail->discount_label ?? '';
                            $newInvoice->discount_qty = $fees_detail->discount_qty ?? 0;
                            $newInvoice->discount_type = $fees_detail->discount_type ?? 'fixed';
                            $newInvoice->save();

                            $invoiceGeneratedCount++;

                            // Insert invoice items in batch
                            if ($fees_item->isNotEmpty()) {
                                $items = $fees_item->map(function ($item) use ($newInvoice) {
                                    return [
                                        'invoice_id' => $newInvoice->id,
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
                            }

                            // Insert invoice tax in batch
                            if ($fees_tax->isNotEmpty()) {
                                $taxes = $fees_tax->map(function ($tax) use ($newInvoice) {
                                    return [
                                        'invoice_id' => $newInvoice->id,
                                        'tax_name' => $tax->tax_name,
                                        'tax_rate' => $tax->tax_rate,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ];
                                })->toArray();
                                FinanceInvoiceItemTax::insert($taxes);
                            }
                        }
                    }
                });
            }

            DB::commit();
            return redirect()->back()->with('success', 'Invoices Generated: ' . $invoiceGeneratedCount);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $ex->getMessage());
        }
    }*/


    public function saveInvoiceGroup(Request $request){
     //   dd($request->all());
        $FinanceSetting = FinanceSetting::first();
        if($FinanceSetting <>  null){
            $newFinanceSetting = FinanceSetting::findOrFail($FinanceSetting->id);
            if($request->invoice_group ==  true){
                $newFinanceSetting->invoice_group = 1 ;
            }
            else {
                $newFinanceSetting->invoice_group = 0 ;
            }
            $newFinanceSetting->update() ;
            return response()->json([
                'status'    =>  "success",
                'message'   =>  "updated successfully"
            ]);
        }
    }

    public function paymentResponseRuBilldesk(Request $request){
        //dd($request->all());
        try {
            /*if ($request->exists('terminal_state')){
                $findBilldeskTransaction = BilldeskTransaction::findOrFail($request->orderid);
                return redirect($findBilldeskTransaction->url)->with("error", "Cancelled!");
            }*/


                $billdeskDetails = Billdesk::billdeskDetails();
                $result_decoded = JWT::decode($request->transaction_response, new Key($billdeskDetails->checksum_key, 'HS256'));
//        dd($result_decoded);
//        dd($request->all(),$result_decoded);


                $findBilldeskTransaction = BilldeskTransaction::findOrFail($result_decoded->orderid);
                $myLogin = Login::find($findBilldeskTransaction->auth_id);
                Auth::login($myLogin);
//                dd($msg_arr[3]."bb");
                if ($findBilldeskTransaction->payment_status == "pending" || $findBilldeskTransaction->payment_status == "0399") {
                    $findBilldeskTransaction->response_msg          =   $request->transaction_response;
                    $findBilldeskTransaction->payment_status = $result_decoded->auth_status;
                    $findBilldeskTransaction->closed_on = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                    $findBilldeskTransaction->auth_status = $result_decoded->auth_status;
                    $findBilldeskTransaction->BankReferenceNo = $result_decoded->bank_ref_no;
                    $findBilldeskTransaction->TxnReferenceNo = $result_decoded->transactionid;
                    $findBilldeskTransaction->TxnAmount = $result_decoded->amount;
                    $findBilldeskTransaction->BankID = $result_decoded->amount;
                    $findBilldeskTransaction->update();
//                    dd('aa');
                    if ($result_decoded->auth_status == "0300") {
                        if ($findBilldeskTransaction->pay_type == "invoice") {
                            $invoice = FinanceInvoice::findOrFail($findBilldeskTransaction->pay_type_id, ['id', 'invoice_id', 'fees_id', 'tot_paid_amount']);
                            $invoice->tot_paid_amount = $result_decoded->amount;
                            $invoice->update();
//                            dd($invoice);
                            $savePayment = new FinanceInvoicePayment();
                            $savePayment->invoice_id = $findBilldeskTransaction->pay_type_id;
                            $savePayment->paid_amount = $result_decoded->amount;
                            $savePayment->payment_type = "online";
                            $savePayment->payment_method = "online";
                            $savePayment->transaction_id = $result_decoded->transactionid;
                            $savePayment->payment_date = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                            $savePayment->paid_by = "online";
                            if ($this->account_no <> null) {
                                $savePayment->account_id = $this->account_no;
                            }
                            if ($findBilldeskTransaction->auth_id) {
                                $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                            }

                            if ($savePayment->save()) {
                                return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount for Invoice no: $invoice->invoice_id  is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");

                            } else {
                            }
                        } elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                            //dd('aa');
                            $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                            foreach ($invoices as $sin_inv) {
                                $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id', 'tot_paid_amount', 'tot_amount']);

                                if (!FinanceInvoicePayment::where([
                                    'invoice_id' => $sin_inv->invoice_id,
                                    'transaction_id' => $request->AtomTxnId
                                ])->exists()) {
                                    $savePayment = new FinanceInvoicePayment();
                                    $savePayment->invoice_id = $sin_inv->invoice_id;
                                    $savePayment->paid_amount = $invoice->tot_amount;
//                            $savePayment->paid_amount   = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                                    $savePayment->payment_type = "online";
                                    $savePayment->payment_method = "online";
                                    $savePayment->transaction_id = $request->AtomTxnId;
                                    $savePayment->payment_date = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                                    $savePayment->paid_by = "online";
                                    if ($this->account_no <> null) {
                                        $savePayment->account_id = $this->account_no;
                                    }
                                    if ($findBilldeskTransaction->auth_id) {
                                        $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                                    }
                                    $savePayment->save();
                                    $invoice->tot_paid_amount = $invoice->tot_amount;
                                    $invoice->update();
                                }
                            }
//                    dd($findBilldeskTransaction->pay_type_id);
                            $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                            $update_multi_payment->status = "paid";
                            $update_multi_payment->update();
//                    dd('zz1');
                            return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                        } else {
                        }
                    } else {
                        return redirect($findBilldeskTransaction->url)->with("error", "Failed");
                    }
                } else {
                    return redirect($findBilldeskTransaction->url)->with("error", "Not Pending or Failed");
                }

        }
        catch (\Exception $e){
            dd($e->getMessage().'---- '.$e->getLine());
        }
    }

    public function paymentResponseRuBilldeskMobile(Request $request){
//        dd($request->all());
        try {
            /*if ($request->exists('terminal_state')){
                $findBilldeskTransaction = BilldeskTransaction::findOrFail($request->orderid);
//                return redirect($findBilldeskTransaction->url)->with("error", "Cancelled!");
            }*/


            $billdeskDetails = Billdesk::billdeskDetails();
            $result_decoded = JWT::decode($request->transaction_response, new Key($billdeskDetails->checksum_key, 'HS256'));
//        dd($result_decoded);
//        dd($request->all(),$result_decoded);


            $findBilldeskTransaction = BilldeskTransaction::findOrFail($result_decoded->orderid);
            $myLogin = Login::find($findBilldeskTransaction->auth_id);
            Auth::login($myLogin);
//                dd($msg_arr[3]."bb");
            if ($findBilldeskTransaction->payment_status == "pending" || $findBilldeskTransaction->payment_status == "0399") {
            $findBilldeskTransaction->response_msg          =   $request->transaction_response;
                $findBilldeskTransaction->payment_status = $result_decoded->auth_status;
                $findBilldeskTransaction->closed_on = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                $findBilldeskTransaction->auth_status = $result_decoded->auth_status;
                $findBilldeskTransaction->BankReferenceNo = $result_decoded->bank_ref_no;
                $findBilldeskTransaction->TxnReferenceNo = $result_decoded->transactionid;
                $findBilldeskTransaction->TxnAmount = $result_decoded->amount;
                $findBilldeskTransaction->BankID = $result_decoded->amount;
                $findBilldeskTransaction->update();
//                    dd('aa');
                if ($result_decoded->auth_status == "0300") {
                    if ($findBilldeskTransaction->pay_type == "invoice") {
                        $invoice = FinanceInvoice::findOrFail($findBilldeskTransaction->pay_type_id, ['id', 'invoice_id', 'fees_id', 'tot_paid_amount']);
                        $invoice->tot_paid_amount = $result_decoded->amount;
                        $invoice->update();
//                            dd($invoice);
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id = $findBilldeskTransaction->pay_type_id;
                        $savePayment->paid_amount = $result_decoded->amount;
                        $savePayment->payment_type = "online";
                        $savePayment->payment_method = "online";
                        $savePayment->transaction_id = $result_decoded->transactionid;
                        $savePayment->payment_date = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                        $savePayment->paid_by = "online";
                        if ($this->account_no <> null) {
                            $savePayment->account_id = $this->account_no;
                        }
                        if ($findBilldeskTransaction->auth_id) {
                            $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                        }

                        if ($savePayment->save()) {
//                            return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount for Invoice no: $invoice->invoice_id  is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");

                        } else {
                        }
                    } elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                        //dd('aa');
                        $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                        foreach ($invoices as $sin_inv) {
                            $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id', 'tot_paid_amount', 'tot_amount']);

                            if (!FinanceInvoicePayment::where([
                                'invoice_id' => $sin_inv->invoice_id,
                                'transaction_id' => $request->AtomTxnId
                            ])->exists()) {
                                $savePayment = new FinanceInvoicePayment();
                                $savePayment->invoice_id = $sin_inv->invoice_id;
                                $savePayment->paid_amount = $invoice->tot_amount;
//                            $savePayment->paid_amount   = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                                $savePayment->payment_type = "online";
                                $savePayment->payment_method = "online";
                                $savePayment->transaction_id = $request->AtomTxnId;
                                $savePayment->payment_date = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                                $savePayment->paid_by = "online";
                                if ($this->account_no <> null) {
                                    $savePayment->account_id = $this->account_no;
                                }
                                if ($findBilldeskTransaction->auth_id) {
                                    $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                                }
                                $savePayment->save();
                                $invoice->tot_paid_amount = $invoice->tot_amount;
                                $invoice->update();
                            }
                        }
//                    dd($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment->status = "paid";
                        $update_multi_payment->update();
//                    dd('zz1');
//                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                    } else {
                    }
                } else {
//                    return redirect($findBilldeskTransaction->url)->with("error", "Failed");
                }
            } else {
//                return redirect($findBilldeskTransaction->url)->with("error", "Not Pending or Failed");
            }

        }
        catch (\Exception $e){
//            dd($e->getMessage().'---- '.$e->getLine());
        }
    }

    public function paymentResponseCallbackBilldesk(Request $request){
//        dd($request->all());
//        print_r ($request->all());
        try {
            /*if ($request->exists('terminal_state')){
                $findBilldeskTransaction = BilldeskTransaction::findOrFail($request->orderid);
//                return redirect($findBilldeskTransaction->url)->with("error", "Cancelled!");
            }*/


            $billdeskDetails = Billdesk::billdeskDetails();
            $result_decoded = JWT::decode($request->transaction_response, new Key($billdeskDetails->checksum_key, 'HS256'));
//        dd($result_decoded);
//        dd($request->all(),$result_decoded);


            $findBilldeskTransaction = BilldeskTransaction::findOrFail($result_decoded->orderid);
            $myLogin = Login::find($findBilldeskTransaction->auth_id);
            Auth::login($myLogin);
//                dd($msg_arr[3]."bb");
            if ($findBilldeskTransaction->payment_status == "pending" || $findBilldeskTransaction->payment_status == "0399") {
//            $findBilldeskTransaction->response_msg          =   $findBilldeskTransaction;
                $findBilldeskTransaction->payment_status = $result_decoded->auth_status;
                $findBilldeskTransaction->closed_on = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                $findBilldeskTransaction->auth_status = $result_decoded->auth_status;
                $findBilldeskTransaction->BankReferenceNo = $result_decoded->bank_ref_no;
                $findBilldeskTransaction->TxnReferenceNo = $result_decoded->transactionid;
                $findBilldeskTransaction->TxnAmount = $result_decoded->amount;
                $findBilldeskTransaction->BankID = $result_decoded->amount;
                $findBilldeskTransaction->update();
//                    dd('aa');
                if ($result_decoded->auth_status == "0300") {
                    if ($findBilldeskTransaction->pay_type == "invoice") {
                        $invoice = FinanceInvoice::findOrFail($findBilldeskTransaction->pay_type_id, ['id', 'invoice_id', 'fees_id', 'tot_paid_amount']);
                        $invoice->tot_paid_amount = $result_decoded->amount;
                        $invoice->update();
//                            dd($invoice);
                        $savePayment = new FinanceInvoicePayment();
                        $savePayment->invoice_id = $findBilldeskTransaction->pay_type_id;
                        $savePayment->paid_amount = $result_decoded->amount;
                        $savePayment->payment_type = "online";
                        $savePayment->payment_method = "online";
                        $savePayment->transaction_id = $result_decoded->transactionid;
                        $savePayment->payment_date = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                        $savePayment->paid_by = "online";
                        if ($this->account_no <> null) {
                            $savePayment->account_id = $this->account_no;
                        }
                        if ($findBilldeskTransaction->auth_id) {
                            $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                        }

                        if ($savePayment->save()) {
//                            return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount for Invoice no: $invoice->invoice_id  is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");

                        } else {
                        }
                    } elseif ($findBilldeskTransaction->pay_type == "multiinvoice") {
                        //dd('aa');
                        $invoices = MultipaymentInvoice::where('multipayment_id', $findBilldeskTransaction->pay_type_id)->get();
                        foreach ($invoices as $sin_inv) {
                            $invoice = FinanceInvoice::findOrFail($sin_inv->invoice_id, ['invoice_id', 'fees_id', 'tot_paid_amount', 'tot_amount']);

                            if (!FinanceInvoicePayment::where([
                                'invoice_id' => $sin_inv->invoice_id,
                                'transaction_id' => $request->AtomTxnId
                            ])->exists()) {
                                $savePayment = new FinanceInvoicePayment();
                                $savePayment->invoice_id = $sin_inv->invoice_id;
                                $savePayment->paid_amount = $invoice->tot_amount;
//                            $savePayment->paid_amount   = MyHelper::getInvoiceTotal(Hashids::encode($sin_inv->invoice_id)) - MyHelper::getInvoicePaymentAmount(Hashids::encode($sin_inv->invoice_id));
                                $savePayment->payment_type = "online";
                                $savePayment->payment_method = "online";
                                $savePayment->transaction_id = $request->AtomTxnId;
                                $savePayment->payment_date = Carbon::parse($result_decoded->transaction_date)->format('Y-m-d H:i:s');
                                $savePayment->paid_by = "online";
                                if ($this->account_no <> null) {
                                    $savePayment->account_id = $this->account_no;
                                }
                                if ($findBilldeskTransaction->auth_id) {
                                    $savePayment->collector_id = $findBilldeskTransaction->auth_id;
                                }
                                $savePayment->save();
                                $invoice->tot_paid_amount = $invoice->tot_amount;
                                $invoice->update();
                            }
                        }
//                    dd($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment = Multipayment::findOrFail($findBilldeskTransaction->pay_type_id);
                        $update_multi_payment->status = "paid";
                        $update_multi_payment->update();
//                    dd('zz1');
//                        return redirect($findBilldeskTransaction->url)->with("success", "Payment of INR $findBilldeskTransaction->TxnAmount is successfully received. Your transaction reference no is $findBilldeskTransaction->TxnReferenceNo");
                    } else {
                    }
                } else {
//                    return redirect($findBilldeskTransaction->url)->with("error", "Failed");
                }
            } else {
//                return redirect($findBilldeskTransaction->url)->with("error", "Not Pending or Failed");
            }

        }
        catch (\Exception $e){
//            dd($e->getMessage().'---- '.$e->getLine());
        }
    }

    public function RegenerateAllInvoicesSingle(Request $request){
        //dd($request->all());
        $student_id = $request->sid;
        $date_from  =   Carbon::parse($request->date_from)->format('Y-m-d');
        $date_till  =   Carbon::parse($request->date_till)->format('Y-m-d');
       /* $date_till_1  =   Carbon::parse($date_till)->addDay(1)->format('Y-m-d');*/
        $AcademicStudentSession = AcademicStudentSession::where([
            'student_id'  => $student_id,
            'session_id'  => $request->sess_id,
        ])->first();
        $Section = Section::findOrFail($AcademicStudentSession->section_id);
        $Class = Clas::findOrFail($Section->classid);

        $FeesPayerClass = FinanceFee::join('finance_fee_payers as ffp','ffp.fees_id','finance_fees.id')
            ->where([
                'finance_fees.acc_session_id' => $request->sess_id,
                'ffp.payer_id' => $Class->id,
                'ffp.payer_type' => "class",
                'ffp.deleted_at' => null,
                'finance_fees.deleted_at' => null,
            ])
            ->whereBetween('finance_fees.invoice_date',[$date_from,$date_till])
            ->get(['finance_fees.*','ffp.payer_id']);

        $FeesPayerStudent = FinanceFee::join('finance_fee_payers as ffp','ffp.fees_id','finance_fees.id')
            ->where([
                'finance_fees.acc_session_id' => $request->sess_id,
                'ffp.payer_id' => $student_id,
                'ffp.payer_type' => "student",
                'ffp.deleted_at' => null,
                'finance_fees.deleted_at' => null,
            ])
            ->whereBetween('finance_fees.invoice_date',[$date_from,$date_till])
            ->get(['finance_fees.*','ffp.payer_id']);

        $ElectiveSubjectsAllocation = ElectiveSubjectsAllocation::where([
            'acc_session_id' => $request->sess_id,
            'student_id' => $student_id,
            'section_id' => $Section->id,
        ])->get();

        DB::beginTransaction();
        try {
            $invoiceGeneratedCount = 0;
            foreach ($ElectiveSubjectsAllocation as $elective) {
                $AcademicLinkSubjectClass = AcademicLinkSubjectClass::where([
                    'acc_session_id' => $request->sess_id,
                    'class_id' => $Class->id,
                    'subject_id' => $elective->subject_id,
                ])->first();

                $FeesPayerSubject = FinanceFee::join('finance_fee_payers as ffp', 'ffp.fees_id', 'finance_fees.id')
                    ->where([
                        'finance_fees.acc_session_id' => $request->sess_id,
                        'ffp.payer_id' => $AcademicLinkSubjectClass->id,
                        'ffp.payer_type' => "subject",
                    ])->get(['finance_fees.*', 'ffp.payer_id']);

                foreach ($FeesPayerSubject as $key => $singlePayer) {
                    $fees_detail = FinanceFee::findOrFail($singlePayer->id);
                    $fees_item = FinanceFeeItem::where('fees_id', '=', $singlePayer->id)->get();
                    $fees_tax = FinanceFeeTax::where('fees_id', '=', $singlePayer->id)->get();

                    $login = Login::where([
                        'user_id' => $student_id,
                        'user_type' => "student"
                    ])->first();
                    if ($login->status == "active") {
                        if ($fees_detail->admission_type == null) {
                            if (!FinanceInvoice::where([
                                'fees_id' => $singlePayer->id,
                                'type' => "student",
                                'type_id' => $student_id,
                            ])->exists()) {
                                // new invoice
                                $newInvoice = new FinanceInvoice;
                                $newInvoice->fees_id = $singlePayer->id;
                                $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                $newInvoice->fees_name = $fees_detail->fees_name;
                                $newInvoice->description = $fees_detail->description;
                                $newInvoice->type = "student";
                                $newInvoice->type_id = $student_id;
                                $newInvoice->invoice_date = $fees_detail->invoice_date;
                                $newInvoice->due_date = $fees_detail->due_date;
                                $newInvoice->discount_label = $fees_detail->discount_label;
                                $newInvoice->discount_qty = $fees_detail->discount_qty;
                                $newInvoice->discount_type = $fees_detail->discount_type;
                                $newInvoice->save();
                                $invoiceGeneratedCount++;
                                $grandDiscount = 0;
                                // invoice item
                                foreach ($fees_item as $key1 => $single_Item) {
                                    $newItem = new FinanceInvoiceItem;
                                    $newItem->invoice_id = $newInvoice->id;
                                    $newItem->item_name = $single_Item->item_name;
                                    $newItem->item_description = $single_Item->item_description;
                                    $newItem->rate = $single_Item->rate;
                                    $newItem->qty = $single_Item->qty;
                                    $newItem->original_tot = ($single_Item->rate) * ($single_Item->qty);
                                    $newItem->discount = $single_Item->itemCusDis;
                                    $newItem->dis_type = $single_Item->discountType;
                                    if ($single_Item->dis_type == "percentage") {
                                        $grandDiscount = ($newItem->original_tot) * ($newItem->qty / 100);
                                    } elseif ($single_Item->dis_type == "amount") {
                                        $grandDiscount = $newItem->qty;
                                    }
                                    $newItem->tot_dis = $grandDiscount;
                                    $newItem->tot_amt = ($newItem->original_tot) - $grandDiscount;
                                    //  dd($newItem);
                                    $newItem->save();
                                }

                                MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                            }
                        }
                        else {
                            $academicStudentSession = AcademicStudentSession::where([
                                'session_id' => $request->sess_id,
                                'student_id' => $student_id,
                            ])->first();
                            if ($fees_detail->admission_type == $academicStudentSession->admission_type) {
                                if (!FinanceInvoice::where([
                                    'fees_id' => $singlePayer->id,
                                    'type' => "student",
                                    'type_id' => $student_id,
                                ])->exists()) {
                                    // new invoice
                                    $newInvoice = new FinanceInvoice;
                                    $newInvoice->fees_id = $singlePayer->id;
                                    $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                    $newInvoice->fees_name = $fees_detail->fees_name;
                                    $newInvoice->description = $fees_detail->description;
                                    $newInvoice->type = "student";
                                    $newInvoice->type_id = $student_id;
                                    $newInvoice->invoice_date = $fees_detail->invoice_date;
                                    $newInvoice->due_date = $fees_detail->due_date;
                                    $newInvoice->discount_label = $fees_detail->discount_label;
                                    $newInvoice->discount_qty = $fees_detail->discount_qty;
                                    $newInvoice->discount_type = $fees_detail->discount_type;
                                    $newInvoice->save();
                                    $invoiceGeneratedCount++;
                                    $grandDiscount = 0;
                                    // invoice item
                                    foreach ($fees_item as $key1 => $single_Item) {
                                        $newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id = $newInvoice->id;
                                        $newItem->item_name = $single_Item->item_name;
                                        $newItem->item_description = $single_Item->item_description;
                                        $newItem->rate = $single_Item->rate;
                                        $newItem->qty = $single_Item->qty;
                                        $newItem->original_tot = ($single_Item->rate) * ($single_Item->qty);
                                        $newItem->discount = $single_Item->itemCusDis;
                                        $newItem->dis_type = $single_Item->discountType;
                                        if ($single_Item->dis_type == "percentage") {
                                            $grandDiscount = ($newItem->original_tot) * ($newItem->qty / 100);
                                        } elseif ($single_Item->dis_type == "amount") {
                                            $grandDiscount = $newItem->qty;
                                        }
                                        $newItem->tot_dis = $grandDiscount;
                                        $newItem->tot_amt = ($newItem->original_tot) - $grandDiscount;
                                        //  dd($newItem);
                                        $newItem->save();
                                    }

                                    MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));
                                }
                            }
                        }
                    }
                }
            }

            // dd($FeesPayerClass, $FeesPayerStudent, $FeesPayerSubject);

            foreach ($FeesPayerClass as $key => $singlePayer) {
                $fees_detail = FinanceFee::findOrFail($singlePayer->id);
                $fees_item = FinanceFeeItem::where('fees_id', '=', $singlePayer->id)->get();
                $fees_tax = FinanceFeeTax::where('fees_id', '=', $singlePayer->id)->get();

              //  $allClassSections = MyHelper::academic('sections', $request->sess_id, $Class->id);
                if ($fees_detail->admission_type == null) {
                    $login = Login::where([
                        'user_id' => $student_id,
                        'user_type' => "student"
                    ])->first();
                    if ($login->status == "active") {
                        //check if invoice is generated
                        if (!FinanceInvoice::where([
                            'fees_id' => $fees_detail->id,
                            'type' => "student",
                            'type_id' => $student_id,
                        ])->exists()) {
                            // new invoice
                            $newInvoice = new FinanceInvoice;
                            $newInvoice->fees_id = $fees_detail->id;
                            $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                            $newInvoice->fees_name = $fees_detail->fees_name;
                            $newInvoice->description = $fees_detail->description;
                            $newInvoice->type = "student";
                            $newInvoice->type_id = $student_id;
                            $newInvoice->invoice_date = $fees_detail->invoice_date;
                            $newInvoice->due_date = $fees_detail->due_date;
                            $newInvoice->discount_label = $fees_detail->discount_label;
                            $newInvoice->discount_qty = $fees_detail->discount_qty;
                            $newInvoice->discount_type = $fees_detail->discount_type;
                            $newInvoice->save();

                            $invoiceGeneratedCount++;

                            // invoice item
                            if (count($fees_item) > 0) {
                                foreach ($fees_item as $keySItem => $single_item) {
                                    $newItem = new FinanceInvoiceItem;
                                    $newItem->invoice_id = $newInvoice->id;
                                    $newItem->item_name = $single_item->item_name;
                                    $newItem->item_description = $single_item->item_description;
                                    $newItem->rate = $single_item->rate;
                                    $newItem->qty = $single_item->qty;
                                    $newItem->original_tot = $single_item->qty * $single_item->rate;
                                    $newItem->fees_item_id = $single_item->id;

                                    /*$totWithoutDiscount =   $single_item->rate  *   $single_item->qty;
                                    $tot_discount   =   0;
                                    $abi_discount_type   =   "";
                                    $abi_discount   =   "";
                                    $checkFeesItemDis   =   FinanceFeesItemsDiscount::where([
                                        'item_id'   =>  $single_item->id
                                    ])->get();
                                    foreach ($checkFeesItemDis as $sinFeeItemDis){
                                        $checkStdContainDiscount    =   FinanceFeesStudentDiscount::where([
                                            'discount_id'   =>  $sinFeeItemDis->discount_id,
                                            'student_id'    =>  $student_id
                                        ])->first();
                                        if ($checkStdContainDiscount){
                                            $dis    =   FinanceFeesDiscount::findOrFail($sinFeeItemDis->discount_id);
                                            if ($dis->type == "percentage") {
                                                $abi_discount_type  =   $dis->type;
                                                $abi_discount   =   $dis->percentage;
                                                $amount = ($dis->percentage / 100) * ($single_item->rate * $single_item->qty);
//                                                $totWithoutDiscount = $totWithoutDiscount - $amount;
                                                $tot_discount += $amount;
                                                break;
                                            } else if ($dis->type == "amount") {
                                                $abi_discount   =   $dis->percentage;
                                                $abi_discount_type  =   $dis->type;
//                                                $totWithoutDiscount = $totWithoutDiscount - $dis->percentage;
                                                $tot_discount += $dis->percentage;
                                                break;
                                            } else {

                                            }

                                        }
                                    }
                                    if ($abi_discount_type<>"") {
                                        $newItem->tot_dis = $tot_discount;
                                        $newItem->tot_amt = $totWithoutDiscount - $tot_discount;

                                        $newItem->discount = $abi_discount;
                                        $newItem->dis_type = $abi_discount_type;
                                    }*/

                                    $newItem->save();
                                }
                            }

                            if (count($fees_tax) > 0) {
                                //invoice tax
                                foreach ($request->taxName as $key => $single_tax) {
                                    $newTax = new FinanceInvoiceItemTax;
                                    $newTax->invoice_id = $newInvoice->id;
                                    $newTax->tax_name = $single_tax->tax_name;
                                    $newTax->tax_rate = $single_tax->tax_rate;
                                    $newTax->save();
                                }
                            }
                            $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));

                        } else {
                            // invoice already generated
                        }
                    }
                }
                else{
                    $academicStudentSession = AcademicStudentSession::where([
                        'session_id' => $request->sess_id,
                        'student_id' => $student_id,
                    ])->first();
                    if ($fees_detail->admission_type == $academicStudentSession->admission_type) {
                        $login = Login::where([
                            'user_id' => $student_id,
                            'user_type' => "student"
                        ])->first();
                        if ($login->status == "active") {
                            //check if invoice is generated
                            if (!FinanceInvoice::where([
                                'fees_id' => $fees_detail->id,
                                'type' => "student",
                                'type_id' => $student_id,
                            ])->exists()) {
                                // new invoice
                                $newInvoice = new FinanceInvoice;
                                $newInvoice->fees_id = $fees_detail->id;
                                $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                $newInvoice->fees_name = $fees_detail->fees_name;
                                $newInvoice->description = $fees_detail->description;
                                $newInvoice->type = "student";
                                $newInvoice->type_id = $student_id;
                                $newInvoice->invoice_date = $fees_detail->invoice_date;
                                $newInvoice->due_date = $fees_detail->due_date;
                                $newInvoice->discount_label = $fees_detail->discount_label;
                                $newInvoice->discount_qty = $fees_detail->discount_qty;
                                $newInvoice->discount_type = $fees_detail->discount_type;
                                $newInvoice->save();

                                $invoiceGeneratedCount++;

                                // invoice item
                                if (count($fees_item) > 0) {
                                    foreach ($fees_item as $keySItem => $single_item) {
                                        $newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id = $newInvoice->id;
                                        $newItem->item_name = $single_item->item_name;
                                        $newItem->item_description = $single_item->item_description;
                                        $newItem->rate = $single_item->rate;
                                        $newItem->qty = $single_item->qty;
                                        $newItem->original_tot = $single_item->qty * $single_item->rate;
                                        $newItem->fees_item_id = $single_item->id;
                                        $newItem->save();
                                    }
                                }

                                if (count($fees_tax) > 0) {
                                    //invoice tax
                                    foreach ($request->taxName as $key => $single_tax) {
                                        $newTax = new FinanceInvoiceItemTax;
                                        $newTax->invoice_id = $newInvoice->id;
                                        $newTax->tax_name = $single_tax->tax_name;
                                        $newTax->tax_rate = $single_tax->tax_rate;
                                        $newTax->save();
                                    }
                                }
                                $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));

                            } else {
                                // invoice already generated
                            }
                        }
                    }
                }


            }

            foreach ($FeesPayerStudent as $key => $singlePayer) {
                $fees_detail = FinanceFee::findOrFail($singlePayer->id);
                $fees_item = FinanceFeeItem::where('fees_id', '=', $singlePayer->id)->get();
                $fees_tax = FinanceFeeTax::where('fees_id', '=', $singlePayer->id)->get();

                if ($fees_detail->admission_type == null) {
                    $login = Login::where([
                        'user_id' => $singlePayer->payer_id,
                        'user_type' => "student"
                    ])->first();
                    if ($login->status == "active") {
                        //check if invoice is generated
                        if (!FinanceInvoice::where([
                            'fees_id' => $singlePayer->id,
                            'type' => "student",
                            'type_id' => $student_id,
                        ])->exists()) {
                            // new invoice
                            $newInvoice = new FinanceInvoice;
                            $newInvoice->fees_id = $singlePayer->id;
                            $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                            $newInvoice->fees_name = $fees_detail->fees_name;
                            $newInvoice->description = $fees_detail->description;
                            $newInvoice->type = "student";
                            $newInvoice->type_id = $student_id;
                            $newInvoice->invoice_date = $fees_detail->invoice_date;
                            $newInvoice->due_date = $fees_detail->due_date;
                            $newInvoice->discount_label = $fees_detail->discount_label;
                            $newInvoice->discount_qty = $fees_detail->discount_qty;
                            $newInvoice->discount_type = $fees_detail->discount_type;
                            $newInvoice->save();

                            $invoiceGeneratedCount++;

                            // invoice item
                            if (count($fees_item) > 0) {
                                foreach ($fees_item as $keySItem => $single_item) {
                                    $newItem = new FinanceInvoiceItem;
                                    $newItem->invoice_id = $newInvoice->id;
                                    $newItem->item_name = $single_item->item_name;
                                    $newItem->item_description = $single_item->item_description;
                                    $newItem->rate = $single_item->rate;
                                    $newItem->qty = $single_item->qty;
                                    $newItem->save();
                                }
                            }

                            if (count($fees_tax) > 0) {
                                //invoice tax
                                foreach ($request->taxName as $key => $single_tax) {
                                    $newTax = new FinanceInvoiceItemTax;
                                    $newTax->invoice_id = $newInvoice->id;
                                    $newTax->tax_name = $single_tax->tax_name;
                                    $newTax->tax_rate = $single_tax->tax_rate;
                                    $newTax->save();
                                }
                            }

                            $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));

                        } else {
                            // invoice already generated
                        }
                    }
                }
                else{
                    $academicStudentSession = AcademicStudentSession::where([
                        'session_id' => $request->sess_id,
                        'student_id' => $student_id,
                    ])->first();
                    if ($fees_detail->admission_type == $academicStudentSession->admission_type) {
                        $login = Login::where([
                            'user_id' => $singlePayer->payer_id,
                            'user_type' => "student"
                        ])->first();
                        if ($login->status == "active") {
                            //check if invoice is generated
                            if (!FinanceInvoice::where([
                                'fees_id' => $singlePayer->id,
                                'type' => "student",
                                'type_id' => $student_id,
                            ])->exists()) {
                                // new invoice
                                $newInvoice = new FinanceInvoice;
                                $newInvoice->fees_id = $singlePayer->id;
                                $newInvoice->invoice_id = MyHelper::invoiceIdForAll();
                                $newInvoice->fees_name = $fees_detail->fees_name;
                                $newInvoice->description = $fees_detail->description;
                                $newInvoice->type = "student";
                                $newInvoice->type_id = $student_id;
                                $newInvoice->invoice_date = $fees_detail->invoice_date;
                                $newInvoice->due_date = $fees_detail->due_date;
                                $newInvoice->discount_label = $fees_detail->discount_label;
                                $newInvoice->discount_qty = $fees_detail->discount_qty;
                                $newInvoice->discount_type = $fees_detail->discount_type;
                                $newInvoice->save();

                                $invoiceGeneratedCount++;

                                // invoice item
                                if (count($fees_item) > 0) {
                                    foreach ($fees_item as $keySItem => $single_item) {
                                        $newItem = new FinanceInvoiceItem;
                                        $newItem->invoice_id = $newInvoice->id;
                                        $newItem->item_name = $single_item->item_name;
                                        $newItem->item_description = $single_item->item_description;
                                        $newItem->rate = $single_item->rate;
                                        $newItem->qty = $single_item->qty;
                                        $newItem->save();
                                    }
                                }

                                if (count($fees_tax) > 0) {
                                    //invoice tax
                                    foreach ($request->taxName as $key => $single_tax) {
                                        $newTax = new FinanceInvoiceItemTax;
                                        $newTax->invoice_id = $newInvoice->id;
                                        $newTax->tax_name = $single_tax->tax_name;
                                        $newTax->tax_rate = $single_tax->tax_rate;
                                        $newTax->save();
                                    }
                                }

                                $inv_tot = MyHelper::getInvoiceTotal(Hashids::encode($newInvoice->id));

                            } else {
                                // invoice already generated
                            }
                        }
                    }
                }


                //dd('zz');

            }

            DB::commit();
            return redirect()->back()->with('success', 'Invoice Generated : ' . $invoiceGeneratedCount);
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }


   /* public function RegenerateAllInvoicesSingle(Request $request)
    {
        DB::beginTransaction();
        try {
            $student_id = $request->sid;
            $date_from = Carbon::parse($request->date_from)->format('Y-m-d');
            $date_till = Carbon::parse($request->date_till)->format('Y-m-d');

            // ✅ **Get Academic Session**
            $academicSession = AcademicStudentSession::where('student_id', $student_id)
                ->where('session_id', $request->sess_id)
                ->firstOrFail();

            $section = Section::findOrFail($academicSession->section_id);
            $class = Clas::findOrFail($section->classid);

            // ✅ **Fetch all relevant fees at once**
            $feesPayers = FinanceFee::join('finance_fee_payers as ffp', 'ffp.fees_id', 'finance_fees.id')
                ->where('finance_fees.acc_session_id', $request->sess_id)
                ->whereBetween('finance_fees.invoice_date', [$date_from, $date_till])
                ->whereIn('ffp.payer_type', ['class', 'student', 'subject'])
                ->where(function ($query) use ($class, $student_id) {
                    $query->where('ffp.payer_id', $class->id)
                        ->orWhere('ffp.payer_id', $student_id);
                })
                ->select('finance_fees.*', 'ffp.payer_id', 'ffp.payer_type')
                ->get();

            // ✅ **Get all existing invoices in a single query**
            $existingInvoices = FinanceInvoice::where('type', 'student')
                ->where('type_id', $student_id)
                ->pluck('fees_id')
                ->toArray();

            $invoiceGeneratedCount = 0;

            foreach ($feesPayers as $singlePayer) {
                if (!in_array($singlePayer->id, $existingInvoices)) {
                    $feesDetail = FinanceFee::findOrFail($singlePayer->id);
                    $feesItems = FinanceFeeItem::where('fees_id', $singlePayer->id)->get();
                    $feesTaxes = FinanceFeeTax::where('fees_id', $singlePayer->id)->get();

                    $invoice = new FinanceInvoice();
                    $invoice->fees_id = $singlePayer->id;
                    $invoice->invoice_id = MyHelper::invoiceIdForAll();
                    $invoice->fees_name = $feesDetail->fees_name;
                    $invoice->description = $feesDetail->description;
                    $invoice->type = "student";
                    $invoice->type_id = $student_id;
                    $invoice->invoice_date = $feesDetail->invoice_date;
                    $invoice->due_date = $feesDetail->due_date;
                    $invoice->discount_label = $feesDetail->discount_label ?? '';
                    $invoice->discount_qty = $feesDetail->discount_qty ?? 0;
                    $invoice->discount_type = $feesDetail->discount_type ?? 'fixed';
                    $invoice->save();

                    $invoiceGeneratedCount++;

                    // ✅ **Batch Insert Invoice Items**
                    if ($feesItems->isNotEmpty()) {
                        $items = $feesItems->map(function ($item) use ($invoice) {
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
                    }

                    // ✅ **Batch Insert Invoice Taxes**
                    if ($feesTaxes->isNotEmpty()) {
                        $taxes = $feesTaxes->map(function ($tax) use ($invoice) {
                            return [
                                'invoice_id' => $invoice->id,
                                'tax_name' => $tax->tax_name,
                                'tax_rate' => $tax->tax_rate,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        })->toArray();
                        FinanceInvoiceItemTax::insert($taxes);
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Invoices Generated: ' . $invoiceGeneratedCount);
        } catch (\Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $ex->getMessage());
        }
    }*/

    public function financeDashboardShowHide(Request $request){
       // dd($request->all());
        $date_from  =   Carbon::parse($request->date_from);
        $date_till  =   Carbon::parse($request->date_till);
        $date_till_1  =   Carbon::parse($request->date_till)->addDay(1);
        $paymentMethod  =   $request->payment_method;
//        dd($date_from,$date_till);

        if($paymentMethod == "all"){
            $payments   =   FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                    'fft.id' => $request->fees_type,
                ])
                ->orderBy('payment_date','DESC')
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['finance_invoice_payments.*','fft.id as fees_type','fft.fees_type as fee_type']);
        }
        else{
            $payments   =   FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.payment_method' => $request->payment_method,
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                    'fft.id' => $request->fees_type,
                ])
                ->orderBy('payment_date','DESC')
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['finance_invoice_payments.*','fft.id as fees_type','fft.fees_type as fee_type']);
        }

        $amount_collected   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
        $amount_collected_cash   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->where('payment_type','manual')
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');

        $amount_collected_online   =   FinanceInvoicePayment::where([
            'status' => "active"
        ])
            ->orderBy('payment_date','DESC')
            ->where('payment_type','online')
            ->whereBetween('payment_date',[$date_from,$date_till_1])
            ->groupBy('account_id','collector_id','invoice_id','paid_amount','payment_type','payment_method','transaction_id','payment_date','paid_by','status')
            ->get(['paid_amount'])
            ->sum('paid_amount');
        // dd($payments);
        /*$allFinanceFees      =  FinanceFee::where([
            'status'            =>  'active',
            'acc_session_id'    =>  $this->currentSessionId
        ])->get();*/
        $allFinanceFees     =   DB::table('finance_fees as ff')
            ->join('finance_fees_types as fft','ff.fees_type','=','fft.id')
            ->where([
                'ff.status'            =>  'active',
                'ff.acc_session_id'    =>  $this->currentSessionId,
                'ff.deleted_at'         =>  null,
                'fft.deleted_at'         =>  null,
            ])
            ->select('ff.*','fft.fees_type as fees_type_name')
            ->get();
//        dd($allFinanceFees);
        $allFeesType    =  $this->model->all();
        foreach ($allFeesType as $key=>$type){
           /* $feesTypeTotal   =   DB::table('finance_fees_types as fft')
                ->join('finance_fees as ff','fft.id','=','ff.fees_type')
                ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                ->where([
                    'fft.id'    =>  $type->id,
                    'fip.status' => "active",
                    'fft.deleted_at'    =>  null,
                    'ff.deleted_at'    =>  null,
                    'fi.deleted_at'    =>  null,
                    'fip.deleted_at'    =>  null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->sum('paid_amount');*/

            $feesTypeTotal = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');

            $feesTypeCash = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.payment_type' => "manual",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');
            $feesTypeOnline = FinanceInvoicePayment::join('finance_invoices as fi','fi.id','finance_invoice_payments.invoice_id')
                ->join('finance_fees as ff','ff.id','fi.fees_id')
                ->join('finance_fees_types as fft','fft.id','ff.fees_type')
                ->where([
                    'fft.id'    =>  $type->id,
                    'finance_invoice_payments.status' => "active",
                    'finance_invoice_payments.payment_type' => "online",
                    'finance_invoice_payments.deleted_at' => null,
                    'fi.deleted_at' => null,
                    'ff.deleted_at' => null,
                    'fft.deleted_at' => null,
                ])
                ->whereBetween('payment_date',[$date_from,$date_till_1])
                ->groupBy('finance_invoice_payments.account_id','finance_invoice_payments.collector_id','finance_invoice_payments.invoice_id','finance_invoice_payments.paid_amount','finance_invoice_payments.payment_type','finance_invoice_payments.payment_method','finance_invoice_payments.transaction_id','finance_invoice_payments.payment_date','finance_invoice_payments.paid_by','finance_invoice_payments.status')
                ->get(['paid_amount'])
                ->sum('paid_amount');

            $allFeesType[$key]->tot_paid    =   $feesTypeTotal;
            $allFeesType[$key]->cash_paid    =   $feesTypeCash;
            $allFeesType[$key]->online_paid    =   $feesTypeOnline;

//            dd($feesTypeTotal);
        }
        $allFinanceFeesItems =  FinanceFeeItem::all();
        $allFinanceFeesTax   =  FinanceFeeTax::all();
        //   dd($payments);
        $classes = MyHelper::academic('classes',$this->currentSessionId);
//             dd($classes);
        $sections =  MyHelper::academic('sections',$this->currentSessionId);
        $allFinanceAccount   =  FinanceAccount::where('status','=','active')->orderBy('account_name','ASC')->get();

        $data   =   [
            'allFinanceFees'    =>  $allFinanceFees,
            'allFeesType'       =>  $allFeesType,
            'allFinanceFeesItems'   =>  $allFinanceFeesItems,
            'allFinanceFeesTax'     =>  $allFinanceFeesTax,
            'payments'              =>  $payments,
            'date_from'     =>  $date_from,
            'date_till'     =>  $date_till,
            'amount_collected'  =>  $amount_collected,
            'amount_collected_cash' =>  $amount_collected_cash,
            'amount_collected_online'   =>  $amount_collected_online,
            'classes'   =>  $classes,
            'paymentMethod'   =>  $paymentMethod,
            'allFinanceAccount' =>  $allFinanceAccount,
            'sections'  =>  $sections
        ];
        // dd($data);
        return view('finance.dashboard_new',$data);
    }

    public function billdeskWebview(Request $request){
//        dd($request->all(),$request->m_id,$request->o_id,$request->token,$request->r_url);
        return view('finance.billdesk-webview',[
            'merchantId'    =>  $request->merchantId,
            'bdorderid' =>  $request->bdorderid,
            'authorization_token'   =>  $request->authorization_token,
            'returnUrl' =>  $request->returnUrl,
        ]);
    }

    public function billdeskGetStatus(Request $request,$order_id){
        $billdeskDetails = Billdesk::billdeskDetails();
//        $headers = ["alg" => "HS256", "clientid" => $billdeskDetails->client_id]; // clientid given by billdesk

//        $ch = curl_init( 'https://uat1.billdesk.com/u2/payments/ve1_2/transactions/get');
        $ch = curl_init( 'https://api.billdesk.com/payments/ve1_2/transactions/get');
        $post_data = json_encode([
            'mercid' => $billdeskDetails->merchant_id,
            'orderid' => $order_id,
        ]);

        $ch_headers = array(
            "Content-Type: application/jose",
            "accept: application/jose",
//            "alg : HS256",
//            "clientid: $billdeskDetails->client_id"
        );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $ch_headers);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );

        $result = curl_exec($ch);
//        printf($ch);
        printf($result);

        curl_close($ch);
    }

    public function deleteFeesPayers (Request $request){
       // dd($request->all());
        DB::beginTransaction();
        try {
            FinanceFeePayer::destroy($request->FId);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Delete successfully.',
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ]);
        }
    }

    public function deleteAllInvoicesSingle (Request $request){
      //  dd($request->all());
        $date_from  =   Carbon::parse($request->date_from)->format('Y-m-d');
        $date_till  =   Carbon::parse($request->date_till)->format('Y-m-d');
        $date_till_1  =   Carbon::parse($date_till)->addDay(1)->format('Y-m-d');
        DB::beginTransaction();
        try {
            $FeesInvoicePrev = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                ->where([
                    'finance_fees.acc_session_id' => $request->sess_id,
                    'fi.type_id'                  => $request->sid,
                    'fi.type'                     => "student",
                    'fi.tot_paid_amount'          =>  0 ,
                    'fi.deleted_at'               => null ,
                    'finance_fees.deleted_at'     => null ,
                ])
                ->whereBetween('fi.invoice_date',[$date_from,$date_till])
                ->get(['fi.id']);

            foreach ($FeesInvoicePrev as $invPre){
                $invoices_prev = FinanceInvoice::findOrFail($invPre->id);
                $invoices_prev->delete();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Delete successfully ');
        }
        catch (\Exception $ex){
            DB::rollBack();
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    public function allInvoicePaidUnpaid(){
        return view('finance.all-invoice-paid-unpaid',[
            'show' => 0,
            'date_from' => Carbon::parse(Carbon::today()),
            'date_till' => Carbon::parse(Carbon::today()),
            'All_invoice' => null,
            'status' => null,
        ]);
    }

    public function retrieveAllInvoicePaidUnpaid(Request $request){
    //    dd($request->all());
        $date_from  =   Carbon::parse($request->date_from)->format('Y-m-d');
        $date_till  =   Carbon::parse($request->date_till)->format('Y-m-d');
        $date_till_1  =   Carbon::parse($date_till)->addDay(1)->format('Y-m-d');
        $diff_start_end = Carbon::parse($request->date_from)->diffInDays(Carbon::parse($request->date_till)) + 1;
       // dd($diff_start_end);

        if($diff_start_end > 90 ){
            return redirect()->back()->with('error','Maximum days should not greater than 90');
        }
       if($request->status == "paid"){
          $All_invoice = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
               ->where([
                   'finance_fees.acc_session_id' => $this->currentSessionId,
                   'fi.type'                     => "student",
                   'fi.deleted_at'               => null ,
                   'finance_fees.deleted_at'     => null ,
               ])
               ->where('fi.tot_paid_amount', '!=', '0')
               ->whereBetween('fi.invoice_date',[$date_from,$date_till])
               ->get(['finance_fees.fees_name','fi.type_id','fi.tot_amount','fi.invoice_date']);
        //   dd($All_invoice);
       }
       elseif ($request->status == "unpaid"){
           $All_invoice = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
               ->where([
                   'finance_fees.acc_session_id' => $this->currentSessionId,
                   'fi.type'                     => "student",
                   'fi.tot_paid_amount'          =>  0 ,
                   'fi.deleted_at'               => null ,
                   'finance_fees.deleted_at'     => null ,
               ])
               ->whereBetween('fi.invoice_date',[$date_from,$date_till])
               ->get(['finance_fees.fees_name','fi.type_id','fi.tot_amount','fi.invoice_date']);
       }
        return view('finance.all-invoice-paid-unpaid',[
            'show' => 1,
            'date_from' => $date_from,
            'date_till' => $date_till,
            'All_invoice' => $All_invoice,
            'status' => $request->status,
        ]);
    }

    public function viewDiscountStudent(Request $request){
        $disId = Hashids::decode($request->disId)[0];
        $FinanceFeesDiscount = FinanceFeesDiscount::findOrFail($disId);
        $FinanceFeesStudentDiscount = FinanceFeesStudentDiscount::where(['discount_id' => $disId])->get();

        return view('finance.show-discount-students',[
           'FinanceFeesStudentDiscount' => $FinanceFeesStudentDiscount,
           'FinanceFeesDiscount' => $FinanceFeesDiscount,
        ]);
    }

    public function sendDateRange(Request $request){
        $date_from  =   Carbon::parse($request->from_date)->format('Y-m-d');
        $date_till  =   Carbon::parse($request->to_date)->format('Y-m-d');
        $date_till_1  =   Carbon::parse($date_till)->addDay(1)->format('Y-m-d');
        $financeFees    =   FinanceFee::where(['acc_session_id'    =>  $this->currentSessionId])
            ->whereBetween('due_date',[$date_from,$date_till_1])
            ->get(['id','fees_name']);
      //  dd($financeFees);
        return response()->json([
            'status'    =>  "success",
            'financeFees'    =>  $financeFees,

        ]);
    }


}

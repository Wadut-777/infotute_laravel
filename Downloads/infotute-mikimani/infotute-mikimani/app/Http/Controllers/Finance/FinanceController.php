<?php

namespace App\Http\Controllers\Finance;

use App\models\Finance\FinanceAccount;
use App\models\Finance\FinanceInvoicePayment;
use App\models\Finance\Wallet\Wallet;
use App\models\Finance\Wallet\WalletCredit;
use App\Repositories\Repository;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class FinanceController extends Controller{

    protected $model;

    public function __construct(FinanceAccount $financeAccount)
    {
        $this->model = new Repository($financeAccount);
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

    public function updateOnline(Request $request){
        $accId  =   Hashids::decode($request->accountid)[0];
        $account    =   FinanceAccount::findOrFail($accId);
        if ($account->exists()){
            FinanceAccount::query()->update(['online' => 0]);
            $account->online    =   1;
            $account->update();
            return response()->json([
               'status'     =>  'success',
               'message'    =>  "updated successfully"
            ]);
        }
        else{
            return response()->json([
                'status'    =>  "error",
                'message'   =>  "Invalid Account"
            ]);
        }
    }

    public function paymentDetails(Request $request){
//        dd($request->accId,$request->date);
        $accId  =   Hashids::decode($request->accId)[0];
        $date   =   $request->date;
        if (FinanceAccount::findOrFail($accId)->exists()){
            if ($date==null) {
                $payments    =   DB::table('finance_fees as ff')
                    ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                    ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                    ->where([
                        'ff.deleted_at'     =>  null,
                        'fi.deleted_at'     =>  null,
                        'fip.deleted_at'    =>  null,
                        'ff.status'         =>  "active",
                        'fi.status'         =>  "active",
                        'fip.status'        =>  "active",
                        'fip.account_id'    =>  $accId,
                        'ff.acc_session_id' =>  $this->currentSessionId
                    ])
                    ->orderBy('fip.payment_date','DESC')
                    ->get(['fi.invoice_id','fip.id','ff.fees_name','fip.paid_amount','fip.payment_type','fip.payment_method','fip.transaction_id','fip.payment_date','fi.type','fi.type_id','fi.grand_total','fi.grand_discount','fi.tot_amount','fi.tot_paid_amount']);
//            dd($payments);

                /*$payments   =   FinanceInvoicePayment::where([
                                    'account_id' => $accId
                                ])
                                ->orderBy('payment_date','DESC')
                                ->get();*/
            }
            else{
                $payments    =   DB::table('finance_fees as ff')
                    ->join('finance_invoices as fi','ff.id','=','fi.fees_id')
                    ->join('finance_invoice_payments as fip','fi.id','=','fip.invoice_id')
                    ->where([
                        'ff.deleted_at'     =>  null,
                        'fi.deleted_at'     =>  null,
                        'fip.deleted_at'    =>  null,
                        'ff.status'         =>  "active",
                        'fi.status'         =>  "active",
                        'fip.status'        =>  "active",
                        'fip.account_id'    =>  $accId,
                        'ff.acc_session_id' =>  $this->currentSessionId
                    ])
                    ->whereDate('fip.payment_date',Carbon::today())
                    ->orderBy('fip.payment_date','DESC')
                    ->get(['fi.invoice_id','fip.id','ff.fees_name','fip.paid_amount','fip.payment_type','fip.payment_method','fip.transaction_id','fip.payment_date','fi.type','fi.type_id','fi.grand_total','fi.grand_discount','fi.tot_amount','fi.tot_paid_amount']);
//            dd($payments);
                /*$payments   =   FinanceInvoicePayment::where([
                                    'account_id' => $accId
                                ])
                                ->whereDate('payment_date',Carbon::today())
                                ->get();*/
            }

            $Account = FinanceAccount::all();
        //    dd($payments);
            $data   =   [
                            'payments'  =>  $payments,
                            'Account'  =>  $Account
                        ];
          /*  return view('finance.fees_payments',$data);  */
            return view('finance.fees_payments_new',$data);
        }
        else{
            return redirect()->back()->with('error','Invalid Account');
        }
    }

    public function updateAccount(Request $request){
        //dd($request->all());
        $accId =   Hashids::decode($request->accountId)[0];

        $request->validate([
            'account_name'   => 'required|max:500|unique:finance_accounts,account_name,'.$accId,
            'account_number' => 'required|max:500|unique:finance_accounts,account_number,'.$accId
        ]);

        if ($this->model->update($request->only($this->model->getModel()->fillable), $accId)){
            return redirect()->back()->with('success','Account Update Successful');
        }
        else{
            return redirect()->back()->with('error','Account Update Unsuccessful');
        }
    }

    public function deleteFinanceAccount(Request $request){
        //dd($request->all());
        $id =   Hashids::decode($request->accountId)[0];
        if ($this->model->delete($id)){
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

    public function saveAccount(Request $request){
       // dd($request->all());
        //dd(str_pad(20, 8, "0", STR_PAD_LEFT),str_pad(20.1, 8, "0", STR_PAD_LEFT));
        $request->validate([
            'account_name'   => 'required|max:500|unique:finance_accounts,account_name',
            'account_number' => 'required|max:500|unique:finance_accounts,account_number'
        ]);
        //dd($request->all());
        DB::beginTransaction();
        try {
            $newAccount = new FinanceAccount;
            $newAccount->online = $request->online;
            $newAccount->account_name = $request->account_name;
            $newAccount->account_number = $request->account_number;
            $newAccount->split_label = $request->split_label;
            $newAccount->save();

            DB::commit();
            return redirect()->back()->with('success', 'Account Save Successful');

        /*if ($this->model->create($request->only($this->model->getModel()->fillable))){
            return redirect()->back()->with('success','Account Save Successful');
        }
        else{
            return redirect()->back()->with('error','Account Save Unsuccessful');
        }*/
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getAccount(){
        $allAccounts    =    $this->model->all();
        return view('finance.account',[
            'allAccounts'   =>  $allAccounts
        ]);
    }

    public function createWallet(Request $request){
//        dd($request->all());
        $checkWallet    =   Wallet::where('login_id',$request->user_id)->first();
        if (!$checkWallet){
            $newWallet  =   new Wallet();
            $newWallet->login_id    =   $request->user_id;
            if ($newWallet->save()){
                return redirect()->back()->with('success','Wallet Created');
            }
            else{
                return redirect()->back()->with('error',"Failed to create Wallet for this user");
            }
        }
        else{
            return redirect()->back()->with('error',"Wallet already exists for this user");
        }
    }

    public function addCreditWallet(Request $request){
//        dd($request->all());
        $request->validate([
            'creditAmt'=>   "required|numeric",
            'creditType'=>   "required",
            'credit_transaction_id'=>   "required",
            'unique_id'=>   "required|numeric|exists:logins,id",
        ]);
        $checkWallet    =   Wallet::where('login_id',$request->unique_id)->first();
        if ($checkWallet){
            $newCredit  =   new WalletCredit();
            $newCredit->wallet_id       =   $checkWallet->id;
            $newCredit->amount          =   $request->creditAmt;
            $newCredit->transaction_type    =   $request->creditType;
            $newCredit->transaction_id=   $request->credit_transaction_id;
            $newCredit->added_by_id=   Auth::id();
            $newCredit->added_date=   Carbon::now();
            if ($newCredit->save()){
                return redirect()-> back()->with('success','Amount successfully added');
            }
            else{
                return redirect()->back()->with('error','Failed to add');
            }
        }
        else{
            return redirect()->back()->with('error','Failed to add');
        }
    }

    public function walletStatement($login_id){
   //     dd($login_id);
        $checkWallet    =   Wallet::where('login_id',$login_id)->first();
        if ($checkWallet) {
            $credits = MyHelper::walletCreditStatement($checkWallet->id);
            $debits = MyHelper::walletDebitStatement($checkWallet->id);
            $allCreditDebit = $credits->concat($debits);
            $allCreditDebit = collect($allCreditDebit)->sortByDesc('date');

            $sorted = $allCreditDebit;
            $sorted->values()->all();
           // dd($sorted);

            $rem_amt    =   MyHelper::walletDetails($login_id);

            return view('finance.wallet-statements',[
                'credits'   =>  $credits,
                'debits'    =>  $debits,
                'rem_amt'   =>  $rem_amt,
                'sorted'    =>  $sorted,
                'login_id'  =>  $login_id
            ]);
        }
    }

}

<?php

namespace App\Http\Controllers\Mobile\Fees;

use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeesType;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\models\Finance\FinanceInvoiceItemTax;
use App\models\Finance\FinanceInvoicePayment;
use App\models\Settings\OrganizationSettings;
use App\models\Students\AdmittedStudent;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;

class FeesController extends Controller
{
    //get all invoice student
    public function getAllInvoiceStudent()
    {
        $user = Auth::user();
        $allInvoices = [];
        $singleDetail = [];
        $studentAcademic = [];
        $studentDetails = [];

        $id =  Session::get('stdId');

        if($id <> null)
        {
            $allInvoices   =   FinanceInvoice::where([
                ['type','=','student'],
                ['type_id','=',$id]
            ])->orderBy('invoice_date',"DESC")->get();

            $singleDetail = AdmittedStudent::where(['parent_id' => $user->user_id])->get();
        }
        else
        {
            if($user->user_type == "student")
            {
                $allInvoices   =   FinanceInvoice::where([
                    ['type','=','student'],
                    ['type_id','=',$user->user_id],
                ])->orderBy('invoice_date',"DESC")->get();

                $singleDetail     =   AdmittedStudent::findOrFail($user->user_id);
                $studentAcademic  =   MyHelper::studentAcademic($user->user_id,$singleDetail->section_id);
                $studentDetails   =   MyHelper::singleUserDetail($user->user_id,"student");
            }
            elseif($user->user_type == "parent")
            {
                $allInvoices   =   FinanceInvoice::where([
                    ['type','=','student'],
                ])->orderBy('invoice_date',"DESC")->get();

                $singleDetail = AdmittedStudent::where(['parent_id' => $user->user_id])->get();

            }
        }

        $data = [
            'allInvoices'     => $allInvoices,
            'singleDetail'    => $singleDetail,
            'studentAcademic' => $studentAcademic,
            'studentDetails'  => $studentDetails,
        ];

        return view('mobile.pages.Fees.all_invoice_student',$data);
    }

    //make payment page
    public function makePaymentPageMobile($id)
    {
        $invoice_id     =   Hashids::decode($id)[0];

        //$fees_detail    =   FinanceFee::findOrFail(FinanceInvoice::findOrFail($invoice_id,array('fees_id'))->fees_id);

        $invoice_tot         =   MyHelper::getInvoiceTotal($id);
        $invoice_tot_paid    =   MyHelper::getInvoicePaymentAmount($id);

        $invoiceDetail  =   FinanceInvoice::findOrFail($invoice_id);
        $financeFees   =   FinanceFee::findOrFail($invoiceDetail->fees_id);
        $fees_type     =   FinanceFeesType::findOrFail($financeFees->fees_type,['fees_type']);

        $data = [
            'due_amount'    =>  $invoice_tot-$invoice_tot_paid,
            'invoiceDetail' =>  $invoiceDetail,
            'financeFees'   =>  $financeFees,
            'fees_type'     =>  $fees_type,
        ];

        return view('mobile.pages.Fees.make_payment_page',$data);
    }


    //receipt page
    public function receiptPage($id,Request $request)
    {
        //dd($request->id);
        $allSettings    =   OrganizationSettings::all(['key','value']);
        $settings       =   [];
        foreach ($allSettings as $setting){
            $sinSet[$setting->key]   =   $setting->value;
            $settings                =   $sinSet;
        }
        $objSettings    =   (object)$settings;

        $invoice_id         = Hashids::decode($request->id)[0];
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
        /*$data = ['sId' => $id];*/
        return view('mobile.pages.Fees.receipt',$data);
    }
}

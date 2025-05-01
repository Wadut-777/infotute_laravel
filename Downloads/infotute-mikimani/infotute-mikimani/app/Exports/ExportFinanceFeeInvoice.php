<?php

namespace App\Exports;

use App\Login;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceInvoice;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportFinanceFeeInvoice implements FromCollection, WithHeadings
{
    protected $type;
    protected $fees_id;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($type,$fees_id)
    {
       // $this->currentSessionId = $currentSessionId;
        $this->type = $type;
        $this->fees_id   =  $fees_id;

    }
    public function collection()
    {
        if ($this->type=="sample"){
          //  dd('sample');
            $array=[];

            $arr['invoice_id']="";
            $arr['fees_name']="New Admission Fee for AY'22-23";
            $arr['type']="student";
            $arr['unique_id']="0318";
            $arr['invoice_date']="2022-03-18";
            $arr['due_date']="2022-03-31";
            $arr['tot_amount']="6500";
            $arr['tot_paid_amount']="6500";
            $arr['grand_total']="6500";
            $arr['grand_discount']="0";
            $arr['grand_tax']="0";
            $arr['discount_label']="";
            $arr['discount_qty']="";
            $arr['discount_type']="";
            $arr['description']="invoice description";
            $arr['items']=[
                ["item_name" => "Admission Fee", "rate" => 3500.0, "qty" => 1, "original_tot"=>3500.0],
                ["item_name" => "Establishment Fee", "rate" => 2500.0, "qty" => 1, "original_tot"=>2500.0],
                ["item_name" => "Caution Deposit", "rate" => 500.0, "qty" => 1, "original_tot"=>500.0]
            ];

            $array[]=$arr;
           // dd($array);

            return collect($array);
        }
        else{

             $financeInvoice = FinanceInvoice::where(['fees_id' => $this->fees_id ])/*->take(10)*/
                 ->select('id','invoice_id','fees_name','type','type_id','invoice_date','due_date','tot_amount','tot_paid_amount','grand_total','grand_discount','grand_tax','discount_label','discount_qty','discount_type','description')
                 ->get();

           // dd($login);
            foreach ($financeInvoice as $key => $invoice) {
           //     dd($invoice->type_id);
                $login =  Login::where([
                    'user_type' => 'student',
                    'user_id' =>  $invoice->type_id
                ])->first();
                $fees = FinanceFee::where([
                    'id'  => $this->fees_id
                ])->first();
                //dd($fees);
                $financeInvoice[$key]->type_id  =   $login->unique_id;
                $financeInvoice[$key]->fees_name  =   $fees->fees_name;
                $invoiceItem = DB::table('finance_invoice_items')
                    ->where([
                        'invoice_id' => $invoice->id
                    ])
                    ->select('item_name','rate','qty','original_tot')
                    ->get();
                $financeInvoice[$key]->items = $invoiceItem;
                unset($invoice->id);
            }
          //  dd($financeInvoice);
            return  $financeInvoice;
        }
    }
    public function headings(): array{

            $myHeaders  =  ['invoice_id','Fess_Name','type','unique_id','Invoice_Date','Due_Date','tot_amount','tot_paid_amount','grand_total','grand_discount','grand_tax','discount_label','discount_qty','discount_type','description','items'];


        return $myHeaders;
    }
}

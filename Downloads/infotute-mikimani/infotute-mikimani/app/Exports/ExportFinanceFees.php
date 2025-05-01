<?php

namespace App\Exports;

use App\models\Finance\FinanceFee;
use App\Services\MyHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportFinanceFees implements FromCollection, WithHeadings
{
    protected $currentSessionId;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($currentSessionId,$type)
    {
        $this->currentSessionId = $currentSessionId;
        $this->type = $type;
    }

    public function collection()
    {
        /*fee
        loop items*/
        if ($this->type=="sample"){
            //   dd('sample');

                $financeFees = [
                    "id" => 61,
                    "fees_name" => "New Admission Fee for AY'22-23",
                    "description" => "New Admission for AY'22-23",
                    "fees_type" => 1,
                    "admission_type" => "new",
                    "invoice_date" => "2022-03-18",
                    "due_date" => "2022-03-31"
                ];
                $financeFees[111] = [
                "type" => "Admission Fees"
            ];
                $financeFees[222] = [
                'no_of_fees'=>1,
                'fees_interval'=>3
            ];
                $financeFees[333] = [
                $financeFees[333][0] = [
                    "item_name" => "Admission Fee",
                    "rate" => 3500.0,
                    "qty" => 1
                ],
                $financeFees[333][1] = [
                    "item_name" => "Establishment Fee",
                    "rate" => 2500.0,
                    "qty" => 1
                ],
                $financeFees[333][2] = [
                    "item_name" => "Caution Deposit",
                    "rate" => 500.0,
                    "qty" => 1
                ],
            ];
                $financeFees[444] = [
                $financeFees[444][0] = ["payer_type" => "class",
                    "name" => "KG-I"],
                $financeFees[444][1] = ["payer_type" => "class",
                    "name" => "KG-II"]
            ];
                $financeFees[555] = [];



            $array=[];

                $arr['fees_name']="New Admission Fee for AY'22-23";
                $arr['description']="New Admission for AY'22-23";
                $arr['type']="Admission Fees";
                $arr['admission_type']="new";
                $arr['interval']= ['no_of_fees'=>1, 'fees_interval'=>3];
                $arr['invoice_date']="2022-03-18";
                $arr['due_date']="2022-03-31";
                $arr['items']=[
                ["item_name" => "Admission Fee", "rate" => 3500.0, "qty" => 1],
                ["item_name" => "Establishment Fee", "rate" => 2500.0, "qty" => 1],
                ["item_name" => "Caution Deposit", "rate" => 500.0, "qty" => 1]
            ];
                $arr['payer']=[
                ["payer_type" => "class", "name" => "KG-I"],
                ["payer_type" => "class", "name" => "KG-II"]
            ];
                $arr['tax']=[];


            $array[]=$arr;
               // dd($arr);

          // dd($array);
          //  dd($financeFees);
            return collect($array);
        }
        else{
            $financeFees = FinanceFee::where('acc_session_id' , $this->currentSessionId)
                ->select('id','fees_name','description','fees_type','admission_type','invoice_date','due_date')
                ->get();
//dd($financeFees);

            $array=[];
            foreach ($financeFees as $key => $fees) {
                //dd('hh');
                $feesType = DB::table('finance_fees_types')
                    ->where('id', $fees->fees_type)
                    ->select('finance_fees_types.fees_type')
                    ->get();
                $financeFees[$key]->type = $feesType[0]->fees_type;
               // dd($financeFees);
                $feesItems = DB::table('finance_fee_items')
                    ->where('fees_id', $fees->id)
                    ->select('finance_fee_items.item_name', 'finance_fee_items.rate', 'finance_fee_items.qty')
                    ->get();
                $financeFees[$key]->items = $feesItems;

                $feesPayer = DB::table('finance_fee_payers')
                    ->join('classes','classes.id', 'finance_fee_payers.payer_id')
                    ->where('finance_fee_payers.fees_id', $fees->id)
                    ->select('finance_fee_payers.payer_type','classes.name')
                    ->get();
                $financeFees[$key]->payer = $feesPayer;

                $feesTax = DB::table('finance_fee_taxes')
                    ->where('fees_id', $fees->id)
                    ->select('finance_fee_taxes.tax_name','finance_fee_taxes.tax_rate')
                    ->get();
                $financeFees[$key]->tax = $feesTax;

                $arr['fees_name']=$fees->fees_name;
                $arr['description']=$fees->description;
                $arr['type']=$feesType[0]->fees_type;
                $arr['admission_type']=$fees->admission_type;
                $arr['invoice_date']=$fees->invoice_date;
                $arr['due_date']=$fees->due_date;
                $arr['items']=$feesItems;
                $arr['payer']=$feesPayer;
                $arr['tax']=$feesTax;

                $array[]=$arr;
                //dd($arr);
                unset($fees->id);
                unset($fees->fees_type);
            }
         //   dd($array);
           // dd($financeFees);
            return collect($array);
        }

    }

    public function headings(): array{
        if ($this->type=="sample"){
            $myHeaders  =  ['Fess_Name','Description','Fees_Type','Admission_Type','Interval','Due_Date','Invoice_Date','Item','Payer','Tax'];
        }
        else{
            $myHeaders  =  ['Fess_Name','Description','Fees_Type','Admission_Type','Due_Date','Invoice_Date','Item','Payer','Tax'];
        }
        return $myHeaders;
    }

}

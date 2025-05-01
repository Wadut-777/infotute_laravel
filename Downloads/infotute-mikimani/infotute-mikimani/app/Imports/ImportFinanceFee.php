<?php

namespace App\Imports;

use App\models\Clas;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeeItem;
use App\models\Finance\FinanceFeePayer;
use App\models\Finance\FinanceFeesType;
use App\models\Finance\FinanceFeeTax;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class ImportFinanceFee implements ToCollection
{
    private $count     =  0;
    private $notSaved  =  [];
    /**
    * @param Collection $collection
    */
    public function __construct($currentSessionId)
    {
        $this->currentSessionId = $currentSessionId;
    }
    public function collection(Collection $collection)
    {
       // dd($collection);

        foreach ($collection as $key=>$row){
           // dd($row[2]);
            if ($key<>0) {
            //  dd($row[2]);

                $check = false;
                if (FinanceFee::where([
                    'fees_name' => $row[0],
                    'acc_session_id' => $this->currentSessionId
                ])->exists()) {
                    $check = true;

                }

                if (!$check) {
                    $feesType = $row[2];
       //             dd($feesType);

                    $feesTypee = FinanceFeesType::where([
                        'fees_type' => $feesType
                    ])->get();
                //    dd($feesTypee);
                    $fees = new FinanceFee();
                    $fees->fees_name = $row[0];
                    $fees->description = $row[1];
                    $fees->admission_type = $row[3];
                    $fees->due_date = $row[5];
                    $fees->invoice_date = $row[6];
                    $fees->acc_session_id = $this->currentSessionId;

                    foreach ($feesTypee as $type) {
                        $fees->fees_type = $type->id;
                    }

                    $fees->save();
                    ++$this->count;
                //    dd($fees->id);
                    $interval = json_decode( $row[4]);

                   // dd($interval->fees_interval);
                    if($feesType=="Recurring Fees"){
                        $invoice_date=Carbon::parse($row[6]);
                        $due_date = Carbon::parse($row[5]);
                        $invoice_date->addMonth($interval->fees_interval);
                        $due_date->addMonthsNoOverflow($interval->fees_interval)->endOfMonth();
                        //dd($invoice_date,$due_date);
                    }


                    /*  $items = explode(',', $row[4]);*/

                    $items = json_decode( $row[7]);
                    //  dd($items->item_name);

                    foreach ($items as $k=>$item){
                        $feesItem = new FinanceFeeItem();
                        $feesItem->fees_id = $fees->id;
                        $feesItem->item_name = $item->item_name;
                        $feesItem->rate = $item->rate;
                        $feesItem->qty = $item->qty;
                        // dd($feesItem);
                        $feesItem->save();
                    }

                    $feesPayer = json_decode( $row[8]);
                    // dd($feesPayer);
                    $feesPayers = Clas::where([
                        'name' => $feesPayer[0]->name
                    ])->get();
                    //dd($feesPayers);
                    foreach ($feesPayer as $k=>$payer){
                        $payerr = new FinanceFeePayer();
                        $payerr->fees_id = $fees->id;
                        $payerr->payer_type = $payer->payer_type;
                        foreach ($feesPayers as $payers){
                            $payerr->payer_id = $payers->id;
                        }
                        //  dd($payerr);
                        $payerr->save();
                    }

                    $feesTax = json_decode( $row[9]);
                    // dd($feesTax);
                  if($feesTax){
                    foreach ($feesTax as $tax){
                        $taxes = new FinanceFeeTax();
                        $taxes->fees_id = $fees->id;
                        $taxes->tax_name = $tax->tax_name;
                        $taxes->tax_rate = $tax->tax_rate;
                        //dd($taxes);
                        $taxes->save();
                    }
                  }
                }
                else{
                    $this->notSaved[]  =  ++$key;
                }
            }

        }

    }
    public function getRowCount(): int{
        return $this->count;
    }

    public function getNotSavedCount(): array {
        return $this->notSaved;
    }
}

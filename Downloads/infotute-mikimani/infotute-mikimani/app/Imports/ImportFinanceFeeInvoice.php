<?php

namespace App\Imports;

use App\Login;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoiceItem;
use App\Services\MyHelper;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ImportFinanceFeeInvoice implements ToCollection
{
    private $count     =  0;
    private $notSaved  =  [];
    private $fees_id   =   null;
    /**
    * @param Collection $collection
    */
    public function __construct($fees_id)
    {
        $this->fees_id = $fees_id;
    }
    public function collection(Collection $collection)
    {
        // dd($collection);
        foreach ($collection as $key=>$row){
        //    dd($this->fees_id);
            if ($key<>0) {
               // dd($row);
                $unique_id = $row[3];
                // dd($unique_id);
                $login = Login::where([
                    'unique_id' => $unique_id
                ])->first();
                // dd($login);
              /*  $fees = FinanceFee::where([
                    'fees_name' => $row[1]
                ])->first();*/
                $check = false;
                if($login){
                  //  dd('aa');
                  //  dd($this->fees_id, $login->user_type, $login->user_id);
                    $FinanceInvoice = FinanceInvoice::where([
                        'fees_id' => $this->fees_id,
                        'type'  =>  $login->user_type,
                        'type_id' => $login->user_id,
                    ])->first();
                    if ($FinanceInvoice) {
                        $check = true;

                    }
                    if (!$check) {
                     //  dd('aaaaaa');
                        $items = json_decode($row[15]);
                        // dd($items);
                        $invoice = new FinanceInvoice();
                        $invoice->invoice_id = MyHelper::invoiceIdForAll();;
                        $invoice->fees_id = $this->fees_id;
                        $invoice->type = $row[2];
                        $invoice->type_id = $login->user_id;
                        $invoice->invoice_date = $row[4];
                        $invoice->due_date = $row[5];
                        $invoice->tot_amount = $row[6];
                        $invoice->tot_paid_amount = $row[7];
                        $invoice->grand_total = $row[8];
                        $invoice->grand_discount = $row[9];
                        $invoice->grand_tax = $row[10];
                        $invoice->discount_label = $row[11];
                        $invoice->discount_qty = $row[12];
                        $invoice->discount_type = $row[13];
                        $invoice->description = $row[14];
                      //   dd($invoice);
                        $invoice->save();
                        ++$this->count;
                        //dd($invoice->id);
                        foreach ($items as $k => $item) {
                            //dd($item);
                            $invoiceItem = new FinanceInvoiceItem();
                            $invoiceItem->invoice_id = $invoice->id;
                            $invoiceItem->item_name = $item->item_name;
                            $invoiceItem->rate = $item->rate;
                            $invoiceItem->qty = $item->qty;
                            $invoiceItem->original_tot = $item->original_tot;
                            // dd($invoiceItem);
                            $invoiceItem->save();
                        }
                    }
                    else{
                       // dd('bbbbb');
                        $this->notSaved[]  =  ++$key;
                    }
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

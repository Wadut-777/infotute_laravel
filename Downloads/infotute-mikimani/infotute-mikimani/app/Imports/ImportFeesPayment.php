<?php

namespace App\Imports;

use App\Login;
use App\models\Finance\FinanceFee;
use App\models\Finance\FinanceFeePayer;
use App\models\Finance\FinanceInvoice;
use App\models\Finance\FinanceInvoicePayment;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\Services\MyHelper;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class ImportFeesPayment implements ToCollection
{
    private $count     =  0;
    private $notSaved  =  [];
    /**
    * @param Collection $collection
    */
    public function __construct($Payment_method, $account_no)
    {
        $this->Payment_method = $Payment_method;
        $this->account_no = $account_no;
    }
    public function collection(Collection $rows)
    {
        //
        $headers  =  $rows[0];
        $fees = [];
        foreach ($headers as $k=>$item) {
            if (($k > 3)&&(!empty($item))) {
                $fee = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                    ->where(['finance_fees.fees_name' => $item])
                    ->first(['finance_fees.id as fId','fi.id as InvId', 'finance_fees.fees_name']);

                if ($fee) {
                    $headers[$k] = $fee;
                }
            }
        }
      //  dd($headers);
        foreach ($rows as $key => $row) {
            if ($key <> 0) {
                foreach($row as $h=>$cell) {
                    $UniqueId = Login::where(['unique_id' => $row[2]])->first();
                   /* $UserId = AdmittedStudent::where([
                        'id' => $UniqueId->user_id,
                        'deleted_at' => null
                    ])->first();
                    $ClassId = Section::where(['id' => $UserId->section_id])->first(['classid']);*/
//dd($ClassId);

                    if (($h > 3)&&(!empty($cell))) {
                      //  dd($cell);
                      /*  $invoices = FinanceInvoice::where([
                            'fees_id'  => $headers[$h]->fId,
                            'type' => "student",
                            'type_id' => $UniqueId->user_id,
                        ])->get();*/
                        $invoices = FinanceFee::join('finance_invoices as fi','fi.fees_id','finance_fees.id')
                           ->where([
                               'fi.type' => "student",
                               'fi.type_id' => $UniqueId->user_id,
                               'finance_fees.fees_name' => $headers[$h]->fees_name,
                               'finance_fees.deleted_at' => null,
                               'fi.deleted_at' => null,
                           ])->get();
//dd($invoices);
                            foreach ($invoices as $invoice) {
                                $invoice_tot = $invoice->tot_amount;
                                $invoice_tot_paid = $invoice->tot_paid_amount;
                                $remainingAmount = $invoice_tot - $invoice_tot_paid;
                                DB::beginTransaction();
                                try {
                                if ($remainingAmount > 0) {
                                    $inv = FinanceInvoice::findOrFail($invoice->id);
                                    $inv->tot_paid_amount = $remainingAmount;
                                //     dd($inv);
                                    $inv->update();
                                }
                                if (!FinanceInvoicePayment::where(['invoice_id' => $invoice->id])->exists()) {
                                    $savePayment = new FinanceInvoicePayment;
                                    $savePayment->invoice_id = $invoice->id;
                                    $savePayment->paid_amount = $remainingAmount;
                                    $savePayment->payment_type = "manual";
                                    $savePayment->payment_method = $this->Payment_method;
                                    $savePayment->transaction_id = "dummy";

                                    $savePayment->payment_date = $cell;
                                    $savePayment->paid_by = "parent";
                                    $savePayment->account_id = $this->account_no;
                                    if (Auth::id()) {
                                        $savePayment->collector_id = Auth::id();
                                    }
                                    $savePayment->save();

                                }
                                    DB::commit();
                                }
                                catch (\Exception $e){
                                    DB::rollBack();
                                    return redirect()->back()->with('error',$e->getMessage());
                                }
                            }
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

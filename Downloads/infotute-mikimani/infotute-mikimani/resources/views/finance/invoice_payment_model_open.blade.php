<div class="modal fade" id="invoicePaymentModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 100%; padding: 0px !important;">
            <form action="{{route("invoice-payment")}}" method="post">
                @csrf
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary" style="">
                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Payment</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Due Amount</label>
                                <span class="form-control">Rs. @{{ due_amount }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Payment Amount</label>
                                <input type="text" v-if="financeFees.partial_payment==1" name="paid_amount" class="form-control" v-model="pay_amount_partial" required @keypress="isNumber($event)">
                                <input type="text" v-if="financeFees.partial_payment==0" name="paid_amount" class="form-control" readonly v-model="pay_amount" required @keypress="isNumber($event)">
                                <small v-if="financeFees.partial_payment==0" style="color: red">Partial Payment Unavailable</small>
                            </div>
                        </div>
                    </div>


                    @include('finance.payment_modal_open')

                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'">Pay @{{ due_amount - discount_amount }} </button>
                    <span id="virtualPay" @click="pay()" class="btn btn-primary" v-if="payment_type=='virtual'">Pay</span>
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    <input type="hidden" name="invoice_id" v-model="invoiceId">
                    {{--<input type="hidden" name="unique_id" value="{{$unique_id}}">--}}
                </div>
                </div>
            </form>
        </div>
    </div>
</div>

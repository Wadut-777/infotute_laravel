<div class="form-group">
    <span style="color: red">*</span>
    <label class="text-success form-label">Payment Type</label>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="pay_type" id="radio1" value="manual" v-model="payment_type">
        <label class="text-success form-label" for="radio1">Manual</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="pay_type" id="radio2" value="virtual" v-model="payment_type">
        <label class="text-success form-label" for="radio2">Online</label>
    </div>
</div>
<div v-if="payment_type=='manual'">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Payment Methods</label>
                <span style="color: red">*</span>
                <select name="payment_method" class="form-control payment_method" v-model="payment_method" @change="onChangePaymentMethod($event)">
                    <option value="bank" selected>Bank Collect</option>
                    <option value="upi">UPI</option>
                    <option value="cash" >Cash</option>
                    <option value="cheque">Cheque</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="draft">Draft</option>
                    <option value="neft">NEFT</option>
                    <option value="rtgs">RTGS</option>
                    <option value="imps">IMPS</option>
                    <option value="wallet">Wallet</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Account</label>
                <span style="color: red">*</span>
                <select name="account_no" class="form-control" required id="account_no" v-model="account_name" readonly="">
                    <option value="" disabled hidden>select account</option>
                    @foreach($allFinanceAccount as $acc)
                        <option value="{{$acc->id}}">{{$acc->account_name}} ({{$acc->account_number}})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Transction Id/Reference Id</label>
                <span style="color: red">*</span>
                <input type="text" name="transaction_id" class="form-control" v-model="transaction_id" required value="cash" @blur="onTransactionId($event)">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Enter Receipt No</label>
                <input type="text" name="receipt_no" class="form-control" value="">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Payable Amount</label>
                <span style="color: red">*</span>
                <input type="text" name="payGrandTotalAA" class="form-control onlyNumeric clsPayGrandTotalAA" v-model="sub1" required value="0" :readonly="disabled == 1">
            </div>
        </div>
    </div>
    <div class="col-md-12" align="right" style="margin-top: 10px">
        <span id="new_method" @click="newPaymentMethod()" v-if="new_payment_method==false" class="btn">+ new payment method</span>
        <span id="new_method_2" @click="newPaymentMethod2()" v-if="new_payment_method==true" class="btn">Close new payment</span>
    </div>
</div>
<div v-if="payment_type=='manual' && new_payment_method">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Payment Method</label>
                <span style="color: red">*</span>
                <select name="payment_method_2" class="form-control payment_method_2" v-model="payment_method_2" @change="onChangePaymentMethod2($event)">
                    <option value="cash" selected>Cash</option>
                    <option value="upi">UPI</option>
                    <option value="cash" >Cash</option>
                    <option value="cheque">Cheque</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="draft">Draft</option>
                    <option value="neft">NEFT</option>
                    <option value="rtgs">RTGS</option>
                    <option value="imps">IMPS</option>
                    <option value="wallet">Wallet</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Account</label>
                <span style="color: red">*</span>
                <select name="account_no_2" class="form-control" required id="account_no_2" v-model="account_name_2" readonly="">
                    <option value="" disabled hidden>select account</option>
                    @foreach($allFinanceAccount as $acc)
                        <option value="{{$acc->id}}">{{$acc->account_name}} ({{$acc->account_number}})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Transction Id/Reference Id</label>
                <span style="color: red">*</span>
                <input type="text" name="transaction_id_2" class="form-control" required value="cash">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="text-success form-label" for="">Amount</label>
                <span style="color: red">*</span>
                <input type="text" name="payGrandTotal_2" class="form-control onlyNumeric clsPayGrandTotalAA" v-model="sub2" required value="0">
            </div>
        </div>

    </div>
</div>
{{--<div v-if="payment_type=='virtual'">
    <span style="color: red">Currently Online Payment is not available for multiple invoices. Please pay individually</span>

</div>--}}
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label class="text-success form-label" for="">Paid By</label>
            <span style="color: red">*</span>
            <select name="paid_by" class="form-control">
                <option value="parent" selected>Parent</option>
                <option value="student">Student</option>
                <option value="other">Other</option>
            </select>
        </div>
    </div>
    <div class="col-md-6" v-if="payment_type=='manual'">
        <div class="form-group" style="margin-top: 20px;">
            <input type="checkbox" class="custom-control-input" name="show_date" id="show_date" v-model="show_date">
            <label for="show_date" class="text-success form-label">Show Date</label>
        </div>

        <div class="form-group" v-if="show_date">
            <label class="text-success form-label" for="">Paid Date</label>
            <span style="color: red">*</span>
            <vuejs-datepicker name="payment_date" v-model="current_date"  :typeable="true" format="yyyy-MM-dd" class="form-control" required @selected="dateChange($event)"></vuejs-datepicker>
            <div id="placeholder"></div>
        </div>
        <div class="form-group" v-else>
            <vuejs-datepicker name="payment_date" v-model="current_date" :typeable="true" hidden format="yyyy-MM-dd" class="form-control" required @selected="dateChange($event)"></vuejs-datepicker>
        </div>
    </div>
</div>



<div class="form-group">
    <span style="color: red">*</span>
    <label class="text-success form-label">Payment Type</label>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="pay_type" id="radio2" value="virtual" v-model="payment_type">
        <label class="text-success form-label" for="radio2">Online</label>
    </div>
</div>

{{--<div v-if="payment_type=='virtual'">
    <span style="color: red">Currently Online Payment is not available for multiple invoices. Please pay individually</span>

</div>--}}
<div class="form-group">
    <label class="text-success form-label" for="">Paid By</label>
    <span style="color: red">*</span>
    <select name="paid_by" class="form-control">
        <option value="parent" selected>Parent</option>
        <option value="student">Student</option>
        <option value="other">Other</option>
    </select>
</div>

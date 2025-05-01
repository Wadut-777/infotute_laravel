{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')
@section('title')
    Student Invoices
@endsection
@section('custom-css')

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Admission-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Fees & Finance</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('students.side_profile_menu_new')
                </div>
                <div class="col-xl-9 mt-2">
                    @include('students.student-details1_topbar')

                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box text-dark">
                            <div class="tab-content" id="invoiceDiv">

                                    <div id="newAccountModal1" class="box-header without-border mt-0">
                                        <h4 class="box-title">All Invoice(s)</h4>
                                        <div class="bb-2 d-flex custom-tabs-student p-1 bg-white">
                                        <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                                            <li class="nav-item"> <a href="#navpills-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-book" aria-hidden="true"></i>Paid</a></li>

                                            <li class="nav-item"><a href="#navpills-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i>Unpaid</a> </li>
                                        </ul>
                                        </div>
                                    </div>

                                <div class="card-body" id="updateFeeBlock">
                                    <div class="tab-content">
                                        <div id="navpills-1" class="tab-pane active">
                                            <div class="table-responsive">
                                                <table id="" class="table data-table table-bordered">
                                                    <thead  class="bg-secondary" style="text-align: center">
                                                    <tr>
                                                        <th>sl</th>
                                                        <th>Invoice ID</th>
                                                        <th>Fees Name</th>
                                                        <th>Amount( ₹ )</th>
                                                        <th>Paid Amount( ₹ )</th>
                                                        <th>Invoice Date</th>
                                                        <th>Due Date</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @foreach($allInvoices as $index=>$singleInvoice)
                                                        @php $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) @endphp
                                                        @php $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id)) @endphp
                                                        @if($tot==$paid)
                                                        <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                            <td>{{++$index}}</td>
                                                            <td>{{$singleInvoice->invoice_id}}</td>
                                                            <td>
                                                                {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                            </td>
                                                            <td>
                                                                {{ $tot }}
                                                            </td>
                                                            <td>
                                                                {{ $paid }}
                                                            </td>
                                                            <td>{{$singleInvoice->invoice_date}}</td>
                                                            <td>{{$singleInvoice->due_date}}</td>
                                                            <td>
                                                                @if($tot==$paid)
                                                                    <span>Paid</span>
                                                                @else(($tot>$paid)&&($paid<>0))
                                                                    <span>Patrially Paid</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <i class="fa fa-info-circle" style="color: blue;" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal" ></i>
                                                                @if($tot<>$paid)
                                                                    |
                                                                    <i class="fa fa-check-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div id="navpills-2" class="tab-pane">
                                            <table id="" class="table data-table table-bordered">
                                                <thead  class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th>sl</th>
                                                    <th>Invoice ID</th>
                                                    <th>Fees Name</th>
                                                    <th>Amount( ₹ )</th>
                                                    <th>Paid Amount( ₹ )</th>
                                                    <th>Invoice Date</th>
                                                    <th>Due Date</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                @foreach($allInvoices as $index=>$singleInvoice)
                                                    @php $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) @endphp
                                                    @php $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id)) @endphp
                                                    @if($tot!==$paid)
                                                    <tr id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                                        <td>{{++$index}}</td>
                                                        <td>{{$singleInvoice->invoice_id}}</td>
                                                        <td>
                                                            {{ \App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                                        </td>
                                                        <td>
                                                            {{ $tot }}
                                                        </td>
                                                        <td>
                                                            {{ $paid }}
                                                        </td>
                                                        <td>{{$singleInvoice->invoice_date}}</td>
                                                        <td>{{$singleInvoice->due_date}}</td>
                                                        <td>
                                                            <span>Unpaid</span>
                                                        </td>
                                                        <td>
                                                            <i class="fa fa-info-circle" style="color: blue;" data-bs-toggle="modal" @click="retrieveInvoiceDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#viewInvoiceModal" ></i>
                                                            @if($tot<>$paid)
                                                                |
                                                                <i class="fa fa-check-circle" style="color: green;" data-bs-toggle="modal" @click="retrieveInvoicePaymentDetail('{{Hashids::encode($singleInvoice->id)}}')" data-bs-target="#invoicePaymentModal"></i>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endif
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                        {{--invoice payment modal--}}
                                        <div class="modal fade" id="invoicePaymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content" style="border-radius: 1%;">
                                                    <form action="{{route("invoice-payment")}}" method="post">
                                                        @csrf
                                                        <div class="modal-header bg-primary-light">
                                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel">Payment</h5>
                                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="">Due Amount</label>
                                                                <span class="form-control">Rs. @{{ due_amount }}</span>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="">Payment Amount</label>
                                                                <input type="text" v-if="financeFees.partial_payment==1" name="paid_amount" class="form-control" v-model="pay_amount" required @keypress="isNumber($event)">
                                                                <input type="text" v-if="financeFees.partial_payment==0" name="paid_amount" class="form-control" readonly v-model="pay_amount" required @keypress="isNumber($event)">
                                                                <small v-if="financeFees.partial_payment==0" style="color: red">Partial Payment Unavailable</small>

                                                                {{--@if($financeFees->partial_payment==1)
                                                                    <input type="text" v-if="financeFees.partial_payment==1" name="paid_amount" class="form-control" v-model="due_amount" required @keypress="isNumber($event)">
                                                                @else
                                                                    <input type="text" v-else name="paid_amount" class="form-control" readonly v-model="pay_amount" required @keypress="isNumber($event)">
                                                                    <small style="color: red">Partial Payment Unavailable</small>
                                                                @endif--}}
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="">Payment Type</label>
                                                                <input type="radio" name="pay_type" id="pay_manual" value="manual" v-model="payment_type"><label for="pay_manual">Manual</label>
                                                                <input type="radio" name="pay_type" id="pay_virtual" value="virtual" v-model="payment_type"><label for="pay_virtual">Virtual</label>
                                                            </div>
                                                            <div v-if="payment_type=='manual'">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="">Payment Method</label>
                                                                    <select name="payment_method" id="" class="form-control">
                                                                        <option value="cash" selected>Cash</option>
                                                                        <option value="cheque">Cheque</option>
                                                                        <option value="credit_card">Credit Card</option>
                                                                        <option value="debit_card">Debit Card</option>
                                                                    </select>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="">Transction Id/Reference Id</label>
                                                                    <input type="text" name="transaction_id" class="form-control" required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="">Paid Date</label>
                                                                    <vuejs-datepicker name="payment_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
                                                                </div>
                                                            </div>
                                                            <div v-if="payment_type=='virtual'">
                                                                <span style="color: red">Currently No Virtual Payment Available</span>

                                                            </div>


                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="">Paid By</label>
                                                                <select name="paid_by" id="" class="form-control">
                                                                    <option value="student" selected>Student</option>
                                                                    <option value="parents">Parents</option>
                                                                    <option value="other">Other</option>
                                                                </select>
                                                            </div>

                                                        </div>
                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary" v-if="payment_type=='manual'">Pay</button>
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <input type="hidden" name="invoice_id" v-model="invoiceId">
                                                        </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        {{--single invoice detail modal--}}
                                        <div id="viewModal">
                                            <div class="modal fade" id="viewInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-xl" role="document">
                                                    <div class="modal-content" style="border-radius: 1%;">
                                                        <div class="modal-header bg-primary-light">
                                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">View Invoice</h5>
                                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-8">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="fees_name" class="text-success form-label">Fees Name:</label>
                                                                                <label for="" class="form-control">@{{  financeFees.fees_name }}</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="invoice_date" class="text-success form-label">Invoice Date:</label>
                                                                                <label for="" class="form-control">@{{ invoiceDetail.invoice_date }}</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="fees_type" class="text-success form-label">Fees Type:</label>
                                                                                <label for="" class="form-control">@{{ fees_type.fees_type}}</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="due_date" class="text-success form-label">Due Date:</label>
                                                                                <label for="" class="form-control">@{{ invoiceDetail.due_date }}</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <label for="fees_description" class="text-success form-label">Description:</label>
                                                                                <label for="" class="form-control">@{{ financeFees.description}}</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="table-responsive" style="margin-top: 10%">
                                                                        <table class="table" style="width:100%">
                                                                            <thead class="thead-dark">
                                                                            <tr>
                                                                                <td>sl</td>
                                                                                <td>Line Item</td>
                                                                                <td>Rate</td>
                                                                                <td>Qty</td>
                                                                                <td>Item Total</td>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                            <tr v-for="(sinItem,index) in invoiceItem">
                                                                                <td>
                                                                                    @{{ ++index }}
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <label for="" class="form-control">@{{ sinItem['item_name'] }}</label>
                                                                                    </div>
                                                                                    <div>
                                                                                        <label for="" class="form-control">@{{ sinItem['item_description'] }}</label>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <label for="" class="form-control">@{{ sinItem['rate'] }}</label>
                                                                                </td>
                                                                                <td>
                                                                                    <label for="" class="form-control">@{{ sinItem['qty'] }}</label>
                                                                                <td>
                                                                    <span>
                                                                        @{{ sinItem['rate'] * sinItem['qty'] }}
                                                                    </span>
                                                                                </td>
                                                                            </tr>


                                                                            </tbody>
                                                                        </table>

                                                                        <hr>
                                                                        <div align="right">
                                                                            Sub Total :
                                                                            <span>
                                                                @{{ computedAllItemTotal }}
                                                            </span>
                                                                        </div>
                                                                        <div align="right">

                                                                            <div v-if="enDis==1">
                                                                                <div>
                                                                                    After Discount : @{{ computedDiscountAllItemTotal }}
                                                                                </div>
                                                                                <div>
                                                                                    Discount Amount : @{{ computedDiscountAmount }}
                                                                                </div>
                                                                                <div>
                                                                                    <div class="col-md-3">
                                                                                        <label for="">@{{ disLabel }} : </label>
                                                                                        <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                        <label for="">@{{ disQty }}</label>
                                                                                        <label for="" v-if="disType=='percentage'"> %</label>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div align="right">
                                                                            <div>
                                                                                <div class="col-md-6">
                                                                                    {{--<span>Enable Tax </span>
                                                                                    <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1" @click="enTax=1">
                                                                                    <label for="taxYes">Yes</label>
                                                                                    <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0" checked @click="enTax=0">
                                                                                    <label for="taxNo">No</label>--}}


                                                                                    {{--<div v-if="enTax==0">
                                                                                        <input type="radio" name="enableTax" id="taxYes" value="1" @click="enTax=1">
                                                                                        <label for="taxYes">Yes</label>
                                                                                        <input type="radio" name="enableTax" id="taxNo" value="0" checked @click="enTax=0">
                                                                                        <label for="taxNo">No</label>
                                                                                    </div>
                                                                                    <div v-else>
                                                                                        <input type="radio" name="enableTax" id="taxYes" value="1" checked @click="enTax=1">
                                                                                        <label for="taxYes">Yes</label>
                                                                                        <input type="radio" name="enableTax" id="taxNo" value="0" @click="enTax=0">
                                                                                        <label for="taxNo">No</label>
                                                                                    </div>--}}
                                                                                </div>
                                                                            </div>
                                                                            <div v-if="enTax==1">
                                                                                Tax : @{{ computedTaxAmount }}
                                                                            </div>
                                                                        </div>
                                                                        <div align="right">
                                                                            Grand Total : @{{ computedGrandTotal }}
                                                                        </div>

                                                                    </div>

                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div style="margin-top: 60%" v-if="enTax==1">
                                                                        Taxes
                                                                        <div class="table-responsive">
                                                                            <table class="table" width="100%">
                                                                                <thead class="thead-dark">
                                                                                <tr>
                                                                                    <td>sl</td>
                                                                                    <td>Tax Name</td>
                                                                                    <td>Rate (%)</td>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                <tr v-for="(singleTax,index) in invoiceTax">
                                                                                    <td>@{{ index+1 }}</td>
                                                                                    <td>
                                                                                        <label for="">@{{ singleTax['tax_name'] }}</label>
                                                                                    </td>
                                                                                    <td>
                                                                                        <label for="">@{{ singleTax['tax_rate'] }}</label>
                                                                                    </td>

                                                                                </tr>
                                                                                </tbody>
                                                                            </table>

                                                                            <hr>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- End Footer-->
        </div>

    </div>
@endsection
@section('custom-script')
    <script>
        $(function() {
            $('#home_student').removeClass("active show");
            $('#invoice').addClass("active show");
            let app = new Vue({
                el  :   '#invoiceDiv',
                components: {
                    vuejsDatepicker
                },
                data(){
                    return{
                        itemTotal    :  0,
                        subTotal     :  0,
                        disLabel:'',
                        disQty       :  0,
                        disType      :  'amount',

                        allTax       :  [],
                        payerType    :  1,
                        searchValue  :  '',

                        allPayers   :   [],
                        linkFin     :   0,
                        enDis       :   0,
                        enTax       :   0,

                        invoiceDetail   :   [],
                        invoiceItem     :   [],
                        invoiceTax      :   [],
                        invoiceId       :   '',

                        allInvoices       :   [],

                        payment_type  :   'manual',
                        due_amount    :   0,
                        pay_amount    :   0,

                        financeFees   :   '',
                        fees_type     :   '',

                    }
                },

                methods:{
                    retrieveInvoicePaymentDetail(invId){
                        this.invoiceId  =   invId;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-invoice-payment-detail')}}',
                            params   : {
                                invoiceId  :  invId,
                            },
                        })
                            .then(function (response) {
                                app.due_amount   =   response.data.due_amount;
                                app.pay_amount   =   response.data.due_amount;

                                app.financeFees     =   response.data.financeFees;
                                app.fees_type       =   response.data.fees_type;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });

                    },

                    invoiceGrandTotal(iId){
                        console.log(iId);
                    },

                    studentName(sId){
                        console.log(sId);
                        axios({
                            method   : 'get',
                            {{--url      : '{{route('get-student-name')}}',--}}
                            params   : {
                                'student_id'   :   sId,
                            },
                        })
                            .then(function (response) {
                                app.allInvoices   =   response.data.allInvoices;
                                console.log(response.data.allInvoices);
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    retrieveInvoiceDetail(invId){
                        this.invoiceId  =   invId;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-invoice-detail')}}',
                            params   : {
                                invoiceId  :  invId,
                            },
                        })
                            .then(function (response) {
                                app.invoiceDetail   =   response.data.invoiceDetail;
                                app.invoiceItem     =   response.data.invoiceItem;


                                app.financeFees     =   response.data.financeFees;
                                app.fees_type       =   response.data.fees_type;

                                if(response.data.invoiceTax.length>0){
                                    app.invoiceTax   =   response.data.invoiceTax;
                                    app.enTax  = 1;
                                }
                                else {
                                    app.enTax  = 0;
                                    app.invoiceTax  =[];
                                }
                                if (response.data.invoiceDetail.discount_qty!==null){
                                    app.enDis     =   1;
                                    app.disLabel  =   response.data.invoiceDetail.discount_label;
                                    app.disQty    =   response.data.invoiceDetail.discount_qty;
                                    app.disType   =   response.data.invoiceDetail.discount_type;
                                }
                                else {
                                    app.enDis   =   0;
                                    app.disLabel  =   '';
                                    app.disQty    =   '';
                                    app.disType   =   '';
                                }
                                console.log(app.invoiceDetail);
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    submitFees(){
                        if(confirm('Are you sure you want to submit?')){

                        }
                        else {
                            e.preventDefault();
                        }
                    },

                    isNumber(evt) {
                        evt = (evt) ? evt : window.event;
                        var charCode = (evt.which) ? evt.which : evt.keyCode;
                        if ((charCode > 31 && (charCode < 48 || charCode > 57)) && charCode !== 46) {
                            evt.preventDefault();
                        } else {
                            return true;
                        }
                    },

                    keymonitor(e){
                        console.log(this.searchValue);
                        console.log(this.searchValue);
                    },

                    newTax(){
                        console.log(this.allTax);
                        let newItem = {
                            'tax_name'  :  "",
                            'tax_rate'  :  0,
                        };
                        this.invoiceTax.push(newItem);
                    },

                    deleteTax(index){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(index);
                            let myCheck = this.invoiceTax.splice(index,1);
                            console.log(myCheck);
                            console.log(this.invoiceTax);
                        }
                    },

                    newLineItem(){
                        console.log(this.allLineItem);
                        let newItem = {
                            'item_name'     :  "",
                            'item_description'      :  "",
                            'rate'     :  0,
                            'qty'      :  0,
                        };
                        this.invoiceItem.push(newItem);
                    },

                    deleteLineItem(index){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(index);
                            this.invoiceItem.splice(index,1);
                            console.log(this.invoiceItem);
                        }
                    },

                },
                computed:{

                    computedGrandTotal(){
                        return this.computedDiscountAllItemTotal + this.computedTaxAmount;
                    },

                    computedTaxAmount(){
                        if (this.enTax==1){
                            let subTot    =  this.computedDiscountAllItemTotal;
                            let totTaxPer =  0;
                            let taxAmount =  0;
                            this.invoiceTax.forEach((singleTax, index) => {
                                totTaxPer += parseInt(singleTax['tax_rate']);
                            });
                            taxAmount = (totTaxPer/100)*subTot;
                            return taxAmount;
                        }
                        else {
                            return 0;
                        }

                    },

                    computedDiscountAmount(){
                        if (this.enDis==1){
                            let subTotal  = 0;
                            this.invoiceItem.forEach((sinItem, index) => {
                                subTotal += sinItem['rate'] * sinItem['qty'];
                            });
                            if(this.disType=="amount"){
                                return "- "+this.disQty;
                            }
                            else if (this.disType=="percentage"){
                                if(this.disQty>100){
                                    alert('Percentage cant be greater then 100%');
                                    //this.disType = 'amount';
                                }
                                else {
                                    return "- "+subTotal*(this.disQty/100);
                                }
                            }
                        }
                        else {
                            return 0;
                        }
                    },

                    computedDiscountAllItemTotal(){
                        let subTotal  = 0;
                        this.invoiceItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
                        if (this.enDis==1){
                            if(this.disType=="amount"){
                                subTotal = subTotal-this.disQty;
                            }
                            else if (this.disType=="percentage"){
                                if(this.disQty>100){
                                    //alert('Percentage cant be greater then 100%');
                                    //this.disType = 'amount';
                                }
                                else {
                                    subTotal -= subTotal * (this.disQty / 100);
                                }
                            }
                        }
                        else {
                            //return subTotal;
                        }
                        return subTotal;
                    },

                    computedAllItemTotal(){
                        let subTotal  = 0;
                        this.invoiceItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
                        return subTotal;
                    },

                },
                mounted:function(){
                },
                created(){

                }
            });

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }

        });
    </script>

@endsection


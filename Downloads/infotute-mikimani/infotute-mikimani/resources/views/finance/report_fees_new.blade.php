@extends('layouts_new.master')
@section('title')
    Report
@endsection
@section('custom-css')
    <style>
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid" >
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Fees Report</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("get-fees")}}">Finance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Report</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="newAccountModal1">
                    <div class="row">
                        <div>
                            <span style="color: black;font-size: 20px;">Fees Report : {{$fees_name}}</span>
                        </div>

                        <div align="right">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-xl-6">
                            <div class=" box-body">
                                <div class="media align-items-center p-0 Eth_box justify-content-between ">
                                    <div class=" d-flex m-0">
                                        <a href="#"><i class="cc ETH-alt" title="XRP"></i></a>
                                        <div>
                                            <h3 class="mt-15 fw-500">Total Invoice(s) Amount</h3>
                                            <p class="main_font_1 mb-0 fw-500" style="font-size: 40px">Rs. {{$grandInvoiceAmount}}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                                            <div class="box-body py-25 bg-info-light px-5">
                                                <p class="fw-600 text-info">Total Invoice(s)</p>
                                                <h1 class="countnm fs-50 m-0">{{$totInvoices}}</h1>
                                            </div>

                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-12 col-xl-6">
                            <div class="box box-body">
                                <div class="row g-0 py-2">
                                    <div class="col-12 col-lg-4 col-md-4">
                                        <div class="box-body be-1 border-light">
                                            <div class="media align-items-center p-0 justify-content-between">
                                                <div class="d-flex m-0">
                                                    <a href="#"><i class="cc MONA" title="XRP"></i></a>
                                                    <p class="mt-20 text-fade"></p>
                                                </div>
                                            </div>
                                            <div class=" mt-10">
                                                <p class="fw-700 mb-0 fs-16 mt-30">Invoice(s) Full Paid</p>
                                                <p class="fs-14 text-fade fw-500">{{$fullPaid}}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-4 col-md-4 hidden-down">
                                        <div class="box-body be-1 border-light">
                                            <div class="media align-items-center p-0 justify-content-between">
                                                <div class="d-flex m-0">
                                                    <a href="#"><i class="cc SCOT" title="XRP"></i></a>
                                                    <p class="mt-20 text-fade"></p>
                                                </div>
                                            </div>
                                            <div class=" mt-10">
                                                <p class="fw-700 mb-0 fs-16 mt-30">Invoice(s) Partial Paid</p>
                                                <p class="fs-14 text-fade fw-500">{{$partialPaid}}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-4 col-md-4 d-lg-block">
                                        <div class="box-body btop-1">
                                            <div class="media align-items-center p-0 justify-content-between">
                                                <div class="d-flex m-0">
                                                    <a href="#"><i class="cc QTUM" title="XRP"></i></a>
                                                    <p class="mt-20 text-fade"></p>
                                                </div>
                                            </div>
                                            <div class=" mt-10">
                                                <p class="fw-700 mb-0 fs-16 mt-30">Invoice(s) Not Paid</p>
                                                <p class="fs-14 text-fade fw-500">{{$notPaid}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-12">
                            <div class="">
                                <div class="row g-0">

                                    <div class="col-12 col-lg-6 col-md-6 d-lg-block">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div class="flexbox align-items-center">
                                                    <div>
                                                        <p class="no-margin fw-700 fs-16">Total Invoice(s) Amount Received</p>
                                                    </div>
                                                    <div class="card-controls text-end">
                                                        <li class="dropdown">
                                                            <a data-bs-toggle="dropdown" href="#"><i class="fa fa-info-circle fs-20 text-fade"></i></a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <p class="p-10 mb-0"></p>
                                                            </div>
                                                        </li>
                                                    </div>
                                                </div>
                                                <div class=" mt-20">
                                                    <h2 class="fw-500 mb-0"><span class="text-fade"></span> Rs. {{$grandInvoiceAmountReceived}}</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 col-md-6 d-lg-block">
                                        <div class="box pull-up">
                                            <div class="box-body">
                                                <div class="flexbox align-items-center ">
                                                    <div>
                                                        <p class="no-margin fw-700 fs-16">Total Invoice(s) Amount Pending</p>
                                                    </div>
                                                    <div class="card-controls text-end">
                                                        <li class="dropdown">
                                                            <a data-bs-toggle="dropdown" href="#"><i class="fa fa-info-circle fs-20 text-fade"></i></a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <p class="p-10 mb-0">Crypto Information</p>
                                                            </div>
                                                        </li>
                                                    </div>
                                                </div>
                                                <div class=" mt-20">
                                                    <h2 class="fw-500 mb-0">Rs. {{$grandInvoiceAmount-$grandInvoiceAmountReceived}}<span class="fs-30 fw-300 text-fade"></span></h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <div class="card bg-gradient-danger d-flex flex-row justify-content-between">
                                <div class="card-body" style="color: white">
                                    <h5 class="card-title">Delete Unpaid Invoices</h5>
                                    <p class="card-text">
                                        {{--@if($grandInvoiceAmountReceived==0)

                                        @else--}}
                                            <span style="color: red">Paid Invoice(s) will not be deleted</span>
                                            <form action="{{route('delete-all-invoices')}}" method="post">
                                                @csrf
                                                @method('delete')
                                                <input type="hidden" name="fid" value="{{$fId}}">
                                                <input type="submit" value="Delete" onclick="return confirm('Do you Delete All Invoices?');">
                                            </form>
{{--                                        @endif--}}

                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="card bg-gradient-success d-flex flex-row justify-content-between">
                                <div class="card-body" style="color: white">
                                    <h5 class="card-title">Re-Generate All Invoices</h5>
                                    <div class="card-text">
                                    <form action="{{route('regenerate-all-invoices')}}" method="post">
                                        @csrf
                                        <input type="hidden" name="fid" value="{{$fId}}">
                                        <input type="submit" value="Re-Generate" >
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>



                    {{--<div>Total Invoice(s) : {{$totInvoices}}</div>
                    <div>Invoice(s) Full Paid : {{$fullPaid}}</div>
                    <div>Invoice(s) Partial Paid : {{$partialPaid}}</div>
                    <div>Invoice(s) Not Paid : {{$notPaid}}</div>

                    <div>Total Invoice(s) Amount : Rs. {{$grandInvoiceAmount}}</div>
                    <div>Total Invoice(s) Amount Received : Rs. {{$grandInvoiceAmountReceived}}</div>
                    <div>Total Invoice(s) Amount Pending : Rs. {{$grandInvoiceAmount-$grandInvoiceAmountReceived}}</div>--}}



                </div>

            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>

        $(function () {

            /*let app = new Vue({
                el  :   '#newAccountModal',
                components: {
                    vuejsDatepicker
                },
                data:{
                    allLineItem  :  [{
                        'name'     :  "",
                        'des'      :  "",
                        'rate'     :  0,
                        'qty'      :  0,
                    }],
                    itemTotal    :  0,
                    subTotal     :  0,
                    disQty       :  0,
                    disType      :  'amount',

                    allTax       :  [],
                    payerType    :  1,
                    searchValue  :  '',

                    allPayers   :   [],
                    linkFin     :   0,
                    enDis       :   0,
                    enTax       :   0,
                },

                methods:{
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

                    myAllPayers(payerType){
                        console.log(payerType);
                        axios({
                            method   : 'get',
                            url      : '{{route('get-payers')}}',
                            params   : {
                                payerTypeId    :   payerType,
                            },
                        })
                            .then(function (response) {
                                app.allPayers  =   response.data.allPayers;

                            })
                            .catch(function (error) {
                                console.log(error);
                            });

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
                        this.allTax.push(newItem);
                    },
                    deleteTax(index){
                        console.log(index);
                        let myCheck = this.allTax.splice(index,1);
                        console.log(myCheck);
                        console.log(this.allTax);
                    },

                    /!*allItemTotal(){
                        this.subTotal  = 0;
                        this.allLineItem.forEach((sinItem, index) => {
                            this.subTotal += sinItem['rate'] * sinItem['qty'];
                        });
                        return this.subTotal;
                    },*!/
                    /!*singleItemTotal(index){
                        this.itemTotal  = 0;
                        this.allLineItem.forEach((sinItem, ind) => {
                            if (index===ind){
                                this.itemTotal += sinItem['rate'] * sinItem['qty'];
                            }
                        });
                        return this.itemTotal;
                    },*!/

                    newLineItem(){
                        console.log(this.allLineItem);
                        let newItem = {
                            'name'     :  "",
                            'des'      :  "",
                            'rate'     :  0,
                            'qty'      :  0,
                        };
                        this.allLineItem.push(newItem);
                    },
                    deleteLineItem(index){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(index);
                            this.allLineItem.splice(index,1);
                            console.log(this.allLineItem);
                        }
                    },
                    onlyNumeric(){
                        //if the letter is not digit then display error and don't type anything
                        /!*if ((this.disQty != 8) && (this.disQty !=	46) && (this.disQty != 0) && (this.disQty < 48 || this.disQty > 57)) {
                            //display error message
                            // $("#errmsg").html("Digits Only").show().fadeOut("slow");
                            return false;
                        }*!/
                    }
                },
                computed:{

                    computedGrandTotal(){
                        return this.computedDiscountAllItemTotal + this.computedTaxAmount;
                    },

                    computedTaxAmount(){
                        let subTot    =  this.computedDiscountAllItemTotal;
                        let totTaxPer =  0;
                        let taxAmount =  0;
                        this.allTax.forEach((singleTax, index) => {
                            totTaxPer += parseInt(singleTax['tax_rate']);
                        });
                        taxAmount = (totTaxPer/100)*subTot;
                        return taxAmount;

                    },

                    computedDiscountAmount(){
                        let subTotal  = 0;
                        this.allLineItem.forEach((sinItem, index) => {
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
                    },

                    computedDiscountAllItemTotal(){
                        let subTotal  = 0;
                        this.allLineItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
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
                        return subTotal;
                    },

                    computedAllItemTotal(){
                        let subTotal  = 0;
                        this.allLineItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
                        return subTotal;
                    },

                    /!*computedItemTotal(){
                        return function (index) {
                            //return index;
                            this.itemTotal = 0;
                            this.allLineItem.forEach((sinItem, ind) => {
                                if (index===ind){
                                    this.itemTotal += sinItem['rate'] * sinItem['qty'];
                                }
                            });
                            return this.itemTotal;

                        };
                    },*!/
                },
                mounted:function(){
                    axios({
                        method   : 'get',
                        url      : '{{route('get-payers')}}',
                        params   : {
                            payerTypeId    :   1,
                        },
                    })
                        .then(function (response) {
                            app.allPayers  =   response.data.allPayers;

                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                },
                created(){

                }
            });*/

        });
    </script>
@endsection

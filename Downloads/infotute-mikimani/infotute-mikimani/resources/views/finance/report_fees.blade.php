@extends('layouts.UI.master')
@section('title')
    Report
@endsection
@section('custom-css')
    <style>
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid" style="margin-top: 59px">
            <div class="page-header">
                <h4 class="page-title">Fees Report</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Report</li>
                </ol>
            </div>

            <div class="card">
                <div class="card-header" id="newAccountModal1">
                    <div class="row">
                        <div>
                            <span style="color: black;font-size: 20px;">Fees Report</span>
                        </div>

                        <div align="right">
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Total Invoice(s)</h5>
                                    <p class="card-text">{{$totInvoices}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Invoice(s) Full Paid</h5>
                                    <p class="card-text">{{$fullPaid}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Invoice(s) Partial Paid</h5>
                                    <p class="card-text">{{$partialPaid}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Invoice(s) Not Paid</h5>
                                    <p class="card-text">{{$notPaid}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Total Invoice(s) Amount</h5>
                                    <p class="card-text">Rs. {{$grandInvoiceAmount}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Total Invoice(s) Amount Received</h5>
                                    <p class="card-text">Rs. {{$grandInvoiceAmountReceived}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Total Invoice(s) Amount Pending</h5>
                                    <p class="card-text">Rs. {{$grandInvoiceAmount-$grandInvoiceAmountReceived}}</p>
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

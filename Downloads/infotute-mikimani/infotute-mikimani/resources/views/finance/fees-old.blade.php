@extends('layouts.master1')
@section('custom-style')
    <style>
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')

        <div class="card">
            <div class="card-header" id="newAccountModal1">
                <div class="row">
                    <div class="col-md-6">
                        <span style="color: black;font-size: 20px;">All Fees</span>
                    </div>

                    <div class="col-md-6" align="right">
                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <button class="btn btn-primary " data-toggle="modal" data-target="#newAccountModal">Add Fees<i class="fas fa-plus mg-l-10"></i></button>
                            @endif
                        @endcan
                    </div>

                @can('finance-write')
                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <!-- save Modal -->
                            <div class="modal fade" id="newAccountModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                                <div class="modal-dialog modal-lg" style="max-width: 90% !important;" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">New Fees</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form method="post" action="{{route('save-fees')}}">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="fees_name" class="col-form-label">Fees Name:</label>
                                                                    <input type="text" class="form-control" name="fees_name" id="fees_name" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="invoice_date" class="col-form-label">Invoice Date:</label>
                                                                    <vuejs-datepicker name="invoice_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
                                                                    {{--<input type="date" class="form-control" name="invoice_date" id="invoice_date" required>--}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="fees_type" class="col-form-label">Fees Type:</label>
                                                                    <select name="fees_type" id="fees_type" class="form-control">
                                                                        <option value="" selected hidden>Select</option>
                                                                        @foreach($allFeesType as $singleFeesType)
                                                                            <option value="{{$singleFeesType->id}}">{{$singleFeesType->fees_type}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="due_date" class="col-form-label">Due Date:</label>
                                                                    <vuejs-datepicker name="due_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
                                                                    {{--<input type="date" class="form-control" name="due_date" id="due_date" required>--}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="fees_description" class="col-form-label">Description:</label>
                                                                    <textarea name="fees_description" id="fees_description" cols="30" rows="10" class="form-control" required></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive" style="margin-top: 10%">
                                                            <table class="table" width="100%">
                                                                <thead class="thead-dark">
                                                                <tr>
                                                                    <td>sl</td>
                                                                    <td>Line Item</td>
                                                                    <td>Rate</td>
                                                                    <td>Qty</td>
                                                                    <td>Item Total</td>
                                                                    <td>Action(s)</td>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr v-for="(sinItem,index) in allLineItem">
                                                                        <td>@{{ index+1 }}</td>
                                                                    <td>
                                                                        <div>
                                                                            <input type="text" name="itemName[]" v-model="sinItem['name']" placeholder="Item Name" required>
                                                                        </div>
                                                                        <div>
                                                                            <input type="text" name="itemDescription[]" v-model="sinItem['des']" placeholder="Item Description">
                                                                        </div>
                                                                    </td>
                                                                    <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="sinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 20%;" required></td>
                                                                    <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="sinItem['qty']" style="width: 20%;" required></td>
                                                                    <td>
                                                                    <span>
                                                                        {{--@{{ singleItemTotal(index) }}--}}
                                                                        @{{ sinItem['rate'] * sinItem['qty'] }}

                                                                        {{--@{{ itemTotal }}--}}
                                                                        {{--@{{ computedItemTotal(index) }}--}}
                                                                    </span>
                                                                    </td>
                                                                    <td>
                                                                        <i class="fa fa-trash" style="color: red;"  v-if="index!=0" @click="deleteLineItem( index )"></i>
                                                                    </td>
                                                                </tr>


                                                                </tbody>
                                                            </table>
                                                            <div align="right">
                                                                <span class="btn btn-primary" @click="newLineItem()">New Line Item</span>
                                                            </div>
                                                            <hr>
                                                            <div align="right">
                                                                Sub Total :
                                                                <span>
                                                    {{--@{{ allItemTotal() }}--}}
                                                            @{{ computedAllItemTotal }}
                                            </span>
                                                            </div>
                                                            <div align="right">
                                                                <div>
                                                                    <div class="col-md-6">
                                                                        <span>Enable Discount </span>
                                                                        <input type="radio" name="enableDiscount" id="disYes" value="1" @click="enDis=1">
                                                                        <label for="disYes">Yes</label>
                                                                        <input type="radio" name="enableDiscount" id="disNo" value="0" checked @click="enDis=0">
                                                                        {{--<input type="radio" name="enableDiscount" id="disNo" value="0" checked @click="enDis=0, disQty=0">--}}
                                                                        <label for="disNo">No</label>
                                                                    </div>
                                                                </div>
                                                                <div v-if="enDis==1">
                                                                    <div>
                                                                        After Discount : @{{ computedDiscountAllItemTotal }}
                                                                    </div>
                                                                    <div>
                                                                        Discount Amount : @{{ computedDiscountAmount }}
                                                                    </div>
                                                                    <div>
                                                                        <div>
                                                                            <input type="text" style="width: 20%;" value="Discount Name" name="discount_name">
                                                                        </div>
                                                                        <div>
                                                                            <input type="text" style="width: 5%;" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty">
                                                                            <input type="radio" name="discountType" v-model="disType" value="amount"> Rs
                                                                            <input type="radio" name="discountType" v-model="disType" value="percentage"> %
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div align="right">
                                                                <div>
                                                                    <div class="col-md-6">
                                                                        <span>Enable Tax </span>
                                                                        <input type="radio" name="enableTax" id="taxYes" value="1" @click="enTax=1">
                                                                        <label for="taxYes">Yes</label>
                                                                        <input type="radio" name="enableTax" id="taxNo" value="0" checked @click="enTax=0">
                                                                        <label for="taxNo">No</label>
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
                                                        <div>
                                                            <span style="font-weight: bold">Settings</span>
                                                        </div>
                                                        <hr>
                                                        <div>
                                                            <span style="font-weight: bold">Payers</span>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <input class="" type="radio" name="fees_payer" value="section" checked id="class_section" @click="payerType=1, myAllPayers(1)">
                                                                    <label class="" for="class_section">Class-Section</label>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <input class="" type="radio" name="fees_payer" value="subject" id="subject" @click="payerType=2, myAllPayers(2)">
                                                                    <label class="" for="subject">Subject</label>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <input class="" type="radio" name="fees_payer" value="student" id="student" @click="payerType=3, myAllPayers(3)">
                                                                    <label class="" for="student">Student</label>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <span v-if="payerType===1">Section (Class)</span>
                                                                    <span v-if="payerType===2">Subject</span>
                                                                    <span v-if="payerType===3">Student</span>

                                                                </div>
                                                                <div class="col-md-12">
                                                                    <select name="payers[]" class="form-control payersClassDemo" multiple="multiple" id="" required style="width: 100%">
                                                                        <option v-bind:value="singlePayer.section_id" v-for="singlePayer in allPayers" v-if="payerType===1">
                                                                            @{{ singlePayer.section_name }}( @{{ singlePayer.class_name }} )
                                                                        </option>
                                                                        <option v-bind:value="singlePayer.id" v-for="singlePayer in allPayers" v-if="payerType===2">
                                                                            @{{ singlePayer.name }}
                                                                        </option>
                                                                        <option v-bind:value="singlePayer.sId" v-for="singlePayer in allPayers" v-if="payerType===3">
                                                                            @{{ singlePayer.sFN }} @{{ singlePayer.sLN }}
                                                                        </option>
                                                                    </select>

                                                                    {{--<div id="myDropdown" class="dropdown-content">
                                                                        <input type="text" placeholder="Search.." id="myInput" v-model="searchValue" v-on:keyup="keymonitor">
                                                                        <a href="#about">About</a>
                                                                        <a href="#base">Base</a>
                                                                        <a href="#blog">Blog</a>
                                                                        <a href="#contact">Contact</a>
                                                                        <a href="#custom">Custom</a>
                                                                        <a href="#support">Support</a>
                                                                        <a href="#tools">Tools</a>
                                                                    </div>--}}

                                                                </div>
                                                            </div>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <span>Partial Payments </span>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <input type="radio" name="partial_payment" id="parYes" value="1">
                                                                    <label for="parYes">Yes</label>
                                                                    <input type="radio" name="partial_payment" id="parNo" value="0" checked>
                                                                    <label for="parNo">No</label>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <span>Link With Finance Module </span>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <input type="radio" name="linkFinance" id="financeYes" value="1" @click="linkFin=1">
                                                                    <label for="financeYes">Yes</label>
                                                                    <input type="radio" name="linkFinance" id="financeNo" value="0" checked @click="linkFin=0">
                                                                    <label for="financeNo">No</label>
                                                                </div>
                                                            </div>
                                                            <div class="row" v-if="linkFin==1">
                                                                <div class="col-md-12">
                                                                    <select name="account_id" id="" class="form-control" required>
                                                                        <option value="" selected disabled hidden>Select Account</option>
                                                                        @foreach($allFinanceAccount as $singleAccount)
                                                                            <option value="{{$singleAccount->id}}">{{$singleAccount->account_name}}( {{$singleAccount->account_number}} )</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div style="margin-top: 10%" v-if="enTax==1">
                                                            Add Taxes
                                                            <div class="table-responsive">
                                                                <table class="table" width="100%">
                                                                    <thead class="thead-dark">
                                                                    <tr>
                                                                        <td>sl</td>
                                                                        <td>Tax Name</td>
                                                                        <td>Rate (%)</td>
                                                                        <td>Action(s)</td>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr v-for="(singleTax,index) in allTax">
                                                                        <td>@{{ index+1 }}</td>
                                                                        <td>
                                                                            <input type="text" name="taxName[]" v-model="singleTax['tax_name']" style="width: 70%;" required>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text"  name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 20%;" required>
                                                                        </td>
                                                                        <td>
                                                                            <i class="fa fa-trash" style="color: red;" @click="deleteTax( index )"></i>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                                <div align="right">
                                                                    <span class="btn btn-primary" @click="newTax()">New Tax</span>
                                                                </div>
                                                                <hr>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary btn-lg active" @click="submitFees">Save</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                    @endif
                @endcan

                </div>

            </div>
            <div class="card-body" id="updateFeeBlock">
                <div class="table-responsive">
                    <table class="table data-table" width="100%">
                        <thead class="thead-dark">
                        <tr>
                            <td>sl</td>
                            <td>Name</td>
                            <td>Description</td>
                            <td>Type</td>
                            <td>Amount( ₹ )</td>
                            {{--<td>Discount</td>--}}
                            <td>Partial Payment</td>
                            <td>Due Date</td>
                            <td>Actions</td>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($allFinanceFees as $index=>$singleFee)
                            <tr id="acc{{Hashids::encode($singleFee->id)}}">
                                <td>{{$index+1}}</td>
                                <td>{{$singleFee->fees_name}}</td>
                                <td>{{$singleFee->description}}</td>
                                <td>
                                    @foreach($allFeesType as $singleFeesType)
                                        @if($singleFeesType->id==$singleFee->fees_type)
                                            {{$singleFeesType->fees_type}}
                                        @endif
                                    @endforeach
                                </td>
                                <td>

                                    <!-- view Modal -->
                                    <div class="modal fade" id="viewFeeModal{{Hashids::encode($singleFee->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                        <div class="modal-dialog modal-lg" style="max-width: 90% !important;" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">{{$singleFee->fees_name}}</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="">
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="fees_name" class="col-form-label">Fees Name:</label>
                                                                            <input type="text" disabled class="form-control" name="fees_name" value="{{$singleFee->fees_name}}" id="fees_name" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="invoice_date" class="col-form-label">Invoice Date:</label>
                                                                            <input type="date" disabled class="form-control" name="invoice_date" value="{{\Carbon\Carbon::parse($singleFee->invoice_date)->format('Y-m-d')}}" id="invoice_date" required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="fees_type" class="col-form-label">Fees Type:</label>
                                                                            @foreach($allFeesType as $singleFeesType)
                                                                                @if($singleFeesType->id==$singleFee->fees_type)
                                                                                    <input type="text" disabled class="form-control" value="{{$singleFeesType->fees_type}}" />
                                                                                @endif
                                                                            @endforeach

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="due_date" class="col-form-label">Due Date:</label>
                                                                            <input type="date" disabled class="form-control" name="due_date" value="{{\Carbon\Carbon::parse($singleFee->due_date)->format('Y-m-d')}}" id="due_date" required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label for="fees_description" class="col-form-label">Description:</label>
                                                                            <textarea name="fees_description" disabled id="fees_description" cols="30" rows="10" class="form-control" required>{{$singleFee->description}}</textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="table-responsive" style="margin-top: 10%">
                                                                    <table class="table" width="100%">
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
                                                                        @php $sl=0; @endphp
                                                                        @php $subTot=0; @endphp
                                                                        @foreach($allFinanceFeesItems as $singleFeesItems)
                                                                            @if($singleFeesItems->fees_id==$singleFee->id)
                                                                                @php $sl++; @endphp
                                                                                <tr>
                                                                                    <td>{{$sl}}</td>
                                                                                    <td>
                                                                                        <div>
                                                                                            <span>{{$singleFeesItems->item_name}}</span>
                                                                                        </div>
                                                                                        <div>
                                                                                            <span>{{$singleFeesItems->item_description}}</span>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span>{{$singleFeesItems->rate}}</span>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span>{{$singleFeesItems->qty}}</span>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span>{{$singleFeesItems->rate*$singleFeesItems->qty}}</span>
                                                                                        @php $subTot=$subTot+$singleFeesItems->rate*$singleFeesItems->qty; @endphp
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                    <div align="right">
                                                                        Sub Total :
                                                                        <span>{{$subTot}}</span>
                                                                    </div>
                                                                    <div align="right">
                                                                        <div>
                                                                            <div class="col-md-6">
                                                                                <span> Discount : </span>
                                                                                @if($singleFee->discount_qty<>null)
                                                                                    <label>Yes</label>
                                                                                @else
                                                                                    <label>No</label>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        @if($singleFee->discount_qty<>null)
                                                                            <div>
                                                                                <div>
                                                                                    <div>
                                                                                        <span>Discount Label : {{$singleFee->discount_label}}</span>
                                                                                    </div>
                                                                                    <div>
                                                                            <span>Discount :
                                                                                @if($singleFee->discount_type=='amount')₹
                                                                                @endif
                                                                                {{$singleFee->discount_qty}}
                                                                                @if($singleFee->discount_type=='percentage')
                                                                                    % ( ₹ {{($singleFee->discount_qty/100)*$subTot}})
                                                                                @endif
                                                                            </span>
                                                                                    </div>

                                                                                </div>
                                                                                <div>
                                                                                    @php $afterDiscount=0; @endphp
                                                                                    After Discount : ₹
                                                                                    @if($singleFee->discount_type=='amount')
                                                                                        @php $afterDiscount=$subTot-$singleFee->discount_qty; @endphp
                                                                                    @endif
                                                                                    @if($singleFee->discount_type=='percentage')
                                                                                        @php $afterDiscount=$subTot-(($singleFee->discount_qty/100)*$subTot); @endphp
                                                                                    @endif
                                                                                    {{$afterDiscount}}
                                                                                </div>
                                                                                {{--<div>
                                                                                    <span>
                                                                                        Discount Amount :
                                                                                    @if($singleFee->discount_type=='amount')₹
                                                                                        {{$singleFee->discount_qty}}
                                                                                    @endif
                                                                                    @if($singleFee->discount_type=='percentage')
                                                                                        {{($singleFee->discount_qty/100)*$subTot}}
                                                                                    @endif
                                                                                    </span>


                                                                                </div>--}}
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <div align="right">
                                                                        <div>
                                                                            @php $myTax=0; @endphp
                                                                            @php $myTaxAmount=0; @endphp
                                                                            @php $grandAmount=0; @endphp
                                                                            Tax :
                                                                            @foreach($allFinanceFeesTax as $singleTax)
                                                                                @if($singleTax->fees_id==$singleFee->id)
                                                                                    @php $myTax = $myTax + $singleTax->tax_rate; @endphp
                                                                                @endif
                                                                            @endforeach
                                                                            @if($myTax==0)
                                                                                <span>No</span>
                                                                            @else
                                                                                <span>
                                                                        @php $myTaxAmount= ($myTax/100)*$afterDiscount @endphp
                                                                                    {{$myTaxAmount}}( {{$myTax}} % )
                                                                    </span>

                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    <div align="right">
                                                                        Grand Total :
                                                                        @php $grandAmount=$afterDiscount+$myTaxAmount; @endphp
                                                                        {{$grandAmount}}
                                                                    </div>

                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">
                                                                <div>
                                                                    <span style="font-weight: bold">Settings</span>
                                                                </div>
                                                                <hr>
                                                                <div>
                                                                    <span style="font-weight: bold">Payers</span>
                                                                    <div class="row">
                                                                        <div class="col-md-3">Class-Section</div>
                                                                        <div class="col-md-9">
                                                                            @foreach($allFeesPayers as $singleFeesPayers)
                                                                                @if(($singleFeesPayers->fees_id==$singleFee->id)&&($singleFeesPayers->payer_type=="section"))
                                                                                    {{ \App\Services\MyHelper::PayerType('section',$singleFeesPayers->payer_id) }}
                                                                                @endif
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-3">Subject</div>
                                                                        <div class="col-md-9">
                                                                            @foreach($allFeesPayers as $singleFeesPayers)
                                                                                @if(($singleFeesPayers->fees_id==$singleFee->id)&&($singleFeesPayers->payer_type=="subject"))
                                                                                    {{ \App\Services\MyHelper::PayerType('subject',$singleFeesPayers->payer_id) }}
                                                                                @endif
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-3">Student</div>
                                                                        <div class="col-md-9">
                                                                            @foreach($allFeesPayers as $singleFeesPayers)
                                                                                @if(($singleFeesPayers->fees_id==$singleFee->id)&&($singleFeesPayers->payer_type=="section"))
                                                                                    {{ \App\Services\MyHelper::PayerType('student',$singleFeesPayers->payer_id) }}
                                                                                @endif
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <span>Partial Payments </span>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            @if($singleFee->partial_payment==1)
                                                                                <label>Yes</label>
                                                                            @else
                                                                                <label>No</label>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <span>Linked With Finance Module </span>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            @if($singleFee->account_id<>null)
                                                                                <label>Yes</label>
                                                                            @else
                                                                                <label>No</label>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    @if($singleFee->account_id<>null)
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                @if($singleFee->account_id<>null)
                                                                                    @foreach($allFinanceAccount as $singleAccount)
                                                                                        @if($singleAccount->id==$singleFee->account_id)
                                                                                            <span>Account : {{$singleAccount->account_name}}( {{$singleAccount->account_number}} )</span>
                                                                                        @endif
                                                                                    @endforeach
                                                                                @else

                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                                <hr>
                                                                @if($myTax<>0)
                                                                    <div style="margin-top: 10%">
                                                                        Add Taxes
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
                                                                                @php $sl=0; @endphp
                                                                                @foreach($allFinanceFeesTax as $singleTax)
                                                                                    @php $sl++; @endphp
                                                                                    <tr>
                                                                                        <td>{{$sl}}</td>
                                                                                        <td>
                                                                                            <span>{{$singleTax->tax_name}}</span>
                                                                                        </td>
                                                                                        <td>
                                                                                            <span>{{$singleTax->tax_rate}}</span>
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    {{$grandAmount}}
                                </td>
                                {{--<td></td>--}}
                                <td>
                                    @if($singleFee->partial_payment==1)
                                        <span>Allowed</span>
                                    @else
                                        <span>Not Allowed</span>
                                    @endif
                                <td>{{\Carbon\Carbon::parse($singleFee->due_date)->format('d-m-Y')}}</td>
                                <td>
                                    <i class="fa fa-info-circle" style="color: blue;" data-toggle="modal" data-target="#viewFeeModal{{Hashids::encode($singleFee->id)}}"></i>
                                    @can('finance-write')
                                        @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            | <i class="fa fa-edit" style="color: blue;" data-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleFee->id)}}')" data-target="#updateFeeModal"></i>
                                        @endif
                                    @endcan
                                        |
                                    <a href="{{route('view-fees-invoices',[Hashids::encode($singleFee->id)])}}"><i class="fa fa-th-list"></i></a>
                                    @can('finance-write')
                                        @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            | <i class="fa fa-plus-square" data-toggle="modal" @click="addNewInvoice('{{Hashids::encode($singleFee->id)}}')" data-target="#addPayerModal"></i>
                                        @endif
                                    @endcan
                                        |
                                    <a href="{{route('view-fees-report',[Hashids::encode($singleFee->id)])}}"><i class="fas fa-chart-bar"></i></a>
                                    @can('finance-write')
                                        @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            @if(\App\Services\MyHelper::checkInvoices(Hashids::encode($singleFee->id)))

                                            @else
                                                |<i class="fa fa-trash deleteFinanceFees" style="color: red;" data-content="{{Hashids::encode($singleFee->id)}}"></i>
                                            @endif
                                        @endif
                                    @endcan

                                </td>
                            </tr>

                        @endforeach
                        </tbody>
                    </table>
                @can('finance-write')
                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <!-- Add Payer Modal -->
                            <div class="modal" id="addPayerModal" style="margin-top: 5%" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form id="edit" method="post" action="{{route('add-payers')}}">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Modal title</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div>
                                                    <span style="font-weight: bold">Payers</span>
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <input class="" type="radio" name="fees_payer" value="section" checked id="edit_class_section" @click="payerType=1, addNewInvoice()">
                                                            <label class="" for="edit_class_section">Class-Section</label>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input class="" type="radio" name="fees_payer" value="subject" id="edit_subject" @click="payerType=2, addNewInvoice()">
                                                            <label class="" for="edit_subject">Subject</label>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input class="" type="radio" name="fees_payer" value="student" id="edit_student" @click="payerType=3, addNewInvoice()">
                                                            <label class="" for="edit_student">Student</label>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <span v-if="payerType===1">Class</span>
                                                            <span v-if="payerType===2">Subject</span>
                                                            <span v-if="payerType===3">Student</span>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <select name="editPayers[]" class="form-control" multiple="multiple" id="" required style="width: 100%">
                                                                <option v-bind:value="singlePayer.section_id" v-for="singlePayer in editMyAllPayer" v-if="payerType===1">
                                                                    @{{ singlePayer.section_name }}( @{{ singlePayer.class_name }} )
                                                                </option>
                                                                <option v-bind:value="singlePayer.id" v-for="singlePayer in editMyAllPayer" v-if="payerType===2">
                                                                    @{{ singlePayer.name }}
                                                                </option>
                                                                <option v-bind:value="singlePayer.sId" v-for="singlePayer in editMyAllPayer" v-if="payerType===3">
                                                                    @{{ singlePayer.sFN }} @{{ singlePayer.sLN }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                <input type="hidden" name="fees_id" v-model="feesId">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- update Modal -->
                            <div class="modal fade" id="updateFeeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                <div class="modal-dialog modal-lg" style="max-width: 90% !important;" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel"></h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{route('update-fees')}}" method="post">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="fees_name" class="col-form-label">Fees Name:</label>
                                                                    <input type="text" class="form-control" v-model="feesDetail.fees_name" name="fees_name" value="" id="fees_name" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="invoice_date" class="col-form-label">Invoice Date:</label>
                                                                    <vuejs-datepicker name="invoice_date" format="yyyy-MM-dd" v-model="feesDetail.invoice_date" class="form-control" required></vuejs-datepicker>
                                                                    {{--<input type="date" class="form-control" v-model="feesDetail.invoice_date" name="invoice_date" value="" id="invoice_date" required>--}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="fees_type" class="col-form-label">Fees Type:</label>
                                                                    <select name="fees_type" id="fees_type" class="form-control">
                                                                        <option value="" selected hidden>Select</option>
                                                                        <option v-bind:value="singleFeesType.id" v-for="singleFeesType in feesType" :selected="singleFeesType.id==feesDetail.fees_type">
                                                                            @{{ singleFeesType.fees_type }}
                                                                        </option>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="due_date" class="col-form-label">Due Date:</label>
                                                                    <vuejs-datepicker name="due_date" format="yyyy-MM-dd" v-model="feesDetail.due_date" class="form-control" required></vuejs-datepicker>
                                                                    {{--<input type="date" class="form-control" v-model="feesDetail.due_date" name="due_date" value="" id="due_date" required>--}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label for="fees_description" class="col-form-label">Description:</label>
                                                                    <textarea name="fees_description" id="fees_description" cols="30" rows="10" class="form-control" required>@{{ feesDetail.description }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12" style="margin-top: 5%">
                                                                <div class="table-responsive">
                                                                    <table class="table" width="100%">
                                                                        <thead class="thead-dark">
                                                                        <tr>
                                                                            <th>sl</th>
                                                                            <th>Line Item</th>
                                                                            <th>Rate</th>
                                                                            <th>Qty</th>
                                                                            <th>Item Total</th>
                                                                            <th>Action(s)</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        <tr v-for="(editSinItem,editIndex) in feesItem">
                                                                            <td>@{{ editIndex+1 }}</td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="itemName[]" v-model="editSinItem['item_name']" placeholder="Item Name" required>
                                                                                </div>
                                                                                <div>
                                                                                    <input type="text" name="itemDescription[]" v-model="editSinItem['item_description']" placeholder="Item Description">
                                                                                </div>
                                                                            </td>
                                                                            <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="editSinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 20%;" required></td>
                                                                            <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="editSinItem['qty']" style="width: 20%;" required></td>
                                                                            <td>
                                                                            <span>
                                                                                @{{ editSinItem['rate'] * editSinItem['qty'] }}
                                                                            </span>
                                                                            </td>
                                                                            <td>
                                                                                <i class="fa fa-trash" style="color: red;"  v-if="editIndex!=0" @click="deleteLineItem( editIndex )"></i>
                                                                            </td>
                                                                        </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div align="right">
                                                            <span class="btn btn-primary" @click="newLineItem()">New Line Item</span>
                                                        </div>
                                                        <hr>
                                                        <div align="right">
                                                            Sub Total :
                                                            <span>
                                                        @{{ computedAllItemTotal }}
                                                    </span>
                                                        </div>
                                                        <div align="right">
                                                            <div>
                                                                <div class="col-md-6">
                                                                    <span>Enable Discount </span>
                                                                    <input type="radio" name="enableDiscount" id="disYes" v-model="enDis" value="1">
                                                                    <label for="disYes">Yes</label>
                                                                    <input type="radio" name="enableDiscount" id="disNo" v-model="enDis" value="0">
                                                                    <label for="disNo">No</label>
                                                                </div>
                                                            </div>
                                                            <div v-if="enDis==1">
                                                                <div>
                                                                    After Discount : @{{ computedDiscountAllItemTotal }}
                                                                </div>
                                                                <div>
                                                                    Discount Amount : @{{ computedDiscountAmount }}
                                                                </div>
                                                                <div>
                                                                    <div>
                                                                        <input type="text" style="width: 20%;" value="Discount Name" name="discount_name">
                                                                    </div>
                                                                    <div>
                                                                        <input type="text" style="width: 5%;" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty">
                                                                        <input type="radio" name="discountType" v-model="disType" value="amount"> Rs
                                                                        <input type="radio" name="discountType" v-model="disType" value="percentage"> %
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div align="right">
                                                            <div>
                                                                <div class="col-md-6">
                                                                    <span>Enable Tax </span>
                                                                    <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1">
                                                                    <label for="taxYes">Yes</label>
                                                                    <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0">
                                                                    <label for="taxNo">No</label>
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
                                                    <div class="col-md-4">
                                                        <div>
                                                            <span style="font-weight: bold">Settings</span>
                                                        </div>
                                                        <hr>
                                                        <div>
                                                            <span style="font-weight: bold">Payers</span>

                                                            <div class="row">
                                                                <div class="col-md-3">Class-Section</div>
                                                                <div class="col-md-9">
                                                            <span v-for="payer in feesPayers">
                                                                <span v-if="payer.payer_type=='section'">
                                                                    <span>@{{ payer.name }},</span>
                                                                </span>
                                                            </span>

                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-3">Subject</div>
                                                                <div class="col-md-9">
                                                            <span v-for="payer in feesPayers">
                                                                <span v-if="payer.payer_type=='subject'">
                                                                    <span>@{{ payer.name }},</span>
                                                                </span>
                                                            </span>

                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-3">Student</div>
                                                                <div class="col-md-9">

                                                                </div>
                                                            </div>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <span>Partial Payments </span>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label v-if="feesDetail.partial_payment=='1'">Yes</label>
                                                                    <label v-else>No</label>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <span>Link With Finance Module </span>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label v-if="feesDetail.account_id!==null">Yes</label>
                                                                    <label v-else>No</label>
                                                                </div>
                                                            </div>
                                                            <div class="row" v-if="feesDetail.account_id!==null">
                                                                <div class="col-md-12">
                                                                    <select name="account_id" id="account_id" class="form-control">
                                                                        <option value="" selected hidden>Select</option>
                                                                        <option v-bind:value="sinAccount.id" v-for="sinAccount in allFinanceAccount" :selected="sinAccount.id==feesDetail.account_id">
                                                                            @{{ sinAccount.account_name }}
                                                                        </option>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div style="margin-top: 10%" v-if="enTax==1">
                                                            Add Taxes
                                                            <div class="table-responsive">
                                                                <table class="table" width="100%">
                                                                    <thead class="thead-dark">
                                                                    <tr>
                                                                        <td>sl</td>
                                                                        <td>Tax Name</td>
                                                                        <td>Rate (%)</td>
                                                                        <td>Action(s)</td>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <tr v-for="(singleTax,index) in feesTax">
                                                                        <td>@{{ index+1 }}</td>
                                                                        <td>
                                                                            <input type="text" name="taxName[]" v-model="singleTax['tax_name']" style="width: 70%;" required>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text"  name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 20%;" required>
                                                                        </td>
                                                                        <td>
                                                                            <i class="fa fa-trash" style="color: red;" @click="deleteTax( index )"></i>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                                <div align="right">
                                                                    <span class="btn btn-primary" @click="newTax()">New Tax</span>
                                                                </div>
                                                                <hr>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary" @click="submitFees">Update</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <input type="hidden" name="fees_id" v-model="feesId">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                @endcan

                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>

        $(document).ready(function () {
            $('#payers').select2();
            $('#payers1').select2();

            let editApp = new Vue({
                el : '#updateFeeBlock',
                components:{
                    vuejsDatepicker
                },
                data:{
                    feesDetail         :   [],
                    feesType           :   [],
                    allFinanceAccount  :   [],
                    feesPayers         :   [],
                    feesItem           :   [],
                    payerType          :   1,
                    editMyAllPayer     :   [],
                    feesId             :   '',
                    enDis       :   0,
                    enTax       :   0,

                    feesTax:[],
                    disQty       :  0,
                    disType      :  'amount',

                },
                methods:{

                    addNewInvoice(fId){
                        if (fId!==undefined){
                            this.feesId=fId
                        }
                        console.log(this.feesId,fId);
                        //console.log(payerType);
                        axios({
                            method   : 'get',
                            url      : '{{route('get-payers')}}',
                            params   : {
                                payerTypeId    :   this.payerType,
                            },
                        })
                            .then(function (response) {
                                editApp.editMyAllPayer  =   response.data.allPayers;

                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    newLineItem(){
                        console.log(this.feesItem);
                        let newItem = {
                            'name'     :  "",
                            'des'      :  "",
                            'rate'     :  0,
                            'qty'      :  0,
                        };
                        this.feesItem.push(newItem);
                    },

                    deleteLineItem(index){
                        let check = confirm('Do you want to remove ?');
                        if (check){
                            console.log(index);
                            this.feesItem.splice(index,1);
                            console.log(this.feesItem);
                        }
                    },

                    submitFees(){
                        if(confirm('Are you sure you want to submit?')){

                        }
                        else {
                            e.preventDefault();
                        }
                    },

                    retrieveFeesDetail(fId){
                        this.feesId=fId;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-fees-detail')}}',
                            params   : {
                                feesId  :  fId,
                            },
                        })
                            .then(function (response) {
                                editApp.feesDetail         =   response.data.feesDetail;
                                editApp.feesType           =   response.data.feesType;
                                editApp.allFinanceAccount  =   response.data.allFinanceAccount;
                                editApp.feesPayers         =   response.data.feesPayers;
                                editApp.feesItem           =   response.data.feesItem;
                                editApp.feesTax           =   response.data.feesTax;

                                if(response.data.feesTax.length>0){
                                    editApp.feesTax   =   response.data.feesTax;
                                    editApp.enTax  = 1;
                                }
                                else {
                                    editApp.enTax  = 0;
                                    editApp.feesTax  =[];
                                }
                                if (response.data.feesDetail.discount_qty!==null){
                                    editApp.enDis     =   1;
                                    editApp.disLabel  =   response.data.feesDetail.discount_label;
                                    editApp.disQty    =   response.data.feesDetail.discount_qty;
                                    editApp.disType   =   response.data.feesDetail.discount_type;
                                }
                                else {
                                    editApp.enDis   =   0;
                                    editApp.disLabel  =   '';
                                    editApp.disQty    =   '';
                                    editApp.disType   =   '';
                                }

                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                },
                computed:{
                    computedAllItemTotal(){
                        let subTotal  = 0;
                        this.feesItem.forEach((sinItem, index) => {
                            subTotal += sinItem['rate'] * sinItem['qty'];
                        });
                        return subTotal;
                    },

                    computedGrandTotal(){
                        return this.computedDiscountAllItemTotal + this.computedTaxAmount;
                    },

                    computedTaxAmount(){
                        if (this.enTax==1){
                            let subTot    =  this.computedDiscountAllItemTotal;
                            let totTaxPer =  0;
                            let taxAmount =  0;
                            this.feesTax.forEach((singleTax, index) => {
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
                            this.feesItem.forEach((sinItem, index) => {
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
                            this.feesItem.forEach((sinItem, index) => {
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

                },
            });

            @can('finance-write')
                let app = new Vue({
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

                        /*allItemTotal(){
                            this.subTotal  = 0;
                            this.allLineItem.forEach((sinItem, index) => {
                                this.subTotal += sinItem['rate'] * sinItem['qty'];
                            });
                            return this.subTotal;
                        },*/
                        /*singleItemTotal(index){
                            this.itemTotal  = 0;
                            this.allLineItem.forEach((sinItem, ind) => {
                                if (index===ind){
                                    this.itemTotal += sinItem['rate'] * sinItem['qty'];
                                }
                            });
                            return this.itemTotal;
                        },*/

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
                            /*if ((this.disQty != 8) && (this.disQty !=	46) && (this.disQty != 0) && (this.disQty < 48 || this.disQty > 57)) {
                                //display error message
                                // $("#errmsg").html("Digits Only").show().fadeOut("slow");
                                return false;
                            }*/
                        }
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
                                this.allTax.forEach((singleTax, index) => {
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
                            }
                            else {
                                return 0;
                            }
                        },

                        computedDiscountAllItemTotal(){
                            let subTotal  = 0;
                            this.allLineItem.forEach((sinItem, index) => {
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
                            this.allLineItem.forEach((sinItem, index) => {
                                subTotal += sinItem['rate'] * sinItem['qty'];
                            });
                            return subTotal;
                        },

                        /*computedItemTotal(){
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
                        },*/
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
                });
            @endcan


            /*$('.deleteFinanceFees').click(function () {
                var accId  =  $(this).attr('data-content');
                console.log(accId);

                swal({
                        title               :   "Are you sure?",
                        text                :   "You will not be able to recover this!",
                        type                :   "warning",
                        showCancelButton    :   true,
                        confirmButtonClass  :   "btn-danger",
                        confirmButtonText   :   "Yes, delete it!",
                        cancelButtonText    :   "No, cancel plx!",
                        closeOnConfirm      :   false,
                        closeOnCancel       :   false
                    },
                    function(isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                method   : "DELETE",
                                url      : "{{route('delete-finance-account')}}",
                                dataType : "json",
                                data: {
                                    accountId :  accId,
                                    "_token"  :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        swal("Deleted!", "Account has been deleted.", "success");
                                        $('#acc'+accId).remove();
                                    }
                                    else if (response.status==="fail"){
                                        swal("Error", response.message+" :)", "error");
                                    }
                                },
                                error: function () {
                                    swal("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            swal("Cancelled", "Your data is safe :)", "error");
                        }
                    });
            });*/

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
                console.log('catch data table error');
                console.log(err.message);
            }


        });
    </script>
@endsection

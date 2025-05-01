@extends('layouts.UI.master')
@section('title')
    Fees & Accounts
@endsection
@section('custom-css')
    <style>
        .form-control::placeholder {
            color: red;
        }
    </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Finance & Fees</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Fees</li>
                </ol>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <!-- <h5 class="card-header">Basic Wizard</h5> -->
                        <div class="card-body">
                            <div id="basicwizard" class="border pt-0">
                                <ul class="nav nav-tabs nav-justified">
                                    <li class="nav-item"><a href="#tab1" data-toggle="tab" class="nav-link font-bold">Account</a></li>
                                    <li class="nav-item"><a href="#tab2" data-toggle="tab" class="nav-link font-bold">Fees </a></li>
                                    <li class="nav-item"><a href="#tab3" data-toggle="tab" class="nav-link font-bold">Fees Type</a></li>
                                    <li class="nav-item"><a href="#tabDiscount" data-toggle="tab" class="nav-link font-bold">Discount</a></li>
                                </ul>
                                <div class="tab-content card-body mt-3 b-0 mb-0">
                                    <!-- tavb 1 starts -->
                                    <div class="tab-pane m-t-10 fade" id="tab1">
                                        <!-- table starts -->
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12">
                                                <div class="" style="margin-top: 1%">
                                                    <div class="card-header">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <span style="color: black;font-size: 20px;">All Account(s)</span>
                                                            </div>
                                                            <div class="col-md-6" align="right">
                                                                @can('finance-write')
                                                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <i class="fa fa-pencil-square-o" aria-hidden="true" data-toggle="modal" data-target="#newAccountModal">Add New Account</i>
                                                                    @endif
                                                                @endcan
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="table-responsive">
                                                            <table class="table data-table table-striped table-bordered" style="width:100%!important;">
                                                                <thead class="thead-dark">
                                                                <tr>
                                                                    <td>sl</td>
                                                                    <td>Online Payment</td>
                                                                    <td>Account Name</td>
                                                                    <td>Account No</td>
                                                                    <td>Total Collection(Rs)</td>
                                                                    <td>Todays Collection(Rs)</td>
                                                                    <td>Actions</td>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @foreach($allAccounts as $index=>$singleAccount)
                                                                    <tr id="acc{{Hashids::encode($singleAccount->id)}}">
                                                                        <td>{{$index+1}}</td>
                                                                        <td>
                                                                            <input type="radio" class="online_payment" name="online_payment" data-accno="{{Hashids::encode($singleAccount->id)}}" @if($singleAccount->online==1) checked @endif>
                                                                        </td>
                                                                        <td>{{$singleAccount->account_name}}</td>
                                                                        <td>{{$singleAccount->account_number}}</td>
                                                                        <td>
                                                                            {{\App\Services\MyHelper::financeAccountCollection($singleAccount->id)}}
                                                                            <a href="{{route('payment-details',[Hashids::encode($singleAccount->id)])}}"><i class="fa fa-info-circle"></i></a>
                                                                        </td>
                                                                        <td>
                                                                            {{\App\Services\MyHelper::financeAccountCollection($singleAccount->id,1)}}
                                                                            <a href="{{route('payment-details',[Hashids::encode($singleAccount->id),1])}}"><i class="fa fa-info-circle"></i></a>
                                                                        </td>
                                                                        <td>
                                                                            @php $check =   \App\Services\MyHelper::checkFinanceAccount($singleAccount->id) @endphp
                                                                            <i class="fa fa-eye" style="color: blue;" data-toggle="modal" data-target="#viewAccountModal{{Hashids::encode($singleAccount->id)}}"></i>
                                                                            @can('finance-write')
                                                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                    |
                                                                                    <i class="fa fa-edit" style="color: blue;" data-toggle="modal" data-target="#updateAccountModal{{Hashids::encode($singleAccount->id)}}"></i>
                                                                                    @if($check==0)
                                                                                        |
                                                                                        <i class="fa fa-trash deleteFinanceAccount" style="color: red;" data-content="{{Hashids::encode($singleAccount->id)}}"></i>
                                                                                    @endif
                                                                                @endif
                                                                            @endcan

                                                                        <!-- view Modal -->
                                                                            <div class="modal fade" id="viewAccountModal{{Hashids::encode($singleAccount->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                                                                <div class="modal-dialog" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h5 class="modal-title" id="exampleModalLabel">Account Detail</h5>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <div class="form-group">
                                                                                                <label class="col-form-label">Account Name:</label>
                                                                                                <span class="form-control">{{$singleAccount->account_name}}</span>
                                                                                            </div>
                                                                                            <div class="form-group">
                                                                                                <label class="col-form-label">Account Number:</label>
                                                                                                <span class="form-control">{{$singleAccount->account_number}}</span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            @can('finance-write')
                                                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                <!-- update Modal -->
                                                                                    <div class="modal fade" id="updateAccountModal{{Hashids::encode($singleAccount->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                                                                        <div class="modal-dialog" role="document">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title" id="exampleModalLabel">Update Account</h5>
                                                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                        <span aria-hidden="true">&times;</span>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <form method="post" action="{{route('update-account')}}">
                                                                                                    <div class="modal-body">
                                                                                                        @method('PUT')
                                                                                                        @csrf
                                                                                                        <div class="form-group">
                                                                                                            <label for="account_name{{Hashids::encode($singleAccount->id)}}" class="col-form-label">Account Name:</label>
                                                                                                            <input type="text" class="form-control" id="account_name{{Hashids::encode($singleAccount->id)}}" name="account_name" value="{{$singleAccount->account_name}}">
                                                                                                        </div>
                                                                                                        <div class="form-group">
                                                                                                            <label for="account_number{{Hashids::encode($singleAccount->id)}}" class="col-form-label">Account Number:</label>
                                                                                                            <input type="text" class="form-control" id="account_number{{Hashids::encode($singleAccount->id)}}" name="account_number" value="{{$singleAccount->account_number}}">
                                                                                                        </div>

                                                                                                    </div>
                                                                                                    <div class="modal-footer">
                                                                                                        <input type="hidden" name="accountId" value="{{Hashids::encode($singleAccount->id)}}">
                                                                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                                    </div>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endcan
                                                                            @endcan

                                                                        </td>
                                                                    </tr>

                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            @can('finance-write')
                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <!-- save Modal -->
                                                        <div class="modal fade" id="newAccountModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="exampleModalLabel">New Account</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <form method="post" action="{{route('save-account')}}">
                                                                        <div class="modal-body">

                                                                            @csrf
                                                                            <div class="form-group">
                                                                                <label for="account_name" class="col-form-label">Account Name:</label>
                                                                                <input type="text" class="form-control" id="account_name" name="account_name">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="account_number" class="col-form-label">Account Number:</label>
                                                                                <input type="text" class="form-control" id="account_number" name="account_number">
                                                                            </div>

                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                                    <!-- tavb 1 ends -->


                                    <!-- tavb 2 starts -->
                                    <div class="tab-pane m-t-10 fade" id="tab2">
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12">
                                                <div class="">
                                                    <div class="card-header" id="newFeesModal">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <span style="color: black;font-size: 20px;">All Fees</span>
                                                            </div>

                                                            <div class="col-md-6" align="right">
                                                                @can('finance-write')
                                                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <i class="fa fa-pencil-square-o" aria-hidden="true" data-toggle="modal" data-target="#newFeesModalaa" @click="retrieveInitialDetails()">Add New Fees</i>
                                                                    @endif
                                                                @endcan

                                                            </div>
                                                        @can('finance-write')
                                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <!-- save Modal -->
                                                                    <div class="modal fade" id="newFeesModalaa" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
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
                                                                                                            <label for="fees_name_save" class="col-form-label">Fees Name:</label>
                                                                                                            <input type="text" class="form-control" name="fees_name" id="fees_name_save" required>
                                                                                                            <span>* Use variable <span style="color: red">[month]</span> <span style="color: red">[year]</span> for recurring fees</span>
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
                                                                                                        <div class="row">
                                                                                                            <div id="div_fees_type_new" class="col-md-12">
                                                                                                                <div class="form-group">
                                                                                                                    <label for="fees_type_new" class="col-form-label">Fees Type:</label>
                                                                                                                    <select name="fees_type" id="fees_type_new" class="form-control" required>
                                                                                                                        <option value="" selected hidden>Select</option>
                                                                                                                        @foreach($allFeesType as $singleFeesType)
                                                                                                                            <option value="{{$singleFeesType->id}}" data-typename="{{$singleFeesType->type_name}}">{{$singleFeesType->fees_type}}</option>
                                                                                                                        @endforeach
                                                                                                                    </select>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div id="div_admission_type" class="col-md-12" hidden>
                                                                                                                <div class="form-group">
                                                                                                                    <label for="fees_type_new" class="col-form-label">Admission Type</label>
                                                                                                                    <select name="admission_type" id="admission_type" class="form-control">
                                                                                                                        <option value="" selected hidden>Select</option>
                                                                                                                        <option value="new">New</option>
                                                                                                                        <option value="renewal">Renewal</option>
                                                                                                                    </select>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div id="div_admission_type_monthly" class="col-md-12" hidden>
                                                                                                                <div class="form-group">
                                                                                                                    <label for="fees_type_new" class="col-form-label">Recurring Month(s) [1-12]</label>
                                                                                                                    <input
                                                                                                                        type="text" class="form-control" name="maxFees" id="maxFees" @keypress="isNumber($event)">
                                                                                                                </div>
                                                                                                            </div>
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
                                                                                                            <label for="fees_description_save" class="col-form-label">Description:</label>
                                                                                                            <textarea name="fees_description" id="fees_description_save" style="width: 100%" rows="2" class="form-control" required></textarea>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="table-responsive" style="margin-top: 10%">
                                                                                                    <table class="table card-table table-vcenter text-nowrap" style="width:100%">
                                                                                                        <thead class="thead-dark">
                                                                                                        <tr>
                                                                                                            <td>sl</td>
                                                                                                            <td>Line Item</td>
                                                                                                            <td>Rate</td>
                                                                                                            <td>Qty</td>
                                                                                                            <td>Item Total</td>
                                                                                                            <td>Discount</td>
                                                                                                            <td>Action(s)</td>
                                                                                                        </tr>
                                                                                                        </thead>
                                                                                                        <tbody>
                                                                                                        <tr v-for="(sinItem,index) in allLineItem">
                                                                                                            <td>@{{ index+1 }}</td>
                                                                                                            <td>
                                                                                                                <div>
                                                                                                                    <input type="text" name="itemName[]" v-model="sinItem['name']" class="form-control" placeholder="Item Name" required>
                                                                                                                </div>
                                                                                                                <div>
                                                                                                                    <input type="text" name="itemDescription[]" v-model="sinItem['des']" class="form-control" placeholder="Item Description">
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                <div>
                                                                                                                <input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="sinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 40%;" required class="form-control">
                                                                                                                </div>

                                                                                                            </td>
                                                                                                            <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="sinItem['qty']" style="width: 40%;" required class="form-control"></td>
                                                                                                            <td>
                                                                    <span>
                                                                        {{--@{{ singleItemTotal(index) }}--}}
                                                                        @{{ sinItem['rate'] * sinItem['qty'] }}

                                                                        {{--@{{ itemTotal }}--}}
                                                                        {{--@{{ computedItemTotal(index) }}--}}
                                                                    </span>
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                {{--<vue-multiselect v-model="valuesAdmission" name="admission[]" tag-placeholder="Add this as new tag" label="name" track-by="name" :options="optionsAdmission" :multiple="true" :taggable="true" required></vue-multiselect>--}}
                                                                                                                <select
                                                                                                                    :name="index"
                                                                                                                    id="" class="form-control">
                                                                                                                    <option
                                                                                                                        value="" selected disabled>select</option>
                                                                                                                    @foreach($allDiscount as $sinDiscount)
                                                                                                                        <option
                                                                                                                            value="{{$sinDiscount->id}}">{{$sinDiscount->name}}</option>
                                                                                                                    @endforeach
                                                                                                                </select>
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                <i class="fa fa-trash" style="color: red;"  v-if="index!=0" @click="deleteLineItem( index )"></i>
                                                                                                            </td>
                                                                                                        </tr>


                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                    <div align="right">
                                                                                                        <i class="" aria-hidden="true" @click="newLineItem()"> +Add New Item</i>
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
                                                                                                                <input type="radio" name="enableDiscount" id="disYesNew" value="1" @click="enDis=1">
                                                                                                                <label for="disYes">Yes</label>
                                                                                                                <input type="radio" name="enableDiscount" id="disNoNew" value="0" checked @click="enDis=0">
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
                                                                                                                <input type="radio" name="enableTax" id="taxYesNew" value="1" @click="enTax=1">
                                                                                                                <label for="taxYes">Yes</label>
                                                                                                                <input type="radio" name="enableTax" id="taxNoNew" value="0" checked @click="enTax=0">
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
                                                                                                            <input class="" type="radio" name="fees_payer" value="class" checked id="class_section" @click="payerType=1, myAllPayers(1)">
                                                                                                            <label class="" for="class_section">Classes</label>
                                                                                                        </div>
                                                                                                        <div class="col-md-4">
                                                                                                            <input class="" type="radio" name="fees_payer" value="subject" id="subject" @click="payerType=2, myAllPayers(2)">
                                                                                                            <label class="" for="subject">Elective Subjects</label>
                                                                                                        </div>
                                                                                                        <div class="col-md-4">
                                                                                                            <input class="" type="radio" name="fees_payer" value="student" id="student" @click="payerType=3, myAllPayers(3)">
                                                                                                            <label class="" for="student">Students</label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="row">
                                                                                                        <div class="col-md-12">
                                                                                                            <span v-if="payerType===1">Classes</span>
                                                                                                            <span v-if="payerType===2">Elective Subjects</span>
                                                                                                            <span v-if="payerType===3">Students</span>

                                                                                                        </div>
                                                                                                        <div class="col-md-12">
                                                                                                            {{--<vue-multiselect v-model="values" name="multiDemo[]" tag-placeholder="Add this as new tag" label="name" :options="options" :multiple="true"  :taggable="true"></vue-multiselect>--}}
                                                                                                            <select name="payers[]" class="form-control payersClassDemo" multiple="multiple" id="payers[]" required style="width: 100%">
                                                                                                                <option v-bind:value="singlePayer.id" v-for="singlePayer in allPayers" v-if="payerType===1">
                                                                                                                    @{{ singlePayer.class_name }}
                                                                                                                </option>
                                                                                                                <option v-bind:value="singlePayer.id" v-for="singlePayer in allPayers" v-if="payerType===2">
                                                                                                                    @{{ singlePayer.name }}
                                                                                                                </option>
                                                                                                                <option v-bind:value="singlePayer.id" v-for="singlePayer in allPayers" v-if="payerType===3">
                                                                                                                    @{{ singlePayer.name }} (@{{ singlePayer.id_no }})
                                                                                                                </option>
                                                                                                            </select>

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
                                                                                                    {{--<div class="row">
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
                                                                                                    </div>--}}
                                                                                                </div>
                                                                                                <hr>
                                                                                                <div style="margin-top: 10%" v-if="enTax==1">
                                                                                                    <span>Add Taxes</span>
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
                                                                                                                    <input type="text" name="taxName[]" v-model="singleTax['tax_name']" style="width: 70%;" class="form-control" required>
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
                                                                                                            <i class="" aria-hidden="true" @click="newTax()"> +Add New Tax</i>
                                                                                                        </div>
                                                                                                        <hr>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Save</button>
{{--                                                                                        <button type="submit" class="btn btn-primary" @click="submitFees">Save</button>--}}
                                                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                                                            <table class="table data-table table-striped table-bordered" style="width: 100%">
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
                                                                    <tr id="fees{{Hashids::encode($singleFee->id)}}">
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
                                                                            <span>{{\App\Services\MyHelper::getFeesTotal($singleFee->id)}}</span>
                                                                        </td>
                                                                        <td>
                                                                            @if($singleFee->partial_payment==1)
                                                                                <span>Allowed</span>
                                                                            @else
                                                                                <span>Not Allowed</span>
                                                                        @endif
                                                                        <td>{{\Carbon\Carbon::parse($singleFee->due_date)->format('d-m-Y')}}</td>
                                                                        <td>
                                                                            <i class="fa fa-eye" style="color: blue;" data-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleFee->id)}}')" data-target="#viewFeeModal"></i>
                                                                            {{--<i class="fa fa-eye" style="color: blue;" data-toggle="modal" data-target="#viewFeeModal{{Hashids::encode($singleFee->id)}}"></i>--}}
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
                                                                            <a href="{{route('view-fees-report',[Hashids::encode($singleFee->id)])}}"><i class="fa fa-bar-chart"></i></a>
                                                                            @can('finance-write')
                                                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                    {{--@if(\App\Services\MyHelper::checkInvoices(Hashids::encode($singleFee->id)))

                                                                                    @else--}}
                                                                                @role('super_admin')
                                                                                        |<i class="fa fa-trash deleteFinanceFees" style="color: red;" data-content="{{Hashids::encode($singleFee->id)}}"></i>
                                                                                @endrole
{{--                                                                                    @endif--}}
                                                                                @endif
                                                                            @endcan

                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>

                                                            {{--view modal start--}}
                                                            <div class="modal fade" id="viewFeeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                                                                <div class="modal-dialog modal-lg" style="max-width: 90% !important;" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="exampleModalLabel">View</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-md-8">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="fees_name_view" class="col-form-label">Fees Name:</label>
                                                                                                <input type="text" class="form-control" disabled v-model="feesDetail.fees_name" name="fees_name_view" value="" id="fees_name_view" required>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="invoice_date_view" class="col-form-label">Invoice Date:</label>
                                                                                                <vuejs-datepicker name="invoice_date_view" disabled format="yyyy-MM-dd" v-model="feesDetail.invoice_date" class="form-control" required></vuejs-datepicker>
                                                                                                {{--<input type="date" class="form-control" v-model="feesDetail.invoice_date" name="invoice_date" value="" id="invoice_date" required>--}}
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="fees_type_view" class="col-form-label">Fees Type:</label>
                                                                                                <select name="fees_type" disabled id="fees_type_view" disabled class="form-control">
                                                                                                    <option value="" selected hidden>Select</option>
                                                                                                    <option v-bind:value="singleFeesType.id" v-for="singleFeesType in feesType" :selected="singleFeesType.id==feesDetail.fees_type">
                                                                                                        @{{ singleFeesType.fees_type }}
                                                                                                    </option>

                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label for="due_date_view" class="col-form-label">Due Date:</label>
                                                                                                <vuejs-datepicker name="due_date_view" disabled format="yyyy-MM-dd" v-model="feesDetail.due_date" class="form-control" required></vuejs-datepicker>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label for="fees_description_view" class="col-form-label">Description:</label>
                                                                                                <textarea name="fees_description_view" disabled id="fees_description_view" style="width: 100%" rows="3" class="form-control">@{{ feesDetail.description }}</textarea>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="row">
                                                                                        <div class="col-md-12" style="margin-top: 5%">
                                                                                            <div class="table-responsive">
                                                                                                <table class="table" width="100%">
                                                                                                    <thead class="">
                                                                                                    <tr>
                                                                                                        <th>sl</th>
                                                                                                        <th>Line Item</th>
                                                                                                        <th>Rate (<i class="fa fa-inr" aria-hidden="true"></i>)</th>
                                                                                                        <th>Qty</th>
                                                                                                        <th>Item Total (<i class="fa fa-inr" aria-hidden="true"></i>)</th>
                                                                                                        <th>Discount</th>
                                                                                                        <th>Action(s)</th>
                                                                                                    </tr>
                                                                                                    </thead>
                                                                                                    <tbody>
                                                                                                    <tr v-for="(editSinItem,editIndex) in feesItem">
                                                                                                        <td>@{{ editIndex+1 }}</td>
                                                                                                        <td>
                                                                                                            <div>
                                                                                                                <span>@{{ editSinItem['item_name'] }}</span>
                                                                                                            </div>
                                                                                                            <div>
                                                                                                                <span>@{{ editSinItem['item_description'] }}</span>
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <span>@{{ editSinItem['rate']}}</span>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <span>@{{ editSinItem['qty'] }}</span>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <span>
                                                                                                                @{{ editSinItem['rate'] * editSinItem['qty'] }}
                                                                                                            </span>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <span v-for="(discount) in editSinItem['dis']">@{{ discount['name'] }}</span>
                                                                                                        </td>
                                                                                                        <td>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <hr>
                                                                                    <div align="right">
                                                                                        Sub Total :
                                                                                        <span>
                                                                                            <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedAllItemTotal }}
                                                                                        </span>
                                                                                    </div>
                                                                                    <div align="right">
                                                                                        <div>
                                                                                            {{--<div class="col-md-6">
                                                                                                <span>Enable Discount </span>
                                                                                                <input type="radio" name="enableDiscount" id="disYesUpdate" v-model="enDis" value="1">
                                                                                                <label for="disYes">Yes</label>
                                                                                                <input type="radio" name="enableDiscount" id="disNoUpdate" v-model="enDis" value="0">
                                                                                                <label for="disNo">No</label>
                                                                                            </div>--}}
                                                                                        </div>
                                                                                        <div v-if="enDis==1">
                                                                                            <div>
                                                                                                After Discount : <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                                            </div>
                                                                                            <div>
                                                                                                Discount Amount : <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAmount }}
                                                                                            </div>
                                                                                            <div>
                                                                                                <div>
                                                                                                    <input type="text" disabled style="width: 20%;" value="Discount Name" name="discount_name">
                                                                                                </div>
                                                                                                <div>
                                                                                                    <input type="text" disabled style="width: 5%;" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty">
                                                                                                    <input type="radio" disabled name="discountType" v-model="disType" value="amount"> Rs
                                                                                                    <input type="radio" disabled name="discountType" v-model="disType" value="percentage"> %
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div align="right">
                                                                                        {{--<div>
                                                                                            <div class="col-md-6">
                                                                                                <span>Enable Tax </span>
                                                                                                <input type="radio" disabled name="enableTax" id="taxYes" v-model="enTax" value="1">
                                                                                                <label for="taxYes">Yes</label>
                                                                                                <input type="radio" disabled name="enableTax" id="taxNo" v-model="enTax" value="0">
                                                                                                <label for="taxNo">No</label>
                                                                                            </div>
                                                                                        </div>--}}
                                                                                        <div v-if="enTax==1">
                                                                                            Tax : <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedTaxAmount }}
                                                                                        </div>
                                                                                    </div>
                                                                                    <div align="right">
                                                                                        Grand Total : <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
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
                                                                                            <div class="col-md-3">Classes</div>
                                                                                            <div class="col-md-9">
                                                                                                <span v-for="payer in feesPayers">
                                                                                                    <span v-if="payer.payer_type=='class'">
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
                                                                                                <span v-for="payer in feesPayers">
                                                                                                    <span v-if="payer.payer_type=='student'">
                                                                                                        <span>@{{ payer.name }},</span>
                                                                                                    </span>
                                                                                                </span>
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
                                                                                    </div>
                                                                                    <hr>
                                                                                    <div style="margin-top: 10%" v-if="enTax==1">
                                                                                        Add Taxes
                                                                                        <div class="table-responsive">
                                                                                            <table class="table" width="100%">
                                                                                                <thead class="">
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
                                                                                                            {{   @singleTax['tax_name']  }}
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            {{   @singleTax['tax_rate']  }}
                                                                                                        </td>
                                                                                                        <td>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{--view modal end--}}


                                                        @can('finance-write')
                                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <!-- Add Payer Modal -->
                                                                    <div class="modal" id="addPayerModal" style="margin-top: 5%" tabindex="-1" role="dialog">
                                                                        <div class="modal-dialog" role="document">
                                                                            <div class="modal-content">
                                                                                <form id="edit" method="post" action="{{route('add-payers')}}">
                                                                                    @csrf
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title">Add Payers</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <div>
                                                                                            <span style="font-weight: bold">Payers</span>
                                                                                            <div class="row">
                                                                                                <div class="col-md-4">
                                                                                                    <input class="" type="radio" name="fees_payer" value="class" checked id="edit_class_section" @click="payerType=1, addNewInvoice()">
                                                                                                    <label class="" for="edit_class_section">Classes</label>
                                                                                                </div>
                                                                                                <div class="col-md-4">
                                                                                                    <input class="" type="radio" name="fees_payer" value="subject" id="edit_subject" @click="payerType=2, addNewInvoice()">
                                                                                                    <label class="" for="edit_subject">Elective Subjects</label>
                                                                                                </div>
                                                                                                <div class="col-md-4">
                                                                                                    <input class="" type="radio" name="fees_payer" value="student" id="edit_student" @click="payerType=3, addNewInvoice()">
                                                                                                    <label class="" for="edit_student">Students</label>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-md-12">
                                                                                                    <span v-if="payerType===1">Classes</span>
                                                                                                    <span v-if="payerType===2">Subjects</span>
                                                                                                    <span v-if="payerType===3">Students</span>
                                                                                                </div>
                                                                                                <div class="col-md-12">
                                                                                                    <select name="editPayers[]" class="form-control" multiple="multiple" id="" required style="width: 100%">
                                                                                                        <option v-bind:value="singlePayer.id" v-for="singlePayer in editMyAllPayer" v-if="payerType===1">
                                                                                                            @{{ singlePayer.class_name }}
                                                                                                        </option>
                                                                                                        <option v-bind:value="singlePayer.id" v-for="singlePayer in editMyAllPayer" v-if="payerType===2">
                                                                                                            @{{ singlePayer.name }}
                                                                                                        </option>
                                                                                                        <option v-bind:value="singlePayer.id" v-for="singlePayer in editMyAllPayer" v-if="payerType===3">
                                                                                                            @{{ singlePayer.name }}(@{{ singlePayer.id_no }})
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
                                                                                                            <label for="fees_name_update" class="col-form-label">Fees Name:</label>
                                                                                                            <input type="text" class="form-control" v-model="feesDetail.fees_name" name="fees_name" value="" id="fees_name_update" required>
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
                                                                                                            <label for="fees_type_update" class="col-form-label">Fees Type:</label>
                                                                                                            <select name="fees_type" id="fees_type_update" class="form-control">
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
                                                                                                            <label for="fees_description_update" class="col-form-label">Description:</label>
                                                                                                            <textarea name="fees_description" id="fees_description_update" style="width: 100%" rows="3" class="form-control" required>@{{ feesDetail.description }}</textarea>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="row">
                                                                                                    <div class="col-md-12" style="margin-top: 5%">
                                                                                                        <div class="table-responsive">
                                                                                                            <table class="table" width="100%">
                                                                                                                <thead class="">
                                                                                                                <tr>
                                                                                                                    <th>sl</th>
                                                                                                                    <th>Line Item</th>
                                                                                                                    <th>Rate (<i class="fa fa-inr" aria-hidden="true"></i>)</th>
                                                                                                                    <th>Qty</th>
                                                                                                                    <th>Item Total (<i class="fa fa-inr" aria-hidden="true"></i>)</th>
                                                                                                                    <th>Discount</th>
                                                                                                                    <th>Action(s)</th>
                                                                                                                </tr>
                                                                                                                </thead>
                                                                                                                <tbody>
                                                                                                                <tr v-for="(editSinItem,editIndex) in feesItem">
                                                                                                                    <td>@{{ editIndex+1 }}</td>
                                                                                                                    <td>
                                                                                                                        <div>
                                                                                                                            <input type="text" name="itemName[]" v-model="editSinItem['item_name']" placeholder="Item Name" required class="form-control">
                                                                                                                        </div>
                                                                                                                        <div>
                                                                                                                            <input type="text" name="itemDescription[]" v-model="editSinItem['item_description']" placeholder="Item Description" class="form-control">
                                                                                                                        </div>
                                                                                                                    </td>
                                                                                                                    <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="editSinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 40%;" required class="form-control"></td>
                                                                                                                    <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="editSinItem['qty']" style="width: 40%;" required class="form-control"></td>
                                                                                                                    <td>
                                                                            <span>
                                                                                @{{ editSinItem['rate'] * editSinItem['qty'] }}
                                                                            </span>
                                                                                                                    </td>
                                                                                                                    <td>
                                                                                                                        <select
                                                                                                                            :name="editIndex"
                                                                                                                            id="" class="form-control">
                                                                                                                            <option
                                                                                                                                value="" selected disabled>select</option>
                                                                                                                            @foreach($allDiscount as $sinDiscount)
                                                                                                                                <option
                                                                                                                                    value="{{$sinDiscount->id}}">{{$sinDiscount->name}}</option>
                                                                                                                            @endforeach
                                                                                                                        </select>
                                                                                                                        <span v-for="(discount) in editSinItem['dis']">@{{ discount['name'] }}</span>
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
                                                                                                    <i class="" aria-hidden="true" @click="newLineItem()"> +Add New Item</i>
                                                                                                    {{--<span class="btn btn-primary" @click="newLineItem()">New Line Item</span>--}}
                                                                                                </div>
                                                                                                <hr>
                                                                                                <div align="right">
                                                                                                    Sub Total :
                                                                                                    <span>
                                                                                                        <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedAllItemTotal }}
                                                                                                    </span>
                                                                                                </div>
                                                                                                <div align="right">
                                                                                                    <div>
                                                                                                        <div class="col-md-6">
                                                                                                            <span>Enable Discount </span>
                                                                                                            <input type="radio" name="enableDiscount" id="disYesUpdate" v-model="enDis" value="1">
                                                                                                            <label for="disYes">Yes</label>
                                                                                                            <input type="radio" name="enableDiscount" id="disNoUpdate" v-model="enDis" value="0">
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
                                                                                                    Grand Total : <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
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
                                                                                                        <div class="col-md-3">Classes</div>
                                                                                                        <div class="col-md-9">
                                                                                                            <span v-for="payer in feesPayers">
                                                                                                                        <span v-if="payer.payer_type=='class'">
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
                                                                                                            <span v-for="payer in feesPayers">
                                                                                                                        <span v-if="payer.payer_type=='student'">
                                                                                                                            <span>@{{ payer.name }},</span>
                                                                                                                        </span>
                                                                                                                    </span>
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
                                                                                                    {{--<div class="row">
                                                                                                        <div class="col-md-6">
                                                                                                            <span>Link With Finance Module </span>
                                                                                                        </div>
                                                                                                        <div class="col-md-6">
                                                                                                            <label v-if="feesDetail.account_id!==null">Yes</label>
                                                                                                            <label v-else>No</label>
                                                                                                        </div>
                                                                                                    </div>--}}
                                                                                                    {{--<div class="row" v-if="feesDetail.account_id!==null">
                                                                                                        <div class="col-md-12">
                                                                                                            <select name="account_id" id="account_id" class="form-control">
                                                                                                                <option value="" selected hidden>Select</option>
                                                                                                                <option v-bind:value="sinAccount.id" v-for="sinAccount in allFinanceAccount" :selected="sinAccount.id==feesDetail.account_id">
                                                                                                                    @{{ sinAccount.account_name }}
                                                                                                                </option>

                                                                                                            </select>
                                                                                                        </div>
                                                                                                    </div>--}}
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
                                                                                                                    <input type="text" name="taxName[]" v-model="singleTax['tax_name']" style="width: 70%;" class="form-control" required>
                                                                                                                </td>
                                                                                                                <td>
                                                                                                                    <input type="text"  name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 40%;" class="form-control" required>
                                                                                                                </td>
                                                                                                                <td>
                                                                                                                    <i class="fa fa-trash" style="color: red;" @click="deleteTax( index )"></i>
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            </tbody>
                                                                                                        </table>
                                                                                                        <div align="right">
                                                                                                            <i class="" aria-hidden="true" @click="newTax()"> +Add New Tax</i>
                                                                                                        </div>
                                                                                                        <hr>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Update</button>
{{--                                                                                        <button type="submit" class="btn btn-primary" @click="submitFees">Update</button>--}}
                                                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                                        </div>
                                    </div>
                                    <!-- tavb 2 ends -->


                                    <!-- tavb 3 starts -->
                                    <div class="tab-pane m-t-10 fade" id="tab3">
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12">
                                                <div class="">
                                                    <div class="card-header" id="newAccountModal1">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <span style="color: black;font-size: 20px;">All Fees Type(s)</span>
                                                            </div>

                                                            <div class="col-md-6" align="right">
                                                                @can('finance-write')
                                                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <i class="fa fa-pencil-square-o" aria-hidden="true" data-toggle="modal" data-target="#newFeesTypeModal">Add New Fees Type</i>
                                                                    @endif
                                                                @endcan
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="card-body">
                                                        <div class="table-responsive">
                                                            <table class="table data-table table-striped table-bordered" style="width:100%">
                                                                <thead class="thead-dark">
                                                                <tr>
                                                                    <td>sl</td>
                                                                    <td>Name</td>
                                                                    <td>Status</td>
                                                                    <td>Actions</td>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @foreach($allFeesType as $index=>$singleFeesType)
                                                                    <tr id="acc{{Hashids::encode($singleFeesType->id)}}">
                                                                        <td>{{$index+1}}</td>
                                                                        <td>{{$singleFeesType->fees_type}}</td>
                                                                        <td>{{$singleFeesType->status}}</td>
                                                                        <td>
                                                                            @if(!\App\Services\MyHelper::checkFeesTypeUsed($singleFeesType->id))
                                                                                @can('finance-write')
                                                                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-edit" style="color: blue;" data-toggle="modal"
                                                                                           data-target="#editFeesTypeModal{{Hashids::encode($singleFeesType->id)}}"></i> |

                                                                                        <i class="fa fa-trash deleteFeesType" style="color: red;"
                                                                                           data-content="{{Hashids::encode($singleFeesType->id)}}"></i>

                                                                                        <!-- update Modal -->
                                                                                        <div class="modal fade" id="editFeesTypeModal{{Hashids::encode($singleFeesType->id)}}" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                                            <form action="{{route('update-fees-type')}}" method="post">
                                                                                                @csrf
                                                                                                @method('PATCH')
                                                                                                <div class="modal-dialog" role="document">
                                                                                                    <div class="modal-content">
                                                                                                        <div class="modal-header">
                                                                                                            <h5 class="modal-title" id="exampleModalLabel">Update Fees Type</h5>
                                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                                <span aria-hidden="true">&times;</span>
                                                                                                            </button>
                                                                                                        </div>
                                                                                                        <div class="modal-body">
                                                                                                            <div class="form-group">
                                                                                                                <label for="fees_type{{Hashids::encode($singleFeesType->id)}}">Name</label>
                                                                                                                <input type="text" class="form-control" name="fees_type" id="fees_type{{Hashids::encode($singleFeesType->id)}}" value="{{$singleFeesType->fees_type}}" placeholder="Fees Type Name">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="modal-footer">
                                                                                                            <input type="hidden" name="feesTypeId" value="{{Hashids::encode($singleFeesType->id)}}">
                                                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </form>
                                                                                        </div>
                                                                                    @endif
                                                                                @endcan
                                                                            @endif
                                                                        </td>
                                                                    </tr>

                                                                @endforeach

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            @can('finance-write')
                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <!-- Modal -->
                                                        <div class="modal fade" id="newFeesTypeModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <form action="{{route('save-fees-type')}}" method="post">
                                                                @csrf
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="exampleModalLabel">New Fees Type</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
                                                                                <label for="fees_type">Name</label>
                                                                                <input type="text" class="form-control" name="fees_type" id="fees_type" placeholder="Fees Type Name">
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                    <!-- tab 3 ends -->

                                    <!-- tab discount starts -->
                                    <div class="tab-pane m-t-10 fade" id="tabDiscount">
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12">
                                                <div class="card-header">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <span style="color: black;font-size: 20px;">All Discount(s)</span>
                                                        </div>

                                                        <div class="col-md-6" align="right">
                                                            @can('finance-write')
                                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <i class="fa fa-pencil-square-o" aria-hidden="true" data-toggle="modal" data-target="#newDiscountModal">Add Discount</i> |  <a href="{{route('assign-student-discount')}}"><span class="badge badge-info">Assign Student</span></a>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table data-table table-striped table-bordered" style="width:100%">
                                                            <thead class="thead-dark">
                                                            <tr>
                                                                <td>sl</td>
                                                                <td>Name</td>
                                                                <td>Percentage</td>
                                                                <td>Actions</td>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($allDiscount as $index=>$singleFeesDiscount)
                                                                <tr id="acc{{Hashids::encode($singleFeesDiscount->id)}}">
                                                                    <td>{{$index+1}}</td>
                                                                    <td>{{$singleFeesDiscount->name}}</td>
                                                                    <td>{{$singleFeesDiscount->percentage}}</td>
                                                                    <td>
                                                                        {{--@if(!\App\Services\MyHelper::checkFeesTypeUsed($singleFeesDiscount->id))--}}
                                                                            @can('finance-write')
                                                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                    <i class="fa fa-edit" style="color: blue;" data-toggle="modal"
                                                                                       data-target="#editDiscountModal{{Hashids::encode($singleFeesDiscount->id)}}"></i> |
                                                                                    <i class="fa fa-trash deleteDiscount" style="color: red;"
                                                                                       data-content="{{Hashids::encode($singleFeesDiscount->id)}}"></i>
                                                                                @endif
                                                                            @endcan
{{--                                                                        @endif--}}
                                                                    </td>
                                                                </tr>

                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        @can('finance-write')
                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <!-- Modal -->
                                                    <div class="modal fade" id="newDiscountModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <form action="{{route('save-fees-discount')}}" method="post">
                                                            @csrf
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="exampleModalLabel">New Discount</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="form-group">
                                                                            <label for="fees_type">Name</label>
                                                                            <input type="text" class="form-control" name="discount_name" id="" placeholder="Discount label">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="fees_type">Percentage (%)</label>
                                                                            <input type="text" class="form-control" name="discount_percentage" id="" placeholder="Discount Percentage">
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @endif
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="paidInvoicesModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Paid Invoices Student Unique Ids</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row" id="usersPaidInvoices">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
@section('custom-script')
    <script>

        $(function () {

            //online_payment
            $('.online_payment').change(function () {
               let myVal    =   $(this).data('accno');
               /*console.log(myVal);*/
                axios({
                    method   : 'patch',
                    url      : '{{route('update-online')}}',
                    data   : {
                        accountid    :   myVal,
                    },
                })
                    .then(function (response) {
                        /*console.log(response);*/
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            });

            //account start
            $('.deleteFinanceAccount').click(function () {
                var accId  =  $(this).attr('data-content');
                /*console.log(accId);*/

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
            });

            //account end

            //fees type start
            $('.deleteFeesType').click(function () {
                var feesType  =  $(this).attr('data-content');
                console.log(feesType);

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
                                url      : "{{route('delete-fees-type')}}",
                                dataType : "json",
                                data: {
                                    feesTypeId :  feesType,
                                    "_token"   :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        swal("Deleted!", "Fees Type has been deleted.", "success");
                                        $('#acc'+feesType).remove();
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
            });
            //fees type end

            /*$('#payers').select2();
            $('#payers1').select2();*/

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
                        /*console.log(this.feesId,fId);*/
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
                        /*console.log(this.feesItem);*/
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
                            /*console.log(index);*/
                            this.feesItem.splice(index,1);
                            /*console.log(this.feesItem);*/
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

                    newTax(){
                        /*console.log(this.feesTax);*/
                        let newItem = {
                            'tax_name'  :  "",
                            'tax_rate'  :  0,
                        };
                        this.feesTax.push(newItem);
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
                    el  :   '#newFeesModal',
                    components: {
                        vuejsDatepicker,
                        'vue-multiselect': window.VueMultiselect.default,
                        /*'vue-multiselect': window.VueMultiselect.default,*/
                    },
                    data(){
                        return{
                            values      :   [],
                            options     :   [],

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
                            optionsAdmission: [],
                            valuesAdmission: null,
                            customDiscount  :   "customDiscount"
                        }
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
                            /*console.log(payerType);*/
                            axios({
                                method   : 'get',
                                url      : '{{route('get-payers')}}',
                                params   : {
                                    payerTypeId    :   payerType,
                                },
                            })
                                .then(function (response) {
                                    app.allPayers  =   response.data.allPayers;
                                    app.values     =   [];
                                    app.options    =   response.data.allPayers;

                                })
                                .catch(function (error) {
                                    console.log(error);
                                });

                        },

                        keymonitor(e){
                            /*console.log(this.searchValue);
                            console.log(this.searchValue);*/
                        },

                        newTax(){
                            /*console.log(this.allTax);*/
                            let newItem = {
                                'tax_name'  :  "",
                                'tax_rate'  :  0,
                            };
                            this.allTax.push(newItem);
                        },

                        deleteTax(index){
                            /*console.log(index);*/
                            let myCheck = this.allTax.splice(index,1);
                            /*console.log(myCheck);
                            console.log(this.allTax);*/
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
                            /*console.log(this.allLineItem);*/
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
                                //console.log(index);
                                this.allLineItem.splice(index,1);
                                //console.log(this.allLineItem);
                            }
                        },
                        onlyNumeric(){
                            //if the letter is not digit then display error and don't type anything
                            /*if ((this.disQty != 8) && (this.disQty !=	46) && (this.disQty != 0) && (this.disQty < 48 || this.disQty > 57)) {
                                //display error message
                                // $("#errmsg").html("Digits Only").show().fadeOut("slow");
                                return false;
                            }*/
                        },

                        retrieveInitialDetails(){
                            axios({
                                method   : 'get',
                                url      : '{{route('get-fees-discount')}}',
                            })
                                .then(function (response) {
                                    app.optionsAdmission        =   response.data.allDiscount;
                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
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
                                app.options    =   response.data.allPayers;

                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },
                    created(){

                    }
                });
            @endcan


            $('.deleteFinanceFees').click(function () {
                let fees_id  =  $(this).attr('data-content');
                console.log(fees_id);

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
                                url      : "{{route('delete-finance-fees')}}",
                                dataType : "json",
                                data: {
                                    fees_id :  fees_id,
                                    "_token"  :  "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        console.log("success");
                                        swal("Deleted!", response.message, "success");
                                        $('#fees'+fees_id).remove();
                                    }
                                    else if (response.status==="error"){
                                        swal("Error", response.message+" :)", "error");
                                    }
                                    else if(response.status==="exists"){
                                        swal("Error", "Paid Invoice exists for this fees :)", "error");
                                        var myHtml = "";
                                        $.each(response.message, function (index, usrObj) {
                                            myHtml  +=  '<div class="col-3">'+usrObj.unique_id+'</div>';
                                        });
                                        $('#usersPaidInvoices').empty();
                                        $('#usersPaidInvoices').append(
                                            myHtml
                                        );
                                        $('#paidInvoicesModal').modal('toggle');
                                    }
                                    else{}
                                },
                                error: function () {
                                    swal("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            swal("Cancelled", "Your data is safe :)", "error");
                        }
                    });
            });

            $('#fees_type_new').change(function () {
                let typename    =   $(this).find(':selected').data('typename')
                if(typename=="admission_fees"){
                    $('#div_admission_type').prop('hidden',false)
                    $('#div_admission_type_monthly').prop('hidden',true)
                    $('#maxFees').val(null)
                }
                else if(typename=="monthly"){
                    $('#div_admission_type_monthly').prop('hidden',false)
                    $('#div_admission_type').prop('hidden',true)
                    $('#maxFees').val(1)
                }
                else{
                    $('#div_admission_type').prop('hidden',true)
                    $('#div_admission_type_monthly').prop('hidden',true)
                    $('#maxFees').val(null)
                }
                // console.log(typename)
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
                console.log('catch data table error');
                console.log(err.message);
            }


        });

    </script>
@endsection

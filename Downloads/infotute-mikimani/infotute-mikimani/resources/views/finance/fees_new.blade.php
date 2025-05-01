@extends('layouts_new.master')
@section('title')
    Fees & Accounts
@endsection
@section('custom-css')
    <style>
        .form-control::placeholder {
            color: red;
        }
        #demoDW {
            width: 100%;
            max-height: 500px;
            overflow: auto;
        }

        /* (B) STICKY HEADERS */
        #demoDT th {
            position: sticky;
            top: 0;
            z-index: 2;
        }
     /*   #demoDT th[scope=row] {
            left: 0;
            z-index: 1;
        }*/

        #demoDT th{
            /*  font-size: 20px;
              padding: 10px;*/
           /* text-align: left;*/
            min-width: 100px;
        }
        #demoDT th { background: #e4e6ef !important; }
        /*#demoDT td { background: #f9f9fa; }*/
    </style>
@endsection
@section('main-content')
    <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
        <div class="row">
            <div class="col-7">
                <div class="author-thumb" style="float: left; margin-right: 10px;">
                    <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                </div>
                <div class="author-content" >
                    <a href="javascript:void(0);" class="h3 author-name">Finance & Fees</a>
                    <div class="country">INFOTUTE |  School Management System</div>
                </div>

            </div>
            <div class="col-5">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Finance</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Fees</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="box">
                <!-- <h5 class="card-header">Basic Wizard</h5> -->
                <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                        <li class="nav-item"><a href="#tab1" data-bs-toggle="tab" class="nav-link font-bold active">Account</a></li>
                        <li class="nav-item"><a href="#tab2" data-bs-toggle="tab" class="nav-link font-bold">Fees </a></li>
                        <li class="nav-item"><a href="#tab3" data-bs-toggle="tab" class="nav-link font-bold">Fees Type</a></li>
                        <li class="nav-item"><a href="#tab4" data-bs-toggle="tab" class="nav-link font-bold">Discount</a></li>
                        <li class="nav-item"><a href="#tab5" data-bs-toggle="tab" class="nav-link font-bold">Module Account</a></li>
                        <li class="nav-item"><a href="#tab6" data-bs-toggle="tab" class="nav-link font-bold">Invoice Fine</a></li>
                        <li class="nav-item"><a href="#sessionRange" data-bs-toggle="tab" class="nav-link font-bold">Session Range</a></li>
                        @if(auth()->user()->user_type==="super_admin")
                        <li class="nav-item"><a href="#FinanceSetting" data-bs-toggle="tab" class="nav-link font-bold">Finance Setting</a></li>
                        @endif
                    </ul>
                </div>
                <div class="tab-content box-body pt-0 b-0 mb-0">
                    <!-- tavb 1 starts -->
                    <div class="tab-pane m-t-10 fade active show" id="tab1">
                        <!-- table starts -->
                        <span style="font-size: 20px;">All Account(s)</span>
                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newAccountModal" style="margin-right: 2%">
                                        <i class="fs-6" data-feather="plus"></i> <div class="d-inline pt-1">Add New Account</div>
                                    </button>
                                </div>
                            @endif
                        @endcan

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Online Payment</th>
                                    <th>Account Name</th>
                                    <th>Account No</th>
                                    <th>Label</th>
                                    <th>Total Collection(Rs)</th>
                                    <th>Todays Collection(Rs)</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($allAccounts as $index=>$singleAccount)
                                    <tr id="acc{{Hashids::encode($singleAccount->id)}}">
                                        <td>{{$index+1}}</td>
                                        <td>
                                            <input id="{{$singleAccount->id}}" type="radio" class="form-check-input online_payment" name="online_payment" data-accno="{{Hashids::encode($singleAccount->id)}}" @if($singleAccount->online==1) checked @endif disabled>
                                            <label class="form-check-label" for="{{$singleAccount->id}}"></label>
                                        </td>
                                        <td>{{$singleAccount->account_name}}</td>
                                        <td>{{$singleAccount->account_number}}</td>
                                        <td>{{$singleAccount->split_label}}</td>
                                        <td>
                                            <div class="d-flex align-items-center pe-2 justify-content-between">
                                                {{\App\Services\MyHelper::financeAccountCollection($singleAccount->id)}}

                                                <a href="{{route('payment-details',[Hashids::encode($singleAccount->id)])}}" class="custom-btn edit full-screen btn" ><i class="glyphicon glyphicon-exclamation-sign"></i></a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center pe-2 justify-content-between">
                                                {{\App\Services\MyHelper::financeAccountCollection($singleAccount->id,1)}}
                                                <a href="{{route('payment-details',[Hashids::encode($singleAccount->id),1])}}" class="custom-btn edit full-screen btn" ><i class="glyphicon glyphicon-exclamation-sign"></i></a>
                                            </div>
                                        </td>
                                        <td>
                                            @php $check =   \App\Services\MyHelper::checkFinanceAccount($singleAccount->id) @endphp
                                            <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" data-bs-target="#viewAccountModal{{Hashids::encode($singleAccount->id)}}"><i class="clsSubject glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>&nbsp;

                                            @can('finance-write')
                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a class="tooltip-toggle" data-tooltip="edit" data-bs-toggle="modal" data-bs-target="#updateAccountModal{{Hashids::encode($singleAccount->id)}}"><i class="clsSubject ti-pencil" style="color: #bd22bd"></i></a>&nbsp;

                                                    @if($check==0)
                                                        <i class="glyphicon glyphicon-trash deleteFinanceAccount" data-content="{{Hashids::encode($singleAccount->id)}}" style="color: red"></i>
                                                    @endif
                                                @endif
                                            @endcan

                                        <!-- view Modal -->
                                            <div class="modal fade" id="viewAccountModal{{Hashids::encode($singleAccount->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Account Detail</h5>
                                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label class="text-success form-label">Account Name:</label>
                                                                <span class="form-control">{{$singleAccount->account_name}}</span>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="text-success form-label">Account Number:</label>
                                                                <span class="form-control">{{$singleAccount->account_number}}</span>
                                                            </div>
                                                        </div>
                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            @can('finance-write')
                                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <!-- update Modal -->
                                                    <div class="modal fade" id="updateAccountModal{{Hashids::encode($singleAccount->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black;">Update Account</h5>
                                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                    </button>
                                                                </div>
                                                                <form method="post" action="{{route('update-account')}}">
                                                                    <div class="modal-body">
                                                                        @method('PUT')
                                                                        @csrf
                                                                        <div class="form-group">
                                                                            <label for="account_name{{Hashids::encode($singleAccount->id)}}" class="text-success form-label">Account Name:</label>
                                                                            <input type="text" class="form-control" id="account_name{{Hashids::encode($singleAccount->id)}}" name="account_name" value="{{$singleAccount->account_name}}">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="account_number{{Hashids::encode($singleAccount->id)}}" class="text-success form-label">Account Number:</label>
                                                                            <input type="text" class="form-control" id="account_number{{Hashids::encode($singleAccount->id)}}" name="account_number" value="{{$singleAccount->account_number}}">
                                                                        </div>

                                                                    </div>
                                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                        <div class="modal-footer">
                                                                            <input type="hidden" name="accountId" value="{{Hashids::encode($singleAccount->id)}}">
                                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                        </div>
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
                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <!-- save Modal -->
                                <div class="modal fade" id="newAccountModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black;">New Account</h5>
                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                </button>
                                            </div>
                                            <form method="post" action="{{route('save-account')}}">
                                                <div class="modal-body">

                                                    @csrf
                                                    <div class="form-group">
                                                        <label for="account_name" class="text-success form-label">Account Name:</label>
                                                        <input type="text" class="form-control" id="account_name" name="account_name">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="account_number" class="text-success form-label">Account Number:</label>
                                                        <input type="text" class="form-control" id="account_number" name="account_number">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="account_number" class="text-success form-label">Split Label:</label>
                                                        <input type="text" class="form-control" id="account_number" name="split_label">
                                                    </div>

                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endcan
                    </div>
                    <!-- tavb 1 ends -->


                    <!-- tavb 2 starts -->
                    <div class="tab-pane mt-0 fade" id="tab2">
                        <span style="font-size: 20px;">All Fees</span>
                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div align="right">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newFeesModal">Add New Fees</button>
                                    <a type="button" class="btn btn-primary btn-sm" href="{{'fees-export'}}">Export Fees</a>
                                </div>
                            @endif
                        @endcan
                        <div class="col-4">
                            <form method="POST" enctype="multipart/form-data" action="{{route('fees-import')}}">
                                @csrf
                                <input type="file" name="file" class="form-control">
                                <button type="submit" class="btn btn-success btn-sm" style="float: right; margin-top: 1%">submit</button>
                            </form>
                            <a href="{{'fees-sample'}}" style="font-weight: bold">sample_fees</a>
                        </div>
                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <!-- save Modal -->
                                <div class="modal fade" id="newFeesModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl" style="max-width: 90% !important;">
                                        <div class="modal-content">
                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Fees</h5>
                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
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
                                                                        <label for="fees_name_save" class="text-success form-label">Fees Name:</label>
                                                                        <input type="text" class="form-control" name="fees_name" id="fees_name_save" required>
                                                                        <span>* Use variable <span style="color: red">[month]</span> <span style="color: red">[year]</span> for recurring fees</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="invoice_date" class="text-success form-label">Invoice Date:</label>
                                                                        <vuejs-datepicker name="invoice_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
                                                                        {{--<input type="date" class="form-control" name="invoice_date" id="invoice_date" required>--}}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="row">
                                                                        <div id="div_fees_type_new" class="col-md-12">
                                                                            <div class="row">
                                                                                <div class="col-md-7">
                                                                                    <div class="form-group">
                                                                                        <label for="fees_type_new" class="text-success form-label">Fees Type:</label>
                                                                                        <select name="fees_type" id="fees_type_new" class="form-control" required>
                                                                                            <option value="" selected hidden>Select</option>
                                                                                            @foreach($allFeesType as $singleFeesType)
                                                                                                <option value="{{$singleFeesType->id}}" data-typename="{{$singleFeesType->type_name}}">{{$singleFeesType->fees_type}}</option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-5">
                                                                                    <div class="form-group">
                                                                                        <label for="recurring_fees" class="text-success form-label">Recurring:</label>
                                                                                        <select name="recurring_fees" id="recurring_fees" class="form-control" required>
                                                                                            <option value="yes" data-typename="yes">Yes</option>
                                                                                            <option value="no" selected data-typename="no">No</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                        <div id="" class="col-md-12">
{{--                                                                        <div id="div_admission_type" class="col-md-12">--}}
                                                                            <div class="form-group">
                                                                                <label for="fees_type_new" class="text-success form-label">Admission Type</label>
                                                                                <select name="admission_type" id="admission_type" class="form-control">
                                                                                    {{--                                                                                    <option value="" selected hidden>Select</option>--}}
                                                                                    <option value="new">New</option>
                                                                                    <option value="renewal">Renewal</option>
                                                                                    <option value="">All</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="due_date" class="text-success form-label">Due Date:</label>
                                                                        <vuejs-datepicker name="due_date" format="yyyy-MM-dd" class="form-control" required></vuejs-datepicker>
                                                                        {{--<input type="date" class="form-control" name="due_date" id="due_date" required>--}}
                                                                    </div>
                                                                    <div id="div_admission_type_monthly_recuring" class="col-md-12" hidden>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="maxFees" class="text-success form-label">No of fees [1-12]</label>
                                                                                    <input
                                                                                        type="text" class="form-control" name="maxFees" id="maxFees" @keypress="isNumber($event)">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="maxFeesInterval" class="text-success form-label">Fees Interval in Month(s) [0-12]</label>
                                                                                    <input
                                                                                        type="text" class="form-control" name="maxFeesInterval" id="maxFeesInterval" @keypress="isNumber($event)" value="0">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="fees_description_save" class="text-success form-label">Description:</label>
                                                                        <textarea name="fees_description" id="fees_description_save" style="width: 100%" rows="2" class="form-control" required></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="table-responsive" >
                                                                <table class="table table-bordered" >
                                                                    <thead style="text-align: center">
                                                                    <tr>
                                                                        <th>sl</th>
                                                                        <th>Line Item</th>
                                                                        <th>Rate</th>
                                                                        <th>Qty</th>
                                                                        <th>Spl Discount</th>
                                                                        <th v-if="enDis==1">Custom Dis</th>
                                                                        <th>Item Total</th>
                                                                        <th>Action(s)</th>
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
                                                                                <textarea type="text" name="itemDescription[]" v-model="sinItem['des']" class="form-control" placeholder="Item Description"></textarea>
                                                                            </div>
                                                                        </td>
                                                                        <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="sinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 80%;" required class="form-control"></td>
                                                                        <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="sinItem['qty']" style="width: 80%;" required class="form-control"></td>

                                                                        <td>
                                                                            {{--<vue-multiselect v-model="valuesAdmission" name="admission[]" tag-placeholder="Add this as new tag" label="name" track-by="name" :options="optionsAdmission" :multiple="true" :taggable="true" required></vue-multiselect>--}}
                                                                            <select style="width: 100%"
                                                                                    :name="index+'[]'"
                                                                                    id="" class="form-control" multiple>
                                                                                <option value="" selected disabled>select</option>
                                                                                @foreach($allDiscount as $sinDiscount)
                                                                                    <option value="{{$sinDiscount->id}}">
                                                                                        {{$sinDiscount->short_code}}
                                                                                        @if($sinDiscount->type=="percentage")
                                                                                            ({{$sinDiscount->percentage}}%)
                                                                                        @elseif($sinDiscount->type=="amount")
                                                                                            ({{$sinDiscount->percentage}} INR)
                                                                                        @else
                                                                                        @endif
                                                                                    </option>
                                                                                @endforeach
                                                                            </select>
                                                                        </td>
                                                                        <td v-if="enDis==1">
                                                                            <input type="text" class="form-control onlyNumeric" name="itemCusDis[]" id="" style="max-width: 100%" @keypress="isNumber($event)" v-model="sinItem['cus_dis']">
                                                                            {{--<div class="row">
                                                                                <div class="col-2">
                                                                                    <div class="form-check-inline">
                                                                                        <input type="checkbox" name="" :id="'aa'+index" class="with-gap radio-col-success" value="">
                                                                                        <label class="form-check-label" :for="'aa'+index"></label>

                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <input type="text" class="form-control onlyNumeric" :name="'bb'+index" id="" v-if="'aa'+index.checked" style="max-width: 100%" value="0" @keypress="isNumber($event)">
                                                                                    --}}{{--                                                                                <input type="text" class="form-control onlyNumeric" :name="'aa'+index" id="" v-if="disType==='amount' && 'aa'+index.checked" style="max-width: 50%" value="0" @keypress="isNumber($event)">--}}{{--
                                                                                </div>
                                                                            </div>--}}


                                                                            {{--                                                                                    <input type="text" class="form-control onlyNumeric" name="" id="" v-if="disType=='amount' && 'aa'+index.checked" style="max-width: 50%">--}}

                                                                        </td>
                                                                        <td>
                                                                            <span v-if="disType=='amount'">
                                                                                {{--@{{ singleItemTotal(index) }}--}}
                                                                                @{{ sinItem['rate'] * sinItem['qty'] - sinItem['cus_dis'] }}
                                                                                    {{--@{{ itemTotal }}--}}
                                                                                {{--@{{ computedItemTotal(index) }}--}}
                                                                            </span>
                                                                            <span v-else-if="disType=='percentage'">
                                                                                @{{ (sinItem['rate'] * sinItem['qty']) - ((sinItem['cus_dis']/100)*(sinItem['rate'] * sinItem['qty']))  }}
                                                                            </span>
                                                                        </td>
                                                                        <td>
                                                                            <i class="glyphicon glyphicon-trash" v-if="index!=0" @click="deleteLineItem( index )"></i>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                                <div v-if="enDis==1">
                                                                    <span style="color: red">* Enter 0 if custom discount not applicable</span>
                                                                </div>
                                                                <div align="right">
                                                                    <span v-if="enDis==1">
                                                                        <span v-if="computeCusDiscountTotal==disQty">
                                                                            @{{ computeCusDiscountTotal }}
                                                                        </span>
                                                                        <span v-else style="color: red">
                                                                            @{{ computeCusDiscountTotal }} not equal to @{{disQty}}
                                                                        </span>
                                                                    </span>
                                                                    <button type="button" class="btn btn-primary btn-xs" @click="newLineItem()">
                                                                        + Add New Item
                                                                    </button>
                                                                </div>
                                                                <hr>
                                                                <div class="row">
                                                                    <div class="col-6"></div>
                                                                    <div class="col-6">
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                Invoice Amount:
                                                                            </div>
                                                                            <div class="col-2"></div>
                                                                            <div class="col-4">
                                                                            <span>
                                                                <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                            </span>
                                                                            </div>
                                                                        </div>
                                                                        <div v-if="enDis==1">
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    <label for="">@{{ disLabel }} : </label>
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                    <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                                    {{--<label for="" > %</label>--}}
                                                                                </div>
                                                                                <div class="col-4">
                                                                                    <div>
                                                                                        <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAmount }}
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    After Discount :
                                                                                </div>
                                                                                <div class="col-2"></div>
                                                                                <div class="col-4">
                                                                                    <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div v-if="enTax==1">
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    Tax :
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label class="badge badge-pill badge-success-light">@{{ computeTaxAllPer }} %</label>
                                                                                </div>
                                                                                <div class="col-4">
                                                                                    <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                Payable Amount :
                                                                            </div>
                                                                            <div class="col-2"></div>
                                                                            <div class="col-4">
                                                                                <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                {{--  <div align="right">
                                                                      Amount :
                                                                      <span>
                                              --}}{{--@{{ allItemTotal() }}--}}{{--
                                                      <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                      </span>
                                                                  </div>
                                                                  <div align="right">

                                                                      <div>
                                                                          Discount :  <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAmount }}

                                                                      </div>
                                                                  </div>
                                                                  <div align="right">
                                                                          <div>
                                                                              Total Amount : <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAllItemTotal }}
                                                                          </div>
                                                                          <div v-if="enTax==1">
                                                                              Tax :  <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedTaxAmount }}
                                                                          </div>
                                                                          </div>
                                                                  <div align="right" style="margin-top: 2%">
                                                                     Total Fees Payable :  <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedGrandTotal }}
                                                                  </div>--}}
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
                                                                    <div class="col-md-4">
                                                                        <input class="" type="radio" name="fees_payer" value="blank" id="blank" @click="payerType=4">
                                                                        <label class="" for="blank">Blank</label>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <span v-if="payerType===1">Classes</span>
                                                                        <span v-if="payerType===2">Elective Subjects</span>
                                                                        <span v-if="payerType===3">Students</span>

                                                                    </div>
                                                                    <div class="col-md-12" v-if="payerType===1 || payerType===2 ||payerType===3">
                                                                        {{--<vue-multiselect v-model="values" name="multiDemo[]" tag-placeholder="Add this as new tag" label="name" :options="options" :multiple="true"  :taggable="true"></vue-multiselect>--}}
                                                                        <select name="payers[]" class="form-control payersClassDemo" multiple="multiple" id="payers[]" required style="width: 100%">
                                                                            <option v-bind:value="singlePayer.id" v-for="singlePayer in allPayers" v-if="payerType===1">
                                                                                @{{ singlePayer.class_name }}
                                                                            </option>
                                                                            <option v-bind:value="singlePayer.link_id" v-for="singlePayer in allPayers" v-if="payerType===2">
                                                                                @{{ singlePayer.name }} -- @{{ singlePayer.code }}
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
                                                                        <div class="form-group">
                                                                            <label for="finance_account" class="text-success form-label">Finance Account:</label>
                                                                            <select name="finance_account" id="finance_account" class="form-control">
                                                                                <option value="" selected>Select</option>
                                                                                @foreach($allAccounts as $singleAcc)
                                                                                    <option value="{{$singleAcc->id}}" data-typename="{{$singleAcc->account_name}}">{{$singleAcc->account_name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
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
                                                                <hr>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <span>Enable Tax </span>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <input type="radio" name="enableTax" id="taxYesNew" value="1" @click="enTax=1">
                                                                        <label for="taxYesNew">Yes</label>
                                                                        <input type="radio" name="enableTax" id="taxNoNew" value="0" checked @click="enTax=0">
                                                                        <label for="taxNoNew">No</label>
                                                                    </div>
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
                                                                                        <input type="text" class="form-control" name="taxRate[]" @keypress="isNumber($event)" v-model="singleTax['tax_rate']" style="width: 50%;" required>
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
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <span>Enable Discount </span>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <input type="radio" name="enableDiscount" id="disYesNew" value="1" @click="enDis=1">
                                                                        <label for="disYesNew">Yes</label>
                                                                        <input type="radio" name="enableDiscount" id="disNoNew" value="0" checked @click="enDis=0">
                                                                        {{--<input type="radio" name="enableDiscount" id="disNo" value="0" checked @click="enDis=0, disQty=0">--}}
                                                                        <label for="disNoNew">No</label>
                                                                        {{--   <div v-if="enDis==1">
                                                                               <div>
                                                                                   <div>
                                                                                       <input type="text" value="Discount Name" name="discount_name" style="margin-top: 2%">
                                                                                   </div>
                                                                                   <div>
                                                                                       <input type="text" style="width: 10%;margin-top: 2%" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty">
                                                                                       <input type="radio" id="radio3" name="discountType" v-model="disType" value="amount">
                                                                                       <label for="radio3">Rs</label>
                                                                                       <input type="radio" id="radio4" name="discountType" v-model="disType" value="percentage">
                                                                                       <label for="radio4">%</label>
                                                                                   </div>

                                                                               </div>
                                                                           </div>--}}
                                                                    </div>
                                                                    <div v-if="enDis==1">
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <input type="text" class="form-control" {{--value="Discount Name"--}} placeholder="Discount Name" name="discount_name" style="margin-top: 2%" v-model="disLabel">
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="input-group">
                                                                                    <input type="text" class="form-control" name="discount_qty" value="disQty" placeholder="Qty" v-model="disQty" required>
                                                                                    <div class="input-group-append" style="height: 37px">
                                                                                        <select type="text" name="discountType" id="" class="form-control onlyNumeric"  v-model="disType">
                                                                                            <option name="discountType" value="amount">in INR</option>
                                                                                            <option name="discountType" value="percentage">in %</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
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
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Save</button>
                                                        {{--                                                                                        <button type="submit" class="btn btn-primary" @click="submitFees">Save</button>--}}
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endcan
                        <div id="updateFeeBlock">
                            <div class="table-responsive" id="demoDW">
                                <table id="demoDT" class="table data-table table-striped table-bordered " >
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>sl</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Type</th>
                                        <th>Amount( ₹ )</th>
                                        {{--<td>Discount</td>--}}
                                        <th>Partial Payment</th>
                                        <th>Due Date</th>
                                        <th>Grand Total</th>
                                        <th>Grand Discount</th>
                                        <th>Collectable Amt</th>
                                        <th>Collected Amt</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @foreach($allFinanceFees as $index=>$singleFee)
                                        @php
                                            $feesDetails  =   \App\Services\MyHelper::getFeesDetails($singleFee->id)
                                        @endphp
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
                                            <td>{{$feesDetails[0]}}</td>
                                            <td>{{$feesDetails[1]}}</td>
                                            <td>{{$feesDetails[2]}}</td>
                                            <td>{{$feesDetails[3]}}</td>
                                            <td>
                                                <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleFee->id)}}')" data-bs-target="#viewFeeModal"><i class="clsSubject glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>&nbsp;
                                                {{--<i class="fa fa-eye" style="color: blue;" data-bs-toggle="modal" data-bs-target="#viewFeeModal{{Hashids::encode($singleFee->id)}}"></i>--}}
                                                @can('finance-write')
                                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleFee->id)}}')" data-bs-target="#updateFeeModal"><i class="ti-pencil" style="color: #bd22bd"></i></a>&nbsp;
                                                    @endif
                                                @endcan
                                                <a class="tooltip-toggle" data-tooltip="unlink" data-bs-toggle="modal" @click="retrieveFeesDetail('{{Hashids::encode($singleFee->id)}}')" data-bs-target="#unlinkModal"><i class="clsSubject fa fa-unlink" style="color: red"></i></a>&nbsp;
                                                <a class="tooltip-toggle" data-tooltip="List" href="{{route('view-fees-invoices',[Hashids::encode($singleFee->id)])}}"><i class="glyphicon glyphicon-th-list" style="color: blue"></i></a>&nbsp;
                                                @can('finance-write')
                                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="tooltip-toggle" data-tooltip="Pay" data-bs-toggle="modal" @click="addNewInvoice('{{Hashids::encode($singleFee->id)}}')" data-bs-target="#addPayerModal"><i class="glyphicon glyphicon-plus"></i></a>&nbsp;
                                                        {{--<a class="tooltip-toggle" data-tooltip="Pay" data-bs-toggle="modal"  onclick="addNewInvoiceNew('{{Hashids::encode($singleFee->id)}}')" data-bs-target="#addPayerModal"><i class="glyphicon glyphicon-plus"></i></a>&nbsp;--}}
                                                    @endif
                                                @endcan
                                                <a class="tooltip-toggle" data-tooltip="Report" href="{{route('view-fees-report',[Hashids::encode($singleFee->id)])}}"><i class="glyphicon glyphicon-signal"></i></a>&nbsp;
                                                @can('finance-write')
                                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        @if(\App\Services\MyHelper::checkInvoices(Hashids::encode($singleFee->id)))

                                                        @else
                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteFinanceFees" style="color: red;" data-content="{{Hashids::encode($singleFee->id)}}"></i></a>
                                                        @endif
                                                    @endif
                                                @endcan
                                                <a class="tooltip-toggle" data-tooltip="Account & Fine" data-bs-toggle="modal" @click="retrieveFeesAccountFineDetail('{{Hashids::encode($singleFee->id)}}')" data-bs-target="#accountFineModal"><i class="clsSubject glyphicon glyphicon-user" style="color: #1bafec"></i></a>&nbsp;

                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{--view modal start--}}
                            <div class="modal fade" id="viewFeeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document" style="max-width: 90% !important;">
                                    <div class="modal-content">
                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black;">View Fees</h5>
                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="fees_name_view" class="text-success form-label">Fees Name:</label>
                                                                <input type="text" class="form-control" disabled v-model="feesDetail.fees_name" name="fees_name_view" value="" id="fees_name_view" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="invoice_date_view" class="text-success form-label">Invoice Date:</label>
                                                                <vuejs-datepicker name="invoice_date_view" disabled format="yyyy-MM-dd" v-model="feesDetail.invoice_date" class="form-control" required></vuejs-datepicker>
                                                                {{--<input type="date" class="form-control" v-model="feesDetail.invoice_date" name="invoice_date" value="" id="invoice_date" required>--}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="fees_type_view" class="text-success form-label">Fees Type:</label>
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
                                                                <label for="due_date_view" class="text-success form-label">Due Date:</label>
                                                                <vuejs-datepicker name="due_date_view" disabled format="yyyy-MM-dd" v-model="feesDetail.due_date" class="form-control" required></vuejs-datepicker>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="div_admission_type" class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="fees_type_new" class="text-success form-label">Admission Type</label>
                                                            <select name="admission_type" id="admission_type" class="form-control" disabled>
                                                                <option value="new" :selected="'new'==feesDetail.admission_type">New</option>
                                                                <option value="renewal" :selected="'renewal'==feesDetail.admission_type">Renewal</option>
                                                                <option value="" :selected="feesDetail.admission_type==null">All</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="fees_description_view" class="text-success form-label">Description:</label>
                                                                <textarea name="fees_description_view" disabled id="fees_description_view" style="width: 100%" rows="3" class="form-control">@{{ feesDetail.description }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                                                    <thead class="bg-secondary" style="text-align: center">
                                                                    <tr>
                                                                        <th>sl</th>
                                                                        <th>Line Item</th>
                                                                        <th>Rate (<i class="fa fa-inr" aria-hidden="true"></i>)</th>
                                                                        <th>Qty</th>
                                                                        <th>Item Total (<i class="fa fa-inr" aria-hidden="true"></i>)</th>
                                                                        <th>Discount</th>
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
                                                                            <span v-for="(disItem,disIndex) in editSinItem['dis']">
                                                                                @{{ disItem['name'] }} [@{{ disItem['short_code']}}] (@{{ disItem['percentage']}}%),
                                                                                <br>
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-6"></div>
                                                        <div class="col-6">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    Invoice Amount:
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-4">
                                                                            <span>
                                                                                <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                                            </span>
                                                                </div>
                                                            </div>
                                                            <div v-if="enDis==1">
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <label for="">@{{ disLabel }} : </label>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <label for="" v-if="disType=='amount'">Rs. </label>
                                                                        <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                        {{--<label for="" > %</label>--}}
                                                                    </div>
                                                                    <div class="col-4">
                                                                        <div>
                                                                            <i class="fa fa-inr" aria-hidden="true"></i> - @{{ computedDiscountAmount }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                {{--<div class="row">
                                                                    <div class="col-6">
                                                                        After Discount :
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-4">
                                                                        <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                    </div>
                                                                </div>--}}
                                                            </div>
                                                            <div v-if="enDis==1" class="row">
                                                                <div class="col-6">
                                                                    After Discount :
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-4">
                                                                    <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedAllItemTotal - computedDiscountAmount }}
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label for="">Special Discount : </label>
                                                                </div>
                                                                <div class="col-2">
                                                                    {{--<label class="badge badge-pill badge-success-light">@{{ add_on_discount_per }}</label>--}}
                                                                </div>
                                                                <div class="col-4">
                                                                    <div>
                                                                        <i class="fa fa-inr" aria-hidden="true"></i>-<!--@{{add_on_discount}}-->@{{ computedSpecialDiscountAmount }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    Final Amount After Discount :
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-4">
                                                                    <i class="fa fa-inr" aria-hidden="true"></i>{{--@{{ computedDiscountAllItemTotal }}--}}{{--@{{ computedAllItemTotal - computedDiscountAmount -  computedSpecialDiscountAmount }}--}}
                                                                    @{{ computeFinalAmountAfterDiscount }}
                                                                </div>
                                                            </div>

                                                            <div v-if="enTax==1">
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <label>Tax :</label>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <label class="badge badge-pill badge-success-light">@{{ invoice_invoice_tax_tot }}%</label>
                                                                    </div>
                                                                    <div class="col-4">
                                                                        <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    Payable Amount :
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-4">
                                                                    <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{--<div class="row">
                                                        <div class="col-6"></div>
                                                        <div class="col-6">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    Invoice Amount:
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-4">
                                                                            <span>
                                                                <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                            </span>
                                                                </div>
                                                            </div>
                                                            <div v-if="enDis==1">
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <label for="">@{{ disLabel }} : </label>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <label for="" v-if="disType=='amount'">Rs. </label>
                                                                        <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                        --}}{{--<label for="" > %</label>--}}{{--
                                                                    </div>
                                                                    <div class="col-4">
                                                                        <div>
                                                                            <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAmount }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        After Discount :
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-4">
                                                                        <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div v-if="enTax==1">
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        Tax :
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <label class="badge badge-pill badge-success-light">aa50%</label>
                                                                    </div>
                                                                    <div class="col-4">
                                                                        <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    Payable Amount :
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-4">
                                                                    <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>--}}



                                                    {{--    <div align="right">
                                                            Sub Total :
                                                            <span>
                                                                                    <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedAllItemTotal }}
                                                                                </span>
                                                        </div>
                                                        <div align="right">
                                                            <div>
                                                                --}}{{--<div class="col-md-6">
                                                                    <span>Enable Discount </span>
                                                                    <input type="radio" name="enableDiscount" id="disYesUpdate" v-model="enDis" value="1">
                                                                    <label for="disYes">Yes</label>
                                                                    <input type="radio" name="enableDiscount" id="disNoUpdate" v-model="enDis" value="0">
                                                                    <label for="disNo">No</label>
                                                                </div>--}}{{--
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
                                                            --}}{{--<div>
                                                                <div class="col-md-6">
                                                                    <span>Enable Tax </span>
                                                                    <input type="radio" disabled name="enableTax" id="taxYes" v-model="enTax" value="1">
                                                                    <label for="taxYes">Yes</label>
                                                                    <input type="radio" disabled name="enableTax" id="taxNo" v-model="enTax" value="0">
                                                                    <label for="taxNo">No</label>
                                                                </div>
                                                            </div>--}}{{--
                                                            <div v-if="enTax==1">
                                                                Tax : <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedTaxAmount }}
                                                            </div>
                                                        </div>
                                                        <div align="right">
                                                            Grand Total : <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                        </div>--}}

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
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="unlinkModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document" {{--style="max-width: 90% !important;"--}}>
                                    <div class="modal-content">
                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black;">View Payers</h5>
                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-6">
                                                    <label for="invoice_date_view" class="text-success form-label">Fess Name:</label>
                                                    <input type="text" class="form-control" disabled v-model="feesDetail.fees_name" name="fees_name_view" value="" id="fees_name_view" style="background: white; border: none; font-weight: bold; font-size: 15px">

                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label for="invoice_date_view" class="text-success form-label">Invoice Date:</label>
                                                        <input name="invoice_date_view" disabled format="yyyy-MM-dd" v-model="feesDetail.invoice_date" class="form-control" style="background: white; border: none">
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label for="due_date_view" class="text-success form-label">Due Date:</label>
                                                        <input name="due_date_view" disabled format="yyyy-MM-dd" v-model="feesDetail.due_date" class="form-control" style="background: white; border: none">
                                                    </div>
                                                </div>
                                            </div>
                                            <span style="font-weight: bold">Payers</span>
                                            <table class="table table-bordered ">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <td>Payer Type</td>
                                                    <td>Payer Name</td>
                                                    <td>Actions</td>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                <tr v-for="payer in feesPayers">
                                                    <td>@{{ payer.payer_type }}</td>
                                                    <td>@{{ payer.name }}</td>
                                                    <td><a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" @click="deleteFeesPayers(payer.ffp_id)" style="color: red;" {{--data-content="@{{ payer.ffp_id }}"--}}></i></a></td>
                                                </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal" id="accountFineModal" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form id="edit" method="post" action="{{route('update-fees-account-late-fine')}}">
                                            @csrf
                                            @method('patch')
                                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                <h5 class="modal-title col-12 text-center" style="color: black;">Account & Fine</h5>
                                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="feesAccount">Account</label>
                                                    <select name="account_no" class="form-control" id="feesAccount" v-model="account_name">
                                                        <option value="" disabled>select account</option>
                                                        @foreach($allFinanceAccount as $acc)
                                                            <option value="{{$acc->id}}">{{$acc->account_name}} ({{$acc->account_number}})</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="feesFine">Late Fine</label>
                                                    <select name="feesFine" class="form-control" id="feesFine" v-model="fine_name">
                                                        <option value="" disabled>select late fees</option>
                                                        @foreach($allLateFee as $late)
                                                            <option value="{{$late->id}}">{{$late->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <div class="modal-footer">
                                                    @can('finance-write')
                                                        @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                        @endif
                                                    @endcan
                                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                    <input type="hidden" name="fees_id" v-model="feesId">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            {{--view modal end--}}
                            @can('finance-write')
                                @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <!-- Add Payer Modal -->
                                    {{--<div class="modal" id="addPayerModal" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <form id="edit" method="post" action="{{route('add-payers')}}">
                                                    @csrf
                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                        <h5 class="modal-title col-12 text-center" style="color: black;">Add Payers</h5>
                                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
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
                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                            <input type="hidden" name="fees_id" v-model="feesId">
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>--}}
                                    <div class="modal" id="addPayerModal" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <form id="edit" method="post" action="{{route('add-payers')}}">
                                                    @csrf
                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                        <h5 class="modal-title col-12 text-center" style="color: black;">Add Payers</h5>
                                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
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
                                                            <div class="form-group" >
                                                                <label class="text-success form-label" v-if="payerType===1">select class</label>
                                                                <label class="text-success form-label" v-if="payerType===2">select subject</label>
                                                                <label class="text-success form-label" v-if="payerType===3">select student</label>
                                                                <select name="editPayers[]"  id="editPayer" class="form-control" style="width: 100%" multiple>
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                            <input type="hidden" name="fees_id" v-model="feesId">
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>


                                <!-- update Modal -->
                                    <div class="modal fade" id="updateFeeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
                                        <div class="modal-dialog modal-xl" role="document" style="max-width: 90% !important;">
                                            <div class="modal-content">
                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black;">Edit Fees</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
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
                                                                            <label for="fees_name_update" class="text-success form-label">Fees Name:</label>
                                                                            <input type="text" class="form-control" v-model="feesDetail.fees_name" name="fees_name" value="" id="fees_name_update" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="invoice_date" class="text-success form-label">Invoice Date:</label>
                                                                            <vuejs-datepicker name="invoice_date" format="yyyy-MM-dd" v-model="feesDetail.invoice_date" class="form-control" required></vuejs-datepicker>
                                                                            {{--<input type="date" class="form-control" v-model="feesDetail.invoice_date" name="invoice_date" value="" id="invoice_date" required>--}}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="fees_type_update" class="text-success form-label">Fees Type:</label>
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
                                                                            <label for="due_date" class="text-success form-label">Due Date:</label>
                                                                            <vuejs-datepicker name="due_date" format="yyyy-MM-dd" v-model="feesDetail.due_date" class="form-control" required></vuejs-datepicker>
                                                                            {{--<input type="date" class="form-control" v-model="feesDetail.due_date" name="due_date" value="" id="due_date" required>--}}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="div_admission_type" class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="fees_type_new" class="text-success form-label">Admission Type</label>
                                                                        <select name="admission_type" id="admission_type" class="form-control">
                                                                            <option value="new" :selected="'new'==feesDetail.admission_type">New</option>
                                                                            <option value="renewal" :selected="'renewal'==feesDetail.admission_type">Renewal</option>
                                                                            <option value="" :selected="feesDetail.admission_type==null">All</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label for="fees_description_update" class="text-success form-label">Description:</label>
                                                                            <textarea name="fees_description" id="fees_description_update" style="width: 100%" rows="3" class="form-control" required>@{{ feesDetail.description }}</textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-bordered">
                                                                                <thead class="bg-secondary" style="text-align: center">
                                                                                <tr>
                                                                                    <th>sl</th>
                                                                                    <th>Line Item</th>
                                                                                    <th>Rate (<i class="fa fa-inr" aria-hidden="true"></i>)</th>
                                                                                    <th>Qty</th>
                                                                                    <th>Discount</th>
                                                                                    <th>Item Total (<i class="fa fa-inr" aria-hidden="true"></i>)</th>
                                                                                    <th>Action(s)</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody style="text-align: center;">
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
                                                                                    <td><input type="text" name="itemRate[]" @keypress="isNumber($event)" v-model="editSinItem['rate']" pattern="[0-9]+" title="please enter number only" style="width: 50%;" required class="form-control"></td>
                                                                                    <td><input type="text" name="itemQty[]" @keypress="isNumber($event)" v-model="editSinItem['qty']" style="width: 50%;" required class="form-control"></td>
                                                                                    <td>
                                                                                        <select style="width: 100%"
                                                                                                :name="editIndex+'[]'"
                                                                                                id="" class="form-control" multiple>
                                                                                            <option value="" selected disabled>select</option>
                                                                                            @foreach($allDiscount as $sinDiscount)
                                                                                                <option value="{{$sinDiscount->id}}">
                                                                                                    {{$sinDiscount->short_code}}
                                                                                                    @if($sinDiscount->type=="percentage")
                                                                                                        ({{$sinDiscount->percentage}}%)
                                                                                                    @elseif($sinDiscount->type=="amount")
                                                                                                        ({{$sinDiscount->percentage}} INR)
                                                                                                    @else
                                                                                                    @endif
                                                                                                </option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </td>

                                                                                    <td>
                                                                            <span>
                                                                                @{{ editSinItem['rate'] * editSinItem['qty'] }}
                                                                            </span>
                                                                                    </td>
                                                                                    <td>
                                                                                        <i class="glyphicon glyphicon-trash" style="color: red;"  v-if="editIndex!=0" @click="deleteLineItem( editIndex )"></i>
                                                                                    </td>
                                                                                </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div align="right">
                                                                    <button type="button" class="btn btn-primary btn-xs" @click="newLineItem()">
                                                                        + Add New Item
                                                                    </button>
                                                                    {{--<span class="btn btn-primary" @click="newLineItem()">New Line Item</span>--}}
                                                                </div>
                                                                <hr>
                                                                <div class="row">
                                                                    <div class="col-6"></div>
                                                                    <div class="col-6">
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                Invoice Amount:
                                                                            </div>
                                                                            <div class="col-2"></div>
                                                                            <div class="col-4">
                                                                            <span>
                                                                <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedAllItemTotal }}
                                                            </span>
                                                                            </div>
                                                                        </div>
                                                                        <div v-if="enDis==1">
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    <label for="">@{{ disLabel }} : </label>
                                                                                    {{--<label for="" > %</label>--}}
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label for="" v-if="disType=='amount'">Rs. </label>
                                                                                    <label class="badge badge-pill badge-success-light" for="" v-if="disType=='percentage'">@{{ disQty }} %</label>
                                                                                    {{--<label for="" > %</label>--}}
                                                                                </div>
                                                                                <div class="col-4">
                                                                                    <i class="fa fa-inr" aria-hidden="true"></i>@{{ computedDiscountAmount }}
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    After Discount :
                                                                                </div>
                                                                                <div class="col-2"> </div>
                                                                                <div class="col-4">
                                                                                    <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedDiscountAllItemTotal }}
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div v-if="enTax==1">
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    Tax :
                                                                                </div>
                                                                                <div class="col-2">
                                                                                    <label class="badge badge-pill badge-success-light">aa50%</label>
                                                                                </div>
                                                                                <div class="col-4">
                                                                                    <i class="fa fa-inr" aria-hidden="true"></i>+ @{{ computedTaxAmount }}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                Payable Amount :
                                                                            </div>
                                                                            <div class="col-2"></div>
                                                                            <div class="col-4">
                                                                                <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                {{--<div align="right">
                                                                    INvoice Amount :
                                                                    <span><i class="fa fa-inr" aria-hidden="true"></i> @{{ computedAllItemTotal }}
                                                                    </span>
                                                                </div>
                                                                <div align="right">
                                                                    <div v-if="enTax==1">
                                                                        Tax : @{{ computedTaxAmount }}
                                                                    </div>
                                                                </div>
                                                                <div align="right">
                                                                    <div v-if="enDis==1">
                                                                        <div>
                                                                            After Discount : @{{ computedDiscountAllItemTotal }}
                                                                        </div>
                                                                        <div>
                                                                            Discount Amount : @{{ computedDiscountAmount }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div align="right">
                                                                    Grand Total : <i class="fa fa-inr" aria-hidden="true"></i> @{{ computedGrandTotal }}
                                                                </div>--}}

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
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <span>Enable Tax </span>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <input type="radio" name="enableTax" id="taxYes" v-model="enTax" value="1">
                                                                            <label for="taxYes">Yes</label>
                                                                            <input type="radio" name="enableTax" id="taxNo" v-model="enTax" value="0">
                                                                            <label for="taxNo">No</label>
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="enTax==1">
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
                                                                                        <i class="glyphicon glyphicon-trash" style="color: red;" @click="deleteTax( index )"></i>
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
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <span>Enable Discount </span>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <input type="radio" name="enableDiscount" id="disYesUpdate" v-model="enDis" value="1">
                                                                            <label for="disYesUpdate">Yes</label>
                                                                            <input type="radio" name="enableDiscount" id="disNoUpdate" v-model="enDis" value="0">
                                                                            <label for="disNoUpdate">No</label>
                                                                        </div>

                                                                        {{--<div v-if="enDis==1">
                                                                            <div>
                                                                                After Discount : @{{ computedDiscountAllItemTotal }}
                                                                            </div>
                                                                            <div>
                                                                                Discount Amount : @{{ computedDiscountAmount }}
                                                                            </div>
                                                                            <div>
                                                                                <div>
                                                                                    <input type="text" value="Discount Name" name="discount_name">
                                                                                </div>
                                                                                <div>
                                                                                    <input type="text" name="discount_qty" v-model="disQty" value="disQty" placeholder="Qty" style="width: 12%;">
                                                                                    <input type="radio" id="radio1" name="discountType" v-model="disType" value="amount">
                                                                                    <label for="radio1">Rs</label>
                                                                                    <input type="radio" id="radio2" name="discountType" v-model="disType" value="percentage">
                                                                                    <label for="radio2">%</label>

                                                                                </div>

                                                                            </div>
                                                                        </div>--}}


                                                                        <div v-if="enDis==1">
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    <input type="text" class="form-control" {{--value="Discount Name"--}} placeholder="Discount Name" name="discount_name" v-model="disLabel" style="margin-top: 2%">
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <div class="input-group">
                                                                                        <input type="text" class="form-control" name="discount_qty" value="disQty" placeholder="Qty" v-model="disQty" required>
                                                                                        <div class="input-group-append" style="height: 37px">
                                                                                            <select type="text" name="discountType" id="" class="form-control onlyNumeric"  v-model="disType">
                                                                                                <option name="discountType" value="amount">in INR</option>
                                                                                                <option name="discountType" value="percentage">in %</option>
                                                                                            </select>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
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
                                                        </div>
                                                    </div>
                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Update</button>
                                                            {{--                                                                                        <button type="submit" class="btn btn-primary" @click="submitFees">Update</button>--}}
                                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                            <input type="hidden" name="fees_id" v-model="feesId">
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>

                                        </div>
                                    </div>

                                @endif
                            @endcan
                        </div>
                    </div>
                    <!-- tavb 2 ends -->


                    <!-- tavb 3 starts -->
                    <div class="tab-pane m-t-10 fade" id="tab3">
                        <span style="font-size: 20px;">All Fees Type(s)</span>

                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newFeesTypeModal" style="margin-right: 2%">
                                        <i class="fs-6" data-feather="plus"></i> <div class="d-inline pt-1">Add New Fees Type</div>
                                    </button>
                                </div>
                            @endif
                        @endcan

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions" >
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Actions</th>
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
                                                        <a class="custom-btn edit full-screen btn" data-bs-toggle="modal" data-bs-target="#editFeesTypeModal{{Hashids::encode($singleFeesType->id)}}"><i data-feather="edit-3"></i></a>

                                                        <a class="custom-btn delete full-screen btn"><i class="deleteFeesType" data-feather="trash-2" data-content="{{Hashids::encode($singleFeesType->id)}}"></i></a>
                                                        <!-- update Modal -->
                                                        <div class="modal fade" id="editFeesTypeModal{{Hashids::encode($singleFeesType->id)}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <form action="{{route('update-fees-type')}}" method="post">
                                                                @csrf
                                                                @method('PATCH')
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black;">Update Fees Type</h5>
                                                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
                                                                                <label class="text-success form-label" for="fees_type{{Hashids::encode($singleFeesType->id)}}">Name</label>
                                                                                <input type="text" class="form-control" name="fees_type" id="fees_type{{Hashids::encode($singleFeesType->id)}}" value="{{$singleFeesType->fees_type}}" placeholder="Fees Type Name">
                                                                            </div>
                                                                        </div>
                                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                            <div class="modal-footer">
                                                                                <input type="hidden" name="feesTypeId" value="{{Hashids::encode($singleFeesType->id)}}">
                                                                                <button type="submit" class="btn btn-primary">Update</button>
                                                                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                            </div>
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
                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <!-- Modal -->
                                <div class="modal fade" id="newFeesTypeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <form action="{{route('save-fees-type')}}" method="post">
                                        @csrf
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black;">New Fees Type</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="fees_type">Name</label>
                                                        <input type="text" class="form-control" name="fees_type" id="fees_type" placeholder="Fees Type Name">
                                                    </div>
                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        @endcan
                    </div>
                    <!-- tab 3 ends -->


                    <!-- tavb 4 starts -->
                    <div class="tab-pane m-t-10 fade" id="tab4">
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <span style="color: black;font-size: 20px;">All Discount(s)</span>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    @can('finance-write')
                                        @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <button type="button" class="btn btn-primary btn-sm"  aria-hidden="true" data-bs-toggle="modal" data-bs-target="#newDiscountModal"><i class="fa fa-pencil-square-o" style="color: #bd22bd"></i>Add Discount</button>
                                            <a href="{{route('assign-student-discount')}}"><button type="button" class="btn btn-primary btn-sm">Assign Student</button></a>
                                        @endif
                                    @endcan
                                </div>
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                            <thead class="bg-secondary text-center">
                                            <tr>
                                                <td>sl</td>
                                                <td>Name</td>
                                                <td>Short Code</td>
                                                <td>Discount</td>
                                                <td>Actions</td>
                                            </tr>
                                            </thead>
                                            <tbody style="text-align: center">
                                            @foreach($allDiscount as $index=>$singleFeesDiscount)
                                                <tr id="acc{{Hashids::encode($singleFeesDiscount->id)}}">
                                                    <td>{{$index+1}}</td>
                                                    <td>{{$singleFeesDiscount->name}}</td>
                                                    <td>{{$singleFeesDiscount->short_code}}</td>
                                                    <td>
                                                        <span>{{$singleFeesDiscount->percentage}}</span>
                                                        <span>
                                                                    @if($singleFeesDiscount->type=="percentage")
                                                                %
                                                            @elseif($singleFeesDiscount->type=="amount")
                                                                INR
                                                            @else
                                                            @endif
                                                                </span>
                                                    </td>
                                                    <td>
                                                        {{--@if(!\App\Services\MyHelper::checkFeesTypeUsed($singleFeesDiscount->id))--}}
                                                        @can('finance-write')
                                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <a class="tooltip-toggle" data-tooltip="Edit" href="{{route('view-discount-student',[Hashids::encode($singleFeesDiscount->id)])}}"><i class="ti-pencil" style="color: #bd22bd"></i></a>&nbsp;
                                                                <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" data-bs-toggle="modal" data-bs-target="#editDiscountModal" style="color: #bd22bd" onclick="retrieveDiscountData('{{Hashids::encode($singleFeesDiscount->id)}}')"></i></a>&nbsp;
                                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteDiscount" style="color: red;" data-content="{{Hashids::encode($singleFeesDiscount->id)}}"></i></a>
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
                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Discount</h5>
                                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="fees_type">Name</label>
                                                            <input type="text" class="form-control" name="discount_name" id="" placeholder="Discount label">
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="fees_type">Short Code</label>
                                                            <input type="text" class="form-control" name="discount_short_code" id="" placeholder="Discount short code">
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="fees_type">Discount</label>
                                                            {{--                                                                    <input type="text" class="form-control" name="discount_percentage" id="" placeholder="Discount Percentage">--}}
                                                            <div class="input-group">
                                                                <input type="text" class="form-control onlyNumeric" name="discount_qty" value="" placeholder="Qty" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="discountType" id="" class="form-control">
                                                                        <option name="discountType" value="percentage">in %</option>
                                                                        <option name="discountType" value="amount">in INR</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal fade" id="editDiscountModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <form action="{{route('update-fees-discount')}}" method="post">
                                            @csrf
                                            @method("PATCH")
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Update Discount</h5>
                                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="discount_name_edit">Name</label>
                                                            <input type="text" class="form-control" name="discount_name" id="discount_name_edit" placeholder="Discount label">
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="discount_short_code_edit">Short Code</label>
                                                            <input type="text" class="form-control" name="discount_short_code" id="discount_short_code_edit" placeholder="Discount short code">
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="text-success form-label" for="discount_percentage_edit">Discount</label>
                                                            {{--                                                                    <input type="text" class="form-control" name="discount_percentage" id="discount_percentage_edit" placeholder="Discount Percentage">--}}
                                                            <div class="input-group">
                                                                <input type="text" class="form-control onlyNumeric" name="discount_qty" value="" placeholder="Qty" required id="discount_percentage_edit">
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="discountType" id="discount_type_edit" class="form-control">
                                                                        <option name="discountType" value="percentage">in %</option>
                                                                        <option name="discountType" value="amount">in INR</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <div class="modal-footer">
                                                            <input type="hidden" name="discount_id" id="discount_id_edit">
                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            @endcan
                        </div>
                    </div>
                    <!-- tab 4 ends -->
                    <div class="tab-pane m-t-10 fade" id="tab5">
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <span style="color: black;font-size: 20px;">Module Account</span>
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                            <thead class="bg-secondary text-center">
                                            <tr>
                                                <td>sl</td>
                                                <td>Module</td>
                                                <td>Account</td>
                                                <td>Fees</td>
                                                <td>Settings</td>
                                            </tr>
                                            </thead>
                                            <tbody style="text-align: center">
                                            <tr>
                                                <td>1</td>
                                                <td>Asset</td>
                                                @php $flag  =   false; @endphp
                                                @foreach($moduleAccFees as $sin)
                                                    @if($sin->module_name=="Asset")
                                                        <td>
                                                            <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Asset','account')">
                                                                <option value="" disabled selected>Select account</option>
                                                                @foreach($allAccounts as $index=>$singleAccount)
                                                                    <option value="{{Hashids::encode($singleAccount->id)}}" @if($singleAccount->id==$sin->account_id) selected @endif>{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Asset','fees')">
                                                                <option value="" disabled selected>Select Fees</option>
                                                                @foreach($allFinanceFees as $index=>$singleFee)
                                                                    <option value="{{Hashids::encode($singleFee->id)}}" @if($singleFee->id==$sin->fees_id) selected @endif>{{$singleFee->fees_name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        @php $flag  =   true; @endphp
                                                    @endif
                                                @endforeach
                                                @if(!$flag)
                                                    <td>
                                                        <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'asset','account')">
                                                            <option value="" disabled selected>Select account</option>
                                                            @foreach($allAccounts as $index=>$singleAccount)
                                                                <option value="{{Hashids::encode($singleAccount->id)}}">{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'asset','fees')">
                                                            <option value="" disabled selected>Select Fees</option>
                                                            @foreach($allFinanceFees as $index=>$singleFee)
                                                                <option value="{{Hashids::encode($singleFee->id)}}">{{$singleFee->fees_name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Cafeteria</td>
                                                @php $flag  =   false; @endphp
                                                @foreach($moduleAccFees as $sin)
                                                    @if($sin->module_name=="Cafeteria")
                                                        <td>
                                                            <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Cafeteria','account')">
                                                                <option value="" disabled selected>Select account</option>
                                                                @foreach($allAccounts as $index=>$singleAccount)
                                                                    <option value="{{Hashids::encode($singleAccount->id)}}" @if($singleAccount->id==$sin->account_id) selected @endif>{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Cafeteria','fees')">
                                                                <option value="" disabled selected>Select Fees</option>
                                                                @foreach($allFinanceFees as $index=>$singleFee)
                                                                    <option value="{{Hashids::encode($singleFee->id)}}" @if($singleFee->id==$sin->fees_id) selected @endif>{{$singleFee->fees_name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        @php $flag  =   true; @endphp
                                                    @endif
                                                @endforeach
                                                @if(!$flag)
                                                    <td>
                                                        <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Cafeteria','account')">
                                                            <option value="" disabled selected>Select account</option>
                                                            @foreach($allAccounts as $index=>$singleAccount)
                                                                <option value="{{Hashids::encode($singleAccount->id)}}">{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Cafeteria','fees')">
                                                            <option value="" disabled selected>Select Fees</option>
                                                            @foreach($allFinanceFees as $index=>$singleFee)
                                                                <option value="{{Hashids::encode($singleFee->id)}}">{{$singleFee->fees_name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>Hostel</td>
                                                @php $flag  =   false; @endphp
                                                @php $flag1  =   false; @endphp
                                                @foreach($moduleAccFees as $sin)
                                                    @if($sin->module_name=="Hostel")
                                                        @if($sin->merge==0)
                                                            @php $flag1  =   true; @endphp
                                                            <td>
                                                                <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Hostel','account')">
                                                                    <option value="" disabled selected>Select account</option>
                                                                    @foreach($allAccounts as $index=>$singleAccount)
                                                                        <option value="{{Hashids::encode($singleAccount->id)}}" @if($singleAccount->id==$sin->account_id) selected @endif>{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Hostel','fees')">
                                                                    <option value="" disabled selected>Select Fees</option>
                                                                    @foreach($allFinanceFees as $index=>$singleFee)
                                                                        <option value="{{Hashids::encode($singleFee->id)}}" @if($singleFee->id==$sin->fees_id) selected @endif>{{$singleFee->fees_name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>

                                                            @php $flag  =   true; @endphp
                                                        @else
                                                            <td>
                                                                Merge
                                                            </td>
                                                            <td></td>
                                                        @endif
                                                        <td width="1">
                                                            {{--<form action="{{route('generate-transport-fees')}}" method="post">
                                                                @csrf--}}

                                                                <div class="row">
                                                                    @if($sin->merge==0)
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <label for="maxFees" class="text-success form-label">No of fees [1-12]</label>
                                                                                <input
                                                                                    type="text" class="form-control" name="maxFees" id="maxFees" @keypress="isNumber($event)" onblur="ajaxSaveFunction(this)" value="{{$sin->nooffees}}" data-type="fees" data-fees="Hostel">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <label for="maxFeesInterval" class="text-success form-label">Fees Interval in Month(s) [0-12]</label>
                                                                                <input
                                                                                    type="text" class="form-control" name="maxFeesInterval" id="maxFeesInterval" @keypress="isNumber($event)" onblur="ajaxSaveFunction(this)" value="{{$sin->interval}}" data-type="interval" data-fees="Hostel">
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
{{--                                                                            <input type="submit" class="btn btn-primary" value="Regenerate">--}}
                                                                        </div>
                                                                    </div>
                                                                </div>
{{--                                                            </form>--}}

                                                        </td>
                                                    @endif
                                                @endforeach
                                                @if(!$flag)
                                                    @if($flag1)
                                                        <td>
                                                            <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Transport','account')">
                                                                <option value="" disabled selected>Select account</option>
                                                                @foreach($allAccounts as $index=>$singleAccount)
                                                                    <option value="{{Hashids::encode($singleAccount->id)}}">{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Transport','fees')">
                                                                <option value="" disabled selected>Select Fees</option>
                                                                @foreach($allFinanceFees as $index=>$singleFee)
                                                                    <option value="{{Hashids::encode($singleFee->id)}}">{{$singleFee->fees_name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td></td>
                                                    @else
                                                    @endif
                                                @else


                                                @endif
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>Library</td>
                                                @php $flag  =   false; @endphp
                                                @foreach($moduleAccFees as $sin)
                                                    @if($sin->module_name=="Library")
                                                        <td>
                                                            <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Library','account')">
                                                                <option value="" disabled selected>Select account</option>
                                                                @foreach($allAccounts as $index=>$singleAccount)
                                                                    <option value="{{Hashids::encode($singleAccount->id)}}" @if($singleAccount->id==$sin->account_id) selected @endif>{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Library','fees')">
                                                                <option value="" disabled selected>Select Fees</option>
                                                                @foreach($allFinanceFees as $index=>$singleFee)
                                                                    <option value="{{Hashids::encode($singleFee->id)}}" @if($singleFee->id==$sin->fees_id) selected @endif>{{$singleFee->fees_name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        @php $flag  =   true; @endphp
                                                    @endif
                                                @endforeach
                                                @if(!$flag)
                                                    <td>
                                                        <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Library','account')">
                                                            <option value="" disabled selected>Select account</option>
                                                            @foreach($allAccounts as $index=>$singleAccount)
                                                                <option value="{{Hashids::encode($singleAccount->id)}}">{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Library','fees')">
                                                            <option value="" disabled selected>Select Fees</option>
                                                            @foreach($allFinanceFees as $index=>$singleFee)
                                                                <option value="{{Hashids::encode($singleFee->id)}}">{{$singleFee->fees_name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td>Transport</td>
                                                @php $flag  =   false; @endphp
                                                @php $flag1  =   false; @endphp
                                                @foreach($moduleAccFees as $sin)
                                                    @if($sin->module_name=="Transport")
                                                        @if($sin->merge==0)
                                                            @php $flag1  =   true; @endphp
                                                            <td>
                                                                <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Transport','account')">
                                                                    <option value="" disabled selected>Select account</option>
                                                                    @foreach($allAccounts as $index=>$singleAccount)
                                                                        <option value="{{Hashids::encode($singleAccount->id)}}" @if($singleAccount->id==$sin->account_id) selected @endif>{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Transport','fees')">
                                                                    <option value="" disabled selected>Select Fees</option>
                                                                    @foreach($allFinanceFees as $index=>$singleFee)
                                                                        <option value="{{Hashids::encode($singleFee->id)}}" @if($singleFee->id==$sin->fees_id) selected @endif>{{$singleFee->fees_name}}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span><br>if null different invoices under different fees<br>
                                                                    if not null different invoices under this fees
                                                                </span>
                                                            </td>

                                                            @php $flag  =   true; @endphp
                                                        @else
                                                            <td>
                                                                Merge
                                                            </td>
                                                            <td></td>
                                                        @endif
                                                            <td width="1">
                                                                <form action="{{route('generate-transport-fees')}}" method="post">
                                                                    @csrf

                                                                    <div class="row">
                                                                        @if($sin->merge==0)
                                                                            <div class="col-md-12">
                                                                                <div class="form-group">
                                                                                    <label for="maxFees" class="text-success form-label">No of fees [1-12]</label>
                                                                                    <input
                                                                                        type="text" class="form-control" name="maxFees" id="maxFees" @keypress="isNumber($event)" onblur="ajaxSaveFunction(this)" value="{{$sin->nooffees}}" data-type="fees" data-fees="Transport">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12">
                                                                                <div class="form-group">
                                                                                    <label for="maxFeesInterval" class="text-success form-label">Fees Interval in Month(s) [0-12]</label>
                                                                                    <input
                                                                                        type="text" class="form-control" name="maxFeesInterval" id="maxFeesInterval" @keypress="isNumber($event)" onblur="ajaxSaveFunction(this)" value="{{$sin->interval}}" data-type="interval" data-fees="Transport">
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <input type="submit" class="btn btn-primary" value="Regenerate">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            </td>
                                                    @endif
                                                @endforeach
                                                @if(!$flag)
                                                    @if($flag1)
                                                        <td>
                                                            <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Transport','account')">
                                                                <option value="" disabled selected>Select account</option>
                                                                @foreach($allAccounts as $index=>$singleAccount)
                                                                    <option value="{{Hashids::encode($singleAccount->id)}}">{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Transport','fees')">
                                                                <option value="" disabled selected>Select Fees</option>
                                                                @foreach($allFinanceFees as $index=>$singleFee)
                                                                    <option value="{{Hashids::encode($singleFee->id)}}">{{$singleFee->fees_name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td></td>
                                                    @else
                                                    @endif
                                                @else


                                                @endif
                                                {{--@if(!$flag)
                                                    @if(!$flag1)
                                                        <td>
                                                            <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'Transport','account')">
                                                                <option value="" disabled selected>Select account</option>
                                                                @foreach($allAccounts as $index=>$singleAccount)
                                                                    <option value="{{Hashids::encode($singleAccount->id)}}">{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'Transport','fees')">
                                                                <option value="" disabled selected>Select Fees</option>
                                                                @foreach($allFinanceFees as $index=>$singleFee)
                                                                    <option value="{{Hashids::encode($singleFee->id)}}">{{$singleFee->fees_name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td></td>
                                                    @endif
                                                @endif--}}

                                            </tr>
                                            <tr>
                                                <td>6</td>
                                                <td>InvoiceFine</td>
                                                @php $flag  =   false; @endphp
                                                @foreach($moduleAccFees as $sin)
                                                    @if($sin->module_name=="InvoiceFine")
                                                        <td>
                                                            <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'InvoiceFine','account')">
                                                                <option value="" disabled selected>Select account</option>
                                                                @foreach($allAccounts as $index=>$singleAccount)
                                                                    <option value="{{Hashids::encode($singleAccount->id)}}" @if($singleAccount->id==$sin->account_id) selected @endif>{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'InvoiceFine','fees')">
                                                                <option value="" disabled selected>Select Fees</option>
                                                                @foreach($allFinanceFees as $index=>$singleFee)
                                                                    <option value="{{Hashids::encode($singleFee->id)}}" @if($singleFee->id==$sin->fees_id) selected @endif>{{$singleFee->fees_name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        @php $flag  =   true; @endphp
                                                    @endif
                                                @endforeach
                                                @if(!$flag)
                                                    <td>
                                                        <select name="assetAccount" id="" class="select2" style="width:100%" onchange="updateModule(this,'InvoiceFine','account')">
                                                            <option value="" disabled selected>Select account</option>
                                                            @foreach($allAccounts as $index=>$singleAccount)
                                                                <option value="{{Hashids::encode($singleAccount->id)}}">{{$singleAccount->account_name}}[{{$singleAccount->account_number}}]</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select name="assetFees" id="" class="select2" style="width:100%" onchange="updateModule(this,'InvoiceFine','fees')">
                                                            <option value="" disabled selected>Select Fees</option>
                                                            @foreach($allFinanceFees as $index=>$singleFee)
                                                                <option value="{{Hashids::encode($singleFee->id)}}">{{$singleFee->fees_name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                @endif
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane m-t-10 fade" id="tab6">
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <span style="color: black;font-size: 20px;">Invoice Fine</span>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <span style="color: red">Late Fine will be calculated from Due Date</span>
                                    @can('finance-write')
                                        @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <button type="button" class="btn btn-primary btn-sm"  aria-hidden="true" data-bs-toggle="modal" data-bs-target="#newFineRuleModal"><i class="fa fa-pencil-square-o" style="color: #bd22bd"></i>New Fine Rule</button>
                                        @endif
                                    @endcan
                                </div>
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                            <thead class="bg-secondary text-center">
                                            <tr>
                                                <td>sl</td>
                                                <td>Name</td>
                                                <td>Fine Range</td>
                                                <td>Actions</td>
                                            </tr>
                                            </thead>
                                            <tbody style="text-align: center">
                                            @foreach($allLateFee as $index=>$singleLateFee)
                                                <tr id="fine{{Hashids::encode($singleLateFee->id)}}">
                                                    <td>{{$index+1}}</td>
                                                    <td>{{$singleLateFee->name}}</td>
                                                    <td>
                                                        @foreach($allLateFeeRules as $rule)
                                                            @if($rule->late_fees_id==$singleLateFee->id)
                                                                <p>{{$rule->start}}-{{$rule->end}} days : fine @if($rule->type=="amount") &nbsp;&nbsp; ₹&nbsp;&nbsp;  @endif{{$rule->qty}} per {{$rule->interval}} day(s) @if($rule->type=="percentage") &nbsp;&nbsp;%&nbsp;&nbsp; @endif</p>
                                                            @endif
                                                        @endforeach

                                                    </td>
                                                    <td>
                                                        @can('finance-write')
                                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteFine" style="color: red;" data-content="{{Hashids::encode($singleLateFee->id)}}"></i></a>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                </tr>

                                            @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                <div class="modal fade" id="newFineRuleModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <form action="{{route('save-late-fine')}}" method="post">
                                        @csrf
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Fine Rule</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="fees_type">Name</label>
                                                        <input type="text" class="form-control" name="fine_name" id="" placeholder="Fine Name">
                                                    </div>
                                                    <div id="fineRule">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="fees_type">Day Start</label>
                                                                    <input type="text" class="form-control onlyNumeric" name="start[]" id="" placeholder="1">
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="fees_type">Day End</label>
                                                                    <input type="text" class="form-control onlyNumeric" name="end[]" id="" placeholder="10">
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="fees_type">Interval</label>
                                                                    <input type="text" class="form-control onlyNumeric" name="interval[]" id="" placeholder="7">
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="fees_type">Fine</label>
                                                                    <div class="input-group">
                                                                        <input type="text" class="form-control onlyNumeric" name="qty[]" value="" placeholder="12" required>
                                                                        <div class="input-group-append" style="height: 37px">
                                                                            <select type="text" name="type[]" id="" class="form-control">
                                                                                <option value="percentage">in %</option>
                                                                                <option selected value="amount">in INR</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <span class="badge badge-primary" id="newSet"> + Add New Rule</span>

                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        @endcan
                    </div>

                    <div class="tab-pane m-t-10 fade" id="sessionRange">
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <span style="color: black;font-size: 20px;">Session Range</span>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="form-check form-check-inline">
                                        <input class="filled-in chk-col-primary checkInvoiceGroup" type="checkbox" id="invoice_group" name="invoice_group" value="1"  @if($FinanceSetting) @if($FinanceSetting->invoice_group ==  1) checked  @endif @endif>
                                        <label class="form-check-label" for="invoice_group"></label>
                                    </div>
                                    @can('finance-write')
                                        @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <button type="button" class="btn btn-primary btn-sm"  aria-hidden="true" data-bs-toggle="modal" data-bs-target="#newRangeModal"><i class="fa fa-pencil-square-o" style="color: #bd22bd"></i>New Range</button>
                                        @endif
                                    @endcan
                                </div>
                                <div class="box-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                            <thead class="bg-secondary text-center">
                                            <tr>
                                                <td>sl</td>
                                                <td>Name</td>
                                                <td>Date Range</td>
                                                <td>Partial</td>
                                                <td>Actions</td>
                                            </tr>
                                            </thead>
                                            <tbody style="text-align: center">
                                            @foreach($allSessionRange as $index=>$singleRange)
                                                <tr id="range{{$singleRange->id}}">
                                                    <td>{{$index+1}}</td>
                                                    <td>{{$singleRange->name}}</td>
                                                    <td>
                                                        {{\Carbon\Carbon::parse($singleRange->start_date)->format('d M Y')}} to {{\Carbon\Carbon::parse($singleRange->end_date)->format('d M Y')}}

                                                    </td>
                                                    <td>
                                                        @if($singleRange->partial==1)
                                                            Yes
                                                        @else
                                                            No
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @can('finance-write')
                                                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: red;" onclick="ajaxDeleteFeeRange({{$singleRange->id}})"></i></a>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                <div class="modal fade" id="newFineRuleModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <form action="{{route('save-late-fine')}}" method="post">
                                        @csrf
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Fine Rule</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="fees_type">Name</label>
                                                        <input type="text" class="form-control" name="fine_name" id="" placeholder="Fine Name">
                                                    </div>
                                                    <div id="fineRule">
                                                        <div class="row">
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="fees_type">Day Start</label>
                                                                    <input type="text" class="form-control onlyNumeric" name="start[]" id="" placeholder="1">
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="fees_type">Day End</label>
                                                                    <input type="text" class="form-control onlyNumeric" name="end[]" id="" placeholder="10">
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="fees_type">Interval</label>
                                                                    <input type="text" class="form-control onlyNumeric" name="interval[]" id="" placeholder="7">
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="form-group">
                                                                    <label class="text-success form-label" for="fees_type">Fine</label>
                                                                    <div class="input-group">
                                                                        <input type="text" class="form-control onlyNumeric" name="qty[]" value="" placeholder="12" required>
                                                                        <div class="input-group-append" style="height: 37px">
                                                                            <select type="text" name="type[]" id="" class="form-control">
                                                                                <option value="percentage">in %</option>
                                                                                <option selected value="amount">in INR</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <span class="badge badge-primary" id="newSet"> + Add New Rule</span>

                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="modal fade" id="newRangeModal" style="margin-top: 5%" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <form action="{{route('save-session-range')}}" method="post">
                                        @csrf
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Range</h5>
                                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="fees_type">Name</label>
                                                        <input type="text" class="form-control" name="name" id="" placeholder="Range Name">
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="fees_type" id="partial">Partial</label>
                                                        <select name="partial" id="" class="form-control">
                                                            <option value="0">No</option>
                                                            <option value="1">yes</option>
                                                        </select>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="form-group">
                                                                <label for="start_date">Start Date</label>
                                                                <input type="date" name="start_date" id="start_date" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-group">
                                                                <label for="end_date">End Date</label>
                                                                <input type="date" name="end_date" id="end_date" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        @endcan
                    </div>

                    <div class="tab-pane m-t-10 fade" id="FinanceSetting">
                        <div class="box-body">
                            <form action="{{route('save-payment-gateway')}}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="clas">Transaction id unique</label>
                                            <select name="transaction_id_unique" required class="form-control select2" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                <option value="1" @if($FinanceSetting) @if($FinanceSetting->transaction_id_unique==1) selected @endif @endif>Yes</option>
                                                <option value="0" @if($FinanceSetting) @if($FinanceSetting->transaction_id_unique==0) selected @endif @endif>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="clas">Double_invoice</label>
                                            <select name="double_invoice" required class="form-control select2" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                <option value="1" @if($FinanceSetting) @if($FinanceSetting->double_invoice==1) selected @endif @endif>Yes</option>
                                                <option value="0" @if($FinanceSetting) @if($FinanceSetting->double_invoice==0) selected @endif @endif>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="clas">Payment gateway</label>
                                            <select name="payment_gateway" required class="form-control select2" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                <option value="n/a" @if($FinanceSetting) @if($FinanceSetting->payment_gateway=="n/a") selected @endif @endif>N/A</option>
                                                <option value="atom" @if($FinanceSetting) @if($FinanceSetting->payment_gateway=="atom") selected @endif @endif>Atom</option>
                                                <option value="billdesk" @if($FinanceSetting) @if($FinanceSetting->payment_gateway=="billdesk") selected @endif @endif>Billdesk</option>
                                                <option value="federal" @if($FinanceSetting) @if($FinanceSetting->payment_gateway=="federal") selected @endif @endif>Federal</option>
                                                <option value="easebuzz" @if($FinanceSetting) @if($FinanceSetting->payment_gateway=="easebuzz") selected @endif @endif>EaseBuzz</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="clas">Online Payment</label>
                                            <select name="online_payment" required class="form-control select2" style="width: 100%">
                                                <option value="" selected disabled hidden>Select</option>
                                                <option value="1" @if($FinanceSetting) @if($FinanceSetting->online_payment==1) selected @endif @endif>Yes</option>
                                                <option value="0" @if($FinanceSetting) @if($FinanceSetting->online_payment==0) selected @endif @endif>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group">
                                            <button class="btn btn-primary" style="margin-top: 10%">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>
        function retrieveDiscountData(dId) {
            $.ajax({
                method: "get",
                url: "{{route('get-fees-discount-details')}}",
                dataType: "json",
                data: {
                    discount_id: dId,
                    "_token": "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    if (response.status === "success") {
                        console.log("success");
                        $('#discount_name_edit').val(response.data.name);
                        $('#discount_short_code_edit').val(response.data.short_code);
                        $('#discount_percentage_edit').val(response.data.percentage);
                        $('#discount_type_edit').val(response.data.type).change();
                        $('#discount_id_edit').val(dId);
                    } else if (response.status === "error") {
                        $('#editDiscountModal').modal('hide');
                        Swal.fire("Error", response.message + " :)", "error");
                    } else {
                        $('#editDiscountModal').modal('hide');
                        Swal.fire("Error", response.message + " :)", "error");
                    }
                },
                error: function () {
                    Swal.fire("Error", "Error in deleting :)", "error");
                }
            });
        }

        function updateModule(that,module,type){
            console.log(module,type,$(that).val());
            let myVal    =   $(that).val();
            axios({
                method   : 'patch',
                url      : '{{route('update-finance-module-account-fees')}}',
                data   : {
                    module    :   module,
                    type    :   type,
                    myVal :   myVal,
                },
            })
                .then(function (response) {
                    if (response.data.status=="success"){

                    }
                    else {
                        alert(response.data.message);
                    }

                })
                .catch(function (error) {
                    console.log(error);
                });
        }

        function deleteRuleSet(rsId) {
            var c   =  confirm('Do you want to delete ? ');
            if (c===true){
                $('#ruleSet'+rsId).remove();
            }
        }

        $(function () {
            $(".onlyNumeric").keypress(function (e) {
                if ((e.which != 8) && (e.which !=	46) && (e.which < 48 || e.which > 57)) {
                    return false;
                }
            });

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

                Swal.fire({
                        title               :   "Are you sure?",
                        text                :   "You will not be able to recover this!",
                        type                :   "warning",
                        showCancelButton    :   true,
                        confirmButtonClass  :   "btn-danger",
                        confirmButtonText   :   "Yes, delete it!",
                        cancelButtonText    :   "No, cancel plx!",
                        closeOnConfirm      :   false,
                        closeOnCancel       :   false
                }).then((result) => {
                    if (result.isConfirmed) {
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
                                        Swal.fire("Deleted!", "Account has been deleted.", "success");
                                        $('#acc'+accId).remove();
                                    }
                                    else if (response.status==="fail"){
                                        Swal.fire("Error", response.message+" :)", "error");
                                    }
                                },
                                error: function () {
                                    Swal.fire("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            Swal.fire("Cancelled", "Your data is safe :)", "error");
                        }
                    });
            });

            //account end

            //fees type start
            $('.deleteFeesType').click(function () {
                var feesType  =  $(this).attr('data-content');
                console.log(feesType);

                Swal.fire({
                        title               :   "Are you sure?",
                        text                :   "You will not be able to recover this!",
                        type                :   "warning",
                        showCancelButton    :   true,
                        confirmButtonClass  :   "btn-danger",
                        confirmButtonText   :   "Yes, delete it!",
                        cancelButtonText    :   "No, cancel plx!",
                        closeOnConfirm      :   false,
                        closeOnCancel       :   false
                }).then((result) => {
                    if (result.isConfirmed) {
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
                                        Swal.fire("Deleted!", "Fees Type has been deleted.", "success");
                                        $('#acc'+feesType).remove();
                                    }
                                    else if (response.status==="fail"){
                                        Swal.fire("Error", response.message+" :)", "error");
                                    }
                                },
                                error: function () {
                                    Swal.fire("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            Swal.fire("Cancelled", "Your data is safe :)", "error");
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
                    disLabel       :  "",
                    disQty       :  0,
                    disType      :  'amount',
                    account_name    :   "",
                    fine_name    :   "",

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
                                console.log(response.data.payerType);
                                $('#editPayer').select2();
                                $('#editPayer').empty();

                                if(response.data.payerType==1){
                                    $.each(response.data.allPayers, function (index, Obj) {
                                        $('#editPayer').append('<option value="' + Obj.id + '">' + Obj.class_name + '</option>')

                                    });
                                }
                                else if(response.data.payerType==2) {
                                    $.each(response.data.allPayers, function (index, Obj) {
                                        $('#editPayer').append('<option value="' + Obj.id + '">' + Obj.name + '</option>')
                                    });
                                }
                                else if(response.data.payerType==3) {
                                    $.each(response.data.allPayers, function (index, Obj) {
                                        $('#editPayer').append('<option value="' + Obj.id + '">' + Obj.first_name +' '+ Obj.middle_name +' '+ Obj.last_name +' '+ (Obj.id_no) + '</option>')
                                    });
                                }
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

                    retrieveFeesAccountFineDetail(fId){
                        console.log(editApp.account_name);
                        this.feesId=fId;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-fees-account-fine-detail')}}',
                            params   : {
                                feesId  :  fId,
                            },
                        })
                            .then(function (response) {
                                editApp.account_name     =   response.data.data.account_id;
                                editApp.fine_name         =   response.data.data.late_fee_id;
                                // console.log(editApp.account_name,response.data.data);

                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    deleteFeesPayers(FId){
                        console.log(FId);
                        let r = confirm("Do you want to Delete");
                        if (r === true) {
                            $.ajax({
                                method   : "DELETE",
                                url      : "{{route('delete-fees-payers')}}",
                                dataType : "json",
                                data: {
                                    FId       :     FId,
                                    "_token"  :     "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("beforeSend")
                                },
                                success: function (response) {
                                    if (response.status==="success"){
                                        alert(response.message);
                                        location.reload();
                                    }
                                    else if (response.status==="error"){
                                        alert(response.message);
                                    }
                                    else if (response.status==="errors"){
                                        alert($.each(response.errors,function (k,v) {
                                            v;
                                        }));
                                    }
                                    else{}
                                },
                                error: function () {
                                    console.log("error")
                                }
                            })
                        }
                    }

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
                                'cus_dis'   :   0,
                            }],
                            itemTotal    :  0,
                            subTotal     :  0,
                            disQty       :  0,
                            disType      :  'amount',
                            disLabel     :  "Discount",

                            allTax       :  [],
                            payerType    :  1,
                            searchValue  :  '',

                            allPayers   :   [],
                            linkFin     :   0,
                            enDis       :   0,
                            enTax       :   0,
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
                                'cus_dis'      :  0,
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
                                    if(this.disType=="amount"){
                                        subTotal += parseInt(sinItem['cus_dis']);
                                    }
                                    else if (this.disType=="percentage"){
                                        if(this.disQty>100){
                                            alert('Percentage cant be greater then 100%');
                                            //this.disType = 'amount';
                                        }
                                        else {
                                            subTotal += ((sinItem['cus_dis']/100)*(sinItem['rate'] * sinItem['qty']));
                                        }
                                    }
                                    // subTotal += sinItem['rate'] * sinItem['qty'];
                                });
                                /*if(this.disType=="amount"){
                                    return "- "+this.disQty;
                                }
                                else if (this.disType=="percentage"){
                                    if(this.disQty>100){
                                        alert('Percentage cant be greater then 100%');
                                        //this.disType = 'amount';
                                    }
                                    else {
                                        return "- "+subTotal*(this.disQty/100).toFixed(2);;
                                    }
                                }*/
                                return subTotal;
                            }
                            else {
                                return 0;
                            }
                        },

                        computedDiscountAllItemTotal(){
                            let subTotal  = 0;
                            this.allLineItem.forEach((sinItem, index) => {
                                if (this.enDis==1){
                                    if(this.disType=="amount"){
                                        subTotal += sinItem['rate'] * sinItem['qty'] - sinItem['cus_dis'];
                                    }
                                    else if (this.disType=="percentage"){
                                        if(this.disQty>100){
                                            //alert('Percentage cant be greater then 100%');
                                            //this.disType = 'amount';
                                        }
                                        else {
                                            subTotal += (sinItem['rate'] * sinItem['qty']) - ((sinItem['cus_dis']/100)*(sinItem['rate'] * sinItem['qty']));
                                        }
                                    }
                                }
                                else {
                                    //return subTotal;
                                }
                                // subTotal += sinItem['rate'] * sinItem['qty'];
                            });
                           /* if (this.enDis==1){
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
                            }*/
                            return subTotal;
                        },

                        computedAllItemTotal(){
                            let subTotal  = 0;
                            this.allLineItem.forEach((sinItem, index) => {
                                subTotal += sinItem['rate'] * sinItem['qty'];
                                /*if (this.enDis==1) {
                                    if(this.disType=="amount"){
                                        subTotal += sinItem['rate'] * sinItem['qty'] - sinItem['cus_dis'];
                                    }
                                    else if (this.disType=="percentage") {
                                        if (sinItem['cus_dis']>0) {
                                            subTotal += (sinItem['rate'] * sinItem['qty']) - (sinItem['cus_dis']/100*(sinItem['rate'] * sinItem['qty']));
                                        }
                                        else{
                                            subTotal += (sinItem['rate'] * sinItem['qty']);
                                        }
                                    }
                                }
                                else {
                                    subTotal += sinItem['rate'] * sinItem['qty'];
                                }*/
                            });
                            return subTotal;
                        },

                        computeTaxAllPer(){
                            let totTaxPer   =   0;
                            if (this.enTax==1){
                                this.allTax.forEach((singleTax, index) => {
                                    totTaxPer += parseInt(singleTax['tax_rate']);
                                });
                            }
                            return totTaxPer;
                        },

                        computeCusDiscountTotal(){
                            if (this.enDis===1) {
                                let subTotal  = 0;
                                let enNum   =   0
                                this.allLineItem.forEach((sinItem, index) => {
                                    subTotal += parseInt(sinItem['cus_dis']);
                                    if(parseInt(sinItem['cus_dis'])>0){
                                        enNum++;
                                    }
                                });
                                if(this.disType==="amount"){
                                    return subTotal;
                                }
                                else if (this.disType==="percentage"){
                                    return  subTotal/enNum;
                                }
                            }
                            else{
                                return 0;
                            }
                        }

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
                let fees_id = $(this).attr('data-content');
                console.log(fees_id);

                Swal.fire({
                        title: "Are you sure?",
                        text: "You will not be able to recover this!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Yes, delete it!",
                        cancelButtonText: "No, cancel plx!",
                        closeOnConfirm: false,
                        closeOnCancel: false
                }).then((result) => {
                    if (result.isConfirmed) {
                            $.ajax({
                                method: "DELETE",
                                url: "{{route('delete-finance-fees')}}",
                                dataType: "json",
                                data: {
                                    fees_id: fees_id,
                                    "_token": "{{ csrf_token() }}",
                                },
                                beforeSend: function () {
                                    console.log("before")
                                },
                                success: function (response) {
                                    if (response.status === "success") {
                                        console.log("success");
                                        Swal.fire("Deleted!", response.message, "success");
                                        $('#fees' + fees_id).remove();
                                    } else if (response.status === "error") {
                                        Swal.fire("Error", response.message + " :)", "error");
                                    }
                                },
                                error: function () {
                                    Swal.fire("Error", "Error in deleting :)", "error");
                                }
                            });
                        } else {
                            Swal.fire("Cancelled", "Your data is safe :)", "error");
                        }
                    });
            })

            $('#recurring_fees').change(function () {
                let typename = $(this).find(':selected').data('typename')
                if (typename == "yes") {
                    // $('#div_admission_type').prop('hidden', false)
                    $('#div_admission_type_monthly_recuring').prop('hidden', false)
                    $('#maxFees').val(1)
                    $('#maxFeesInterval').val(1)
                } else if (typename == "no") {
                    // $('#div_admission_type_monthly').prop('hidden', true)
                    $('#div_admission_type_monthly_recuring').prop('hidden', true)
                    $('#maxFees').val(null)
                    $('#maxFeesInterval').val(null)
                } else {
                    // $('#div_admission_type').prop('hidden', true)
                    $('#div_admission_type_monthly').prop('hidden', true)
                    $('#maxFees').val(null)
                    $('#maxFeesInterval').val(null)
                }
                // console.log(typename)
            });

            $('.deleteDiscount').click(function () {
                var discount_id = $(this).attr('data-content');
                console.log(discount_id);

                Swal.fire({
                    title: "Are you sure?",
                    text: "You will not be able to recover this!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "No, cancel plx!",
                    closeOnConfirm: false,
                    closeOnCancel: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            method: "DELETE",
                            url: "{{route('delete-fees-discount')}}",
                            dataType: "json",
                            data: {
                                discount_id: discount_id,
                                "_token": "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response) {
                                if (response.status === "success") {
                                    console.log("success");
                                    Swal.fire("Deleted!", "Discount has been deleted.", "success");
                                    $('#discount' + discount_id).remove();
                                } else if (response.status === "error") {
                                    Swal.fire("Error", response.message + " :)", "error");
                                } else {
                                    Swal.fire("Error", response.message + " :)", "error");
                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                        Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });
            });

            $('.deleteFine').click(function () {
                let fine_id = $(this).attr('data-content');
                console.log(fine_id);

                Swal.fire({
                    title: "Are you sure?",
                    text: "You will not be able to recover this!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "No, cancel plx!",
                    closeOnConfirm: false,
                    closeOnCancel: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            method: "DELETE",
                            url: "{{route('delete-fine')}}",
                            dataType: "json",
                            data: {
                                fine_id: fine_id,
                                "_token": "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response) {
                                if (response.status === "success") {
                                    console.log("success");
                                    Swal.fire("Deleted!",  response.message , "success");
                                    $('#fine' + fine_id).remove();
                                } else if (response.status === "error") {
                                    Swal.fire("Error", response.message + " :)", "error");
                                } else {
                                    Swal.fire("Error", response.message + " :)", "error");
                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                        Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });
            });

            var code=1;
            $('#newSet').click(function () {
                code++;
                $('#fineRule').append(
                '<div class="row" id="ruleSet'+code+'">'+
                    '<div class="col-2">'+
                        '<div class="form-group">'+
                        '<label class="text-success form-label" for="fees_type">Day Start</label>'+
                        '<input type="text" class="form-control onlyNumeric" name="start[]" id="" placeholder="1">'+
                        '</div>'+
                        '</div>'+
                        '<div class="col-2">'+
                        '<div class="form-group">'+
                        '<label class="text-success form-label" for="fees_type">Day End</label>'+
                        '<input type="text" class="form-control onlyNumeric" name="end[]" id="" placeholder="10">'+
                        '</div>'+
                        '</div>'+
                        '<div class="col-2">'+
                        '<div class="form-group">'+
                        '<label class="text-success form-label" for="fees_type">Interval</label>'+
                        '<input type="text" class="form-control onlyNumeric" name="interval[]" id="" placeholder="7">'+
                        '</div>'+
                        '</div>'+
                        '<div class="col-4">'+
                        '<div class="form-group">'+
                        '<label class="text-success form-label" for="fees_type">Fine</label>'+
                        '<div class="input-group">'+
                        '<input type="text" class="form-control onlyNumeric" name="qty[]" value="" placeholder="12" required>'+
                        '<div class="input-group-append" style="height: 37px">'+
                        '<select type="text" name="type[]" id="" class="form-control">'+
                        '<option value="percentage">in %</option>'+
                        '<option selected value="amount">in INR</option>'+
                        '</select>'+
                        '</div>'+
                        '</div>'+
                        '</div>'+
                        '</div>'+
                        '<div class="col-2">'+
                    '<div class="form-group">'+
                        '<i class="fa fa-trash" style="color: red" onclick="deleteRuleSet('+code+')"></i>'+
                        '</div>'+
                        '</div>'+
                '</div>'

                );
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
                        dom: '<B>lfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                }
            }
            catch (err){
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }

        });

        function ajaxSaveFunction(that) {
                var val = $(that).val();
                var type = $(that).data('type');
                var fees = $(that).data('fees');
            console.log(val, type);
                $.ajax({
                    method: "PUT",
                    url: "{{route('module-account-value-update')}}",
                    dataType: "json",
                    data: {
                        val: val,
                        type: type,
                        fees: fees,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("successfully");
                        console.log(response);
                        $("#message").html("");
                        $("#message").fadeIn();
                        $("#message").html(label_name + " Update Successfull");
                        $("#message").fadeOut(3000);
                    },
                    error: function () {
                        console.log("error");
                    }
                })

        }

        function ajaxDeleteFeeRange(feeID) {
            let r = confirm("Do you want to delete");
            if (r === true) {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('fee-range-delete')}}",
                    dataType : "json",
                    data: {
                        fee_range_id  :     feeID,
                        "_token"  :     "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            alert(response.message);
                            $('#range' + feeID).remove();
                        }
                        else if (response.status==="error"){
                            alert(response.message);
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        $('.checkInvoiceGroup').on('click', function () {
            var invoice_group     =  $("#invoice_group").is(':checked', function(){
                $("#invoice_group").attr('value', '1');
            });


            console.log(invoice_group);


            axios({
                method  : 'patch',
                url     : "{{route("save-invoice_group")}}",
                data  : {
                    invoice_group :   invoice_group,
                },
            })
                .then(function (response) {
                })
                .catch(function (error) {

                });
        });
    </script>
@endsection

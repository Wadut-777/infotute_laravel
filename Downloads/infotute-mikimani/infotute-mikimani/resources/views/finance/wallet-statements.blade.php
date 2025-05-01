@extends('layouts_new.master')
@section('title')
    Wallet Statement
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
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/collect Fees.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Wallet Statements</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Wallet Statements</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="form-group">

                    <div class="row">
                        <div  class="col-md-6">
                        <label class="text-success form-label" for="">Wallet
                            <img src="{{asset("/new_UI/images/wallet.png")}}" style="width: 30px">
                        </label>
                            <span class="badge badge-pill badge-success"><i class="fa fa-inr" aria-hidden="true"></i> {{$rem_amt}} </span>
                        </div>
                        <div align="right" class="col-md-6">
                            <span class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#walletCreditModal">+ add money</span>
                        </div>
                    </div>

                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                    <thead>
                    <tr>
                        <td>Sl</td>
                        <td>Date</td>
                        <td>Description</td>
                        <td>Ref.</td>
                        <td>Withdrawals</td>
                        <td>Deposits</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($sorted as $key=>$sort)
                        @php $key++;@endphp
                        <tr>
                            <td>@if($sort->deleted_date==null){{$key}}@else<s>{{$key}}</s>@endif</td>
                            <td>@if($sort->deleted_date==null){{$sort->date}}@else<s>{{$sort->date}}</s>@endif</td>
                            <td>@if($sort->deleted_date==null){{$sort->type}}@else<s>{{$sort->type}}</s>@endif</td>
                            <td>@if($sort->deleted_date==null){{$sort->transaction_id}}@else<s>{{$sort->transaction_id}}</s>@endif</td>
                            <td>@if($sort->type=="Invoice") @if($sort->deleted_date==null)<span style="color: green">{{$sort->amount}}</span>@else <s><span style="color: green">{{$sort->amount}}</span></s>@endif @else  @endif</td>
                            <td>@if($sort->type=="cheque")
                                    @if($sort->deleted_date==null)<span style="color: green">{{$sort->amount}}</span>@else <s><span style="color: green">{{$sort->amount}}</span></s>@endif
                                @elseif($sort->type=="cash")
                                    @if($sort->deleted_date==null)<span style="color: green">{{$sort->amount}}</span>@else <s><span style="color: green">{{$sort->amount}}</span></s>@endif
                                @elseif($sort->type=="credit_card")
                                    @if($sort->deleted_date==null)<span style="color: green">{{$sort->amount}}</span>@else <s><span style="color: green">{{$sort->amount}}</span></s>@endif
                                @elseif($sort->type=="debit_card")
                                    @if($sort->deleted_date==null)<span style="color: green">{{$sort->amount}}</span>@else <s><span style="color: green">{{$sort->amount}}</span></s>@endif
                                @elseif($sort->type=="upi")
                                    @if($sort->deleted_date==null)<span style="color: green">{{$sort->amount}}</span>@else <s><span style="color: green">{{$sort->amount}}</span></s>@endif
                                @endif</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{--<div class="row">
                <div class="col-6">
                    <h1 style="color: green">Credit</h1>
                    <table class="table">
                        <tr>
                            <td>sl</td>
                            <td>Date</td>
                            <td>Amount</td>
                            <td>Transaction Id</td>
                            <td>Deleted Date</td>
                        </tr>
                        <tbody>
                        @foreach($credits as $key=>$cre)
                            @php $key++;@endphp
                            <tr>
                                <td>@if($cre->deleted_date==null){{$key}}@else<s>{{$key}}</s>@endif</td>
                                <td>@if($cre->deleted_date==null){{$cre->date}}@else<s>{{$cre->date}}</s>@endif</td>
                                <td>@if($cre->deleted_date==null)<span style="color: green">{{$cre->amount}}</span>@else <s><span style="color: green">{{$cre->amount}}</span></s>@endif</td>
                                <td>@if($cre->deleted_date==null){{$cre->transaction_id}}@else<s>{{$cre->transaction_id}}</s>@endif</td>
                                <td><s>{{$cre->deleted_date}}</s></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-6">
                    <h1 style="color: red">Debits</h1>
                    <table class="table">
                        <tr>
                            <td>sl</td>
                            <td>Date</td>
                            <td>Amount</td>
                            <td>Transaction Id</td>
                            <td>Deleted Date</td>
                        </tr>
                        <tbody>
                        @foreach($debits as $key=>$deb)
                            @php $key++;@endphp
                            <tr>
                                <td>@if($deb->deleted_date==null){{$key}}@else<s>{{$key}}</s>@endif</td>
                                <td>@if($deb->deleted_date==null){{$deb->date}}@else<s>{{$deb->date}}</s>@endif</td>
                                <td><span style="color: red">@if($deb->deleted_date==null){{$deb->amount}}@else<s>{{$deb->amount}}</s>@endif</span></td>
                                <td>@if($deb->deleted_date==null){{$deb->transaction_id}}@else<s>{{$deb->transaction_id}}</s>@endif</td>
                                <td><s>{{$deb->deleted_date}}</s></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>--}}


            <div class="modal fade" id="walletCreditModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Add Money</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form action="{{route('add-credit-wallet')}}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="creditAmt">Amount</label>
                                            <input type="text" name="creditAmt" class="form-control onlyNumeric" id="creditAmt" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="creditType">Type</label>
                                            <select id="creditType" type="select" name="creditType" class="form-control select2" style="width: 100%" required>
                                                <option value="" disabled>select</option>
                                                <option value="cash">Cash</option>
                                                <option value="cheque">Cheque</option>
                                                <option value="debit_card">Debit Card</option>
                                                <option value="credit_card">Credit Card</option>
                                                <option value="upi">UPI</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="credit_transaction_id">Transaction Id</label>
                                            <input type="text" name="credit_transaction_id" class="form-control" id="credit_transaction_id" required value="cash">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div align="right">
                                <div align="right" class="modal-footer">
                                    <input class="btn btn-success" type="submit" value="submit">
                                    <input type="hidden" id="unique_id" name="unique_id" value="{{$login_id}}">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')

@endsection

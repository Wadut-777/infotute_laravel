@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .user-data-card{
            margin-top: 3%;
            padding-top: 0px;
        }

        .heading{
            padding-top: 4%;
            padding-bottom: 4%;
        }
        .present
        {
            color: white;
            padding: 5px;
            border-radius: 5px;
        }
    </style>
@endsection

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">

            @if(\Illuminate\Support\Facades\Session::has('student'))
                @include('mobile.mobile-layouts.student_select')
            @endif

            <h5>All Invoice</h5>
            <ul class="list-group">
                @if(\Illuminate\Support\Facades\Auth::user()->user_type == "student")
                    @foreach($allInvoices as $index=>$singleInvoice)

                        @php $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) @endphp
                        @php $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id)) @endphp

                        <a href="{{route('make-payment-get',Hashids::encode($singleInvoice->id))}}">
                            <li class="list-group-item" id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                <div class="row">
                                    <div class="col-6 col-sm-6 col-md-6">
                                        Invoice ID <span style="float: right">:</span>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        {{$singleInvoice->invoice_id}}
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        Fees Name <span style="float: right">:</span>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        {{\App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        Amount <span style="float: right">:</span>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        <i class="fa fa-inr" aria-hidden="true"></i> {{ $tot }}
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        Paid <span style="float: right">:</span>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        <i class="fa fa-inr" aria-hidden="true"></i> {{ $paid }}
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        Invoice Date <span style="float: right">:</span>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        {{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        Due Date <span style="float: right">:</span>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        {{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        Status <span style="float: right">:</span>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-6">
                                        @if($tot==$paid)
                                            <span class="badge rounded-pill bg-success">Paid</span>
                                        @elseif(($tot>$paid)&&($paid<>0))
                                            <span class="badge rounded-pill bg-warning text-dark">Patrially Paid</span>
                                        @else
                                            <span class="badge rounded-pill bg-danger">Unpaid</span>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        </a>
                    @endforeach
                @elseif(\Illuminate\Support\Facades\Auth::user()->user_type == "parent")
                    @foreach($allInvoices as $index=>$singleInvoice)
                        @foreach($singleDetail as $detail)
                            @if($singleInvoice->type_id == $detail->id)
                                @php $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($singleInvoice->id)) @endphp
                                @php
                                    $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($singleInvoice->id));
                                    $student = \App\Services\MyHelper::singleUserDetail($detail->id,"student")
                                @endphp

                                <a href="{{route('make-payment-get',Hashids::encode($singleInvoice->id))}}">
                                    <li class="list-group-item" id="invoice{{Hashids::encode($singleInvoice->id)}}">
                                        <div class="row">
                                            <div class="col-6 col-sm-6 col-md-6">
                                                Student <span style="float: right">:</span>
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                {{$student['first_name']}}&nbsp;{{$student['last_name']}}
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                Invoice ID <span style="float: right">:</span>
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                {{$singleInvoice->invoice_id}}
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                Fees Name <span style="float: right">:</span>
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                {{\App\Services\MyHelper::getFeesName($singleInvoice->fees_id) }}
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                Amount <span style="float: right">:</span>
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                <i class="fa fa-inr" aria-hidden="true"></i> {{ $tot }}
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                Paid <span style="float: right">:</span>
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                <i class="fa fa-inr" aria-hidden="true"></i> {{ $paid }}
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                Invoice Date <span style="float: right">:</span>
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                {{\Carbon\Carbon::parse($singleInvoice->invoice_date)->format('d-m-Y')}}
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                Due Date <span style="float: right">:</span>
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                {{\Carbon\Carbon::parse($singleInvoice->due_date)->format('d-m-Y')}}
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                Status <span style="float: right">:</span>
                                            </div>
                                            <div class="col-6 col-sm-6 col-md-6">
                                                @if($tot==$paid)
                                                    <span class="badge rounded-pill bg-success">Paid</span>
                                                @elseif(($tot>$paid)&&($paid<>0))
                                                    <span class="badge rounded-pill bg-warning text-dark">Patrially Paid</span>
                                                @else
                                                    <span class="badge rounded-pill bg-danger">Unpaid</span>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                </a>
                            @endif
                        @endforeach
                    @endforeach
                @endif
            </ul>
        </div>
    </div>
@endsection

@section('mobile-custom-script')

@endsection





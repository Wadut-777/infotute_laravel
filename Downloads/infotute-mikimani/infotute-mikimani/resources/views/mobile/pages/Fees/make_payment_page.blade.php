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
            <h5>Payment</h5>

            @include('layouts.messages')

            <ul class="list-group">

                @php $tot  = \App\Services\MyHelper::getInvoiceTotal(Hashids::encode($invoiceDetail->id)) @endphp
                @php $paid = \App\Services\MyHelper::getInvoicePaymentAmount(Hashids::encode($invoiceDetail->id)) @endphp

                <li class="list-group-item">
                    <div class="row">
                        <div class="col-8 col-sm-8 col-md-">
                            Invoice ID : {{$invoiceDetail->invoice_id}}
                        </div>
                        <div class="col-8 col-sm-8 col-md-8">
                            Date : {{\Carbon\Carbon::now()->format('d-m-Y')}}
                        </div>
                        <div class="col-12 col-sm-12 col-md-12">
                            <div class="row">
                                <div class="col-8 col-sm-8 col-md-8">
                                    Due Amount
                                </div>
                                <div class="col-4 col-sm-4 col-md-4">
                                    <span style="float: right"><i class="fa fa-inr" aria-hidden="true"></i> {{ $due_amount }}</span>
                                </div>
                            </div>
                        </div>
                        {{--                        <hr>--}}
                        <div class="col-12 col-sm-12 col-md-12" style="margin-top: 16px;padding-right: 15px;">
                            <div style="float: right">
                                @if($tot==$paid)
                                    <a href="{{route('receipt-get',Hashids::encode($invoiceDetail->id))}}">
                                        <button class="btn btn-success">View Receipt</button>
                                    </a>
                                    {{--download--}}
                                    {{--<a href="{{route('download-invoice',Hashids::encode($invoiceDetail->id))}}">
                                        <button class="btn btn-success">Download Receipt</button>
                                    </a>--}}
                                    {{--download--}}
                                    {{--                                    <a href="{{route('download-invoice',Hashids::encode($invoiceDetail->id))}}">--}}
                                    {{--                                        <button class="btn btn-info ">Print Receipt</button>--}}
                                    {{--                                    </a>--}}



                                @elseif(($tot>$paid)&&($paid<>0))
                                    <button class="btn btn-info" onclick="pay('{{Hashids::encode($invoiceDetail->id)}}','{{ $due_amount }}')">Pay Online</button>
                                @else
                                    <button class="btn btn-info" id="payBtn" onclick="pay('{{Hashids::encode($invoiceDetail->id)}}','{{ $due_amount }}')">Pay Online</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

@endsection

@section('mobile-custom-script')

    {{--<script src="https://pgi.billdesk.com/payments-checkout-widget/src/app.bundle.js"></script>--}}


    <script>

        function pay(id,amount)
        {
            $('#payBtn').prop( "disabled", true );
            setTimeout(function() {
                $('#payBtn').prop( "disabled", false );
            }, 5000);
            //console.log(id, amount);
            $.ajax({
                type: 'GET',
                url: "{{route('check-payment')}}",
                data: {
                    'invoice_id': id,
                    'amount': amount,
                    'thisURL' : "{{url()->full()}}",
                    "_token": "{{ csrf_token() }}",
                },
                success: function (data) {
                    //console.log( data.strAndChecksum);
                    if (data.status == "success") {
                        bdPayment.initialize({
                            "msg": data.strAndChecksum,
                            "options": {
                                "enableChildWindowPosting": data.enableChildWindowPosting,
                                "enablePaymentRetry": data.enablePaymentRetry,
                                "retry_attempt_count": data.retry,
                                //"txtPayCategory": data.txtPayCategory
                            },
                            "callbackUrl": data.callbackUrl,
                            'RU'         : data.RU
                        });
                    } else if (data.status == "error") {
                        alert(data.message);
                    } else {
                        alert(data.message);
                    }
                },
                error: function (error) {

                }
            });
        }

    </script>

@endsection





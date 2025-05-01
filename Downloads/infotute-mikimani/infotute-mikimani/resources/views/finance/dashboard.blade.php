@extends('layouts.UI.master')
@section('title')
    Finance Dashboard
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


            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">
                            <div>
                                <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Total</p>
                                <p style="color: green">Expected<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="grandInvoiceAmount">loading</span></span></p>
                                <p style="color: green">Cash Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="total_cash">loading</span></span></p>
                                <p style="color: green">Online Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="total_online">loading</span></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card ">
                        <div class="card-body">
                            <div>
                                <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Monthly</p>
                                <p style="color: green">Total<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_total">loading</span></span></p>
{{--                                <p style="color: green">Expected<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="">loading</span></span></p>--}}
                                <p style="color: green;padding-left: 1%">Cash Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_cash">loading</span></span></p>
                                <p style="color: green;padding-left: 1%">Online Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="month_online">loading</span></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card ">
                        <div class="card-body">
                            <div>
                                <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Weekly</p>
                                <p style="color: green">Total<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_total">loading</span></span></p>
                                <p style="color: green;padding-left: 1%">Cash Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_cash">loading</span></span></p>
                                <p style="color: green;padding-left: 1%">Online Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="week_online">loading</span></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                {{--<div class="col-6">
                    <div class="card ">
                        <div class="card-body">
                            <div>
                                <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Total</p>
                                <span id="chart-loading" style="color: #0a53be">Loading...</span>
                                <canvas id="myChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>--}}
                <div class="col-6">
                    <div class="row">
                        <div class="col-12">
                            <div class="card ">
                                <div class="card-body">
                                    <div>
                                        <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Today</p>
                                        <p style="color: green">Cash Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_cash">loading</span></span></p>
                                        <p style="color: green">Online Payment<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_online">loading</span></span></p>
                                        <p style="color: green">Debit Card<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_debit_card">loading</span></span></p>
                                        <p style="color: green">Credit Card<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_credit_card">loading</span></span></p>
                                        <p style="color: green">UPI<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="tod_upi">loading</span></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="col-6">
                    <div class="row">
                        <div class="col-12">
                            <div class="card ">
                                <div class="card-body">
                                    <div>
                                        <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i>Online</p>
                                        <p style="color: green">Teachers<span style="float: right"><span id="">{{$user['teachers']}}</span></span></p>
                                        <p style="color: green">Parents<span style="float: right" ><span id="">{{$user['parents']}}</span></span></p>
                                        <p style="color: green">Students<span style="float: right" ><span id="">{{$user['staffs']}}</span></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>


            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="card-header"><h3>Collections</h3></div>
                        <div class="card-body">
                            <form action="{{route('finance-dashboard-post')}}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-2">
                                        <div class="form-group">
                                            <label for="">From</label>
                                            <input type="date" value="{{$date_from->format('Y-m-d')}}" name="date_from">
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group">
                                            <label for="">Till</label>
                                            <input type="date" value="{{$date_till->format('Y-m-d')}}" name="date_till">
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <input class="btn btn-primary" type="submit" value="submit">
                                    </div>
                                    <div class="col-5">
                                        <p>
                                            <span>Amount Collected: </span>
                                            <span style="font-weight: bold;color: green;font-size: medium"><i class="fa fa-inr" aria-hidden="true"></i> {{$amount_collected}}</span>
                                        </p>
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table class="table data-table table-striped table-bordered" style="width:100%!important;">
                                    <thead class="thead-dark">
                                    <tr>
                                        <td>sl</td>
                                        <td>Invoice No</td>
                                        <td>Fees Name</td>
                                        <td>Student</td>
                                        <td>Amount Paid</td>
                                        <td>Payment Type</td>
                                        <td>Payment Method</td>
                                        <td>Transaction Id</td>
                                        <td>Payment Date</td>

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($payments as $index=>$singlePayments)
                                        <tr>
                                            @php $values    =   \App\Services\MyHelper::getInvoicedetail('id',$singlePayments->invoice_id) @endphp
                                            <td>{{$index+1}}</td>
                                            <td>
                                                {{$values['invoice_no']}}
                                            </td>
                                            <td>
                                                {{$values['fees_name']}}
                                            </td>
                                            <td>
                                                {{$values['name']}}
                                            </td>
                                            <td>{{$singlePayments->paid_amount}}</td>
                                            <td>{{$singlePayments->payment_type}}</td>
                                            <td>{{$singlePayments->payment_method}}</td>
                                            <td>{{$singlePayments->transaction_id}}</td>
                                            <td>{{\Carbon\Carbon::parse($singlePayments->payment_date)->format('d-m-Y h:i:s')}}</td>

                                        </tr>

                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table data-table table-striped table-bordered" style="width: 100%">
                                            <thead class="thead-dark">
                                            <tr>
                                                <td>sl</td>
                                                <td>Name</td>
                                                <td>Type</td>
                                                <td>Amount( ₹ )</td>
                                                {{--<td>Total Amount( ₹ )</td>
                                                <td>Amount Collected( ₹ )</td>--}}
                                                <td>Due Date</td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($allFinanceFees as $index=>$singleFee)
                                                {{--@php $fees_detail  =   \App\Services\MyHelper::getFeesDetail(Hashids::encode($singleFee->id));   @endphp--}}
                                                <tr id="acc{{Hashids::encode($singleFee->id)}}">
                                                    <td>{{$index+1}}</td>
                                                    <td>{{$singleFee->fees_name}}</td>
                                                    <td>
                                                        <span>{{$singleFee->fees_type_name}}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{\App\Services\MyHelper::getFeesTotal($singleFee->id)}}</span>
                                                    </td>
                                                    {{--<td>{{$fees_detail->grandInvoiceAmount}}</td>
                                                    <td>{{$fees_detail->grandInvoiceAmountReceived}}</td>--}}
                                                    <td>{{\Carbon\Carbon::parse($singleFee->due_date)->format('d-m-Y')}}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection
@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js"></script>
    <script>
        $(function () {

            //var ctx = document.getElementById("myChart").getContext('2d');
            /*var myChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ["Total","Paid","Unpaid"],
                    datasets: [{
                        backgroundColor: [
                            "#3498db",
                            "#2ecc71",
                            "#e74c3c",
                        ],
                        data: [1, 1, 1]
                    }]
                }
            });*/
            //console.log(myChart.data.datasets[0].data[0])

            axios({
                method  : 'get',
                url     : "retrieve-fianance-summary",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#tod_cash').text(myData.tod_cash);
                    $('#tod_debit_card').text(myData.tod_debit_card);
                    $('#tod_credit_card').text(myData.tod_credit_card);
                    $('#tod_upi').text(myData.tod_upi);
                    $('#tod_online').text(myData.tod_online);
                    $('#week_cash').text(myData.week_cash);
                    $('#week_online').text(myData.week_online);
                    $('#week_total').text(myData.week_online+myData.week_cash);
                    $('#month_cash').text(myData.month_cash);
                    $('#month_online').text(myData.month_online);
                    $('#total_cash').text(myData.total_cash);
                    $('#total_online').text(myData.total_online);
                    $('#month_total').text(myData.month_cash+myData.month_online);
                })
                .catch(function (error) {

                });

            axios({
                method  : 'get',
                url     : "retrieve-finance-summary-totals",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#grandInvoiceAmount').text(myData.grandInvoiceAmount);
                    $('#chart-loading').empty();
                    /*myChart.data.datasets[0].data[0]    =   myData.grandInvoiceAmount;
                    myChart.data.datasets[0].data[1]    =   myData.grandInvoiceAmountReceived;
                    myChart.data.datasets[0].data[2]    =   myData.grandInvoiceAmountUnpaid;*/
                    var myChart = new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: ["Total","Paid","Unpaid"],
                            datasets: [{
                                backgroundColor: [
                                    "#3498db",
                                    "#2ecc71",
                                    "#e74c3c",
                                ],
                                data: [myData.grandInvoiceAmount, myData.grandInvoiceAmountReceived, myData.grandInvoiceAmountUnpaid]
                            }]
                        }
                    });
                })
                .catch(function (error) {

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
                            targets: [0,1, -1], // column or columns numbers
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

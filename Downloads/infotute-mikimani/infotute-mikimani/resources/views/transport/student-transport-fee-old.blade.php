@extends('layouts.master1')
@section('title')
    Bus Fees Payment
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        <span id="messageDetail"></span>
        <span id="msg" style="color: green"></span>
        <div class="card">
            <div class="card-header">
                Student Detail
            </div>
            <div class="card-body">
                <table style="font-size: 13px">
                    <tr>
                        <td><b>Name   </b></td>
                        <td><b> : </b></td>
                        <td>{{$studentFirstName}}  {{$studentLastName}}</td>
                    </tr>
                    <tr>
                        <td><b>Roll No</b></td>
                        <td><b>:</b></td>
                        <td>{{$studentRollSectionSubject->roll_no}}</td>
                    </tr>
                    <tr>
                        <td><b>Class   </b></td>
                        <td><b>:</b></td>
                        <td>{{$studentRollSectionSubject->className}}</td>
                    </tr>
                    <tr>
                        <td><b>Section</b></td>
                        <td><b>:</b></td>
                        <td>{{$studentRollSectionSubject->sectionName}}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="header">
                Transport Detail
            </div>
            <div class="card-body">
                @if($month==1)
                    <table class="table table-striped table-bordered datatable" cellspacing="0" width="100%">
                        <thead>
                            <td>sl.no</td>
                            <td>Month ( Year )</td>
                            <td>Amount</td>
                            <td>Action</td>
                        </thead>
                        <tbody>
                        @php
                            if($busFees<>null){
                                $start      = (new DateTime($busFees->vehicle_alloted_on))->modify('first day of this month');
                                $end        =   (new DateTime('- 4 week'))->modify('first day of next month');
                                $interval   =   DateInterval::createFromDateString('1 month');
                                $period     =   new DatePeriod($start, $interval, $end);
                            }
                        @endphp
                        @php $sl    =   0;  @endphp
                        @php $totAmount   =   0; @endphp
                        @php $paidAmount  =   0; @endphp
                        @foreach ($period as $dt)
                            @php $sl++; @endphp
                            <tr>
                                <td>{{$sl}}</td>
                                <td>{{$dt->format("F")}} - {{$dt->format("Y")}}</td>
                                <td>{{$busFees->price}}
                                    @php $totAmount  =   $totAmount  +  $busFees->price; @endphp
                                </td>
                                <td>
                                    @php $check=0; @endphp
                                    @foreach($busFeesPaid as $singleBusFeesPaid)
                                        @if($dt->format("Y-m")==$singleBusFeesPaid->paid_for_month)
                                            @php $check =   1; @endphp
                                            <button class="btn btn-success">Paid</button>
                                            @php $paidAmount  =   $paidAmount + $busFees->price; @endphp
                                        @endif
                                    @endforeach
                                    @if($check==0)
                                        @can('transport-write')
                                            <button id="pay{{$dt->format("Y-m")}}" class="btn btn-danger" onclick="payBusFare('{{$sid}}','{{$dt->format("Y-m")}}','{{$busFees->price}}')">Pay</button>
                                        @endcan
                                        <button id="paid{{$dt->format("Y-m")}}" class="btn btn-success" hidden>Paid</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                <div class="row">
                    <div class="col-md-12" align="right">
                        <span style="font-size: 15px;color: green;float: right;">Total : <i class="fas fa-rupee-sign"></i>  {{$totAmount}} </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12" align="right">
                        <span style="font-size: 15px;color: green;float: right;">Balance : <i class="fas fa-rupee-sign"></i>  {{$totAmount-$paidAmount}}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12" align="right">
                        @if($totAmount-$paidAmount!=0)
                            @can('transport-write')
                                <span style="font-size: 15px;color: green;float: right;"><i class="fas fa-rupee-sign"></i>
                                <input type="button" id="btnVacate" class="btn btn-success" value="Pay {{$totAmount-$paidAmount}}" data-toggle="modal" data-target="#myBusFeesPay">
                            </span>
                            @endcan
                        @else
                            <span style="font-size: 15px;color: green;float: right;">
                            <input type="button" id="btnVacate" class="btn btn-success" value="Paid">
                            </span>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Modal -->
    <div class="modal fade" id="myBusFeesPay" role="dialog">
        <div class="modal-dialog">
            <br><br><br><br><br>
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Pay Bus Fare</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{route('pay-all-bus-fees',$sid)}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <table class="table table-striped table-bordered datatable" cellspacing="0" width="100%">
                            <tbody>
                            @php
                                $start      =   (new DateTime($busFees->vehicle_alloted_on))->modify('first day of this month');
                                $end        =   (new DateTime('- 4 week'))->modify('first day of next month');
                                $interval   =   DateInterval::createFromDateString('1 month');
                                $period     =   new DatePeriod($start, $interval, $end);
                            @endphp
                            @php $sl  =  0;  @endphp
                            {{--@php $totAmount   =   0; @endphp--}}
                            {{--@php $paidAmount  =   0; @endphp--}}

                            {{--@php $names = []; @endphp--}}
                            @foreach ($period as $dt)
                                @php $check=0; @endphp
                                @foreach($busFeesPaid as $singleBusFeesPaid)
                                    @if($dt->format("Y-m")==$singleBusFeesPaid->paid_for_month)
                                        @php $check=1; @endphp
                                    @endif
                                @endforeach
                                @if($check==0)
                                    @php $sl++; @endphp
                                    <tr>
                                        <td>{{$sl}}</td>
                                        <td>{{$dt->format("F")}} - {{$dt->format("Y")}}</td>
                                        <td>{{$busFees->price}}
                                            <input type="hidden" name="pay[{{$dt->format("Y-m")}}]" value="{{$busFees->price}}">
                                            {{--@php $names[$dt->format("Y-m")] = $busFees->price; @endphp--}}
                                            {{--@php $totAmount  =   $totAmount  +  $busFees->price; @endphp--}}
                                        </td>
                                        <td>
                                            <button id="pay{{$dt->format("Y-m")}}" class="btn btn-danger" onclick="payBusFare('{{$sid}}','{{$dt->format("Y-m")}}','{{$busFees->price}}')">Pay</button>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                            </tbody>
                        </table>
                        <span style="font-size: 15px;color: green;float: right;">Total : <i class="fas fa-rupee-sign"></i>  {{$totAmount}} </span>
                        <br><br>
                        <span style="font-size: 15px;color: green;float: right;">Balance : <i class="fas fa-rupee-sign"></i>  {{$totAmount-$paidAmount}}
                        </span>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Pay</button>
                        <input type="hidden" name="studentId" value="{{$sid}}">
                        {{--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>--}}
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script>

        function payBusFare(sid,monthYear,price) {
            var c = confirm('Do you want to pay ? ');
            if (c===true){
                console.log('pay');
                var studentId  =   sid;
                $.ajax({
                    method    : "post",
                    url       : "{{route('pay-bus-route-fare')}}",
                    dataType  : "json",
                    data: {
                        studentId  :  studentId,
                        monthYear  :  monthYear,
                        price      :  price,
                        "_token"   :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status==="success"){
                            $('#pay'+monthYear).prop('hidden',true);
                            $('#paid'+monthYear).prop('hidden',false);
                            location.reload(true);
                        }
                        else if(response.status==="fail"){
                            console.log("fail");
                        }
                        else if(response.status==="NotFound"){
                            console.log("Not Found");
                        }
                    },
                    error: function () {
                        console.log('error')
                    }
                })
            }
        }

        $(document).ready(function () {

        });

    </script>
@endsection

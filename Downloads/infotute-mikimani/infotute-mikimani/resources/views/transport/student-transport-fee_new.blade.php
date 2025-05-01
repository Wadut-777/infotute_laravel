@extends('layouts_new.master')
@section('title')
    Bus Fees Payment
@endsection
@section('custom-css')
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
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Bus Allocation</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Transport</a></li>
                                    <li class="breadcrumb-item"><a onclick="history.back()" style="color:#355579">Bus Allocation</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Payment Detail</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header" {{--style="border-bottom: 1px solid #eae9e9"--}}>
                    Student Detail
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-1" style="font-weight: bold">Name <span style="float: right">:</span></div>
                        <div class="col-8">{{$studentFirstName}}  {{$studentLastName}}</div>
                    </div>
                    <div class="row">
                        <div class="col-1" style="font-weight: bold">Roll No <span style="float: right">:</span></div>
                        <div class="col-8">{{$studentRollSectionSubject->roll_no}}</div>
                    </div>
                    <div class="row">
                        <div class="col-1" style="font-weight: bold">Class <span style="float: right">:</span></div>
                        <div class="col-8">{{$studentRollSectionSubject->className}}</div>
                    </div>
                    <div class="row">
                        <div class="col-1" style="font-weight: bold">Section <span style="float: right">:</span></div>
                        <div class="col-8">{{$studentRollSectionSubject->sectionName}}</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header" style="border-bottom: 1px solid #eae9e9">
                    Payment Detail
                </div>
                <div class="card-body">
                    @if($month==1)
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                            <th>sl.no</th>
                            <th>Month ( Year )</th>
                            <th>Amount</th>
                            <th>Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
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
                                    <td><i class="fa fa-inr" aria-hidden="true"></i>{{$busFees->price}}
                                        @php $totAmount  =   $totAmount  +  $busFees->price; @endphp
                                    </td>
                                    <td>
                                        @php $check=0; @endphp
                                        @foreach($busFeesPaid as $singleBusFeesPaid)
                                            @if($dt->format("Y-m")==$singleBusFeesPaid->paid_for_month)
                                                @php $check =   1; @endphp
                                                <span class="badge badge-pill badge-success">Paid</span>
                                                @php $paidAmount  =   $paidAmount + $busFees->price; @endphp
                                            @endif
                                        @endforeach
                                        @if($check==0)
                                            @can('transport-write')
                                                <span id="pay{{$dt->format("Y-m")}}" class="badge badge-pill badge-danger" onclick="payBusFare('{{$sid}}','{{$dt->format("Y-m")}}','{{$busFees->price}}')">Pay</span>
                                            @endcan
                                            <span id="paid{{$dt->format("Y-m")}}" class="badge badge-pill badge-success" hidden>Paid</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-md-12" align="right">
                                <span style="font-size: 15px;color: green;float: right;">Total : <i class="fa fa-inr" aria-hidden="true"></i> {{$totAmount}} </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12" align="right">
                                <span style="font-size: 15px;color: green;float: right;">Balance : <i class="fa fa-inr" aria-hidden="true"></i>{{$totAmount-$paidAmount}}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12" align="right">
                                @if($totAmount-$paidAmount!=0)
                                    @can('transport-write')
                                        <span style="font-size: 15px;color: green;float: right;"><i class="fa fa-inr" aria-hidden="true"></i>
                                <input type="button" id="btnVacate" class="btn btn-success" value="Pay {{$totAmount-$paidAmount}}" data-bs-toggle="modal" data-bs-target="#myBusFeesPay">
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
    </div>

    <!-- Modal -->
    <div class="modal fade" id="myBusFeesPay" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <!-- Modal content-->
            <div class="modal-content">
                <form action="{{route('pay-all-bus-fees',$sid)}}" method="post">
                    @csrf
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" style="color: black">Pay Bus Fare</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>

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
                                            <span id="pay{{$dt->format("Y-m")}}" class="badge badge-pill badge-danger" onclick="payBusFare('{{$sid}}','{{$dt->format("Y-m")}}','{{$busFees->price}}')">Pay</span>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                            </tbody>
                        </table>
                        <span style="font-size: 15px;color: green;float: right;">Total : <i class="fa fa-inr" aria-hidden="true"></i>  {{$totAmount}} </span>
                        <br><br>
                        <span style="font-size: 15px;color: green;float: right;">Balance : <i class="fa fa-inr" aria-hidden="true"></i>  {{$totAmount-$paidAmount}}
                        </span>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Pay</button>
                        <input type="hidden" name="studentId" value="{{$sid}}">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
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

        $(function () {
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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

        });

    </script>
@endsection

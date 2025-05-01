@extends('layouts.master1')
@section('title')
    Pay Bus Fare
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
        .removeDriver{

        }
        .tooltip1 {
            position: relative;
            display: inline-block;
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 200px;
            background-color: white;
            color: #000000;
            font-size: 10px;
            text-align: left;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        <span id="messageDetail"></span>
        <div class="card">
            @if($show==0)
                <div class="card-header">
                    <form action="{{route('get-students-bus-fare')}}" method="post">
                        @csrf
                        <div class="row">
                            @include('deptclass.academic_header')
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-secondary" style="margin-top: 10%">
                                        <i class="fe fe-search mr-2"></i>Search<div class="ripple-container"></div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            @elseif($show==1)
                <div class="card-header">
                    <form action="{{route('get-students-bus-fare')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-2">
                                <label for="clas">Class</label>
                            </div>
                            <div class="col-md-3">
                                <select name="clas" id="clas" required class="select2">
                                    <option value="" selected disabled hidden>Select a Class</option>
                                    @foreach($allDept as $singleDept)
                                        <optgroup label="{{$singleDept->name}}">
                                            @foreach($allClasses as $singleClass)
                                                @if($singleClass->departmentid==$singleDept->id)
                                                    @if($singleClass->id==$selectedClass)
                                                        <option selected value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                    @else
                                                        <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                    <optgroup label="No Department">
                                        @foreach($allClasses as $singleClass)
                                            @if($singleClass->departmentid==null)
                                                @if($singleClass->id==$selectedClass)
                                                    <option selected value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @else
                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @endif
                                            @endif
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="section">Section</label>
                            </div>
                            <div class="col-md-3">
                                <select id="section" name="section" required class="select2">
                                    <option value="" selected disabled hidden>Select a Section</option>
                                    @foreach($selectedClassSections as $singleClassSections)
                                        @if($selectedSection==$singleClassSections->id)
                                            <option selected value="{{$singleClassSections->id}}">{{$singleClassSections->name}}</option>
                                        @else
                                            <option value="{{$singleClassSections->id}}">{{$singleClassSections->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-secondary" style="margin-top: 10%">
                                        <i class="fe fe-search mr-2"></i>Search<div class="ripple-container"></div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                {{--<script>
                    $('#months').val('{{$selectedMonth}}');
                </script>--}}
                <div class="card-body">
                    <br><h2><b>Bus Fare Payment</b></h2>
                    {{--<form action="{{route('allocate-bus')}}" method="post">
                        @csrf--}}
                    <table class="table">
                        <th>sl</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        @php $sl=0; @endphp
                        @foreach($allStudents as $singleStudent)
                            @foreach($studentFirstName as $sfn)
                                @if($singleStudent->id==$sfn->student_id)
                                    @foreach($studentLastName as $sln)
                                        @if($sfn->student_id==$sln->student_id)
                                            @php $sl++; @endphp
                                            <tr>
                                                <td>{{$sl}}</td>
                                                <td><a href="{{route('student-transport-fee',$sln->student_id)}}">{{$sfn->value}} {{$sln->value}}</a></td>
                                                <td>{{$singleStudent->roll_no}}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach
                        @endforeach
                    </table>
                    {{--<div align="right">
                        <button type="submit" class="btn btn-primary">Save / Update</button>
                    </div>
                </form>--}}
                </div>
            @endif
        </div>
    </div>
@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>

        function payBusFare(sid,paymentYear,paymentMonth,payFare) {
            var c   =   confirm('Do you want to pay ?');
            if(c==true){
                /*console.log(sid);
                console.log(paymentYear);
                console.log(paymentMonth);*/
                var studentId     =  sid;
                var paymentYear   =  paymentYear;
                var paymentMonth  =  paymentMonth;
                var payFare       =  payFare;
                $.ajax({
                    method    : "post",
                    url       : "{{route('pay-bus-route-fare')}}",
                    dataType  : "json",
                    data: {
                        studentId :  studentId,
                        year      :  paymentYear,
                        month     :  paymentMonth,
                        fare      :  payFare,
                        "_token"  : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status == "success") {
                            console.log("Payment Successful");
                            $('#studentUnpaid'+studentId).prop('hidden',true);
                            $('#studentPaid'+studentId).prop('hidden',false);
                        }
                        else if (response.status == "fail") {
                            console.log("Payment Failed");
                        }
                        else if (response.status == "exist") {
                            console.log("Payment Already Done.");
                        }
                    },
                    error: function () {
                        console.log('error')
                    }
                });
            }
        }

        $(function () {
            //retrieve section based on class
            /*$("#clas").change(function(){
                //alert($("#clas").val());
                var cid  =  $("#clas").val();
                var url  =  "{{route('retrieve-section')}}";

                $.get(url,{
                    ClasId :  cid
                },function (data) {
                    $('#section').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });*/
        });

    </script>
@endsection

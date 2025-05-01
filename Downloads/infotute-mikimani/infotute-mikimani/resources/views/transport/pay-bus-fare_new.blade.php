@extends('layouts_new.master')
@section('title')
    Pay Bus Fare
@endsection
@section('custom-css')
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
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Bus fare.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Bus Payment</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Transport</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Bus Payment</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                @include('transport.user_management_topbar')
                <div class="box-header without-border">
                    <span>Bus Payment</span>
                </div>
                <div class="box-body">
                    <form action="{{route('get-students-bus-fare')}}" method="post">
                        @csrf
                        <div class="row">
                            @if($show==0)
                                @include('deptclass.academic_header')
                            @else
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="">Class</label>
                                        <select name="clas" id="clas" required class="form-control select2">
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allClasses as $singleClass)
                                                @if($singleClass->id==$selectedClass)
                                                    <option selected value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @else
                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="">Section</label>
                                        <select id="section" name="section" required class="form-control select2">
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
                                </div>
                            @endif
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary" style="margin-top: 8%">
                                        <i class="fe fe-search mr-2"></i>Search<div class="ripple-container"></div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    @if($show==1)
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th>sl</th>
                                <th>Unique Id</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @php $sl=0; @endphp
                            @foreach($allStudents as $singleStudent)
                                @foreach($studentFirstName as $sfn)
                                    @if($singleStudent->id==$sfn->student_id)
                                        @foreach($studentLastName as $sln)
                                            @if($sfn->student_id==$sln->student_id)
                                                @php $sl++; @endphp
                                                @php $std =  \App\Services\MyHelper::singleUserDetail($sln->student_id,'student'); @endphp
                                                <tr>
                                                    <td>{{$sl}}</td>
                                                    <td>{{\App\Services\MyHelper::retrieveUniqueId('student',$sln->student_id)}}</td>
                                                    <td>{{$sfn->value}} {{$std['middle_name']}} {{$sln->value}}</td>
                                                    <td>
                                                        <a href="{{route('student-transport-fee',$sln->student_id)}}"><i class="fa fa-info-circle" style="color: blue;"></i></a>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            @endforeach
                            </tbody>
                        </table>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>
        $(function () {
            $('#bus_stoppage').removeClass("active show");
            $('#bus_fare').addClass("active show");
        });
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

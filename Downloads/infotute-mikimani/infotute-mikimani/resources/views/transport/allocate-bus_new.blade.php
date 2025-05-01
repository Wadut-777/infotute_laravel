@extends('layouts_new.master')
@section('title')
    Allocate Bus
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
                                    <li class="breadcrumb-item active" aria-current="page">Bus Allocation</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                @include('transport.user_management_topbar')
                <div class="box-header without-border">
                    <span>Bus Allocation</span>
                </div>
                <div class="box-body">
                    <form action="{{route('get-students-bus')}}" method="post">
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
                </div>
            </div>

            @if($show==1)
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #eae9e9">
                        <h5><b>Bus Allocation</b></h5>
                    </div>
                    <div class="card-body">

                        <form action="{{route('allocate-bus')}}" method="post">
                            @csrf
                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Roll No</th>
                                    <th>UID</th>
                                    <th>Name</th>
                                    <th>Bus</th>
                                    <th>Allocate From</th>
                                    <th>Fare</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $sl  =  0; @endphp
                                @foreach($allStudents as $singleStudent)
                                    @foreach($studentFirstName as $sfn)
                                        @if($singleStudent->id==$sfn->student_id)
                                            @foreach($studentLastName as $sln)
                                                @if($sfn->student_id==$sln->student_id)
                                                    @php $sl++; @endphp
                                                    @php $std =  \App\Services\MyHelper::singleUserDetail($sln->student_id,'student'); @endphp
                                                    <tr>
                                                        <td>{{$sl}}</td>
                                                        <td>{{$std['roll_number']}}</td>
                                                        <td>{{$std['id_no']}}</td>
                                                        <td>{{$sfn->value}} {{$std['middle_name']}} {{$sln->value}}</td>
                                                        <td>
                                                            <div class="col-xs-5">
                                                                @can('transport-write')
                                                                    <select name="student[{{$sln->student_id}}]" id="" class="form-control select2" style="width: 100%">
                                                                        <option value="" selected disabled hidden>Select a Bus</option>
                                                                        @foreach($studentCanAllotVehicle as $singleStudentCanAllotVehicle)
                                                                            @if($singleStudentCanAllotVehicle->studentId==$sln->student_id)
                                                                                @if($sln->vehicle_id==$singleStudentCanAllotVehicle->vId)
                                                                                    <option selected value="{{$singleStudentCanAllotVehicle->vId}}">{{$singleStudentCanAllotVehicle->vnumber}} [ Capacity : {{$singleStudentCanAllotVehicle->vSeats}} Available :
                                                                                        @php $check =   0;@endphp
                                                                                        @php $zero  =   0;@endphp
                                                                                        @foreach($allocatedBusSeat as $singleBusSeat)
                                                                                            @if($singleBusSeat->vehicle_id==$singleStudentCanAllotVehicle->vId)
                                                                                                @php $check =   1;@endphp
                                                                                                {{$singleStudentCanAllotVehicle->vSeats-$singleBusSeat->alloted}}
                                                                                            @endif
                                                                                        @endforeach
                                                                                        @if($check==0)
                                                                                            {{$singleStudentCanAllotVehicle->vSeats}}
                                                                                        @endif
                                                                                        ]</option>
                                                                                @else
                                                                                    <option value="{{$singleStudentCanAllotVehicle->vId}}">{{$singleStudentCanAllotVehicle->vnumber}} [ Capacity : {{$singleStudentCanAllotVehicle->vSeats}} Available :
                                                                                        @php $check =   0;@endphp
                                                                                        @foreach($allocatedBusSeat as $singleBusSeat)
                                                                                            @if($singleBusSeat->vehicle_id==$singleStudentCanAllotVehicle->vId)
                                                                                                @php $check =   1;@endphp
                                                                                                {{$singleStudentCanAllotVehicle->vSeats-$singleBusSeat->alloted}}
                                                                                            @endif
                                                                                        @endforeach
                                                                                        @if($check==0)
                                                                                            {{$singleStudentCanAllotVehicle->vSeats}}
                                                                                        @endif
                                                                                        ]</option>
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                @else
                                                                    @foreach($studentCanAllotVehicle as $singleStudentCanAllotVehicle)
                                                                        @if($singleStudentCanAllotVehicle->studentId==$sln->student_id)
                                                                            @if($sln->vehicle_id==$singleStudentCanAllotVehicle->vId)
                                                                                <span value="{{$singleStudentCanAllotVehicle->vId}}">{{$singleStudentCanAllotVehicle->vnumber}} [ Capacity : {{$singleStudentCanAllotVehicle->vSeats}} Available :
                                                                                @foreach($allocatedBusSeat as $singleBusSeat)
                                                                                        @if($singleBusSeat->vehicle_id==$singleStudentCanAllotVehicle->vId)
                                                                                            @php $check =   1;@endphp
                                                                                            {{$singleStudentCanAllotVehicle->vSeats-$singleBusSeat->alloted}}
                                                                                        @endif
                                                                                    @endforeach
                                                                                    @if($check==0)
                                                                                        {{$singleStudentCanAllotVehicle->vSeats}}
                                                                                    @endif
                                                                                ]</span>
                                                                            @endif
                                                                        @endif
                                                                    @endforeach

                                                                @endcan
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @can('transport-write')
                                                                <input type="text" class="form-control my_date_picker" name="allocateDate[{{$sln->student_id}}]" value="{{$singleStudent->vehicle_alloted_on}}">
                                                            @else
                                                                @if($singleStudent->vehicle_alloted_on<>null)
                                                                    <span>{{\Carbon\Carbon::parse($singleStudent->vehicle_alloted_on)->format('d-m-Y')}}</span>
                                                                @endif
                                                            @endcan

                                                        </td>
                                                        <td>
                                                            {{$sln->price}}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>
                            @can('transport-write')
                                <div align="right">
                                    <button type="submit" class="btn btn-primary">Save / Update</button>
                                </div>
                            @endcan
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>
        $(function () {
            $('#bus_fare').removeClass("active show");
            $('#bus_allocation').addClass("active show");
        });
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

                $.get(url,{ClasId:cid},function (data) {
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

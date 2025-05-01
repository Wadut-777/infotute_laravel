@extends('layouts.master1')
@section('title')
    Allocate Bus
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
                    <form action="{{route('get-students-bus')}}" method="post">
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


                        {{--Class
                            <select name="clas" id="clas" required>
                                <option value="" selected disabled hidden>Select a Class</option>
                                @foreach($allDept as $singleDept)
                                    <optgroup label="{{$singleDept->name}}">
                                        @foreach($allClasses as $singleClass)
                                            @if($singleClass->departmentid==$singleDept->id)
                                                <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                            @endif
                                        @endforeach
                                    </optgroup>
                                @endforeach
                                <optgroup label="No Department">
                                    @foreach($allClasses as $singleClass)
                                        @if($singleClass->departmentid==null)
                                            <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                        @endif
                                    @endforeach
                                </optgroup>
                            </select>
                        Section
                            <select id="section" name="section" required>
                                <option value="" selected disabled hidden>Select a Section</option>
                            </select>
                        <input type="submit" value="Find" class="btn btn-primary">--}}
                    </form>
                </div>

            @elseif($show==1)
                <div class="card-header">
                    <form action="{{route('get-students-bus')}}" method="post">
                        @csrf
                        <div class="form-group row">
                            <div class="col-md-2">
                                <label for="ex1">Class</label>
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
                                <label for="ex2">Section</label>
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


                        {{--Class
                        <select name="clas" id="clas" required>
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
                        Section
                        <select id="section" name="section" required>
                            <option value="" selected disabled hidden>Select a Section</option>
                            @foreach($selectedClassSections as $singleClassSections)
                                @if($selectedSection==$singleClassSections->id)
                                    <option selected value="{{$singleClassSections->id}}">{{$singleClassSections->name}}</option>
                                @else
                                    <option value="{{$singleClassSections->id}}">{{$singleClassSections->name}}</option>
                                @endif
                            @endforeach

                        </select>
                        <input type="submit" value="Find" class="btn btn-primary">--}}
                    </form>
                </div>
                <div class="card-body">
                    <h2><b>Bus Allocation</b></h2>
                    <form action="{{route('allocate-bus')}}" method="post">
                        @csrf
                        <table class="table">
                            <th>sl</th>
                            <th>Name</th>
                            <th>Bus</th>
                            <th>Allocate From</th>
                            <th>Fare</th>
                            @php $sl  =  0; @endphp
                            @foreach($allStudents as $singleStudent)
                                @foreach($studentFirstName as $sfn)
                                    @if($singleStudent->id==$sfn->student_id)
                                        @foreach($studentLastName as $sln)
                                            @if($sfn->student_id==$sln->student_id)
                                                @php $sl++; @endphp
                                                <tr>
                                                    <td>{{$sl}}</td>
                                                    <td>{{$sfn->value}} {{$sln->value}}</td>
                                                    <td>
                                                        <div class="col-xs-5">
                                                            @can('transport-write')
                                                                <select name="student[{{$sln->student_id}}]" id="" class="form-control">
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
                                                            <input type="date" class="form-control" name="allocateDate[{{$sln->student_id}}]" value="{{$singleStudent->vehicle_alloted_on}}">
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
                        </table>
                        @can('transport-write')
                            <div align="right">
                                <button type="submit" class="btn btn-primary">Save / Update</button>
                            </div>
                        @endcan
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('custom-script')
    <script src="{{asset('static1/js/academic_header.js')}}"></script>
    <script>

        $(function () {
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

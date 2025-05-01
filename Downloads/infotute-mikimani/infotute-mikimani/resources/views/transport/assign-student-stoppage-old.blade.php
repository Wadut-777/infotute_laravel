@extends('layouts.master1')
@section('title')
    Vehicle
@endsection

@section('custom-style')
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
                    <form action="{{route('get-students')}}" method="post">
                        @csrf
                        <div class="row">
                            @include('deptclass.academic_header')
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-secondary" style="margin-top: 10%">
                                        <i class="fe fe-search mr-2"></i>Search<div class="ripple-container"></div>
                                    </button>
                                    {{--<i class="fe fe-search mr-2">
                                        <input type="submit" value="Search" class="btn btn-primary btn-lg" style="margin-top: 10%">
                                    </i>--}}
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            @elseif($show==1)
                <div class="card-header">
                    <form action="{{route('get-students')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-1">
                                <span style="width: 100%;height: 100%">Class</span>
                            </div>
                            <div class="col-md-3">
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
                            <div class="col-md-1">
                                <span style="width: 100%;height: 100%">Section</span>
                            </div>
                            <div class="col-md-3">
                                <select id="section" name="section" required class="form-control  select2">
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
                <div class="card-body">
                    <h2><b>Bus Allocation</b></h2>
                    <form action="{{route('allocate-stoppage')}}" method="post">
                        @csrf
                        <table class="table">
                            <th>sl</th>
                            <th>Name</th>
                            <th>Stoppage</th>
                            @php $sl=0; @endphp
                            @foreach($studentFirstName as $sfn)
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
                                                            <option value="" selected disabled hidden>Select a Stoppage</option>
                                                            @foreach($allRoutes as $singleRoutes)
                                                                <optgroup label="{{$singleRoutes->destination}}">
                                                                    @foreach($allRouteStoppage as $singleRouteStoppage)
                                                                        @if($singleRouteStoppage->vehicle_route_id==$singleRoutes->id)
                                                                            @if($sln->stoppage_id==$singleRouteStoppage->id)
                                                                                <option selected value="{{$singleRouteStoppage->id}}">{{$singleRouteStoppage->stoppage_name}} [ Price : {{$singleRouteStoppage->price}} ]</option>
                                                                            @else
                                                                                <option value="{{$singleRouteStoppage->id}}">{{$singleRouteStoppage->stoppage_name}}  [ Price : {{$singleRouteStoppage->price}} ]</option>
                                                                            @endif
                                                                        @endif
                                                                    @endforeach
                                                                </optgroup>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        @foreach($allRouteStoppage as $singleRouteStoppage)

                                                            @if($sln->stoppage_id==$singleRouteStoppage->id)
                                                                <span>{{$singleRouteStoppage->stoppage_name}} [ Price : {{$singleRouteStoppage->price}} ]</span>
                                                            @endif
                                                        @endforeach
                                                    @endcan
                                                </div>

                                                {{--<select name="student[{{$sln->student_id}}]" id="" class="form-control">
                                                    <option value="" selected disabled hidden>Select a Stoppage</option>
                                                    @foreach($allRoutes as $singleRoutes)
                                                        <optgroup label="{{$singleRoutes->destination}}">
                                                            @foreach($allRouteStoppage as $singleRouteStoppage)
                                                                @if($singleRouteStoppage->vehicle_route_id==$singleRoutes->id)
                                                                    @if($sln->stoppage_id==$singleRouteStoppage->id)
                                                                        <option selected value="{{$singleRouteStoppage->id}}">{{$singleRouteStoppage->stoppage_name}}</option>
                                                                    @else
                                                                        <option value="{{$singleRouteStoppage->id}}">{{$singleRouteStoppage->stoppage_name}}</option>
                                                                    @endif
                                                                @endif
                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach
                                                </select>--}}
                                            </td>
                                        </tr>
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

                $.get(url,{
                    ClasId  :   cid
                },function (data) {
                    $('#section').empty();
                    $('#subject').empty();
                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $('#subject').append('<option value="" selected disabled hidden>Select a Subject</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });*/
        });

    </script>
@endsection

@extends('layouts_new.master')
@section('title')
    Vehicle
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
                            <img src="{{asset("/new_UI/images/bus stopage.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Student Stoppage</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Transport</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Assign Stoppage</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
              <div class="box">
              @include('transport.user_management_topbar')
                <div class="box-body">
                    <span>Select Class to render student's bus stoppage data</span>
                    <div class="row">
                        <div class="col-md-9 be-3 border-success">
                    <form action="{{route('get-students')}}" method="post">
                        @csrf
                        <div class="row" style="margin-top: 2%">
                            @if($show==0)
                                @include('deptclass.academic_header')
                            @else
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label" for="clas">Class</label>
                                        <select name="clas" id="clas" required class="form-control select2">
                                            <option value="" selected disabled hidden>Select a Class</option>
                                            @foreach($allClasses as $singleClass)
                                                <option value="{{$singleClass->id}}" @if($classId==$singleClass->id) selected @endif>{{$singleClass->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <span style="color: #FF0000"> * </span><label class="text-success form-label" for="section">Section</label>
                                        <select class="form-control select2" required id="section" name="section">
                                            <option value="" selected disabled hidden>Select a Section</option>
                                            @foreach($allSections as $singleSec)
                                                <option value="{{$singleSec->id}}" @if($sectionId==$singleSec->id) selected @endif>{{$singleSec->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary" style="margin-top: 11%">
                                        <i class="fe fe-search mr-2"></i>Search<div class="ripple-container"></div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                        </div>
                        <div class="col-md-3">
                        <form action="{{route('search-assign-student-stoppages')}}" method="get">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Unique Id/Student Name</label>
                                <div class="row">
                                    <div class="col-md-8">
                                        <input type="text" id="search" name="unique_id" value="{{$unique_id}}" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <button class="btn btn-primary" style="">Retrieve</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    </div>
                </div>
            </div>

            @if($show==1)
                {{--<div class="card-header">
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
                </div>--}}
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #eae9e9">
                        <span>Bus Allocation</span>
                    </div>
                    <div class="card-body">
                        <form action="{{route('allocate-stoppage')}}" method="post">
                            @csrf
                            <table class="table data-table table-striped table-bordered">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Roll No</th>
                                    <th>UID</th>
                                    <th>Name</th>
                                    <th>Stoppage</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @php
                                    $sl=0;
                                    $count = count($allStudents);
                                @endphp
                                @foreach($allStudents as $sfn)
                                    @php $sl++; @endphp
                                    <tr>
                                        <td>{{$sl}}</td>
                                        <td>{{$sfn['roll_number']}}</td>
                                        <td>{{$sfn['id_no']}}</td>
                                        <td>{{$sfn['first_name']}} {{$sfn['middle_name']}} {{$sfn['last_name']}}</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-8" style="margin-top: 3%">
                                                    @can('transport-write')
                                                        <select name="student[{{$sfn['id']}}]" id="" class="form-control select2" style="width: 100%;">
                                                            <option value="" selected disabled hidden>Select a Stoppage</option>
                                                            @foreach($allRoutes as $singleRoutes)
                                                                <optgroup label="{{$singleRoutes->destination}}">
                                                                    @foreach($singleRoutes->stoppages as $singleRouteStoppage)
                                                                        @if($sfn['stoppage_id']==$singleRouteStoppage->id)
                                                                            <option selected value="{{$singleRouteStoppage->id}}">{{$singleRouteStoppage->stoppage_name}} [ Price : {{$singleRouteStoppage->price}} ]</option>
                                                                        @else
                                                                            <option value="{{$singleRouteStoppage->id}}">{{$singleRouteStoppage->stoppage_name}}  [ Price : {{$singleRouteStoppage->price}} ]</option>
                                                                        @endif
                                                                    @endforeach
                                                                </optgroup>
                                                            @endforeach

                                                        </select>
                                                    @else
                                                        @foreach($singleRoutes->stoppages as $singleRouteStoppage)

                                                            @if($sln->stoppage_id==$singleRouteStoppage->id)
                                                                <span>{{$singleRouteStoppage->stoppage_name}} [ Price : {{$singleRouteStoppage->price}} ]</span>
                                                            @endif
                                                        @endforeach
                                                    @endcan
                                                </div>
                                                @if($count <= 1)
                                                    <div class="col-3">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Fees generate start date</label>
                                                        <input class="form-control" type="date" value="{{$accSession->start_date}}" name="fees_start_date">
                                                    </div>
                                                </div>
                                                @endif
                                                <input class="form-control" type="hidden" value="{{$accSession->start_date}}" name="start_date">
                                                <div class="col-4">
                                                    @if(isset($busStoppageId))
                                                        @if($busStoppageId<>null)
                                                            <span onclick="unAssignStoppage('{{$unique_id}}')" style="color: red">Un-assign</span>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @can('transport-write')
                                <div align="right">
                                    <input type="hidden" name="class_id" value="{{$classId}}">
                                    <input type="hidden" name="section_id" value="{{$sectionId}}">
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

        function unAssignStoppage(uniqueId){
            console.log(uniqueId);

            axios({
                method  : 'patch',
                url     : "{{route('unassign-bus-stoppage')}}",
                data  : {
                    unique_id  :   uniqueId,
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData = response.data;
                    alert(myData.message);
                    location.reload();
                });
        }

        $(function () {
            $('#bus_fare').removeClass("active show");
            $('#bus_stoppage').addClass("active show");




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

        var path = "{{ route('search-students-application') }}";
        $( "#search" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#search').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });
    </script>
@endsection

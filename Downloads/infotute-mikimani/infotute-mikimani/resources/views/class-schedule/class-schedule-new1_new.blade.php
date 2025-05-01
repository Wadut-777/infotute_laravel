@extends('layouts_new.master')
@section('title')
    Class Schedules
@endsection
@section('custom-css')
    <style>
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
      /*  .tooltip1 {
            position: relative;
            display: inline-block;
        }

        .tooltip1 .tooltiptext {
            visibility: hidden;
            width: 250px;
            background-color: white;
            color: #000000;
            font-size: 10px;
            text-align: left;
            border-radius: 6px;
            padding: 5px 0;

            !* Position the tooltip *!
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }*/

        .select2-hidden-accessible {
            position: relative!important;
        }
    </style>
    {{--<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.css"/>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
          integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">--}}
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/class schedule.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px;" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Class Schedule</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Class Schedule</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Class Schedule</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <!-- Tabs -->
                <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                    <ul class="nav d-flex flex-sm-column flex-lg-row mt-1 mb-1">
                        <li class=" nav-item"> <a href="#timingSet" class="nav-link active" data-bs-toggle="tab" aria-expanded="false"><i class="fa fa-clock-o" aria-hidden="true"></i>Timing Set</a> </li>
                        <li class="nav-item"> <a href="#sectionSet" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="fa fa-clock-o" aria-hidden="true"></i>Section Time Set</a> </li>
                    </ul>
                </div>
                {{-- Tabs--}}
                <div class="box-body pt-2">
                    <div class="tab-content">
                        {{--tab 1--}}
                        <div id="timingSet" class="tab-pane active">
                            <div class="row">
                               {{-- <div align="right" class="col-8">
                                <input type="checkbox" id="check1" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="0" checked>
                                <label class="form-check-label" for="check1">Sl No</label>
                                <input type="checkbox" id="check2" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="1" checked>
                                <label class="form-check-label" for="check2" style="margin-left: 1%">Name</label>
                                <input type="checkbox" id="check3" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="2" checked>
                                <label class="form-check-label" for="check3" style="margin-left: 1%">Description</label>
                                <input type="checkbox" id="check4" class="form-check-input filled-in chk-col-primary toggle-vis" data-column="3" checked>
                                <label class="form-check-label" for="check4" style="margin-left: 1%">Action</label>
                            </div>--}}
                                <div align="right" {{--class="col-4"--}}>
                                    @can('class-schedule-write')
                                        @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#myNewTimingSet">
                                                <i class="fs-6" data-feather="plus"></i>
                                                <div class="d-inline pt-1">Set New Timing</div>
                                            </button>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                            <div class="table-responsive mt-2">
                                <table id="example" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary"  style="text-align: center">
                                    <tr>
                                        <th class="wd-15p">Sl. No</th>
                                        <th class="wd-15p">Name</th>
                                        <th class="wd-20p">Description</th>
                                        <th class="wd-15p">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl =  0;  @endphp
                                    @foreach($allTimeSet as $singleTimeSet)
                                        @php $sl ++;  @endphp
                                        <tr id="singleTimeSet{{$singleTimeSet->id}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$singleTimeSet->time_set_name}}</td>
                                            <td>{{$singleTimeSet->time_set_description}}</td>
                                            <td>
                                                {{--<div class="tooltip1"><i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                                  <span class="tooltiptext">
                                                     <table>
                                                         <tr>
                                                            <th>Period Name</th>
                                                             <th>Start Time</th>
                                                             <th>End Time</th>
                                                             <th>Break</th>
                                                                                            </tr>
                                                                                            @foreach($allTimeSetPeriod as $singleTimeSetPeriod)
                                                                                                @if($singleTimeSetPeriod->time_set_id==$singleTimeSet->id)
                                                                                                    <tr id="infoTimeSetPeriod{{$singleTimeSetPeriod->id}}">
                                                                                                        <td>{{$singleTimeSetPeriod->period_name}}</td>
                                                                                                        <td>{{$singleTimeSetPeriod->start_time}}</td>
                                                                                                        <td>{{$singleTimeSetPeriod->end_time}}</td>
                                                                                                        <td>
                                                                                                            @if($singleTimeSetPeriod->break==1)
                                                                                                                Yes
                                                                                                            @else
                                                                                                                No
                                                                                                            @endif
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </table>
                                                                                    </span>
                                                                                </div>--}}
                                               <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" onclick="editTimeSetAndPeriod('{{$singleTimeSet->id}}')" style="color: #1bafec" data-bs-toggle="modal" data-bs-target="#myInfoTimingSet"></i></a>&nbsp;
                                                @if($singleTimeSet->alloted==0)
                                                    <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" onclick="editTimeSetAndPeriod('{{$singleTimeSet->id}}')" data-bs-toggle="modal" data-bs-target="#myEditTimingSet" style="color: #bd22bd"></i></a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteSingleTimeSet('{{$singleTimeSet->id}}')" style="color: red"></i></a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- table-wrapper -->

                            <!-- section-wrapper -->

                        </div>
                        {{--tab 2--}}
                        <div class="tab-pane" id="sectionSet">
                            <div class="row">
                                <div class="col-md-12 col-lg-12">
                                    <div class="box-body pt-0">
                                        <div  class="waves-effect" style="margin-left: 45%">
                                            <div class="row mt-0">
                                                <div class="col b-r text-center be-3 border-danger">
                                                    <h4 class="font-light">{{count($allClass)}}</h4>
                                                    <h6>Class</h6></div>
                                                <div class="col text-center be-3 border-danger">
                                                    <h4 class="font-light">{{count($allSection)}}</h4>
                                                    <h6>Section</h6></div>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                <thead class="bg-secondary" style="text-align: center">
                                                <tr>
                                                    <th class=""><span>Sl No.</span></th>
                                                    <th class=""><span>Section</span></th>
                                                    <th class=""><span>Class</span></th>
                                                    <th class=""><span>Class Schedule</span></th>
                                                </tr>
                                                </thead>
                                                <tbody style="text-align: center">
                                                @php $sl = 0; @endphp
                                                @foreach($allClass as $singleClass)
                                                    @foreach($allSection as $singleSection)
                                                        @if($singleSection->classid==$singleClass->id)
                                                            <tr>
                                                                <td><span>{{ ++$sl }}</span></td>
                                                                <td><span>{{$singleSection->name}}</span></td>
                                                                <td><span>{{$singleClass->name}}( {{$singleClass->code}} )</span></td>
                                                                <td>
                                                                    @php $write=0; @endphp
                                                                    @can('class-schedule-write')
                                                                        @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                            @php $write=1; @endphp
                                                                        @else
                                                                            @php $write=0; @endphp
                                                                        @endif
                                                                    @else
                                                                        @php $write=0; @endphp
                                                                    @endcan
                                                                    @if($write==1)
                                                                        @php $selectedSetId  =  0;@endphp
                                                                        @foreach($allTimeSet as $singleTimeSet)
                                                                            @foreach($secTimeSet as $singleSecTimeSet)
                                                                                @if(($singleSecTimeSet->section_id==$singleSection->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                                    @php $selectedSetId =   $singleTimeSet->id; @endphp
                                                                                @endif
                                                                            @endforeach
                                                                        @endforeach
                                                                        <select name="" id="" class="form-control select2" style="width: 50%" tabindex="-1" aria-hidden="true" onchange="setSectionTimeSet(this,'{{$singleSection->id}}',{{$selectedSetId}})">
                                                                            <option value="" selected hidden disabled>Select a Time Set</option>
                                                                            @foreach($allTimeSet as $singleTimeSet)
                                                                                @php $ch =   0; @endphp
                                                                                @foreach($secTimeSet as $singleSecTimeSet)
                                                                                    @if(($singleSecTimeSet->section_id==$singleSection->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                                        @php $ch =   1; @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                <option value="{{$singleTimeSet->id}}" @if($ch==1) selected @endif>{{$singleTimeSet->time_set_name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    @else
                                                                        @foreach($allTimeSet as $singleTimeSet)
                                                                            @php $ch =   0; @endphp
                                                                            @foreach($secTimeSet as $singleSecTimeSet)
                                                                                @if(($singleSecTimeSet->section_id==$singleSection->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                                    @php $ch =   1; @endphp
                                                                                @endif
                                                                            @endforeach
                                                                            @if($ch==1)
                                                                                <span>{{$singleTimeSet->time_set_name}}</span>
                                                                            @else
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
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
    </div>

    {{--<div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <span id="timingSet">Timings Set</span>
                            </div>
                            <div class="col-md-6" align="right">
                                @can('class-schedule-write')
                                    @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myNewTimingSet">New Timing Set</button>
                                    @endif
                                @endcan
                            </div>
                        </div>

                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped table-condensed">
                            <tr>
                                <th>sl.no</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                            <tbody>
                            @php $sl =  0;  @endphp
                            @foreach($allTimeSet as $singleTimeSet)
                                @php $sl ++;  @endphp
                                <tr id="singleTimeSet{{$singleTimeSet->id}}">
                                    <td>{{$sl}}</td>
                                    <td>{{$singleTimeSet->time_set_name}}</td>
                                    <td>{{$singleTimeSet->time_set_description}}</td>
                                    <td>
                                        <div class="tooltip1"><i class="fa fa-info-circle" style="color: dodgerblue" aria-hidden="true"></i>
                                            <span class="tooltiptext">
                                                <table>
                                                    <tr>
                                                        <th>Period Name</th>
                                                        <th>Start Time</th>
                                                        <th>End Time</th>
                                                        <th>Break</th>
                                                    </tr>
                                                    @foreach($allTimeSetPeriod as $singleTimeSetPeriod)
                                                        @if($singleTimeSetPeriod->time_set_id==$singleTimeSet->id)
                                                            <tr id="infoTimeSetPeriod{{$singleTimeSetPeriod->id}}">
                                                                <td>{{$singleTimeSetPeriod->period_name}}</td>
                                                                <td>{{$singleTimeSetPeriod->start_time}}</td>
                                                                <td>{{$singleTimeSetPeriod->end_time}}</td>
                                                                <td>
                                                                    @if($singleTimeSetPeriod->break==1)
                                                                        Yes
                                                                    @else
                                                                        No
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </table>
                                            </span>
                                        </div>
                                        @can('class-schedule-write')
                                            @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <i class="fa fa-edit" onclick="editTimeSetAndPeriod('{{$singleTimeSet->id}}')" style="color: blue" data-bs-toggle="modal" data-bs-target="#myEditTimingSet"></i>&nbsp;
                                                <i class="fa fa-trash" onclick="deleteSingleTimeSet('{{$singleTimeSet->id}}')" style="color: red"></i>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div id="divTimingSet" >
            <div class="card">
                <div class="card-header">
                    Section TimeSet
                </div>
                <div class="card-body">
                    --}}{{--@foreach($allDept as $singleDept)
                        --}}{{----}}{{--<div><h4><b>Department : </b>{{$singleDept->name}}</h4></div>--}}{{----}}{{--
                        <div class="row">
                            @foreach($allClass as $singleClass)
                                --}}{{----}}{{--@if($singleClass->departmentid==$singleDept->id)--}}{{----}}{{--
                                    <div class="column" style="background-color:#2bbbab;">
                                        <h5><b>{{$singleClass->name}}( {{$singleClass->code}} )</b></h5>
                                        @foreach($allSection as $singleSection)
                                            @php $check =   0; @endphp
                                            @if($singleSection->classid==$singleClass->id)
                                                <p>{{$singleSection->name}}
                                                    @can('class-schedule-write')
                                                        @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <select name="" id="" onchange="setSectionTimeSet(this,'{{$singleSection->id}}')">
                                                                <option value="" selected hidden>Select a Time Set</option>
                                                                @foreach($allTimeSet as $singleTimeSet)
                                                                    @php $ch =   0; @endphp
                                                                    @foreach($secTimeSet as $singleSecTimeSet)
                                                                        @if(($singleSecTimeSet->section_id==$singleSection->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                            @php $ch =   1; @endphp
                                                                        @endif
                                                                    @endforeach
                                                                    @if($ch==0)
                                                                        <option value="{{$singleTimeSet->id}}">{{$singleTimeSet->time_set_name}}</option>
                                                                    @else
                                                                        <option value="{{$singleTimeSet->id}}" selected>{{$singleTimeSet->time_set_name}}</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        @else
                                                            @foreach($allTimeSet as $singleTimeSet)
                                                                @php $ch =   0; @endphp
                                                                @foreach($secTimeSet as $singleSecTimeSet)
                                                                    @if(($singleSecTimeSet->section_id==$singleSection->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                        @php $ch =   1; @endphp
                                                                    @endif
                                                                @endforeach
                                                                @if($ch==1)
                                                                    <span>{{$singleTimeSet->time_set_name}}</span>
                                                                @else
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @else
                                                        @foreach($allTimeSet as $singleTimeSet)
                                                            @php $ch =   0; @endphp
                                                            @foreach($secTimeSet as $singleSecTimeSet)
                                                                @if(($singleSecTimeSet->section_id==$singleSection->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                    @php $ch =   1; @endphp
                                                                @endif
                                                            @endforeach
                                                            @if($ch==1)
                                                                <span>{{$singleTimeSet->time_set_name}}</span>
                                                            @else
                                                            @endif
                                                        @endforeach
                                                    @endcan
                                                </p>
                                            @endif
                                        @endforeach
                                    </div>
                                --}}{{----}}{{--@endif--}}{{----}}{{--
                            @endforeach
                        </div>
                    @endforeach--}}{{--


                    <div class="row">
                        @foreach($allClass as $singleClass)
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-header">
                                        <span style="font-weight: bold;">{{$singleClass->name}}( {{$singleClass->code}} )</span>
                                    </div>
                                    <div class="card-body">

                                        @foreach($allSection as $singleSection)
                                            @php $check =   0; @endphp
                                            @if($singleSection->classid==$singleClass->id)
                                                <p>{{$singleSection->name}}
                                                    @php $write=0; @endphp
                                                    @can('class-schedule-write')
                                                        @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            @php $write=1; @endphp
                                                        @else
                                                            @php $write=0; @endphp
                                                        @endif
                                                    @else
                                                        @php $write=0; @endphp
                                                    @endcan
                                                    @if($write==1)
                                                        <select name="" id="" onchange="setSectionTimeSet(this,'{{$singleSection->id}}')">
                                                            <option value="" selected hidden>Select a Time Set</option>
                                                            @foreach($allTimeSet as $singleTimeSet)
                                                                @php $ch =   0; @endphp
                                                                @foreach($secTimeSet as $singleSecTimeSet)
                                                                    @if(($singleSecTimeSet->section_id==$singleSection->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                        @php $ch =   1; @endphp
                                                                    @endif
                                                                @endforeach
                                                                <option value="{{$singleTimeSet->id}}" @if($ch==1) selected @endif>{{$singleTimeSet->time_set_name}}</option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        @foreach($allTimeSet as $singleTimeSet)
                                                            @php $ch =   0; @endphp
                                                            @foreach($secTimeSet as $singleSecTimeSet)
                                                                @if(($singleSecTimeSet->section_id==$singleSection->id)&&($singleTimeSet->id==$singleSecTimeSet->time_sets_id))
                                                                    @php $ch =   1; @endphp
                                                                @endif
                                                            @endforeach
                                                            @if($ch==1)
                                                                <span>{{$singleTimeSet->time_set_name}}</span>
                                                            @else

                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </p>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

    </div>--}}

    <div class="modal fade" id="myInfoTimingSet" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-md " role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" id="" style="color: black">View</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label class="text-success form-label">Category Name: </label>
                                    <span id="viewSetName"></span>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label class="text-success form-label">Description: </label>
                                    <span class="block" id="viewSetDescription"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="viewTimeSetTable1">
                                        <thead style="text-align: center">
                                        <tr>
                                            <th>Period Name</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Break</th>
                                        </tr>
                                        </thead>
                                        <tbody id="viewTimeSetTable">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>
    </div>

    <!-- new Modal -->
    <div class="modal fade" id="myNewTimingSet" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" id="" style="color: black">Create Set</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{route('save-new-timing-set')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Category Name</label>
                                    <input type="text" class="form-control" name="setName" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <input type="text" class="form-control" name="setDescription" required>
                                </div>
                            </div>
                        </div>
                        <div class="box">
                            <div class="box-body">
                                    <h4 class="box-title">Available TimeSet</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="timeSetTable">
                                        <thead style="text-align: center">
                                        <tr>
                                            <th>Name</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Break</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                                <input type="text" class="form-control" name="timeSetPeriodName[]" required>
                                            </td>
                                            <td>
                                                <input type="time" class="form-control classTime" name="startTime[]" required>
                                            </td>
                                            <td>
                                                <input type="time" class="form-control classTime" name="endTime[]" required>
                                            </td>
                                            <td>{{--
                                                <input class="custom-control-input form-check-input clsBreak" type="checkbox" value=""
                                                       id="flexCheckDefault">
                                                <input class="custom-control-input form-check-input clsBreak" type="<!--hidden-->" name="breakTime[]" value="0">
                                                <label class="custom-control custom-checkbox form-check-label" for="flexCheckDefault">
                                                </label>--}}
                                                <label class="custom-control custom-checkbox" style="margin-left: 14px">
                                                    <input type="checkbox" class="custom-control-input clsBreak">
                                                    <input type="hidden" name="breakTime[]" value="0">
                                                    <span class="custom-control-label"></span>
                                                </label>
                                                {{--<input type="checkbox" class="form-control" name="breakTime[]" value="1">--}}
                                                {{--<input type="checkbox" name="breakTime[]" value="1" data-bs-toggle="toggle" data-on="Yes" data-off="No">--}}
                                            </td>
                                            <td></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                        <span class="badge badge-primary" id="newSet"> + Add New Set</span>
                    </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Save</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                    </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- edit Modal -->
    <div class="modal fade" id="myEditTimingSet" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" style="color: black">Edit Set</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <form action="{{route('update-timing-set')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Category Name</label>
                                    <input type="text" class="form-control" name="editSetName" id="editSetName" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea name="editSetDescription" id="editSetDescription" cols="30" rows="2" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Available TimeSet</h3>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-condensed" id="editTimeSetTable1">
                                            <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Break</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody id="editTimeSetTable">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="badge badge-primary" id="editNewSet"> + Add New Set</span>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <input type="hidden" id="editTimeSetId" name="editTimeSetId">
                        <input type="hidden" name="enableEdit" id="enableEdit" value="0">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Update</button>
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    {{--<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>--}}
    {{--<script src="https://cdn.jsdelivr.net/gh/dmuy/MDTimePicker/mdtimepicker.js"></script>--}}

    <script>
//   show hide
      /*  $(document).ready(function () {
            var table = $('#example').DataTable();

            $("input.toggle-vis").on('click', function () {
                // Get the column API object
                var column = table.column($(this).attr('data-column'));

                // Toggle the visibility
                column.visible(!column.visible());
            });
        });*/

        function deleteSingleTimeSet(tsID) {
            var c   =  confirm('Deleting this Time Set will delete all Time Set Periods. Do you want to delete ? ');
            var timeSetId  =   tsID;
            if (c===true){
                $.ajax({
                    method    : "delete",
                    url       : "{{route('delete-time-set')}}",
                    dataType  : "json",
                    data: {
                        timeSetId  :  timeSetId,
                        "_token"   :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status==='success'){
                            $('#singleTimeSet'+tsID).remove();
                        }
                        else if(response.status==='alloted'){
                            alert('This time set is Already Assigned to Section. So you cannot delete it.');
                        }
                        else {
                            console.log('error');
                        }

                    }
                });
            }
        }

        function deletePermanentTimeSet(tspID) {
            var c   =  confirm('Do you want to delete ? ');
            var timeSetPeriodId  =   tspID;
            if (c===true){
                $.ajax({
                    method    : "delete",
                    url       : "{{route('delete-time-set-period')}}",
                    dataType  : "json",
                    data: {
                        timeSetPeriodId  :  timeSetPeriodId,
                        "_token"         :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status=='success'){
                            $('#timeSet'+tspID).remove();
                            $('#infoTimeSetPeriod'+tspID).remove();
                        }
                        else {
                            console.log('error');
                        }

                    }
                });
            }
        }

        function editTimeSetAndPeriod(tsId) {
            console.log(tsId);
            var timeSetId  =   tsId;
            $.ajax({
                method    : "get",
                url       : "{{route('retrieve-time-set-and-period')}}",
                dataType  : "json",
                data: {
                    timeSetId : timeSetId,
                    "_token"   : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log("success");
                        console.log(response.allotted);
                        $('#editTimeSetId').val(tsId);
                        $('#editSetName').val(response.retrieveTimeSet.time_set_name);
                        $('#editSetDescription').val(response.retrieveTimeSet.time_set_description);
                        $('#editTimeSetTable').empty();

                        /*if (response.allotted===0){*/
                            $.each(response.retrieveTimeSetPeriod,function (index,value) {
                                $('#editTimeSetTable').append(
                                    '<tr id="timeSet'+value.id+'">'+
                                    '<td>'+
                                    '<input type="text" class="form-control" name="timeSetPeriodName['+value.id+']" value="'+value.period_name+'" required>'+
                                    '</td>'+
                                    '<td>'+
                                    '<input type="time" class="form-control" name="startTime['+value.id+']" value="'+value.start_time+'" required>'+
                                    '</td>'+
                                    '<td>'+
                                    '<input type="time" class="form-control" name="endTime['+value.id+']" value="'+value.end_time+'" required>'+
                                    '</td>'+
                                    '<td>'+
                                    /*'<input readonly type="text" size="2" value="'+value.break+'">'+*/
                                    '<label class="custom-control custom-checkbox" style="margin-left: 14px">' +
                                    '<input type="checkbox" class="custom-control-input clsBreak"' +
                                    (value.break == 1 ? 'checked': '') +
                                    '>' +
                                    '<input type="hidden" name="editBreakTime[]" value="'+value.break+'">'+
                                    /*'<input type="" name="editBreakTime[]" value="'+value.break+'">'+*/
                                    '<span class="custom-control-label"></span>' +
                                    '</label>'+
                                    '</td>'+
                                    '<td>'+
                                    '<i class="fa fa-trash" style="color: red" onclick="deletePermanentTimeSet('+value.id+')"></i>'+
                                    '</td>'+
                                    '</tr>'
                                );
                            })
                        /*}*/
                        /*else if (response.allotted===1){
                            $.each(response.retrieveTimeSetPeriod,function (index,value) {
                                $('#editTimeSetTable').append(
                                    '<tr id="timeSet'+value.id+'">'+
                                    '<td>'+
                                    '<input type="text" name="timeSetPeriodName['+value.id+']" value="'+value.period_name+'" size="4">'+
                                    '</td>'+
                                    '<td>'+
                                    '<input type="text" size="7" class="classTime" readonly name="startTime['+value.id+']" value="'+value.start_time+'">'+
                                    '</td>'+
                                    '<td>'+
                                    '<input type="text" size="7" class="classTime" readonly name="endTime['+value.id+']" value="'+value.end_time+'">'+
                                    '</td>'+
                                    '<td>'+
                                    '<input readonly type="text" size="2" value="'+value.break+'">'+
                                    '</td>'+
                                    '<td>'+
                                    /!*'<i class="fa fa-trash" style="color: red" onclick="deletePermanentTimeSet('+value.id+')"></i>'+*!/
                                    '</td>'+
                                    '</tr>'
                                );
                            })
                        }*/

                        //view start
                        $('#viewSetName').text(response.retrieveTimeSet.time_set_name);
                        $('#viewSetDescription').text(response.retrieveTimeSet.time_set_description);
                        $('#viewTimeSetTable').empty();
                        $.each(response.retrieveTimeSetPeriod,function (index,value) {
                            $('#viewTimeSetTable').append(
                                '<tr>'+
                                '<td>'+value.period_name+'</td>'+
                                '<td>'+value.start_time+'</td>'+
                                '<td>'+value.end_time+'</td>'+
                                '<td>'+
                                (value.break == 1 ? 'break': '') +

                                '</td>'+
                                '</tr>'
                            );
                        })
                        //view end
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

        function deleteTimeSet(tsId) {
            var c   =  confirm('Do you want to delete ? ');
            if (c===true){
                $('#timeSet'+tsId).remove();
            }
        }

        function deleteEditTimeSet(tspId) {
            var c   =  confirm('Do you want to delete ? ');
            if (c===true){
                $('#editTimeSet'+tspId).remove();
            }
        }

        function setSectionTimeSet(that,sId,selectedTimeSetId) {
            var timeSetId  =   $(that).val();
            var secId      =   sId;
            console.log(timeSetId,selectedTimeSetId);
            if((timeSetId!=="")&&(timeSetId!==null)&&(timeSetId!=selectedTimeSetId)) {
                //console.log(timeSetId,sId);
                if(confirm("Changing Timing Set will delete future alloted periods. Do you still want to change")) {
                    $.ajax({
                        method: "post",
                        url: "{{route('save-section-time-set')}}",
                        dataType: "json",
                        data: {
                            timeSetId: timeSetId,
                            sectionId: secId,
                            "_token": "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status == "success") {
                                console.log(response.message);
                                alert(response.message);
                            } else if (response.status == "exist") {
                                console.log(response.message);
                                alert(response.message);
                            } else if (response.status == "error") {
                                console.log(response.message);
                                alert(response.message);
                            } else {
                                alert('other');
                            }
                            /*else if (response.status == "NotFound") {
                                console.log("Not Found");
                            } else if (response.status == "dataExist") {
                                $(that).val(response.timeSetId);
                                console.log("Period Already Assigned .");
                                alert('Periods Already exist. You have to delete all assigned periods in order to change Time Set.');
                            }*/
                        },
                        error: function () {
                            console.log('error');
                        }
                    })
                }
            }
        }

        $(function(){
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
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

            /*$('.classTime').mdtimepicker();*/

            var code=1;

            var editSl=0;
            $('#editNewSet').click(function () {
                editSl++;
                var a   = $('#enableEdit').val();
                a ++;
                $('#enableEdit').val(a);
                $('#editTimeSetTable').append(
                    '<tr id="editTimeSet'+editSl+'">'+
                    '<td>'+
                    '<input type="text" class="form-control" name="editTimeSetPeriodName[]" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="time" class="form-control classTime" name="editStartTime[]" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="time" class="form-control classTime" name="editEndTime[]" required>'+
                    '</td>'+
                    '<td>'+
                    '<label class="custom-control custom-checkbox" style="margin-left: 14px">' +
                    '<input type="checkbox" class="custom-control-input clsBreak">' +
                    '<input type="hidden" name="editBreakTime[]" value="'+code+'">'+
                    '<span class="custom-control-label"></span>' +
                    '</label>'+
                    '</td>'+
                    '<td>'+
                    '<i class="fa fa-trash" style="color: red" onclick="deleteEditTimeSet('+editSl+')"></i>'+
                    '</td>'+
                    '</tr>'
                );
            });

            $('#newSet').click(function () {
                code++;
                $('#timeSetTable').append(
                    '<tr id="timeSet'+code+'">'+
                    '<td>'+
                    '<input type="text" class="form-control" name="timeSetPeriodName[]" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="time" class="form-control classTime" name="startTime[]" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="time" class="form-control classTime" name="endTime[]" required>'+
                    '</td>'+
                    '<td>'+
                    '<label class="custom-control custom-checkbox" style="margin-left: 14px">' +
                    '<input type="checkbox" class="custom-control-input clsBreak">' +
                    '<input type="hidden" name="breakTime[]" value="0">'+
                    '<span class="custom-control-label"></span>' +
                    '</label>'+
                    '</td>'+
                    '<td>'+
                    '<i class="fa fa-trash" style="color: red" onclick="deleteTimeSet('+code+')"></i>'+
                    '</td>'+
                    '</tr>'
                );
            });

            $('#timeSetTable').on('change','.clsBreak',function () {
                if ($(this).is(':checked')){
                    $(this).parent().find('input[type=hidden]').val(1);
                    $(this).val(0);
                    console.log('checked');
                }
                else{
                    $(this).parent().find('input[type=hidden]').val(0);
                    //$(this).val("asasasasasahsag-aadjhj");
                    console.log('unchecked');
                }

            });
            $('#editTimeSetTable').on('change','.clsBreak',function () {
                if ($(this).is(':checked')){
                    $(this).parent().find('input[type=hidden]').val(1);
                    $(this).val(0);
                    console.log('checked');
                }
                else{
                    $(this).parent().find('input[type=hidden]').val(0);
                    //$(this).val("asasasasasahsag-aadjhj");
                    console.log('unchecked');
                }

            });

            $('#timeTable').click(function () {
                $('#divTimeTable').prop('hidden',false);
                $('#divTimingSet').prop('hidden',true);
            });

            $('#timingSet').click(function () {
                $('#divTimeTable').prop('hidden',true);
                $('#divTimingSet').prop('hidden',false);
            });

        });

    </script>


@endsection


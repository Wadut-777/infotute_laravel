@extends('layouts.master1')
@section('title')
    Class Schedules
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
        .tooltip1 {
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

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
        }

        .tooltip1:hover .tooltiptext {
            visibility: visible;
        }
    </style>
    {{--<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.css"/>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
          integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">--}}
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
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
                                        <button class="btn btn-primary" data-toggle="modal" data-target="#myNewTimingSet">New Timing Set</button>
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
                                                <i class="fa fa-edit" onclick="editTimeSetAndPeriod('{{$singleTimeSet->id}}')" style="color: blue" data-toggle="modal" data-target="#myEditTimingSet"></i>&nbsp;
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
                    {{--@foreach($allDept as $singleDept)
                        --}}{{--<div><h4><b>Department : </b>{{$singleDept->name}}</h4></div>--}}{{--
                        <div class="row">
                            @foreach($allClass as $singleClass)
                                --}}{{--@if($singleClass->departmentid==$singleDept->id)--}}{{--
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
                                --}}{{--@endif--}}{{--
                            @endforeach
                        </div>
                    @endforeach--}}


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
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        <!-- new Modal -->
        <div class="modal fade" id="myNewTimingSet" role="dialog" style="margin-top: 3%">
                <div class="modal-dialog">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title"><b>Create Set</b></h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form action="{{route('save-new-timing-set')}}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Category Name</label>
                                    <input type="text" class="form-control" name="setName" required>
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="setDescription" id="" cols="30" rows="5" class="form-control" required></textarea>
                                </div>
                                <span style="font-weight: bold;display: block">Available TimeSet</span>
                                <table class="table table-bordered table-striped table-condensed" id="timeSetTable">
                                    <th>Name</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Break</th>
                                    <th>Action</th>
                                    <tr>
                                        <td>
                                            <input type="text" name="timeSetPeriodName[]" size="7" required>
                                        </td>
                                        <td>
                                            <input type="text" name="startTime[]" size="7" class="classTime" required>
                                        </td>
                                        <td>
                                            <input type="text" name="endTime[]" size="7" class="classTime" required>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="breakTime[]" value="1">
                                            {{--<input type="checkbox" name="breakTime[]" value="1" data-toggle="toggle" data-on="Yes" data-off="No">--}}
                                        </td>
                                        <td></td>
                                    </tr>
                                </table>

                                <span id="newSet" style="color: #0000FF"> + Add New Set</span>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

        <!-- edit Modal -->
        <div class="modal fade" id="myEditTimingSet" role="dialog" style="margin-top: 3%">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><b>Edit Set</b></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <form action="{{route('update-timing-set')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <b>Category Name</b>
                                <input type="text" class="form-control" name="editSetName" id="editSetName" required>
                            </div>
                            <div class="form-group">
                                <b>Description</b>
                                <textarea name="editSetDescription" id="editSetDescription" cols="30" rows="5" class="form-control" required></textarea>
                            </div>

                            <span style="display: block;font-weight: bold">Available TimeSet</span>
                            <table class="table table-bordered table-striped table-condensed" id="editTimeSetTable1">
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
                            <span id="editNewSet" style="color: #0000FF"> + Add New Set</span>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="editTimeSetId" name="editTimeSetId">
                            <input type="hidden" name="enableEdit" id="enableEdit" value="0">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>--}}
    <script src="https://cdn.jsdelivr.net/gh/dmuy/MDTimePicker/mdtimepicker.js"></script>

    <script>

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

                        if (response.allotted===0){
                            $.each(response.retrieveTimeSetPeriod,function (index,value) {
                                $('#editTimeSetTable').append(
                                    '<tr id="timeSet'+value.id+'">'+
                                    '<td>'+
                                    '<input type="text" name="timeSetPeriodName['+value.id+']" value="'+value.period_name+'" size="4">'+
                                    '</td>'+
                                    '<td>'+
                                    '<input type="text" size="7" class="classTime" name="startTime['+value.id+']" value="'+value.start_time+'">'+
                                    '</td>'+
                                    '<td>'+
                                    '<input type="text" size="7" class="classTime" name="endTime['+value.id+']" value="'+value.end_time+'">'+
                                    '</td>'+
                                    '<td>'+
                                    '<input readonly type="text" size="2" value="'+value.break+'">'+
                                    '</td>'+
                                    '<td>'+
                                    '<i class="fa fa-trash" style="color: red" onclick="deletePermanentTimeSet('+value.id+')"></i>'+
                                    '</td>'+
                                    '</tr>'
                                );
                            })
                        }
                        else if (response.allotted===1){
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
                                    /*'<i class="fa fa-trash" style="color: red" onclick="deletePermanentTimeSet('+value.id+')"></i>'+*/
                                    '</td>'+
                                    '</tr>'
                                );
                            })
                        }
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

        function setSectionTimeSet(that,sId) {
            console.log($(that).val());
            console.log(sId);
            var timeSetId  =   $(that).val();
            var secId      =   sId;
            $.ajax({
                method    : "post",
                url       : "{{route('save-section-time-set')}}",
                dataType  : "json",
                data: {
                    timeSetId  :  timeSetId,
                    sectionId  :  secId,
                    "_token"   :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log("success");
                        alert('success');
                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }
                    else if(response.status=="NotFound"){
                        console.log("Not Found");
                    }
                    else if(response.status=="dataExist"){
                        $(that).val(response.timeSetId);
                        console.log("Period Already Assigned .");
                        alert('Periods Already exist. You have to delete all assigned periods in order to change Time Set.');
                    }
                },
                error: function () {
                    console.log('error');
                }
            })
        }

        $(document).ready(function(){
            $('.classTime').mdtimepicker();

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
                    '<input type="text" name="editTimeSetPeriodName[]" size="7" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="text" size="7" class="classTime" name="editStartTime[]" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="text" size="7" class="classTime" name="editEndTime[]" required>'+
                    '</td>'+
                    '<td>'+
                    '<input type="checkbox" name="editBreakTime[]" value="'+code+'">'+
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
                    '<input type="text" name="timeSetPeriodName[]" size="7">'+
                    '</td>'+
                    '<td>'+
                    '<input type="text" size="7" class="classTime" name="startTime[]">'+
                    '</td>'+
                    '<td>'+
                    '<input type="text" size="7" class="classTime" name="endTime[]">'+
                    '</td>'+
                    '<td>'+
                    '<input type="checkbox" name="breakTime[]" value="'+code+'">'+
                    '</td>'+
                    '<td>'+
                    '<i class="fa fa-trash" style="color: red" onclick="deleteTimeSet('+code+')"></i>'+
                    '</td>'+
                    '</tr>'
                );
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


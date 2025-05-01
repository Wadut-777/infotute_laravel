@extends('layouts.master1')

@section('title')
    Hostel Rooms Allocation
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
        <span id="msg" style="color: green"></span>

        <div class="card">
            <div class="card-header">
                <span>Hostel Room Allocation</span>
            </div>
            <div class="card-body">
                <form id="myForm" action="{{route('retrieve-all-students')}}" method="post">
                    @csrf
                    <div class="row">
                        @if($show==0)
                            @include('deptclass.academic_header')
                            {{--<div class="col-md-1" align="right">
                                <span>Class:</span>
                            </div>
                            <div class="col-md-3">
                                <select id="clas" name="clas" class="select2" required>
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
                                    --}}{{--<option value="">--Select--</option>--}}{{--
                                </select>
                            </div>
                            <div class="col-md-1" align="right">
                                <span >Section:</span>
                            </div>
                            <div class="col-md-3">
                                <select id="section" name="section" class="select2" required>
                                    <option value="" selected disabled hidden>Select a Section</option>
                                </select>
                            </div>--}}

                        @elseif($show==1)
                            <div class="col-md-1">
                                <span>Class:</span>
                            </div>
                            <div class="col-md-3">
                                <select id="clas" name="clas" class="select2" required>
                                    <option value="" selected disabled hidden>Select a Class</option>
                                    @foreach($allDept as $singleDept)
                                        <optgroup label="{{$singleDept->name}}">
                                            @foreach($allClasses as $singleClass)
                                                @if($singleClass->departmentid==$singleDept->id)
                                                    @if($clas==$singleClass->id)
                                                        <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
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
                                                @if($clas==$singleClass->id)
                                                    <option value="{{$singleClass->id}}" selected>{{$singleClass->name}}</option>
                                                @else
                                                    <option value="{{$singleClass->id}}">{{$singleClass->name}}</option>
                                                @endif
                                            @endif
                                        @endforeach
                                    </optgroup>

                                </select>
                            </div>
                            <div class="col-md-1">
                                <span>Section:</span>
                            </div>
                            <div class="col-md-3">
                                <select id="section" name="section" class="select2" required>
                                    <option value="" selected disabled hidden>Select a Section</option>
                                    @foreach($allClassSections as $singleSection)
                                        @if($section==$singleSection->id)
                                            <option value="{{$singleSection->id}}" selected>{{$singleSection->name}}</option>
                                        @else
                                            <option value="{{$singleSection->id}}">{{$singleSection->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                        @endif
                        <div class="col-md-4">
                            <input type="submit" value="Get" class="btn-lg btn-success">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($show==1)
            <div class="card-body" style="margin-top: 1%">
                <table style="width:100%" id="subject_list" class="table table-bordered table-striped table-condensed">
                    <tr>
                        <th>sl.no</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Hostel</th>
                        <th>Hostel Room</th>
                        @can('hostel-write')<th>Assign Hostel</th>@endcan
                    </tr>
                    @php $sl=0; @endphp
                    @foreach($allStudents as $singleStudent)
                        @foreach($studentFirstName as $sfn)
                            @if($singleStudent->id==$sfn->student_id)
                                @foreach($studentLastName as $sln)
                                    @if($sfn->student_id==$sln->student_id)
                                        @php $sl++; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            <td><a href="{{route('single-student-hostel',$sln->student_id)}}">{{$sfn->value}} {{$sln->value}}</a></td>
                                            <td>{{$singleStudent->roll_no}}</td>
                                            @php $flag       =   0; @endphp
                                            @php $hostel     =   0; @endphp
                                            @php $hostelRoom =   0; @endphp
                                            @foreach($allStudentsHostelRoomAllocated as $singleStudentHostelRoomAllocated)
                                                @if($singleStudentHostelRoomAllocated->student_id==$sfn->student_id)
                                                    @php $flag       =   $sfn->student_id; @endphp
                                                    @php $hostel     =   $singleStudentHostelRoomAllocated->hostel_name; @endphp
                                                    @php $hostelRoom =   $singleStudentHostelRoomAllocated->room_number; @endphp
                                                @else

                                                @endif
                                            @endforeach
                                            <td>
                                                @if($flag==$sln->student_id)
                                                    {{$hostel}}
                                                @else

                                                @endif
                                            </td>
                                            <td>
                                                @if($flag==$sln->student_id)
                                                    {{$hostelRoom}}
                                                @else

                                                @endif
                                            </td>
                                            @can('hostel-write')
                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <td>
                                                        @if($flag==$sln->student_id)
                                                            <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModalEdit" onclick="getStudentID('{{$sfn->student_id}}','edit')">Change</button>
                                                        @else
                                                            <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal" onclick="getStudentID('{{$sfn->student_id}}','new')">Assign Hostel</button>
                                                        @endif
                                                    </td>
                                                @endif
                                            @endcan
                                        </tr>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    @endforeach

                </table>

                <form id="myForm" action="{{route('allocate-hostel-room')}}" method="post">
                @csrf
                <!-- Modal -->
                    <div class="modal fade" id="myModal" role="dialog">
                        <br><br><br>
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Allocate Hostel Room</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <p>
                                        <b>Hostel : </b>
                                        <select name="hostel" id="hostel" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select a Hostel</option>
                                            @foreach($retrieveAllHostels as $retrieveSingleHostel)
                                                <option value="{{$retrieveSingleHostel->id}}">{{$retrieveSingleHostel->hostel_name}}</option>
                                            @endforeach
                                        </select>
                                        <b>Floor : </b>
                                        <select name="hostelFloor" id="hostelFloor" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select Floor</option>
                                        </select>
                                        <b>Hostel Room : </b>
                                        <select name="hostelRoom" id="hostelRoom" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select a Room</option>
                                        </select>
                                    </p>
                                    <p id="capacity" hidden>
                                        Capacity :
                                        <span id="hostelRoomCapacity">
                                </span>
                                        Remaining :
                                        <span id="hostelRoomCapacityRemaining">
                                </span>
                                    </p>
                                    <input id="studentId" name="studentId" type="hidden" value="">
                                </div>
                                <div class="modal-footer">
                                    <button id="btnSave" type="submit" class="btn btn-primary" disabled>Add To Room</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <form id="myForm" action="{{route('update-allocated-hostel-room')}}" method="post">
                @csrf
                <!-- Modal -->
                    <div class="modal fade" id="myModalEdit" role="dialog">
                        <br><br><br>
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Change Hostel Room</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <p>
                                        <b>Hostel : </b>
                                        <select name="editHostel" id="editHostel" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select a Hostel</option>
                                            @foreach($retrieveAllHostels as $retrieveSingleHostel)
                                                <option value="{{$retrieveSingleHostel->id}}">{{$retrieveSingleHostel->hostel_name}}</option>
                                            @endforeach
                                        </select>
                                        <b>Floor : </b>
                                        <select name="editHostelFloor" id="editHostelFloor" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select Floor</option>
                                        </select>
                                        <b>Hostel Room : </b>
                                        <select name="editHostelRoom" id="editHostelRoom" class="form-control">
                                            <option value="" selected="" disabled="" hidden="">Select a Room</option>
                                        </select>
                                    </p>
                                    <p id="editCapacity">
                                        Capacity :
                                        <span id="editHostelRoomCapacity">
                                </span>
                                        Remaining :
                                        <span id="editHostelRoomCapacityRemaining">
                                </span>
                                    </p>
                                    <input id="editStudentId" name="editStudentId" type="hidden" value="">
                                </div>
                                <div class="modal-footer">
                                    <button id="btnUpdate" type="submit" class="btn btn-primary" disabled>Update</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif

    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script>

        function getStudentID(sID,type) {
            if(type=='new') {
                $('#studentId').val(sID);
                console.log("save"+sID);
            }
            else if (type=='edit'){
                $('#editStudentId').val(sID);
                console.log("edit"+sID);
                $.ajax({
                    method      :   "GET",
                    url         :   "{{route('edit-hostel-room-allocation')}}",
                    dataType    :   "json",
                    data: {
                        studentID   :   sID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before Send");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("success");
                            $('#editHostelRoom').empty();
                            $.each(response.allHostelRooms,function (index,singleHostelRoom) {
                                $('#editHostelRoom').append('<option value="'+singleHostelRoom.hrid+'">'+singleHostelRoom.hrn+' ( '+singleHostelRoom.hrt+' ) </option>')
                            });
                            $('#editHostelRoom').val(response.hostelRoomId);

                            $.each(response.allHostelFloors,function (index,singleHostelFloor) {
                                $('#editHostelFloor').append('<option value="'+singleHostelFloor.id+'">'+singleHostelFloor.floor_name+' ( Floor : '+singleHostelFloor.floor_number+' ) </option>')
                            });
                            $('#editHostelFloor').val(response.hostelFloorId);

                            $('#editHostel').val(response.hostelId);
                            $('#editHostelRoomCapacity').html(response.hostelRoomCapacity);
                            $('#editHostelRoomCapacityRemaining').html(response.hostelRoomCapacityRemaining);

                        }
                        else if(response.status=="fail"){
                            console.log("fail");
                        }
                    },
                    error: function () {
                    }
                })
            }
        }

        $(function () {

            //retrieve room capacity an remaining capacity
            $("#hostelRoom").change(function(){
                $('#capacity').prop('hidden',false);
                var hrID     =   $("#hostelRoom").val();
                var url      =   "{{route('retrieve-hostel-room-capacity-and-remaining-capacity')}}";

                $.get(url,{
                    hostelRoomID  :   hrID
                },function (data) {
                    console.log(data.hostelRoomCapacity);
                    $('#hostelRoomCapacity').html(data.hostelRoomCapacity);
                    $('#hostelRoomCapacityRemaining').html(data.hostelRoomCapacityRemaining);
                    if(data.hostelRoomCapacityRemaining>0){
                        $('#btnSave').prop('disabled',false);
                    }
                })
            });

            $("#editHostelRoom").change(function(){
                var hrID     =   $("#editHostelRoom").val();
                var url      =   "{{route('retrieve-hostel-room-capacity-and-remaining-capacity')}}";
                $('#editCapacity').prop('hidden',false);
                $.get(url,{
                    hostelRoomID  :   hrID
                },function (data) {
                    $('#editHostelRoomCapacity').html(data.hostelRoomCapacity);
                    $('#editHostelRoomCapacityRemaining').html(data.hostelRoomCapacityRemaining);
                    if(data.hostelRoomCapacityRemaining>0){
                        $('#btnUpdate').prop('disabled',false);
                    }
                })
            });

            //retrieve section based on class
            /*$("#clas").change(function(){
                //alert($("#clas").val());
                var cid     =   $("#clas").val();
                var url     =   "{{route('retrieve-section')}}";

                $.get(url,{
                    ClasId  :   cid
                },function (data) {
                    $('#section').empty();

                    $('#section').append('<option value="" selected disabled hidden>Select a Section</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#section').append('<option value="'+sectionObj.id+'">'+sectionObj.name+'</option>')
                    });
                })
            });*/

            $("#hostel").change(function(){
                $('#btnSave').prop('disabled',true);
                $('#capacity').prop('hidden',true   );
                var hid     =   $("#hostel").val();
                var url     =   "{{route('retrieve-hostel-floors')}}";

                $.get(url,{
                        hostelId  :   hid
                    },
                    function (data) {
                        $('#hostelFloor').empty();
                        $('#hostelRoom').empty();

                        $('#hostelFloor').append('<option value="" selected disabled hidden>Select Floor</option>');
                        $('#hostelRoom').append('<option value="" selected disabled hidden>Select a Room</option>');
                        $.each(data,function (index,hostelFloor) {
                            $('#hostelFloor').append('<option value="'+hostelFloor.id+'">'+hostelFloor.floor_name+' ( Floor '+hostelFloor.floor_number+')</option>')
                        });
                    })
            });

            //retrieve hostel room based on floor
            $("#hostelFloor").change(function(){
                //alert($("#clas").val());
                var hfid     =   $("#hostelFloor").val();
                var url     =   "{{route('retrieve-hostel-room')}}";

                $.get(url,{
                    hostelFloorID  :   hfid
                },function (data) {
                    $('#hostelRoom').empty();

                    $('#hostelRoom').append('<option value="" selected disabled hidden>Select a Room</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#hostelRoom').append('<option value="'+sectionObj.hrid+'">'+sectionObj.hrn+' ('+sectionObj.hrt+')</option>')
                    });
                })
            });

            $("#editHostel").change(function(){
                $('#btnUpdate').prop('disabled',true);
                $('#editCapacity').prop('hidden',true);

                var hid     =   $("#editHostel").val();
                var url     =   "{{route('retrieve-hostel-floors')}}";

                $.get(url,{
                        hostelId  :   hid
                    },
                    function (data) {
                        $('#editHostelFloor').empty();
                        $('#editHostelRoom').empty();

                        $('#editHostelFloor').append('<option value="" selected disabled hidden>Select Floor</option>');
                        $('#editHostelRoom').append('<option value="" selected disabled hidden>Select a Room</option>');
                        $.each(data,function (index,hostelFloor) {
                            $('#editHostelFloor').append('<option value="'+hostelFloor.id+'">'+hostelFloor.floor_name+' ( Floor '+hostelFloor.floor_number+')</option>')
                        });
                    })
            });

            $("#editHostelFloor").change(function(){
                //alert($("#clas").val());
                var hfid     =   $("#editHostelFloor").val();
                var url     =   "{{route('retrieve-hostel-room')}}";

                $.get(url,{
                    hostelFloorID  :   hfid
                },function (data) {
                    $('#editHostelRoom').empty();

                    $('#editHostelRoom').append('<option value="" selected disabled hidden>Select a Room</option>');
                    $.each(data,function (index,sectionObj) {
                        $('#editHostelRoom').append('<option value="'+sectionObj.hrid+'">'+sectionObj.hrn+' ('+sectionObj.hrt+')</option>')
                    });
                })
            });
        });

    </script>
@endsection

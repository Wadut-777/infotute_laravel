@extends('layouts_new.master')
@section('title')
    Attendance Settings
@endsection
@section('custom-style')
    <style>
        .field-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        /*.card-body{
            padding-top: 0.5rem;
        }*/

    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="{{asset("/new_UI/images/student attendance setting.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Attendance Settings</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Attendance</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Settings</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                  {{--  @include('attendance.attendance-teacher_topbar')
--}}
                    <div class="card-body pt-0">
                        <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                        <div class="row">
                            <div class="col-md-6">
                                <h3>Attendance Status for ({{$type}})</h3>
                            </div>
                            <div class="col-md-6" align="right">
                                @can('attendance-write')
                                    @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <span id="showNewAttendanceStatus" class="btn btn-primary btn-sm ml-2" data-bs-toggle="modal" data-bs-target="#newAttendanceStatusModal">+ new Status</span>
                                    @endif
                                @endcan
                            </div>
                        </div>
                        <div class="expanel expanel-default">
                            <div class="expanel-heading">
                                <div class="row">
                                    <div class="col-md-10 col-sm-10">
                                        <span>Manage required attendance status (e.g. Present, Absent, Casual Leave, Holiday, Late etc..)</span>
                                    </div>
                                    <div class="col-md-2 col-sm-2">
                                        @can('attendance-write')
                                            @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <div class="box-controls pull-right">
                                                    <label class="switch switch-border switch-success mt-2 p-1">
                                                        <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                                        <span class="switch-indicator"></span>
                                                        <span class="switch-description"></span>
                                                    </label>
                                                    <span class="margin-adjustment me-1">Edit Data</span>
                                                </div>
                                            @endif
                                        @endcan
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="allStatus" class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>Sl.No.</th>
                                    <th>Status</th>
                                    <th>ShortCode</th>
                                    <th>Color</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center; font-weight: bold;">
                                @php $sl=0; @endphp
                                @foreach($allAttendanceStatus as $singleAttendanceStatus)
                                    @php $sl++; @endphp
                                    <tr id="singleStatus{{$singleAttendanceStatus->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            @php $write    =   false; @endphp
                                            @can('attendance-write')
                                                @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    @php $write    =   true; @endphp

                                                @else
                                                    @php $write    =   false; @endphp
                                                @endif
                                            @else
                                                @php $write    =   false; @endphp
                                            @endcan
                                            @if($write)
                                                <input type="text" onblur="updateStatusName(this,'{{$singleAttendanceStatus->id}}')" value="{{$singleAttendanceStatus->status_name}}" class="field-disabled clsEnable"  style="text-align: center; font-weight: bold" disabled>
                                            @else
                                                <span>{{$singleAttendanceStatus->status_name}}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($singleAttendanceStatus->deletable=="no")
                                                @php $write    =   false; @endphp
                                            @endif
                                            @if($write)
                                                <input type="text" onblur="updateStatusCode(this,'{{$singleAttendanceStatus->id}}')" value="{{$singleAttendanceStatus->status_code}}" class="field-disabled clsEnable" style="text-align: center; font-weight: bold" disabled>
                                            @else
                                                <span>{{$singleAttendanceStatus->status_code}}</span>
                                            @endif

                                        </td>
                                        <td align="center">
                                            @can('attendance-write')
                                                @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                                    <input class="form-control" type="color" onchange="updateStatusColor(this,'{{$singleAttendanceStatus->id}}')" name="status_color" id="status_color" value="{{$singleAttendanceStatus->status_color}}" style="width: 50px;">
                                                @else
                                                    <span style="background-color: {{$singleAttendanceStatus->status_color}};color:white; font-size: 15px;">{{$singleAttendanceStatus->status_code}}</span>
                                                @endif
                                            @else
                                                <span style="background-color: {{$singleAttendanceStatus->status_color}};color:white; font-size: 15px;">{{$singleAttendanceStatus->status_code}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @can('attendance-write')
                                                @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    @if($singleAttendanceStatus->deletable=="yes")
                                                        <a><i class="glyphicon glyphicon-trash"  onclick="deleteAttendanceStatus({{$singleAttendanceStatus->id}})" style="color: red"></i></a>
                                                    @endif
                                                @endif
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <label hidden id="lastSl">{{$sl}}</label>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                    <div class="card-header">
                        <h3 class="card-title">Attendance Sessions/Meetings</h3>
                    </div>
                    <div class="card-body">
                        <div class="expanel expanel-default">
                            <div class="expanel-heading">
                                <b>Manage settings like whether you want Subjects wise attendance or not and set sessions if you need attendance for multiple times each day</b>
                            </div>
                        </div>

                        <table width="100%" class="table table-bordered table-striped table-condensed">
                            @if($type<>"staff")
                                <tr>
                                    <td>Subjects wise attendance?  </td>
                                    <td>
{{--                                        @if($manageAttendance->subject_wise==0)--}}
                                            @can('attendance-write')
                                                @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="radio" name="subjectWiseAttendance" id="subjectYes" @if($manageAttendance->subject_wise==1) checked @endif value="yes"><label for="subjectYes">Yes</label>
                                                    <input type="radio" name="subjectWiseAttendance" id="subjectNo" @if($manageAttendance->subject_wise==0) checked @endif value="no">
                                                    <label for="subjectNo">NO</label>
                                                @else
                                                    <span>
                                                        @if($manageAttendance->subject_wise==0)
                                                            No
                                                        @else
                                                            Yes
                                                        @endif
                                                    </span>
                                                @endif
                                            @else
                                                <span>
                                                    @if($manageAttendance->subject_wise==0)
                                                        No
                                                    @else
                                                        Yes
                                                    @endif
                                                </span>
                                            @endcan
                                        {{--@else
                                            @can('attendance-write')
                                                @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="radio" name="subjectWiseAttendance" checked value="yes">Yes
                                                    <input type="radio" name="subjectWiseAttendance" value="no">No
                                                @else
                                                    <span>Yes</span>
                                                @endif
                                            @else
                                                <span>Yes</span>
                                            @endcan
                                        @endif--}}
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <td>Multiple sessions each day?  </td>
                                <td>
                                   {{-- @if($manageAttendance->session_wise==0)--}}
                                        @can('attendance-write')
                                            @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="sessionWiseAttendance" id="sessionYes"  @if($manageAttendance->session_wise==1) checked @endif value="yes">
                                            <label for="sessionYes">Yes</label>
                                                <input type="radio" name="sessionWiseAttendance" id="sessionNo" @if($manageAttendance->session_wise==0) checked @endif value="no">
                                            <label for="sessionNo">No</label>
                                            @else
                                            <span>
                                                @if($manageAttendance->session_wise==0)
                                                    No
                                                @else
                                                    Yes
                                                @endif
                                                </span>
                                            @endif
                                        @else
                                        <span>
                                            @if($manageAttendance->session_wise==0)
                                                No
                                            @else
                                                Yes
                                            @endif
                                                </span>
                                        @endcan
                                    {{--@else
                                        @can('attendance-write')
                                            @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <input type="radio" name="sessionWiseAttendance" checked value="yes">Yes
                                                <input type="radio" name="sessionWiseAttendance" value="no">No
                                            @else
                                                <span>Yes</span>
                                            @endif
                                        @else
                                            <span>Yes</span>
                                        @endcan
                                    @endif--}}
                                </td>
                            </tr>
                        </table>

                        <div id="allAttendanceSession" >
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <h3 class="card-title">Manage Sessions</h3>
                                </div>

                                <div class="col-md-6 col-sm-6">
                                    @can('attendance-write')
                                        @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div align="right">
                                                <span id="showNewAttendanceSession" class="btn btn-secondary btn-sm ml-2" data-bs-toggle="modal" data-bs-target="#newSessionModal">+ new Session</span>
                                            </div>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="col-md-4 col-sm-4 float-right">
                                        {{--<label class="custom-switch" style="margin-top: 10%">
                                            <span class="custom-switch-description">Edit Data </span> &nbsp;
                                            <input type="checkbox" id="enableEdit" name="custom-switch-checkbox enableEdit" class="custom-switch-input enableEdit">
                                            <span class="custom-switch-indicator"></span>
                                        </label>--}}
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive" style="margin-top: 2%">
                                <table style="width:100%" class="table table-bordered table-striped table-condensed" id="singleSessionTable">
                                    <tr>
                                        <th>Sr.No.</th>
                                        <th>Name</th>
                                        <th>Actions</th>
                                    </tr>
                                    @php $sl1=0; @endphp
                                    @foreach($allAttendanceSession as $singleAttendanceSession)
                                        @php $sl1++; @endphp
                                        <tr id="singleSession{{$singleAttendanceSession->id}}">
                                            <td>{{$sl1}}</td>
                                            <td>
                                                @can('attendance-write')
                                                    @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <input type="text" onblur="updateSessionName(this,{{$singleAttendanceSession->id}})" value="{{$singleAttendanceSession->session_name}}" class="field-disabled clsEnable">
                                                    @else
                                                        <span>{{$singleAttendanceSession->session_name}}</span>
                                                    @endif
                                                @else
                                                    <span>{{$singleAttendanceSession->session_name}}</span>
                                                @endcan
                                            </td>
                                            <td>
                                                @can('attendance-write')
                                                    @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <span style="color:red;padding-left: 7px"><i class="fa fa-trash" onclick="deleteAttendanceSession({{$singleAttendanceSession->id}})"></i></span>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                    <label hidden id="lastSlSession">{{$sl1}}</label>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- New Session Modal -->
        <div class="modal fade" id="newSessionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="border-radius: 1%;">
                    <form action="{{route('save-new-attendance-session')}}" method="post">
                        @csrf
                        <div class="modal-header bg-primary-light">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Session</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="recipient-name" class="form-control-label">Session Name(Eg. Morning, Afternoon or Evening Batch)</label>
                                <input type="text" id="sessionName" name="sessionName" placeholder="e.g. Morning, Evening or Afternoon batch" class="form-control" required>
                            </div>
                            <div id="addNewSession" class="form-group">
                                <span>Name</span>
                                <input type="text" id="sessionName" name="sessionName" placeholder="e.g. Morning, Evening or Afternoon batch" class="form-control" required>

                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="submit" id="saveSession" value="Save" class="btn btn-success">
                            <input type="hidden" name="type" value="{{$type}}" class="btn btn-success">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- New Attendance Status Modal -->
        <div class="modal fade" id="newAttendanceStatusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{route('save-new-attendance-status')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Status</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="newAttendanceStatus">
                                <label id="labelError" style="color: red;"></label><br>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="recipient-name" class="text-success form-label">Status</label>
                                            <input type="text" name="status" id="status" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="recipient-name" class="text-success form-label">Shortcode</label>
                                            <input type="text" name="status_short_code" id="status_short_code"  class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="recipient-name" class="text-success form-label">Color</label>
                                            <input class="form-control" type="color" name="status_color" id="status_color" value="#ff0000">
                                        </div>
                                    </div>
                                </div>
                                {{--<table class="table table-bordered table-striped table-condensed">
                                    <tr>
                                        <td>Status</td>
                                        <td><input type="text" name="status" id="status" class="form-control"></td>

                                    </tr>
                                    <tr>
                                        <td>Shortcode</td>
                                        <td><input type="text" name="status_short_code" id="status_short_code"  class="form-control"></td>
                                    </tr>
                                    <tr>
                                        <td>Color</td>
                                        <td>
                                            <input type="color" name="status_color" id="status_color" value="#ff0000">
                                            --}}{{--<input type="text" name="status_color" id="status_color">--}}{{--
                                        </td>
                                    </tr>
                                </table>--}}
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <input type="submit" id="saveStatus" value="Save" class="btn btn-primary">
                            <input type="hidden" name="type" value="{{$type}}" class="btn btn-primary">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('custom-script')
    {{--@if($manageAttendance->session_wise==0)
        <script>
            $('#allAttendanceSession').hide();
        </script>
    @endif--}}
    <script>
        /*$('#newAttendanceStatus').hide();
        $('#addNewSession').hide();*/

        // function updateMultipleSession(xx) {
        //     console.log($(xx).val());
        // }
        /*$(function () {
            $('#attendance').removeClass("active show");
            $('#setting').addClass("active show");
        });*/
        function updateStatusColor(xx,statusID) {
            console.log($(xx).val());
            console.log(statusID);
            $.ajax({
                method   : "patch",
                url      : "{{route("update-status-color")}}",
                dataType : "json",
                data     : {
                    statusID     :   statusID,
                    statusColor  :   $(xx).val(),
                    "_token"     : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Attendance status code updated successfully");
                    console.log(response)
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function updateStatusCode(xx,statusID) {
            console.log($(xx).val());
            console.log(statusID);
            $.ajax({
                method      :    "get",
                url         :    "{{route('update-status-code')}}",
                dataType    :    "json",
                data        : {
                    statusID    :   statusID,
                    statusCode  :   $(xx).val(),
                    "_token"    :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Attendance status code updated successfully");
                    console.log(response)
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function updateStatusName(xx,statusID) {
            console.log($(xx).val());
            console.log(statusID);
            $.ajax({
                method      : "get",
                url         : "{{route('update-status-name')}}",
                dataType    : "json",
                data        : {
                    statusID    :   statusID,
                    statusName  :   $(xx).val(),
                    "_token"    :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    console.log("Attendance status name updated successfully");
                    console.log(response)
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function deleteAttendanceStatus(statusID)       {
            console.log(statusID);
            var r = confirm("Do you want to delete");
            if (r == true) {
                $.ajax({
                    method      :   "DELETE",
                    url         :   "{{route('delete-attendance-status')}}",
                    dataType    :   "json",
                    data        :   {
                        statusID:statusID,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("Attendance status deleted successfully");
                        console.log(response.statusId);
                        console.log(response)
                        $('#singleStatus' + response.statusId).remove();

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }

        }

        function updateSessionName(xx,sessionID) {
            console.log($(xx).val());
            console.log(sessionID);
            $.ajax({
                method      :   "get",
                url         :   "{{route('update-session-name')}}",
                dataType    :   "json",
                data        :   {
                    sessionID    :   sessionID,
                    sessionName  :   $(xx).val(),
                    "_token"     :   "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status === "success"){
                        console.log("Attendance session name updated successfully");
                    }
                    else{
                        console.log("Attendance session name updated unsuccessfully");
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function deleteAttendanceSession(sessionID) {
            var r = confirm("Do you want to delete");
            if (r == true) {
                console.log(sessionID);
                $.ajax({
                    method      :   "DELETE",
                    url         :   "{{route('delete-attendance-session')}}",
                    dataType    :   "json",
                    data        :   {
                        sessionID:sessionID,
                        "_token": "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("Attendance session deleted successfully");
                        console.log(response.sessionID);
                        console.log(response);
                        $('#singleSession' + response.sessionID).remove();

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        $(function () {
            @if($manageAttendance->session_wise==0)
                $('#allAttendanceSession').hide();
            @endif

            $('.enableEdit').change(function(){
                if ($(this).is(':checked')) {
                    $('.enableEdit').prop('checked', true);
                    $('.clsEnable').prop('disabled',false);
                    $('.clsEnable').removeClass('field-disabled');
                }
                else{
                    $('.enableEdit').prop('checked', false);
                    $('.clsEnable').prop('disabled',true);
                    $('.clsEnable').addClass('field-disabled');
                }
            });

            $('input[name="subjectWiseAttendance"]').change(function(){
                if ($(this).is(':checked')){
                    var subjectWise=0;
                    if($(this).val()==="yes"){
                        console.log("yes");
                        subjectWise =   1;
                    }
                    else{
                        console.log("no");
                        subjectWise =   0;
                    }
                    var url         =   "{{route('update-attendance-subject-wise')}}";
                    $.post(url, {
                        subjectWise :   subjectWise,
                        type        :   "{{$type}}",
                        _token      :   "{{csrf_token()}}"
                    }, function (data) {
                        if (data.status === "success") {

                        } else {
                            //show exist message
                        }
                    })
                }
            });

            $('input[name="sessionWiseAttendance"]').change(function(){
                if ($(this).is(':checked')){
                    var sessionWise =   0;
                    if($(this).val()=="yes"){
                        console.log("yes");
                        sessionWise =   1;

                        $('#allAttendanceSession').show();
                    }
                    else{
                        console.log("no");
                        sessionWise =   0;
                        $('#allAttendanceSession').hide();
                        $('#addNewSession').hide();
                    }
                    var url             =   "{{route('update-attendance-multiple-session')}}";
                    $.post(url, {
                        sessionWise  :  sessionWise,
                        type         :  "{{$type}}",
                        _token       :  "{{csrf_token()}}"
                    }, function (data) {
                        if (data.status === "success") {

                        } else {
                            //show exist message
                        }
                    })
                }
            });

            /*$('#saveSession').click(function () {
                var sessionName =   $('#sessionName').val();
                if(sessionName!=""){
                    console.log($('#sessionName').val());
                    var url                  =   "{{route('save-new-attendance-session')}}";
                    var sessionName          =   sessionName;
                    var lastSl               =   parseInt($('#lastSlSession').text())+1;
                    $.post(url, {
                        sessionName     :   sessionName,
                        _token          :   "{{csrf_token()}}"
                    }, function (data) {
                        if (data.status === "success") {
                            //clear input fields
                            $('#sessionName').val('');

                            //show success message
                            $("#labelError").html("success");
                            $('#lastSlSession').html(lastSl);
                            //append the new department
                            $("#singleSessionTable").append(
                                '<tr id="singleSession'+data.sessionID+'">'+
                                '<td>'+lastSl+'</td>'+
                                '<td><input type="text" value="'+sessionName+'" class="field-name-disabled"></td>'+
                                '<td>'+
                                '<span style="color:red;padding-left: 7px"><i class="fas fa-trash" onclick="deleteAttendanceSession('+data.sessionID+')"></i></span>'+
                                '</td>'+
                                '</tr>'
                            );
                        } else {
                            //show exist message
                            alert("Status Already Exist");
                        }
                    })
                }
                else {
                    alert("Enter session name");
                }
            });

            $('#attendanceStatusClose').click(function () {
                $('#newAttendanceStatus').hide();
            });
            $('#showNewAttendanceStatus').click(function () {
                $('#newAttendanceStatus').show();
            });

            $('#showNewAttendanceSession').click(function () {
                $('#addNewSession').show();
            });
            $('#hideNewAttendanceSession').click(function () {
                $('#addNewSession').hide();
            });*/

            /*$("#save").click(function(){
                console.log($("#status_color").val());
                if ($("#status").val() == "") {
                    $("#labelError").html("Status Name cant be empty");
                }
                else if ($("#status_short_code").val() == "") {
                    $("#labelError").html("Status Short Code cant be empty");
                }
                else if ($("#status_color").val() == "") {
                    $("#labelError").html("Status color cant be empty");
                }
                else {
                    var url             =   "{{route('save-new-attendance-status')}}";
                    var statusName      =   $("#status").val();
                    var statusShortCode =   $("#status_short_code").val();
                    var statusColor     =   $("#status_color").val();
                    var lastSl          =   parseInt($('#lastSl').text())+1;
                    $.post(url, {
                        statusName      :   statusName,
                        statusShortCode :   statusShortCode,
                        statusColor     :   statusColor,
                        _token          :   "{{csrf_token()}}"
                    }, function (data) {
                        if (data.status === "success") {
                            //clear input fields
                            $("#status").val('');
                            $("#status_short_code").val('');
                            $("#status_color").val('');

                            //show success message
                            $("#labelError").html("success");
                            $('#lastSl').html(lastSl);
                            //append the new status
                            $("#allStatus").append(
                                '<tr id="singleStatus'+data.statusId+'">'+
                                '<td>'+lastSl+'</td>'+
                                '<td>'+statusName+'</td>'+
                                '<td>'+statusShortCode+'</td>'+
                                '<td></td>'+
                                '<td>'+
                                '<span style="color:red;padding-left: 7px"><i class="fas fa-trash" onclick="deleteAttendanceStatus('+data.statusId+')"></i></span>'+
                                '</td>'+
                                '</tr>'
                            );
                        } else {
                            //show exist message
                            $("#labelError").html("Status Already Exist");
                        }
                    })
                }
            });*/
        });
    </script>
@endsection

@extends('layouts_new.master')

@section('title')
    Visitor Management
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
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/visitor.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Visitor</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Visitor</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Visitor</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                    <!-- Nav tabs -->
                    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                        <li class="nav-item"> <a href="#navpills-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">Check in Visitor</a></li>
                        <li class="nav-item"><a href="#navpills-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Check out visitor</a></li>
                    </ul>
                </div>
                <div class="box-body pt-0">
                    <div class="tab-content">
                        <div id="navpills-1" class="tab-pane active">
                            <h4 class="box-header without-border mt-0">Checked In Visitors</h4>
                            @can('visitor-write')
                                <div align="right">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddVisitor" style="margin-right: 3%">
                                        <i class="fs-6" data-feather="plus"></i>
                                        <div class="d-inline pt-1">Add Visitor</div>
                                    </button>
                                </div>
                            @endcan
                            {{--<div class="col-12">
                                        <span style="margin-bottom: 2px;float: right">
                                            <div class="btn-group mt-2 mb-2">
                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddVisitor">
                                                    Add Visitor
                                                </button>
                                            </div>
                                        </span>
                                    </div>--}}
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>sl no</th>
                                        <th>Visitor Id</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>To Meet</th>
                                        <th>Checked In</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl    =   0; @endphp
                                    @foreach($allActiveVisitors as $singleVisitors)
                                        @php $sl++; @endphp
                                        <tr id="visitor{{$singleVisitors->id}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$singleVisitors->visitor_number}}</td>
                                            <td>{{$singleVisitors->name}}</td>
                                            <td>{{$singleVisitors->phone}}</td>
                                            <td>
                                                {{App\Services\MyHelper::getUserDetail($singleVisitors->meet_type,$singleVisitors->meet_type_id)}}
                                                ({{$singleVisitors->meet_type}})
                                            </td>
                                            <td>{{\Carbon\Carbon::parse($singleVisitors->check_in)->format('d-m-Y h:m')}}</td>
                                            <td>
                                                @if((auth()->user()->user_type==$singleVisitors->meet_type)&&(auth()->user()->user_id==$singleVisitors->meet_type_id))
                                                    @if($singleVisitors->status=="pending")
                                                        <span id="checkin{{$singleVisitors->id}}" onclick="approveVisitor('{{$singleVisitors->id}}')">Approve</span>
                                                    @else
                                                        <i class="fa fa-circle" aria-hidden="true" style="color: green"></i> Approved
                                                    @endif
                                                @else
                                                    @if($singleVisitors->status=="pending")
                                                        <i class="fa fa-circle" aria-hidden="true" style="color: red"></i> Pending
                                                    @else
                                                        <i class="fa fa-circle" aria-hidden="true" style="color: green"></i> Approved
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                <form method="post" action="{{route('visitor-check-out',$singleVisitors->id)}}" onSubmit="if(!confirm('Do you want to check out ?')){return false;}">
                                                    @csrf
                                                    <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" data-bs-target="#visitorDetailModal" onclick="getVisitorDetail('{{$singleVisitors->id}}')"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec"></i></a>&nbsp;
                                                    {{--<span class="btn btn-primary" data-toggle="modal" onclick="getVisitorDetail('{{$singleVisitors->id}}')" data-target="#visitorDetailModal">Detail</span>--}}
                                                    @can('visitor-write')
                                                        <a class="tooltip-toggle" onclick="$(this).closest('form').submit()" data-tooltip="check out"><i class="glyphicon glyphicon-log-out" aria-hidden="true" style="color: brown"></i></a>&nbsp;
                                                        {{--<button type="submit" style="margin-left: 2%" class="btn btn-danger">CheckOut</button>--}}
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteVisitor('{{$singleVisitors->id}}')" style="color: red"></i></a>
                                                    @endcan
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                {{--<div align="right">
                                      {{$allActiveVisitors->links()}}
                                  </div>--}}
                            </div>
                        </div>
                        <div id="navpills-2" class="tab-pane">
                            <h4 class="box-header without-border">All Check Out Visitors</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead  class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th>sl no</th>
                                        <th>Visitor Id</th>
                                        <th>Name</th>
                                        <th>Number</th>
                                        <th>To Meet</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php $sl=0; @endphp
                                    @foreach($allCheckOutVisitors as $singleVisitors)
                                        @php $sl++; @endphp
                                        <tr id="visitor{{$singleVisitors->id}}">
                                            <td>{{$sl}}</td>
                                            <td>{{$singleVisitors->visitor_number}}</td>
                                            <td>{{$singleVisitors->name}}</td>
                                            <td>{{$singleVisitors->phone}}</td>
                                            <td>
                                                {{App\Services\MyHelper::getUserDetail($singleVisitors->meet_type,$singleVisitors->meet_type_id)}}
                                                ( {{$singleVisitors->meet_type}} )</td>
                                            <td>{{$singleVisitors->check_in}}</td>
                                            <td>{{$singleVisitors->check_out}}</td>
                                            <td>
                                                <a class="tooltip--triangle" data-tooltip="details" data-bs-toggle="modal" data-bs-target="#visitorDetailModal" onclick="getVisitorDetail('{{$singleVisitors->id}}')"><i class="fa fa-info" style="color: #467fcf;font-size: 15px"></i></a>
                                                {{--<button class="btn btn-primary" onclick="getVisitorDetail('{{$singleVisitors->id}}')" data-toggle="modal" data-target="#visitorDetailModal">Detail</button>--}}
                                                @can('visitor-write')
                                                    <i class="fa fa-trash" style="color: red;margin-left: 2%" onclick="deleteVisitor('{{$singleVisitors->id}}')"></i>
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
            </div>

        </div>
    <div class="modal fade" id="visitorDetailModal" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <br><br><br>
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" style="color: black">Visitor Detail</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tr>
                            <td>Visitor Id</td>
                            <td><span id="visitorID"></span></td>
                        </tr>
                        <tr>
                            <td>Name</td>
                            <td><span id="visitorName"></span></td>
                        </tr>
                        <tr>
                            <td>Phone</td>
                            <td><span id="visitorPhone"></span></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td><span id="visitorEmail"></span></td>
                        </tr>
                        <tr>
                            <td>Coming From</td>
                            <td><span id="visitorFrom"></span></td>
                        </tr>
                        <tr>
                            <td>To Meet</td>
                            <td><span id="visitorToMeet"></span></td>
                        </tr>
                        <tr>
                            <td>Representing</td>
                            <td><span id="visitorRepresenting"></span></td>
                        </tr>
                        <tr>
                            <td>Check In</td>
                            <td><span id="visitorCheckIn"></span></td>
                        </tr>
                        <tr>
                            <td>Check Out</td>
                            <td><span id="visitorCheckOut"></span></td>
                        </tr>
                    </table>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                </div>
                </div>
            </div>

        </div>
    </div>
    @can('visitor-write')
        <!--add visitor  Modal -->
        <div id="modalAddVisitor" class="modal fade">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">New Visitor</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{route('save-new-visitor')}}" method="post" enctype="multipart/form-data" style="padding: 10px">
                            @csrf
                            <div class="row" id="addVisitor">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <input type="text" class="form-control" name="visitorName" value="{{old('visitorName')}}" required id="">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Phone</label>
                                        <input type="text" class="form-control" name="visitorPhone" value="{{old('visitorPhone')}}" required id="">
                                    </div>
                                </div>
                            </div>
                            <span class="badge badge-primary" id="newSet"> + Add New</span>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Email</label>
                                        <input type="email" class="form-control" name="visitorEmail" value="{{old('visitorEmail')}}" required id="">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Comming From</label>
                                        <input type="text" class="form-control" name="visitorComingFrom" value="{{old('visitorComingFrom')}}" required id="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">To Meet</label>
                                        <select name="visitorUserMeetType" id="visitorUserMeetType" class="form-control" required>
                                            <option selected hidden value="">Select a User</option>
                                            <option value="staff">Staff</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="student">Student</option>
                                            {{--<option value="parent">Parent</option>--}}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" style="margin-top: 3.5%">
                                    <select name="student" id="student" class="form-control" data-live-search="true" hidden>
                                        <option value="" hidden selected>Select a Student</option>
                                        @foreach($allStudents as $singleApplications)
                                            <option value="{{$singleApplications['id']}}">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}} [{{$singleApplications['class_name']}}({{$singleApplications['section_name']}})]</option>
                                        @endforeach
                                    </select>
                                    <select name="teacher" id="teacher" class="form-control" data-live-search="true" hidden>
                                        <option value="" hidden selected>Select a Teacher</option>
                                        @foreach($allTeachers as $sinTea)
                                            <option value="{{$sinTea['id']}}">{{$sinTea['first_name']}} {{$sinTea['last_name']}}</option>
                                        @endforeach
                                    </select>
                                    <select name="staff" id="staff"- class="form-control" data-live-search="true" hidden>
                                        <option value="" hidden selected>Select a Staff</option>
                                        @foreach($allStaffs as $sinStaff)
                                            <option value="{{$sinStaff['id']}}">{{$sinStaff['first_name']}} {{$sinStaff['last_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Representing</label>
                                        <select name="visitorRepresenting" id="" class="form-control" required>
                                            <option selected hidden value="">Select</option>
                                            <option value="friend">Friend</option>
                                            <option value="family">Family</option>
                                            <option value="interview">Interview</option>
                                            <option value="meeting">Meeting</option>
                                            <option value="vendor">Vendor</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary" >Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan


@endsection

@section('custom-script')

    <script>
        function approveVisitor(vId) {
            console.log(vId);
            var check = confirm("Do you want to approve?");
            if(check===true){
                axios({
                    method  :   'patch',
                    url     :   "{{route('approve-visitor')}}",
                    data:{
                        visitorId:vId,
                    },
                })
                    .then(function (response) {
                        console.log(response.data.status);
                        $('#checkin'+vId).text('Approved');
                        $('#checkin'+vId).css({"background-color": "#00ff00"});
                        $('#checkin'+vId).removeAttr("onclick");
                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            }
        }

        function userNotify(vId) {
            console.log(vId);
            axios({
                method  :   'get',
                url     :   "{{route('notify')}}",
                params:{
                    visitorId:vId,
                },
            })
                .then(function (response) {
                    console.log(response.data.status);
                })
                .catch(function (error) {
                    console.log(error);
                });
        }

        function deleteVisitor(vID) {
            var c=confirm('Do you want to delete this visitor ? ');
            if(c==true){
                console.log(vID);
                var visitorId    =   vID;
                $.ajax({
                    method      :   "Delete",
                    url         :   "{{route('delete-visitor')}}",
                    dataType    :   "json",
                    data: {
                        visitorId  :  visitorId,
                        "_token"   :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if(response.status=="success"){
                            console.log("Visitor Deleted");
                            $('#visitor'+visitorId).remove();
                            $('#messageDetail').html('Visitor Deleted');
                            alert('Visitor Deleted');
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

        function getVisitorDetail(vID) {
            var visitorId    =   vID;
            $.ajax({
                method    :  "get",
                url       :  "{{route('visitor-detail')}}",
                dataType  :  "json",
                data: {
                    visitorId  :  visitorId,
                    "_token"   :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status=="success"){
                        console.log("success");
                        $('#visitorID').html(response.retrieveVisitor.visitor_number);
                        $('#visitorName').html(response.retrieveVisitor.name);
                        $('#visitorPhone').html(response.retrieveVisitor.phone);
                        $('#visitorEmail').html(response.retrieveVisitor.email);
                        $('#visitorFrom').html(response.retrieveVisitor.coming_from);
                        $('#visitorToMeet').html("("+response.retrieveVisitor.meet_type+")");
                        $('#visitorRepresenting').html(response.retrieveVisitor.representing);
                        $('#visitorCheckIn').html(response.retrieveVisitor.check_in);
                        $('#visitorCheckOut').html(response.retrieveVisitor.check_out);
                    }
                    else if(response.status=="fail"){
                        console.log("fail");
                    }
                },
                error: function () {
                    console.log("error");
                }
            })
        }

        $(function () {
            /*$(function () {
                $("select").select2();
            });*/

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

                $('#visitorUserMeetType').change(function () {
                    $('#staff').prop('hidden',true);
                    $('#teacher').prop('hidden',true);
                    $('#student').prop('hidden',true);
                    /*$('#parent').prop('hidden',true);
                    $('#owner').prop('hidden',true);
                    $('#admin').prop('hidden',true);
                    $('#librarian').prop('hidden',true);
                    $('#assistant_librarian').prop('hidden',true);
                    $('#clerk').prop('hidden',true);
                    $('#hr').prop('hidden',true);
                    $('#receptionist').prop('hidden',true);
                    $('#transport_manger').prop('hidden',true);
                    $('#hostel_manger').prop('hidden',true);
                    $('#alumni').prop('hidden',true);
                    $('#coordinator').prop('hidden',true);*/
                    console.log($('#visitorUserMeetType').val());
                    var type =  $('#visitorUserMeetType').val();
                    $('#'+type).prop('hidden',false);
                    $('#'+type).val('');
                    $('#user').html(type);
                });

        });

        function deleteSet(tsId) {
            var c   =  confirm('Do you want to delete ? ');
            if (c===true){
                $('#addSet'+tsId).remove();
            }
        }
        var code=1;
        $('#newSet').click(function () {
            code++;
            $('#addVisitor').append(
                '<div class="row" id="addSet'+code+'">'+
                '<div class="col-6">'+
                '<div class="form-group">'+
                '<label class="text-success form-label">Name</label>'+
                '<input type="text" class="form-control" name="visitorName" value="" required id="">'+
                ' </div>'+
                ' </div>'+
                '<div class="col-5">'+
                '<div class="form-group">'+
                '<label class="text-success form-label">Phone</label>'+
                '<input type="text" class="form-control" name="visitorPhone" value="" required id="">'+
                '</div>' +
                '</div>' +
                '<div class="col-1">'+
                '<div class="form-group">'+
                '<i class="glyphicon glyphicon-trash" style="color: red; margin-top: 80%" onclick="deleteSet('+code+')"></i>'+
                '</div>' +
                '</div>' +
                '</div>'
            );
        });
    </script>
@endsection

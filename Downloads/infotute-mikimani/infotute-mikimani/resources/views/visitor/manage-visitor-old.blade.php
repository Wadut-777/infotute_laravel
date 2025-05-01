@extends('layouts.master1')

@section('title')
    Visitor Management
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    {{--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css">--}}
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
    <br>
    <div class="container-fluid">
        @include('layouts.messages')
        <span id="messageDetail"></span>
        <div class="row">
            @can('visitor-write')
                <div class="col-sm-4">
                    <div class="card">
                        <div class="card-header"><h3><b>Visitor</b></h3></div>
                        <div class="card-body">
                            <form action="{{route('save-new-visitor')}}" method="post">
                                @csrf
                                <table width="100%">
                                    <tr>
                                        <td><b>Name</b></td>
                                        <td>
                                            <input type="text" class="form-control" name="visitorName" value="{{old('visitorName')}}" required id="">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>Email</b></td>
                                        <td>
                                            <input type="email" class="form-control" name="visitorEmail" value="{{old('visitorEmail')}}" required id="">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>Phone No</b></td>
                                        <td>
                                            <input type="text" class="form-control" name="visitorPhone" value="{{old('visitorPhone')}}" required id="">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>Coming From</b></td>
                                        <td>
                                            <input type="text" class="form-control" name="visitorComingFrom" value="{{old('visitorComingFrom')}}" required id="">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>To Meet</b></td>
                                        <td>
                                            <select name="visitorUserMeetType" id="visitorUserMeetType" class="form-control" required>
                                                <option selected hidden value="">Select a User</option>
                                                <option value="staff">Staff</option>
                                                <option value="teacher">Teacher</option>
                                                <option value="student">Student</option>
                                                {{--<option value="parent">Parent</option>--}}
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            {{--<b><span id="user"></span></b>--}}
                                        </td>
                                        <td width="70%">
                                            <select name="student" id="student" class="form-control" data-live-search="true" hidden>
                                                <option value="" hidden selected>Select a Student</option>
                                                @foreach($applications as $singleApplications)
                                                    @foreach($studentFirstName as $sfn)
                                                        @foreach($studentLastName as $sln)
                                                            @if(($sfn->student_id==$singleApplications->id)&&($sln->student_id==$singleApplications->id)&&($sfn->student_id==$sfn->student_id))
                                                                <option value="{{$singleApplications->id}}">{{$sfn->value}} {{$sln->value}} [{{$singleApplications->cName}}({{$singleApplications->name}})]</option>
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                @endforeach
                                            </select>
                                            <select name="teacher" id="teacher" class="form-control" data-live-search="true" hidden>
                                                <option value="" hidden selected>Select a Teacher</option>
                                                @foreach($teachersFirstName as $tfn)
                                                    @foreach($teachersLastName as $tln)
                                                        @if($tfn->teacher_ID==$tln->teacher_ID)
                                                            <option value="{{$tfn->teacher_ID}}">{{$tfn->value}} {{$tln->value}}</option>
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            </select>
                                            <select name="staff" id="staff" class="form-control" data-live-search="true" hidden>
                                                <option value="" hidden selected>Select a Staff</option>
                                                @foreach($staffFirstName as $sfn)
                                                    @foreach($staffLastName as $sln)
                                                        @if($sfn->user_id==$sln->user_id)
                                                            <option value="{{$sfn->user_id}}">{{$sfn->value}} {{$sln->value}}</option>
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>Representing</b></td>
                                        <td>
                                            <select name="visitorRepresenting" id="" class="form-control" required>
                                                <option selected hidden value="">Select</option>
                                                <option value="friend">Friend</option>
                                                <option value="family">Family</option>
                                                <option value="interview">Interview</option>
                                                <option value="meeting">Meeting</option>
                                                <option value="vendor">Vendor</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </td>
                                    </tr>
                                </table>
                                <div align="right" style="margin-right: 5%;margin-top: 2%">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan
            @can('visitor-write')
                    <div class="col-sm-8">
            @else
                <div class="col-sm-12">
            @endcan
                <div class="card">
                    <div class="card-header">
                        <h3><b>Checked In Visitors</b></h3>
                    </div>
                    <div class="card-body">
                        <table class="table" width="100%">
                            <th>sl no</th>
                            <th>Visitor Id</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>To Meet</th>
                            <th>Checked In</th>
                            <th>Action</th>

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
                                        <form method="post" action="{{route('visitor-check-out',$singleVisitors->id)}}" onSubmit="if(!confirm('Do you want to check out ?')){return false;}">
                                            @csrf

                                            @if((auth()->user()->user_type==$singleVisitors->meet_type)&&(auth()->user()->user_id==$singleVisitors->meet_type_id))
                                                @if($singleVisitors->status=="pending")
                                                    <span id="checkin{{$singleVisitors->id}}" onclick="approveVisitor('{{$singleVisitors->id}}')">Approve</span>
                                                @else
                                                    <span style="background-color: #00ff00">Approved</span>
                                                @endif
                                            @else
                                                @if($singleVisitors->status=="pending")
                                                    <span>Pending</span>
                                                @else
                                                    <span style="background-color: #00ff00">Approved</span>
                                                @endif
                                            @endif

                                            <span class="btn btn-primary" data-toggle="modal" onclick="getVisitorDetail('{{$singleVisitors->id}}')" data-target="#visitorDetailModal">Detail</span>

                                            @can('visitor-write')
                                                {{--<span onclick="userNotify('{{$singleVisitors->id}}')" style="background-color: #00ff00">Notify</span>--}}
                                                <button type="submit" style="margin-left: 2%" class="btn btn-danger">CheckOut</button>
                                                <i class="fa fa-trash" style="color: red;margin-left: 2%" onclick="deleteVisitor('{{$singleVisitors->id}}')"></i>
                                            @endcan
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                        <div align="right">
                            {{$allActiveVisitors->links()}}
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3><b>All Check Out Visitors</b></h3>
                    </div>
                    <div class="card-body">
                        <table class="table" width="100%">
                            <th>sl no</th>
                            <th>Visitor Id</th>
                            <th>Name</th>
                            <th>Number</th>
                            <th>To Meet</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Action</th>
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
                                        <button class="btn btn-primary" onclick="getVisitorDetail('{{$singleVisitors->id}}')" data-toggle="modal" data-target="#visitorDetailModal">Detail</button>
                                        @can('visitor-write')
                                            <i class="fa fa-trash" style="color: red;margin-left: 2%" onclick="deleteVisitor('{{$singleVisitors->id}}')"></i>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="visitorDetailModal" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <br><br><br>
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Visitor Detail</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>

    </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.min.js"></script>--}}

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

        $(document).ready(function () {
            /*$(function () {
                $("select").select2();
            });*/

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

    </script>
@endsection

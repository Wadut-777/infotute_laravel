@extends('layouts_new.master')
@section('title')
    Student Leave
@endsection
@section('custom-css')

@endsection

@section('main-content')
    <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
    <div class="row">
        <div class="col-7">
        <div class="author-thumb" style="float: left; margin-right: 10px;">
            <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
        </div>
                <div class="author-content" >
                    <a href="javascript:void(0);" class="h3 author-name">Student Leave</a>
                    <div class="country">INFOTUTE |  School Management System</div>
                </div>

        </div>
        <div class="col-5">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Student</a></li>
                <li class="breadcrumb-item active" aria-current="page">Student Leave</li>
            </ol>
        </nav>
            </div>
    </div>
        </div>
    </div>

    <div class="box">
        <h4 class="box-header">Approvals</h4>
        <div class="box-body">
            <form action="{{route('retrieve-student-leave-dashboard')}}" method="post">
                @csrf
                <div class="row">
                    <div class="col-2">
                        <div class="form-group">
                            <label class="text-success form-label" for="">From</label>
                            <input class="form-control" type="date" value="{{$date_from->format('Y-m-d')}}" name="date_from">
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label class="text-success form-label" for="">Till</label>
                            <input class="form-control" type="date" value="{{$date_till->format('Y-m-d')}}" name="date_till">
                        </div>
                    </div>
                    <div class="col-2">
                        <input class="btn btn-primary" type="submit" value="submit" style="margin-top: 11%;">
                    </div>
                </div>
            </form>
            @if($approval_students)
                <div class="table-responsive">
                    <table class="table no-bordered table-hover nowrap margin-top-10 w-p100 export_functions">
                        <thead class="text-center">
                        <tr>
                           {{-- <td>S.No.</td>--}}
                            <td>Name</td>
                            <td>Type</td>
                            <td>Class</td>
                            <td>Date</td>
                            <td>Status</td>
                            <td>Reason</td>
                        </tr>
                        </thead>
                        <tbody>

                        @php $sl=0; @endphp
                        @foreach($approval_students as $app)
                            @if($app->status != "cancelled")
                                @php $sl++; @endphp
                                <tr>
                                    {{--<td class="text-center">{{$sl}}</td>--}}
                                    <td>
                                        <div class="avatar">
                                            <img src="{{$app->photo}}" alt="png">
                                        </div>
                                        <span>{{$app->name}}</span>
                                    </td>
                                    <td class="text-center">{{$app->type}}</td>
                                    <td class="text-center">{{$app->section_code}}</td>
                                    <td  class="text-center">
                                        @if(\Carbon\Carbon::parse($app->date_from)->format('d-M-Y')==\Carbon\Carbon::parse($app->date_till)->format('d-M-Y'))
                                            {{\Carbon\Carbon::parse($app->date_from)->format('d-M-Y')}}
                                        @else
                                            {{\Carbon\Carbon::parse($app->date_from)->format('d-M-Y')}} to {{\Carbon\Carbon::parse($app->date_till)->format('d-M-Y')}}
                                        @endif
                                    </td>

                                    <td class="text-center"> @if($app->status=="pending")
                                            <button class="btn btn-xs" id="leaveApp{{$app->id}}" onclick="leaveRequestStudent('{{$app->id}}','approved')" style="background-color: #04fa04"><i class="glyphicon glyphicon-ok"></i>Approve</button>
                                            <button class="btn btn-xs" id="leaveRej{{$app->id}}" onclick="leaveRequestStudent('{{$app->id}}','rejected')" style="background-color: red; color: white"><i class="glyphicon glyphicon-remove"></i>Reject</button>
                                            {{--<span class="badge badge-pill badge-info" id="leave_status{{$app->id}}">{{$app->status}}</span>--}}

                                        @elseif($app->status=="approved")
                                            <span class="badge badge-pill" id="leave_status{{$app->id}}" style="background-color: #04fa04">{{$app->status}}</span>
                                        @elseif($app->status=="rejected")
                                            <span class="badge badge-pill" id="leave_status{{$app->id}}" style="background-color: red">{{$app->status}}</span>
                                        @endif
                                    </td>
                                    <td>{{$app->reason}}</td>
                                </tr>
                            @endif
                        @endforeach
                        @foreach($approval_teacher as $tea)
                            <tr>
                                {{--<td class="text-center">{{$sl}}</td>--}}
                                <td>
                                   {{-- <div class="avatar">
                                        <img src="{{$app->photo}}" alt="png">
                                    </div>--}}
                                    <span>{{$tea['Name']}}</span>
                                </td>
                                <td class="text-center">{{$tea['user_type']}}</td>
                                <td class="text-center"></td>
                                <td  class="text-center">
                                    @if(\Carbon\Carbon::parse($tea['date_from'])->format('d-M-Y')==\Carbon\Carbon::parse($tea['date_till'])->format('d-M-Y'))
                                        {{\Carbon\Carbon::parse($tea['date_from'])->format('d-M-Y')}}
                                    @else
                                        {{\Carbon\Carbon::parse($tea['date_from'])->format('d-M-Y')}} to {{\Carbon\Carbon::parse($tea['date_till'])->format('d-M-Y')}}
                                    @endif
                                </td>

                                <td class="text-center"> @if($tea['status']=="pending")
                                        <button class="btn btn-xs" id="leaveApptea{{$tea['id']}}" onclick="leaveRequest('{{$tea['id']}}','approved')" style="background-color: #04fa04"><i class="glyphicon glyphicon-ok"></i>Approve</button>
                                        <button class="btn btn-xs" id="leaveRejtea{{$tea['id']}}" onclick="leaveRequest('{{$tea['id']}}','rejected')" style="background-color: red; color: white"><i class="glyphicon glyphicon-remove"></i>Reject</button>
                                        {{--<span class="badge badge-pill badge-info" id="leave_status{{$tea['id']}}">{{$tea['status']}}</span>--}}

                                    @elseif($tea['status']=="approved")
                                        <span class="badge badge-pill" id="leave_statustea{{$tea['id']}}" style="background-color: #04fa04">{{$tea['status']}}</span>
                                    @elseif($tea['status']=="rejected")
                                        <span class="badge badge-pill" id="leave_statustea{{$tea['id']}}" style="background-color: red">{{$tea['status']}}</span>
                                    @endif
                                </td>
                                {{--<td class="text-center">{{$tea['status']}}</td>--}}
                                <td>{{$tea['reason']}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="inner-user-div3">
                    <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"Nothing to Approve"</h4>
                </div>
            @endif
        </div>
    </div>


@endsection
@section('custom-script')
    <script>
        function leaveRequestStudent(id,type){
            console.log(id,type);

            axios({
                method  : 'patch',
                url     : "{{route('update-status-student')}}",
                data  : {
                    leaveRequestId  :   id,
                    leaveRequestStatus:   type,
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData = response.data;
                    if (myData.status=="success"){
                        $('#leaveApp'+id).remove();
                        $('#leaveRej'+id).remove();
                        $('#leave_status'+id).text(type);
                    }
                    alert(myData.message);
                });
        }

        function leaveRequest(id,type){
            console.log(id,type);

            axios({
                method  : 'patch',
                url     : "{{route('update-status')}}",
                data  : {
                    leaveRequestId  :   id,
                    leaveRequestStatus:   type,
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData = response.data;
                    if (response.data.status==="success"){
                        alert("Status Updated Successful");
                        $('#leaveApptea'+id).remove();
                        $('#leaveRejtea'+id).remove();
                        $('#leave_statustea'+id).text(type);
                    }
                    else {
                        alert("Something Went Wrong");
                    }
                    alert(myData.message);
                });
        }
    </script>
@endsection

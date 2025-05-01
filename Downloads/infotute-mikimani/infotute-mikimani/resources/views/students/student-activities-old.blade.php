{{--@extends("pre-admission.index")--}}
@extends('layouts.master1')

@section('title')
    Student Activities
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
    </style>
@endsection

@section('main-content')
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <span>Student Activities :</span>
                    </div>
                    <div class="card-body">
                        @if($singleStudent==0)
                            <form action="{{route('student-activities')}}" method="POST">
                            @csrf
                            <select name="student" data-live-search="true" class="select2" onchange="this.form.submit()">
                                <option value="" selected disabled hidden>Select a Student</option>
                                @foreach($studentFirstName as $sfn)
                                    @foreach($studentLastName as $sln)
                                        @if($sln->student_id==$sfn->student_id)
                                            @foreach($studentRollSectionSubject as $srss)
                                                @if($srss->id==$sln->student_id)
                                                    @if($sID==$srss->id)
                                                        <option value="{{$sln->student_id}}" selected>{{$sfn->value}} {{$sln->value}} ({{$srss->className}} - {{$srss->sectionName}} - {{$srss->roll_no}})</option>
                                                    @else
                                                        <option value="{{$sln->student_id}}">{{$sfn->value}} {{$sln->value}} ({{$srss->className}} - {{$srss->sectionName}} - {{$srss->roll_no}})</option>
                                                    @endif
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach
                                @endforeach
                            </select>
                        </form>
                        @endcan
                        @if($retrieveStudentActivities<>null)
                            @can('student-activity-write')
                                @if(!in_array('student-activity-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <div>
                                        <h4>Private Note : </h4>
                                        <span id="lbl" style="color: red"></span>
                                        <div>
                                            <textarea name="privateMessage" id="privateMessage" class="form-control" cols="60" rows="5"></textarea>
                                        </div>
                                        <div align="right" style="margin-top: 2%">
                                            <input type="submit" value="save" id="savePrivateNoteButton" class="btn btn-primary">
                                        </div>
                                    </div>
                                @endif
                            @endcan

                            <h2>Activities : </h2>
                            <table class="table table-striped" style="font-size: 15px" width="40%" id="studentActivitiesTable">
                                <th>Activity Type</th>
                                <th>Date</th>
                                <th>Message</th>
                                @foreach($retrieveStudentActivities as $singleActivity)
                                    <tr>
                                        <td>{{strtoupper($singleActivity->activity_type)}}</td>
                                        <td>{{$singleActivity->created_at->format('d/m/Y')}}</td>
                                        <td>{{$singleActivity->message}}</td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>--}}

    <script>
        $(document).ready(function () {
            $("#savePrivateNoteButton").click(function() {
                $("#lbl").html("");
                $("#lbl").fadeIn();
                if ($("#privateMessage").val() != "") {
                    var url             =   "{{route('save-private-note')}}";
                    var studentID       =   '{{$sID}}';
                    var privateMessage  =   $("#privateMessage").val();
                    $.post(url, {
                        studentID       :   studentID,
                        privateMessage  :   privateMessage,
                        _token          :   "{{csrf_token()}}"},
                        function (data) {
                        if (data.status === "success") {
                            //show success message
                            $("#privateMessage").val('');
                            $("#lbl").html("success");
                            $("#lbl").fadeOut(5000);
                            //append the new student activity
                            $("#studentActivitiesTable").append(
                            '<tr>'+
                            '<td>PRIVATE MESSAGE</td>'+
                            '<td>'+data.activityDate+'</td>'+
                            '<td>'+privateMessage+'</td>'+
                            '</tr>'
                            );
                        }
                    })
                }
                else if($("#privateMessage").val() == ""){
                    $("#lbl").html("Private Note Cant be blank");
                    $("#lbl").fadeOut(4000);
                }
            });
        });
    </script>


@endsection

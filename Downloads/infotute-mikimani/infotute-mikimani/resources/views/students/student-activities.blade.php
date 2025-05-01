@extends('layouts.UI.master')
@section('title')
    Student Activities
@endsection
@section('custom-css')
    <style>
        .red {
            color: red;
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
        }
    </style>
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Profile</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Applications</li>
                    <li class="breadcrumb-item active" aria-current="page">Activities</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('students.side_profile_menu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12">

                    <div class="card">
                        <div class="card-header">
                            <h3>Student Activities</h3>
                        </div>
                        <div class="card-body">
                            @if($singleStudent==0)
                                <form action="{{route('student-activities')}}" method="POST">
                                    @csrf
                                    <select name="student" data-live-search="true" class="select2" onchange="this.form.submit()">
                                        <option value="" selected disabled hidden>Select a Student</option>
                                        @foreach($allStudents as $stud)
                                            <option value="{{$stud['id']}}" @if($sID==$stud['id']) selected @endif>{{$stud['first_name']}} {{$stud['last_name']}} ({{$stud['class_name']}} - {{$stud['section_name']}} - {{$stud['id_no']}})</option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif
                            @if($retrieveStudentActivities<>null)
                                @can('student-activity-write')
                                    @if(!in_array('student-activity-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <div>
                                            <form action="{{route('save-private-note')}}" method="post">
                                                @csrf
                                                <h4>Private Note : </h4>
                                                <div>
                                                    <textarea name="privateMessage" id="privateMessage" class="form-control" cols="60" rows="3" required></textarea>
                                                </div>
                                                <div align="right" style="margin-top: 2%">
                                                    <input type="hidden" value="{{$sID}}" name="studentID">
                                                    <input type="submit" value="save" id="savePrivateNoteButton" class="btn btn-primary">
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                @endcan

                            @endif
                        </div>
                    </div>


                    <div class="row">
                        <h3>Activities</h3>
                        <div class="col-md-12 m-b-30" style="overflow-y: auto; height:700px; ">

                            <ul class="timelineleft pb-5">

                                @foreach($retrieveStudentActivities as $singleActivity)
                                    <li class="timeleft-label"><span class="bg-pink">{{\Carbon\Carbon::parse($singleActivity->created_at)->format('d M Y')}}</span></li>
                                    <li>
                                        @if($singleActivity->activity_type=="profile")
                                            <i class="fa fa-user bg-secondary"></i>

                                        @elseif($singleActivity->activity_type=="private message")
                                            <i class="fa fa-envelope-o bg-warning"></i>
                                        @elseif($singleActivity->activity_type=="invoice")
                                            <i class="fa fa-file-pdf-o bg-pink"></i>
                                        @elseif($singleActivity->activity_type=="health")
                                            <i class="fa fa-heartbeat bg-success"></i>
                                        @else

                                        @endif

                                        <div class="timelineleft-item">
                                            <span class="time"><i class="fa fa-clock-o text-danger"></i>{{$singleActivity->created_at->diffForHumans()}}</span>
                                            <h4 class="timelineleft-header"><span style="font-size: 14px">{{strtoupper($singleActivity->activity_type)}}</span></h4>
                                            <div class="timelineleft-body">
                                                <span>{{$singleActivity->message}}</span>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach


                                {{--<li class="timeleft-label"><span class="bg-secondary">05 Aug. 2020</span></li>
                                <li>
                                    <i class="fa fa-user bg-secondary"></i>
                                    <div class="timelineleft-item">
                                        <span class="time"><i class="fa fa-clock-o text-danger"></i> 2 months ago</span>
                                        <h3 class="timelineleft-header no-border"><span style="font-size: 14px">You updated Student profile.</span></h3>
                                    </div>
                                </li>


                                <li class="timeleft-label"><span class="bg-yellow">20 July. 2020</span></li>
                                <li>
                                    <i class="fa fa-envelope-o bg-warning"></i>
                                    <div class="timelineleft-item">
                                        <span class="time"><i class="fa fa-clock-o text-danger"></i> 3 months ago</span>
                                        <h4 class="timelineleft-header"><span style="font-size: 14px">You sent email.</span></h4>
                                        <div class="timelineleft-body">
                                            VIN School A new online notice board message is posted by VIN School All students are asked to pay their fees Thanks! VIN School Admi
                                        </div>
                                    </div>
                                </li>


                                <li class="timeleft-label"><span class="bg-gradient-success">10 May. 2020</span></li>
                                <li>
                                    <i class="fa fa-heartbeat bg-success"></i>
                                    <div class="timelineleft-item">
                                        <span class="time"><i class="fa fa-clock-o text-danger"></i> 4 months ago</span>
                                        <h4 class="timelineleft-header"><span style="font-size: 14px">You added Health Record data.</span></h4>
                                        <div class="timelineleft-body">
                                            Type - Routine Checkup <br>
                                            Details - Height: 162, Weight: 60, BMI: Healthyweight
                                        </div>
                                    </div>
                                </li>--}}
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
@section('custom-script')

@endsection

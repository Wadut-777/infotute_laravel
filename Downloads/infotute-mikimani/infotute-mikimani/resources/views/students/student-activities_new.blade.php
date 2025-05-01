@extends('layouts_new.master')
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
        .timeline-with-icons {
            border-left: 2px solid hsl(0, 0%, 90%);
            position: relative;
            list-style: none;
        }

        .timeline-with-icons .timeline-item {
            position: relative;
        }

        .timeline-with-icons .timeline-item:after {
            position: absolute;
            display: block;
            top: 0;
        }

        .timeline-with-icons .timeline-icon {
            position: absolute;
            left: -48px;
            background-color: hsl(217, 88.2%, 90%);
            color: hsl(217, 88.8%, 35.1%);
            border-radius: 50%;
            height: 31px;
            width: 31px;
            display: flex;
            align-items: center;
            justify-content: center;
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
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Admission-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Activities</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('students.side_profile_menu_new')
                </div>


                <div class="col-xl-9 mt-2">
                    @include('students.student-details1_topbar')
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box text-dark">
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
                    </div>

                    <div class="row">
                        <h3>Activities</h3>
                        <section class="py-5">
                            <ul class="timeline-with-icons">
                                @foreach($retrieveStudentActivities as $singleActivity)
                                    <div class="box p-2 bg-success-light">
                                <li class="timeline-item mb-5">

                                    <span class="timeline-icon">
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
                                    </span>
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="fw-bold">{{strtoupper($singleActivity->activity_type)}}</h5>
                                        </div>
                                        <div align="right" class="col-6">
                                            <i class="fa fa-clock-o text-danger"></i>{{$singleActivity->created_at->diffForHumans()}}
                                        </div>
                                    </div>

                                    <p class="text-muted mb-2 fw-bold">{{\Carbon\Carbon::parse($singleActivity->created_at)->format('d M Y')}}</p>
                                    <p class="text-muted">
                                        {{$singleActivity->message}}
                                    </p>
                                </li>
                                    </div>
                                @endforeach
                            </ul>
                        </section>

                            {{--<ul class="timelineleft pb-5">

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


                                --}}{{--<li class="timeleft-label"><span class="bg-secondary">05 Aug. 2020</span></li>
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
                                </li>--}}{{--
                            </ul>--}}

                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
@section('custom-script')
    <script>
    $(function() {
    $('#home_student').removeClass("active show");
    $('#activities').addClass("active show");
    });
    </script>
@endsection

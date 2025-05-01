@extends('layouts_new.master')
@section('title')
    Student Details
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
                                    <li class="breadcrumb-item active" aria-current="page">Home</li>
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
                        <div class="box-body">

                            {{--<div class="row gx-2 gy-2">
                                        <div class="col-12">
                                            <div class="news-slider owl-carousel">
                                                <div class="box border border-light">
                                                    <div class="box-body">
                                                        <div class="text-start">
                                                            <h4 class="box-title text-success">P1</h4>
                                                            <p class="my-10">
                                                                <small>
                                                                    <i class="fa fa-clock-o" style="color: lightgreen"></i> 10 AM-<i class="fa fa-clock-o" style="color: red"></i>11 AM
                                                                </small>
                                                            </p>
                                                            <p class="box-text">English</p>
                                                            <p class="my-0">
                                                                <small>
                                                                    <i class="fa fa-user"></i> by <a href="#">John</a>
                                                                </small>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <!-- /.box-body -->
                                                </div>
                                                <div class="box border border-light">
                                                    <div class="box-body">
                                                        <div class="text-start">
                                                            <h4 class="box-title text-success">P2</h4>
                                                            <p class="my-10">
                                                                <small>
                                                                    <i class="fa fa-clock-o" style="color: lightgreen"></i> 10 AM-<i class="fa fa-clock-o" style="color: red"></i>11 AM
                                                                </small>
                                                            </p>
                                                            <p class="box-text">English</p>
                                                            <p class="my-0">
                                                                <small>
                                                                    <i class="fa fa-user"></i> by <a href="#">John</a>
                                                                </small>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <!-- /.box-body -->
                                                </div>
                                                <div class="box border border-light">
                                                    <div class="box-body">
                                                        <div class="text-start">
                                                            <h4 class="box-title text-success">P3</h4>
                                                            <p class="my-10">
                                                                <small>
                                                                    <i class="fa fa-clock-o" style="color: lightgreen"></i> 10 AM-<i class="fa fa-clock-o" style="color: red"></i>11 AM
                                                                </small>
                                                            </p>
                                                            <p class="box-text">English</p>
                                                            <p class="my-0">
                                                                <small>
                                                                    <i class="fa fa-user"></i> by <a href="#">John</a>
                                                                </small>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <!-- /.box-body -->
                                                </div>
                                                <div class="box border border-light">
                                                    <div class="box-body">
                                                        <div class="text-start">
                                                            <h4 class="box-title text-success">P4</h4>
                                                            <p class="my-10">
                                                                <small>
                                                                    <i class="fa fa-clock-o" style="color: lightgreen"></i> 10 AM-<i class="fa fa-clock-o" style="color: red"></i>11 AM
                                                                </small>
                                                            </p>
                                                            <p class="box-text">English</p>
                                                            <p class="my-0">
                                                                <small>
                                                                    <i class="fa fa-user"></i> by <a href="#">John</a>
                                                                </small>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <!-- /.box-body -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>--}}

                            <div class="col-xl-12 col-12">
                                @include('students.student_class-schedule')
                            </div>

                            {{--
                                                                     <div class="col-12 col-sm-6">
                                                                        <div class="border border-light">
                                                                            <div class="box-body d-flex align-items-center pb-0">
                                                                                <div class="d-flex flex-column flex-grow-1">
                                                                                    <a href="#" class="box-title fw-600 text-muted hover-primary fs-18">Current Class Going On</a>
                                                                                    <div class="fw-bold text-success mt-20 mb-10">11:30AM - 12:30PM ( 30 mins left ) </div>
                                                                                    <a href="#" class="box-title text-muted fw-600 fs-18 mb-2 hover-primary">Moni Shekhawat</a>
                                                                                </div>
                                                                                <img src="../images/avatar/avatar-1.png" alt="" class="align-self-end h-100">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12 col-sm-6">
                                                                        <div class="border border-light">
                                                                            <div class="box-body">
                                                                                <div class="row align-items-center justify-content-center">
                                                                                    <div class="col-auto">
                                                                                        <img class="img-fluid rounded-circle" style="width:70px;" src="{{URL::asset('images/avatar/avatar-1.png')}}" alt="dashboard-user">
                                                                                    </div>
                                                                                    <div class="col">
                                                                                        <h5>Activities</h5>
                                                                                    </div>
                                                                                </div>
                                                                                <ul class="task-list">
                                                                                    <li>
                                                                                        <i class="task-icon bg-c-green"></i>
                                                                                        <h6>Anton Knudsen<span class="float-right text-muted ms-60">14 AUG</span></h6>
                                                                                        <p class="text-muted">Lorem ipsum is dolorem…</p>
                                                                                    </li>
                                                                                    <li>
                                                                                        <i class="task-icon bg-c-green"></i>
                                                                                        <h6>Anton Knudsen<span class="float-right text-muted ms-60">14 AUG</span></h6>
                                                                                        <p class="text-muted">Lorem ipsum is dolorem…</p>
                                                                                    </li>
                                                                                    <li>
                                                                                        <i class="task-icon bg-c-green"></i>
                                                                                        <h6>Anton Knudsen<span class="float-right text-muted ms-60">14 AUG</span></h6>
                                                                                        <p class="text-muted">Lorem ipsum is dolorem…</p>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                            <div class="row">
                                <div class="col-xl-6 col-lg-6">
                            <div class="row">
                                {{--<div class="col-md-6 col-xl-4">
                                    <div class="box bg-success-light">
                                        <div class="box-body">
                                            <div class="d-flex">
                                                <h5 class="fw-600 mb-0">Heart Rate</h5>
                                                <span class="badge badge-info badge-pill align-self-center ms-auto"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                                            </div>
                                            <div>
                                                @if ($incidentHeartRate!=null)
                                                    {{$incidentHeartRate->comment}}
                                                @else
                                                    N/A
                                                @endif
                                            </div>
                                        </div>
                                        <div class="container-fluid">
                                            <div id="chart_bar_basic"></div>
                                        </div>
                                    </div>
                                </div>--}}
                                <div class="col-md-12 col-xl-6">
                                    <div class="box" style="background-color: #c7ffc7">
                                        <div class="box-body">
                                            <div class="d-flex">
                                                <h5 class="fw-600 mb-0">Blood PressureS</h5>
                                                <span class="badge badge-success badge-pill align-self-center ms-auto"><i class="fa fa-heartbeat" aria-hidden="true"></i></span>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="flexbox mb-1">
                           <span>
                               <span class="fs-20"> Upper </span><br>
                                @if ($incidentPressureHigh!=null)
                                   {{$incidentPressureHigh->comment}}
                               @else
                                   N/A
                               @endif
                           </span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="flexbox mb-1">
                           <span>
                               <span class="fs-20"> Lower </span><br>
                               @if ($incidentPressureLow!=null)
                                   {{$incidentPressureLow->comment}}
                               @else
                                   N/A
                               @endif
                           </span>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-xl-6">
                                    <div class="box" style="background-color: #c7ffc7">
                                        <div class="box-body">
                                            <div class="d-flex">
                                                <h5 class="fw-600 mb-0">Fever History</h5>
                                            </div>
                                            <div>
                                                <h6>
                                                    @if ($incidentFever!=null)
                                                    {{Carbon\Carbon::parse($incidentFever->incident_date)->format('d-m-Y')}}
                                                    @else
                                                        N/A
                                                    @endif
                                                </h6>
                                                <h3> @if ($incidentFever!=null)
                                                        {{$incidentFever->comment}}
                                                    @else
                                                        N/A
                                                    @endif
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                               {{-- <div class="col-md-6 col-xl-4">
                                    <div class="box bg-warning-light">
                                        <div class="box-body">
                                            <div class="d-flex">
                                                <h5 class="fw-600 mb-0">Fever</h5>
                                                <span class="badge badge-warning badge-pill align-self-center ms-auto"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                                            </div>
                                                <div>
                                                    @if ($incidentFever!=null)
                                                    {{$incidentFever->comment}}
                                                    @else
                                                    N/A
                                                    @endif
                                                </div>
                                        </div>
                                        <div class="container-fluid">
                                            <div id="chart_bar_basic1"></div>
                                        </div>
                                    </div>
                                </div>--}}
                                <div class="col-md-12 col-xl-6">
                                    <div class="box" style="background-color: #c7ffc7">
                                        <div class="box-body">
                                            <div class="d-flex">
                                                <h5 class="fw-600 mb-0">Emergency Contact</h5>
                                                <span class="badge badge-success badge-pill align-self-center ms-auto"><i class="fa fa-phone" aria-hidden="true"></i></span>
                                            </div>
                                            <span class="badge badge-pill badge-danger">{{$studentDetails['parents']['mobile']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-xl-6">
                                    <div class="box" style="background-color: #c7ffc7">
                                        <div class="box-body">
                                            <div class="d-flex">
                                                <span class="text-success fw-600 mb-0">DR. RANJIT PATHAK</span>
                                                <span class="badge badge-success badge-pill align-self-center ms-auto"><i class="fa fa-user-o" aria-hidden="true"></i></span>
                                            </div>
                                            <div>
                                                My Doctor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                </div>
                            <div class="col-xl-6 col-lg-6">
                                <div class="box">
                                    <div class="box-header">
                                        <h4 class="box-title">Current Vitals</h4>
                                    </div>
                                    <div class="box-body">
                                        <div class="flexbox bb-1 mb-15">
                                            <div><p><span class="text-mute">Student Name:</span> <strong>{{$studentDetails['first_name']}} {{$studentDetails['last_name']}}</strong></p></div>
                                            <div><p><span class="text-mute">Unique Id:</span> <strong>{{$studentDetails['id_no']}}</strong></p></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="row bb-1 pb-10">

                                                    <div class="col-4">
                                                        <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/weight.png" alt="">
                                                        <div>
                                                            <p class="mb-0"><small>Weight</small></p>
                                                            <h5 class="mb-0"><strong> @if ($studentWeight!=null)
                                                                        {{$studentWeight->comment}}
                                                                    @else
                                                                        N/A
                                                                    @endif kg</strong></h5>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 bs-1 be-1">
                                                        <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/human.png" alt="">
                                                        <div>
                                                            <p class="mb-0"><small>Height</small></p>
                                                            <h5 class=" mb-0"><strong>
                                                                    @if ($studentHeight!=null)
                                                                        {{$studentHeight->comment}}
                                                                    @else
                                                                        N/A
                                                                    @endif cm</strong></h5>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/bmi.png" alt="">
                                                        <div>
                                                            <p class="mb-0"><small>BMI</small></p>
                                                            <h5 class="mb-0"><strong>
                                                                    @if ($studentBmi!=null)
                                                                        {{$studentBmi->comment}}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </strong></h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-5 col-md-6 col-12">
                                    <div class="box bg-secondary-light pull-up" style="background-image: url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/st-1.svg); background-position: right bottom; background-repeat: no-repeat;">
                                        <div class="box-header">
                                            <b style="font-size: large">Attendance</b>
                                        </div>
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="flexbox mb-1">
                                                            <span>
                                                                <span class="fs-20"> <i class="fa fa-calendar-check-o"></i> </span><br>
                                                                Present
                                                            </span>
                                                        <span class="text-primary fs-20">@if($student_present){{round(($student_present/($student_present+$student_absent)*100), 2)}}% @else N/A @endif</span>
                                                    </div>

                                                </div>
                                                <div class="col-md-6">
                                                    <div class="flexbox mb-1">
                                                            <span>
                                                                <span class="fs-20"><i class="fa fa-calendar-times-o"></i></span><br>
                                                                Absent
                                                            </span>
                                                        <span class="text-danger fs-20">@if($student_absent) {{round(($student_absent/($student_present+$student_absent)*100), 2)}}% @else N/A @endif</span>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-7 col-md-6 col-12">
                                    <div class="box bg-secondary-light pull-up" style="background-image: url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/st-1.svg); background-position: right bottom; background-repeat: no-repeat;">
                                        <div class="box-header">
                                            <b style="font-size: large">Library</b>
                                        </div>
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="flexbox mb-1">
                                                                    <span>
                                                                        <span class="fs-20"> <i class="fa fa-file-text-o"></i> </span><br>
                                                                        Total No of Books Issued
                                                                    </span>
                                                        <span class="text-primary fs-20">{{count($library)}}</span>
                                                    </div>
                                                </div>
                                                {{--<div class="col-md-3">
                                                    <div class="flexbox mb-1">
                                                                    <span>
                                                                        <span class="fs-20"> <i class="mdi mdi-calendar-clock"></i></span><br>
                                                                        Available Books
                                                                       --}}{{--Total No of Books Returned--}}{{--
                                                                    </span>
                                                        <span class="text-danger fs-20">{{count($libraryAvailable)}}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="flexbox mb-1">
                                                                    <span>
                                                                        <span class="fs-20"><i class="mdi mdi-clipboard-alert"></i></span><br>
                                                                        --}}{{--Total No of Books Due--}}{{--
                                                                        Issued Books
                                                                    </span>
                                                        <span class="text-danger fs-20">{{count($libraryIssue)}}</span>
                                                    </div>
                                                </div>--}}
                                                <div class="col-md-6">
                                                    <div class="flexbox mb-1">
                                                                    <span>
                                                                        <span class="fs-20"><i class="mdi mdi-clipboard-alert"></i></span><br>
                                                                        {{--Total No of Books OverDue--}}
                                                                        Pending Books
                                                                    </span>
                                                        <span class="text-danger fs-20">{{count($libraryPending)}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 col-12">
                                    <div class="box bg-secondary-light pull-up" style="background-image: url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/st-1.svg); background-position: right bottom; background-repeat: no-repeat;">
                                        <div class="box-header">
                                            <b style="font-size: large">Finance</b>
                                        </div>
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="flexbox mb-1">
                                                        <span>
                                                            <span class="fs-20"> <i class="fa fa-file-text-o"></i> </span><br>
                                                            Total Invoice
                                                        </span>
                                                        <span class="text-primary fs-20">{{$invoice}}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="flexbox mb-1">
                                                        <span>
                                                            <span class="fs-20"> <i class="mdi mdi-calendar-clock"></i></span><br>
                                                            Total Fee
                                                        </span>
                                                        <span class="text-danger fs-20">{{$total_invoice_amt_paid + $total_invoice_amt_due_till_today}}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="flexbox mb-1">
                                                        <span>
                                                            <span class="fs-20"> <i class="mdi mdi-calendar-clock"></i></span><br>
                                                            Paid Till Date
                                                        </span>
                                                        <span class="text-danger fs-20">{{$total_invoice_amt_paid}}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="flexbox mb-1">
                                                        <span>
                                                            <span class="fs-20"><i class="mdi mdi-clipboard-alert"></i></span><br>
                                                            Fee Due(As On Date)
                                                        </span>
                                                        <span class="text-danger fs-20">{{$total_invoice_amt_due_till_today}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{--
                                                                    <div class="col-12">
                                                                        <h4> <b></b> </h4>
                                                                    </div>
                                                                    <div class="col-xl-2 col-lg-4">
                                                                        <div class="box-body border border-light">
                                                                            <div class="flexbox mb-1">
                                            <span>
                                                <span class="fs-40"> <i class="fa fa-calendar-check-o"></i> </span><br>
                                                Present
                                            </span>
                                                                                <span class="text-primary fs-40">25%</span>
                                                                            </div>
                                                                            <div class="progress progress-xxs mt-10 mb-0">
                                                                                <div class="progress-bar" role="progressbar" style="width: 35%; height: 4px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="box-body border border-light">
                                                                            <div class="flexbox mb-1">
                                            <span>
                                                <span class="fs-40"><i class="fa fa-calendar-times-o"></i></span><br>
                                                Absent
                                            </span>
                                                                                <span class="text-danger fs-40">5%</span>
                                                                            </div>
                                                                            <div class="progress progress-xxs mt-10 mb-0">
                                                                                <div class="progress-bar bg-danger" role="progressbar" style="width: 5%; height: 4px;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row gx-2 gy-2 mt-2">
                                                                    <div class="col-12">
                                                                        <h4> <b>Finance</b> </h4>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light">
                                                                            <div class="box-body d-flex flex-row justify-content-between">
                                                                                <div class="d-flex flex-column">
                                                                                    <h1>450</h1>
                                                                                    <h6>Total Invoice</h6>
                                                                                </div>
                                                                                <div class="fs-60">
                                                                                    <i class="fa fa-file-text-o"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light">
                                                                            <div class="box-body d-flex flex-row justify-content-between">
                                                                                <div class="d-flex flex-column">
                                                                                    <h1>40</h1>
                                                                                    <h6>Total Due</h6>
                                                                                </div>
                                                                                <div class="fs-60">
                                                                                    <i class="mdi mdi-calendar-clock"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light">
                                                                            <div class="box-body d-flex flex-row justify-content-between">
                                                                                <div class="d-flex flex-column">
                                                                                    <h1>40</h1>
                                                                                    <h6>Total OverDue</h6>
                                                                                </div>
                                                                                <div class="fs-60">
                                                                                    <i class="mdi mdi-clipboard-alert"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row gx-2 gy-2 mt-2">
                                                                    <div class="col-12">
                                                                        <h4> <b>Library</b> </h4>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light">
                                                                            <div class="box-body d-flex flex-row justify-content-between">
                                                                                <div class="d-flex flex-column">
                                                                                    <h1>450</h1>
                                                                                    <h6>Total No of Books Issued</h6>
                                                                                </div>
                                                                                <div class="fs-60">
                                                                                    <i class="fa fa-file-text-o"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light">
                                                                            <div class="box-body d-flex flex-row justify-content-between">
                                                                                <div class="d-flex flex-column">
                                                                                    <h1>40</h1>
                                                                                    <h6>Total No of Books Returned</h6>
                                                                                </div>
                                                                                <div class="fs-60">
                                                                                    <i class="mdi mdi-calendar-clock"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light">
                                                                            <div class="box-body d-flex flex-row justify-content-between">
                                                                                <div class="d-flex flex-column">
                                                                                    <h1>40</h1>
                                                                                    <h6>Total No of Books Due</h6>
                                                                                </div>
                                                                                <div class="fs-60">
                                                                                    <i class="mdi mdi-clipboard-alert"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light">
                                                                            <div class="box-body d-flex flex-row justify-content-between">
                                                                                <div class="d-flex flex-column">
                                                                                    <h1>40</h1>
                                                                                    <h6>Total No of Books OverDue</h6>
                                                                                </div>
                                                                                <div class="fs-60">
                                                                                    <i class="mdi mdi-clipboard-alert"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row gx-2 gy-2 mt-2">
                                                                    <div class="col-12">
                                                                        <h4> <b>Health</b> </h4>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light">
                                                                            <div class="box-body">
                                                                                <div class="row">
                                                                                    <div class="col-12">
                                                                                        <div class="row pb-10">
                                                                                            <div class="col-4">
                                                                                                <img class="img-fluid float-start w-30 mt-10 me-10" src="../images/weight.png" alt="">
                                                                                                <div>
                                                                                                    <p class="mb-0"><small>Weight</small></p>
                                                                                                    <h5 class="mb-0"><strong>230 Kgs</strong></h5>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-4 bs-1 be-1">
                                                                                                <img class="img-fluid float-start w-30 mt-10 me-10" src="../images/human.png" alt="">
                                                                                                <div>
                                                                                                    <p class="mb-0"><small>Height</small></p>
                                                                                                    <h5 class=" mb-0"><strong>6’1</strong></h5>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-4">
                                                                                                <img class="img-fluid float-start w-30 mt-10 me-10" src="../images/bmi.png" alt="">
                                                                                                <div>
                                                                                                    <p class="mb-0"><small>BMI</small></p>
                                                                                                    <h5 class="mb-0"><strong>30.34</strong></h5>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-xl-3 col-lg-4">
                                                                        <div class="border border-light bg-danger">
                                                                            <div class="box-body d-flex flex-row justify-content-between">
                                                                                <div class="d-flex flex-column">
                                                                                    <h1>B +</h1>
                                                                                    <h6>Blood Group</h6>
                                                                                </div>
                                                                                <div class="fs-60">
                                                                                    <i class="glyphicon glyphicon-tint"></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>--}}
                            <div class="row mt-2">
                                <div class="col-xl-4 col-lg-4">
                                    <div class="box">
                                        <div class="box-header text-large text-bold">Student Address</div>
                                        <div class="box-body">
                                  <span class="text-dark fs-20">{{$studentDetails['address']}}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-8">
                                    <div class="mapouter">
                                        <div class="gmap_canvas"><iframe class="gmap_iframe" width="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=1000&amp;height=300&amp;hl=en&amp;q={{$studentDetails['address']}}&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe><a href="https://www.fnfgo.com/">Friday Night Funkin Mods</a></div>
                                        <style>
                                            .mapouter {
                                                position: relative;
                                                text-align: right;
                                                width: 100%;
                                                height: 300px;
                                            }

                                            .gmap_canvas {
                                                overflow: hidden;
                                                background: none !important;
                                                width: 100%;
                                                height: 300px;
                                            }

                                            .gmap_iframe {
                                                height: 300px !important;
                                            }
                                        </style>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- End Footer-->
        </div>
    </div>
        {{--<script src="{{URL::asset('new_UI/dashboard_elements/js/vendors.min.js')}}"></script>
        <script src="{{URL::asset('new_UI/dashboard_elements/js/widget-blog.js')}}"></script>
        <script src="{{URL::asset('new_UI/dashboard_elements/js/d3.min.js')}}"></script>
        <script src="{{URL::asset('new_UI/dashboard_elements/js/d3_tooltip.js')}}"></script>--}}
        {{--<script src="{{URL::asset('new_UI/dashboard_elements/js/chart-widgets.js')}}"></script>--}}
@endsection



@section('custom-script')
            <script>
                $(function() {
                    $('#profile_student').removeClass("active show");
                    $('#home_student').addClass("active show");
                })
            </script>
@endsection

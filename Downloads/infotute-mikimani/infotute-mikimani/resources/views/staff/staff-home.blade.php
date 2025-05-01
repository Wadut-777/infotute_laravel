@extends('layouts_new.master')
@section('title')
    Staff Home
@endsection
@section('custom-css')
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
                                    <li class="breadcrumb-item"><a href="#">Staff</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("staff-applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Home</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('staff.side_profile_menu_new')
                </div>

                <div class="col-xl-9 mt-2">
                    @include('staff.staff-topbar')
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box text-dark">
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="row">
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

                           </span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="flexbox mb-1">
                           <span>
                               <span class="fs-20"> Lower </span><br>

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
                                                            <h6></h6>
                                                            <h3></h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 col-xl-6">
                                                <div class="box" style="background-color: #c7ffc7">
                                                    <div class="box-body">
                                                        <div class="d-flex">
                                                            <h5 class="fw-600 mb-0">Emergency Contact</h5>
                                                            <span class="badge badge-success badge-pill align-self-center ms-auto"><i class="fa fa-phone" aria-hidden="true"></i></span>
                                                        </div>
                                                        <span class="badge badge-pill badge-danger">{{$staffDetails['phone']}}</span>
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
                                                    <div><p><span class="text-mute">Staff Name:</span> <strong>{{$staffDetails['first_name']}} {{$staffDetails['last_name']}}</strong></p></div>
                                                    <div><p><span class="text-mute">Unique Id:</span> <strong>{{$staffDetails['id_no']}}</strong></p></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="row bb-1 pb-10">

                                                            <div class="col-4">
                                                                <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/weight.png" alt="">
                                                                <div>
                                                                    <p class="mb-0"><small>Weight</small></p>
                                                                    <h5 class="mb-0"><strong> </strong></h5>
                                                                </div>
                                                            </div>
                                                            <div class="col-4 bs-1 be-1">
                                                                <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/human.png" alt="">
                                                                <div>
                                                                    <p class="mb-0"><small>Height</small></p>
                                                                    <h5 class=" mb-0"><strong></strong></h5>
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/bmi.png" alt="">
                                                                <div>
                                                                    <p class="mb-0"><small>BMI</small></p>
                                                                    <h5 class="mb-0"><strong></strong></h5>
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
                                                            <span class="text-primary fs-20">75%</span>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="flexbox mb-1">
                                                            <span>
                                                                <span class="fs-20"><i class="fa fa-calendar-times-o"></i></span><br>
                                                                Absent
                                                            </span>
                                                            <span class="text-danger fs-20">25%</span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-md-6 col-12">
                                        <div class="box bg-secondary-light pull-up" style="background-image: url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/st-1.svg); background-position: right bottom; background-repeat: no-repeat;">
                                            <div class="box-header">
                                                <b style="font-size: large">Finance</b>
                                            </div>
                                            <div class="box-body">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="flexbox mb-1">
                                                        <span>
                                                            <span class="fs-20"> <i class="fa fa-file-text-o"></i> </span><br>
                                                            Total Invoice
                                                        </span>
                                                            <span class="text-primary fs-20">80</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="flexbox mb-1">
                                                        <span>
                                                            <span class="fs-20"> <i class="mdi mdi-calendar-clock"></i></span><br>
                                                            Total Due
                                                        </span>
                                                            <span class="text-danger fs-20">40</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="flexbox mb-1">
                                                        <span>
                                                            <span class="fs-20"><i class="mdi mdi-clipboard-alert"></i></span><br>
                                                            Total OverDue
                                                        </span>
                                                            <span class="text-danger fs-20">40</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-md-6 col-12">
                                        <div class="box bg-secondary-light pull-up" style="background-image: url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/st-1.svg); background-position: right bottom; background-repeat: no-repeat;">
                                            <div class="box-header">
                                                <b style="font-size: large">Library</b>
                                            </div>
                                            <div class="box-body">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="flexbox mb-1">
                                                                    <span>
                                                                        <span class="fs-20"> <i class="fa fa-file-text-o"></i> </span><br>
                                                                        Total No of Books Issued
                                                                    </span>
                                                            <span class="text-primary fs-20">{{count($library)}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="flexbox mb-1">
                                                                    <span>
                                                                        <span class="fs-20"> <i class="mdi mdi-calendar-clock"></i></span><br>
                                                                        Available Books
                                                                       {{--Total No of Books Returned--}}
                                                                    </span>
                                                            <span class="text-danger fs-20">{{count($libraryAvailable)}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="flexbox mb-1">
                                                                    <span>
                                                                        <span class="fs-20"><i class="mdi mdi-clipboard-alert"></i></span><br>
                                                                        {{--Total No of Books Due--}}
                                                                        Issued Books
                                                                    </span>
                                                            <span class="text-danger fs-20">{{count($libraryIssue)}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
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
                                </div>
                                <div class="row mt-2">
                                    <div class="col-xl-4 col-lg-4">
                                        <div class="box">
                                            <div class="box-header text-large text-bold">Staff Address</div>
                                            <div class="box-body">
                                                <span class="text-dark fs-20">
                                                    @foreach($details as $detail)
                                                        @if($detail->label_name=="PS")
                                                            P.S: {{$detail->value}};
                                                        @endif
                                                            @if($detail->label_name=="District")
                                                                Dist: {{$detail->value}};
                                                            @endif
                                                            @if($detail->label_name=="State")
                                                                State: {{$detail->value}};
                                                            @endif
                                                            @if($detail->label_name=="Vill/Ward")
                                                                Vill/WN: {{$detail->value}};
                                                            @endif
                                                            @if($detail->label_name=="PIN")
                                                                PIN: {{$detail->value}};
                                                            @endif
                                                            @if($detail->label_name=="PO")
                                                                P.O: {{$detail->value}}
                                                            @endif
                                                    @endforeach
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-8 col-lg-8">
                                        <div class="mapouter">
                                            <div class="gmap_canvas"><iframe class="gmap_iframe" width="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=1000&amp;height=300&amp;hl=en&amp;q=Ganeshguri&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe><a href="https://www.fnfgo.com/">Friday Night Funkin Mods</a></div>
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
            </div>

            <!-- End Footer-->
        </div>
    </div>
@endsection

@section('custom-script')

@endsection

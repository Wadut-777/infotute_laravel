@extends('layouts_new.master')

@section('custom-css')

    <link rel="icon" href="https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/favicon.ico">
    <link rel="icon" href="https://rhythm-admin-template.multipurposethemes.com/images/favicon.ico">
    <link rel="icon" href="https://crypto-admin-templates.multipurposethemes.com/sass/bs5/images/favicon.ico">
    <link href="https://www.amcharts.com/lib/3/plugins/export/export.css" rel="stylesheet" type="text/css" />

    {{--school management system--}}

    <link href="https://guateapps.app/updated/public/style/cms/icon_fonts_assets/picons-social/style.css" rel="stylesheet">
    <link href="https://guateapps.app/updated/public/style/cms/icon_fonts_assets/picons-thin/style.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://guateapps.app/updated/public/style/olapp/css/main.css">

    <link rel="stylesheet" href="{{URL::asset('new_UI/dashboard_elements/css/vendors_css.css')}}">
    <link rel="stylesheet" href="{{URL::asset('new_UI/dashboard_elements/css/horizontal-menu.css')}}">
    <link rel="stylesheet" href="{{URL::asset('new_UI/dashboard_elements/css/style.css')}}">
    <link rel="stylesheet" href="{{URL::asset('new_UI/dashboard_elements/css/skin_color.css')}}">
    <link rel="stylesheet" href="{{URL::asset('new_UI/dashboard_elements/css/custom.css')}}">
<style>
    #demoDW {
        width: 100%;
        max-height: 500px;
        overflow: auto;
    }

    /* (B) STICKY HEADERS */
    #demoDT th {
        position: sticky;
        top: 0;
        z-index: 2;
    }
    #demoDT th[scope=row] {
        left: 0;
        z-index: 1;
    }

    /* (C) COSMETICS - NOT IMPORTANT */
    #demoDT th{
        /*  font-size: 20px;
          padding: 10px;*/
        /*   text-align: left;*/
        /*min-width: 500px;*/
    }
    #demoDT th { background: #e4ebff; }
    #demoDT td { background: #f9fafc; }
</style>
@endsection

@section('main-content')

<div class="box">
    <div class="box-body">
    <div class="row">
        <div class="col-xl-4">
            @include('dashboard.widgets_items.student_attendance')
        </div>
        @include('dashboard.widgets_items.class_schedule')
        <div class="col-xl-4">
        <div class="box bs-5 border-danger rounded pull-up">
            <div class="box-body">
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center pe-2 justify-content-between">
                        <h4 class="fw-500">
                            Common English
                        </h4>
                        <div class="dropdown">
                            <a data-bs-toggle="dropdown" href="#" class="px-10 pt-5"><i class="ti-more-alt"></i></a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="#"><i class="ti-import"></i> Import</a>
                                <a class="dropdown-item" href="#"><i class="ti-export"></i> Export</a>
                                <a class="dropdown-item" href="#"><i class="ti-printer"></i> Print</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#"><i class="ti-settings"></i> Settings</a>
                            </div>
                        </div>
                    </div>
                    <p class="fs-16">
                        Thu 13 PM - 15 PM
                    </p>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-10">
                    <div class="d-flex">
                        <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                            <img src="../new_UI/images/avatar/avatar-1.png" class="h-50 align-self-end" alt="">
                        </a>
                        <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                            <img src="../new_UI/images/avatar/avatar-3.png" class="h-50 align-self-end" alt="">
                        </a>
                        <a href="#" class="me-15 bg-lightest h-50 w-50 l-h-50 rounded-circle text-center overflow-hidden">
                            <img src="../new_UI/images/avatar/avatar-4.png" class="h-50 align-self-end" alt="">
                        </a>
                    </div>
                    <button type="button" class="waves-effect waves-circle btn btn-circle btn-dark"><i class="mdi mdi-plus"></i></button>
                </div>
            </div>
        </div>
        </div>
        <div class="col-2">
            <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                <div class="box-body py-25 bg-info-light px-5">
                    <p class="fw-600 text-info">Courses in Progress</p>
                </div>
                <div class="box-body">
                    <h1 class="countnm fs-50 m-0">5</h1>
                </div>
            </a>
        </div>
        <div class="col-2">
            <a class="box box-link-shadow text-center pull-up" href="javascript:void(0)">
                <div class="box-body py-25 bg-info-light px-5">
                    <p class="fw-600 text-info">Forum Discussion</p>
                </div>
                <div class="box-body">
                    <h1 class="countnm fs-50 m-0">25</h1>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-12">
            <div class="box">
                <div class="box-header with-border">
                    <h4 class="box-title">Working Hours</h4>
                    <ul class="box-controls pull-right d-md-flex d-none">
                        <li class="dropdown">
                            <button class="dropdown-toggle btn btn-warning-light px-10" data-bs-toggle="dropdown" href="#">Today</button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item active" href="#">Today</a>
                                <a class="dropdown-item" href="#">Yesterday</a>
                                <a class="dropdown-item" href="#">Last week</a>
                                <a class="dropdown-item" href="#">Last month</a>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="box-body">
                    <div id="revenue5"></div>
                    <div class="d-flex justify-content-center">
                        <p class="d-flex align-items-center fw-600 mx-20"><span class="badge badge-xl badge-dot badge-warning me-20"></span> Progress</p>
                        <p class="d-flex align-items-center fw-600 mx-20"><span class="badge badge-xl badge-dot badge-primary me-20"></span> Done</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-12">
            <div class="box bg-secondary-light pull-up" style="background-image: url(https://www.multipurposethemes.com/admin/eduadmin-template/bs5/images/svg-icon/color-svg/st-1.svg); background-position: right bottom; background-repeat: no-repeat;">
                <div class="box-body">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center pe-2 justify-content-between">
                            <div class="d-flex">
                                <span class="badge badge-primary me-15">Active</span>
                                <span class="badge badge-primary me-5"><i class="fa fa-lock"></i></span>
                                <span class="badge badge-primary"><i class="fa fa-clock-o"></i></span>
                            </div>
                            <div class="dropdown">
                                <a data-bs-toggle="dropdown" href="#" class="px-10 pt-5"><i class="ti-more-alt"></i></a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#"><i class="ti-import"></i> Import</a>
                                    <a class="dropdown-item" href="#"><i class="ti-export"></i> Export</a>
                                    <a class="dropdown-item" href="#"><i class="ti-printer"></i> Print</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#"><i class="ti-settings"></i> Settings</a>
                                </div>
                            </div>
                        </div>
                        <h4 class="mt-25 mb-5">It & software</h4>
                        <p class="text-fade mb-0 fs-12">45 Days Left</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-12">
            <div class="box">
                <div class="box-body">
                    <p class="text-fade">Heart Rate</p>
                    <h3 class="mt-0 mb-20">75/118</h3>
                    <div id="charts_widget_2_chart"></div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="box">
                <div class="box-body">
                    <div class="row justify-content-between">
                        <div class="col-xxxl-4 col-xl-5 col-12">
                            <div class="p-10">
                                <h5 class="text-uppercase fw-600">Accounts Details</h5>
                                <h1 class="fw-700 text-dark mt-20">$2,128,022.00</h1>
                                <p class="mb-50">3.30142057 Expected</p>
                                <div class="d-md-flex d-block justify-content-between align-items-center">
                                    <div>
                                        <div class="d-flex align-items-center gap-items-3">
                                            <div class="w-70 h-70 bg-success-light rounded20 l-h-80 text-center">
                                                <i class="text-success ti-arrow-down fs-24"></i>
                                            </div>
                                            <div>
                                                <h3 class="my-0 text-dark fw-700">$325k</h3>
                                                <p class="mb-0">Income</p>
                                            </div>
                                        </div>
                                        <a href="#" class="btn btn-success mt-30 d-block mb-md-0 mb-30">Receive</a>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-items-3">
                                            <div class="w-70 h-70 bg-primary-light rounded20 l-h-80 text-center">
                                                <i class="text-primary ti-arrow-up fs-24"></i>
                                            </div>
                                            <div>
                                                <h3 class="my-0 text-dark fw-700">$128k</h3>
                                                <p class="mb-0">Expense</p>
                                            </div>
                                        </div>
                                        <a href="#" class="btn btn-primary mt-30 d-block">Send</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xxxl-8 col-xl-6 col-12">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-12">
                                    <div class="box bg-warning bg-brick-dark rounded30 mb-md-30 mt-30 mb-0">
                                        <div class="box-body">
                                            <div>
                                                <i class="cc BTC text-white" title="BTC"></i>
                                                <h4>Monthly</h4>
                                            </div>
                                            <div class="mt-100">
                                                <h3 class="fw-600">$325k</h3>
                                                <h6>3.3017 Cash</h6>
                                                <h6>3.3017 Bank</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12">
                                    <div class="box bg-primary bg-brick-dark rounded30 mb-md-30 mt-30 mb-0">
                                        <div class="box-body">
                                            <div>
                                                <i class="cc XRP text-white" title="XRP"></i>
                                                <h4>Weekly</h4>
                                            </div>
                                            <div class="mt-100">
                                                <h3 class="fw-600">$278k</h3>
                                                <h6>12.2462 Cash</h6>
                                                <h6>12.2462 Bank</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12">
                                    <div class="box bg-info bg-brick-dark rounded30 mb-md-30 mt-30 mb-0">
                                        <div class="box-body">
                                            <div>
                                                <i class="cc USDT text-white" title="USDT"></i>
                                                <h4>Today</h4>
                                            </div>
                                            <div class="mt-100">
                                                <h3 class="fw-600">$325k</h3>
                                                <h6>152.00 Cash</h6>
                                                <h6>152.00 Bank</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-4">
            <div class="box bg-success box-inverse">
                <div class="box-header">
                    <h4 class="box-title">Students</h4>
                </div>
                <div class="box-body">
                    <h3 class="mt-0 text-white text-center">362</h3>
                    <p class="mb-0 text-white-50 text-center">Total Staff</p>

                    <div class="p-2">
                        <div class="row">
                            <div class="col-6 be-1">
                                <div class="d-flex align-items-center">
                                    <img src="../new_UI/images/female.svg" class="img-fluid me-10 w-50" alt="" />
                                    <div>
                                        <h2 class="mb-0 text-white">56 F</h2>
                                        <p class="mb-0 text-white-50">Present</p>
                                        <p class="mb-0 text-white-50">Absent</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <img src="../new_UI/images/male.svg" class="img-fluid me-10 w-50" alt="" />
                                    <div>
                                        <h2 class="mb-0 text-white">26 M</h2>
                                        <p class="mb-0 text-white-50">Present</p>
                                        <p class="mb-0 text-white-50">Absent</p>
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
        <div class="col-12 col-xl-6">
            <div class=" box-body">
                <div class="media align-items-center p-0 Eth_box justify-content-between ">
                    <div class=" d-flex m-0">
                        <a href="#"><i class="cc ETH-alt" title="XRP"></i></a>
                        <div>
                            <h3 class="mt-15 fw-500">Ethereum<sup class="text-fade">#2</sup></h3>
                            <p class="main_font_1 mb-0 fw-500">$3,400.80
                                <sup><small class=" text-success"><i class="fa fa-caret-up text-success me-1"></i>0.50%</small></sup></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-12 col-xl-6">
            <div class="box box-body">
                <div class="row g-0 py-2">
                    <div class="col-12 col-lg-4 col-md-4">
                        <div class="box-body be-1 border-light">
                            <div class="media align-items-center p-0 justify-content-between">
                                <div class="d-flex m-0">
                                    <a href="#"><i class="cc MONA" title="XRP"></i></a>
                                    <p class="mt-20 text-fade">#4548</p>
                                </div>
                            </div>
                            <div class=" mt-10">
                                <p class="fw-700 mb-0 fs-16 mt-30">Sanshu Inu</p>
                                <p class="fs-14 text-fade fw-500">Sanshu</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-4 hidden-down">
                        <div class="box-body be-1 border-light">
                            <div class="media align-items-center p-0 justify-content-between">
                                <div class="d-flex m-0">
                                    <a href="#"><i class="cc SCOT" title="XRP"></i></a>
                                    <p class="mt-20 text-fade">#250</p>
                                </div>
                            </div>
                            <div class=" mt-10">
                                <p class="fw-700 mb-0 fs-16 mt-30">SCOT</p>
                                <p class="fs-14 text-fade fw-500">SCOT</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-4 d-lg-block">
                        <div class="box-body btop-1">
                            <div class="media align-items-center p-0 justify-content-between">
                                <div class="d-flex m-0">
                                    <a href="#"><i class="cc QTUM" title="XRP"></i></a>
                                    <p class="mt-20 text-fade">#50</p>
                                </div>
                            </div>
                            <div class=" mt-10">
                                <p class="fw-700 mb-0 fs-16 mt-30">QTUM</p>
                                <p class="fs-14 text-fade fw-500">QTUM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-12">
            <div class="">
                <div class="row g-0">

                    <div class="col-12 col-lg-6 col-md-6 d-lg-block">
                        <div class="box pull-up">
                            <div class="box-body">
                                <div class="flexbox align-items-center">
                                    <div>
                                        <p class="no-margin fw-700 fs-16">Volume</p>
                                    </div>
                                    <div class="card-controls text-end">
                                        <li class="dropdown">
                                            <a data-bs-toggle="dropdown" href="#"><i class="fa fa-info-circle fs-20 text-fade"></i></a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <p class="p-10 mb-0">Crypto Information</p>
                                            </div>
                                        </li>
                                    </div>
                                </div>
                                <div class=" mt-20">
                                    <h2 class="fw-500 mb-0"><span class="text-fade">$</span> 15,569,745</h2>
                                    <p class="mb-5"><small class="fs-14 text-success "><i class="fa fa-caret-up text-success me-1"></i>0.50%</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 col-md-6 d-lg-block">
                        <div class="box pull-up">
                            <div class="box-body">
                                <div class="flexbox align-items-center ">
                                    <div>
                                        <p class="no-margin fw-700 fs-16">Circulating Supply</p>
                                    </div>
                                    <div class="card-controls text-end">
                                        <li class="dropdown">
                                            <a data-bs-toggle="dropdown" href="#"><i class="fa fa-info-circle fs-20 text-fade"></i></a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <p class="p-10 mb-0">Crypto Information</p>
                                            </div>
                                        </li>
                                    </div>
                                </div>
                                <div class=" mt-20">
                                    <h2 class="fw-500 mb-0">852,147<span class="fs-30 fw-300 text-fade"> ETH</span></h2>
                                    <p class="mb-5"><small class="fs-14 text-fade">111,145,875</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="row">
        <div class="col-md-6 col-xl-3">
        <div class="box">
            <div class="box-body">
                <div class="d-flex">
                    <h5 class="fw-600 mb-0">Heart Rate</h5>
                    <span class="badge badge-info badge-pill align-self-center ms-auto"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                </div>
                <div>
                    75/118

                </div>
            </div>
            <div class="container-fluid">
                <div id="chart_bar_basic"></div>
            </div>
        </div>
    </div>
        <div class="col-md-6 col-xl-3">
            <div class="box">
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
                               75
                           </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="flexbox mb-1">
                           <span>
                               <span class="fs-20"> Lower </span><br>
                               112
                           </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="box">
                <div class="box-body">
                    <div class="d-flex">
                        <h5 class="fw-600 mb-0">Fever History</h5>
                    </div>
                    <div>
                        <h6>1 to 10 Jan'21</h6>
                        <h3>99%</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="box">
                <div class="box-body">
                    <div class="d-flex">
                        <h5 class="fw-600 mb-0">Fever</h5>
                        <span class="badge badge-warning badge-pill align-self-center ms-auto"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                    </div>
                    <div>
                        100.8F

                    </div>
                </div>
                <div class="container-fluid">
                    <div id="chart_bar_basic1"></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="box">
                <div class="box-body">
                    <div class="d-flex">
                        <h5 class="fw-600 mb-0">Bill Due</h5>
                        <span class="badge badge-success badge-pill align-self-center ms-auto"><i class="fa fa-file-o" aria-hidden="true"></i></span>
                    </div>
                    <div>
                        $214.86
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="box">
                <div class="box-body">
                    <div class="d-flex">
                        <span class="text-success fw-600 mb-0">John Mark</span>
                        <span class="badge badge-success badge-pill align-self-center ms-auto"><i class="fa fa-user-o" aria-hidden="true"></i></span>
                    </div>
                    <div>
                        My Doctor
                    </div>
                </div>
            </div>
        </div>
    </div>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
        <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="box">
                <div class="box-header no-border">
                    <div class="box-tools pull-right">
                        <ul class="card-controls">
                            <li class="dropdown">
                                <a data-bs-toggle="dropdown" href="#"><i class="fa fa-cog"></i></a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item active" href="#">Today</a>
                                    <a class="dropdown-item" href="#">Yesterday</a>
                                    <a class="dropdown-item" href="#">Last week</a>
                                    <a class="dropdown-item" href="#">Last month</a>
                                </div>
                            </li>
                            <li><a href="#" class="link card-btn-reload" data-bs-toggle="tooltip" title="" data-bs-original-title="Refresh"><i class="fa fa-circle-thin"></i></a></li>
                        </ul>
                    </div>
                </div>

                <div class="box-body">
                    <div class="text-center">
                        <div class="easypie" data-percent="82" data-bar-color="#0bb2d4" data-scale-color="transparent">
                            <span class="icon-box"><i class="fa fa-trophy text-primary"></i></span>
                        </div>
                        <h3 class="countnm per mb-5">82%</h3>
                        <p class="mb-0">Target goal</p>
                        <p class="text-fade"><small>43% average</small></p>
                        <div id="linearea2" class="mt-15"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-12">
            <div class="box">
                <div class="box-header">
                    <h4 class="box-title">Overal appointment</h4>
                </div>
                <div class="box-body">
                    <div id="appointment_overview"></div>
                </div>
            </div>
        </div>
            <div class="col-xl-4 col-12">
                <div class="box">
                    <div class="box-header">
                        <h4 class="box-title">Current Vitals</h4>
                        <div class="box-controls pull-right">
                            <div class="lookup lookup-circle lookup-right">
                                <input type="text" name="s" placeholder="Patients id">
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="flexbox bb-1 mb-15">
                            <div><p><span class="text-mute">Patient Name:</span> <strong>Jonsahn</strong></p></div>
                            <div><p><span class="text-mute">Patient Id:</span> <strong>1254896</strong></p></div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="row bb-1 pb-10">
                                    <div class="col-4">
                                        <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/weight.png" alt="">
                                        <div>
                                            <p class="mb-0"><small>Weight</small></p>
                                            <h5 class="mb-0"><strong>230 ibs</strong></h5>
                                        </div>
                                    </div>
                                    <div class="col-4 bs-1 be-1">
                                        <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/human.png" alt="">
                                        <div>
                                            <p class="mb-0"><small>Height</small></p>
                                            <h5 class=" mb-0"><strong>6’1</strong></h5>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <img class="img-fluid float-start w-30 mt-10 me-10" src="https://rhythm-admin-template.multipurposethemes.com/images/bmi.png" alt="">
                                        <div>
                                            <p class="mb-0"><small>BMI</small></p>
                                            <h5 class="mb-0"><strong>30.34</strong></h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="row pt-5">
                                    <div class="col-12">
                                        <span class="text-danger">Blood Pressure</span>
                                    </div>
                                    <div class="col-6">
                                        <div class="progress progress-xs mb-0 mt-5 w-40">
                                            <div class="progress-bar progress-bar-success progress-bar-striped" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                                            </div>
                                        </div>
                                        <h2 class="float-start mt-0 me-10"><strong>150</strong></h2>
                                        <div>
                                            <p class="mb-0"><small>Systolic</small></p>
                                            <p class="mb-0 mt-0"><small class="vertical-align-super">mmHg</small></p>
                                        </div>
                                    </div>
                                    <div class="col-6 bs-1">
                                        <div class="progress progress-xs mb-0 mt-5 w-40">
                                            <div class="progress-bar progress-bar-success progress-bar-striped" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                                            </div>
                                        </div>
                                        <h2 class="float-start mt-0 me-10"><strong>90</strong></h2>
                                        <div>
                                            <p class="mb-0"><small>Diastolic</small></p>
                                            <p class="mb-0 mt-0"><small class="vertical-align-super">mmHg</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-body pt-0">
                        <p><small>Recorded on 25/05/2018</small></p>
                    </div>
                    <div class="box-body bg-danger">
                        <img src="https://rhythm-admin-template.multipurposethemes.com/images/smoking.png" alt="" class="float-start me-10">
                        <p>Smoking Status : current every day smoker</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-6 col-6">
                <div class="box">
                    <div class="box-body">
                        <div class="text-center">
                            <h1 class="fs-50 text-primary"><i class="mdi mdi-wheelchair-accessibility"></i></h1>
                            <h2>4</h2>
                            <span class="badge badge-pill badge-primary px-10 mb-10">ID Card</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-6 col-6">
                <div class="box">
                    <div class="box-body">
                        <div class="text-center">
                            <h1 class="fs-50 text-info"><i class="mdi mdi-calendar-multiple"></i></h1>
                            <h2>56</h2>
                            <span class="badge badge-pill badge-info px-10 mb-10">E Mail</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-12">
    <div class="box">
        <div class="box-header with-border">
            <h4 class="box-title">Folders</h4>
            <ul class="box-controls pull-right">
                <li><a class="box-btn-slide" href="#"></a></li>
            </ul>
        </div>
        <div class="box-body no-padding mailbox-nav">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item"><a class="nav-link active" href="javascript:void(0)"><i class="ion ion-ios-email-outline"></i> Inbox
                        <span class="label label-success pull-right">12</span></a></li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0)"><i class="ion ion-paper-airplane"></i> Sent</a></li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0)"><i class="ion ion-email-unread"></i> Drafts</a></li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0)"><i class="ion ion-star"></i>  Starred <span class="label label-warning pull-right">14</span></a>
                </li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0)"><i class="ion ion-trash-a"></i> Trash</a></li>
            </ul>
        </div>
        <!-- /.box-body -->
    </div>
    </div>
    <div class="box bg-secondary-light">
        <div class="box-body">
        <div class="row">
    <div class="col-xl-2">
        <div class="box box-widget widget-user-4">
            <div class="widget-user-header bg-info">
                <div class="overlay overlay-none">
                    <div class="widget-user-image">
                        <img class="rounded-circle bg-info-light" src="../images/avatar/avatar-3.png" alt="User Avatar">
                    </div>
                    <h3 class="widget-user-username">James Anderson</h3>
                    <h6 class="widget-user-desc">Owner &amp; CEO</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-12">
    <div class="box">
        <div class="box-header with-border"><h6 class="title">Birthdays</h6></div>
        <br><br>
        <div class="box-body">
        <center>
            <img src="https://guateapps.app/updated/public/uploads/icons/cake.svg" width="85px"><br><br>
            <h4>Birthdays</h4>
            <p>2 Users Have A Birthday This Month.</p>
            <a href="" class="btn btn-primary">View all birthdays</a>
        </center>
        <div class="header-spacer"></div>
        </div>
    </div>
    </div>
            <div class="col-xl-3 col-12">
                <div class="box">
                    <h4 class="box-header">Birthday Card</h4>
                    <div class="box-body">
                        <div class="inner-user-div3">
                            <div class="d-flex align-items-center mb-30">
                                <div class="me-15">
                                    <img src="https://rhythm-admin-template.multipurposethemes.com/images/avatar/avatar-1.png" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                </div>
                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                    <a href="#" class="text-dark hover-primary mb-1 fs-16">Dr. Jaylon Stanton</a>
                                    <span class="text-fade">Dentist</span>
                                </div>
                                <div class="dropdown">
                                    <a class="px-10 pt-5" href="#" data-bs-toggle="dropdown"><i class="ti-more-alt"></i></a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Inbox</span>
                                            <span class="badge badge-pill badge-info">5</span>
                                        </a>
                                        <a class="dropdown-item" href="#">Sent</a>
                                        <a class="dropdown-item" href="#">Spam</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Draft</span>
                                            <span class="badge badge-pill badge-default">1</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-30">
                                <div class="me-15">
                                    <img src="https://rhythm-admin-template.multipurposethemes.com/images/avatar/avatar-10.png" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                </div>
                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                    <a href="#" class="text-dark hover-danger mb-1 fs-16">Dr. Carla Schleifer</a>
                                    <span class="text-fade">Oculist</span>
                                </div>
                                <div class="dropdown">
                                    <a class="px-10 pt-5" href="#" data-bs-toggle="dropdown"><i class="ti-more-alt"></i></a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Inbox</span>
                                            <span class="badge badge-pill badge-info">5</span>
                                        </a>
                                        <a class="dropdown-item" href="#">Sent</a>
                                        <a class="dropdown-item" href="#">Spam</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Draft</span>
                                            <span class="badge badge-pill badge-default">1</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-30">
                                <div class="me-15">
                                    <img src="https://rhythm-admin-template.multipurposethemes.com/images/avatar/avatar-11.png" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                </div>
                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                    <a href="#" class="text-dark hover-success mb-1 fs-16">Dr. Hanna Geidt</a>
                                    <span class="text-fade">Surgeon</span>
                                </div>
                                <div class="dropdown">
                                    <a class="px-10 pt-5" href="#" data-bs-toggle="dropdown"><i class="ti-more-alt"></i></a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Inbox</span>
                                            <span class="badge badge-pill badge-info">5</span>
                                        </a>
                                        <a class="dropdown-item" href="#">Sent</a>
                                        <a class="dropdown-item" href="#">Spam</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Draft</span>
                                            <span class="badge badge-pill badge-default">1</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-30">
                                <div class="me-15">
                                    <img src="https://rhythm-admin-template.multipurposethemes.com/images/avatar/avatar-12.png" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                </div>
                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                    <a href="#" class="text-dark hover-info mb-1 fs-16">Dr. Roger George</a>
                                    <span class="text-fade">General Practitioners</span>
                                </div>
                                <div class="dropdown">
                                    <a class="px-10 pt-5" href="#" data-bs-toggle="dropdown"><i class="ti-more-alt"></i></a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Inbox</span>
                                            <span class="badge badge-pill badge-info">5</span>
                                        </a>
                                        <a class="dropdown-item" href="#">Sent</a>
                                        <a class="dropdown-item" href="#">Spam</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Draft</span>
                                            <span class="badge badge-pill badge-default">1</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="me-15">
                                    <img src="https://rhythm-admin-template.multipurposethemes.com/images/avatar/avatar-15.png" class="avatar avatar-lg rounded10 bg-primary-light" alt="" />
                                </div>
                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                    <a href="#" class="text-dark hover-warning mb-1 fs-16">Dr. Natalie doe</a>
                                    <span class="text-fade">Physician</span>
                                </div>
                                <div class="dropdown">
                                    <a class="px-10 pt-5" href="#" data-bs-toggle="dropdown"><i class="ti-more-alt"></i></a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Inbox</span>
                                            <span class="badge badge-pill badge-info">5</span>
                                        </a>
                                        <a class="dropdown-item" href="#">Sent</a>
                                        <a class="dropdown-item" href="#">Spam</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item flexbox" href="#">
                                            <span>Draft</span>
                                            <span class="badge badge-pill badge-default">1</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-9 col-12">
                <div class="box">
                    <div class="box-body">
                        <div class="news-slider owl-carousel owl-sl">
                            <div class="d-flex align-items-center mb-0 be-3 border-danger">
                                    <div class="d-flex flex-column flex-grow-1 fw-500">
                                        <div class="row mt-1">
                                            <div class="col-6">
                                                <p class="hover-primary text-success mb-1 fs-14">P1</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="hover-primary text-success mb-1 fs-14">Room No.</p>
                                            </div>
                                        </div>
                                        <div class="row mt-1">
                                            <div class="col-6">
                                                <span class="text-dark fs-16">English</span>
                                            </div>
                                            <div class="col-6">
                                                <span class="text-dark fs-16">Johen Deo</span>
                                            </div>
                                        </div>

                                        <div class="row mt-1">
                                            <div class="col-6">
                                                <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                                    11 A.M</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                                    12 P.M</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <div class="d-flex align-items-center mb-0 be-3 border-danger">
                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <p class="hover-primary text-success mb-1 fs-14">P1</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="hover-primary text-success mb-1 fs-14">Room No.</p>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <span class="text-dark fs-16">English</span>
                                        </div>
                                        <div class="col-6">
                                            <span class="text-dark fs-16">Johen Deo</span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                                11 A.M</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                                12 P.M</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-0 be-3 border-danger">
                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <p class="hover-primary text-success mb-1 fs-14">P1</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="hover-primary text-success mb-1 fs-14">Room No.</p>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <span class="text-dark fs-16">English</span>
                                        </div>
                                        <div class="col-6">
                                            <span class="text-dark fs-16">Johen Deo</span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                                11 A.M</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                                12 P.M</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-0 be-3 border-danger">
                                <div class="d-flex flex-column flex-grow-1 fw-500">
                                    <div class="row mt-1">
                                        <div class="col-6">
                                    <p class="hover-primary text-success mb-1 fs-14">P1</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="hover-primary text-success mb-1 fs-14">Room No.</p>
                                    </div>
                                </div>
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <span class="text-dark fs-16">English</span>
                                        </div>
                                        <div class="col-6">
                                            <span class="text-dark fs-16">Johen Deo</span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                                11 A.M</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                                12 P.M</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col col-sm-4">
                    <div class="ui-block" data-mh="friend-groups-item" style="height: 280px;">
                        <div class="friend-item friend-groups">
                            <div class="friend-item-content">
                                <div class="friend-avatar">

                                        <img src="https://guateapps.app/updated/public/uploads/icons/sms.svg" width="100px" height="50px" class="bg-white no-border padd15">

                                    <div class="author-content" style="margin-top: 4%">
                                        <a href="javascript:void(0);" class="h5 author-name">Send SMS</a>
                                        <div class="country">Available for all users</div>
                                    </div>
                                </div>
                                <div class="control-block-button">
                                    <a data-toggle="modal" data-target="#sendsms" href="javascript:void(0);" class="btn btn-control bg-success text-white"><i class="fa fa-mobile fa-2x" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-4">
                    <div class="ui-block" data-mh="friend-groups-item" style="height: 280px;">
                        <div class="friend-item friend-groups">
                            <div class="friend-item-content">
                                <div class="friend-avatar">

                                        <img src="https://guateapps.app/updated/public/uploads/icons/emails.svg" width="110px" class="bg-white no-border padd15">

                                    <div class="author-content" style="margin-top: 4%">
                                        <a href="javascript:void(0);" class="h5 author-name">Send emails</a>
                                        <div class="country">Available for all users</div>
                                    </div>
                                </div>
                                <div class="control-block-button">
                                    <a data-toggle="modal" data-target="#sendemails" href="javascript:void(0);" class="btn btn-control bg-success text-white"><i class="fa fa-commenting-o fa-x" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    @include('dashboard.widgets_items.weather1')
                </div>
                <div class="col-lg-2 col-12">
                    @include('dashboard.widgets_items.weather2')
                </div>
                <div class="col-lg-2 col-12">
                @include('dashboard.widgets_items.popup')
                </div>
        </div>
        </div>
    </div>

        <div class="col-xl-4 col-12">
            <div class="box">
                <div class="box-header with-border">
                    <h4 class="box-title">Data Color Chart</h4>
                </div>
                <div class="box-body">
                    <div id="data-color"></div>
                </div>
            </div>
        </div>
<script>

</script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/vendors.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/widget-blog.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/chat-popup.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/feather.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/apexcharts.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/jquery.peity.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/jquery.easypiechart.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/Chart.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/d3.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/d3_tooltip.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/jquery.smartmenus.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/menus.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/template.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/chart-widgets.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/chartjs-int.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/moment.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/fullcalendar.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/dashboard3.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/calendar.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/dashboard2.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/widget-flot-charts.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/dashboard32-chart.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/dashboard32.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/icheck.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/bootstrap3-wysihtml5.all.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/mailbox.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/form-compose.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/owl.carousel.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/WeatherIcon.js')}}"></script>
    <script src="{{URL::asset('new_UI/dashboard_elements/js/weather.js')}}"></script>
    <script src="{{URL::asset('new_UI/js/c3.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/js/d3.min.js')}}"></script>
    <script src="{{URL::asset('new_UI/js/c3-data.js')}}"></script>
    <script src="http://127.0.0.1:8089/assets/vendor_components/gridstack/gridstack.dd-jquery.js"></script>

    <script src="https://crypto-admin-templates.multipurposethemes.com/sass/bs5/assets/icons/feather-icons/feather.min.js"></script>

    <script src="https://rhythm-admin-template.multipurposethemes.com/assets/icons/feather-icons/feather.min.js"></script>

    <script src="https://rhythm-admin-template.multipurposethemes.com/assets/vendor_components/apexcharts-bundle/dist/apexcharts.js"></script>
    <script src="https://rhythm-admin-template.multipurposethemes.com/assets/vendor_components/OwlCarousel2/dist/owl.carousel.js"></script>
    </div>
    <div id="demoDW" class="table-responsive">
    <table id="demoDT" class="table card-table  table-bordered table-vcenter text-nowrap">
        <thead style="text-align: center">
        <tr>
            <th>Student Name</th>
            <th>Aug 1,2022</th>
            <th>Aug 2,2022</th>
            <th>Aug 3,2022</th>
            <th>Aug 4,2022</th>
            <th>Aug 5,2022</th>
            <th>Aug 6,2022</th>
            <th>Aug 7,2022</th>
            <th>Aug 8,2022</th>
            <th>Aug 9,2022</th>
            <th>Aug 10,2022</th>
            <th>Aug 11,2022</th>
            <th>Aug 12,2022</th>
            <th>Aug 13,2022</th>
            <th>Aug 14,2022</th>
        </tr>
        </thead>
        <tbody style="text-align: center">
        <tr>
            <td scope="row">John</td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
        </tr>
        <tr>
            <td scope="row">Mary</td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
        </tr>
        <tr>
            <td scope="row">Mary</td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
        </tr>
        <tr>
            <td scope="row">July</td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: red">A</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
            <td>
                <span class="badge badge-pill" style="background: #5af538">P</span>
            </td>
        </tr>
        </tbody>
    </table>
    </div>
    @endsection

@section('custom-script')

@endsection

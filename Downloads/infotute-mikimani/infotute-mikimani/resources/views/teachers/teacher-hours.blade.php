@extends('layouts_new.master')
@section('title')
    Teacher's Hours
@endsection
@section('custom-css')
    <style>

        #wrap {
            position: relative;
        }

        .branch {
            position: relative;
            margin-left: 250px;
        }
        .branch:before {
            content: "";
            width: 50px;
            border-top: 2px solid #eee9dc;
            position: absolute;
            left: -100px;
            top: 50%;
            margin-top: 1px;
        }

        .entry {
            position: relative;
            min-height: 60px;
        }
        .entry:before {
            content: "";
            height: 100%;
            border-left: 2px solid #eee9dc;
            position: absolute;
            left: -50px;
        }
        .entry:after {
            content: "";
            width: 50px;
            border-top: 2px solid #eee9dc;
            position: absolute;
            left: -50px;
            top: 50%;
            margin-top: 1px;
        }
        .entry:first-child:before {
            width: 10px;
            height: 50%;
            top: 50%;
            margin-top: 2px;
            border-radius: 10px 0 0 0;
        }
        .entry:first-child:after {
            height: 10px;
            border-radius: 10px 0 0 0;
        }
        .entry:last-child:before {
            width: 10px;
            height: 50%;
            border-radius: 0 0 0 10px;
        }
        .entry:last-child:after {
            height: 10px;
            border-top: none;
            border-bottom: 2px solid #eee9dc;
            border-radius: 0 0 0 10px;
            margin-top: -9px;
        }
        .entry.sole:before {
            display: none;
        }
        .entry.sole:after {
            width: 50px;
            height: 0;
            margin-top: 1px;
            border-radius: 0;
        }

        .tree {
            display: block;
            min-width: 150px;
            padding: 5px 10px;
            line-height: 20px;
            text-align: center;
            border: 2px solid #eee9dc;
            border-radius: 5px;
            position: absolute;
            left: 0;
            top: 50%;
            margin-top: -15px;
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
                            <a href="javascript:void(0);" class="h3 author-name">Teachers Applications</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Teachers</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Teacher-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Teacher Hours</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('teachers.side_profile_menu_new')
                </div>

                <div class="col-xl-9 mt-2">
                    @include('teachers.teacher-topbar')
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box text-dark">
                            <div class="box-body">
                                <div class="col-xl-12 col-12">
                                    <div class="box">
                                        <div class="box-body">
                                            @foreach($classes as $cls)
                                                <div id="wrap"><span class="tree">{{$cls->code}}</span>
                                                    <div class="branch lv1">
                                                        @foreach($cls->sections as $sec)
                                                            <div class="entry"><span class="tree">{{$sec->code}}</span>
                                                                <div class="branch lv2">
                                                                    @foreach($sec->subjects as $sub)
                                                                        <div class="entry"><span class="tree">{{$sub->code}}</span>
                                                                            <div class="branch lv3">
                                                                                <div class="entry sole"><span class="tree">10/20</span></div>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach

                                            {{--<div id="wrap"><span class="tree">Class 1</span>
                                                <div class="branch lv1">
                                                    <div class="entry"><span class="tree">Section A</span>
                                                        <div class="branch lv2">
                                                            <div class="entry"><span class="tree">English</span>
                                                                <div class="branch lv3">
                                                                    <div class="entry sole"><span class="tree">10/20</span></div>
                                                                </div>
                                                            </div>
                                                            <div class="entry"><span class="tree">Assamese</span>
                                                                <div class="branch lv3">
                                                                    <div class="entry sole"><span class="tree">10/20</span></div>
                                                                </div>
                                                            </div>
                                                            <div class="entry"><span class="tree">Maths</span>
                                                                <div class="branch lv3">
                                                                    <div class="entry sole"><span class="tree">10/20</span></div>
                                                                </div>
                                                            </div>
                                                            <div class="entry"><span class="tree">Science</span>
                                                                <div class="branch lv3">
                                                                    <div class="entry sole"><span class="tree">10/20</span></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="entry"><span class="tree">Section B</span>
                                                        <div class="branch lv2">
                                                            <div class="entry"><span class="tree">English</span>
                                                                <div class="branch lv3">
                                                                    <div class="entry sole"><span class="tree">10/20</span></div>
                                                                </div>
                                                            </div>
                                                            <div class="entry"><span class="tree">Maths</span>
                                                                <div class="branch lv3">
                                                                    <div class="entry sole"><span class="tree">10/20</span></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="entry"><span class="tree">Section C</span>
                                                        <div class="branch lv2">
                                                            <div class="entry"><span class="tree">English</span>
                                                            <div class="branch lv3">
                                                                <div class="entry sole"><span class="tree">10/20</span></div>
                                                            </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>--}}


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
@endsection

@section('custom-script')
    <script>
        $(function() {
            $('#home').removeClass("active show");
            $('#hour').addClass("active show");
        })
    </script>
@endsection


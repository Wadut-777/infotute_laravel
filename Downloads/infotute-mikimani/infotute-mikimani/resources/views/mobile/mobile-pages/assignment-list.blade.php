@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .top-right {
            position: absolute;
            top: 25px;
            right: 16px;
        }
        .desc{
            margin-top: 5%;
        }

        .icon-bar {
            position: fixed;
            top: 80%;
            /*-webkit-transform: translateY(-200%);*/
            /*-ms-transform: translateY(-200%);*/
            /*transform: translateY(100%);*/
            transform: translateX(700%);
        }

    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <h4>Assignment Lists</h4>
            <div class="card" style="border-radius: 2%; margin-top: 8%">
                <div class="card-body shadow align-items-center">
                        <div class="row">
                            <div class="col-10 col-sm-10 col-md-10">
                                <h6>(For Students) Assignment 1 </h6>
                            </div>
                            <div class="col-2 col-sm-2 col-md-2">
                                <a href="{{route('do-assignment')}}"> <span class="badge bg-primary top-right" style="background-color: #9CCC65;color: #ffffff">View</span></a>
                            </div>
                        </div>

                        <p class="desc">Last Date: 28-02-2021  </p>
                </div>
            </div>


            <div class="card" style="border-radius: 2%; margin-top: 3%">
                <div class="card-body shadow align-items-center">
                    <div class="row">
                        <div class="col-10 col-sm-10 col-md-10">
                            <h6 style="text-align: left">
                                <a href="{{route('view-assignment')}}">(For Teachers) Assignment 1</a>
                            </h6>
                        </div>

                        <div class="col-2 col-sm-2 col-md-2">
                            <!-- Success switch -->
                            <div class="form-check form-switch">
                                <input class="form-check-input form-check-success" type="checkbox" id="successSwitch" checked>
                            </div>
                        </div>
                    </div>
                    <p class="desc">Last Date: 09-02-2021</p>
                    <!-- Small Button -->
                    <div style="margin-top: 10%">
                        <a class="btn btn-sm btn-outline-warning" href="{{route('link-assignment')}}">Link Assessment</a>
                        <a class="btn btn-sm btn-outline-success" href="{{route('assignment-submission-list')}}">Results</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{route('tea-edit-assignment')}}">Edit</a>
                        <a class="btn btn-sm btn-outline-danger" href="#">Delete</a>
                    </div>
                </div>
            </div>


            <div class="card" style="border-radius: 2%; margin-top: 3%">
                    <div class="card-body shadow align-items-center">
                        <div class="row">
                            <div class="col-10 col-sm-10 col-md-10">
                                <h6 style="text-align: left"> (For Student) Asgnmnt Completed </h6>
                            </div>

                            <div class="col-2 col-sm-2 col-md-2">
                               <a href="{{route('completed-assignment')}}"><span class="badge bg-secondary top-right">View</span></a>
                            </div>
                        </div>
                        <p class="desc">Completed on 09-02-2021</p>
                    </div>
            </div>






            <!-- Circle Button -->
            <div class="icon-bar">
                <a class="btn btn-circle btn-primary" href="{{route('add-assignment')}}" >
                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
@endsection



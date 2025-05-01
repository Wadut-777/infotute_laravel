@extends('mobile.mobile-layouts.login_master')
@section('mobile-login-main-body')

    <style>
        button {
            margin: 0;
            font-family: inherit;
            font-size: inherit;
            line-height: inherit;
            background: inherit;
            border: none;
            float: right;
        }
        .terms
        {
            text-align: center;
            padding-top: 15px;
        }
    </style>
    <div class="login-wrapper d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
                    <div class="text-center px-4">
                        <img class="login-intro-img" src="{{asset("/storage/Settings/OrganizationProfile/".$objSchool->inst_logo)}}" alt=""></div>
                    <!-- Register Form-->

                    {{--                    <div class="row" style="padding-left: 300px;padding-top: 10px">--}}
                    @if ($errors->any())
                        <div class="alert d-flex align-items-center alert-danger alert-dismissible fade show" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert d-flex align-items-center alert-success alert-dismissible fade show" role="alert">
                            {{session('success')}}
                            <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert d-flex align-items-center alert-danger alert-dismissible fade show" role="alert">
                            {{session('error')}}
                            <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="register-form mt-4 px-4">
                        <div class="row">
                            <form action="{{route('post-mobile-login')}}" method="post">
                                @csrf
                                <div class="form-group text-start mb-3">
                                    <input class="form-control" type="text" name="username" placeholder="Username" required>
                                </div>
                                <div class="form-group text-start mb-3">
                                    <input class="form-control" type="password" name="password" placeholder="Enter Password" required>
                                </div>
                                <button class="btn btn-primary w-100" type="submit">Log In</button>
                            </form>

                            <a href="{{route('get-school-terms')}}" class="terms">
                                School Terms <span style="font-weight: bold">Version: {{config('app.app_version')}}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

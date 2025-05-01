@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')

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
    </style>
    <div class="login-wrapper d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
                    <div class="text-center px-4">
                        {{--<img class="login-intro-img" src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" alt=""></div>--}}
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
                        <div class="container h-100 d-flex justify-content-center">
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                {{session('error')}}
                            </div>
                        </div>
                    @endif

                    <div class="register-form mt-4 px-4">
                        <form action="{{route('post-change-password')}}" method="post">
                            @csrf
                            <div class="form-group text-start mb-3">
                                <input class="form-control" type="text" name="current_password" placeholder="Enter Old Password">
                            </div>
                            <div class="form-group text-start mb-3">
                                <input class="form-control input-psswd" name="new_password" id="registerPassword" type="password" placeholder="New Password">
                            </div>
                            <div class="form-group text-start mb-3">
                                <input class="form-control" type="password" name="new_confirm_password" placeholder="Re-write Password">
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Update Password</button>
                        </form>
                    </div>
                    <!-- Login Meta-->
                    {{--            <div class="login-meta-data text-center"><a class="stretched-link forgot-password d-block mt-3 mb-1" href="page-forget-password.html">Forgot Password?</a>--}}
                    {{--              <p class="mb-0">Didn't have an account?<a class="ms-1 stretched-link" href="page-register.html">Register Now</a></p>--}}
                    {{--            </div>--}}
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts_new.master')
@section('title')
    Pre-Admission Instructions
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <style>
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }

        .panel-login {
            border-color: #ccc;
            -webkit-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
            -moz-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
            box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
        }
        .panel-login>.panel-heading {
            color: #00415d;
            background-color: #fff;
            border-color: #fff;
            text-align:center;
        }
        .panel-login>.panel-heading a{
            text-decoration: none;
            color: #666;
            font-weight: bold;
            font-size: 15px;
            -webkit-transition: all 0.1s linear;
            -moz-transition: all 0.1s linear;
            transition: all 0.1s linear;
        }
        .panel-login>.panel-heading a.active{
            color: #029f5b;
            font-size: 18px;
        }
        .panel-login>.panel-heading hr{
            margin-top: 10px;
            margin-bottom: 0px;
            clear: both;
            border: 0;
            height: 1px;
            background-image: -webkit-linear-gradient(left,rgba(0, 0, 0, 0),rgba(0, 0, 0, 0.15),rgba(0, 0, 0, 0));
            background-image: -moz-linear-gradient(left,rgba(0,0,0,0),rgba(0,0,0,0.15),rgba(0,0,0,0));
            background-image: -ms-linear-gradient(left,rgba(0,0,0,0),rgba(0,0,0,0.15),rgba(0,0,0,0));
            background-image: -o-linear-gradient(left,rgba(0,0,0,0),rgba(0,0,0,0.15),rgba(0,0,0,0));
        }
        .panel-login input[type="text"],.panel-login input[type="email"],.panel-login input[type="password"] {
            height: 45px;
            border: 1px solid #ddd;
            font-size: 16px;
            -webkit-transition: all 0.1s linear;
            -moz-transition: all 0.1s linear;
            transition: all 0.1s linear;
        }
        .panel-login input:hover,
        .panel-login input:focus {
            outline:none;
            -webkit-box-shadow: none;
            -moz-box-shadow: none;
            box-shadow: none;
            border-color: #ccc;
        }
        .btn-login {
            background-color: #59B2E0;
            outline: none;
            color: #fff;
            font-size: 14px;
            height: auto;
            font-weight: normal;
            padding: 14px 0;
            text-transform: uppercase;
            border-color: #59B2E6;
        }
        .btn-login:hover,
        .btn-login:focus {
            color: #fff;
            background-color: #53A3CD;
            border-color: #53A3CD;
        }
        .forgot-password {
            text-decoration: underline;
            color: #888;
        }
        .forgot-password:hover,
        .forgot-password:focus {
            text-decoration: underline;
            color: #666;
        }

        .btn-register {
            background-color: #1CB94E;
            outline: none;
            color: #fff;
            font-size: 14px;
            height: auto;
            font-weight: normal;
            padding: 14px 0;
            text-transform: uppercase;
            border-color: #1CB94A;
        }
        .btn-register:hover,
        .btn-register:focus {
            color: #fff;
            background-color: #1CA347;
            border-color: #1CA347;
        }

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">INSTRUCTIONS FOR FILLING ONLINE APPLICATION</h4>
            </div>
            <div class="card">
                <div class="card-header"><b>{{$form_details->form_name}}</b></div>
                <div class="card-body">
                    {!! $form_details->terms !!}

                    @if($form_details->status=="live")
                        <div >
                            <p style="text-align:justify;font-size:13px;">
                                <input type="checkbox" id="checkboxForInstructions" name="checkboxForInstructions"/>
                                <label for="checkboxForInstructions"><strong><i>I Agree to the terms and conditions.</i></strong></label>
                            </p>
                            @if(\Carbon\Carbon::now()->between(Carbon\Carbon::parse($form_details->start_date),Carbon\Carbon::parse($form_details->lastt_date)))
                                <p style="text-align:center;"><a onclick="fnCheckIAgree();" style="font-size:16px;font-weight:bold;color:#ffffff;background-color:#357CD4;padding:7px 90px;text-decoration:none;border-radius:5px;">START</a></p>
                            @else
                                <p style="text-align:center;"><span style="font-size:16px;font-weight:bold;color:#ffffff;background-color:#357CD4;padding:7px 90px;text-decoration:none;border-radius:5px;">NOT ACTIVATED</span></p>
                            @endif
                        </div>
                    @else
                        <div align="center">
                            <span style="color: red;font-weight: bolder;font-size: larger">Online application is not live</span>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!--    otp modal-->
    <div class="modal fade" id="otpModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 1%;">

                <div class="row" style="margin-top: 2%">
                    <div class="col-md-12 col-md-offset-3">
                        <div class="panel panel-login">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-6">
                                        <a href="#" class="active" id="login-form-link">Login</a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" id="register-form-link">Register</a>
                                    </div>
                                </div>
                                <hr>
                            </div>
                            <div class="panel-body" style="margin-top: 2%">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <form id="login-form" action="{{route('pre-admission-login')}}" method="post" role="form" style="display: block;">
                                            @csrf
                                            <div class="form-group">
                                                <label class="text-success form-label" for="mobile">Mobile</label>
                                                <input type="text" name="mobile" id="mobileLogin" tabindex="1" class="form-control onlyNumeric" data-limit="10" placeholder="Mobile" value="" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="text-success form-label" for="mobile">Date of Birth</label>
                                                <input type="date" name="dob" id="dob" tabindex="1" class="form-control" placeholder="Date of Birth" value="" required>
                                            </div>
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-sm-12 col-sm-offset-3">
                                                        <input type="submit" name="login-submit" id="login-submit" tabindex="4" class="form-control btn btn-login btn-primary" value="Log In">
                                                        <input type="hidden" name="form_id" value="{{$form_id}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <form id="register-form" action="{{route('pre-admission-registration')}}" method="post" role="form" style="display: none;">
                                            @csrf
                                            <div class="form-group">
                                                <label class="text-success form-label" for="mobile">First Name</label>
                                                <input type="text" name="f_name" id="f_name" tabindex="1" class="form-control" placeholder="First Name" value="" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="text-success form-label" for="mobile">Last Name</label>
                                                <input type="text" name="l_name" id="l_name" tabindex="1" class="form-control" placeholder="Last Name" value="" required>
                                            </div>

                                            <div class="form-group">
                                                <label class="text-success form-label" for="mobile">Mobile No</label>
                                                <span class="phone1">
                                                    <input type="text" id="No1" class="form-control onlyNumeric" data-limit="10" name="mobile" value="" required placeholder="Mobile No">

                                                    <div class="row" style="padding-top: 5px;">
                                                        <div class="col-3">
                                                            <a class="btn btn-primary otpCss" onclick="otpButton(1);" style="font-size: 8px;padding: 1px 6px;color: white">Send OTP</a>
                                                        </div>
                                                        <div class="col-6">
                                                            <input class="form-control onlyNumeric" data-limit="4" id="otp1" name="otp" placeholder="enter OTP" style="height: 24px;width: 100%;font-size: 11px">
                                                            <span class="otpinputResult1"></span>
                                                        </div>
                                                        <div class="col-3">
                                                            <a class="btn btn-primary otpCss" onclick="verifyOtpButton(1);" style="font-size: 8px;padding: 1px 6px;color: white">Verify</a>
                                                        </div>
                                                    </div>
                                                </span>
                                                <span class="otpinput1" style="font-weight: bold;color: #00ff00"></span>
                                            </div>

                                            <div class="form-group">
                                                <label class="text-success form-label" for="mobile">Date of Birth</label>
                                                <input type="date" name="dob" id="dob" tabindex="1" class="form-control" placeholder="Date of Birth" value="" required>
                                            </div>

                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-sm-12 col-sm-offset-3">
                                                        <input type="submit" name="register-submit" id="register-submit" tabindex="4" class="form-control btn btn-register btn-primary" value="Register Now">
                                                        <input type="hidden" name="form_id" value="{{$form_id}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{--<form action="{{route('submit-otp')}}" method="post">
                    @csrf
                    <div class="modal-header bg-primary-light">
                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel">Mobile No. Validation</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label" for="mobile">Mobile</label>
                            <span class="phone1">
                            <input type="text" id="No1" class="form-control onlyNumeric" data-limit="10" name="mobile" value="" required>

                        --}}{{--                    @if($my_field_id_check)--}}{{--
                        <div class="row" style="padding-top: 5px;">
                            <div class="col-3">
                                <a class="btn btn-primary otpCss" onclick="otpButton(1);" style="font-size: 8px;padding: 1px 6px;color: white">Send OTP</a>
                            </div>
                            <div class="col-6">
                                <input class="form-control onlyNumeric" data-limit="4" id="otp1" name="otp[1]" placeholder="enter OTP" style="height: 24px;width: 100%;font-size: 11px">
                                <span class="otpinputResult1"></span>
                            </div>
                            <div class="col-3">
                                <a class="btn btn-primary otpCss" onclick="verifyOtpButton(1);" style="font-size: 8px;padding: 1px 6px;color: white">Verify</a>
                            </div>
                        </div>
                        --}}{{--                    @endif--}}{{--
                        </span>
                            <span class="otpinput1" style="font-weight: bold;color: #00ff00"></span>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button hidden type="submit" class="btn btn-primary btnSubmit">Submit</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <input type="hidden" name="fid" value="{{Hashids::encode($form_details->id)}}">
                    </div>
                    </div>
                </form>--}}
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
    <script type="text/javascript">
        function fnCheckIAgree(){
            if (document.getElementById("checkboxForInstructions").checked == false) {
                alert("Please accept the Terms and Conditions.");
                return false;
            }
            else
            {
                $('#otpModal').modal('toggle')
            }
        }

        $(function() {

            $('#login-form-link').click(function(e) {
                $("#login-form").delay(100).fadeIn(100);
                $("#register-form").fadeOut(100);
                $('#register-form-link').removeClass('active');
                $(this).addClass('active');
                e.preventDefault();
            });
            $('#register-form-link').click(function(e) {
                $("#register-form").delay(100).fadeIn(100);
                $("#login-form").fadeOut(100);
                $('#login-form-link').removeClass('active');
                $(this).addClass('active');
                e.preventDefault();
            });

        });

    </script>
@endsection

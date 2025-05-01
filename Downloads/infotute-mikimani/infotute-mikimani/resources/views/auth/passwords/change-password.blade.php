<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        Change Password
    </title>

    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/bootstrap4.css')}}">
    <!-- Font Awesome -->
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/fontawesome.min.css')}}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/multiple-select/1.2.2/multiple-select.min.css">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/jqueryUI.css')}}">

    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/gh/dmuy/MDTimePicker/mdtimepicker.css">

    <link rel="stylesheet" href="https://jqueryvalidation.org/files/demo/site-demos.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />

    <style>
        body,html{
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
        }
        .user-authentication {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100vh;
            background: linear-gradient(-135deg,#c850c0,#4158d0);
            /*background: url("static1/images/background2.jpg") no-repeat center;*/
            background-size: cover;
        }
        .user-authentication .card {
            position: relative;
            width: 80%;
            border-radius: 10px;
            /*margin-left: 100px;*/

        }
        .logoimg
        {
            width: inherit;
        }
        .card
        {
            margin-left: 130px;
        }

        .login100-form-title {
            /*font-family: Poppins-Bold;*/
            font-size: 24px;
            color: #333;
            line-height: 1.2;
            text-align: center;
            width: 100%;
            display: block;
            padding-bottom: 40px;
            font-weight: 600;
        }
        /*.login100-form {*/
        /*    width: 290px;*/
        /*}*/
        .validate-input {
            position: relative;
        }

        .wrap-input100 {
            position: relative;
            width: 100%;
            z-index: 1;
            margin-bottom: 10px;
        }

        .input100 {
            font-family: Poppins-Medium;
            font-size: 15px;
            line-height: 1.5;
            color: #666;
            display: block;
            width: 100%;
            background: #e6e6e6;
            height: 50px;
            border-radius: 25px;
            padding: 0 30px 0 68px;
        }

        .input100 {
            font-family: Poppins-Medium;
            font-size: 15px;
            line-height: 1.5;
            color: #666;
            display: block;
            width: 100%;
            background: #e6e6e6;
            height: 50px;
            border-radius: 25px;
            padding: 0 30px 0 68px;
        }
        input {
            outline: none;
            border: none;
        }
        button, input {
            overflow: visible;
        }

        .input100 {
            font-family: Poppins-Medium;
            font-size: 15px;
            line-height: 1.5;
            color: #666;
            display: block;
            width: 100%;
            background: #e6e6e6;
            height: 50px;
            border-radius: 25px;
            padding: 0 30px 0 68px;
        }
        input {
            outline: none;
            border: none;
        }
        button, input {
            overflow: visible;
        }
        button, input, optgroup, select, textarea {
            margin: 0;
            font-family: inherit;
            font-size: inherit;
            line-height: inherit;
        }

        [role=button], a, area, button, input, label, select, summary, textarea {
            -ms-touch-action: manipulation;
            touch-action: manipulation;
        }
        .focus-input100 {
            display: block;
            position: absolute;
            border-radius: 25px;
            bottom: 0;
            left: 0;
            z-index: -1;
            width: 100%;
            height: 100%;
            box-shadow: 0 0;
            color: rgba(87,184,70,.8);
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .symbol-input100 {
            font-size: 15px;
            display: -webkit-box;
            display: -webkit-flex;
            display: -moz-box;
            display: -ms-flexbox;
            display: flex;
            align-items: center;
            position: absolute;
            border-radius: 25px;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding-left: 35px;
            pointer-events: none;
            color: #666;
            -webkit-transition: all .4s;
            -o-transition: all .4s;
            -moz-transition: all .4s;
            transition: all .4s;
        }
        .container-login100-form-btn {
            width: 100%;
            display: -webkit-box;
            display: -webkit-flex;
            display: -moz-box;
            display: -ms-flexbox;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding-top: 20px;
        }
        .login100-form-btn {
            font-family: Montserrat-Bold;
            font-size: 15px;
            line-height: 1.5;
            color: #fff;
            text-transform: uppercase;
            width: 100%;
            height: 50px;
            border-radius: 25px;
            background: #57b846;
            display: -webkit-box;
            display: -webkit-flex;
            display: -moz-box;
            display: -ms-flexbox;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 25px;
            -webkit-transition: all .4s;
            -o-transition: all .4s;
            -moz-transition: all .4s;
            transition: all .4s;
        }
        button {
            outline: none!important;
            border: none;
            background: 0 0;
        }
        .p-t-12 {
            padding-top: 12px;
        }

        .text-center {
            text-align: center!important;
        }
        .txt1 {
            font-family: Poppins-Regular;
            font-size: 13px;
            line-height: 1.5;
            color: #999;
        }
        .txt2 {
            font-family: Poppins-Regular;
            font-size: 13px;
            line-height: 1.5;
            color: #666;
        }

        .alert {
            position: relative;
            padding: 11px 50px 1px 34px;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: .25rem;
        }

    </style>
</head>
<body>

<div class="user-authentication">
    <div class="col-10">
        <div class="row">
            <div class="card" style="z-index: 100;position:relative;">
                <div style="z-index: -1;position: absolute;padding-left: 300px;padding-top: 10px">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible ">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        {{--<div class="container h-100 d-flex justify-content-center">--}}
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            {{session('success')}}
                        </div>
                            <a href="{{route("dashboard")}}">Click to redirect to dashboard</a>
                        {{--</div>--}}
                    @endif

                    @if(session('error'))
                        {{--<div class="container h-100 d-flex justify-content-center">--}}
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            {{session('error')}}
                        </div>
                        {{--</div>--}}
                    @endif
                </div>

                <div class="row"  style="margin: 80px">
                    <div class="col-6" style="padding: 50px">
                        <img class="logoimg" src="./storage/Settings/OrganizationProfile/{{$objSchool->inst_logo}}">
                    </div>
                    <div class="col-6" style="padding-left:80px">
                        <form method="post" action="{{ route('change-password-post') }}" class="login100-form">
                            @csrf
                            <span class="login100-form-title">Change Password</span>
                            <div class="wrap-input100 validate-input" data-validate="Current Password is required">
                                <input class="input100" id="password" type="password" name="current_password" required autocomplete="current-password" placeholder="Current Password">
                                <span class="focus-input100"></span>
                                <span class="symbol-input100">
                                    <i class="fa fa-lock" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="wrap-input100 validate-input" data-validate="New Password is required">
                                <input class="input100" id="password" type="password" name="new_password" required autocomplete="new-password" placeholder="New Password">
                                <span class="focus-input100"></span>
                                <span class="symbol-input100">
                                    <i class="fa fa-lock" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="wrap-input100 validate-input" data-validate="New Confirm Password is required">
                                <input class="input100" id="password" type="password" name="new_confirm_password" required autocomplete="new-confirm-password" placeholder="Confirm New Password">
                                <span class="focus-input100"></span>
                                <span class="symbol-input100">
                                    <i class="fa fa-lock" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="container-login100-form-btn">
                                <button class="login100-form-btn" type="submit">
                                    Change Password
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="user_options-container">

</div>


<script  src="{{ URL::asset('/static/js/jquery.js')}}"></script>
<script  src="{{ URL::asset('/static/js/jquery-ui.js')}}"></script>

<script  src="{{ URL::asset('/static/js/popper.js')}}"></script>
<script  src="{{ URL::asset('/static/js/bootstrap4.js')}}"></script>

<script  src="{{ URL::asset('/static/js/comboTreePlugin.js')}}"></script>
<script  src="{{ URL::asset('/static/js/icontains.js')}}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/multiple-select/1.2.2/multiple-select.min.js"></script>

<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>


</body>
</html>

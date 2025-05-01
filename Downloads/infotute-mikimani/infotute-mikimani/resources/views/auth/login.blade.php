<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        Login
    </title>
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    {{--<link rel="icon" href="http://127.0.0.1:8000/assets/images/brand/favicon.ico" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="http://127.0.0.1:8000/assets/images/brand/favicon.ico" />
    <link rel="icon" type="image/png" sizes="96x96" href="http://127.0.0.1:8000/assets/images/brand/android-icon-72x72.png">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="http://127.0.0.1:8000/static1/images/favicon.png">--}}
    <script src="{{ URL::asset('assets/login/js/a81368914c.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('assets/login/js/jquery.min.js') }}"></script>
    <link rel="stylesheet" href="{{ URL::asset('assets/login/css/css.css') }}">
   {{-- <link href="{{URL::asset('new_UI/bootstrap-5/css/bootstrap.min.css')}}" rel="stylesheet"/>--}}
    <style>
        /* devanagari */
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            font-display: swap;
            src: url("{{ URL::asset('assets/login/font/pxiByp8kv8JHgFVrLEj6Z11lFc-K.woff2') }}") format('woff2');
            unicode-range: U+0900-097F, U+1CD0-1CF6, U+1CF8-1CF9, U+200C-200D, U+20A8, U+20B9, U+25CC, U+A830-A839, U+A8E0-A8FB;
        }

        /* latin-ext */
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            font-display: swap;
            src: url("{{ URL::asset('assets/login/font/pxiByp8kv8JHgFVrLEj6Z1JlFc-K.woff2') }}") format('woff2');
            unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
        }

        /* latin */
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            font-display: swap;
            src: url("{{ URL::asset('assets/login/font/pxiByp8kv8JHgFVrLEj6Z1xlFQ.woff2') }}") format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }

        .owl .arms .arm {
            width: 40px;
            height: 65px;
            background-image: url("{{ URL::asset('assets/login/images/owl-login-arm.png') }}");
            position: absolute;
            left: 20px;
            top: 40px;
            transition: 0.3s ease-out;
        }

        .owl {
            margin: auto;
            width: 204px;
            height: 100px;
            background-image: url("{{ URL::asset('assets/login/images/owl-login.png') }}");
            position: relative;
        }

.center {
  margin: auto;
  width: 60%;
  border: 3px solid #73AD21;
  padding: 10px;
}

ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
 margin-left: 70%;
{{--  overflow: hidden;--}}
{{--  border: 1px solid #e7e7e7;--}}
{{--  background-color: #f3f3f3;--}}
}

li {
  float: left;
}

li a {
  display: block;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  border: 1px solid #e7e7e7;
  background-color: #0080ff;
}

li a:hover:not(.active) {
  background-color: #ddd;
}

</style>

</head>

<body>
    <div class="bg">
        <EMBED src="{{ URL::asset('assets/login/images/backbg.gif') }}" loading="lazy">
    </div>


            <ul>
                @foreach($TermsCondition as $terms)
                    @if($terms->key <> null && $terms->subject <> null)
                <li><a style="text-align: center" href="{{ route('get-school-terms-app',[$terms->id]) }}"><span>{{$terms->key}}</span></a></li>
                    @endif
                @endforeach
            </ul>


{{--    <img class="wave" src="http://www.dpsjorhat.in/images/slider/1.jpg" loading="lazy">--}}
    <img class="wave" src="{{ asset('/storage/Settings/OrganizationProfile/' . $objSchool->inst_loginscreen) }}" loading="lazy">
{{--    <img class="wave" src="{{ URL::asset('assets/login/images/wave.png') }}" loading="lazy">--}}

    <div class="container">
        <div class="img">
            <img src="{{ asset('/storage/Settings/OrganizationProfile/' . $objSchool->inst_logo) }}" loading="lazy">
        </div>
        <div class="login-content">
            <form method="post" action="{{ route('login') }}">
                @csrf
                <div class="owl">
                    <div class="hand"></div>
                    <div class="hand hand-r"></div>
                    <div class="arms">
                        <div class="arm"></div>
                        <div class="arm arm-r"></div>
                    </div>
                </div>
                <h2 class="title">Welcome</h2>
                <div>

                    @if ($errors->any())
                        <div class="alert">
                            <span class="closebtn"
                                onclick="this.parentElement.style.display='none';">&times;</span>
                            @foreach ($errors->all() as $error)
                                <div class="alert-text">{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert-success">
                            <span class="closebtn"
                                onclick="this.parentElement.style.display='none';">&times;</span>
                            <div class="alert-text">{{ session('success') }}</div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert">
                            <span class="closebtn"
                                onclick="this.parentElement.style.display='none';">&times;</span>
                            <div class="alert-text">{{ session('error') }}</div>
                        </div>
                    @endif
                    @if (isset($my_error))
                        <div class="alert">
                        <span class="closebtn"
                              onclick="this.parentElement.style.display='none';">&times;</span>
                            <div class="alert-text">{{ $my_error }}</div>
                        </div>
                    @endif
                </div>

                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="div">
                        <h5>Username</h5>
                        <input type="text" class="input" name="username" id="username" required
                            autocomplete="off">
                    </div>
                </div>
                <div class="input-div pass">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <h5>Password</h5>
                        <input type="password" class="input" name="password" id="password" required
                            autocomplete="off">
                    </div>
                </div>

                <input type="submit" class="btn" value="Login">
                {{--@php
                    dd(session('error'))
                @endphp--}}
                <div>
                    {{--<a style="text-align:center; color: #808080" href="{{ route('get-school-terms-app') }}">
                        School Terms
                    </a>--}}



                        <div style=" color: #808080; /*border: 2px solid  #cdc8c8;*/" >
                            @foreach($TermsCondition as $terms)
                                @if($terms->key == null && $terms->subject == null)
                            <a style="text-align: center" href="{{ route('get-school-terms-app',[$terms->id]) }}"><span>Terms and Conditions</span></a>
                                @endif
                            @endforeach
                        </div>



                    <span>{{\App\Services\MyHelper::systemVersion()}}</span>
                    {{--<span style="font-weight: bold">Version: {{config('app.app_version')}}</span>--}}
                </div>
            </form>


        </div>

    </div>

    <script>
        $('input[type="password"]').on('focus', () => {
            $('*').addClass('password');
        }).on('focusout', () => {
            $('*').removeClass('password');
        });;
    </script>

    <script type="text/javascript" src="{{ URL::asset('assets/login/js/custom.js') }}"></script>
</body>

</html>

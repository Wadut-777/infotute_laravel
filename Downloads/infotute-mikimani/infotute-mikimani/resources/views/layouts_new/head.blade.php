<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
{{--    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">--}}
    {{--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">--}}
    <link href="{{URL::asset('new_UI/bootstrap-5/css/bootstrap.min.css')}}" rel="stylesheet"/>

    <link href="{{URL::asset('new_UI/main-horizontal/css/vendors_css.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('new_UI/assets/dashboard.css')}}" rel="stylesheet" />
    <!-- icons -->

    <link href="{{URL::asset('new_UI/assets/icons/glyphicons/glyphicon.css')}}" rel="stylesheet"/>
    {{--<link href="{{URL::asset('new_UI/assets/icons/font-awesome/css/font-awesome.css')}}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{URL::asset('assets/fonts/fonts/font-awesome.min.css')}}">--}}
    <link href="{{URL::asset('assets/plugins/iconfonts/plugin.css')}}" rel="stylesheet" />
    <link href="{{URL::asset('assets/plugins/iconfonts/icons.css')}}" rel="stylesheet" />

    <link href="{{URL::asset('new_UI/main-horizontal/css/horizontal-menu.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('new_UI/main-horizontal/css/style.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('new_UI/main-horizontal/css/skin_color.css')}}" rel="stylesheet"/>

    <link href="{{URL::asset('new_UI/custom.css')}}" rel="stylesheet"/>
    <link href="{{URL::asset('new_UI/css/datepicker.css')}}" rel="stylesheet"/>


    <link href="{{URL::asset('new_UI/student_card.css')}}" rel="stylesheet"/>

    <!-- Material Icons -->
	<link href="{{URL::asset('new_UI/assets/icons/material-design-iconic-font/css/materialdesignicons.css')}}">
    <link href="{{URL::asset('new_UI/css/jquery-ui.css')}}" rel='stylesheet'>
{{--    <link href='https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/ui-lightness/jquery-ui.css' rel='stylesheet'>--}}
{{--	<link href="{{URL::asset('new_UI/infotute_icons.css')}}">--}}
    <title>
        @yield("title")
    </title>

    <style>
        .lds-dual-ring {
            display: inline-block;
            width: 80px;
            height: 80px;

        }
        .lds-dual-ring:after {
            content: " ";
            display: block;
            width: 64px;
            height: 64px;
            margin: 8px;
            border-radius: 50%;
            border: 6px solid #fff;
            border-color: #fff transparent #fff transparent;
            animation: lds-dual-ring 1.2s linear infinite;
        }
        @keyframes lds-dual-ring {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        .select2-close-mask{
            z-index: 2099;
        }
        .select2-dropdown{
            z-index: 3051;
        }
        /*.select2{
            width: 100% !important;
        }*/
        .switch-indicator{
            background-color: #fa500d;
        }
        .tooltip-toggle {
            cursor: pointer;
            position: relative;
        }

        .tooltip-toggle::before {
            position: absolute;
            top: -35px;
            right: -30px;
            background-color: green;
            border-radius: 5px;
            color: #fff;
            content: attr(data-tooltip);
            padding: 5px;
            text-transform: none;
            -webkit-transition: all 0.5s ease;
            transition: all 0.5s ease;
            width: 110px;
        }


        .tooltip-toggle::after {
            position: absolute;
            top: -5px;
            left: 9px;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid green;
            content: " ";
            font-size: 0;
            line-height: 0;
            margin-left: -5px;
            width: 0;
        }
        .tooltip-toggle::before,
        .tooltip-toggle::after {
            color: #efefef;
            font-family: monospace;
            font-size: 14px;
            opacity: 0;
            pointer-events: none;
            text-align: center;
        }

        .tooltip-toggle:hover::before,
        .tooltip-toggle:hover::after {
            opacity: 1;
            -webkit-transition: all 0.75s ease;
            transition: all 0.75s ease;
        }
        .custom-tabs-student {
            border-radius: 6px;
        }
        .modal-content{
            border-radius: 2%;
        }
    </style>

</head>

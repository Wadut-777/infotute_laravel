<head>
    @yield("title")
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="csrf-token" content="{{ csrf_token() }}">

<meta name="description" content="">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Favicon -->
<link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('/static1/images/favicon.png')}}">
<!-- Normalize CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/normalize.css')}}">
<!-- Main CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/main.css')}}">
<!-- Bootstrap CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/bootstrap-441.min.css')}}">
{{--<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/bootstrap.min.css')}}">--}}

{{--<link rel="stylesheet" href="https://unpkg.com/bootstrap-material-design@4.1.1/dist/css/bootstrap-material-design.min.css" integrity="sha384-wXznGJNEXNG1NFsbm0ugrLFMQPWswR3lds2VeinahP8N0zJw9VWSopbjv2x7WCvX" crossorigin="anonymous">--}}
<!-- Data Table CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/jquery.dataTables.min.css')}}">
<!-- Fontawesome CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/fontawesome.min.css')}}">
<!-- Flaticon CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/fonts/flaticon.css')}}">
<!-- Full Calender CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/fullcalendar.min.css')}}">
<!-- Animate CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/animate.min.css')}}">
<!-- select2 -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/select2.min.css')}}">

<!-- jqueryUI-->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/jqueryUI.css')}}">

<!-- Custom CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/style.css')}}">
<!-- Modernize js -->
<script src="{{ URL::asset('/static1/js/modernizr-3.6.0.min.js')}}"></script>

<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/ddmenu.css')}}">
<!-- Bootstrap toogle-->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/bootstrap-toggle.css')}}">
<!-- sweetalert-->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/sweetalert.css')}}">

<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/VueDraggableResizable.css')}}">

<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/vue-multiselect.min.css')}}">

{{--datatable buttons--}}
{{--<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">--}}

<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/bootstrap-tagsinput.css')}}">
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/my_custom_css.css')}}">


</head>
@yield("custom-style")

<style>
    #preloader {
        background: #ffffff url({{URL::asset('/static1/images/preloader.gif')}}) no-repeat scroll center center;
        height: 100%;
        left: 0;
        overflow: visible;
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 9999999;
    }
</style>


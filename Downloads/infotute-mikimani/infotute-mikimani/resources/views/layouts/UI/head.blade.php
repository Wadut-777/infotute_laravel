<meta charset="UTF-8">
<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<meta name="msapplication-TileColor" content="#ff685c">
<meta name="theme-color" content="#32cafe">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="HandheldFriendly" content="True">
<meta name="MobileOptimized" content="320">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="csrf-token" content="{{ csrf_token() }}">

<meta name="description" content="">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="icon" href="{{URL::asset('assets/images/brand/favicon.ico')}}" type="image/x-icon"/>
<link rel="shortcut icon" type="image/x-icon" href="{{URL::asset('assets/images/brand/favicon.ico')}}" />
<link rel="icon" type="image/png" sizes="96x96" href="{{URL::asset('assets/images/brand/android-icon-72x72.png')}}">

<!-- Favicon -->
<link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('/static1/images/favicon.png')}}">

<!-- Normalize CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/normalize.css')}}">

<!-- Font Family-->
<link href="https://fonts.googleapis.com/css?family=Comfortaa:300,400,700" rel="stylesheet">


<!-- Dashboard Css bootstrap 4.0.0 -->
<link href="{{URL::asset('assets/css/dashboard.css')}}" rel="stylesheet" />

<!-- c3.js Charts Plugin -->
<link href="{{URL::asset('assets/plugins/charts-c3/c3-chart.css')}}" rel="stylesheet" />

<!-- Morris.js Charts Plugin -->
<link href="{{URL::asset('assets/plugins/morris/morris.css')}}" rel="stylesheet" />

<!-- Custom scroll bar css-->
<link href="{{URL::asset('assets/plugins/scroll-bar/jquery.mCustomScrollbar.css')}}" rel="stylesheet" />

<!-- Horizontal-menu Css -->
<link href="{{URL::asset('assets/plugins/horizontal-menu/dropdown-effects/fade-down.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/horizontal-menu/webslidemenu.css')}}" rel="stylesheet">

<!---Font icons-->
<link href="{{URL::asset('assets/plugins/iconfonts/plugin.css')}}" rel="stylesheet" />
<link rel="stylesheet" href="{{URL::asset('assets/fonts/fonts/font-awesome.min.css')}}">
<link href="{{URL::asset('assets/plugins/iconfonts/icons.css')}}" rel="stylesheet" />

<!-- forn-wizard css-->
<link href="{{URL::asset('assets/plugins/forn-wizard/css/material-bootstrap-wizard.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/forn-wizard/css/demo.css')}}" rel="stylesheet" />


<!-- Data table css -->
<link href="{{URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />

<!-- file Uploads -->
<link href="{{URL::asset('assets/plugins/fileuploads/css/dropify.css')}}" rel="stylesheet" type="text/css" />

<!-- select2 Plugin -->
<link href="{{URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet" />


<!-- Time picker Plugin -->
<link href="{{URL::asset('assets/plugins/time-picker/jquery.timepicker.css')}}" rel="stylesheet" />

<!-- Date Picker Plugin -->
<link href="{{URL::asset('assets/plugins/date-picker/spectrum.css')}}" rel="stylesheet" />

<!-- file Uploads -->
<link href="{{URL::asset('assets/plugins/fileuploads/css/dropify.css')}}" rel="stylesheet" type="text/css" />


<link href="{{URL::asset('assets/css/ddmenu.css')}}" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/vue-multiselect.min.css')}}">

<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/jqueryUI.css')}}">
<!-- Full Calender CSS -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/fullcalendar.min.css')}}">

<!-- Bootstrap toogle-->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/bootstrap-toggle.css')}}">

<!-- sweetalert-->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/sweetalert.css')}}">

<script src="{{URL::asset('assets/js/vendors/jquery-3.2.1.min.js')}}"></script>

<link href='{{URL::asset('assets/plugins/fullcalendar/fullcalendar.css')}}' rel='stylesheet' />
<link href='{{URL::asset('assets/plugins/fullcalendar/fullcalendar.print.min.css')}}' rel='stylesheet' media='print' />
<!--sidemenu-->
<link href='{{URL::asset('assets/plugins/toggle-sidebar/sidemenu.css')}}' rel='stylesheet' />




{{--<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>--}}


<style>
    @include('layouts.UI.custom_css')
</style>

@yield('custom-head')
@yield('custom-css')


<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield("title")
    </title>
    @yield("custom-style")
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}

    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/bootstrap4.css')}}">
    <!-- Font Awesome -->
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/fontawesome.min.css')}}">
    {{--<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css"
          integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU"
          crossorigin="anonymous">--}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/multiple-select/1.2.2/multiple-select.min.css">



    {{--<link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/datePicker.css')}}">--}}
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/ddmenu.css')}}">
    <script  src="{{ URL::asset('/static/js/ddmenu.js')}}"></script>
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/jqueryUI.css')}}">
    {{--<script  src="{{ URL::asset('/static/js/datePicker.js')}}"></script>--}}

    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/gh/dmuy/MDTimePicker/mdtimepicker.css">

    <link rel="stylesheet" href="https://jqueryvalidation.org/files/demo/site-demos.css">

    {{--<link rel="stylesheet" href="https://lipis.github.io/bootstrap-sweetalert/dist/sweetalert.css" />--}}
    <!-- sweetalert-->
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/sweetalert.css')}}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />

    <style>
        body,html{
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
        }

    </style>
</head>
<body>
<div  style="height: 6%">
    <div id="ddmenu">
        <div class="menu-icon" tabindex="0" style="z-index: 2147483647;"></div>
        <ul>
            <li class="no-sub"><a class="top-heading" href="#">Dashboard</a></li>
            <li class="full-width" tabindex="0" style="z-index: 1;">
                <span class="top-heading" aria-haspopup="true">Modules</span>
                <i class="caret"></i>
                <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                    <div class="dd-inner">
                        <ul class="column">
                            <li><h3>Classes & Sections</h3></li>
                            <li><a href="{{route("allDept")}}">Classes & Sections</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Manage Pre-adminssion</h3></li>
                            <li><a href="{{route("Pre-Admission-Applications")}}">Applications</a></li>
                            <li><a href="{{route("Pre-Admission-Dynamic-Fields")}}">Pre-admission Dynamic form fields</a></li>
                            <li><a href="{{route("Display-Pre-Admission")}}">Form</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Student</h3></li>
                            <li><a href="{{route("Admission-Applications")}}">Applications</a></li>
                            <li><a href="{{route("Student-dynamic-fields")}}">Student Dynamic form fields</a></li>
                            <li><a href="{{route("Display-Student-Form")}}">Form</a></li>
                            <li><a href="{{route("All-Elective-Subject-Allocation")}}">Elective Subject Allocation</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Teacher</h3></li>
                            <li><a href="{{route("Teacher-Applications")}}">Applications</a></li>
                            <li><a href="{{route("Teacher-dynamic-fields")}}">Teacher Dynamic form fields</a></li>
                            <li><a href="{{route("Display-Teacher-Form")}}">Form</a></li>
                            <li><a href="{{route("Teacher-Subject-Allocation-Display")}}">Subject Allocation</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Assessment & Gradings</h3></li>
                            <li><a href="{{route("gradings")}}">Gradings</a></li>
                            <li><a href="{{route("assessment")}}">Assessment</a></li>
                            <li><a href="{{route("grade-book")}}">Grade Book</a></li>
                            <li><a href="{{route("transcript")}}">Transcript</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Attendance</h3></li>
                            <li><a href="{{route("attendance-status")}}">Settings</a></li>
                            <li><a href="{{route("attendance-manage")}}">Manage</a></li>
                        </ul>
                    </div>
                    <div class="dd-inner">
                        <ul class="column">
                            <li><h3>Parents</h3></li>
                            <li><a href="{{route("manage-parents")}}">Manage</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Messaging</h3></li>
                            <li><a href="{{route("email")}}">Email</a></li>
                            <li><a href="{{route("sms")}}">SMS</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Notice Board</h3></li>
                            <li><a href="{{route("manage-notices")}}">Create Notices</a></li>
                            <li><a href="{{route("view-notices")}}">View Notices</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Events</h3></li>
                            <li><a href="{{route("events")}}">Manage Events</a></li>
                            <li><a href="{{route("manage-class-schedule")}}">Manage Class Schedules</a></li>
                            <li><a href="{{route("class-schedule-new")}}">Class Schedules (new)</a></li>
                            <li><a href="{{route("class-time-table")}}">Class Time Table</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Activities</h3></li>
                            <li><a href="{{route("student-activities")}}">Student Activities</a></li>
                        </ul>
                    </div>
                    <div class="dd-inner">
                        <ul class="column">
                            <li><h3>Hostel</h3></li>
                            <li><a href="{{route("hostel-roomtype")}}">Hostel & Room Type</a></li>
                            <li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                            <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                            <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Examination</h3></li>
                            <li><a href="{{route("exam")}}">Exam</a></li>
                            <li><a href="{{route("exam-schedule")}}">Exam-Schedule</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>School Structure</h3></li>
                            <li><a href="{{route("school-structure")}}">School Structure</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Visitor</h3></li>
                            <li><a href="{{route("manage-visitor")}}">Manage Visitor</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Transport</h3></li>
                            <li><a href="{{route("driver")}}">Manage Driver</a></li>
                            <li><a href="{{route("road-routes")}}">Routes</a></li>
                            <li><a href="{{route("vehicles")}}">Vehicles</a></li>
                            <li><a href="{{route("student-bus-stoppage")}}">Assign Student's Stoppage</a></li>
                            <li><a href="{{route("student-bus-allocation")}}">Allocate Bus</a></li>
                            <li><a href="{{route("pay-bus-fare")}}">Pay Bus Fare</a></li>
                        </ul>
                        <ul class="column">
                            <li><h3>Asset</h3></li>
                            <li><a href="{{route("asset-location-category")}}">Asset Location & Category</a></li>
                            <li><a href="{{route("vendor")}}">Vendor</a></li>
                            <li><a href="{{route("assets")}}">Assets</a></li>
                            <li><a href="{{route("asset-purchase")}}">Asset Purchase</a></li>
                            <li><a href="{{route("asset-assignment")}}">Asset Assignment</a></li>
                        </ul>

                    </div>

                    <div class="dd-inner">
                        <ul class="column">
                            <li><h3>LMS</h3></li>
                            <li><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                        </ul>

                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>

<div style="height: 94%">
    <div style="overflow: auto;height: 100%;width: 100%">
        @yield("main-content")
    </div>
</div>

{{--<script  src="{{asset('js/jquery.js')}}"></script>--}}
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

{{--<script src="https://lipis.github.io/bootstrap-sweetalert/dist/sweetalert.js"></script>--}}
<!-- sweetalert-->
<script  src="{{ URL::asset('/static/js/sweetalert.js')}}"></script>

<script src="https://cdn.ckeditor.com/4.11.2/standard/ckeditor.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

{{--<script
        src="https://code.jquery.com/jquery-3.4.1.js"
        integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
        crossorigin="anonymous"></script>--}}

@yield("custom-script")
</body>
</html>

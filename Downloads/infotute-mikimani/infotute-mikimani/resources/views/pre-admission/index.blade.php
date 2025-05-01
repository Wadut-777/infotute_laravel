<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield("title")
    </title>
    @yield("custom-style")
    <link rel="stylesheet" type="text/css" href="/static/css/bootstrap4.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">

    <script src="{{asset('js/jquery.js')}}"></script>

    <link rel="stylesheet" type="text/css" href="/static/css/ddmenu.css">
    <script  src="/static/js/ddmenu.js"></script>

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
                        </ul><ul class="column">
                            <li><h3>Activities</h3></li>
                            <li><a href="{{route("student-activities")}}">Student Activities</a></li>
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

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script  src="/static/js/popper.js"></script>
<script  src="/static/js/bootstrap4.js"></script>


<script  src="/static/js/jquery.js"></script>
<script  src="/static/js/jquery-ui.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" />


@yield("custom-script")
</body>
</html>

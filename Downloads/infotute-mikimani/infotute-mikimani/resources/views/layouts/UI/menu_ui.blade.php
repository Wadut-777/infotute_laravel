<style>
    :root {
        --main: rgb(35, 86, 186);
    }
    .text-main {
        color: var(--main);
    }
    .flex-1 {
        flex: 1;
    }

    /*==========*/
    /* Menus */
    /*=========*/
    /*Desktop Navbar*/
    #navbar {
        position: relative;
        background-color: #333;
    }
    .menu-item {
        /*border-right: 1px solid #111;*/
    }
    .menu-item:first-child {
        border-left: 1px solid #111;
    }

    .menu-link {
        display: block;
        /*color: #8ea9c5;*/
        padding: 26% 0px;
        text-decoration: none !important;
        font-family: 'Indie Flower', cursive;
        font-size: 15px;
        font-weight: bold;
    }
    .menu-item:hover .menu-link {
        /*color: #fff;*/
        /*background-color: #222;*/
    }

    .menu-content {
        position: absolute;
        width: 100%;
        background-color: #ebebeb;
        padding: 0;
        left: 0;
        border-bottom: 5px solid var(--main);
        box-shadow: 0 4px 8px 4px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s ease;
        display: none;
        z-index: 3;
    }
    .menu-content .menu-content-link {
        display: block;
        padding: 5px 15px;
        transition: 0.25s;
    }
    .menu-content .menu-content-link:hover {
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        text-decoration: none;
    }

    .menu-item .list-group .active {
        background-color: var(--main);
        color: white;
    }

    .menu-item:hover .menu-content {
        display: block;
    }

    .tab-content-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    /* animation */
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0px);
        }
    }

    /*Mobile-Navbar*/
    #navbar-mobile {
        position: fixed;
        width: 100%;
        top: 0;
        height: 100vh;
        overflow: auto;
        animation: slideUp 0.3s ease;
        z-index: 5;
    }
    #accordion {
        padding: 30px 0;
    }
    #navbar-mobile .accordion-item .btn {
        padding: 15px;
        box-shadow: 0 1px 0 rgba(0, 0, 0, 0.3);
    }

    .accordion-item-content {
        background-color: #eee;
    }
    .accordion-item-content-item {
        padding: 15px 20px;
    }
    .accordion-content-link {
        display: inline-block;
        padding: 5px 15px;
        transition: 0.25s;
    }
    .accordion-content-link:hover {
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        text-decoration: none;
    }

    .list-group-item {
        position: relative;
        display: block;
        padding: 0.75rem 1.25rem;
        margin-bottom: -1px;
        color: #6b6f80;
        background-color: #fff;
        border: 0px solid #e3ebf3!important;
    }
    .lines
    {
        /*width: 150px;*/
        height: 420px;
        margin: 0 0 0 -30px;
        -webkit-transform: skew(10deg);
        -moz-transform: skew(10deg);
        -o-transform: skew(10deg);
        background: white;
        overflow:hidden;
        position:relative;
    }
    .innerli
    {
        -webkit-transform: skew(-10deg);
        -moz-transform: skew(-10deg);
        -o-transform: skew(-10deg);
        position: absolute;
        /*top:-30px;*/
        left:-30px;
        right:-30px;
        /*bottom:-30px;*/

    }
    .link-align
    {
        text-align: center;
    }

    .menu-link-outer
    {
        /*position: revert;*/
        /*transform: skew(10deg);*/
        /*margin: 0 0 0 0;*/
        /* overflow:hidden;*/
        /*padding: 0 0 0 1037px;*/

        position: absolute;
        transform: skew(10deg);
        margin: 0 0 199px 383px;
        padding: 0 0 0 215px;
    }
    .menu-link-inner
    {
        -webkit-transform: skew(-10deg);
        -moz-transform: skew(-10deg);
        -o-transform: skew(-10deg);
        position: absolute;
        /*top:-30px;*/
        left:-95px;
        right:-30px;
        /*bottom:-30px;*/
    }

    .custom-icon
    {
        font-size: 22px;
        color: #5c8dec;
    }
    .custom-head
    {
        font-size: 17px;
        font-weight: 600;
        color: #467fcf;
        
    }
    .ul-padding
    {
        padding-left: 24px;
    }
    .link-color
    {
        color: #777777;
        font-size: 13px;
    }
    .link-color:hover {
        color: #0a0c0d;
        font-size: 14px;
    }

</style>

@php $user_type     =   Auth::user()->user_type;    @endphp
@php $user_type_id  =   Auth::user()->user_id;    @endphp
<!-- To activate Navbar-mobile MENU -->
{{--<div class="bg-dark my-4 d-md-none d-block">
    <div class="container">
        <div class="text-right py-2">
            <button onclick="toggleMenu()" class="btn btn-secondary rounded-0">MENU <i class="fa fa-bars"></i></button>
        </div>
    </div>
</div>--}}

<!-- Navbar - Desktop -->
{{--<div id="navbar" class="my-4 d-md-block d-none">
    <div class="container">
        <div class="d-flex justify-content-right align-items-center">--}}
<div class="menu-item">
    <a href="#" class="menu-link">Modules</a>
    <div class="menu-content" style="overflow: hidden">
        <div class="container" style="max-width: 1350px">
            <div class="row" style="background: #f3f8ff">
                {{--                            <div id="">--}}
                <div class="col-md-3 lines" style="padding-right: 0;padding-left: 0;">
                    <div class="list-group rounded-0 innerli" id="development-tabs">

                        <a href="#academic-tab-content" data-toggle="tab" class="list-group-item list-group-item-action link-align active">
                            <b>Academic</b>
                        </a>

                        <a href="#administration-tab-content" data-toggle="tab" class="list-group-item list-group-item-action link-align">
                            <b>Administration</b>
                        </a>
                        <a href="#users-tab-content" data-toggle="tab" class="list-group-item list-group-item-action link-align">
                            <b>Users</b>
                        </a>
                        <a href="#communication-tab-content" data-toggle="tab" class="list-group-item list-group-item-action link-align">
                            <b>Communication</b>
                        </a>
                        @can('finance-write')
                            <a href="#finance-tab-content" data-toggle="tab" class="list-group-item list-group-item-action link-align">
                                <b>Finance</b>
                            </a>
                        @endcan
                        <a href="#others-tab-content" data-toggle="tab" class="list-group-item list-group-item-action link-align">
                            <b>Others</b>
                        </a>
                    </div>
                    {{--                                </div>--}}
                </div>

                <div class="col-md-7 bg-light menu-link-outer">
                     <div class="tab-content menu-link-inner">
                        <div id="academic-tab-content" class="tab-pane fade show active p-3 tab-content">
                            <div class="row">
                                @can('academic-write')
                                    <div class="col-4">
                                        <i class="fa fa-wrench custom-icon" aria-hidden="true"></i>
                                        <span class="custom-head">Academic</span>
                                        <ul class="ul-padding">
                                            <li><a href="{{route("academic")}}" class="link-color">Academic Configuration</a> </li>
                                        </ul>
                                    </div>
                                @endif
                                <div class="col-4">
                                    <i class="fa fa-wrench custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Class Schedule</span>
                                    <ul class="ul-padding">
                                        @can('class-schedule-write')
                                            <li><a href="{{route("class-schedule-new")}}" class="link-color">Class Schedules</a></li>
                                        @endcan
                                        @can('class-schedule-write')
                                            <li><a href="{{route("class-time-table")}}" class="link-color">Class Time Table</a></li>
                                        @endcan
                                    </ul>
                                </div>

                                <div class="col-4">
                                    <i class="fa fa-check-square-o custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Attendance</span>
                                    <ul class="ul-padding">
                                        @can('attendance-write')
                                            <li><a href="{{route("attendance-status",['student'])}}" class="link-color">Student Settings</a></li>
                                        @endcan
                                        @can('attendance-write')
                                            <li><a href="{{route("attendance-manage")}}" class="link-color">Student Attendance</a></li>
                                        @endcan
                                    </ul>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <i class="zmdi zmdi-assignment custom-icon"></i>
                                    {{--                                                <i class="fa fa-wrench custom-icon" aria-hidden="true"></i>--}}
                                    <span class="custom-head">Assessment & Gradings</span>
                                    <ul class="ul-padding">
                                        <li><a href="{{route("gradings")}}" class="link-color">Assessment & Gradings</a> </li>
                                        {{--@can('transcript-write')
                                            <li><a href="{{route("transcript")}}" class="link-color">Transcript</a> </li>
                                            <li><a href="{{route("transcript-template")}}" class="link-color">Transcript Template</a> </li>
                                        @endcan
                                        @can('badges-write')
                                        <li><a href="{{route("badges-index")}}" class="link-color">Badges</a></li>
                                        @endcan
                                        @can('certificate-write')
                                            <li><a href="{{route("all-templates")}}" class="link-color">All Template</a></li>
                                            <li><a href="{{route("certificate-background-image")}}" class="link-color">Certificate Background Image</a></li>
                                        @endcan--}}
                                    </ul>
                                </div>
                                <div class="col-4">
                                    <i class="fa fa-graduation-cap custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Promotion & Graduation</span>
                                    <ul class="ul-padding">
                                        @can('academic-session-write')
                                            <li><a href="{{route("academic-session")}}" class="link-color">Academic Session</a></li>
                                        @endcan
                                        {{--<li><a href="{{route('promotion')}}" class="link-color">Promotion</a></li>
                                        <li><a href="{{route('graduation')}}" class="link-color">Graduation</a></li>--}}
                                    </ul>
                                </div>
                                <div class="col-4">
                                    <i class="fa fa-clipboard custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Examination</span>
                                    <ul class="ul-padding">
                                        @can('exam-write')
                                            <li><a href="{{route("exam-plan")}}" class="link-color">Examination</a></li>
                                        @else
                                            @can('exam-read')
                                                <li><a href="" class="link-color">Examination</a></li>
                                            @endcan
                                        @endcan
                                    </ul>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <i class="mdi mdi-apple-keyboard-command custom-icon"></i>
                                    {{--                                                <i class="fa fa-wrench custom-icon" aria-hidden="true"></i>--}}
                                    <span class="custom-head">LMS</span>
                                    <ul class="ul-padding">
                                        <li><a href="{{route("lms-dashboard")}}" class="link-color">LMS Dashboard</a></li>
                                        @can("big-blue-button-link")
                                            <li><a href="{{route("section-links")}}" class="link-color">BigBlueButton Link</a></li>
                                        @endcan
                                    </ul>
                                </div>
                                <div class="col-3">
                                    <i class="fa fa-clipboard custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Custom Templates</span>
                                    <ul class="ul-padding">
                                        <li><a href="{{route("custom-templates")}}" class="link-color">Template</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div id="administration-tab-content" class="tab-pane fade p-3 tab-content">
                            <div class="row">
                                <div class="col-2">
                                    <i class="fa fa-building custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Hostel</span>
                                    <ul class="ul-padding">
                                        <li>
                                            @can('hostel-write')
                                                <a href="{{route("hostel")}}" class="link-color">Hostel</a>
                                            @else
                                                @can('hostel-read')
                                                    <a href="" class="link-color">Hostel</a>
                                                @endcan
                                            @endcan
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-3">
                                    <i class="fa fa-bank custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">School Structure</span>
                                    <ul class="ul-padding">
                                        @can('school-structure-write')
                                            <li><a href="{{route("school-structure")}}" class="link-color">School Structure</a></li>
                                            <li><a href="{{route("school-structure-blocks")}}" class="link-color">School Structure UI</a></li>
                                        @else
                                            @can('school-structure-write')
                                                <li><a href="" class="link-color">School Structure</a></li>
                                            @endcan
                                        @endcan
                                    </ul>
                                </div>
                                <div class="col-3">
                                    <i class="fa fa-bus custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Transport</span>
                                    <ul class="ul-padding">
                                        @can('transport-write')
                                            <li><a href="{{route("driver")}}" class="link-color">Manage Driver</a></li>
                                            <li><a href="{{route("road-routes")}}" class="link-color">Routes</a></li>
                                            <li><a href="{{route("vehicles")}}" class="link-color">Vehicles</a></li>
                                            <li><a href="{{route("student-bus-stoppage")}}" class="link-color">Assign Student Stoppage</a></li>
                                            <li><a href="{{route("student-bus-allocation")}}" class="link-color">Allocate Bus</a></li>
                                            <li><a href="{{route("pay-bus-fare")}}" class="link-color">Pay Bus Fare</a></li>
                                        @else
                                            @can('transport-read')

                                            @endcan
                                        @endcan
                                    </ul>
                                </div>
                                <div class="col-3">
                                    <i class="fa fa-user custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Visitor</span>
                                    <ul class="ul-padding">
                                        @can('visitor-write')
                                            <li><a href="{{route("manage-visitor")}}" class="link-color">Manage Visitor</a></li>
                                        @endcan
                                        @can('postal-write')
                                            <li><a href="{{route("manage-postal")}}" class="link-color">Postal</a></li>
                                        @endcan
                                        @can('enquiry-write')
                                            <li><a href="{{route("manage-enquiry")}}" class="link-color">Enquiry</a></li>
                                        @endcan
                                    </ul>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-2">
                                    <i class="fa fa-archive custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Asset</span>
                                    <ul class="ul-padding">
                                        @can('asset-write')
                                            <li><a href="{{route("asset-location-category")}}" class="link-color">Category & Location</a> </li>
                                            <li><a href="{{route("vendor")}}" class="link-color">Vendor</a></li>
                                            <li><a href="{{route("view-assets")}}" class="link-color">Assets</a></li>
                                            <li><a href="{{route("asset-purchase")}}" class="link-color">Asset Purcahse</a></li>
                                            <li><a href="{{route("asset-assignment")}}" class="link-color">Asset Assignment</a></li>
                                        @else
                                            @can('asset-read')

                                            @endcan
                                        @endcan
                                    </ul>
                                </div>
                                <div class="col-3">
                                    <i class="fa fa-group custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Teacher/Staff Attendance</span>
                                    <ul class="ul-padding">
                                        @can('attendance-write')
                                            @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{route("attendance-status",["teacher"])}}" class="link-color">Teacher Setting</a></li>
                                            @endif
                                        @endcan
                                        <li><a href="{{route("attendance-manage-teacher")}}" class="link-color">Teacher Attendance</a></li>
                                        @can('attendance-write')
                                            @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{route("attendance-status",["staff"])}}" class="link-color">Staff Setting</a></li>
                                            @endif
                                        @endcan
                                            <li><a href="{{route("attendance-manage-staff")}}" class="link-color">Staff Attendance</a></li>
                                        {{--<li><a href="{{route("leave",["/"])}}" class="link-color">Leave</a></li>
                                        <li><a href="{{route("payroll",["/"])}}" class="link-color">Payroll</a></li>--}}
                                    </ul>
                                </div>
                                @can('import-export-write')
                                    <div class="col-3">
                                        <i class="fa fa-exchange custom-icon" aria-hidden="true"></i>
                                        <span class="custom-head">Import/Export</span>
                                        <ul class="ul-padding">
                                            @can('import-export-write')
                                                <li><a href="{{route("im-ex-settings")}}" class="link-color">Settings</a></li>
                                            @endcan
                                            @can('import-export-write')
                                                <li><a href="{{route("export")}}" class="link-color">Export</a></li>
                                            @endcan
                                            @can('import-export-write')
                                                <li><a href="{{route("import")}}" class="link-color">Import</a></li>
                                            @endcan
                                            @can('import-export-write')
                                                <li><a href="{{route("partial-import")}}" class="link-color">Partial Import</a></li>
                                            @endcan
                                        </ul>
                                    </div>
                                @endcan
                                <div class="col-3">
                                    <i class="fa fa-bar-chart custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Report</span>
                                    <ul class="ul-padding">
                                        @can('report-write')
                                            <li><a href="{{route("reports")}}" class="link-color">Reports</a></li>
                                        @else
                                            @can('report-read')

                                            @endcan
                                        @endcan
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div id="users-tab-content" class="tab-pane fade p-3 tab-content">
                            @php $check    =   false; @endphp
                            @can("users-read")
                                @if(!in_array('users-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    @php $check    =   true; @endphp
                                @endif
                            @endcan
                            @if($check)
                                <div class="row">
                                    @can("student-applications-read")
                                        @if(!in_array('student-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-2" style="margin-top:0.5%; ">
                                                <i class="fa fa-group custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head" >Student</span>
                                                <ul class="ul-padding">
                                                    @can("student-applications-read")
                                                        @if(!in_array('student-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <li><a href="{{route("Admission-Applications")}}" class="link-color">Enrolled Records</a></li>
                                                        @endif
                                                    @endcan
                                                    @can("student-dynamic-form-write")
                                                        @if(!in_array('student-dynamic-form-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <li><a href="{{route("Student-dynamic-fields")}}" class="link-color">Student Customize Form</a></li>
                                                        @endif
                                                    @endcan
                                                    <li>
                                                        @can("student-dynamic-form-read")
                                                            @if(!in_array('student-dynamic-form-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                <a href="{{route("Display-Student-Form")}}" class="link-color">Enrollment Form</a></li>
                                                    @endif
                                                    @endcan
                                                    <li><a href="{{route("All-Elective-Subject-Allocation")}}" class="link-color">Elective Subject Allocation</a></li>
                                                </ul>
                                            </div>
                                        @endif
                                    @endcan
                                    @can("teacher-read")
                                        @if(!in_array('teacher-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <i class="mdi mdi-account-multiple custom-icon"></i>
                                                <span class="custom-head">Teacher</span>
                                                <ul class="ul-padding">
                                                    <li><a href="{{route("Teacher-Applications")}}" class="link-color">Enrolled Records</a></li>
                                                    @can("teacher-write")
                                                        @if(!in_array('teacher-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <li><a href="{{route("Teacher-dynamic-fields")}}" class="link-color">Teacher Customize Form</a></li>
                                                            <li><a href="{{route("Display-Teacher-Form")}}" class="link-color">Enrollment Form</a></li>
                                                            {{--<li><a href="{{route("Teacher-Subject-Allocation-Display")}}" class="link-color">Subject Allocation</a></li>--}}
                                                        @endif
                                                    @endcan
                                                </ul>
                                            </div>
                                        @endif
                                    @endcan
                                    @can("staff-read")
                                        @if(!in_array('staff-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <i class="mdi mdi-account-settings custom-icon"></i>
                                                <span class="custom-head">Staff</span>
                                                <ul class="ul-padding">
                                                    @can("staff-read")
                                                        @if(!in_array('staff-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <li><a href="{{route("staff-applications")}}" class="link-color">Enrolled Records</a></li>
                                                        @endif
                                                    @endcan
                                                    @can("staff-write")
                                                        @if(!in_array('staff-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <li><a href="{{route("staff-dynamic-fields")}}" class="link-color">Staff Customize Form</a></li>
                                                            <li><a href="{{route("display-staff-form")}}" class="link-color">Enrollment Form</a></li>
                                                        @endif
                                                    @endcan
                                                </ul>
                                            </div>
                                        @endif
                                    @endcan
                                    @can("parent-write")
                                        @if(!in_array('parent-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3" style="margin-top:0.5%;">
                                                <i class="fa fa-user-secret custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Parents</span>
                                                <ul class="ul-padding">
                                                    <li><a href="{{route("manage-parents")}}" class="link-color">View Parents</a></li>
                                                </ul>
                                            </div>
                                        @endif
                                    @endcan
                                </div>
                                <div class="row">
                                    @can("id-card-write")
                                        @if(!in_array('id-card-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-2">
                                                <i class="fa fa-id-card custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">ID Card</span>
                                                <ul class="ul-padding">
                                                    <li><a href="{{route("all-id-templates")}}" class="link-color">All Templates</a></li>
                                                </ul>
                                            </div>
                                        @endif
                                    @endcan
                                    @can("pre-admission-applications-read")
                                        @if(!in_array('pre-admission-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <i class="fa fa-address-card custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Pre-Admission</span>
                                                <ul class="ul-padding">
                                                    @can("pre-admission-applications-write")
                                                        @if(!in_array('pre-admission-applications-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <li><a href="{{route("pre-admission-form")}}" class="link-color">Create Admission</a></li>
                                                        @endif
                                                    @endcan
                                                    @can("pre-admission-applications-read")
                                                        @if(!in_array('pre-admission-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <li><a href="{{route("Pre-Admission-Applications")}}" class="link-color">Submitted Applicants</a></li>
                                                        @endif
                                                    @endcan
                                                    @can("pre-admission-applications-write")
                                                        @if(!in_array('pre-admission-applications-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <li><a href="{{route("Pre-Admission-Dynamic-Fields")}}" class="link-color">Admission Customize Form</a></li>
                                                            <li><a href="{{route("Display-Pre-Admission")}}" class="link-color">Preview Form</a></li>
                                                        @endif
                                                    @endcan
                                                </ul>
                                            </div>
                                        @endif
                                    @endcan
                                        @role("super_admin")
                                        <div class="col-3">
                                            <i class="fa fa-address-card custom-icon" aria-hidden="true"></i>
                                            <span class="custom-head">User Group</span>
                                            <ul class="ul-padding">
                                                <li><a href="{{route("user-group")}}" class="link-color">Group</a></li>
                                            </ul>
                                        </div>
                                        @endrole
                                </div>
                            @endif
                            @if(($user_type<>"super_admin")&&($user_type !== "parent"))
                                @if($user_type=="student")
                                    @php $myType   =   "Student"; @endphp
                                    @php $myTypeUrl   =   route("detail-student",$user_type_id); @endphp
                                @elseif($user_type=="teacher")
                                    @php $myType   =   "Teacher"; @endphp
                                    @php $myTypeUrl   =   route("detail-teacher",$user_type_id); @endphp
                                @elseif($user_type=="staff")
                                    @php $myType   =   "Staff"; @endphp
                                    @php $myTypeUrl   =   route("detail-staff",$user_type_id); @endphp
                                @endif

                                    <div class="col-3">
                                        <i class="fa fa-group custom-icon" aria-hidden="true"></i>
                                        <span class="custom-head">My Profile</span>
                                        <ul class="ul-padding">
                                            <li><a href="{{$myTypeUrl}}" class="link-color">My Profile</a></li>
                                        </ul>
                                    </div>
                            @endif

                        </div>
                        <div id="communication-tab-content" class="tab-pane fade p-3 tab-content">
                            <div class="row">
                                <div class="col-2" >
                                    <i class="fa fa-envelope custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Announcement</span>
                                    <ul class="ul-padding">
                                        @can('messaging-write')
                                            <li><a href="{{route("compose-email")}}" class="link-color">Notification Panel</a></li>
                                        @endcan
                                        {{--<li><a href="{{route("sms")}}" class="link-color">SMS</a></li>--}}
                                    </ul>
                                </div>
                                @can('notice-read')
                                    <div class="col-3">
                                        <i class="zmdi zmdi-assignment custom-icon"></i>
                                        <span class="custom-head">Notice Board</span>
                                        <ul class="ul-padding">
                                            <li><a href="{{route("view-notices")}}" class="link-color">Notices</a></li>
                                        </ul>
                                    </div>
                                @endcan
                                @can('event-read')
                                    <div class="col-3">
                                        <i class="fa fa-calendar custom-icon" aria-hidden="true"></i>
                                        <span class="custom-head">Event</span>
                                        <ul class="ul-padding">
                                            <li><a href="{{route("events")}}" class="link-color">Manage Events</a></li>
                                            {{--                                                    <li><a href="{{route("manage-class-schedule")}}" class="link-color">Manage Class Schedules</a></li>--}}

                                        </ul>
                                    </div>
                                @endcan

                                <div class="col-3">
                                    <i class="zmdi zmdi-receipt custom-icon"></i>
                                    <span class="custom-head">Activities</span>
                                    <ul class="ul-padding">
                                        @can('student-activity-write')
                                            <li><a href="{{route("student-activities")}}" class="link-color">Student Activities</a></li>
                                        @elsecan('student-activity-read')
                                            <li><a href="{{route("my-activities",[$user_type_id])}}" class="link-color">Activities</a></li>
                                        @endcan
                                    </ul>
                                </div>

                            </div>
                        </div>
                        @can('finance-write')
                            @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div id="finance-tab-content" class="tab-pane fade p-3 tab-content">
                                <div class="row">
                                    <div class="col-3">
                                        <i class="fa fa-inr custom-icon" aria-hidden="true"></i>
                                        <span class="custom-head">Finanace & Fees</span>
                                        <ul class="ul-padding">
                                            @can("finance-dashboard")
                                                @if(!in_array('finance-dashboard', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <li><a href="{{route("finance-dashboard")}}" class="link-color">Dashboard</a></li>
                                                @endif
                                            @endcan
                                            {{--<li><a href="{{route("get-account")}}" class="link-color">Account</a></li>--}}
                                            <li><a href="{{route("get-fees")}}" class="link-color">Fees</a></li>
                                            {{--<li><a href="{{route("get-fees-type")}}" class="link-color">Fees Type</a></li>--}}
                                            <li><a href="{{route("collect-fees")}}" class="link-color">Collect Fees</a></li>

                                            <li><a href="{{route("reconciliation")}}" class="link-color">Reconciliation</a></li>
                                            @can("verify-reconciliation")
                                                @if(!in_array('verify-reconciliation', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <li><a href="{{route("verify-reconciliation")}}" class="link-color">Verify Reconciliation</a></li>
                                                @endif
                                            @endcan
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endcan
                        <div id="others-tab-content" class="tab-pane fade p-3 tab-content">
                            <div class="row">
                                @can('training-placement-write')
                                    <div class="col-3">
                                        <i class="fa fa-id-badge custom-icon" aria-hidden="true"></i>
                                        <span class="custom-head">Training & Placement</span>
                                        <ul class="ul-padding">
                                            <li><a href="{{route('get-training')}}" class="link-color">Manage Training</a></li>
                                            <li><a href="{{route('all-training')}}" class="link-color">Training</a></li>
                                            <li><a href="{{route('get-build-training-questionaire')}}" class="link-color">Training Questionaire</a></li>
                                            <li><a href="{{route('get-manage-placement')}}" class="link-color">Manage Placement</a></li>
                                            <li><a href="{{route('get-job-post')}}" class="link-color">Job Posts</a></li>
                                        </ul>
                                    </div>
                                @endcan
                                @can('cafeteria-write')
                                    <div class="col-3">
                                        <i class="fa fa-coffee custom-icon"></i>
                                        <span class="custom-head">Cafeteria</span>
                                        <ul class="ul-padding">
                                            <li><a href="{{route("cafe-manage")}}" class="link-color">Manage Cafeteria</a></li>
                                            <li><a href="{{route("list-cafeteria-menu")}}" class="link-color">Manage Today's Menu</a></li>
                                            {{--<li><a href="{{route("manage-everyday-menu")}}">Manage Today's Menu</a></li>--}}
                                            <li><a href="{{route("display-cafe")}}" class="link-color">Menu</a></li>
                                            <li><a href="{{route("my-orders")}}" class="link-color">My Orders</a></li>
                                            <li><a href="{{route("all-orders")}}" class="link-color">Manage orders</a></li>
                                        </ul>
                                    </div>
                                @endcan
                                @can('complain-write')
                                    <div class="col-3">
                                        <i class="mdi mdi-account-alert custom-icon"></i>
                                        <span class="custom-head">Complaint Management</span>
                                        <ul class="ul-padding">
                                            <li><a href="{{route("all-complain")}}" class="link-color">My Complains</a></li>
                                            <li><a href="{{route("complain-category")}}" class="link-color">Complain Category</a></li>
                                        </ul>
                                    </div>
                                @endcan

                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <i class="fa fa-book custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">Library</span>
                                    <ul class="ul-padding">
                                        @can("library-write")
                                            @if(!in_array('library-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{ route('view.library.settings')}}" class="link-color">Library Settings</a></li>
                                                <li><a href="{{route("all-publisher-get")}}" class="link-color">Manage Publisher </a></li>
                                                <li><a href="{{route("all-author-get")}}" class="link-color">Manage Author </a></li>
                                                <li><a href="{{route("all-book-category-get")}}" class="link-color">Book Category </a></li>
                                                <li><a href="{{ route("view.all.book.list") }}" class="link-color">Manage Book </a></li>
                                                <li><a href="{{route("view.book.stocks")}}" class="link-color">Book Stock Management</a></li>
                                                <li><a href="{{route("view.library.member.list")}}" class="link-color">Library Members</a></li>
                                                <li><a href="{{route("view.book.issue")}}" class="link-color">Book Issue</a></li>
                                                <li><a href="{{route("view.book.return")}}" class="link-color">Book Return</a></li>
                                            @endif
                                        @endcan
                                        <li><a href="{{route("view.book.request")}}" class="link-color">Book Request</a></li>
                                        {{--                                            <li><a href="{{route("view.book.damaged")}}" class="link-color">Damage Book Management</a></li>--}}
                                    </ul>
                                </div>
                                <div class="col-3">
                                    <i class="fa fa-book custom-icon" aria-hidden="true"></i>
                                    <span class="custom-head">RFID</span>
                                    <ul class="ul-padding">
                                        @can("rfid-write")
                                            @if(!in_array('rfid-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{ route('rfid-update')}}" class="link-color">RFID</a></li>

                                            @endif
                                        @endcan
                                    </ul>
                                </div>
                                @can("user-update-password")
                                    @if(!in_array('user-update-password', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <div class="col-3">
                                            <i class="fa fa-book custom-icon" aria-hidden="true"></i>
                                            <span class="custom-head">Update Password</span>
                                            <ul class="ul-padding">
                                                <li><a href="{{ route('update-user-password-get')}}" class="link-color">Update Password</a></li>
                                            </ul>
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{--</div>
</div>
</div>--}}


<script>
    // function toggleMenu() {
    //     let menu = document.querySelector("#navbar-mobile");
    //     let body = document.querySelector("body");
    //     menu.classList.toggle("d-none");
    //     body.classList.toggle("overflow-hidden");
    // }


    // Show the first tab and hide the rest
    $('#development-tabs li:first-child').addClass('active');
    // $('.tab-content').hide();
    $('.tab-content:first').show();

    // Click function
    $('#tabs-nav li').mouseenter(function(){
        $('#tabs-nav li').removeClass('active');
        // $(this).addClass('active');
        $('.tab-content').hide();

    });
</script>


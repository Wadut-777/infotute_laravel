<div id="ddmenu">
    <div class="menu-icon" tabindex="0" style="z-index: 0;"></div>
    <ul>
        <li class="no-sub"><a class="top-heading" href="#">Dashboard</a></li>
        <li class="full-width" tabindex="0" style="z-index: 1;">
            <span class="top-heading" aria-haspopup="true">Modules</span>
            <i class="caret"></i>
            @guest
            @else
                @if(auth()->user()->user_type==="super_admin")
                    <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Academic</h3></li>
                                <li><a href="{{route("academic")}}">Academic</a></li>
                                {{--<li><a href="{{route("allDept")}}">Departments</a></li>
                                <li><a href="{{route('all-subject')}}">Subjects</a></li>
                                <li><a href="{{route('courses')}}">Courses</a></li>
                                <li><a href="{{route('specializations')}}">Specializations</a></li>
                                <li><a href="{{route('all-classes')}}">Class/Year/Sem</a></li>--}}
                                {{--<li><a href="{{route('link-class-subject')}}">Link Classes-Subjects</a></li>--}}

                            </ul>
                            <ul class="column">
                                <li><h3>Manage Pre-admission</h3></li>
                                <li><a href="{{route("pre-admission-form")}}">Pre Admission Form</a></li>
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
                                <li><h3>Staff</h3></li>
                                <li><a href="{{route("staff-applications")}}">Applications</a></li>
                                <li><a href="{{route("staff-dynamic-fields")}}">Staff Dynamic Form Fields</a></li>
                                <li><a href="{{route("display-staff-form")}}">Form</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Assessment & Gradings</h3></li>
                                <li><a href="{{route("gradings")}}">Assessment,Gradings & Grade Book</a></li>
                                {{--<li><a href="{{route("assessment")}}">Assessment</a></li>
                                <li><a href="{{route("grade-book")}}">Grade Book</a></li>--}}
                                <li><a href="{{route("transcript")}}">Transcript</a></li>
                                <li><a href="{{route("transcript-template")}}">Transcript Template</a></li>
                                <li><a href="{{route("badges-index")}}">Badges</a></li>
                                <li><a href="{{route("all-templates")}}">All Template</a></li>
                                <li><a href="{{route("certificate-background-image")}}">Certificate Background Image</a></li>
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Attendance</h3></li>
                                <li><a href="{{route("attendance-status",['student'])}}">Student's Settings</a></li>
                                <li><a href="{{route("attendance-manage")}}">Student Attendance</a></li>

                            </ul>
                            <ul class="column">
                                <li><h3>Parents</h3></li>
                                <li><a href="{{route("manage-parents")}}">Manage</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Messaging</h3></li>
                                <li><a href="{{route("compose-email")}}">Messaging</a></li>
                                {{--<li><a href="{{route("email")}}">Email</a></li>
                                <li><a href="{{route("sms")}}">SMS</a></li>--}}
                            </ul>
                            <ul class="column">
                                <li><h3>Notice Board</h3></li>
                                <li><a href="{{route("view-notices")}}">Notices</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Events</h3></li>
                                <li><a href="{{route("events")}}">Manage Events</a></li>
                                <li><a href="{{route("get-my-events")}}">My Events</a></li>
                                <li><a href="{{route("register-events")}}">Events</a></li>
                                <li><a href="{{route("get-question")}}">Feedback Questions</a></li>
                                <li><a href="{{route("manage-class-schedule")}}">Manage Class Schedules</a></li>
                                <li><a href="{{route("class-schedule-new")}}">Class Schedules (new)</a></li>
                                <li><a href="{{route("class-time-table")}}">Class Time Table</a></li>
                                <li><a href="{{route("class-time-table-daily")}}">Class Time Table Daily</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Activities</h3></li>
                                <li><a href="{{route("student-activities")}}">Student Activities</a></li>
                            </ul>
                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Hostel</h3></li>
                                <li><a href="{{route("hostel")}}">Hostel</a></li>
                                {{--<li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                                <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                                <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>--}}
                            </ul>
                            <ul class="column">
                                <li><h3>Examination</h3></li>
                                <li><a href="{{route("exam-plan")}}">Exam</a></li>
                                {{--<li><a href="{{route("exam-plan-session")}}">Exam Plan Session</a></li>
                                <li><a href="{{route("exam-assessment")}}">Exam Assessment</a></li>
                                <li><a href="{{route("exam-schedule-plan")}}">Exam Schedule Plan</a></li>--}}
                                {{--<li><a href="{{route("exam")}}">Exam</a></li>
                                <li><a href="{{route("exam-schedule")}}">Exam-Schedule</a></li>--}}
                            </ul>
                            <ul class="column">
                                <li><h3>School Structure</h3></li>
                                <li><a href="{{route("school-structure")}}">School Structure</a></li>
                                <li><a href="{{route("school-structure-blocks")}}">School Structure UI</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Visitor</h3></li>
                                <li><a href="{{route("manage-visitor")}}">Manage Visitor</a></li>
                                <li><a href="{{route("manage-postal")}}">Postal</a></li>
                                <li><a href="{{route("manage-enquiry")}}">Enquiry</a></li>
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
                                <li><a href="{{route("view-assets")}}">Assets</a></li>
                                <li><a href="{{route("asset-purchase")}}">Asset Purchase</a></li>
                                <li><a href="{{route("asset-assignment")}}">Asset Assignment</a></li>
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>LMS</h3></li>
                                <li><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Finance & Fees</h3></li>
                                <li><a href="{{route("get-fees")}}">Fees & Accounts</a></li>
                                {{--<li><a href="{{route("get-account")}}">Account</a></li>
                                <li><a href="{{route("get-fees")}}">Fees</a></li>
                                <li><a href="{{route("get-fees-type")}}">Fees Type</a></li>--}}
                            </ul>
                            <ul class="column">
                                <li><h3>ID Card</h3></li>
                                <li><a href="{{route("all-id-templates")}}">All Templates</a></li>
                                {{--<li><a href="{{route("id-template")}}">Template</a></li>--}}
                            </ul>
                            <ul class="column">
                                <li><h3>HRMS</h3></li>
                                <li><a href="{{route("attendance-status",["teacher"])}}">Teacher's Settings</a></li>
                                <li><a href="{{route("attendance-manage-teacher")}}">Teacher Attendance</a></li>
                                <li><a href="{{route("attendance-status",["staff"])}}">Staff's Settings</a></li>
                                <li><a href="{{route("attendance-manage-staff")}}">Staff Attendance</a></li>
                                <li><a href="{{route("leave",["/"])}}">Leave</a></li>
                                <li><a href="{{route("payroll",["/"])}}">Payroll</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Import/Export</h3></li>
                                <li><a href="{{route("im-ex-settings")}}">Settings</a></li>
                                <li><a href="{{route("export")}}">Export</a></li>
                                <li><a href="{{route("import")}}">Import</a></li>
                                <li><a href="{{route("partial-import")}}">Partial Import</a></li>
                            </ul>
                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Reports</h3></li>
                                <li><a href="{{route("reports")}}">Reports</a></li>
                                {{--<li><a href="{{route("vuejschart")}}">Demo Report</a></li>--}}
                            </ul>
                            <ul class="column">
                                <li><h3>Promotion & Graduation</h3></li>
                                <li><a href="{{route("academic-session")}}">Sessions</a></li>
                                <li><a href="{{route('promotion')}}">Promotion</a></li>
                                <li><a href="{{route('graduation')}}">Graduation</a></li>
                            </ul>

                            <ul class="column">
                                <li><h3>Library</h3></li>
                                <li><a href="{{ route('view.library.settings') }}">Library Settings</a></li>
                                <li><a href="{{route("all-publisher-get")}}">Manage Publisher </a></li>
                                <li><a href="{{route("all-author-get")}}">Manage Author </a></li>
                                <li><a href="{{route("all-book-category-get")}}">Book Category </a></li>
                                <li><a href="{{ route("view.all.book.list") }}">Manage Book </a></li>
                                <li><a href="{{route("view.book.stocks")}}">Book Stock Management</a></li>
                                <li><a href="{{route("view.library.member.list")}}">Library Members</a></li>
                                <li><a href="{{route("view.book.issue")}}">Book Issue</a></li>
                                <li><a href="{{route("view.book.return")}}">Book Return</a></li>
                                <li><a href="{{route("view.book.request")}}">Book Request</a></li>
                                <li><a href="{{route("view.book.damaged")}}">Damage Book Management</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Training & Placement</h3></li>
                                <li><a href="{{route('get-training')}}">Manage Training</a></li>
                                <li><a href="{{route('all-training')}}">Training</a></li>
                                <li><a href="{{route('get-build-training-questionaire')}}">Training Questionaire</a></li>
                                <li><a href="{{route('get-manage-placement')}}">Manage Placement</a></li>
                                <li><a href="{{route('get-job-post')}}">Job Posts</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Cafeteria</h3></li>
                                <li><a href="{{route("cafe-manage")}}">Manage Cafeteria</a></li>
                                <li><a href="{{route("list-cafeteria-menu")}}">Manage Today's Menu</a></li>
                                {{--<li><a href="{{route("manage-everyday-menu")}}">Manage Today's Menu</a></li>--}}
                                <li><a href="{{route("display-cafe")}}">Menu</a></li>
                                <li><a href="{{route("my-orders")}}">My Orders</a></li>
                                <li><a href="{{route("all-orders")}}">Manage orders</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Complain</h3></li>
                                <li><a href="{{route("all-complain")}}">My Complains</a></li>
                                {{--<li><a href="{{route("add-complain")}}">Add Complain</a></li>--}}
                                <li><a href="{{route("complain-category")}}">Complain Category</a></li>
                                {{--<li><a href="{{route("display-cafe")}}">Menu</a></li>--}}
                                {{--<li><a href="{{route("my-orders")}}">My Orders</a></li>--}}
                                {{--<li><a href="{{route("all-orders")}}">Manage orders</a></li>--}}
                            </ul>

                        </div>
                    </div>
                @endif
                @if(auth()->user()->user_type==="admin")
                    <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Academic</h3></li>
                                <li><a href="{{route("academic")}}">Academic</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Manage Pre-admission</h3></li>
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
                                <li><h3>Staff</h3></li>
                                <li><a href="{{route("staff-applications")}}">Applications</a></li>
                                <li><a href="{{route("staff-dynamic-fields")}}">Staff Dynamic Form Fields</a></li>
                                <li><a href="{{route("display-staff-form")}}">Form</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Assessment & Gradings</h3></li>
                                <li><a href="{{route("gradings")}}">Gradings</a></li>
                                <li><a href="{{route("assessment")}}">Assessment</a></li>
                                <li><a href="{{route("grade-book")}}">Grade Book</a></li>
                                <li><a href="{{route("transcript")}}">Transcript</a></li>
                                <li><a href="{{route("transcript-template")}}">Transcript Template</a></li>
                                <li><a href="{{route("badges-index")}}">Badges</a></li>
                                <li><a href="{{route("all-templates")}}">All Template</a></li>
                                <li><a href="{{route("certificate-background-image")}}">Certificate Background Image</a></li>
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Attendance</h3></li>
                                <li><a href="{{route("attendance-status",['student'])}}">Student's Settings</a></li>
                                <li><a href="{{route("attendance-manage")}}">Student Attendance</a></li>
                            </ul>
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
                                <li><a href="{{route("view-notices")}}">Notices</a></li>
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
                                <li><a href="{{route("hostel")}}">Hostel</a></li>
                                {{--<li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                                <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                                <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>--}}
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
                                <li><a href="{{route("manage-postal")}}">Postal</a></li>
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
                                <li><a href="{{route("view-assets")}}">Assets</a></li>
                                <li><a href="{{route("asset-purchase")}}">Asset Purchase</a></li>
                                <li><a href="{{route("asset-assignment")}}">Asset Assignment</a></li>
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>LMS</h3></li>
                                <li><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Finance & Fees</h3></li>
                                <li><a href="{{route("get-account")}}">Account</a></li>
                                <li><a href="{{route("get-fees")}}">Fees</a></li>
                                <li><a href="{{route("get-fees-type")}}">Fees Type</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>ID Card</h3></li>
                                <li><a href="{{route("all-id-templates")}}">All Templates</a></li>
                                {{--<li><a href="{{route("id-template")}}">Template</a></li>--}}
                            </ul>
                            <ul class="column">
                                <li><h3>HRMS</h3></li>
                                <li><a href="{{route("attendance-status",["teacher"])}}">Teacher's Settings</a></li>
                                <li><a href="{{route("attendance-manage-teacher")}}">Teacher Attendance</a></li>
                                <li><a href="{{route("attendance-status",["staff"])}}">Staff's Settings</a></li>
                                <li><a href="{{route("attendance-manage-staff")}}">Staff Attendance</a></li>
                                <li><a href="{{route("leave",["/"])}}">Leave</a></li>
                            </ul>

                        </div>
                    </div>
                @endif
                @if(auth()->user()->user_type==="student")
                    <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Academic</h3></li>
                                <li><a href="{{route("academic")}}">Academic</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Student</h3></li>
                                <li><a href="{{route("detail-student",auth()->user()->user_id)}}">My Details</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Assessment & Gradings</h3></li>
                                @can('gradings-read')
                                    <li><a href="{{route("gradings")}}">Gradings</a></li>
                                @endcan
                                <li><a href="{{route("assessment")}}">Assessment</a></li>
                                @can('grade-book-read')
                                    <li><a href="{{route("grade-book")}}">Grade Book</a></li>
                                @endcan
                                @can('transcript-read')
                                    <li><a href="{{route("transcript")}}">Transcript</a></li>
                                @endcan
                                @can('badges-read')
                                    <li><a href="{{route("badges-index")}}">Badges</a></li>
                                @endcan
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Activities</h3></li>
                                <li><a href="{{route("student-activities")}}">My Activities</a></li>
                            </ul>
                        </div>

                        <div class="dd-inner">
                            @can('hostel-read')
                                <ul class="column">
                                    <li><h3>Hostel</h3></li>
                                    <li><a href="{{route("hostel")}}">Hostel</a></li>
                                    {{--<li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                                    <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                                    <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>--}}
                                </ul>
                            @endcan
                            @can('exam-read')
                                <ul class="column">
                                    <li><h3>Examination</h3></li>
                                    <li><a href="{{route("exam")}}">Exam</a></li>
                                    <li><a href="{{route("exam-schedule")}}">Exam-Schedule</a></li>
                                </ul>
                            @endcan
                            @can('school-structure-read')
                                <ul class="column">
                                    <li><h3>School Structure</h3></li>
                                    <li><a href="{{route("school-structure")}}">School Structure</a></li>
                                    <li><a href="{{route("school-structure-ui")}}">School Structure UI</a></li>
                                </ul>
                            @endcan
                            @can('visitor-read')
                                <ul class="column">
                                    <li><h3>Visitor</h3></li>
                                    <li><a href="{{route("my-visitor",[auth()->user()->user_id,auth()->user()->user_type])}}">My Visitor</a></li>
                                    <li><a href="{{route("my-postal",[auth()->user()->user_id,auth()->user()->user_type])}}">Postal</a></li>
                                </ul>
                            @endcan
                            @can('transport-read')
                                <ul class="column">
                                    <li><h3>Transport</h3></li>
                                    <li><a href="{{route("driver")}}">Manage Driver</a></li>
                                    <li><a href="{{route("road-routes")}}">Routes</a></li>
                                    <li><a href="{{route("vehicles")}}">Vehicles</a></li>
                                    <li><a href="{{route("student-bus-stoppage")}}">Assign Student's Stoppage</a></li>
                                    <li><a href="{{route("student-bus-allocation")}}">Allocate Bus</a></li>
                                    <li><a href="{{route("pay-bus-fare")}}">Pay Bus Fare</a></li>
                                </ul>
                            @endcan
                            @can('asset-read')
                                <ul class="column">
                                    <li><h3>Asset</h3></li>
                                    <li><a href="{{route("asset-location-category")}}">Asset Location & Category</a></li>
                                    <li><a href="{{route("vendor")}}">Vendor</a></li>
                                    <li><a href="{{route("view-assets")}}">Assets</a></li>
                                    <li><a href="{{route("asset-purchase")}}">Asset Purchase</a></li>
                                    <li><a href="{{route("asset-assignment")}}">Asset Assignment</a></li>
                                </ul>
                            @endcan

                        </div>
                        <div class="dd-inner">
                            @can('lms-read')
                                <ul class="column">
                                    <li><h3>LMS</h3></li>
                                    <li><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                                </ul>
                            @endcan
                            @can('finance-read')
                                <ul class="column">
                                    <li><h3>Finance & Fees</h3></li>
                                    <li><a href="{{route("get-account")}}">Account</a></li>
                                    <li><a href="{{route("get-fees")}}">Fees</a></li>
                                    <li><a href="{{route("get-fees-type")}}">Fees Type</a></li>
                                </ul>
                            @endcan
                            @can('id-card-read')
                                <ul class="column">
                                    <li><h3>ID Card</h3></li>
                                    <li><a href="{{route("all-id-templates")}}">All Templates</a></li>
                                    {{--<li><a href="{{route("id-template")}}">Template</a></li>--}}
                                </ul>
                            @endcan

                        </div>
                    </div>
                @endif
                @if(auth()->user()->user_type==="teacher")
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
                                <li><a href="{{route("detail-teacher",auth()->user()->user_id)}}">My Details</a></li>
                                @can('teacher-write')
                                    <li><a href="{{route("Teacher-Applications")}}">Applications</a></li>
                                    <li><a href="{{route("Teacher-dynamic-fields")}}">Teacher Dynamic form fields</a></li>
                                    <li><a href="{{route("Display-Teacher-Form")}}">Form</a></li>
                                @endcan
                                <li><a href="{{route("Teacher-Subject-Allocation-Display")}}">Subject Allocation</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Staff</h3></li>
                                <li><a href="{{route("staff-applications")}}">Applications</a></li>
                                <li><a href="{{route("staff-dynamic-fields")}}">Staff Dynamic Form Fields</a></li>
                                <li><a href="{{route("display-staff-form")}}">Form</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Assessment & Gradings</h3></li>
                                @can('gradings-read')
                                    <li><a href="{{route("gradings")}}">Gradings</a></li>
                                @endcan
                                <li><a href="{{route("assessment")}}">Assessment</a></li>
                                @can('grade-book-read')
                                    <li><a href="{{route("grade-book")}}">Grade Book</a></li>
                                @endcan
                                @can('transcript-read')
                                    <li><a href="{{route("transcript")}}">Transcript</a></li>
                                @endcan
                                @can('transcript-write')
                                    <li><a href="{{route("transcript-template")}}">Transcript Template</a></li>
                                @endcan
                                <li><a href="{{route("badges-index")}}">Badges</a></li>
                                <li><a href="{{route("all-templates")}}">All Template</a></li>
                                <li><a href="{{route("certificate-background-image")}}">Certificate Background Image</a></li>
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Attendance</h3></li>
                                @can('attendance-read')
                                    <li><a href="{{route("attendance-status",['student'])}}">Student's Settings</a></li>
                                @endcan
                                @can('attendance-assign')
                                    <li><a href="{{route("attendance-manage")}}">Manage</a></li>
                                @endcan
                            </ul>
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
                                <li><a href="{{route("view-notices")}}">Notices</a></li>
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
                                <li><a href="{{route("hostel")}}">Hostel</a></li>
                                {{--<li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                                <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                                <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>--}}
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
                                <li><a href="{{route("my-visitor",[auth()->user()->user_id,auth()->user()->user_type])}}">My Visitor</a></li>
                                <li><a href="{{route("my-postal",[auth()->user()->user_id,auth()->user()->user_type])}}">Postal</a></li>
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
                                <li><a href="{{route("view-assets")}}">Assets</a></li>
                                <li><a href="{{route("asset-purchase")}}">Asset Purchase</a></li>
                                <li><a href="{{route("asset-assignment")}}">Asset Assignment</a></li>
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>LMS</h3></li>
                                <li><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Finance & Fees</h3></li>
                                <li><a href="{{route("get-account")}}">Account</a></li>
                                <li><a href="{{route("get-fees")}}">Fees</a></li>
                                <li><a href="{{route("get-fees-type")}}">Fees Type</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>ID Card</h3></li>
                                <li><a href="{{route("all-id-templates")}}">All Templates</a></li>
                                {{--<li><a href="{{route("id-template")}}">Template</a></li>--}}
                            </ul>

                        </div>
                    </div>
                @endif
                @if(auth()->user()->user_type==="parent")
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
                                <li><h3>Staff</h3></li>
                                <li><a href="{{route("staff-applications")}}">Applications</a></li>
                                <li><a href="{{route("staff-dynamic-fields")}}">Staff Dynamic Form Fields</a></li>
                                <li><a href="{{route("display-staff-form")}}">Form</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Assessment & Gradings</h3></li>
                                <li><a href="{{route("gradings")}}">Gradings</a></li>
                                <li><a href="{{route("assessment")}}">Assessment</a></li>
                                <li><a href="{{route("grade-book")}}">Grade Book</a></li>
                                <li><a href="{{route("transcript")}}">Transcript</a></li>
                                <li><a href="{{route("transcript-template")}}">Transcript Template</a></li>
                                <li><a href="{{route("badges-index")}}">Badges</a></li>
                                <li><a href="{{route("all-templates")}}">All Template</a></li>
                                <li><a href="{{route("certificate-background-image")}}">Certificate Background Image</a></li>
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>Attendance</h3></li>
                                {{--<li><a href="{{route("student-attendance-status")}}">Settings</a></li>--}}
                                <li><a href="{{route("attendance-status",['student'])}}">Student's Settings</a></li>
                                <li><a href="{{route("attendance-manage")}}">Student Attendance</a></li>
                            </ul>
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
                                <li><a href="{{route("view-notices")}}">Notices</a></li>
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
                                <li><a href="{{route("hostel")}}">Hostel</a></li>
                                {{--<li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                                <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                                <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>--}}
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
                                <li><a href="{{route("my-visitor",[auth()->user()->user_id,auth()->user()->user_type])}}">My Visitor</a></li>
                                <li><a href="{{route("my-postal",[auth()->user()->user_id,auth()->user()->user_type])}}">Postal</a></li>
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
                                <li><a href="{{route("view-assets")}}">Assets</a></li>
                                <li><a href="{{route("asset-purchase")}}">Asset Purchase</a></li>
                                <li><a href="{{route("asset-assignment")}}">Asset Assignment</a></li>
                            </ul>

                        </div>
                        <div class="dd-inner">
                            <ul class="column">
                                <li><h3>LMS</h3></li>
                                <li><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>Finance & Fees</h3></li>
                                <li><a href="{{route("get-account")}}">Account</a></li>
                                <li><a href="{{route("get-fees")}}">Fees</a></li>
                                <li><a href="{{route("get-fees-type")}}">Fees Type</a></li>
                            </ul>
                            <ul class="column">
                                <li><h3>ID Card</h3></li>
                                <li><a href="{{route("all-id-templates")}}">All Templates</a></li>
                                {{--<li><a href="{{route("id-template")}}">Template</a></li>--}}
                            </ul>

                        </div>
                    </div>
                @endif
                @if(auth()->user()->user_type==="staff")
                    <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                        <div class="dd-inner">
                            @can('dept-read')
                                <ul class="column">
                                    <li><h3>Classes & Sections</h3></li>
                                    <li><a href="{{route("allDept")}}">Classes & Sections</a></li>
                                </ul>
                            @endcan
                            @can('pre-admission-application-read')
                                <ul class="column">
                                    <li><h3>Manage Pre-admission</h3></li>
                                    <li><a href="{{route("Pre-Admission-Applications")}}">Applications</a></li>
                                    <li><a href="{{route("Pre-Admission-Dynamic-Fields")}}">Pre-admission Dynamic form fields</a></li>
                                    <li><a href="{{route("Display-Pre-Admission")}}">Form</a></li>
                                </ul>
                            @endcan
                            @can('student-application-read')
                                <ul class="column">
                                    <li><h3>Student</h3></li>
                                    <li><a href="{{route("Admission-Applications")}}">Applications</a></li>
                                    <li><a href="{{route("Student-dynamic-fields")}}">Student Dynamic form fields</a></li>
                                    <li><a href="{{route("Display-Student-Form")}}">Form</a></li>
                                    <li><a href="{{route("All-Elective-Subject-Allocation")}}">Elective Subject Allocation</a></li>
                                </ul>
                            @endcan
                            @can('teacher-read')
                                <ul class="column">
                                    <li><h3>Teacher</h3></li>
                                    <li><a href="{{route("Teacher-Applications")}}">Applications</a></li>
                                    <li><a href="{{route("Teacher-dynamic-fields")}}">Teacher Dynamic form fields</a></li>
                                    <li><a href="{{route("Display-Teacher-Form")}}">Form</a></li>
                                    <li><a href="{{route("Teacher-Subject-Allocation-Display")}}">Subject Allocation</a></li>
                                </ul>
                            @endcan

                            <ul class="column">
                                <li><h3>Staff</h3></li>
                                <li><a href="{{route("detail-staff",auth()->user()->user_id)}}">My Details</a></li>
                                @can('staff-read')
                                    <li><a href="{{route("staff-applications")}}">Applications</a></li>
                                    <li><a href="{{route("staff-dynamic-fields")}}">Staff Dynamic Form Fields</a></li>
                                    <li><a href="{{route("display-staff-form")}}">Form</a></li>
                                @endcan
                            </ul>

                            @can('gradings-read|assessment-read|grade-book-read|transcript-read|badges-read|certificate-read')
                                <ul class="column">
                                    <li><h3>Assessment & Gradings</h3></li>
                                    @can('gradings-read')
                                        <li><a href="{{route("gradings")}}">Gradings</a></li>
                                    @endcan
                                    @can('assessment-read')
                                        <li><a href="{{route("assessment")}}">Assessment</a></li>
                                    @endcan
                                    @can('grade-book-read')
                                        <li><a href="{{route("grade-book")}}">Grade Book</a></li>
                                    @endcan
                                    @can('transcript-read')
                                        <li><a href="{{route("transcript")}}">Transcript</a></li>
                                        <li><a href="{{route("transcript-template")}}">Transcript Template</a></li>
                                    @endcan
                                    @can('badges-read')
                                        <li><a href="{{route("badges-index")}}">Badges</a></li>
                                    @endcan
                                    @can('certificate-read')
                                        <li><a href="{{route("all-templates")}}">All Template</a></li>
                                        @can('certificate-write')
                                            <li><a href="{{route("certificate-background-image")}}">Certificate Background Image</a></li>
                                        @endcan
                                    @endcan
                                </ul>
                            @endcan
                        </div>
                        <div class="dd-inner">
                            @can('attendance-read')
                                <ul class="column">
                                    <li><h3>Attendance</h3></li>

                                </ul>
                            @endcan
                            @can('parent-read')
                                <ul class="column">
                                    <li><h3>Parents</h3></li>
                                    <li><a href="{{route("manage-parents")}}">Manage</a></li>
                                </ul>
                            @endcan
                            @can('email-read|sms-read')
                                <ul class="column">
                                    <li><h3>Messaging</h3></li>
                                    @can('email-read')
                                        <li><a href="{{route("email")}}">Email</a></li>
                                    @endcan
                                    @can('sms-read')
                                        <li><a href="{{route("sms")}}">SMS</a></li>
                                    @endcan
                                </ul>
                            @endcan
                            @can('notice-read')
                                <ul class="column">
                                    <li><h3>Notice Board</h3></li>
                                    <li><a href="{{route("view-notices")}}">Notices</a></li>
                                </ul>
                            @endcan
                            @can('notice-read')
                                <ul class="column">
                                    <li><h3>Events</h3></li>
                                    <li><a href="{{route("events")}}">Manage Events</a></li>
                                    <li><a href="{{route("manage-class-schedule")}}">Manage Class Schedules</a></li>
                                    <li><a href="{{route("class-schedule-new")}}">Class Schedules (new)</a></li>
                                    <li><a href="{{route("class-time-table")}}">Class Time Table</a></li>
                                </ul>
                            @endcan
                            @can('student-activity-read')
                                <ul class="column">
                                    <li><h3>Activities</h3></li>
                                    <li><a href="{{route("student-activities")}}">Student Activities</a></li>
                                </ul>
                            @endcan
                        </div>
                        <div class="dd-inner">
                            @can('hostel-read')
                                <ul class="column">
                                    <li><h3>Hostel</h3></li>
                                    <li><a href="{{route("hostel")}}">Hostel</a></li>
                                    {{--<li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                                    <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                                    <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>--}}
                                </ul>
                            @endcan
                            @can('exam-read')
                                <ul class="column">
                                    <li><h3>Examination</h3></li>
                                    <li><a href="{{route("exam")}}">Exam</a></li>
                                    <li><a href="{{route("exam-schedule")}}">Exam-Schedule</a></li>
                                </ul>
                            @endcan
                            @can('school-structure-read')
                                <ul class="column">
                                    <li><h3>School Structure</h3></li>
                                    <li><a href="{{route("school-structure")}}">School Structure</a></li>
                                </ul>
                            @endcan
                            @can('visitor-read')
                                <ul class="column">
                                    <li><h3>Visitor</h3></li>
                                    <li><a href="{{route("my-visitor",[auth()->user()->user_id,auth()->user()->user_type])}}">My Visitor</a></li>
                                    <li><a href="{{route("my-postal",[auth()->user()->user_id,auth()->user()->user_type])}}">Postal</a></li>
                                </ul>
                            @endcan
                            @can('transport-read')
                                <ul class="column">
                                    <li><h3>Transport</h3></li>
                                    <li><a href="{{route("driver")}}">Manage Driver</a></li>
                                    <li><a href="{{route("road-routes")}}">Routes</a></li>
                                    <li><a href="{{route("vehicles")}}">Vehicles</a></li>
                                    <li><a href="{{route("student-bus-stoppage")}}">Assign Student's Stoppage</a></li>
                                    <li><a href="{{route("student-bus-allocation")}}">Allocate Bus</a></li>
                                    <li><a href="{{route("pay-bus-fare")}}">Pay Bus Fare</a></li>
                                </ul>
                            @endcan
                            @can('asset-read')
                                <ul class="column">
                                    <li><h3>Asset</h3></li>
                                    <li><a href="{{route("asset-location-category")}}">Asset Location & Category</a></li>
                                    <li><a href="{{route("vendor")}}">Vendor</a></li>
                                    <li><a href="{{route("view-assets")}}">Assets</a></li>
                                    <li><a href="{{route("asset-purchase")}}">Asset Purchase</a></li>
                                    <li><a href="{{route("asset-assignment")}}">Asset Assignment</a></li>
                                </ul>
                            @endcan

                        </div>
                        <div class="dd-inner">
                            @can('lms-read')
                                <ul class="column">
                                    <li><h3>LMS</h3></li>
                                    <li><a href="{{route("lms-dashboard")}}">Dashboard</a></li>
                                </ul>
                            @endcan
                            @can('finance-read')
                                <ul class="column">
                                    <li><h3>Finance & Fees</h3></li>
                                    {{--<li><a href="{{route("get-account")}}">Account</a></li>
                                    <li><a href="{{route("get-fees")}}">Fees</a></li>
                                    <li><a href="{{route("get-fees-type")}}">Fees Type</a></li>--}}
                                    <li><a href="{{route("get-fees")}}">Fees & Accounts</a></li>
                                </ul>
                            @endcan
                            @can('id-card-read')
                                <ul class="column">
                                    <li><h3>ID Card</h3></li>
                                    <li><a href="{{route("all-id-templates")}}">All Templates</a></li>
                                    {{--<li><a href="{{route("id-template")}}">Template</a></li>--}}
                                </ul>
                            @endcan

                        </div>
                    </div>
                @endif
            @endguest
        </li>
    </ul>
</div>

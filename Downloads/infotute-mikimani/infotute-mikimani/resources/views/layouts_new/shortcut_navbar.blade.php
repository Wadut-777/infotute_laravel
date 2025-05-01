<nav class="main-nav" role="navigation">
    <!-- Mobile menu toggle button (hamburger/x icon) -->
    <input id="main-menu-state" type="checkbox" />
    <label class="main-menu-btn" for="main-menu-state">
        <span class="main-menu-btn-icon"></span> Toggle main menu visibility
    </label>

    <!-- Sample menu definition -->
    <ul id="main-menu" class="sm sm-blue">
        <li><a href="{{route("dashboard")}}"><i data-feather="monitor"></i>Dashboard</a>
        </li>
        <li><a href="#"><i data-feather="calendar"></i>Academic</a>
            <ul>
                @can('academic-write')
                    <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Academic</a>
                        <ul>
                            <li><a href="{{route("academic")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Academic</a></li>
                        </ul>
                    </li>
                @endif
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Class Schedule</a>
                    <ul>
                        @can('class-schedule-write')
                            <li><a href="{{route("class-schedule-new")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Class Schedules</a></li>
                        @endcan
                        @can('class-schedule-write')
                            <li><a href="{{route("class-time-table")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Class Time Table</a></li>
                        @endcan
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Attendance</a>
                    <ul>
                        @can('attendance-write')
                            <li><a href="{{route("attendance-status",['student'])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Student Settings</a></li>
                        @endcan
                        @can('attendance-write')
                            <li><a href="{{route("attendance-manage")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Student Attendance</a></li>
                        @endcan
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>LMS</a>
                    <ul>
                        <li><a href="{{route("lms-dashboard")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>
                        @can("big-blue-button-link")
                            <li><a href="{{route("section-links")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Big Blue Button</a></li>
                        @endcan
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Assessment & Gradings</a>
                    <ul>
                        <li><a href="{{route("gradings")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Assessment & Gradings</a></li>
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Promotion & Graduation</a>
                    @can('academic-session-write')
                        <ul>
                            <li><a href="{{route("academic-session")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Sessions</a></li>
                        </ul>
                    @endcan
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Examination</a>
                    @can('exam-write')
                        <ul>
                            <li><a href="{{route("exam-plan")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Exam</a></li>
                        </ul>
                    @else
                        @can('exam-read')
                            <ul>
                                <li><a href=""><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Exam</a></li>
                            </ul>
                        @endcan
                    @endcan
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Custom Template</a>
                    <ul>
                        <li><a href="{{route("custom-templates")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Template</a></li>
                    </ul>
                </li>
            </ul>
        </li>
        <li><a><i data-feather="users"></i>Administration</a>
            <ul>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Hostel</a>
                    <ul>
                        @can('hostel-write')
                            <li><a href="{{route("hostel")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Hostel</a></li>
                        @else
                            @can('hostel-read')
                                <li><a href=""><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Hostel</a></li>
                            @endcan
                        @endcan
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>School Structure</a>
                    <ul>
                        @can('school-structure-write')
                            <li><a href="{{route("school-structure")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>School Structure</a></li>
                            <li><a href="{{route("school-structure-blocks")}}" ><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>School Structure UI</a></li>
                        @else
                            @can('school-structure-write')
                                <li><a href=""><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>School Structure</a></li>
                            @endcan
                        @endcan
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Transport</a>
                    <ul>
                        @can('transport-write')
                            <li><a href="{{route("driver")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Driver</a></li>
                            <li><a href="{{route("road-routes")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Routes </a></li>
                            <li><a href="{{route("vehicles")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Vehicles </a></li>
                            <li><a href="{{route("student-bus-stoppage")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Assign Student Stoppage</a></li>
                            <li><a href="{{route("student-bus-allocation")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Allocate Bus</a></li>
                            <li><a href="{{route("pay-bus-fare")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Pay Bus Fare</a></li>
                        @else
                            @can('transport-read')

                            @endcan
                        @endcan
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Visitor</a>
                    <ul>
                        @can('visitor-write')
                            <li><a href="{{route("manage-visitor")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Visitor</a></li>
                        @endcan
                        @can('postal-write')
                            <li><a href="{{route("manage-postal")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Postal </a></li>
                        @endcan
                        @can('enquiry-write')
                            <li><a href="{{route("manage-enquiry")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Enquiry </a></li>
                        @endcan
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Asset</a>
                    <ul>
                        @can('asset-write')
                            <li><a href="{{route("asset-location-category")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Category and Location</a></li>
                            <li><a href="{{route("vendor")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Vendor </a></li>
                            <li><a href="{{route("view-assets")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Assets </a></li>
                            <li><a href="{{route("asset-purchase")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Asset Purchase</a></li>
                            <li><a href="{{route("asset-assignment")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Asset Assignment</a></li>
                        @else
                            @can('asset-read')

                            @endcan
                        @endcan
                    </ul>
                </li>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Teacher/Staff Attendance</a>
                    <ul>
                        @can('attendance-write')
                            @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <li><a href="{{route("attendance-status",["teacher"])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Teacher Setting</a></li>
                            @endif
                        @endcan
                        <li><a href="{{route("attendance-manage-teacher")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Teacher Attendance </a></li>
                        @can('attendance-write')
                            @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <li><a href="{{route("attendance-status",["staff"])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Staff Setting </a></li>
                            @endif
                        @endcan
                        <li><a href="{{route("attendance-manage-staff")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Staff Attendance</a></li>
                    </ul>
                </li>
                @can('import-export-write')
                    <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Import/Export</a>
                        <ul>
                            @can('import-export-write')
                                <li><a href="{{route("im-ex-settings")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Settings</a></li>
                            @endcan
                            @can('import-export-write')
                                <li><a href="{{route("export")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Import </a></li>
                            @endcan
                            @can('import-export-write')
                                <li><a href="{{route("import")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Export </a></li>
                            @endcan
                            @can('import-export-write')
                                <li><a href="{{route("partial-import")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Partial Import</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcan
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Report</a>
                    <ul>
                        @can('report-write')
                            <li><a href="{{route("reports")}}" > <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Reports</a></li>
                        @else
                            @can('report-read')

                            @endcan
                        @endcan
                    </ul>
                </li>
            </ul>
        </li>
        <li><a ><i data-feather="users"></i>Users</a>
            <ul>
                @can("student-applications-read")
                    @if(!in_array('student-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Student</a>
                            <ul>
                                @can("student-applications-read")
                                    @if(!in_array('student-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <li><a href="{{route("Admission-Applications")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Application</a></li>
                                    @endif
                                @endcan
                                @can("student-dynamic-form-write")
                                    @if(!in_array('student-dynamic-form-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <li><a href="{{route("Student-dynamic-fields")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Dynamic Form Fields</a></li>
                                    @endif
                                @endcan
                                <li>
                                    @can("student-dynamic-form-read")
                                        @if(!in_array('student-dynamic-form-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a href="{{route("Display-Student-Form")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Form </a></li>
                                @endif
                                @endcan
                                <li><a href="{{route("All-Elective-Subject-Allocation")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Elective Subject Allocation</a></li>
                                @endif
                                @endcan
                            </ul>
                        </li>
                        @can("teacher-read")
                            @if(!in_array('teacher-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Teacher</a>
                                    <ul>
                                        <li><a href="{{route("Teacher-Applications")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Application</a></li>
                                        @can("teacher-write")
                                            @if(!in_array('teacher-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{route("Teacher-dynamic-fields")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Teacher Dynamic Form Fields</a></li>
                                                <li><a href="{{route("Display-Teacher-Form")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Form </a></li>
                                            @endif
                                        @endcan
                                    </ul>
                                </li>
                            @endif
                        @endcan
                        @can("pre-admission-applications-read")
                            @if(!in_array('pre-admission-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Pre-Admission</a>
                                    <ul>
                                        @can("pre-admission-applications-write")
                                            @if(!in_array('pre-admission-applications-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{route('pre-admission-form')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Form Settings</a></li>
                                            @endif
                                        @endcan
                                        @can("pre-admission-applications-read")
                                            @if(!in_array('pre-admission-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{route('Pre-Admission-Applications')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Applications</a></li>
                                            @endif
                                        @endcan
                                        @can("pre-admission-applications-write")
                                            @if(!in_array('pre-admission-applications-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{route('Pre-Admission-Dynamic-Fields')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Dynamic Form Fields</a></li>
                                                <li><a href="{{route('Display-Pre-Admission')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Demo Fields</a></li>
                                            @endif
                                        @endcan
                                    </ul>
                                </li>
                            @endif
                        @endcan
                        @can("staff-read")
                            @if(!in_array('staff-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Staff</a>
                                    <ul>
                                        @can("staff-read")
                                            @if(!in_array('staff-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{route("staff-applications")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Applications</a></li>
                                            @endif
                                        @endcan
                                        @can("staff-write")
                                            @if(!in_array('staff-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <li><a href="{{route("staff-dynamic-fields")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Staff Dynamic Form Fields</a></li>
                                                <li><a href="{{route("display-staff-form")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Form </a></li>
                                            @endif
                                        @endcan
                                    </ul>
                                </li>
                            @endif
                        @endcan
                        @can("parent-write")
                            @if(!in_array('parent-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Parents</a>
                                    <ul>
                                        <li><a href="{{route("manage-parents")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage</a></li>
                                    </ul>
                                </li>
            </ul>
        </li>
        @endif
        @endcan
        <li><a ><i data-feather="activity"></i>Communication</a>
            <ul>
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Messaging</a>
                    @can('messaging-write')
                        <ul>
                            <li><a href="{{route("compose-email")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Messaging</a></li>
                        </ul>
                    @endcan
                </li>
                @can('notice-read')
                    <li><a ><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Notice Board</a>
                        <ul>
                            <li><a href="{{route("view-notices")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Notices</a></li>
                        </ul>
                    </li>
                @endcan
                @can('event-read')
                    <li><a ><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Event</a>
                        <ul>
                            <li><a href="{{route("events")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Events</a></li>
                        </ul>
                    </li>
                @endcan
                <li><a ><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Activities</a>
                    <ul>
                        @can('student-activity-write')
                            <li><a href="{{route("student-activities")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Student Activities</a></li>
                        @elsecan('student-activity-read')
                            <li><a href="{{route("my-activities",[$user_type_id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Activities</a></li>
                        @endcan
                    </ul>
                </li>
                @can('finance-write')
                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                        <li><a ><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Finance & Fees</a>
                            <ul>
                                @can("finance-dashboard")
                                    @if(!in_array('finance-dashboard', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <li><a href="{{route("finance-dashboard")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>
                                    @endif
                                @endcan
                                <li><a href="{{route("get-fees")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Fees</a></li>
                                <li><a href="{{route("collect-fees")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Collect Fees</a></li>
                                <li><a href="{{route("reconciliation")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Reconciliation</a></li>
                                @can("verify-reconciliation")
                                    @if(!in_array('verify-reconciliation', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <li><a href="{{route("verify-reconciliation")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Verify Reconciliation</a></li>
                                    @endif
                                @endcan
                            </ul>
                        </li>
            </ul>
        </li>
        @endif
        @endcan
        <li><a ><i data-feather="layers"></i>Others</a>
            <ul>
                @can('training-placement-write')
                    <li><a ><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Training & Placement</a>
                        <ul>
                            <li><a href="{{route('get-training')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Training</a></li>
                            <li><a href="{{route('all-training')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Training</a></li>
                            <li><a href="{{route('get-build-training-questionaire')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Training Questionaire</a></li>
                            <li><a href="{{route('get-manage-placement')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Placements</a></li>
                            <li><a href="{{route('get-job-post')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Job Posts</a></li>
                        </ul>
                    </li>
                @endcan
                @can('cafeteria-write')
                    <li><a ><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cafeteria</a>
                        <ul>
                            <li><a href="{{route("cafe-manage")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Cafeteria</a></li>
                            <li><a href="{{route("list-cafeteria-menu")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Today's Menu</a></li>
                            <li><a href="{{route("display-cafe")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Menu</a></li>
                            <li><a href="{{route("my-orders")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Orders</a></li>
                            <li><a href="{{route("all-orders")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Orders</a></li>
                        </ul>
                    </li>
                @endcan
                @can('complain-write')
                    <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Complaint Managament</a>
                        <ul>
                            <li><a href="{{route("all-complain")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Complains</a></li>
                            <li><a href="{{route("complain-category")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Complain Category</a></li>
                        </ul>
                    </li>
                @endcan
                <li><a><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Library</a>
                    <ul>
                        @can("library-write")
                            @if(!in_array('library-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <li><a href="{{ route('view.library.settings')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Library Settings</a></li>
                                <li><a href="{{route("all-publisher-get")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Publishers</a></li>
                                <li><a href="{{route("all-author-get")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Author</a></li>
                                <li><a href="{{route("all-book-category-get")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Book Category</a></li>
                                <li><a href="{{ route("view.all.book.list") }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Book</a></li>
                                <li><a href="{{route("view.book.stocks")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Book Stock Manage</a></li>
                                <li><a href="{{route("view.library.member.list")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Library Members</a></li>
                                <li><a href="{{route("view.book.issue")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Book Issue</a></li>
                                <li><a href="{{route("view.book.return")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Book Return</a></li>
                            @endif
                        @endcan
                        <li><a href="{{route("view.book.request")}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Book Request</a></li>
                    </ul>
                </li>
            </ul>
        </li>
    </ul>
</nav>

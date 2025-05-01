<div class="dropdown-content container dropdown-menu mega-dropdown-menu" style="border-top-color: lightseagreen; border-left-color: lightseagreen;   box-shadow: 5px 10px lightseagreen">
    <div class="box">
        <div class="box-header with-border">
            <h4 class="box-title">Modules</h4>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <!-- Nav tabs -->
            <div class="vtabs customvtab">
                <ul class="nav nav-tabs tabs-vertical" role="tablist" style="font-size: 15px">
                    <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#mega-menu-academic1" role="tab" aria-expanded="true"><span class="hidden-sm-up"><i class="ion-home"></i></span> <span class="hidden-xs-down"><b>Academic</b></span> </a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#mega-menu-administration1" role="tab" aria-expanded="false"><span class="hidden-sm-up"><i class="ion-person"></i></span> <span class="hidden-xs-down"><b>Administration</b></span></a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#mega-menu-users1" role="tab" aria-expanded="false"><span class="hidden-sm-up"><i class="ion-email"></i></span> <span class="hidden-xs-down"><b>Users</b></span></a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#mega-menu-communication1" role="tab" aria-expanded="false"><span class="hidden-sm-up"><i class="ion-email"></i></span> <span class="hidden-xs-down"><b>Communication</b></span></a>
                    </li>
                    @can('finance-read')
                        <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#mega-menu-finance1" role="tab" aria-expanded="false"><span class="hidden-sm-up"><i class="ion-email"></i></span> <span class="hidden-xs-down"><b>Finance</b></span></a>
                        </li>
                    @endcan
                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#mega-menu-others1" role="tab" aria-expanded="false"><span class="hidden-sm-up"><i class="ion-email"></i></span> <span class="hidden-xs-down"><b>Others</b></span></a>
                    </li>
                </ul>
                <!-- Tab panes -->
                <div class="tab-content vw-100">
                    <div class="tab-pane active" id="mega-menu-academic1" role="tabpanel" aria-expanded="true">
                        <div class="p-15">
                            <div class="row gx-4 gy-4">
                                @can('academic-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-wrench custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Academic</span>
                                            </div>
                                            <a href="{{route("academic")}}" class="module-link">
                                                Academic Configuration
                                            </a>
                                            <a href="{{route("class-teacher-mapping")}}" class="module-link mt-0">
                                                Class Teacher Mapping
                                            </a>
                                            @if(auth()->user()->user_type==="super_admin")
                                            <a href="{{route("copy-academic")}}" class="module-link mt-0">
                                                Clone Academics To Current Session
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                @can('class-schedule-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-wrench custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Class Schedule</span>
                                            </div>
                                            <a href="{{route("class-schedule-new")}}" class="module-link">
                                                Class Schedules
                                            </a>
                                            <a href="{{route("class-time-table")}}" class="module-link mt-0">
                                                Class Time Table
                                            </a>
                                            <a href="{{route("class-time-table-student")}}" class="module-link mt-0">
                                                All Class Time Table
                                            </a>
                                            <a href="{{route("class-time-table-teacher")}}" class="module-link mt-0">
                                                All Teacher Time Table
                                            </a>

                                            <a href="{{route("class-schedule-copy")}}" class="module-link mt-0">
                                               Copy Teacher Schedule
                                            </a>
                                        </div>
                                    </div>
                                @endcan

                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-check-square-o custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Attendance</span>
                                            </div>
                                            @can('attendance-write')
                                                <a href="{{route("attendance-status",['student'])}}" class="module-link">
                                                    Student Settings
                                                </a>
                                            @endcan
                                            @can('attendance-student')
                                            <a href="{{route("attendance-manage")}}" class="module-link mt-0">
                                                Student Attendance
                                            </a>
                                            @endcan
                                            @can('attendance-write')
                                                <a href="{{route("attendance-dashboard")}}" class="module-link mt-0">
                                                    Attendance Dashboard In/Out
                                                </a>
                                            @endcan
                                            @can('attendance-write')
                                                <a href="{{route("attendance-dashboard-new")}}" class="module-link mt-0">
                                                    Attendance Dashboard Range
                                                </a>
                                                <a href="{{route("attendance-dashboard-new-status")}}" class="module-link mt-0">
                                                    Attendance Dashboard Range status
                                                </a>
                                            @endcan
                                            @can('attendance-write')
                                                <a href="{{route("attendance-dashboard-single-user")}}" class="module-link mt-0">
                                                    Attendance Dashboard Single User
                                                </a>
                                            @endcan
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="zmdi zmdi-assignment custom-icon"></i>
                                                <span class="custom-head">Assessment & Gradings</span>
                                            </div>

                                            <a href="{{route("gradings")}}" class="module-link">
                                                Assessment & Gradings
                                            </a>
                                            @can("grade-book-entry")
                                                <a href="{{route("section-grade-book")}}" class="module-link mt-0">
                                                    Class-Section Grade Book
                                                </a>
                                                <a href="{{route("section-grade-book-new")}}" class="module-link mt-0">
                                                    Class-Section Grade Book New
                                                </a>
                                                <a href="{{route("grade-book-status")}}" class="module-link mt-0">
                                                    Assessments status
                                                </a>
                                                <a href="{{route("grade-book-comparison")}}" class="module-link mt-0">
                                                    Student Term Comparison
                                                </a>
                                                @can('super-admin')
                                                    <a href="{{route("copy-gradings")}}" class="module-link mt-0">
                                                        Copy Gradings
                                                    </a>
                                                @endcan
                                                <a href="{{route("grade-book-remark")}}" class="module-link mt-0">
                                                    Remarks
                                                </a>
                                            @endcan
                                            {{--<a href="{{route("eg-page")}}" class="module-link mt-0">
                                                dummy
                                            </a>--}}
                                        </div>
                                    </div>
{{--                                @can("assessments-read")--}}
                                    <div class="col-3">
                                        {{--@can("academics")--}}
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="mdi mdi-apple-keyboard-command custom-icon"></i>
                                                <span class="custom-head">LMS</span>
                                            </div>
                                            @can("lms-read")
                                                <a href="{{route("lms-dashboard")}}" class="module-link">
                                                    LMS Dashboard
                                                </a>
                                            @endcan
                                            @can("big-blue-button-link")
                                                <a href="{{route("section-links")}}" class="module-link mt-0">
                                                    Big Blue Button Link
                                                </a>
                                            @endcan
                                        </div>
                                        {{--@endcan--}}
                                    </div>
{{--                                @endcan--}}
                                @can('academic-session-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-graduation-cap custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Promotion & Graduation</span>
                                            </div>
                                            <a href="{{route("academic-session")}}" class="module-link">
                                                Academic Session
                                            </a>
                                        </div>
                                    </div>
                                @endcan
                                <div class="col-3">
                                    <div class="d-flex flex-column">
                                        <div style="font-size: 20px">
                                            <i class="fa fa-clipboard custom-icon" aria-hidden="true"></i>
                                            <span class="custom-head">Examination</span>
                                        </div>
                                        @can('exam-write')
                                            <a href="{{route("exam-plan")}}" class="module-link">
                                                Examination
                                            </a>
                                        @else
                                            @can('exam-read')
                                                <a href="" class="module-link">
                                                    Examination
                                                </a>
                                            @endcan
                                        @endcan
                                    </div>
                                </div>
                                @can("custom-template-write")
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-clipboard custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Custom Templates</span>
                                            </div>
                                            <a href="{{route("custom-templates")}}" class="module-link">
                                                Templates
                                            </a>
                                            {{--<a href="{{route("transcript")}}" class="module-link mt-0">Transcripts</a>--}}
                                        </div>
                                    </div>
                                @endcan
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-certificate custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Badges</span>
                                            </div>
                                            <a href="{{route("badges-index",['badges'])}}" class="module-link">
                                                Badges
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-certificate custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Certificates</span>
                                            </div>
                                            <a href="{{route("badges-index",['certificate'])}}" class="module-link">
                                                Certificates
                                            </a>
                                        </div>
                                    </div>

                                    {{--<div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-certificate custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Marksheet</span>
                                            </div>
                                            <a href="{{route("marksheet-1")}}" class="module-link">
                                                Marksheet 1
                                            </a>
                                            <a href="{{route("marksheet-2")}}" class="module-link">
                                                Marksheet 2
                                            </a>
                                            <a href="{{route("marksheet-3")}}" class="module-link">
                                                Marksheet 3
                                            </a>
                                            <a href="{{route("marksheet-4")}}" class="module-link">
                                                Marksheet 4
                                            </a>
                                        </div>
                                    </div>--}}
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="mega-menu-administration1" role="tabpanel" aria-expanded="false">
                        <div class="p-15">
                            <div class="row gx-4 gy-4">
                                @can('asset-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-archive custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Asset</span>
                                            </div>
                                            <a href="{{route("asset-location-category")}}" class="module-link"> Category & Location </a>
                                            <a href="{{route("vendor")}}" class="module-link mt-0"> Vendor </a>
                                            <a href="{{route("view-assets")}}" class="module-link mt-0"> Assets </a>
                                            <a href="{{route("asset-purchase")}}" class="module-link mt-0"> Asset Purchase </a>
                                            <a href="{{route("asset-assignment")}}" class="module-link mt-0"> Asset Assignment </a>
                                            @can('asset-read')
                                            @endcan
                                        </div>
                                    </div>
                                @endcan
                                @can('school-structure-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-bank custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">School Structure</span>
                                            </div>
                                            <a href="{{route("school-structure")}}" class="module-link">
                                                School Structure
                                            </a>
                                            <a href="{{route("school-structure-blocks")}}" class="module-link mt-0">
                                                School Structure UI
                                            </a>
                                        </div>
                                    </div>
                                @endcan

                                        <div class="col-3">
                                            <div class="d-flex flex-column">

                                                <div style="font-size: 20px">
                                                    <i class="fa fa-group custom-icon" aria-hidden="true"></i>
                                                    <span class="custom-head">Teacher/Staff Attendance</span>
                                                </div>
                                                @can('attendance-write')
                                                    @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a href="{{route("attendance-status",["teacher"])}}" class="module-link"> Teacher Setting </a>
                                                    @endif
                                                @endcan
                                                @can('attendance-teacher')
                                                    <a href="{{route("attendance-manage-teacher")}}" class="module-link mt-0"> Teacher Attendance </a>
                                                @endcan
                                                @can('attendance-write')
                                                    @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a href="{{route("attendance-status",["staff"])}}" class="module-link mt-0"> Staff Setting </a>
                                                    @endif
                                                @endcan
                                                @can('attendance-staff')
                                                    @if(!in_array('attendance-staff', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a href="{{route("attendance-manage-staff")}}" class="module-link mt-0"> Staff Attendance </a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>

                                <div class="col-3">
                                    <div class="d-flex flex-column">
                                        <div style="font-size: 20px">
                                            <i class="fa fa-user custom-icon" aria-hidden="true"></i>
                                            <span class="custom-head">Visitor</span>
                                        </div>
                                        @can('visitor-write')
                                            <a href="{{route("manage-visitor")}}" class="module-link"> Manage Visitor </a>
                                        @endcan
                                        @can('postal-write')
                                            <a href="{{route("manage-postal")}}" class="module-link mt-0"> Postal </a>
                                        @endcan
                                        @can('enquiry-write')
                                            <a href="{{route("manage-enquiry")}}" class="module-link mt-0"> Enquiry </a>
                                        @endcan
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="d-flex flex-column">
                                        <div style="font-size: 20px">
                                            <i class="fa fa-building custom-icon" aria-hidden="true"></i>
                                            <span class="custom-head">Hostel</span>
                                        </div>
                                        <a href="{{route("hostel")}}" class="module-link">
                                            Hostel
                                        </a>
                                        @php
                                            $wardens = \App\models\Hostel\HostelWardenAllocation::where(['warden_id' => Auth::user()->user_id])->count();
        $warden = \App\models\Hostel\HostelWardenAllocation::where(['warden_id' => Auth::user()->user_id])->first();
        $Hostel = \App\models\Hostel\Hostel::where(['status' => 'active'])->first();
        $Hostels = \App\models\Hostel\Hostel::where(['status' => 'active'])->count();
                                        @endphp
                                        @if($wardens > 1)
                                            <a href="{{route("hostel-attendance")}}" class="module-link mt-0">
                                                Hostel Attendance
                                            </a>
                                        @else
                                            @if($warden)
                                                <a href="{{route('student-hostel-attendance',[$warden->type_id])}}" class="module-link mt-0" >Hostel Attendance</a>
                                            @else
                                                @can('hostel-write')
                                                    @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        @if($Hostels > 1)
                                                            <a href="{{route("hostel-attendance")}}" class="module-link mt-0">Hostel Attendance</a>
                                                        @else
                                                            @if($Hostel)
                                                                <a href="{{route('student-hostel-attendance',[$Hostel->id])}}" class="module-link mt-0" >Hostel Attendance</a>
                                                            @endif
                                                        @endif
                                                    @endif
                                                @endcan
                                            @endif
                                        @endif

                                    </div>
                                </div>
                                @can('transport-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-bus custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Transport</span>
                                            </div>
                                            <a href="{{route("driver")}}" class="module-link"> Transport Management </a>
                                            <a href="{{route("student-bus-stoppage")}}" class="module-link mt-0"> User Management </a>{{--    <a href="{{route("driver")}}" class="module-link"> Manage Driver </a>
                                            <a href="{{route("road-routes")}}" class="module-link mt-0"> Routes </a>
                                            <a href="{{route("vehicles")}}" class="module-link mt-0"> Vechicles </a>
                                            <a href="{{route("student-bus-stoppage")}}" class="module-link mt-0"> Assign Student Stoppage </a>
                                            <a href="{{route("student-bus-allocation")}}" class="module-link mt-0"> Allocate Bus </a>
                                            <a href="{{route("pay-bus-fare")}}" class="module-link mt-0"> Pay Bus Fare </a>--}}

                                            @can('transport-read')

                                            @endcan
                                        </div>
                                    </div>
                                @endcan

                                @can('import-export-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-exchange custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Import/Export</span>
                                            </div>
                                            @can('import-export-write')
                                                <a href="{{route("im-ex-settings")}}" class="module-link"> Import/Export Management </a>
                                            @endcan
                                            {{--@can('import-export-write')
                                                <a href="{{route("export")}}" class="module-link mt-0"> Export </a>
                                            @endcan
                                            @can('import-export-write')
                                                <a href="{{route("import")}}" class="module-link mt-0"> Import </a>
                                            @endcan
                                            @can('import-export-write')
                                                <a href="{{route("partial-import")}}" class="module-link mt-0"> Partial Import </a>
                                            @endcan--}}
                                        </div>
                                    </div>
                                @endcan
                                @can('report-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-bar-chart custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Report</span>
                                            </div>
                                            <a href="{{route("reports")}}" class="module-link">
                                                Reports
                                            </a>
                                            <a href="{{route("academic-reports")}}" class="module-link">
                                                Academic Report
                                            </a>

                                            @can('report-read')

                                            @endcan
                                        </div>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="mega-menu-users1" role="tabpanel" aria-expanded="false">
                        @php $check    =   false; @endphp
                        @can("users-read")
                            @if(!in_array('users-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                @php $check    =   true; @endphp
                            @endif
                        @endcan
                        @if($check)
                            <div class="p-15">
                                <div class="row gx-4 gy-4">
                                    @can("student-applications-read")
                                        @if(!in_array('student-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <div class="d-flex flex-column">
                                                    <div style="font-size: 20px">
                                                        <i class="fa fa-group custom-icon" aria-hidden="true"></i>
                                                        <span class="custom-head" >Student</span>
                                                    </div>
                                                    @can("student-applications-read")
                                                        @if(!in_array('student-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a href="{{route("Admission-Applications")}}" class="module-link">Enrolled Records</a>
                                                            {{--<a href="{{route("Admission-Applications_new")}}" class="module-link mt-0">Enrolled Records New</a>--}}
                                                        @endif
                                                    @endcan
                                                    {{--@can("student-dynamic-form-write")
                                                        @if(!in_array('student-dynamic-form-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                                    @role('super_admin')
                                                        <a href="{{route("Student-dynamic-fields")}}" class="module-link mt-0">Student Customize Form</a>
                                                    @endrole
                                                        {{--@endif
                                                    @endcan--}}

                                                    <a href="{{route("All-Elective-Subject-Allocation")}}" class="module-link mt-0">Elective Subject Allocation</a>
                                                    <a href="{{route("student-wizard")}}" class="module-link mt-0">Student Wizard Form</a>
                                                    <a href="{{route("student-marksheet")}}" class="module-link mt-0">Student Marksheet</a>
                                                    @php
                                                        $current_session  =   App\models\AcademicProcess\AcademicSession::findOrFail(Session::get('acc_session'));
                                                        $allSessions  =   App\models\AcademicProcess\AcademicSession::whereDate('end_date','>',\Carbon\Carbon::parse($current_session->start_date))->get();
                                                    @endphp
{{--                                                    {{$current_session}}--{{$allSessions}}--}}
                                                    @can("student-dynamic-form-read")
                                                        @if(!in_array('student-dynamic-form-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            @foreach($allSessions as $sess)
{{--                                                                {{count($allSessions)}}--}}

{{--                                                                {{\Carbon\Carbon::now()}}--{{\Carbon\Carbon::parse($sess->end_date)}}--{{\Carbon\Carbon::parse($sess->start_date)}}--}}
                                                                @if(Session::get('acc_session')==$sess->id) <a href="{{route("Display-Student-Form",[$sess->id])}}" class="module-link mt-0" style="/*border: 1px solid blue*/">Enrollment Form {{$sess->session_name}}<sup><b style="color: blue; font-size: 13px">current</b></sup></a>
                                                                <a href="{{route("promote-student-prev",[$sess->id])}}" class="module-link mt-0"> Promote To {{$sess->session_name}} <sup><b style="color: blue; font-size: 12px">Current</b></sup></a>
                                                                @else

                                                                        <a href="{{route("Display-Student-Form",[$sess->id])}}" class="module-link mt-0">Enrollment Form {{$sess->session_name}} <sup><b style="color: red; font-size: 12px">Upcomming</b></sup></a>
                                                                        <a href="{{route("promote-student",[$sess->id])}}" class="module-link mt-0"> Promote To {{$sess->session_name}} <sup><b style="color: red; font-size: 12px">Upcomming</b></sup></a>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endcan
                                                    @can("unlink-student")
                                                    <a href="{{route("unlink-student-view")}}" class="module-link mt-0">Unlink Student</a>
                                                    @endcan
                                                    @can("leave-student")
                                                        @if(!in_array('leave-student', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a href="{{route("student-leave")}}" class="module-link mt-0">Student Leave</a>
                                                        @endif
                                                    @endcan

                                                </div>
                                            </div>

                                        @endif
                                    @endcan
                                    @can("teacher-read")
                                        @if(!in_array('teacher-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <div class="d-flex flex-column">
                                                    <div style="font-size: 20px">
                                                        <i class="mdi mdi-account-multiple custom-icon"></i>
                                                        <span class="custom-head">Teacher</span>
                                                    </div>

                                                    <a href="{{route("Teacher-Applications")}}" class="module-link">Enrolled Records</a>
                                                    @if(auth()->user()->user_type==="teacher")

                                                        <a class="module-link mt-0" href="{{route("detail-teacher",auth()->user()->user_id)}}">My Details</a>
                                                    @endif

                                                    @role('super_admin')
                                                    <a href="{{route("Teacher-dynamic-fields")}}" class="module-link mt-0">Teacher Customize Form</a>
                                                    @endrole
                                                    @can("teacher-write")
                                                        @if(!in_array('teacher-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a href="{{route("Display-Teacher-Form")}}" class="module-link mt-0">Enrollment Form</a>
                                                        @endif
                                                    @endcan
                                                    {{--<a href="{{route('Teacher-Subject-Allocation')}}" class="module-link mt-0"> Subject Allocation</a>--}}
                                                    <a href="{{route('Teacher-Subject-Allocation-New')}}" class="module-link mt-0"> Subject Allocation</a>
                                                </div>
                                            </div>
                                        @endif
                                    @endcan
                                    @can("staff-read")
                                        @if(!in_array('staff-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <div class="d-flex flex-column">
                                                    <div style="font-size: 20px">
                                                        <i class="mdi mdi-account-settings custom-icon"></i>
                                                        <span class="custom-head">Staff</span>
                                                    </div>
                                                    @can("staff-read")
                                                        @if(!in_array('staff-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a href="{{route("staff-applications")}}" class="module-link">Enrolled Records</a>
                                                        @endif
                                                    @endcan
                                                    @if(auth()->user()->user_type==="staff")
                                                        <a class="module-link mt-0" href="{{route("detail-staff",auth()->user()->user_id)}}">My Details</a>
                                                    @endif
                                                    @role('super_admin')
                                                        <a href="{{route("staff-dynamic-fields")}}" class="module-link mt-0">Staff Customize Form</a>
                                                    @endrole
                                                    @can("staff-write")
                                                        @if(!in_array('staff-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a href="{{route("display-staff-form")}}" class="module-link mt-0">Enrollment Form</a>
                                                        @endif
                                                    @endcan
                                                    <a href="{{route("user-category")}}" class="module-link mt-0">User Category</a>
                                                </div>
                                            </div>
                                        @endif
                                    @endcan
                                    @can("pre-admission-applications-read")
                                        @if(!in_array('pre-admission-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <div class="d-flex flex-column">
                                                    <div style="font-size: 20px">
                                                        <i class="fa fa-address-card custom-icon" aria-hidden="true"></i>
                                                        <span class="custom-head">Pre-Admission</span>
                                                    </div>
                                                    @can("pre-admission-applications-write")
                                                        @if(!in_array('pre-admission-applications-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a href="{{route('pre-admission-form')}}" class="module-link"> Create Admission </a>
                                                        @endif
                                                    @endcan
                                                    @can("pre-admission-applications-read")
                                                        @if(!in_array('pre-admission-applications-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a href="{{route('Pre-Admission-Applications')}}" class="module-link mt-0"> Submitted Applicants </a>
                                                        @endif
                                                    @endcan
                                                    @can("pre-admission-applications-write")
                                                        @if(!in_array('pre-admission-applications-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a href="{{route('Pre-Admission-Dynamic-Fields')}}" class="module-link mt-0">  Admission Customize Form </a>
                                                            <a href="{{route('Display-Pre-Admission')}}" class="module-link mt-0"> Preview Form </a>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>
                                        @endif
                                    @endcan
                                   {{-- @can("id-card-write")
                                        @if(!in_array('id-card-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <div class="d-flex flex-column">
                                                    <div style="font-size: 20px">
                                                        <i class="fa fa-id-card custom-icon" aria-hidden="true"></i>
                                                        <span class="custom-head">ID Card</span>
                                                    </div>
                                                    <a href="{{route("all-id-templates")}}" class="module-link"> All templates </a>
                                                </div>
                                            </div>
                                        @endif
                                    @endcan--}}
                                    @can("parent-write")
                                        @if(!in_array('parent-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-3">
                                                <div class="d-flex flex-column">
                                                    <div style="font-size: 20px">
                                                        <i class="fa fa-user-secret custom-icon" aria-hidden="true"></i>
                                                        <span class="custom-head">Parents</span>
                                                    </div>
                                                    <a href="{{route("manage-parents")}}" class="module-link"> View Parents </a>
                                                </div>
                                            </div>
                                        @endif
                                    @endcan
                                    @role("super_admin")
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-address-card custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">User Group</span>
                                            </div>
                                            <a href="{{route("user-group")}}" class="module-link">
                                                Group
                                            </a>
                                            <a href="{{route("compress-images-student")}}" class="module-link">
                                                Compress Students Photos
                                            </a>
                                            <a href="{{route("compress-images-teacher")}}" class="module-link">
                                                Compress Teachers Photos
                                            </a>
                                            <a href="{{route("compress-images-staff")}}" class="module-link">
                                                Compress Staffs Photos
                                            </a>
                                        </div>
                                    </div>
                                    @endrole
                                        <div class="col-3">
                                            <div class="d-flex flex-column">
                                                <div style="font-size: 20px">
                                                    <i class="fa fa-address-card custom-icon" aria-hidden="true"></i>
                                                    <span class="custom-head">Certificates</span>
                                                </div>
                                                <a href="{{route("transfer-certificate")}}" class="link-color">
                                                    Transfer Certificate
                                                </a>
                                                {{--<a href="{{route("all-id-templates-certificates")}}" class="link-color">
                                                    Transfer Certificate Template
                                                </a>--}}
                                            </div>
                                        </div>
                                </div>
                            </div>
                        @endif
                        @guest
                        @else

                            @if(auth()->user()->user_type==="student")
                                <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                                    <div class="dd-inner">
                                        <ul class="column">
                                            <li><h3>Classes & Sections</h3></li>
                                            <li><a href="{{route("allDept")}}">Classes & Sections</a></li>
                                        </ul>
                                        <ul class="column">
                                            <li><h3>Student</h3></li>
                                            <li><a href="{{route("student-home",auth()->user()->user_id)}}">My Details</a></li>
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
                                                <li><a href="{{route("hostel-room-type")}}">Hostel & Room Type</a></li>
                                                <li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                                                <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                                                <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>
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
                           {{-- @if(auth()->user()->user_type==="teacher")
                                <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                                    <div class="dd-inner">
                                        --}}{{--<ul class="column">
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
                                        </ul>--}}{{--
                                        <ul class="column">
                                            <li><h3>Teacher</h3></li>
                                            <li><a href="{{route("detail-teacher",auth()->user()->user_id)}}">My Details</a></li>
                                            --}}{{--@can('teacher-write')
                                                <li><a href="{{route("Teacher-Applications")}}">Applications</a></li>
                                                <li><a href="{{route("Teacher-dynamic-fields")}}">Teacher Dynamic form fields</a></li>
                                                <li><a href="{{route("Display-Teacher-Form")}}">Form</a></li>
                                            @endcan
                                            <li><a href="{{route("Teacher-Subject-Allocation-Display")}}">Subject Allocation</a></li>--}}{{--
                                        </ul>
                                        --}}{{--<ul class="column">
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
                                        </ul>--}}{{--

                                    </div>
                                    --}}{{--<div class="dd-inner">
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
                                            <li><a href="{{route("hostel-room-type")}}">Hostel & Room Type</a></li>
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
                                            --}}{{----}}{{--<li><a href="{{route("id-template")}}">Template</a></li>--}}{{----}}{{--
                                        </ul>

                                    </div>--}}{{--
                                </div>
                            @endif--}}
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
                                            <li><a href="{{route("hostel-room-type")}}">Hostel & Room Type</a></li>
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
                           {{-- @if(auth()->user()->user_type==="staff")
                                <div class="dropdown" style="z-index: 2; transition: none 0s ease 0s; height: auto; top: 46px; margin-top: -1.1px;">
                                    <div class="dd-inner">
                                        --}}{{--@can('dept-read')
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
                                        @endcan--}}{{--

                                        <ul class="column">
                                            <li><h3>Staff</h3></li>
                                            <li><a href="{{route("detail-staff",auth()->user()->user_id)}}">My Details</a></li>
                                            --}}{{--@can('staff-read')
                                                <li><a href="{{route("staff-applications")}}">Applications</a></li>
                                                <li><a href="{{route("staff-dynamic-fields")}}">Staff Dynamic Form Fields</a></li>
                                                <li><a href="{{route("display-staff-form")}}">Form</a></li>
                                            @endcan--}}{{--
                                        </ul>
--}}{{--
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
                                        @endcan--}}{{--
                                    </div>
                                    --}}{{--<div class="dd-inner">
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
                                                <li><a href="{{route("hostel-room-type")}}">Hostel & Room Type</a></li>
                                                <li><a href="{{route("hostel-room")}}">Hostel Room</a></li>
                                                <li><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation</a></li>
                                                <li><a href="{{route("hostel-warden")}}">Hostel Warden</a></li>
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
                                                <li><a href="{{route("get-account")}}">Account</a></li>
                                                <li><a href="{{route("get-fees")}}">Fees</a></li>
                                                <li><a href="{{route("get-fees-type")}}">Fees Type</a></li>
                                            </ul>
                                        @endcan
                                        @can('id-card-read')
                                            <ul class="column">
                                                <li><h3>ID Card</h3></li>
                                                <li><a href="{{route("all-id-templates")}}">All Templates</a></li>
                                                --}}{{----}}{{--<li><a href="{{route("id-template")}}">Template</a></li>--}}{{----}}{{--
                                            </ul>
                                        @endcan

                                    </div>--}}{{--
                                </div>
                            @endif--}}
                        @endguest
                    </div>
                    <div class="tab-pane" id="mega-menu-communication1" role="tabpanel" aria-expanded="false">
                        <div class="p-15">
                            <div class="row gx-4 gy-4">
                                @can('messaging-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-envelope custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Announcement</span>
                                            </div>
                                            <a href="{{route("sms-logs")}}" class="module-link">Notification Panel</a>
                                            <a href="{{route("birthday-notification")}}" class="module-link mt-0">Birthday Notification</a>
                                        </div>
                                    </div>
                                @endcan

                                @can('notice-read')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="zmdi zmdi-assignment custom-icon"></i>
                                                <span class="custom-head">Notice Board</span>
                                            </div>
                                            @can('notice-read')
                                                <a href="{{route("view-notices")}}" class="module-link">Notice</a>
                                            @endcan
                                        </div>
                                    </div>
                                @endcan
                                @can('event-read')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-calendar custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Event</span>
                                            </div>
                                            <a href="{{route("events")}}" class="module-link">Manage Events</a>
                                            <a href="{{route("event-calendar")}}" class="module-link">Events Calendar</a>
                                        </div>
                                    </div>
                                @endcan
                                <div class="col-3">
                                    <div class="d-flex flex-column">
                                        <div style="font-size: 20px">
                                            <i class="zmdi zmdi-receipt custom-icon"></i>
                                            <span class="custom-head">Activities</span>
                                        </div>
                                        @can('student-activity-write')
                                            <a href="" class="module-link">
                                                Student Activities
                                            </a>
                                        @elsecan('student-activity-read')
                                            <a href="" class="module-link mt-0">
                                                Activities
                                            </a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="mega-menu-finance1" role="tabpanel" aria-expanded="false">
                        <div class="p-15">
                            <div class="row gx-4 gy-4">
                                {{--@can('finance-write')
                                    @if(!in_array('finance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                        <div class="col-3">
                                            <div class="d-flex flex-column">
                                                <div style="font-size: 20px">
                                                    <i class="fa fa-inr custom-icon" aria-hidden="true"></i>
                                                    <span class="custom-head">Finance & Fees</span>
                                                </div>
                                                @can("collect-fees")
                                                    @if(!in_array('collect-fees', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a href="{{route("finance-dashboard")}}" class="module-link">Dashboard</a>
                                                    @endif
                                                @endcan
                                                @can("finance-dashboard")
                                                    @if(!in_array('finance-dashboard', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a href="{{route("get-fees")}}" class="module-link mt-0">Fees</a>
                                                    @endif
                                                @endcan
                                                @can("collect-fees")
                                                    @if(!in_array('collect-fees', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a href="{{route("collect-fees")}}" class="module-link mt-0">Collect Fees(Current Session)</a>
                                                        <a href="{{route("collect-fees-new")}}" class="module-link mt-0">Collect Fees (Next Session)</a>
                                                    @endif
                                                @endcan

                                                <a href="{{route("reconciliation")}}" class="module-link mt-0">Reconciliation</a>

                                                @can("verify-reconciliation")
                                                    @if(!in_array('verify-reconciliation', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a href="{{route("verify-reconciliation")}}" class="module-link mt-0">Verify Reconciliation</a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>
                                            {{--@endif
                                        @endcan--}}
                                        <div class="col-3">
                                            <div class="d-flex flex-column">
                                                <div style="font-size: 20px">
                                                    <i class="fa fa-wrench custom-icon" aria-hidden="true"></i>
                                                    <span class="custom-head">HRMS</span>
                                                </div>
                                                <a href="{{route("leave",["/"])}}" class="module-link">Leave</a>
                                                @can('payrol-write')
                                                    @if(!in_array('payrol-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a href="{{route("payroll",["/"])}}" class="module-link mt-0">Payroll</a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <div class="tab-pane" id="mega-menu-others1" role="tabpanel" aria-expanded="false">
                        <div class="p-15">

                            <div class="row gx-4 gy-4">
                                @can('training-placement-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-id-badge custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Training & Placement</span>
                                            </div>
                                            <a href="{{route('get-training')}}" class="module-link">Manage Training</a>
                                            <a href="{{route('all-training')}}" class="module-link mt-0">Training</a>
                                            <a href="{{route('get-build-training-questionaire')}}" class="module-link mt-0">Training Questionaire</a>
                                            <a href="{{route('get-manage-placement')}}" class="module-link mt-0">Manage Placement</a>
                                            <a href="{{route('get-job-post')}}" class="module-link mt-0">Job Posts</a>
                                        </div>
                                    </div>
                                @endcan
                                @can('cafeteria-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-coffee custom-icon"></i>
                                                <span class="custom-head">Cafeteria</span>
                                            </div>
                                            <a href="{{route("cafe-manage")}}" class="module-link">Manage Cafeteria</a>
                                            <a href="{{route("list-cafeteria-menu")}}" class="module-link mt-0">Manage Today's Menu</a>
                                            <a href="{{route("display-cafe")}}" class="module-link mt-0">Menu</a>
                                            <a href="{{route("my-orders")}}" class="module-link mt-0">My Orders</a>
                                            <a href="{{route("all-orders")}}" class="module-link mt-0">Manage Orders</a>
                                        </div>
                                    </div>
                                @endcan
                                @can('complain-write')
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="mdi mdi-account-alert custom-icon"></i>
                                                <span class="custom-head">Complaint Management</span>
                                            </div>
                                            @can('super-admin')
                                                <a href="{{route("all-complain")}}" class="module-link">All Complains</a>
                                            @endcan
                                            <a href="{{route("my-complain")}}" class="module-link mt-0">My Complain</a>
                                            <a href="{{route("assign-complain")}}" class="module-link mt-0">Assign Complains</a>
                                            <a href="{{route("complain-manager")}}" class="module-link mt-0">Complain Manager</a>
                                            <a href="{{route("complain-category")}}" class="module-link mt-0">Complain Category</a>
                                        </div>
                                    </div>
                                @endcan
                                @can("library-write")
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-book custom-icon" aria-hidden="true"></i>
                                                <span class="custom-head">Library</span>
                                            </div>

                                            @if(!in_array('library-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <a href="{{ route('view.library.settings')}}" class="module-link">Library Settings</a>
                                                <a href="{{route("all-publisher-get")}}" class="module-link mt-0">Book Management</a>
                                                {{--<a href="{{route("all-publisher-get")}}" class="module-link mt-0">Manage Publisher</a>
                                                <a href="{{route("all-author-get")}}" class="module-link mt-0">Manage Author</a>
                                                <a href="{{route("all-book-category-get")}}" class="module-link mt-0">Book Category</a>
                                                <a href="{{ route("view.all.book.list") }}" class="module-link mt-0">Manage Book</a>--}}
                                                <a href="{{route("view.book.stocks")}}" class="module-link mt-0">Book Stock Management</a>
                                                <a href="{{route("view.library.member.list")}}" class="module-link mt-0">Library Members</a>
                                                <a href="{{route("view.book.issue")}}" class="module-link mt-0">Transaction</a>
                                                <a href="{{route("view.book.damaged")}}" class="module-link mt-0">Damaged Book</a>
                                                {{--<a href="{{route("view.book.issue")}}" class="module-link mt-0">Book Issue</a>
                                                <a href="{{route("view.book.return")}}" class="module-link mt-0">Book Return</a>
                                                <a href="{{route("view.book.request")}}" class="module-link mt-0">Book Request</a>--}}
                                            @endif
                                        </div>
                                    </div>
                                @endcan
                                @can("user-update-password")
                                    @if(!in_array('user-update-password', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <div class="col-3">
                                            <div class="d-flex flex-column">
                                                <div style="font-size: 20px">
                                                    <i class="fa fa-key" aria-hidden="true"></i>
                                                    <span class="custom-head">Update Password</span>
                                                </div>
                                                <a href="{{ route('update-user-password-get')}}" class="module-link">Update Password</a>
                                            </div>
                                        </div>
                                    @endif
                                @endcan
                                    <div class="col-3">
                                        <div class="d-flex flex-column">
                                            <div style="font-size: 20px">
                                                <i class="fa fa-book" aria-hidden="true"></i>
                                                <span class="custom-head">RFID</span>
                                            </div>
                                            @can("rfid-write")
                                                @if(!in_array('rfid-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a href="{{ route('rfid-update')}}" class="module-link">RFID</a>
                                                @endif
                                            @endcan
                                            @can('roles-permissions-read')
                                            <a href="{{ route('rfid-report')}}" class="module-link mt-0">RFID Report</a>
                                            @endcan
                                            <a href="{{ route('rfid-report-single')}}" class="module-link mt-0">RFID Report Single</a>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.box-body -->
    </div>
</div>




<!--
<div class="col-2 bg-dark">
    <div class="d-flex flex-column text-center">
        <div>
            <a class="btn btn-sm btn-circle waves-effect waves-light btn-success-light full-screen">
                <i data-feather="book-open"></i>
            </a>
        </div>
        <div>
            <b>
                <h5>Academic <i data-feather="chevron-right"></i></h5>
            </b>
            <ul>
                <li>Academic</li>
            </ul>
        </div>
    </div>
</div> -->

@extends('layouts_new.master')
@section('title')
    Academics
@endsection
@section('custom-css')

    <style>
        .modal{
            margin-top: 1%;
            padding: 20px;
            width: 100%;
        }
        /*.form-control{
            width: max-content;
        }*/
        .tableFixHead          { overflow: auto; height: 100px; }
        .tableFixHead thead th { position: sticky; top: 0; z-index: 1; }

        /* Just common table stuff. Really. */
     /*   table  { border-collapse: collapse; width: 100%; }
        th, td { padding: 8px 16px; }
        th     { background:#eee; }   */


         </style>
    <style type="text/css" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.bootstrap4.min.css"></style>
@endsection

@section('main-content')
    <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
    <div class="row">
        <div class="col-7">
        <div class="author-thumb" style="float: left; margin-right: 10px;">
            <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
        </div>
                <div class="author-content" >
                    <a href="javascript:void(0);" class="h3 author-name">Academic</a>
                    <div class="country">INFOTUTE |  School Management System</div>
                </div>

        </div>
        <div class="col-5">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Academic</a></li>
                <li class="breadcrumb-item active" aria-current="page">Academic</li>
            </ol>
        </nav>
            </div>
    </div>
        </div>
    </div>
  {{--  <div class="row justify-content-between">
        <div class="col-auto">
            <h4 class="page-title"></h4>
        </div>
        <div class="col-auto">
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Academic</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Academic</li>
                </ol>
            </nav>
        </div>
    </div>--}}

    <div class="box">
        <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
            <!-- Nav tabs -->
            <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                @if(Session::get('acc_structure')->inst_academic_department=="true")
                <li class="nav-item"> <a href="#navpills-1" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="glyphicon glyphicon-book" aria-hidden="true"></i>Departments</a></li>
                @endif
                <li class="nav-item"><a href="#navpills-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false">
                        <i class="glyphicon glyphicon-book" aria-hidden="true"></i>Subjects</a></li>
                    @if(Session::get('acc_structure')->inst_academic_course=="true")
                <li class="nav-item"> <a href="#navpills-3" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="fa fa-book" aria-hidden="true"></i>Courses</a> </li>
                    @endif
                    @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                        <li class="nav-item"> <a href="#navpills-4" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="fa fa-book" aria-hidden="true"></i>Specializations</a> </li>
                    @endif
                    <li class="nav-item"><a href="#navpills-5" class="nav-link active" data-bs-toggle="tab" aria-expanded="false"><i class="ti ti-pencil" aria-hidden="true"></i>Class/Sem/Year</a> </li>
                    <li class="nav-item"><a href="#navpills-cat" class="nav-link" data-bs-toggle="tab" aria-expanded="false"><i class="ti ti-pencil" aria-hidden="true"></i>Category</a> </li>
            </ul>
        </div>

        <div class="box-body pt-2">
            <!-- Tab panes -->
            <div class="tab-content">
                <div id="navpills-1" class="tab-pane">
                    {{-- Dept starts--}}
                    @if(Session::get('acc_structure')->inst_academic_department=="true")

                                    {{-- <div class="card">--}}
                    <div class="box">
                        <div class="box-header without-border pt-0">
                            <div class="row mt-0">
                            <div class="col-6">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalDepartment">
                                <i class="fs-6" data-feather="plus"></i>
                                <div class="d-inline pt-1">New Department</div>
                            </button>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalDepartmentSession">
                                <i class="fs-6" data-feather="plus"></i>
                                <div class="d-inline pt-1">Session's Departments</div>
                            </button>
                            </div>
                            <div class="col-4">
                                <div  class="waves-effect">
                                    <div class="row mt-0">
                                        <div class="col b-r text-center" >
                                            <h4 class="font-light">{{$department}}</h4>
                                            <h6>Department</h6></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2">
                            <div class="box-controls pull-right">
                                <label class="switch switch-border switch-success mt-2 p-1">
                                    <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                    <span class="switch-indicator"></span>
                                    <span class="switch-description"></span>
                                </label>
                                <span class="margin-adjustment me-1">Edit Data</span>
                            </div>
                            </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="departmentTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th class="wd-15p">Sl No.</th>
                                    <th class="wd-15p">Department Name</th>
                                    <th class="wd-15p">Department HOD</th>
                                    <th class="wd-15p">Code</th>
                                    <th class="wd-20p">Action</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @php $sl=0; @endphp
                                @foreach($allDept as $dept)
                                    @foreach($sessionDept as $singleSessDept)
                                        @if($dept->id==$singleSessDept->department_id)
                                            @php $sl++; @endphp
                                            <tr id="dept{{$dept->id}}">
                                                <td>{{ $sl }}</td>
                                                <td>
                                                    <span hidden>{{$dept->name}}</span>
                                                    <input type="text" name="" class="form-control clsEnable field field-disabled" value='{{$dept->name}}' disabled data-dept-id="{{ $dept->id }}"   onblur="updateDepartmentName(this,'name')">
                                                </td>
                                                <td>

                                                    {{\App\Services\MyHelper::loginDetails($singleSessDept->user_id)}}

                                                    <a class="tooltip-toggle" data-tooltip="Assign HOD"><i class="fa fa-edit clsSection" data-sessiondepartment="{{$singleSessDept->id}}" data-bs-toggle="modal" data-bs-target="#modalAssignHOD" style="color: navy"></i></a>
                                                </td>
                                                <td>
                                                    <input type="text" name="" class="form-control clsEnable field field-disabled" value='{{$dept->short_code}}' disabled data-dept-id="{{ $dept->id }}"  onblur="updateDepartmentName(this,'code')">
                                                </td>
                                                <td>
                                                    {{--<i class="fa fa-reorder" style="color: #00C853"></i>--}}
                                                    <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open clsdept" style="color: #1bafec" data-bs-toggle="modal" data-bs-target="#modalViewDept" data-deptid="{{$dept->id}}"></i></a> &nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil clsdept" data-bs-toggle="modal" data-bs-target="#modalEditDept" data-deptid="{{$dept->id}}" style="color: #bd22bd"></i></a>&nbsp;&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Assign Teacher" href="{{route('assign-teacher',$dept->id)}}" ><i class="glyphicon glyphicon-link" aria-hidden="true"  alt=""></i></a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: red" onclick="ajaxDeleteDepartment({{$dept->id}})"></i></a> &nbsp;
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                        <!-- table-wrapper -->
                        {{--</div>--}}
                    <!-- section-wrapper -->

                    @endif

                    {{-- dept ends   --}}
                </div>
                <div id="navpills-2" class="tab-pane ">
                    {{-- subjects start   --}}

                    <div class="box">
                        <div class="mt-0">
                            <div class="row">
                                <div class="col-5">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSubject">
                                        <i class="fs-6" data-feather="plus"></i>
                                        <div class="d-inline pt-1">New Subject</div>
                                    </button>
                                    <a type="button" class="btn btn-primary btn-sm" href="{{route('subj-category')}}">
                                        <i class="fs-6" data-feather="plus"></i>
                                        <div class="d-inline pt-1">Subject Category</div>
                                    </a>
                                </div>
                                <div class="col-5">
                                    <div  class="waves-effect">
                                        <div class="row mt-0">
                                            <div class="col b-r text-center be-3 border-danger">
                                                <h4 class="font-light">{{$session_subjects_core}}</h4>
                                                <h6>Core</h6></div>
                                            <div class="col b-r text-center be-3 border-danger">
                                                <h4 class="font-light">{{$session_subjects_elective}}</h4>
                                                <h6>Elective</h6></div>
                                            <div class="col b-r text-center be-3 border-danger">
                                                <h4 class="font-light">{{$session_subjects_mil}}</h4>
                                                <h6>MIL</h6></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="box-controls pull-right">
                                        <label class="switch switch-border switch-success mt-2 p-1">
                                            <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                            <span class="switch-indicator"></span>
                                            <span class="switch-description"></span>
                                        </label>
                                        <span class="margin-adjustment me-1">Edit Data</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="subjectTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions">
                                <!-- editable_table -->
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th class="wd-15p">Sl</th>
                                    <th class="wd-15p" style="width: 25%;">Subject</th>
                                    <th class="wd-15p" style="width: 15%;">Code</th>
                                    @if(Session::get('acc_structure')->inst_academic_subject_credit=="true")
                                        <th class="wd-20p">Credit/Hours</th>
                                    @endif
                                    <th class="wd-15p">Type</th>
                                    {{--<th class="wd-10p">Limit</th>
                                     <th class="wd-25p">Assigned</th>--}}
                                    @if((Session::get('acc_structure')->inst_academic_department=="true")&&(Session::get('acc_structure')->inst_academic_specialization=="true"))
                                        <th class="wd-25p">Dept<br>(Specialization)</th>
                                    @endif
                                    <th>Status</th>
                                    <th class="wd-25p">Action</th>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                @foreach($allSubject as $index=>$subject)
                                    <tr id="subject{{$subject->id}}">
                                        <td>{{  ++$index}}</td>
                                        <td>
                                            @can("subject-write")
                                                @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" class="form-control field-disabled clsEnable" data-subject-id="{{ $subject->id }}" onblur="updateSubjectName(this)" value="{{$subject->name}}" size="20" disabled style="text-align: center">
                                                    <span hidden>{{$subject->name}}</span>
                                                @else
                                                    <span>{{$subject->name}}</span>
                                                @endif
                                            @else
                                                <span>{{$subject->name}}</span>
                                            @endcan
                                        </td>
                                        <td>
                                            @can("subject-write")
                                                @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <input type="text" class="form-control field-disabled clsEnable field-disabled" data-subject-id="{{ $subject->id }}" onblur="updateSubjectCode(this)" value="{{$subject->code}}" size="3" disabled  style="text-align: center">
                                                    <span hidden>{{$subject->code}}</span>
                                                @else
                                                    <span>{{$subject->code}}</span>
                                                @endif
                                            @else
                                                <span>{{$subject->code}}</span>@endcan
                                        </td>
                                        @if(Session::get('acc_structure')->inst_academic_subject_credit=="true")
                                            <td>
                                                @can("subject-write")
                                                    @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <input type="text" class="form-control field-disabled numeric clsEnable field-disabled" data-subject-id="{{ $subject->id }}" onblur="updateSubjectCredit(this)" value="{{$subject->credit}}" size="1" disabled style="text-align: center">
                                                        <span hidden>{{$subject->credit}}</span>
                                                    @else
                                                        <span>{{$subject->credit}}</span>
                                                    @endif
                                                @else
                                                    <span>{{$subject->credit}}</span>
                                                @endcan
                                            </td>
                                        @endif
                                        <td>

                                            <span @if($subject->subject_type=="Core") class="badge badge-pill badge-success"  @elseif($subject->subject_type=="Elective") class="badge badge-pill badge-warning" @else class="badge badge-pill badge-primary"  @endif>{{$subject->subject_type}}</span>


                                        </td>

                                        {{--<td>
                                                       @php $student_limit    =   \App\Services\MyHelper::getSubjectStudentLimit($subject->id,$currentSessionId); @endphp
                                                        @if($subject->subject_type=="Elective")
                                                            @can("subject-write")
                                                                @if(!in_array('subject-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <input type="text" class="form-control field-disabled onlyNumeric clsEnable field-disabled" data-subject-id="{{ $subject->id }}" onblur="electiveSubjectStudentLimitChangeOnBlurFunction(this)" value="{{$student_limit}}" size="1" disabled>
                                                                    <span hidden>{{$student_limit}}</span>
                                                                @else
                                                                    <span>{{$student_limit}}</span>
                                                                @endif
                                                            @else
                                                                <span>{{$student_limit}}</span>
                                                            @endcan
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $allotedNumber  =  App\Services\MyHelper::getAllotedElectiveSubjectCount($subject->id)
                                                        @endphp
                                                        <div @if($subject->subject_type=="Core") hidden @endif>
                                                            {{$allotedNumber}}
                                                        </div>
                                                    </td>--}}
                                        @if((Session::get('acc_structure')->inst_academic_department=="true")&&(Session::get('acc_structure')->inst_academic_specialization=="true"))
                                            <td>
                                                @if($subject->type==null)
                                                    <span>N/A</span>
                                                @else
                                                    {{\App\Services\MyHelper::showType($subject->type,$subject->type_id)}}
                                                @endif
                                            </td>
                                        @endif
                                        <td>
                                            <span data-status="{{ $subject->id }}" id="status{{$subject->id }}" @if($subject->status=="active") class="field-disabled clsEnable btn btn-success btn-xs clsStatus" @else class="field-disabled clsEnable btn btn-danger btn-xs clsStatus"@endif disabled>{{ $subject->status }}</span>
                                        </td>
                                        <td>
                                            <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#modalEditSubject"><i class="clsSubject ti ti-pencil" aria-hidden="true" data-subjectid="{{$subject->id}}" style="color: #bd22bd"></i></a>&nbsp;&nbsp;
                                            <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" data-bs-target="#modalViewSubject"><i class="clsSubject glyphicon glyphicon-eye-open" aria-hidden="true" data-subjectid="{{$subject->id}}" style="color: #1bafec"></i></a>&nbsp;&nbsp;
                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteSubject({{$subject->id}})" style="color: red"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- table-wrapper -->
                        <!-- section-wrapper -->
                    </div>

                    {{-- subjects end  --}}
                </div>
                <div id="navpills-3" class="tab-pane">

                    {{-- Courses start --}}
                    @if(Session::get('acc_structure')->inst_academic_course=="true")
                        <div class="box">
                            <div class="box-header without-border pt-0">
                                <div class="row mt-0">
                                <div class="col-5">
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCourse">
                                    <i class="fs-6" data-feather="plus"></i>
                                    <div class="d-inline pt-1">New Course</div>
                                </button>
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCourseSession">
                                    <i class="fs-6" data-feather="plus"></i>
                                    <div class="d-inline pt-1">Session's Course</div>
                                </button>
                                </div>
                                {{--<label class="custom-switch" style="margin-left:60%">
                                    <span class="custom-switch-description">Edit Data </span> &nbsp;
                                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch
                                    <span class="custom-switch-indicator"></span>
                                   </label>--}}
                                <div class="col-5">
                                    <div  class="waves-effect">
                                        <div class="row mt-0">
                                            <div class="col b-r text-center be-3 border-danger" >
                                                <h4 class="font-light">{{$countCourse}}</h4>
                                                <h6>Course</h6></div>
                                            <div class="col b-r text-center be-3 border-danger">
                                                <h4 class="font-light">{{$department}}</h4>
                                                <h6 >Department</h6></div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="courseTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th class="wd-15p">Sl</th>
                                        <th class="wd-15p">Courses</th>
                                        <th class="wd-15p">Code</th>
                                        <th class="wd-15p">Duration ( years )</th>
                                        <th class="wd-15p">Seats</th>
                                        <th class="wd-15p">Departments</th>
                                        <th class="wd-25p">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl=0; @endphp
                                    @foreach($allCourses as $index=>$course)
                                        @foreach($sessionCourses as $key=>$singleSessCourse)
                                            @if($course->id==$singleSessCourse->course_id)
                                                @php $sl++; @endphp
                                                <tr id="course{{$course->id}}">
                                                    <td>{{ $sl }}</td>
                                                    <td>{{$course->name}}</td>
                                                    <td>{{$course->short_code}}</td>
                                                    <td>{{$course->duration}}</td>
                                                    <td>{{\App\Services\MyHelper::getCourseSeat($course->id,$currentSessionId,$course->has_specialization)}}</td>
                                                    <td>
                                                        @if($course->dept_id<>null)
                                                            {{\App\Services\MyHelper::showType('department',$course->dept_id)}}
                                                        @else
                                                            <span>N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open clsCourse" style="color: #1bafec" data-bs-toggle="modal" data-bs-target="#modalViewCourse" data-courseid="{{$course->id}}"></i></a> &nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti ti-pencil clsCourse" data-bs-toggle="modal" data-bs-target="#modalEditCourse" data-courseid="{{$course->id}}" style="color: #bd22bd"></i></a>&nbsp;&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: red" onclick="ajaxDeleteCourse({{$course->id}})"></i></a>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- table-wrapper -->
                        </div>
                        <!-- section-wrapper -->

                    @endif
                    {{-- Courses ends --}}
                </div>
                <div id="navpills-4" class="tab-pane">
                    {{-- Specializations start--}}
                    @if(Session::get('acc_structure')->inst_academic_specialization=="true")

                                    <div class="box">
                                        <div class="box-header without-border pt-0">
                                            <div class="row mt-3">
                                            <div class="col-6">
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSpecialization">
                                                <i class="fs-6" data-feather="plus"></i>
                                                <div class="d-inline pt-1">New Specialization</div>
                                            </button>
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSpecializationSession">
                                                <i class="fs-6" data-feather="plus"></i>
                                                <div class="d-inline pt-1">Session's Specialization</div>
                                            </button>
                                            </div>
                                            <div class="col-5">
                                                <div  class="waves-effect">
                                                    <div class="row mt-0">
                                                        <div class="col b-r text-center be-3 border-danger" >
                                                            <h4 class="font-light">{{$specialization}}</h4>
                                                            <h6>Specialization</h6></div>
                                                        <div class="col b-r text-center be-3 border-danger" >
                                                            <h4 class="font-light">{{$countCourse}}</h4>
                                                            <h6>Course</h6></div>
                                                        <div class="col b-r text-center be-3 border-danger">
                                                            <h4 class="font-light">{{$department}}</h4>
                                                            <h6 >Department</h6></div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{--<label class="custom-switch" style="margin-left:60%">
                                                <span class="custom-switch-description">Edit Data </span> &nbsp;
                                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input">
                                                <span class="custom-switch-indicator"></span>
                                            </label>--}}
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                                <table id="specializationTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                                    <thead class="bg-secondary" style="text-align: center">
                                                    <tr>
                                                        <th class="wd-15p">Sl</th>
                                                        <th class="wd-15p">Specializations</th>
                                                        <th class="wd-15p">Seat</th>
                                                        <th class="wd-15p">Courses</th>
                                                        <th class="wd-15p">Departments</th>
                                                        <th class="wd-25p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody style="text-align: center">
                                                    @php $sl=0; @endphp
                                                    @foreach($allSpecial as $index=>$special)
                                                        @foreach($sessionSpecializations as $key=>$singleSessSpecial)
                                                            @if($special->id==$singleSessSpecial->specialization_id)
                                                                @php $sl++; @endphp
                                                                <tr id="special{{$special->id}}">
                                                                    <td>{{ $sl }}</td>
                                                                    <td><span>{{$special->name}}</span></td>
                                                                    <td>{{\App\Services\MyHelper::getSpecialSeat($special->id,$currentSessionId)}}</td>
                                                                    <td>{{\App\Services\MyHelper::showType('course',$special->course_id)}}</td>
                                                                    <td>
                                                                        @if($special->dept_id<>null)
                                                                            {{\App\Services\MyHelper::showType('department',$special->dept_id)}}
                                                                        @else
                                                                            <span>N/A</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open clsSpecialization" style="color: #1bafec" data-bs-toggle="modal" data-bs-target="#modalViewSpecialization" data-specializationid="{{$special->id}}"></i></a> &nbsp;
                                                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil clsSpecialization" data-bs-toggle="modal" data-bs-target="#modalEditSpecialization" data-specializationid="{{$special->id}}" style="color: #bd22bd"></i></a>&nbsp;&nbsp;
                                                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: red" onclick="ajaxDeleteSpecialization({{$special->id}})"></i></a>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endforeach

                                                    </tbody>
                                                </table>
                                            </div>
                                        <!-- table-wrapper -->
                                    </div>
                                    <!-- section-wrapper -->

                    @endif
                    {{-- specializations ends--}}

                </div>
                <div id="navpills-5" class="tab-pane active">
                    {{-- Class/Sem/Year starts--}}

                    <div class="row mt-0">
                        <div class="col-5">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalClass" {{--style="font-size: 1vw;"--}}>
                            <i class="fs-8" data-feather="plus"></i>
                           New Class
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalClassSession" {{--style="font-size: 1vw;"--}}>
                            <i class="fs-8" data-feather="plus"></i>
                            Session's Class
                        </button>
                        </div>
                        <div class="col-5">
                        <div  class="waves-effect">
                            <div class="row mt-0">
                                <div class="col b-r text-center be-3 border-danger" >
                                    <h4 class="font-light">{{count($sessionClass)}} <!--3214--></h4>
                                    <h6>Class</h6></div>
                                <div class="col b-r text-center be-3 border-danger">
                                    <h4 class="font-light">{{$count_std_female+$count_std_male}}</h4>
                                    <h6 >Student</h6></div>
                                <div class="col text-center be-3 border-danger">
                                    <h4 class="font-light">{{$session_sections}}</h4>
                                    <h6>Section</h6></div>
                            </div>
                        </div>
                        </div>
                        <div class="col-2">
                        <div class="box-controls pull-right">
                            <label class="switch switch-border switch-success mt-2 p-1">
                                <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                <span class="switch-indicator"></span>
                                <span class="switch-description"></span>
                            </label><!--1254-->
                            <span class="margin-adjustment me-1">Edit Data</span>
                        </div>
                        </div>
                    </div>

                    <div class="table-responsive mt-0">
                        <table id="classTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <!-- editable_table -->
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th>Level</th>
                                <th style="width: 20%;">Class</th>
                                <th style="width: 10%;">Code</th>
                                <th style="width: 10%;">Student<br>(Limit)</th>
                                <th>Student<br>(Assigned)</th>
                                <th>Section(s)</th>
                                @if((Session::get('acc_structure')->inst_academic_course=="true")&&(Session::get('acc_structure')->inst_academic_specialization=="true"))
                                    <th>Course<br>(Specialization)</th>
                                @endif
                                {{--<th class="wd-15p">Start</th>
                                <th class="wd-15p">End</th>--}}
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center;">
                            @php $sl=0; @endphp
                            @foreach($allClass as $key=>$class)
                                @foreach($sessionClass as $key=>$singleSessClass)
                                    @if($class->id==$singleSessClass->class_id)
                                        @php $sl++; @endphp
                                        <tr id="class{{$class->id}}">
{{--                                            <td>{{ $sl }}</td>--}}
                                            <td>
                                                @can("class-write")
                                                    <input size="1" type="text" class="form-control field-disabled clsEnable onlyNumeric" data-class-id="{{ $class->id }}" value="{{$class->level}}" onblur="updateClassLevel(this)" disabled style="text-align: center">
                                                    <span hidden>{{$class->level}}</span>
                                                @else
                                                    <span>{{$class->level}}</span>
                                                @endcan
                                            </td>
                                            <td>
                                                @can("class-write")
                                                    <input type="text"  value="{{$class->name}}" class="form-control field-disabled clsEnable" data-class-id="{{ $class->id }}" onblur="updateClassName(this)" disabled style="text-align: center">
                                                    <span hidden>{{$class->name}}</span>
                                                @else
                                                    <span>{{$class->name}}</span>
                                                @endcan
                                            </td>
                                            <td>
                                                @can("class-write")
                                                    <input type="text" value="{{$class->code}}" class="form-control field-disabled clsEnable" data-class-id="{{ $class->id }}"  onblur="updateClassCode(this)" disabled style="text-align: center">
                                                    <span hidden>{{$class->code}}</span>
                                                @else
                                                    <span>{{$class->code}}</span>
                                                @endcan
                                            </td>
                                            <td>
                                                @php $student_limit =   \App\Services\MyHelper::getClassStudentLimit($class->id,$currentSessionId) @endphp
                                                @can("class-write")
                                                    <input size="1" type="text" class="form-control field-disabled clsEnable onlyNumeric" data-class-id="{{ $class->id }}" value="{{$student_limit}}" onblur="studentLimitChangeOnBlurFunction(this)" disabled style="text-align: center">
                                                    <span hidden>{{$student_limit}}</span>
                                                @else
                                                    <span>{{$student_limit}}</span>
                                                @endcan
                                            </td>
                                            <td>
                                                {{\App\Services\MyHelper::getStudentAssigned('class',$class->id)}}
                                            </td>
                                            <td>
                                                @php $sections =   \App\Services\MyHelper::classSections($class->id) @endphp
                                                @if($sections->count()>0)
                                                    @foreach($sections as $sec)
                                                        <span class="badge badge-pill badge-secondary">{{$sec->code}}</span>
                                                    @endforeach
                                                @else
                                                    <span>N/A</span>
                                                @endif
                                            </td>
                                            @if((Session::get('acc_structure')->inst_academic_course=="true")&&(Session::get('acc_structure')->inst_academic_specialization=="true"))
                                                <td>
                                                    @if($class->type_id<>null)
                                                        {{\App\Services\MyHelper::classType($class->type,$class->type_id)}}
                                                    @endif
                                                </td>
                                            @endif
                                            <td>
                                                <a class="tooltip-toggle" data-tooltip="Add Level"><i class="fa fa-edit ClassId" data-id="{{$class->id}}" data-bs-toggle="modal" data-bs-target="#addLevel" style="color: navy"></i></a>
                                                <a class="tooltip-toggle" data-tooltip="View" {{--title="View"--}}  data-bs-toggle="modal" data-bs-target="#modalViewClass"><i class="clsClass glyphicon glyphicon-eye-open" aria-hidden="true"  alt="" data-classid="{{$class->id}}" style="color: #1bafec"></i></a>&nbsp;
                                               <a class="tooltip-toggle" data-tooltip="Sections" href="{{route('all-section',Hashids::encode($class->id))}}"><i class="glyphicon glyphicon-th-list" aria-hidden="true" style="color: #44fc72"></i></a>&nbsp;
                                                <a class="tooltip-toggle" data-tooltip="Link Subject" href="{{route('link-class-subject',Hashids::encode($class->id))}}" ><i class="glyphicon glyphicon-link" aria-hidden="true"  alt=""></i></a>&nbsp;
                                                @can("class-write")
                                                    <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#modalEditClass"><i class="clsClass ti-pencil" aria-hidden="true" data-classid="{{$class->id}}" style="color: #bd22bd"></i></a>&nbsp;
                                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteClass({{$class->id}})" style="color: red"></i></a>
                                                    <a class="tooltip-toggle" data-tooltip="Unlink"><i class="fa fa-unlink" onclick="ajaxUnLkClass({{$singleSessClass->sess_id}},{{$class->id}})" style="color: red"></i></a>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- table-wrapper -->
                    <!-- section-wrapper -->

                    {{-- Class/Sem/Year ends--}}
                </div>
                <div id="navpills-cat" class="tab-pane">
                    {{-- Class/Sem/Year starts--}}

                    <div class="row mt-0">
                        <div class="col-5">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCategory" {{--style="font-size: 1vw;"--}}>
                            <i class="fs-8" data-feather="plus"></i>
                           New Category
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCategorySession" {{--style="font-size: 1vw;"--}}>
                            <i class="fs-8" data-feather="plus"></i>
                            Session's Category
                        </button>
                        </div>
                        <div class="col-5">

                        </div>
                        <div class="col-2">
                        <div class="box-controls pull-right">
                            <label class="switch switch-border switch-success mt-2 p-1">
                                <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                <span class="switch-indicator"></span>
                                <span class="switch-description"></span>
                            </label><!--1254-->
                            <span class="margin-adjustment me-1">Edit Data</span>
                        </div>
                        </div>
                    </div>

                    <div class="table-responsive mt-0">
                        <table id="classTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <!-- editable_table -->
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th>Sl</th>
                                <th style="width: 20%;">Category</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center;">
                            @foreach($sessionCategory as $key=>$cat)
                                <tr id="cat{{$cat->id}}">
                                    <td>{{++$key}}</td>
                                    <td>{{$cat->name}}</td>
                                    <td><a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="ajaxDeleteCat({{$cat->id}})" style="color: red"></i></a></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- table-wrapper -->
                    <!-- section-wrapper -->

                    {{-- Class/Sem/Year ends--}}
                </div>
            </div>
        </div>
    </div>
        {{--  Dept Modal --}}
        @if(Session::get('acc_structure')->inst_academic_department=="true")
            <div class="modal fade" id="modalDepartment" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form style="" method="post" action="{{route('save-dept')}}">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Department</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Name</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" name="department_name" class="form-control" value="{{old('department_name')}}" id="department_name" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Short Code</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" class="form-control" name="department_short_code" value="{{old('department_short_code')}}" id="department_short_code" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea name="department_description" id="department_description" rows="2" class="form-control">{{old('department_description')}}</textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEditDept" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Edit Departments</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form method="post" action="{{route('update-department')}}">
                            @csrf
                            @method('PATCH')
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Name</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" name="department_name" class="form-control" value="{{old('department_name')}}" id="edit_department_name" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Short Code</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" class="form-control" name="department_short_code" value="{{old('department_short_code')}}" id="edit_department_short_code" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea name="department_description" id="edit_department_description" cols="30" rows="4" class="form-control">{{old('department_description')}}</textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                <input type="hidden" id="editDeptId" name="deptId" value="">
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalViewDept" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">View Departments</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Name</label>
                                <input type="text" name="department_name" class="form-control" id="view_department_name" disabled>
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Short Code</label>
                                <input type="text" class="form-control" name="department_short_code" id="view_department_short_code" disabled>
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Department HOD</label>
                                <input type="text" class="form-control" name="department_hod" id="view_department_hod" disabled>
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Description</label>
                                <textarea name="department_description" id="view_department_description" cols="30" rows="4" class="form-control" disabled></textarea>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalDepartmentSession" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Session Departments</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form method="post" action="{{route('update-session-department')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Departments</label>
                                    <span style="color: #ff0000">*</span>
                                    <select class="form-control select2 w-100" name="departments[]" multiple style="width: 100%" required>
                                        @foreach($allDept as $k=>$singleDept)
                                            @php $selected =   false; @endphp
                                            @foreach($sessionDept as $key=>$singleSessDept)
                                                @if($singleDept->id==$singleSessDept->department_id)
                                                    @php $selected =   true; @endphp
                                                @endif
                                            @endforeach
                                            <option value="{{$singleDept->id}}" @if($selected) selected @endif>{{$singleDept->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Add/Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalAssignHOD" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Class Teacher</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form action="{{route('update-department-hod')}}" method="post">
                            <div class="modal-body">
                                @csrf
                                @method('post')
                                <div class="form-group ui-front">
                                    <label for="recipient-name" class="text-success form-label">Teacher Unique Id</label>
                                    <input type="text" name="unique_id" value="" class="typeahead form-control" id="search" required>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" id="deptSession" name="deptSession" value="">
                                    <input type="submit" class="btn btn-primary" value="Save/Update">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif


        {{-- subject Modal --}}
        <div class="modal fade" id="modalSubject" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: #000000">Add Subjects</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-subject')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Subject Name</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control border-success" name="subject_name" required value="{{old("subject_name")}}" id="subject_name" placeholder="e.g. Mathematics">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Subject Code</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control border-success" name="subject_code" required value="{{old("subject_code")}}" id="subject_code" placeholder="e.g. MATH">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                @if(Session::get('acc_structure')->inst_academic_subject_credit=="true")
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Subject Credit</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control border-success onlyNumeric" name="subject_credit" required value="{{old("subject_credit")}}" id="subject_credit">
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Subject Type </label>
                                        <span style="color: #ff0000">*</span>
                                        {{--<select class="form-control select2-show-search" data-placeholder="Select Course" style="border: 1px solid red">
                                            <option label="Select Course"></option>
                                            <optgroup label="Techical">
                                                <option value="disabled">Select</option>
                                                <option value="SA">MCA</option>
                                                <option value="SB">BCA</option>
                                                <option value="SB">B.TECH</option>
                                            </optgroup>
                                            <optgroup label="Management">
                                                <option value="SC">BBA</option>
                                                <option value="SD">MBA</option>
                                            </optgroup>
                                        </select>--}}
                                        <select id="addSubject" class="form-control border-success select2" id="subject_type" style="width: 100%" name="subject_type" required>
                                            <option value="" disabled selected hidden>select subject type</option>
                                            <option value="Core" @if(old("subject_type")=="Core") selected @endif>Core</option>
                                            <option value="Elective" @if(old("subject_type")=="Elective") selected @endif>Elective</option>
                                            <option value="MIL" @if(old("subject_type")=="MIL") selected @endif>MIL</option>
                                        </select>
                                    </div>
                                </div>
                                {{--<div class="col-md-6 col-sm-6" hidden id="divSubStudLimit">
                                    <div class="form-group">
                                        <label class="form-control-label">Student Limit</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control onlyNumeric" name="student_limit" id="student_limit" value="{{old("student_limit")}}">
                                    </div>
                                </div>--}}
                            </div>

                            @if(Session::get('acc_structure')->inst_academic_department=="true")
                                <div class="form-group">
                                    <input type="checkbox" name="enDept" id="enDept">
                                    <label for="enDept" class="text-success form-label">Department</label>
                                </div>
                            @endif
                            @if(Session::get('acc_structure')->inst_academic_specialization=="true")
                                <div id="showDept" hidden class="form-group">
                                    <div>
                                        <select class="form-control border-success select2" id="departmentSubject" name="department" style="width: 100%">
                                            <option value="" hidden disabled selected>Select Department</option>
                                            @foreach($allDept as $singleDept)
                                                <option value="{{$singleDept->id}}">{{$singleDept->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div style="margin-top: 3%">
                                        <input type="checkbox" name="enSpecialization" id="enSpecialization">
                                        <label for="enSpecialization" class="text-success form-label">Specialization</label>
                                    </div>
                                </div>
                                <div id="showSpecial" hidden class="form-group">
                                    <select class="form-control border-success select2" id="specializationSubject" name="specialization" style="width: 100%">
                                        <option value="" hidden disabled selected>Select Specialization</option>
                                    </select>
                                </div>
                            @endif
                            <div class="form-group">
                                <label class="text-success form-label">Description</label>
                                <textarea name="subject_description" id="subject_description" cols="30" rows="3" class="form-control border-success">{{old("subject_description")}}</textarea>
                            </div>


                            {{--<div class="form-group" >
                                <select class="form-control select2-show-search" data-placeholder="Select Course">
                                    <option label="Select Course"></option>
                                    <optgroup label="Techical">
                                        <option value="disabled">Select</option>
                                        <option value="SA">MCA</option>
                                        <option value="SB">BCA</option>
                                        <option value="SB">B.TECH</option>
                                    </optgroup>
                                    <optgroup label="Management">
                                        <option value="SC">BBA</option>
                                        <option value="SD">MBA</option>
                                    </optgroup>
                                </select>
                            </div>--}}
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditSubject" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Edit Subjects</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route("update-subject")}}">
                        @csrf
                        @method("PATCH")
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Subject Name</label>
                                <span style="color: #ff0000">*</span>
                                <input type="text" class="form-control border-success" id="edit_subject_name" name="subject_name" required value="{{old("subject_name")}}">
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Subject Code</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control border-success" id="edit_subject_code" name="subject_code" required value="{{old("subject_code")}}">
                                    </div>
                                </div>
                                @if(Session::get('acc_structure')->inst_academic_subject_credit=="true")
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Subject Credit</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control border-success onlyNumeric" id="edit_subject_credit" name="subject_credit" required value="{{old("subject_credit")}}">
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Subject Type</label>
                                        <span style="color: #ff0000">*</span>
                                        <label for="" class="form-control border-success" id="edit_subject_type"></label>
                                    </div>
                                </div>
                                {{--<div class="col-md-6 col-sm-6" hidden id="editDivSubStudLimit">
                                    <div class="form-group" >
                                        <label class="form-control-label">Student Limit</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control onlyNumeric" name="student_limit" id="edit_student_limit" value="{{old("student_limit")}}">
                                    </div>
                                </div>--}}
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Description</label>
                                <textarea name="subject_description" id="edit_subject_description" cols="30" rows="4" class="form-control border-success">{{old("subject_description")}}</textarea>
                            </div>
                            <div class="form-group" id="en_subject_for" hidden>
                                <label class="text-success form-label" id="subject_for"></label>
                                <label class="text-success form-label" id="subject_for_name"></label>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <input type="hidden" id="editSubjectId" name="subjectId" value="">
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalViewSubject" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">View Subjects</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label">Subject Name</label>
                            <span style="color: #ff0000">*</span>
                            <label class="form-control border-success" id="view_subject_name"></label>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Subject Code</label>
                                    <span style="color: #ff0000">*</span>
                                    <label class="form-control border-success" id="view_subject_code"></label>
                                </div>
                            </div>
                            @if(Session::get('acc_structure')->inst_academic_subject_credit=="true")
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Subject Credit</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control border-success" id="view_subject_credit"></label>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Subject Type</label>
                                    <span style="color: #ff0000">*</span>
                                    <label for="" class="form-control border-success" id="view_subject_type"></label>
                                </div>
                            </div>
                            {{--<div class="col-md-6 col-sm-6" hidden id="viewDivSubStudLimit">
                                <div class="form-group" >
                                    <label class="form-control-label">Student Limit</label>
                                    <span style="color: #ff0000">*</span>
                                    <label class="form-control" id="view_student_limit"></label>
                                </div>
                            </div>--}}
                        </div>


                        <div class="form-group">
                            <label class="text-success form-label">Description</label>
                            <label class="form-control border-success" id="view_subject_description">Description</label>
                        </div>
                        <div class="form-group" id="view_en_subject_for" hidden>
                            <label class="text-success form-label" id="view_subject_for"></label>
                            <label class="form-control border-success" id="view_subject_for_name"></label>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Courses Modal --}}
        @if(Session::get('acc_structure')->inst_academic_course=="true")
            <div class="modal fade" id="modalCourse" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Courses</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">

                        </div>
                        <form method="post" action="{{route('save-course')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Course Name</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" class="form-control" name="course_name" value="{{old('course_name')}}" id="course_name" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Course Short Code</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control" name="course_short_code" value="{{old('course_short_code')}}" id="course_short_code" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Duration(in years)</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="course_duration" value="{{old('course_duration')}}" id="course_duration" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input class="form-check-input" type="checkbox" name="course_specialization" id="course_specialization" checked>
                                    <label class="text-success form-label form-check-label" for="course_specialization">Specialization</label>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-sm-6 specDiv" hidden>
                                        <div class="form-group">
                                            <label class="text-success form-label">Seat</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="course_seat" id="course_seat" value="{{old('course_seat')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 specDiv" hidden>
                                        <div class="form-group specDiv" hidden>
                                            <label class="text-success form-label">Type</label>
                                            <span style="color: #ff0000">*</span>
                                            <select class="form-control select2" id="course_type" name="course_type" style="width: 100%">
                                                <option value="" hidden disabled selected>Select Type</option>
                                                <option value="year" @if(old('course_type')=="year") selected @endif>Year</option>
                                                <option value="month" @if(old('course_type')=="month") selected @endif>Month</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 specDiv" hidden>
                                        <div class="form-group specDiv" hidden>
                                            <label class="text-success form-label">Type Duration</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="course_type_duration" id="" value="{{old('course_type_duration')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label for="department" class="text-success form-label">Department</label>
                                            <select class="form-control select2" id="departmentCourse" name="department" style="width: 100%">
                                                <option value="" selected>Select Department</option>
                                                @foreach($allDept as $singleDept)
                                                    <option value="{{$singleDept->id}}">{{$singleDept->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea class="form-control" name="course_description" id="course_description" cols="30" rows="3">{{old('course_description')}}</textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEditCourse" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Edit Courses</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">

                        </div>
                        <form method="post" action="{{route('update-course')}}">
                            @csrf
                            @method('PATCH')
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Course Name</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" class="form-control" id="edit_course_name" name="course_name" value="{{old('course_name')}}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Course Short Code</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control" id="edit_course_short_code" name="course_short_code" value="{{old('course_short_code')}}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Duration(in years)</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" id="edit_course_duration" name="course_duration" value="{{old('course_duration')}}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 editCourseDiv">
                                        <div class="form-group">
                                            <label class="text-success form-label">Seat</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="course_seat" id="edit_course_seat" value="{{old('course_seat')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 editCourseDiv">
                                        <div class="form-group">
                                            <label class="text-success form-label">Type</label>
                                            <span style="color: #ff0000">*</span>
                                            <select class="form-control select2" id="edit_course_type" name="course_type" style="width: 100%">
                                                <option value="" hidden disabled selected>Select Type</option>
                                                <option value="year">Year</option>
                                                <option value="month">Month</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 editCourseDiv">
                                        <div class="form-group">
                                            <label class="text-success form-label">Type Duration</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="course_type_duration" id="edit_course_type_duration" value="{{old('course_type_duration')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6" id="editDivCourseDepartment">
                                        <div class="form-group">
                                            <label for="department" class="text-success form-label">Department</label>
                                            <label for="department" class="form-control" id="edit_course_department"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea class="form-control" name="course_description" id="edit_course_description" cols="30" rows="3">{{old('course_description')}}</textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                <input type="hidden" id="editCourseId" name="courseId" value="">
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalViewCourse" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">View Courses</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">

                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Course Name</label>
                                <span style="color: #ff0000">*</span>
                                <label class="form-control" id="view_course_name"></label>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Course Short Code</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_course_short_code"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Duration(in years)</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_course_duration"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 viewCourseDiv" hidden>
                                    <div class="form-group">
                                        <label class="text-success form-label">Seat</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_course_seat"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 viewCourseDiv" hidden>
                                    <div class="form-group">
                                        <label class="text-success form-label">Type</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_course_type"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 viewCourseDiv" hidden>
                                    <div class="form-group">
                                        <label class="text-success form-label">Type Duration</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_course_type_duration"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6" id="viewDivCourseDepartment">
                                    <div class="form-group">
                                        <label for="department" class="text-success form-label">Department</label>
                                        <label class="form-control" id="view_course_department"></label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Description</label>
                                <label class="form-control" id="view_course_description">Description</label>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalCourseSession" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Current Session Course</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">

                        </div>
                        <form method="post" action="{{route('update-session-course')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Courses</label>
                                    <span style="color: #ff0000">*</span>
                                    <select class="form-control select2 w-100" name="courses[]" multiple style="width: 100%" required>
                                        @foreach($allCourses as $k=>$singleCourse)
                                            @php $selected =   false; @endphp
                                            @foreach($sessionCourses as $key=>$singleSesscourse)
                                                @if($singleCourse->id==$singleSesscourse->course_id)
                                                    @php $selected =   true; @endphp
                                                @endif
                                            @endforeach
                                            <option value="{{$singleCourse->id}}" @if($selected) selected @endif>{{$singleCourse->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Add/Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif


        {{-- Specialization Modal --}}
        @if(Session::get('acc_structure')->inst_academic_specialization=="true")
            <div class="modal fade" id="modalSpecialization" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Specialization</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">

                        </div>
                        <form method="post" action="{{route('save-specialization')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Specialization Name</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" class="form-control" name="specialization_name" value="{{old('specialization_name')}}" required id="specialization_name">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Short Code</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control" name="specialization_short_code" value="{{old('specialization_short_code')}}" required id="specialization_short_code">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Seat</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="specialization_seat" value="{{old('specialization_seat')}}" required id="specialization_seat">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="course">Course</label>
                                            <span style="color: #FF0000">* </span>
                                            <select class="form-control select2" id="course" name="course" required style="width: 100%">
                                                <option value="" hidden disabled selected>Select Course</option>
                                                @foreach($allCourses as $course)
                                                    <option value="{{$course->id}}">{{$course->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="department">Department</label>
                                            <select class="form-control select2" id="departmentSpe" name="department" style="width: 100%">
                                                <option value="" hidden disabled selected>Select Department</option>
                                                @foreach($allDept as $singleDept)
                                                    <option value="{{$singleDept->id}}">{{$singleDept->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group specDiv">
                                            <label class="text-success form-label">Type</label>
                                            <span style="color: #ff0000">*</span>
                                            <select class="form-control select2" id="specialization_type" name="specialization_type" style="width: 100%" required>
                                                <option value="" hidden disabled selected>Select Type</option>
                                                <option value="year">Year</option>
                                                <option value="month">Month</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group specDiv">
                                            <label class="text-success form-label">Type Duration</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="specialization_type_duration" id="specialization_type_duration" value="{{old('specialization_type_duration')}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea class="form-control" name="specialization_description" id="specialization_description" cols="30" rows="3">{{old('specialization_description')}}</textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEditSpecialization" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Edit Specialization</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">

                        </div>
                        <form method="post" action="{{route('update-specialization')}}">
                            @csrf
                            @method('PATCH')
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Specialization Name</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" class="form-control" name="specialization_name" id="edit_specialization_name" value="{{old('specialization_name')}}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Short Code</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control" name="specialization_short_code" id="edit_specialization_short_code" value="{{old('specialization_short_code')}}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Seat</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="specialization_seat" id="edit_specialization_seat" value="{{old('specialization_seat')}}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="course">Course</label>
                                            <span style="color: #FF0000">* </span>
                                            <label class="form-control" id="edit_special_course"></label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6" id="editDivSpecializationDepartment">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="department">Department</label>
                                            <label for="department" class="form-control" id="edit_specialization_department"></label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 specDiv">
                                        <div class="form-group">
                                            <label class="text-success form-label">Type</label>
                                            <span style="color: #ff0000">*</span>
                                            <select class="form-control select2" id="edit_specialization_type" name="specialization_type" style="width: 100%" required>
                                                <option value="" hidden disabled selected>Select Type</option>
                                                <option value="year">Year</option>
                                                <option value="month">Month</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 specDiv">
                                        <div class="form-group">
                                            <label class="text-success form-label">Type Duration</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control onlyNumeric" name="specialization_type_duration" id="edit_specialization_type_duration" value="{{old('specialization_type_duration')}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Description</label>
                                    <textarea class="form-control" name="specialization_description" id="edit_specialization_description" cols="30" rows="3">{{old('specialization_description')}}</textarea>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                <input type="hidden" id="editSpecializationId" name="specializationId" value="">
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalViewSpecialization" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">View Specialization</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">

                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Specialization Name</label>
                                <span style="color: #ff0000">*</span>
                                <label class="form-control" id="view_specialization_name"></label>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Short Code</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_specialization_short_code"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Seat</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_specialization_seat"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="course">Course</label>
                                        <span style="color: #FF0000">* </span>
                                        <label class="form-control" id="view_special_course"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6" id="viewDivSpecializationDepartment">
                                    <div class="form-group">
                                        <label for="department">Department</label>
                                        <label for="department" class="form-control" id="view_specialization_department"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 specDiv">
                                    <div class="form-group">
                                        <label class="text-success form-label">Type</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_specialization_type"></label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 specDiv">
                                    <div class="form-group">
                                        <label class="text-success form-label">Type Duration</label>
                                        <span style="color: #ff0000">*</span>
                                        <label class="form-control" id="view_specialization_type_duration"></label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Description</label>
                                <label class="form-control" id="view_specialization_description"></label>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalSpecializationSession" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Current Session Specialization</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">

                        </div>
                        <form method="post" action="{{route('update-session-specialization')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Specialization</label>
                                    <span style="color: #ff0000">*</span>
                                    <select class="form-control select2 w-100" name="specializations[]" multiple style="width: 100%" required>
                                        @foreach($allSpecial as $k=>$singleSpecial)
                                            @php $selected =   false; @endphp
                                            @foreach($sessionSpecializations as $key=>$singleSessSpecial)
                                                @if($singleSpecial->id==$singleSessSpecial->specialization_id)
                                                    @php $selected =   true; @endphp
                                                @endif
                                            @endforeach
                                            <option value="{{$singleSpecial->id}}" @if($selected) selected @endif>{{$singleSpecial->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Add/Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif


        {{-- Class/Sem/Year Modal --}}
        <div class="modal fade" id="modalClass" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Class</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>

                    </div>
                    <form method="post" action="{{route('save-class')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Class Name</label>
                                <span style="color: #FF0000">* </span>
                                <input type="text" class="form-control border-success" name="class_name" value="{{old("class_name")}}" id="class_name"  placeholder="e.g. Class Eight">
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Short Code</label>
                                        <span style="color: #FF0000">* </span>
                                        <input type="text" class="form-control border-success textLimit" data-limit="4" name="class_short_code" value="{{old("class_short_code")}}" id="class_short_code"  placeholder="e.g. VIII">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Student Limit</label>
                                        <span style="color: #FF0000">* </span>
                                        <input type="text" class="form-control border-success onlyNumeric" data-limit="3" name="class_student_limit" value="{{old("class_student_limit")}}" id="class_student_limit"  placeholder="e.g. 5">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Level</label>
                                        <span style="color: #FF0000">* </span>
                                        <input type="text" class="form-control border-success onlyNumeric" data-limit="3" name="level" value="" id="class_student_limit"  placeholder="e.g. 1">
                                    </div>
                                </div>
                            </div>
                            @if(Session::get('acc_structure')->inst_academic_course=="true")
                                <div class="form-group">
                                    <input type="checkbox" id="courseCheck" name="courseCheck"><label class="text-success form-label" for="courseCheck">Course</label>
                                    <div id="abiCourseDiv" hidden>
                                        <span style="color: #FF0000">* </span>
                                        <select class="form-control border-success select2" id="courseCls" name="course" style="width: 100%">
                                            <option value="" hidden disabled selected>Select Course</option>
                                            @foreach($allCourses as $course)
                                                <option value="{{$course->id}}">{{$course->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group" id="abiSpecialDiv" hidden>
                                        <span style="color: #FF0000">* </span><label class="text-success form-label" for="special">Specialization</label>
                                        <select class="form-control border-success select2" id="specialCls" name="special" style="width: 100%">
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="form-group">
                                <label class="text-success form-label">Description</label>
                                <textarea class="form-control border-success" name="class_description" cols="30" rows="3" id="class_description" placeholder="Description">{{old('class_description')}}</textarea>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary <!--disableButton-->">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditClass" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Edit Class</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>

                    </div>
                    <form method="post" action="{{route('update-class')}}">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Class Name</label>
                                <span style="color: #FF0000">* </span>
                                <input type="text" class="form-control" id="edit_class_name" name="class_name" value="{{old("class_name")}}">
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Short Code</label>
                                        <span style="color: #FF0000">* </span>
                                        <input type="text" class="form-control textLimit" data-limit="4" id="edit_class_short_code" name="class_short_code" value="{{old("class_short_code")}}">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Student Limit</label>
                                        <span style="color: #FF0000">* </span>
                                        <input type="text" class="form-control" id="edit_class_student_limit" name="class_student_limit" value="{{old("class_student_limit")}}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" id="editClassDivClassType">
                                <label class="form-control" id="editClassType"></label>
                                <label class="form-control" id="editClassTypeName"></label>
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Description</label>
                                <textarea class="form-control" id="edit_class_description" name="class_description" cols="30" rows="3">{{old('class_description')}}</textarea>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <input type="hidden" id="editClassId" name="classId" value="">
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalViewClass" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">View Class</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>

                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label">Class Name</label>
                            <span style="color: #FF0000">* </span>
                            <label class="form-control" id="view_class_name"></label>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Short Code</label>
                                    <span style="color: #FF0000">* </span>
                                    <label class="form-control" id="view_class_short_code"></label>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label class="text-success form-label">Student Limit</label>
                                    <span style="color: #FF0000">* </span>
                                    <label class="form-control" id="view_class_student_limit"></label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="text-success form-label">Description</label>
                            <label class="form-control" id="view_class_description"></label>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addLevel" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form method="post" action="{{route('add-level')}}">
                    @csrf
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Level</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>

                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label">Level</label>
                            <span style="color: #FF0000">* </span>
                            <input class="form-control onlyNumeric" name="level">
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <input type="hidden" name="id" id="id">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="modalClassSession" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Current Session Classes</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form style="" method="post" action="{{route('update-session-class')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Classes</label>
                                <span style="color: #ff0000">*</span>
                                <select id="currentSession" class="form-control select2 w-100" name="classes[]" multiple style="width: 100%" required>
                                    @foreach($allClass as $k=>$singleClass)
                                        @php $selected =   false; @endphp
                                        @foreach($sessionClass as $key=>$singleSessClass)
                                            @if($singleClass->id==$singleSessClass->class_id)
                                                @php $selected =   true; @endphp
                                            @endif
                                        @endforeach
                                        <option value="{{$singleClass->id}}" @if($selected) selected @endif>{{$singleClass->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Add/Update</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalCategory" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Category</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>

                </div>
                <form method="post" action="{{route('save-category-academic')}}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="text-success form-label">Category Name</label>
                            <span style="color: #FF0000">* </span>
                            <input type="text" class="form-control border-success" name="category_name" value="{{old("category_name")}}" id="category_name"  placeholder="e.g. language">
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary <!--disableButton-->">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCategorySession" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Category</h4>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>

                </div>
                <form method="post" action="{{route('save-session-category')}}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-success form-label">Category</label>
                                    <select name="categories[]" id="" class="form-control select2 w-100" multiple style="width: 100%;">
                                        @foreach($allCategory as $cat)
                                            <option value="{{$cat->id}}">{{$cat->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary <!--disableButton-->">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('custom-script')
            <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
            <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.bootstrap4.min.js"></script>
            <script>
                    $(document).ready(function() {

                    $('input:text').bind("keydown", function(e) {
                        var n = $("input:text").length;
                        if (e.which == 9)
                        { //Enter key
                            e.preventDefault(); //to skip default behavior of the enter key
                            var nextIndex = $('input:text').index(this) + 1;
                            if(nextIndex < n){
                                console.log('if');
                                console.log(n);
                                $('input:text')[nextIndex].focus();
                            }
                            else
                            {
                                console.log('else');
                                $('input:text')[nextIndex-1].blur();
                                $('#btnSubmit').click();
                            }
                        }
                    });

                });
                $(function () {
                    $('#currentSession').select2({
                        dropdownParent: $('#modalClassSession')
                    });
                    $('#addSubject').select2({
                        dropdownParent: $('#modalSubject')
                    });
                    $("input").click(function(){
                        this.style.backgroundColor  =   "Red";
                    });
                });


                /*specialization start*/
                function ajaxDeleteSpecialization(specialID) {
                    var r = confirm("Do you want to delete");
                    if (r == true) {
                        $.ajax({
                            method  : "DELETE",
                            url     : "{{route('specialization-delete')}}",
                            dataType: "json",
                            data: {
                                special_id  :   specialID,
                                "_token"    :   "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    $('#special' + specialID).remove();
                                    alert(response.message);
                                }
                                else if (response.status==="error"){
                                    alert(response.message);
                                }
                                else if (response.status==="errors"){
                                    alert($.each(response.errors,function (k,v) {
                                        v;
                                    }));
                                }
                                else{
                                    //
                                }
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                }

                /*specialization end*/

                /*course start*/
                function ajaxDeleteCourse(courseID) {
                    let r = confirm("Do you want to delete");
                    if (r == true) {
                        $.ajax({
                            method  : "DELETE",
                            url     : "{{route('course-delete')}}",
                            dataType: "json",
                            data: {
                                course_id   :   courseID,
                                "_token"    :   "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    $('#course' + courseID).remove();
                                    alert(response.message);
                                }
                                else if (response.status==="error"){
                                    alert(response.message);
                                }
                                else if (response.status==="errors"){
                                    alert($.each(response.errors,function (k,v) {
                                        v;
                                    }));
                                }
                                else{
                                    //
                                }
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                }

                /*course end*/

                /*dept start*/

                function updateDepartmentName(xx,type) {
                    let departmentValue  =   $(xx).val();
                    if (departmentValue!=='') {
                        let deptID = $(xx).data('dept-id');
                        $.ajax({
                            method  :  "PUT",
                            url     :  "{{route('update-dept-name')}}",
                            dataType:  "json",
                            data: {
                                deptID           :  deptID,
                                departmentValue  :  departmentValue,
                                mytype           :  type,
                                "_token"         :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend");
                            },
                            success: function (response) {
                                console.log(response);
                                if (response.status==="success"){
                                   /* alert(response.message);*/
                                    xx.style.backgroundColor = "#90EE90";
                                }
                                else{
                                    alert($.each(response.error,function (k,v) {
                                        v;
                                    }));
                                    $(xx).val('');
                                }
                            },
                            error: function () {
                            }
                        })
                    }
                    else {
                        alert("Cant be empty/null.")
                    }
                }

                function ajaxDeleteDepartment(deptID) {
                    let r = confirm("Do you want to delete");
                    if (r === true) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('dept-delete')}}",
                            dataType : "json",
                            data: {
                                deptID      :   deptID,
                                "_token"    :   "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if(response.status==="success"){
                                    alert(response.message);
                                    $('#dept' + deptID).remove();
                                }
                                else if(Array.isArray(response.error)){
                                    alert($.each(response.error,function (k,v) {
                                        v;
                                    }));
                                }
                                else{
                                    alert(response.message);
                                }
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                }
                /*dept end*/

                /*subject start*/
                function ajaxDeleteSubject(subjectID) {
                    let r = confirm("Do you want to delete");
                    if (r == true) {
                        $.ajax({
                            method  :   "DELETE",
                            url     :   "{{route('subject-delete')}}",
                            dataType:   "json",
                            data: {
                                subject_id   :   subjectID,
                                "_token"     : "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    alert(response.message);
                                    $('#subject' + subjectID).remove();
                                }
                                else if (response.status==="error"){
                                    alert(response.message);
                                }
                                else if (response.status==="errors"){
                                    alert($.each(response.errors,function (k,v) {
                                        v;
                                    }));
                                }
                                else{}
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                }

                function updateSubjectName(xx) {
                    let subjectName     =   $(xx).val();
                    let subjectID       =   $(xx).data('subject-id');
                    $.ajax({
                        method      :   "PUT",
                        url         :   "{{route('update-Subject-Name')}}",
                        dataType    :   "json",
                        data: {
                            subjectID       :   subjectID,
                            subjectName     :   subjectName,
                            "_token"        :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status==="success"){
                               /* alert(response.message);*/
                                xx.style.backgroundColor = "#90EE90";
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                        }
                    })
                }

                function updateSubjectCode(xx) {
                    let subjectCode  =  $(xx).val();
                    let subjectID    =  $(xx).data('subject-id')
                    $.ajax({
                        method  : "PUT",
                        url     : "{{route('update-Subject-Code')}}",
                        dataType: "json",
                        data: {
                            subjectID       :   subjectID,
                            subjectCode     :   subjectCode,
                            "_token"        :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                /*alert(response.message);*/
                                xx.style.backgroundColor = "#90EE90";
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                        }
                    })
                }

                function updateSubjectCredit(xx) {
                    let subjectCredit   =   $(xx).val();
                    let subjectID       =   $(xx).data('subject-id')
                    $.ajax({
                        method  :   "PUT",
                        url     :   "{{route('update-Subject-Credit')}}",
                        dataType:   "json",
                        data: {
                            subjectID       :   subjectID,
                            subjectCredit   :   subjectCredit,
                            "_token"        :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                /*alert(response.message);*/
                                xx.style.backgroundColor = "#90EE90";
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                        }
                    })
                }

                function electiveSubjectStudentLimitChangeOnBlurFunction(xx) {
                    let studentLimit    =   $(xx).val();
                    let subjectID       =   $(xx).data('subject-id')
                    $.ajax({
                        method  : "PUT",
                        url     : "{{route('elective-subject-student-limit-update')}}",
                        dataType: "json",
                        data: {
                            subjectID       :   subjectID,
                            student_limit   :   studentLimit,
                            "_token"        : "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                /*alert(response.message);*/
                                xx.style.backgroundColor = "#90EE90";
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                        }
                    })
                }

                /*subject end*/

                /*class end*/
                function updateClassCode(xx) {
                    let classCode   =   $(xx).val();
                    let classID     =   $(xx).data('class-id')
                    console.log(classID)
                    $.ajax({
                        method      :   "PUT",
                        url         :   "{{route('update-Class-Code')}}",
                        dataType    :   "json",
                        data        :   {
                            classID     :   classID,
                            classCode   :   classCode,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                /*alert(response.message);*/
                                xx.style.backgroundColor = "#90EE90";
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                        }
                    })
                }

                function updateClassName(xx) {
                    let className   =   $(xx).val();
                    let classID     =   $(xx).data('class-id')
                    $.ajax({
                        method  :   "PUT",
                        url     :   "{{route('update-Class-Name')}}",
                        dataType:   "json",
                        data: {
                            classID     :   classID,
                            className   :   className,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                xx.style.backgroundColor = "#90EE90";
                                /*alert(response.message);*/
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                        }
                    })
                }

                function updateClassLevel(xx) {
                    let classLevel   =   $(xx).val();
                    let classID     =   $(xx).data('class-id')
                    $.ajax({
                        method  :   "PUT",
                        url     :   "{{route('update-Class-level')}}",
                        dataType:   "json",
                        data: {
                            classID     :   classID,
                            classLevel   :   classLevel,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status==="success"){
                                xx.style.backgroundColor = "#90EE90";
                                /*alert(response.message);*/
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                        }
                    })
                }

                function ajaxDeleteClass(classID) {
                    let r = confirm("Do you want to delete");
                    if (r === true) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('class-delete')}}",
                            dataType : "json",
                            data: {
                                class_id  :     classID,
                                "_token"  :     "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    alert(response.message);
                                    $('#class' + classID).remove();
                                }
                                else if (response.status==="error"){
                                    alert(response.message);
                                }
                                else if (response.status==="errors"){
                                    alert($.each(response.errors,function (k,v) {
                                        v;
                                    }));
                                }
                                else{}
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                }

                function ajaxUnLkClass(sess_class_id,classID) {
                    let r = confirm("Do you want to Unlink");
                    if (r === true) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('class-unlink')}}",
                            dataType : "json",
                            data: {
                                sess_class_id  :     sess_class_id,
                                classID  :     classID,
                                "_token"  :     "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    alert(response.message);
                                    $('#class' + classID).remove();
                                }
                                else if (response.status==="error"){
                                    alert(response.message);
                                }
                                else if (response.status==="errors"){
                                    alert($.each(response.errors,function (k,v) {
                                        v;
                                    }));
                                }
                                else{}
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                }

                function ajaxDeleteCat(catID) {
                    let r = confirm("Do you want to delete");
                    if (r === true) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('cat-delete')}}",
                            dataType : "json",
                            data: {
                                cat_id  :     catID,
                                "_token"  :     "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("beforeSend")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    alert(response.message);
                                    $('#cat' + catID).remove();
                                }
                                else if (response.status==="error"){
                                    alert(response.message);
                                }
                            },
                            error: function () {
                                console.log("error")
                            }
                        })
                    }
                }

                function studentLimitChangeOnBlurFunction(xx) {
                    let studentLimit = $(xx).val();
                    let classID      = $(xx).data('class-id')
                    $.ajax({
                        method  :   "PUT",
                        url     :   "{{route('class-student-limit-update')}}",
                        dataType:   "json",
                        data: {
                            class_id        :   classID,
                            student_limit   :   studentLimit,
                            "_token"        :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend");
                        },
                        success: function (response) {
                            if (response.status==="success"){
                               /* alert(response.message);*/
                                xx.style.backgroundColor = "#90EE90";
                            }
                            else if (response.status==="error"){
                                alert(response.message);
                            }
                            else if (response.status==="errors"){
                                alert($.each(response.errors,function (k,v) {
                                    v;
                                }));
                            }
                            else{
                                //
                            }
                        },
                        error: function () {
                        }
                    })
                }
                /*class end*/


                $(function () {
                    try {
                        if ($.fn.DataTable !== undefined) {
                            $('.data-table').DataTable({
                                DOM :   'lBfrtip',
                                paging: true,
                                searching: true,
                                info: true,
                                lengthChange: true,
                                lengthMenu: [10, 30, 50, 100],
                                columnDefs: [{
                                    targets: [0, -1], // column or columns numbers
                                    orderable: false // set orderable for selected columns
                                }],
                                buttons: [
                                    'excel',
                                ]
                            });
                        }

                        var mytype  =   '{{\Illuminate\Support\Facades\Session::get('acc_type')}}';
                        if (mytype==""){
                            mytype  =   "class";
                        }
                        $('#deptNav').removeClass("active show");
                        $('#deptNav_link').removeClass("active show");
                        $('#courseNav').removeClass("active show");
                        $('#courseNav_link').removeClass("active show");
                        $('#specialNav').removeClass("active show");
                        $('#specialNav_link').removeClass("active show");
                        $('#subNav').removeClass("active show");
                        $('#subNav_link').removeClass("active show");
                        $('#classNav').removeClass("active show");
                        $('#classNav_link').removeClass("active show");
                        if (mytype=="dept"){
                            $('#deptNav').addClass("active show");
                            $('#deptNav_link').addClass("active show");
                        }
                        else if (mytype=="course"){
                            $('#courseNav').addClass("active show");
                            $('#courseNav_link').addClass("active show");
                        }
                        else if (mytype=="special"){
                            $('#specialNav').addClass("active show");
                            $('#specialNav_link').addClass("active show");
                        }
                        else if (mytype=="subject"){
                            $('#subNav').addClass("active show");
                            $('#subNav_link').addClass("active show");
                        }
                        else if (mytype=="class"){
                            $('#classNav').addClass("active show");
                            $('#classNav_link').addClass("active show");
                        }
                        else{

                        }


                    }
                    catch (err){
                        console.log('catch data table error');
                        console.log(err.message);
                    }

                    //class start
                    $('#classTable').on('click','.clsClass',function () {
                        let classid  =   $(this).data('classid');
                        console.log(classid);
                        axios({
                            method  : 'get',
                            url     : '{{route('retrieve-class-details')}}',
                            params  : {
                                class_id   :   classid
                            },
                        })
                            .then(function (response) {
                                let mydata  =   response.data;
                                if(mydata.status==="success"){
                                    $('#edit_class_name').val(mydata.classDetails['name']);
                                    $('#edit_class_short_code').val(mydata.classDetails['code']);
                                    $('#edit_class_student_limit').val(mydata.classDetails['student_limit']);
                                    $('#edit_class_description').text(mydata.classDetails['description']);
                                    $('#editClassType').text(mydata.classDetails['type']);
                                    $('#editClassTypeName').text(mydata.classDetails['class_type']);
                                    $('#editClassId').val(classid);

                                    if (mydata.classDetails['class_type']!==null){
                                        $('#editClassDivClassType').prop('hidden',false);
                                        $('#viewClassDivClassType').prop('hidden',false);
                                    }
                                    else{
                                        $('#editClassDivClassType').prop('hidden',true);
                                        $('#viewClassDivClassType').prop('hidden',true);
                                    }

                                    $('#view_class_name').text(mydata.classDetails['name']);
                                    $('#view_class_short_code').text(mydata.classDetails['code']);
                                    $('#view_class_student_limit').text(mydata.classDetails['student_limit']);
                                    $('#view_class_description').text(mydata.classDetails['description']);
                                    $('#viewClassType').text(mydata.classDetails['type']);
                                    $('#viewClassTypeName').text(mydata.classDetails['class_type']);
                                }
                                else{
                                    alert("error");
                                }
                            })
                            .catch(function (error) {

                            });
                    });

                    $('#courseCheck').on('change', function() {
                        if (this.checked) {
                            $('#abiCourseDiv').prop('hidden',false);
                        }
                        else{
                            $('#abiCourseDiv').prop('hidden',true);
                            $('#abiSpecialDiv').prop('hidden',true);
                        }
                    });

                    $('#courseCls').change(function () {
                        /*console.log($('#department').val());*/
                        let course_id  =  $('#courseCls').val();
                        axios({
                            method  :  'get',
                            url     :  "{{route('retrieve-base-class')}}",
                            params:{
                                course_id   :   course_id,
                            },
                        })
                            .then(function (response) {
                                $('#specialCls').empty();
                                if(response.data.spe===1){
                                    $('#abiSpecialDiv').prop('hidden',false);
                                    $('#specialCls').append('<option value="" hidden disabled selected>Select Specialization</option>');
                                    $.each(response.data.allSpecial,function (index,speObj) {
                                        $('#specialCls').append('<option value="'+speObj.id+'">'+speObj.name+'</option>');
                                    });
                                }
                                else{
                                    $('#abiSpecialDiv').prop('hidden',true);
                                }
                            })
                            .catch(function (error) {

                            })
                    });
                    //class end

                    //specialization start

                    $('#specializationTable').on('click','.clsSpecialization',function () {
                        let specialiaztionid  =   $(this).data('specializationid');
                        axios({
                            method  : 'get',
                            url     : '{{route('retrieve-specialization-details')}}',
                            params  : {
                                specialiaztion_id   :   specialiaztionid
                            },
                        })
                            .then(function (response) {
                                let mydata  =   response.data;
                                if(mydata.status==="success"){
                                    $('#edit_specialization_name').val(mydata.specializationDetails['name']);
                                    $('#edit_specialization_short_code').val(mydata.specializationDetails['short_code']);
                                    $('#edit_specialization_seat').val(mydata.specializationDetails['seat']);
                                    $('#edit_special_course').text(mydata.specializationDetails['course_name']);
                                    $('#edit_specialization_type').val(mydata.specializationDetails['term_type']).change();
                                    $('#edit_specialization_type_duration').val(mydata.specializationDetails['term_type_duration']);
                                    $('#edit_specialization_description').val(mydata.specializationDetails['description']);

                                    $('#editSpecializationId').val(specialiaztionid);
                                    if(mydata.specializationDetails['dept_name']!==null) {
                                        $('#editDivSpecializationDepartment').prop('hidden',false);
                                        $('#edit_specialization_department').text(mydata.specializationDetails['dept_name']);

                                        $('#viewDivSpecializationDepartment').prop('hidden',false);
                                        $('#view_specialization_department').text(mydata.specializationDetails['dept_name']);
                                    }
                                    else{
                                        $('#editDivSpecializationDepartment').prop('hidden',true);
                                        $('#edit_specialization_department').text(mydata.specializationDetails['dept_name']);

                                        $('#viewDivSpecializationDepartment').prop('hidden',true);
                                        $('#view_specialization_department').text(mydata.specializationDetails['dept_name']);
                                    }

                                    $('#view_specialization_name').text(mydata.specializationDetails['name']);
                                    $('#view_specialization_short_code').text(mydata.specializationDetails['short_code']);
                                    $('#view_specialization_seat').text(mydata.specializationDetails['seat']);
                                    $('#view_special_course').text(mydata.specializationDetails['course_name']);
                                    $('#view_specialization_type').text(mydata.specializationDetails['term_type']).change();
                                    $('#view_specialization_type_duration').text(mydata.specializationDetails['term_type_duration']);
                                    $('#view_specialization_description').text(mydata.specializationDetails['description']);
                                }
                                else{
                                    alert("error");
                                }
                            })
                            .catch(function (error) {

                            });
                    });

                    //specialization end

                    //course start

                    $('#courseTable').on('click','.clsCourse',function () {
                        let courseid  =   $(this).data('courseid');
                        axios({
                            method  : 'get',
                            url     : '{{route('retrieve-course-detail')}}',
                            params  : {
                                course_id   :   courseid
                            },
                        })
                            .then(function (response) {
                                let mydata  =   response.data;
                                if(mydata.status==="success"){
                                    $('#edit_course_name').val(mydata.courseDetails['name']);
                                    $('#edit_course_short_code').val(mydata.courseDetails['short_code']);
                                    $('#edit_course_duration').val(mydata.courseDetails['duration']);
                                    $('#edit_course_description').val(mydata.courseDetails['description']);
                                    if(mydata.courseDetails['dept_name']!==null){
                                        $('#editDivCourseDepartment').prop('hidden',false);
                                        $('#edit_course_department').text(mydata.courseDetails['dept_name']);

                                        $('#viewDivCourseDepartment').prop('hidden',false);
                                        $('#view_course_department').text(mydata.courseDetails['dept_name']);
                                    }
                                    else{
                                        $('#editDivCourseDepartment').prop('hidden',true);

                                        $('#viewDivCourseDepartment').prop('hidden',true);
                                    }

                                    if(mydata.courseDetails['special']==0){
                                        $('.editCourseDiv').prop('hidden',false);
                                        $('#edit_course_seat').val(mydata.courseDetails['seat']);
                                        $('#edit_course_type').val(mydata.courseDetails['term_type']).change();
                                        $('#edit_course_type_duration').val(mydata.courseDetails['term_type_duration']);
                                        $('#edit_course_seat').prop('required',true);
                                        $('#edit_course_type').prop('required',true);
                                        $('#edit_course_type_duration').prop('required',true);

                                        $('.viewCourseDiv').prop('hidden',false);
                                        $('#view_course_seat').text(mydata.courseDetails['seat']);
                                        $('#view_course_type').text(mydata.courseDetails['term_type']).change();
                                        $('#view_course_type_duration').text(mydata.courseDetails['term_type_duration']);
                                        $('#view_course_seat').prop('required',true);
                                        $('#view_course_type').prop('required',true);
                                        $('#view_course_type_duration').prop('required',true);
                                    }
                                    else {
                                        $('.editCourseDiv').prop('hidden',true);
                                        $('#edit_course_seat').val('');
                                        $('#edit_course_type').val('');
                                        $('#edit_course_type_duration').val('');
                                        $('#edit_course_seat').prop('required',false);
                                        $('#edit_course_type').prop('required',false);
                                        $('#edit_course_type_duration').prop('required',false);

                                        $('.viewCourseDiv').prop('hidden',true);
                                        $('#view_course_seat').text('');
                                        $('#view_course_type').text('');
                                        $('#view_course_type_duration').text('');
                                        $('#view_course_seat').prop('required',false);
                                        $('#view_course_type').prop('required',false);
                                        $('#view_course_type_duration').prop('required',false);
                                    }

                                    $('#editCourseId').val(courseid);

                                    $('#view_course_name').text(mydata.courseDetails['name']);
                                    $('#view_course_short_code').text(mydata.courseDetails['short_code']);
                                    $('#view_course_duration').text(mydata.courseDetails['duration']);
                                    $('#view_course_description').text(mydata.courseDetails['description']);
                                }
                                else{
                                    alert("error");
                                }
                            })
                            .catch(function (error) {

                            });
                    });

                    $('#course_specialization').on('change', function() {
                        if (this.checked) {
                            $('.specDiv').prop('hidden',true);
                        }
                        else{
                            $('.specDiv').prop('hidden',false);
                        }
                    });
                    //course end

                    //subject start
                    $('#subjectTable').on('click','.clsSubject',function () {
                        let subjectid  =   $(this).data('subjectid');
                        axios({
                            method  : 'get',
                            url     : '{{route('get-subject-detail')}}',
                            params  : {
                                subject_id   :   subjectid
                            },
                        })
                            .then(function (response) {
                                let mydata  =   response.data;
                                if(mydata.status==="success"){
                                    $('#edit_subject_name').val(mydata.subjectDetails['name']);
                                    $('#edit_subject_code').val(mydata.subjectDetails['short_code']);
                                    $('#edit_subject_credit').val(mydata.subjectDetails['credit']);
                                    $('#edit_subject_type').text(mydata.subjectDetails['subject_type']);
                                    $('#edit_student_limit').val(mydata.subjectDetails['student_limit']);
                                    $('#edit_subject_description').val(mydata.subjectDetails['description']);
                                    if (mydata.subjectDetails['subject_type']==="Elective"){
                                        $('#editDivSubStudLimit').prop('hidden',false);
                                        $('#edit_student_limit').prop('required',true);
                                    }
                                    else{
                                        $('#editDivSubStudLimit').prop('hidden',true);
                                        $('#edit_student_limit').prop('required',false);
                                    }

                                    if (mydata.subjectDetails['type']!==null){
                                        $('#en_subject_for').prop('hidden',false);
                                        $('#subject_for').text(mydata.subjectDetails['type']);
                                        $('#subject_for_name').text(mydata.subjectDetails['type_name']);
                                    }
                                    else {
                                        $('#en_subject_for').prop('hidden',true);
                                    }
                                    $('#editSubjectId').val(subjectid);

                                    $('#view_subject_name').text(mydata.subjectDetails['name']);
                                    $('#view_subject_code').text(mydata.subjectDetails['short_code']);
                                    $('#view_subject_credit').text(mydata.subjectDetails['credit']);
                                    $('#view_subject_type').text(mydata.subjectDetails['subject_type']);
                                    $('#view_student_limit').text(mydata.subjectDetails['student_limit']);
                                    $('#view_subject_description').text(mydata.subjectDetails['description']);
                                    if (mydata.subjectDetails['subject_type']==="Elective"){
                                        $('#viewDivSubStudLimit').prop('hidden',false);
                                        $('#view_student_limit').prop('required',true);
                                    }
                                    else{
                                        $('#viewDivSubStudLimit').prop('hidden',true);
                                        $('#view_student_limit').prop('required',false);
                                    }

                                    if (mydata.subjectDetails['type']!==null){
                                        $('#view_en_subject_for').prop('hidden',false);
                                        $('#view_subject_for').text(mydata.subjectDetails['type']);
                                        $('#view_subject_for_name').text(mydata.subjectDetails['type_name']);
                                    }
                                    else {
                                        $('#view_en_subject_for').prop('hidden',true);
                                    }
                                }
                                else{
                                    alert("error");
                                }
                            })
                            .catch(function (error) {

                            });
                    });

                    $('#subject_type').change(function () {
                        let type   =   $(this).val();
                        if(type==="Core"){
                            $('#divSubStudLimit').prop('hidden',true);
                            $('#divSubStudLimit').prop('required',false);
                        }
                        else if(type==="Elective"){
                            $('#divSubStudLimit').prop('hidden',false);
                            $('#divSubStudLimit').prop('required',true);
                        }
                        else{}
                    });

                    $('#enDept').on('change', function() {
                        if (this.checked) {
                            $('#showDept').prop('hidden',false);
                        }
                        else{
                            $('#showDept').prop('hidden',true);
                            $('#showSpecial').prop('hidden',true);
                            $('#enSpecialization').prop('checked',false);
                        }
                    });

                    $('#enSpecialization').on('change', function() {
                        if (this.checked) {
                            $('#showSpecial').prop('hidden',false);
                        }
                        else{
                            $('#showSpecial').prop('hidden',true);
                        }
                    });

                    $('#departmentSubject').change(function () {
                        let dept_id  =  $('#departmentSubject').val();
                        axios({
                            method  :  'get',
                            url     :  "{{route('retrieve-special')}}",
                            params:{
                                dept_id   :   dept_id,
                            },
                        })
                            .then(function (response) {
                                $('#specializationSubject').empty();
                                $.each(response.data.allSpe,function (index,speObj) {
                                    $('#specializationSubject').append('<option value="'+speObj.id+'">'+speObj.name+'</option>')
                                });
                            })
                            .catch(function (error) {

                            })
                    });

                    $(".numeric").keypress(function (e) {
                        if (e.which != 8 && e.which !=	46 && e.which != 0 && (e.which < 48 || e.which > 57)) {
                            return false;
                        }
                    });
                    //subject end

                    /*$('.enableEdit').change(function(){
                        console.log('aa');
                        if ($(this).is(':checked')) {
                            $('.enableEdit').prop('checked', true);
                            $('.clsEnable').prop('disabled',false);
                            $('.clsEnable').removeClass('field-disabled');
                        }
                        else{
                            $('.enableEdit').prop('checked', false);
                            $('.clsEnable').prop('disabled',true);
                            $('.clsEnable').addClass('field-disabled');
                        }
                    });*/

                    //dept start
                    $('#departmentTable').on('click','.clsdept',function () {
                        let deptid  =   $(this).data('deptid');
                        axios({
                            method  : 'get',
                            url     : '{{route("retrieve-dept-details")}}',
                            params  : {
                                depart_id   :   deptid
                            },
                        })
                            .then(function (response) {
                                var mydata  =   response.data;
                                if(mydata.status==="success"){
                                    console.log(mydata.HODName);
                                    $('#edit_department_name').val(mydata.deptDetails['name']);
                                    $('#edit_department_short_code').val(mydata.deptDetails['short_code']);
                                    $('#edit_department_description').val(mydata.deptDetails['description']);
                                    $('#editDeptId').val(deptid);

                                    $('#view_department_name').val(mydata.deptDetails['name']);
                                    $('#view_department_short_code').val(mydata.deptDetails['short_code']);
                                    $('#view_department_description').val(mydata.deptDetails['description']);
                                    $('#view_department_hod').val(mydata.HODName);
                                }
                                else{
                                    alert("error");
                                }
                            })
                            .catch(function (error) {

                            });
                    });

                    //dept end
                    $('.enableEdit').change(function(){
                        console.log('aa');
                        if ($(this).is(':checked')) {
                            $('.enableEdit').prop('checked', true);
                            $('.clsEnable').prop('disabled',false);
                            $('.clsEnable').removeClass('field-disabled');
                        }
                        else{
                            $('.enableEdit').prop('checked', false);
                            $('.clsEnable').prop('disabled',true);
                            $('.clsEnable').addClass('field-disabled');
                        }
                    });
                    $(".clsStatus").on("click",function () {
                        console.log($(this).data('status'));
                        console.log($(this).text());
                        let type       =   "subject";
                        let type_id    =   $(this).data('status');
                        let status     =   $(this).text();
                        axios({
                            method  : 'patch',
                            url     : "{{route('update-type-status')}}",
                            data  : {
                                type     :  type,
                                type_id  :  type_id,
                                status   :   status,
                            },
                        })
                            .then(function (response) {
                                if (response.data.status=="success"){
                                    $('#status'+type_id).removeClass();
                                    $('#status'+type_id).text(response.data.login_status);
                                    if(response.data.login_status=="active"){
                                        $('#status'+type_id).addClass('btn btn-success btn-xs clsStatus');
                                    }
                                    else{
                                        $('#status'+type_id).addClass('btn btn-danger btn-xs clsStatus');
                                    }
                                }
                            })
                            .catch(function (error) {

                            });
                    });
                });

                var path = "{{ route('search-teachers') }}";
                $( "#search" ).autocomplete({
                    source: function( request, response ) {
                        if(request.term.length > 2) {
                            $.ajax({
                                url: path,
                                type: 'GET',
                                dataType: "json",
                                data: {
                                    search: request.term
                                },
                                success: function (data) {
                                    if(!data.length){
                                        var result = [
                                            {
                                                label: 'No matches found',
                                                value: response.term
                                            }
                                        ];
                                        response(result);
                                    }
                                    else{
                                        // normal response
                                        response(data);
                                    }
                                }
                            });
                        }
                    },
                    select: function (event, ui) {
                        $('#search').val(ui.item.id_no);
                        console.log(ui.item);
                        return false;
                    }
                });

                $('.clsSection').click(function () {
                    let sessiondepartment  =   $(this).data('sessiondepartment');
                    console.log(sessiondepartment);
                    $('#deptSession').val(sessiondepartment);
                });

                $('.ClassId').click(function () {
                    let id = $(this).data('id');
                    console.log(id);

                    $("#id").val(id);
                });

            </script>
@endsection

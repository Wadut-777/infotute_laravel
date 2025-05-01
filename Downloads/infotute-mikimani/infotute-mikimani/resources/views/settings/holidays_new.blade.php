@extends('layouts_new.master')
@section('title')
    Holidays
@endsection
@section('custom-css')
    <style>
        .tooltip-toggle::before {
            width: 210px;
        }
    </style>
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Holidays</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Holidays</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('settings.settings_menu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="card">
                        <div class="box-header without-border mt-0">
                            <div class="">
                                <div class="">
                                    <h4 class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">Holidays</h4>
                                    @can('holiday-write')
                                        @if(!in_array('holiday-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div align="right">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalHoliday">+ New Holiday</button>
                                                <a class="btn btn-primary btn-sm" href="{{'holiday-export'}}">Export Holiday</a>
                                            </div>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                @can('holiday-write')
                                    @if(!in_array('holiday-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <form method="POST" enctype="multipart/form-data" action="{{route('holiday-import')}}">
                                            @csrf
                                            <input type="file" name="file" class="form-control">
                                            <a href="{{'holiday-sample'}}" style="font-weight: bold">Download sample</a>
                                            <button type="submit" class="btn btn-success btn-sm" style="float: right; margin-top: 1%">submit</button>
                                        </form>
                                    @endif
                                @endcan
                                <div class="table-responsive">
                                    <table id="subjectTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th class="wd-15p">Sl</th>
                                            <th class="wd-15p">Name</th>
                                            <th class="wd-15p">Date</th>
                                            {{--<th class="wd-15p">Holiday For</th>--}}
                                            <th class="wd-15p">Day(s)</th>
                                            <th class="wd-25p">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        @foreach($allHolidays as $index=>$holiday)
                                            <tr id="holiday{{$holiday->id}}">
                                                <td>{{  ++$index}}</td>
                                                <td>
                                                    <span>{{$holiday->title}}</span>
                                                </td>
                                                <td>
                                                    <span>{{\Carbon\Carbon::parse($holiday->date)->format('d F Y')}}</span>
                                                    @if($holiday->end_date<>null)
                                                         - <span>{{\Carbon\Carbon::parse($holiday->end_date)->format('d F Y')}}</span>
                                                    @endif
                                                </td>
                                                {{--<td>
                                                    <a data-bs-toggle="modal" data-bs-target="#Details"><i class="fa fa-info-circle" onclick="retrieveDetails('{{$holiday->id}}')" aria-hidden="true"></i></a>
                                                        @if($holiday->student_all == 1)
                                                           <span class="badge badge-pill badge-secondary">Student</span>
                                                        @endif
                                                        @if($holiday->student_all == 0)
                                                                    @foreach($holiday_class as $class)
                                                                        @if($holiday->id==$class->holiday_id)
                                                                    <span class="badge badge-pill badge-secondary">
                                                                            {{$class->name}}</span>
                                                                @endif
                                                                    @endforeach
                                                        @endif
                                                        @if($holiday->teacher_all == 1)
                                                            <span class="badge badge-pill badge-secondary">Teacher</span>
                                                        @endif
                                                        @if($holiday->teacher_all == 0)
                                                                @foreach($holiday_teacher as $teacher)
                                                                    @if($holiday->id==$teacher->holiday_id)
                                                                    <span class="badge badge-pill badge-secondary">
                                                                        {{$teacher->category_type}}</span>
                                                                @endif
                                                                    @endforeach
                                                        @endif
                                                        @if($holiday->staff_all == 1)
                                                            <span class="badge badge-pill badge-secondary">Staff</span>
                                                        @endif
                                                        @if($holiday->staff_all == 0)
                                                            @foreach($holiday_staff as $staff)
                                                                @if($holiday->id==$staff->holiday_id)
                                                                    <span class="badge badge-pill badge-secondary">{{$staff->category_type}}</span>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                </td>--}}
                                                <td>
                                                    @if($holiday->end_date<>null)
                                                        {{\Carbon\Carbon::parse($holiday->end_date)->diffInDays(\Carbon\Carbon::parse($holiday->date))+1}}
                                                    @else
                                                        <span>1</span>
                                                    @endif

                                                </td>
                                                <td>
                                                    <a class="tooltip-toggle" data-tooltip="holiday for" data-bs-toggle="modal" data-bs-target="#Details"><i class="fa fa-info-circle" onclick="retrieveDetails('{{$holiday->id}}')" aria-hidden="true" style="color: blue"></i></a>&nbsp;&nbsp;
                                                    {{--@if(\Carbon\Carbon::parse($holiday->date)->gt(\Carbon\Carbon::now()))--}}
                                                        <a class="tooltip-toggle" data-tooltip="Update" data-bs-toggle="modal" data-bs-target="#UpdateHoliday"><i class="fa fa-eye updateHoliday" style="color: #00aeff" data-title="{{$holiday->title}}" data-description="{{$holiday->description}}" data-holiday_update="{{$holiday->id}}" data-date_update="{{$holiday->date}}" data-to_date_update="{{$holiday->end_date}}"></i></a>&nbsp;
                                                        <a class="tooltip-toggle" data-tooltip="Delete" data-bs-toggle="modal" data-bs-target="#DeleteHoliday"><i class="fa fa-trash deleteHoliday" style="color: #FF0000" data-holiday="{{$holiday->id}}" data-date="{{$holiday->date}}" data-to_date="{{$holiday->end_date}}"></i></a>
                                                   {{-- @endif--}}

                                                </td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>

                                {{--{!! $calendar->calendar() !!}
                                {!! $calendar->script() !!}--}}


                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <div class="modal fade" id="modalHoliday" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">Add Holiday</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-holiday')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control" name="holiday_name" required value="{{old("holiday_name")}}">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Start Date</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="date" class="form-control" name="holiday_date" required value="{{old("holiday_date")}}">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">End Date</label>
                                        {{--                                        <span style="color: #ff0000">*</span>--}}
                                        <input type="date" class="form-control" name="holiday_date_end" value="{{old("holiday_date_end")}}">
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea class="form-control" name="holiday_description" rows="2">{{old("holiday_description")}}</textarea>
                                    </div>
                                </div>
                            </div>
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

                            <div class="form-check">
                                <input class="filled-in chk-col-primary" type="checkbox" id="holiday_student" name="" >
                                <label class="form-check-label" for="holiday_student">student</label>
                            </div>
                            <div id="studentRadio" hidden>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="holiday_for_stu" id="all_student" value="all_student">
                                <label class="form-check-label" for="all_student">all</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="holiday_for_stu" id="class" value="student">
                                <label class="form-check-label" for="class">Class</label>
                            </div>
                            </div>
                            <div class="form-group" id="ClassDiv" hidden>
                                <label class="text-success form-label ">select class</label>
                                <select name="class[]" style="width: 100%" class="form-control select2" multiple>
                                    @foreach($allClass as $singleClass)
                                        <option value="{{$singleClass->class_id}}">{{$singleClass->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-check">
                                <input class="filled-in chk-col-primary" type="checkbox" id="holiday_teacher" name="">
                                <label class="form-check-label" for="holiday_teacher">teacher</label>
                            </div>
                            <div id="teacherRadio" hidden>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="holiday_for_tea" id="all_teacher" value="all_teacher">
                                <label class="form-check-label" for="all_teacher">all</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="holiday_for_tea" id="tea_category" value="tea_category">
                                <label class="form-check-label" for="tea_category">Category</label>
                            </div>
                            </div>
                            <div class="form-group" id="TeacherDiv" hidden>
                                <label class="text-success form-label ">select category</label>
                                <select name="teacher[]" style="width: 100%" class="form-control select2" multiple>
                                    @foreach($teacher_category as $singleTeacher)
                                        <option value="{{$singleTeacher->id}}">{{$singleTeacher->category_type}}</option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="form-check">
                                <input class="filled-in chk-col-primary" type="checkbox" id="holiday_staff" name="">
                                <label class="form-check-label" for="holiday_staff">staff</label>
                            </div>
                            <div id="staffRadio" hidden>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="holiday_for_sta" id="all_staff" value="all_staff">
                                <label class="form-check-label" for="all_staff">all</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="holiday_for_sta" id="sta_category" value="sta_category">
                                <label class="form-check-label" for="sta_category">Category</label>
                            </div>
                            </div>
                            <div class="form-group" id="StaffDiv" hidden>
                                <label class="text-success form-label ">select category</label>
                                <select name="staff[]" style="width: 100%" class="form-control select2" multiple>
                                    @foreach($staff_category as $singleStaff)
                                        <option value="{{$singleStaff->id}}">{{$singleStaff->category_type}}</option>
                                    @endforeach
                                </select>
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

        <div class="modal fade" id="UpdateHoliday" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">Update Holiday</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('update-holiday')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Name</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control" name="holiday_name_update" required  id="subject_name">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Start Date</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="date" class="form-control gradingsAss " name="holiday_date_update" id="holiday_date" required>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">End Date</label>
                                        <input type="date" class="form-control gradingsAss " name="holiday_date_end_update" id="holiday_date_end" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="text-success form-label">Description</label>
                                        <textarea class="form-control" name="holiday_description_update" id="holiday_description" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 allteacher" style="margin-top: 1.5%" hidden>
                                    <div class="form-group">
                                        <label class="text-success form-label">Select Student Status</label>
                                        <select class="form-control" name="attendance_status" style="width: 100%">
                                            <option disabled selected>Select</option>
                                            @foreach($AttendanceStatus as $status)
                                                <option value={{$status->id}}>{{$status->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label">Select Teacher Status</label>
                                        <select class="form-control" name="attendance_status_tea" style="width: 100%">
                                            <option disabled selected>Select</option>
                                            @foreach($AttendanceStatusTeacher as $status)
                                                <option value={{$status->id}}>{{$status->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label">Select Staff Status</label>
                                        <select class="form-control" name="attendance_status_staff" style="width: 100%">
                                            <option disabled selected>Select</option>
                                            @foreach($AttendanceStatusStaff as $status)
                                                <option value={{$status->id}}>{{$status->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type" id="all" value="all">
                                            <label class="form-check-label" for="all">All</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type" id="absent" value="absent">
                                            <label class="form-check-label" for="absent">Absent</label>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <input type="hidden" id="date_update" name="date_update" value="">
                            <input type="hidden" id="to_date_update" name="to_date_update" value="">
                            <input type="hidden" id="holiday_id_update" name="holiday_id_update" value="">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="Details" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Holiday For</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form>
                        <div class="modal-body">
                            <div class="row" style="font-size: 20px">
                                <label class="text-success form-label" id="holiday_for_class"></label>
                                <label class="text-success form-label" id="holiday_for_tea"></label>
                               {{-- <label class="text-success form-label" id="holiday_for_sta"></label>--}}
                                <label class="text-success form-label" id="student_all"></label>
                                <label class="text-success form-label" id="teacher_all"></label>
                                <label class="text-success form-label" id="staff_all"></label>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="DeleteHoliday" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Delete Holiday</h4>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('delete-holiday')}}">
                    @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group">
                                    <label class="text-success form-label">Select Student Status</label>
                                    <select class="form-control" name="attendance_status" style="width: 100%">
                                        <option disabled selected>Select</option>
                                        @foreach($AttendanceStatus as $status)
                                            <option value={{$status->id}}>{{$status->status_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Select Teacher Status</label>
                                    <select class="form-control" name="attendance_status_tea" style="width: 100%">
                                        <option disabled selected>Select</option>
                                        @foreach($AttendanceStatusTeacher as $status)
                                            <option value={{$status->id}}>{{$status->status_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Select Staff Status</label>
                                    <select class="form-control" name="attendance_status_staff" style="width: 100%">
                                        <option disabled selected>Select</option>
                                        @foreach($AttendanceStatusStaff as $status)
                                            <option value={{$status->id}}>{{$status->status_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <input type="hidden" id="date" name="date" value="">
                                <input type="hidden" id="to_date" name="to_date" value="">
                                <input type="hidden" id="holiday_id" name="holiday_id" value="">
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

        <!-- End Footer-->

@endsection
@section('custom-script')
    <script>
        $(function() {
           {{--/*$('#calendar-{{$calendar->getId()}}').fullCalendar({--}}
           {{--     selectable: true,--}}
           {{--     header: {--}}
           {{--         left: 'prev,next today',--}}
           {{--         center: 'title',--}}
           {{--         right: 'month,agendaWeek,agendaDay'--}}
           {{--     },--}}
           {{--     dayClick: function(date) {--}}
           {{--         alert('clicked ' + date.format());--}}
           {{--     },--}}

           {{-- });*/--}}

           {{-- /*$('#calendar-{{$calendar->getId()}}').fullCalendar({--}}
           {{--     "header":{--}}
           {{--         "left":"prev,next today","center":"title","right":"month,agendaWeek,agendaDay"--}}
           {{--     },--}}
           {{--     "eventLimit":true,--}}
           {{--     "firstday":1,--}}
           {{--     "eventClick":function(event) {--}}
           {{--         if(confirm('Do you want to delete ? ')) {--}}
           {{--             alert(event.id)--}}
           {{--         }},--}}
           {{--     "events":[--}}
           {{--         {"id":"holiday1","title":"Republic Day","allDay":true,"start":"2021-01-26T00:00:00+05:30","end":"2021-01-26T00:00:00+05:30","color":"#FF0000"},--}}
           {{--         {"id":"holiday2","title":"Holiday 1","allDay":true,"start":"2021-02-01T00:00:00+05:30","end":"2021-02-01T00:00:00+05:30","color":"#FF0000"}--}}
           {{--     ]--}}
           {{-- });*/--}}

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

        });

        $('.deleteHoliday').click(function () {
            if(confirm("Do you want to delete ? ")){
                let holiday =   $(this).data('holiday');
                let holidayDate =   $(this).data('date');
                let holidayToDate =   $(this).data('to_date');
                $("#holiday_id").val(holiday);
                $("#date").val(holidayDate);
                $("#to_date").val(holidayToDate);
                console.log(holidayDate);
                /*axios({
                    method  : 'delete',
                    url     : '{{route('delete-holiday')}}',
                    data  : {
                        holiday_id   :   holiday
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            $('#holiday'+holiday).remove();
                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {

                    });*/
            }

        });

        $('.updateHoliday').click(function () {
            let holidayUpdate =   $(this).data('holiday_update');
            let holidayDateUpdate =   $(this).data('date_update');
            let holidayToDateUpdate =   $(this).data('to_date_update');
            let holidaytitle =   $(this).data('title');
            let holidayDescription =   $(this).data('description');
            $("#holiday_id_update").val(holidayUpdate);
            $("#date_update").val(holidayDateUpdate);
            $("#to_date_update").val(holidayToDateUpdate);
            $("#subject_name").val(holidaytitle);
            $("#holiday_date").val(holidayDateUpdate);
            $("#holiday_date_end").val(holidayToDateUpdate);
            $("#holiday_description").val(holidayDescription);
        });

        $('#holiday_student').on('change', function () {
            if (this.checked) {
                $('#studentRadio').prop('hidden', false);
            }
            else{
                $('#studentRadio').prop('hidden', true);
            }
        });

        $('#holiday_teacher').on('change', function () {
            if (this.checked) {
                $('#teacherRadio').prop('hidden', false);
            }
            else{
                $('#teacherRadio').prop('hidden', true);
            }
        });

        $('#holiday_staff').on('change', function () {
            if (this.checked) {
                $('#staffRadio').prop('hidden', false);
            }
            else{
                $('#staffRadio').prop('hidden', true);
            }
        });

        $('input[type="radio"]').change(function(){
            if (this.value == "student"){
                $('#ClassDiv').prop('hidden',false);
            }else if (this.value == "all_student"){
                $('#ClassDiv').prop('hidden',true);
            }
            else if (this.value == "tea_category"){
                $('#TeacherDiv').prop('hidden',false);
            }
            else if (this.value == "all_teacher"){
                $('#TeacherDiv').prop('hidden',true);
            }
            else if (this.value == "sta_category"){
                $('#StaffDiv').prop('hidden',false);
            }
            else if (this.value == "all_staff"){
                $('#StaffDiv').prop('hidden',true);
            }
        });

        function retrieveDetails(Id) {
            console.log(Id);
            let TypeId    =   Id;
           /* let Type      =   HolidayType;*/
            $.ajax({
                method   : "GET",
                url      : "{{route('retrieve-holiday')}}",
                dataType : "json",
                data: {
                    TypeId      : TypeId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    $('#holiday_for_class').text(response.class_name);
                    $('#holiday_for_tea').text(response.teacher_cat);
                    /*$('#holiday_for_sta').text(response.staff_cat);*/
                    if(response.student_all==1){
                        $('#student_all').text('for all student');
                    }
                    else{
                        $('#student_all').text('');
                    }
                    if(response.teacher_all==1){
                        $('#teacher_all').text('for all teacher');
                    }
                    else{
                        $('#teacher_all').text('');
                    }
                    if(response.staff_all==1){
                        $('#staff_all').text('for all staff');
                    }
                    else{
                        $('#staff_all').text('');
                    }
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        $('.gradingsAss').change(function () {
            var holiday_date = $("#holiday_date").val();
            var holiday_date_end = $("#holiday_date_end").val();
            var date_update = $("#date_update").val();
            var to_date_update = $("#to_date_update").val();

            if(holiday_date > date_update || to_date_update > holiday_date_end){
                $('.allteacher').prop('hidden',false);
            }
            else{
                $('.allteacher').prop('hidden',true);
            }

            console.log($("#holiday_date").val(), $("#holiday_date_end").val(), $("#date_update").val(), $("#to_date_update").val());
        });
    </script>
@endsection








@extends('layouts.UI.master')
@section('title')
    Notice
@endsection
@section('custom-style')
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="margin-top: 56px">
                <h4 class="page-title">Notice Board</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Notice Board</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Notices</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="col-sm-12 col-md-12  col-xl-12">
                            <div class="card-body">
                                <div class="float-right">
                                    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#addnotice"> New Notice</button>
                                </div>

                                <div class="table-responsive">
                                    <table id="noticeTable" class="table card-table table-vcenter text-nowrap data-table">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Title</th>
                                            <th>Published To</th>
                                            <th>Attachment</th>
                                            <th>Notify</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        @php $sl=0; @endphp

                                        @foreach($allNotices as $singleNotice)
                                            @php $sl++; @endphp
                                            <tr id="singleNotice{{$singleNotice->id}}">
                                                <td>{{$sl}}</td>
                                                <td>{{\Carbon\Carbon::parse($singleNotice->start_date)->format('d/m/Y')}}</td>
                                                <td>{{\Carbon\Carbon::parse($singleNotice->end_date)->format('d/m/Y')}}</td>
                                                <td>{{$singleNotice->title}}</td>
                                                <td>
                                                    @if($singleNotice->students==1)
                                                        <span class="badge badge-pill badge-secondary">Student</span>
                                                    @endif
                                                    @if($singleNotice->parents==1)
                                                        <span class="badge badge-pill badge-secondary">Parents</span>
                                                    @endif
                                                    @if($singleNotice->teachers==1)
                                                        <span class="badge badge-pill badge-secondary">Teachers</span>
                                                    @endif
                                                    @if($singleNotice->staffs==1)
                                                        <span class="badge badge-pill badge-secondary">Staffs</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{asset('storage/notices/'.$singleNotice->attachment)}}" target="_blank">attachment</a>
                                                </td>
                                                <td>
                                                    @if($singleNotice->notification==1)
                                                        <a href="">Notify</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    <i class="fa fa-eye clsNotice" style="color:#0b7ec4" aria-hidden="true" data-toggle="modal" data-target="#viewNotice" data-noticeid="{{$singleNotice->id}}"></i>
                                                    @can('notice-write')
                                                        @if(!in_array('notice-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <i class="fa fa-edit clsNotice" style="color:blue" aria-hidden="true" data-toggle="modal" data-target="#editNotice" data-noticeid="{{$singleNotice->id}}"></i>
                                                            <i class="fa fa-trash" style="color:red" aria-hidden="true" onclick="deleteNotice('{{$singleNotice->id}}')"></i>
                                                        @endif
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
                                <!-- table-responsive -->
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- End Footer-->
    </div>

    <!--view Notice Modal -->
    <div class="modal fade" id="viewNotice" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="example-Modal3">View Notices</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="recipient-name" class="form-control-label">Publish Type : </label>
                        <span id="view_pub_type"></span>
                    </div>
                    <div class="form-group divPubs" id="divPubs" hidden>
                        <span id="display_publish" class="display_publish"></span>
                    </div>

                    <div class="form-group">
                        <label for="recipient-name" class="form-control-label">Publish To</label>
                        <div class="form-check-inline">
                            <label class="form-check-label" for="check1">
                                <label><input type="checkbox" class="form-check-input" id="view_student" name="publish[]" value="students" disabled><span>Students</span></label>
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label" for="check1">
                                <label><input type="checkbox" class="form-check-input" id="view_teacher" name="publish[]" value="teachers" disabled><span>Teachers</span></label>
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label" for="check1">
                                <label><input type="checkbox" class="form-check-input" id="view_parent" name="publish[]" value="parents" disabled><span>Parents</span></label>
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label" for="check1">
                                <label><input type="checkbox" class="form-check-input" id="view_staff" name="publish[]" value="staffs" disabled><span>Staffs</span></label>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">Title</label>
                        <label class="form-control" id="view_title">Title</label>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Start Date</label>
                                <label class="form-control" id="view_start_date">Title</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="form-control-label">End Date</label>
                                <label class="form-control" id="view_end_date">Title</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="form-control-label">Description</label>
                        <label class="form-control" id="view_description">Title</label>
                    </div>
                    <div class="form-group">
                        <div class="form-check-inline">
                            <label class="form-check-label" for="check1">
                                <label><input type="checkbox" id="view_notification" class="form-check-input" disabled><span>Notify via email</span></label>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @can('notice-write')
        @if(!in_array('notice-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
            <!--edit Notice Modal -->
            <div class="modal fade" id="editNotice" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route("update-notice")}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="example-Modal3">Edit Notices</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="form-control-label">Publish Type</label>
                                    <div id="divPubDepartment" class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" id="edit_department" name="pub_type" value="departments"><span>Departments</span></label>
                                        </label>
                                    </div>
                                    <div id="divPubCourse" class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" id="edit_course" name="pub_type" value="courses"><span>Courses</span></label>
                                        </label>
                                    </div>
                                    <div id="divPubSpecialization" class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" id="edit_specialization" name="pub_type" value="specializations"><span>Specializations</span></label>
                                        </label>
                                    </div>
                                    <div id="divPubClass" class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" id="edit_class" name="pub_type" value="class_sections"><span>Class-Sections</span></label>
                                        </label>
                                    </div>
                                    <div id="divPubAll" class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" id="edit_all" name="pub_type" value="all"><span>all</span></label>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group divPubs" id="divPubs" hidden>
                                    <span id="display_publish" class="display_publish"></span>
                                </div>

                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="form-control-label">Publish To</label>
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" id="edit_student" name="publish[]" value="students"><span>Students</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" id="edit_teacher" name="publish[]" value="teachers"><span>Teachers</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" id="edit_parent" name="publish[]" value="parents"><span>Parents</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" id="edit_staff" name="publish[]" value="staffs"><span>Staffs</span></label>
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="form-control-label">Title</label>
                                    <input type="text" class="form-control" id="edit_title" name="title" value="{{old('title')}}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="form-control-label">Start Date</label>
                                            <input type="date" class="form-control" id="edit_start_date" name="start_date" value="{{old('start_date')}}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="form-control-label">End Date</label>
                                            <input type="date" class="form-control" id="edit_end_date" name="end_date" value="{{old('end_date')}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="message-text" class="form-control-label">Attachment</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="attachment">
                                        <label class="custom-file-label">choose a file</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="message-text" class="form-control-label">Description</label>
                                    <textarea class="form-control" id="edit_description" name="description">{{old('description')}}</textarea>
                                </div>
                                <div class="form-group">
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" id="edit_notification" class="form-check-input" name="notification"><span>Notify via email</span></label>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" id="notice_id" name="notice_id" value="">
                                <button type="submit" class="btn btn-secondary">Update</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!--add Notice Modal -->
            <div class="modal fade" id="addnotice" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route("save-notice")}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="example-Modal3">Add New Notices</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="form-control-label">Publish Type</label>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" name="pub_type" value="departments"><span>Departments</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" name="pub_type" value="courses"><span>Courses</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" name="pub_type" value="specializations"><span>Specializations</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" name="pub_type" value="class_sections"><span>Class-Sections</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <label><input type="radio" class="form-check-input" name="pub_type" value="all" checked><span>All</span></label>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group" id="divDepartment" hidden>
                                    <label for="" class="form-control-label">Department</label>
                                    <select name="departments[]" id="department" class="form-control select2" multiple style="width: 100%">
                                        @foreach($allDepartments as $dept)
                                            <option value="{{$dept->id}}">{{$dept->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group" id="divCourse" hidden>
                                    <label for="" class="form-control-label">Course</label>
                                    <select name="courses[]" id="course" class="form-control select2" multiple style="width: 100%">
                                        @foreach($allCourses as $crs)
                                            <option value="{{$crs->id}}">{{$crs->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group" id="divSpecialization" hidden>
                                    <label for="" class="form-control-label">Specialization</label>
                                    <select name="specializations[]" id="specialization" class="form-control select2" multiple style="width: 100%">
                                        @foreach($allSpecialization as $spec)
                                            <option value="{{$spec->id}}">{{$spec->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group" id="divClassSection" hidden>
                                    <label for="" class="form-control-label">Class-Section</label>
                                    <select name="class_sections[]" id="class_section" class="form-control select2" multiple style="width: 100%">
                                        @foreach($allClasses as $cls)
                                            <option value="{{$cls->id}}">{{$cls->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="form-control-label">Publish To</label>
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" name="publish[]" value="students"><span>Students</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" name="publish[]" value="teachers"><span>Teachers</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" name="publish[]" value="parents"><span>Parents</span></label>
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" name="publish[]" value="staffs"><span>Staffs</span></label>
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="form-control-label">Title</label>
                                    <input type="text" class="form-control" id="" name="title" value="{{old('title')}}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="form-control-label">Start Date</label>
                                            <input type="date" class="form-control" id="" name="start_date" value="{{old('start_date')}}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="form-control-label">End Date</label>
                                            <input type="date" class="form-control" id="" name="end_date" value="{{old('end_date')}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="message-text" class="form-control-label">Attachment</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="attachment" required>
                                        <label class="custom-file-label">choose a file</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="message-text" class="form-control-label">Description</label>
                                    <textarea class="form-control" id="message-text" name="description">{{old('description')}}</textarea>
                                </div>
                                <div class="form-group">
                                    <div class="form-check-inline">
                                        <label class="form-check-label" for="check1">
                                            <label><input type="checkbox" class="form-check-input" name="notification"><span>Notify via email</span></label>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-secondary">save</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endcan

@endsection

@section('custom-script')
    <script>

        function deleteNotice(nID) {
            var check   =   confirm('Do you want to delete ? ');
            if(check===true){
                $.ajax({
                    method  :   "POST",
                    url     :   "{{route('delete-notice')}}",
                    dataType:   "json",
                    data    :   {
                        'noticeID'  :   nID,
                        "_token"    :   "{{ csrf_token() }}",
                    },
                    beforeSend:function () {
                        console.log("before send");
                    },
                    success:function (response) {
                        if(response.status==="success"){
                            console.log("success");
                            alert('Notice deleted successfully');
                            $('#singleNotice'+nID).remove();
                        }
                        else{
                            alert('Something went wrong');
                        }
                    },
                    error:function () {
                        console.log("error")
                    }
                });
            }

        }

        $(function () {

            $('#noticeTable').on('click','.clsNotice',function () {
                let noticeid  =   $(this).data('noticeid');
                axios({
                    method  : 'get',
                    url     : '{{route('retrieve-notice-details')}}',
                    params  : {
                        notice_id   :   noticeid
                    },
                })
                    .then(function (response) {
                        let mydata  =   response.data;
                        if(mydata.status==="success"){
                            //edit start
                            $('#notice_id').val(noticeid);
                            $('#edit_title').val(mydata.notice_details['title']);
                            $('#edit_start_date').val(mydata.notice_details['start_date']);
                            $('#edit_end_date').val(mydata.notice_details['end_date']);
                            $('#edit_description').val(mydata.notice_details['description']);
                            if(mydata.notice_details['notification']==1){
                                $('#edit_notification').prop('checked',true).change();
                                $('#view_notification').prop('checked',true).change();
                            }
                            else {
                                $('#edit_notification').prop('checked',false).change();
                                $('#view_notification').prop('checked',false).change();
                            }
                            if (mydata.notice_details['students']==1){
                                $('#edit_student').prop('checked',true).change();
                                $('#view_student').prop('checked',true).change();
                            }
                            else {
                                $('#edit_student').prop('checked',false).change();
                                $('#view_student').prop('checked',false).change();
                            }
                            if (mydata.notice_details['staffs']==1){
                                $('#edit_staff').prop('checked',true).change();
                                $('#view_staff').prop('checked',true).change();
                            }
                            else {
                                $('#edit_staff').prop('checked',false).change();
                                $('#view_staff').prop('checked',false).change();
                            }
                            if (mydata.notice_details['parents']==1){
                                $('#edit_parent').prop('checked',true).change();
                                $('#view_parent').prop('checked',true).change();
                            }
                            else {
                                $('#edit_parent').prop('checked',false).change();
                                $('#view_parent').prop('checked',false).change();
                            }
                            if (mydata.notice_details['teachers']==1){
                                $('#edit_teacher').prop('checked',true).change();
                                $('#view_teacher').prop('checked',true).change();
                            }
                            else {
                                $('#edit_teacher').prop('checked',false).change();
                                $('#view_teacher').prop('checked',false).change();
                            }
                            if (mydata.notice_details['all']==0){
                                $('#edit_all').prop('checked',true).change();
                                $('#divPubAll').prop('hidden',false);
                                $('.divPubs').prop('hidden',true);
                                $('#view_pub_type').text("All");
                            }
                            else {
                                $('#edit_all').prop('checked',false).change();
                                $('#divPubAll').prop('hidden',true);
                                $('.divPubs').prop('hidden',false);
                                $('#view_pub_type').text("All");
                            }
                            $('.display_publish').text("");
                            if (mydata.publish_types['courses']!==null){
                                $('#edit_course').prop('checked',true).change();
                                $('#divPubCourse').prop('hidden',false);
                                $('#view_pub_type').text("Courses");
                                $.each(mydata.publish_types['courses'],function (k,v) {
                                    if (k===0){
                                        $('.display_publish').append(v['name']);
                                    }
                                    else{
                                        $('.display_publish').append(", "+v['name']);
                                    }
                                })
                            }
                            else {
                                $('#edit_course').prop('checked',false).change();
                                $('#divPubCourse').prop('hidden',true);
                            }
                            if (mydata.publish_types['specializations']!==null){
                                $('#edit_specialization').prop('checked',true).change();
                                $('#divPubSpecialization').prop('hidden',false);
                                $('#view_pub_type').text("Specializations");
                                $.each(mydata.publish_types['specializations'],function (k,v) {
                                    if (k===0){
                                        $('.display_publish').append(v['name']);
                                    }
                                    else{
                                        $('.display_publish').append(", "+v['name']);
                                    }
                                })
                            }
                            else {
                                $('#edit_specialization').prop('checked',false).change();
                                $('#divPubSpecialization').prop('hidden',true);
                            }
                            if (mydata.publish_types['departments']!==null){
                                $('#edit_department').prop('checked',true).change();
                                $('#divPubDepartment').prop('hidden',false);
                                $('#view_pub_type').text("Departments");
                                $.each(mydata.publish_types['departments'],function (k,v) {
                                    if (k===0){
                                        $('.display_publish').append(v['name']);
                                    }
                                    else{
                                        $('.display_publish').append(", "+v['name']);
                                    }
                                })
                            }
                            else {
                                $('#edit_department').prop('checked',false).change();
                                $('#divPubDepartment').prop('hidden',true);
                            }
                            if (mydata.publish_types['classes']!==null){
                                $('#edit_class').prop('checked',true).change();
                                $('#divPubClass').prop('hidden',false);
                                $('#view_pub_type').text("Classes");
                                $.each(mydata.publish_types['classes'],function (k,v) {
                                    if (k===0){
                                        $('.display_publish').append(v['name']);
                                    }
                                    else{
                                        $('.display_publish').append(", "+v['name']);
                                    }
                                })
                            }
                            else {
                                $('#edit_class').prop('checked',false).change();
                                $('#divPubClass').prop('hidden',true);
                            }
                            //edit end
                            //view start
                            $('#view_title').text(mydata.notice_details['title']);
                            $('#view_start_date').text(mydata.notice_details['start_date']);
                            $('#view_end_date').text(mydata.notice_details['end_date']);
                            $('#view_description').text(mydata.notice_details['description']);
                            //view end

                        }
                        else{
                            alert("error");
                        }
                    })
                    .catch(function (error) {

                    });
            });

            $('input[type=radio][name=pub_type]').change(function() {
                $('#divDepartment').prop('hidden',true);
                $('#divSpecialization').prop('hidden',true);
                $('#divCourse').prop('hidden',true);
                $('#divClassSection').prop('hidden',true);
                if (this.value == "departments") {
                    $('#divDepartment').prop('hidden',false);
                }
                else if (this.value == "courses") {
                    $('#divCourse').prop('hidden',false);
                }
                else if (this.value == "specializations") {
                    $('#divSpecialization').prop('hidden',false);
                }
                else if (this.value == "class_sections") {
                    $('#divClassSection').prop('hidden',false);
                }
                else if (this.value == "all") {
                }
                else {
                    alert("other");
                }
            });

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
        })
    </script>
@endsection

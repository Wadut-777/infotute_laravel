@extends('layouts_new.master')
@section('title')
    Notice
@endsection
@section('custom-style')
    <style>
    #gif{
    display: none;
    position: fixed;
    width: 100%;
    top: 30%;
    left: 50%;
    z-index: 999;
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
                            <img src="{{asset("/new_UI/images/notice board.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Notice Board</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Notice Board</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Notices</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="box">
                        <div class="col-sm-12 col-md-12  col-xl-12">
                            <div class="box-body">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    @can('notice-write')
                                        @if(!in_array('notice-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addnotice">
                                                <i class="fs-6" data-feather="plus"></i>
                                                <div class="d-inline pt-1">New Notice</div>
                                            </button>
                                        @endif
                                    @endcan
                                </div>
                                <div class="table-responsive">
                                    <table id="noticeTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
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
                                        <tbody style="text-align: center">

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
                                                        <span class="badge badge-pill badge-primary">Student</span>
                                                    @endif
                                                    @if($singleNotice->parents==1)
                                                        <span class="badge badge-pill badge-primary">Parents</span>
                                                    @endif
                                                    @if($singleNotice->teachers==1)
                                                        <span class="badge badge-pill badge-primary">Teachers</span>
                                                    @endif
                                                    @if($singleNotice->staffs==1)
                                                        <span class="badge badge-pill badge-primary">Staffs</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($singleNotice->attachment)
                                                    <a href="{{asset('storage/notices/converted/'.$singleNotice->attachment)}}" target="_blank">attachment</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($singleNotice->notification==1)
                                                        <a href="">Notify</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a class="tooltip-toggle" data-tooltip="View" data-bs-toggle="modal" data-bs-target="#viewNotice"><i class="clsNotice glyphicon glyphicon-eye-open" data-noticeid="{{$singleNotice->id}}" style="color: #1bafec"></i></a>&nbsp;
                                                    @can('notice-write')
                                                        @if(!in_array('notice-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a class="tooltip-toggle" data-tooltip="Edit" data-bs-toggle="modal" data-bs-target="#editNotice"><i class="clsNotice ti ti-pencil" data-noticeid="{{$singleNotice->id}}" style="color: #bd22bd"></i></a>&nbsp;
                                                            <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" onclick="deleteNotice('{{$singleNotice->id}}')" style="color: red"></i></a>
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
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" id="example-Modal3" style="color: black">View Notices</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="recipient-name" class="text-success form-label">Publish Type : </label>
                        <span id="view_pub_type"></span>
                    </div>
                    <div class="form-group divPubs" id="divPubs" hidden>
                        <span id="display_publish" class="display_publish"></span>
                    </div>

                    <div class="form-group">
                        <label for="recipient-name" class="text-success form-label">Publish To</label>
                        <div class="form-check-inline">
                            <input class="filled-in chk-col-primary" type="checkbox" id="view_student" name="publish[]" value="students" disabled>
                            <label class="text-success form-label" for="view_student">Students</label>
                        </div>
                        <div class="form-check-inline">
                            <input class="filled-in chk-col-primary" type="checkbox" id="view_teacher" name="publish[]" value="teachers" disabled>
                            <label class="text-success form-label" for="view_teacher">Teachers</label>
                        </div>
                        <div class="form-check-inline">
                            <input class="filled-in chk-col-primary" type="checkbox" id="view_parent" name="publish[]" value="parents" disabled>
                            <label class="text-success form-label" for="view_parent">Parents</label>
                        </div>
                        <div class="form-check-inline">
                            <input class="filled-in chk-col-primary" type="checkbox" id="view_staff" name="publish[]" value="staffs" disabled>
                            <label class="text-success form-label" for="view_staff">Staffs</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="text-success form-label">Title</label>
                        <label class="form-control" id="view_title"></label>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label">Start Date</label>
                                <label class="form-control" id="view_start_date"></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient-name" class="text-success form-label">End Date</label>
                                <label class="form-control" id="view_end_date"></label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="text-success form-label">Description</label>
                        <label class="form-control" id="view_description"></label>
                    </div>
                    <div class="form-group">
                        <div class="form-check-inline">
                            <input class="filled-in chk-col-primary" type="checkbox" id="view_notification" name="publish[]" value="staffs" disabled>
                            <label class="text-success form-label" for="view_notification">Notify via email</label>
                        </div>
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

    @can('notice-write')
        @if(!in_array('notice-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
            <!--edit Notice Modal -->
            <div class="modal fade" id="editNotice" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route("update-notice")}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="example-Modal3" style="color: black">Edit Notices</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="text-success form-label">Publish Type</label>
                                    <div id="divPubDepartment" class="form-check-inline">
                                        <input class="form-check-input" type="radio" id="edit_department" name="pub_type" value="departments">
                                        <label class="text-success form-label" for="edit_department">Departments</label>
                                    </div>
                                    <div id="divPubCourse" class="form-check-inline">
                                        <input class="form-check-input" type="radio" id="edit_course" name="pub_type" value="courses">
                                        <label class="text-success form-label" for="edit_course">Courses</label>
                                    </div>
                                    <div id="divPubSpecialization" class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="edit_specialization"  name="pub_type" value="specializations">
                                        <label class="text-success form-label" for="edit_specialization">Specializations</label>
                                    </div>
                                    <div id="divPubClass" class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="edit_class" name="pub_type" value="class_sections">
                                        <label class="text-success form-label" for="edit_class">Class-Sections</label>
                                    </div>
                                    <div id="divPubAll" class="form-check-inline">
                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="edit_all" name="pub_type" value="all">
                                        <label class="text-success form-label" for="edit_all">all</label>
                                    </div>
                                </div>
                                <div class="form-group divPubs" id="divPubs" hidden>
                                    <span id="display_publish" class="display_publish"></span>
                                </div>

                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="text-success form-label">Publish To</label>
                                    <div class="form-check-inline">
                                        <input class="filled-in chk-col-primary" type="checkbox" id="edit_student" name="publish[]" value="students">
                                        <label class="text-success form-label" for="edit_student">Students</label>
                                    </div>
                                    <div class="form-check-inline">
                                        <input class="filled-in chk-col-primary" type="checkbox" id="edit_teacher" name="publish[]" value="teachers">
                                        <label class="text-success form-label" for="edit_teacher">Teachers</label>
                                    </div>
                                    <div class="form-check-inline">
                                        <input class="filled-in chk-col-primary" type="checkbox" id="edit_parent" name="publish[]" value="parents">
                                        <label class="text-success form-label" for="edit_parent">Parents</label>
                                    </div>
                                    <div class="form-check-inline">
                                        <input class="filled-in chk-col-primary" type="checkbox" id="edit_staff" name="publish[]" value="staffs">
                                        <label class="text-success form-label" for="edit_staff">Staffs</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="text-success form-label">Title</label>
                                    <input type="text" class="form-control" id="edit_title" name="title" value="{{old('title')}}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="text-success form-label">Start Date</label>
                                            <input type="text" class="form-control my_date_picker" id="edit_start_date" name="start_date" value="{{old('start_date')}}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="text-success form-label">End Date</label>
                                            <input type="text" class="form-control my_date_picker" id="edit_end_date" name="end_date" value="{{old('end_date')}}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="message-text" class="text-success form-label">Attachment</label>
                                    <div class="custom-file">
                                        <input type="file" class="form-control" name="attachment">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="message-text" class="text-success form-label">Description</label>
                                    <textarea class="form-control" id="edit_description" name="description">{{old('description')}}</textarea>
                                </div>
                                <div class="form-group">
                                    <div class="form-check-inline">
                                        <input class="filled-in chk-col-primary" type="checkbox" id="edit_notification" name="notification">
                                        <label class="text-success form-label" for="edit_notification">Notify via email</label>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" id="notice_id" name="notice_id" value="">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!--add Notice Modal -->
            <div class="modal fade" id="addnotice" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <form action="{{route("save-notice")}}" method="post" enctype="multipart/form-data" id="submitForm">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="example-Modal3" style="color: black">Add New Notices</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                @include('messaging.publish_new')
                                <img src="/new_UI/images/load.gif" id="gif" style="display: block; margin: 0 auto; width: 100px; visibility: hidden;">
                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="text-success form-label">Title</label>
                                    <input type="text" class="form-control" id="" name="title" value="{{old('title')}}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="text-success form-label">Start Date</label>
                                            <input type="text" class="form-control my_date_picker" id="" name="start_date" value="{{old('start_date')}}" placeholder="dd-mm-yyyy" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="text-success form-label">End Date</label>
                                            <input type="text" class="form-control my_date_picker" id="" name="end_date" value="{{old('end_date')}}" placeholder="dd-mm-yyyy" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Start Time</label>
                                            <input type="time" class="form-control" value="{{old('start_time')}}" name="start_time">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">End Time</label>
                                            <input type="time" class="form-control" value="{{old('end_time')}}" name="end_time">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                   {{-- <span style="color: #FF0000">*</span>--}}
                                    <label for="message-text" class="text-success form-label">Attachment</label>
                                    <div class="custom-file">
                                        <input type="file" class="form-control custom-file-input" name="attachment">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="message-text" class="text-success form-label">Description</label>
                                    <textarea class="form-control" id="message-text" name="description">{{old('description')}}</textarea>
                                </div>
                                <div class="row">
                                    <label class="text-success form-label" for="check1">
                                        Notify via
                                    </label>
                                </div>
                                <div class="row">
                                    <div class="col-2">
                                        <span class="form-check form-check-inline">
                                            <input type="checkbox" name="abiType[]" id="abiPush" value="push" class="form-check-input">
                                            <label for="abiPush" class="form-check-label">Push</label>
                                        </span>
                                    </div>
                                    <div class="col-2">
                                        <input type="checkbox" name="abiType[]" id="abiSms" value="sms">
                                        <label for="abiSms" class="form-check-label">SMS</label>
                                    </div>
                                    <div class="col-2">
                                        <input type="checkbox" name="abiType[]" id="abiEmail" value="email">
                                        <label for="abiEmail" class="form-check-label">Email</label>
                                    </div>
                                    {{--<div class="col-2">
                                        <input type="checkbox" name="abiType[]" id="abiNotification" value="email">
                                        <label for="abiNotification" class="form-check-label">Notification</label>
                                    </div>
                                    <div class="col-2">
                                        <input type="checkbox" name="abiType[]" id="abiAlert" value="email">
                                        <label for="abiAlert" class="form-check-label">Alert</label>
                                    </div>--}}
                                </div>

                                {{--<div class="form-group">
                                    <div class="form-check-inline">
                                        <input type="checkbox" class="filled-in chk-col-primary" id="check1" name="notification">
                                        <label class="text-success form-label" for="check1">
                                            Notify via email
                                            <label>
                                    </div>
                                </div>--}}
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button id="sendBtn" type="submit" class="btn btn-primary">save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endcan

@endsection

@section('custom-script')
    @include('messaging.publish_js')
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

            $('#submitForm').submit(function (event) {
                if(confirm('Do you want to submit?')){
                    $('#sendBtn').prop('disabled', true).text("Submitting");
                    $('#gif').css('visibility', 'visible');
                    return true
                }
                else{
                    event.preventDefault();
                    return  false;
                }
            });
        })
    </script>
@endsection

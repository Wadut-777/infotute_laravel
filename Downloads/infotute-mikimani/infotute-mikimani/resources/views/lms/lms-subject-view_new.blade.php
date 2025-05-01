@extends('layouts_new.master')

@section('title')
    LMS Subject View
@endsection

@section('custom-css')
    <style>

        .fontColor {
            color: white;
        }

        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
        .pointer{
            cursor              :   pointer;
        }

        .tooltip2 {
            position: relative;
            display: inline-block;
        }

        .tooltip2 .tooltiptext2 {
            visibility: hidden;
            width: 200px;
            background-color: navajowhite;
            color: black;
            text-align: center;
            border-radius: 6px;
            padding: 5px 0;

            /*Position the tooltip*/
            position: absolute;
            z-index: 1;
            top: -5px;
            left: 105%;
        }

        .tooltip2:hover .tooltiptext2 {
            visibility: visible;
        }

        /*@media (min-width: 1200px) {
            .container {
                width: 1000px;
            }
        }*/
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }

        .cardTop{
            border-bottom: 1px solid #6772e4;
            background: #6772e4;
            color: white;
            border-top-right-radius: 10px!important;
            border-top-left-radius: 10px!important;
        }
        .coreTag
        {
            background-color: #5ed84f;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 10px;
            padding-bottom: 3px;
            color: white;
        }
        .modak{
            margin-top: 14%;
            padding: 20px;
            width: 90%;
        }
        .example h3 > small {
            font-weight: 200;
            font-size: 0.75em;
            color: #939aa5;
        }

        .example .btn-toggle {
            top: 50%;
            transform: translateY(-50%);
        }
        .btn-toggle {
            margin: 0 4rem;
            padding: 0;
            position: relative;
            border: none;
            height: 1.5rem;
            width: 4rem;
            border-radius: 1.5rem;
            color: #6b7381;
            background: #ec2d38;
        }
        .btn-toggle:focus,
        .btn-toggle.focus,
        .btn-toggle:focus.active,
        .btn-toggle.focus.active {
            outline: none;
        }
        .btn-toggle:before,
        .btn-toggle:after {
            line-height: 1.5rem;
            width: 4rem;
            text-align: center;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: absolute;
            bottom: 0;
            transition: opacity 0.25s;
        }
        .btn-toggle > .handle {
            position: absolute;
            top: 0.1875rem;
            left: 0.1875rem;
            width: 1.125rem;
            height: 1.125rem;
            border-radius: 1.125rem;
            background: #fff;
            transition: left 0.25s;
        }

        .btn-toggle.active > .handle {
            left: 1.6875rem;
            transition: left 0.25s;
        }
        .btn-toggle.active:before {
            opacity: 0.5;
        }
        .btn-toggle.active:after {
            opacity: 1;
        }
        .btn-toggle.btn-sm:before,
        .btn-toggle.btn-sm:after {
            line-height: -0.5rem;
            color: #fff;
            letter-spacing: 0.75px;
            left: 1.4125rem;
            width: 40px;
        }
        .btn-toggle.btn-sm:before {
            text-align: right;
        }
        .btn-toggle.btn-sm:after {
            text-align: left;
            opacity: 0;
        }
        .btn-toggle.btn-sm.active:before {
            opacity: 0;
        }
        .btn-toggle.btn-sm.active:after {
            opacity: 1;
        }
        .btn-toggle.btn-xs:before,
        .btn-toggle.btn-xs:after {
            display: none;
        }
        .btn-toggle:before,
        .btn-toggle:after {
            color: #6b7381;
        }
        .btn-toggle.active {
            background-color: green;
        }
        .btn-toggle.btn-sm {
            margin: 0 0.5rem;
            padding: 0;
            position: relative;
            border: none;
            height: 1.5rem;
            width: 3rem;
            border-radius: 1.5rem;
        }
        .btn-toggle.btn-sm:before,
        .btn-toggle.btn-sm:after {
            line-height: 1.5rem;
            width: 0.5rem;
            text-align: center;
            font-weight: 600;
            font-size: 0.55rem;
            text-transform: lowercase;
            letter-spacing: 2px;
            position: absolute;
            bottom: 0;
            transition: opacity 0.25s;
        }
        .btn-toggle.btn-sm:before {
            content: 'Draft';
            left: -0.5rem;
        }
        .btn-toggle.btn-sm:after {
            content: 'Live';
            right: -0.5rem;
            opacity: 0.5;
        }
        .btn-toggle.btn-sm > .handle {
            position: absolute;
            top: 0.1875rem;
            left: 0.1875rem;
            width: 1.125rem;
            height: 1.125rem;
            border-radius: 1.125rem;
            background: #fff;
            transition: left 0.25s;
        }
        .btn-toggle.btn-sm.active {
            transition: background-color 0.25s;
        }
        .btn-toggle.btn-sm.active > .handle {
            left: 1.6875rem;
            transition: left 0.25s;
        }
        .btn-toggle.btn-sm.active:before {
            opacity: 0.5;
        }
        .btn-toggle.btn-sm.active:after {
            opacity: 1;
        }
        .btn-toggle.btn-sm.btn-sm:before,
        .btn-toggle.btn-sm.btn-sm:after {
            line-height: -0.5rem;
            color: #fff;
            letter-spacing: 0.75px;
            left: 0.4125rem;
            width: 40px;
        }
        .btn-toggle.btn-sm.btn-sm:before {
            text-align: right;
        }
        .btn-toggle.btn-sm.btn-sm:after {
            text-align: left;
            opacity: 0;
        }
        .btn-toggle.btn-sm.btn-sm.active:before {
            opacity: 0;
        }
        .btn-toggle.btn-sm.btn-sm.active:after {
            opacity: 1;
        }


        .action-header {
            position: relative;
            background: #f8f9fa;
            padding: 15px 13px 15px 17px;
        }

        .message-feed {
            padding: 0px;
            padding-top: 10px;
        }

        .comment-head
        {
            font-weight: bold;
            color: #495057;
            padding-bottom: 5px;
        }
        .msb-reply {
            box-shadow: 0 0px 0px -5px #fff;
            position: relative;
            background: #ffffff;
            margin-top: 20px;
        }

        .message-feed:not(.right) .mf-content {
            background: white;
            color: #868686;
            box-shadow: 0 2px 2px 0 rgba(0, 0, 0, 0.14), 0 3px 1px -2px rgba(0, 0, 0, 0.2), 0 1px 5px 0 rgba(0, 0, 0, 0.12);
        }
        .toggle.ios, .toggle-on.ios, .toggle-off.ios { border-radius: 20px; }
        .toggle.ios .toggle-handle { border-radius: 20px; }

        .navTabFont{
            font-size: 10px;
        }
        .switch-indicator{
            background-color: #fa500d;
        }

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left;">
                            <img src="{{$subjectImage->image_url}}" alt="image not available" class="img-fluid me-1 " style="margin-left: 10px; width: 63px;">
                            @can("lms-write")
                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <i class="fa fa-edit" data-bs-toggle="modal" data-bs-target="#imageModal"></i>
                                @endif
                            @endcan
                        </div>
                        <div class="author-content" >
                            <h4 class="page-title">{{$checkSubject->name}} ({{$checkSubject->code}})
                                <span @if($checkSubject->subject_type=="Core") class="badge badge-pill badge-success"  @elseif($checkSubject->subject_type=="Elective") class="badge badge-pill badge-warning" @else class="badge badge-pill badge-primary"  @endif>{{$checkSubject->subject_type}}</span>

                                {{--<span @if {{$checkSubject->subject_type=='Core'}} class="coreTag">{{$checkSubject->subject_type}}</span>--}}
                            </h4>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">LMS</a></li>
                                    <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Subject View</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-4 col-xl-4 col-sm-12">
                    @include("lms.lms_flip_class_new")
                </div>

                <div class="col-12 col-lg-8 col-xl-8">
                    <div class="box">
                        @include('lms.lms-topbar')
                        <div class="box-body pt-0">
                            <div class="tab-content card-body mt-3 b-0 mb-0">
                                <div class="tab-pane m-t-10 fade active show" id="tab1">
                                    @include('lms.lms-discussion')
                                </div>
                                <div class="tab-pane m-t-10 fade" id="tab2">
                                    <div id="assignmentDiv">
                                       {{-- @include('lms.lms-assignment')--}}
                                    </div>
                                </div>
                                <div class="tab-pane m-t-10 fade" id="homework">
                                    <div id="assignmentDiv"  >
                                        @include('lms.lms-homework')
                                    </div>
                                </div>
                                <div class="tab-pane m-t-10 fade" id="tab3">
                                    @include('lms.lms-quiz')
                                </div>
                                <div class="tab-pane m-t-10 fade" id="tab4">
                                    <div id="workshopDiv">
                                    @include('lms.lms-workshop')
                                    </div>
                                </div>
                                <div class="tab-pane m-t-10 fade" id="tabStudents">
                                    @include('lms.lms-student')
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{--@can("lms-write")
                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))


                    <!-- New Lecture Video -->
                    <div class="modal fade" id="modalNewLectureVideo" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-video')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Video</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="videoTitle">Content Title</label>
                                            <input type="text" class="form-control" name="videoTitle" value="{{old('videoTitle')}}" required id="presentationTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="form-group">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="videoFile">Video File</label>
                                            <input type="file" class="form-control" name="videoFile" id="videoFile" required>
                                            <span style="color: red">Supported file format: avi,mp4,wmv. Max file size: 100MB</span>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdVideo">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture Audio -->
                    <div class="modal fade" id="modalNewLectureAudio" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-audio')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Audio</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="audioTitle">Content Title</label>
                                            <input type="text" class="form-control" name="audioTitle" value="{{old('audioTitle')}}" id="presentationTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="audioFile">Audio File</label>
                                            <input type="file" class="form-control" name="audioFile" id="audioFile">
                                            <span style="color: red">Supported file format: mp3. Max file size: 100MB</span>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdAudio">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture Presentation -->
                    <div class="modal fade" id="modalNewLecturePresentation" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-presentation')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Presentation</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="presentationTitle">Content Title</label>
                                            <input type="text" class="form-control" name="presentationTitle" value="{{old('presentationTitle')}}" id="presentationTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="presentationFile">Presentation File</label>
                                            <input type="file" class="form-control" name="presentationFile" id="presentationFile">
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdPresentation">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture Document -->
                    <div class="modal fade" id="modalNewLectureDocument" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-document')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Document</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="documentTitle">Content Title</label>
                                            <input type="text" class="form-control" name="documentTitle" value="{{old('documentTitle')}}" id="contentTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="documentFile">Document File</label>
                                            <input type="file" class="form-control" name="documentFile" id="documentFile">
                                            <span style="color: #FF0000">Supported file types: pdf,doc,ppt,excel</span><br>
                                            <span style="color: #FF0000;">File name should not include file extension(pdf,doc,ppt,xlx)</span>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdDocument">
                                        <input type="hidden" name="type" value="document">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture image -->
                    <div class="modal fade" id="modalNewLectureImage" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-document')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Image</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="documentTitle">Content Title</label>
                                            <input type="text" class="form-control" name="documentTitle" value="{{old('documentTitle')}}" id="contentTitle"
                                                   placeholder="Enter a Title" >
                                        </div>
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="documentFile">Document File</label>
                                            <input type="file" class="form-control" name="documentFile" id="documentFile">
                                            <span style="color: #FF0000">Supported file types: jpg,jpeg,png</span><br>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdImage">
                                        <input type="hidden" name="type" value="image">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Lecture Text -->
                    <div class="modal fade" id="modalEditLectureText" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-update-lecture-text')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Edit Text</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="editContentTextTitle">Content Title</label>
                                            <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="editContentTextTitle" placeholder="Enter a Title" >
                                        </div>
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="editContentTextDescription">Content Description</label>
                                            <textarea class="form-control" name="contentDescription" id="editContentTextDescription" cols="30" rows="5" placeholder="Enter a Description">{{old('contentDescription')}}</textarea>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureTextId" id="lmsEditLectureTextId">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Lecture Link -->
                    <div class="modal fade" id="modalEditLectureLink" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-update-lecture-text')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center"  style="color: black">Edit Link</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="editContentTextTitle">Content Title</label>
                                            <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="editContentLinkTitle" placeholder="Enter a Title" >
                                        </div>
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="editContentTextDescription">Content Description</label>
                                            <textarea class="form-control" name="contentDescription" id="editContentLinkDescription" cols="30" rows="2" placeholder="Enter a Description">{{old('contentDescription')}}</textarea>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsLectureTextId" id="lmsEditLectureLinkId">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture Text -->
                    <div class="modal fade" id="modalNewLectureText" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-text')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Text</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="contentTitle">Content Title</label>
                                            <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="contentTitle" placeholder="Enter a Title" >
                                        </div>
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="contentDescription">Content Description</label>
                                            <textarea class="form-control ckeditor" name="contentDescription" id="contentDescription" cols="30" rows="5" placeholder="Enter a Description">{{old('contentDescription')}}</textarea>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="type" value="text">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureId">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture link -->
                    <div class="modal fade" id="modalNewLectureLink" role="dialog">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture-text')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Link</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="contentTitle">Content Title</label>
                                            <input type="text" class="form-control" name="contentTitle" value="{{old('contentTitle')}}" id="contentTitle" placeholder="Enter a Title" >
                                        </div>
                                        <div class="">
                                            <span style="color: #FF0000"> * </span>
                                            <label class="text-success form-label" for="contentDescription">Link</label>
                                            <input type="text" class="form-control" name="contentDescription" id="contentDescription" value="">
                                            <span style="">Eg: https://youtu.be/DgaVeVIWSN4</span>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="type" value="link">
                                        <input type="hidden" name="lmsLectureId" id="lmsLectureIdLink">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Section -->
                    <div class="modal fade" id="modalEditSection" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-update-section')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">update Section</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <label class="text-success form-label" for="editSectionTitle">Section Title</label>
                                        <input type="text" class="form-control" name="sectionTitle" id="editSectionTitle" placeholder="Enter a Title" required>
                                        <label class="text-success form-label" for="editSectionObjective">What will Student be able to do at the end of this section?</label>
                                        <input type="text" class="form-control" name="sectionObjective" id="editSectionObjective" required placeholder="Enter a Learning Objective">
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="editSectionId" id="editSectionId" value="">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Section -->
                    <div class="modal fade" id="modalNewSection" role="dialog">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{route('lms-save-section')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Section</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <label class="text-success form-label" for="sectionTitle">Section Title</label>
                                        <input type="text" class="form-control" name="sectionTitle" id="sectionTitle" placeholder="Enter a Title" required>
                                        <label class="text-success form-label" for="sectionObjective">What will Student be able to do at the end of this section?</label>
                                        <input type="text" class="form-control" name="sectionObjective" id="sectionObjective" required placeholder="Enter a Learning Objective">
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="subjectId" value="{{$subjectDetails->subId}}">
                                        <input type="hidden" name="classId" value="{{$class_id}}">
                                        <input type="hidden" name="sectionId" value="{{$secId}}">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- New Lecture -->
                    <div class="modal fade" id="modalNewLecture" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-save-lecture')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Add Lecture</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <label class="text-success form-label" for="sectionTitle">Lecture Title</label>
                                        <input type="text" class="form-control" name="lectureTitle" value="{{old('lectureTitle')}}" id="lectureTitle" placeholder="Enter a Title" >
                                        <label class="text-success form-label" for="lectureDescription">Description</label>
                                        <textarea class="form-control ckeditor" name="lectureDescription" id="lectureDescription" cols="30" rows="2" placeholder="Enter a Description">{{old('lectureDescription')}}</textarea>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="lmsSectionId" id="lmsSectionId">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Lecture -->
                    <div class="modal fade" id="modalEditLecture" role="dialog">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{route('lms-update-lecture')}}" method="post">
                                    @csrf
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h4 class="modal-title col-12 text-center" style="color: black">Update Lecture</h4>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <label class="text-success form-label" for="editLectureTitle">Lecture Title</label>
                                        <input type="text" class="form-control" name="lectureTitle" value="{{old('lectureTitle')}}" id="editLectureTitle" placeholder="Enter a Title" >
                                        <label class="text-success form-label" for="editLectureDescription">Description</label>
                                        <textarea class="form-control" name="lectureDescription" id="editLectureDescription" cols="30" rows="5" placeholder="Enter a Description">{{old('lectureDescription')}}</textarea>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="editLectureId" id="editLectureId">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{route('update-subject-image')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method("patch")
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Image</h5>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="">
                                                    <input type="file" class="form-control" name="image" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <div class="modal-footer">
                                        <input type="hidden" name="class_id" value="{{$class_id}}">
                                        <input type="hidden" name="subject_id" value="{{$sid}}">
                                        <input type="hidden" name="type" value="classSubjectImage">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan--}}
        </div>
    </div>
@endsection

@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tether/1.4.7/js/tether.min.js"></script>
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        a {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
        .nav-link{
            cursor              :   pointer;
        }

        mjx-container[jax="CHTML"][display="true"]{
            text-align: left !important;
            font-size: 100% !important;
        }
        mjx-math{
            white-space: normal !important;
        }
        .TEX-I::before{
            padding-top: 15px !important;
        }
        mjx-container.MathJax {
            pointer-events: none;
        }

    </style>
    <script src={{asset('ckeditor/ckeditor.js')}}></script>
    <script src={{asset('ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image')}}></script>
    <script type="text/x-mathjax-config">MathJax.Hub.Config({tex2jax: {inlineMath: [['\\(','\\)']]}});</script>
    <script>
        var cdn_Mathjax = "{{URL::asset('/ckeditor/plugins/mathjax/MathJax-2.7.4/MathJax.js')}}?config=TeX-AMS_HTML";
    </script>
    <script async src="{{asset('math_editor/js/tex-chtml.js')}}"></script>
    <script async src="{{asset('new_UI/js/expand_collapse.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.9/adapters/jquery.js"></script>
    <script>

     /*   $(document).click(function(e) {
            if (!$(e.target).is('.panel-body')) {
                $('.collapse').collapse('hide');
            }
        });*/
        function deleteWorkshop(workId) {
            Swal.fire({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-workshop')}}",
                            dataType : "json",
                            data: {
                                work_Id   :  workId,
                                "_token"  :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before");
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    Swal.fire("Deleted!", "Workshop has been deleted.", "success");
                                    $('#singleWork'+workId).remove();
                                }
                                else if (response.status==="error"){
                                    Swal.fire("Error", response.message+" :) ", "error");
                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                    Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });
        }

        function deleteAssignment(assignmentId) {
            Swal.fire({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-assignment')}}",
                            dataType : "json",
                            data: {
                                assignment_Id   :  assignmentId,
                                "_token"        :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before");
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    Swal.fire("Deleted!", "Assignment has been deleted.", "success");
                                    $('#singleAssignment'+assignmentId).remove();
                                }
                                else if (response.status==="error"){
                                    Swal.fire("Error", response.message+" :) ", "error");
                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                    Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });
        }

        function deleteQuiz(quizId) {
            Swal.fire({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-quiz')}}",
                            dataType : "json",
                            data: {
                                quizId     :  quizId,
                                "_token"   :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before");
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    Swal.fire("Deleted!", "Quiz has been deleted.", "success");
                                    $('#singleQuiz'+quizId).remove();
                                }
                                else if (response.status==="cantDelete"){
                                    Swal.fire("Error", "Question(s) Already Assigned for this Quiz :)", "error");
                                }
                                else if (response.status==="fail"){
                                    Swal.fire("Error", "Error in deleting the Quiz :)", "error");
                                }
                                else if (response.status==="error"){
                                    Swal.fire("Error", response.message+"+ :)", "error");
                                }
                                else{

                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                    Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });
        }

        function deleteQnDisPermanent(qnDisId,quizId) {

            Swal.fire({
                    title               :   "Are you sure?",
                    text                :   "You will not be able to recover this!",
                    type                :   "warning",
                    showCancelButton    :   true,
                    confirmButtonClass  :   "btn-danger",
                    confirmButtonText   :   "Yes, delete it!",
                    cancelButtonText    :   "No, cancel plx!",
                    closeOnConfirm      :   false,
                    closeOnCancel       :   false
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                        $.ajax({
                            method   : "DELETE",
                            url      : "{{route('delete-quiz-qn-distribution')}}",
                            dataType : "json",
                            data: {
                                qnDistributionId  :  qnDisId,
                                quizId            :  quizId,
                                "_token"          :  "{{ csrf_token() }}",
                            },
                            beforeSend: function () {
                                console.log("before")
                            },
                            success: function (response) {
                                if (response.status==="success"){
                                    console.log("success");
                                    Swal.fire("Deleted!", "Question Distribution has been deleted.", "success");
                                    $('#qnDis'+qnDisId).remove();
                                }
                                else if (response.status==="onlyOne"){
                                    Swal.fire("Error", "One Distribution is required :)", "error");
                                }
                                else if (response.status==="QuestionAlreadySelected"){
                                    Swal.fire("Error", "Question Already Selected for this Quiz :)", "error");
                                }
                                else {
                                    Swal.fire("Error", "Error in deleting :)", "error");
                                }
                            },
                            error: function () {
                                Swal.fire("Error", "Error in deleting :)", "error");
                            }
                        });
                    } else {
                    Swal.fire("Cancelled", "Your data is safe :)", "error");
                    }
                });

        }

        function editDeleteQuestionType(slQTedit) {
            var c = confirm('Do you want to delete ? ');
            if(c==true){
                $('#qtedit'+slQTedit).remove();
            }

        }

        function deleteQuestionType(slQT) {
            var c = confirm('Do you want to delete ? ');
            if (c==true){
                $('#qt'+slQT).remove();
            }
        }

        function deleteLectureVideo(lecVidId) {
            console.log(lecVidId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-video')}}",
                    dataType : "json",
                    data: {
                        lecVideoId  :  lecVidId,
                        "_token"    :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#Lecturevideo'+lecVidId).remove();
                        }
                        else {
                            console.log("error");
                        }
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLectureAudio(lecAudId) {
            console.log(lecAudId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-audio')}}",
                    dataType : "json",
                    data: {
                        lecAudioId  :  lecAudId,
                        "_token"    :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#LectureAudio'+lecAudId).remove();
                        }
                        else {
                            console.log("error");
                        }

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLecturePresentation(lecPreId) {
            console.log(lecPreId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-presentation')}}",
                    dataType : "json",
                    data: {
                        lecPresentationId  :  lecPreId,
                        "_token"           :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#LecturePresentation'+lecPreId).remove();
                        }
                        else {
                            console.log("error");
                        }

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLectureDoc(lecDocId) {
            console.log(lecDocId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-doc')}}",
                    dataType : "json",
                    data: {
                        lectureDocId  :  lecDocId,
                        "_token"      :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#LectureDocument'+lecDocId).remove();
                        }
                        else {
                            console.log("error");
                        }

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLectureText(lecTextId) {
            console.log(lecTextId);
            var c = confirm('Do you want to delete ?');
            if (c===true)
            {
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture-text')}}",
                    dataType : "json",
                    data: {
                        lectureTextId  :  lecTextId,
                        "_token"       :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        if (response.status==="success"){
                            console.log("success");
                            $('#LectureText'+lecTextId).remove();
                        }
                        else {
                            console.log("error");
                        }

                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function retrieveLectureTextDetails(lecTextId) {
            console.log(lecTextId);

            $.ajax({
                method   : "GET",
                url      : "{{route('retrieve-lms-lecture-text-detail')}}",
                dataType : "json",
                data: {
                    lecTextId   : lecTextId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    if(response.retrieveLectureTextDetail.type=="text") {
                        CKEDITOR.replace('editContentTextDescription');
                        $('#editContentTextTitle').val(response.retrieveLectureTextDetail.title);
                        $('#editContentTextDescription').val(response.retrieveLectureTextDetail.body);
                        $('#lmsEditLectureTextId').val(response.retrieveLectureTextDetail.id);
                    }
                    else if(response.retrieveLectureTextDetail.type=="link"){
                        $('#editContentLinkTitle').val(response.retrieveLectureTextDetail.title);
                        $('#editContentLinkDescription').val(response.retrieveLectureTextDetail.body);
                        $('#lmsEditLectureLinkId').val(response.retrieveLectureTextDetail.id);
                    }
                    else{}
                },
                error: function () {
                    console.log("error")
                }
            })

            $('#lmsLectureTextId').val(lecTextId);
        }

        function setLectureID(lecId) {
            console.log(lecId);
            $('#lmsLectureId').val(lecId);
            $('#lmsLectureIdLink').val(lecId);
            $('#lmsLectureIdDocument').val(lecId);
            $('#lmsLectureIdPresentation').val(lecId);
            $('#lmsLectureIdAudio').val(lecId);
            $('#lmsLectureIdVideo').val(lecId);
            $('#lmsLectureIdImage').val(lecId);
        }

        function deleteSection(secId) {
            var c = confirm('Do you want to delete ?');
            if (c===true){
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-section')}}",
                    dataType : "json",
                    data: {
                        sectionId   : secId,
                        "_token"    : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        console.log("success");
                        $('#lmsSection'+secId).remove();
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function deleteLecture(lecId) {
            var c = confirm('Do you want to delete ?');
            if (c===true){
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route('delete-lms-lecture')}}",
                    dataType : "json",
                    data: {
                        lectureId   : lecId,
                        "_token"    : "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("before")
                    },
                    success: function (response) {
                        console.log("success");
                        $('#lecture'+lecId).remove();
                    },
                    error: function () {
                        console.log("error")
                    }
                })
            }
        }

        function retrieveLectureDetails(lecId) {
            console.log(lecId);
            //$('#editLectureDescription').ckeditor();
            $.ajax({
                method   : "GET",
                url      : "{{route('retrieve-lms-lecture-detail')}}",
                dataType : "json",
                data: {
                    lectureId   : lecId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    CKEDITOR.replace( 'editLectureDescription' );
                    $('#editLectureTitle').val(response.lectureDetail.title);
                    $('#editLectureDescription').val(response.lectureDetail.description);
                    $('#editLectureId').val(response.lectureDetail.id);
                    $('#LectureStartDateId').val(response.lectureDetail.id);
                    $('#LectureCompleteDateId').val(response.lectureDetail.id);
                },
                error: function () {
                    console.log("error")
                }
            })
        }

        function retrieveSectionDetails(secId) {
            console.log(secId);
            $.ajax({
                method   : "GET",
                url      : "{{route('retrieve-lms-section-detail')}}",
                dataType : "json",
                data: {
                    sectionId   : secId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");

                    $('#editSectionTitle').val(response.sectionDetail.title);
                    $('#editSectionObjective').val(response.sectionDetail.objective);
                    $('#editSectionId').val(response.sectionDetail.id);
                    $('#editSectionStartDate').val(response.sectionDetail.schedule_start_date);
                    $('#editSectionEndDate').val(response.sectionDetail.schedule_end_date);
                    $('#StartDateId').val(response.sectionDetail.id);
                    $('#CompleteDateId').val(response.sectionDetail.id);
                },
                error: function () {
                    console.log("error")
                }
            });
        }

        function setSectionID(sId) {
            console.log(sId);
            $('#lmsSectionId').val(sId);
        }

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
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

      //      $('.myselect2').select2();

            $('.gradingsWork').change(function () {
                $('.allGradesWork').prop('hidden',true);
                if($(this).val()!==""){
                    console.log($(this).val());
                    if($(this).val()==='grades'){
                        $('.allGradesWork').prop('hidden',false);
                    }
                }
            });

            $('.gradingsAss').change(function () {
                $('.allGradesAss').prop('hidden',true);
                if($(this).val()!==""){
                    console.log($(this).val());
                    if($(this).val()==='grades'){
                        $('.allGradesAss').prop('hidden',false);
                    }
                }
            });

            $('.gradings').change(function () {
                $('.allGrades').prop('hidden',true);
                if($(this).val()!==""){
                    console.log($(this).val());
                    if($(this).val()==='grades'){
                        $('.allGrades').prop('hidden',false);
                    }
                }
            });

            $('.checkScoreEnable').click(function () {
                let mydatatype  =   $(this).attr("data-type");
                let mydatatitle =   $(this).attr("data-title");
                if (mydatatype === 'workshop'){
                    if (mydatatitle === 'yes') {
                        console.log(mydatatitle);
                        $('#divScoreEnableWorkshop').prop('hidden', false);
                    } else if (mydatatitle === 'no') {
                        console.log($(this).attr("data-title"));
                        $('#divScoreEnableWorkshop').prop('hidden', true);
                    }
                }
                else if (mydatatype === 'assignment'){
                    if (mydatatitle === 'yes') {
                        console.log(mydatatitle);
                        $('#divScoreEnable').prop('hidden', false);
                    } else if (mydatatitle === 'no') {
                        console.log(mydatatitle);
                        $('#divScoreEnable').prop('hidden', true);
                    }
                }
                else if(mydatatype=="homework"){
                    if (mydatatitle === 'yes') {
                        console.log(mydatatitle);
                        $('#divScoreEnableHomework').prop('hidden', false);
                    } else if (mydatatitle === 'no') {
                        console.log(mydatatitle);
                        $('#divScoreEnableHomework').prop('hidden', true);
                    }
                }
                else{}

            });

            $('.checkType').click(function () {
                let mydatatype  =   $(this).attr("data-type");
                let mydatatitle =   $(this).attr("data-title");
                if (mydatatype === 'assignment') {
                    if (mydatatitle === 'online') {
                        console.log(mydatatitle);
                        $('#assOnline').prop('hidden', false);
                        $('#assFileUpload').prop('hidden', true);
                    } else if (mydatatitle === 'file') {
                        console.log(mydatatitle);
                        $('#assOnline').prop('hidden', true);
                        $('#assFileUpload').prop('hidden', false);
                    }
                }
                else if(mydatatype === 'work') {
                    if (mydatatitle === 'online') {
                        console.log(mydatatitle);
                        $('#workOnline').prop('hidden', false);
                        $('#workFileUpload').prop('hidden', true);
                    } else if (mydatatitle === 'file') {
                        console.log($(this).attr("data-title"));
                        $('#workOnline').prop('hidden', true);
                        $('#workFileUpload').prop('hidden', false);
                    }
                }
                else if (mydatatype === 'homework') {
                    if (mydatatitle === 'online') {
                        console.log(mydatatitle);
                        $('#homeOnline').prop('hidden', false);
                        $('#homeFileUpload').prop('hidden', true);
                    } else if (mydatatitle === 'file') {
                        console.log(mydatatitle);
                        $('#homeOnline').prop('hidden', true);
                        $('#homeFileUpload').prop('hidden', false);
                    }
                }

            });


            var slQTedit = 0;
            $('.editAddNewQuestionType').click(function () {
                console.log($(this).attr('data-quiz'));
                var quizID  =   $(this).attr('data-quiz');
                slQTedit++;
                $('#tableQuestionType'+quizID).append(
                    '<tr id="qtedit'+slQTedit+'">'+
                    '<td><input type="text" name="mark[]" class="numericData" required></td>'+
                    '<td><input type="text" name="noOfQuestion[]" class="numericData" required></td>'+
                    '<td><input type="text" name="selectQuestion[]" class="numericData" required></td>'+
                    '<td>'+
                    '<i class="fa fa-trash" style="color: red" onclick="editDeleteQuestionType('+slQTedit+')" ></i>'+
                    '</td>'+
                    '</tr>'
                );
            });


            $('.classScoreBased').change(function () {
                var quizId  =   $(this).attr('data-quiz');
                var check   =   $(this).val();
                console.log(quizId);
                console.log(check);
                if (check==1){
                    $('#scoreBasedTrue'+quizId).prop('hidden',false);
                    $('#editTotalScore'+quizId).prop("required", true);

                    $('.negate'+quizId).prop('hidden',false)
                    $('#editTotalScore'+quizId).val(1);
                    $('#editNegativeMarking'+quizId).val(1);

                    $('#negativeScoreNumerator'+quizId).val(1);
                    $('#negativeScoreDenominator'+quizId).val(4);
                }
                else if (check==0){
                    $('#scoreBasedTrue'+quizId).prop('hidden',true);
                    $('#editTotalScore'+quizId).prop("required", false);
                    $('#editTotalScore'+quizId).val(0);
                    $('#negativeScoreNumerator'+quizId).val(0);
                    $('#negativeScoreDenominator'+quizId).val(0);

                    $('#editNegativeMarking'+quizId).val(0)
                }

            });

            $('.classNegativeMarking').change(function () {
                var quizId  =   $(this).attr('data-quiz');
                var check   =   $(this).val();
                console.log(quizId);
                console.log(check);
                if (check==1){
                    $('.negate'+quizId).prop('hidden',false);
                    $('#negativeScoreNumerator'+quizId).prop("required", true);
                    $('#negativeScoreDenominator'+quizId).prop("required", true);

                    $('#negativeScoreNumerator'+quizId).val(1);
                    $('#negativeScoreDenominator'+quizId).val(4);
                }
                else if (check==0){
                    $('.negate'+quizId).prop('hidden',true);
                    $('#negativeScoreNumerator'+quizId).prop("required", false);
                    $('#negativeScoreDenominator'+quizId).prop("required", false);

                    $('#negativeScoreNumerator'+quizId).val(0);
                    $('#negativeScoreDenominator'+quizId).val(0);
                }
            });

            $('#negativeMarking').change(function () {
                var check   =   $(this).val();
                if (check==1){
                    $('.negate').prop("hidden", false);
                    $("[name='negativeScoreNumerator']").prop("required", true);
                    $("[name='negativeScoreDenominator']").prop("required", true);

                    $('#negativeScoreNumerator').val(1);
                    $('#negativeScoreDenominator').val(4);
                }
                else if (check==0){
                    $('.negate').prop("hidden", true);
                    $("[name='negativeScoreNumerator']").prop("required", false);
                    $("[name='negativeScoreDenominator']").prop("required", false);

                    $('#negativeScoreNumerator').val(0);
                    $('#negativeScoreDenominator').val(0);
                }
            });

            $('#scoreBased').change(function () {
                var check   =   $(this).val();
                console.log(check);
                if (check==1){
                    $('#scoreBasedTrue').show();
                    $("[name='totalScore']").prop("required", true);

                    $('#negativeMarking').val(1);
                    $('.negate').show();
                    $('#totalScore').val(1);

                    $('#negativeScoreNumerator').val(1);
                    $('#negativeScoreDenominator').val(4);
                }
                else if (check==0){
                    $('#scoreBasedTrue').hide();
                    $("[name='totalScore']").prop("required", false);
                    $('#totalScore').val(0);
                    $('#negativeScoreNumerator').val(0);
                    $('#negativeScoreDenominator').val(0);

                    $('#negativeMarking').val(0)
                }
            });

            var slQT = 1;
            $('.addNewQuestionType').click(function () {
                slQT++;
                $('#tableQuestionType').append(
                    '<tr id="qt'+slQT+'">'+
                    '<td><input type="text" name="mark[]" class="numericData" required></td>'+
                    '<td><input type="text" name="noOfQuestion[]" class="numericData" required></td>'+
                    '<td><input type="text" name="selectQuestion[]" class="numericData" required></td>'+
                    '<td>'+
                    '<i class="fa fa-trash" style="color: red" onclick="deleteQuestionType('+slQT+')" ></i>'+
                    '</td>'+
                    '</tr>'
                );
            });


        //    $('.classQuestionCat').select2();

            $('#postStart').on("click",'.deleteComment',function () {
                if (confirm('Do you want to delete')){
                    let comId  = $(this).attr("data-comment");
                    let postId = $(this).attr("data-post");
                    /*console.log(comId);
                    console.log(postId);*/

                    totCount = $('#comment' + postId).html();
                    totCount--;

                    $.ajax({
                        method   : "delete",
                        url      : "{{route('delete-lms-post-comment')}}",
                        dataType : "json",
                        data: {
                            commentId  : comId,
                            "_token"   : "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("before")
                        },
                        success: function (response) {
                            if (response.status=="success"){
                                $('#comment' + postId).html(totCount);
                                $('#singleComment'+comId).remove();
                            }
                            else if(response.status=="fail"){
                                console.log('fail');
                            }


                        },
                        error: function () {
                            console.log("error")
                        }
                    });

                }
            });

            $('.deletePost').click(function () {
                var c = confirm('Do you want to delete');
                if (c===true){
                    var postId = $(this).attr("data-post");
                    console.log($(this).attr("data-post"));

                    $.ajax({
                        method   : "delete",
                        url      : "{{route('delete-lms-post')}}",
                        dataType : "json",
                        data: {
                            postId    :  postId,
                            "_token"  :  "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("before")
                        },
                        success: function (response) {
                            if (response.status=="success"){
                                $('#singlePost'+postId).remove();
                            }
                            else if(response.status=="fail"){
                                console.log('fail');
                            }


                        },
                        error: function () {
                            console.log("error")
                        }
                    });

                }
            });

            $('.commentBtn').click(function(){
                let mydata      =   $(this).siblings('.mycomment');
                // let mydata      =   $(this).prev().children('.mycomment');
                let mydatapost  =   $(this).data("post");
                console.log(mydata.val());
                console.log(mydatapost);

                if (mydata!="") {
                    var postId      =   mydatapost;
                    var myComment   =   mydata.val();
                    mydata.val('');
                    totCount        =   $('#comment' + postId).html();
                    totCount++;

                    $.ajax({
                        method   : "post",
                        url      : "{{route('save-lms-post-comment')}}",
                        dataType : "json",
                        data: {
                            postId    : postId,
                            myComment : myComment,
                            "_token"  : "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("before")
                        },
                        success: function (response) {
                            $('#post'+postId).prepend(
                                '<div class="message-feed media" style="background-color: white" id="singleComment'+response.commentId+'">'+
                                '<div class="float-left pr-2">'+
                                '<img src="'+response.photo+'" alt="" class="avatar avatar-md brround">'+
                                '</div>'+
                                '<div class="media-body">'+
                                '<div class="mf-content" style="border: 1px solid #ff685c">'+
                                '<div class="comment-head">'+
                                '<span>'+response.name+'</span>'+
                                '</div>'+
                                '<span>'+myComment+'</span>'+
                                '</div>'+
                                '<small class="mf-date">'+
                                '<i class="fa fa-clock-o" style="color: #fbc02d"></i>'+
                                '<span>'+ response.postCommentTime +' </span>'+
                                '<i class="fa fa-trash deleteComment" data-comment="'+response.commentId+'" style="color: red;" data-post="'+postId+'"></i>'+
                                '</small>'+
                                '</div>'+
                                '</div>'
                            );


                            $('#comment' + postId).html(totCount);
                        },
                        error: function () {
                            console.log("error")
                        }
                    });
                }
                else{
                    alert('Cant be blank');
                }

                event.stopPropagation();
            });

            $('.changeStatusWork').change(function () {
                var statusChangeTo  =   null;
                if($(this).attr("data-status")==='live'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'draft');
                    statusChangeTo  =   'draft';
                }else if ($(this).attr("data-status")==='draft'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'live');
                    statusChangeTo  =   'live';
                }

                var url             =   "{{route('update-lms-work-status')}}";
                var lmsWorkshopId   =   $(this).val();
                $.post(url,{
                    workshopId   :   lmsWorkshopId,
                    status       :   statusChangeTo,
                    _token       :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert(data.message);
                    }
                });

            });

            $('.changeStatusAssignment').change(function () {
                var statusChangeTo  =   null;
                if($(this).attr("data-status")==='live'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'draft');
                    statusChangeTo  =   'draft';
                }else if ($(this).attr("data-status")==='draft'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'live');
                    statusChangeTo  =   'live';
                }

                var url              =   "{{route('update-lms-assignment-status')}}";
                var lmsAssignmentId  =   $(this).val();
                $.post(url,{
                    assignmentId :   lmsAssignmentId,
                    status       :   statusChangeTo,
                    _token       :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert(data.message);
                    }

                });

            });

            $('.changeStatusQuiz').change(function () {
                var statusChangeTo  =   null;
                if($(this).attr("data-status")==='live'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'draft');
                    statusChangeTo  =   'draft';
                }else if ($(this).attr("data-status")==='draft'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'live');
                    statusChangeTo  =   'live';
                }

                var url     =   "{{route('update-quiz-status')}}";
                var quizId  =   $(this).val();
                $.post(url,{
                    quizId    :   quizId,
                    status    :   statusChangeTo,
                    _token    :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert(data.message);
                    }

                });

            });

            $('.changeStatus').change(function () {
                //console.log($(this).val());
                //console.log($(this).attr("data-status"));
                var statusChangeTo  =   null;
                if($(this).attr("data-status")==='live'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'draft');
                    statusChangeTo  =   'draft';
                }else if ($(this).attr("data-status")==='draft'){
                    console.log($(this).attr("data-status"));
                    $(this).attr("data-status",'live');
                    statusChangeTo  =   'live';
                }

                var url = "{{route('update-lecture-status')}}";
                $.post(url,{
                    lectureId   :   $(this).val(),
                    status      :   statusChangeTo,
                    _token      :   "{{csrf_token()}}",
                },function (data) {
                    if(data.status==="success"){
                        console.log('success');
                    }
                    else if(data.status==="error"){
                        alert("Error.")
                    }
                    else if(data.status==="fail"){
                        alert("Fail.")
                    }
                });

            });

            $('.nav-link').click(function () {
                $('.check').removeClass("fontColor");
                if ($(this).attr("data-content") === 'discussion') {
                    $('.dis').addClass("fontColor");
                    console.log($(this).attr("data-content"));
                    $('#discussionDiv').prop('hidden', false);
                    $('#quizDiv').prop('hidden', true);
                    $('#assignmentDiv').prop('hidden', true);
                    $('#workshopDiv').prop('hidden', true);
                }
                else if ($(this).attr("data-content") === 'quiz') {
                    $('.quiz').addClass("fontColor");
                    console.log($(this).attr("data-content"));
                    $('#discussionDiv').prop('hidden', true);
                    $('#quizDiv').prop('hidden', false);
                    $('#assignmentDiv').prop('hidden', true);
                    $('#workshopDiv').prop('hidden', true);
                }
                else if ($(this).attr("data-content") === 'assignment'){
                    $('.ass').addClass("fontColor");
                    $('#assignmentDiv').prop('hidden', false);
                    $('#discussionDiv').prop('hidden', true);
                    $('#quizDiv').prop('hidden', true);
                    $('#workshopDiv').prop('hidden', true);
                }
                else if ($(this).attr("data-content") === 'workshop'){
                    $('.work').addClass("fontColor");
                    $('#workshopDiv').prop('hidden', false);
                    $('#discussionDiv').prop('hidden', true);
                    $('#quizDiv').prop('hidden', true);
                    $('#assignmentDiv').prop('hidden', true);
                }
            });

            $(".numericData").keypress(function (e) {
                if ((e.which != 8) && (e.which !=	46) && (e.which < 48 || e.which > 57)) {
                    return false;
                }
            });

            /*$('.abiCollapse').click(function () {
                let collapse_id_hex  =   $(this).attr("href");
                // let collapse_id =   collapse_id_hex.replace("#", "");
                console.log(collapse_id_hex);
                $(collapse_id_hex).removeClass("collapsing")
                setTimeout(function () {
                    console.log('aa')
                    console.log($(collapse_id_hex).removeClass("show"));
                }, 3000);

            });*/

        });

    </script>
@endsection

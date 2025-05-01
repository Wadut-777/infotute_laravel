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
            <div class="row" style="margin-bottom: 1%;margin-top: 1%">
                <div class="col-md-12 col-lg-4 col-xl-4 col-sm-12">
                    @include("lms.lms_flip_class_new")
                </div>
                <div class="col-12 col-lg-8 col-xl-8">
                    <div class="box">
                        @include('lms.lms-topbar')
                        <div class="box-header without-border">
                            <span style="font-weight: bold;font-size: 15px">All Workshop(s)</span>
                            <span style="margin-bottom: 5px;float: right">
                                <button class="btn btn-primary btn-sm" style="font-weight: bold" data-bs-toggle="modal" data-bs-target="#newWorkshopModal">New Workshop</button>
            </span>
                        </div>
                        <div class="box-body pt-0">
                            <div class="myadmin-dd dd" id="nestable4">
                                @foreach($allLMSWorkshop as $singleWork)
                                    <div class="col-12">
                                        <!-- Default box -->
                                        <div class="box" style="margin-bottom: 0px">
                                            <div class="box-body p-0">
                                                <ol class="dd-list">
                                                    <li class="dd-item dd-collapsed" data-id="singleWork{{$singleWork->id}}">
                                                        <div class="dd-handle bg-success-light"> {!! $singleWork->title !!}
                                                            <a class="text-danger p-1 pull-right"><i class="glyphicon glyphicon-trash"  onclick="deleteWorkshop({{$singleWork->id}})"></i></a></div>
                                                        <ol class="dd-list" style="padding-left: 10px">
                                                            <li class="dd-item" data-id="singleWork{{$singleWork->id}}">
                                                                <div class="dd-handle">
                                                                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                                                                        <div class="d-flex flex-column flex-sm-row my-1">
                                                                            <span style="margin-bottom: 5px;float: right">
                                                                                <a type="button" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1" data-bs-toggle="modal" data-bs-target="#workGrading{{$singleWork->id}}">
                                                                            Link Assessment
                                                                        </a>
                                                                                <!-- The Modal -->
                                                                                <div class="modal" id="workGrading{{$singleWork->id}}">
                                                                                    <div class="modal-dialog">
                                                                                        <div class="modal-content">
                                                                                            <form action="{{route('link-workshop-assessment')}}" method="post">
                                                                                            @csrf
                                                                                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                                                    <h4 class="modal-title col-12 text-center" style="color: black">Link Assessment</h4>
                                                                                                     <a type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                                                     </a>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-12">
                                                                                                            <label class="text-success form-label">Assessment</label>
                                                                                                            <select name="assessment" id="" class="form-control select2" style="width: 100%">
                                                                                                                <option value="" hidden>--select--</option>

                                                                                                                @foreach($assessmentAll as $singleAssess)
                                                                                                                    @php $check =   0; @endphp
                                                                                                                    @foreach($checkLinkAssessment as $singleLink)
                                                                                                                        @if(($singleAssess->assId==$singleLink->assessment_id)&&($singleLink->id==$singleWork->id)&&($singleLink->type=='workshop'))
                                                                                                                            @php $check =   1; @endphp
                                                                                                                            @break
                                                                                                                        @elseif(($singleAssess->assId==$singleLink->assessment_id)&&($check!=1))
                                                                                                                            @php $check =   2; @endphp
                                                                                                                            @break
                                                                                                                        @else

                                                                                                                        @endif
                                                                                                                    @endforeach
                                                                                                                    @if($check==1)
                                                                                                                        <option value="{{$singleAssess->assId}}" selected>{{$singleAssess->name}} [ Assessment Already Linked. ]</option>
                                                                                                                    @elseif($check==2)
                                                                                                                        <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment linked to other. ]</option>
                                                                                                                    @else
                                                                                                                        @if($singleAssess->max_point==$singleWork->score)
                                                                                                                            <option value="{{$singleAssess->assId}}">{{$singleAssess->name}}</option>
                                                                                                                        @else
                                                                                                                            <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment Score & Workshop Score are not same. ]</option>
                                                                                                                        @endif
                                                                                                                    @endif
                                                                                                                @endforeach
                                                                                                            </select>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                                                <div class="modal-footer">
                                                                                                    <input type="hidden" name="sid" value="{{$sid}}">
                                                                                                    <input type="hidden" name="workshop" value="{{$singleWork->id}}">
                                                                                                    <input type="submit" class="btn btn-primary" value="Save/Update">
                                                                                                    <a type="button" class="btn btn-default" data-bs-dismiss="modal">Close</a>
                                                                                                </div>
                                                                                                </div>
                                                                                            </form>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <a href="{{route('result-lms-workshop',$singleWork->id)}}" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1">Result</a>
                                                                                <a href="{{route('attempt-lms-workshop',$singleWork->id)}}" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1">Attempt Workshop</a>
                                                                                @if($singleWork->status=="live")
                                                                                    @if( \App\Services\MyHelper::checkWorkshopAttempt($singleWork->id)==1)
                                                                                        <label class="switch switch-border switch-primary mx-2">
                                                                                            <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork"
                                                                                                   {{--name="{{$singleWork->status}}" disabled value="{{$singleAssignment->id}}" data-status="{{$singleWork->status}}"--}}
                                                                                                   name="{{$singleWork->status}}" disabled value="{{$singleWork->id}}" data-status="{{$singleWork->status}}"
                                                                                                   checked data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger"
                                                                                                   data-size="normal">
                                                                                            <span class="switch-indicator"></span>
                                                                                            <span class="switch-description"></span>
                                                                                        </label>
                                                                                    @else
                                                                                        <label class="switch switch-border switch-primary mx-2">
                                                                                            <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork" name="{{$singleWork->status}}"
                                                                                                   value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" checked data-bs-toggle="toggle" data-on="Live"
                                                                                                   data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                                            <span class="switch-indicator"></span>
                                                                                            <span class="switch-description"></span>
                                                                                        </label>
                                                                                    @endif
                                                                                @else
                                                                                    <label class="switch switch-border switch-primary mx-2">
                                                                                            <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork" name="{{$singleWork->status}}"
                                                                                                   value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" data-bs-toggle="toggle" data-on="Live"
                                                                                                   data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                                            <span class="switch-indicator"></span>
                                                                                            <span class="switch-description"></span>
                                                                                        </label>
                                                                                @endif
                                                                           </span>
                                                                        </div>
                                                                    </div>
                                                                    <form action="{{route('update-workshop')}}" method="post" enctype="multipart/form-data">
                                                                        @csrf
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label" for="lecture">Title</label>
                                                                                    <input id="assTitle" type="text" class="form-control" name="title" value="{{$singleWork->title}}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label" for="lecture">Description</label>
                                                                                    <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control">{{$singleWork->description}}</textarea>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    @if($singleWork->score==0)
                                                                                        <span style="font-weight: bold;font-size: 12px">Score Base : No</span>
                                                                                    @else
                                                                                        <label class="text-success form-label" for="lecture">Max Score</label>
                                                                                        <input type="text" class="form-control numeric" name="score" value="{{$singleWork->score}}">
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="form-group">
                                                                                    <label class="text-success form-label" for="lecture">Attachment</label>
                                                                                    @php $sl=0; @endphp
                                                                                    @foreach($allLMSWorkshopAttachment as $singleAttachment)
                                                                                        @if($singleAttachment->workshop_id==$singleWork->id)
                                                                                            @php $sl++; @endphp
                                                                                            <a target="_blank" href="{{url('storage/LMS/Workshop/converted/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                                                                        @endif
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            @if($singleWork->online_submit==1)
                                                                                <div class="col-6">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <label class="text-success form-label">Submit Type : Online</label>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="text-success form-label">Word Limit</label>
                                                                                                <input type="text" id="wordLimit" name="wordLimit" class="form-control numericData" value="{{$singleWork->word_limit}}">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                            @if($singleWork->file_upload==1)
                                                                                <div class="col-6">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="text-success form-label">Submit Type : File Upload</label>

                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="text-success form-label" for="maxAttach">Max Attachment</label>
                                                                                                <input type="text" id="maxAttach" name="maxAttach" class="form-control numericData" value="{{$singleWork->max_attachment}}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label class="text-success form-label" for="fileSize">File Size (MB)</label>
                                                                                                <input type="text" id="fileSize" name="fileSize" class="form-control numericData" value="{{$singleWork->file_size}}">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-12">
                                                                                            <div class="form-group">
                                                                                                <label class="text-success form-label" for="fileType">Allowed File Type</label><br>
                                                                                                @foreach($allFileType as $singleFileType)
                                                                                                    @php $selected=0; @endphp
                                                                                                    @foreach($allLMSWorkshopFileType as $oneFileType)
                                                                                                        @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->workshop_id==$singleWork->id))
                                                                                                            @php $selected=1; @endphp
                                                                                                        @endif
                                                                                                    @endforeach
                                                                                                    <input class="form-check-input filled-in chk-col-primary" id="'{{$singleFileType->id}},'{{$singleWork->id}}'" type="checkbox" @if($selected==1) checked @endif name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                                                                                                    <label for="'{{$singleFileType->id}},'{{$singleWork->id}}'" class="form-check-label">{{$singleFileType->file_type}}</label>
                                                                                                @endforeach
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Available From</label>
                                                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                        <div class="col-sm-6">
                                                                                            <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleWork->available_date}}" />
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleWork->available_time}}" />

                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <div class="form-group">
                                                                                    <label class="form-control-label" for="lecture">Available Till</label>
                                                                                    <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                                        <div class="col-sm-6">
                                                                                            <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleWork->due_date}}" />
                                                                                        </div>
                                                                                        <div class="col-sm-6">
                                                                                            <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleWork->due_time}}" />
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-6">

                                                                                <input class="form-check-input filled-in chk-col-primary" id="allowWorkshop'{{$singleWork->id}}'" type="checkbox" @if($singleWork->enable_submit_after_due==1) checked @endif name="afterDueDate">
                                                                                <label class="form-check-label" for="allowWorkshop'{{$singleWork->id}}'">Allow Submit After Due Date
                                                                                </label>
                                                                            </div>
                                                                        </div>


                                                                        <div class="row">
                                                                            <div class="col-12" align="right">
                                                                                <input type="hidden" name="workshopId" value="{{$singleWork->id}}">
                                                                                <input type="submit" class="btn btn-primary" value="Update">
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </li>
                                                        </ol>
                                                    </li>
                                                </ol>
                                            </div>
                                        </div>
                                    </div>

                                    {{--<div class="expanel expanel-default mt-2" id="singleWork{{$singleWork->id}}">
                                        <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                            <div>
                                                <span class="fs-5"> {!! $singleWork->title !!} </span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <a class="text-white p-1" type="button" data-bs-toggle="collapse" data-bs-target="#work{{$singleWork->id}}" aria-expanded="false" aria-controls="workshop"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                <a class="text-white p-1"><i class="glyphicon glyphicon-trash"  onclick="deleteWorkshop({{$singleWork->id}})"></i></a>
                                            </div>
                                        </div>
                                        <div class="collapse" id="work{{$singleWork->id}}">
                                            <div class="border border-light p-3">
                                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                                                    <div class="d-flex flex-column flex-sm-row my-1">
                                                                    <span style="margin-bottom: 5px;float: right">
                                                                        <button type="button" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1" data-bs-toggle="modal" data-bs-target="#workGrading{{$singleWork->id}}">
                                                                    Link Assessment
                                                                </button>
                                                                        <!-- The Modal -->
                                                                        <div class="modal" id="workGrading{{$singleWork->id}}">
                                                                            <div class="modal-dialog">
                                                                                <div class="modal-content">
                                                                                    <form action="{{route('link-workshop-assessment')}}" method="post">
                                                                                    @csrf
                                                                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                                                                            <h4 class="modal-title col-12 text-center" style="color: black">Link Assessment</h4>
                                                                                             <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                                                                             </button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <div class="row">
                                                                                                <div class="col-sm-12">
                                                                                                    <label class="text-success form-label">Assessment</label>
                                                                                                    <select name="assessment" id="" class="form-control select2">
                                                                                                        <option value="" hidden>--select--</option>

                                                                                                        @foreach($assessmentAll as $singleAssess)
                                                                                                            @php $check =   0; @endphp
                                                                                                            @foreach($checkLinkAssessment as $singleLink)
                                                                                                                @if(($singleAssess->assId==$singleLink->assessment_id)&&($singleLink->id==$singleWork->id)&&($singleLink->type=='workshop'))
                                                                                                                    @php $check =   1; @endphp
                                                                                                                    @break
                                                                                                                @elseif(($singleAssess->assId==$singleLink->assessment_id)&&($check!=1))
                                                                                                                    @php $check =   2; @endphp
                                                                                                                    @break
                                                                                                                @else

                                                                                                                @endif
                                                                                                            @endforeach
                                                                                                            @if($check==1)
                                                                                                                <option value="{{$singleAssess->assId}}" selected>{{$singleAssess->name}} [ Assessment Already Linked. ]</option>
                                                                                                            @elseif($check==2)
                                                                                                                <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment linked to other. ]</option>
                                                                                                            @else
                                                                                                                @if($singleAssess->max_point==$singleWork->score)
                                                                                                                    <option value="{{$singleAssess->assId}}">{{$singleAssess->name}}</option>
                                                                                                                @else
                                                                                                                    <option style="color: red;" value="" disabled>{{$singleAssess->name}} [ Assessment Score & Workshop Score are not same. ]</option>
                                                                                                                @endif
                                                                                                            @endif
                                                                                                        @endforeach
                                                                                                    </select>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                                                        <div class="modal-footer">
                                                                                            <input type="hidden" name="sid" value="{{$sid}}">
                                                                                            <input type="hidden" name="workshop" value="{{$singleWork->id}}">
                                                                                            <button type="submit" class="btn btn-primary">Save/Update</button>
                                                                                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                                                                        </div>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <a href="{{route('result-lms-workshop',$singleWork->id)}}" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1">Result</a>
                                                                        <a href="{{route('attempt-lms-workshop',$singleWork->id)}}" class="btn btn-primary btn-sm mx-sm-1 mx-md-2 my-1">Attempt Workshop</a>
                                                                        @if($singleWork->status=="live")
                                                                            @if( \App\Services\MyHelper::checkWorkshopAttempt($singleWork->id)==1)
                                                                                <label class="switch switch-border switch-primary mx-2">
                                                                                    <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork"
                                                                                           name="{{$singleWork->status}}" disabled value="{{$singleAssignment->id}}" data-status="{{$singleWork->status}}"
                                                                                           checked data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger"
                                                                                           data-size="normal">
                                                                                    <span class="switch-indicator"></span>
                                                                                    <span class="switch-description"></span>
                                                                                </label>
                                                                            @else
                                                                                <label class="switch switch-border switch-primary mx-2">
                                                                                    <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork" name="{{$singleWork->status}}"
                                                                                           value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" checked data-bs-toggle="toggle" data-on="Live"
                                                                                           data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                                    <span class="switch-indicator"></span>
                                                                                    <span class="switch-description"></span>
                                                                                </label>
                                                                            @endif
                                                                        @else
                                                                            <label class="switch switch-border switch-primary mx-2">
                                                                                    <input type="checkbox" id="workStatus{{$singleWork->id}}" class="changeStatusWork" name="{{$singleWork->status}}"
                                                                                           value="{{$singleWork->id}}" data-status="{{$singleWork->status}}" data-bs-toggle="toggle" data-on="Live"
                                                                                           data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="normal">
                                                                                    <span class="switch-indicator"></span>
                                                                                    <span class="switch-description"></span>
                                                                                </label>
                                                                        @endif
                                                                   </span>
                                                    </div>
                                                </div>
                                                <form action="{{route('update-workshop')}}" method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="lecture">Title</label>
                                                                <input id="assTitle" type="text" class="form-control" name="title" value="{{$singleWork->title}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="lecture">Description</label>
                                                                <textarea name="description" id="assDescription" cols="30" rows="3" class="form-control">{{$singleWork->description}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                @if($singleWork->score==0)
                                                                    <span style="font-weight: bold;font-size: 12px">Score Base : No</span>
                                                                @else
                                                                    <label class="text-success form-label" for="lecture">Max Score</label>
                                                                    <input type="text" class="form-control numeric" name="score" value="{{$singleWork->score}}">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label class="text-success form-label" for="lecture">Attachment</label>
                                                                @php $sl=0; @endphp
                                                                @foreach($allLMSWorkshopAttachment as $singleAttachment)
                                                                    @if($singleAttachment->workshop_id==$singleWork->id)
                                                                        @php $sl++; @endphp
                                                                        <a target="_blank" href="{{url('storage/LMS/Workshop/converted/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        @if($singleWork->online_submit==1)
                                                            <div class="col-6">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <label class="text-success form-label">Submit Type : Online</label>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label class="text-success form-label">Word Limit</label>
                                                                            <input type="text" id="wordLimit" name="wordLimit" class="form-control numericData" value="{{$singleWork->word_limit}}">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        @if($singleWork->file_upload==1)
                                                            <div class="col-6">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label class="text-success form-label">Submit Type : File Upload</label>

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label class="text-success form-label" for="maxAttach">Max Attachment</label>
                                                                            <input type="text" id="maxAttach" name="maxAttach" class="form-control numericData" value="{{$singleWork->max_attachment}}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label class="text-success form-label" for="fileSize">File Size (MB)</label>
                                                                            <input type="text" id="fileSize" name="fileSize" class="form-control numericData" value="{{$singleWork->file_size}}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label class="text-success form-label" for="fileType">Allowed File Type</label><br>
                                                                            @foreach($allFileType as $singleFileType)
                                                                                @php $selected=0; @endphp
                                                                                @foreach($allLMSWorkshopFileType as $oneFileType)
                                                                                    @if(($singleFileType->id==$oneFileType->file_type_id)&&($oneFileType->workshop_id==$singleWork->id))
                                                                                        @php $selected=1; @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                <input class="form-check-input filled-in chk-col-primary" id="'{{$singleFileType->id}},'{{$singleWork->id}}'" type="checkbox" @if($selected==1) checked @endif name="fileType[]" value="{{$singleFileType->id}}" style="margin-right: 2%;margin-left: 2%">
                                                                                <label for="'{{$singleFileType->id}}','{{$singleWork->id}}'" class="form-check-label">{{$singleFileType->file_type}}</label>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="form-group">
                                                                <label class="form-control-label" for="lecture">Available From</label>
                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                    <div class="col-sm-6">
                                                                        <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{$singleWork->available_date}}" />
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{$singleWork->available_time}}" />

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-group">
                                                                <label class="form-control-label" for="lecture">Available Till</label>
                                                                <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                                    <div class="col-sm-6">
                                                                        <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{$singleWork->due_date}}" />
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <input type="time" class="form-control" id="availableToTime" name="availableToTime" value="{{$singleWork->due_time}}" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-6">

                                                            <input class="form-check-input filled-in chk-col-primary" id="allowWorkshop'{{$singleWork->id}}'" type="checkbox" @if($singleWork->enable_submit_after_due==1) checked @endif name="afterDueDate">
                                                            <label class="form-check-label" for="allowWorkshop'{{$singleWork->id}}'">Allow Submit After Due Date
                                                            </label>
                                                        </div>
                                                    </div>


                                                    <div class="row">
                                                        <div class="col-12" align="right">
                                                            <input type="hidden" name="workshopId" value="{{$singleWork->id}}">
                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>--}}
                                @endforeach
                            </div>
                            <?php echo $allLMSWorkshop->links(); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- new workshop Modal -->
            <div class="modal fade" id="newWorkshopModal" role="dialog">
                <div class="modal-dialog modal-lg">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <form action="{{route('save-workshop')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" style="color: black">New Workshop</h4>
                                <a type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </a>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="workTitle">Title</label>
                                            <input id="workTitle" type="text" class="form-control" name="title" value="{{old('title')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="workDescription">Description</label>
                                            <textarea name="description" id="workDescription" cols="30" rows="2" class="form-control">{{old('description')}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Attachment</label>
                                            <input type="file" name="file_attachment" class="form-control" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-6" style="padding-top: 4%">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Score Based</label>
                                            <div class="form-check form-check-inline">
                                                <input class="checkScoreEnable" type="radio" data-type="workshop" data-title="yes" name="scoreBased" id="exampleRadios9" value="yes" checked>
                                                <label class="form-check-label" for="exampleRadios9">
                                                    Yes
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="checkScoreEnable" type="radio" data-type="workshop" data-title="no" name="scoreBased" id="exampleRadios10" value="no">
                                                <label class="form-check-label" for="exampleRadios10">
                                                    No
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 divScoreEnable" id="divScoreEnableWorkshop">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Score</label>
                                            <input type="text" name="score" class="form-control numericData" placeholder="Max Score" value="{{old('score')}}">

                                            <div class="row" style="margin-left: 1%">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Grading</label>
                                                        <select name="gradings" id="" class="form-control gradingsWork select2">
                                                            <option value="" selected hidden>--select--</option>
                                                            <option value="grades">Grades</option>
                                                            <option value="rubric">Rubric</option>
                                                            <option value="percentage">Percentage</option>
                                                            <option value="actual_point">Actual Point</option>
                                                            <option value="manual_entry">Manual Entry</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6" style="padding-top: 8%">
                                                    <div class="form-group">
                                                        <select name="grades" id="" class="form-control allGradesWork select2" hidden>
                                                            @foreach($allGrades as $singleGrade)
                                                                <option value="{{$singleGrade->id}}">{{$singleGrade->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6" style="padding-top: 4%">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Submit Type</label>
                                            <div class="form-check form-check-inline">
                                                <input class="clsSubmitType checkType" type="radio" data-type="work" data-title="online" name="submitType" id="exampleRadios11" value="online" checked>
                                                <label class="form-check-label" for="exampleRadios11">
                                                    Online
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="clsSubmitType checkType" type="radio" data-type="work" data-title="file" name="submitType" id="exampleRadios12" value="file_upload">
                                                <label class="form-check-label" for="exampleRadios12">
                                                    File Upload
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="workOnline">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="workWordLimit">Word Limit</label>
                                            <input type="text" id="workWordLimit" name="wordLimit" class="form-control numericData" value="{{old('wordLimit')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6" id="workFileUpload" hidden>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="workFileSize">File Size (MB)</label>
                                                    <input type="text" id="workFileSize" name="fileSize" class="form-control numericData" value="{{old('fileSize')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="workMaxAttach">Max Attachment</label>
                                                    <input type="text" id="workMaxAttach" name="maxAttach" class="form-control numericData" value="{{old('maxAttach')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="text-success form-label" for="fileType">Allowed File Type</label><br>
                                                    @foreach($allFileType as $singleFileType)
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input filled-in chk-col-primary" type="checkbox" name="fileType[]" id="workshop{{$singleFileType->id}}" value="{{$singleFileType->id}}">
                                                            <label class="form-check-label" for="workshop{{$singleFileType->id}}">{{$singleFileType->file_type}}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Available From</label>
                                            <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                <div class="col-sm-6">
                                                    <input type="date" class="form-control" id="availableFromDate" name="availableFromDate" value="{{old('availableFromDate')}}" />
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="time" class="form-control" id="availableFromTime" name="availableFromTime" value="{{old('availableFromTime')}}" />

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Due Date</label>
                                            <div class="row" style="margin-left: 1%;margin-right: 1%">
                                                <div class="col-sm-6">
                                                    <input type="date" class="form-control" id="availableToDate" name="availableToDate" value="{{old('availableToDate')}}" />
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="time" class="form-control " id="availableToTime" name="availableToTime" value="{{old('availableToTime')}}" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6" style="padding-top: 4%">
                                        <div class="form-group">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input filled-in chk-col-primary" type="checkbox" name="afterDueDate" id="inlineCheckbox3" value="option1">
                                                <label class="text-success form-label" for="inlineCheckbox3">Allow Submit After Due Date</label>
                                            </div>
                                        </div>
                                    </div>

                                </div>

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
            $('#lms-discussion').removeClass("active show");
            $('#lms-workshop').addClass("active show");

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
        });

    </script>
@endsection





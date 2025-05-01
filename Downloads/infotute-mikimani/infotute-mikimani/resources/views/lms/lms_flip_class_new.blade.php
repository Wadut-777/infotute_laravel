<style>
    .panel-group .panel-collapse .panel-body {
        padding: 5px 5px;
    }
    .wrapper .border-light {
        border-color: #d8e5f3 !important;
    }
    .theme-success .switch.switch-primary input:checked ~ .switch-indicator::after {
        background-color: #2ceb29;
    }
    .tooltip-toggle {
        cursor: pointer;
        position: relative;
    }

    .tooltip-toggle::before {
        position: absolute;
        top: -60px;
        right: -40px;
        background-color: green;
        border-radius: 5px;
        color: #fff;
        content: attr(data-tooltip);
        padding: 5px;
        text-transform: none;
        -webkit-transition: all 0.5s ease;
        transition: all 0.5s ease;
        width: 250px;
    }


    .tooltip-toggle::after {
        position: absolute;
        top: -5px;
        left: 9px;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-top: 5px solid green;
        content: " ";
        font-size: 0;
        line-height: 0;
        margin-left: -5px;
        width: 0;
    }
    .tooltip-toggle::before,
    .tooltip-toggle::after {
        color: #efefef;
        font-family: monospace;
        font-size: 14px;
        opacity: 0;
        pointer-events: none;
        text-align: center;
    }

    .tooltip-toggle:hover::before,
    .tooltip-toggle:hover::after {
        opacity: 1;
        -webkit-transition: all 0.75s ease;
        transition: all 0.75s ease;
    }
</style>


<div class="box">
    <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
        <ul class="nav d-flex flex-sm-column flex-lg-row mt-1 mb-1" role="tablist">
            <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#flipclass" role="tab"><span class="navTabFont"></span> <span class="hidden-xs-down">Flip Class</span></a> </li>
            <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#global" role="tab"><span class="navTabFont"></span> <span class="hidden-xs-down">Global</span></a> </li>
        </ul>
    </div>
    <div class="box-body">
        <div class="tab-content mt-3 b-0 mb-0">

            {{--<p>
                <a class="btn btn-primary abiCollapse" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                    Link with href
                </a>
                <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                    Button with data-target
                </button>
            </p>--}}
            <div class="collapse" id="collapseExample">
                <div class="card card-body">
                    Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident.
                </div>
            </div>
            <div class="tab-pane m-t-10 fade active show" id="flipclass">
                <div class="panel-group" id="accordion">
                    <div class="myadmin-dd dd" id="nestable9">
                    @foreach($retrieveSubjectSections as $retrieveSingleSubjectSections)
                            <div class="col-12">
                                <!-- Default box -->
                                <div class="box" style="margin-bottom: 0px">
                                    <div class="box-body p-0">
                                        <ol class="dd-list">
                                            <li class="dd-item dd-collapsed" data-id="lmsSection{{$retrieveSingleSubjectSections->id}}">
                                                <div class="dd-handle bg-success-light">{{ $retrieveSingleSubjectSections->title }}

                                                    @can("lms-write")
                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a class="text-success pull-right p-1" data-bs-toggle="modal" data-tooltip="edit section" data-bs-target="#modalEditSection"><i class="glyphicon glyphicon-edit" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"></i></a>
                                                            <a class="text-success pull-right p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteSection('{{$retrieveSingleSubjectSections->id}}')"></i></a>
                                                        @endif
                                                    @endcan
                                                </div>
                                                <ol class="dd-list" style="padding-left: 10px">
                                                    <li class="dd-item" data-id="lmsSection{{$retrieveSingleSubjectSections->id}}">
                                                        <div class="dd-handle">
                                                            <div align="right">
                                                                <a class="tooltip-toggle" data-tooltip="schedule start date {{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_start_date )->format('d/m/y')}} schedule end Date {{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_end_date )->format('d/m/y')}}"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                @if($retrieveSingleSubjectSections->complete_start_date!=null && $retrieveSingleSubjectSections->complete_end_date!=null)
                                                                <a class="tooltip-toggle" data-tooltip="complete start date {{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->complete_start_date )->format('d/m/y')}} complete end Date {{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->complete_end_date )->format('d/m/y')}}"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                @else
                                                                    <a class="tooltip-toggle" data-tooltip="complete start date N/A complete end Date N/A"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                @endif
                                                            </div>
                                                            <span>{!!  $retrieveSingleSubjectSections->objective  !!}</span>
                                                            <div align="right">
                                                                <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#dateModal" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                                <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#completiondateModal" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                            </div>

                                                            <div class="myadmin-dd dd" id="nestable0">
                                                                @foreach($retrieveLectures as $retrieveSingleLectures)
                                                                    @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                                                        <div class="col-12">
                                                                            <!-- Default box -->
                                                                            <div class="box" style="margin-bottom: 0px">
                                                                                <div class="box-body p-0">
                                                                                    <ol class="dd-list">
                                                                                        <li class="dd-item dd-collapsed" data-id="lecture{{$retrieveSingleLectures->id}}">
                                                                                            <div class="dd-handle bg-success-light">
                                                                                                <div class="row">
                                                                                                    <div class="col-6">{{$retrieveSingleLectures->title}}</div>
                                                                                                    <div align="right" class="col-6">
                                                                                                        <label class="switch switch-border switch-primary p-1">
                                                                                                            @can("lms-write")
                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                    <input class="changeStatus" type="checkbox" id="{{$retrieveSingleLectures->id}}" value="{{$retrieveSingleLectures->id}}"  name="{{$retrieveSingleLectures->status}}" value="" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                                                                                                @endif
                                                                                                            @endcan
                                                                                                            <span class="switch-indicator"></span>
                                                                                                            <span class="switch-description"></span>
                                                                                                        </label>
                                                                                                        @can("lms-write")
                                                                                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <a class="text-success p-1" data-bs-toggle="modal" data-tooltip="edit" data-bs-target="#modalEditLecture"><i class="glyphicon glyphicon-edit" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                                                                <a class="text-success p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                            <ol class="dd-list" style="padding-left: 10px">
                                                                                                <li class="dd-item" data-id="lmsSection{{$retrieveSingleSubjectSections->id}}">
                                                                                                    <div class="dd-handle">
                                                                                                        <div align="right">
                                                                                                            <a class="tooltip-toggle" data-tooltip="schedule start date {{ \Carbon\Carbon::parse($retrieveSingleLectures->schedule_start_date )->format('d/m/y')}} schedule end Date {{ \Carbon\Carbon::parse($retrieveSingleLectures->schedule_end_date )->format('d/m/y')}}"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                                                            @if($retrieveSingleLectures->complete_start_date!=null && $retrieveSingleLectures->complete_end_date!=null)
                                                                                                                <a class="tooltip-toggle" data-tooltip="complete start date {{ \Carbon\Carbon::parse($retrieveSingleLectures->complete_start_date )->format('d/m/y')}} complete end Date {{ \Carbon\Carbon::parse($retrieveSingleLectures->complete_end_date )->format('d/m/y')}}"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                                                            @else
                                                                                                                <a class="tooltip-toggle" data-tooltip="complete start date N/A complete end Date N/A"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                                                            @endif
                                                                                                        </div>
                                                                                                        <span>{!! $retrieveSingleLectures->description !!}</span>
                                                                                                        <div align="right">
                                                                                                            <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#LecturedateModal" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                                                                            <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#LecturecompletiondateModal" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                                                                        </div>
                                                                                                        <table class="table card-table">
                                                                                                            @foreach($retrieveLecturesVideos as $retrieveSingleLecturesVideos)
                                                                                                                @if($retrieveSingleLecturesVideos->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LectureVideo{{$retrieveSingleLecturesVideos->id}}">
                                                                                                                        <td> <i class="fa fa-play"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'video',$retrieveSingleLecturesVideos->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesVideos->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureVideo('{{$retrieveSingleLecturesVideos->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                            @foreach($retrieveLecturesAudios as $retrieveSingleLecturesAudios)
                                                                                                                @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LectureAudio{{$retrieveSingleLecturesAudios->id}}">
                                                                                                                        <td><i class="fa fa-headphones"></i>&nbsp;<a  href="{{route("view-lms-media",[$sid,'audio',$retrieveSingleLecturesAudios->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesAudios->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureAudio('{{$retrieveSingleLecturesAudios->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach


                                                                                                            @foreach($retrieveLecturesDocs as $retrieveSingleLecturesDoc)
                                                                                                                @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LectureDocument{{$retrieveSingleLecturesDoc->id}}">
                                                                                                                        <td><i class="fa fa-book"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'document',$retrieveSingleLecturesDoc->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesDoc->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureDoc('{{$retrieveSingleLecturesDoc->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                            @foreach($retrieveLecturesPresentations as $retrieveSingleLecturesPresentation)
                                                                                                                @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LecturePresentation{{$retrieveSingleLecturesPresentation->id}}">
                                                                                                                        <td><i class="fa fa-desktop"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'presentation',$retrieveSingleLecturesPresentation->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesPresentation->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLecturePresentation('{{$retrieveSingleLecturesPresentation->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                            @foreach($retrieveLecturesTexts as $retrieveSingleLecturesText)
                                                                                                                @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LectureText{{$retrieveSingleLecturesText->id}}">
                                                                                                                        <td><i class="fa fa-file-text"></i><a href="{{route("view-lms-media",[$sid,'text',$retrieveSingleLecturesText->id,$class_id,$secId])}}"><span> {{$retrieveSingleLecturesText->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-edit" data-tooltip="edit" style="color: #467fcf;font-size: 15px;" data-bs-toggle="modal" @if($retrieveSingleLecturesText->type=="text") data-bs-target="#modalEditLectureText" @elseif($retrieveSingleLecturesText->type=="link") data-bs-target="#modalEditLectureLink" @endif onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;"  onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                        </table>
                                                                                                        <div class="d-flex flex-row justify-content-center mt-2" style="font-size: x-large">
                                                                                                            <div class="p-1">
                                                                                                                <i class="glyphicon glyphicon-text-width" data-tooltip="add text" title="add text" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                                                   data-bs-toggle="modal" data-bs-target="#modalNewLectureText"></i>
                                                                                                            </div>
                                                                                                            <div class="p-1" style="margin-left:1%">
                                                                                                                <i class="glyphicon glyphicon-file" data-tooltip="add document" title="add document" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                                                   data-bs-toggle="modal" data-bs-target="#modalNewLectureDocument"></i>
                                                                                                            </div>
                                                                                                            <div class="p-1" style="margin-left:1%">
                                                                                                                <i class="glyphicon glyphicon-headphones" data-tooltip="add audio" title="add audio" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureAudio"></i>
                                                                                                            </div>
                                                                                                            <div class="p-1" style="margin-left:1%">
                                                                                                                <i class="glyphicon glyphicon-camera" title="add video" data-tooltip="add video" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureVideo"></i>
                                                                                                            </div>

                                                                                                            <div class="p-1" style="margin-left:1%">
                                                                                                                <i class="glyphicon glyphicon-picture" data-tooltip="add image" title="add image" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                                                   data-bs-toggle="modal" data-bs-target="#modalNewLectureImage"></i>
                                                                                                            </div>
                                                                                                            <div class="p-1" style="margin-left:1%">
                                                                <span  data-bs-toggle="modal" data-bs-target="#modalNewLectureLink">
                                                                        <a class="fa fa-youtube" style="font-size: 20px" data-bs-toggle="tooltip" data-placement="top" title="Youtube Link" onclick="setLectureID('{{$retrieveSingleLectures->id}}')">
                                                                        </a>
                                                                    </span>
                                                                                                            </div>

                                                                                                        </div>
                                                                                                    </div>
                                                                                                </li>
                                                                                            </ol>
                                                                                        </li>
                                                                                    </ol>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        {{--<div class="panel panel-default active" id="lecture{{$retrieveSingleLectures->id}}" style="margin-top: 1%">
                                                                            <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                                                                <div>
                                                                                    <span class="fs-5">Lecture : {{$retrieveSingleLectures->title}}</span>
                                                                                </div>
                                                                                <div>
                                                                                    <label class="switch switch-border switch-primary p-1">
                                                                                        @can("lms-write")
                                                                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                <input class="changeStatus" type="checkbox" id="{{$retrieveSingleLectures->id}}" value="{{$retrieveSingleLectures->id}}"  name="{{$retrieveSingleLectures->status}}" value="" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                                                                            @endif
                                                                                        @endcan
                                                                                        <span class="switch-indicator"></span>
                                                                                        <span class="switch-description"></span>
                                                                                    </label>
                                                                                    <a class="text-white p-1" type="button" data-parent="#accordion{{$retrieveSingleSubjectSections->id}}" data-bs-toggle="collapse" data-bs-target="#innerCollapse{{$retrieveSingleLectures->id}}" aria-expanded="false" aria-controls="collapseExample"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                                                    @can("lms-write")
                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                            <a class="text-white p-1" data-bs-toggle="modal" data-tooltip="edit" data-bs-target="#modalEditLecture"><i class="glyphicon glyphicon-edit" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                                            <a class="text-white p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                                        @endif
                                                                                    @endcan
                                                                                </div>
                                                                            </div>
                                                                            <div id="innerCollapse{{$retrieveSingleLectures->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="innerHeadingOne">
                                                                                <div class="border border-light p-2">
                                                                                    <div align="right">
                                                                                        <a class="tooltip-toggle" data-tooltip="schedule start date {{ \Carbon\Carbon::parse($retrieveSingleLectures->schedule_start_date )->format('d/m/y')}} schedule end Date {{ \Carbon\Carbon::parse($retrieveSingleLectures->schedule_end_date )->format('d/m/y')}}"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                                        @if($retrieveSingleLectures->complete_start_date!=null && $retrieveSingleLectures->complete_end_date!=null)
                                                                                            <a class="tooltip-toggle" data-tooltip="complete start date {{ \Carbon\Carbon::parse($retrieveSingleLectures->complete_start_date )->format('d/m/y')}} complete end Date {{ \Carbon\Carbon::parse($retrieveSingleLectures->complete_end_date )->format('d/m/y')}}"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                                        @else
                                                                                            <a class="tooltip-toggle" data-tooltip="complete start date N/A complete end Date N/A"><i class="fa fa-calendar" style="color: #1bafec" ></i></a>
                                                                                        @endif
                                                                                    </div>
                                                                                    <span>{!! $retrieveSingleLectures->description !!}</span>
                                                                                    <div align="right">
                                                                                        <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#LecturedateModal" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                                                        <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#LecturecompletiondateModal" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                                                    </div>
                                                                                    <table class="table card-table">
                                                                                        @foreach($retrieveLecturesVideos as $retrieveSingleLecturesVideos)
                                                                                            @if($retrieveSingleLecturesVideos->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                <tr class="border-bottom" id="LectureVideo{{$retrieveSingleLecturesVideos->id}}">
                                                                                                    <td> <i class="fa fa-play"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'video',$retrieveSingleLecturesVideos->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesVideos->title}}</span></a></td>
                                                                                                    <td class="text-right">
                                                                                                        @can("lms-write")
                                                                                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureVideo('{{$retrieveSingleLecturesVideos->id}}')"></i>
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    </td>
                                                                                                </tr>
                                                                                            @endif
                                                                                        @endforeach

                                                                                        @foreach($retrieveLecturesAudios as $retrieveSingleLecturesAudios)
                                                                                            @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                <tr class="border-bottom" id="LectureAudio{{$retrieveSingleLecturesAudios->id}}">
                                                                                                    <td><i class="fa fa-headphones"></i>&nbsp;<a  href="{{route("view-lms-media",[$sid,'audio',$retrieveSingleLecturesAudios->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesAudios->title}}</span></a></td>
                                                                                                    <td class="text-right">
                                                                                                        @can("lms-write")
                                                                                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureAudio('{{$retrieveSingleLecturesAudios->id}}')"></i>
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    </td>
                                                                                                </tr>
                                                                                            @endif
                                                                                        @endforeach


                                                                                        @foreach($retrieveLecturesDocs as $retrieveSingleLecturesDoc)
                                                                                            @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                <tr class="border-bottom" id="LectureDocument{{$retrieveSingleLecturesDoc->id}}">
                                                                                                    <td><i class="fa fa-book"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'document',$retrieveSingleLecturesDoc->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesDoc->title}}</span></a></td>
                                                                                                    <td class="text-right">
                                                                                                        @can("lms-write")
                                                                                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureDoc('{{$retrieveSingleLecturesDoc->id}}')"></i>
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    </td>
                                                                                                </tr>
                                                                                            @endif
                                                                                        @endforeach

                                                                                        @foreach($retrieveLecturesPresentations as $retrieveSingleLecturesPresentation)
                                                                                            @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                <tr class="border-bottom" id="LecturePresentation{{$retrieveSingleLecturesPresentation->id}}">
                                                                                                    <td><i class="fa fa-desktop"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'presentation',$retrieveSingleLecturesPresentation->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesPresentation->title}}</span></a></td>
                                                                                                    <td class="text-right">
                                                                                                        @can("lms-write")
                                                                                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLecturePresentation('{{$retrieveSingleLecturesPresentation->id}}')"></i>
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    </td>
                                                                                                </tr>
                                                                                            @endif
                                                                                        @endforeach

                                                                                        @foreach($retrieveLecturesTexts as $retrieveSingleLecturesText)
                                                                                            @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                <tr class="border-bottom" id="LectureText{{$retrieveSingleLecturesText->id}}">
                                                                                                    <td><i class="fa fa-file-text"></i><a href="{{route("view-lms-media",[$sid,'text',$retrieveSingleLecturesText->id,$class_id,$secId])}}"><span> {{$retrieveSingleLecturesText->title}}</span></a></td>
                                                                                                    <td class="text-right">
                                                                                                        @can("lms-write")
                                                                                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                <i class="fa fa-edit" data-tooltip="edit" style="color: #467fcf;font-size: 15px;" data-bs-toggle="modal" @if($retrieveSingleLecturesText->type=="text") data-bs-target="#modalEditLectureText" @elseif($retrieveSingleLecturesText->type=="link") data-bs-target="#modalEditLectureLink" @endif onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                                                <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;"  onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                                            @endif
                                                                                                        @endcan
                                                                                                    </td>
                                                                                                </tr>
                                                                                            @endif
                                                                                        @endforeach

                                                                                    </table>
                                                                                    <div class="d-flex flex-row justify-content-center mt-2" style="font-size: x-large">
                                                                                        <div class="p-1">
                                                                                            <i class="glyphicon glyphicon-text-width" data-tooltip="add text" title="add text" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                               data-bs-toggle="modal" data-bs-target="#modalNewLectureText"></i>
                                                                                        </div>
                                                                                        <div class="p-1" style="margin-left:1%">
                                                                                            <i class="glyphicon glyphicon-file" data-tooltip="add document" title="add document" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                               data-bs-toggle="modal" data-bs-target="#modalNewLectureDocument"></i>
                                                                                        </div>
                                                                                        <div class="p-1" style="margin-left:1%">
                                                                                            <i class="glyphicon glyphicon-headphones" data-tooltip="add audio" title="add audio" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureAudio"></i>
                                                                                        </div>
                                                                                        <div class="p-1" style="margin-left:1%">
                                                                                            <i class="glyphicon glyphicon-camera" title="add video" data-tooltip="add video" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureVideo"></i>
                                                                                        </div>

                                                                                        <div class="p-1" style="margin-left:1%">
                                                                                            <i class="glyphicon glyphicon-picture" data-tooltip="add image" title="add image" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                               data-bs-toggle="modal" data-bs-target="#modalNewLectureImage"></i>
                                                                                        </div>
                                                                                        <div class="p-1" style="margin-left:1%">
                                                                <span  data-bs-toggle="modal" data-bs-target="#modalNewLectureLink">
                                                                        <a class="fa fa-youtube" style="font-size: 20px" data-bs-toggle="tooltip" data-placement="top" title="Youtube Link" onclick="setLectureID('{{$retrieveSingleLectures->id}}')">
                                                                        </a>
                                                                    </span>
                                                                                        </div>

                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>--}}
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                                @can("lms-write")
                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <div align="right" style="padding: 7px">
                                                                            <a data-bs-toggle="modal" data-bs-target="#modalNewLecture" onclick="setSectionID('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-plus" style="color: #5ed84f"></i>&nbsp;Add Lecture</a>
                                                                        </div>
                                                                    @endif
                                                                @endcan
                                                        </div>
                                                    </li>
                                                </ol>
                                            </li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                    @endforeach
                    </div>
                    {{--@foreach($retrieveSubjectSections as $retrieveSingleSubjectSections)
                        <div class="panel panel-default active" id="lmsSection{{$retrieveSingleSubjectSections->id}}" style="margin-top: 1%">
                            <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                <div>
                                    <span class="fs-4">{{ $retrieveSingleSubjectSections->title }}</span>
                                </div>
                                <div>
                                    <a class="text-white p-1" type="button" data-bs-parent="#accordion" data-bs-toggle="collapse" data-bs-target="#collapse{{$retrieveSingleSubjectSections->id}}" aria-expanded="false" aria-controls="collapseExample"><i class="glyphicon glyphicon-chevron-down" ></i></a>
                                    @can("lms-write")
                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a class="text-white p-1" data-bs-toggle="modal" data-tooltip="edit section" data-bs-target="#modalEditSection"><i class="glyphicon glyphicon-edit" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"></i></a>
                                            <a class="text-white p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteSection('{{$retrieveSingleSubjectSections->id}}')"></i></a>
                                        @endif
                                    @endcan
                                </div>
                            </div>

                            <div id="collapse{{$retrieveSingleSubjectSections->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                <div class="border border-light p-2">
                                    <div class="panel-group" id="accordion{{$retrieveSingleSubjectSections->id}}" role="tablist" aria-multiselectable="true">
                                        <div align="right">
                                            <span class="badge badge-pill badge-secondary-light">{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_start_date )->format('d/m/Y')}}</span>
                                            <span class="badge badge-pill badge-secondary-light">{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_end_date )->format('d/m/Y')}}</span>
                                            <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#dateModal" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                            <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#completiondateModal" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                            </div>
                                        <span>{!!  $retrieveSingleSubjectSections->objective  !!}</span>
                                        @foreach($retrieveLectures as $retrieveSingleLectures)
                                            @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                                <div class="panel panel-default active" id="lecture{{$retrieveSingleLectures->id}}" style="margin-top: 1%">
                                                    <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                                        <div>
                                                            <span class="fs-5">Lecture : {{$retrieveSingleLectures->title}}</span>
                                                        </div>
                                                        <div>
                                                            <label class="switch switch-border switch-primary p-1">
                                                                @can("lms-write")
                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <input class="changeStatus" type="checkbox" id="{{$retrieveSingleLectures->id}}" value="{{$retrieveSingleLectures->id}}"  name="{{$retrieveSingleLectures->status}}" value="" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                                                    @endif
                                                                @endcan
                                                                <span class="switch-indicator"></span>
                                                                <span class="switch-description"></span>
                                                            </label>
                                                            <a class="text-white p-1" type="button" data-parent="#accordion{{$retrieveSingleSubjectSections->id}}" data-bs-toggle="collapse" data-bs-target="#innerCollapse{{$retrieveSingleLectures->id}}" aria-expanded="false" aria-controls="collapseExample"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                            @can("lms-write")
                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <a class="text-white p-1" data-bs-toggle="modal" data-tooltip="edit" data-bs-target="#modalEditLecture"><i class="glyphicon glyphicon-edit" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                    <a class="text-white p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </div>
                                                    <div id="innerCollapse{{$retrieveSingleLectures->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="innerHeadingOne">
                                                        <div class="border border-light p-2">
                                                            <span>{!! $retrieveSingleLectures->description !!}</span>
                                                            <table class="table card-table">
                                                                @foreach($retrieveLecturesVideos as $retrieveSingleLecturesVideos)
                                                                    @if($retrieveSingleLecturesVideos->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LectureVideo{{$retrieveSingleLecturesVideos->id}}">
                                                                            <td> <i class="fa fa-play"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'video',$retrieveSingleLecturesVideos->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesVideos->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureVideo('{{$retrieveSingleLecturesVideos->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                                @foreach($retrieveLecturesAudios as $retrieveSingleLecturesAudios)
                                                                    @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LectureAudio{{$retrieveSingleLecturesAudios->id}}">
                                                                            <td><i class="fa fa-headphones"></i>&nbsp;<a  href="{{route("view-lms-media",[$sid,'audio',$retrieveSingleLecturesAudios->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesAudios->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureAudio('{{$retrieveSingleLecturesAudios->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach


                                                                @foreach($retrieveLecturesDocs as $retrieveSingleLecturesDoc)
                                                                    @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LectureDocument{{$retrieveSingleLecturesDoc->id}}">
                                                                            <td><i class="fa fa-book"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'document',$retrieveSingleLecturesDoc->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesDoc->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureDoc('{{$retrieveSingleLecturesDoc->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                                @foreach($retrieveLecturesPresentations as $retrieveSingleLecturesPresentation)
                                                                    @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LecturePresentation{{$retrieveSingleLecturesPresentation->id}}">
                                                                            <td><i class="fa fa-desktop"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'presentation',$retrieveSingleLecturesPresentation->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesPresentation->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLecturePresentation('{{$retrieveSingleLecturesPresentation->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                                @foreach($retrieveLecturesTexts as $retrieveSingleLecturesText)
                                                                    @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LectureText{{$retrieveSingleLecturesText->id}}">
                                                                            <td><i class="fa fa-file-text"></i><a href="{{route("view-lms-media",[$sid,'text',$retrieveSingleLecturesText->id,$class_id,$secId])}}"><span> {{$retrieveSingleLecturesText->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-edit" data-tooltip="edit" style="color: #467fcf;font-size: 15px;" data-bs-toggle="modal" @if($retrieveSingleLecturesText->type=="text") data-bs-target="#modalEditLectureText" @elseif($retrieveSingleLecturesText->type=="link") data-bs-target="#modalEditLectureLink" @endif onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;"  onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                            </table>
                                                            <div class="d-flex flex-row justify-content-center mt-2" style="font-size: x-large">
                                                                <div class="p-1">
                                                                    <i class="glyphicon glyphicon-text-width" data-tooltip="add text" title="add text" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                       data-bs-toggle="modal" data-bs-target="#modalNewLectureText"></i>
                                                                </div>
                                                                <div class="p-1" style="margin-left:1%">
                                                                    <i class="glyphicon glyphicon-file" data-tooltip="add document" title="add document" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                       data-bs-toggle="modal" data-bs-target="#modalNewLectureDocument"></i>
                                                                </div>
                                                                <div class="p-1" style="margin-left:1%">
                                                                    <i class="glyphicon glyphicon-headphones" data-tooltip="add audio" title="add audio" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureAudio"></i>
                                                                </div>
                                                                <div class="p-1" style="margin-left:1%">
                                                                    <i class="glyphicon glyphicon-camera" title="add video" data-tooltip="add video" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureVideo"></i>
                                                                </div>

                                                                <div class="p-1" style="margin-left:1%">
                                                                    <i class="glyphicon glyphicon-picture" data-tooltip="add image" title="add image" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                       data-bs-toggle="modal" data-bs-target="#modalNewLectureImage"></i>
                                                                </div>
                                                                <div class="p-1" style="margin-left:1%">
                                                                <span  data-bs-toggle="modal" data-bs-target="#modalNewLectureLink">
                                                                        <a class="fa fa-youtube" style="font-size: 20px" data-bs-toggle="tooltip" data-placement="top" title="Youtube Link" onclick="setLectureID('{{$retrieveSingleLectures->id}}')">
                                                                        </a>
                                                                    </span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                        @can("lms-write")
                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <div align="right" style="padding: 7px">
                                                    <a data-bs-toggle="modal" data-bs-target="#modalNewLecture" onclick="setSectionID('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-plus" style="color: #5ed84f"></i>&nbsp;Add Lecture</a>
                                                </div>
                                            @endif
                                        @endcan


                                    </div><!-- panel-group -->
                                </div>
                            </div>
                        </div>
                    @endforeach--}}
                    @can("lms-write")
                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            @role('super_admin')
                        @else
                            <div class="col-12" align="right">
                                <button class="btn btn-success-light btn-xs" data-bs-toggle="modal" data-bs-target="#modalNewSection" style="margin-top: 5%"> <span>+</span> Add Section </button>
                            </div>
                            @endrole
                        @endif
                    @endcan
                </div>
                <a class="btn btn-success btn-xs" href="{{route('lesson-planner',[$sid,$class_id,$secId])}}">Lesson Planner</a>
            </div>

            <div class="tab-pane fade" id="global">
                <div class="panel-group" role="tablist" aria-multiselectable="true">
                    <div class="myadmin-dd dd" id="nestable6">
                    @foreach($retrieveSubjectSectionsGlobal as $retrieveSingleSubjectSections)
                        <div class="col-12">
                            <!-- Default box -->
                            <div class="box" style="margin-bottom: 0px">
                                <div class="box-body p-0">
                                    <ol class="dd-list">
                                        <li class="dd-item dd-collapsed" data-id="lmsSection{{$retrieveSingleSubjectSections->id}}">
                                            <div class="dd-handle bg-success-light">{{ $retrieveSingleSubjectSections->title }}
                                                @can("lms-write")
                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a class="text-success p-1  pull-right" data-bs-toggle="modal" data-tooltip="edit section" data-bs-target="#modalEditSection"><i class="glyphicon glyphicon-edit" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"></i></a>
                                                            <a class="text-success p-1 pull-right" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteSection('{{$retrieveSingleSubjectSections->id}}')"></i></a>
                                                        @endif
                                                    @endcan
                                            </div>
                                            <ol class="dd-list" style="padding-left: 10px">
                                                <li class="dd-item" data-id="lmsSection{{$retrieveSingleSubjectSections->id}}">
                                                    <div class="dd-handle">
                                                        <span>{!!  $retrieveSingleSubjectSections->objective  !!}</span>
                                                        <span class="badge badge-pill badge-secondary-light">{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_start_date )->format('d/m/Y')}}</span>
                                                        <span class="badge badge-pill badge-secondary-light">{{ \Carbon\Carbon::parse($retrieveSingleSubjectSections->schedule_end_date )->format('d/m/Y')}}</span>
                                                        <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#dateModal" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                        <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#completiondateModal" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                        <div class="myadmin-dd dd" id="nestable1">
                                                        @foreach($retrieveLecturesGlobal as $retrieveSingleLectures)
                                                                @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                                                <div class="col-12">
                                                                    <div class="box" style="margin-bottom: 0px">
                                                                        <div class="box-body p-0">
                                                                            <ol class="dd-list">
                                                                                <li class="dd-item dd-collapsed" data-id="lecture{{$retrieveSingleLectures->id}}">
                                                                                    <div class="dd-handle bg-success-light">
                                                                                        <div class="row">
                                                                                            <div class="col-7">{{$retrieveSingleLectures->title}}</div>
                                                                                            <div class="col-5">
                                                                                                <label class="switch switch-border switch-primary ">
                                                                                                    @can("lms-write")
                                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <input class="changeStatus" type="checkbox" id="{{$retrieveSingleLectures->id}}" value="{{$retrieveSingleLectures->id}}"  name="{{$retrieveSingleLectures->status}}" value="" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                    <span class="switch-indicator"></span>
                                                                                                    <span class="switch-description"></span>
                                                                                                </label>
                                                                                                @can("lms-write")
                                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                        <a class="text-success pull-right p-1" data-bs-toggle="modal" data-tooltip="edit" data-bs-target="#modalEditLecture"><i class="glyphicon glyphicon-edit" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                                                        <a class="text-success pull-right p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                                                    @endif
                                                                                                @endcan
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                    <ol class="dd-list" style="padding-left: 10px">
                                                                                        <li class="dd-item" data-id="lecture{{$retrieveSingleLectures->id}}">
                                                                                            <div class="dd-handle">
                                                                                                <span>{!! $retrieveSingleLectures->description !!}</span>
                                                                                                <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#LecturedateModal" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                                                                <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#LecturecompletiondateModal" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"><i class="fa fa-calendar-o" aria-hidden="true"></i></button>
                                                                                                <table class="table card-table ">
                                                                                                            @foreach($retrieveLecturesVideosGlobal as $retrieveSingleLecturesVideos)
                                                                                                                @if($retrieveSingleLecturesVideos->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LectureVideo{{$retrieveSingleLecturesVideos->id}}">
                                                                                                                        <td> <i class="fa fa-play"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'video',$retrieveSingleLecturesVideos->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesVideos->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureVideo('{{$retrieveSingleLecturesVideos->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                            @foreach($retrieveLecturesAudiosGlobal as $retrieveSingleLecturesAudios)
                                                                                                                @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LectureAudio{{$retrieveSingleLecturesAudios->id}}">
                                                                                                                        <td><i class="fa fa-headphones"></i>&nbsp;<a  href="{{route("view-lms-media",[$sid,'audio',$retrieveSingleLecturesAudios->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesAudios->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureAudio('{{$retrieveSingleLecturesAudios->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach


                                                                                                            @foreach($retrieveLecturesDocsGlobal as $retrieveSingleLecturesDoc)
                                                                                                                @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LectureDocument{{$retrieveSingleLecturesDoc->id}}">
                                                                                                                        <td><i class="fa fa-book"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'document',$retrieveSingleLecturesDoc->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesDoc->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureDoc('{{$retrieveSingleLecturesDoc->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                            @foreach($retrieveLecturesPresentationsGlobal as $retrieveSingleLecturesPresentation)
                                                                                                                @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LecturePresentation{{$retrieveSingleLecturesPresentation->id}}">
                                                                                                                        <td><i class="fa fa-desktop"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'presentation',$retrieveSingleLecturesPresentation->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesPresentation->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLecturePresentation('{{$retrieveSingleLecturesPresentation->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                            @foreach($retrieveLecturesTextsGlobal as $retrieveSingleLecturesText)
                                                                                                                @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                                                    <tr class="border-bottom" id="LectureText{{$retrieveSingleLecturesText->id}}">
                                                                                                                        <td><i class="fa fa-file-text"></i><a href="{{route("view-lms-media",[$sid,'text',$retrieveSingleLecturesText->id,$class_id,$secId])}}"><span> {{$retrieveSingleLecturesText->title}}</span></a></td>
                                                                                                                        <td class="text-right">
                                                                                                                            @can("lms-write")
                                                                                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                                                    <i class="fa fa-edit" data-tooltip="edit" style="color: #467fcf;font-size: 15px;" data-bs-toggle="modal" @if($retrieveSingleLecturesText->type=="text") data-bs-target="#modalEditLectureText" @elseif($retrieveSingleLecturesText->type=="link") data-bs-target="#modalEditLectureLink" @endif onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                                                                    <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;"  onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                                                                @endif
                                                                                                                            @endcan
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endif
                                                                                                            @endforeach

                                                                                                        </table>
                                                                                                <div class="d-flex flex-row justify-content-center mt-2" style="font-size: x-large;">

                                                                                                            <div class="p-1">
                                                                                                                <i class="glyphicon glyphicon-text-width" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-tooltip="add text" title="add text" data-bs-toggle="modal" data-bs-target="#modalNewLectureText"></i>
                                                                                                            </div>
                                                                                                            <div class="p-1">
                                                                                                                <i class="glyphicon glyphicon-file" data-tooltip="add document" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                                                   data-bs-toggle="modal" data-bs-target="#modalNewLectureDocument"></i>
                                                                                                            </div>
                                                                                                            <div class="p-1" style="margin-left:1%">
                                                                                                                <i class="glyphicon glyphicon-headphones" data-tooltip="add audio" title="add audio" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureAudio"></i>
                                                                                                            </div>
                                                                                                            <div class="p-1" style="margin-left:1%">
                                                                                                                <i class="glyphicon glyphicon-camera" data-tooltip="add video" title="add video" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureVideo"></i>
                                                                                                            </div>

                                                                                                            <div class="p-1" style="margin-left:1%">
                                                                                                                <i class="glyphicon glyphicon-picture" data-tooltip="add image" title="add image" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                                                   data-bs-toggle="modal" data-bs-target="#modalNewLectureImage"></i>
                                                                                                            </div>
                                                                                                            <div class="p-1" style="margin-left:1%">
                                                            <span  data-bs-toggle="modal" title="add document" data-tooltip="add document" data-bs-target="#modalNewLectureLink">
                                                                    <a class="fa fa-youtube" style="font-size: 20px" data-bs-toggle="tooltip" data-placement="top" title="Youtube Link" onclick="setLectureID('{{$retrieveSingleLectures->id}}')">
                                                                    </a>
                                                                </span>
                                                                                                            </div>

                                                                                                        </div>
                                                                                            </div>
                                                                                        </li>
                                                                                    </ol>
                                                                                </li>
                                                                            </ol>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                   {{-- <div class="panel panel-default active" id="lecture{{$retrieveSingleLectures->id}}" style="margin-top: 1%">
                                                                        <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                                                            <div>
                                                                                <span class="fs-4">--}}{{--Lecture :--}}{{-- {{$retrieveSingleLectures->title}}</span>
                                                                            </div>
                                                                            <div>
                                                                                <label class="switch switch-border switch-primary p-1">
                                                                                    @can("lms-write")
                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                            <input class="changeStatus" type="checkbox" id="{{$retrieveSingleLectures->id}}" value="{{$retrieveSingleLectures->id}}"  name="{{$retrieveSingleLectures->status}}" value="" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                                                                        @endif
                                                                                    @endcan
                                                                                    <span class="switch-indicator"></span>
                                                                                    <span class="switch-description"></span>
                                                                                </label>
                                                                                <a class="text-white p-1" type="button" data-parent="#accordion" data-bs-toggle="collapse" data-bs-target="#innerCollapse{{$retrieveSingleLectures->id}}" aria-expanded="false" aria-controls="collapseExample"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <a class="text-white p-1" data-bs-toggle="modal" data-tooltip="edit" data-bs-target="#modalEditLecture"><i class="glyphicon glyphicon-edit" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                                        <a class="text-white p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                                    @endif
                                                                                @endcan
                                                                            </div>
                                                                        </div>
                                                                        <div id="innerCollapse{{$retrieveSingleLectures->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="innerHeadingOne">
                                                                            <div class="border border-light p-2">
                                                                                <span>{!! $retrieveSingleLectures->description !!}</span>
                                                                                <table class="table card-table ">
                                                                                    @foreach($retrieveLecturesVideosGlobal as $retrieveSingleLecturesVideos)
                                                                                        @if($retrieveSingleLecturesVideos->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                            <tr class="border-bottom" id="LectureVideo{{$retrieveSingleLecturesVideos->id}}">
                                                                                                <td> <i class="fa fa-play"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'video',$retrieveSingleLecturesVideos->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesVideos->title}}</span></a></td>
                                                                                                <td class="text-right">
                                                                                                    @can("lms-write")
                                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureVideo('{{$retrieveSingleLecturesVideos->id}}')"></i>
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach

                                                                                    @foreach($retrieveLecturesAudiosGlobal as $retrieveSingleLecturesAudios)
                                                                                        @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                            <tr class="border-bottom" id="LectureAudio{{$retrieveSingleLecturesAudios->id}}">
                                                                                                <td><i class="fa fa-headphones"></i>&nbsp;<a  href="{{route("view-lms-media",[$sid,'audio',$retrieveSingleLecturesAudios->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesAudios->title}}</span></a></td>
                                                                                                <td class="text-right">
                                                                                                    @can("lms-write")
                                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureAudio('{{$retrieveSingleLecturesAudios->id}}')"></i>
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach


                                                                                    @foreach($retrieveLecturesDocsGlobal as $retrieveSingleLecturesDoc)
                                                                                        @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                            <tr class="border-bottom" id="LectureDocument{{$retrieveSingleLecturesDoc->id}}">
                                                                                                <td><i class="fa fa-book"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'document',$retrieveSingleLecturesDoc->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesDoc->title}}</span></a></td>
                                                                                                <td class="text-right">
                                                                                                    @can("lms-write")
                                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureDoc('{{$retrieveSingleLecturesDoc->id}}')"></i>
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach

                                                                                    @foreach($retrieveLecturesPresentationsGlobal as $retrieveSingleLecturesPresentation)
                                                                                        @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                            <tr class="border-bottom" id="LecturePresentation{{$retrieveSingleLecturesPresentation->id}}">
                                                                                                <td><i class="fa fa-desktop"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'presentation',$retrieveSingleLecturesPresentation->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesPresentation->title}}</span></a></td>
                                                                                                <td class="text-right">
                                                                                                    @can("lms-write")
                                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLecturePresentation('{{$retrieveSingleLecturesPresentation->id}}')"></i>
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach

                                                                                    @foreach($retrieveLecturesTextsGlobal as $retrieveSingleLecturesText)
                                                                                        @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                                                                            <tr class="border-bottom" id="LectureText{{$retrieveSingleLecturesText->id}}">
                                                                                                <td><i class="fa fa-file-text"></i><a href="{{route("view-lms-media",[$sid,'text',$retrieveSingleLecturesText->id,$class_id,$secId])}}"><span> {{$retrieveSingleLecturesText->title}}</span></a></td>
                                                                                                <td class="text-right">
                                                                                                    @can("lms-write")
                                                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                                            <i class="fa fa-edit" data-tooltip="edit" style="color: #467fcf;font-size: 15px;" data-bs-toggle="modal" @if($retrieveSingleLecturesText->type=="text") data-bs-target="#modalEditLectureText" @elseif($retrieveSingleLecturesText->type=="link") data-bs-target="#modalEditLectureLink" @endif onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                                            <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;"  onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                                        @endif
                                                                                                    @endcan
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    @endforeach

                                                                                </table>
                                                                                <div class="d-flex flex-row justify-content-center mt-2" style="font-size: x-large;">

                                                                                    <div class="p-1">
                                                                                        <i class="glyphicon glyphicon-text-width" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-tooltip="add text" title="add text" data-bs-toggle="modal" data-bs-target="#modalNewLectureText"></i>
                                                                                    </div>
                                                                                    <div class="p-1">
                                                                                        <i class="glyphicon glyphicon-file" data-tooltip="add document" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                           data-bs-toggle="modal" data-bs-target="#modalNewLectureDocument"></i>
                                                                                    </div>
                                                                                    <div class="p-1" style="margin-left:1%">
                                                                                        <i class="glyphicon glyphicon-headphones" data-tooltip="add audio" title="add audio" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureAudio"></i>
                                                                                    </div>
                                                                                    <div class="p-1" style="margin-left:1%">
                                                                                        <i class="glyphicon glyphicon-camera" data-tooltip="add video" title="add video" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureVideo"></i>
                                                                                    </div>

                                                                                    <div class="p-1" style="margin-left:1%">
                                                                                        <i class="glyphicon glyphicon-picture" data-tooltip="add image" title="add image" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                           data-bs-toggle="modal" data-bs-target="#modalNewLectureImage"></i>
                                                                                    </div>
                                                                                    <div class="p-1" style="margin-left:1%">
                                                            <span  data-bs-toggle="modal" title="add document" data-tooltip="add document" data-bs-target="#modalNewLectureLink">
                                                                    <a class="fa fa-youtube" style="font-size: 20px" data-bs-toggle="tooltip" data-placement="top" title="Youtube Link" onclick="setLectureID('{{$retrieveSingleLectures->id}}')">
                                                                    </a>
                                                                </span>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                        @can("lms-global-write")
                                                                @if(!in_array('lms-global-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <div align="right" style="padding: 7px">
                                                                        <a data-bs-toggle="modal" data-bs-target="#modalNewLecture" onclick="setSectionID('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-plus" style="color: #5ed84f"></i>&nbsp;Add Lecture</a>
                                                                    </div>
                                                                @endif
                                                            @endcan
                                                    </div>
                                                </li>
                                            </ol>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                            {{--<div class="panel panel-default active" id="lmsSection{{$retrieveSingleSubjectSections->id}}" style="margin-top: 1%">
                            <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                <div>
                                    <span class="fs-4">{{ $retrieveSingleSubjectSections->title }}</span>
                                </div>
                                <div>
                                    <a class="text-white p-1" type="button" data-parent="#accordion" data-bs-toggle="collapse" data-bs-target="#collapse{{$retrieveSingleSubjectSections->id}}" aria-expanded="false" aria-controls="collapseExample"><i class="glyphicon glyphicon-chevron-down" ></i></a>
                                    @can("lms-write")
                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a class="text-white p-1" data-bs-toggle="modal" data-tooltip="edit section" data-bs-target="#modalEditSection"><i class="glyphicon glyphicon-edit" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"></i></a>
                                            <a class="text-white p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteSection('{{$retrieveSingleSubjectSections->id}}')"></i></a>
                                        @endif
                                    @endcan
                                </div>
                            </div>

                            <div id="collapse{{$retrieveSingleSubjectSections->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                <div class="border border-light p-2">
                                    <div class="panel-group"  role="tablist" aria-multiselectable="true">
                                        <span>{!!  $retrieveSingleSubjectSections->objective  !!}</span>
                                        @foreach($retrieveLecturesGlobal as $retrieveSingleLectures)
                                            @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                                <div class="panel panel-default active" id="lecture{{$retrieveSingleLectures->id}}" style="margin-top: 1%">
                                                    <div class="d-flex flex-row justify-content-between bg-primary rounded-3 align-items-center p-1 px-2">
                                                        <div>
                                                            <span class="fs-4">--}}{{--Lecture :--}}{{-- {{$retrieveSingleLectures->title}}</span>
                                                        </div>
                                                        <div>
                                                            <label class="switch switch-border switch-primary p-1">
                                                                @can("lms-write")
                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                        <input class="changeStatus" type="checkbox" id="{{$retrieveSingleLectures->id}}" value="{{$retrieveSingleLectures->id}}"  name="{{$retrieveSingleLectures->status}}" value="" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif data-bs-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                                                    @endif
                                                                @endcan
                                                                <span class="switch-indicator"></span>
                                                                <span class="switch-description"></span>
                                                            </label>
                                                            <a class="text-white p-1" type="button" data-parent="#accordion" data-bs-toggle="collapse" data-bs-target="#innerCollapse{{$retrieveSingleLectures->id}}" aria-expanded="false" aria-controls="collapseExample"><i class="glyphicon glyphicon-chevron-down"></i></a>
                                                            @can("lms-write")
                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <a class="text-white p-1" data-bs-toggle="modal" data-tooltip="edit" data-bs-target="#modalEditLecture"><i class="glyphicon glyphicon-edit" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                    <a class="text-white p-1" data-tooltip="delete section"><i class="glyphicon glyphicon-trash" onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i></a>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </div>
                                                    <div id="innerCollapse{{$retrieveSingleLectures->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="innerHeadingOne">
                                                        <div class="border border-light p-2">
                                                            <span>{!! $retrieveSingleLectures->description !!}</span>
                                                            <table class="table card-table ">
                                                                @foreach($retrieveLecturesVideosGlobal as $retrieveSingleLecturesVideos)
                                                                    @if($retrieveSingleLecturesVideos->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LectureVideo{{$retrieveSingleLecturesVideos->id}}">
                                                                            <td> <i class="fa fa-play"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'video',$retrieveSingleLecturesVideos->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesVideos->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureVideo('{{$retrieveSingleLecturesVideos->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                                @foreach($retrieveLecturesAudiosGlobal as $retrieveSingleLecturesAudios)
                                                                    @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LectureAudio{{$retrieveSingleLecturesAudios->id}}">
                                                                            <td><i class="fa fa-headphones"></i>&nbsp;<a  href="{{route("view-lms-media",[$sid,'audio',$retrieveSingleLecturesAudios->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesAudios->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureAudio('{{$retrieveSingleLecturesAudios->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach


                                                                @foreach($retrieveLecturesDocsGlobal as $retrieveSingleLecturesDoc)
                                                                    @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LectureDocument{{$retrieveSingleLecturesDoc->id}}">
                                                                            <td><i class="fa fa-book"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'document',$retrieveSingleLecturesDoc->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesDoc->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLectureDoc('{{$retrieveSingleLecturesDoc->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                                @foreach($retrieveLecturesPresentationsGlobal as $retrieveSingleLecturesPresentation)
                                                                    @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LecturePresentation{{$retrieveSingleLecturesPresentation->id}}">
                                                                            <td><i class="fa fa-desktop"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'presentation',$retrieveSingleLecturesPresentation->id,$class_id,$secId])}}"><span>{{$retrieveSingleLecturesPresentation->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;" onclick="deleteLecturePresentation('{{$retrieveSingleLecturesPresentation->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                                @foreach($retrieveLecturesTextsGlobal as $retrieveSingleLecturesText)
                                                                    @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LectureText{{$retrieveSingleLecturesText->id}}">
                                                                            <td><i class="fa fa-file-text"></i><a href="{{route("view-lms-media",[$sid,'text',$retrieveSingleLecturesText->id,$class_id,$secId])}}"><span> {{$retrieveSingleLecturesText->title}}</span></a></td>
                                                                            <td class="text-right">
                                                                                @can("lms-write")
                                                                                    @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                                        <i class="fa fa-edit" data-tooltip="edit" style="color: #467fcf;font-size: 15px;" data-bs-toggle="modal" @if($retrieveSingleLecturesText->type=="text") data-bs-target="#modalEditLectureText" @elseif($retrieveSingleLecturesText->type=="link") data-bs-target="#modalEditLectureLink" @endif onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;"  onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                            </table>
                                                            <div class="d-flex flex-row justify-content-center mt-2" style="font-size: x-large;">

                                                                <div class="p-1">
                                                                    <i class="glyphicon glyphicon-text-width" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-tooltip="add text" title="add text" data-bs-toggle="modal" data-bs-target="#modalNewLectureText"></i>
                                                                </div>
                                                                <div class="p-1">
                                                                    <i class="glyphicon glyphicon-file" data-tooltip="add document" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                       data-bs-toggle="modal" data-bs-target="#modalNewLectureDocument"></i>
                                                                </div>
                                                                <div class="p-1" style="margin-left:1%">
                                                                    <i class="glyphicon glyphicon-headphones" data-tooltip="add audio" title="add audio" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureAudio"></i>
                                                                </div>
                                                                <div class="p-1" style="margin-left:1%">
                                                                    <i class="glyphicon glyphicon-camera" data-tooltip="add video" title="add video" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-bs-toggle="modal" data-bs-target="#modalNewLectureVideo"></i>
                                                                </div>

                                                                <div class="p-1" style="margin-left:1%">
                                                                    <i class="glyphicon glyphicon-picture" data-tooltip="add image" title="add image" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                       data-bs-toggle="modal" data-bs-target="#modalNewLectureImage"></i>
                                                                </div>
                                                                <div class="p-1" style="margin-left:1%">
                                                            <span  data-bs-toggle="modal" title="add document" data-tooltip="add document" data-bs-target="#modalNewLectureLink">
                                                                    <a class="fa fa-youtube" style="font-size: 20px" data-bs-toggle="tooltip" data-placement="top" title="Youtube Link" onclick="setLectureID('{{$retrieveSingleLectures->id}}')">
                                                                    </a>
                                                                </span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                        @can("lms-global-write")
                                            @if(!in_array('lms-global-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <div align="right" style="padding: 7px">
                                                    <a data-bs-toggle="modal" data-bs-target="#modalNewLecture" onclick="setSectionID('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-plus" style="color: #5ed84f"></i>&nbsp;Add Lecture</a>
                                                </div>
                                            @endif
                                        @endcan


                                    </div><!-- panel-group -->
                                </div>
                            </div>
                        </div>--}}
                    @endforeach
                    </div>
                    @can("lms-global-write")
                        @if(!in_array('lms-global-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <div class="col-12" align="right">
                                <button class="btn btn-success-light btn-xs" data-bs-toggle="modal" data-bs-target="#modalNewSection" style="margin-top: 5%"> <span>+</span> Add Section </button>
                            </div>

                        @endif
                    @endcan
                </div>
            </div>
        </div>

    </div>
</div>

@can("lms-write")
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
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="editSectionStartDate">Start Date</label>
                                        <input type="date" class="form-control" name="startDate" id="editSectionStartDate" placeholder="Enter Start Date">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="editSectionEndDate">End Date</label>
                                        <input type="date" class="form-control" name="endDate" id="editSectionEndDate" placeholder="Enter End Date">
                                    </div>
                                </div>
                            </div>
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
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                    <label class="text-success form-label" for="startDate">Start Date</label>
                                    <input type="date" class="form-control" name="startDate" id="startDate" placeholder="Enter Start Date">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                    <label class="text-success form-label" for="endDate">End Date</label>
                                    <input type="date" class="form-control" name="endDate" id="endDate" placeholder="Enter End Date">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                            <label class="text-success form-label" for="sectionTitle">Section Title</label>
                            <input type="text" class="form-control" name="sectionTitle" id="sectionTitle" placeholder="Enter a Title" required>
                            </div>
                            <div class="form-group">
                            <label class="text-success form-label" for="sectionObjective">What will Student be able to do at the end of this section?</label>
                            <input type="text" class="form-control" name="sectionObjective" id="sectionObjective" required placeholder="Enter a Learning Objective">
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
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="LecturestartDate">Start Date</label>
                                        <input type="date" class="form-control" name="LecturestartDate" id="LecturestartDate" placeholder="Enter Start Date">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="LectureendDate">End Date</label>
                                        <input type="date" class="form-control" name="LectureendDate" id="LectureendDate" placeholder="Enter End Date">
                                    </div>
                                </div>
                            </div>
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

        <div class="modal fade" id="dateModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('lms-save-schedule-date')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Add Date</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="startDate">Start Date</label>
                                        <input type="date" class="form-control" name="startDate" id="startDate" placeholder="Enter Start Date">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="endDate">End Date</label>
                                        <input type="date" class="form-control" name="endDate" id="endDate" placeholder="Enter End Date">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="StartDateId" id="StartDateId" value="">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="completiondateModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('lms-save-complete-date')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Completion Date</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="completestartDate">Start Date</label>
                                        <input type="date" class="form-control" name="completestartDate" id="completestartDate" placeholder="Enter Start Date">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="completeendDate">End Date</label>
                                        <input type="date" class="form-control" name="completeendDate" id="completeendDate" placeholder="Enter End Date">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="CompleteDateId" id="CompleteDateId" value="">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="LecturedateModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('lms-save-lecture-schedule-date')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Add Date</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="startDate">Start Date</label>
                                        <input type="date" class="form-control" name="startDate" id="startDate" placeholder="Enter Start Date">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="endDate">End Date</label>
                                        <input type="date" class="form-control" name="endDate" id="endDate" placeholder="Enter End Date">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="LectureStartDateId" id="LectureStartDateId" value="">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="LecturecompletiondateModal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('lms-save-lecture-complete-date')}}" method="post">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" style="color: black">Completion Date</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="completestartDate">Start Date</label>
                                        <input type="date" class="form-control" name="completestartDate" id="completestartDate" placeholder="Enter Start Date">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="completeendDate">End Date</label>
                                        <input type="date" class="form-control" name="completeendDate" id="completeendDate" placeholder="Enter End Date">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <input type="hidden" name="LectureCompleteDateId" id="LectureCompleteDateId" value="">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @endif
@endcan

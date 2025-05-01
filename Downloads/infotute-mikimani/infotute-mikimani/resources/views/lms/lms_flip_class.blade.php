<div class="card">
    <div class="card-header">
{{--        <h2 class="card-title">Flip Class</h2>--}}
        <div id="basicwizard" class="border pt-0" {{--style="border: 1px solid #dee2e6"--}}>
            <ul class="nav nav-tabs nav-justified">
                <li class="nav-item"><a href="#flipclass" data-toggle="tab" class="nav-link font-bold"><span class="navTabFont">Flip Class</span></a></li>
                <li class="nav-item"><a href="#global" data-toggle="tab" class="nav-link font-bold"><span class="navTabFont">Global</span></a></li>
            </ul>
        </div>
    </div>
    <div class="card-body">
        <div class="panel-group" role="tablist" aria-multiselectable="true">
            <div class="tab-content mt-3 b-0 mb-0">
                <div class="tab-pane m-t-10 fade active show" id="flipclass">
                    @foreach($retrieveSubjectSections as $retrieveSingleSubjectSections)
                        <div class="panel panel-default active" id="lmsSection{{$retrieveSingleSubjectSections->id}}" style="margin-top: 1%">
                            <div class="panel-heading " role="tab" id="headingOne">
                                <h4 class="panel-title">
                                    <a role="button" aria-expanded="true" aria-controls="collapseOne">
                                        {{ $retrieveSingleSubjectSections->title }}
                                        <div style="float:right;">
                                            <i class="fa fa-chevron-down"  data-parent="#accordion" href="#collapse{{$retrieveSingleSubjectSections->id}}" data-toggle="collapse" style="color: #ff685c;font-size: 13px;"></i>
                                            @can("lms-write")
                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    &nbsp;<i class="fa fa-edit" data-tooltip="edit section" style="color: #32cafe;font-size: 13px;" data-toggle="modal" data-target="#modalEditSection" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"></i>
                                                    &nbsp;<i class="fa fa-trash" data-tooltip="delete section" style="color: red;font-size: 13px;" onclick="deleteSection('{{$retrieveSingleSubjectSections->id}}')"></i>
                                                @endif
                                            @endcan
                                        </div>
                                    </a>
                                </h4>
                            </div>
                            <div id="collapse{{$retrieveSingleSubjectSections->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                <div class="panel-body">
                                    <div class="panel-group"  role="tablist" aria-multiselectable="true">
                                        <span>{!!  $retrieveSingleSubjectSections->objective  !!}</span>
                                        @foreach($retrieveLectures as $retrieveSingleLectures)
                                            @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                                <div class="panel panel-default active" id="lecture{{$retrieveSingleLectures->id}}" style="margin-top: 1%">
                                                    <div class="panel-heading" role="tab" id="innerHeadingOne">
                                                        <div class="panel-title">
                                                            <a role="button" aria-expanded="true" aria-controls="innerCollapseOne">
                                                                Lecture : {{$retrieveSingleLectures->title}}
                                                                <div style="float:right;">
                                                                    @can("lms-write")
                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                            <input type="checkbox" id="{{$retrieveSingleLectures->id}}" class="changeStatus" name="{{$retrieveSingleLectures->status}}" value="{{$retrieveSingleLectures->id}}" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                                                        @endif
                                                                    @endcan
                                                                    {{--<button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="true" autocomplete="off">
                                                                        <div class="handle"></div>
                                                                    </button>--}}
                                                                    <i class="fa fa-chevron-down"  data-parent="#accordion" href="#innerCollapse{{$retrieveSingleLectures->id}}" data-toggle="collapse" style="color: #ff685c;font-size: 13px;"></i>
                                                                    @can("lms-write")
                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                            &nbsp;<i class="fa fa-edit" data-tooltip="edit" style="color: #32cafe;font-size: 13px;" data-toggle="modal" data-target="#modalEditLecture" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"></i>
                                                                            &nbsp;<i class="fa fa-trash" data-tooltip="delete section" style="color: red;font-size: 13px;" onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i>
                                                                        @endif
                                                                    @endcan
                                                                </div>

                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div id="innerCollapse{{$retrieveSingleLectures->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="innerHeadingOne">
                                                        <div class="panel-body">
                                                            <span>{!! $retrieveSingleLectures->description !!}</span>
                                                            <table class="table card-table ">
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
                                                                                        <i class="fa fa-edit" data-tooltip="edit" style="color: #467fcf;font-size: 15px;" data-toggle="modal" @if($retrieveSingleLecturesText->type=="text") data-target="#modalEditLectureText" @elseif($retrieveSingleLecturesText->type=="link") data-target="#modalEditLectureLink" @endif onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;"  onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                            </table>
                                                            @can("lms-write")
                                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <div class="col-12" style="padding-top: 15px">
                                                                        <div class="row">
                                                                            <div class="col-2">
                                                                                <i class="fa fa-text-width" data-tooltip="add text" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLectureText"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <i class="fa fa-file" data-tooltip="add document" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                   data-toggle="modal" data-target="#modalNewLectureDocument"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <i class="fa fa-headphones" data-tooltip="add audio" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLectureAudio"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <i class="fa fa-video-camera" data-tooltip="add video" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLectureVideo"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <i class="fa fa-picture-o" data-tooltip="add image" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLectureImage"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                <span  data-toggle="modal" data-target="#modalNewLectureLink">
                                                                    <a class="fa fa-youtube" style="font-size: 30px" data-toggle="tooltip" data-placement="top" title="Youtube Link" onclick="setLectureID('{{$retrieveSingleLectures->id}}')">

                                                                    </a>
                                                                </span>
                                                                                {{--                                                                <i class="fa fa-youtube" data-toggle="modal" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-target="#modalNewLectureLink"></i>--}}
                                                                            </div>
                                                                        {{--<div>
                                                                            <span data-toggle="modal" data-target="#modalNewLectureLink">
                                                                                <a data-toggle="tooltip" data-placement="top" title="Tooltip">
                                                                                  Hover Me
                                                                                </a>
                                                                            </span>
                                                                        </div>--}}
                                                                        <!--                                                            <div class="col-2">
                                                                <i class="fa fa-desktop" data-tooltip="add presentation" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLecturePresentation"></i>
                                                            </div>-->
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                        @can("lms-write")
                                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <div style="padding: 7px">
                                                    <a data-toggle="modal" data-target="#modalNewLecture" onclick="setSectionID('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-plus" style="color: #5ed84f"></i>&nbsp;Add Lecture</a>
                                                </div>
                                            @endif
                                        @endcan


                                    </div><!-- panel-group -->
                                </div>
                            </div>
                        </div>
                    @endforeach
                        @can("lms-write")
                            @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                @role('super_admin')
                                @else
                                    <div style="padding: 7px">
                                        <a data-toggle="modal" data-target="#modalNewSection"><i class="fa fa-plus" style="color: #5ed84f"></i>&nbsp;Add Section</a>
                                    </div>
                                @endrole
                            @endif
                        @endcan
                </div>
                <div class="tab-pane m-t-10 fade" id="global">
                    @foreach($retrieveSubjectSectionsGlobal as $retrieveSingleSubjectSections)
                        <div class="panel panel-default active" id="lmsSection{{$retrieveSingleSubjectSections->id}}" style="margin-top: 1%">
                            <div class="panel-heading " role="tab" id="headingOne">
                                <h4 class="panel-title">
                                    <a role="button" aria-expanded="true" aria-controls="collapseOne">
                                        {{ $retrieveSingleSubjectSections->title }}
                                        <div style="float:right;">
                                            <i class="fa fa-chevron-down"  data-parent="#accordion" href="#collapse{{$retrieveSingleSubjectSections->id}}" data-toggle="collapse" style="color: #ff685c;font-size: 13px;"></i>
                                            @can("lms-write")
                                                @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    &nbsp;<i class="fa fa-edit" data-tooltip="edit section" style="color: #32cafe;font-size: 13px;" data-toggle="modal" data-target="#modalEditSection" onclick="retrieveSectionDetails('{{$retrieveSingleSubjectSections->id}}')"></i>
                                                    &nbsp;<i class="fa fa-trash" data-tooltip="delete section" style="color: red;font-size: 13px;" onclick="deleteSection('{{$retrieveSingleSubjectSections->id}}')"></i>
                                                @endif
                                            @endcan
                                        </div>
                                    </a>
                                </h4>
                            </div>
                            <div id="collapse{{$retrieveSingleSubjectSections->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                <div class="panel-body">
                                    <div class="panel-group"  role="tablist" aria-multiselectable="true">
                                        <span>{!!  $retrieveSingleSubjectSections->objective  !!}</span>
                                        @foreach($retrieveLecturesGlobal as $retrieveSingleLectures)
                                            @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                                <div class="panel panel-default active" id="lecture{{$retrieveSingleLectures->id}}" style="margin-top: 1%">
                                                    <div class="panel-heading" role="tab" id="innerHeadingOne">
                                                        <div class="panel-title">
                                                            <a role="button" aria-expanded="true" aria-controls="innerCollapseOne">
                                                                Lecture : {{$retrieveSingleLectures->title}}
                                                                <div style="float:right;">
                                                                    @can("lms-write")
                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                            <input type="checkbox" id="{{$retrieveSingleLectures->id}}" class="changeStatus" name="{{$retrieveSingleLectures->status}}" value="{{$retrieveSingleLectures->id}}" data-status="{{$retrieveSingleLectures->status}}" @if($retrieveSingleLectures->status=="live") checked @endif data-toggle="toggle" data-on="Live" data-off="Draft" data-onstyle="success" data-offstyle="danger" data-size="medium" data-style="ios">
                                                                        @endif
                                                                    @endcan
                                                                    {{--<button type="button" class="btn btn-sm btn-toggle" data-toggle="button" aria-pressed="true" autocomplete="off">
                                                                        <div class="handle"></div>
                                                                    </button>--}}
                                                                    <i class="fa fa-chevron-down"  data-parent="#accordion" href="#innerCollapse{{$retrieveSingleLectures->id}}" data-toggle="collapse" style="color: #ff685c;font-size: 13px;"></i>
                                                                    @can("lms-write")
                                                                        @if(!in_array('lms-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                            &nbsp;<i class="fa fa-edit" data-tooltip="edit" style="color: #32cafe;font-size: 13px;" data-toggle="modal" data-target="#modalEditLecture" onclick="retrieveLectureDetails('{{$retrieveSingleLectures->id}}')"></i>
                                                                            &nbsp;<i class="fa fa-trash" data-tooltip="delete section" style="color: red;font-size: 13px;" onclick="deleteLecture('{{$retrieveSingleLectures->id}}')"></i>
                                                                        @endif
                                                                    @endcan
                                                                </div>

                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div id="innerCollapse{{$retrieveSingleLectures->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="innerHeadingOne">
                                                        <div class="panel-body">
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
                                                                                        <i class="fa fa-edit" data-tooltip="edit" style="color: #467fcf;font-size: 15px;" data-toggle="modal" @if($retrieveSingleLecturesText->type=="text") data-target="#modalEditLectureText" @elseif($retrieveSingleLecturesText->type=="link") data-target="#modalEditLectureLink" @endif onclick="retrieveLectureTextDetails('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                        <i class="fa fa-trash" data-tooltip="delete" style="color: red;font-size: 15px;"  onclick="deleteLectureText('{{$retrieveSingleLecturesText->id}}')"></i>
                                                                                    @endif
                                                                                @endcan
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                @endforeach

                                                            </table>
                                                            @can("lms-global-write")
                                                                @if(!in_array('lms-global-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                                    <div class="col-12" style="padding-top: 15px">
                                                                        <div class="row">
                                                                            <div class="col-2">
                                                                                <i class="fa fa-text-width" data-tooltip="add text" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLectureText"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <i class="fa fa-file" data-tooltip="add document" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')"
                                                                                   data-toggle="modal" data-target="#modalNewLectureDocument"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <i class="fa fa-headphones" data-tooltip="add audio" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLectureAudio"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <i class="fa fa-video-camera" data-tooltip="add video" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLectureVideo"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <i class="fa fa-picture-o" data-tooltip="add image" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLectureImage"></i>
                                                                            </div>
                                                                            <div class="col-2">
                                                                <span  data-toggle="modal" data-target="#modalNewLectureLink">
                                                                    <a class="fa fa-youtube" style="font-size: 30px" data-toggle="tooltip" data-placement="top" title="Youtube Link" onclick="setLectureID('{{$retrieveSingleLectures->id}}')">

                                                                    </a>
                                                                </span>
                                                                                {{--                                                                <i class="fa fa-youtube" data-toggle="modal" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-target="#modalNewLectureLink"></i>--}}
                                                                            </div>
                                                                        {{--<div>
                                                                            <span data-toggle="modal" data-target="#modalNewLectureLink">
                                                                                <a data-toggle="tooltip" data-placement="top" title="Tooltip">
                                                                                  Hover Me
                                                                                </a>
                                                                            </span>
                                                                        </div>--}}
                                                                        <!--                                                            <div class="col-2">
                                                                <i class="fa fa-desktop" data-tooltip="add presentation" style="font-size: 30px" onclick="setLectureID('{{$retrieveSingleLectures->id}}')" data-toggle="modal" data-target="#modalNewLecturePresentation"></i>
                                                            </div>-->
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                        @can("lms-global-write")
                                            @if(!in_array('lms-global-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <div style="padding: 7px">
                                                    <a data-toggle="modal" data-target="#modalNewLecture" onclick="setSectionID('{{$retrieveSingleSubjectSections->id}}')"><i class="fa fa-plus" style="color: #5ed84f"></i>&nbsp;Add Lecture</a>
                                                </div>
                                            @endif
                                        @endcan


                                    </div><!-- panel-group -->
                                </div>
                            </div>
                        </div>
                    @endforeach
                        @can("lms-global-write")
                            @if(!in_array('lms-global-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                <div style="padding: 7px">
                                    <a data-toggle="modal" data-target="#modalNewSection"><i class="fa fa-plus" style="color: #5ed84f"></i>&nbsp;Add Section</a>
                                </div>
                            @endif
                        @endcan
                </div>
            </div>

        </div>
    </div>
</div>

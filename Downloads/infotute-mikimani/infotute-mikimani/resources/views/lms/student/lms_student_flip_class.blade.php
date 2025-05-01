<div class="card">
    <div class="card-header">
        <h2 class="card-title">Flip Class</h2>
    </div>
    <div class="">
        <div class="card-body">
            <div class="panel-group" role="tablist" aria-multiselectable="true">
                @foreach($retrieveSubjectSections as $retrieveSingleSubjectSections)
                    <div class="panel panel-default active" id="lmsSection{{$retrieveSingleSubjectSections->id}}" style="margin-top: 1%">
                        <div class="panel-heading " role="tab" id="headingOne">
                            <h4 class="panel-title">
                                <a role="button" aria-expanded="true" aria-controls="collapseOne">
                                    {{$retrieveSingleSubjectSections->title}}
                                    <div style="float:right;">
                                        <i class="fa fa-chevron-down"  data-parent="#accordion" href="#collapse{{$retrieveSingleSubjectSections->id}}" data-toggle="collapse" style="color: #ff685c;font-size: 13px;"></i>
                                    </div>
                                </a>
                            </h4>
                        </div>
                        <div id="collapse{{$retrieveSingleSubjectSections->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                            <div class="panel-body">
                                <div class="panel-group" role="tablist" aria-multiselectable="true">
                                    <span>{!! $retrieveSingleSubjectSections->objective !!}</span>
                                    @foreach($retrieveLectures as $retrieveSingleLectures)
                                        @if($retrieveSingleLectures->lmsSection_id==$retrieveSingleSubjectSections->id)
                                            <div class="panel panel-default active" id="lecture{{$retrieveSingleLectures->id}}" style="margin-top: 1%">
                                                <div class="panel-heading" role="tab" id="innerHeadingOne">
                                                    <div class="panel-title">
                                                        <a role="button" aria-expanded="true" aria-controls="innerCollapseOne">
                                                            Lecture : {{$retrieveSingleLectures->title}}
                                                            <div style="float:right;">
                                                                <i class="fa fa-chevron-down"  data-parent="#accordion" href="#innerCollapse{{$retrieveSingleLectures->id}}" data-toggle="collapse" style="color: #ff685c;font-size: 13px;"></i>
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
                                                                        <td> <i class="fa fa-play"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'video',$retrieveSingleLecturesVideos->id,$class_id,$secId])}}">{{$retrieveSingleLecturesVideos->title}}</a></td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                            @foreach($retrieveLecturesAudios as $retrieveSingleLecturesAudios)
                                                                @if($retrieveSingleLecturesAudios->lmsLecture_id==$retrieveSingleLectures->id)
                                                                    <tr class="border-bottom" id="LectureAudio{{$retrieveSingleLecturesAudios->id}}">
                                                                        <td><i class="fa fa-headphones"></i>&nbsp;<a  href="{{route("view-lms-media",[$sid,'audio',$retrieveSingleLecturesAudios->id,$class_id,$secId])}}">{{$retrieveSingleLecturesAudios->title}}</a></td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                            @foreach($retrieveLecturesDocs as $retrieveSingleLecturesDoc)
                                                                @if($retrieveSingleLecturesDoc->lmsLecture_id==$retrieveSingleLectures->id)
                                                                    <tr class="border-bottom" id="LectureDocument{{$retrieveSingleLecturesDoc->id}}">
                                                                        <td><i class="fa fa-book"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'document',$retrieveSingleLecturesDoc->id,$class_id,$secId])}}">{{$retrieveSingleLecturesDoc->title}}</a></td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                            @foreach($retrieveLecturesPresentations as $retrieveSingleLecturesPresentation)
                                                                @if($retrieveSingleLecturesPresentation->lmsLecture_id==$retrieveSingleLectures->id)
                                                                        <tr class="border-bottom" id="LecturePresentation{{$retrieveSingleLecturesPresentation->id}}">
                                                                            <td><i class="fa fa-desktop"></i>&nbsp;<a href="{{route("view-lms-media",[$sid,'presentation',$retrieveSingleLecturesPresentation->id,$class_id,$secId])}}">{{$retrieveSingleLecturesPresentation->title}}</a></td>
                                                                        </tr>
                                                                @endif
                                                            @endforeach

                                                            @foreach($retrieveLecturesTexts as $retrieveSingleLecturesText)
                                                                @if($retrieveSingleLecturesText->lmsLecture_id==$retrieveSingleLectures->id)
                                                                    <tr class="border-bottom" id="LectureText{{$retrieveSingleLecturesText->id}}">
                                                                        <td><i class="fa fa-file-text"></i><a href="{{route("view-lms-media",[$sid,'text',$retrieveSingleLecturesText->id,$class_id,$secId])}}"> {{$retrieveSingleLecturesText->title}}</a></td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach

                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

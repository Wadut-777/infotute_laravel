@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')

    <div class="page-content-wrapper py-3">
        <div class="container">
            <!-- Element Heading-->
            <div class="element-heading">
                <h6>{{$retrieve_media->title}}</h6>
            </div>
        </div>
        <div class="container">
            @if($media_type=="video")
                <div class="ratio ratio-21x9 mb-4">
                    <iframe src="{{$retrieve_media->url}}"></iframe>
                </div>
                <div style="margin: 5px;">
                    <a class="btn btn-info" download href="{{$retrieve_media->url}}">download</a>
                    <h6>{{$retrieve_media->video_name}}</h6>
                </div>
            @elseif($media_type=="audio")
                <div class="ratio ratio-1x1">
                    <audio controls="controls" src="{{$retrieve_media->url}}" style="width: 100%"></audio>
                </div>
                <div style="margin: 5px;">
                    <a class="btn btn-info" download href="{{$retrieve_media->url}}">download</a>
                    <h6>{{$retrieve_media->audio_name}}</h6>
                </div>
            @elseif($media_type=="presentation")
                <div class="ratio ratio-1x1">
{{--                    <iframe src='https://view.officeapps.live.com/op/embed.aspx?src={{urlencode($retrieve_media->url)}}' width='100%' height='565px' frameborder='0'> </iframe>--}}
                    <iframe src="https://docs.google.com/viewerng/viewer?url={{urlencode($retrieve_media->url)}}&amp;embedded=true"></iframe>
                </div>
            <div style="margin: 5px;">
                <a class="btn btn-info" download href="{{url($retrieve_media->url)}}">download</a>
                <h6>{{$retrieve_media->presentation_name}}</h6>
            </div>
            {{--@elseif($media_type=="document")
                <div class="ratio ratio-1x1">
                    {{$retrieve_media->url}}
                    <iframe src="{{$retrieve_media->url}}" style="width: -webkit-fill-available!important;"></iframe>
                </div>
                <div style="margin: 5px;">
                    <a class="btn btn-info" download href="{{url($retrieve_media->url)}}">download</a>
                    <h6>{{$retrieve_media->document_name}}</h6>
                </div>--}}
            @elseif($media_type=="pdf")
                <div class="ratio ratio-1x1">
{{--                    <iframe src ="{{ $retrieve_media->url }}"></iframe>--}}
                    <iframe src="{{$retrieve_media->url}}"></iframe>
                </div>
<!--                <div style="margin: 5px;">
                    <a class="btn btn-info" download href="{{$retrieve_media->url}}">download</a>
                    <h6>{{$retrieve_media->document_name}}</h6>
                </div>-->
            @elseif($media_type=="text")
                <div class="card" style="border-radius: 2%; margin-top: 5%">
                    <div class="card-body d-flex align-items-center">
                        <div class="card-content">
                            {{$retrieve_media->body}}
                        </div>
                    </div>
                </div>
            @elseif($media_type=="image")
                <div class="card" style="border-radius: 2%; margin-top: 5%">
                    <div class="card-body d-flex align-items-center">
                        <div class="card-content">
                            <img src="{{$retrieve_media->url}}" alt="Girl in a jacket" width="500" height="600">
                        </div>
                    </div>
                </div>
            @elseif($media_type=="link")
                <div class="card" style="border-radius: 2%; margin-top: 5%">
                    <div class="card-body d-flex align-items-center">
                        <div class="card-content">
                            <iframe width="420" height="315"
                                    src="{{$retrieve_media->body}}  ">
                            </iframe>
                        </div>
                    </div>
                </div>
            @else
            @endif

        </div>
    </div>
@endsection

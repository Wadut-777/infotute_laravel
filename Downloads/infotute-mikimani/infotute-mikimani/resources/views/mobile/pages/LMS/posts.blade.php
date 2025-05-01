@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .icon-bar {
            position: fixed;
            top: 75%;
            /*-webkit-transform: translateY(-200%);*/
            /*-ms-transform: translateY(-200%);*/
            /*transform: translateY(100%);*/
            transform: translateX(700%);
        }


        .heart {
            font-size: 15px;
            color:red;
        }
    </style>
@endsection
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">

            @foreach($retrieveLMSPost as $retrieveSingleLMSPost)

                @php $user  =   \App\Services\MyHelper::singleUserDetail($retrieveSingleLMSPost->posted_by_id,$retrieveSingleLMSPost->posted_by); @endphp
                @php $posted_by =  $retrieveSingleLMSPost->posted_by; @endphp

                <div class="card shadow" style="margin-bottom: 5%">
                    <div class="card-body">
                        <div class="d-flex align-items-center" >
                            @if($posted_by==='admin'||$posted_by==="super_admin")
                                <div class="card-img-wrapp">
                                    <img src="{{URL::asset('assets/mobile/img/bg-img/user4.png')}}" alt="" style="width: 50px">
                                </div>
                                <div class="card-content" style="margin-left: 4%; margin-top: 4%">
                                    <h6>{{$posted_by}} </h6>
                                </div>
                            @else
                                <div class="card-img-wrapp">
                                    <img @if($user['photo']) src="{{$user['photo']}}" @else src="{{URL::asset('assets/mobile/img/bg-img/user1.png')}}" @endif alt="" style="width: 50px">
                                </div>
                                <div class="card-content" style="margin-left: 4%; margin-top: 4%">
                                    <h6>{{$user['first_name']}} {{$user['last_name']}} ({{$posted_by}}) </h6>
                                </div>
                            @endif
                        </div>

                        <p style="margin-top: 2%; text-align: justify">
                            {{$retrieveSingleLMSPost->post_message}}
                            @if($retrieveSingleLMSPost->file_title<>null)
                                <a target="_blank" href="{{ URL::asset("/storage/LMS/Posts/$retrieveSingleLMSPost->file_title")}}">{{$retrieveSingleLMSPost->file_title}}</a>
                            @endif
                        </p>

                        <div class="row">
                            <div class="col-6 col-sm-6 col-md-6">
                                <p style="font-size: 13px;margin-top: 5%; color: #283593">
                                    @php
                                        $carbondate = \Carbon\Carbon::parse($retrieveSingleLMSPost->created_at);
                                        $past = $carbondate->diffForHumans();
                                    @endphp
                                    <span>{{$past}}</span>
                                </p>
                            </div>
                            <div class="col-6 col-sm-6 col-md-6">
                                @php $comment_count =   App\Services\MyHelper::getCountPostComment($retrieveSingleLMSPost->id) @endphp
                                <i class="heart fa fa-heart-o"></i>  <span style="font-size: 13px">20</span>
{{--                                &nbsp;&nbsp;<a href="{{route('get-lms-discussion-comment',$retrieveSingleLMSPost->id)}}"> --}}
                                    <i class="fa fa-comment-o" aria-hidden="true"></i> <span style="font-size: 13px">{{$comment_count}}</span>
{{--                                </a>&nbsp;--}}
                                <a href="{{route('edit-post')}}"> <i class="icon fa fa-pencil" style="color: #8480ae"></i>&nbsp;</a>  &nbsp;
                                <i class="icon fa fa-trash-o"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @if(Auth::user()->user_type !== "parent")
            <!-- Circle Button -->
                <div class="icon-bar">
                    <a class="btn btn-circle btn-primary" href="{{route('get-lms-add-post',[$sid,$class_id])}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('mobile-custom-script')
    <script>
        $(".heart.fa").click(function() {
            $(this).toggleClass("fa-heart fa-heart-o");
        })
    </script>

@endsection


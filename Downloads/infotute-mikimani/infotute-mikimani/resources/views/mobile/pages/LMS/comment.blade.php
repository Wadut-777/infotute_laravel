@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>

        .heart {
            font-size: 12px;
            color:red;
        }

        .icon{
            font-size: 13px;
        }
    </style>
@endsection
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">
            <h6 class="mb-3">Share what you've been up to !
            </h6>
            <div class="ratings-submit-form pb-3">
                <form action="{{route('post-lms-add-comment')}}" method="post">
                    @csrf()
                    <textarea class="form-control mb-3 border-0" name="myComment" cols="30" rows="10" placeholder="Write a comment"></textarea>
                    <input type="hidden" name="postId" value="{{$post_id}}">
                    <div align="right">
                        <button class="btn btn-sm btn-primary" type="submit">Post Comment</button>
                    </div>
                </form>
            </div>
            <div class="rating-and-review-wrapper pb-3 mt-3">
                <h6 class="mb-3">All comments</h6>
                <div class="card" style="padding: 5%">
                    <div class="rating-review-content">
                        <ul class="ps-2">

                            @if($retrieveLMSPostComments->isEmpty())
                                <div class="row">
                                    <span style="text-align: center">no comments!!</span>
                                </div>
                            @else

                                @foreach($retrieveLMSPostComments as $retrieveSingleLMSPostComments)
                                    @if($retrieveSingleLMSPostComments->post_id==$retrieveSingleLMSPost->id)
                                        @php $user_comment  =   \App\Services\MyHelper::singleUserDetail($retrieveSingleLMSPost->posted_by_id,$retrieveSingleLMSPost->posted_by); @endphp
                                        @php $comment_posted_by =  $retrieveSingleLMSPost->posted_by; @endphp
                                        <div class="message-feed media" style="background-color: white" id="singleComment{{$retrieveSingleLMSPostComments->id}}">
                                            <div class="float-left pr-2">
                                                @if($comment_posted_by==='admin'||$comment_posted_by==="super_admin")
                                                    <img src="" alt="" class="avatar avatar-md brround mr-2">
                                                @else
                                                    @if($user_comment['photo'])
                                                        <img src="{{$user_comment['photo']}}" alt="" class="avatar avatar-md brround mr-2">
                                                    @endif
                                                @endif
                                            </div>
                                            <div class="media-body">
                                                <div class="mf-content" style="border: 1px solid #ff685c">
                                                    <div class="comment-head">
                                                        @if($comment_posted_by=='admin'||$comment_posted_by==="super_admin")
                                                            {{$comment_posted_by}}
                                                        @else
                                                            {{$user['first_name']}} {{$user['last_name']}} ({{$comment_posted_by}})
                                                        @endif
                                                    </div>
                                                    <span>{{$retrieveSingleLMSPostComments->comment}}</span>
                                                </div>
                                                <small class="mf-date">
                                                    <i class="fa fa-clock-o" style="color: #fbc02d"></i>
                                                    @php
                                                        $carbondate = \Carbon\Carbon::parse($retrieveSingleLMSPostComments->created_at);
                                                        $past = $carbondate->diffForHumans();
                                                    @endphp
                                                    {{$past}}
                                                    <i class="fa fa-trash deleteComment" data-comment="{{$retrieveSingleLMSPostComments->id}}" style="color: red;" data-post="{{$retrieveSingleLMSPost->id}}"></i>
                                                </small>
                                            </div>
                                        </div>

                                    @endif
                                @endforeach
                            @endif


                            {{--                            <li class="single-user-review d-flex">--}}
                            {{--                                <div class="user-thumbnail mt-0"><img src="{{URL::asset('assets/mobile/img/bg-img/user2.png')}}" alt=""></div>--}}
                            {{--                                <div class="rating-comment">--}}
                            {{--                                    <h6>Miss</h6>--}}
                            {{--                                    <p class="comment mb-1">You've saved our business! Thanks guys</p>--}}

                            {{--                                    <div style="margin-top: 10%">--}}
                            {{--                                        <div class="row">--}}
                            {{--                                            <div class="col-6 col-sm-6 col-md-6">--}}
                            {{--                                              <span class="name-date" style="margin-top: 5%">--}}
                            {{--                                              {{\Carbon\Carbon::now()->format('d M Y, H:m')}}--}}
                            {{--                                              </span>--}}
                            {{--                                            </div>--}}
                            {{--                                            <div class="col-6 col-sm-6 col-md-6">--}}
                            {{--                                                <i class="heart fa fa-heart-o"></i>--}}
                            {{--                                                <span style="font-size: 13px;"> 5</span>--}}
                            {{--                                            </div>--}}
                            {{--                                        </div>--}}
                            {{--                                    </div>--}}
                            {{--                                </div>--}}
                            {{--                            </li>--}}
                            {{--                            <hr/>--}}


                            {{--                            <li class="single-user-review d-flex">--}}
                            {{--                                <div class="user-thumbnail mt-0"><img src="{{URL::asset('assets/mobile/img/bg-img/user5.png')}}" alt=""></div>--}}
                            {{--                                <div class="rating-comment">--}}
                            {{--                                    <h6>Max</h6>--}}
                            {{--                                    <p class="comment mb-1">Absolutely wonderful! I wish I would have thought of it first.</p>--}}

                            {{--                                    <div style="margin-top: 10%">--}}
                            {{--                                        <div class="row">--}}
                            {{--                                            <div class="col-6 col-sm-6 col-md-6">--}}
                            {{--                                              <span class="name-date" style="margin-top: 5%">--}}
                            {{--                                              {{\Carbon\Carbon::now()->format('d M Y, H:m')}}--}}
                            {{--                                              </span>--}}
                            {{--                                            </div>--}}
                            {{--                                            <div class="col-6 col-sm-6 col-md-6">--}}
                            {{--                                                <i class="heart fa fa-heart-o"></i>--}}
                            {{--                                                <span style="font-size: 13px;"> 5</span>--}}
                            {{--                                            </div>--}}
                            {{--                                        </div>--}}
                            {{--                                    </div>--}}
                            {{--                                </div>--}}
                            {{--                            </li>--}}
                            {{--                            <hr/>--}}

                            {{--                            <li class="single-user-review d-flex">--}}
                            {{--                                <div class="user-thumbnail mt-0"><img src="{{URL::asset('assets/mobile/img/bg-img/user3.png')}}" alt=""></div>--}}
                            {{--                                <div class="rating-comment">--}}
                            {{--                                    <h6>Pari</h6>--}}
                            {{--                                    <p class="comment mb-1">Goodcbcvnbmb,n bngnghhkjk,  vbvmbmn vbnbnbmnm bvbmbj,,,vvbbbcbbvjyuyuiyuu</p>--}}

                            {{--                                    <div style="margin-top: 10%">--}}

                            {{--                                        <div class="row">--}}
                            {{--                                            <div class="col-6 col-sm-6 col-md-6">--}}
                            {{--                                              <span class="name-date" style="margin-top: 5%">--}}
                            {{--                                              {{\Carbon\Carbon::now()->format('d M Y, H:m')}}--}}
                            {{--                                              </span>--}}
                            {{--                                            </div>--}}
                            {{--                                            <div class="col-6 col-sm-6 col-md-6">--}}
                            {{--                                                <i class="heart fa fa-heart-o"></i>--}}
                            {{--                                                <span style="font-size: 13px;"> 5</span>&nbsp;&nbsp;--}}
                            {{--                                                <a href="{{route('edit-comment')}}"><i class="icon fa fa-pencil" style="color: #8480ae"></i></a>&nbsp;&nbsp;&nbsp;--}}
                            {{--                                                <i class="icon fa fa-trash-o"></i>--}}
                            {{--                                            </div>--}}
                            {{--                                        </div>--}}
                            {{--                                    </div>--}}
                            {{--                                </div>--}}
                            {{--                            </li>--}}
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Comment Form-->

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


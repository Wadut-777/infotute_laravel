@extends('mobile.mobile-layouts.master')


@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container-fluid">
          <div class="card user-data-card">
              <lottie-player src="https://assets5.lottiefiles.com/private_files/lf30_sd0pbq7b.json"  background="transparent"  speed="0.2"  style="width: 300px; height: 250px;margin-left: 6%;margin-top: 5%"   autoplay></lottie-player>
              <div class="card-body">
                  @if($attempt == 0)
                  <span class="badge bg-success"> Attempt Now</span>
                      @else
                      <span class="badge bg-success"> Attempted</span>
                  @endif
                  <h4 style="margin-top: 2%">Quiz Details</h4>
                  <div style="margin-top: 8%">
                      <p>Title : {{$lmsQuiz->quizTitle}}</p>
                      <p>Description : {{$lmsQuiz->quizDescription}}</p>
                      <p>Score Based : @if($lmsQuiz->score_based) Yes @else No @endif</p>
                      <p>Partial Score : @if($lmsQuiz->partial_score) Yes @else No @endif</p>
                      <p>Negative Score : @if($lmsQuiz->negative_score) Yes @else No @endif</p>
                      <p>Negative Based : {{$lmsQuiz->negative_point_numerator}}/{{$lmsQuiz->negative_point_denomenator}}</p>
                      <p>Marks Secured : {{$marks}}/{{$lmsQuiz->total_score}}</p>
                      <p>Available from : {{$lmsQuiz->available_date}} {{$lmsQuiz->available_time}}</p>
                      <p>Available till : {{$lmsQuiz->till_date}} {{$lmsQuiz->till_time}}</p>
{{--                      <p>Maximum File Size : 10kb</p>--}}
{{--                      <p>Supported File Format : pdf , jpg, png</p>--}}
{{--                      <p>Negative Marking  : No/Yes</p>--}}
                  </div>

                  @if($attempt == 0)
                  <a href="{{route('get-lms-quiz-start',$lmsQuiz->id)}}">
                        <button class="btn btn-primary w-100" type="">Start Quiz</button>
                    </a>
                      @else
                      <a href="{{route('get-lms-quiz-attempt-view',[$lmsQuiz->id,$studentId])}}">
                          <button class="btn btn-primary w-100" type="">View my answers</button>
                      </a>
                  @endif


              </div>
          </div>
      </div>
    </div>

    @endsection


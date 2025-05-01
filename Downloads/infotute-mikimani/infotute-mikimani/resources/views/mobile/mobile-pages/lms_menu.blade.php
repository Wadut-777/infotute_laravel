@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>

        .my_icons{
            width: 40px;
            height: 40px;
            margin-top: 9%;
        }

        .card-body{
            height: 150px;
        }

        .myText{
            margin-top: 5%;
        }
    </style>

@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container">
          <div class="affan-features-wrap py-2">
                  <div class="row g-3">
                    {{--Flip class--}}
                      <div class="col-6">
                          <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                              <a href="{{route('flip-class')}}">
                              <div class="card-body shadow">
                                  <lottie-player src="https://assets9.lottiefiles.com/packages/lf20_eTM2vQ.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop autoplay></lottie-player>
                                  <h6 class="mb-0 myText">Flip Class</h6>
                               </div>
                              </a>
                             </div>
                           </div>

                         {{--  discussions  --}}
                           <div class="col-6">
                              <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                                  <a href="{{route('lms-discuss')}}">
                                  <div class="card-body shadow">
                                      <lottie-player src="https://assets1.lottiefiles.com/packages/lf20_gegs7als.json"  background="transparent"  speed="0.5"  style="width: 120px; height: 90px;"  loop  autoplay></lottie-player>
                                      <h6 class="mb-0 myText">Discussions</h6>
                                      </div>
                                  </a>
                                  </div>
                            </div>


                      {{-- Homework --}}
                      <div class="col-6">
                          <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                              <a href="{{route('homework-list')}}">
                              <div class="card-body shadow">
                                  <lottie-player src="https://assets10.lottiefiles.com/private_files/lf30_yziydbap.json"  background="transparent"  speed="1"  style="width: 120px; height:90px;margin-left: 0%"  loop autoplay></lottie-player>
                                  <h6 class="mb-0 text myText">Homework</h6>
                              </div>
                              </a>
                          </div>
                      </div>

                      {{-- Assignment--}}
                      <div class="col-6">
                          <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                              <a href="{{route('assignment-list')}}">
                              <div class="card-body shadow">
                                  <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_GtqlRg.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop  autoplay></lottie-player>
                                  <h6 class="mb-0 myText">Assignments</h6>
                              </div>
                              </a>
                          </div>
                      </div>


                      {{-- Students --}}
                              <div class="col-6">
                                  <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                                      <a href="">
                                      <div class="card-body shadow">
                                          <lottie-player src="https://assets4.lottiefiles.com/private_files/lf30_uddq5vcp.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop  autoplay></lottie-player>
                                          <h6 class="mb-0 myText">Students</h6>
                                      </div>
                                      </a>
                                  </div>
                              </div>


                      {{-- Quizz --}}
                              <div class="col-6">
                                  <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                                      <a href="{{route('get-quiz')}}">
                                      <div class="card-body shadow">
                                          <lottie-player src="https://assets6.lottiefiles.com/packages/lf20_ssIwdK.json"  background="transparent"  speed="1"  style="width: 100px; height: 90px; margin-left:9%"  loop  autoplay></lottie-player>
                                          <h6 class="mb-0 myText">Quiz</h6>
                                      </div>
                                      </a>
                                  </div>
                              </div>

                      {{-- Workshop --}}
                              <div class="col-6">
                                  <div class="card text-center shadow-sm wow fadeInUp" data-wow-duration="1s">
                                      <a href="{{route('workshop-list')}}">
                                      <div class="card-body shadow">
                                          <lottie-player src="https://assets3.lottiefiles.com/private_files/lf30_g0us1yjd.json"  background="transparent"  speed="1"  style="width: 120px; height: 90px;"  loop autoplay></lottie-player>
                                          <h6 class="mb-0 myText">Workshop</h6>
                                      </div>
                                      </a>
                                  </div>
                              </div>
                          </div>
                  </div>
              </div>
    </div>

@endsection



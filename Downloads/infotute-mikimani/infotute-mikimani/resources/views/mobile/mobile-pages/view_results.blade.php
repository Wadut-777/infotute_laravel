@extends('mobile.mobile-layouts.master')
@section('mobile-custom-css')
    <style>
        .top-left{
            position: absolute;
            top: 14px;
            left: 21px;
        }

        .top-right{
            position: absolute;
            top: 14px;
            right: 16px;
        }

        .ans{
            height:250px;
            overflow-y: scroll;
            padding-top: 5%;
        }
    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container-fluid">
          <h4>Result</h4>
          <ul class="list-group">
              <li class="list-group-item d-flex align-items-center justify-content-between">Scores<span class="badge bg-success rounded-pill">30/50</span></li>
          </ul>
          <ul class="list-group" style="margin-top: 5%">
              <li class="list-group-item d-flex align-items-center justify-content-between">Total Questions<span>5</span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Attempted Questions<span>5</span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Not Attempted Questions<span>0</span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Correct Answers <span>3</span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Partially Correct Answers <span>2</span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Wrong Answers <span>2</span></li>
          </ul>
          <ul class="list-group" style="margin-top: 5%">
              <li class="list-group-item d-flex align-items-center justify-content-between">Total Time<span class="badge bg-primary rounded-pill">10 mins</span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Time Taken<span class="badge bg-warning rounded-pill">8 mins</span></li>
          </ul>


      </div>
        <div class="container-fluid" style="margin-top: 5%">
            <h5>Answers</h5>
            <div class="owl-carousel-two-wrapper">
                <div class="owl-carousel-two owl-carousel">
                    <!-- Single Hero Slide-->
                    <div class="card ans">
                        <div class="single-hero-slide">
                            <div>
                                <span class="badge bg-success rounded-pill top-left">Attempted</span>
                                <span class="badge bg-secondary rounded-pill top-right">Marks: 5/5</span>
                                <h6>1. Which is the third planet of solar system?</h6>
                                <li class="d-flex align-items-center justify-content-between">1. Mecury</li>
                                <li class="d-flex align-items-center justify-content-between">2. Venus<i class="fa fa-check" aria-hidden="true" style="color: red"></i></li>
                                <li class="d-flex align-items-center justify-content-between">3. Earth<i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></li>
                                <li class="d-flex align-items-center justify-content-between">4. Mars </li>
                            </div>
                        </div>
                    </div>
                    <!-- Single Hero Slide 2-->
                    <div class="card ans">
                        <div class="single-hero-slide">
                            <div>
                                <span class="badge bg-danger rounded-pill top-left">Not Attempted</span>
                                <span class="badge bg-secondary rounded-pill top-right">Marks: 0/5</span>
                                <h6>2. National animal of India?</h6>
                                <li class="d-flex align-items-center justify-content-between">1. Parrot</li>
                                <li class="d-flex align-items-center justify-content-between">2. Cheetah<i class="fa fa-check" aria-hidden="true" style="color: red"></i></li>
                                <li class="d-flex align-items-center justify-content-between">3. Peacock</li>
                                <li class="d-flex align-items-center justify-content-between">4. Tiger <i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i> </li>
                            </div>
                        </div>
                    </div>
                    <!-- Single Hero Slide 3-->
                    <div class="card ans">
                        <div class="single-hero-slide">
                            <div>
                                <span class="badge bg-success rounded-pill top-left">Attempted</span>
                                <span class="badge bg-secondary rounded-pill top-right">Marks: 3/5</span>
                                <h6>3. Answer in pdf</h6>
                                <li class="d-flex align-items-center justify-content-between">1. answer.pdf<i class="fa fa-download" aria-hidden="true" style="color: deepskyblue"></i></li>
                                <li class="d-flex align-items-center justify-content-between">2. text.pdf<i class="fa fa-download" aria-hidden="true" style="color: deepskyblue"></i></li>
                            </div>
                        </div>
                    </div>

                    <div class="card ans">
                        <div class="single-hero-slide">
                            <div>
                                <span class="badge bg-success rounded-pill top-left">Attempted</span>
                                <span class="badge bg-secondary rounded-pill top-right">Marks: 2/5</span>
                                <h6>4. Which is the third planet of solar system?</h6>
                                <p>Lorem ipsum, or lipsum as it is sometimes known, is dummy text used in laying out print, graphic or web designs. The passage is attributed to an unknown typesetter in the 15th century who is thought to have scrambled parts of Cicero's De Finibus Bonorum et Malorum for use in a type specimen book.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card ans">
                        <div class="single-hero-slide">
                            <div>
                                <span class="badge bg-danger rounded-pill top-left">Not Attempted</span>
                                <span class="badge bg-secondary rounded-pill top-right">Marks: 0/5</span>
                                <h6>5. To cross a busy road what shall we use?</h6>
                                <li class="d-flex align-items-center justify-content-between">1. Railway Crossing</li>
                                <li class="d-flex align-items-center justify-content-between">2. Zebra Crossing<i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></li>
                                <li class="d-flex align-items-center justify-content-between">3. Road Crossing</li>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Do not remove this ID, this ID counts how many slides there are.-->
{{--                <div id="totalowlDotsCount"></div>--}}
            </div>
        </div>
    </div>

    @endsection



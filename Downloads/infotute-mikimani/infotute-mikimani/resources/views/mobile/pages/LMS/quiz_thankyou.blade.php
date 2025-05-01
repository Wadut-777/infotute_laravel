@extends('mobile.mobile-layouts.master')

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <div class="card user-data-card">
                <lottie-player src="https://assets3.lottiefiles.com/private_files/lf30_pY2XZv.json"  background="transparent"  speed="0.9"  style="width: 200px; height: 200px; margin-left: 21%;margin-top: 15%"   autoplay></lottie-player>              <div class="card-body" style="margin-top: 10%">
                    <h6 style="margin-top: 0px">Thank You! You have submitted your quiz successfully </h6>
                    <div style="margin-top: 20%">
                        <a href="{{route('get-lms-quiz-attempt-view',[$lmsQuizId,$studentId])}}">
                            <button class="btn btn-primary w-100" type="">View Results</button>
                        </a>
                    </div>


                </div>
            </div>
        </div>
    </div>

@endsection


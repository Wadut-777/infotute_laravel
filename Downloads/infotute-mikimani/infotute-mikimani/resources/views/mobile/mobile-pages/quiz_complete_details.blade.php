@extends('mobile.mobile-layouts.master')


@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <div class="card user-data-card">
                {{--              <lottie-player src="https://assets3.lottiefiles.com/packages/lf20_6LimOm.json"  background="transparent"  speed="1"  style="width: 150px; height: 140px;margin-left: 27%; margin-top: 5%"  autoplay></lottie-player>--}}
                <lottie-player src="https://assets6.lottiefiles.com/temporary_files/g4Z17R.json"  background="transparent"  speed="0.3"  style="width: 300px; height: 250px;margin-left: 7%; margin-top: 5%;"   autoplay></lottie-player>
                <div class="card-body">

                    <span class="badge" style="background-color: #4FC3F7; color: #ffffff">Completed</span>

                    <h4 style="margin-top: 2%">Quiz Details</h4>

                    <div style="margin-top: 8%">
                        <p>Number of questions : 5</p>
                        <p>Total Marks : 50</p>
                        <p>Time Limit : 2 mins</p>
                        <p>Negative Marking  : No/Yes</p>
                    </div>


                    <a href="{{route('view-results')}}">
                        <button class="btn btn-primary w-100" type="">View Results</button>
                    </a>


                </div>
            </div>
        </div>
    </div>

@endsection


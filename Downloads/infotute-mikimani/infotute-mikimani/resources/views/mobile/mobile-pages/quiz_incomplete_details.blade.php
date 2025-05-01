@extends('mobile.mobile-layouts.master')


@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container-fluid">
          <div class="card user-data-card">

              <lottie-player src="https://assets7.lottiefiles.com/private_files/lf30_xpuhwbyj.json"  background="transparent"  speed="0.5"  style="width: 180px; height: 200px;margin-left: 23%; margin-top: 5%"  autoplay></lottie-player>
              <div class="card-body" style="margin-top: 10%">

                  <span class="badge" style="background-color: #ffcdd2; color: #0a0c0d">Incomplete</span>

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


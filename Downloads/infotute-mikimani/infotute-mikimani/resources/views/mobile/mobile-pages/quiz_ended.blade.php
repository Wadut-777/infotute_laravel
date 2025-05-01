@extends('mobile.mobile-layouts.master')


@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container-fluid">
          <div class="card user-data-card">
              <lottie-player src="https://assets4.lottiefiles.com/packages/lf20_3QexPM.json"  background="transparent"  speed="1"  style="width: 300px; height: 250px;margin-left: 5%"  loop  autoplay></lottie-player>
              <div class="card-body">
                  <span class="badge" style="background-color: #BDBDBD; color: #0a0c0d">Closed</span>
                  <h4 style="margin-top: 2%">Quiz Ended</h4>
                  <div style="margin-top: 8%">
                      <p>Number of questions : 5</p>
                      <p>Total Marks : 50</p>
                      <p>Time Limit : 2 mins</p>
                      <p>Negative Marking  : No/Yes</p>
                  </div>
              </div>
          </div>
      </div>
    </div>

    @endsection


@extends('mobile.mobile-layouts.otp_confirm_master')
@section('confirm-otp-main-body')
    <!-- Back Button-->
    <div class="login-back-button"><a href="{{route('send-otp')}}"><svg width="32" height="32" viewBox="0 0 16 16" class="bi bi-arrow-left-short" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd" d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z"/>
</svg></a></div>
    <!-- Login Wrapper Area-->
    <div class="login-wrapper d-flex align-items-center justify-content-center">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
            <div class="text-center px-4"><img class="mx-auto mb-4 d-block" src="{{URL::asset('assets/mobile/img/bg-img/38.png')}}" alt="">
              <h3>Verify Phone Number</h3>
              <p class="mb-4">Enter the OTP code sent to<strong class="ms-1">+880 123 4567</strong></p>
            </div>
            <!-- OTP Verify Form-->
            <div class="otp-verify-form mt-5 px-4">
              <form action="{{route('mob-home')}}">
                <div class="input-group mb-3">
                  <input class="form-control" type="text" value="1" placeholder="-">
                  <input class="form-control" type="text" value="" placeholder="-">
                  <input class="form-control" type="text" value="" placeholder="-">
                  <input class="form-control" type="text" value="" placeholder="-">
                </div>
                <button class="btn btn-primary w-100">Verify &amp; Proceed</button>
              </form>
            </div>
            <!-- Term & Privacy Info-->
            <div class="login-meta-data px-4 text-center">
              <p class="mt-3 mb-0">Don't received the OTP?<span class="otp-sec ms-1" id="resendOTP"></span></p>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection

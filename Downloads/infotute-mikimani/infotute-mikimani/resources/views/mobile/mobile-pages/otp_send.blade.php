@extends('mobile.mobile-layouts.otp_send_master')
@section('send-otp-main-body')
    <div class="login-back-button"><a href="page-register.html"><svg width="32" height="32" viewBox="0 0 16 16" class="bi bi-arrow-left-short" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd" d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z"/>
</svg></a></div>
    <!-- Login Wrapper Area-->
    <div class="login-wrapper d-flex align-items-center justify-content-center">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
            <div class="text-center px-4"><img class="mx-auto mb-4 d-block" src="{{URL::asset('assets/mobile/img/bg-img/36.png')}}" alt="">
              <h3>Phone Verification</h3>
              <p class="mb-4">We will send you an OTP on this phone number.</p>
            </div>
            <!-- OTP Send Form-->
            <div class="otp-form mt-5 px-4">
              <form method="post" action="">
                <div class="input-group mb-3">
                  <select class="input-group-text form-select" name="dialingcode" aria-label="Default select example">
                    <option value="+880" selected>+91</option>
                    <option value="+920">+920</option>
                    <option value="+061">+061</option>
                  </select>
                  <input class="form-control" type="text" placeholder="Enter phone number">
                </div>
                <button class="btn btn-primary w-100" type="submit">Send Now</button>
              </form>
            </div>
            <!-- Term & Privacy Info-->
            <div class="login-meta-data px-4 text-center">
              <p class="mt-3 mb-0">By providing my phone number, I hereby agree the<a class="mx-1 stretched-link" href="page-privacy-policy.html">Term of Services</a>and<a class="mx-1 stretched-link" href="page-privacy-policy.html">Privacy Policy.</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection

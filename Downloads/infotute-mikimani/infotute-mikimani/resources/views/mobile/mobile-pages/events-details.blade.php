@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container">
        <div class="card">
              <div class="card position-relative shadow-sm">
                  <img class="card-img-top" src="{{URL::asset('assets/mobile/img/bg-img/pt.jpg')}}" alt="">
                  <div class="card-body">
                      <h2>Hello!</h2>
                      <p>Dear Parents, technology based mobile template. It's come with creative design </p>
                  </div>
              </div>
        </div>

          <div class="card" style="margin-top: 2%">
              <div class="card position-relative shadow-sm">
                  <div class="card-body">
                      <h2>Hello!</h2>
                      <p>Dear Students, based mobile template. It's come with creative design</p>
                  </div>
              </div>

          </div>
      </div>
    </div>
    @endsection

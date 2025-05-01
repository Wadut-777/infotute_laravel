@extends('mobile.mobile-layouts.get_started_master')
@section('mobile-main2-body')
    <!-- Hero Block Wrapper-->
    <div class="hero-block-wrapper bg-primary">
      <!-- Styles-->
      <div class="hero-block-styles">
        <div class="hb-styles1" style="background-image: url('{{URL::asset('assets/mobile/img/core-img/dot.png')}}')"></div>
        <div class="hb-styles2"></div>
        <div class="hb-styles3"></div>
      </div>
      <!-- Skip Page-->
      <div class="skip-page"><a href="page-home.html">Skip</a></div>
      <!-- Hero Block Content-->
      <div class="hero-block-content"><img class="mb-4" src="{{URL::asset('assets/mobile/img/bg-img/19.png')}}" alt="">
        <h2 class="display-4 text-white mb-3">Infotute</h2>
        <p class="text-white">Let's have a tour !</p>
          <a class="btn btn-warning btn-lg w-100" href="{{route('get-login')}}">Get Started</a>
      </div>
    </div>
    @endsection


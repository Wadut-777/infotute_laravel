@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')

    <div class="page-content-wrapper py-3">
      <div class="container">
        <!-- Element Heading-->
        <div class="element-heading">
          <h6>Lesson 1</h6>
        </div>
      </div>
      <div class="container">

          <audio controls="controls" src="{{URL::asset('assets/mobile/audio/birds.mp3')}}" style="width: 100%"></audio>

      </div>
    </div>
@endsection

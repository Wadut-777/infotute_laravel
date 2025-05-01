@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container">
        <div class="card">
          <div class="card-body">
            <h6>{{$sms->sms_from}}</h6>
            <p style="text-align: justify">
                {{$sms->message}}
            </p>
              <p class="mb-0">
                  {{\Carbon\Carbon::parse($sms->created_at)->format('d-M-Y H:s')}}
              </p>
          </div>
        </div>
      </div>
    </div>
    @endsection

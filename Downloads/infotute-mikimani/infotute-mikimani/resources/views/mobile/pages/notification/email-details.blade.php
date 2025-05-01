@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container">
        <div class="card">
          <div class="card-body">
            <h6>{{$email->subject}}</h6>
            <p style="text-align: justify">
                {{$email->message}}
            </p>
              <a href="{{asset('/storage/Email-Attachments/'.$email->attachment)}}">Download attachment</a>
              <p class="mb-0">
                  {{\Carbon\Carbon::parse($email->created_at)->format('d-M-Y H:s')}}
              </p>
          </div>
        </div>
      </div>
    </div>
    @endsection

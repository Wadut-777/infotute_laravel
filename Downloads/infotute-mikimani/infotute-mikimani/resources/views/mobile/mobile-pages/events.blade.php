@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
{{--      <div class="container">--}}
{{--        <div class="element-heading">--}}
{{--          <h6>Timeline</h6>--}}
{{--        </div>--}}
{{--      </div>--}}
      <div class="container">
          <div class="card timeline-card">
              <a href="{{route('my-events-details')}}">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div class="timeline-text mb-2"><span class="badge mb-2 rounded-pill">12 Nov 2021</span>
                    <h6>Fishing Tournament</h6>
                  </div>
                </div>
                <p class="mb-2">The school gets permission to close off the dock from 9 a.m. until noon for students and their parents.</p>
              </div>
              </a>
        </div>
          <div class="card timeline-card bg-warning">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div class="timeline-text mb-2"><span class="badge mb-2 rounded-pill">21 Sep 2021</span>
                <h6>Winning Award</h6>
              </div>
            </div>
            <p class="mb-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
          </div>
        </div>
          <div class="card timeline-card bg-success">
              <div class="card-body">
                  <div class="d-flex justify-content-between">
                      <div class="timeline-text mb-2"><span class="badge mb-2 rounded-pill">21 Sep 2021</span>
                          <h6>Winning Award</h6>
                      </div>
                  </div>
                  <p class="mb-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
              </div>
          </div>
          <div class="card timeline-card">
              <div class="card-body">
                  <div class="d-flex justify-content-between">
                      <div class="timeline-text mb-2"><span class="badge mb-2 rounded-pill">21 Sep 2021</span>
                          <h6>Winning Award</h6>
                      </div>
                  </div>
                  <p class="mb-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
              </div>
          </div>
      </div>
    </div>
@endsection

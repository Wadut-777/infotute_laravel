@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
      <div class="container">
        <div class="card">
          <div class="card-body">
            <h6>From The Principal’s Desk – Message to the Parents</h6>
            <p style="text-align: justify">Dear Parents,
                While this may be my 10th year as Principal, it is my first experience as a Principal during a pandemic
                quarantine situation and I approach each day thinking first and foremost about the physical, social, and
                emotional wellbeing of our students and staff.
            </p>
              <p class="mb-0">
                  @php
                    echo date("F j, Y, g:i a");
                  @endphp
              </p>
          </div>
        </div>
      </div>
    </div>
    @endsection

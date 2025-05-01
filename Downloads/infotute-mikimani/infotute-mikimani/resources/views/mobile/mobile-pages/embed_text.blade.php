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
          <div class="card">
              <div class="card-body">
                  <h6>Earth</h6>
                  <p style="text-align: justify">Earth is the third planet from the Sun and the only astronomical object known to harbor life. About 29% of Earth's surface is land consisting of continents and islands. The remaining 71% is covered with water, mostly by oceans but also by lakes, rivers and other fresh water, which together constitute the hydrosphere.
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

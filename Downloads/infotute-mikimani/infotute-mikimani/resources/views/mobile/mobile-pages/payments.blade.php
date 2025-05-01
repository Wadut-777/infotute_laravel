@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')
    <div class="go-back-btn" id="goBack">
        <svg class="bi bi-x" width="24" height="24" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M11.854 4.146a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708-.708l7-7a.5.5 0 0 1 .708 0z"></path>
            <path fill-rule="evenodd" d="M4.146 4.146a.5.5 0 0 0 0 .708l7 7a.5.5 0 0 0 .708-.708l-7-7a.5.5 0 0 0-.708 0z"></path>
        </svg>
    </div>
    <div class="page-content-wrapper py-3">
      <div class="container">
          <a href="{{route('mob-invoice')}}"><div class="card service-card bg-default mb-3">
                  <div class="card-body">
                      <div class="d-flex align-items-center">
                          <div class="service-text">
                              <h6 style="color: #073984">Invoice No. #96781235 </h6>
                              <span>School Fees for Dec</span>
                              <p class="mb-0" style="color: #073984"><i class="fa fa-inr" aria-hidden="true"></i> 3000</p>
                          </div>
                          <div class="card-body" style="margin-left: 11%">
                              <span class="m-1 badge rounded-pill bg-success">Paid</span>
                          </div>
                      </div>
                  </div>
              </div> </a>
          <a href="{{route('mob-invoice')}}"> <div class="card service-card bg-default mb-3">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="service-text">
                <h6 style="color: #073984">Invoice No. #96781235 </h6>
                  <span>School Fees for Dec</span>
                <p class="mb-0" style="color: #073984"><i class="fa fa-inr" aria-hidden="true"></i> 3000</p>
              </div>
                <div class="card-body" style="margin-left: 11%">
                        <span class="m-1 badge rounded-pill bg-success">Paid</span>
                    </div>
            </div>
          </div>
        </div></a>
          <div class="card service-card bg-default mb-3">
              <div class="card-body">
                  <div class="d-flex align-items-center">
                      <div class="service-text">
                          <h6 style="color: #073984">Invoice No. #96781235 </h6>
                          <span>School Fees for Dec</span>
                          <p class="mb-0" style="color: #073984"><i class="fa fa-inr" aria-hidden="true"></i> 5000</p>
                      </div>
                      <div class="card-body" style="margin-left: 11%">
                          <span class="m-1 badge rounded-pill bg-danger">Unpaid</span>
                      </div>
                  </div>
              </div>
          </div>
          <div class="card service-card bg-default mb-3">
              <div class="card-body">
                  <div class="d-flex align-items-center">
                      <div class="service-text">
                          <h6 style="color: #073984">Invoice No. #96781235 </h6>
                          <span>School Fees for Dec</span>
                          <p class="mb-0" style="color: #073984"><i class="fa fa-inr" aria-hidden="true"></i> 3000</p>
                      </div>
                      <div class="card-body" style="margin-left: 11%">
                          <span class="m-1 badge rounded-pill bg-success">Paid</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </div>
    <!-- Footer Nav-->
  @endsection


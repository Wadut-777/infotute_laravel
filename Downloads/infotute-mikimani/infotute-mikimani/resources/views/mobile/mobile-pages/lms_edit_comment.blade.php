@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
<style>


</style>
    @endsection
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
      <div class="container">

          <div class="alert custom-alert-3 alert-primary alert-dismissible fade show" role="alert">
              <svg width="24" height="24" viewBox="0 0 16 16" class="bi bi-check-circle" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                  <path fill-rule="evenodd" d="M10.97 4.97a.75.75 0 0 1 1.071 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.236.236 0 0 1 .02-.022z"/>
              </svg>
              <div class="alert-text" style="margin-top: 2%">
                  <h6>Comment Updated Successfully!</h6>
              </div>
              <button class="btn btn-close position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close" style="margin-top: 3%"></button>
          </div>
          <h3>Edit Comment!</h3>
          <div class="card user-data-card">
              <div class="card-body">
                  <form action="#">
                      <div class="form-group mb-3">
                          <textarea class="form-control" id="bio" name="bio" cols="30" rows="10" placeholder="Goodcbcvnbmb,n bngnghhkjk,  vbvmbmn vbnbnbmnm bvbmbj,,,vvbbbcbbvjyuyuiyuu"></textarea>
                      </div>
                      <button class="btn btn-sm btn-primary" type="submit">Save</button>
                  </form>
              </div>
          </div>
      </div>
    </div>
@endsection




@extends('mobile.mobile-layouts.master')
@section('mobile-custom-css')
    <style>
        .ans{
            height:550px;
            overflow-y: scroll;
        }
    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid ans">
            <h5>Workshoppppppp Submitted By</h5>
          <ul class="list-group">
              <li class="list-group-item d-flex align-items-center justify-content-between"> <a href="{{route('completed-workshop')}}">Parineeta</a><span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Das Daaaaaa<span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Abinash<span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Rhea <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Dusam<span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Jerry <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Tom <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Mickey <span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Motu <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Patlu <span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Tom <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Mickey <span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Motu <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>
              <li class="list-group-item d-flex align-items-center justify-content-between">Patlu <span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>
          </ul>
      </div>
    </div>

    @endsection



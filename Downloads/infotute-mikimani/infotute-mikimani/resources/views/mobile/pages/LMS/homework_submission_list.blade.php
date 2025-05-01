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
            <h5>Submitted By</h5>
          <ul class="list-group">
              @foreach($allAttemptedAssignment as $index=>$singleAttemptedAssignment)
                  <li class="list-group-item d-flex align-items-center justify-content-between">
                      <a href="{{route('get-lms-homework-evaluate',[$hwId,$singleAttemptedAssignment->student_id])}}">
                          {{$singleAttemptedAssignment->student_detail['first_name']}} {{$singleAttemptedAssignment->student_detail['last_name']}}
                      </a>
{{--                      <span>--}}
{{--                          <a href="{{route('attempt-assignment-view-admin',[$hwId,$singleAttemptedAssignment->student_id])}}">--}}
{{--                              <i class="fa fa-calendar-check-o" style="color: #4caf50"></i>--}}
{{--                          </a>--}}
{{--                      </span>--}}
                  </li>

{{--                  <tr>--}}
{{--                      <td>{{++$index}}</td>--}}
{{--                      <td>{{$singleAttemptedAssignment->student_detail['id_no']}}</td>--}}
{{--                      <td>{{$singleAttemptedAssignment->student_detail['first_name']}} {{$singleAttemptedAssignment->student_detail['last_name']}}</td>--}}
{{--                      <td>--}}
{{--                          <a href="{{route('attempt-assignment-view-admin',[$assignmentId,$singleAttemptedAssignment->student_id])}}" class="tooltip--triangle" data-tooltip="View result">--}}
{{--                              <i class="fa fa-calendar-check-o" style="color: #4caf50"></i>--}}
{{--                          </a>--}}
{{--                      </td>--}}
{{--                  </tr>--}}
              @endforeach
{{--              <li class="list-group-item d-flex align-items-center justify-content-between"> <a href="{{route('completed-homework')}}">Parineeta</a><span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Das Daaaaaa<span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Abinash<span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Rhea <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Dusam<span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Jerry <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Tom <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Mickey <span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Motu <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Patlu <span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Tom <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Mickey <span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Motu <span><i class="fa fa-check" aria-hidden="true" style="color: #64DD17"></i></span></li>--}}
{{--              <li class="list-group-item d-flex align-items-center justify-content-between">Patlu <span><i class="fa fa-times" aria-hidden="true" style="color: #D50000"></i></span></li>--}}
          </ul>
      </div>
    </div>

    @endsection



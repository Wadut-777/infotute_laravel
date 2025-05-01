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
                @foreach($allAttemptedWorkshop as $index=>$singleAttemptedWorkshop)
                    <li class="list-group-item d-flex align-items-center justify-content-between">
                        <a href="{{route('get-lms-workshop-evaluate',[$wId,$singleAttemptedWorkshop->student_id])}}">
                            {{$singleAttemptedWorkshop->student_detail['first_name']}} {{$singleAttemptedWorkshop->student_detail['last_name']}}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection



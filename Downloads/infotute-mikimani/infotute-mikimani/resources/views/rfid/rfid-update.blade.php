@extends('layouts.UI.master')
@section('title')
    Academic Structure
@endsection

@section('main-content')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
{{--            @include('layouts.messages')--}}
            {{--            <h4>Search</h4>--}}
            <div class="search-form-wrapper">
                <form class="mb-3 pb-4" action="{{route('rfid-user-details')}}" method="get">
                    @csrf
                    <div class="input-group">
                        <input class="form-control form-control-clicked" name="search" value="{{$unique_id}}" type="search" required placeholder="Search by unique ID">
                        <button class="btn btn-dark" type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>

            @if($app !== null)
{{--            @if($applications !== null)--}}
                @if(!(session('error'))&&(!$errors->any()))

                    <div class="card user-info-card mb-3">
                        <div class="card-body d-flex align-items-center">
{{--                            @foreach($applications as $app)--}}
                                <div class="user-profilee me-3">
<!--                                    <img src="{{$app['photo']}}" alt="" style="height: 74px;width: 75px;">-->
                                </div>
                                <div class="user-info">
                                    <div class="d-flex align-items-center">
                                        <h5 class="mb-1">{{$app['first_name']}}&nbsp;{{$app['last_name']}} ({{$app['id_no']}})</h5>
                                    </div>
                                    {{--                                <p class="mb-0">Student</p>--}}
                                </div>
{{--                            @endforeach--}}
                        </div>
                    </div>

                    <div class="card user-data-card" style="margin-top: 2%">
                        <div class="card-body">
                            <h5  class="heading">{{$user_type}} Details</h5>
                            {{--@foreach($applications as $app)--}}
                            @if($user_type=="student")
                                <div class="row">
                                    <div class="col-4 col-md-4">
                                        <b>Class-Section</b>
                                    </div>
                                    <div class="col-8 col-md-8">
                                        {{$app['class_section']}}
                                    </div>
                                </div>
                            @endif
                                <div class="row">
                                    <div class="col-4 col-md-4">
                                        <b>Phone</b>
                                    </div>
                                    <div class="col-8 col-md-8">
                                        {{$app['phone']}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-4 col-md-4">
                                        <b>Email</b>
                                    </div>
                                    <div class="col-8 col-md-8">
                                        {{$app['email']}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-4 col-md-4">
                                        <b>Unique ID</b>
                                    </div>
                                    <div class="col-8 col-md-8">
                                        {{$app['id_no']}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-4 col-md-4">
                                        <b>Status</b>
                                    </div>
                                    <div class="col-8 col-md-8" role="alert">
                                        <span class="@if($status=="deactive") alert-danger @else alert-success @endif">
                                            {{$status}}
                                        </span>
                                    </div>
                                </div>
                            {{--@endforeach--}}
                        </div>
                    </div>
                    <div class="row" style="margin-top: 5px">
                        <div class="col-12 col-md-12">
                            <form method="post" action="{{route('update-rfid-user')}}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="unique_id" value="{{$unique_id}}">
                                <div class="form-control">
                                    <label for="">RFID
                                        <input type="text" name="rfid" id="rfid" class="form-control" value="{{$app['rfid']}}" size="50" autofocus maxlength="24">
                                    </label>
                                </div>
                                <div style="margin-top: 5px">
                                    <button class="btn btn-primary" type="submit">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
<script>
    $(function() {

        // $("#rfid").focus();

    });
</script>



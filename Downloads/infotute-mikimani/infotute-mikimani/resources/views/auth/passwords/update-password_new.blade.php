@extends('layouts_new.master')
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
                <form class="mb-3 pb-4" action="{{route('password-user-details')}}" method="get">
                    <div class="input-group">
                        <input class="form-control form-control-clicked" id="password_search" name="search" value="{{$unique_id}}" type="search" required placeholder="Search by unique ID">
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
                                        @if($user_type == "parent")
                                            <h5 class="mb-1">{{$app['father_name']}}&nbsp; ({{$unique_id}})</h5>
                                        @else
                                        <h5 class="mb-1">{{$app['first_name']}}&nbsp;{{$app['last_name']}} ({{$app['id_no']}})</h5>
                                        @endif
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
                            @if($user_type == "parent")
                                <div class="row">
                                    <div class="col-4 col-md-4">
                                        <b>Phone</b>
                                    </div>
                                    <div class="col-8 col-md-8">
                                        {{$app['mobile']}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-4 col-md-4">
                                        <b>Email</b>
                                    </div>
                                    <div class="col-8 col-md-8">
                                        @if($app['email'] == null)
                                            N/A
                                        @else
                                        {{$app['email']}}
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-4 col-md-4">
                                        <b>Unique ID</b>
                                    </div>
                                    <div class="col-8 col-md-8">
                                        {{$unique_id}}
                                    </div>
                                </div>
                            @else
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
                            @endif
                            {{--@endforeach--}}
                        </div>
                    </div>
                    <div class="row" style="margin-top: 5px">
                        <div class="col-6 col-md-6">
                            <form method="post" action="{{ route('update-user-password-post') }}" class="login100-form">
                                @csrf
                                <span class="login100-form-title">New Password</span>
                                <div class="wrap-input100 validate-input" data-validate="New Password is required">
                                    <input class="form-control" id="new_password" type="password" name="new_password" required autocomplete="new-password" placeholder="New Password">
                                    <span class="focus-input100"></span>
                                    <span class="symbol-input100">
                                </span>
                                </div>
                                <span class="login100-form-title">Confirm New Password</span>
                                <div class="wrap-input100 validate-input" data-validate="New Confirm Password is required">
                                    <input class="form-control" id="new_confirm_password" type="password" name="new_confirm_password" required autocomplete="new-confirm-password" placeholder="Confirm New Password">
                                    <span class="focus-input100"></span>
                                    <span class="symbol-input100">
                                </span>
                                </div>
                                <div class="container-login100-form-btn">
                                    <button class="login100-form-btn" type="submit">
                                        Change Password
                                    </button>
                                    @if($user_type == "parent")
                                        <input type="hidden" name="unique_id" value="{{$unique_id}}">
                                    @else
                                    <input type="hidden" name="unique_id" value="{{$app['id_no']}}">
                                    @endif
                                </div>

                            </form>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection

@section('custom-script')
<script>
    var path = "{{ route('parents-teacher-staff') }}";

    $( "#password_search" ).autocomplete({
        source: function( request, response ) {
            if(request.term.length > 2) {
                $.ajax({
                    url: path,
                    type: 'GET',
                    dataType: "json",
                    data: {
                        search: request.term
                    },
                    success: function (data) {
                        if(!data.length){
                            var result = [
                                {
                                    label: 'No matches found',
                                    value: response.term
                                }
                            ];
                            response(result);
                        }
                        else{
                            // normal response
                            response(data);
                        }
                    }
                });
            }
        },
        select: function (event, ui) {
            $('#password_search').val(ui.item.id_no);
            console.log(ui.item.unique_id);
            return false;
        }
    });
</script>
@endsection


@extends('layouts_new.master')
@section('title')
    RFID
@endsection

@section('main-content')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">RFID</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">RFID</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">RFID</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
{{--            @include('layouts.messages')--}}
            {{--            <h4>Search</h4>--}}
            <div class="search-form-wrapper" style="margin-top: 2%">
                <form class="mb-3 pb-4" action="{{route('rfid-user-details')}}" method="get">
                    @csrf
                    <div class="input-group">
                        <input class="typeahead form-control form-control-clicked" name="search" value="{{$unique_id}}" type="search" id="rfid_search" required placeholder="Search by unique ID">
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
                                        <h5 class="mb-1">{{$app['first_name']}} {{$app['middle_name']}}&nbsp;{{$app['last_name']}} ({{$app['id_no']}})</h5>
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
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-control">
                                            <div class="row">
                                                <div class="col-8">
                                                    <label for="">Primary RFID
                                                        <input type="text" name="rfid" id="rfid" class="form-control" value="{{$app['rfid']}}" size="50" autofocus maxlength="24">
                                                    </label>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group" style="margin-top: 11%;">
                                                        <input type="checkbox" class="custom-control-input" name="rfid_primary_reprint" id="rfid_primary_reprint" @if($app['rfid_1_status']=="reprint") checked @endif>
                                                        <label for="rfid_primary_reprint" class="text-success form-label">RePrint</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-6">
                                        <div class="form-control">
                                            <div class="row">
                                                <div class="col-8">
                                                    <label for="">Secondary RFID
                                                        <input type="text" name="rfid_secondary" id="rfid_secondary" class="form-control" value="{{$app['rfid_2']}}" size="50" autofocus maxlength="24">
                                                    </label>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group" style="margin-top: 11%;">
                                                        <input type="checkbox" class="custom-control-input" name="rfid_secondary_reprint" id="rfid_secondary_reprint" @if($app['rfid_2_status']=="reprint") checked @endif>
                                                        <label for="rfid_secondary_reprint" class="text-success form-label">RePrint</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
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

@section('custom-script')
<script>
    var path = "{{ route('dashboard-search') }}";

    $( "#rfid_search" ).autocomplete({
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
            $('#rfid_search').val(ui.item.id_no);
            console.log(ui.item);
            return false;
        }
    });

    $(function() {

        // $("#rfid").focus();

    });
</script>
@endsection



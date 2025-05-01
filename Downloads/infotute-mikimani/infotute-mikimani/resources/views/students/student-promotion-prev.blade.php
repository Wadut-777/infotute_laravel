@extends('layouts_new.master')
@section('title')
    Student Promote
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/form.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Student Promote</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Studentss</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Form</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    @if($view==1)
                        <div class="row">
                            <div class="col-xl-2 col-lg-3 col-3">
                                <div class="box box-widget widget-user-4">
                                    <div class="widget-user-header bg-success-light">
                                        <div class="overlay overlay-none">
                                            <div class=>
                                                <img class="rounded-circle bg-info-light avatar avatar-xl" src="{{$StudentDetails['photo_thumbnail']}}" alt="User Avatar">
                                            </div>
                                            <h4 class="widget-user" style="font-size: 1.2vw;">{{$StudentDetails['first_name']}} {{$StudentDetails['middle_name']}} {{$StudentDetails['last_name']}}</h4>
                                            <h6 class="widget-user-desc" style="font-size: 1vw;">{{$StudentDetails['class_name']}} ({{$StudentDetails['section_name']}})</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-10 col-lg-9 col-9">
                                <form id="myForm" action="{{route('post-promote-student-prev',[$currentSess_id])}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-body">
                                        <div class="row">
                                            <h4>Promote To</h4>
                                            @include('deptclass.academic_header')
                                            <div class="col-md-8">
                                                <div class="row" id="cat_subjects">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <div class="card-footer text-right">
                                            <input type="hidden" value="{{$unique_id}}" id="unique_id" name="unique_id">
                                           {{-- <input type="hidden" value="{{$sess_id}}" id="session_id" name="session_id">--}}
                                            <input type="hidden" name="sess_id" value="{{$sess_id}}">
                                            <button type="submit" class="btn btn-primary" id="btnsave" onclick="return confirm('Do you want to submit?')">Promote</button>
                                            {{--@endif--}}
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @elseif($view==0)
                        <form action="{{route('retrieve-user-promotion-prev',[$sess_id])}}" method="get">
                            @csrf
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group">
                                        <label class="text-success form-label">Select Session</label>
                                        <span style="color: #FF0000">* </span>
                                        <select class="form-control select2" name="sess_id" id="sess_id" style="width: 100%" required>
                                            @foreach($allSession as $sinSess)
                                                @if($sess_id!=$sinSess->id)
                                                    <option value="{{$sinSess->id}}">{{$sinSess->session_name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="">Unique Id/Name</label>
                                        <input type="text" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" required>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group" style="margin-top: 11%">
                                        <button class="btn btn-primary">Retrieve</button>
                                        <input type="hidden" name="currentSess_id" value="{{$currentSess_id}}">
                                    </div>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script>
        var path = "{{ route('search-students-application') }}";

        $( "#search" ).autocomplete({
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

                            response(data);
                        }

                    });
                }
            },
            select: function (event, ui) {
                $('#search').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        @if(session('success4'))
        Swal.fire({
            title: '{{session('success4')}}',
            text: "Do you want to pay fees ?" ,
             showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: "Pay Fees",
            denyButtonText: `Edit`
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
                window.location.href = "{{route('retrieve-user-payments-sessid', [session('sess_id'),'unique_id='.session('unique_id')])}}";
                //    Swal.fire("Saved!", "", "success"+InvoiceId);
            }
            else if (result.isDenied) {
                window.location.href = "{{route('detail-student',[session('std_id'),session('sess_id')])}}";
            }
        });
        @endif
    </script>
@endsection

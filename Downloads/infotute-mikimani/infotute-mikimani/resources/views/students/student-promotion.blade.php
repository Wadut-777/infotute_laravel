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
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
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
                                                <img class="rounded-circle bg-info-light avatar avatar-xl" src="{{$userDetails->photo_thumbnail}}" alt="User Avatar">
                                            </div>
                                            <h4 class="widget-user" style="font-size: 1.2vw;">{{$userDetails->first_name}} {{$userDetails->middle_name}} {{$userDetails->last_name}}</h4>
                                            <h6 class="widget-user-desc" style="font-size: 1vw;">{{$userDetails->class_name}} ({{$userDetails->section_name}})</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-10 col-lg-9 col-9">
                                <form id="myForm" action="{{route('post-promote-student',[$sess_id])}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-body">
                                        <div class="row">
                                            <h4>Promote To</h4>
                                            @include('deptclass.academic_header')
                                            {{--<div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="text-success form-label">RFID</label>
                                                    <input type="text" class="txtuppercase form-control" name="rfid" value="{{old('rfid')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="admission_type" class="text-success form-label">Admission Type</label>
                                                    <span style="color: #FF0000">*</span>
                                                    <select name="admission_type" id="admission_type" class="form-control select2" required style="width: 100%">
                                                        <option value="" selected hidden>Select</option>
                                                        <option value="new" @if(old('admission_type')=="new") selected @endif>New</option>
                                                        <option value="renewal" @if(old('admission_type')=="renewal") selected @endif>Renewal</option>
                                                    </select>
                                                </div>
                                            </div>--}}
                                            {{--<div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="discount_type" class="text-success form-label">Discount</label>
                                                    <select name="discount_type[]" id="discount_type" class="form-control select2" style="width: 100%">
                                                        <option value="" selected hidden>Select</option>
                                                        @foreach($finance_fees_discount as $dis)
                                                            <option value="{{$dis->id}}" @if(old('discount_type')==$dis->id) selected @endif>
                                                                {{$dis->name}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="discount_type" class="text-success form-label">Fees generate start date</label>
                                                    <input type="date" class="form-control" id="" name="fees_start_date" value="{{$accSession->start_date}}" placeholder="dd-mm-yyyy" required>
                                                    <span style="color: red">Select 1st day of Month/Quarter</span>
                                                </div>
                                            </div>--}}
                                            <div class="col-md-8">
                                                <div class="row" id="cat_subjects">

                                                </div>
                                            </div>
                                        </div>
                                        {{--                            @include('dynamic_fields.dynamic_field_form')--}}
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <div class="card-footer text-right">
                                            <input type="hidden" value="{{$unique_id}}" id="unique_id" name="unique_id">
                                            <input type="hidden" value="{{$sess_id}}" id="session_id" name="session_id">
                                            <button type="submit" class="btn btn-primary" id="btnsave" onclick="return confirm('Do you want to submit?')">Promote</button>
                                            {{--@endif--}}
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>


                        {{--                @elseif($view==2)--}}


                </div>
            </div>
                @elseif($view==0)
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{route('retrieve-user-promotion',[$sess_id])}}" method="get">
                                @csrf
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Unique Id/Name</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="text" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" required>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-primary">Retrieve</button>
                                            <input type="hidden" name="sess_id" value="{{$sess_id}}">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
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

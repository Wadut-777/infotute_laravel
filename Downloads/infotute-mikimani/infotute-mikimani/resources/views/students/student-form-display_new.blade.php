@extends('layouts_new.master')
@section('title')
    Student Form
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <style>
    #gif{
    display: none;
    position: fixed;
    width: 100%;
    top: 30%;
    left: 50%;
    z-index: 999;
}
</style>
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
                            <a href="javascript:void(0);" class="h3 author-name">Student Form</a>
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
                <img src="/new_UI/images/load.gif" id="gif" style="display: block; margin: 0 auto; width: 100px; visibility: hidden;">
                <div class="example-block">
                    <form class="user-registration" id="myForm" action="{{route('Save-New-Student')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                @include('deptclass.academic_header')
                                <div class="col-md-2">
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
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="discount_type" class="text-success form-label">Discount</label>
                                        <select name="discount_type[]" id="discount_type" class="form-control select2" style="width: 100%">
                                            <option value="" selected hidden>Select</option>
                                            @foreach($finance_fees_discount as $dis)
                                                <option value="{{$dis->id}}" @if(old('discount_type')==$dis->id) selected @endif>
                                                    {{$dis->name}}
                                                    {{--                                                {{$dis->name}} [@if($dis->type=="amount") ₹ {{$dis->percentage}} @elseif($dis->type=="percentage") {{$dis->percentage}} %@else @endif]--}}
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
                                </div>
                                <div class="col-md-8">
                                    <div class="row" id="cat_subjects">

                                    </div>
                                </div>
                            </div>
                            @include('dynamic_fields.dynamic_field_form')
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="card-footer text-right">
                                {{--@if(!$demo)--}}
                                <input type="hidden" value="student" id="Tea">
                                <input type="hidden" value="{{$sess_id}}" id="session_id" name="session_id">
                                <button type="submit" class="btn btn-primary" id="btnsave" {{--onclick="return confirm('Do you want to submit?')"--}}>Submit</button>
                                {{--@endif--}}
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>
@endsection

@section('custom-script')
    {{--<script src="{{URL::asset('new_UI/jquery.steps.js')}}"></script>
    <script src="{{URL::asset('new_UI/steps.js')}}"></script>--}}
    <script  src="{{ URL::asset('/static1/js/academic_header.js')}}"></script>
    <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>

    {{--<script src = "{{URL::asset('new_UI/js/poppa.js')}}"></script>
    <script src = "{{URL::asset('new_UI/js/highlight.js')}}"></script>--}}
    <script>
        @if(session('success3'))
        Swal.fire({
            title: '{{session('success3')}}',
            text: "Do you want to pay fees ?" ,
           /* showDenyButton: true,*/
            showCancelButton: true,
            confirmButtonText: "Pay Fees",
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
                window.location.href = "{{route('retrieve-user-payments-sessid', [session('session_id'),'unique_id='.session('unique_id')])}}";
                //    Swal.fire("Saved!", "", "success"+InvoiceId);
            }
        });
        @endif

        /*$(document).ready(function() {
            $('.user-registration').validation({
                'autocomplete': 'off',
                'liveValidation': false
            });
        });*/
        $('#myForm').submit(function (event) {
            if(confirm('Do you want to submit?')){
                $('#btnsave').prop('disabled', true).text("Submitting");
                $('#gif').css('visibility', 'visible');
                return true
            }
            else{
                event.preventDefault();
                return  false;
            }
        });

    </script>
@endsection

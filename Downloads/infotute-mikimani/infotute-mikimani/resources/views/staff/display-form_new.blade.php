@extends('layouts_new.master')
@section('title')
    Staff Form
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <style>
        .field-name-disabled {
            border: none;
            padding-left: 7px;
            background-color: white;
        }
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }
        #gif{
    display: none;
    position: fixed;
    width: 100%;
    top: 30%;
    left: 50%;
    z-index: 999;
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
                            <a href="javascript:void(0);" class="h3 author-name">Staff Form</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Staff</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Form</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
             <div class="card">
                 <img src="/new_UI/images/load.gif" id="gif" style="display: block; margin: 0 auto; width: 100px; visibility: hidden;">
                 <div class="card">
                     <div class="example-block">
                <form class="user-registration" id="myForm" action="{{route('save-new-staff')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        @include('dynamic_fields.dynamic_field_form_category_staff')

                        @include('dynamic_fields.dynamic_field_form')

                        @include('dynamic_fields.dynamic_field_form_rfid')
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <div class="card-footer text-right">
                        <input type="hidden" value="staff" id="Tea">
                        <button type="submit" class="btn btn-primary" id="btnsave" {{--onclick="return confirm('Do you want to submit?')"--}}>Submit</button>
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
    <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
    <script src = "{{URL::asset('new_UI/js/poppa.js')}}"></script>
    <script src = "{{URL::asset('new_UI/js/highlight.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('.user-registration').validation({
                'autocomplete': 'off',
                'liveValidation': false
            });
        });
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

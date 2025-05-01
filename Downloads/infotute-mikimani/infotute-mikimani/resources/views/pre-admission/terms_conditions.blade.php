@extends('layouts_new.master')
@section('title')
    Organisation Terms and Conditions
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Org.Terms and Conditions</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Org.Terms and Conditions</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12" >
                    <div class="card">
                        <div class="box-header without-border mt-0">
                            <div class="row">
                                <div class="col-md-6">
                                    <span class="card-title">Terms and Conditions</span>
                                </div>
                                <div class="col-md-6" style="float: right" align="right">
                                    <a href="{{route('display-public-instructions',Hashids::encode($preAdmissionform->id))}}" target="_blank">Preview</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <form action="{{route('update-terms-conditions-pre-admission-form')}}" method="post">
                                        @csrf
                                        @method('patch')
                                        <textarea class="form-control" name="terms_conditions" id="terms_conditions" placeholder="Enter a Description">{{$preAdmissionform->terms}}</textarea>
                                        <div align="right">
                                            <input type="hidden" name="fid" value="{{$preAdmissionform->id}}">
                                            <input type="submit" class="btn btn-primary" value="Submit" style="margin-top: 1%">
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
@section('custom-script')
{{--    <script src={{asset('ckeditor/ckeditor.js')}}></script>--}}
<script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
    <script>
        $(function() {
            CKEDITOR.replace( 'terms_conditions' );
        });
    </script>
@endsection








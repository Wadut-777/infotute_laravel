@extends('layouts_new.master')
@section('title')
    Organisation Terms and Conditions
@endsection
@section('custom-css')
    <style>
        .tooltip-toggle::before {
            width: 210px;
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
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Org. Terms and Conditions</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Org. Terms and Conditions</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('settings.settings_menu')
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div class="card">
                        <div class="box-header without-border mt-0">
                            <h4 class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">Org. Terms and Conditions</h4>

                        </div>
                        <div class="card-body pt-0">
                            <form action="{{route('update-terms-condition-multiple')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="text-success form-label">Key</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" class="form-control" name="update_key" required id="key" value="{{$TermsCondition->key}}">
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Subject</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" class="form-control" name="update_subject" required id="subject" value="{{$TermsCondition->subject}}">
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Key</label>
                                    <span style="color: #ff0000">*</span>
                                <textarea class="form-control" name="update_terms_conditions" id="terms_conditions" placeholder="Enter a Description">{{$TermsCondition->value}}</textarea>
                                </div>
                                {{--@can('organization-terms-conditions-write')
                                    @if(!in_array('organization-terms-conditions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                <input type="hidden" name="update_id" required value="{{$TermsCondition->id}}">
                                        <div align="right">
                                            <input type="submit" class="btn btn-primary" value="Submit" style="margin-top: 1%">
                                        </div>
                                   {{-- @endif
                                @endcan--}}
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

        <!-- End Footer-->

@endsection
@section('custom-script')
    <script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
    <script>

        $(function() {
            CKEDITOR.replace( 'terms_conditions' );
        });
        $(function() {
            CKEDITOR.replace( 'update_terms_conditions' );
        });
    </script>
@endsection








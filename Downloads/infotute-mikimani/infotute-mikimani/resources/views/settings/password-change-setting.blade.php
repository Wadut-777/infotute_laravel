@extends('layouts_new.master')
@section('title')
    Password Change Setting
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
                            <a href="javascript:void(0);" class="h3 author-name">Password Change Setting</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Manage Organization Profile</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Password Change Setting</li>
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


                <div class="col-xl-9 col-lg-7 col-md-12">
                    <div class="card">
                        <div class="box-header without-border mt-0">
                            <h4 class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">Password Change Setting</h4>
                        </div>
                        <div class="card-body">
                            <form method="post" action="{{route('save-password-change-setting')}}">
                            @csrf
                                <div class="row">
                                    <div class="col-md-3 col-sm-3">
                                        <div class="form-check" style="margin-top: 10%">
                                            <input type="hidden" name="student" value="0">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="student" name="student" value="1" @if($PasswordChangeSetting) @if($PasswordChangeSetting->student == 1) checked @endif @endif>
                                            <label class="form-check-label" for="student">Student</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Student Date</label>
                                            <input type="datetime-local" class="form-control" name="student_date" @if($PasswordChangeSetting) value="{{$PasswordChangeSetting->student_time}}"  @endif>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 col-sm-3">
                                        <div class="form-check" style="margin-top: 10%">
                                            <input type="hidden" name="parent" value="0">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="parent" name="parent" value="1" @if($PasswordChangeSetting) @if($PasswordChangeSetting->parent == 1) checked @endif @endif>
                                            <label class="form-check-label" for="parent">Parent</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Parent Date</label>
                                            <input type="datetime-local" class="form-control" name="parent_date" @if($PasswordChangeSetting) value="{{$PasswordChangeSetting->parent_time}}" {{--@else value="{{Carbon\Carbon::now()}}"--}} @endif>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 col-sm-3">
                                        <div class="form-check" style="margin-top: 10%">
                                            <input type="hidden" name="teacher" value="0">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="teacher" name="teacher" value="1" @if($PasswordChangeSetting) @if($PasswordChangeSetting->teacher == 1) checked @endif @endif>
                                            <label class="form-check-label" for="teacher">Teacher</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Teacher Date</label>
                                            <input type="datetime-local" class="form-control" name="teacher_date" @if($PasswordChangeSetting) value="{{$PasswordChangeSetting->teacher_time}}" {{--@else value="{{Carbon\Carbon::now()}}"--}} @endif>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 col-sm-3">
                                        <div class="form-check" style="margin-top: 10%">
                                            <input type="hidden" name="staff" value="0">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="staff" name="staff" value="1" @if($PasswordChangeSetting) @if($PasswordChangeSetting->staff == 1) checked @endif @endif>
                                            <label class="form-check-label" for="staff">Staff</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Staff Date</label>
                                            <input type="datetime-local" class="form-control" name="staff_date" @if($PasswordChangeSetting) value="{{$PasswordChangeSetting->staff_time}}"{{-- @else value="{{Carbon\Carbon::now()}}"--}} @endif>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Upload Logo Modal--}}
    <div class="modal fade" id="uploadLogo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Upload Image</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="btn-list">
                        <input id='fileid' type='file'  hidden/>
                        <button type="button"  class="btn btn-secondary" id='buttonid'>
                            <i class="fe fe-upload mr-2" ></i>Upload
                        </button>

                        <button type="button" class="btn btn-warning"><i class="fe fe-camera mr-2"></i>Webcam</button>
                        <button type="button" class="btn btn-danger"><i class="fe fe-trash mr-2"></i>Delete</button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    {{-- Upload Logo Modal ends--}}

    {{-- Upload Baneer Modal--}}
    <div class="modal fade" id="uploadBanner" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Upload Banner</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="btn-list">
                        <input id='bannerid' type='file'  hidden/>
                        <button type="button"  class="btn btn-secondary" id='uploadid'>
                            <i class="fe fe-upload mr-2" ></i>Upload
                        </button>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    {{-- Modal banner ends--}}
@endsection



@section('custom-script')
    <script>
        $(function () {

            $('.clsImgDisplay').change(function (e) {
                let myimage =   URL.createObjectURL(e.target.files[0]);
                let type    =   $(this).data('type');
               /* console.log(myimage,type);*/
                if(type=="logo"){
                    $('#disImgLogo').attr('src',myimage);
                }
                else if(type=="logoapp"){
                    $('#disImgLogoapp').attr('src',myimage);
                }
                else if (type=="loginscreen"){
                    $('#disImgLoginScreen').attr('src',myimage);
                }
                else if (type=="loginscreenapp"){
                    $('#disImgLoginScreenApp').attr('src',myimage);
                }
                else if (type=="header_logo"){
                    $('#disImgLogoHeader').attr('src',myimage);
                }
                else if (type=="invoice_header"){
                    $('#disImgInvoiceHeader').attr('src',myimage);
                }
                else if (type=="invoice_footer"){
                    $('#disImgInvoiceFooter').attr('src',myimage);
                }
            });

        })

    </script>


@endsection()



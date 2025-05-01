@extends('layouts_new.master')
@section('title')
    Manage Organization Profile || APEX INFOTUTE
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
                            <a href="javascript:void(0);" class="h3 author-name">Manage Organization Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Manage Organization Profile</a></li>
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


                <div class="col-xl-9 col-lg-7 col-md-12">
                    <div class="card" style="padding: 50px">
                        <div class="container-fluid" >
                            <form action="{{route("update-organization-profile")}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <h4 style="background-color: #E3F2FD; padding: 1%; margin-top: 20px"><b>Basic Information</b></h4>
                                <div class="row" style="margin-top: 3%;">
                                    <div class="col-sm-2">
                                        <p><span>Logo</span></p>
                                        <img id="disImgLogo" src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_logo)}}"  alt="" style="height: 90px;width: 90px">
                                    </div>
                                    <div class="col-sm-4">
                                        {{--<i class="fa fa-pencil-square-o" aria-hidden="true" data-toggle="modal" data-target="#uploadLogo" style="font-size: 20px;color: blue"></i>--}}
                                        <p><input id='imglogo' name="inst_logo" class="clsImgDisplay fa" type='file' data-type="logo"/></p>
                                        <p style="font-size: 11px;margin-top: 10px">Maximum allowed file size is 500 KB.<br> Recommended logo size is 90 x 90 px.</p>
                                    </div>
                                    <div class="col-sm-2">
                                        <p><span>App Logo</span></p>
                                        <img id="disImgLogoapp" src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_app_logo)}}"  alt="" style="height: 90px;width: 90px">
                                    </div>
                                    <div class="col-sm-4">
                                        {{--<i class="fa fa-pencil-square-o" aria-hidden="true" data-toggle="modal" data-target="#uploadLogo" style="font-size: 20px;color: blue"></i>--}}
                                        <p><input id='imglogoapp' name="inst_app_logo" class="clsImgDisplay fa" type='file' data-type="logoapp"/></p>
                                        <p style="font-size: 11px;margin-top: 10px">Maximum allowed file size is 500 KB.<br> Recommended logo size is 90 x 90 px.</p>
                                    </div>
                                </div>

                                <div class="row" style="margin-top: 3%;">
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Institute Name <span style="color: red">*</span></label>
                                            <input type="text" name="inst_name" class="form-control" placeholder="Institute Name" value="{{$settings->inst_name}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Institute Short Name/SMS Sender ID <span style="color: red">*</span></label>
                                            <input type="text" name="inst_short_code" class="form-control" placeholder="Institute Code" value="{{$settings->inst_short_code}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Institute Affiliation No</label>
                                            <input type="text" name="inst_affiliation_no" class="form-control" placeholder="Institute Affiliation No" value="{{$settings->inst_affiliation_no}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">School Code</label>
                                            <input type="text" name="inst_school_code" class="form-control" placeholder="School Code" value="{{$settings->inst_school_code}}">
                                        </div>
                                    </div>
                                </div>

                                <h4 style="background-color: #E3F2FD; padding: 1%; margin-top: 20px"><b>Contact  Information</b></h4>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="text-success form-label">Address <span style="color: red">*</span></label>
                                            <input type="text" name="inst_address" class="form-control" placeholder="Home Address" value="{{$settings->inst_address}}">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="text-success form-label">Country <span style="color: red">*</span></label>
                                            <select class="form-control select2" data-placeholder="Select Country" name="inst_country">
                                                <option label="Select"></option>
                                                <option value="disabled">Select</option>
                                                <option value="india" @if($settings->inst_country=="india") selected @endif>India</option>
                                                <option value="america" @if($settings->inst_country=="america") selected @endif>America</option>
                                                <option value="netherland" @if($settings->inst_country=="netherland") selected @endif>Netherland</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-3">
                                        <div class="form-group">
                                            <label class="text-success form-label">Phone Country Code <span style="color: red">*</span></label>
                                            <input type="text" name="inst_phone_country_code" class="form-control" placeholder="Username" value="{{$settings->inst_phone_country_code}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Post Code <span style="color: red">*</span></label>
                                            <input type="text" name="inst_postcode" class="form-control onlyNumeric" placeholder="Email" value="{{$settings->inst_postcode}}">
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-3">
                                        <div class="form-group">
                                            <label class="text-success form-label">Email Address <span style="color: red">*</span></label>
                                            <input type="email" name="inst_email" class="form-control" placeholder="Username" value="{{$settings->inst_email}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Phone Number <span style="color: red">*</span></label>
                                            <input type="text" name="inst_phone" class="form-control onlyNumeric" placeholder="Email" value="{{$settings->inst_phone}}">
                                        </div>
                                    </div>
                                </div>


                                <h4 style="background-color: #E3F2FD; padding: 1%; margin-top: 20px"><b>Additional Information</b></h4>
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="text-success form-label">Timezone </label>
                                            <select class="form-control select2" data-placeholder="Select Timezone" name="inst_timezone">
                                                <option label="Select"></option>
                                                <option value="disabled">Select</option>
                                                <option value="india" @if($settings->inst_timezone=="india") selected @endif>India</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-3">
                                        <div class="form-group">
                                            <label class="text-success form-label">Date Format <span style="color: red">*</span></label>
                                            <select class="form-control select2" data-placeholder="Select Date" name="inst_dateformat">
                                                <option label="Select"></option>
                                                <option value="disabled">Select</option>
                                                <option value="Y-m-d" @if($settings->inst_dateformat=="Y-m-d") selected @endif>Y-m-d (e.g. 2020-11-07)</option>
                                                <option value="d-m-Y" @if($settings->inst_dateformat=="d-m-Y") selected @endif>d-m-Y (e.g. 07-11-2020)</option>
                                                <option value="m-d-Y" @if($settings->inst_dateformat=="m-d-Y") selected @endif>m-d-Y (e.g. 11-07-2020)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Time Format</label>
                                            <select class="form-control select2" data-placeholder="Select Time" name="inst_timeformat">
                                                <option label="Select"></option>
                                                <option value="disabled">Select</option>
                                                <option value="12" @if($settings->inst_timeformat=="12") selected @endif>12 Hours Time (e.g. 02:00 PM)</option>
                                                {{--<option value="24">24 Hours Time (e.g. 14:00)</option>
                                                <option value="military_time">Military Time (e.g. 1400)</option>--}}
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-3">
                                        <div class="form-group">
                                            <label class="text-success form-label">Currency <span style="color: red">*</span></label>
                                            <select class="form-control select2" data-placeholder="Select Currency" name="inst_currency">
                                                <option label="Select"></option>
                                                <option value="disabled">Select</option>
                                                <option value="INR" @if($settings->inst_currency=="INR") selected @endif>Indian Rupee - INR</option>
                                                <option value="AUD" @if($settings->inst_currency=="AUD") selected @endif>Australian Dollar - AUD</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">ID Card Background Color Code </label>
                                            <input type="color" name="inst_background_color_code" placeholder="Username" value="{{$settings->inst_background_color_code}}">
                                            <p style="font-size: 10px">(Example #FFFFFF or #000000 etc.)</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Longitute </label>
                                            <input type="text" name="inst_longitude" class="form-control onlyNumeric" placeholder="Longitute" value="{{$settings->inst_longitude}}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Latitude </label>
                                            <input type="text" name="inst_latitude" class="form-control onlyNumeric" placeholder="Latitude" value="{{$settings->inst_latitude}}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="text-success form-label">Radius(in meter) </label>
                                            <input type="text" name="inst_radius" class="form-control onlyNumeric" placeholder="Radius" value="{{$settings->inst_radius}}">
                                        </div>
                                    </div>
                                </div>

                                <h4 style="background-color: #E3F2FD; padding: 1%; margin-top: 20px"><b>Customize Login Screen</b></h4>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="container">
                                            <div class="row" style="max-height: 300px">
                                                <div class="col-sm-6">
                                                    <h4>Login Screen</h4>
                                                    <img src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_loginscreen)}}" id="disImgLoginScreen" style="width: 280px;height: 133px;"><br>
                                                    <input id='imglogo' name="inst_loginscreen" class="clsImgDisplay fa" type='file' data-type="loginscreen"/>
                                                    {{--<i class="fa fa-pencil-square-o" aria-hidden="true" style="color: blue;font-size: 19px;margin-top: 15px"></i>--}}

                                                    <p style="font-size: 12px;">
                                                        Maximum allowed file size is 500 KB.<br>
                                                        Recommended banner image size is 2279 x 1080 px.</p>
                                                </div>
                                                {{--<div class="col-sm-6" >
                                                    <iframe id="ytplayer" type="text/html" width="100%" height="200px"
                                                            src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_loginscreenvideo)}}"
                                                            frameborder="0" allowfullscreen></iframe>

                                                    <div>
                                                        <input id='videoid' name="inst_loginscreenvideo" type='file' class="fa"/>
                                                        <p style="font-size: 12px;margin-top: 10px;"> Maximum allowed file size is 10 MB.</p>
                                                    </div>
                                                </div>--}}
                                                <div class="col-sm-6">
                                                    <h4>App Splash Screen</h4>
                                                    <img src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_app_screen)}}" id="disImgLoginScreenApp" style="width: 280px;height: 133px;"><br>
                                                    <input id='imglogoapp' name="inst_app_screen" class="clsImgDisplay fa" type='file' data-type="loginscreenapp"/>
                                                    {{--<i class="fa fa-pencil-square-o" aria-hidden="true" style="color: blue;font-size: 19px;margin-top: 15px"></i>--}}

                                                    <p style="font-size: 12px;">
                                                        Maximum allowed file size is 500 KB.<br>
                                                        Recommended banner image size is 2279 x 1080 px.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="text-success form-label"><b>Overview</b></label>
                                        <textarea rows="3" class="form-control" placeholder="Enter About your description" name="inst_description">{{$settings->inst_description}}</textarea>
                                    </div>

                                    <div class="col-md-6" style="margin-top: 5%">
                                        <p><span>Header Logo</span></p>
                                        <img id="disImgLogoHeader" @if(property_exists($settings,'inst_text_brand')) src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_text_brand)}}" @endif  alt="" style="width: 380px;height: 133px;">
                                        <p><input id='imglogo' name="inst_text_brand" class="clsImgDisplay fa" type='file' data-type="header_logo"/></p>
                                    </div>

                                    <h4 style="background-color: #E3F2FD; padding: 1%; margin-top: 20px"><b>Credentials</b></h4>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">Web Application URL </label>
                                                <input type="text" name="inst_webapplication" class="form-control" placeholder="Web application url" value="@if(property_exists($settings,'inst_webapplication')) {{$settings->inst_webapplication}} @endif">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-success form-label">API URL </label>
                                                <input type="text" name="inst_api" class="form-control" placeholder="API url" value="@if(property_exists($settings,'inst_api'))  {{$settings->inst_api}} @endif">
                                            </div>
                                        </div>
                                    </div>
                                    <h4 style="background-color: #E3F2FD; padding: 1%; margin-top: 20px"><b>Finance Invoice</b></h4>
                                    <div class="row" style="margin-top: 3%;">
                                        <div class="col-md-6">
                                            <p><span>Header</span></p>
                                            <img id="disImgInvoiceHeader" @if(property_exists($settings,'inst_invoice_header')) src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_invoice_header)}}" @endif  alt="" style="width: 380px;height: 133px;">
                                            <p><input id='imgInvoiceHeader' name="inst_invoice_header" class="clsImgDisplay fa" type='file' data-type="invoice_header"/></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><span>Header Footer</span></p>
                                            <img id="disImgInvoiceFooter" @if(property_exists($settings,'inst_invoice_footer')) src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_invoice_footer)}}" @endif  alt="" style="width: 380px;height: 133px;">
                                            <p><input id='imgInvoiceFooter' name="inst_invoice_footer" class="clsImgDisplay fa" type='file' data-type="invoice_footer"/></p>
                                        </div>
                                    </div>


                                    @can('organization-profile-write')
                                        @if(!in_array('organization-profile-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <div class="col-sm-12" align="right" style="margin-top: 1%">
                                                <input type="submit" class="btn btn-primary" value="Update" onclick="return confirm('Do you want to submit?')">
                                                {{--<a href="#" class="btn btn-secondary" style="margin-left: 92%">Update</a>--}}

                                            </div>
                                        @endif
                                    @endcan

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

    {{-- Upload Logo   --}}{{--
    <script>
        function openDialog() {
            document.getElementById('fileid').click();
        }

        document.getElementById('buttonid').addEventListener('click', openDialog);
    </script>


    --}}{{-- upload banner--}}{{--
    <script>
        function openDialog() {
            document.getElementById('bannerid').click();
        }

        document.getElementById('uploadid').addEventListener('click', openDialog);
    </script>


    --}}{{-- video banner--}}{{--
    <script>
        function openDialog() {
            document.getElementById('videoid').click();
        }

        document.getElementById('videouploadid').addEventListener('click', openDialog);
    </script>--}}

@endsection()



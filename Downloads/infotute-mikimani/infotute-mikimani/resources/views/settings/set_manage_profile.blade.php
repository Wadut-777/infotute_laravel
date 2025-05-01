@extends('layouts.UI.master')
@section('custom-head')
    <title>Manage Organization Profile || APEX INFOTUTE</title>
@endsection


@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Manage Organization Profile</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">UI Kit</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>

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
                                <h4 style="margin-top: 20px"><b>Basic Information</b></h4>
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
                                    <div class="col-sm-offset-8"></div>
                                </div>

                                <div class="row" style="margin-top: 3%;">
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Institute Name <span style="color: red">*</span></label>
                                            <input type="text" name="inst_name" class="form-control" placeholder="Company" value="{{$settings->inst_name}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Institute Short Name/SMS Sender ID <span style="color: red">*</span></label>
                                            <input type="text" name="inst_short_code" class="form-control" placeholder="Company" value="{{$settings->inst_short_code}}">
                                        </div>
                                    </div>
                                </div>

                                <h4 style="margin-top: 20px"><b>Contact  Information</b></h4>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">Address <span style="color: red">*</span></label>
                                            <input type="text" name="inst_address" class="form-control" placeholder="Home Address" value="{{$settings->inst_address}}">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="form-label">Country <span style="color: red">*</span></label>
                                            <select class="form-control select2-show-search" data-placeholder="Select Country" name="inst_country">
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
                                            <label class="form-label">Phone Country Code <span style="color: red">*</span></label>
                                            <input type="text" name="inst_phone_country_code" class="form-control" placeholder="Username" value="{{$settings->inst_phone_country_code}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Post Code <span style="color: red">*</span></label>
                                            <input type="text" name="inst_postcode" class="form-control onlyNumeric" placeholder="Email" value="{{$settings->inst_postcode}}">
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Email Address <span style="color: red">*</span></label>
                                            <input type="email" name="inst_email" class="form-control" placeholder="Username" value="{{$settings->inst_email}}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Phone Number <span style="color: red">*</span></label>
                                            <input type="text" name="inst_phone" class="form-control onlyNumeric" placeholder="Email" value="{{$settings->inst_phone}}">
                                        </div>
                                    </div>
                                </div>


                                <h4 style="margin-top: 20px"><b>Additional  Information</b></h4>
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="form-label">Timezone </label>
                                            <select class="form-control select2-show-search" data-placeholder="Select Timezone" name="inst_timezone">
                                                <option label="Select"></option>
                                                <option value="disabled">Select</option>
                                                <option value="india" @if($settings->inst_timezone=="india") selected @endif>India</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Date Format <span style="color: red">*</span></label>
                                            <select class="form-control select2-show-search" data-placeholder="Select Date" name="inst_dateformat">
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
                                            <label class="form-label">Time Format</label>
                                            <select class="form-control select2-show-search" data-placeholder="Select Time" name="inst_timeformat">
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
                                            <label class="form-label">Currency <span style="color: red">*</span></label>
                                            <select class="form-control select2-show-search" data-placeholder="Select Currency" name="inst_currency">
                                                <option label="Select"></option>
                                                <option value="disabled">Select</option>
                                                <option value="INR" @if($settings->inst_currency=="INR") selected @endif>Indian Rupee - INR</option>
                                                <option value="AUD" @if($settings->inst_currency=="AUD") selected @endif>Australian Dollar - AUD</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">ID Card Background Color Code </label>
                                            <input type="color" name="inst_background_color_code" placeholder="Username" value="{{$settings->inst_background_color_code}}">
                                            <p style="font-size: 10px">(Example #FFFFFF or #000000 etc.)</p>
                                        </div>
                                    </div>
                                </div>

                                <h4 style="margin-top: 20px"><b>Customize Login Screen</b></h4>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="container">
                                            <div class="row" style="max-height: 300px">
                                                <div class="col-sm-6"   >
                                                    <img src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_loginscreen)}}" id="disImgLoginScreen" style="width: 280px;height: 133px;"><br>
                                                    <input id='imglogo' name="inst_loginscreen" class="clsImgDisplay fa" type='file' data-type="loginscreen"/>
                                                    {{--<i class="fa fa-pencil-square-o" aria-hidden="true" style="color: blue;font-size: 19px;margin-top: 15px"></i>--}}

                                                    <p style="font-size: 12px;">
                                                        Maximum allowed file size is 500 KB.<br>
                                                        Recommended banner image size is 2279 x 1080 px.</p>
                                                </div>
                                                <div class="col-sm-6" >
                                                    <iframe id="" type="text/html" width="100%" height="200px"
                                                            src="{{URL::asset('/storage/Settings/OrganizationProfile/'.$settings->inst_loginscreenvideo)}}"
                                                            frameborder="0" allowfullscreen></iframe>

                                                    <div>
                                                        <input id='videoid' name="inst_loginscreenvideo" type='file' class="fa"/>
                                                        <p style="font-size: 12px;margin-top: 10px;"> Maximum allowed file size is 10 MB.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="">Overview</label>
                                        <textarea rows="3" class="form-control" placeholder="Enter About your description" name="inst_description">{{$settings->inst_description}}</textarea>
                                    </div>

                                    <div class="col-sm-12" align="right">
                                        <input type="submit" class="btn btn-secondary" value="Update" onclick="return confirm('Do you want to submit?')">
                                        {{--<a href="#" class="btn btn-secondary" style="margin-left: 92%">Update</a>--}}
                                    </div>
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
                /*console.log(myimage,type);*/
                if(type=="logo"){
                    $('#disImgLogo').attr('src',myimage);
                }
                else if (type=="loginscreen"){
                    $('#disImgLoginScreen').attr('src',myimage);
                }
                else{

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



@extends('layouts_new.master')
@section('title')
    Staff Applications
@endsection
@section('custom-css')

@endsection

@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/staff enroll record.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Staff Applications</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Staff</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Application</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" style="margin-top: 1%">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{route('search-staff')}}" method="get">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Unique Id</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="text" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" required>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-primary">Retrieve</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <form action="{{route('categorywise-staff')}}" method="get">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Select Category</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                           <select class="form-control select2" name="category">
                                               <option value="">Select</option>
                                               @foreach($userTypeCategory as $cat)
                                               <option value="{{$cat->id}}">{{$cat->category_type}}</option>
                                               @endforeach
                                           </select>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-primary">Find</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <h4>{{$category}}</h4>
                <div class="box-controls pull-right">
                    <label class="switch switch-border switch-success mt-2 p-1">
                        <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                        <span class="switch-indicator"></span>
                        <span class="switch-description"></span>
                    </label>
                    <span class="margin-adjustment me-1">View All</span>
                </div>
                @foreach($applications as $singleApplications)
                   {{-- <div class="col-3">
                        <div class="box">
                            <img class="card-img-top img-responsive"  src="../new_UI/images/photo3.jpg" alt="Card image cap">
                            <div class="box-body">
                                <div class="text-center">
                                    <h4 class="box-title">Unique ID: {{$singleApplications['id_no']  }}</h4>
                                    <div class="box-text">
                                        <div>
                                            Name: {{$singleApplications['first_name']}} {{$singleApplications['last_name']}}
                                        </div>
                                        <div class="div">
                                            Phone No: {{$singleApplications['phone']}}
                                        </div>
                                        <div>
                                            Email: {{$singleApplications['email']}}
                                        </div>
                                    </div>
                                    <a href="{{route('detail-staff',$singleApplications['id'])}}" class="btn btn-primary btn-sm mt-1">View more</a>
                                    @can('roles-permissions-write')
                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a href="{{route('manage-roles-permissions',["staff",$singleApplications['id']])}}"><i class="fa fa-key" style="color: #08b13c;margin-right: 1%"></i></a>
                                        @endif
                                    @endcan
                                    @can('users-delete')
                                        @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-trash deleteCls" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="staff"></i>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                            <!-- /.box-body -->
                        </div>
                    </div>--}}
                    @if($singleApplications['status']=="active")
                    <div class="activeteacher col-md-6 col-lg-3">
                        <div class="box" style="background-color: lightskyblue;">
                            <div class="box-body">
                                <div class="position-absolute" style="z-index: 999; top:20px; right:20px;">
                                    <li style="list-style-type: none;" class="dropdown">
                                        <a data-bs-toggle="dropdown" href="#"><i class="ti-more-alt rotate-90 text-white"></i></a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @can('roles-permissions-write')
                                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a class="dropdown-item" href="{{route('manage-roles-permissions',["staff",$singleApplications['id']])}}"><i class="ti-key"></i> Permission</a>
                                                @endif
                                            @endcan
                                                @can('users-delete')
                                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="dropdown-item deleteCls" href="#" data-value="{{$singleApplications['id']}}" data-user="staff"><i class="ti-trash"> Delete</i></a>
                                                    @endif
                                                @endcan
                                        </div>
                                    </li>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                            <div>
                                <a class="avatar avatar-xl status-success mt-1 mb-3 bg-transparent" href="#">
                                    <img src="{{$singleApplications['photo_thumbnail']}}" class="rounded-circle bg-primary-light" alt="...">
                                </a>
                            </div>
                                    </div>
                                    <div class="col-md-6">
                            <h5 class="mt-0"><a>Unique ID: {{$singleApplications['id_no']  }}</a></h5>
                                        <img src="{{URL::asset('assets/infotute/barcode_demo.gif')}}" alt="">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-8">
                                        <h6>{{$singleApplications['first_name']}}  {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}</h6>
                                    </div>
                                    <div class="col-4">
                                        <span data-staff="{{ $singleApplications['id_no'] }}" id="user{{ $singleApplications['id_no'] }}" @if($singleApplications['status']=="active") class="badge badge-pill badge-success clsStaff" @else class="badge badge-pill badge-danger clsStaff" @endif>{{ $singleApplications['status'] }}</span>
                                    </div>
                                </div>
                                <h6> Designation: {{$singleApplications['designation']}}</h6>
                            <h6>Phone No: {{$singleApplications['phone']}}</h6>
                            <h6> Email: {{$singleApplications['email']}}</h6>
                            <div class="position-absolute" style="bottom:0; right:5px;">
                                {{--@can('roles-permissions-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <a href="{{route('manage-roles-permissions',["staff",$singleApplications['id']])}}"><i class="fa fa-key btn btn-default" style="color: #08b13c;"></i></a>
                                    @endif
                                @endcan
                            <br>
                                @can('users-delete')
                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-trash deleteCls btn fa-2x" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="staff"></i>
                                    @endif
                                @endcan

                                <br>--}}
                                <a href="{{route('detail-staff',$singleApplications['id'])}}" class="btn btn-warning btn-round btn-sm mb-1"> <i class="fa fa-arrow-right"></i> </a>
                            </div>

                            {{--<div class="text-center">
                                <div class="position-absolute" style="bottom:5px; right:5px;">
                                    <a href="{{route('detail-staff',$singleApplications['id'])}}" class="btn btn-warning"> <i class="fa fa-arrow-right"></i> </a>
                                </div>
                            @can('roles-permissions-write')
                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <a href="{{route('manage-roles-permissions',["staff",$singleApplications['id']])}}"><i class="fa fa-key" style="color: #08b13c;margin-right: 1%"></i></a>
                                @endif
                            @endcan
                            @can('users-delete')
                                @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    <i class="fa fa-trash deleteCls" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="staff"></i>
                                @endif
                            @endcan
                            </div>--}}
                            </div>
                        </div>
                    </div>
                    @endif
                        <div class="allteacher col-md-6 col-lg-3" hidden>
                            <div class="box" style="background-color: lightskyblue;">
                                <div class="box-body">
                                    <div class="position-absolute" style="z-index: 999; top:20px; right:20px;">
                                        <li style="list-style-type: none;" class="dropdown">
                                            <a data-bs-toggle="dropdown" href="#"><i class="ti-more-alt rotate-90 text-white"></i></a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @can('roles-permissions-write')
                                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="dropdown-item" href="{{route('manage-roles-permissions',["staff",$singleApplications['id']])}}"><i class="ti-key"></i> Permission</a>
                                                    @endif
                                                @endcan
                                                @can('users-delete')
                                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                        <a class="dropdown-item deleteCls" href="#" data-value="{{$singleApplications['id']}}" data-user="staff"><i class="ti-trash"> Delete</i></a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </li>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div>
                                                <a class="avatar avatar-xl status-success mt-1 mb-3 bg-transparent" href="#">
                                                    <img src="{{$singleApplications['photo_thumbnail']}}" class="rounded-circle bg-primary-light" alt="...">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h5 class="mt-0"><a>Unique ID: {{$singleApplications['id_no']  }}</a></h5>
                                            <img src="{{URL::asset('assets/infotute/barcode_demo.gif')}}" alt="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-8">
                                            <h6>{{$singleApplications['first_name']}}  {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}</h6>
                                        </div>
                                        <div class="col-4">
                                            <span data-staff="{{ $singleApplications['id_no'] }}" id="user{{ $singleApplications['id_no'] }}" @if($singleApplications['status']=="active") class="badge badge-pill badge-success clsStaff" @else class="badge badge-pill badge-danger clsStaff" @endif>{{ $singleApplications['status'] }}</span>
                                        </div>
                                    </div>
                                    <h6> Designation: {{$singleApplications['designation']}}</h6>
                                    <h6>Phone No: {{$singleApplications['phone']}}</h6>
                                    <h6> Email: {{$singleApplications['email']}}</h6>
                                    <div class="position-absolute" style="bottom:0; right:5px;">
                                        {{--@can('roles-permissions-write')
                                            @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <a href="{{route('manage-roles-permissions',["staff",$singleApplications['id']])}}"><i class="fa fa-key btn btn-default" style="color: #08b13c;"></i></a>
                                            @endif
                                        @endcan
                                    <br>
                                        @can('users-delete')
                                            @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                <i class="fa fa-trash deleteCls btn fa-2x" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="staff"></i>
                                            @endif
                                        @endcan

                                        <br>--}}
                                        <a href="{{route('detail-staff',$singleApplications['id'])}}" class="btn btn-warning btn-round btn-sm mb-1"> <i class="fa fa-arrow-right"></i> </a>
                                    </div>

                                    {{--<div class="text-center">
                                        <div class="position-absolute" style="bottom:5px; right:5px;">
                                            <a href="{{route('detail-staff',$singleApplications['id'])}}" class="btn btn-warning"> <i class="fa fa-arrow-right"></i> </a>
                                        </div>
                                    @can('roles-permissions-write')
                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a href="{{route('manage-roles-permissions',["staff",$singleApplications['id']])}}"><i class="fa fa-key" style="color: #08b13c;margin-right: 1%"></i></a>
                                        @endif
                                    @endcan
                                    @can('users-delete')
                                        @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <i class="fa fa-trash deleteCls" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="staff"></i>
                                        @endif
                                    @endcan
                                    </div>--}}
                                </div>
                            </div>
                        </div>

                    {{--<div class="col-lg-3">
                        <div class="card item-card">
                            <div class="card-body pb-0">
                                <div class="text-center">
--}}{{--                                    <img src="{{$singleApplications['photo']}}" alt="img" class="img-fluid"  style="height:190px">--}}{{--
                                    <img src="" alt="img" class="img-fluid" id="photo{{$singleApplications['id']}}" onclick="loadImage('{{$singleApplications['photo']}}','{{$singleApplications['id']}}')"  style="height:100px" >
                                </div>
                                <div class="card-body">
                                    <p style="text-align: center"> <b>Unique Id</b>: </p>
                                    <p class="card-text">
                                        <b>Name</b>:<span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}"></span>
                                        <br>
                                        <b>Phone No</b>:<span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['phone']}}"></span>
                                        &nbsp;<br>
                                        <b>Email</b>:
                                        <span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['email']}}"></span>
                                        <br>
                                    </p>
                                </div>
                            </div>
                            <div class="text-center border-top">
                                <a href="" class="btn btn-default btn-sm mt-4 mb-4"> View More</a>
                                @can('roles-permissions-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <a href="{{route('manage-roles-permissions',["staff",$singleApplications['id']])}}"><i class="fa fa-key" style="color: #08b13c;margin-right: 1%"></i></a>
                                    @endif
                                @endcan
                                @can('users-delete')
                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-trash deleteCls" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="staff"></i>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>--}}
                @endforeach
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/delete_application.js')}}"></script>
    <script>
        var path = "{{ route('search') }}";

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
                $('#search').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        function loadImage(url,id) {
            console.log(url);
            $('#photo'+id).attr('src',url);
        }

        window.onload   =   function(){
            console.log('onload');
            var photourl;

            @foreach($applications as $singleApplications)
                photourl    =   "{{$singleApplications['photo']}}"
            photoid    =   "{{$singleApplications['id']}}"
            $('#photo'+photoid).attr('src',photourl);
            @endforeach

            function loadImage(url,id) {
                console.log(url);
                $('#photo'+id).attr('src',url);
            }
            var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
            var dayNames= ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"]

// Create a newDate() object
            var newDate = new Date();
            // Extract the current date from Date object
            newDate.setDate(newDate.getDate());
// Output the day, date, month and year
            $('#header_Date').html(dayNames[newDate.getDay()] + " " + newDate.getDate() + ' ' + monthNames[newDate.getMonth()] + ' ' + newDate.getFullYear());
            clock();
            function clock() {
                var now = new Date();
                var TwentyFourHour = now.getHours();
                var hour = now.getHours();
                var min = now.getMinutes();
                var sec = now.getSeconds();
                var mid = 'pm';
                if (min < 10) {
                    min = "0" + min;
                }
                if (sec < 10) {
                    sec = "0" + sec;
                }
                if (hour > 12) {
                    hour = hour - 12;
                }
                if(hour==0){
                    hour=12;
                }
                if(TwentyFourHour < 12) {
                    mid = 'am';
                }
                document.getElementById('currentTime').innerHTML =     hour+':'+min+':'+sec +' '+mid ;
                setTimeout(clock, 1000);
            }
        }
        /*$(function () {
            $("img").lazyload({
                effect : "fadeIn"
            });
        });*/
        $(".clsStaff").on("click",function () {
            console.log($(this).data('staff'));
            console.log($(this).text());
            let unique_id  =   $(this).data('staff');
            let status     =   $(this).text();
            axios({
                method  : 'patch',
                url     : "{{route('update-user-status')}}",
                data  : {
                    unique_id  :  unique_id,
                    status     :   status,
                },
            })
                .then(function (response) {
                    if (response.data.status=="success"){
                        $('#user'+unique_id).removeClass();
                        $('#user'+unique_id).text(response.data.login_status);
                        if(response.data.login_status=="active"){
                            $('#user'+unique_id).addClass('badge badge-pill badge-success clsStaff');
                        }
                        else{
                            $('#user'+unique_id).addClass('badge badge-pill badge-danger clsStaff');
                        }
                    }
                })
                .catch(function (error) {

                });
        });

        $('.enableEdit').change(function(){
            console.log('aa');
            if ($(this).is(":checked")) {
                $('.allteacher').prop('hidden',false);
                /*   $(".allteacher").show();*/
                $(".activeteacher").hide();
            } else {
                //    $(".allteacher").hide();
                $('.allteacher').prop('hidden',true);
                $(".activeteacher").show();
            }
        });
    </script>
@endsection

{{--@extends("pre-admission.index")--}}
@extends('layouts_new.master')

@section('title')
    Teacher Applications
@endsection

@section('custom-style')
@endsection

@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/teacher enroll record.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Teachers Applications</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Teachers</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">applications</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box" style="margin-top: 1%">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{route('search-teacher')}}" method="get">
                                <div class="form-group">
                                    <label class="text-success form-label" for="">Unique Id/Name/Phone Number</label>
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
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="box-controls pull-right">
                    <label class="switch switch-border switch-success mt-2 p-1">
                        <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                        <span class="switch-indicator"></span>
                        <span class="switch-description"></span>
                    </label>
                    <span class="margin-adjustment me-1">View All</span>
                </div>

                @foreach($allTeachers as $singleApplications)
                    @if($singleApplications['status']=="active")
                    <div class="activeteacher col-xxl-3 col-xl-4 col-md-6 col-sm-12" id="myApplication{{$singleApplications['id']}}">
                        <div class="box">
                            <div class="box-body position-relative overflow-hidden">
                                <div class="position-absolute" style="z-index: 999; top:20px; right:20px;">
                                    <li style="list-style-type: none;" class="dropdown">
                                        <a data-bs-toggle="dropdown" href="#"><i class="ti-more-alt rotate-90 text-white"></i></a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @can('roles-permissions-write')
                                                @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                                    <a class="dropdown-item" href="{{route('manage-roles-permissions',["teacher",$singleApplications['id']])}}"><i class="ti-key"></i> Permission</a>
                                                @endif
                                            @endcan
                                            @can('users-delete')
                                                @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <a class="dropdown-item deleteCls" data-value="{{$singleApplications['id']}}" data-user="teacher"><i class="ti-trash"></i>Delete</a>
                                                @endif
                                            @endcan
                                        </div>
                                    </li>
                                </div>
                                <div class="design1 position-absolute"></div>
                                <div class="d-flex flex-column text-center mt-0 mb-0">
                                    <div>
                                        <a class="avatar avatar-xxl mb-0 bg-transparent" href="#">
                                            <img src="{{$singleApplications['photo_thumbnail']}}" class="rounded-circle bg-primary-light" onclick="loadImage('{{$singleApplications['photo_thumbnail']}}','{{$singleApplications['id']}}')">
                                        </a>
                                        <div style="color:orange; margin-top:4%">
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="fs-4 mt-0" style="font-weight: 400;">{{$singleApplications['first_name']}} {{$singleApplications['middle_name']}} {{$singleApplications['last_name']}}</span>
                                        <span data-teacher="{{ $singleApplications['id_no'] }}" id="user{{ $singleApplications['id_no'] }}" @if($singleApplications['status']=="active") class="badge badge-pill badge-success clsTeacher" @else class="badge badge-pill badge-danger clsTeacher" @endif>{{ $singleApplications['status'] }}</span>
                                    </div>
                                    <div>
                                        <span class="fs-6">Designation: {{$singleApplications['designation']}}</span>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 text-ellipsis">
                                            <span>Unique ID : {{$singleApplications['id_no']  }}</span>
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            <span data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['user_name']  }}" title="{{$singleApplications['user_name']  }}">Username : {{$singleApplications['user_name']  }}</span>
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                            {{--<span data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['qualification']  }}" title="{{$singleApplications['qualification']  }}">Qualification : {{ $singleApplications['qualification'] }}</span>--}}
                                        </div>
                                       {{-- <div class="col-6 text-ellipsis">
                                            <span>Experience 4 years</span>
                                        </div>--}}

                                        <div class="col-6 text-ellipsis">
                                            <i class="mdi mdi-cellphone-android me-1"></i>{{$singleApplications['phone']}}
                                        </div>
                                        <div class="col-6 text-ellipsis">
                                        <span data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['email']}}" title="{{$singleApplications['email']}}">
                                            <i class="mdi mdi-email me-1"></i> {{$singleApplications['email']}}
                                        </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="position-absolute" style="bottom:5px; right:5px;">
                                    <a href="{{route('teacher-home',$singleApplications['id'])}}" class="btn btn-warning btn-sm" style="border-radius: 50%"> <i class="fa fa-arrow-right"></i> </a>
                                </div>
                            </div>
                            <div class="progress progress-xs m-0">
                                <div class="progress-bar progress-bar-warning progress-bar-striped" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Attendance : 80%">
                                    <span class="sr-only">60% Complete (warning)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="allteacher col-xxl-3 col-xl-4 col-md-6 col-sm-12" id="myApplication{{$singleApplications['id']}}" hidden>
                                <div class="box">
                                    <div class="box-body position-relative overflow-hidden">
                                        <div class="position-absolute" style="z-index: 999; top:20px; right:20px;">
                                            <li style="list-style-type: none;" class="dropdown">
                                                <a data-bs-toggle="dropdown" href="#"><i class="ti-more-alt rotate-90 text-white"></i></a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    @can('roles-permissions-write')
                                                        @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                                            <a class="dropdown-item" href="{{route('manage-roles-permissions',["teacher",$singleApplications['id']])}}"><i class="ti-key"></i> Permission</a>
                                                        @endif
                                                    @endcan
                                                    @can('users-delete')
                                                        @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                            <a class="dropdown-item deleteCls" data-value="{{$singleApplications['id']}}" data-user="teacher"><i class="ti-trash"></i>Delete</a>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </li>
                                        </div>
                                        <div class="design1 position-absolute"></div>
                                        <div class="d-flex flex-column text-center mt-0 mb-0">
                                            <div>
                                                <a class="avatar avatar-xxl mb-0 bg-transparent" href="#">
                                                    <img src="{{$singleApplications['photo_thumbnail']}}" class="rounded-circle bg-primary-light" onclick="loadImage('{{$singleApplications['photo_thumbnail']}}','{{$singleApplications['id']}}')">
                                                </a>
                                                <div style="color:orange; margin-top:4%">
                                                    <span class="fa fa-star checked"></span>
                                                    <span class="fa fa-star checked"></span>
                                                    <span class="fa fa-star checked"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="fs-4 mt-0" style="font-weight: 400;">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}</span>
                                                <span data-teacher="{{ $singleApplications['id_no'] }}" id="user{{ $singleApplications['id_no'] }}" @if($singleApplications['status']=="active") class="badge badge-pill badge-success clsTeacher" @else class="badge badge-pill badge-danger clsTeacher" @endif>{{ $singleApplications['status'] }}</span>
                                            </div>
                                            <div>
                                                <span class="fs-6">Designation: {{$singleApplications['designation']}}</span>
                                            </div>

                                            <div class="row">
                                                <div class="col-6 text-ellipsis">
                                                    <span>Unique ID : {{$singleApplications['id_no']  }}</span>
                                                </div>
                                                <div class="col-6 text-ellipsis">
                                                    <span data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['user_name']  }}" title="{{$singleApplications['user_name']  }}">Username : {{$singleApplications['user_name']  }}</span>
                                                </div>
                                                <div class="col-6 text-ellipsis">
                                                    {{--<span data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['qualification']  }}" title="{{$singleApplications['qualification']  }}">Qualification : {{ $singleApplications['qualification'] }}</span>--}}
                                                </div>
                                                {{-- <div class="col-6 text-ellipsis">
                                                     <span>Experience 4 years</span>
                                                 </div>--}}

                                                <div class="col-6 text-ellipsis">
                                                    <i class="mdi mdi-cellphone-android me-1"></i>{{$singleApplications['phone']}}
                                                </div>
                                                <div class="col-6 text-ellipsis">
                                        <span data-bs-toggle="tooltip" data-tooltip="{{$singleApplications['email']}}" title="{{$singleApplications['email']}}">
                                            <i class="mdi mdi-email me-1"></i> {{$singleApplications['email']}}
                                        </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="position-absolute" style="bottom:5px; right:5px;">
                                            <a href="{{route('teacher-home',$singleApplications['id'])}}" class="btn btn-warning btn-sm" style="border-radius: 50%"> <i class="fa fa-arrow-right"></i> </a>
                                        </div>
                                    </div>
                                    <div class="progress progress-xs m-0">
                                        <div class="progress-bar progress-bar-warning progress-bar-striped" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Attendance : 80%">
                                            <span class="sr-only">60% Complete (warning)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                @endforeach


            </div>

        </div>
    </div>

@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/delete_application.js')}}"></script>
    <script>
        var path = "{{ route('search-teachers') }}";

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


        /*$(function () {
            $("img").lazyload({
                effect : "fadeIn"
            });
        });*/

        window.onload   =   function(){
            console.log('onload');
            var photourl;

            @foreach($allTeachers as $singleApplications)
                photourl    =   "{{$singleApplications['photo_thumbnail']}}"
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

        $(".clsTeacher").on("click",function () {
            console.log($(this).data('teacher'));
            console.log($(this).text());
            let unique_id  =   $(this).data('teacher');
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
                            $('#user'+unique_id).addClass('badge badge-pill badge-success clsTeacher');
                        }
                        else{
                            $('#user'+unique_id).addClass('badge badge-pill badge-danger clsTeacher');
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

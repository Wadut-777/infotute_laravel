{{--@extends("pre-admission.index")--}}
@extends('layouts.UI.master')

@section('title')
    Teacher Applications
@endsection

@section('custom-style')
@endsection

@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Teachers Applications</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Teachers</a></li>
                    <li class="breadcrumb-item active" aria-current="page">applications</li>
                </ol>
            </div>
            <div class="card" style="margin-top: 1%">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{route('search-teacher')}}" method="get">
                                <div class="form-group">
                                    <label for="">Unique Id/Phone/Name</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="text" name="unique_id" value="{{$unique_id}}" class="form-control" required>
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
                @foreach($allTeachers as $singleApplications)
                    <div class="col-lg-3" id="myApplication{{$singleApplications['id']}}">
                        <div class="card item-card">
                            <div class="card-body pb-0">
                                <div class="text-center">
{{--                                    <img src="{{$singleApplications['photo']}}" alt="img" class="img-fluid"  style="height:190px">--}}
                                    <img src="" alt="img" class="img-fluid"  style="height:100px" id="photo{{$singleApplications['id']}}" onclick="loadImage('{{$singleApplications['photo']}}','{{$singleApplications['id']}}')">
                                    <span data-teacher="{{ $singleApplications['id_no'] }}" id="user{{ $singleApplications['id_no'] }}" @if($singleApplications['status']=="active") class="btn btn-success clsTeacher" @else class="btn btn-danger clsTeacher" @endif>{{ $singleApplications['status'] }}</span>
                                </div>
                                <div class="card-body">
                                    <p style="text-align: center"> <b>Unique Id</b>: {{$singleApplications['id_no']  }}</p>
                                    <p style="text-align: center"> <b>Username</b>: {{$singleApplications['user_name']  }}</p>
                                    <p class="card-text">
                                        <b>Name</b>:<span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}">{{$singleApplications['first_name']}} {{$singleApplications['last_name']}}</span>
                                        <br>
                                        <b>Phone No</b>:<span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['phone']}}">{{$singleApplications['phone']}}</span>

                                        &nbsp;<br>
                                        <b>Email</b>:
                                        <span class="tooltip--triangle shortDisplay" data-tooltip="{{$singleApplications['email']}}">{{$singleApplications['email']}}</span>
                                        <br>
                                    </p>
                                </div>

                            </div>
                            <div class="text-center border-top">
                                <a href="{{route('detail-teacher',$singleApplications['id'])}}" class="btn btn-default btn-sm mt-4 mb-4"> View More</a>
                                @can('roles-permissions-write')
                                    @if(!in_array('roles-permissions-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <a href="{{route('manage-roles-permissions',["teacher",$singleApplications['id']])}}"><i class="fa fa-key" style="color: #08b13c;margin-top: 2%;margin-left: 2%"></i></a>
                                    @endif
                                @endcan
                                @can('users-delete')
                                    @if(!in_array('users-delete', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <i class="fa fa-trash deleteCls" style="color: #ff0000" data-value="{{$singleApplications['id']}}" data-user="teacher"></i>
                                    @endif
                                @endcan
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
        function loadImage(url,id) {
            console.log(url);
            $('#photo'+id).attr('src',url);
        }

        window.onload   =   function(){
            console.log('onload');
            var photourl;

            @foreach($allTeachers as $singleApplications)
                photourl    =   "{{$singleApplications['photo']}}"
            photoid    =   "{{$singleApplications['id']}}"
            $('#photo'+photoid).attr('src',photourl);
            @endforeach

            function loadImage(url,id) {
                console.log(url);
                $('#photo'+id).attr('src',url);
            }
        }
        /*$(function () {
            $("img").lazyload({
                effect : "fadeIn"
            });
        });*/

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
                            $('#user'+unique_id).addClass('btn btn-success clsTeacher');
                        }
                        else{
                            $('#user'+unique_id).addClass('btn btn-danger clsTeacher');
                        }
                    }
                })
                .catch(function (error) {

                });
        });


    </script>
@endsection

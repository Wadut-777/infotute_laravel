@extends('layouts_new.master')
@section('title')
    InTime OutTime
@endsection
@section('custom-css')
    <style>

    </style>
    <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
    <link href="{{ URL::asset('/new_UI/mdtimepicker.css')}}" rel="stylesheet" type="text/css">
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
                            <a href="javascript:void(0);" class="h3 author-name">Intime Outtime</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Intime Outtime</a></li>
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
                    <div class="box">
                        <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                            <!-- Nav tabs -->
                            <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                                <li class="nav-item"> <a href="#navpills-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">Teacher</a></li>

                                <li class="nav-item"><a href="#navpills-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Staff</a></li>

                                <li class="nav-item"> <a href="#navpills-3" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Student</a> </li>

                            </ul>
                        </div>
                        <div class="box-body pt-2">
                            <div class="tab-content">
                                <div id="navpills-1" class="tab-pane active" style="margin-top: 5%">
                                    <div align="right" class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTimeMultipleTeacher">
                                        <button class="btn btn-primary" name="weeklyoff">Add</button>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#addnotification_tea"><i class="fa fa-info" aria-hidden="true"></i></button>
                                    @foreach($teacher_category as $sta_cat)
                                        <h4>{{$sta_cat->category_type}}</h4>
                                        <div class="row mt-30">
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="mon{{$sta_cat->id}}" data-type="category" data-day="monday" onclick="retrieveDetails('{{$sta_cat->id}}','monday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'monday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option1">
                                                        <label class="form-check-label" for="mon{{$sta_cat->id}}">MON</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="monday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="tue{{$sta_cat->id}}" data-type="category" data-day="tuesday" onclick="retrieveDetails('{{$sta_cat->id}}','tuesday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'tuesday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option2">
                                                        <label class="form-check-label" for="tue{{$sta_cat->id}}">TUE</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="tuesday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="wed{{$sta_cat->id}}" data-type="category" data-day="wednesday" onclick="retrieveDetails('{{$sta_cat->id}}','wednesday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'wednesday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option3">
                                                        <label class="form-check-label" for="wed{{$sta_cat->id}}">WED</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="wednesday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="thu{{$sta_cat->id}}" data-type="category" data-day="thursday" onclick="retrieveDetails('{{$sta_cat->id}}','thursday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'thursday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option4">
                                                        <label class="form-check-label" for="thu{{$sta_cat->id}}">THU</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="thursday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="fri{{$sta_cat->id}}" data-type="category" data-day="friday" onclick="retrieveDetails('{{$sta_cat->id}}','friday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'friday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option5">
                                                        <label class="form-check-label" for="fri{{$sta_cat->id}}">FRI</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="friday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="sat{{$sta_cat->id}}" data-type="category" data-day="saturday" onclick="retrieveDetails('{{$sta_cat->id}}','saturday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'saturday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option6">
                                                        <label class="form-check-label" for="sat{{$sta_cat->id}}">SAT</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="saturday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                    <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="sun{{$sta_cat->id}}" data-type="category" data-day="sunday" onclick="retrieveDetails('{{$sta_cat->id}}','sunday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'sunday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option6">
                                                    <label class="form-check-label" for="sun{{$sta_cat->id}}">SUN</label>
                                                </div>
                                                @foreach($intime_outtime as $time)
                                                    @if($time->type=="category" && $time->day=="sunday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                        </div>
                                    </div>
                                        </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div id="navpills-2" class="tab-pane" style="margin-top: 5%">
                                    <div align="right" class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTimeMultipleStaff">
                                            <button class="btn btn-primary" name="weeklyoff">Add</button>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#addnotification_sta"><i class="fa fa-info" aria-hidden="true"></i></button>
                                    @foreach($staff_category as $sta_cat)
                                        <h4>{{$sta_cat->category_type}}</h4>
                                        <div class="row mt-30">
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="mon{{$sta_cat->id}}" data-type="category" data-day="monday" onclick="retrieveDetails('{{$sta_cat->id}}','monday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'monday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option1">
                                                        <label class="form-check-label" for="mon{{$sta_cat->id}}">MON</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="monday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="tue{{$sta_cat->id}}" data-type="category" data-day="tuesday" onclick="retrieveDetails('{{$sta_cat->id}}','tuesday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'tuesday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option2">
                                                        <label class="form-check-label" for="tue{{$sta_cat->id}}">TUE</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="tuesday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="wed{{$sta_cat->id}}" data-type="category" data-day="wednesday" onclick="retrieveDetails('{{$sta_cat->id}}','wednesday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'wednesday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option3">
                                                        <label class="form-check-label" for="wed{{$sta_cat->id}}">WED</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="wednesday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="thu{{$sta_cat->id}}" data-type="category" data-day="thursday" onclick="retrieveDetails('{{$sta_cat->id}}','thursday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'thursday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option4">
                                                        <label class="form-check-label" for="thu{{$sta_cat->id}}">THU</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="thursday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="fri{{$sta_cat->id}}" data-type="category" data-day="friday" onclick="retrieveDetails('{{$sta_cat->id}}','friday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'friday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option5">
                                                        <label class="form-check-label" for="fri{{$sta_cat->id}}">FRI</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="friday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="sat{{$sta_cat->id}}" data-type="category" data-day="saturday" onclick="retrieveDetails('{{$sta_cat->id}}','saturday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'saturday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option6">
                                                        <label class="form-check-label" for="sat{{$sta_cat->id}}">SAT</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="saturday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-4 col-md-4">
                                            <div class="box bg-secondary">
                                                <div class="box-body">
                                                    <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                        <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="sun{{$sta_cat->id}}" data-type="category" data-day="sunday" onclick="retrieveDetails('{{$sta_cat->id}}','sunday')" @if(App\Services\MyHelper::getIntimeOuttime("category",$sta_cat->id,'sunday')) checked @endif data-type_id="{{$sta_cat->id}}" value="option6">
                                                        <label class="form-check-label" for="sun{{$sta_cat->id}}">SUN</label>
                                                    </div>
                                                    @foreach($intime_outtime as $time)
                                                        @if($time->type=="category" && $time->day=="sunday" && $time->type_id==$sta_cat->id)
                                                            <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                @foreach($time->status_in_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                @foreach($time->status_out_tea as $status)
                                                                    <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                @endforeach
                                                            </p>
                                                            <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                            <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                            <div class="row">
                                                                <div class="col-4">in</div>
                                                                <div class="col-8">
                                                                    @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-4">out</div>
                                                                <div class="col-8">
                                                                    @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                    @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                    @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div id="navpills-3" class="tab-pane">
                                    <div align="right" class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTimeMultipleClass">
                                        <button class="btn btn-primary checkIntimeOuttimeMultipleClass" name="weeklyoff" data-type="class" data-type-id="">Add</button>
                                        <button type="button" class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#addnotification_cls"><i class="fa fa-info" aria-hidden="true"></i></button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                            <thead class="bg-secondary">
                                            <tr>
                                                <th>Class</th>
                                                <th>Code</th>
                                                <th>Monday</th>
                                                <th>Tuesday</th>
                                                <th>Wednesday</th>
                                                <th>Thursday</th>
                                                <th>Friday</th>
                                                <th>Saturday</th>
                                                <th>Sunday</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @php $sl=0; @endphp
                                            @foreach($allClass as $key=>$class)
                                                @foreach($sessionClass as $key=>$singleSessClass)
                                                    @if($class->id==$singleSessClass->class_id)
                                                        @php $sl++; @endphp
                                                        <tr>
                                                            <td>{{$class->name}}</td>
                                                            <td>{{$class->code}}</td>
                                                            <td>
                                                                <div class="box bg-secondary">
                                                                    <div class="box-body">
                                                                <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime" >
                                                                    <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="mon{{$class->id}}" data-type="class" data-day="monday" onclick="retrieveDetails('{{$class->id}}','monday')" @if(App\Services\MyHelper::getIntimeOuttime('class',$class->id,'monday')) checked @endif data-type_id="{{$class->id}}" value="option1">
                                                                    <label class="form-check-label" for="mon{{$class->id}}">MON</label>
                                                                </div>
                                                                        @foreach($intime_outtime as $time)
                                                                            @if($time->type=="class" && $time->day=="monday" && $time->type_id==$class->id)
                                                                                <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                                    @foreach($time->status_in_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                                    @foreach($time->status_out_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                                                <div class="row">
                                                                                    <div class="col-4">in</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-4">out</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        @endforeach

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="box bg-secondary">
                                                                    <div class="box-body">
                                                                <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime" >
                                                                    <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="tue{{$class->id}}"  data-type="class" data-day="tuesday" onclick="retrieveDetails('{{$class->id}}','tuesday')" @if(App\Services\MyHelper::getIntimeOuttime('class',$class->id,'tuesday')) checked @endif  data-type_id="{{$class->id}}" value="option1">
                                                                    <label class="form-check-label" for="tue{{$class->id}}">TUE</label>
                                                                </div>
                                                                        @foreach($intime_outtime as $time)
                                                                            @if($time->type=="class" && $time->day=="tuesday" && $time->type_id==$class->id)
                                                                                <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                                    @foreach($time->status_in_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                                    @foreach($time->status_out_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                                                <div class="row">
                                                                                    <div class="col-4">in</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-4">out</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="box bg-secondary">
                                                                    <div class="box-body">
                                                                <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime" >
                                                                    <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="wed{{$class->id}}"  data-type="class" data-day="wednesday" onclick="retrieveDetails('{{$class->id}}','wednesday')" @if(App\Services\MyHelper::getIntimeOuttime('class',$class->id,'wednesday')) checked @endif data-type_id="{{$class->id}}" value="option1">
                                                                    <label class="form-check-label" for="wed{{$class->id}}">WED</label>
                                                                </div>
                                                                        @foreach($intime_outtime as $time)
                                                                            @if($time->type=="class" && $time->day=="wednesday" && $time->type_id==$class->id)
                                                                                <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                                    @foreach($time->status_in_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                                    @foreach($time->status_out_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                                                <div class="row">
                                                                                    <div class="col-4">in</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-4">out</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="box bg-secondary">
                                                                    <div class="box-body">
                                                                <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                                    <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="thu{{$class->id}}"  data-type="class" data-day="thursday" onclick="retrieveDetails('{{$class->id}}','thursday')" @if(App\Services\MyHelper::getIntimeOuttime('class',$class->id,'thursday')) checked @endif data-type_id="{{$class->id}}"  value="option1">
                                                                    <label class="form-check-label" for="thu{{$class->id}}">THU</label>
                                                                </div>
                                                                        @foreach($intime_outtime as $time)
                                                                            @if($time->type=="class" && $time->day=="thursday" && $time->type_id==$class->id)
                                                                                <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                                    @foreach($time->status_in_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                                    @foreach($time->status_out_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                                                <div class="row">
                                                                                    <div class="col-4">in</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-4">out</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="box bg-secondary">
                                                                    <div class="box-body">
                                                                <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime" >
                                                                    <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="fri{{$class->id}}"  data-type="class" data-day="friday" onclick="retrieveDetails('{{$class->id}}','friday')" @if(App\Services\MyHelper::getIntimeOuttime('class',$class->id,'friday')) checked @endif data-type_id="{{$class->id}}" value="option1">
                                                                    <label class="form-check-label" for="fri{{$class->id}}">FRI</label>
                                                                </div>
                                                                        @foreach($intime_outtime as $time)
                                                                            @if($time->type=="class" && $time->day=="friday" && $time->type_id==$class->id)
                                                                                <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                                    @foreach($time->status_in_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                                    @foreach($time->status_out_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                                                <div class="row">
                                                                                    <div class="col-4">in</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-4">out</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="box bg-secondary">
                                                                    <div class="box-body">
                                                                <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime" >
                                                                    <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="sat{{$class->id}}"  data-type="class" data-day="saturday" onclick="retrieveDetails('{{$class->id}}','saturday')" @if(App\Services\MyHelper::getIntimeOuttime('class',$class->id,'saturday')) checked @endif data-type_id="{{$class->id}}"  value="option1">
                                                                    <label class="form-check-label" for="sat{{$class->id}}">SAT</label>
                                                                </div>
                                                                        @foreach($intime_outtime as $time)
                                                                            @if($time->type=="class" && $time->day=="saturday" && $time->type_id==$class->id)
                                                                                <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                                    @foreach($time->status_in_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                                    @foreach($time->status_out_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                                                <div class="row">
                                                                                    <div class="col-4">in</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-4">out</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="box bg-secondary">
                                                                    <div class="box-body">
                                                                <div class="form-check form-check-inline" data-bs-toggle="modal" data-bs-target="#addTime">
                                                                    <input class="filled-in chk-col-primary checkIntimeOuttime" type="checkbox" id="sun{{$class->id}}" data-type="class" data-day="sunday" onclick="retrieveDetails('{{$class->id}}','sunday')" @if(App\Services\MyHelper::getIntimeOuttime('class',$class->id,'sunday')) checked @endif data-type_id="{{$class->id}}" value="option1">
                                                                    <label class="form-check-label" for="sun{{$class->id}}">SUN</label>
                                                                </div>
                                                                        @foreach($intime_outtime as $time)
                                                                            @if($time->type=="class" && $time->day=="sunday" && $time->type_id==$class->id)
                                                                                <p style="font-size: x-small">Intime: {{\Carbon\Carbon::parse($time->in_time)->format('g:ia')}}
                                                                                    @foreach($time->status_in_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Intime Grace Period: {{\Carbon\Carbon::parse($time->in_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Outtime: {{\Carbon\Carbon::parse($time->out_time)->format('g:ia')}}
                                                                                    @foreach($time->status_out_tea as $status)
                                                                                        <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                                                    @endforeach
                                                                                </p>
                                                                                <p style="font-size: x-small">Outtime Grace Period: {{\Carbon\Carbon::parse($time->out_time_grace)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Early Leave: {{\Carbon\Carbon::parse($time->early_leave)->format('g:ia')}}</p>
                                                                                <p style="font-size: x-small">Attendance Type : {{$time->attendance_type}}</p>
                                                                                <div class="row">
                                                                                    <div class="col-4">in</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row">
                                                                                    <div class="col-4">out</div>
                                                                                    <div class="col-8">
                                                                                        @if($time->sms_out==1)<i class="fa fa-commenting" aria-hidden="true"></i>@endif
                                                                                        @if($time->email_out==1)<i class="fa fa-envelope" aria-hidden="true"></i>@endif
                                                                                        @if($time->push_out==1)<i class="fa fa-bell" aria-hidden="true"></i>@endif
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="addTime" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Modal</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form{{-- action="{{'save-intime-outtime'}}" method="patch"--}}>
                          {{--  @csrf--}}
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime</label>
                                        <input class="form-control timepicker" type="text" name="in_time" id="in_time" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime Grace Period</label>
                                        <input class="form-control timepicker" type="text" name="in_time_grace" id="in_time_grace" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Outtime</label>
                                        <input class="form-control timepicker" type="text" name="out_time" id="out_time" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime Grace Period</label>
                                        <input class="form-control timepicker" type="text" name="out_time_grace" id="out_time_grace" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Early Leave</label>
                                        <input class="form-control timepicker" type="text" name="early_leave" id="early_leave" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Attendance Type</label>
                                        <select class="form-control" name="attendance_type" id="attendance_type" style="width: 100%">
                                            <option value="rfid">RFID</option>
                                            <option value="biometric">Biometric</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">in</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary preference" type="checkbox" id="sms" name="time_for[]" value="1">
                                            <label class="form-check-label" for="sms">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email" name="time_for[]" value="1">
                                            <label class="form-check-label" for="email">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push" name="time_for[]" value="1">
                                            <label class="form-check-label" for="push">Push</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">out</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="sms_out">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="email_out">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="push_out">Push</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" id="editIntimeOuttime" name="editIntimeOuttime">
                                    <input type="hidden" id="day" name="day">
                                    <input type="hidden" id="type" name="type">
                                    <input type="hidden" id="type_id" name="type_id">
                                    <button type="button" id="something" class="btn btn-primary checkWeeklyOff">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="addTimeMultipleTeacher" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Modal</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime</label>
                                        <input class="form-control timepicker" type="text" name="in_time" id="in_time_multiple" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Status</label>
                                        <select class="form-control" name="attendance_status_in" id="attendance_status_in" style="width: 100%">
                                            <option>Select</option>
                                            @foreach($att_tea as $tea)
                                                <option value={{$tea->id}}>{{$tea->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Outtime</label>
                                        <input class="form-control timepicker" type="text" name="out_time" id="out_time_multiple" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Status</label>
                                        <select class="form-control" name="attendance_status_out" id="attendance_status_out" style="width: 100%">
                                            <option>Select</option>
                                            @foreach($att_tea as $tea)
                                                <option value={{$tea->id}}>{{$tea->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime Grace Period</label>
                                        <input class="form-control timepicker" type="text" name="in_time_grace" id="in_time_grace_multiple" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Outtime Grace Period</label>
                                        <input class="form-control timepicker" type="text" name="out_time_grace" id="out_time_grace_multiple" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Early Leave</label>
                                        <input class="form-control timepicker" type="text" name="early_leave" id="early_leave_multiple" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Day</label>
                                        <select class="form-control select2" name="days[]" id="days" style="width: 100%;" multiple>
                                            <option value="monday">Monday</option>
                                            <option value="tuesday">Tuesday</option>
                                            <option value="wednesday">Wednesday</option>
                                            <option value="thursday">Thursday</option>
                                            <option value="friday">Friday</option>
                                            <option value="saturday">Saturday</option>
                                            <option value="sunday">Sunday</option>
                                        </select>
                                        <div class="form-group">
                                            <input class="form-check-input" type="checkbox" value="" id="checkbox">
                                            <label class="form-check-label text-success" for="checkbox">Select All</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Category</label>
                                        <select class="form-control select2" name="users[]" id="users" style="width: 100%" multiple>
                                            @foreach($teacher_category as $sta_cat)
                                                <option value="{{$sta_cat->id}}">{{$sta_cat->category_type}}</option>
                                            @endforeach
                                        </select>
                                        <div class="form-group">
                                            <input class="form-check-input" type="checkbox" value="" id="checkbox4">
                                            <label class="form-check-label text-success" for="checkbox4">Select All</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Attendance Type</label>
                                        <select class="form-control select2" name="attendance_type" id="attendance_type_multiple_tea" style="width: 100%">
                                            <option value="rfid">RFID</option>
                                            <option value="biometric">Biometric</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">in</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_multiple" name="time_for[]" value="1">
                                            <label class="form-check-label" for="sms_multiple">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_multiple" name="time_for[]" value="1">
                                            <label class="form-check-label" for="email_multiple">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_multiple" name="time_for[]" value="1">
                                            <label class="form-check-label" for="push_multiple">Push</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">out</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_multiple_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="sms_multiple_out">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_multiple_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="email_multiple_out">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_multiple_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="push_multiple_out">Push</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" id="type_multiple" name="type">
                                    <input type="hidden" id="type_id_multiple" name="type_id">
                                    <button type="button" id="something1" class="btn btn-primary checkWeeklyOffMultipleTeacher">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="addTimeMultipleStaff" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Modal</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime</label>
                                        <input class="form-control timepicker" type="text" name="in_time" id="in_time_multiple_staff" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Status</label>
                                        <select class="form-control" name="attendance_status_in_sta" id="attendance_status_in_sta" style="width: 100%">
                                            <option>Select</option>
                                            @foreach($att_sta as $sta)
                                                <option value={{$sta->id}}>{{$sta->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Outtime</label>
                                        <input class="form-control timepicker" type="text" name="out_time" id="out_time_multiple_staff" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Status</label>
                                        <select class="form-control" name="attendance_status_out_sta" id="attendance_status_out_sta" style="width: 100%">
                                            <option>Select</option>
                                            @foreach($att_sta as $sta)
                                                <option value={{$sta->id}}>{{$sta->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime Grace Period</label>
                                        <input class="form-control timepicker" type="text" name="in_time_grace" id="in_time_grace_multiple_staff" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Outtime Grace Period</label>
                                        <input class="form-control timepicker" type="text" name="out_time_grace" id="out_time_grace_multiple_staff" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Early Leave</label>
                                        <input class="form-control timepicker" type="text" name="early_leave" id="early_leave_multiple_staff" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Day</label>
                                        <select class="form-control select2" name="days[]" id="days_staff" style="width: 100%;" multiple>
                                            <option value="monday">Monday</option>
                                            <option value="tuesday">Tuesday</option>
                                            <option value="wednesday">Wednesday</option>
                                            <option value="thursday">Thursday</option>
                                            <option value="friday">Friday</option>
                                            <option value="saturday">Saturday</option>
                                            <option value="sunday">Sunday</option>
                                        </select>
                                        <div class="form-group">
                                            <input class="form-check-input" type="checkbox" value="" id="checkbox3">
                                            <label class="form-check-label text-success" for="checkbox3">Select All</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Category</label>
                                        <select class="form-control select2" name="users[]" id="users_staff" style="width: 100%" multiple>
                                            @foreach($staff_category as $sta_cat)
                                                <option value="{{$sta_cat->id}}">{{$sta_cat->category_type}}</option>
                                            @endforeach
                                        </select>
                                        <div class="form-group">
                                            <input class="form-check-input" type="checkbox" value="" id="checkbox5">
                                            <label class="form-check-label text-success" for="checkbox5">Select All</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Attendance Type</label>
                                        <select class="form-control select2" name="attendance_type" id="attendance_type_multiple_staff" style="width: 100%">
                                            <option value="rfid">RFID</option>
                                            <option value="biometric">Biometric</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">in</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_multiple_staff" name="time_for[]" value="1">
                                            <label class="form-check-label" for="sms_multiple_staff">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_multiple_staff" name="time_for[]" value="1">
                                            <label class="form-check-label" for="email_multiple_staff">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_multiple_staff" name="time_for[]" value="1">
                                            <label class="form-check-label" for="push_multiple_staff">Push</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">out</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_multiple_staff_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="sms_multiple_staff_out">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_multiple_staff_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="email_multiple_staff_out">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_multiple_staff_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="push_multiple_staff_out">Push</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" id="type_multiple_staff" name="type">
                                    <input type="hidden" id="type_id_multiple_staff" name="type_id">
                                    <button type="button" id="something2" class="btn btn-primary checkWeeklyOffMultipleStaff">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="addTimeMultipleClass" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Modal</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime</label>
                                        <input class="form-control timepicker" type="text" name="in_time" id="in_time_multiple_class" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Status</label>
                                        <select class="form-control" name="attendance_status_in_cls" id="attendance_status_in_cls" style="width: 100%">
                                            <option>Select</option>
                                            @foreach($att_cls as $sta)
                                                <option value={{$sta->id}}>{{$sta->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Outtime</label>
                                        <input class="form-control timepicker" type="text" name="out_time" id="out_time_multiple_class" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Status</label>
                                        <select class="form-control" name="attendance_status_out_cls" id="attendance_status_out_cls" style="width: 100%">
                                            <option>Select</option>
                                            @foreach($att_cls as $sta)
                                                <option value={{$sta->id}}>{{$sta->status_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Intime Grace Period</label>
                                        <input class="form-control timepicker" type="text" name="in_time_grace" id="in_time_grace_multiple_class" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Outtime Grace Period</label>
                                        <input class="form-control timepicker" type="text" name="out_time_grace" id="out_time_grace_multiple_class" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Early Leave</label>
                                        <input class="form-control timepicker" type="text" name="early_leave" id="early_leave_multiple_class" value="">
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Day</label>
                                        <select class="form-control select2" name="days[]" id="days_class" style="width: 100%;" multiple>
                                            <option value="monday">Monday</option>
                                            <option value="tuesday">Tuesday</option>
                                            <option value="wednesday">Wednesday</option>
                                            <option value="thursday">Thursday</option>
                                            <option value="friday">Friday</option>
                                            <option value="saturday">Saturday</option>
                                            <option value="sunday">Sunday</option>
                                        </select>
                                        <div class="form-group">
                                            <input class="form-check-input" type="checkbox" value="" id="checkbox1">
                                            <label class="form-check-label text-success" for="checkbox1">Select All</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Select Class</label>
                                        <select class="form-control select2" name="class[]" id="class" style="width: 100%;" multiple>
                                            @foreach($allClass as $key=>$class)
                                                @foreach($sessionClass as $key=>$singleSessClass)
                                                    @if($class->id==$singleSessClass->class_id)
                                                        <option value="{{$class->id}}">{{$class->name}}</option>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        </select>
                                        <div class="form-group">
                                            <input class="form-check-input" type="checkbox" value="" id="checkbox2">
                                            <label class="form-check-label text-success" for="checkbox2">Select All</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-success form-label">Attendance Type</label>
                                        <select class="form-control select2" name="attendance_type" id="attendance_type_multiple_class" style="width: 100%">
                                            <option value="rfid">RFID</option>
                                            <option value="biometric">Biometric</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">in</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_multiple_class" name="time_for[]" value="1">
                                            <label class="form-check-label" for="sms_multiple_class">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_multiple_class" name="time_for[]" value="1">
                                            <label class="form-check-label" for="email_multiple_class">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_multiple_class" name="time_for[]" value="1">
                                            <label class="form-check-label" for="push_multiple_class">Push</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">out</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_multiple_class_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="sms_multiple_class_out">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_multiple_class_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="email_multiple_class_out">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_multiple_class_out" name="time_for[]" value="1">
                                            <label class="form-check-label" for="push_multiple_class_out">Push</label>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" id="type_multiple_class" name="type">
                                    <input type="hidden" id="type_id_multiple_class" name="type_id">
                                    <button type="button" id="something3" class="btn btn-primary checkWeeklyOffMultipleClass">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="addnotification_tea" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Teacher</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form action="{{'save-notification-intime-outtime'}}" method="post">
                              @csrf
                            <div class="modal-body">
                                <div class="row mt-20">
                                    <div class="col-2 text-success">in</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_in" name="sms" value="1">
                                            <label class="form-check-label" for="sms_in">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_in" name="email" value="1">
                                            <label class="form-check-label" for="email_in">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_in" name="push" value="1">
                                            <label class="form-check-label" for="push_in">Push</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">out</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_out1" name="sms_out" value="1">
                                            <label class="form-check-label" for="sms_out1">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_out1" name="email_out" value="1">
                                            <label class="form-check-label" for="email_out1">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_out1" name="push_out" value="1">
                                            <label class="form-check-label" for="push_out1">Push</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="addnotification_sta" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Staff</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form action="{{'save-notification-intime-outtime-staff'}}" method="post">
                              @csrf
                            <div class="modal-body">
                                <div class="row mt-20">
                                    <div class="col-2 text-success">in</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_in1" name="sms" value="1">
                                            <label class="form-check-label" for="sms_in1">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_in1" name="email" value="1">
                                            <label class="form-check-label" for="email_in1">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_in1" name="push" value="1">
                                            <label class="form-check-label" for="push_in1">Push</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">out</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_out2" name="sms_out" value="1">
                                            <label class="form-check-label" for="sms_out2">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_out2" name="email_out" value="1">
                                            <label class="form-check-label" for="email_out2">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_out2" name="push_out" value="1">
                                            <label class="form-check-label" for="push_out2">Push</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="addnotification_cls" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Class</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form action="{{'save-notification-intime-outtime-class'}}" method="post">
                              @csrf
                            <div class="modal-body">
                                <div class="row mt-20">
                                    <div class="col-2 text-success">in</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_in2" name="sms" value="1">
                                            <label class="form-check-label" for="sms_in2">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_in2" name="email" value="1">
                                            <label class="form-check-label" for="email_in2">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_in2" name="push" value="1">
                                            <label class="form-check-label" for="push_in2">Push</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-20">
                                    <div class="col-2 text-success">out</div>
                                    <div class="col-10">
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="sms_out3" name="sms_out" value="1">
                                            <label class="form-check-label" for="sms_out3">SMS</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="email_out3" name="email_out" value="1">
                                            <label class="form-check-label" for="email_out3">Email</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="filled-in chk-col-primary" type="checkbox" id="push_out3" name="push_out" value="1">
                                            <label class="form-check-label" for="push_out3">Push</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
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
    <script src="{{ asset('new_UI/mdtimepicker.js') }}"></script>
<script>
    $(document).ready(function(){
        $('.timepicker').mdtimepicker(); //Initializes the time picker
    });

    $('.checkIntimeOuttime').change(function () {
        var enable   =   false;
        var type     =  $(this).data('type');
        var day     =  $(this).data('day');
        var type_id     =  $(this).data('type_id');
        console.log(day,type,type_id);
        $("#day").val(day);
        $("#type").val(type);
        $("#type_id").val(type_id);
        if ($(this).prop("checked")){
            console.log('checked');
            enable   =   true;
        }
        else {
            console.log('unchecked');
            enable   =   false;
        }

        /*axios({
            method  : 'patch',
            url     : "{{route("save-intime-outtime")}}",
            data  : {
                type    :   type,
                type_id   :   type_id,
                day     :   day,
                enable  :   enable
            },
        })
            .then(function (response) {

            })
            .catch(function (error) {

            });*/
    });

    /*$('.checkIntimeOuttimeMultipleTeacher').click(function () {
        var type    =  $(this).data('type');
        let type_id     =  $(this).data('type_id');
        console.log(type,type_id);

        $("#type_multiple").val(type);
        $("#type_id_multiple").val(type_id);
    });

    $('.checkIntimeOuttimeMultipleStaff').click(function () {
        var type    =  $(this).data('type');
        let type_id     =  $(this).data('type_id');
        console.log(type,type_id);

        $("#type_multiple_staff").val(type);
        $("#type_id_multiple_staff").val(type_id);
    });*/

    $('.checkIntimeOuttimeMultipleClass').click(function () {
        var type    =  $(this).data('type');
        let type_id     =  $(this).data('type_id');
        console.log(type,type_id);

        $("#type_multiple_class").val(type);
    });

   $('.checkWeeklyOff').on('click', function () {
        var enable   =   false;
        var InOutday     =  $("#day").val();
        var InOuttype     =  $("#type").val();
        var InOuttype_id     =  $("#type_id").val();

        var in_time     =  $("#in_time").val();
        var in_time_grace     =  $("#in_time_grace").val();
        var out_time     =  $("#out_time").val();
        var out_time_grace     =  $("#out_time_grace").val();
        var early_leave     =  $("#early_leave").val();
        var attendance_type     =  $("#attendance_type").val();
        var sms     =  $("#sms").is(':checked', function(){
            $("#sms").attr('value', '1');
        });
        var email     =  $("#email").is(':checked', function(){
            $("#email").attr('value', '1');
        });
        var push     =  $("#push").is(':checked', function(){
            $("#push").attr('value', '1');
        });
        var sms_out     =  $("#sms_out").is(':checked', function(){
           $("#sms_out").attr('value', '1');
       });
        var email_out    =  $("#email_out").is(':checked', function(){
           $("#email_out").attr('value', '1');
       });
        var push_out     =  $("#push_out").is(':checked', function(){
           $("#push_out").attr('value', '1');
       });

       console.log(sms, email,push ,InOutday,InOuttype,InOuttype_id,in_time,in_time_grace,out_time,out_time_grace);
        /*if ($(this).prop("checked")){
            console.log('checked');
            enable   =   true;
        }
        else {
            console.log('unchecked');
            enable   =   false;
        }*/

        axios({
            method  : 'patch',
            url     : "{{route("save-intime-outtime")}}",
            data  : {
                type    :   InOuttype,
                type_id   :   InOuttype_id,
                day     :   InOutday,
                enable  :   enable,
                in_time :   in_time,
                in_time_grace :   in_time_grace,
                out_time :   out_time,
                out_time_grace :   out_time_grace,
                early_leave :   early_leave,
                attendance_type :   attendance_type,
                sms :   sms,
                email :   email,
                push :   push,
                sms_out :   sms_out,
                email_out :   email_out,
                push_out :   push_out,
            },
        })
            .then(function (response) {
            })
            .catch(function (error) {

            });
    });

   $('.checkWeeklyOffMultipleTeacher').on('click', function () {
        var enable   =   false;
        var InOutday     =  $("#day_multiple").val();
        var InOuttype     =  $("#type_multiple").val();
        var InOuttype_id     =  $("#type_id_multiple").val();

        var in_time     =  $("#in_time_multiple").val();
        var in_time_grace     =  $("#in_time_grace_multiple").val();
        var out_time     =  $("#out_time_multiple").val();
        var out_time_grace     =  $("#out_time_grace_multiple").val();
        var early_leave     =  $("#early_leave_multiple").val();
        var attendance_type     =  $("#attendance_type_multiple_tea").val();
        var days     =  $("#days").val();
        var users     =  $("#users").val();
        var sms     =  $("#sms_multiple").is(':checked', function(){
           $("#sms_multiple").attr('value', '1');
       });
        var email     =  $("#email_multiple").is(':checked', function(){
           $("#email_multiple").attr('value', '1');
       });
        var push     =  $("#push_multiple").is(':checked', function(){
           $("#push_multiple").attr('value', '1');
       });
        var sms_out     =  $("#sms_multiple_out").is(':checked', function(){
           $("#sms_multiple_out").attr('value', '1');
       });
        var email_out     =  $("#email_multiple_out").is(':checked', function(){
           $("#email_multiple_out").attr('value', '1');
       });
        var push_out     =  $("#push_multiple_out").is(':checked', function(){
           $("#push_multiple_out").attr('value', '1');
       });
        var attendance_status_in     =  $("#attendance_status_in").val();
        var attendance_status_out     =  $("#attendance_status_out").val();

        console.log(InOutday,InOuttype,InOuttype_id,in_time,in_time_grace,out_time,out_time_grace,days);

        axios({
            method  : 'patch',
            url     : "{{route("save-intime-outtime-multiple-teacher")}}",
            data  : {
                type    :   InOuttype,
                type_id   :   InOuttype_id,
                day     :   InOutday,
                enable  :   enable,
                in_time :   in_time,
                in_time_grace :   in_time_grace,
                out_time :   out_time,
                out_time_grace :   out_time_grace,
                early_leave :   early_leave,
                attendance_type :   attendance_type,
                days :   days,
                users :   users,
                sms :   sms,
                email :   email,
                push :   push,
                sms_out :   sms_out,
                email_out :   email_out,
                push_out :   push_out,
                attendance_status_in :   attendance_status_in,
                attendance_status_out :   attendance_status_out,
            },
        })
            .then(function (response) {
            })
            .catch(function (error) {

            });
    });

   $('.checkWeeklyOffMultipleStaff').on('click', function () {
        var enable   =   false;
        var InOutday     =  $("#day_multiple_staff").val();
        var InOuttype     =  $("#type_multiple_staff").val();
        var InOuttype_id     =  $("#type_id_multiple_staff").val();

        var in_time     =  $("#in_time_multiple_staff").val();
        var in_time_grace     =  $("#in_time_grace_multiple_staff").val();
        var out_time     =  $("#out_time_multiple_staff").val();
        var out_time_grace     =  $("#out_time_grace_multiple_staff").val();
        var early_leave     =  $("#early_leave_multiple_staff").val();
       var attendance_type     =  $("#attendance_type_multiple_staff").val();
        var days     =  $("#days_staff").val();
        var users     =  $("#users_staff").val();
       var sms     =  $("#sms_multiple_staff").is(':checked', function(){
           $("#sms_multiple_staff").attr('value', '1');
       });
       var email     =  $("#email_multiple_staff").is(':checked', function(){
           $("#email_multiple_staff").attr('value', '1');
       });
       var push     =  $("#push_multiple_staff").is(':checked', function(){
           $("#push_multiple_staff").attr('value', '1');
       });
       var sms_out     =  $("#sms_multiple_staff_out").is(':checked', function(){
           $("#sms_multiple_staff_out").attr('value', '1');
       });
       var email_out     =  $("#email_multiple_staff_out").is(':checked', function(){
           $("#email_multiple_staff_out").attr('value', '1');
       });
       var push_out     =  $("#push_multiple_staff_out").is(':checked', function(){
           $("#push_multiple_staff_out").attr('value', '1');
       });
       var attendance_status_in     =  $("#attendance_status_in_sta").val();
       var attendance_status_out     =  $("#attendance_status_out_sta").val();

        console.log(InOutday,InOuttype,InOuttype_id,in_time,in_time_grace,out_time,out_time_grace,days);

        axios({
            method  : 'patch',
            url     : "{{route("save-intime-outtime-multiple-staff")}}",
            data  : {
                type    :   InOuttype,
                type_id   :   InOuttype_id,
                day     :   InOutday,
                enable  :   enable,
                in_time :   in_time,
                in_time_grace :   in_time_grace,
                out_time :   out_time,
                out_time_grace :   out_time_grace,
                early_leave :   early_leave,
                attendance_type :   attendance_type,
                days :   days,
                users :   users,
                sms :   sms,
                email :   email,
                push :   push,
                sms_out :   sms_out,
                email_out :   email_out,
                push_out :   push_out,
                attendance_status_in :   attendance_status_in,
                attendance_status_out :   attendance_status_out,
            },
        })
            .then(function (response) {
            })
            .catch(function (error) {

            });
    });

   $('.checkWeeklyOffMultipleClass').on('click', function () {
        var enable   =   false;
        var InOutday     =  $("#day_multiple_class").val();
        var InOuttype     =  $("#type_multiple_class").val();
        var InOuttype_id     =  $("#type_id_multiple_class").val();

        var in_time     =  $("#in_time_multiple_class").val();
        var in_time_grace     =  $("#in_time_grace_multiple_class").val();
        var out_time     =  $("#out_time_multiple_class").val();
        var out_time_grace     =  $("#out_time_grace_multiple_class").val();
        var early_leave     =  $("#early_leave_multiple_class").val();
        var attendance_type     =  $("#attendance_type_multiple_class").val();
        var days     =  $("#days_class").val();
        var cls     =  $("#class").val();
        var sms     =  $("#sms_multiple_class").is(':checked', function(){
           $("#sms_multiple_class").attr('value', '1');
       });
        var email     =  $("#email_multiple_class").is(':checked', function(){
           $("#email_multiple_class").attr('value', '1');
       });
        var push     =  $("#push_multiple_class").is(':checked', function(){
           $("#push_multiple_class").attr('value', '1');
       });
        var sms_out     =  $("#sms_multiple_class_out").is(':checked', function(){
           $("#sms_multiple_class_out").attr('value', '1');
       });
        var email_out     =  $("#email_multiple_class_out").is(':checked', function(){
           $("#email_multiple_class_out").attr('value', '1');
       });
        var push_out     =  $("#push_multiple_class_out").is(':checked', function(){
           $("#push_multiple_class_out").attr('value', '1');
       });
       var attendance_status_in     =  $("#attendance_status_in_cls").val();
       var attendance_status_out     =  $("#attendance_status_out_cls").val();

        console.log(InOutday,InOuttype,InOuttype_id,in_time,in_time_grace,out_time,out_time_grace,days,cls);
        /*if ($(this).prop("checked")){
            console.log('checked');
            enable   =   true;
        }
        else {
            console.log('unchecked');
            enable   =   false;
        }*/

        axios({
            method  : 'patch',
            url     : "{{route("save-intime-outtime-multiple-class")}}",
            data  : {
                type    :   InOuttype,
                type_id   :   InOuttype_id,
                day     :   InOutday,
                enable  :   enable,
                in_time :   in_time,
                in_time_grace :   in_time_grace,
                out_time :   out_time,
                out_time_grace :   out_time_grace,
                early_leave :   early_leave,
                attendance_type :   attendance_type,
                days :   days,
                cls :   cls,
                sms :   sms,
                email :   email,
                push :   push,
                sms_out :   sms_out,
                email_out :   email_out,
                push_out :   push_out,
                attendance_status_in :   attendance_status_in,
                attendance_status_out :   attendance_status_out,
            },
        })
            .then(function (response) {
            })
            .catch(function (error) {

            });
    });

    $('#something').click(function() {
        location.reload();
    });
    $('#something1').click(function() {
        location.reload();
    });
    $('#something2').click(function() {
        location.reload();
    });
    $('#something3').click(function() {
        location.reload();
    });

    $("#days").select2();
    $(document).ready(function() {
        $("#checkbox").click(function(){
            if($("#checkbox").is(':checked') ){ //select all
                $("#days").find('option').prop("selected",true);
                $("#days").trigger('change');
            } else { //deselect all
                $("#days").find('option').prop("selected",false);
                $("#days").trigger('change');
            }
        });
    });

    $("#days_staff").select2();
    $(document).ready(function() {
        $("#checkbox3").click(function(){
            if($("#checkbox3").is(':checked') ){ //select all
                $("#days_staff").find('option').prop("selected",true);
                $("#days_staff").trigger('change');
            } else { //deselect all
                $("#days_staff").find('option').prop("selected",false);
                $("#days_staff").trigger('change');
            }
        });
    });

    $("#days_class").select2();
    $(document).ready(function() {
        $("#checkbox1").click(function(){
            if($("#checkbox1").is(':checked') ){ //select all
                $("#days_class").find('option').prop("selected",true);
                $("#days_class").trigger('change');
            } else { //deselect all
                $("#days_class").find('option').prop("selected",false);
                $("#days_class").trigger('change');
            }
        });
    });

    $("#class").select2();
    $(document).ready(function() {
        $("#checkbox2").click(function(){
            if($("#checkbox2").is(':checked') ){ //select all
                $("#class").find('option').prop("selected",true);
                $("#class").trigger('change');
            } else { //deselect all
                $("#class").find('option').prop("selected",false);
                $("#class").trigger('change');
            }
        });
    });

    $("#users_staff").select2();
    $(document).ready(function() {
        $("#checkbox5").click(function(){
            if($("#checkbox5").is(':checked') ){ //select all
                $("#users_staff").find('option').prop("selected",true);
                $("#users_staff").trigger('change');
            } else { //deselect all
                $("#users_staff").find('option').prop("selected",false);
                $("#users_staff").trigger('change');
            }
        });
    });

    $("#users").select2();
    $(document).ready(function() {
        $("#checkbox4").click(function(){
            if($("#checkbox4").is(':checked') ){ //select all
                $("#users").find('option').prop("selected",true);
                $("#users").trigger('change');
            } else { //deselect all
                $("#users").find('option').prop("selected",false);
                $("#users").trigger('change');
            }
        });
    });

    function retrieveDetails(Id,Day) {
        console.log(Id);
        let IntimeOutId    =   Id;
        var InOutday       =   Day ;
        $.ajax({
            method   : "GET",
            url      : "{{route('retrieve-intime-outtime')}}",
            dataType : "json",
            data: {
                IntimeOutId   : IntimeOutId,
                InOutday     :   InOutday,
                "_token"    : "{{ csrf_token() }}",
            },
            beforeSend: function () {
                console.log("before")
            },
            success: function (response) {
                console.log("success");
                $('#in_time').val(response.in_time);
                $('#in_time_grace').val(response.in_time_grace);
                $('#out_time').val(response.out_time);
                $('#out_time_grace').val(response.out_time_grace);
                $('#early_leave').val(response.early_leave);
                $('#attendance_type').val(response.attendance_type);
                if(response.sms==1){
                    $('#sms').prop('checked',true).change();
                }
                else {
                    $('#sms').prop('checked',false).change();
                }
                if(response.email==1){
                    $('#email').prop('checked',true).change();
                }
                else {
                    $('#email').prop('checked',false).change();
                }
                if(response.push==1){
                    $('#push').prop('checked',true).change();
                }
                else {
                    $('#push').prop('checked',false).change();
                }
                if(response.sms_out==1){
                    $('#sms_out').prop('checked',true).change();
                }
                else {
                    $('#sms_out').prop('checked',false).change();
                }
                if(response.email_out==1){
                    $('#email_out').prop('checked',true).change();
                }
                else {
                    $('#email_out').prop('checked',false).change();
                }
                if(response.push_out==1){
                    $('#push_out').prop('checked',true).change();
                }
                else {
                    $('#push_out').prop('checked',false).change();
                }
                $('#editIntimeOuttime').val(Id);
            },
            error: function () {
                console.log("error")
            }
        })
    }
</script>
@endsection








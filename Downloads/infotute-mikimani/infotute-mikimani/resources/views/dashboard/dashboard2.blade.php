@extends('layouts.UI.master')
@section('title')
    Dashboard
@endsection

@section('custom-css')
    <style>
        .MultiCarousel { float: left; overflow: hidden; padding: 15px; width: 100%;
            /*position:relative;*/
        }
        .MultiCarousel{ Height: inherit;}
        .MultiCarousel .MultiCarousel-inner
        {
            transition: 1s ease all;
            float: left;
            /*transform: translateX(35px)!important;*/
            /*width: 3346.67px!important;*/
        }
        .MultiCarousel .MultiCarousel-inner .item { float: left;}
        .MultiCarousel .MultiCarousel-inner .item > div {
            text-align: left;
            padding: 10px;
            /*margin: 10px;*/
            background: #f1f1f1;
            color: #666;
            border: 1px solid #e2e3e8;
        }
        /*.MultiCarousel .MultiCarousel-inner .item > div { text-align: center; padding:10px; margin:10px; background:#f1f1f1; color:#666;}*/
        .MultiCarousel .leftLst, .MultiCarousel .rightLst { position:absolute; border-radius:50%;top:calc(50% - 20px); }
        .MultiCarousel .leftLst { left:0; }
        .MultiCarousel .rightLst { right:0; }

        .MultiCarousel .leftLst.over, .MultiCarousel .rightLst.over { pointer-events: none; background:#ccc; }
        .lead {
            font-size: 15px;
            font-weight: 600;
            color: #6772e4;
        }
        p{
            margin-bottom: 1px;
        }

        .card-body1 {
            -ms-flex: 1 1 auto;
            /* flex: 1 1 auto; */
            margin: 0;
            /* padding: 1.5rem 1.5rem; */
            position: relative;
            padding-left: 20px;
            padding-right: 20px;
        }

        .date {
            width: 100%;
            text-align: center;
            font-size: 20px;
        }
        .date, .hr, .min, .sec, .colon {
            color: var(--text);
            text-shadow: 0 0 10px var(--shadow-1), 0 0 15px var(--shadow-2), 0 0 20px var(--shadow-2);
        }
        .hr, .min, .sec, .colon {
            width: 18%;
            float: left;
            text-align: center;
            font-size: 35px;
            font-weight: bold;
        }

        .glow
        {
            text-shadow: 1px 1px 6px white;
        }

        .tab-menu-heading {
            padding: 12px;
            border: 1px solid #e3ebf3;
            border-bottom: 0;
        }
        .panel-title>a {
            display: flex;
            padding: 15px;
            text-decoration: none;
        }
        .panel-body-inner {
            padding: 15px 68px 15px 50px;
        }

        .present
        {
            float: right;
            padding: 5px;
            border-radius: 5px;
            font-size: 11px;
            color: white;
        }
    </style>
@endsection

@section('main-content')
    <div class="container-fluid">
        {{--        <div class="page-header">--}}
        {{--        </div>--}}

        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xl-6">
                <div class="card" style="background: #00B4DB;background: -webkit-linear-gradient(to right, #0083B0, #00B4DB);background: linear-gradient(to right, #0083B0, #00B4DB);">
                    <div class="card-body">
                        <div class="float-left hidden-xs d-flex ml-6">
                            @php $type     =   Auth::user()->user_type;    @endphp
                            @php $type_id  =   Auth::user()->user_id;    @endphp
                            @if(($type==="student")||($type==="staff")||($type==="teacher")||($type==="parent"))
                                @php $myDetails    =   \App\Services\MyHelper::singleUserDetail($type_id,$type) @endphp
                                <img src="{{$myDetails['photo']}}" alt="" class="avatar avatar-xxl brround mr-2">
                            @elseif($type==="admin")
                                <img src="assets/images/faces/male/40.jpg" alt="" class="avatar avatar-xxl brround mr-2">
                            @elseif($type==="super_admin")
                                <img src="assets/images/faces/male/40.jpg" alt="" class="avatar avatar-xxl brround mr-2">
                            @endif

                            <div class="align-items-center mt-2" style="margin-left: 28px;color: white;font-size: 20px">
                                {{--<span>Hi, {{$username->username}}</span>--}}
                                <span>Hi, </span>
                                <span>
                                    @if(($type==="student")||($type==="staff")||($type==="teacher")||($type==="parent"))
                                        {{$myDetails['first_name']}} {{$myDetails['last_name']}}
                                    @elseif($type==="admin")
                                        Admin
                                    @elseif($type==="super_admin")
                                        Super Admin
                                    @endif
                                </span>
                                <div style="color: white;font-size: 30px;">Welcome Back!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xl-6">
                <div class="card" style="background: #0F2027;background: -webkit-linear-gradient(to right, #2C5364, #203A43, #0F2027);background: linear-gradient(to right, #2C5364, #203A43, #0F2027);">
                    <div class="card-body">
                        <div class="col-12" style="color: white">
                            <div class="clock">
                                <div class="date glow"></div>
                                <div class="hr glow"></div>
                                <div class="colon glow">:</div>
                                <div class="min glow"></div>
                                <div class="colon glow">:</div>
                                <div class="sec glow"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{--timetable--}}
        @if(\Illuminate\Support\Facades\Auth::user()->user_type != "super_admin")
            <div class="row ">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body1">
                            <div class="MultiCarousel" data-items="1,3,5,6" data-slide="1" id="MultiCarousel"  data-interval="1000">
                                <div class="MultiCarousel-inner">
                                    @if(\Illuminate\Support\Facades\Auth::user()->user_type == "student")
                                        @if(count($timeTable))
                                            @foreach($timeSets as $sets)
                                                @foreach($timeTable as $time)
                                                    @if($sets['break'] == 0)
                                                        @if($sets->id == $time['period_id'])
                                                            @php
                                                                $teacher = \App\Services\MyHelper::getUserDetail('teacher',$time['teacher_id'])
                                                            @endphp
                                                            <div class="item">
                                                                <div class="pad15">
                                                                    <p class="lead">
                                                                        {{$time['period']}}
                                                                        @foreach($attendance as $att)
                                                                            @if($att->period_id == $time['period_id'])
                                                                                <span class="present" style="background: {{$att->status_color}}">{{$att->status_code}}</span>
                                                                            @endif
                                                                        @endforeach
                                                                    </p>
                                                                    <p><span class="tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time['subject']}} ( {{$time['subject_type']}} )">{{$time['subject']}}</span></p>
                                                                    <p><span class="tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$teacher}}">{{$teacher}}</span></p>
                                                                    <p>{{$time['room']}}</p>
                                                                    <p style="color: #00b907"><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($time['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($time['end_time'])->format('g:i A')}}</p>
                                                                </div>
                                                            </div>
                                                            @break
                                                        @endif
                                                    @else
                                                        <div class="item">
                                                            <div class="pad15" style="padding-top: 43px;padding-bottom: 43px;text-align: center;">
                                                                <p class="lead" style="color: red">{{$sets['period_name'] }}</p>
                                                                <p style="color: #00b907"><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($sets['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($sets['end_time'])->format('g:i A')}}</p>
                                                            </div>
                                                        </div>
                                                        @break
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        @endif
                                    @elseif(\Illuminate\Support\Facades\Auth::user()->user_type == "teacher")
                                        @foreach($section as $time)
                                            <div class="item">
                                                <div class="pad15">
                                                    <a href="{{route('period-attendance',[$time->id])}}" style="color: #828282">
                                                        <p class="lead">{{$time->period_name}}</p>
                                                        <p><span class="tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time->subject}}">{{$time->subject}}</span></p>
                                                        <p><span class="tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time->class_code}} ( {{$time->section_code}} )">{{$time->class_code}} ( {{$time->section_code}} )</span></p>
                                                        <p>{{$time->room_number}}</p>
                                                        <p style="color: #00b907"><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($time->start_time)->format('g:i A')}} - {{\Carbon\Carbon::parse($time->end_time)->format('g:i A')}}</p>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <a class="btn  leftLst"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                                <a class="btn  rightLst"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endif

        {{--Events and birthdays--}}
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <p style="font-size: 24px;font-weight: bold;color:#6772e4"><i class="fa fa-bell" aria-hidden="true"></i> Events</p>
                        <div class="table-responsive vscroll h-250" style="height: 174px">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Category</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($allEvents as $event)
                                    @if(\Carbon\Carbon::now()->between(\Carbon\Carbon::parse($event->start_date),\Carbon\Carbon::parse($event->end_date)))
                                        <tr>
                                            <td>
                                                <a href="{{route('events',$event->id)}}"> {{$event->title}} </a>
                                            </td>
                                            <td>{{$event->start_date}}</td>
                                            <td>{{$event->end_date}}</td>
                                            <td>{{$event->category_name}}</td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{--                        </div>--}}
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="">
                            <p style="font-size: 24px;font-weight: bold;color:#6772e4"><i class="fa fa-birthday-cake" aria-hidden="true"></i> Birthdays</p>
                            <div class="table-responsive vscroll h-250">
                                <table class="table card-table table-vcenter text-nowrap">
                                    <thead>
                                    <tr>
                                        <th>Sl no</th>
                                        <th>Name</th>
                                    </tr>
                                    </thead>
                                    <tbody id="birthday">
                                        <tr>
                                            <th></th>
                                            <th>loading</th>
                                        </tr>
                                    {{--@foreach($details as $birthday)
                                        @if($birthday['dob'] == \Carbon\Carbon::now()->format('Y-m-d'))
                                            <tr>
                                                <th>{{$loop->iteration}}</th>
                                                <td>{{$birthday['first_name']}} {{$birthday['last_name']}}</td>
                                            </tr>
                                        @endif
                                    @endforeach--}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-12 col-sm-12">
                <div class="card">
                    {{--                    <div class="card-header">--}}
                    {{--                        <h3 class="card-title">Tabs Style</h3>--}}
                    {{--                    </div>--}}
                    <div class="">
                        <div class="panel panel-primary">
                            <div class=" tab-menu-heading">
                                <div class="tabs-menu1 ">
                                    <!-- Tabs -->
                                    <ul class="nav panel-tabs">
                                        <li class=""><a href="#tab5" class="active" data-toggle="tab">E-Mail</a></li>
                                        <li><a href="#tab6" data-toggle="tab">SMS</a></li>
                                        <li><a href="#tab7" data-toggle="tab">Notification</a></li>
                                        {{--                                        <li><a href="#tab8" data-toggle="tab">Tab 4</a></li>--}}
                                    </ul>
                                </div>
                            </div>
                            <div class="panel-body tabs-menu-body vscroll h-350">
                                <div class="tab-content">
                                    <div class="tab-pane active " id="tab5">
                                        <div class="panel-group"  role="tablist" aria-multiselectable="true">
                                            @foreach($email as $mail)
                                                <div class="panel panel-default mt-2">
                                                    <div class="panel-heading " role="tab" id="headingEmail{{$loop->iteration}}">
                                                        <h4 class="panel-title">
                                                            <a role="button"  aria-expanded="true" aria-controls="collapseEmail{{$loop->iteration}}">
                                                                <div class="float-left hidden-xs d-flex ml-6" style="width: 100%;">
                                                                    <img src="assets/images/faces/male/40.jpg" alt="" data-toggle="collapse" data-parent="#accordion" href="#collapseEmail{{$loop->iteration}}" class="avatar avatar-md brround mr-2">
                                                                    <div class="align-items-center mt-1" style="margin-left: 20px;width: 100%">
                                                                        <div class="col-12">
                                                                            <span style="font-weight: 600" data-toggle="collapse" data-parent="#accordion" href="#collapseEmail{{$loop->iteration}}">
                                                                                {{$mail->subject}}
                                                                            </span>
                                                                            <span style="float: right">
                                                                            <i class="fa fa-reply" aria-hidden="true" onclick="reply({{$mail->id}})" style="font-size: 16px;padding-right: 10px"></i>
                                                                            {{$mail->created_at}}
                                                                        </span>
                                                                            <div style="font-size: 13px;margin-top:5px;color:grey" data-toggle="collapse" data-parent="#accordion" href="#collapseEmail{{$loop->iteration}}">
                                                                                @if($userName->user_type == "super_admin")
                                                                                    to {{$mail->email_to}}
                                                                                @else
                                                                                    from {{$mail->email_from}}
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </h4>
                                                    </div>
                                                    <div id="collapseEmail{{$loop->iteration}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingEmail{{$loop->iteration}}">
                                                        <div class="panel-body-inner">
                                                            {!! $mail->message !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane " id="tab6">
                                        <div class="panel-group"  role="tablist" aria-multiselectable="true">
                                            @foreach($allSms as $sms)
                                                <div class="panel panel-default mt-2">
                                                    <div class="panel-heading " role="tab" id="headingSms{{$loop->iteration}}">
                                                        <h4 class="panel-title">
                                                            <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSms{{$loop->iteration}}" aria-expanded="true" aria-controls="collapseSms{{$loop->iteration}}">
                                                                <div class="float-left hidden-xs d-flex ml-6" style="width: 100%;">
                                                                    <img src="assets/images/faces/male/40.jpg" alt="" class="avatar avatar-md brround mr-2">
                                                                    <div class="align-items-center mt-1" style="margin-left: 20px;width: 100%">
                                                                        <div class="col-12">
                                                                            <span style="font-weight: 600">
                                                                                @if($userName->user_type == "super_admin")
                                                                                    {{$sms->sms_to}}
                                                                                @else
                                                                                    {{$sms->sms_from}}
                                                                                @endif

                                                                            </span>
                                                                            <span style="float: right">{{$sms->created_at }}</span>
                                                                            <div style="font-size: 13px;margin-top:5px;color:grey">
                                                                                {{$sms->message}}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </h4>
                                                    </div>
                                                    <div id="collapseSms{{$loop->iteration}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSms{{$loop->iteration}}">
                                                        <div class="panel-body-inner">
                                                            {{$sms->message}}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane " id="tab7">
                                        <div class="panel-group"  role="tablist" aria-multiselectable="true">
                                            <div class="panel panel-default active">
                                                <div class="panel-heading " role="tab" id="headingTen">
                                                    <h4 class="panel-title">
                                                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTen" aria-expanded="true" aria-controls="collapseTen">
                                                            <div class="float-left hidden-xs d-flex ml-6" style="width: 100%;">
                                                                <img src="assets/images/faces/male/40.jpg" alt="" class="avatar avatar-md brround mr-2">
                                                                <div class="align-items-center mt-1" style="margin-left: 20px;width: 100%">
                                                                    <div class="col-12">
                                                                        <span style="font-weight: 600">	Notification1</span><span style="float: right"> 14-05-2019 12:37 PM</span>
                                                                        <div style="font-size: 13px;margin-top:5px;color:grey">
                                                                            Login Id: parent_user_id11Password : ********
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapseTen" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTen">
                                                    <div class="panel-body-inner">
                                                        Greetings!

                                                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.

                                                        It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.

                                                        Sincerely yours,

                                                        Envato Design Team
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel panel-default mt-2">
                                                <div class="panel-heading" role="tab" id="headingEleven">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                                                            <div class="float-left hidden-xs d-flex ml-6" style="width: 100%;">
                                                                <img src="assets/images/faces/male/40.jpg" alt="" class="avatar avatar-md brround mr-2">
                                                                <div class="align-items-center mt-1" style="margin-left: 20px;width: 100%">
                                                                    <div class="col-12">
                                                                        <span style="font-weight: 600">Notification2</span><span style="float: right"> 14-05-2019 12:37 PM</span>
                                                                        <div style="font-size: 13px;margin-top:5px;color:grey">
                                                                            Hey John, bah kivu decrete epanorthotic unnotched Argyroneta nonius veratrine preimaginary
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapseEleven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingEleven">
                                                    <div class="panel-body-inner">
                                                        Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel panel-default mt-2">
                                                <div class="panel-heading" role="tab" id="heading12">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse12" aria-expanded="false" aria-controls="collapse12">
                                                            <div class="float-left hidden-xs d-flex ml-6" style="width: 100%;">
                                                                <img src="assets/images/faces/male/40.jpg" alt="" class="avatar avatar-md brround mr-2">
                                                                <div class="align-items-center mt-1" style="margin-left: 20px;width: 100%">
                                                                    <div class="col-12">
                                                                        <span style="font-weight: 600">Notification3</span><span style="float: right"> 14-05-2019 12:37 PM</span>
                                                                        <div style="font-size: 13px;margin-top:5px;color:grey">
                                                                            Hey John, bah kivu decrete epanorthotic unnotched Argyroneta nonius veratrine preimaginary
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapse12" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading12">
                                                    <div class="panel-body-inner">
                                                        Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
                                                    </div>
                                                </div>
                                                <div class="panel panel-default mt-2">
                                                    <div class="panel-heading" role="tab" id="heading13">
                                                        <h4 class="panel-title">
                                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse13" aria-expanded="false" aria-controls="collapse13">
                                                                <div class="float-left hidden-xs d-flex ml-6" style="width: 100%;">
                                                                    <img src="assets/images/faces/male/40.jpg" alt="" class="avatar avatar-md brround mr-2">
                                                                    <div class="align-items-center mt-1" style="margin-left: 20px;width: 100%">
                                                                        <div class="col-12">
                                                                            <span style="font-weight: 600">Notification4</span><span style="float: right"> 14-05-2019 12:37 PM</span>
                                                                            <div style="font-size: 13px;margin-top:5px;color:grey">
                                                                                Hey John, bah kivu decrete epanorthotic unnotched Argyroneta nonius veratrine preimaginary
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </h4>
                                                    </div>
                                                    <div id="collapse13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading13">
                                                        <div class="panel-body-inner">
                                                            Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
    <script>
        function reply(id)
        {
            // console.log(id);
            window.location.href = "{{route('get-reply-page')}}"+"/"+id;
        }

        $(document).ready(function (){

            axios({
                method  : 'get',
                url     : "get-informative-dashboard-detail",
                params  : {
                },
            })
                .then(function (response) {
                    $('#birthday').empty();
                    //sconsole.log(response.data);
                    let myData  =   response.data;
                    $.each(myData.users, function (index, myObj) {
                        $('#birthday').append(
                            '<tr>'+
                            '<th>'+ ++index+'</th>'+
                            '<th>'+myObj.first_name+ ' ' +myObj.last_name+'</th>'+
                            '</tr>'
                        );
                    });

                })
                .catch(function (error) {

                });

            var itemsMainDiv = ('.MultiCarousel');
            var itemsDiv = ('.MultiCarousel-inner');
            var itemWidth = "";

            $('.leftLst, .rightLst').click(function () {
                var condition = $(this).hasClass("leftLst");
                if (condition)
                    click(0, this);
                else
                    click(1, this)
            });

            ResCarouselSize();

            $(window).resize(function () {
                ResCarouselSize();
            });

            //this function define the size of the items
            function ResCarouselSize() {
                var incno = 0;
                var dataItems = ("data-items");
                var itemClass = ('.item');
                var id = 0;
                var btnParentSb = '';
                var itemsSplit = '';
                var sampwidth = $(itemsMainDiv).width();
                var bodyWidth = $('body').width();
                $(itemsDiv).each(function () {
                    id = id + 1;
                    var itemNumbers = $(this).find(itemClass).length;
                    btnParentSb = $(this).parent().attr(dataItems);
                    itemsSplit = btnParentSb.split(',');
                    $(this).parent().attr("id", "MultiCarousel" + id);


                    if (bodyWidth >= 1200) {
                        incno = itemsSplit[3];
                        itemWidth = sampwidth / incno;
                    }
                    else if (bodyWidth >= 992) {
                        incno = itemsSplit[2];
                        itemWidth = sampwidth / incno;
                    }
                    else if (bodyWidth >= 768) {
                        incno = itemsSplit[1];
                        itemWidth = sampwidth / incno;
                    }
                    else {
                        incno = itemsSplit[0];
                        itemWidth = sampwidth / incno;
                    }
                    $(this).css({ 'transform': 'translateX(0px)', 'width': itemWidth * itemNumbers });
                    $(this).find(itemClass).each(function () {
                        $(this).outerWidth(itemWidth);
                    });

                    $(".leftLst").addClass("over");
                    $(".rightLst").removeClass("over");

                });
            }


            //this function used to move the items
            function ResCarousel(e, el, s) {
                var leftBtn = ('.leftLst');
                var rightBtn = ('.rightLst');
                var translateXval = '';
                var divStyle = $(el + ' ' + itemsDiv).css('transform');
                var values = divStyle.match(/-?[\d\.]+/g);
                var xds = Math.abs(values[4]);
                if (e == 0) {
                    translateXval = parseInt(xds) - parseInt(itemWidth * s);
                    $(el + ' ' + rightBtn).removeClass("over");

                    if (translateXval <= itemWidth / 2) {
                        translateXval = 0;
                        $(el + ' ' + leftBtn).addClass("over");
                    }
                }
                else if (e == 1) {
                    var itemsCondition = $(el).find(itemsDiv).width() - $(el).width();
                    translateXval = parseInt(xds) + parseInt(itemWidth * s);
                    $(el + ' ' + leftBtn).removeClass("over");

                    if (translateXval >= itemsCondition - itemWidth / 2) {
                        translateXval = itemsCondition;
                        $(el + ' ' + rightBtn).addClass("over");
                    }
                }
                $(el + ' ' + itemsDiv).css('transform', 'translateX(' + -translateXval + 'px)');
            }

            //It is used to get some elements from btn
            function click(ell, ee) {
                var Parent = "#" + $(ee).parent().attr("id");
                var slide = $(Parent).attr("data-slide");
                ResCarousel(ell, Parent, slide);
            }

        });

        // execute function clock()
        clock();

        // execute function clock() every 1 second
        // 1000 milliseconds = 1 second
        setInterval( clock, 1000 );

        function clock() {

            // a crete date object
            var d = new Date();

            // get year
            var year = d.getFullYear().toString().padStart(2, '0');

            // get month - from 0 to 11
            var month = ( d.getMonth() + 1 ).toString().padStart(2, '0');

            // get day of the month - from 1 to 31
            var day = d.getDate().toString().padStart(2, '0');

            // get day of the week - from 0 to 6
            // get name of the weekday, 0 = Sunday, 1 = Monday, 2 = Tuesday, ...
            switch ( d.getDay() ) {
                case 1:
                    var weekDay = 'MON'; break;
                case 2:
                    var weekDay = 'TUE'; break;
                case 3:
                    var weekDay = 'WED'; break;
                case 4:
                    var weekDay = 'THU'; break;
                case 5:
                    var weekDay = 'FRI'; break;
                case 6:
                    var weekDay = 'SAT'; break;
                case 0:
                    var weekDay = 'SUN'; break;
            }

            // add leading zero
            var hr = d.getHours().toString().padStart(2, '0');

            var ampm = hr >= 12 ? 'pm' : 'am';
            hr = hr % 12;
            hr = hr ? hr : 12; // the hour '0' should be '12'

            var min = d.getMinutes().toString().padStart(2, '0');
            var sec = d.getSeconds().toString().padStart(2, '0');

            // set content of date
            document.querySelector('.date').innerHTML =  weekDay + ' ' + day + '-' + month + '-' +year ;

            // set content of hour
            document.querySelector('.hr').innerHTML = hr;

            // set content of minute
            document.querySelector('.min').innerHTML = min;

            // set content of second
            document.querySelector('.sec').innerHTML = ampm;
        }

    </script>
@endsection



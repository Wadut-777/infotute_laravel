<!DOCTYPE html>
<html>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<body>
<div class="app-header header py-1 d-flex">
    <div class="container">
        <div class="d-flex">
            <a class="header-brand" href="{{route('dashboard')}}">
{{--                <img src="./storage/Settings/OrganizationProfile/{{Session::get('acc_school')->inst_logo}}" style="width: 63px;" class="header-brand-img d-none d-sm-block" alt="School logo">--}}

                <img @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 63px;" class="header-brand-img d-none d-sm-block" alt="School logo">
            </a>
            <a id="horizontal-navtoggle" class="animated-arrow"><span></span></a>
            {{--<div class="d-none d-lg-block horizontal">
                <ul class="nav">
                    <li class="">
                        <div class="dropdown d-none d-md-flex">
--}}{{--                            <a href="#" class="d-flex nav-link pr-0 mt-3 country-flag1" data-toggle="dropdown">--}}{{--
--}}{{--                                <span><img src="{{URL::asset('assets/images/us_flag.jpg')}}" alt="img" class="avatar country-Flag mr-2 align-self-center"></span>--}}{{--
--}}{{--                                <div>--}}{{--
--}}{{--                                    <strong class="text-dark mr-3 mt-0">English</strong>--}}{{--
--}}{{--                                </div>--}}{{--
--}}{{--                            </a>--}}{{--
--}}{{--                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">--}}{{--
--}}{{--                                <a href="#" class="dropdown-item d-flex pb-3">--}}{{--
--}}{{--                                    <span class=" mr-3 align-self-center"><img src="{{URL::asset('assets/images/french_flag.jpg')}}" alt="img" class="avatar Flag"></span>--}}{{--
--}}{{--                                     <div>--}}{{--
--}}{{--                                        <strong>French</strong>--}}{{--
--}}{{--                                    </div>--}}{{--
--}}{{--                                </a>--}}{{--
--}}{{--                                <a href="#" class="dropdown-item d-flex pb-3">--}}{{--
--}}{{--                                    <span class= "mr-3 align-self-center"><img src="{{URL::asset('assets/images/germany_flag.jpg')}}" alt="img" class="avatar Flag"></span>--}}{{--
--}}{{--                                    <div>--}}{{--
--}}{{--                                        <strong>Germany</strong>--}}{{--
--}}{{--                                    </div>--}}{{--
--}}{{--                                </a>--}}{{--
--}}{{--                                <a href="#" class="dropdown-item d-flex pb-3">--}}{{--
--}}{{--                                    <span class="mr-3 align-self-center"><img src="{{URL::asset('assets/images/italy_flag.jpg')}}" alt="img" class="avatar Flag"></span>--}}{{--
--}}{{--                                    <div>--}}{{--
--}}{{--                                        <strong>Italy</strong>--}}{{--
--}}{{--                                    </div>--}}{{--
--}}{{--                                </a>--}}{{--
--}}{{--                                <a href="#" class="dropdown-item d-flex pb-3">--}}{{--
--}}{{--                                    <span class="mr-3 align-self-center"><img src="{{URL::asset('assets/images/russia_flag.jpg')}}" alt="img" class="avatar Flag"></span>--}}{{--
--}}{{--                                    <div>--}}{{--
--}}{{--                                        <strong>Russia</strong>--}}{{--
--}}{{--                                    </div>--}}{{--
--}}{{--                                </a>--}}{{--
--}}{{--                                <a href="#" class="dropdown-item d-flex pb-3">--}}{{--
--}}{{--                                    <span class="mr-3 align-self-center"><img src="{{URL::asset('assets/images/spain_flag.jpg')}}" alt="img" class="avatar Flag"></span>--}}{{--
--}}{{--                                    <div>--}}{{--
--}}{{--                                        <strong>Spain</strong>--}}{{--
--}}{{--                                    </div>--}}{{--
--}}{{--                                </a>--}}{{--
--}}{{--                            </div>--}}{{--
                        </div>
                    </li>

                    <li class="">
                        <div class="dropdown d-none d-md-flex border-right">
                            <a class="nav-link icon" data-toggle="dropdown" aria-expanded="false">
                                <i class="fe fe-mail floating"></i>
                                <span class=" nav-unread badge badge-warning  badge-pill">2</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                <a href="#" class="dropdown-item text-center">2 New Messages</a>
                                <div class="dropdown-divider"></div>
                                <a href="#" class="dropdown-item d-flex pb-3">
                                    <span class="avatar brround mr-3 align-self-center"><img src="{{URL::asset('assets/images/faces/male/41.jpg')}}" class="avatar brround " alt="user-img"></span>
                                    <div>
                                        <strong>Madeleine</strong> Hey! there I' am available....
                                        <div class="small text-muted">3 hours ago</div>
                                    </div>
                                </a>
                                <a href="#" class="dropdown-item d-flex pb-3">
                                    <span class="avatar brround mr-3 align-self-center"><img src="{{URL::asset('assets/images/faces/female/1.jpg')}}"  class="avatar brround " alt="user-img"></span>
                                    <div>
                                        <strong>Anthony</strong> New product Launching...
                                        <div class="small text-muted">5  hour ago</div>
                                    </div>
                                </a>
                                <a href="#" class="dropdown-item d-flex pb-3">
                                    <span class="avatar brround mr-3 align-self-center"><img src="{{URL::asset('assets/images/faces/female/18.jpg')}}"  class="avatar brround " alt="user-img"></span>
                                    <div>
                                        <strong>Olivia</strong> New Schedule Realease......
                                        <div class="small text-muted">45 mintues ago</div>
                                    </div>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="#" class="dropdown-item text-center">See all Messages</a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>--}}
            <div class="d-flex order-lg-2 ml-auto" style="width: 40%;">
                @if(\Illuminate\Support\Facades\Auth::user())
                    @include('layouts.UI.navbar')
                    @include('layouts.UI.menu_ui')
                @endif
                <span class="text-nowrap" style="font-weight: bolder;color: red;margin-top: 3.5%;margin-left: 2%; text-align:center;">

{{--               {{\App\models\AcademicProcess\AcademicSession::findOrFail(Session::get('acc_session'))->session_name}}--}}
                </span>
            </div>


            <div class="d-flex order-lg-2 ml-auto">
                {{-- //TODO search will be needed in future--}}
                {{--<form class="form-inline mr-auto">
                    <div class="search-element">
                        <input class="form-control" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </form>--}}
                {{--//TODO search will be needed in future--}}

                <style>
                    @media screen and (max-width: 1280px){
                        span.wrap {
                            white-space:nowrap;
                        }
                    }
                </style>

                <div class="d-flex flex-row d-none d-xl-flex d-xxl-flex">
                    <div class="d-flex flex-column mx-4 text-end">
                        <div class="mt-3">
                            <h6 class="month">July</h6>
                        </div>
                        <div>
                            <h6 class="year">2021</h6>
                        </div>
                    </div>
                    <div class="m-auto">
                        <h3 class="day_number">27</h3>
                    </div>
                    <div class="m-auto mx-2">
                        <h3 class="text-mute">|</h3>
                    </div>
                    <div class="m-auto d-flex flex-row justify-content-center">
                        <div class="" id="weather_icon"><img class="wicon" src="" alt="Weather icon"></div>
                        <div>
                            <h3 class="temp">42 </h3>
                        </div>
                    </div>
                    <div class="d-flex flex-column mx-4">
                        <div class="mt-3">
                            <h6 class="country">India</h6>
                        </div>
                        <div>
                            <h6 class="time">3:04 pm</h6>
                        </div>
                    </div>
                </div>

                <div class="dropdown d-none d-md-flex " >
                    <a  class="nav-link icon full-screen-link">
                        <i class="mdi mdi-arrow-expand-all"  id="fullscreen-button"></i>
                    </a>
                </div>
                @auth
                    <div class="dropdown d-none d-md-flex">
                        <a class="nav-link icon" data-toggle="dropdown">
                            <i class="mdi mdi-bell-outline "></i>
                            <span class="nav-unread bg-success"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                            {{--@foreach (Auth::user()->unreadNotifications as $notification)
                                <div class="media">
                                    <div class="item-img bg-skyblue author-online">
                                        <img src="{{ URL::asset('/static1/images/figure/student11.png')}}" alt="img">
                                    </div>
                                    <div class="media-body space-sm">
                                        <div class="item-title">
                                            <div class="row">
                                                <div class="col-md-4 col-sm-4">
                                                    @if($notification->data['type']=="Visitor")
                                                        <a href="{{route('my-visitor',[auth()->user()->user_id,auth()->user()->user_type])}}">
                                                            @elseif($notification->data['type']=="Postal")
                                                                <a href="{{route('my-postal',[auth()->user()->user_id,auth()->user()->user_type])}}">
                                                                    @else
                                                                        <a >
                                                                            @endif
                                                                            <span onclick="readAtNotification('{{$notification->id}}')" class="item-name">{{$notification->data['type']}}</span>
                                                                        </a>
                                                </div>
                                                <div class="col-md-8 col-sm-8">
                                                    <span class="item-time" style="text-align: right">{{\Carbon\Carbon::parse($notification->created_at)->format('H:i d-m-Y')}}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <p>{{$notification->data['message']}}</p>
                                    </div>
                                </div>
                            @endforeach--}}
                            @foreach (Auth::user()->unreadNotifications as $notification)
                                <a href="#" class="dropdown-item d-flex pb-3">
                                    <div class="notifyimg">
                                        <i class="fa fa-thumbs-o-up"></i>
                                    </div>
                                    <div>
                                        <strong>{{$notification->data['message']}}</strong>
                                        <div class="small text-muted"><span class="item-time" style="text-align: right">{{\Carbon\Carbon::parse($notification->created_at)->format('H:i d-m-Y')}}</span></div>
                                        <div class="small text-muted">
                                            @if($notification->data['type']=="Visitor")
                                                <a href="{{route('my-visitor',[auth()->user()->user_id,auth()->user()->user_type])}}">
                                                    @elseif($notification->data['type']=="Postal")
                                                        <a href="{{route('my-postal',[auth()->user()->user_id,auth()->user()->user_type])}}">
                                                            @else
                                                                <a >
                                                                    @endif
                                                                    <span onclick="readAtNotification('{{$notification->id}}')" class="item-name">{{$notification->data['type']}}</span>
                                                                </a>
                                        </div>
                                    </div>
                                </a>
                            @endforeach

                            <a href="#" class="dropdown-item d-flex pb-3">
                                <div class="notifyimg">
                                    <i class="fa fa-thumbs-o-up"></i>
                                </div>
                                <div>
                                    <strong>aaaaa</strong>
                                    <div class="small text-muted">
                                    </div>
                                    <div class="small text-muted">

                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="{{route('all-notificaions')}}" class="dropdown-item text-center">View all Notification</a>
                        </div>
                    </div>
                @endauth
{{--                <div class="dropdown d-none d-md-flex">--}}
{{--                    <a class="nav-link icon" data-toggle="dropdown">--}}
{{--                        <i class="fe fe-grid floating"></i>--}}
{{--                    </a>--}}
{{--                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow p-0">--}}
{{--                        <ul class="drop-icon-wrap p-0 m-0">--}}
{{--                            <li>--}}
{{--                                <a href="email.html" class="drop-icon-item">--}}
{{--                                    <i class="fe fe-mail"></i>--}}
{{--                                    <span class="block"> E-mail</span>--}}
{{--                                </a>--}}
{{--                            </li>--}}
{{--                            <li>--}}
{{--                                <a href="calendar2.html" class="drop-icon-item">--}}
{{--                                    <i class="fe fe-calendar"></i>--}}
{{--                                    <span class="block">calendar</span>--}}
{{--                                </a>--}}
{{--                            </li>--}}
{{--                            <li>--}}
{{--                                <a href="maps.html" class="drop-icon-item">--}}
{{--                                    <i class="fe fe-map-pin"></i>--}}
{{--                                    <span class="block">map</span>--}}
{{--                                </a>--}}
{{--                            </li>--}}
{{--                            <li>--}}
{{--                                <a href="cart.html" class="drop-icon-item">--}}
{{--                                    <i class="fe fe-shopping-cart"></i>--}}
{{--                                    <span class="block">Cart</span>--}}
{{--                                </a>--}}
{{--                            </li>--}}
{{--                            <li>--}}
{{--                                <a href="chat.html" class="drop-icon-item">--}}
{{--                                    <i class="fe fe-message-square"></i>--}}
{{--                                    <span class="block">chat</span>--}}
{{--                                </a>--}}
{{--                            </li>--}}
{{--                            <li>--}}
{{--                                <a href="profile.html" class="drop-icon-item">--}}
{{--                                    <i class="fe fe-phone-outgoing"></i>--}}
{{--                                    <span class="block">contact</span>--}}
{{--                                </a>--}}
{{--                            </li>--}}
{{--                        </ul>--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="dropdown">
                    @auth
                        @php $type     =   Auth::user()->user_type;    @endphp
                        @php $type_id  =   Auth::user()->user_id;    @endphp
                        @if(($type==="student")||($type==="staff")||($type==="teacher"))
                            @php $myDetails    =   \App\Services\MyHelper::singleUserDetail($type_id,$type) @endphp
                            <a href="#" class="nav-link pr-0 leading-none" data-toggle="dropdown">
                                <span class="avatar avatar-md brround"><img src="{{$myDetails['photo']}}" alt="Profile-img" class="avatar avatar-md brround"></span>
                            </a>
                        @elseif($type==="admin")
                            <a href="#" class="nav-link pr-0 leading-none" data-toggle="dropdown">
                                <span class="avatar avatar-md brround"><img src="{{URL::asset('assets/images/faces/male/40.jpg')}}" alt="Profile-img" class="avatar avatar-md brround"></span>
                            </a>
                        @elseif($type==="parent")
                            <a href="#" class="nav-link pr-0 leading-none" data-toggle="dropdown">
                                <span class="avatar avatar-md brround"><img src="{{URL::asset('assets/images/faces/male/40.jpg')}}" alt="Profile-img" class="avatar avatar-md brround"></span>
                            </a>
                        @elseif($type==="super_admin")
                            <a href="#" class="nav-link pr-0 leading-none" data-toggle="dropdown">
                                <span class="avatar avatar-md brround"><img src="{{URL::asset('assets/infotute/infotute_logo.png')}}" alt="Profile-img" class="avatar avatar-md brround"></span>
                            </a>
                        @endif
                    @endauth

                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow ">
                        <div class="text-center">

                            @guest
                                <h5 class="item-title">Welcome</h5>
                                <span>guest</span>
                            @else
                                <h5 class="item-title">Welcome</h5>
                                <span>
                                    @php $type     =   \Illuminate\Support\Facades\Auth::user()->user_type;    @endphp
                                    @php $type_id  =   Auth::user()->user_id;    @endphp
                                    @if(($type==="student")||($type==="staff")||($type==="teacher")||($type==="parent"))
                                        {{\App\Services\MyHelper::getUserDetail($type,$type_id)}}
                                    @elseif($type==="admin")
                                        Admin
                                    @elseif($type==="super_admin")
                                        Super Admin
                                    @endif
                                </span>
                            @endguest

                            <div class="dropdown-divider"></div>
                        </div>
                        @auth
                            <a class="dropdown-item" href="#">
                                <i class="dropdown-icon mdi mdi-account-outline "></i> Profile
                            </a>
                            @can('roles-permissions-read')
                                <a class="dropdown-item" href="{{route('organization-settings')}}">
                                    <i class="dropdown-icon  mdi mdi-settings"></i>
                                    Institute Settings
                                </a>
                            @endcan
                            @can('roles-permissions-read')
                                <a class="dropdown-item" href="{{route('roles-permissions')}}">
                                    <i class="dropdown-icon  mdi mdi-settings"></i>
                                    Roles & Permissions
                                </a>
                            @endcan
                            <a class="dropdown-item" href="#">
                                <span class="float-right"><span class="badge badge-primary">6</span></span>
                                <i class="dropdown-icon mdi  mdi-message-outline"></i> Inbox
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="dropdown-icon mdi mdi-comment-check-outline"></i> Message
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{route('change_academic_session')}}">
                                <i class="dropdown-icon mdi mdi-compass-outline"></i>Change Academic Session
                            </a>

                            <a class="dropdown-item" href="{{route("change-password-get")}}">
                                <i class="dropdown-icon mdi mdi-compass-outline"></i> Change Password
                            </a>

                            <a class="dropdown-item" href="{{ route('logout') }}">
                                <i class="dropdown-icon mdi mdi-compass-outline"></i> Logout
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>

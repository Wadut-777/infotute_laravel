<!-- Created and Maintained by Abinash Talukdar -->
<!doctype html>
<html class="no-js" lang="">
    @include('layouts.head')

    <body>
        @include('layouts.UI.menu')
        <!-- Preloader Start Here -->
        <div id="preloader"></div>
        <!-- Preloader End Here -->

        <div id="wrapper" class="wrapper bg-ash sidebar-collapsed">
            <!-- Header Menu Area Start Here -->
            <div class="navbar navbar-expand-md header-menu-one bg-light navbar-fixed-top">
                <div class="nav-bar-header-one">
                    <div class="header-logo">
                        <a href="{{route('demo-dept')}}">
                            {{--<img src="{{ URL::asset('/static1/images/logo.png')}}" alt="logo">--}}
                        </a>
                    </div>
                    <div class="toggle-button sidebar-toggle">
                        <button type="button" class="item-link">
                            <span class="btn-icon-wrap">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>
                    </div>
                </div>
                <div class="d-md-none mobile-nav-bar">
                    <button class="navbar-toggler pulse-animation" type="button" data-toggle="collapse" data-target="#mobile-navbar" aria-expanded="false">
                        <i class="far fa-arrow-alt-circle-down"></i>
                    </button>
                    <button type="button" class="navbar-toggler sidebar-toggle-mobile">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                <div class="header-main-menu collapse navbar-collapse" id="mobile-navbar">
                    <ul class="navbar-nav">
                        <li class="navbar-item header-search-bar">
                            <div class="input-group stylish-input-group">
                                        <span class="input-group-addon">
                                            <button type="submit">
                                                <span class="flaticon-search" aria-hidden="true"></span>
                                            </button>
                                        </span>
                                <input type="text" class="form-control" placeholder="Find Something . . .">
                            </div>
                        </li>
                    </ul>
                    <ul class="navbar-nav">

                        <li class="navbar-item dropdown header-admin">
                            <a class="navbar-nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                               aria-expanded="false">
                                <div class="admin-title">
                                    @guest
                                        <h5 class="item-title">Welcome</h5>
                                        <span>guest</span>
                                    @else
                                        <h5 class="item-title">Welcome</h5>
                                        <span>
                                            @if(\Illuminate\Support\Facades\Auth::user()->user_type==="student")
                                                {{\App\Services\MyHelper::getUserDetail('student',Auth::user()->user_id)}}
                                            @elseif(\Illuminate\Support\Facades\Auth::user()->user_type==="staff")
                                                {{\App\Services\MyHelper::getUserDetail('staff',Auth::user()->user_id)}}
                                            @elseif(\Illuminate\Support\Facades\Auth::user()->user_type==="teacher")
                                                {{\App\Services\MyHelper::getUserDetail('teacher',Auth::user()->user_id)}}
                                            @elseif(\Illuminate\Support\Facades\Auth::user()->user_type==="parent")
                                                {{\App\Services\MyHelper::getUserDetail('parent',Auth::user()->user_id)}}
                                            @elseif(\Illuminate\Support\Facades\Auth::user()->user_type==="admin")
                                                Admin
                                            @elseif(\Illuminate\Support\Facades\Auth::user()->user_type==="super_admin")
                                                Super Admin
                                            @endif
                                        </span>
                                        {{--<span>
                                            @role('admin')
                                                Admin role
                                            @endrole
                                            @role('super_admin')
                                                Super Admin role
                                            @endrole
                                            @role('parent')
                                                Parent Role
                                            @endrole
                                            @role('student')
                                                Student Role
                                            @endrole
                                            @role('teacher')
                                                Teacher Role
                                            @endrole
                                        </span>--}}
                                    @endguest

                                </div>
                                <div class="admin-img">
                                    <img src="{{ URL::asset('/static1/images/figure/admin.jpg')}}" alt="Admin">
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="item-header">
                                    <h6 class="item-title">Steven Zone</h6>
                                </div>
                                <div class="item-content">
                                    <ul class="settings-list">
                                        <li><a href="#"><i class="flaticon-user"></i>My Profile</a></li>
                                        <li><a href="#"><i class="flaticon-list"></i>Task</a></li>
                                        <li><a href="#"><i class="flaticon-chat-comment-oval-speech-bubble-with-text-lines"></i>Message</a></li>
                                        <li><a href="#"><i class="flaticon-gear-loading"></i>Account Settings</a></li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('logout') }}"
                                               onclick="event.preventDefault();
                                                    document.getElementById('logout-form').submit();">
                                                <i class="flaticon-turn-off">{{ __('Logout') }}</i>
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>

                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li class="navbar-item dropdown header-message">
                            <a class="navbar-nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                               aria-expanded="false">
                                <i class="far fa-envelope"></i>
                                <div class="item-title d-md-none text-16 mg-l-10">Message</div>
                                <span>5</span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="item-header">
                                    <h6 class="item-title">05 Message</h6>
                                </div>
                                <div class="item-content">
                                    <div class="media">
                                        <div class="item-img bg-skyblue author-online">
                                            <img src="{{ URL::asset('/static1/images/figure/student11.png')}}" alt="img">
                                        </div>
                                        <div class="media-body space-sm">
                                            <div class="item-title">
                                                <a href="#">
                                                    <span class="item-name">Maria Zaman</span>
                                                    <span class="item-time">18:30</span>
                                                </a>
                                            </div>
                                            <p>What is the reason of buy this item.
                                                Is it usefull for me.....</p>
                                        </div>
                                    </div>
                                    <div class="media">
                                        <div class="item-img bg-yellow author-online">
                                            <img src="{{ URL::asset('/static1/images/figure/student12.png')}}" alt="img">
                                        </div>
                                        <div class="media-body space-sm">
                                            <div class="item-title">
                                                <a href="#">
                                                    <span class="item-name">Benny Roy</span>
                                                    <span class="item-time">10:35</span>
                                                </a>
                                            </div>
                                            <p>What is the reason of buy this item.
                                                Is it usefull for me.....</p>
                                        </div>
                                    </div>
                                    <div class="media">
                                        <div class="item-img bg-pink">
                                            <img src="{{ URL::asset('/static1/images/figure/student13.png')}}" alt="img">
                                        </div>
                                        <div class="media-body space-sm">
                                            <div class="item-title">
                                                <a href="#">
                                                    <span class="item-name">Steven</span>
                                                    <span class="item-time">02:35</span>
                                                </a>
                                            </div>
                                            <p>What is the reason of buy this item.
                                                Is it usefull for me.....</p>
                                        </div>
                                    </div>
                                    <div class="media">
                                        <div class="item-img bg-violet-blue">
                                            <img src="{{ URL::asset('/static1/images/figure/student11.png')}}" alt="img">
                                        </div>
                                        <div class="media-body space-sm">
                                            <div class="item-title">
                                                <a href="#">
                                                    <span class="item-name">Joshep Joe</span>
                                                    <span class="item-time">12:35</span>
                                                </a>
                                            </div>
                                            <p>What is the reason of buy this item.
                                                Is it usefull for me.....</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="navbar-item dropdown header-notification">
                            <a class="navbar-nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                               aria-expanded="false">
                                <i class="far fa-bell"></i>
                                <div class="item-title d-md-none text-16 mg-l-10">Notification</div>
                                @php $tot = Auth::user()->unreadNotifications->count()  @endphp
                                @if($tot>0)
                                    <span id="unreadCount">{{$tot}}</span>
                                @endif
                            </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="item-header">
                                    <h6 class="item-title">Notification(s)</h6>
                                </div>

                                <div class="item-content" id="notificationDiv">
                                    @foreach (Auth::user()->unreadNotifications as $notification)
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
                                    @endforeach

                                </div>
                                <div class="" align="right" style="margin-right: 10%;margin-bottom: 3%">
                                    <a href="{{route('all-notificaions')}}" >...more</a>
                                </div>
                            </div>
                        </li>

                        <li class="navbar-item dropdown header-language">
                            <a class="navbar-nav-link dropdown-toggle" href="#" role="button"
                               data-toggle="dropdown" aria-expanded="false"><i class="fas fa-globe-americas"></i>EN</a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#">English</a>
                                <a class="dropdown-item" href="#">Spanish</a>
                                <a class="dropdown-item" href="#">Franchis</a>
                                <a class="dropdown-item" href="#">Chiness</a>
                            </div>
                        </li>
                        @can('roles-permissions-read')
                            <li>
                                <a href="{{route('roles-permissions')}}">
                                    <i class="fa fa-cog" aria-hidden="true" style="color: #0000ff"></i>
                                </a>
                            </li>
                        @endcan
                        @guest
                            <li><a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a></li>
                            <li><a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a></li>
                        @else
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                   document.getElementById('logout-form-2').submit();">
                                    {{ __('Logout') }}
                                </a>
                                <form id="logout-form-2" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        @endguest

                    </ul>
                </div>
            </div>
            <!-- Header Menu Area End Here -->
            <!-- Page Area Start Here -->
            <div class="dashboard-page-one">
                <!-- Sidebar Area Start Here -->
                <!-- Sidebar Area End Here -->
                <div class="dashboard-content-one">
                    @yield("main-content")

                </div>
            </div>
            <!-- Page Area End Here -->
        </div>

        @include('layouts.script')

        @yield("custom-script")
    </body>
</html>
<!-- Created and Maintained by Abinash Talukdar -->

<style>


    /*.container {width: 960px; margin: 0 auto; overflow: hidden;}*/

    .clock {/*width:800px; margin:0 auto; padding:30px; border:1px solid #333;*/font-size: 19px; color:blue; }

    #header_Date { /*font-family:'BebasNeueRegular', Arial, Helvetica, sans-serif;*/ font-family: 'Brush Script MT', cursive;  font-size:15px; text-align:center; /*text-shadow:0 0 5px #00c6ff;*/ }

    ul li {  font-size:1em; /*text-align:center;*/ font-family:'BebasNeueRegular', Arial, Helvetica, sans-serif; /*text-shadow:0 0 5px #00c6ff;*/ }

    /*#point { position:relative; -moz-animation:mymove 1s ease infinite; -webkit-animation:mymove 1s ease infinite; padding-left:10px; padding-right:10px; }*/

    @-webkit-keyframes mymove
    {
        0% {opacity:1.0; text-shadow:0 0 20px #00c6ff;}
        50% {opacity:0; text-shadow:none; }
        100% {opacity:1.0; text-shadow:0 0 20px #00c6ff; }
    }


    @-moz-keyframes mymove
    {
        0% {opacity:1.0; text-shadow:0 0 20px #00c6ff;}
        50% {opacity:0; text-shadow:none; }
        100% {opacity:1.0; text-shadow:0 0 20px #00c6ff; }
    }
/*@import url(https://fonts.googleapis.com/css?family=Oswald:300,400);*/
/*body {
    background-color: #222;
}*/
#currentTime {
    font-size: 1.5em;
    text-align: center;
    font-family: 'Oswald';
    font-weight: 300;
    color: blue;
   /* margin: 100px auto;*/
}

    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        min-width: 160px;
        z-index: 1;
    }

    .dropdown-content a {
        text-decoration: none;
        display: block;
    }

    .dropdown-content a:hover {background-color: #f1f1f1}

    .dropdown:hover .dropdown-content {
        display: block;
    }

</style>

<link rel="canonical" href="./index_files/index.htm">

<header class="main-header light-skin" style="position: fixed;">
	<div class="inside-header">
		<div class="d-flex align-items-center logo-box justify-content-start d-none d-sm-none d-md-flex d-lg-flex d-xl-flex d-xxl-flex">
			<!-- Logo -->
            @if(Session::get('acc_school'))
                <a class="logo">
                    <!-- logo-->
                    <div class="logo-lg">
                        <span class="light-logo" style="width: 60%;"><img  @if(Session::get('acc_school')) src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" @endif style="width: 63px;" alt="logo"></span>

                    </div>
                </a>
            @else
                <a class="logo">
                    <!-- logo-->
                    <div class="logo-lg">
                        @php
                            $allSchool    =   \App\models\Settings\OrganizationSettings::all(['key','value']);
                            $school      =   [];
                            foreach ($allSchool as $settings){
                                $sinSet[$settings->key]   =   $settings->value;
                                $school                =   $sinSet;
                            }
                            $objSchool   =   (object)$school;
                        @endphp
                        <span class="light-logo" style="width: 60%;"><img src="{{asset("/storage/Settings/OrganizationProfile/".$objSchool->inst_logo)}}" style="width: 63px;" alt="logoo"></span>

                    </div>
                </a>
            @endif
		</div>
		<!-- Header Navbar -->
		<nav class="navbar navbar-static-top">
			<!-- Sidebar toggle button-->
            @guest

            @else
                @if(\Illuminate\Support\Facades\Auth::user()->user_type<>'pre-admission')
                    <div class="navbar-custom-menu r-side app-menu">
                        <ul class="header-megamenu nav">
                            <li class="btn-group nav-item d-lg-inline-flex d-none dropdown mega-dropdown">
                                <a class="waves-effect waves-light full-screen btn-success-light" class="dropdown-toggle" data-bs-toggle="dropdown"> <i class="icon-container eicon-megamenue-small"></i> </a>
                                @include("layouts_new.megamenu")
                            </li>
                            <li class="btn-group nav-item d-lg-inline-flex d-none">
                                <a href="{{route("dashboard")}}" class="waves-effect waves-light full-screen btn-success-light" > <i class="icon-container eicon-dashboard-small"></i> </a>
                            </li>
                            <li class="btn-group d-lg-inline-flex d-none">
                                <div class="app-menu">
                                    <div class="search-bx mx-5">
                                        <form action="{{route("dashboard-search-teacher-student-staff")}}" method="get">
                                            <div class="input-group">
                                                <input type="search" name="unique_id" value="" class="typeahead form-control" id="dashboard_search" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
                                                <div class="input-group-append">
                                                    <button class="btn" type="submit" id="button-addon3"><i data-feather="search"></i></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                @endif
            @endguest
                <div class="col-md-3">
               {{-- <div class="clock">
                    <div id="Date">Monday 14 January 2013</div>

                    <ul style="margin:0 auto; padding:0px; list-style:none; text-align:center;">
                        <li id="hours" style="display: inline">10</li>
                        <li id="point" style="display: inline">:</li>
                        <li id="min" style="display: inline">13</li>
                        <li id="point" style="display: inline">:</li>
                        <li id="sec" style="display: inline">03</li>
                        <li id="am" style="display: inline">AM</li>
                    </ul>

                </div>--}}

                {{--   @php use App\models\Settings\OrganizationSettings;
                    $allSettings    =   OrganizationSettings::all(['key','value']);
                    $settings       =   [];
                    foreach ($allSettings as $setting){
                    $sinSet[$setting->key]   =   $setting->value;
                    $settings     =   $sinSet;
                    }
                    $objSettings    =   (object)$settings;
                    @endphp
                    <div style="color: blue; font-size: 2vw;">{{$objSettings->inst_name}}</div>--}}


                    @guest
                        @php
                            $allSchool    =   \App\models\Settings\OrganizationSettings::all(['key','value']);
                            $school      =   [];
                            foreach ($allSchool as $settings){
                                $sinSet[$settings->key]   =   $settings->value;
                                $school                =   $sinSet;
                            }
                            $objSchool   =   (object)$school;
                        @endphp
                        <span class="light-logo" {{--style="width: 60%"--}}>
                                <img src="{{asset("/storage/Settings/OrganizationProfile/".$objSchool->inst_text_brand)}}" style="width: 250px; height:40px" alt="logoo">
                            </span>
                    @elseif(\Illuminate\Support\Facades\Auth::user()->user_type=='pre-admission')
                        @php
                            $allSchool    =   \App\models\Settings\OrganizationSettings::all(['key','value']);
                            $school      =   [];
                            foreach ($allSchool as $settings){
                                $sinSet[$settings->key]   =   $settings->value;
                                $school                =   $sinSet;
                            }
                            $objSchool   =   (object)$school;
                        @endphp
                        <span class="light-logo" {{--style="width: 60%"--}}>
                            <img src="{{asset("/storage/Settings/OrganizationProfile/".$objSchool->inst_text_brand)}}" style="width: 250px; height:40px" alt="logoo">
                        </span>

                    @else
                        @if (property_exists(Session::get('acc_school'),'inst_text_brand'))
                            {{--                        {{Session::get('acc_school')->inst_text_brand}}--}}
                            {{--                                                @php dd(Session::get('acc_school')); @endphp--}}
                            @if(Session::get('acc_school')->inst_text_brand<>null)
                                <span class="light-logo" {{--style="width: 60%"--}}>
                                <img src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_text_brand)}}" {{--style="width: 250px; height:40px"--}} alt="logoo">
                            </span>
                            @else
                                <div id="header_Date" style="color: blue; font-size: 1.2vw;">Monday 14 January 2013</div>
                                <div id="currentTime" style="font-size: 1.4vw;"></div>
                            @endif
                        @else
                            {{--                        @php dd(Session::get('acc_school')); @endphp--}}
                            <div id="header_Date" style="color: blue; font-size: 1.2vw;">Monday 14 January 2013</div>
                            <div id="currentTime" style="font-size: 1.4vw;"></div>
                        @endif
                    @endif
                </div>

            <div class="col-md-2">
            <div class="text-nowrap text-center" style="font-weight: bolder;color: red;">
                @if(Session::has('acc_session'))
                    {{\App\models\AcademicProcess\AcademicSession::findOrFail(Session::get('acc_session'))->session_name}}
                @endif
                </div>
            <div class="badge badge-pill badge-success-light" style="font-size: x-small; margin-left: 30%">{{\App\Services\MyHelper::systemVersion()}}</div>
            </div>
            {{--<div class="card" style="margin-top: 2%"></div>--}}

           {{-- <div class="d-flex flex-row d-none d-xl-flex d-xxl-flex">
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


            <div class="d-flex flex-row d-none d-lg-flex d-xl-none">
                <div class="d-flex flex-column text-end">
                    <div class="mt-3">
                        <span class="month1 fs-6">July</span>
                    </div>
                    <div>
                        <span class="year1 fs-6">2021</span>
                    </div>
                </div>
                <div class="m-auto ms-1">
                    <span class="day_number1 fs-5 fw-bold">27</span>
                </div>
                <div class="m-auto mx-1">
                    <span class="text-mute fs-5 fw-bold">|</span>
                </div>
                <div class="m-auto d-flex flex-row justify-content-center">
                    <div>
                        <span class="temp me-1 fs-5 fw-bold">42 </span>
                    </div>
                </div>
                <div class="d-flex flex-column">
                    <div class="mt-3">
                        <span class="country fs-6">IND</span>
                    </div>
                    <div>
                        <span class="time fs-6">3:04 pm</span>
                    </div>
                </div>
            </div>--}}

			<div class="navbar-custom-menu r-side">
				<ul class="nav navbar-nav">
					<li class="btn-group nav-item d-lg-inline-flex d-none">
						<a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link full-screen btn-warning-light" title="Full Screen">
							<i data-feather="maximize"></i>
						</a>
					</li>
                @guest

                @else
                    @if(\Illuminate\Support\Facades\Auth::user()->user_type<>'pre-admission')
                        <!-- Notifications -->
                        <li class="dropdown notifications-menu ">
						<a href="#" class="waves-effect waves-light dropdown-toggle btn-info-light" data-bs-toggle="dropdown" title="Notifications">
							<i data-feather="bell"></i>
						</a>
						<ul class="dropdown-menu dropdown-menu-end">

							<li class="header">
								<div class="p-20">
									<div class="flexbox">
										<div>
											<h4 class="mb-0 mt-0">Notifications</h4>
										</div>
										{{--<div>
											<a href="#" class="text-danger">Clear All</a>
										</div>--}}
									</div>
								</div>
							</li>
                            @php
                                $notification_sms = App\models\SMS\SentSMS::where(['sms_to_id' => Auth::id()])->latest()->limit(5)->orderby('created_at' , 'ASC')
                               ->select('id','sms_from as from','created_at','sms_to as to','type','message as msg','created_at')
                               ->get();
                                $notification_mail = App\models\Mails\SentMail::where(['email_to_id' => Auth::id()])->latest()->limit(5)->orderby('created_at' , 'ASC')
                                ->select('id','email_from as from','created_at','email_to as to','type','subject as msg','attachment','created_at')
                                ->get();
                                $allSMS = $notification_sms->concat($notification_mail)->sortByDesc('created_at');

                            $notification_sms_all = App\models\SMS\SentSMS::latest()->limit(5)->orderby('created_at' , 'ASC')
                               ->select('id','sms_from as from','created_at','sms_to as to','type','message as msg','created_at')
                               ->get();
                                $notification_mail_all = App\models\Mails\SentMail::latest()->limit(5)->orderby('created_at' , 'ASC')
                                ->select('id','email_from as from','created_at','email_to as to','type','subject as msg','attachment','created_at')
                                ->get();
                                $allSMS_all = $notification_sms_all->concat($notification_mail_all)->sortByDesc('created_at');

                            @endphp
                            @if(auth()->user()->user_type==="super_admin")
							<li>
								<!-- inner menu: contains the actual data -->
								<ul class="menu sm-scrol">
                                    @foreach($allSMS_all as $sms)
									<li>
										<a href="#">
                                            @if($sms->type=='push')
                                                <i class="fa fa-bell text-warning"></i>
                                            @elseif($sms->type=='Custom SMS')
                                                <i class="fa fa-commenting text-success" aria-hidden="true"></i>
                                            @elseif($sms->type=='Custom Email')
                                                <i class="fa fa-envelope" aria-hidden="true" style="color: #03c703"></i>
                                            @endif
                                                {{$sms->msg}}
										</a>
									</li>
                                    @endforeach
								</ul>
							</li>
							<li class="footer">
								<a href="{{route("sms-logs")}}">View all</a>
							</li>
                            @else
                                <li>
                                    <!-- inner menu: contains the actual data -->
                                    <ul class="menu sm-scrol">
                                        @foreach($allSMS as $sms)
                                            <li>
                                                <a href="{{route("sms-logs-single")}}">
                                                    @if($sms->type=='push')
                                                        <i class="glyphicon glyphicon-bell text-warning"></i>
                                                    @elseif($sms->type=='sms')
                                                        <i class="fa fa-commenting text-success" aria-hidden="true"></i>
                                                    @elseif($sms->type=='Custom Email')
                                                        <i class="fa fa-envelope" aria-hidden="true" style="color: #03c703"></i>
                                                    @endif
                                                    {{$sms->msg}}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="footer">
                                    <a href="{{route("sms-logs-single")}}">View all</a>
                                </li>
                            @endif
						</ul>
					</li>

					<!-- Control Sidebar Toggle Button -->
					<li class="btn-group nav-item">
{{--                        @can('roles-permissions-read')--}}
						<a href="{{route("set-modules")}}" data-bs-toggle="control-sidebar" title="Setting" class="waves-effect full-screen waves-light btn-danger-light">
							<i data-feather="settings"></i>
						</a>
{{--                        @endcan--}}
					</li>
                    @endif
                @endguest
					<!-- User Account-->
					<li class="dropdown user user-menu">
						<a href="#" class="waves-light dropdown-toggle w-auto l-h-12 bg-transparent py-0 no-shadow" data-bs-toggle="dropdown"
                           title="User">
							<div class="d-flex pt-1">
								<div class="text-end me-10">
                                    @guest
                                        <p class="pt-5 fs-14 mb-0 fw-700 text-info">Welcome</p>
                                        <span>guest</span>
                                    @else
                                        <p class="pt-5 fs-14 mb-0 fw-700 text-info">Welcome</p>
                                        <small class="fs-10 mb-0 text-uppercase text-bold text-success">
                                            @php $type     =   \Illuminate\Support\Facades\Auth::user()->user_type;    @endphp
                                            @php $type_id  =   Auth::user()->user_id;    @endphp
                                            @if(($type==="student")||($type==="staff")||($type==="teacher")||($type==="parent"))
                                                {{\App\Services\MyHelper::getUserDetail($type,$type_id)}}
                                            @elseif($type==="admin")
                                                Admin
                                            @elseif($type==="super_admin")
                                                Super Admin
                                            @elseif($type==="pre-admission")
                                                {{Session::get('pre_first_name')}} {{--{{Session::get('pre_last_name')}}--}}
                                            @endif
                                        </small>
                                    @endguest
								</div>
                                @auth
                                    @php $type     =   Auth::user()->user_type;    @endphp
                                    @php $type_id  =   Auth::user()->user_id;    @endphp
                                    @if(($type==="student")||($type==="staff")||($type==="teacher"))
                                        @php $myDetails    =   \App\Services\MyHelper::singleUserDetail($type_id,$type) @endphp

                                        <img src="{{$myDetails['photo_thumbnail']}}" class="avatar rounded-10 bg-primary-light h-40 w-40" alt="" />
                                    @elseif($type==="admin")
                                        <img src="{{URL::asset('assets/images/faces/male/40.jpg')}}" class="avatar rounded-10 bg-primary-light h-40 w-40" alt="" />

                               {{--     @elseif($type==="parent")
                                        <img src="{{URL::asset('new_UI/images/avatar.png')}}" class="avatar rounded-10 bg-primary-light h-40 w-40" alt="" />--}}
                                    @elseif($type==="super_admin")
                                        <img src="{{URL::asset('assets/infotute/infotute_logo.png')}}" class="avatar rounded-10 bg-primary-light h-40 w-40" alt="" />
                                    @endif
                                @endauth

							</div>
						</a>
						<ul class="dropdown-menu dropdown-menu-end">
							<li class="user-body">
                                @guest
                                @else

                                    @if(\Illuminate\Support\Facades\Auth::user()->user_type<>'pre-admission')
                                        @if(auth()->user()->user_type==="teacher")

                                            <a class="dropdown-item" href="{{route("detail-teacher",auth()->user()->user_id)}}">
                                                <i class="ti-user text-muted me-2"></i>My Details
                                            </a>
                                        @endif
                                        @if(auth()->user()->user_type==="staff")
                                            <a class="dropdown-item" href="{{route("detail-staff",auth()->user()->user_id)}}">
                                                <i class="ti-user text-muted me-2"></i>My Details
                                            </a>
                                        @endif
                                        {{--<a class="dropdown-item" href="#">
                                            <i class="ti-user text-muted me-2"></i> Profile
                                        </a>--}}
                                        @can('roles-permissions-read')
                                            <a class="dropdown-item" href="{{route('organization-settings')}}">
                                                <i class="dropdown-icon  mdi mdi-settings"></i>
                                                Institute Settings
                                            </a>
                                        @endcan
                                        @can('roles-permissions-read')
                                            <a class="dropdown-item" href="{{route('roles-permissions')}}">
                                                <i class="fa fa-cogs" aria-hidden="true"></i>
                                                Roles & Permissions
                                            </a>
                                        @endcan
                                            @if(auth()->user()->user_type==="super_admin")
                                        <a class="dropdown-item" href="{{route("sms-logs")}}">
                                            {{--<span class="badge badge-primary" style="float: right">6</span>--}}
                                            <i class="dropdown-icon mdi  mdi-message-outline"></i> Inbox
                                        </a>
                                                @else
                                                <a class="dropdown-item" href="{{route("sms-logs-single")}}">
                                                    <i class="dropdown-icon mdi  mdi-message-outline"></i> Inbox
                                                </a>
                                                @endif

                                        {{-- <a class="dropdown-item" href="#">
                                             <i class="fa fa-envelope-o" aria-hidden="true"></i> Message
                                         </a>--}}
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{route('change_academic_session')}}">
                                            <i class="dropdown-icon mdi mdi-compass-outline"></i>Change Academic Session
                                        </a>

                                        <a class="dropdown-item" href="{{route("change-password-get")}}">
                                            <i class="dropdown-icon mdi mdi-compass-outline"></i> Change Password
                                        </a>

                                        <a class="dropdown-item" href="{{ route('logout') }}">
                                            <i class="ti-lock text-muted me-2"></i>Logout
                                        </a>
                                    @else
                                        <a class="dropdown-item" href="{{ route('logout-pre-admission',[$fid]) }}">
                                            <i class="ti-lock text-muted me-2"></i>Logout
                                        </a>
                                    @endif
                                @endguest
							</li>
						</ul>
					</li>

				</ul>
			</div>
		</nav>
        {{--<hr style="color: blue">--}}
	</div>
</header>

<script type="text/javascript" src="https://www.jqueryscript.net/demo/Animated-Digital-Clock-Plugin-with-jQuery-CSS3/index_files/jquery-1.6.4.min.js"></script>


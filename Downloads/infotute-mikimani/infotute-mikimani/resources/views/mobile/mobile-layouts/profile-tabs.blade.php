<style>
    .nav-tabs
    {
        display: inline-flex;
        width: 100%;
        overflow-x: auto;
        border-bottom: 2px solid #DDD;
        -ms-overflow-style: none; /*// IE 10+*/
        overflow: -moz-scrollbars-none;/*// Firefox*/
    }
    /*.nav-tabs>li.active>a,*/
    /*.nav-tabs>li.active>a:focus,*/
    /*.nav-tabs>li.active>a:hover {*/
    /*    border-width: 0;*/
    /*}*/
    .nav-tabs>li>a {
        border: none;
        color: #666;
    }
    .nav-tabs>li.active>a,
    .nav-tabs>li>a:hover {
        border: none;
        color: #4285F4 !important;
        background: transparent;
    }
    .nav-tabs>li>a::after {
        content: "";
        background: #4285F4;
        height: 2px;
        position: absolute;
        width: 100%;
        left: 0px;
        bottom: 1px;
        transition: all 250ms ease 0s;
        transform: scale(0);
    }
    /*.nav-tabs>li.active>a::after,*/
    /*.nav-tabs>li:hover>a::after {*/
    /*    transform: scale(1);*/
    /*}*/
    /*.tab-nav>li>a::after {*/
    /*    background: #21527d none repeat scroll 0% 0%;*/
    /*    color: #fff;*/
    /*}*/
    /*.tab-pane {*/
    /*    padding: 15px 0;*/
    /*}*/
    /*.tab-content {*/
    /*    padding: 20px*/
    /*}*/

    .nav-tabs::-webkit-scrollbar {
        display: none; /*Safari and Chrome*/
    }
    .nav {
        display: -webkit-box;
        display: -ms-flexbox;
        /*display: flex;*/
        -ms-flex-wrap: wrap;
        flex-wrap: inherit;
        padding-left: 0;
        margin-bottom: 0;
        list-style: none;
    }
    .card {
        background: #FFF none repeat scroll 0% 0%;
        box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.3);
        margin-bottom: 10px;
    }

    .nav-tabs .nav-link.active, .nav-tabs .nav-item.show .nav-link {
        color: #1f0757;
        background-color: #ffffff;
        border-color: white;
        border-bottom: 4px solid #0d6efd;
    }

    button
    {
        background: white!important;
    }
    body
    {
        background-color: inherit!important;
    }
    a:hover
    {
        border: none!important;
    }
</style>

<div class="card">

    @if((Auth::user()->user_type == "student") || (Auth::user()->user_type == "teacher"))
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="{{route('user-profile',Auth::user()->user_id)}}">
                    <button class="nav-link {{(request()->routeIs('user-profile',Auth::user()->user_id)) ? 'active' : ''}}">Profile</button>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('user-profile-attendance',Auth::user()->user_id)}}">
                    <button class="nav-link {{(request()->routeIs('user-profile-attendance',Auth::user()->user_id)) ? 'active' : ''}}">Attendance</button>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link">Result Card</button>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('user-profile-health',Auth::user()->user_id)}}">
                    <button class="nav-link {{(request()->routeIs('user-profile-health',Auth::user()->user_id)) ? 'active' : ''}}">Health Record</button>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('mobile-all-invoice')}}">
                    <button class="nav-link {{(request()->routeIs('mobile-all-invoice') ? 'active' : '')}}">Fees & Invoice</button>
                </a>
            </li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Activities</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Identity</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Class Schedules</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Alerts</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Certificates</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Transcript</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Hostel</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Transport</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Assets</button></li>
        </ul>
    @elseif(Auth::user()->user_type == "parent")
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="{{route('user-profile',Session::get('stdId'))}}">
                    <button class="nav-link {{(request()->routeIs('user-profile',Session::get('stdId'))) ? 'active' : ''}}">Profile</button>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('user-profile-attendance',Session::get('stdId'))}}">
                    <button class="nav-link {{(request()->routeIs('user-profile-attendance',Session::get('stdId'))) ? 'active' : ''}}">Attendance</button>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link">Result Card</button>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('user-profile-health',Session::get('stdId'))}}">
                    <button class="nav-link {{(request()->routeIs('user-profile-health',Session::get('stdId'))) ? 'active' : ''}}">Health Record</button>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('mobile-all-invoice')}}">
                    <button class="nav-link {{(request()->routeIs('mobile-all-invoice') ? 'active' : '')}}">Fees & Invoice</button>
                </a>
            </li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Activities</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Identity</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Class Schedules</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Alerts</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Certificates</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Transcript</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Hostel</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Transport</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Assets</button></li>
        </ul>
    @endif

</div>

<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>

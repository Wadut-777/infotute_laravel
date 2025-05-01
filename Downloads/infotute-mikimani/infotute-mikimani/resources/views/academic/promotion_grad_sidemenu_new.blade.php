<div class="sidebar-nav">
    <div class="container">
        <!-- Menus List -->
        <div class="d-flex justify-content-center custom-tabs-student p-1 bg-white">
            <ul class="nav navbar">
                <li class="nav-item" style="width: 100%"><a id="session" class="nav-link active" href="{{route('academic-session')}}"><i class="fa fa-calendar"></i> Sessions</a></li>
                <li class="nav-item" style="width: 100%"><a id="Promotion" class="nav-link" href="{{route('promotion')}}"><i class="fa fa-bullhorn"></i> Promotion</a></li>
                <li class="nav-item" style="width: 100%"><a id="graduation" class="nav-link" href="{{route('graduation')}}"><i class="fa fa-graduation-cap"></i> Graduation</a></li>
                @role('super_admin')
                <li class="nav-item" style="width: 100%"><a id="graduation" class="nav-link" href="{{route('copy-to-prev-session')}}"><i class="fa fa-graduation-cap"></i>Copy to Prev Session</a></li>
                @endrole
            </ul>
        </div>
    </div>
</div>

<style>
    .custom-tabs-student ul li a {
        border-radius: 0px;

    }
    .sidebar-nav ul li a {
        font-size: 18px;
        text-decoration: none;
        display: block;
        /*padding: 10px 0px;*/
        transition: 0.5s;
    }
    .sidebar-nav ul li a:hover {
        background-color: #c6f8f3;
        border-radius: 4px;
    }

    .sidebar-nav .dropdown-toggle::after {
        position: relative;
        top: 3px;
    }
</style>


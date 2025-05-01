<div class="sidebar-nav">
        <div class="container">
            <!-- Menus List -->
            <div class="d-flex justify-content-center custom-tabs-student p-1 bg-white">
                <ul class="nav d-flex flex-xs-column flex-lg-column mt-10">
                    @can('hostel-write')
                    <li class="nav-item" style="width:300px"><a id="hostel1" class="nav-link" href="{{route('hostel')}}"><i class="fa fa-building-o"></i> Hostel</a></li>
                    <li class="nav-item" style="width:300px"><a id="room_type" class="nav-link" href="{{route('hostel-room-type')}}"><i class="fa fa-building-o"></i> Room Type</a></li>
                    <li class="nav-item" style="width:300px"><a id="hostel_room" class="nav-link" href="{{route('hostel-room')}}"><i class="fa fa-clock-o"></i> Hostel Room</a></li>
                    <li class="nav-item" style="width:300px"><a id="hostel_warden" class="nav-link active" href="{{route('hostel-warden')}}"><i class="fa fa-user"></i> Hostel Warden</a></li>
                    <li class="nav-item" style="width:300px"><a id="attendance_setting" class="nav-link" href="{{route('attendance-setting')}}"><i class="fa fa-user"></i> Attendance Setting</a></li>
                    @endcan
                        @can('hostel-room-allocation')
                    <li class="nav-item" style="width:300px"><a id="hostel_room_allocation" class="nav-link" href="{{route('hostel-room-allocation')}}"><i class="fa fa-file-text"></i> Hostel Room Allocation</a></li>
                        @endcan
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
    .sidebar-nav .offcanvas {
        width: 220px;
        border: none;
    }
    .sidebar-nav .offcanvas ul li a span {
        font-size: 18px;
        position: relative;
        top: -4px;
        transition: 0.5s;
    }
    .sidebar-nav .offcanvas.show ul li a:hover span {
        padding-left: 10px;
    }
    .sidebar-nav .dropdown-toggle::after {
        position: relative;
        top: 3px;
    }
</style>

<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
    <ul class="nav d-flex flex-sm-column flex-lg-row mt-1 mb-1">

            <li class="nav-item"> <a href="{{route("attendance-manage-teacher")}}" id="attendance" class="nav-link" data-bs-toggle="" aria-expanded="false">Teacher Attendance</a></li>
        @can('attendance-write')
            @if(!in_array('attendance-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
            <li class="nav-item"><a href="{{route("attendance-status",["teacher"])}}" id="setting" class="nav-link" data-bs-toggle="" aria-expanded="false">Teacher Setting</a></li>
            @endif
        @endcan

    </ul>
</div>

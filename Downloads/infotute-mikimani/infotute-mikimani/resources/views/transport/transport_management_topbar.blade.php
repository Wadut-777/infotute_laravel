<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
    <ul class="nav d-flex flex-sm-column flex-lg-row mt-1 mb-1">
        @can('transport-write')
            <li class="nav-item"> <a href="{{route("driver")}}" id="driver" class="nav-link" data-bs-toggle="" aria-expanded="false">Manage Drivers</a></li>
        @endcan
        @can('transport-write')
                <li class="nav-item"><a href="{{route('road-routes')}}" id="route" class="nav-link" data-bs-toggle="" aria-expanded="false">Routes</a></li>
        @endcan
        @can('transport-write')
                <li class="nav-item active"><a href="{{route("vehicles")}}" id="vehicle" class="nav-link" data-bs-toggle="" aria-expanded="false">Vehicle</a> </li>
        @endcan
    </ul>
</div>


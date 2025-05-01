<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
    <ul class="nav d-flex flex-sm-column flex-lg-row mt-1 mb-1">
        @can('transport-write')
            <li class="nav-item"> <a href="{{route("student-bus-stoppage")}}" id="bus_stoppage" class="nav-link" data-bs-toggle="" aria-expanded="false">Assign Student Stoppage</a></li>
        @endcan
        @can('transport-write')
                <li class="nav-item"><a href="{{route("student-bus-allocation")}}" id="bus_allocation" class="nav-link" data-bs-toggle="" aria-expanded="false">Allocate Bus</a></li>
        @endcan
        @can('transport-write')
                <li class="nav-item active"><a href="{{route("pay-bus-fare")}}" id="bus_fare" class="nav-link" data-bs-toggle="" aria-expanded="false">Pay Bus Fare</a> </li>
        @endcan
    </ul>
</div>


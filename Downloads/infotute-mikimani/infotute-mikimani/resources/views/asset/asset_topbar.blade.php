<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
    <ul class="nav d-flex flex-sm-column flex-lg-row mt-1 mb-1">
        @can('transport-write')
            <li class="nav-item"> <a href="{{route("asset-location-category")}}" id="asset_location" class="nav-link" data-bs-toggle="" aria-expanded="false">Category & Location</a></li>
        @endcan
        @can('transport-write')
            <li class="nav-item"><a href="{{route("vendor")}}" id="vendor" class="nav-link" data-bs-toggle="" aria-expanded="false">Vendor</a></li>
        @endcan
        @can('transport-write')
            <li class="nav-item active"><a href="{{route("view-assets")}}" id="view_asset" class="nav-link" data-bs-toggle="" aria-expanded="false">Assets</a> </li>
        @endcan
    </ul>
</div>

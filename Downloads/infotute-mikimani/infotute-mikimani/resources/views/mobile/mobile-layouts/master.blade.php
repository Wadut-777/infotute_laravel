<!DOCTYPE html>
<html lang="en">
@include('mobile.mobile-layouts.head')
@yield('mobile-custom-head')
@yield('mobile-custom-css')

<body>
<!-- Preloader-->
<div class="preloader d-flex align-items-center justify-content-center" id="preloader">
    <div class="spinner-grow text-primary" role="status">
        <div class="sr-only">Loading...</div>
    </div>
</div>

<!-- Internet Connection Status-->
<div class="internet-connection-status" id="internetStatus"></div>
<!-- Header Area-->
@include('mobile.mobile-layouts.header')

<!-- Sidenav Black Overlay-->
<div class="sidenav-black-overlay"></div>
<!-- Side Nav Wrapper-->

@include('mobile.mobile-layouts.sidenavbar')

@yield('mobile-main-body')


<!-- Footer Nav-->
@include('mobile.mobile-layouts.footer')

<!-- All JavaScript Files-->
@include('mobile.mobile-layouts.script')
@yield('mobile-custom-script')
</body>

</html>

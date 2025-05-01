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
<!-- Hero Block Wrapper-->
@yield('mobile-main2-body')
@include('mobile.mobile-layouts.script')
</body>
</html>


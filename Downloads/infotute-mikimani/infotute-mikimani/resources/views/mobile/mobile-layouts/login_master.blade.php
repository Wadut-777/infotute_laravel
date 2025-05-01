<!DOCTYPE html>
<html lang="en">

        @include('mobile.mobile-layouts.head')
        @yield('mobile-custom-head')
        @yield('mobile-custom-css')
    <body>
        @yield('mobile-login-main-body')
        @include('mobile.mobile-layouts.script')
    </body>
</html>

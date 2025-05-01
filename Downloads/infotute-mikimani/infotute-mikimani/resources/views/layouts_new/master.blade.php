<!DOCTYPE html>
<html lang="en">

@include('layouts_new.head')
@yield('custom-css')
<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<body class="layout-top-nav light-skin theme-success">

    <div class="wrapper">

        <div class="loader" style="display: flex; justify-content: center; align-items: center; background-color: black; position: fixed; top: 0px; left: 0px; z-index: 9999; width: 100%; height: 100%; opacity: .65;">
            <div class="lds-dual-ring"></div>
        </div>

        @include('layouts_new.topbar')

   {{--     @include('layouts_new.shortcut_navbar')--}}
        <div id="#section" class="content-wrapper mt-90" style="height: 100%;">
            <div class="container-full">
                @include('layouts.messages')
            </div>
                @yield("main-content")

        </div>
    </div>
    @include('layouts_new.script')

    <!-- Inline Script -->
    <script>
        $(function () {
            @include('layouts_new.swal-message')
            setTimeout(()=>{
                $(".loader").fadeOut(1000);
                }
            )
        })
    </script>
    @yield("custom-script")
</body>

</html>

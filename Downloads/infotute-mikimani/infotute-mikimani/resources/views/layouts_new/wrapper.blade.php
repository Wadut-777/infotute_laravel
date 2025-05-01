<!DOCTYPE html>
<html lang="en">
    @include('layouts_new.head')
    @yield('custom-css')
    <style>
    .breadcrumb-item + .breadcrumb-item::before{
        content: "/";
    }
    </style>
<body class="layout-top-nav light-skin theme-success">

    <div class="wrapper" >
        <div class="loader"></div>

        @include('layouts_new.topbar')

        @include('layouts_new.shortcut_navbar')

        <div class="content-wrapper">
	        <div class="container-full">
                 @include('layouts_new.page_label')
                 @yield("main-content")
            </div>
        </div>
    </div>

    @yield('modals')

    @include('layouts_new.script')
    @yield('custom-script')
</body>
</html>

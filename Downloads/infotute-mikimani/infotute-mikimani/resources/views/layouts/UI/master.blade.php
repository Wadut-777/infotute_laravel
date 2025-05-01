<!doctype html>
<html lang="en" dir="ltr">
	<head>
		@include('layouts.UI.head')

		{{--@include('layouts.head')--}}
		<title>
			@yield("title")
		</title>
	</head>

	<body class="app sidebar-mini ltr">
		{{--@php $user_type     =   Auth::user()->user_type;    @endphp
		@php $User_type_id  =   Auth::user()->user_id;    @endphp--}}
		{{--@include('layouts.UI.menu')--}}
		{{--@include('layouts.UI.menu_ui')--}}
		<div id="global-loader"></div>
		<div class="page">
			<div class="page-main">
			@include('layouts.UI.header')
            {{--@include('layouts.UI.navbar-old')
            @include('layouts.UI.menu_ui')--}}
            <!--Horizontal-menu-->

                @include('sweetalert::alert')
                @include('layouts.messages')
				@yield("main-content")
				<!--footer-->

				<!-- End Footer-->

			</div>
		</div>
        @include('layouts.UI.footer')
		<!-- Back to top -->
		<a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>
		<!-- Dashboard Core -->

        @include('layouts.UI.script')
        @include('layouts.UI.custom_js')
        {{--@include('layouts.script')--}}
        @yield('custom-script')
	</body>

</html>


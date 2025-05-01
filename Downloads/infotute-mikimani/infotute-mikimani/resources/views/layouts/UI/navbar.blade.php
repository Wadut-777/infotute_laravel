<style>
    .horizontalMenu-list .sub-icon {
        font-family: 'Indie Flower', cursive;
        font-weight: bold;
        font-size: 16px;
        white-space: nowrap;
    }
    </style>

{{--<div class="horizontal-main clearfix">
    <div class="horizontal-mainwrapper container clearfix">--}}
        <nav class="horizontalMenu clearfix">
            <ul class="horizontalMenu-list">
                <li aria-haspopup="true"><a href="#" class="sub-icon"><i class="fa fa-desktop" style="margin-top:2%; color:#3486f8;" ></i> Dashboard <i class="fa fa-angle-down horizontal-icon"></i></a>
                    <ul class="sub-menu">
                        <li aria-haspopup="true"><a href="{{route('dashboard')}}">Analytical </a></li>
                        <li aria-haspopup="true"><a href="{{route('dashboard-second')}}">Informative</a></li>
                    </ul>
                </li>
               {{-- <li aria-haspopup="true"><i class="fa fa-window-maximize">@include('layouts.UI.menu_ui')</i>

                </li>--}}
                {{--<li aria-haspopup="true"><a href="widgets.html" class=""><i class="fa fa-window-maximize"></i>
                        @include('layouts.UI.menu_ui')
                </a></li>--}}

            </ul>
        </nav>
{{--@include('layouts.UI.menu_ui')--}}
    {{--</div>
</div>--}}

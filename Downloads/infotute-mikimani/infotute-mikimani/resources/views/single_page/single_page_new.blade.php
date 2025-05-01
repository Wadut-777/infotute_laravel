@extends('layouts_new.master')
@section('title')
    @php $url       = url()->current(); @endphp
    @php $urlArray  =  explode('/', trim($url, '/')); @endphp
    @if(array_key_exists(3, $urlArray))
        @php $final = explode('/', trim($url, '/'))[3]; @endphp
    @else
        @php $final = "demo"; @endphp
    @endif
    @if($final == "leave")
        Leave Management
    @elseif($final == "payroll")
        Payroll Management
    @else

    @endif
@endsection
@section('custom-style')
    <style>
    </style>
    {{--<link href="{{ asset('css/app.css') }}" rel="stylesheet">--}}
@endsection
@section('main-content')
    <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
        <div class="row">
            @if($final == "leave")
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="{{asset("/new_UI/images/events.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Leave</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Leave</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Leave</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            @elseif($final == "payroll")
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="{{asset("/new_UI/images/events.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Payroll</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Payroll</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Payroll</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            @else

            @endif

        </div>
    </div>
    <div class="container-fluid" id="app">

    </div>
@endsection

@section('custom-script')
     <script src="{{ asset('js/app.js') }}"></script>
  {{--   <script src="{{ asset('new_UI/widgets.js')}}"></script>--}}
@endsection

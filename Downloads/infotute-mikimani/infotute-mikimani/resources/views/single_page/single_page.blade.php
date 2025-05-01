@extends('layouts.master1')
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
    <div class="container-fluid" id="app">

    </div>
@endsection

@section('custom-script')
     <script src="{{ asset('js/app.js') }}"></script>
@endsection

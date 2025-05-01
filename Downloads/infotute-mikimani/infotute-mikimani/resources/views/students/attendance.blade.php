{{--@extends('layouts.master1')--}}
@extends('layouts.UI.master')
@section('title')
    Student Attendance
@endsection
@section('custom-css')

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Profile</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Student</a></li>
                    <li class="breadcrumb-item ">Applications</li>
                    <li class="breadcrumb-item active" aria-current="page">Attendance</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card ">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('students.side_profile_menu')
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-7 col-md-12">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    {{--<div id='calendar'></div>--}}
                                    {!! $calendar->calendar() !!}
                                    {!! $calendar->script() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- End Footer-->
        </div>

    </div>
@endsection
@section('custom-script')
    <script>
        $(function() {

            /*$('#calendar').fullCalendar({
                // put your options and callbacks here
            })*/

        });
    </script>

@endsection


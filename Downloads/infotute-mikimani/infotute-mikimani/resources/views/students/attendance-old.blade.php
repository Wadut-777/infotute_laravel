@extends('layouts.master1')
@section('title')
    Student Attendance
@endsection
@section('custom-style')
@endsection

@section('main-content')
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <span>Attendance :</span>
                    </div>
                    <div class="card-body">

                        {!! $calendar->calendar() !!}
                        {!! $calendar->script() !!}

                        {{--<table class="table">
                            <thead>
                                <tr>
                                    <td>#</td>
                                    <td>Date</td>
                                    <td>Code</td>
                                    <td>Subject</td>
                                    <td>Session</td>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($allDetails as $key=>$singleDetails)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{\Carbon\Carbon::parse($singleDetails->attendance_date)->format('d-m-Y')}}</td>
                                    <td>
                                        <span style="background-color: {{$singleDetails->status_color}};color:white">{{$singleDetails->status_code}}</span>
                                    </td>
                                    <td>{{$singleDetails->subject_name}}</td>
                                    <td>{{$singleDetails->session_name}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>--}}


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')


@endsection
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

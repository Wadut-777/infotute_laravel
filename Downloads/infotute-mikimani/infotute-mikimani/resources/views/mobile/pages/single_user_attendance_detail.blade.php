@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .user-data-card{
            margin-top: 3%;
            padding-top: 0px;
        }

        .heading{
            padding-top: 4%;
            padding-bottom: 4%;
        }
        .present
        {
            color: white;
            padding: 5px;
            border-radius: 5px;
        }
    </style>
@endsection

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">
            <h5>Attendance ( {{$studentDetails['first_name']}} {{$studentDetails['last_name']}} )</h5>
            @if(\Illuminate\Support\Facades\Auth::user()->user_type == "student")
                <p>{{$studentDetails['class_name']}} ( {{$studentDetails['section_name']}} )</p>
            @endif
            <ul class="list-group">
                @if(\Illuminate\Support\Facades\Auth::user()->user_type == "student")
                    @if(count($timeTable))
                        @foreach($timeSets as $sets)
                            @foreach($timeTable as $time)
                                @if($sets['break'] == 0)
                                    @if($sets->id == $time['period_id'])
                                        @php
                                            $teacher = \App\Services\MyHelper::getUserDetail('teacher',$time['teacher_id'])
                                        @endphp
                                        <li class="list-group-item">
                                            <div class="row">
                                                <div class="col-8 col-sm-8 col-md-8">
                                                    {{$time['period']}}
                                                    <div>{{$time['subject']}}
                                                        @if($time['subject_type'] == 'Elective')
                                                            (E)
                                                        @elseif($time['subject_type'] == 'Core')
                                                            (C)
                                                        @endif
                                                    </div>
                                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                    {{\Carbon\Carbon::parse($time['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($time['end_time'])->format('g:i A')}}
                                                </div>
                                                <div class="col-4 col-sm-4 col-md-4" style="text-align: center;margin-top: 20px">
                                                    @foreach($attendance as $att)
                                                        @if($att->period_id == $time['period_id'])
                                                            <span class="present" style="background: {{$att->status_color}}">{{$att->status_code}}</span>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </li>
                                    @endif
                                @else
                                    <li class="list-group-item">{{$sets['period_name']}}
                                        {{\Carbon\Carbon::parse($sets['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($sets['end_time'])->format('g:i A')}}
                                    </li>
                                    @break
                                @endif
                            @endforeach
                        @endforeach
                    @endif
                @elseif(\Illuminate\Support\Facades\Auth::user()->user_type == "teacher")
                    @if(count($section))
                        @foreach($section as $time)
                            <a href="{{route('attendance-list',[$time->id])}}">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-8 col-sm-8 col-md-8">
                                            {{$time->period_name}}
                                            <div>{{$time->subject}}</div>
                                            {{$time->room_number}}
                                            {{$time->class_code}} ( {{$time->section_code}} )
                                            <div>
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                {{\Carbon\Carbon::parse($time->start_time)->format('g:i A')}} - {{\Carbon\Carbon::parse($time->end_time)->format('g:i A')}}
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </a>
                        @endforeach
                    @endif
                @endif
            </ul>
        </div>
    </div>
@endsection

@section('mobile-custom-script')

@endsection





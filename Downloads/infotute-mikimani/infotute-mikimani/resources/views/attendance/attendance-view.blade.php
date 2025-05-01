<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Document</title>
    <link href="{{URL::asset('new_UI/bootstrap-5/css/bootstrap.min.css')}}" rel="stylesheet"/>
    <style>

.avatar{
   position: relative;
    display: inline-block;
    width: 36px;
    height: 36px;
    line-height: 36px;
    text-align: center;
    text-transform: uppercase;
    border-radius: 10px;
}
.avatar img {
    width: 100%;
    height: 100%;
    border-radius: 100%;
    vertical-align: top;
}
    </style>
</head>
<body>
<div class="content-area">
    <div class="box">
        <div class="box-body">
                    <div class="container-fluid">
                        <div style="margin-top: 1%">

                            <div class="table-responsive">
                                @if($findManageAttendance->type=='student')
                                  {{--  @if($statusss=="unmark")
                                        @foreach($sections_all_details  as  $section)
                                            <div style="break-after:page">
                                                <h4>Class {{$section->code}}:</h4>
                                                <table class="table table-bordered table-striped table-condensed data-table">
                                                    <thead>
                                                    <tr>
                                                        <td style="width: 100px">Sl No.</td>
                                                        <td style="width: 400px">Unique Id</td>
                                                        <td style="width: 600px">Name</td>
                                                        <td>status</td>
                                                    </tr>
                                                    </thead>
                                                @foreach($section['status'] as  $sta)

                                                    @php $sl=0; @endphp
                                                @foreach($sta->students as $stu)

                                                    @php $sl++; @endphp
                                                    <tbody>
                                                    <tr>
                                                        <td>{{$sl}}</td>
                                                        <td>{{$stu['unique_id']}}</td>
                                                        <td>{{$stu['name']}}</td>
                                                        <td></td>
                                                    </tr>
                                                    </tbody>
                                                    @endforeach
                                                @endforeach
                                                </table>
                                            </div>

                                        @endforeach
                                    @endif--}}
                                @foreach($sections_all_details  as  $section)
                                    <div style="break-after:page">
                                        <h4 style="background-color: darkgreen; padding: 10px; color: white"> Date :{{$section['date']}}</h4>
                                        @foreach($section['dates'] as $date)
                                            <h4>Class {{$date->section}}:</h4>
                                            @foreach($date->status as $status)
                                                <span> Status:{{$status->status_name}}</span>
                                                <table class="table table-bordered table-striped table-condensed data-table">
                                                    <thead>
                                                    <tr>
                                                        <td style="width: 100px">Sl No.</td>
                                                        <td style="width: 200px">Unique Id</td>
                                                        <td style="width: 200px">Roll No.</td>
                                                        <td style="width: 600px">Name</td>
                                                        <td style="width: 300px">In Time</td>
                                                        <td style="width: 300px">Out Time</td>
                                                        <td>status</td>
                                                    </tr>
                                                    </thead>
                                                    @php $sl=0; @endphp
                                                    @foreach($status->students as  $sta)
                                                        @php $sl++; @endphp
                                                        {{--{{$sta['unique_id']}}--}}
                                                        <tbody>
                                                        <tr>
                                                            <td>{{$sl}}</td>
                                                            <td>{{$sta['unique_id']}}</td>
                                                            <td>{{$sta['roll_number']}}</td>
                                                            <td>
                                                                <div class="avatar">
                                                                    <img src="{{$sta['photo']}}" alt="png">
                                                                </div>
                                                                {{$sta['name']}}
                                                            </td>
                                                            <td>
                                                                @if($status->status_name=="unassigned")
                                                                    N/A
                                                                @elseif($status->status_name=="Absent")
                                                                    N/A
                                                                @else
                                                                    {{\Carbon\Carbon::parse($sta['in_time'])->format('g:ia')}}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($status->status_name=="unassigned")
                                                                    N/A
                                                                @elseif($sta['out_time']!==null)
                                                                    {{\Carbon\Carbon::parse($sta['out_time'])->format('g:ia')}}
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <strong><span class="badge badge-danger" style="background-color: {{$status->status_color}}">{{$status->status_code}}</span></strong>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    @endforeach
                                                </table>
                                            @endforeach
                                        @endforeach
                                        </div>
                                    @endforeach
                                @elseif($findManageAttendance->type=='teacher')
                                @foreach($teacher_all_details  as  $tea)
                                    <div style="break-after:page">
                                        <h4 style="background-color: darkgreen; padding: 10px; color: white"> Date :{{$tea['day']}}{{--{{ \Carbon\Carbon::parse($tea['day'])->toFormattedDateString()}}--}}</h4>
                                        @foreach($tea['dates'] as $sta)
                                            <span> Status:{{$sta->status_name}}{{-- [{{$sta->teachers_count}}]--}}</span>
                                            <table class="table table-bordered table-striped table-condensed data-table">
                                                <thead>
                                                <tr>
                                                    <td style="width: 100px">Sl No.</td>
                                                    <td style="width: 400px">Unique Id</td>
                                                    <td style="width: 600px">Name</td>
                                                    <td style="width: 600px">In Time</td>
                                                    <td style="width: 600px">Out Time</td>
                                                    <td>status</td>
                                                </tr>
                                                </thead>
                                                @php $sl=0; @endphp
                                                @foreach($sta->teachers as  $tea)
                                                    @php $sl++; @endphp
                                                    <tbody>
                                                    <tr>
                                                        <td>{{$sl}}</td>
                                                        <td>{{$tea['unique_id']}}</td>
                                                        <td>{{$tea['name']}}</td>
                                                        <td>
                                                            @if($sta->status_name=="unassigned")
                                                                N/A
                                                            @elseif($sta->status_name=="Absent")
                                                                N/A
                                                            @else
                                                                {{\Carbon\Carbon::parse($tea->in_time)->format('g:ia')}}
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($sta->status_name=="unassigned")
                                                                N/A
                                                            @elseif($tea->out_time!==null)
                                                                {{\Carbon\Carbon::parse($tea->out_time)->format('g:ia')}}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td><strong><span class="badge badge-danger" style="background-color: {{$sta->status_color}}">{{$sta->status_code}}</span></strong></td>
                                                    </tr>
                                                    </tbody>
                                                @endforeach
                                            </table>
                                        @endforeach
                                        </div>
                                    @endforeach
                                @elseif($findManageAttendance->type=='staff')
                                    @foreach($staff_all_details  as  $tea)
                                        <div style="break-after:page">
                                            <h4 style="background-color: darkgreen; padding: 10px; color: white"> Date :{{$tea['day']}}</h4>
                                            @foreach($tea['dates'] as $sta)
                                                <span> Status:{{$sta->status_name}}</span>
                                                <table class="table table-bordered table-striped table-condensed data-table">
                                                    <thead>
                                                    <tr>
                                                        <td style="width: 100px">Sl No.</td>
                                                        <td style="width: 400px">Unique Id</td>
                                                        <td style="width: 600px">Name</td>
                                                        <td style="width: 600px">In Time</td>
                                                        <td style="width: 600px">Out Time</td>
                                                        <td>status</td>
                                                    </tr>
                                                    </thead>
                                                    @php $sl=0; @endphp
                                                    @foreach($sta->staffs as  $tea)
                                                        @php $sl++; @endphp
                                                        <tbody>
                                                        <tr>
                                                            <td>{{$sl}}</td>
                                                            <td>{{$tea['unique_id']}}</td>
                                                            <td>{{$tea['name']}}</td>
                                                            <td>
                                                                @if($sta->status_name=="unassigned")
                                                                    N/A
                                                                @elseif($sta->status_name=="Absent")
                                                                    N/A
                                                                @else
                                                                    {{\Carbon\Carbon::parse($tea->in_time)->format('g:ia')}}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($sta->status_name=="unassigned")
                                                                    N/A
                                                                @elseif($tea->out_time!==null)
                                                                    {{\Carbon\Carbon::parse($tea->out_time)->format('g:ia')}}
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                            <td><strong><span class="badge badge-danger" style="background-color: {{$sta->status_color}}">{{$sta->status_code}}</span></strong></td>
                                                        </tr>
                                                        </tbody>
                                                    @endforeach
                                                </table>
                                            @endforeach
                                        </div>
                                    @endforeach
                                @endif

                            </div>
                        </div>
                </div>
            </div>
    </div>
</div>

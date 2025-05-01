
@extends('layouts_new.master')

@section('custom-css')

     <style>
         .rotate {
             display:inline-block;
             filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
             -webkit-transform: rotate(270deg);
             -ms-transform: rotate(270deg);
             transform: rotate(270deg);
             height: 60px;
         }
     </style>
     <style>
         /* (A) TABLE WRAPPER */
         #demoDW {
             width: 100%;
             max-height: 500px;
             overflow: auto;
         }

         /* (B) STICKY HEADERS */
         #demoDT th {
             position: sticky;
             top: 0;
             z-index: 2;
         }
         #demoDT th[scope=row] {
             left: 0;
             z-index: 1;
         }

         #demoDT th { background: #e4ebff; }
         #demoDT td { background: #f9fafc; }
     </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row" style="text-align: center; font-size: 20px">
                    <div class="col-4">
                        <label class="text-white form-label" for="">From : </label>
                        {{Carbon\Carbon::parse($date)->format('D, M d,Y')}}
                    </div>
                    <div class="col-4">
                        <label class="text-white form-label" for="">To : </label>
                        {{Carbon\Carbon::parse($to_date)->format('D, M d,Y')}}
                    </div>
                </div>
            </div>
            <div class="box">
            <div class="box-body">
                <div class="container-fluid">
                    <div style="margin-top: 1%">
                        @if($findManageAttendance->type=='teacher')
                            @foreach($teacher_all_details  as  $teacher)
                            <h3 class="bg-warning-light" style="padding: 10px;">Category : {{$teacher->category}}</h3>
                            <div id="demoDW" class="table-responsive" style="height: 600px;overflow: scroll">
                                <table id="demoDT" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions text-center" style="text-align: center">
                                    <thead  class="text-nowrap">
                                    <tr>
                                        <th>Unique id</th>
                                        <th>Name</th>
                                        @for($i=0;$i<$diff_start_end;$i++)
                                            <th>
                                                {{--<span style="display: block;color: red">{{$dayDate[$i][0]}}</span>--}}

                                                <span class="rotate" style="display: block;color: red">{{Carbon\Carbon::parse($dayDate[$i][1])->format('M d')}}</span>

                                            </th>
                                        @endfor
                                    </tr>
                                    </thead>
                                    <tbody class="text-nowrap">
                                    @foreach($teacher->teachers  as  $tea)
                                        <tr>
                                            <td>{{$tea['id_no']}}</td>
                                            <th scope="row">{{$tea['tea_full_name']}}</th>
                                            @for($i=0;$i<$diff_start_end;$i++)
                                                <td>
                                                    {{\App\Services\MyHelper::getAttendanceStatus('teacher',$tea['id'],Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))}}
                                                </td>
                                            @endfor
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                                @endforeach
                        @elseif($findManageAttendance->type=='staff')
                            @foreach($staff_all_details  as  $sta)
                                    <h3 class="bg-warning-light" style="padding: 10px;">Category : {{$sta->category}}</h3>
                                    <div id="demoDW" class="table-responsive" style="height: 600px;overflow: scroll">
                                        <table id="demoDT" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions text-center" style="text-align: center">
                                            <thead class="text-nowrap">
                                            <tr>
                                                <th>Unique id</th>
                                                <th>Name</th>
                                                @for($i=0;$i<$diff_start_end;$i++)
                                                    <th>
                                                        {{--<span style="display: block;color: red">{{$dayDate[$i][0]}}</span>--}}

                                                        <span class="rotate" style="display: block;color: red">{{Carbon\Carbon::parse($dayDate[$i][1])->format('M d')}}</span>

                                                    </th>
                                                @endfor
                                            </tr>
                                            </thead>

                                            <tbody class="text-nowrap">
                                            @foreach($sta->staffs  as  $staff)
                                                <tr>
                                                    <td>{{$staff['id_no']}}</td>
                                                    <th scope="row">{{$staff['first_name']}} {{$staff['middle_name']}} {{$staff['last_name']}}</th>
                                                    @for($i=0;$i<$diff_start_end;$i++)
                                                        <td>
                                                            {{\App\Services\MyHelper::getAttendanceStatus('staff',$staff['id'],Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))}}
                                                        </td>
                                                    @endfor
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endforeach
                        @elseif($findManageAttendance->type=='student')
                            @foreach($sections_all_details  as  $tea)
                                        <div id="demoDW" class="table-responsive" style="height: 600px;overflow: scroll">
                                            <table id="demoDT" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions text-center" style="text-align: center">
                                                <thead class="text-nowrap">
                                                <tr>
                                                    <th>Roll No</th>
                                                    <th>Unique id</th>
                                                    <th>Class</th>
                                                    <th>Name</th>
                                                    @for($i=0;$i<$diff_start_end;$i++)
                                                        <th>
                                                            {{--<span style="display: block;color: red">{{$dayDate[$i][0]}}</span>--}}

                                                            <span class="rotate" style="display: block;color: red">{{Carbon\Carbon::parse($dayDate[$i][1])->format('M d')}}</span>

                                                        </th>
                                                    @endfor
                                                </tr>
                                                </thead>
                                                <tbody class="text-nowrap">
                                                @foreach($tea->students  as  $student)
                                                    <tr>
                                                        <td>{{$student['roll_number']}}</td>
                                                        <td>{{$student['id_no']}}</td>
                                                        <td>{{$student['class_section']}}</td>
                                                        <th scope="row">
                                                            {{$student['first_name']}} {{$student['middle_name']}} {{$student['last_name']}}{{-- <br> <span class="badge badge-pill badge-warning badge-sm">({{$tea->section}})</span>--}}
                                                        </th>
                                                        @for($i=0;$i<$diff_start_end;$i++)
                                                            @php
                                                                $InOut =  \App\Services\MyHelper::getAttendanceInOut('student',$student['id'],Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))
                                                            @endphp
                                                            <td>
                                                                {{\App\Services\MyHelper::getAttendanceStatus('student',$student['id'],Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))}}
                                                              {{--  <br>
                                                                @if($InOut <> 'N/A')
                                                                <span>In:{{\Carbon\Carbon::parse($InOut->in_time)->format('H:i:s')}}</span>
                                                                <br>
                                                                <span>Out:{{$InOut->out_time}}</span>
                                                                    @endif--}}
                                                            </td>
                                                        @endfor


                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endforeach
                        @endif

                </div>
            </div>
        </div>
        </div>
        </div>
    </div>

@endsection



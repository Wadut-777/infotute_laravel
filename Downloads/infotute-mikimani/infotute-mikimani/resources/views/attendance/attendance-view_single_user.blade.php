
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
                    {{--    <button class="btn btn-sm" onClick="doExport('#demoDT', {type: 'excel'});" style="background-color: green; color: white"> EXCEL </button>--}}

                        @if($findManageAttendance->type=='teacher')
                            @php
                                $Status = \App\Services\MyHelper::getAttendanceStatusCount('teacher',$students['id'],Carbon\Carbon::parse($date)->format('Y-m-d'),Carbon\Carbon::parse($to_date)->format('Y-m-d'));
$P_per = round(($Status[0]/$total_days)*100, 2) ;
$A_per = round(($Status[1]/$total_days)*100, 2) ;
                            @endphp
                            <div class="row">
                                <div class="col-4"></div>
                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-2">
                                            <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                <div class="box-body py-2 bg-info-light px-5">
                                                    <p class="fw-60 text-info">Total Days</p>
                                                </div>
                                                <div class="box-body" style="padding: 0">
                                                    <h6 class="countnm fs-5 m-0">{{$diff_start_end}}</h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-4">
                                            <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                <div class="box-body py-2 bg-info-light px-5">
                                                    <p class="fw-60 text-info">Total Working Days</p>
                                                </div>
                                                <div class="box-body"  style="padding: 0">
                                                    <h6 class="countnm fs-5 m-0">{{$total_days}}</h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-2">
                                            <a class="box box-link-shadow text-center pull-up"  style="border: 1px solid #05b2e7">
                                                <div class="box-body py-2 bg-info-light px-5">
                                                    <p class="fw-60 text-info">Present</p>
                                                </div>
                                                <div class="box-body"style="padding: 0">
                                                    <h6 class="countnm fs-5 m-0">{{$Status[0]}}<span style="font-size: small">({{$P_per}}%)</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-2">
                                            <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                <div class="box-body py-2 bg-info-light px-5">
                                                    <p class="fw-60 text-info">Absent</p>
                                                </div>
                                                <div class="box-body"style="padding: 0;">
                                                    <h6 class="countnm fs-5 m-0">{{$Status[1]}}<span style="font-size: small">({{$A_per}}%)</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="demoDW" class="table-responsive" {{--style="height: 600px;overflow: scroll"--}}>
                                <table id="demoDT" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions text-center" style="text-align: center">
                                    <thead class="text-nowrap">
                                    <tr>
                                        <th>Unique id</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        @for($i=0;$i<$diff_start_end;$i++)
                                            <th>
                                                <span class="rotate" style="display: block;color: red">{{Carbon\Carbon::parse($dayDate[$i][1])->format('M d')}}</span>
                                            </th>
                                        @endfor
                                    </tr>
                                    </thead>

                                    <tbody class="text-nowrap">
                                    <tr>
                                        <td>{{$students['id_no']}}</td>
                                        <th scope="row">
                                            {{$students['tea_full_name']}}
                                        </th>
                                        <th>{{$findManageAttendance->type}}</th>
                                    @for($i=0;$i<$diff_start_end;$i++)
                                            <td>
                                                {{\App\Services\MyHelper::getAttendanceStatus('teacher',$students['id'],Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))}}
                                            </td>
                                        @endfor


                                    </tr>
                                    </tbody>

                                </table>
                            </div>
                        @elseif($findManageAttendance->type=='staff')
                            <div id="demoDW" class="table-responsive" {{--style="height: 600px;overflow: scroll"--}}>
                                @php
                                    $Status = \App\Services\MyHelper::getAttendanceStatusCount('staff',$students['id'],Carbon\Carbon::parse($date)->format('Y-m-d'),Carbon\Carbon::parse($to_date)->format('Y-m-d'));
$P_per = round(($Status[0]/$total_days)*100, 2) ;
$A_per = round(($Status[1]/$total_days)*100, 2) ;
                                @endphp
                                <div class="row">
                                    <div class="col-4"></div>
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-2">
                                                <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                    <div class="box-body py-2 bg-info-light px-5">
                                                        <p class="fw-60 text-info">Total Days</p>
                                                    </div>
                                                    <div class="box-body" style="padding: 0">
                                                        <h6 class="countnm fs-5 m-0">{{$diff_start_end}}</h6>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                    <div class="box-body py-2 bg-info-light px-5">
                                                        <p class="fw-60 text-info">Total Working Days</p>
                                                    </div>
                                                    <div class="box-body"  style="padding: 0">
                                                        <h6 class="countnm fs-5 m-0">{{$total_days}}</h6>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-2">
                                                <a class="box box-link-shadow text-center pull-up"  style="border: 1px solid #05b2e7">
                                                    <div class="box-body py-2 bg-info-light px-5">
                                                        <p class="fw-60 text-info">Present</p>
                                                    </div>
                                                    <div class="box-body"style="padding: 0">
                                                        <h6 class="countnm fs-5 m-0">{{$Status[0]}}<span style="font-size: small">({{$P_per}}%)</span></h6>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-2">
                                                <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                    <div class="box-body py-2 bg-info-light px-5">
                                                        <p class="fw-60 text-info">Absent</p>
                                                    </div>
                                                    <div class="box-body"style="padding: 0;">
                                                        <h6 class="countnm fs-5 m-0">{{$Status[1]}}<span style="font-size: small">({{$A_per}}%)</span></h6>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <table id="demoDT" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions text-center" style="text-align: center">
                                    <thead class="text-nowrap">
                                    <tr>
                                        <th>Unique id</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        @for($i=0;$i<$diff_start_end;$i++)
                                            <th>
                                              <span class="rotate" style="display: block;color: red">{{Carbon\Carbon::parse($dayDate[$i][1])->format('M d')}}</span>
                                            </th>
                                        @endfor
                                    </tr>
                                    </thead>

                                    <tbody class="text-nowrap">
                                    <tr>
                                        <td>{{$students['id_no']}}</td>
                                        <th scope="row">
                                            {{$students['staff_full_name']}}
                                        </th>
                                        <th>{{$findManageAttendance->type}}</th>
                                        @for($i=0;$i<$diff_start_end;$i++)
                                            <td>
                                                {{\App\Services\MyHelper::getAttendanceStatus('staff',$students['id'],Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))}}
                                            </td>
                                        @endfor
                                    </tr>
                                    </tbody>

                                </table>
                            </div>
                        @elseif($findManageAttendance->type=='student')
                            @php
                                $Status = \App\Services\MyHelper::getAttendanceStatusCount('student',$students['id'],Carbon\Carbon::parse($date)->format('Y-m-d'),Carbon\Carbon::parse($to_date)->format('Y-m-d'));
$P_per = round(($Status[0]/$total_days)*100, 2) ;
$A_per = round(($Status[1]/$total_days)*100, 2) ;
$H_per = round(($Status[2]/$total_days)*100, 2) ;
                            @endphp
                            <div class="row">
                                <div class="col-4"></div>
                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-2">
                                            <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                <div class="box-body py-2 bg-info-light px-5">
                                                    <p class="fw-60 text-info">Total Days</p>
                                                </div>
                                                <div class="box-body" style="padding: 0">
                                                    <h6 class="countnm fs-5 m-0">{{$diff_start_end}}</h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-4">
                                            <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                <div class="box-body py-2 bg-info-light px-5">
                                                    <p class="fw-60 text-info">Total Working Days</p>
                                                </div>
                                                <div class="box-body"  style="padding: 0">
                                                    {{--<h6 class="countnm fs-5 m-0">{{$total_days}}</h6>--}}
                                                    <h6 class="countnm fs-5 m-0">{{$diff_start_end-($Status[2]+$sundays)}}</h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-2">
                                            <a class="box box-link-shadow text-center pull-up"  style="border: 1px solid #05b2e7">
                                                <div class="box-body py-2 bg-info-light px-5">
                                                    <p class="fw-60 text-info">Present</p>
                                                </div>
                                                <div class="box-body"style="padding: 0">
                                                    <h6 class="countnm fs-5 m-0">{{$Status[0]}}<span style="font-size: small">({{$P_per}}%)</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-2">
                                            <a class="box box-link-shadow text-center pull-up" style="border: 1px solid #05b2e7">
                                                <div class="box-body py-2 bg-info-light px-5">
                                                    <p class="fw-60 text-info">Absent</p>
                                                </div>
                                                <div class="box-body"style="padding: 0;">
                                                    <h6 class="countnm fs-5 m-0">{{$Status[1]}}<span style="font-size: small">({{$A_per}}%)</span></h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h3 class="bg-warning-light" style="padding: 10px;">Class : {{$students['class_section']}}</h3>
                            <div id="demoDW" class="table-responsive" {{--style="height: 600px;overflow: scroll"--}}>
                                <table id="demoDT" class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions text-center" style="text-align: center">
                                    <thead class="text-nowrap">
                                    <tr>
                                        <th>Unique id</th>
                                        <th>Roll No</th>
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
                                    <tr>
                                        <td>{{$students['id_no']}}</td>
                                        <td>{{$students['roll_number']}}</td>
                                        <th scope="row">
                                            {{$students['std_full_name']}}
                                        </th>
                                        @for($i=0;$i<$diff_start_end;$i++)
                                            <td>
                                                {{\App\Services\MyHelper::getAttendanceStatus('student',$students['id'],Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))}}
                                            </td>
                                        @endfor


                                    </tr>
                                    </tbody>

                                </table>
                            </div>
                        @endif
                    </div>
            </div>
        </div>
        </div>
    </div>
@endsection
        @section('custom-script')
          {{--  <script src="{{URL::asset('new_UI/FileSaver.min.js')}}"></script>
            <script src="{{URL::asset('new_UI/xlsx.core.min.js')}}"></script>
            <script src="{{URL::asset('new_UI/jspdf.umd.min.js')}}"></script>
            <script src="{{URL::asset('new_UI/tableExport.js')}}"></script>
        <script type="text/javaScript">
            function doExport(selector, params) {
                const options = {

                    tableName: 'Table name'
                };

                jQuery.extend(true, options, params);

                $(selector).tableExport(options);
            }
        </script>--}}
@endsection

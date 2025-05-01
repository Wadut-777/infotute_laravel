@extends('layouts_new.master')
@section('title')
    Student Details
@endsection
@section('custom-css')
    <style>
        .red {
            color: red;
        }
        .field-disabled {
            border: none;
            padding-left: 7px;
        }
    </style>
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Students</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("Admission-Applications")}}">Applications</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Home</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3">
                    @include('students.side_profile_menu_new')
                </div>

                <div class="col-xl-9 mt-2">
                   @include('students.student-details1_topbar')
                    <div class="col-sm-12 col-lg-12 mt-2">
                        <div class="box">
                            <div class="box-header with-border bg-success text-white">
                               {{-- <h4 class="box-title">Timetable (TimeSet : {{ $sectionTimeSet->tsName }})  <span style="color: #29d720">For {{$class_details->name}} ({{$section_details->name}})</span></h4>--}}

                                {{-- <i class="fa fa-plus" aria-hidden="true" style="" data-toggle="modal" data-target="#selectTeacher"></i> --}}
                            </div>
                            <div class="box-body">
                                <div id="demoDW"  class="table-responsive" style="height: 600px;overflow: scroll">
                                    <table id="demoDT" class="table time-table text-center" style="text-align: center">
                                        <thead class="text-nowrap">
                                        <tr>
                                            <th width="50">Day</th>
                                            @foreach ($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                                <th>
                                                        <span
                                                            style="display: block">{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                                    <span
                                                        style="display: block">{{ \Carbon\Carbon::parse($singleSectionTimeSetPeriod->start_time)->format('h:i') }}
                                                            -
                                                            {{ \Carbon\Carbon::parse($singleSectionTimeSetPeriod->end_time)->format('h:i') }}</span>
                                                </th>
                                            @endforeach

                                        </tr>
                                        </thead>
                                        <tbody class="text-nowrap">

                                        @for($i=0;$i<$diff_start_end;$i++)
                                            @php
                                                $holiday  =   \App\Services\MyHelper::checkHoliday($dayDate[$i][1]);
                                            @endphp
                                            <tr>
                                                <th scope="row" class="text-nowrap" style="font-weight: 600">
                                                    @if($holiday==1)
                                                        <span style="display: block;color: red">{{$dayDate[$i][0]}}</span>
                                                        <span style="display: block;color: red">{{$dayDate[$i][1]}}</span>
                                                    @else
                                                        <span style="display: block">{{$dayDate[$i][0]}}</span>
                                                        <span style="display: block">{{$dayDate[$i][1]}}</span>
                                                    @endif
                                                </th>

                                                @foreach ($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                                    @php $check   =  0;@endphp
                                                    @php $count   =  0;@endphp
                                                    @php $tID     =  null;@endphp
                                                    @php $subID   =  null;@endphp
                                                    @php $roomID  =  null;@endphp
                                                    @php $pid     =  null;@endphp
                                                    @php $category_short_code = null;@endphp
                                                    @foreach ($retrieveSectionTimeTables as $retrieveSingleSectionTimeTables)
                                                        @if ($retrieveSingleSectionTimeTables->period_id == $singleSectionTimeSetPeriod->id && $retrieveSingleSectionTimeTables->day == $dayDate[$i][0]  && $retrieveSingleSectionTimeTables->date == \Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))
                                                            @php $check   =  1; @endphp
                                                            @php $count++; @endphp
                                                            @php $tID[]     =  $retrieveSingleSectionTimeTables->teacher_id;  @endphp
                                                            @php $subID[]   =  $retrieveSingleSectionTimeTables->subject_id;  @endphp
                                                            @php $roomID[]  =  $retrieveSingleSectionTimeTables->room_id;  @endphp
                                                            @php $pid[]  =  $retrieveSingleSectionTimeTables->id;  @endphp
                                                            @php $category_short_code[]  =  $retrieveSingleSectionTimeTables->category_short_code;  @endphp
                                                        @endif
                                                    @endforeach

                                                    @if ($check == 1)
                                                        <td @if ($holiday<>1  && $singleSectionTimeSetPeriod->break <> 1) class="droppableTimeSlot ui-droppable" @endif>
                                                            @if ($holiday==1)
                                                                <span style="color: #ff0000">Holiday</span>
                                                            @elseif($singleSectionTimeSetPeriod->break == 1)
                                                                <span style="color: #ff0000">{{$singleSectionTimeSetPeriod->period_name}}</span>
                                                            @else
                                                                <div id="droppableTimeSlotPeriod{{ $singleSectionTimeSetPeriod->id }}{{ $dayDate[$i][0] }}"
                                                                     class="card droppableTimeSlot ui-droppable" style="border:1px solid grey">
                                                                        <span class="period"
                                                                              hidden>{{ $singleSectionTimeSetPeriod->id }}</span>
                                                                    <span class="periodName"
                                                                          hidden>{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                                                    <span class="day"
                                                                          hidden>{{ $dayDate[$i][0] }}</span>
                                                                    <span class="date"
                                                                          hidden>{{ $dayDate[$i][1] }}</span>
                                                                    @if ($count == 1)
                                                                        @php $tname = App\Services\MyHelper::getUserDetail('teacher',$tID[0]) @endphp
                                                                        @php $teachers_details = App\Services\MyHelper::singleUserDetail($tID[0], 'teacher') @endphp
                                                                        @php $sname = App\Services\MyHelper::subjectDetails($subID[0]) @endphp
                                                                        @php $rname = App\Services\MyHelper::schoolRoomName($roomID[0]) @endphp



                                                                        <div id="pId{{ $pid[0] }}">

                                                                            <div class="position-relative">
                                                                                <div style="float: left" class="position-absolute">
                                                                                    @if($category_short_code[0])
                                                                                        <span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">{{$category_short_code[0]}}</span>
                                                                                    @endif
                                                                                </div>
                                                                                <img class="avatar avatar-lg rounded-circle bg-warning-light"
                                                                                     src="{{ $teachers_details['photo_thumbnail'] }}"
                                                                                     alt="">
                                                                                 <button type="button" class="btn-close position-absolute top-0 end-0 btn-custom-close" aria-label="Close"></button>
                                                                                @if($edit)
                                                                                    <span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" style="margin-top:5px; margin-right: 56px; color: red"
                                                                                             aria-hidden="true"
                                                                                             style=" color: red; padding-left: 5px; cursor: pointer;"
                                                                                             data-pid="{{ $pid[0] }}"
                                                                                             data-periodid="{{ $singleSectionTimeSetPeriod->id }}"
                                                                                             data-day="{{ $dayDate[$i][0] }}"
                                                                                             data-date="{{ $dayDate[$i][1] }}"
                                                                                             data-periodname="{{ $singleSectionTimeSetPeriod->period_name }}"></i></span>
                                                                                @endif
                                                                            </div>
                                                                            <div>
                                                                                <b>
                                                                                    <h6
                                                                                        style="margin-bottom: 0rem; margin-top: 2px">
                                                                                        {{ $teachers_details['first_name'] . ' ' . $teachers_details['last_name'] }}
                                                                                    </h6>
                                                                                </b>
                                                                            </div>
                                                                            <div class="badge badge-pill badge-warning">
                                                                                {{ $sname }}
                                                                            </div>
                                                                            <div class="text-success text-bold">
                                                                                Room No.: {{ $rname }}
                                                                            </div>


                                                                        </div>

                                                                    @else

                                                                        <div class="outer-box box-outline-secondary">
                                                                            <div id="carouselExampleControls{{$i.$pid[0]}}" class="carousel slide" data-bs-ride="carousel">
                                                                                <div class="carousel-inner">

                                                                                    <div id="carouselExampleControls{{ $i . $pid[0] }}"
                                                                                         class="carousel slide" data-ride="carousel">
                                                                                        <div class="carousel-inner"
                                                                                             style="min-width: 200px">




                                                                                            @for ($j = 0; $j < $count; $j++)
                                                                                                @php $tname = App\Services\MyHelper::getUserDetail('teacher',$tID[$j]) @endphp
                                                                                                @php $teachers_details1 = App\Services\MyHelper::singleUserDetail($tID[$j], 'teacher') @endphp
                                                                                                @php $sname = App\Services\MyHelper::subjectDetails($subID[$j]) @endphp
                                                                                                @php $rname = App\Services\MyHelper::schoolRoomName($roomID[$j]) @endphp


                                                                                                @if ($j == 0)
                                                                                                    <div class="carousel-item active"
                                                                                                         id="pId{{ $pid[$j] }}">
                                                                                                        @else
                                                                                                            <div class="carousel-item"
                                                                                                                 id="pId{{ $pid[$j] }}">
                                                                                                                @endif

                                                                                                                <div class="position-relative">
                                                                                                                    <div style="float: left" class="position-absolute">
                                                                                                                        @if($category_short_code[$j])
                                                                                                                            <span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">{{$category_short_code[$j]}}</span>
                                                                                                                        @endif
                                                                                                                    </div>
                                                                                                                    <img class="avatar avatar-lg rounded-circle bg-warning-light"
                                                                                                                         src="{{ $teachers_details1['photo_thumbnail'] }}"
                                                                                                                         alt="">

                                                                                                                </div>
                                                                                                                @if($edit)
                                                                                                                    <i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" style="margin-right: 56px; color: red"
                                                                                                                       aria-hidden="true"
                                                                                                                       style=" color: red; padding-left: 5px;cursor: pointer;"
                                                                                                                       data-pid="{{ $pid[$j] }}"
                                                                                                                       data-periodid="{{ $singleSectionTimeSetPeriod->id }}"
                                                                                                                       data-day="{{ $dayDate[$i][0] }}"
                                                                                                                       data-date="{{ $dayDate[$i][1] }}"
                                                                                                                       data-periodName="{{ $singleSectionTimeSetPeriod->period_name }}"></i>
                                                                                                                @endif
                                                                                                                <div>
                                                                                                                    <b>
                                                                                                                        <h6
                                                                                                                            style="margin-bottom: 0rem; padding-top: 5px">
                                                                                                                            {{ $teachers_details1['first_name'] . ' ' . $teachers_details1['last_name'] }}
                                                                                                                        </h6>
                                                                                                                    </b>
                                                                                                                </div>
                                                                                                                <div class="badge badge-pill badge-warning">
                                                                                                                    {{ $sname }}
                                                                                                                </div>
                                                                                                                <div class="text-success text-bold">
                                                                                                                    Room No.: {{ $rname }}
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            @endfor

                                                                                                    </div>
                                                                                                    <a class="carousel-control-prev"
                                                                                                       href="#carouselExampleControls{{ $i . $pid[0] }}"
                                                                                                       role="button" data-bs-slide="prev">
                                                                        <span class="carousel-control-prev-icon"
                                                                              aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-left"
                                                                                   aria-hidden="true"></i> </span></span>
                                                                                                        <span class="sr-only">Previous</span>
                                                                                                    </a>
                                                                                                    <a class="carousel-control-next"
                                                                                                       href="#carouselExampleControls{{ $i . $pid[0] }}"
                                                                                                       role="button" data-bs-slide="next">
                                                                        <span class="carousel-control-next-icon"
                                                                              aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-right"
                                                                                   aria-hidden="true"></i> </span></span>
                                                                                                        <span class="sr-only">Next</span>
                                                                                                    </a>
                                                                                        </div>


                                                                                        @endif
                                                                                    </div>
                                                            @endif
                                                        </td>
                                                    @else
                                                        <td @if ($holiday<>1 && $singleSectionTimeSetPeriod->break <> 1) class="droppableTimeSlot ui-droppable" @endif>
                                                            @if ($holiday==1)
                                                                <span style="color: #ff0000">Holiday</span>
                                                            @elseif($singleSectionTimeSetPeriod->break == 1)
                                                                <span style="color: #ff0000">{{$singleSectionTimeSetPeriod->period_name}}</span>
                                                            @else
                                                                <div id="droppableTimeSlotPeriod{{ $singleSectionTimeSetPeriod->id }}{{ $dayDate[$i][0] }}">
                                                                    <span class="period" hidden>{{ $singleSectionTimeSetPeriod->id }}</span>
                                                                    <span class="periodName" hidden>{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                                                    <span class="day" hidden>{{ $dayDate[$i][0] }}</span>
                                                                    <span class="date" hidden>{{ $dayDate[$i][1] }}</span>
                                                                    <span class="periodType" hidden></span>
                                                                    <div id="hidden12Monday">Drop Teacher</div>
                                                                </div>
                                                            @endif
                                                        </td>
                                                    @endif
                                                @endforeach
                                            </tr>
                                        @endfor

                                        </tbody>
                                    </table>
                                </div>
                                <!-- table-responsive -->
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
                    $('#home_student').removeClass("active show");
                    $('#class_schedule').addClass("active show");
                })
            </script>
@endsection

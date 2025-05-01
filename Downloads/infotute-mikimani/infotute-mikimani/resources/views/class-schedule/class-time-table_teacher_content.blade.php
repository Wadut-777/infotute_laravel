<div class="row">
    <div class="col-12" >
        <div class="box">

            <div class="page page-3" {{--style="padding: 1%; break-after:page; width: 210mm; height: 297mm; border: 2px solid black"--}}>
                <div class="box-header without-border">
                    <h4 class="box-title bg-success text-white" style="/*margin-top: 18%*/">Teacher Name : {{$name}}</h4>
                </div>
                <div class="box-body">
                    <div id=""  class="table-responsive" style="height: 100%">
                        <table id="" class="table table-bordered time-table text-center" style="text-align: center">
                            <thead class="text-nowrap">
                            <tr>
                                <th style="font-size:12px;">Day</th>
                                @foreach ($sectionTimeSetPeriod as $singleSectionTimeSetPeriod)
                                    <th>
                                    <span
                                        style="display: block; font-size:12px">{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                        <span style="display: block; font-size:12px">{{ \Carbon\Carbon::parse($singleSectionTimeSetPeriod->start_time)->format('h:i') }}-{{ \Carbon\Carbon::parse($singleSectionTimeSetPeriod->end_time)->format('h:i') }}</span>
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
                                            <span style="display: block;color: red; font-size:12px">{{$dayDate[$i][0]}}</span>
                                            <span style="display: block;color: red; font-size:12px">{{$dayDate[$i][1]}}</span>
                                        @else
                                            <span style="display: block; font-size:12px">{{$dayDate[$i][0]}}</span>
                                            <span style="display: block;  font-size:12px">{{$dayDate[$i][1]}}</span>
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
                                                    <span style="color: #ff0000; font-size:12px">{{$singleSectionTimeSetPeriod->period_name}}</span>
                                                @else
                                                    <div id="droppableTimeSlotPeriod{{ $singleSectionTimeSetPeriod->id }}{{ $dayDate[$i][0] }}"
                                                         class="card droppableTimeSlot ui-droppable" style="border:none">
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



                                                            <div id="pId{{ $pid[0] }}" style="padding: 0px; width: 3px">
                                                                <div class="position-relative">
                                                                    <div style="float: left" class="position-absolute">
                                                                        @if($category_short_code[0])
                                                                            <span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">{{$category_short_code[0]}}</span>
                                                                        @endif
                                                                    </div>
                                                                    {{--<img class="avatar avatar-lg rounded-circle bg-warning-light"
                                                                         src="{{ $teachers_details['photo_thumbnail'] }}"
                                                                         alt="">--}}
                                                                    {{-- <button type="button" class="btn-close position-absolute top-0 end-0 btn-custom-close" aria-label="Close"></button> --}}
                                                                    @if($edit)
                                                                        <span><i class="fa fa-times-circle deletePeriodAlloted position-absolute top-0 end-0" style="margin-top:5px; margin-right: 56px; color: red;"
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
                                                                    @foreach ($retrieveSectionTimeTables as $retrieveSingleSectionTimeTables)
                                                                        @if ($retrieveSingleSectionTimeTables->period_id == $singleSectionTimeSetPeriod->id && $retrieveSingleSectionTimeTables->day == $dayDate[$i][0]  && $retrieveSingleSectionTimeTables->date == \Carbon\Carbon::parse($dayDate[$i][1])->format('Y-m-d'))
                                                                            <b>
                                                                                <h6
                                                                                    style="margin-bottom: 0rem; margin-top: 2px;  font-size:12px">
                                                                                    {{$retrieveSingleSectionTimeTables->section_code}}
                                                                                </h6>
                                                                            </b>
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                                <div class="text-success text-bold"  style="font-size:12px">
                                                                    {{ $sname }}
                                                                </div>
                                                                <div class="text-success text-bold" style="font-size:12px">
                                                                    Room No.: {{ $rname }}
                                                                </div>


                                                            </div>

                                                        @else

                                                            <div class="outer-box box-outline-secondary">
                                                                <div id="carouselExampleControls{{$i.$pid[0]}}" class="" data-bs-ride="carousel">
                                                                    <div class="carousel-inner">

                                                                        <div id="carouselExampleControls{{ $i . $pid[0] }}"
                                                                             class="" data-ride="carousel">
                                                                            <div class=""
                                                                                 style="/*min-width: 200px*/">




                                                                                @for ($j = 0; $j < $count; $j++)
                                                                                    @php $tname = App\Services\MyHelper::getUserDetail('teacher',$tID[$j]) @endphp
                                                                                    @php $teachers_details1 = App\Services\MyHelper::singleUserDetail($tID[$j], 'teacher') @endphp
                                                                                    @php $sname = App\Services\MyHelper::subjectDetails($subID[$j]) @endphp
                                                                                    @php $rname = App\Services\MyHelper::schoolRoomName($roomID[$j]) @endphp


                                                                                    @if ($j == 0)
                                                                                        <div class=""
                                                                                             id="pId{{ $pid[$j] }}">
                                                                                            @else
                                                                                                <div class=""
                                                                                                     id="pId{{ $pid[$j] }}">
                                                                                                    @endif

                                                                                                    <div class="position-relative">
                                                                                                        <div style="float: left" class="position-absolute">
                                                                                                            @if($category_short_code[$j])
                                                                                                                <span style="color: white; background-color:#6772e4; padding:1px 6px; border-radius:4px">{{$category_short_code[$j]}}</span>
                                                                                                            @endif
                                                                                                        </div>
                                                                                                        {{--<img class="avatar avatar-lg rounded-circle bg-warning-light"
                                                                                                             src="{{ $teachers_details1['photo_thumbnail'] }}"
                                                                                                             alt="">--}}

                                                                                                    </div>

                                                                                                    <div>
                                                                                                        <b>
                                                                                                            <h6
                                                                                                                style="margin-bottom: 0rem; padding-top: 5px; font-size: 6px">
                                                                                                                {{ $teachers_details1['first_name'] /*. ' ' . $teachers_details1['last_name']*/ }}
                                                                                                            </h6>
                                                                                                        </b>
                                                                                                    </div>
                                                                                                    <div class="text-success text-bold" style="font-size: 6px">
                                                                                                        {{ $sname }}
                                                                                                    </div>
                                                                                                    <div class="text-success text-bold" style="font-size: 6px">
                                                                                                        Room No.: {{ $rname }}
                                                                                                    </div>
                                                                                                </div>
                                                                                                @endfor

                                                                                        </div>
                                                                                        {{--  <a class="carousel-control-prev"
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
                                                                                          </a>--}}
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
                                                    <span style="color: #ff0000; font-size:12px">{{$singleSectionTimeSetPeriod->period_name}}</span>
                                                @else
                                                    <div id="droppableTimeSlotPeriod{{ $singleSectionTimeSetPeriod->id }}{{ $dayDate[$i][0] }}">
                                                        <span class="period" hidden>{{ $singleSectionTimeSetPeriod->id }}</span>
                                                        <span class="periodName" hidden>{{ $singleSectionTimeSetPeriod->period_name }}</span>
                                                        <span class="day" hidden>{{ $dayDate[$i][0] }}</span>
                                                        <span class="date" hidden>{{ $dayDate[$i][1] }}</span>
                                                        <span class="periodType" hidden></span>
                                                        <div id="hidden12Monday" style="font-size:12px"></div>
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
                </div>
            </div>
        </div>
    </div>


</div>



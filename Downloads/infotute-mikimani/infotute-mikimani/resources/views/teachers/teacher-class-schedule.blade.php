<div class="box">
    <div class="box-header">
        {{--                                <h4 class="box-title">Class Schedule {{$findManageAttendance->subject_wise}}</h4>--}}
        <h4 class="box-title">Class Schedule</h4>
    </div>
    <div class="box-body">
        <div class="owl-carousel owl-theme">
            @if(count($section))
                @foreach($section as $time)
                    <div class="item box mb-0 bg-success-light">
                        <div class="box-body">
                            @if($findManageAttendance->subject_wise==1)
                                <a href="{{route('period-attendance',[$time->id])}}" style="color: #828282">
                                    @endif
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <p class="hover-primary text-success mb-1 text-nowrap" style="font-size: 0.9vw">{{$time->period_name}}</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="hover-primary text-success mb-1 text-nowrap" style="font-size: 0.9vw">{{$time->room_number}}</p>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <span class="text-dark tooltip--triangle shortDisplay text-ellipse" data-limit="10" title="{{$time->subject}}" data-bs-toggle="tooltip" data-tooltip="{{$time->subject}}" style="font-size: 0.8vw">{{$time->subject}}</span>
                                        </div>
                                        <div class="col-6">
                                            <span class="text-dark tooltip--triangle shortDisplay  text-nowrap" data-limit="20" data-tooltip="{{$time->class_code}} ( {{$time->section_code}} )" style="font-size: 0.8vw">{{$time->class_code}} ( {{$time->section_code}} )</span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6">
                                            <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" aria-hidden="true" style="color: lightgreen; font-size: 0.9vw"></span>
                                                {{\Carbon\Carbon::parse($time->start_time)->format('g:i A')}}</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" aria-hidden="true" style="color: red; font-size: 0.9vw"></span>
                                                {{\Carbon\Carbon::parse($time->end_time)->format('g:i A')}}</p>
                                        </div>
                                    </div>
                                </a>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

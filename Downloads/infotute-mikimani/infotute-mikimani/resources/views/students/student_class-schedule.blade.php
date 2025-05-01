{{--<div class="box">
    <div class="box-body">
        <div class="news-slider owl-carousel owl-sl">
            <div class="d-flex align-items-center mb-0 be-3 border-danger">
                <div class="d-flex flex-column flex-grow-1 fw-500">
                    <div class="row mt-1">
                        <div class="col-6">
                            <p class="hover-primary text-success mb-1 fs-14">P1</p>
                        </div>
                        <div class="col-6">
                            <p class="hover-primary text-success mb-1 fs-14">Room No.</p>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6">
                            <span class="text-dark fs-16">English</span>
                        </div>
                        <div class="col-6">
                            <span class="text-dark fs-16">Johen Deo</span>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-6">
                            <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                11 A.M</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                12 P.M</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center mb-0 be-3 border-danger">
                <div class="d-flex flex-column flex-grow-1 fw-500">
                    <div class="row mt-1">
                        <div class="col-6">
                            <p class="hover-primary text-success mb-1 fs-14">P1</p>
                        </div>
                        <div class="col-6">
                            <p class="hover-primary text-success mb-1 fs-14">Room No.</p>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6">
                            <span class="text-dark fs-16">English</span>
                        </div>
                        <div class="col-6">
                            <span class="text-dark fs-16">Johen Deo</span>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6">
                            <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                11 A.M</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                12 P.M</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center mb-0 be-3 border-danger">
                <div class="d-flex flex-column flex-grow-1 fw-500">
                    <div class="row mt-1">
                        <div class="col-6">
                            <p class="hover-primary text-success mb-1 fs-14">P1</p>
                        </div>
                        <div class="col-6">
                            <p class="hover-primary text-success mb-1 fs-14">Room No.</p>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6">
                            <span class="text-dark fs-16">English</span>
                        </div>
                        <div class="col-6">
                            <span class="text-dark fs-16">Johen Deo</span>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6">
                            <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                11 A.M</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                12 P.M</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center mb-0 be-3 border-danger">
                <div class="d-flex flex-column flex-grow-1 fw-500">
                    <div class="row mt-1">
                        <div class="col-6">
                            <p class="hover-primary text-success mb-1 fs-14">P1</p>
                        </div>
                        <div class="col-6">
                            <p class="hover-primary text-success mb-1 fs-14">Room No.</p>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6">
                            <span class="text-dark fs-16">English</span>
                        </div>
                        <div class="col-6">
                            <span class="text-dark fs-16">Johen Deo</span>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-6">
                            <p class="mb-0"><span class="fa fa-clock-o" style="color: lightgreen"></span>
                                11 A.M</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-0"><span class="fa fa-clock-o" style="color: red"></span>
                                12 P.M</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>--}}
<div class="box">
        <div class="box-body">
            <div class="owl-carousel owl-theme">
                @if(count($timeTable))
                    @foreach($timeSets as $sets)
                        @foreach($timeTable as $time)
                            @if($sets['break'] == 0)
                                @if($sets->id == $time['period_id'])
                                    @php
                                        $teacher = \App\Services\MyHelper::getUserDetail('teacher',$time['teacher_id'])
                                    @endphp
                                    <div class="item box mb-0 bg-success-light">
                                        <div class="box-body">
                                            <div class="row mt-1">
                                                <div class="col-6">
                                                    <p class="hover-primary text-success mb-1" style="font-size: 0.9vw">
                                                        {{$time['period']}}
                                                        @foreach($attendance as $att)
                                                            @if($att->period_id == $time['period_id'])
                                                                <span class="present" style="background: {{$att->status_color}}">{{$att->status_code}}</span>
                                                            @endif
                                                        @endforeach
                                                    </p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="hover-primary text-success mb-1 text-nowrap" style="font-size: 0.9vw">
                                                        {{$time['room']}}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <span class="text-dark tooltip--triangle shortDisplay text-ellipse" data-limit="8" data-bs-toggle="tooltip" title="{{$time['subject']}} ( {{$time['subject_type']}} )" data-tooltip="{{$time['subject']}} ( {{$time['subject_type']}} )" style="font-size: 0.8vw">{{$time['subject']}}</span>
                                                </div>
                                                <div class="col-6">
                                                    <span class="text-dark tooltip--triangle shortDisplay" data-limit="9" data-bs-toggle="tooltip" title="{{$teacher}}" data-tooltip="{{$teacher}}"  style="font-size: 0.8vw">{{$teacher}}</span>
                                                </div>
                                            </div>
                                            <div class="row mt-1">
                                                <div class="col-6">
                                                    <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" style="color: lightgreen; font-size: 0.9vw"></span>
                                                        {{\Carbon\Carbon::parse($time['start_time'])->format('g:i A')}}</p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" style="color: red; font-size: 0.9vw"></span>
                                                        {{\Carbon\Carbon::parse($time['end_time'])->format('g:i A')}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @break
                                @endif
                            @else
                                <div class="item box mb-0 bg-success-light">
                                    <div class="box-body">
                                        <p class="lead" style="color: red; font-size: 0.9vw">{{$sets['period_name'] }}</p>
                                        <div class="row mt-1">
                                            <div class="col-6">
                                                <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" aria-hidden="true" style="color: lightgreen; font-size: 0.9vw"></span>
                                                    {{\Carbon\Carbon::parse($sets['start_time'])->format('g:i A')}}</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-0 text-nowrap" style="font-size: 0.9vw"><span class="fa fa-clock-o" aria-hidden="true" style="color: red; font-size: 0.9vw"></span>
                                                    {{\Carbon\Carbon::parse($sets['end_time'])->format('g:i A')}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @break
                            @endif
                        @endforeach
                    @endforeach
                @endif
            </div>
        </div>
    </div>


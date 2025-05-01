@extends('layouts.UI.master')
@section('title')
    Dashboard
@endsection

@section('custom-css')
    <style>
        .MultiCarousel { float: left; overflow: hidden; padding: 15px; width: 100%;
            /*position:relative;*/
        }
        /*.MultiCarousel{ Height: 145px;}*/
        .MultiCarousel {
            Height: inherit;
        }
        .MultiCarousel .MultiCarousel-inner
        {
            transition: 1s ease all;
            float: left;
            /*transform: translateX(35px)!important;*/
            /*width: 3346.67px!important;*/
        }
        .MultiCarousel .MultiCarousel-inner .item { float: left;}
        .MultiCarousel .MultiCarousel-inner .item > div {
            text-align: left;
            padding: 10px;
            /*margin: 10px;*/
            background: #f1f1f1;
            color: #666;
            border: 1px solid #e2e3e8;
        }
        /*.MultiCarousel .MultiCarousel-inner .item > div { text-align: center; padding:10px; margin:10px; background:#f1f1f1; color:#666;}*/
        .MultiCarousel .leftLst, .MultiCarousel .rightLst { position:absolute; border-radius:50%;top:calc(50% - 20px); }
        .MultiCarousel .leftLst { left:0; }
        .MultiCarousel .rightLst { right:0; }

        .MultiCarousel .leftLst.over, .MultiCarousel .rightLst.over { pointer-events: none; background:#ccc; }
        .lead {
            font-size: 15px;
            font-weight: 600;
            color: #6772e4;
        }
        p{
            margin-bottom: 1px;
        }
        .rr
        {
            float: right;
            color: red;
        }

        .card-body1 {
            -ms-flex: 1 1 auto;
            /* flex: 1 1 auto; */
            margin: 0;
            /* padding: 1.5rem 1.5rem; */
            position: relative;
            padding-left: 20px;
            padding-right: 20px;
        }

        .date {
            width: 100%;
            text-align: center;
            font-size: 20px;
        }
        .date, .hr, .min, .sec, .colon {
            color: var(--text);
            text-shadow: 0 0 10px var(--shadow-1), 0 0 15px var(--shadow-2), 0 0 20px var(--shadow-2);
        }
        .hr, .min, .sec, .colon {
            width: 18%;
            float: left;
            text-align: center;
            font-size: 35px;
            font-weight: bold;
        }
        .toggle-btn {
            width: 40px;
            height: 25px;
            border-radius: 25px;
            position: absolute;
            top: 50px;
            right: 50px;
            background: var(--toggle);
        }
        .toggle-btn .control {
            width: 19px;
            height: 19px;
            border-radius: 25px;
            position: relative;
            top: 3px;
            background: var(--toggle-control);
        }
        .dark .toggle-btn .control {
            float: right;
            right: 3px;
        }
        .light .toggle-btn .control {
            left: 3px;
        }
        .toggle-btn .light-txt, .toggle-btn .dark-txt {
            position: absolute;
            top: -100%;
        }
        .toggle-btn .light-txt {
            left: -80%;
            color: var(--light-txt);
        }
        .toggle-btn .dark-txt {
            left: 80%;
            color: var(--dark-txt);
        }

        .glow
        {
            text-shadow: 1px 1px 6px white;
        }

        .present
        {
            float: right;
            padding: 5px;
            border-radius: 5px;
            font-size: 11px;
            color: white;
        }
    </style>
@endsection

@section('main-content')
    <div class="container-fluid">
        {{--        <div class="page-header">--}}
        {{--        </div>--}}

        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xl-6">
                <div class="card" style="background: #00B4DB;background: -webkit-linear-gradient(to right, #0083B0, #00B4DB);background: linear-gradient(to right, #0083B0, #00B4DB);">
                    <div class="card-body">
                        <div class="float-left hidden-xs d-flex ml-6">
                            @php $type     =   Auth::user()->user_type;    @endphp
                            @php $type_id  =   Auth::user()->user_id;    @endphp
                            @if(($type==="student")||($type==="staff")||($type==="teacher"))
                                @php $myDetails    =   \App\Services\MyHelper::singleUserDetail($type_id,$type) @endphp
                                <img src="{{$myDetails['photo']}}" alt="" class="avatar avatar-xxl brround mr-2">
                            @elseif($type==="parent")

                            @elseif($type==="admin")
                                <img src="" alt="" class="avatar avatar-xxl brround mr-2">
                            @elseif($type==="super_admin")
                                <img src="{{URL::asset('assets/infotute/infotute_logo.png')}}" alt="" class="avatar avatar-xxl brround mr-2">
                            @endif

                            <div class="align-items-center mt-2" style="margin-left: 28px;color: white;font-size: 20px">
                                {{--<span>Hi, {{$username->username}}</span>--}}
                                <span>Hi, </span>
                                <span>

                                    @if(($type==="student")||($type==="staff")||($type==="teacher"))
                                        {{$myDetails['first_name']}} {{$myDetails['last_name']}}
                                    @elseif($type==="admin")
                                        Admin
                                    @elseif($type == "parent")
                                        @php $myDetails = \App\Services\MyHelper::singleUserDetail($type_id,$type) @endphp
                                        {{$myDetails}}
                                    @elseif($type==="super_admin")
                                        Super Admin
                                    @endif
                                </span>
                                <div style="color: white;font-size: 30px;">Welcome Back!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xl-6">
                <div class="card" style="background: #0F2027;background: -webkit-linear-gradient(to right, #2C5364, #203A43, #0F2027);background: linear-gradient(to right, #2C5364, #203A43, #0F2027);">
                    <div class="card-body">
                        <div class="col-12" style="color: white">
                            <div class="clock">
                                <div class="date glow"></div>
                                <div class="hr glow"></div>
                                <div class="colon glow">:</div>
                                <div class="min glow"></div>
                                <div class="colon glow">:</div>
                                <div class="sec glow"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{--        timetable--}}
        @if(\Illuminate\Support\Facades\Auth::user()->user_type != "super_admin")
            <div class="row ">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body1">
                            <div class="MultiCarousel" data-items="1,3,5,6" data-slide="1" id="MultiCarousel"  data-interval="1000">
                                <div class="MultiCarousel-inner">
                                    @if(\Illuminate\Support\Facades\Auth::user()->user_type == "student")
                                        @if(count($timeTable))
                                            @foreach($timeSets as $sets)
                                                @foreach($timeTable as $time)
                                                    @if($sets['break'] == 0)
                                                        @if($sets->id == $time['period_id'])
                                                            @php
                                                                $teacher = \App\Services\MyHelper::getUserDetail('teacher',$time['teacher_id'])
                                                            @endphp
                                                            <div class="item">
                                                                <div class="pad15">
                                                                    <p class="lead">
                                                                        {{$time['period']}}
                                                                        @foreach($attendance as $att)
                                                                            @if($att->period_id == $time['period_id'])
                                                                                <span class="present" style="background: {{$att->status_color}}">{{$att->status_code}}</span>
                                                                            @endif
                                                                        @endforeach
                                                                    </p>
                                                                    <p><span class="tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time['subject']}} ( {{$time['subject_type']}} )">{{$time['subject']}}</span></p>
                                                                    <p><span class="tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$teacher}}">{{$teacher}}</span></p>
                                                                    <p>{{$time['room']}}</p>
                                                                    <p style="color: #00b907"><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($time['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($time['end_time'])->format('g:i A')}}</p>
                                                                </div>
                                                            </div>
                                                            @break
                                                        @endif
                                                    @else
                                                        <div class="item">
                                                            <div class="pad15" style="padding-top: 43px;padding-bottom: 43px;text-align: center;">
                                                                <p class="lead" style="color: red">{{$sets['period_name'] }}</p>
                                                                <p style="color: #00b907"><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($sets['start_time'])->format('g:i A')}} - {{\Carbon\Carbon::parse($sets['end_time'])->format('g:i A')}}</p>
                                                            </div>
                                                        </div>
                                                        @break
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        @endif
                                    @elseif(\Illuminate\Support\Facades\Auth::user()->user_type == "teacher")
                                        @if(count($section))
                                            @foreach($section as $time)
                                                <div class="item">
                                                    <div class="pad15">
                                                        <a href="{{route('period-attendance',[$time->id])}}" style="color: #828282">
                                                            <p class="lead">{{$time->period_name}}</p>
                                                            <p><span class="tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time->subject}}">{{$time->subject}}</span></p>
                                                            <p><span class="tooltip--triangle shortDisplay" data-limit="20" data-tooltip="{{$time->class_code}} ( {{$time->section_code}} )">{{$time->class_code}} ( {{$time->section_code}} )</span></p>
                                                            <p>{{$time->room_number}}</p>
                                                            <p style="color: #00b907"><i class="fa fa-clock-o" aria-hidden="true"></i> {{\Carbon\Carbon::parse($time->start_time)->format('g:i A')}} - {{\Carbon\Carbon::parse($time->end_time)->format('g:i A')}}</p>
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    @endif
                                </div>
                                <a class="btn  leftLst"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                                <a class="btn  rightLst"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endif

        {{--        student,teacher,staff count--}}
{{--        @if($username->user_type == "super_admin")--}}
        @can('finance-dashboard')
            @if(!in_array('finance-dashboard', \Illuminate\Support\Facades\Session::get('block_permissions')))
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xl-3">
                        <div class="card" style="background: #24C6DC;background: -webkit-linear-gradient(to right, #514A9D, #24C6DC);background: linear-gradient(to right, #514A9D, #24C6DC);">
                            <div class="card-body">
                                <div class="" style="color: white">
                                    <p style="font-size: 24px;font-weight: bold"><i class="fa fa-users" aria-hidden="true"></i> Students</p>
                                    <p style="font-size: 16px;font-weight: bold">Total<span style="float: right">{{count($student)}}</span></p>
                                    <p style="font-size: 16px;font-weight: bold">Present<span style="float: right">{{$student_present}}</span></p>
                                    <p style="font-size: 16px;font-weight: bold">Absent<span style="float: right">{{count($student)-$student_present}}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xl-3">
                        <div class="card" style="background: #159957;background: -webkit-linear-gradient(to right, #155799, #159957);background: linear-gradient(to right, #155799, #159957);">
                            <div class="card-body">
                                <div class="" style="color: white">
                                    <p style="font-size: 25px;font-weight: bold"><i style="color: white" class="mdi mdi-account-multiple custom-icon" aria-hidden="true"></i> Teachers</p>
                                    <p style="font-size: 16px;font-weight: bold">Total<span style="float: right">{{count($teacher)}}</span></p>
                                    <p style="font-size: 16px;font-weight: bold">Present<span style="float: right">{{$teacherPresent}}</span></p>
                                    <p style="font-size: 16px;font-weight: bold">Absent<span style="float: right">{{count($teacher)-$teacherPresent}}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xl-3">
                        <div class="card" style="background: #c0392b;background: -webkit-linear-gradient(to right, #8e44ad, #c0392b);background: linear-gradient(to right, #8e44ad, #c0392b);">
                            <div class="card-body">
                                <div class="" style="color: white">
                                    <p style="font-size: 25px;font-weight: bold"><i style="color: white" class="mdi mdi-account-settings custom-icon" aria-hidden="true"></i> Staff</p>
                                    <p style="font-size: 16px;font-weight: bold">Total<span style="float: right">{{count($staff)}}</span></p>
                                    <p style="font-size: 16px;font-weight: bold">Present<span style="float: right">{{$staff_present}}</span></p>
                                    <p style="font-size: 16px;font-weight: bold">Absent<span style="float: right">{{count($staff)-$staff_present}}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xl-3">
                        <div class="card" style="background: #c0392b;background: -webkit-linear-gradient(to right, #8e44ad, #c0392b);background: linear-gradient(to right, #8e44ad, #c0392b);">
                            <div class="card-body">
                                <div class="" style="color: white">
                                    <p style="font-size: 25px;font-weight: bold"><i style="color: white" class="mdi mdi-account-settings custom-icon" aria-hidden="true"></i> Online</p>
                                    <p style="font-size: 16px;font-weight: bold">Teachers<span style="float: right">{{$user['teachers']}}</span></p>
                                    <p style="font-size: 16px;font-weight: bold">Parents<span style="float: right">{{$user['parents']}}</span></p>
                                    <p style="font-size: 16px;font-weight: bold">Staffs<span style="float: right">{{$user['staffs']}}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endcan

        {{--        finance and library card--}}
        <div class="row">
            @can('finance-read')
                @if(!in_array('finance-read', \Illuminate\Support\Facades\Session::get('block_permissions')))

                    <div class="col-lg-6 col-sm-12">
                        <div class="card ">
                            <div class="card-body">
                                <div class="">
                                    <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-inr" aria-hidden="true"></i> Finance</p>
                                    <p>Amount to be received<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i><span id="grandInvoiceAmount">loading</span></span></p>
                                    <p style="color: green">Amount received till date<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="grandInvoiceAmountReceived">loading</span></span></p>
                                    <p style="color: #ff8f8f">Unpaid<span style="float: right" ><i class="fa fa-inr" aria-hidden="true"></i> <span id="grandInvoiceAmountUnpaid">loading</span></span></p>
                                    <p style="color: red">Overdue<span style="float: right"><i class="fa fa-inr" aria-hidden="true"></i> NA</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan
            <div class="col-lg-6 col-sm-12">
                <div class="card ">
                    <div class="card-body">
                        <div class="">
                            <p style="font-size: 24px;color: #6772e4;font-weight: bold"><i class="fa fa-book" aria-hidden="true"></i> Library</p>
                            @if($username->user_type == "super_admin")
                                <p>Total Books<span style="float: right">{{count($library)}}</span></p>
                                <p>Available Books<span style="float: right">{{count($libraryAvailable)}}</span></p>
                                <p style="color: green">Issued Books<span style="float: right">{{count($libraryIssue)}}</span></p>
                                <p style="color: #ff8f8f">Pending Books<span style="float: right">{{count($libraryPending)}}</span></p>
                            @else
                                <p style="color: green">Issued Books<span style="float: right">{{count($libraryIssue)}}</span></p>
                                <p style="color: #ff8f8f">Pending Books<span style="float: right">{{count($libraryPending)}}</span></p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        $(document).ready(function () {


            @can('finance-read')
            @if(!in_array('finance-read', \Illuminate\Support\Facades\Session::get('block_permissions')))
            axios({
                method  : 'get',
                url     : "retrieve-fees-summary",
                params  : {
                },
            })
                .then(function (response) {
                    //console.log(response.data);
                    let myData  =   response.data;
                    $('#grandInvoiceAmount').text(myData.grandInvoiceAmount);
                    $('#grandInvoiceAmountReceived').text(myData.grandInvoiceAmountReceived);
                    $('#grandInvoiceAmountUnpaid').text(myData.grandInvoiceAmountUnpaid);
                })
                .catch(function (error) {

                });
            @endif
            @endcan


            var itemsMainDiv = ('.MultiCarousel');
            var itemsDiv = ('.MultiCarousel-inner');
            var itemWidth = "";

            $('.leftLst, .rightLst').click(function () {
                var condition = $(this).hasClass("leftLst");
                if (condition)
                    click(0, this);
                else
                    click(1, this)
            });

            ResCarouselSize();

            $(window).resize(function () {
                ResCarouselSize();
            });

            //this function define the size of the items
            function ResCarouselSize() {
                var incno = 0;
                var dataItems = ("data-items");
                var itemClass = ('.item');
                var id = 0;
                var btnParentSb = '';
                var itemsSplit = '';
                var sampwidth = $(itemsMainDiv).width();
                var bodyWidth = $('body').width();
                $(itemsDiv).each(function () {
                    id = id + 1;
                    var itemNumbers = $(this).find(itemClass).length;
                    btnParentSb = $(this).parent().attr(dataItems);
                    itemsSplit = btnParentSb.split(',');
                    $(this).parent().attr("id", "MultiCarousel" + id);


                    if (bodyWidth >= 1200) {
                        incno = itemsSplit[3];
                        itemWidth = sampwidth / incno;
                    }
                    else if (bodyWidth >= 992) {
                        incno = itemsSplit[2];
                        itemWidth = sampwidth / incno;
                    }
                    else if (bodyWidth >= 768) {
                        incno = itemsSplit[1];
                        itemWidth = sampwidth / incno;
                    }
                    else {
                        incno = itemsSplit[0];
                        itemWidth = sampwidth / incno;
                    }
                    $(this).css({ 'transform': 'translateX(0px)', 'width': itemWidth * itemNumbers });
                    $(this).find(itemClass).each(function () {
                        $(this).outerWidth(itemWidth);
                    });

                    $(".leftLst").addClass("over");
                    $(".rightLst").removeClass("over");

                });
            }


            //this function used to move the items
            function ResCarousel(e, el, s) {
                var leftBtn = ('.leftLst');
                var rightBtn = ('.rightLst');
                var translateXval = '';
                var divStyle = $(el + ' ' + itemsDiv).css('transform');
                var values = divStyle.match(/-?[\d\.]+/g);
                var xds = Math.abs(values[4]);
                if (e == 0) {
                    translateXval = parseInt(xds) - parseInt(itemWidth * s);
                    $(el + ' ' + rightBtn).removeClass("over");

                    if (translateXval <= itemWidth / 2) {
                        translateXval = 0;
                        $(el + ' ' + leftBtn).addClass("over");
                    }
                }
                else if (e == 1) {
                    var itemsCondition = $(el).find(itemsDiv).width() - $(el).width();
                    translateXval = parseInt(xds) + parseInt(itemWidth * s);
                    $(el + ' ' + leftBtn).removeClass("over");

                    if (translateXval >= itemsCondition - itemWidth / 2) {
                        translateXval = itemsCondition;
                        $(el + ' ' + rightBtn).addClass("over");
                    }
                }
                $(el + ' ' + itemsDiv).css('transform', 'translateX(' + -translateXval + 'px)');
            }

            //It is used to get some elements from btn
            function click(ell, ee) {
                var Parent = "#" + $(ee).parent().attr("id");
                var slide = $(Parent).attr("data-slide");
                ResCarousel(ell, Parent, slide);
            }

        });


        // execute function clock()
        clock();

        // execute function clock() every 1 second
        // 1000 milliseconds = 1 second
        setInterval( clock, 1000 );

        function clock() {

            // a crete date object
            var d = new Date();

            // get year
            var year = d.getFullYear().toString().padStart(2, '0');

            // get month - from 0 to 11
            var month = ( d.getMonth() + 1 ).toString().padStart(2, '0');

            // get day of the month - from 1 to 31
            var day = d.getDate().toString().padStart(2, '0');

            // get day of the week - from 0 to 6
            // get name of the weekday, 0 = Sunday, 1 = Monday, 2 = Tuesday, ...
            switch ( d.getDay() ) {
                case 1:
                    var weekDay = 'MON'; break;
                case 2:
                    var weekDay = 'TUE'; break;
                case 3:
                    var weekDay = 'WED'; break;
                case 4:
                    var weekDay = 'THU'; break;
                case 5:
                    var weekDay = 'FRI'; break;
                case 6:
                    var weekDay = 'SAT'; break;
                case 0:
                    var weekDay = 'SUN'; break;
            }

            // add leading zero
            var hr = d.getHours().toString().padStart(2, '0');

            var ampm = hr >= 12 ? 'pm' : 'am';
            hr = hr % 12;
            hr = hr ? hr : 12; // the hour '0' should be '12'

            var min = d.getMinutes().toString().padStart(2, '0');
            var sec = d.getSeconds().toString().padStart(2, '0');

            // set content of date
            //document.querySelector('.date').innerHTML = year + '-' + month + '-' + day + ' ' + weekDay;
            document.querySelector('.date').innerHTML =  weekDay + ' ' + day + '-' + month + '-' +year ;

            // set content of hour
            document.querySelector('.hr').innerHTML = hr;

            // set content of minute
            document.querySelector('.min').innerHTML = min;

            // set content of second
            document.querySelector('.sec').innerHTML = ampm;

            //document.querySelector('.ampm').innerHTML = ampm;
        }

    </script>
@endsection


{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')
@section('title')
    Student Attendance
@endsection
@section('custom-css')
    <style>

     /*   .wrapper {
            margin: 15px auto;
            max-width: 1100px;
        }*/

       /* .container-calendar {
            background: #ffffff;
            padding: 15px;
            max-width: 575px;
            margin: 0 auto;
            overflow: auto;
        }

        .button-container-calendar button {
            cursor: pointer;
            display: inline-block;
            zoom: 1;
            background: #00a2b7;
            color: #fff;
            border: 1px solid #0aa2b5;
            border-radius: 4px;
            padding: 5px 10px;
        }

        .table-calendar {
            border-collapse: collapse;
            width: 100%;
        }

        .table-calendar td, .table-calendar th {
            padding: 5px;
            border: 1px solid #e2e2e2;
            text-align: center;
            vertical-align: top;
        }

        .date-picker.selected {
            font-weight: bold;
            outline: 1px dashed #00BCD4;
        }

        .date-picker.selected span {
            border-bottom: 2px solid currentColor;
        }

        !* sunday *!
        .date-picker:nth-child(1) {
            color: red;
        }

        !* friday *!
        .date-picker:nth-child(6) {
            color: green;
        }

        #monthAndYear {
            text-align: center;
            margin-top: 0;
        }

        .button-container-calendar {
            position: relative;
            margin-bottom: 1em;
            overflow: hidden;
            clear: both;
        }

        #previous {
            float: left;
        }

        #next {
            float: right;
        }

        .footer-container-calendar {
            margin-top: 1em;
            border-top: 1px solid #dadada;
            padding: 10px 0;
        }

        .footer-container-calendar select {
            cursor: pointer;
            display: inline-block;
            zoom: 1;
            background: #ffffff;
            color: #585858;
            border: 1px solid #bfc5c5;
            border-radius: 3px;
            padding: 5px 1em;
        }*/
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
                                    <li class="breadcrumb-item active" aria-current="page">Attendance</li>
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
                        <div class="box text-dark">
                            <div class="card-body">
                                {{--<div id='calendar'></div>--}}
             {{--                   {!! $calendar->calendar() !!}
                                {!! $calendar->script() !!}--}}

                                <div id="calendar-Co4xw8rm"></div>
                                <div id="calendarrrr"></div>

                                {{--<div class="wrapper">
                                    <div class="container-calendar">
                                        <h3 id="monthAndYear"></h3>
                                        <div class="button-container-calendar">
                                            <button id="previous" onclick="previous()">&#8249;</button>
                                            <button id="next" onclick="next()">&#8250;</button>
                                        </div>
                                        <table class="table-calendar" id="calendar" data-lang="en">
                                            <thead id="thead-month"></thead>
                                            <tbody id="calendar-body"></tbody>
                                        </table>
                                        <div class="footer-container-calendar">
                                            <label for="month">Jump To: </label>
                                            <select id="month" onchange="jump()">
                                                <option value=0>Jan</option>
                                                <option value=1>Feb</option>
                                                <option value=2>Mar</option>
                                                <option value=3>Apr</option>
                                                <option value=4>May</option>
                                                <option value=5>Jun</option>
                                                <option value=6>Jul</option>
                                                <option value=7>Aug</option>
                                                <option value=8>Sep</option>
                                                <option value=9>Oct</option>
                                                <option value=10>Nov</option>
                                                <option value=11>Dec</option>
                                            </select>
                                            <select id="year" onchange="jump()"></select>
                                        </div>
                                    </div>
                                </div>--}}

                            </div>
                        </div>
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
        var array = @json($attendance_status);

        console.log("arrayarrayarrayarrayarrayarrayarrayarrayarray");
        console.log(array);
    </script>
    <script>
        $(function() {
            $('#home_student').removeClass("active show");
            $('#attendance').addClass("active show");

            /*$('#calendar').fullCalendar({
                // put your options and callbacks here
            })*/

        });
        $(document).ready(function(){
            /*$('#calendar-Co4xw8rm').fullCalendar({"header":{"left":"prev,next today","center":"title","right":"month,agendaWeek,agendaDay"},"eventLimit":true,"firstday":1,"events":[
                    {
                        title: 'All Day Event',
                        start: '2023-02-02'
                    },
                ]});*/
        });

        $("#calendar-Co4xw8rm").fullCalendar({
            "header":{"left":"prev,next today","center":"title","right":"month,agendaWeek,agendaDay"},"eventLimit":true,"firstday":1,"events":[],

            dayRender: function(date, cell) {
                const mydate= new Date(date);
                console.log("bbbbbbbbbbbbbbb")
                console.log(date)
                console.log(cell)
                /* cell.css("background-color", "red");*/
                let currentDate =   mydate.getFullYear()+"-"+(mydate.getMonth()+1).toString().padStart(2, "0")+"-"+mydate.getDate().toString().padStart(2, "0");
                /*document.cookie = "currentDate = " + currentDate;*/
                console.log(currentDate);
                let status_code = ""
                let in_time = ""
                let out_time = ""
                array.forEach(
                    function (item) {
                        console.log(currentDate+"==="+item['attendance_date'])
                        console.log("currentDate===item['attendance_date']")
                        console.log(currentDate===item['attendance_date'])
                        if (currentDate===item['attendance_date']){
                            console.log(item)
                            console.log(item['status_code'])
                            status_code = item['status_code']
                            in_time = item['in_time']
                            out_time = item['out_time']
                            if (in_time){
                                in_time = in_time.split(" ")[1]
                            }
                            if (out_time){
                                out_time = out_time.split(" ")[1]
                            }

                            /*console.log(typeof in_time)*/
                        }

                    }
                );

                cell.append(
                    '<div style="height:100% ;border: 1px solid red; ">'+
                    '<span class="badge badge-pill badge-danger" style="margin-top: 10%">'+status_code+'</span>'

                    +'<div class="col-12" style="margin-top:20%">'+
                    '<div>In: '+in_time+'</div>'+
                    '</div>'+
                    '<div class="col-12">'+
                    '<div>Out: '+out_time+'</div>'+
                    '</div>'+
                    '</div>'
                );
            }

        });

        $('.fc-prev-button').click(function(){
            var get_month= $('#calendar-Co4xw8rm').fullCalendar('getDate');
            var prev_month = get_month.format("M");
            var prev_year = get_month.format("Y");

            axios({
                method  : 'get',
                url     : "{{route("attendance-change-month",$sId)}}/?month="+prev_month+"&year="+prev_year,
                data  : {
                    prev_month   :   prev_month,
                    prev_year    :   prev_year
                },
            })
                .then(function (response) {
                    // $("html").html(response.request.response);
                    console.log('miki');
                    console.log(response.data.attendance_status);

                    /*$('#calendar-Co4xw8rm').empty()
                    $("#calendarrrr").fullCalendar({
                        "header":{"left":"prev,next today","center":"title","right":"month,agendaWeek,agendaDay"},"eventLimit":true,"firstday":1,"events":[],

                        dayRender: function(date, cell) {
                            const mydate= new Date(date);
                            /!* cell.css("background-color", "red");*!/
                            let currentDate =   mydate.getFullYear()+"-"+(mydate.getMonth()+1).toString().padStart(2, "0")+"-"+mydate.getDate().toString().padStart(2, "0");
                            /!*document.cookie = "currentDate = " + currentDate;*!/
                            console.log(currentDate);
                            let status_code = ""
                            let in_time = ""
                            let out_time = ""

                            $.each(response.data.attendance_status,function (index,floorObj){
                                console.log(floorObj.status_code);
                                if(floorObj.attendance_date === currentDate){
                                    status_code = floorObj['status_code']
                                    in_time = floorObj['in_time']
                                    out_time = floorObj['out_time']
                                    if (in_time){
                                        in_time = in_time.split(" ")[1]
                                    }
                                    if (out_time){
                                        out_time = out_time.split(" ")[1]
                                    }
                                    cell.append(
                                        '<div style="height:100% ;border: 1px solid red; ">'+
                                        '<span class="badge badge-pill badge-danger" style="margin-top: 10%">'+status_code+'</span>'

                                        +'<div class="col-12" style="margin-top:20%">'+
                                        '<div>In: '+in_time+'</div>'+
                                        '</div>'+
                                        '<div class="col-12">'+
                                        '<div>Out: '+out_time+'</div>'+
                                        '</div>'+
                                        '</div>'
                                    );
                                }
                            });
                        }

                    });*/

                })
                .catch(function (error) {

                });
        });

        $('.fc-next-button').click(function(){
            var get_month= $('#calendar-Co4xw8rm').fullCalendar('getDate');
            var next_month = get_month.format("M");
            var next_year = get_month.format("Y");
            console.log('aaaaaaaaaaaaaaaaaaaa');
            console.log(next_month,next_year);
            axios({
                method  : 'get',
                url     : "{{route("attendance",[$sId,$sess_id])}}/?month="+next_month+"&year="+next_year,
                data  : {
                    next_month   :   next_month,
                    next_year    :   next_year
                },
            })
                .then(function (response) {
                    console.log(response.request().response);
                    console.log($("html", response).html());
                    // $("html").html($("html", response).html());
                })
                .catch(function (error) {

                });
        });



       /* function generate_year_range(start, end) {
            var years = "";
            for (var year = start; year <= end; year++) {
                years += "<option value='" + year + "'>" + year + "</option>";
            }
            return years;
        }

        today = new Date();
        currentMonth = today.getMonth();
        currentYear = today.getFullYear();
        selectYear = document.getElementById("year");
        selectMonth = document.getElementById("month");


        createYear = generate_year_range(1970, 2050);
        /!** or
         * createYear = generate_year_range( 1970, currentYear );
         *!/

        document.getElementById("year").innerHTML = createYear;

        var calendar = document.getElementById("calendar");
        var lang = calendar.getAttribute('data-lang');

        var months = "";
        var days = "";

        var monthDefault = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

        var dayDefault = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];

        if (lang == "en") {
            months = monthDefault;
            days = dayDefault;
        } else if (lang == "id") {
            months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
            days = ["Ming", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"];
        } else if (lang == "fr") {
            months = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
            days = ["dimanche", "lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi"];
        } else {
            months = monthDefault;
            days = dayDefault;
        }


        var $dataHead = "<tr>";
        for (dhead in days) {
            $dataHead += "<th data-days='" + days[dhead] + "'>" + days[dhead] + "</th>";
        }
        $dataHead += "</tr>";

        //alert($dataHead);
        document.getElementById("thead-month").innerHTML = $dataHead;


        monthAndYear = document.getElementById("monthAndYear");
        showCalendar(currentMonth, currentYear);



        function next() {
            currentYear = (currentMonth === 11) ? currentYear + 1 : currentYear;
            currentMonth = (currentMonth + 1) % 12;
            showCalendar(currentMonth, currentYear);
        }

        function previous() {
            currentYear = (currentMonth === 0) ? currentYear - 1 : currentYear;
            currentMonth = (currentMonth === 0) ? 11 : currentMonth - 1;
            showCalendar(currentMonth, currentYear);
        }

        function jump() {
            currentYear = parseInt(selectYear.value);
            currentMonth = parseInt(selectMonth.value);
            showCalendar(currentMonth, currentYear);
        }

        function showCalendar(month, year) {

            var firstDay = ( new Date( year, month ) ).getDay();

            tbl = document.getElementById("calendar-body");


            tbl.innerHTML = "";


            monthAndYear.innerHTML = months[month] + " " + year;
            selectYear.value = year;
            selectMonth.value = month;

            // creating all cells
            var date = 1;
            var abc = "in 9:00";
            var abcd = "out 2:00";
            var abcde = " ";
            for ( var i = 0; i < 6; i++ ) {

                var row = document.createElement("tr");


                for ( var j = 0; j < 7; j++ ) {
                    if ( i === 0 && j < firstDay ) {
                        cell = document.createElement( "td" );
                        cellText = document.createTextNode("");
                        cell.appendChild(cellText);
                        row.appendChild(cell);
                    } else if (date > daysInMonth(month, year)) {
                        break;
                    } else {
                        cell = document.createElement("td");
                        cell.setAttribute("data-date", date);
                        cell.setAttribute("data-abc", abc);
                        cell.setAttribute("data-month", month + 1);
                        cell.setAttribute("data-year", year);
                        cell.setAttribute("data-month_name", months[month]);
                        cell.className = "date-picker";
                        cell.innerHTML = "<span>" + date +''+abcde+''+abc+''+abcd+ "</span>";

                        if ( date === today.getDate() && year === today.getFullYear() && month === today.getMonth() ) {
                            cell.className = "date-picker selected";
                        }
                        row.appendChild(cell);
                        date++;
                    }


                }

                tbl.appendChild(row);
            }

        }

        function daysInMonth(iMonth, iYear) {
            return 32 - new Date(iYear, iMonth, 32).getDate();
        }*/
    </script>

@endsection


@extends('layouts_new.master')
@section('custom-head')
    <title>School Calendar</title>
@endsection
@section('custom-css')

    <style>
        .rheaGap
        {
            padding: 7px;
        }
        .wholeSpace
        {
            padding: 10px;
        }
        body {
            overflow-y: scroll !important;
        }

        .dropbtn {
            color: #4CAF50;
            font-size: 26px;
            border: none;
            cursor: pointer;
        }

        .dropdown {

            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {background-color: #f1f1f1}

        .dropdown:hover .dropdown-content {
            display: block;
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
                            <img src="{{asset("/new_UI/images/events.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">School Calender</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">School Calender</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">School Calender</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-8 col-md-6">
                    <div class="card m-b-20">
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            {!! $calendar->calendar() !!}
                                            {!! $calendar->script() !!}
                                            {{--<div id='calendar1'></div>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <h3>Your Events</h3>
                        </div>
                        <div class="col-md-6 mt-10">
                            <div class="dropdown">
                                <i class="fa fa-plus-circle dropbtn" aria-hidden="true"></i>
                                <div class="dropdown-content">
                                    <a class="" data-bs-toggle="modal" data-bs-target="#addnotice"  style="padding: 12px 20px;">Add New Notice</a>
                                    <a href="{{route('events')}}" style="padding: 12px 20px;">Add New Event</a>
                                    <a class="" data-bs-toggle="modal" data-bs-target="#modalHoliday" style="padding: 12px 20px;">Add New Holiday</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box">
                            <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                                <!-- Nav tabs -->
                                <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                                    <li class="nav-item "> <a href="#navpills-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">Today</a></li>

                                    <li class="nav-item"> <a href="#navpills-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Week</a> </li>

                                    <li class="nav-item"> <a href="#navpills-3" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Month</a> </li>
                                </ul>
                            </div>
                            <div class="box-body pt-2">
                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <div id="navpills-1" class="tab-pane active">
                                        <h4 class="box-header">Events</h4>
                                        @foreach($todays_events as $event)
                                        <div class="box">
                                            <div class="box-body" style="background-color: rgba(105,188,245,0.89)">
                                                <div class="row">
                                                    @php
                                                        $day = Carbon\Carbon::now()->format('d-m-Y');
                                                    @endphp
                                                    <div class="col-8">{{\Carbon\Carbon::createFromFormat('d-m-Y', $day)->format('l')}}</div>
                                                    <div class="col-4">
                                                        {{\Carbon\Carbon::parse($event->start_date)->format('d-m-Y')}} to {{\Carbon\Carbon::parse($event->end_date)->format('d-m-Y')}}
                                                    </div>
                                                    <h3><b>{{$event->title}}</b></h3>
                                                    <h3>{{$event->category}}</h3>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        <h4 class="box-header">Holidays</h4>
                                        @foreach($todays_holiday as $holiday)
                                            <div class="box">
                                                <div class="box-body" style="background-color: rgba(245,73,111,0.89)">
                                                        <div class="row">
                                                            @php
                                                                $day = Carbon\Carbon::now()->format('d-m-Y');
                                                            @endphp
                                                            <div class="col-8">{{\Carbon\Carbon::createFromFormat('d-m-Y', $day)->format('l')}}</div>
                                                            <div class="col-4">
                                                                {{\Carbon\Carbon::parse($holiday->date)->format('d-m-Y')}} to {{\Carbon\Carbon::parse($holiday->end_date)->format('d-m-Y')}}
                                                            </div>
                                                            <h3><b>{{$holiday->title}}</b></h3>
                                                            <h3>{{$holiday->description}}</h3>
                                                        </div>
                                                    </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div id="navpills-2" class="tab-pane">
                                        <h4 class="box-header">Events</h4>
                                        @foreach($events_week as $evn)
                                            <div class="box">
                                                <div class="box-body" style="background-color: rgba(105,188,245,0.89)">
                                                    <div class="row">
                                                        @php
                                                            $day_week = \Carbon\Carbon::parse($evn->start_date)->format('d-m-Y');
                                                        @endphp
                                                        <div class="col-8">{{\Carbon\Carbon::createFromFormat('d-m-Y', $day_week)->format('l')}}</div>
                                                        <div class="col-4">
                                                            {{\Carbon\Carbon::parse($evn->start_date)->format('d-m-Y')}} to {{\Carbon\Carbon::parse($evn->end_date)->format('d-m-Y')}}
                                                        </div>
                                                        <h3><b>{{$evn->title}}</b></h3>
                                                        <h3>{{$evn->category}}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        <h4 class="box-header">Holidays</h4>
                                        @foreach($holiday_week as $holiday)
                                            <div class="box">
                                                <div class="box-body" style="background-color: rgba(245,73,111,0.89)">
                                                    <div class="row">
                                                        @php
                                                            $day_week = \Carbon\Carbon::parse($holiday->date)->format('d-m-Y');
                                                        @endphp
                                                        <div class="col-8">{{\Carbon\Carbon::createFromFormat('d-m-Y', $day_week)->format('l')}}</div>
                                                        <div class="col-4">
                                                            {{\Carbon\Carbon::parse($holiday->date)->format('d-m-Y')}} to {{\Carbon\Carbon::parse($holiday->end_date)->format('d-m-Y')}}
                                                        </div>
                                                        <h3><b>{{$holiday->title}}</b></h3>
                                                        <h3>{{$holiday->description}}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div id="navpills-3" class="tab-pane">
                                        <h4 class="box-header">Events</h4>
                                    @foreach($events_month as $evn)
                                            <div class="box">
                                                <div class="box-body" style="background-color: rgba(105,188,245,0.89)">
                                                    <div class="row">
                                                        @php
                                                            $day_month = \Carbon\Carbon::parse($evn->start_date)->format('d-m-Y');
                                                        @endphp
                                                        <div class="col-8">{{\Carbon\Carbon::createFromFormat('d-m-Y', $day_month)->format('l')}}</div>
                                                        <div class="col-4">
                                                            {{\Carbon\Carbon::parse($evn->start_date)->format('d-m-Y')}} to {{\Carbon\Carbon::parse($evn->end_date)->format('d-m-Y')}}
                                                        </div>
                                                        <h3><b>{{$evn->title}}</b></h3>
                                                        <h3>{{$evn->category}}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        <h4 class="box-header">Holidays</h4>
                                        @foreach($holiday_month as $holiday)
                                            <div class="box">
                                                <div class="box-body" style="background-color: rgba(245,73,111,0.89)">
                                                    <div class="row">
                                                        @php
                                                            $day_month = \Carbon\Carbon::parse($holiday->date)->format('d-m-Y');
                                                        @endphp
                                                        <div class="col-8">{{\Carbon\Carbon::createFromFormat('d-m-Y', $day_month)->format('l')}}</div>
                                                        <div class="col-4">
                                                            {{\Carbon\Carbon::parse($holiday->date)->format('d-m-Y')}} to {{\Carbon\Carbon::parse($holiday->end_date)->format('d-m-Y')}}
                                                        </div>
                                                        <h3><b>{{$holiday->title}}</b></h3>
                                                        <h3>{{$holiday->description}}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
            </div>

            <div class="modal fade" id="addnotice" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <form action="{{route("save-notice")}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="example-Modal3" style="color: black">Add New Notices</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                @include('messaging.publish_new')

                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="recipient-name" class="text-success form-label">Title</label>
                                    <input type="text" class="form-control" id="" name="title" value="{{old('title')}}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="text-success form-label">Start Date</label>
                                            <input type="text" class="form-control my_date_picker" id="" name="start_date" value="{{old('start_date')}}" placeholder="dd-mm-yyyy" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <span style="color: #FF0000">*</span>
                                            <label for="recipient-name" class="text-success form-label">End Date</label>
                                            <input type="text" class="form-control my_date_picker" id="" name="end_date" value="{{old('end_date')}}" placeholder="dd-mm-yyyy" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Start Time</label>
                                            <input type="time" class="form-control" value="{{old('start_time')}}" name="start_time">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">End Time</label>
                                            <input type="time" class="form-control" value="{{old('end_time')}}" name="end_time">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <span style="color: #FF0000">*</span>
                                    <label for="message-text" class="text-success form-label">Attachment</label>
                                    <div class="custom-file">
                                        <input type="file" class="form-control custom-file-input" name="attachment" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="message-text" class="text-success form-label">Description</label>
                                    <textarea class="form-control" id="message-text" name="description">{{old('description')}}</textarea>
                                </div>
                                <div class="row">
                                    <label class="text-success form-label" for="check1">
                                        Notify via
                                    </label>
                                </div>
                                <div class="row">
                                    <div class="col-2">
                                        <span class="form-check form-check-inline">
                                            <input type="checkbox" name="abiType" id="abiPush" value="push" class="form-check-input">
                                            <label for="abiPush" class="form-check-label">Push</label>
                                        </span>
                                    </div>
                                    <div class="col-2">
                                        <input type="checkbox" name="abiType" id="abiSms" value="sms">
                                        <label for="abiSms" class="form-check-label">SMS</label>
                                    </div>
                                    <div class="col-2">
                                        <input type="checkbox" name="abiType" id="abiEmail" value="email">
                                        <label for="abiEmail" class="form-check-label">Email</label>
                                    </div>
                                    <div class="col-2">
                                        <input type="checkbox" name="abiType" id="abiNotification" value="email">
                                        <label for="abiNotification" class="form-check-label">Notification</label>
                                    </div>
                                    <div class="col-2">
                                        <input type="checkbox" name="abiType" id="abiAlert" value="email">
                                        <label for="abiAlert" class="form-check-label">Alert</label>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalHoliday" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Add Holiday</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <form method="post" action="{{route('save-holiday')}}">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label class="text-success form-label">Name</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="text" class="form-control" name="holiday_name" required value="{{old("holiday_name")}}" id="subject_name">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">Start Date</label>
                                            <span style="color: #ff0000">*</span>
                                            <input type="date" class="form-control" name="holiday_date" required value="{{old("holiday_date")}}" id="holiday_date">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="text-success form-label">End Date</label>
                                            {{--                                        <span style="color: #ff0000">*</span>--}}
                                            <input type="date" class="form-control" name="holiday_date_end" value="{{old("holiday_date_end")}}" id="holiday_date_end">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label class="text-success form-label">Description</label>
                                            <textarea class="form-control" name="holiday_description" rows="2">{{old("holiday_description")}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="filled-in chk-col-primary" type="checkbox" id="checkbox1" name="holiday_for[]" value="student">
                                    <label class="form-check-label" for="checkbox1">student</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="filled-in chk-col-primary" type="checkbox" id="checkbox2" name="holiday_for[]" value="teacher">
                                    <label class="form-check-label" for="checkbox2">teacher</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="filled-in chk-col-primary" type="checkbox" id="checkbox3" name="holiday_for[]" value="staff">
                                    <label class="form-check-label" for="checkbox3">staff</label>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')

    <script>

        function eventDetail(eId)
        {
            $('.modal-backdrop').hide();
            let id = eId;
            axios({
                method: 'get',
                url: "{{route('get-event-detail')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {
                    console.log(response.data.manager.first_name);
                    $('#mEventTitle').text();
                    $('#mDescription').text();
                    $('#msdate').text();
                    $('#medate').text();
                    $('#mstime').text();
                    $('#metime').text();
                    $('#maxAttendee').text();
                    $('#minAttendee').text();
                    $('#etype').text();
                    $('#ecategory').text();
                    $('#emanager').text();
                    $('#mapplicablefor').empty();

                    // $("#tId").val(id);
                    $('#mEventTitle').text(response.data.event.title);
                    $('#mDescription').text(response.data.event.description);
                    $('#msdate').text(response.data.event.start_date);
                    $('#medate').text(response.data.event.end_date);
                    $('#mstime').text(response.data.event.start_time);
                    $('#metime').text(response.data.event.end_time);
                    $('#maxAttendee').text(response.data.event.max_attendees);
                    $('#minAttendee').text(response.data.event.min_attendees);
                    $('#etype').text(response.data.event.event_type);
                    $('#ecategory').text(response.data.category.category);
                    $('#emanager').text(response.data.manager.first_name+" "+response.data.manager.last_name);
                    $('#mapplicablefor').empty();
                    $('#ticketDivShow').empty();

                    if(response.data.event.event_type === "private")
                    {

                        $.each(response.data.tickets, function (index, speObj) {
                            $('#ticketDivShow').append(
                                '<div style="padding-bottom: 10px">' +
                                '<h4 style="padding-left: 5px"></h4>' +
                                '<div  style="border: 1px solid grey;padding: 15px">' +
                                '<div class="row">' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Ticket Name</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-6">' + speObj.title + '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Price</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-6">' + speObj.price + '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Minimum Attendee</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-1">' + speObj.min_attendees + '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Maximum Attendee</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-6">' + speObj.max_attendees + '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Type</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-6">' + speObj.ticket_type + '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>'
                            );

                        });
                    }
                    $('#eventDetailModal').modal('show');

                })
                .catch(function (error) {

                })
        }

        $( document ).ready(function() {
            $('.ticketDiv').hide();
            $('.ticketDivision').hide();
        });

        $('#eveType').on("change", function () {
            if($('#eveType').val() == "open")
            {
                $('.ticketDiv').hide();
            }
            if($('#eveType').val() == "private")
            {
                $('.ticketDiv').show();
            }

        })

        $('#typeEditId').on("change", function () {
            console.log($('#typeEditId').val());
            if($('#typeEditId').val() == "open")
            {
                $('#ticketDivision').hide();
                $('.ticketEditDiv').hide();
            }
            if($('#typeEditId').val() == "private")
            {
                $('#ticketDivision').show();
                $('.ticketEditDiv').show();
            }

        })

    /*    $("#selectCat").on("change", function () {
            $modal = $('#CategoryModal');
            if($(this).val() === 'add'){
                $modal.modal('show');
            }
        });

        $("#selectCatEdit").on("change", function () {
            $modal = $('#CategoryModal');
            if($(this).val() === 'add'){
                $modal.modal('show');
            }
        });*/

        $('#event-status').fadeOut(8000);

        function deleteEvent(eId)
        {

            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Event! you will not be able to recover this action",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "get",
                        url      : "{{route('delete-event')}}",
                        dataType : "json",
                        data: {
                            eventID     :   eId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {

                                Swal.fire(
                                    'Deleted!',
                                    'Training Deleted!',
                                    'success'
                                )

                                window.location.href = "{{route('events')}}";

                            }
                            else if (response.status==="failed") {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong! Please try again',
                                    'error'
                                )
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            })


            // if (confirm("Are you sure you want to delete the event?")) {
            //     $("#deleteEvent").submit();
            // }
        }

        $('#rem').hide();

        var i = 1;
        var j = 1;
        var k = 1;

        $("#add").click(function(){

            ++i;

            $("#ticketId").append(
                '<span class="iid">' +
                '<div style="padding-bottom: 10px">' +
                '<div  style="border: 1px solid grey;padding: 15px">' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Ticket Name</label>' +
                '<input class="form-control" name="ticket_name[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Price</label>' +
                '<input class="form-control" name="ticket_price[]" type="text">' +
                '</div>' +
                '</div>' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Minimum attendees</label>' +
                '<input class="form-control" name="t_min_atnd[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Maximum attendees</label>' +
                '<input class="form-control" name="t_max_atnd[]" type="text">' +
                '</div>' +
                '</div>' +
                '<label>Type</label>'+
                '<select class="form-control" name="tic_type[]" >' +
                '<option value="">--select type--</option>' +
                '<option value="open">Open</option>' +
                '<option value="private">Private</option>' +
                '</select>' +
                '</span>' +
                '</div>' +
                '</div>'
            );
            $('#rem').show();
        });

        $("#addEdit").click(function(){

            ++j;

            $("#ticketEditId").append(
                '<span class="iid">' +
                '<div style="padding-bottom: 10px">' +
                '<div  style="border: 1px solid grey;padding: 15px">' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Ticket Name</label>' +
                '<input class="form-control" name="ticket_name[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Price</label>' +
                '<input class="form-control" name="ticket_price[]" type="text">' +
                '</div>' +
                '</div>' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Minimum attendees</label>' +
                '<input class="form-control" name="t_min_atnd[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Maximum attendees</label>' +
                '<input class="form-control" name="t_max_atnd[]" type="text">' +
                '</div>' +
                '</div>' +
                '<label>Type</label>'+
                '<select class="form-control" name="tic_type[]" >' +
                '<option value="">--select type--</option>' +
                '<option value="open">Open</option>' +
                '<option value="private">Private</option>' +
                '</select>' +
                '</span>' +
                '</div>' +
                '</div>'
            );
            $('#remEdit').show();
        });

        $("#addEditControl").click(function(){

            ++k;

            $("#ticketEditControl").append(
                '<span class="iid">' +
                '<div style="padding-bottom: 10px">' +
                '<div  style="border: 1px solid grey;padding: 15px">' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Ticket Name</label>' +
                '<input class="form-control" name="ticket_name[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Price</label>' +
                '<input class="form-control" name="ticket_price[]" type="text">' +
                '</div>' +
                '</div>' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Minimum attendees</label>' +
                '<input class="form-control" name="t_min_atnd[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Maximum attendees</label>' +
                '<input class="form-control" name="t_max_atnd[]" type="text">' +
                '</div>' +
                '</div>' +
                '<label>Type</label>'+
                '<select class="form-control" name="tic_type[]" >' +
                '<option value="">--select type--</option>' +
                '<option value="open">Open</option>' +
                '<option value="private">Private</option>' +
                '</select>' +
                '</span>' +
                '</div>' +
                '</div>'
            );
            $('#remEditControl').show();
        });

        $(document).on('click','.remove', function(){
            if ( i > 1 ) {
                // $(this).parent('.remove').remove();
                $('#ticketId span:last').remove();
                $('#label' + i).remove();
                i--;
            }
            else
            {
                false;
            }

            if ( j > 1 ) {
                // $(this).parent('.remove').remove();
                $('#ticketEditId span:last').remove();
                $('#label' + j).remove();
                j--;
            }
            else
            {
                false;
            }

            if ( k > 1 ) {
                // $(this).parent('.remove').remove();
                $('#ticketEditControl span:last').remove();
                $('#label' + k).remove();
                k--;
            }
            else
            {
                false;
            }
        });

        function addCat(){
            console.log($('#catId').val());
            var category = $('#catId').val();
            axios({
                method: 'post',
                url: "{{route('post-save-event-category')}}",
                params: {
                    category: category,
                },
            })
                .then(function (response) {

                    $('#selectCat').empty();

                    $.each(response.data.category, function (index, speObj) {
                        $('#selectCat').append('<option value="' + speObj.id + '">' + speObj.category +'</option>');
                    });
                    /*$('#selectCat').append('<option data-bs-toggle="modal" value="add" data-bs-target="#CategoryModal" style="color:blue">Add Category</option>');*/

                    // $('#CategoryModal').hide();
                    $('#CategoryModal').modal('toggle');

                })
                .catch(function (error) {

                })
        }
        $('#event-status').fadeOut(8000);

        $('input[type=radio][name=pub_type]').change(function() {
            $('#divDepartment').prop('hidden',true);
            $('#divSpecialization').prop('hidden',true);
            $('#divCourse').prop('hidden',true);
            $('#divClassSection').prop('hidden',true);
            if (this.value == "departments") {
                $('#divDepartment').prop('hidden',false);
            }
            else if (this.value == "courses") {
                $('#divCourse').prop('hidden',false);
            }
            else if (this.value == "specializations") {
                $('#divSpecialization').prop('hidden',false);
            }
            else if (this.value == "class_sections") {
                $('#divClassSection').prop('hidden',false);
            }
            else if (this.value == "all") {
            }
            else {
                alert("other");
            }
        });
    </script>

@endsection

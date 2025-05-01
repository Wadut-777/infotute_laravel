@extends('layouts.UI.master')
@section('custom-head')
    <title>Event Management</title>
@endsection
@section('custom-css')

    <style>
        .card-title {
            margin-bottom: 5px;
        }
        .rheaGap
        {
            padding: 7px;
        }
        .wholeSpace
        {
            padding: 10px;
        }

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 700px!important;
        }
    </style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Event Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Event Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Event</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h4 class="card-header" style="border-bottom: 1px solid #eae9e9;padding-top: 20px">Events</h4>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach($events as $eve)
                                                    <div class="col-md-12 col-lg-4">
                                                        <div class="card" style="border: 1px solid #32cafe;">
                                                            <div class="card-body">
                                                                <h4 class="card-title" style="color: #28afd0;font-weight: bold;cursor: pointer" onclick="eventDetail({{$eve->id}})" data-toggle="modal" data-target="#eventDetailModal">{{$eve->title}}</h4>
                                                                <div class="">
                                                                    <i class="fa fa-calendar" aria-hidden="true" style="color: red"></i>
                                                                    {{Carbon\Carbon::parse($eve->start_date)->format('d-m-Y')}}
                                                                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                                                    {{Carbon\Carbon::parse($eve->end_date)->format('d-m-Y')}}<br>
                                                                    <i class="fa fa-clock-o" aria-hidden="true" style="color: blueviolet;font-size: 15px"></i>
                                                                    {{Carbon\Carbon::parse($eve->start_time)->format('h:i A')}}
                                                                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                                                    &nbsp;{{Carbon\Carbon::parse($eve->end_time)->format('h:i A')}}
                                                                </div>

                                                                <div style="padding-top: 10px">
                                                                    @php
                                                                        $confirmCount = 0;
                                                                        $expCount = 0;
                                                                    @endphp

                                                                    @foreach($confirmed as $confirm)
                                                                        @if($eve->id == $confirm->eventId)
                                                                            @if($confirm->attendee_status == 'confirmed')
                                                                                @php
                                                                                    $confirmCount = $confirmCount + 1;
                                                                                @endphp
                                                                            @elseif($confirm->attendee_status == 'expected')
                                                                                @php
                                                                                    $expCount = $expCount + 1;
                                                                                @endphp
                                                                            @endif
                                                                        @endif
                                                                    @endforeach

                                                                    @foreach($outsider as $out)
                                                                        @if($eve->id == $out->eventId)
                                                                            @if($out->attendee_status == 'confirmed')
                                                                                @php
                                                                                    $confirmCount = $confirmCount + 1;
                                                                                @endphp
                                                                            @elseif($out->attendee_status == 'expected')
                                                                                @php
                                                                                    $expCount = $expCount + 1;
                                                                                @endphp
                                                                            @endif
                                                                        @endif
                                                                    @endforeach

                                                                    <a href="{{route('get-list-attendee',['id'=>$eve->id, 'type'=>'expected'])}}">{{$expCount}}&nbsp; Expected Attendees<br></a>
                                                                    <a href="{{route('get-list-attendee',['id'=>$eve->id, 'type'=>'confirmed'])}}">{{$confirmCount}} &nbsp; Confirmed Attendees<br></a>
                                                                    <a href="{{route('get-assign-question',$eve->id)}}" title="build feedback questionaire">
                                                                        <i class="fa fa-file-text-o" aria-hidden="true" style="width:19px;float:right;margin-left:5px;font-size: 17px;color: green"></i>
                                                                    </a>
                                                                    @if($eve->event_type == "private")
                                                                        <a onclick="atten({{$eve->id}})" data-toggle="modal" data-target="#AttendModal" style="float:right" title="invite attendees">
                                                                            <i class="fa fa-envelope-o" aria-hidden="true" style="font-size: 17px;color: blue"></i>
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                                <p class="card-text">

                                                                </p>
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
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- event details-->
    <div id="eventDetailModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Event Details</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="wholeSpace">
                    <div class="row rheaGap">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-2 head" align="left">Event Title</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="mEventTitle"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Description</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mDescription"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Start Date</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="msdate"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">End Date</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="medate"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Start Time</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mstime"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">End Time</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="metime"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Event Manager</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="emanager"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Category</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="ecategory"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Minimum Attendee</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="minAttendee"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Maximum Attendee</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="maxAttendee"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Event Type</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="etype"></span></div>
                            </div>
                        </div>
                    </div>

                    <div id="ticketDivShow"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!--invite-->
    <div id="AttendModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header pd-x-20">
                    <h6 class="modal-title">Event Details</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{route('post-save-attendees')}}" method="post" style="padding: 10px">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-12">
                            <div class="tabs">

                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Invite</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')

    <script>

        function eventDetail(eId)
        {
            let id = eId;
            axios({
                method: 'get',
                url: "{{route('get-event-detail')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {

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
                    $('#emanager').text(response.data.manager);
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

        function atten(id)
        {
            console.log(id);
            var id = id;
            $("#eId").val(id);
            axios({
                method: 'get',
                url: "{{route('event-ticket-ajax')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response)
                {
                    console.log(response.data);
                    $('.tabs').empty();

                    $('#AttendModal').modal('show');

                    var i = 0;

                    $.each(response.data.tickets, function (index, speObj) {
                        $('.tabs').append(
                            '<div class="tab">' +
                            '<input type="hidden" name="ticketId[]" value="'+ speObj.id +'">' +
                            '<input type="checkbox" id="chck'+i+'" hidden>' +
                            '<label class="tab-label" for="chck'+i+'" style="font-size: 15px;font-weight: bold">' + speObj.title + '</label>' +
                            '<div class="tab-content">' +
                            '<div class="row">' +
                            '<div class="col-2">' +
                            '<label class="custom-control custom-checkbox">' +
                            '<input type="checkbox" id="student'+i+'" class="custom-control-input" name="student" value="student" onclick="selectstd('+ i +')">' +
                            '<span class="custom-control-label">Student</span>' +
                            '</label>' +
                            '</div>' +
                            '<div class="col-2">' +
                            '<label class="custom-control custom-checkbox">' +
                            '<input type="checkbox" id="teacher'+i+'" class="custom-control-input" name="teacher" value="teacher" onclick="selectTea('+ i +')">' +
                            '<span class="custom-control-label">Teacher</span>' +
                            '</label>' +
                            '</div>' +
                            '<div class="col-2">' +
                            '<label class="custom-control custom-checkbox">' +
                            '<input type="checkbox" id="staff'+i+'" class="custom-control-input" name="staff" value="staff" onclick="selectStf('+ i +')">' +
                            '<span class="custom-control-label">Staff</span>' +
                            '</label>' +
                            '</div>' +
                            '</div>' +

                            '<div id="appendSelect'+i+'">' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '<hr>'
                        );

                        i++;
                    });

                })
                .catch(function (error) {})

        }

        function selectStf(id)
        {
            console.log($('#staff'+id+'').is(':checked'));

            var id = id;
            axios({
                method: 'get',
                url: "{{route('event-atn-ajax')}}",
                params: {
                    type : "staff",
                },
            })
                .then(function (response)
                {
                    console.log(response.data);
                    // $('#appendSelect'+id+'').empty();


                    if ($('#staff'+id).is(':checked'))
                    {
                        $('#appendSelect'+id).append(
                            '<div id="stff'+ id +'" style="padding-bottom: 10px">' +
                            '<div class="form-group">' +
                            '<label class="form-label">Staff</label>' +
                            '<select class="form-control myselect2" name="staffAttendees['+ id +'][]" id="staffId'+ id +'" data-placeholder="select staff" multiple>' +
                            '</select>' +
                            '</div>' +
                            '</div>'
                            // '<label>Select Staff</label>' +
                            // '<select class="form-control select2" name="staffAttendees['+ id +'][]" id="staffId'+ id +'" multiple>' +
                            // '<option disabled>--select--</option>' +
                            // '</select>' +
                            // '</div>'
                        );

                        //reinitialize the new select box
                        $('.myselect2').select2({
                            //configuration
                        });


                        $.each(response.data.details, function (index, speObj) {
                            $('#staffId' + id).append('<option value="' + speObj.id + '">' + speObj.first_name +' '+ speObj.last_name +'</option>');
                        });
                    }
                    else
                    {
                        $('#stff'+id).remove();
                    }

                })
                .catch(function (error) {})

        }


        function selectTea(id)
        {
            console.log($('#teacher'+id+'').is(':checked'));

            var id = id;
            axios({
                method: 'get',
                url: "{{route('event-atn-ajax')}}",
                params: {
                    type : "teacher",
                },
            })
                .then(function (response)
                {
                    console.log(response.data);
                    // $('#appendSelect'+id+'').empty();

                    if ($('#teacher'+id).is(':checked'))
                    {
                        $('#appendSelect'+id).append(
                            '<div id="tec'+ id +'" style="padding-bottom: 10px">' +
                            '<label>Select Teacher</label>' +
                            '<select class="form-control myselect2" data-placeholder="select teacher" name="teacherAttendees['+ id +'][]" id="teacherId'+ id +'" multiple>' +
                            '<option disabled>--select--</option>' +
                            '</select>' +
                            '</div>'
                        );

                        //reinitialize the new select box
                        $('.myselect2').select2({
                            //configuration
                        });

                        $.each(response.data.details, function (index, speObj) {
                            $('#teacherId' + id).append('<option value="' + speObj.id + '">' + speObj.first_name +' '+ speObj.last_name +'</option>');
                        });
                    }
                    else
                    {
                        $('#tec'+id).remove();
                    }

                })
                .catch(function (error) {})


        }


        function selectstd(id)
        {
            console.log($('#student'+id+'').is(':checked'));
            var id = id;
            axios({
                method: 'get',
                url: "{{route('event-atn-ajax')}}",
                params: {
                    type : "student",
                },
            })
                .then(function (response)
                {
                    console.log(response.data);
                    // $('#appendSelect'+id+'').empty();


                    if ($('#student'+id).is(':checked'))
                    {
                        $('#appendSelect'+id).append(
                            '<div id="apd'+ id +'" style="padding-bottom: 10px">' +
                            '<label>Select Student</label>' +
                            '<select class="form-control myselect2" data-placeholder="select student" width="100px" name="studentAttendees['+ id +'][]" id="attende'+id+'" multiple>' +
                            '<option disabled>--select--</option>' +
                            '</select>' +
                            '</div>'
                        );

                        //reinitialize the new select box
                        $('.myselect2').select2({
                            //configuration
                        });


                        $.each(response.data.details, function (index, speObj) {
                            $('#attende' + id).append('<option value="' + speObj.id + '">' + speObj.first_name +' '+ speObj.last_name +'</option>');
                        });

                    }
                    else
                    {
                        $('#apd'+id).remove();
                    }

                })
                .catch(function (error) {})
        }

        $( document ).ready(function() {
            // $('.myselect2').select2({
            //     dropdownParent: $('#AttendModal')
            // });

            $('.myselect2').on('DOMNodeInserted', 'select', function () {
                $(this).select2();
            });
        });

    </script>

@endsection

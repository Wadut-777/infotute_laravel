@extends('layouts_new.master')
@section('custom-head')
    <title>Event Management</title>
@endsection
@section('custom-css')

    <style>
        .card-title
        {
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

        .dropdown-menu
        {
            transform: translate3d(-36px,40px,0px)!important;
        }
    </style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-auto">
                    <h4 class="page-title">Event Management</h4>
                </div>
                <div class="col-auto">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Event Management</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Event</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h4 class="card-header" style="border-bottom: 1px solid #eae9e9;padding-top: 20px">Events</h4>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-12" align="right">
                                        <div class="btn-group mt-2 mb-2" style="padding-right: 20px">
                                            {{--<button type="button" class="btn btn-primary">Preview</button>--}}
                                            {{--<ul class="dropdown-menu" role="menu">
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'all'])}}">All</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'expected'])}}">Expected</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'confirmed'])}}">Confirmed</a></li>
                                                <li><a href="{{route('get-list-attendee',['id'=>$id, 'type'=>'rejected'])}}">Rejected</a></li>
                                            </ul>--}}
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-striped table-bordered w-100">
                                                    <thead>
                                                    <tr>
                                                        <th class="wd-15p">Sl</th>
                                                        <th class="wd-15p">Event Title</th>
                                                        <th class="wd-15p">Manager</th>
                                                        <th class="wd-20p">Ticket</th>
                                                        <th class="wd-25p">Status</th>
                                                        <th class="wd-10p">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>

                                                    @foreach($event as $eve)
                                                        @php
                                                            $info = App\Services\MyHelper::allUsers('teachers');
                                                        @endphp
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>
                                                                <span style="cursor: pointer" onclick="eventDetail({{$eve->id}})" data-bs-toggle="modal" data-bs-target="#eventDetailModal">
                                                                  {{$eve->title}}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @foreach($info as $detail)
                                                                    @if($eve->organiser == $detail['id'])
                                                                        {{$detail['first_name']}}&nbsp;{{$detail['last_name']}}
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                            <td>
                                                                @foreach($ticket as $tic)
                                                                    @if($tic->id == $eve->ticket_id)
                                                                        {{$tic->title}}
                                                                    @endif
                                                                @endforeach
                                                            </td>
                                                            <td>{{$eve->attendee_status}}</td>
                                                            <td>
                                                                @if($eve->attendee_status == "confirmed")
                                                                    <a href="{{route('get-feedback-form',$eve->id)}}"><button class="btn btn-info">Feedback</button></a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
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
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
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

        $( document ).ready(function() {
            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }
        });

    </script>

@endsection

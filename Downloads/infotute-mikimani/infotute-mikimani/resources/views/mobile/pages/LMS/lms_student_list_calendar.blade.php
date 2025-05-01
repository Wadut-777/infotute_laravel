@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .user-data-card{
            margin-top: 3%;
            padding-top: 0px;
        }

        .heading{
            padding-top: 4%;
            padding-bottom: 4%;
        }
        .fc button, .fc table, body .fc {
            font-size: 11px;
        }
        h2
        {
            font-size: 17px;
        }
        .fc-scroller {
            overflow-y: scroll;
            overflow-x: hidden;
            height: auto!important;
        }
    </style>
@endsection

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">
{{--            @include('mobile.mobile-layouts.profile-tabs')--}}

            <div class="card user-data-card" style="margin-top: 2%">
                <div class="card-body">
                    <h5>Attendance</h5>

                    <div id='calendar'></div>
                    <div id='datepicker'></div>
                    <input type="hidden" id="studentId" value="{{Auth::user()->user_id}}">
                    <input type="hidden" id="secId" value="{{$sectionId}}">
                    <input type="hidden" id="clasId" value="{{$classId}}">
                    <input type="hidden" id="subId" value="{{$subjectId}}">
                </div>
            </div>
        </div>
    </div>
@endsection

@section('mobile-custom-script')

    <script>
        $(document).ready(function () {
            var SITEURL = "{{url('/')}}";
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var calendar = $('#calendar').fullCalendar({
                editable: true,
                events: SITEURL + "/fullcalendareventmaster",
                displayEventTime: true,
                editable: true,
                eventRender: function (event, element, view) {
                    if (event.allDay === 'true') {
                        event.allDay = true;
                    } else {
                        event.allDay = false;
                    }
                },
                selectable: true,
                selectHelper: true,
                select: function (start, end, allDay) {
                    var start = moment(start).format('Y-MM-DD');
                    var end = moment(end).format('DD-MM-Y');
                    var id = $('#studentId').val();
                    var subId = $('#subId').val();
                    var clasId = $('#clasId').val();
                    var secId = $('#secId').val();
                    // var end = $.fullCalendar.formatDate(end, "Y-MM-DD HH:mm:ss");

                    console.log(start,id,subId,clasId,secId);
                    console.log('lms-student-list' +'/' + id + '/' + start + '/' +subId + '/' + clasId + '/' + secId);
                    location.href = 'lms-student-list' + '/' + start + '/' +subId + '/' + secId + '/' + id;

                    calendar.fullCalendar('renderEvent',
                        {
                            title: title,
                            start: start,
                            end: end,
                            allDay: allDay
                        },
                        true
                    );
                }
            })
        });

    </script>
@endsection





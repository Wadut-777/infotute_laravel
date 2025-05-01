<style type="text/css">
    .ui-datepicker-trigger {
        max-width: 5%;
        margin-left: 40%;
        margin-top: -8%;
    }
</style>
<div class="col-12 col-xl-12">
    <div class="box" style="border-radius: 0px; height: 370px">
        <div class="box-header" style="border-radius: 0px; background-color: #e1e9ed">
            <div class="row">
                <div class="col-4">
                    <h4 class="box-title">School Calender</h4>
                </div>
               {{-- <div align="right" class="col-4">
                    <input class="form-control my_date_picker" type="date" name="date" id="currentDate" value="">
                </div>--}}
                <div class="col-8">
                    {{--<button class="prev-day1 btn btn-success-light btn-sm"><i class="fa fa-angle-left" aria-hidden='true'></i></button>--}}
                    {{--<button class='today-date1 btn btn-outline-secondary'>Today</button>--}}
                    <input id="my_date_picker1" type="text" class="form-control datepicker1" style="width: 40%">
                    {{--<input class="form my_date_picker" type='text' id='datepicker1'  name='datepicker' style="width: 35%">
                    <button class='next-day1 btn btn-success-light btn-sm' ><i class='fa fa-angle-right' aria-hidden='true'></i></button>--}}
                </div>
            </div>
        </div>
        @if($events)
        <div class="box-body p-0 inner-user-div3">
            <div class="table-responsive">
                <table class="table no-border table-vertical-center">
                    <thead class="table-light">
                    <tr>
                        <th scope="col">Notice and Events</th>
                        <th scope="col">Category</th>
                        <th scope="col">Start</th>
                        <th scope="col">End</th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach($events as $event)
                        <tr>
                            <th scope="row">{{$event->title}}</th>
                            <td>{{$event->category}}</td>
                            <td style="color: #21f121">
                                @if($event->category=="notice")
                                    {{\Carbon\Carbon::parse($event->start_time)->format('d-m-Y g:i A')}}
                                @else
                                    {{\Carbon\Carbon::parse($event->start_date)->format('d-m-Y')}} {{\Carbon\Carbon::parse($event->start_time)->format('g:i A')}}
                                @endif
                            </td>
                            <td style="color: red">
                                @if($event->category=="notice")
                                    {{\Carbon\Carbon::parse($event->end_time)->format('d-m-Y g:i A')}}
                                @else
                                    {{\Carbon\Carbon::parse($event->end_date)->format('d-m-Y')}} {{\Carbon\Carbon::parse($event->end_time)->format('g:i A')}}
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    {{--<tr>
                        <th scope="row"><i class="fa fa-calendar-o" aria-hidden="true" style="color: green"></i>House Touch Typing Competition</th>
                        <td>House</td>
                        <td style="color: #21f121">19:00</td>
                        <td style="color: red">20:00</td>
                    </tr>
                    <tr>
                        <th scope="row">Spanish A2 Oral Examinations</th>
                        <td>Examination</td>
                        <td style="color: #21f121">14:00</td>
                        <td style="color: red">15:00</td>
                    </tr>
                    <tr>
                        <th scope="row">Year 7 & 8 Assembly</th>
                        <td>Assembly</td>
                        <td style="color: #21f121">12:00</td>
                        <td style="color: red">13:00</td>
                    </tr>--}}
                    </tbody>
                </table>
            </div>
        </div>
        @else
            <div class="box-body">
                <div class="inner-user-div3">
                    <h4 class="text-gray fw-500" style="color: #d54d7b; font-family: Great Vibes, cursive; font-size: 30px;  font-weight: normal; margin-bottom: 0px; margin-top: 40px; text-align: center; text-shadow: 0 1px 1px #fff;">"Let's Create a <a target="_blank" href="{{route('view-notices')}}"> Notice </a> or <a target="_blank" href="{{route('events')}}"> Event </a>"</h4>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
/*    var date = new Date();
    var currentDate = date.toISOString().slice(0,10);

    document.getElementById('currentDate').value = currentDate;*/

    $(document).ready(function(){
        $('.datepicker1').val(moment().format('dddd, MMMM DD, YYYY'));
        $("#my_date_picker1").datepicker({
            showOn: "button",

            // Button image stored on local device
            buttonImage: "./new_UI/images/calendar.png",
            buttonImageOnly: true,
            changeYear: true,
            dateFormat: "DD, MM dd, yy",
        });
        /*$('#datepicker1').datepicker();*/
        /*$('.next-day1').on('click', function () {
            var date = $('#datepicker1').datepicker('getDate');
            date.setDate(date.getDate() +1)
            $('#datepicker1').datepicker('setDate', date);
        });
        $('.prev-day1').on('click', function () {
            var date = $('#datepicker1').datepicker('getDate');
            date.setDate(date.getDate() -1)
            $('#datepicker1').datepicker('setDate', date);
        });*/
      /*  $('.today-date1').on('click', function () {
            var date = moment().format('MM/DD/YYYY');
            $('#datepicker1').datepicker('setDate', date);
        });*/
    });

</script>

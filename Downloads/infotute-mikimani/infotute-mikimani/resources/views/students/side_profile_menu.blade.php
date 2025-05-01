<ul class="list-unstyledd">
    <li class="text-center border-bottom-0">
        <img data-no-retina="" class="img-circle rounded-circle img-responsive img-bordered-primary" src="{{$studentDetails['photo']}}" alt="John Doe" style="width: 187px;height: 200px;">
    </li>
    <li class="text-center">
        <h4 class="text-capitalize mt-3 mb-0">{{$studentDetails['first_name']}} {{$studentDetails['last_name']}}</h4>
        <p class="text-muted text-capitalize"><span style="font-weight: bold">{{$studentAcademic['class_name']}} ({{$studentAcademic['section_name']}})</span></p>
        <p class="text-muted text-capitalize"><span style="font-weight: bold">{{$studentDetails['id_no']}}</span></p>
    </li>
    <li>
        <a class="btn btn-primary text-center btn-block" style="color: #ffffff">User Account</a>
    </li>
    <br>
</ul>
<div class="card">
    <div class="">
        <table class="table card-table ">
            <tr class="border-bottom">
                <td>
                    <a href="{{route('detail-student',[$studentDetails['id']])}}">
                        <i class="fa fa-user-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">View Profile</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{route('attendance',[$studentDetails['id']])}}">
                        <i class="fa fa-calendar-check-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Attendance</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{route('stud-grade-book',[$studentDetails['id']])}}">
                        <i class="fa fa-list-alt" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Result Card</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>


            <tr class="border-bottom">
                <td>
                    <a href="{{route('Health-Record',[$studentDetails['id']])}}">
                        <i class="fa fa-heartbeat" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Health Record</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>


            <tr class="border-bottom">
                <td>
                    <a href="{{route('my-invoices',[$studentDetails['id']])}}">
                        <i class="fa fa-inr" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Fees & Invoices</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>


            <tr class="border-bottom">
                <td>
                    <a href="{{route('my-activities',[$studentDetails['id']])}}">
                        <i class="fa fa-child" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Activities</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{--{{route('stud-id')}}--}}">
                        <i class="fa fa-id-card-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Identity</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>
            <tr class="border-bottom">
                <td>
                    <a href="{{--{{route('stud-schedule')}}--}}">
                        <i class="fa fa-calendar" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Class Schedules</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{--{{route('stud-alert')}}--}}">
                        <i class="fa fa-bell-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Alerts</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{--{{route('stud-cert')}}--}}">
                        <i class="fa fa-certificate" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Certificates</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{--{{route('stud-transcript')}}--}}">
                        <i class="fa fa-file-text-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Transcript</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{--{{route('stud-hos')}}--}}">
                        <i class="fa fa-building-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Hostel</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{--{{route('stud-transport')}}--}}">
                        <i class="fa fa-bus" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Transport</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{--{{route('stud-asset')}}--}}">
                        <i class="fa fa-archive" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Assets</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>
        </table>


    </div>
</div>

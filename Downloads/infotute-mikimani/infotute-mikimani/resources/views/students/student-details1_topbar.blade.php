<div class="col-sm-12 col-lg-12">
    <div class="d-flex justify-content-center custom-tabs-student p-1 bg-white">
        <ul class="nav d-flex flex-sm-row flex-lg-row mt-1 mb-1">
            <li class="nav-item"> <a href="{{route('student-home',[$studentDetails['id'],$sess_id])}}" id="home_student" class="nav-link active" data-bs-toggle="" aria-expanded="false">
                    <i class="fa fa-home" aria-hidden="true"></i>&nbsp;Home</a> </li>
            <li class="nav-item"> <a href="{{route('detail-student',[$studentDetails['id'],$sess_id])}}" id="profile_student" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-user-o" aria-hidden="true"></i>&nbsp;Profile</a> </li>
            <li class="nav-item"> <a href="{{route('attendance',[$studentDetails['id'],$sess_id])}}" id="attendance" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-calendar-check-o" aria-hidden="true"></i>&nbsp;Attendance</a> </li>
            <li class="nav-item"> <a href="{{route('my-invoices',[$studentDetails['id'],$sess_id])}}" id="invoice" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-inr" aria-hidden="true"></i>&nbsp;Fees & Invoices </a> </li>
            <li class="nav-item"> <a href="{{route('stud-grade-book',[$studentDetails['id'],$sess_id])}}" id="result_card" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-list-alt" aria-hidden="true"></i>&nbsp;Result Card</a> </li>
            <li class="nav-item"> <a href="{{route('Health-Record',[$studentDetails['id'],$sess_id])}}" class="nav-link" id="health_record" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-heartbeat" aria-hidden="true"></i>&nbsp;Health Record</a> </li>
            <li class="nav-item"> <a href="{{route('my-activities',[$studentDetails['id'],$sess_id])}}" class="nav-link" id="activities" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-child" aria-hidden="true"></i>&nbsp;Activities</a> </li>
            <li class="nav-item"> <a href="#identity-student-tab" id="identity-student" class="nav-link" data-bs-toggle="tab" aria-expanded="true">
                    <i class="fa fa-id-card-o" aria-hidden="true"></i>&nbsp;Identity</a> </li>
            <li class="nav-item"> <a href="{{route('student-class-schedule-all',[$studentDetails['id'],$sess_id])}}" id="class_schedule" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-calendar" aria-hidden="true"></i>&nbsp;Class Schedules</a> </li>
            <li class="nav-item"> <a href="{{route('student-alerts',[$studentDetails['id'],$sess_id])}}" id="alerts" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-bell-o" aria-hidden="true"></i>&nbsp;Alert</a> </li>
            <li class="nav-item"> <a href="{{route('student-certificate',[$studentDetails['id'],$sess_id])}}" id="certificate" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-certificate" aria-hidden="true"></i>&nbsp;Certificates</a> </li>
            <li class="nav-item"> <a href="{{route('stud-transcripts',[$studentDetails['id'],$sess_id])}}" id="transcript-student" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-file-text-o" aria-hidden="true"></i>&nbsp;Transcript</a> </li>
            <li class="nav-item"> <a href="{{route('student-hostel',[$studentDetails['id'],$sess_id])}}" id="hostel" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-building-o" aria-hidden="true"></i>&nbsp;Hostel</a> </li>
            <li class="nav-item"> <a href="#transport-student-tab" id="transport_student" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-bus" aria-hidden="true"></i>&nbsp;Transport</a> </li>
            <li class="nav-item"> <a href="#assets-student-tab" id="assets-student" class="nav-link" data-bs-toggle="tab" aria-expanded="true">
                    <i class="fa fa-archive" aria-hidden="true"></i>&nbsp;Assets</a> </li>
           {{-- <li class="nav-item"> <a href="{{route('stud-new-transcripts',[$studentDetails['id']])}}" id="new_transcript" class="nav-link" data-bs-toggle="" aria-expanded="true">new transcript</a> </li>--}}
        </ul>
    </div>
</div>


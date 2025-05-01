<div class="card" style="height: auto!important;">
    <div class="card-body">
        <div class="row">
            <div class="col-md-1"><a href="{{route('detail-student',$student_id)}}">View Profile</a></div>
            <div class="col-md-1"><a href="{{route("attendance",$student_id)}}">Attendance</a></div>
            <div class="col-md-1">Result Card</div>
            <div class="col-md-2"><a href="{{route('Health-Record',$student_id)}}">Health Record</a></div>
            <div class="col-md-2"><a href="{{route("view-my-fees-invoices",$student_id)}}">Fees & Invoices</a></div>
            <div class="col-md-1"><a href="{{route("my-activities",$student_id)}}">Activities</a></div>
            <div class="col-md-1"><a href="{{route("all-my-id",$student_id)}}">IDs</a></div>
            <div class="col-md-2">Class Schedules</div>
            <div class="col-md-1">Alerts</div>
            <div class="col-md-1"><a href="{{route("my-certificates",$student_id)}}">Certificates</a></div>
            <div class="col-md-1"><a href="{{route("my-transcripts",$student_id)}}">Transcript</a></div>
            <div class="col-md-1"><a href="{{route("single-student-hostel",$student_id)}}">Hostel</a></div>
            <div class="col-md-1"><a href="{{route("student-transport-fee",$student_id)}}">Transport</a></div>
            <div class="col-md-1"><a href="{{route("my-asset-assignment",$student_id)}}">Asset</a></div>
        </div>
    </div>
</div>

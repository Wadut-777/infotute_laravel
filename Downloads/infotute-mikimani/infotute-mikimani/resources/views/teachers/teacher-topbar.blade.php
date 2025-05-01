<div class="col-sm-12 col-lg-12">
    <div class="d-flex justify-content-center custom-tabs-student p-1 bg-white">
        <ul class="nav d-flex flex-sm-row flex-lg-row mt-1 mb-1">
            <li class="nav-item"> <a href="{{route('teacher-home',[$teacherDetails['id']])}}" id="home" class="nav-link active" data-bs-toggle="" aria-expanded="false">
                    <i class="fa fa-home" aria-hidden="true"></i>&nbsp;Home</a>
            </li>
            <li class="nav-item"> <a href="{{route('detail-teacher',[$teacherDetails['id']])}}" id="profile_teacher" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-user-o" aria-hidden="true"></i>&nbsp;Profile</a>
            </li>
            <li class="nav-item"> <a href="{{route('Teacher-Health-Record',[$teacherDetails['id']])}}" id="health" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-calendar-check-o" aria-hidden="true"></i>&nbsp;Health Record</a>
            </li>
            <li class="nav-item"> <a href="{{route('teacher-skills',[$teacherDetails['id']])}}" id="skill" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-inr" aria-hidden="true"></i>&nbsp;Subject Mapping </a>
            </li>
            <li class="nav-item"> <a href="{{route('teacher-hours',[$teacherDetails['id']])}}" id="hour" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-list-alt" aria-hidden="true"></i>&nbsp;Teacher Hours</a>
            </li>
            <li class="nav-item"> <a href="{{route('my-leave',[$teacherDetails['id'],'teacher'])}}" id="leave" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-list-alt" aria-hidden="true"></i>&nbsp;My Leaves</a>
            </li>
            <li class="nav-item"> <a href="{{route('my-advance-payment',[$teacherDetails['id']])}}" id="payment" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-list-alt" aria-hidden="true"></i>&nbsp;Advance Payment</a>
            </li>

        </ul>
    </div>
</div>

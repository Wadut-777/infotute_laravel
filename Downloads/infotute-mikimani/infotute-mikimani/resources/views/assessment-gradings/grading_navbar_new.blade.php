<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
    <!-- Nav tabs -->
    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
        @can('grade-setup-write')
            <li class=" nav-item"> <a href="{{route('assessments_gr_setup')}}" id="ass_link" class="nav-link active" data-bs-toggle="" aria-expanded="false">
                    <i class="fa fa-book" aria-hidden="true"></i>Assessments</a>
            </li>
        @endcan
        @can('grade-book-write')
            <li class="nav-item"> <a href="{{route('gradings')}}" id="grd_book_link" class="nav-link" data-bs-toggle="" aria-expanded="false">
                    <i class="fa fa-book" aria-hidden="true"></i>Grade Book</a>
            </li>
        @endcan
        @can('grade-setup-write')
            <li class="nav-item"> <a href="{{route('grade-setup')}}" id="grd_setup_link" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-wrench" aria-hidden="true"></i>Grade Setup</a>
            </li>

            <li class="nav-item"> <a href="{{route("class-subject-assessment-link")}}" id="cls_sub_ass_link" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-link" aria-hidden="true"></i>Link Class Subject Assessment</a>
            </li>
        @endcan
        <li class="nav-item"> <a href="{{route("CoScholastic_Attendance")}}" id="CoScholastic_Attendance" class="nav-link" data-bs-toggle="" aria-expanded="true">
                <i class="fa fa-link" aria-hidden="true"></i>Co-Scholastic & Attendance</a>
        </li>
            <li class="nav-item"> <a href="{{route("transcript_gr_setup")}}" id="transcript_gp" class="nav-link" data-bs-toggle="" aria-expanded="true">
                <i class="fa fa-link" aria-hidden="true"></i>Transcript</a>
        </li>
    </ul>
</div>

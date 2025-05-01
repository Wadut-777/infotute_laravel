<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
    <!-- Nav tabs -->
    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">

            <li class=" nav-item"> <a href="{{route('show-student-rank',[$classId,$section_id,$grade_id])}}" id="ass_link" class="nav-link active" data-bs-toggle="" aria-expanded="false">
                    <i class="fa fa-book" aria-hidden="true"></i>RankWise</a>
            </li>

            <li class="nav-item"> <a href="{{route('show-student-rank-rollno-sort',[$classId,$section_id,$grade_id])}}" id="grd_book_link" class="nav-link" data-bs-toggle="" aria-expanded="false">
                    <i class="fa fa-book" aria-hidden="true"></i>RollNoWise</a>
            </li>

            <li class="nav-item"> <a href="{{route('show-student-rank-grade',[$classId,$section_id,$grade_id])}}" id="grd_setup_link" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-wrench" aria-hidden="true"></i>GradeWise</a>
            </li>

            <li class="nav-item"> <a href="{{route('show-student-rank-grade-rollno-sort',[$classId,$section_id,$grade_id])}}" id="cls_sub_ass_link" class="nav-link" data-bs-toggle="" aria-expanded="true">
                    <i class="fa fa-link" aria-hidden="true"></i>Grade with RollNoWise</a>
            </li>

        <li class="nav-item"> <a href="{{route('show-student-rank-rollno',[$classId,$section_id,$grade_id])}}" id="rank_rollno_classwise" class="nav-link" data-bs-toggle="" aria-expanded="true">
                <i class="fa fa-link" aria-hidden="true"></i>GradeWise RollNo</a>
        </li>
    </ul>
</div>

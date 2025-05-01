<ul class="nav nav-tabs nav-justified">
    <li class="nav-item"><a href="{{route('assessments_gr_setup')}}" id="ass_link" data-bs-toggle="" class="nav-link font-bold">Assessment</a></li>
    @can('grade-book-write')
        <li class="nav-item"><a href="{{route('gradings')}}" id="grd_book_link" data-bs-toggle="" class="nav-link font-bold">Grade Book</a></li>
    @endcan
    @can('grade-setup-write')
        <li class="nav-item"><a href="{{route('grade-setup')}}" id="grd_setup_link" data-bs-toggle="" class="nav-link font-bold">Grade Setup</a></li>
        {{--                                        <li class="nav-item"><a href="#grd_setup" id="grd_setup_link" data-toggle="tab" class="nav-link font-bold">Grade Setup</a></li>--}}
    @endcan
    <li class="nav-item"><a href="{{route("class-subject-assessment-link")}}" id="cls_sub_ass_link" data-bs-toggle="" class="nav-link font-bold">Link Class Subject Assessment</a></li>
</ul>

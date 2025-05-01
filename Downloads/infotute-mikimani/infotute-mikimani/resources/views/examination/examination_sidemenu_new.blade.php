<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
            <ul class="nav d-flex flex-sm-row flex-lg-row mt-1 mb-1">
                @can('exam-write')
                    <li class="nav-item"> <a href="{{route('exam-plan')}}" id="exam_plan1" class="nav-link active" data-bs-toggle="" aria-expanded="false">
                            <i class="fa fa-file-text-o" aria-hidden="true" style="font-size: 19px"></i>
                            Exam Plan</a>

                    </li>
                @endcan
                @can('exam-write')
                    <li class="nav-item"> <a href="{{route('exam-plan-session')}}" id="exam_plan_session" class="nav-link" data-bs-toggle="" aria-expanded="true">
                            <i class="fa fa-clock-o" aria-hidden="true" style="font-size: 19px"></i>
                            Exam Plan Session</a> </li>
                @endcan
                @can('exam-write')
                    <li class="nav-item"> <a href="{{route('exam-assessment')}}" id="exam_assessment" class="nav-link" data-bs-toggle="" aria-expanded="true">
                            <i class="fa fa-file-text" aria-hidden="true" style="font-size: 19px"></i>
                            Exam Assessment</a> </li>
                @endcan
                @can('exam-write')
                    <li class="nav-item"> <a href="{{route('exam-schedule-plan')}}" id="exam_schedule_plan" class="nav-link" data-bs-toggle="" aria-expanded="true">
                            <i class="fa fa-clock-o" aria-hidden="true" style="font-size: 19px"></i>
                            Exam Schedule Plan</a> </li>
                @endcan
            </ul>
        </div>


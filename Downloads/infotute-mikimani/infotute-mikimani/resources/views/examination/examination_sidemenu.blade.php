<ul class="nav nav-tabs nav-justified">
    <li class="nav-item">
        <a href="{{route('exam-plan')}}">
            <i class="nav-link font-bold fa fa-file-text-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
            <span style="color:#6b6f80">Exam Plan</span>
        </a>
    </li>
    @can('grade-book-write')
        <li class="nav-item">
            <a href="{{route('exam-plan-session')}}">
                <i class="nav-link font-bold fa fa-clock-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                <span style="color:#6b6f80">Exam Plan Session</span>
            </a>
        </li>
    @endcan
    @can('grade-setup-write')
        <li class="nav-item">
            <a href="{{route('exam-assessment')}}">
                <i class="nav-link font-bold fa fa-file-text" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                <span style="color:#6b6f80">Exam Assessment </span>
            </a>
        </li>
    @endcan
    <li class="nav-item">
        <a href="{{route('exam-schedule-plan')}}">
            <i class="nav-link font-bold fa fa-clock-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
            <span style="color:#6b6f80">Exam Schedule Plan</span>
        </a>
    </li>
</ul>


{{--<div class="cardd">
    <table class="table card-table ">
            @can('exam-write')
                <tr class="border-bottom">
                    <td>
                        <a href="{{route('exam-plan')}}">
                            <i class="fa fa-file-text-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                            <span style="color:#6b6f80">Exam Plan</span>
                        </a>
                    </td>
                    <td class="text-right"></td>
                </tr>
            @endcan
            @can('exam-write')
                <tr class="border-bottom">
                    <td>
                        <a href="{{route('exam-plan-session')}}">
                            <i class="fa fa-clock-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                            <span style="color:#6b6f80">Exam Plan Session</span>
                        </a>
                    </td>
                    <td class="text-right"></td>
                </tr>
            @endcan
            @can('exam-write')
                <tr class="border-bottom">
                    <td>
                        <a href="{{route('exam-assessment')}}">
                            <i class="fa fa-file-text" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                            <span style="color:#6b6f80">Exam Assessment </span>
                        </a>
                    </td>
                    <td class="text-right"></td>
                </tr>
            @endcan
            @can('exam-write')
                <tr>
                    <td><a href="{{route('exam-schedule-plan')}}">
                            <i class="fa fa-clock-o" aria-hidden="true" style="color:#2196F3;font-size: 19px"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                            <span style="color:#6b6f80">Exam Schedule Plan</span>
                        </a>
                    </td>
                    <td class="text-right"></td>
                </tr>
            @endcan
        </table>
</div>--}}


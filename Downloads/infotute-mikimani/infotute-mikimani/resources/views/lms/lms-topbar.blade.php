<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">

    <ul class="nav d-flex flex-sm-column flex-lg-row mt-1 mb-1" role="tablist">
        <li class="nav-item"> <a class="nav-link active" id="lms-discussion" data-bs-toggle="" href="{{route('lms-discussion',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Discussions</span></a> </li>
        <li class="nav-item"> <a class="nav-link" id="lms-assignment" data-bs-toggle="" href="{{route('lms-assignment',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Assignment</span></a> </li>
        <li class="nav-item"> <a class="nav-link" id="lms-homework" data-bs-toggle="" href="{{route('lms-homework',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Homework</span></a> </li>
        <li class="nav-item"> <a class="nav-link" id="lms-quiz" data-bs-toggle="" href="{{route('lms-quiz',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Quiz</span></a> </li>
        <li class="nav-item"> <a class="nav-link" id="lms-workshop" data-bs-toggle="" href="{{route('lms-workshop',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Workshop</span></a> </li>
        <li class="nav-item"> <a class="nav-link" id="lms-student" data-bs-toggle="" href="{{route('lms-student',[$sid,$class_id,$secId])}}" role=""><span class="navTabFont"></span> <span class="hidden-xs-down">Students</span></a> </li>
        <li class="nav-item"> <a class="nav-link"  href="{{route('question-bank',[$subjectDetails->subId,$class_id])}}" role="tab"><span class="navTabFont"></span> <span class="hidden-xs-down">Question Bank</span></a> </li>
        <li class="nav-item">

        </li>
        @php $user_type =   Auth::user()->user_type;    @endphp
        @if($user_type=="teacher")
            <div class="row mt-10" {{--style="margin-left: 1%;"--}}>
                <div class="col-12">
                    <div class="row" {{--style="float: right;padding-right: 15px;padding-bottom: 10px"--}}>
                        {{--      <a href="https://online.infotute.com/b/signin" target="_blank" class="btn btn-info btn-xs" style="color: white">Online Class</a>--}}
                        <a href="https://online.infotute.com/b/signin" target="_blank"><i class="glyphicon glyphicon-facetime-video" style="color: #1fef1f"></i> Live</a>
                    </div>
                </div>
            </div>
        @else
            @php
                $link = \App\Services\MyHelper::getSectionOnlineClassLink($secId,$session)
            @endphp

            @if($link != null)
                <div class="row mt-2" {{--style="margin-left: 1%;"--}}>
                    <div class="col-12">
                        <div class="row" {{--style="float: right;padding-right: 15px;padding-bottom: 10px"--}}>
                            <a href="{{$link}}" target="_blank"><i class="glyphicon glyphicon-facetime-video" style="color: #1fef1f"></i> Live</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="row mt-10" {{--style="margin-left: 1%;"--}}>
                    <div class="col-12">
                        <div class="" {{--style="float: right;padding-right: 15px;padding-bottom: 10px"--}}>
                            <i class="glyphicon glyphicon-facetime-video" style="color: red"></i>
                            Offline
                            {{-- <button class="btn btn-info btn-xs">Online Class (Inactive)</button>--}}
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </ul>
</div>

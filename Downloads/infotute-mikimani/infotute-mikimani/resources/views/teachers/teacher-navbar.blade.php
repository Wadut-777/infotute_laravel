<div class="card" style="height: auto!important;">
    <div class="card-body">
        <div class="row justify-content-md-center">
            <div class="col-md-1 col-sm-1 col-2">
                <a href="{{route('detail-teacher',$tid)}}">View Profile</a>
            </div>
            <div class="col-md-1 col-sm-1 col-2">
                <a href="{{route('Teacher-Health-Record',$tid)}}">Health Record</a>
            </div>
            <div class="col-md-1 col-sm-1 col-2">
                <a href="{{route('teacher-skills',$tid)}}">Skills</a>
            </div>
            {{--<div class="col-md-1 col-sm-1">
                <a href="{{route('my-leave',$tid)}}">Leave</a>
            </div>
            <div class="col-md-1 col-sm-1">
                <a href="{{route('my-advance-payment')}}">Advance Payment</a>
            </div>--}}
        </div>
    </div>
</div>

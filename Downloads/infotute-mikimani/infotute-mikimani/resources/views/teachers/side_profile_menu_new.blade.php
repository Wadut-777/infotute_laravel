<div class="row">
    <div class="">
        <div class="d-flex flex-column flex-md-row flex-lg-row flex-xl-column">
            <div class="box-body bg-white text-dark pt-4 m-1">
                <div class="w-200 ms-auto me-auto h-200 rounded-circle" style="background-color:white;">
                    <div class="w-200 h-200 p-2">
                        <img class="rounded-circle" style="width:100%; height:100%;" src="{{$teacherDetails['photo_thumbnail']}}" alt="">
                    </div>
                </div>
                <div class="d-flex flex-column text-center mt-2">
                    <div>
                        <span class="d-none d-sm-inline d-xl-none fw-bold fs-3"> {{$teacherDetails['first_name']}} {{$teacherDetails['middle_name']}} {{$teacherDetails['last_name']}} </span>
                        <span class="d-none d-xl-inline fw-bold fs-4"> {{$teacherDetails['first_name']}} {{$teacherDetails['middle_name']}} {{$teacherDetails['last_name']}} </span>
                    </div>

                    <div>
                        <span style="color:#7b2cbf;" class="fs-5 fw-bold">Unique ID {{$teacherDetails['id_no']}} </span>
                    </div>
                </div>
                <div class="d-flex flex-row mt-2 justify-content-center">
                    <div class="border border-light p-2 rounded-3">
                        <a type="button" class="" data-bs-toggle="modal" data-bs-target="#modal-alerts">
                            <i class="fa fa-bell-o fs-4"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>


    </div>

</div>

{{--<div class="cardd">
    <div class="">
        <table class="table card-table ">
            <tr class="border-bottom">
                <td>
                    <a href="{{route('detail-teacher',[$teacherDetails['id']])}}">
                        <i class="fa fa-user-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">View Profile</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{route('Teacher-Health-Record',[$teacherDetails['id']])}}">
                        <i class="fa fa-heartbeat" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Health Record</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>


            <tr class="border-bottom">
                <td>
                    <a href="{{route('teacher-skills',[$teacherDetails['id']])}}">
                        <i class="fa fa-inr" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Subject Mapping</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{route('teacher-hours',[$teacherDetails['id']])}}">
                        <i class="fa fa-inr" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Teacher Hours</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>


            <tr class="border-bottom">
                <td>
                    <a href="{{route('my-leave',[$teacherDetails['id']])}}">
                        <i class="fa fa-child" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">My Leaves</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            <tr class="border-bottom">
                <td>
                    <a href="{{route('my-advance-payment')}}">
                        <i class="fa fa-id-card-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Identity</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

        </table>

    </div>
</div>--}}

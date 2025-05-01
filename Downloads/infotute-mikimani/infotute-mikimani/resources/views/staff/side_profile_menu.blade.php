<ul class="list-unstyledd">
    <li class="text-center border-bottom-0">
        <img data-no-retina="" class="img-circle rounded-circle img-responsive img-bordered-primary" src="{{$staffDetails['photo']}}" alt="John Doe" style="width: 187px;height: 200px;">
    </li>
    <li class="text-center">
        <h4 class="text-capitalize mt-3 mb-0">{{$staffDetails['first_name']}} {{$staffDetails['last_name']}}</h4>
        <p class="text-muted text-capitalize"><span style="font-weight: bold">{{$staffDetails['id_no']}}</span></p>
    </li>
    <li>
        <a class="btn btn-primary text-center btn-block" style="color: #ffffff">User Account</a>
    </li>
    <br>
</ul>
<div class="cardd">
    <div class="">
        <table class="table card-table ">
            <tr class="border-bottom">
                <td>
                    <a href="{{route('detail-staff',[$staffDetails['id']])}}">
                        <i class="fa fa-user-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">View Profile</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>

            {{--<tr class="border-bottom">
                <td>
                    <a href="{{route('Teacher-Health-Record',[$staffDetails['id']])}}">
                        <i class="fa fa-heartbeat" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Health Record</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>


            <tr class="border-bottom">
                <td>
                    <a href="{{route('teacher-skills',[$staffDetails['id']])}}">
                        <i class="fa fa-inr" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Fees & Invoices</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>


            <tr class="border-bottom">
                <td>
                    <a href="{{route('my-leave',[$staffDetails['id']])}}">
                        <i class="fa fa-child" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Activities</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>--}}

            {{--<tr class="border-bottom">
                <td>
                    <a href="{{route('my-advance-payment')}}">
                        <i class="fa fa-id-card-o" aria-hidden="true" style="color:#2196F3"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="color:#6b6f80">Identity</span>
                    </a>
                </td>
                <td class="text-right"></td>
            </tr>--}}

        </table>

    </div>
</div>

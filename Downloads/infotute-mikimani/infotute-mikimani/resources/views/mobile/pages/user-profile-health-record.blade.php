@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .user-data-card{
            margin-top: 3%;
            padding-top: 0px;
        }

        .heading{
            padding-top: 4%;
            padding-bottom: 4%;
        }
    </style>
@endsection

@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
        <div class="container">
            @include('mobile.mobile-layouts.profile-tabs')
            <h5>Medical Records</h5>
            <div class="card user-data-card" style="margin-top: 2%">
                <div class="card-body">
                    <div class="row">
                        <div class="w-50">
                            <b>Blood Group</b>
                        </div>
                        <div class="w-50">
                            {{$studentBloodGroup}}
                        </div>
                        <div class="w-50">
                            <b>Allergies</b>
                        </div>
                        <div class="w-50">
                            @php $a=null @endphp
                            @foreach($studentAllergies as $sa)
                                {{$sa->allergy_name}},
                            @endforeach
                        </div>
                        <div class="w-50">
                            <b>Medication</b>
                        </div>
                        <div class="w-50">
                            @foreach($studentMedications as $sm)
                                {{$sm->medication_name}},
                            @endforeach
                        </div>
                        <div class="w-50">
                            <b>Medical Notes</b>
                        </div>
                        <div class="w-50">
                            {{$studentMedicalNote}}
                        </div>
                        <div class="w-50">
                            <b>Immunization</b>
                        </div>
                        <div class="w-50">
                            @foreach($studentImmunization as $imm)
                                {{$imm->immunization_name}},
                            @endforeach
                        </div>
                    </div>
                    <h5>Documents</h5>
                    @foreach($studentAttachment as $sa)
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">{{$sa->title}}
                                <span style="float: right">
                                    <a target="_blank" href="{{asset("storage/attachments/".$sa->attachment_name)}}">
                                        <i class="fa fa-download" aria-hidden="true" style="color: #2196f3"></i>
                                    </a>
                                </span>
                            </li>
                        </ul>
                    @endforeach
                </div>
            </div>

            <h5>Routine checkups</h5>
            <div class="card user-data-card" style="margin-top: 2%;height: 250px;overflow: scroll">
                <div class="card-body">
                    <ul class="list-group list-group-flush" style="">
                        @foreach($studentRoutineCheckUpLogs as $key=>$rcu)
                            <?php $BMI=round($rcu->weight/(pow($rcu->height/100,2)))?>
                            <li class="list-group-item">
                                <div class="row" style=" color: #8480ae;font-size: 16px;">
                                    <div class="w-50">
                                        <b>Date</b>
                                    </div>
                                    <div class="w-50">
                                        {{\Carbon\Carbon::parse($rcu->check_up_date)->format('d-m-Y')}}
                                    </div>
                                    <div class="w-50">
                                        <b>Height : </b>
                                    </div>
                                    <div class="w-50">
                                        {{$rcu->height}} cms
                                    </div>
                                    <div class="w-50">
                                        <b>Weight : </b>
                                    </div>
                                    <div class="w-50">
                                        {{$rcu->weight}} kgs
                                    </div>
                                    <div class="w-50">
                                        <b>BMI:</b>
                                    </div>
                                    <div class="w-50">
                                        {{$BMI}}
                                        @if($BMI>=30)
                                            <label style="color: red">(Obese)</label>
                                        @elseif($BMI>=25 && $BMI<30)
                                            (Overweight)
                                        @elseif($BMI>=18 && $BMI<25)
                                            <label style="color: green">(Healthy)</label>
                                        @elseif($BMI<18)
                                            (Underweight)
                                        @endif
                                    </div>
                                    <div class="w-50">
                                        <b>Comment:</b>
                                    </div>
                                    <div class="w-50">
                                        {{$rcu->comment}}
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <h5>Incidents</h5>
            <div class="card user-data-card" style="margin-top: 2%;height: 250px;overflow: scroll">
                <div class="card-body">
                    <ul class="list-group list-group-flush" style="">
                        @foreach($studentIncidentLogs as $key=>$sil)
                            <li class="list-group-item">
                                <div class="row" style=" color: #8480ae;font-size: 16px;">
                                    <div class="w-50">
                                        <b>Date</b>
                                    </div>
                                    <div class="w-50">
                                        {{Carbon\Carbon::parse($sil->incident_date)->format('d-m-Y')}}
                                    </div>
                                    <div class="w-50">
                                        <b>Incident:</b>
                                    </div>
                                    <div class="w-50">
                                        {{$sil->incident_name}}
                                    </div>
                                    <div class="w-50">
                                        <b>Comment:</b>
                                    </div>
                                    <div class="w-50">
                                        {{$sil->comment}}
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection




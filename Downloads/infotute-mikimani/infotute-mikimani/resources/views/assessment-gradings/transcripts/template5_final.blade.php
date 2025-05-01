{{--<html>
<head>
    <title></title>
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/bootstrap.min.css')}}">
</head>
<body>--}}
        <div class="container">
            <div align="center" style="margin-top: 1%">
                <h3>Transcript 5</h3>
            </div>
            <div class="row"  style="margin-top: 1%">
                <div class="col-md-2">
                    <img id="instLogo" v-if="all.includes('instLogo')" src="{{asset("/storage/Settings/OrganizationProfile/".Session::get('acc_school')->inst_logo)}}" class="rounded float-left" height="110px" width="110px" alt="">

                </div>
                <div class="col-md-10" align="center">
                    <div>
                        <h2 id="instName" v-if="all.includes('instName')">{{\Illuminate\Support\Facades\Session::get('acc_school')->inst_name}}</h2>
                    </div>
                    <div>
                        <h5 id="instAddress" v-if="all.includes('instAddress')">{{\Illuminate\Support\Facades\Session::get('acc_school')->inst_address}}</h5>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <span style="font-weight: bold" id="instPhone" v-if="all.includes('instPhone')">{{\Illuminate\Support\Facades\Session::get('acc_school')->inst_phone}}</span>
                        </div>
                        <div class="col-md-4">
                            <span style="font-weight: bold" id="instEmail" v-if="all.includes('instEmail')">{{\Illuminate\Support\Facades\Session::get('acc_school')->inst_email}}</span>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row" style="margin-top: 2%">
                <div class="col-md-2">
                    <img id="studentPhoto" v-if="all.includes('studentPhoto')" src="{{ URL::asset('/storage/institute/demo-logo.jpg')}}" class="rounded float-left" height="110px" width="110px" alt="">

                </div>
                <div class="col-md-6">
                    <div class="box">
                        <div class="box-body">
                    <div>
                        <span id="studentName" v-if="all.includes('studentName')"><b>Name :</b> <span v-if="allValues.hasOwnProperty('studentName')"> @{{ allValues['studentName'] }}</span></span>
                    </div>
                    <div>
                        <span id="studentClass" v-if="all.includes('studentClass')"><b>Class :</b> <span v-if="allValues.hasOwnProperty('studentClass')"> @{{ allValues['studentClass'] }}</span></span>
                    </div>
                    <div>
                        <span id="studentSection" v-if="all.includes('studentSection')"><b>Section :</b> <span v-if="allValues.hasOwnProperty('studentSection')"> @{{ allValues['studentSection'] }}</span></span>
                    </div>
                    <div>
                        <span id="studentRoll" v-if="all.includes('studentRoll')"><b>Roll No :</b><span v-if="allValues.hasOwnProperty('studentRoll')"> @{{ allValues['studentRoll'] }}</span></span>
                        {{--<span id="studentRoll" v-if="all.includes('studentRoll')">Roll No : MCA11110000</span>--}}
                    </div>
                    </div>
                    </div>
                </div>
                <div align="right" class="col-md-4">
                    <div>
                        <table class="table table-bordered" border="1px" id="attendance" v-if="all.includes('attendance')">
                            <thead>
                            <tr align="center">
                                <th colspan="2">Attendance</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td style="color: green">Present</td>
                                <td style="color: green">10 (25%)</td>
                            </tr>
                            <tr>
                                <td style="color: red">Absent</td>
                                <td style="color: red">2 (10%)</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @php $grand_total    =   0; @endphp
            @php $eligible_subjects    =   0; @endphp
            @include('assessment-gradings.transcripts.template5_table_final')

            <div class="row" style="margin-top: 1%">
                <div class="col-md-6">
                    <div>
                        <span id="date" v-if="all.includes('date')">Date : {{\Carbon\Carbon::now()->format("d-m-Y")}}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="float-left">
                        <div v-if="gradeSetting.grade_period===1">
                            <span id="grandTotal" v-if="all.includes('grandTotal')">Grand Score : <span style="font-weight: bold">@{{ getGPGrandScore() }}</span></span>
                        </div>
                        <div v-else>
                            <span id="grandTotal" v-if="all.includes('grandTotal')">Grand Score : <span style="font-weight: bold">@{{ getGrandScore() }}</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-top: 8%">
                <div class="col-md-3">
                    <span id="stamp" v-if="all.includes('stamp')">Stamp</span>
                </div>
                <div class="col-md-4">
                    <div class="text-xl-center">
                        <span id="clsTeacherSign" v-if="all.includes('clsTeacherSign')">Class Teacher's Signature</span>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class=" float-right">
                        <span id="principalSign" v-if="all.includes('principalSign')">Principal's / Controller's of Examination Signature</span>
                    </div>
                </div>
            </div>


        </div>

{{--</body>
</html>--}}

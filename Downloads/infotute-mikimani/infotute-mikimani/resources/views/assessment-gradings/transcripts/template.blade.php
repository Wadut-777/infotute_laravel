{{--<html>
<head>
    <title></title>
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/bootstrap.min.css')}}">
</head>
<body>--}}
        <div class="container">
            <div align="center" style="margin-top: 1%">
                <h3>Transcript</h3>
                {{--<span id="aaa">ssss</span>--}}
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
                        {{--<div class="col-md-4">
                            <span style="font-weight: bold" id="instWebsite" v-if="all.includes('instWebsite')">Website : www.siqes.com</span>
                        </div>--}}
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
                <div class="col-md-9">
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

                    <template id="customFields">
                        <div v-for="singleField in studentDynamicFields">
                            <span v-for="(df,index) in allDynamic">
                                <span v-if="df===singleField.id">
                                    <b>@{{ singleField.label_name }}  :</b>
                                    <span v-if="allDynamicValues.hasOwnProperty(singleField.id)">
                                       @{{ allDynamicValues[singleField.id] }}
                                    </span>
                                </span>
                            </span>
                        </div>
                    </template>

                </div>
                <div class="col-md-1">
                    <div class="float-right">
                        <table border="1px" id="attendance" v-if="all.includes('attendance')">
                            <thead>
                            <tr align="center">
                                <th colspan="2">Attendance</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Present</td>
                                <td>10(25%)</td>
                            </tr>
                            <tr>
                                <td>Absent</td>
                                <td>2(10%)</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @include('assessment-gradings.transcripts.template_table')

           {{-- <div v-if="gradeSetting.grade_period===1">

                <div v-for="singlePeriod in gradePeriod">
                    <div style="margin-top: 1%"><h5>@{{ singlePeriod.name }}</h5></div>

                    <div class="">
                    <table class="" width="100%" border="1" style="text-align: center">
                        <thead>
                        <tr>
                            <th>sl</th>
                            <th>Subject(s)</th>
                            <th>Code</th>
                            <th>Credit/hr</th>
                            <th>Type</th>
                            <th>Assessment(s)</th>
                            <th>Score</th>
                            <th>Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(subject,indexA) in allStudentSubjects">
                            <td>@{{ indexA+1 }}</td>
                            <td style="padding-left: 1%" align="left">@{{ subject.id }}--@{{ subject.name }}</td>
                            <td style="padding-left: 1%" align="left">@{{ subject.code }}</td>
                            <td>@{{ subject.credit }}</td>
                            <td style="padding-left: 1%" align="left">@{{ subject.subject_type }}</td>
                            <td style="padding-left: 1%" align="left">
                                <p v-for="(assessment,index) in allAssessments">
                                    <span v-if="assessment.grade_period_id  === singlePeriod.id">
                                        @{{ assessment['id'] }}--@{{ assessment['name'] }}
                                    </span>
                                </p>

                                <p v-for="(subAss,index) in subjectAssessments">
                                    <span v-if="subAss.grade_period_id  === singlePeriod.id">
                                            <span v-if="subject.id===subAss.type_id">
                                            @{{ subAss['assessment_id'] }}--@{{ subAss['assName'] }}
                                        </span>
                                    </span>
                                </p>
                                <p v-for="(secAss,index) in sectionAssessments">
                                    <span v-if="secAss.grade_period_id  === singlePeriod.id">
                                        <span v-if="subject.id===secAss.subId">
                                            @{{ secAss['assessment_id'] }}--@{{ secAss['assName'] }}
                                        </span>
                                    </span>
                                </p>
                            </td>
                            <td style="padding-left: 2%" align="left">

                                <p v-for="(assessment,index) in allAssessments">
                                    <span v-if="assessment.grade_period_id  === singlePeriod.id">
                                        <span style="font-weight: bold">@{{ assScore(assessment['id']) }}</span>
                                    </span>
                                </p>

                                <p v-for="(subAss,index) in subjectAssessments">
                                    <span v-if="subAss['type_id']===subject.id">
                                        <span v-if="subAss.grade_period_id  === singlePeriod.id">
                                            <span style="font-weight: bold">@{{ assScore(subAss['assessment_id']) }}</span>
                                        </span>
                                    </span>
                                </p>

                                <p v-for="(secAss,index) in sectionAssessments">
                                    <span v-if="secAss['subId']===subject.id">
                                        <span v-if="secAss.grade_period_id  === singlePeriod.id">
                                            <span style="font-weight: bold">@{{ assScore(secAss['assessment_id']) }}</span>
                                        </span>
                                    </span>
                                </p>

                            </td>

                            <td>
                                <span style="font-weight: bold">@{{ getSubjectTotalScore(subject.id,singlePeriod.id) }}</span>
                            </td>
                        </tr>

                        </tbody>
                    </table>
                </div>

                </div>

                <div style="margin-top: 1%"><h5>Consolidated Score</h5></div>
                <div class="">
                    <table class="" width="100%" border="1" style="text-align: center">
                        <thead>
                        <tr>
                            <th>sl</th>
                            <th>Subject(s)</th>
                            <th v-for="singlePeriod in gradePeriod">
                               <span>@{{ singlePeriod.name }}( @{{ ((singlePeriod.weight/gradePeriodTotal)*100).toFixed(2) }} % )</span>
                            </th>
                            <th>Consolidated Score</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(subject,indexA) in allStudentSubjects">
                                <td>@{{ indexA+1 }}</td>
                                <td style="padding-left: 1%" align="left">@{{ subject.name }}</td>
                                <td v-for="singlePeriod in gradePeriod">
                                    <span v-if="((((singlePeriod.weight/gradePeriodTotal)*100)/100)*(getSubjectTotalScore(subject.id,singlePeriod.id))).toFixed(2)==='0.00'">
                                    </span>
                                    <span v-else>
                                       @{{ ((((singlePeriod.weight/gradePeriodTotal)*100)/100)*(getSubjectTotalScore(subject.id,singlePeriod.id))).toFixed(2) }}
                                    </span>
                                </td>
                                <td>
                                    @{{ getConScore(subject.id) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div v-else>
                <div style="margin-top: 1%"><h5>Grading Period</h5></div>
                <div class="">
                    <table class="" width="100%" border="1" style="text-align: center">
                        <thead>
                        <tr>
                            <th>sl</th>
                            <th>Subject(s)</th>
                            <th>Code</th>
                            <th>Credit/hr</th>
                            <th>Type</th>
                            <th>Assessment(s)</th>
                            <th>Score</th>
                            <th>Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(subject,indexA) in allStudentSubjects">
                            <td>@{{ indexA+1 }}</td>
                            <td>@{{ subject.id }}--@{{ subject.name }}</td>
                            <td>@{{ subject.code }}</td>
                            <td>@{{ subject.credit }}</td>
                            <td>@{{ subject.subject_type }}</td>
                            <td style="padding-left: 2%" align="left">
                                <p v-for="(assessment,index) in allAssessments">@{{ assessment['id'] }}--@{{ assessment['name'] }}</p>

                                <p v-for="(subAss,index) in subjectAssessments">
                                    <span v-if="subject.id===subAss.type_id">@{{ subAss['assessment_id'] }}--@{{ subAss['assName'] }}</span>
                                </p>
                                <p v-for="(secAss,index) in sectionAssessments">
                                    <span v-if="subject.id===secAss.subId">@{{ secAss['assessment_id'] }}--@{{ secAss['assName'] }}</span>
                                </p>
                            </td>
                            <td style="padding-left: 2%" align="left">

                                <p v-for="(assessment,index) in allAssessments">
                                    <span style="font-weight: bold">@{{ assScore(assessment['id']) }}</span>
                                </p>


                                --}}{{--<p v-for="(assessment,index) in allAssessments" :set="check=0">
                                    <span v-for="sc in assessmentScore" >
                                        <span v-if="sc.assessment_id===assessment['id']" :set="check=assessment['id']">
                                        --}}{{----}}{{--<span v-if="sc.assessment_id===assessment['id']" :set="{check:1}" :statement="totNo++">--}}{{----}}{{--
                                            <span :set="tot=totGrade(parseInt(tot),parseInt(sc.value))">
                                            --}}{{----}}{{--<span :set="tot=parseInt(tot)+parseInt(sc.value)" >--}}{{----}}{{--
                                                    @{{ assessment['id'] }}--@{{ sc.value }} $$$@{{ totNo }}
                                            </span>
                                        </span>
                                    </span>
                                    <span v-if="check===0">N/A</span>
                                </p>--}}{{--


                                <p v-for="(subAss,index) in subjectAssessments">
                                    <span v-if="subAss['type_id']===subject.id">
                                        <span style="font-weight: bold">@{{ assScore(subAss['assessment_id']) }}</span>

                                        --}}{{--<span v-for="sc in assessmentScore">
                                            <span v-if="sc.assessment_id===subAss['assessment_id']" :set="check=1">
                                                <span :set="tot=parseInt(tot)+parseInt(sc.value)">
                                                    @{{ subAss['assessment_id'] }}--@{{ sc.value }} $$$@{{ totNo }}
                                                </span>
                                            </span>
                                        </span>
                                        <span v-if="check===0">N/A</span>--}}{{--
                                    </span>
                                </p>

                                --}}{{--<p v-for="(subAss,index) in subjectAssessments" :set="check=0">
                                    <span v-if="subAss['type_id']===subject.id">
                                        <span v-for="sc in assessmentScore">
                                            <span v-if="sc.assessment_id===subAss['assessment_id']" :set="check=1">
                                            <span v-if="sc.assessment_id===subAss['assessment_id']" :set="check=1" :statement="totNo++">
                                                <span :set="tot=parseInt(tot)+parseInt(sc.value)">
                                                    @{{ subAss['assessment_id'] }}--@{{ sc.value }} $$$@{{ totNo }}
                                                </span>
                                            </span>
                                        </span>
                                        <span v-if="check === 0">N/A</span>
                                    </span>
                                </p>--}}{{--


                                <p v-for="(secAss,index) in sectionAssessments">
                                    <span v-if="secAss['subId']===subject.id">
                                        <span style="font-weight: bold">@{{ assScore(secAss['assessment_id']) }}</span>
                                    </span>
                                </p>


                                --}}{{--<p v-for="(secAss,index) in sectionAssessments" :set="check=0">
                                    <span v-if="secAss['subId']===subject.id">
                                        <span v-for="sc in assessmentScore">
                                            <span v-if="sc.assessment_id===secAss['assessment_id']" :set="check=1">
                                            --}}{{----}}{{----}}{{----}}{{--<span v-if="sc.assessment_id===secAss['assessment_id']" :set="check=1" :statement="totNo++">--}}{{----}}{{----}}{{----}}{{--
                                                <span :set="tot=parseInt(tot)+parseInt(sc.value)">
                                                    @{{ secAss['assessment_id'] }}--@{{ sc.value }} $$$@{{ totNo }}
                                                </span>
                                            </span>
                                        </span>
                                        <span v-if="check===0">N/A</span>
                                    </span>
                                </p>--}}{{--

                            </td>

                            <td>--}}{{--@{{ tot }}--@{{ totNo }}--
                                @{{ (tot/totNo).toFixed(2) }}--}}{{--

                                <span style="font-weight: bold">@{{ getSubjectTotalScore(subject.id,null) }}</span>

                            </td>
                        </tr>

                        </tbody>
                    </table>
                </div>
            </div>--}}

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

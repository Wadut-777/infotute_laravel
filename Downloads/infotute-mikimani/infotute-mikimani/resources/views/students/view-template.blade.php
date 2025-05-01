{{-- Created and Maintained by Abinash Talukdar --}}
<html>
<head>
    <title></title>
    <style>
        .my-border{
            border: 1px;
            border-style: solid;
            border-color: black;
            margin-top: 1%;
            margin-bottom: 1%;
            margin-right: 1%;
            margin-left: 1%;
        }

        @media print {

            #printPageButton {
                display: none;
            }
        }


        /*.page {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 10mm auto;
            border: 1px #D3D3D3 solid;
            border-radius: 5px;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }
        .subpage {
            padding: 1cm;
            border: 5px red solid;
            height: 257mm;
            outline: 2cm #FFEAEA solid;
        }

        @page {
            size: A4;
            margin: 0;
        }
        @media print {
            html, body {
                width: 210mm;
                height: 297mm;
            }
            .page {
                margin: 0;
                border: initial;
                border-radius: initial;
                width: initial;
                min-height: initial;
                box-shadow: initial;
                background: initial;
                page-break-after: always;
            }
        }*/

    </style>
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/bootstrap.min.css')}}">
</head>
<body class="my-border">
    <div align="right"><button id="printPageButton" class="btn btn-primary" style="margin-top: 1%;margin-right: 1%" onclick="window.print()">Print</button></div>
    <div class="container" id="el">
        <div v-if="template_name=='template1'">
            @include('assessment-gradings.transcripts.template')
        </div>
        <div v-if="template_name=='template2'">
            @include('assessment-gradings.transcripts.template2')
        </div>
    </div>


        <script  src="{{ URL::asset('/static1/js/vue.js')}}"></script>
        <script  src="{{ URL::asset('/static1/js/axios.js')}}"></script>

    <script>
        let retTransDet = new Vue({
            el   : '#el',
            data : {
                all                    :   [],
                allValues              :   [],
                allDynamic             :   [],
                allDynamicValues       :   [],
                template_name          :   '',
                transcript_name        :   '',
                transcript_Id          :   '',
                studentDynamicFields   :   [],
                gradeSetting           :   [],
                gradePeriod            :   [],
                allStudentSubjects     :   [],
                allAssessments         :   [],
                subjectAssessments     :   [],
                sectionAssessments     :   [],
                assessmentScore        :   [],
                gradeValues            :   [],
                gradePeriodTotal       :   [],
                //check                  :    0,
                //check1                 :    0,
                //tot                    :    0,
                //totAssign              :    0,
                //totNo                  :    0,
            },
            methods:{
                getGrandScore(){
                    let tot =   0;
                    this.allStudentSubjects.forEach(singleSubject =>  {
                        tot +=  +this.getSubjectTotalScore(singleSubject.id,null);
                    });

                    if (this.gradeSetting.over_all_score_type==='grade'){
                        this.gradeValues.filter(singleValue   =>  singleValue.grade_id === this.gradeSetting.type_id).forEach(gv  =>  {
                            if ((gv.max_value >= +tot)  &&  (+tot>= gv.min_value)){
                                gradeLabel = gv.grade_letter+" - "+ gv.grade_point;
                            }
                        });
                        return tot.toFixed(2)+" ( "+gradeLabel+" )";
                    }
                    else {
                        return tot.toFixed(2);
                    }

                    //return tot.toFixed(2);
                },

                getGPGrandScore(){
                    //console.log('a');
                    let tot =   0;
                    this.allStudentSubjects.forEach(singleSubject =>  {
                        tot +=  +this.getConScore(singleSubject.id);
                    });

                    if (this.gradeSetting.over_all_score_type==='grade'){
                        this.gradeValues.filter(singleValue   =>  singleValue.grade_id === this.gradeSetting.type_id).forEach(gv  =>  {
                            if ((gv.max_value >= +tot)  &&  (+tot>= gv.min_value)){
                                gradeLabel = gv.grade_letter+" - "+ gv.grade_point;
                            }
                        });
                        return tot.toFixed(2)+" ( "+gradeLabel+" )";
                    }
                    else {
                        return tot.toFixed(2);
                    }
                },

                getConScore(subId){
                    //console.log(subId);
                    let tot =   0;
                    this.gradePeriod.forEach(singlePeriod =>  {
                        tot +=   +((((singlePeriod.weight/this.gradePeriodTotal)*100)/100)*(this.getSubjectTotalScore(subId,singlePeriod.id))).toFixed(2);
                        /*(((singlePeriod.weight/gradePeriodTotal)*100).toFixed(2)/100)*(getSubjectTotalScore(subject.id,singlePeriod.id)),subject.id);*/
                    });
                    return tot;
                },

               /* getGrandScore1(){
                    let total  =  count  =  0;
                    this.allStudentSubjects.forEach(subject => {
                        this.allAssessments.forEach(assessment => {
                            let a  = this.assessmentScore.find(singleScore => singleScore.assessment_id === assessment.id);
                            if (!!a){
                                total   += +a.value;
                                //retVar = a.value;
                            }
                            count++;
                        });

                        this.subjectAssessments.filter(singleAss => singleAss['type_id'] === subject.id).forEach(assessment => {
                            let a  = this.assessmentScore.find(singleScore => singleScore.assessment_id === assessment.assessment_id);
                            if (!!a){
                                total   +=  +a.value;
                                //retVar = a.value;
                            }
                            count++;
                        });

                        this.sectionAssessments.filter(singleAss => singleAss['subId'] === subject.id).forEach(assessment => {
                            let a  = this.assessmentScore.find(singleScore => singleScore.assessment_id === assessment.assessment_id);
                            if (!!a){
                                total   +=  +a.value;
                                //retVar = a.value;
                            }
                            count++;
                        });
                        total  =  +total.toFixed(2);
                    });

                    return (+total/+count).toFixed(2);

                },*/

                getSubjectTotalScore(subId,gpId){
                    let total = count = 0;
                    this.allAssessments.filter(singleAss => singleAss['grade_period_id'] === gpId).forEach(assessment => {
                        let a  = this.assessmentScore.find(singleScore => singleScore.assessment_id === assessment.id);
                        if (!!a){
                            total   += +a.value;
                        }
                        count++;
                    });

                    this.subjectAssessments.filter(singleAss => singleAss['type_id'] === subId).filter(singleAss => singleAss['grade_period_id'] === gpId).forEach(assessment => {
                        let a  = this.assessmentScore.find(singleScore => singleScore.assessment_id === assessment.assessment_id);
                        if (!!a){
                            total   +=  +a.value;
                        }
                        count++;
                    });

                    this.sectionAssessments.filter(singleAss => singleAss['subId'] === subId).filter(singleAss => singleAss['grade_period_id'] === gpId).forEach(assessment => {
                        let a  = this.assessmentScore.find(singleScore => singleScore.assessment_id === assessment.assessment_id);
                        if (!!a){
                            total   +=  +a.value;
                        }
                        count++;
                    });

                    if ((total===0)&&(count===0)){
                        return '';
                    }
                    else {
                        //return total+" "+count;
                        return (total/count).toFixed(2);
                    }

                },

                assScore(assId){
                     //console.log(assId);
                     let label  =   0;
                     let a      =   this.assessmentScore.find(singleScore => singleScore.assessment_id === assId);
                     //console.log(a);
                     let retVar =   "N/A";
                     if (!!a) {
                         retVar = a.value;

                         //all assessment
                         let assessmentLabel    =   this.allAssessments.find(singleAssessment   =>  singleAssessment.id === assId);
                         if (!!assessmentLabel){
                             if (assessmentLabel['grade_scale_type']   === "Percentage"){
                                 label   =   (a.value/assessmentLabel.max_point)*100;
                                 return retVar+" ( "+    +label.toFixed(2)   +" %)";
                             }
                             else if (assessmentLabel['grade_scale_type']   === "Grades"){
                                 label   =   (a.value/assessmentLabel.max_point)*100;

                                 let gradeLabel="";
                                 this.gradeValues.filter(singleValue   =>  singleValue.grade_id === assessmentLabel.grade_scale_id).forEach(gv => {
                                     if (!!gv){
                                         //console.log(gv.min_value,gv.max_value,label,retVar,gv.grade_letter);
                                         if ((gv.max_value >= +label)  &&  (+label>= gv.min_value)){
                                             //console.log(gv.min_value,gv.max_value,label,retVar,gv.grade_letter);
                                             gradeLabel = gv.grade_letter+" - "+ gv.grade_point;
                                         }
                                     }
                                     else {
                                         console.log('aa')
                                         //gradeLabel = 'PP';
                                     }
                                 });
                                 return retVar+" ( "+    gradeLabel   +" )";

                             }
                             else {
                                 return retVar;
                             }
                         }
                         else {
                                //not found
                         }

                         //subject assessment
                         let subjectAssessmentLabel  =  this.subjectAssessments.find(singleAssessment   =>  singleAssessment.assessment_id === assId);
                         if (!!subjectAssessmentLabel){
                             if (subjectAssessmentLabel['grade_scale_type']  ===  "Percentage"){
                                 label   =   (a.value/subjectAssessmentLabel.max_point)*100;
                                 return retVar+" ( "+    +label.toFixed(2)   +" %)";
                             }
                             else if (subjectAssessmentLabel['grade_scale_type']   === "Grades"){
                                 label   =   (a.value/subjectAssessmentLabel.max_point)*100;

                                 let gradeLabel =   "";
                                 this.gradeValues.filter(singleValue   =>  singleValue.grade_id === subjectAssessmentLabel.grade_scale_id).forEach(gv => {
                                     if (!!gv){
                                         //console.log(gv.min_value,gv.max_value,label,retVar,gv.grade_letter);
                                         if ((gv.max_value >= +label)  &&  (+label>= gv.min_value)){
                                             //console.log(gv.min_value,gv.max_value,label,retVar,gv.grade_letter);
                                             gradeLabel = gv.grade_letter+" - "+ gv.grade_point;
                                         }
                                     }
                                     else {
                                         console.log('aa')
                                         //gradeLabel = 'PP';
                                     }
                                 });
                                 return retVar+" ( "+    gradeLabel   +" )";

                             }
                             else {
                                 return retVar;
                             }
                         }
                         else {
                             //not found
                         }

                         //section assessment
                         let sectionAssessmentLabel  =  this.sectionAssessments.find(singleAssessment   =>  singleAssessment.assessment_id === assId);
                         if (!!sectionAssessmentLabel){
                             if (sectionAssessmentLabel['grade_scale_type']  ===  "Percentage"){
                                 label   =   (a.value/sectionAssessmentLabel.max_point)*100;
                                 return retVar+" ( "+    +label.toFixed(2)   +" %)";
                             }
                             else if (sectionAssessmentLabel['grade_scale_type']   === "Grades"){
                                 label   =   (a.value/sectionAssessmentLabel.max_point)*100;

                                 let gradeLabel="";
                                 this.gradeValues.filter(singleValue   =>  singleValue.grade_id === sectionAssessmentLabel.grade_scale_id).forEach(gv => {
                                     if (!!gv){
                                         //console.log(gv.min_value,gv.max_value,label,retVar,gv.grade_letter);
                                         if ((gv.max_value >= +label)  &&  (+label>= gv.min_value)){
                                             //console.log(gv.min_value,gv.max_value,label,retVar,gv.grade_letter);
                                             gradeLabel = gv.grade_letter+" - "+ gv.grade_point;
                                         }
                                     }
                                     else {
                                         console.log('aa')
                                         //gradeLabel = 'PP';
                                     }
                                 });
                                 return retVar+" ( "+    gradeLabel   +" )";

                             }
                             else {
                                 return retVar;
                             }
                         }
                         else {
                             //not found
                         }

                     }
                     return retVar;
                }
            },
            created:function () {
                axios({
                    method            : 'get',
                    url               : '{{route('print-transcript-details')}}',
                    params            : {
                        transcriptId    :   '{{$tid}}',
                        studentId       :   '{{$sid}}',
                    },
                })
                    .then(function (response) {
                        retTransDet.all                   =   response.data.fixedOptions;
                        retTransDet.allValues             =   response.data.fixedOptionsValue;
                        retTransDet.allDynamic            =   response.data.dynamicOptions;
                        retTransDet.allDynamicValues      =   response.data.dynamicOptionsValue;
                        retTransDet.template_name         =   response.data.template_name;
                        retTransDet.transcript_name       =   response.data.transcript_name;
                        retTransDet.studentDynamicFields  =   response.data.allDynamicFields;
                        retTransDet.gradeSetting          =   response.data.gradeSetting;
                        retTransDet.gradePeriod           =   response.data.gradePeriod;
                        retTransDet.allStudentSubjects    =   response.data.allStudentSubjects;
                        retTransDet.allAssessments        =   response.data.allAssessments;
                        retTransDet.subjectAssessments    =   response.data.subjectAssessments;
                        retTransDet.sectionAssessments    =   response.data.sectionAssessments;
                        retTransDet.assessmentScore       =   response.data.assessmentScore;
                        retTransDet.gradeValues           =   response.data.gradeValues;
                        retTransDet.gradePeriodTotal      =   response.data.gradePeriodTotal;

                    })
                    .catch(function (error) {
                        console.log(error);
                    });
            }
        });


    </script>
    <script>
        /*window.print();*/
    </script>
</body>
</html>
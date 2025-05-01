{{--@extends('layouts.master1')--}}
@extends('layouts_new.master')

@section('title')
    Transcript
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">--}}
    <link rel="stylesheet" href="https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.css">
    <style>
        .rotate {
            display:inline-block;
            filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
            -webkit-transform: rotate(270deg);
            -ms-transform: rotate(270deg);
            transform: rotate(270deg);
        }

        .tblborder, .tblborder td, .tblborder th{
            border-collapse:collapse;
            border:1px solid #000;
        }

        .tblborder td, .tblborder th{
            padding:20px 10px;
        }

    </style>
@endsection

@section('main-content')
    <div class="">
        @include('layouts.messages')
        <div class="row" id="el">
            <div>
                <template id="bs-modal">
                    <div class="row">
                        <div class="col-6">
                            <select name="" id="" @change="getTemplate($event)" style="margin-top: 2%">
                                <option value="" selected>--Select--</option>
                                @foreach($all_transcripts as $single_trans)
                                    <option value="{{$single_trans->t_id}}">{{$single_trans->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <button id="download_image">Print</button>
                            @if($link<>null)
                                <a href="{{$link}}">Download</a>
                            @endif
                        </div>
                    </div>
                    <div id="printScreen">
                        <div v-if="template_name=='template1'">
                            @include('assessment-gradings.transcripts.template_final')
                        </div>
                        <div v-else-if="template_name=='template2'">
                            @include('assessment-gradings.transcripts.template2_final')
                        </div>
                        <div v-else-if="template_name=='template3'">
                            @include('assessment-gradings.transcripts.template2_final')
                        </div>
                        <div v-else-if="template_name=='template4'">
                            @include('assessment-gradings.transcripts.template4_final')
                        </div>
                        <div v-else-if="template_name=='template5'">
                            @include('assessment-gradings.transcripts.template5_final')
                        </div>
                        <div v-else>

                        </div>
                    </div>
                </template>
            </div>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="checkbox"  id="chkstock1" >
                            <label for="chkstock1">Marks Scored/Percentage</label>
                            <input type="checkbox" id="chkstock2" >
                            <label for="chkstock2">Assessment Contribution Weightage</label>
                            <input type="checkbox" id="chkstock3" >
                            <label for="chkstock3">Assessment Marks Contributes</label>
                            <input type="checkbox"  id="chkstock4" >
                            <label for="chkstock4">Total Marks Scores</label>
                            <input type="checkbox" id="chkstock5" >
                            <label for="chkstock5">Category Marks Contribution</label>
                            <input type="checkbox" id="chkstock6" >
                            <label for="chkstock6">Category Contribution Weightage</label>
                            <input type="checkbox" id="chkstock7" >
                            <label for="chkstock7">Category Marks Contributes</label>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <style>
            div.rotate
            {
                /*  margin-left: -85px;
                  position: absolute;*/
                width: 100px;
                transform: rotate(-90deg);
                -webkit-transform: rotate(-90deg); /* Safari/Chrome */
            }
            th.rotate
            {
                height: 120px;
                /* line-height: 14px;*/
                /*padding-bottom: 20px;*/
                text-align: left;
            }
        </style>
    </div>
@endsection
@section('custom-script')
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.esm.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.js"></script>
    <script>
        $(document).ready(function () {
            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
                $('.clsCustomFields').select2();
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        });
        $(document).ready(function () {

            $(".switch input").on("change", function(e) {
                console.log(e.currentTarget.checked)
                console.log(e.currentTarget.checked)
                const isOn = e.currentTarget.checked;

                if (isOn) {
                    $(".hideme").show();
                } else {
                    $(".hideme").hide();
                }
            });

            $("#custom-switch").click(function () {
                    if ($(this).is(":checked")) {
                        $(".hideme").show();
                    } else {
                        $(".hideme").hide();
                    }
                });
            $("#chkstock1").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock1").show();
                } else {
                    $(".dvstock1").hide();
                }
            });

            $("#chkstock2").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock2").show();
                } else {
                    $(".dvstock2").hide();
                }
            });

            $("#chkstock3").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock3").show();
                } else {
                    $(".dvstock3").hide();
                }
            });
            $("#chkstock4").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock4").show();
                } else {
                    $(".dvstock4").hide();
                }
            });

            $("#chkstock5").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock5").show();
                } else {
                    $(".dvstock5").hide();
                }
            });

            $("#chkstock6").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock6").show();
                } else {
                    $(".dvstock6").hide();
                }
            });

            $("#chkstock7").click(function () {
                if ($(this).is(":checked")) {
                    $(".dvstock7").show();
                } else {
                    $(".dvstock7").hide();
                }
            });
        });

        //vuejs

        @can('transcript-write')
            @if(!in_array('transcript-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
        let app = new Vue({
                el  :   '#frameDiv',
                components: {

                },
                data:{
                    all         :   [],
                    allDynamic  :   [],
                    allDynamicValues        :   [],
                    template      :  false,
                    template2     :  false,
                    template3     :  false,
                    template4     :  false,
                    template5     :  false,
                    template_name :  null,
                    //tempSelected  :  false,
                    studentDynamicFields  :   [],

                    gradeSetting           :   [],
                    gradePeriod            :   [],
                    allStudentSubjects     :   [],
                    allAssessments         :   [],
                    subjectAssessments     :   [],
                    sectionAssessments     :   [],
                    assessmentScore        :   [],
                    gradeValues            :   [],


                },

                methods:{
                    submitTranscript(e){
                        if(confirm('Are you sure you want to save this transcript settings?')){

                        }
                        else {
                            e.preventDefault();
                        }
                    },
                    settings(event){
                        let settingType =   event.target.name;
                        let check       =   event.target.checked;
                        console.log(event.target.value);

                        //make a common function
                        if (check==true){
                            this.all.push(settingType);
                        }
                        else if (check==false){
                            for (var i=0;i<this.all.length;i++){
                                if (this.all[i]==settingType){
                                    this.all.splice(i,1);
                                }
                            }
                        }
                    },

                    dynamicSettings(event){
                        console.log(event.target.value);
                        var count   =   0;
                        var value   =   event.target.value;

                        for (var i=0;i<this.allDynamic.length;i++){
                            if (this.allDynamic[i]==value){
                                this.allDynamic.splice(i,1);
                                count++;
                                //$('#dyField'+value).prop('hidden',true);
                            }
                        }
                        if (count==0){
                            console.log('#dyField'+value);
                            this.allDynamic.push(parseInt(value));
                        }
                    },

                    getTemplate(event){
                        let selectedTemplate = event.target.value;
                        this.template_name   =   selectedTemplate;
                        this.all        =   [];
                        this.allValues  =   [];
                        this.allDynamic =   [];


                        this.template   =   false;
                        this.template2  =   false;
                        this.template3  =   false;
                        this.template4  =   false;
                        this.template5  =   false;
                        console.log(this.template_name);

                        if (selectedTemplate==='template1'){
                            this.template   =   true;
                            this.all        =  [
                                'instLogo','instName','instAddress','instPhone','instWebsite','instEmail',
                                'studentPhoto','studentName','studentClass','studentSection','studentRoll',
                                'attendance','date','grandTotal','stamp','clsTeacherSign','principalSign'
                            ];
                        }
                        else if (selectedTemplate==='template2'){
                            this.template2  =   true;
                            this.all        =  [
                                'instLogo'
                            ];
                        }
                        else if (selectedTemplate==='template3') {
                            this.template3  =   true;
                            this.all        =  [
                                'instLogo'
                            ];
                        }
                        else if (selectedTemplate==='template4'){
                            this.template4  =   true;
                            this.all        =  [
                                'instLogo'
                            ];
                        }
                        else if (selectedTemplate==='template5'){
                            this.template5  =   true;
                            this.all        =  [
                                'instLogo'
                            ];
                        }
                        else {
                            console.log('else');
                            this.template   =   false;
                            this.template2  =   false;
                            this.template3  =   false;
                            this.template4  =   false;
                            this.template5  =   false;
                        }
                    },

                    getGrandScore(){
                        return '12';
                    },

                    getSubjectTotalScore(subId){
                        return '3';
                    },

                    assScore(assId){
                        return 'A';
                    }
                },
                mounted:function(){
                    //use your select2 plugin in vue's mounted period
                },
                created(){
                    axios({
                        method   : 'get',
                        url      : '{{route('get-student-dynamic-fields')}}',
                    })
                        .then(function (response) {
                            app.studentDynamicFields  =   response.data.allDynamicFields;

                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                }
            });

        @endif
        @endcan

        //modal
        Vue.component('modal', {
            template: '#bs-modal',
        });

        let retTransDet = new Vue({
            el   : '#el',
            data : {
                all                     :   [],
                allValues               :   [],
                allDynamic              :   [],
                allDynamicValues        :   [],
                template_name           :   '',
                transcript_name         :   '',
                transcript_Id           :   '',
                studentDynamicFields    :   [],

                gradeSetting           :   [],
                gradePeriod            :   [],
                allStudentSubjects     :   [],
                allAssessments         :   [],
                subjectAssessments     :   [],
                sectionAssessments     :   [],
                assessmentScore        :   [],
                gradeValues            :   [],
                annotation_check      :    false,

            },
            methods:{
                retrieveTranscriptDetails(transId){
                    axios({
                        method            : 'get',
                        url               : '{{route('get-transcript-details')}}',
                        params            : {
                            transcriptId    :   transId,
                            std             :   '{{$studentDetails['id']}}'
                        },
                    })
                        .then(function (response) {
                            retTransDet.all             =   response.data.fixedOptions;
                            retTransDet.allValues       =   response.data.allValues;
                            retTransDet.allDynamic      =   response.data.dynamicOptions;
                            retTransDet.template_name   =   response.data.template_name;
                            retTransDet.transcript_name =   response.data.transcript_name;
                            retTransDet.studentDynamicFields  =   response.data.allDynamicFields;

                        })
                        .catch(function (error) {
                            console.log(error);
                        });

                },

                retrieveTranscriptEditDetails(transId){
                    axios({
                        method            : 'get',
                        url               : '{{route('get-transcript-details')}}',
                        params            : {
                            transcriptId    :   transId,
                        },
                    })
                        .then(function (response) {
                            appEdit.all                   =   response.data.fixedOptions;
                            appEdit.allValues             =   [];
                            appEdit.allDynamic            =   response.data.dynamicOptions;
                            appEdit.template_name         =   response.data.template_name;
                            appEdit.transcript_name       =   response.data.transcript_name;
                            appEdit.transcript_Id         =   transId;
                            appEdit.studentDynamicFields  =   response.data.allDynamicFields;
                        })
                        .catch(function (error) {
                            console.log(error);
                        });

                },

                getGrandScore(){
                    return '12';
                },

                getSubjectTotalScore(subId){
                    return '3';
                },

                assScore(assId){
                    return 'A';
                },

                getTemplate(event){
                    let selectedTemplate = event.target.value;
                    if (selectedTemplate!=="") {
                        console.log(selectedTemplate)
                        this.retrieveTranscriptDetails(selectedTemplate)
                    }
                    else{
                        this.template_name   =   "";
                        this.transcript_name =   "";
                    }
                }
            },
            created: function(){
                //this.retrieveTranscriptDetails(null)
                this.template_name   =   "";
                this.transcript_name =   "";
            }
        });

        $("#download_image").click(function(){
            screenshot();
        });

        function screenshot(){
            html2canvas(document.getElementById("printScreen")).then(function(canvas){
                downloadImage(canvas.toDataURL(),"Transcript.png");
            });
        }

        function downloadImage(uri, filename){
            var link = document.createElement('a');
            if(typeof link.download !== 'string'){
                window.open(uri);
            }
            else{
                // console.log(uri);
                link.href = uri;
                link.download = filename;
                accountForFirefox(clickLink, link);
                axios({
                    method  : 'post',
                    url     : "{{route('save-student-transcript')}}",
                    data  : {
                        student_id: '{{$studentDetails['id']}}',
                        'image' :   uri
                    },
                })
                    .then(function (response) {
                        location.reload();
                    })
                    .catch(function (error) {

                    });
            }
        }

        function clickLink(link){
            link.click();
        }

        function accountForFirefox(click){
            var link = arguments[1];
            document.body.appendChild(link);
            click(link);
            document.body.removeChild(link);
        }

    </script>
@endsection
<!-- Created and Maintained by Abinash Talukdar -->

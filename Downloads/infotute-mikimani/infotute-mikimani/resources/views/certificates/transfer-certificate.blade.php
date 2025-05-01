@extends('layouts_new.master')

@section('title')
    Transfer Certificate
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
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
            padding: 8px;
        }
    </style>
@endsection

@section('main-content')
    <div class="">

        <div class="row" id="el">
            <div class="col-md-12">
                <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                    <div class="row">
                        <div class="col-7">
                            <div class="author-thumb" style="float: left; margin-right: 10px;">
                                <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                            </div>
                            <div class="author-content" >
                                <a href="javascript:void(0);" class="h3 author-name">Transfer Certificate</a>
                                <div class="country">INFOTUTE |  School Management System</div>
                            </div>

                        </div>
                        <div class="col-5">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">Transfer Certificate</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Transfer Certificate</li>
                                    </ol>
                                </nav>
                            </div>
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


        <div class="newTranscript" id="newTranscriptDiv">
                    <div class="box" style="margin-top: 2%">
                        <div class="box bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                            <span style="margin-top: 1%;font-size: 20px">Transfer Certificate</span>
                        </div>
                        <div class="box-body">
                            <div class="row" id="frameDiv">
                                <div class="col-md-3">

                                    <select name="" id="" @change="getTemplate($event)" style="margin-top: 2%">
                                        <option value="" selected>--Select--</option>
                                        <option value="template1">DPS Jorhat Template</option>
                                    </select>

                                </div>
                                <div class="col-md-9">
                                    <div id="iframe" v-if="template_name=='template1'" style="border-style: dashed;overflow-y: scroll;height: 700px">
                                        @include('certificates.dps_jorhat_template')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


    </div>
@endsection
@section('custom-script')

    {{--<script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>--}}
    <!-- <script  src="{{ URL::asset('/static1/js/vue-min.js')}}"></script>
    <script src="https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.js"></script>

    <script  src="{{ URL::asset('/static1/js/axios.js')}}"></script> -->
    {{--<script src="https://unpkg.com/axios/dist/axios.min.js"></script>--}}


    <script>

        $(document).ready(function () {

            $('#btnNewTrans').click(function() {

                $('html, body').animate({
                    scrollTop: $("#newTranscriptDiv").offset().top
                }, 1000);
                console.log($("#newTranscriptDiv").offset());
            });

            $('.btnEditTrans').click(function() {
                $('html, body').animate({
                    scrollTop: $("div.editTranscript").offset().top
                }, 1000)
            });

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

        //vuejs

        let select2Component  =   {
            template: '<select multiple="multiple">' +
                @foreach($allDynamicFields as $singleField)
                    '<option value="{{$singleField->id}}">{{$singleField->label_name}}</option>' +
                @endforeach
                    '</select>',
            computed:{
            },
            props: [  ],
            mounted: function() {
                /*$(this.$el).select2();*/
            },
            beforeDestroy: function() {
            }
        };

            @can('transcript-write')
            @if(!in_array('transcript-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
        let app = new Vue({
                el  :   '#frameDiv',
                components: {
                    'select-2': select2Component,
                },
                data:{
                    all         :   [],
                    allDynamic  :   [],
                    allDynamicValues        :   [],
                    template      :  false,
                    template2     :  false,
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
                                'instLogo','instName','instAddress','instPhone','instWebsite','instEmail',
                                'studentPhoto','studentName','studentClass','studentSection','studentRoll',
                                'attendance','date','grandTotal','stamp','clsTeacherSign','principalSign'
                            ];
                        }
                        else {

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

        //editTranscript
        let appEdit = new Vue({
            el  :   '#editTranscript',
            components: {
                'select-2': select2Component,
            },
            data:{
                all                    :   [],
                allDynamic             :   [],
                template_name          :   null,
                transcript_Id          :   '',
                allDynamicValues       :   [],
                studentDynamicFields   :   [],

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
                submitUpdateTranscript(e){
                    if(confirm('Are you sure you want to update this transcript settings?')){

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
                        //console.log('#dyField'+value);
                        this.allDynamic.push(parseInt(value));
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

            },
            methods:{
                retrieveTranscriptDetails(transId){
                    axios({
                        method            : 'get',
                        url               : '{{route('get-transcript-details')}}',
                        params            : {
                            transcriptId    :   transId,
                        },
                    })
                        .then(function (response) {
                            retTransDet.all             =   response.data.fixedOptions;
                            retTransDet.allValues       =   [];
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
                }
            },
        });

    </script>
@endsection

@extends('layouts_new.master')

@section('title')
    Examination Schedule Plan
@endsection

@section('custom-style')
    <style xmlns:v-bind="http://www.w3.org/1999/xhtml">
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }

        td {
            border: 3px solid black;!important;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/examination.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Exam Seat Plan</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Exam Seat Plan Details</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                @include('examination.examination_sidemenu_new')
                <div class="box-body">
                    <div class="row">
                        <div class="col-9">
                <div class="row">
                    @php $myCount  =   0;@endphp
                    @foreach($room_column as $key=>$column)
                        @php ++$key;@endphp
                        <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                            <table class="table" border="1">
                                @for($i=1;$i<=$column->bench_no;$i++)
                                    <tr>
                                        @for($j=1;$j<=$column->exam_capacity;$j++)
                                            <td style="">
                                                @if(isset($sstudents[$myCount]))
                                                    @php $details   =   \App\Services\MyHelper::singleUserDetail($sstudents[$myCount]['id'],'student') @endphp
                                                    <div class="row">
                                                        <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                                        <div class="col-10">
                                                            <div class="ms-15">
                                                                <h6 class="mb-0">{{$details['first_name']}}</h6>
                                                                <p class="text-fade fs-12 mb-0">{{$sstudents[$myCount]['assessment']}}</p>
                                                                {{$key}}-{{$i}}-{{$j}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    XX
                                                @endif

                                            </td>
                                            @php $myCount++;@endphp
                                        @endfor
                                    </tr>
                                @endfor
                            </table>
                        </div>
                    @endforeach
                </div>
                    </div>
                        <div class="col-1">
                            <a href="{{route('print-seat-plan',[$ex_pl_sess_date_room_id])}}">Print</a>
                            <a href="{{route('print-seat-plan-admit',[$ex_pl_sess_date_room_id])}}">Admit</a>
                        </div>
                        {{--<div class="col-3">
                            <div class="box bg-secondary-light">
                                <div  class="box-body">
                                    <div  class="box">
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                                <div class="col-10">
                                                    <div class="ms-15">
                                                        <h6 class="mb-0">Albinus Marak</h6>
                                                        <p class="text-fade fs-12 mb-0">Class</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div  class="box">
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                                <div class="col-10">
                                                    <div class="ms-15">
                                                        <h6 class="mb-0">Anurag Thakur</h6>
                                                        <p class="text-fade fs-12 mb-0">Class</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>--}}
                    </div>
                <div class="row" style="margin-top: 2%">
                    <div class="col-4"><h5>English</h5></div>
                    <div class="col-4"><i class="fa fa-square fa-lg" aria-hidden="true" style="color: red"></i></div>
                </div>
                <div class="row">
                    <div class="col-4"><h5>Science</h5></div>
                    <div class="col-4"><i class="fa fa-square fa-lg" aria-hidden="true" style="color: green"></i></div>
                </div>
                <div class="row">
                    <div class="col-4"><h5>Maths</h5></div>
                    <div class="col-4"><i class="fa fa-square fa-lg" aria-hidden="true" style="color: blue"></i></div>
                </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('custom-script')

    {{--<script>
        $(function () {
            $('#exam_plan').removeClass("active show");
            $('#exam_schedule_plan').addClass("active show");
            @if($check==1)
                /*let idDiv = new Vue({
                        el : '#examRoomAllocation',
                        components:{
                            'vue-multiselect': window.VueMultiselect.default,
                        },
                        data () {
                            return {
                                values           :  [],
                                valuesCls        :  [],
                                valuesSections   :  [],
                                options          :  [],
                                optionsCls       :  [],
                                optionsSections  :  [],

                                date             :  [],
                                sessId           :  [],
                                sessName         :  [],
                                newSchedule      :  false,
                                allAssessments   :  [],
                                sectionsAssess   :  [],
                                tmpSectionAssess :  [],
                                //totStuds       :  0,
                                examPlans        :  [],
                                seats            :  [],
                                bench            :  [],
                                sl               :  0,
                            }
                        },
                        methods: {

                            methodSeat(cols,seat,row){
                                console.log(cols,row,seat);
                                //this.sl ++;
                                var mySeat  = this.sl;
                                this.bench.forEach((col,index)=>{
                                    for (j=1;j<=col['qty'];j++){
                                        for (i=1;i<=col['row'];i++){
                                            if ((index===cols)&&(i===row)&&(j===seat)){
                                                //console.log(cols,row,seat);
                                                //return this.sl++;
                                            }
                                        }

                                    }
                                });
                            },

                            roomSeatPlan(roomId){
                                console.log(roomId);
                                let examPlan  =  '{{$examPlan}}';
                                axios({
                                    method   : 'get',
                                    url      : '{{route('exam-room-seat-plan')}}',
                                    params   : {
                                        date            :  this.date,
                                        sessionId       :  this.session,
                                        examPlanId      :  examPlan,
                                        roomId          :  roomId,
                                    },
                                    data     : {

                                    },
                                })
                                    .then(function (response) {
                                        if (response.data.status=="success"){
                                            console.log(response.data.status);
                                            idDiv.seats  =  response.data.seats;
                                            idDiv.bench  =  response.data.bench;
                                        }
                                        else if (response.data.status=="error"){
                                            alert(response.data.message);
                                        }
                                        else {

                                        }
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            },

                            deleteExamPlanGroup(group){
                                console.log(group);
                                if (confirm("Do you want to delete ? ")){
                                    axios({
                                        method   : 'delete',
                                        url      : '{{route('delete-exam-plan-assessment')}}',
                                        params   : {
                                        },
                                        data     : {
                                            group_id   :  group,
                                        },
                                    })
                                        .then(function (response) {
                                            if (response.data.status=="success"){
                                                console.log(response.data.status);
                                                idDiv.retrieveExamSessionDetails(idDiv.session,idDiv.date,idDiv.sessName)
                                            }

                                        })
                                        .catch(function (error) {
                                            console.log(error);
                                        });
                                }
                            },

                            saveExamPlan(){
                                let examPlan  =  '{{$examPlan}}';
                                console.log(this.date,this.session,examPlan);

                                if (this.roomTotCapacity>=this.totStuds){
                                    axios({
                                        method   : 'post',
                                        url      : '{{route('save-exam-plan-assessment')}}',
                                        params   : {
                                        },
                                        data     : {
                                            date            :  this.date,
                                            sessionId       :  this.session,
                                            examPlanId      :  examPlan,
                                            sectionsAssess  :  this.sectionsAssess,
                                            rooms           :  this.values,
                                        },
                                    })
                                        .then(function (response) {
                                            if (response.data.status=="success"){
                                                console.log(response.data.status);
                                                idDiv.retrieveExamSessionDetails(idDiv.session,idDiv.date,idDiv.sessName)
                                            }
                                            else if (response.data.status=="error"){
                                                alert(response.data.message);
                                            }
                                            else {

                                            }
                                        })
                                        .catch(function (error) {
                                            console.log(error);
                                        });
                                }
                                else {
                                    alert('Total Students must be less than total seat capacity');
                                }
                            },

                            sectionAssessment(secId,assId,assStudents){
                                //console.log(secId,assId);
                                if (assStudents>0){
                                    //this.totStuds  =  0;
                                    this.sectionsAssess.forEach((value , index) => {
                                        if (secId===value['secId']){
                                            this.sectionsAssess.splice(index,1);
                                        }
                                    });

                                    let tmp = {
                                        'assId'            :  assId,
                                        'secId'            :  secId,
                                        'assStudents'      :  assStudents,
                                        'assStudents_rem'  :  assStudents,
                                    };
                                    this.sectionsAssess.push(tmp);
                                    /!*this.sectionsAssess.forEach((value , index) => {
                                        this.totStuds += value['assStudents'];
                                    });*!/
                                    //console.log(this.sectionsAssess);
                                }
                            },

                            retrieveExamSessionDetails(sessId,date,sessName){
                                console.log(sessId,date);
                                this.date     =  date;
                                this.session  =  sessId;
                                this.sessName =  sessName;
                                let examPlan  =  '{{$examPlan}}';
                                axios({
                                    method   : 'get',
                                    url      : '{{route('retrieve-exam-plan-session-schedule')}}',
                                    params   : {
                                        examPlanId         :  examPlan,
                                        examPlanSessionId  :  sessId,
                                        examPlanDate       :  date
                                    },
                                })
                                    .then(function (response) {
                                        if (response.data.status==="success"){
                                            //console.log(response.data.schedule);
                                            idDiv.examPlans  =  response.data.schedule;
                                        }
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            },

                            elementSelect(selItems){
                                var item = JSON.parse((JSON.stringify(selItems)));
                                console.log(item);
                            },

                            nameWithLang ({ room_number, exam_capacity }) {
                                return `${room_number} — [${exam_capacity}]`
                            },

                            elementSelectCls(selItems){
                                let item = JSON.parse((JSON.stringify(selItems)));
                                //var item = JSON.stringify(selItems);
                                axios({
                                    method   : 'post',
                                    url      : '{{route('retrieve-class-sections')}}',
                                    params   : {
                                    },
                                    data    :   {
                                        class  :  item
                                    }
                                })
                                    .then(function (response) {
                                        idDiv.optionsSections    =   response.data.sections;
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            },

                            elementSelectSections(selItems){

                                /!*selItems.forEach((val,ind)=>{
                                    let check = false;
                                    let secId = null;
                                    let delIndex = null;
                                    this.tmpSectionAssess.forEach((value,ind)=>{
                                        if (val['id']==value){
                                            check  =  true;
                                            delIndex  =  ind;
                                            secId  =  val['id'];
                                        }
                                    });
                                    if (!check) {
                                        this.tmpSectionAssess.push(secId);
                                    }
                                    else {
                                        this.tmpSectionAssess.splice(delIndex,1);
                                    }
                                });
                                console.log(this.tmpSectionAssess);*!/

                                this.sectionsAssess.forEach((value , index) => {
                                    let check = false;
                                    selItems.forEach((val,ind)=>{
                                        if (val['id']==value['secId']){
                                            check  =  true;
                                        }
                                    });
                                    if (!check) {
                                        this.sectionsAssess.splice(index,1);
                                    }
                                });
                                //console.log(this.tmpSectionAssess);

                                let item = JSON.parse((JSON.stringify(selItems)));
                                axios({
                                    method   : 'post',
                                    url      : '{{route('retrieve-sections-assessments')}}',
                                    params   : {
                                    },
                                    data    :   {

                                        sections    :  item,
                                        examPlanId  :  '{{$examPlan}}',
                                    }
                                })
                                    .then(function (response) {
                                        idDiv.allAssessments    =   response.data.lastNetAssessment;
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                    });
                            },

                            secWithCls ({ name, code }) {
                                return `${name} — [${code}]`
                            }

                        },
                        computed:{

                            seatNo(){
                                let seat  =  this.sl;
                                seat++;
                                return seat;
                            },

                            totStuds(){
                                let check = 0;
                                this.sectionsAssess.forEach((value , index) => {
                                    check += value['assStudents'];
                                });
                                return check;
                            },

                            roomTotCapacity(){
                                let cap  = 0;
                                this.values.forEach((sigRoom, index) => {
                                    cap += sigRoom['exam_capacity'];
                                });
                                return cap;
                            },
                        },
                        mounted(){
                            axios({
                                method   : 'get',
                                url      : '{{route('retrieve-exam-rooms')}}',
                                params   : {
                                },
                            })
                                .then(function (response) {
                                    idDiv.options    =   response.data.examRooms;
                                    //idDiv.values     =   response.data.allIdElements;
                                })
                                .catch(function (error) {
                                    console.log(error);
                                });
                        },
                        watch:{

                            newSchedule:function (value) {
                                if (this.newSchedule){
                                    console.log('true');
                                    axios({
                                        method   : 'get',
                                        url      : '{{route('retrieve-base-class')}}',
                                        params   : {
                                        },
                                    })
                                        .then(function (response) {
                                            idDiv.optionsCls    =   response.data.allClass;
                                        })
                                        .catch(function (error) {
                                            console.log(error);
                                        });

                                }
                            }
                        }
                    });*/
            @endif

        });
    </script>--}}
    <script>
        $(function () {


        });


    </script>

@endsection

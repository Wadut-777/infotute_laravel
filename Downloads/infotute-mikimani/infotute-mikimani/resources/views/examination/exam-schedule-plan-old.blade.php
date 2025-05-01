@extends('layouts.master1')

@section('title')
    Examination Schedule Plan
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style xmlns:v-bind="http://www.w3.org/1999/xhtml">
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid" id="">
        @include('layouts.messages')
        <div class="card" style="margin-top: 1%">
            <div class="card-body">
                <form action="{{'retrieve-exam-schedule-plan'}}" method="get">
                    @csrf
                    <div class="row">
                        <div class="col-md-1"><span>Exam Plan</span></div>
                        <div class="col-md-3">
                            <select name="exam_plan" id="" class="select2" required>
                                <option value="" selected hidden disabled>Select Exam Plan</option>
                                @foreach($allExamPlan as $singlePlan)
                                    <option value="{{$singlePlan->id}}"
                                            @if($check==1)
                                            @if($singlePlan->id==$examPlan) selected
                                            @php
                                                $from  = \Carbon\Carbon::parse($singlePlan->exam_from);
                                                $till  = \Carbon\Carbon::parse($singlePlan->exam_till);
                                                $day   = \Carbon\Carbon::parse($singlePlan->exam_from);
                                            @endphp
                                            @endif
                                            @endif
                                    >{{$singlePlan->name}} [ {{\Carbon\Carbon::parse($singlePlan->exam_from)->format('d-m-Y')}} - {{\Carbon\Carbon::parse($singlePlan->exam_till)->format('d-m-Y')}} ]</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn-primary">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($check==1)
                <div id="examRoomAllocation">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <span>Exam Schedule Plan</span>
                                </div>
                                <div class="col-md-6" align="right">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th>Day/Session</th>
                                    @foreach($allExamPlanSessions as $singleSession)
                                        <th scope="col">{{$singleSession->session_name}}</th>
                                    @endforeach
                                </tr>
                                @while(($day->greaterThanOrEqualTo($from))&&($day->lessThanOrEqualTo($till)))
                                    <tr @if(\Carbon\Carbon::parse($day)->format('l')=="Sunday")
                                        style="background-color:#FF0000"
                                            @endif
                                    >
                                        <th scope="row">{{\Carbon\Carbon::parse($day)->format('d-m-Y')}} [ {{\Carbon\Carbon::parse($day)->format('l')}} ]</th>
                                        @foreach($allExamPlanSessions as $singleSession)
                                            @if(\Carbon\Carbon::parse($day)->format('l')<>"Sunday")
                                                <td scope="col"><span @click="retrieveExamSessionDetails('{{$singleSession->id}}','{{Carbon\Carbon::parse($day)->format('d-m-Y')}}','{{$singleSession->session_name}}')" data-toggle="modal" data-target="#newExamSessionModal">{{$singleSession->session_name}}</span></td>
                                            @else
                                                <td scope="col"></td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    @php $day->addDays(1); @endphp
                                @endwhile
                            </table>
                        </div>
                    </div>

                    <div class="modal fade" id="newExamSessionModal" role="dialog" style="margin-top: 4%">
                        <div class="modal-dialog modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Exam Schedule for @{{ date }} ( @{{ sessName }} )</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <form action="" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div align="right">
                                            <span v-if="!newSchedule" @click="newSchedule=true"> + Add New</span>
                                        </div>
                                        <div v-if="newSchedule">
                                            <div>
                                                <span>Room Number</span>
                                                <vue-multiselect v-model="values" :custom-label="nameWithLang" name="multiExamRoom[]" tag-placeholder="Add this as new tag" label="room_number" track-by="id" :options="options" :multiple="true" @input="elementSelect" :taggable="true"></vue-multiselect>
                                                {{--<select name="" id="" class="select2" multiple>
                                                    <option value="" disabled selected hidden>Select Exam Room</option>
                                                    @foreach($examRooms as $sinRoom)
                                                        <option value="{{$sinRoom->id}}">{{$sinRoom->room_number}}</option>
                                                    @endforeach

                                                </select>--}}
                                            </div>
                                            <div class="col-md-10"><span>Total Capacity : @{{ roomTotCapacity }}</span></div>
                                            <div class="row">
                                                <div class="col-md-1"><span>Class</span></div>
                                                <div class="col-md-5">
                                                    <vue-multiselect v-model="valuesCls" name="multiClass[]" tag-placeholder="Add this as new tag" label="name" track-by="id" :options="optionsCls" :multiple="true" @input="elementSelectCls" :taggable="true"></vue-multiselect>
                                                </div>
                                                <div class="col-md-1"><span>Section</span></div>
                                                <div class="col-md-5">
                                                    <vue-multiselect v-model="valuesSections" name="multiSections[]" tag-placeholder="Add this as new tag" label="name" track-by="id" :options="optionsSections" :multiple="true" @input="elementSelectSections" :taggable="true"></vue-multiselect>
                                                </div>
                                            </div>
                                            <div>
                                                <span>Total Students : @{{ totStuds }}</span>
                                            </div>
                                            <div>
                                                <div class="row">
                                                    {{--<div class="card">
                                                        <div class="card-header"></div>
                                                        <div class="card-body">
                                                        </div>
                                                    </div>--}}
                                                    <div class="col-md-4" v-for="(sinSec,index) in valuesSections">
                                                        <div class="card">
                                                            <div class="card-header"><span>@{{sinSec['name']}}</span></div>
                                                            <div class="card-body">
                                                                <div><span style="font-weight: bold">Core</span></div>
                                                                <div v-for="(sinSection,index) in allAssessments">
                                                                    <template v-if="index==sinSec['id']">
                                                                        <template v-for="(sinAss,ind) in sinSection">
                                                                            <div v-if="sinAss['type']=='core'">
                                                                                <input type="radio" v-if="sinAss['totStudents']>0" @change="sectionAssessment(index,sinAss['assId'],sinAss['totStudents'])" :key="sinAss['assName'].ind" :id="sinAss['assName'].ind" :value="sinAss['assId']" :name="index">
                                                                                <label :for="sinAss['assName'].ind">@{{sinAss['assName']}}[ @{{ sinAss['totStudents'] }} ]</label>
                                                                            </div>
                                                                        </template>
                                                                    </template>
                                                                </div>
                                                                <div>
                                                                    <span style="font-weight: bold">Elective</span>
                                                                </div>
                                                                <div v-for="(sinSection,index) in allAssessments">
                                                                    <template v-if="index==sinSec['id']">
                                                                        <template v-for="(sinAss,ind) in sinSection">
                                                                            <div v-if="sinAss['type']=='elective'">
                                                                                <input type="radio" v-if="sinAss['totStudents']>0" @change="sectionAssessment(index,sinAss['assId'],sinAss['totStudents'])" :key="sinAss['assName'].ind" :id="sinAss['assName'].ind" :value="sinAss['assId']" :name="index">
                                                                                <label :for="sinAss['assName'].ind">@{{sinAss['assName']}}[ @{{ sinAss['totStudents'] }} ]</label>
                                                                            </div>
                                                                        </template>
                                                                    </template>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div align="right">
                                                <span class="btn btn-primary" @click="saveExamPlan()" v-if="roomTotCapacity>=totStuds && roomTotCapacity>0 && totStuds>0">Save</span>
                                                <span @click="newSchedule=false" class="btn btn-default">Close</span>
                                            </div>

                                        </div>
                                        <div>

                                            <div v-for="(groups,index) in examPlans">
                                                <div v-for="(group,inde) in groups">
                                                    <div class="row">
                                                        <div class="col-md-10">
                                                            <table class="table-bordered" width="100%" style="margin-top: 1%">
                                                                <thead class="thead-dark">
                                                                <tr>
                                                                    <th>sl</th>
                                                                    <th>Room Name</th>
                                                                    <th>Section Name  --  Assessment Name[Qty]</th>
                                                                    <th>Seat Plan</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr v-for="(room,ind) in group">
                                                                    <td>@{{ ++ind }}</td>
                                                                    <td>@{{ room['roomName'] }}</td>
                                                                    <td>
                                                                        <span style="display: block" v-for="(ass,ind) in room['assess']">@{{ ass['secName'] }} -- @{{ ass['assName'] }} [ @{{ ass['qty'] }} ]</span>
                                                                    </td>
                                                                    <td>
                                                                        <span class="btn btn-primary" @click="roomSeatPlan(room['roomId'])" data-toggle="modal" data-target="#examSeatPlan">Seat</span>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-2" style="padding-bottom: 2%">
                                                            <span class="btn btn-danger" @click="deleteExamPlanGroup(inde)">Delete</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <table class="table-bordered" width="100%">
                                                {{--<thead>
                                                <tr>
                                                    <td>sl</td>
                                                    <td>Room Name</td>
                                                    <td>Section Name  --  Assessment Name[Qty]</td>
                                                    <td>Actions</td>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(plan,index) in examPlans">
                                                    <td>@{{++index}}</td>
                                                    <td>@{{ plan['roomName'] }}</td>
                                                    <td>
                                                        <span style="display: block" v-for="(ass,ind) in plan['assess']">@{{ ass['secName'] }} -- @{{ ass['assName'] }} [ @{{ ass['qty'] }} ]</span>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                </tbody>--}}

                                                {{--<thead>
                                                <tr>
                                                    <td>sl</td>
                                                    <td>Room Name</td>
                                                    <td>Section Name  --  Assessment Name[Qty]</td>
                                                    <td>Actions</td>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="(plan,index) in examPlans">
                                                    <td>@{{++index}}</td>
                                                    <td>@{{ plan['roomName'] }}</td>
                                                    <td>
                                                        <span style="display: block" v-for="(ass,ind) in plan['assess']">@{{ ass['secName'] }} -- @{{ ass['assName'] }} [ @{{ ass['qty'] }} ]</span>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                </tbody>--}}


                                                {{--<thead>
                                                <tr>
                                                    <td>sl</td>
                                                    <td>Section Name</td>
                                                    <td>Assessment Name</td>
                                                    <td>Room(s)</td>
                                                    <td>Actions</td>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(plan,index) in examPlans">
                                                        <td>@{{++index}}</td>
                                                        <td>@{{ plan['secName'] }}</td>
                                                        <td>@{{ plan['assName'] }}</td>
                                                        <td>
                                                            <span style="display: block" v-for="(room,ind) in plan['rooms']">@{{ room['room_name'] }} [ @{{ room['qty'] }} ]</span>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>--}}
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        {{--<button type="submit" class="btn btn-primary">Save</button>--}}
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="examSeatPlan" role="dialog" style="margin-top: 4%">
                        <div class="modal-dialog modal-lg">
                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Exam Seat</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <form action="" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            <div v-for="(col,index) in bench" class="col-md-6">
                                                <div v-for="ind in col['row']" :key="ind" class="col-md-12">
                                                    <div class="row">
                                                        <div v-for="indQty in col['qty']" :key="indQty" class="col-md-3">
                                                            <span v-for="(seat,key) in seats">
                                                                {{--@{{ index }}
                                                                @{{ indQty }}
                                                                @{{ ind-1 }}--}}
                                                                <span v-if="(seat['s']==ind-1)&&(seat['c']==indQty)&&(seat['b']==index)">
                                                                    @{{ seat['stud_name'] }}(@{{ seat['student_id'] }})
                                                                </span>
                                                                {{--@{{ methodSeat(index,indQty,ind) }}
                                                                @{{ indQty*ind }}--@{{ index }}--@{{ indQty }}--@{{ ind-1 }}--@{{ seatNo }}--}}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        @endif
    </div>
@endsection

@section('custom-script')

    <script>
        $(document).ready(function () {

            @if($check==1)
                let idDiv = new Vue({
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
                                    /*this.sectionsAssess.forEach((value , index) => {
                                        this.totStuds += value['assStudents'];
                                    });*/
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

                                /*selItems.forEach((val,ind)=>{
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
                                console.log(this.tmpSectionAssess);*/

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
                    });
            @endif

        });
    </script>

@endsection

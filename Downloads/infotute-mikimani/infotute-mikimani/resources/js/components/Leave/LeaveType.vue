<template>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">
                    <div class="row">
                        <div class="col-md-6">Leave Type(s)</div>
                        <div align="right">
                        <div class="col-md-6">
                            <input type="button" class="btn btn-primary btn-sm" value=" + New Leave Type" data-bs-toggle="modal" data-bs-target="#newLeaveModal">
                        </div>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6 col-lg-3" v-for="(leave,index) in leaves">
                                <div class="box" style="background-color: lightskyblue;">
                                    <div class="box-body">
                                        <div class="position-absolute" style="z-index: 999; top:20px; right:20px;">
                                            <li style="list-style-type: none;" class="dropdown">
                                                <a data-bs-toggle="dropdown" href="#"><i class="ti-more-alt rotate-90 text-white"></i></a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item" data-toggle="modal" data-target="#editLeaveModal" @click="retrieveLeaveDetail(leave.id)"><i class="ti-pencil" style="color: #bd22bd" ></i>Edit</a>
                                                    <a class="dropdown-item"><i class="glyphicon glyphicon-trash" style="color:red"></i>Delete</a>
                                                </div>
                                            </li>
                                        </div>
                                        <h4 class="text-center"><b><i>{{leave.leave_name}}({{leave.leave_short_name}})</i></b></h4>
                                        <h5 class="text-center">Carry Over: <span v-if="leave.leave_carry_over=='1'">Yes</span>
                                            <span v-else>No</span></h5>
                                        <div class="row text-center">
                                            <div class="col-6">
                                                Teacher: {{leave.leave_teacher}}
                                            </div>
                                            <div class="col-6">
                                                Staff: {{leave.leave_staff}}
                                            </div>
                                        </div>
                                        <div align="right">
                                            <button class="btn btn-warning btn-xs" data-toggle="modal" data-target="#applyLeaveModal" @click="retrieveLeaveDetail(leave.id)" style="border-radius: 100%"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <!--<caption>List of users</caption>-->
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Short Name</th>
                                <th scope="col">Carry Over</th>
                                <th scope="col">Teacher</th>
                                <th scope="col">Staff</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody class="text-center">

                            <tr v-for="(leave,index) in leaves">
                                <th scope="row">{{++index}}</th>
                                <td>{{leave.leave_name}}</td>
                                <td>{{leave.leave_short_name}}</td>
                                <td>
                                    <span v-if="leave.leave_carry_over=='1'">Yes</span>
                                    <span v-else>No</span>
                                <td>{{leave.leave_teacher}}</td>
                                <td>{{leave.leave_staff}}</td>
                                <td>
                                    <button class="btn btn-primary btn-xs" data-toggle="modal" data-target="#applyLeaveModal" @click="retrieveLeaveDetail(leave.id)">Apply</button>&nbsp;
                                    <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-toggle="modal" data-target="#editLeaveModal" @click="retrieveLeaveDetail(leave.id)"></i></a>&nbsp;
                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color:red"></i></a>
                                </td>
                            </tr>

                            </tbody>
                        </table>
                    </div>
                    <!--<router-link :to="{ name: 'user'}">Go to User</router-link>-->
                </div>
            </div>
        </div>

        <!--<slot name="loader" v-bind:isLoading="isLoads"></slot>-->

        <!-- Apply Leave Modal -->
        <div class="modal fade" id="applyLeaveModal" ref="vuemodal" tabindex="-1" role="dialog" aria-labelledby="applyLeaveModal" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form @submit="assignLeave">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="" style="color: black">Apply Leave</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">Teacher</label>
                                    <input type="text" v-model="edit_leave.leave_teacher" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">Staff</label>
                                    <input type="text" v-model="edit_leave.leave_staff" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">From</label>
                                    <datepicker name="date_from" v-model="from" format="dd-MM-yyyy" required></datepicker>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">Till</label>
                                    <datepicker name="date_till" v-model="till" format="dd-MM-yyyy" required></datepicker>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Apply</button>
                            <button type="button" class="btn btn-secondary closee" data-dismiss="modal">Close</button>
                            <!--<input type="hidden" v-model="edit_leave.id">-->
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Save Modal -->
        <div class="modal fade" id="newLeaveModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form @submit="formSubmit">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Leave Type</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="text-success form-label">Name</label>
                                <input type="text" v-model="leave.leave_name" class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="text-success form-label">Short Hand</label>
                                <input type="text" v-model="leave.leave_short_name" class="form-control">
                                <input type="checkbox" id="check1" v-model="leave.leave_carry_over" class="form-control">
                                <label for="check1" class="text-success form-label">Carry Over</label>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">Teacher</label>
                                    <input type="text" v-model="leave.leave_teacher" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">Staff</label>
                                    <input type="text" v-model="leave.leave_staff" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                        <div v-if="result=='error'" style="margin-left: 3%;margin-right: 3%">
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-bs-dismiss="alert">&times;</button>
                                {{ error }}
                            </div>
                        </div>
                        <div v-else-if="result=='errors'" style="margin-left: 3%;margin-right: 3%">
                            <div class="alert alert-danger alert-dismissible ">
                                <button type="button" class="close" data-bs-dismiss="alert">&times;</button>
                                <ul>
                                    <li v-for="(error,index) in errors">
                                        {{ error }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div v-else-if="result=='success'" style="margin-left: 3%;margin-right: 3%">
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-bs-dismiss="alert">&times;</button>
                                    Leave Saved Successful.
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editLeaveModal" tabindex="-1" role="dialog" aria-labelledby="editLeaveModal" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form @submit="updateFormSubmit">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" style="color: black">Edit Leave Type</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                           <div class="form-group">
                            <label class="text-success form-label">Name</label>
                            <input type="text" v-model="edit_leave.leave_name" class="form-control">
                           </div>

                            <label class="text-success form-label">Short Hand</label>
                            <input type="text" v-model="edit_leave.leave_short_name" class="form-control">
                            <input id="check2" type="checkbox" v-model="edit_leave.leave_carry_over" class="form-control">
                            <label for="check2" class="text-success form-label">Carry Over</label>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">Teacher</label>
                                    <input type="text" v-model="edit_leave.leave_teacher" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label class="text-success form-label">Staff</label>
                                    <input type="text" v-model="edit_leave.leave_staff" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <!--<input type="hidden" v-model="edit_leave.id">-->
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                        </div>
                        <div v-if="result=='error'" style="margin-left: 3%;margin-right: 3%">
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                {{ error }}
                            </div>
                        </div>
                        <div v-else-if="result=='errors'" style="margin-left: 3%;margin-right: 3%">
                            <div class="alert alert-danger alert-dismissible ">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <ul>
                                    <li v-for="(error,index) in errors">
                                        {{ error }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div v-else-if="result=='success'" style="margin-left: 3%;margin-right: 3%">
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                Leave Saved Successful.
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
    //import axios from 'axios';
    import {mapGetters} from 'vuex';
    // import * as types from ".../store/types";
    import Datepicker from 'vuejs-datepicker';

    export default {
        computed: {
            ...mapGetters([
                'baseurl'
            ]),
        },
        data(){
            return{
                leave: {
                    leave_name       :  '',
                    leave_short_name :  '',
                    leave_carry_over :  false,
                    leave_teacher    :  '',
                    leave_staff      :  '',
                },
                leaves      :   [],
                result      :   false,
                error       :   '',
                errors      :   {},
                edit_leave: {
                    id               :  '',
                    leave_name       :  '',
                    leave_short_name :  '',
                    leave_carry_over :  false,
                    leave_teacher    :  '',
                    leave_staff      :  '',
                },
                editResult : false,
                editError  : '',
                editErrors : {},
                /*leaveTypeId  :  null,*/

                till    :  new Date("2020-12-31"),
                from    :  new Date("2020-01-01"),

                isLoads :  false,
            }
        },
        components: {
            Datepicker
        },
        methods: {

            assignLeave(e){
                e.preventDefault();
                $("#applyLeaveModal .closee").click();
                this.isLoads  =  true;
                axios({
                    method  :  'post',
                    url     :  "/assign-leave",
                    data:{
                        id             :  this.edit_leave.id,
                        leave_teacher  :  this.edit_leave.leave_teacher,
                        leave_staff    :  this.edit_leave.leave_staff,
                        from           :  this.from,
                        till           :  this.till,
                    }
                })
                    .then(response => {
                        this.isLoads  =  false;
                    })
                    .catch(response => {

                    })
            },

            retrieveLeaveDetail(lId){
                //console.log(lId);
                //this.isLoads = true;
                axios
                    .get('/get-single-leave',{
                        params: {
                            leaveId : lId
                        }
                    })
                    .then(response => {
                        //console.log(response);
                        this.edit_leave.id               =  response.data.leave.id;
                        this.edit_leave.leave_name       =  response.data.leave.leave_name;
                        this.edit_leave.leave_short_name =  response.data.leave.leave_short_name;
                        this.edit_leave.leave_teacher    =  response.data.leave.leave_teacher;
                        this.edit_leave.leave_staff      =  response.data.leave.leave_staff;
                        this.edit_leave.leave_carry_over =  response.data.leave.leave_carry_over;
                        //this.isLoads = false;
                    }).catch(error => {
                        console.log(error);
                });
            },

            updateFormSubmit(e) {
                e.preventDefault();
                this.result = null;
                /*this.isLoad  =  true;*/
                axios
                    .post('/update-leave-type', {
                        leave  :  this.edit_leave,
                    })
                    .then(response => {
                        console.log(response);
                        this.result  =  response.data.status;
                        /*this.isLoad  =  false;*/
                        if(response.data.status==="success"){
                            this.leaves = response.data.allLeaves;
                        }
                        else if(response.data.status==="error"){
                            this.error = response.data.message;
                        }
                        else if(response.data.status==="errors"){
                            this.errors = response.data.errors;
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });

                /*axios({
                    method   : 'post',
                    url      :  '/save-leave-type',
                    data   : {
                        leave  :  this.leave,
                    },
                    headers:{
                        'X-CSRFToken':this.csrf
                    },
                })
                    .then(function (response) {

                    })
                    .catch(function (error) {
                        console.log(error);
                    });*/


                /*axios.post('/api/v1/companies', newCompany)
                    .then(function (resp) {
                        app.$router.push({path: '/'});
                    })
                    .catch(function (resp) {
                        console.log(resp);
                        alert("Could not create your company");
                    });*/
            },

            formSubmit(e) {
                e.preventDefault();
                this.result  =  null;
                /*this.isLoad  =  true;*/
                axios
                    .post('/save-leave-type', {
                        leave  :  this.leave,
                    })
                    .then(response => {
                        console.log(response);
                        this.result  =  response.data.status;
                        /*this.isLoad  =  false;*/
                        if(response.data.status==="success"){
                            this.leave = {
                                    leave_name       :  '',
                                    leave_short_name :  '',
                                    leave_carry_over :  false,
                                    leave_teacher    :  '',
                                    leave_staff      :  '',
                            };
                            this.leaves = response.data.allLeaves;
                        }
                        else if(response.data.status==="error"){
                            this.error = response.data.message;
                        }
                        else if(response.data.status==="errors"){
                            this.errors = response.data.errors;
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });

                /*axios({
                    method   : 'post',
                    url      :  '/save-leave-type',
                    data   : {
                        leave  :  this.leave,
                    },
                    headers:{
                        'X-CSRFToken':this.csrf
                    },
                })
                    .then(function (response) {

                    })
                    .catch(function (error) {
                        console.log(error);
                    });*/


                /*axios.post('/api/v1/companies', newCompany)
                    .then(function (resp) {
                        app.$router.push({path: '/'});
                    })
                    .catch(function (resp) {
                        console.log(resp);
                        alert("Could not create your company");
                    });*/
            }
        },
        mounted() {
            console.log('Leave Type Component mounted.')
        },
        created(){
            this.isLoads = true;
            axios
                .get('/get-leave',{
                    params: {
                    }
                })
                .then(response => {
                    //console.log(response);
                    //console.log(response.data.status);
                    this.leaves = response.data.allLeaves;
                    this.isLoads = false;
                }).catch(error => {
                    console.log(error);
            });

            /*axios({
                method   : 'get',
                url      :  '/get-leave',
                params   : {
                },
                headers:{
                    'X-CSRFToken'   :   this.csrf
                },
            })
                .then(function (response) {
                    console.log(response);
                    console.log(response.data.status);
                    //this.leaves = response.data.allLeaves;
                    this.status = response.data.status;
                })
                .catch(function (error) {
                    console.log(error);
                });*/
        }
    }
</script>

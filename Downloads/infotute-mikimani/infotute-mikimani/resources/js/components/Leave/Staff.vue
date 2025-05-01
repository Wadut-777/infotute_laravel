<template>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">Staff's</div>
                <div class="box-body">
                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                        <thead class="bg-secondary text-center">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody class="text-center">
                        <tr v-for="(staff,index) in staffs">
                            <th scope="row">{{++index}}</th>
                            <td>{{staff.first_name}} {{staff.last_name}}</td>
                            <td>
                                <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-toggle="modal" data-target="#leaveHistoryModal" @click="retrieveLeaveDetail(staff.id)"></i></a>
                            </td>
                        </tr>
                        </tbody>
                    </table>

                   <!-- <slot name="loader" v-bind:isLoading="isLoad"></slot>-->

                </div>
            </div>
        </div>

        <div class="modal fade" id="leaveHistoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Leave Management</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead class="text-center">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Leave Type</th>
                                <th scope="col">Leave Assigned</th>
                                <th scope="col">Valid From</th>
                                <th scope="col">Valid Till</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody class="text-center">
                            <tr v-for="(single,index) in leaveDetail">
                                <th scope="row">{{++index}}</th>
                                <td>{{single.leave_name}}({{single.leave_short_name}})</td>
                                <td>{{single.leave_assigned}}</td>
                                <td>{{single.valid_from}}</td>
                                <td>{{single.valid_till}}</td>
                                <td>
                                    <div role="tablist">
                                        <b-button v-b-toggle="'col'+index" class="m-1 btn-xs" @click="retrieveLeaveHistory(single.id)" variant="info">Detail</b-button>
                                        <b-collapse :id="'col'+index" accordion="my-accordion" role="tabpanel">
                                            <b-card>
                                                <b-table striped hover :fields="fields" :items="leaveRequested">
                                                    <template v-slot:cell(index)="data">
                                                        {{ data.index + 1 }}
                                                    </template>
                                                </b-table>

                                                <!--<table class="table">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">From</th>
                                                        <th scope="col">Till</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(single,index) in leaveRequested">
                                                            <td>{{ ++index }}</td>
                                                            <td>{{ single.date_from }}</td>
                                                            <td>{{ single.date_till }}</td>
                                                            <td>{{ single.status }}</td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>-->

                                            </b-card>
                                        </b-collapse>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">

                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
    export default {
        data(){
            return{
                staffs         : [],
                leaveDetail    : [],

                leaveRequested : [],
                fields: [
                    // A virtual column that doesn't exist in items
                    'index',
                    // A column that needs custom formatting
                    { key: 'date_from', label: 'Date From' },
                    // A regular column
                    'date_till',
                    // A regular column
                    'status',
                ],

                isLoad  :   false,

            }
        },

        methods: {
            retrieveLeaveHistory(lId){
                console.log(lId);
                axios
                    .get('/get-leave-request',{
                        params: {
                            'id'   :  lId
                        }
                    })
                    .then(response => {
                        this.leaveRequested = response.data.leaveRequested;

                    }).catch(error => {
                    console.log(error);
                });
            },

            retrieveLeaveDetail(tId){
                console.log(tId);
                axios
                    .get('/get-leave-history',{
                        params: {
                            'type' : 'staff',
                            'id'   :  tId
                        }
                    })
                    .then(response => {
                        this.leaveDetail    = response.data.leaveDetail;
                    }).catch(error => {
                    console.log(error);
                });
            },
        },

        created() {
            this.isLoad  =  true;
            axios
                .get('/get-staff',{
                    params: {
                    }
                })
                .then(response => {
                    //console.log(response);
                    this.staffs     =  response.data.staffs;
                    this.isLoad  =  false;
                }).catch(error => {
                console.log(error);
            });
        }
    }
</script>

<style scoped>

</style>

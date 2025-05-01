<template>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">
                    Applied On
                </div>
                <div class="box-body">
                    <form @submit="formSubmit">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">From</label>
                                    <datepicker name="date_from" v-model="from" format="dd-MM-yyyy" required></datepicker>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Till</label>
                                    <datepicker name="date_till" v-model="to" format="dd-MM-yyyy" required></datepicker>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="checkbox" id="teacher" v-model="teacher">
                                    <label for="teacher">Teacher</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="checkbox" id="staff" v-model="staff">
                                    <label for="staff">Staff</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" class="btn btn-primary" value="Search">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="box">
                <div class="box-header">Leave Request</div>
                <div class="box-body">
                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                        <thead class="bg-secondary text-center">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Type</th>
                            <th scope="col">Applied On</th>
                            <th scope="col">From</th>
                            <th scope="col">Till</th>
                            <th scope="col">Day(s)</th>
                            <th scope="col">Reason</th>
                            <th scope="col">Status</th>
                        </tr>
                        </thead>
                        <tbody class="text-center">
                            <tr v-for="(single,index) in allLeaveRequest">
                                <td>{{ ++index }}</td>
                                <td>{{ single.Name }}</td>
                                <td>{{ single.user_type }}</td>
                                <td>{{ single.applied_on }}</td>
                                <td>{{ single.date_from }}</td>
                                <td>{{ single.date_till }}</td>
                                <td>{{ single.days }}</td>
                                <td>{{ single.reason }}</td>
                                <td>
                                    <select name="" id="" @change="updateStatus($event,single.id)">
                                        <option value="pending" :selected="single.status=='pending'">Pending</option>
                                        <option value="approved" :selected="single.status=='approved'">Approved</option>
                                        <option value="rejected" :selected="single.status=='rejected'">Rejected</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--<slot name="loader" v-bind:isLoading="isLoad"></slot>-->
    </div>
</template>

<script>
    import Datepicker from 'vuejs-datepicker';
    export default {
        data(){
            return{
                /*search:{*/
                    to      :  new Date(),
                    from    :  new Date(),
                    teacher :  true,
                    staff   :  true,
                /*}*/
                allLeaveRequest  :  "",

                isLoad  :  false,
            }
        },
        components: {
            Datepicker
        },
        methods:{
            updateStatus(event,lrId){
                //console.log(event.target.value,lrId);
                this.isLoad  =  true;
                axios({
                    method  :  'patch',
                    url     :  "/update-status",
                    data:{
                        leaveRequestId      :  lrId,
                        leaveRequestStatus  :  event.target.value
                    }
                })
                    .then(response => {
                        this.isLoad  =  false;
                        if (response.data.status==="success"){
                            alert("Status Updated Successful");
                        }
                        else {
                            alert("Something Went Wrong");
                        }
                    })
                    .catch(response => {
                        alert("Something Went Wrong");
                    })
            },

            formSubmit(e) {
                e.preventDefault();
                this.isLoad  =  true;
                axios
                    .get('/search-leave-request', {
                        params:{
                            /*search  :  this.search,*/
                            to      :  this.to,
                            from    :  this.from,
                            teacher :  this.teacher,
                            staff   :  this.staff
                        }
                    })
                    .then(response => {
                        //console.log(response);
                        this.allLeaveRequest  =  response.data.allLeaveRequest;
                        this.isLoad  =  false;
                    })
                    .catch(error => {
                        console.log(error);
                    });
            }
        },

        created(){
            this.isLoad  =  true;
            setTimeout(() => {
                this.isLoad = false
            },500);
        }
    }
</script>

<style scoped>

</style>

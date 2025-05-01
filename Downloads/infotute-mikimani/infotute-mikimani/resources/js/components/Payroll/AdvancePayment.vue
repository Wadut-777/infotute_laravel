<template>
    <div class="row justify-content-center">
        <div class="col-md-12 col-sm-12">
            <div class="box">
                <div class="box-header">
                    <div class="row">
                        <div class="col-md-6">Advance Payment</div>
                        <div class="col-md-6" align="right">
                            <!--<button class="btn btn-primary" data-toggle="modal" data-target="#advancePaymentModal"> + New Advance Payment</button>-->
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary text-center">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Employee Name</th>
                                <th scope="col">Employee Type</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Request Date</th>
                                <th scope="col">Required Date</th>
                                <th scope="col">Re-pay in Month(s)</th>
                                <th scope="col">Re-pay Start Month</th>
                                <th scope="col">Paid Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody class="text-center">
                            <tr v-for="(single,index) in allAdvancePayment">
                                <th scope="row">{{ ++index }}</th>
                                <td>{{ single.name }}</td>
                                <td>{{ single.emp_type }}</td>
                                <td>{{ single.amount }}</td>
                                <td>{{ single.payment_request_date }}</td>
                                <td>{{ single.payment_required_date }}</td>
                                <td>{{ single.repay_months }}</td>
                                <td>{{ single.repay_month_start }}</td>
                                <td>{{ single.payment_date }}</td>
                                <td>
                                    <template v-if="single.status=='paid'">
                                        <span style="background-color: #117700;color:#ffffff">Paid</span>
                                    </template>
                                    <template v-else>
                                        <select name="" id="" @change="updateStatus($event,single.id)">
                                            <option value="pending" :selected="single.status=='pending'">Pending</option>
                                            <option value="approved" :selected="single.status=='approved'">Approved</option>
                                            <option value="rejected" :selected="single.status=='rejected'">Rejected</option>
                                        </select>
                                    </template>
                                </td>
                                <td>
                                    <template v-if="single.status=='approved'">
                                        <button @click="advancePay(single.id)" data-toggle="modal" data-target="#payAdvancePaymentModal">Pay</button>
                                    </template>
                                    <template v-else-if="single.status=='paid'">
                                        <i class="fa fa-eye" style="color:blue" data-toggle="modal" data-target="#viewAdvanceSalaryMonthModal" @click="retrieveAdvanceSalaryMonth(single.id)"></i>
                                    </template>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <!--<slot name="loader" v-bind:isLoading="isLoad"></slot>-->

        <!-- Pay Advance Payment Month Modal -->
        <div class="modal fade" id="viewAdvanceSalaryMonthModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <!--<form @submit="submitPayment">-->
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewAdvanceSalaryMonthModalLabel">Advance Payment Month(s)</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Month</th>
                                            <th scope="col">Amount</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Paid Date</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(single,index) in findAbiMonth">
                                            <th scope="row">{{ ++index }}</th>
                                            <td>{{ single.month }}</td>
                                            <td>{{ single.amount }}</td>
                                            <td>{{ single.status }}</td>
                                            <td>{{ single.paid_on }}</td>
                                        </tr>
                                        </tbody>
                                    </table>

                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    <!--</form>-->
                </div>
            </div>
        </div>

        <!-- Pay Advance Payment Modal -->
        <div class="modal fade" id="payAdvancePaymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form @submit="submitPayment">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Pay Advance Payment</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <span>Payment Type</span>
                                        <select name="pay_type" v-model="pay_type" class="form-control">
                                            <option value="cash">Cash</option>
                                            <option value="online">Online</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <span>Amount</span>
                                        <input type="text" @keypress="isNumber" v-model="amount" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Payment Date</label>
                                        <datepicker name="pay_date" v-model="pay_date" format="dd-MM-yyyy" required></datepicker>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="button" disabled v-if="isLoad">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                Loading...
                            </button>
                            <button type="submit" class="btn btn-primary" v-else>Pay</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <input type="hidden" v-model="adPid" name="adId">
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
    import { VuejsDatatableFactory } from 'vuejs-datatable'
    import Datepicker from 'vuejs-datepicker';
    export default {
        data(){
            return{
                allAdvancePayment :  [],

                adPid             :  null,
                amount            :  null,
                pay_type          :  "cash",
                pay_date          :  new Date(),
                findAbiMonth      :  [],

                isLoad            :  false,
            }
        },

        components:{
            'datatable'  :  VuejsDatatableFactory,
            Datepicker
        },

        methods: {

            retrieveAdvanceSalaryMonth(adId){
                axios({
                    method  :  'get',
                    url     :  "/get-advance-payment-month",
                    params:{
                        advancePaymentId      :  adId,
                    }
                })
                    .then(response => {
                        if (response.data.status==="success"){
                            this.findAbiMonth  =  response.data.findAbiMonth;
                        }
                        else {
                            alert("Something Went Wrong");
                        }
                    })
                    .catch(response => {
                        alert("Something Went Wrong");
                    })
            },

            submitPayment(e){
                e.preventDefault();
                this.isLoads  =  true;
                axios({
                    method  :  'patch',
                    url     :  "/save-pay-advance-payment",
                    data:{
                        adPaymentId   :  this.adPid,
                        amount        :  this.amount,
                        pay_type      :  this.pay_type,
                        pay_date      :  this.pay_date
                    }
                })
                    .then(response => {
                        this.isLoads  =  false;
                        if(response.data.status==="success"){
                            let myfind = this.allAdvancePayment.find((p) => {
                                return p.id === this.adPid;
                            });
                            myfind.status       =  'paid';
                            myfind.payment_date =  this.pay_date;
                            alert(response.data.message)
                        }
                        else if(response.data.status==="error"){
                            alert(response.data.message);
                        }
                        else if(response.data.status==="errors"){
                        }
                    })
                    .catch(response => {

                    })
            },

            advancePay(apId){
                this.adPid  =  apId;
                let myfind = this.allAdvancePayment.find((p) => {
                    return p.id === apId;
                });
                this.amount  =  myfind.amount;
            },

            updateStatus(event,apId){
                //console.log(event.target.value,lrId);
                this.isLoad  =  true;
                axios({
                    method  :  'patch',
                    url     :  "/update-advance-payment-status",
                    data:{
                        advancePaymentId      :  apId,
                        advancePaymentStatus  :  event.target.value
                    }
                })
                    .then(response => {
                        this.isLoad  =  false;
                        if (response.data.status==="success"){
                            let myfind = this.allAdvancePayment.find((p) => {
                                return p.id === apId;
                            });
                            myfind.status = event.target.value;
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

            isNumber(evt) {
                evt = (evt) ? evt : window.event;
                var charCode = (evt.which) ? evt.which : evt.keyCode;
                if ((charCode > 31 && (charCode < 48 || charCode > 57)) && charCode !== 46) {
                    evt.preventDefault();
                } else {
                    return true;
                }
            },
        },

        computed:{

        },

        created() {
            this.isLoad  = true;
            axios
                .get('/get-all-advance-payment',{
                    params: {
                    }
                })
                .then(response => {
                    //console.log(response);
                    this.allAdvancePayment  =  response.data.allAdvancePayment;
                    this.isLoad         =  false;
                }).catch(error => {
                console.log(error);
            });
        }
    }
</script>

<style scoped>

</style>

<template>
    <div class="row justify-content-center">
        <div class="col-md-12 col-sm-12">
            <div class="box">
                <div class="box-header">
                    <div class="row">
                        <div class="col-md-4"><h3>Review Payment</h3></div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Month</label>
                                <vuejs-datepicker name="select_month" v-model="select_month" format="MM-yyyy" required></vuejs-datepicker>
                            </div>
                        </div>
                        <div class="col-md-4" align="right">
                            <button class="btn btn-success btn-xs" data-toggle="modal" data-target="#viewNewReviewModal" @click="retrieveEmp">+ New Review</button>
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
                                <th scope="col">Request Month</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody class="text-center">

                            <tr v-for="(single,index) in all_pay_slips">
                                <th scope="row">{{++index}}</th>
                                <td>{{ single.emp_name }}</td>
                                <td>{{ single.emp_type }}</td>
                                <td>{{ single.net_salary }}</td>
                                <td>{{ single.pay_month }}</td>
                                <td>{{ single.status }}</td>
                                <td class="text-left">
                                    <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-toggle="modal" data-target="#viewSalarySlipModal" @click="retrieveSalarySlip(single.id)"></i></a>
                                    <button v-if="single.status=='review'">
                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon" style="color: #1bafec" data-toggle="modal" data-target="#paymentModal" @click="paymentId(single.id)">Pay</i></a>
                                    </button>
                                    <span v-if="single.status=='review'">
                                        X
                                    </span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <!--<slot name="loader" v-bind:isLoading="isLoad"></slot>-->

        <!-- New Review Modal -->
        <div class="modal fade" id="viewNewReviewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewAdvanceSalaryMonthModalLabel">New Review</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Pay Month</label>
                            </div>
                            <div class="col-md-8">
                                <vuejs-datepicker name="pay_month" v-model="pay_month" format="MM-yyyy" required></vuejs-datepicker>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Teacher</label>
                            </div>
                            <div class="col-md-8">
                                <vue-multiselect v-model="values_teacher" name="teachers[]" tag-placeholder="Add this as new tag" label="first_name" track-by="id" :options="options_teacher" :multiple="true" :taggable="true"></vue-multiselect>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-8">
                                <div class="form-check">
                                    <input class="form-check-input" v-model="enableTeacherAllSelect" type="checkbox" value="" id="newEnableTeacherAllSelect">
                                    <label class="text-success form-label" for="newEnableTeacherAllSelect">
                                        Select All
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Staff</label>
                            </div>
                            <div class="col-md-8">
                                <vue-multiselect v-model="values_staff" name="staffs[]" tag-placeholder="Add this as new tag" label="first_name" track-by="id" :options="options_staff" :multiple="true" :taggable="true"></vue-multiselect>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-8">
                                <div class="form-check">
                                    <input class="form-check-input" v-model="enableStaffAllSelect" type="checkbox" value="" id="newEnableStaffAllSelect">
                                    <label class="text-success form-label" for="newEnableStaffAllSelect">
                                        Select All
                                    </label>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer" align="right">
                        <button type="button" class="btn btn-primary" @click="saveNewReview">Save</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewPayModalLabel">Make Payment</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Pay Date</label>
                            </div>
                            <div class="col-md-8">
                                <vuejs-datepicker name="pay_month" v-model="pay_date" format="dd-MM-yyyy" required></vuejs-datepicker>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Payment Type</label>
                            </div>
                            <div class="col-md-8">
                                <select name="" v-model="payment_type" class="form-control" required>
                                    <option value="" selected hidden>select</option>
                                    <option value="cash">Cash</option>
                                    <option value="neft">NEFT</option>
                                    <option value="other">other</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Description</label>
                            </div>
                            <div class="col-md-8">
                                <textarea name="" v-model="payment_description" class="form-control" style="width: 100%;height: auto"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" align="right">
                        <button type="button" class="btn btn-primary" @click="makePayment">Payment</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!--View Salary Slip Modal-->
        <div class="modal fade" id="viewSalarySlipModal" tabindex="-1" role="dialog" aria-labelledby="viewTemplateModal" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="viewTemplateModalLabel" style="color: black">View Salary Slip</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <template v-if="type=='monthly'">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box" style="border: 2px solid black">
                                            <div class="box-header text-center bg-success p-0">BASIC</div>
                                            <div class="box-body text-center p-1">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Month</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{month}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Payment Date</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{pay_date}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Salary Grade Name</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{grade_name}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Basic Salary</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>Rs. {{basic_salary}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Overtime Rate (Per Hour)</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>Rs. {{over_time}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Hours</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{hours}}</span>
                                                    </div>
                                                </div>
                                                <!--<div class="row">
                                                   <div class="col-md-6">
                                                       <label for="">Amount</label>
                                                   </div>
                                                   <div class="col-md-6">
                                                       <span>Rs. {{over_time*hours}}</span>
                                                   </div>
                                               </div>-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="box" style="border: 2px solid black">
                                            <div class="box-header text-center bg-success p-0">ALLOWANCES</div>
                                            <div class="box-body text-center p-1">
                                                <div class="row" v-for="(singleAllowance,index) in allAllowancesDeductions" style="" >
                                                    <template v-if="singleAllowance['allow_or_deduc']=='allowance'">
                                                        <div class="col-md-4">
                                                            <span>{{singleAllowance['name']}}</span>
                                                            <!--<input type="text" v-model="singleAllowance['allowance_label']" class="form-control" required>-->
                                                        </div>
                                                        <div class="col-md-4">
                                                        <span v-if="singleAllowance['type']=='amount'">
                                                            <span>Rs. </span>
                                                            <span>{{singleAllowance['quantity']}}</span>
                                                        </span>
                                                            <span v-else>
                                                            <span>{{singleAllowance['quantity']}}</span>
                                                            <span>% of Basic</span>
                                                        </span>
                                                            <!--<input type="text" @keypress="isNumber($event)" v-model="singleAllowance['allowance_value']" class="form-control" required>-->
                                                        </div>

                                                        <div class="col-md-2">
                                                        <span v-if="singleAllowance['type']=='amount'">
                                                            Rs. {{singleAllowance['quantity']}}
                                                        </span>
                                                            <span v-else>
                                                            Rs. {{(singleAllowance['quantity']/100)*basic_salary}}
                                                        </span>
                                                        </div>
                                                    </template>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12" >
                                                        <div class="col-md-6">
                                                            Total Allowances : Rs. {{ totAllowance }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="box" style="border: 2px solid black">
                                            <div class="box-header text-center bg-success p-0">DEDUCTIONS</div>
                                            <div class="box-body text-center p-1">
                                                <div class="row" v-for="(singleDeduction,index) in allAllowancesDeductions" style="" >
                                                    <template v-if="singleDeduction['allow_or_deduc']=='deduction'">
                                                        <div class="col-md-4">
                                                            <span>{{singleDeduction['name']}}</span>
                                                        </div>
                                                        <div class="col-md-3">
                                                        <span v-if="singleDeduction['type']=='amount'">
                                                            <span>Rs. </span>
                                                            <span>{{singleDeduction['quantity']}}</span>
                                                        </span>
                                                            <span v-else>
                                                            <span>{{singleDeduction['quantity']}}</span>
                                                            <span>% of Basic</span>
                                                        </span>
                                                        </div>
                                                        <div class="col-md-2">
                                                        <span v-if="singleDeduction['type']=='amount'">
                                                            Rs. {{singleDeduction['quantity']}}
                                                        </span>
                                                            <span v-else>
                                                             Rs. {{(singleDeduction['quantity']/100)*basic_salary}}
                                                        </span>
                                                        </div>
                                                    </template>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="col-md-6">
                                                            Total Deductions : Rs. {{totDeduction}}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mx-0 px-0">
                                        <div class="col-md-8 float-right">
                                            <div class="box" style="border: 2px solid black">
                                                <div class="box-header text-center bg-success p-0">TOTAL SALARY DETAILS</div>
                                                <div class="box-body text-center p-1">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="">Overtime</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span>(+)Rs. {{over_time*hours}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="">Gross Salary</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span>Rs. {{gross}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="">Total Deduction</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span>(-)Rs. {{totDeduction}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="row">

                                                        <div class="col-md-6">
                                                            <label for="">Net Salary</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span>Rs. {{net}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template v-else-if="type=='hourly'">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box" style="border: 2px solid black">
                                            <div class="box-header text-center bg-success p-0">BASIC</div>
                                            <div class="box-body text-center p-1">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Month</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{month}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Payment Date</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{pay_date}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Salary Grade Name</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{grade_name}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Hourly Rate</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>Rs. {{hourly_rate}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Hours</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{hours}}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Amount</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>Rs. {{hourly_rate*hours}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template v-else-if="type==''">
                            </template>
                            <template v-else>
                                <h1>Salary Slip Not Found</h1>
                            </template>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
    import { VuejsDatatableFactory } from 'vuejs-datatable'
    import Datepicker from 'vuejs-datepicker'
    export default {
        data(){
            return{
                isLoad            :  false,
                pay_month          :  new Date(),
                select_month        :   new Date(),
                all_pay_slips       :   [],

                type                     :  "",
                basic_salary             :  null,
                over_time                :  null,
                allAllowancesDeductions  :  null,
                hourly_rate              :  null,
                hours                    :  null,
                pay_date                 :  new Date(),
                month                    :  null,

                options_teacher: [
                    /*{'teacher_id': 'transport', 'teacher_name': 'Transport'},
                    {'teacher_id': 'hostel', 'teacher_name': 'Hostel'},*/
                ],
                values_teacher: null,

                options_staff: [
                    /*{'staff_id': 'transport', 'staff_name': 'Transport'},
                    {'staff_id': 'hostel', 'staff_name': 'Hostel'},*/
                ],
                values_staff: null,

                enableTeacherAllSelect  :   null,
                enableStaffAllSelect  :   null,

                payment_description :   null,
                payment_type :   "cash",
                payment_id  :   null,
            }
        },

        components:{
            'datatable'  :  VuejsDatatableFactory,
            'vuejs-datepicker' :  Datepicker,
            'vue-multiselect': window.VueMultiselect.default,
        },

        methods: {
            retrieveSalarySlip(ssId){
                this.type                     =  "";
                //this.teacherId                =  tId;
                this.basic_salary             =  null;
                this.over_time                =  null;
                this.allAllowancesDeductions  =  null;
                this.hourly_rate              =  null;
                this.hours                    =  null;
                this.pay_date                 =  null;
                this.month                    =  null;

                axios
                    .get('/get-salary-slip-details',{
                        params: {
                            's_s_id'    :  ssId
                        }
                    })
                    .then(response => {
                        if(response.data.salary_emp.length!==""){
                            this.type        =  response.data.template_type;
                            this.grade_name  =  response.data.gradeName;
                            this.hours       =  response.data.salary_emp.hours;
                            this.month       =  response.data.salary_emp.pay_month;
                            this.pay_date    =  response.data.salary_emp.paid_on;
                            if (this.type=="monthly"){
                                this.basic_salary  =  response.data.salary_emp.basic_salary;
                                this.over_time     =  response.data.salary_emp.overtime;
                                this.allAllowancesDeductions  =  response.data.allAlloDeduc;
                            }
                            else {
                                this.hourly_rate    =  response.data.salary_emp.hourly_rate;
                            }

                        }
                    }).catch(error => {
                    console.log(error);
                });
            },

            retrieveEmp(){
              console.log('aa')
                axios
                    .get('/get-emp-list',{
                        params: {
                        }
                    })
                    .then(response => {
                        this.options_teacher    =   response.data.allTeachers;
                        this.options_staff    =   response.data.allStaffs;
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },

            saveNewReview(){
                axios
                    .post('/save-new-review',{
                        "staffs"    :   this.values_staff,
                        "teachers"  :   this.values_teacher,
                        "month"     :   this.pay_month,
                    })
                    .then(response => {
                        if (response.data.status=="success"){
                            alert(response.data.message);

                        }
                        else {
                            alert(response.data.message);
                        }

                    })
                    .catch(error => {
                        console.log(error);
                    });
            },

            paymentId(paymentId){
                this.payment_id =   paymentId;
            },

            makePayment(){
                axios
                    .post('/emp-make-payment',{
                        "payment_type"    :   this.payment_type,
                        "description"     :   this.payment_description,
                        "date"            :   this.pay_date,
                        'payment_id'      :   this.payment_id,
                    })
                    .then(response => {
                        if (response.data.status=="success"){
                            alert(response.data.message);
                        }
                        else {
                            alert(response.data.message);
                        }

                    })
                    .catch(error => {
                        console.log(error);
                    });
            }

        },

        computed:{
            net(){
                return this.gross - this.totDeduction;
            },

            gross(){
                if (this.hours!==0){
                    var overtime  =  this.over_time  *  this.hours
                    return this.totAllowance + parseInt(this.basic_salary) + overtime;
                }
                else {
                    return this.totAllowance + parseInt(this.basic_salary);
                }
            },

            totDeduction(){
                let totDeduc  = 0;
                this.allAllowancesDeductions.forEach((sinDeduc, index) => {
                    if (sinDeduc['allow_or_deduc']=="deduction"){
                        if (sinDeduc['quantity']!==''){
                            let quantity  =  parseInt(sinDeduc['quantity']);
                            if (sinDeduc['type']=="amount") {
                                totDeduc += quantity;
                            }
                            else {
                                totDeduc += (quantity/100) * this.basic_salary;
                            }
                        }
                    }
                });
                return totDeduc;
            },

            totAllowance(){
                let totAllowan  = 0;
                this.allAllowancesDeductions.forEach((sinAllo, index) => {
                    if (sinAllo['allow_or_deduc']=="allowance") {
                        if (sinAllo['quantity']!==''){
                            let quantity  =  parseInt(sinAllo['quantity']);
                            if (sinAllo['type'] == "amount") {
                                totAllowan += quantity;
                            } else {
                                totAllowan += (quantity / 100) * this.basic_salary;
                            }
                        }
                    }
                });
                return totAllowan;
            }
        },

        watch:{
            select_month:function () {
                //console.log(this.month);
                this.isLoad  =  true;
                axios
                    .get('/get-all-payslip',{
                        params: {
                            'month'        :  this.select_month
                        }
                    })
                    .then(response => {
                        if(response.data.status=="success"){
                            this.all_pay_slips  =   response.data.salarySlips;
                        }
                        this.isLoad  =  false;
                    }).catch(response => {
                    this.isLoad  =  false;

                })
            },

            enableTeacherAllSelect: function (val) {
                if (this.enableTeacherAllSelect===true){
                    this.values_teacher    =   this.options_teacher;
                }
                else{
                    this.values_teacher    =   [];
                }
            },

            enableStaffAllSelect: function (val) {
                if (this.enableStaffAllSelect===true){
                    this.values_staff    =   this.options_staff;
                }
                else{
                    this.values_staff    =   [];
                }
            },

        },

        created() {
            this.isLoad  =  true;
            axios
                .get('/get-all-payslip',{
                    params: {
                        'month'        :  this.select_month
                    }
                })
                .then(response => {
                    if(response.data.status=="success"){
                        this.all_pay_slips  =   response.data.salarySlips;
                    }
                    this.isLoad  =  false;
                }).catch(response => {
                this.isLoad  =  false;

            })
        }
    }
</script>

<style scoped>
    @import "https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.css";
</style>

<template>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">Staff's Custom Salary Template</div>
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
                                <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-toggle="modal" data-target="#viewCustomTemplateModal" @click="retrieveCustomSalaryTemplateDetail(staff.id)"></i></a>&nbsp;
                                <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-toggle="modal" data-target="#editCustomTemplateModal" @click="retrieveCustomSalaryTemplateDetail(staff.id)"></i></a>&nbsp;
                                <button class="btn btn-success btn-xs" data-toggle="modal" data-target="#assignSalaryModal" @click="retrieveSalaryDetail(staff.id)">Manage Template</button>
                            </td>
                        </tr>
                        </tbody>
                    </table>

                    <slot name="loader" v-bind:isLoading="isLoad"></slot>

                </div>
            </div>
        </div>

       <!-- <slot name="loader" v-bind:isLoading="isLoad"></slot>-->

        <div class="modal fade" id="assignSalaryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form @submit="updateEmpSalaryTemplate">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Manage Template</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    Salary Type
                                </div>
                                <div class="col-md-8">
                                    <select name="" v-model="salary_template_type" @change="retSalaryTemplates($event)" class="form-control">
                                        <option value="" selected hidden>Select</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="hourly">Hourly</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-4">
                                    Salary Template
                                </div>
                                <div class="col-md-8">
                                    <select name="" v-model="salary_template_id" class="form-control">
                                        <option value="" selected hidden>Select</option>
                                        <option :value="template.id" v-for="(template) in templates">{{ template.grade_name }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary active">Update</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!--View Custom Salary Template Modal-->
        <div class="modal fade" id="viewCustomTemplateModal" tabindex="-1" role="dialog" aria-labelledby="viewTemplateModal" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog modal-lg" style="max-width: 60% !important;" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="viewTemplateModalLabel" style="color: black">View Salary Template</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="container-fluid">
                            <template v-if="type=='monthly'">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header">Basic</div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Salary Grade Name</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{grade_name}}</span>
                                                        <!--<input type="text" v-model="grade_name" class="form-control" required>-->
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Basic Salary</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{basic_salary}}</span>
                                                        <!--<input type="text" @keypress="isNumber($event)" v-model.number="basic_salary" class="form-control" required>-->
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Overtime Rate (Per Hour)</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span>{{over_time}}</span>
                                                        <!--<input type="text" @keypress="isNumber($event)" v-model="over_time" class="form-control" required>-->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card" style="height: auto">
                                            <div class="card-header">Allowances</div>
                                            <div class="card-body">
                                                <div class="row" v-for="(singleAllowance,index) in allAllowancesDeductions" style="padding-bottom: 2%" >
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
                                        <div class="card" style="height: auto">
                                            <div class="card-header">Deductions</div>
                                            <div class="card-body">
                                                <div class="row" v-for="(singleDeduction,index) in allAllowancesDeductions" style="padding-bottom: 2%" >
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
                                            <div class="card">
                                                <div class="card-header">Total Salary Details</div>
                                                <div class="card-body">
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
                                                            <span>Rs. {{totDeduction}}</span>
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
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header">Basic</div>
                                            <div class="card-body">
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
                                                        <span>{{hourly_rate}}</span>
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
                                <h1>Template Not Selected</h1>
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

        <!--Edit Custom Salary Template Modal-->
        <div class="modal fade" id="editCustomTemplateModal" tabindex="-1" role="dialog" aria-labelledby="viewTemplateModal" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog modal-lg" style="max-width: 60% !important;" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="editCustomTemplateModalLabel" style="color: black">Edit Salary Template</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form @submit="updateCustomSalary">
                        <div class="modal-body">
                            <div class="container-fluid">
                                <template v-if="type=='monthly'">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-header">Basic</div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="">Salary Grade Name</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span>{{grade_name}}</span>
                                                            <!--<input type="text" v-model="grade_name" class="form-control" required>-->
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="">Basic Salary</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <!--<span>{{basic_salary}}</span>-->
                                                            <input type="text" @keypress="isNumber($event)" v-model.number="basic_salary" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="">Overtime Rate (Per Hour)</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <!--<span>{{over_time}}</span>-->
                                                            <input type="text" @keypress="isNumber($event)" v-model="over_time" class="form-control" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card" style="height: auto">
                                                <div class="card-header">Allowances</div>
                                                <div class="card-body">
                                                    <div class="row" v-for="(singleAllowance,index) in allAllowancesDeductions" style="" >
                                                        <template v-if="singleAllowance['allow_or_deduc']=='allowance'">
                                                            <div class="col-md-4">
                                                                <template v-if="singleAllowance['editable']==null">
                                                                    <input type="text" v-model="singleAllowance['name']" class="form-control" required>
                                                                </template>
                                                                <template v-else>
                                                                    <span>{{ singleAllowance['name'] }}</span>
                                                                </template>

                                                            </div>
                                                            <div class="col-md-2">
                                                                <input type="text" @keypress="isNumber($event)" v-model="singleAllowance['quantity']" class="form-control" required>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div>
                                                                    <input type="radio" value="percentage" v-model="singleAllowance['type']" :name="'typeAllo' + index" @click="changeAllowanceOrDeductionType( index ,'percentage','allowance')">
                                                                    <label for="">% of Basic</label>
                                                                </div>
                                                                <div>
                                                                    <input type="radio" value="amount" :name="'typeAllo' + index" @click="changeAllowanceOrDeductionType( index ,'amount','allowance')" v-model="singleAllowance['type']">
                                                                    <label for="">Rs.</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                        <span v-if="singleAllowance['type']=='amount'">
                                                            Rs. {{singleAllowance['quantity']}}
                                                        </span>
                                                                <span v-else>
                                                            Rs. {{(singleAllowance['quantity']/100)*basic_salary}}
                                                        </span>
                                                            </div>
                                                            <div class="col-md-1">
                                                                <i class="fa fa-trash" v-if="singleAllowance['editable']==null" @click="deleteAllowanceOrDeduction( index )" style="color: #d0211c"></i>
                                                            </div>

                                                        </template>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12" >
                                                            <div class="col-md-6">
                                                                Total Allowances : Rs. {{ totAllowance }}
                                                            </div>
                                                            <div class="col-md-3 float-right">
                                                                <span class="btn btn-primary" @click="newAllowanceOrDeduction('allowance')">+ New</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card" style="height: auto">
                                                <div class="card-header">Deductions</div>
                                                <div class="card-body">
                                                    <div class="row" v-for="(singleDeduction,index) in allAllowancesDeductions" style="" >
                                                        <template v-if="singleDeduction['allow_or_deduc']=='deduction'">
                                                            <div class="col-md-4">
                                                                <template v-if="singleDeduction['editable']==null">
                                                                    <input type="text" v-model="singleDeduction['name']" class="form-control" required>
                                                                </template>
                                                                <template v-else>
                                                                    <span>{{ singleDeduction['name'] }}</span>
                                                                </template>

                                                            </div>
                                                            <div class="col-md-2">
                                                                <input type="text" @keypress="isNumber($event)" v-model="singleDeduction['quantity']" class="form-control" required>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div>
                                                                    <input type="radio" value="percentage" v-model="singleDeduction['type']" :name="'typeDed' + index" @click="changeAllowanceOrDeductionType( index ,'percentage','deduction')">
                                                                    <label for="">% of Basic</label>
                                                                </div>
                                                                <div>
                                                                    <input type="radio" value="amount" :name="'typeDed' + index" @click="changeAllowanceOrDeductionType( index ,'amount','deduction')" v-model="singleDeduction['type']">
                                                                    <label for="">Rs.</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                        <span v-if="singleDeduction['type']=='amount'">
                                                            Rs. {{singleDeduction['quantity']}}
                                                        </span>
                                                                <span v-else>
                                                            Rs. {{(singleDeduction['quantity']/100)*basic_salary}}
                                                        </span>
                                                            </div>
                                                            <div class="col-md-1">
                                                                <i class="fa fa-trash" v-if="singleDeduction['editable']==null" @click="deleteAllowanceOrDeduction( index )" style="color: #d0211c"></i>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="col-md-6">
                                                                Total Deductions : Rs. {{totDeduction}}
                                                            </div>
                                                            <div class="col-md-3 float-right">
                                                                <span class="btn btn-primary" @click="newAllowanceOrDeduction('deduction')">+ New</span>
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
                                                <div class="card">
                                                    <div class="card-header">Total Salary Details</div>
                                                    <div class="card-body">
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
                                                                <span>Rs. {{totDeduction}}</span>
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
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-header">Basic</div>
                                                <div class="card-body">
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
                                                            <input type="text" v-model="hourly_rate" class="form-control" required>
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
                                    <h1>Template Not Selected</h1>
                                </template>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" v-if="type=='monthly'||type=='hourly'" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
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
                templates      : [],

                salary_template_id    :  "",
                salary_template_type  :  "",

                staffId     :  null,
                type        :  null,

                grade_name     :  "",
                basic_salary   :  0,
                over_time      :  0,
                allAllowancesDeductions :  [],

                hourly_rate    :  0,

                salary_emp_id  : null,

                isLoad  : false,

            }
        },

        methods: {

            updateCustomSalary(e){
                e.preventDefault();
                this.isLoads  =  true;
                this.result   =  null;
                axios({
                    method  :  'patch',
                    url     :  "/update-custom-salary-template",
                    data:{
                        salary_emp_id            :  this.salary_emp_id,
                        type                     :  this.type,
                        hourly_rate              :  this.hourly_rate,
                        basic_salary             :  this.basic_salary,
                        over_time                :  this.over_time,
                        allAllowancesDeductions  :  this.allAllowancesDeductions,
                    }
                })
                    .then(response => {
                        this.isLoads  =  false;
                        console.log(response);
                        /*this.result  =  response.data.status;*/
                        if(response.data.status==="success"){
                            /*this.clearThings();
                            this.templates      =  response.data.allTemplates;*/
                            alert(response.data.message);
                        }
                        else if(response.data.status==="error"){
                            /*this.error = response.data.message;*/
                        }
                        else if(response.data.status==="errors"){
                            /*this.errors = response.data.errors;*/
                        }
                    })
                    .catch(response => {

                    })
            },

            changeAllowanceOrDeductionType(index,type,allOrDed){
                //console.log(this.allAllowancesDeductions);
                this.allAllowancesDeductions[index]["type"]  = type;
                //console.log(this.allAllowances);
            },

            newAllowanceOrDeduction(type){
                let newInsert = {
                    'name'            :  "",
                    'quantity'        :  0,
                    'type'            :  "amount",
                    'allow_or_deduc'  :  type,
                };
                this.allAllowancesDeductions.push(newInsert);
            },

            deleteAllowanceOrDeduction(index){
                if (confirm("Do you want to delete ? ")){
                    console.log(index);
                    let myCheck = this.allAllowancesDeductions.splice(index,1);
                    console.log(myCheck);
                    console.log(this.allAllowancesDeductions);
                }
                else {

                }
            },

            retrieveCustomSalaryTemplateDetail(sId){
                this.type                     =  "";
                this.staffId                  =  sId;
                this.basic_salary             =  null;
                this.over_time                =  null;
                this.allAllowancesDeductions  =  null;
                this.hourly_rate              =  null;

                axios
                    .get('/get-custom-salary-template-details',{
                        params: {
                            'emp_type'     : 'staff',
                            'emp_type_id'  :  sId
                        }
                    })
                    .then(response => {
                        if(response.data.salary_emp.length!==""){
                            this.type        =  response.data.salary_emp.salary_template_type;
                            this.grade_name  =  response.data.gradeName;
                            this.salary_emp_id  =  response.data.salary_emp.id;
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

            updateEmpSalaryTemplate(e){
                e.preventDefault();
                if (confirm("Updating will delete previous data. Do you still want to delete ?")){
                    //this.isLoad  =  true;
                    axios({
                        method  :  'patch',
                        url     :  "/update-emp-salary-template",
                        data:{
                            empId               :  this.staffId,
                            empType             :  "staff",
                            salaryTemplateID    :  this.salary_template_id,
                            salaryTemplateType  :  this.salary_template_type
                        }
                    })
                        .then(response => {
                            //this.isLoad  =  false;
                            if (response.data.status==="success"){
                                alert("Status Updated Successful");
                            }
                            else {
                                alert("Error");
                            }
                        })
                        .catch(response => {
                            alert("Something Went Wrong");
                        })
                }
                else {}
            },

            retSalaryTemplates($event){
                //console.log($event);
                axios
                    .get('/get-salary-templates',{
                        params: {
                            'type' : event.target.value,
                        }
                    })
                    .then(response => {
                        this.templates  =  response.data.allTemplates;

                    }).catch(error => {
                    console.log(error);
                });
            },

            retrieveSalaryDetail(sId){
                this.staffId               =  sId;
                this.salary_template_id    =  "";
                this.salary_template_type  =  "";
                axios
                    .get('/get-salary-details',{
                        params: {
                            'emp_type'     : 'staff',
                            'emp_type_id'  :  sId
                        }
                    })
                    .then(response => {
                        this.salary_template_id    =  response.data.template_type_id;
                        this.salary_template_type  =  response.data.template_type;
                        this.templates             =  response.data.allTemplates;
                    }).catch(error => {
                    console.log(error);
                });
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

            net(){
                return this.gross - this.totDeduction;
            },

            gross(){
                return this.totAllowance + parseInt(this.basic_salary);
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

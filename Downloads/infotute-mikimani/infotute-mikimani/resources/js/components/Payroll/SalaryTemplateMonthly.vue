<template>
    <div>
        <div>
            <router-link :to="{name:'template-monthly'}" class="btn btn-primary"><a style="font-size: medium">Monthly</a></router-link>
            <router-link :to="{name:'template-hourly'}" class="btn btn-default"><a style="font-size: medium">Hourly</a></router-link>

        </div>
        <div>
            <div class="box" style="margin-top: 2%">
                <div class="box-header">
                    <div class="row">
                        <div class="col-md-6">Salary Template Monthly</div>
                        <div class="col-md-6" align="right">
                            <span class="btn btn-primary btn-sm" data-toggle="modal" data-target="#newTemplateModal" @click="clearThings()">New Template</span>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary text-center">
                                <tr>
                                    <td>#</td>
                                    <td>Salary Grade</td>
                                    <td>Basic Salary</td>
                                    <td>Overtime Rate</td>
                                    <td>Action</td>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <tr v-for="(template,index) in templates">
                                    <td>{{ ++index }}</td>
                                    <td>{{ template.grade_name }}</td>
                                    <td>{{ template.basic_salary }}</td>
                                    <td>{{ template.overtime }}</td>
                                    <td>
                                        <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-toggle="modal" data-target="#viewTemplateModal" @click="retrieveTemplateDetail(template.id)"></i></a>
                                        <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-toggle="modal" data-target="#editTemplateModal" @click="retrieveTemplateDetail(template.id)"></i></a>
                                        <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: #d0211c"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

       <!-- <slot name="loader" v-bind:isLoading="isLoads"></slot>-->

        <!--New Modal-->
        <div class="modal fade" id="newTemplateModal" tabindex="-1" role="dialog" aria-labelledby="newTemplateModal" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="max-width: 70% !important;" role="document">
                <div class="modal-content">
                    <form @submit="saveNewTemplate">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Salary Template</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box">
                                            <div class="box-header">Basic</div>
                                            <div class="box-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Salary Grade Name</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" v-model="grade_name" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-6">
                                                        <label for="">Basic Salary</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" @keypress="isNumber($event)" v-model.number="basic_salary" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-6">
                                                        <label for="">Overtime Rate (Per Hour)</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" @keypress="isNumber($event)" v-model="over_time" class="form-control" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="box" style="height: auto">
                                            <div class="box-header">Allowances</div>
                                            <div class="box-body">
                                                <div class="row" v-for="(singleAllowance,index) in allAllowances" style="padding-bottom: 2%" >
                                                    <div class="col-md-4">
                                                        <input type="text" v-model="singleAllowance['allowance_label']" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" @keypress="isNumber($event)" v-model="singleAllowance['allowance_value']" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input id="radio1" type="radio" value="percentage" v-model="singleAllowance['allowance_type']" :name="'typeDed' + index" @click="changeAllowanceType( index ,'percentage')">
                                                        <label for="radio1">% of Basic</label>
                                                        <input id="radio2" type="radio" value="amount" :name="'typeDed' + index" @click="changeAllowanceType( index ,'amount')" v-model="singleAllowance['allowance_type']">
                                                        <label for="radio2">Rs.</label>

                                                    </div>
                                                    <div class="col-md-2">
                                                        <span v-if="singleAllowance['allowance_type']=='amount'">
                                                            Rs. {{singleAllowance['allowance_value']}}
                                                        </span>
                                                        <span v-else>
                                                            Rs. {{(singleAllowance['allowance_value']/100)*basic_salary}}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <i class="fa fa-trash" @click="deleteAllowance( index )" style="color: #d0211c"></i>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12" >
                                                        Total Allowances : Rs. {{ totAllowance }}
                                                        <div align="right">
                                                            <span class="btn btn-primary btn-xs" @click="newAllowances()">+ New</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="box" style="height: auto">
                                            <div class="box-header">Deductions</div>
                                            <div class="box-body">
                                                <div class="row" v-for="(singleDeduction,index) in allDeductions" style="padding-bottom: 2%" >
                                                    <div class="col-md-4">
                                                        <input type="text" v-model="singleDeduction['deduction_label']" class="form-control">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" @keypress="isNumber($event)" v-model="singleDeduction['deduction_value']" class="form-control">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input id="radio3" type="radio" value="percentage" v-model="singleDeduction['deduction_type']" :name="'type' + index" @click="changeDeductionType( index ,'percentage')">
                                                        <label for="radio3">% of Basic</label>
                                                        <input id="radio4" type="radio" value="amount" :name="'type' + index" @click="changeDeductionType( index ,'amount')" v-model="singleDeduction['deduction_type']">
                                                        <label for="radio4">Rs.</label>

                                                    </div>
                                                    <div class="col-md-2">
                                                        <span v-if="singleDeduction['deduction_type']=='amount'">
                                                            Rs. {{singleDeduction['deduction_value']}}
                                                        </span>
                                                        <span v-else>
                                                            Rs. {{(singleDeduction['deduction_value']/100)*basic_salary}}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <i class="fa fa-trash" @click="deleteDeduction( index )" style="color: #d0211c"></i>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        Total Deductions : Rs. {{totDeduction}}
                                                        <div align="right">
                                                            <span class="btn btn-primary btn-xs" @click="newDeductions()">+ New</span>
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
                                            <div class="box">
                                                <div class="box-header">Total Salary Details</div>
                                                <div class="box-body">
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
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary active">Save</button>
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
                                Template Saved Successful.
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <!--View Modal-->
        <div class="modal fade" id="viewTemplateModal" tabindex="-1" role="dialog" aria-labelledby="viewTemplateModal" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="max-width: 70% !important;" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" id="viewTemplateModalLabel" style="color: black">View Salary Template</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="box">
                                        <div class="box-header">Basic</div>
                                        <div class="box-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="">Salary Grade Name</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <span>{{grade_name}}</span>
                                                    <!--<input type="text" v-model="grade_name" class="form-control" required>-->
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-6">
                                                    <label for="">Basic Salary</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <span>{{basic_salary}}</span>
                                                    <!--<input type="text" @keypress="isNumber($event)" v-model.number="basic_salary" class="form-control" required>-->
                                                </div>
                                            </div>
                                            <div class="row mt-2">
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
                                    <div class="box" style="height: auto">
                                        <div class="box-header">Allowances</div>
                                        <div class="box-body">
                                            <div class="row" v-for="(singleAllowance,index) in allAllowances" style="padding-bottom: 2%" >
                                                <div class="col-md-4">
                                                    <span>{{singleAllowance['allowance_label']}}</span>
                                                    <!--<input type="text" v-model="singleAllowance['allowance_label']" class="form-control" required>-->
                                                </div>
                                                <div class="col-md-4">
                                                    <span v-if="singleAllowance['allowance_type']=='amount'">
                                                        <span>Rs. </span>
                                                        <span>{{singleAllowance['allowance_value']}}</span>
                                                    </span>
                                                    <span v-else>
                                                        <span>{{singleAllowance['allowance_value']}}</span>
                                                        <span>% of Basic</span>
                                                    </span>
                                                    <!--<input type="text" @keypress="isNumber($event)" v-model="singleAllowance['allowance_value']" class="form-control" required>-->
                                                </div>

                                                <div class="col-md-2">
                                                    <span v-if="singleAllowance['allowance_type']=='amount'">
                                                        Rs. {{singleAllowance['allowance_value']}}
                                                    </span>
                                                    <span v-else>
                                                        Rs. {{(singleAllowance['allowance_value']/100)*basic_salary}}
                                                    </span>
                                                </div>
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
                                    <div class="box" style="height: auto">
                                        <div class="box-header">Deductions</div>
                                        <div class="box-body">
                                            <div class="row" v-for="(singleDeduction,index) in allDeductions" style="padding-bottom: 2%" >
                                                <div class="col-md-4">
                                                     <span>{{singleDeduction['deduction_label']}}</span>
                                                </div>
                                                <div class="col-md-3">
                                                    <span v-if="singleDeduction['deduction_type']=='amount'">
                                                        <span>Rs. </span>
                                                        <span>{{singleDeduction['deduction_value']}}</span>
                                                    </span>
                                                    <span v-else>
                                                        <span>{{singleDeduction['deduction_value']}}</span>
                                                        <span>% of Basic</span>
                                                    </span>
                                                </div>
                                                <div class="col-md-2">
                                                    <span v-if="singleDeduction['deduction_type']=='amount'">
                                                        Rs. {{singleDeduction['deduction_value']}}
                                                    </span>
                                                    <span v-else>
                                                         Rs. {{(singleDeduction['deduction_value']/100)*basic_salary}}
                                                    </span>
                                                </div>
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
                                        <div class="box">
                                            <div class="box-header">Total Salary Details</div>
                                            <div class="box-body">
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

        <!--Edit Modal-->
        <div class="modal fade" id="editTemplateModal" tabindex="-1" role="dialog" aria-labelledby="editTemplateModal" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="max-width: 70% !important;" role="document">
                <div class="modal-content">
                    <form @submit="updateTemplate">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="editTemplateModalLabel" style="color: black">Edit Salary Template</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box">
                                            <div class="box-header">Basic</div>
                                            <div class="box-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label for="">Salary Grade Name</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" v-model="grade_name" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-6">
                                                        <label for="">Basic Salary</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" @keypress="isNumber($event)" v-model.number="basic_salary" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-6">
                                                        <label for="">Overtime Rate (Per Hour)</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" @keypress="isNumber($event)" v-model="over_time" class="form-control" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="box" style="height: auto">
                                            <div class="box-header">Allowances</div>
                                            <div class="box-body">
                                                <div class="row" v-for="(singleAllowance,index) in allAllowances" style="padding-bottom: 2%" >
                                                    <div class="col-md-4">
                                                        <input type="text" v-model="singleAllowance['allowance_label']" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" @keypress="isNumber($event)" v-model="singleAllowance['allowance_value']" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input id="radio5" type="radio" value="percentage" v-model="singleAllowance['allowance_type']" :name="'typeDed' + index" @click="changeAllowanceType( index ,'percentage')">
                                                        <label for="radio5">% of Basic</label>
                                                        <input id="radio6" type="radio" value="amount" :name="'typeDed' + index" @click="changeAllowanceType( index ,'amount')" v-model="singleAllowance['allowance_type']">
                                                        <label for="radio6">Rs.</label>

                                                    </div>
                                                    <div class="col-md-2">
                                                        <span v-if="singleAllowance['allowance_type']=='amount'">
                                                            Rs. {{singleAllowance['allowance_value']}}
                                                        </span>
                                                        <span v-else>
                                                            Rs. {{(singleAllowance['allowance_value']/100)*basic_salary}}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <i class="fa fa-trash" @click="deleteAllowance( index )" style="color: #d0211c"></i>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12" >
                                                        Total Allowances : Rs. {{ totAllowance }}
                                                        <div align="right">
                                                            <span class="btn btn-primary btn-xs" @click="newAllowances()">+ New</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="box" style="height: auto">
                                            <div class="box-header">Deductions</div>
                                            <div class="box-body">
                                                <div class="row" v-for="(singleDeduction,index) in allDeductions" style="padding-bottom: 2%" >
                                                    <div class="col-md-4">
                                                        <input type="text" v-model="singleDeduction['deduction_label']" class="form-control">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" @keypress="isNumber($event)" v-model="singleDeduction['deduction_value']" class="form-control">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input id="radio7" type="radio" value="percentage" v-model="singleDeduction['deduction_type']" :name="'type' + index" @click="changeDeductionType( index ,'percentage')">
                                                        <label for="radio7">% of Basic</label>
                                                        <input id="radio8" type="radio" value="amount" :name="'type' + index" @click="changeDeductionType( index ,'amount')" v-model="singleDeduction['deduction_type']">
                                                        <label for="radio8">Rs.</label>

                                                    </div>
                                                    <div class="col-md-2">
                                                        <span v-if="singleDeduction['deduction_type']=='amount'">
                                                            Rs. {{singleDeduction['deduction_value']}}
                                                        </span>
                                                        <span v-else>
                                                            Rs. {{(singleDeduction['deduction_value']/100)*basic_salary}}
                                                        </span>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <i class="fa fa-trash" @click="deleteDeduction( index )" style="color: #d0211c"></i>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        Total Deductions : Rs. {{totDeduction}}
                                                        <div align="right">
                                                            <span class="btn btn-primary btn-xs" @click="newDeductions()">+ New</span>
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
                                            <div class="box">
                                                <div class="box-header">Total Salary Details</div>
                                                <div class="box-body">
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
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary active">Update</button>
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
                                        Template Updated Successfully.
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
        name: "SalaryTemplateMonthly",
        data(){
            return{
                grade_name     :  "",
                basic_salary   :  0,
                over_time      :  0,
                allAllowances  :  [],
                allDeductions  :  [],
                templates      :  [],

                result         :   false,
                error          :   '',
                errors         :   {},

                temId          :   null,

                isLoads        :  false,
            }
        },
        methods:{

            updateTemplate(e){
                e.preventDefault();
                this.isLoads  =  true;
                this.result   =  null;
                axios({
                    method  :  'post',
                    url     :  "/update-template",
                    data:{
                        temId           :  this.temId,
                        type            :  "monthly",
                        grade_name      :  this.grade_name,
                        basic_salary    :  this.basic_salary,
                        over_time       :  this.over_time,
                        allAllowances   :  this.allAllowances,
                        allDeductions   :  this.allDeductions,
                    }
                })
                    .then(response => {
                        this.isLoads  =  false;
                        console.log(response);
                        this.result  =  response.data.status;
                        if(response.data.status==="success"){
                            this.clearThings();
                            this.templates      =  response.data.allTemplates;
                        }
                        else if(response.data.status==="error"){
                            this.error = response.data.message;
                        }
                        else if(response.data.status==="errors"){
                            this.errors = response.data.errors;
                        }
                    })
                    .catch(response => {

                    })
            },

            retrieveTemplateDetail(temId){
                this.clearThings();
                this.temId  =  temId;
                axios
                    .get('/get-templates-details',{
                        params: {
                            "template_id"  :  temId,
                            "type"         :  "monthly"
                        }
                    })
                    .then(response => {
                        this.grade_name     =  response.data.templateDetail.grade_name;
                        this.basic_salary   =  response.data.templateDetail.basic_salary;
                        this.over_time      =  response.data.templateDetail.overtime;
                        this.allAllowances  =  response.data.templateAllowances;
                        this.allDeductions  =  response.data.templateDeductions;

                    }).catch(error => {
                    console.log(error);
                });

            },

            saveNewTemplate(e){
                e.preventDefault();
                this.isLoads  =  true;
                this.result   =  null;
                axios({
                    method  :  'post',
                    url     :  "/save-new-template",
                    data:{
                        type            :  "monthly",
                        grade_name      :  this.grade_name,
                        basic_salary    :  this.basic_salary,
                        over_time       :  this.over_time,
                        allAllowances   :  this.allAllowances,
                        allDeductions   :  this.allDeductions,
                    }
                })
                    .then(response => {
                        this.isLoads  =  false;
                        console.log(response);
                        this.result  =  response.data.status;
                        if(response.data.status==="success"){
                           this.clearThings();
                           this.templates      =  response.data.allTemplates;
                        }
                        else if(response.data.status==="error"){
                            this.error = response.data.message;
                        }
                        else if(response.data.status==="errors"){
                            this.errors = response.data.errors;
                        }
                    })
                    .catch(response => {

                    })
            },

            newDeductions(){
                console.log(this.allDeductions);
                let newDeduction = {
                    'deduction_label'  :  "",
                    'deduction_value'  :  0,
                    'deduction_type'   :  "amount",
                };
                this.allDeductions.push(newDeduction);
            },

            deleteDeduction(index){
                if (confirm("Do you want to delete ? ")){
                    console.log(index);
                    let myCheck = this.allDeductions.splice(index,1);
                    console.log(myCheck);
                    console.log(this.allDeductions);
                }
                else {

                }
            },

            newAllowances(){
                //console.log(this.allAllowances);
                let newAllowance = {
                    'allowance_label'  :  "",
                    'allowance_value'  :  0,
                    'allowance_type'   :  "amount",
                };
                this.allAllowances.push(newAllowance);
            },

            changeAllowanceType(index,type){
                //console.log(this.allAllowances);
                this.allAllowances[index]["allowance_type"]  = type;
                //console.log(this.allAllowances);
            },

            changeDeductionType(index,type){
                this.allDeductions[index]["deduction_type"]  = type;
            },

            deleteAllowance(index){
                if (confirm("Do you want to delete ? ")){
                    console.log(index);
                    let myCheck = this.allAllowances.splice(index,1);
                    console.log(myCheck);
                    console.log(this.allAllowances);
                }
                else {

                }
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

            clearThings(){
                this.grade_name     =  "";
                this.basic_salary   =  0;
                this.over_time      =  0;
                this.allAllowances  =  [];
                this.allDeductions  =  [];
                /*this.result         =  "";
                this.error          =  '';
                this.errors         =  {};*/
            }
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
                this.allDeductions.forEach((sinDeduc, index) => {
                    if (sinDeduc['deduction_type']=="amount") {
                        totDeduc += parseInt(sinDeduc['deduction_value']);
                    }
                    else {
                        totDeduc += (parseInt(sinDeduc['deduction_value'])/100) * this.basic_salary;
                    }
                });
                return totDeduc;
            },

            totAllowance(){
                let totAllowan  = 0;
                this.allAllowances.forEach((sinAllo, index) => {
                    if (sinAllo['allowance_type']=="amount") {
                        totAllowan += parseInt(sinAllo['allowance_value']);
                    }
                    else {
                        totAllowan += (parseInt(sinAllo['allowance_value'])/100) * this.basic_salary;
                    }
                });
                return totAllowan;
            }
        },

        created() {
            this.isLoads = true;
            axios
                .get('/get-templates',{
                    params: {
                        "type"  :  "monthly"
                    }
                })
                .then(response => {
                    this.templates = response.data.allTemplates;
                    this.isLoads   = false;
                }).catch(error => {
                console.log(error);
            });
        }

    }

</script>

<style scoped>

</style>

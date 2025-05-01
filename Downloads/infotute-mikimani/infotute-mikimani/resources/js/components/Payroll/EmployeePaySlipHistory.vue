<template>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-6">
                    <div class="box" style="height: auto">
                        <div class="box-header">Detail</div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="" alt="emp photo">
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-3">Name</div>
                                        <div class="col-md-9">
                                            {{emp_detail['name']}}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">Phone</div>
                                        <div class="col-md-9">
                                            {{emp_detail['phone']}}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">Email</div>
                                        <div class="col-md-9">
                                            {{emp_detail['email']}}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">Type</div>
                                        <div class="col-md-9">
                                            {{emp_detail['type']}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="box" style="height: auto">
                        <div class="box-header">Payment</div>
                        <div class="box-body">
                            <div class="col-md-12">
                                <div align="right">
                                    <button class="btn btn-success btn-xs" data-toggle="modal" data-target="#viewMakePaymentModal" @click="retrieveCustomSalaryTemplateDetail">Make Payment</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-12">
            <div class="box">
                <div class="box-header">Payment History (Salary Slip)</div>
                <div class="box-body">
                    <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                        <thead class="bg-secondary text-center">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Month</th>
                            <th scope="col">Payment Date</th>
                            <th scope="col">Net Salary(Rs)</th>
                            <!--<th scope="col">Amount Paid(Rs)</th>-->
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody class="text-center">
                        <tr v-for="(single,index) in allSalarySlip">
                            <th scope="row">{{++index}}</th>
                            <td>{{ single.pay_month }}</td>
                            <td>{{ single.paid_on }}</td>
                            <td>{{ single.net_salary }}</td>
                            <!--<td>{{ single.amount_paid }}</td>-->
                            <td>{{ single.status }}</td>
                            <td>
                                <a class="tooltip-toggle" data-tooltip="View"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec" data-toggle="modal" data-target="#viewSalarySlipModal" @click="retrieveSalarySlip(single.id)"></i></a>

                                <!--<i class="fa fa-eye" style="color:blue" data-toggle="modal" data-target="#viewCustomTemplateModal" @click="retrieveCustomSalaryTemplateDetail(teacher.id)"></i>
                                <button data-toggle="modal" data-target="#assignSalaryModal" @click="retrieveSalaryDetail(teacher.id)">Manage Template</button>
                                <i class="fa fa-edit" style="color:blue" data-toggle="modal" data-target="#editCustomTemplateModal" @click="retrieveCustomSalaryTemplateDetail(teacher.id)"></i>-->
                            </td>
                        </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <!--<slot name="loader" v-bind:isLoading="isLoad"></slot>-->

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

        <!--View Make Payment Modal-->
        <div class="modal fade" id="viewMakePaymentModal" tabindex="-1" role="dialog" aria-labelledby="viewTemplateModal" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="max-width: 70% !important;" role="document">
                <div class="modal-content">
                    <form @submit="submitPayment">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="viewMakePaymentModalLabel" style="color: black">Make Payment</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="d-flex justify-content-center" v-if="isLoad">
                                    <div class="spinner-border text-info" style="width: 5rem; height: 5rem;" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </div>

                                <template v-if="type=='monthly'">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="box" style="border: 2px solid black">
                                                <div class="box-header text-center bg-success p-0">BASIC</div>
                                                <div class="box-body text-center p-1">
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
                                                                <span>{{basic_salary}}</span>
                                                            </div>
                                                        </div>
                                                    <div class="row">
                                                            <div class="col-md-6">
                                                                <label for="">Overtime Rate (Per Hour)</label>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <span>{{over_time}}</span>
                                                            </div>
                                                        </div>
                                                    <div class="row">
                                                            <div class="col-md-6">
                                                                <label for="">Hours</label>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="text" v-model="hours" @keypress="isNumber" required>
                                                            </div>
                                                        </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="box" style="border: 2px solid black">
                                                <div class="box-header text-center bg-success p-0">PAYMENT DETAIL</div>
                                                <div class="box-body text-center p-1">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="">Pay Month</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <vuejs-datepicker name="pay_month" v-model="pay_month" format="MM-yyyy" required></vuejs-datepicker>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-md-4">
                                                            <label for="">Paid On</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <vuejs-datepicker name="paid_on" v-model="pay_date" format="dd-MM-yyyy" required></vuejs-datepicker>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-md-4">
                                                            <label for="">Payment Type</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select name="" v-model="payment_type" class="form-control" required>
                                                                <option value="" selected hidden>select</option>
                                                                <option value="cash">Cash</option>
                                                                <option value="neft">NEFT</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-md-4">
                                                            <label for="">Description</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <textarea name="" v-model="payment_description" class="form-control" style="width: 100%;height: auto"></textarea>
                                                        </div>
                                                    </div>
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
                                                                <span>(+) Rs. {{over_time * hours}}</span>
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
                                                                <span>(-) Rs. {{totDeduction}}</span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <label for=""><b>Net Salary</b></label>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <span><b>Rs. {{net}}</b></span>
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
                                            <div class="box" style="border: 2px solid black">
                                                <div class="box-header text-center bg-success p-0">BASIC</div>
                                                <div class="box-body text-center p-1">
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
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="">Hours</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <input type="text" v-model="hours" @keypress="isNumber" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="">Total Amount</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span>Rs. {{hourly_rate*hours}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="box" style="border: 2px solid black">
                                                <div class="box-header text-center bg-success p-0">PAYMENT DETAIL</div>
                                                <div class="box-body text-center p-1">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="">Pay Month</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <vuejs-datepicker name="pay_month" v-model="pay_month" format="MM-yyyy" required></vuejs-datepicker>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-md-4">
                                                            <label for="">Paid On</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <vuejs-datepicker name="paid_on" v-model="pay_date" format="dd-MM-yyyy" required></vuejs-datepicker>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-md-4">
                                                            <label for="">Payment Type</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <select name="" v-model="payment_type" class="form-control" required>
                                                                <option value="" selected hidden>select</option>
                                                                <option value="cash">Cash</option>
                                                                <option value="neft">NEFT</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-md-4">
                                                            <label for="">Description</label>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <textarea name="" v-model="payment_description" class="form-control" style="width: 100%;height: auto"></textarea>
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
                            <button type="submit" class="btn btn-primary">Make Payment</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="box">
            <div class="box-body">
                <div class="row">
                    <div class="col-5">
                        <div class="box" style="border: 2px solid black">
                            <div class="box-header text-center bg-success p-0">
                                EMPLYOEE
                            </div>
                            <div class="box-body text-center p-1">
                                <b>G B Ellington</b>
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="box" style="border: 2px solid black">
                            <div class="box-header text-center bg-success p-0">
                               NUMBER
                            </div>
                            <div class="box-body text-center p-1">
                                <b>1234C</b>
                            </div>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="box" style="border: 2px solid black">
                            <div class="box-header text-center bg-success p-0">
                                EMPLYOER
                            </div>
                            <div class="box-body text-center p-1">
                                <b>Flywheel & Drigtwood Ltd</b>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <div class="box" style="border: 2px solid black">
                            <div class="box-header text-center bg-success p-0">
                                PAYMENTS
                            </div>
                            <div class="box-body text-center p-1">
                                <table style="width: 100%">
                                    <tr>
                                        <th>Description</th>
                                        <th>Hours</th>
                                        <th>Rate</th>
                                        <th>Amount</th>
                                    </tr>
                                    <tr>
                                        <td>Standard Rate</td>
                                        <td>17.00</td>
                                        <td>12.50</td>
                                        <td>212.50</td>
                                    </tr>
                                    <tr>
                                        <td>Overtime</td>
                                        <td>5.00</td>
                                        <td>25.00</td>
                                        <td>125.00</td>
                                    </tr>
                                    <tr>
                                        <td>Total Hourly Pay</td>
                                        <td></td>
                                        <td></td>
                                        <td>337.50</td>
                                    </tr>
                                    <tr>
                                        <td>Basic Pay</td>
                                        <td></td>
                                        <td></td>
                                        <td>610.00</td>
                                    </tr>
                                    <tr>
                                        <td>OSPP Added</td>
                                        <td></td>
                                        <td></td>
                                        <td>128.73</td>
                                    </tr>

                                    <tr>
                                        <td><b>TOTAL</b></td>
                                        <td></td>
                                        <td></td>
                                        <td><b>1,07,623</b></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="box" style="border: 2px solid black">
                            <div class="box-header text-center bg-success p-0">
                                DEDUCTIONS
                            </div>
                            <div class="box-body text-center p-1">
                                <table style="width: 100%">
                                    <tr>
                                        <th>Income Tax</th>
                                        <th>238.18</th>
                                    </tr>
                                    <tr>
                                        <td>National Insurance</td>
                                        <td>86.54</td>
                                    </tr>
                                    <tr>
                                        <td>Stakeholder Pension</td>
                                        <td>50.00</td>
                                    </tr>
                                    <tr>
                                        <td>Student Loan Repayment</td>
                                        <td>70.00</td>
                                    </tr>
                                    <tr>
                                        <td>Attch.CSA</td>
                                        <td>73.26</td>
                                    </tr>
                                    <tr>
                                        <td><b>TOTAL</b></td>
                                        <td><b>517.98</b></td>
                                    </tr>
                                </table>
                                <!--  <div class="row">
                                      <div class="col-3">
                                          <b>Description</b>
                                          <p>Standard Rate</p>
                                          <p>Overtime</p>
                                          <p>Total Hourly Pay</p>
                                          <p>Basic Pay</p>
                                          <p>OSPP Added</p>
                                      </div>
                                  </div>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="box" style="border: 2px solid black">
                            <div class="box-header text-center bg-success p-0">
                                TO DATE
                            </div>
                            <div class="box-body p-1">
                                <table style="width: 100%">
                                    <tr>
                                        <th>TAXABLE</th>
                                        <th>39,741.02</th>
                                    </tr>
                                    <tr>
                                        <td>TAX</td>
                                        <td>8,017.96</td>
                                    </tr>
                                    <tr>
                                        <td>NAT.INS</td>
                                        <td>3,306.01</td>
                                    </tr>
                                    <div class="row" style="margin-top: 15%">
                                        <div class="col-6">
                                            <span>PAY DATE</span>
                                            <span>TAX PERIOD</span>
                                            <span>TAX CODE</span>
                                            <span>N.I NO.</span>
                                        </div>
                                        <div class="col-6">
                                            <span>13-Jan-22</span>
                                            <span>Wk41</span>
                                            <span>747L</span>
                                            <span>NW 22 22 22 A</span>
                                        </div>
                                    </div>
                                </table>
                                <!--  <div class="row">
                                      <div class="col-3">
                                          <b>Description</b>
                                          <p>Standard Rate</p>
                                          <p>Overtime</p>
                                          <p>Total Hourly Pay</p>
                                          <p>Basic Pay</p>
                                          <p>OSPP Added</p>
                                      </div>
                                  </div>-->
                            </div>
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
                allSalarySlip       : [],
                templates           : [],

                salary_template_id    :  "",
                salary_template_type  :  "",

                teacherId   :  null,
                emp_type    :  this.$route.params.type,
                emp_Id      :  this.$route.params.empId,

                grade_name     :  "",
                basic_salary   :  0,
                over_time      :  0,
                allAllowancesDeductions :  [],

                hourly_rate    :  0,

                salary_emp_id  : null,

                type           : null,

                emp_detail     :    [],

                isLoad         :  false,
                hours          :  0,
                pay_date       :  null,
                pay_month          :  null,
                month          :  null,
                payment_description :   null,
                payment_type   :  'cash'
            }
        },

        components:{
            'datatable'        :  VuejsDatatableFactory,
            'vuejs-datepicker' :  Datepicker
        },

        methods: {

            submitPayment(e){
                // console.log(pay_month);
                e.preventDefault();
                if (confirm("Do you want to confirm this payment?")){
                    //this.isLoad  =  true;
                    axios({
                        method  :  'post',
                        url     :  "/make-payment",
                        data:{
                            empId                :  this.emp_Id,
                            empType              :  this.emp_type,
                            hours                :  this.hours,
                            month                :  this.pay_month,
                            pay_date             :  this.pay_date,
                            payment_type         :  this.payment_type,
                            payment_description  :  this.payment_description,
                        }
                    })
                        .then(response => {
                            //this.isLoad  =  false;
                            if (response.data.status==="success"){
                                alert(response.data.message);
                                alert('Please refresh the page to see the changes');
                                //this.$router.push({name :'employee-pay-slip-history',params: { empId: this.emp_Id,type:this.emp_type }}, () => {});
                            }
                            else {
                                alert(response.data.message);
                                /*if (this.emp_type=="teacher"){
                                    this.$router.push({name :'teacher-pay-slip'}, () => {});
                                }
                                else {
                                    this.$router.push({name :'staff-pay-slip'}, () => {});
                                }*/
                                //this.$router.push({name :'employee-pay-slip-history',params: { empId: this.emp_Id,type:this.emp_type }}, () => {});
                            }
                        })
                        .catch(response => {
                            alert("Something Went Wrong");
                        })
                }
                else {}

            },

            retrieveCustomSalaryTemplateDetail(){
                this.type                     =  "";
                this.teacherId                =  this.emp_Id;
                this.basic_salary             =  null;
                this.over_time                =  null;
                this.allAllowancesDeductions  =  null;
                this.hourly_rate              =  null;

                this.isLoad  =  true;

                axios
                    .get('/get-custom-salary-template-details',{
                        params: {
                            'emp_type'     :  this.emp_type,
                            'emp_type_id'  :  this.emp_Id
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
                        this.isLoad  =  false;
                    }).catch(error => {
                    console.log(error);
                });
            },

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

            retrieveSalaryDetail(tId){
                this.teacherId  =  tId;
                this.salary_template_id    =  "";
                this.salary_template_type  =  "";
                axios
                    .get('/get-salary-details',{
                        params: {
                            'emp_type'     : 'teacher',
                            'emp_type_id'  :  tId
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
            pay_month:function () {
                //console.log(this.month);
                this.isLoad  =  true;
                this.retrieveCustomSalaryTemplateDetail();
                /*this.allAllowancesDeductions
                    .filter(function () {
                        single1 => single1.editable === 0
                    })
                    .forEach(function(single, index) {
                        this.allAllowancesDeductions.splice(index, 1);
                    });*/
                /*this.allAllowancesDeductions
                    .filter(single1 => single1.editable === 0)
                    .forEach((single, index) => {
                        this.allAllowancesDeductions.splice(index,1);
                    });*/
                axios
                    .get('/check-advance-payment',{
                        params: {
                            'emp_type'     :  this.emp_type,
                            'emp_type_id'  :  this.emp_Id,
                            'month'        :  this.pay_month
                        }
                    })
                    .then(response => {
                        if(response.data.status=="success"){
                            /*response.data.allDedud.forEach(function (single, index) {
                                this.allAllowancesDeductions.push(single);
                            });*/
                            response.data.allDedud.forEach((single, index) => {
                                this.allAllowancesDeductions.push(single);
                            });
                        }
                        this.isLoad  =  false;
                    }).catch(response => {

                    })
            }

        },

        created() {
            this.isLoad  = true;
            axios
                .get('/get-salary-slip',{
                    params: {
                        type    : this.emp_type,
                        emp_Id  : this.emp_Id
                    }
                })
                .then(response => {
                    //console.log(response);
                    this.allSalarySlip  =  response.data.salarySlips;
                    this.emp_detail     =  response.data.emp_detail;
                    this.isLoad         =  false;
                }).catch(error => {
                console.log(error);
            });
        }
    }
</script>

<style scoped>

</style>

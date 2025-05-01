<template>
    <div class="row">
        <div class="col-12">
        <div class="box-group">
            <div class="box p-0">
                <div class="row">
                    <div class="col-6 col-md-4 col-xl-4">
                        <div class="box bg-secondary-light text-center">
                            <div class="box-body py-5 bg-success bbsr-0 bber-0">
                                <p class="fw-600">START</p>
                            </div>
                            <h5>{{month}}</h5>
                            <h1 style="margin-top: 0; margin-bottom: 0">{{startDate}}</h1>
                            <h5>{{year}}</h5>
                            <div class="box-footer" style="padding: 15px"></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-4">
                        <a class="box bg-secondary-light text-center">
                            <div class="box-body py-5 bg-success bbsr-0 bber-0">
                                <p class="fw-600">END</p>
                            </div>
                            <h5>{{month}}</h5>
                            <h1 style="margin-top: 0; margin-bottom: 0">{{endDate}}</h1>
                            <h5>{{year}}</h5>
                            <div class="box-footer py-5">
                                <a href="">edit</a>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-xl-4">
                        <a class="box bg-secondary-light text-center">
                            <div class="box-body py-5 bg-success bbsr-0 bber-0">
                                <p class="fw-600">PAYDAY</p>
                            </div>
                            <h5>{{month_next}}</h5>
                            <h1 style="margin-top: 0; margin-bottom: 0">7</h1>
                            <h5>{{year}}</h5>
                            <div class="box-footer py-5">
                                <a href="">edit</a>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="box p-0">
                <div class="vertical-align h-150">
                    <div class="vertical-align-middle text-center w-p100 fs-40">
                        <h5>Your Total Payroll Cost is</h5>
                        <h1 class="text-dark mt-20"><i class="fa fa-inr" aria-hidden="true">0</i></h1>
                    </div>
                </div>
            </div>
            <div class="box p-0">
                <div class="vertical-align h-150">
                    <div class="vertical-align-middle text-center w-p100 fs-40">
                        <h5>heads up!</h5>
                        <h5>
                            There are <span class="badge badge-warning">Notices</span> to review
                        </h5>
                        <router-link :to="{name:'review-payment'}" class="btn btn-success btn-round"><a style="font-size: 1.2vw;">Review Payroll</a></router-link>
<!--                        <button class="btn btn-success btn-round">review this payroll</button>-->
                    </div>
                </div>
            </div>
        </div>
        <div class="box bs-3 border-success">
            <div class="box-body">
                <div class="row">
                <div class="col-4 be-3 border-primary">
                    <h6 class="fw-600">EMPLOYEES' NET PAY</h6>
                    <h2 class="text-dark mt-20"><i class="fa fa-inr" aria-hidden="true">0</i></h2>
                </div>
                <div class="col-2">
                    <h6 class="fw-600">PAYMENT DATE</h6>
                    <h4>{{pay_date}}</h4>
                </div>
                <div class="col-3">
                    <h6 class="fw-600">NO OF EMPLOYEES</h6>
                    <h4>{{total_emp}}</h4>
                </div>
                <div class="col-3 text-center" style="margin-top: 27px">
                    <button class="btn btn-primary">View Details & Pay</button>
                </div>
                </div>
            </div>
        </div>
        </div>
        <!--<div class="col-3">
            <div class="box">
                <div class="box-header p-2 fw-600">To Do Tasks</div>
            <div class="box-body">
                <div class="inner-user-div3">
                    <div class="d-flex align-items-center mb-10">
                        <div class="me-15">
                            <i class="glyphicon glyphicon-file me-15 bg-lightest h-20 w-20 l-h-20 rounded-circle text-center overflow-hidden" alt="" />
                        </div>
                        <div class="d-flex flex-column flex-grow-1 fw-500">
                            <span style="font-size: 12px">136 Reimbursement Claim(s)</span>
                            <span style="font-size: 12px">Pending approval</span>
                            <span class="badge badge-secondary-light">Approve</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-10">
                        <div class="me-15">
                            <i class="glyphicon glyphicon-file me-15 bg-lightest h-20 w-20 l-h-20 rounded-circle text-center overflow-hidden" alt="" />
                        </div>
                        <div class="d-flex flex-column flex-grow-1 fw-500">
                            <span style="font-size: 12px">96 Proofs of Investment(s)</span>
                            <span style="font-size: 12px">Pending approval</span>
                            <span class="badge badge-secondary-light">Approve</span>
                        </div>

                    </div>
                    <div class="d-flex align-items-center mb-10">
                        <div class="me-15">
                            <i class="glyphicon glyphicon-file me-15 bg-lightest h-20 w-20 l-h-20 rounded-circle text-center overflow-hidden" alt="" />
                        </div>
                        <div class="d-flex flex-column flex-grow-1 fw-500">
                            <span style="font-size: 12px">55 Salary Revision(s)</span>
                            <span style="font-size: 12px">Pending approval</span>
                            <span class="badge badge-secondary-light">Approve</span>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>-->
        <!--<div class="col-9">
            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-9">
                            <h6 class="fw-600">DEDUCTION SUMMARY</h6>
                        <div class="box-group">
                            <div class="box bg-success-light">
                                <div class="vertical-align h-150">
                                    <div class="vertical-align-middle text-center w-p100 fs-10">
                                        <h6 class="fw-600">EPF</h6>
                                        <h2><i class="fa fa-inr"></i>0</h2>
                                        <a href="">View Details</a>
                                    </div>
                                </div>
                            </div>
                            <div class="box bg-info-light p-0">
                                <div class="vertical-align h-150">
                                    <div class="vertical-align-middle text-center w-p100 fs-10">
                                        <h6 class="fw-600">ESI</h6>
                                        <h2><i class="fa fa-inr"></i>0</h2>
                                        <a href="">View Details</a>
                                    </div>
                                </div>
                            </div>
                            <div class="box bg-warning-light p-0">
                                <div class="vertical-align h-150">
                                    <div class="vertical-align-middle text-center w-p100 fs-10">
                                        <h6 class="fw-600">TDS DEDUCTION</h6>
                                        <h2><i class="fa fa-inr"></i>0</h2>
                                        <a href="">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="col-3">
                            <h6 class="fw-600">EMPLOYEE SUMMARY</h6>
                            <a class="box bg-secondary-light text-center" href="">
                                    <div class="box-body py-25">
                                        <h6 class="fw-600">ACTIVE EMPLOYEES</h6>
                                        <p class="fs-30 text-success">
                                            <strong>{{total_emp}}</strong>
                                        </p>
                                        <a href="">View Employees</a>
                                    </div>
                                </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
        </div>

</template>

<script>
    export default {
        name: "Home",
        data(){
            return {
                startDate: new Date(new Date().getFullYear(), new Date().getMonth(), 1).toLocaleDateString('en-us', {day:"numeric"}),
                endDate: new Date(new Date().getFullYear(), new Date().getMonth()+1,0).toLocaleDateString('en-us', {day:"numeric"}),
                month: new Date().toLocaleString('en-us',{month:'short'}),
                month_next: new Date(new Date().getMonth()+1,1).toLocaleString('en-us',{month:'short'}),
                year: new Date().getFullYear(),
                pay_date:   new Date().toLocaleDateString('en-us', {day:"numeric",month:'short',year:'numeric'}),
                total_emp   :   0,
            }
        },
        created() {
            this.isLoad  =  true;
            axios
                .get('/payrol-home',{
                    params: {
                    }
                })
                .then(response => {
                    if(response.data.status=="success"){
                        this.total_emp  =   response.data.total;
                    }
                    this.isLoad  =  false;
                }).catch(response => {
                this.isLoad  =  false;

            })
        }
    }
</script>

<style scoped>

</style>

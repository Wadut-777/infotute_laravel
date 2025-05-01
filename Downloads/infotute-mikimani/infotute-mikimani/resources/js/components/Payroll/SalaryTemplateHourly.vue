<template>
    <div>
        <div>
            <router-link :to="{name:'template-monthly'}" class="btn btn-default">
                <a style="font-size: medium">Monthly</a>
            </router-link>
            <router-link :to="{name:'template-hourly'}" class="btn btn-primary">
                <a style="font-size: medium">Hourly</a>
            </router-link>
        </div>
        <div>
            <div class="box" style="margin-top: 2%">
                <div class="box-header">
                    <div class="row">
                        <div class="col-md-6">Salary Template Hourly</div>
                        <div class="col-md-6" align="right">
                            <span class="btn btn-primary btn-sm" data-toggle="modal" data-target="#newTemplateModal" @click="clearThings">New Template</span>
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
                                <td>Hourly Rate</td>
                                <td>Action</td>
                            </tr>
                            </thead>
                            <tbody class="text-center">
                            <tr v-for="(template,index) in templates">
                                <td>{{ ++index }}</td>
                                <td>{{ template.grade_name }}</td>
                                <td>{{ template.hourly_rate }}</td>
                                <td>
                                    <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti-pencil" style="color: #bd22bd" data-toggle="modal" data-target="#editTemplateModal" @click="retrieveTemplateDetail(template.id)"></i></a>
                                    <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash" style="color: #d0211c"></i></a>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--<slot name="loader" v-bind:isLoading="isLoads"></slot>-->


            <!-- New Template Modal -->
            <div class="modal fade" id="newTemplateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form @submit="saveTemplate">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="newTemplateModalLabel" style="color: black">New Template</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Grade Name</label>
                                    <input type="text" v-model="grade_name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Hourly Rate</label>
                                    <input type="text" v-model="hourly_rate" class="form-control" @keypress="isNumber" required>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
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

            <!-- Edit Template Modal -->
            <div class="modal fade" id="editTemplateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form @submit="updateTemplate">
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h5 class="modal-title col-12 text-center" id="editTemplateModalLabel" style="color: black">Update Template</h5>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Grade Name</label>
                                    <input type="text" v-model="grade_name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">Hourly Rate</label>
                                    <input type="text" v-model="hourly_rate" class="form-control" @keypress="isNumber" required>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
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
    </div>
</template>

<script>
    export default {
        name: "SalaryTemplateHourly",
        data(){
            return{
                grade_name     :  "",
                hourly_rate    :  0,

                templates      :  [],

                result         :  false,
                error          :  '',
                errors         :  {},

                temId          :  null,

                isLoads        :  false,
            }
        },
        methods:{

            retrieveTemplateDetail(temId){
                this.clearThings();
                this.result  =  null;
                this.temId   =  temId;
                axios
                    .get('/get-templates-details',{
                        params: {
                            "template_id"  :  temId,
                            "type"         :  "hourly"
                        }
                    })
                    .then(response => {
                        this.grade_name   =  response.data.templateDetail.grade_name;
                        this.hourly_rate  =  response.data.templateDetail.hourly_rate;
                    }).catch(error => {
                    console.log(error);
                });
            },

            saveTemplate(e){
                e.preventDefault();
                this.isLoads  =  true;
                axios({
                    method  :  'post',
                    url     :  "/save-new-template",
                    data:{
                        type          :  "hourly",
                        grade_name    :  this.grade_name,
                        hourly_rate   :  this.hourly_rate,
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

            updateTemplate(e){
                e.preventDefault();
                this.isLoads  =  true;
                axios({
                    method  :  'post',
                    url     :  "/update-template",
                    data:{
                        temId         :  this.temId,
                        type          :  "hourly",
                        grade_name    :  this.grade_name,
                        hourly_rate   :  this.hourly_rate,
                    }
                })
                    .then(response => {
                        this.isLoads  =  false;
                        console.log(response);
                        this.result  =  response.data.status;
                        if(response.data.status==="success"){
                            this.clearThings();
                            this.templates  =  response.data.allTemplates;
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
                this.grade_name    =  "";
                this.hourly_rate   =  0;
            }

        },

        created() {
            this.isLoads = true;
            axios
                .get('/get-templates',{
                    params: {
                        "type"  :  "hourly"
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

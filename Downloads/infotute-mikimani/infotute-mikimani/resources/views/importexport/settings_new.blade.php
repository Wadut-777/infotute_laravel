@extends('layouts_new.master')
@section('title')
    Import/Export Settings
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
        .tab-menu-heading {
            border-bottom: 1px solid #e3ebf3;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/import export.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Import / Export Settings</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Import / Export</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Settings</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-2 col-lg-4 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('importexport.import_export_sidemenu_new')
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-10 col-lg-8 col-md-12" >
                    <div id="idDivBlock">

                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="panel panel-primary">
                                            <div class="col-sm-3 col-lg-12">
                                                <div class="d-flex justify-content-center custom-tabs-student p-1 bg-white">
                                                    <!-- Tabs -->
                                                    <ul class="nav d-flex flex-sm-column flex-lg-row mt-1 mb-1">
                                                        <li class="nav-item"><a href="#set-show" class="nav-link active" data-bs-toggle="tab" @click="settingType('pre-admission')">
                                                                <i class="fa fa-id-card-o" aria-hidden="true"></i>&nbsp Pre Admission</a></li>
                                                        <li class="nav-item"><a href="#set-show" class="nav-link" data-bs-toggle="tab" @click="settingType('student')">
                                                                <i class="fa fa-users" aria-hidden="true"></i>&nbsp Student</a></li>
                                                        <li class="nav-item"><a href="#set-show" class="nav-link" data-bs-toggle="tab" @click="settingType('teacher')">
                                                                <i class="mdi mdi-account-multiple custom-icon" aria-hidden="true"></i>&nbsp Teacher</a></li>
                                                        <li class="nav-item"><a href="#set-show" class="nav-link" data-bs-toggle="tab" @click="settingType('staff')">
                                                                <i class="fa fa-user" aria-hidden="true"></i>&nbsp Staff</a></li>
                                                        <li class="nav-item"><a href="#set-show" class="nav-link" data-bs-toggle="tab" @click="settingType('library')">
                                                                <i class="fa fa-book" aria-hidden="true"></i>&nbsp Library</a></li>
                                                    </ul>
                                                    {{-- Tabs--}}
                                                </div>
                                            </div>
                                            <div class="panel-body tabs-menu-body" v-if="setting!==null">
                                                <div class="tab-content">
                                                    {{--tab 1--}}
                                                    <div class="tab-pane active" id="set-show">
                                                        <p style="font-weight: bold;font-size:16px;color: #0a0c0d">Required</p>
                                                        <div class="row">

                                                            <div class="col-md-3" v-for="(field,index) in dyfireq">
                                                                <div class="form-group">
                                                                    <i class="fa fa-check-circle" aria-hidden="true" style="color: green"></i>
                                                                    <span>@{{ field['dy_field_name'] }}</span>
                                                                </div>
                                                            </div>


                                                        </div>

                                                        <p style="font-weight: bold;font-size:16px;color: #0a0c0d">Optional</p>
                                                        <div class="row">
                                                            <div class="col-md-3" v-for="(field,index) in dyfiop">
                                                                <div class="form-group">
                                                                    <input class="form-check-input filled-in chk-col-primary" :key="field['dy_field_id']" type="checkbox" :id="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
                                                                    <label class="form-check-label" :for="field['dy_field_id']">@{{ field['dy_field_name'] }}</label>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-primary" @click="saveDynamicField()">Save</button>
                                                        </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{--<div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span>Settings</span>
                                    </div>
                                    <div class="col-md-6" align="right">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" @click="settingType('pre-admission')">Pre Admission</span></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" @click="settingType('student')">Student</span></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" @click="settingType('teacher')">Teacher</span></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" @click="settingType('staff')">Staff</span></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" @click="settingType('library')">Library</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card" v-if="setting!==null">
                            <div class="card-header"><span>@{{ setting }}</span></div>
                            <div class="card-body">
                                <div>
                                    <span style="color: #0000cc">Required</span>
                                    <div class="row">
                                        <div class="col-md-3" v-for="(field,index) in dyfireq">
                                            <span class="fa fa-check" style="color: #1e7e34"></span>
                                            <span>@{{ field['dy_field_name'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <span style="color: #0000cc">Optional</span>
                                    <div class="row">
                                        <div class="col-md-3" v-for="(field,index) in dyfiop">
                                            <input type="checkbox" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
                                            <span>@{{ field['dy_field_name'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div align="right">
                                    <span class="btn btn-primary" @click="saveDynamicField()">Save</span>
                                </div>
                            </div>
                        </div>--}}
                    </div>
                </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        $(function () {
            $('#partial_import').removeClass("active show");
            $('#setting').addClass("active show");


            let idDiv = new Vue({
                el : '#idDivBlock',
                components:{
                    VueDraggableResizable,
                },
                data () {
                    return {
                        setting     :  null,
                        dyfireq     :  [],
                        dyfiop      :  [],
                        checkedDyField  :  [],
                    }
                },
                methods: {

                    saveDynamicField(){
                        axios({
                            method   : 'post',
                            url      : '{{route('save-im-ex-dynamic-fields')}}',
                            params   : {
                                set_name  :  this.setting,
                            },
                            data     : {
                                dyFields  :  this.checkedDyField,
                            },
                        })
                            .then(function (response) {
                                if (response.data.status==="success"){
                                    alert('success');
                                }
                                else if (response.data.status==="error"){
                                    alert(response.data.message);
                                }
                                else {

                                }

                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    settingType(type){
                        this.setting  =  type;
                        axios({
                            method   : 'get',
                            url      : '{{route('get-im-ex-dynamic-fields')}}',
                            params   : {
                                set_name  :  this.setting,
                            },
                        })
                            .then(function (response) {
                                idDiv.dyfireq  = response.data.allDynamicFieldsRequired;
                                idDiv.dyfiop   = response.data.allDynamicFieldsOptional;
                                idDiv.checkedDyField   = response.data.selectedDyFields;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    }

                },
                mounted(){
                }
            });
        });
    </script>
@endsection

@extends('layouts.UI.master')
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
            <div class="page-header" style="">
                <h4 class="page-title">Import / Export Settings</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Import / Export</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Settings</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-5 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('importexport.import_export_sidemenu')
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-7 col-md-12" >
                    <div id="idDivBlock">

                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="panel panel-primary">
                                            <div class="tab-menu-heading">
                                                <div class="tabs-menu ">
                                                    <!-- Tabs -->
                                                    <ul class="nav panel-tabs">
                                                        <li><a href="#set-show" class="" data-toggle="tab" @click="settingType('pre-admission')">Pre Admission</a></li>
                                                        <li><a href="#set-show" data-toggle="tab" @click="settingType('student')">Student</a></li>
                                                        <li><a href="#set-show" data-toggle="tab" @click="settingType('teacher')">Teacher</a></li>
                                                        <li><a href="#set-show" data-toggle="tab" @click="settingType('staff')">Staff</a></li>
                                                        <li><a href="#set-show" data-toggle="tab" @click="settingType('library')">Library</a></li>
                                                    </ul>
                                                    {{-- Tabs--}}
                                                </div>
                                            </div>
                                            <div class="panel-body tabs-menu-body" v-if="setting!==null">
                                                <div class="tab-content">
                                                    {{--tab 1--}}
                                                    <div class="tab-pane active " id="set-show">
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
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class="custom-control-input" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
                                                                        <span class="custom-control-label">@{{ field['dy_field_name'] }}</span>
                                                                    </label>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" @click="saveDynamicField()">Save</button>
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

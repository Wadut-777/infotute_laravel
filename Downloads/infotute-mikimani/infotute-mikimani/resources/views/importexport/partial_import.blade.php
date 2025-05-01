@extends('layouts.UI.master')
@section('title')
    Partial Import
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
                <h4 class="page-title">Partial Import</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Import/Export</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Partial Import</li>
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
                                                    <div class="tab-pane active " id="set-show">
                                                        <p style="font-weight: bold;font-size:16px;color: #0a0c0d">Required</p>
                                                        <div class="row">

                                                            <div class="col-sm-3" v-for="(field,index) in dyfireq">
                                                                <div class="form-group">
                                                                    <label class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class="custom-control-input" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
                                                                        <span class="custom-control-label">@{{ field['dy_field_name'] }}</span>
                                                                    </label>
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
                                                            <form action="{{'partial-export'}}" method="post" enctype="multipart/form-data">
                                                                @csrf
                                                                <button type="submit" class="btn btn-secondary"><i class="fe fe-download"></i> Download</button>
                                                                <input type="hidden" name="type" v-model="setting">
                                                                <input type="hidden" name="dyfi" v-model="checkedDyField">
                                                            </form>

                                                        </div>


                                                        <form action="{{'save-import'}}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <div class="form-group">
                                                                        <div class="form-label">Import File</div>
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" name="import_file" required>
                                                                            <label class="custom-file-label">Choose file</label>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-sm-6">
                                                                    <div class="modal-footer" style="float: left;margin-top: 10px;padding-left: 0px">
                                                                        <button type="submit" class="btn btn-icon btn-primary btn-purple"><i class="fe fe-upload"></i> Upload</button>
                                                                        <input type="hidden" :value="setting" name="import_type" required>
                                                                        <input type="hidden" value="partial" name="import_detail" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>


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

                    downloadPartialData(){
                        axios({
                            method   : 'get',
                            url      : '{{route('staff-export')}}',
                            params   : {
                                mytype:"sample",
                                //checkedDyField  :  this.checkedDyField,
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
                                //idDiv.checkedDyField   = response.data.selectedDyFields;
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

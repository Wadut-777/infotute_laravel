@extends('layouts.master1')

@section('title')
    Import/Export Settings
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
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
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        {{--<template>--}}
            <div id="idDivBlock">
                <div class="card">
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
                                    {{--<input type="checkbox" :checked="field['selected']" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">--}}
                                    <span>@{{ field['dy_field_name'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div align="right">
                            <span class="btn btn-primary" @click="saveDynamicField()">Save</span>
                        </div>
                    </div>
                </div>
            </div>
        {{--</template>--}}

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

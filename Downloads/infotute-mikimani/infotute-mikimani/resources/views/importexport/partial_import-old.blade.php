@extends('layouts.master1')

@section('title')
    Partial Import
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
        @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                <div>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <span>Row(s) saved: {{session('saved')}}</span>
                </div>
                <div>
                    <span>Row(s) not saved:
                        @foreach (session('unSaved') as $unSa)
                            {{ $unSa }}
                        @endforeach
                    </span>
                </div>
            </div>
        @endif
        {{--<template>--}}
        <div id="idDivBlock">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <span>Partial Import</span>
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
                    <div class="card-body">
                        <div>
                            <span style="color: #0000cc">Required</span>
                            <div class="row">
                                <div class="col-md-3" v-for="(field,index) in dyfireq">
                                    <input type="checkbox" :key="field['dy_field_id']" :value="field['dy_field_id']" v-model="checkedDyField" name="dyfield[]">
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
                            <form action="{{'partial-export'}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="submit" class="btn-default" value="Download">
                                <input type="hidden" name="type" v-model="setting">
                                <input type="hidden" name="dyfi" v-model="checkedDyField">
                                {{--<span class="btn btn-primary" @click="downloadPartialData()">Download Sample</span>--}}
                            </form>
                        </div>
                    </div>
                    <div class="card-body" style="margin-top: 1%">
                        <form action="{{'save-import'}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="file" name="import_file" class="form-control-file" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="hidden" :value="setting" name="import_type" required>
                                    <input type="hidden" value="partial" name="import_detail" required>
                                    <button class="btn-primary">Import</button>
                                </div>
                            </div>
                            {{--<div class="row">
                                <div class="col-md-6">
                                    <span style="color: #FF0000;">*</span>
                                    <span v-if="setting=='pre-admission'"><a href="{{'pre-admission-export?mytype=sample'}}">Download Pre-Admission Sample</a></span>
                                    <span v-if="setting=='student'"><a href="{{'student-export?mytype=sample'}}">Download Student Sample</a></span>
                                    <span v-if="setting=='teacher'"><a href="{{'teacher-export?mytype=sample'}}">Download Teacher Sample</a></span>
                                    <span v-if="setting=='staff'"><a href="{{'staff-export?mytype=sample'}}">Download Staff Sample</a></span>
                                </div>
                            </div>--}}
                        </form>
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

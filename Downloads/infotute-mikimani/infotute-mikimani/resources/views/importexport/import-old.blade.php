@extends('layouts.master1')

@section('title')
    Import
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
                            <span>Import</span>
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
                    <form action="{{'save-import'}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <input type="file" name="import_file" class="form-control-file" required>
                            </div>
                            <div class="col-md-4">
                                <input type="hidden" :value="setting" name="import_type" required>
                                <input type="hidden" value="fresh" name="import_detail" required>
                                <button class="btn-primary">Submit</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <span style="color: #FF0000;">*</span>
                                <span v-if="setting=='pre-admission'"><a href="{{'pre-admission-export?mytype=sample'}}">Download Pre-Admission Sample</a></span>
                                <span v-if="setting=='student'"><a href="{{'student-export?mytype=sample'}}">Download Student Sample</a></span>
                                <span v-if="setting=='teacher'"><a href="{{'teacher-export?mytype=sample'}}">Download Teacher Sample</a></span>
                                <span v-if="setting=='staff'"><a href="{{'staff-export?mytype=sample'}}">Download Staff Sample</a></span>
                            </div>
                        </div>
                    </form>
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
                    }
                },
                methods: {

                    settingType(type){
                        this.setting  =  type;
                    }
                },
                mounted(){
                }
            });
        });
    </script>
@endsection

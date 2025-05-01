@extends('layouts.UI.master')
@section('title')
    Export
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
        exportBtn{
            color: #ffffff!important;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="">
                <h4 class="page-title">Export</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Import/Export</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Export</li>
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
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <button type="button" class="btn btn-secondary"><i class="fa fa-arrow-circle-o-down mr-2"></i>
                                                                <a v-if="setting=='pre-admission'" href="{{route('pre-admission-export')}}" style="color: #ffffff">Export File</a>
                                                                <a v-if="setting=='student'" href="{{route('student-export')}}" style="color: #ffffff">Export File</a>
                                                                <a v-if="setting=='teacher'" href="{{route('teacher-export')}}" style="color: #ffffff">Export File</a>
                                                                <a v-if="setting=='staff'" href="{{route('staff-export')}}" style="color: #ffffff">Export File</a>
                                                            </button>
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
    </div>
@endsection

@section('custom-script')
    <script>
        $(function () {
            let idDiv = new Vue({
                el : '#idDivBlock',
                components:{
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

@extends('layouts.UI.master')
@section('title')
    Import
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
                <h4 class="page-title">Import</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Import/Export</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Import</li>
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

                                                        <form action="{{'save-import'}}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <div class="form-group">
                                                                        <div class="form-label">Import File</div>
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" name="import_file" required>
                                                                            <label class="custom-file-label">Choose file</label>
                                                                        </div>
                                                                        <p style="font-weight: bold"><span style="color: red">*</span>
                                                                            <span v-if="setting=='pre-admission'"><a href="{{'pre-admission-export?mytype=sample'}}">Download Pre-Admission Sample</a></span>
                                                                            <span v-if="setting=='student'"><a href="{{'student-export?mytype=sample'}}">Download Student Sample</a></span>
                                                                            <span v-if="setting=='teacher'"><a href="{{'teacher-export?mytype=sample'}}">Download Teacher Sample</a></span>
                                                                            <span v-if="setting=='staff'"><a href="{{'staff-export?mytype=sample'}}">Download Staff Sample</a></span>
                                                                        </p>
                                                                    </div>
                                                                </div>


                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-secondary">Submit</button>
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
